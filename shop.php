<?php
session_start();
$pageTitle = "Shop";
$added = isset($_GET['added']);
$autocat = in_array($_GET['cat'] ?? '', ['outfit','bag','accessory']) ? $_GET['cat'] : '';

// Cache-busting: append file mtime so browsers reload replaced images
function imgv($path) {
    $full = __DIR__ . '/' . rawurldecode($path);
    return $path . '?v=' . (file_exists($full) ? filemtime($full) : 1);
}

// ── ALL PRODUCTS ──
$allProducts = [
    // OUTFITS
    ['name'=>'Pink Ruffle Mini Dress',             'key'=>'Pink Ruffle Mini Dress (Outfit)',             'cat'=>'outfit', 'tag'=>'Outfit', 'price'=>120.00,  'img'=>'assets/model%20a.png',   'outfit_type'=>'single'],
    ['name'=>'Light Blue Shirt & Skirt Set',       'key'=>'Light Blue Shirt & Skirt Set (Outfit)',       'cat'=>'outfit', 'tag'=>'Outfit', 'price'=>165.00,  'img'=>'assets/B%20model%20.png', 'outfit_type'=>'set',
        'top'    => ['name'=>'Light Blue Oxford Shirt',    'key'=>'Light Blue Oxford Shirt (Top)',    'price'=>75.00, 'img'=>'assets/b%20shirt%20.png'],
        'bottom' => ['name'=>'Grey Pleated Skirt',         'key'=>'Grey Pleated Skirt (Bottom)',      'price'=>90.00, 'img'=>'assets/b%20skirt.png']],
    ['name'=>'Black Puff Sleeve & Ruffle Skirt Set','key'=>'Black Puff Sleeve & Ruffle Skirt Set (Outfit)','cat'=>'outfit', 'tag'=>'Outfit', 'price'=>170.00,  'img'=>'assets/model%20c.png', 'outfit_type'=>'set',
        'top'    => ['name'=>'Black Puff Sleeve Top',      'key'=>'Black Puff Sleeve Top (Top)',      'price'=>88.00, 'img'=>'assets/c%20shirt.png'],
        'bottom' => ['name'=>'White Ruffle Layered Skirt', 'key'=>'White Ruffle Layered Skirt (Bottom)', 'price'=>82.00, 'img'=>'assets/c%20skirt.png']],
    ['name'=>'Pink Bow Mini Dress',                'key'=>'Pink Bow Mini Dress (Outfit)',                'cat'=>'outfit', 'tag'=>'Outfit', 'price'=>200.00,  'img'=>'assets/model%20d%20.png', 'outfit_type'=>'single'],
    ['name'=>'Striped Polo & Cargo Set',           'key'=>'Striped Polo & Cargo Set (Outfit)',           'cat'=>'outfit', 'tag'=>'Outfit', 'price'=>188.00,  'img'=>'assets/model%20e.png',   'outfit_type'=>'set',
        'top'    => ['name'=>'Striped Polo Top',           'key'=>'Striped Polo Top (Top)',           'price'=>88.00, 'img'=>'assets/e%20shirt%20.png'],
        'bottom' => ['name'=>'Cargo Mini Skirt',           'key'=>'Cargo Mini Skirt (Bottom)',        'price'=>100.00, 'img'=>'assets/skirt%20e%20.png']],
    ['name'=>'Cream Tweed & Bubble Skirt Set',     'key'=>'Cream Tweed & Bubble Skirt Set (Outfit)',     'cat'=>'outfit', 'tag'=>'Outfit', 'price'=>220.00, 'img'=>'assets/model%20f.png',   'outfit_type'=>'set',
        'top'    => ['name'=>'Cream Tweed Jacket',         'key'=>'Cream Tweed Jacket (Top)',         'price'=>128.00, 'img'=>'assets/f%20shirt.png'],
        'bottom' => ['name'=>'Cream Bubble Skirt',         'key'=>'Cream Bubble Skirt (Bottom)',      'price'=>92.00, 'img'=>'assets/skirt%20f.png']],
    // BAGS
    ['name'=>'Miussy Handbag',              'key'=>'Miussy Handbag (Bag)',                 'cat'=>'bag',       'tag'=>'Bag',       'price'=>350.00,  'img'=>'assets/bag%20a.png',  'img2'=>'assets/bag%20model%20a2.png'],
    ['name'=>'Bloom Tote Bag',              'key'=>'Bloom Tote Bag (Bag)',                 'cat'=>'bag',       'tag'=>'Bag',       'price'=>255.00,  'img'=>'assets/bag%20b.png',  'img2'=>'assets/bag%20model%20b%202.png'],
    ['name'=>'Straw Whity Bag',             'key'=>'Straw Whity Bag (Bag)',                'cat'=>'bag',       'tag'=>'Bag',       'price'=>356.00,  'img'=>'assets/bag%20c.png',  'img2'=>'assets/c%20model%20bag%202.png', 'img2pos'=>'center 60%'],
    ['name'=>'Floral Handbag',              'key'=>'Floral Handbag (Bag)',                 'cat'=>'bag',       'tag'=>'Bag',       'price'=>560.00,  'img'=>'assets/bag%20d.png',  'img2'=>'assets/model%20bag%20d%202%20.png'],
    ['name'=>'Chain Strap Mini Bag',        'key'=>'Chain Strap Mini Bag (Bag)',           'cat'=>'bag',       'tag'=>'Bag',       'price'=>666.00,  'img'=>'assets/bag%20e.png',  'img2'=>'assets/e%20bag%20model%20close%20up.png'],
    ['name'=>'Embroidered Flap Bag',        'key'=>'Embroidered Flap Bag (Bag)',           'cat'=>'bag',       'tag'=>'Bag',       'price'=>458.00,  'img'=>'assets/bag%20f.png',  'img2'=>'assets/model%20f%20bag%202.png'],
    // ACCESSORIES
    ['name'=>'Pinssy Hair Clip',             'key'=>'Pinssy Hair Clip (Accessory)',    'cat'=>'accessory', 'tag'=>'Accessory', 'price'=>88.00,  'img'=>'assets/hairclip%20a.png',       'img2'=>'assets/hairclip%20model%20a%20close%20up.png'],
    ['name'=>'Crystal Shine Hairband',       'key'=>'Crystal Shine Hairband (Accessory)',     'cat'=>'accessory', 'tag'=>'Accessory', 'price'=>123.00,  'img'=>'assets/Hairband%20d.png',        'img2'=>'assets/Hairband%20model%20D%20close%20up%20.png'],
    ['name'=>'Dreamy Knit',                  'key'=>'Dreamy Knit (Accessory)',           'cat'=>'accessory', 'tag'=>'Accessory', 'price'=>99.00,  'img'=>'assets/hat%20c.png',            'img2'=>'assets/C%20hat%20model%20close%20up%203%20.png'],
    ['name'=>'Blue Phelia Cap',              'key'=>'Blue Phelia Cap (Accessory)',          'cat'=>'accessory', 'tag'=>'Accessory', 'price'=>178.00,  'img'=>'assets/cap%20b.png',            'img2'=>'assets/cap%20b%20close%20up%20%20.png'],
    ['name'=>'Rose Cat-Eye Sunglasses',     'key'=>'Rose Cat-Eye Sunglasses (Accessory)',  'cat'=>'accessory', 'tag'=>'Accessory', 'price'=>333.00,  'img'=>'assets/F%20sunglasses.png',      'img2'=>'assets/model%20f%20sunglasses%20close%20up.png', 'imgpos'=>'center center'],
    ['name'=>'Go Go Shoe',                   'key'=>'Go Go Shoe (Accessory)',       'cat'=>'accessory', 'tag'=>'Accessory', 'price'=>567.00,  'img'=>'assets/e%20shoe.png',            'img2'=>'assets/e%20shoe%20model%20close%20up%202.png'],
];

