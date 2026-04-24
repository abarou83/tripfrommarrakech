<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tour;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Génère le sitemap.xml pour le SEO';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Génération du sitemap.xml...');

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        // Page d'accueil
        $sitemap .= $this->generateUrl(url('/'), '1.0', 'daily');

        // Page tours
        $sitemap .= $this->generateUrl(route('tours.index'), '0.9', 'daily');

        // Catégories
        $categories = Category::all();
        foreach ($categories as $category) {
            $sitemap .= $this->generateUrl(
                route('category.show', $category->url_key),
                '0.8',
                'weekly',
                $category->updated_at
            );
        }
        $this->info("✅ {$categories->count()} catégories ajoutées");

        // Locations (villes)
        $locations = Tour::where('status', 'published')
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->select('location', DB::raw('MAX(updated_at) as last_updated'))
            ->groupBy('location')
            ->get();
        foreach ($locations as $loc) {
            $sitemap .= $this->generateUrl(
                route('tours.location', urlencode($loc->location)),
                '0.7',
                'weekly',
                $loc->last_updated ? \Carbon\Carbon::parse($loc->last_updated) : null
            );
        }
        $this->info("✅ {$locations->count()} locations ajoutées");

        // Tours publiés
        $tours = Tour::where('status', 'published')->get();
        foreach ($tours as $tour) {
            $sitemap .= $this->generateUrl(
                route('tours.show', $tour->url_key),
                '0.9',
                'weekly',
                $tour->updated_at
            );
        }
        $this->info("✅ {$tours->count()} tours ajoutés");

        $sitemap .= '</urlset>';

        // Enregistrer le fichier
        File::put(public_path('sitemap.xml'), $sitemap);

        $this->info('✅ Sitemap généré avec succès : ' . public_path('sitemap.xml'));
        $this->info('📍 Accessible à : ' . url('/sitemap.xml'));

        return Command::SUCCESS;
    }

    /**
     * Génère une URL pour le sitemap
     */
    private function generateUrl($loc, $priority = '0.5', $changefreq = 'monthly', $lastmod = null)
    {
        $url = '  <url>' . PHP_EOL;
        $url .= '    <loc>' . htmlspecialchars($loc) . '</loc>' . PHP_EOL;
        
        if ($lastmod) {
            $url .= '    <lastmod>' . $lastmod->toAtomString() . '</lastmod>' . PHP_EOL;
        }
        
        $url .= '    <changefreq>' . $changefreq . '</changefreq>' . PHP_EOL;
        $url .= '    <priority>' . $priority . '</priority>' . PHP_EOL;
        $url .= '  </url>' . PHP_EOL;

        return $url;
    }
}
