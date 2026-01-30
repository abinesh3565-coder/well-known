<?php include "includes/header.php" ?>

<style>
    .main-slider-one__img {
        display: none !important;
    }

    .why-choose-one__right-img {
        height: 550px;
        width: 670px !important;
    }

    .shape1 {
        display: none !important;
    }

    .shape2 {
        display: none !important;
    }
</style>

<section class="main-slider main-slider-one">
    <div class="swiper-container thm-swiper__slider" data-swiper-options='{"slidesPerView": 1, "loop": true, "effect": "fade", "pagination": {
        "el": "#main-slider-pagination",
        "type": "bullets",
        "clickable": true
        },
        "navigation": {
        "nextEl": "#main-slider__swiper-button-next",
        "prevEl": "#main-slider__swiper-button-prev"
        },
        "autoplay": {
        "delay": 7000
        }
        }'>

        <div class="swiper-wrapper">
            <!--Start Single Swiper Slide-->
            <div class="swiper-slide">
                <div class="shape1"><img src="assets/images/shapes/slider-v1-shape1.png" alt="" /></div>
                <div class="shape2"><img src="assets/images/shapes/slider-v1-shape2.png" alt="" /></div>
                <div class="image-layer" style="background-image: url(assets/images/main-slider/slide-1.jpg);">
                </div>
                <!-- /.image-layer -->
                <div class="container">
                    <div class="main-slider__content">
                        <div class="main-slider__content-icon-one">
                            <span class="icon-lamp"></span>
                        </div>
                        <div class="main-slider__content-icon-two">
                            <span class="icon-human-resources"></span>
                        </div>
                        <div class="main-slider-one__round-box">
                            <div class="main-slider-one__round-box-inner">
                                <p>Professional <br>teachers</p>
                                <div class="icon">
                                    <i class="fas fa-sort-up"></i>
                                </div>
                            </div>
                        </div>
                        <div class="main-slider__content-tagline">
                            <h2>Ready to learn?</h2>
                        </div>
                        <h2 class="main-slider__content-title">Learn new <br>things daily</h2>
                        <p class="main-slider__content-text">Get free access to 6800+ different courses from
                            <br> 680 professional teachers
                        </p>
                        <div class="main-slider__content-btn">
                            <a href="#courses" class="thm-btn">Discover more</a>
                        </div>
                        <div class="main-slider-one__img">
                            <img src="assets/images/main-slider/slide-1-v1.png" alt="" />
                        </div>
                    </div>
                </div>
            </div>
            <!--End Single Swiper Slide-->

            <!--Start Single Swiper Slide-->
            <div class="swiper-slide">
                <div class="shape1"><img src="assets/images/shapes/slider-v1-shape1.png" alt="" /></div>
                <div class="shape2"><img src="assets/images/shapes/slider-v1-shape2.png" alt="" /></div>
                <div class="image-layer" style="background-image: url(assets/images/main-slider/slide-2.jpg);">
                </div>
                <!-- /.image-layer -->
                <div class="container">
                    <div class="main-slider__content">
                        <div class="main-slider__content-icon-one">
                            <span class="icon-lamp"></span>
                        </div>
                        <div class="main-slider__content-icon-two">
                            <span class="icon-human-resources"></span>
                        </div>
                        <div class="main-slider-one__round-box">
                            <div class="main-slider-one__round-box-inner">
                                <p>Professional <br>teachers</p>
                                <div class="icon">
                                    <i class="fas fa-sort-up"></i>
                                </div>
                            </div>
                        </div>
                        <div class="main-slider__content-tagline">
                            <h2>Ready to learn?</h2>
                        </div>
                        <h2 class="main-slider__content-title">Learn new <br>things daily</h2>
                        <p class="main-slider__content-text">Get free access to 6800+ different courses from
                            <br> 680 professional teachers
                        </p>
                        <div class="main-slider__content-btn">
                            <a href="#courses" class="thm-btn">Discover more</a>
                        </div>
                        <div class="main-slider-one__img">
                            <img src="assets/images/main-slider/slide-2.jpg" alt="" />
                        </div>
                    </div>
                </div>
            </div>
            <!--End Single Swiper Slide-->

            <!--Start Single Swiper Slide-->
            <div class="swiper-slide">
                <div class="shape1"><img src="assets/images/shapes/slider-v1-shape1.png" alt="" /></div>
                <div class="shape2"><img src="assets/images/shapes/slider-v1-shape2.png" alt="" /></div>
                <div class="image-layer" style="background-image: url(assets/images/main-slider/slide-3.jpg);">
                </div>
                <!-- /.image-layer -->
                <div class="container">
                    <div class="main-slider__content">
                        <div class="main-slider__content-icon-one">
                            <span class="icon-lamp"></span>
                        </div>
                        <div class="main-slider__content-icon-two">
                            <span class="icon-human-resources"></span>
                        </div>
                        <div class="main-slider-one__round-box">
                            <div class="main-slider-one__round-box-inner">
                                <p>Professional <br>teachers</p>
                                <div class="icon">
                                    <i class="fas fa-sort-up"></i>
                                </div>
                            </div>
                        </div>
                        <div class="main-slider__content-tagline">
                            <h2>Ready to learn?</h2>
                        </div>
                        <h2 class="main-slider__content-title">Learn new <br>things daily</h2>
                        <p class="main-slider__content-text">Get free access to 6800+ different courses from
                            <br> 680 professional teachers
                        </p>
                        <div class="main-slider__content-btn">
                            <a href="#" class="thm-btn">Discover more</a>
                        </div>
                        <div class="main-slider-one__img">
                            <img src="assets/images/main-slider/slide-3.jpg" alt="" />
                        </div>
                    </div>
                </div>
            </div>
            <!--End Single Swiper Slide-->
        </div>

        <!-- If we need navigation buttons -->
        <div class="swiper-pagination" id="main-slider-pagination"></div>
        <div class="main-slider__nav">
            <div class="swiper-button-prev" id="main-slider__swiper-button-next">
                <span class="icon-left"></span>
            </div>
            <div class="swiper-button-next" id="main-slider__swiper-button-prev">
                <span class="icon-right"></span>
            </div>
        </div>

    </div>
