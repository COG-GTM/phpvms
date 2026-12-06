<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The admin dashboard's per-day trend charts (hours flown, landing rate) window
 * `pireps` on `created_at`, laravel-trend's default date column; without an
 * index each of them scans the whole table to read one period.
 *
 * `submitted_at` is deliberately left unindexed: an index there would let the
 * planner read `ORDER BY submitted_at DESC` queries (e.g. the previous-flight
 * lookup in PirepFinanceService::payFuelCosts) in index order, which changes
 * which of two equal timestamps comes first.
 */
return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('pireps', function (Blueprint $table): void {
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('pireps', function (Blueprint $table): void {
            $table->dropIndex(['created_at']);
        });
    }
};
