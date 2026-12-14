<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     title="Courier API",
 *     version="1.0.0",
 *     description="REST API CRUD untuk master data Kurir"
 * )
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Local Development Server"
 * )
 */
class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Get(
     *     path="/api/couriers",
     *     tags={"Couriers"},
     *     summary="Daftar kurir (paginated, search, filter level, sort)",
     *     @OA\Parameter(name="page", in="query", required=false, @OA\Schema(type="integer", default=1)),
     *     @OA\Parameter(name="per_page", in="query", required=false, @OA\Schema(type="integer", default=15)),
     *     @OA\Parameter(name="search", in="query", required=false, description="Cari nama multi-kata (misal: budi agung)", @OA\Schema(type="string")),
     *     @OA\Parameter(name="level", in="query", required=false, description="Filter level dipisah koma (misal: 2,3)", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_by", in="query", required=false, description="name atau created_at", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_dir", in="query", required=false, description="asc atau desc", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Berhasil mengambil daftar kurir")
     * )
     */
    public function index(Request $request)
    {
        $query = Courier::query();

        if ($request->filled('search')) {
            $words = preg_split('/\s+/', trim($request->input('search')));
            foreach ($words as $word) {
                $query->where('name', 'LIKE', '%' . $word . '%');
            }
        }

        if ($request->filled('level')) {
            $levels = array_filter(
                array_map('intval', explode(',', $request->input('level'))),
                function ($lvl) {
                    return $lvl >= 1 && $lvl <= 5;
                }
            );

            if (!empty($levels)) {
                $query->whereIn('level', $levels);
            }
        }


        $sortBy = $request->input('sort_by', 'name');
        $sortDir = strtolower($request->input('sort_dir', ''));

        if (in_array($sortBy, ['created_at', 'registered_at'], true)) {
            $direction = $sortDir === 'asc' ? 'asc' : 'desc';
            $query->orderBy('created_at', $direction);
        } else {
            $direction = $sortDir === 'desc' ? 'desc' : 'asc';
            $query->orderBy('name', $direction);
        }

        $perPage = (int) $request->input('per_page', 15);
        $perPage = max(1, min($perPage, 100));

        return CourierResource::collection($query->paginate($perPage));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Post(
     *     path="/api/couriers",
     *     tags={"Couriers"},
     *     summary="Tambah kurir baru",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","phone","level"},
     *             @OA\Property(property="name", type="string", example="Budiono Hadi Agung"),
     *             @OA\Property(property="phone", type="string", example="081234567890"),
     *             @OA\Property(property="email", type="string", example="budi@example.com"),
     *             @OA\Property(property="level", type="integer", example=3),
     *             @OA\Property(property="vehicle_type", type="string", example="motor"),
     *             @OA\Property(property="license_plate", type="string", example="B 1234 XYZ"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Kurir berhasil dibuat"),
     *     @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function store(StoreCourierRequest $request)
    {
        $courier = Courier::create($request->validated());

        return (new CourierResource($courier))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Get(
     *     path="/api/couriers/{id}",
     *     tags={"Couriers"},
     *     summary="Detail kurir",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Detail kurir"),
     *     @OA\Response(response=404, description="Kurir tidak ditemukan")
     * )
     */
    public function show(Courier $courier)
    {
        return new CourierResource($courier);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Put(
     *     path="/api/couriers/{id}",
     *     tags={"Couriers"},
     *     summary="Perbarui data kurir",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Budiono Hadi Agung"),
     *             @OA\Property(property="level", type="integer", example=4)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Kurir berhasil diperbarui"),
     *     @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function update(UpdateCourierRequest $request, Courier $courier)
    {
        $courier->update($request->validated());

        return new CourierResource($courier->fresh());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Delete(
     *     path="/api/couriers/{id}",
     *     tags={"Couriers"},
     *     summary="Hapus kurir",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Kurir berhasil dihapus")
     * )
     */
    public function destroy(Courier $courier)
    {
         $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully.',
        ]);
    }
}