?>
<?php include 'header.php'; ?>

<style>
/* ══════════════════════════════════════
   SHOP PAGE STYLES
══════════════════════════════════════ */

/* HERO */
.shop-hero {
    position: relative;
    padding: 72px 40px 64px;
    min-height: 70vh;
    text-align: center;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.shop-hero video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}
.shop-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(40, 15, 25, 0.42);
}
.shop-hero-content { position: relative; z-index: 2; }
.shop-hero-tag {
    display: block;
    font-size: 0.68rem;
    letter-spacing: 0.32em;
    text-transform: uppercase;
    color: #f5c8d8;
    margin-bottom: 14px;
}
.shop-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.2rem, 4vw, 3.6rem);
    color: #fff;
    font-weight: 400;
    margin-bottom: 14px;
}
.shop-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem;
    color: rgba(255, 241, 245, 0.88);
}

/* TOAST */
.toast-bar {
    position: fixed;
    top: 90px;
    right: 30px;
    background: var(--deep-rose);
    color: #fff;
    padding: 14px 24px;
    font-size: 0.72rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    z-index: 999;
    transition: opacity 0.4s;
    border-left: 3px solid rgba(255,255,255,0.2);
    box-shadow: 0 4px 20px rgba(184,96,122,0.25);
}

/* CATEGORIES */
.categories-section {
    max-width: 1200px;
    margin: 64px auto;
    padding: 0 40px;
}
.section-eyebrow {
    text-align: center;
    font-size: 0.68rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 10px;
}
.section-title {
    text-align: center;
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 40px;
}
.categories-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}
.cat-card {
    position: relative;
    padding: 46px 28px 38px;
    border: 1px solid var(--rose);
    background: var(--cream);
    cursor: pointer;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease, background 0.3s ease;
    overflow: hidden;
}
.cat-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: var(--deep-rose);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}
.cat-card:hover,
.cat-card.active {
    transform: translateY(-5px);
    box-shadow: 0 16px 48px rgba(184, 96, 122, 0.13);
    border-color: var(--dusty-rose);
    background: var(--blush);
}
.cat-card:hover::after,
.cat-card.active::after { transform: scaleX(1); }
.cat-icon {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    margin: 0 auto 22px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.cat-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.35rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 8px;
}
.cat-card p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.98rem;
    color: var(--text-mid);
    line-height: 1.6;
    margin-bottom: 16px;
}
.cat-count {
    display: block;
    font-size: 0.62rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--text-light);
    margin-bottom: 14px;
}
.cat-explore {
    display: inline-block;
    font-size: 0.66rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--deep-rose);
    border-bottom: 1px solid var(--rose);
    padding-bottom: 2px;
    transition: border-color 0.2s;
}
.cat-card:hover .cat-explore,
.cat-card.active .cat-explore { border-color: var(--deep-rose); }

