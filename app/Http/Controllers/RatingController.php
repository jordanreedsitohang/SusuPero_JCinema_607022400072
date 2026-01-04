<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    // CREATE
    public function store(Request $request)
    {
        Rating::create([
            'film_id' => $request->film_id,
            'nama' => $request->nama,
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return back();
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $rating = Rating::findOrFail($id);
        $rating->update($request->all());

        return back();
    }

    // DELETE
    public function destroy($id)
    {
        $rating = Rating::findOrFail($id);
        $rating->delete();

        return back();
    }
}
