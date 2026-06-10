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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Relasi ke tabel kategori
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('indication')->nullable(); // Keluhan/indikasi penyakit
            $table->text('composition')->nullable(); // Kandungan obat
            $table->text('dosage')->nullable(); // Dosis pemakaian
            $table->text('side_effects')->nullable(); // Efek samping
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->boolean('needs_prescription')->default(false); // true jika butuh resep dokter
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
