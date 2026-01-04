<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Tayang - JCinema</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0d0d0f;
    color:white;
}

/* ================= WRAPPER ================= */
.schedule-wrapper{
    min-height:100vh;
    padding:60px 0;
    background:linear-gradient(rgba(0,0,0,.85), rgba(0,0,0,.85));
    transition:background .45s ease;
}

/* ================= HOVER BACKGROUND ================= */
.schedule-wrapper.bg-studio-1{
    background:
        linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
        url("https://storage.googleapis.com/web-corp-prod-bucket/images/post/a09c918e-0873-4269-b155-925036e404a2.jpg") center/cover no-repeat;
}

.schedule-wrapper.bg-studio-2{
    background:
        linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
        url("https://images.indianexpress.com/2022/11/Tech-InDepth-4DX-Pixabay.jpg") center/cover no-repeat;
}

.schedule-wrapper.bg-studio-3{
    background:
        linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
        url("https://www.bca.co.id/-/media/Feature/Promo/Page/2024/06/20240619-XXI-AMEX-banner.jpg?v=1") center/cover no-repeat;
}

.schedule-wrapper.bg-studio-4{
    background:
        linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.9)),
        url("https://www.cultura.id/wp-content/uploads/2024/11/screenX-1-1000x563.jpg") center/cover no-repeat;
}

/* ================= CARD ================= */
.schedule-card{
    background:rgba(20,20,20,.88);
    border-radius:14px;
    padding:22px 28px;
    margin-bottom:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:.3s ease;
}

.schedule-card:hover{
    background:rgba(30,30,30,.92);
    transform:translateX(4px);
}

/* BUTTON */
.btn-jcinema{
    background:#e50914;
    border:none;
    padding:8px 22px;
    color:white;
    border-radius:8px;
}

.btn-jcinema:hover{
    background:#ff1e28;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-black px-4 fixed-top">
    <a href="/" class="text-danger fw-bold fs-4 text-decoration-none">JCinema</a>
</nav>

<div style="height:70px"></div>

<!-- ================= JADWAL ================= -->
<div class="schedule-wrapper" id="scheduleWrapper">

    <div class="container">

        <h1>Jadwal Tayang</h1>
        <p class="text-secondary">{{ $film->judul }}</p>

        <!-- STUDIO 1 -->
        <div class="schedule-card"
             onmouseenter="setBg('bg-studio-1')"
             onmouseleave="resetBg()">
            <div>
                <h5>Studio 1</h5>
                <p class="mb-0">10:00 WIB</p>
            </div>
            <a href="/order/{{ $film->id }}?studio=Studio 1&jam=10:00">
                <button class="btn-jcinema">Pesan Tiket</button>
            </a>
        </div>

        <!-- STUDIO 2 -->
        <div class="schedule-card"
             onmouseenter="setBg('bg-studio-2')"
             onmouseleave="resetBg()">
            <div>
                <h5>Studio 2</h5>
                <p class="mb-0">13:00 WIB</p>
            </div>
            <a href="/order/{{ $film->id }}?studio=Studio 2&jam=13:00">
                <button class="btn-jcinema">Pesan Tiket</button>
            </a>
        </div>

        <!-- STUDIO 3 -->
        <div class="schedule-card"
             onmouseenter="setBg('bg-studio-3')"
             onmouseleave="resetBg()">
            <div>
                <h5>Studio 3</h5>
                <p class="mb-0">16:00 WIB</p>
            </div>
            <a href="/order/{{ $film->id }}?studio=Studio 3&jam=16:00">
                <button class="btn-jcinema">Pesan Tiket</button>
            </a>
        </div>

        <!-- STUDIO 4 -->
        <div class="schedule-card"
             onmouseenter="setBg('bg-studio-4')"
             onmouseleave="resetBg()">
            <div>
                <h5>Studio 4</h5>
                <p class="mb-0">19:00 WIB</p>
            </div>
            <a href="/order/{{ $film->id }}?studio=Studio 4&jam=19:00">
                <button class="btn-jcinema">Pesan Tiket</button>
            </a>
        </div>

    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
const wrapper = document.getElementById('scheduleWrapper');

function setBg(bg){
    wrapper.className = 'schedule-wrapper ' + bg;
}

function resetBg(){
    wrapper.className = 'schedule-wrapper';
}
</script>

</body>
</html>
