<?php include("includes/header.php") ?>

    <main>
        <!-- ===== Blog Single Start ===== -->
        <section class="gj qp gr hj rp hr" style="margin-top: -32px;">
            <!-- HERO SECTION -->
            <section class="hero">
                <div class="hero-content">
                <h1 class="display-4 fw-bold" style="margin-bottom: 10px;">Expert Consultancy</h1>
                <p class="lead">Get personalized guidance from industry professionals to move your career, business, or project forward with confidence.</p>
                </div>
            </section>

            <section x-data="setup()" class="i pg fh rm ji gp uq">
                <!-- Bg Shapes -->
                <img src="images/shape-06.svg" alt="Shape" class="h aa y" />
                <img src="images/shape-03.svg" alt="Shape" class="h ca u" />
                <img src="images/shape-07.svg" alt="Shape" class="h w da ee" />
                <img src="images/shape-12.svg" alt="Shape" class="h p s" />
                <img src="images/shape-13.svg" alt="Shape" class="h r q" />

                <!-- ABOUT CONSULTANCY -->
                <section class="container py-5">
                    <!-- Section Title Start -->
                    <div
                    x-data="{ sectionTitle: `What We Do`, sectionTitleText: `At WimTech, our consultancy services connect you with experienced experts who understand your goals and challenges. Whether you're building a startup, growing your brand, or planning a global move — we provide tailored, actionable advice to help you make the right decisions.`}"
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
                    <!-- Section Title End -->
                </section>

                <!-- ===== WHY CHOOSE US  Start ===== -->
                <section class="lj tp kr">
                    <!-- Section Title Start -->
                    <div
                    x-data="{ sectionTitle: `Why Choose Us`}"
                    >
                    <div class="animate_top bb ze rj ki xn vq">
                        <h2
                        x-text="sectionTitle"
                        class="fk vj pr kk wm on/5 gq/2 bb _b"
                        >
                        </h2>
                        <!-- <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p> -->
                    </div>
                    </div>
                    <!-- Section Title End -->

                    <div class="bb ze ki xn yq mb en">
                        <div class="wc qf pn xo ng">
                            <!-- Service Item -->
                            <div class="animate_top sg oi pi zq ml il am cn _m">
                                <img src="img/Experts.svg" alt="Icon" width="70" height="70"/>
                                <h4 class="ek zj kk wm nb _b">Industry-Level Expertise</h4>
                                <p>Our consultants bring years of hands-on experience across tech, business, and digital transformation.</p>
                            </div>
                            <!-- Service Item -->
                            <div class="animate_top sg oi pi zq ml il am cn _m">
                                <img src="img/strategy.svg" alt="Icon" width="70" height="70"/>
                                <h4 class="ek zj kk wm nb _b">Tailored Strategy</h4>
                                <p>We analyze your needs and deliver custom strategies that align with your unique goals.</p>
                            </div>
                            <!-- Service Item -->
                            <div class="animate_top sg oi pi zq ml il am cn _m">
                                <img src="img/support.svg" alt="Icon" width="70" height="70"/>
                                <h4 class="ek zj kk wm nb _b">Continuous Support</h4>
                                <p>From consultation to execution, we guide you every step of the way to ensure real results.</p>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- ===== WHY CHOOSE US  End ===== -->

                <!-- OUR PROCESS -->
                <section class="container py-5">
                    <div
                    x-data="{ sectionTitle: `Our Process`}"
                    >
                    <div class="animate_top bb ze rj ki xn vq">
                        <h2
                        x-text="sectionTitle"
                        class="fk vj pr kk wm on/5 gq/2 bb _b"
                        >
                        </h2>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-3 process-step">
                            <span>1</span>
                            <h6>Book a Session</h6>
                            <p>Schedule a consultation with one of our professionals.</p>
                        </div>
                        <div class="col-md-3 process-step">
                            <span>2</span>
                            <h6>Discuss Your Goals</h6>
                            <p>Share your vision, challenges, and objectives with us.</p>
                        </div>
                        <div class="col-md-3 process-step">
                            <span>3</span>
                            <h6>Get Expert Advice</h6>
                            <p>Receive practical insights and actionable recommendations.</p>
                        </div>
                        <div class="col-md-3 process-step">
                            <span>4</span>
                            <h6>Implement & Grow</h6>
                            <p>Put our strategies into action and track measurable success.</p>
                        </div>
                    </div>
                </section>
            </section>
        </section>
        <!-- ===== Blog Single End ===== -->

        <!-- ===== CTA Start ===== -->
        <section class="i pg gh ji" style="margin-top: -8rem;">
            <!-- Bg Shape -->
            <img class="h p q" src="images/shape-16.svg" alt="Bg Shape" />

            <div class="bb ye i z-10 ki xn dr">
                <div class="tc uf sn tn un gg">
                <div class="animate_left to/2">
                    <h2 class="fk vj zp pr lk ac">
                    Ready to Get Started? 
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
                    Look your consultation today and take the next step toward achieving your goals.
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
       
    </main>
    
<?php include("includes/footer.php") ?>
