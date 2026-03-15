@extends('layouts.app')

@section('title', 'Album - Gallery')

@section('content')
<style>
    .btn-tambah { 
        background-color: #0288d1; 
        color: white; 
        padding: 10px 15px; 
        text-decoration: none; 
        border-radius: 8px; 
        font-size: 14px; 
        font-weight: bold; 
        transition: 0.3s; 
    }
    .btn-tambah:hover { 
        background-color: #0277bd; 
        box-shadow: 0 4px 8px rgba(2, 119, 189, 0.2); 
    }

    .table-container { margin-top: 20px; overflow-x: auto; }
    
    table { width: 100%; border-collapse: collapse; text-align: left; background: #fff; }
    
    th, td { padding: 14px 15px; border-bottom: 1px solid #e1f5fe; }
    
    th { 
        background-color: #f0f7fb; 
        color: #0277bd; 
        font-weight: 600; 
        text-transform: uppercase;
        font-size: 13px;
    }
    
    tr:hover { background-color: #f8fbfe; }

    .btn-edit { 
        background-color: #29b6f6; 
        color: white; 
        padding: 6px 12px; 
        text-decoration: none; 
        border-radius: 6px; 
        font-size: 12px; 
        transition: 0.3s; 
    }
    .btn-edit:hover { background-color: #039be5; }

    .btn-hapus { 
        background-color: #ef5350; 
        color: white; 
        padding: 6px 12px; 
        border: none; 
        border-radius: 6px; 
        font-size: 12px; 
        cursor: pointer; 
        transition: 0.3s; 
    }
    .btn-hapus:hover { background-color: #d32f2f; }

    .alert-success { 
        background-color: #e1f5fe; 
        color: #01579b; 
        border: 1px solid #b3e5fc; 
        padding: 12px; 
        border-radius: 8px; 
        margin-bottom: 15px; 
        font-weight: 500; 
    }
</style>
<div class="card" style="border-top: 4px solid #57a4c2;;">
    <div class="card-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="color: #57a4c2; margin: 0;">Data Album</h2>
        <a href="{{ route('album.create') }}" class="btn-tambah">+ Tambah Album</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Album</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Dibuat</th>
                <th>Dibuat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($albums as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: bold; color: #1b9282;">{{ $item->NamaAlbum }}</td>
                    <td>{{ $item->Deskripsi }}</td>
                    <td>{{ $item->TanggalDibuat }}</td>
                    <td>{{ $item->Username }}</td>
                    <td>
    {{-- Hanya Admin yang bisa melihat tombol Edit dan Hapus --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('album.edit', $item->AlbumID) }}" class="btn-edit">Edit</a>
        
        <form action="{{ route('album.destroy', $item->AlbumID) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus album ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-hapus">Hapus</button>
        </form>
    @else
        {{-- Tampilan untuk User biasa, bisa dikosongkan atau beri teks --}}
        <span style="color: #999; font-size: 12px;">Read Only</span>
    @endif
</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color:#57a4c2;;">Belum ada data album.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection