<!DOCTYPE HTML>
<html lang="en-US">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
   <meta charset="UTF-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>IEJA Racks & Interior | Home</title>

   <!-- Favicon -->
   <!-- <link rel="icon" href="assets/images/favicon.png" type="image/x-icon"> -->
   <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
   <!-- bootstrap CSS -->
   <link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css" media="all">
   <!-- carousel CSS -->
   <link rel="stylesheet" href="assets/css/owl.carousel.min.css" type="text/css" media="all">
   <!-- animate CSS -->
   <link rel="stylesheet" href="assets/css/animate.css" type="text/css" media="all">
   <!-- animate CSS -->
   <link rel="stylesheet" href="assets/css/animate.min.css" type="text/css" media="all">
   <!-- animated-text CSS -->
   <link rel="stylesheet" href="assets/css/animated-text.css" type="text/css" media="all">
   <!-- font-awesome CSS -->
   <link rel="stylesheet" href="assets/css/all.min.css" type="text/css" media="all">
   <!-- font-flaticon CSS -->
   <link rel="stylesheet" href="assets/css/flaticon.css" type="text/css" media="all">
   <!-- theme-default CSS -->
   <link rel="stylesheet" href="assets/css/theme-default.css" type="text/css" media="all">
   <!-- meanmenu CSS -->
   <link rel="stylesheet" href="assets/css/meanmenu.min.css" type="text/css" media="all">
   <!-- transitions CSS -->
   <link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css" media="all">
   <!-- venobox CSS -->
   <link rel="stylesheet" href="venobox/venobox.css" type="text/css" media="all">
   <!-- bootstrap icons -->
   <link rel="stylesheet" href="assets/css/bootstrap-icons.css" type="text/css" media="all">
   <!-- Main Style CSS -->
   <link rel="stylesheet" href="assets/css/style.css" type="text/css" media="all">
   <!-- responsive CSS -->
   <link rel="stylesheet" href="assets/css/responsive.css" type="text/css" media="all">
   <!-- modernizr js -->
   <script src="assets/js/vendor/modernizr-3.5.0.min.js"></script>
</head>

<body>

   <?php include 'header.php'; ?>





   <!-- Section product detail -->
   <!-- Modal -->
   <!--  -->
   <!--==================================================-->
   <!-- Start Euildint Slider Area -->
   <!--==================================================-->
   <!--Start Main Slider Two-->
 <style>
 


  .slider-container {
    position: relative;
    width: 100%;
    max-width: 100%;
    height: auto;
    /* aspect-ratio: 16 / 9; */
    overflow: hidden;
  }

  .slider-wrapper {
    display: flex;
    transition: transform 0.6s ease-in-out;
    width: 100%;
  }

  .slider-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    flex-shrink: 0;
  }

  /* Buttons */
  .slider-button {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    border: none;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    padding: 10px;
    z-index: 5;
    transition: background 0.3s ease;
  }

  .slider-button:hover {
    background: rgba(0, 0, 0, 0.7);
  }

  .slider-button.prev {
    left: 10px;
  }

  .slider-button.next {
    right: 10px;
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .slider-container {
      aspect-ratio: 4 / 3;
    }

    .slider-button {
      font-size: 20px;
      padding: 8px;
    }
  }

  @media (max-width: 480px) {
    .slider-container {
      aspect-ratio: 2 / 0;
    }

    .slider-button {
      font-size: 18px;
      padding: 6px;
    }
  }
</style>

<div class="slider-container">
  <div class="slider-wrapper">
    <img src="assets/images/2.jpg" alt="Slide 1">
    <img src="assets/images/3.jpg" alt="Slide 2">
    <img src="assets/images/4.jpg" alt="Slide 2">
     <img src="assets/images/5.jpg" alt="Slide 2">
  </div>

  <button class="slider-button prev">&#10094;</button>
  <button class="slider-button next">&#10095;</button>
</div>

