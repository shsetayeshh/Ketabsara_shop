<?php 
require_once '../server.php';
$select = mysqli_query($connection, "SELECT  * FROM `tblProducts` WHERE `CategoryID`='2' ");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../CSS/bootstrap.min.css" rel="stylesheet" />
    <link href="../CSS/header.css" rel="stylesheet" />
    <link href="../css/style.css" rel="stylesheet" />
    <title> کتاب های ایرانی </title>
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
  /* ===== صفحات جانبی ===== */
.page-wrap {
  max-width: 1280px;
  margin: 0 auto;
  padding: 2rem 2rem 4rem;
  background: #F5F0E8;
  min-height: 70vh;
}

.page-content {
  background: #fff;
  border-radius: 16px;
  border: 1px solid rgba(184, 147, 106, 0.25);
  padding: 0;
  box-shadow: 0 8px 40px rgba(26, 20, 16, 0.12);
  overflow: hidden;
}

/* هدر کوچک صفحات */
.page-hero {
  background: #1A1410;
  padding: 2.5rem 2.5rem;
  position: relative;
  overflow: hidden;
}

.page-hero::before {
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

.page-hero .container {
  position: relative;
  z-index: 1;
}

.page-hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: 28px;
  color: #fff;
  margin-bottom: 6px;
}

.page-hero h1 span {
  color: #B8936A;
}

.page-hero p {
  color: rgba(255, 255, 255, 0.5);
  font-size: 15px;
  margin: 0;
}

/* محتوای داخلی */
.content-inner {
  padding: 2.5rem;
}

.content-inner h2 {
  font-size: 22px;
  color: #1A1410;
  margin-bottom: 1.5rem;
  border-bottom: 2px solid #F0E4D0;
  padding-bottom: 0.75rem;
}

.content-inner h2::after {
  content: '';
  display: block;
  width: 40px;
  height: 3px;
  background: #B8936A;
  margin-top: 6px;
  border-radius: 2px;
}

.content-inner p {
  line-height: 1.8;
  color: #3D3530;
  margin-bottom: 1rem;
  font-size: 15px;
}

/* گرید کتاب‌ها در صفحات جانبی */
.content-inner .books-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr) !important;
  gap: 24px;
  margin-top: 1.5rem;
}

/* ریسپانسیو */
@media (max-width: 768px) {
  .page-wrap {
    padding: 1rem 1rem 3rem;
  }
  
  .page-hero {
    padding: 1.5rem;
  }
  
  .page-hero h1 {
    font-size: 22px;
  }
  
  .content-inner {
    padding: 1.5rem;
  }
  
  .content-inner .books-grid {
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 16px;
  }
}

