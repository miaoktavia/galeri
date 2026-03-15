<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    // Menampilkan daftar album milik user yang sedang login
    public function index()
{
    // Kita pakai JOIN manual saja supaya tidak perlu setting relasi di Model
    $albums = Album::join('gallery_user', 'gallery_album.UserID', '=', 'gallery_user.UserID')
                   ->select('gallery_album.*', 'gallery_user.Username')
                   ->get();

    return view('album.index', compact('albums'));
}

    // Menampilkan form tambah album
    public function create()
    {
        return view('album.create');
    }

    // Menyimpan data album ke database
    public function store(Request $request)
    {
        $request->validate([
            'NamaAlbum' => 'required|max:255',
            'Deskripsi' => 'required'
        ]);

        Album::create([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
            'TanggalDibuat' => date('Y-m-d'), // Tanggal hari ini otomatis
            'UserID' => Auth::user()->UserID, // ID user yang sedang login
        ]);

        return redirect()->route('album.index')->with('success', 'Album berhasil ditambahkan!');
    }

    // Menampilkan form edit album
    public function edit($id)
    {
        // Hapus filter UserID agar Admin bisa mengedit album mana saja
        $album = Album::where('AlbumID', $id)->firstOrFail();
        return view('album.edit', compact('album'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaAlbum' => 'required|max:255',
            'Deskripsi' => 'required'
        ]);

        $album = Album::where('AlbumID', $id)->firstOrFail();
        $album->update([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
        ]);

        return redirect()->route('album.index')->with('success', 'Album berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $album = Album::where('AlbumID', $id)->firstOrFail();
        $album->delete();

        return redirect()->route('album.index')->with('success', 'Album berhasil dihapus!');
    }
}