<script>
  const wrapper = document.querySelector('.slider-wrapper');
  const images = document.querySelectorAll('.slider-wrapper img');
  const prevButton = document.querySelector('.slider-button.prev');
  const nextButton = document.querySelector('.slider-button.next');

  let index = 0;
  const totalSlides = images.length;
  let interval;

  function updateSlider() {
    wrapper.style.transform = `translateX(-${index * 100}%)`;
  }

  function nextSlide() {
    index = (index + 1) % totalSlides;
    updateSlider();
  }

  function prevSlide() {
    index = (index - 1 + totalSlides) % totalSlides;
    updateSlider();
  }

  function startAutoSlide() {
    interval = setInterval(nextSlide, 4000);
  }

  function stopAutoSlide() {
    clearInterval(interval);
  }

  nextButton.addEventListener('click', () => {
    stopAutoSlide();
    nextSlide();
    startAutoSlide();
  });

  prevButton.addEventListener('click', () => {
    stopAutoSlide();
    prevSlide();
    startAutoSlide();
  });

  // Swipe for mobile
  let startX = 0;
  wrapper.addEventListener('touchstart', e => (startX = e.touches[0].clientX));
  wrapper.addEventListener('touchend', e => {
    const endX = e.changedTouches[0].clientX;
    if (startX - endX > 50) nextSlide(); // swipe left
    if (endX - startX > 50) prevSlide(); // swipe right
  });

  startAutoSlide();
