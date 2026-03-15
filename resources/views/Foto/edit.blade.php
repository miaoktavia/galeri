@extends('layouts.app')

@section('title', 'Edit Foto - Gallery')

@section('content')
<style>
    .form-group { margin-bottom: 20px; }
    
    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        font-size: 14px; 
        color: #0277bd; 
    }
    
    .form-group input, .form-group textarea, .form-group select { 
        width: 100%; 
        padding: 12px; 
        border: 1px solid #b3e5fc; 
        border-radius: 8px; 
        outline: none; 
        transition: 0.3s; 
        background-color: #ffffff; 
    }
    
    .form-group textarea { min-height: 120px; resize: vertical; }
    
    .form-group input:focus, .form-group textarea:focus, .form-group select:focus { 
        border-color: #29b6f6; 
        box-shadow: 0 0 8px rgba(41, 182, 246, 0.3); 
    }
    
    .btn-simpan { 
        background-color: #29b6f6; 
        color: white; 
        border: none; 
        padding: 12px 24px; 
        border-radius: 8px; 
        cursor: pointer; 
        font-weight: bold; 
        transition: 0.3s; 
    }
    
    .btn-simpan:hover { 
        background-color: #039be5; 
        box-shadow: 0 4px 12px rgba(3, 155, 229, 0.2); 
    }
    
    .btn-batal { 
        background-color: #e1f5fe; 
        color: #0277bd; 
        text-decoration: none; 
        padding: 12px 24px; 
        border-radius: 8px; 
        font-weight: bold; 
        margin-left: 10px; 
        transition: 0.3s; 
    }
    
    .btn-batal:hover { 
        background-color: #b3e5fc; 
    }
    
    .error { color: #e53935; font-size: 12px; margin-top: 5px; }
    
    .img-preview { 
        width: 150px; 
        border-radius: 8px; 
        margin-bottom: 15px; 
        border: 2px solid #b3e5fc; 
        padding: 4px; /* Memberikan sedikit ruang di dalam border */
        background-color: #f8fbfe;
    }
    
    .card-title { color: #0277bd; }
</style>

<div class="card" style="max-width: 600px; margin: 0 auto; border-top: 4px solid #57a4c2;;">
    <h2 class="card-title">Edit Data Foto</h2>

    <form action="{{ route('foto.update', $foto->FotoID) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="JudulFoto">Nama Foto</label>
            <input type="text" name="JudulFoto" id="JudulFoto" value="{{ old('JudulFoto', $foto->JudulFoto) }}" required>
            @error('JudulFoto') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="DeskripsiFoto">Deskripsi Foto</label>
            <textarea name="DeskripsiFoto" id="DeskripsiFoto" required>{{ old('DeskripsiFoto', $foto->DeskripsiFoto) }}</textarea>
            @error('DeskripsiFoto') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="AlbumID">Album</label>
            <select name="AlbumID" id="AlbumID" required>
                @foreach($albums as $album)
                    <option value="{{ $album->AlbumID }}" {{ $foto->AlbumID == $album->AlbumID ? 'selected' : '' }}>
                        {{ $album->NamaAlbum }}
                    </option>
                @endforeach
            </select>
            @error('AlbumID') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label><br>
            <img src="{{ asset('fotos/'.$foto->LokasiFile) }}" alt="Foto Lama" class="img-preview">
        </div>

        <div class="form-group">
            <label for="LokasiFile">Ganti Foto (Kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="LokasiFile" id="LokasiFile" accept="image/*">
            @error('LokasiFile') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn-simpan">Update</button>
            <a href="{{ route('foto.index') }}" class="btn-batal">Batal</a>
        </div>
    </form>
</div>
@endsection