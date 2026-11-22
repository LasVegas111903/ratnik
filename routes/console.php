<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('ratnik:about', function () {
    $this->info('Ратник — интернет-магазин игрушек.');
});
