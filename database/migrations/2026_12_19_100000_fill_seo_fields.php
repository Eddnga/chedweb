<?php

use App\Support\SeoDefaults;
use Illuminate\Database\Migrations\Migration;

/** Adds Google titles and descriptions to the starting products and articles where they are still empty */
return new class extends Migration
{
    public function up(): void
    {
        SeoDefaults::apply();
    }

    public function down(): void
    {
        // Nothing to undo: the text stays editable in the admin
    }
};
