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

<main>
<!-- =======================
Main Banner START -->
<section class="p-0">
	<!-- Slider START -->
	<div class="swiper overflow-hidden" data-swiper-options='{
		"effect": "fade", "fadeEffect": {"crossFade": true},
		"speed":"1000",
		"autoplay":{
			"delay": 4000, 
			"disableOnInteraction": false
		},
		"pagination":{
			"el":".swiper-pagination",
			"clickable":"true"
		}}'>

		<div class="swiper-wrapper">
			<!-- Slider item -->
			<div class="swiper-slide">
				<div class="card overflow-hidden min-vh-100 rounded-0" style="background:url(assets/images/bg/09.jpg) no-repeat; background-size:cover; background-position:center;">
					<!-- Bg overlay -->
					<div class="bg-overlay bg-linear-overlay"></div>

					<!-- Card image overlay -->
					<div class="position-relative z-index-2 d-flex flex-column m-auto h-100 py-7">
						<div class="container">
							<div class="row">
								<div class="col-sm-11 col-lg-8 col-xl-7 text-center m-auto">
									<span class="bg-white bg-opacity-10 text-white small rounded-3 px-3 py-2">SOLUTIONS TO PILFERAGE &amp; ADULTERATION</span>
									<!-- Title -->
									<h1 class="text-white my-4">Plastic Seals Manufacturer in India: <span class="text-primary">Tamper-Proof</span> Seals Since 1984</h1>
									<p class="text-white mb-4">Pull &amp; fasten seals, drum seals and security seals for oil, chemical, dairy, courier and utility industries.</p>
									<a class="btn btn-lg btn-white icon-link icon-link-hover mb-0" href="#">Explore Our Seals<i class="bi bi-arrow-right"></i> </a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Slider item -->
			<div class="swiper-slide">
				<div class="card overflow-hidden min-vh-100 rounded-0" style="background:url(assets/images/bg/09.jpg) no-repeat; background-size:cover; background-position:center;">
					<!-- Bg overlay -->
					<div class="bg-overlay bg-linear-overlay"></div>

					<!-- Content -->
					<div class="position-relative z-index-2 d-flex flex-column m-auto h-100 py-7">
						<div class="container">
							<div class="row">
								<div class="col-sm-11 col-lg-8 mt-auto">
									<!-- Title -->
									<h1 class="text-white display-4 mb-4">Made in <span class="fw-light">Valsad,</span> Trusted <span class="fw-light">Overseas</span></h1>
									<p class="text-white mb-4">Made at our ISO 9001 certified facility in Valsad, Gujarat, and exported to the Gulf, Middle East and Africa.</p>
									<a class="btn btn-lg btn-primary icon-link icon-link-hover mb-0" href="#">Get a Quote<i class="bi bi-arrow-right"></i> </a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Slider Pagination -->
		<div class="swiper-pagination swiper-pagination-line position-absolute bottom-0 mb-3"></div>
	</div>
	<!-- Slider END -->
