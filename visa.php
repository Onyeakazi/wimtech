<?php include("includes/header.php") ?>

<main>
    <!-- ===== Visa Start ===== -->
    <section class="gj qp gr hj rp hr" style="margin-top: -32px;">
        <!-- visa-HERO -->
        <section class="visa-hero">
            <div class="container visa-hero-content">
                <h1 class="display-5 fw-bold mb-3">Your Journey Abroad Starts Here</h1>
                <p class="lead mb-4">We simplify visa processes, helping you achieve your dream of studying, working, or living abroad with ease and confidence.</p>
                <div class="tc xf" style="margin-top: 3rem;">
                    <a href="consultation" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000; background-color: #4e6bff;">Book a Consultation</a>
                </div>
            </div>
        </section>

        <section x-data="setup()" class="i pg fh rm ji gp uq">
            <!-- Bg Shapes -->
            <img src="images/shape-06.svg" alt="Shape" class="h aa y" />
            <!-- <img src="images/shape-03.svg" alt="Shape" class="h ca u" /> -->
            <img src="images/shape-07.svg" alt="Shape" class="h w da ee" />
            <img src="images/shape-12.svg" alt="Shape" class="h p s" />
            <img src="images/shape-13.svg" alt="Shape" class="h r q" />

            <!-- VISA SERVICES -->
            <section class="py-5">
                <!-- Section Title Start -->
                <div
                x-data="{ sectionTitle: `Our Visa Services`, sectionTitleText: `Explore a wide range of visa categories tailored to fit your migration goals.`}"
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
                        <div class="col-md-4">
                            <div class="card-service">
                                <i class="bi bi-mortarboard"></i>
                                <h5>Study Visa</h5>
                                <p>Secure admission and study abroad with ease in top global universities.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-service">
                                <i class="bi bi-briefcase"></i>
                                <h5>Work Visa</h5>
                                <p>Get access to international job opportunities and legal work permits.</p>
                            </div>
                        </div>
                        <div class="col-md-4" style="z-index: 1000;">
                            <div class="card-service">
                                <i class="bi bi-people"></i>
                                <h5>Skilled Worker Visa</h5>
                                <p>For professionals looking to live and work in high-demand industries abroad.</p>
                            </div>
                        </div>
                        <div class="col-md-4" style="z-index: 1000;">
                            <div class="card-service">
                                <i class="bi bi-globe2"></i>
                                <h5>Permanent Residency</h5>
                                <p>Take the next big step to settle permanently in your dream country.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-service">
                                <i class="bi bi-cash-stack"></i>
                                <h5>Business / Investor Visa</h5>
                                <p>Expand your business or invest overseas with full immigration support.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-service">
                                <i class="bi bi-airplane"></i>
                                <h5>Tourist / Visit Visa</h5>
                                <p>Explore the world with fast, hassle-free visa processing for travelers.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- WHY CHOOSE US -->
            <section class="bg-light py-5">
                <div
                    x-data="{ sectionTitle: `Why Choose WimTech Visa Services?`, sectionTitleText: `We make your visa journey simple, transparent, and successful.`}"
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
                            <i class="bi bi-person-check fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Certified Consultants</h6>
                            <p class="text-muted">Work with experienced immigration experts.</p>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-globe-americas fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Global Network</h6>
                            <p class="text-muted">Partnerships with universities and agencies worldwide.</p>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-shield-check fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Transparent Process</h6>
                            <p class="text-muted">No hidden fees, no fake promises — just real results.</p>
                        </div>
                        <div class="col-md-3">
                            <i class="bi bi-clock-history fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">Timely Support</h6>
                            <p class="text-muted">Quick responses and constant updates on your application.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FEATURED COUNTRIES -->
            <section class="py-5">
                <div
                    x-data="{ sectionTitle: `Top Destinations`}"
                    >
                        <div class="animate_top bb ze rj ki xn vq" style="margin-bottom: 3rem;">
                            <h2
                            x-text="sectionTitle"
                            class="fk vj pr kk wm on/5 gq/2 bb _b"
                            >
                            </h2>
                            <!-- <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p> -->
                        </div>
                    </div>
                <div class="container text-center">
                    <div class="row justify-content-center g-3">
                        <div class="col-6 col-md-2">
                            <div class="flag-card">
                                <img src="img/flags/canada.svg" alt="Canada Flag">
                                <p class="mt-2 fw-semibold">Canada</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="flag-card">
                                <img src="img/flags/uk.svg" alt="UK Flag">
                                <p class="mt-2 fw-semibold">UK</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="flag-card">
                                <img src="img/flags/australia.svg" alt="Australia Flag">
                                <p class="mt-2 fw-semibold">Australia</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="flag-card">
                                <img src="img/flags/us.svg" alt="USA Flag">
                                <p class="mt-2 fw-semibold">USA</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="flag-card">
                                <img src="img/flags/germany.svg" alt="Germany Flag">
                                <p class="mt-2 fw-semibold">Germany</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <!-- ===== CTA Start ===== -->
        <section class="i pg gh ji">
            <!-- Bg Shape -->
            <img class="h p q" src="images/shape-16.svg" alt="Bg Shape" />

            <div class="bb ye i z-10 ki xn dr">
                <div class="tc uf sn tn un gg">
                <div class="animate_left to/2">
                    <h2 class="fk vj zp pr lk ac">
                        Ready to Take the Next Step?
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
                        Let’s help you turn your visa dreams into reality.
                    </p>
                </div>
                <div class="animate_right bf">
                    <a href="contact" class="vc ek kk hh rg ol il cm gi hi">
                        Book a Consultation
                    </a>
                </div>
                </div>
            </div>
        </section>
        <!-- ===== CTA End ===== -->


    </section>
    <!-- ===== Visa End ===== -->
</main>

<?php include("includes/footer.php") ?>