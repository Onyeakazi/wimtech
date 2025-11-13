<?php include("includes/header.php") ?>

    <main>
      <!-- ===== Hero Start ===== -->
      <section class="gj do ir hj sp jr i pg">
        <!-- Hero Images -->
        <div class="xc fn zd/2 2xl:ud-w-187.5 bd 2xl:ud-h-171.5 h q r">
          <img src="images/shape-01.svg" alt="shape" class="xc 2xl:ud-block h t -ud-left-[10%] ua" />
          <img src="images/shape-02.svg" alt="shape" class="xc 2xl:ud-block h u p va" />
          <img src="images/shape-03.svg" alt="shape" class="xc 2xl:ud-block h v w va" />
          <img src="images/shape-04.svg" alt="shape" class="h q r" />
          <img src="images/hero.png" alt="Woman" class="h q r ua" />
        </div>

        <!-- Hero Content -->
        <div class="bb ze ki xn 2xl:ud-px-0">
          <div class="tc _o">
            <div class="animate_left jn/2">
              <h1 class="fk vj zp or kk wm wb">The Solution Is no longer academic Certificate, it's Digital Skills.</h1>
              <p class="fq">
                At Wimtech, we create a vibrant tech hub where innovation meets opportunity. 
                From digital training to global career support, we empower individuals and businesses 
                to thrive in today’s fast-paced world of technology.
              </p>

              <div class="tc tf yo zf mb">
                <a href="#" class="ek jk lk gh gi hi rg ml il vc _d _l"
                  >Register Now</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ===== Hero End ===== -->

      <!-- ===== Small Features Start ===== -->
      <section id="features">
        <div class="bb ze ki yn 2xl:ud-px-12.5">
          <div class="tc uf zo xf ap zf bp mq" style="margin-bottom: 20px;">
            <!-- Small Features Item -->
            <div class="animate_top kn to/3 tc cg oq">
              <div class="tc wf xf cf ae cd rg mh">
                <img src="images/icon-01.svg" alt="Icon" />
              </div>
              <div>
                <h4 class="ek yj go kk wm xb">24/7 Tech Support</h4>
                <p>Our team is always available to assist with your learning, projects, and technical challenges at any time.</p>
              </div>
            </div>

            <!-- Small Features Item -->
            <div class="animate_top kn to/3 tc cg oq">
              <div class="tc wf xf cf ae cd rg nh">
                <img src="images/icon-02.svg" alt="Icon" />
              </div>
              <div>
                <h4 class="ek yj go kk wm xb">Hands-on Training</h4>
                <p>We provide practical digital training in software development, design, and emerging technologies to prepare you for global opportunities.</p>
              </div>
            </div>

            <!-- Small Features Item -->
            <div class="animate_top kn to/3 tc cg oq">
              <div class="tc wf xf cf ae cd rg oh">
                <img src="images/icon-03.svg" alt="Icon" />
              </div>
              <div>
                <h4 class="ek yj go kk wm xb">Innovation & Collaboration</h4>
                <p>At Wimtech, we connect innovators, mentors, and learners, creating a community where ideas grow into real-world solutions.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ===== Small Features End ===== -->

      <!-- ===== Courses Table Start ===== -->
      <section x-data="setup()" class="i pg fh rm ji gp uq">
        <!-- Bg Shapes -->
        <img src="images/shape-06.svg" alt="Shape" class="h aa y" />
        <img src="images/shape-03.svg" alt="Shape" class="h ca u" />
        <img src="images/shape-07.svg" alt="Shape" class="h w da ee" />
        <img src="images/shape-12.svg" alt="Shape" class="h p s" />
        <img src="images/shape-13.svg" alt="Shape" class="h r q" />

        <!-- Section Title Start -->
        <div
          x-data="{ sectionTitle: `Our Courses`, sectionTitleText: `Learn, build, and grow with our industry-focused courses — practical training tailored to launch your tech journey.`}"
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

        <!-- courses Table -->
          <div class="bb ze ki xn yq mb en">
            <div class="wc qf pn xo ng" style="gap: 20px; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
              <!-- Course Card -->
              <div class="card" style=" background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column; z-index: 1000;">
                <div style="position:relative;">
                  <img src="img/cyber.jpg" alt="Cyber Security" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:green; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Cyber Security</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #200,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Learn how to safeguard digital systems and protect sensitive information.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
              <div class="card" style="background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column; z-index: 1000;">
                <div style="position:relative;">
                  <img src="img/frontend.jpeg" alt="Frontend Web Development" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:#f12222; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Frontend Web Development</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #100,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Learn how to build the user interface (UI) of websites and web applications.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
              <div class="card" style="background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column;">
                <div style="position:relative;">
                  <img src="img/backend.jpg" alt="backend web development" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:#ff6600; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Backend Web Development</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                  <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #100,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Get equipped with the skills to build and maintain the server-side logic of web applications.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
              <div class="card" style="background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column;">
                <div style="position:relative;">
                  <img src="img/data analytics.jpeg" alt="Data Analytics" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:green; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Data Analytics</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #100,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Unlock the power of data and learn how to transform raw data into actionable insights.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
             <div style="background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column; z-index: 1000;">
                <div style="position:relative;">
                  <img src="img/UI.jpeg" alt="UI/UX" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:green; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">UI/UX Design</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #70,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Dive into the world of user-centered design and learn how to create intuitive, engaging, and visually appealing user interfaces.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
              <div style="  background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column; z-index: 1000;">
                <div style="position:relative;">
                  <img src="img/digital marketing.jpeg" alt="Digital marketing" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background: blue; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Digital Marketing</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #50,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Learn how to build impactful marketing campaigns, optimize online presence, and effectively reach your target audience.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
              <div style="  background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column;">
                <div style="position:relative;">
                  <img src="img/video editing.jpeg" alt="video editing" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:#f12222; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Video Editing</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #50,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">This course guides you through the basics of video editing, cutting-edge techniques, and tips to create engaging and professional-quality video content.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>

              <!-- Course Card -->
              <div style="  background:#fff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden; display:flex; flex-direction:column;">
                <div style="position:relative;">
                  <img src="img/virtual assistance.jpeg" alt="virtual Assistant" style="width:100%; height:180px; object-fit:cover;">
                  <span style="position:absolute; top:10px; left:10px; background:green; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">Featured</span>
                </div>
                <div style="padding:15px; flex:1;">
                  <h1 style="font-size:18px; margin:0 0 10px; color:#333; font-weight: 700;">Virtual Assistant</h1>
                  <ul style="list-style:none; padding:0; margin:0 0 10px; display:flex; gap:15px; font-size:13px; color:#555;">
                    <li><span style=" font-weight: 700; font-size: 20px; margin-top: 5px;">⏱</span> 3 months</li>
                    <li><span style=" font-weight: 700; font-size: 20px;">🏷</span> #50,000</li>
                  </ul>
                  <p style="font-weight:bold; margin:0 0 10px;">Master the skills needed to provide professional administrative, technical, and creative assistance to clients remotely.</p>
                  <a href="#" class="link"
                    style="display:inline-flex; align-items:center; gap:6px;
                          padding:10px 18px; text-decoration:none;  color: blue;
                          border-radius:30px; font-size:14px; font-weight:600;">
                    Register Now <span style="font-size:13px;">&#8594;</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="tc xf" style="margin-top: 3rem;">
            <a href="view_courses" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000;">View All Courses</a>
          </div>
      </section>
      <!-- ===== courses Table End ===== -->

      <!-- ===== About Start ===== --> 
      <section class="ji gp uq 2xl:ud-py-35 pg">
        <div class="bb ze ki xn wq">
          <div class="tc wf gg qq">
            <!-- About Images -->
            <div class="animate_left xc gn gg jn/2 i">
              <div>
                <img src="images/shape-05.svg" alt="Shape" class="h -ud-left-5 x" />
                <img src="img/group.jpg" alt="About" class="ib" />
                <img src="img/group2.jpg" alt="About" />
              </div>
              <div>
                <img src="images/shape-06.svg" alt="Shape" />
                <img src="img/single.jpg" alt="About" class="ob gb" />
                <img src="images/shape-07.svg" alt="Shape" class="bb" />
              </div>
            </div>

            <!-- About Content -->
            <div class="animate_right jn/2">
              <h4 class="ek yj mk gb">Why Choose Us</h4>
              <h2 class="fk vj zp pr kk wm qb">A Hub Where Passion Meets Innovation.</h2>
              <p class="uo">At WIMTECH Tech Hub, our mission is to equip learners with practical digital skills, hands-on training, and mentorship that prepare them for real-world opportunities.</p>

              <a href="about" class="vc wf hg mb">
                <span class="kk">Read More ➡</span>
              </a>
            </div>
          </div>
        </div>
      </section>
      <!-- ===== About End ===== -->

      <!-- ===== Services Start ===== -->
      <section class="lj tp kr">
        <!-- Section Title Start -->
        <div
          x-data="{ sectionTitle: `Delivering Exceptional Services That Meet Your Needs`, sectionTitleText: `At Wimtech, we combine expertise, innovation, and dedication to provide solutions that drive results. Our goal is to exceed expectations through reliable, top-quality services tailored to your unique requirements.`}"
        >
          <div class="animate_top bb ze rj ki xn vq">
            <h2
              x-text="sectionTitle"
              class="fk vj pr kk wm on/5 gq/2 bb _b"
            >
            </h2>
            <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
          </div>
        </div>
        <!-- Section Title End -->

        <div class="bb ze ki xn yq mb en">
          <div class="wc qf pn xo ng">
            <!-- Service Item -->
            <div class="animate_top sg oi pi zq ml il am cn _m">
              <img src="img/consultation.svg" alt="Icon" width="70" height="70"/>
              <h4 class="ek zj kk wm nb _b">Expert Consultancy</h4>
              <p>Get tailored guidance from industry experts who understand your goals. We help you make informed decisions, overcome challenges, and achieve measurable results.</p>
            </div>

            <!-- Service Item -->
            <div class="animate_top sg oi pi zq ml il am cn _m">
              <img src="img/Product.svg" alt="Icon" width="70" height="70"/>
              <h4 class="ek zj kk wm nb _b">Digital Products</h4>
              <p>Access a range of premium digital products designed to boost your career, help you earn globally, and unlock new opportunities in tech and business.</p>
            </div>

            <!-- Service Item -->
            <div class="animate_top sg oi pi zq ml il am cn _m">
              <img src="img/Online_training.svg" alt="Icon" width="70" height="70"/>
              <h4 class="ek zj kk wm nb _b">Online Tech Classes</h4>
              <p>Learn from experienced tutors through our live, interactive online classes. Gain practical tech skills, connect with peers, and earn globally recognized certifications.</p>
            </div>

            <!-- Service Item -->
            <div class="animate_top sg oi pi zq ml il am cn _m">
              <img src="img/visa.svg" alt="Icon" width="70" height="70"/>
              <h4 class="ek zj kk wm nb _b">VISA Services</h4>
              <p>We guide you through every step of your relocation journey — from international admissions and scholarships to visa processing and travel bookings.</p>
            </div>

            <!-- Service Item -->
            <div class="animate_top sg oi pi zq ml il am cn _m">
              <img src="img/web.svg" alt="Icon" width="70" height="70"/>
              <h4 class="ek zj kk wm nb _b">Web Development</h4>
              <p>We build fast, responsive, and SEO-friendly websites that showcase your brand, engage your audience, and drive real business growth.</p>
            </div>

            <!-- Service Item -->
            <div class="animate_top sg oi pi zq ml il am cn _m">
              <img src="img/Mobile.svg" alt="Icon" width="70" height="70"/>
              <h4 class="ek zj kk wm nb _b">Mobile Development</h4>
              <p>Transform your ideas into powerful mobile applications. Our team designs and develops smooth, user-friendly apps that perform seamlessly across all devices.</p>
            </div>

          </div>
        </div>
      </section>
      <!-- ===== Services End ===== -->

      <!-- ===== Testimonials Start ===== -->
      <section class="hj rp hr">
        <!-- Section Title Start -->
        <div
          x-data="{ sectionTitle: `WIMTECH Experience`, sectionTitleText: `At Wimtech, our success is measured by the satisfaction of our clients. Here’s what some of our students, partners, and clients have to say about their experience working with us.`}"
        >
          <div class="animate_top bb ze rj ki xn vq">
            <h2
              x-text="sectionTitle"
              class="fk vj pr kk wm on/5 gq/2 bb _b"
            >
            </h2>
            <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
          </div>


        </div>
        <!-- Section Title End -->

        <div class="bb ze ki xn ar">
          <div class="animate_top jb cq">
            <!-- Slider main container -->
            <div class="swiper testimonial-01">
              <!-- Additional required wrapper -->
              <div class="swiper-wrapper">
                <!-- Slides -->
                <div class="swiper-slide">
                  <div class="i hh rm sg vk xm bi qj">
                    <!-- Border Shape -->
                    <span class="rc je md/2 gh xg h q r"></span>
                    <span class="rc je md/2 mh yg h q p"></span>

                    <div class="tc sf rn tn un zf dp">
                      <img class="bf" src="images/testimonial.png" alt="User" />

                      <div>
                        <img src="images/icon-quote.svg" alt="Quote" />
                        <p class="ek ik xj _p kc fb">
                          Lorem ipsum dolor sit amet, consectetur adipiscing elit. In dolor diam, feugiat quis enim sed, ullamcorper semper ligula. Mauris consequat justo volutpat.
                        </p>

                        <div class="tc yf vf">
                          <div>
                            <span class="rc ek xj kk wm zb">Devid Smith</span>
                            <span class="rc">Founter @democompany</span>
                          </div>

                          <img class="rk" src="images/brand-light-02.svg" alt="Brand" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- If we need navigation -->
              <div class="tc wf xf fg jb">
                <div
                  class="swiper-button-prev c tc wf xf ie ld rg _g dh pf ml vr hh rm tl zm rl ym"
                >
                  <svg class="th lm" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M3.52366 7.83336L7.99366 12.3034L6.81533 13.4817L0.333663 7.00002L6.81533 0.518357L7.99366 1.69669L3.52366 6.16669L13.667 6.16669L13.667 7.83336L3.52366 7.83336Z"
                      fill=""
                    />
                  </svg>
                </div>
                <div
                  class="swiper-button-next c tc wf xf ie ld rg _g dh pf ml vr hh rm tl zm rl ym"
                >
                  <svg class="th lm" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.4763 6.16664L6.00634 1.69664L7.18467 0.518311L13.6663 6.99998L7.18467 13.4816L6.00634 12.3033L10.4763 7.83331H0.333008V6.16664H10.4763Z" fill="" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ===== Testimonials End ===== -->

      <!-- ===== Counter Start ===== -->
      <section class="i pg qh rm ji hp">
        <img src="images/shape-11.svg" alt="Shape" class="of h ga ha ke" />
        <img src="images/shape-07.svg" alt="Shape" class="h ia o ae jf" />
        <img src="images/shape-14.svg" alt="Shape" class="h ja ka" />
        <img src="images/shape-15.svg" alt="Shape" class="h q p" />

        <div class="bb ze i va ki xn br">
          <div class="tc uf sn tn xf un gg">
            
            <div class="animate_top me/5 ln rj">
              <h2 class="gk vj zp or kk wm hc">100+</h2>
              <p class="ek bk aq">Students Trained</p>
            </div>
            <div class="animate_top me/5 ln rj">
              <h2 class="gk vj zp or kk wm hc">10+</h2>
              <p class="ek bk aq">Expert Consultants</p>
            </div>
            <div class="animate_top me/5 ln rj">
              <h2 class="gk vj zp or kk wm hc">12+</h2>
              <p class="ek bk aq">Professional Tutors</p>
            </div>
          </div>
        </div>
      </section>
      <!-- ===== Counter End ===== -->

      <!-- ===== Clients Start ===== -->
      <section class="pj vp mr">
        <!-- Section Title Start -->
        <div
          x-data="{ sectionTitle: `Trusted by Global Brands`, sectionTitleText: `We’re proud to have earned the trust of individuals, startups, and global brands that rely on Wimtech for innovative digital solutions and reliable services.`}"
        >
          <div class="animate_top bb ze rj ki xn vq">
            <h2
              x-text="sectionTitle"
              class="fk vj pr kk wm on/5 gq/2 bb _b"
            >
            </h2>
            <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
          </div>
        </div>
        <!-- Section Title End -->

        <div class="bb ze ah ch pm hj xp ki xn 2xl:ud-px-49 bc">
          <div class="wc rf qn zf cp kq xf wf">
            <a href="#" class="rc animate_top">
              <img class="th wl ml il zl om" src="images/brand-light-01.svg" alt="Clients" />
              <img class="xc sk ml il zl nm" src="images/brand-dark-01.svg" alt="Clients" />
            </a>
            <a href="#" class="rc animate_top">
              <img class="tk ml il zl om" src="images/brand-light-02.svg" alt="Clients" />
              <img class="xc sk ml il zl nm" src="images/brand-dark-02.svg" alt="Clients" />
            </a>
            <a href="#" class="rc animate_top">
              <img class="tk ml il zl om" src="images/brand-light-03.svg" alt="Clients" />
              <img class="xc sk ml il zl nm" src="images/brand-dark-03.svg" alt="Clients" />
            </a>
            <a href="#" class="rc animate_top">
              <img class="tk ml il zl om" src="images/brand-light-04.svg" alt="Clients" />
              <img class="xc sk ml il zl nm" src="images/brand-dark-04.svg" alt="Clients" />
            </a>
            <a href="#" class="rc animate_top">
              <img class="tk ml il zl om" src="images/brand-light-05.svg" alt="Clients" />
              <img class="xc sk ml il zl nm" src="images/brand-dark-05.svg" alt="Clients" />
            </a>
            <a href="#" class="rc animate_top">
              <img class="tk ml il zl om" src="images/brand-light-06.svg" alt="Clients" />
              <img class="xc sk ml il zl nm" src="images/brand-dark-06.svg" alt="Clients" />
            </a>
          </div>
        </div>
      </section>
      <!-- ===== Clients End ===== -->

      <!-- ===== Blog Start ===== -->
      <section class="ji gp uq">
        <!-- Section Title Start -->
        <div
          x-data="{ sectionTitle: `Latest Blogs & News`, sectionTitleText: `Watch out for the latest information from our blog.`}"
        >
          <div class="animate_top bb ze rj ki xn vq">
            <h2
              x-text="sectionTitle"
              class="fk vj pr kk wm on/5 gq/2 bb _b"
            >
            </h2>
            <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
          </div>


        </div>
        <!-- Section Title End -->

        <div class="bb ye ki xn vq jb jo">
          <div class="wc qf pn xo zf iq">
            <!-- Blog Item -->
            <div class="animate_top sg vk rm xm">
              <div class="c rc i z-1 pg">
                <img class="w-full" src="images/blog-01.png" alt="Blog" />

                <div
                  class="im h r s df vd yc wg tc wf xf al hh/20 nl il z-10"
                >
                  <a href="./blog-single.html" class="vc ek rg lk gh sl ml il gi hi"
                    >Read More</a
                  >
                </div>
              </div>

              <div class="yh">
                <div class="tc uf wf ag jq">
                  <div class="tc wf ag">
                    <img src="images/icon-man.svg" alt="User" />
                    <p>Musharof Chy</p>
                  </div>
                  <div class="tc wf ag">
                    <img src="images/icon-calender.svg" alt="Calender" />
                    <p>25 Dec, 2025</p>
                  </div>
                </div>
                <h4 class="ek tj ml il kk wm xl eq lb">
                  <a href="blog-single.html">Free advertising for your online business</a>
                </h4>
              </div>
            </div>

            <!-- Blog Item -->
            <div class="animate_top sg vk rm xm">
              <div class="c rc i z-1 pg">
                <img class="w-full" src="images/blog-02.png" alt="Blog" />

                <div
                  class="im h r s df vd yc wg tc wf xf al hh/20 nl il z-10"
                >
                  <a href="./blog-single.html" class="vc ek rg lk gh sl ml il gi hi"
                    >Read More</a
                  >
                </div>
              </div>

              <div class="yh">
                <div class="tc uf wf ag jq">
                  <div class="tc wf ag">
                    <img src="images/icon-man.svg" alt="User" />
                    <p>Musharof Chy</p>
                  </div>
                  <div class="tc wf ag">
                    <img src="images/icon-calender.svg" alt="Calender" />
                    <p>25 Dec, 2025</p>
                  </div>
                </div>
                <h4 class="ek tj ml il kk wm xl eq lb">
                  <a href="blog-single.html">9 simple ways to improve your design skills</a>
                </h4>
              </div>
            </div>

            <!-- Blog Item -->
            <div class="animate_top sg vk rm xm">
              <div class="c rc i z-1 pg">
                <img class="w-full" src="images/blog-03.png" alt="Blog" />

                <div
                  class="im h r s df vd yc wg tc wf xf al hh/20 nl il z-10"
                >
                  <a href="./blog-single.html" class="vc ek rg lk gh sl ml il gi hi"
                    >Read More</a
                  >
                </div>
              </div>

              <div class="yh">
                <div class="tc uf wf ag jq">
                  <div class="tc wf ag">
                    <img src="images/icon-man.svg" alt="User" />
                    <p>Musharof Chy</p>
                  </div>
                  <div class="tc wf ag">
                    <img src="images/icon-calender.svg" alt="Calender" />
                    <p>25 Dec, 2025</p>
                  </div>
                </div>
                <h4 class="ek tj ml il kk wm xl eq lb">
                  <a href="blog-single.html">Tips to quickly improve your coding speed.</a>
                </h4>
              </div>
            </div>

          </div>
          <div class="tc xf" style="margin-top: 3rem;">
            <a href="blog-single" :class="{ 'hh/[0.15]' : page === 'home', 'sh' : page === 'home' && stickyMenu }" class="lk gh dk rg tc wf xf _l gi hi" style="z-index: 1000;">View More Blogs</a>
          </div>
        </div>
      </section>
      <!-- ===== Blog End ===== -->

      <!-- ===== CTA Start ===== -->
       <?php include("includes/cta.php") ?>
      <!-- ===== CTA End ===== -->

    </main>


<?php include("includes/footer.php") ?>