<?php
session_start();
if(isset($_SESSION['login'])){
    header('location:UserPanel.php');
    exit();
}else{
    $connection = mysqli_connect("localhost", "root", "", "db_shop");
    $Errors = [];

    $isSubmitted = isset($_GET['submit']) || isset($_GET['submit2']);
    if($isSubmitted){
        $Username = mysqli_real_escape_string($connection, $_GET['username34l1']);
        $Password = mysqli_real_escape_string($connection, $_GET['pass16y']);
        
        if(empty($Username)){
            array_push($Errors, "Username cant be empty ");
        }
        if(empty($Password)){
            array_push($Errors, "Password cant be empty");
        }
    }

    if(isset($_GET['submit2']) && count($Errors) === 0){
        $check = mysqli_query($connection, "SELECT `UserID` FROM `tblusers` WHERE `Username`='$Username' AND `Password`='$Password'");
        if(mysqli_num_rows($check) > 0){
            array_push($Errors, "User already existed!!");
        }else{
            $insert = mysqli_query($connection, "INSERT INTO `tblusers` (`Username`,`Password`) VALUES ('$Username','$Password')");
            if($insert){
                $newUserId = mysqli_insert_id($connection);
                $_SESSION['login'] = $newUserId;
                header('location:UserPanel.php');
                exit();
            }else{
                array_push($Errors, "failed:" . mysqli_error($connection));
            }   
        }
    }

    if(isset($_GET['submit']) && count($Errors) === 0){
        $select = mysqli_query($connection, "SELECT `UserID`,`Username`,`Password` FROM `tblusers` WHERE `Username`='$Username' AND `Password`='$Password'");
        $result = mysqli_fetch_assoc($select);
        if(count($Errors) === 0){
            if($result && $result['Username'] == $Username && $result['Password'] == $Password){
                $_SESSION['login'] = $result['UserID'];
                if(isset($_SESSION['alert_shown'])){
                    unset($_SESSION['alert_shown']);
                }
                header('location:UserPanel.php');
            }else{
                array_push($Errors, "User password and username is not true");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود | کتابسرا</title>

    <!-- فونت‌ها -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <!-- استایل جدید -->
    <link href="../../CSS/style.css" rel="stylesheet" />
    
    <style>
        @font-face {
            font-family: "yaghoot";
            src: url(../../Font/B\ Yagut_0.ttf);
        }
        * {
            font-family: "yaghoot", "Segoe UI", Tahoma, "Vazirmatn", sans-serif;
        }

        /* ===== استایل صفحه لاگین ===== */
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
            font-size: 64px;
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
            font-size: 16px;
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

        .auth-visual .book-icon {
            font-size: 80px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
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
            font-size: 28px;
            font-weight: 700;
            color: #1A1410;
            margin-bottom: 6px;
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
            margin-bottom: 10px;
        }

        .auth-form .btn-secondary {
            width: 100%;
            padding: 13px;
            font-size: 15px;
            background: transparent;
            color: #B8936A;
            border: 2px solid #B8936A;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .auth-form .btn-secondary:hover {
            background: #B8936A;
            color: #1A1410;
        }

        .auth-form .footer-note {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 14px;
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
                font-size: 24px;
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
        <div class="book-icon">📚</div>
        <div class="logo-big">
            کتاب<span>سرا</span>
            <small>بهترین کتاب‌ها برای شما</small>
        </div>
        <p>به خانواده بزرگ کتابسرا خوش آمدید. هزاران کتاب در انتظار شماست.</p>
    </div>

    <!-- ===== بخش فرم سمت چپ ===== -->
    <div class="auth-form-wrap">
        <div class="auth-form">
            <h2>ورود به <span>کتابسرا</span></h2>
            <p class="sub">برای دسترسی به حساب کاربری خود وارد شوید</p>

            <?php if(!empty($Errors)){ ?>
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
                        <input type="text" name="username34l1" id="floatingInput" placeholder="نام کاربری خود را وارد کنید..." value="<?php echo isset($_GET['username34l1']) ? htmlspecialchars($_GET['username34l1']) : ''; ?>" />
                    </div>
                    <div class="form-group">
                        <label for="floatingPassword">رمز عبور</label>
                        <input type="password" name="pass16y" id="floatingPassword" placeholder="رمز عبور خود را وارد کنید..." />
                    </div>
                </div>

                <div class="check-row">
                    <input type="checkbox" id="checkDefault" />
                    <label for="checkDefault">مرا به خاطر بسپار</label>
                </div>

                <button class="btn-primary" type="submit" name="submit">ورود به حساب کاربری</button>
                <button class="btn-secondary" type="submit" name="submit2">ثبت نام جدید</button>

                <div class="footer-note">
                    <a href="#">رمز عبور خود را فراموش کرده‌اید؟</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
