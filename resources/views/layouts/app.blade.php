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
            font-family:'Playfair Display', Georgia, serif;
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

        .zyvora-announcement-bar{
            position:relative;
            min-height:38px;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            padding:7px 54px;
            background:#111315;
            color:#fff;
            border-bottom:1px solid rgba(255,255,255,.08);
        }

        .zyvora-announcement-track{
            position:relative;
            width:100%;
            min-height:22px;
            display:grid;
            place-items:center;
            text-align:center;
        }

        .zyvora-announcement-message{
            position:absolute;
            inset:0;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0;
            color:#fff;
            font-size:13px;
            font-weight:700;
            letter-spacing:.02em;
            opacity:0;
            transform:translateY(12px);
            transition:opacity .38s ease, transform .38s ease;
            pointer-events:none;
        }

        .zyvora-announcement-message.is-active{
            opacity:1;
            transform:translateY(0);
        }

        .zyvora-announcement-control{
            position:absolute;
            left:18px;
            top:50%;
            width:26px;
            height:26px;
            display:grid;
            place-items:center;
            padding:0;
            border:1px solid rgba(255,255,255,.25);
            border-radius:50%;
            background:transparent;
            color:#fff;
            font-size:13px;
            transform:translateY(-50%);
            cursor:pointer;
        }

        .zyvora-announcement-control:hover{
            border-color:#ff6600;
            color:#ff6600;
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

        .header-cart-link{
            position:relative;
            display:inline-block;
        }

        .header-cart-count{
            position:absolute;
            top:-8px;
            right:-10px;
            min-width:20px;
            height:20px;
            padding:0 6px;
            border-radius:999px;
            background:#ff6600;
            color:#fff;
            border:2px solid #F3EFD9;
            font-size:12px;
            font-weight:900;
            line-height:16px;
            text-align:center;
        }

        .header-cart-icon{
            width:38px;
            height:38px;
            object-fit:contain;
            vertical-align:middle;
        }

        .header-account-icon{
            width:38px;
            height:38px;
            object-fit:contain;
            vertical-align:middle;
        }

        .header-wishlist-icon{
            width:38px;
            height:38px;
            object-fit:contain;
            vertical-align:middle;
        }

        .header-wishlist-link{
            position:relative;
            display:inline-block;
        }

        .header-wishlist-count{
            position:absolute;
            top:-8px;
            right:-10px;
            min-width:20px;
            height:20px;
            padding:0 6px;
            border:2px solid #F3EFD9;
            border-radius:999px;
            background:#ff6600;
            color:#fff;
            font-size:12px;
            font-weight:900;
            line-height:16px;
            text-align:center;
        }

        .zyvora-page-loader{
            position:fixed;
            inset:0;
            z-index:9999;
            display:flex;
            align-items:center;
            justify-content:center;
            background:rgba(243,239,217,.86);
            backdrop-filter:blur(5px);
            transition:opacity .22s ease, visibility .22s ease;
        }

        .zyvora-page-loader.is-hidden{
            opacity:0;
            visibility:hidden;
            pointer-events:none;
        }

        .zyvora-page-loader img{
            width:78px;
            height:78px;
            object-fit:contain;
            animation:zyvora-refresh-spin 1s linear infinite;
        }

        @keyframes zyvora-refresh-spin{
            to{
                transform:rotate(360deg);
            }
        }

        .navbar-area{
            background:#F3EFD9;
        }

        .navbar-area .navbar{
            min-height:44px;
            padding:1px 0;
        }

        .navbar-nav .nav-link{
            color:#111;
            font-weight:600;
            padding:7px 12px;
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
    transform:translateX(24px);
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

    .footer-bottom{
        transform:none;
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

/* ================================
   ZYVORA HERO SECTION
================================ */

.zyvora-hero-section{
    padding:55px 0;
}

.zyvora-hero-main{
    height:560px;
    position:relative;
    overflow:hidden;
    border-radius:22px;
    box-shadow:0 18px 45px rgba(0,0,0,0.12);
}

.zyvora-hero-img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.7s ease;
}

.zyvora-hero-main:hover .zyvora-hero-img{
    transform:scale(1.06);
}

.zyvora-hero-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        90deg,
        rgba(0,0,0,0.78),
        rgba(0,0,0,0.42),
        rgba(0,0,0,0.05)
    );
}

.zyvora-hero-content{
    position:absolute;
    top:50%;
    left:55px;
    transform:translateY(-50%);
    color:#fff;
    max-width:560px;
    z-index:2;
}

.zyvora-hero-badge{
    display:inline-block;
    background:#ff6600;
    color:#fff;
    padding:9px 20px;
    border-radius:40px;
    font-size:14px;
    font-weight:700;
    margin-bottom:22px;
}

.zyvora-hero-content h1{
    font-size:56px;
    line-height:1.08;
    font-weight:900;
    margin-bottom:22px;
}

.zyvora-hero-content p{
    font-size:18px;
    line-height:1.7;
    color:#f2f2f2;
    margin-bottom:32px;
}

.zyvora-hero-buttons{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
}

.zyvora-btn-primary{
    background:#ff6600;
    color:#fff;
    padding:14px 34px;
    border-radius:40px;
    font-weight:800;
    transition:0.3s;
}

