<?php
require_once 'include/products-data.php';

$groupCounts = [];
$appCounts = [];
$matCounts = [];
foreach ($products as $p) {
	$g = $p['group'];
	$groupCounts[$g] = ($groupCounts[$g] ?? 0) + 1;
	foreach ($p['applications'] as $app) {
		$appCounts[$app] = ($appCounts[$app] ?? 0) + 1;
	}
	$m = $p['material'];
	$matCounts[$m] = ($matCounts[$m] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

	<title>Our Products - Sunbird Seals &amp; Plastics Pvt. Ltd.</title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Sunbird Seals &amp; Plastics Pvt. Ltd.">
	<meta name="description" content="Explore Sunbird's complete range of tamper-proof plastic security seals, tanker seals, meter seals, hand press seals, milk can seals, bolt seals, strap seals, tie tags, and cable ties manufactured in Valsad, Gujarat.">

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
			if (el != 'undefined' && el != null) {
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

	<!-- Google Font (local template copy) -->
	<link href="fonts.googleapis.com/css29c1d.css" rel="stylesheet">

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
Main Title START -->
<section class="pt-7 pt-md-8 pb-5 pb-sm-7">
	<div class="container">
		<!-- Title and breadcrumb -->
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb breadcrumb-dots pb-0 mb-0">
				<li class="breadcrumb-item"><a href="index-home.php">Home</a></li>
				<li class="breadcrumb-item active" aria-current="page">Products</li>
			</ol>
		</nav>
		<!-- Title -->
		<h1 class="h3 mb-0 mt-3">Our Products</h1>
		<p class="mb-0 mt-2">ISO 9001 certified tamper-proof plastic security seals manufactured at GIDC, Killa Pardi, Valsad, Gujarat.</p>
	</div>
</section>
<!-- =======================
Main Title END -->

<!-- =======================
Product content START -->
<section class="pt-0">
	<div class="container">
		<div class="row">

			<!-- Filter sidebar START -->
			<aside class="col-xl-3">
				<div class="sticky-xl-top" style="top: 100px;">
				<!-- Responsive offcanvas body START -->
				<div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
					<div class="offcanvas-header bg-light">
						<h6 class="offcanvas-title" id="offcanvasSidebarLabel">Advance Filter</h6>
						<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
					</div>
					<div class="offcanvas-body flex-column p-3 p-xl-0">
						<!-- Search options -->
						<div class="accordion accordion-alt" id="accordionExample">
							<!-- Categories -->
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button fs-6 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
										Categories
									</button>
								</h2>
								<div id="collapseTwo" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
									<form class="accordion-body">
										<?php $i = 1; foreach ($groupCounts as $groupName => $count): ?>
										<div class="form-check<?php echo $i > 1 ? ' mt-2' : ''; ?>">
											<input class="form-check-input filter-category" type="checkbox" value="<?php echo htmlspecialchars($groupName); ?>" id="category<?php echo $i; ?>">
											<label class="form-check-label heading-color" for="category<?php echo $i; ?>"><?php echo htmlspecialchars($groupName); ?></label>
											<span class="small float-end">(<?php echo $count; ?>)</span>
										</div>
										<?php $i++; endforeach; ?>
									</form>
								</div>
							</div>

							<!-- Applications -->
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button fs-6 fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
										Applications
									</button>
								</h2>
								<div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
									<form class="accordion-body">
										<?php $i = 1; foreach ($appCounts as $appName => $count): ?>
										<div class="form-check<?php echo $i > 1 ? ' mt-2' : ''; ?>">
											<input class="form-check-input filter-app" type="checkbox" value="<?php echo htmlspecialchars($appName); ?>" id="app<?php echo $i; ?>">
											<label class="form-check-label heading-color" for="app<?php echo $i; ?>"><?php echo htmlspecialchars($appName); ?></label>
											<span class="small float-end">(<?php echo $count; ?>)</span>
										</div>
										<?php $i++; endforeach; ?>
									</form>
								</div>
							</div>

							<!-- Material -->
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button fs-6 fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
										Material
									</button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
									<form class="accordion-body">
										<?php $i = 1; foreach ($matCounts as $matName => $count): ?>
										<div class="form-check<?php echo $i > 1 ? ' mt-2' : ''; ?>">
											<input class="form-check-input filter-material" type="checkbox" value="<?php echo htmlspecialchars($matName); ?>" id="material<?php echo $i; ?>">
											<label class="form-check-label heading-color" for="material<?php echo $i; ?>"><?php echo htmlspecialchars($matName); ?></label>
											<span class="small float-end">(<?php echo $count; ?>)</span>
										</div>
										<?php $i++; endforeach; ?>
									</form>
								</div>
							</div>
						</div>

						<!-- Buttons -->
						<div class="d-flex justify-content-between p-2 p-xl-0 mt-xl-3">
							<button type="button" class="btn btn-link text-primary-hover p-0 mb-0" id="clearFiltersBtn">Clear all</button>
							<button type="button" class="btn btn-primary mb-0" id="applyFiltersBtn" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar">Filter Result</button>
						</div>

						<!-- Direct Inquiry Card -->
						<div class="card card-body bg-light border p-4 mt-4">
							<h6 class="mb-2">Need custom logo or numbering?</h6>
							<p class="small mb-3">Call our Valsad factory directly for bulk pricing and samples.</p>
							<p class="small fw-semibold heading-color mb-3"><i class="bi bi-telephone me-2"></i>08045479425</p>
							<a href="contact.php" class="btn btn-sm btn-dark mb-0">Request a Quote</a>
						</div>
					</div>
				</div>
				</div>
			</aside>
			<!-- Filter sidebar END -->

			<!-- Product grid START -->
			<div class="col-xl-9 ps-xl-4">
				<!-- Search, select and responsive filter button -->
				<form class="row g-2 g-xl-4 mb-4" id="productSearchForm" onsubmit="return false;">
					<!-- Search -->
					<div class="col-md-6">
						<div class="rounded position-relative">
							<input class="form-control bg-light pe-5" type="search" id="productSearchInput" placeholder="Search seals by name or type..." aria-label="Search">
							<button class="btn bg-transparent border-0 px-2 py-0 position-absolute top-50 end-0 translate-middle-y" type="button" aria-label="Search"><i class="bi bi-search"></i></button>
						</div>
					</div>

					<!-- Select -->
					<div class="col-sm-6 col-md-3 ms-auto">
						<select class="form-select" id="productSortSelect" aria-label="Sort products">
							<option value="default" selected>Sort by</option>
							<option value="name-asc">Name (A - Z)</option>
							<option value="name-desc">Name (Z - A)</option>
							<option value="variants-desc">Most Variants</option>
						</select>
					</div>

					<div class="col-sm-6 col-md-3 d-grid d-xl-none">
						<button class="btn btn-dark mb-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
							<i class="fas fa-sliders-h me-1"></i> Show filter
						</button>
					</div>
				</form>

				<!-- Result count -->
				<p class="small mb-4">Showing <span class="fw-semibold heading-color" id="visibleProductCount"><?php echo count($products); ?></span> of <?php echo count($products); ?> product categories</p>

				<!-- Products -->
				<div class="row g-3" id="productGrid">
					<?php foreach ($products as $index => $product): ?>
					<?php
						$variantCount = count($product['variants']);
						$searchText = strtolower($product['name'] . ' ' . $product['sku'] . ' ' . $product['group'] . ' ' . $product['material'] . ' ' . $product['short'] . ' ' . implode(' ', $product['variants']) . ' ' . implode(' ', $product['applications']));
						$detailUrl = 'product-details.php?id=' . urlencode($product['id']);
					?>
					<div class="col-sm-6 col-lg-4 product-item"
						data-index="<?php echo $index; ?>"
						data-name="<?php echo htmlspecialchars($product['name']); ?>"
						data-group="<?php echo htmlspecialchars($product['group']); ?>"
						data-material="<?php echo htmlspecialchars($product['material']); ?>"
						data-apps="<?php echo htmlspecialchars(implode('|', $product['applications'])); ?>"
						data-variants="<?php echo $variantCount; ?>"
						data-search="<?php echo htmlspecialchars($searchText); ?>">
						<div class="card card-img-scale border bg-transparent overflow-hidden p-0 h-100">
							<!-- Overlay -->
							<?php if ($product['featured']): ?>
							<div class="position-absolute start-0 top-0 d-flex align-items-start w-100 z-index-2 p-3">
								<div class="badge text-bg-dark">Popular</div>
							</div>
							<?php endif; ?>

							<!-- Image -->
							<div class="card-header card-img-scale-wrapper bg-light rounded m-2 p-0 overflow-hidden">
								<div class="ratio ratio-4x3 bg-light overflow-hidden">
									<img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-scale w-100 h-100 object-fit-contain" alt="<?php echo htmlspecialchars($product['name']); ?>">
								</div>
							</div>

							<!-- Card body -->
							<div class="card-body pb-2">
								<p class="small text-primary mb-1"><?php echo htmlspecialchars($product['group']); ?></p>
								<h6 class="card-title mb-0">
									<a href="<?php echo htmlspecialchars($detailUrl); ?>" class="stretched-link">
										<?php echo htmlspecialchars($product['name']); ?>
									</a>
								</h6>
							</div>

							<!-- Card footer -->
							<div class="card-footer bg-transparent d-flex justify-content-between align-items-center pt-0">
								<span class="small fw-semibold text-body-secondary"><?php echo htmlspecialchars($product['sku']); ?></span>
								<a href="<?php echo htmlspecialchars($detailUrl); ?>" class="btn btn-outline-dark btn-sm mb-0 z-index-2">View Details</a>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				</div> <!-- Row END -->

				<!-- Empty state -->
				<div class="alert alert-light border text-center py-5 mt-4 d-none" id="noProductsAlert" role="alert">
					<i class="bi bi-search fs-2 d-block mb-2"></i>
					<h6 class="mb-1">No matching seals found</h6>
					<p class="small mb-3">Try clearing your filters or searching with a different keyword.</p>
					<button type="button" class="btn btn-sm btn-primary mb-0" id="resetEmptyStateBtn">Show All Products</button>
				</div>

				<!-- Pagination -->
				<ul class="pagination pagination-primary-soft d-flex justify-content-end mb-0 mt-5" id="productPaginationWrap">
					<li>
						<ul class="list-unstyled" id="productPagination"></ul>
					</li>
				</ul>

			</div>
			<!-- Product grid END -->
		</div>
	</div>
</section>
<!-- =======================
Product content END -->

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const grid = document.getElementById('productGrid');
	const items = Array.from(document.querySelectorAll('.product-item'));
	const searchInput = document.getElementById('productSearchInput');
	const sortSelect = document.getElementById('productSortSelect');
	const catBoxes = Array.from(document.querySelectorAll('.filter-category'));
	const appBoxes = Array.from(document.querySelectorAll('.filter-app'));
	const matBoxes = Array.from(document.querySelectorAll('.filter-material'));
	const countEl = document.getElementById('visibleProductCount');
	const emptyEl = document.getElementById('noProductsAlert');
	const paginationWrap = document.getElementById('productPaginationWrap');
	const paginationList = document.getElementById('productPagination');
	const clearBtn = document.getElementById('clearFiltersBtn');
	const applyBtn = document.getElementById('applyFiltersBtn');
	const resetEmptyBtn = document.getElementById('resetEmptyStateBtn');

	const perPage = 9;
	let currentPage = 1;

	function getCheckedValues(boxes) {
		return boxes.filter(b => b.checked).map(b => b.value);
	}

	function renderPagination(totalPages) {
		if (!paginationWrap || !paginationList) return;
		if (totalPages <= 1) {
			paginationWrap.classList.add('d-none');
			paginationList.innerHTML = '';
			return;
		}
		paginationWrap.classList.remove('d-none');

		let html = '';
		const prevDisabled = currentPage === 1;
		html += `<li class="page-item${prevDisabled ? ' disabled' : ''}">
			<a class="page-link" href="#" data-page="${currentPage - 1}"${prevDisabled ? ' tabindex="-1" aria-disabled="true"' : ''}>Prev</a>
		</li>`;

		for (let p = 1; p <= totalPages; p++) {
			html += `<li class="page-item${p === currentPage ? ' active' : ''}">
				<a class="page-link" href="#" data-page="${p}">${p}</a>
			</li>`;
		}

		const nextDisabled = currentPage === totalPages;
		html += `<li class="page-item${nextDisabled ? ' disabled' : ''}">
			<a class="page-link" href="#" data-page="${currentPage + 1}"${nextDisabled ? ' tabindex="-1" aria-disabled="true"' : ''}>Next</a>
		</li>`;

		paginationList.innerHTML = html;

		paginationList.querySelectorAll('a.page-link').forEach(link => {
			link.addEventListener('click', function (e) {
				e.preventDefault();
				const targetPage = parseInt(this.dataset.page, 10);
				if (targetPage < 1 || targetPage > totalPages || targetPage === currentPage) return;
				currentPage = targetPage;
				applyFiltersAndSort(false);
				grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});
	}

	function applyFiltersAndSort(resetPage = true) {
		if (resetPage) currentPage = 1;

		const query = (searchInput.value || '').trim().toLowerCase();
		const selectedCats = getCheckedValues(catBoxes);
		const selectedApps = getCheckedValues(appBoxes);
		const selectedMats = getCheckedValues(matBoxes);
		const sortVal = sortSelect.value;

		const sorted = [...items].sort((a, b) => {
			if (sortVal === 'name-asc') {
				return a.dataset.name.localeCompare(b.dataset.name);
			} else if (sortVal === 'name-desc') {
				return b.dataset.name.localeCompare(a.dataset.name);
			} else if (sortVal === 'variants-desc') {
				return parseInt(b.dataset.variants, 10) - parseInt(a.dataset.variants, 10);
			}
			return parseInt(a.dataset.index, 10) - parseInt(b.dataset.index, 10);
		});

		const matched = [];
		sorted.forEach(item => {
			grid.appendChild(item);

			const itemCat = item.dataset.group;
			const itemMat = item.dataset.material;
			const itemApps = item.dataset.apps.split('|');
			const itemSearch = item.dataset.search;

			const matchSearch = !query || itemSearch.includes(query);
			const matchCat = selectedCats.length === 0 || selectedCats.includes(itemCat);
			const matchMat = selectedMats.length === 0 || selectedMats.includes(itemMat);
			const matchApp = selectedApps.length === 0 || selectedApps.some(a => itemApps.includes(a));

			if (matchSearch && matchCat && matchMat && matchApp) {
				matched.push(item);
			} else {
				item.classList.add('d-none');
			}
		});

		const totalMatched = matched.length;
		const totalPages = Math.ceil(totalMatched / perPage) || 1;
		if (currentPage > totalPages) currentPage = totalPages;

		const start = (currentPage - 1) * perPage;
		const end = start + perPage;

		matched.forEach((item, idx) => {
			if (idx >= start && idx < end) {
				item.classList.remove('d-none');
			} else {
				item.classList.add('d-none');
			}
		});

		countEl.textContent = totalMatched;
		if (totalMatched === 0) {
			emptyEl.classList.remove('d-none');
			if (paginationWrap) paginationWrap.classList.add('d-none');
		} else {
			emptyEl.classList.add('d-none');
			renderPagination(totalPages);
		}
	}

	function clearAll() {
		searchInput.value = '';
		sortSelect.value = 'default';
		catBoxes.forEach(b => b.checked = false);
		appBoxes.forEach(b => b.checked = false);
		matBoxes.forEach(b => b.checked = false);
		applyFiltersAndSort(true);
	}

	searchInput.addEventListener('input', () => applyFiltersAndSort(true));
	sortSelect.addEventListener('change', () => applyFiltersAndSort(true));
	catBoxes.forEach(b => b.addEventListener('change', () => applyFiltersAndSort(true)));
	appBoxes.forEach(b => b.addEventListener('change', () => applyFiltersAndSort(true)));
	matBoxes.forEach(b => b.addEventListener('change', () => applyFiltersAndSort(true)));
	if (clearBtn) clearBtn.addEventListener('click', clearAll);
	if (applyBtn) applyBtn.addEventListener('click', () => applyFiltersAndSort(true));
	if (resetEmptyBtn) resetEmptyBtn.addEventListener('click', clearAll);

	applyFiltersAndSort(true);
});
</script>

<?php include 'include/footer.php'; ?>
