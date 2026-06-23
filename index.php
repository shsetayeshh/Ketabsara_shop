<?php

require_once 'server.php';
if (isset($_SESSION['login'])) {
$UserID=$_SESSION['login'];
$selectCart = mysqli_query($connection, "SELECT  * FROM `tblCart` WHERE `UserID`='$UserID' ");
$selectUser=mysqli_query($connection, "SELECT  `Username` FROM `tblusers` WHERE `UserID`='$UserID' ");
$resultUser=mysqli_fetch_assoc($selectUser);
 
}
$select = mysqli_query($connection, "SELECT  * FROM `tblProducts` ORDER BY RAND() LIMIT 5");
$selectCategory = mysqli_query($connection, "SELECT  `Name` FROM `tblCategory` ");
$resultCategory = mysqli_fetch_assoc($selectCategory);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>کتابسرا</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --cream: #F5F0E8;
            --cream-dark: #EDE5D4;
            --ink: #1A1410;
            --ink-soft: #3D3530;
            --gold: #B8936A;
            --gold-light: #D4AD87;
            --gold-pale: #F0E4D0;
            --rust: #8B4A2F;
            --sage: #5A6B4E;
            --muted: #7A6E65;
            --border: rgba(184, 147, 106, 0.25);
            --shadow: 0 8px 40px rgba(26, 20, 16, 0.12);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, 'Vazirmatn', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            direction: rtl;
        }

        /* ── HEADER ── */
        header {
            background: var(--ink);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(184, 147, 106, 0.3);
        }

        .header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-mark {
            width: 36px;
            height: 36px;
            background: var(--gold);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--ink);
            font-weight: 700;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .logo-sub {
            font-size: 11px;
            color: var(--gold);
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            line-height: 1;
        }

        .search-bar {
            flex: 1;
            max-width: 480px;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(184, 147, 106, 0.3);
            border-radius: 8px;
            padding: 9px 44px 9px 16px;
            color: #fff;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .search-bar input::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        .search-bar input:focus {
            border-color: var(--gold);
            background: rgba(255, 255, 255, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
            font-size: 16px;
            pointer-events: none;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 8px 12px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            border-radius: 8px;
            font-size: 11px;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
            border: none;
            background: none;
            position: relative;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: #fff;
        }

        .nav-item svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
        }

        .cart-badge {
            position: absolute;
            top: 6px;
            left: 10px;
            background: var(--gold);
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── HERO ── */
        .hero {
            background: var(--ink);
            padding: 72px 2rem 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(-45deg,
                    transparent,
                    transparent 60px,
                    rgba(184, 147, 106, 0.03) 60px,
                    rgba(184, 147, 106, 0.03) 61px);
        }

        .hero-badge {
            display: inline-block;
            background: rgba(184, 147, 106, 0.15);
            border: 1px solid rgba(184, 147, 106, 0.35);
            color: var(--gold-light);
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 6px 20px;
            border-radius: 100px;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 5vw, 64px);
            color: #fff;
            line-height: 1.15;
            margin-bottom: 16px;
            position: relative;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 17px;
            max-width: 500px;
            margin: 0 auto 36px;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--ink);
            border: none;
            padding: 13px 32px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            font-family: inherit;
        }

        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
        }

        .btn-ghost {
            background: transparent;
            color: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 13px 28px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
            font-family: inherit;
        }

        .btn-ghost:hover {
            border-color: rgba(255, 255, 255, 0.5);
            color: #fff;
        }

        /* ── STATS BAR ── */
        .stats-bar {
            background: var(--gold-pale);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 20px 2rem;
        }

        .stats-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
        }

        .stat-item {
            text-align: center;
            padding: 0 1rem;
            border-left: 1px solid var(--border);
        }

        .stat-item:last-child {
            border-left: none;
        }

        .stat-num {
            font-size: 26px;
            font-weight: 700;
            color: var(--rust);
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── CATEGORIES ── */
        .section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .section-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
        }

        .section-title::after {
            content: '';
            display: block;
            width: 40px;
            height: 3px;
            background: var(--gold);
            margin-top: 6px;
            border-radius: 2px;
        }

        .see-all {
            font-size: 13px;
            color: var(--gold);
            text-decoration: none;
            cursor: pointer;
            border-bottom: 1px solid transparent;
            transition: border-color 0.2s;
        }

        .see-all:hover {
            border-color: var(--gold);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }

        .cat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 16px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .cat-card:hover {
            border-color: var(--gold);
            box-shadow: 0 4px 20px rgba(184, 147, 106, 0.2);
            transform: translateY(-2px);
        }

        .cat-icon {
            font-size: 28px;
            margin-bottom: 10px;
            display: block;
        }

        .cat-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--ink-soft);
        }

        .cat-count {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        /* ── FILTER BAR ── */
        .filter-bar {
            background: #fff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 14px 2rem;
            position: sticky;
            top: 68px;
            z-index: 50;
        }

        .filter-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-label {
            font-size: 13px;
            color: var(--muted);
            flex-shrink: 0;
        }

        .filter-chip {
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 13px;
            color: var(--ink-soft);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            font-family: inherit;
        }

        .filter-chip:hover,
        .filter-chip.active {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .filter-chip.active {
            background: var(--ink);
            color: #fff;
        }

        .sort-select {
            margin-right: auto;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            color: var(--ink-soft);
            cursor: pointer;
            outline: none;
            font-family: inherit;
        }

        /* ── BOOKS GRID ── */
        .books-section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2.5rem 2rem 4rem;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 24px;
        }

        .book-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: box-shadow 0.25s, transform 0.25s;
            cursor: pointer;
            position: relative;
        }

        .book-card:hover {
            box-shadow: var(--shadow);
            transform: translateY(-4px);
        }

        .book-card:hover .book-actions {
            opacity: 1;
        }

        .book-cover-wrap {
            background: var(--cream-dark);
            height: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .book-cover-wrap img {
            height: 220px;
            max-width: 90%;
            object-fit: contain;
            filter: drop-shadow(4px 6px 16px rgba(26, 20, 16, 0.25));
            transition: transform 0.3s;
        }

        .book-card:hover .book-cover-wrap img {
            transform: scale(1.04) rotate(-1deg);
        }

        .book-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--rust);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 100px;
        }

        .book-badge.new {
            background: var(--sage);
        }

        .book-badge.sale {
            background: var(--rust);
        }

        .book-actions {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.25s;
        }

        .action-btn {
            background: var(--ink);
            color: #fff;
            border: none;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.2s;
        }

        .action-btn:hover {
            background: var(--gold);
            color: var(--ink);
        }

        .action-btn.primary {
            background: var(--gold);
            color: var(--ink);
            width: 46px;
            height: 46px;
            font-size: 18px;
        }

        .action-btn.primary:hover {
            background: var(--gold-light);
        }

        .book-info {
            padding: 16px;
        }

        .book-genre {
            font-size: 11px;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .book-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.35;
            margin-bottom: 4px;
        }

        .book-author {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .book-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .book-price {
            font-size: 17px;
            font-weight: 700;
            color: var(--rust);
        }

        .book-price-old {
            font-size: 13px;
            color: var(--muted);
            text-decoration: line-through;
            margin-right: 6px;
        }

        .book-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: var(--muted);
        }

        .stars {
            color: #E5A617;
            font-size: 13px;
            letter-spacing: 1px;
        }

        /* ── FEATURED BANNER ── */
        .featured-banner {
            background: var(--ink);
            margin: 0;
            padding: 4rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .featured-banner::before {
            content: '"';
            position: absolute;
            right: 5%;
            top: 50%;
            transform: translateY(-50%);
            font-family: 'Playfair Display', serif;
            font-size: 300px;
            color: rgba(184, 147, 106, 0.06);
            line-height: 1;
            pointer-events: none;
        }

        .featured-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .featured-text .tag {
            display: inline-block;
            background: rgba(184, 147, 106, 0.2);
            color: var(--gold);
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 100px;
            margin-bottom: 20px;
        }

        .featured-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .featured-text h2 em {
            font-style: italic;
            color: var(--gold);
        }

        .featured-text p {
            color: rgba(255, 255, 255, 0.55);
            font-size: 15px;
            line-height: 1.75;
            margin-bottom: 28px;
        }

        .featured-book {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .featured-book img {
            height: 180px;
            filter: drop-shadow(0 12px 32px rgba(0, 0, 0, 0.5));
        }

        .featured-book-info .title {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .featured-book-info .author {
            font-size: 14px;
            color: var(--gold);
            margin: 4px 0 16px;
        }

        .featured-book-info .price {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
        }

        /* ── NEWSLETTER ── */
        .newsletter {
            background: var(--gold-pale);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 3rem 2rem;
            text-align: center;
        }

        .newsletter h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .newsletter p {
            color: var(--muted);
            font-size: 15px;
            margin-bottom: 24px;
        }

        .newsletter-form {
            display: flex;
            gap: 10px;
            max-width: 440px;
            margin: 0 auto;
        }

        .newsletter-form input {
            flex: 1;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 8px;
            padding: 11px 16px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            color: var(--ink);
            transition: border-color 0.2s;
        }

        .newsletter-form input:focus {
            border-color: var(--gold);
        }

        .newsletter-form input::placeholder {
            color: var(--muted);
        }

        /* ── FOOTER ── */
        footer {
            background: var(--ink-soft);
            color: rgba(255, 255, 255, 0.6);
            padding: 3rem 2rem 2rem;
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 2.5rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand .logo-text {
            color: #fff;
            font-size: 22px;
        }

        .footer-brand p {
            font-size: 14px;
            line-height: 1.7;
            margin-top: 10px;
            color: rgba(255, 255, 255, 0.45);
        }

        .footer-col h4 {
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .footer-col a {
            display: block;
            color: rgba(255, 255, 255, 0.45);
            font-size: 14px;
            margin-bottom: 8px;
            text-decoration: none;
            transition: color 0.2s;
            cursor: pointer;
        }

        .footer-col a:hover {
            color: var(--gold);
        }

        .footer-bottom {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 768px) {
            .featured-inner {
                grid-template-columns: 1fr;
            }

            .stats-inner {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-inner {
                grid-template-columns: 1fr 1fr;
            }

            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }

            .hero h1 {
                font-size: 32px;
            }

            .header-inner {
                gap: 1rem;
            }

            .search-bar {
                max-width: 200px;
            }
        }
        /* ── FEATURED BANNER ── */
.featured-banner {
    background: var(--ink);
    margin: 0;
    padding: 4rem 2rem;
    position: relative;
    overflow: hidden;
}

.featured-banner::before {
    content: '"';
    position: absolute;
    right: 5%;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'Playfair Display', serif;
    font-size: 300px;
    color: rgba(184, 147, 106, 0.06);
    line-height: 1;
    pointer-events: none;
}

.featured-inner {
    max-width: 1280px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.featured-text .tag {
    display: inline-block;
    background: rgba(184, 147, 106, 0.2);
    color: var(--gold);
    font-size: 12px;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 5px 14px;
    border-radius: 100px;
    margin-bottom: 20px;
}

.featured-text h2 {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    color: #fff;
    line-height: 1.2;
    margin-bottom: 12px;
}

.featured-text h2 em {
    font-style: italic;
    color: var(--gold);
}

.featured-text p {
    color: rgba(255, 255, 255, 0.55);
    font-size: 15px;
    line-height: 1.75;
    margin-bottom: 28px;
}

/* ===== استایل جدید برای بخش کتاب ویژه ===== */
.featured-book {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(184, 147, 106, 0.2);
    border-radius: 20px;
    padding: 2rem 2.5rem;
    display: flex;
    align-items: center;
    gap: 2rem;
    backdrop-filter: blur(10px);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.featured-book::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 70% 30%, rgba(184, 147, 106, 0.05), transparent 70%);
    pointer-events: none;
}

.featured-book:hover {
    border-color: rgba(184, 147, 106, 0.5);
    transform: translateY(-4px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
}

/* آیکون کتاب */
.featured-book-icon {
    font-size: 100px;
    filter: drop-shadow(0 16px 40px rgba(0, 0, 0, 0.5));
    flex-shrink: 0;
    line-height: 1;
    animation: floatBook 3s ease-in-out infinite;
}

@keyframes floatBook {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

/* اطلاعات کتاب */
.featured-book-info {
    flex: 1;
    text-align: right;
}

.featured-book-info .book-badge-featured {
    display: inline-block;
    background: rgba(184, 147, 106, 0.2);
    color: var(--gold);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 4px 14px;
    border-radius: 100px;
    margin-bottom: 12px;
    border: 1px solid rgba(184, 147, 106, 0.3);
}

.featured-book-info .title {
    font-size: 32px;
    font-weight: 700;
    color: #fff;
    line-height: 1.3;
    margin-bottom: 6px;
    font-family: 'Playfair Display', serif;
}

.featured-book-info .author {
    font-size: 16px;
    color: var(--gold-light);
    margin-bottom: 16px;
    font-weight: 400;
}

.featured-book-info .price-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.featured-book-info .price {
    font-size: 28px;
    font-weight: 700;
    color: #fff;
    background: rgba(184, 147, 106, 0.15);
    padding: 4px 20px;
    border-radius: 8px;
    border: 1px solid rgba(184, 147, 106, 0.3);
}

.featured-book-info .price-old {
    font-size: 18px;
    color: rgba(255, 255, 255, 0.35);
    text-decoration: line-through;
}

.featured-book-info .discount {
    background: var(--rust);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 100px;
}

.featured-book-info .book-rating {
    margin-top: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.featured-book-info .stars {
    color: #E5A617;
    font-size: 16px;
    letter-spacing: 2px;
}

.featured-book-info .rating-text {
    color: rgba(255, 255, 255, 0.5);
    font-size: 13px;
}

.featured-book-info .btn-buy {
    margin-top: 18px;
    background: var(--gold);
    color: var(--ink);
    border: none;
    padding: 12px 32px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.featured-book-info .btn-buy:hover {
    background: var(--gold-light);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(184, 147, 106, 0.3);
}

/* ===== ریسپانسیو ===== */
@media (max-width: 992px) {
    .featured-book {
        padding: 1.5rem;
        gap: 1.5rem;
    }
    
    .featured-book-info .title {
        font-size: 26px;
    }
    
    .featured-book-info .price {
        font-size: 24px;
    }
    
    .featured-book-icon {
        font-size: 70px;
    }
}

@media (max-width: 768px) {
    .featured-inner {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .featured-book {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .featured-book-info {
        text-align: center;
    }
    
    .featured-book-info .price-wrapper {
        justify-content: center;
    }
    
    .featured-book-info .book-rating {
        justify-content: center;
    }
    
    .featured-book-icon {
        font-size: 60px;
    }
    
    .featured-book-info .title {
        font-size: 22px;
    }
    
    .featured-book-info .price {
        font-size: 20px;
    }
}
</style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="header-inner">
            <a class="logo" href="#">
                <div class="logo-mark">ک</div>
                <div>
                    <span class="logo-text">کتابسرا</span>
                    <span class="logo-sub">بهترین کتاب‌ها برای شما</span>
                </div>
            </a>

            <div class="search-bar">
                <input type="text" placeholder="جستجو در کتاب‌ها، نویسندگان..." />
                <span class="search-icon">🔍</span>
            </div>

            <nav>
                <a class="nav-item" href="#">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                    خانه
                </a>
                  <a class="nav-item" href="PHP/User/Login.php">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2" ry="2" />
                        <path d="M12 10l4 4-4 4" />
                        <line x1="8" y1="14" x2="16" y2="14" />
                    </svg>
                    ورود/ثبت نام
                </a>
                <?php if (isset($_SESSION['login'])) { ?>
                    <a class="nav-item" href="Cart.php" style="position:relative">
                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                        <span class="cart-badge"> <?php echo mysqli_num_rows($selectCart); ?> </span>
                        سبد خرید
                    </a>
                <?php } else { ?>
                    <a class="nav-item" href="#" onclick="panelerror()" style="position:relative">
                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                        سبد خرید
                    </a>
                <?php }
                if (isset($_SESSION['login'])) { ?>
                    <a class="nav-item" href="PHP/User/UserPanel.php">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                       <?php echo $resultUser['Username']; ?>
                    </a>
                <?php } else { ?>
                    <a class="nav-item" href="#" onclick="panelerror()">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        پروفایل
                    </a>

                <?php }
                if (isset($_SESSION['AdminLogin'])) { ?>
                    <a class="nav-item" href="PHP/Admin/AdminPanel.php">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                        </svg>
                        پنل مدیریت
                    </a>
                <?php } else { ?>
                    <a class="nav-item" href="PHP/Admin/Login.php">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                        </svg>
                        پنل مدیریت
                    </a>
                <?php } ?>
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-badge">✦ بیش از ۱۲,۰۰۰ عنوان کتاب</div>
        <h1>دنیای کتاب در<br><span>دستان شما</span></h1>
        <p>از کلاسیک‌های ادبی تا بهترین‌های روز؛ هر کتابی که بخواهید، اینجاست.</p>
        <div class="hero-actions">
            <button class="btn-primary">🔍 جستجوی پیشرفته</button>
            <button class="btn-ghost">مشاهده تازه‌ترین‌ها</button>
        </div>
    </section>

    <!-- STATS -->
    <div class="stats-bar">
        <div class="stats-inner">
            <div class="stat-item">
                <div class="stat-num">۱۲,۴۰۰+</div>
                <div class="stat-label">عنوان کتاب</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">۸۵۰+</div>
                <div class="stat-label">ناشر معتبر</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">۴۸ ساعته</div>
                <div class="stat-label">تحویل سریع</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">۲۴/۷</div>
                <div class="stat-label">پشتیبانی آنلاین</div>
            </div>
        </div>
    </div>

    <!-- CATEGORIES -->

    <div class="section">
        <div class="section-header">
            <h2 class="section-title">دسته‌بندی‌ها</h2>
            <a   class="see-all">مشاهده همه ←</a>
        </div>
        <div class="categories-grid">
            <a  href="category/Persian.php"  class="cat-card"><span class="cat-icon">📖</span>
                <div class="cat-name">   رمان ایرانی </div>
                <div class="cat-count"> 6 کتاب  </div>
            </a>
            <a  href="category/foreign.php"  class="cat-card"><span class="cat-icon">📖</span>
                <div class="cat-name">    رمان خارجی </div>
                <div class="cat-count">6 کتاب</div>
            </a>
            <a  href="category/Psychology.php"  class="cat-card"><span class="cat-icon">🌍</span>
                <div class="cat-name">    رمان روانشناسی  </div>
                <div class="cat-count">6 کتاب</div>
            </a>
            <a   href="category/Teenager.php"  class="cat-card"><span class="cat-icon">🧒</span>
                <div class="cat-name">  رمان نوجوان </div>
                <div class="cat-count">6 کتاب</div>
            </a>
            <a class="cat-card"><span class="cat-icon">🎭</span>
                <div class="cat-name">فلسفه</div>
                <div class="cat-count">۵۴۰ کتاب</div>
            </a>
            <a class="cat-card"><span class="cat-icon">🧒</span>
                <div class="cat-name">کودک</div>
                <div class="cat-count">۱,۱۲۰ کتاب</div>
            </a>
            <a class="cat-card"><span class="cat-icon">🎨</span>
                <div class="cat-name">هنر</div>
                <div class="cat-count">۴۳۰ کتاب</div>
            </a>
            <a class="cat-card"><span class="cat-icon">💻</span>
                <div class="cat-name">تکنولوژی</div>
                <div class="cat-count">۶۹۰ کتاب</div>
            </a>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="filter-bar">
        <div class="filter-inner">
            <span class="filter-label">فیلتر:</span>
            <button class="filter-chip active" onclick="setFilter(this)">همه</button>
            <button class="filter-chip" onclick="setFilter(this)">پرفروش‌ترین</button>
            <button class="filter-chip" onclick="setFilter(this)">تازه‌ترین</button>
            <button class="filter-chip" onclick="setFilter(this)">پیشنهاد ویژه</button>
            <button class="filter-chip" onclick="setFilter(this)">ادبیات کلاسیک</button>
            <button class="filter-chip" onclick="setFilter(this)">ترجمه</button>
            <select class="sort-select">
                <option>مرتب‌سازی: پیش‌فرض</option>
                <option>ارزان‌ترین</option>
                <option>گران‌ترین</option>
                <option>امتیاز بالاتر</option>
                <option>جدیدترین</option>
            </select>
        </div>
    </div>

    <!-- BOOKS GRID -->
    <div class="books-section">
        <div class="section-header">
            <h2 class="section-title">کتاب‌های محبوب</h2>
            <a href="Category/all.php" class="see-all">همه کتاب‌ها ←</a>
        </div>
        <div class="books-grid" id="booksGrid">
            <?php while ($result = mysqli_fetch_assoc($select)) { ?>
                <div class="book-card">
                    <div class="book-cover-wrap" style="background:#E8E0D0">
                        <span class="book-badge new">جدید</span>
                        <img src="Images/<?php echo $result['ProductImageName']; ?>" alt="بوف کور" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22180%22><rect fill=%22%23c4a882%22 width=%22120%22 height=%22180%22 rx=%228%22/><text fill=%22%23fff%22 font-size=%2214%22 text-anchor=%22middle%22 x=%2260%22 y=%2295%22>بوف کور</text></svg>'">
                        <div class="book-actions">
                            <button class="action-btn" title="علاقه‌مندی">♡</button>
                            <?php if(isset($_SESSION['login'])){ ?>
                            <a href="AddToCart.php?ProductID=<?php echo $result['ProductID'] ;?>"><button class="action-btn primary" title="افزودن به سبد">🛒</button></a>
                            <?php }else{ ?>
                              <a onclick="panelerror()"> <button class="action-btn primary" title="افزودن به سبد">🛒</button></a> 
                           <?php } ?>
                            <button class="action-btn" title="پیش‌نمایش">👁</button>
                        </div>
                    </div>
                    <div class="book-info">
                        <div class="book-genre"> <?php echo $resultCategory['Name']; ?> </div>
                        <div class="book-title"> <?php echo $result['ProductTitle']; ?> </div>

                        <div class="book-footer">
                            <div><span class="book-price"> <?php echo number_format($result['PriceProduct']); ?> </span></div>
                            <div class="book-rating"><span class="stars">★★★★</span> ۴.۲</div>
                        </div>
                    </div>
                </div>
            <?php } ?>


        </div>
    </div>

    <!-- FEATURED BANNER -->
     <?php $select = mysqli_query($connection, "SELECT  * FROM `tblProducts` ORDER BY RAND() LIMIT 5"); 
            $result=mysqli_fetch_assoc($select);?>
    <section class="featured-banner">
        <div class="featured-inner">
            <div class="featured-text">
                <div class="tag">✦ کتاب هفته</div>
                <h2>پیشنهاد ویژه<br>سردبیر <em>این هفته</em></h2>
                <p>هر هفته یک کتاب استثنایی انتخاب می‌کنیم که فکر و روحتان را متحول کند. این هفته کتابی است که نمی‌توانید زمینش بگذارید.</p>
                <button class="btn-primary">مشاهده کتاب →</button>
            </div>
            <div class="featured-book">
                <div style="font-size:120px;filter:drop-shadow(0 16px 40px rgba(0,0,0,0.5))">📚</div>
                <div class="featured-book-info">
                    <div class="title"><?php echo  $result['ProductTitle'] ; ?> </div>
                   
                    <div class="price"> <?php echo $result['PriceProduct']; ?>   </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter">
        <h3>📬 خبرنامه کتابسرا</h3>
        <p>اول از همه از تخفیف‌ها، کتاب‌های جدید و رویدادها باخبر شوید</p>
        <div class="newsletter-form">
            <input type="email" placeholder="ایمیل شما..." />
            <button class="btn-primary">عضویت</button>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="logo-text">کتابسرا</div>
                <p>بزرگ‌ترین فروشگاه آنلاین کتاب با بیش از ۱۲ هزار عنوان. ما باور داریم هر کتاب، دنیایی است منتظر کشف شدن.</p>
            </div>
            <div class="footer-col">
                <h4>دسترسی سریع</h4>
                <a href="#">صفحه اصلی</a>
                <a>جستجوی پیشرفته</a>
                <a>پرفروش‌ترین‌ها</a>
                <a>تازه‌ترین‌ها</a>
            </div>
            <div class="footer-col">
                <h4>خدمات مشتریان</h4>
                <a>پیگیری سفارش</a>
                <a>شرایط بازگشت</a>
                <a>تماس با ما</a>
                <a>سوالات متداول</a>
            </div>
            <div class="footer-col">
                <h4>درباره ما</h4>
                <a>داستان کتابسرا</a>
                <a>همکاری با ناشران</a>
                <a>فرصت‌های شغلی</a>
                <a>وبلاگ</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© ۱۴۰۳ کتابسرا — تمامی حقوق محفوظ است</span>
            <span>ساخته شده با ❤ برای کتاب‌دوستان ایران</span>
        </div>
    </footer>
    <script src="js/sweetalert2.all.min.js"></script>
    <script>
        function panelerror() {
            Swal.fire({
                title: 'Sorry, You Have To Login First!',
                icon: 'info',
                draggable: true
            });
        }
    </script>
    <script>
        function setFilter(el) {
            document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
            el.classList.add('active');
        }
    </script>
    <!-- ===== اسکریپت‌ها ===== -->
<script src="js/sweetalert2.all.min.js"></script>

<script>
    function panelerror() {
        Swal.fire({
            title: 'Sorry, You Have To Login First!',
            icon: 'info',
            draggable: true
        });
    }
</script>

<script>
    function setFilter(el) {
        document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
    }
</script>

<!-- ===== اسکریپت منوی همبرگری ===== -->
<script>
    function toggleMenu() {
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const overlay = document.getElementById('mobileOverlay');
        
        hamburger.classList.toggle('active');
        mobileMenu.classList.toggle('open');
        overlay.classList.toggle('active');
        
        // قفل کردن اسکرول
        document.body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : '';
    }
    
    function closeMenu() {
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const overlay = document.getElementById('mobileOverlay');
        
        hamburger.classList.remove('active');
        mobileMenu.classList.remove('open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    // بستن منو با دکمه ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMenu();
        }
    });
</script>

</body>
</html>
</body>

</html>