<!DOCTYPE html>
<html lang="en">

<head>

	<title>Mizzle - Technology and Corporate Bootstrap Theme</title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Webestica.com">
	<meta name="description" content="Technology and Corporate Bootstrap Theme">

	<!-- Dark mode -->
	<script>
		const storedTheme = localStorage.getItem('theme')
 
		const getPreferredTheme = () => {
			if (storedTheme) {
				return storedTheme
			}
			return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light'
		}

		const setTheme = function (theme) {
			if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
				document.documentElement.setAttribute('data-bs-theme', 'dark')
			} else {
				document.documentElement.setAttribute('data-bs-theme', theme)
			}
		}

		setTheme(getPreferredTheme())

		window.addEventListener('DOMContentLoaded', () => {
		    var el = document.querySelector('.theme-icon-active');
			if(el != 'undefined' && el != null) {
				const showActiveTheme = theme => {
				const activeThemeIcon = document.querySelector('.theme-icon-active use')
				const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
				const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

				document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
					element.classList.remove('active')
				})

				btnToActive.classList.add('active')
				activeThemeIcon.setAttribute('href', svgOfActiveBtn)
			}

			window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
				if (storedTheme !== 'light' || storedTheme !== 'dark') {
					setTheme(getPreferredTheme())
				}
			})

			showActiveTheme(getPreferredTheme())

			document.querySelectorAll('[data-bs-theme-value]')
				.forEach(toggle => {
					toggle.addEventListener('click', () => {
						const theme = toggle.getAttribute('data-bs-theme-value')
						localStorage.setItem('theme', theme)
						setTheme(theme)
						showActiveTheme(theme)
					})
				})

			}
		})
		
	</script>

	<!-- Favicon -->
	<link rel="shortcut icon" href="assets/images/favicon.ico">

	<!-- Google Font -->
	<link rel="preconnect" href="../fonts.googleapis.com/index.html">
	<link rel="preconnect" href="../fonts.gstatic.com/index.html" crossorigin>
	<link href="../fonts.googleapis.com/css29c1d.css?family=Instrument+Sans:wght@400;500;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">

	<!-- Plugins CSS -->
	<link rel="stylesheet" type="text/css" href="assets/vendor/font-awesome/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">
	<link rel="stylesheet" type="text/css" href="assets/vendor/swiper/swiper-bundle.min.css">
	
	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>

<body>

<?php include 'include/header.php'; ?>


<!-- **************** MAIN CONTENT START **************** -->
<main>



<!-- =======================
Main hero START -->
<section class="pt-lg-8 pt-xl-9">
	<div class="container pt-4 pt-lg-0">
		<!-- Title -->
		<div class="inner-container-small text-center mb-4 mb-lg-6">
			<h1 class="mb-4">Effortless Software Integration</h1>
			<p>Unlock the full potential of your software by seamlessly integrating it with other essential tools and services.</p>
		</div>

		<!-- Images -->
		<div class="d-flex justify-content-center align-items-center gap-2 gap-sm-4">
			<!-- Icon -->
			<div class="icon-md text-center shadow-sm bg-white rounded-circle flex-shrink-0 d-none d-md-block">
				<img src="assets/images/elements/gicon.svg" class="w-20px" alt="">
			</div>

			<!-- Icon -->
			<div class="icon-lg text-center shadow-sm bg-white rounded-circle flex-shrink-0 d-none d-sm-block">
				<img src="assets/images/elements/mailchimp.svg" class="w-30px" alt="">
			</div>

			<!-- Icon -->
			<div class="icon-xl text-center shadow-sm bg-white rounded-circle flex-shrink-0">
				<img src="assets/images/elements/slack.html" class="w-50px" alt="">
			</div>

			<!-- Icon -->
			<div class="icon-xxl text-center shadow-sm bg-white rounded-circle flex-shrink-0 btn-ripple" style="line-height: 6.8rem;">
				<img src="assets/images/logo-icon.html" class="w-80px" alt="">
			</div>

			<!-- Icon -->
			<div class="icon-xl text-center shadow-sm bg-white rounded-circle flex-shrink-0">
				<img src="assets/images/elements/dropbox.html" class="w-50px" alt="">
			</div>

			<!-- Icon -->
			<div class="icon-lg text-center shadow-sm bg-white rounded-circle flex-shrink-0 d-none d-sm-block">
				<img src="assets/images/elements/webflow.svg" class="w-30px" alt="">
			</div>

			<!-- Icon -->
			<div class="icon-md text-center shadow-sm bg-white rounded-circle flex-shrink-0 d-none d-md-block">
				<img src="assets/images/elements/reddit.svg" class="w-20px" alt="">
			</div>
		</div>
	</div>	
</section>
<!-- =======================
Main hero END -->

<!-- =======================
Integration grid START -->
<section class="pt-0">
	<div class="container">

		<!-- Title -->
		<div class="d-lg-flex justify-content-between align-items-center mb-4 mb-lg-5">
			<!-- Title -->
			<h4 class="mb-3 mb-lg-0">Explore integration</h4>
			<!-- Tabs -->
			<ul class="nav nav-pills gap-1 nav-pills-light">
				<li class="nav-item">
					<a class="nav-link active">All</a>
				</li>
				<li class="nav-item">
					<a class="nav-link">Assets</a>          
				</li>
				<li class="nav-item">
					<a class="nav-link">Domain</a>        
				</li>
				<li class="nav-item">
						<a class="nav-link">Ecommerce</a>        
				</li>
				<li class="nav-item">
					<a class="nav-link">Social</a>        
				</li>
			</ul>
	 	</div>

		<!-- Integration items START -->
		<div class="row g-4 g-lg-5">
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/github.svg" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Github</h6>
						</div>
						<p>GitHub employs Git, a distributed version control system, to track changes to code over time. </p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/dropbox.html" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Dropbox</h6>
						</div>
						<p>Integrating Dropbox with backup solutions can provide an additional layer of data protection.</p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/reddit.svg" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Reddit</h6>
						</div>
						<p>With Reddit integration, you can easily share Reddit posts or comments on other like blogs or websites.</p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/mailchimp.svg" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Mailchimp</h6>
						</div>
						<p>Integrating with data analysis tools allows for deeper segmentation and personalized messaging.  </p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/shopify.html" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Shopify</h6>
						</div>
						<p>Shopify employs Git, a distributed version control system, to track changes to code over time. </p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/slack.html" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Slack</h6>
						</div>
						<p>Integrating Slack with project management tools like Trello, Asana, or Jira enables teams to receive.</p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/google-drive.html" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Drive</h6>
						</div>
						<p>GitHub employs Git, a distributed version control system, to track changes to code over time. </p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
	
			<!-- Item -->
			<div class="col-sm-6 col-lg-4 col-xl-3">
				<div class="card card-hover-shadow border-primary-hover border h-100 p-4">
					<div class="card-body p-0">
						<!-- Logo -->
						<div class="d-flex gap-3 align-items-center mb-3">
							<img src="assets/images/elements/webflow.svg" class="h-40px" alt="Integrations-icon">
							<h6 class="mb-0">Webflow</h6>
						</div>
						<p>Integrating Webflow with CRM systems like HubSpot or Salesforce enables seamless data synchronization.</p>
					</div>
	
					<div class="card-footer bg-transparent p-0 mt-6">
						<a href="integration-single.html" class="icon-link icon-link-hover heading-color text-primary-hover stretched-link mb-0">View integration<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>	
		</div>	
		<!-- Integration items END -->

	</div>
</section>
<!-- =======================
Integration grid END -->

