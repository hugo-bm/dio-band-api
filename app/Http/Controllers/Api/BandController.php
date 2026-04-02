<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBandRequest;
use App\Http\Requests\UpdateBandRequest;
use App\Support\AppLogger;
use App\Models\Band;

class BandController extends Controller
{
    /**
     * Display a listing of the resources (paginated).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $bands = Band::paginate($perPage);

        AppLogger::info('Bands listed', ['per_page' => $perPage]);

        return response()->json($bands);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBandRequest $request)
    {
        $band = Band::create($request->validated());

        AppLogger::info('Band created', ['band_id' => $band->id]);

        return response()->json($band, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $band = Band::with('songs')->findOrFail($id);

        AppLogger::info('Band viewed', ['band_id' => $id]);

        return response()->json($band);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBandRequest $request, $id)
    {
        $band = Band::findOrFail($id);
        $band->update($request->validated());

        AppLogger::info('Band updated', ['band_id' => $id]);

        return response()->json($band);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $band = Band::findOrFail($id);
        $band->delete();

        AppLogger::warning('Band deleted', ['band_id' => $id]);

        return response()->json(['message' => 'Deleted']);
    }
}
