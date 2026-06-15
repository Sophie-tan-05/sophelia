<?php $pageTitle = "Home"; ?>
<?php include 'header.php'; ?>

<style>
/* ── HOME PAGE STYLES ── */

/* HERO */
.hero {
    position: relative;
    height: 88vh;
    min-height: 560px;
    display: flex;
    align-items: center;
    overflow: hidden;
}
/* Left-side gradient overlay so text stays readable over video */
.hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, rgba(253,232,240,0.95) 0%, rgba(253,232,240,0.75) 45%, rgba(253,232,240,0.1) 100%);
    z-index: 1;
    pointer-events: none;
}
.hero-content {
    position: relative;
    z-index: 2;
    padding: 0 10% 0 8%;
    max-width: 680px;
    animation: fadeUp 0.9s ease both;
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}
.hero-tag {
    font-size: 0.7rem;
    letter-spacing: 0.35em;
    text-transform: uppercase;
    color: var(--deep-rose);
    margin-bottom: 18px;
    display: block;
}
.hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(3rem, 5.5vw, 5rem);
    line-height: 1.03;
    color: var(--text-dark);
    margin-bottom: 26px;
    font-weight: 500;
}
.hero h1 em { font-style: italic; color: var(--deep-rose); }
.hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.2rem;
    color: var(--text-mid);
    margin-bottom: 40px;
    line-height: 1.75;
    max-width: 480px;
}
.hero-btns { display: flex; gap: 16px; flex-wrap: wrap; }
.hero-model {
    position: absolute;
    inset: 0;
    z-index: 0;
    overflow: hidden;
    pointer-events: none;
}
.hero-model video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
}

/* MARQUEE STRIP */
.marquee-strip {
    background: var(--deep-rose);
    color: var(--main);
    padding: 13px 0;
    overflow: hidden;
    white-space: nowrap;
}
.marquee-track {
    display: inline-block;
    animation: marquee 22s linear infinite;
}
.marquee-track span {
    font-size: 0.68rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    margin: 0 40px;
}
.marquee-track span::before { content: '✦ '; opacity: 0.6; }
@keyframes marquee {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}

/* JUST LANDED */
.section-pad { padding: 90px 40px; }
.section-pad-sm { padding: 60px 40px; }
.container { max-width: 1280px; margin: 0 auto; }

.section-eyebrow {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 14px;
    display: block;
}
.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 3vw, 2.8rem);
    color: var(--text-dark);
    font-weight: 400;
    line-height: 1.2;
    margin-bottom: 16px;
}
.section-subtitle {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-mid);
    line-height: 1.8;
    max-width: 520px;
    margin-bottom: 32px;
}

.just-landed-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 70px;
    align-items: center;
}
.product-3col {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3px;
}
.product-card {
    position: relative;
    overflow: hidden;
    cursor: pointer;
}
.product-card:hover .pcard-img { transform: scale(1.05); }
.pcard-img {
    width: 100%;
    aspect-ratio: 3/4;
    position: relative;
    overflow: hidden;
    transition: transform 0.6s ease;
}
.pcard-img img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.pcard-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 22px 14px 14px;
    background: linear-gradient(transparent, rgba(58,31,40,0.55));
}
.pcard-tag {
    font-size: 0.6rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: rgba(254,241,245,0.85);
}
.pcard-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    color: #fef1f5;
    margin-top: 3px;
}

