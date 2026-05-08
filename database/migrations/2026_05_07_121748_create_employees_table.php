<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // Identitas Pegawai
            $table->string('nip', 20)->unique()->comment('Nomor Induk Pegawai');
            $table->string('nama_lengkap', 100);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');

            // Tambahan usia (hasil perhitungan dari tanggal_lahir)
            $table->unsignedTinyInteger('usia')
                  ->nullable()
                  ->comment('Usia pegawai dihitung otomatis dari tanggal lahir');

            $table->enum('jenis_kelamin', ['L', 'P'])->comment('L = Laki-laki, P = Perempuan');
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']);
            $table->enum('status_pernikahan', ['Belum Menikah', 'Menikah', 'Cerai'])
                  ->default('Belum Menikah');
            $table->string('no_ktp', 20)->unique()->nullable()->comment('Nomor KTP');
            $table->string('no_telpon', 20)->nullable();
            $table->string('email', 100)->unique()->nullable();
            $table->text('alamat')->nullable();

            // Pendidikan
            $table->enum('pendidikan_terakhir', [
                'SD','SMP','SMA/SMK','D1','D2','D3','D4','S1','S2','S3'
            ])->comment('Pendidikan terakhir pegawai');
            $table->string('jurusan', 100)->nullable();
            $table->string('nama_institusi', 150)->nullable()
                  ->comment('Nama sekolah/universitas');
            $table->year('tahun_lulus')->nullable();

            // Pekerjaan
            $table->string('jabatan', 100)->comment('Jabatan / Posisi pegawai');
            $table->string('departemen', 100)->nullable();
            $table->string('divisi', 100)->nullable();
            $table->date('tanggal_masuk')->comment('Tanggal mulai bekerja');
            $table->enum('status_kepegawaian', ['Tetap', 'Kontrak', 'Magang'])
                  ->default('Tetap');
            $table->date('tanggal_berakhir_kontrak')->nullable()
                  ->comment('Hanya diisi untuk pegawai kontrak');
            $table->decimal('gaji_pokok', 15, 2)->nullable();

            // Foto
            $table->string('foto')->nullable()->comment('Path file foto pegawai');

            // Status Aktif
            $table->boolean('is_aktif')->default(true)
                  ->comment('Status aktif/non-aktif pegawai');
            $table->date('tanggal_nonaktif')->nullable();
            $table->string('alasan_nonaktif')->nullable();

            $table->timestamps();
            $table->softDeletes()->comment('Soft delete untuk keamanan data');

            // Index untuk optimasi query
            $table->index('jenis_kelamin');
            $table->index('pendidikan_terakhir');
            $table->index('departemen');
            $table->index('jabatan');
            $table->index('status_kepegawaian');
            $table->index('is_aktif');
            $table->index('tanggal_lahir');
            $table->index('usia'); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};