/* PRODUCTS SECTION */
.products-section {
    background: var(--blush);
    border-top: 1px solid var(--rose);
    border-bottom: 1px solid var(--rose);
    padding: 60px 40px 80px;
}
.products-inner { max-width: 1200px; margin: 0 auto; }
.products-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 40px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--rose);
}
.products-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--text-dark);
    font-weight: 400;
}
.products-header h2 span {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.92rem;
    color: var(--text-light);
    margin-left: 12px;
    font-style: italic;
}
.back-btn {
    background: none;
    border: 1px solid var(--rose);
    color: var(--text-mid);
    padding: 9px 20px;
    font-family: 'Jost', sans-serif;
    font-size: 0.66rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    cursor: pointer;
    transition: border-color 0.2s, color 0.2s;
}
.back-btn:hover { border-color: var(--dusty-rose); color: var(--deep-rose); }

/* PRODUCT GRID */
.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.prod-card {
    background: var(--cream);
    border: 1px solid var(--rose);
    overflow: hidden;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.prod-card:hover {
    box-shadow: 0 12px 40px rgba(184, 96, 122, 0.1);
    transform: translateY(-3px);
}
.prod-visual {
    width: 100%;
    aspect-ratio: 3/4;
    position: relative;
    overflow: hidden;
}
.prod-visual img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.prod-tag {
    position: absolute;
    top: 14px;
    left: 14px;
    background: var(--deep-rose);
    color: #fff;
    font-size: 0.58rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 5px 10px;
    font-family: 'Jost', sans-serif;
}
.prod-info {
    padding: 20px 20px 22px;
    border-top: 1px solid var(--rose);
}
.prod-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-dark);
    margin-bottom: 5px;
    line-height: 1.35;
}
.prod-price {
    font-family: 'Jost', sans-serif;
    font-size: 0.82rem;
    color: var(--dusty-rose);
    letter-spacing: 0.06em;
    margin-bottom: 16px;
}
.add-to-cart-row {
    display: flex;
    gap: 10px;
    align-items: stretch;
}
.qty-select {
    width: 62px;
    padding: 10px 6px;
    border: 1px solid var(--rose);
    background: var(--main);
    font-family: 'Jost', sans-serif;
    font-size: 0.8rem;
    color: var(--text-dark);
    outline: none;
    cursor: pointer;
    -webkit-appearance: none;
    text-align: center;
    transition: border-color 0.2s;
}
.qty-select:focus { border-color: var(--dusty-rose); }
.btn-add-cart {
    flex: 1;
    background: var(--deep-rose);
    color: #fff;
    border: none;
    padding: 11px 12px;
    font-family: 'Jost', sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.3s;
}
.btn-add-cart:hover { background: var(--dusty-rose); }