</section>
<!-- =======================
Main Banner END -->
	
   
<!-- =======================
Service START -->
<Section class="pb-0">
	<div class="container">
		<!-- Title -->
		<div class="row align-items-center mb-4 mb-md-6">
			<div class="col-md-6 mb-3 mb-md-0">
				<h2 class="mb-0">Tamper Proof Plastic Seals for Every Sealing Need</h2>
			</div>

			<div class="col-md-4 ms-auto text-md-end">
				<a href="#" class="btn btn-dark mb-0">View All Seals</a>
			</div>
		</div>

		<!-- Service box START -->
		<div class="swiper" data-swiper-options='{
			"loop": false,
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

				<div class="swiper-slide">
					<div class="card bg-primary p-5 mt-lg-7">
						<!-- Card header -->
						<div class="card-header bg-transparent d-flex justify-content-between p-0 pb-6">
							<h5 class="me-4 mb-0"><a href="pull-and-fasten-plastic-seals.php" class="stretched-link heading-color">Pull &amp; Fasten Plastic Seals</a></h5>
							<!-- Button -->
							<a href="#" class="btn btn-round btn-light border flex-shrink-0"><i class="bi bi-arrow-up-right"></i></a>
						</div>

						<!-- Card body -->
						<div class="card-body p-0">
							<!-- Icon -->
							<figure class="heading-color mb-5">
								<svg width="79" height="90" viewBox="0 0 79 90" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M78.3117 35.252L62.0851 26.4733C61.7532 26.2904 61.3476 26.2904 61.0341 26.4733L56.7562 28.7777V9.88519C56.7562 9.48283 56.5349 9.11705 56.1846 8.91587L39.958 0.137167C39.6261 -0.0457224 39.2204 -0.0457224 38.9069 0.137167L22.6803 8.91587C22.33 9.11705 22.1087 9.48283 22.1087 9.88519V28.7777L17.8492 26.4733C17.5173 26.2904 17.1117 26.2904 16.7982 26.4733L0.571618 35.252C0.221271 35.4532 0 35.8189 0 36.2213V68.4099C0 68.8122 0.221271 69.178 0.571618 69.3792L16.7982 78.1579C17.1301 78.3408 17.5358 78.3408 17.8492 78.1579L22.1087 75.8535V80.1148C22.1087 80.5172 22.33 80.883 22.6803 81.0841L38.9069 89.8628C39.2388 90.0457 39.6445 90.0457 39.958 89.8628L56.1846 81.0841C56.5349 80.883 56.7562 80.5172 56.7562 80.1148V75.8535L61.0157 78.1579C61.3476 78.3408 61.7532 78.3408 62.0667 78.1579L78.2933 69.3792C78.6436 69.178 78.8649 68.8122 78.8649 68.4099V36.2213C78.8833 35.8189 78.6621 35.4532 78.3117 35.252ZM61.5504 28.6862L75.4721 36.2213L61.5504 43.7564L47.6287 36.2213L61.5504 28.6862ZM39.4232 65.7031L25.5016 58.1681L39.4232 50.633L53.3449 58.1681L39.4232 65.7031ZM34.629 36.2213C34.629 35.8189 34.4077 35.4532 34.0574 35.252L24.303 29.9848V11.7324L38.3169 19.3223V48.7492L34.629 50.7427V36.2213ZM54.5435 29.9848L44.7891 35.252C44.4387 35.4532 44.2175 35.8189 44.2175 36.2213V50.7244L40.5296 48.7309V19.3223L54.5435 11.7324V29.9848ZM56.1846 57.1987L46.4302 51.9315V38.0685L60.444 45.6584V75.3414L56.7562 73.3479V58.1681C56.7562 57.7657 56.5349 57.3999 56.1846 57.1987ZM39.4232 2.35013L53.3449 9.88519L39.4232 17.4202L25.5016 9.88519L39.4232 2.35013ZM17.2961 28.6862L31.2177 36.2213L17.2961 43.7564L3.37439 36.2213L17.2961 28.6862ZM2.17584 38.0685L16.1897 45.6584V75.3414L2.17584 67.7515V38.0685ZM18.4024 75.3414V45.6584L32.4163 38.0685V51.9315L22.6619 57.1987C22.3116 57.3999 22.0903 57.7657 22.0903 58.1681V73.3479L18.4024 75.3414ZM24.303 73.988V60.0152L38.3169 67.6052V87.0463L24.303 79.4564V73.988ZM54.5435 79.4564L40.5296 87.0463V67.6052L54.5435 60.0152V73.988V79.4564ZM62.6568 75.3414V45.6584L76.6706 38.0685V67.7515L62.6568 75.3414Z" fill="currentColor"/>
								</svg>
							</figure>

							<!-- Title and desc -->
							<span class="text-white">What's included:</span>
							<p class="fw-semibold heading-color mb-0 mt-2">R-1 to R-11 and S-1 to S-6 pull-tight seals that cannot be reopened without breaking</p>
						</div>
					</div>
				</div>

				<div class="swiper-slide">
					<div class="card bg-dark p-5 mt-lg-4" data-bs-theme="dark">
						<!-- Card header -->
						<div class="card-header bg-transparent d-flex justify-content-between p-0 pb-6">
							<h5 class="me-4 mb-0"><a href="security-seals.php" class="stretched-link">Security Seals</a></h5>
							<!-- Button -->
							<a href="#" class="btn btn-round btn-light border flex-shrink-0"><i class="bi bi-arrow-up-right"></i></a>
						</div>

						<!-- Card body -->
						<div class="card-body p-0">
							<!-- Icon -->
							<figure class="heading-color mb-5">
								<svg width="74" height="90" viewBox="0 0 74 90" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M36.582 90C36.3791 90 36.1898 89.942 36.0297 89.8412L0.501132 68.337C0.190185 68.1489 0 67.8116 0 67.448C0 67.448 0 58.0947 0 58.0855C0.00332564 57.722 0.203487 57.3791 0.516721 57.1961L5.98635 53.8859L0.500925 50.5657C0.190186 50.3776 0 50.0402 0 49.6767C0 49.6767 0 40.3233 0 40.3142C0.00332564 39.9511 0.203695 39.6073 0.516721 39.4248L5.98614 36.1143L0.501132 32.7945C0.190185 32.6062 0 32.2691 0 31.9053C0 31.9053 0 22.552 0 22.5428C0.00332564 22.1703 0.216582 21.828 0.516928 21.6534L36.0439 0.150277C36.3748 -0.0500924 36.7892 -0.0500924 37.1201 0.150277C37.1201 0.150277 72.5965 21.6229 72.6473 21.6534C72.9651 21.8459 73.1609 22.1797 73.164 22.552V31.9053C73.164 32.2691 72.974 32.6062 72.6628 32.7943L67.1778 36.1143C67.1778 36.1143 72.6429 39.4225 72.647 39.425C72.9538 39.6106 73.1606 39.9482 73.1638 40.3235V49.6769C73.1638 50.0404 72.9738 50.3778 72.6626 50.5659L67.1774 53.8859C67.1774 53.8859 72.6441 57.1947 72.6466 57.1961C72.9534 57.3818 73.1606 57.7164 73.1638 58.0949V67.4482C73.1638 67.8118 72.9738 68.1491 72.6626 68.3372L37.1343 89.8412C36.9742 89.942 36.7851 90 36.582 90ZM37.6212 80.1931V87.1169L71.0854 66.8623V59.9385L37.6212 80.1931ZM2.07852 66.8623L35.5427 87.1169V80.1931L2.07852 59.9385V66.8623ZM3.04649 58.0947L36.582 78.3925L70.1177 58.0947L65.1706 55.1006L37.1343 72.07C36.9742 72.1706 36.7851 72.2286 36.582 72.2286C36.3791 72.2286 36.1898 72.1706 36.0297 72.0698L7.99358 55.1006L3.04649 58.0947ZM37.6212 62.4218V69.3455L71.0854 49.0909V42.1672L37.6212 62.4218ZM2.07852 49.0909L35.5427 69.3455V62.4218L2.07852 42.1672V49.0909ZM3.04628 40.3233L36.582 60.6211L70.1177 40.3233L65.1708 37.329L37.1343 54.2985C36.974 54.3991 36.7848 54.4573 36.582 54.4573C36.3791 54.4573 36.1898 54.3993 36.0297 54.2985L7.99296 37.329L3.04628 40.3233ZM37.6212 44.6504V51.5742L71.0854 31.3196V24.3958L37.6212 44.6504ZM2.07852 31.3196L35.5427 51.5742V44.6504L2.07852 24.3958V31.3196ZM3.04628 22.552L36.582 42.8498L70.1177 22.552L36.582 2.25416L3.04628 22.552Z" fill="currentColor"/>
								</svg>
							</figure>
							<!-- Title and desc -->
							<span>What's included:</span>
							<p class="fw-semibold heading-color mb-0 mt-2">Capsule, container and rope wire seals built for rough transport and weather</p>
						</div>
					</div>
				</div>
				
				<div class="swiper-slide">
					<div class="card bg-light border p-5">
						<!-- Card header -->
						<div class="card-header bg-transparent d-flex justify-content-between p-0 pb-6">
							<h5 class="me-4 mb-0"><a href="special-purpose-seals.php" class="stretched-link">Special Purpose Seals</a></h5>
							<!-- Button -->
							<a href="#" class="btn btn-round btn-white border flex-shrink-0"><i class="bi bi-arrow-up-right"></i></a>
						</div>

						<!-- Card body -->
						<div class="card-body p-0">
							<!-- Icon -->
							<figure class="heading-color mb-5">
								<svg width="82" height="91" viewBox="0 0 82 91" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.894531 65.0129C0.894523 65.2227 0.948005 65.4291 1.04993 65.6126C1.15185 65.796 1.29885 65.9505 1.47705 66.0613L40.453 90.313C40.6524 90.4373 41.4679 90.6552 41.8211 90.3106L80.4581 66.0589C80.6352 65.9478 80.7811 65.7935 80.8823 65.6105C80.9835 65.4276 81.0366 65.2219 81.0366 65.0129C81.0366 65.0129 81.0334 25.8976 81.0331 25.8856C81.0413 25.6708 80.9918 25.4577 80.8899 25.2684C80.7879 25.0791 80.6372 24.9205 80.4533 24.8091L41.6173 0.682433C41.4217 0.560647 41.196 0.496094 40.9656 0.496094C40.7352 0.496094 40.5095 0.560647 40.3139 0.682433L1.47787 24.8092C1.29278 24.9193 1.14107 25.0776 1.03895 25.2672C0.936835 25.4568 0.88814 25.6705 0.898072 25.8857C0.897742 25.8976 0.894531 65.0129 0.894531 65.0129ZM59.1999 58.2046L41.0757 69.4641L22.9514 58.2046L41.0757 46.9451L59.1999 58.2046ZM39.9145 44.7586L21.8461 55.9836V38.1889L39.9145 26.8151V44.7586ZM60.3054 38.1922V55.9836L42.4156 44.8697V27.0275L60.3054 38.1922ZM3.36457 28.0789L19.2641 37.9566V58.0645C19.2588 58.3076 19.321 58.5473 19.4438 58.7572C19.5665 58.967 19.745 59.1387 19.9594 59.2533L39.8705 71.6231V87.0413L3.36457 64.3268V28.0789ZM42.3995 87.0313V71.5791L62.1919 59.2536C62.402 59.1535 62.573 58.9868 62.6785 58.7794C62.784 58.5721 62.818 58.3357 62.7753 58.107V37.8891L78.5664 28.0789V64.3297L42.3995 87.0313ZM77.4612 25.858L61.303 35.8962L42.2878 24.0194C41.964 23.8172 41.5903 23.709 41.2085 23.7069C40.8267 23.7048 40.4518 23.809 40.1258 24.0078L20.6277 35.8961L4.46955 25.8579L40.9656 3.18545L77.4612 25.858Z" fill="currentColor"/>
								</svg>
							</figure>
							<!-- Title and desc -->
							<span>What's included:</span>
							<p class="fw-semibold heading-color mb-0 mt-2">Drum, courier bag, airline baggage, milk can, meter and tanker valve seals</p>
						</div>
					</div>
				</div>
			
			</div>

			<!-- Slider Pagination -->
			<div class="swiper-pagination swiper-pagination-primary position-relative mt-4"></div>
		</div>
		<!-- Service box END -->
	</div>
