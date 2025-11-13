<?php include("includes/header.php") ?>

   <main>
        <!-- ===== Prdouct Start ===== -->
        <section class="gj qp gr hj rp hr" style="margin-top: -32px;">
            <!-- Digital product SECTION -->
            <section class="digi-hero">
                <div class="digi-hero-content">
                    <h1 class="display-5 fw-bold" style="margin-bottom: 10px;">Explore Our Digital Products</h1>
                    <p class="lead">Your pathway to remote jobs, global opportunities, and career growth — all in one place.</p>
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
                    x-data="{ sectionTitle: `Empowering You Digitally`, sectionTitleText: `At WimTech, we build and package top-quality digital resources designed to help individuals and professionals succeed globally. From job-ready toolkits to relocation guides, our products are crafted with precision to deliver results.`}"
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

                <!-- ===== Featured Products  Start ===== -->
                <section class="lj tp kr">
                    <!-- Section Title Start -->
                    <div
                    x-data="{ sectionTitle: `Featured Products`}"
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
                                <img src="img/remote.svg" alt="Icon" width="70" height="70"/>
                                <h4 class="ek zj kk wm nb _b">Remote Job Starter Kit</h4>
                                <p>Step-by-step resources to help you land and excel in international remote roles.</p>
                                <div class="tc xf" style="margin-top: 3rem;">
                                    <a href="#" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000;">Learn More</a>
                                </div>
                            </div>
                            <!-- Service Item -->
                            <div class="animate_top sg oi pi zq ml il am cn _m">
                                <img src="img/earn.svg" alt="Icon" width="70" height="70"/>
                                <h4 class="ek zj kk wm nb _b">Earn in Foreign Currency</h4>
                                <p>Discover platforms, skills, and strategies to start earning internationally.</p>
                                <div class="tc xf" style="margin-top: 3rem;">
                                    <a href="#" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000;">Learn More</a>
                                </div>
                            </div>
                            <!-- Service Item -->
                            <div class="animate_top sg oi pi zq ml il am cn _m">
                                <img src="img/travel.svg" alt="Icon" width="70" height="70"/>
                                <h4 class="ek zj kk wm nb _b">Relocation & Visa Toolkit</h4>
                                <p>Comprehensive guide to help you prepare, apply, and relocate with confidence.</p>
                                <div class="tc xf" style="margin-top: 3rem;">
                                    <a href="#" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000;">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- ===== Featured Products   End ===== -->

                <!-- BENEFITS SECTION -->
                <section class="container py-5">
                    <div
                    x-data="{ sectionTitle: `Why Choose Our Digital Products`}"
                    >
                    <div class="animate_top bb ze rj ki xn vq">
                        <h2
                        x-text="sectionTitle"
                        class="fk vj pr kk wm on/5 gq/2 bb _b"
                        >
                        </h2>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-3 benefit-card">
                            <img src="img/access.svg" alt="Easy Access" width="50">
                            <h6 class="mt-3">Instant Access</h6>
                            <p>Get immediate access to your downloads after purchase.</p>
                        </div>
                        <div class="col-md-3 benefit-card">
                            <img src="img/value.svg" alt="Great Value" width="50">
                            <h6 class="mt-3">High Value</h6>
                            <p>Each product is packed with practical insights and tools you can apply right away.</p>
                        </div>
                        <div class="col-md-3 benefit-card">
                            <img src="img/support.svg" alt="Support" width="50">
                            <h6 class="mt-3">Customer Support</h6>
                            <p>We’re available to guide you even after purchase for better results.</p>
                        </div>
                        <div class="col-md-3 benefit-card">
                            <img src="img/quality.svg" alt="Quality" width="50">
                            <h6 class="mt-3">Quality Guaranteed</h6>
                            <p>Every digital product is verified, updated, and professionally produced.</p>
                        </div>
                    </div>
                </section>
            </section>
        </section>
        <!-- ===== Product End ===== -->

        <!-- ===== CTA Start ===== -->
        <section class="i pg gh ji" style="margin-top: -8rem;">
            <!-- Bg Shape -->
            <img class="h p q" src="images/shape-16.svg" alt="Bg Shape" />

            <div class="bb ye i z-10 ki xn dr">
                <div class="tc uf sn tn un gg">
                <div class="animate_left to/2">
                    <h2 class="fk vj zp pr lk ac">
                        Start Your Digital Journey Today 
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
                    Access powerful digital tools and unlock your potential from anywhere in the world.
                    </p>
                </div>
                <div class="animate_right bf">
                    <a href="contact" class="vc ek kk hh rg ol il cm gi hi">
                        Get Yours Now
                    </a>
                </div>
                </div>
            </div>
        </section>
        <!-- ===== CTA End ===== -->
       
    </main>

<?php include("includes/footer.php") ?>