/* AMBASSADOR BANNER */
.amb-banner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 70vh;
    overflow: hidden;
}
.amb-photo {
    position: relative;
    background: linear-gradient(160deg, #fde8f0 0%, #f0a8c0 100%);
    overflow: hidden;
}
.amb-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    display: block;
}
.amb-photo-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.72rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    min-height: 70vh;
}
.amb-content {
    background: #2a0f19;
    display: flex;
    align-items: center;
    padding: 60px 70px;
    position: relative;
    overflow: hidden;
}
.amb-content::before {
    content: '';
    position: absolute;
    right: -80px; top: -80px;
    width: 360px; height: 360px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
}
.amb-text { position: relative; z-index: 1; }
.amb-text .amb-eyebrow {
    font-size: 0.65rem;
    letter-spacing: 0.35em;
    text-transform: uppercase;
    color: rgba(249,200,218,0.8);
    display: block;
    margin-bottom: 18px;
}
.amb-text h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 3.5vw, 3.2rem);
    color: #fff;
    font-weight: 400;
    line-height: 1.1;
    margin-bottom: 20px;
}
.amb-text h2 em { font-style: italic; color: #f9c8da; }
.amb-text p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: rgba(255,255,255,0.7);
    line-height: 1.8;
    max-width: 380px;
    margin-bottom: 32px;
}
.btn-rose {
    display: inline-block;
    background: transparent;
    border: 1px solid rgba(249,200,218,0.6);
    color: #f9c8da;
    text-decoration: none;
    padding: 14px 32px;
    font-size: 0.7rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    transition: all 0.3s;
}
.btn-rose:hover { background: rgba(249,200,218,0.15); border-color: #f9c8da; }
@media (max-width: 900px) {
    .amb-banner { grid-template-columns: 1fr; }
    .amb-content { padding: 50px 30px; }
}

/* CATEGORY CARDS */
.category-section { background: var(--blush); }
.category-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.cat-card {
    position: relative;
    overflow: hidden;
    cursor: pointer;
    text-decoration: none;
}
.cat-card:hover .cat-img { transform: scale(1.04); }
.cat-img {
    width: 100%;
    aspect-ratio: 1/1;
    position: relative;
    overflow: hidden;
    transition: transform 0.5s ease;
}
.cat-img img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.cat-label {
    text-align: center;
    padding: 16px 12px 6px;
}
.cat-label strong {
    display: block;
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 4px;
}
.cat-label span {
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--dusty-rose);
}

/* SPLIT BANNER */
.split-banner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 480px;
}
.split-panel {
    position: relative;
    display: flex;
    align-items: flex-end;
    padding: 50px;
    overflow: hidden;
}
.split-panel.sp-1 {
    background: linear-gradient(160deg, #fbd5e5 0%, #f0a8c0 100%);
    background-image: url('assets/New%20Arrival%202.png');
    background-size: cover;
    background-position: center 60%;
}
.split-panel.sp-1::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(40, 15, 25, 0.35);
    z-index: 1;
}
.split-panel.sp-2 {
    background: linear-gradient(160deg, #fce0eb 0%, #e8a0b8 100%);
    background-image: url('assets/New%20Arrival.png');
    background-size: cover;
    background-position: center 10%;
}
.split-panel::before {
    content: '';
    position: absolute;
    right: -60px;
    top: -60px;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
}
.split-panel.sp-2::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(40, 15, 25, 0.35);
    z-index: 1;
}
.split-content { position: relative; z-index: 2; }
.split-content h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    color: #fff;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 8px;
    text-shadow: 0 2px 10px rgba(100,40,50,0.15);
}
.split-content p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: rgba(255,255,255,0.85);
    margin-bottom: 22px;
}
.btn-white {
    display: inline-block;
    background: #fff;
    color: var(--deep-rose);
    text-decoration: none;
    padding: 13px 30px;
    font-size: 0.7rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    transition: all 0.3s;
}
.btn-white:hover { background: var(--deep-rose); color: #fff; }

/* FEATURED PRODUCTS */
.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}
.listing-card { cursor: pointer; }
.listing-card:hover .listing-img { transform: scale(1.03); }
.listing-img-wrap {
    overflow: hidden;
    margin-bottom: 14px;
    position: relative;
}
.listing-badge {
    position: absolute;
    top: 12px; left: 12px;
    background: var(--deep-rose);
    color: #fff;
    font-size: 0.6rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    padding: 4px 10px;
}
.listing-img {
    width: 100%;
    aspect-ratio: 2/3;
    position: relative;
    overflow: hidden;
    transition: transform 0.5s ease;
}
.listing-img img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.listing-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-dark);
    margin-bottom: 5px;
}
.listing-price {
    font-size: 0.8rem;
    color: var(--text-mid);
    letter-spacing: 0.05em;
    margin-bottom: 8px;
}
.listing-link {
    font-size: 0.65rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    text-decoration: none;
}
.listing-link:hover { color: var(--deep-rose); }
.section-center-btn {
    text-align: center;
    margin-top: 46px;
}

