<?php
require_once 'server.php';
if (isset($_SESSION['login'])) {
  $UserID = $_SESSION['login'];
  $selectcart = mysqli_query($connection, "SELECT  `UserID`, `ProductID`, `PaymentStatus` FROM `tblcart`  WHERE `UserID`='$UserID' AND  `PaymentStatus`=0 ");
  $select = mysqli_query($connection, "SELECT  `ProductTitle`,`PriceProduct` FROM `tblproducts`");

?>
  <!doctype html>
  <html lang="en" data-bs-theme="auto">

  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors" />
    <meta name="generator" content="Astro v5.13.2" />
    <title style="text-align: center;"> سبد خرید </title>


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
              <li>
                <a href="PHP/Admin/Logout.php" class="nav-link text-white" style="color: #ff6b6b !important;">
                  <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z" />
                    <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z" />
                  </svg>
                  خروج
                </a>
              </li>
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
                <a href="Cart.php" class="nav-link text-white">
                  <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                  </svg>
                  سبد خرید
                </a>
              </li>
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
                <a href="index.php" class="nav-link text-white">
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
    <?php if (mysqli_num_rows($selectcart) > 0): ?>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h1 style="margin-top: 10px;text-align=right;direction:rtl;"> تعداد محصولات : <?php echo mysqli_num_rows($selectcart); ?> </h1>
        <hr>
        <table style="text-align: center;direction:rtl; " class="table table-hover">
          <tr class="table-info">
            <td>Product ID </td>
            <td>Product Name </td>
            <td>Product Price </td>
            <td> Delete </td>
          </tr>
          <?php
          $totalprice = 0;
          $counter = 1;
          while ($result = mysqli_fetch_assoc($selectcart)) {
            $ProductID = $result['ProductID'];
            $selectproduct = mysqli_query($connection, "SELECT  `ProductID`,`ProductTitle`,`PriceProduct` FROM `tblproducts`  WHERE `ProductID`=$ProductID");
            $resultselectproduct = mysqli_fetch_assoc($selectproduct);
            if ($resultselectproduct) {
              $totalprice += $resultselectproduct['PriceProduct'];
          ?>
              <tr class="table-secondary"  ">
                <td> <?php echo $counter++; ?> </td>
                <td> <?php echo $resultselectproduct['ProductTitle']; ?> </td>
                <td > <?php echo number_format($resultselectproduct['PriceProduct']); ?> </td>

                <td><a href="Delete.php?ProductID=<?php echo $result['ProductID']; ?>" onclick="return confirm('آیا از حذف این محصول اطمینان دارید؟')"> <svg style="color: red;" class="Delete" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                    </svg> </a></td>
              </tr>
          <?php } else {
              echo "<tr><td colspan='4'>محصول یافت نشد</td></tr>";
            }
          }
          ?>

        </table>


        <table style="text-align: center;" class="table table-hover">
          <tr class="table-info">
            <td>Price Total </td>
            <td>Payment </td>
          </tr>
          <tr>
            <td style="font-size: 30px;"><?php echo number_format($totalprice); ?> </td>
            <td>
                <a href="#" class="nav-link" style="color: #4caf50 !important;">
                  <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16" style="color: #4caf50 !important;">
                    <path d="M11 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5z" />
                    <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm13 2v5H1V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1m-1 9H2a1 1 0 0 1-1-1v-1h14v1a1 1 0 0 1-1 1" />
                  </svg>
                  پرداخت
                </a>
            </td>
          </tr>
        </table>
      <?php else: ?>
        <div class="alert  text-center" style="margin-top: 100px;">
          <h2>🛒 سبد خرید شما خالی است!</h2>
          <a href="index.php" class="btn btn-primary mt-3">مشاهده محصولات</a>
        </div>
      <?php endif; ?>

      </main>
      <script src="js/sweetalert2.all.min.js"></script>
      <script>
        function carterror() {
          Swal.fire({
            title: 'Sorry, You Have To Login First!',
            icon: 'info',
            draggable: true
          });
        }
      </script>
      <?php
      if (isset($_SESSION['AddToCart'])) {
        echo "<script>  Swal.fire({title: 'Product Added Successfuly!', icon: 'success', draggable: true})</script>";
        unset($_SESSION['AddToCart']);
      }
      if (isset($_SESSION['NotAddToCart'])) {
        echo "<script>  Swal.fire({title: 'Product has been in your cart already!', icon: 'info', draggable: true})</script>";
        unset($_SESSION['NotAddToCart']);
      }
      if (isset($_SESSION['DeleteCart'])) {
        echo "<script>  Swal.fire({title: 'Product Deleted Successfuly!', icon: 'info', draggable: true})</script>";
        unset($_SESSION['DeleteCart']);
      }
      ?>
      <script src="JS/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
      <script src="JS/color-modes.js"></script>
  </body>

  </html>


<?php } ?>