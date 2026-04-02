<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateSongRequest;
use App\Http\Requests\StoreSongRequest;
use App\Support\AppLogger;
use App\Models\Song;
use App\Models\Band;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Song::with('band');

        if ($request->get('popular')) {
            $query->popular();
        }

        if ($request->get('genre')) {
            $query->byGenre($request->genre);
        }

        $songs = $query->paginate($request->get('per_page', 10));

        AppLogger::info('Songs listed');

        return response()->json($songs);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSongRequest $request)
    {
        $band = Band::where('name', $request->band_name)->firstOrFail();

        $song = Song::create([
            ...$request->validated(),
            'band_id' => $band->id,
        ]);

        AppLogger::info('Song created', [
            'song_id' => $song->id,
            'band_id' => $band->id
        ]);

        return response()->json($song, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $song = Song::with('band')->findOrFail($id);

        AppLogger::info('Song viewed', ['song_id' => $id]);

        return response()->json($song);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSongRequest $request, $id)
    {
        $song = Song::findOrFail($id);

        $band = Band::where('name', $request->band_name)->firstOrFail();

        $song->update([
            ...$request->validated(),
            'band_id' => $band->id,
        ]);

        AppLogger::info('Song updated', ['song_id' => $id]);

        return response()->json($song);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        ong::findOrFail($id)->delete();

        AppLogger::warning('Song deleted', ['song_id' => $id]);

        return response()->json(['message' => 'Deleted']);
    }
}
