<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The admin dashboard windows `pireps` by date on every load: the stat cards
 * and the pilot-hours chart on `submitted_at`, the per-day trend charts on
 * `created_at` (laravel-trend's default date column). Without an index each of
 * those widgets scans the whole table to read one period.
 */
return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('pireps', function (Blueprint $table): void {
            $table->index('submitted_at');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('pireps', function (Blueprint $table): void {
            $table->dropIndex(['submitted_at']);
            $table->dropIndex(['created_at']);
        });
    }
};