</script>


    


   <!--==================================================-->
   <!-- End Euildint Slider Area -->
   <!--==================================================-->
   <!--==================================================-->
   <!-- Start Euildint About Area -->
   <!--==================================================-->
   <div class="about-area">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-6 col-md-12">
               <div class="about-thumb text-center">
                  <img src="assets/images/about-2.png" alt="">
               </div>
            </div>
            <div class="col-lg-6 col-md-12">
               <div class="section-title">
                  <div class="section-main-title about">
                     <h2>IEJA Racks & Interior</h2>
                  </div>
               </div>
               <div class="about-content">
                  <div class="about-discribtion">

                     <strong>Smart Retail Solutions for Modern Businesses</strong>

                     <p>
                        <strong>IEJA Racks & Interior</strong> is a leading
                        manufacturer of a wide range of display
                        racks, heavy duty racks, slotted angle racks
                        cash counter, wide range of Almira’s etc., in
                        Uttarakhand Since 2018.
                        Our products are designed by using latest
                        technology under the guidance of skilled
                        labourer and engineers.

                     </p>

                     <p>
                        Our product range includes
                        <strong>Display Racks, Supermarket Racks, Vegetable Racks,
                           Storage Racks, Shopping Trolleys, Baskets, Plastic Crates,
                           Display Stands, Counters and Retail Fixtures.</strong>
                        We focus on practical designs that help businesses make better
                        use of their available space while creating an attractive
                        shopping environment.
                     </p>

                     <p>
                        With a focus on <strong>quality, durability, functional design,
                           and reliable service</strong>, IEJA Industries delivers retail
                        solutions that are built to support the everyday requirements
                        of modern businesses.
                     </p>

                  </div>

                  <div class="eulding-btn about">
                     <a href="contact.php">
                        Enquire Now
                        <i class="bi bi-arrow-up-right-circle-fill"></i>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!--==================================================-->
   <!-- End Euildint About Area -->
   <!--==================================================-->
   <div class="heistory-area animate__slideInUp">
      <div class="container">
         <div class="row history-bg">
            <div class="col-lg-12">
               <div class="count-area" data-diff="100">
                  <div class="container">
                     <div class="row">
                        <div class="col-sm-6 col-md-3">
                           <div class="count-area-content">
                              <div class="count-digit">8</div>
                              <div class="count-title">+ Years of Experience</div>
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                           <div class="count-area-content">
                              <div class="count-digit">450</div>
                              <div class="count-title">Happy Customers</div>
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                           <div class="count-area-content">
                              <div class="count-digit">75</div>
                              <div class="count-title"> Our Team </div>
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                           <div class="count-area-content">
                              <div class="count-digit">90</div>
                              <div class="count-title">Our Products</div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="service-area style-three">
      <div class="container">

         <div class="row">
            <div class="col-lg-12">
               <!-- start section title -->
               <div class="section-title text-center">
                  <div class="section-main-title">
                     <h2>Our Products</h2>
                  </div>
               </div>
               <!-- End section title -->
            </div>
         </div>

         <div class="row">

            <!-- 1. Wall Display Rack -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="wall-display-rack.php">Wall Display Rack</a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/1.png" alt="Wall Display Rack">

                     <div class="service-items-icon-two">
                        <a href="wall-display-rack.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 2. Center Display Rack -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="center-display-rack.php">Center Display Rack</a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/2.png" alt="Center Display Rack">

                     <div class="service-items-icon-two">
                        <a href="center-display-rack.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 3. End Cap Racks -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="end-cap-racks.php">End Cap Racks</a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/3.png" alt="End Cap Racks">

                     <div class="service-items-icon-two">
                        <a href="end-cap-racks.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 4. Vegetable & Fruits Rack -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="vegetable-fruits-rack.php">
                           Vegetable & Fruits Rack
                        </a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/4.png" alt="Vegetable & Fruits Rack">

                     <div class="service-items-icon-two">
                        <a href="vegetable-fruits-rack.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 5. Cash / Billing Counter -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="cash-billing-counter.php">
                           Cash / Billing Counter
                        </a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/5.png" alt="Cash Billing Counter">

                     <div class="service-items-icon-two">
                        <a href="cash-billing-counter.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 6. Slotted Angle Rack -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="slotted-angle-rack.php">
                           Slotted Angle Rack
                        </a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/6.png" alt="Slotted Angle Rack">

                     <div class="service-items-icon-two">
                        <a href="slotted-angle-rack.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 7. SS Shopping Trolley -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="ss-shopping-trolley.php">
                           SS Shopping Trolley
                        </a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/7.png" alt="SS Shopping Trolley">

                     <div class="service-items-icon-two">
                        <a href="ss-shopping-trolley.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

            <!-- 8. Plastic Basket -->
            <div class="col-lg-3 col-md-6 product-box">
               <div class="service-items-box-two">
                  <div class="service-items-title">
                     <h4>
                        <a href="plastic-basket.php">
                           Plastic Basket
                        </a>
                     </h4>
                  </div>

                  <div class="service-items-thumb-two">
                     <img src="assets/images/industry/8.png" alt="Plastic Basket">

                     <div class="service-items-icon-two">
                        <a href="plastic-basket.php">
                           <i class="bi bi-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>

         </div>

         <!-- View More Button -->
         <div class="row align-items-center mt-40">
            <div class="col-lg-12 col-md-12">
               <div class="eulding-btn about product-bt">
                  <a href="products.php">
                     View More
                     <i class="bi bi-arrow-up-right-circle-fill"></i>
                  </a>
               </div>
            </div>
         </div>

      </div>
   </div>
 
<section class="ieja-section">

  <div class="heading">
    <small>SMART • STRONG • FUNCTIONAL</small>
    <h1>Complete Display Solutions</h1>
    <p>
      Quality racks and retail display solutions designed for modern stores.
    </p>
  </div>

  <div class="cards">

    <!-- Category 1 -->
    <div class="card">
      <div class="ieja-rack-icon">▤</div>
      <h2>Supermarket Display Racks</h2>
      <ul>
        <li>Grocery Display Racks</li>
        <li>Wall Display Racks (6 Ft, 7 Ft, 8 Ft)</li>
        <li>Center Racks</li>
        <li>End Cap Racks / Gondola Racks</li>
        <li>Modern Kirana Store Racks</li>
        <li>Wall Mount Channel Racks</li>
        <li>Fruits & Vegetables Racks</li>
        <li>Garments Racks</li>
        <li>Footwear Racks</li>
        <li>Slotted Angle Racks</li>
      </ul>
    </div>

    <!-- Category 2 -->
    