</section>








<!--Features One Start-->
<section class="features-one">
    <div class="container">
        <div class="row">
            <!--Start Single Features One-->
            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="features-one__single">
                    <div class="features-one__single-icon">
                        <span class="icon-empowerment"></span>
                    </div>
                    <div class="features-one__single-text">
                        <h4><a href="#">Learn Skills</a></h4>
                        <p>with unlimited courses</p>
                    </div>
                </div>
            </div>
            <!--End Single Features One-->

            <!--Start Single Features One-->
            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="features-one__single">
                    <div class="features-one__single-icon">
                        <span class="icon-human-resources-1"></span>
                    </div>
                    <div class="features-one__single-text">
                        <h4><a href="#">Expert Teachers</a></h4>
                        <p>best & highly qualified</p>
                    </div>
                </div>
            </div>
            <!--End Single Features One-->

            <!--Start Single Features One-->
            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                <div class="features-one__single">
                    <div class="features-one__single-icon">
                        <span class="icon-recruitment"></span>
                    </div>
                    <div class="features-one__single-text">
                        <h4><a href="#">Certificates</a></h4>
                        <p>value all over the world</p>
                    </div>
                </div>
            </div>
            <!--End Single Features One-->
        </div>
    </div>
</section>
<!--Features One End-->


<style>
    .about-one__left-img1,
    .about-one__left-img2 {
        position: relative;
        width: 330px;
        height: 550px;
        overflow: hidden;
    }

    .courses-one__single-content-overlay-img {
        display: none !important;
    }

    .courses-one__single-content-name {
        display: none !important;
    }

    .courses-one__single-content-price {
        display: none !important;
    }

    .courses-one__single-img {
        height: 210px !important;
        position: relative;
    }
