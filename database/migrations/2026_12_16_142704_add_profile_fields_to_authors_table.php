<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            if (! Schema::hasColumn('authors', 'nationality')) {
                $table->string('nationality', 100)->nullable()->after('last_name');
            }
            if (! Schema::hasColumn('authors', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('nationality');
            }
            if (! Schema::hasColumn('authors', 'bio')) {
                $table->text('bio')->nullable()->after('birth_date');
            }
            if (! Schema::hasColumn('authors', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('bio');
            }
        });
    }

    public function down(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            foreach (['nationality', 'birth_date', 'bio', 'photo_path'] as $col) {
                if (Schema::hasColumn('authors', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};