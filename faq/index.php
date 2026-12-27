<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Frequently Asked Questions | MSR Tent Mart';
$page_description = 'Answers about delivery, rental, payment and event decoration in Trichy and Tamil Nadu. Message us on WhatsApp for enquiries.';
$canonical_path = '/faq/';
$active_nav = 'faq';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
<section class="services-section py-5">
    <style data-faq-accordion>
        .faq-group {
            margin-bottom: 2rem;
        }

        .faq-category {
            margin: 0 0 0.875rem;
            color: #800000;
            font-size: 0.8125rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        [data-theme="dark"] .faq-category {
            color: #F0B7B7;
        }

        .faq-category::after {
            display: block;
            width: 2rem;
            height: 2px;
            margin-top: 0.5rem;
            background: #C5A059;
            content: "";
        }

        .faq-card {
            overflow: hidden;
            border: 1px solid #E3DACB;
            border-radius: var(--radius-md);
            background: #FFFFFF;
            color: #1A1A1A;
        }

        .faq-item {
            border-inline-start: 2px solid transparent;
        }

        .faq-item + .faq-item {
            border-top: 1px solid #E3DACB;
        }

        .faq-item[open] {
            border-inline-start-color: #C5A059;
            background: #FAF7F2;
        }

        .faq-summary {
            display: grid;
            grid-template-columns: 1.5rem minmax(0, 1fr) auto;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            cursor: pointer;
            font-weight: 700;
            list-style: none;
        }

        .faq-summary::-webkit-details-marker {
            display: none;
        }

        .faq-summary:focus-visible {
            outline: 2px solid #800000;
            outline-offset: -3px;
        }

        .faq-item[open] > .faq-summary {
            color: #800000;
        }

        .faq-number {
            color: #7A6212;
            font-size: 0.875rem;
            font-variant-numeric: tabular-nums;
        }

        .faq-chevron {
            width: 0.5rem;
            height: 0.5rem;
            margin-inline-end: 0.25rem;
            border: solid currentColor;
            border-width: 0 2px 2px 0;
            transform: translateY(-2px) rotate(45deg);
        }

        .faq-item[open] .faq-chevron {
            transform: translateY(2px) rotate(225deg);
        }

        .faq-answer {
            margin: 0;
            padding: 0 1rem 1rem 3.25rem;
            color: #5A5A5A;
            font-size: 0.9375rem;
            line-height: 1.6;
        }
    </style>
    <div class="container-max mx-auto px-responsive">
        <div class="text-center mb-5">
            <h1 class="section-title">Frequently Asked Questions</h1>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <!-- FAQ:START -->
<section class="faq-group" aria-labelledby="faq-group-0">
    <h2 class="faq-category" id="faq-group-0">Prices</h2>
    <div class="faq-card">
        <details class="faq-item" name="faq" data-faq-item open>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">01</span>
                <span data-faq-question>How do I get a price for my event?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Prices are on request. Message us on WhatsApp at 6384500051 with the items you want and the date, and we reply within 1 day with the price and availability.</p>
        </details>
    </div>
</section>
<section class="faq-group" aria-labelledby="faq-group-1">
    <h2 class="faq-category" id="faq-group-1">Delivery</h2>
    <div class="faq-card">
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">02</span>
                <span data-faq-question>Do you deliver, and how early should I inform you?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Yes. We deliver all over Tamil Nadu. Please inform us at least 2 days in advance.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">03</span>
                <span data-faq-question>Is the delivery charge included in the price?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Yes, delivery is included in the price.</p>
        </details>
    </div>
</section>
<section class="faq-group" aria-labelledby="faq-group-2">
    <h2 class="faq-category" id="faq-group-2">Rental and payment</h2>
    <div class="faq-card">
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">04</span>
                <span data-faq-question>What is the rental period?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>The rental period is up to 3 days.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">05</span>
                <span data-faq-question>What happens if I return the items late?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>A late return charge of 10% of the total charge applies.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">06</span>
                <span data-faq-question>Do I need to pay in advance?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Yes. For customers outside Trichy, full payment is made first and then we deliver. Within Trichy, half the payment is paid in advance and the rest at the time of delivery.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">07</span>
                <span data-faq-question>Can I cancel my booking? Will I get my advance back?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Yes, the advance amount is refunded on cancellation.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">08</span>
                <span data-faq-question>What happens if an item is damaged?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Damage is decided on the spot.</p>
        </details>
    </div>
</section>
<section class="faq-group" aria-labelledby="faq-group-3">
    <h2 class="faq-category" id="faq-group-3">Events and decoration</h2>
    <div class="faq-card">
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">09</span>
                <span data-faq-question>Do you do customized event decoration arrangements?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Yes. We do customized events and decoration arrangements.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">10</span>
                <span data-faq-question>Can you handle all the arrangements for an event like a birthday party?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Yes. We handle events such as birthday, naming ceremony, marriage, reception, retirement, puberty function, baby shower, get-together and reunions.</p>
        </details>
        <details class="faq-item" name="faq" data-faq-item>
            <summary class="faq-summary">
                <span class="faq-number" aria-hidden="true">11</span>
                <span data-faq-question>Will there be any discount?</span>
                <span class="faq-chevron" aria-hidden="true"></span>
            </summary>
            <p class="faq-answer" data-faq-answer>Discounts depend on the products and the event. The amount is discussed with you and the discount is applied as required. Message us on WhatsApp to discuss.</p>
        </details>
    </div>
</section>
<!-- FAQ:END -->
                <p>Message us on WhatsApp for prices and availability.</p>
                <a data-faq-whatsapp href="https://wa.me/916384500051" class="btn btn-hero btn-hero-primary" target="_blank" rel="noopener noreferrer">Enquiry on WhatsApp</a>
            </div>
        </div>
    </div>
</section>

</main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
