<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom foto dan level
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // 🔹 Data utama user
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // 🔹 Tambahan penting
            $table->string('foto')->nullable(); 
            // contoh isi: users/foto1.jpg

            $table->enum('level', ['admin', 'guru', 'siswa'])
                  ->default('siswa')
                  ->index(); // biar cepat untuk filter login

            // 🔹 Optional tambahan (biar lebih profesional)
            $table->string('phone')->nullable();
            $table->text('alamat')->nullable();

            // 🔹 Laravel default
            $table->rememberToken();
            $table->timestamps();

            // 🔹 Soft delete (opsional, tapi bagus)
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};