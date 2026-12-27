<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Services\PortfolioSearchService;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $categories = PortfolioCategory::active()
            ->withCount(['portfolios' => function ($q) {
                $q->published();
            }])
            ->get();

        $query = Portfolio::published()->with('category')->latest();

        // Filter berdasarkan category slug
        $activeCategory = $request->get('category', 'all');
        if ($activeCategory && $activeCategory !== 'all') {
            $query->whereHas('category', function ($q) use ($activeCategory) {
                $q->where('slug', $activeCategory);
            });
        }

        $portfolios = $query->paginate(9)->withQueryString();

        return view('public.portfolio.index', compact('categories', 'portfolios', 'activeCategory'));
    }

    public function show(string $slug, PortfolioSearchService $searchService)
    {
        $portfolio = Portfolio::with(['category', 'images'])
            ->where('status', 'published')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                  ->orWhere('slug', 'like', $slug . '-%');
            })
            ->firstOrFail();

        // Portofolio terkait berbasis kemiripan semantik (exact match kategori, beda id, top 3)
        $related = $searchService->findRelated($portfolio, 3);

        return view('public.portfolio.show', compact('portfolio', 'related'));
    }
}
