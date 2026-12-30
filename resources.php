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
<section class="position-relative pt-md-8 pb-0">
	<div class="container position-relative z-index-1 pt-4 pt-md-0">
		<div class="row g-4 g-xxl-5">
			<div class="col-lg-8 col-xl-6">
				<!-- Bread crumb -->
				<div class="d-flex position-relative mb-3">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb breadcrumb-dots pb-0 mb-0">
							<li class="breadcrumb-item"><a href="#">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Help center</li>
						</ol>
					</nav>
				</div>

				<!-- Title -->
				<h1 class="mb-4 h2">How can we help you?</h1>

				<!-- Search -->
				<form class="bg-light border rounded-2 position-relative p-2">
					<div class="input-group">
						<input class="form-control focus-shadow-none bg-light border-0 me-1" type="email" placeholder="Search for answer...">
						<button type="button" class="btn btn-dark rounded-2 mb-0"><i class="bi bi-search"></i></button>
					</div>
				</form>

				<!-- Recent search list -->
				<ul class="list-inline small mb-0 mt-3">
					<li class="list-inline-item"> <span class="text-secondary">Popular search: </span></li>
					<li class="list-inline-item"> <a class="text-primary-hover heading-color text-decoration-underline mb-lg-0" href="#"> How can we help?</a> </li>
					<li class="list-inline-item"> <a class="text-primary-hover heading-color text-decoration-underline mb-lg-0" href="#"> Installation Guide? </a> </li>
					<li class="list-inline-item"> <a class="text-primary-hover heading-color text-decoration-underline mb-lg-0" href="#"> How to view expired tickets? </a> </li>
				</ul>
			</div>
		</div>
	</div>
</section>
<!-- =======================
Main Banner END -->

