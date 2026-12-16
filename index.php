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









  .about-section {
    padding: 75px 0;
    background: #fff;
    overflow: hidden;
}

.about-image-box {
    position: relative;
    padding: 15px 20px 15px 25px;
    margin-right: 15px;
}

.about-image-frame {
    position: absolute;
    top: -10px;
    left: 5px;
    width: 85%;
    height: 100%;
    border: 12px solid #062f55;
    border-radius: 22px;
}

.about-image-box img {
    position: relative;
    width: 100%;
    height: 390px;
    object-fit: cover;
    border-radius: 15px;
    display: block;
}

.about-content {
    padding: 15px 10px 15px 25px;
}

.about-content h4 {
    font-size: 32px;
    font-weight: 700;
    color: #172b3d;
    margin-bottom: 15px;
}

.about-content p {
    font-size: 15px;
    line-height: 1.8;
    color: #666;
    text-align: justify;
    margin-bottom: 15px;
}

.about-content strong {
    color: #222;
}

.about-stats {
    display: flex;
    justify-content: space-between;
    border-top: 1px solid #eee;
    margin-top: 30px;
    padding-top: 25px;
    gap: 15px;
}

.stat-box h2 {
    font-size: 30px;
    font-weight: 800;
    color: #062f55;
    margin-bottom: 5px;
}

.stat-box span {
    color: #888;
    font-size: 14px;
}

.about-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 14px 28px;
    background: #080b72;
    color: #fff;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.about-btn:hover {
    background: #ff6600;
    color: #fff;
}

/* Mobile Responsive */
@media (max-width: 767px) {

    .about-section {
        padding: 45px 0;
    }

    .about-image-box {
        margin: 0 0 30px;
        padding: 12px;
    }

    .about-image-box img {
        height: 280px;
    }

    .about-content {
        padding: 10px 5px;
    }

    .about-content h4 {
        font-size: 26px;
    }

    .about-content p {
        font-size: 14px;
    }

    .stat-box h2 {
        font-size: 21px;
    }

    .stat-box span {
        font-size: 12px;
    }
}
</style>

<div class="slider-container">
  <div class="slider-wrapper">
    <img src="assets/images/2.jpg" alt="Slide 1">
    <img src="assets/images/5.jpg" alt="Slide 2">
    <img src="assets/images/4.jpg" alt="Slide 2">
     <img src="assets/images/3.jpg" alt="Slide 2">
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
   <section class="about-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Image -->
            <div class="col-lg-6 col-md-12">
                <div class="about-image-box">
                    <div class="about-image-frame"></div>
                    <img src="assets/images/6.jpg" alt="IEJA Racks & Interior">
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-6 col-md-12">
                <div class="about-content">

                    <h4>About IEJA Racks & Interior</h4>

                    <p>
                        <strong>IEJA Racks & Interior</strong> is a leading
                        manufacturer and supplier of retail and industrial
                        storage solutions in Uttarakhand. Since 2018, we have
                        been providing quality products with modern designs
                        and reliable services.
                    </p>

                    <p>
                        Our product range includes <strong>Display Racks,
                        Supermarket Racks, Vegetable Racks, Heavy Duty Racks,
                        Slotted Angle Racks, Storage Racks, Shopping Trolleys,
                        Baskets, Plastic Crates, Display Stands, Counters
                        and Retail Fixtures.</strong>
                    </p>

                    <p>
                        We focus on quality, durability, functional design
                        and customer satisfaction. Our solutions help
                        businesses make better use of available space.
                    </p>

                    <!-- Statistics -->
                    <div class="about-stats">
                        <div class="stat-box">
                            <h2>Since 2018</h2>
                            <span>Our Journey</span>
                        </div>

                        <div class="stat-box">
                            <h2>Wide</h2>
                            <span>Product Range</span>
                        </div>

                        <div class="stat-box">
                            <h2>100%</h2>
                            <span>Quality Focus</span>
                        </div>
                    </div>

                    <a href="contact.php" class="about-btn">
                        Enquire Now ↗
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>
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
 
