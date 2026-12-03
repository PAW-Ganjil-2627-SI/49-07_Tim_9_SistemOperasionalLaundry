<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MesinResource;
use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    public function index()
    {
        return MesinResource::collection(Mesin::all());
    }

    public function store(Request $request)
    {
        return new MesinResource(Mesin::create($request->all()));
    }

    public function show(Mesin $mesin)
    {
        return new MesinResource($mesin);
    }

    public function update(Request $request, Mesin $mesin)
    {
        $mesin->update($request->all());

        return new MesinResource($mesin);
    }

    public function destroy(Mesin $mesin)
    {
        $mesin->delete();

        return response()->noContent();
    }
}