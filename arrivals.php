<?php
$pageTitle = "New Arrivals";
include 'header.php';
?>

<style>
/* ══════════════════════════════════════
   NEW ARRIVALS PAGE
══════════════════════════════════════ */

/* HERO */
.arrivals-hero {
    position: relative;
    height: 88vh;
    min-height: 520px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}
.arrivals-hero video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 8%;
}
.arrivals-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(40, 15, 25, 0.42);
}
.arrivals-hero-inner {
    position: relative;
    z-index: 2;
    padding: 0 24px;
}
.arrivals-badge {
    display: inline-block;
    background: var(--deep-rose);
    color: #fff;
    font-size: 0.58rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    padding: 6px 16px;
    margin-bottom: 22px;
    font-family: 'Jost', sans-serif;
}
.arrivals-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.6rem, 5vw, 4.4rem);
    color: #fff;
    font-weight: 400;
    margin-bottom: 14px;
    line-height: 1.1;
}
.arrivals-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.15rem;
    color: rgba(255,241,245,0.88);
    max-width: 480px;
    margin: 0 auto;
}

/* SECTION */
.arrivals-section {
    max-width: 1100px;
    margin: 0 auto;
    padding: 70px 40px;
}
.arrivals-section + .arrivals-section {
    padding-top: 0;
}
.section-label {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 32px;
}
.section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--rose);
}
.section-label-text {
    font-size: 0.62rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    white-space: nowrap;
}
.section-label-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 28px;
}

/* CARD GRID */
.arrivals-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}
.arrival-card {
    background: var(--cream);
    border: 1px solid var(--rose);
    overflow: hidden;
    text-decoration: none;
    display: block;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.arrival-card:hover {
    box-shadow: 0 12px 40px rgba(184, 96, 122, 0.12);
    transform: translateY(-3px);
}
.arrival-img {
    width: 100%;
    aspect-ratio: 3/4;
    position: relative;
    overflow: hidden;
}
.arrival-img img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    transition: transform 0.5s ease;
}
.arrival-card:hover .arrival-img img { transform: scale(1.06); }
.arrival-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--deep-rose);
    color: #fff;
    font-size: 0.55rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 5px 10px;
    font-family: 'Jost', sans-serif;
}
.arrival-info {
    padding: 18px 18px 20px;
    border-top: 1px solid var(--rose);
}
.arrival-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-dark);
    margin-bottom: 4px;
}
.arrival-price {
    font-family: 'Jost', sans-serif;
    font-size: 0.8rem;
    color: var(--dusty-rose);
    letter-spacing: 0.06em;
    margin-bottom: 14px;
}
.arrival-cta {
    display: inline-block;
    font-size: 0.62rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--deep-rose);
    border-bottom: 1px solid var(--rose);
    padding-bottom: 2px;
    font-family: 'Jost', sans-serif;
    transition: border-color 0.2s;
}
.arrival-card:hover .arrival-cta { border-color: var(--deep-rose); }

/* DIVIDER */
.arrivals-divider {
    border: none;
    border-top: 1px solid var(--rose);
    max-width: 1100px;
    margin: 0 auto;
}

/* BOTTOM CTA */
.arrivals-cta-bar {
    text-align: center;
    padding: 60px 40px 80px;
    background: var(--blush);
    border-top: 1px solid var(--rose);
}
.arrivals-cta-bar p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-mid);
    margin-bottom: 22px;
}
.btn-primary {
    display: inline-block;
    background: var(--deep-rose);
    color: #fff;
    padding: 14px 36px;
    font-family: 'Jost', sans-serif;
    font-size: 0.68rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    text-decoration: none;
    transition: background 0.3s;
}
.btn-primary:hover { background: var(--dusty-rose); }

/* RESPONSIVE */
@media (max-width: 768px) {
    .arrivals-grid { grid-template-columns: 1fr 1fr; gap: 16px; }
}
@media (max-width: 600px) {
    .arrivals-hero { padding: 56px 20px 48px; }
    .arrivals-section { padding: 48px 20px; }
    .arrivals-hero h1 { font-size: clamp(2rem, 9vw, 3rem); }
}
@media (max-width: 400px) {
    .arrivals-grid { grid-template-columns: 1fr; }
}
</style>

<!-- HERO -->
<section class="arrivals-hero">
    <video autoplay muted loop playsinline>
        <source src="assets/Just%20landed.mp4" type="video/mp4">
    </video>
    <div class="arrivals-hero-inner">
        <div class="arrivals-badge">Limited Drop</div>
        <h1>Just Landed</h1>
        <p>Our latest arrivals — curated in limited quantities for the Sophielia woman.</p>
    </div>
</section>

<?php
function imgv_a($path) {
    $full = __DIR__ . '/' . rawurldecode($path);
    return $path . '?v=' . (file_exists($full) ? filemtime($full) : 1);
}

$sections = [
    [
        'label' => 'New In',
        'title' => 'Outfits',
        'cat'   => 'outfit',
        'items' => [
            ['name'=>'Black Puff Sleeve & Ruffle Skirt Set', 'price'=>'RM 170.00', 'img'=>'assets/model%20c.png'],
            ['name'=>'Cream Tweed & Bubble Skirt Set',       'price'=>'RM 220.00', 'img'=>'assets/model%20f.png'],
        ],
    ],
    [
        'label' => 'New In',
        'title' => 'Bags',
        'cat'   => 'bag',
        'items' => [
            ['name'=>'Straw Whity Bag',      'price'=>'RM 356.00', 'img'=>'assets/bag%20c.png'],
            ['name'=>'Chain Strap Mini Bag', 'price'=>'RM 666.00', 'img'=>'assets/bag%20e.png'],
        ],
    ],
    [
        'label' => 'New In',
        'title' => 'Accessories',
        'cat'   => 'accessory',
        'items' => [
            ['name'=>'Dreamy Knit',            'price'=>'RM 99.00',  'img'=>'assets/hat%20c.png'],
            ['name'=>'Rose Cat-Eye Sunglasses', 'price'=>'RM 333.00', 'img'=>'assets/F%20sunglasses.png'],
        ],
    ],
];
?>

<?php foreach ($sections as $i => $sec): ?>
<?php if ($i > 0): ?><hr class="arrivals-divider"><?php endif; ?>
<div class="arrivals-section">
    <div class="section-label">
        <span class="section-label-text"><?= $sec['label'] ?></span>
    </div>
    <div class="section-label-title"><?= $sec['title'] ?></div>
    <div class="arrivals-grid">
        <?php foreach ($sec['items'] as $item): ?>
        <a href="shop.php?cat=<?= $sec['cat'] ?>" class="arrival-card">
            <div class="arrival-img">
                <span class="arrival-badge">New</span>
                <img src="<?= imgv_a($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
            </div>
            <div class="arrival-info">
                <div class="arrival-name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="arrival-price"><?= $item['price'] ?></div>
                <span class="arrival-cta">Shop Now →</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

<div class="arrivals-cta-bar">
    <p>Explore the full Sophielia Aura collection</p>
    <a href="shop.php" class="btn-primary">Shop All Pieces</a>
</div>

<?php include 'footer.php'; ?>
