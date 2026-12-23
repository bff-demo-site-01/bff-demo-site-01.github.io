// Source of truth for shared business facts. Rebuild HTML after editing.
globalThis.MSR_SITE_CONFIG = Object.freeze({
    SITE_URL: 'https://www.msrtentmart.com',
    FOUNDING_YEAR: '2017',
    BUSINESS_NAME: 'MSR Tent Mart & Decorations',
    SHORT_NAME: 'MSR Tent Mart',
    WHATSAPP_NUMBER: '916384500051',
    get WHATSAPP_DISPLAY() {
        return this.WHATSAPP_NUMBER.slice(2);
    },
    ADDRESS: Object.freeze({
        streetAddress: '7/342 Ganesapuram',
        addressLocality: 'Trichy',
        postalCode: '620014',
        addressRegion: 'Tamil Nadu',
        addressCountry: 'IN'
    }),
    get ADDRESS_DISPLAY() {
        const { streetAddress, addressLocality, postalCode } = this.ADDRESS;
        return `${streetAddress}, ${addressLocality} - ${postalCode}`;
    },
    get DIRECTIONS_URL() {
        return 'https://maps.app.goo.gl/oxyQLmwmkygmHtnC6?g_st=ac';
    },
    BUSINESS_EMAIL: 'msrtent2026@gmail.com',
    SUPPORT_EMAIL: 'support@msrtentmart.com',
    OPENING_HOURS: Object.freeze({
        dayOfWeek: Object.freeze(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']),
        opens: '09:00',
        closes: '20:00'
    }),
    SOCIAL: Object.freeze({
        instagram: 'https://www.instagram.com/msr.tentmart.decorations',
        facebook: 'https://www.facebook.com/profile.php?id=61552281945753',
        youtube: 'https://youtube.com/@msrtentmartdecorationmaterials'
    }),
    INTRO: 'We supply premium wedding and event decoration materials, including sofa sets, traditional seating, decorative screens, artificial flowers, bouquets and other event essentials. We help customers create elegant and memorable event spaces.',
    SUMMARY: 'Wedding and event decoration materials for rent, for sale and decoration.',
    SERVICE_AREA: 'Trichy and all over Tamil Nadu',
    ENQUIRY_TEXT: 'Message us on WhatsApp for prices and availability. We reply within 1 day.',
    LOGO: 'assets/images/msr-tent-mart-logo-1.png',
    SHARE_IMAGE: 'assets/images/gallery/msr-tent-mart-hero-img-opt.jpg',
    PRODUCT_TYPES: Object.freeze(['Sofa sets', 'Traditional seating', 'Decorative screens', 'Artificial flowers', 'Bouquets', 'Backdrops', 'Carpets', 'Floral runners', 'Hanging flower sets']),
    APPROVED_SERVICES: Object.freeze(['Customized Event Decoration', 'Customized Design Approach', 'Reliable Setup & Execution']),
    PRICE_LABEL: 'Price on Request'
});
