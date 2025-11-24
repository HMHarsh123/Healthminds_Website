@extends('layout.app')
@section('content')

@push('styles')
<style>
    .insight {
        margin-top: 200px;
    }

    .insight h2 {
        font-size: 2rem;
        font-weight: 700;
    }

    .insight1 h2 {
        font-size: 2rem;
        font-weight: 700;
    }
</style>
@endpush

<section>
    <div class="container-fluid hero-content position-relative"
        style="background-image: url('{{ asset('/images/insight-corner/insight-corner-banner.png') }}'); background-size: cover; background-position: center; height: auto; width: 100%">
        <div class="container row w-100 ">
            <div class="insight">
                <h2>Insight Corner</h2>
                <p>Explore how HealthMinds can support your Pharma or <br> MedTech goals — from medical communication to <br>marketing, regulatory needs, and strategic consulting</p>
            </div>
            <div class="insight1 text-light text-center mt-5">
                <h2>Strategising science with soul. <br>The <span style="color: #C5C716;">Health</span><span style="color: #00A5C1;">Minds</span> way</h2>
            </div>
        </div>
    </div>

</section>

<section>
    <div class="container-fluid">
        <div class="container">
            <div class="row py-4">
                <div class="col-sm-6 col-lg-3 text-dark d-flex flex-column py-5 d-none">
                    <div style="line-height:30px;">
                        <div style="font-weight: 700;">CATEGORIES</div>
                        <div>MediPro</div>
                        <div>DriveMy Research</div>
                        <div>Orci.AI</div>
                        <div>News</div>
                        <div>Publications</div>
                        <div>Blogs</div>
                    </div>
                    <div class="mt-4" style="line-height:30px;">
                        <div style="font-weight: 700;">FILTER</div>
                        <div>Date</div>
                        <div>Journal</div>
                        <div>PDF</div>
                        <div>Posts</div>
                        <div>Socialmedia</div>
                    </div>
                </div>
                <div class="col-lg-12 py-5" style="background-color: #0000000f; border-radius: 10px;">

                    <div class="container-fluid pt-3" style="background-color: #F3F3F3;">
                        <div class="container">
                            <div class="showcase medi-pro">

                                <div style="max-height: 800px; overflow-y: auto; overflow-x: hidden; padding: 20px;">
                                    <div class="row">
                                        <section class="pb-4">
                                            <div class="container dmr-work">
                                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                                                    <!-- Block 1 -->
                                                    <div class="col" data-bs-toggle="modal" data-bs-target="#exampleModal" id="block1" style="cursor: pointer;">
                                                        <div class="h-70 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                                            <img src="{{ asset('images/insight-corner/blogs/blog1.jpg') }}" alt="Block 1" class="img-fluid mb-3">
                                                            <h5 class="text-center text-md-start" style="font-size: 8px;">Using Citizen Science to Co-Create Impactful Research Narratives </h5>

                                                        </div>
                                                    </div>

                                                    <!-- Block 2 -->
                                                    <div class="col" data-bs-toggle="modal" data-bs-target="#exampleModal2" style="cursor: pointer;">
                                                        <div class="h-70 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                                            <img src="{{ asset('images/insight-corner/blogs/blog2.jpg') }}" alt="Block 2" class="img-fluid mb-3">
                                                            <h5 class="text-center text-md-start" style="font-size: 8px;">Integrating Real World Evidence (RWE) in Pharma Brand Storytelling</h5>

                                                        </div>
                                                    </div>

                                                    <!-- Block 3 -->
                                                    <div class="col" data-bs-toggle="modal" data-bs-target="#exampleModal3" style="cursor: pointer;">
                                                        <div class="h-70 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                                            <img src="{{ asset('images/insight-corner/blogs/blog3.jpg') }}" alt="Block 3" class="img-fluid mb-3">
                                                            <h5 class="text-center text-md-start" style="font-size: 8px;">How AI-Powered Personalization Is Transforming MedTech Engagement</h5>

                                                        </div>
                                                    </div>

                                                    <!-- Block 4 -->
                                                    <div class="col" data-bs-toggle="modal" data-bs-target="#exampleModal4" style="cursor: pointer;">
                                                        <div class="h-70 text-dark bg-light p-3 m-2 rounded shadow-sm">
                                                            <img src="{{ asset('images/insight-corner/blogs/blog4.jpg') }}" alt="Block 4" class="img-fluid mb-3">
                                                            <h5 class="text-center text-md-start" style="font-size: 8px;">Understanding the New FDA Rules for Drug Ads</h5>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </section>
                                    </div>

                                    <!-- Modals -->

                                    <!-- Modal 1 -->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel1" style="color: black; justify-content:center; ">Using Citizen Science to Co-Create Impactful Research Narratives</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body" style="color: black;">
                                                    <div class="row">
                                                        <div class="col-6"><img src="{{ asset('images/insight-corner/blogs/blog1.jpg') }}" alt="Block 1" class="img-fluid mb-3">
                                                        </div>
                                                        <div class="col-6">
                                                            <p>Have you ever paused to think about how remarkable it is when you - a student, a teacher, a professional, or even a curious neighbor - become part of real research? That’s the magic of citizen science.1 It’s not just about scientists working in distant labs; it’s about people joining hands with researchers to ask questions, collect data, and uncover insights that truly matter to society.</p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <p>This is science with people, not just for people. It transforms research into a shared journey of discovery, impact, and community-driven change. <sup>2</sup> Whether it’s tracking local bird migrations, monitoring air quality in your neighborhood, or contributing to medical research, citizen science gives every voice a role in shaping knowledge <sup>3</sup></p>
                                                            <p>And here’s why it matters more than ever: in today’s fast-changing world, the boundaries of research are no longer locked behind university walls. Communities, students, hobbyists, and even patients are stepping into the role of co-creators - helping design studies, interpret results, and ensure that findings resonate with everyday life. <sup>4</sup></p>
                                                            <p>This movement is powerful because it makes science participatory, relatable, and impactful. It bridges the gap between technical expertise and lived experience, ensuring discoveries are not only scientifically sound but also socially meaningful. <sup>4</sup>
                                                                So, let’s dive deeper into how citizen science is rewriting the rules of research- and why its stories are shaping a more connected, informed, and resilient society.
                                                            </p>
                                                            <h3>WHY CITIZEN SCIENCE MATTERS</h3>
                                                            <p>When citizens step into research, something extraordinary happens. They don’t just collect data - They reshape the very way science is told, understood, and lived. <br><br>But why does this matter so much? Let’s break it down:</p>
                                                            <ul>
                                                                <li>They bring lived experience to research. <sup>4</sup></li>
                                                                <p>Numbers alone can’t capture the full story. Citizen scientists add context, stories, and perspectives that make findings relatable and real.</p>
                                                                <li>They make science personal. <sup>5</sup></li>
                                                                <p>When people see themselves as co-creators of knowledge, research stops being abstract. It becomes human, powerful, and impossible to ignore.</p>
                                                                <li>They ensure real-world relevance. <sup>2-5</sup> </li>
                                                                <p>From public health to environmental studies to community-driven projects, citizen participation grounds science in everyday realities - not distant theories.</p>
                                                            </ul>
                                                            <p>The most inspiring part is this: Citizen science doesn’t stop at facts - it transforms them into stories powered by creativity and human connection. </p>
                                                            <h4>How can communities make research come alive?</h4>
                                                            <ul>
                                                                <li>Through storytelling that translates numbers into emotions. <sup>6</sup></li>
                                                                <li>Connects research to culture and place through photography, storytelling, and creative humanities tools. <sup>7</sup></li>
                                                                <li>By sharing cultural insights that spark empathy and action. </li>
                                                            </ul>
                                                            <p>As scholar Tina Gianquitto notes, these contributions deepen our connection to nature and community, turning findings into stories that inspire real change. </p>
                                                            <img src="{{ asset('images/insight-corner/blogs/blog1.1.jpg') }}" alt="blog1-2" class="img-fluid mb-3">
                                                            <h6>Figure 1. Co-creating Research Narratives. Illustration created using Napkin AI (AI-generated image for illustrative purposes only). </h6>
                                                            <h4>CONCLUSION</h4>
                                                            <p>At its heart, citizen science reminds us that research is not confined to ivory towers or sterile labs - it is alive in the stories we tell, the places we protect, and the communities we nurture. When ordinary people become co-authors of knowledge, science transforms from a distant pursuit into a shared journey of discovery. Each observation, each story, and each lived experience contributes a thread to a much larger tapestry- one that connects policy, environment, health, and human values.</p>
                                                            <p>Like a butterfly emerging from its cocoon, research takes flight when stories, voices, and experiences are shared and respected. Each of us carries a thread of knowledge waiting to unfold - fragile yet powerful, personal yet universal. The question is, when your story takes wings, what change will it inspire? </p>
                                                            <h4>References:</h4>
                                                            <ol>
                                                                <li>Vohland K, Land-Zandstra A, Ceccaroni L, Lemmens R, Perelló J, Ponti M, et al., editors. The Science of Citizen Science. Cham (CH): Springer; 2021. 537 p. Available from: https://doi.org/10.1007/978-3-030-58278-4</li>
                                                                <li>Swafford I. How to be a citizen scientist. Stanford Report. 2024. Available from: How to be a citizen scientist | Stanford Report</li>
                                                                <li>Lee Y, Do Y, Lineman M, et al. Application of citizen science with the nationwide bird census. Sci Rep. 2024;14:10379. https://doi.org/10.1038/s41598-024-61225-w</li>
                                                                <li>Robinson, D, Delany, J, and Sugden, H. Beyond science: exploring the value of co-created citizen science for diverse community groups. Citizen Sci Theory Pract. 2024;9(1):13. https://doi.org/10.5334/cstp.682</li>
                                                                <li>Pandya RE. A framework for engaging diverse communities in citizen science in the US. Front Ecol Environ. 2012;10(6):314–317. https://doi.org/10.1890/120007</li>
                                                                <li>Richter A, Sieber A, Siebert J, et al. Storytelling for narrative approaches in citizen science: towards a generalized model. JCOM. 2019;18(06):A02. https://doi.org/10.22323/2.18060202</li>
                                                                <li>Gianquitto T, LaFauci L. A case study in citizen environmental humanities: creating a participatory plant story website. J Environ Stud Sci. 2022;12:327–340. https://doi.org/10.1007/s13412-021-00744-8</li>
                                                                <li>Bonney R, Phillips TB, Ballard HL, Enck JW. Can citizen science enhance public understanding of science? Public Underst Sci. 2016;25(1):2–16. https://doi.org/10.1177/0963662515607406</li>
                                                            </ol>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal 2 -->
                                    <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel1" style="color: black; justify-content:center; ">Integrating Real World Evidence (RWE) in Pharma Brand Storytelling</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body" style="color: black;">
                                                    <div class="row">
                                                        <div class="col-6"><img src="{{ asset('images/insight-corner/blogs/blog2.jpg') }}" alt="Block 1" class="img-fluid mb-3">
                                                        </div>
                                                        <div class="col-6">
                                                            <p>What is Real World Evidence (RWE), Exactly?</p>
                                                            <p>Imagine clinical trials are movies: they have scripts, controlled settings, ideal scenes. But real life? It’s unscripted. RWE (Real-World Evidence) is what happens after the cameras stop. It’s clinical evidence arising from data in everyday healthcare: </p>

                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                             <ul>
                                                                <li>Electronic health records (EHRs) <sup>1,2</sup> </li>
                                                                <li>Insurance & claims databases <sup>1,2</sup></li>
                                                                <li>Disease/product registries <sup>1,2</sup></li>
                                                                <li>Patient-reported outcomes (PROs), wearables, mobile health apps, even digital devices monitoring vitals etc. <sup>1,2</sup></li>
                                                                <li>Observational studies.  </li>
                                                            </ul>
                                                            <p>The US FDA defines RWE as clinical evidence about the usage and potential benefits or risks of medical products derived from analysis of real-world data (RWD).2
This matters because RCTs (Randomized Controlled Trials), while the gold standard for internal validity, often have limited generalizability due to their use of smaller, homogeneous populations in ideal settings. RWE helps fill in the gaps: comorbidities, broader demographics, long-term outcomes.
</p>
inspire real change. </p>
                                                            <img src="{{ asset('images/insight-corner/blogs/blog1.1.jpg') }}" alt="blog1-2" class="img-fluid mb-3">
                                                            <h6>Figure 1: RWE and Storytelling Bridge the Gap to Pharmaceutical Success. Illustration created using Napkin AI (AI-generated image for illustrative purposes only). </h6>
                                                            <p> <strong>Building Trust in Pharma: How to Anchor Your Brand in Real-World Evidence</strong>
When it comes to healthcare, trust isn’t built overnight - it’s earned through consistent proof, honesty, and empathy. In today’s world, patients and physicians don’t just want clinical trial numbers; they want to see how treatments perform in real life. That’s where Real-World Evidence (RWE) becomes a game-changer.

                                                            </p>
                                                            <h3>WHY CITIZEN SCIENCE MATTERS</h3>
                                                            <p>When citizens step into research, something extraordinary happens. They don’t just collect data - They reshape the very way science is told, understood, and lived. <br><br>But why does this matter so much? Let’s break it down:</p>
                                                            <ul>
                                                                <li>They bring lived experience to research. <sup>4</sup></li>
                                                                <p>Numbers alone can’t capture the full story. Citizen scientists add context, stories, and perspectives that make findings relatable and real.</p>
                                                                <li>They make science personal. <sup>5</sup></li>
                                                                <p>When people see themselves as co-creators of knowledge, research stops being abstract. It becomes human, powerful, and impossible to ignore.</p>
                                                                <li>They ensure real-world relevance. <sup>2-5</sup> </li>
                                                                <p>From public health to environmental studies to community-driven projects, citizen participation grounds science in everyday realities - not distant theories.</p>
                                                            </ul>
                                                            <p>The most inspiring part is this: Citizen science doesn’t stop at facts - it transforms them into stories powered by creativity and human connection. </p>
                                                            <h4>How can communities make research come alive?</h4>
                                                            <ul>
                                                                <li>Through storytelling that translates numbers into emotions. <sup>6</sup></li>
                                                                <li>Connects research to culture and place through photography, storytelling, and creative humanities tools. <sup>7</sup></li>
                                                                <li>By sharing cultural insights that spark empathy and action. </li>
                                                            </ul>
                                                            <p>As scholar Tina Gianquitto notes, these contributions deepen our connection to nature and community, turning findings into stories that inspire real change. </p>
                                                            <img src="{{ asset('images/insight-corner/blogs/blog1.1.jpg') }}" alt="blog1-2" class="img-fluid mb-3">
                                                            <h6>Figure 1. Co-creating Research Narratives. Illustration created using Napkin AI (AI-generated image for illustrative purposes only). </h6>
                                                            <h4>CONCLUSION</h4>
                                                            <p>At its heart, citizen science reminds us that research is not confined to ivory towers or sterile labs - it is alive in the stories we tell, the places we protect, and the communities we nurture. When ordinary people become co-authors of knowledge, science transforms from a distant pursuit into a shared journey of discovery. Each observation, each story, and each lived experience contributes a thread to a much larger tapestry- one that connects policy, environment, health, and human values.</p>
                                                            <p>Like a butterfly emerging from its cocoon, research takes flight when stories, voices, and experiences are shared and respected. Each of us carries a thread of knowledge waiting to unfold - fragile yet powerful, personal yet universal. The question is, when your story takes wings, what change will it inspire? </p>
                                                            <h4>References:</h4>
                                                            <ol>
                                                                <li>Vohland K, Land-Zandstra A, Ceccaroni L, Lemmens R, Perelló J, Ponti M, et al., editors. The Science of Citizen Science. Cham (CH): Springer; 2021. 537 p. Available from: https://doi.org/10.1007/978-3-030-58278-4</li>
                                                                <li>Swafford I. How to be a citizen scientist. Stanford Report. 2024. Available from: How to be a citizen scientist | Stanford Report</li>
                                                                <li>Lee Y, Do Y, Lineman M, et al. Application of citizen science with the nationwide bird census. Sci Rep. 2024;14:10379. https://doi.org/10.1038/s41598-024-61225-w</li>
                                                                <li>Robinson, D, Delany, J, and Sugden, H. Beyond science: exploring the value of co-created citizen science for diverse community groups. Citizen Sci Theory Pract. 2024;9(1):13. https://doi.org/10.5334/cstp.682</li>
                                                                <li>Pandya RE. A framework for engaging diverse communities in citizen science in the US. Front Ecol Environ. 2012;10(6):314–317. https://doi.org/10.1890/120007</li>
                                                                <li>Richter A, Sieber A, Siebert J, et al. Storytelling for narrative approaches in citizen science: towards a generalized model. JCOM. 2019;18(06):A02. https://doi.org/10.22323/2.18060202</li>
                                                                <li>Gianquitto T, LaFauci L. A case study in citizen environmental humanities: creating a participatory plant story website. J Environ Stud Sci. 2022;12:327–340. https://doi.org/10.1007/s13412-021-00744-8</li>
                                                                <li>Bonney R, Phillips TB, Ballard HL, Enck JW. Can citizen science enhance public understanding of science? Public Underst Sci. 2016;25(1):2–16. https://doi.org/10.1177/0963662515607406</li>
                                                            </ol>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal 3 -->
                                    <div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel3" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel3">STRATEGY BEHIND BLOCK 3</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 3" class="img-fluid mb-3">
                                                    <p>Content for block 3 goes here just like block 1.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal 4 -->
                                    <div class="modal fade" id="exampleModal4" tabindex="-1" aria-labelledby="exampleModalLabel4" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel4">STRATEGY BEHIND BLOCK 4</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <img src="{{ asset('images/medipro/medipro7.png') }}" alt="Block 4" class="img-fluid mb-3">
                                                    <p>Content for block 4 goes here just like block 1.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row text-dark p-4">
                        <div class="col-4">
                            < PREVIOUS POST</div>
                                <div class="col-4 text-center px-3 d-flex justify-content-center gap-4">
                                    <i class="fa-solid fa-share"></i>
                                    <i class="fa-regular fa-comment"></i>
                                    <i class="fa-regular fa-thumbs-up"></i>
                                </div>

                                <div class="col-4 text-end">NEXT POST ></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

</section>

@endsection