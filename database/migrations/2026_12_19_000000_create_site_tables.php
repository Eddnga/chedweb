<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Everything the chedcodes.com website shows, and what visitors send in.
 */
return new class extends Migration
{
    public function up(): void
    {
        // People who can sign in to /admin
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration')->index();
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration')->index();
        });

        // Page text, contact details, photos, SEO: one row per setting
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // "Get found", "Look the part", "Run smoothly"
        Schema::create('service_groups', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('icon', 30)->default('search');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_group_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('summary')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // CHED Ops, NFC cards, and whatever comes next
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('eyebrow')->nullable();          // small line above the name, e.g. "ops.chedcodes.com"
            $table->string('headline')->nullable();         // big line, e.g. "Tap. Share. Done."
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();           // the product page (Markdown)
            $table->string('image')->nullable();
            $table->string('tags')->nullable();             // comma separated
            $table->string('price_label')->nullable();      // "From $25"
            $table->string('price_note')->nullable();       // "per card · team prices"
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();       // empty: the request form on its page
            $table->string('second_button_text')->nullable();
            $table->string('second_button_url')->nullable();
            $table->boolean('is_featured')->default(false); // the blue-tinted card
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->timestamps();
        });

        // Work / portfolio
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('slug')->unique();
            $table->string('what_we_did')->nullable();      // short line under the card
            $table->string('category')->nullable();
            $table->longText('body')->nullable();           // the story (Markdown)
            $table->string('image')->nullable();
            $table->string('url')->nullable();
            $table->string('result')->nullable();           // e.g. "3x more calls in 2 months"
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tag')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();           // Markdown
            $table->string('image')->nullable();
            $table->string('icon', 30)->nullable();         // shown when there is no image
            $table->timestamp('published_at')->nullable();  // empty = draft
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('published_at');
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('name');
            $table->string('role')->nullable();             // "Owner, Viva City Homes"
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        // "Book a free call", "Order cards", product requests
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('need')->nullable();
            $table->text('message')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('page')->nullable();
            $table->string('status', 12)->default('new');   // new, contacted, won, lost
            $table->text('notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        // Newsletter sign-ups
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('source')->nullable();           // which page they signed up on
            $table->string('token', 40)->unique();          // for the unsubscribe link
            $table->timestamp('unsubscribed_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['subscribers', 'enquiries', 'testimonials', 'posts', 'projects', 'products', 'services', 'service_groups',
            'settings', 'cache_locks', 'cache', 'sessions', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
