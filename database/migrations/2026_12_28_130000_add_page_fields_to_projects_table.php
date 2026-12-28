<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->text('description')->nullable()->after('summary');
            $table->json('images')->nullable()->after('tags');
        });

        $usedSlugs = [];

        foreach (DB::table('projects')->orderBy('id')->get(['id', 'title']) as $project) {
            $slug = Str::slug($project->title) ?: 'project';

            if (in_array($slug, $usedSlugs, true)) {
                $slug .= '-'.$project->id;
            }

            $usedSlugs[] = $slug;
            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        }

        Schema::table('projects', fn (Blueprint $table) => $table->unique('slug'));
    }

    public function down(): void
    {
        Schema::table('projects', fn (Blueprint $table) => $table->dropUnique(['slug']));
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn(['slug', 'description', 'images']));
    }
};