</style>

<!--About One Start-->
<section class="about-one clearfix">
    <div class="container">
        <div class="row">
            <!-- Start About One Left-->
            <div class="col-xl-6 mb-5">
                <div class="about-one__left">
                    <ul class="about-one__left-img-box list-unstyled clearfix">
                        <li class="about-one__left-single">
                            <div class="about-one__left-img1">
                                <img src="assets/images/about/about-1.jpg" class="object-cover" alt="" />
                            </div>
                        </li>
                        <li class="about-one__left-single">
                            <div class="about-one__left-img2">
                                <img src="assets/images/about/about-2.jpg" class="object-cover" alt="" />
                            </div>
                        </li>
                    </ul>
                    <div class="about-one__left-overlay">
                        <div class="icon">
                            <span class="icon-relationship"></span>
                        </div>
                        <div class="title">
                            <h6>Trusted by<br><span class="odometer" data-count="300">00</span> students</h6>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End About One Left-->


            <!-- Start About One Right-->
            <div class="col-xl-6">
                <div class="about-one__right">
                    <div class="section-title">
                        <span class="section-title__tagline">About MR Coders Hub</span>
                        <h2 class="section-title__title">Empowering Future Developers with<br>Cutting-Edge Training in Avadi!</h2>
                    </div>
                    <div class="about-one__right-inner">
                        <p class="about-one__right-text">MR Coders Hub is a startup in Avadi focused on training and skill development. We offer courses in web development, programming, and more. Our goal is to empower learners with industry-ready skills.</p>

                        <ul class="about-one__right-list list-unstyled">
                            <li class="about-one__right-list-item">
                                <div class="icon">
                                    <span class="icon-confirmation"></span>
                                </div>
                                <div class="text">
                                    <p>Gain access to a wide range of industry-focused courses</p>
                                </div>
                            </li>

                            <li class="about-one__right-list-item">
                                <div class="icon">
                                    <span class="icon-confirmation"></span>
                                </div>
                                <div class="text">
                                    <p>Learn diverse topics from expert instructors</p>
                                </div>
                            </li>

                            <li class="about-one__right-list-item">
                                <div class="icon">
                                    <span class="icon-confirmation"></span>
                                </div>
                                <div class="text">
                                    <p>Connect with highly qualified trainers for personalized guidance</p>
                                </div>
                            </li>
                        </ul>

                        <div class="about-one__btn">
                            <a href="about.php" class="thm-btn">view all courses</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End About One Right-->
        </div>
    </div>
</section>
<!--About One End-->


