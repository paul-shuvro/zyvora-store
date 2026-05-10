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

        footer{
            background:linear-gradient(
                to right,
                #F4EFD8,
                #F8F3E7,
                #F4EFD8
            );
            color:#111;
            padding:35px 0 20px;
            margin-top:60px;
        }

        .footer-content{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:40px;
        }

        .footer-left{
            max-width:330px;
            margin-right:20px;
        }

        .footer-logo{
            width:280px;
            max-width:100%;
            margin-bottom:18px;
        }

        .footer-description{
            line-height:1.8;
            font-size:15px;
            color:#333;
            margin:0;
        }

        .footer-contact{
            border-left:1px solid #E79B2D;
            padding-left:30px;
            min-width:270px;
        }

        .footer-contact-item{
            display:flex;
            align-items:flex-start;
            gap:18px;
            color:#111;
            font-size:15px;
            margin-bottom:18px;
        }

        .footer-contact-item i{
            font-size:22px;
            line-height:1;
        }

        .footer-contact h5{
            font-size:18px;
            font-weight:700;
            margin:18px 0 14px;
        }

        .social-icons{
            display:flex;
            gap:18px;
        }

        .social-icons a{
            width:38px;
            height:38px;
            border:2px solid #111;
            border-radius:50%;
            color:#111;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:17px;
            transition:0.3s;
        }

        .social-icons a:hover{
            color:#E79B2D;
            transform:translateY(-3px);
        }

        .footer-image{
            flex:1;
            text-align:right;
        }

        .footer-image img{
            width:650px;
            max-width:100%;
        }

        .footer-bottom{
            margin-top:25px;
            font-size:14px;
            display:flex;
            justify-content:center;
            align-items:center;
            gap:26px;
            flex-wrap:wrap;
            color:#111;
        }

        .footer-bottom a{
            color:#111;
            padding-left:26px;
            border-left:1px solid #E79B2D;
        }

        .footer-bottom a:hover{
            color:#E79B2D;
        }

        @media (max-width: 991px){
            .footer-content{
                flex-direction:column;
                align-items:flex-start;
            }

            .footer-contact{
                border-left:0;
                padding-left:0;
            }

            .footer-image{
                width:100%;
                text-align:center;
            }
        }
    </style>
</head>
<body>

@include('partials.header')

@yield('content')

@include('partials.footer')

</body>
</html>
