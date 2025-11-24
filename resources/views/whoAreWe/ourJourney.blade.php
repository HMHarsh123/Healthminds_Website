@extends('layout.app')

@push('styles')
<style>
:root{
      --radius: 28px;
      --shadow: 0 14px 40px rgba(0,0,0,.25);
      --overlay-dark: linear-gradient(180deg, rgba(0,0,0,.10) 0%, rgba(0,0,0,.45) 55%, rgba(0,0,0,.65) 100%);
    }

    body{ font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }

    .values-wrap{ max-width: 1200px; }

    .value-card{
      position: relative;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
      background: #000;
      color: #fff;
      isolation: isolate;
    }

    /* Use background images for perfect cover + rounded corners */
    .value-bg{
      position: absolute; inset: 0;
      background-size: cover; background-position: center;
      transform: scale(1.02); /* tiny scale helps avoid hairline borders on some GPUs */
      filter: saturate(1.05) contrast(1.02);
      z-index: 0;
    }

    .value-overlay{
      position: absolute; inset: 0;
      background: var(--overlay-dark);
      z-index: 1;
    }

    .value-body{
      position: relative;
      z-index: 2;
      padding: clamp(18px, 3vw, 28px);
      display: grid;
      align-content: end;
      height: 100%;
    }

    .value-title{
      font-weight: 800;
      letter-spacing: .01em;
      line-height: 1;
      margin: 0 0 .35rem 0;
      font-size: clamp(28px, 3.3vw, 40px);
    }

    .value-text{
      margin: 0;
      font-size: clamp(.9rem, 1.2vw, 1rem);
      line-height: 1.35;
      opacity: .95;
      max-width: 34ch;
    }

    /* Layout sizing */
    .value-tall{ min-height: 520px; }
    .value-short{ min-height: 245px; }

    /* Nice hover lift (desktop only) */
    @media (hover:hover){
      .value-card{ transition: transform .2s ease, box-shadow .2s ease; }
      .value-card:hover{ transform: translateY(-4px); box-shadow: 0 18px 50px rgba(0,0,0,.28); }
    }

    /* Responsive tweaks */
    @media (max-width: 991.98px){
      .value-tall{ min-height: 420px; }
      .value-short{ min-height: 220px; }
    }
    @media (max-width: 575.98px){
      .value-tall{ min-height: 340px; }
      .value-short{ min-height: 200px; }
      .value-text{ max-width: 100%; }
    }

  .our-journey h2 {
    /* margin-top: 150px; */
    font-size: 2.5rem;
    font-weight: 800;
    line-height: 0.9;
  }

  /* Stage */
  .hero-content {
    overflow: hidden;
    /* min-height:100vh;                full screen */
    display: flex;
    align-items: center;
    /* vertically center active slide */
    background-size: cover;
    background-position: top;
    width: 100%;
  }

  /* Each step (wrap the content card) */
  .slide {
    display: none;
  }

  .slide.active {
    display: block;
  }

  /* Enter/exit animation for the inner content */
  .slide .contact {
    color: #fff;
    opacity: 0;
    transform: translateX(-40px);
    transition: transform .6s ease, opacity .6s ease;
    will-change: transform, opacity;
  }

  .slide.active .contact {
    opacity: 1;
    transform: translateX(0);
  }
</style>
@endpush

@section('content')
<section>
  <div class="container-fluid hero-content position-relative"
    id="stepHero"
     style="background-image:url('{{ asset('/images/whoweare/whoweare.jpg') }}');
            background-size:cover;background-position:top;width:100%;
            min-height:450px; align-items:flex-end; padding-bottom:40px;overflow:hidden;">

    <!-- Slide 1 -->
    <div class="container p-4 slide our-journey">
      <div class="col-12 col-md-4">
        <div class="contact text-left">
          <h2>Our <br> Journey <span style="color:#C5C716;">2014</span> <br>
            <hr style=" border :4px solid white;">
          </h2>
          <p>
            FROM SPARK TO START <br><span style="font-size: 17px;"> It all began in 2014,  when our founders ignited a vision to excel in high-impact medical communication.</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="container p-4 slide">
      <div class="col-12 col-md-6">
        <div class="contact text-left">
          <h2>Our <br> Journey <span style="color:#C5C716;">2019</span> <br>
            <hr style=" border :4px solid white;">
          </h2>
          <p>
            FROM SPARK TO START <br><span style="font-size: 17px;"> It all began in 2014,  when our founders ignited a vision to excel in high-impact medical communication.</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="container p-4 slide">
      <div class="col-12 col-md-6">
        <div class="contact">
          <h2>Our <br> Journey 2014 <br>
            <hr style=" border :4px solid white;">
          </h2>
          <p>
            FROM SPARK TO START It all began in 2014, <br> <span style="font-size: 17px;">when our founders ignited a vision to excel in high-impact medical communication.</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Slide 4 -->
    <div class="container p-4 slide">
      <div class="col-12 col-md-6">
        <div class="contact">
          <h2>Our <br> Journey 2014 <br>
            <hr style=" border :4px solid white;">
          </h2>
          <p>
            FROM SPARK TO START It all began in 2014, <br> <span style="font-size: 17px;">when our founders ignited a vision to excel in high-impact medical communication.</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Slide 5 -->
    <div class="container p-4 slide">
      <div class="col-12 col-md-6">
        <div class="contact">
          <h2>Our <br> Journey 2014 <br>
            <hr style=" border :4px solid white;">
          </h2>
          <p>
            FROM SPARK TO START It all began in 2014, <br> <span style="font-size: 17px;">when our founders ignited a vision to excel in high-impact medical communication.</span>
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

