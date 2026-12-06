// No dependencies: node tools/prerender.mjs. Generated blocks are marked in HTML.
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = p => fs.readFileSync(path.join(root, p), 'utf8').replaceAll('\r\n', '\n');
const write = (p, s) => fs.writeFileSync(path.join(root, p), s);
const data = JSON.parse(read('assets/json/product_list.json'));
const faq = JSON.parse(read('assets/json/faq.json'));
const eventSentence = 'We handle events such as birthday, naming ceremony, marriage, reception, retirement, puberty function, baby shower, get-together and reunions.';
const originalPages = new Map();
const manifest = JSON.parse(read('assets/json/image-manifest.json'));
// SHA-384 computed from the exact, unchanged CDN versions in this site.
const cdnIntegrity = JSON.parse(read('tools/cdn-integrity.json'));
function secureCdnTags(html) {
    return html.replace(/<(?:link|script)\b[^>]*>/g, tag => {
        const url = /(?:href|src)="([^"]+)"/.exec(tag)?.[1];
        if (!cdnIntegrity[url]) return tag;
        return tag.replace(/\s+(?:integrity|crossorigin)="[^"]*"/g, '').replace(/>$/, ` integrity="${cdnIntegrity[url]}" crossorigin="anonymous">`);
    });
}
function skipLink(html) {
    html = html.replace(/\s*<a class="skip-link"[^>]*>Skip to main content<\/a>/g, '');
    html = html.replace(/(<body\b[^>]*>)/, '$1\n    <a class="skip-link" href="#main-content">Skip to main content</a>');
    return html.replace(/<main\b([^>]*)>/, (_, attrs) => `<main${attrs.replace(/\s+(?:id|tabindex)="[^"]*"/g, '')} id="main-content" tabindex="-1">`);
}
const context = vm.createContext({ console, URL, window: { location: {} } });
vm.runInContext(read('assets/js/site-config.js'), context);
vm.runInContext(read('assets/js/app.js'), context);
context.catalogue = data;
context.manifest = manifest;
vm.runInContext('_imageManifestCache = manifest;', context);
const config = context.MSR_SITE_CONFIG;
const esc = context.escapeHtml;
const absolute = p => new URL(p, config.SITE_URL + '/').href;
const marker = (name, html) => `<!-- ${name}:START -->\n${html.trim().replace(/[\t ]+$/gm, '')}\n<!-- ${name}:END -->`;

// Find an element's matching closing tag, including nested elements of its type.
function elementRange(html, opening) {
    const match = opening.exec(html);
    if (!match) throw new Error(`Missing element ${opening}`);
    const tag = /^<(\w+)/.exec(match[0])[1];
    const tokens = new RegExp(`</?${tag}\\b[^>]*>`, 'g');
    tokens.lastIndex = match.index + match[0].length;
    let depth = 1, token;
    while ((token = tokens.exec(html))) {
        depth += token[0].startsWith('</') ? -1 : 1;
        if (!depth) return { start: match.index, inner: match.index + match[0].length, close: token.index, end: tokens.lastIndex, open: match[0] };
    }
    throw new Error(`Unclosed ${tag}`);
}
function fill(html, opening, content, prerendered = false) {
    const r = elementRange(html, opening);
    const open = prerendered && !r.open.includes('data-prerendered=') ? r.open.replace(/>$/, ' data-prerendered="true">') : r.open;
    return html.slice(0, r.start) + open + '\n' + content + '\n' + html.slice(r.close);
}
function block(html, name, content) {
    const expression = new RegExp(`<!-- ${name}:START -->[\\s\\S]*?<!-- ${name}:END -->`);
    if (!expression.test(html)) throw new Error(`Missing marker ${name}`);
    return html.replace(expression, () => marker(name, content));
}
function socials() {
    return Object.entries(config.SOCIAL).filter(([, url]) => url).map(([name, url]) => `<a href="${esc(url)}" target="_blank" rel="noopener noreferrer" aria-label="${name[0].toUpperCase() + name.slice(1)}"><i class="fab fa-${name === 'facebook' ? 'facebook-f' : name}"></i></a>`).join('\n');
}
function shared(html) {
    html = html.replace(/<p class="footer-description">[\s\S]*?<\/p>/g, `<p class="footer-description">${esc(config.SUMMARY)}</p>`);
    if (html.includes('class="footer-social"')) html = fill(html, /<div class="footer-social"[^>]*>/, marker('SOCIAL', socials()));
    if (html.includes('data-shared-contact="footer"')) html = fill(html, /<div[^>]*data-shared-contact="footer"[^>]*>/, marker('CONTACT', context.getSharedContactBlockHtml({ variant: 'footer' })));
    html = html.replace(/(<div class="footer-bottom-row">\s*<p>)[\s\S]*?(<\/p>)/, `$1&copy; ${new Date().getUTCFullYear()} ${esc(config.BUSINESS_NAME)}$2`);
    html = html.replace(/(<img\b[^>]*src="[^\"]*logo[^\"]*"[^>]*alt=")[^"]*(")/g, `$1${esc(config.BUSINESS_NAME)} logo$2`);
    return html;
}

// Keep public partials useful for pages created from the page template too.
const header = shared(read('layout/header.html'));
const footer = secureCdnTags(shared(read('layout/footer.html')));
write('layout/header.html', header);
write('layout/footer.html', footer);
write('assets/templates/page-template.html', secureCdnTags(skipLink(read('assets/templates/page-template.html'))));

const basic = [
    ['index.html', '/', `Wedding & Event Materials in Trichy | ${config.SHORT_NAME}`, 'Wedding and event decoration materials for rent, for sale and decoration in Trichy and all over Tamil Nadu. Enquire on WhatsApp.'],
    ['products/index.html', '/products/', `Event Products in Trichy | ${config.SHORT_NAME}`, 'Wedding and event decoration materials in Trichy and across Tamil Nadu. Browse our collections and enquire on WhatsApp.'],
    ['categories/index.html', '/categories/', `All Collections | ${config.SHORT_NAME}`, 'Explore sofa, mate, screen, flower, bouquet, mums and carnation collections. Message us on WhatsApp for prices and availability.'],
    ['about/index.html', '/about/', `About | ${config.BUSINESS_NAME}`, 'Learn about MSR Tent Mart in Trichy: wedding and event decoration materials for rent, for sale and decoration across Tamil Nadu.'],
    ['contact/index.html', '/contact/', `Contact | ${config.BUSINESS_NAME}`, 'Message us on WhatsApp for wedding and event decoration prices and availability in Trichy and Tamil Nadu. We reply within 1 day.'],
    ['faq/index.html', '/faq/', `Frequently Asked Questions | ${config.SHORT_NAME}`, 'Answers about delivery, rental, payment and event decoration in Trichy and Tamil Nadu. Message us on WhatsApp for enquiries.'],
    ['privacy/index.html', '/privacy/', `Privacy Policy | ${config.SHORT_NAME}`, 'Read the privacy policy for this wedding and event decoration catalogue and WhatsApp enquiries.'],
    ['terms/index.html', '/terms/', `Terms of Use | ${config.SHORT_NAME}`, 'Read the terms of use for this wedding and event decoration catalogue. Contact us on WhatsApp with questions.'],
    ['404.html', '/404.html', `Page Not Found | ${config.SHORT_NAME}`, 'This page could not be found. Browse our wedding and event decoration collections or contact us on WhatsApp.']
];
const pages = basic.concat(data.categories.map(c => [c.pageUrl, '/' + c.pageUrl, `Wedding ${c.name} Collection | ${config.SHORT_NAME}, Trichy`, `${c.name} collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.`]));
const productImage = p => p.image || p.groupImage;
function cards(products) {
    return products.map(p => {
        if (!productImage(p) || !fs.existsSync(path.join(root, productImage(p)))) throw new Error(`Missing image: ${p.code}`);
        return context.renderProductCard(p, data.categories.find(c => c.id === p.categoryId));
    }).join('\n');
}
function categoryCards(base) {
    return data.categories.map(c => `<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card">
            <div class="service-image" data-bg="${base}${esc(c.heroImage)}"><i class="${esc(c.icon)} position-absolute top-50 start-50 translate-middle"></i></div>
            <h3 class="h4">${esc(c.name)} Collection</h3><p>${esc(c.description)}</p>
            <span class="badge mb-3">${data.products.filter(p => p.categoryId === c.id).length} items</span>
            <a href="${base}${esc(c.pageUrl)}" class="btn btn-sm btn-outline-primary mt-auto">View ${esc(c.name)} Collection</a>
        </div></div>`).join('\n');
}
function schemas(url, title, description, category, file) {
    const graph = [];
    if (file === 'faq/index.html') {
        return `<script type="application/ld+json">\n${JSON.stringify({ '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: faq.map(({ question, answer }) => ({ '@type': 'Question', name: question, acceptedAnswer: { '@type': 'Answer', text: answer } })) }, null, 2).replaceAll('<', '\\u003c')}\n</script>`;
    }
    if (file === 'index.html') {
        graph.push({ '@type': ['Organization', 'LocalBusiness'], '@id': absolute('/#business'), name: config.BUSINESS_NAME, url: absolute('/'), logo: absolute(config.LOGO), description: config.INTRO, telephone: config.WHATSAPP_DISPLAY, areaServed: [{ '@type': 'City', name: 'Trichy' }, { '@type': 'AdministrativeArea', name: 'Tamil Nadu' }], sameAs: Object.values(config.SOCIAL), knowsAbout: config.PRODUCT_TYPES });
        graph.push({ '@type': 'WebSite', '@id': absolute('/#website'), name: config.BUSINESS_NAME, url: absolute('/') });
    } else if (category || file === 'products/index.html' || file === 'categories/index.html') {
        const products = category ? data.products.filter(p => p.categoryId === category.id) : data.products;
        const isList = file === 'categories/index.html';
        const items = isList ? data.categories : products;
        graph.push({ '@type': 'CollectionPage', '@id': url, name: title, description, url, mainEntity: {
            '@type': 'ItemList', numberOfItems: items.length,
            itemListElement: items.map((item, i) => ({ '@type': 'ListItem', position: i + 1, item: isList ? {
                '@type': 'CollectionPage', name: `${item.name} Collection`, url: absolute(item.pageUrl)
            } : {
                '@type': 'Thing', name: item.name, description: item.description, url: `${url}#${encodeURIComponent(item.id)}`, image: absolute(productImage(item)),
                identifier: { '@type': 'PropertyValue', propertyID: 'sku', value: item.code }
            } }))
        } });
        const crumbs = [{ name: 'Home', item: absolute('/') }];
        if (category) crumbs.push({ name: 'All Categories', item: absolute('/categories/') });
        crumbs.push({ name: category ? `${category.name} Collection` : isList ? 'All Categories' : 'All Products', item: url });
        graph.push({ '@type': 'BreadcrumbList', itemListElement: crumbs.map((c, i) => ({ '@type': 'ListItem', position: i + 1, ...c })) });
    }
    return graph.length ? `<script type="application/ld+json">\n${JSON.stringify({ '@context': 'https://schema.org', '@graph': graph }, null, 2).replaceAll('<', '\\u003c')}\n</script>` : '';
}
function metadata(url, title, description, category, file) {
    if (title.length >= 60 || description.length >= 160) throw new Error(`Metadata too long: ${file}`);
    if ((category || file === 'index.html' || file === 'products/index.html') && (description.length < 110 || description.length > 155)) throw new Error(`Local description must be 110-155 characters: ${file}`);
    const image = absolute(config.SHARE_IMAGE);
    return `<title>${esc(title)}</title>
    <meta name="description" content="${esc(description)}">
    <link rel="canonical" href="${esc(url)}">
    <meta property="og:type" content="website">
    ${Object.entries({ title, description, url, image, site_name: config.BUSINESS_NAME }).map(([k,v]) => `<meta property="og:${k}" content="${esc(v)}">`).join('\n    ')}
    <meta name="twitter:card" content="summary_large_image">
    ${Object.entries({ title, description, url, image, site_name: config.BUSINESS_NAME }).map(([k,v]) => `<meta name="twitter:${k}" content="${esc(v)}">`).join('\n    ')}
    ${schemas(url, title, description, category, file)}`;
}

for (const [file, route, title, description] of pages) {
    context.window.location = { pathname: route, href: absolute(route) };
    const category = data.categories.find(c => c.pageUrl === file);
    const base = file.includes('/') ? '../' : '';
    // FAQ uses the existing page shell and a dedicated content template on every build.
    let html = file === 'faq/index.html' ? fill(read('contact/index.html'), /<main\b[^>]*>/, read('assets/templates/faq-content.html')) : read(file);
    if (file === 'faq/index.html') {
        fs.mkdirSync(path.join(root, 'faq'), { recursive: true });
        const groups = [...new Set(faq.map(item => item.group))];
        html = block(html, 'FAQ', groups.map((group, i) => `<section class="mb-5" aria-labelledby="faq-group-${i}"><h2 class="h3 mb-4" id="faq-group-${i}">${esc(group)}</h2>\n${faq.filter(item => item.group === group).map(({ question, answer }) => `<div class="mb-4" data-faq-item><h3 class="h5" data-faq-question>${esc(question)}</h3><p data-faq-answer>${esc(answer)}</p></div>`).join('\n')}</section>`).join('\n'));
        html = html.replace('data-faq-whatsapp', `data-faq-whatsapp href="https://wa.me/${config.WHATSAPP_NUMBER}"`);
    }
    originalPages.set(file, file === 'faq/index.html' && fs.existsSync(path.join(root, file)) ? read(file) : html);
    if (file === 'about/index.html' || file === 'contact/index.html') {
        html = html.replace(/\s*<meta name="robots" content="noindex"\s*\/?>/g, '').replace(/\s*<!-- Remove noindex when the owner approves this page\. -->/g, '');
    }
    if (file === '404.html' && !/<meta name="robots" content="noindex"/.test(html)) html = html.replace('</head>', '<meta name="robots" content="noindex">\n</head>');
    html = html.replace(/<!-- NOJS-IMAGES -->\s*<noscript>[\s\S]*?<\/noscript>\s*/g, '');
    // These tags are all owned by the build. Preserve robots, theme and resource tags.
    html = html.replace(/<!-- SEO:START -->[\s\S]*?<!-- SEO:END -->\s*/g, '');
    html = html.replace(/<title>[\s\S]*?<\/title>\s*/g, '')
        .replace(/<meta\b[^>]*(?:name="(?:description|twitter:[^"]*)"|property="og:[^"]*")[^>]*>\s*/g, '')
        .replace(/<link\b[^>]*rel="canonical"[^>]*>\s*/g, '')
        .replace(/<script\b[^>]*type="application\/ld\+json"[^>]*>[\s\S]*?<\/script>\s*/g, '');
    html = html.replace('</head>', marker('SEO', metadata(absolute(route), title, description, category, file)) + '\n</head>');
    html = html.replace(/<html\b[^>]*>/, '<html lang="en">');
    if (!html.includes('src="' + base + 'assets/js/site-config.js"')) html = html.replace(/(<script src="[^\"]*assets\/js\/app.js"><\/script>)/, `<script src="${base}assets/js/site-config.js"></script>\n    $1`);

    for (const key of ['INTRO', 'SUMMARY', 'ENQUIRY_TEXT']) {
        html = html.replace(new RegExp(`(<p[^>]*data-site-text="${key}"[^>]*>)[\\s\\S]*?<\\/p>`, 'g'), (_, open) => open + esc(config[key]) + '</p>');
    }
    html = html.replace(/<a\b[^>]*data-instagram-photos[^>]*>/g, `<a data-instagram-photos href="${esc(config.SOCIAL.instagram)}" target="_blank" rel="noopener noreferrer" class="gallery-view-all">`);
    if (file === 'contact/index.html') html = fill(html, /<div class="footer-social[^\"]*"[^>]*>/, marker('SOCIAL', socials()));
    if (file === 'index.html' || file === 'contact/index.html') {
        html = fill(html, /<div[^>]*data-shared-contact="main"[^>]*>/, marker('MAIN-CONTACT', context.getSharedContactBlockHtml()));
    }

    if (file === 'index.html') {
        if (!html.includes('<!-- HEADER:START -->')) html = html.replace(/<header>[\s\S]*?<\/header>/, marker('HEADER', header.replaceAll('../assets/', 'assets/')));
        else html = block(html, 'HEADER', header.replaceAll('../assets/', 'assets/'));
        if (!html.includes('<!-- FOOTER:START -->')) html = html.replace(/<footer>[\s\S]*?<\/footer>/, marker('FOOTER', footer.replaceAll('../assets/', 'assets/').replace(/<script[\s\S]*?<\/script>/g, '')));
        else html = block(html, 'FOOTER', footer.replaceAll('../assets/', 'assets/').replace(/<script[\s\S]*?<\/script>/g, ''));
        html = fill(html, /<div class="row gap-responsive mt-5"[^>]*>/, marker('CATEGORIES', categoryCards(base)), true);
        const about = `<section class="services-section py-4" aria-labelledby="business-heading"><div class="container-max mx-auto px-responsive">
            <h2 class="section-title" id="business-heading">About ${esc(config.BUSINESS_NAME)}</h2>
            <p>${esc(config.INTRO)}</p><p>${esc(config.SUMMARY)} We serve ${esc(config.SERVICE_AREA)}.</p>
            <p>${esc(config.ENQUIRY_TEXT)}</p>
            <ul>${config.APPROVED_SERVICES.map(s => `<li>${esc(s)}</li>`).join('')}</ul>
            <p>${esc(eventSentence)}</p>
        </div></section>`;
        if (html.includes('<!-- BUSINESS:START -->')) html = block(html, 'BUSINESS', about);
        else html = html.replace('<!-- Featured Services -->', marker('BUSINESS', about) + '\n\n        <!-- Featured Services -->');
    } else {
        const partialHeader = header.replaceAll('../assets/', base + 'assets/');
        const partialFooter = footer.replaceAll('../assets/', base + 'assets/').replace(/<script[\s\S]*?<\/script>/g, '');
        if (html.includes('id="header-placeholder"')) html = fill(html, /<div id="header-placeholder"[^>]*>/, marker('HEADER', partialHeader), true);
        if (html.includes('id="footer-placeholder"')) html = fill(html, /<div id="footer-placeholder"[^>]*>/, marker('FOOTER', partialFooter), true);
    }
    if (category) {
        const items = data.products.filter(p => p.categoryId === category.id);
        const notice = category.hasGroupReferenceOnly ? `<div class="col-12 mb-4"><div class="alert alert-info py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert"><div><i class="fas fa-palette me-2 fs-5"></i><strong>${esc(category.name)} Color Swatch Collection:</strong> Collection reference photo; check availability on WhatsApp.</div><a href="${base}${esc(category.groupImage)}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">View Full Swatch Poster</a></div></div>` : '';
        html = fill(html, /<div class="row gap-responsive" id="products-grid"[^>]*>/, marker('PRODUCTS', notice + cards(items)), true);
        html = fill(html, /<p class="hero-description"[^>]*>/, esc(category.description));
        html = fill(html, /<h2 class="section-title"[^>]*>/, `${esc(category.name)} Collection (${items.length} Items)`);
    } else if (file === 'products/index.html') {
        let toolbar = context.renderCatalogueToolbar(data);
        toolbar = fill(toolbar, /<div class="row gap-responsive" id="all-products-grid"[^>]*>/, context.renderProductGroups(data.products, data.categories), true);
        toolbar = fill(toolbar, /<div class="results-count-bar text-center" id="results-count"[^>]*>/, `Showing <strong>${data.products.length}</strong> of ${data.products.length} products`);
        html = fill(html, /<div id="products-container"[^>]*>/, marker('PRODUCTS', toolbar));
    } else if (file === 'categories/index.html') html = fill(html, /<div class="row gap-responsive" id="categories-grid"[^>]*>/, marker('CATEGORIES', categoryCards(base)), true);

    if (file === 'about/index.html') {
        const content = `<p class="text-secondary">We serve Trichy and all Tamil Nadu with delivery across Tamil Nadu and customized decoration.</p><p class="text-secondary">${esc(eventSentence)}</p>`;
        html = html.includes('<!-- CLIENT-FACTS:START -->') ? block(html, 'CLIENT-FACTS', content) : html.replace(/(<p[^>]*data-site-text="SUMMARY"[^>]*>[\s\S]*?<\/p>)/, '$1\n' + marker('CLIENT-FACTS', content));
    }
    if (file === 'contact/index.html') {
        const content = `<section class="row justify-content-center mb-5" aria-labelledby="delivery-rental"><div class="col-12 col-lg-8"><h2 class="h3 mb-4" id="delivery-rental">Delivery and rental</h2>
            <p>We deliver all over Tamil Nadu. Please inform us at least 2 days in advance.</p>
            <p>The rental period is up to 3 days.</p>
            <p>For customers outside Trichy, full payment is made first and then we deliver.</p>
            <p>Within Trichy, half the payment is paid in advance and the rest at the time of delivery.</p>
            <a href="/faq/">Read our frequently asked questions</a></div></section>`;
        html = html.includes('<!-- CLIENT-FACTS:START -->') ? block(html, 'CLIENT-FACTS', content) : html.replace('<div class="footer-social d-flex', marker('CLIENT-FACTS', content) + '\n<div class="footer-social d-flex');
    }

    // Specific descriptions for legacy carousel photos without a catalogue image key.
    const carouselAlts = {
        'assets/images/gallery/msr-tent-mart-hero-img-opt.jpg': 'Floral canopy above an event table beneath draped fabric',
        'assets/images/gallery/msr-tent-mart-white-red-rose-opt.jpg': 'Round arrangements of red and white flowers',
        'assets/images/products/sofa/sofa-01.jpeg': 'White sofas arranged in rows inside an event hall',
        'assets/images/products/mate/mate-02.jpeg': 'Cyan and white repeating pattern on a mate roll',
        'assets/images/products/mate/mate-07.jpeg': 'Coffee-coloured mate roll with a repeating outlined pattern',
        'assets/images/products/mums-peach-mm-ph-001.jpg': 'Mums collection reference poster showing multiple flower colours',
        'assets/images/products/carnation-pink-mc-pk-001.jpg': 'Carnation collection reference poster showing multiple flower colours'
    };
    html = html.replace(/<img\b[^>]*>/g, tag => {
        const src = /\bsrc="([^"]+)"/.exec(tag)?.[1]?.replace(/^(\.\.\/|\.\/|\/)/, '');
        const dimensions = manifest.images[src];
        if (dimensions?.width && dimensions?.height) {
            tag = tag.replace(/\s+(?:width|height)="[^"]*"/g, '').replace(/\s*\/?>$/, ` width="${dimensions.width}" height="${dimensions.height}">`);
        }
        let alt;
        if (src?.includes('logo')) alt = `${config.BUSINESS_NAME} logo`;
        else {
            const product = data.products.find(p => p.image === src);
            const group = data.categories.find(c => c.groupImage === src);
            if (product) alt = product.altText;
            else if (group && !tag.includes('onerror=')) alt = `${group.name} collection reference`;
            else if (tag.includes('onerror=')) return tag;
            else if (carouselAlts[src]) alt = carouselAlts[src];
            else alt = /\balt="([^"]*)"/.exec(tag)?.[1] || 'Wedding and event decoration materials';
        }
        return /\balt="[^"]*"/.test(tag) ? tag.replace(/\balt="[^"]*"/, `alt="${esc(alt)}"`) : tag.replace(/\s*\/?>$/, ` alt="${esc(alt)}">`);
    });
    if ((category || file === 'products/index.html') && !html.includes('<!-- NOJS-IMAGES -->')) html = html.replace('</head>', '<!-- NOJS-IMAGES -->\n<noscript><style>.product-img-wrap img { opacity: 1; }.product-img-wrap::before { display: none; }</style></noscript>\n</head>');
    write(file, secureCdnTags(skipLink(html)));
    console.log(`${file}: ${(html.match(/class="product-card"/g) || []).length} product cards`);
}

const indexable = pages.filter(([file]) => !['privacy/index.html', 'terms/index.html', '404.html'].includes(file));
write('robots.txt', `User-agent: *\nAllow: /\nSitemap: ${absolute('/sitemap.xml')}\n`);
// Keep prior dates for unchanged output. A supplied date makes release builds reproducible.
const previousSitemap = read('sitemap.xml');
const today = process.env.BUILD_DATE || new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Kolkata', year: 'numeric', month: '2-digit', day: '2-digit' }).format(new Date());
if (!/^\d{4}-\d{2}-\d{2}$/.test(today)) throw new Error('BUILD_DATE must be YYYY-MM-DD');
const dates = new Map([...previousSitemap.matchAll(/<url>\s*<loc>(.*?)<\/loc>\s*<lastmod>(.*?)<\/lastmod>/g)].map(m => [m[1], m[2]]));
write('sitemap.xml', `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${indexable.map(([file, route]) => {
    const url = absolute(route);
    const date = read(file) === originalPages.get(file) && dates.has(url) ? dates.get(url) : today;
    return `  <url><loc>${esc(url)}</loc><lastmod>${date}</lastmod></url>`;
}).join('\n')}\n</urlset>\n`);
// Keep existing discovery labels stable when adding pages.
function discoveryTitle(file, title) {
    if (file === 'index.html') return config.BUSINESS_NAME;
    if (file === 'products/index.html') return `All Products | ${config.SHORT_NAME}`;
    const category = data.categories.find(c => c.pageUrl === file);
    return category ? `${category.name} Collection | ${config.SHORT_NAME}` : title;
}
write('llms.txt', `# ${config.BUSINESS_NAME}\n\n> ${config.SUMMARY}\n\n${config.INTRO}\n\nWe supply: ${config.PRODUCT_TYPES.join(', ')}.\nService area: ${config.SERVICE_AREA}.\nEnquire on WhatsApp: ${config.WHATSAPP_DISPLAY} (https://wa.me/${config.WHATSAPP_NUMBER}).\n${config.ENQUIRY_TEXT}\n\nDelivery: all over Tamil Nadu, inform at least 2 days in advance.\nRental period: up to 3 days.\nPayment: outside Trichy full payment before delivery; within Trichy half in advance and the rest on delivery.\nEvents: birthday, naming ceremony, marriage, reception, retirement, puberty function, baby shower, get-together, reunions. Customized decoration available.\nDiscounts: discussed per product and event.\n\n## Pages\n${indexable.map(([file, route, title]) => `- [${discoveryTitle(file, title)}](${absolute(route)})`).join('\n')}\n\n## Social links\n${Object.entries(config.SOCIAL).map(([name, url]) => `- [${name}](${url})`).join('\n')}\n`);