.zyvora-btn-primary:hover{
    background:#111;
    color:#fff;
}

.zyvora-btn-light{
    background:#fff;
    color:#111;
    padding:14px 34px;
    border-radius:40px;
    font-weight:800;
    transition:0.3s;
}

.zyvora-btn-light:hover{
    background:#ff6600;
    color:#fff;
}

.zyvora-side-banner{
    height:268px;
    position:relative;
    overflow:hidden;
    border-radius:22px;
    box-shadow:0 18px 45px rgba(0,0,0,0.12);
}

.zyvora-side-img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.7s ease;
}

.zyvora-side-img-fashion{
    object-position:center 24%;
}

.zyvora-side-banner:hover .zyvora-side-img{
    transform:scale(1.08);
}

.zyvora-side-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        180deg,
        rgba(0,0,0,0.1),
        rgba(0,0,0,0.75)
    );
}

.zyvora-side-content{
    position:absolute;
    left:30px;
    right:30px;
    bottom:28px;
    color:#fff;
    z-index:2;
}

.zyvora-side-content span{
    display:inline-block;
    background:#ff6600;
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    margin-bottom:12px;
}

.zyvora-side-content h3{
    font-size:27px;
    font-weight:900;
    margin-bottom:10px;
}

.zyvora-side-content a{
    color:#fff;
    font-weight:800;
    border-bottom:2px solid #ff6600;
}

/* Responsive */
@media(max-width:991px){
    .zyvora-hero-main{
        height:500px;
    }

    .zyvora-hero-content h1{
        font-size:42px;
    }

    .zyvora-side-banner{
        height:260px;
    }
}

@media(max-width:576px){
    .zyvora-hero-section{
        padding:35px 0;
    }

    .zyvora-hero-main{
        height:470px;
        border-radius:16px;
    }

    .zyvora-hero-content{
        left:25px;
        right:25px;
    }

    .zyvora-hero-content h1{
        font-size:34px;
    }

    .zyvora-hero-content p{
        font-size:15px;
    }

    .zyvora-btn-primary,
    .zyvora-btn-light{
        padding:12px 24px;
        font-size:14px;
    }

    .zyvora-side-banner{
        height:230px;
        border-radius:16px;
    }
}

/* ================================
   FEATURED CATEGORIES
================================ */

.zyvora-categories-section{
    padding:40px 0 70px;
}

.zyvora-section-header{
    text-align:center;
    margin-bottom:50px;
}

.zyvora-section-subtitle{
    display:inline-block;
    background:#ff6600;
    color:#fff;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px;
    font-weight:700;
    margin-bottom:16px;
}

.zyvora-section-title{
    font-size:46px;
    font-weight:900;
    color:#111;
    margin-bottom:16px;
}

.zyvora-section-text{
    color:#666;
    font-size:17px;
    max-width:700px;
    margin:auto;
}

.zyvora-category-card{
    position:relative;
    height:360px;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.zyvora-category-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.7s ease;
}

.zyvora-category-card:hover img{
    transform:scale(1.08);
}

.zyvora-category-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        180deg,
        rgba(0,0,0,0.15),
        rgba(0,0,0,0.75)
    );
}

.zyvora-category-content{
    position:absolute;
    left:30px;
    bottom:30px;
    z-index:2;
    color:#fff;
}

.zyvora-category-content span{
    display:inline-block;
    background:#ff6600;
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    margin-bottom:14px;
}

.zyvora-category-content h3{
    font-size:34px;
    font-weight:900;
    margin-bottom:12px;
}

.zyvora-category-content a{
    color:#fff;
    font-weight:700;
    border-bottom:2px solid #ff6600;
}

@media(max-width:768px){

    .zyvora-section-title{
        font-size:34px;
    }

    .zyvora-category-card{
        height:300px;
        border-radius:18px;
    }

    .zyvora-category-content h3{
        font-size:28px;
    }

}

/* ================================
   TRENDING PRODUCTS
================================ */

.zyvora-products-section{
    padding:35px 0 80px;
}

.zyvora-product-card{
    background:#fff;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 14px 35px rgba(0,0,0,0.10);
    transition:0.35s ease;
    height:100%;
}

.zyvora-product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

.zyvora-product-image{
    height:270px;
    position:relative;
    overflow:hidden;
    background:#f6f6f6;
}

.zyvora-product-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.6s ease;
}

.zyvora-product-card:hover .zyvora-product-image img{
    transform:scale(1.08);
}

.zyvora-product-image-placeholder{
    width:100%;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:24px;
    color:#777;
    font-size:18px;
    font-weight:700;
    text-align:center;
    background:#f3f3f3;
}

.zyvora-discount-badge{
    position:absolute;
    top:18px;
    left:18px;
    background:#ff6600;
    color:#fff;
    padding:7px 13px;
    border-radius:30px;
    font-size:13px;
    font-weight:800;
}

.zyvora-wishlist-btn{
    position:absolute;
    top:16px;
    right:16px;
    width:42px;
    height:42px;
    border-radius:50%;
    border:none;
    background:#fff;
    color:#111;
    font-size:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:0.3s ease;
}

.zyvora-wishlist-btn:hover{
    background:#ff6600;
    color:#fff;
}

.zyvora-wishlist-form{
    position:absolute;
    top:12px;
    right:12px;
    z-index:2;
}

