<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom yang tidak perlu dari default Laravel
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
            
            // Tambah kolom sesuai gambar
            if (!Schema::hasColumn('users', 'nis')) {
                $table->string('nis')->unique()->after('id');
            }
            
            if (!Schema::hasColumn('users', 'kelas')) {
                $table->string('kelas')->after('name');
            }
            
            if (!Schema::hasColumn('users', 'jurusan')) {
                $table->string('jurusan')->after('kelas');
            }
            
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'siswa'])->default('siswa')->after('password');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nis', 'kelas', 'jurusan', 'role']);
            $table->timestamp('email_verified_at')->nullable();
        });
    }
};