<!-- Category 2 -->
<div class="card">
  <div class="ieja-rack-icon">⚙</div>
  <h2>Storage & Warehouse Racks</h2>
  <ul>
    <li>Dark Store Racks (All 10 Min Delivery)</li>
    <li>Heavy Duty Racks</li>
  </ul>

  <h2>Office Furniture</h2>
  <ul>
    <li>Office Almirah</li>
    <li>Glass Door Almirah</li>
    <li>Book Shelf</li>
    <li>File Cabinet</li>
    <li>Office Table</li>
    <li>Seating Chair</li>
    <li>3 Seater Visitor Waiting Area Chair</li>
    <li>Class Room Desks</li>
  </ul>
</div>


    <!-- Category 3 -->
    <div class="card">
      <div class="ieja-rack-icon">🛒</div>
      <h2>Supermarket Display Store Accessories</h2>
      <ul>
        <li>Shopping Basket</li>
        <li>Shopping Trolley</li>
        <li>Cash Counters</li>
        <li>Broom Stand</li>
        <li>Plastic Pallet</li>
        <li>Plastic Crates</li>
        <li>Plastic Bins</li>
      </ul>
    </div>

  </div>

</section>



   <style>
      * {
         box-sizing: border-box;
      }

      .ieja-section {
         padding: 45px 6%;
         background: #fff;
         font-family: Arial, sans-serif;
         color: #17264d;
      }

      /* Heading */

      .heading {
         text-align: center;
         margin-bottom: 35px;
      }

      .heading small {
         font-size: 13px;
         letter-spacing: 3px;
         color: #e31e25;
         font-weight: bold;
      }

      .heading h1 {
         margin: 10px 0;
         font-size: 36px;
      }

      .heading p {
         margin: 0;
         color: #666;
         font-size: 15px;
      }


      /* Cards */

      .cards {
         display: grid;
         grid-template-columns: repeat(3, 1fr);
         gap: 20px;
      }

      .card {
         border: 1px solid #e2e2e2;
         border-radius: 10px;
         padding: 25px;
         background: #fff;
      }

      /* UNIQUE IEJA ICON CLASS */

      .ieja-rack-icon {
         width: 50px;
         height: 50px;
         border-radius: 50%;
         background: #17264d;
         color: #fff;
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 23px;
         margin-bottom: 18px;
      }

      .card h2 {
         font-size: 21px;
         margin-bottom: 15px;
      }

      .card ul {
         padding: 0;
         margin: 0;
         list-style: none;
      }

      .card li {
         padding: 9px 0;
         border-bottom: 1px solid #eee;
         color: #555;
         font-size: 14px;
      }

      .card li::before {
         content: "›";
         color: #e31e25;
         font-weight: bold;
         margin-right: 10px;
      }


      /* Mobile */

      @media(max-width:700px) {

         .cards {
            grid-template-columns: 1fr;
         }

         .heading h1 {
            font-size: 28px;
         }

      }
   </style>
   <section class="ieja-cta">

      <div class="ieja-cta-content">

         <h2>
            Ready to Optimize Your<br>
            Storage?
         </h2>

         <a href="tel:+916396576430" class="ieja-cta-btn">
            GET IN TOUCH
         </a>

         <div class="ieja-phone">
            OR Call Us: <a href="tel:+916396576430">+91 6396576430</a>
         </div>

      </div>

   </section>


   <style>
      /* IEJA CTA SECTION */


      .ieja-cta {
         position: relative;
         width: 100%;
         height: 480px;
         /* FIXED BANNER HEIGHT */
         min-height: 480px;
         max-height: 480px;

         overflow: hidden;

         background-image: url("assets/images/3.png");
         background-size: cover;
         background-position: center;
         background-repeat: no-repeat;

         display: flex;
         align-items: center;
      }


      /* DARK RIGHT SIDE */

      .ieja-cta::after {
         content: "";
         position: absolute;
         top: 0;
         right: 0;

         width: 58%;
         height: 100%;

         background: rgba(20, 5, 8, 0.88);

         clip-path: polygon(14% 0,
               100% 0,
               100% 100%,
               0 100%);
      }


      /* CONTENT */

      .ieja-cta-content {
         position: relative;
         z-index: 2;

         margin-left: 50%;
         padding-left: 8%;

         color: #fff;
      }


      /* HEADING */

      .ieja-cta-content h2 {
         margin: 0 0 32px;

         font-size: 44px;
         line-height: 1.15;
         font-weight: 700;

         color: #fff;
      }


      /* BUTTON */

      .ieja-cta-btn {
         display: inline-block;

         padding: 17px 38px;

         background: #ef261c;
         color: #fff;

         text-decoration: none;

         font-size: 15px;
         font-weight: 700;

         border-radius: 5px;

         transition: .3s;
      }

      .ieja-cta-btn:hover {
         background: #c91812;
         transform: translateY(-2px);
      }


      /* PHONE */

      .ieja-phone {
         margin-top: 22px;

         color: #fff;

         font-size: 21px;
         font-weight: 600;
      }

      .ieja-phone a {
         color: #fff;
         text-decoration: none;
      }


      /* MOBILE */

      @media(max-width:768px) {

         .ieja-cta {
            min-height: 450px;
         }

         .ieja-cta::after {
            width: 100%;

            clip-path: none;

            background: rgba(20, 5, 8, 0.78);
         }

         .ieja-cta-content {
            margin-left: 0;
            padding: 30px;
         }

         .ieja-cta-content h2 {
            font-size: 32px;
         }

         .ieja-phone {
            font-size: 17px;
         }

      }
   </style>
   <section class="why-us">
      <div class="container">
         <div class="row align-items-center">

            <div class="col-lg-6">
               <div class="why-us-text">

                  <div class="section-main-title">
                     <h2>Why Choose IEJA Racks & Interior?</h2>
                  </div>

                  <div class="about-list">
                     <ul>

                        <!-- 01 -->
                        <li>
                           <div class="why-icon">
                              <i class="bi bi-check2-circle"></i>
                              <h4>ISO-Certified Company</h4>
                           </div>

                           <p>
                              IEJA Racks & Interior is an ISO-certified company
                              focused on providing quality display and rack
                              solutions for retail and commercial spaces.
                           </p>
                        </li>

                        <!-- 02 -->
                        <li>
                           <div class="why-icon">
                              <i class="bi bi-check2-circle"></i>
                              <h4>Quality Assurance</h4>
                           </div>

                           <p>
                              Quality assurance is an important part of our
                              product offering. Our range includes display
                              racks, heavy duty racks, slotted angle racks,
                              vegetable racks, counters and other retail
                              fixtures.
                           </p>
                        </li>

                        <!-- 03 -->
                        <li>
                           <div class="why-icon">
                              <i class="bi bi-check2-circle"></i>
                              <h4>Customized Solutions</h4>
                           </div>

                           <p>
                              We provide rack solutions in different sizes and
                              configurations. Selected products are available
                              in customized sizes according to the requirements
                              of the customer and available space.
                           </p>
                        </li>

                        <!-- 04 -->
                        <li>
                           <div class="why-icon">
                              <i class="bi bi-check2-circle"></i>
                              <h4>Skilled Team & Technology</h4>
                           </div>

                           <p>
                              Our products are designed using the latest
                              technology under the guidance of skilled
                              labourers and engineers, with a focus on
                              practical and functional rack solutions.
                           </p>
                        </li>

                        <!-- 05 -->
                        <li>
                           <div class="why-icon">
                              <i class="bi bi-check2-circle"></i>
                              <h4>Delivery Assurance</h4>
                           </div>

                           <p>
                              We focus on delivery assurance to provide a
                              smooth experience from product selection to
                              delivery of your retail and storage solutions.
                           </p>
                        </li>

                     </ul>
                  </div>

               </div>
            </div>

            <div class="col-lg-6">
               <div class="why-image">
                  <img src="assets/images/why-us.png" alt="IEJA Racks & Interior">
               </div>
            </div>

         </div>
      </div>
   </section>


   <!--==================================================-->
   <!-- Start Euildint Sidebar Area -->
   <!--==================================================-->
   <!-- <div class="sidebar-group info-group">
      <div class="sidebar-widget">
         <div class="sidebar-widget-container">
            <div class="widget-heading">
               <a href="#" class="close-side-widget">
                  <i class="bi bi-x-lg"></i>
               </a>
            </div>
            <div class="sidebar-textwidget">
               <div class="sidebar-info-contents">
                  <div class="content-inner">
                     <div class="sidebar-logo">
                        <a href="index-2.php"><img src="assets/images/logo.png" alt="logo"></a>
                     </div>
                     <div class="about-box">
                        <h2>About Us</h2>
                        <p class="text">Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                           accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo
                           inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                        </p>
                     </div>
                     <div class="contact-info">
                        <h2>Contact Info</h2>
                        <ul class="list-style-one">
                           <li><i class="bi bi-geo-alt-fill"></i>6391 Elgin St. Celina, Delaware</li>
                           <li><i class="bi bi-telephone-fill"></i>(+001) 123-456-789</li>
                           <li><i class="bi bi-envelope"></i> info@example.com</li>
                           <li><i class="bi bi-alarm-fill"></i> Week Days: 08.00 to 10.00
                           </li>
                        </ul>
                     </div>
                     <ul class="social-box">
                        <li class="facebook"><a href="#" class="fab fa-facebook-f"></a></li>
                        <li class="twitter"><a href="#" class="fab fa-instagram"></a></li>
                        <li class="linkedin"><a href="#" class="fab fa-twitter"></a></li>
                        <li class="instagram"><a href="#" class="fab fa-pinterest-p"></a></li>
                        <li class="youtube"><a href="#" class="fab fa-linkedin-in"></a></li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div> -->
  