<!--Courses One Start-->
<section class="courses-one" id="courses">
    <div class="container">
        <div class="section-title text-center">
            <span class="section-title__tagline">Checkout New List</span>
            <h2 class="section-title__title">Explore Courses</h2>
        </div>
        <div class="row">
            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/career-guidance.jpeg" class="object-cover" alt="" />
                        <div class="overlay-text">
                            <p>Free</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img1.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">Kevin Martin</h6>
                        <h4 class="courses-one__single-content-title"><a href="career-guidance.php">Career Guidance</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(120+)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">FREE</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>1 Lesson</li>
                            <li>2 Hours</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInLeft" data-wow-delay="100ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/web-dev.webp" class="object-cover" alt="" />
                        <div class="overlay-text">
                            <p>featured</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img2.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">Christine Eve</h6>
                        <h4 class="courses-one__single-content-title"><a href="web-development.php">Web Development</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>100+ Lessons</li>
                            <li>50 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->
            
            
            
            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/andriod.jpg" class="object-cover" alt="" />
                        <div class="overlay-text">
                            <p>Featured</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/courses/andriod.jpg" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">David Cooper</h6>
                        <h4 class="courses-one__single-content-title"><a href="andriod-application.php">Android Application</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>100+ Lessons</li>
                            <li>50 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->
            
            

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/digi-marketing.webp" class="object-cover" alt="" />
                        <div class="overlay-text">
                            <p>Featured</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img3.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">David Cooper</h6>
                        <h4 class="courses-one__single-content-title"><a href="digital-marketing.php">Digital Marketing</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>100+ Lessons</li>
                            <li>50 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/core-lang.jpeg" class="object-cover" alt="" />
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img4.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">Sarah Albert</h6>
                        <h4 class="courses-one__single-content-title"><a href="core-language.php">Core Languages</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>100+ Lessons</li>
                            <li>48 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/graphic-design.jpeg" class="object-cover" alt="" />
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img5.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">Sarah Albert</h6>
                        <h4 class="courses-one__single-content-title"><a href="graphic-design.php">Graphics Design</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>60+ Lessons</li>
                            <li>30 Hours</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInLeft" data-wow-delay="100ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/tally.png" alt="" />
                        <div class="overlay-text">
                            <p>Featured</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img6.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">Kevin Martin</h6>
                        <h4 class="courses-one__single-content-title"><a href="tally.php">Tally</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>80+ Lessons</li>
                            <li>60 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/ms-office.jpg" alt="" />
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img7.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">Christine Eve</h6>
                        <h4 class="courses-one__single-content-title"><a href="ms-office.php">MS Office</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>40+ Lessons</li>
                            <li>40 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Single Courses One-->

            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/embbeded-sys.jpg" class="object-cover" alt="" />
                        <div class="overlay-text">
                            <p>featured</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img8.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">David Cooper</h6>
                        <h4 class="courses-one__single-content-title"><a href="embedded-system.php">Embedded System</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>2 Lessons</li>
                            <li>10 Hours</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                    
                    
    
                    
                   
                </div>
            </div>
            <!--End Single Courses One-->
            
            
            
            
            
            
            
            
            <!--Start Single Courses One-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="courses-one__single wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1000ms">
                    <div class="courses-one__single-img">
                        <img src="assets/images/courses/data-analystics.jpg" class="object-cover" alt="" />
                        <div class="overlay-text">
                            <p>featured</p>
                        </div>
                    </div>
                    <div class="courses-one__single-content">
                        <div class="courses-one__single-content-overlay-img">
                            <img src="assets/images/resources/courses-v1-overlay-img8.png" alt="" />
                        </div>
                        <h6 class="courses-one__single-content-name">David Cooper</h6>
                        <h4 class="courses-one__single-content-title"><a href="data-analytics.php
">Data Analystics</a></h4>
                        <div class="courses-one__single-content-review-box">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                                <li><i class="fa fa-star"></i></li>
                            </ul>
                            <div class="rateing-box">
                                <span>(4)</span>
                            </div>
                        </div>
                        <p class="courses-one__single-content-price">Rs. 30.00</p>
                        <ul class="courses-one__single-content-courses-info list-unstyled">
                            <li>50+ Class</li>
                            <li>60 Days</li>
                            <li>Beginner</li>
                        </ul>
                    </div>
                    
                    
    
                    
                   
                </div>
            </div>
            <!--End Single Courses One-->
        </div>
    </div>
</section>
<!--Courses One End-->



