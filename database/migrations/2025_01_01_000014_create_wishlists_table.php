<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('wishlistable_type');
            $table->unsignedBigInteger('wishlistable_id');
            $table->timestamps();

            $table->unique(['customer_id', 'wishlistable_type', 'wishlistable_id']);
            $table->index(['wishlistable_type', 'wishlistable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