/* SORT CONTROLS */
.sort-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}
.sort-label {
    font-size: 0.62rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--text-light);
    white-space: nowrap;
}
.sort-select {
    padding: 9px 30px 9px 14px;
    border: 1px solid var(--rose);
    background: var(--cream);
    font-family: 'Jost', sans-serif;
    font-size: 0.7rem;
    color: var(--text-dark);
    outline: none;
    cursor: pointer;
    letter-spacing: 0.05em;
    transition: border-color 0.2s;
    -webkit-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23b8607a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
}
.sort-select:focus { border-color: var(--dusty-rose); }

/* RESPONSIVE */
@media (max-width: 1000px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 900px) {
    .categories-grid { grid-template-columns: 1fr; gap: 14px; }
    .categories-section, .products-section { padding: 40px 20px 60px; }
    .sort-controls { gap: 10px; }
}
@media (max-width: 600px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .products-header { flex-direction: column; align-items: flex-start; gap: 12px; }
    .sort-controls { width: 100%; }
    .sort-select { flex: 1; }
}
@media (max-width: 400px) {
    .products-grid { grid-template-columns: 1fr; }
}

/* ── IMAGE SLIDER (accessories) ── */
.prod-slider { overflow: hidden; }
.slide-track {
    display: flex;
    width: 200%;
    height: 100%;
    transition: transform 0.4s ease;
}
.slide-track.slid { transform: translateX(-50%); }
.slide {
    width: 50%;
    flex-shrink: 0;
    position: relative;
    height: 100%;
}
.slide img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.slide-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255,255,255,0.82);
    border: none;
    color: var(--deep-rose);
    font-size: 1.3rem;
    line-height: 1;
    width: 30px;
    height: 30px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 5;
    opacity: 0;
    transition: opacity 0.2s;
}
.prod-slider:hover .slide-btn { opacity: 1; }
.slide-prev { left: 8px; }
.slide-next { right: 8px; }
.slide-dots {
    position: absolute;
    bottom: 10px;
    left: 0; right: 0;
    display: flex;
    justify-content: center;
    gap: 5px;
    z-index: 5;
}
.slide-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    transition: background 0.2s;
}
.slide-dot.active { background: #fff; }

/* OUTFIT CARD */
.outfit-card { cursor: pointer; }
.outfit-card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(50, 15, 25, 0);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding-bottom: 20px;
    transition: background 0.3s ease;
}
.outfit-card:hover .outfit-card-overlay { background: rgba(50, 15, 25, 0.3); }
.outfit-view-btn {
    background: rgba(255,255,255,0.92);
    color: var(--deep-rose);
    font-family: 'Jost', sans-serif;
    font-size: 0.63rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 9px 18px;
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 0.3s ease, transform 0.3s ease;
    pointer-events: none;
}
.outfit-card:hover .outfit-view-btn { opacity: 1; transform: translateY(0); }
.btn-view-outfit {
    width: 100%;
    background: none;
    border: 1px solid var(--rose);
    color: var(--deep-rose);
    padding: 11px 12px;
    font-family: 'Jost', sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
}
.btn-view-outfit:hover { background: var(--blush); border-color: var(--dusty-rose); }
.prod-price-note {
    font-size: 0.7rem;
    color: var(--text-light);
    font-family: 'Cormorant Garamond', serif;
    font-style: italic;
}

