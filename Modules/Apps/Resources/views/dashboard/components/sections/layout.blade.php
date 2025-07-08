<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="lang" content="{{locale()}}">
    <meta name="_token" content="{{ csrf_token() }}">
    <title>Document</title>
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css"
        integrity="sha384-nU14brUcp6StFntEOOEBvcJm4huWjB0OcIeQ3fltAfSmuZFrkAif0T+UtNGlKKQv" crossorigin="anonymous">
    <link rel="stylesheet" href="/front/assets/css/style.css">
    <!-- Bootstrap icons  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- aos css -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
    <!-- css -->
    <link rel="stylesheet" href="/front/assets/css/ar.css">
    <link rel="stylesheet" href="/front/assets/css/genral.css">
    @stack('styles')
</head>

<body>
    @if(isset($withheaderandfooter) && $withheaderandfooter)
    
    <nav class="navbar nav-bar fixed-top  navbar-cstm  fw-semibold">
        <div class="container-fluid">


            <div class="d-flex navbar-nav">
                <ul class=" navbar-nav flex-row  ">
                    <li class="nav-item">
                        <a class="nav-link" href="#"> <i style="font-size: 18px;" class="fa-brands fa-linkedin-in"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-twitter-x"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-search"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-underline" href="#">الصفحة الرئيسية</a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link nav-underline" href="#">عن الاتحاد</a>
                        <ul class="dropdown">
                            <li><a href="#">من نحن</a></li>
                            <li><a href="#">رؤيتنا ورسالتنا</a></li>
                            <li><a href="#">رؤيتنا ورسالتنا</a></li>

                        </ul>
                    </li>

                    <li class="nav-item position-relative">
                        <a class="nav-link nav-underline" href="#">المكتبة العربية الرقمية</a>
                        <ul class="dropdown">
                            <li><a href="#">رؤيتنا ورسالتنا</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-underline" href="#">المؤتمرات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-underline" href="#">الأحداث والأخبار</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-underline" href="#">الاسئلة المتداولة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-underline" href="#">تواصل معنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-underline" href="#">English <img src="assets/imgs/download.png" alt="">
                        </a>
                    </li>
                </ul>
            </div>
            <a class="navbar-brand"><img class="logoImg" src="assets/imgs/logo-2.png" alt="" srcset=""></a>
        </div>
    </nav>

    <nav class="navbar  navbar-md bg-white fixed-top">
        <div class="container-fluid">

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header bg-white">
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body bg-white ">
                    <ul class="navbar-nav  flex-grow-1 pe-3 ">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">الصفحة الرئيسية</a>
                        </li>
                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span class="icon ms-2 fw-normal">+</span>
                                عن الاتحاد

                            </a>
                            <ul class="dropdown-menu  bg-white border-0">
                                <li><a class="dropdown-item" href="#">من نحن</a></li>
                                <hr class="dropdown-divider ">
                                <li><a class="dropdown-item" href="#">القيادة </a></li>
                                <li>
                                    <hr class="dropdown-divider ">
                                </li>
                                <li><a class="dropdown-item" href="#">اللجان الدائمة </a></li>
                                <hr class="dropdown-divider ">
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span class="icon ms-2 fw-normal">+</span>
                                المكتبة العربية
                            </a>
                            <ul class="dropdown-menu  bg-white border-0">
                                <li><a class="dropdown-item" href="#"> التركيز علي المخاطر 2024</a></li>
                                <hr class="dropdown-divider ">

                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">المؤتمرات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">الدورات التدريبية</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">الاحداث والاخبار</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">الاسئلة المتداولة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">تواصل معنا</a>
                        </li>
                    </ul>

                </div>
            </div>
            <a class="navbar-brand" href="#"><img src="assets/imgs/logo-03.png" alt="#" width="200px"></a>
        </div>
    </nav>
    @endif
   
    @yield('section')
      
    @if(isset($withheaderandfooter) && $withheaderandfooter)
    
    <!-- start-footer -->
    <div class="footer pt-5 pb-5 text-white text-center text-md-end position-relative ">
        <div class="container-fluid ">
            <div class="row  justify-content-between">

                <div class="f-logo  col-lg-2 text-center mb-md-5  z-1 mt-4  ms-0 ms-lg-3 ">

                    <img  class="img-fluid footer-side-logo" src="assets/imgs/logo-06 1.png" alt="" srcset="">


                </div>

                <div class="col-lg-2 text-center  z-1 ">
                    <div class="links ">
                        <ul class="list-unstyled lh-lg">

                            <li><a href="">روابط سريعة</a></li>
                            <li><a href=""> الصفحة الرئيسية</a></li>
                            <li><a href=""> عن الاتحاد</a></li>
                            <li><a href=""> الشروط والاحكام</a></li>
                            <li><a href="">سياسة الخصوصية</a></li>

                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 text-center z-1 ">
                    <div class="links ">
                        <ul class="list-unstyled lh-lg">

                            <li><strong>روابط سريعة</strong></li>
                            <li><a href=""> الصفحة الرئيسية</a></li>
                            <li><a href=""> عن الاتحاد</a></li>
                            <li><a href=""> الشروط والاحكام</a></li>
                            <li><a href="">سياسة الخصوصية</a></li>

                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 z-1 text-center   d-flex flex-column justify-content-center ">
                    <div class="subscribe-footer ">
                        <p class="pb-4 foot-title">اشترك في النشرة البريدية</p>

                        <!-- inbut -->
                        <div class="input-group  text-center ">
                            <input type="text"
                                class="form-control z-1   bg-body-secondary  rounded-5 position-relative  "
                                placeholder="ادخل بريدك الالكتروني">
                            <div class="input-group-append 
                             z-2">
                            </div>
                        </div>


                        <div class="icons-footer mt-5">
                            
                            <button
                            class="btn btn-primary"
                            type="button">اشترك</button>
                        </div>

                    </div>

                </div>
            </div>

        </div>
        <div class="gradient-foot h-100 w-100 top-0 end-0 position-absolute z-0"></div>
    </div>

    <footer class="text-center ">
        <div class="container">
            <p class="pt-4 footer-cp-text"> الاتحاد العربي لجمعيات المراجعين الداخليين © 2023 <a class=""
                    href="https://mdtech.org/">mdtech</a> - جميع
                الحقوق محفوظة
                
            </p>
            <div class="footer-social">
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>
    <!-- end-footer -->
    @endif
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
        <script src="/admin/assets/vendor/libs/jquery/jquery.js"></script> 
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" integrity="sha512-u3fPA7V8qQmhBPNT5quvaXVa1mnnLSXUep5PS1qo5NRzHwG19aHmNJnj1Q8hpA/nBWZtZD4r4AX6YOt5ynLN2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   
    <!-- js -->
    <script src="/front/assets/js/main.js?v=1.0.0"></script>
    <!-- aos js -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    @stack('scripts')
    <script>
        function switchToKey(tabKey){
            
            var mainCardsDivs = document.querySelectorAll('.tab-keys');
            var targetDiv = document.getElementById(`tab_key_${tabKey}`);
            var targetBtn = document.getElementById(`tab_key_btn_${tabKey}`);
            var buttons = document.querySelectorAll('.news-btn-group button');
            buttons.forEach(function (btn) {
                btn.classList.remove('btn-active');
            });
            mainCardsDivs.forEach(function (div) {
                div.style.display = 'none';
            });

            targetDiv.style.display = 'block';
            targetBtn.classList.add('btn-active');
        }

        document.addEventListener('DOMContentLoaded', function () {

            var mainCardsDivs = document.querySelectorAll('.tab-keys');
                mainCardsDivs.forEach(function (div, index) {
                    if (index === 0) {
                        div.style.display = 'block'; // Show the first div
                    } else {
                        div.style.display = 'none'; // Hide other divs
                    }
                });
        });
    </script>
</body>

</html>