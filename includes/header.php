<?php require_once __DIR__ . '/main.php' ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MR CODERS HUB</title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />
    <meta name="description" content="MR CODERS HUB Best Skill Development Center" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;700&display=swap" rel="stylesheet">
    
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/vendors/animate/animate.min.css" />
    <link rel="stylesheet" href="assets/vendors/animate/custom-animate.css" />
    <link rel="stylesheet" href="assets/vendors/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="assets/vendors/jarallax/jarallax.css" />
    <link rel="stylesheet" href="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.min.css" />
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.pips.css" />
    <link rel="stylesheet" href="assets/vendors/odometer/odometer.min.css" />
    <link rel="stylesheet" href="assets/vendors/swiper/swiper.min.css" />
    <link rel="stylesheet" href="assets/vendors/icomoon-icons/style.css">
    <link rel="stylesheet" href="assets/vendors/tiny-slider/tiny-slider.min.css" />
    <link rel="stylesheet" href="assets/vendors/reey-font/stylesheet.css" />
    <link rel="stylesheet" href="assets/vendors/owl-carousel/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/vendors/owl-carousel/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/vendors/twentytwenty/twentytwenty.css" />
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.20/dist/lenis.css">

    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/coders-hub.css" />
    <link rel="stylesheet" href="assets/css/coders-hub-responsive.css" />
</head>

<body>

    <div class="preloader">
        <img class="preloader__image" width="120" src="assets/images/brand/icon.png" alt="" />
    </div>

    <!-- /.preloader -->
    <div class="page-wrapper">


    <!-- DEsktop Screen -->

        <header class="main-header main-header--one  clearfix d-lg-block d-none">
            <div class="main-header--one__top clearfix">
                <div class="container">
                    <div class="main-header--one__top-inner clearfix">

                        <div class="main-header--one__top-left">
                            <div class="main-header--one__top-logo">
                                <a href="<?= base_url() ?>"><img src="assets/images/brand/logo-1.png"
                                        class="object-contain" alt="" /></a>
                            </div>
                        </div>

                        <div class="main-header--one__top-right clearfix">
                            <ul class="main-header--one__top-social-link list-unstyled clearfix">
                                <li><a href="#" target="_blank"><i class="fab fa-facebook"></i></a></li>
                                <li><a href="https://www.instagram.com/mr_coders_hub?igsh=Y2gyZ2VtaGRscWN4" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="https://www.linkedin.com/in/mr-coders-hub-b929aa367" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
                            </ul>

                            <div class="main-header--one__top-contact-info clearfix">
                                <ul class="main-header--one__top-contact-info-list list-unstyled">
                                    <li class="main-header--one__top-contact-info-list-item">
                                        <div class="icon">
                                            <span class="icon-phone-call-1"></span>
                                        </div>
                                        <div class="text">
                                            <h6>Call Us</h6>
                                            <p><a href="tel:+917200221411">+91 72002 21411 </a>|<a href="tel:+919360739559"> 93607 39559 </a></p>
                                        </div>
                                    </li>
                                    <li class="main-header--one__top-contact-info-list-item">
                                        <div class="icon">
                                            <span class="icon-message"></span>
                                        </div>
                                        <div class="text">
                                            <h6>Mail Us</h6>
                                            <p><a href="mailto:info@mrcodershub.com">info@mrcodershub.com</a></p>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <div class="main-header-one__bottom clearfix">
                <div class="container">
                    <div class="main-header-one__bottom-inner clearfix">
                        <nav class="main-menu main-menu--1">
                            <div class="main-menu__inner justify-content-center">
                                <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>

                                <div class="left">
                                    <ul class="main-menu__list">
                                        <li class="">
                                            <a href="<?= base_url() ?>">Home</a>
                                        </li>
                                        <li><a href="about.php">About</a></li>
                                        <li class="dropdown">
                                            <a href="#">Courses</a>
                                            <ul>
                                                <li><a href="web-development.php">Web Development</a></li>
                                                
                                                  <li><a href="andriod-application.php">Andriod Application</a></li>
                                                
                                                <li><a href="digital-marketing.php">Digital Marketing</a></li>
                                                <li><a href="core-language.php">Core language (JAVA / PYTHON)</a></li>
                                                <li><a href="graphic-design.php">Graphic Design and Multimedia</a></li>
                                                <li><a href="tally.php">Tally</a></li>
                                                <li><a href="ms-office.php">MS Office</a></li>
                                                <li><a href="embedded-system.php">Embedded System</a></li>
                                                              <li><a href="data-analytics.php">Data Analytics </a></li>
                                            </ul>
                                        </li>
                                        <li><a href="contact.php">Contact</a></li>
                                    </ul>
                                </div>

                                <div class="right d-block">
                                    <div class="main-menu__right">
                                        <div class="main-menu__right-login-register d-none">
                                            <ul class="list-unstyled">
                                                <li><a href="contact.php">Register Now</a></li>
                                            </ul>
                                        </div>
                                        <div class="main-menu__right-cart-search">
                                            <div class="main-menu__right-cart-box d-none">
                                                <a href="#"><span class="icon-shopping-cart"></span></a>
                                            </div>
                                            <div class="main-menu__right-search-box">
                                                <a href="contact.php" class="thm-btn">Register Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </nav>

                    </div>
                </div>
            </div>

        </header>


