<?php
require_once '../../server.php';
if(isset($_SESSION['Adminlogin'])){

$Errors = [];
$Productname = "";
$Productprice = "";
$Productimagename = "";
$Productinfo = "";
$CategoryID = "";
$AuthorName = "";

if(isset($_POST['AddProduct'])){
    $Productname = mysqli_real_escape_string($connection, $_POST['Productname']);
    $Productprice = mysqli_real_escape_string($connection, $_POST['Productprice']);
    $Productimagename = mysqli_real_escape_string($connection, $_POST['Productimagename']);
    $Productinfo = mysqli_real_escape_string($connection, $_POST['Productinfo']);
    $CategoryID = mysqli_real_escape_string($connection, $_POST['CategoryID']);
    $AuthorName = mysqli_real_escape_string($connection, $_POST['AuthorName']);
}

if(empty($Productname)){
    array_push($Errors, "نام محصول نمی‌تواند خالی باشد");
}
if($Productprice === "0"){
    array_push($Errors, "قیمت نمی‌تواند ۰ باشد");
}elseif(empty($Productprice)){
    array_push($Errors, "قیمت نمی‌تواند خالی باشد");
}
if(empty($Productimagename)){
    array_push($Errors, "نام تصویر نمی‌تواند خالی باشد");
}
if(empty($Productinfo)){
    array_push($Errors, "توضیحات محصول نمی‌تواند خالی باشد");
}
if(empty($CategoryID)){
    array_push($Errors, "دسته‌بندی محصول را انتخاب کنید");
}
if(empty($AuthorName)){
    array_push($Errors, "نام نویسنده نمی‌تواند خالی باشد");
}

if(count($Errors) === 0){
    $insert = mysqli_query($connection, "INSERT INTO `tblproducts` 
        (`ProductTitle`, `PriceProduct`, `ProductImageName`, `ProductInfo`, `CategoryID`) 
        VALUES ('$Productname', '$Productprice', '$Productimagename', '$Productinfo', '$CategoryID')");
    
    if(mysqli_affected_rows($connection)){
        $_SESSION['AddProduct'] = "";
        header('location:Products.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>افزودن محصول | کتابسرا</title>

    <!-- فونت‌ها -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: "yaghoot";
            src: url(../../Font/B\ Yagut_0.ttf);
        }
        * {
            font-family: "yaghoot", "Segoe UI", Tahoma, "Vazirmatn", sans-serif;
        }

        /* ===== استایل صفحه افزودن محصول ===== */
        .auth-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #F5F0E8;
        }

        .auth-visual {
            background: #1A1410;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .auth-visual::before {
            content: '"';
            position: absolute;
            right: -20px;
            top: 40%;
            font-family: 'Playfair Display', serif;
            font-size: 320px;
            color: rgba(184, 147, 106, 0.06);
            line-height: 1;
            pointer-events: none;
        }

        .auth-visual .icon-big {
            font-size: 72px;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }

        .auth-visual .admin-badge {
            display: inline-block;
            background: rgba(184, 147, 106, 0.15);
            border: 1px solid rgba(184, 147, 106, 0.35);
            color: #D4AD87;
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 6px 20px;
            border-radius: 100px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .auth-visual .logo-big {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            color: #fff;
            line-height: 1.2;
            text-align: center;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .auth-visual .logo-big span {
            color: #B8936A;
        }

        .auth-visual .logo-big small {
            display: block;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.45);
            font-family: "yaghoot", "Segoe UI", Tahoma, sans-serif;
            margin-top: 8px;
        }

        .auth-visual p {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.35);
            text-align: center;
            position: relative;
            z-index: 1;
            max-width: 400px;
            line-height: 1.8;
        }

        .auth-form-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 4rem;
            background: #F5F0E8;
        }

        .auth-form {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(184, 147, 106, 0.25);
            padding: 2.5rem;
            box-shadow: 0 8px 40px rgba(26, 20, 16, 0.12);
        }

        .auth-form h2 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: #1A1410;
            margin-bottom: 4px;
            text-align: center;
        }

        .auth-form h2 span {
            color: #B8936A;
        }

        .auth-form .sub {
            font-size: 14px;
            color: #7A6E65;
            margin-bottom: 2rem;
            text-align: center;
        }

        .auth-form .admin-tag {
            display: inline-block;
            background: #F0E4D0;
            color: #8B4A2F;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 100px;
            margin-bottom: 16px;
            text-align: center;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .auth-form .fields {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #3D3530;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid rgba(184, 147, 106, 0.45);
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 14px;
            background: #fff;
            color: #1A1410;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #B8936A;
            box-shadow: 0 0 0 3px rgba(184, 147, 106, 0.15);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #A89E96;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group select {
            appearance: auto;
            cursor: pointer;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .auth-form .btn-primary {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            background: #B8936A;
            color: #1A1410;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            font-family: inherit;
            margin-top: 0.5rem;
        }

        .auth-form .btn-primary:hover {
            background: #D4AD87;
            transform: translateY(-2px);
        }

        .auth-form .btn-secondary {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            background: transparent;
            color: #3D3530;
            border: 1px solid rgba(184, 147, 106, 0.45);
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-top: 8px;
        }

        .auth-form .btn-secondary:hover {
            border-color: #B8936A;
            color: #B8936A;
        }

        .auth-form .footer-note {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 13px;
            color: #7A6E65;
        }

        .auth-form .footer-note a {
            color: #B8936A;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-form .footer-note a:hover {
            text-decoration: underline;
        }

        .error-box {
            background: rgba(139, 74, 47, 0.1);
            border: 1px solid rgba(139, 74, 47, 0.25);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 1.5rem;
            color: #8B4A2F;
            font-size: 14px;
        }

        .error-box ul {
            margin: 0;
            padding-right: 1.5rem;
        }

        .error-box li {
            margin-bottom: 4px;
        }

        /* ===== ریسپانسیو ===== */
        @media (max-width: 768px) {
            .auth-page {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                display: none;
            }

            .auth-form-wrap {
                padding: 2rem 1.5rem;
                min-height: 100vh;
            }

            .auth-form {
                padding: 1.5rem;
            }

            .auth-form h2 {
                font-size: 22px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .auth-form-wrap {
                padding: 1rem;
            }

            .auth-form {
                padding: 1.25rem;
                border-radius: 12px;
            }

            .auth-form h2 {
                font-size: 20px;
            }

            .auth-form .sub {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>

<div class="auth-page">
    <!-- ===== بخش تصویری سمت راست ===== -->
    <div class="auth-visual">
        <div class="icon-big">📚</div>
        <div class="admin-badge">✦ پنل مدیریت</div>
        <div class="logo-big">
            کتاب<span>سرا</span>
            <small>افزودن کتاب جدید</small>
        </div>
        <p>اطلاعات کتاب جدید را وارد کنید تا به فروشگاه اضافه شود.</p>
    </div>

    <!-- ===== بخش فرم سمت چپ ===== -->
    <div class="auth-form-wrap">
        <div class="auth-form">
            <div class="admin-tag">➕ افزودن کتاب</div>
            <h2>افزودن <span>کتاب</span></h2>
            <p class="sub">اطلاعات کتاب جدید را وارد کنید</p>

            <?php if(count($Errors) >= 1){ ?>
            <div class="error-box">
                <ul>
                    <?php foreach($Errors as $error){ ?>
                        <li><?php echo $error; ?></li>
                    <?php } ?>
                </ul>
            </div>
            <?php } ?>

            <form method="post" action="AddProduct.php" autocomplete="off">
                <div class="fields">
                    <!-- نام محصول -->
                    <div class="form-group">
                        <label for="Productname">نام کتاب</label>
                        <input type="text" name="Productname" id="Productname" placeholder="نام کتاب را وارد کنید..." value="<?php echo htmlspecialchars($Productname); ?>" required />
                    </div>

                    <!-- ردیف دو ستونه: قیمت + نویسنده -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="Productprice">قیمت (تومان)</label>
                            <input type="text" name="Productprice" id="Productprice" placeholder="مثال: 45000" value="<?php echo htmlspecialchars($Productprice); ?>" required />
                        </div>
                        <div class="form-group">
                            <label for="AuthorName">نویسنده</label>
                            <input type="text" name="AuthorName" id="AuthorName" placeholder="نام نویسنده..." value="<?php echo htmlspecialchars($AuthorName); ?>" required />
                        </div>
                    </div>

                    <!-- نام تصویر -->
                    <div class="form-group">
                        <label for="Productimagename">نام تصویر</label>
                        <input type="text" name="Productimagename" id="Productimagename" placeholder="نام فایل تصویر را وارد کنید (مثال: book.jpg)" value="<?php echo htmlspecialchars($Productimagename); ?>" required />
                    </div>

                    <!-- دسته‌بندی -->
                    <div class="form-group">
                        <label for="CategoryID">دسته‌بندی</label>
                        <select name="CategoryID" id="CategoryID" required>
                            <option value="">انتخاب دسته‌بندی...</option>
                            <option value="1" <?php echo ($CategoryID == '1') ? 'selected' : ''; ?>>رمان خارجی</option>
                            <option value="2" <?php echo ($CategoryID == '2') ? 'selected' : ''; ?>>رمان ایرانی</option>
                            <option value="3" <?php echo ($CategoryID == '3') ? 'selected' : ''; ?>>روانشناسی</option>
                            <option value="4" <?php echo ($CategoryID == '4') ? 'selected' : ''; ?>>نوجوان</option>
                            <option value="5" <?php echo ($CategoryID == '5') ? 'selected' : ''; ?>>فلسفه</option>
                            <option value="6" <?php echo ($CategoryID == '6') ? 'selected' : ''; ?>>علمی</option>
                            <option value="7" <?php echo ($CategoryID == '7') ? 'selected' : ''; ?>>تاریخی</option>
                            <option value="8" <?php echo ($CategoryID == '8') ? 'selected' : ''; ?>>کودک</option>
                        </select>
                    </div>

                    <!-- توضیحات -->
                    <div class="form-group">
                        <label for="Productinfo">توضیحات کتاب</label>
                        <textarea name="Productinfo" id="Productinfo" placeholder="توضیحات کتاب را وارد کنید..." required><?php echo htmlspecialchars($Productinfo); ?></textarea>
                    </div>
                </div>

                <!-- دکمه افزودن -->
                <button class="btn-primary" type="submit" name="AddProduct">
                    ➕ افزودن کتاب به فروشگاه
                </button>

                <a href="Products.php" class="btn-secondary">
                    ↩ بازگشت به لیست کتاب‌ها
                </a>

                <div class="footer-note">
                    <a href="AdminPanel.php">🏠 بازگشت به پنل مدیریت</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>

<?php } else {
    header('location:Login.php');
    exit();
}
?>