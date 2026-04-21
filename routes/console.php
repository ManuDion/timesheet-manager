<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about-demo', function () {
    $this->info('Timesheet Manager Laravel 12 - environnement de démonstration.');
})->purpose('Afficher les informations du projet de démonstration');
