<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Tiket - JCinema</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            color:white;
        }

        /* ================= BACKGROUND ================= */
        .order-bg{
            min-height:100vh;
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
                #0d0d0f;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .order-bg.studio-1{
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
                url("/images/studio1.jpg") center/cover no-repeat;
        }
        .order-bg.studio-2{
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
                url("/images/studio2.jpg") center/cover no-repeat;
        }
        .order-bg.studio-3{
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
                url("/images/studio3.jpg") center/cover no-repeat;
        }
        .order-bg.studio-4{
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
                url("/images/studio4.jpg") center/cover no-repeat;
        }

        /* ================= FORM ================= */
        .form-box{
            background:rgba(20,20,20,.95);
            padding:25px;
            border-radius:14px;
            max-width:450px;
            width:100%;
            box-shadow:0 20px 40px rgba(0,0,0,.6);
        }

        .form-control{
            background:#111;
            border:1px solid #333;
            color:white;
        }

        .form-control:focus{
            background:#111;
            color:white;
            border-color:#e50914;
            box-shadow:none;
        }

        .btn-jcinema{
            background:#e50914;
            border:none;
            padding:10px;
            color:white;
            border-radius:8px;
            font-weight:600;
        }

        .btn-jcinema:hover{
            background:#ff1e28;
        }
    </style>
</head>

@php
    $studioClass = match(request('studio')) {
        'Studio 1' => 'studio-1',
        'Studio 2' => 'studio-2',
        'Studio 3' => 'studio-3',
        'Studio 4' => 'studio-4',
        default => ''
    };
@endphp

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-black px-4 fixed-top">
    <a href="/" class="text-danger fw-bold fs-4 text-decoration-none">
        JCinema
    </a>
</nav>

<div class="order-bg {{ $studioClass }}">

    <div class="form-box">
        <h3 class="text-center mb-4">Form Pemesanan Tiket</h3>

        <form method="POST" action="/order">
            @csrf

            <!-- relasi ke film -->
            <input type="hidden" name="film_id" value="{{ $id }}">
            <input type="hidden" name="studio" value="{{ request('studio') }}">
            <input type="hidden" name="jam" value="{{ request('jam') }}">

            <div class="mb-3">
                <label>Nama Pemesan</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Studio</label>
                <input type="text" class="form-control"
                       value="{{ request('studio') }}" readonly>
            </div>

            <div class="mb-3">
                <label>Jam Tayang</label>
                <input type="text" class="form-control"
                       value="{{ request('jam') }}" readonly>
            </div>

            <div class="mb-4">
                <label>Jumlah Tiket</label>
                <input type="number" name="jumlah"
                       class="form-control" min="1" required>
            </div>

            <button type="submit" class="btn-jcinema w-100">
                Pesan Tiket
            </button>
        </form>
    </div>

</div>

</body>
</html>
