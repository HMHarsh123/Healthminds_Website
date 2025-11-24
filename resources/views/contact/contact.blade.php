@extends('layout.app')
@section('content')

@push('styles')
<style>
  .contact {
    margin-top: 280px;
    line-height: 1.6;
    text-align: left;
    max-width: 700px;
    padding-bottom: 80px;
  }

  .contact h2,
  .contact p,
  .contact a {
    text-align: left;
  }

  .contact h2 {
    font-size: 2rem;
    font-weight: 900;
  }

  .contact p {
    font-size: 1rem;
  }

  /* --- Cards (left column) --- */
  .hm-card {
    padding: 0;
    min-height: 240px;
    border-radius: 15px;
    overflow: hidden;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

  }

  /* optional image-on-right */
  .hm-side-figure img {
    width: 150px;
    height: auto;
    object-fit: contain;
  }

  .hm-cta {
    background: linear-gradient(90deg, #84b11a, #1e6b1b);
    border: 0;
    border-radius: 999px;
    padding: .6rem 1.25rem;
  }

  .hm-cta:hover {
    filter: brightness(1.05);
    color: #fff;
  }

  /* feedback card with image bg */
  .hm-card[style*="background-image"] {
    background-size: cover;
    background-position: center;
  }

  .hm-card-overlay {
    backdrop-filter: saturate(120%) blur(0px);
    border-radius: 16px;
    background: linear-gradient(180deg, rgba(0, 0, 0, .35), rgba(0, 0, 0, .25));
  }

  /* --- Right column hero with floating form --- */
  .hm-hero {
    border-radius: 15px;
    overflow: hidden;
    min-height: 513px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    /* box-shadow: 0 10px 30px rgba(0, 0, 0, .15); */
  }

  /* Floating contact card */
  .hm-form {
    position: absolute;
    right: 24px;
    bottom: 24px;
    left: 24px;
    border-radius: 15px;
  }

  .contactform {
    margin-top: -140px;
    position: relative;
    z-index: 10;
    /* box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); */
  }

  .location-india {
    margin-top: 80px;
  }

  .overlay-img {
    position: absolute;
    top: -80px;
    /* adjust vertical position */
    left: 48%;
    /* center horizontally */
    transform: translateX(-50%);
    z-index: 3;
    width: 60%;
    /* adjust width as needed */
    opacity: 1;
  }

  .overlay-img img {
    width: 100%;
    height: auto;
    border-radius: 15px;
    /* optional rounded corners */
    /* box-shadow: 0 6px 20px rgba(0,0,0,.2); */
  }

  .container.position-relative {
    padding-bottom: 50px;
    /* leaves space below the overlay */
  }


  /* --- Responsive tweaks --- */
  @media (min-width: 992px) {
    .hm-form {
      left: auto;
      width: 420px;
    }

    .hm-hero {
      min-height: 513px;
    }
  }

  /* === MOBILE: keep the form ON the image === */
  @media (max-width: 576px) {

    /* 1) Ensure the hero is tall enough to hold the overlaid card */
    .hm-hero {
      position: relative !important;
      /* anchor for absolute child */
      min-height: 620px !important;
      /* >= card height + breathing room */
      overflow: hidden !important;
      /* keep the overlay edges clean */
    }

    /* 2) Overlay the form on the image */
    .hm-form {
      position: absolute !important;
      left: 50% !important;
      transform: translateX(-50%) !important;
      bottom: 16px !important;
      /* sit near the bottom over the image */
      width: calc(100% - 32px) !important;
      /* responsive gutter */
      max-width: 420px !important;
      /* don’t get too wide */
      z-index: 3 !important;
      /* above the background image */
      margin: 0 !important;
    }

    /* 3) Let the card fit the iframe content */
    .hm-form.card {
      height: auto !important;
      /* kill fixed 340px */
      overflow: visible !important;
    }

    /* 4) Sensible iframe size on mobile */
    .hm-form iframe {
      display: block !important;
      width: 100% !important;
      height: 480px !important;
      /* adjust if you want taller/shorter */
      border: none !important;
    }
  }
</style>
@endpush

<section>
  <div class="container-fluid hero-content position-relative"
    style="background-image: url('{{ asset('/images/HomeContactPage.jpg') }}'); 
           background-size: cover; 
           background-position: center; 
           width: 100%;">
    <div class="container p-4">
      <div class="contact" data-aos="zoom-in" data-aos-duration="1500">
        <h2>Get in Touch</h2>
        <p>
          At HealthMinds, every conversation starts with deep <br> listening because we don’t just offer services, we build <br> what’s meaningful together.
        </p>
      </div>
    </div>
  </div>
</section>


<section class="container-fluid  py-5">
  <div class="container contactform">
    <div class="row g-4 align-items-stretch">

      <div class="col-12 col-lg-6 d-flex flex-column gap-4">
        <!-- Talk to Sales -->
        <a href="mailto:raghav@healthminds.com" style="display: block; text-decoration: none;">
          <div class="hm-card p-4" style="background-image:url('{{ asset('images/contact/raghav.png') }}'); cursor: pointer;">
          </div>
        </a>

        <!-- Feedback -->
        <div class="hm-card"
          style="background-image:url('{{ asset('images/contact/feedback.png') }}');
            background-size: cover; background-position: top; height:250px; cursor:pointer;"
          onclick="window.location.href='{{ route('feedback') }}'">
        </div>




      </div>

      {{-- RIGHT COLUMN --}}
      <div class="col-12 col-lg-6">
        <div class="hm-hero position-relative"
          style="background-image:url('{{ asset('images/contact/contact-us.png') }}');">

          <!-- Floating Contact Card -->
          <div class="hm-form card shadow-lg border-0" style="width: 320px; height: 390px;">
            <iframe aria-label='Ask a Question Form' frameborder="0" style="height:500px;width:99%;border:none;" src='https://forms.zohopublic.in/healthmindsconsultingpvtlt1/form/AskaQuestionForm1/formperma/4bzGWA4TuT5_ibWc8J2DDbZZb0mOYQLZGKjTRTKOkIA'></iframe>
            <!-- <div class="card-body">
              <h4 class="fw-bold text-center mb-0">Contact</h4>

              <form>
                <div class="row g-3">
                  <div class="col-12">
                    <input type="text" class="form-control" placeholder="Your name">
                  </div>
                  <div class="col-12">
                    <input type="text" class="form-control" placeholder="email">
                  </div>
                  <div class="col-12 col-md-6">
                    <input type="email" class="form-control" placeholder="+91-XXXXXXXXXX">
                  </div>
                  <div class="col-12 col-md-6">
                    <input type="tel" class="form-control" placeholder="Company name">
                  </div>
                  <div class="col-12">
                    <select class="form-select p-o" placeholder="Select Region">
                      
                      <option>India</option>
                      <option>APAC</option>
                      <option>EMEA</option>
                      <option>Americas</option>
                    </select>
                  </div>

                  <div class="col-12">
                    <textarea rows="4" class="form-control" placeholder="Briefly describe your query"></textarea>
                  </div>
                  <div class="col-12 ps-5">
                    <a href="#" class="btn btn-talk px-4 py-2">Talk to Our Expert</a><br>
                  </div>
                </div>
              </form>

            </div> -->
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="container-fluid py-5">
  <div class="container position-relative">

    <!-- Overlay Image -->
    <div class="overlay-img text-center">
      <img src="{{ asset('images/location/map.png') }}" alt="Top Overlay" class="img-fluid rounded">
    </div>

    <!-- Two columns under overlay -->
    <div class="row g-3 mt-5">

      <!-- Left column: one image -->
      <div class="col-12 col-md-7 location-india">
        <picture>
          <!-- mobile image -->
          <source srcset="{{ asset('images/location/india-mobile.jpg') }}" media="(max-width: 576px)">
          <!-- default / desktop image -->
          <img src="{{ asset('images/location/india.jpg') }}" alt="India" class="img-fluid w-100 rounded">
        </picture>
      </div>

      <div class="col-12 col-md-5 d-flex flex-column  gap-3 gap-md-5 location-bahrain-singapore">
        <picture>
          <source srcset="{{ asset('images/location/india-mobile.jpg') }}" media="(max-width: 576px)">
          <img src="{{ asset('images/location/bahrain.jpg') }}" alt="Bahrain" class="img-fluid w-100 rounded">
        </picture>

        <picture>
          <source srcset="{{ asset('images/location/india-mobile.jpg') }}" media="(max-width: 576px)">
          <img src="{{ asset('images/location/singapore.jpg') }}" alt="Singapore" class="img-fluid w-100 rounded">
        </picture>
      </div>


    </div>

  </div>
</section>





@endsection