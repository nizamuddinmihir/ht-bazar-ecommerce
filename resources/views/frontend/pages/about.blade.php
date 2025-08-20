@extends('frontend.master')
@section('title', settings('name'))

@section('mainContent')

<div class="breadcrumb container-fluid">
  <div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1> About Us</h1>
        </div>
    </div>    
</div>
</div>









<section class="section item-img-section color-background-1" id="about-htbazar">
  <div class="container">
    <div class="row position-relative align-items-center">

      <!-- Left: Image -->
      <div class="col-md-6 wow animate__animated animate__zoomIn" data-wow-duration="1s" data-wow-delay=".1s">
        <img src="{{ asset('frontend/assets/images/about-page.webp') }}" alt="About HT Bazar" class="image-text-img w-100">
      </div>

      <!-- Right: Text -->
      <div class="col-md-6 item-img-content-area">
        <div class="section-heading-wrapper">
          <h3 class="section-heading wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".1s">
            About HT Bazar
          </h3>
          <div class="section-heading-text wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
            <p>
              Welcome to HT Bazar, Bangladesh's trusted online shopping platform. As one of the country's leading e-commerce destinations, we are dedicated to providing a seamless, secure, and convenient shopping experience for millions of customers nationwide.
            </p>
            <p>
              🌟 <strong>Why Shop with HT Bazar?</strong><br>
              📦 <strong>Nationwide Delivery:</strong> Fast and reliable delivery across Bangladesh.<br>
              🚙 <strong>Cash on Delivery:</strong> Pay only when your product arrives. No advance payment required!<br>
              🌟 <strong>Authentic Products Guaranteed:</strong> 100% original products, just as shown.<br>
              📆 <strong>Easy Returns:</strong> Hassle-free return and replacement policy to ensure your satisfaction.<br>
              💸 <strong>Competitive Pricing:</strong> Enjoy unbeatable deals and discounts.<br>
              🌐 <strong>Secure Shopping:</strong> Shop confidently with secure payment options.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>









<!-- Parallax Section -->
<section class="parallax-offer">
  <div class="container">
    <div class="offer-content">
      <h2 class="offer-title">Special <span style="color:#000;">Offer</span></h2>
      <p class="offer-highlight">Up To <strong>40% Off</strong> On Women's Item</p>
      <button class="animated-btn">SHOP NOW</button>
    </div>
  </div>
</section>









<section class="section item-img-section color-background-1" id="return-replacement-policy">
  <div class="container">
    <div class="row align-items-center item-img-wrapper">

      <!-- Left: Text Content -->
      <div class="col-md-6 item-img-content-area">
        <div class="section-heading-wrapper">
          <h3 class="section-heading wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".1s">
            Return & Replacement Policy
          </h3>

          <div class="section-heading-text wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
            <p>🚨 <strong>Damaged Products:</strong> Check your products in front of the delivery person. If not possible, record an unboxing video.</p>

            <p><strong>Wrong/Defective Products:</strong> Report within 24 hours with photos, videos, and invoice. Free Returns: Contact us via WhatsApp (+8801870-391330) for hassle-free returns.</p>

            <p>📖 <strong>Trade License:</strong> TRAD/DSCC/019226/2022</p>

            <p>🌎 <strong>Contact Us:</strong><br>
              Phone: +880 9639-279006<br>
              Email: info@htbazar.com<br>
              Address: New Market City Complex, HT Bazar - Lift-4, Shop No-26, Dhaka New Market 1205, Bangladesh
            </p>
          </div>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="col-md-6 item-img-area-2" data-wow-duration="1s" data-wow-delay=".1s">
        <img src="{{ asset('frontend/assets/images/ht.webp') }}" alt="HT Bazar" class="image-text-img w-100" loading="lazy">
      </div>

    </div>
  </div>
</section>










<section class="icon-section py-5">
  <div class="container">
    <div class="row g-4">
      <!-- Vision -->
      <div class="col-md-6 col-lg-3">
        <div class="icon-item text-center wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".1s">
          <div class="icon-item-svg-icon fs-1 mb-3">🚀</div>
          <h6 class="icon-item-heading fw-bold">Our Vision</h6>
          <p class="icon-item-text">
            To revolutionize online shopping in Bangladesh by offering a comprehensive range of products, exceptional customer service, and a secure, user-friendly platform that caters to the diverse needs of our customers.
          </p>
        </div>
      </div>

      <!-- Mission -->
      <div class="col-md-6 col-lg-3">
        <div class="icon-item text-center wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">
          <div class="icon-item-svg-icon fs-1 mb-3">🚨</div>
          <h6 class="icon-item-heading fw-bold">Our Mission</h6>
          <p class="icon-item-text">
            To make online shopping accessible, reliable, and enjoyable for everyone in Bangladesh by providing high-quality products, efficient delivery, and outstanding customer support.
          </p>
        </div>
      </div>

      <!-- Quality -->
      <div class="col-md-6 col-lg-3">
        <div class="icon-item text-center wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
          <div class="icon-item-svg-icon fs-1 mb-3">📢</div>
          <h6 class="icon-item-heading fw-bold">Commitment to Quality</h6>
          <p class="icon-item-text">
            At HT Bazar, we are committed to offering only the best products. From daily essentials to advanced gadgets, every item is carefully selected to meet the highest standards of quality, functionality, and style.
          </p>
        </div>
      </div>

      <!-- Delivery -->
      <div class="col-md-6 col-lg-3">
        <div class="icon-item text-center wow animate__animated animate__fadeInUp" data-wow-duration="1s" data-wow-delay=".4s">
          <div class="icon-item-svg-icon fs-1 mb-3">🚚</div>
          <h6 class="icon-item-heading fw-bold">Fast & Reliable Delivery</h6>
          <p class="icon-item-text">
            We deliver within 1–3 days in Dhaka and 2–5 days outside Dhaka through trusted logistics partners.<br><br>
            <strong>Delivery Charges:</strong><br>
            Dhaka: 65 BDT<br>
            Outside Dhaka: 110 BDT
          </p>
        </div>
      </div>
    </div>
  </div>