.zyvora-wishlist-form .zyvora-wishlist-btn{
    position:static;
}

.zyvora-wishlist-btn.is-active{
    background:#ff6600;
    color:#fff;
}

.zyvora-product-info{
    padding:22px;
}

.zyvora-product-category{
    color:#ff6600;
    font-size:13px;
    font-weight:800;
    text-transform:uppercase;
}

.zyvora-product-title{
    font-size:20px;
    font-weight:900;
    color:#111;
    margin:10px 0;
    line-height:1.3;
}

.zyvora-product-rating{
    color:#ffb400;
    font-size:14px;
    margin-bottom:12px;
}

.zyvora-product-rating span{
    color:#777;
    margin-left:6px;
    font-weight:600;
}

.zyvora-product-price{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:18px;
}

.new-price{
    color:#111;
    font-size:20px;
    font-weight:900;
}

.old-price{
    color:#999;
    font-size:15px;
    text-decoration:line-through;
    font-weight:600;
}

.zyvora-cart-btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    background:#111;
    color:#fff;
    padding:13px 20px;
    border-radius:40px;
    border:0;
    font-weight:800;
    transition:0.3s ease;
    width:100%;
}

.zyvora-cart-btn:hover{
    background:#ff6600;
    color:#fff;
}

.zyvora-product-detail-list{
    margin:0;
    padding-left:22px;
    color:#6c757d;
    font-size:inherit;
    line-height:inherit;
}

.zyvora-product-detail-list li{
    padding-left:8px;
    margin-bottom:8px;
}

.zyvora-product-detail-list span{
    color:#111;
    font-weight:900;
}

.zyvora-cart-form{
    margin:0;
}

.zyvora-flash-wrap{
    position:fixed;
    top:18px;
    right:18px;
    z-index:10000;
    display:grid;
    gap:10px;
    max-width:min(360px, calc(100vw - 36px));
}

.zyvora-flash{
    position:relative;
    overflow:hidden;
    padding:14px 18px;
    border-radius:8px;
    background:#111;
    color:#fff;
    font-size:15px;
    font-weight:800;
    box-shadow:0 18px 40px rgba(0,0,0,.18);
    transform:translateX(calc(100% + 24px));
    opacity:0;
    animation:zyvora-flash-enter .38s cubic-bezier(.22,1,.36,1) forwards;
    transition:opacity .28s ease, transform .28s ease;
}

.zyvora-flash::after{
    content:'';
    position:absolute;
    left:0;
    right:0;
    bottom:0;
    height:3px;
    background:#ff6600;
    transform-origin:left;
    animation:zyvora-flash-timer 2.6s linear forwards;
}

.zyvora-flash.is-leaving{
    opacity:0;
    transform:translateX(calc(100% + 24px)) scale(.96);
}

.zyvora-flash.is-paused::after{
    animation-play-state:paused;
}

.zyvora-flash-error{
    background:#b42318;
}

.zyvora-flash-error::after{
    background:#ffd0cc;
}

@keyframes zyvora-flash-enter{
    from{
        transform:translateX(calc(100% + 24px)) scale(.96);
        opacity:0;
    }

    to{
        transform:translateX(0) scale(1);
        opacity:1;
    }
}

@keyframes zyvora-flash-timer{
    from{transform:scaleX(1)}
    to{transform:scaleX(0)}
}

@media(prefers-reduced-motion:reduce){
    .zyvora-flash,
    .zyvora-flash::after{
        animation:none;
    }

    .zyvora-flash{
        transform:none;
        opacity:1;
    }
}

.zyvora-cart-page{
    padding:70px 0;
}

.zyvora-cart-panel{
    display:grid;
    grid-template-columns:1fr 360px;
    gap:26px;
    align-items:start;
}

.zyvora-cart-items,
.zyvora-cart-summary{
    background:#fff;
    border:1px solid rgba(0,0,0,.08);
    border-radius:18px;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
}

.zyvora-cart-item{
    display:grid;
    grid-template-columns:110px 1fr auto;
    gap:18px;
    padding:20px;
    border-bottom:1px solid rgba(0,0,0,.08);
}

.zyvora-cart-item:last-child{
    border-bottom:0;
}

.zyvora-cart-item-image{
    width:110px;
    height:110px;
    border-radius:14px;
    overflow:hidden;
    background:#f4f4f4;
}

.zyvora-cart-item-image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.zyvora-cart-item-title{
    font-size:20px;
    font-weight:900;
    margin:0 0 8px;
    color:#111;
}

.zyvora-cart-item-meta{
    color:#666;
    font-size:14px;
    font-weight:700;
    margin-bottom:12px;
}

.zyvora-cart-actions{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    align-items:center;
}

.zyvora-cart-quantity{
    width:86px;
    height:42px;
    border:1px solid rgba(0,0,0,.14);
    border-radius:12px;
    padding:0 12px;
    font-weight:800;
}

.zyvora-cart-update,
.zyvora-cart-remove{
    border:0;
    border-radius:999px;
    padding:10px 16px;
    font-size:13px;
    font-weight:900;
}

.zyvora-cart-update{
    background:#111;
    color:#fff;
}

.zyvora-cart-remove{
    background:#f4e7df;
    color:#b42318;
}

.zyvora-cart-item-price{
    text-align:right;
    min-width:120px;
}

