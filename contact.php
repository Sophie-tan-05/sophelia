<?php $pageTitle = "Contact"; ?>
<?php include 'header.php'; ?>

<style>
.page-hero {
    position: relative;
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    border-bottom: 1px solid var(--rose);
}
.page-hero video {
    position: absolute; inset: 0; width: 100%; height: 100%;
    object-fit: cover; object-position: center 10%;
    transform: translateZ(0); will-change: transform;
}
.page-hero::after {
    content: ''; position: absolute; inset: 0;
    background: rgba(40, 15, 25, 0.42);
}
.page-hero-inner {
    position: relative; z-index: 2;
    padding: 72px 40px 64px;
}
.page-hero-tag {
    font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
    color: rgba(255,255,255,0.85); display: block; margin-bottom: 12px;
}
.page-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    color: #fff; font-weight: 400; margin-bottom: 12px;
}
.page-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem; color: rgba(255,255,255,0.8); max-width: 500px; margin: 0 auto; line-height: 1.8;
}

.contact-section { padding: 80px 40px; }
.container { max-width: 1100px; margin: 0 auto; }
.contact-grid { display: grid; grid-template-columns: 1fr 1.4fr; gap: 70px; }

/* Contact info side */
.contact-info h2 {
    font-family: 'Playfair Display', serif; font-size: 1.8rem;
    color: var(--text-dark); font-weight: 400; margin-bottom: 14px;
}
.contact-info > p {
    font-family: 'Cormorant Garamond', serif; font-size: 1.05rem;
    color: var(--text-mid); line-height: 1.8; margin-bottom: 36px;
}
.contact-card {
    background: var(--cream); border: 1px solid var(--rose); padding: 20px;
    display: flex; gap: 16px; align-items: flex-start; margin-bottom: 14px;
}
.contact-card-icon {
    width: 40px; height: 40px; background: var(--petal); border-radius: 50%;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.contact-card-text strong {
    display: block; font-size: 0.68rem; letter-spacing: 0.15em;
    text-transform: uppercase; color: var(--text-dark); margin-bottom: 4px;
}
.contact-card-text span {
    font-family: 'Cormorant Garamond', serif; font-size: 0.97rem; color: var(--text-mid);
}

/* FAQ */
.faq-section { background: var(--blush); padding: 80px 40px; }
.faq-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 40px; }
.faq-item { background: var(--cream); border: 1px solid var(--rose); padding: 26px 24px; }
.faq-item h3 {
    font-family: 'Playfair Display', serif; font-size: 1rem;
    color: var(--text-dark); font-weight: 400; margin-bottom: 10px;
}
.faq-item p {
    font-family: 'Cormorant Garamond', serif; font-size: 0.95rem;
    color: var(--text-mid); line-height: 1.7;
}

/* Message form */
.msg-form { background: var(--cream); border: 1px solid var(--rose); padding: 40px; }
.msg-form h3 {
    font-family: 'Playfair Display', serif; font-size: 1.25rem;
    color: var(--text-dark); font-weight: 400; margin-bottom: 24px;
    padding-bottom: 16px; border-bottom: 1px solid var(--rose);
}
.form-group { margin-bottom: 18px; }
.form-group label {
    display: block; font-size: 0.68rem; letter-spacing: 0.16em;
    text-transform: uppercase; color: var(--text-mid); margin-bottom: 8px;
}
.form-group input, .form-group textarea {
    width: 100%; padding: 12px 15px;
    border: 1px solid var(--rose); background: var(--main);
    font-family: 'Cormorant Garamond', serif; font-size: 1rem;
    color: var(--text-dark); outline: none; transition: border-color 0.2s;
}
.form-group input:focus, .form-group textarea:focus {
    border-color: var(--dusty-rose); background: #fff;
}
.form-group textarea { resize: vertical; min-height: 120px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.submit-btn {
    width: 100%; background: var(--deep-rose); color: var(--main);
    border: none; padding: 16px;
    font-family: 'Jost', sans-serif; font-size: 0.75rem; letter-spacing: 0.22em;
    text-transform: uppercase; cursor: pointer; transition: background 0.3s; margin-top: 6px;
}
.submit-btn:hover { background: var(--dusty-rose); }
.form-group input:invalid:not(:placeholder-shown),
.form-group textarea:invalid:not(:placeholder-shown) {
    border-color: #c0392b;
}
.field-error {
    display: none;
    font-size: 0.72rem;
    color: #c0392b;
    margin-top: 5px;
    letter-spacing: 0.05em;
}
.form-group.has-error input,
.form-group.has-error textarea {
    border-color: #c0392b;
    background: #fff5f5;
}
.form-group.has-error .field-error { display: block; }

.section-eyebrow {
    font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--dusty-rose); display: block; margin-bottom: 10px;
}
.section-title {
    font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3vw, 2.4rem);
    color: var(--text-dark); font-weight: 400; margin-bottom: 0;
}

@media (max-width: 900px) {
    .contact-grid { grid-template-columns: 1fr; gap: 40px; }
    .faq-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
    .contact-section, .faq-section { padding: 50px 20px; }
    .page-hero-inner { padding: 60px 20px; }
}
@media (max-width: 600px) {
    .page-hero-inner h1 { font-size: clamp(2rem, 9vw, 3rem); }
    .contact-form input, .contact-form textarea, .contact-form select { font-size: 16px; }
}
</style>