<style>
    .fa-bars{
        font-size:30px;
        color : #0067a1;
    }
    
    
    
/* Whatsapp */



/* CSS WhatsApp button */
a.btn-wa {
    text-decoration: none;
}

.btn-wa {
    position: fixed;
    top: 70vh;
    left: 75%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #25d366;
    width: 60px;
    height: 60px;
    border-radius: 50px;
    box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px,
        rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;
    cursor: pointer;
    z-index: 1;
    transition: left 2s, width 1s, height 1s;
    z-index: 99999;
}

.fa-whatsapp {
    font-size: 2.5rem;
    color: #fff;
}

.btn-wa:hover {
    width: 65px;
    height: 65px;
}

@media only screen and (width > 426px) {
    .btn-wa {
        left: 85%;
    }
}

@media only screen and (width > 769px) {
    .btn-wa {
        left: 92%;
    }
}

/* end CSS WhatsApp button */
</style>


        <!-- mobile Screen -->


        <header class="main-header main-header--one  clearfix d-lg-none d-block">
            <div class="main-header--one__top clearfix">
                <div class="container-fluid">
                    <div class="main-header--one__top-inner clearfix d-flex justify-content-start text-align-center">



      <!-- Mobile Screen -->

      <div class="main-header-one__bottom clearfix">
                            <div class="container-fluid">
                                <div class="main-header-one__bottom-inner clearfix">
                                    <nav class="main-menu main-menu--1">
                                        <div class="main-menu__inner justify-content-center">
                                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>

                                            <div class="left">
                                                <ul class="main-menu__list">
                                                    <li class="">
                                                        <a href="<?= base_url() ?>">Home</a>
                                                    </li>
                                                    <li><a href="about.php">About</a></li>
                                                    <li class="dropdown">
                                                        <a href="#">Courses</a>
                                                        <ul>
                                                            <li><a href="web-development.php">Web Development</a></li>
                                                            
                                                             <li><a href="andriod-application.php">Andriod Application</a></li>
                                                            
                                                            <li><a href="digital-marketing.php">Digital Marketing</a>
                                                            </li>
                                                            <li><a href="core-language.php">Core language (JAVA /
                                                                    PYTHON)</a></li>
                                                            <li><a href="graphic-design.php">Graphic Design and
                                                                    Multimedia</a></li>
                                                            <li><a href="tally.php">Tally</a></li>
                                                            <li><a href="ms-office.php">MS Office</a></li>
                                                            <li><a href="embedded-system.php">Embedded System</a></li>
                                                              <li><a href="data-analytics.php
">Data Analytics</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="contact.php">Contact</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </nav>

                                </div>
                            </div>
                        </div>




                        <div class="main-header--one__top-left">
                            <div class="main-header--one__top-logo pt-2">
                                <a href="<?= base_url() ?>"><img src="assets/images/brand/logo-1.png"
                                        class="object-contain" alt="" /></a>
                            </div>
                        </div>



                  
                    </div>
                </div>
            </div>



        </header>


        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content">

            </div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->
        
        
           <!-- BTN WHATSAPP -->
        <a href="https://wa.link/dmkp63" class="btn-wa">
            <i class='fab fa-whatsapp'></i>
        </a>
        <!-- END BTN WHATSAPP -->
        
        
