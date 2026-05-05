<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function __construct(private ApiService $api) {}

    public function index(Request $request)
    {
        $params = array_filter([
            'search'           => $request->search,
            'established_year' => $request->established_year,
            'sort_by'          => $request->sort_by,
            'sort_dir'         => $request->sort_dir,
            'per_page'         => $request->per_page ?? 10,
            'page'             => $request->page ?? 1,
        ]);

        $result = $this->api->get('publishers', $params);

        return view('publishers.index', [
            'publishers' => $result['body']['data'] ?? [],
            'meta'       => $result['body']['meta'] ?? [],
            'filters'    => $request->only('search', 'established_year', 'sort_by', 'sort_dir', 'per_page'),
        ]);
    }

    public function create()
    {
        return view('publishers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'website'          => 'nullable|url',
            'established_year' => 'nullable|integer|min:1000|max:' . date('Y'),
        ]);

        $result = $this->api->post('publishers', array_filter($validated, fn($v) => $v !== null && $v !== ''));

        if (in_array($result['status'], [200, 201])) {
            return redirect()->route('publishers.index')->with('success', 'Publisher berhasil ditambahkan!');
        }

        return back()->withErrors($result['body']['errors'] ?? [])->withInput()->with('error', $result['body']['message'] ?? 'Gagal.');
    }

    public function show(int $id)
    {
        $result = $this->api->get("publishers/{$id}");
        if ($result['status'] === 404) abort(404);
        return view('publishers.show', ['publisher' => $result['body']['data'] ?? []]);
    }

    public function edit(int $id)
    {
        $result = $this->api->get("publishers/{$id}");
        if ($result['status'] === 404) abort(404);
        return view('publishers.edit', ['publisher' => $result['body']['data'] ?? []]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'website'          => 'nullable|url',
            'established_year' => 'nullable|integer|min:1000|max:' . date('Y'),
        ]);

        $result = $this->api->put("publishers/{$id}", $validated);

        if ($result['status'] === 200) {
            return redirect()->route('publishers.index')->with('success', 'Publisher berhasil diperbarui!');
        }

        return back()->withErrors($result['body']['errors'] ?? [])->withInput()->with('error', $result['body']['message'] ?? 'Gagal.');
    }

    public function destroy(int $id)
    {
        $result = $this->api->delete("publishers/{$id}");
        if ($result['status'] === 200) {
            return redirect()->route('publishers.index')->with('success', 'Publisher berhasil dihapus.');
        }
        return redirect()->route('publishers.index')->with('error', $result['body']['message'] ?? 'Gagal menghapus.');
    }
}
