<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Attendance Management </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
    font-family: Arial, sans-serif;
    scroll-behavior: smooth;
    background: url("bits.jpg") no-repeat center center fixed; /* ✅ background image */
    background-size: cover; /* Make it cover full screen */
    color: white; /* Optional: default text color */
}

        .navbar {
            background-color: #541dc1ff; /* Navbar color */
        }
        .navbar .nav-link {
            color: #f9f3f2ff; /* Apply the specified color to all links */
            transition: color 0.3s; /* Smooth transition for hover */
        }
        /* Hover color */
        .navbar .nav-link:hover {
            color: #ffffff; /* Change to white on hover */
        }
        h1 {
            color:rgb(57, 39, 224); /* Darker color for main heading */
            font-size: 2.5rem; /* Larger font size for main heading */
            margin-bottom: 20px; /* Space below the heading */
        }
        h2 {
            color:rgb(51, 36, 222); /* Darker color for section headings */
            font-size: 2rem; /* Font size for section headings */
            margin-top: 30px; /* Space above section headings */
            margin-bottom: 15px; /* Space below section headings */
        }
        p {
            color:rgb(40, 92, 195); /* Darker text color for paragraphs */
            margin-bottom: 15px; /* Space below paragraphs */
        }
        ul {
            list-style-type: none; /* Remove bullet points from lists */
            padding-left: 0; /* Remove default padding */
        }
        ul li {
            background: #2f90e6ff; /* Light background for list items */
            margin: 5px 0; /* Space between list items */
            padding: 15px; /* Padding for list items */
            border-radius: 5px; /* Rounded corners */
            transition: background 0.3s; /* Smooth transition for hover */
        }
        ul li:hover {
            background: #29f0a0ff; /* Darker background on hover */
        }
        img.img-fluid {
            margin-top: 15px; /* Space above images */
            margin-bottom: 15px; /* Space below images */
        }
        .section {
            margin-bottom: 40px; /* Space between sections */
            padding: 20px; /* Padding for sections */
            background-color: #ffffff; /* White background for sections */
            border-radius: 10px; /* Rounded corners for sections */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">
      <a class="navbar-brand animated-title" href="#">Hostel Attendance System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home-section">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="features.php">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="hostels.php">Hostels</a></li>

          <?php
          if (session_status() === PHP_SESSION_NONE) {
              session_start();
          }

          // Show "Contact" only if the user is a student
          if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
              echo '<li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>';
          }

          // Show "View Queries" only if the user is a warden
          if (isset($_SESSION['role']) && $_SESSION['role'] === 'warden') {
              echo '<li class="nav-item"><a class="nav-link" href="view_contacts.php">Queries</a></li>';
          }
          ?>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <style>
    .animated-title {
      font-weight: bold;
      background: linear-gradient(90deg, #ffffff, #f8d145, #ffffff);
      background-size: 200% auto;
      color: #fff;
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: sparkle 3s linear infinite, moveText 6s ease-in-out infinite;
      font-size: 1.5rem;
    }

    @keyframes sparkle {
      0% {
        background-position: 200% center;
      }
      100% {
        background-position: -200% center;
      }
    }

    @keyframes moveText {
      0% {
        transform: translateX(0px);
      }
      50% {
        transform: translateX(10px);
      }
      100% {
        transform: translateX(0px);
      }
    }
   
    .slideshow-container {
    width: 400px;
    height: 400px;
    margin: 50px auto;
    border: 5px solid blue;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(48, 32, 215, 0.3);
    position: relative;
    background-color: sky blue;
  }

  .slideshow-container img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: none;
    position: absolute;
    top: 0;
    left: 0;
  }

  .slideshow-container img.active {
    display: block;
  }
  </style>
  


</body>




        </div>
    </nav>
    <section id="home-section">
  <h2>
    Hostel View</h2>
  <div class="slideshow-container">
    <img class="slide active" src="bits.jpg" alt="Priyadarshini Block">
        <img class="slide" src="bits1.jpg" alt="hostel view">
        <img class="slide" src="bits2.jpg" alt="hostel view">
        <img class="slide" src="bits4.jpg" alt="hostel view">

        <img class="slide" src="bits5.jpg" alt="hostel view">


    <img class="slide" src="front view1.jpeg" alt="Main Entrance">
    <img class="slide" src="hostel road.jpeg" alt="Hostel Garden">  
    <img class="slide" src="priya front view.jpeg" alt="front view">
    <img class="slide" src="side view.jpeg" alt="side view">
    <img class="slide" src="hostel road 2.jpeg" alt="Annapurna Block">
    <img class="slide" src="bits.jpg" alt="Annapurna Block">
    <img class="slide" src="1.jpeg" alt="Annapurna Block">
    <img class="slide" src="2.jpeg" alt="Annapurna Block">
    <img class="slide" src="3.jpeg" alt="Annapurna Block">
    <img class="slide" src="5.jpeg" alt="Annapurna Block">
    <img class="slide" src="6.jpeg" alt="Annapurna Block">



  </div>
