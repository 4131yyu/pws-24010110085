<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class CityController extends Controller
{
    /**
     * Daftar city
     * 
     * Mengembalikan city per halaman (10 data), diurutkan berdasarkan code.
     * Boleh dipakai semua user yang login.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    /**
     * Daftar city di satu province
     * 
     * mengemabalikan city milih satu province per halaman (10 data), diurutkan
     * berdasarkan code. Boleh dipakai semua user yang login. province yang tidak ada dibalas 404.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function byProvince(Province $province) {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10)
        );
    }

    /**
     * Tambah city
     * 
     * Hanya untuk admin dan operator. kode city harus unik dan province harus ada
     * serta belum dihapus.
     */
    public function store(CityRequest $request)
    {
        $city = city::create($request->validated());

        return (new CityResource($city))->response()->setStatusCode(201);
    }

    /**
     * Detail city
     * 
     * Boleh dipakai semua user yang login. Data province induknya ikut ditampilkan.
     */
    public function show(city $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    /**
     * Ubah city
     * 
     * Hanya untuk admin dan operator. PUT wajib mengirim semua field, PATCH boleh sebagian.
     */
    public function update(CityRequest $request, city $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Hapus city
     * 
     * Hanya untuk admin dan operator. City yang masih punya district tidak bisa dihapus.
     * Data tidak benar-banar dihapus (soft delete).
     */
    #[Response(409, 'City masih punya district.', type: 'array{message: string}')]
    public function destroy(city $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan city
     * 
     * Hanya untuk admin. Memulihkan city yang sudah dihapus (soft delete).
     * Gagal kalau province-nya masih terhapus.
     */
    #[Response(404, 'City tidak ada atau tidak sedang terhapus', type: 'array{message: string')]
    #[Response(409, 'Province dari city ini masih terhapus', type: 'array{message: string')]
    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        $provinceDeleted = Province::withTrashed()
            ->whereKey($city->province_id)
            ->whereNotNull('deleted_at')
            ->exists();

        abort_if($provinceDeleted, 409, 'Province is deleted.');

        $city->restore();

        return new CityResource($city);
    }
}
