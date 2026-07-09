<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body{
            background:#f4f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar{
            background: linear-gradient(90deg,#0d6efd,#6610f2);
            box-shadow:0 4px 12px rgba(0,0,0,.15);
        }

        .navbar-brand{
            font-size:1.5rem;
            font-weight:700;
            color:#fff !important;
        }

        .nav-link{
            color:rgba(255,255,255,.85)!important;
            transition:.3s;
            border-radius:8px;
            padding:8px 15px !important;
        }

        .nav-link:hover,
        .nav-link.active{
            background:rgba(255,255,255,.15);
            color:#fff!important;
        }

        .content-card{
            background:#fff;
            border:none;
            border-radius:18px;
            padding:30px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        footer{
            color:#6c757d;
            text-align:center;
            padding:20px 0;
            margin-top:40px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('posts.index') }}">
            <i class="bi bi-journal-code"></i> BlogOne
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <div class="navbar-nav ms-auto">
                
                <a class="nav-link" href="{{ route('posts.index2') }}">
                    <i class="bi bi-journal-text"></i>
                    ALL POSTS
                </a>
                <a class="nav-link {{ request()->routeIs('posts.index') ? 'active' : '' }}"
                   href="{{ route('posts.index') }}">
                    <i class="bi bi-house-door"></i>
                    Posts
                </a>




            </div>

        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="content-card">

        @yield('content')

    </div>

</div>

<footer>
    © {{ date('Y') }} BlogOne. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>