/* OUTFIT MODAL */
.outfit-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(50, 15, 25, 0.58);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.outfit-modal.is-open { display: flex; }
.outfit-modal-inner {
    background: var(--cream);
    max-width: 860px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    border: 1px solid var(--rose);
    box-shadow: 0 32px 80px rgba(50, 15, 25, 0.28);
}
.outfit-modal-close {
    position: absolute;
    top: 14px; right: 18px;
    background: none;
    border: none;
    font-size: 1.8rem;
    color: var(--text-mid);
    cursor: pointer;
    line-height: 1;
    z-index: 10;
    padding: 0;
    transition: color 0.2s;
}
.outfit-modal-close:hover { color: var(--deep-rose); }
.outfit-modal-layout { display: grid; grid-template-columns: 1fr 1fr; }
.outfit-modal-hero {
    position: relative;
    aspect-ratio: 3/4;
    overflow: hidden;
    border-right: 1px solid var(--rose);
}
.outfit-modal-hero img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.outfit-modal-details {
    padding: 38px 28px 28px;
    display: flex;
    flex-direction: column;
}
.outfit-modal-eyebrow {
    font-size: 0.6rem;
    letter-spacing: 0.26em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 8px;
}
.outfit-modal-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.35rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 6px;
    line-height: 1.3;
}
.outfit-modal-set-price {
    font-family: 'Jost', sans-serif;
    font-size: 0.82rem;
    color: var(--dusty-rose);
    letter-spacing: 0.06em;
    margin-bottom: 20px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--rose);
}
.modal-pieces-heading {
    font-size: 0.59rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--text-light);
    margin-bottom: 10px;
}
.outfit-piece {
    display: grid;
    grid-template-columns: 60px 1fr auto;
    gap: 12px;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid var(--blush);
}
.outfit-piece-thumb {
    width: 60px;
    height: 60px;
    position: relative;
    overflow: hidden;
    border: 1px solid var(--rose);
    flex-shrink: 0;
}
.outfit-piece-thumb img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.outfit-piece-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    color: var(--text-dark);
    margin-bottom: 2px;
}
.outfit-piece-price {
    font-family: 'Jost', sans-serif;
    font-size: 0.72rem;
    color: var(--dusty-rose);
    letter-spacing: 0.04em;
}
.btn-piece-add {
    background: none;
    border: 1px solid var(--rose);
    color: var(--text-mid);
    padding: 7px 10px;
    font-family: 'Jost', sans-serif;
    font-size: 0.56rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.2s, color 0.2s;
}
.btn-piece-add:hover { border-color: var(--deep-rose); color: var(--deep-rose); }
.btn-modal-set {
    width: 100%;
    background: var(--deep-rose);
    color: #fff;
    border: none;
    padding: 15px 12px;
    font-family: 'Jost', sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.3s;
    margin-top: auto;
    padding-top: 18px;
}
.btn-modal-set:hover { background: var(--dusty-rose); }
@media (max-width: 680px) {
    .outfit-modal-layout { grid-template-columns: 1fr; }
    .outfit-modal-hero { aspect-ratio: 4/3; border-right: none; border-bottom: 1px solid var(--rose); }
    .outfit-modal-details { padding: 22px 18px; }
}
</style>

<?php if ($added): ?>
<div class="toast-bar" id="toastBar">Added to cart!</div>
<?php endif; ?>

<!-- SHOP HERO -->
<section class="shop-hero">
    <video autoplay muted loop playsinline>
        <source src="assets/Shop%20Our%20Collections.mp4" type="video/mp4">
    </video>
    <div class="shop-hero-content">
        <span class="shop-hero-tag">Sophielia Collection</span>
        <h1>Shop Our Collections</h1>
        <p>Select a category to explore our curated pieces</p>
    </div>
</section>

<!-- CATEGORIES -->
<section class="categories-section">
    <p class="section-eyebrow">Browse by</p>
    <h2 class="section-title">Our Categories</h2>
    <div class="categories-grid">

        <div class="cat-card" data-category="outfit" onclick="selectCategory('outfit', this)">
            <div class="cat-icon" style="background:#fde0ea;">
                <img src="assets/outfit1.png" alt="Outfits" style="width:72px;height:72px;object-fit:cover;border-radius:50%;">
            </div>
            <h3>Outfits</h3>
            <p>Dreamy silhouettes &amp; delicate textures for your most treasured moments</p>
            <span class="cat-count">6 pieces</span>
            <span class="cat-explore">Explore Outfits →</span>
        </div>

        <div class="cat-card" data-category="bag" onclick="selectCategory('bag', this)">
            <div class="cat-icon" style="background:#fbd5e5;">
                <img src="assets/bag1.png" alt="Bags" style="width:72px;height:72px;object-fit:cover;border-radius:50%;">
            </div>
            <h3>Bags</h3>
            <p>Refined accessories that elevate every look with timeless feminine grace</p>
            <span class="cat-count">6 pieces</span>
            <span class="cat-explore">Explore Bags →</span>
        </div>

        <div class="cat-card" data-category="accessory" onclick="selectCategory('accessory', this)">
            <div class="cat-icon" style="background:#fce8f0;">
                <img src="assets/acces1.png" alt="Accessories" style="width:72px;height:72px;object-fit:cover;border-radius:50%;">
            </div>
            <h3>Accessories</h3>
            <p>Delicate finishing touches that complete your look with effortless charm</p>
            <span class="cat-count">6 pieces</span>
            <span class="cat-explore">Explore Accessories →</span>
        </div>

    </div>
