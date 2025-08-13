<!doctype html>
<html class="no-js" lang="zxx">


<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dripicons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

</head>

<body>
    @include('incs.header')
    <!-- main-area -->
    <main>

        <!-- search-popup -->
        <div class="modal fade bs-example-modal-lg search-bg popup1" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content search-popup">
                    <div class="text-center">
                        <a href="#" class="close2" data-dismiss="modal" aria-label="Close">× close</a>
                    </div>
                    <div class="row search-outer">
                        <div class="col-md-11"><input type="text" placeholder="Search for products..." /></div>
                        <div class="col-md-1 text-right"><a href="#"><i class="fa fa-search"
                                    aria-hidden="true"></i></a></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /search-popup -->
        <!-- slider-area -->
        <section id="home" class="slider-area fix p-relative">

            <div class="slider-active" style="background: #00173c;">
                <div class="single-slider slider-bg d-flex align-items-center"
                    style="background-image: url(img/slider/slider_bg.png); background-size: cover;">
                    <div class="container">
                        <div class="row justify-content-center align-items-center">

                            <div class="col-lg-6 col-md-6">
                                <div class="slider-content s-slider-content mt-20">
                                    <h5 data-animation="fadeInUp" data-delay=".4s">Advanced Dermatology & Aesthetic
                                        Care</h5>
                                    <h2 data-animation="fadeInUp" data-delay=".4s">Healthy, Radiant<br>Skin You
                                        Deserve</h2>
                                    <p data-animation="fadeInUp" data-delay=".6s">
                                        At Prima Derma Center, we combine medical expertise with modern technology
                                        to help you achieve clear, youthful, and glowing skin.
                                    </p>

                                    <div class="slider-btn mt-30">
                                        <a href="services.html" class="btn ss-btn mr-15">Explore Services</a>
                                        <a href="contact.html" class="btn ss-btn active">Book Appointment</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 p-relative">
                                <!-- You can add an image or illustration here -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>



        </section>
        <!-- slider-area-end -->
        <!-- feature-area -->
        <section class="feature-area p-relative fix">
            <div class="containe-fluid">
                <div class="row">

                    <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="feature-box">
                    <div class="text">
                        <h5>Advanced Skin Care</h5>
                        <h3>Personalized Treatments for Radiant, Healthy Skin</h3>
                        <a href="{{ url('services/skin-treatments') }}">Start Now</a>
                    </div>
                    <img src="{{ asset('img/features/banner-01.png') }}" alt="Advanced Skin Care">
                </div>
            </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="feature-box">
                    <div class="text">
                        <h5>Men’s Grooming & Care</h5>
                        <h3>Professional Solutions for Clearer, Confident Skin</h3>
                        <a href="{{ url('services/mens-care') }}">Start Now</a>
                    </div>
                    <img src="{{ asset('img/features/banner-02.png') }}" alt="Men’s Grooming & Care">
                </div>
            </div>
                  <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="feature-box">
                    <div class="text">
                        <h5>Couples & Bridal Packages</h5>
                        <h3>Luxury Skin Care for Your Special Moments</h3>
                        <a href="{{ url('services/bridal-couples-packages') }}">Start Now</a>
                    </div>
                    <img src="{{ asset('img/features/banner-03.png') }}" alt="Couples & Bridal Packages">
                </div>
            </div>

                </div>
            </div>
        </section>
        <!-- feature-area-end -->