/* PROMISE STRIP */
.promise-strip {
    border-top: 1px solid var(--rose);
    border-bottom: 1px solid var(--rose);
    background: var(--cream);
}
.promise-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
}
.promise-item {
    padding: 36px 28px;
    text-align: center;
    border-right: 1px solid var(--rose);
}
.promise-item:last-child { border-right: none; }
.promise-icon {
    width: 46px;
    height: 46px;
    background: var(--petal);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
}
.promise-title {
    font-family: 'Jost', sans-serif;
    font-size: 0.7rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--text-dark);
    margin-bottom: 6px;
}
.promise-desc {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.9rem;
    color: var(--text-mid);
    line-height: 1.6;
}

/* TESTIMONIAL */
.testimonial-section { background: var(--blush); text-align: center; }
.testimonial-quote {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.3rem, 2.5vw, 1.9rem);
    font-style: italic;
    color: var(--text-dark);
    line-height: 1.6;
    max-width: 760px;
    margin: 0 auto 22px;
}
.testimonial-author {
    font-size: 0.72rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--dusty-rose);
}
.testimonial-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 28px;
}
.testimonial-dots span {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--rose);
    display: inline-block;
}
.testimonial-dots span.active { background: var(--deep-rose); }

/* ── RESPONSIVE ── */
@media (max-width: 960px) {
    .just-landed-grid { grid-template-columns: 1fr; gap: 36px; }
    .split-banner { grid-template-columns: 1fr; }
    .products-grid { grid-template-columns: 1fr 1fr; }
    .category-grid { grid-template-columns: 1fr 1fr; }
    .promise-grid { grid-template-columns: 1fr 1fr; }
    .promise-item { border-bottom: 1px solid var(--rose); }
    .amb-banner { min-height: 56vh; }
}
@media (max-width: 600px) {
    .hero { height: auto; min-height: 100svh; }
    .hero::after { background: linear-gradient(to bottom, rgba(253,232,240,0.92) 0%, rgba(253,232,240,0.7) 60%, rgba(253,232,240,0.3) 100%); }
    .hero-content { padding: 100px 24px 60px; max-width: 100%; }
    .hero h1 { font-size: clamp(2.4rem, 10vw, 3.2rem); }
    .hero p { font-size: 1.05rem; }
    .products-grid { grid-template-columns: 1fr 1fr; }
    .category-grid { grid-template-columns: 1fr 1fr; }
    .section-pad { padding: 50px 20px; }
    .promise-grid { grid-template-columns: 1fr; }
    .product-3col { grid-template-columns: 1fr 1fr; }
    .amb-banner { min-height: 50vh; padding: 30px 20px; }
    .newsletter-wrap { padding: 0 20px; }
}
</style>

<!-- ════ HERO ════ -->
<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">The Sophelia Collection — 2026</span>
        <h1>Effortless<br><em>Feminine</em><br>Elegance</h1>
        <p>Dreamy silhouettes, delicate textures, and refined femininity crafted for your most treasured moments.</p>
        <div class="hero-btns">
            <a href="shop.php" class="btn-primary">Shop Now</a>
            <a href="about.php" class="btn-outline">Our Story</a>
        </div>
    </div>
    <div class="hero-model">
        <video autoplay muted loop playsinline>
            <source src="assets/video.mp4" type="video/mp4">
        </video>
    </div>