.zyvora-cart-item-price strong{
    display:block;
    color:#111;
    font-size:20px;
}

.zyvora-cart-item-price span{
    color:#666;
    font-size:13px;
    font-weight:700;
}

.zyvora-cart-summary{
    padding:24px;
    position:sticky;
    top:18px;
}

.zyvora-cart-summary-row{
    display:flex;
    justify-content:space-between;
    gap:18px;
    padding:13px 0;
    border-bottom:1px solid rgba(0,0,0,.08);
    font-weight:800;
}

.zyvora-cart-summary-total{
    font-size:24px;
    color:#ff6600;
    border-bottom:0;
}

.zyvora-empty-cart{
    background:#fff;
    border-radius:18px;
    padding:60px 24px;
    text-align:center;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
}

.zyvora-auth-page{
    padding:70px 0;
}

.zyvora-auth-shell{
    display:grid;
    grid-template-columns:minmax(0, 1fr) 420px;
    gap:28px;
    align-items:stretch;
}

.zyvora-auth-panel,
.zyvora-auth-aside,
.zyvora-dashboard-card{
    background:#fff;
    border:1px solid rgba(0,0,0,.08);
    border-radius:18px;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
}

.zyvora-auth-panel{
    padding:42px;
}

.zyvora-auth-title{
    color:#111;
    font-size:46px;
    font-weight:900;
    margin:16px 0 12px;
}

.zyvora-auth-text{
    color:#555;
    font-size:17px;
    line-height:1.8;
    margin:0 0 26px;
    max-width:680px;
}

.zyvora-auth-form{
    display:grid;
    gap:18px;
}

.zyvora-auth-form label{
    display:block;
    color:#111;
    font-size:14px;
    font-weight:900;
    margin-bottom:8px;
}

.zyvora-auth-form input[type="text"],
.zyvora-auth-form input[type="email"],
.zyvora-auth-form input[type="password"]{
    width:100%;
    height:54px;
    border:1px solid rgba(0,0,0,.14);
    border-radius:14px;
    padding:0 16px;
    color:#111;
    background:#fff;
    font-size:16px;
    font-weight:700;
    outline:none;
    transition:border-color .2s ease, box-shadow .2s ease;
}

.zyvora-auth-form input:focus{
    border-color:#ff6600;
    box-shadow:0 0 0 4px rgba(255,102,0,.12);
}

.zyvora-check-row{
    display:flex !important;
    align-items:center;
    gap:10px;
    margin:0 !important;
    color:#333;
}

.zyvora-check-row input{
    width:18px;
    height:18px;
    accent-color:#ff6600;
}

.zyvora-auth-submit,
.zyvora-auth-logout{
    border:0;
    border-radius:999px;
    padding:15px 28px;
    background:#111;
    color:#fff;
    font-size:15px;
    font-weight:900;
    transition:.25s ease;
}

.zyvora-auth-submit{
    width:100%;
}

.zyvora-auth-submit:hover,
.zyvora-auth-logout:hover{
    background:#ff6600;
    color:#fff;
}

.zyvora-field-error{
    color:#b42318;
    font-size:13px;
    font-weight:800;
    margin-top:7px;
}

.zyvora-auth-switch{
    color:#555;
    font-weight:800;
    margin:22px 0 0;
    text-align:center;
}

.zyvora-auth-switch a{
    color:#ff6600;
}

