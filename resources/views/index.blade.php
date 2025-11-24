@extends('layout.app')
@section('content')
<!-- Background Video -->
<!-- <video autoplay muted loop playsinline class="bg-video">
    <source src="{{asset ('images/homevideo.mp4')}}" type="video/mp4">
    Your browser does not support the video tag.
</video> -->
<!-- Hero Content + Sidebar -->

@push('styles')
<style>
    .hero-content {
        background-image: url('/images/home-header.jpg');
        /* Desktop/Large */
        background-size: cover;
        background-position: center;
        width: 100%;
        height: auto;
        /* adjust as needed */
    }

    /* Mobile */
    @media (max-width: 767.98px) {
        .hero-content {
            background-image: url('/images/home-header-mobile.jpg');
        }
    }
</style>
@endpush
<section>
    <div class="container-fluid hero-content position-relative">
        <div class="container row w-100 ">
            <!-- Hero Text -->
            <div class="col-12 col-md-9 hero-text">
                <h3 class="display-5" data-aos="fade-up" data-aos-delay="400">Medical Content That Moves Markets</h3>
                <p class="lead" data-aos="fade-up" data-aos-delay="500">We INTERPRET, SIMPLIFY, STRUCTURE, and AMPLIFY your <br>message to help you lead with impact.</p>
                <a href="{{route('contact')}}" class="btn btn-talk px-4 py-2" data-aos="fade-up" data-aos-delay="600">See How We Do It for You</a>
            </div>

            <!-- Sidebar Posts - Hidden on mobile -->
            <div class="col-12 col-md-3 d-none d-lg-block">
                <div class="sidebar-posts" data-aos="fade-down" data-aos-duration="2200">
                    <!-- <h6>Insights Corner</h6> -->
                    <div class="post-card">
                        <small>28 Aug 2025</small><br />
                        <strong>How to Rebuild Public Trust in Science Through Clear and Honest Content</strong><br />
                        <small>Posted by HealthMinds</small>&nbsp;&nbsp;
                        <!-- <a href="#">More...</a> -->
                    </div>
                    <div class="post-card">
                        <small>28 Aug 2025</small><br />
                        <strong>Using Citizen Science to Co-Create Impactful Research Narratives</strong><br />
                        <small>Posted by HealthMinds</small>&nbsp;&nbsp;
                        <!-- <a href="#">More...</a> -->
                    </div>
                    <div class="post-card">
                        <small>26 Aug 2025</small><br />
                        <strong>Redefining Leadership with Work-Life Alignment</strong><br />
                        <small>Links: 47 | 2 Comment</small><br />
                        <a href="https://www.linkedin.com/posts/dr-chinmaya-chigateri-05a1212a_leadership-worklifebalance-healthminds-activity-7354101294992674816-RnBQ/?utm_source=share&utm_medium=member_desktop&rcm=ACoAACGwcI8Bf2qzA-UBYtaYOvxJm9LsEaDMhrk
                        " target="_blank">Visit LinkedIn</a>
                    </div>
                    
                    <div class="post-card">
                        <small>26 Aug 2025</small><br />
                        <strong>Impact Factor Explained: 4 Ways for Publishers to Strengthen their Reputation</strong><br />
                        <small>Links: 47 | 2 Comment</small><br />
                        <a href="https://www.linkedin.com/feed/update/urn:li:activity:7366022946844213250
                        " target="_blank">Visit LinkedIn</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<!-- Counter Section -->
<section class="text-center py-4 bg-white text-dark">
    <div class="container" data-aos="flip-right" data-aos-delay="300" data-aos-duration="1200">
        <div class="row g-4 mt-2">
            <div class="col-6 col-md-3">
                <div class="counter-number" data-target="12">0</div>
                <div>Years of experience</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="counter-number" data-target="100">0</div>
                <div>Happy clients</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="counter-number" data-target="20">0</div>
                <div>Core therapy areas</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="counter-number" data-target="70">0</div>
                <div>Medical and Lifescience experts</div>
            </div>
        </div>
    </div>
</section>
<!-- counter section ends -->

