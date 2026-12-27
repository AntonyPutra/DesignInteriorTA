<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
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

        $portfolios = $query->paginate(6)->withQueryString();

        return view('public.portfolio.index', compact('categories', 'portfolios', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $portfolio = Portfolio::with(['category', 'images'])
            ->where('status', 'published')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                  ->orWhere('slug', 'like', $slug . '-%');
            })
            ->firstOrFail();

        // Portofolio terkait (exact match kategori yang sama, proyek terbaru, beda id)
        $related = $portfolio->portfolio_category_id
            ? Portfolio::published()
                ->with('category')
                ->where('portfolio_category_id', $portfolio->portfolio_category_id)
                ->where('id', '!=', $portfolio->id)
                ->latest()
                ->take(3)
                ->get()
            : collect();

        return view('public.portfolio.show', compact('portfolio', 'related'));
    }
}
