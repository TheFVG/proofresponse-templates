<?php
/**
 * Template Name: PPC - Basement Leak After Snow Melt
 * Description: Single-page landing template for basement water intrusion caused by snow melt and thaw cycles
 */

$page_data = [
    'page_title' => 'Basement Leak After Snow Melt',
    'meta_title' => 'Basement Leak After Snow Melt | Snow Melt Basement Seepage Help',
    'hero_title' => 'Basement Leak After Snow Melt',
    'hero_subtitle' => 'Practical help for homeowners dealing with thaw-season seepage and recurring late-winter basement water.',
    'hero_anchor' => 'snowMeltBasementForm',
    'phone_label' => 'Speak To Snow Melt Leak Expert',
    'phone_note' => 'Basement seepage and thaw-season water entry help',
    'phone_href' => '8884807473',
    'phone_display' => '(888) 480-7473',
    'cta_primary' => 'Get Help With My Snow Melt Leak',
    'form_title' => 'Request Help For A Snow Melt Basement Leak',
    'form_intro' => 'Share the leak pattern and location so we can help triage the problem quickly',
    'form_source' => 'basement_leak_after_snow_melt',
    'form_field_label' => 'What is happening during the thaw?',
    'form_button' => 'Review My Snow Melt Leak',
    'hero_bullets' => [
        'Water coming into basement after snow melt near the wall-floor joint, crack, or finished edge',
        'Recurring seepage during warm spells, daytime thawing, or late-winter runoff',
        'Damage documentation and moisture control when thaw-season leaks keep returning',
        'Guidance on drainage, grading, sump, and foundation pathway concerns',
    ],
    'trust_badges' => [
        ['icon' => 'fas fa-snowflake', 'label' => 'Snow Melt Leak Response'],
        ['icon' => 'fas fa-home', 'label' => 'Basement Water Intrusion Help'],
        ['icon' => 'fas fa-camera', 'label' => 'Damage Documentation'],
    ],
    'benefits' => [
        [
            'icon' => 'fas fa-magnifying-glass',
            'title' => 'Understand why thaw water is getting in',
            'copy' => 'We help narrow down whether the issue points to runoff, saturated soil, blocked drainage, a cove joint pathway, or a foundation crack.',
        ],
        [
            'icon' => 'fas fa-shield-halved',
            'title' => 'Protect materials before spring damage spreads',
            'copy' => 'Early documentation and moisture control can help limit damage to carpet edges, drywall, storage, insulation, and finished basement areas.',
        ],
        [
            'icon' => 'fas fa-route',
            'title' => 'Get a practical next step',
            'copy' => 'Move from seasonal confusion to a plan for cleanup, source investigation, and drainage or waterproofing corrections.',
        ],
    ],
    'testimonials' => [
        [
            'quote' => 'The leak showed up during a warm spell even though there was no rain. This helped us understand the meltwater pattern and what to check outside.',
            'who' => 'Alex, Homeowner',
        ],
        [
            'quote' => 'We kept getting water near the finished wall edge every late winter. They helped us connect it to grading and snow pile placement near the house.',
            'who' => 'Kevin, Property Owner',
        ],
    ],
    'urgency' => [
        'A basement leak after snow melt can repeat every thaw cycle even if the visible water seems minor.',
        'The longer seasonal seepage continues, the harder it can be to protect finishes, document the pattern clearly, and prevent a larger spring water problem.',
    ],
    'faqs' => [
        [
            'question' => 'Can melting snow really cause basement leaks without rain?',
            'answer' => 'Yes. A basement leak after snow melt often happens when runoff and saturated soil create pressure against the foundation even on clear days.',
        ],
        [
            'question' => 'Why is water coming into basement after snow melt near the floor edge?',
            'answer' => 'That often points to seepage at the cove joint or pressure building under and beside the slab, though cracks and window wells can also contribute.',
        ],
        [
            'question' => 'Will the problem stop once all snow is gone?',
            'answer' => 'The visible leak may slow down, but the underlying drainage or waterproofing issue usually remains and often returns in spring rain.',
        ],
        [
            'question' => 'Should I shovel snow away from the foundation?',
            'answer' => 'Reducing snow piled directly against the house can help, but it does not replace proper grading, downspout extension, and waterproofing repairs.',
        ],
    ],
    'final_cta_title' => 'Do not let thaw-season seepage turn into a bigger spring problem',
    'final_cta_subtitle' => 'If water is coming into the basement after snow melt, call now and get clarity on the next move.',
    'final_cta_button' => 'Call Now',
];

