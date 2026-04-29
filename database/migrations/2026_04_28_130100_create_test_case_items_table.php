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
        Schema::create('test_case_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_module_id')->nullable()->constrained('test_modules')->nullOnDelete();
            $table->string('title');
            $table->text('objective')->nullable();
            $table->text('preconditions')->nullable();
            $table->text('steps')->nullable();
            $table->text('expected_result')->nullable();
            $table->string('priority')->default('media');
            $table->string('status')->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_case_items');
    }
};