<!-- =======================
Product box and CTA START -->
<section>
	<div class="container">
		<div class="row g-lg-6">

			<div class="col-lg-6 mb-6 mb-lg-0">
				<!-- Newsletter -->
				<div class="card card-body bg-dark overflow-hidden p-sm-6 mb-6" data-bs-theme="dark">
					<!-- SVG decoration -->
					<figure class="text-primary position-absolute top-0 start-0 mt-n3 ms-n4">
						<svg width="111" height="71" viewBox="0 0 111 71" fill="none" xmlns="../www.w3.org/2000/svg.html">
							<path fill-rule="evenodd" clip-rule="evenodd" d="M92.4335 8.12935C92.4029 8.01892 92.3733 7.90798 92.3427 7.79755C90.075 8.424 87.8078 9.04993 85.5395 9.67638C85.5762 9.80665 85.6125 9.93744 85.6482 10.0687C87.9103 9.42244 90.1719 8.77564 92.4335 8.12935M15.3001 60.9486C14.1257 60.2652 12.7044 59.8799 13.0538 58.1808C13.2768 57.1004 13.4645 55.963 13.9574 54.9982C15.4792 52.0166 16.8904 48.9301 18.8086 46.2106C21.3559 42.6001 24.9726 40.2261 29.5203 40.048C33.8593 39.8775 38.2167 40.1039 42.5649 40.2144C48.5375 40.3655 54.5352 40.8866 60.0899 37.8445C63.654 35.8924 66.6809 33.5194 68.5935 29.7735C70.7557 25.5375 73.0407 21.3412 75.6013 17.3367C79.1705 11.7552 84.2074 8.11866 90.9418 7.16806C91.6239 7.07188 92.4901 6.78384 92.9687 7.07646C93.7773 7.57161 94.4518 8.39448 94.9538 9.21888C95.1293 9.50641 94.7742 10.4463 94.4079 10.6631C93.6243 11.1277 92.6524 11.2626 91.8014 11.6326C91.1259 11.9257 90.5147 12.3669 89.877 12.7455C89.7592 12.8152 89.6398 12.9755 89.5357 12.9643C87.2639 12.7104 86.2364 14.6976 84.6605 15.6747C81.0188 17.9336 78.8394 21.4399 76.8645 25.0851C74.9993 28.5277 73.2244 32.0192 71.3235 35.4415C70.7817 36.4175 70.0588 37.3656 69.2134 38.0893C66.7595 40.192 64.2479 42.0591 61.1179 43.3451C55.0484 45.8386 48.9523 45.1313 42.7613 44.7669C38.9274 44.541 35.047 44.3303 31.237 44.6702C26.401 45.1013 23.0507 48.1505 20.3718 52.0247C19.6667 53.044 18.5959 53.8104 17.8827 54.8251C17.4102 55.4979 17.3128 56.4225 16.9817 57.2067C16.4649 58.4342 15.893 59.6382 15.3001 60.9486" fill="currentColor"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M14.2538 29.9021C14.3216 30.0239 14.3899 30.1462 14.4571 30.268C15.6065 29.6346 16.7563 29.0011 17.9061 28.3677C17.8297 28.2296 17.7532 28.0915 17.6768 27.9534C16.5361 28.6031 15.3944 29.2524 14.2538 29.9021M47.9832 29.8797C48.0133 29.9918 48.0434 30.104 48.0734 30.2161C49.474 29.8369 50.8741 29.4583 52.2747 29.0791C52.2446 28.9685 52.2151 28.8585 52.1855 28.7479C50.7849 29.1255 49.3843 29.5026 47.9832 29.8797M78.1082 0.896364C77.8503 1.11448 77.5924 1.3331 77.1938 1.67047H78.4716C79.3809 3.33742 78.806 4.55693 77.5613 5.62916C76.4767 6.56329 75.4727 7.62736 73.8672 7.57691C73.7015 7.57182 73.4253 7.63959 73.3794 7.74916C72.7693 9.19953 71.7005 9.13888 70.5461 8.61755C70.4794 9.30502 70.567 10.0047 70.3163 10.549C70.0466 11.135 69.4773 11.5927 69.0089 12.0773C66.299 14.8792 65.2419 18.5041 63.8831 22.0164C62.6334 25.2458 60.8913 28.2352 57.7925 30.1248C57.3873 30.3715 56.8608 30.4199 56.0912 30.6492C55.5917 31.4651 54.8552 32.4747 53.2701 32.624C52.3481 32.7111 51.499 33.5168 50.5734 33.6264C48.025 33.9276 45.4246 34.3501 42.8992 34.1223C40.5572 33.9108 38.226 33.0811 35.9956 32.2423C31.1445 30.4184 26.1848 30.1396 21.2114 31.2292C18.4494 31.8346 15.8888 33.1515 14.0091 35.4768C13.4403 36.1806 12.6636 36.7121 12.0117 37.3527C8.83693 40.4716 6.33646 44.0577 4.58266 48.1545C4.04189 49.4189 3.5266 50.6945 2.98788 51.9603C2.73355 52.5556 2.44456 52.8511 1.73509 52.3731C-0.0110662 51.1964 -0.275079 50.4269 0.224405 48.2605C2.22897 39.5619 7.51075 33.2325 14.6865 28.3137C17.8659 26.134 21.5952 25.6897 25.3133 25.7931C27.8214 25.8634 30.3433 26.341 32.805 26.8817C35.1006 27.3857 37.3126 28.2561 39.5822 28.8895C42.3406 29.6591 45.0939 29.1474 47.8303 28.6847C54.7329 27.5171 59.004 23.4193 61.1095 16.8331C63.4438 9.52976 68.1343 4.24607 75.0894 1.02173C75.9513 0.6227 76.9772 0.579383 77.9273 0.37146C77.9879 0.546258 78.0481 0.721056 78.1082 0.896364" fill="currentColor"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M90.5433 31.653C90.0089 32.2353 89.4658 32.81 88.9435 33.4024C88.7191 33.6568 88.3095 34.1157 88.3694 34.1961C89.1835 35.2898 88.3278 36.2024 87.7359 36.6203C86.2178 37.6933 86.7147 39.2165 86.5046 40.5702C86.3792 41.3751 85.3706 42.6368 84.6306 42.7754C84.5702 42.4081 84.5113 42.0494 84.4529 41.6908C84.1281 41.8496 83.7459 41.9467 83.4911 42.181C83.0525 42.5846 82.6927 43.0738 82.1826 43.6617C82.714 43.7654 83.0769 43.8362 83.4586 43.9101C83.5322 44.3719 83.6033 44.8166 83.6738 45.2562C82.2856 45.7677 80.8872 46.0135 79.8238 47.2018C79.2457 47.8484 78.4453 48.1509 78.9026 49.2183C78.9417 49.3088 78.3889 49.8193 78.2991 49.7727C76.1353 48.6517 74.9592 50.6489 74.3009 51.6946C73.7578 52.5561 73.1244 53.018 72.4249 53.3468C71.8884 53.5987 71.0758 53.2552 70.3834 53.1986C70.2109 53.1844 70.0317 53.2547 69.7647 53.3018C69.7962 53.713 69.8246 54.0854 69.8515 54.4486C68.612 54.9742 68.612 54.9742 65.7985 54.1957C65.5488 55.7457 64.287 56.2678 62.6536 55.4244C62.5612 55.733 62.4739 56.0264 62.4617 56.0669C60.773 56.03 59.0072 54.3363 57.554 56.8182C56.2754 55.4118 54.9491 56.0153 53.4984 56.7514C52.8183 57.0959 51.8986 57.0423 51.0869 57.0478C47.7725 57.0701 44.5133 57.2906 41.2892 58.2498C39.7096 58.7198 38.3712 59.6769 36.8814 60.1114C33.6639 61.0504 32.1879 63.896 29.9322 65.8573C28.8739 66.7775 28.3349 68.284 27.5354 69.5087C27.0476 70.2554 26.838 71.4341 25.4224 70.7355C24.3265 70.1952 23.9134 69.5037 24.4209 68.1767C26.7796 62.0126 30.5941 57.2239 36.8809 54.528C41.6146 52.4994 46.5467 52.4731 51.5194 52.3386C54.7334 52.2516 57.9428 52.0254 61.1562 51.8818C61.6531 51.86 62.5003 51.4098 62.2749 52.5839L62.2805 52.5612L61.6592 52.7964C61.6542 52.8687 61.6496 52.9411 61.6445 53.0134C61.9557 53.0417 62.2739 53.1237 62.5754 53.0842C62.9302 53.0382 63.2743 52.7837 63.617 52.7964C66.3843 52.8971 68.7161 51.561 71.0321 50.398C73.4929 49.1621 75.7881 47.5873 78.1042 46.0823C78.8097 45.6245 79.3467 44.9087 79.9609 44.3107L79.9203 44.3446C80.3746 43.9854 80.8278 43.6258 81.5684 43.0394C80.7319 42.9873 80.3071 42.961 79.635 42.9195C80.5446 41.8147 81.3024 40.765 82.1998 39.8509C82.7942 39.2448 83.2043 39.5094 83.6276 40.5859C84.3052 40.5389 84.958 40.4938 85.7402 40.4392C85.3645 39.9338 85.0478 39.5069 84.824 39.2069C84.2301 39.1583 83.4941 39.2721 83.3733 39.0511C83.1505 38.6443 83.2048 38.0251 83.2972 37.5223C83.4276 36.813 83.6469 36.1073 83.9281 35.4421C84.0971 35.0424 84.4555 34.7227 84.8641 34.191C84.5976 33.0938 85.0595 31.9642 87.0147 29.4575C87.2817 29.5895 87.5634 29.7282 87.9116 29.9002C87.737 28.2029 87.9105 27.9297 88.745 27.999V29.7378L88.7166 29.6988C89.0089 30.2958 89.3008 30.8922 89.6262 31.5584C89.7038 31.5372 89.9921 31.4573 90.2809 31.3768C90.3682 31.4689 90.456 31.561 90.5433 31.653" fill="currentColor"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M91.05 30.6099C90.964 30.5189 90.8775 30.4279 90.7915 30.3369C90.9735 28.4059 90.893 28.3199 89.2505 28.6784L89.2785 28.7169C89.874 28.1504 90.4695 27.5834 91.1385 26.9459C90.717 26.6759 90.314 26.4179 89.698 26.0234C90.224 25.7174 90.6 25.4874 90.9885 25.2804C91.117 25.2119 91.3395 25.2544 91.4145 25.1614C94.349 21.5449 98.2415 19.3599 102.545 17.8789C104.536 17.1939 106.637 16.8294 108.692 16.3369C108.986 16.2664 109.304 16.2954 109.61 16.2784L109.739 16.7114C107.162 17.4684 104.584 18.2254 102.007 18.9824C102.04 19.1079 102.073 19.2334 102.106 19.3594C104.782 18.6204 107.457 17.8809 110.107 17.1489C111.038 19.2034 110.894 19.4559 108.979 20.2784C106.467 21.3584 103.996 22.5329 101.497 23.6449C101 23.8659 100.529 24.2159 99.9335 23.6049C99.691 23.3574 98.983 23.5644 98.3565 23.5644V22.6369C97.762 23.0134 97.2515 23.3364 96.4335 23.8544C97.1575 23.9409 97.5115 23.9829 97.852 24.0239C97.852 24.1599 97.8865 24.2669 97.8475 24.3164C97.4145 24.8639 96.7665 25.1309 96.822 26.1504C96.86 26.8489 95.937 26.8254 95.5255 26.1679C95.154 26.5799 94.7805 26.9944 94.222 27.6134C94.3215 28.8909 93.3995 29.6384 91.681 29.1314C91.745 29.5474 91.8975 29.9319 91.815 30.2559C91.7715 30.4279 91.3185 30.4954 91.05 30.6099" fill="currentColor"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M74 47.3765C72.0934 48.234 70.1858 49.0911 68.2787 49.9486C68.1856 49.82 68.0931 49.6914 68 49.5629C68.2614 49.3936 68.5055 49.1993 68.7858 49.0587C70.1138 48.3931 71.4413 47.7261 72.7943 47.0989C73.0854 46.9643 73.4799 46.9944 73.8274 46.9486C73.8847 47.0911 73.9426 47.234 74 47.3765" fill="currentColor"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M62 51.9486C62.9157 50.1567 64.5931 50.4906 66 49.9486C65.9333 50.9163 64.7375 51.4739 62.0101 51.9147C62.0058 51.9236 62 51.9486 62 51.9486" fill="currentColor"></path>
							<path fill-rule="evenodd" clip-rule="evenodd" d="M80 43.8445C79.4723 43.9225 78.9099 43.9279 78.4273 44.0993C77.9537 44.2675 77.5613 44.6045 77 44.9486C77.1311 43.9131 78.3455 42.8058 79.1308 42.9637C79.4702 43.0315 79.6842 43.5573 79.9565 43.875C79.958 43.8745 80 43.8445 80 43.8445" fill="currentColor"></path>
						</svg>
					</figure>
					<!-- Title and content -->
					<h4 class="mb-3 position-relative">Subscribe to our email and get 20% off</h4>
					<p class="mb-4">Elevate Your Look with Our Latest Trendsetting Collections.</p>
					<!-- Input -->
					<form class="input-group mb-2">
						<input class="form-control form-control-lg rounded border bg-light me-3" type="email" placeholder="Enter your email">
						<button type="button" class="btn btn-primary rounded-2 mb-0"><i class="bi bi-send-fill"></i></button>
					</form>
				</div>

				<!-- Product -->
				<div class="card bg-light border overflow-hidden p-xl-0">
					<div class="row align-items-center">
						<!-- Image -->
						<div class="col-sm-4">
							<img src="assets/images/shop/game.html" class="ms-n5" alt="">
						</div>
						<!-- Title and content -->
						<div class="col-sm-8">
							<div class="card-body">
								<h4 class="mb-3">Touch motion controller at $35 USD</h4>
								<p class="mb-3">Elevate Your Look with Our Latest Trendsetting Collections.</p>
								<a class="btn btn-dark icon-link icon-link-hover mb-0" href="shop-grid.html">Browse products<i class="bi bi-arrow-right"></i> </a>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-6">
				<!-- Product -->
				<div class="card bg-light overflow-hidden h-100 p-0">
					<!-- Title and content -->
					<div class="card-body text-center pt-5 px-sm-7 pb-0">
						<h3 class="fw-semibold mb-3">Hurricane smart watch pro at $89 USD</h3>
						<p class="mb-3">Offer real-time tracking information, so customers can monitor the status of their shipments.</p>
						<a class="btn btn-dark icon-link icon-link-hover mb-0" href="shop-grid.html">Browse products<i class="bi bi-arrow-right"></i> </a>
					</div>
					<!-- Image -->
					<div class="card-footer bg-light px-sm-8 px-md-9 px-lg-7 px-xl-8 pt-0">
						<img class="mb-n7" src="assets/images/shop/watch-01.png" alt="">
					</div>
				</div>
			</div>

		</div>
	</div>