</section>



  



    <section id="home" class="container mt-4">
        <div class="section">
            <h1>Our Hostel Facilities</h1>
            <p>At Vignan University, we take pride in providing a comfortable and homely environment for our students. Our hostels are designed to ensure that students feel at home, with access to all the facilities they need to thrive both academically and socially.</p>
            <p>We have three blocks—<strong>Priyadarshini</strong>, <strong>Elite</strong>, and <strong>Delight</strong>—each catering to different student needs and offering a variety of amenities. Each block is equipped with high-speed internet, laundry services, 24/7 security, and comfortable living spaces.</p>
            <p>Whether you're a first-year student starting your journey or a final-year student looking for a peaceful environment to focus on your studies, our hostels offer something for everyone.</p>
        </div>

        <!-- Priyadarshini Block -->
        <div class="section" id="priyadarshini">
            <h2>Priyadarshini Block</h2>
            <img src="priyadarshini.jpeg" alt="Priyadarshini Block" class="img-fluid" style="max-width: 30%; height: auto;">
            <p>Priyadarshini Block provides a warm and friendly atmosphere perfect for first-year students. With spacious rooms, clean facilities, and a variety of amenities, this block ensures that students feel right at home.</p>
            <ul>
                <li><strong>Homely Ambiance:</strong> Cozy rooms with comfortable beds and study tables.</li>
                <li><strong>Free Wi-Fi:</strong> Stay connected with high-speed internet available in all rooms and common areas.</li>
                <li><strong>Laundry Services:</strong> Affordable laundry services to ensure you always have fresh clothes.</li>
                <li><strong>Common Rooms:</strong> Relax and unwind in our vibrant common rooms equipped with TVs and games.</li>
                <li><strong>24/7 Security:</strong> Feel safe with round-the-clock security to ensure the well-being of all residents.</li>
                <li><strong>Gym:</strong> Gym with trainer for body fitness and daily exercise for a healthy life.</li>
                <img src="gym.jpg" alt="Girls hostel gym" class="img-fluid" style="max-width: 20%; height: auto;">
            </ul>
        </div>

        <!-- Elite Block -->
        <div class="section" id="elite">
            <h2>Elite Block</h2>
            <img src="elite.jpg" alt="Elite Block" class="img-fluid" style="max-width: 30%; height: auto;">
            <p>Elite Block offers upgraded facilities for second and third-year students. It provides a more refined living experience with enhanced amenities, including a gym and spacious common areas, ensuring students have the best of both comfort and convenience.</p>
            <ul>
                <li><strong>Gym Facilities:</strong> Stay fit with our well-equipped gym available exclusively for residents.</li>
                <li><strong>Wi-Fi & Study Areas:</strong> High-speed internet and dedicated study spaces for uninterrupted learning.</li>
                <li><strong>Cafeteria & Mess:</strong> A variety of healthy and delicious meals served in the cafeteria.</li>
                <li><strong>Common Lounge:</strong> A perfect spot to socialize with friends and relax after a long day of studies.</li>
                <li><strong>Security & Surveillance:</strong> CCTV cameras and security staff to provide a safe living environment.</li>
            </ul>
        </div>

        <!-- Delight Block -->
        <div class="section" id="delight">
            <h2>Delight Block</h2>
            <img src="delite.jpg" alt="Delight Hostel" class="img-fluid" style="max-width: 30%; height: auto;">
            <p>Delight Block is the perfect choice for final-year students who require a quiet, peaceful environment to focus on their academic pursuits. The block offers a serene living space, top-notch facilities, and enhanced privacy.</p>
            <ul>
                <li><strong>Premium Rooms:</strong> Spacious rooms with all the comforts of home, including study areas and wardrobe space.</li>
                <li><strong>High-Speed Internet:</strong> Reliable Wi-Fi to support your academic needs and entertainment.</li>
                <li><strong>Indoor Games & Recreation:</strong> A variety of indoor games and recreational activities to keep students entertained.</li>
                <li><strong>Laundry & Housekeeping:</strong> Well-maintained laundry and housekeeping services to keep your space clean and comfortable.</li>
                <li><strong>Secure Environment:</strong> Advanced security features, including biometric access and surveillance, to ensure peace of mind.</li>
            </ul>
        </div>

        <hr>

        <!-- Facilities Management -->
        <div class="section" id="facilities">
            <h2>Facilities Management</h2>
            <p>Our hostel facilities are designed to provide students with everything they need to live comfortably and study effectively. From 24/7 security to high-speed Wi-Fi and various recreational activities, we make sure every student's needs are met.</p>
            <ul>
                <li><strong>24/7 Wi-Fi:</strong> Fast and uninterrupted internet access in all areas of the hostel.</li>
                <li><strong>Recreational Facilities:</strong> Common rooms with TVs, games, and social spaces for relaxation.</li>
                <li><strong>Sports Facilities:</strong> Indoor and outdoor games and activities to keep students active and engaged.</li>
                <li><strong>Mess & Dining:</strong> A wide variety of healthy and nutritious meals catered to different tastes and dietary preferences.</li>
            </ul>
        </div>

        <!-- Student Management -->
        <div class="section" id="student-management">
            <h2>Student Management</h2>
            <p>Our hostel management team is dedicated to ensuring a smooth and enjoyable living experience for all students. We focus on providing an environment that is conducive to both academic success and personal well-being.</p>
            <ul>
                <li><strong>Resident Wardens:</strong> Each block is managed by a dedicated warden who ensures the smooth running of day-to-day operations and attends to any issues students may face.</li>
                <li><strong>Student Support Services:</strong> We provide counseling and academic support to students, helping them to deal with the pressures of hostel life and studies.</li>
                <li><strong>Safety & Security:</strong> Our campus security team is always on the watch, ensuring the safety and security of all residents at all times.</li>
                <li><strong>Feedback Mechanism:</strong> We regularly collect feedback from students to improve services and address any concerns they might have.</li>
            </ul>
        </div>
    </section>
    <script>
  window.onload = function () {
    let slideIndex = 0;
    const slides = document.querySelectorAll('.slide');

    function showSlides() {
      slides.forEach((slide) => slide.classList.remove('active'));
      slideIndex = (slideIndex + 1) % slides.length;
      slides[slideIndex].classList.add('active');
    }

    slides[slideIndex].classList.add('active'); // show the first image
    setInterval(showSlides, 3000); // Change image every 3 seconds
  };
</script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>