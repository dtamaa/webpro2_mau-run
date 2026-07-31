<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nik', 20)->unique();
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('nomor_hp', 20);
            $table->enum('jenis_kelamin', ['Laki-Laki', 'Perempuan']);
            $table->enum('ukuran_jersey', ['S', 'M', 'L', 'XL', 'XXL']);
            $table->string('kode_kupon')->nullable();
            $table->decimal('harga_setelah_diskon', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
