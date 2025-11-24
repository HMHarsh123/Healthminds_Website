@extends('layout.app')
@section('content')

@push('styles')

<style>
    .choose_team {
        margin-top: 200px;
    }

    .choose_team h2 {
        font-size: 2rem;
        font-weight: 700;
    }

    .choose_team1 h1 {
        font-size: 2rem;
        font-weight: 700;
    }

    .choose_team1 p {
        font-size: 0.8rem;
    }

    .role .custom-btn {
        background: linear-gradient(to bottom, #C5C716, #383838);
    }
    .role .custom-input {
        padding: 20px;
        border: 1px solid #ccc;
    }
    .role h1{
        color: black;
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .role1 {
  background-color: #F3F3F3;
  border-radius: 12px;   /* rounded corners */
  margin-top: -80px;     /* pull it up to overlap hero */
  position: relative;
  z-index: 10;           /* keep above hero background */
  box-shadow: 0 4px 20px rgba(0,0,0,0.1); /* subtle shadow */
}


</style>
@endpush


<section>
    <div class="container-fluid hero-content position-relative"
        style="background-image: url('{{ asset('/images/career/banner.png') }}'); background-size: cover; background-position: center; height: auto; width: 100%">
        <div class="container row w-100" style="padding-bottom: 150px;">
            <div class="choose_team">
                <h2>Start Your Journey <br> With Us</h2>
                <p>EVERY GREAT JOURNEY <br> BEGINS WITH A FIRST STEP <br> - this could be yours</p>
            </div>
        </div>
    </div>

</section>

<section>
    <div class="container role1" style="background-color: #F3F3F3;">
        <div class="row p-5">
            <div class="col-12 col-md-6 role">
                <h1>Role?</h1>
                <div class="input-group">
                    <input type="email" class="form-control custom-input" placeholder="Search your Team">
                    <button class="btn custom-btn">SIGN UP</button>
                </div>
            </div>
            <div class="col-12 col-md-6 role">
                <h1>Location?</h1>
                <div class="input-group">
                    <input type="email" class="form-control custom-input" placeholder="Search through location">
                    <button class="btn custom-btn">SIGN UP</button>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container-fluid pt-5">
    <div class="container choose_team1">
        <h1 class="text-dark text-center pt-3">Search and Choose your TEAM</h1>
        <p class="text-dark text-center">Grow with a team that values what you bring</p>
        <div class="row row-cols-2 row-cols-md-3 aling-item-center justify-content-center mt-4">
            <div class="col-sm-6 col-lg-3 text-dark text-center m-2">
                <div style="border:1px solid black; border-radius:10px; display:inline-block; text-align:center; padding:16px; width:100%;">

                    <!-- Image -->
                    <img src="{{ asset('images/medipro/medipor1.png') }}"
                        alt="Campaign Conceptualization"
                        class="img-fluid"
                        style="max-width:40px; display:block; margin:0 auto;">

                    <!-- Content -->
                    <div class=" mt-3">
                        <h5 class="text-center">Field Sales</h5>
                        <p style="margin:0;">Includes roles like Sales Rep and <br> Sales Management … <a href="#">Apply here</a></p>
                    </div>

                </div>
            </div>
            <div class="col-sm-6 col-lg-3 text-dark text-center m-2">
                <div style="border:1px solid black; border-radius:10px; display:inline-block; text-align:center; padding:16px; width:100%;">

                    <!-- Image -->
                    <img src="{{ asset('images/medipro/medipor1.png') }}"
                        alt="Campaign Conceptualization"
                        class="img-fluid"
                        style="max-width:40px; display:block; margin:0 auto;">

                    <!-- Content -->
                    <div class=" mt-3">
                        <h5 class="text-center">Field Sales</h5>
                        <p style="margin:0;">Includes roles like Sales Rep and <br> Sales Management … <a href="#">Apply here</a></p>
                    </div>

                </div>
            </div>
            <div class="col-sm-6 col-lg-3 text-dark text-center m-2">
                <div style="border:1px solid black; border-radius:10px; display:inline-block; text-align:center; padding:16px; width:100%;">

                    <!-- Image -->
                    <img src="{{ asset('images/medipro/medipor1.png') }}"
                        alt="Campaign Conceptualization"
                        class="img-fluid"
                        style="max-width:40px; display:block; margin:0 auto;">

                    <!-- Content -->
                    <div class=" mt-3">
                        <h5 class="text-center">Field Sales</h5>
                        <p style="margin:0;">Includes roles like Sales Rep and <br> Sales Management … <a href="#">Apply here</a></p>
                    </div>

                </div>
            </div>
            <div class="col-sm-6 col-lg-3 text-dark text-center m-2">
                <div style="border:1px solid black; border-radius:10px; display:inline-block; text-align:center; padding:16px; width:100%;">

                    <!-- Image -->
                    <img src="{{ asset('images/medipro/medipor1.png') }}"
                        alt="Campaign Conceptualization"
                        class="img-fluid"
                        style="max-width:40px; display:block; margin:0 auto;">

                    <!-- Content -->
                    <div class=" mt-3">
                        <h5 class="text-center">Field Sales</h5>
                        <p style="margin:0;">Includes roles like Sales Rep and <br> Sales Management … <a href="#">Apply here</a></p>
                    </div>

                </div>
            </div>
            <div class="col-sm-6 col-lg-3 text-dark text-center m-2">
                <div style="border:1px solid black; border-radius:10px; display:inline-block; text-align:center; padding:16px; width:100%;">

                    <!-- Image -->
                    <img src="{{ asset('images/medipro/medipor1.png') }}"
                        alt="Campaign Conceptualization"
                        class="img-fluid"
                        style="max-width:40px; display:block; margin:0 auto;">

                    <!-- Content -->
                    <div class=" mt-3">
                        <h5 class="text-center">Field Sales</h5>
                        <p style="margin:0;">Includes roles like Sales Rep and <br> Sales Management … <a href="#">Apply here</a></p>
                    </div>

                </div>
            </div>
            <div class="col-sm-6 col-lg-3 text-dark text-center m-2">
                <div style="border:1px solid black; border-radius:10px; display:inline-block; text-align:center; padding:16px; width:100%;">

                    <!-- Image -->
                    <img src="{{ asset('images/medipro/medipor1.png') }}"
                        alt="Campaign Conceptualization"
                        class="img-fluid"
                        style="max-width:40px; display:block; margin:0 auto;">

                    <!-- Content -->
                    <div class=" mt-3">
                        <h5 class="text-center">Field Sales</h5>
                        <p style="margin:0;">Includes roles like Sales Rep and <br> Sales Management … <a href="#">Apply here</a></p>
                    </div>

                </div>
            </div>




        </div>

    </div>
</div>

<section class="container my-5 industries-wrapper" style="background-color: #F3F3F3;">
    <h2 class="industries-heading fw-bold">Curious about life at Healthminds</h2>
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
                    <h5 style="font-size: 18px;">BIOTECHNOLOGY</h5>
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

@endsection