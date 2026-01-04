<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // SIMPAN ORDER
    public function store(Request $request)
    {
        Order::create([
            'film_id' => $request->film_id,
            'nama'    => $request->nama,
            'studio'  => $request->studio,
            'jam'     => $request->jam,
            'jumlah'  => $request->jumlah,
        ]);

        return redirect('/summary')->with('success', 'Pesanan berhasil dibuat');
    }

    // TAMPILKAN SUMMARY
    public function summary()
    {
        $orders = Order::orderBy('id', 'desc')->get();

        // ambil data film dari config/films.php
        $films = config('films');

        // sisipkan data film ke setiap order
        foreach ($orders as $order) {
            $filmId = $order->film_id;

            if (isset($films[$filmId])) {
                $order->film = $films[$filmId];
            } else {
                $order->film = [
                    'judul'  => 'Film Tidak Ditemukan',
                    'poster' => 'https://via.placeholder.com/300x450?text=No+Poster',
                ];
            }
        }

        return view('summary', compact('orders'));
    }

    // HAPUS ORDER
    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return redirect('/summary')->with('success', 'Pesanan dibatalkan');
    }
}
