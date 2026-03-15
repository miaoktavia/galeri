@extends('layouts.app')

@section('title', 'Beranda - Gallery')

@section('content')
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .gallery-item {
            background: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(2, 136, 209, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e1f5fe;
        }

        .gallery-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(2, 136, 209, 0.15);
            border-color: #b3e5fc;
        }

        .gallery-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            border-bottom: 4px solid #29b6f6;
            /* Garis aksen biru bawah gambar */
        }

        .gallery-info {
            padding: 18px;
        }

        .gallery-title {
            font-size: 18px;
            font-weight: bold;
            color: #01579b;
            margin-bottom: 5px;
        }

        .gallery-uploader {
            font-size: 12px;
            color: #0288d1;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .gallery-desc {
            font-size: 14px;
            color: #37474f;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #f0f7fb;
            padding-top: 15px;
            align-items: center;
        }

        .btn-action {
            background: none;
            border: none;
            color: #0288d1;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .btn-action:hover {
            color: #01579b;
            transform: scale(1.05);
            /* Sedikit membesar saat hover */
        }
    </style>

    <div class="card" style="background-color: transparent; box-shadow: none; padding: 0;">
        <h2 class="card-title"
            style="background-color: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(81, 45, 168, 0.08); border-top: 4px solid #57a4c2;;">
            Gallery Terbaru
        </h2>

        <div class="gallery-grid">
            @forelse($fotos as $foto)
                <div class="gallery-item">
                    <a href="{{ route('home.detail', $foto->FotoID) }}">
                        <img src="{{ asset('fotos/' . $foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" class="gallery-img">
                    </a>
                    <div class="gallery-info">
                        <div class="gallery-title">{{ $foto->JudulFoto }}</div>
                        <div class="gallery-uploader">Diunggah oleh: <b>{{ $foto->Username }}</b></div>
                        <div class="gallery-desc">{{ Str::limit($foto->DeskripsiFoto, 60) }}</div>

                        <div class="action-bar">
                            <form action="{{ route('home.like', $foto->FotoID) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-action"
                                    style="color: {{ $foto->is_liked ? '#E53935' : '#57a4c2;' }};">
                                    {{ $foto->is_liked ? '❤️' : '🤍' }} {{ $foto->jml_like }} Suka
                                </button>
                            </form>

                            <a href="{{ route('home.detail', $foto->FotoID) }}" class="btn-action">💬 {{ $foto->jml_komentar }}
                                Komen</a>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    style="grid-column: 1 / -1; text-align: center; padding: 40px; background-color: #fff; border-radius: 12px; color: #57a4c2;; font-weight: bold; border-top: 4px solid #57a4c2;;">
                    Belum ada foto di dalam katalog.
                </div>
            @endforelse
        </div>
    </div>
@endsection