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
            'nama_lengkap'      => 'required|string|max:100',
            'email'             => "required|email|max:80|unique:admins,email,{$admin->id}",
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'          => 'nullable|string|min:8|confirmed',
        ]);

        // Handle upload foto
        if ($request->hasFile('foto')) {
            if ($admin->foto) {
                Storage::disk('public')->delete($admin->foto);
            }
            $validated['foto'] = $request->file('foto')
                ->store('admin/foto', 'public');
        } else {
            unset($validated['foto']);
        }

        // Handle password — hanya update jika diisi
        if (filled($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_aktif'] = $request->boolean('is_aktif');
        $admin->update($validated);

        return redirect()->route('admin.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // ══════════════════════════════════════════════════════════════
    // PEGAWAI
    // ══════════════════════════════════════════════════════════════

    public function pegawai()
    {
        $pegawai = Employee::orderBy('nama_lengkap')->paginate(10);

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'                      => 'nullable|string|max:30|unique:employees,nip',
            'nama_lengkap'             => 'required|string|max:100',
            'tempat_lahir'             => 'required|string|max:60',
            'tanggal_lahir'            => 'required|date|before:today',
            'jenis_kelamin'            => 'required|in:L,P',
            'agama'                    => 'nullable|string|max:20',
            'status_pernikahan'        => 'nullable|string|max:30',
            'no_ktp'                   => 'nullable|digits:16|unique:employees,no_ktp',
            'no_telpon'                => 'nullable|string|max:20',
            'email'                    => 'nullable|email|max:80|unique:employees,email',
            'alamat'                   => 'nullable|string',
            'pendidikan_terakhir'      => 'nullable|string|max:10',
            'jurusan'                  => 'nullable|string|max:80',
            'nama_institusi'           => 'nullable|string|max:100',
            'tahun_lulus'              => 'nullable|integer|min:1970|max:' . date('Y'),
            'jabatan'                  => 'required|string|max:80',
            'departemen'               => 'nullable|string|max:80',
            'divisi'                   => 'nullable|string|max:80',
            'tanggal_masuk'            => 'required|date',
            'status_kepegawaian'       => 'required|in:Tetap,Kontrak,Magang',
            'tanggal_berakhir_kontrak' => 'nullable|date|after:tanggal_masuk',
            'gaji_pokok'               => 'nullable|numeric|min:0',
            'foto'                     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_aktif'                 => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('pegawai/foto', 'public');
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

        $validated = $request->validate([
            'nip'                      => "nullable|string|max:30|unique:employees,nip,{$id}",
            'nama_lengkap'             => 'required|string|max:100',
            'tempat_lahir'             => 'required|string|max:60',
            'tanggal_lahir'            => 'required|date|before:today',
            'jenis_kelamin'            => 'required|in:L,P',
            'agama'                    => 'nullable|string|max:20',
            'status_pernikahan'        => 'nullable|string|max:30',
            'no_ktp'                   => "nullable|digits:16|unique:employees,no_ktp,{$id}",
            'no_telpon'                => 'nullable|string|max:20',
            'email'                    => "nullable|email|max:80|unique:employees,email,{$id}",
            'alamat'                   => 'nullable|string',
            'pendidikan_terakhir'      => 'nullable|string|max:10',
            'jurusan'                  => 'nullable|string|max:80',
            'nama_institusi'           => 'nullable|string|max:100',
            'tahun_lulus'              => 'nullable|integer|min:1970|max:' . date('Y'),
            'jabatan'                  => 'required|string|max:80',
            'departemen'               => 'nullable|string|max:80',
            'divisi'                   => 'nullable|string|max:80',
            'tanggal_masuk'            => 'required|date',
            'status_kepegawaian'       => 'required|in:Tetap,Kontrak,Magang',
            'tanggal_berakhir_kontrak' => 'nullable|date|after:tanggal_masuk',
            'gaji_pokok'               => 'nullable|numeric|min:0',
            'foto'                     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_aktif'                 => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($pegawai->foto) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $validated['foto'] = $request->file('foto')
                ->store('pegawai/foto', 'public');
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