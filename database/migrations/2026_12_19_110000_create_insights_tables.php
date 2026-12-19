<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Visitor insights: a private page-view log (no cookies, no outside trackers) and IP locations */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('path');
            $table->string('title', 160)->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('visitor', 16);          // a daily, anonymous visitor code (IP + browser + day)
            $table->string('referrer', 120)->nullable();
            $table->string('device', 10)->nullable();
            $table->string('browser', 30)->nullable();
            $table->unsignedInteger('ms')->nullable();
            $table->timestamp('created_at')->index();
            $table->index(['visitor', 'created_at']);
        });

        Schema::create('ip_geo', function (Blueprint $table) {
            $table->string('ip', 45)->primary();
            $table->string('country', 80)->nullable();
            $table->string('country_code', 2)->nullable();
            $table->string('region', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('org', 120)->nullable();
            $table->timestamp('looked_up_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ip_geo');
        Schema::dropIfExists('page_views');
    }
};
