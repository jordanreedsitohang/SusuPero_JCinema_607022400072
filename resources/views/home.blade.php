<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>JCinema</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0d0d0f;
    color:white;
}

/* NAV OFFSET */
.spacer{height:70px}

/* ================= HERO ================= */
.hero-wrapper{
    position:relative;
    height:90vh;
    overflow:hidden;
    background:black;
}

/* VIDEO */
.hero-video{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:1;
}

/* POSTER (DEFAULT) */
.hero-poster{
    position:absolute;
    inset:0;
    background:
        linear-gradient(to right, rgba(0,0,0,.85) 0%, rgba(0,0,0,.5) 35%, rgba(0,0,0,0) 60%),
        url("https://m.media-amazon.com/images/M/MV5BYjYwMjQ3OTEtNTI2OS00MjcxLTgxYzctM2JjZjE3NGE3YmFhXkEyXkFqcGc@._V1_.jpg")
        center/cover no-repeat;
    z-index:2;
    transition:opacity .5s ease;
}

/* BAWAH → GRADASI KE HITAM */
.hero-bottom-gradient{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to bottom,
        rgba(0,0,0,0) 65%,
        rgba(13,13,15,.7) 85%,
        #0d0d0f 100%
    );
    z-index:3;
}

/* HOVER → POSTER HILANG */
.hero-wrapper:hover .hero-poster{
    opacity:0;
}

/* CONTENT */
.hero-content{
    position:relative;
    z-index:4;
    padding:80px;
    max-width:650px;
}

.hero-content h1{
    font-size:3rem;
    font-weight:800;
}

.hero-content p{
    color:#d0d0d0;
    line-height:1.6;
}

/* ================= FILM ROW ================= */
.film-row{
    display:flex;
    gap:15px;
    overflow-x:auto;
    padding-bottom:12px;
}

.film-card{
    min-width:200px;
    transition:.3s;
}

.film-card img{
    width:200px;
    height:300px;
    border-radius:10px;
}

.film-card:hover{
    transform:scale(1.05);
}

/* ================= SCROLLBAR PROFESSIONAL ================= */

/* Firefox */
*{
    scrollbar-width: thin;
    scrollbar-color: #444 #0d0d0f;
}

/* Chrome / Edge / Safari */
::-webkit-scrollbar{
    height:8px;
    width:8px;
}

::-webkit-scrollbar-track{
    background:#0d0d0f;
    border-radius:10px;
}

::-webkit-scrollbar-thumb{
    background:linear-gradient(180deg,#444,#222);
    border-radius:10px;
}

::-webkit-scrollbar-thumb:hover{
    background:linear-gradient(180deg,#666,#333);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-black px-5 fixed-top">
    <a href="/" class="text-danger fw-bold fs-4 text-decoration-none">JCinema</a>
    <div>
        <a href="#rekomendasi" class="text-white me-4">Rekomendasi</a>
        <a href="#films" class="text-white">Films</a>
    </div>
</nav>

<div class="spacer"></div>

<!-- ================= HERO ================= -->
<div class="hero-wrapper">

    <!-- VIDEO TRAILER -->
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="/videos/superman.mp4" type="video/mp4">
    </video>

    <!-- POSTER -->
    <div class="hero-poster"></div>

    <!-- GRADASI -->
    <div class="hero-bottom-gradient"></div>

    <!-- TEXT -->
    <div class="hero-content">
        <h1>Superman</h1>
        <p>
            Film penuh aksi dengan konflik besar dan visual spektakuler,
            menghadirkan pahlawan ikonik dengan pendekatan sinematik modern.
        </p>
        <a href="/films/1/schedule" class="btn btn-danger px-4 py-2">
            Jadwal Tayang
        </a>
    </div>

</div>

<!-- ================= REKOMENDASI ================= -->
<section id="rekomendasi" class="px-5 mt-5">
    <h4>Rekomendasi</h4>
    <div class="film-row">
        @foreach($rekomendasi as $film)
        <a href="/films/{{ $film['id'] }}" class="text-white text-decoration-none">
            <div class="film-card">
                <img src="{{ $film['poster'] }}">
                <div class="mt-2 text-center">{{ $film['judul'] }}</div>
            </div>
        </a>
        @endforeach
    </div>
</section>

<!-- ================= SEDANG TAYANG ================= -->
<section id="films" class="px-5 mt-5 mb-5">
    <h4>Sedang Tayang</h4>
    <div class="film-row">
        @foreach($films as $film)
        <a href="/films/{{ $film['id'] }}" class="text-white text-decoration-none">
            <div class="film-card">
                <img src="{{ $film['poster'] }}">
                <div class="mt-2 text-center">{{ $film['judul'] }}</div>
            </div>
        </a>
        @endforeach
    </div>
</section>

</body>
</html>
