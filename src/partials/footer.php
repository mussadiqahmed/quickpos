<?php /* Epic 6: Footer — relies on $year and e() from index.php */ ?>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <a class="brand" href="#top">
                <span class="brand-mark" aria-hidden="true">Q</span>
                <span class="brand-name">QuickPOS</span>
            </a>
            <p>The point of sale that keeps the line moving.</p>
        </div>
        <nav class="footer-col" aria-label="Product">
            <h4>Product</h4>
            <a href="#features">Features</a>
            <a href="#pricing">Pricing</a>
            <a href="#contact">Contact</a>
        </nav>
        <nav class="footer-col" aria-label="Company">
            <h4>Company</h4>
            <a href="#top">About</a>
            <a href="#top">Careers</a>
            <a href="#top">Help centre</a>
        </nav>
        <nav class="footer-col footer-social" aria-label="Social">
            <h4>Follow</h4>
            <a href="#top" aria-label="QuickPOS on X">X / Twitter</a>
            <a href="#top" aria-label="QuickPOS on LinkedIn">LinkedIn</a>
            <a href="#top" aria-label="QuickPOS on Instagram">Instagram</a>
        </nav>
    </div>
    <div class="wrap footer-base">
        <p>&copy; <?= e($year) ?> QuickPOS. A student project for CS4002. No real product or payment is implied.</p>
    </div>
</footer>