<section class="client-section">
    <div class="client-container">

        <div class="client-heading">
            <span>OUR TRUSTED PARTNERS</span>
            <h2>Our Valuable Clients</h2>
            <p>Trusted by leading organizations across different industries.</p>
        </div>

        <div class="client-list">

            <div class="client-row">
                <div class="client-number">01</div>
                <div class="client-logo">
                    <img src="assets/images/clients/lic.png" alt="LIC">
                </div>
                <div class="client-info">
                    <h3>Life Insurance Corporation of India</h3>
                    <p>Civil Lines, Kanpur, Uttar Pradesh</p>
                </div>
                <div class="client-work">
                    <span></span> Slotted Angle Racks
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">02</div>
                <div class="client-logo">
                    <img src="assets/images/clients/icat.png" alt="ICAT">
                </div>
                <div class="client-info">
                    <h3>International Centre for Automotive Technology (ICAT)</h3>
                    <p>Manesar, Haryana</p>
                </div>
                <div class="client-work">
                    <span></span> Warehouse Storage Racks
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">03</div>
                <div class="client-logo">
                    <img src="assets/images/clients/lic.png" alt="LIC">
                </div>
                <div class="client-info">
                    <h3>Life Insurance Corporation of India</h3>
                    <p>Haldwani, Uttarakhand</p>
                </div>
                <div class="client-work">
                    <span></span> Slotted Angle Rack
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">04</div>
                <div class="client-logo">
                    <img src="assets/images/clients/cil.png" alt="Coal India">
                </div>
                <div class="client-info">
                    <h3>Coal India Limited</h3>
                    <p>Ranchi, Jharkhand</p>
                </div>
                <div class="client-work">
                    <span></span> Slotted Angle Racks
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">05</div>
                <div class="client-logo">
                    <img src="assets/images/clients/iti.png" alt="ITI Limited">
                </div>
                <div class="client-info">
                    <h3>ITI Limited</h3>
                    <p>Mankapur, Gonda, Uttar Pradesh</p>
                </div>
                <div class="client-work">
                    <span></span> GI Trays Work
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">06</div>
                <div class="client-logo">
                    <img src="assets/images/clients/cbse.png" alt="CBSE">
                </div>
                <div class="client-info">
                    <h3>CBSE Regional Office</h3>
                    <p>Gurugram, Haryana</p>
                </div>
                <div class="client-work">
                    <span></span> General Storage Racks
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">07</div>
                <div class="client-logo">
                    <img src="assets/images/clients/scintilla.png" alt="Scintilla Solar">
                </div>
                <div class="client-info">
                    <h3>Scintilla Solar Corporation</h3>
                    <p>Haldwani, Uttarakhand</p>
                </div>
                <div class="client-work">
                    <span></span> General Storage Racks
                </div>
            </div>

            <div class="client-row">
                <div class="client-number">08</div>
                <div class="client-logo">
                    <img src="assets/images/clients/asc.png" alt="ASC">
                </div>
                <div class="client-info">
                    <h3>Agriculture & Soil Conservation</h3>
                    <p>Almora, Uttarakhand</p>
                </div>
                <div class="client-work">
                    <span></span> General Storage Racks
                </div>
            </div>

        </div>
    </div>
