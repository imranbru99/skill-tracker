<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_marks', function (Blueprint $table) {
            $table->id();
            $table->string('skill');
            $table->string('level');
            $table->date('practiced_on')->nullable();
            $table->string('next_drill');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_marks');
    }
};
