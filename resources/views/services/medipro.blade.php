@extends('layout.app')
@section('content')

@push('styles')
<style>
    .medipro-img {
        background: url('/images/medipro/medipro-banner1.jpg') center center / cover no-repeat;
        min-height: 560px;
    }

    .medipro {
        padding-top: 360px;
    }

    .medipro h1 {
        font-size: 2rem;
        font-weight: 900;
    }

    .medipro1 h1 {
        font-size: 2rem;
        font-weight: 900;
    }

    .medipro p {
        font-size: 1rem;
    }

    .medipro1 h5 {
        font-size: 0.9rem;
        text-align: center;
    }

    .medipro1 p {
        font-size: 0.6rem;
        text-align: center;
    }

    .medi-work h1 {
        font-size: 2rem;
        font-weight: 900;
    }

    .medi-work p {
        font-size: 0.5rem;
    }

    .showcase h1 {
        font-size: 2rem;
        font-weight: 900;
    }

    .showcase p {
        font-size: 1rem;
    }
    .showcase .row h5 {
        font-size: 13px;
        /* font-weight: 700; */
    }

    .showcase .row p {
        font-size: 0.5rem;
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
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
        border-radius: 4px;
    }

    /* Active state when you're on that page */
    .subnav-link.active {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.35);
        font-weight: 700;
        background: #f8f9fa;
        /* light background highlight (optional) */
        border-radius: 4px;
    }

    @media only screen and (max-width: 575px) {
        .medipro-img {
            height: 50vh !important;
            /* Reduce height to half viewport */
            background-position: center top;
            /* Adjust position */
        }

        .medipro h1 {
            font-size: 1rem;
        }

        .medipro p {
            font-size: 0.7rem;

        }

        /* .medipro {
            padding-top: 220px;
        } */
    }
</style>
@endpush
<!-- hero image medipro start -->
<div class="container-fluid p-0 medipro-img">
    <div class="row h-100 py-2 g-0">
        <div class="medipro col d-flex flex-column justify-content-center align-items-center text-white text-center">
            <h1>MEDIPRO</h1>
            <p>
                <span style=" display: inline-block;">
                    We turn therapeutic expertise into compliant, market-ready narratives, so your campaigns don’t just inform, they drive decisions.
                </span>
            </p>
            <a href="{{route('contact')}}" class="btn btn-talk px-4 py-2">Talk to Our Expert</a><br>
        </div>
    </div>
</div>


<!-- hero image mediro end  -->

<!-- services navbar start -->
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

<!-- services navbar end -->

<!-- what we do in medipro start -->
<div class="container-fluid py-5"
    style="background: url('{{asset('/images/medipro/medipro-banner2.png')}}') center center / cover no-repeat; height:auto;max-width:100%;">
    <div class="container medipro1">
        <h1 class="text-light text-center py-3">WHAT WE BRING TO THE TABLE</h1>
        <div class="row row-cols-2 row-cols-md-3 ">
            <div class="col text-light text-center logo ">
                <img src="{{ asset('images/medipro/medipor1.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
                <div class="d-flex text-center align-items-center justify-content-center flex-column mt-2">
                    <h5>Campaign <br> Conceptualization</h5>
                    <p>From HCP behaviors to patient <br> insights—we shape ideas that matter.</p>
                </div>
            </div>
            <div class="col text-light text-center logo">
                <img src="{{ asset('images/medipro/medipor2.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
                <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                    <h5>Creative <br> Strategy</h5>
                    <p>Smart taglines. Sharp visuals. <br>Storytelling that sticks.</p>
                </div>
            </div>
            <div class="col text-light text-center logo">
                <img src="{{ asset('images/medipro/medipor3.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
                <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                    <h5>Content <br> Engine</h5>
                    <p>High-science for HCPs. Human <br> language for patients</p>
                </div>
            </div>
            <div class="col text-light text-center logo">
                <img src="{{ asset('images/medipro/medipor4.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
                <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                    <h5>Creative <br> Development</h5>
                    <p>Visuals and designs aligned with <br>content and compliance.</p>
                </div>
            </div>
            <div class="col text-light text-center logo">
                <img src="{{ asset('images/medipro/medipor5.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
                <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                    <h5>MLR <br> Support</h5>
                    <p>Streamlined reviews with built-in <br> checklists and faster turnarounds.</p>
                </div>
            </div>
            <div class="col text-light text-center logo">
                <img src="{{ asset('images/medipro/medipor6.png') }}" alt="Campaign Conceptualization" class="img-fluid" style="max-width: 50px;">
                <div class="d-flex align-items-center justify-content-center flex-column mt-2">
                    <h5>Modular <br> Deliverables</h5>
                    <p>Slide decks, infographics, profilers, patient <br> handouts, digital ads, product brochures.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- what we do in medipro ends -->

