@extends('layout.app')
@section('content')

@push('styles')
<style>
  .dmr {
    margin-top: 230px;
    line-height: 5px;
  }

  .dmr h2 {
    font-size: 2rem;
    font-weight: 700;
  }

  .dmr-work h5 {
    font-size: 1rem;
    font-weight: 800;
  }

  .dmr-work p {
    font-size: 0.7rem;
    /* font-weight: 800; */
  }

  .one-stop {
    font-size: 4rem;
    font-weight: 900;
    line-height: 0.8;
  }

  .solution {
    font-size: 40px;
    font-weight: 500;
  }

  .publication {
    font-size: 23px;
    font-weight: 500;
    line-height: 0.8;
  }
  .subnav-link {
  color: #000;
  font-weight: 600;
  position: relative;
  padding: 8px 12px;
  transition: all 0.2s ease-in-out;
}

.subnav-link:hover,
.subnav-link:focus {
  color: #000;
  text-decoration: none;
  box-shadow: 0 4px 8px rgba(0,0,0,0.25);
  border-radius: 4px;
}

/* Active state when you're on that page */
.subnav-link.active {
  box-shadow: 0 4px 8px rgba(0,0,0,0.35);
  font-weight: 700;
  background: #f8f9fa; /* light background highlight (optional) */
  border-radius: 4px;
}



  @media screen and (min-width: 997px) {
    .dmr h2 {
      padding-left: 66%;
      /* instead of 835px */
    }

    .dmr h2 span {
      padding-left: 12%;
      /* instead of 53px */
    }

    .dmr h1 {
      padding-left: 70%;
      /* instead of 888px */
      font-weight: 900;
    }
  }
</style>
@endpush

<section>
  <div class="container-fluid hero-content position-relative"
    style="background-image: url('{{ asset('/images/dmr/Dmr-banner.png') }}'); background-size: cover; background-position: center; height: auto; width: 100%">
    <div class="container row w-100" style="padding-bottom: 150px;">
      <div class="dmr">
        <h2>DRIVE <br> <span>MY</span></h2>
        <h1>RESEARCH</h1>

      </div>
    </div>
  </div>

</section>

<section id="subnav" class="container-fluid bg-white shadow-sm sticky-top" style="z-index:1030;">
  <div class="container">
    <div class="row">
      <div class="col-12 d-flex text-dark my-3">

        <!-- Medipro -->
        <a href="{{ route('mediPro') }}" 
           class="subnav-link px-3 text-decoration-none {{ request()->routeIs('mediPro') ? 'active' : '' }}">
          MEDIPRO
        </a>

        <!-- Drive My Research -->
        <a href="{{ route('dmr') }}" 
           class="subnav-link px-1 text-decoration-none {{ request()->routeIs('dmr') ? 'active' : '' }}">
          Drive.my Research
        </a>

        <!-- Orci.ai -->
        <a href="{{ route('orci') }}" 
           class="subnav-link px-3 text-decoration-none {{ request()->routeIs('orci') ? 'active' : '' }}">
          Orci.AI
        </a>

      </div>
    </div>
  </div>
</section>


<section>
  <div class="container-fluid">
    <div class="container">
      <div class="showcase medipro" style="max-height: 800px; padding: 20px;">

        <!-- Section header -->
        <div class="text-dark text-center py-2">
          <img src="{{ asset('images/dmr/dmr-logo.png') }}" alt="SHOWCASE"
            style="max-width: 250px; height: auto;">
          <p class="pt-3">
            Work with experts who understand science, speak your language, and care about your outcomes.
            Let’s bring your research to life — ethically, efficiently, and excellently.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pb-4">
  <div class="container dmr-work">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

      <!-- Block 1 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/dmr/journal.png') }}" alt="Block 1" class="img-fluid mb-3">
          <h5>JOURNAL <br> SUBMISSION</h5>
          <p class="mb-0">From formatting to submission, we align with journal guidelines so your paper is reviewer-ready from day one.</p>
        </div>
      </div>

      <!-- Block 2 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/dmr/valid.jpg') }}" alt="Block 1" class="img-fluid mb-3">
          <h5>PLAGIARISM<br>CHECK</h5>
          <p class="mb-0">Cut through the uncertainty with plagiarism screening to keep your paper ethically sound.</p>
        </div>
      </div>

      <!-- Block 3 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/dmr/pre-market.jpg') }}" alt="Block 1" class="img-fluid mb-3">
          <h5>SUBSTANTIVE <br> EDITING</h5>
          <p class="mb-0">Our editors refine language, structure, and flow so reviewers focus on your research, not distractions.</p>
        </div>
      </div>

      <!-- Block 4 -->
      <div class="col">
        <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
          <img src="{{ asset('images/dmr/launch.jpg') }}" alt="Block 1" class="img-fluid mb-3">
          <h5>STATISTICAL <br> ANALYSIS</h5>
          <p class="mb-0">We transform raw data into statistically sound, reviewer-approved results.</p>
        </div>
      </div>
    </div>
    <div class="my-4 text-center d-flex justify-content-center">
      <button type="button" class="btn btn-warning mt-2"
        style="width: 200px; height: 40px; border-radius: 5px; border: 0;
                 background: linear-gradient(#C5C716, #383838); color: #fff;"
        onclick="window.location.href='/partner';">
        Explore JournalGrid
      </button>
    </div>
  </div>

</section>

<section class="container-fluid">
  <div class="row g-0 m-0 p-0">
    <!-- Left column -->
    <div class="col-12 col-md-3">
      <div class="mb-4 d-flex justify-content-center">
        <img src="{{ asset('images/dmr/journal-logo.jpg') }}" alt="SHOWCASE"
          style="max-width: 230px; height: auto;">
      </div>
      <div class="my-4 text-dark d-flex justify-content-center">
        <p style="margin-top: 100px;">
          <span class="one-stop">ONE <br> STOP </span><br>
          <span class="solution">Solution</span><br>
          <span class="publication">For Your <br> Publication Needs</span>
        </p>
      </div>
    </div>

    <!-- Right column -->
    <div class="col-12 col-md-9">
      <div class="mb-4 d-flex justify-content-end">
        <img src="{{ asset('images/dmr/Journal-grid-head.jpg') }}" alt="SHOWCASE"
          style="max-width: 100%; height: auto;">
      </div>
    </div>
  </div>
</section>
<section class="container-fluid">
  <div class="row g-0 m-0 p-0">
    <!-- Left column -->
    <div class="col-12 col-md-3">
      <div class="my-4 d-flex justify-content-center">
        <button type="button" class="btn btn-warning mt-2"
          style="width: 200px; height: 40px; border-radius: 5px; border: 0;
                 background: linear-gradient(#C5C716, #383838); color: #fff;"
          onclick="window.location.href='/partner';">
          Explore JournalGrid
        </button>
      </div>
    </div>

    <!-- Right column -->
    <div class="col-12 col-md-9 text-center text-dark py-4">
      <p>We bring science, strategy, and smart tech together to help your publication earn <br> trust and citations.</p>
    </div>
  </div>
</section>

<script>
  const subnav = document.getElementById('subnav');
  const offsetTop = subnav.offsetTop; // distance from top of page

  window.addEventListener('scroll', () => {
    if (window.scrollY >= offsetTop) {
      subnav.style.position = 'fixed';
      subnav.style.top = '0';
      subnav.style.left = '0';
      subnav.style.right = '0';
      subnav.style.width = '100%';
    } else {
      subnav.style.position = 'static'; // normal flow again
    }
  });
</script>


@endsection