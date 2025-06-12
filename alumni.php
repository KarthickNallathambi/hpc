<?php
require_once 'admin/includes/db.php';

// Get all alumni
$stmt = $conn->query("SELECT * FROM alumni ORDER BY graduation_year DESC");
$alumni = $stmt->fetchAll();
?>
<!doctype html>
<html lang="zxx">
    
<head>
            <!-- Required meta tags -->
            <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Links of CSS files -->
        <link rel="stylesheet" href="assets/css/aos.css">
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/boxicons.min.css">
        <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="assets/css/flaticon.css">
        <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/header.css">
        <link rel="stylesheet" href="assets/css/responsive.css">

        <title>Hindusthan Educational Institution</title>
        <link rel="icon" type="image/png" href="assets/karthick/hindusthan_logo.png">

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Add Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    
    <style>
        .alumni-events {
            padding: 100px 0;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            overflow: hidden;
            position: relative;
        }
    
        .alumni-events::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 100%);
            z-index: 0;
        }
    
        .container {
            position: relative;
            z-index: 1;
        }
    
        .alumni-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .alumni-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .alumni-header i {
            font-size: 48px;
            color: #ed6f26;
            margin-bottom: 20px;
            display: block;
        }

        .alumni-header h2 {
            font-size: 36px;
            color: #333;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .alumni-header p {
            color: #666;
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto;
        }

        .swiper {
        padding: 50px 0;
        margin: 0 -15px;
        position: relative;
        background-color: #fff;
        overflow: hidden;
        }

        .swiper::before {
        content: "";
        position: absolute;
        left: -50%;
        bottom: -50%;
        width: 100%;
        height: 100%;
        background: repeating-radial-gradient(
            circle at bottom left,
            transparent 0,
            transparent 10px,
            #f8ccc2 10px,
            #f8ccc2 11px
        );
        transform: rotate(-20deg);
        opacity: 0.4;
        pointer-events: none;
        z-index: 0;
        }


        .swiper-slide {
            width: 400px;
            transform-origin: center;
            transition: transform 0.5s;
        }

        .alumni-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            height: 100%;
            transition: all 0.3s ease;
        }

        .alumni-image {
            position: relative;
            width: 100%;
            height: 300px;
            overflow: hidden;
        }

        .alumni-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .alumni-content {
            padding: 25px;
            position: relative;
        }

        .alumni-date {
            position: absolute;
            top: -15px;
            right: 20px;
            background: #ed6f26;
            color: #fff;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(237, 111, 38, 0.2);
        }

        .alumni-content h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
        }

        .alumni-meta {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .alumni-meta i {
            color: #ed6f26;
            font-size: 16px;
            margin-right: 10px;
            width: 20px;
        }

        .alumni-meta span {
            color: #666;
            font-size: 14px;
        }

        .alumni-message {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .alumni-message i {
            color: #ed6f26;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .alumni-social {
            margin-top: 20px;
            text-align: center;
        }

        .linkedin-link {
            display: inline-flex;
            align-items: center;
            background: #0077b5;
            color: #fff;
            padding: 10px 25px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .linkedin-link:hover {
            background: #005e93;
            transform: translateY(-2px);
        }

        .swiper-button-next,
        .swiper-button-prev {
            background: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 18px;
            color: #ed6f26;
        }

        .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: #ed6f26;
        }

        @media (max-width: 991px) {
            .swiper-slide {
                width: 280px;
                /* margin-top: 215px; // Add margin-top t */
            }
            .alumni-image {
                height: 250px;
            }
        }

        @media (max-width: 767px) {
            .alumni-events {
                padding: 60px 0;
            }
            .alumni-header h2 {
                font-size: 28px;
            }
            .swiper-slide {
                width: 260px;
            }
            .alumni-image {
                height: 220px;
            }
        }
    </style>
</head>
<body>

</head>
<body>
       <!-- preloader -->
        <div class="preloader-container" id="preloader">
            <div class="preloader-dot"></div>
            <div class="preloader-dot"></div>
            <div class="preloader-dot"></div>
            <div class="preloader-dot"></div>
            <div class="preloader-dot"></div>
        </div>
        <!-- preloader -->

        <!-- Start Top Navbar Area -->
        <div class="top-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-5 col-12 col-xm-12">
                        <div class="top-left-items">
                            <ul>
                                <li><i class='bx bxs-time'></i> Mon - Sat : 9:00 AM - 06:00 PM</li>
                                <li><i class='bx bxs-envelope'></i> <a href="mailto:info@hindusthan.net">contact : info@hindusthan.net</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-7 col-12 col-xm-12">
                        <div class="top-right-items">
                            <ul>
                                <li><i class='bx bxs-map'></i> <a href='https://maps.app.goo.gl/DuTdwTJQtNP2jzmr7' target="_blank">Visit Us</a></li>
                                <li><a href='student-activities.html'>Students</a></li>
                                 <li><a href='alumni.php'>Alumni</a></li>
                                <li><a href='the-campus-experience.html'>Visitors</a></li>
                                <!-- <li><a href='education.html'>Media</a></li> -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Top Navbar Area -->

        <!-- Navbar Area Start -->
        <div class="navbar-area" id="navbar">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg">
                    <a class='navbar-brand' href='index.html'>
                        <img class="logo-light" src="assets/karthick/hindusthan_logo.png" style="height: 50%; width: 50%;" alt="logo">
                    </a>
                        
                    <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#navbarOffcanvas" role="button" aria-controls="navbarOffcanvas">
                        <i class='bx bx-menu'></i>
                    </a>
                    <div class="collapse navbar-collapse justify-content-between">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class='nav-link' href='index.html'>
                                    Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="javascript:void(0)" class="dropdown-toggle nav-link active">
                                    Pages
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a class='nav-link' href='about-us.html'>About Us</a></li>
                                    <li class="nav-item"><a class='nav-link' href='news-and-blog.php'>News and Blog</a></li>
                                    <li class="nav-item"><a class='nav-link' href='blog-details.php'>Blog Details</a></li>
                                    <li class="nav-item"><a class='nav-link active' href='alumni.php'>Alumni</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                    Academics
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a class='nav-link' href='academics.html'>Academics</a></li>
                                    <li class="nav-item"><a class='nav-link' href='undergraduate.html'>Undergraduate</a></li>
                                    <li class="nav-item"><a class='nav-link' href='graduate.html'>Graduate</a></li>
                                    <li class="nav-item"><a class='nav-link' href='education.html'>Education</a></li>
 
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                    Admissions
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a class='nav-link' href='admission.html'>Admissions</a></li>
                                    <li class="nav-item"><a class='nav-link' href='how-to-apply.html'>How to Apply</a></li>
                                    <li class="nav-item"><a class='nav-link' href='tuition-fees.html'>Tuition & Fees</a></li>
                                    <li class="nav-item"><a class='nav-link' href='financial-aid.html'>Financial Aid</a></li>
                                    <li class="nav-item"><a class='nav-link' href='date-deadlines.html'>Date & Deadlines</a></li>
                                    <li class="nav-item"><a class='nav-link' href='schedule-tour.html'>Schedule a Tour</a></li>
                                </ul>
                            </li>
                               <li class="nav-item">
                                <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                    College Life
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a class='nav-link' href='college-life.html'>College Life</a></li>
                                    <li class="nav-item"><a class='nav-link' href='the-campus-experience.html'>The Campus Experience</a></li>
                                    <li class="nav-item"><a class='nav-link' href='fitness-athletics.html'>Fitness & Athletics</a></li>
                                    <li class="nav-item"><a class='nav-link' href='support-guidance.html'>Support & Guidance</a></li>
                                    <li class="nav-item"><a class='nav-link' href='student-activities.html'>Student Activities</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class='nav-link' href='contact-us.html'>
                                    Contact
                                </a>
                            </li>
                        </ul>
                        <div class="others-option d-flex align-items-center">
                            <div class="option-item">
                            <div class="nav-btn">
                                <a class='default-btn' href='https://apply.hindusthan.net/' target="_blank">Admission</a>
                            </div>
                        </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Start Responsive Navbar Area -->
        <div class="responsive-navbar offcanvas offcanvas-end" data-bs-backdrop="static" tabindex="-1" id="navbarOffcanvas">
            <div class="offcanvas-header">
                <a class='logo d-inline-block' href='index.html'>
                    <img class="logo-light" src="assets/karthick/hindusthan_logo.png" style="height: 50%; width: 50%;" alt="logo">
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div class="accordion" id="navbarAccordion">
                    <div class="accordion-item">
                        <a class='accordion-link without-icon' href='index.html'>
                           Home
                        </a>
                    </div>
                    <div class="accordion-item">
                        <button class="accordion-button collapsed active" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Pages
                        </button>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                            <div class="accordion-body">
                                <div class="accordion" id="navbarAccordion8">
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='about-us.html'>
                                            About Us
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='news-and-blog.php'>
                                            News and Blog
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='blog-details.php'>
                                            Blog Details
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link active' href='alumni.php'>
                                            Alumni
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Academics
                        </button>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                            <div class="accordion-body">
                                <div class="accordion" id="navbarAccordion30">
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='academics.html'>
                                            Academics
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='undergraduate.html'>
                                            Undergraduate
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='graduate.html'>
                                            Graduate
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='education.html
'>
                                            Education

                                        </a>
                                    </div>
  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Admissions
                        </button>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                            <div class="accordion-body">
                                <div class="accordion" id="navbarAccordion31">
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='how-to-apply.html'>
                                            How to Apply
                                        </a>
                                    </div>

                                    <div class="accordion-item">
                                        <a class='accordion-link' href='https://apply.hindusthan.net/' target="_blank">
                                            Admissions
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='https://apply.hindusthan.net/arts-and-science' target="_blank">
                                            Arts & Science-Form
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='https://apply.hindusthan.net/engineering-form' target="_blank">
                                            Engineering-Form
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='financial-aid.html'>
                                            Financial Aid
                                        </a>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                      
                    <div class="accordion-item">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            College Life
                        </button>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                            <div class="accordion-body">
                                <div class="accordion" id="navbarAccordion40">
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='college-life.html'>
                                            College Life
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='the-campus-experience.html'>
                                            The Campus Experience
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='fitness-athletics.html'>
                                            Fitness &amp; Athletics
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='support-guidance.html'>
                                            Support &amp; Guidance
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='student-activities.html'>
                                            Student Activities
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <a class='accordion-link without-icon' href='contact-us.html'>
                            Contact Us
                        </a>
                    </div>
                </div>
                <div class="offcanvas-contact-info">
                    <h4>Contact Info</h4>
                    <ul class="contact-info list-style">
                        <li>
                            <i class="bx bxs-envelope"></i>
                            <a href="mailto:info@hindusthan.net">contact : info@hindusthan.net</a>
                        </li>
                        <li>
                            <i class="bx bxs-time"></i>
                            <p>Mon - Sat : 9:00 AM - 06:00 PM</p>
                        </li>
                    </ul>
                    <ul class="social-profile list-style">
                        <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                        <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                        <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i class='bx bxl-linkedin' ></i></a></li>
                    </ul>
                </div>
                <div class="offcanvas-other-options">
                     <div class="option-item">
                        <a class='default-btn' href='https://apply.hindusthan.net/' target="_blank">Admission</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Start hindusthan.net Searchbar Area -->
        <div class="hindusthan.net offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="staticBackdrop">
            <div class="offcanvas-header">
                <a class='logo' href='index.html'>
                    <img src="assets/karthick/hindusthan_logo.png" alt="image">
                </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div class="search-box">
                    <div class="searchwrapper"> 
                        <div class="searchbox"> 
                            <div class="row align-items-center"> 
                                <div class="col-md-9"><input type="text" class="form-control" placeholder="Fiend Your Course Here!"></div> 
                                <div class="col-lg-3"> 
                                    <a class="btn" href="#">Search</a> 
                                </div> 
                            </div> 
                        </div>
                    </div>
                </div>

                <div class="offcanvas-contact-info">
                    <h4>Contact Info</h4>
                    <ul class="contact-info list-style">
                        <li>
                            <i class="bx bxs-time"></i>
                            <p>Mon - Sat : 9:00 AM - 06:00 PM</p>
                        </li>
                        <li><i class="bx bxs-phone-call"></i> General Inquiries - <a href="tel:+8495160885">(849) 516-0885</a></li>
                        <li>
                            <i class="bx bxs-envelope"></i>
                            <a href="mailto:info@hindusthan.net">contact : info@hindusthan.net</a>
                        </li>
                        <li>
                            <i class="bx bxs-map"></i>
                            <p>404 Camino Del Rio S, Suite 102San Diego, CA 92108</p>
                        </li>
                    </ul>
                    <ul class="social-profile list-style">
                        <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                        <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                        <li><a href="https://www.twitter.com/" target="_blank"><i class='bx bxl-twitter'></i></a></li>
                        <li><a href="https://www.dribbble.com/" target="_blank"><i class='bx bxl-dribbble'></i></a></li>
                        <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i class='bx bxl-linkedin' ></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End hindusthan.net Searchbar Area -->

        <!-- Start Section Banner Area -->
        <div class="section-banner bg-5">
            <div class="container">
                <div class="banner-spacing">
                    <div class="section-info">
                        <h2 data-aos="fade-zoom-in" data-aos-delay="100">Alumni</h2>
                        <p data-aos="fade-zoom-in" data-aos-delay="200">A strong network of successful graduates contributing to society and supporting the growth of future Hindusthanians.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Section Banner Area -->

        <!-- Start About Area -->
        <div class="about-alumni ptb-100">
            <div class="container-fluid p-0">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-7">
                        <div class="content" data-aos="fade-up" data-aos-delay="100">
                            <div class="sub-title">
                                <i class='bx bxs-graduation'></i> <p>Hindusthanian's</p>
                            </div>
                            <h2>Hindusthan Alumni Stories</h2>
                            <p>At Hindusthan Educational Institutions, our alumni don’t just graduate—they go on to lead, innovate, and inspire. Each story is a reflection of hard work, ambition, and the strong academic foundation they built here.</p>
                            <p> From startup founders and industry leaders to researchers, educators, and change-makers, their journeys highlight the global impact of a Hindusthan education.</p>
                            <a class='default-btn' href='the-campus-experience.html'>Read More</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="image" data-aos="fade-zoom-in" data-aos-delay="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End About Area -->

    <!-- Start Alumni Area -->
    <div class="alumni-events">
        <div class="container">
            <div class="alumni-header">
                <i class="fas fa-graduation-cap"></i>
                <h2>Alumni Events Stories</h2>
                <p>Celebrating the achievements and journeys of our distinguished alumni</p>
            </div>

            <!-- Swiper -->
            <div class="swiper alumniSwiper">
                <div class="swiper-wrapper">
                    <?php foreach($alumni as $alum): ?>
                    <div class="swiper-slide">
                        <div class="alumni-card">
                            <div class="alumni-image">
                                <?php if($alum['photo']): ?>
                                    <img src="<?php echo htmlspecialchars($alum['photo']); ?>" 
                                         alt="<?php echo htmlspecialchars($alum['name']); ?>">
                                <?php else: ?>
                                    <img src="assets/img/default-avatar.jpg" alt="Default Avatar">
                                <?php endif; ?>
                            </div>
                            <div class="alumni-content">
                                <span class="alumni-date"><?php echo htmlspecialchars($alum['graduation_year']); ?></span>
                                <h3><?php echo htmlspecialchars($alum['name']); ?></h3>
                                
                                <div class="alumni-meta">
                                    <i class="fas fa-briefcase"></i>
                                    <span><?php echo htmlspecialchars($alum['current_position']); ?></span>
                                </div>
                                
                                <div class="alumni-meta">
                                    <i class="fas fa-building"></i>
                                    <span><?php echo htmlspecialchars($alum['company']); ?></span>
                                </div>
                                
                                <div class="alumni-meta">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span><?php echo htmlspecialchars($alum['course']); ?></span>
                                </div>
                                
                                <?php if($alum['message']): ?>
                                <div class="alumni-message">
                                    <i class="fas fa-quote-left"></i>
                                    <marquee><?php echo nl2br(htmlspecialchars($alum['message'])); ?></marquee>
                                </div>
                                <?php endif; ?>
                                
                                <?php if($alum['linkedin_url']): ?>
                                <div class="alumni-social">
                                    <a href="<?php echo htmlspecialchars($alum['linkedin_url']); ?>" 
                                       class="linkedin-link" target="_blank">
                                        <i class="fab fa-linkedin-in"></i> Connect on LinkedIn
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>
    <!-- End Alumni Area -->


            <!-- Start Footer Area -->
        <div class="footer-area">
            <div class="footer-top-info pb-100">
                <div class="content">
                                          <div class="image">
                        <img src="assets/karthick/hindusthan_logo.png" style="height: 80px;width: 80px;" alt="image">
                    </div>

                    <p>College Life Nurtures an Inclusive Campus Life Environment Where Students Grow Intellectually and Engage in Meaningful Experiential Opportunities.</p>
                    <ul>
                        <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                        <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                        <li><a href="https://www.twitter.com/"><i class='bx bxl-twitter'></i></a></li>
                        <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i class='bx bxl-linkedin-square'></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-widget-info ptb-100">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 col-md-6">
                            <div class="footer-widget">
                                <h4>Campus Life</h4>
                                <ul>
                                    <p>City Campus, Nava India, Avinashi Road, Coimbatore - 641028 & Valley Campus, Pollachi Highway, Coimbatore - 641032, Tamilnadu, India.</p>
                                        <div> 
                                            <a href="tel:+91 422 - 4440555" style="color: #868786;">+91 422 - 4440555</a>
                                        </div>
                                        <div>
                                            <a href="tel:+91 80983 33333" style="color: white;">+91 80983 33333</a>
                                        </div> 
                                        <div>
                                             <a href="mailto:info@hindusthan.net"  style="color: white;">info@hindusthan.net</a>
                                        </div>
    
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-md-6">
                            <div class="footer-widget">
                                <h4>Our Campus</h4>
                                <ul>
                                    <li><a href='https://hicas.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i> Arts & Science</a></li>
                                    <li><a href='https://hicet.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i> Engineering & Technology</a></li>
                                    <li><a href='http://hit.edu.in/' target="_blank"><i class='bx bx-chevron-right'></i> Institute of Technology</a></li>
                                    <li><a href='https://hindusthan.net/hce/' target="_blank"><i class='bx bx-chevron-right'></i> College of Education</a></li>
                                    <li><a href='https://hsoa.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i> School of Architecture</a></li>
                                    <li><a href='https://hpc.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i> Polytechnic College</a></li>
                                    <li><a href='https://hindusthan.net/hschool/' target="_blank"><i class='bx bx-chevron-right'></i> Hindusthan School</a></li>
                                    <li><a href='https://his.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i> International School</a></li>
                                    <li><a href='https://hindusthan.net/hichs/' target="_blank"><i class='bx bx-chevron-right'></i> College of Health Science</a></li>
                                    <li><a href='https://www.hindusthan.net/hicon/' target="_blank"><i class='bx bx-chevron-right'></i> College of Nursing</a></li>
                                    <li><a href='https://hisac.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i> College of Science & Commerce</a></li>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-md-6">
                            <div class="footer-widget">
                                <h4>Academics</h4>
                                <ul>
                                    <li><a href='how-to-apply.html'><i class='bx bx-chevron-right'></i> Apply For Admissions</a></li>
                                    <li><a href='about-us.html'><i class='bx bx-chevron-right'></i> About us</a></li>
                                    <li><a href='undergraduate.html'><i class='bx bx-chevron-right'></i> UG Course</a></li>
                                    <li><a href='graduate.html'><i class='bx bx-chevron-right'></i> PG Course</a></li>
                                    <li><a href='date-deadlines.html'><i class='bx bx-chevron-right'></i> Time Schedule</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-md-6">
                            <div class="footer-widget">
                                <h4>Location</h4>
                                <ul>
                                    <div id="map" class="map-pd">
                                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d62661.52189754748!2d76.99315200000001!3d11.012712!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5265d0f0e202dd%3A0x6c1cb249318c77f!2shicas!5e0!3m2!1sen!2sin!4v1746593040542!5m2!1sen!2sin" width="600" height="450" style="border-radius:20px 20px 20px 20px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copy-right-area style-2">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-4">
                            <div class="cpr-left">
                                <p style="font-size: 12.5px;">Design & Developed by<a href="https://novacodex.in/" style="color: black;"> NovaCodex </a> ( HICAS - IT Alumni )</p>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="cpr-right">
                                <ul>
                                 <div class="cpr-left">
                                    <p style="font-size: 15px;">Copyright© <a href="#">Hindusthan.net</a>, All rights reserved.</p>
                                 </div>

                                    <!-- <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Cookie Policy</a></li> -->
                                </ul>
                                <ul class="social-list">
                                    <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                                    <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i class='bx bxl-instagram-alt'></i></a></li>
                                    <li><a href="#"><i class='bx bxl-twitter'></i></a></li>
                                    <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i class='bx bxl-linkedin-square'></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Footer Area -->

        <div class="go-top active">
            <i class="bx bx-up-arrow-alt"></i>

        </div>

     <!-- existing code  -->
    
                 <!-- start  Floating Contact Button -->
                 <div class="floating-contact">
                    <div class="main-button" onclick="toggleContactOptions()">
                        <i class='bx bx-message-dots'></i>
                    </div>
                    <div class="contact-options" id="contactOptions">
                        <a href="https://wa.me/9361197246?text=Hello%2C%20I%20would%20like%20to%20know%20more%20about%20your%20institution." class="contact-option" target="_blank">
                            <i class='bx bxl-whatsapp'></i>
                            <span>WhatsApp Message</span>
                        </a>
                                                <a href="admission.html" class="contact-option">
                            <i class='bx bx-book-content'></i>
                            <span>Admission Enquiry</span>
                        </a>
                        <a href="contact-us.html" class="contact-option">
                            <i class='bx bx-envelope'></i>
                            <span>Quick Contact</span>
                        </a>
                    </div>
                </div>
            
     <!--end Floating Contact Button --> 



        <!-- Links of JS files -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/aos.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/magnific-popup.min.js"></script>
        <script src="assets/js/owl.carousel.min.js"></script>
        <script src="assets/js/main.js"></script>
                <script src="assets/js/messagefloating.js"></script>


    <!-- Add Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".alumniSwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            initialSlide: 1,
            loop: true,
            coverflowEffect: {
                rotate: 5,
                stretch: 0,
                depth: 100,
                modifier: 2,
                slideShadows: true,
            },
            autoplay: {
                delay: 1000, // Changed to 2 seconds
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            speed: 1000, // Smooth transition speed
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                320: {
                    slidesPerView: 1,
                    spaceBetween: 20
                },
                576: {
                    slidesPerView: "auto",
                    spaceBetween: 20
                },
                768: {
                    slidesPerView: "auto",
                    spaceBetween: 30
                },
                1024: {
                    slidesPerView: "auto",
                    spaceBetween: 40
                }
            }
        });
    </script>

</body>
</html>