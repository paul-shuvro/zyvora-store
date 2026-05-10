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
            display:inline-block;
        }

        .logo-img{
            width: 180px;
            height: auto;
            display:block;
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

        .site-footer{
    background:linear-gradient(to right, #E8DDBF, #F4EFD8, #E8DDBF);
    padding:55px 0 25px;
    margin-top:50px;
    color:#111;
    border-top:1px solid rgba(0,0,0,0.08);
}

.footer-main{
    display:grid;
    grid-template-columns:1.4fr 1.2fr 0.8fr 0.8fr;
    gap:40px;
    align-items:start;
}

.footer-brand h2{
    font-size:42px;
    font-weight:800;
    letter-spacing:2px;
    margin-bottom:5px;
}

.footer-tagline{
    font-weight:700;
    letter-spacing:3px;
    font-size:13px;
    margin-bottom:25px;
}

.footer-description{
    color:#333;
    line-height:1.8;
    font-size:15px;
}

.site-footer h5{
    font-weight:700;
    margin-bottom:18px;
}

.footer-contact p{
    display:flex;
    gap:12px;
    margin-bottom:14px;
    color:#222;
}

.footer-links a{
    display:block;
    color:#222;
    margin-bottom:12px;
}

.footer-links a:hover,
.footer-bottom a:hover{
    color:#ff6600;
}

.social-icons{
    display:flex;
    gap:14px;
}

.social-icons a{
    width:38px;
    height:38px;
    border:1px solid #111;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#111;
    transition:0.3s;
}

.social-icons a:hover{
    background:#ff6600;
    border-color:#ff6600;
    color:#fff;
    transform:translateY(-3px);
}

.footer-bottom{
    border-top:1px solid rgba(0,0,0,0.12);
    margin-top:35px;
    padding-top:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:22px;
    flex-wrap:wrap;
    font-size:14px;
}

.footer-bottom p{
    margin:0;
}

.footer-bottom-links{
    display:flex;
    align-items:center;
    gap:0;
    flex-wrap:wrap;
}

.footer-bottom a{
    color:#222;
    margin:0;
    padding:0 18px;
    border-left:1px solid #E79B2D;
}

.footer-bottom a:hover{
    color:#ff6600;
}


@media (max-width: 991px){
    .footer-main{
        grid-template-columns:1fr 1fr;
    }
}

@media (max-width: 575px){
    .footer-main{
        grid-template-columns:1fr;
    }

    .footer-bottom a{
        margin-top:8px;
    }
}

.footer-logo{
    width:230px;
    max-width:100%;
    height:auto;
    display:block;
    margin-bottom:20px;
}
.footer-about .footer-description{
    margin-bottom:22px;
}

.follow-title{
    margin-top:10px;
    margin-bottom:14px;
}
.footer-contact p{
    display:flex;
    align-items:flex-start;
    gap:12px;
    margin-bottom:16px;
}

    </style>
</head>
<body>

@include('partials.header')

@yield('content')

@include('partials.footer')

</body>
</html>