@media (max-width: 480px) {
  .content-inner .books-grid {
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
  }
  
  .page-hero h1 {
    font-size: 18px;
  }
}
footer {
    background: #3D3530;
    color: rgba(255, 255, 255, 0.6);
    padding: 3rem 2rem 2rem;
    margin-top: 2rem;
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
    font-weight: 700;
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
    color: #B8936A;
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

/* ── ریسپانسیو فوتر ── */
@media (max-width: 768px) {
    .footer-inner {
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
}

@media (max-width: 480px) {
    footer {
        padding: 2rem 1rem 1.5rem;
    }
    .footer-inner {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 1.5rem;
    }
    .footer-brand .logo-text {
        font-size: 20px;
    }
    .footer-bottom {
        flex-direction: column;
        gap: 8px;
        text-align: center;
    }
}

    footer {
        background: #3D3530 !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 3rem 0 2rem !important;
        margin: 2rem 0 0 0 !important;
        display: block !important;
    }
    
    .footer-inner {
        max-width: 1280px !important;
        margin: 0 auto !important;
        padding: 0 2rem !important;
    }
    
    .footer-bottom {
        max-width: 1280px !important;
        margin: 0 auto !important;
        padding: 0 2rem !important;
    }
</style>

<body>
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
      <a class="nav-item" href="../index.php">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        خانه
      </a>
      <a class="nav-item" href="../Cart.php" style="position:relative">
        <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span class="cart-badge">0</span>
        سبد خرید
      </a>
      <a class="nav-item" href="../PHP/User/UserPanel.php">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        پنل کاربری
      </a>
      <a class="nav-item" href="../PHP/Admin/Login.php">
        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" ry="2"/><path d="M12 10l4 4-4 4"/><line x1="8" y1="14" x2="16" y2="14"/></svg>
        ورود
      </a>
    </nav>
  </div>
</header>
<!-- ===== استایل و ساختار صفحات جانبی ===== -->
<div class="page-wrap">
  <div class="page-content">
    <!-- ===== بخش Hero کوچک ===== -->
    <div class="page-hero">
      <div class="container">
        <h1><?php echo $page_title ?? 'کتاب‌ها'; ?></h1>
        <p>مرور کتاب‌های موجود در این دسته‌بندی</p>
      </div>
    </div>

    <!-- ===== محتوای اصلی ===== -->
    <div class="content-inner">
      <?php 
      // محتوای خودت رو اینجا می‌ذاری
      // مثلاً حلقه‌های while برای نمایش کتاب‌ها
      ?>
      
      <!-- مثال نمایش کتاب‌ها -->
      <div class="books-grid">
        <?php while ($result = mysqli_fetch_assoc($select)) { ?>
        <div class="book-card">
          <div class="book-cover-wrap">
            <img src="../Images/<?php echo $result['ProductImageName']; ?>" alt="<?php echo $result['ProductInfo']; ?>" />
            <div class="book-actions">
              <button class="action-btn">&#9825;</button>
              <button class="action-btn primary">&#128722;</button>
              <button class="action-btn">&#128065;</button>
            </div>
          </div>
          <div class="book-info">
            <div class="book-genre"><?php echo $result['CategoryName'] ?? 'دسته‌بندی'; ?></div>
            <div class="book-title"><?php echo $result['ProductInfo']; ?></div>
            <div class="book-author"><?php echo $result['AuthorName'] ?? 'نویسنده'; ?></div>
            <div class="book-footer">
              <div>
                <span class="book-price"><?php echo number_format($result['PriceProduct']); ?> ت</span>
              </div>
              <div class="book-rating">
                <span class="stars">★★★★</span> ۴.۵
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<!-- ===== NEWSLETTER ===== -->
<section class="newsletter">
  <h3>&#128231; خبرنامه کتابسرا</h3>
  <p>اول از همه از تخفیف‌ها، کتاب‌های جدید و رویدادها باخبر شوید</p>
  <div class="newsletter-form">
    <input type="email" placeholder="ایمیل شما..." />
    <button class="btn-primary">عضویت</button>
  </div>
</section>
    <div class="album py-5 bg-body-tertiary">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php while ($result = mysqli_fetch_assoc($select)) { ?>
                    <div class="col">
                        <div class="card shadow-sm">
                            <img src="../Images/<?php echo $result['ProductImageName']; ?> " alt="دختری که رهایش کردی">
                            <div class="card-body">
                                <p class="card-text" style="direction: rtl;">
                                    <?php echo $result['ProductInfo']; ?>
                                </p>
                                <?php if (isset($_SESSION['login'])) { ?>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="../AddToCart.php?ProductID=<?php echo $result['ProductID']; ?>">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-secondary">
                                                    </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </a>
                                    <?php } else { ?>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="#" onclick="carterror();">
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </a>
                                        <?php } ?>
                                        <small class="text-body-secondary"> <?php echo number_format($result['PriceProduct']); ?> </small>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
            </div>
        </div>
        <script src="../js/sweetalert2.all.min.js"></script>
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
        ?>
         <?php include '../Footer.php';      ?>  
        <script src="../JS/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
        <script src="../JS/color-modes.js"></script>
</body>

</html>