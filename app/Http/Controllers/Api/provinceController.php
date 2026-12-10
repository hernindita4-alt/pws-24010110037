<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\provinceRequest;
use App\Http\Resources\provinceResource;
use App\Models\province;
use Illuminate\Http\Request;

class provinceController extends Controller
{
    public function index()
{
    return provinceResource::collection(province::orderBy('id')->paginate(10));
}

    public function store(provinceRequest $request)
    {
        $province = province::create($request->validated());

        return new provinceResource($province);
    }

    public function show(province $province)
    {
        return new provinceResource($province);
    }

    public function update(provinceRequest $request, province $province)
    {
        $province->update($request->validated());
        return new provinceResource($province);
    }

   public function destroy(province $province)
{
    if ($province->cities()->exists()) {
        return response()->json([
            'message' => 'Province still has cities.'
        ], 409);
    }

    $province->delete();

    return response()->noContent();
}
}