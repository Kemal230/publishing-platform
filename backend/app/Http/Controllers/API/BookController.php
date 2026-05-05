<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Books", description="API Endpoints for Books")
 */
class BookController extends Controller
{
    use ApiResponse;

    /**
     * @OA\Get(
     *     path="/api/books",
     *     tags={"Books"},
     *     summary="List all books with pagination & filtering",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="author_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="publisher_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="genre", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="language", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_by", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_dir", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="List of books")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Book::with(['author:id,name', 'publisher:id,name']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('author_id')) {
            $query->where('author_id', $request->author_id);
        }
        if ($request->filled('publisher_id')) {
            $query->where('publisher_id', $request->publisher_id);
        }
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }
        if ($request->filled('language')) {
            $query->where('language', $request->language);
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Sorting
        $allowedSort = ['title', 'price', 'published_date', 'created_at', 'pages', 'stock'];
        $sortBy  = in_array($request->sort_by, $allowedSort) ? $request->sort_by : 'created_at';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDir);

        $perPage = min((int) ($request->per_page ?? 10), 100);
        $books   = $query->paginate($perPage);

        return $this->paginatedResponse($books);
    }

    /**
     * @OA\Post(
     *     path="/api/books",
     *     tags={"Books"},
     *     summary="Create a new book",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","author_id","publisher_id","price","stock"},
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="isbn", type="string"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="price", type="number"),
     *             @OA\Property(property="stock", type="integer"),
     *             @OA\Property(property="published_date", type="string", format="date"),
     *             @OA\Property(property="genre", type="string"),
     *             @OA\Property(property="language", type="string"),
     *             @OA\Property(property="pages", type="integer"),
     *             @OA\Property(property="author_id", type="integer"),
     *             @OA\Property(property="publisher_id", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Book created")
     * )
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        return $this->successResponse(
            $book->load(['author:id,name', 'publisher:id,name']),
            'Book created successfully',
            201
        );
    }

    /**
     * @OA\Get(
     *     path="/api/books/{id}",
     *     tags={"Books"},
     *     summary="Get book by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Book details"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(Book $book): JsonResponse
    {
        return $this->successResponse($book->load(['author', 'publisher']));
    }

    /**
     * @OA\Put(
     *     path="/api/books/{id}",
     *     tags={"Books"},
     *     summary="Update book",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(@OA\Property(property="title", type="string"))),
     *     @OA\Response(response=200, description="Book updated")
     * )
     */
    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());
        return $this->successResponse(
            $book->load(['author:id,name', 'publisher:id,name']),
            'Book updated successfully'
        );
    }

    /**
     * @OA\Delete(
     *     path="/api/books/{id}",
     *     tags={"Books"},
     *     summary="Delete book",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Book deleted")
     * )
     */
    public function destroy(Book $book): JsonResponse
    {
        $book->delete();
        return $this->successResponse(null, 'Book deleted successfully');
    }
}
