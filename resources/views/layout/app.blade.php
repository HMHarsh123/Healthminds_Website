<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>HealthMinds</title>

  <!--font awesome -->
  <!-- Font Awesome (correct) -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Bootstrap CSS -->
   
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">



  <!-- Your custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
  <link rel="stylesheet" href="{{ asset('css/media.css') }}">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

  @stack('styles')
  <style>
    /* Light blur so links stay readable over hero/video */
    .hm-navbar {
      background: rgba(0, 0, 0, 0);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border-radius: 12px;
    }

    /* Make links clearly visible in dark nav */
    .navbar-dark .navbar-nav .nav-link {
      color: #fff;
      opacity: .9;
    }

    .navbar-dark .navbar-nav .nav-link:hover,
    .navbar-dark .navbar-nav .nav-link:focus {
      color: #fff;
      opacity: 1;
    }

    /* Contact button: force white text over gradient */
    .hm-contact-btn {
      width: 190px;
      height: 35px;
      border-radius: 10px;
      border: 0;
      background: linear-gradient(#C5C716, #383838);
      color: #fff;
    }

    .hm-contact-btn span {
      color: #fff;
    }

    /* Mobile styles */
    @media (max-width: 991.98px) {

      /* Stronger background behind collapsed menu */
      .hm-navbar {
        background: rgba(0, 0, 0, 0.85);
      }

      /* Make the dropdown panel readable & touch-friendly */
      .navbar-collapse {
        background: rgba(0, 0, 0, 0.9);
        border-radius: 12px;
        padding: .75rem;
        margin-top: .5rem;
      }

      .navbar-nav .nav-link {
        padding: .6rem .75rem;
        font-size: 1rem;
      }

      /* Dark dropdown in mobile too */
      .dropdown-menu {
        background: #111;
        border: 0;
        margin: .25rem 0 .5rem;
      }

      .dropdown-item {
        color: #fff;
      }

      .dropdown-item:hover {
        background: rgba(255, 255, 255, .08);
      }
    }
     /* @media (min-width: 992px) {
  .shift-left {
    margin-left: 210px;
  }
} */


  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark position-absolute w-100 z-3 hm-navbar" style="margin-top:20px;">
    <div class="container">
      <!-- Brand -->
      <a class="navbar-brand ms-3" data-aos="fade-down" data-aos-delay="400" href="{{ route('index') }}">
        <img src="{{ asset('images/hmlogo.png') }}" alt="HealthMinds Logo" height="40">
      </a>

      <!-- Toggler (right aligned) -->
      <button class="navbar-toggler ms-auto" type="button"
        data-bs-toggle="collapse" data-bs-target="#mainNavbar"
        aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Collapsible menu -->
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav shift-left ms-auto  mb-2 mb-lg-0">
          <li class="nav-item mx-lg-2" data-aos="fade-down" data-aos-delay="600">
            <a class="nav-link"  href="{{ route ('ourJourney')}}">Who Are We</a>
          </li>

          <li class="nav-item dropdown mx-lg-2" data-aos="fade-down" data-aos-delay="800">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
              Services
            </a>
            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="{{ route('mediPro') }}">Medipro</a></li>
              <li><a class="dropdown-item" href="{{ route('dmr') }}">Dr.ive MyResearch</a></li>
              <li><a class="dropdown-item" href="{{ route('orci') }}">Orci.ai</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown mx-lg-2" data-aos="fade-down" data-aos-delay="1000">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
              Insights Corner
            </a>
            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="{{ route('insight_Corner') }}">Insights Corner</a></li>
              <li><a class="dropdown-item" href="{{ route('choose_team') }}">Choose Your Team</a></li>
              <li><a class="dropdown-item" href="{{route('career_details')}}">Career_details</a></li>
              <li><a class="dropdown-item" href="#">Whitepapers</a></li>
            </ul>
          </li>

          <li class="nav-item mx-lg-2" data-aos="fade-down" data-aos-delay="1200">
            <a class="nav-link" href="{{route('career_page')}}">Careers</a>
          </li>

          <li class="nav-item ms-lg-3" data-aos="fade-down" data-aos-delay="1400">
            <a href="{{ route('contact') }}" class="btn hm-contact-btn px-4 py-2 d-flex align-items-center justify-content-center">
              <span>Contact Us</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- Main Content -->
  @yield('content')

  <!-- Tell Us What You Want Section -->
  <section class="connect-section text-white d-flex align-items-center"
    style="background-image: url('/images/tellUsWhatYouWant.jpg'); 
                  background-size: cover; 
                  background-position: center; 
                  background-repeat: no-repeat; 
                  height: 200px; width: 100%;">
    <div class="container">
      <div class="row justify-content-start">
        <div class="col-md-12 text-start">
          <div class="d-flex align-items-center flex-wrap gap-3">

            <!-- Headings -->
            <div class="heading" style="display: flex; flex-direction: column; line-height: 0.5;">

              <img src="{{ asset('images/rest.png') }}" alt="" style="margin-top: -20px; margin-bottom: -20px; width: 200px; height: auto; margin-left: 40px">
            </div>

            <!-- CTA Button -->
            <a href="{{route('contact')}}" class="btn btn-connect rounded lets_connect"
              style="
                 width: 200px;
                 height: 40px;
                 display: flex;
                 align-items: center;
                 justify-content: center;
                 text-decoration: none;
                 font-weight: bold;
               ">
              <img src="{{asset ('images/lets_connect.png')}}" alt="" style="border-radius: 20px; width: 150px;">
            </a>

          </div>
        </div>
      </div>
    </div>
  </section>

  @include('layout.footer')

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/index.js') }}"></script>
  @stack('scripts')

</body>

</html>