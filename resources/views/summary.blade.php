<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Pemesanan - JCinema</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#0d0d0f;
            color:white;
        }

        .order-card{
            max-width:420px;
            margin:auto;
            background:linear-gradient(180deg,#1a1a1a,#111);
            border-radius:18px;
            padding:22px;
            border:1px solid #333;
            box-shadow:0 10px 40px rgba(0,0,0,.6);
        }

        .order-code{
            text-align:center;
            margin-bottom:15px;
        }

        .order-code small{
            color:#aaa;
        }

        .order-code h2{
            letter-spacing:2px;
            margin:0;
        }

        .film-info{
            display:flex;
            gap:15px;
            margin-top:15px;
        }

        .film-info img{
            width:120px;
            height:180px;
            border-radius:12px;
            object-fit:cover;
        }

        .film-meta small{
            color:#aaa;
            display:block;
            margin-bottom:6px;
        }

        .divider{
            height:1px;
            background:#333;
            margin:18px 0;
        }

        .btn-cancel{
            color:#ff4d4d;
            text-decoration:none;
        }

        .btn-cancel:hover{
            text-decoration:underline;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-black px-4">
    <a href="/" class="navbar-brand text-danger fw-bold"
       style="font-size:1.6rem; text-decoration:none;">
        JCinema
    </a>
</nav>

<div class="container mt-5">

    <h3 class="text-center mb-4">Ringkasan Pemesanan</h3>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @foreach($orders as $o)

    <div class="order-card mb-4">

        <!-- ORDER CODE -->
        <div class="order-code">
            <small>Order Code</small>
            <h2>{{ strtoupper(substr(md5($o->id), 0, 5)) }}</h2>
        </div>

        <div class="divider"></div>

        <!-- FILM INFO -->
        <div class="film-info">
            <img src="{{ $o->film['poster'] }}" alt="Poster Film">

            <div class="film-meta">
                <h5 class="mb-2">{{ $o->film['judul'] }}</h5>
                <small>Studio: {{ $o->studio }}</small>
                <small>Jam: {{ $o->jam }}</small>
                <small>Jumlah Tiket: {{ $o->jumlah }}</small>
            </div>
        </div>

        <div class="divider"></div>

        <!-- ACTION -->
        <div class="text-end">
            <a href="/order/{{ $o->id }}/delete"
               onclick="return confirm('Batalkan pesanan ini?')"
               class="btn-cancel">
               Batalkan Pesanan
            </a>
        </div>

    </div>

    @endforeach

</div>

</body>
</html>
