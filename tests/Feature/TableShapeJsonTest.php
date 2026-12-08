<?php

declare(strict_types=1);

use Filagora\Core\Schema\TableShape;
use Filagora\Core\Support\Tables;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

it('reads a MariaDB JSON column as the longtext it is stored as, whatever the framework calls it', function () {
    Schema::create(Tables::name('shape_json'), fn (Blueprint $table) => $table->json('data'));

    try {
        expect(TableShape::inspect('shape_json')->columns['data']['type'])->toBe('longtext');
    } finally {
        Schema::drop(Tables::name('shape_json'));
    }
});
