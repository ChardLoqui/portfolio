<?php

use Illuminate\Support\Facades\Route;

// Every URL boots the Vue single-page app. Videos and reels live in
// resources/js/data/works.json, so the site also works as static files
// on GitHub Pages (see app/Console/Commands/ExportSite.php).
Route::view('/{any?}', 'app')->where('any', '.*');
