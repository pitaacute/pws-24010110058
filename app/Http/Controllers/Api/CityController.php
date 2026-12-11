<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::orderBy('code')->paginate(10);

        return CityResource::collection($cities);
    }

    public function byProvince(Province $province)
    {
        $cities = $province->cities()
            ->orderBy('code')
            ->paginate(10);

        return CityResource::collection($cities);
    }

    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

   
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());
        $city->load('province');

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        $city->load('province');

        return new CityResource($city);
    }

    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(),
            409,
            'City still has districts.'
        );

        $city->delete();

        return response()->noContent();
    }
}
