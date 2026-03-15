@extends('layouts.app')

@section('title', 'Tambah Album - Gallery')

@section('content')
<style>
    /* Mengatur warna utama agar lebih light blue */
    .form-group { margin-bottom: 20px; }
    
    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 500; 
        font-size: 14px; 
        color: #0277bd; /* Biru yang lebih terang/lembut */
    }

    .form-group input, .form-group textarea { 
        width: 100%; 
        padding: 12px; 
        border: 2px solid #b3e5fc; /* Border light blue */
        border-radius: 8px; /* Lebih rounded */
        outline: none; 
        transition: 0.3s; 
        background-color: #f0f7fb;
    }

    .form-group textarea { min-height: 120px; resize: vertical; }

    .form-group input:focus, .form-group textarea:focus { 
        border-color: #29b6f6; 
        background-color: #ffffff;
        box-shadow: 0 0 8px rgba(41, 182, 246, 0.2); 
    }

    .btn-simpan { 
        background-color: #29b6f6; 
        color: white; 
        border: none; 
        padding: 12px 24px; 
        border-radius: 8px; 
        cursor: pointer; 
        font-weight: 600; 
        transition: 0.3s; 
    }

    .btn-simpan:hover { background-color: #039be5; }

    .btn-batal { 
        background-color: #e1f5fe; 
        color: #0277bd; 
        text-decoration: none; 
        padding: 12px 24px; 
        border-radius: 8px; 
        font-weight: 600; 
        margin-left: 10px; 
        transition: 0.3s; 
    }

    .btn-batal:hover { background-color: #b3e5fc; }

    .error { color: #ef5350; font-size: 12px; margin-top: 5px; }
    
    .card-title { color: #0288d1; font-weight: bold; }
</style>

<div class="card" style="max-width: 600px; margin: 0 auto; border-top: 4px solid #57a4c2;;">
    <h2 class="card-title">Tambah Album Baru</h2>

    <form action="{{ route('album.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="NamaAlbum">Nama Album</label>
            <input type="text" name="NamaAlbum" id="NamaAlbum" value="{{ old('NamaAlbum') }}" required>
            @error('NamaAlbum') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="Deskripsi">Deskripsi</label>
            <textarea name="Deskripsi" id="Deskripsi" required>{{ old('Deskripsi') }}</textarea>
            @error('Deskripsi') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn-simpan">Simpan</button>
            <a href="{{ route('album.index') }}" class="btn-batal">Batal</a>
        </div>
    </form>
</div>
@endsection