<?php session_start();
if (isset($_SESSION['login'])) {
  $UserID=$_SESSION['login'];
  $connection=mysqli_connect("localhost","root","","db_shop");
  $SELECT=mysqli_query($connection,"SELECT c.* , p.* FROM tblCart c INNER JOIN tblproducts p ON c.ProductID=p.ProductID AND `UserID`='$UserID' ");
  $selectt=mysqli_query($connection,"SELECT * FROM `tblproducts`");
  $selectUser=mysqli_query($connection,"SELECT * FROM `tblusers` WHERE `UserID`='$UserID'");
  $selectCart=mysqli_query($connection,"SELECT * FROM `tblCart` WHERE `UserID`='$UserID'");
  $resultUser=mysqli_fetch_assoc($selectUser);

  ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../../CSS/style.css" rel="stylesheet">
    <link href="../../CSS/bootstrap.min.css" rel="stylesheet">
    <link href="../../CSS/navbars.css" rel="stylesheet">
    <link href="../../CSS/header.css" rel="stylesheet">
    <title> پنل کاربری </title>
  </head>
  <style>
    /* ===== حذف کامل هدر قدیمی ===== */
    header .px-3,
    header .py-2,
    header .text-bg-dark,
    header .border-bottom,
    header .container,
    header .d-flex,
    header .flex-wrap,
    header .align-items-center,
    header .justify-content-center,
    header .justify-content-lg-start,
    header .my-2,
    header .my-lg-0,
    header .me-lg-auto,
    header .text-white,
    header .text-decoration-none,
    header .nav,
    header .col-12,
    header .col-lg-auto,
    header .my-justify-content-center,
    header .my-md-0,
    header .text-small,
    header .nav-link,
    header .dropdown,
    header .dropdown-toggle,
    header .dropdown-menu,
    header .dropdown-item,
    header .bi,
    header .d-block,
    header .mx-auto,
    header .mb-1,
    header .form-control,
    header .btn,
    header .btn-outline-primary,
    header .btn-outline-secondary,
    header .btn-group {
      display: none !important;
    }

    /* ===== هدر جدید - هم اندازه هدر اصلی ===== */
    header {
      background: #1A1410 !important;
      position: sticky !important;
      top: 0 !important;
      z-index: 100 !important;
      border-bottom: 1px solid rgba(184, 147, 106, 0.3) !important;
      padding: 0 !important;
      margin: 0 !important;
      width: 100% !important;
      height: 75px !important;
      /* افزایش ارتفاع */
      display: block !important;
    }

    .header-inner {
      max-width: 1280px !important;
      margin: 0 auto !important;
      padding: 0 2rem !important;
      height: 75px !important;
      /* همون ارتفاع */
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 2rem !important;
      background: #1A1410 !important;
      direction: rtl !important;
    }

    .logo {
      display: flex !important;
      align-items: center !important;
      gap: 10px !important;
      text-decoration: none !important;
      flex-shrink: 0 !important;
    }

    .logo-mark {
      width: 36px !important;
      height: 36px !important;
      background: #B8936A !important;
      border-radius: 4px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-family: "Playfair Display", serif !important;
      font-size: 18px !important;
      color: #1A1410 !important;
      font-weight: 700 !important;
    }

    .logo-text {
      font-size: 20px !important;
      font-weight: 700 !important;
      color: #fff !important;
      letter-spacing: 0.5px !important;
    }

    .logo-sub {
      font-size: 11px !important;
      color: #B8936A !important;
      letter-spacing: 2px !important;
      text-transform: uppercase !important;
      display: block !important;
      line-height: 1 !important;
    }

    .search-bar {
      flex: 1 !important;
      max-width: 480px !important;
      position: relative !important;
    }

    .search-bar form {
      width: 100% !important;
      margin: 0 !important;
    }

    .search-bar input {
      width: 100% !important;
      background: rgba(255, 255, 255, 0.07) !important;
      border: 1px solid rgba(184, 147, 106, 0.3) !important;
      border-radius: 8px !important;
      padding: 9px 44px 9px 16px !important;
      /* افزایش padding */
      color: #fff !important;
      font-size: 14px !important;
      outline: none !important;
    }

    .search-bar input::placeholder {
      color: rgba(255, 255, 255, 0.35) !important;
    }

    .search-bar input:focus {
      border-color: #B8936A !important;
      background: rgba(255, 255, 255, 0.1) !important;
    }

    .search-icon {
      position: absolute !important;
      left: 14px !important;
      top: 50% !important;
      transform: translateY(-50%) !important;
      color: #B8936A !important;
      font-size: 16px !important;
      pointer-events: none !important;
    }

    nav {
      display: flex !important;
      align-items: center !important;
      gap: 4px !important;
    }

    .nav-item {
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      gap: 3px !important;
      padding: 8px 12px !important;
      /* افزایش padding */
      color: rgba(255, 255, 255, 0.65) !important;
      text-decoration: none !important;
      border-radius: 8px !important;
      font-size: 11px !important;
      /* افزایش فونت */
      transition: background 0.2s, color 0.2s !important;
      cursor: pointer !important;
      border: none !important;
      background: none !important;
      position: relative !important;
    }

    .nav-item:hover {
      background: rgba(255, 255, 255, 0.07) !important;
      color: #fff !important;
    }

    .nav-item svg {
      width: 30px !important;
      /* افزایش سایز آیکون */
      height: 30px !important;
      stroke: currentColor !important;
      fill: none !important;
      stroke-width: 1.7 !important;
    }

    .cart-badge {
      position: absolute !important;
      top: 6px !important;
      left: 10px !important;
      background: #B8936A !important;
      color: #1A1410 !important;
      font-size: 10px !important;
      font-weight: 700 !important;
      width: 16px !important;
      height: 16px !important;
      border-radius: 50% !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    /* ===== استایل صفحات جانبی ===== */
    .page-wrap {
      max-width: 1280px !important;
      margin: 0 auto !important;
      padding: 2rem 2rem 4rem !important;
      background: #F5F0E8 !important;
      min-height: 70vh !important;
    }

    .page-content {
      background: #fff !important;
      border-radius: 16px !important;
      border: 1px solid rgba(184, 147, 106, 0.25) !important;
      padding: 2.5rem !important;
      box-shadow: 0 8px 40px rgba(26, 20, 16, 0.12) !important;
    }

    .page-content h2 {
      font-size: 22px !important;
      color: #1A1410 !important;
      margin-bottom: 1.5rem !important;
      border-bottom: 2px solid #F0E4D0 !important;
      padding-bottom: 0.75rem !important;
    }

    .page-content p {
      line-height: 1.8 !important;
      color: #3D3530 !important;
      margin-bottom: 1rem !important;
      font-size: 15px !important;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
      .header-inner {
        gap: 1rem !important;
        padding: 0 1rem !important;
      }

      .search-bar {
        max-width: 200px !important;
      }

      .nav-item {
        padding: 6px 8px !important;
        font-size: 10px !important;
      }

      .nav-item svg {
        width: 18px !important;
        height: 18px !important;
      }

      .page-wrap {
        padding: 1rem 1rem 3rem !important;
      }

      .page-content {
        padding: 1.5rem !important;
      }
    }

    @media (max-width: 480px) {
      .header-inner {
        flex-wrap: wrap !important;
        height: auto !important;
        padding: 12px 1rem !important;
      }

      .search-bar {
        max-width: 100% !important;
        order: 3 !important;
        flex-basis: 100% !important;
      }

      .logo-text {
        font-size: 16px !important;
      }

      .logo-sub {
        font-size: 9px !important;
      }
    }
    /* ===== استایل‌های تب‌ها ===== */

/* کانتینر تب‌ها */
.nav-tabs {
    border-bottom: 2px solid rgba(184, 147, 106, 0.2) !important;
    padding-bottom: 0 !important;
    gap: 8px !important;
    flex-wrap: wrap !important;
}

/* دکمه‌های تب */
.nav-tabs .nav-link {
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #6c757d !important;
    background: transparent !important;
    transition: all 0.3s ease !important;
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

/* آیکون‌های تب */
.nav-tabs .nav-link i {
    font-size: 18px !important;
}

/* بدج داخل تب */
.nav-tabs .nav-link .badge {
    font-size: 12px !important;
    padding: 4px 10px !important;
    border-radius: 50px !important;
    margin-right: 4px !important;
}

/* حالت hover */
.nav-tabs .nav-link:hover {
    background: rgba(184, 147, 106, 0.08) !important;
    color: #1A1410 !important;
    transform: translateY(-2px) !important;
}

/* حالت active */
.nav-tabs .nav-link.active {
    background: var(--gold) !important;
    color: #1A1410 !important;
    box-shadow: 0 4px 15px rgba(184, 147, 106, 0.3) !important;
    transform: translateY(-2px) !important;
}

/* خط زیر تب فعال */
.nav-tabs .nav-link.active::after {
    content: '' !important;
    position: absolute !important;
    bottom: -2px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    width: 60% !important;
    height: 3px !important;
    background: var(--gold) !important;
    border-radius: 2px !important;
}

/* ===== استایل تب‌های موبایل ===== */
@media (max-width: 768px) {
    .nav-tabs {
        gap: 4px !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        padding-bottom: 8px !important;
        -webkit-overflow-scrolling: touch !important;
    }
    
    .nav-tabs .nav-link {
        padding: 10px 16px !important;
        font-size: 13px !important;
        white-space: nowrap !important;
    }
    
    .nav-tabs .nav-link i {
        font-size: 16px !important;
    }
    
    .nav-tabs .nav-link .badge {
        font-size: 10px !important;
        padding: 2px 8px !important;
    }
}

@media (max-width: 480px) {
    .nav-tabs .nav-link {
        padding: 8px 12px !important;
        font-size: 12px !important;
    }
    
    .nav-tabs .nav-link i {
        font-size: 14px !important;
    }
    
    .nav-tabs .nav-link .badge {
        font-size: 9px !important;
        padding: 1px 6px !important;
    }
}

/* ===== استایل محتوای تب‌ها ===== */
.tab-content {
    padding-top: 24px !important;
}

.tab-pane {
    animation: fadeIn 0.3s ease !important;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== استایل کارت‌های داخل تب ===== */
.tab-pane .card {
    border-radius: 16px !important;
    border: 1px solid rgba(184, 147, 106, 0.2) !important;
    transition: all 0.3s ease !important;
}

.tab-pane .card:hover {
    box-shadow: 0 8px 40px rgba(26, 20, 16, 0.08) !important;
}

.tab-pane .card .card-body {
    padding: 24px !important;
}

/* ===== استایل دکمه‌های تب جایگزین (اگه از روش دکمه استفاده کنید) ===== */
.tab-btn-group {
    display: flex !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
    margin-bottom: 24px !important;
}

.tab-btn {
    padding: 12px 28px !important;
    border-radius: 12px !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    border: 2px solid rgba(184, 147, 106, 0.2) !important;
    background: transparent !important;
    color: #6c757d !important;
    transition: all 0.3s ease !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    cursor: pointer !important;
}

.tab-btn i {
    font-size: 18px !important;
}

.tab-btn:hover {
    border-color: var(--gold) !important;
    color: #1A1410 !important;
    transform: translateY(-2px) !important;
}

.tab-btn.active {
    background: var(--gold) !important;
    border-color: var(--gold) !important;
    color: #1A1410 !important;
    box-shadow: 0 4px 20px rgba(184, 147, 106, 0.3) !important;
}

.tab-btn .badge {
    font-size: 12px !important;
    padding: 4px 10px !important;
    border-radius: 50px !important;
    background: rgba(255, 255, 255, 0.3) !important;
}

.tab-btn.active .badge {
    background: rgba(26, 20, 16, 0.15) !important;
}

/* ===== ریسپانسیو دکمه‌ها ===== */
@media (max-width: 768px) {
    .tab-btn {
        padding: 10px 18px !important;
        font-size: 13px !important;
        flex: 1 1 auto !important;
        justify-content: center !important;
    }
    
    .tab-btn i {
        font-size: 16px !important;
    }
}

@media (max-width: 480px) {
    .tab-btn-group {
        gap: 6px !important;
    }
    
    .tab-btn {
        padding: 8px 14px !important;
        font-size: 12px !important;
    }
    
    .tab-btn i {
        font-size: 14px !important;
    }
}
  </style>

  <body>
    <script src="../../JS/sweetalert2.all.min.js"> </script>
    <?php
    if (isset($_SESSION['alert_shown'])) {
      echo  "<script> Swal.fire({title: 'Log IN Successful!', icon: 'success', draggable: true}) </script>";
      $_SESSION['alert_shown'] = true;
    }

    ?>
    <header>
      <div class="header-inner">
        <a class="logo" href="../index.php">
          <div class="logo-mark">ک</div>
          <div>
            <span class="logo-text">کتابسرا</span>
            <span class="logo-sub">بهترین کتاب‌ها برای شما</span>
          </div>
        </a>
        <div class="search-bar">
          <form action="../search.php" method="GET">
            <input type="text" name="q" placeholder="جستجو در کتاب‌ها، نویسندگان..." />
            <span class="search-icon">&#128269;</span>
          </form>
        </div>
        <nav>
          <a class="nav-item" href="../../index.php">
            <svg viewBox="0 0 24 24">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
              <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            خانه
          </a>
          <a class="nav-item" href="#" onclick="panelerror()">
            <svg viewBox="0 0 24 24">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
              <circle cx="12" cy="7" r="4" />
            </svg>
            پروفایل
          </a>
          <a class="nav-item" href="../../Cart.php" style="position:relative">
            <svg viewBox="0 0 24 24">
              <circle cx="9" cy="21" r="1" />
              <circle cx="20" cy="21" r="1" />
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
            </svg>
            <span class="cart-badge"> <?php echo mysqli_num_rows($selectCart); ?> </span>
            سبد خرید
          </a>
          <a class="nav-item" href="../Admin/Logout.php">
            <svg viewBox="0 0 24 24">
              <rect x="3" y="5" width="18" height="14" rx="2" ry="2" />
              <path d="M12 10l4 4-4 4" />
              <line x1="8" y1="14" x2="16" y2="14" />
            </svg>
            خروج
          </a>
        </nav>
      </div>
    </header>
    <!-- ===== محتوای پروفایل ===== -->
<!-- ===== محتوای اصلی ===== -->
<div class="col-lg-9 col-md-8">
    
    <!-- تب‌ها (سربرگ‌ها) -->
    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" 
                    data-bs-target="#profile" type="button" role="tab">
                <i class="bi bi-person"></i> اطلاعات شخصی
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" 
                    data-bs-target="#orders" type="button" role="tab">
                <i class="bi bi-box-seam"></i> سفارشات
                
                <span class="badge bg-gold ms-1"> </span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="wishlist-tab" data-bs-toggle="tab" 
                    data-bs-target="#wishlist" type="button" role="tab">
                <i class="bi bi-heart"></i> علاقه‌مندی‌ها
                <span class="badge bg-gold ms-1">۸</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                    data-bs-target="#reviews" type="button" role="tab">
                <i class="bi bi-star"></i> نظرات
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="support-tab" data-bs-toggle="tab" 
                    data-bs-target="#support" type="button" role="tab">
                <i class="bi bi-headset"></i> پشتیبانی
            </button>
        </li>
    </ul>

    <!-- محتوای تب‌ها -->
    <div class="tab-content" id="myTabContent">
        
        <!-- ===== تب اطلاعات شخصی ===== -->
        <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="card border-gold shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-person text-gold"></i> اطلاعات شخصی</h5>
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">نام</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo $resultUser['Username']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">نام خانوادگی</label>
                                <input type="text" class="form-control" placeholder="نام خانوادگی">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ایمیل</label>
                                <input type="email" class="form-control" value="user@example.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">شماره تماس</label>
                                <input type="tel" class="form-control" value="۰۹۱۲۳۴۵۶۷۸۹">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">آدرس</label>
                                <textarea class="form-control" rows="3" placeholder="آدرس خود را وارد کنید"></textarea>
                            </div>
                        </div>
                        <button class="btn btn-gold">
                            <i class="bi bi-check-circle"></i> ذخیره تغییرات
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ===== تب سفارشات ===== -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
            <div class="card border-gold shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="bi bi-box-seam text-gold"></i> لیست سفارشات</h5>
                        <button class="btn btn-sm btn-outline-gold">
                            <i class="bi bi-filter"></i> فیلتر
                        </button>
                    </div>
                    
                    <!-- جدول سفارشات -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                          <?php 
                          $count=1;
                          while($result=mysqli_fetch_assoc($SELECT)){;
                          ?>
                            <thead>
                                <tr>
                                    <th>ردیف</th>
                                    <th>نام کتاب</th>
                                    <th>   </th>
                                    <th>مبلغ</th>
                                    <th>وضعیت</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $count++;?> </td>
                                    <td><?php echo $result['ProductTitle']; ?> </td>
                                    <td>   </td>
                                    <td> <?php  echo number_format($result['PriceProduct']) ; ?> </td>
                                    <td> <?php if($result['PaymentStatus']=='1'){ ?> <span class="badge bg-success">تحویل شده</span> <?php }else{ ?>
                                      <span class="badge bg-danger">تحویل داده نشده</span>
                                  <?php  } ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-gold">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                              
                             <?php } ?>  
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== تب علاقه‌مندی‌ها ===== -->
        <div class="tab-pane fade" id="wishlist" role="tabpanel">
            <div class="card border-gold shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-heart text-gold"></i> کتاب‌های مورد علاقه</h5>
                    
                    <div class="row">
                        <?php 
                        // فرض کنید لیست علاقه‌مندی‌ها از دیتابیس میاد
                        $wishlist = [
                            ['title' => 'بوف کور', 'author' => 'صادق هدایت', 'price' => '۱۸۰,۰۰۰'],
                            ['title' => 'صد سال تنهایی', 'author' => 'گابریل گارسیا مارکز', 'price' => '۲۲۰,۰۰۰'],
                            ['title' => 'شازده کوچولو', 'author' => 'آنتوان دو سنت اگزوپری', 'price' => '۱۲۰,۰۰۰'],
                        ];
                        foreach ($wishlist as $book): 
                        ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <div style="font-size: 48px;">📚</div>
                                    <h6 class="mt-2"><?php echo $book['title']; ?></h6>
                                    <p class="text-muted small"><?php echo $book['author']; ?></p>
                                    <p class="fw-bold text-gold"><?php echo $book['price']; ?> تومان</p>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-sm btn-gold">
                                            <i class="bi bi-cart-plus"></i> خرید
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-heart-fill"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== تب نظرات ===== -->
        <div class="tab-pane fade" id="reviews" role="tabpanel">
            <div class="card border-gold shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-star text-gold"></i> نظرات من</h5>
                    
                    <?php 
                    $reviews = [
                        ['book' => 'بوف کور', 'rating' => 5, 'comment' => 'کتاب فوق‌العاده‌ای بود!', 'date' => '۱۴۰۳/۰۱/۱۰'],
                        ['book' => 'صد سال تنهایی', 'rating' => 4, 'comment' => 'عالی ولی کمی طولانی', 'date' => '۱۴۰۳/۰۱/۰۵'],
                    ];
                    foreach ($reviews as $review): 
                    ?>
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6><?php echo $review['book']; ?></h6>
                                <div class="text-warning">
                                    <?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?>
                                </div>
                                <p class="mb-0"><?php echo $review['comment']; ?></p>
                            </div>
                            <div class="text-end">
                                <span class="text-muted small"><?php echo $review['date']; ?></span>
                                <br>
                                <button class="btn btn-sm btn-outline-danger mt-1">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ===== تب پشتیبانی ===== -->
        <div class="tab-pane fade" id="support" role="tabpanel">
            <div class="card border-gold shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-headset text-gold"></i> پشتیبانی</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="p-3 border rounded mb-3">
                                <h6><i class="bi bi-chat-dots text-gold"></i> چت آنلاین</h6>
                                <p class="text-muted small">پاسخگویی ۲۴ ساعته</p>
                                <button class="btn btn-gold btn-sm">شروع چت</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded mb-3">
                                <h6><i class="bi bi-envelope text-gold"></i> تیکت پشتیبانی</h6>
                                <p class="text-muted small">پاسخگویی در کمتر از ۲۴ ساعت</p>
                                <button class="btn btn-outline-gold btn-sm">ثبت تیکت</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- تیکت‌های قبلی -->
                    <h6 class="mt-3">تیکت‌های قبلی</h6>
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between">
                                <span>مشکل در پرداخت</span>
                                <span class="badge bg-success">پاسخ داده شد</span>
                            </div>
                            <small class="text-muted">۱۴۰۳/۰۱/۱۲</small>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between">
                                <span>پیگیری سفارش</span>
                                <span class="badge bg-warning">در انتظار پاسخ</span>
                            </div>
                            <small class="text-muted">۱۴۰۳/۰۱/۱۸</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  
  <script>
    function OrderIsNotAvailable(){
      swal("There Is No Order In Your List","","info");
    }
  </script>
  <script src="../../JS/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
  <script src="js/dashboard.js" class="astro-vvvwv3sm"></script>
  <script src="../../JS/color-modes.js"></script>




    <script src="../../JS/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
    <script src="../../JS/color-modes.js"></script>
  </body>

  </html>
<?php } ?>