<section class="ieja-timeline">
    <div class="container">

        <h2 class="timeline-heading">
            Why Choose <span>IEJA Racks & Interior?</span>
        </h2>

        <div class="timeline-wrapper">

            <div class="timeline-item">
                <div class="timeline-number">1</div>
                <div class="timeline-card">
                    <h4>Quality Products</h4>
                    <p>Premium quality racks and retail storage solutions.</p>
                    <ul>
                        <li>Strong & Durable Material</li>
                        <li>Modern Designs</li>
                        <li>Long Lasting Performance</li>
                    </ul>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">2</div>
                <div class="timeline-card">
                    <h4>Wide Product Range</h4>
                    <p>Complete storage and retail display solutions.</p>
                    <ul>
                        <li>Display & Supermarket Racks</li>
                        <li>Heavy Duty & Storage Racks</li>
                        <li>Trolleys, Baskets & Crates</li>
                    </ul>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">3</div>
                <div class="timeline-card">
                    <h4>Custom Solutions</h4>
                    <p>Products designed according to business requirements.</p>
                    <ul>
                        <li>Customized Rack Designs</li>
                        <li>Space Efficient Solutions</li>
                        <li>Multiple Size Options</li>
                    </ul>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">4</div>
                <div class="timeline-card">
                    <h4>Customer Satisfaction</h4>
                    <p>Focused on quality, reliability and customer needs.</p>
                    <ul>
                        <li>Professional Support</li>
                        <li>Reliable Service</li>
                        <li>Quality Assurance</li>
                    </ul>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">5</div>
                <div class="timeline-card">
                    <h4>Complete Retail Solutions</h4>
                    <p>One destination for retail and industrial fixtures.</p>
                    <ul>
                        <li>Retail Store Fixtures</li>
                        <li>Industrial Storage Systems</li>
                        <li>Multiple Business Solutions</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<style>.ieja-timeline {
    padding: 65px 0;
    background: #f7f8fa;
    overflow: hidden;
}

.timeline-heading {
    text-align: center;
    font-size: 34px;
    font-weight: 700;
    color: #ff6600;
    margin-bottom: 65px;
}

.timeline-heading span {
    color: #06345c;
}

.timeline-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    gap: 20px;
}

.timeline-wrapper::before {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    top: 50%;
    height: 3px;
    background: #d9dce1;
    z-index: 0;
}

.timeline-item {
    width: 20%;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.timeline-item:nth-child(even) {
    flex-direction: column-reverse;
}

.timeline-number {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #ff6600;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    flex-shrink: 0;
}

.timeline-card {
    width: 100%;
    min-height: 190px;
    background: #fff;
    padding: 20px 15px;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    margin: 15px 0;
    transition: 0.3s;
}

.timeline-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.12);
}

.timeline-card h4 {
    font-size: 17px;
    font-weight: 700;
    color: #06345c;
    margin-bottom: 10px;
}

.timeline-card p {
    font-size: 13px;
    color: #666;
    line-height: 1.6;
}

.timeline-card ul {
    padding-left: 17px;
    margin-bottom: 0;
}

.timeline-card ul li {
    font-size: 12px;
    color: #444;
    margin-bottom: 7px;
}

/* Mobile Responsive */
@media (max-width: 991px) {

    .timeline-wrapper {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }

    .timeline-wrapper::before {
        left: 18px;
        right: auto;
        top: 0;
        bottom: 0;
        width: 3px;
        height: auto;
    }

    .timeline-item,
    .timeline-item:nth-child(even) {
        width: 100%;
        flex-direction: row;
        align-items: flex-start;
        gap: 15px;
    }

    .timeline-card {
        margin: 0 0 15px;
        min-height: auto;
    }

    .timeline-number {
        position: relative;
        flex-shrink: 0;
        margin-top: 10px;
    }

    .timeline-heading {
        font-size: 26px;
        margin-bottom: 35px;
    }
}

/* FAQ + QUOTE SECTION */

.faq-quote-section {
    padding: 75px 0;
    background: #f7f8fa;
}

.faq-left {
    padding-right: 25px;
}

.faq-left h5 {
    color: #ff6600;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 18px;
}

.faq-left h2 {
    color: #062d50;
    font-size: 35px;
    font-weight: 800;
    margin-bottom: 25px;
}

.faq-left h2 span {
    color: #ff6600;
}

/* FAQ ACCORDION */

