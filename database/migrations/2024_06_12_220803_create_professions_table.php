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
        // The code looks professions up as 'actor' and as 'Actor'. MySQL ignores the difference, SQLite has to be told to.
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('create table professions (id integer primary key autoincrement not null, title varchar collate nocase not null)');

            return;
        }

        Schema::create('professions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professions');
    }
};