</Section>
<!-- =======================
Service END -->

<!-- =======================
About START -->
<Section class="pb-0">
	<div class="container">
		<div class="row align-items-center">
			<!-- Image and decoration -->
			<div class="col-lg-6 col-xl-5">
				<div class="position-relative mb-5 mb-lg-0">
					<!-- Image -->
					<img src="assets/images/products/home-about.jpg" class="rounded" alt="">

					<!-- Decoration -->
					<div class="bg-body rounded-pill d-flex align-items-center gap-3 position-absolute top-0 start-0 p-2 m-4">
						<!-- Avatar -->
						<div class="avatar flex-shrink-0">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/08.html" alt="">
						</div>
						<!-- Text -->
						<div class="me-3">
							<h6 class="mb-0">Our Legacy</h6>
							<p class="mb-0 small">Since 1984</p>
						</div>
					</div>
				</div>
			</div>

			<!-- Content -->
			<div class="col-lg-6 ms-auto">
				<h2 class="mb-4">Plastic Seals Manufacturer Since 1984</h2>
				<p class="mb-4">Sunbird was started to stop pilferage and adulteration with tamper proof seals that cannot be reopened without leaving proof.</p>
				<a href="company.php" class="btn btn-dark mb-0">Read Our Story</a>
				<!-- Divider -->
				<hr class="my-5 my-xl-7">

				<!-- Counter -->
				<div class="d-flex flex-wrap gap-4 gap-xl-7">
					<div>
						<h3 class="mb-0">42<span class="text-primary">+</span></h3>
						<p>Years experience</p>
					</div>

					<div>
						<h3 class="mb-0">17</h3>
						<p>Seal models</p>
					</div>

					<div>
						<h3 class="mb-0">6<span class="text-primary">-Digit</span></h3>
						<p>Serial numbering</p>
					</div>
				</div>
			</div>
		</div>
	</div>	
