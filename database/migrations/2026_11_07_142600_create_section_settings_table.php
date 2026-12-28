<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('show_about')->default(true);
            $table->boolean('show_experience')->default(true);
            $table->boolean('show_skills')->default(true);
            $table->boolean('show_education')->default(true);
            $table->boolean('show_projects')->default(true);
            $table->boolean('show_contact')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_settings');
    }
};
