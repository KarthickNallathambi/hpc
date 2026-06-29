<?php
require_once 'admin/includes/db.php';

$message = '';
$messageType = '';
$name = $email = $department = $year_of_passing = $mobile = $current_position = $msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $department = $_POST['department'] ?? '';
    $year_of_passing = $_POST['year_of_passing'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $current_position = $_POST['current_position'] ?? '';
    $msg = $_POST['message'] ?? '';

    // Basic validation
    if (empty($name) || empty($email) || empty($department) || empty($year_of_passing) || empty($mobile) || empty($current_position)) {
        $message = "All fields marked with * are required.";
        $messageType = "danger";
    } else {
        try {
            $sql = "INSERT INTO alumni_form (name, email, department, year_of_passing, mobile, current_position, message) VALUES (:name, :email, :department, :year_of_passing, :mobile, :current_position, :message)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':department' => $department,
                ':year_of_passing' => $year_of_passing,
                ':mobile' => $mobile,
                ':current_position' => $current_position,
                ':message' => $msg
            ]);

            // Redirect to prevent form resubmission
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=success");
            exit();

        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "danger";
        }
    }
}

// Check for success message from redirect
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $message = "Thank you! Your details have been submitted successfully.";
    $messageType = "success";
}
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="index, follow">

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

    <title>Hindusthan Polytechnic College</title>
    <link rel="icon" type="image/png" href="assets/hindusthan_images/hindusthan_logo.png">

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Add Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <style>
        .form-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }

        .form-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-control {
            height: 50px;
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px 20px;
        }

        .form-control:focus {
            border-color: #ed6f26;
            box-shadow: none;
        }

        .submit-btn {
            background-color: #ed6f26;
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #d65f1e;
            transform: translateY(-2px);
        }

        .required {
            color: red;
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
                                <!-- <li><a href='https://www.instagram.com/hindusthancolleges'>Media</a></li> -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Top Navbar Area -->

     <!-- Start Navbar Area Start -->
    <div class="navbar-area style-2" id="navbar">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg">
                <a class='navbar-brand' href='index.html'>

                    <img class="logo-light logo-responsive" src="assets/hpc/logo/polytechnic_logo.png"
                        style="height:auto !important; width:auto !important; max-height:50px;">


                    <!-- <img class="logo-light" src="assets/hindusthan_images/hindusthan_logo.png" style="height: 50%; width: 50%;"
                        alt="logo"> -->

                    <img class="logo-dark" src="assets/hpc/logo/polytechnic_logo.png" alt="logo">


                    <!-- <img class="logo-light" src="assets/hindusthan_images/hect.png"  alt="logo">
                    <img class="logo-dark" src="assets/hindusthan_images/hect.png"  alt="logo"> -->

                </a>

                <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#navbarOffcanvas" role="button"
                    aria-controls="navbarOffcanvas">
                    <i class='bx bx-menu'></i>
                </a>
                <div class="collapse navbar-collapse justify-content-between">
                    <ul class="navbar-nav ms-auto">

                        <!-- Home -->
                        <li class="nav-item">
                            <a class='nav-link' href='index.html'>Home</a>
                        </li>

                        <!-- About -->
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="dropdown-toggle nav-link active">About</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class='nav-link ' href='about-us.html'>About Us</a></li>
                                <li class="nav-item"><a class='nav-link' href='news-and-blog.php'>News &amp; Blog</a>
                                </li>
                                <li class="nav-item"><a class='nav-link ' href='alumni.php'>Alumni</a></li>
                                <li class="nav-item"><a class='nav-link active' href='alumni_form.php'>Alumni Registration</a></li>

                            </ul>
                        </li>
        
                        <!-- Courses -->
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="dropdown-toggle nav-link">Courses</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class='nav-link' href='courses.html'>Courses</a></li>
                                <li class="nav-item"><a class='nav-link' href='how-to-apply.html'>How to Apply</a></li>
                                <li class="nav-item"><a class='nav-link' href='https://admission.hindusthan.net/'
                                        target="_blank">Apply Now</a></li>
                                <li class="nav-item"><a class='nav-link' href='financial-aid.html'>Financial Aid</a>
                                </li>
                            </ul>
                        </li>

                        <!-- Campus Life -->
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="dropdown-toggle nav-link">Campus Life</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class='nav-link' href='college-life.html'>College Life</a></li>
                                <li class="nav-item"><a class='nav-link' href='the-campus-experience.html'>Campus
                                        Experience</a></li>
                                <li class="nav-item"><a class='nav-link' href='fitness-athletics.html'>Fitness &amp;
                                        Athletics</a></li>
                                <li class="nav-item"><a class='nav-link' href='support-guidance.html'>Support &amp;
                                        Guidance</a></li>
                                <li class="nav-item"><a class='nav-link' href='student-activities.html'>Student
                                        Activities</a></li>
                            </ul>
                        </li>

                        <!-- Reports -->
                        <li class="nav-item">
                            <a class='nav-link' href='reports.html' target="_blank">Reports</a>
                        </li>

                        <!-- Contact -->
                        <li class="nav-item">
                            <a class='nav-link' href='http://ecampus.hicet.ac.in/ecampus/online_payments'
                                target="_blank">Online Fees Payment</a>
                        </li>
                        <li class="nav-item">
                            <a class='nav-link' href='contact-us.php'>Contact</a>
                        </li>

                    </ul>
                    <div class="others-option d-flex align-items-center">
                        <div class="option-item">
                            <div class="nav-btn">
                                <a class='default-btn' href='https://admission.hindusthan.net/'
                                    target="_blank">Admission</a>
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
                <img class="logo-light" src="assets/hpc/logo/polytechnic_logo.png" alt="logo">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="accordion" id="navbarAccordion">

                <!-- Home -->
                <div class="accordion-item">
                    <a class='accordion-link without-icon' href='index.html'>Home</a>
                </div>

                <!-- About -->
                <div class="accordion-item">
                    <button class="accordion-button active" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mob-about" aria-expanded="true" aria-controls="mob-about">
                        About
                    </button>
                    <div id="mob-about" class="accordion-collapse collapse show" data-bs-parent="#navbarAccordion">
                        <div class="accordion-body">
                            <div class="accordion">
                                <div class="accordion-item"><a class='accordion-link ' href='about-us.html'>About
                                        Us</a></div>
                                <div class="accordion-item"><a class='accordion-link ' href='news-and-blog.php'>News
                                        &amp; Blog</a></div>
                                <div class="accordion-item"><a class='accordion-link ' href='alumni.php'>Alumni</a></div>
                                <div class="accordion-item"><a class='accordion-link active' href='alumni_form.php'>Alumni Registration</a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Courses -->
                <div class="accordion-item">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mob-courses" aria-expanded="false" aria-controls="mob-courses">
                        Courses
                    </button>
                    <div id="mob-courses" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                        <div class="accordion-body">
                            <div class="accordion">
                                <div class="accordion-item"><a class='accordion-link' href='courses.html'>Courses</a>
                                </div>
                                <div class="accordion-item"><a class='accordion-link' href='how-to-apply.html'>How to
                                        Apply</a></div>
                                <div class="accordion-item"><a class='accordion-link'
                                        href='https://admission.hindusthan.net/' target="_blank">Apply Now</a></div>
                                <div class="accordion-item"><a class='accordion-link'
                                        href='financial-aid.html'>Financial Aid</a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Campus Life -->
                <div class="accordion-item">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mob-campus" aria-expanded="false" aria-controls="mob-campus">
                        Campus Life
                    </button>
                    <div id="mob-campus" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                        <div class="accordion-body">
                            <div class="accordion">
                                <div class="accordion-item"><a class='accordion-link' href='college-life.html'>College
                                        Life</a></div>
                                <div class="accordion-item"><a class='accordion-link'
                                        href='the-campus-experience.html'>Campus Experience</a></div>
                                <div class="accordion-item"><a class='accordion-link'
                                        href='fitness-athletics.html'>Fitness &amp; Athletics</a></div>
                                <div class="accordion-item"><a class='accordion-link'
                                        href='support-guidance.html'>Support &amp; Guidance</a></div>
                                <div class="accordion-item"><a class='accordion-link'
                                        href='student-activities.html'>Student Activities</a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reports -->
                <div class="accordion-item">
                    <a class='accordion-link without-icon' href='reports.html' target="_blank">Reports</a>
                </div>

                <!-- Contact -->
                <div class="accordion-item">
                    <a class='accordion-link without-icon' href='http://ecampus.hicet.ac.in/ecampus/online_payments'
                        target="_blank">Online Fees Payment</a>
                </div>
                <div class="accordion-item">
                    <a class='accordion-link without-icon' href='contact-us.php'>Contact</a>
                </div>

            </div>

            <div class="offcanvas-contact-info">
                <h4>Contact Info</h4>
                <ul class="contact-info list-style">
                    <li><i class="bx bxs-envelope"></i><a href="mailto:info@hindusthan.net">info@hindusthan.net</a></li>
                    <li><i class="bx bxs-time"></i>
                        <p>Mon - Sat : 9:00 AM - 06:00 PM</p>
                    </li>
                </ul>
                <ul class="social-profile list-style">
                    <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i
                                class='bx bxl-facebook'></i></a></li>
                    <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i
                                class='bx bxl-instagram'></i></a></li>
                    <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i
                                class='bx bxl-linkedin'></i></a></li>
                </ul>
            </div>

            <div class="offcanvas-other-options">
                <div class="option-item">
                    <a class='default-btn' href='https://admission.hindusthan.net/' target="_blank">Admission</a>
                </div>
            </div>

        </div>
    </div>
    <!-- End Responsive Navbar Area -->


    <!-- Start Section Banner Area -->
    <div class="section-banner bg-5">
        <div class="container">
            <div class="banner-spacing">
                <div class="section-info">
                    <h2 data-aos="fade-zoom-in" data-aos-delay="100">Alumni Registration</h2>
                    <p data-aos="fade-zoom-in" data-aos-delay="200">Join our alumni network and stay connected with your
                        alma mater.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- End Section Banner Area -->

    <!-- Start Form Area -->
    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="form-container">
                        <?php if ($message): ?>
                                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                    <?php echo $message; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php
                        endif; ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Name <span class="required">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            value="<?php echo htmlspecialchars($name); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="required">*</span></label>
                                        <input type="email" name="email" class="form-control"
                                            value="<?php echo htmlspecialchars($email); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department <span class="required">*</span></label>
                                        <input type="text" name="department" class="form-control"
                                            value="<?php echo htmlspecialchars($department); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Year of Passing <span class="required">*</span></label>
                                        <input type="text" name="year_of_passing" class="form-control"
                                            value="<?php echo htmlspecialchars($year_of_passing); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Mobile <span class="required">*</span></label>
                                        <input type="tel" name="mobile" class="form-control"
                                            value="<?php echo htmlspecialchars($mobile); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Current Position <span class="required">*</span></label>
                                        <input type="text" name="current_position" class="form-control"
                                            value="<?php echo htmlspecialchars($current_position); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Message</label>
                                        <textarea name="message" class="form-control"
                                            rows="4"><?php echo htmlspecialchars($msg); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="submit-btn">Submit Form</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Form Area -->

    <!-- Start Footer Area -->
    <div class="footer-area">
        <div class="footer-widget-info pt-100">


            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-sm-6 col-md-6">
                        <div class="footer-widget">
                            <!-- <h4>Campus Life</h4> -->
                            <ul>
                                <div>
                                    <img class="logo-light logo-responsive-footer"
                                        src="assets/college_logos/hindusthan_logo_white.png"
                                        style="height:auto !important; width:auto !important; max-height:50px; margin-bottom: 20px; align-items: center;">
                                </div>
                                <p>City Campus, Nava India, Avinashi Road, Coimbatore - 641028 & Valley Campus, Pollachi
                                    Highway, Coimbatore - 641032, Tamilnadu, India.</p>
                                <div style="color: white;">
                                    <i class="bx bxs-phone-call"></i> <a href="tel:+91 422 - 4440555"
                                        style="color: white;"> +91 422 - 4440555</a>
                                </div>
                                <div style="color: white;">
                                    <i class="bx bxs-phone-call"></i> <a href="tel:+91 80983 33333"
                                        style="color: white;"> +91 80983 33333</a>
                                </div>
                                <div style="color: white;">
                                    <i class="bx bxs-envelope"></i> <a href="mailto:info@hindusthan.net"
                                        style="color: white;"> info@hindusthan.net</a>
                                </div>

                            </ul>
                        </div>

                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6">
                        <div class="footer-widget">
                            <h4>Our Campus</h4>
                            <ul>
                                <li><a href='https://hicas.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        Arts & Science</a></li>
                                <li><a href='https://hicet.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        Engineering & Technology</a></li>
                                <li><a href='http://hit.edu.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        Institute of Technology</a></li>
                                <li><a href='https://hindusthan.net/hce/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> College of Education</a></li>
                                <li><a href='https://hsoa.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        School of Architecture</a></li>
                                <li><a href='https://hpc.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        Polytechnic College</a></li>
                                <li><a href='https://hindusthan.net/hschool/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> Hindusthan School</a></li>
                                <li><a href='https://his.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        International School</a></li>
                                <li><a href='https://hindusthan.net/hichs/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> College of Health Science</a></li>
                                <li><a href='https://www.hindusthan.net/hicon/' target="_blank"><i
                                            class='bx bx-chevron-right'></i> College of Nursing</a></li>
                                <li><a href='https://hisac.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        College of Science & Commerce</a></li>
                                <li><a href='https://hice.ac.in/' target="_blank"><i class='bx bx-chevron-right'></i>
                                        College of Engineering</a></li>
                                <li><a href='https://www.dgct.ac.in/' target="_blank"><i
                                            class='bx bx-chevron-right'></i>
                                        College of Technology</a></li>
                            </ul>

                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6">
                        <div class="footer-widget">
                            <h4>Quick Links</h4>
                            <ul>
                                <li><a href='how-to-apply.html'><i class='bx bx-chevron-right'></i> Apply For
                                        Admissions</a></li>
                                <li><a href='about-us.html'><i class='bx bx-chevron-right'></i> About us</a></li>
                                <li><a href='courses.html'><i class='bx bx-chevron-right'></i> Diploma Course</a></li>
                                <li><a href='the-campus-experience.html'><i class='bx bx-chevron-right'></i> Campus
                                        Experience</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-md-6">
                        <div class="footer-widget">
                            <h4>Location</h4>
                            <ul>
                                <div id="map" class="map-pd">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3917.9499707763334!2d76.99568579999999!3d10.891406799999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba85ab105b7ef67%3A0x259f9035cee132e0!2sHindusthan%20Polytechnic%20College!5e0!3m2!1sen!2sin!4v1779440716472!5m2!1sen!2sin"
                                        width="600" height="450" style="border-radius:20px 20px 20px 20px;"
                                        allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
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
                            <p style="font-size: 12.5px;">Design & Developed by<a href="https://novacodex.in/"
                                    style="color: black;"> Hindusthan InfoTech </a></p>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="cpr-right">
                            <ul>
                                <div class="cpr-left">
                                    <p style="font-size: 15px;">Copyright© <a href="#">Hindusthan.net</a>, All rights
                                        reserved.</p>
                                </div>

                                <!-- <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Cookie Policy</a></li> -->
                            </ul>
                            <ul class="social-list">
                                <li><a href="https://www.facebook.com/Hindusthan.College.Coimbatore" target="_blank"><i
                                            class='bx bxl-facebook'></i></a></li>
                                <li><a href="https://www.instagram.com/hindusthancolleges" target="_blank"><i
                                            class='bx bxl-instagram-alt'></i></a></li>
                                <li><a href="https://x.com/Hindusthanhce?t=cH1BisxThpHw8G_iyNXYDA&s=09"><i
                                            class='bx bxl-twitter'></i></a></li>
                                <li><a href="https://www.linkedin.com/company/hindusthanedu/" target="_blank"><i
                                            class='bx bxl-linkedin-square'></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Area -->


    <div class="go-top">
        <i class='bx bx-up-arrow-alt'></i>
    </div>

    <!-- Links of JS files -->


    <!-- Links of JS files -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/magnific-popup.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/messagefloating.js"></script>

</body>

</html>