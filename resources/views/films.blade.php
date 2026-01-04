<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Film - JCinema</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#0d0d0f;
            color:white;
        }

        .title{
            margin:30px 0 10px 0;
        }

        .film-card img{
            width:100%;
            border-radius:10px;
            transition:.3s;
        }

        .film-card img:hover{
            transform:scale(1.08);
            cursor:pointer;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-black px-4">
        <h2 class="text-danger fw-bold">JCinema</h2>
    </nav>

    <div class="container">

        <h2 class="title">Daftar Film</h2>
        <p class="text-secondary">Pilih film yang ingin kamu tonton</p>

        <div class="row">

            @for($i = 1; $i <= 8; $i++)
            <div class="col-md-3 mt-4">
                <div class="film-card">

                    <!-- Poster Film -->
                    <a href="/films/{{ $i }}">
                        <img src="https://via.placeholder.com/300x400?text=Film+{{ $i }}">
                    </a>

                    <h5 class="mt-2">Film {{ $i }}</h5>
                </div>
            </div>
            @endfor

        </div>
    </div>

</body>
</html>
