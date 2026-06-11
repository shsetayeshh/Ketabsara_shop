<?php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../CSS/bootstrap.min.css" rel="stylesheet" />
    <link href="../CSS/header.css" rel="stylesheet" />
    <link href="../css/style.css" rel="stylesheet" />
    <title> کتاب های خارجی </title>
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
                                <li><a class="dropdown-item" href="/shoptamrinikhodam/category/foreign.php">رمان خارجی</a></li>
                                <li><a class="dropdown-item" href="/shoptamrinikhodam/category/Persian.php">رمان ایرانی</a></li>
                                <li><a class="dropdown-item" href="/shoptamrinikhodam/category/Psychology.php">کتاب روانشناسی</a></li>
                                <li><a class="dropdown-item" href="/shoptamrinikhodam/category/Teenager.php">کتاب نوجوان</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="/shoptamrinikhodam/category/all.php">همه کتاب‌ها</a></li>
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
                            <a href="#" class="nav-link text-white">
                                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l1.25 5h8.22l1.25-5zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                                </svg>
                                سبد خرید
                            </a>
                        </li>
                        <li>
                            <a href="PHP/User/UserPanel.php" class="nav-link text-white">
                                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 2a.5.5 0 0 1 .5.5V4a.5.5 0 0 1-1 0V2.5A.5.5 0 0 1 8 2M3.732 3.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707M2 8a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 8m9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5m.754-4.246a.39.39 0 0 0-.527-.02L7.547 7.31A.91.91 0 1 0 8.85 8.569l3.434-4.297a.39.39 0 0 0-.029-.518z" />
                                    <path fill-rule="evenodd" d="M6.664 15.889A8 8 0 1 1 9.336.11a8 8 0 0 1-2.672 15.78zm-4.665-4.283A11.95 11.95 0 0 1 8 10c2.186 0 4.236.585 6.001 1.606a7 7 0 1 0-12.002 0" />
                                </svg>
                                پنل کاربری
                            </a>
                        </li>
                        <li>
                            <a href="PHP/User/Login.php" class="nav-link text-white">
                                <svg class="bi d-block mx-auto mb-1" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                                </svg>
                                ورود
                            </a>
                        </li>
                        <li>
                            <a href="../index.php" class="nav-link text-white">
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
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../Images/dokhtari ke rahayash kardi.jpg" alt="دختری که رهایش کردی">
                        <div class="card-body">
                            <p class="card-text" style="direction: rtl;">
                                دختری که رهایش کردی یک رمان عاشقانه نوشته‌ی جوجو مویز است. این رمان بعد از انتشار در سال ۲۰۱۲ نامزد بهترین رمان سال شد. در واقع، علاوه بر اینکه یک رمان عاشقانه محسوب می‌شود، شجاعت زن‌ها را به تصویر می‌کشد. همچنین در سال 1395 انتشارات میلکان این کتاب را با ترجمه‌ای از کتایون اسماعیلی انتشار داد.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </div>
                                <small class="text-body-secondary">400/000</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../Images/bolandi2.jpg" alt=" انسان در جست و جوی معنا ">
                        <div class="card-body">
                            <p class="card-text" style="direction: rtl;">
                                بلندی‌های بادگیر رمانی نوشتهٔ امیلی برونته، شاعر و نویسندهٔ انگلیسی است که در ۱۸۴۷منتشر شد. بلندی‌های بادگیر تنها رمان امیلی برونته است. ویژگی متمایزکننده این رمان در زمان انتشارش لحن شاعرانه و دراماتیک بیان آن، عدم تفسیر نویسنده و ساختار غیر معمولش بود.این اثر بارها به زبان فارسی ترجمه و منتشر شده است.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </div>
                                <small class="text-body-secondary">500/000</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../Images/gatesbi.jpg" alt=" انسان در جست و جوی معنا ">
                        <div class="card-body">
                            <p class="card-text" style="direction: rtl;">
                               گتسبی بزرگ رمانی نوشتهٔ اف. اسکات فیتزجرالد است که در سال ۱۹۲۵ منتشر شد. این رمان که داستان آن در عصر جاز در لانگ آیلند، در نزدیکی نیویورک رخ می‌دهد، روابط متقابل نیک کاراوی، راوی اول‌شخص داستان با جی گتسبی، میلیونر مرموز و فکر همیشگی گتسبی برای پیوستن دوباره به معشوقهٔ سابقش، دیزی بیوکنن را شرح می‌دهد.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </div>
                                <small class="text-body-secondary">400/000</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../Images/Binavayan 2 jeldi.jpg" alt="univercity">
                        <div class="card-body">
                            <p class="card-text" style="direction: rtl;">
                                بینوایان یک رمان تاریخی فرانسوی نوشتهٔ ویکتور هوگو است که اولین بار در سال ۱۸۶۲ منتشر شد و به‌عنوان یکی از بزرگ‌ترین رمانهای قرن ۱۹م شناخته می‌شود. رمان از آغاز شورش ژوئن در پاریسِ سال ۱۸۱۵ تا به‌ثمر رسیدن آن در سال ۱۸۳۲، زندگی شخصیت‌های مختلف، به‌ویژه زندانی آزادشده‌ای به نام ژان والژان را روایت می‌کند.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </div>
                                <small class="text-body-secondary">540/000</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../Images/sad sal tanhaee.jpg" alt="صد سال تنهایی">
                        <div class="card-body">
                            <p class="card-text" style="direction: rtl;">
                                صد سال تنهایی نام رمانی به زبان اسپانیایی نوشته گابریل گارسیا مارکز که چاپ نخست آن در سال ۱۹۶۷ منتشر شد. در ۳۰ سالی که از نخستین چاپ این کتاب گذشت بیش از ۳۰ میلیون نسخه از آن در سراسر جهان به فروش رفته و به بیش از ۳۰ زبان ترجمه شده‌است. جایزه نوبل ادبیات ۱۹۸۲ به مارکز به خاطر خلق این اثر تعلق گرفت
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>

                                </div>
                                <small class="text-body-secondary">450/000</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="../Images/anna.jpg" alt=" آنا کارنینا ">
                        <div class="card-body">
                            <p class="card-text" style="direction: rtl;">
                               آنا کرنینا رمانی پیچیده در هشت قسمت، با بیشتر از دوازده شخصیت اصلی، در بیش از ۸۰۰ صفحه و به‌طور معمول دوجلدی است. محتوای داستان به خیانت، ایمان، خانواده، ازدواج، جامعۀ اشرافی روسیه، آرزو و زندگی روستایی و شهری می‌پردازدطرح اصلی داستان حول یک رابطۀ خارج از ازدواج بین آنا و افسر خوش قیافهٔ سواره نظام است
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        </svg>سبد خرید <svg width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M9 5.5V7h1.5a.5.5 0 0 1 0 1H9v1.5a.5.5 0 0 1-1 0V8H6.5a.5.5 0 0 1 0-1H8V5.5a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </div>
                                <small class="text-body-secondary">400/000</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="../JS/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>
        <script src="../JS/color-modes.js"></script>
</body>

</html>