<!--Registration One Start-->
<section class="registration-one jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%">
    <div class="registration-one__bg" style="background-image: url(assets/images/backgrounds/register-bg.jpg);">
    </div>
    <div class="container">
        <div class="row">
            <!--Start Registration One Left-->
            <div class="col-xl-7 col-lg-7">
                <div class="registration-one__left">
                    <div class="section-title">
                        <span class="section-title__tagline">Get Free Registration</span>
                        <h2 class="section-title__title">Register Now<br> Our Team Will Contact You Soon for <span
                                class="odometer" data-count="20">00</span> <br>Exclusive Courses</h2>
                    </div>

                    <p class="registration-one__left-text">MR Coders Hub, a dynamic new startup in Avadi, is revolutionizing the way you learn technology. We provide expert-led courses in Web Development, Programming Languages, Tally, MS Office, and more to help you stay ahead in the digital world.</p>

                    <div class="registration-one__left-transform-box">
                        <div class="registration-one__left-transform-box-icon">
                            <span class="icon-online-course"></span>
                        </div>
                        <div class="registration-one__left-transform-box-text">
                            <h3><a href="!#">Empowering Your Tech Journey</a></h3>
                            <p>Discover creative projects limited editions of 100 <br>from artists, designers,
                                and more.</p>
                        </div>
                    </div>

                </div>
            </div>
            <!--End Registration One Left-->

            <!--Start Registration One Right-->
            <div class="col-xl-5 col-lg-5">
                <div class="registration-one__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="registration-one__right-form">
                        <div class="title-box">
                            <h4>Fill your Registration</h4>
                        </div>
                        <div class="form-box">
                            <form method="post" class="contact-form-validated" action="mailer.php">
                                <div class="form-group">
                                    <input type="text" name="name" placeholder="Your Name" required="">
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Email Address" required="">
                                </div>
                                <div class="form-group">
                                    <input type="text" name="subject" placeholder="Subject" required="">
                                </div>
                                <div class="form-group">
                                    <select name="course" id="course" required>
                                        <option value="Career Guidance">Career Guidance</option>
                                        <option value="Web Development">Web Development</option>
                                        <option value="Programmin Languages">Programming Languages</option>
                                        <option value="MS Office">MS Office</option>
                                        <option value="Tally">Tally</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="phone" placeholder="Phone" required="">
                                </div>
                                <div class="form-group">
                                    <textarea placeholder="Comment" name="message"></textarea>
                                </div>
                                <button class="registration-one__right-form-btn" type="submit" name="submit-form">
                                    <span class="thm-btn">apply for it</span>
                                </button>
                            </form>

                            <div class="result"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Registration One Right-->
        </div>
    </div>
</section>
<!--Registration One End-->



<!--Testimonials One Start-->
<section class="testimonials-one clearfix d-none">
    <div class="auto-container">
        <div class="section-title text-center">
            <span class="section-title__tagline">Our Testimonials</span>
            <h2 class="section-title__title">What They Say?</h2>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="testimonials-one__wrapper">
                    <div class="testimonials-one__pattern"><img
                            src="assets/images/pattern/testimonials-one-left-pattern.png" alt="" /></div>
                    <div class="shape1"><img src="assets/images/shapes/thm-shape3.png" alt="" /></div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="testimonials-one__carousel owl-carousel owl-theme owl-dot-type1">
                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="0ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img1.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>Kevin Martin</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->

                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="100ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img2.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>Christine Eve</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->

                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="200ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img3.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>David Cooper</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->
                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="0ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img1.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>Kevin Martin</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->
                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="100ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img2.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>Christine Eve</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->
                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="200ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img3.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>David Cooper</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->
                                <!--Start Single Testimonials One -->
                                <div class="testimonials-one__single wow fadeInUp" data-wow-delay="0ms"
                                    data-wow-duration="1500ms">
                                    <div class="testimonials-one__single-inner">
                                        <h4 class="testimonials-one__single-title">Amazing Courses</h4>
                                        <p class="testimonials-one__single-text">Lorem ipsum is simply free text
                                            dolor sit amet, consectetur notted adipisicing elit sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua.</p>
                                        <div class="testimonials-one__single-client-info">
                                            <div class="testimonials-one__single-client-info-img">
                                                <img src="assets/images/testimonial/testimonials-v1-client-info-img1.png"
                                                    alt="" />
                                            </div>
                                            <div class="testimonials-one__single-client-info-text">
                                                <h5>Kevin Martin</h5>
                                                <p>Developer</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Single Testimonials One -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Testimonials One End-->


