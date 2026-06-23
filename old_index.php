<?php
require_once 'server.php';
$select = mysqli_query($connection, "SELECT  * FROM `tblProducts` ORDER BY RAND() LIMIT 6");
?>
<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="" />
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors" />
  <meta name="generator" content="Astro v5.13.2" />
  <title style="text-align: center;"> کتابسرا </title>


  <link href="CSS/bootstrap.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="CSS/header.css" rel="stylesheet" />
  <link href="CSS/navbars.css" rel="stylesheet" />


  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      -webkit-user-select: none;
      -moz-user-select: none;
      user-select: none;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }

    .b-example-divider {
      width: 100%;
      height: 3rem;
      background-color: #0000001a;
      border: solid rgba(0, 0, 0, 0.15);
      border-width: 1px 0;
      box-shadow: inset 0 0.5em 1.5em #0000001a, inset 0 0.125em 0.5em #00000026;
    }

    .b-example-vr {
      flex-shrink: 0;
      width: 1.5rem;
      height: 100vh;
    }

    .bi {
      vertical-align: -0.125em;
      fill: currentColor;
    }

    .nav-scroller {
      position: relative;
      z-index: 2;
      height: 2.75rem;
      overflow-y: hidden;
    }

    .nav-scroller .nav {
      display: flex;
      flex-wrap: nowrap;
      padding-bottom: 1rem;
      margin-top: -1px;
      overflow-x: auto;
      text-align: center;
      white-space: nowrap;
      -webkit-overflow-scrolling: touch;
    }

    .btn-bd-primary {
      --bd-violet-bg: #712cf9;
      --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
      --bs-btn-font-weight: 600;
      --bs-btn-color: var(--bs-white);
      --bs-btn-bg: var(--bd-violet-bg);
      --bs-btn-border-color: var(--bd-violet-bg);
      --bs-btn-hover-color: var(--bs-white);
      --bs-btn-hover-bg: #6528e0;
      --bs-btn-hover-border-color: #6528e0;
      --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
      --bs-btn-active-color: var(--bs-btn-hover-color);
      --bs-btn-active-bg: #5a23c8;
      --bs-btn-active-border-color: #5a23c8;
    }

    .bd-mode-toggle {
      z-index: 1500;
    }

    .bd-mode-toggle .bi {
      width: 1em;
      height: 1em;
    }

    .bd-mode-toggle .dropdown-menu .active .bi {
      display: block !important;
    }

    /* ... استایل‌های قبلی باقی میمونه ... */

    /* ===== اضافه کن به آخر استایل ===== */
    body {
      background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%) !important;
    }

    .text-bg-dark {
      background: #0a1628 !important;
      border-bottom: 3px solid #26d0ce !important;
    }

    .nav-link {
      color: #e0f7fa !important;
    }

    .nav-link:hover {
      color: #26d0ce !important;
    }

    .dropdown-menu {
      background: #0a1628 !important;
      border: 1px solid #26d0ce !important;
    }

    .dropdown-item:hover {
      background: #26d0ce !important;
      color: #0a1628 !important;
    }

    .card {
      background: rgba(255, 255, 255, 0.95) !important;
      border-radius: 20px !important;
    }

    .form-control {
      border: 2px solid #26d0ce !important;
      border-radius: 50px !important;
    }

    .btn-outline-primary {
      border: 2px solid #1a2980 !important;
      color: #1a2980 !important;
    }

    .btn-outline-primary:hover {
      background: linear-gradient(45deg, #1a2980, #26d0ce) !important;
      color: white !important;
    }

    /* ... استایل‌های قبلی که داری ... */

    /* ===== استایل جدید برای نوار بالا (navbar) ===== */

    /* نوار اصلی بالایی */
    .text-bg-dark {
      background: #0a1628 !important;
      border-bottom: 3px solid #26d0ce !important;
      box-shadow: 0 4px 15px rgba(172, 87, 87, 0.3) !important;
    }

    /* همه دیوهای داخل هدر */
    header div[class*="text-bg-dark"],
    header div[class*="bg-dark"],
    .px-3.py-2.text-bg-dark,
    .px-3.py-2.border-bottom {
      background: #1a427fff !important;
    }

    /* رنگ لینک‌های داخل نوار */
    .nav-link {
      color: #e0f7fa !important;
      transition: all 0.3s ease !important;
    }

    .nav-link:hover {
      color: #26d0ce !important;
      transform: translateY(-2px) !important;
    }

    /* دکمه منوی همبرگری (اگه داری) */
    .navbar-toggler {
      background-color: #26d0ce !important;
    }

    /* استایل منوی کشویی */
    .dropdown-menu {
      background: #0a1628 !important;
      border: 1px solid #26d0ce !important;
      border-radius: 15px !important;
    }

    .dropdown-item {
      color: #e0f7fa !important;
    }

    .dropdown-item:hover {
      background: #26d0ce !important;
      color: #0a1628 !important;
    }

    /* ... استایل‌های قبلی ... */

    /* ===== استایل جدید برای کارت‌های آلبوم ===== */

    /* کارت‌ها با افکت شیشه‌ای (glassmorphism) */
    /* کارت‌های شفاف با افکت شیشه‌ای */
    .card {
      background: rgba(255, 255, 255, 0.85) !important;
      backdrop-filter: blur(8px) !important;
      border: 1px solid rgba(255, 255, 255, 0.3) !important;
    }

    .card:hover {
      transform: translateY(-10px) !important;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2) !important;
    }

    /* عکس داخل کارت */
    .card img {
      height: 280px !important;
      object-fit: cover !important;
      transition: transform 0.5s ease !important;
    }

    .card:hover img {
      transform: scale(1.05) !important;
    }

    /* متن توضیحات کارت */
    .card-text {
      color: #2c3e50 !important;
      line-height: 1.7 !important;
      font-size: 14px !important;
      display: -webkit-box !important;
      -webkit-line-clamp: 4 !important;
      -webkit-box-orient: vertical !important;
      overflow: hidden !important;
    }

    /* قیمت محصول */
    .text-body-secondary {
      color: #1a2980 !important;
      font-weight: 700 !important;
      font-size: 18px !important;
      background: linear-gradient(135deg, #1a2980, #26d0ce) !important;
      background-clip: text !important;
      -webkit-background-clip: text !important;
      -webkit-text-fill-color: transparent !important;
    }

    /* دکمه سبد خرید داخل کارت */
    .btn-group .btn {
      border-radius: 50px !important;
      padding: 8px 20px !important;
      font-weight: 600 !important;
      transition: all 0.3s ease !important;
    }

    .btn-outline-primary {
      border: 2px solid #1a2980 !important;
      color: #1a2980 !important;
      background: white !important;
    }

    .btn-outline-primary:hover {
      background: linear-gradient(45deg, #1a2980, #26d0ce) !important;
      border-color: transparent !important;
      color: white !important;
      transform: scale(1.05) !important;
    }

    .btn-outline-secondary {
      border: 2px solid #26d0ce !important;
      color: #1a2980 !important;
      background: white !important;
    }

    .btn-outline-secondary:hover {
      background: #26d0ce !important;
      border-color: transparent !important;
      color: #0a1628 !important;
      transform: scale(1.05) !important;
    }

    /* عنوان "پرفروش ترین ها" */
    .album h2,
    .container>h2,
    .container>div:first-child h2 {
      color: #0a1628 !important;
      font-size: 28px !important;
      font-weight: 700 !important;
      text-align: center !important;
      margin-bottom: 30px !important;
      position: relative !important;
      display: inline-block !important;
      width: auto !important;
    }

    .container>div:first-child {
      text-align: center !important;
    }

    /* خط تزیینی زیر عنوان */
    .container>div:first-child h2::after {
      content: '' !important;
      position: absolute !important;
      bottom: -10px !important;
      left: 50% !important;
      transform: translateX(-50%) !important;
      width: 60px !important;
      height: 3px !important;
      background: linear-gradient(90deg, #1a2980, #26d0ce) !important;
      border-radius: 3px !important;
    }

    /* ردیف کارت‌ها */
    .row {
      margin-top: 20px !important;
    }

    /* انیمیشن ورود کارت‌ها */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .col {
      animation: fadeInUp 0.5s ease forwards !important;
      opacity: 0;
    }

    .col:nth-child(1) {
      animation-delay: 0.1s;
    }

    .col:nth-child(2) {
      animation-delay: 0.2s;
    }

    .col:nth-child(3) {
      animation-delay: 0.3s;
    }

    .col:nth-child(4) {
      animation-delay: 0.4s;
    }

    .col:nth-child(5) {
      animation-delay: 0.5s;
    }

    .col:nth-child(6) {
      animation-delay: 0.6s;
    }

    /* ریسپانسیو برای موبایل */
    @media (max-width: 768px) {
      .card img {
        height: 200px !important;
      }

      .card-text {
        font-size: 12px !important;
        -webkit-line-clamp: 3 !important;
      }

      .btn-group .btn {
        padding: 5px 12px !important;
        font-size: 12px !important;
      }

      .text-body-secondary {
        font-size: 14px !important;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="px-3 py-2 text-bg-dark border-bottom">
      <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
          <a href="/" class="d-flex align-items-center my-2 my-lg-0 me-lg-auto text-white text-decoration-none"></a>
          <ul class="nav col-12 col-lg-auto my-2 justify-content-center my-md-0 text-small">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                </svg>
                دسته‌بندی
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="category/foreign.php">رمان خارجی</a></li>
                <li><a class="dropdown-item" href="category/Persian.php">رمان ایرانی</a></li>
                <li><a class="dropdown-item" href="category/Psychology.php">کتاب روانشناسی</a></li>
                <li><a class="dropdown-item" href="category/Teenager.php"> کتاب نوجوان</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="category/all.php">همه کتاب‌ها</a></li>
              </ul>
            </li>
            <li>
              <?php if (isset($_SESSION['Adminlogin'])) { ?>
                <a href="PHP/Admin/AdminPanel.php" class="nav-link text-secondary">
                <?php } else { ?>
                  <a href="PHP/Admin/Login.php" class="nav-link text-secondary">
                  <?php } ?>
                  <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 4a.5.5 0 0 1 .5.5V6a.5.5 0 0 1-1 0V4.5A.5.5 0 0 1 8 4M3.732 5.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707M2 10a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 10m9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5m.754-4.246a.39.39 0 0 0-.527-.02L7.547 9.31a.91.91 0 1 0 1.302 1.258l3.434-4.297a.39.39 0 0 0-.029-.518z" />
                    <path fill-rule="evenodd" d="M0 10a8 8 0 1 1 15.547 2.661c-.442 1.253-1.845 1.602-2.932 1.25C11.309 13.488 9.475 13 8 13c-1.474 0-3.31.488-4.615.911-1.087.352-2.49.003-2.932-1.25A8 8 0 0 1 0 10m8-7a7 7 0 0 0-6.603 9.329c.203.575.923.876 1.68.63C4.397 12.533 6.358 12 8 12s3.604.532 4.923.96c.757.245 1.477-.056 1.68-.631A7 7 0 0 0 8 3" />
                  </svg>
                  پنل مدیریت
                  </a>
            </li>
            <li>
              <?php if(isset($_SESSION['login'])){ ?>
              <a href="Cart.php" class="nav-link text-white">
                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                </svg>
                سبد خرید
              </a>
            </li>
            <?php } ?>
            <?php if (isset($_SESSION['login'])) { ?>
              <li>
                <a href="PHP/User/UserPanel.php" class="nav-link text-white">
                  <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 2a.5.5 0 0 1 .5.5V4a.5.5 0 0 1-1 0V2.5A.5.5 0 0 1 8 2M3.732 3.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707M2 8a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 8m9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5m.754-4.246a.39.39 0 0 0-.527-.02L7.547 7.31A.91.91 0 1 0 8.85 8.569l3.434-4.297a.39.39 0 0 0-.029-.518z" />
                    <path fill-rule="evenodd" d="M6.664 15.889A8 8 0 1 1 9.336.11a8 8 0 0 1-2.672 15.78zm-4.665-4.283A11.95 11.95 0 0 1 8 10c2.186 0 4.236.585 6.001 1.606a7 7 0 1 0-12.002 0" />
                  </svg>
                  پنل کاربری
                </a>
              </li>
            <?php } ?>
            <li>
              <a href="PHP/User/Login.php" class="nav-link text-white">
                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                  <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                </svg>
                ورود/ثبت نام
              </a>
            </li>
            <li>
              <a href="" class="nav-link text-white">
                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z" />
                  <path d="m8 3.293 4.712 4.712A4.5 4.5 0 0 0 8.758 15H3.5A1.5 1.5 0 0 1 2 13.5V9.293z" />
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514" />
                </svg>
                خانه
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="px-3 py-2 border-bottom mb-3">
      <div class="container d-flex flex-wrap justify-content-center">
        <form
          class="col-12 col-lg-auto mb-2 mb-lg-0 me-lg-auto"
          role="search">
          <input type="search" class="form-control" placeholder="Search..." aria-label="Search" />
        </form>
      </div>
    </div>
  </header>
  
  <div class="album py-5 bg-body-tertiary">
    <p style="font-size: 50px; text-align:center;"> :پرفروش ترین ها در کتابسرا </p>
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
        <?php while ($result = mysqli_fetch_assoc($select)) { ?>
          <div class="col">
            <div class="card shadow-sm">
              <img src="Images/<?php echo $result['ProductImageName']; ?>" alt="بوف کور">
              <div class="card-body">
                <p class="card-text" style="direction: rtl;"> <?php echo $result['ProductInfo'];  ?> </p>
              <?php if(isset($_SESSION['login'])){ ?>
                <div class="d-flex justify-content-between align-items-center">
                  <a href="AddToCart.php?ProductID=<?php echo $result['ProductID'] ; ?>">
                    <div class="btn-group">
                      <button type="button" class="btn btn-outline-primary">
                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                          <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                        </svg>
                      </button>
                    </div>
                  </a>
              <?php }else{ ?>
                <div class="d-flex justify-content-between align-items-center">
                  <a href="#" onclick="carterror();">
                    <div class="btn-group">
                      <button type="button" class="btn btn-outline-primary">
                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                          <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                        </svg>
                      </button>
                    </div>
                  </a>

            <?php  } ?>
                  <small class="text-body-secondary"> <?php echo number_format($result['PriceProduct']); ?> </small>
                </div>
              </div>
            </div>
          </div>
        <?php    } ?>
        </main>
         <script src="js/sweetalert2.all.min.js"></script>
        <script>
          function carterror(){
           Swal.fire({title: 'Sorry, You Have To Login First!', icon: 'info', draggable: true});
          }
        </script>
        <?php 
        if(isset($_SESSION['AddToCart'])){
          echo "<script>  Swal.fire({title: 'Product Added Successfuly!', icon: 'success', draggable: true})</script>";
          unset($_SESSION['AddToCart']);
        }
        if(isset($_SESSION['NotAddToCart'])){
           echo "<script>  Swal.fire({title: 'Product has been in your cart already!', icon: 'info', draggable: true})</script>";
           unset($_SESSION['NotAddToCart']);
        }
        ?>
        <script src="JS/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
        <script src="JS/color-modes.js"></script>
</body>

</html>