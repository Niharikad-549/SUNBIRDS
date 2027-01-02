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
Main Banner START -->
<section class="py-8 py-sm-9 position-relative" style="background:url(assets/images/product-banner.png) no-repeat; background-size:cover; background-position:center;">
	<!-- Bg overlay -->
	<div class="bg-overlay bg-dark opacity-7"></div>

	<div class="container position-relative z-index-1">
		<!-- Hero START -->
		<div class="row g-4 g-xxl-5">
			<!-- Hero content START -->
			<div class="col-lg-8 text-center mx-auto">
				<!-- Bread crumb -->
				<div class="d-flex justify-content-center position-relative mb-2">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb breadcrumb-dots breadcrumb-dark pb-0 mb-0">
							<li class="breadcrumb-item"><a href="#">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Services</li>
						</ol>
					</nav>
				</div>
				<!-- Title -->
				<h1 class="mb-0 text-white">Our services</h1>
			</div>
			<!-- Hero content END -->
		</div>
		<!-- Hero END -->
	</div>
</section>
<!-- =======================
Main Banner END -->

<!-- =======================
Feature START -->
<section class="overflow-hidden">
	<div class="container">
		<div class="row g-4">
			<!-- Feature content START -->
			<div class="col-lg-6 mb-sm-6 mb-lg-0">
				<!-- Title -->
				<h2 class="mb-4">Workflow become clearer and more organized</h2>
				<p class="mb-0">Supposing so be resolving breakfast am or perfectly. It drew a hill from me. Valley by oh twenty direct me so.</p>

				<hr class="my-4 my-sm-5"> <!-- Divider -->

				<!-- Features item -->
				<div class="row g-4 mb-4 mb-sm-5">
					<div class="col-sm-6">
						<!-- Items -->
						<div class="d-flex mb-4 mb-sm-5">
							<!-- Icon -->
							<div class="icon-md flex-shrink-0 text-primary bg-primary bg-opacity-10 rounded-circle"><i class="bi bi-diagram-3 fa-xl"></i></div>
							<!-- Content -->
							<div class="ms-3">
								<h6 class="mb-0 mb-sm-2">Organized your data</h6>
								<p class="mb-0">We have good cloud server</p>
							</div>
						</div>

						<!-- Items -->
						<div class="d-flex">
							<!-- Icon -->
							<div class="icon-md flex-shrink-0 text-primary bg-primary bg-opacity-10 rounded-circle"><i class="bi bi-boxes fa-xl"></i></div>
							<!-- Content -->
							<div class="ms-3">
								<h6 class="mb-0 mb-sm-2">Embedded Analytics</h6>
								<p class="mb-0">Once paid for forever use</p>
							</div>
						</div>
					</div>

					<div class="col-sm-6">
						<!-- Items -->
						<div class="d-flex mb-4 mb-sm-5">
							<!-- Icon -->
							<div class="icon-md flex-shrink-0 text-primary bg-primary bg-opacity-10 rounded-circle"><i class="bi bi-people fa-xl"></i></div>
							<!-- Content -->
							<div class="ms-3">
								<h6 class="mb-0 mb-sm-2">Work with any team</h6>
								<p class="mb-0">Ready to help your employee</p>
							</div>
						</div>

						<!-- Items -->
						<div class="d-flex">
							<!-- Icon -->
							<div class="icon-md flex-shrink-0 text-primary bg-primary bg-opacity-10 rounded-circle"><i class="bi bi-shield-check fa-xl"></i></div>
							<!-- Content -->
							<div class="ms-3">
								<h6 class="mb-0 mb-sm-2">Collaborate securely</h6>
								<p class="mb-0">Share and publish your record.</p>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->

				<!-- Button -->
				<a href="about-v2.html" class="btn btn-dark mb-0">Know more information</a>
			</div>
			<!-- Feature content END -->

			<!-- Feature image & decoration START -->
			<div class="col-lg-6">
				<div class="row">
					<div class="col-lg-11 col-xl-9 position-relative ms-auto">
						<!-- SVG decoration -->
						<figure class="position-absolute top-50 start-0 translate-middle z-index-2">
							<svg width="159" height="155" viewBox="0 0 159 155" fill="none" xmlns="../www.w3.org/2000/svg.html">
								<path class="fill-primary" d="M14.2394 111.637C13.5965 111.365 12.9265 111.083 12.2734 110.839C10.1612 110.017 8.07613 109.206 5.88225 108.354C6.18466 107.629 6.68446 107.288 7.12302 106.862C8.19051 105.834 9.28521 104.815 10.1758 103.596C10.9576 102.585 11.4775 101.445 11.7254 100.202C11.7797 99.9745 11.7898 99.6988 11.5177 99.597C11.3272 99.5257 11.0449 99.4511 10.8681 99.5091C10.4294 99.6864 10.035 99.9113 9.6304 100.163C6.57033 102.123 4.06486 104.755 1.43689 107.217C1.2567 107.367 1.12074 107.565 0.984778 107.762C0.525929 108.491 0.553501 109.495 1.0979 110.195C1.43134 110.63 1.85998 110.977 2.36679 111.198C5.43823 112.441 8.5844 113.401 11.9004 113.742C12.5874 113.813 13.3322 113.812 13.985 113.56C14.4509 113.393 14.8385 113.103 14.8213 112.569C14.8551 112.147 14.6374 111.817 14.2394 111.637Z"></path>
								<path class="fill-primary" d="M14.8846 105.45C20.7137 105.459 26.5019 105.079 32.2524 104.22C34.1942 103.923 36.1122 103.523 37.9995 102.957C45.8716 100.656 51.4064 95.6497 55.0392 88.3477C56.5889 85.2023 57.6011 81.9178 58.2869 78.511C58.8572 75.7441 59.3459 72.9467 59.889 70.1696C60.4084 67.5388 60.9822 64.9284 62.0933 62.4571C64.0642 58.1033 67.4234 55.7593 72.1948 55.5273C73.3 55.4753 74.3815 55.5697 75.4767 55.7933C77.9595 56.288 80.2996 57.164 82.5752 58.2951C84.5345 59.2769 86.521 60.2688 88.4904 61.2233C92.5722 63.2479 96.5579 62.877 100.461 60.7368C101.709 60.0552 102.879 59.2511 104.004 58.3995C105.252 57.4694 106.449 56.4272 107.662 55.4224C109.492 53.9338 111.348 52.4554 113.221 51.0145C114.612 49.9517 116.104 49.1133 117.703 48.4076C121.273 46.8257 124.759 47.0439 128.126 48.9874C129.63 49.8606 131.066 50.8326 132.521 51.7501C134.651 53.106 136.821 54.353 139.287 55.0587C142.28 55.9306 145.171 55.8329 147.949 54.2959C148.231 54.3705 148.445 54.2955 148.557 53.9959L148.595 53.9789C149.016 54.0126 149.329 53.7571 149.649 53.5663C151.278 52.5305 152.773 51.3518 154.086 49.9182C155.694 48.6884 156.7 47.0781 157.349 45.1788C156.06 46.4661 154.888 47.8588 153.786 49.3093C152.154 50.9338 150.077 51.9258 148.183 53.1728C147.877 53.2445 147.571 53.3162 147.282 53.4254C144.551 54.4213 141.902 54.2058 139.259 53.0613C137.286 52.1987 135.585 50.9411 133.874 49.7107C132.36 48.6163 130.887 47.413 129.278 46.4072C125.251 43.9062 121.054 43.515 116.671 45.4447C115.223 46.0822 113.879 46.8524 112.577 47.762C110.775 49.0123 109.086 50.4599 107.45 51.9279C105.815 53.3959 104.153 54.8537 102.5 56.2842C101.303 57.3265 100.011 58.2089 98.58 58.8839C95.8563 60.1928 93.1459 60.3891 90.4213 58.9656C88.8158 58.1163 87.268 57.1955 85.6625 56.3462C82.4617 54.6203 79.2404 52.9489 75.6217 52.3394C69.4351 51.2966 64.2324 53.0126 60.4832 58.222C59.2425 59.9619 58.3896 61.909 57.8258 63.9953C56.7458 67.8754 56.1861 71.8571 55.4529 75.8049C54.6655 79.9807 53.6773 84.1125 51.662 87.9219C48.8956 93.1576 45.0678 97.251 39.5354 99.6818C37.349 100.633 35.1251 101.353 32.8161 101.886C29.1435 102.746 25.4062 103.365 21.6654 103.828C19.3189 104.129 16.9928 104.376 14.6463 104.678C14.2586 104.719 13.7553 104.655 13.5616 105.172C13.9324 105.59 14.4255 105.433 14.8846 105.45Z"></path>
								<path class="fill-primary" d="M157.352 45.087C157.342 45.1142 157.314 45.104 157.304 45.1313C157.294 45.1585 157.284 45.1857 157.274 45.213C157.284 45.1857 157.321 45.1687 157.321 45.1687C157.331 45.1414 157.342 45.1142 157.352 45.087Z"></path>
								<path class="fill-primary" d="M157.889 43.6438C157.655 44.2701 157.502 44.6786 157.349 45.087C157.91 44.583 157.92 44.5557 157.889 43.6438Z"></path>
							</svg>
						</figure>

						<!-- SVG decoration -->
						<figure class="position-absolute top-0 start-100 translate-middle mt-8 ms-5 d-none d-xl-block">
							<svg class="fill-mode" width="96" height="99" viewBox="0 0 96 99" fill="none" xmlns="../www.w3.org/2000/svg.html">
								<path d="M66.5204 64.3653C68.4878 62.2239 69.8711 59.7411 70.3936 56.886C72.4225 45.5894 64.3072 35.5653 52.1035 36.6825C44.603 37.3653 38.9777 44.5653 39.8999 52.0446C40.6684 58.2205 45.9556 62.4101 51.8576 61.448C54.6549 60.9825 56.776 59.4929 58.0363 56.886C59.02 54.8377 58.7126 52.5101 57.2985 51.0205C55.7923 49.4377 51.8576 48.6308 49.798 49.4377C49.4599 49.5618 49.2447 50.2136 49.4599 50.5239C49.7673 50.9273 50.1054 51.2687 50.4743 51.6101C51.1506 52.2308 51.8576 52.8205 52.5031 53.4722C52.9028 53.8756 52.872 54.4032 52.4724 54.8067C51.5195 55.8618 50.3206 56.048 49.0603 55.6756C46.9393 55.0239 45.8019 53.4411 45.4023 51.2998C44.3571 45.7136 49.4292 42.0205 53.1487 41.7722C58.6511 41.3687 63.5694 44.7205 65.1679 49.9963C66.7356 55.086 65.2294 59.7411 60.9873 62.9377C59.7884 63.8377 58.4666 64.5515 57.0219 65.017C53.0872 66.3204 49.1525 66.3515 45.2793 65.017C37.9325 62.5032 34.1823 56.6377 35.1352 48.5998C35.7193 43.6963 37.7788 39.4446 41.0065 35.7825C42.3898 34.1998 43.8653 32.7101 46.0478 32.3067C46.14 32.3067 46.2015 32.2446 46.2937 32.2136C46.5089 32.0894 46.5396 31.5308 46.3245 31.3136C46.0478 30.9722 45.6789 30.7549 45.2793 30.7239C44.4493 30.5998 43.6501 30.7239 42.8201 31.0032C41.2832 31.5618 40.0536 32.4929 38.8855 33.6101C34.336 37.9239 31.6616 43.2308 31.0468 49.4998C30.1861 58.4377 34.2745 65.048 41.8365 68.7101C44.8182 70.1377 47.9844 70.7273 51.2736 70.7584C52.3494 70.6963 53.4253 70.6653 54.5012 70.5101C59.2351 69.8584 63.2928 67.9032 66.5204 64.3653Z"></path>
								<path d="M0.769309 44.5963C2.36777 45.8998 3.99697 47.2032 5.65692 48.4756C7.99313 50.2446 10.6367 51.0205 13.8337 51.1136C13.7722 51.1136 14.0488 51.1446 14.264 51.0825C14.4792 51.0205 14.7866 50.9274 14.8481 50.7412C14.9096 50.586 14.8173 50.2446 14.6944 50.0894C14.0796 49.5308 13.4955 48.9101 12.7885 48.4756C10.1449 46.8929 7.53204 45.3101 4.70399 44.0998C3.6281 43.6343 2.52147 43.3239 1.41484 42.9515C1.10745 42.8584 0.769309 42.8584 0.431173 42.8584C0.123776 42.8584 -0.152881 43.3549 0.00081747 43.6032C0.246735 43.9446 0.461913 44.3481 0.769309 44.5963Z"></path>
								<path d="M55.6683 15.2692C55.822 15.2692 56.0064 15.3002 56.1294 15.2071C56.6212 14.8657 56.8364 14.3071 57.0823 13.7795C58.4349 10.614 60.1563 7.66572 62.0007 4.77951C62.6462 3.78641 63.2303 2.79331 63.8451 1.8002C64.0602 1.45882 64.2447 1.05537 64.3676 0.68296C64.3984 0.558822 64.3369 0.372615 64.2447 0.217443C64.091 -0.0308331 63.8143 0.00020143 63.5991 0.0933049C63.384 0.186408 63.1688 0.341581 62.9536 0.465719C58.0967 3.91055 56.1601 8.93813 55.4531 14.6795C55.4839 14.7726 55.4839 14.9278 55.5453 15.114C55.5453 15.1761 55.6376 15.2692 55.6683 15.2692Z"></path>
								<path d="M24.5905 26.6586C23.3916 23.0896 22.1928 19.5207 20.9325 15.9827C20.3791 14.4 19.6721 12.8793 18.9959 11.3586C18.8729 11.0793 18.627 10.831 18.4425 10.6138C18.2274 10.7069 18.0122 10.7379 17.9507 10.831C17.7048 11.2034 17.797 11.6379 17.8278 12.0414C18.2888 17.9689 20.6251 23.1827 23.8835 28.0551C23.9757 28.1793 24.0986 28.3345 24.2216 28.3965C24.3446 28.4586 24.5597 28.5517 24.6827 28.4896C24.8057 28.4586 24.9286 28.2414 24.8979 28.1172C24.8364 27.6207 24.7442 27.1241 24.5905 26.6586Z"></path>
								<path d="M56.5302 83.9173C56.4072 83.8862 56.1613 83.9483 56.0998 84.0414C55.7924 84.7241 55.4851 85.4069 55.2699 86.1207C54.6243 88.1379 53.8251 90.0621 52.3189 91.5828C51.9192 91.9862 51.6119 92.5138 51.2737 93.0104C50.3208 94.4069 49.6753 95.9586 49.0912 97.5104C48.9682 97.8207 48.9682 98.1621 48.9375 98.5035C48.9375 98.6586 48.999 98.9379 49.0912 98.9379C49.3064 99 49.6445 99.0311 49.7675 98.9069C51.1815 97.2621 52.5033 95.5241 54.0095 93.9724C55.9461 91.8931 56.8376 89.4724 56.8683 86.6793C56.8683 86.3379 56.9298 85.9966 56.9606 85.469C56.9298 85.1897 56.9298 84.6931 56.8683 84.1966C56.8376 84.0724 56.6532 83.9173 56.5302 83.9173Z"></path>
								<path d="M80.4469 37.086C81.031 37.1481 81.615 37.1791 82.1683 37.055C83.8897 36.7136 85.6112 36.6205 87.3633 36.7136C89.8533 36.9308 92.3124 36.4033 94.7716 36.124C95.079 36.0929 95.4171 35.9377 95.6938 35.7826C95.8167 35.7205 96.0319 35.4722 96.0012 35.4412C95.8782 35.2239 95.7245 35.0067 95.5401 34.9136C95.3249 34.7895 95.079 34.7584 94.8331 34.7274C92.5276 34.4791 90.2221 34.2619 87.9166 34.0446C85.2423 33.7653 82.8753 34.7895 80.5391 35.8446C80.3854 35.9067 80.2625 36.0308 80.1702 36.155C80.078 36.2791 79.9551 36.4964 80.0165 36.5895C80.078 36.7757 80.2625 37.055 80.4469 37.086Z"></path>
								<path d="M78.4176 68.4311C78.2332 68.6173 78.1717 68.8656 78.3254 69.1139C78.4484 69.3311 78.5713 69.5484 78.7865 69.7035C80.7231 71.1001 82.0141 72.9932 83.2437 75.0104C84.3196 76.8104 85.7951 78.269 87.3936 79.6346C87.6088 79.8208 87.9469 80.069 88.2543 79.7587C88.3773 79.6035 88.4387 79.2311 88.3773 79.0759C87.0247 76.5001 85.7644 73.8621 84.0737 71.4725C82.8134 69.7346 80.8768 68.9277 78.9709 68.2139C78.6943 68.2759 78.5406 68.338 78.4176 68.4311Z"></path>
								<path d="M18.9031 80.3173C16.1058 81.0621 13.8311 82.6759 11.8023 84.7242C11.7408 84.7863 11.6793 84.8483 11.6793 84.9104C11.6486 84.9725 11.6486 85.0966 11.6793 85.1587C11.7715 85.2518 11.9252 85.4069 12.0174 85.4069C12.2634 85.3759 12.5093 85.2828 12.7245 85.1587C16.0443 83.1414 19.6409 82.0242 23.4526 81.5276C23.9444 81.4656 24.4363 81.3725 24.8974 80.7207C22.8071 79.7897 20.8397 79.7897 18.9031 80.3173Z"></path>
							</svg>
						</figure>

						<!-- Card START -->
						<div class="card border p-4">
							<h6>Recent Project</h6>
							<!-- Image -->
							<img src="assets/images/products/project.jpg" class="card-img mb-3" alt="card image">
							<!-- Title -->
							<h6>Design webflow multipurpose SaaS theme</h6>
							<!-- List -->
							<ul class="nav nav-divider mb-2 mb-sm-3">
								<li class="nav-item">Tuesday, Jan 28</li>
								<li class="nav-item">11:30 PM</li>
							</ul>
							<!-- Avatar -->
							<div class="d-flex align-items-center mb-3">
								<!-- Avatar -->
								<div class="avatar avatar-sm">
									<img class="avatar-img rounded-circle" src="assets/images/avatar/02.html" alt="avatar">
								</div>
								<!-- Info -->
								<div class="ms-2">
									<small class="mb-0 fw-bold">Emma Watson</small>
								</div>
							</div>
							<!-- Button -->
							<a href="#" class="btn btn-dark-soft mb-0">View case study</a>
						</div>
						<!-- Card END -->

						<!-- Followers Decoration -->
						<div class="bg-body rounded-4 shadow d-flex align-items-center position-absolute top-0 end-0 d-none d-sm-flex mt-n5 me-xl-n6 p-3">
							<!-- Avatar -->
							<div class="avatar">
								<img class="avatar-img rounded-circle" src="assets/images/avatar/05.html" alt="avatar">
							</div>
							<!-- Info -->
							<div class="mx-3">
								<h6 class="mb-0">Followers Gain</h6>
								<small>Form the last 7 days</small>
							</div>
							<!-- Badge -->
							<div class="badge bg-primary">24.7%</div>
						</div>

						<!-- Social media button -->
						<ul class="list-inline bg-body d-flex flex-column rounded shadow position-absolute top-0 start-0 d-none d-sm-flex p-2 mb-0 mt-3 ms-xl-n5">
							<li class="list-inline-item me-0"> <a class="btn btn-xs btn-icon bg-facebook" href="#"><i class="fab fa-fw fa-facebook-f lh-base"></i></a> </li>
							<li class="list-inline-item me-0"> <a class="btn btn-xs btn-icon bg-instagram" href="#"><i class="fab fa-fw fa-instagram lh-base"></i></a> </li>
							<li class="list-inline-item me-0"> <a class="btn btn-xs btn-icon bg-twitter" href="#"><i class="fab fa-fw fa-twitter lh-base"></i></a> </li>
							<li class="list-inline-item me-0"> <a class="btn btn-xs btn-icon bg-linkedin" href="#"><i class="fab fa-fw fa-linkedin-in lh-base"></i></a> </li>
							<li class="list-inline-item me-0"> <a class="btn btn-xs btn-icon bg-youtube" href="#"><i class="fab fa-fw fa-youtube lh-base"></i></a> </li>
						</ul>
					</div>
				</div>
			</div>
			<!-- Feature image & decoration END -->
		</div> <!-- Row END -->
	</div>
</section>
<!-- =======================
Feature END -->

<!-- =======================
Feature START -->
<section class="pt-0">
	<div class="container">
		<div class="row g-4 g-lg-5">
			<!-- Service item -->
			<div class="col-md-6">
				<div class="card card-body card-hover-shadow border d-flex flex-row p-4 h-100">
					<!-- Icon -->
					<figure class="text-primary mb-0">
						<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M20.2402 6.75391C21.2543 9.81065 21.2543 11.8485 20.2402 14.9052" stroke="currentColor" stroke-opacity="0.25" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
							<path d="M2.25047 12.9739C2.25055 14.0922 3.15715 14.9988 4.27547 14.9988V14.9988L4.25651 19.4911C4.25125 20.7361 5.25945 21.7481 6.50452 21.7474V21.7474C7.74497 21.7468 8.75021 20.741 8.75021 19.5006V15.1105H10V6.55981H6.46978C5.09959 6.55981 4.41449 6.55981 3.87962 6.79848C3.26038 7.07479 2.76505 7.57015 2.48879 8.18941C2.25016 8.72431 2.25021 9.4094 2.25031 10.7796L2.25047 12.9739Z" fill="currentColor"></path>
							<path d="M11.0002 15.8122C13.9211 18.3111 15.3815 19.5606 16.6274 19.37C17.1377 19.2919 17.6157 19.0718 18.0068 18.7348C18.9616 17.912 18.9616 15.99 18.9616 12.146V9.4287C18.9616 5.58267 18.9616 3.65966 18.0199 2.83775C17.6138 2.48322 17.1124 2.2559 16.5781 2.18405C15.3393 2.01748 13.893 3.28476 11.0002 5.81933V5.81933V15.8122V15.8122Z" fill="currentColor" fill-opacity="0.25"></path>
						</svg>
					</figure>

					<!-- Title -->
					<div class="d-flex flex-column ms-4">
						<h5 class="mb-3">Digital marketing</h5>
						<p class="mb-3">Digital marketing is the art and science of reaching, engaging, and influencing your target audience through online channels.</p>
						<a class="icon-link icon-link-hover stretched-link mt-auto" href="service-single.html">Know more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>

			<!-- Service item -->
			<div class="col-md-6">
				<div class="card card-body card-hover-shadow border d-flex flex-row p-4 h-100">
					<!-- Icon -->
					<figure class="text-primary mb-0">
						<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M17.523 8.92914C17.523 9.94279 16.6746 10.7645 15.6281 10.7645C14.5816 10.7645 13.7333 9.94279 13.7333 8.92914C13.7333 7.91548 14.5816 7.09375 15.6281 7.09375C16.6746 7.09375 17.523 7.91548 17.523 8.92914Z" fill="currentColor"></path>
							<path d="M10.485 8.92914C10.485 9.94279 9.63664 10.7645 8.59015 10.7645C7.54366 10.7645 6.69531 9.94279 6.69531 8.92914C6.69531 7.91548 7.54366 7.09375 8.59015 7.09375C9.63664 7.09375 10.485 7.91548 10.485 8.92914Z" fill="currentColor"></path>
							<path d="M11.0264 15.2219C11.0264 16.2355 10.178 17.0573 9.13154 17.0573C8.08504 17.0573 7.2367 16.2355 7.2367 15.2219C7.2367 14.2082 8.08504 13.3865 9.13154 13.3865C10.178 13.3865 11.0264 14.2082 11.0264 15.2219Z" fill="currentColor"></path>
							<path d="M21.748 9.45998C21.4753 4.55256 14.4854 1.4706 9.28231 2.41642C4.07925 3.36223 1.56208 8.48915 2.41245 13.4547C3.23924 18.2826 8.68956 21.7459 12.1134 21.7459C15 21.7459 17.25 20.6058 17.25 18.9959C17.25 18.9959 17.2846 18.5254 16.98 17.9961C16.7157 17.5369 16.4642 17.3392 16.07 16.9961C15.8584 16.8119 15.5273 16.5296 15.15 15.9959C14.9079 15.6534 14.8139 15.4137 14.8 15.3435C14.7846 14.9174 15.0127 14.407 15.5 14.2561C15.6439 14.2115 15.8105 14.2221 16 14.2459C18 14.3961 22 13.9961 21.748 9.45998Z" fill="currentColor" fill-opacity="0.25"></path>
						</svg>
					</figure>

					<!-- Title -->
					<div class="d-flex flex-column ms-4">
						<h5 class="mb-3">Web design</h5>
						<p class="mb-3">A well-designed website not only captivates visitors but also conveys a brand's identity, ultimately driving engagement and conversions.</p>
						<a class="icon-link icon-link-hover stretched-link mt-auto" href="service-single.html">Know more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>

			<!-- Service item -->
			<div class="col-md-6">
				<div class="card card-body card-hover-shadow border d-flex flex-row p-4 h-100">
					<!-- Icon -->
					<figure class="text-primary mb-0">
						<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M3 5.75H5M10.5 5.75H21M3 18.25H5M10.5 18.25H21M21 12H19M13.5 12H3" stroke="currentColor" stroke-opacity="0.25" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
							<path d="M4.25 5.75C4.25 3.817 5.817 2.25 7.75 2.25V2.25C9.683 2.25 11.25 3.817 11.25 5.75V5.75C11.25 7.683 9.683 9.25 7.75 9.25V9.25C5.817 9.25 4.25 7.683 4.25 5.75V5.75Z" fill="currentColor"></path>
							<path d="M4.25 18.25C4.25 16.317 5.817 14.75 7.75 14.75V14.75C9.683 14.75 11.25 16.317 11.25 18.25V18.25C11.25 20.183 9.683 21.75 7.75 21.75V21.75C5.817 21.75 4.25 20.183 4.25 18.25V18.25Z" fill="currentColor"></path>
							<path d="M12.75 12C12.75 10.067 14.317 8.5 16.25 8.5V8.5C18.183 8.5 19.75 10.067 19.75 12V12C19.75 13.933 18.183 15.5 16.25 15.5V15.5C14.317 15.5 12.75 13.933 12.75 12V12Z" fill="currentColor"></path>
						</svg>
					</figure>

					<!-- Title -->
					<div class="d-flex flex-column ms-4">
						<h5 class="mb-3">Strategic planning</h5>
						<p class="mb-3">Strategic planning is the deliberate process of defining an organization's goals and objectives</p>
						<a class="icon-link icon-link-hover stretched-link mt-auto" href="service-single.html">Know more<i class="bi bi-arrow-right"></i> </a>
					</div>

				</div>
			</div>

			<!-- Service item -->
			<div class="col-md-6">
				<div class="card card-body card-hover-shadow border d-flex flex-row p-4 h-100">
					<!-- Icon -->
					<figure class="text-primary mb-0">
						<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 13.5C10 14.1904 9.44036 14.75 8.75 14.75C8.05964 14.75 7.5 14.1904 7.5 13.5C7.5 12.8096 8.05964 12.25 8.75 12.25C9.44036 12.25 10 12.8096 10 13.5Z" fill="currentColor"></path>
							<path d="M16.5 13.5C16.5 14.1904 15.9404 14.75 15.25 14.75C14.5596 14.75 14 14.1904 14 13.5C14 12.8096 14.5596 12.25 15.25 12.25C15.9404 12.25 16.5 12.8096 16.5 13.5Z" fill="currentColor"></path>
							<path d="M9 17C9.83574 17.6279 10.8747 18 12.0005 18C13.1263 18 14.1652 17.6279 15.001 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M15.75 2.26172C14.3693 2.26172 13.25 3.38101 13.25 4.76172C13.25 4.85246 13.2548 4.94208 13.2643 5.03032C13.013 5.15803 12.7918 5.27513 12.603 5.38979C12.3091 5.56835 12.0495 5.76645 11.8348 6.04075C11.7095 6.20073 11.6023 6.37409 11.5153 6.55767C11.2826 7.04834 11.2532 7.60042 11.2501 8.27444C10.6672 8.31261 10.1005 8.39487 9.55577 8.51688C9.34507 8.56407 9.13766 8.61721 8.93384 8.67604C8.24746 7.81502 7.18872 7.26172 6 7.26172C3.92893 7.26172 2.25 8.94065 2.25 11.0117C2.25 12.0772 2.69485 13.0387 3.40695 13.7206C3.30394 14.1349 3.25 14.5626 3.25 15C3.25 18.7279 7.16751 21.75 12 21.75C16.8325 21.75 20.75 18.7279 20.75 15C20.75 14.5626 20.6961 14.1349 20.593 13.7206C21.3051 13.0387 21.75 12.0772 21.75 11.0117C21.75 8.94065 20.0711 7.26172 18 7.26172C16.8113 7.26172 15.7525 7.81502 15.0662 8.67604C14.8623 8.61721 14.6549 8.56407 14.4442 8.51688C13.9001 8.395 13.334 8.31278 12.7517 8.27456C12.758 7.60325 12.7842 7.38255 12.8706 7.20045C12.9102 7.117 12.9589 7.0382 13.0158 6.96548C13.0786 6.88529 13.174 6.79804 13.3818 6.67177C13.512 6.59266 13.6684 6.5086 13.8673 6.40665C14.3256 6.93071 14.9991 7.26172 15.75 7.26172C17.1307 7.26172 18.25 6.14243 18.25 4.76172C18.25 3.38101 17.1307 2.26172 15.75 2.26172Z" fill="currentColor" fill-opacity="0.25"></path>
						</svg>
					</figure>

					<!-- Title -->
					<div class="d-flex flex-column ms-4">
						<h5 class="mb-3">Brand design</h5>
						<p class="mb-3">Brand design is the creative process of crafting a visual and emotional identity that represents your business</p>
						<a class="icon-link icon-link-hover stretched-link mt-auto" href="service-single.html">Know more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>

			<!-- Service item -->
			<div class="col-md-6">
				<div class="card card-body card-hover-shadow border d-flex flex-row p-4 h-100">
					<!-- Icon -->
					<figure class="text-primary mb-0">
						<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.95 9.83377C3.51099 9.1789 2.79149 8.85147 2.55187 8.40828C2.3112 7.96313 2.3112 7.42663 2.55187 6.98148C2.79149 6.53829 3.51099 6.21086 4.95 5.55599L10.8816 2.8566C11.37 2.63435 11.6142 2.52322 11.872 2.50115C11.9572 2.49386 12.0428 2.49386 12.128 2.50115C12.3858 2.52322 12.63 2.63435 13.1184 2.8566L19.05 5.55599C20.489 6.21086 21.2085 6.53829 21.4481 6.98148C21.6888 7.42663 21.6888 7.96313 21.4481 8.40828C21.2085 8.85147 20.489 9.1789 19.05 9.83377L13.1184 12.5332C12.63 12.7554 12.3858 12.8665 12.128 12.8886C12.0428 12.8959 11.9572 12.8959 11.872 12.8886C11.6142 12.8665 11.37 12.7554 10.8816 12.5332L4.95 9.83377Z" fill="currentColor" fill-opacity="0.25"></path>
							<path d="M4.95 9.83377C3.51099 10.4886 2.79149 10.8161 2.55187 11.2593C2.3112 11.7044 2.3112 12.2409 2.55187 12.6861C2.79149 13.1292 3.51099 13.4567 4.95 14.1115L10.8816 16.8109C11.37 17.0332 11.6142 17.1443 11.872 17.1664C11.9572 17.1737 12.0428 17.1737 12.128 17.1664C12.3858 17.1443 12.63 17.0332 13.1184 16.8109L19.05 14.1115C20.489 13.4567 21.2085 13.1292 21.4481 12.6861C21.6888 12.2409 21.6888 11.7044 21.4481 11.2593C21.2085 10.8161 20.489 10.4886 19.05 9.83377L13.1184 12.5332C12.63 12.7554 12.3858 12.8665 12.128 12.8886C12.0428 12.8959 11.9572 12.8959 11.872 12.8886C11.6142 12.8665 11.37 12.7554 10.8816 12.5332L4.95 9.83377Z" fill="currentColor" fill-opacity="0.25"></path>
							<path d="M4.95 14.1115C3.51099 14.7664 2.79149 15.0938 2.55187 15.537C2.3112 15.9822 2.3112 16.5187 2.55187 16.9638C2.79149 17.407 3.51099 17.7345 4.95 18.3893L10.8816 21.0887C11.37 21.311 11.6142 21.4221 11.872 21.4442C11.9572 21.4515 12.0428 21.4515 12.128 21.4442C12.3858 21.4221 12.63 21.311 13.1184 21.0887L19.05 18.3893C20.489 17.7345 21.2085 17.407 21.4481 16.9638C21.6888 16.5187 21.6888 15.9822 21.4481 15.537C21.2085 15.0938 20.489 14.7664 19.05 14.1115L13.1184 16.8109C12.63 17.0332 12.3858 17.1443 12.128 17.1664C12.0428 17.1737 11.9572 17.1737 11.872 17.1664C11.6142 17.1443 11.37 17.0332 10.8816 16.8109L4.95 14.1115Z" fill="currentColor" fill-opacity="0.25"></path>
							<path d="M6 10.2734L10.8827 12.4929C11.3707 12.7146 11.6146 12.8255 11.8722 12.8476C11.9572 12.8548 12.0428 12.8548 12.1278 12.8476C12.3854 12.8255 12.6293 12.7146 13.1173 12.4929L18 10.2734M6 14.2734L10.8827 16.4929C11.3707 16.7146 11.6146 16.8255 11.8722 16.8476C11.9572 16.8548 12.0428 16.8548 12.1278 16.8476C12.3854 16.8255 12.6293 16.7146 13.1173 16.4929L18 14.2734" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
						</svg>
					</figure>

					<!-- Title -->
					<div class="d-flex flex-column ms-4">
						<h5 class="mb-3">Database analysis</h5>
						<p class="mb-3">Database analysis involves the systematic examination of structured data sets to extract valuable insights, patterns, and trends.</p>
						<a class="icon-link icon-link-hover stretched-link mt-auto" href="service-single.html">Know more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>

			<!-- Service item -->
			<div class="col-md-6">
				<div class="card card-body card-hover-shadow border d-flex flex-row p-4 h-100">
					<!-- Icon -->
					<figure class="text-primary mb-0">
						<svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M8 18V15M12 13V18M16 18V11M6.5 11.5L7.9646 9.7913C8.91547 8.68195 10.3837 8.16067 11.8212 8.42204V8.42204C13.812 8.78401 15.8538 8.14622 17.2846 6.71542L17.5 6.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
							<path d="M13.2 2.25H10.8C7.23775 2.25 5.45663 2.25 4.20802 3.15717C3.80477 3.45015 3.45015 3.80477 3.15717 4.20802C2.25 5.45663 2.25 7.23775 2.25 10.8V13.2C2.25 16.7622 2.25 18.5434 3.15717 19.792C3.45015 20.1952 3.80477 20.5499 4.20802 20.8428C5.45663 21.75 7.23775 21.75 10.8 21.75H13.2C16.7622 21.75 18.5434 21.75 19.792 20.8428C20.1952 20.5499 20.5499 20.1952 20.8428 19.792C21.75 18.5434 21.75 16.7622 21.75 13.2V10.8C21.75 7.23775 21.75 5.45663 20.8428 4.20802C20.5499 3.80477 20.1952 3.45015 19.792 3.15717C18.5434 2.25 16.7622 2.25 13.2 2.25Z" fill="currentColor" fill-opacity="0.25"></path>
						</svg>
					</figure>

					<!-- Title -->
					<div class="d-flex flex-column ms-4">
						<h5 class="mb-3">Business consulting</h5>
						<p class="mb-3">Consultants analyze your operations, provide strategic recommendations assist in implementing solutions to tackle challenges, and drive growth.</p>
						<a class="icon-link icon-link-hover stretched-link mt-auto" href="service-single.html">Know more<i class="bi bi-arrow-right"></i> </a>
					</div>

				</div>
			</div>
		</div>
	</div>	