<!-- =======================
Technical details START -->
<section class="pb-0">
	<div class="container">
		<!-- Title -->
		<div class="inner-container text-center mb-4 mb-sm-6">
			<h2 class="mb-4">Technical details</h2>
			<p class="mb-0">The sound quality of AirPods is impressive. They offer rich, clear, and well-balanced audio performance, making them ideal for listening to music, watching movies, or making calls.</p>
		</div>

		<!-- Technical features START -->
		<div class="row g-4 align-items-center">
			<!-- Features -->
			<div class="col-lg-4 order-1">
				<!-- Item -->
				<div class="d-flex justify-content-lg-end mb-4 mb-lg-8">
					<div class="text-lg-end order-1 ms-3 ms-lg-0 me-lg-3">
						<h6 class="mb-1">Audio Specification</h6>
						<small>(Custom high-excursion, Noise Cancellation, Adaptive Transparency, Adaptive EQ)</small>
					</div>
					<!-- Icon -->
					<div class="icon-lg bg-light heading-color rounded flex-shrink-0 order-lg-2"><i class="bi bi-volume-up fa-xl"></i></div>
				</div>

				<!-- Item -->
				<div class="d-flex justify-content-lg-end mb-4 mb-lg-8 me-5">
					<div class="text-lg-end order-1 ms-3 ms-lg-0 me-lg-3">
						<h6 class="mb-1">Physical Units</h6>
						<small>Height: 1.78 inches, Width: 2.39 inches, Depth: 0.85 inches, Weight: 1.79 ounces</small>
					</div>
					<!-- Icon -->
					<div class="icon-lg bg-light heading-color rounded flex-shrink-0 order-lg-2"><i class="bi bi-rulers fa-xl"></i></div>
				</div>

				<!-- Item -->
				<div class="d-flex justify-content-lg-end">
					<div class="text-lg-end order-1 ms-3 ms-lg-0 me-lg-3">
						<h6 class="mb-1">Immersive Sound</h6>
						<small>Personalized Spatial Audio with dynamic head tracking</small>
					</div>
					<!-- Icon -->
					<div class="icon-lg bg-light heading-color rounded flex-shrink-0 order-lg-2"><i class="bi bi-soundwave fa-xl"></i></div>
				</div>
			</div>

			<!-- Image -->
			<div class="col-md-7 col-lg-4 mx-auto position-relative order-lg-2">
				<img src="assets/images/products/02.html" class="px-4 z-index-1 position-relative" alt="Technical-img">
				<!-- SVG decoration -->
				<figure class="position-absolute top-50 start-0 mt-n8 ms-n7 ms-xl-n3 d-none d-md-block">
					<svg class="fill-dark" style="opacity:0.04;" width="462" height="134" viewBox="0 0 462 134" xmlns="../www.w3.org/2000/svg.html">
						<path d="M228.306 134.023H233.719L233.719 0.0231934H228.306L228.306 134.023Z"/>
						<path d="M215.669 114.059H221.082V19.9878H215.669V114.059Z"/>
						<path d="M164.853 112.208H170.266V21.7726H164.853V112.208Z"/>
						<path d="M126.81 112.208H132.223V21.7724H126.81L126.81 112.208Z"/>
						<path d="M38.0364 112.208H43.4492L43.4492 21.7726H38.0364L38.0364 112.208Z"/>
						<path d="M241.009 114.059H246.422V19.9878H241.009V114.059Z"/>
						<path d="M202.966 104.473H208.379V29.573H202.966V104.473Z"/>
						<path d="M253.712 104.473H259.125V29.573H253.712V104.473Z"/>
						<path d="M279.056 104.473H284.469V29.573H279.056V104.473Z"/>
						<path d="M304.462 104.473H309.875V29.573H304.462V104.473Z"/>
						<path d="M291.759 112.208H297.172V21.7724H291.759V112.208Z"/>
						<path d="M329.806 112.208H335.219V21.7724H329.806V112.208Z"/>
						<path d="M177.556 104.605H182.969V29.4412H177.556V104.605Z"/>
						<path d="M152.216 104.605H157.629V29.4412H152.216V104.605Z"/>
						<path d="M88.763 104.605H94.1758L94.1758 29.4412H88.763L88.763 104.605Z"/>
						<path d="M50.7396 104.605H56.1523L56.1523 29.4412H50.7396L50.7396 104.605Z"/>
						<path d="M190.259 91.1194H195.672V42.927H190.259V91.1194Z"/>
						<path d="M266.419 91.1194H271.832V42.927H266.419V91.1194Z"/>
						<path d="M317.165 86.7563H322.578V47.2901H317.165V86.7563Z"/>
						<path d="M342.509 86.7563H347.922V47.2901H342.509V86.7563Z"/>
						<path d="M393.189 86.7561H398.602V47.2899H393.189V86.7561Z"/>
						<path d="M431.298 93.3008H436.711V40.6792H431.298V93.3008Z"/>
						<path d="M443.915 88.4087H449.328V45.6371H443.915V88.4087Z"/>
						<path d="M456.618 81.5334H462.031V52.5122H456.618V81.5334Z"/>
						<path d="M355.212 97.1353H360.625V36.9113H355.212V97.1353Z"/>
						<path d="M380.552 97.1353H385.965V36.9113H380.552V97.1353Z"/>
						<path d="M367.872 104.605H373.285V29.4412H367.872V104.605Z"/>
						<path d="M405.892 104.605H411.305V29.4409H405.892V104.605Z"/>
						<path d="M418.595 112.208H424.008V21.7724H418.595V112.208Z"/>
						<path d="M25.3333 93.301H30.7461L30.7461 40.6794H25.3333L25.3333 93.301Z"/>
						<path d="M101.466 97.1353H106.879L106.879 36.9113H101.466V97.1353Z"/>
						<path d="M76.0833 97.1353H81.4961L81.4961 36.9113H76.0833V97.1353Z"/>
						<path d="M139.513 86.7561H144.926V47.2899H139.513V86.7561Z"/>
						<path d="M114.103 86.7561H119.516V47.2899H114.103V86.7561Z"/>
						<path d="M63.4466 86.7561H68.8594V47.2899H63.4466L63.4466 86.7561Z"/>
						<path d="M12.72 88.4092H18.1328L18.1328 45.6376H12.72L12.72 88.4092Z"/>
						<path d="M0.0169144 81.5337H5.42969L5.42969 52.5125H0.0169144L0.0169144 81.5337Z"/>
					</svg>
				</figure>
			</div>

			<!-- Features -->
			<div class="col-lg-4 order-3">
				<!-- Item -->
				<div class="d-flex mb-4 mb-lg-8">
					<!-- Icon -->
					<div class="icon-lg bg-light heading-color rounded flex-shrink-0"><i class="bi bi-box-seam fa-xl"></i></div>
					<div class="ms-3">
						<h6 class="mb-1">Included In Box</h6>
						<small>AirPods Pro, Charging Casen, USB-C Cable, Documentation</small>
					</div>
				</div>

				<!-- Item -->
				<div class="d-flex mb-4 mb-lg-8 ms-lg-5">
					<!-- Icon -->
					<div class="icon-lg bg-light heading-color rounded flex-shrink-0"><i class="bi bi-battery-charging fa-xl"></i></div>
					<div class="ms-3">
						<h6 class="mb-1">Best Battery Life</h6>
						<small>Up to 30 hours of listening time, Up to 24 hours of talk time</small>
					</div>
				</div>

				<!-- Item -->
				<div class="d-flex">
					<!-- Icon -->
					<div class="icon-lg bg-light heading-color rounded flex-shrink-0"><i class="bi bi-fingerprint fa-xl"></i></div>
					<div class="ms-3">
						<h6 class="mb-1">Sensors</h6>
						<small>Dual beamforming microphones, Skin-detect sensor, Touch control</small>
					</div>
				</div>
			</div>
		</div>
		<!-- Technical features END -->
	</div>