</section>

<!-- PRODUCTS GRID -->
<section class="products-section" id="productsSection" style="display:none;">
    <div class="products-inner">
        <div class="products-header">
            <h2 id="productsHeading">Collection <span id="productsSubtitle"></span></h2>
            <div class="sort-controls">
                <span class="sort-label">Sort</span>
                <select id="sortSelect" class="sort-select" onchange="sortProducts()">
                    <option value="default">Featured</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="name-asc">Name: A–Z</option>
                </select>
            </div>
            <button class="back-btn" onclick="closeProducts()">← All Categories</button>
        </div>
        <div class="products-grid" id="productsGrid">

            <?php foreach ($allProducts as $i => $p):
                $isOutfit = ($p['cat'] === 'outfit');
                $isSet    = $isOutfit && ($p['outfit_type'] === 'set');
            ?>
            <div class="prod-card<?= $isOutfit ? ' outfit-card' : '' ?>"
                 data-category="<?= $p['cat'] ?>"
                 data-price="<?= $p['price'] ?>"
                 data-orig-idx="<?= $i ?>"
                 <?php if ($isOutfit): ?>
                 data-outfit-type="<?= $p['outfit_type'] ?>"
                 data-name="<?= htmlspecialchars($p['name']) ?>"
                 data-set-key="<?= htmlspecialchars($p['key']) ?>"
                 data-set-price="<?= $p['price'] ?>"
                 data-img="<?= imgv($p['img']) ?>"
                 <?php if ($isSet): ?>
                 data-top-name="<?= htmlspecialchars($p['top']['name']) ?>"
                 data-top-key="<?= htmlspecialchars($p['top']['key']) ?>"
                 data-top-price="<?= $p['top']['price'] ?>"
                 data-top-img="<?= imgv($p['top']['img']) ?>"
                 data-bottom-name="<?= htmlspecialchars($p['bottom']['name']) ?>"
                 data-bottom-key="<?= htmlspecialchars($p['bottom']['key']) ?>"
                 data-bottom-price="<?= $p['bottom']['price'] ?>"
                 data-bottom-img="<?= imgv($p['bottom']['img']) ?>"
                 <?php endif; ?>
                 onclick="openOutfitModal(this)"
                 <?php endif; ?>>
                <?php $hasSlider = !empty($p['img2']); ?>
                <div class="prod-visual<?= $hasSlider ? ' prod-slider' : '' ?>">
                    <span class="prod-tag"><?= $p['tag'] ?></span>
                    <?php
                        $styles = [];
                        if (isset($p['imgscale'])) $styles[] = 'transform:scale('.$p['imgscale'].');transform-origin:center center';
                        if (isset($p['imgpos']))   $styles[] = 'object-position:'.$p['imgpos'];
                        $imgStyle = $styles ? ' style="'.implode(';',$styles).'"' : '';
                    ?>
                    <?php if ($hasSlider): ?>
                    <div class="slide-track">
                        <div class="slide"><img src="<?= imgv($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"<?= $imgStyle ?>></div>
                        <?php $img2Style = isset($p['img2pos']) ? ' style="object-position:'.$p['img2pos'].'"' : ''; ?>
                        <div class="slide"><img src="<?= imgv($p['img2']) ?>" alt="<?= htmlspecialchars($p['name']) ?> on model"<?= $img2Style ?>></div>
                    </div>
                    <button type="button" class="slide-btn slide-prev" onclick="slideImg(this,-1);event.stopPropagation();" aria-label="Previous">&#8249;</button>
                    <button type="button" class="slide-btn slide-next" onclick="slideImg(this,1);event.stopPropagation();" aria-label="Next">&#8250;</button>
                    <div class="slide-dots">
                        <span class="slide-dot active"></span>
                        <span class="slide-dot"></span>
                    </div>
                    <?php else: ?>
                    <img src="<?= imgv($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"<?= $imgStyle ?>>
                    <?php endif; ?>
                    <?php if ($isOutfit): ?>
                    <div class="outfit-card-overlay">
                        <span class="outfit-view-btn">View Outfit →</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="prod-info">
                    <div class="prod-name"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="prod-price">
                        RM <?= number_format($p['price'], 2) ?>
                        <?php if ($isSet): ?><span class="prod-price-note"> — or buy separately</span><?php endif; ?>
                    </div>
                    <?php if ($isOutfit): ?>
                    <button type="button" class="btn-view-outfit">View Outfit</button>
                    <?php else: ?>
                    <form action="cart_actions.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product" value="<?= htmlspecialchars($p['key']) ?>">
                        <input type="hidden" name="redirect" value="shop.php">
                        <div class="add-to-cart-row">
                            <select name="quantity" class="qty-select">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                            <button type="submit" class="btn-add-cart">Add to Cart</button>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- HIDDEN FORM — used by outfit modal to add items to cart -->
<form id="cartAddForm" action="cart_actions.php" method="POST" style="display:none">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="product" id="cartAddProduct" value="">
    <input type="hidden" name="redirect" value="shop.php">
</form>

<!-- OUTFIT MODAL -->
<div id="outfitModal" class="outfit-modal" onclick="if(event.target===this)closeOutfitModal()">
    <div class="outfit-modal-inner">
        <button type="button" class="outfit-modal-close" onclick="closeOutfitModal()" aria-label="Close">&#215;</button>
        <div class="outfit-modal-layout">

            <!-- Left: model / card image -->
            <div class="outfit-modal-hero">
                <img id="modalHeroImg" src="" alt="">
            </div>

            <!-- Right: details + purchase options -->
            <div class="outfit-modal-details">
                <div class="outfit-modal-eyebrow">Sophielia Aura — Outfit</div>
                <div class="outfit-modal-name" id="modalOutfitName"></div>
                <div class="outfit-modal-set-price" id="modalOutfitPrice"></div>

                <!-- Pieces section (shown for sets only) -->
                <div id="modalPiecesSection" style="display:none">
                    <div class="modal-pieces-heading">Choose your pieces</div>

                    <div class="outfit-piece">
                        <div class="outfit-piece-thumb">
                            <img id="modalTopImg" src="" alt="">
                        </div>
                        <div>
                            <div class="outfit-piece-name" id="modalTopName"></div>
                            <div class="outfit-piece-price" id="modalTopPrice"></div>
                        </div>
                        <button type="button" class="btn-piece-add" id="modalTopBtn">Top Only</button>
                    </div>

                    <div class="outfit-piece">
                        <div class="outfit-piece-thumb">
                            <img id="modalBottomImg" src="" alt="">
                        </div>
                        <div>
                            <div class="outfit-piece-name" id="modalBottomName"></div>
                            <div class="outfit-piece-price" id="modalBottomPrice"></div>
                        </div>
                        <button type="button" class="btn-piece-add" id="modalBottomBtn">Bottom Only</button>
                    </div>
                </div>

                <button type="button" class="btn-modal-set" id="modalSetBtn"></button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
const categoryNames = {
    outfit:    'Outfits',
    bag:       'Bags',
    accessory: 'Accessories'
};

