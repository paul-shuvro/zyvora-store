<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zyvora - Beyond Shopping</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        html,
        body{
            background:#F3EFD9;
            font-family: Arial, sans-serif;
        }

        a{
            text-decoration:none;
        }

        .top-bar{
            background:#111;
            color:#fff;
            padding:8px 0;
            font-size:14px;
        }

        .main-header{
            background:#F3EFD9;
            padding:18px 0;
            border-bottom:1px solid #ddd;
        }

        .logo{
            font-size:34px;
            font-weight:800;
            color:#111;
        }

        .logo-img{
            width: 190px;
            height: 120px;
            object-fit: contain;
        }


        .logo span{
            color:#ff6600;
        }

        .search-box{
            position:relative;
        }

        .search-box input{
            height:50px;
            border-radius:40px;
            padding-left:20px;
        }

        .search-btn{
            position:absolute;
            right:5px;
            top:5px;
            border:none;
            background:#ff6600;
            color:#fff;
            width:40px;
            height:40px;
            border-radius:50%;
        }

        .header-icons a{
            color:#111;
            font-size:24px;
            margin-left:20px;
        }

        .navbar-area{
            background:#F3EFD9;
            border-bottom:1px solid #ddd;
        }

        .navbar-nav .nav-link{
            color:#111;
            font-weight:600;
            padding:18px 16px;
        }

        .navbar-nav .nav-link:hover{
            color:#ff6600;
        }

        .footer-image-section{
            background:#F3EFD9;
            margin-top:40px;
            overflow:hidden;
        }

        .footer-full-image{
            width:100%;
            display:block;
        }
    </style>
</head>
<body>

@include('partials.header')

@yield('content')

@include('partials.footer')

</body>
</html>
