<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * NOTE:
 * This application uses JSON flat-file storage (storage/app/products.json)
 * to fulfil the requirement: "data should be saved in an XML/JSON file".
 *
 * No database migration is required to run the app.
 * This file is provided as a reference schema only.
 *
 * If you prefer a DB-backed version, adapt ProductController to use Eloquent
 * and run: php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('product_name', 150);
            $table->unsignedInteger('quantity');
            $table->decimal('price', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
