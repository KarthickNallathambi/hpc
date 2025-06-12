<?php
require_once 'admin/includes/db.php';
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

        <title>News and Blog</title>
        <link rel="icon" type="image/png" href="assets/karthick/hindusthan_logo.png">

        <style>
        .news-section {
            padding: 60px 0;
            background: #f9f9f9;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .section-title span {
            color: #ff6b00;
            font-size: 14px;
            display: block;
            margin-bottom: 10px;
        }
        
        .section-title h2 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #1a1a1a;
        }
        
        .news-item {
            display: flex;
            margin-bottom: 30px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        
        .news-image {
            width: 300px;
            height: 220px;
            object-fit: cover;
        }
        
        .news-content {
            padding: 25px;
            flex: 1;
        }
        
        .news-tag {
            display: inline-block;
            padding: 5px 15px;
            background: #ff6b00;
            color: #fff;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 15px;
        }
        
        .news-title {
            font-size: 22px;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-weight: 600;
            text-decoration: none;
        }
        
        .news-title:hover {
            color: #ff6b00;
        }
        
        .news-date {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .news-description {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .share-icon {
            color: #666;
            font-size: 18px;
            float: right;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .share-icon:hover {
            color: #ff6b00;
        }
        
        .upcoming-events {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        
        .event-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .event-date {
            text-align: center;
            margin-right: 20px;
        }
        
        .event-date .month {
            color: #ff6b00;
            font-size: 14px;
            font-weight: 600;
        }
        
        .event-date .day {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
        }
        
        .event-info h4 {
            font-size: 16px;
            margin-bottom: 5px;
            color: #1a1a1a;
        }
        
        .event-info p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }
        
        .event-link {
            margin-left: auto;
            color: #666;
            font-size: 18px;
        }
        
        .event-link:hover {
            color: #ff6b00;
        }

        /* Toggle Styles */
        .toggle-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .toggle-buttons {
            display: inline-flex;
            background: #fff;
            padding: 5px;
            border-radius: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .toggle-btn {
            padding: 10px 25px;
            border: none;
            background: none;
            color: #666;
            font-weight: 500;
            cursor: pointer;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .toggle-btn.active {
            background: #ff6b00 !important;
            color: #fff;
        }

        .toggle-btn i {
            margin-right: 8px;
        }

        .news-container {
            transition: opacity 0.3s ease;
        }

        .news-container.hidden {
            display: none;
        }

        /* Add these responsive styles */
        @media (max-width: 991px) {
            .col-lg-8 {
                margin-bottom: 30px;
            }
        }
    
        @media (max-width: 768px) {
            .news-item {
                flex-direction: column;
            }
            
            .news-image {
                width: 100%;
                height: 200px;
            }
            
            .news-content {
                padding: 20px;
            }
            
            .section-title h2 {
                font-size: 28px;
            }
        }
    
        @media (max-width: 576px) {
            .news-section {
                padding: 40px 0;
            }
            
            .section-title {
                margin-bottom: 30px;
            }
            
            .news-title {
                font-size: 18px;
            }
            
            .news-description {
                font-size: 14px;
            }
            
            .event-item {
                flex-wrap: wrap;
            }
            
            .event-date {
                margin-bottom: 10px;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                margin-right: 0;
            }
            
            .event-date .month {
                margin-right: 5px;
            }
            
            .event-info {
                width: calc(100% - 30px);
            }
            
            .event-link {
                width: 30px;
                text-align: right;
            }
            
            .upcoming-events {
                padding: 20px;
            }
        }

            /* Add these styles for mobile optimization */
    @media (max-width: 576px) {
        .news-section {
            padding: 40px 0;
        }
        
        .toggle-buttons {
            width: 100%;
            justify-content: center;
        }
        
        .toggle-btn {
            padding: 8px 15px;
            font-size: 14px;
        }
        
        .news-item {
            margin-bottom: 20px;
        }
        
        .news-image {
            height: 180px;
        }
        
        .news-content {
            padding: 15px;
        }
        
        .news-title {
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .news-description {
            font-size: 13px;
            margin-bottom: 15px;
        }
        
        .pagination {
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .page-link {
            padding: 0.4rem 0.75rem;
            font-size: 14px;
        }
    }
    
    /* Add smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    .news-container {
        scroll-margin-top: 80px;
    }
    
    /* Add loading state */
    .news-container.loading {
        opacity: 0.6;
        pointer-events: none;
    }

    </style>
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
                                <li><i class='bx bxs-envelope'></i> <a href="#">contact@hindusthan.netme.edu</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-7 col-12 col-xm-12">
                        <div class="top-right-items">
                            <ul>
                                <li><i class='bx bxs-map'></i> <a href='contact-us.html'>Visit Us</a></li>
                                <li><a href='student-activities.html'>Students</a></li>
                                 <li><a href='alumni.php'>Alumni</a></li>
                                <li><a href='the-campus-experience.html'>Visitors</a></li>
                                <li><a href='education.html'>Media</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Top Navbar Area -->

        <!-- Start Navbar Area Start -->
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
                                <li class="nav-item"><a class='nav-link active' href='news-and-blog.php'>News and Blog</a></li>
                                <li class="nav-item"><a class='nav-link' href='blog-details.php'>Blog Details</a></li>
                                <li class="nav-item"><a class='nav-link' href='alumni.php'>Alumni</a></li>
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
                                <li class="nav-item"><a class='nav-link' href='how-to-apply.html'>How to Apply</a></li>
                                <li class="nav-item"><a class='nav-link' href='https://apply.hindusthan.net/' target="_blank">Admissions</a></li>
                                <li class="nav-item"><a class='nav-link' href='https://apply.hindusthan.net/arts-and-science' target="_blank">Arts & Science-Form</a></li>
                                <li class="nav-item"><a class='nav-link' href='https://apply.hindusthan.net/engineering-form' target="_blank">Engineering-Form</a></li>
                                <li class="nav-item"><a class='nav-link' href='financial-aid.html'>Financial Aid</a></li>
                            </ul>
                        </li>
                         
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                University Life
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class='nav-link' href='college-life.html'>University Life</a></li>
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
       <!-- End Navbar Area Start -->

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
                    </div>                    <div class="accordion-item">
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
                                        <a class='accordion-link active' href='news-and-blog.php'>
                                            News and Blog
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='blog-details.php'>
                                            Blog Details
                                        </a>
                                    </div>
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='alumni.php'>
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
                            University Life
                        </button>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                            <div class="accordion-body">
                                <div class="accordion" id="navbarAccordion40">
                                    <div class="accordion-item">
                                        <a class='accordion-link' href='college-life.html'>
                                            University Life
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
                            <a href="mailto:info@hindusthan.net">contact@hindusthan.netme.edu</a>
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
        <!-- End Responsive Navbar Area -->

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
                            <a href="mailto:info@hindusthan.net">contact@hindusthan.netme.edu</a>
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
        <div class="section-banner bg-2">
            <div class="container">
                <div class="banner-spacing">
                    <div class="section-info">
                        <h2 data-aos="fade-up" data-aos-delay="100">News and Blog</h2>
                        <p data-aos="fade-up" data-aos-delay="200">Catch up on the latest happenings, achievements, and important updates from Hindusthan Educational Institutions.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Section Banner Area -->
        
        <!-- End Blog Area -->
        <div class="blog-area ptb-100">
            <div class="container">
                <div class="news-section">
                    <div class="container">
                        <div class="section-title">
                            <span>News and Events</span>
                            <h2>Recent Important Stories</h2>
                            <p>Updated</p>
                        </div>
            
                        <?php
                        // Display special event if exists
                        $stmt = $conn->query("SELECT * FROM news_events WHERE is_special = 1 LIMIT 1");
                        $special_event = $stmt->fetch();
                        if($special_event): ?>
                        <div class="special-event mb-5">
                            <div class="news-item" style="border: 2px solid #ff6b00;">
                                <img src="<?php echo $special_event['poster'] ? htmlspecialchars($special_event['poster']) : 'assets/images/default-event.jpg'; ?>" 
                                     class="news-image" alt="<?php echo htmlspecialchars($special_event['event_name']); ?>">
                                <div class="news-content">
                                    <span class="news-tag" style="background: #ff6b00;">Special Event</span>
                                    <a href="blog-details.php?id=<?php echo $special_event['id']; ?>" class="news-title">
                                        <?php echo htmlspecialchars($special_event['event_name']); ?>
                                    </a>
                                    <div class="news-date">
                                        <i class="far fa-calendar-alt"></i> 
                                        <?php echo date('F d, Y', strtotime($special_event['event_date'])); ?>
                                    </div>
                                    <p class="news-description">
                                        <?php echo nl2br(htmlspecialchars(substr($special_event['description'], 0, 150))); ?>...
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="blog-details.php?id=<?php echo $special_event['id']; ?>" class="btn btn btn-sm" style="color: #ff6b00; border-color: #ff6b00;">
                                            View More <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                        <i class="fas fa-share-alt share-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
            
                        <div class="toggle-container">
                            <div class="toggle-buttons">
                                <button class="toggle-btn active" data-target="latest">
                                    <i class="fas fa-newspaper"></i> Latest News
                                </button>
                                <button class="toggle-btn" data-target="past">
                                    <i class="fas fa-history"></i> Past News
                                </button>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-8">
                                <!-- Latest News Container -->
                                <div class="news-container" id="latest-news">
                                    <?php
                                    // Get current page number
                                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                    $items_per_page = 3;
                                    $offset = ($page - 1) * $items_per_page;
            
                                    // Get total number of items
                                    $total_stmt = $conn->query("SELECT COUNT(*) FROM news_events WHERE event_date >= CURDATE()");
                                    $total_items = $total_stmt->fetchColumn();
                                    $total_pages = ceil($total_items / $items_per_page);
            
                                    // Get items for current page (Latest News)
                                    $stmt = $conn->prepare("SELECT * FROM news_events WHERE event_date >= CURDATE() 
                                                         ORDER BY event_date ASC LIMIT ? OFFSET ?");
                                    $stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
                                    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                                    $stmt->execute();
            
                                    while($row = $stmt->fetch()) {
                                    ?>
                                    <div class="news-item">
                                        <img src="<?php echo $row['poster'] ? htmlspecialchars($row['poster']) : 'assets/images/default-event.jpg'; ?>" 
                                             class="news-image" alt="<?php echo htmlspecialchars($row['event_name']); ?>">
                                        <div class="news-content">
                                            <span class="news-tag">Featured News</span>
                                            <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="news-title">
                                                <?php echo htmlspecialchars($row['event_name']); ?>
                                            </a>
                                            <div class="news-date">
                                                <i class="far fa-calendar-alt"></i> 
                                                <?php 
                                                    $event_date = strtotime($row['event_date']);
                                                    echo date('d', $event_date) . ' ' . date('M', $event_date); 
                                                ?>
                                            </div>

                                            <p class="news-description">
                                                <?php echo nl2br(htmlspecialchars(substr($row['description'], 0, 150))); ?>...
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="btn btn btn-sm" style="color: #ff6b00; border-color: #ff6b00;">
                                                    View More <i class="fas fa-arrow-right ms-1"></i>
                                                </a>
                                                <i class="fas fa-share-alt share-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <!-- Pagination -->
                                    <?php if($total_pages > 1): ?>
                                    <nav aria-label="Page navigation" class="mt-4" id="latest-pagination">
                                        <ul class="pagination justify-content-center">
                                            <?php if($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="#" data-page="<?php echo ($page - 1); ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                            <?php endif; ?>
            
                                            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                                <a class="page-link" href="#" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                                            </li>
                                            <?php endfor; ?>
            
                                            <?php if($page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="#" data-page="<?php echo ($page + 1); ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                    <?php endif; ?>
                                </div>
            
                                <!-- Past News Container -->
                                <div class="news-container hidden" id="past-news">
                                    <?php
                                    // Get current page for past news
                                    $past_page = isset($_GET['past_page']) ? (int)$_GET['past_page'] : 1;
                                    $past_offset = ($past_page - 1) * $items_per_page;
            
                                    // Get total number of past items
                                    $past_total_stmt = $conn->query("SELECT COUNT(*) FROM news_events WHERE event_date < CURDATE()");
                                    $past_total_items = $past_total_stmt->fetchColumn();
                                    $past_total_pages = ceil($past_total_items / $items_per_page);
            
                                    // Get past items for current page
                                    // For past news
                                    $stmt = $conn->prepare("SELECT * FROM news_events WHERE event_date < CURDATE() 
                                                         ORDER BY event_date DESC LIMIT ? OFFSET ?");
                                    $stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
                                    $stmt->bindValue(2, $past_offset, PDO::PARAM_INT);
                                    $stmt->execute();
            
                                    while($row = $stmt->fetch()) {
                                    ?>
                                    <div class="news-item">
                                        <img src="<?php echo $row['poster'] ? htmlspecialchars($row['poster']) : 'assets/images/default-event.jpg'; ?>" 
                                             class="news-image" alt="<?php echo htmlspecialchars($row['event_name']); ?>">
                                        <div class="news-content">
                                            <span class="news-tag">Featured News</span>
                                            <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="news-title">
                                                <?php echo htmlspecialchars($row['title']); ?>
                                            </a>
                                            <div class="news-date">
                                                <i class="far fa-calendar-alt"></i> 
                                                <?php echo date('F d, Y', strtotime($row['event_date'])); ?>
                                            </div>
                                            <p class="news-description">
                                                <?php echo nl2br(htmlspecialchars(substr($row['description'], 0, 150))); ?>...
                                            </p>
                                            <i class="fas fa-share-alt share-icon"></i>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <!-- Pagination for Past News -->
                                    <?php if($past_total_pages > 1): ?>
                                    <nav aria-label="Page navigation" class="mt-4">
                                        <ul class="pagination justify-content-center">
                                            <?php if($past_page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?past_page=<?php echo ($past_page - 1); ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                            <?php endif; ?>
            
                                            <?php for($i = 1; $i <= $past_total_pages; $i++): ?>
                                            <li class="page-item <?php echo $i === $past_page ? 'active' : ''; ?>">
                                                <a class="page-link" href="?past_page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                            </li>
                                            <?php endfor; ?>
            
                                            <?php if($past_page < $past_total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?past_page=<?php echo ($past_page + 1); ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                    <?php endif; ?>
                                </div>
                            </div>
            
                            <div class="col-lg-4">
                                <div class="upcoming-events">
                                    <h3>Upcoming Events</h3>
                                    <?php
                                    $current_date = date('Y-m-d');
                                    $stmt = $conn->query("SELECT * FROM news_events WHERE event_date >= '$current_date' ORDER BY event_date ASC LIMIT 10");
                                    while($row = $stmt->fetch()) {
                                        $event_date = strtotime($row['event_date']);
                                    ?>
                                    <div class="event-item">
                                        <div class="event-date">
                                            <div class="month"><?php echo date('M', $event_date); ?></div>
                                            <div class="day"><?php echo date('d', $event_date); ?></div>
                                        </div>
                                        <div class="event-info">
                                            <h4><?php echo htmlspecialchars($row['event_name']); ?></h4>
                                            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['venue']); ?></p>
                                        </div>
                                        <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="event-link">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                    <?php } ?>
                                    <div class="text-center mt-4">
                                        <a href="all-events.php" class="btn btn" style="color: #ff6b00; border-color: #ff6b00; ">View More Events →</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                        </div>
        </div>
        <!-- End Blog Area -->

        <!-- Start Footer Area -->
        <div class="footer-area">
            <div class="footer-top-info pb-100">
                <div class="content">
                    <div class="image">
                        <img src="assets/karthick/hindusthan_logo.png" style="height: 80px;width: 80px;" alt="image">
                    </div>

                    <p>University Life Nurtures an Inclusive Campus Life Environment Where Students Grow Intellectually and Engage in Meaningful Experiential Opportunities.</p>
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
                                             <a href="mailto:info@hindusthan.net" style="color: white;">info@hindusthan.net</a>
                                        </div>
    
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-md-6">
                            <div class="footer-widget">
                                <h4>Our Campus</h4>
                                <ul>
                                    <li><a href='academics.html'><i class='bx bx-chevron-right'></i> Arts & Science</a></li>
                                    <li><a href='admission.html'><i class='bx bx-chevron-right'></i> Engineering & Technology</a></li>
                                    <li><a href='the-campus-experience.html'><i class='bx bx-chevron-right'></i> Institute of Technology</a></li>
                                    <li><a href='alumni.php'><i class='bx bx-chevron-right'></i> College of Education</a></li>
                                    <li><a href='the-campus-experience.html'><i class='bx bx-chevron-right'></i> School of Architecture</a></li>
                                    <li><a href='graduate.html'><i class='bx bx-chevron-right'></i> Polytechnic College</a></li>
                                    <li><a href='academics.html'><i class='bx bx-chevron-right'></i> Hindusthan School</a></li>
                                    <li><a href='admission.html'><i class='bx bx-chevron-right'></i> International School</a></li>
                                    <li><a href='the-campus-experience.html'><i class='bx bx-chevron-right'></i> College of Health Science</a></li>
                                    <li><a href='alumni.php'><i class='bx bx-chevron-right'></i> College of Nursing</a></li>
                                    <li><a href='the-campus-experience.html'><i class='bx bx-chevron-right'></i> College of Science & Commerce</a></li>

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

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtns = document.querySelectorAll('.toggle-btn');
            const newsContainers = document.querySelectorAll('.news-container');

            function loadNews(page, container) {
                fetch(`get_news.php?page=${page}&container=${container}`)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById(`${container}-news`).innerHTML = html;
                        // Update URL without page reload
                        const urlParams = new URLSearchParams(window.location.search);
                        urlParams.set(container === 'latest' ? 'page' : 'past_page', page);
                        history.pushState({}, '', `${window.location.pathname}?${urlParams.toString()}`);
                        
                        // Reattach event listeners to new pagination
                        attachPaginationListeners();
                    });
            }

            function attachPaginationListeners() {
                document.querySelectorAll('.pagination .page-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = this.dataset.page;
                        const container = this.closest('.news-container').id.replace('-news', '');
                        loadNews(page, container);
                    });
                });
            }

            // Initial attachment of pagination listeners
            attachPaginationListeners();

            toggleBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all buttons
                    toggleBtns.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');

                    // Hide all news containers
                    newsContainers.forEach(container => {
                        container.classList.add('hidden');
                    });

                    // Show the selected news container
                    const targetContainer = document.getElementById(this.dataset.target + '-news');
                    if (targetContainer) {
                        targetContainer.classList.remove('hidden');
                    }
                    
                    // Update URL without page reload
                    const urlParams = new URLSearchParams(window.location.search);
                    if (this.dataset.target === 'latest') {
                        urlParams.delete('past_page');
                        if (!urlParams.has('page')) urlParams.set('page', '1');
                    } else {
                        urlParams.delete('page');
                        if (!urlParams.has('past_page')) urlParams.set('past_page', '1');
                    }
                    history.pushState({}, '', `${window.location.pathname}?${urlParams.toString()}`);
                });
            });
        });
 
   
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtns = document.querySelectorAll('.toggle-btn');
        const newsContainers = document.querySelectorAll('.news-container');
    
        function scrollToNews() {
            const newsSection = document.querySelector('.news-container');
            const offset = window.innerWidth <= 576 ? 60 : 80;
            const topPosition = newsSection.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({
                top: topPosition,
                behavior: 'smooth'
            });
        }
    
        // Handle pagination clicks
        document.querySelectorAll('.pagination .page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.dataset.page;
                const container = this.closest('.news-container');
                container.classList.add('loading');
                
                // Add loading state
                setTimeout(() => {
                    // Your existing pagination logic here
                    scrollToNews();
                    container.classList.remove('loading');
                }, 300);
            });
        });
    
        // Toggle functionality
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                toggleBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
    
                const targetId = this.dataset.target + '-news';
                newsContainers.forEach(container => {
                    container.classList.add('hidden');
                });
    
                const targetContainer = document.getElementById(targetId);
                if (targetContainer) {
                    targetContainer.classList.remove('hidden');
                    scrollToNews();
                }
            });
        });
    });
    </script>


        <!-- Links of JS files -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/aos.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/magnific-popup.min.js"></script>
        <script src="assets/js/owl.carousel.min.js"></script>
        <script src="assets/js/main.js"></script>
    </body>

</html>