.zyvora-auth-aside{
    padding:36px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    background:linear-gradient(145deg, #fff, #fff7e9);
}

.zyvora-auth-icon{
    width:96px;
    height:96px;
    border-radius:28px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f3efd9;
    margin-bottom:26px;
}

.zyvora-auth-icon img{
    width:72px;
    height:72px;
    object-fit:contain;
}

.zyvora-auth-aside h2{
    color:#111;
    font-size:34px;
    font-weight:900;
    line-height:1.2;
    margin:0 0 14px;
}

.zyvora-auth-aside p{
    color:#555;
    font-size:16px;
    line-height:1.8;
    margin:0;
}

.zyvora-dashboard-head{
    display:flex;
    justify-content:space-between;
    gap:24px;
    align-items:flex-start;
    margin-bottom:28px;
}

.zyvora-dashboard-grid{
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:22px;
}

.zyvora-dashboard-card{
    padding:28px;
}

.zyvora-dashboard-card span{
    display:inline-flex;
    padding:8px 14px;
    border-radius:999px;
    background:#ff6600;
    color:#fff;
    font-size:13px;
    font-weight:900;
    margin-bottom:18px;
}

.zyvora-dashboard-card h2{
    color:#111;
    font-size:28px;
    font-weight:900;
    margin:0 0 10px;
}

.zyvora-dashboard-card p{
    color:#555;
    line-height:1.7;
    margin:0;
}

.zyvora-dashboard-card a{
    display:inline-flex;
    margin-top:18px;
    color:#ff6600;
    font-weight:900;
}

.zyvora-order-page{
    padding:64px 0 84px;
}

.zyvora-order-heading{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:24px;
    margin-bottom:30px;
}

.zyvora-order-heading h1{
    color:#111;
    font-size:44px;
    font-weight:900;
    margin:14px 0 8px;
}

.zyvora-order-heading p{
    color:#666;
    font-size:16px;
    margin:0;
}

.zyvora-checkout-steps{
    display:flex;
    align-items:center;
    gap:8px;
}

.zyvora-checkout-steps span{
    display:inline-flex;
    align-items:center;
    min-height:36px;
    padding:0 14px;
    border:1px solid rgba(0,0,0,.12);
    border-radius:999px;
    background:#fff;
    color:#777;
    font-size:13px;
    font-weight:900;
}

.zyvora-checkout-steps .is-done{
    color:#137333;
    border-color:#b7ddc3;
    background:#edf8f0;
}

.zyvora-checkout-steps .is-active{
    color:#fff;
    border-color:#111;
    background:#111;
}

.zyvora-order-alert{
    display:flex;
    flex-direction:column;
    gap:4px;
    margin-bottom:20px;
    padding:16px 18px;
    border:1px solid #efc4c0;
    border-radius:8px;
    background:#fff4f3;
    color:#8d1c13;
}

.zyvora-checkout-grid,
.zyvora-order-detail-grid{
    display:grid;
    grid-template-columns:minmax(0, 1fr) 390px;
    gap:24px;
    align-items:start;
}

.zyvora-order-surface,
.zyvora-checkout-summary,
.zyvora-account-orders,
.zyvora-admin-order-table-wrap{
    background:#fff;
    border:1px solid rgba(0,0,0,.09);
    border-radius:8px;
    box-shadow:0 14px 36px rgba(0,0,0,.07);
}

.zyvora-order-surface{
    padding:28px;
}

.zyvora-order-surface-head{
    display:flex;
    align-items:flex-start;
    gap:14px;
    margin-bottom:24px;
}

.zyvora-order-surface-head>span{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    flex:0 0 38px;
    width:38px;
    height:38px;
    border-radius:50%;
    background:#111;
    color:#fff;
    font-size:13px;
    font-weight:900;
}

.zyvora-order-surface h2,
.zyvora-order-surface-head h2,
.zyvora-checkout-summary h2{
    color:#111;
    font-size:21px;
    font-weight:900;
    margin:0 0 5px;
}

.zyvora-order-surface p,
.zyvora-order-surface-head p{
    color:#666;
    line-height:1.7;
    margin:0 0 12px;
}

.zyvora-checkout-fields{
    display:grid;
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:18px;
}

.zyvora-field-wide{
    grid-column:1 / -1;
}

.zyvora-field label{
    display:block;
    color:#222;
    font-size:13px;
    font-weight:900;
    margin-bottom:7px;
}

.zyvora-field input,
.zyvora-field textarea,
.zyvora-field select{
    width:100%;
    border:1px solid rgba(0,0,0,.15);
    border-radius:6px;
    background:#fff;
    color:#111;
    padding:12px 13px;
    outline:none;
    transition:border-color .2s ease, box-shadow .2s ease;
}

.zyvora-field input,
.zyvora-field select{
    height:48px;
}

.zyvora-field input:focus,
.zyvora-field textarea:focus,
.zyvora-field select:focus{
    border-color:#ff6600;
    box-shadow:0 0 0 3px rgba(255,102,0,.12);
}

.zyvora-field small{
    display:block;
    color:#b42318;
    font-weight:800;
    margin-top:5px;
}

.zyvora-payment-choice{
    border-top:1px solid rgba(0,0,0,.08);
    margin-top:30px;
    padding-top:28px;
}

.zyvora-payment-option{
    display:grid;
    grid-template-columns:auto auto 1fr auto;
    align-items:center;
    gap:14px;
    padding:16px;
    border:1px solid #f0b184;
    border-radius:8px;
    background:#fff8f2;
    cursor:pointer;
    margin-bottom:10px;
}

.zyvora-payment-option.is-disabled{
    border-color:#ddd;
    background:#f5f5f5;
    cursor:not-allowed;
    opacity:.62;
}

.zyvora-payment-option input{
    accent-color:#ff6600;
}

.zyvora-payment-mark{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:42px;
    height:42px;
    border-radius:50%;
    background:#111;
    color:#fff;
}

.zyvora-payment-option strong,
.zyvora-payment-option small{
    display:block;
}

.zyvora-payment-option small{
    color:#666;
    margin-top:3px;
}

.zyvora-payment-option>i{
    color:#137333;
}

.zyvora-checkout-summary{
    position:sticky;
    top:20px;
    padding:24px;
}

.zyvora-checkout-products{
    display:grid;
    gap:14px;
}

.zyvora-checkout-product{
    display:grid;
    grid-template-columns:58px minmax(0, 1fr) auto;
    align-items:center;
    gap:12px;
    padding-bottom:14px;
    border-bottom:1px solid rgba(0,0,0,.08);
}

.zyvora-checkout-product-image{
    width:58px;
    height:58px;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:6px;
    background:#f2f2f2;
    color:#111;
    font-weight:900;
}

.zyvora-checkout-product-image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.zyvora-checkout-product strong,
.zyvora-checkout-product small{
    display:block;
}

.zyvora-checkout-product small{
    color:#777;
    font-size:12px;
    margin-top:4px;
}

.zyvora-checkout-product>strong{
    text-align:right;
}

.zyvora-checkout-totals{
    display:grid;
    gap:12px;
    margin-top:20px;
    padding-top:18px;
    border-top:1px solid rgba(0,0,0,.1);
}

.zyvora-checkout-totals>div{
    display:flex;
    justify-content:space-between;
    gap:16px;
    color:#555;
}

.zyvora-checkout-totals .is-total{
    color:#111;
    font-size:21px;
    padding-top:12px;
    border-top:1px solid rgba(0,0,0,.1);
}

.zyvora-place-order-btn,
.zyvora-order-secondary-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    min-height:48px;
    padding:0 22px;
    border-radius:6px;
    font-size:14px;
    font-weight:900;
    transition:.2s ease;
}