</Section>
<!-- =======================
About END -->

<!-- =======================
Testimonial and counter START -->
<section class="bg-dark" data-bs-theme="dark">
	<div class="container">
		<div class="row align-items-center">
			<!-- Testimonials -->
			<div class="col-md-5 mb-5 mb-md-0">
				<div class="swiper mt-2 mt-md-4" data-swiper-options='{
					"spaceBetween": 30,
					"autoplay":{
						"delay": 2000, 
						"disableOnInteraction": false,
						"pauseOnMouseEnter": true
					},
					"pagination":{
						"el":".swiper-pagination",
						"clickable":"true"
					}}'>
					
					<div class="swiper-wrapper pb-5">
						<!-- Item 1 -->
						<div class="swiper-slide">
							<div class="text-primary mb-4"><i class="bi bi-quote display-4"></i></div>
							<p class="heading-color lead mb-4">Every Sunbird seal is designed so that any attempt to open it leaves clear, visible proof.</p>
							<h6 class="mb-1">Tamper Proof Design</h6>
							<p class="mb-0 small">Visible evidence</p>
						</div>

						<!-- Item 2 -->
						<div class="swiper-slide">
							<div class="text-primary mb-4"><i class="bi bi-quote display-4"></i></div>
							<p class="heading-color lead mb-4">Our seals can carry your logo and a non-repeat serial number for easy tracking.</p>
							<h6 class="mb-1">Custom Branding</h6>
							<p class="mb-0 small">Logo and numbering</p>
						</div>

						<!-- Item 3 -->
						<div class="swiper-slide">
							<div class="text-primary mb-4"><i class="bi bi-quote display-4"></i></div>
							<p class="heading-color lead mb-4">Made at our ISO 9001 certified plant at GIDC, Killa Pardi, Valsad.</p>
							<h6 class="mb-1">Certified Quality</h6>
							<p class="mb-0 small">ISO 9001</p>
						</div>
					</div>

					<!-- Pagination -->
					<div class="swiper-pagination swiper-pagination-primary position-relative text-start"></div>
				</div>			
			</div>

			<!-- Counter content -->
			<div class="col-md-6 ms-auto">
				<!-- Counter -->
				<div class="row g-4 mb-4 mb-md-7">
					<div class="col-md-6">
						<h3 class="border-start border-primary border-2 ps-4 mb-3">1984</h3>
						<p class="mb-0">Making tamper proof seals since this year</p>
					</div>

					<div class="col-md-6">
						<h3 class="border-start border-primary border-2 ps-4 mb-3">3</h3>
						<p class="mb-0">Export regions: Gulf, Middle East and Africa</p>
					</div>
				</div>

				<!-- Award content -->
				<div class="bg-light rounded d-flex p-4">
					<div class="text-white"><i class="bi bi-award fs-1"></i></div>
					<p class="mb-0 ms-3 heading-color">Members of AIPMA, with NSIC and CRISIL SME credentials.</p>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- =======================
