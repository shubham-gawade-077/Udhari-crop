<!doctype html>
<html lang="en">
	<head>
		<title>{{ config('app.name', 'Udharicrop') }}</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="">
		<meta name="keywords" content="html, css, javascript, jquery">
		<meta name="author" content="">
		<link rel="stylesheet" href="{{ asset('assets/website/style1.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/website/owl.carousel.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/website/animate.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/website/aos.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/website/bootstrap.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/website/jquery.fancybox.min.css') }}">
		<!-- Theme Style -->
		<link rel="stylesheet" href="{{ asset('assets/website/style.css') }}">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
		<link rel="stylesheet" href="{{ asset('assets/website/style2.css') }}">
	</head>
	<body data-spy="scroll" data-target=".site-nav-target" data-offset="200">
		<div class="animated-bg-icons">
			<svg class="icon1" viewBox="0 0 64 64">
				<circle cx="32" cy="32" r="28" fill="#2c5f30" />
			</svg>
			<svg class="icon2" viewBox="0 0 64 64">
				<rect x="12" y="12" width="40" height="40" rx="8" fill="#2b3842" />
			</svg>
			<svg class="icon3" viewBox="0 0 64 64">
				<polygon points="32,8 56,56 8,56" fill="#6bbf59" />
			</svg>
			<svg class="icon4" viewBox="0 0 64 64">
				<ellipse cx="32" cy="32" rx="24" ry="16" fill="#e3f2d2" />
			</svg>
			<svg class="icon5" viewBox="0 0 64 64">
				<rect x="20" y="20" width="24" height="24" rx="6" fill="#2b3842" />
			</svg>
		</div>
		<nav class="unslate_co--site-mobile-menu">
			<div class="close-wrap d-flex">
				<a href="#" class="d-flex ml-auto js-menu-toggle">
					<span class="close-label">Close</span>
					<div class="close-times">
						<span class="bar1"></span>
						<span class="bar2"></span>
					</div>
				</a>
			</div>
			<div class="site-mobile-inner"></div>
		</nav>
		<div class="unslate_co--site-wrap">
			<div class="unslate_co--site-inner">
				<div class="lines-wrap">
					<div class="lines-inner">
						<div class="lines"></div>
					</div>
				</div>
				<!-- END lines -->
				<nav class="unslate_co--site-nav site-nav-target">
					<div class="container">
						<div class="row align-items-center justify-content-between text-left">
							<div class="col-md-5 text-right">
								<ul class="site-nav-ul js-clone-nav text-left d-none d-lg-inline-block">
									<li class="has-children">
										<a href="#home-section" class="nav-link">Home</a>
									</li>
									<!-- <li><a href="#portfolio-section" class="nav-link">Portfolio</a></li> -->
									<li>
										<a href="#about-section" class="nav-link">About</a>
									</li>
									<li>
										<a href="#services-section" class="nav-link">Services</a>
									</li>
								</ul>
							</div>
							<div class="site-logo pos-absolute">
								<img src="{{ asset('assets/website/images/UdhariCroplogo.png')}}" class="img-fluid rounded-pill img-90">
								<!-- <a href="#" class="unslate_co--site-logo">{{config('app.name', 'Udharicrop')}} <span>.</span></a> -->
							</div>
							<div class="col-md-5 text-right text-lg-left">
								<ul class="site-nav-ul js-clone-nav text-left d-none d-lg-inline-block">
									<li>
										<a href="#skills-section" class="nav-link">Happy Clients</a>
									</li>
									<li>
										<a href="#testimonial-section" class="nav-link">Testimonial</a>
									</li>
									<!-- <li><a href="#journal-section" class="nav-link">Journal</a></li> -->
									<li>
										<a href="#contact-section" class="nav-link">Contact</a>
									</li>
								</ul>
								<ul class="site-nav-ul-none-onepage text-right d-inline-block d-lg-none">
									<li>
										<a href="#" class="js-menu-toggle">Menu</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</nav>
				<div class="cover-v1 jarallax" id="home-section">
					<div class="floating-shapes">
						<div class="shape shape-1"></div>
						<div class="shape shape-2"></div>
						<div class="shape shape-3"></div>
						<div class="shape shape-4"></div>
						<div class="shape shape-5"></div>
					</div>
					<div class="container">
						<div class="row align-items-center">
							<div class="col-md-5 text-center">
								<img src="{{ asset('assets/website/images/bannerImages.png') }}" alt="UdhariCrop" style="width: 100%;  height: auto;">
							</div>
							<div class="col-md-7 text-center text-md-start">
								<h1 class="heading textstyle">
									<span class="hero-title" style="font-size: 42px;">{{ config('app.name', 'Udharicrop') }}</span>
									<br>
									<span class="hero-subtitle" style="font-size: 25px">Your Trusted Collection Partner</span>
								</h1>
								<p class="hero-text textstyle" style="font-size: 20px">
									Running a business is tough. Chasing payments shouldn’t be. With UdhariCrop, you get a smart and reliable payment collection partner who makes sure your hard-earned money comes back on time
								</p>
								<a href="#contact-section" class="nav-link">
									<a href="#contact-section" class="nav-link">
										<button class="btn btn-outline-pill btn-custom-light hero-btn textstyle">
											Collect Your Payments Now
										</button>
									</a>
								</a>
							</div>
						</div>
					</div>
					<a href="#portfolio-section" class="mouse-wrap smoothscroll">
						<span class="mouse">
							<span class="scroll"></span>
						</span>
						<span class="mouse-label">Scroll</span>
					</a>
				</div>
				<div class="unslate_co--section" id="about-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal textstyle">About Us</span>
							</h2>
							<span class="gsap-reveal textstyle">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="row mt-5 justify-content-between">
							<div class="col-lg-7 mb-5 mb-lg-0">
								<figure class="dotted-bg gsap-reveal-img ">
									<img src="{{ asset('assets/website/images/aboutMe.png')}}" alt="Image" class="img-fluid" width="73%">
								</figure>
							</div>
							<div class="col-lg-4 pr-lg-5">
								<h3 class="mb-4 heading-h3">
									<span class="gsap-reveal textstyle">We can make it together</span>
								</h3>
								<p class="lead gsap-reveal textstyle" style="text-align: justify;"> At UdhariCrop, we know the biggest challenge for every business isn’t selling — it’s getting paid on time. That’s why we’ve built a Smart Payment Collection Platform designed for business owners, MSMEs, and merchants. </p>
								<p class="gsap-reveal">
									<a href="#contact-section" class="btn btn-outline-pill btn-custom-light" style="background: #2c5f30; color: white;"> Your money, our responsibility. </a>
								</p>
								<div class="mb-4 gsap-reveal textstyle" style="font-size: 18px;">
									<p>With UdhariCrop, you never have to:</p>
									<ul>
										<li>Call or remind customers about pending payments</li>
										<li>Hire extra staff just for collections</li>
										<li>Lose time that should be spent on growing your business</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="unslate_co--section" id="whyChoose-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal textstyle">Why Choose UdhariCrop?</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="row gutter-v3">
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="box-3d">
									<div class="feature-v1" data-aos="fade-up" data-aos-delay="0">
										<div class="wrap-icon mb-3">
											<img src="{{ asset('assets/website/images/svg/001-options.svg')}}" alt="Image" width="45">
										</div>
										<h3 class="textstyle">Smart <br> Hassle-Free </h3>
										<p class="textstyle"> No more awkward reminders or follow-ups </p>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="box-3d">
									<div class="feature-v1" data-aos="fade-up" data-aos-delay="100">
										<div class="wrap-icon mb-3">
											<img src="{{ asset('assets/website/images/svg/002-chat.svg')}}" alt="Icon" width="45">
										</div>
										<h3 class="textstyle">Trusted <br> Transparent </h3>
										<p class="textstyle">Ethical, professional, and clear process</p>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="box-3d">
									<div class="feature-v1" data-aos="fade-up" data-aos-delay="200">
										<div class="wrap-icon mb-3">
											<img src="{{ asset('assets/website/images/svg/003-contact-book.svg')}}" alt="Image" class="img-fluid" width="45">
										</div>
										<h3 class="textstyle">Time <br> Saving </h3>
										<p class="textstyle">Let us handle collections while you focus on expansion</p>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="box-3d">
									<div class="feature-v1" data-aos="fade-up" data-aos-delay="0">
										<div class="wrap-icon mb-3">
											<img src="{{ asset('assets/website/images/svg/004-percentage.svg')}}" alt="Image" width="45">
										</div>
										<h3 class="textstyle">Reliable <br> Cashflow </h3>
										<p class="textstyle">Never let delayed payments hold back your growth. </p>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="box-3d">
									<div class="feature-v1" data-aos="fade-up" data-aos-delay="100">
										<div class="wrap-icon mb-3">
											<img src="{{ asset('assets/website/images/svg/006-goal.svg')}}" alt="Image" width="45">
										</div>
										<h3 class="textstyle">Maintains Customer <br> Relationships </h3>
										<p class="textstyle">Use polite reminders to follow up on payments, maintains secures business relationships. </p>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="box-3d">
									<div class="feature-v1" data-aos="fade-up" data-aos-delay="200">
										<div class="wrap-icon mb-3">
											<img src="{{ asset('assets/website/images/svg/005-line-chart.svg')}}" alt="Image" width="45">
										</div>
										<h3 class="textstyle">Nationwide <br> Service </h3>
										<p class="textstyle">No matter where your are we will do the collection. </p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="unslate_co--section" id="services-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal textstyle">Our Services</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="row gutter-v3">
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="feature-v1 box-3d" data-aos="fade-up" data-aos-delay="0">
									<div class="wrap-icon mb-3">
										<!-- Save as assets/website/images/svg/001-options.svg -->
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="45" height="45">
											<g fill="none" stroke="#2b3842" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
												<rect x="6" y="18" width="40" height="28" rx="4" ry="4" />
												<path d="M46 22h8v12" />
												<rect x="10" y="22" width="20" height="12" rx="1" ry="1" />
												<line x1="12" y1="26" x2="26" y2="26" />
												<line x1="12" y1="30" x2="22" y2="30" />
												<polyline points="34,36 40,30 46,36" />
												<line x1="40" y1="44" x2="40" y2="30" />
											</g>
										</svg>
									</div>
									<h3 class="textstyle">Business Credit <br> Collection </h3>
									<p class="textstyle"> We collect payments from customers efficiently </p>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="feature-v1 box-3d" data-aos="fade-up" data-aos-delay="100">
									<div class="wrap-icon mb-3">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="45" height="45">
											<g fill="none" stroke="#2b3842" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
												<circle cx="26" cy="26" r="12" />
												<line x1="35" y1="35" x2="46" y2="46" />
												<path d="M14 38 C18 34, 24 32, 30 33" stroke-dasharray="3 3" />
												<path d="M44 18c-3 0-6 2.5-6 6 0 4 6 10 6 10s6-6 6-10c0-3.5-3-6-6-6z" />
												<circle cx="44" cy="24" r="2" fill="#2b3842" stroke="none" />
												<polyline points="39,27 42,30 47,24" stroke-width="3.2" />
											</g>
										</svg>
									</div>
									<h3 class="textstyle">Transparent <br> Tracking </h3>
									<p class="textstyle">Always know the status of your collections</p>
								</div>
							</div>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="feature-v1 box-3d" data-aos="fade-up" data-aos-delay="200">
									<div class="wrap-icon mb-3">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="45" height="45">
											<g fill="none" stroke="#2b3842" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
												<path d="M32 6 L10 14 v14 c0 14 10 22 22 24 12-2 22-10 22-24V14z" />
												<path d="M20 34c4-2 8-2 12 0" />
												<path d="M44 34c-4-2-8-2-12 0" />
												<path d="M24 36 l4 4 8-4" />
												<path d="M32 24c2-3 6-4 8-2 2 2 2 6-1 9" stroke-dasharray="1 0" />
											</g>
										</svg>
									</div>
									<h3 class="textstyle">Ethical <br> Process </h3>
									<p class="textstyle">Respectful, professional, and effective approach</p>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="unslate_co--section" id="promish-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal">Our Promise</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="row mt-5 justify-content-between">
							<div class="col-lg-7 mb-5 mb-lg-0">
								<figure class="dotted-bg gsap-reveal-img ">
									<img src="{{ asset('assets/website/images/pointers.png')}}" alt="Image" class="img-fluid">
								</figure>
							</div>
							<div class="col-lg-4 pr-lg-5">
								<h3 class="mb-4 heading-h3">
									<span class="gsap-reveal textstyle">With UdhariCrop by your side, you can</span>
								</h3>
								<div class="mb-4 gsap-reveal textstyle" style="font-size: 18px;">
									<!-- <p>With UdhariCrop by your side, you can:</p> -->
									<ul>
										<li>Bring in new customers</li>
										<li>Grow your business & explore new markets</li>
										<li>Strengthen customer relationships</li>
										<li>Save time & reduce financial stress</li>
									</ul>
								</div>
								<p class="gsap-reveal">
									<a href="#contact-section" class="btn btn-outline-pill btn-custom-light" style="background: #2c5f30; color: white;"> Get Back What’s Yours. </a>
								</p>
								<p class="lead gsap-reveal textstyle" style="text-align: justify;"> Because at the end of the day: <br>“Your Money, Our Responsibility.” </p>
								<p class="gsap-reveal textstyle" style="text-align: justify;"> Unpaid invoices and delayed payments can hurt your business growth. At UdhariCrop, we specialize in business credit collecting —ensuring you get paid on time without damaging your customer relationships. </p>
								<p class="gsap-reveal textstyle" style="text-align: justify;">Stop worrying about pending payments. Let UdhariCrop handle your collections, while you focus on building your future. </p>
							</div>
						</div>
					</div>
				</div>
				<div class="unslate_co--section section-counter" id="skills-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal textstyle">Our Happy Client</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="row pt-5">
							<div class="col-12" data-aos="fade-up" data-aos-delay="0">
								<div class="counter-v1 text-center">
									<span class="number-wrap">
										<span class="number number-counter" data-number="80">0</span>
										<span class="append-text textstyle">+</span>
									</span>
									<span class="counter-label textstyle">Clients</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- END .counter -->
				<div class="unslate_co--section" id="testimonial-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal textstyle">Clients Testimonials</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
					</div>
					<div class="owl-carousel testimonial-slider" data-aos="fade-up">
						<div>
							<div class="testimonial-v1">
								<div class="testimonial-inner-bg">
									<span class="quote">&ldquo;</span>
									<blockquote> Found the payment system easy to use after joining UdhariCrop and now focuses on his business while UdhariCrop handles everything else. </blockquote>
								</div>
								<div class="testimonial-author-info">
									<img src="{{ asset('assets/website/images/smilings.jpg')}}" alt="Image">
									<h3>Laxman Chaudhari</h3>
									<span class="d-block position">(Textile Business)</span>
								</div>
							</div>
						</div>
						<div>
							<div class="testimonial-v1">
								<div class="testimonial-inner-bg">
									<span class="quote">&ldquo;</span>
									<blockquote style="font-size: 19px;"> Was concerned that relationships with customers would deteriorate, but UdhariCrop's professional approach brought in payments and preserved the relationships. </blockquote>
								</div>
								<div class="testimonial-author-info">
									<img src="{{ asset('assets/website/images/smilings.jpg')}}" alt="Image">
									<h3>Praful Vayas</h3>
									<span class="d-block position"></span>
								</div>
							</div>
						</div>
						<div>
							<div class="testimonial-v1">
								<div class="testimonial-inner-bg">
									<span class="quote">&ldquo;</span>
									<blockquote> Customers were repeatedly delaying payments, but after joining UdhariCrop, the excuses stopped and payments started coming in on time. </blockquote>
								</div>
								<div class="testimonial-author-info">
									<img src="{{ asset('assets/website/images/smilings.jpg')}}" alt="Image">
									<h3>Maheshbhai Solanki</h3>
									<span class="d-block position">(Electronics Dealer)</span>
								</div>
							</div>
						</div>
						<div>
							<div class="testimonial-v1">
								<div class="testimonial-inner-bg">
									<span class="quote">&ldquo;</span>
									<blockquote> Found it difficult to get payments in the textile industry, but after joining UdhariCrop, payment collection began happening on time. </blockquote>
								</div>
								<div class="testimonial-author-info">
									<img src="{{ asset('assets/website/images/smilings.jpg')}}" alt="Image">
									<h3>Hardikbhai Dodhani</h3>
									<span class="d-block position">(Textile Supplier)</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="unslate_co--section" id="pricing-section">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal textstyle">UdhariCrop – Pricing Plans (With Benefits)</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="pricing-table-container">
							<div class="pricing-table-item animated-pricing-item" data-aos="fade-up" data-aos-delay="0">
								<h3 class="pricing-plan-title textstyle">1 Month</h3>
								<div class="pricing-price textstyle">
									<span class="pricing-currency">₹</span>
									<span class="pricing-amount">5,999</span>
									<span class="pricing-period">/month</span>
								</div>
								<div class="pricing-gst textstyle">(₹7,080 with GST)</div>
								<ul class="pricing-features">
									<li class="textstyle"><i class="fa fa-check-circle"></i> Up to 200 active accounts</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Customer A, B & C follow-up reminders</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Call & SMS customer calling</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> 24/7 online support</li>
									<li class="textstyle"><i class="fa fa-times-circle text-muted"></i> Advanced analytics</li>
								</ul>
								<a href="#contact-section" class="btn btn-outline-pill btn-custom-light pricing-btn gsap-reveal textstyle" style="color:white">Choose Plan</a>
							</div>
							<div class="pricing-table-item featured-pricing-item animated-pricing-item" data-aos="fade-up" data-aos-delay="100">
								<span class="pricing-ribbon textstyle">Most Popular</span>
								<h3 class="pricing-plan-title textstyle">6 Months</h3>
								<div class="pricing-price textstyle">
									<span class="pricing-currency">₹</span>
									<span class="pricing-amount">34,999</span>
									<span class="pricing-period">/6 months</span>
								</div>
								<div class="pricing-gst textstyle">(₹35,400 with GST)</div>
								<div class="pricing-offer textstyle">🎁 1 Month Free (Pay for 5, Get 6)</div>
								<ul class="pricing-features">
									<li class="textstyle"><i class="fa fa-check-circle"></i> Up to 200 active accounts</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Advanced follow-up sequence</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Email, SMS & WhatsApp customer reporting</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Dedicated account manager</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Advanced analytics</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> 20 account IVR calling facility availed</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> A, B, C, D customer calling support</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Monthly performance reports</li>
								</ul>
								<a href="#contact-section" class="btn btn-outline-pill btn-custom-light pricing-btn gsap-reveal textstyle" style="color:white">Choose Plan</a>
							</div>
							<div class="pricing-table-item animated-pricing-item" data-aos="fade-up" data-aos-delay="200">
								<h3 class="pricing-plan-title textstyle">12 Months</h3>
								<div class="pricing-price textstyle">
									<span class="pricing-currency">₹</span>
									<span class="pricing-amount">54,999</span>
									<span class="pricing-period">/year</span>
								</div>
								<div class="pricing-gst textstyle">(₹64,900 with GST)</div>
								<div class="pricing-offer textstyle">🎁 2 Months Free (Pay for 10, Get 12)</div>
								<ul class="pricing-features">
									<li class="textstyle"><i class="fa fa-check-circle"></i> Unlimited active accounts</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Customizable collection strategies</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Full-suite communication channels (Call, SMS, WhatsApp, Email)</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Priority support</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> In-depth analytics & insights</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> 200 customer IVR calling facility availed</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> A, B, C, D customer calling support</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Advanced analytics</li>
									<li class="textstyle"><i class="fa fa-check-circle"></i> Yearly growth report & business insights</li>
								</ul>
								<a href="#contact-section" class="btn btn-outline-pill btn-custom-light pricing-btn gsap-reveal textstyle" style="color:white">Choose Plan</a>
							</div>
						</div>
					</div>
				</div>
				<div class="unslate_co--section" id="contact-section" style="background: white;">
					<div class="container">
						<div class="section-heading-wrap text-center mb-5">
							<h2 class="heading-h2 text-center divider">
								<span class="gsap-reveal">Get In Touch</span>
							</h2>
							<span class="gsap-reveal">
								<img src="{{ asset('assets/website/images/divider.png')}}" alt="divider" width="76">
							</span>
						</div>
						<div class="row justify-content-between">
							<div class="col-md-6">
								<div class="contact-card aos-init aos-animate" data-aos="fade-up" data-aos-duration="900">
									<form method="post" class="form-outline-style-v1" id="contactForm" autocomplete="off" novalidate>
										<div class="form-row">
											{{ csrf_field() }}
											<div class="form-group col-lg-6 position-relative gsap-reveal">
												<label for="name" class="floating-label">Name</label>
												<input type="text" class="form-control pl-4 animated-input" id="name" name="name" placeholder=" " required>
											</div>
											<div class="form-group col-lg-6 position-relative gsap-reveal">
												<label for="email" class="floating-label">Email</label>
												<input type="email" class="form-control pl-4 animated-input" id="email" name="email" placeholder=" " required>
											</div>
											<div class="form-group col-lg-12 position-relative gsap-reveal">
												<label for="phone" class="floating-label">Phone</label>
												<input type="tel" class="form-control pl-4 animated-input" id="phone" name="phone" placeholder=" " required>
											</div>
											<div class="form-group col-lg-12 position-relative gsap-reveal">
												<label for="message" class="floating-label">Message</label>
												<textarea class="form-control pl-4 animated-input" id="message" name="message" rows="3" placeholder=" " required></textarea>
											</div>
										</div>
										<div class="form-group row gsap-reveal">
											<div class="col-md-12 d-flex align-items-center">
												<button type="submit" class="btn btn-gradient btn-lg btn-block" id="contactSubmitBtn">
													<span id="contactBtnText">Send Message</span>
													<span id="contactBtnSpinner" class="spinner-border spinner-border-sm ml-2" style="display:none;"></span>
												</button>
											</div>
										</div>
									</form>
									<div id="form-message-warning" class="mt-4 text-danger font-weight-bold" style="display:none;"></div>
									<div id="form-message-success" class="text-success font-weight-bold" style="display:none;"> Your message was sent, thank you! </div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="contact-info-v1 aos-init aos-animate" data-aos="fade-left" data-aos-duration="900">
									<div class="gsap-reveal d-block mb-3">
										<span class="d-block contact-info-label">
											<i class="fa fa-envelope"></i> Email </span>
										<a href="mailto:udharicrop@gmail.com" class="contact-info-val">udharicrop@gmail.com</a>
									</div>
									<div class="gsap-reveal d-block mb-3">
										<span class="d-block contact-info-label">
											<i class="fa fa-phone"></i> Phone </span>
										<a href="tel:+919725634112" class="contact-info-val">+91 97256 34112</a>
									</div>
									<div class="gsap-reveal d-block">
										<span class="d-block contact-info-label">
											<i class="fa fa-map-marker-alt"></i> Address </span>
										<address class="contact-info-val"> 14/1645 BLOCK NO-7, 1ST & 2ND FLOOR, <br> JADIYA COMPOUND, B/H SAHARA COMPLEX, KHATODARA, SURAT-395002 </address>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- END .unslate_co-site-inner -->
			<footer class="unslate_co--footer unslate_co--section">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-md-7">
							<div class="footer-site-logo">
								<a href="#">{{ config('app.name', 'Udharicrop') }}
									<span>.</span>
								</a>
							</div>
							<ul class="footer-site-social">
								<li>
									<a target="_blank" href="https://www.facebook.com/profile.php?id=61577860872708">
										<i class="fab fa-facebook-f"></i>
									</a>
								</li>
								<li>
									<a target="_blank" href="https://x.com/udharicrop">
										<i class="fab fa-x-twitter"></i>
									</a>
								</li>
								<li>
									<a target="_blank" href="https://www.instagram.com/udharicrop/">
										<i class="fab fa-instagram"></i>
									</a>
								</li>
								<li>
									<a target="_blank" href="https://www.youtube.com/@UdhariCrop">
										<i class="fab fa-youtube"></i>
									</a>
								</li>
								<li>
									<a target="_blank" href="https://www.linkedin.com/company/udharicrop/">
										<i class="fab fa-linkedin-in"></i>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</footer>
		</div>
		<!-- Loader -->
		<!-- <div id="unslate_co--overlayer"></div><div class="site-loader-wrap"><div class="site-loader"></div></div> -->
		<script src="{{ asset('assets/website/scripts-dist.js') }}"></script>
		<script src="{{ asset('assets/website/main.js') }}"></script>
		<script>
			document.addEventListener('DOMContentLoaded', function() {
				const form = document.getElementById('contactForm');
				const nameInput = document.getElementById('name');
				const emailInput = document.getElementById('email');
				const phoneInput = document.getElementById('phone');
				const messageInput = document.getElementById('message');
				const formMessageWarning = document.getElementById('form-message-warning');
				const formMessageSuccess = document.getElementById('form-message-success');

				function showValidation(input) {
					if (input.checkValidity()) {
						input.classList.remove('is-invalid');
						input.classList.add('is-valid');
					} else {
						input.classList.remove('is-valid');
						input.classList.add('is-invalid');
					}
				}

				function validateEmail(email) {
					const re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
					return re.test(String(email).toLowerCase());
				}

				function validatePhone(phone) {
					const re = /^\d{10}$/;
					return re.test(String(phone));
				}
				// Add event listeners for instant validation on user input
				nameInput.addEventListener('input', () => showValidation(nameInput));
				emailInput.addEventListener('input', () => {
					if (validateEmail(emailInput.value)) {
						emailInput.classList.remove('is-invalid');
						emailInput.classList.add('is-valid');
					} else {
						emailInput.classList.remove('is-valid');
						emailInput.classList.add('is-invalid');
					}
				});
				phoneInput.addEventListener('input', () => {
					if (validatePhone(phoneInput.value)) {
						phoneInput.classList.remove('is-invalid');
						phoneInput.classList.add('is-valid');
					} else {
						phoneInput.classList.remove('is-valid');
						phoneInput.classList.add('is-invalid');
					}
				});
				messageInput.addEventListener('input', () => showValidation(messageInput));
				// Handle form submission
				form.addEventListener('submit', function(event) {
					event.preventDefault();
					event.stopPropagation();
					let isValid = true;
					const inputs = [nameInput, emailInput, phoneInput, messageInput];
					inputs.forEach(input => {
						// Manual checks for custom validation
						if (input.id === 'email' && !validateEmail(input.value)) {
							isValid = false;
							input.classList.add('is-invalid');
						} else if (input.id === 'phone' && !validatePhone(input.value)) {
							isValid = false;
							input.classList.add('is-invalid');
						} else if (!input.checkValidity()) {
							isValid = false;
							input.classList.add('is-invalid');
						} else {
							input.classList.remove('is-invalid');
						}
					});
					if (isValid) {
						// Hide error messages
						formMessageWarning.style.display = 'none';
						formMessageSuccess.style.display = 'none';

						// Button loading state
						const submitBtn = document.getElementById('contactSubmitBtn');
						const btnText = document.getElementById('contactBtnText');
						const btnSpinner = document.getElementById('contactBtnSpinner');
						submitBtn.disabled = true;
						btnText.style.display = 'none';
						btnSpinner.style.display = 'inline-block';

						// ✅ Make AJAX call
						// fetch('/sendContactMail', {
						// 	method: 'POST',
						// 	headers: {
						// 		'Content-Type': 'application/json',
						// 		'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
						// 	},
						// 	body: JSON.stringify({
						// 		name: nameInput.value,
						// 		email: emailInput.value,
						// 		phone: phoneInput.value,
						// 		message: messageInput.value
						// 	})
						// })
						.then(response => response.json())
						.then(data => {
							if (data.status) {
								form.reset();
								form.classList.remove('was-validated');
								formMessageSuccess.innerHTML = data.message || 'Message sent successfully!';
								formMessageSuccess.style.display = 'block';
							} else {
								formMessageWarning.innerHTML = data.message || 'Something went wrong.';
								formMessageWarning.style.display = 'block';
							}
						})
						.catch(() => {
							formMessageWarning.innerHTML = 'Server error, please try again.';
							formMessageWarning.style.display = 'block';
						})
						.finally(() => {
							submitBtn.disabled = false;
							btnText.style.display = 'inline';
							btnSpinner.style.display = 'none';
						});

					} else {
						formMessageWarning.innerHTML = 'Please fix the errors in the form.';
						formMessageWarning.style.display = 'block';
					}
					form.classList.add('was-validated');
				});
			});
		</script>
		<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
		<script>
			AOS.init();
		</script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
		<script>
		document.addEventListener("DOMContentLoaded", function() {
			const title = document.querySelector(".hero-title");
			if (!title) return console.warn("No .hero-title element found");

			// Preserve spaces and split into span.char
			const raw = title.textContent.trim();
			title.innerHTML = raw.split("").map(c => `<span class="char">${c === " " ? "&nbsp;" : c}</span>`).join("");

			const chars = gsap.utils.toArray(".hero-title .char");

			// Entrance timeline (funny, bouncy)
			gsap.timeline()
			.from(chars, {
				y: () => gsap.utils.random(-120, 120),
				x: () => gsap.utils.random(-60, 60),
				rotation: () => gsap.utils.random(-160, 160),
				scale: 0,
				opacity: 0,
				duration: 0.9,
				ease: "back.out(1.7)",
				stagger: 0.06
			})
			.add(() => startFunnyLoop(chars), "+=0.12"); // start loop after entrance

			// Continuous loop: one tween per char, repeats forever, random values refresh each repeat
			function startFunnyLoop(chars) {
			chars.forEach((el, i) => {
				gsap.to(el, {
				y: () => gsap.utils.random(-8, 8),
				rotation: () => gsap.utils.random(-10, 10),
				scale: () => gsap.utils.random(0.94, 1.08),
				duration: () => gsap.utils.random(0.45, 0.9),
				ease: "sine.inOut",
				repeat: -1,
				yoyo: true,
				delay: i * 0.03,       // small desync
				repeatRefresh: true   // IMPORTANT: re-evaluates the function values each repeat
				});
			});
			}

			// Fallback note:
			// If your GSAP version doesn't support `repeatRefresh` (requires v3.11+),
			// replace `repeatRefresh: true` with:
			// onRepeat: function() {
			//   gsap.set(this.targets(), {
			//     y: gsap.utils.random(-8,8),
			//     rotation: gsap.utils.random(-10,10),
			//     scale: gsap.utils.random(0.94,1.08)
			//   });
			// }
		});
		</script>
	</body>
</html>