<!-- our Services section -->
<section class="d-none d-md-block">
    <div class="container-fluid ourservicecontainer mb-2">
        <h3>Our Services</h3>
        <div class="carousel" id="carousel" data-aos="zoom-in" data-aos-duration="1500">
            <div class="card" style="position: relative;">
                <img src="{{asset('images/DriveMyResearch.jpg')}}" alt="i1" style="width:100%;">
                <div class="card-overlay" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    background: rgba(0,0,0,0.4); /* optional for dark overlay */
                    font-size: 1.5rem;
                    ">
                    <img src="{{ asset('images/dmr/DriveMyResearch_Final_Logo_white-final.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 140px; max-height: 50px;">

                    <p style="font-size:9px; text-align:center;">We turn your data into <b>discovery, design, analyze,</b> <br> and <b>publish</b> with total <b>scientific precision</b></p>
                    <a href="{{ route ('dmr')}}" class="know-more" style="color: #C5C716; text-decoration: none; margin-top: 5px; display: inline-block; font-size:13px;">Know More ›</a>
                </div>
            </div>
            <div class="card center" style="position: relative;">
                <img src="{{asset('images/orci-ai.jpg')}}" alt="i2" style="width:100%;">
                <div class="card-overlay" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    background: rgba(0,0,0,0.4); /* optional for dark overlay */
                    font-size: 1.5rem;
                    ">
                    <img src="{{ asset('images/orci/Orci_Logo_white.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 60px; max-height: 50px;">

                    <p style="font-size:12px;">AI-powered support for <b>MedTech innovation </b> <br>data curation to <b>regulatory-</b>ready <b>validations</b></p>
                    <a href="{{ route ('orci')}}" class="know-more" style="color: #C5C716; text-decoration: none; margin-top: 5px; display: inline-block; font-size:13px;">Know More ›</a>
                </div>
            </div>
            <div class="card" style="position: relative;">
                <img src="{{asset('images/medi-pro.jpg')}}" alt="i3" style="width:100%;">
                <div class="card-overlay" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    background: rgba(0,0,0,0.4); /* optional for dark overlay */
                    font-size: 1.5rem;
                    ">

                    <img src="{{ asset('images/medipro/MEDIPRO_LOGO_white.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 70px; max-height: 50px;">

                    <p style="font-size:9px;">Turn <b>complex science</b> into <b>standout campaigns</b> <br> with <b>data-driven, brand-aligned</b> content delivery.</p>
                    <a href="{{ route ('mediPro')}}" class="know-more" style="color: #C5C716; text-decoration: none; margin-top: 5px; display: inline-block; font-size:13px;">Know More ›</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="carousel-dots" style="text-align:center; margin-top:15px;">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>
</section>

<section class="m-3 d-block d-md-none">
    <div class="container-fluid">
        <h3 class="text-dark text-center fw-bold">Our Services</h3>

        <div id="ourServicesMobile" class="carousel slide" data-bs-ride="carousel" data-bs-touch="true">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#ourServicesMobile" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#ourServicesMobile" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#ourServicesMobile" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100" src="{{asset('images/medi-pro.jpg')}}" alt="First slide">
                    <div class="card-overlay" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    background: rgba(0,0,0,0.4); /* optional for dark overlay */
                    font-size: 1.5rem;
                    ">

                        <img src="{{ asset('images/medipro/MEDIPRO_LOGO_white.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 70px; max-height: 50px;">

                        <p style="font-size:12px;">Turn <b>complex science</b> into <b>standout campaigns</b> <br> with <b>data-driven, brand-aligned</b> content delivery.</p>
                        <a href="{{ route ('mediPro')}}" class="know-more" style="color: #C5C716; text-decoration: none; margin-top: 5px; display: inline-block; font-size:13px;">Know More ›</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{asset('images/DriveMyResearch.jpg')}}" alt="Second slide">
                    <div class="card-overlay" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    background: rgba(0,0,0,0.4); /* optional for dark overlay */
                    font-size: 1.5rem;
                    ">
                        <img src="{{ asset('images/dmr/DriveMyResearch_Final_Logo_white-final.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 140px; max-height: 50px;">

                        <p style="font-size:12px; text-align:center;">We turn your data into <b>discovery, design, analyze,</b> <br> and <b>publish</b> with total <b>scientific precision</b></p>
                        <a href="{{ route ('dmr')}}" class="know-more" style="color: #C5C716; text-decoration: none; margin-top: 5px; display: inline-block; font-size:13px;">Know More ›</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{asset('images/orci-ai.jpg')}}" alt="Third slide">
                    <div class="card-overlay" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    background: rgba(0,0,0,0.4); /* optional for dark overlay */
                    font-size: 1.5rem;
                    ">
                        <img src="{{ asset('images/orci/Orci_Logo_white.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 60px; max-height: 50px;">

                        <p style="font-size:12px;">AI-powered support for <b>MedTech innovation </b> <br>data curation to <b>regulatory-</b>ready <b>validations</b></p>
                        <a href="{{ route ('orci')}}" class="know-more" style="color: #C5C716; text-decoration: none; margin-top: 5px; display: inline-block; font-size:13px;">Know More ›</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- our services ends -->


