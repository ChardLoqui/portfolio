<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Writes the site as plain files for GitHub Pages.
 *
 * Run `npm run build` first. Set ASSET_URL to the address the site will
 * live at (e.g. https://chardloqui.github.io/portfolio) so links and
 * assets point to the right folder.
 */
#[Signature('site:export {--out=dist : Folder to write the static site to}')]
#[Description('Export the portfolio as static files for GitHub Pages')]
class ExportSite extends Command
{
    public function handle(): int
    {
        if (File::exists(public_path('hot'))) {
            $this->error('public/hot exists (npm run dev is running or was left behind). Stop it, delete public/hot, then run npm run build.');

            return self::FAILURE;
        }

        if (! File::exists(public_path('build/manifest.json'))) {
            $this->error('No production build found. Run npm run build first.');

            return self::FAILURE;
        }

        $out = base_path($this->option('out'));
        File::deleteDirectory($out);
        File::ensureDirectoryExists($out);

        $html = view('app')->render();
        File::put("$out/index.html", $html);
        File::put("$out/404.html", $html);   // lets /about and /contact load directly on Pages
        File::put("$out/.nojekyll", '');

        File::copyDirectory(public_path('build'), "$out/build");
        File::copyDirectory(public_path('images'), "$out/images");
        foreach (['favicon.ico', 'robots.txt'] as $file) {
            if (File::exists(public_path($file))) {
                File::copy(public_path($file), "$out/$file");
            }
        }

        $this->info("Static site written to {$this->option('out')}/ (base: ".(parse_url(asset('/'), PHP_URL_PATH) ?: '/').')');

        return self::SUCCESS;
    }
}