</section>
<!-- =======================
Product box and CTA END -->


<!-- =======================
Faqs START -->
<section class="pt-0">
	<div class="container inner-container">
		<!-- Title -->
		<h3 class="text-center">Frequently Asked Questions</h3>

		<!-- Accordion START -->
		<div class="accordion accordion-icon accordion-border-bottom mt-5" id="accordionExample2">
			<!-- Item -->
			<div class="accordion-item mb-3">
				<div class="accordion-header font-base" id="heading-1">
					<button class="accordion-button fw-bold d-inline-block collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true" aria-controls="collapse-1">
						How can we help?
					</button>
				</div>
				<!-- Body -->
				<div id="collapse-1" class="accordion-collapse collapse show" aria-labelledby="heading-1" data-bs-parent="#accordionExample2">
					<div class="accordion-body">
						Yet remarkably appearance gets him his projection. Diverted endeavor bed peculiar men the not desirous. Acuteness abilities ask can offending furnished fulfilled sex. Warrant fifteen exposed ye at mistake. Blush since so in noisy still built up an again. As young ye hopes no he place means. Partiality diminution gay yet entreaties admiration. In mention perhaps attempt pointed suppose. Unknown ye chamber of warrant of Norland arrived.
					</div>
				</div>
			</div>

			<!-- Item -->
			<div class="accordion-item mb-3">
				<div class="accordion-header font-base" id="heading-2">
					<button class="accordion-button fw-bold d-inline-block collapsed d-block pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2">
						How to edit my Profile?
					</button>
				</div>
				<!-- Body -->
				<div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="heading-2" data-bs-parent="#accordionExample2">
					<div class="accordion-body">
						What deal evil rent by real in. But her ready least set lived spite solid. September how men saw tolerably two behavior arranging. She offices for highest and replied one venture pasture. Applauded no discovery in newspaper allowance am northward. Frequently partiality possession resolution at or appearance unaffected me. Engaged its was the evident pleased husband. Ye goodness felicity do disposal dwelling no. First am plate jokes to began to cause a scale. Subjects he prospect elegance followed no overcame possible it on. Improved own provided blessing may peculiar domestic. Sight house has sex never. No visited raising gravity outward subject my cottage Mr be.
					</div>
				</div>
			</div>

			<!-- Item -->
			<div class="accordion-item mb-3">
				<div class="accordion-header font-base" id="heading-3">
					<button class="accordion-button fw-bold collapsed d-block pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
						How much should I offer the sellers? 
					</button>
				</div>
				<!-- Body -->
				<div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3" data-bs-parent="#accordionExample2">
					<div class="accordion-body">
						Post no so what deal evil rent by real in. But her ready least set lived spite solid. September how men saw tolerably two behavior arranging. She offices for highest and replied one venture pasture. Applauded no discovery in newspaper allowance am northward. Frequently partiality possession resolution at or appearance unaffected me. Engaged its was the evident pleased husband. Ye goodness felicity do disposal dwelling no. First am plate jokes to began to cause a scale. Subjects he prospect elegance followed no overcame possible it on. Improved own provided blessing may peculiar domestic. Sight house has sex never. No visited raising gravity outward subject my cottage Mr be. Hold do at tore in park feet near my case. Invitation at understood occasional sentiments insipidity inhabiting in. Off melancholy alteration principles old. Is do speedily kindness properly oh. Respect article painted cottage he is offices parlors.
					</div>
				</div>
			</div>

			<!-- Item -->
			<div class="accordion-item mb-3">
				<div class="accordion-header font-base" id="heading-4">
					<button class="accordion-button fw-bold collapsed d-block pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false" aria-controls="collapse-4">
						Installation Guide 
					</button>
				</div>
				<!-- Body -->
				<div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="heading-4" data-bs-parent="#accordionExample2">
					<div class="accordion-body">
						<p>What deal evil rent by real in. But her ready least set lived spite solid. September how men saw tolerably two behavior arranging. She offices for highest and replied one venture pasture. Applauded no discovery in newspaper allowance am northward. Frequently partiality possession resolution at or appearance unaffected me. Engaged its was the evident pleased husband. Ye goodness felicity do disposal dwelling no. First am plate jokes to began to cause a scale. Subjects he prospect elegance followed no overcame possible it on. Improved own provided blessing may peculiar domestic. Sight house has sex never. No visited raising gravity outward subject my cottage Mr be.</p>
						<p class="mb-0">At the moment, we only accept Credit/Debit cards and Paypal payments. Paypal is the easiest way to make payments online. While checking out your order. Be sure to fill in correct details for fast &amp; hassle-free payment processing.</p>
					</div>
				</div>
			</div>

			<!-- Item -->
			<div class="accordion-item mb-3">
				<div class="accordion-header font-base" id="heading-5">
					<button class="accordion-button fw-bold collapsed d-block pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false" aria-controls="collapse-5">
						Additional Options and Services
					</button>
				</div>
				<!-- Body -->
				<div id="collapse-5" class="accordion-collapse collapse" aria-labelledby="heading-5" data-bs-parent="#accordionExample2">
					<div class="accordion-body">
						Post no so what deal evil rent by real in. But her ready least set lived spite solid. September how men saw tolerably two behavior arranging. She offices for highest and replied one venture pasture. Applauded no discovery in newspaper allowance am northward. Frequently partiality possession resolution at or appearance unaffected me. Engaged its was the evident pleased husband. Ye goodness felicity do disposal dwelling no. First am plate jokes to began to cause a scale. Subjects he prospect elegance followed no overcame possible it on. Improved own provided blessing may peculiar domestic. Sight house has sex never. No visited raising gravity outward subject my cottage Mr be. Hold do at tore in park feet near my case. Invitation at understood occasional sentiments insipidity inhabiting in. Off melancholy alteration principles old. Is do speedily kindness properly oh. Respect article painted cottage he is offices parlors.
					</div>
				</div>
			</div>

			<!-- Item -->
			<div class="accordion-item mb-3">
				<div class="accordion-header font-base" id="heading-6">
					<button class="accordion-button fw-bold collapsed d-block pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="false" aria-controls="collapse-6">
						What is the difference between a college and a university?
					</button>
				</div>
				<!-- Body -->
				<div id="collapse-6" class="accordion-collapse collapse" aria-labelledby="heading-6" data-bs-parent="#accordionExample2">
					<div class="accordion-body">
						Post no so what deal evil rent by real in. But her ready least set lived spite solid. September how men saw tolerably two behavior arranging. She offices for highest and replied one venture pasture. Applauded no discovery in newspaper allowance am northward. Frequently partiality possession resolution at or appearance unaffected me. Engaged its was the evident pleased husband. Ye goodness felicity do disposal dwelling no. First am plate jokes to began to cause a scale. Subjects he prospect elegance followed no overcame possible it on. Improved own provided blessing may peculiar domestic. Sight house has sex never. No visited raising gravity outward subject my cottage Mr be. Hold do at tore in park feet near my case. Invitation at understood occasional sentiments insipidity inhabiting in. Off melancholy alteration principles old. Is do speedily kindness properly oh. Respect article painted cottage he is offices parlors.
					</div>
				</div>
			</div>
		</div>
		<!-- Accordion END -->
	</div>
