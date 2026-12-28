<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use App\Http\Requests\ProvinceRequest;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class ProvinceController extends Controller
{
    /**
     * Daftar province
     * 
     * Mengembalikan province per halaman (10 data), diurutkan berdasarkan id.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function index()
    {
        return ProvinceResource::collection(Province::orderBy('code')->paginate(10));
    }

    /**
     * Tambah province
     * 
     * Hanya untuk admin. Kode province harus unik.
     */
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());
        return (new ProvinceResource($province))->response()->setStatusCode(201);
    }

    /**
     * Detail province
     */
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    /**
     * Ubah province
     * 
     * Hanya untuk admin. Put wajib mengirim semua field, PATCH boleh sebagian.
     */
    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());
        return new ProvinceResource($province);
    }

    /**
     * Hapus province
     * 
     * Hanya untuk admin. Province yang masih punya city tidak bisa dihapus (409).
     * Data tidak benar-benar dihapus (soft delete).
     */
    #[Response(409, 'Province masih punya city.', type: 'array{message: string}')]
    public function destroy(Province $province)
    {
        abort_if($province->cities()->exists(), 409, 'Province still has cities.');
        $province->delete();
        return response()->noContent();
    }
}
