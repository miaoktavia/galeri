@extends('layouts.app')

@section('title', 'Data Foto - Gallery')

@section('content')
    <style>
        .btn-tambah {
            background-color: #29b6f6;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-tambah:hover {
            background-color: #039be5;
            box-shadow: 0 4px 8px rgba(3, 155, 229, 0.2);
        }

        .table-container {
            margin-top: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            background: #fff;
        }

        th,
        td {
            padding: 14px 15px;
            border-bottom: 1px solid #e1f5fe;
            vertical-align: middle;
        }

        th {
            background-color: #f0f7fb;
            color: #0277bd;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
        }

        tr:hover {
            background-color: #f8fbfe;
        }

        .btn-edit {
            background-color: #29b6f6;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #039be5;
        }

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

        .btn-hapus:hover {
            background-color: #d32f2f;
        }

        .alert-success {
            background-color: #e1f5fe;
            color: #01579b;
            border: 1px solid #b3e5fc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .img-thumbnail {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #b3e5fc;
        }
    </style>

    <div class="card" style="border-top: 4px solid #57a4c2;;">
        <div class="card-title"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h2 style="color: #57a4c2;; margin: 0;">Data Foto</h2>
            <a href="{{ route('foto.create') }}" class="btn-tambah">+ Tambah Foto</a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Foto</th>
                        <th>Deskripsi</th>
                        <th>Album</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fotos as $item)
                        <tr>
                            <td>
                                <img src="{{ asset('fotos/' . $item->LokasiFile) }}" alt="Foto" class="img-thumbnail">
                            </td>
                            <td style="font-weight: bold; color: #311B92;">{{ $item->JudulFoto }}</td>
                            <td>{{ Str::limit($item->DeskripsiFoto, 30) }}</td>
                            <td>{{ $item->NamaAlbum }}</td>
                            <td>{{ $item->TanggalUnggah }}</td>
                            <td style="display: flex; gap: 5px; margin-top: 15px;">
                                {{-- Cek apakah user adalah admin --}}
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('foto.edit', $item->FotoID) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('foto.destroy', $item->FotoID) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                @else
                                    {{-- Jika bukan admin, bisa beri teks atau tombol detail saja --}}
                                    <span style="color: #999; font-size: 12px;">No Access</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px; color: #57a4c2;;">Belum ada data foto.
                                Silakan tambah foto terlebih dahulu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection