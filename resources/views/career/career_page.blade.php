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

    .role .custom-btn {
        background: linear-gradient(to bottom, #C5C716, #383838);
    }

    .role .custom-input {
        padding: 20px;
        border: 1px solid #ccc;
    }

    .role h1 {
        color: black;
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .role1 {
        background-color: #F3F3F3;
        border-radius: 12px;
        /* rounded corners */
        margin-top: -80px;
        /* pull it up to overlap hero */
        position: relative;
        z-index: 10;
        /* keep above hero background */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        /* subtle shadow */
    }

    .job-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
        padding: 16px 20px;
        border: 1px solid #eef0f2;
    }

    .job-top {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .job-title {
        font-weight: 700;
        font-size: 1.05rem;
        color: #111;
    }

    .job-id {
        margin-left: auto;
        color: #6b7280;
        font-size: .9rem;
    }

    .job-cta {
        margin-left: auto;
    }

    .job-cta:hover .btn-apply {
        background: #00A5C1;
        color: #fff;
    }


    .btn-apply {
        border: 0;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 600;
        background: #fff;
        color: black;
        box-shadow: 0 2px 6px rgba(17, 177, 199, .35);
    }

    .job-meta {
        display: flex;
        gap: 80px;
        flex-wrap: wrap;
        margin-top: 20px;
        color: #4b5563;
        font-size: .92rem;
    }

    .job-meta .item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .job-card+.job-card {
        margin-top: 14px;
    }

    .career-box {
        background: linear-gradient(#00A5C1, #383838);
        color: white;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
        max-width: 260px;
        min-width: 220px;
        flex: 1 1 220px;
    }

    /* space between cards */
</style>
@endpush

<!-- <section>
    
    <div class="container-fluid hero-content position-relative"
        style="position:relative;min-height:420px;width:100%;overflow:hidden;">

       
        <video autoplay muted loop playsinline preload="metadata"
            poster="{{ asset('/images/career/banner-fallback.jpg') }}"
            style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
            <source src="{{ asset('images/career/career-video.mp4') }}" type="video/mp4">
            
        </video>

        
        <div class="container row w-100" style="position:relative;z-index:1;padding-bottom:150px;">
            <div class="choose_team" style="color:#fff;">
                <h2>Start Your Journey With Us</h2>
                <p>EVERY GREAT JOURNEY BEGINS WITH A FIRST STEP - this could be yours</p>
            </div>
        </div>
    </div>


</section> -->

<section>
    <div class="container-fluid hero-content position-relative"
        style="background-image: url('{{ asset('/images/career/banner.png') }}'); background-size: cover; background-position: top; height: auto; width: 100%">
        <div class="container row w-100" style="padding-bottom: 150px;">
            <div class="choose_team">
                <h2>Start Your Journey With Us</h2>
                <p>EVERY GREAT JOURNEY BEGINS WITH `<br> A FIRST STEP - this could be yours</p>
            </div>
        </div>
    </div>

</section>

<section>
    <div class="container-fluid">
        <div class="container">
            <link rel="stylesheet" href="https://static.zohocdn.com/recruit/embed_careers_site/css/v1.1/embed_jobs.css" type="text/css">
            <div class="embed_jobs_head embed_jobs_with_style_1">
                <div class="embed_jobs_head2">
                    <div class="embed_jobs_head3">
                        <div id="rec_job_listing_div"> </div>
                        <script type="text/javascript" src="https://static.zohocdn.com/recruit/embed_careers_site/javascript/v1.1/embed_jobs.js"></script>
                        <script type="text/javascript">
                            rec_embed_js.load({
                                widget_id: "rec_job_listing_div",
                                page_name: "Careers",
                                source: "CareerSite",
                                site: "https://healthminds.zohorecruit.in",
                                brand_color: "#6875E2",
                                empty_job_msg: "No current Openings"
                            });
                        </script>
                    </div>
                </div>
            </div>

        </div>

</section>

<section class="container my-5 industries-wrapper d-none d-md-block">
    <h2 class="industries-heading fw-bold">Curious about life at Healthminds</h2>
    <p class="industries-subheading">Driving Impact Through Precision Communication in Life Sciences</p>

    <div class="industry-scroll-container" data-aos="zoom-in" data-aos-duration="1500">

        <!-- 1 -->
        <div class="career-box" style="height: 450px;">
            <img src="{{asset ('images/career/career1.jpg')}}" alt="Pharma">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">OUR CULTURE</h5>
                    <p>Creating scientifically accurate, regulatory-ready communication that drives engagement from product launch to lifecycle support</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
        </div>

        <!-- 2 -->
        <div class="career-box" style="height: 450px;">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">LIFE AT HEALTHMINDS</h5>
                    <p>Creating scientifically accurate, regulatory-ready communication that drives engagement from product launch to lifecycle support</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
            <img src="{{asset ('images/career/career2.jpg')}}" alt="Biotech">
        </div>

        <!-- 3 -->
        <div class="career-box" style="height: 450px;">
            <img src="{{ ('images/career/career3.jpg')}}" alt="Life Sciences">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">WHY WORK HERE</h5>
                    <p>Creating scientifically accurate, regulatory-ready communication that drives engagement from product launch to lifecycle support</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
        </div>

        <!-- 2 -->
        <div class="career-box" style="height: 450px;">
            <div class="industry-content d-flex justify-content-center align-items-center h-100 text-left">
                <div>
                    <h5 style="font-size: 18px;">DIVERSITY & INCLUSION</h5>
                    <p>Creating scientifically accurate, regulatory-ready communication that drives engagement from product launch to lifecycle support</p>
                </div>
                <!-- <a href="#" class="know-more">Know More ›</a> -->
            </div>
            <img src="{{asset('images/career/career4.jpg')}}" alt="Biotech">
        </div>



        <!-- You can keep adding more -->

    </div>
</section>


    <div class="container">
        <div class="row g-2">
            <div class="col-12">
                <div class="accordion" id="faqColA">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q1h">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q1" aria-expanded="true" aria-controls="q1">
                                1. How can I apply for a job at your company?
                            </button>
                        </h2>
                        <div id="q1" class="accordion-collapse collapse show" aria-labelledby="q1h" data-bs-parent="#faqColA">
                            <div class="accordion-body">You can view current openings and apply directly through our Careers page. Each listing includes a detailed job description and an “Apply Now” button.</div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q2h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q2" aria-expanded="false" aria-controls="q2">
                                2. What does your recruitment process typically involve?
                            </button>
                        </h2>
                        <div id="q2" class="accordion-collapse collapse" aria-labelledby="q2h" data-bs-parent="#faqColA">
                            <div class="accordion-body">Our process usually includes a resume review, one or more interviews (virtual or in-person), and a task-based assessment, depending on the role. </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="accordion" id="faqColB">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q3h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q3" aria-expanded="false" aria-controls="q3">
                                3. I don’t see a role that fits me. Can I still apply?
                            </button>
                        </h2>
                        <div id="q3" class="accordion-collapse collapse" aria-labelledby="q3h" data-bs-parent="#faqColB">
                            <div class="accordion-body">Yes! You can send your updated resume and a short cover letter to our HR team at [HR email ID]. We’ll get in touch if a suitable opportunity comes up.</div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q4h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                                4. What qualifications or skills do you usually look for in candidates?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" aria-labelledby="q4h" data-bs-parent="#faqColB">
                            <div class="accordion-body">We look for a strong foundation in relevant subject areas, good communication skills, a collaborative mindset, and a genuine passion for healthcare and innovation. Specific skill requirements are mentioned in each job listing.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q4h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                                5. Do you offer remote or hybrid job options?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" aria-labelledby="q4h" data-bs-parent="#faqColB">
                            <div class="accordion-body">Some roles are remote-friendly, while others require onsite or hybrid presence. Check the job description for each role to confirm the working model. </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q4h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                                6. How will I know the status of my application?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" aria-labelledby="q4h" data-bs-parent="#faqColB">
                            <div class="accordion-body">Once you apply, our HR team will review your application and get back to you within 7–10 working days. If shortlisted, you’ll be contacted via email or phone.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q4h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                                7. Who can I contact if I have questions about a job or my application?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" aria-labelledby="q4h" data-bs-parent="#faqColB">
                            <div class="accordion-body">You can reach out to our HR department at [HR contact email or form link] for any queries related to job applications, interviews, or onboarding. </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="q4h">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                                8. Are internships or entry-level roles available for freshers?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" aria-labelledby="q4h" data-bs-parent="#faqColB">
                            <div class="accordion-body">Yes, we regularly offer internships and junior positions for fresh graduates, especially in medical writing, design, and public health. Keep an eye on our listings or send us your profile. </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @endsection