.zyvora-place-order-btn{
    width:100%;
    margin-top:20px;
    border:1px solid #111;
    background:#111;
    color:#fff;
}

.zyvora-place-order-btn:hover{
    background:#ff6600;
    border-color:#ff6600;
}

.zyvora-order-secondary-btn{
    border:1px solid rgba(0,0,0,.18);
    background:#fff;
    color:#111;
}

.zyvora-order-secondary-btn:hover{
    color:#fff;
    border-color:#111;
    background:#111;
}

.zyvora-checkout-note{
    color:#777;
    text-align:center;
    font-size:12px;
    line-height:1.6;
    margin:13px 0 0;
}

.zyvora-order-success{
    max-width:880px;
    margin:0 auto;
    padding:54px;
    text-align:center;
    background:#fff;
    border:1px solid rgba(0,0,0,.09);
    border-radius:8px;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
}

.zyvora-success-mark{
    width:76px;
    height:76px;
    margin:0 auto 22px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#157347;
    color:#fff;
    font-size:38px;
}

.zyvora-order-success h1{
    color:#111;
    font-size:46px;
    font-weight:900;
    margin:16px 0 10px;
}

.zyvora-order-success>p{
    color:#666;
    max-width:640px;
    margin:0 auto;
    line-height:1.8;
}

.zyvora-confirmation-meta{
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:1px;
    overflow:hidden;
    margin:34px 0;
    border:1px solid rgba(0,0,0,.1);
    border-radius:8px;
    background:rgba(0,0,0,.1);
}

.zyvora-confirmation-meta span{
    display:block;
    padding:17px 12px;
    background:#fff;
}

.zyvora-confirmation-meta small,
.zyvora-confirmation-meta strong{
    display:block;
}

.zyvora-confirmation-meta small{
    color:#777;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
}

.zyvora-confirmation-meta strong{
    margin-top:5px;
}

.zyvora-order-row{
    display:grid;
    grid-template-columns:1.35fr .8fr .9fr .8fr;
    gap:20px;
    align-items:center;
    margin-bottom:12px;
    padding:20px;
    border:1px solid rgba(0,0,0,.09);
    border-radius:8px;
    background:#fff;
    color:#111;
    box-shadow:0 8px 24px rgba(0,0,0,.05);
    transition:.2s ease;
}

.zyvora-order-row:hover{
    color:#111;
    border-color:#f0a873;
    transform:translateY(-2px);
}

.zyvora-order-row small,
.zyvora-order-row strong,
.zyvora-order-row span{
    display:block;
}

.zyvora-order-row small{
    color:#777;
    font-size:11px;
    font-weight:900;
    text-transform:uppercase;
    margin-bottom:5px;
}

.zyvora-order-row span:not(.zyvora-order-status){
    color:#777;
    font-size:12px;
    margin-top:5px;
}

.zyvora-order-row-total{
    text-align:right;
}

.zyvora-order-status,
.zyvora-payment-status{
    display:inline-flex !important;
    align-items:center;
    justify-content:center;
    width:max-content;
    padding:6px 10px;
    border-radius:999px;
    font-size:11px;
    font-weight:900;
    text-transform:uppercase;
}

