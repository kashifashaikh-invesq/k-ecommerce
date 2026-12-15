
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

            // Category relationship
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Product information
            $table->string('name', 255)->index();
            $table->string('slug', 255)->unique();
            $table->string('sku', 64)->unique();
            $table->text('description')->nullable();

            // Product image
            $table->string('image', 255)->nullable();

            // Price and stock
            $table->decimal('price', 12, 2)->default(0.00);
            $table->unsignedBigInteger('stock_quantity')->default(0);

            // Status
            $table->boolean('is_active')->default(true)->index();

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
