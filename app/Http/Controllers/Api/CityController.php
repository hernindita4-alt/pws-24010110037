<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    // Menampilkan semua kota/kabupaten
    public function index()
    {
        return City::with('province')
            ->orderBy('code')
            ->paginate(10);
    }

    // Menampilkan kota berdasarkan provinsi
    public function byProvince(Province $province)
    {
        return City::with('province')
            ->where('province_id', $province->id)
            ->orderBy('code')
            ->paginate(10);
    }

    // Menambahkan kota
    public function store(Request $request)
    {
        $validated = $request->validate([
            'province_id' => [
                'required',
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => 'required|string|max:10|unique:cities,code',
            'name' => 'required|string|max:100',
        ]);

        $city = City::create($validated);

        return response()->json($city->load('province'), 201);
    }

    // Menampilkan detail kota
    public function show(City $city)
    {
        return $city->load('province');
    }

    // Mengubah data kota (PUT dan PATCH)
    public function update(Request $request, City $city)
    {
        $requiredRules = $request->isMethod('put')
            ? ['required']
            : ['sometimes', 'required'];

        $validated = $request->validate([
            'province_id' => array_merge($requiredRules, [
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ]),

            'code' => array_merge($requiredRules, [
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($city->id),
            ]),

            'name' => array_merge($requiredRules, [
                'string',
                'max:100',
            ]),
        ]);

        $city->update($validated);

        return $city->load('province');
    }

    // Menghapus kota
    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'City still has districts.'
            ], 409);
        }

        $city->delete();

        return response()->noContent();
    }
}