</section>

<!-- ════ MARQUEE ════ -->
<div class="marquee-strip">
    <div class="marquee-track">
        <?php $items = ['New Arrivals', 'Outfits', 'Bags', 'Accessories', 'Free Shipping Over $150', 'Handcrafted with Love', 'Limited Edition Pieces']; ?>
        <?php for ($i = 0; $i < 3; $i++): foreach ($items as $item): ?>
            <span><?= $item ?></span>
        <?php endforeach; endfor; ?>
    </div>
</div>

<!-- ════ JUST LANDED ════ -->
<section class="section-pad">
    <div class="container">
        <div class="just-landed-grid">
            <div>
                <span class="section-eyebrow">Just Landed</span>
                <h2 class="section-title">The Aura<br>Is Coming</h2>
                <p class="section-subtitle">Discover the latest arrivals — curated for softness, romance, and effortless everyday style.</p>
                <a href="arrivals.php" class="btn-outline">Shop the Edit</a>
            </div>
            <div class="product-3col">
                <?php
                $featured = [
                    ["tag" => "Outfit",    "cat" => "outfit",    "img" => "assets/Aura%20outfit%20.png"],
                    ["tag" => "Bag",       "cat" => "bag",       "img" => "assets/Aura%20bag.png"],
                    ["tag" => "Accessory", "cat" => "accessory", "img" => "assets/Aura%20accesories%20%20.png"],
                ];
                foreach ($featured as $p): ?>
                <a href="arrivals.php" class="product-card" style="text-decoration:none;">
                    <div class="pcard-img">
                        <img src="<?= $p['img'] ?>" alt="<?= $p['tag'] ?>">
                    </div>
                    <div class="pcard-overlay">
                        <div class="pcard-tag" style="font-size:0.75rem; letter-spacing:0.25em; color:#fef1f5;"><?= $p['tag'] ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ════ AMBASSADOR BANNER ════ -->
<div class="amb-banner">
    <div class="amb-photo">
        <img src="assets/Wonyoung%201.jpg" alt="Wonyoung">
    </div>
    <div class="amb-content">
        <div class="amb-text">
            <span class="amb-eyebrow">✦ Sophelia Ambassador</span>
            <h2>Wonyoung<br><em>× Sophelia</em></h2>
            <p>Pure elegance, effortless femininity. Discover the pieces Wonyoung personally curated for the Sophelia collection.</p>
            <a href="ambassador.php" class="btn-rose">See Her Picks</a>
        </div>
    </div>
</div>

<!-- ════ CATEGORIES ════ -->
<section class="section-pad category-section">
    <div class="container">
        <div style="text-align:center; margin-bottom:46px;">
            <span class="section-eyebrow">Browse By Category</span>
            <h2 class="section-title" style="margin:0 auto;">Shop the Collection</h2>
        </div>
        <div class="category-grid">
            <?php
            $cats = [
                ["label"=>"Outfits",     "sub"=>"Dresses & Sets",     "img"=>"assets/Category%20collection%20outfit.png",      "cat"=>"outfit"],
                ["label"=>"Bags",        "sub"=>"Handbags & Clutches", "img"=>"assets/Category%20collection%20bag.png",         "cat"=>"bag"],
                ["label"=>"Accessories", "sub"=>"Hats, Shoes & More",   "img"=>"assets/Category%20collection%20accessories.png", "cat"=>"accessory"],
            ];
            foreach ($cats as $c): ?>
            <a href="shop.php?cat=<?= $c['cat'] ?>" class="cat-card">
                <div class="cat-img">
                    <img src="<?= $c['img'] ?>" alt="<?= htmlspecialchars($c['label']) ?>">
                </div>
                <div class="cat-label">
                    <strong><?= $c['label'] ?></strong>
                    <span><?= $c['sub'] ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════ SPLIT BANNER ════ -->