<section class="pb-5">
    <div class="container medi-work">
        <h1 class="text-dark text-center pt-4">NOT JUST ANOTHER CONSULTING FIRM. <br> HERE’S WHY?</h1>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <!-- Block 1 -->
            <div class="col">
                <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                    <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                    <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                    <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                </div>
            </div>

            <!-- Block 2 -->
            <div class="col">
                <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
                    <img src="{{ asset('images/medipro/medipro8.png') }}" alt="Block 1" class="img-fluid mb-3">
                    <h5 class="text-center text-md-start">WE SPEAK YOUR SCIENCE</h5>
                    <p class="mb-0 text-center text-md-start">We embed ourselves in your disease area to speak the language your KOLs, MSLs, and HCPs trust.</p>
                </div>
            </div>

            <!-- Block 3 -->
            <div class="col">
                <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
                    <img src="{{ asset('images/medipro/medipro9.png') }}" alt="Block 1" class="img-fluid mb-3">
                    <h5 class="text-center text-md-start">COMPLIANCE FROM DAY ONE</h5>
                    <p class="mb-0 text-center text-md-start">With every draft, we think two steps ahead of MLR, so you save time, not just effort.</p>
                </div>
            </div>

            <!-- Block 4 -->
            <div class="col">
                <div class="h-100 text-left text-dark bg-light p-3 m-2 rounded shadow-sm">
                    <img src="{{ asset('images/medipro/medipro10.png') }}" alt="Block 1" class="img-fluid mb-3">
                    <h5 class="text-center text-md-start">BUILT TO SCALE WITH YOU</h5>
                    <p class="mb-0 text-center text-md-start">From core visuals to omnichannel rollouts, we design assets that flex across formats and functions without rewriting your story every time.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- showcase start -->

<div class="container-fluid pt-3" style="background-color: #F3F3F3;">
    <div class="container">
        <div class="showcase medi-pro">
            <div class="text-dark text-center py-2">
                <h1>SHOWCASE</h1>
                <p>Science-backed content meets standout creativity. We fuse strategy, medical accuracy, and bold design <br> to bring your brand's scientific story to life.</p>
            </div>

            <div style="max-height: 800px; overflow-y: auto; overflow-x: hidden; padding: 20px;">
                <!-- Responsive grid using flexbox -->
                <div class="row">
                    <section class="pb-4">
                        <div class="container dmr-work">
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                                <!-- Block 1 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>

                                <!-- Block 2 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>

                                <!-- Block 3 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>

                                <!-- Block 4 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="row">
                    <section class="pb-4">
                        <div class="container dmr-work">
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                                <!-- Block 1 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>

                                <!-- Block 2 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>

                                <!-- Block 3 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>

                                <!-- Block 4 -->
                                <div class="col">
                                    <div class="h-100 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                        <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 1" class="img-fluid mb-3">
                                        <h5 class="text-center text-md-start">STRATEGY BEHIND ALL YOUR CONTENT</h5>
                                        <p class="mb-0 text-center text-md-start">Every asset starts with market insight, audience behavior, and brand alignment, not just a brief.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </section>


                </div>
            </div>
        </div>
    </div>

</div>
<!-- showcase end -->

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