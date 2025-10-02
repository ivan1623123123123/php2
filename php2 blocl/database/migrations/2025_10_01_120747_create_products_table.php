<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // название товара
        $table->text('description')->nullable(); // описание
        $table->decimal('price', 8, 2); // цена (например, 999.99)
        $table->string('image')->nullable(); // путь к изображению
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // связь с категориями
        $table->foreignId('brand_id')->constrained()->onDelete('cascade'); // связь с брендами
        $table->timestamps(); // created_at, updated_at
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