</section>
<!-- =======================
Technical details END -->

<!-- =======================
Steps START -->
<section class="pb-0">
	<div class="container">
		<!-- Title -->
		<div class="inner-container-small text-center mb-4 mb-sm-5">
			<h2 class="mb-4">Get plant diagnoses in 3 easy steps</h2>
			<p class="mb-0">Simply take a picture of your plant and get an instant identification. Our app uses advanced technology to quickly and accurately diagnose any plant problem</p>
		</div>

		<!-- Slider START -->
		<div class="swiper" data-swiper-options='{
			"spaceBetween": 30,
			"pagination":{
				"el":".swiper-pagination"
			},
			"breakpoints": {
				"576": {"slidesPerView": 1}, 
				"768": {"slidesPerView": 2}, 
				"992": {"slidesPerView": 3}
			}}'>

			<!-- Slider items -->
			<div class="swiper-wrapper">
				<!-- Step item -->
				<div class="swiper-slide h-100">
					<div class="card bg-light overflow-hidden p-4 p-sm-5 h-100">
						<!-- Card body -->
						<div class="card-body p-0 pb-5">
							<!-- Number -->
							<div class="icon-lg bg-dark rounded-circle fw-bold text-white mb-3">01</div>
							<h5>Download app</h5>
							<p class="heading-color">Download the Mizzle app for Windows, Mac, or Android devices.</p>

							<!-- Buttons -->
							<a href="#"><img src="assets/images/elements/android.html" class="h-30px me-3" alt="icon-img"></a>
							<a href="#"><img src="assets/images/elements/microsoft.html" class="h-30px me-3" alt="icon-img"></a>
							<a href="#"><img src="assets/images/elements/apple.svg" class="h-30px" alt="icon-img"></a>
						</div>

						<!-- Card footer -->
						<div class="card-footer bg-transparent p-0">
							<div class="iphone-x iphone-x-small rotate-335 m-auto mb-n9 me-n5 mt-4" style="background: url(assets/images/mokeup/app-placeholder3.html); background-size: 100%; width: 280px; height:430px">
								<i></i>
								<b style="left: 5%;"></b>
							</div>
						</div>
					</div>
				</div>

				<!-- Step item -->
				<div class="swiper-slide h-100">
					<div class="card bg-light overflow-hidden p-4 p-sm-5 h-100">
						<!-- Card body -->
						<div class="card-body p-0 pb-5">
							<!-- Number -->
							<div class="icon-lg bg-dark rounded-circle fw-bold text-white mb-3">02</div>
							<h5>Create account</h5>
							<p class="heading-color">Sign up for a free Mizzle account. One account for all devices.</p>

							<!-- Buttons -->
							<a href="#" class="btn btn-sm btn-white mb-0">14 days free trial</a>
						</div>

						<!-- Card footer -->
						<div class="card-footer bg-transparent p-0">
							<div class="iphone-x iphone-x-small m-auto mb-n9 mt-4" style="background: url(assets/images/mokeup/app-placeholder4.html); background-size: 100%; width: 280px; height:430px">
								<i></i>
								<b style="left: 5%;"></b>
							</div>
						</div>
					</div>
				</div>

				<!-- Step item -->
				<div class="swiper-slide h-100">
					<div class="card bg-light overflow-hidden p-4 p-sm-5 h-100">
						<!-- Card body -->
						<div class="card-body p-0 pb-5">
							<!-- Number -->
							<div class="icon-lg bg-dark rounded-circle fw-bold text-white mb-3">03</div>
							<h5>You're ready to go</h5>
							<p class="heading-color mb-2">Enjoy the amazing Mizzle experience and start exploring the app today.</p>

							<!-- Buttons -->
							<a href="#">Check our FAQs for help</a>
						</div>

						<!-- Card footer -->
						<div class="card-footer bg-transparent p-0 mb-n9 ms-n5 mt-4">
							<div class="iphone-x iphone-x-small rotate-33 m-auto" style="background: url(assets/images/mokeup/app-placeholder.html); background-size: 100%; width: 280px; height:430px">
								<i></i>
								<b style="left: 5%;"></b>
							</div>
						</div>
					</div>
				</div>
			</div>	
			<!-- Slider Pagination -->
			<div class="swiper-pagination swiper-pagination-primary position-relative mt-4"></div>
		</div> <!-- Slider END -->
	</div>
