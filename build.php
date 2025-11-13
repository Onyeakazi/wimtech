<?php include("includes/header.php") ?>

<main>
    <!-- ===== Prdouct Start ===== -->
    <section class="gj qp gr hj rp hr" style="margin-top: -32px;">

        <!-- build-HERO SECTION -->
        <section class="build-hero">
            <div class="container build-hero-content">
                <h1 class="display-5 fw-bold mb-3">Build With Us</h1>
                <p class="lead mb-4">Collaborate on innovative projects, develop tech solutions, and grow with WimTech.</p>
                <div class="tc xf" style="margin-top: 3rem;">
                    <a href="contact" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000; background-color: #4e6bff;">Start Collaborating</a>
                </div>
            </div>
        </section>

        <section x-data="setup()" class="i pg fh rm ji gp uq">
            <!-- Bg Shapes -->
            <img src="images/shape-06.svg" alt="Shape" class="h aa y" />
            <img src="images/shape-03.svg" alt="Shape" class="h ca u" />
            <img src="images/shape-07.svg" alt="Shape" class="h w da ee" />
            <img src="images/shape-12.svg" alt="Shape" class="h p s" />
            <img src="images/shape-13.svg" alt="Shape" class="h r q" />

            <!-- WHY BUILD WITH US -->
            <section class="py-5">
                <!-- Section Title Start -->
                <div
                x-data="{ sectionTitle: `Why Build With WimTech?`, sectionTitleText: `Partner with us and unlock opportunities to innovate, learn, and succeed together.`}"
                >
                    <div class="animate_top bb ze rj ki xn vq" style="margin-bottom: 3rem;">
                        <h2
                        x-text="sectionTitle"
                        class="fk vj pr kk wm on/5 gq/2 bb _b"
                        >
                        </h2>
                        <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
                    </div>
                </div>
                <div class="container">
                    <div class="row text-center g-4">
                        <div class="col-md-3">
                            <i class="bi bi-lightbulb fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Innovation Driven</h6>
                            <p class="text-muted">Work on cutting-edge projects and creative tech solutions.</p>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-people fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Collaborative Team</h6>
                            <p class="text-muted">Join a community of passionate developers and creators.</p>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-award fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Skill Growth</h6>
                            <p class="text-muted">Gain real-world experience and grow your professional skills.</p>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-globe fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Global Reach</h6>
                            <p class="text-muted">Work on projects that impact users worldwide.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- COLLABORATION OPPORTUNITIES -->
            <section class="py-5 bg-light">
                <!-- Section Title Start -->
                <div
                x-data="{ sectionTitle: `Opportunities to Collaborate`, sectionTitleText: `Choose the best way to contribute and grow with us.`}"
                >
                    <div class="animate_top bb ze rj ki xn vq" style="margin-bottom: 3rem;">
                        <h2
                        x-text="sectionTitle"
                        class="fk vj pr kk wm on/5 gq/2 bb _b"
                        >
                        </h2>
                        <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
                    </div>
                </div>
                <div class="container">
                    <div class="row g-4">
                        <div class="col-md-4" style="z-index: 1000;">
                            <div class="card-opportunity">
                                <i class="bi bi-code fs-1"></i>
                                <h5 class="fw-bold">Project Development</h5>
                                <p>Work with our team to develop web, mobile, or AI projects from start to finish.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-opportunity">
                                <i class="bi bi-palette fs-1"></i>
                                <h5 class="fw-bold">Design & Creativity</h5>
                                <p>Contribute with UI/UX design, graphics, branding, and creative solutions.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-opportunity">
                                <i class="bi bi-chat-dots fs-1"></i>
                                <h5 class="fw-bold">Mentorship & Guidance</h5>
                                <p>Share your expertise or learn from experts while collaborating on live projects.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </section>

    </section>
        
    <!-- ===== CTA Start ===== -->
    <section class="i pg gh ji" style="margin-top: -122px;">
        <!-- Bg Shape -->
        <img class="h p q" src="images/shape-16.svg" alt="Bg Shape" />

        <div class="bb ye i z-10 ki xn dr">
            <div class="tc uf sn tn un gg">
            <div class="animate_left to/2">
                <h2 class="fk vj zp pr lk ac">
                    Ready to Collaborate?
                <span style="
                    background: linear-gradient(90deg, red, yellow, green, white); 
                    -webkit-background-clip: text; 
                    -webkit-text-fill-color: transparent; 
                    font-weight: bold; 
                    font-size: 47px; 
                    text-shadow: 1px 1px 2px rgba(0,0,0,0.4);"
                >
                    WIMTECH
                </span>
                .
                </h2>
                <p class="lk">
                    Join WimTech and build innovative projects with us today.
                </p>
            </div>
            <div class="animate_right bf">
                <a href="contact" class="vc ek kk hh rg ol il cm gi hi">
                    Let's build Together.
                </a>
            </div>
            </div>
        </div>
    </section>
    <!-- ===== CTA End ===== -->

</main>

<?php include("includes/footer.php") ?>  