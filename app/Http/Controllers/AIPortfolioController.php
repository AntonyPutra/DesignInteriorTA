<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Services\PortfolioSearchService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AIPortfolioController extends Controller
{
    /**
     * Tampilkan halaman Pencarian Portofolio Cerdas dengan Algoritma Hybrid
     * (AI Query Expansion + TF-IDF & Cosine Similarity + SAW Weighted Scoring).
     */
    public function index(Request $request, PortfolioSearchService $searchService)
    {
        $categories = PortfolioCategory::active()->get();
        $activeCategory = $request->get('category', 'all');
        $aiPrompt = trim((string) $request->get('ai_search', ''));
        $isDebug = $request->boolean('debug') || $request->get('debug') === '1';
        $searchMetadata = null;

        if ($aiPrompt !== '') {
            // Eksekusi Hybrid Information Retrieval
            $searchResponse = $searchService->search($aiPrompt, $activeCategory);
            $rankedCollection = $searchResponse['results'];

            // Jika dipanggil via API atau query ?json=1
            if ($request->expectsJson() || $request->has('json')) {
                return response()->json([
                    'success' => true,
                    'query' => $aiPrompt,
                    'query_expansion' => $searchResponse['query_expansion'],
                    'metrics' => $searchResponse['metrics'],
                    'data' => $rankedCollection,
                ]);
            }

            // Paginasi koleksi hasil ranking secara presisi
            $perPage = 9;
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $currentPageItems = $rankedCollection->slice(($currentPage - 1) * $perPage, $perPage)->values();

            $portfolios = new LengthAwarePaginator(
                $currentPageItems,
                $rankedCollection->count(),
                $perPage,
                $currentPage,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'query' => $request->query(),
                ]
            );

            $searchMetadata = [
                'query_expansion' => $searchResponse['query_expansion'],
                'metrics' => $searchResponse['metrics'],
            ];
        } else {
            // Filter kategori reguler
            $query = Portfolio::published()->with('category')->latest();

            if ($activeCategory !== 'all') {
                $query->whereHas('category', function ($q) use ($activeCategory) {
                    $q->where('slug', $activeCategory);
                });
            }

            $portfolios = $query->paginate(9)->withQueryString();
        }

        return view('ai-portfolio', compact(
            'categories',
            'portfolios',
            'activeCategory',
            'aiPrompt',
            'searchMetadata',
            'isDebug'
        ));
    }
}
