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

    /* space between cards */
</style>
@endpush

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

<section>
    <div class="container-fluid">
        <div class="container">
            <div class="row py-4">
                <div class="col-sm-6 col-lg-3 text-dark d-flex flex-column py-5">
                    <div style="line-height:30px;">
                        <div style="font-weight: 700;">TEAM</div>
                        <div>Full List</div>
                        <div>Field Sales</div>
                        <div>Finance</div>
                        <div>Consulting</div>
                        <div>Graphic Designer</div>
                        <div>Ops & Leadership</div>
                    </div>
                    <div class="mt-4" style="line-height:30px;">
                        <div style="font-weight: 700;">SORT</div>
                        <div>Location</div>
                        <div>Role</div>
                        <div>Field</div>
                        <div>Hybrid</div>
                    </div>
                </div>
                <div class="col-lg-9 py-5" style="background-color: #F3F3F3;">
                    <div class="container my-3">
                        <div class="job-card">
                            <div class="job-top">
                                <div class="job-title">Senior Medical Writer</div>

                                <div class="job-id d-none d-md-block">HM-REQ210886</div>

                                <div class="job-cta ms-auto">
                                    <a href="#" class="btn-apply">Apply Now ✓</a>
                                </div>
                            </div>

                            <div class="job-meta">
                                <div class="item"><i class="fa-regular fa-building"></i> Office</div>
                                <div class="item"><i class="fa-solid fa-location-dot"></i> Bengaluru</div>
                                <div class="item"><i class="fa-regular fa-clock"></i> Posted Today</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-dark">Experience : 3+ years. <br>
                            Qualification : BDS, MDS, PHD with Publication experience in peer -reviewed journals or Life Science - PhD Biochemistry/ Microbiology/ Biotechnology with publication experience in peer- reviewed journal <br>
                            About This Role
                            <br>
                            Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis pretium. Integer tincidunt. Cras dapibus. Vivamus elementum semper nisi. Aenean vulputate eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a, tellus. Phasellus viverra nulla ut metus varius laoreet. Quisque rutrum. Aenean imperdiet. Etiam ultricies nisi vel augue. Curabitur ullamcorper ultricies nisi. Nam eget dui. Etiam rhoncus. Maecenas tempus, tellus eget.
                            <br> What You’ll Do <br>
                            Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis pretium. Integer tincidunt. Cras <br>

                            dapibus. Vivamus elementum semper nisi. Aenean vulputate eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a, tellus. Phasellus viverra nulla ut metus varius laoreet. Quisque rutrum. Aenean imperdiet. Etiam ultricies nisi vel augue. Curabitur ullamcorper ultricies nisi. Nam eget dui. Etiam rhoncus. <br>
                            Maecenas tempus, tellus eget condimentum rhoncus gilla mauris sit amet nibh. Donec sodales sagittis magna. Sed consequat, leo eget bibendum sodales, augue velit cursus nunc, <br>
                            Who You Are <br>
                            You are a detail-oriented professional with a knack for simplifying complex executive compensation considerations. Your analytical skills allow you to frame business cases effectively and provide sound recommendations. You thrive in a cross-functional environment, collaborating with various stakeholders to achieve results. With a high level of self-determination, you challenge the status quo and are committed to continuous improvement. Your organizational skills ensure that you manage projects efficiently and maintain accuracy in all your work.
                            <br>
                            Required Skills <br>
                            • Ability to Summarize from published literature in a concise and meaningful manner , relevant to objectives provided by the client . <br>
                            • Develop content with minimal/no plagiarism <br>
                            • Has the knowledge and experience in exploring search engines relevant to medical literature such as Pumbed . <br>
                            • Has experience with working on Microsoft software especially MS word, MS PPT and MS excel. <br>
                            • Ensure product delivery within stipulated timelines by respective project managers. <br>
                            • Has good communication skills to enable delivery of quality content with faster troubleshooting. <br>
                            • Compile scientific content as per project requirement. <br>
                            • Format documents as per SOP using MS office products. <br>
                            • Suggest journals as per content quality of documents. <br>
                            • Perform detailed literature review on specific topics, as per project needs. <br>
                            • Review documents provided by client and report. <br>
                            • Desirable: Manuscript writing skill/experience.
                        </p>
                        </div>
                        
                        <div>
                            <br>
                            <div class="row text-dark p-4">
                        <div class="col-4 job-cta ms-auto"><a href="#" class="btn-apply">Apply Now ✓</a></div>
                                <div class="col-4 text-center px-3 d-flex justify-content-center gap-4">
                                    <i class="fa-solid fa-share"></i>
                                    <i class="fa-regular fa-comment"></i>
                                    <i class="fa-regular fa-thumbs-up"></i>
                                </div>

                                <div class="col-4 text-end"></div>
                        </div>
                    </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>

</section>

@endsection