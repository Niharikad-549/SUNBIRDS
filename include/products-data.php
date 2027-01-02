<?php
$sunbirdColors = [
	'red'    => ['name' => 'Red',    'hex' => '#dc3545', 'border' => false],
	'blue'   => ['name' => 'Blue',   'hex' => '#0d6efd', 'border' => false],
	'yellow' => ['name' => 'Yellow', 'hex' => '#ffc107', 'border' => false],
	'green'  => ['name' => 'Green',  'hex' => '#198754', 'border' => false],
	'white'  => ['name' => 'White',  'hex' => '#f8f9fa', 'border' => true],
	'black'  => ['name' => 'Black',  'hex' => '#212529', 'border' => false],
	'orange' => ['name' => 'Orange', 'hex' => '#fd7e14', 'border' => false],
];

$products = [
	[
		'id' => 'plastic-security-seal',
		'sku' => 'SB-PSS-01',
		'name' => 'Plastic Security Seal',
		'group' => 'Security Seals',
		'badge' => 'Popular',
		'material' => 'High-Density Thermoplastic',
		'applications' => ['Logistics & Trucks', 'Tankers & Dairy', 'Fire & Safety'],
		'image' => 'assets/images/products/plastic-security-seal.jpg',
		'featured' => true,
		'short' => 'Tamper-evident pull and fasten security seals engineered for military, truck, tanker, and fire extinguisher protection.',
		'fullDesc' => [
			'Sunbird Plastic Security Seals are single-use tamper-evident locks manufactured at our ISO 9001 certified plant in GIDC, Killa Pardi, Valsad. Designed to prevent pilferage and adulteration, every seal shows clear, irreversible evidence if tampered with.',
			'Available in 9 specialized variants covering military equipment, truck doors, liquid tankers, fire extinguishers, and high-security cargo applications, with options for custom logo marking and sequential numbering.'
		],
		'highlights' => [
			'Tamper-evident single-use locking head',
			'9 variants for diverse security needs',
			'Custom logo & sequential numbering',
			'Bulk factory-direct supply from Valsad'
		],
		'colors' => ['red', 'blue', 'yellow', 'green', 'white'],
		'variants' => [
			'Pull and Fasten S-1 Seals',
			'Pull & Fasten S-2 Seal',
			'Pull & Fasten S-3',
			'Military Security Seals',
			'Truck Security Seals',
			'Tanker Security Seals',
			'Fire Extinguisher Security Seals',
			'Plastic Security Wire Seals',
			'High Security Plastic Seals'
		],
		'specs' => [
			['Model Code', 'SB-PSS-01'],
			['Category', 'Security Seals'],
			['Material', 'High-Density Thermoplastic'],
			['Locking Mechanism', 'Tamper-evident one-way pull & fasten'],
			['Printing Options', 'Custom Logo, Sequential Numbering, Barcode'],
			['Packaging & Supply', 'Bulk packs available for domestic & export orders']
		],
		'faqs' => [
			['q' => 'Can we print our company logo and serial numbers?', 'a' => 'Yes, all Sunbird plastic security seals support custom logo embossing/printing and unique sequential numbering.'],
			['q' => 'Are these seals reusable?', 'a' => 'No, they are single-use tamper-evident seals that must be cut to remove.']
		]
	],
	[
		'id' => 'transparent-seal',
		'sku' => 'SB-TRS-02',
		'name' => 'Transparent Seal',
		'group' => 'Pull & Fasten',
		'badge' => 'Transparent',
		'material' => 'Polycarbonate (PC)',
		'applications' => ['Bags & Containers', 'Utility Meters'],
		'image' => 'assets/images/products/transparent-seal.jpg',
		'featured' => false,
		'short' => 'Durable, lightweight transparent locking seals allowing quick visual inspection of the internal locking mechanism.',
		'fullDesc' => [
			'Sunbird Transparent Seals are manufactured from clear, high-strength polycarbonate so inspectors can immediately verify the integrity of the internal locking insert without touching or damaging the seal.',
			'Ideal for utility meters, bags, valves, and export consignments requiring both durability and instant visual verification of tampering.'
		],
		'highlights' => [
			'Clear body for instant visual inspection',
			'High durability & lightweight construction',
			'Strong resistance against tampering attempts',
			'Available in R-6 and Big Polycarbonate sizes'
		],
		'colors' => ['white', 'red', 'blue', 'yellow'],
		'variants' => [
			'Pull & Fasten-R-6',
			'Polycarbonate Seal-Big'
		],
		'specs' => [
			['Model Code', 'SB-TRS-02'],
			['Category', 'Pull & Fasten'],
			['Material', 'Polycarbonate (PC)'],
			['Visibility', 'Transparent body for internal lock check'],
			['Printing Options', 'Sequential Numbering & Custom Marking'],
			['Supply', 'Bulk order supply with fast dispatch']
		],
		'faqs' => [
			['q' => 'Why choose a transparent polycarbonate seal?', 'a' => 'The clear housing makes any attempt to pick, glue, or force open the locking mechanism immediately visible.'],
			['q' => 'Which variants are available?', 'a' => 'Pull & Fasten-R-6 and Polycarbonate Seal-Big.']
		]
	],
	[
		'id' => 'meter-seals',
		'sku' => 'SB-MTR-03',
		'name' => 'Meter Seals',
		'group' => 'Meter Seals',
		'badge' => 'Utility Grade',
		'material' => 'Polycarbonate (PC)',
		'applications' => ['Utility Meters'],
		'image' => 'assets/images/products/meter-seals.jpg',
		'featured' => true,
		'short' => 'Designed to secure electricity, gas, and water meters from tampering. Available in multiple sizes and color options.',
		'fullDesc' => [
			'Sunbird Meter Seals are engineered specifically for power distribution boards, electric meters, water meters, and gas meters to deter unauthorized access and energy theft.',
			'Available across 6 specialized designs including polycarbonate energy meter seals, transparent polycarbonate seals, and flat plastic strip seals in multiple color options.'
		],
		'highlights' => [
			'Purpose-built for electric, water & gas meters',
			'6 variants including transparent polycarbonate',
			'Weather-resistant & long-lasting body',
			'Available in multiple sizes and color options'
		],
		'colors' => ['red', 'blue', 'yellow', 'green', 'white'],
		'variants' => [
			'Flat Plastic Strip Seals',
			'Electric Meter Seals',
			'Plastic Meter Seal',
			'Water Meter Seals',
			'Polycarbonate Energy Meter Seal',
			'Transparent Polycarbonate Seals'
		],
		'specs' => [
			['Model Code', 'SB-MTR-03'],
			['Category', 'Meter Seals'],
			['Material', 'Polycarbonate (PC) / Plastic'],
			['Applications', 'Electricity, Water & Gas Meters'],
			['Printing Options', 'Serial Numbering, Utility Name & Logo'],
			['Customization', 'Multiple sizes & color codes available']
		],
		'faqs' => [
			['q' => 'Do these work for outdoor electric and water meters?', 'a' => 'Yes, the polycarbonate and thermoplastic bodies are suitable for standard indoor and outdoor meter installations.'],
			['q' => 'Can utilities request custom color coding?', 'a' => 'Yes, multiple colors are available for bulk orders.']
		]
	],
	[
		'id' => 'hand-press-seal',
		'sku' => 'SB-HPS-04',
		'name' => 'Hand Press Seal',
		'group' => 'Pull & Fasten',
		'badge' => 'Pull & Fasten',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Bags & Containers', 'Logistics & Trucks'],
		'image' => 'assets/images/products/hand-press-seal.jpg',
		'featured' => false,
		'short' => 'Lightweight and high-tensile plastic pull seals with strong anti-tampering properties to keep goods safe during transit.',
		'fullDesc' => [
			'Sunbird Hand Press Seals combine light weight with reliable tensile strength, making them easy to apply by hand without special sealing tools.',
			'Their anti-tampering locking mechanism protects courier bags, storage drums, containers, and transit consignments from unauthorized opening.'
		],
		'highlights' => [
			'Tool-free manual hand-press application',
			'Lightweight with strong tensile grip',
			'Clear tamper evidence on forced removal',
			'Suitable for bulk transit and packaging'
		],
		'colors' => ['red', 'blue', 'yellow', 'green'],
		'variants' => [
			'Plastic Pull & Fasten Seals',
			'Plastic Pull Seal'
		],
		'specs' => [
			['Model Code', 'SB-HPS-04'],
			['Category', 'Pull & Fasten'],
			['Material', 'Polypropylene (PP)'],
			['Operation', 'Manual hand-press locking'],
			['Printing Options', 'Sequential Numbering & Custom Text'],
			['Supply', 'Factory-direct bulk cartons']
		],
		'faqs' => [
			['q' => 'Are any sealing pliers required?', 'a' => 'No, these seals lock quickly by hand without any crimping tool.'],
			['q' => 'Can I order samples before bulk purchase?', 'a' => 'Yes, request a quote with your requirements and our Valsad team will assist you.']
		]
	],
	[
		'id' => 'plastic-security-seals',
		'sku' => 'SB-PSS-05',
		'name' => 'Plastic Security Seals',
		'group' => 'Security Seals',
		'badge' => 'Anti-Tamper',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Bags & Containers', 'Logistics & Trucks'],
		'image' => 'assets/images/products/plastic-security-seals.jpg',
		'featured' => false,
		'short' => 'Wide range of commercial anti-tamper plastic security seal locks to protect shipments from theft and unauthorized access.',
		'fullDesc' => [
			'Designed for everyday commercial and industrial security, this range includes both standard opaque and transparent plastic security seals.',
			'They provide dependable single-use protection against theft, substitution, and tampering during storage, warehousing, and transport.'
		],
		'highlights' => [
			'Available in transparent & opaque variants',
			'Fast, reliable single-use locking',
			'Ideal for commercial bags & cargo doors',
			'Color-coding options for easy tracking'
		],
		'colors' => ['red', 'blue', 'yellow', 'green', 'white'],
		'variants' => [
			'Plastic Transparent Security Seals',
			'Plastic Security Seals'
		],
		'specs' => [
			['Model Code', 'SB-PSS-05'],
			['Category', 'Security Seals'],
			['Material', 'Polypropylene (PP)'],
			['Type', 'Commercial Anti-Tamper Security Lock'],
			['Printing Options', 'Logo, Text & Serial Numbering'],
			['Export Ready', 'Yes, supplied across India & overseas']
		],
		'faqs' => [
			['q' => 'What is the difference between transparent and opaque variants?', 'a' => 'Transparent seals allow visual verification of the internal locking teeth, while opaque seals offer strong color-coding visibility.'],
			['q' => 'Do you supply overseas?', 'a' => 'Yes, Sunbird exports to the Gulf, Middle East, and Africa.']
		]
	],
	[
		'id' => 'milk-can-plastic-seal',
		'sku' => 'SB-MCS-06',
		'name' => 'Milk Can Plastic Seal',
		'group' => 'Hand Press & Milk Can',
		'badge' => 'Dairy Grade',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Tankers & Dairy'],
		'image' => 'assets/images/products/milk-can-plastic-seal.jpg',
		'featured' => false,
		'short' => 'Flexible, high-tensile locking seals used in dairy plants to secure milk cans for safe, tamper-free transportation.',
		'fullDesc' => [
			'Sunbird Milk Can Plastic Seals are widely used by dairy plants and milk cooperatives to prevent adulteration and pilferage during collection and transit.',
			'Their flexible, high-tensile design secures milk can lids firmly while remaining simple to apply at collection centers.'
		],
		'highlights' => [
			'Designed specifically for dairy milk cans',
			'Prevents adulteration & milk pilferage',
			'Flexible yet high-tensile locking strap',
			'Fast bulk supply for dairy cooperatives'
		],
		'colors' => ['white', 'blue', 'red', 'yellow', 'green'],
		'variants' => [
			'Milk Can Plastic Seal'
		],
		'specs' => [
			['Model Code', 'SB-MCS-06'],
			['Category', 'Hand Press & Milk Can'],
			['Material', 'Polypropylene (PP)'],
			['Primary Use', 'Dairy Plants & Milk Can Lids'],
			['Customization', 'Dairy Name, Logo & Numbering'],
			['Tamper Evidence', 'Single-use breakaway lock']
		],
		'faqs' => [
			['q' => 'Can dairies order custom colored seals per route?', 'a' => 'Yes, multiple color options help differentiate routes, shifts, or collection centers.'],
			['q' => 'Is this seal single-use?', 'a' => 'Yes, once locked it cannot be reopened without visible damage.']
		]
	],
	[
		'id' => 'hand-press-seals',
		'sku' => 'SB-HPS-07',
		'name' => 'Hand Press Seals',
		'group' => 'Hand Press & Milk Can',
		'badge' => 'Heavy Duty',
		'material' => 'High-Density Thermoplastic',
		'applications' => ['Tankers & Dairy', 'Bags & Containers'],
		'image' => 'assets/images/products/hand-press-seals.jpg',
		'featured' => false,
		'short' => 'Compact, sturdy hand press seals molded from polypropylene and PVC for an excellent strength-to-weight ratio.',
		'fullDesc' => [
			'Molded from high-density thermoplastic materials such as polypropylene and polyvinyl chloride, Sunbird Hand Press Seals deliver a strong strength-to-weight ratio in a compact form factor.',
			'This category includes the 0.5mm Plastic Tanker Seal and standard Hand Press Seals suitable for valves, tankers, drums, and storage containers.'
		],
		'highlights' => [
			'High strength-to-weight thermoplastic body',
			'Includes 0.5mm Plastic Tanker Seal variant',
			'Compact, sturdy snap-lock profile',
			'Resistant to everyday transit wear'
		],
		'colors' => ['red', 'blue', 'yellow', 'black'],
		'variants' => [
			'0.5mm Plastic Tanker Seal',
			'Hand Press Seals'
		],
		'specs' => [
			['Model Code', 'SB-HPS-07'],
			['Category', 'Hand Press & Milk Can'],
			['Material', 'High-Density Thermoplastic (PP / PVC)'],
			['Variants', '0.5mm Plastic Tanker Seal, Hand Press Seals'],
			['Printing Options', 'Custom Marking & Serial Numbers'],
			['Supply', 'Bulk manufacturing & export']
		],
		'faqs' => [
			['q' => 'Where is the 0.5mm Plastic Tanker Seal used?', 'a' => 'It is commonly applied to liquid tankers, drums, and container valves requiring compact tamper evidence.'],
			['q' => 'What materials are used?', 'a' => 'High-density thermoplastics such as polypropylene and PVC.']
		]
	],
	[
		'id' => 'tanker-seal',
		'sku' => 'SB-TKS-08',
		'name' => 'Tanker Seal',
		'group' => 'Tanker & Transport',
		'badge' => 'Popular',
		'material' => 'High-Density Thermoplastic',
		'applications' => ['Tankers & Dairy', 'Logistics & Trucks'],
		'image' => 'assets/images/products/tanker-seal.jpg',
		'featured' => true,
		'short' => 'Tamper-proof tanker seal locks manufactured in Gujarat in multiple shapes and sizes to safeguard liquid cargo valves and lids.',
		'fullDesc' => [
			'Sunbird Seals & Plastics Pvt. Ltd. manufactures a reliable range of Tanker Seals engineered to protect fuel, chemical, edible oil, and milk tankers from adulteration and theft.',
			'Available in multiple shapes and sizes as per customer requirements, with clear serial numbering for strict dispatch-to-delivery reconciliation.'
		],
		'highlights' => [
			'Built for fuel, chemical & dairy tankers',
			'Multiple shapes & sizes available',
			'Clear tamper evidence on valves & domes',
			'Custom serial numbering for reconciliation'
		],
		'colors' => ['red', 'blue', 'yellow', 'orange'],
		'variants' => [
			'Tanker Seal'
		],
		'specs' => [
			['Model Code', 'SB-TKS-08'],
			['Category', 'Tanker & Transport'],
			['Material', 'High-Density Thermoplastic'],
			['Applications', 'Tanker Valves, Dome Lids, Outlet Pipes'],
			['Printing Options', 'Company Logo & Sequential Numbering'],
			['Origin', 'Made in Valsad, Gujarat, India']
		],
		'faqs' => [
			['q' => 'Can tanker seals be customized by size or shape?', 'a' => 'Yes, multiple shapes and sizes are available depending on your tanker valve or lid fitting.'],
			['q' => 'Are they suitable for export tankers?', 'a' => 'Yes, widely supplied across India as well as Gulf, Middle East, and Africa markets.']
		]
	],
	[
		'id' => 'truck-tarpaulin-seals',
		'sku' => 'SB-TTS-09',
		'name' => 'Truck Tarpaulin Seals',
		'group' => 'Tanker & Transport',
		'badge' => 'Transport',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Logistics & Trucks'],
		'image' => 'assets/images/products/truck-tarpaulin-seals.jpg',
		'featured' => false,
		'short' => 'Compact sealing solutions designed to lock tarpaulin sheets securely over rear truck carriages. Available for bulk orders.',
		'fullDesc' => [
			'Truck Tarpaulin Seals are compact locking seals specifically built to secure the plastic or canvas tarpaulin sheets wrapped over rear truck carriages.',
			'They deter en-route pilferage on highways and make dispatch verification fast and straightforward at warehouses and checkpoints.'
		],
		'highlights' => [
			'Made for rear truck tarpaulin sheets',
			'Compact, easy-to-carry bulk format',
			'Quick checkpoint inspection & verification',
			'Cost-effective pricing for fleet operators'
		],
		'colors' => ['red', 'blue', 'yellow', 'green'],
		'variants' => [
			'Truck Tarpaulin Seals'
		],
		'specs' => [
			['Model Code', 'SB-TTS-09'],
			['Category', 'Tanker & Transport'],
			['Material', 'Polypropylene (PP)'],
			['Primary Use', 'Truck Tarpaulin & Rear Carriages'],
			['Printing Options', 'Sequential Numbering & Fleet Name'],
			['Order Type', 'Bulk supply available']
		],
		'faqs' => [
			['q' => 'How are Truck Tarpaulin Seals used?', 'a' => 'They lock the tarpaulin fastening cords/eyelets together so the cover cannot be lifted without breaking the seal.'],
			['q' => 'Can fleet operators get sequential numbering?', 'a' => 'Yes, sequential numbering is available on bulk orders.']
		]
	],
	[
		'id' => 'plastic-bolt-seal',
		'sku' => 'SB-PBS-10',
		'name' => 'Plastic Bolt Seal',
		'group' => 'Tanker & Transport',
		'badge' => 'Bolt Lock',
		'material' => 'High-Density Thermoplastic',
		'applications' => ['Logistics & Trucks', 'Bags & Containers'],
		'image' => 'assets/images/products/plastic-bolt-seal.jpg',
		'featured' => false,
		'short' => 'Heavy-duty tamper-proof plastic bolt seals available in various sizes and colors for containers, trailers, and cargo doors.',
		'fullDesc' => [
			'Sunbird Plastic Bolt Seals offer heavy-duty tamper-proof locking for shipping containers, truck trailers, cargo doors, and high-value transit shipments.',
			'Manufactured in various sizes and bright colors so security personnel can spot properly locked and numbered seals at a glance.'
		],
		'highlights' => [
			'Heavy-duty bolt-style locking structure',
			'Bright color options for high visibility',
			'Ideal for containers, trailers & cargo doors',
			'Custom size & marking options available'
		],
		'colors' => ['red', 'yellow', 'blue', 'white', 'orange'],
		'variants' => [
			'Plastic Bolt Seal'
		],
		'specs' => [
			['Model Code', 'SB-PBS-10'],
			['Category', 'Tanker & Transport'],
			['Material', 'High-Density Thermoplastic'],
			['Applications', 'Containers, Trailers, Cargo Doors'],
			['Printing Options', 'Laser / Embossed Numbering & Logo'],
			['Supply', 'Domestic & export bulk supply']
		],
		'faqs' => [
			['q' => 'What sizes and colors are available?', 'a' => 'Multiple sizes and color options are manufactured based on customer order requirements.'],
			['q' => 'Are these single-use?', 'a' => 'Yes, bolt seals are single-use tamper-evident locks.']
		]
	],
	[
		'id' => 'plastic-strap-seals',
		'sku' => 'SB-STS-11',
		'name' => 'Plastic Strap Seals',
		'group' => 'Straps, Ties & Strips',
		'badge' => 'Strap Seal',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Bags & Containers', 'Logistics & Trucks'],
		'image' => 'assets/images/products/plastic-strap-seals.jpg',
		'featured' => false,
		'short' => 'Strong, single-use plastic strap seals built for bundling, bagging, warehousing, and everyday transit security.',
		'fullDesc' => [
			'Sunbird Plastic Strap Seals provide a versatile, economical way to secure bags, tote boxes, drums, and bundled cargo across logistics and warehousing.',
			'Easy to apply manually with strong pull-tight retention, they deliver immediate visual proof if disturbed.'
		],
		'highlights' => [
			'Flexible single-use locking strap',
			'Ideal for bags, totes & warehousing',
			'Fast manual application without tools',
			'Available in multiple color options'
		],
		'colors' => ['blue', 'red', 'yellow', 'green', 'white'],
		'variants' => [
			'Plastic Strap Seals'
		],
		'specs' => [
			['Model Code', 'SB-STS-11'],
			['Category', 'Straps, Ties & Strips'],
			['Material', 'Polypropylene (PP)'],
			['Locking Style', 'Single-use pull-tight strap'],
			['Printing Options', 'Serial Numbering & Custom Text'],
			['Supply', 'Bulk packs']
		],
		'faqs' => [
			['q' => 'What applications are Strap Seals best suited for?', 'a' => 'Courier bags, warehouse totes, drums, bundling, and general transit security.'],
			['q' => 'Can we mix colors in a bulk quote?', 'a' => 'Yes, let us know your required colors in the quote form.']
		]
	],
	[
		'id' => 'plastic-tie-tags',
		'sku' => 'SB-PTT-12',
		'name' => 'Plastic Tie Tags',
		'group' => 'Straps, Ties & Strips',
		'badge' => 'ID & Seal',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Bags & Containers', 'Fire & Safety'],
		'image' => 'assets/images/products/plastic-tie-tags.jpg',
		'featured' => false,
		'short' => 'Easy-to-apply plastic tie tags for clear identification, sealing, and tracking of bags, drums, and equipment.',
		'fullDesc' => [
			'Sunbird Plastic Tie Tags combine tamper-evident tying with a clear identification tag surface for marking batch numbers, inspection dates, or routing codes.',
			'Widely used on industrial sacks, chemical drums, valves, fire safety equipment, and warehouse bins.'
		],
		'highlights' => [
			'Combined tying & labeling surface',
			'Clear area for tracking & inspection marks',
			'Simple, rapid manual application',
			'Suitable for bags, drums & safety gear'
		],
		'colors' => ['yellow', 'red', 'blue', 'green', 'white'],
		'variants' => [
			'Plastic Tie Tags'
		],
		'specs' => [
			['Model Code', 'SB-PTT-12'],
			['Category', 'Straps, Ties & Strips'],
			['Material', 'Polypropylene (PP)'],
			['Features', 'Built-in tag plate for identification'],
			['Printing Options', 'Custom Logo, Text & Numbering'],
			['Supply', 'Bulk factory supply']
		],
		'faqs' => [
			['q' => 'Can we write on the tag area?', 'a' => 'Yes, permanent markers work on the tag surface, and pre-printed sequential numbering is also available.'],
			['q' => 'Are these suitable for safety equipment?', 'a' => 'Yes, commonly used for fire extinguishers, valves, and inspection tagging.']
		]
	],
	[
		'id' => 'plastic-cable-ties',
		'sku' => 'SB-PCT-13',
		'name' => 'Plastic Cable Ties',
		'group' => 'Straps, Ties & Strips',
		'badge' => 'Multi-Use',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Bags & Containers', 'Logistics & Trucks'],
		'image' => 'assets/images/products/plastic-cable-ties.jpg',
		'featured' => false,
		'short' => 'Flexible plastic cable ties for fast bundling, packaging, and industrial security across logistics and manufacturing.',
		'fullDesc' => [
			'Sunbird Plastic Cable Ties are durable, flexible fasteners used across logistics, packaging, electrical bundling, and manufacturing operations.',
			'Available in multiple colors and bulk quantities to support high-volume industrial packing lines.'
		],
		'highlights' => [
			'Flexible, strong single-use fastening',
			'Quick application for high-volume packing',
			'Useful for bundling, bagging & transit',
			'Color options for easy sorting'
		],
		'colors' => ['white', 'black', 'red', 'blue', 'yellow'],
		'variants' => [
			'Plastic Cable Ties'
		],
		'specs' => [
			['Model Code', 'SB-PCT-13'],
			['Category', 'Straps, Ties & Strips'],
			['Material', 'Polypropylene (PP)'],
			['Applications', 'Bundling, Packaging & Logistics'],
			['Color Options', 'White, Black, Red, Blue, Yellow'],
			['Supply', 'Bulk cartons']
		],
		'faqs' => [
			['q' => 'Can cable ties be supplied in multiple colors?', 'a' => 'Yes, color-coded cable ties are available for sorting and identification.'],
			['q' => 'Are bulk discounts available?', 'a' => 'Yes, submit your estimated quantity via the Quote button for factory pricing.']
		]
	],
	[
		'id' => 'plastic-strip-seals',
		'sku' => 'SB-SPS-14',
		'name' => 'Plastic Strip Seals',
		'group' => 'Straps, Ties & Strips',
		'badge' => 'Strip Seal',
		'material' => 'Polypropylene (PP)',
		'applications' => ['Utility Meters', 'Tankers & Dairy', 'Bags & Containers'],
		'image' => 'assets/images/products/plastic-strip-seals.jpg',
		'featured' => false,
		'short' => 'Flat, tamper-evident plastic strip seals suited for utility meters, drums, valves, and distribution shipments.',
		'fullDesc' => [
			'Sunbird Plastic Strip Seals feature a flat, low-profile strip design suited for sealing utility meters, drums, valves, bags, and distribution crates.',
			'They provide dependable single-use tamper evidence with clean printing space for company identification and serial numbers.'
		],
		'highlights' => [
			'Flat, low-profile strip design',
			'Fits meters, drums, valves & bags',
			'Clear single-use tamper evidence',
			'Custom printing & numbering options'
		],
		'colors' => ['red', 'blue', 'yellow', 'green', 'white'],
		'variants' => [
			'Plastic Strip Seals'
		],
		'specs' => [
			['Model Code', 'SB-SPS-14'],
			['Category', 'Straps, Ties & Strips'],
			['Material', 'Polypropylene (PP)'],
			['Applications', 'Meters, Drums, Valves & Distribution'],
			['Printing Options', 'Logo & Sequential Numbering'],
			['Supply', 'Bulk factory supply']
		],
		'faqs' => [
			['q' => 'Where are Plastic Strip Seals commonly used?', 'a' => 'Utility meters, liquid drums, valves, tankers, and distribution shipments.'],
			['q' => 'How can I request a sample or price list?', 'a' => 'Click Request a Quote or call our Valsad factory on 08045479425.']
		]
	]
];

function findSunbirdProductById($products, $id) {
	foreach ($products as $product) {
		if ($product['id'] === $id) {
			return $product;
		}
	}
	return $products[0];
}
