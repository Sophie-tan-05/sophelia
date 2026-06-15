<?php
$pageTitle = "Ambassador";
function ambImgv($path) {
    $full = __DIR__ . '/' . rawurldecode($path);
    return $path . '?v=' . (file_exists($full) ? filemtime($full) : 1);
}
?>
<?php include 'header.php'; ?>

<style>
/* ── AMBASSADOR PAGE ── */

/* HERO */
.amb-hero {
    position: relative;
    min-height: 70vh;
    display: flex;
    align-items: flex-end;
    overflow: hidden;
    background: linear-gradient(160deg, #fde8f0 0%, #f5bdd0 100%);
}
.amb-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.amb-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(40,15,25,0.72) 0%, rgba(40,15,25,0.1) 55%, transparent 100%);
}
.amb-hero-content {
    position: relative;
    z-index: 2;
    padding: 60px 80px;
    max-width: 700px;
}
.amb-hero-tag {
    font-size: 0.68rem;
    letter-spacing: 0.35em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.75);
    display: block;
    margin-bottom: 14px;
}
.amb-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 5vw, 4.5rem);
    color: #fff;
    font-weight: 400;
    line-height: 1.08;
    margin-bottom: 18px;
}
.amb-hero h1 em { font-style: italic; color: #f9c8da; }
.amb-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem;
    color: rgba(255,255,255,0.8);
    line-height: 1.75;
    max-width: 480px;
    margin-bottom: 32px;
}

/* PROFILE QUOTE */
.profile-quote {
    font-family: 'Playfair Display', serif;
    font-size: clamp(0.95rem, 1.4vw, 1.1rem);
    font-style: italic;
    color: var(--text-dark);
    border-left: 2px solid var(--rose);
    padding-left: 16px;
    margin: 20px 0 8px;
    line-height: 1.65;
}
.profile-cite {
    font-size: 0.6rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    padding-left: 16px;
}

/* PICKS SECTION */
.picks-section { padding: 90px 40px; }
.container { max-width: 1280px; margin: 0 auto; }
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    border-bottom: 1px solid var(--rose);
    padding-bottom: 16px;
    margin-bottom: 48px;
}
.section-eyebrow {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    display: block;
    margin-bottom: 6px;
}
.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 2.5vw, 2.2rem);
    color: var(--text-dark);
    font-weight: 400;
    margin: 0;
}
.picks-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}
.pick-card { cursor: pointer; text-decoration: none; display: block; }
.pick-card:hover .pick-img-inner { transform: scale(1.04); }
.pick-img-wrap {
    overflow: hidden;
    margin-bottom: 16px;
    position: relative;
}
.pick-badge {
    position: absolute;
    top: 12px; left: 12px;
    background: var(--deep-rose);
    color: #fff;
    font-size: 0.6rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    padding: 4px 10px;
    z-index: 1;
}
.pick-img-inner {
    width: 100%;
    aspect-ratio: 2/3;
    position: relative;
    overflow: hidden;
    transition: transform 0.55s ease;
}
.pick-img-inner img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.pick-info { padding: 0 4px; }
.pick-cat {
    font-size: 0.62rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 5px;
}
.pick-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-dark);
    margin-bottom: 5px;
}
.pick-price {
    font-size: 0.8rem;
    color: var(--text-mid);
    letter-spacing: 0.05em;
    margin-bottom: 10px;
}
.pick-link {
    font-size: 0.65rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--dusty-rose);
}
.pick-card:hover .pick-link { color: var(--deep-rose); }
.btn-add-cart-amb {
    width: 100%;
    margin-top: 8px;
    padding: 10px 0;
    background: var(--deep-rose);
    color: #fff;
    border: none;
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.25s;
}
.btn-add-cart-amb:hover { background: var(--dusty-rose); }
.amb-added-notice {
    background: #f5e8f0;
    border: 1px solid var(--rose);
    color: var(--deep-rose);
    text-align: center;
    padding: 12px 20px;
    font-size: 0.78rem;
    letter-spacing: 0.1em;
}

