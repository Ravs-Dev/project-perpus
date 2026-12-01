<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'lokasi_rak' => 'required|string|max:50',
            'stok' => 'required|integer|min:1',
        ]);

        Book::create([
            'kode_buku' => 'BK-' . strtoupper(Str::random(6)),
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kategori' => $request->kategori,
            'lokasi_rak' => $request->lokasi_rak,
            'stok' => $request->stok,
        ]);

        return back();
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back();
    }
}