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
        Schema::create('digital_products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->foreignId('book_id')->nullable()->constrained('books')->nullOnDelete();
            $table->string('preview_image')->nullable();
            $table->string('sample_file')->nullable();
            $table->string('digital_file')->nullable();
            $table->decimal('price', 8, 2)->default(0);
            $table->string('tags')->nullable();
            $table->enum('status', ['published', 'draft'])->default('draft');
            $table->boolean('featured')->default(false);
            $table->boolean('cart_enabled')->default(true);
            $table->integer('download_limit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digital_products');
    }
};