.faq-left .accordion-item {
    border: none;
    margin-bottom: 13px;
    border-radius: 9px !important;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

.faq-left .accordion-button {
    background: #fff;
    color: #102d46;
    font-size: 15px;
    font-weight: 700;
    padding: 20px;
    box-shadow: none;
}

.faq-left .accordion-button:not(.collapsed) {
    color: #ff6600;
    background: #fff;
}

.faq-left .accordion-button::after {
    background-size: 16px;
}

.faq-left .accordion-body {
    font-size: 14px;
    line-height: 1.8;
    color: #666;
    padding: 5px 20px 20px;
}

/* QUICK QUOTE FORM */

.quote-box {
    background: #062746;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.quote-box h2 {
    color: #fff;
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 8px;
}

.quote-box > p {
    color: #c6d1dc;
    font-size: 14px;
    margin-bottom: 30px;
}

.quote-box input,
.quote-box select,
.quote-box textarea {
    width: 100%;
    background: #1c3c59;
    border: 1px solid #49647d;
    border-radius: 8px;
    padding: 12px 17px;
    color: #fff;
    font-size: 14px;
    margin-bottom: 15px;
    outline: none;
}

.quote-box input::placeholder,
.quote-box textarea::placeholder {
    color: #bdc9d5;
}

.quote-box select {
    color: #bdc9d5;
}

.quote-box select option {
    color: #222;
    background: #fff;
}

.quote-box input:focus,
.quote-box select:focus,
.quote-box textarea:focus {
    border-color: #ff6600;
}

.quote-box textarea {
    resize: vertical;
}

.quote-box button {
    width: 100%;
    background: #ff6600;
    border: none;
    border-radius: 8px;
    padding: 16px;
    color: #fff;
    font-size: 16px;
    font-weight: 800;
    margin-top: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.quote-box button:hover {
    background: #e85c00;
}

.quote-box button span {
    margin-left: 8px;
}

/* RESPONSIVE */

@media(max-width: 991px) {

    .faq-quote-section {
        padding: 45px 0;
    }

    .faq-left {
        padding-right: 0;
        margin-bottom: 35px;
    }

    .faq-left h2 {
        font-size: 28px;
    }

    .quote-box {
        padding: 30px 22px;
    }

    .quote-box h2 {
        font-size: 28px;
    }
}

@media(max-width: 576px) {

    .faq-left h5 {
        font-size: 20px;
    }

    .faq-left h2 {
        font-size: 25px;
    }

    .faq-left .accordion-button {
        font-size: 13px;
        padding: 16px;
    }

    .quote-box {
        padding: 25px 18px;
        border-radius: 14px;
    }

    .quote-box h2 {
        font-size: 25px;
    }
}










</style>














   <section class="faq-quote-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT FAQ SECTION -->
            <div class="col-lg-6 col-md-12">
                <div class="faq-left">

                    <h5>HAVE QUESTIONS?</h5>

                    <h2>Expert Storage <span>Solutions</span></h2>

                    <div class="accordion" id="iejaFaq">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                                    What products does IEJA Racks & Interior offer?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse"
                            data-bs-parent="#iejaFaq">
                                <div class="accordion-body">
                                    We offer Display Racks, Supermarket Racks,
                                    Vegetable Racks, Heavy Duty Racks, Slotted
                                    Angle Racks, Shopping Trolleys, Baskets,
                                    Plastic Crates and Retail Fixtures.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                                    Do you provide customized rack solutions?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse"
                            data-bs-parent="#iejaFaq">
                                <div class="accordion-body">
                                    Yes, we offer customized storage and display
                                    solutions according to your business needs
                                    and available space.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3">
                                    Are your racks suitable for heavy loads?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse"
                            data-bs-parent="#iejaFaq">
                                <div class="accordion-body">
                                    Our rack solutions are designed for different
                                    storage requirements. Load capacity depends
                                    on the rack design and specifications.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq4">
                                    Do you supply products for supermarkets?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse"
                            data-bs-parent="#iejaFaq">
                                <div class="accordion-body">
                                    Yes, we provide supermarket racks, vegetable
                                    racks, shopping trolleys, baskets and
                                    different retail display fixtures.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq5">
                                    How can I get a product quotation?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse"
                            data-bs-parent="#iejaFaq">
                                <div class="accordion-body">
                                    Fill out the enquiry form with your contact
                                    details and product requirements. Our team
                                    can assist with your enquiry.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <!-- RIGHT QUOTE FORM -->
            <div class="col-lg-6 col-md-12">
                <div class="quote-box">

                    <h2>Get A Quick Quote</h2>

                    <p>Fill out the form below for a customized pricing plan.</p>

                    <form action="contact-submit.php" method="POST">

                        <div class="row">

                            <div class="col-12">
                                <input type="text" name="name"
                                placeholder="Full Name*" required>
                            </div>

                            <div class="col-md-6">
                                <input type="email" name="email"
                                placeholder="Email Address*" required>
                            </div>

                            <div class="col-md-6">
                                <input type="tel" name="phone"
                                placeholder="Phone Number*" required>
                            </div>

                            <div class="col-12">
                                <input type="text" name="company"
                                placeholder="Company / Business Name">
                            </div>

                            <div class="col-12">
                                <select name="product" required>
                                    <option value="">Select Product*</option>
                                    <option>Display Racks</option>
                                    <option>Supermarket Racks</option>
                                    <option>Vegetable Racks</option>
                                    <option>Heavy Duty Racks</option>
                                    <option>Slotted Angle Racks</option>
                                    <option>Shopping Trolleys</option>
                                    <option>Plastic Crates</option>
                                    <option>Other Products</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <textarea name="message"
                                placeholder="Your Message (Specify product type or dimensions)"
                                rows="4"></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit">
                                    SEND ENQUIRY NOW
                                    <span>↗</span>
                                </button>
                            </div>

                        </div>

                    </form>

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