/* PROFILE STRIP */
.profile-strip {
    background: var(--blush);
    padding: 70px 40px;
}
.profile-inner {
    max-width: 900px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 60px;
    align-items: center;
}
.profile-avatar {
    width: 220px;
    height: 220px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid var(--rose);
    background: linear-gradient(160deg, #fde8f0, #f5bdd0);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.profile-avatar-placeholder {
    font-size: 0.7rem;
    letter-spacing: 0.1em;
    color: var(--dusty-rose);
    text-align: center;
    padding: 20px;
}
.profile-text .amb-label {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    display: block;
    margin-bottom: 10px;
}
.profile-text h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 16px;
}
.profile-text p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-mid);
    line-height: 1.85;
    margin-bottom: 14px;
}

/* CTA */
.amb-cta {
    text-align: center;
    padding: 80px 40px;
    background: var(--cream);
    border-top: 1px solid var(--rose);
}
.amb-cta h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 12px;
}
.amb-cta p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-mid);
    margin-bottom: 30px;
}

/* RESPONSIVE */
@media (max-width: 960px) {
    .picks-grid { grid-template-columns: 1fr 1fr; }
    .profile-inner { grid-template-columns: 1fr; text-align: center; }
    .profile-avatar { margin: 0 auto; }
    .amb-hero-content { padding: 40px 30px; }
    .profile-quote { text-align: left; }
}
@media (max-width: 600px) {
    /* Hero — let model breathe, push content to very bottom */
    .amb-hero {
        min-height: 88svh;
        align-items: flex-end;
    }
    .amb-hero-img {
        object-position: 20% top;
    }
    .amb-hero::after {
        background: linear-gradient(to top, rgba(40,15,25,0.82) 0%, rgba(40,15,25,0.18) 45%, transparent 70%);
    }
    .amb-hero-content {
        padding: 28px 20px 32px;
        max-width: 100%;
        width: 100%;
    }
    .amb-hero h1 { font-size: clamp(2rem, 9vw, 3rem); margin-bottom: 10px; }
    .amb-hero p { font-size: 0.95rem; margin-bottom: 20px; }

    /* Picks */
    .picks-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
    .picks-section { padding: 40px 16px; }
    .section-header { flex-direction: column; gap: 8px; align-items: flex-start; }
    .pick-name { font-size: 0.92rem; }
    .pick-price { font-size: 0.73rem; }
    .btn-add-cart-amb { font-size: 0.58rem; padding: 9px 0; }

    /* Profile */
    .profile-strip { padding: 40px 20px; }
    .profile-inner { gap: 28px; }
    .profile-avatar {
        width: 160px;
        height: 160px;
    }
    .profile-text h2 { font-size: 1.5rem; }
    .profile-text p { font-size: 0.95rem; }
    .profile-quote { font-size: 0.88rem; }

    /* CTA */
    .amb-cta { padding: 40px 20px; }
}
@media (max-width: 400px) {
    .picks-grid { grid-template-columns: 1fr; }
    .amb-hero h1 { font-size: 2rem; }
}

/* OUTFIT MODAL */
.outfit-modal {
    display: none; position: fixed; inset: 0; z-index: 1000;
    background: rgba(40,15,25,0.55); align-items: center; justify-content: center;
    padding: 20px;
}
.outfit-modal.is-open { display: flex; }
.outfit-modal-inner {
    background: var(--cream); max-width: 860px; width: 100%; position: relative;
    border-radius: 2px; overflow: hidden; max-height: 90vh; overflow-y: auto;
    box-shadow: 0 32px 80px rgba(50,15,25,0.28);
}
.outfit-modal-close {
    position: absolute; top: 14px; right: 18px; background: none; border: none;
    font-size: 1.4rem; color: var(--text-mid); cursor: pointer; z-index: 2;
    transition: color 0.2s;
}
.outfit-modal-close:hover { color: var(--deep-rose); }
.outfit-modal-layout { display: grid; grid-template-columns: 1fr 1fr; }
.outfit-modal-hero { position: relative; aspect-ratio: 3/4; overflow: hidden; border-right: 1px solid var(--rose); }
.outfit-modal-hero img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; }
.outfit-modal-details { padding: 38px 28px 28px; display: flex; flex-direction: column; }
.outfit-modal-eyebrow { font-size: 0.6rem; letter-spacing: 0.26em; text-transform: uppercase; color: var(--dusty-rose); margin-bottom: 8px; }
.outfit-modal-name { font-family: 'Playfair Display', serif; font-size: 1.35rem; color: var(--text-dark); font-weight: 400; margin-bottom: 6px; line-height: 1.3; }
.outfit-modal-set-price { font-size: 0.82rem; color: var(--text-mid); letter-spacing: 0.04em; padding-bottom: 16px; margin-bottom: 16px; border-bottom: 1px solid var(--rose); }
.modal-pieces-heading { font-size: 0.59rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--dusty-rose); margin-bottom: 10px; }
.outfit-piece { display: grid; grid-template-columns: 60px 1fr auto; gap: 12px; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--blush); }
.outfit-piece-thumb { width: 60px; height: 60px; position: relative; overflow: hidden; flex-shrink: 0; }
.outfit-piece-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; }
.outfit-piece-name { font-family: 'Cormorant Garamond', serif; font-size: 0.95rem; color: var(--text-dark); margin-bottom: 2px; }
.outfit-piece-price { font-size: 0.72rem; color: var(--text-mid); letter-spacing: 0.04em; }
.btn-piece-add { background: none; border: 1px solid var(--rose); color: var(--text-mid); font-size: 0.59rem; letter-spacing: 0.14em; text-transform: uppercase; padding: 6px 10px; cursor: pointer; white-space: nowrap; transition: border-color 0.2s, color 0.2s; }
.btn-piece-add:hover { border-color: var(--deep-rose); color: var(--deep-rose); }
.btn-modal-set { width: 100%; background: var(--deep-rose); color: #fff; border: none; font-size: 0.68rem; letter-spacing: 0.18em; text-transform: uppercase; padding: 14px 0; cursor: pointer; margin-top: auto; padding-top: 18px; transition: background 0.2s; }
.btn-modal-set:hover { background: var(--dusty-rose); }
@media (max-width: 680px) {
    .outfit-modal-layout { grid-template-columns: 1fr; }
    .outfit-modal-hero { aspect-ratio: 4/3; border-right: none; border-bottom: 1px solid var(--rose); }
    .outfit-modal-details { padding: 22px 18px; }
}
</style>

<!-- HERO -->
<section class="amb-hero">
    <img class="amb-hero-img" src="assets/Wonyoung%203.png" alt="Wonyoung">
    <div class="amb-hero-content">
        <span class="amb-hero-tag">Sophelia Ambassador</span>
        <h1>Wonyoung<br><em>x Sophelia</em></h1>
        <p>Pure elegance, effortless femininity. Discover the pieces Wonyoung handpicked for the Sophelia collection.</p>
        <a href="#picks" class="btn-primary">Shop Her Picks</a>
    </div>
</section>

<?php if (isset($_GET['added'])): ?>
<div class="amb-added-notice">Item added to your cart — <a href="cart.php" style="color:var(--deep-rose);text-decoration:underline;">View Cart</a></div>
<?php endif; ?>

<!-- HER PICKS -->
<section class="picks-section" id="picks">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Curated by Wonyoung</span>
                <h2 class="section-title">Her Top Picks</h2>
            </div>
            <a href="shop.php" style="font-size:0.68rem; letter-spacing:0.18em; text-transform:uppercase; color:var(--dusty-rose); text-decoration:none;">View All</a>
        </div>
        <div class="picks-grid">
            <?php
            $picks = [
                [
                    'name' => 'Pink Ruffle Mini Dress', 'key' => 'Pink Ruffle Mini Dress (Outfit)',
                    'outfit_type' => 'single', 'cat' => 'Outfit', 'price' => 120.00,
                    'img' => 'assets/Wonyoung%20Top%201.png', 'badge' => "Wonyoung's Fave",
                ],
                [
                    'name' => 'Pink Bow Mini Dress', 'key' => 'Pink Bow Mini Dress (Outfit)',
                    'outfit_type' => 'single', 'cat' => 'Outfit', 'price' => 200.00,
                    'img' => 'assets/Wonyoung%20Top%202.png', 'badge' => 'Top Pick',
                ],
                [
                    'name' => 'Light Blue Shirt & Skirt Set', 'key' => 'Light Blue Shirt & Skirt Set (Outfit)',
                    'outfit_type' => 'set', 'cat' => 'Outfit', 'price' => 165.00,
                    'img' => 'assets/Wonyoung%20Top%203.png', 'badge' => '',
                    'top'    => ['name' => 'Light Blue Oxford Shirt', 'key' => 'Light Blue Oxford Shirt (Top)',  'price' => 75.00, 'img' => 'assets/b%20shirt%20.png'],
                    'bottom' => ['name' => 'Grey Pleated Skirt',      'key' => 'Grey Pleated Skirt (Bottom)',   'price' => 90.00, 'img' => 'assets/b%20skirt.png'],
                ],
            ];
            foreach ($picks as $p):
                $isSet = $p['outfit_type'] === 'set';
            ?>
            <div class="pick-card"
                 data-outfit-type="<?= $p['outfit_type'] ?>"
                 data-name="<?= htmlspecialchars($p['name']) ?>"
                 data-set-key="<?= htmlspecialchars($p['key']) ?>"
                 data-set-price="<?= $p['price'] ?>"
                 data-img="<?= ambImgv($p['img']) ?>"
                 <?php if ($isSet): ?>
                 data-top-name="<?= htmlspecialchars($p['top']['name']) ?>"
                 data-top-key="<?= htmlspecialchars($p['top']['key']) ?>"
                 data-top-price="<?= $p['top']['price'] ?>"
                 data-top-img="<?= ambImgv($p['top']['img']) ?>"
                 data-bottom-name="<?= htmlspecialchars($p['bottom']['name']) ?>"
                 data-bottom-key="<?= htmlspecialchars($p['bottom']['key']) ?>"
                 data-bottom-price="<?= $p['bottom']['price'] ?>"
                 data-bottom-img="<?= ambImgv($p['bottom']['img']) ?>"
                 <?php endif; ?>>
                <div class="pick-img-wrap">
                    <?php if ($p['badge']): ?>
                    <div class="pick-badge"><?= $p['badge'] ?></div>
                    <?php endif; ?>
                    <div class="pick-img-inner">
                        <img src="<?= ambImgv($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                </div>
                <div class="pick-info">
                    <div class="pick-cat"><?= $p['cat'] ?></div>
                    <div class="pick-name"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="pick-price">RM <?= number_format($p['price'], 2) ?><?php if ($isSet): ?> <span style="font-size:0.68rem;color:var(--text-mid);">— or buy separately</span><?php endif; ?></div>
                    <button type="button" class="btn-add-cart-amb" onclick="openOutfitModal(this.closest('.pick-card'))">View Outfit</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROFILE -->
<section class="profile-strip">
    <div class="profile-inner">
        <div class="profile-avatar">
            <img src="assets/Wonyoung%202.jpg" alt="Wonyoung">
        </div>
        <div class="profile-text">
            <span class="amb-label">Meet Our Ambassador</span>
            <h2>Wonyoung</h2>
            <p>Known for her graceful poise and effortlessly feminine style, Wonyoung embodies everything Sophelia stands for — delicate beauty, quiet confidence, and pieces that make you feel like the most elegant version of yourself.</p>
            <p>Her curated picks reflect her love for soft silhouettes, refined accessories, and outfits that feel as good as they look.</p>
            <blockquote class="profile-quote">"Femininity is not a weakness — it is the most powerful kind of grace."</blockquote>
            <cite class="profile-cite">— Wonyoung, Sophelia Ambassador</cite>
        </div>
    </div>
</section>

<!-- CTA -->
<div class="amb-cta">
    <div class="container">
        <h2>Dress Like Wonyoung</h2>
        <p>Browse the full collection and find your next favourite piece.</p>
        <a href="shop.php" class="btn-primary">Shop the Collection</a>
    </div>
</div>

<!-- HIDDEN FORM — used by outfit modal to add items to cart -->
<form id="cartAddForm" action="cart_actions.php" method="POST" style="display:none">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="product" id="cartAddProduct" value="">
    <input type="hidden" name="redirect" value="ambassador.php">
</form>

<!-- OUTFIT MODAL -->
<div id="outfitModal" class="outfit-modal" onclick="if(event.target===this)closeOutfitModal()">
    <div class="outfit-modal-inner">
        <button type="button" class="outfit-modal-close" onclick="closeOutfitModal()" aria-label="Close">&#215;</button>
        <div class="outfit-modal-layout">
            <div class="outfit-modal-hero">
                <img id="modalHeroImg" src="" alt="">
            </div>
            <div class="outfit-modal-details">
                <div class="outfit-modal-eyebrow">Sophelia — Outfit</div>
                <div class="outfit-modal-name" id="modalOutfitName"></div>
                <div class="outfit-modal-set-price" id="modalOutfitPrice"></div>
                <div id="modalPiecesSection" style="display:none">
                    <div class="modal-pieces-heading">Choose your pieces</div>
                    <div class="outfit-piece">
                        <div class="outfit-piece-thumb"><img id="modalTopImg" src="" alt=""></div>
                        <div>
                            <div class="outfit-piece-name" id="modalTopName"></div>
                            <div class="outfit-piece-price" id="modalTopPrice"></div>
                        </div>
                        <button type="button" class="btn-piece-add" id="modalTopBtn">Top Only</button>
                    </div>
                    <div class="outfit-piece">
                        <div class="outfit-piece-thumb"><img id="modalBottomImg" src="" alt=""></div>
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

<script>
function openOutfitModal(card) {
    const type = card.dataset.outfitType;
    document.getElementById('modalHeroImg').src = card.dataset.img;
    document.getElementById('modalHeroImg').alt = card.dataset.name;
    document.getElementById('modalOutfitName').textContent = card.dataset.name;
    const price = parseFloat(card.dataset.setPrice).toFixed(2);
    if (type === 'set') {
        document.getElementById('modalOutfitPrice').textContent = 'Complete set — RM ' + price;
        document.getElementById('modalPiecesSection').style.display = '';
        document.getElementById('modalTopImg').src = card.dataset.topImg;
        document.getElementById('modalTopName').textContent = card.dataset.topName;
        document.getElementById('modalTopPrice').textContent = 'RM ' + parseFloat(card.dataset.topPrice).toFixed(2);
        document.getElementById('modalTopBtn').onclick = () => addToCartFromModal(card.dataset.topKey);
        document.getElementById('modalBottomImg').src = card.dataset.bottomImg;
        document.getElementById('modalBottomName').textContent = card.dataset.bottomName;
        document.getElementById('modalBottomPrice').textContent = 'RM ' + parseFloat(card.dataset.bottomPrice).toFixed(2);
        document.getElementById('modalBottomBtn').onclick = () => addToCartFromModal(card.dataset.bottomKey);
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

<?php include 'footer.php'; ?>
