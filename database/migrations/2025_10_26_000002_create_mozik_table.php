<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mozik', function (Blueprint $table) {
            $table->id();
            $table->string('nev');
            $table->string('varos');
            $table->integer('ferohely');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('mozik');
    }
};
