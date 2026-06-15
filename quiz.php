<?php $pageTitle = "Style Quiz"; ?>
<?php include 'header.php'; ?>

<style>
/* ── STYLE QUIZ PAGE ── */

.quiz-hero {
    position: relative;
    text-align: center;
    padding: 70px 20px 56px;
    border-bottom: 1px solid var(--rose);
    overflow: hidden;
    min-height: 52vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.quiz-hero video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 25%;
}
.quiz-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(253, 232, 240, 0.72);
}
.quiz-hero-inner {
    position: relative;
    z-index: 2;
}
.quiz-hero .eyebrow {
    font-size: 0.68rem;
    letter-spacing: 0.35em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    display: block;
    margin-bottom: 14px;
}
.quiz-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3.2rem);
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 14px;
}
.quiz-hero h1 em { font-style: italic; color: var(--deep-rose); }
.quiz-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem;
    color: var(--text-mid);
    max-width: 460px;
    margin: 0 auto;
    line-height: 1.8;
}

.quiz-wrap {
    min-height: 60vh;
    background: var(--cream);
    padding: 56px 20px 100px;
}

/* PROGRESS */
.quiz-progress {
    max-width: 560px;
    margin: 0 auto 52px;
}
.progress-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
}
.progress-line {
    flex: 1;
    height: 1px;
    background: var(--rose);
    transition: background 0.35s;
}
.progress-line.done { background: var(--dusty-rose); }
.step-dot {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid var(--rose);
    background: var(--cream);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    letter-spacing: 0.04em;
    color: var(--text-mid);
    font-family: 'Jost', sans-serif;
    flex-shrink: 0;
    transition: all 0.35s;
}
.step-dot.active {
    background: var(--deep-rose);
    border-color: var(--deep-rose);
    color: #fff;
}
.step-dot.done {
    background: var(--dusty-rose);
    border-color: var(--dusty-rose);
    color: #fff;
}
.progress-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.58rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-mid);
    padding: 0 6px;
}

/* QUIZ STEPS */
.quiz-container { max-width: 760px; margin: 0 auto; }
.quiz-step { display: none; }
.quiz-step.active { display: block; }

.quiz-question {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.3rem, 2.5vw, 1.85rem);
    color: var(--text-dark);
    font-weight: 400;
    text-align: center;
    margin-bottom: 8px;
}
.quiz-sub {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-mid);
    text-align: center;
    margin-bottom: 36px;
}

/* OPTION CARDS */
.quiz-options {
    display: grid;
    gap: 14px;
}
.quiz-options.col-2 { grid-template-columns: 1fr 1fr; }
.quiz-options.col-3 { grid-template-columns: repeat(3, 1fr); }
.quiz-options.col-4 { grid-template-columns: repeat(2, 1fr); }

.quiz-option {
    border: 1px solid var(--rose);
    background: #fff;
    padding: 22px 16px;
    cursor: pointer;
    text-align: center;
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    -webkit-user-select: none;
    user-select: none;
}
.quiz-option:hover { border-color: var(--dusty-rose); background: var(--petal); }
.quiz-option.selected {
    border-color: var(--deep-rose);
    background: linear-gradient(135deg, #fde8f0, #ffd6e7);
}
.quiz-option-icon { font-size: 1.9rem; line-height: 1; }
.quiz-option-icon img { width: 48px; height: 48px; object-fit: contain; display: block; }
.quiz-option-label {
    font-family: 'Playfair Display', serif;
    font-size: 0.94rem;
    color: var(--text-dark);
    font-weight: 400;
}
.quiz-option-desc {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.83rem;
    color: var(--text-mid);
    line-height: 1.4;
}

/* NAV BUTTONS */
.quiz-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 36px;
    gap: 16px;
}
.quiz-back {
    font-size: 0.68rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    background: none;
    border: none;
    cursor: pointer;
    padding: 10px 0;
    font-family: 'Jost', sans-serif;
    transition: color 0.2s;
    white-space: nowrap;
}
.quiz-back:hover { color: var(--deep-rose); }
.quiz-next {
    background: var(--deep-rose);
    color: #fff;
    border: none;
    padding: 14px 40px;
    font-family: 'Jost', sans-serif;
    font-size: 0.72rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s;
    flex: 1;
    max-width: 300px;
    margin-left: auto;
}
.quiz-next:hover { background: var(--dusty-rose); }
.quiz-next:disabled { opacity: 0.38; cursor: not-allowed; }

