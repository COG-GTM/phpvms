<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    $this->migration = require database_path('migrations/2026_12_06_000001_add_dashboard_date_indexes_to_pireps.php');
});

it('indexes the dates the dashboard windows pireps on', function (): void {
    $indexed = collect(Schema::getIndexes('pireps'))->pluck('columns');

    expect($indexed)->toContainEqual(['submitted_at'])->toContainEqual(['created_at']);
});

it('drops both indexes on rollback and restores them on re-run', function (): void {
    $this->migration->down();

    $names = collect(Schema::getIndexes('pireps'))->pluck('name');
    expect($names)->not->toContain('pireps_submitted_at_index')->not->toContain('pireps_created_at_index');

    $this->migration->up();

    $names = collect(Schema::getIndexes('pireps'))->pluck('name');
    expect($names)->toContain('pireps_submitted_at_index')->toContain('pireps_created_at_index');
});