</section>
<style>
.client-section {
    padding: 65px 15px;
    background: #f8fafc;
    font-family: inherit;
}

.client-container {
    max-width: 1250px;
    margin: auto;
}

.client-heading {
    text-align: center;
    margin-bottom: 35px;
}

.client-heading span {
    color: #f36b16;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 2px;
}

.client-heading h2 {
    font-size: 34px;
    color: #202b38;
    margin: 10px 0;
    font-weight: 700;
}

.client-heading p {
    color: #68727e;
    font-size: 15px;
}

.client-list {
    background: #fff;
    border: 1px solid #e5e9ed;
    border-radius: 8px;
    overflow: hidden;
}

.client-row {
    display: grid;
    grid-template-columns: 65px 135px minmax(250px, 1fr) 300px;
    align-items: center;
    gap: 20px;
    padding: 12px 20px;
    min-height: 82px;
    border-bottom: 1px solid #e5e9ed;
    transition: 0.3s;
}

.client-row:last-child {
    border-bottom: none;
}

.client-row:nth-child(even) {
    background: #f9fafb;
}

.client-row:hover {
    background: #fff5ed;
}

.client-number {
    color: #e96b1b;
    font-size: 21px;
    font-weight: 800;
}

.client-logo {
    width: 115px;
    height: 62px;
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 7px;
}

