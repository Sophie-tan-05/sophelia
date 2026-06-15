<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="footer-brand-logo">Sophielia</span>
            <p>Curated feminine fashion for the woman who appreciates beauty in every detail. Dreamy silhouettes, delicate textures, refined elegance.</p>
        </div>
        <div class="footer-col">
            <h4>Shop</h4>
            <ul>
                <li><a href="arrivals.php">New Arrivals</a></li>
                <li><a href="shop.php">Best Sellers</a></li>
                <li><a href="shop.php?cat=outfit">Outfits</a></li>
                <li><a href="shop.php?cat=bag">Bags</a></li>
                <li><a href="shop.php?cat=accessory">Accessories</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Explore</h4>
            <ul>
                <li><a href="quiz.php">Style Quiz</a></li>
                <li><a href="ambassador.php">Ambassador</a></li>
                <li><a href="about.php#our-story">Our Story</a></li>
                <li><a href="about.php#our-values">Our Values</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Help</h4>
            <ul>
                <li><a href="contact.php#faq">FAQ</a></li>
                <li><a href="contact.php#faq">Shipping Info</a></li>
                <li><a href="contact.php#faq">Returns</a></li>
                <li><a href="contact.php#contact">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            <ul>
                <li><a href="dashboard.php">My Account</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="https://www.instagram.com/" target="_blank" rel="noopener">Instagram</a></li>
                <li><a href="https://www.pinterest.com/" target="_blank" rel="noopener">Pinterest</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Sophielia Collection. All rights reserved.</p>
        <p>Privacy Policy &nbsp;·&nbsp; Terms of Service</p>
    </div>
</footer>


<?php if (basename($_SERVER['PHP_SELF']) !== 'quiz.php'): ?>
<a href="quiz.php" class="quiz-fab" title="Find Your Look">
    <span class="quiz-fab-icon">✨</span>
    <span class="quiz-fab-label">Style Quiz</span>
</a>
<style>
@keyframes fabPulse {
    0%, 100% { box-shadow: 0 4px 22px rgba(160,50,80,0.32); }
    50%       { box-shadow: 0 4px 32px rgba(160,50,80,0.54); }
}
.quiz-fab {
    position: fixed;
    bottom: 28px;
    right: 28px;
    background: var(--deep-rose);
    color: #fff;
    text-decoration: none;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 14px 22px;
    box-shadow: 0 4px 22px rgba(160,50,80,0.32);
    z-index: 9999;
    transition: background 0.3s, transform 0.3s;
    font-family: 'Jost', sans-serif;
    animation: fabPulse 3s ease-in-out infinite;
}
.quiz-fab:hover {
    background: var(--dusty-rose);
    box-shadow: 0 6px 30px rgba(160,50,80,0.42);
    transform: translateY(-2px);
}
.quiz-fab-icon { font-size: 1.1rem; line-height: 1; }
.quiz-fab-label {
    font-size: 0.68rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    white-space: nowrap;
}
</style>
<?php endif; ?>

</body>
</html>
