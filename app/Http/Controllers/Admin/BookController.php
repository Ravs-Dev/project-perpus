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
            'penerbit' => 'required|string|max:255',
            'daftar_isi' => 'required|string|max:16000',
            'stok' => 'required|integer|min:1',
        ]);

        Book::create([
            'kode_buku' => 'BK-' . strtoupper(Str::random(6)),
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kategori' => $request->kategori,
            'penerbit' => $request->penerbit,
            'daftar_isi' => $request->daftar_isi,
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
