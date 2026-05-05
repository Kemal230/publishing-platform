<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class DashboardController extends Controller
{
    public function __construct(private ApiService $api) {}

    public function index()
    {
        $books      = $this->api->get('books', ['per_page' => 1]);
        $authors    = $this->api->get('authors', ['per_page' => 1]);
        $publishers = $this->api->get('publishers', ['per_page' => 1]);

        $stats = [
            'total_books'      => $books['body']['meta']['total'] ?? 0,
            'total_authors'    => $authors['body']['meta']['total'] ?? 0,
            'total_publishers' => $publishers['body']['meta']['total'] ?? 0,
        ];

        $recentBooks = $this->api->get('books', ['per_page' => 5, 'sort_by' => 'created_at', 'sort_dir' => 'desc']);

        return view('dashboard', [
            'stats'       => $stats,
            'recentBooks' => $recentBooks['body']['data'] ?? [],
        ]);
    }
}
