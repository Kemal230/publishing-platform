<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publisher\StorePublisherRequest;
use App\Http\Requests\Publisher\UpdatePublisherRequest;
use App\Models\Publisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Publishers", description="API Endpoints for Publishers")
 */
class PublisherController extends Controller
{
    use ApiResponse;

    /**
     * @OA\Get(
     *     path="/api/publishers",
     *     tags={"Publishers"},
     *     summary="List all publishers",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_by", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_dir", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="List of publishers")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Publisher::withCount('books');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('established_year')) {
            $query->where('established_year', $request->established_year);
        }

        $sortBy  = in_array($request->sort_by, ['name', 'email', 'established_year', 'created_at']) ? $request->sort_by : 'created_at';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDir);

        $perPage    = min((int) ($request->per_page ?? 10), 100);
        $publishers = $query->paginate($perPage);

        return $this->paginatedResponse($publishers);
    }

    /**
     * @OA\Post(
     *     path="/api/publishers",
     *     tags={"Publishers"},
     *     summary="Create a publisher",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="website", type="string"),
     *             @OA\Property(property="established_year", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Publisher created")
     * )
     */
    public function store(StorePublisherRequest $request): JsonResponse
    {
        $publisher = Publisher::create($request->validated());
        return $this->successResponse($publisher->loadCount('books'), 'Publisher created successfully', 201);
    }

    /**
     * @OA\Get(
     *     path="/api/publishers/{id}",
     *     tags={"Publishers"},
     *     summary="Get publisher by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Publisher details"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(Publisher $publisher): JsonResponse
    {
        return $this->successResponse(
            $publisher->load('books.author')->loadCount('books')
        );
    }

    /**
     * @OA\Put(
     *     path="/api/publishers/{id}",
     *     tags={"Publishers"},
     *     summary="Update publisher",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(@OA\Property(property="name", type="string"))),
     *     @OA\Response(response=200, description="Publisher updated")
     * )
     */
    public function update(UpdatePublisherRequest $request, Publisher $publisher): JsonResponse
    {
        $publisher->update($request->validated());
        return $this->successResponse($publisher->loadCount('books'), 'Publisher updated successfully');
    }

    /**
     * @OA\Delete(
     *     path="/api/publishers/{id}",
     *     tags={"Publishers"},
     *     summary="Delete publisher",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Publisher deleted")
     * )
     */
    public function destroy(Publisher $publisher): JsonResponse
    {
        if ($publisher->books()->exists()) {
            return $this->errorResponse('Cannot delete publisher with existing books. Remove books first.', 409);
        }
        $publisher->delete();
        return $this->successResponse(null, 'Publisher deleted successfully');
    }
}
