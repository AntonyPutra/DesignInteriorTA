<?php

namespace App\Http\Controllers;

use App\Models\PortfolioCategory;
use App\Services\PortfolioSearchService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AIPortfolioController extends Controller
{
    public function index(Request $request, PortfolioSearchService $searchService)
    {
        $categories = PortfolioCategory::active()->get();
        $activeCategory = (string) $request->get('category', 'all');
        $aiPrompt = trim((string) $request->get('ai_search', ''));

        // Mode evaluasi hanya aktif jika ?debug=1 DAN user login sebagai administrator
        $debug = ($request->boolean('debug') || $request->get('debug') === '1') && auth()->check();

        $searchOutput = $searchService->search($aiPrompt, $activeCategory);
        $allResults = $searchOutput['results'];

        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $allResults->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $portfolios = new LengthAwarePaginator(
            $currentItems,
            $allResults->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->except('page'),
            ]
        );

        $searchMetadata = $aiPrompt !== '' ? [
            'vector_source' => $searchOutput['vector_source'],
            'preprocessed_query' => $searchOutput['preprocessed_query'],
            'tokens' => $searchOutput['tokens'],
            'expanded_tokens' => $searchOutput['expanded_tokens'],
            'total_candidates' => $searchOutput['total_candidates'],
            'matched_count' => $searchOutput['matched_count'],
            'elapsed_ms' => $searchOutput['elapsed_ms'],
        ] : null;

        if ($request->expectsJson() || $request->boolean('json')) {
            $payload = [
                'query' => $aiPrompt,
                'category' => $activeCategory,
                'total' => $portfolios->total(),
                'current_page' => $portfolios->currentPage(),
                'last_page' => $portfolios->lastPage(),
                'data' => $portfolios->getCollection()->map(function ($item) use ($debug) {
                    $row = [
                        'id' => $item->id,
                        'title' => $item->title,
                        'slug' => $item->slug,
                        'category' => optional($item->category)->name,
                        'room_type' => $item->room_type,
                        'design_style' => $item->design_style,
                        'project_type' => $item->project_type,
                        'location' => $item->location,
                    ];

                    if ($debug && isset($item->similarity_score)) {
                        $row['similarity_score'] = $item->similarity_score;
                    }

                    return $row;
                }),
            ];

            if ($debug && $searchMetadata) {
                $payload['debug'] = $searchMetadata;
            }

            return response()->json($payload);
        }

        return view('ai-portfolio', compact(
            'categories',
            'portfolios',
            'activeCategory',
            'aiPrompt',
            'searchMetadata',
            'debug'
        ));
    }
}