<!-- about-area -->
<section class="about-area about-p pt-120 pb-120 p-relative fix"
    style="background: url('{{ asset('img/bg/about-bg.png') }}'); background-size: contain; background-position: center center; background-repeat: no-repeat;">
    <div class="container">
        <div class="row justify-content-center align-items-center">

            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="s-about-img p-relative wow fadeInLeft animated" data-animation="fadeInLeft" data-delay=".4s">
                    <img src="{{ asset('img/features/about_img.png') }}" alt="Prima Derma Centre About Us">
                    <div class="about-text second-about">
                        <span>15</span>
                        <p>Years of Expertise</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="about-content s-about-content wow fadeInRight animated" data-animation="fadeInRight" data-delay=".4s">
                    <div class="about-title second-title pb-25">
                        <h5>About Us</h5>
                        <h2>Your Trusted Partner in Skin Health & Beauty</h2>
                    </div>
                    <p>At Prima Derma Centre, we combine 15 years of dermatological expertise with advanced skin care technology to deliver safe, effective, and personalised treatments. Our commitment is to help you achieve healthy, radiant skin through scientifically proven solutions.</p>
                    <p>From clinical facials to acne management, anti-ageing therapies, and specialised treatments for all skin types, we create customised care plans tailored to your unique needs. Our team of certified professionals ensures you receive the highest standard of service in a comfortable and welcoming environment.</p>
                    <div class="slider-btn mt-20">
                        <a href="{{ url('about') }}" class="btn ss-btn smoth-scroll">Explore More</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- about-area-end -->


        <!-- service-details2-area -->
        <section id="service-details2" class="service-details-two pb-105 p-relative"
            style="background: url(img/bg/services-bg.png); background-size: contain; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="section-title center-align mb-50 text-center">
                            <h5>Our Services</h5>
                            <h2>
                                What We Provide
                            </h2>

                        </div>

                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="about-content s-about-content">

                            <ul class="sr-tw-ul ">
                                <li>
                                    <div class="icon-right"><img src="img/icon/fe-icon01.png" alt="icon01"></div>
                                    <div class="text">
                                        <h4><a href="single-service.html">Facials</a></h4>
                                        <p>Cras id aliquam leo. Vestibulum laoreet, mi sit amet tristique tincidunt nec
                                            laoreet.</p>
                                    </div>

                                </li>
                                <li>
                                    <div class="icon-right"><img src="img/icon/fe-icon05.png" alt="icon01"></div>
                                    <div class="text">
                                        <h4><a href="single-service.html">Mineral Baths</a></h4>
                                        <p>Aenean eleifend turpis tellus, nec laoreet metus elementum ac.</p>
                                    </div>

                                </li>
                                <li>
                                    <div class="icon-right"><img src="img/icon/fe-icon07.png" alt="icon01"></div>
                                    <div class="text">
                                        <h4><a href="single-service.html">Massage</a></h4>
                                        <p>Aenean eleifend turpis tellus, nec laoreet metus elementum ac.</p>
                                    </div>

                                </li>


                            </ul>


                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 text-center d-none d-lg-block">
                        <div class="sd-img">
                            <img src="img/features/services-img-details2.png" alt="img">
                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="about-content s-about-content">

                            <ul class="sr-tw-ul sr-thr-ul">
                                <li>
                                    <div class="icon"><img src="img/icon/fe-icon04.png" alt="icon01"></div>
                                    <div class="text pt-10">
                                        <h4><a href="single-service.html">Body Treatments</a></h4>
                                        <p>Aenean eleifend turpis tellus, nec laoreet metus elementum ac.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon"><img src="img/icon/fe-icon06.png" alt="icon01"></div>
                                    <div class="text pt-10">
                                        <h4><a href="single-service.html">Waxing</a></h4>
                                        <p>Aenean eleifend turpis tellus, nec laoreet metus elementum ac.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon"><img src="img/icon/fe-icon08.png" alt="icon01"></div>
                                    <div class="text pt-10">
                                        <h4><a href="single-service.html">Geothermal Spa</a></h4>
                                        <p>Aenean eleifend turpis tellus, nec laoreet metus elementum ac.</p>
                                    </div>
                                </li>

                            </ul>


                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- service-details2-area-end -->


        <!-- booking-area -->
        <section id="booking" class="booking-area p-relative pt-120 pb-120"
            style="background: url(img/bg/ap-bg.png); background-size: cover; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">

                        <div class="contact-bg">
                            <div class="section-title center-align">
                                <h5>Get In Touch</h5>
                                <h2>
                                    Get Appointment
                                </h2>
                                <p>Aenean ut enim vel lectus rutrum sodales. Aliquam consequat augue eget enim
                                    convallis, at maximus libero ullamcorper. Cras sit amet placerat nisi.</p>
                            </div>
                            <form action="https://htmldemo.zcubethemes.com/fallspa/mail.php" method="post"
                                class="contact-form mt-30">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="contact-field p-relative c-name mb-20">
                                            <input type="text" id="firstn" name="firstn"
                                                placeholder="First Name" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="contact-field p-relative c-subject mb-20">
                                            <input type="text" id="email" name="email" placeholder="Eamil"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="contact-field p-relative c-subject mb-20">
                                            <select class="custom-select" id="inputGroupSelect04"
                                                aria-label="Example select with button addon">
                                                <option selected>Select Department...</option>
                                                <option value="1">One</option>
                                                <option value="2">Two</option>
                                                <option value="3">Three</option>
                                            </select>
                                            <i class="far fa-angle-down"></i>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="contact-field p-relative c-subject mb-20">
                                            <input type="date" id="subject" name="subject"
                                                placeholder="Subject">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contact-field p-relative c-message mb-30">
                                            <textarea name="message" id="message" cols="30" rows="10" placeholder="Write comments"></textarea>
                                        </div>
                                        <div class="slider-btn">
                                            <button class="btn ss-btn" data-animation="fadeInRight"
                                                data-delay=".8s"><span>Submit Now</span></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="opening-time">
                            <div class="open-img">
                                <img src="img/bg/open-box-img.png" alt="icon01">
                            </div>
                            <h3>Opening Hours</h3>
                            <div class="text">
                                <div class="left-text">Monday to Friday:</div>
                                <div class="right-text">09:00 am – 10:00 pm</div>
                            </div>
                            <div class="text">
                                <div class="left-text">Saturday:</div>
                                <div class="right-text">09:00 am – 08:00 pm</div>
                            </div>
                            <div class="text">
                                <div class="left-text">Sunday:</div>
                                <div class="right-text">09:00 am – 05:00 pm</div>
                            </div>
                            <div class="discount">Check out seasonal discounts for best offers.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- booking-area-end -->

        <!-- editor-choice -->
        <section id="editor-choice" class="product-slider pt-120 pb-90 fix"
            style="background: url(img/bg/product-bg.png); background-size: contain; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title center-align mb-50 text-center">
                            <h5>Our Products</h5>
                            <h2>
                                Best For Skin Care
                            </h2>

                        </div>

                    </div>

                </div>
                <div class="row home-blog-active">
                    <div class="col-lg-4 col-md-12">

                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="shop-details.html"><img src="img/shop/img1.jpg" alt=""></a>
                                <div class="product-action text-center">

                                    <a href="shop-details.html">Add Cart</a>

                                </div>
                            </div>
                            <div class="product__content pt-30">

                                <h4 class="pro-title"><a href="shop-details.html">Balancing Gel</a></h4>
                                <div class="price">
                                    <span class="old-price">$20</span>
                                    <span>$15</span>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-lg-4 col-md-12">

                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="shop-details.html"><img src="img/shop/img2.jpg" alt=""></a>
                                <div class="product-action text-center">

                                    <a href="shop-details.html">Add Cart</a>

                                </div>
                            </div>
                            <div class="product__content pt-30">

                                <h4 class="pro-title"><a href="shop-details.html">Beauty Cream</a></h4>
                                <div class="price">
                                    <span class="old-price">$20</span>
                                    <span>$15</span>
                                </div>
                            </div>
                        </div>



                    </div>
                    <div class="col-lg-4 col-md-12">

                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="shop-details.html"><img src="img/shop/img3.jpg" alt=""></a>
                                <div class="product-action text-center">

                                    <a href="shop-details.html">Add Cart</a>

                                </div>
                            </div>
                            <div class="product__content pt-30">

                                <h4 class="pro-title"><a href="shop-details.html">Dry Skin</a></h4>
                                <div class="price">
                                    <span class="old-price">$20</span>
                                    <span>$15</span>
                                </div>
                            </div>
                        </div>



                    </div>
                    <div class="col-lg-4 col-md-12">

                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="shop-details.html"><img src="img/shop/img4.jpg" alt=""></a>
                                <div class="product-action text-center">

                                    <a href="shop-details.html">Add Cart</a>

                                </div>
                            </div>
                            <div class="product__content pt-30">

                                <h4 class="pro-title"><a href="shop-details.html">Fairness Cream</a></h4>
                                <div class="price">
                                    <span class="old-price">$20</span>
                                    <span>$15</span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-4 col-md-12">

                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="shop-details.html"><img src="img/shop/img5.jpg" alt=""></a>
                                <div class="product-action text-center">

                                    <a href="shop-details.html">Add Cart</a>

                                </div>
                            </div>
                            <div class="product__content pt-30">

                                <h4 class="pro-title"><a href="shop-details.html">Agrofarm Onion</a></h4>
                                <div class="price">
                                    <span class="old-price">$20</span>
                                    <span>$15</span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-4 col-md-12">

                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="shop-details.html"><img src="img/shop/img6.jpg" alt=""></a>
                                <div class="product-action text-center">

                                    <a href="shop-details.html">Add Cart</a>

                                </div>
                            </div>
                            <div class="product__content pt-30">

                                <h4 class="pro-title"><a href="shop-details.html">Agrofarm Onion</a></h4>
                                <div class="price">
                                    <span>$95.00</span>
                                    <span class="old-price">$120.00</span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>
        <!-- case-study-end -->
        <!-- pricing-area -->
        <section id="pricing" class="pricing-area pb-60 fix p-relative"
            style="background: url(img/bg/price-bg.png); background-size: contain; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-50 wow fadeInDown animated"
                            data-animation="fadeInDown" data-delay=".4s">
                            <h5>Choose Package</h5>
                            <h2>
                                Our Pricing Plan
                            </h2>

                        </div>

                    </div>
                </div>
                <div class="row pcolor">
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-box pricing-box2 text-center mb-60">
                            <div class="pricing-head">
                                <h3>Comfort Relax</h3>
                                <div class="price-count">
                                    <h2>$29.99 <span>/ Monthly</span></h2>
                                    <p>Proin vehicula elit a dui rutrum, ac posuere magna auctor.</p>
                                </div>
                                <hr>
                            </div>

                            <div class="pricing-body mt-20 mb-30 text-left">
                                <ul>
                                    <li>Aliquam quis justo at lorem</li>
                                    <li>Fusce sodales, urna et tempus</li>
                                    <li>Vestibulum blandit lorem quis</li>
                                    <li>Orci varius natoque penatibus</li>
                                    <li>Aliquam a nisl congue, auctor</li>
                                </ul>
                            </div>

                            <div class="pricing-btn">
                                <a href="contact.html" class="btn ss-btn">Choose Plan</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-box pricing-box2 active text-center mb-60">
                            <div class="pricing-head">
                                <h3>Premium Spa</h3>
                                <div class="price-count">
                                    <h2>$39.99 <span>/ Monthly</span></h2>
                                    <p>Proin vehicula elit a dui rutrum, ac posuere magna auctor.</p>
                                </div>
                                <hr>
                            </div>

                            <div class="pricing-body mt-20 mb-30 text-left">
                                <ul>
                                    <li>Aliquam quis justo at lorem</li>
                                    <li>Fusce sodales, urna et tempus</li>
                                    <li>Vestibulum blandit lorem quis</li>
                                    <li>Orci varius natoque penatibus</li>
                                    <li>Aliquam a nisl congue, auctor</li>
                                </ul>
                            </div>

                            <div class="pricing-btn">
                                <a href="contact.html" class="btn ss-btn">Choose Plan</a>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-box pricing-box2 text-center mb-60">
                            <div class="pricing-head">

                                <h3>Luxury Retreat</h3>
                                <div class="price-count">
                                    <h2>$49.99 <span>/ Monthly</span></h2>
                                    <p>Proin vehicula elit a dui rutrum, ac posuere magna auctor.</p>
                                </div>
                                <hr>
                            </div>

                            <div class="pricing-body mt-20 mb-30 text-left">
                                <ul>
                                    <li>Aliquam quis justo at lorem</li>
                                    <li>Fusce sodales, urna et tempus</li>
                                    <li>Vestibulum blandit lorem quis</li>
                                    <li>Orci varius natoque penatibus</li>
                                    <li>Aliquam a nisl congue, auctor</li>
                                </ul>
                            </div>

                            <div class="pricing-btn">
                                <a href="contact.html" class="btn ss-btn">Choose Plan</a>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </section>
        <!-- pricing-area-end -->
        <!-- gallery-area -->
        <section id="work" class="pt-120 pb-110"
            style="background: url(img/bg/gallery-bg.png); background-size: cover; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-40 wow fadeInDown animated"
                            data-animation="fadeInDown" data-delay=".4s">
                            <h5>Our Gallery</h5>
                            <h2>
                                See Our Portfolio
                            </h2>

                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="masonry-gallery-huge portfolio ">
                            <div class="grid col4">


                                <div class="grid-item hover-zoomin banking">
                                    <a class="popup-image" href="img/gallery/protfolio-img01.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img01.png" alt="img" class="img">
                                        </figure>
                                    </a>


                                </div>
                                <div class="grid-item hover-zoomin financial">
                                    <a class="popup-image" href="img/gallery/protfolio-img02.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img02.png" alt="img" class="img">
                                        </figure>
                                    </a>

                                </div>
                                <div class="grid-item hover-zoomin financial">
                                    <a class="popup-image" href="img/gallery/protfolio-img03.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img03.png" alt="img" class="img">
                                        </figure>
                                    </a>

                                </div>
                                <div class="grid-item hover-zoomin insurance">
                                    <a class="popup-image" href="img/gallery/protfolio-img04.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img04.png" alt="img" class="img">
                                        </figure>
                                    </a>
                                </div>
                                <div class="grid-item hover-zoomin banking insurance">
                                    <a class="popup-image" href="img/gallery/protfolio-img05.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img05.png" alt="img" class="img">
                                        </figure>
                                    </a>
                                </div>
                                <div class="grid-item hover-zoomin financial">
                                    <a class="popup-image" href="img/gallery/protfolio-img06.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img06.png" alt="img" class="img">
                                        </figure>
                                    </a>

                                </div>
                                <div class="grid-item hover-zoomin financial">
                                    <a class="popup-image" href="img/gallery/protfolio-img07.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img07.png" alt="img" class="img">
                                        </figure>
                                    </a>

                                </div>
                                <div class="grid-item hover-zoomin financial">
                                    <a class="popup-image" href="img/gallery/protfolio-img08.png">
                                        <figure class="gallery-image">
                                            <img src="img/gallery/protfolio-img08.png" alt="img" class="img">
                                        </figure>
                                    </a>

                                </div>


                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>
        <!-- gallery-area-end -->
        <!-- testimonial-area -->
        <section class="testimonial-area pt-120 p-relative fix"
            style="background: url(img/bg/test-bg.png); background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="section-title mb-50 wow fadeInDown animated" data-animation="fadeInDown"
                            data-delay=".4s">
                            <h5>Our Testimonial</h5>
                            <h2>
                                What Our Clients Says
                            </h2>
                            <p class="mt-15">Nullam posuere eros ex, vitae consequat ipsum semper cursus. In ut
                                commodo eros. Vestibulum sed elit id orci rhoncus. Duis quis nunc eu augue efficitur
                                suscipit.</p>
                        </div>

                    </div>

                    <div class="col-lg-8">
                        <div class="testimonial-active">
                            <div class="single-testimonial">
                                <div class="testi-author">
                                    <img src="img/testimonial/testi_avatar.png" alt="img">
                                    <div class="ta-info">
                                        <h6>Jina Nilson</h6>
                                        <span>Client</span>
                                    </div>
                                </div>
                                <p>“Phasellus aliquam quis lorem amet dapibus feugiat vitae purus vitae efficitur.
                                    Vestibulum sed elit id orci rhoncus ultricies. Morbi vitae semper consequat ipsum
                                    semper quam”.</p>

                                <div class="qt-img">
                                    <img src="img/testimonial/qt-icon.png" alt="img">
                                </div>
                            </div>
                            <div class="single-testimonial">
                                <div class="testi-author">
                                    <img src="img/testimonial/testi_avatar_02.png" alt="img">
                                    <div class="ta-info">
                                        <h6>Braitly Dcosta</h6>
                                        <span>Client</span>
                                    </div>
                                </div>
                                <p>“Phasellus aliquam quis lorem amet dapibus feugiat vitae purus vitae efficitur.
                                    Vestibulum sed elit id orci rhoncus ultricies. Morbi vitae semper consequat ipsum
                                    semper quam”.</p>

                                <div class="qt-img">
                                    <img src="img/testimonial/qt-icon.png" alt="img">
                                </div>
                            </div>
                            <div class="single-testimonial">
                                <div class="testi-author">
                                    <img src="img/testimonial/testi_avatar.png" alt="img">
                                    <div class="ta-info">
                                        <h6>Jina Nilson</h6>
                                        <span>Client</span>
                                    </div>
                                </div>
                                <p>“Phasellus aliquam quis lorem amet dapibus feugiat vitae purus vitae efficitur.
                                    Vestibulum sed elit id orci rhoncus ultricies. Morbi vitae semper consequat ipsum
                                    semper quam”.</p>

                                <div class="qt-img">
                                    <img src="img/testimonial/qt-icon.png" alt="img">
                                </div>
                            </div>
                            <div class="single-testimonial">
                                <div class="testi-author">
                                    <img src="img/testimonial/testi_avatar_02.png" alt="img">
                                    <div class="ta-info">
                                        <h6>Braitly Dcosta</h6>
                                        <span>Client</span>
                                    </div>
                                </div>
                                <p>“Phasellus aliquam quis lorem amet dapibus feugiat vitae purus vitae efficitur.
                                    Vestibulum sed elit id orci rhoncus ultricies. Morbi vitae semper consequat ipsum
                                    semper quam”.</p>

                                <div class="qt-img">
                                    <img src="img/testimonial/qt-icon.png" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- testimonial-area-end -->

        <!-- blog-area -->
        <section id="blog" class="blog-area p-relative fix pt-90 pb-90"
            style="background: url(img/bg/blog-bg.png); background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="section-title center-align mb-50 text-center wow fadeInDown animated"
                            data-animation="fadeInDown" data-delay=".4s">
                            <h5>Our Blog</h5>
                            <h2>
                                Latest Blog & News
                            </h2>

                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="single-post2 hover-zoomin mb-30 wow fadeInUp animated" data-animation="fadeInUp"
                            data-delay=".4s">
                            <div class="blog-thumb2">
                                <a href="blog-details.html"><img src="img/blog/inner_b1.jpg" alt="img"></a>
                            </div>
                            <div class="blog-content2">
                                <div class="date-home">
                                    Massage
                                </div>
                                <div class="b-meta">
                                    <div class="meta-info">
                                        <ul>
                                            <li><i class="fal fa-calendar-alt"></i> 24th March 2021</li>
                                            <li><i class="fal fa-user"></i> By Admin</li>
                                        </ul>
                                    </div>
                                </div>
                                <h4><a href="blog-details.html">Cras accumsan nulla nec lacus ultricies placerat.</a>
                                </h4>
                                <div class="blog-btn"><a href="blog-details.html">Read More <i
                                            class="far fa-long-arrow-right"></i></a></div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-post2 mb-30 hover-zoomin wow fadeInUp animated" data-animation="fadeInUp"
                            data-delay=".4s">
                            <div class="blog-thumb2">
                                <a href="blog-details.html"><img src="img/blog/inner_b2.jpg" alt="img"></a>
                            </div>
                            <div class="blog-content2">
                                <div class="date-home">
                                    Massage
                                </div>
                                <div class="b-meta">
                                    <div class="meta-info">
                                        <ul>
                                            <li><i class="fal fa-calendar-alt"></i> 24th March 2021</li>
                                            <li><i class="fal fa-user"></i> By Admin</li>
                                        </ul>
                                    </div>
                                </div>
                                <h4><a href="blog-details.html">Dras accumsan nulla nec lacus ultricies placerat.</a>
                                </h4>
                                <div class="blog-btn"><a href="blog-details.html">Read More <i
                                            class="far fa-long-arrow-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-post2 mb-30 hover-zoomin wow fadeInUp animated" data-animation="fadeInUp"
                            data-delay=".4s">
                            <div class="blog-thumb2">
                                <a href="blog-details.html"><img src="img/blog/inner_b3.jpg" alt="img"></a>
                            </div>
                            <div class="blog-content2">
                                <div class="date-home">
                                    Massage
                                </div>
                                <div class="b-meta">
                                    <div class="meta-info">
                                        <ul>
                                            <li><i class="fal fa-calendar-alt"></i> 24th March 2021</li>
                                            <li><i class="fal fa-user"></i> By Admin</li>
                                        </ul>
                                    </div>
                                </div>
                                <h4><a href="blog-details.html">Seas accumsan nulla nec lacus ultricies placerat.</a>
                                </h4>
                                <div class="blog-btn"><a href="blog-details.html">Read More <i
                                            class="far fa-long-arrow-right"></i></a></div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>
        <!-- blog-area-end -->

    </main>
    <!-- main-area-end -->

    @include('incs.footer')



    <!-- JS here -->
    <script src="{{ asset('js/vendor/modernizr-3.5.0.min.js') }}"></script>
    <script src="{{ asset('js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
    <script src="{{ asset('js/ajax-form.js') }}"></script>
    <script src="{{ asset('js/paroller.js') }}"></script>
    <script src="{{ asset('js/wow.min.js') }}"></script>
    <script src="{{ asset('js/js_isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/imagesloaded.min.js') }}"></script>
    <script src="{{ asset('js/parallax.min.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/element-in-view.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

</body>


</html>
