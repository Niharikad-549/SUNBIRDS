<?php
require_once 'include/products-data.php';

$requestedId = isset($_GET['id']) ? trim($_GET['id']) : '';
$product = findSunbirdProductById($products, $requestedId);

// Resolve color objects for the active product
$activeColors = [];
foreach ($product['colors'] as $cKey) {
	if (isset($sunbirdColors[$cKey])) {
		$activeColors[] = $sunbirdColors[$cKey];
	}
}
$firstColor = $activeColors[0] ?? ['name' => 'Standard', 'hex' => '#dc3545', 'border' => false];

// Pick 3 recommended products (excluding current product)
$recommended = [];
foreach ($products as $p) {
	if ($p['id'] === $product['id']) {
		continue;
	}
	if ($p['group'] === $product['group']) {
		array_unshift($recommended, $p);
	} else {
		$recommended[] = $p;
	}
}
$recommended = array_slice($recommended, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">

<head>

	<title><?php echo htmlspecialchars($product['name']); ?> (<?php echo htmlspecialchars($product['sku']); ?>) -
		Sunbird Seals &amp; Plastics Pvt. Ltd.</title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Sunbird Seals &amp; Plastics Pvt. Ltd.">
	<meta name="description" content="<?php echo htmlspecialchars($product['short']); ?>">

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
Breadcrumb START -->
		<section class="pt-7 pt-md-8 pb-4">
			<div class="container">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb breadcrumb-dots pb-0 mb-0">
						<li class="breadcrumb-item"><a href="index-home.php">Home</a></li>
						<li class="breadcrumb-item"><a href="pull-and-fasten-plastic-seals.php">Products</a></li>
						<li class="breadcrumb-item active" aria-current="page">
							<?php echo htmlspecialchars($product['name']); ?>
							(<?php echo htmlspecialchars($product['sku']); ?>)
						</li>
					</ol>
				</nav>
			</div>
		</section>
		<!-- =======================
Breadcrumb END -->

		<!-- =======================
Product Hero Card START -->
		<section class="pt-0 pb-5">
			<div class="container">
				<div class="card border p-4 p-sm-5">
					<div class="row g-4 g-lg-5">

						<!-- LEFT: Real Product Photo + View Switcher -->
						<div class="col-md-5 d-flex flex-column">
							<div class="position-relative bg-light border rounded ratio ratio-4x3 overflow-hidden mb-3 flex-grow-1">
								<div class="d-flex align-items-center justify-content-center p-3">
									<img src="<?php echo htmlspecialchars($product['image']); ?>"
										alt="<?php echo htmlspecialchars($product['name']); ?>"
										class="w-100 h-100 object-fit-contain" id="mainProductImg">
								</div>
								<span
									class="badge text-bg-dark position-absolute top-0 start-0 m-3 w-auto h-auto"><?php echo htmlspecialchars($product['badge']); ?></span>
							</div>

							<!-- 3 View Buttons -->
							<div class="row g-2 mt-auto" id="thumbnailRow">
								<div class="col-4">
									<button type="button" class="btn btn-primary w-100 mb-0 view-btn"
										data-mode="standard">Product View</button>
								</div>
								<div class="col-4">
									<button type="button" class="btn btn-light border w-100 mb-0 view-btn"
										data-mode="zoom">Close-Up</button>
								</div>
								<div class="col-4">
									<button type="button" class="btn btn-light border w-100 mb-0" data-bs-toggle="modal"
										data-bs-target="#imageLightboxModal">Full Screen</button>
								</div>
							</div>
						</div>

						<!-- RIGHT: Product Details -->
						<div class="col-md-7 d-flex flex-column">
							<!-- Product Title -->
							<h1 class="h3 mb-2"><?php echo htmlspecialchars($product['name']); ?> -
								<?php echo htmlspecialchars($product['sku']); ?>
							</h1>

							<!-- Model Code -->
							<p class="small mb-3"><span class="text-body-secondary">Model Code:</span> <span
									class="fw-semibold heading-color"><?php echo htmlspecialchars($product['sku']); ?></span>
							</p>

							<!-- Short Description -->
							<p class="mb-3"><?php echo htmlspecialchars($product['short']); ?></p>

							<!-- Available Colors -->
							<div class="border-top pt-3 mb-3">
								<h6 class="mb-2">Available Colors</h6>
								<div class="d-flex flex-wrap align-items-center gap-2" id="colorSwatches">
									<?php foreach ($activeColors as $idx => $color): ?>
										<button type="but	ton"
											class="btn btn-sm rounded p-0 swatch-btn <?php echo $idx === 0 ? 'border border-2 border-primary' : 'border'; ?>"
											data-color="<?php echo htmlspecialchars($color['name']); ?>"
											title="<?php echo htmlspecialchars($color['name']); ?>"
											aria-label="Select color <?php echo htmlspecialchars($color['name']); ?>"
											style="width: 30px; height: 30px; background-color: <?php echo htmlspecialchars($color['hex']); ?>;">
										</button>
									<?php endforeach; ?>
								</div>
							</div>

							<!-- Key Highlights -->
							<div class="border-top pt-3 mb-4">
								<h6 class="mb-2">Key Highlights</h6>
								<ul class="row list-unstyled g-2 mb-0">
									<?php foreach ($product['highlights'] as $h): ?>
										<li class="col-sm-6 d-flex align-items-start gap-2">
											<i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
											<span class="small"><?php echo htmlspecialchars($h); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>

							<!-- Primary CTAs -->
							<div class="d-flex flex-column flex-sm-row gap-2 mb-0">
								<button type="button" class="btn btn-danger mb-0 flex-fill" id="openQuoteBtn">
									<i class="bi bi-envelope me-2"></i>Request a Quote
								</button>
								<button type="button" class="btn btn-success mb-0 flex-fill" id="whatsappBtn" style="background-color: #25D366; border-color: #25D366;">
									<i class="bi bi-whatsapp me-2"></i>WhatsApp
								</button>
							</div>
						</div>

					</div>
				</div>
			</div>
		</section>
		<!-- =======================
Product Hero Card END -->

		<!-- =======================
Tabbed Details Section START -->
		<section class="pt-0 pb-5">
			<div class="container">
				<div class="card border overflow-hidden">
					<!-- Tabs nav -->
					<div class="card-header bg-transparent border-bottom pb-0 px-4 px-sm-5">
						<ul class="nav nav-tabs nav-bottom-line border-0 gap-3 gap-sm-4 flex-wrap"
							id="productDetailTabs" role="tablist">
							<li class="nav-item" role="presentation">
								<button class="nav-link active text-nowrap" id="desc-tab" data-bs-toggle="tab"
									data-bs-target="#tab-desc" type="button" role="tab" aria-controls="tab-desc"
									aria-selected="true">Full Description</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link text-nowrap" id="specs-tab" data-bs-toggle="tab"
									data-bs-target="#tab-specs" type="button" role="tab" aria-controls="tab-specs"
									aria-selected="false">Technical Specifications</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link text-nowrap" id="apps-tab" data-bs-toggle="tab"
									data-bs-target="#tab-apps" type="button" role="tab" aria-controls="tab-apps"
									aria-selected="false">Applications</button>
							</li>
						</ul>
					</div>

					<!-- Tabs content -->
					<div class="card-body p-4 p-sm-5">
						<div class="tab-content" id="productDetailTabsContent">
							<!-- Tab 1: Full Description -->
							<div class="tab-pane fade show active" id="tab-desc" role="tabpanel"
								aria-labelledby="desc-tab">
								<?php foreach ($product['fullDesc'] as $para): ?>
									<p><?php echo htmlspecialchars($para); ?></p>
								<?php endforeach; ?>

								<?php if (count($product['variants']) > 1): ?>
									<h6 class="mt-4 mb-3">Available Variants in this Category</h6>
									<ul class="list-group list-group-flush">
										<?php foreach ($product['variants'] as $variant): ?>
											<li class="list-group-item px-0"><i
													class="bi bi-check-circle-fill text-primary me-2"></i><?php echo htmlspecialchars($variant); ?>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>

							<!-- Tab 2: Technical Specifications -->
							<div class="tab-pane fade" id="tab-specs" role="tabpanel" aria-labelledby="specs-tab">
								<div class="table-responsive">
									<table class="table table-bordered table-striped mb-0">
										<tbody>
											<?php foreach ($product['specs'] as $spec): ?>
												<tr>
													<th scope="row" class="w-25"><?php echo htmlspecialchars($spec[0]); ?>
													</th>
													<td><?php echo htmlspecialchars($spec[1]); ?></td>
												</tr>
											<?php endforeach; ?>
											<tr>
												<th scope="row" class="w-25">Available Colors</th>
												<td><?php echo htmlspecialchars(implode(', ', array_column($activeColors, 'name'))); ?>
												</td>
											</tr>
											<tr>
												<th scope="row" class="w-25">Variants</th>
												<td><?php echo htmlspecialchars(implode(', ', $product['variants'])); ?>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>

							<!-- Tab 3: Applications -->
							<div class="tab-pane fade" id="tab-apps" role="tabpanel" aria-labelledby="apps-tab">
								<?php
								$appIcons = [
									'Logistics & Trucks' => 'bi-truck',
									'Bags & Containers'  => 'bi-box-seam',
									'Tankers & Dairy'    => 'bi-droplet',
									'Utility Meters'     => 'bi-speedometer2',
									'Fire & Safety'      => 'bi-fire',
								];
								?>
								<div class="row g-3">
									<?php foreach ($product['applications'] as $app): ?>
										<?php $iconClass = $appIcons[$app] ?? 'bi-check-lg'; ?>
										<div class="col-sm-6 col-lg-4">
											<div class="border rounded p-3 d-flex align-items-center gap-3 h-100">
												<div class="icon-lg bg-danger bg-opacity-10 text-danger rounded flex-shrink-0">
													<i class="bi <?php echo $iconClass; ?> fs-4"></i>
												</div>
												<h6 class="mb-0"><?php echo htmlspecialchars($app); ?></h6>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- =======================
Tabbed Details Section END -->

		<!-- =======================
Recommended Products START -->
		<section class="pt-0 pb-6">
			<div class="container">
				<div class="card border p-4 p-sm-5">
					<div class="d-sm-flex justify-content-between align-items-center mb-4">
						<div>
							<h4 class="mb-1">Recommended Products</h4>
							<p class="small mb-0">Click any product to view its complete specifications.</p>
						</div>
						<a href="pull-and-fasten-plastic-seals.php" class="btn btn-sm btn-link p-0 mt-2 mt-sm-0">View
							all products <i class="bi bi-arrow-right ms-1"></i></a>
					</div>

					<div class="row g-4">
						<?php foreach ($recommended as $rec): ?>
							<?php
							$recUrl = 'product-details.php?id=' . urlencode($rec['id']);
							?>
							<div class="col-sm-6 col-lg-4">
								<div class="card border h-100">
									<div class="card-header bg-light rounded m-2 p-2">
										<div class="ratio ratio-4x3 bg-white rounded overflow-hidden">
											<img src="<?php echo htmlspecialchars($rec['image']); ?>"
												class="w-100 h-100 object-fit-contain"
												alt="<?php echo htmlspecialchars($rec['name']); ?>">
										</div>
									</div>
									<div class="card-body pb-0">
										<p class="small text-primary fw-semibold mb-1">
											<?php echo htmlspecialchars($rec['sku']); ?>
										</p>
										<h6 class="card-title mb-2">
											<a href="<?php echo htmlspecialchars($recUrl); ?>"
												class="stretched-link"><?php echo htmlspecialchars($rec['name']); ?></a>
										</h6>
										<div class="d-flex align-items-center gap-1 mb-3">
											<span class="small text-body-secondary me-1">Colors:</span>
											<?php foreach ($rec['colors'] as $cKey):
												if (!isset($sunbirdColors[$cKey]))
													continue;
												$c = $sunbirdColors[$cKey]; ?>
												<span title="<?php echo htmlspecialchars($c['name']); ?>"
													class="rounded-1 border d-inline-block"
													style="width:14px;height:14px;background:<?php echo htmlspecialchars($c['hex']); ?>;"></span>
											<?php endforeach; ?>
										</div>
									</div>
									<div class="card-footer bg-transparent pt-0 border-0">
										<a href="<?php echo htmlspecialchars($recUrl); ?>"
											class="btn btn-sm btn-dark w-100 mb-0 z-index-2">View Product</a>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<!-- =======================
Recommended Products END -->

	</main>
	<!-- **************** MAIN CONTENT END **************** -->

	<!-- Sticky Mobile Quote Bar -->
	<div class="d-md-none fixed-bottom bg-body border-top p-3 d-flex align-items-center gap-3 z-index-9">
		<div class="flex-grow-1 overflow-hidden">
			<p class="small fw-bold text-primary mb-0 text-truncate"><?php echo htmlspecialchars($product['sku']); ?>
			</p>
			<p class="small mb-0 text-truncate" id="mobileBarColor">Color:
				<?php echo htmlspecialchars($firstColor['name']); ?>
			</p>
		</div>
		<button type="button" class="btn btn-danger btn-sm mb-0 flex-shrink-0" id="mobileQuoteBtn">Get Quote</button>
	</div>

	<!-- Full-Screen Image Modal -->
	<div class="modal fade" id="imageLightboxModal" tabindex="-1" aria-labelledby="imageLightboxModalLabel"
		aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="imageLightboxModalLabel">
						<?php echo htmlspecialchars($product['name']); ?>
					</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body text-center bg-light">
					<img src="<?php echo htmlspecialchars($product['image']); ?>"
						alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid rounded">
				</div>
			</div>
		</div>
	</div>

	<!-- Pre-filled Request a Quote Modal -->
	<div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<div>
						<h5 class="modal-title" id="quoteModalLabel">Request a Quote</h5>
						<p class="small mb-0">Product details are automatically pre-filled below.</p>
					</div>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<form id="quoteForm">
						<div class="mb-3">
							<label class="form-label" for="modalProduct">Selected Product &amp; Model</label>
							<input id="modalProduct" type="text" class="form-control bg-light"
								value="<?php echo htmlspecialchars($product['name'] . ' (' . $product['sku'] . ')'); ?>"
								readonly>
						</div>
						<div class="row g-3 mb-3">
							<div class="col-6">
								<label class="form-label" for="modalColor">Preferred Color</label>
								<input id="modalColor" type="text" class="form-control bg-light"
									value="<?php echo htmlspecialchars($firstColor['name']); ?>" readonly>
							</div>
							<div class="col-6">
								<label class="form-label" for="modalQty">Quantity (Est.)</label>
								<input id="modalQty" type="number" class="form-control" placeholder="e.g. 1000"
									required>
							</div>
						</div>
						<div class="mb-3">
							<label class="form-label" for="modalName">Your Name / Company</label>
							<input id="modalName" type="text" class="form-control"
								placeholder="Enter your name or company" required>
						</div>
						<div class="mb-3">
							<label class="form-label" for="modalContact">Email or Phone Number</label>
							<input id="modalContact" type="text" class="form-control"
								placeholder="you@company.com / +91..." required>
						</div>
						<button type="submit" class="btn btn-primary w-100 mb-0">Submit Inquiry</button>
					</form>

					<div class="alert alert-success text-center mb-0 d-none" id="quoteSuccess" role="alert">
						<h6 class="mb-1">Inquiry Sent (Demo)</h6>
						<p class="small mb-0">We received your request for
							<?php echo htmlspecialchars($product['name']); ?>.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Toast Notification -->
	<div class="toast-container position-fixed bottom-0 end-0 p-3 z-index-9">
		<div id="appToast" class="toast align-items-center text-bg-dark border-0" role="status" aria-live="polite"
			aria-atomic="true">
			<div class="d-flex">
				<div class="toast-body small" id="toastMessage"></div>
				<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
					aria-label="Close"></button>
			</div>
		</div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const productName = <?php echo json_encode($product['name']); ?>;
			const productSku = <?php echo json_encode($product['sku']); ?>;
			let selectedColor = <?php echo json_encode($firstColor['name']); ?>;

			const toastEl = document.getElementById('appToast');
			const bsToast = new bootstrap.Toast(toastEl, { delay: 2400 });
			const quoteModalEl = document.getElementById('quoteModal');
			const bsQuoteModal = new bootstrap.Modal(quoteModalEl);

			function showToast(msg) {
				document.getElementById('toastMessage').textContent = msg;
				bsToast.show();
			}

			// View switcher (Standard / Close-Up zoom)
			const mainImg = document.getElementById('mainProductImg');
			document.querySelectorAll('.view-btn').forEach(btn => {
				btn.addEventListener('click', function () {
					document.querySelectorAll('.view-btn').forEach(b => {
						b.classList.remove('btn-primary');
						b.classList.add('btn-light', 'border');
					});
					this.classList.add('btn-primary');
					this.classList.remove('btn-light', 'border');

					if (this.dataset.mode === 'zoom') {
						mainImg.style.transform = 'scale(1.35)';
						mainImg.style.transition = 'transform 0.25s ease';
					} else {
						mainImg.style.transform = 'scale(1)';
						mainImg.style.transition = 'transform 0.25s ease';
					}
				});
			});

			// Color swatch selector
			document.querySelectorAll('.swatch-btn').forEach(btn => {
				btn.addEventListener('click', function () {
					selectedColor = this.dataset.color;
					document.querySelectorAll('.swatch-btn').forEach(b => {
						b.classList.remove('border-2', 'border-primary');
					});
					this.classList.add('border-2', 'border-primary');
					document.getElementById('mobileBarColor').textContent = 'Color: ' + selectedColor;
					document.getElementById('modalColor').value = selectedColor;
				});
			});

			// Quote modal
			function openQuoteModal() {
				document.getElementById('modalColor').value = selectedColor;
				document.getElementById('quoteSuccess').classList.add('d-none');
				document.getElementById('quoteForm').classList.remove('d-none');
				bsQuoteModal.show();
			}

			document.getElementById('openQuoteBtn').addEventListener('click', openQuoteModal);
			document.getElementById('mobileQuoteBtn').addEventListener('click', openQuoteModal);
			document.getElementById('whatsappBtn').addEventListener('click', function () {
				const msg = encodeURIComponent('Hi, I would like a quote for ' + productName + ' (' + productSku + ') - Color: ' + selectedColor + '.');
				window.open('https://wa.me/918045479425?text=' + msg, '_blank');
			});

			document.getElementById('quoteForm').addEventListener('submit', function (e) {
				e.preventDefault();
				this.classList.add('d-none');
				document.getElementById('quoteSuccess').classList.remove('d-none');
				const form = this;
				setTimeout(() => {
					bsQuoteModal.hide();
					form.reset();
				}, 1800);
			});
		});
	</script>

	<?php include 'include/footer.php'; ?>