.zyvora-order-status-pending{background:#fff3cd;color:#785b00}
.zyvora-order-status-processing{background:#dbeafe;color:#164e96}
.zyvora-order-status-shipped{background:#e9ddff;color:#63329c}
.zyvora-order-status-delivered{background:#d9f4e2;color:#146c36}
.zyvora-order-status-cancelled{background:#fde2e1;color:#a12620}
.zyvora-payment-status{background:#f0f0f0;color:#333}

.zyvora-payment-attempt{
    display:grid;
    grid-template-columns:minmax(0,1fr) auto auto;
    align-items:center;
    gap:10px;
    padding:12px 0;
    border-top:1px solid rgba(0,0,0,.08);
    overflow-wrap:anywhere;
}

.zyvora-payment-attempt strong,
.zyvora-payment-attempt small{
    display:block;
}

.zyvora-payment-attempt small{
    margin-top:3px;
    color:#777;
    font-size:10px;
}

.zyvora-order-side-stack{
    display:grid;
    gap:20px;
}

.zyvora-account-orders{
    padding:24px;
}

.zyvora-account-order-row{
    display:grid;
    grid-template-columns:1fr auto auto;
    gap:18px;
    align-items:center;
    padding:14px 0;
    border-top:1px solid rgba(0,0,0,.08);
    color:#111;
}

.zyvora-account-order-row:hover{
    color:#ff6600;
}

.zyvora-account-order-row small{
    display:block;
    color:#777;
    font-size:12px;
    margin-top:4px;
}

.zyvora-admin-order-filters{
    display:grid;
    grid-template-columns:1.5fr .8fr auto auto;
    gap:14px;
    align-items:end;
    margin-bottom:20px;
    padding:18px;
    border:1px solid rgba(0,0,0,.09);
    border-radius:8px;
    background:#fff;
}

.zyvora-admin-order-filters .zyvora-place-order-btn{
    width:auto;
    margin:0;
}

.zyvora-admin-order-table-wrap{
    overflow-x:auto;
}

.zyvora-admin-order-table{
    width:100%;
    min-width:900px;
    border-collapse:collapse;
}

.zyvora-admin-order-table th,
.zyvora-admin-order-table td{
    padding:16px;
    text-align:left;
    border-bottom:1px solid rgba(0,0,0,.08);
}

.zyvora-admin-order-table th{
    color:#666;
    background:#fafafa;
    font-size:11px;
    font-weight:900;
    text-transform:uppercase;
}

.zyvora-admin-order-table td small{
    display:block;
    color:#777;
    font-size:12px;
    margin-top:4px;
}

.zyvora-order-table-action{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:34px;
    height:34px;
    border-radius:50%;
    background:#111;
    color:#fff;
}

.zyvora-order-table-action:hover{
    color:#fff;
    background:#ff6600;
}

.zyvora-admin-order-update .zyvora-field{
    margin-top:16px;
}

@media(max-width:991px){
    .zyvora-cart-panel{
        grid-template-columns:1fr;
    }

    .zyvora-cart-summary{
        position:static;
    }

    .zyvora-auth-shell,
    .zyvora-dashboard-grid{
        grid-template-columns:1fr;
    }

    .zyvora-dashboard-head{
        flex-direction:column;
    }

    .zyvora-checkout-grid,
    .zyvora-order-detail-grid{
        grid-template-columns:1fr;
    }

    .zyvora-checkout-summary{
        position:static;
    }

    .zyvora-order-row{
        grid-template-columns:1fr 1fr;
    }

    .zyvora-order-row-total{
        text-align:left;
    }

    .zyvora-confirmation-meta{
        grid-template-columns:1fr 1fr;
    }

    .zyvora-admin-order-filters{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:576px){
    .zyvora-cart-item{
        grid-template-columns:88px 1fr;
    }

    .zyvora-cart-item-image{
        width:88px;
        height:88px;
    }

    .zyvora-cart-item-price{
        grid-column:1 / -1;
        text-align:left;
    }

    .zyvora-auth-panel,
    .zyvora-auth-aside,
    .zyvora-dashboard-card{
        padding:24px;
    }

    .zyvora-auth-title{
        font-size:34px;
    }

    .zyvora-order-page{
        padding:40px 0 60px;
    }

    .zyvora-order-heading{
        flex-direction:column;
        align-items:flex-start;
    }

    .zyvora-order-heading h1,
    .zyvora-order-success h1{
        font-size:32px;
    }

    .zyvora-checkout-steps{
        flex-wrap:wrap;
    }

    .zyvora-checkout-fields,
    .zyvora-order-row,
    .zyvora-confirmation-meta,
    .zyvora-admin-order-filters{
        grid-template-columns:1fr;
    }

    .zyvora-order-surface,
    .zyvora-checkout-summary,
    .zyvora-order-success{
        padding:20px;
    }

    .zyvora-checkout-product{
        grid-template-columns:52px minmax(0, 1fr);
    }

    .zyvora-checkout-product>strong{
        grid-column:2;
        text-align:left;
    }

    .zyvora-account-order-row{
        grid-template-columns:1fr;
    }
}

.zyvora-view-all-btn{
    display:inline-block;
    background:#ff6600;
    color:#fff;
    padding:16px 38px;
    border-radius:40px;
    font-weight:800;
    transition:0.3s ease;
}

.zyvora-view-all-btn:hover{
    background:#111;
    color:#fff;
}

@media(max-width:576px){
    .zyvora-product-image{
        height:240px;
    }

    .zyvora-product-title{
        font-size:18px;
    }
}

/* ================================
   BEST SELLERS SECTION
================================ */

.zyvora-best-sellers{
    padding-top:20px;
}

/* ================================
   PROMO BANNER
================================ */

.zyvora-promo-section{
    padding:30px 0 80px;
}

.zyvora-promo-banner{
    background:linear-gradient(
        135deg,
        #111,
        #2d2d2d
    );
    border-radius:24px;
    padding:90px 60px;
    text-align:center;
    color:#fff;
    overflow:hidden;
}

.zyvora-promo-content span{
    display:inline-block;
    background:#ff6600;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px;
    font-weight:800;
    margin-bottom:20px;
}

.zyvora-promo-content h2{
    font-size:54px;
    font-weight:900;
    margin-bottom:20px;
}

.zyvora-promo-content p{
    max-width:700px;
    margin:auto;
    font-size:18px;
    color:#ddd;
    margin-bottom:35px;
}

.zyvora-promo-btn{
    display:inline-block;
    background:#ff6600;
    color:#fff;
    padding:16px 40px;
    border-radius:40px;
    font-weight:800;
}

.zyvora-promo-btn:hover{
    background:#fff;
    color:#111;
}

@media(max-width:768px){

    .zyvora-promo-banner{
        padding:60px 25px;
    }

    .zyvora-promo-content h2{
        font-size:36px;
    }

}
/* ================================
   BRAND SHOWCASE
================================ */

.zyvora-brand-section{
    padding:30px 0 80px;
}

.zyvora-brand-card{
    background:#fff;
    height:120px;
    border-radius:22px;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 14px 35px rgba(0,0,0,0.10);
    transition:0.35s ease;
    border:1px solid rgba(0,0,0,0.04);
}

.zyvora-brand-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
    background:#111;
}

.zyvora-brand-card h4{
    margin:0;
    font-size:24px;
    font-weight:900;
    color:#111;
    transition:0.3s ease;
}

.zyvora-brand-card:hover h4{
    color:#fff;
}
/* ================================
   NEWSLETTER SECTION
================================ */

.zyvora-newsletter-section{
    padding:20px 0 90px;
}

.zyvora-newsletter-box{
    background:#111;
    border-radius:26px;
    padding:65px;
    color:#fff;
    box-shadow:0 18px 45px rgba(0,0,0,0.18);
}

.zyvora-newsletter-subtitle{
    display:inline-block;
    background:#ff6600;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px;
    font-weight:800;
    margin-bottom:18px;
}

.zyvora-newsletter-box h2{
    font-size:44px;
    font-weight:900;
    margin-bottom:16px;
}

.zyvora-newsletter-box p{
    color:#ddd;
    font-size:17px;
    margin:0;
}

.zyvora-newsletter-form{
    display:flex;
    background:#fff;
    padding:8px;
    border-radius:60px;
}

.zyvora-newsletter-form input{
    flex:1;
    border:none;
    outline:none;
    padding:0 22px;
    font-size:16px;
    border-radius:60px;
}

.zyvora-newsletter-form button{
    border:none;
    background:#ff6600;
    color:#fff;
    padding:16px 34px;
    border-radius:50px;
    font-weight:800;
    transition:0.3s ease;
}

.zyvora-newsletter-form button:hover{
    background:#111;
}

@media(max-width:768px){

    .zyvora-newsletter-box{
        padding:45px 25px;
    }

    .zyvora-newsletter-box h2{
        font-size:32px;
    }

    .zyvora-newsletter-form{
        flex-direction:column;
        border-radius:18px;
        gap:10px;
    }

    .zyvora-newsletter-form input{
        height:52px;
    }

}
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class')">

<div class="zyvora-page-loader" data-page-loader aria-hidden="true">
    <img src="{{ asset('assets/images/refresh-icon.svg') }}" alt="">
</div>

<div class="zyvora-flash-wrap">
    @if (session('success'))
        <div class="zyvora-flash" data-flash-message>{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="zyvora-flash zyvora-flash-error" data-flash-message>{{ session('error') }}</div>
    @endif
</div>

@if ((! request()->routeIs('admin.*') || request()->routeIs('admin.login*')) && ! request()->routeIs('dashboard', 'profile.*', 'wishlist.*', 'orders.*', 'checkout.*', 'payments.*', 'addresses.*', 'notifications.*', 'account-activity.*') && ! (request()->routeIs('cart.index') && auth()->check() && ! auth()->user()->is_admin))
    @include('partials.header')
@endif

@yield('content')

@if ((! request()->routeIs('admin.*') || request()->routeIs('admin.login*')) && ! request()->routeIs('dashboard', 'profile.*', 'wishlist.*', 'orders.*', 'checkout.*', 'payments.*', 'addresses.*', 'notifications.*', 'account-activity.*') && ! (request()->routeIs('cart.index') && auth()->check() && ! auth()->user()->is_admin))
    @include('partials.footer')
@endif

@stack('scripts')
<script>
    document.querySelectorAll('[data-announcement-bar]').forEach((bar) => {
        const messages = [...bar.querySelectorAll('[data-announcement-message]')];
        const toggle = bar.querySelector('[data-announcement-toggle]');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let active = messages.findIndex((message) => message.classList.contains('is-active'));
        let paused = reduceMotion;
        let timer = null;

        if (messages.length <= 1) return;
        if (active < 0) active = 0;

        const show = (index) => {
            active = (index + messages.length) % messages.length;
            messages.forEach((message, messageIndex) => {
                message.classList.toggle('is-active', messageIndex === active);
            });
        };

        const stop = () => {
            if (timer) window.clearInterval(timer);
            timer = null;
        };

        const nextDelay = () => (active === messages.length - 1 ? 6000 : 5000);

        const schedule = () => {
            stop();
            if (! paused) {
                timer = window.setTimeout(() => {
                    show(active + 1);
                    schedule();
                }, nextDelay());
            }
        };

        const updateToggle = () => {
            toggle?.setAttribute('aria-pressed', paused ? 'true' : 'false');
            toggle?.setAttribute('aria-label', paused ? 'Resume announcement rotation' : 'Pause announcement rotation');
            const icon = toggle?.querySelector('i');
            if (icon) icon.className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
        };

        toggle?.addEventListener('click', () => {
            paused = ! paused;
            updateToggle();
            schedule();
        });

        bar.addEventListener('mouseenter', stop);
        bar.addEventListener('mouseleave', schedule);
        bar.addEventListener('focusin', stop);
        bar.addEventListener('focusout', schedule);

        updateToggle();
        schedule();
    });
</script>
</body>
</html>