.client-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.client-info h3 {
    font-size: 17px;
    color: #202b38;
    font-weight: 700;
    margin: 0 0 4px;
    line-height: 1.4;
}

.client-info p {
    font-size: 14px;
    color: #68727e;
    margin: 0;
}

.client-work {
    font-size: 16px;
    font-weight: 600;
    color: #263442;
    display: flex;
    align-items: center;
    gap: 10px;
}

.client-work span {
    width: 9px;
    height: 9px;
    min-width: 9px;
    background: #f36b16;
    border-radius: 2px;
}

/* Tablet */
@media (max-width: 900px) {
    .client-row {
        grid-template-columns: 45px 100px 1fr;
        gap: 12px;
    }

    .client-logo {
        width: 95px;
        height: 55px;
    }

    .client-work {
        grid-column: 3;
        font-size: 14px;
        margin-top: 5px;
    }
}

/* Mobile */
@media (max-width: 576px) {

    .client-section {
        padding: 40px 12px;
    }

    .client-heading h2 {
        font-size: 25px;
    }

    .client-heading p {
        font-size: 13px;
    }

    .client-row {
        grid-template-columns: 35px 75px 1fr;
        gap: 10px;
        padding: 13px 10px;
    }

    .client-number {
        font-size: 16px;
    }

    .client-logo {
        width: 72px;
        height: 52px;
        padding: 5px;
    }

    .client-info h3 {
        font-size: 13px;
        line-height: 1.4;
    }

    .client-info p {
        font-size: 12px;
        line-height: 1.4;
    }

    .client-work {
        grid-column: 3;
        font-size: 12px;
        margin-top: 3px;
    }

    .client-work span {
        width: 7px;
        height: 7px;
        min-width: 7px;
    }
}
</style>
<!-- ===== TRUST FEATURES SECTION ===== -->