<!-- PAGE HERO -->
<div class="page-hero">
    <video autoplay muted loop playsinline>
        <source src="assets/Contact%202.mov" type="video/mp4">
    </video>
    <div class="page-hero-inner">
        <span class="page-hero-tag">We'd Love to Hear from You</span>
        <h1>Get in Touch</h1>
        <p>Have a question about your order or just want to say hello? We're here for you.</p>
    </div>
</div>

<!-- CONTACT SECTION -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="contact-grid">

            <!-- Left: Info -->
            <div class="contact-info">
                <h2>Let's Connect</h2>
                <p>We'd love to hear from you. Whether it's about an order, a product question, or just sharing your love of fashion — reach out anytime.</p>

                <?php
                $contacts = [
                    ["icon"=>'<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
                     "label"=>"Email Us", "val"=>"hello@sophielia.com"],
                    ["icon"=>'<path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 12 19.79 19.79 0 01.22 3.36 2 2 0 012.2 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.09A16 16 0 0015.91 17.09l.46-.46a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>',
                     "label"=>"Call or WhatsApp", "val"=>"+60 12-345 6789"],
                    ["icon"=>'<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>',
                     "label"=>"Based In", "val"=>"Kuala Lumpur, Malaysia"],
                    ["icon"=>'<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
                     "label"=>"Business Hours", "val"=>"Mon – Sat, 10am – 7pm MYT"],
                ];
                foreach ($contacts as $c): ?>
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <svg width="18" height="18" fill="none" stroke="#d4899a" stroke-width="1.5" viewBox="0 0 24 24">
                            <?= $c['icon'] ?>
                        </svg>
                    </div>
                    <div class="contact-card-text">
                        <strong><?= $c['label'] ?></strong>
                        <span><?= $c['val'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: Message form (static, no PHP processing needed per scope) -->
            <div class="msg-form">
                <h3>Send Us a Message</h3>
                <form id="contact-form" novalidate>
                    <div class="form-row">
                        <div class="form-group" id="g-name">
                            <label for="c-name">Your Name</label>
                            <input type="text" id="c-name" placeholder="Sophie Aura" required minlength="2">
                            <span class="field-error">Please enter your name.</span>
                        </div>
                        <div class="form-group" id="g-email">
                            <label for="c-email">Email Address</label>
                            <input type="email" id="c-email" placeholder="sophie@example.com" required>
                            <span class="field-error">Please enter a valid email address.</span>
                        </div>
                    </div>
                    <div class="form-group" id="g-subject">
                        <label for="c-subject">Subject</label>
                        <input type="text" id="c-subject" placeholder="How can we help?" required minlength="3">
                        <span class="field-error">Please enter a subject.</span>
                    </div>
                    <div class="form-group" id="g-message">
                        <label for="c-message">Message</label>
                        <textarea id="c-message" placeholder="Write your message here..." required minlength="10"></textarea>
                        <span class="field-error">Please write a message (at least 10 characters).</span>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
                <script>
                document.getElementById('contact-form').addEventListener('submit', function(e) {
                    e.preventDefault();
                    var valid = true;
                    var fields = [
                        { group: 'g-name',    input: 'c-name' },
                        { group: 'g-email',   input: 'c-email' },
                        { group: 'g-subject', input: 'c-subject' },
                        { group: 'g-message', input: 'c-message' },
                    ];
                    fields.forEach(function(f) {
                        var grp = document.getElementById(f.group);
                        var inp = document.getElementById(f.input);
                        if (!inp.validity.valid) {
                            grp.classList.add('has-error');
                            valid = false;
                        } else {
                            grp.classList.remove('has-error');
                        }
                    });
                    if (valid) {
                        this.submit();
                    } else {
                        var first = document.querySelector('.has-error input, .has-error textarea');
                        if (first) first.focus();
                    }
                });
                // Clear error on input
                ['c-name','c-email','c-subject','c-message'].forEach(function(id) {
                    document.getElementById(id).addEventListener('input', function() {
                        var grp = this.closest('.form-group');
                        if (this.validity.valid) grp.classList.remove('has-error');
                    });
                });
                </script>
            </div>

        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section" id="faq">
    <div class="container" style="text-align:center; margin-bottom:0;">
        <span class="section-eyebrow">Frequently Asked Questions</span>
        <h2 class="section-title">We've Got Answers</h2>
    </div>
    <div class="container">
        <div class="faq-grid">
            <?php
            $faqs = [
                ["q"=>"How do I place an order?",
                 "a"=>"Simply head to our Order page, fill in your details, select your item and quantity, then click Complete My Order. You'll receive a confirmation on screen."],
                ["q"=>"What payment methods are accepted?",
                 "a"=>"Currently we accept bank transfers and cash on delivery. Online payment integration is coming soon!"],
                ["q"=>"How long does delivery take?",
                 "a"=>"Orders are typically delivered within 3–5 business days within Malaysia. We'll contact you via the phone number provided to arrange delivery."],
                ["q"=>"Can I order more than 5 pieces?",
                 "a"=>"For bulk orders above 5 pieces, please contact us directly via email or WhatsApp and we'll be happy to assist you."],
                ["q"=>"Is my personal data safe?",
                 "a"=>"Absolutely. Our order form uses the POST method and all inputs are sanitized with PHP to ensure your data is handled securely."],
                ["q"=>"Do you offer returns?",
                 "a"=>"We accept returns within 7 days of delivery for items in original condition. Please contact us to arrange your return."],
            ];
            foreach ($faqs as $faq): ?>
            <div class="faq-item">
                <h3><?= $faq['q'] ?></h3>
                <p><?= $faq['a'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
