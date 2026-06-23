<?php
session_start();
if(isset($_SESSION['Adminlogin'])){
    header('location:AdminPanel.php');
    exit();
}

define("ADMIN_USERNAME", "ADMIN");
define("ADMIN_PASSWORD", "ADMINPASS");
$Errors = [];
$Username = "";
$Password = "";

if(isset($_GET['submit'])){
    $Username = $_GET['useremail1'];
    $Password = $_GET['pass1'];
}

if(empty($Username)){
    array_push($Errors, "نام کاربری نمی‌تواند خالی باشد");
}
if(empty($Password)){
    array_push($Errors, "رمز عبور نمی‌تواند خالی باشد");
}

if(count($Errors) === 0){
    if(ADMIN_USERNAME == $Username and ADMIN_PASSWORD == $Password){
        $_SESSION['Adminlogin'] = '';
        header('location:AdminPanel.php');
        exit();
    }else{
        array_push($Errors, "نام کاربری یا رمز عبور اشتباه است");
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود مدیر | کتابسرا</title>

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

        /* ===== استایل صفحه لاگین مدیر ===== */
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

        .auth-visual .logo-big {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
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

        .auth-visual .shield-icon {
            font-size: 72px;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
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
            max-width: 400px;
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

        .form-group input {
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

        .form-group input:focus {
            border-color: #B8936A;
            box-shadow: 0 0 0 3px rgba(184, 147, 106, 0.15);
        }

        .form-group input::placeholder {
            color: #A89E96;
        }

        .check-row {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            margin: 0.5rem 0 1.5rem;
        }

        .check-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #B8936A;
            cursor: pointer;
        }

        .check-row label {
            font-size: 14px;
            color: #3D3530;
            cursor: pointer;
        }

        .auth-form .btn-primary {
            width: 100%;
            padding: 13px;
            font-size: 15px;
            background: #B8936A;
            color: #1A1410;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            font-family: inherit;
        }

        .auth-form .btn-primary:hover {
            background: #D4AD87;
            transform: translateY(-1px);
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
        <div class="shield-icon">🛡️</div>
        <div class="admin-badge">✦ پنل مدیریت</div>
        <div class="logo-big">
            کتاب<span>سرا</span>
            <small>مدیریت فروشگاه</small>
        </div>
        <p>ورود به پنل مدیریت کتابسرا. لطفاً اطلاعات خود را وارد کنید.</p>
    </div>

    <!-- ===== بخش فرم سمت چپ ===== -->
    <div class="auth-form-wrap">
        <div class="auth-form">
            <div class="admin-tag">🔐 ورود مدیر</div>
            <h2>ورود به <span>مدیریت</span></h2>
            <p class="sub">برای دسترسی به پنل مدیریت وارد شوید</p>

            <?php if(count($Errors) >= 1){ ?>
            <div class="error-box">
                <ul>
                    <?php foreach($Errors as $error){ ?>
                        <li><?php echo $error; ?></li>
                    <?php } ?>
                </ul>
            </div>
            <?php } ?>

            <form method="get" autocomplete="off">
                <div class="fields">
                    <div class="form-group">
                        <label for="floatingInput">نام کاربری</label>
                        <input type="text" name="useremail1" id="floatingInput" placeholder="نام کاربری خود را وارد کنید..." value="<?php echo isset($_GET['useremail1']) ? htmlspecialchars($_GET['useremail1']) : ''; ?>" />
                    </div>
                    <div class="form-group">
                        <label for="floatingPassword">رمز عبور</label>
                        <input type="password" name="pass1" id="floatingPassword" placeholder="رمز عبور خود را وارد کنید..." />
                    </div>
                </div>

                <div class="check-row">
                    <input type="checkbox" id="checkDefault" />
                    <label for="checkDefault">مرا به خاطر بسپار</label>
                </div>

                <button class="btn-primary" type="submit" name="submit">ورود به پنل مدیریت</button>

                <div class="footer-note">
                    <a href="../../index.php">بازگشت به فروشگاه</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
