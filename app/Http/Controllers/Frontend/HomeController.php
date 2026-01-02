<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tour;
use App\Models\FeatureBlock;
use App\Models\FeatureBlocksSectionTranslation;
use App\Models\FeatureBlocksSectionSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $tours = Tour::where('status', 'published')
            ->with(['categories', 'category', 'images', 'primaryImage', 'translations', 'pricings', 'promotions'])
            ->latest()
            ->take(6)
            ->get();
        
        $categories = Category::withCount('tours')
            ->with(['translations', 'images'])
            ->orderBy('name')
            ->get();
        
        // Popular cities based on number of published tours
        $popularCities = Tour::where('status', 'published')
            ->select('location', DB::raw('COUNT(*) as tours_count'))
            ->groupBy('location')
            ->orderByDesc('tours_count')
            ->take(8)
            ->get();
        
        // Feature blocks
        $featureBlocks = FeatureBlock::active()->with('translations')->take(4)->get();
        
        // Section translations
        $currentLocale = app()->getLocale();
        $sectionTranslation = FeatureBlocksSectionTranslation::getForLocale($currentLocale);
        $sectionTitle = $sectionTranslation?->title ?? '';
        $sectionDescription = $sectionTranslation?->description ?? '';
        
        // Section settings (container background color)
        $sectionSettings = FeatureBlocksSectionSetting::getSettings();
        
        // Generate popular keywords/tags from tours
        $popularKeywords = $this->getPopularKeywords();
        
        return view('frontend.home', compact('tours', 'categories', 'popularCities', 'featureBlocks', 'sectionTitle', 'sectionDescription', 'sectionSettings', 'popularKeywords'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $tours = Tour::where('category_id', $category->id)
            ->where('status', 'published')
            ->with(['images'])
            ->latest()
            ->paginate(12);
        
        return view('frontend.category', compact('category', 'tours'));
    }

    /**
     * Get popular keywords/tags from tours
     * Combines locations, categories, and meta_keywords
     */
    private function getPopularKeywords($limit = 30)
    {
        $keywords = collect();
        
        // Get keywords from locations (with count)
        $locationKeywords = Tour::where('status', 'published')
            ->select('location', DB::raw('COUNT(*) as count'))
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->groupBy('location')
            ->orderByDesc('count')
            ->take(15)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->location,
                    'type' => 'location',
                    'count' => $item->count,
                    'url' => route('tours.index', ['location' => $item->location])
                ];
            });
        
        $keywords = $keywords->merge($locationKeywords);
        
        // Get keywords from categories (with count)
        $categoryKeywords = Category::withCount('tours')
            ->whereHas('tours', function ($query) {
                $query->where('status', 'published');
            })
            ->orderByDesc('tours_count')
            ->take(10)
            ->get()
            ->map(function ($category) {
                return [
                    'name' => translate_model($category, 'name'),
                    'type' => 'category',
                    'count' => $category->tours_count,
                    'url' => route('tours.index', ['category' => $category->slug])
                ];
            });
        
        $keywords = $keywords->merge($categoryKeywords);
        
        // Get keywords from meta_keywords field (if exists)
        $metaKeywords = Tour::where('status', 'published')
            ->whereNotNull('meta_keywords')
            ->where('meta_keywords', '!=', '')
            ->pluck('meta_keywords')
            ->flatMap(function ($keywordsString) {
                return explode(',', $keywordsString);
            })
            ->map(function ($keyword) {
                return trim($keyword);
            })
            ->filter(function ($keyword) {
                return !empty($keyword) && strlen($keyword) > 2;
            })
            ->countBy()
            ->sortDesc()
            ->take(10)
            ->map(function ($count, $keyword) {
                return [
                    'name' => $keyword,
                    'type' => 'keyword',
                    'count' => $count,
                    'url' => route('tours.index', ['location' => $keyword])
                ];
            })
            ->values();
        
        $keywords = $keywords->merge($metaKeywords);
        
        // Remove duplicates, sort by count, and limit
        $uniqueKeywords = $keywords->unique('name')
            ->sortByDesc('count')
            ->take($limit)
            ->values();
        
        return $uniqueKeywords;
    }
}
