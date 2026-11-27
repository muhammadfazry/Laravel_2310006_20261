<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'nohp') && ! Schema::hasColumn('users', 'no_hp')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->renameColumn('nohp', 'no_hp');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'no_hp') && ! Schema::hasColumn('users', 'nohp')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->renameColumn('no_hp', 'nohp');
            });
        }
    }
};
