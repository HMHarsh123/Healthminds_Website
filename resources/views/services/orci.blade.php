@extends('layout.app')
@section('content')

@push('styles')
<style>
    .orci {
        display: flex;
        justify-content: center;
        margin-top: 400px;
        color: white;
        text-align: center;
    }

    .orci h2 {
        font-size: 2rem;
        font-weight: 700;

    }

    .orci h2 span {
        font-size: 2.2rem;
        font-weight: 800;

    }

    .counter .counter-number {
        margin-top: 250px;
    }

    .orci1 h5 {
        text-align: center;
        font-size: 1rem;
    }

    .orci1 p {
        font-size: 0.7rem;
    }
    .orci_ai{
        text-align: center;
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

    @media only screen and (max-width: 575px) {

        .counter p {
            font-size: 12px;
        }

        .counter .text-center {
            gap: 10px;
        }
    }
</style>
@endpush

<section>
    <div class="container-fluid hero-content position-relative"
        style="background-image: url('{{ asset('/images/orci/orci-banner.png') }}'); background-size: cover; background-position: top; height: auto; width: 100%">
        <div class="container row w-100">
            <div class="orci">
                <h2>ACCELERATING <br><span>MEDICAL AI</span> WITH <span>SCIENCE & DATA</span></h2>
            </div>
            <div class="orci_ai"><a href="https://orci.ai/" class="btn btn-talk px-4 py-2">Explore ORCI</a><br></div>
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
    <div class="container-fluid hero-content counter position-relative"
        style="background-image: url('{{ asset('/images/orci/orci1.png') }}'); background-size: cover; background-position: bottom; height: auto; width: 100%">
        <div class="container row me-0 w-100 text-dark">
            <div class="col-12 col-md-6 d-flex text-center">
                <div>
                    <div class="counter-number px-lg-5" data-target="3">0</div>
                    <p>Countries</p>
                </div>
                <div>
                    <div class="counter-number px-lg-5" data-target="5">0</div>
                    <p>Institutions</p>
                </div>
                <div>
                    <div class="counter-number px-lg-5" data-target="8">0</div>
                    <p>Years of brexperience</p>
                </div>
                <div>
                    <div class="counter-number px-lg-5" data-target="15">0</div>
                    <p>Projects</p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="col text-dark text-center logo pt-5">
                    <img src="{{ asset('images/orci/orci-logo.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 100px;">
                    <div class="d-flex text-center align-items-center justify-content-center flex-column mt-2">
                        <p>At a time when artificial intelligence is gradually <br> permeating into healthcare, we are determined to fill <br> the voids and accelerate AI healthcare development. <br><br> <span style="font-weight: 700;">We have the same mission as yours... together we <br>will improve healthcare</span> </p>
                    </div>
                </div>
            </div>
        </div>

</section>

<div class="container orci1">
     <div class="text-center text-dark mt-3">
        <h4 style="font-weight: 900;">TURNING REAL-WORLD INSIGHTS INTO LIFE- <br>SAVING INNOVATION.</h4>
    </div> 

    <div class="row row-cols-1 row-cols-md-3 pt-3 ">
        <div class="col text-dark text-center logo ">
            <img src="{{ asset('images/orci/orci.ai-1.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
            <div class="d-flex text-center align-items-center justify-content-center flex-column mt-2">
                <h5>Scientific <br> Backbone</h5>
                <p>From clinician behavior to patient <br> outcomes. We transform complex <br> medical insights into AI-ready <br> intelligence.</p>
            </div>
        </div>
        <div class="col text-dark text-center logo">
            <img src="{{ asset('images/orci/orci.ai-2.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
            <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                <h5>Real World <br> Data</h5>
                <p>Sharp analytics, compelling visuals, <br> and contextual storytelling that fuel <br>smarter algorithms.</p>
            </div>
        </div>
        <div class="col text-dark text-center logo">
            <img src="{{ asset('images/orci/orci.ai-3.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
            <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                <h5>Validation <br> Support</h5>
                <p>Clinical-grade validation for AI, trusted <br>by healthcare professionals, clear to <br>patients.</p>
            </div>
        </div>
    </div>

    <div class="text-center text-dark mb-4">
        <h5 style="font-weight: 700;">High-science for HCPs. Human language for patients</h5>
        <!-- <button type="button" class="btn btn-warning mt-2" style="  width: 190px;
      height: 35px;
      border-radius: 10px;
      border: 0;
      background: linear-gradient(#C5C716, #383838);
      color: #fff;">Partner with US</button> -->
    </div>

</div>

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