</section>
<!-- =======================
Faqs END -->

<!-- =======================
Blog list and sidebar START -->
<section class="pt-0">
	<div class="container">
		<!-- Title & Tab -->
		<div class="d-lg-flex justify-content-between align-items-center">
			<!-- Title -->
			<h4 class="mb-3 mb-lg-0">Our Blog</h4>
			<!-- Tabs -->
			<ul class="nav nav-pills gap-1 nav-pills-light">
				<li class="nav-item">
					<a class="nav-link active">All blog</a>
				</li>
				<li class="nav-item">
					<a class="nav-link">Marketing</a>          
				</li>
				<li class="nav-item">
					<a class="nav-link">Design</a>        
				</li>
				<li class="nav-item">
						<a class="nav-link">Lifestyle</a>        
				</li>
				<li class="nav-item">
					<a class="nav-link">Technology</a>        
				</li>
			</ul>
	 	</div>

		<!-- Blog grid -->
		<div class="row g-4 g-sm-5 g-xl-7 mt-0">

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Technology</div>

					<!-- Card image -->
					<img src="assets/images/blog/4by3/01.html" class="card-img" alt="Blog-img">

					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">10 things you need to know about Mizzle</a></h6>
						<p class="small mb-0">Consider your expertise, personal experiences, and what you can uniquely offer to your readers.</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Bryan Knight</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v1.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Lifestyle</div>
					
					<!-- Card image -->
					<img src="assets/images/blog/4by3/02.html" class="card-img" alt="Blog-img">
						
					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">The Power of Gratitude: Cultivating Joy and Abundance</a></h6>
						<p class="small mb-0">By focusing on a niche, you can establish yourself as an authority and build a dedicated community.</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Carolyn Ortiz</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v2.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>
			
			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-dark p-4 overflow-hidden h-100" data-bs-theme="dark">
					<!-- SVG decoration -->
					<figure class="position-absolute end-0 bottom-0 mb-n5 me-n7">
						<svg width="277.7px" height="258.7px" viewBox="0 0 277.7 258.7" style="enable-background:new 0 0 277.7 258.7;" xml:space="preserve">
							<path class="fill-light" d="M86.9,168.9l-60,60l2.3,2.3l60-60C88.4,170.4,87.6,169.6,86.9,168.9z"/>
							<path class="fill-light" d="M83.6,165.1l-56.7,47.6l2.1,2.5l56.7-47.6C84.9,166.7,84.2,165.9,83.6,165.1z"/>
							<path class="fill-light" d="M98.6,178.4l-27.8,48.1l2.8,1.6l27.8-48.1C100.4,179.5,99.5,179,98.6,178.4z"/>
							<path class="fill-light" d="M117.3,185.8l-7.3,41.2l3.2,0.6l7.3-41.2C119.4,186.2,118.3,186,117.3,185.8z"/>
							<path class="fill-light" d="M112.4,184.6l-10.7,39.9l3.1,0.8l10.7-39.9C114.5,185.2,113.4,184.9,112.4,184.6z"/>
							<path class="fill-light" d="M103,180.9l-20,42.9l2.9,1.4l20-42.8C104.9,181.8,104,181.3,103,180.9z"/>
							<path class="fill-light" d="M107.6,182.9l-14.7,40.4l3,1.1l14.7-40.4C109.6,183.7,108.6,183.3,107.6,182.9z"/>
							<path class="fill-light" d="M94.4,175.6l-41.7,59.5l2.6,1.8L97,177.4C96.2,176.8,95.3,176.2,94.4,175.6z"/>
							<path class="fill-light" d="M90.5,172.4l-57.9,69.1l2.5,2.1l58-69.1C92.1,173.8,91.3,173.1,90.5,172.4z"/>
							<path class="fill-light" d="M80.6,161L30,196.4l1.8,2.6l50.6-35.4C81.8,162.7,81.2,161.9,80.6,161z"/>
							<path class="fill-light" d="M71.4,122.4l-35.3-3.1l-0.3,3.2l35.3,3.1C71.2,124.6,71.3,123.5,71.4,122.4z"/>
							<path class="fill-light" d="M71.1,132.5l-29.5,2.6l0.3,3.2l29.5-2.6C71.3,134.7,71.2,133.6,71.1,132.5z"/>
							<path class="fill-light" d="M71,127.5H40v3.2H71c0-0.5,0-1.1,0-1.6C71,128.5,71,128,71,127.5z"/>
							<path class="fill-light" d="M71.6,137.5L42,142.8l0.6,3.2l29.7-5.2C72,139.7,71.8,138.6,71.6,137.5z"/>
							<path class="fill-light" d="M78,156.6l-44.1,25.4l1.6,2.8l44.1-25.4C79,158.5,78.5,157.6,78,156.6z"/>
							<path class="fill-light" d="M75.8,152.1L37.3,170l1.4,2.9l38.5-18C76.7,154,76.2,153.1,75.8,152.1z"/>
							<path class="fill-light" d="M72.6,142.5l-31.3,8.4l0.8,3.1l31.3-8.4C73.1,144.6,72.8,143.6,72.6,142.5z"/>
							<path class="fill-light" d="M74,147.4l-34.2,12.5l1.1,3l34.2-12.5C74.7,149.4,74.3,148.4,74,147.4z"/>
							<path class="fill-light" d="M175.4,163.6l21.4,15l1.8-2.6l-21.4-15C176.7,161.9,176.1,162.7,175.4,163.6z"/>
							<path class="fill-light" d="M180.7,155l29.9,13.9l1.4-2.9l-29.9-13.9C181.7,153.1,181.2,154,180.7,155z"/>
							<path class="fill-light" d="M178.3,159.4l23.6,13.6l1.6-2.8l-23.5-13.6C179.4,157.6,178.8,158.5,178.3,159.4z"/>
							<path class="fill-light" d="M172.3,167.5l23.7,19.9l2.1-2.5l-23.7-19.9C173.7,165.9,173,166.7,172.3,167.5z"/>
							<path class="fill-light" d="M72.2,117.4l-45.2-8l-0.6,3.2l45.2,8C71.8,119.5,72,118.5,72.2,117.4z"/>
							<path class="fill-light" d="M122.3,186.6l-3.9,44.9l3.2,0.3l3.9-44.9C124.4,186.8,123.3,186.7,122.3,186.6z"/>
							<path class="fill-light" d="M182.8,150.4l40.1,14.6l1.1-3l-40.1-14.6C183.6,148.4,183.2,149.4,182.8,150.4z"/>
							<path class="fill-light" d="M184.5,145.6l54.5,14.6l0.8-3.1l-54.5-14.6C185,143.6,184.8,144.6,184.5,145.6z"/>
							<path class="fill-light" d="M186.5,135.7l80.5,7l0.3-3.2l-80.5-7C186.7,133.6,186.6,134.7,186.5,135.7z"/>
							<path class="fill-light" d="M185.7,140.7l69.1,12.2l0.6-3.2l-69.1-12.2C186.1,138.6,185.9,139.7,185.7,140.7z"/>
							<path class="fill-light" d="M168.7,171.1l30.2,30.2l2.3-2.3L171,168.9C170.3,169.6,169.5,170.4,168.7,171.1z"/>
							<path class="fill-light" d="M127.3,187v52.4h3.2V187c-0.5,0-1.1,0-1.6,0C128.4,187,127.9,187,127.3,187z"/>
							<path class="fill-light" d="M132.4,186.9l5.7,65.3l3.2-0.3l-5.7-65.3C134.5,186.7,133.5,186.8,132.4,186.9z"/>
							<path class="fill-light" d="M142.4,185.4l18.1,67.4l3.1-0.8l-18.1-67.4C144.5,184.9,143.4,185.2,142.4,185.4z"/>
							<path class="fill-light" d="M137.4,186.4l12.7,72.3l3.2-0.6l-12.7-72.3C139.5,186,138.5,186.2,137.4,186.4z"/>
							<path class="fill-light" d="M164.9,174.5l30.5,36.3l2.5-2.1l-30.5-36.3C166.6,173.1,165.8,173.8,164.9,174.5z"/>
							<path class="fill-light" d="M160.8,177.4l24.7,35.3l2.6-1.8l-24.7-35.3C162.6,176.2,161.7,176.8,160.8,177.4z"/>
							<path class="fill-light" d="M156.5,180l21.9,37.9l2.8-1.6l-21.9-37.9C158.4,179,157.4,179.5,156.5,180z"/>
							<path class="fill-light" d="M147.2,184l21.3,58.5l3-1.1l-21.3-58.5C149.3,183.3,148.3,183.7,147.2,184z"/>
							<path class="fill-light" d="M152,182.2l22,47.2l2.9-1.4l-22-47.2C153.9,181.3,152.9,181.8,152,182.2z"/>
							<path class="fill-light" d="M171,89.3l36.1-36.1l-2.3-2.3L168.7,87C169.5,87.7,170.3,88.5,171,89.3z"/>
							<path class="fill-light" d="M174.3,93.1L211,62.3l-2.1-2.5l-36.7,30.8C173,91.4,173.7,92.2,174.3,93.1z"/>
							<path class="fill-light" d="M177.3,97.2l36.3-25.4l-1.8-2.6l-36.3,25.4C176.1,95.4,176.7,96.3,177.3,97.2z"/>
							<path class="fill-light" d="M179.9,101.5l37-21.4l-1.6-2.8l-37,21.4C178.8,99.6,179.4,100.6,179.9,101.5z"/>
							<path class="fill-light" d="M182.1,106.1l41.1-19.2l-1.4-2.9l-41.1,19.2C181.2,104.1,181.7,105.1,182.1,106.1z"/>
							<path class="fill-light" d="M183.9,110.8l52.5-19.1l-1.1-3l-52.5,19.1C183.2,108.7,183.6,109.8,183.9,110.8z"/>
							<path class="fill-light" d="M163.5,82.6l28.3-40.4l-2.6-1.8l-28.3,40.4C161.7,81.3,162.6,81.9,163.5,82.6z"/>
							<path class="fill-light" d="M167.4,85.8L200.8,46l-2.5-2.1l-33.4,39.8C165.8,84.4,166.6,85,167.4,85.8z"/>
							<path class="fill-light" d="M159.3,79.7l19.6-33.9l-2.8-1.6l-19.6,33.9C157.4,78.6,158.4,79.2,159.3,79.7z"/>
							<path class="fill-light" d="M186.9,129.1c0,0.5,0,1.1,0,1.6H275v-3.2h-88.1C186.8,128,186.9,128.5,186.9,129.1z"/>
							<path class="fill-light" d="M186.8,125.6l90.9-8l-0.3-3.2l-90.9,8C186.6,123.5,186.7,124.6,186.8,125.6z"/>
							<path class="fill-light" d="M185.3,115.6l77.6-20.8l-0.8-3.1l-77.6,20.8C184.8,113.6,185,114.6,185.3,115.6z"/>
							<path class="fill-light" d="M186.2,120.6l89.9-15.9l-0.6-3.2l-89.9,15.9C185.9,118.5,186.1,119.5,186.2,120.6z"/>
							<polygon class="fill-light" points="39.1,24.5 90.5,85.8 90.5,85.7 	"/>
							<path class="fill-light" d="M93,83.7L41.5,22.4l-2.5,2.1l51.4,61.3C91.3,85,92.1,84.3,93,83.7z"/>
							<path class="fill-light" d="M89.1,87l-53-53l-2.3,2.3l53,53C87.6,88.5,88.4,87.7,89.1,87z"/>
							<path class="fill-light" d="M97,80.7L47.4,9.8l-2.6,1.8l49.7,70.9C95.3,81.9,96.1,81.3,97,80.7z"/>
							<path class="fill-light" d="M101.4,78.1L57,1.2l-2.8,1.6l44.4,76.9C99.5,79.2,100.4,78.6,101.4,78.1z"/>
							<path class="fill-light" d="M85.6,90.6L32.8,46.3l-2.1,2.5l52.9,44.4C84.2,92.2,84.9,91.4,85.6,90.6z"/>
							<path class="fill-light" d="M77.1,103.1L4.1,69.1L2.7,72l73.1,34.1C76.2,105.1,76.7,104.1,77.1,103.1z"/>
							<polygon class="fill-light" points="82.4,94.5 27.2,55.9 82.4,94.5 	"/>
							<path class="fill-light" d="M82.4,94.5L27.2,55.9l-1.8,2.6l55.2,38.7C81.2,96.3,81.8,95.4,82.4,94.5z"/>
							<path class="fill-light" d="M79.6,98.7L14.1,60.9l-1.6,2.8L78,101.5C78.5,100.6,79,99.6,79.6,98.7z"/>
							<path class="fill-light" d="M73.4,112.5L8.2,95.1l-0.8,3.1l65.2,17.5C72.8,114.6,73.1,113.6,73.4,112.5z"/>
							<path class="fill-light" d="M75.1,107.8l-74-26.9l-1.1,3l74,26.9C74.3,109.8,74.7,108.7,75.1,107.8z"/>
							<path class="fill-light" d="M140.6,72.3l3.2-18l-3.2-0.6l-3.2,18C138.5,71.9,139.5,72.1,140.6,72.3z"/>
							<path class="fill-light" d="M135.6,71.5l1.7-19.7l-3.2-0.3l-1.7,19.7C133.5,71.3,134.5,71.4,135.6,71.5z"/>
							<path class="fill-light" d="M154.9,77.3l11.8-25.2l-2.9-1.4L152,75.9C152.9,76.3,153.9,76.8,154.9,77.3z"/>
							<path class="fill-light" d="M145.5,73.5l4.9-18.3l-3.1-0.8l-4.9,18.4C143.4,73,144.5,73.2,145.5,73.5z"/>
							<path class="fill-light" d="M150.3,75.2l7.5-20.7l-3-1.1l-7.5,20.7C148.3,74.4,149.3,74.8,150.3,75.2z"/>
							<path class="fill-light" d="M130.6,71.2l0-24h-3.2v24c0.5,0,1.1,0,1.6,0C129.5,71.1,130,71.2,130.6,71.2z"/>
							<path class="fill-light" d="M115.5,72.7l-14.2-53l-3.1,0.8l14.2,53C113.4,73.2,114.5,73,115.5,72.7z"/>
							<path class="fill-light" d="M105.9,75.9L70.5,0l-2.9,1.4L103,77.3C104,76.8,104.9,76.3,105.9,75.9z"/>
							<path class="fill-light" d="M110.6,74.1l-24.7-68l-3,1.1l24.7,68C108.6,74.8,109.6,74.4,110.6,74.1z"/>
							<path class="fill-light" d="M125.5,71.2l-2.7-30.9l-3.2,0.3l2.7,30.9C123.4,71.4,124.4,71.3,125.5,71.2z"/>
							<path class="fill-light" d="M120.5,71.8l-7-39.6l-3.2,0.6l7,39.6C118.3,72.1,119.4,71.9,120.5,71.8z"/>
							<path class="fill-light" d="M182.2,151.8l35.3,14.6l0.5-1.1l-35.3-14.6C182.5,151,182.3,151.4,182.2,151.8z"/>
							<path class="fill-light" d="M186.2,137.2l18.3,2.4l0.2-1.2l-18.3-2.4C186.3,136.4,186.3,136.8,186.2,137.2z"/>
							<path class="fill-light" d="M185.6,117.1l9.1-2l-0.3-1.2l-9,2C185.4,116.3,185.5,116.7,185.6,117.1z"/>
							<path class="fill-light" d="M180,156.4l27.4,14.3l0.5-1.1l-27.4-14.3C180.3,155.6,180.2,156,180,156.4z"/>
							<path class="fill-light" d="M186.4,122.1l8.8-1.1l-0.2-1.2l-8.8,1.2C186.3,121.3,186.3,121.7,186.4,122.1z"/>
							<path class="fill-light" d="M186.7,132.2l12.9,0.6l0-1.2l-12.9-0.6C186.8,131.4,186.8,131.8,186.7,132.2z"/>
							<path class="fill-light" d="M186.8,127.1l10-0.4l-0.1-1.2l-10,0.4C186.8,126.3,186.8,126.8,186.8,127.1z"/>
							<path class="fill-light" d="M185.3,142.2l29.3,6.5l0.2-1.2l-29.3-6.5C185.5,141.4,185.4,141.8,185.3,142.2z"/>
							<path class="fill-light" d="M183.9,147.1l39.9,12.6l0.4-1.1l-39.8-12.6C184.2,146.3,184.1,146.7,183.9,147.1z"/>
							<path class="fill-light" d="M177.4,160.7l19.1,12.2l0.6-1L178,159.7C177.8,160,177.6,160.4,177.4,160.7z"/>
							<path class="fill-light" d="M145.7,184.5l1.5,4.7l1.2-0.4l-1.5-4.7C146.5,184.2,146.1,184.4,145.7,184.5z"/>
							<path class="fill-light" d="M155.1,180.7l0.5,0.9l1.1-0.6l-0.5-0.9C155.8,180.3,155.4,180.5,155.1,180.7z"/>
							<path class="fill-light" d="M150.5,182.8l0.8,1.9l1.1-0.5l-0.8-1.9C151.2,182.5,150.8,182.7,150.5,182.8z"/>
							<path class="fill-light" d="M159.5,178.2l0.7,1.1l1-0.7l-0.7-1.1C160.2,177.8,159.8,178,159.5,178.2z"/>
							<path class="fill-light" d="M174.5,164.8l12.2,9.3l0.7-1l-12.2-9.3C175,164.2,174.7,164.5,174.5,164.8z"/>
							<path class="fill-light" d="M171.2,168.6l7.1,6.5l0.8-0.9l-7.1-6.5C171.7,168.1,171.4,168.4,171.2,168.6z"/>
							<path class="fill-light" d="M163.7,175.4l1.7,2.3l1-0.7l-1.7-2.3C164.3,174.9,164,175.2,163.7,175.4z"/>
							<path class="fill-light" d="M167.6,172.2l3.8,4.1l0.9-0.8l-3.8-4.1C168.2,171.7,167.9,171.9,167.6,172.2z"/>
							<path class="fill-light" d="M132,71.2l0.1-3.2l-1.2-0.1l-0.1,3.3C131.2,71.2,131.6,71.2,132,71.2z"/>
							<path class="fill-light" d="M146.9,74l0.6-1.8l-1.1-0.4l-0.6,1.8C146.1,73.8,146.5,73.9,146.9,74z"/>
							<path class="fill-light" d="M140.8,185.7l2.6,11.7l1.2-0.3l-2.6-11.7C141.6,185.6,141.2,185.7,140.8,185.7z"/>
							<path class="fill-light" d="M184.3,112.2l10.9-3.4l-0.4-1.2l-10.9,3.4C184.1,111.5,184.2,111.8,184.3,112.2z"/>
							<path class="fill-light" d="M127,71.2l-0.4-9.8l-1.2,0l0.4,9.8C126.2,71.2,126.6,71.2,127,71.2z"/>
							<path class="fill-light" d="M121.9,71.6l-2.5-18.9l-1.2,0.2l2.5,18.9C121.1,71.7,121.5,71.6,121.9,71.6z"/>
							<path class="fill-light" d="M112,73.6l-10.7-33.9l-1.1,0.4L110.9,74C111.3,73.9,111.7,73.8,112,73.6z"/>
							<path class="fill-light" d="M116.9,72.4l-6.1-27.7l-1.2,0.3l6.1,27.7C116.1,72.6,116.5,72.5,116.9,72.4z"/>
							<path class="fill-light" d="M151.6,75.8l3.8-9.1l-1.1-0.5l-3.8,9.1C150.9,75.5,151.2,75.6,151.6,75.8z"/>
							<path class="fill-light" d="M182.6,107.5l15.1-6.3l-0.5-1.1l-15.1,6.3C182.3,106.7,182.5,107.1,182.6,107.5z"/>
							<path class="fill-light" d="M180.5,102.9l22.4-11.6l-0.6-1.1L180,101.8C180.2,102.1,180.3,102.5,180.5,102.9z"/>
							<path class="fill-light" d="M175.2,94.3l22.3-17.1l-0.8-1l-22.3,17.1C174.7,93.6,175,94,175.2,94.3z"/>
							<path class="fill-light" d="M178.1,98.5l25.7-16.4l-0.6-1l-25.7,16.4C177.6,97.8,177.8,98.1,178.1,98.5z"/>
							<path class="fill-light" d="M156.2,78l6-11.5l-1.1-0.6l-6,11.6C155.4,77.6,155.8,77.8,156.2,78z"/>
							<path class="fill-light" d="M160.5,80.5l5.4-8.5l-1-0.6l-5.4,8.5C159.8,80.1,160.2,80.3,160.5,80.5z"/>
							<path class="fill-light" d="M164.6,83.5l6.4-8.4l-1-0.7l-6.4,8.4C164,83,164.3,83.2,164.6,83.5z"/>
							<path class="fill-light" d="M172,90.4l17-15.5l-0.8-0.9l-17,15.5C171.5,89.8,171.7,90.1,172,90.4z"/>
							<path class="fill-light" d="M168.5,86.8l10.9-11.9l-0.9-0.8l-10.9,11.9C167.9,86.2,168.2,86.5,168.5,86.8z"/>
							<path class="fill-light" d="M61.3,100.5l-0.5,1.1l14.3,5.9c0.1-0.4,0.3-0.7,0.5-1.1L61.3,100.5z"/>
							<path class="fill-light" d="M77.8,101.8L66,95.6l-0.6,1.1l11.8,6.2C77.4,102.5,77.6,102.1,77.8,101.8z"/>
							<path class="fill-light" d="M80.3,97.4l-9.2-5.8l-0.6,1l9.2,5.9C79.9,98.1,80.1,97.8,80.3,97.4z"/>
							<path class="fill-light" d="M83.3,93.3l-7.8-6l-0.7,1l7.8,6C82.8,94,83.1,93.6,83.3,93.3z"/>
							<path class="fill-light" d="M86.6,89.5L78,81.7l-0.8,0.9l8.5,7.8C86,90.1,86.3,89.8,86.6,89.5z"/>
							<path class="fill-light" d="M90.2,86L77.6,72.2L76.7,73l12.6,13.8C89.6,86.5,89.9,86.2,90.2,86z"/>
							<path class="fill-light" d="M72.5,116l-13.9-3.1l-0.3,1.2l13.9,3.1C72.3,116.7,72.4,116.3,72.5,116z"/>
							<path class="fill-light" d="M73.8,111.1l-15.3-4.8l-0.4,1.2l15.3,4.8C73.6,111.8,73.7,111.5,73.8,111.1z"/>
							<path class="fill-light" d="M71.5,120.9l-7.4-1l-0.2,1.2l7.4,1C71.4,121.7,71.5,121.3,71.5,120.9z"/>
							<path class="fill-light" d="M107.3,75.3L91.8,38l-1.1,0.4l15.5,37.3C106.5,75.6,106.9,75.5,107.3,75.3z"/>
							<path class="fill-light" d="M102.7,77.4L83,39.7l-1.1,0.6L101.6,78C102,77.8,102.3,77.6,102.7,77.4z"/>
							<path class="fill-light" d="M94.1,82.7L72.7,54.9l-1,0.7l21.4,27.9C93.5,83.2,93.8,83,94.1,82.7z"/>
							<path class="fill-light" d="M98.3,79.9L75.4,44l-1,0.7l22.9,35.9C97.6,80.3,97.9,80.1,98.3,79.9z"/>
							<path class="fill-light" d="M101.6,180.2l-16.1,31l1.1,0.6l16.1-31C102.3,180.5,102,180.3,101.6,180.2z"/>
							<path class="fill-light" d="M106.2,182.3l-12.1,29.1l1.1,0.5l12.1-29.1C106.9,182.6,106.5,182.5,106.2,182.3z"/>
							<path class="fill-light" d="M97.2,177.6l-21.2,33.2l1,0.6l21.2-33.2C97.9,178,97.6,177.8,97.2,177.6z"/>
							<path class="fill-light" d="M93.1,174.7l-24.9,32.4l1,0.7l24.9-32.5C93.8,175.1,93.5,174.9,93.1,174.7z"/>
							<path class="fill-light" d="M110.9,184.1l-8.3,26.3l1.2,0.4l8.3-26.3C111.7,184.4,111.3,184.2,110.9,184.1z"/>
							<path class="fill-light" d="M125.7,186.9l-1.5,35.3l1.2,0.1L127,187C126.6,186.9,126.1,186.9,125.7,186.9z"/>
							<path class="fill-light" d="M115.8,185.5l-5.7,25.9l1.2,0.3l5.7-25.8C116.5,185.7,116.1,185.6,115.8,185.5z"/>
							<path class="fill-light" d="M120.7,186.4l-4.2,31.7l1.2,0.2l4.2-31.8C121.5,186.5,121.1,186.5,120.7,186.4z"/>
							<path class="fill-light" d="M135.8,186.6l3.5,26.3l1.2-0.2l-3.5-26.3C136.6,186.5,136.2,186.5,135.8,186.6z"/>
							<path class="fill-light" d="M130.8,187l1.5,34.1l1.2-0.1l-1.5-34C131.6,186.9,131.2,187,130.8,187z"/>
							<path class="fill-light" d="M82.6,163.9l-14.3,11l0.7,1l14.3-11C83,164.5,82.8,164.2,82.6,163.9z"/>
							<path class="fill-light" d="M89.3,171.4L64,199l0.9,0.8l25.3-27.6C89.9,171.9,89.6,171.6,89.3,171.4z"/>
							<path class="fill-light" d="M85.8,167.8l-22,20.1l0.8,0.9l22-20.1C86.3,168.4,86,168,85.8,167.8z"/>
							<path class="fill-light" d="M77.2,155.3l-1.7,0.9l0.6,1.1l1.7-0.9C77.6,156,77.4,155.6,77.2,155.3z"/>
							<path class="fill-light" d="M79.7,159.7l-6.9,4.4l0.6,1l6.9-4.4C80.1,160.4,79.9,160,79.7,159.7z"/>
						</svg>
					</figure>

					<div class="card-body p-0">
						<!-- Badge -->
						<div class="d-flex justify-content-between mb-5">
							<h6 class="mb-0 fw-light">ABD-05</h6>
							<div class="badge bg-primary text-white small">Podcast</div>
						</div>
						<!-- Title -->
						<h5 class="card-title"><a href="#">Collaborating to drive innovation in the Tech industry</a></h5>
					</div>

					<!-- Author detail -->
					<div class="card-footer bg-transparent p-0 d-flex justify-content-between mt-8">
						<div>
							<small>Artist</small>
							<h6>Frances Guerrero</h6>
						</div>
						<div class="avatar flex-shrink-0">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/04.html" alt="avatar">
						</div>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Marketing</div>

					<!-- Card image -->
					<img src="assets/images/blog/4by3/03.html" class="card-img" alt="Blog-img">

					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">Effortless Web Development with Mizzle</a></h6>
						<p class="small mb-0">Building a successful blog takes dedication. Don't be discouraged by slow growth in the early stages.</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Lori Stevens</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v1.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Research</div>

					<!-- Card image -->
					<img src="assets/images/blog/4by3/04.jpg" class="card-img" alt="Blog-img">

					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">Ten questions you should answer truthfully.</a></h6>
						<p class="small mb-0"> Remember, blogging is a continuous learning process, so stay open to new ideas.</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Louis Crawford</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v2.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Design</div>

					<!-- Card image -->
					<img src="assets/images/blog/4by3/05.html" class="card-img" alt="Blog-img">

					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">Mastering Responsive Web Design with Bootstrap</a></h6>
						<p class="small mb-0">Focus on creating valuable content, implementing and continuously improving your blog.</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Joan Wallace</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v1.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-primary p-4 overflow-hidden h-100">
					<!-- pattern decoration -->
					<div class="position-absolute end-0 bottom-0 mb-n5 me-n7">
						<img src="assets/images/elements/pattern.svg" class="opacity-4" alt="">
					</div>

					<!-- Card body -->
					<div class="card-body z-index-1 p-0">
						<div class="d-flex justify-content-between mb-5">
							<div class="badge bg-dark text-white small">Advertisements</div>
							<a href="#!" class="mb-0 text-white small" tabindex="0" role="button" data-bs-container="body" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="top" data-bs-content="You're seeing this ad because your activity meets the intended audience of our site.">
								<i class="bi bi-info-circle ps-1"></i> Sponsored
							</a>
						</div>
						<!-- Title -->
						<h5 class="card-title">Always wanted to become a coder? Here is a great chance for you to fulfill your dream.</h5>
					</div>

					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between align-items-center p-0 mt-8 z-index-1">
						<!-- Avatar info -->
						<div class="d-flex align-items-center">
							<div class="avatar flex-shrink-0 me-2">
								<div class="avatar-img rounded-circle bg-dark">
									<span class="text-white position-absolute top-50 start-50 translate-middle fw-bold small">WP</span>
								</div>
							</div>
							<span class="heading-color fw-semibold">Web poster</span>
						</div>
						<!-- Button -->
						<a href="#" class="btn btn-sm btn-white mb-0">Apply now</a>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Marketing</div>

					<!-- Card image -->
					<img src="assets/images/blog/4by3/06.html" class="card-img" alt="Blog-img">

					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">5 investment doubts you should clarify</a></h6>
						<p class="small mb-0">Remember, blogging is a continuous learning process, so stay open to new ideas</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Amanda Reed</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v2.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>

			<!-- Item -->
			<div class="col-md-6 col-lg-4">
				<article class="card bg-transparent h-100 p-0">
					<!-- Badge -->
					<div class="badge text-bg-dark position-absolute top-0 start-0 m-3">Technology</div>

					<!-- Card image -->
					<img src="assets/images/blog/4by3/07.html" class="card-img" alt="Blog-img">

					<!-- Card Body -->
					<div class="card-body px-2 pb-4">
						<!-- Title -->
						<h6 class="card-title mb-2"><a href="#">10 things you need to know about Mizzle</a></h6>
						<p class="small mb-0">Consider your expertise, personal experiences, and what you can uniquely offer to your readers.</p>
					</div>
					
					<!-- Card footer -->
					<div class="card-footer bg-transparent d-flex justify-content-between px-2 py-0">
						<span class="heading-color fw-semibold mb-0">Bryan Knight</span>
						<a class="icon-link icon-link-hover stretched-link" href="blog-single-v1.html">Read more<i class="bi bi-arrow-right"></i> </a>
					</div>
				</article>
			</div>
	  </div>

		<!-- Pagination START -->
		<div class="row mt-7">
			<div class="col-12 mx-auto">
				<ul class="pagination pagination-primary-soft d-flex justify-content-center mb-0">
	        <li>
						<ul class="list-unstyled">
							<li class="page-item disabled">
								<a class="page-link" href="#" tabindex="-1" aria-disabled="true">Prev</a>
							</li>
							<li class="page-item active"><a class="page-link" href="#">1</a></li>
							<li class="page-item"><a class="page-link" href="#">2</a></li>
							<li class="page-item"><a class="page-link" href="#">..</a></li>
							<li class="page-item"><a class="page-link" href="#">22</a></li>
							<li class="page-item">
								<a class="page-link" href="#">Next</a>
							</li>
						</ul>
					</li>
	      </ul>
			</div>
		</div>
		<!-- Pagination END -->

	</div>
