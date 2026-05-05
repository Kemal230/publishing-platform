<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function __construct(private ApiService $api) {}

    public function index(Request $request)
    {
        $params = array_filter([
            'search'      => $request->search,
            'nationality' => $request->nationality,
            'sort_by'     => $request->sort_by,
            'sort_dir'    => $request->sort_dir,
            'per_page'    => $request->per_page ?? 10,
            'page'        => $request->page ?? 1,
        ]);

        $result = $this->api->get('authors', $params);

        if ($result['status'] === 401) {
            return redirect()->route('login');
        }

        return view('authors.index', [
            'authors'  => $result['body']['data'] ?? [],
            'meta'     => $result['body']['meta'] ?? [],
            'links'    => $result['body']['links'] ?? [],
            'filters'  => $request->only('search', 'nationality', 'sort_by', 'sort_dir', 'per_page'),
        ]);
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'nullable|email',
            'bio'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
        ]);

        $result = $this->api->post('authors', array_filter($validated, fn($v) => $v !== null && $v !== ''));

        if (in_array($result['status'], [200, 201]) && $result['body']['status']) {
            return redirect()->route('authors.index')->with('success', 'Author berhasil ditambahkan!');
        }

        $errors = $result['body']['errors'] ?? [];
        return back()->withErrors($errors)->withInput()->with('error', $result['body']['message'] ?? 'Gagal menyimpan author.');
    }

    public function show(int $id)
    {
        $result = $this->api->get("authors/{$id}");
        if ($result['status'] === 404) {
            abort(404);
        }
        return view('authors.show', ['author' => $result['body']['data'] ?? []]);
    }

    public function edit(int $id)
    {
        $result = $this->api->get("authors/{$id}");
        if ($result['status'] === 404) {
            abort(404);
        }
        return view('authors.edit', ['author' => $result['body']['data'] ?? []]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'nullable|email',
            'bio'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
        ]);

        $result = $this->api->put("authors/{$id}", $validated);

        if ($result['status'] === 200 && $result['body']['status']) {
            return redirect()->route('authors.index')->with('success', 'Author berhasil diperbarui!');
        }

        $errors = $result['body']['errors'] ?? [];
        return back()->withErrors($errors)->withInput()->with('error', $result['body']['message'] ?? 'Gagal memperbarui author.');
    }

    public function destroy(int $id)
    {
        $result = $this->api->delete("authors/{$id}");

        if ($result['status'] === 200) {
            return redirect()->route('authors.index')->with('success', 'Author berhasil dihapus.');
        }

        return redirect()->route('authors.index')->with('error', $result['body']['message'] ?? 'Gagal menghapus author.');
    }
}
