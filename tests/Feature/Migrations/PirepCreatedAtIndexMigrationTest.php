<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    $this->migration = require database_path('migrations/2026_12_06_000001_add_created_at_index_to_pireps.php');
});

it('indexes the created_at date the dashboard trend charts window pireps on', function (): void {
    $indexed = collect(Schema::getIndexes('pireps'))->pluck('columns');

    expect($indexed)->toContainEqual(['created_at'])->not->toContainEqual(['submitted_at']);
});

it('drops the index on rollback and restores it on re-run', function (): void {
    $this->migration->down();

    $names = collect(Schema::getIndexes('pireps'))->pluck('name');
    expect($names)->not->toContain('pireps_created_at_index');

    $this->migration->up();

    $names = collect(Schema::getIndexes('pireps'))->pluck('name');
    expect($names)->toContain('pireps_created_at_index');
});