/* RESULTS */
.quiz-results { display: none; }
.results-header { text-align: center; margin-bottom: 48px; }
.results-header .eyebrow {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    display: block;
    margin-bottom: 10px;
}
.results-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 10px;
}
.results-header p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.02rem;
    color: var(--text-mid);
}

.looks-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
}
.look-card {
    border: 1px solid var(--rose);
    background: #fff;
    overflow: hidden;
}
.look-tag {
    background: var(--deep-rose);
    color: #fff;
    font-size: 0.6rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    padding: 7px 16px;
    text-align: center;
    font-family: 'Jost', sans-serif;
}
.look-items {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1px;
    background: var(--rose);
    border-bottom: 1px solid var(--rose);
}
.look-item {
    background: #fff;
    padding: 12px 8px;
    text-align: center;
}
.look-item img {
    width: 100%;
    aspect-ratio: 2/3;
    object-fit: cover;
    object-position: top center;
    display: block;
    margin-bottom: 8px;
}
.look-item-cat {
    font-size: 0.55rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 4px;
}
.look-item-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.8rem;
    color: var(--text-dark);
    line-height: 1.3;
    margin-bottom: 3px;
}
.look-item-price {
    font-size: 0.65rem;
    color: var(--text-mid);
    letter-spacing: 0.04em;
}
.look-info { padding: 20px 20px 0; }
.look-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 7px;
}
.look-desc {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.94rem;
    color: var(--text-mid);
    line-height: 1.65;
    margin-bottom: 14px;
}
.look-total {
    font-size: 0.75rem;
    color: var(--text-mid);
    letter-spacing: 0.04em;
    margin-bottom: 18px;
    padding-top: 12px;
    border-top: 1px solid var(--rose);
}
.look-total strong { color: var(--deep-rose); }
.look-item-add {
    margin-top: 7px;
    width: 100%;
    background: none;
    border: 1px solid var(--rose);
    color: var(--text-mid);
    font-family: 'Jost', sans-serif;
    font-size: 0.55rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 5px 4px;
    cursor: pointer;
    transition: border-color 0.2s, color 0.2s, background 0.2s;
}
.look-item-add:hover { border-color: var(--deep-rose); color: var(--deep-rose); background: var(--blush); }
.look-item-add.added { background: var(--deep-rose); color: #fff; border-color: var(--deep-rose); }
.look-cta {
    display: block;
    text-align: center;
    background: var(--deep-rose);
    color: #fff;
    text-decoration: none;
    padding: 14px;
    font-family: 'Jost', sans-serif;
    font-size: 0.68rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    transition: background 0.2s;
    margin: 0 20px 8px;
    border: none;
    cursor: pointer;
    width: calc(100% - 40px);
}
.look-cta:hover { background: var(--dusty-rose); }
.look-cta-secondary {
    display: block;
    text-align: center;
    background: none;
    color: var(--dusty-rose);
    text-decoration: none;
    padding: 10px 14px;
    font-family: 'Jost', sans-serif;
    font-size: 0.63rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    transition: color 0.2s;
    margin: 0 20px 20px;
    border: 1px solid var(--rose);
    cursor: pointer;
    width: calc(100% - 40px);
}
.look-cta-secondary:hover { color: var(--deep-rose); border-color: var(--deep-rose); }
.quiz-added-notice {
    display: none;
    background: #f5e8f0;
    border: 1px solid var(--rose);
    color: var(--deep-rose);
    text-align: center;
    padding: 12px 20px;
    font-size: 0.78rem;
    letter-spacing: 0.1em;
    margin-bottom: 20px;
}

.quiz-retry {
    text-align: center;
    margin-top: 44px;
}
.quiz-retry button {
    background: none;
    border: 1px solid var(--rose);
    color: var(--dusty-rose);
    padding: 13px 36px;
    font-family: 'Jost', sans-serif;
    font-size: 0.68rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s;
}
.quiz-retry button:hover { border-color: var(--dusty-rose); background: var(--petal); }

/* ── ANIMATIONS ── */
@keyframes stepSlideIn {
    from { opacity: 0; transform: translateX(26px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes stepSlideBack {
    from { opacity: 0; transform: translateX(-26px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes optionPop {
    0%   { transform: scale(1); }
    42%  { transform: scale(1.055); }
    100% { transform: scale(1); }
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}
.quiz-step.active             { animation: stepSlideIn   0.38s ease both; }
.quiz-step.anim-back.active   { animation: stepSlideBack 0.38s ease both; }
.quiz-option.pop              { animation: optionPop 0.28s ease; }
.look-card                    { opacity: 0; animation: fadeUp 0.48s ease both; }

/* RESPONSIVE */
@media (max-width: 700px) {
    .looks-grid { grid-template-columns: 1fr 1fr; }
    .quiz-options.col-3 { grid-template-columns: 1fr 1fr; }
    .quiz-section { padding: 40px 20px; }
    .quiz-hero { padding: 50px 20px; }
}
@media (max-width: 480px) {
    .quiz-options.col-3,
    .quiz-options.col-4 { grid-template-columns: 1fr 1fr; }
    .looks-grid { grid-template-columns: 1fr; }
    .quiz-hero h1 { font-size: clamp(1.8rem, 8vw, 2.5rem); }
}
</style>

<!-- HERO -->
<div class="quiz-hero">
    <video autoplay muted loop playsinline>
        <source src="assets/Style%20Quiz.mp4" type="video/mp4">
    </video>
    <div class="quiz-hero-inner">
        <span class="eyebrow">Sophelia Style Finder</span>
        <h1>Find Your <em>Perfect Look</em></h1>
        <p>Answer 4 quick questions and we'll put together two complete outfits just for you.</p>
    </div>
</div>

<div class="quiz-wrap">

    <!-- PROGRESS INDICATOR -->
    <div class="quiz-progress" id="quiz-progress">
        <div class="progress-steps">
            <div class="step-dot active" id="dot-1">1</div>
            <div class="progress-line" id="line-1"></div>
            <div class="step-dot" id="dot-2">2</div>
            <div class="progress-line" id="line-2"></div>
            <div class="step-dot" id="dot-3">3</div>
            <div class="progress-line" id="line-3"></div>
            <div class="step-dot" id="dot-4">4</div>
        </div>
        <div class="progress-labels">
            <span>Occasion</span>
            <span>Vibe</span>
            <span>Colour</span>
            <span>Budget</span>
        </div>
    </div>

    <div class="quiz-container">

        <!-- STEP 1: OCCASION -->
        <div class="quiz-step active" id="step-1">
            <p class="quiz-question">What's the occasion?</p>
            <p class="quiz-sub">Tell us where you're headed today.</p>
            <div class="quiz-options col-4">
                <div class="quiz-option" data-q="occasion" data-v="date">
                    <span class="quiz-option-icon"><img src="assets/Style1.png" alt="Date Night" style="width:90px;height:90px;"></span>
                    <span class="quiz-option-label">Date Night</span>
                    <span class="quiz-option-desc">Dinner, movies, something romantic</span>
                </div>
                <div class="quiz-option" data-q="occasion" data-v="casual">
                    <span class="quiz-option-icon"><img src="assets/Style2.png" alt="Casual Outing" style="width:90px;height:90px;"></span>
                    <span class="quiz-option-label">Casual Outing</span>
                    <span class="quiz-option-desc">Shopping, strolls, everyday life</span>
                </div>
                <div class="quiz-option" data-q="occasion" data-v="brunch">
                    <span class="quiz-option-icon"><img src="assets/Style4.png" alt="Brunch" style="width:90px;height:90px;"></span>
                    <span class="quiz-option-label">Brunch</span>
                    <span class="quiz-option-desc">Café days, brunch with friends</span>
                </div>
                <div class="quiz-option" data-q="occasion" data-v="party">
                    <span class="quiz-option-icon"><img src="assets/Style3.png" alt="Party Night" style="width:90px;height:90px;"></span>
                    <span class="quiz-option-label">Party Night</span>
                    <span class="quiz-option-desc">Events, celebrations, nights out</span>
                </div>
            </div>
            <div class="quiz-nav">
                <span></span>
                <button class="quiz-next" id="next-1" disabled onclick="goNext(1)">Next →</button>
            </div>
        </div>

        <!-- STEP 2: VIBE -->
        <div class="quiz-step" id="step-2">
            <p class="quiz-question">What's your style vibe?</p>
            <p class="quiz-sub">Choose the energy you want to give off.</p>
            <div class="quiz-options col-3">
                <div class="quiz-option" data-q="vibe" data-v="romantic">
                    <span class="quiz-option-icon">🎀</span>
                    <span class="quiz-option-label">Soft & Romantic</span>
                    <span class="quiz-option-desc">Dreamy, delicate, feminine</span>
                </div>
                <div class="quiz-option" data-q="vibe" data-v="chic">
                    <span class="quiz-option-icon">💎</span>
                    <span class="quiz-option-label">Chic & Polished</span>
                    <span class="quiz-option-desc">Refined, elegant, put-together</span>
                </div>
                <div class="quiz-option" data-q="vibe" data-v="playful">
                    <span class="quiz-option-icon">🌈</span>
                    <span class="quiz-option-label">Cute & Playful</span>
                    <span class="quiz-option-desc">Fun, youthful, expressive</span>
                </div>
            </div>
            <div class="quiz-nav">
                <button class="quiz-back" onclick="goBack(2)">← Back</button>
                <button class="quiz-next" id="next-2" disabled onclick="goNext(2)">Next →</button>
            </div>
        </div>

        <!-- STEP 3: COLOUR -->
        <div class="quiz-step" id="step-3">
            <p class="quiz-question">What's your colour mood?</p>
            <p class="quiz-sub">Pick the palette that speaks to you.</p>
            <div class="quiz-options col-3">
                <div class="quiz-option" data-q="color" data-v="pink">
                    <span class="quiz-option-icon">🌸</span>
                    <span class="quiz-option-label">Pretty Pink</span>
                    <span class="quiz-option-desc">Blush, rose, soft pink tones</span>
                </div>
                <div class="quiz-option" data-q="color" data-v="cream">
                    <span class="quiz-option-icon">🤍</span>
                    <span class="quiz-option-label">Cream & White</span>
                    <span class="quiz-option-desc">Ivory, off-white, neutral elegance</span>
                </div>
                <div class="quiz-option" data-q="color" data-v="mixed">
                    <span class="quiz-option-icon">🌿</span>
                    <span class="quiz-option-label">Mixed & Fresh</span>
                    <span class="quiz-option-desc">Blues, stripes, prints, pops of colour</span>
                </div>
            </div>
            <div class="quiz-nav">
                <button class="quiz-back" onclick="goBack(3)">← Back</button>
                <button class="quiz-next" id="next-3" disabled onclick="goNext(3)">Next →</button>
            </div>
        </div>

        <!-- STEP 4: BUDGET -->
        <div class="quiz-step" id="step-4">
            <p class="quiz-question">What's your budget for a complete look?</p>
            <p class="quiz-sub">We'll find something beautiful within your range.</p>
            <div class="quiz-options col-3">
                <div class="quiz-option" data-q="budget" data-v="low">
                    <span class="quiz-option-icon">🌼</span>
                    <span class="quiz-option-label">Under RM 700</span>
                    <span class="quiz-option-desc">Budget-friendly but still gorgeous</span>
                </div>
                <div class="quiz-option" data-q="budget" data-v="mid">
                    <span class="quiz-option-icon">🌷</span>
                    <span class="quiz-option-label">RM 700 – RM 950</span>
                    <span class="quiz-option-desc">A little treat for yourself</span>
                </div>
                <div class="quiz-option" data-q="budget" data-v="any">
                    <span class="quiz-option-icon">💫</span>
                    <span class="quiz-option-label">No Limit</span>
                    <span class="quiz-option-desc">Show me the most beautiful pieces!</span>
                </div>
            </div>
            <div class="quiz-nav">
                <button class="quiz-back" onclick="goBack(4)">← Back</button>
                <button class="quiz-next" id="next-4" disabled onclick="showResults()">See My Looks ✨</button>
            </div>
        </div>

        <!-- RESULTS -->
        <div class="quiz-results" id="quiz-results">
            <div class="results-header">
                <span class="eyebrow">Your Sophelia Looks</span>
                <h2>We found your perfect match ✨</h2>
                <p>Two curated looks picked just for you — outfit, bag, and accessory all included.</p>
            </div>
            <div class="quiz-added-notice" id="quiz-added-notice">Items added to your cart! <a href="cart.php" style="color:var(--deep-rose);text-decoration:underline;">View Cart</a></div>
            <div class="looks-grid" id="looks-grid"></div>
            <div class="quiz-retry">
                <button onclick="restartQuiz()">Retake the Quiz</button>
            </div>
        </div>

    </div><!-- /quiz-container -->
</div><!-- /quiz-wrap -->

<script>
var answers = {};

var looks = [
    {
        name: "The Dreamy Date",
        desc: "Soft and romantic — made for your most special evening.",
        outfit: { name: "Pink Ruffle Mini Dress",  price: "RM 120.00", img: "assets/model%20a.png",         cat: "Outfit",    key: "Pink Ruffle Mini Dress (Outfit)" },
        bag:    { name: "Chain Strap Mini Bag",     price: "RM 666.00", img: "assets/bag%20e.png",           cat: "Bag",       key: "Chain Strap Mini Bag (Bag)" },
        acc:    { name: "Crystal Shine Hairband",   price: "RM 123.00", img: "assets/Hairband%20d.png",      cat: "Accessory", key: "Crystal Shine Hairband (Accessory)" },
        total: 909,
        tags: { occasion: ["date"], vibe: ["romantic"], color: ["pink"], budget: ["mid","any"] }
    },
    {
        name: "The Soft Brunch",
        desc: "Feminine and fresh — perfect for a leisurely morning out.",
        outfit: { name: "Pink Bow Mini Dress", price: "RM 200.00", img: "assets/model%20d%20.png",  cat: "Outfit",    key: "Pink Bow Mini Dress (Outfit)" },
        bag:    { name: "Floral Handbag",      price: "RM 560.00", img: "assets/bag%20d.png",        cat: "Bag",       key: "Floral Handbag (Bag)" },
        acc:    { name: "Pinssy Hair Clip",    price: "RM 88.00",  img: "assets/hairclip%20a.png",   cat: "Accessory", key: "Pinssy Hair Clip (Accessory)" },
        total: 848,
        tags: { occasion: ["brunch","casual"], vibe: ["romantic","playful"], color: ["pink"], budget: ["mid","any"] }
    },
    {
        name: "The Elegant Edit",
        desc: "Polished and refined — for when you want to leave an impression.",
        outfit: { name: "Cream Tweed & Bubble Skirt Set", price: "RM 220.00", img: "assets/model%20f.png",        cat: "Outfit",    key: "Cream Tweed & Bubble Skirt Set (Outfit)" },
        bag:    { name: "Embroidered Flap Bag",            price: "RM 458.00", img: "assets/bag%20f.png",          cat: "Bag",       key: "Embroidered Flap Bag (Bag)" },
        acc:    { name: "Rose Cat-Eye Sunglasses",         price: "RM 333.00", img: "assets/F%20sunglasses.png",   cat: "Accessory", key: "Rose Cat-Eye Sunglasses (Accessory)" },
        total: 1011,
        tags: { occasion: ["brunch","date"], vibe: ["chic"], color: ["cream"], budget: ["any"] }
    },
    {
        name: "The Casual Chic",
        desc: "Effortlessly put-together for everyday elegant moments.",
        outfit: { name: "Light Blue Shirt & Skirt Set", price: "RM 165.00", img: "assets/B%20model%20.png", cat: "Outfit",    key: "Light Blue Shirt & Skirt Set (Outfit)" },
        bag:    { name: "Bloom Tote Bag",               price: "RM 255.00", img: "assets/bag%20b.png",      cat: "Bag",       key: "Bloom Tote Bag (Bag)" },
        acc:    { name: "Dreamy Knit",                  price: "RM 99.00",  img: "assets/hat%20c.png",      cat: "Accessory", key: "Dreamy Knit (Accessory)" },
        total: 519,
        tags: { occasion: ["casual","brunch"], vibe: ["chic","playful"], color: ["mixed","cream"], budget: ["low","mid","any"] }
    },
    {
        name: "The Fun Girl",
        desc: "Playful and bright — your energy says it all.",
        outfit: { name: "Striped Polo & Cargo Set", price: "RM 188.00", img: "assets/model%20e.png", cat: "Outfit",    key: "Striped Polo & Cargo Set (Outfit)" },
        bag:    { name: "Straw Whity Bag",          price: "RM 356.00", img: "assets/bag%20c.png",   cat: "Bag",       key: "Straw Whity Bag (Bag)" },
        acc:    { name: "Blue Phelia Cap",           price: "RM 178.00", img: "assets/cap%20b.png",   cat: "Accessory", key: "Blue Phelia Cap (Accessory)" },
        total: 722,
        tags: { occasion: ["casual"], vibe: ["playful"], color: ["mixed"], budget: ["mid","any"] }
    },
    {
        name: "The Night Queen",
        desc: "Bold and captivating — all eyes will be on you.",
        outfit: { name: "Black Puff Sleeve & Ruffle Skirt Set", price: "RM 170.00", img: "assets/model%20c.png",      cat: "Outfit",    key: "Black Puff Sleeve & Ruffle Skirt Set (Outfit)" },
        bag:    { name: "Miussy Handbag",                       price: "RM 350.00", img: "assets/bag%20a.png",         cat: "Bag",       key: "Miussy Handbag (Bag)" },
        acc:    { name: "Rose Cat-Eye Sunglasses",              price: "RM 333.00", img: "assets/F%20sunglasses.png",  cat: "Accessory", key: "Rose Cat-Eye Sunglasses (Accessory)" },
        total: 853,
        tags: { occasion: ["party","date"], vibe: ["chic","romantic"], color: ["mixed"], budget: ["mid","any"] }
    },
    {
        name: "The Pastel Princess",
        desc: "Dreamy and delicate — sweetness in every detail.",
        outfit: { name: "Pink Bow Mini Dress",   price: "RM 200.00", img: "assets/model%20d%20.png",  cat: "Outfit",    key: "Pink Bow Mini Dress (Outfit)" },
        bag:    { name: "Straw Whity Bag",        price: "RM 356.00", img: "assets/bag%20c.png",       cat: "Bag",       key: "Straw Whity Bag (Bag)" },
        acc:    { name: "Crystal Shine Hairband", price: "RM 123.00", img: "assets/Hairband%20d.png",  cat: "Accessory", key: "Crystal Shine Hairband (Accessory)" },
        total: 679,
        tags: { occasion: ["date","brunch","party"], vibe: ["romantic","playful"], color: ["pink","cream"], budget: ["low","mid","any"] }
    },
    {
        name: "The Glam Babe",
        desc: "Stylish and polished — because you always bring your best.",
        outfit: { name: "Light Blue Shirt & Skirt Set", price: "RM 165.00", img: "assets/B%20model%20.png",   cat: "Outfit",    key: "Light Blue Shirt & Skirt Set (Outfit)" },
        bag:    { name: "Bloom Tote Bag",               price: "RM 255.00", img: "assets/bag%20b.png",         cat: "Bag",       key: "Bloom Tote Bag (Bag)" },
        acc:    { name: "Pinssy Hair Clip",              price: "RM 88.00",  img: "assets/hairclip%20a.png",   cat: "Accessory", key: "Pinssy Hair Clip (Accessory)" },
        total: 508,
        tags: { occasion: ["casual","brunch"], vibe: ["playful","romantic"], color: ["mixed","pink"], budget: ["low","mid","any"] }
    }
];

/* Option click handler */
document.querySelectorAll('.quiz-option').forEach(function(opt) {
    opt.addEventListener('click', function() {
        var q = this.dataset.q;
        var v = this.dataset.v;
        document.querySelectorAll('[data-q="' + q + '"]').forEach(function(o) {
            o.classList.remove('selected');
        });
        this.classList.add('selected');
        /* pop animation — force reflow so it replays even if re-selected */
        var self = this;
        self.classList.remove('pop');
        void self.offsetWidth;
        self.classList.add('pop');
        answers[q] = v;
        var stepMap = { occasion: 1, vibe: 2, color: 3, budget: 4 };
        var btn = document.getElementById('next-' + stepMap[q]);
        if (btn) btn.disabled = false;
    });
});

function goNext(step) {
    document.getElementById('step-' + step).classList.remove('active');
    var next = document.getElementById('step-' + (step + 1));
    next.classList.remove('anim-back');   /* ensure forward direction */
    void next.offsetWidth;               /* reflow to restart animation */
    next.classList.add('active');
    updateDots(step + 1);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goBack(step) {
    document.getElementById('step-' + step).classList.remove('active');
    var prev = document.getElementById('step-' + (step - 1));
    prev.classList.add('anim-back');     /* trigger slide-from-left */
    void prev.offsetWidth;
    prev.classList.add('active');
    updateDots(step - 1);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateDots(active) {
    for (var i = 1; i <= 4; i++) {
        var dot = document.getElementById('dot-' + i);
        dot.classList.remove('active', 'done');
        if (i < active) dot.classList.add('done');
        else if (i === active) dot.classList.add('active');
    }
    for (var j = 1; j <= 3; j++) {
        var line = document.getElementById('line-' + j);
        line.classList.toggle('done', j < active);
    }
}

function scoreLook(look) {
    var score = 0;
    /* Budget is a hard filter — only score occasion, vibe, color */
    ['occasion','vibe','color'].forEach(function(k) {
        if (answers[k] && look.tags[k] && look.tags[k].indexOf(answers[k]) !== -1) score++;
    });
    return score;
}

function showResults() {
    /* Hard-filter by budget first, then rank by occasion+vibe+color */
    var eligible = looks
        .map(function(l, i) { return { idx: i, look: l }; })
        .filter(function(item) {
            return !answers.budget || item.look.tags.budget.indexOf(answers.budget) !== -1;
        });

    /* Fallback: if somehow nothing passes, use all looks */
    if (eligible.length === 0) eligible = looks.map(function(l, i) { return { idx: i, look: l }; });

    var scored = eligible.map(function(item) {
        return { idx: item.idx, score: scoreLook(item.look) };
    });
    scored.sort(function(a, b) { return b.score - a.score; });

    /* Pick top 2 — ensure different outfits if possible */
    var first = scored[0].idx;
    var second = -1;
    for (var i = 1; i < scored.length; i++) {
        if (looks[scored[i].idx].outfit.name !== looks[first].outfit.name) {
            second = scored[i].idx;
            break;
        }
    }
    if (second === -1) second = scored[1].idx;

    var grid = document.getElementById('looks-grid');
    grid.innerHTML = '';
    [first, second].forEach(function(idx, pos) {
        var l = looks[idx];
        var label = pos === 0 ? 'Look One' : 'Look Two';
        var delay = pos === 0 ? '0.1s' : '0.28s';
        var allKeys = JSON.stringify([l.outfit.key, l.bag.key, l.acc.key]);
        grid.innerHTML +=
            '<div class="look-card" style="animation-delay:' + delay + '">' +
            '<div class="look-tag">' + label + '</div>' +
            '<div class="look-items">' +
            renderItem(l.outfit) + renderItem(l.bag) + renderItem(l.acc) +
            '</div>' +
            '<div class="look-info">' +
            '<div class="look-name">' + l.name + '</div>' +
            '<div class="look-desc">' + l.desc + '</div>' +
            '<div class="look-total">Complete look: <strong>RM ' + l.total.toFixed(2) + '</strong></div>' +
            '</div>' +
            '<button class="look-cta" data-keys=\'' + allKeys + '\' onclick="addAllToCart(this)">Add Complete Look to Cart</button>' +
            '<a href="shop.php" class="look-cta-secondary">Browse Shop</a>' +
            '</div>';
    });

    document.getElementById('quiz-progress').style.display = 'none';
    for (var s = 1; s <= 4; s++) {
        document.getElementById('step-' + s).style.display = 'none';
    }
    document.getElementById('quiz-results').style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderItem(item) {
    return '<div class="look-item">' +
        '<img src="' + item.img + '" alt="' + item.name + '">' +
        '<div class="look-item-cat">' + item.cat + '</div>' +
        '<div class="look-item-name">' + item.name + '</div>' +
        '<div class="look-item-price">' + item.price + '</div>' +
        '<button class="look-item-add" data-key="' + item.key + '" onclick="addToCartQuiz(this)">+ Add</button>' +
        '</div>';
}

function addToCartQuiz(btn) {
    var key = btn.getAttribute('data-key');
    var fd = new FormData();
    fd.append('action', 'add');
    fd.append('product', key);
    fd.append('quantity', '1');
    fd.append('redirect', 'quiz.php');
    btn.disabled = true;
    fetch('cart_actions.php', { method: 'POST', body: fd, redirect: 'follow' })
        .then(function() {
            btn.textContent = '✓ Added';
            btn.classList.add('added');
        })
        .catch(function() {
            btn.disabled = false;
        });
}

function addAllToCart(btn) {
    var keys = JSON.parse(btn.getAttribute('data-keys'));
    btn.disabled = true;
    btn.textContent = 'Adding...';
    var promises = keys.map(function(key) {
        var fd = new FormData();
        fd.append('action', 'add');
        fd.append('product', key);
        fd.append('quantity', '1');
        fd.append('redirect', 'quiz.php');
        return fetch('cart_actions.php', { method: 'POST', body: fd, redirect: 'follow' });
    });
    Promise.all(promises).then(function() {
        btn.textContent = '✓ Added to Cart';
        var notice = document.getElementById('quiz-added-notice');
        if (notice) { notice.style.display = 'block'; }
        /* Update cart badge count */
        var badge = document.querySelector('.cart-badge');
        if (badge) {
            badge.textContent = (parseInt(badge.textContent) || 0) + keys.length;
        } else {
            var cartLink = document.querySelector('.cart-nav-link');
            if (cartLink) {
                var newBadge = document.createElement('span');
                newBadge.className = 'cart-badge';
                newBadge.textContent = keys.length;
                cartLink.appendChild(newBadge);
            }
        }
    }).catch(function() {
        btn.disabled = false;
        btn.textContent = 'Add Complete Look to Cart';
        btn.setAttribute('data-keys', JSON.stringify(keys));
    });
}

function restartQuiz() {
    answers = {};
    document.querySelectorAll('.quiz-option').forEach(function(o) { o.classList.remove('selected'); });
    document.querySelectorAll('.quiz-next').forEach(function(b) { b.disabled = true; });
    document.getElementById('quiz-progress').style.display = '';
    document.getElementById('quiz-results').style.display = 'none';
    for (var s = 1; s <= 4; s++) {
        var el = document.getElementById('step-' + s);
        el.style.display = '';
        el.classList.remove('active');
    }
    document.getElementById('step-1').classList.add('active');
    updateDots(1);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include 'footer.php'; ?>
