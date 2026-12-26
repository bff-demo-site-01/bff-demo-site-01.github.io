/**
 * MSR Tent Mart - Central Application Logic & Catalogue Engine
 * Data-driven catalogue rendering, enquiry builder, base-aware path handling, and partials.
 */

// ==========================================
// 1. CONFIGURATION & STATE
// ==========================================
const SITE_CONFIG = globalThis.MSR_SITE_CONFIG;

const CATALOGUE_CONFIG = {
    whatsappStatus: 'CONFIRMED',
    whatsappEnabled: true,
    catalogueJsonPath: 'assets/json/products.json'
};

let _catalogueCache = null;

// ==========================================
// 2. PATH & URL RESOLUTION
// ==========================================
function getBasePath() {
    const path = window.location.pathname;
    if (/\/categories\/[^/]+\/(?:index\.html)?$/.test(path)) return '../../';
    const isSubfolder = path.includes('/categories/') || 
                        path.includes('/products/') || 
                        path.includes('/about/') || 
                        path.includes('/contact/') || 
                        path.includes('/privacy/') || 
                        path.includes('/terms/') ||
                        path.includes('/faq/') ||
                        path.includes('/404/');
    return isSubfolder ? '../' : './';
}

function resolveAssetPath(relPath) {
    if (!relPath) return '';
    if (relPath.startsWith('http://') || relPath.startsWith('https://') || relPath.startsWith('//') || relPath.startsWith('data:')) {
        return relPath;
    }
    const clean = relPath.replace(/^(\.\/|\/)/, '');
    return getBasePath() + clean;
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// ==========================================
// 3. CATALOGUE DATA & IMAGE MANIFEST ACCESS
// ==========================================
async function fetchCatalogueData() {
    if (_catalogueCache) return _catalogueCache;
    const jsonUrl = resolveAssetPath(CATALOGUE_CONFIG.catalogueJsonPath);
    try {
        const response = await fetch(jsonUrl);
        if (!response.ok) {
            throw new Error(`HTTP error ${response.status} fetching catalogue`);
        }
        _catalogueCache = await response.json();
        return _catalogueCache;
    } catch (error) {
        console.error('Failed to load catalogue data:', error);
        throw error;
    }
}

// ==========================================
// 4. SHARED ENQUIRY BUILDER & MODAL
// ==========================================
function buildEnquiryMessage(product, category, pageHref = window.location.href) {
    const values = {
        'Product Name': product.name,
        'Product Code': product.code,
        Category: category?.name || product.categoryId,
        'Catalogue Link': `${pageHref.split('#')[0]}#${encodeURIComponent(product.id)}`
    };
    return product.prefillText.replace(/^(• (Product Name|Product Code|Category|Catalogue Link): ).*$/gm,
        (_, prefix, field) => prefix + values[field]);
}

async function handleProductEnquiry(productCode) {
    try {
        const data = await fetchCatalogueData();
        const product = data.products.find(p => p.code === productCode || p.id === productCode);
        if (!product) {
            console.error('Product not found for enquiry:', productCode);
            return;
        }
        const category = data.categories.find(c => c.id === product.categoryId);
        const message = buildEnquiryMessage(product, category);

        if (CATALOGUE_CONFIG.whatsappEnabled && product.whatsappNumber) {
            const cleanNumber = String(product.whatsappNumber).replace(/\D/g, '');
            const waNumber = (cleanNumber.length === 10) ? ('91' + cleanNumber) : cleanNumber;
            const encoded = encodeURIComponent(message);
            const waUrl = `https://wa.me/${waNumber}?text=${encoded}`;
            window.open(waUrl, '_blank', 'noopener,noreferrer');
        } else {
            // Fallback notice modal
            showEnquiryNoticeModal(product, message);
        }
    } catch (e) {
        console.error('Error handling product enquiry:', e);
    }
}

// Global alias for compatibility with old onclick calls
window.redirectToWhatsApp = function(productName, productCode) {
    handleProductEnquiry(productCode);
};

function showEnquiryNoticeModal(product, message) {
    let modalBackdrop = document.getElementById('enquiry-notice-modal');
    if (!modalBackdrop) {
        modalBackdrop = document.createElement('div');
        modalBackdrop.id = 'enquiry-notice-modal';
        modalBackdrop.className = 'enquiry-modal-backdrop';
        document.body.appendChild(modalBackdrop);
    }

    modalBackdrop.innerHTML = `
        <div class="enquiry-modal-card" role="dialog" aria-modal="true" aria-labelledby="enquiry-modal-title">
            <button class="enquiry-modal-close" aria-label="Close modal" onclick="closeEnquiryModal()">&times;</button>
            <div class="text-center mb-3">
                <i class="fab fa-whatsapp text-success fs-1 mb-2"></i>
                <h2 id="enquiry-modal-title" class="fs-4 fw-bold">Product Enquiry</h2>
                <span class="badge bg-secondary">${escapeHtml(product.code)}</span>
            </div>
            
            <div class="alert alert-info py-2 px-3 small mb-3" role="alert">
                <i class="fas fa-info-circle me-1"></i>
                Online enquiry is temporarily unavailable. Please check back soon.
            </div>

            <p class="small text-muted mb-2">Your prefilled enquiry message for <strong>${escapeHtml(product.name)}</strong>:</p>
            <div class="enquiry-message-preview" id="enquiry-preview-text">${escapeHtml(message)}</div>

            <div class="enquiry-modal-actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="closeEnquiryModal()">Close</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="copyEnquiryMessage()">
                    <i class="fas fa-copy me-1"></i> Copy Enquiry Message
                </button>
            </div>
            <div id="enquiry-copy-alert" class="small text-success mt-2 text-center" style="display:none;">
                <i class="fas fa-check-circle me-1"></i> Message copied to clipboard!
            </div>
        </div>
    `;

    modalBackdrop.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEnquiryModal() {
    const modalBackdrop = document.getElementById('enquiry-notice-modal');
    if (modalBackdrop) {
        modalBackdrop.style.display = 'none';
    }
    document.body.style.overflow = '';
}

function copyEnquiryMessage() {
    const preview = document.getElementById('enquiry-preview-text');
    if (!preview) return;
    navigator.clipboard.writeText(preview.textContent).then(() => {
        const alert = document.getElementById('enquiry-copy-alert');
        if (alert) {
            alert.style.display = 'block';
            setTimeout(() => { alert.style.display = 'none'; }, 3000);
        }
    }).catch(err => {
        console.error('Clipboard copy failed:', err);
    });
}

function handleProductImageError(imgEl, code) {
    imgEl.onerror = null;
    const parent = imgEl.closest('.product-img-wrap');
    if (parent) {
        parent.classList.add('has-placeholder', 'loaded');
        parent.innerHTML = `
            <div class="product-placeholder-wrap">
                <i class="fas fa-image"></i>
                <span>Photo on Request<br><small class="text-muted">${escapeHtml(code)}</small></span>
            </div>
        `;
    }
}

// ==========================================
// 4B. IMAGE LOADING HELPERS (SKELETON & LAZY BACKGROUNDS)
// ==========================================
function initProductImageLoaders(container) {
    const root = container || document;
    // Retain the existing current-page URL in prefilled enquiries after hydration.
    root.querySelectorAll('a.btn-enquire').forEach(link => {
        const product = _catalogueCache?.products.find(p => p.id === link.closest('[id]')?.id);
        if (product) {
            const category = _catalogueCache.categories.find(c => c.id === product.categoryId);
            link.href = `https://wa.me/${product.whatsappNumber}?text=${encodeURIComponent(buildEnquiryMessage(product, category))}`;
        }
    });
    root.querySelectorAll('.product-img-wrap img').forEach(img => {
        const markLoaded = () => {
            img.classList.add('img-loaded');
            const wrap = img.closest('.product-img-wrap');
            if (wrap) wrap.classList.add('loaded');
        };

        if (img.complete) {
            if (img.naturalWidth > 0) {
                markLoaded();
            } else if (img.naturalWidth === 0) {
                const codeBadge = img.closest('.product-card')?.querySelector('.product-code-badge');
                const code = codeBadge ? codeBadge.textContent.trim() : '';
                handleProductImageError(img, code);
            }
        } else {
            img.addEventListener('load', markLoaded, { once: true });
            img.addEventListener('error', () => {
                const codeBadge = img.closest('.product-card')?.querySelector('.product-code-badge');
                const code = codeBadge ? codeBadge.textContent.trim() : '';
                handleProductImageError(img, code);
            }, { once: true });
        }
    });
}

function initLazyBackgrounds(container) {
    const root = container || document;
    const elements = root.querySelectorAll('[data-bg]');
    if (!elements.length) return;

    if (!('IntersectionObserver' in window)) {
        elements.forEach(el => {
            const bg = el.getAttribute('data-bg');
            if (bg) {
                el.style.backgroundImage = `url('${bg}')`;
                el.removeAttribute('data-bg');
            }
        });
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const bg = el.getAttribute('data-bg');
                if (bg) {
                    el.style.backgroundImage = `url('${bg}')`;
                    el.removeAttribute('data-bg');
                }
                obs.unobserve(el);
            }
        });
    }, { rootMargin: '200px' });

    elements.forEach(el => observer.observe(el));
}

// ==========================================
// 5. PRODUCT CARD RENDERING
// ==========================================
// 6. CATEGORY PAGE INITIALIZATION
// ==========================================
async function initCategoryPage(categoryId) {
    try {
        const data = await fetchCatalogueData();
        const category = data.categories.find(c => c.id.toLowerCase() === categoryId.toLowerCase());
        if (!category) {
            console.error('Unknown category ID:', categoryId);
            return;
        }

        const categoryProducts = data.products.filter(p => p.categoryId.toLowerCase() === categoryId.toLowerCase());

        // The build owns metadata; retain the page-specific title.
        const heroTitle = document.querySelector('.hero-title');
        if (heroTitle) {
            heroTitle.innerHTML = `${escapeHtml(category.name)} <span class="accent">Collection</span>`;
        }

        const heroDesc = document.querySelector('.hero-description');
        if (heroDesc) {
            heroDesc.textContent = category.description;
        }

        const heroSec = document.querySelector('.hero-section');
        if (heroSec && category.heroImage) {
            heroSec.style.backgroundImage = `url('${resolveAssetPath(category.heroImage)}')`;
        }

        const secTitle = document.querySelector('.section-title');
        if (secTitle) {
            secTitle.textContent = `${category.name} Collection (${categoryProducts.length} Items)`;
        }

        const secLabel = document.querySelector('.section-label');
        if (secLabel) {
            secLabel.innerHTML = `<i class="${category.icon} me-2"></i>${escapeHtml(category.name)} Collection`;
        }

        const grid = document.getElementById('products-grid');
        if (grid) {
            initProductImageLoaders(grid);
            const colourWrap = document.getElementById('colour-filter-wrap');
            const filterStatus = document.getElementById('colour-filter-status');
            const cards = categoryProducts.map(product => document.getElementById(product.id))
                .filter(card => card && grid.contains(card));
            if (colourWrap) {
                const allButton = colourWrap.querySelector('[data-colour-filter="all"]');
                const applyColour = colour => {
                    colourWrap.querySelectorAll('[data-colour-filter]').forEach(button => {
                        const selected = button.dataset.colourFilter === colour;
                        button.classList.toggle('active', selected);
                        button.setAttribute('aria-pressed', String(selected));
                    });
                    const visibleCount = cards.filter(card => {
                        const matches = colour === 'all' || (card.dataset.colour || '').split(/\s+/).includes(colour);
                        card.hidden = !matches;
                        return matches;
                    }).length;
                    if (filterStatus) {
                        filterStatus.hidden = colour === 'all';
                        filterStatus.innerHTML = colour === 'all' ? '' :
                            `Showing <strong>${visibleCount}</strong> of ${categoryProducts.length} products - <button type="button" class="btn btn-link p-0 align-baseline filter-clear-button">Clear filter</button>`;
                    }
                };
                colourWrap.addEventListener('click', event => {
                    const button = event.target.closest('[data-colour-filter]');
                    if (button && !button.disabled && colourWrap.contains(button)) applyColour(button.dataset.colourFilter);
                });
                filterStatus?.addEventListener('click', event => {
                    if (!event.target.closest('.filter-clear-button')) return;
                    applyColour('all');
                    allButton?.focus();
                });
            }
        }
    } catch (err) {
        console.error('Failed to init category page:', err);
        const grid = document.getElementById('products-grid');
        if (grid) {
            grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Unable to load catalogue items at this time. Please check your connection.
                    </div>
                </div>
            `;
        }
    }
}

// ==========================================
// 7. ALL-PRODUCTS PAGE INITIALIZATION
// ==========================================
async function initAllProductsPage() {
    try {
        const grid = document.querySelector('#products-container #all-products-grid[data-prerendered]');
        if (!grid) return;
        const groups = Array.from(grid.children, section => {
            const row = section.querySelector('.row.gap-responsive');
            const heading = section.querySelector('.section-title');
            return {
                section,
                row,
                categoryId: heading?.id.replace(/^group-/, '') || '',
                categoryName: heading?.textContent.replace(/\s+Collection$/, '').trim() || '',
                cards: Array.from(row.children)
            };
        });
        initProductImageLoaders(grid);
        let activeCategoryId = 'all';
        let searchQuery = '';
        let activeColour = 'all';
        const colourWrap = document.getElementById('colour-filter-wrap');
        const cardData = groups.flatMap(group => group.cards.map(element => ({
            element,
            categoryId: group.categoryId,
            categoryName: group.categoryName,
            name: element.querySelector('.product-card-title')?.textContent.toLowerCase() || '',
            code: element.querySelector('.product-code-badge')?.textContent.toLowerCase() || '',
            colours: new Set((element.dataset.colour || '').split(/\s+/).filter(Boolean))
        })));
        const cardsByCategory = new Map([['all', cardData]]);
        for (const group of groups) {
            cardsByCategory.set(group.categoryId, cardData.filter(card => card.categoryId === group.categoryId));
        }
        const colourButtons = Array.from(colourWrap?.querySelectorAll('[data-colour-filter]') || []);
        const colourNames = colourButtons.map(button => button.dataset.colourFilter).filter(colour => colour !== 'all');
        const colourCountsByCategory = new Map();
        for (const [categoryId, cards] of cardsByCategory) {
            const counts = new Map(colourNames.map(colour => [colour, 0]));
            for (const card of cards) {
                for (const colour of card.colours) counts.set(colour, (counts.get(colour) || 0) + 1);
            }
            colourCountsByCategory.set(categoryId, counts);
        }

        function getColourCounts(categoryId) {
            return colourCountsByCategory.get(categoryId) || new Map(colourNames.map(colour => [colour, 0]));
        }

        function updateColourCounts(categoryId) {
            const cards = cardsByCategory.get(categoryId) || [];
            const counts = getColourCounts(categoryId);
            for (const button of colourButtons) {
                const colour = button.dataset.colourFilter;
                const count = colour === 'all' ? cards.length : counts.get(colour) || 0;
                const countLabel = button.querySelector('.pill-count');
                if (countLabel) countLabel.textContent = String(count);
                const disabled = colour !== 'all' && count === 0;
                button.disabled = disabled;
                button.classList.toggle('colour-filter-disabled', disabled);
                if (disabled) {
                    button.setAttribute('aria-disabled', 'true');
                    button.tabIndex = -1;
                } else {
                    button.removeAttribute('aria-disabled');
                    button.removeAttribute('tabindex');
                }
            }
        }

        function selectColour(colour) {
            activeColour = colour;
            colourWrap?.querySelectorAll('[data-colour-filter]').forEach(button => {
                const selected = button.dataset.colourFilter === colour;
                button.classList.toggle('active', selected);
                button.setAttribute('aria-pressed', String(selected));
            });
        }
        if (colourWrap) {
            colourWrap.addEventListener('click', event => {
                const button = event.target.closest('[data-colour-filter]');
                if (!button || button.disabled) return;
                selectColour(button.dataset.colourFilter);
                filterAndRender();
            });
            colourWrap.hidden = false;
        }

        const emptyState = document.createElement('div');
        emptyState.className = 'col-12 text-center py-5 empty-search-state';
        emptyState.hidden = true;
        emptyState.innerHTML = `
            <div class="empty-search-box p-4 mx-auto" style="max-width: 440px;">
                <i class="fas fa-search fs-1 mb-3 d-block empty-search-icon" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-2 empty-search-title">No products found</h2>
                <p class="small mb-3 empty-search-desc">We couldn't find any products matching your search. Try checking for typos or resetting your search filters.</p>
                <button type="button" class="btn btn-sm btn-reset-search">
                    <i class="fas fa-undo-alt me-1" aria-hidden="true"></i> Reset Filters
                </button>
            </div>
        `;
        emptyState.querySelector('.btn-reset-search').addEventListener('click', () => window.clearFilters());
        grid.append(emptyState);

        function filterAndRender() {
            const countBar = document.getElementById('results-count');
            const q = searchQuery.trim().toLowerCase();
            let visibleCount = 0;
            for (const card of cardData) {
                const matchesCategory = activeCategoryId === 'all' || card.categoryId === activeCategoryId;
                const matchesColour = activeColour === 'all' || card.colours.has(activeColour);
                const matchesSearch = !q || card.name.includes(q) || card.code.includes(q) || card.categoryId.includes(q);
                const visible = matchesCategory && matchesColour && matchesSearch;
                card.element.hidden = !visible;
                if (visible) visibleCount++;
            }
            for (const group of groups) {
                group.section.hidden = !group.cards.some(card => !card.hidden);
            }

            if (countBar) {
                const catName = groups.find(group => group.categoryId === activeCategoryId)?.categoryName || '';
                countBar.innerHTML = `Showing <strong>${visibleCount}</strong> of ${cardData.length} products ${activeCategoryId !== 'all' ? `in <em>${escapeHtml(catName)}</em>` : ''}`;
            }
            emptyState.hidden = visibleCount !== 0;
        }

        // Event listeners
        const searchInput = document.getElementById('catalogue-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value;
                filterAndRender();
            });
        }

        const pillsWrap = document.getElementById('filter-pills-wrap');
        if (pillsWrap) {
            pillsWrap.addEventListener('click', (e) => {
                const pill = e.target.closest('.filter-pill');
                if (!pill || pill.disabled) return;
                activeCategoryId = pill.getAttribute('data-cat');
                pillsWrap.querySelectorAll('.filter-pill').forEach(p => {
                    p.classList.remove('active');
                    p.setAttribute('aria-pressed', 'false');
                });
                pill.classList.add('active');
                pill.setAttribute('aria-pressed', 'true');
                selectColour('all');
                updateColourCounts(activeCategoryId);
                filterAndRender();
            });
        }

        window.clearFilters = function() {
            activeCategoryId = 'all';
            searchQuery = '';
            selectColour('all');
            updateColourCounts('all');
            if (searchInput) searchInput.value = '';
            if (pillsWrap) {
                pillsWrap.querySelectorAll('.filter-pill').forEach(p => {
                    p.classList.remove('active');
                    p.setAttribute('aria-pressed', 'false');
                });
                const allPill = pillsWrap.querySelector('[data-cat="all"]');
                if (allPill) {
                    allPill.classList.add('active');
                    allPill.setAttribute('aria-pressed', 'true');
                }
            }
            filterAndRender();
        };

        updateColourCounts('all');
        filterAndRender();

    } catch (err) {
        console.error('Failed to init all products page:', err);
    }
}

// ==========================================
// 8. HOMEPAGE SERVICES INITIALIZATION
// ==========================================
async function initHomePage() {
    const categoryButtonLabels = {
        'sofa': 'View Wedding Sofas',
        'mate': 'View Mate Seating',
        'screen': 'View Decorative Screens',
        'flower': 'View Floral Arrangements',
        'bouquet': 'View Bouquets',
        'mums': 'View Chrysanthemums',
        'carnation': 'View Carnations'
    };

    try {
        const data = await fetchCatalogueData();
        const servicesRow = document.querySelector('#services .row.gap-responsive');
        if (servicesRow && servicesRow.dataset.prerendered !== 'true') {
            // Render dynamic category cards
            servicesRow.innerHTML = data.categories.map(c => `
                <div class="col-12 col-sm-6 col-lg-3 mb-4">
                    <div class="service-card${['mums','carnation'].includes(c.id) ? ' group-photo-card' : ''}">
                        ${c.id === 'mums' || c.id === 'carnation' ? (() => { const poster = c.id === 'mums' ? 'msr-big-mums-web' : 'msr-carnation-web'; return `<div class="service-image poster-service-image"><picture class="category-poster"><source type="image/webp" srcset="${resolveAssetPath(`assets/images/gallery/${poster}.webp`)}"><img src="${resolveAssetPath(`assets/images/gallery/${poster}.jpg`)}" alt="${escapeHtml(c.name)} collection poster" loading="lazy" decoding="async"></picture></div>`; })() : `<div class="service-image" data-bg="${resolveAssetPath(c.heroImage)}"><i class="${c.icon} position-absolute top-50 start-50 translate-middle"></i></div>`}
                        <h3 class="h4">${escapeHtml(c.name)} Collection</h3>
                        <p>${escapeHtml(c.description)}</p>
                        <span class="badge mb-3">${c.productCount} items</span>
                        <a href="${resolveAssetPath(c.pageUrl)}" class="btn btn-sm btn-outline-primary mt-auto">${categoryButtonLabels[c.id.toLowerCase()] || 'View Collection'}</a>
                    </div>
                </div>
            `).join('');
            initLazyBackgrounds(servicesRow);
        }
        renderSharedContactBlocks();
        initLazyBackgrounds(document);
    } catch (err) {
        console.error('Failed to init homepage services:', err);
    }
}

// ==========================================
// 8A. ALL-CATEGORIES PAGE INITIALIZATION
// ==========================================
async function initCategoriesPage() {
    try {
        const data = await fetchCatalogueData();
        const grid = document.getElementById('categories-grid');
        if (!grid) return;

        if (grid.dataset.prerendered === 'true') { initLazyBackgrounds(grid); return; }
        const sorted = [...data.categories].sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));

        grid.innerHTML = sorted.map(c => `
            <div class="col-12 col-sm-6 col-lg-3 mb-4">
                <div class="service-card">
                    <div class="service-image" data-bg="${resolveAssetPath(c.heroImage)}">
                        <i class="${c.icon} position-absolute top-50 start-50 translate-middle"></i>
                    </div>
                    <h3 class="h4">${escapeHtml(c.name)} Collection</h3>
                    <p>${escapeHtml(c.description)}</p>
                    <span class="badge mb-3">${c.productCount} items</span>
                    <a href="${resolveAssetPath(c.pageUrl)}" class="btn btn-sm btn-outline-primary mt-auto">View Collection</a>
                </div>
            </div>
        `).join('');

        initLazyBackgrounds(grid);
    } catch (err) {
        console.error('Failed to init categories page:', err);
    }
}

// ==========================================
// 8B. SHARED CONTACT BLOCK & SOCIAL RENDERER
// ==========================================
function getDefaultWhatsAppUrl() {
    const message = `Hello ${SITE_CONFIG.SHORT_NAME}, I would like to make an enquiry about your event decoration materials.`;
    return `https://wa.me/${SITE_CONFIG.WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
}

function getOpeningHoursText() {
    const { dayOfWeek, opens, closes } = SITE_CONFIG.OPENING_HOURS;
    const formatTime = time => {
        const [hour, minutes] = time.split(':');
        return `${Number(hour) % 12 || 12}${minutes === '00' ? '' : ':' + minutes} ${Number(hour) < 12 ? 'AM' : 'PM'}`;
    };
    const days = dayOfWeek.length === 7 ? 'All days' : dayOfWeek.join(', ');
    return `Open: ${formatTime(opens)} - ${formatTime(closes)} (${days})`;
}

function getSharedContactBlockHtml(options = {}) {
    const cta = options.cta;
    const waUrl = escapeHtml(cta ? cta.href : getDefaultWhatsAppUrl());
    const hours = escapeHtml(getOpeningHoursText());
    const address = escapeHtml(SITE_CONFIG.ADDRESS_DISPLAY);
    const directions = `<a href="${escapeHtml(SITE_CONFIG.DIRECTIONS_URL)}" target="_blank" rel="noopener noreferrer">Get directions</a>`;

    if (options.showEmail) {
        return `<div class="contact-page-block">
            <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-hero-primary d-flex align-items-center justify-content-center gap-2 w-100"><i class="fab fa-whatsapp fs-5" aria-hidden="true"></i> ${escapeHtml(cta?.buttonLabel ?? 'Enquiry on WhatsApp')}</a>
            <div class="contact-detail-list"><h2 class="contact-details-heading">Contact details</h2>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="far fa-clock" aria-hidden="true"></i></span><div><div class="contact-detail-label">Hours</div><div class="contact-detail-value" data-opening-hours>${hours}</div></div></div>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="fas fa-phone" aria-hidden="true"></i></span><div><div class="contact-detail-label">Call or WhatsApp</div><div class="contact-detail-value"><a href="tel:+916384500051">${escapeHtml(SITE_CONFIG.WHATSAPP_DISPLAY)}</a> <button type="button" class="btn btn-sm btn-outline-secondary btn-copy-phone" aria-label="Copy phone number" data-phone="${escapeHtml(SITE_CONFIG.WHATSAPP_DISPLAY)}" onclick="copyContactPhone(this)">Copy</button></div></div></div>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="fas fa-envelope" aria-hidden="true"></i></span><div><div class="contact-detail-label">Email</div><div class="contact-detail-value"><a href="mailto:${escapeHtml(SITE_CONFIG.BUSINESS_EMAIL)}">${escapeHtml(SITE_CONFIG.BUSINESS_EMAIL)}</a><br><a href="mailto:${escapeHtml(SITE_CONFIG.SUPPORT_EMAIL)}">${escapeHtml(SITE_CONFIG.SUPPORT_EMAIL)}</a></div></div></div>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span><div><div class="contact-detail-label">Address</div><div class="contact-detail-value" data-shop-address>${address}<br>${directions}</div></div></div></div><div class="copy-status-sr visually-hidden" aria-live="polite"></div></div>`;
    }
    return `
        <div class="shared-contact-card p-4 p-md-5 rounded-4 shadow-sm border text-center">
            <div class="mb-3">
                <i class="fab fa-whatsapp text-success display-4"></i>
            </div>
            <h2 class="h4 fw-bold mb-2">${escapeHtml(cta?.heading ?? 'WhatsApp Enquiry')}</h2>
            <p class="mb-4">
                ${escapeHtml(cta?.message ?? 'Chat with us directly on WhatsApp to check availability, discuss custom requirements, or request pricing for our event decoration items.')}
            </p>
            <div class="d-flex justify-content-center mb-3">
                <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-hero-primary d-inline-flex align-items-center justify-content-center gap-2 px-4 py-2">
                    <i class="fab fa-whatsapp fs-5"></i> ${escapeHtml(cta?.buttonLabel ?? 'Enquiry on WhatsApp')}
                </a>
            </div>
            <div class="contact-phone-wrapper d-flex align-items-center justify-content-center flex-wrap gap-2 fw-semibold mb-0">
                <span><i class="fab fa-whatsapp me-1 text-success"></i> ${escapeHtml(cta?.directLabel ?? 'Direct WhatsApp:')}</span>
                <span class="d-inline-flex align-items-center gap-2">
                    <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="contact-card-phone-link text-nowrap fw-bold">${escapeHtml(cta?.display ?? SITE_CONFIG.WHATSAPP_DISPLAY).replace(/\s/g, '&nbsp;')}</a>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-copy-phone d-inline-flex align-items-center gap-1 py-0 px-2" aria-label="Copy phone number" data-phone="${escapeHtml(SITE_CONFIG.WHATSAPP_DISPLAY)}" onclick="copyContactPhone(this)">
                        <i class="far fa-copy" aria-hidden="true"></i>
                        <span class="copy-btn-text">Copy</span>
                    </button>
                </span>
            </div>${options.showHours ? `\n            <p class="small mt-2 mb-0" data-opening-hours>${hours}</p>` : ''}
            ${options.showAddress ? `<p class="mt-3 mb-0" data-shop-address>${address}<br>${directions}</p>` : ''}
            <div class="copy-status-sr visually-hidden" aria-live="polite"></div>
            ${options.showEmail && SITE_CONFIG.BUSINESS_EMAIL ? `
            <p class="mt-3 mb-0">
                <i class="fas fa-envelope me-1"></i> Reach out on email: <a href="mailto:${escapeHtml(SITE_CONFIG.BUSINESS_EMAIL)}" class="contact-card-phone-link text-decoration-underline">${escapeHtml(SITE_CONFIG.BUSINESS_EMAIL)}</a>${SITE_CONFIG.SUPPORT_EMAIL && /\/contact(?:\/|\/index\.html)?$/.test(window.location.pathname) ? ` / <a href="mailto:${escapeHtml(SITE_CONFIG.SUPPORT_EMAIL)}" class="contact-card-phone-link text-decoration-underline">${escapeHtml(SITE_CONFIG.SUPPORT_EMAIL)}</a>` : ''}
            </p>
            ` : ''}
        </div>
    `;
}

function renderSharedContactBlocks() {
    const pagePath = window.location.pathname.replace(/index\.html$/, '');
    const showEmail = /\/(?:contact|about)\/?$/.test(pagePath);
    document.querySelectorAll('[data-shared-contact="main"]').forEach(el => {
        // The plain static card already contains the configured CTA. Preserve its text
        // and number when the existing copy controls are added.
        const card = el.querySelector('.shared-contact-card');
        const button = card?.querySelector('.btn-hero-primary');
        const href = button?.getAttribute('href');
        const number = /^https:\/\/wa\.me\/(\d+)\?/.exec(href ?? '')?.[1];
        let cta;
        if (number) {
            const label = node => node?.textContent.trim();
            cta = {
                href, number,
                heading: label(card.querySelector('h2')),
                message: label(card.querySelector('p'))?.replace(/\s*\n\s*/g, ' '),
                buttonLabel: label(button),
                directLabel: label(card.querySelector('.contact-phone-wrapper > span')),
                display: label(card.querySelector('.contact-card-phone-link'))
            };
        }
        const showHours = Boolean(card?.querySelector('[data-opening-hours]'));
        const showAddress = Boolean(card?.querySelector('[data-shop-address]'));
        el.innerHTML = getSharedContactBlockHtml({ cta, showHours, showAddress, showEmail });
    });
}

function copyContactPhone(btn) {
    if (!btn) return;
    const phoneToCopy = btn.getAttribute('data-phone') || SITE_CONFIG.WHATSAPP_DISPLAY;
    const originalHtml = btn.innerHTML;
    const originalLabel = btn.getAttribute('aria-label') || 'Copy phone number';
    const srLive = btn.closest('.shared-contact-card, .contact-page-block')?.querySelector('.copy-status-sr');

    function showFeedback(success, message) {
        if (success) {
            btn.classList.add('copied');
            btn.classList.remove('btn-outline-secondary', 'copy-failed');
            btn.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i> <span class="copy-btn-text">Copied</span>';
            btn.setAttribute('aria-label', 'Phone number copied to clipboard');
        } else {
            btn.classList.add('copy-failed');
            btn.classList.remove('btn-outline-secondary', 'copied');
            btn.innerHTML = '<i class="fas fa-exclamation-circle" aria-hidden="true"></i> <span class="copy-btn-text">Copy failed</span>';
            btn.setAttribute('aria-label', 'Copy failed - long-press to copy');
        }

        if (srLive) {
            srLive.textContent = message;
        }

        setTimeout(() => {
            btn.className = 'btn btn-sm btn-outline-secondary btn-copy-phone d-inline-flex align-items-center gap-1 py-0 px-2';
            btn.innerHTML = originalHtml;
            btn.setAttribute('aria-label', originalLabel);
            if (srLive) srLive.textContent = '';
        }, 2000);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(phoneToCopy)
            .then(() => showFeedback(true, 'Phone number copied to clipboard'))
            .catch(() => fallbackCopy());
    } else {
        fallbackCopy();
    }

    function fallbackCopy() {
        try {
            const textArea = document.createElement('textarea');
            textArea.value = phoneToCopy;
            textArea.style.position = 'fixed';
            textArea.style.top = '-9999px';
            textArea.style.left = '-9999px';
            textArea.setAttribute('readonly', '');
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            const successful = document.execCommand('copy');
            document.body.removeChild(textArea);
            if (successful) {
                showFeedback(true, 'Phone number copied to clipboard');
            } else {
                showFeedback(false, 'Copy failed - long-press to copy');
            }
        } catch (err) {
            showFeedback(false, 'Copy failed - long-press to copy');
        }
    }
}
window.copyContactPhone = copyContactPhone;

function renderContactSocial() {
    document.querySelectorAll('main .footer-social').forEach(container => {
        let html = '';
        const s = SITE_CONFIG.SOCIAL;
        if (s.instagram) {
            html += `<a href="${escapeHtml(s.instagram)}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>`;
        }
        if (s.facebook) {
            html += `<a href="${escapeHtml(s.facebook)}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>`;
        }
        if (s.linkedin) {
            html += `<a href="${escapeHtml(s.linkedin)}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>`;
        }
        if (s.youtube) {
            html += `<a href="${escapeHtml(s.youtube)}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>`;
        }
        if (s.other) {
            html += `<a href="${escapeHtml(s.other)}" target="_blank" rel="noopener noreferrer" aria-label="Social Link"><i class="fas fa-link"></i></a>`;
        }
        if (html) {
            container.innerHTML = html;
            container.style.display = 'flex';
        } else {
            container.style.display = 'none';
        }
    });
}

// ==========================================
// 9. SHARED COMPONENTS & NAVIGATION
// ==========================================
async function loadComponents() {
    const basePath = getBasePath();
    const headerElement = document.getElementById('header-placeholder');
    const headerPlaceholder = headerElement?.dataset.prerendered === 'true' ? null : headerElement;
    const footerElement = document.getElementById('footer-placeholder');
    const footerPlaceholder = footerElement?.dataset.prerendered === 'true' ? null : footerElement;

    if (!headerPlaceholder && !footerPlaceholder) {
        renderSharedContactBlocks();
        renderContactSocial();
        setActiveNavigation();
        initNavigation();
        initLazyBackgrounds();
        initHeroCarousel();
        updateThemeToggleButtons(document.documentElement.getAttribute('data-theme') || 'light');
        return;
    }

    try {
        const fetches = [];
        if (headerPlaceholder) fetches.push(fetch(basePath + 'layout/header.html'));
        if (footerPlaceholder) fetches.push(fetch(basePath + 'layout/footer.html'));

        const responses = await Promise.all(fetches);
        let respIdx = 0;

        if (headerPlaceholder) {
            const hResp = responses[respIdx++];
            if (hResp.ok) {
                const html = await hResp.text();
                headerPlaceholder.innerHTML = html;
                adaptComponentLinks(headerPlaceholder, basePath);
            }
        }

        if (footerPlaceholder) {
            const fResp = responses[respIdx++];
            if (fResp.ok) {
                const html = await fResp.text();
                footerPlaceholder.innerHTML = html;
                adaptComponentLinks(footerPlaceholder, basePath);
            }
        }

        renderSharedContactBlocks();
        renderContactSocial();
        setActiveNavigation();
        initNavigation();
        initLazyBackgrounds();
        initHeroCarousel();
        updateThemeToggleButtons(document.documentElement.getAttribute('data-theme') || 'light');
    } catch (error) {
        console.error('Error loading shared components:', error);
    }
}

function adaptComponentLinks(container, basePath) {
    if (basePath === './' || basePath === '/') {
        container.querySelectorAll('[href^="../"], [src^="../"], [srcset^="../"]').forEach(el => {
            for (const attribute of ['href', 'src', 'srcset']) {
                const value = el.getAttribute(attribute);
                if (value?.startsWith('../')) el.setAttribute(attribute, value.replace(/^\.\.\//, basePath));
            }
        });
    }
}

function setActiveNavigation() {
    const path = window.location.pathname;
    const isCategoriesIndex = path.endsWith('/categories/') || path.endsWith('/categories/index.html');
    const isCategoryPage = path.includes('/categories/') && !isCategoriesIndex;
    const isProducts = path.includes('/products/');
    const isAbout = path.includes('/about/');
    const isContact = path.includes('/contact/');
    const isHome = (path.endsWith('/') || path.endsWith('index.html')) && !path.includes('/categories/') && !isProducts && !isAbout && !isContact && !path.includes('/privacy/') && !path.includes('/terms/') && !path.includes('/404/');

    document.querySelectorAll('.nav-link-desktop').forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href') || '';

        if (isHome) {
            if (href === '/' || href === './' || href === 'index.html' || (href.endsWith('index.html') && !href.includes('#') && !href.includes('/'))) {
                link.classList.add('active');
            }
        } else if (isCategoriesIndex) {
            if (href === '/categories/' || href.includes('categories/index.html') || href.endsWith('/categories/')) {
                link.classList.add('active');
            }
        } else if (isProducts || isCategoryPage) {
            if (href.includes('products/')) {
                link.classList.add('active');
            }
        } else if (isAbout) {
            if (href.includes('about/')) {
                link.classList.add('active');
            }
        } else if (isContact) {
            if (href.includes('contact/')) {
                link.classList.add('active');
            }
        }
    });
}

function initNavigation() {
    const mainNav = document.getElementById('main-nav');
    if (!mainNav) return;
    if (mainNav.dataset.navInitialized === 'true') return;
    mainNav.dataset.navInitialized = 'true';

    const hamburger = mainNav.querySelector('.hamburger');
    const navMenu = mainNav.querySelector('.nav-menu');
    const navLinks = mainNav.querySelectorAll('.nav-link-desktop');

    function closeMenu(returnFocusToHamburger) {
        if (!mainNav.classList.contains('open')) return;
        mainNav.classList.remove('open');
        if (hamburger) {
            hamburger.setAttribute('aria-expanded', 'false');
            if (returnFocusToHamburger) {
                hamburger.focus();
            }
        }
    }

    function openMenu() {
        if (mainNav.classList.contains('open')) return;
        mainNav.classList.add('open');
        if (hamburger) {
            hamburger.setAttribute('aria-expanded', 'true');
        }
        const firstLink = navMenu ? navMenu.querySelector('a.nav-link-desktop, a[href]') : null;
        if (firstLink) {
            firstLink.focus();
        }
    }

    function toggleMenu() {
        if (mainNav.classList.contains('open')) {
            closeMenu(true);
        } else {
            openMenu();
        }
    }

    if (hamburger) {
        hamburger.addEventListener('click', (e) => {
            e.preventDefault();
            toggleMenu();
        });
    }

    // Activate a menu link -> menu closes, normal navigation/scroll proceeds (do NOT force focus back to hamburger)
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            closeMenu(false);
        });
    });

    // Escape closes mobile menu if open
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' || e.key === 'Esc') {
            if (mainNav.classList.contains('open')) {
                e.preventDefault();
                closeMenu(true);
            }
        }
    });
}

window.initNavigation = initNavigation;
window.setActiveNavigation = setActiveNavigation;

// ==========================================
// 10. HERO IMAGE CAROUSEL ENGINE (V8)
// ==========================================
function initHeroCarousel() {
    const carousels = document.querySelectorAll('.hero-carousel');
    if (!carousels.length) return;

    carousels.forEach(carousel => {
        if (carousel.dataset.carouselInitialized === 'true') return;

        const slides = carousel.querySelectorAll('.carousel-slide');
        if (slides.length <= 1) return;

        carousel.dataset.carouselInitialized = 'true';

        const dots = carousel.querySelectorAll('.carousel-dot');
        const prevBtn = carousel.querySelector('.carousel-prev');
        const nextBtn = carousel.querySelector('.carousel-next');
        const pauseBtn = carousel.querySelector('.carousel-pause');

        let currentIndex = 0;
        let selectionRequest = 0;
        slides.forEach((slide, idx) => {
            if (slide.classList.contains('active')) {
                currentIndex = idx;
            }
        });

        dots.forEach((dot, idx) => {
            const isActive = (idx === currentIndex);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
            if (isActive) {
                dot.setAttribute('aria-current', 'true');
                dot.classList.add('active');
            } else {
                dot.removeAttribute('aria-current');
                dot.classList.remove('active');
            }
        });

        let isUserPaused = false;
        let isHovered = false;
        let isFocused = false;
        let timer = null;
        const interval = 5000;

        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        async function updateSlide(newIndex) {
            const request = ++selectionRequest;
            const targetIndex = (newIndex + slides.length) % slides.length;
            if (targetIndex === currentIndex) return;

            const targetImage = slides[targetIndex].querySelector('img');
            if (targetImage) {
                targetImage.loading = 'eager';
                try {
                    await targetImage.decode();
                } catch (error) {
                    return;
                }
                if (!targetImage.naturalWidth) return;
            }

            if (request !== selectionRequest) return;

            slides[currentIndex].classList.remove('active');
            if (dots[currentIndex]) {
                dots[currentIndex].classList.remove('active');
                dots[currentIndex].setAttribute('aria-selected', 'false');
                dots[currentIndex].removeAttribute('aria-current');
            }

            currentIndex = targetIndex;

            slides[currentIndex].classList.add('active');
            if (dots[currentIndex]) {
                dots[currentIndex].classList.add('active');
                dots[currentIndex].setAttribute('aria-selected', 'true');
                dots[currentIndex].setAttribute('aria-current', 'true');
            }
        }

        function nextSlide() {
            updateSlide(currentIndex + 1);
        }

        function prevSlide() {
            updateSlide(currentIndex - 1);
        }

        function shouldRun() {
            return !prefersReducedMotion && !isUserPaused && !isHovered && !isFocused;
        }

        function startTimer() {
            stopTimer();
            if (shouldRun()) {
                timer = setInterval(nextSlide, interval);
            }
        }

        function stopTimer() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                startTimer();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                startTimer();
            });
        }

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                updateSlide(idx);
                startTimer();
            });

            // Arrow-key roving focus movement between dots (P3b)
            dot.addEventListener('keydown', (e) => {
                let targetIdx = null;
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    targetIdx = (idx + 1) % dots.length;
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    targetIdx = (idx - 1 + dots.length) % dots.length;
                } else if (e.key === 'Home') {
                    e.preventDefault();
                    targetIdx = 0;
                } else if (e.key === 'End') {
                    e.preventDefault();
                    targetIdx = dots.length - 1;
                }

                if (targetIdx !== null) {
                    dots[targetIdx].focus();
                    updateSlide(targetIdx);
                    startTimer();
                }
            });
        });

        if (pauseBtn) {
            pauseBtn.addEventListener('click', () => {
                isUserPaused = !isUserPaused;
                pauseBtn.setAttribute('aria-pressed', isUserPaused ? 'true' : 'false');
                pauseBtn.setAttribute('aria-label', isUserPaused ? 'Resume carousel autoplay' : 'Pause carousel autoplay');
                const icon = pauseBtn.querySelector('i');
                if (icon) {
                    icon.className = isUserPaused ? 'fas fa-play' : 'fas fa-pause';
                }
                if (isUserPaused) {
                    stopTimer();
                } else {
                    startTimer();
                }
            });
        }

        carousel.addEventListener('mouseenter', () => {
            isHovered = true;
            stopTimer();
        });

        carousel.addEventListener('mouseleave', () => {
            isHovered = false;
            startTimer();
        });

        carousel.addEventListener('focusin', () => {
            isFocused = true;
            stopTimer();
        });

        carousel.addEventListener('focusout', (e) => {
            if (!carousel.contains(e.relatedTarget)) {
                isFocused = false;
                startTimer();
            }
        });

        if (!prefersReducedMotion) {
            startTimer();
        }
    });
}

// ==========================================
// 11. THEME ENGINE (Section B)
// ==========================================
const THEME_STORAGE_KEY = 'msr-theme';

function getStoredTheme() {
    try {
        return localStorage.getItem(THEME_STORAGE_KEY);
    } catch (e) {
        return null;
    }
}

function setStoredTheme(theme) {
    try {
        localStorage.setItem(THEME_STORAGE_KEY, theme);
    } catch (e) {}
}

function getSystemTheme() {
    return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
}

function initHomeCarouselBackdrop() {
    const carousel = document.querySelector('.hero-carousel-home');
    const track = carousel?.querySelector('.hero-carousel-track');
    if (!carousel || !track || carousel.dataset.carouselBackdropInitialized === 'true') return;

    const slides = Array.from(track.querySelectorAll('.carousel-slide'));
    if (!slides.length) return;

    const backdrop = document.createElement('div');
    backdrop.className = 'carousel-backdrop-layer';
    backdrop.setAttribute('aria-hidden', 'true');
    backdrop.hidden = true;

    const canvas = document.createElement('canvas');
    canvas.className = 'carousel-backdrop-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    backdrop.appendChild(canvas);
    track.insertBefore(backdrop, track.firstChild);
    carousel.dataset.carouselBackdropInitialized = 'true';

    const context = canvas.getContext('2d');
    if (!context) return;

    let renderRequest = 0;
    let renderedSource = '';

    function clearBackdrop() {
        renderedSource = '';
        delete canvas.dataset.source;
        backdrop.hidden = true;
        if (canvas.width || canvas.height) {
            canvas.width = 0;
            canvas.height = 0;
        }
    }

    async function renderActiveBackdrop() {
        const request = ++renderRequest;
        const activeSlide = slides.find(slide => slide.classList.contains('active'));
        const image = activeSlide?.querySelector('img');
        if (!image || !image.complete || !image.naturalWidth || !image.currentSrc) {
            clearBackdrop();
            return;
        }

        const selectedSource = image.currentSrc;
        try {
            await image.decode();
        } catch (error) {
            if (request === renderRequest) clearBackdrop();
            return;
        }

        if (request !== renderRequest || !activeSlide.classList.contains('active') ||
            image.currentSrc !== selectedSource || !image.naturalWidth) return;

        const scale = Math.min(1, 128 / Math.max(image.naturalWidth, image.naturalHeight));
        canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
        canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));

        try {
            context.drawImage(image, 0, 0, canvas.width, canvas.height);
        } catch (error) {
            clearBackdrop();
            return;
        }

        renderedSource = selectedSource;
        canvas.dataset.source = selectedSource;
        backdrop.hidden = false;
    }

    slides.forEach(slide => {
        const image = slide.querySelector('img');
        if (!image) return;

        image.addEventListener('load', () => {
            if (slide.classList.contains('active')) renderActiveBackdrop();
        });
        image.addEventListener('error', () => {
            if (slide.classList.contains('active')) clearBackdrop();
        });
    });

    const activeSlideObserver = new MutationObserver(() => {
        renderActiveBackdrop();
    });
    slides.forEach(slide => {
        activeSlideObserver.observe(slide, { attributes: true, attributeFilter: ['class'] });
    });

    window.addEventListener('resize', () => {
        const activeImage = slides.find(slide => slide.classList.contains('active'))?.querySelector('img');
        if (!activeImage || activeImage.currentSrc !== renderedSource) renderActiveBackdrop();
    }, { passive: true });

    renderActiveBackdrop();
}

function applyTheme(theme) {
    const activeTheme = theme || getStoredTheme() || getSystemTheme() || 'light';
    const isDark = (activeTheme === 'dark');
    document.documentElement.setAttribute('data-theme', activeTheme);
    if (isDark) {
        document.documentElement.classList.add('dark-mode');
        if (document.body) document.body.classList.add('dark-mode');
    } else {
        document.documentElement.classList.remove('dark-mode');
        if (document.body) document.body.classList.remove('dark-mode');
    }
    updateThemeToggleButtons(activeTheme);
}

function updateThemeToggleButtons(theme) {
    const isDark = (theme === 'dark');
    const label = isDark ? 'Switch to light theme' : 'Switch to dark theme';
    const iconClass = isDark ? 'fas fa-sun' : 'fas fa-moon';
    const textLabel = isDark ? 'Light' : 'Dark';

    document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
        btn.setAttribute('aria-label', label);
        btn.setAttribute('title', label);
        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = iconClass;
        }
        const textSpan = btn.querySelector('.theme-toggle-text');
        if (textSpan) {
            textSpan.textContent = textLabel;
        }
    });
}

function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme') || (document.documentElement.classList.contains('dark-mode') ? 'dark' : 'light');
    const newTheme = (currentTheme === 'dark') ? 'light' : 'dark';
    setStoredTheme(newTheme);
    applyTheme(newTheme);
}

window.toggleTheme = toggleTheme;

function initThemeListeners() {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.theme-toggle-btn');
        if (btn) {
            e.preventDefault();
            toggleTheme();
        }
    });

    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!getStoredTheme()) {
                applyTheme(e.matches ? 'dark' : 'light');
            }
        });
    }

    applyTheme(getStoredTheme() || getSystemTheme());
}

if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initHeroCarousel();
            initHomeCarouselBackdrop();
            initThemeListeners();
            initNavigation();
        });
    } else {
        initHeroCarousel();
        initHomeCarouselBackdrop();
        initThemeListeners();
        initNavigation();
    }
}