<!--Company Logos One Start-->
<section class="company-logos-one d-none">
    <div class="container">
        <div class="company-logos-one__title text-center">
            <h6>Who Will You Learn With?</h6>
        </div>
        <div class="thm-swiper__slider swiper-container" data-swiper-options='{"spaceBetween": 100, "slidesPerView": 5, "autoplay": { "delay": 5000 }, "breakpoints": {
                "0": {
                    "spaceBetween": 30,
                    "slidesPerView": 2
                },
                "375": {
                    "spaceBetween": 30,
                    "slidesPerView": 2
                },
                "575": {
                    "spaceBetween": 30,
                    "slidesPerView": 3
                },
                "767": {
                    "spaceBetween": 50,
                    "slidesPerView": 4
                },
                "991": {
                    "spaceBetween": 50,
                    "slidesPerView": 5
                },
                "1199": {
                    "spaceBetween": 100,
                    "slidesPerView": 5
                }
            }}'>
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
                <div class="swiper-slide">
                    <img src="assets/images/resources/Company-Logos-v1-logo1.png" alt="">
                </div><!-- /.swiper-slide -->
            </div>
        </div>
    </div>
</section>
<!--Company Logos One End-->


<!--Why Choose One Start-->
<section class="why-choose-one">
    <div class="container">
        <div class="row">
            <!--Start Why Choose One Left-->
            <div class="col-xl-6 col-lg-6">
                <div class="why-choose-one__left">
                    <div class="section-title">
                        <span class="section-title__tagline">Why Choose Us?</span>
                        <h2 class="section-title__title">Benefits of Learning <br>from MR CODERS HUB</h2>
                    </div>
                    <p class="why-choose-one__left-text">We provide industry-relevant courses with hands-on training to help you master in-demand skills. Learn from experts and kickstart your career with real-world projects.</p>
                    <div class="why-choose-one__left-learning-box">
                        <div class="icon">
                            <span class="icon-professor"></span>
                        </div>
                        <div class="text">
                            <h4>Start learning from our experts and <br>enhance your skills</h4>
                        </div>
                    </div>
                    <div class="why-choose-one__left-list">
                        <ul class="list-unstyled">
                            <li class="why-choose-one__left-list-single">
                                <div class="icon">
                                    <span class="icon-confirmation"></span>
                                </div>
                                <div class="text">
                                    <p>Learn from industry experts with real-world experience.</p>
                                </div>
                            </li>

                            <li class="why-choose-one__left-list-single">
                                <div class="icon">
                                    <span class="icon-confirmation"></span>
                                </div>
                                <div class="text">
                                    <p>Hands-on training to enhance your practical skills.</p>
                                </div>
                            </li>

                            <li class="why-choose-one__left-list-single">
                                <div class="icon">
                                    <span class="icon-confirmation"></span>
                                </div>
                                <div class="text">
                                    <p>Stay ahead with the latest tech courses and tools.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Why Choose One Left-->

            <!--Start Why Choose One Right-->
            <div class="col-xl-6 col-lg-6">
                <div class="why-choose-one__right wow slideInRight animated clearfix" data-wow-delay="0ms"
                    data-wow-duration="1500ms">
                    <div class="why-choose-one__right-img clearfix">
                        <img src="assets/images/about/why-choose.jpg" class="object-cover" alt="" />
                        <div class="why-choose-one__right-img-overlay">
                            <p>We’re the best institution</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Why Choose One Right-->

        </div>
    </div>
</section>
<!--Why Choose One End-->