</section>
<!-- =======================
Feature END-->

<!-- =======================
Stories START -->
<section class="pt-6">
	<div class="container">
		<div class="row g-4 g-lg-7">
			<!-- Review card START -->
			<div class="col-12">
				<div class="card bg-transparent">
					<div class="row align-items-center g-4 g-lg-7">
						<div class="col-md-6">
							<img src="assets/images/products/story1.jpg" class="card-img" alt="story-image">
						</div>
						<div class="col-md-6">
							<div class="card-body">
								<!-- Client -->
								<img src="assets/images/client/07.svg" class="h-30px mb-4" alt="">
								<h4 class="card-title mb-4"><a href="customer-story-single.html" class="stretched-link">See why direct-to-consumer brands choose mizzle dor their email efforts</a></h4>
								<p class="mb-4">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
								<a href="#" class="btn btn-dark mb-0">Read more <i class="bi bi-arrow-right"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Review card END -->

			<!-- Review card START -->
			<div class="col-md-4">
				<div class="card card-img-scale bg-transparent overflow-hidden">
					<!-- Card image -->
					<div class="card-img-scale-wrapper rounded">       
						<img src="assets/images/stories/01.jpg" class="card-img" alt="story-image">
					</div>
					<!-- Card body -->
					<div class="card-body px-0">
						<img src="assets/images/client/02.svg" class="h-30px mb-3" alt="">
						<h6 class="card-title mb-3">Stories of Trust, Transformation, and Triumph</h6>
						<a class="icon-link icon-link-hover stretched-link" href="customer-story-single.html">Read full story<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
			<!-- Review card END -->

			<!-- Review card START -->
			<div class="col-md-4">
				<div class="card card-img-scale bg-transparent overflow-hidden">
					<!-- Card image -->
					<div class="card-img-scale-wrapper rounded">       
						<img src="assets/images/stories/03.html" class="card-img" alt="story-image">
					</div>
					<!-- Card body -->
					<div class="card-body px-0">
						<img src="assets/images/client/03.svg" class="h-30px mb-3" alt="">
						<h6 class="card-title mb-3">Empathy in action touching lives through customer experiences</h6>
						<a class="icon-link icon-link-hover stretched-link" href="customer-story-single.html">Read full story<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
			<!-- Review card END -->

			<!-- Review card START -->
			<div class="col-md-4">
				<div class="card card-img-scale bg-transparent overflow-hidden">
					<!-- Card image -->
					<div class="card-img-scale-wrapper rounded">       
						<img src="assets/images/stories/04.html" class="card-img" alt="story-image">
					</div>
					<!-- Card body -->
					<div class="card-body px-0">
						<img src="assets/images/client/04.svg" class="h-30px mb-3" alt="">
						<h6 class="card-title mb-3">Our Customer Canvas gallery of stories that resonate</h6>
						<a class="icon-link icon-link-hover stretched-link" href="customer-story-single.html">Read full story<i class="bi bi-arrow-right"></i> </a>
					</div>
				</div>
			</div>
			<!-- Review card END -->
		</div>
	</div>
