<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role', 16)->default('investor');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_anonymous')->default(true);
            $table->unsignedBigInteger('capital_cents')->default(0);
            // SHA-256 of the token in the e-mailed link; the link itself is never stored.
            $table->string('invitation_token', 64)->nullable()->unique();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->rememberToken();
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

        Schema::create('capital_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount_cents');
            $table->string('note', 120)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('key', 32)->unique();
            $table->string('name_en');
            $table->string('name_mk');
            $table->decimal('historical_return', 5, 1);
            $table->unsignedSmallInteger('sort')->default(0);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('location_en');
            $table->string('location_mk');
            $table->unsignedBigInteger('invested');      // cents
            $table->unsignedBigInteger('target_value');  // cents
            $table->decimal('target_return', 5, 1);
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('status', 16)->default('active')->index();
            $table->string('image');
            $table->string('before_image')->nullable();
            $table->json('gallery')->nullable();
            $table->text('description_en');
            $table->text('description_mk');
            $table->timestamps();
        });

        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 80)->nullable();
            $table->unsignedBigInteger('total_cents');
            $table->string('status', 16)->default('pending')->index();
            $table->timestamp('submitted_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('admin_note', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('investment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained();
            $table->unsignedBigInteger('amount_cents');
            $table->unique(['investment_id', 'project_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 48);
            $table->string('subject');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['audit_logs', 'investment_items', 'investments', 'projects', 'categories', 'capital_grants', 'sessions', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