</section>
<!-- =======================
Steps END -->

<!-- =======================
CTA START -->
<section class="position-relative z-index-2 py-0 mb-n7">
	<div class="container position-relative">
		<div class="bg-primary rounded position-relative overflow-hidden p-4 p-sm-5">

			<!-- SVG decoration -->
			<figure class="position-absolute top-0 start-0 ms-n8">
				<svg width="371" height="354" viewBox="0 0 371 354" fill="none" xmlns="../www.w3.org/2000/svg.html">
					<ellipse cx="172.5" cy="176.5" rx="131.5" ry="125.5" fill="url(#paint0_linear_195_2)"></ellipse>
					<ellipse cx="185.5" cy="177" rx="185.5" ry="177" fill="url(#paint1_linear_195_2)"></ellipse>
					<defs>
					<linearGradient id="paint0_linear_195_2" x1="172.5" y1="51" x2="172.5" y2="302" gradientUnits="userSpaceOnUse">
					<stop offset="0.0569271" stop-color="#D9D9D9" stop-opacity="0.5"></stop>
					<stop offset="0.998202" stop-color="#D9D9D9" stop-opacity="0"></stop>
					</linearGradient>
					<linearGradient id="paint1_linear_195_2" x1="185.5" y1="0" x2="185.5" y2="354" gradientUnits="userSpaceOnUse">
					<stop offset="0.0569271" stop-color="#D9D9D9" stop-opacity="0.2"></stop>
					<stop offset="0.998202" stop-color="#D9D9D9" stop-opacity="0"></stop>
					</linearGradient>
					</defs>
				</svg>
			</figure>

			<!-- Image decoration -->
			<div class="position-absolute end-0 bottom-0 me-sm-5">
				<img src="assets/images/elements/cta-vector.svg" class="h-200px" alt="vector-img">
			</div>

			<div class="row g-4 position-relative">
				<!-- Title and inputs -->
				<div class="col-lg-7 mx-auto text-center">
					<!-- Title -->
					<h2 class="text-white mb-4">Take Your Business to the Next Level</h2>
					<p class="text-white mb-4">Explore the possibilities and discover how integrating with [Your SaaS Product] can take your business to the next level.</p>
					<!-- Button -->
					<a href="#" class="btn btn-dark">Optimize Your Workflow</a>
				</div>

			</div> <!-- Row END -->
		</div>
	</div>
</section>
<!-- =======================
CTA END -->

</main>


<?php include 'include/footer.php'; ?>