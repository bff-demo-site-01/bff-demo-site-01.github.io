<div id="header-placeholder">
<header>
        <!-- Sticky Navigation Bar -->
        <nav class="navbar navbar-desktop sticky-top" id="main-nav">
            <a href="/" class="nav-logo">
                <picture><source type="image/webp" srcset="/assets/images/msr-tent-mart-logo-208.webp"><img src="/assets/images/msr-tent-mart-logo-208.png" alt="MSR Tent Mart &amp; Decorations logo" width="208" height="101" /></picture>
            </a>

            <!-- Mobile only -->
            <button class="hamburger d-lg-none" aria-label="Toggle navigation" type="button" aria-expanded="false" aria-controls="nav-menu">
                <span></span><span></span><span></span>
            </button>

            <div class="nav-menu" id="nav-menu">
                <ul class="nav-left list-unstyled mb-0">
                    <li><a class="nav-link-desktop<?= ($active_nav ?? '') === 'home' ? ' active' : '' ?>" href="/"<?= ($active_nav ?? '') === 'home' ? ' aria-current="page"' : '' ?>>Home</a></li>
                    <li><a class="nav-link-desktop" href="/#services">Collections</a></li>
                    <li><a class="nav-link-desktop<?= ($active_nav ?? '') === 'products' ? ' active' : '' ?>" href="/products/"<?= ($active_nav ?? '') === 'products' ? ' aria-current="page"' : '' ?>>Our Products</a></li>
                </ul>

                <ul class="nav-right list-unstyled mb-0">
                    <li><a class="nav-link-desktop<?= ($active_nav ?? '') === 'about' ? ' active' : '' ?>" href="/about/"<?= ($active_nav ?? '') === 'about' ? ' aria-current="page"' : '' ?>>About</a></li>
                    <li><a class="nav-link-desktop" href="/#gallery">Gallery</a></li>
                    <li><a class="nav-link-desktop<?= ($active_nav ?? '') === 'contact' ? ' active' : '' ?>" href="/contact/"<?= ($active_nav ?? '') === 'contact' ? ' aria-current="page"' : '' ?>>Contact</a></li>
                    <li>
                        <button type="button" class="theme-toggle-btn" aria-label="Switch to dark theme" title="Switch to dark theme">
                            <i class="fas fa-moon" aria-hidden="true"></i>
                            <span class="theme-toggle-text visually-hidden">Dark</span>
                        </button>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
</div>
