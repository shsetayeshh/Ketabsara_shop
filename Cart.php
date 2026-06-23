<?php
require_once 'server.php';
if (isset($_SESSION['login'])) {
  $UserID = $_SESSION['login'];
  $selectcart = mysqli_query($connection, "SELECT `UserID`, `ProductID`, `PaymentStatus` FROM `tblcart` WHERE `UserID`='$UserID' AND `PaymentStatus`=0");
  $select = mysqli_query($connection, "SELECT `ProductTitle`, `PriceProduct` FROM `tblproducts`");
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>سبد خرید | کتابسرا</title>

  <!-- فونت‌ها -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

  <style>
    @font-face {
      font-family: "yaghoot";
      src: url(../Font/B\ Yagut_0.ttf);
    }
    * {
      font-family: "yaghoot", "Segoe UI", Tahoma, "Vazirmatn", sans-serif;
    }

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

    /* ===== هدر جدید ===== */
    header {
      background: #1A1410 !important;
      position: sticky !important;
      top: 0 !important;
      z-index: 100 !important;
      border-bottom: 1px solid rgba(184, 147, 106, 0.3) !important;
      padding: 0 !important;
      margin: 0 !important;
      width: 100% !important;
      height: 68px !important;
      display: block !important;
    }

    .header-inner {
      max-width: 1280px !important;
      margin: 0 auto !important;
      padding: 0 2rem !important;
      height: 68px !important;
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

    .search-bar input {
      width: 100% !important;
      background: rgba(255, 255, 255, 0.07) !important;
      border: 1px solid rgba(184, 147, 106, 0.3) !important;
      border-radius: 8px !important;
      padding: 9px 44px 9px 16px !important;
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
      color: rgba(255, 255, 255, 0.65) !important;
      text-decoration: none !important;
      border-radius: 8px !important;
      font-size: 11px !important;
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
      width: 22px !important;
      height: 22px !important;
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

    /* ============================================================
       استایل جدول سبد خرید - تم کتابسرا
       ============================================================ */

    /* ── صفحه سبد خرید ── */
    .cart-page {
      max-width: 1280px;
      margin: 0 auto;
      padding: 2rem 2rem 4rem;
      min-height: 70vh;
      background: #F5F0E8;
    }

    .cart-header-box {
      background: #1A1410;
      padding: 2rem 2rem;
      border-radius: 16px 16px 0 0;
      position: relative;
      overflow: hidden;
    }

    .cart-header-box::before {
      content: '';
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(
        -45deg,
        transparent,
        transparent 60px,
        rgba(184, 147, 106, 0.03) 60px,
        rgba(184, 147, 106, 0.03) 61px
      );
    }

    .cart-header-box h1 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: #fff;
      margin: 0;
      position: relative;
      z-index: 1;
    }

    .cart-header-box h1 span {
      color: #B8936A;
    }

    .cart-header-box p {
      color: rgba(255, 255, 255, 0.5);
      font-size: 15px;
      margin: 6px 0 0;
      position: relative;
      z-index: 1;
    }

    .cart-content-box {
      background: #fff;
      border: 1px solid rgba(184, 147, 106, 0.25);
      border-top: none;
      border-radius: 0 0 16px 16px;
      padding: 2rem;
      box-shadow: 0 8px 40px rgba(26, 20, 16, 0.12);
    }

    /* ── جدول ── */
    .cart-table-wrap {
      overflow-x: auto;
      border-radius: 12px;
      border: 1px solid rgba(184, 147, 106, 0.25);
      margin-bottom: 1.5rem;
      background: #fff;
    }

    .cart-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
      min-width: 600px;
    }

    .cart-table thead {
      background: #F0E4D0;
    }

    .cart-table thead th {
      padding: 14px 18px;
      text-align: right;
      font-weight: 700;
      font-size: 13px;
      color: #1A1410;
      white-space: nowrap;
      border-bottom: 2px solid rgba(184, 147, 106, 0.25);
    }

    .cart-table tbody tr {
      border-bottom: 1px solid rgba(184, 147, 106, 0.12);
      transition: background 0.2s;
    }

    .cart-table tbody tr:last-child {
      border-bottom: none;
    }

    .cart-table tbody tr:hover {
      background: #F5F0E8;
    }

    .cart-table td {
      padding: 14px 18px;
      color: #3D3530;
      vertical-align: middle;
    }

    .cart-product {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .cart-product .title {
      font-size: 15px;
      font-weight: 700;
      color: #1A1410;
    }

    .cart-price {
      font-weight: 700;
      color: #8B4A2F;
      font-size: 16px;
    }

    .cart-remove-btn {
      background: none;
      border: none;
      color: #A89E96;
      font-size: 18px;
      cursor: pointer;
      padding: 4px 8px;
      transition: color 0.2s;
    }

    .cart-remove-btn:hover {
      color: #8B4A2F;
    }

    /* ── خلاصه سفارش ── */
    .cart-summary {
      background: #F5F0E8;
      border: 1px solid rgba(184, 147, 106, 0.25);
      border-radius: 12px;
      padding: 1.5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .cart-summary .total-label {
      font-size: 15px;
      color: #3D3530;
    }

    .cart-summary .total-price {
      font-size: 24px;
      font-weight: 700;
      color: #8B4A2F;
    }

    .cart-summary .total-price small {
      font-size: 14px;
      color: #7A6E65;
    }

    .cart-actions {
      display: flex;
      gap: 12px;
    }

    .btn-checkout {
      background: #B8936A;
      color: #1A1410;
      border: none;
      padding: 12px 32px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
      font-family: inherit;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .btn-checkout:hover {
      background: #D4AD87;
      transform: translateY(-1px);
    }

    .btn-continue {
      background: transparent;
      color: #3D3530;
      border: 1px solid rgba(184, 147, 106, 0.45);
      padding: 12px 28px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      font-family: inherit;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .btn-continue:hover {
      border-color: #B8936A;
      color: #B8936A;
    }

    /* ── سبد خالی ── */
    .empty-cart {
      text-align: center;
      padding: 4rem 2rem;
    }

    .empty-cart .icon {
      font-size: 80px;
      display: block;
      margin-bottom: 1rem;
    }

    .empty-cart h2 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: #1A1410;
      margin-bottom: 8px;
    }

    .empty-cart p {
      color: #7A6E65;
      font-size: 15px;
      margin-bottom: 1.5rem;
    }

    .empty-cart .btn-primary {
      background: #B8936A;
      color: #1A1410;
      border: none;
      padding: 13px 32px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
      font-family: inherit;
      text-decoration: none;
      display: inline-block;
    }

    .empty-cart .btn-primary:hover {
      background: #D4AD87;
      transform: translateY(-1px);
    }

    /* ── ریسپانسیو ── */
    @media (max-width: 768px) {
      .cart-page {
        padding: 1rem 1rem 3rem;
      }
      .cart-header-box {
        padding: 1.5rem;
      }
      .cart-header-box h1 {
        font-size: 22px;
      }
      .cart-content-box {
        padding: 1rem;
      }
      .cart-table td,
      .cart-table th {
        padding: 10px 12px;
        font-size: 13px;
      }
      .cart-summary {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
      }
      .cart-actions {
        flex-direction: column;
      }
      .btn-checkout,
      .btn-continue {
        width: 100%;
        text-align: center;
      }
    }

    @media (max-width: 480px) {
      .cart-table td,
      .cart-table th {
        padding: 8px 10px;
        font-size: 12px;
      }
      .cart-product .title {
        font-size: 13px;
      }
      .cart-summary .total-price {
        font-size: 20px;
      }
      .empty-cart h2 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header>
  <div class="header-inner">
    <a class="logo" href="index.php">
      <div class="logo-mark">ک</div>
      <div>
        <span class="logo-text">کتابسرا</span>
        <span class="logo-sub">بهترین کتاب‌ها برای شما</span>
      </div>
    </a>
    <div class="search-bar">
      <form action="search.php" method="GET">
        <input type="text" name="q" placeholder="جستجو در کتاب‌ها، نویسندگان..." />
        <span class="search-icon">&#128269;</span>
      </form>
    </div>
    <nav>
      <a class="nav-item" href="index.php">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        خانه
      </a>
      <a class="nav-item" href="Cart.php" style="position:relative">
        <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span class="cart-badge"><?php echo mysqli_num_rows($selectcart); ?></span>
        سبد خرید
      </a>
      <a class="nav-item" href="PHP/User/UserPanel.php">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        پنل کاربری
      </a>
      <a class="nav-item" href="PHP/Admin/Login.php">
        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" ry="2"/><path d="M12 10l4 4-4 4"/><line x1="8" y1="14" x2="16" y2="14"/></svg>
        ورود
      </a>
    </nav>
  </div>
</header>

<!-- ===== محتوای سبد خرید ===== -->
<div class="cart-page">
  <div class="cart-header-box">
    <h1>🛒 سبد <span>خرید</span></h1>
    <p>کتاب‌هایی که انتخاب کرده‌اید را مرور کنید</p>
  </div>

  <div class="cart-content-box">
    <?php if (mysqli_num_rows($selectcart) > 0): ?>
      
      <!-- تعداد محصولات -->
      <div style="margin-bottom: 1rem; font-size: 15px; color: #3D3530;">
        تعداد محصولات : <?php echo mysqli_num_rows($selectcart); ?>
      </div>

      <!-- جدول -->
      <div class="cart-table-wrap">
        <table class="cart-table">
          <thead>
            <tr>
              <th>#</th>
              <th>نام کتاب</th>
              <th>قیمت</th>
              <th>حذف</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $totalprice = 0;
            $counter = 1;
            while ($result = mysqli_fetch_assoc($selectcart)) {
              $ProductID = $result['ProductID'];
              $selectproduct = mysqli_query($connection, "SELECT `ProductID`, `ProductTitle`, `PriceProduct` FROM `tblproducts` WHERE `ProductID`=$ProductID");
              $resultselectproduct = mysqli_fetch_assoc($selectproduct);
              if ($resultselectproduct) {
                $totalprice += $resultselectproduct['PriceProduct'];
            ?>
              <tr>
                <td><?php echo $counter++; ?></td>
                <td>
                  <div class="cart-product">
                    <span class="title"><?php echo $resultselectproduct['ProductTitle']; ?></span>
                  </div>
                </td>
                <td class="cart-price"><?php echo number_format($resultselectproduct['PriceProduct']); ?> ت</td>
                <td>
                  <a href="Delete.php?ProductID=<?php echo $result['ProductID']; ?>" onclick="return confirm('آیا از حذف این محصول اطمینان دارید؟')">
                    <button class="cart-remove-btn" title="حذف از سبد">✕</button>
                  </a>
                </td>
              </tr>
            <?php 
              } else {
                echo "<tr><td colspan='4'>محصول یافت نشد</td></tr>";
              }
            }
            ?>
          </tbody>
        </table>
      </div>

      <!-- خلاصه سفارش -->
      <div class="cart-summary">
        <div>
          <span class="total-label">جمع کل سبد خرید</span>
          <div class="total-price"><?php echo number_format($totalprice); ?> <small>تومان</small></div>
        </div>
        <div class="cart-actions">
          <a href="index.php" class="btn-continue">&#8592; ادامه خرید</a>
          <a href="#" class="btn-checkout">تکمیل سفارش &#8592;</a>
        </div>
      </div>

    <?php else: ?>
      <!-- سبد خالی -->
      <div class="empty-cart">
        <span class="icon">📚</span>
        <h2>سبد خرید شما خالی است!</h2>
        <p>هنوز کتابی به سبد خرید خود اضافه نکرده‌اید.</p>
        <a href="index.php" class="btn-primary">مشاهده کتاب‌ها</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="js/sweetalert2.all.min.js"></script>
<script>
  function carterror() {
    Swal.fire({
      title: 'ابتدا وارد شوید!',
      icon: 'info',
      draggable: true
    });
  }
</script>

<?php
if (isset($_SESSION['AddToCart'])) {
  echo "<script>Swal.fire({title: 'Product Added Successfully!', icon: 'success', draggable: true})</script>";
  unset($_SESSION['AddToCart']);
}
if (isset($_SESSION['NotAddToCart'])) {
  echo "<script>Swal.fire({title: 'Product has been in your cart already!', icon: 'info', draggable: true})</script>";
  unset($_SESSION['NotAddToCart']);
}
if (isset($_SESSION['DeleteCart'])) {
  echo "<script>Swal.fire({title: 'Product Deleted Successfully!', icon: 'info', draggable: true})</script>";
  unset($_SESSION['DeleteCart']);
}
?>

</body>
</html>

<?php } ?>