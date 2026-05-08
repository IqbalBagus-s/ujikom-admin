<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('id_ID');

        $agama = [
            'Islam',
            'Kristen',
            'Katolik',
            'Hindu',
            'Buddha',
            'Konghucu'
        ];

        $pendidikan = [
            'SMA/SMK',
            'D3',
            'D4',
            'S1',
            'S2'
        ];

        // DIHAPUS: Honorer
        $statusPegawai = [
            'Tetap',
            'Kontrak',
            'Magang'
        ];

        $departemen = [
            'IT',
            'HRD',
            'Produksi',
            'Finance',
            'Marketing',
            'Quality Assurance',
            'Logistik',
            'Purchasing',
            'Engineering'
        ];

        $jabatan = [
            'Staff',
            'Admin',
            'Operator Produksi',
            'HR Officer',
            'Software Engineer',
            'Data Analyst',
            'Supervisor',
            'Finance Officer',
            'Quality Control',
            'Manager'
        ];

        $jurusanList = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknik Industri',
            'Manajemen',
            'Akuntansi',
            'Teknik Mesin',
            'Teknik Elektro',
            'Statistika',
            'Psikologi',
            'Ilmu Komunikasi'
        ];

        $universitas = [
            'Universitas Airlangga',
            'ITS Surabaya',
            'UPN Veteran Jawa Timur',
            'Universitas Brawijaya',
            'Universitas Negeri Surabaya',
            'Universitas Gadjah Mada',
            'Institut Teknologi Bandung',
            'Universitas Diponegoro',
            'Universitas Indonesia'
        ];

        $kota = [
            'Surabaya',
            'Sidoarjo',
            'Malang',
            'Gresik',
            'Pasuruan',
            'Mojokerto',
            'Jombang',
            'Lamongan'
        ];

        for ($i = 1; $i <= 100; $i++) {

            $tglLahir = Carbon::instance(
                $faker->dateTimeBetween('-45 years', '-20 years')
            );

            $usia = $tglLahir->age;

            $tglMasuk = Carbon::instance(
                $faker->dateTimeBetween('-10 years', 'now')
            );

            $status = $faker->randomElement($statusPegawai);

            $tglKontrak = null;

            // Hanya pegawai kontrak yang punya tanggal berakhir kontrak
            if ($status == 'Kontrak') {
                $tglKontrak = (clone $tglMasuk)->addYears(rand(1, 2));
            }

            $pend = $faker->randomElement($pendidikan);

            $jurusan = in_array($pend, ['SMA/SMK'])
                ? null
                : $faker->randomElement($jurusanList);

            $institusi = in_array($pend, ['SMA/SMK'])
                ? $faker->company() . ' High School'
                : $faker->randomElement($universitas);

            DB::table('employees')->insert([

                'nip' => 'EMP' . str_pad($i, 5, '0', STR_PAD_LEFT),

                'nama_lengkap' => $faker->name,

                'tempat_lahir' => $faker->randomElement($kota),

                'tanggal_lahir' => $tglLahir,

                'usia' => $usia,

                'jenis_kelamin' => $faker->randomElement(['L', 'P']),

                'agama' => $faker->randomElement($agama),

                'status_pernikahan' => $faker->randomElement([
                    'Belum Menikah',
                    'Menikah',
                    'Cerai'
                ]),

                'no_ktp' => $faker->unique()->numerify('################'),

                'no_telpon' => $faker->phoneNumber,

                'email' => $faker->unique()->safeEmail,

                'alamat' => $faker->address,

                'pendidikan_terakhir' => $pend,

                'jurusan' => $jurusan,

                'nama_institusi' => $institusi,

                'tahun_lulus' => rand(2005, 2023),

                'jabatan' => $faker->randomElement($jabatan),

                'departemen' => $faker->randomElement($departemen),

                'divisi' => 'Divisi ' . $faker->numberBetween(1, 5),

                'tanggal_masuk' => $tglMasuk,

                'status_kepegawaian' => $status,

                'tanggal_berakhir_kontrak' => $tglKontrak,

                'gaji_pokok' => $faker->numberBetween(4000000, 15000000),

                'foto' => null,

                'is_aktif' => true,

                'tanggal_nonaktif' => null,

                'alasan_nonaktif' => null,

                'created_at' => now(),

                'updated_at' => now(),
            ]);
        }
    }
}