Testimonial and counter END -->

<!-- =======================
Case studies START -->
<section class="bg-light pb-0">
	<div class="container">
		<!-- Title -->
		<div class="inner-container-small mx-auto">
			<div class="text-center mb-6">
				<h2 class="mb-">Sealing Solutions for Every Industry</h2>
				<p class="mb-0">From tankers and drums to meters and baggage, Sunbird seals protect goods in storage and in transit.</p>
			</div>
		</div>
		
		<!-- Projects -->
		<div class="row g-4 g-lg-5 justify-content-center">
			<!-- Card item -->
			<div class="col-md-6 col-lg-4">
				<div class="card card-img-scale card-element-hover overflow-hidden">
					<div class="card-img-scale-wrapper">
						<img src="assets/images/portfolio/list/02.html" class="img-scale card-img-top" alt="Plastic seal for transport and tankers">
					</div>
					<div class="card-body">
						<h6 class="card-title mb-2">Transport &amp; Tankers</h6>
						<p class="card-text mb-3">Secure loads on the road and prevent theft from oil, chemical and milk tankers.</p>
						<div class="hstack flex-wrap gap-2 mb-4">
							<div class="badge border heading-color bg-light">Truck &amp; Lorry</div>
							<div class="badge border heading-color bg-light">Tanker Valve</div>
							<div class="badge border heading-color bg-light">Valve &amp; Manhole</div>
						</div>
						<a href="industries.php" class="text-primary-hover stretched-link heading-color mb-0">View seals<i class="fa-solid fa-arrow-right-long fa-fw ms-2"></i></a>
					</div>
				</div>
			</div>

			<!-- Card item -->
			<div class="col-md-6 col-lg-4">
				<div class="card card-img-scale card-element-hover overflow-hidden">
					<div class="card-img-scale-wrapper">
						<img src="assets/images/portfolio/list/01.jpg" class="img-scale card-img-top" alt="Plastic seal for drums and containers">
					</div>
					<div class="card-body">
						<h6 class="card-title mb-2">Drums &amp; Containers</h6>
						<p class="card-text mb-3">Keep liquids safe and stop adulteration in dairy supply.</p>
						<div class="hstack flex-wrap gap-2 mb-4">
							<div class="badge border heading-color bg-light">Drum</div>
							<div class="badge border heading-color bg-light">Carboy &amp; Jerrican</div>
							<div class="badge border heading-color bg-light">Milk Can</div>
							<div class="badge border heading-color bg-light">Sampling</div>
						</div>
						<a href="industries.php" class="text-primary-hover stretched-link heading-color mb-0">View seals<i class="fa-solid fa-arrow-right-long fa-fw ms-2"></i></a>
					</div>
				</div>
			</div>

			<!-- Card item -->
			<div class="col-md-6 col-lg-4">
				<div class="card card-img-scale card-element-hover overflow-hidden">
					<div class="card-img-scale-wrapper">
						<img src="assets/images/portfolio/list/03.jpg" class="img-scale card-img-top" alt="Plastic seal for courier, airline and meters">
					</div>
					<div class="card-body">
						<h6 class="card-title mb-2">Courier, Airline &amp; Utility</h6>
						<p class="card-text mb-3">Tamper evidence for parcels and baggage, and protection against meter theft.</p>
						<div class="hstack flex-wrap gap-2 mb-4">
							<div class="badge border heading-color bg-light">Courier Bag</div>
							<div class="badge border heading-color bg-light">Airline Baggage</div>
							<div class="badge border heading-color bg-light">Electric &amp; Water Meter</div>
						</div>
						<a href="industries.php" class="text-primary-hover stretched-link heading-color mb-0">View seals<i class="fa-solid fa-arrow-right-long fa-fw ms-2"></i></a>
					</div>
				</div>
			</div>
		</div>
		<!-- Button -->
		<div class="text-center pt-6">
			<a href="industries.php" class="btn btn-lg btn-dark mb-0">Explore all industries</a>
		</div>
	</div>

	<!-- CTA -->
	<div class="bg-primary d-sm-flex align-items-center justify-content-center gap-2 mt-6 mt-sm-8 p-4">
		<p class="fw-normal text-white mb-0">Need a seal for your industry? <a href="contact.php" class="text-decoration-underline text-white fw-semibold">Talk to our team</a></p>
	</div>
