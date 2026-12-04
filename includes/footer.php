    </main>
    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand" href="<?= e(url('index.php')) ?>">Mochi <em>&amp;</em> Mittens</a>
                <p>Soft cat plushies for shelves, naps, and small gifts.</p>
            </div>
            <nav aria-label="Footer navigation">
                <h2>Explore</h2>
                <a href="<?= e(url('shop.php')) ?>">Shop plushies</a>
                <a href="<?= e(url('about.php')) ?>">About us</a>
                <a href="<?= e(url('blog.php')) ?>">The Journal</a>
            </nav>
            <div class="footer-contact">
                <h2>Say hello</h2>
                <p>E-9, Islamabad, Pakistan</p>
                <a href="<?= e(url('contact.php')) ?>">Send a message</a>
                <div class="social-links">
                    <a href="https://www.instagram.com/explore/tags/catplushies/" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <a href="https://www.pinterest.com/search/pins/?q=cat%20plushies" target="_blank" rel="noopener noreferrer">Pinterest</a>
                </div>
            </div>
        </div>
        <div class="container footer-bottom"><span>© <?= date('Y') ?> Mochi &amp; Mittens</span><span>Islamabad, Pakistan</span></div>
    </footer>
</body>
</html>
