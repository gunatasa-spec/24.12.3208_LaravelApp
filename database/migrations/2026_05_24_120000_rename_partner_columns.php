<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('partners')) {
            return;
        }

        Schema::table('partners', function (Blueprint $table) {
            if (!Schema::hasColumn('partners', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('partners', 'logo_url')) {
                $table->string('logo_url')->nullable();
            }
        });

        if (Schema::hasColumn('partners', 'nama')) {
            DB::table('partners')->update(['name' => DB::raw('nama')]);
        }

        if (Schema::hasColumn('partners', 'logo')) {
            DB::table('partners')->update(['logo_url' => DB::raw('logo')]);
        }

        Schema::table('partners', function (Blueprint $table) {
            if (Schema::hasColumn('partners', 'nama')) {
                $table->dropColumn('nama');
            }
            if (Schema::hasColumn('partners', 'logo')) {
                $table->dropColumn('logo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('partners')) {
            return;
        }

        Schema::table('partners', function (Blueprint $table) {
            if (!Schema::hasColumn('partners', 'nama')) {
                $table->string('nama')->nullable();
            }
            if (!Schema::hasColumn('partners', 'logo')) {
                $table->string('logo')->nullable();
            }
        });

        if (Schema::hasColumn('partners', 'name')) {
            DB::table('partners')->update(['nama' => DB::raw('name')]);
        }

        if (Schema::hasColumn('partners', 'logo_url')) {
            DB::table('partners')->update(['logo' => DB::raw('logo_url')]);
        }

        Schema::table('partners', function (Blueprint $table) {
            if (Schema::hasColumn('partners', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('partners', 'logo_url')) {
                $table->dropColumn('logo_url');
            }
        });
    }
};
