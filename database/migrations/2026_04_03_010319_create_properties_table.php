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
        Schema::create('properties', function (Blueprint $table) {

            $table->id();

            $table->string('name');
            $table->string('type');
            $table->string('owner')->nullable();

            $table->text('address');

            $table->integer('units')->default(0);
            $table->integer('floors')->default(0);
            $table->integer('occupied')->default(0);

            $table->decimal('rent', 12, 2)->default(0);
            $table->decimal('expenses', 12, 2)->default(0);

            $table->string('status')->default('Active');

            $table->date('built')->nullable();

            $table->string('manager')->nullable();

            $table->text('amenities')->nullable();
            $table->text('notes')->nullable();

            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};