</section>
<!-- =======================
Blog list and sidebar END -->

<!-- =======================
Action box START -->
<section class="pt-0">
	<div class="container">
		<div class="bg-primary bg-opacity-10 rounded p-4 p-sm-5">

			<div class="row">
				<!-- Title and inputs -->
				<div class="col-lg-7 text-center mx-auto">
					<!-- Avatar group -->
					<ul class="avatar-group mb-4 justify-content-center">
						<li class="avatar avatar-xs">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/06.html" alt="avatar">
						</li>
						<li class="avatar avatar">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/05.html" alt="avatar">
						</li>
						<li class="avatar avatar-lg z-index-2">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/02.html" alt="avatar">
						</li>
						<li class="avatar avatar z-index-1">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/03.html" alt="avatar">
						</li>
						<li class="avatar avatar-xs">
							<img class="avatar-img rounded-circle" src="assets/images/avatar/04.html" alt="avatar">
						</li>
					</ul>

					<!-- Title -->
					<h4>Still have a question?</h4>
					<p class="mb-4">We'd be happy to help you with any questions you have! Please let us know what you're looking for, and we'll do our best to assist you.</p>

					<!-- Button -->
					<a href="contact-v1.html" class="btn btn-lg btn-dark mb-0">Contact us</a>
				</div>
			</div> <!-- Row END -->
		</div>
	</div>
</section>
<!-- =======================
Action box END -->

</main>


<?php include 'include/footer.php'; ?>