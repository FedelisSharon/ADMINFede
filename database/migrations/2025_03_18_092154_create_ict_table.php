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
        Schema::create('ict', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            
            $table->string('email'); // Email address
            $table->string('password'); // Phone number
            $table->string('name'); // Name
            $table->timestamps(); // created_at and updated_at timestamps
        });
            
      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ict');
    }
};