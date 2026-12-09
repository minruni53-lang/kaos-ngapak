
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail_pesanan');

            $table->foreignId('id_pesanan')
                  ->constrained('pesanan', 'id_pesanan')
                  ->cascadeOnDelete();

            $table->foreignId('id_produk')
                  ->constrained('produk', 'id_produk')
                  ->cascadeOnDelete();

            $table->integer('jumlah');
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
