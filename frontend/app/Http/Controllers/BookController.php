<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private ApiService $api) {}

    public function index(Request $request)
    {
        $params = array_filter([
            'search'       => $request->search,
            'author_id'    => $request->author_id,
            'publisher_id' => $request->publisher_id,
            'genre'        => $request->genre,
            'language'     => $request->language,
            'price_min'    => $request->price_min,
            'price_max'    => $request->price_max,
            'sort_by'      => $request->sort_by,
            'sort_dir'     => $request->sort_dir,
            'per_page'     => $request->per_page ?? 10,
            'page'         => $request->page ?? 1,
        ]);

        $result     = $this->api->get('books', $params);
        $authors    = $this->api->get('authors', ['per_page' => 100]);
        $publishers = $this->api->get('publishers', ['per_page' => 100]);

        return view('books.index', [
            'books'      => $result['body']['data'] ?? [],
            'meta'       => $result['body']['meta'] ?? [],
            'authors'    => $authors['body']['data'] ?? [],
            'publishers' => $publishers['body']['data'] ?? [],
            'filters'    => $request->only('search', 'author_id', 'publisher_id', 'genre', 'language', 'price_min', 'price_max', 'sort_by', 'sort_dir'),
        ]);
    }

    public function create()
    {
        $authors    = $this->api->get('authors', ['per_page' => 100]);
        $publishers = $this->api->get('publishers', ['per_page' => 100]);

        return view('books.create', [
            'authors'    => $authors['body']['data'] ?? [],
            'publishers' => $publishers['body']['data'] ?? [],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'published_date' => 'nullable|date',
            'genre'          => 'nullable|string|max:100',
            'language'       => 'nullable|string|max:50',
            'pages'          => 'nullable|integer|min:1',
            'author_id'      => 'required|integer',
            'publisher_id'   => 'required|integer',
        ]);

        $result = $this->api->post('books', array_filter($validated, fn($v) => $v !== null && $v !== ''));

        if (in_array($result['status'], [200, 201])) {
            return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
        }

        return back()->withErrors($result['body']['errors'] ?? [])->withInput()->with('error', $result['body']['message'] ?? 'Gagal menyimpan buku.');
    }

    public function show(int $id)
    {
        $result = $this->api->get("books/{$id}");
        if ($result['status'] === 404) abort(404);
        return view('books.show', ['book' => $result['body']['data'] ?? []]);
    }

    public function edit(int $id)
    {
        $bookResult = $this->api->get("books/{$id}");
        if ($bookResult['status'] === 404) abort(404);

        $authors    = $this->api->get('authors', ['per_page' => 100]);
        $publishers = $this->api->get('publishers', ['per_page' => 100]);

        return view('books.edit', [
            'book'       => $bookResult['body']['data'] ?? [],
            'authors'    => $authors['body']['data'] ?? [],
            'publishers' => $publishers['body']['data'] ?? [],
        ]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'published_date' => 'nullable|date',
            'genre'          => 'nullable|string|max:100',
            'language'       => 'nullable|string|max:50',
            'pages'          => 'nullable|integer|min:1',
            'author_id'      => 'required|integer',
            'publisher_id'   => 'required|integer',
        ]);

        $result = $this->api->put("books/{$id}", $validated);

        if ($result['status'] === 200) {
            return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
        }

        return back()->withErrors($result['body']['errors'] ?? [])->withInput()->with('error', $result['body']['message'] ?? 'Gagal memperbarui buku.');
    }

    public function destroy(int $id)
    {
        $result = $this->api->delete("books/{$id}");
        if ($result['status'] === 200) {
            return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
        }
        return redirect()->route('books.index')->with('error', $result['body']['message'] ?? 'Gagal menghapus buku.');
    }
}