<section class="py-4 py-md-5">
    <div class="container values-wrap">
      <!-- Optional section title -->
      <h2 class="text-center fw-bold mb-4 d-none">Core Values</h2>

      <div class="row g-4 align-items-stretch">
        <!-- LEFT: big card -->
        <div class="col-lg-7">
          <article class="value-card value-tall">
            <!-- Replace with your image -->
            <div class="value-bg" style="background-image:url('images/whoweare/quality.jpg'); background-size:cover;background-position:top;"></div>
            <div class="value-overlay"></div>
            <div class="value-body">
              <h3 class="value-title">QUALITY</h3>
              <p class="value-text">
                Quality isn’t a box we tick; it’s how we think. Across content, collaboration, and compliance, our
                commitment runs deep—right through to the final approval.
              </p>
            </div>
          </article>
        </div>

        <!-- RIGHT: two stacked cards -->
        <div class="col-lg-5 d-flex flex-column gap-4">
          <article class="value-card value-short">
            <div class="value-bg" style="background-image:url('images/whoweare/INTEGRITY.jpg'); background-size:cover;background-position:top;"></div>
            <div class="value-overlay"></div>
            <div class="value-body">
              <h3 class="value-title">INTEGRITY</h3>
              <p class="value-text">
                We do what’s right—with data, with compliance, and with our word.
              </p>
            </div>
          </article>

          <article class="value-card value-short">
            <div class="value-bg" style="background-image:url('images/whoweare/excellence.jpg'); background-size:cover;background-position:top;"></div>
            <div class="value-overlay"></div>
            <div class="value-body">
              <h3 class="value-title">EXCELLENCE</h3>
              <p class="value-text">
                Our excellence isn’t a claim. It’s the result of consistency, clarity, and character.
              </p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const stage = document.getElementById('stepHero');
    const slides = Array.from(stage.querySelectorAll('.slide'));

    // Start with NO slide shown; first scroll will reveal slide 0
    let index = -1;
    let busy = false; // throttle to avoid multi-trigger
    const HOLD = 650; // ms between steps
    const SWIPE_MIN = 30; // px to count as swipe

    function setActive(i) {
      slides.forEach((s, idx) => s.classList.toggle('active', idx === i));
    }

    function next() {
      if (busy || index >= slides.length - 1) return;
      busy = true;
      index++;
      setActive(index);
      setTimeout(() => busy = false, HOLD);
    }

    function prev() {
      if (busy || index <= -1) return;
      busy = true;
      index--;
      setActive(index);
      setTimeout(() => busy = false, HOLD);
    }

    // Ensure stage fills viewport to catch scroll
    function ensureVH() {
      stage.style.minHeight = window.innerHeight + 'px';
    }
    ensureVH();
    window.addEventListener('resize', ensureVH);

    // Wheel/trackpad scrolling (only intercept when we can step)
    stage.addEventListener('wheel', function(e) {
      const dir = (e.deltaY || e.detail || 0) > 0 ? 1 : -1;

      if (dir > 0) {
        if (index < slides.length - 1) {
          e.preventDefault();
          next();
        }
        // else: allow default to scroll past the hero
      } else {
        if (index >= 0) {
          e.preventDefault();
          prev();
        }
        // else: allow default to scroll to previous page content
      }
    }, {
      passive: false
    });

    // Keyboard support (Up/Down/Page keys)
    window.addEventListener('keydown', function(e) {
      if (['ArrowDown', 'PageDown', ' '].includes(e.key)) {
        if (index < slides.length - 1) {
          e.preventDefault();
          next();
        }
      } else if (['ArrowUp', 'PageUp'].includes(e.key)) {
        if (index >= 0) {
          e.preventDefault();
          prev();
        }
      }
    });

    // Touch swipe (vertical)
    let tsY = null;
    stage.addEventListener('touchstart', (e) => {
      tsY = e.touches[0].clientY;
    }, {
      passive: true
    });
    stage.addEventListener('touchend', (e) => {
      if (tsY == null) return;
      const dy = tsY - (e.changedTouches[0]?.clientY || tsY);
      if (Math.abs(dy) < SWIPE_MIN) {
        tsY = null;
        return;
      }

      if (dy > 0) { // swipe up -> next
        if (index < slides.length - 1) {
          e.preventDefault?.();
          next();
        }
      } else { // swipe down -> prev
        if (index >= 0) {
          e.preventDefault?.();
          prev();
        }
      }
      tsY = null;
    }, {
      passive: false
    });

    // If page loads already scrolled into the hero (rare), keep index = -1
    // so user’s first scroll still reveals the first slide.
  });
</script>
@endpush