</section>
<!-- =======================
Case studies END -->



<!-- =======================
Growth & client START -->
<Section>
	<div class="inner-container mx-auto text-center">
		<span class="fs-1 fw-semibold text-primary">Since 1984</span>
		<h4 class="my-4 fw-semibold">Trusted by Manufacturers in India and Overseas</h4>
		<p class="w-75 mx-auto mb-4">Our seals protect consignments of edible oil, petrol, diesel, chemicals and more, from India to the Gulf, Middle East and Africa.</p>
		<a class="btn btn-lg btn-dark icon-link icon-link-hover" href="contact.php">Get a Quote<i class="bi bi-arrow-right"></i> </a>

		<!-- Credentials -->
		<div class="position-relative my-6 w-75 mx-auto">
			<hr>
			<p class="position-absolute heading-color fw-semibold top-50 start-50 translate-middle bg-body px-4">Our Credentials</p>
		</div>

		<!-- Slider START -->
		<div class="swiper" data-swiper-options='{
			"loop": true,
			"slidesPerView": 2,
			"spaceBetween": 30,
			"autoplay": {"delay": 1500, "disableOnInteraction": false},
			"breakpoints": {"768": {"slidesPerView": 3}}
		}'>
			<div class="swiper-wrapper align-items-center">
				<div class="swiper-slide"><h5 class="mb-0">ISO 9001</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">AIPMA</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">NSIC</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">CRISIL SME</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">ISO 9001</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">AIPMA</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">NSIC</h5></div>
				<div class="swiper-slide"><h5 class="mb-0">CRISIL SME</h5></div>
			</div>
		</div>
		<!-- Slider END -->
	</div>
</Section>
<!-- =======================
Growth & client END -->








</main>

<?php include 'include/footer.php'; ?>