
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_desain', function (Blueprint $table) {
            $table->id('id_pengajuan');

            $table->foreignId('id_pengguna')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('nama_desain');
            $table->text('deskripsi');
            $table->string('gambar_desain')->nullable();
            $table->enum('status', [
                'menunggu',
                'diterima',
                'ditolak'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_desain');
    }
};