$page_title = $page_data['page_title'];
$meta_title = $page_data['meta_title'];
$hero_title = $page_data['hero_title'];
$hero_subtitle = $page_data['hero_subtitle'];
$hero_anchor = $page_data['hero_anchor'];
$phone_label = $page_data['phone_label'];
$phone_note = $page_data['phone_note'];
$phone_href = $page_data['phone_href'];
$phone_display = $page_data['phone_display'];
$cta_primary = $page_data['cta_primary'];
$form_title = $page_data['form_title'];
$form_intro = $page_data['form_intro'];
$form_source = $page_data['form_source'];
$form_field_label = $page_data['form_field_label'];
$form_button = $page_data['form_button'];
$hero_bullets = $page_data['hero_bullets'];
$trust_badges = $page_data['trust_badges'];
$benefits = $page_data['benefits'];
$testimonials = $page_data['testimonials'];
$urgency = $page_data['urgency'];
$faqs = $page_data['faqs'];
$final_cta_title = $page_data['final_cta_title'];
$final_cta_subtitle = $page_data['final_cta_subtitle'];
$final_cta_button = $page_data['final_cta_button'];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <style>
        :root {
            --primary: #0d2d44;
            --primary-light: #1a4e6d;
            --primary-dark: #05141f;
            --secondary: #ffd700;
            --secondary-dark: #daa520;
            --accent: #1f8aa8;
            --light-bg: #f4f7f9;
            --dark-text: #17212b;
            --light-text: #5b6773;
            --white: #ffffff;
            --border: #dbe4ea;
            --shadow: 0 18px 40px rgba(6, 25, 38, 0.12);
            --shadow-hover: 0 24px 50px rgba(6, 25, 38, 0.16);
            --transition: all 0.35s ease;
            --gradient-primary: linear-gradient(135deg, rgba(13, 45, 68, 0.96) 0%, rgba(26, 78, 109, 0.9) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            color: var(--dark-text);
            line-height: 1.65;
            overflow-x: hidden;
            background:
                radial-gradient(circle at top left, rgba(255, 215, 0, 0.18), transparent 28%),
                radial-gradient(circle at top right, rgba(31, 138, 168, 0.14), transparent 24%),
                var(--white);
            font-weight: 300;
        }

        .container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 18px;
        }

        section {
            padding: 44px 0;
            position: relative;
        }

        h1,
        h2,
        h3,
        h4 {
            color: var(--primary);
            line-height: 1.12;
        }

        h1 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        h3 {
            font-size: 1.2rem;
            font-weight: 700;
        }

        p {
            color: var(--light-text);
            font-size: 1.02rem;
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 28px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--gradient-secondary);
            color: var(--primary);
            box-shadow: var(--shadow);
        }

        .btn-secondary {
            background: transparent;
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .mobile-sticky-call {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            padding: 12px 14px calc(12px + env(safe-area-inset-bottom));
            background: rgba(5, 20, 31, 0.92);
            backdrop-filter: blur(10px);
            box-shadow: 0 -18px 40px rgba(6, 25, 38, 0.22);
        }

        .mobile-sticky-call__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            max-width: 1320px;
            margin: 0 auto;
        }

        .mobile-sticky-call__copy {
            min-width: 0;
        }

        .mobile-sticky-call__label,
        .mobile-sticky-call__number {
            color: var(--white);
            margin: 0;
        }

        .mobile-sticky-call__label {
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0.82;
        }

        .mobile-sticky-call__number {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .mobile-sticky-call .btn {
            flex: 0 0 auto;
            min-width: 148px;
            padding: 14px 18px;
        }

        .section-shell {
            background: transparent;
            border: none;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
        }

        .service-hero {
            padding-top: 0;
        }

        .hero-panel {
            display: grid;
            grid-template-columns: 1fr;
            gap: 22px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(244, 247, 249, 0.96));
            border: 1px solid rgba(219, 228, 234, 0.95);
            border-radius: 24px;
            padding: 26px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .hero-panel::before,
        .hero-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-panel::before {
            width: 240px;
            height: 240px;
            background: rgba(255, 215, 0, 0.12);
            top: -120px;
            right: -60px;
        }

        .hero-panel::after {
            width: 180px;
            height: 180px;
            background: rgba(31, 138, 168, 0.1);
            bottom: -90px;
            left: -60px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(13, 45, 68, 0.08);
            color: var(--primary);
            font-size: 0.86rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 18px;
        }

        .hero-subtitle {
            font-size: 1rem;
            max-width: 720px;
            margin: 14px 0 18px;
        }

        .service-trust-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .service-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 999px;
            background: rgba(13, 45, 68, 0.06);
            border: 1px solid rgba(13, 45, 68, 0.08);
            color: var(--primary);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin: 28px 0 0;
        }

        .hero-side {
            display: grid;
            gap: 22px;
            position: relative;
            z-index: 1;
        }

        .hero-bullet-card,
        .hero-phone-block,
        .detail-card,
        .quote-card,
        .faq-item,
        .urgency-box,
        .form-container,
        .final-cta-panel {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(219, 228, 234, 0.95);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }

        .hero-bullet-card {
            padding: 22px;
        }

        .hero-bullet-card h3,
        .hero-phone-block h3,
        .form-header h2 {
            margin-bottom: 14px;
        }

        .bullet-list {
            list-style: none;
            display: grid;
            gap: 14px;
        }

        .bullet-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: var(--dark-text);
            font-weight: 500;
        }

        .bullet-list i {
            color: var(--accent);
            margin-top: 4px;
        }

        .hero-phone-block {
            padding: 22px;
            background: var(--gradient-primary);
            border-color: rgba(13, 45, 68, 0.2);
        }

        .hero-phone-block h3,
        .hero-phone-label,
        .hero-phone-note {
            color: var(--white);
        }

        .service-phone-cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            border-radius: 16px;
            background: var(--gradient-secondary);
            color: var(--primary);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 800;
            box-shadow: 0 16px 30px rgba(5, 20, 31, 0.24);
            transition: var(--transition);
        }

        .service-phone-cta:hover {
            transform: translateY(-2px);
        }

        .hero-phone-label {
            font-size: 1rem;
            font-weight: 600;
            margin: 16px 0 6px;
        }

        .hero-phone-note {
            font-size: 0.95rem;
            opacity: 0.88;
            margin-bottom: 0;
        }

        .section-header {
            max-width: 760px;
            margin-bottom: 22px;
        }

        .section-header p:last-child {
            margin-bottom: 0;
        }

        .form-section .section-shell,
        .content-section .section-shell,
        .final-cta .section-shell {
            padding: 0;
        }

        .form-container {
            padding: 26px;
            position: relative;
            overflow: hidden;
        }

        .form-container::after {
            content: '';
            position: absolute;
            inset: auto -60px -60px auto;
            width: 180px;
            height: 180px;
            background: rgba(255, 215, 0, 0.08);
            border-radius: 50%;
            pointer-events: none;
        }

        .form-header {
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .inspection-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: var(--primary);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid rgba(13, 45, 68, 0.12);
            background: rgba(244, 247, 249, 0.85);
            color: var(--dark-text);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: rgba(31, 138, 168, 0.55);
            box-shadow: 0 0 0 4px rgba(31, 138, 168, 0.12);
            background: var(--white);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn-submit {
            justify-self: stretch;
            width: 100%;
            background: var(--gradient-secondary);
            color: var(--primary);
            box-shadow: var(--shadow);
        }

        .benefit-grid,
        .testimonial-grid,
        .faq-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .detail-card,
        .quote-card,
        .faq-item,
        .urgency-box,
        .final-cta-panel {
            padding: 22px;
            transition: var(--transition);
        }

        .detail-card:hover,
        .quote-card:hover,
        .faq-item:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }

        .detail-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(13, 45, 68, 0.08);
            color: var(--accent);
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .quote-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(244, 247, 249, 0.92));
        }

        .quote-mark {
            font-size: 1.8rem;
            color: var(--secondary-dark);
            margin-bottom: 12px;
        }

        .quote-attribution {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 0;
        }

        .urgency-box {
            background: linear-gradient(135deg, rgba(13, 45, 68, 0.05), rgba(31, 138, 168, 0.08));
        }

        .urgency-box p:last-child,
        .faq-item p:last-child,
        .detail-card p:last-child,
        .quote-card p:last-child {
            margin-bottom: 0;
        }

        .final-cta-panel {
            text-align: center;
            background: var(--gradient-primary);
            border-color: rgba(13, 45, 68, 0.25);
            padding: 28px 22px;
        }

        .final-cta-panel h2,
        .final-cta-panel p {
            color: var(--white);
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 24px;
        }

        .shape-divider {
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 40px;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.12), rgba(31, 138, 168, 0.12));
            transform: rotate(18deg);
            pointer-events: none;
            opacity: 0.55;
        }

        .shape-divider.top-right {
            top: 34px;
            right: 4%;
        }

        .shape-divider.bottom-left {
            bottom: 24px;
            left: 3%;
        }

        body {
            padding-bottom: 98px;
        }

        @media (min-width: 768px) {
            .container {
                padding: 0 24px;
            }

            section {
                padding: 56px 0;
            }

            h1 {
                font-size: 2.6rem;
            }

            h2 {
                font-size: 2.1rem;
            }

            h3 {
                font-size: 1.3rem;
            }

            .hero-panel {
                padding: 36px;
            }

            .form-container,
            .final-cta-panel,
            .detail-card,
            .quote-card,
            .faq-item,
            .urgency-box,
            .hero-bullet-card,
            .hero-phone-block {
                padding: 28px;
            }

            .inspection-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .btn-submit {
                justify-self: start;
                width: auto;
            }

            .mobile-sticky-call {
                display: none;
            }

            body {
                padding-bottom: 0;
            }
        }

        @media (min-width: 1101px) {
            .hero-panel {
                grid-template-columns: minmax(0, 1.2fr) minmax(340px, 0.8fr);
                gap: 34px;
                padding: 44px;
                border-radius: 34px;
            }

            .benefit-grid,
            .testimonial-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .faq-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>

    <section class="service-hero" id="hero">
        <div class="container">
            <div class="hero-panel">
                <div class="hero-copy">
                    <span class="eyebrow"><i class="fas fa-snowflake"></i> Basement Leak After Snow Melt</span>
                    <h1><?php echo esc_html($hero_title); ?></h1>
                    <p class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?> This page is built for water coming into basement after snow melt situations where runoff, saturated soil, or thaw-season pressure may be feeding the seepage pattern.</p>

                    <?php if (!empty($trust_badges)) : ?>
                        <div class="service-trust-badges">
                            <?php foreach ($trust_badges as $badge) : ?>
                                <span class="service-badge"><i class="<?php echo esc_attr($badge['icon']); ?>"></i><?php echo esc_html($badge['label']); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="hero-actions">
                        <a href="#<?php echo esc_attr($hero_anchor); ?>" class="btn btn-primary">
                            <i class="fas fa-clipboard-check"></i>
                            <span><?php echo esc_html($cta_primary); ?></span>
                        </a>
                    </div>
                </div>

                <div class="hero-side">
                    <div class="hero-bullet-card">
                        <h3><i class="fas fa-list-check"></i> What This Page Covers</h3>
                        <ul class="bullet-list">
                            <?php foreach ($hero_bullets as $bullet) : ?>
                                <li><i class="fas fa-check-circle"></i><span><?php echo esc_html($bullet); ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="hero-phone-block">
                        <h3><i class="fas fa-phone-volume"></i> <?php echo esc_html($phone_label); ?></h3>
                        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="service-phone-cta">
                            <i class="fas fa-phone-alt"></i>
                            <span><?php echo esc_html($phone_display); ?></span>
                        </a>
                        <p class="hero-phone-label"><?php echo esc_html($phone_label); ?></p>
                        <p class="hero-phone-note"><?php echo esc_html($phone_note); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="form-section">
        <span class="shape-divider top-right"></span>
        <div class="container">
            <div class="section-shell">
                <div class="form-container" id="<?php echo esc_attr($hero_anchor); ?>">
                    <div class="form-header">
                        <h2><?php echo esc_html($form_title); ?></h2>
                        <p><?php echo esc_html($form_intro); ?></p>
                    </div>

                    <form class="inspection-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="submit_ppc_inspection_request">
                        <input type="hidden" name="source" value="<?php echo esc_attr($form_source); ?>">

                        <div class="form-group">
                            <label for="contact_name"><i class="fas fa-user"></i> Name</label>
                            <input id="contact_name" type="text" name="contact_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="phone"><i class="fas fa-phone"></i> Phone</label>
                            <input id="phone" type="tel" name="phone" class="form-control" required>
                        </div>

                        <div class="form-group full-width">
                            <label for="message"><i class="fas fa-comment-dots"></i> <?php echo esc_html($form_field_label); ?></label>
                            <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane"></i>
                            <span><?php echo esc_html($form_button); ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <span class="shape-divider bottom-left"></span>
        <div class="container">
            <div class="section-shell">
                <div class="section-header">
                    <h2>Why people reach out when thaw-season seepage keeps returning</h2>
                    <p>A basement leak after snow melt is often caused by fast runoff, frozen or saturated soil, blocked exterior drainage, or hydrostatic pressure building around the foundation before the yard fully dries out. Even without a major rainstorm, late-winter thaw can still send water into finished and unfinished basement areas.</p>
                </div>

                <div class="benefit-grid">
                    <?php foreach ($benefits as $benefit) : ?>
                        <div class="detail-card">
                            <span class="detail-icon"><i class="<?php echo esc_attr($benefit['icon']); ?>"></i></span>
                            <h3><?php echo esc_html($benefit['title']); ?></h3>
                            <p><?php echo esc_html($benefit['copy']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="section-shell">
                <div class="section-header">
                    <h2>What clients say</h2>
                </div>

                <div class="testimonial-grid">
                    <?php foreach ($testimonials as $testimonial) : ?>
                        <div class="quote-card">
                            <div class="quote-mark"><i class="fas fa-quote-left"></i></div>
                            <p><?php echo esc_html($testimonial['quote']); ?></p>
                            <p class="quote-attribution">- <?php echo esc_html($testimonial['who']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="section-shell">
                <div class="urgency-box">
                    <h2>Why call now</h2>
                    <?php foreach ($urgency as $paragraph) : ?>
                        <p><?php echo esc_html($paragraph); ?></p>
                    <?php endforeach; ?>
                    <p>When the timing, seepage location, and nearby exterior conditions are documented early, it becomes easier to connect the leak to snow pile placement, runoff paths, drainage bottlenecks, or pressure at the wall-floor seam.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="section-shell">
                <div class="section-header">
                    <h2>FAQ</h2>
                </div>

                <div class="faq-grid">
                    <?php foreach ($faqs as $faq) : ?>
                        <div class="faq-item">
                            <h3><i class="fas fa-question-circle"></i> <?php echo esc_html($faq['question']); ?></h3>
                            <p><?php echo esc_html($faq['answer']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="final-cta">
        <div class="container">
            <div class="section-shell">
                <div class="final-cta-panel">
                    <h2><?php echo esc_html($final_cta_title); ?></h2>
                    <p><?php echo esc_html($final_cta_subtitle); ?></p>
                    <div class="cta-buttons">
                        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="btn btn-primary">
                            <i class="fas fa-phone-alt"></i>
                            <span><?php echo esc_html($final_cta_button); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-sticky-call" aria-label="Call now">
        <div class="mobile-sticky-call__inner">
            <div class="mobile-sticky-call__copy">
                <p class="mobile-sticky-call__label"><?php echo esc_html($phone_label); ?></p>
                <p class="mobile-sticky-call__number"><?php echo esc_html($phone_display); ?></p>
            </div>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="btn btn-primary">
                <i class="fas fa-phone-alt"></i>
                <span>Call Now</span>
            </a>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>

</html>
