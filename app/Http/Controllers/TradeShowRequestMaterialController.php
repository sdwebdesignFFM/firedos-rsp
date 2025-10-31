<?php

namespace App\Http\Controllers;

use App\Http\Requests\TradeShowRequestMaterialRequest;
use App\Http\Resources\TradeShowRequestMaterialResource;
use App\Models\Media;
use App\Models\TradeShowRequestMaterial;
use Illuminate\Http\Request;

class TradeShowRequestMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TradeShowRequestMaterial::query();

        if ($request->integer('limit') === 0) {
            $result = $query->get();
        } else {
            $result = $query->paginate($request->limit);
        }

        return TradeShowRequestMaterialResource::collection($result);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TradeShowRequestMaterialRequest $request)
    {
        $this->authorize('create', TradeShowRequestMaterial::class);

        $tradeShowRequestMaterial = TradeShowRequestMaterial::create($request->only([
            'name',
            'type',
            'material_number',
        ]));

        if ($request->has('temporary_image')) {
            $media = Media::query()->where('id', $request->temporary_image)->get();
            $media->each->move($tradeShowRequestMaterial, 'image');
        }

        return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TradeShowRequestMaterialRequest $request, TradeShowRequestMaterial $tradeShowRequestMaterial)
    {
        $this->authorize('update', $tradeShowRequestMaterial);

        $tradeShowRequestMaterial->update($request->only([
            'name',
            'type',
            'material_number',
        ]));

        if ($request->has('temporary_image')) {
            $media = Media::query()->where('id', $request->temporary_image)->get();
            $media->each->move($tradeShowRequestMaterial, 'image');
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TradeShowRequestMaterial $tradeShowRequestMaterial)
    {
        $this->authorize('delete', $tradeShowRequestMaterial);

        $tradeShowRequestMaterial->delete();

        return back();
    }
}