<!-- industries we serve section -->
<section class="container my-5 industries-wrapper d-none d-md-block">
    <h2 class="industries-heading fw-bold">Industries We Serve</h2>
    <p class="industries-subheading">Driving Impact Through Precision Communication in Life Sciences</p>

    <div class="industry-scroll-container" data-aos="zoom-in" data-aos-duration="1500">

        <!-- 1 -->
        <div class="industry-box" style="height: 450px;">
            <img src="{{asset ('images/PHARMACEUTICALS.png')}}" alt="Pharma">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">PHARMACEUTICALS</h5>
                    <p>We turn your molecule into a message, and simplify pharma for regulators, HCPs, and patients alike</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
        </div>

        <!-- 2 -->
        <div class="industry-box" style="height: 450px;">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">EMERGING BIOTECH</h5>
                    <p>We help biotech teams narrate innovation with scientific clarity <br> and commercial impact</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
            <img src="{{asset ('images/BIOTECHNOLOGY.png')}}" alt="Biotech">
        </div>

        <!-- 3 -->
        <div class="industry-box" style="height: 450px;">
            <img src="{{ ('images/MEDTECH.png')}}" alt="Life Sciences">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">MEDTECH</h5>
                    <p>We simplify medtech complexity, educate HCPs, support sales, and drive adoption with strategic content</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
        </div>

        <!-- 2 -->
        <div class="industry-box" style="height: 450px;">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">LIFE SCIENCES</h5>
                    <p>We turn your science into a story that builds trust, triggers action and communicates real-world impact</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
            <img src="{{asset('images/LIFE_SCIENCES.png')}}" alt="Biotech">
        </div>



        <!-- You can keep adding more -->

    </div>
</section>
 <!-- for mobile -->
<section class="container my-5 industries-wrapper d-block d-md-none">
    <h2 class="industries-heading fw-bold">Industries We Serve</h2>
    <p class="industries-subheading">Driving Impact Through Precision Communication in Life Sciences</p>

    <section class="pb-4">
  <div class="container dmr-work">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

      <!-- Block 1 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/PHARMACEUTICALS.png') }}" alt="Block 1" class="img-fluid mb-3">
                <h5 style="font-size: 18px;">PHARMACEUTICALS</h5>
                    <p>We turn your molecule into a message, and simplify pharma for regulators, HCPs, and patients alike</p>
        </div>
      </div>

      <!-- Block 2 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/BIOTECHNOLOGY.png') }}" alt="Block 1" class="img-fluid mb-3">
          <h5 style="font-size: 18px;">EMERGING BIOTECH</h5>
                    <p>We help biotech teams narrate innovation with scientific clarity <br> and commercial impact</p>
        </div>
      </div>

      <!-- Block 3 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/MEDTECH.png') }}" alt="Block 1" class="img-fluid mb-3">
          <h5 style="font-size: 18px;">MEDTECH</h5>
                    <p>We simplify medtech complexity, educate HCPs, support sales, and drive adoption with strategic content</p>
        </div>
      </div>

      <!-- Block 4 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/LIFE_SCIENCES.png') }}" alt="Block 1" class="img-fluid mb-3">
          <h5 style="font-size: 18px;">LIFE SCIENCES</h5>
                    <p>We turn your science into a story that builds trust, triggers action and communicates real-world impact</p>
        </div>
      </div>
    </div>
  </div>

</section>
</section>
<!-- industries we serve section ends-->




@endsection