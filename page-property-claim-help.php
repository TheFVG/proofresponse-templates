<?php
/**
 * Template Name: Denied Property Claim Help
 * Description: Single-page landing template for denied home and commercial property insurance claims
 */

$page_data = [
    'page_title' => 'Denied Property Claim Help',
    'meta_title' => 'Insurance Denied Your Property Claim?',
    'hero_title' => 'Insurance Denied Your Property Claim?',
    'hero_subtitle' => 'Get clear on what to do next before you accept the outcome. Help for denied home and commercial property insurance claims including water damage, roof leaks, fire, and smoke.',
    'hero_anchor' => 'deniedClaimReviewForm',
    'phone_label' => 'Speak with someone now',
    'phone_note' => 'Home & commercial property claims only',
    'phone_href' => '8884807473',
    'phone_display' => '(888) 480-7473',
    'cta_primary' => 'Talk Through My Denial',
    'form_title' => 'Request a Quick Claim Review',
    'form_intro' => 'Tell us what happened and we\'ll help you understand the next step',
    'form_source' => 'denied_property_claim_help',
    'form_field_label' => 'What was denied?',
    'form_button' => 'Review My Denied Claim',
    'hero_bullets' => [
        'Claim denied and not sure why',
        'Insurance says not sudden or wear and tear',
        'Roof leak or water damage claim denied',
        'Commercial property claim denied',
    ],
    'trust_badges' => [
        ['icon' => 'fas fa-file-circle-xmark', 'label' => 'Denied Claims'],
        ['icon' => 'fas fa-house-chimney-crack', 'label' => 'Roof Leak Issues'],
        ['icon' => 'fas fa-water', 'label' => 'Water Damage'],
    ],
    'benefits' => [
        [
            'icon' => 'fas fa-circle-question',
            'title' => 'Understand the real reason',
            'copy' => 'Denials often rely on wording like "not sudden" or "maintenance." We help you understand what that actually means in your situation.',
        ],
        [
            'icon' => 'fas fa-shield-halved',
            'title' => 'Avoid making it worse',
            'copy' => 'What you say and do after a denial matters. The wrong move can lock in a weak outcome.',
        ],
        [
            'icon' => 'fas fa-route',
            'title' => 'Know your next step',
            'copy' => 'We help you determine whether this is a documentation issue, scope issue, or escalation decision.',
        ],
    ],
    'testimonials' => [
        [
            'quote' => 'Our roof leak claim was denied and we had no idea what to do. This helped us get clarity fast.',
            'who' => 'Mark, Homeowner',
        ],
        [
            'quote' => 'They explained what the denial actually meant and what we needed to focus on next.',
            'who' => 'Jennifer, Property Claim',
        ],
    ],
    'urgency' => [
        'What you do next can affect the outcome of your file.',
        'Do not assume a denial is final before you understand it.',
    ],
    'faqs' => [
        [
            'question' => 'Do you help with denied homeowners insurance claim help cases?',
            'answer' => 'Yes. We help with denied home and commercial property claims only.',
        ],
        [
            'question' => 'Is this for auto or life insurance?',
            'answer' => 'No. Property claims only.',
        ],
    ],
    'final_cta_title' => 'Do not accept a denial without understanding it',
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
            --header-height: 80px;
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
            padding-top: var(--header-height);
        }

        .container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 24px;
        }

        section {
            padding: 56px 0;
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
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        h2 {
            font-size: 2.35rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        h3 {
            font-size: 1.35rem;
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

        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            z-index: 1000;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            border-bottom: 2px solid rgba(255, 215, 0, 0.2);
            transition: var(--transition);
            padding: 0;
        }

        .site-header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border-bottom-color: var(--secondary);
        }

        .header-container {
            display: flex;
            flex-wrap: nowrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px 16px;
            padding: 12px 30px;
            min-height: 80px;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: var(--transition);
            z-index: 1002;
            flex-shrink: 0;
            order: 1;
        }

        .logo:hover {
            transform: translateY(-2px);
        }

        .logo-img {
            height: 90px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .desktop-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
            justify-content: center;
            order: 2;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 20px;
            row-gap: 10px;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        .nav-menu li {
            position: relative;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 500;
            font-size: 14px;
            padding: 8px 14px;
            transition: var(--transition);
            position: relative;
            white-space: nowrap;
            border-radius: 8px;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid transparent;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--gradient-secondary);
            transition: width 0.3s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.03);
            border-color: rgba(13, 45, 68, 0.08);
        }

        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 70%;
        }

        .nav-caret {
            font-size: 0.75rem;
            opacity: 0.7;
            transition: transform 0.3s ease;
        }

        .nav-menu li:hover .nav-caret,
        .nav-menu li:focus-within .nav-caret {
            transform: rotate(180deg);
        }

        .nav-submenu {
            position: absolute;
            top: calc(100% + 12px);
            left: 0;
            min-width: 560px;
            max-width: 760px;
            max-height: 420px;
            background: var(--white);
            border: 1px solid rgba(225, 229, 235, 0.85);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 26px 50px rgba(13, 45, 68, 0.18);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            z-index: 1003;
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 18px;
            overflow-y: auto;
        }

        .nav-submenu.security-compliance {
            max-height: 520px;
        }

        .nav-submenu::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20px;
            right: 20px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, rgba(13, 45, 68, 0.2), rgba(255, 215, 0, 0.35));
        }

        .mega-list,
        .mega-sublist,
        .mobile-nav,
        .mobile-submenu,
        .mobile-sublist {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .mega-list {
            padding-top: 6px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .mega-list li {
            position: relative;
        }

        .mega-list a {
            display: block;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark-text);
            white-space: normal;
            line-height: 1.35;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .mega-list a::after {
            display: none;
        }

        .mega-list a:hover {
            border-color: rgba(13, 45, 68, 0.12);
            background: rgba(13, 45, 68, 0.05);
        }

        .mega-sublist {
            margin: 6px 0 0 12px;
            padding-left: 12px;
            border-left: 1px solid rgba(13, 45, 68, 0.12);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .mega-sublist a {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--light-text);
            padding: 8px 10px;
        }

        .mega-sublist a:hover {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.06);
        }

        .mega-panel {
            background: linear-gradient(135deg, rgba(13, 45, 68, 0.04), rgba(0, 180, 216, 0.06));
            border-radius: 16px;
            padding: 18px;
            border: 1px solid rgba(13, 45, 68, 0.08);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .mega-panel h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        .mega-panel p {
            font-size: 0.9rem;
            color: var(--light-text);
            margin: 0;
        }

        .mega-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: auto;
        }

        .mega-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            text-decoration: none;
            border: 1px solid rgba(13, 45, 68, 0.2);
            color: var(--primary);
            background: var(--white);
            transition: var(--transition);
        }

        .mega-link:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(13, 45, 68, 0.15);
        }

        .nav-menu li:hover .nav-submenu,
        .nav-menu li:focus-within .nav-submenu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-menu>li:nth-last-child(-n+3) .nav-submenu {
            left: auto;
            right: 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
            order: 3;
            margin-left: auto;
        }

        .btn-call {
            background: var(--gradient-secondary);
            color: var(--dark-text);
            padding: 12px 24px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
            min-width: 120px;
            border-radius: 8px;
        }

        .btn-funding {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 12px 24px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 6px 20px rgba(13, 45, 68, 0.3);
            min-width: 140px;
            border-radius: 8px;
        }

        .mobile-menu-btn {
            display: none;
            background: rgba(13, 45, 68, 0.05);
            border: none;
            width: 44px;
            height: 44px;
            position: relative;
            cursor: pointer;
            z-index: 1002;
            padding: 0;
            border-radius: 10px;
            order: 4;
            margin-left: auto;
        }

        .hamburger,
        .hamburger::before,
        .hamburger::after {
            width: 24px;
            height: 2px;
            background-color: var(--primary);
            transition: var(--transition);
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            content: '';
        }

        .hamburger {
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .hamburger::before {
            top: -8px;
        }

        .hamburger::after {
            bottom: -8px;
        }

        .mobile-menu-btn.active .hamburger {
            background-color: transparent;
        }

        .mobile-menu-btn.active .hamburger::before {
            transform: translateX(-50%) rotate(45deg);
            top: 0;
        }

        .mobile-menu-btn.active .hamburger::after {
            transform: translateX(-50%) rotate(-45deg);
            bottom: 0;
        }

        .mobile-menu {
            position: fixed;
            top: var(--header-height);
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            transform: translateY(-100%);
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 1001;
            max-height: calc(100vh - var(--header-height));
            overflow-y: auto;
        }

        .mobile-menu.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .mobile-nav {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .mobile-nav a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 600;
            font-size: 16px;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(225, 229, 235, 0.5);
            border-radius: 12px;
            transition: var(--transition);
        }

        .mobile-nav a:hover,
        .mobile-nav a.active {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.04);
            border-bottom-color: rgba(13, 45, 68, 0.2);
        }

        .mobile-submenu,
        .mobile-sublist {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-6px);
            transition: max-height 0.35s ease, opacity 0.25s ease, transform 0.35s ease, padding 0.35s ease, margin 0.35s ease;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .mobile-submenu a {
            display: block;
            font-size: 14px;
            font-weight: 500;
            border-bottom: none;
            padding: 8px 10px;
            color: var(--light-text);
        }

        .mobile-submenu.active,
        .mobile-sublist.active {
            max-height: 1200px;
            opacity: 1;
            transform: translateY(0);
            margin-top: 8px;
            padding-bottom: 6px;
        }

        .site-footer {
            background-color: var(--primary-dark);
            color: rgba(255, 255, 255, 0.8);
            padding: 80px 0 40px;
            position: relative;
        }

        .site-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--secondary) 50%, transparent 100%);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 50px;
            margin-bottom: 60px;
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .footer-logo img {
            height: auto !important;
            filter: brightness(0) invert(1);
            max-width: 45% !important;
        }

        .footer-description,
        .footer-bottom p,
        .contact-text span {
            color: rgba(255, 255, 255, 0.7);
        }

        .footer-links h4,
        .footer-contact h4 {
            color: var(--white);
            margin-bottom: 25px;
            font-size: 1.125rem;
            position: relative;
            display: inline-block;
        }

        .footer-links h4::after,
        .footer-contact h4::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 35px;
            height: 2px;
            background: var(--secondary);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
        }

        .footer-links a:hover {
            color: var(--secondary);
            transform: translateX(6px);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .contact-icon {
            width: 45px;
            height: 45px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            font-size: 1.375rem;
            flex-shrink: 0;
        }

        .contact-text {
            display: flex;
            flex-direction: column;
        }

        .contact-text strong {
            color: var(--white);
            font-weight: 600;
            font-size: 1rem;
        }

        .contact-text a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.875rem;
        }

        .mobile-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 12px 15px;
            box-shadow: 0 -5px 30px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            display: none;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            border-top: 3px solid var(--secondary);
            transform: translateY(0);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .mobile-sticky-bar.visible {
            transform: translateY(0);
        }

        .mobile-sticky-bar.hidden {
            transform: translateY(100%);
        }

        .mobile-sticky-bar .btn {
            flex: 1;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: 700;
            margin: 0 5px;
            border-radius: 8px;
        }

        .section-shell {
            background: transparent;
            border: none;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
        }

        .service-hero {
            padding-top: 20px;
        }

        .hero-panel {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(340px, 0.8fr);
            gap: 34px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(244, 247, 249, 0.96));
            border: 1px solid rgba(219, 228, 234, 0.95);
            border-radius: 34px;
            padding: 44px;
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
            margin: 14px 0 20px;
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
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(13, 45, 68, 0.06);
            border: 1px solid rgba(13, 45, 68, 0.08);
            color: var(--primary);
            font-size: 0.92rem;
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
            border-radius: 24px;
            box-shadow: var(--shadow);
        }

        .hero-bullet-card {
            padding: 28px;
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
            padding: 26px 28px;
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
            padding: 16px 22px;
            border-radius: 16px;
            background: var(--gradient-secondary);
            color: var(--primary);
            text-decoration: none;
            font-size: 1.2rem;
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
            padding: 34px;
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
            grid-template-columns: repeat(2, minmax(0, 1fr));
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
            justify-self: start;
            background: var(--gradient-secondary);
            color: var(--primary);
            box-shadow: var(--shadow);
        }

        .benefit-grid,
        .testimonial-grid,
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .detail-card,
        .quote-card,
        .faq-item,
        .urgency-box,
        .final-cta-panel {
            padding: 28px;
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

        .faq-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .final-cta-panel {
            text-align: center;
            background: var(--gradient-primary);
            border-color: rgba(13, 45, 68, 0.25);
            padding: 42px;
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

        @media (max-width: 1100px) {
            .hero-panel,
            .benefit-grid,
            .testimonial-grid {
                grid-template-columns: 1fr;
            }

            .faq-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 991px) {
            .desktop-nav,
            .header-actions {
                display: none;
            }

            .mobile-menu-btn,
            .mobile-sticky-bar {
                display: flex;
            }
        }

        @media (max-width: 767px) {
            section {
                padding: 44px 0;
            }

            .hero-panel,
            .form-container,
            .final-cta-panel {
                padding: 26px;
            }

            .inspection-form {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 2rem;
            }

            .container {
                padding: 0 18px;
            }

            .service-hero {
                padding-top: 12px;
            }

            .eyebrow {
                font-size: 0.72rem;
                padding: 6px 10px;
                margin-bottom: 10px;
            }

            .hero-subtitle {
                font-size: 0.92rem;
                margin: 10px 0 14px;
            }

            .header-container {
                padding: 0 20px;
            }

            .service-trust-badges {
                display: grid;
                gap: 6px;
                margin-bottom: 18px;
            }

            .service-badge {
                display: block;
                background: transparent;
                border: none;
                border-radius: 0;
                padding: 0;
                font-size: 0.95rem;
                font-weight: 600;
            }

            .service-badge i {
                display: none;
            }

            .service-phone-cta {
                width: 100%;
                justify-content: center;
            }

            .btn,
            .btn-submit {
                width: 100%;
            }

            .footer-grid {
                gap: 40px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding-top: 70px;
            }

            .header-container {
                padding: 0 15px;
                min-height: 70px;
            }

            .logo-img {
                height: 72px;
            }

            .mobile-menu {
                top: 70px;
                padding: 25px;
            }

            .mobile-sticky-bar {
                padding: 10px 12px;
            }

            .mobile-sticky-bar .btn {
                padding: 10px 12px;
                font-size: 12px;
            }
        }
    </style>

    <?php include get_template_directory() . '/IRIS/header-general.php'; ?>

    <section class="service-hero" id="hero">
        <div class="container">
            <div class="hero-panel">
                <div class="hero-copy">
                    <span class="eyebrow"><i class="fas fa-circle-exclamation"></i> Denied Property Claim Help</span>
                    <h1><?php echo esc_html($hero_title); ?></h1>
                    <p class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>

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
                    <h2>Why people reach out after a denial</h2>
                    <p>A denied property claim can feel final when it is really just confusing. This page is designed to help someone quickly understand the issue, avoid weakening the file, and decide what the next move should be before the position hardens.</p>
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

    <?php include get_template_directory() . '/IRIS/footer-general.php'; ?>
</body>

</html>