function sortProducts() {
    const val  = document.getElementById('sortSelect').value;
    const cat  = document.querySelector('.cat-card.active')?.dataset.category;
    const grid = document.getElementById('productsGrid');
    const cards = Array.from(grid.querySelectorAll('.prod-card')).filter(c => c.dataset.category === cat);

    cards.sort((a, b) => {
        if (val === 'price-asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (val === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        if (val === 'name-asc')   return a.querySelector('.prod-name').textContent.trim().localeCompare(b.querySelector('.prod-name').textContent.trim());
        return parseInt(a.dataset.origIdx) - parseInt(b.dataset.origIdx);
    });

    cards.forEach(c => grid.appendChild(c));
}

function selectCategory(cat, el) {
    document.querySelectorAll('.cat-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');

    document.getElementById('sortSelect').value = 'default';

    document.querySelectorAll('.prod-card').forEach(card => {
        card.style.display = card.dataset.category === cat ? 'block' : 'none';
    });

    document.getElementById('productsHeading').innerHTML =
        categoryNames[cat] + ' <span id="productsSubtitle">— our current selection</span>';

    const section = document.getElementById('productsSection');
    section.style.display = 'block';
    setTimeout(() => section.scrollIntoView({ behavior: 'smooth', block: 'start' }), 60);
}

function closeProducts() {
    document.getElementById('productsSection').style.display = 'none';
    document.querySelectorAll('.cat-card').forEach(c => c.classList.remove('active'));
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Auto-open category from URL ?cat= param (used by footer links)
<?php if ($autocat): ?>
document.addEventListener('DOMContentLoaded', () => {
    const card = document.querySelector('.cat-card[data-category="<?= $autocat ?>"]');
    if (card) selectCategory('<?= $autocat ?>', card);
});
<?php endif; ?>

<?php if ($added): ?>
setTimeout(() => {
    const t = document.getElementById('toastBar');
    if (t) { t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }
}, 3000);
<?php endif; ?>

// ── IMAGE SLIDER ──
function slideImg(btn, dir) {
    const visual = btn.closest('.prod-visual');
    const track  = visual.querySelector('.slide-track');
    const dots   = visual.querySelectorAll('.slide-dot');
    const cur    = track.classList.contains('slid') ? 1 : 0;
    const next   = Math.max(0, Math.min(1, cur + dir));
    track.classList.toggle('slid', next === 1);
    dots.forEach((d, i) => d.classList.toggle('active', i === next));
}

// Touch swipe support for sliders
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.prod-slider').forEach(visual => {
        let startX = 0;
        visual.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
        visual.addEventListener('touchend', e => {
            const diff = startX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 40) {
                const btn = visual.querySelector(diff > 0 ? '.slide-next' : '.slide-prev');
                if (btn) btn.click();
            }
        });
    });
});

// ── OUTFIT MODAL ──
function openOutfitModal(card) {
    const type = card.dataset.outfitType;
    document.getElementById('modalHeroImg').src = card.dataset.img;
    document.getElementById('modalHeroImg').alt = card.dataset.name;
    document.getElementById('modalOutfitName').textContent = card.dataset.name;

    const price = parseFloat(card.dataset.setPrice).toFixed(2);

    if (type === 'set') {
        document.getElementById('modalOutfitPrice').textContent = 'Complete set — RM ' + price;
        document.getElementById('modalPiecesSection').style.display = '';

        document.getElementById('modalTopImg').src      = card.dataset.topImg;
        document.getElementById('modalTopName').textContent  = card.dataset.topName;
        document.getElementById('modalTopPrice').textContent = 'RM ' + parseFloat(card.dataset.topPrice).toFixed(2);
        document.getElementById('modalTopBtn').onclick   = () => addToCartFromModal(card.dataset.topKey);

        document.getElementById('modalBottomImg').src      = card.dataset.bottomImg;
        document.getElementById('modalBottomName').textContent  = card.dataset.bottomName;
        document.getElementById('modalBottomPrice').textContent = 'RM ' + parseFloat(card.dataset.bottomPrice).toFixed(2);
        document.getElementById('modalBottomBtn').onclick   = () => addToCartFromModal(card.dataset.bottomKey);

        document.getElementById('modalSetBtn').textContent = 'Add Complete Set — RM ' + price;
    } else {
        document.getElementById('modalOutfitPrice').textContent = 'RM ' + price;
        document.getElementById('modalPiecesSection').style.display = 'none';
        document.getElementById('modalSetBtn').textContent = 'Add to Cart — RM ' + price;
    }

    document.getElementById('modalSetBtn').onclick = () => addToCartFromModal(card.dataset.setKey);
    document.getElementById('outfitModal').classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

function closeOutfitModal() {
    document.getElementById('outfitModal').classList.remove('is-open');
    document.body.style.overflow = '';
}

function addToCartFromModal(productKey) {
    document.getElementById('cartAddProduct').value = productKey;
    document.getElementById('cartAddForm').submit();
}
</script>
