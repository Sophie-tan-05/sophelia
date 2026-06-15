<?php $pageTitle = "About Us"; ?>
<?php include 'header.php'; ?>

<style>
.page-hero {
    position: relative;
    min-height: 70vh;
    padding: 80px 40px;
    text-align: center;
    border-bottom: 1px solid var(--rose);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.page-hero video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transform: translateZ(0);
    will-change: transform;
}
.page-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(40, 15, 25, 0.42);
}
.page-hero-inner {
    position: relative;
    z-index: 2;
}
.page-hero-tag {
    font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
    color: #f5c8d8; display: block; margin-bottom: 12px;
}
.page-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3.2rem);
    color: #fff; font-weight: 400; margin-bottom: 12px;
}
.page-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem; color: rgba(255, 241, 245, 0.88); max-width: 560px; margin: 0 auto;
    line-height: 1.8;
}

.content-section { padding: 80px 40px; }
.container { max-width: 1100px; margin: 0 auto; }

.about-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 70px; align-items: center; margin-bottom: 80px;
}
.about-grid.reverse { direction: rtl; }
.about-grid.reverse > * { direction: ltr; }
.about-visual {
    aspect-ratio: 4/5;
    display: flex; align-items: center; justify-content: center;
    border-radius: 2px;
}
.about-text span {
    font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--dusty-rose); display: block; margin-bottom: 14px;
}
.about-text h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    color: var(--text-dark); font-weight: 400; line-height: 1.2; margin-bottom: 18px;
}
.about-text p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem; color: var(--text-mid); line-height: 1.85; margin-bottom: 16px;
}

.values-section {
    position: relative;
    padding: 80px 40px;
    background-image: url('assets/Value.png');
    background-size: cover;
    background-position: center;
    overflow: hidden;
}
.values-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(253, 232, 240, 0.82);
}
.values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 46px; }
.value-card {
    background: var(--cream); border: 1px solid var(--rose); padding: 32px 28px;
    text-align: center;
}
.value-icon {
    width: 52px; height: 52px; background: var(--petal); border-radius: 50%;
    display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;
}
.value-card h3 {
    font-family: 'Playfair Display', serif; font-size: 1.1rem;
    color: var(--text-dark); font-weight: 400; margin-bottom: 10px;
}
.value-card p {
    font-family: 'Cormorant Garamond', serif; font-size: 0.95rem;
    color: var(--text-mid); line-height: 1.7;
}

.sdg-section { padding: 80px 40px; background: var(--cream); border-top: 1px solid var(--rose); }
.sdg-inner {
    display: grid; grid-template-columns: auto 1fr; gap: 50px; align-items: center;
    max-width: 1100px; margin: 0 auto;
}
.sdg-text span {
    font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--dusty-rose); display: block; margin-bottom: 10px;
}
.sdg-text h2 {
    font-family: 'Playfair Display', serif; font-size: 1.8rem;
    color: var(--text-dark); font-weight: 400; margin-bottom: 14px;
}
.sdg-text p {
    font-family: 'Cormorant Garamond', serif; font-size: 1.05rem;
    color: var(--text-mid); line-height: 1.85; margin-bottom: 12px;
}

.cta-band {
    background: var(--deep-rose); padding: 60px 40px; text-align: center;
}
.cta-band h2 {
    font-family: 'Playfair Display', serif; font-size: 2rem;
    color: #fff; font-weight: 400; margin-bottom: 12px;
}
.cta-band p {
    font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;
    color: rgba(254,241,245,0.85); margin-bottom: 28px;
}
.btn-white-solid {
    display: inline-block; background: var(--main); color: var(--deep-rose);
    text-decoration: none; padding: 14px 38px;
    font-size: 0.72rem; letter-spacing: 0.2em; text-transform: uppercase;
    transition: background 0.3s;
}
.btn-white-solid:hover { background: var(--blush); }

@media (max-width: 900px) {
    .about-grid, .sdg-inner { grid-template-columns: 1fr; gap: 36px; }
    .about-grid.reverse { direction: ltr; }
    .values-grid { grid-template-columns: 1fr 1fr; }
    .content-section, .values-section, .sdg-section { padding: 50px 20px; }
    .page-hero { padding: 60px 20px; }
}
@media (max-width: 600px) {
    .values-grid { grid-template-columns: 1fr 1fr; }
    .page-hero h1 { font-size: clamp(2rem, 9vw, 3rem); }
    .page-hero p { font-size: 1rem; }
}
@media (max-width: 400px) {
    .values-grid { grid-template-columns: 1fr; }
}
</style>

<!-- PAGE HERO -->
<div class="page-hero">
    <video autoplay muted loop playsinline>
        <source src="assets/about%20.mp4" type="video/mp4">
    </video>
    <div class="page-hero-inner">
        <span class="page-hero-tag">Our Story</span>
        <h1>About Sophelia</h1>
        <p>Born from a love of beauty fashion and a dream of making every woman feel effortlessly elegant.</p>
    </div>
</div>

<!-- ABOUT SECTIONS -->
<section class="content-section" id="our-story">
    <div class="container">

        <div class="about-grid">
            <div class="about-visual" style="overflow:hidden;">
                <img src="assets/About%2033.png" alt="A Dream Wrapped in Rose Petals" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div class="about-text">
                <span>How It Began</span>
                <h2>A Dream Wrapped<br>in Rose Petals</h2>
                <p>Sophielia was born from a simple belief: every woman deserves to feel beautiful, effortlessly. What started as a passion for curating dreamy feminine fashion has grown into a beloved boutique collection.</p>
                <p>We hand-pick every piece — from the Pink Ruffle Mini Dress to our delicate Rose Cat-Eye Sunglasses — with a single question in mind: <em>does this spark joy?</em></p>
            </div>
        </div>

        <div class="about-grid reverse">
            <div class="about-visual" style="overflow:hidden;">
                <img src="assets/About%2022.png" alt="Curated With Intention" style="width:100%;height:100%;object-fit:cover;object-position:center 2%;">
            </div>
            <div class="about-text">
                <span>Our Process</span>
                <h2>Curated With<br>Intention</h2>
                <p>Every item in our collection is thoughtfully selected and ordered through our streamlined digital platform — making it easy for you to browse, choose, and receive your favourites without leaving home.</p>
                <p>Our online ordering system is built with simplicity and security in mind, using modern web technology to ensure your data is always handled with care.</p>
                <a href="shop.php" class="btn-outline" style="text-decoration:none; margin-top:8px; display:inline-block;">Browse the Collection</a>
            </div>
        </div>

    </div>
</section>

<!-- VALUES -->
<section class="values-section" id="our-values">
    <div class="container" style="text-align:center; position:relative; z-index:1;">
        <span style="font-size:0.68rem; letter-spacing:0.3em; text-transform:uppercase; color:var(--dusty-rose); display:block; margin-bottom:10px;">What We Stand For</span>
        <h2 style="font-family:'Playfair Display',serif; font-size:2rem; color:var(--text-dark); font-weight:400;">Our Values</h2>
    </div>
    <div class="container" style="position:relative; z-index:1;">
        <div class="values-grid">
            <?php
            $values = [
                ["icon"=>'<path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>',
                 "title"=>"Crafted with Love",    "desc"=>"Every piece is hand-selected with genuine care for quality and femininity."],
                ["icon"=>'<circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>',
                 "title"=>"Timeless Style",        "desc"=>"We believe in fashion that transcends trends — beautiful today, beautiful always."],
                ["icon"=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                 "title"=>"Your Privacy First",    "desc"=>"Your personal information is handled securely and never shared with third parties."],
            ];
            foreach ($values as $v): ?>
            <div class="value-card">
                <div class="value-icon">
                    <svg width="22" height="22" fill="none" stroke="#d4899a" stroke-width="1.5" viewBox="0 0 24 24">
                        <?= $v['icon'] ?>
                    </svg>
                </div>
                <h3><?= $v['title'] ?></h3>
                <p><?= $v['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SDG 8 SECTION -->
<section class="sdg-section">
    <div class="sdg-inner">
        <img src="assets/sdg8.png" alt="SDG 8 – Decent Work and Economic Growth" width="150" height="150" style="border-radius:4px;flex-shrink:0;">
        <div class="sdg-text">
            <span>Supporting the UN Sustainable Development Goals</span>
            <h2>SDG 8: Decent Work &amp; Economic Growth</h2>
            <p>Sophielia is more than a boutique — it's a demonstration of how digital tools empower small fashion entrepreneurs to grow their businesses, reach more customers, and contribute meaningfully to the economy.</p>
            <p>By operating online, we reduce barriers to entry for micro-enterprises in the fashion sector, support flexible work, and help small sellers participate in the digital economy — all core aims of SDG 8.</p>
        </div>
    </div>
</section>

<!-- CTA BAND -->
<div class="cta-band">
    <h2>Ready to Find Your Favourite Piece?</h2>
    <p>Explore our Sophelia Collection and place your order today.</p>
    <a href="shop.php" class="btn-white-solid">Shop Now</a>
</div>

<?php include 'footer.php'; ?>