</section>
<!-- =======================
Stories END--> 





<!-- =======================
CTA START -->
<section class="pt-0">
	<div class="container">
		<div class="bg-dark rounded position-relative overflow-hidden p-4 p-sm-7">
			<!-- SVG decoration -->
			<div class="position-absolute top-0 start-0 mt-n8 mt-xl-n5 d-none d-md-block">
				<img src="assets/images/elements/saas-decoration/05.html" class="rotate-33 h-200px" alt="">
			</div>

			<!-- SVG decoration -->
			<div class="position-absolute end-0 bottom-0 d-none d-lg-block">
				<img src="assets/images/elements/cta-vector.svg" class="h-200px h-xl-300px" alt="">
			</div>

			<div class="row g-4 position-relative">
				<!-- Title and inputs -->
				<div class="col-lg-10 col-xl-7 mx-auto text-center">
					<!-- Title -->
					<h3 class="text-white mb-3">Ready to elevate your business?</h3>
					<p class="text-white opacity-8">Join the Mizzle revolution today and be part of the millions who've already embraced a brighter future!</p>
					<!-- Button -->
					<a href="#" class="btn btn-primary mb-6">Get started today</a>

					<p class="text-white text-center">Used by the world best companies.</p>

					<!-- Client-Slider START -->
					<div class="swiper" data-swiper-options='{
						"loop": false, 
						"slidesPerView": 2, 
						"spaceBetween": 30,
						"breakpoints": { 
							"576": {"slidesPerView": 2}, 
							"768": {"slidesPerView": 4}
						}}'>

						<!-- Slider items -->
						<div class="swiper-wrapper align-items-center">
							<!-- Image -->
							<div class="swiper-slide">
								<img src="assets/images/client/05.svg" class="px-sm-3 ps-0" alt="client-img">
							</div>
							<!-- Image -->
							<div class="swiper-slide">
								<img src="assets/images/client/04.svg" class="px-sm-3 ps-0" alt="client-img">
							</div>
							<!-- Image -->
							<div class="swiper-slide">
								<img src="assets/images/client/01.svg" class="px-sm-3" alt="client-img">
							</div>
							<!-- Image -->
							<div class="swiper-slide">
								<img src="assets/images/client/02.svg" class="px-sm-3" alt="client-img">
							</div>
							<!-- Image -->
							<div class="swiper-slide">
								<img src="assets/images/client/03.svg" class="px-sm-3" alt="client-img">
							</div>
							<!-- Image -->
							<div class="swiper-slide">
								<img src="assets/images/client/06.html" class="px-sm-3" alt="client-img">
							</div>
						</div>
					</div>
					<!-- Client-Slider END -->
				</div>
			</div> <!-- Row END -->
		</div>
	</div>
</section>
<!-- =======================
CTA END -->



</main>


<?php include 'include/footer.php'; ?>