<!--Blog One Start-->
<section class="blog-one d-none">
    <div class="container">
        <div class="section-title text-center">
            <span class="section-title__tagline">Directly from the Blog</span>
            <h2 class="section-title__title">Latest Articles</h2>
        </div>
        <div class="row">
            <!--Start Single Blog One-->
            <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="assets/images/blog/blog-v1-img1.jpg" alt="" />
                    </div>
                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-overlay-mata-info">
                            <ul class="list-unstyled">
                                <li><a href="#"><span class="icon-clock"></span>20 June</a></li>
                                <li><a href="#"><span class="icon-user"></span>Admin </a></li>
                                <li><a href="#"><span class="icon-chat"></span> Comments</a></li>
                            </ul>
                        </div>
                        <h2 class="blog-one__single-content-title"><a href="news-details.html">Helping Answers
                                Stand out in Discussions</a></h2>
                        <p class="blog-one__single-content-text">Lorem ipsum is simply free text on used by
                            copytyping refreshing the whole area.</p>
                    </div>
                </div>
            </div>
            <!--End Single Blog One-->

            <!--Start Single Blog One-->
            <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="assets/images/blog/blog-v1-img2.jpg" alt="" />
                    </div>
                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-overlay-mata-info">
                            <ul class="list-unstyled">
                                <li><a href="#"><span class="icon-clock"></span>20 June</a></li>
                                <li><a href="#"><span class="icon-user"></span>Admin </a></li>
                                <li><a href="#"><span class="icon-chat"></span> Comments</a></li>
                            </ul>
                        </div>
                        <h2 class="blog-one__single-content-title"><a href="news-details.html">Helping Answers
                                Stand out in Discussions</a></h2>
                        <p class="blog-one__single-content-text">Lorem ipsum is simply free text on used by
                            copytyping refreshing the whole area.</p>
                    </div>
                </div>
            </div>
            <!--End Single Blog One-->

            <!--Start Single Blog One-->
            <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="assets/images/blog/blog-v1-img3.jpg" alt="" />
                    </div>
                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-overlay-mata-info">
                            <ul class="list-unstyled">
                                <li><a href="#"><span class="icon-clock"></span>20 June</a></li>
                                <li><a href="#"><span class="icon-user"></span>Admin </a></li>
                                <li><a href="#"><span class="icon-chat"></span> Comments</a></li>
                            </ul>
                        </div>
                        <h2 class="blog-one__single-content-title"><a href="news-details.html">Helping Answers
                                Stand out in Discussions</a></h2>
                        <p class="blog-one__single-content-text">Lorem ipsum is simply free text on used by
                            copytyping refreshing the whole area.</p>
                    </div>
                </div>
            </div>
            <!--End Single Blog One-->
        </div>
    </div>
</section>
<!--Blog One End-->

<!--Start Newsletter One-->
<section class="newsletter-one">
    <div class="container">
        <div class="row">
            <!--Start Newsletter One Left-->
            <div class="col-xl-6 col-lg-6">
                <div class="newsletter-one__left">
                    <div class="section-title">
                        <h2 class="section-title__title">Subscribe to Our <br>Newsletter to Get Daily
                            <br>Content!
                        </h2>
                    </div>
                </div>
            </div>
            <!--End Newsletter One Left-->

            <!--Start Newsletter One Right-->
            <div class="col-xl-6 col-lg-6">
                <div class="newsletter-one__right">
                    <div class="shape1 zoom-fade"><img src="assets/images/shapes/thm-shape2.png" alt="" /></div>
                    <div class="shape2 wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms"><img
                            src="assets/images/shapes/thm-shape3.png" alt="" /></div>
                    <div class="newsletter-form wow slideInDown" data-wow-delay="100ms" data-wow-duration="1500ms">
                        <form action="#">
                            <input type="text" name="email" placeholder="Enter your email">
                            <button type="submit"><span class="icon-paper-plane"></span></button>
                        </form>
                        <div class="newsletter-one__right-checkbox">
                            <input type="checkbox" name="agree " id="agree" checked>
                            <label for="agree"><span></span>I agree to all terms and policies of the
                                company</label>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Newsletter One Right-->
        </div>
    </div>
</section>
<!--End Newsletter One-->

<?php include "includes/footer.php" ?>