<div class="split-banner">
    <div class="split-panel sp-1">
        <div class="split-content">
            <h3>New Arrivals</h3>
            <p>Fresh dreamy pieces just in.</p>
            <a href="arrivals.php" class="btn-white">Shop Now</a>
        </div>
    </div>
    <div class="split-panel sp-2">
        <div class="split-content">
            <h3>Best Sellers</h3>
            <p>Loved by our community.</p>
            <a href="shop.php" class="btn-white">Shop Now</a>
        </div>
    </div>
</div>

<!-- ════ FEATURED PRODUCTS ════ -->
<section class="section-pad">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:baseline; border-bottom:1px solid var(--rose); padding-bottom:16px; margin-bottom:40px;">
            <h2 class="section-title" style="margin:0;">Our Diary</h2>
            <a href="shop.php" style="font-size:0.68rem; letter-spacing:0.18em; text-transform:uppercase; color:var(--dusty-rose); text-decoration:none;">View All</a>
        </div>
        <div class="products-grid">
            <?php
            $products = [
                ["name"=>"Ostrich Feather Trim Dress", "cat"=>"Outfit",    "price"=>"RM 85.00", "img"=>"assets/Our%20Diary%201.png",                  "badge"=>"New"],
                ["name"=>"Vintage Pearl Handbag",      "cat"=>"Bag",       "price"=>"RM 45.00", "img"=>"assets/Our%20Diary%202.png",                  "badge"=>""],
                ["name"=>"Silk Ribbon Hair Clip",      "cat"=>"Accessory", "price"=>"RM 15.00", "img"=>"assets/Our%20Diary%203.png",                  "badge"=>"Best Seller"],
            ];
            foreach ($products as $p): ?>
            <a href="about.php" class="listing-card" style="text-decoration:none;display:block;">
                <div class="listing-img-wrap">
                    <?php if ($p['badge']): ?>
                    <div class="listing-badge"><?= $p['badge'] ?></div>
                    <?php endif; ?>
                    <div class="listing-img">
                        <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="section-center-btn">
            <a href="shop.php" class="btn-primary">Place Your Order</a>
        </div>
    </div>
</section>

<!-- ════ PROMISE STRIP ════ -->
<div class="promise-strip">
    <div class="container">
        <div class="promise-grid">
            <?php
            $promises = [
                ["icon"=>'<path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path d="M16 3H8l-2 4h12l-2-4z"/>',
                 "title"=>"Gift Wrapping", "desc"=>"Every order arrives beautifully wrapped"],
                ["icon"=>'<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
                 "title"=>"3–5 Day Delivery", "desc"=>"Carefully shipped to your door"],
                ["icon"=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                 "title"=>"Secure Ordering", "desc"=>"Your information is always protected"],
                ["icon"=>'<path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>',
                 "title"=>"Made with Love", "desc"=>"Each piece handpicked with care"],
            ];
            foreach ($promises as $pr): ?>
            <div class="promise-item">
                <div class="promise-icon">
                    <svg width="20" height="20" fill="none" stroke="#d4899a" stroke-width="1.5" viewBox="0 0 24 24">
                        <?= $pr['icon'] ?>
                    </svg>
                </div>
                <div class="promise-title"><?= $pr['title'] ?></div>
                <div class="promise-desc"><?= $pr['desc'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ════ TESTIMONIAL ════ -->
<section class="section-pad testimonial-section">
    <div class="container">
        <span class="section-eyebrow" style="display:block; text-align:center;">What Our Customers Say</span>
        <blockquote class="testimonial-quote">
            "The Pink Ruffle Mini Dress is absolutely dreamy — I wore it to a garden party and received compliments all afternoon. The quality is beyond what I expected."
        </blockquote>
        <div class="testimonial-author">— Alyssa M., Kuala Lumpur</div>
    </div>
</section>

<?php include 'footer.php'; ?>
