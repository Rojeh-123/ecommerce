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
        Schema::create('pr_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pr_id');
            $table->decimal('price', 10, 2);
            $table->integer('qnty')->default(0); // assuming "2nty" was quantity
            $table->decimal('discount', 5, 2)->default(0);
            $table->timestamps();
            $table->unsignedBigInteger('created_by_user_id')->nullable();
            $table->unsignedBigInteger('updated_by_user_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pr_prices');
    }
};
