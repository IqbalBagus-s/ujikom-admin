<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Employee extends Model
{
    use SoftDeletes;

    protected $table = 'employees';

    protected $fillable = [
        // Identitas
        'nip',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'usia', 
        'jenis_kelamin',
        'agama',
        'status_pernikahan',
        'no_ktp',
        'no_telpon',
        'email',
        'alamat',

        // Pendidikan
        'pendidikan_terakhir',
        'jurusan',
        'nama_institusi',
        'tahun_lulus',

        // Pekerjaan
        'jabatan',
        'departemen',
        'divisi',
        'tanggal_masuk',
        'status_kepegawaian',
        'tanggal_berakhir_kontrak',
        'gaji_pokok',

        // Lainnya
        'foto',
        'is_aktif',
        'tanggal_nonaktif',
        'alasan_nonaktif',
    ];

    protected $hidden = [
        'gaji_pokok',
    ];

    protected $casts = [
        'tanggal_lahir'            => 'date',
        'tanggal_masuk'            => 'date',
        'tanggal_berakhir_kontrak' => 'date',
        'tanggal_nonaktif'         => 'date',
        'gaji_pokok'               => 'decimal:2',
        'is_aktif'                 => 'boolean',
        'deleted_at'               => 'datetime',
        'usia'                     => 'integer', 
    ];

    /*
    |--------------------------------------------------------------------------
    | AUTO HITUNG USIA (MODEL EVENT)
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        // Saat create
        static::creating(function ($employee) {
            if ($employee->tanggal_lahir) {
                $employee->usia = Carbon::parse($employee->tanggal_lahir)->age;
            }
        });

        // Saat update
        static::updating(function ($employee) {
            if ($employee->isDirty('tanggal_lahir')) {
                $employee->usia = Carbon::parse($employee->tanggal_lahir)->age;
            }
        });
    }

    // ─── Scopes ───────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }

    public function scopeNonAktif($query)
    {
        return $query->where('is_aktif', false);
    }

    public function scopeByDepartemen($query, string $departemen)
    {
        return $query->where('departemen', $departemen);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status_kepegawaian', $status);
    }

    // ─── Accessors ────────────────────────────────────────

    public function getMasaKerjaAttribute(): string
    {
        $diff = $this->tanggal_masuk->diff(now());
        return "{$diff->y} tahun {$diff->m} bulan";
    }

    public function getJenisKelaminLengkapAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}