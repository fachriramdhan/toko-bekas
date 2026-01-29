<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->foreignId('subcategory_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->decimal('price', 12, 2);
    $table->integer('stock')->default(1);
    $table->enum('condition', ['new', 'like_new', 'good', 'fair', 'poor'])->default('good');
    $table->enum('status', ['active', 'sold', 'reserved', 'draft'])->default('active');
    $table->string('whatsapp_link')->nullable();
    $table->string('shopee_link')->nullable();
    $table->integer('views')->default(0);
    $table->softDeletes();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};