<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Film - JCinema</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#0d0d0f;
            color:white;
        }
        .poster{
            width:100%;
            border-radius:12px;
        }
        .btn-jcinema{
            background:#e50914;
            border:none;
            padding:10px 25px;
            color:white;
            border-radius:6px;
        }
        .btn-jcinema:hover{
            background:#b20710;
        }
        .rating-box {
            background: #111;
            border: 1px solid #333;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .rating-form input,
        .rating-form select,
        .rating-form textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 6px;
            background: #222;
            color: #fff;
            border: 1px solid #444;
        }
        .rating-form button {
            background: #e50914;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
        }
        .rating-form a {
            color: #aaa;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-black px-4">
    <a href="/" class="text-danger fw-bold fs-4 text-decoration-none">
        JCinema
    </a>
</nav>

<div class="container mt-5">

    <!-- DETAIL FILM -->
    <div class="row mb-5">
        <div class="col-md-4">
            <img src="{{ $film->poster }}" class="poster">
        </div>

        <div class="col-md-8">
            <h1>{{ $film->judul }}</h1>

            <p class="text-secondary">
                {{ $film->deskripsi }}
            </p>

            <p><strong>Durasi:</strong> {{ $film->durasi }} menit</p>
            <p><strong>Genre:</strong> {{ $film->genre }}</p>

            <a href="/films/{{ $film->id }}/schedule">
                <button class="btn-jcinema">
                    Lihat Jadwal Tayang
                </button>
            </a>
        </div>
    </div>

    <hr class="my-5">

    <!-- RATING -->
    <h3>Rating & Komentar</h3>

    <form action="/rating" method="POST" class="rating-form">
        @csrf
        <input type="hidden" name="film_id" value="{{ $film->id }}">

        <input type="text" name="nama" placeholder="Nama" required>

        <select name="rating" required>
            <option value="">Pilih Rating</option>
            <option value="1">⭐</option>
            <option value="2">⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
        </select>

        <textarea name="komentar" placeholder="Komentar"></textarea>

        <button type="submit">Kirim Rating</button>
    </form>

    <h4 class="mt-4">Daftar Rating</h4>

    @foreach ($ratings as $r)
        <div class="rating-box">
            <form action="/rating/{{ $r->id }}/update" method="POST" class="rating-form">
                @csrf

                <strong>{{ $r->nama }}</strong><br><br>

                <select name="rating">
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ $r->rating == $i ? 'selected' : '' }}>
                            {{ str_repeat('⭐', $i) }}
                        </option>
                    @endfor
                </select>

                <textarea name="komentar">{{ $r->komentar }}</textarea>

                <button type="submit">Update</button>

                <a href="/rating/{{ $r->id }}/delete"
                   onclick="return confirm('Hapus rating ini?')">
                   Hapus
                </a>
            </form>
        </div>
    @endforeach

    @if($totalRating > 0)
        <p>
            ⭐ {{ number_format($avgRating, 1) }} / 5
            ({{ $totalRating }} rating)
        </p>
    @else
        <p>Belum ada rating</p>
    @endif

</div>

</body>
</html>