<section class="trust-features">
    <div class="trust-container">

        <!-- FEATURE 1 -->
        <div class="trust-item">
            <div class="trust-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="trust-content">
                <h4>Since 2018</h4>
                <p>Trusted local manufacturer</p>
            </div>
        </div>

        <!-- FEATURE 2 -->
        <div class="trust-item">
            <div class="trust-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="trust-content">
                <h4>Own Factory</h4>
                <p>Haldwani, no middleman</p>
            </div>
        </div>

        <!-- FEATURE 3 -->
        <div class="trust-item">
            <div class="trust-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="trust-content">
                <h4>Stores Fitted</h4>
                <p>Quality you can trust</p>
            </div>
        </div>

        <!-- FEATURE 4 -->
        <div class="trust-item">
            <div class="trust-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="trust-content">
                <h4>Delivery & Installation</h4>
                <p>Across Uttarakhand</p>
            </div>
        </div>

    </div>
</section>

<!-- ===== TRUST FEATURES CSS ===== -->

<style>

.trust-features {
    width: 100%;
    background: #ffffff;
    border-top: 4px solid #080c70;
    border-bottom: 1px solid #eeeeee;
    padding: 15px 0;
    font-family: inherit;
}

.trust-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;

    display: grid;
    grid-template-columns: repeat(4, 1fr);
    align-items: center;
}

.trust-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 5px 15px;
    min-height: 48px;
    border-right: 1px solid #eeeeee;
}

.trust-item:last-child {
    border-right: none;
}

/* ICON */
.trust-icon {
    width: 28px;
    height: 28px;
    min-width: 28px;
    border-radius: 50%;
    background: #fdebea;
    display: flex;
    align-items: center;
    justify-content: center;
}

.trust-icon i {
    color: #e64b4b;
    font-size: 12px;
}

/* TEXT */
.trust-content h4 {
    font-size: 13px;
    font-weight: 700;
    color: #14295a;
    margin: 0 0 3px;
    line-height: 17px;
}

.trust-content p {
    font-size: 11px;
    color: #777777;
    margin: 0;
    line-height: 15px;
}

/* TABLET */
@media (max-width: 991px) {

    .trust-container {
        grid-template-columns: repeat(2, 1fr);
        row-gap: 12px;
    }

    .trust-item:nth-child(2) {
        border-right: none;
    }

}

/* MOBILE */
@media (max-width: 575px) {

    .trust-features {
        padding: 12px 0;
    }

    .trust-container {
        padding: 0 8px;
        grid-template-columns: repeat(2, 1fr);
        row-gap: 15px;
    }

    .trust-item {
        justify-content: flex-start;
        padding: 5px 7px;
        gap: 7px;
    }

    .trust-icon {
        width: 24px;
        height: 24px;
        min-width: 24px;
    }

    .trust-icon i {
        font-size: 10px;
    }

    .trust-content h4 {
        font-size: 11px;
        line-height: 15px;
    }

    .trust-content p {
        font-size: 9px;
        line-height: 13px;
    }

}

</style>

<!-- ===== END TRUST FEATURES ===== -->

 <?php include 'footer.php'; ?>

