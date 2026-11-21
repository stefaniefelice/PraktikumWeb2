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
        if (! Schema::hasColumn('projects', 'slug')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('slug')->nullable()->unique()->after('title');
            });
        }

        if (! Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('slug')->nullable()->unique()->after('name');
            });
        }

        foreach (DB::table('projects')->whereNull('slug')->get() as $project) {
            DB::table('projects')->where('id', $project->id)
                ->update(['slug' => Str::slug($project->title).'-'.$project->id]);
        }

        foreach (DB::table('categories')->whereNull('slug')->get() as $category) {
            DB::table('categories')->where('id', $category->id)
                ->update(['slug' => Str::slug($category->name)]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('projects', 'slug')) {
            Schema::table('projects', fn (Blueprint $table) => $table->dropColumn('slug'));
        }

        if (Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('slug'));
        }
    }
};