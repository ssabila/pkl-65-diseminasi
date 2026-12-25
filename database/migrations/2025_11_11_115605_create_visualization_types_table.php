<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('visualization_types', function (Blueprint $table) {
            $table->id();
            $table->string('type_code', 50);
            $table->string('type_name', 100);
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('visualization_types');
    }
};
