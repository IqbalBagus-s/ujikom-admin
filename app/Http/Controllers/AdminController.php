<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController
{
    private function admin(): Admin
    {
        return Auth::guard('admin')->user();
    }

    // ══════════════════════════════════════════════════════════════
    // DASHBOARD
    // ══════════════════════════════════════════════════════════════

    public function dashboard()
    {
        $stats = [
            'total_pegawai'    => Employee::count(),
            'pegawai_aktif'    => Employee::aktif()->count(),
            'pegawai_nonaktif' => Employee::nonAktif()->count(),
            'pegawai_tetap'    => Employee::byStatus('Tetap')->count(),
            'pegawai_kontrak'  => Employee::byStatus('Kontrak')->count(),
            'pegawai_magang'   => Employee::byStatus('Magang')->count(),
            'rata_rata_usia'   => (int) round(Employee::whereNotNull('usia')->avg('usia') ?? 0),
        ];

        $pegawai_baru = Employee::orderBy('tanggal_masuk', 'desc')
            ->take(5)
            ->get(['nama_lengkap', 'jabatan', 'departemen', 'tanggal_masuk', 'foto', 'usia']);

        $by_departemen = Employee::selectRaw('departemen, COUNT(*) as total')
            ->whereNotNull('departemen')
            ->groupBy('departemen')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $gender = Employee::selectRaw('jenis_kelamin, COUNT(*) as total')
            ->whereNotNull('jenis_kelamin')
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $pendidikan = Employee::selectRaw('pendidikan_terakhir, COUNT(*) as total')
            ->whereNotNull('pendidikan_terakhir')
            ->groupBy('pendidikan_terakhir')
            ->orderByDesc('total')
            ->get();

        $distribusi_usia = Employee::selectRaw("
                CASE
                    WHEN usia < 25              THEN '< 25 thn'
                    WHEN usia BETWEEN 25 AND 34 THEN '25–34 thn'
                    WHEN usia BETWEEN 35 AND 44 THEN '35–44 thn'
                    WHEN usia BETWEEN 45 AND 54 THEN '45–54 thn'
                    ELSE '55+ thn'
                END AS rentang,
                COUNT(*) as total
            ")
            ->whereNotNull('usia')
            ->groupBy('rentang')
            ->orderByRaw("MIN(usia)")
            ->get();

        $tren_rekrutmen = Employee::selectRaw('YEAR(tanggal_masuk) as tahun, COUNT(*) as total')
            ->whereNotNull('tanggal_masuk')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pegawai_baru',
            'by_departemen',
            'gender',
            'pendidikan',
            'distribusi_usia',
            'tren_rekrutmen',
        ))->with('admin', $this->admin());
    }

    // ══════════════════════════════════════════════════════════════
    // PROFILE ADMIN
    // ══════════════════════════════════════════════════════════════

    public function profile()
    {
        $admin = $this->admin();

        return view('admin.profile-show', compact('admin'))
            ->with('admin', $admin);
    }

    public function profileEdit()
    {
        $admin = $this->admin();

        return view('admin.profile-edit', compact('admin'))
            ->with('admin', $admin);
    }

    public function profileUpdate(Request $request)
    {
        $admin = $this->admin();

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email'        => "required|email|max:80|unique:admins,email,{$admin->id}",
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->hasFile('foto')) {
            if ($admin->foto) {
                Storage::disk('public')->delete($admin->foto);
            }
            $validated['foto'] = $request->file('foto')
                ->store('admin/foto', 'public');
        } else {
            unset($validated['foto']);
        }

        if (filled($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // is_aktif TIDAK disentuh sama sekali — pertahankan nilai DB
        $admin->update($validated);

        return redirect()->route('admin.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // ══════════════════════════════════════════════════════════════
    // PEGAWAI
    // ══════════════════════════════════════════════════════════════

    public function pegawai(Request $request)
    {
        $query = Employee::query()->orderBy('nama_lengkap');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('jabatan', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_kepegawaian', $request->status);
        }

        if ($request->filled('aktif')) {
            $query->where('is_aktif', (bool) $request->aktif);
        }

        $pegawai = $query->paginate(10)->withQueryString();

        return view('admin.pegawai', compact('pegawai'))
            ->with('admin', $this->admin());
    }

    public function show(int $id)
    {
        $pegawai = Employee::findOrFail($id)->makeVisible('gaji_pokok');

        return view('admin.pegawai-show', compact('pegawai'))
            ->with('admin', $this->admin());
    }

    public function create()
    {
        return view('admin.pegawai-create')
            ->with('admin', $this->admin());
    }

    /*
    |--------------------------------------------------------------------------
    | Aturan validasi terpusat — dipakai store() dan update()
    |--------------------------------------------------------------------------
    | Kolom        | Migration          | Rule
    |--------------|--------------------|---------------------------------
    | nip          | string NOT NULL    | required (bukan nullable)
    | agama        | enum NOT NULL      | required
    | status_pernikahan | enum NOT NULL default('Belum Menikah') | required
    | pendidikan_terakhir | enum NOT NULL | required
    |--------------------------------------------------------------------------
    */
    private function validationRules(int $ignoreId = 0): array
    {
        $uniqueNip   = $ignoreId ? "unique:employees,nip,{$ignoreId}"   : 'unique:employees,nip';
        $uniqueKtp   = $ignoreId ? "unique:employees,no_ktp,{$ignoreId}" : 'unique:employees,no_ktp';
        $uniqueEmail = $ignoreId ? "unique:employees,email,{$ignoreId}"  : 'unique:employees,email';

        return [
            // ── Identitas ──────────────────────────────────────────────────
            // nip: NOT NULL di migration → required
            'nip'                      => "required|string|max:20|{$uniqueNip}",

            'nama_lengkap'             => 'required|string|max:100',
            'tempat_lahir'             => 'required|string|max:50',
            'tanggal_lahir'            => 'required|date|before:today',
            'jenis_kelamin'            => 'required|in:L,P',

            // agama: enum NOT NULL tanpa default → required
            'agama'                    => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',

            // status_pernikahan: enum NOT NULL default('Belum Menikah') → required
            // (default DB tidak otomatis terisi oleh Eloquent jika field dikirim null)
            'status_pernikahan'        => 'required|in:Belum Menikah,Menikah,Cerai',

            'no_ktp'                   => "nullable|string|max:20|{$uniqueKtp}",
            'no_telpon'                => 'nullable|string|max:20',
            'email'                    => "nullable|email|max:100|{$uniqueEmail}",
            'alamat'                   => 'nullable|string',

            // ── Pendidikan ─────────────────────────────────────────────────
            // pendidikan_terakhir: enum NOT NULL tanpa default → required
            'pendidikan_terakhir'      => 'required|in:SD,SMP,SMA/SMK,D1,D2,D3,D4,S1,S2,S3',

            'jurusan'                  => 'nullable|string|max:100',
            'nama_institusi'           => 'nullable|string|max:150',
            'tahun_lulus'              => 'nullable|integer|min:1970|max:' . date('Y'),

            // ── Pekerjaan ──────────────────────────────────────────────────
            'jabatan'                  => 'required|string|max:100',
            'departemen'               => 'nullable|string|max:100',
            'divisi'                   => 'nullable|string|max:100',
            'tanggal_masuk'            => 'required|date',
            'status_kepegawaian'       => 'required|in:Tetap,Kontrak,Magang',
            'tanggal_berakhir_kontrak' => 'nullable|date|after:tanggal_masuk',
            'gaji_pokok'               => 'nullable|numeric|min:0',

            // ── Lainnya ────────────────────────────────────────────────────
            'foto'                     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_aktif'                 => 'nullable|boolean',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());

        $foto = $request->file('foto');
        if (
            $foto !== null &&
            $foto->getError() === UPLOAD_ERR_OK &&
            $foto->getSize() > 0
        ) {
            $validated['foto'] = $foto->store('pegawai/foto', 'public');
        } else {
            unset($validated['foto']);
        }

        $validated['is_aktif'] = $request->has('is_aktif');

        if (! in_array($validated['status_kepegawaian'], ['Kontrak', 'Magang'])) {
            $validated['tanggal_berakhir_kontrak'] = null;
        }

        $pegawai = Employee::create($validated);

        return redirect()->route('pegawai.index')
            ->with('success', "Pegawai {$pegawai->nama_lengkap} berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $pegawai = Employee::findOrFail($id)->makeVisible('gaji_pokok');

        return view('admin.pegawai-edit', compact('pegawai'))
            ->with('admin', $this->admin());
    }

    public function update(Request $request, int $id)
    {
        $pegawai = Employee::findOrFail($id);

        $validated = $request->validate($this->validationRules($id));

        $foto = $request->file('foto');
        if (
            $foto !== null &&
            $foto->getError() === UPLOAD_ERR_OK &&
            $foto->getSize() > 0
        ) {
            if ($pegawai->foto) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $validated['foto'] = $foto->store('pegawai/foto', 'public');
        } else {
            unset($validated['foto']);
        }

        $validated['is_aktif'] = $request->has('is_aktif');

        if (! in_array($validated['status_kepegawaian'], ['Kontrak', 'Magang'])) {
            $validated['tanggal_berakhir_kontrak'] = null;
        }

        $pegawai->update($validated);

        return redirect()->route('pegawai.show', $pegawai->id)
            ->with('success', "Data {$pegawai->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $pegawai = Employee::findOrFail($id);
        $nama    = $pegawai->nama_lengkap;

        if ($pegawai->foto) {
            Storage::disk('public')->delete($pegawai->foto);
        }

        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', "Pegawai {$nama} berhasil dihapus.");
    }
}