</section>









<div class="container-fluid py-5" style="background-color: #EDEDED;">
  <div class=" container text-center mb-4">
    <h2 class="section-heading">Frequently Asked <em>Questions</em></h2>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="faq-content-wrapper">
        <div class="faq-accordion">

          <!-- FAQ 1 -->
          <div class="faq-accordion-item active mb-3">
            <div class="item-title-wrapper accordion-toggle-btn d-flex justify-content-between align-items-center">
              <h6 class="item-title mb-0">1. What is HTBazar.com?</h6>
              <span class="icon">
                <i class="fa-solid fa-plus plus-icon"></i>
                <i class="fa-solid fa-minus minus-icon d-none"></i>
              </span>
            </div>
            <div class="faq-accordion-item-content mt-2">
              <p>
                <a href="#" class="text-decoration-underline">HTBazar.com</a>
                is Bangladesh's trusted online hypermarket where you can find original products at affordable prices.
              </p>
              <p>✔️ 100% Original Products<br>✔️ Reliable Customer Support<br>✔️ Secure Packaging<br>✔️ Fast & Safe Delivery</p>
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="faq-accordion-item mb-3">
            <div class="item-title-wrapper accordion-toggle-btn d-flex justify-content-between align-items-center">
              <h6 class="item-title mb-0">2. How to Place an Order & What Are the Payment Options?</h6>
              <span class="icon">
                <i class="fa-solid fa-plus plus-icon"></i>
                <i class="fa-solid fa-minus minus-icon d-none"></i>
              </span>
            </div>
            <div class="faq-accordion-item-content mt-2">
              <p>🛒 Order Process:</p>
              <ol>
                <li>Select your product and add it to the cart.</li>
                <li>Proceed to checkout and provide your shipping details.</li>
                <li>Choose your payment method: COD, bKash, Nagad, Rocket, SSLCommerz.</li>
                <li>Our team will confirm your order between 7 AM - 1 AM.</li>
                <li>Delivery will be processed between 11 AM - 11 PM.</li>
              </ol>
              <p>💰 Payment Methods:</p>
              <ul>
                <li>✔️ Cash on Delivery (COD)</li>
                <li>✔️ bKash, Nagad, Rocket</li>
                <li>✔️ Debit/Credit Cards (SSLCommerz)</li>
              </ul>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="faq-accordion-item mb-3">
            <div class="item-title-wrapper accordion-toggle-btn d-flex justify-content-between align-items-center">
              <h6 class="item-title mb-0">3. Delivery & Packaging Details</h6>
              <span class="icon">
                <i class="fa-solid fa-plus plus-icon"></i>
                <i class="fa-solid fa-minus minus-icon d-none"></i>
              </span>
            </div>
            <div class="faq-accordion-item-content mt-2">
              <p>🚚 Delivery Time:</p>
              <ul>
                <li>Inside Dhaka: 1–3 days</li>
                <li>Outside Dhaka: 2–5 days</li>
              </ul>
              <p>💵 Delivery Charges:</p>
              <ul>
                <li>Inside Dhaka: 65 BDT</li>
                <li>Outside Dhaka: 110 BDT</li>
              </ul>
              <p>📦 Secure Packaging:</p>
              <ul>
                <li>Quality Check before shipment</li>
                <li>Bubble wrap & cardboard boxes</li>
                <li>Delivered via Pathao & Steadfast</li>
              </ul>
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="faq-accordion-item mb-3">
            <div class="item-title-wrapper accordion-toggle-btn d-flex justify-content-between align-items-center">
              <h6 class="item-title mb-0">4. Return & Refund Policy</h6>
              <span class="icon">
                <i class="fa-solid fa-plus plus-icon"></i>
                <i class="fa-solid fa-minus minus-icon d-none"></i>
              </span>
            </div>
            <div class="faq-accordion-item-content mt-2">
              <p>🔄 Return Process:</p>
              <ul>
                <li>Report damaged/missing products within 24 hours via WhatsApp (+8801870-391330) with an unboxing video.</li>
                <li>Send clear photos/videos for defective items.</li>
                <li>Check wrong products in front of delivery person.</li>
              </ul>
              <p>⚠️ Note: Once the order is confirmed, cancellation is not possible.</p>
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="faq-accordion-item mb-3">
            <div class="item-title-wrapper accordion-toggle-btn d-flex justify-content-between align-items-center">
              <h6 class="item-title mb-0">5. Fraud Alert!</h6>
              <span class="icon">
                <i class="fa-solid fa-plus plus-icon"></i>
                <i class="fa-solid fa-minus minus-icon d-none"></i>
              </span>
            </div>
            <div class="faq-accordion-item-content mt-2">
              <p>🚫 Do not make payments outside HTBazar's official numbers:</p>
              <ul>
                <li>bKash Personal: 01870391330</li>
                <li>bKash Payment: 01977391330</li>
                <li>Nagad/Rocket Personal: 01741634111</li>
              </ul>
              <p>✔️ No advance payment required except delivery fee.</p>
              <p>📞 Need Help? Contact Us!</p>
              <ul>
                <li>Hotline: +880 9639-279006</li>
                <li>Email: info@htbazar.com</li>
                <li>Facebook Messenger & WhatsApp</li>
              </ul>
              <p>🔗 Visit: <a href="#" class="text-decoration-underline">#</a></p>
              <p>🌟 HTBazar — Your Trusted Online Shopping Partner!</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection