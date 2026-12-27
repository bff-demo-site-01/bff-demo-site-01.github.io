// No dependencies: node tools/prerender.mjs. Generated blocks are marked in HTML.
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = p => fs.readFileSync(path.join(root, p), 'utf8').replaceAll('\r\n', '\n');
const write = (p, s) => fs.writeFileSync(path.join(root, p), s);
const pageConfig = JSON.parse(read('assets/json/pages.json'));
const DOMAIN = pageConfig.domain;
const data = JSON.parse(read('assets/json/products.json'));
const productCardTemplate = read('assets/templates/partials/product-card.html').replace(/\n$/, '');
const cta = JSON.parse(read('assets/json/cta.json'));
const ctaTemplate = read('assets/templates/partials/whatsapp-cta.html');
const ctaMarker = '<!-- WHATSAPP-CTA:START --><!-- WHATSAPP-CTA:END -->';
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
const config = context.MSR_SITE_CONFIG;
const esc = context.escapeHtml;
const absolute = p => new URL(p, DOMAIN + '/').href;
const marker = (name, html) => `<!-- ${name}:START -->\n${html.trim().replace(/[\t ]+$/gm, '')}\n<!-- ${name}:END -->`;

const ctaFields = ['heading', 'message', 'button_label', 'direct_label', 'prefilled_text'];
const ctaNumber = /^(\d{2})(\d{5})(\d{5})$/.exec(cta.whatsapp_number ?? '');
if (!ctaNumber) throw new Error('cta.json: whatsapp_number must contain the two-digit country code and ten-digit phone number');
if (!cta.default || !cta.variants || typeof cta.variants !== 'object' || Array.isArray(cta.variants)) {
    throw new Error('cta.json: default and variants must be provided');
}
for (const field of ctaFields) {
    if (typeof cta.default[field] !== 'string' || !cta.default[field]) {
        throw new Error(`cta.json: missing default.${field}`);
    }
}
for (const [file, variant] of Object.entries(cta.variants)) {
    if (!pageConfig.pages.some(page => page.file === file) || !variant || typeof variant !== 'object' || Array.isArray(variant)) {
        throw new Error(`cta.json: invalid variant for ${file}`);
    }
    for (const [field, value] of Object.entries(variant)) {
        if (!ctaFields.includes(field) || typeof value !== 'string' || !value) {
            throw new Error(`cta.json: invalid variants.${file}.${field}`);
        }
    }
}

function renderWhatsAppCta(file) {
    const values = Object.fromEntries(ctaFields.map(field => [field, esc(cta.variants[file]?.[field] ?? cta.default[field])]));
    values.whatsapp_number = ctaNumber[0];
    values.display_number = ctaNumber.slice(2).join('');
    let rendered = ctaTemplate.replace(/\$\{([^}]*)\}/g, (_, key) => {
        if (!Object.hasOwn(values, key)) throw new Error(`${file}: unknown WhatsApp CTA placeholder ${key}`);
        return values[key];
    });
    if (rendered.includes('${')) throw new Error(`${file}: unfilled WhatsApp CTA placeholder`);
    const emailRow = file === 'about/index.html' && config.BUSINESS_EMAIL
        ? `<p class="mt-3 mb-0"><i class="fas fa-envelope me-1"></i> Reach out on email: <a href="mailto:${esc(config.BUSINESS_EMAIL)}" class="contact-card-phone-link text-decoration-underline">${esc(config.BUSINESS_EMAIL)}</a></p>`
        : '';
    const emailMarker = /^([ \t]*)<!-- CTA-EMAIL:START --><!-- CTA-EMAIL:END -->[ \t]*(?:\r?\n|$)/m;
    if (!emailMarker.test(rendered)) throw new Error(`${file}: missing email CTA marker`);
    rendered = rendered.replace(emailMarker, (_marker, indent) => emailRow ? indent + emailRow + '\n' : '');
    if (file === 'terms/index.html') {
        // The Terms card has the same markup, with its paragraph and attributes wrapped.
        rendered = rendered.replace(' or request pricing', ' or\n                                request pricing')
            .replaceAll('" target="_blank" rel="noopener noreferrer" class="',
                '"\n                                    target="_blank" rel="noopener noreferrer"\n                                    class="')
            .replace('<div class="contact-phone-wrapper', '<div\n                                class="contact-phone-wrapper');
    }
    return rendered.replace(/\n$/, '');
}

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
function fillFooterFields(template, values) {
    return template.replace(/\$\{(\w+)\}/g, (_, key) => {
        if (!Object.hasOwn(values, key)) throw new Error(`Unknown footer field ${key}`);
        return esc(values[key]);
    });
}

function renderFooter(template, includeEmail = true) {
    const socialLink = /<!-- SOCIAL:START -->\n([\s\S]*?)\n<!-- SOCIAL:END -->/.exec(template)?.[1];
    if (!socialLink) throw new Error('The footer social link template is missing');
    const socialLinks = Object.entries(config.SOCIAL).filter(([, url]) => url).map(([name, url]) => {
        const label = name[0].toUpperCase() + name.slice(1);
        const iconName = name === 'facebook' ? 'facebook-f' : name;
        return fillFooterFields(socialLink, { url, label, icon: `fab fa-${iconName}` });
    }).join('\n');

    const html = block(template, 'SOCIAL', socialLinks)
        .replace(/\n<!-- FOOTER-EMAIL:START -->\n([\s\S]*?)\n<!-- FOOTER-EMAIL:END -->/,
            (_, emailRow) => config.BUSINESS_EMAIL && includeEmail ? '\n' + emailRow : '');
    return fillFooterFields(html, {
        businessName: config.BUSINESS_NAME,
        year: new Date().getUTCFullYear(),
        summary: config.SUMMARY,
        whatsappUrl: context.getDefaultWhatsAppUrl(),
        phoneUrl: `tel:+${String(config.WHATSAPP_NUMBER).replace(/\D/g, '')}`,
        phone: config.WHATSAPP_DISPLAY,
        hours: context.getOpeningHoursText(),
        address: config.ADDRESS_DISPLAY,
        email: config.BUSINESS_EMAIL
    });
}

const header = read('layout/header.html').replace(/(<img\b[^>]*src="[^"]*logo[^"]*"[^>]*alt=")[^"]*(")/g,
    `$1${esc(config.BUSINESS_NAME)} logo$2`);
const footerTemplate = read('assets/templates/partials/footer.html');
const footer = secureCdnTags(renderFooter(footerTemplate));
const footerWithoutEmail = secureCdnTags(renderFooter(footerTemplate, false));

const pages = pageConfig.pages.map(page => [page.file, page.canonicalPath, page.title, page.description]);
const errorPage = '404/index.html';
const productAsset = product => product.image.replace(/^\.\.\//, '');
const productCardAsset = product => product.cardImage ?? productAsset(product);
const productLists = new Map();
const productsById = new Map();
const categoriesById = new Map(data.categories.map(category => [category.id, category]));
const productFields = ['id', 'code', 'name', 'categoryId', 'description', 'price', 'image', 'altText', 'whatsappNumber', 'prefillText'];
for (const product of data.products) {
    for (const field of productFields) {
        if (typeof product[field] !== 'string' || !product[field]) {
            throw new Error(`products.json: ${product.id || product.code || '(unknown product)'} is missing ${field}`);
        }
    }
    if (productsById.has(product.id)) throw new Error(`products.json: duplicate product id ${product.id}`);
    if (!categoriesById.has(product.categoryId)) throw new Error(`products.json: unknown category ${product.categoryId} for ${product.id}`);
    if (!/^\d+$/.test(product.whatsappNumber)) throw new Error(`products.json: invalid WhatsApp number for ${product.id}`);
    const cardAsset = productCardAsset(product);
    const imageEntry = manifest.images[cardAsset];
    if (!imageEntry?.width || !imageEntry.height || !fs.existsSync(path.join(root, cardAsset)) || !fs.existsSync(path.join(root, productAsset(product)))) {
        throw new Error(`products.json: missing catalogue image or dimensions for ${product.id}`);
    }
    productsById.set(product.id, product);
}
const allProducts = new Map(data.categories.map(category => [category.id, []]));
for (const product of data.products) allProducts.get(product.categoryId).push(product);
if (productsById.size !== data.meta.productCount) throw new Error('products.json: Products page card count differs from meta.productCount');
const orderedIds = [...allProducts.values()].flat().map(p => p.id);
if (orderedIds.some((id, i) => id !== data.products[i].id)) throw new Error('products.json: Products page records must follow category order');
productLists.set('products/index.html', allProducts);
const eagerProducts = new Set(data.products.slice(0, 4).map(product => product.id));
const colourOptions = data.meta.colours;
if (!Array.isArray(colourOptions) || colourOptions.length !== 19 || new Set(colourOptions).size !== colourOptions.length || colourOptions.some(colour => typeof colour !== 'string' || !colour)) {
    throw new Error('products.json: meta.colours must contain 19 unique colour names');
}
const colourFromName = product => {
    // In “Flower Pink Rose”, Rose is the type. “Sofa Rose” names the colour.
    const tokens = product.name.toLowerCase().match(/[a-z]+/g) || [];
    return colourOptions.filter(colour => tokens.includes(colour) && (colour !== 'rose' || product.categoryId === 'sofa'));
};
const swatchColours = new Map();
for (const product of data.products.filter(product => product.badge === 'Group Swatch')) {
    if (!swatchColours.has(product.image)) swatchColours.set(product.image, new Set());
    for (const colour of colourFromName(product)) swatchColours.get(product.image).add(colour);
}
const productColours = new Map(data.products.map(product => [product.id,
    product.colour ? [product.colour] : product.badge === 'Group Swatch' ? [...swatchColours.get(product.image)] : colourFromName(product)]));
for (const product of data.products) {
    if (!productColours.get(product.id)?.length) throw new Error(`products.json: ${product.id} has no colour`);
    if (productColours.get(product.id).some(colour => !colourOptions.includes(colour))) throw new Error(`products.json: ${product.id} has an unknown colour`);
}
function renderColourFilter(products = data.products) {
    const counts = new Map();
    for (const product of products) {
        for (const colour of productColours.get(product.id) || []) {
            counts.set(colour, (counts.get(colour) || 0) + 1);
        }
    }
    const options = ['all', ...colourOptions];
    const buttons = options.map(colour => {
        const selected = colour === 'all';
        const label = selected ? 'All colours' : colour[0].toUpperCase() + colour.slice(1);
        const count = selected ? products.length : counts.get(colour) || 0;
        const disabled = !selected && count === 0;
        const classes = `filter-pill${selected ? ' active' : ''}${disabled ? ' colour-filter-disabled' : ''}`;
        const disabledAttributes = disabled ? ' disabled aria-disabled="true" tabindex="-1"' : '';
        return `<button type="button" class="${classes}" data-colour-filter="${colour}" aria-pressed="${selected}"${disabledAttributes}>${label} <span class="pill-count">${count}</span></button>`;
    }).join('\n                        ');
    return `<div class="category-filter-pills colour-filter-pills" id="colour-filter-wrap" role="group" aria-label="Filter by colour">\n                        ${buttons}\n                    </div>`;
}
for (const category of data.categories) {
    const items = category.productIds.map(id => {
        const product = productsById.get(id);
        if (!product) throw new Error(`products.json: ${category.pageUrl} references unknown product ${id}`);
        if (product.categoryId !== category.id) throw new Error(`products.json: ${category.pageUrl} references product ${id} from another category`);
        return product;
    });
    if (new Set(category.productIds).size !== category.productCount || items.length !== category.productCount || items.length !== allProducts.get(category.id).length) {
        throw new Error(`products.json: ${category.pageUrl} card count or product order list does not match its category`);
    }
    productLists.set(`${category.pageUrl}index.html`, new Map([[category.id, items]]));
}

function renderProductMedia(product, base, eager) {
    const cardAsset = productCardAsset(product);
    const entry = manifest.images[cardAsset];
    const originalSrc = base + cardAsset;
    const groupStyle = product.badge ? ' style="opacity: 0.9;"' : '';
    const img = `alt="${esc(product.altText)}"${eager ? '' : ' loading="lazy"'} decoding="async"${groupStyle} onerror="handleProductImageError(this, '${esc(product.code)}')" width="${entry.width}" height="${entry.height}">`;
    const webpSrc = entry.webp ? base + entry.webp : '';
    let picture;
    if (!entry.webp) {
        const posterClass = product.badge ? '' : ' class="product-poster-image"';
        picture = `<img${posterClass} src="${esc(originalSrc)}" ${img}`;
    } else if (entry.responsive?.length) {
        const sizes = '(max-width: 575px) 100vw, (max-width: 991px) 50vw, (max-width: 1199px) 33vw, 25vw';
        const webp = entry.responsive.map(r => `${base}${r.webp} ${r.width}w`).concat(`${webpSrc} ${entry.width}w`).join(', ');
        const original = entry.responsive.filter(r => r.jpg).map(r => `${base}${r.jpg} ${r.width}w`).concat(`${originalSrc} ${entry.width}w`).join(', ');
        picture = `<picture>
                    <source type="image/webp" srcset="${esc(webp)}" sizes="${sizes}">
                    <img src="${esc(originalSrc)}" srcset="${esc(original)}" sizes="${sizes}" ${img}
                </picture>`;
    } else {
        picture = `<picture>
                <source type="image/webp" srcset="${esc(webpSrc)}">
                <img src="${esc(originalSrc)}" ${img}
            </picture>`;
    }
    if (!product.badge) return picture;
    return `
            ${picture}
            <span class="product-group-badge" title="Referenced in collection swatch poster">${esc(product.badge)}</span>
        `;
}

function renderProductCard(product, category, route, base) {
    const message = context.buildEnquiryMessage(product, category, absolute(route));
    const isIndex = route === '/products/';
    const colours = productColours.get(product.id) || [];
    const values = {
        id: esc(product.id), code: esc(product.code), name: esc(product.name), category: esc(category.name),
        description: esc(product.description), price: esc(product.price), media: renderProductMedia(product, base, isIndex && eagerProducts.has(product.id)),
        colourAttribute: colours.length ? ` data-colour="${esc(colours.join(' '))}"` : '',
        enquiryHref: `https://wa.me/${product.whatsappNumber}?text=${encodeURIComponent(message)}`
    };
    const card = productCardTemplate.replace(/\$\{([^}]*)\}/g, (_, key) => {
        if (!Object.hasOwn(values, key)) throw new Error(`product-card.html: unknown placeholder ${key} for ${product.id}`);
        return values[key];
    });
    if (card.includes('${')) throw new Error(`product-card.html: unfilled placeholder for ${product.id}`);
    return card.replace(/[\t ]+$/gm, '');
}

function injectProductLists(html, file, route, base) {
    const groups = productLists.get(file);
    if (!groups) return html;
    const used = new Set();
    const isIndex = file === 'products/index.html';
    html = html.replace(/<!-- PRODUCT-LIST:([\w-]+) -->/g, (_, id, offset, source) => {
        if (!groups.has(id) || used.has(id)) throw new Error(`${file}: unknown or repeated product list ${id}`);
        used.add(id);
        const products = isIndex ? groups.get(id) : groups.get(id).filter(product => !['mums-big-mums', 'carnation-poster'].includes(product.id));
        const cards = products.map(product => renderProductCard(product, categoriesById.get(id), route, base));
        // Category blocks have one extra LF between cards. Existing markers trim the first card.
        const result = cards.join(isIndex ? '\n\n' : '\n\n\n');
        return source.slice(0, offset).endsWith('<!-- PRODUCTS:START -->\n') ? result.trimStart() : result;
    });
    if (used.size !== groups.size || html.includes('<!-- PRODUCT-LIST:')) throw new Error(`${file}: missing or unfilled product list marker`);
    return html;
}
function categoryCards(base, useProductPhotos = false) {
    return data.categories.map(c => {
        const poster = useProductPhotos ? null : c.id === 'mums' ? 'msr-big-mums-web' : c.id === 'carnation' ? 'msr-carnation-web' : null;
        const productPhoto = useProductPhotos && c.id === 'mums'
            ? { path: 'assets/images/products/mums/mm-pk-002.png', alt: 'Pink mum bloom, MSR Tent Mart, Trichy' }
            : useProductPhotos && c.id === 'carnation'
                ? { path: 'assets/images/products/carnation/mc-pk-001.png', alt: 'Pink carnation bloom, MSR Tent Mart, Trichy' }
                : null;
        const productEntry = productPhoto ? manifest.images[productPhoto.path] : null;
        const image = productPhoto
            ? `<div class="service-image category-product-image"><picture class="category-product-photo"><source type="image/webp" srcset="${base}${productEntry.webp}"><img src="${base}${productPhoto.path}" alt="${esc(productPhoto.alt)}" loading="lazy" decoding="async" width="${productEntry.width}" height="${productEntry.height}"></picture></div>`
            : poster
            ? `<picture class="category-poster"><source type="image/webp" srcset="${base}assets/images/gallery/${poster}.webp"><img src="${base}assets/images/gallery/${poster}.jpg" alt="${c.name} collection poster" loading="lazy" decoding="async"></picture>`
            : `<div class="service-image" data-bg="${base}${esc(c.heroImage)}"><i class="${esc(c.icon)} position-absolute top-50 start-50 translate-middle"></i></div>`;
        return `<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card${poster || productPhoto ? ' group-photo-card' : ''}">
            ${poster ? `<div class="service-image poster-service-image">${image}</div>` : image}
            <h3 class="h4">${esc(c.name)} Collection</h3><p>${esc(c.description)}</p>
            <span class="badge mb-3">${data.products.filter(p => p.categoryId === c.id).length} items</span>
            <a href="${base}${esc(c.pageUrl)}" class="btn btn-sm btn-outline-primary mt-auto">View ${esc(c.name)} Collection</a>
        </div></div>`;
    }).join('\n');
}
function schemas(url, title, description, category, file) {
    const graph = [];
    if (file === 'faq/index.html') {
        return `<script type="application/ld+json">\n${JSON.stringify({ '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: faq.map(({ question, answer }) => ({ '@type': 'Question', name: question, acceptedAnswer: { '@type': 'Answer', text: answer } })) }, null, 2).replaceAll('<', '\\u003c')}\n</script>`;
    }
    if (file === 'index.html') {
        graph.push({ '@type': ['Organization', 'LocalBusiness'], '@id': absolute('/#business'), name: config.BUSINESS_NAME, url: absolute('/'), logo: absolute(config.LOGO), description: config.INTRO, telephone: config.WHATSAPP_DISPLAY, areaServed: [{ '@type': 'City', name: 'Trichy' }, { '@type': 'AdministrativeArea', name: 'Tamil Nadu' }], sameAs: Object.values(config.SOCIAL), knowsAbout: config.PRODUCT_TYPES,
            address: { '@type': 'PostalAddress', ...config.ADDRESS },
            foundingDate: config.FOUNDING_YEAR,
            openingHoursSpecification: [{ '@type': 'OpeningHoursSpecification', ...config.OPENING_HOURS }] });
        graph.push({ '@type': 'WebSite', '@id': absolute('/#website'), name: config.BUSINESS_NAME, url: absolute('/') });
    } else if (category || file === 'products/index.html' || file === 'categories/index.html') {
        const categoryPosterId = category?.id === 'mums' ? 'mums-big-mums' : category?.id === 'carnation' ? 'carnation-poster' : null;
        const products = category ? data.products.filter(p => p.categoryId === category.id && p.id !== categoryPosterId) : data.products;
        const isList = file === 'categories/index.html';
        const items = isList ? data.categories : products;
        graph.push({ '@type': 'CollectionPage', '@id': url, name: title, description, url, mainEntity: {
            '@type': 'ItemList', numberOfItems: items.length,
            itemListElement: items.map((item, i) => ({ '@type': 'ListItem', position: i + 1, item: isList ? {
                '@type': 'CollectionPage', name: `${item.name} Collection`, url: absolute(item.pageUrl)
            } : {
                '@type': 'Thing', name: item.name, description: item.description, url: `${url}#${encodeURIComponent(item.id)}`, image: absolute(productAsset(item)),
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
function metadata(page, category) {
    const { file, title, description } = page;
    const url = absolute(page.canonicalPath);
    if (title.length >= 60 || description.length >= 160) throw new Error(`Metadata too long: ${file}`);
    if ((category || file === 'index.html' || file === 'products/index.html') && (description.length < 110 || description.length > 155)) throw new Error(`Local description must be 110-155 characters: ${file}`);
    const socialTags = (kind, attribute) => Object.entries(page[kind]).map(([key, value]) => {
        const content = key === 'url' || key === 'image' ? absolute(value) : value;
        return `<meta ${attribute}="${kind}:${key}" content="${esc(content)}">`;
    }).join('\n    ');
    return `<title>${esc(title)}</title>
    <meta name="description" content="${esc(description)}">
    <link rel="canonical" href="${esc(url)}">
    ${socialTags('og', 'property')}
    ${socialTags('twitter', 'name')}
    ${schemas(url, title, description, category, file)}`;
}

function renderFaq(template) {
    const groupTemplate = /<template data-faq-group>\n([\s\S]*?)\n<\/template>/.exec(template)?.[1];
    const itemTemplate = /<template data-faq-item-template>\n([\s\S]*?)\n<\/template>/.exec(template)?.[1];
    if (!groupTemplate || !itemTemplate) throw new Error('The FAQ group or item template is missing');
    const expand = (markup, values) => markup.replace(/\$\{(\w+)\}/g, (_, key) => {
        if (!Object.hasOwn(values, key)) throw new Error(`Unknown FAQ field ${key}`);
        return values[key];
    });

    let number = 0;
    const groups = [...new Set(faq.map(item => item.group))];
    const accordion = groups.map((group, index) => {
        const items = faq.filter(item => item.group === group).map(({ question, answer }) => expand(itemTemplate, {
            number: String(++number).padStart(2, '0'),
            open: number === 1 ? ' open' : '',
            question: esc(question),
            answer: esc(answer)
        })).join('\n');
        return expand(groupTemplate, { id: `faq-group-${index}`, group: esc(group), items });
    }).join('\n');
    return block(template, 'FAQ', accordion);
}

const renderedPages = new Map();
for (const [file, route, title, description] of pages) {
    context.window.location = { pathname: route, href: absolute(route) };
    const category = data.categories.find(c => `/${c.pageUrl}` === route);
    const base = file === errorPage ? '/' : '../'.repeat(file.split('/').length - 1);
    const pageFooter = ['terms/index.html', 'privacy/index.html'].includes(file) ? footerWithoutEmail : footer;
    const page = pageConfig.pages.find(page => page.file === file);
    let html = read(page.source);
    html = injectProductLists(html, file, route, base);
    if (file === 'products/index.html') {
        const allProductCount = [...allProducts.values()].reduce((count, products) => count + products.length, 0);
        let categoryPillCount = 0;
        html = html.replace(/(<button\b[^>]*\bdata-cat="([^"]+)"[^>]*>[\s\S]*?<span class="pill-count">)\d+(<\/span>)/g,
            (_match, prefix, categoryId, suffix) => {
                const count = categoryId === 'all' ? allProductCount : allProducts.get(categoryId)?.length;
                if (count === undefined) throw new Error(`products/index.html: unknown category filter ${categoryId}`);
                categoryPillCount++;
                return `${prefix}${count}${suffix}`;
            });
        if (categoryPillCount !== data.categories.length + 1) throw new Error('products/index.html: category pill count markup is incomplete');
        const resultCount = /(<div class="results-count-bar text-center" id="results-count">[\s\S]*?<strong>)\d+(<\/strong> of )\d+( products)/;
        if (!resultCount.test(html)) throw new Error('products/index.html: missing initial results count');
        html = html.replace(resultCount, (_match, prefix, middle, suffix) => `${prefix}${allProductCount}${middle}${allProductCount}${suffix}`);
    }
    if (file === 'products/index.html') html = html.replace('<!-- COLOUR-FILTER -->', renderColourFilter(data.products));
    if (category) html = html.replace('<!-- COLOUR-FILTER -->', `${renderColourFilter(allProducts.get(category.id))}\n                    <div class="results-count-bar text-center" id="colour-filter-status" aria-live="polite" hidden></div>`);
    if (html.includes(ctaMarker)) html = html.replace(ctaMarker, () => renderWhatsAppCta(file));
    if (html.includes('<!-- WHATSAPP-CTA:')) throw new Error(`${file}: unfilled WhatsApp CTA include marker`);
    if (file === 'faq/index.html') {
        html = fill(html, /<main\b[^>]*>/, renderFaq(read('assets/templates/faq-content.html')));
        html = html.replace('data-faq-whatsapp', `data-faq-whatsapp href="https://wa.me/${config.WHATSAPP_NUMBER}"`);
    }
    originalPages.set(file, fs.existsSync(path.join(root, file)) ? read(file) : html);
    if (file === 'about/index.html' || file === 'contact/index.html') {
        html = html.replace(/\s*<meta name="robots" content="noindex"\s*\/?>/g, '').replace(/\s*<!-- Remove noindex when the owner approves this page\. -->/g, '');
    }
    if (file === errorPage && !/<meta name="robots" content="noindex"/.test(html)) html = html.replace('</head>', '<meta name="robots" content="noindex">\n</head>');
    html = html.replace(/<!-- NOJS-IMAGES -->\s*<noscript>[\s\S]*?<\/noscript>\s*/g, '');
    // These tags are all owned by the build. Preserve robots, theme and resource tags.
    html = html.replace(/<!-- SEO:START -->[\s\S]*?<!-- SEO:END -->\s*/g, '');
    html = html.replace(/<title>[\s\S]*?<\/title>\s*/g, '')
        .replace(/<meta\b[^>]*(?:name="(?:description|twitter:[^"]*)"|property="og:[^"]*")[^>]*>\s*/g, '')
        .replace(/<link\b[^>]*rel="canonical"[^>]*>\s*/g, '')
        .replace(/<script\b[^>]*type="application\/ld\+json"[^>]*>[\s\S]*?<\/script>\s*/g, '');
    html = html.replace('</head>', marker('SEO', metadata(page, category)) + '\n</head>');
    html = html.replace(/<html\b[^>]*>/, '<html lang="en">');
    if (!html.includes('src="' + base + 'assets/js/site-config.js"')) html = html.replace(/(<script src="[^\"]*assets\/js\/app.js"><\/script>)/, `<script src="${base}assets/js/site-config.js"></script>\n    $1`);

    for (const key of ['INTRO', 'SUMMARY', 'ENQUIRY_TEXT']) {
        html = html.replace(new RegExp(`(<p[^>]*data-site-text="${key}"[^>]*>)[\\s\\S]*?<\\/p>`, 'g'), (_, open) => {
            if (key === 'SUMMARY' && file === 'about/index.html') {
                return `<p class="text-center mb-3"><strong style="color: var(--color-primary);">Serving Trichy and Tamil Nadu since ${esc(config.FOUNDING_YEAR)}.</strong></p>`;
            }
            const value = file === 'about/index.html' && key === 'INTRO'
                ? 'MSR Tent Mart & Decorations supplies various event decoration items across several collections: sofa sets, traditional seating, decorative screens, artificial flowers, bouquets and other event essentials. The shop has served Trichy and Tamil Nadu since 2017, for rent, for sale and with full decoration.'
                : esc(config[key]);
            return open + value + '</p>';
        });
    }
    if (file === 'about/index.html') html = html.replace('This prepares a prefilled WhatsApp message containing the product name and code so you can directly check pricing, availability, and delivery options with us.', 'This prepares a prefilled WhatsApp message containing the product name and code, so you can check pricing, availability and delivery options with us. We reply within 1 day.');
    html = html.replace(/<a\b[^>]*data-instagram-photos[^>]*>/g, `<a data-instagram-photos href="${esc(config.SOCIAL.instagram)}" target="_blank" rel="noopener noreferrer" class="gallery-view-all">`);
    if (file === 'contact/index.html') html = fill(html, /<div class="footer-social[^\"]*"[^>]*>/, marker('SOCIAL', socials()));
    if (file === 'index.html' || file === 'contact/index.html') {
        html = fill(html, /<div[^>]*data-shared-contact="main"[^>]*>/, marker('MAIN-CONTACT', context.getSharedContactBlockHtml({ showHours: true, showAddress: true, showEmail: file === 'contact/index.html' })));
    }

    if (file === 'index.html') {
        if (!html.includes('<!-- HEADER:START -->')) html = html.replace(/<header>[\s\S]*?<\/header>/, marker('HEADER', header.replaceAll('../assets/', 'assets/')));
        else html = block(html, 'HEADER', header.replaceAll('../assets/', 'assets/'));
        if (!html.includes('<!-- FOOTER:START -->')) html = html.replace(/<footer>[\s\S]*?<\/footer>/, marker('FOOTER', pageFooter.replaceAll('../assets/', 'assets/').replace(/<script[\s\S]*?<\/script>/g, '')));
        else html = block(html, 'FOOTER', pageFooter.replaceAll('../assets/', 'assets/').replace(/<script[\s\S]*?<\/script>/g, ''));
        html = fill(html, /<div class="row gap-responsive mt-5"[^>]*>/, marker('CATEGORIES', categoryCards(base, true)), true);
        const about = `<section class="services-section py-4" aria-labelledby="business-heading"><div class="container-max mx-auto px-responsive">
            <h2 class="section-title" id="business-heading">About ${esc(config.BUSINESS_NAME)}</h2>
            <p class="mb-2"><strong style="color: var(--color-primary);">Serving Trichy and Tamil Nadu since ${esc(config.FOUNDING_YEAR)}.</strong></p>
            <p class="mb-3">MSR Tent Mart &amp; Decorations is an exclusive shop for event decorative items — sofas, mats, stall screens, bouquets, flower runners and hanging sets — for rent, for sale, and fully decorated for your function. The shop is owned by <a class="high-arc-instagram-link" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer">High Arc Events</a>.</p>
            <p class="mb-3">${esc(config.ENQUIRY_TEXT)}</p>
            <p class="mb-3">${esc(eventSentence)}</p>
            <ul>${config.APPROVED_SERVICES.map(s => `<li>${esc(s)}</li>`).join('')}</ul>
        </div></section>`;
        if (html.includes('<!-- BUSINESS:START -->')) html = block(html, 'BUSINESS', about);
        else html = html.replace('<!-- Featured Services -->', marker('BUSINESS', about) + '\n\n        <!-- Featured Services -->');
    } else {
        const partialHeader = header.replaceAll('../assets/', base + 'assets/');
        const partialFooter = pageFooter.replaceAll('../assets/', base + 'assets/').replace(/<script[\s\S]*?<\/script>/g, '');
        if (html.includes('id="header-placeholder"')) html = fill(html, /<div id="header-placeholder"[^>]*>/, marker('HEADER', partialHeader), true);
        if (html.includes('id="footer-placeholder"')) html = fill(html, /<div id="footer-placeholder"[^>]*>/, marker('FOOTER', partialFooter), true);
    }
    if (category) {
        html = fill(html, /<p class="hero-description"[^>]*>/, esc(category.description));
        const visibleProductCount = category.productCount - (['mums', 'carnation'].includes(category.id) ? 1 : 0);
        html = fill(html, /<h2 class="section-title"[^>]*>/, `${esc(category.name)} Collection (${visibleProductCount} Items)`);
    } else if (file === 'categories/index.html') html = fill(html, /<div class="row gap-responsive" id="categories-grid"[^>]*>/, marker('CATEGORIES', categoryCards(base)), true);

    if (file === 'about/index.html') {
        const content = `<p class="text-secondary text-center mb-3">Available for rent, for sale, and with full decoration for your function.</p><p class="text-secondary text-center mb-0">${esc(eventSentence)}</p>`;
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
        'assets/images/products/mums/mums-group-reference.jpg': 'Mums collection reference poster showing multiple flower colours',
        'assets/images/products/carnation/carnation-group-reference.png': 'Carnation collection reference poster showing multiple flower colours'
    };
    html = html.replace(/<img\b[^>]*>/g, tag => {
        const src = /\bsrc="([^"]+)"/.exec(tag)?.[1]?.replace(/^(?:\.\.?\/|\/)+/, '');
        const dimensions = manifest.images[src];
        if (dimensions?.width && dimensions?.height) {
            tag = tag.replace(/\s+(?:width|height)="[^"]*"/g, '').replace(/\s*\/?>$/, ` width="${dimensions.width}" height="${dimensions.height}">`);
        }
        let alt;
        if (src?.includes('logo')) alt = `${config.BUSINESS_NAME} logo`;
        else {
            const product = data.products.find(p => !p.badge && productCardAsset(p) === src);
            const group = data.categories.find(c => c.groupImage === src);
            if (product) alt = product.altText;
            else if (tag.includes('onerror=')) return tag;
            else if (carouselAlts[src]) alt = carouselAlts[src];
            else if (group) alt = `${group.name} collection reference`;
            else alt = /\balt="([^"]*)"/.exec(tag)?.[1] || 'Wedding and event decoration materials';
        }
        return /\balt="[^"]*"/.test(tag) ? tag.replace(/\balt="[^"]*"/, `alt="${esc(alt)}"`) : tag.replace(/\s*\/?>$/, ` alt="${esc(alt)}">`);
    });
    if ((category || file === 'products/index.html') && !html.includes('<!-- NOJS-IMAGES -->')) html = html.replace('</head>', '<!-- NOJS-IMAGES -->\n<noscript><style>.product-img-wrap img { opacity: 1; }.product-img-wrap::before { display: none; }</style></noscript>\n</head>');
    renderedPages.set(file, secureCdnTags(skipLink(html)));
    console.log(`${file}: ${(html.match(/class="product-card"/g) || []).length} product cards`);
}
// Finish rendering and validation before replacing any published page.
write('layout/header.html', header);
write('layout/footer.html', '<!-- Generated from assets/templates/partials/footer.html by tools/prerender.mjs. -->\n' + footer);
write('assets/templates/page-template.html', secureCdnTags(skipLink(read('assets/templates/page-template.html'))));
for (const [file, html] of renderedPages) {
    fs.mkdirSync(path.dirname(path.join(root, file)), { recursive: true });
    write(file, html);
}
// GitHub Pages uses this physical file when returning a 404 for an unknown URL.
write('404.html', renderedPages.get(errorPage));
for (const category of data.categories) {
    const target = '/' + category.pageUrl;
    const relative = category.id + '/';
    write(`categories/${category.id}.html`, `<!doctype html>\n<html lang="en">\n<head>\n<meta charset="utf-8">\n<title>${esc(category.name)} Collection</title>\n<meta name="robots" content="noindex">\n<meta http-equiv="refresh" content="0; url=${relative}">\n<link rel="canonical" href="${absolute(target)}">\n</head>\n<body><a href="${relative}">${esc(category.name)} Collection</a></body>\n</html>\n`);
}

const indexable = pages.filter(([file]) => file !== errorPage);
write('robots.txt', `# AI answer engines: these fetch pages so they can cite us in live answers.\nUser-agent: OAI-SearchBot\nAllow: /\n\nUser-agent: Claude-SearchBot\nAllow: /\n\nUser-agent: Claude-User\nAllow: /\n\nUser-agent: PerplexityBot\nAllow: /\n\nUser-agent: Perplexity-User\nAllow: /\n\n# Gemini training and grounding control\nUser-agent: Google-Extended\nAllow: /\n\nUser-agent: *\nAllow: /\nSitemap: ${absolute('/sitemap.xml')}\n`);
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
    const category = data.categories.find(c => `${c.pageUrl}index.html` === file);
    return category ? `${category.name} Collection | ${config.SHORT_NAME}` : title;
}
write('llms.txt', `# ${config.BUSINESS_NAME}\n\n> ${config.SUMMARY}\n\n${config.INTRO}\n\nWe supply: ${config.PRODUCT_TYPES.join(', ')}.\nService area: ${config.SERVICE_AREA}.\nEnquire on WhatsApp: ${config.WHATSAPP_DISPLAY} (https://wa.me/${config.WHATSAPP_NUMBER}).\n${config.ENQUIRY_TEXT}\n\nDelivery: all over Tamil Nadu, inform at least 2 days in advance.\nRental period: up to 3 days.\nPayment: outside Trichy full payment before delivery; within Trichy half in advance and the rest on delivery.\nEvents: birthday, naming ceremony, marriage, reception, retirement, puberty function, baby shower, get-together, reunions. Customized decoration available.\nDiscounts: discussed per product and event.\n\n## Pages\n${indexable.map(([file, route, title]) => `- [${discoveryTitle(file, title)}](${absolute(route)})`).join('\n')}\n\n## Social links\n${Object.entries(config.SOCIAL).map(([name, url]) => `- [${name}](${url})`).join('\n')}\n`);
