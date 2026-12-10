<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DistrictController extends Controller
{
    public function index()
    {
        return District::with('city')
            ->orderBy('code')
            ->paginate(10);
    }

    public function byCity(City $city)
    {
        return District::with('city')
            ->where('city_id', $city->id)
            ->orderBy('code')
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => 'required|string|max:10|unique:districts,code',
            'name' => 'required|string|max:100',
        ]);

        $district = District::create($validated);

        return response()->json($district->load('city'), 201);
    }

    public function show(District $district)
    {
        return $district->load('city');
    }

    public function update(Request $request, District $district)
    {
        $requiredRules = $request->isMethod('put')
            ? ['required']
            : ['sometimes', 'required'];

        $validated = $request->validate([
            'city_id' => array_merge(
                $requiredRules,
                [
                    'integer',
                    Rule::exists('cities', 'id')->whereNull('deleted_at'),
                ]
            ),

            'code' => array_merge(
                $requiredRules,
                [
                    'string',
                    'max:10',
                    Rule::unique('districts', 'code')->ignore($district->id),
                ]
            ),

            'name' => array_merge(
                $requiredRules,
                [
                    'string',
                    'max:100',
                ]
            ),
        ]);

        $district->update($validated);

        return $district->load('city');
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }
}
