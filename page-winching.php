<?php
/**
 * Template Name: Emergency Winching Service
 * Description: Premium template for emergency winching coordination
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Winching Service | <?php bloginfo('name'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <style>
        /* ===== ENHANCED CSS RESET & VARIABLES ===== */
        :root {
            --primary: #0d2d44;
            --primary-light: #0d2d44;
            --primary-dark: #05141f;
            --secondary: #ffd700;
            --secondary-dark: #daa520;
            --accent: #0d2d44;
            --light-bg: #f8f9fa;
            --dark-text: #1a1a1a;
            --light-text: #666666;
            --white: #ffffff;
            --border: #e1e5eb;
            --shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, #0d2d44 100%);
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            color: var(--dark-text);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: var(--white);
            font-weight: 300;
            padding-top: var(--header-height);
        }

        .container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }

        section {
            padding: 80px 0;
            position: relative;
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1px;
            color: var(--primary);
        }

        h2 {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.5px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        h3 {
            font-size: 1.75rem;
            font-weight: 600;
            line-height: 1.3;
        }

        h4 {
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.4;
        }

        p {
            font-size: 1rem;
            color: var(--light-text);
            font-weight: 300;
            margin-bottom: 1rem;
        }

        .text-center {
            text-align: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 32px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            gap: 10px;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* ===== SERVICE HERO SECTION ===== */
        .service-hero {
            min-height: 70vh;
            background:
                linear-gradient(135deg,
                    rgba(13, 45, 68, 0.9) 0%,
                    rgba(30, 74, 99, 0.85) 50%,
                    rgba(5, 20, 31, 0.95) 100%),
                url('https://pipeproof.com/wp-content/uploads/2026/01/Gemini_Generated_Image_j9ppqej9ppqej9pp.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            margin-top: calc(-1 * var(--header-height));
            padding-top: var(--header-height);
        }

        .service-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 180, 216, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .service-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            background: linear-gradient(to top, var(--white) 0%, transparent 100%);
        }

        .service-hero-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 70vh;
            position: relative;
            z-index: 2;
            padding-top: 20px;
        }

        .service-hero-content {
            color: var(--white);
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
        }

        .service-hero h1 {
            color: var(--white);
            margin-bottom: 20px;
        }

        .service-hero-subtitle {
            font-size: 1.25rem;
            color: var(--white);
            margin: 12px auto 30px;
            max-width: 700px;
            text-align: center;
            font-weight: 300;
        }

        .service-trust-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .service-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 12px 20px;
            border-radius: 50px;
            border: 1px solid var(--secondary);
            color: var(--white);
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .service-badge:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .service-phone-cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            background: var(--gradient-secondary);
            padding: 24px 40px;
            border-radius: 16px;
            text-decoration: none;
            box-shadow: var(--shadow);
            transition: var(--transition);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .service-phone-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .service-phone-cta:hover::before {
            left: 100%;
        }

        .service-phone-cta:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: var(--shadow-hover);
        }

        .phone-subtext {
            color: var(--white);
        }

        .service-cta-btn {
            font-size: 1rem;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            background: var(--primary);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .service-hero-container {
            justify-content: center;
            gap: 40px;
        }

        .service-hero-content {
            max-width: 780px;
            text-align: center;
            align-items: center;
        }

        .service-hero-content .service-hero-subtitle {
            text-align: center;
            margin-left: auto;
            margin-right: auto;
        }

        .form-stepper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .step-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--border);
            display: inline-block;
        }

        .step-dot.active {
            background: var(--secondary);
        }

        .step-count {
            font-size: 0.85rem;
            color: var(--light-text);
            margin-left: auto;
            font-weight: 600;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .form-navigation {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .btn-step {
            flex: 1;
            background: var(--light-bg);
            color: var(--primary);
            border: 1px solid var(--border);
            font-weight: 700;
        }

        .btn-step:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 45, 68, 0.15);
        }

        /* ===== CONTENT SECTIONS ===== */
        .content-section {
            background-color: var(--white);
            position: relative;
        }

        .content-section.alternate {
            background-color: var(--light-bg);
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .section-header h2 {
            color: var(--primary);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 3px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }

        .section-header p {
            color: var(--light-text);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.125rem;
        }

        .list-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 35px;
        }

        .list-card {
            background: var(--white);
            border-radius: 18px;
            padding: 25px;
            box-shadow: var(--shadow);
            border-top: 4px solid var(--accent);
        }

        .list-card h4 {
            color: var(--primary);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .list-card.centered {
            text-align: center;
        }

        .list-card.centered h4 {
            justify-content: center;
        }

        .bullet-list {
            list-style: none;
            padding-left: 0;
        }

        .bullet-list li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(225, 229, 235, 0.5);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .bullet-list li:last-child {
            border-bottom: none;
        }

        .bullet-list li::before {
            content: '✓';
            color: var(--accent);
            font-weight: 700;
            margin-top: 2px;
        }

        .list-card.centered .bullet-list li {
            justify-content: center;
            text-align: center;
        }

        .comparison-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
            max-width: 980px;
            margin: 0 auto;
        }

        .comparison-card {
            background: var(--white);
            border-radius: 18px;
            padding: 30px 26px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(13, 45, 68, 0.08);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .comparison-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-accent);
        }

        .comparison-card h3 {
            color: var(--primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .comparison-card .bullet-list li {
            justify-content: center;
            text-align: center;
        }

        /* ===== SERVICE INTRO ===== */
        .service-intro {
            padding: 60px 0;
            background: var(--light-bg);
        }

        .intro-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .intro-content h2 {
            color: var(--accent);
            margin-bottom: 20px;
        }

        .intro-content p {
            font-size: 1.125rem;
            line-height: 1.8;
        }

        /* ===== SERVICE DETAILS GRID ===== */
        .service-details {
            padding: 80px 0;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .detail-card {
            background: var(--white);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 5px solid var(--accent);
        }

        .detail-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .detail-card h3 {
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-card h3 .icon {
            color: var(--accent);
            font-size: 1.5rem;
        }

        .detail-list {
            list-style: none;
            padding-left: 0;
        }

        .detail-list li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(225, 229, 235, 0.5);
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .detail-list li:last-child {
            border-bottom: none;
        }

        .detail-list li::before {
            content: '✓';
            color: var(--accent);
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ===== COMPLIANCE SECTION ===== */
        .compliance-section {
            background: var(--light-bg);
        }

        .compliance-content {
            max-width: 900px;
            margin: 0 auto;
        }

        .compliance-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }

        .compliance-item {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            border-left: 4px solid var(--accent);
        }

        .compliance-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .compliance-item h4 {
            color: var(--primary);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ===== PROCESS STEPS ===== */
        .process-steps {
            padding: 80px 0;
        }

        .steps-container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }

        .steps-container::before {
            content: '';
            position: absolute;
            left: 40px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--gradient-accent);
            border-radius: 3px;
        }

        .process-step {
            display: flex;
            align-items: flex-start;
            gap: 30px;
            margin-bottom: 40px;
            position: relative;
        }

        .step-number {
            width: 80px;
            height: 80px;
            background: var(--gradient-accent);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            flex-shrink: 0;
            z-index: 2;
            box-shadow: 0 10px 25px rgba(13, 45, 68, 0.3);
        }

        .step-content {
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            flex: 1;
            transition: var(--transition);
        }

        .step-content:hover {
            transform: translateX(10px);
            box-shadow: var(--shadow-hover);
        }

        .step-content h4 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        /* ===== SUPPORT SECTION ===== */
        .support-section {
            background: var(--light-bg);
        }

        .support-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 40px auto;
        }

        .support-item {
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }

        .support-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .support-item .icon {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

        /* ===== WHY CHOOSE US ===== */
        .why-choose-section {
            background: var(--light-bg);
        }

        .why-list {
            max-width: 800px;
            margin: 40px auto;
        }

        .why-item {
            background: var(--white);
            padding: 25px 30px;
            margin-bottom: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: var(--transition);
        }

        .why-item:hover {
            transform: translateX(10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .why-item .icon {
            font-size: 2rem;
            color: var(--accent);
            flex-shrink: 0;
        }

        /* ===== CTA FORM ===== */
        .service-cta-form {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 80px 0;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 20px;
            padding: 50px;
            box-shadow: var(--shadow-hover);
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-accent);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--light-text);
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 20px 20px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 0.95rem;
            transition: var(--transition);
            background-color: var(--white);
            color: var(--dark-text);
            font-weight: 300;
            box-shadow: 0 10px 24px rgba(13, 45, 68, 0.06);
        }

        .form-control::placeholder {
            color: var(--light-text);
            opacity: 0.8;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 45, 68, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: var(--gradient-accent);
            color: var(--white);
            padding: 20px;
            font-size: 1.125rem;
            font-weight: 700;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 6px 20px rgba(13, 45, 68, 0.3);
            border: none;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(13, 45, 68, 0.4);
        }

        .btn-submit.loading {
            opacity: 0.75;
            cursor: not-allowed;
        }

        .btn-submit.loading::after {
            content: ' Sending...';
        }

        /* ===== FAQ SECTION ===== */
        .faq-section {
            padding: 80px 0;
            background-color: var(--light-bg);
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--white);
            margin-bottom: 15px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .faq-item:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: var(--primary);
            font-size: 1.125rem;
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }

        .faq-answer p {
            padding-bottom: 25px;
            margin: 0;
        }

        .faq-item.active .faq-answer {
            max-height: 300px;
            padding: 0 30px 25px;
        }

        .faq-toggle {
            font-size: 1.5rem;
            color: var(--accent);
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-toggle {
            transform: rotate(45deg);
        }

        /* ===== FINAL CTA ===== */
        .final-cta {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .final-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(13, 45, 68, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 215, 0, 0.1) 0%, transparent 50%);
        }

        .final-cta-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
        }

        .final-cta-content h2 {
            color: var(--white);
            margin-bottom: 20px;
        }

        .final-cta-content p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.25rem;
            margin-bottom: 50px;
            font-weight: 300;
        }

        .cta-buttons {
            display: flex;
            gap: 25px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .btn-cta-primary {
            background: var(--gradient-accent);
            color: var(--white);
            font-size: 1.125rem;
            padding: 20px 40px;
            border-radius: 12px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(13, 45, 68, 0.4);
            min-width: 280px;
        }

        .btn-cta-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(13, 45, 68, 0.6);
        }

        .btn-cta-secondary {
            background: var(--accent);
            color: var(--white);
            border: 3px solid rgba(255, 255, 255, 0.3);
            font-size: 1.125rem;
            padding: 20px 40px;
            border-radius: 12px;
            font-weight: 700;
            min-width: 280px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .btn-cta-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-5px);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .container {
                max-width: 1140px;
                padding: 0 25px;
            }

            h1 {
                font-size: 3rem;
            }

            h2 {
                font-size: 2.25rem;
            }
        }

        @media (max-width: 992px) {
            .service-phone-cta {
                font-size: 2rem;
                padding: 20px 30px;
            }

            .service-hero-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .service-hero-content {
                text-align: center;
                align-items: center;
            }

            .service-hero-content .service-hero-subtitle {
                text-align: center;
                margin-left: auto;
                margin-right: auto;
            }

            .service-hero-form {
                max-width: 640px;
            }

            .details-grid {
                gap: 30px;
            }

            .process-step {
                gap: 20px;
            }

            .step-number {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-cta-primary,
            .btn-cta-secondary {
                width: 100%;
                max-width: 350px;
            }
        }

        @media (max-width: 768px) {
            section {
                padding: 60px 0;
            }

            h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 1.75rem;
            }

            .service-hero {
                min-height: 60vh;
            }

            .service-hero-content {
                padding: 20px 18px;
                margin-top:4rem;
            }

            .service-phone-cta {
                font-size: 1.5rem;
                padding: 16px 24px;
            }

            .steps-container::before {
                left: 30px;
            }

            .form-container {
                padding: 30px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }

            .service-hero {
                padding: 30px 0;
            }

            .service-trust-badges {
                flex-direction: row;
                justify-content: center;
                gap: 8px;
            }

            .service-badge {
                width: auto;
                justify-content: center;
                padding: 0;
                background: transparent;
                border: none;
                font-size: 0.85rem;
            }

            .service-badge::after {
                content: '•';
                margin-left: 8px;
                color: var(--secondary);
                font-weight: 700;
            }

            .service-badge:last-child::after {
                content: '';
                margin: 0;
            }

            .service-cta-btn {
                font-size: 0.9rem;
                padding: 12px 18px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .process-step {
                flex-direction: column;
                gap: 15px;
            }

            .steps-container::before {
                left: 50%;
                transform: translateX(-50%);
                top: 60px;
                bottom: 60px;
            }

            .step-number {
                align-self: center;
            }
        }
    </style>

    <style>
                input.text, input.title, input[type=email], input[type=password], input[type=tel], input[type=text], select, textarea
 {
    background-color: #fff;
    border: 1px solid #bbb;
    padding: 12px;
    color: #4e4e4e;
}
        /* ===== ENHANCED CSS RESET & VARIABLES ===== */
        :root {
            --primary: #0d2d44;
            --primary-light: #1e4a63;
            --primary-dark: #05141f;
            --secondary: #ffd700;
            --secondary-dark: #daa520;
            --accent: #1e4a63;
            --light-bg: #f8f9fa;
            --dark-text: #1a1a1a;
            --light-text: #666666;
            --white: #ffffff;
            --border: #e1e5eb;
            --shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, #1e4a63 100%);
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            color: var(--dark-text);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: var(--white);
            font-weight: 300;
            padding-top: var(--header-height);
            /* Reduced from 90px */
        }

        .container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            /* Reduced from 40px */
        }

        section {
            padding: 80px 0;
            /* Reduced from 120px */
            position: relative;
        }

        h1 {
            font-size: 3.5rem;
            /* Reduced from 4rem */
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1px;
            background: linear-gradient(to right, #ffffff 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h2 {
            font-size: 2.5rem;
            /* Reduced from 3rem */
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.5px;
            color: var(--primary);
            margin-bottom: 15px;
            /* Added for consistent spacing */
        }

        h3 {
            font-size: 1.75rem;
            /* Reduced from 2rem */
            font-weight: 600;
            line-height: 1.3;
        }

        h4 {
            font-size: 1.25rem;
            /* Reduced from 1.5rem */
            font-weight: 600;
            line-height: 1.4;
        }

        p {
            font-size: 1rem;
            /* Reduced from 1.125rem */
            color: var(--light-text);
            font-weight: 300;
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 32px;
            /* Reduced from 18px 40px */
            border-radius: 10px;
            /* Reduced from 12px */
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            /* Reduced from 1rem */
            gap: 10px;
            /* Reduced from 12px */
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* ===== ENHANCED FIXED HEADER ===== */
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
            transform: translateY(0);
            transition: var(--transition);
            padding: 0;
        }

        .site-header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border-bottom: 2px solid var(--secondary);
        }

        .header-container {
            display: flex;
            flex-wrap: nowrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px 16px;
            padding: 12px 30px;
            /* Reduced from 40px */
            min-height: 80px;
            height: auto;
            /* Reduced from 90px */
            position: relative;
        }

        /* Enhanced Logo Styles */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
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
            /* Reduced from 110px */
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .logo-text {
            font-size: 24px;
            /* Reduced from 28px */
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        /* Enhanced Desktop Navigation */
        .desktop-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
            justify-content: center;
            width: auto;
            order: 2;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 20px;
            /* Reduced from 30px */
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
            /* Reduced from 15px */
            padding: 8px 14px;
            /* Reduced from 10px 16px */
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

        .nav-menu a:hover {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.03);
            border-color: rgba(13, 45, 68, 0.08);
        }

        .nav-menu a:hover::after {
            width: 70%;
        }

        .nav-menu a.active {
            color: var(--primary);
            font-weight: 600;
        }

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

        .mega-list {
            list-style: none;
            margin: 0;
            padding: 6px 0 0;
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
            list-style: none;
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

        /* Enhanced Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            /* Reduced from 20px */
            flex-shrink: 0;
            order: 3;
            margin-left: auto;
        }

        .btn-call {
            background: var(--gradient-secondary);
            color: var(--dark-text);
            padding: 12px 24px;
            /* Reduced from 14px 28px */
            font-weight: 700;
            font-size: 14px;
            /* Reduced from 15px */
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
            min-width: 120px;
            /* Reduced from 140px */
            border-radius: 8px;
            /* Reduced from 10px */
        }

        .btn-call:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 25px rgba(255, 215, 0, 0.4);
        }

        .btn-funding {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 12px 24px;
            /* Reduced from 14px 28px */
            font-weight: 700;
            font-size: 14px;
            /* Reduced from 15px */
            box-shadow: 0 6px 20px rgba(13, 45, 68, 0.3);
            min-width: 140px;
            /* Reduced from 160px */
            border-radius: 8px;
            /* Reduced from 10px */
        }

        .btn-funding:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 25px rgba(13, 45, 68, 0.4);
        }

        /* Enhanced Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            width: 44px;
            /* Reduced from 48px */
            height: 44px;
            /* Reduced from 48px */
            position: relative;
            cursor: pointer;
            z-index: 1002;
            padding: 0;
            background: rgba(13, 45, 68, 0.05);
            border-radius: 10px;
            /* Reduced from 12px */
            order: 4;
            margin-left: auto;
        }

        .hamburger {
            width: 24px;
            /* Reduced from 26px */
            height: 2px;
            background-color: var(--primary);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: var(--transition);
        }

        .hamburger::before,
        .hamburger::after {
            content: '';
            position: absolute;
            width: 24px;
            /* Reduced from 26px */
            height: 2px;
            background-color: var(--primary);
            left: 0;
            transition: var(--transition);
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
            transform: rotate(45deg);
            top: 0;
        }

        .mobile-menu-btn.active .hamburger::after {
            transform: rotate(-45deg);
            bottom: 0;
        }

        /* Enhanced Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: var(--header-height);
            /* Reduced from 90px */
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 30px;
            /* Reduced from 40px */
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
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 30px;
            /* Reduced from 40px */
            padding: 0;
        }

        .mobile-nav li {
            padding: 0;
        }

        .mobile-nav a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 600;
            font-size: 16px;
            /* Reduced from 18px */
            padding: 12px 12px;
            /* Reduced from 18px 0 */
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

        .mobile-submenu {
            list-style: none;
            padding: 0;
            margin: 0;
            border-left: none;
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
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            transition: var(--transition);
        }

        .mobile-submenu a:hover {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.08);
        }

        .mobile-sublist {
            list-style: none;
            margin: 6px 0 0 10px;
            padding-left: 10px;
            border-left: 1px solid rgba(13, 45, 68, 0.12);
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-4px);
            transition: max-height 0.3s ease, opacity 0.25s ease, transform 0.3s ease, margin 0.3s ease;
        }

        .mobile-sublist a {
            font-size: 13px;
            padding: 6px 8px;
            background: rgba(13, 45, 68, 0.03);
        }

        .mobile-nav li.sub-open>.mobile-sublist {
            max-height: 400px;
            opacity: 1;
            transform: translateY(0);
            margin-top: 6px;
        }

        .mobile-nav li.open>.mobile-submenu {
            max-height: 1000px;
            opacity: 1;
            transform: translateY(0);
            padding: 10px 12px 12px;
            margin-top: 6px;
            background: rgba(13, 45, 68, 0.04);
            border-radius: 12px;
            border: 1px solid rgba(13, 45, 68, 0.08);
        }

        .mobile-caret {
            font-size: 0.85rem;
            opacity: 0.6;
            transition: transform 0.3s ease;
        }

        .mobile-submenu .mobile-caret {
            font-size: 0.75rem;
        }

        .mobile-nav li.open>a .mobile-caret {
            transform: rotate(180deg);
        }

        .mobile-nav li.sub-open>a .mobile-caret {
            transform: rotate(180deg);
        }

        .mobile-nav li.open>a {
            background: rgba(13, 45, 68, 0.06);
            border-bottom-color: rgba(13, 45, 68, 0.2);
        }

        .mobile-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* Reduced from 20px */
            padding-top: 20px;
            /* Reduced from 20px */
            border-top: 1px solid rgba(225, 229, 235, 0.5);
        }

        .mobile-actions .btn {
            width: 100%;
            justify-content: center;
            padding: 16px 24px;
            /* Reduced from 18px 28px */
            border-radius: 8px;
            /* Reduced from 10px */
        }

        /* ===== ENHANCED LUXURY HERO SECTION ===== */
        .hero {
            min-height: 85vh;
            /* Reduced from 100vh */
            background:
                linear-gradient(135deg,
                    rgba(13, 45, 68, 0.9) 0%,
                    rgba(30, 74, 99, 0.85) 50%,
                    rgba(5, 20, 31, 0.95) 100%),
                url('https://pipeproof.com/wp-content/uploads/2026/01/Gemini_Generated_Image_j9ppqej9ppqej9pp.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            margin-top: calc(-1 * var(--header-height));
            /* Reduced from -90px */
            padding-top: var(--header-height);
            /* Reduced from 90px */
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 180, 216, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            /* Reduced from 150px */
            background: linear-gradient(to top, var(--white) 0%, transparent 100%);
        }

        .hero-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 85vh;
            /* Reduced from 100vh */
            position: relative;
            z-index: 2;
            padding-top: 20px;
        }

        .hero-content {
            color: var(--white);
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
            /* Reduced from 40px */
            padding-top: 20px;
        }

        .hero h1 {
            margin-bottom: 20px;
            /* Reduced from 30px */
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            /* Reduced from 1.375rem */
            color: rgba(255, 255, 255, 0.9);
            margin: 0 auto 30px;
            /* Reduced from 40px */
            max-width: 700px;
            text-align: center;
            font-weight: 300;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            /* Reduced from 60px */
            margin-bottom: 40px;
            /* Reduced from 50px */
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            position: relative;
        }

        .hero-stats::before {
            content: '';
            position: absolute;
            top: -15px;
            /* Reduced from -20px */
            left: 50%;
            transform: translateX(-50%);
            width: 180px;
            /* Reduced from 200px */
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.5), transparent);
        }

        .stat-item {
            text-align: center;
            position: relative;
        }

        .stat-number {
            display: block;
            font-size: 3rem;
            /* Reduced from 3.5rem */
            font-weight: 800;
            color: var(--secondary);
            line-height: 1;
            text-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
        }

        .stat-label {
            font-size: 0.9rem;
            /* Reduced from 1rem */
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            /* Reduced from 1.5px */
            margin-top: 6px;
            /* Reduced from 8px */
            font-weight: 500;
        }

        .trust-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 30px;
            /* Reduced from 40px */
            justify-content: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            /* Reduced from 10px */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 12px 20px;
            /* Reduced from 14px 24px */
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--white);
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.9rem;
            /* Reduced */
        }

        .badge:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .rating-display {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            margin-bottom: 40px;
            /* Reduced from 50px */
            justify-content: center;
        }

        .rating-stars {
            display: flex;
            gap: 4px;
            font-size: 1.5rem;
            /* Reduced from 1.75rem */
            color: var(--secondary);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .rating-text {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .phone-cta-large {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            font-size: 2.5rem;
            /* Reduced from 3rem */
            font-weight: 800;
            color: var(--dark-text);
            background: var(--gradient-secondary);
            padding: 24px 40px;
            /* Reduced from 30px 50px */
            border-radius: 16px;
            /* Reduced from 20px */
            text-decoration: none;
            box-shadow: 0 15px 40px rgba(255, 215, 0, 0.4);
            transition: var(--transition);
            margin-bottom: 30px;
            /* Reduced from 40px */
            position: relative;
            overflow: hidden;
        }

        .phone-cta-large::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .phone-cta-large:hover::before {
            left: 100%;
        }

        .phone-cta-large:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 20px 50px rgba(255, 215, 0, 0.6);
        }

        /* Enhanced Hero Form */
        .hero-form-container {
            background: var(--white);
            border-radius: 24px;
            /* Reduced from 30px */
            padding: 50px;
            /* Reduced from 60px */
            box-shadow: var(--shadow-hover);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(225, 229, 235, 0.5);
        }

        .hero-form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-secondary);
        }

        .hero-form-container::after {
            content: '';
            position: absolute;
            top: 15px;
            /* Reduced from 20px */
            left: 15px;
            /* Reduced from 20px */
            right: 15px;
            /* Reduced from 20px */
            bottom: 15px;
            /* Reduced from 20px */
            border: 1px solid rgba(225, 229, 235, 0.3);
            border-radius: 16px;
            /* Reduced from 20px */
            pointer-events: none;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            /* Reduced from 40px */
            position: relative;
        }

        .form-header h3 {
            color: var(--primary);
            margin-bottom: 10px;
            /* Reduced from 12px */
        }

        .form-header p {
            color: var(--light-text);
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .form-group {
            margin-bottom: 25px;
            /* Reduced from 30px */
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            /* Reduced from 10px */
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
            /* Reduced from 1rem */
        }

        .form-control {
            width: 100%;
            padding: 20px 20px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 0.95rem;
            /* Reduced from 1rem */
            transition: var(--transition);
            background-color: var(--white);
            color: var(--dark-text);
            font-weight: 300;
            box-shadow: 0 10px 24px rgba(13, 45, 68, 0.06);
        }

        .form-control::placeholder {
            color: var(--light-text);
            opacity: 0.8;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 45, 68, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: var(--gradient-primary);
            color: var(--white);
            padding: 20px;
            /* Reduced from 22px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            font-weight: 700;
            border-radius: 10px;
            /* Reduced from 12px */
            margin-top: 10px;
            box-shadow: 0 6px 20px rgba(13, 45, 68, 0.3);
            border: none;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(13, 45, 68, 0.4);
        }

        /* ===== ENHANCED CLIENTS SHOWCASE ===== */
        .clients-showcase {
            background-color: var(--light-bg);
            padding: 80px 0;
            /* Reduced from 100px */
            position: relative;
            overflow: hidden;
        }

        .clients-showcase::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--border) 50%, transparent 100%);
        }

        .clients-showcase::after {
            content: '';
            position: absolute;
            top: -80px;
            /* Reduced from -100px */
            left: -80px;
            /* Reduced from -100px */
            width: 250px;
            /* Reduced from 300px */
            height: 250px;
            /* Reduced from 300px */
            background: radial-gradient(circle, rgba(255, 215, 0, 0.05) 0%, transparent 70%);
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            /* Reduced from 80px */
            position: relative;
        }

        .section-header h2 {
            color: var(--primary);
            margin-bottom: 15px;
            /* Reduced from 20px */
            position: relative;
            display: inline-block;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            /* Reduced from -10px */
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            /* Reduced from 80px */
            height: 3px;
            background: var(--gradient-secondary);
            border-radius: 2px;
        }

        .section-header p {
            color: var(--light-text);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
        }

        .client-slider {
            display: flex;
            overflow: hidden;
            position: relative;
            padding: 25px 0;
            /* Reduced from 30px */
        }

        .client-track {
            display: flex;
            animation: slide 30s linear infinite;
            gap: 50px;
            /* Reduced from 60px */
        }

        .client-logo {
            flex: 0 0 auto;
            width: 200px;
            /* Reduced from 220px */
            height: 110px;
            /* Reduced from 120px */
            background: var(--white);
            border-radius: 14px;
            /* Reduced from 16px */
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            padding: 20px;
            /* Reduced from 25px */
            overflow: hidden;
            position: relative;
        }

        .client-logo::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: var(--gradient-primary);
            border-radius: 16px;
            /* Reduced from 18px */
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .client-logo:hover::before {
            opacity: 1;
        }

        .client-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: var(--transition);
        }

        .client-logo:hover {
            transform: translateY(-8px) scale(1.05);
            /* Reduced from -10px */
            box-shadow: var(--shadow-hover);
        }

        .client-logo:hover img {
            filter: grayscale(0);
            opacity: 1;
        }

        @keyframes slide {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* ===== ENHANCED PREMIUM PRICING ===== */
        .pricing-section {
            background: var(--light-bg);
            position: relative;
        }

        .pricing-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--border) 50%, transparent 100%);
        }

        .pricing-toggle-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 60px;
            /* Reduced from 80px */
        }

        .toggle-label {
            font-weight: 600;
            color: var(--light-text);
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .toggle-switch {
            position: relative;
            width: 90px;
            /* Reduced from 100px */
            height: 45px;
            /* Reduced from 50px */
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border);
            transition: var(--transition);
            border-radius: 50px;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 35px;
            /* Reduced from 38px */
            width: 35px;
            /* Reduced from 38px */
            left: 5px;
            /* Reduced from 6px */
            bottom: 5px;
            /* Reduced from 6px */
            background-color: var(--white);
            transition: var(--transition);
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        input:checked+.toggle-slider {
            background: var(--gradient-primary);
        }

        input:checked+.toggle-slider:before {
            transform: translateX(45px);
            /* Reduced from 50px */
        }

        /* UPDATED: Pricing grid for desktop - 4 cards in one row */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            /* Reduced from 30px */
            perspective: 1000px;
        }

        /* UPDATED: Reduced price font size */
        .price-amount {
            font-size: 2.25rem;
            /* Reduced from 2.5rem */
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
        }

        .price-period {
            font-size: 1rem;
            /* Reduced from 1.125rem */
            color: var(--light-text);
            font-weight: 500;
        }

        .pricing-card {
            background: var(--white);
            border-radius: 22px;
            /* Reduced from 25px */
            padding: 40px 25px;
            /* Reduced from 50px 30px */
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 2px solid var(--border);
            transform-style: preserve-3d;
        }

        .pricing-card:hover {
            transform: translateY(-15px) rotateX(5deg);
            /* Reduced from -20px */
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .pricing-card.featured {
            border: 3px solid var(--secondary);
            transform: scale(1.05);
            box-shadow: 0 20px 50px rgba(255, 215, 0, 0.2);
        }

        .pricing-card.featured:hover {
            transform: translateY(-15px) scale(1.05) rotateX(5deg);
            /* Reduced from -20px */
        }

        .card-badge {
            position: absolute;
            top: 20px;
            /* Reduced from 25px */
            right: -35px;
            background: var(--gradient-secondary);
            color: var(--dark-text);
            padding: 8px 45px;
            /* Reduced from 10px 50px */
            font-weight: 700;
            font-size: 0.875rem;
            /* Reduced from 0.9375rem */
            transform: rotate(45deg);
            transform-origin: center;
            letter-spacing: 1px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 25px;
            /* Reduced from 30px */
        }

        .card-icon {
            width: 70px;
            /* Reduced from 80px */
            height: 70px;
            /* Reduced from 80px */
            border-radius: 18px;
            /* Reduced from 20px */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            /* Reduced from 36px */
            color: var(--white);
            flex-shrink: 0;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-icon.silver {
            background: var(--gradient-primary);
        }

        .card-icon.gold {
            background: var(--gradient-secondary);
        }

        .card-icon.platinum {
            background: var(--gradient-accent);
        }

        .card-icon.enterprise {
            background: var(--gradient-primary);
        }

        .card-title {
            font-size: 1.5rem;
            /* Reduced from 1.75rem */
            color: var(--primary);
            margin-bottom: 5px;
            /* Reduced from 6px */
        }

        .card-subtitle {
            color: var(--light-text);
            font-size: 0.95rem;
            /* Reduced from 1rem */
        }

        .card-price {
            margin-bottom: 35px;
            /* Reduced from 40px */
        }

        .card-features {
            list-style: none;
            padding-left: 0;
            margin: 35px 0;
            /* Reduced from 40px */
        }

        .card-features li {
            padding: 12px 0;
            /* Reduced from 14px */
            border-bottom: 1px solid rgba(225, 229, 235, 0.5);
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            transition: var(--transition);
        }

        .card-features li:hover {
            padding-left: 8px;
            /* Reduced from 10px */
        }

        .feature-icon {
            color: var(--secondary);
            font-size: 1.375rem;
            /* Reduced from 1.5rem */
            font-weight: 700;
            min-width: 22px;
            /* Reduced from 24px */
        }

        .card-cta {
            width: 100%;
            background: var(--gradient-primary);
            color: var(--white);
            font-weight: 700;
            padding: 18px;
            /* Reduced from 20px */
            border-radius: 12px;
            /* Reduced from 14px */
            font-size: 1.05rem;
            /* Reduced from 1.125rem */
            border: none;
        }

        .card-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13, 45, 68, 0.4);
        }

        /* ===== ENHANCED SERVICES GRID ===== */
        .services-section {
            background-color: var(--light-bg);
            position: relative;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            /* Reduced from 350px */
            gap: 30px;
            /* Reduced from 40px */
        }

        .service-card {
            background: var(--white);
            border-radius: 22px;
            /* Reduced from 25px */
            padding: 40px 30px;
            /* Reduced from 50px 40px */
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-secondary);
            transform: translateY(-100%);
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-12px);
            /* Reduced from -15px */
            box-shadow: var(--shadow-hover);
        }

        .service-card:hover::before {
            transform: translateY(0);
        }

        .service-icon-container {
            width: 100px;
            /* Reduced from 120px */
            height: 100px;
            /* Reduced from 120px */
            margin: 0 auto 25px;
            /* Reduced from 30px */
            background: var(--gradient-primary);
            border-radius: 22px;
            /* Reduced from 25px */
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(13, 45, 68, 0.2);
        }

        .service-icon-container img {
            width: 60px;
            /* Reduced from 70px */
            height: 60px;
            /* Reduced from 70px */
            object-fit: contain;
            filter: brightness(0) invert(1);
            transition: var(--transition);
        }

        .service-card:hover .service-icon-container {
            transform: rotateY(180deg) scale(1.1);
            background: var(--gradient-secondary);
        }

        .service-card:hover .service-icon-container img {
            transform: rotateY(-180deg);
        }

        .service-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
            /* Reduced from 20px */
            font-size: 1.5rem;
            /* Reduced from 1.75rem */
        }

        .service-card p {
            font-size: 1rem;
            /* Reduced from 1.125rem */
            line-height: 1.7;
        }

        /* ===== ENHANCED PREMIUM TESTIMONIALS ===== */
        .testimonials-section {
            background: var(--light-bg);
            position: relative;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            /* Reduced from 380px */
            gap: 30px;
            /* Reduced from 40px */
        }

        .testimonial-card {
            background: var(--white);
            border-radius: 22px;
            /* Reduced from 25px */
            padding: 40px;
            /* Reduced from 50px */
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            border: 2px solid var(--border);
        }

        .testimonial-card:hover {
            transform: translateY(-12px);
            /* Reduced from -15px */
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .testimonial-card::before {
            content: "❝";
            position: absolute;
            top: 20px;
            /* Reduced from 25px */
            right: 20px;
            /* Reduced from 25px */
            font-size: 70px;
            /* Reduced from 80px */
            color: rgba(13, 45, 68, 0.08);
            line-height: 1;
            font-family: serif;
        }

        .testimonial-content {
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            font-style: italic;
            color: var(--dark-text);
            margin-bottom: 30px;
            /* Reduced from 40px */
            line-height: 1.6;
            position: relative;
            z-index: 1;
            font-weight: 300;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
            /* Reduced from 20px */
        }

        .author-avatar {
            width: 70px;
            /* Reduced from 80px */
            height: 70px;
            /* Reduced from 80px */
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 4px solid var(--white);
            box-shadow: var(--shadow);
        }

        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            color: var(--primary);
            margin-bottom: 5px;
            /* Reduced from 6px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
        }

        .author-info p {
            color: var(--light-text);
            font-size: 0.95rem;
            /* Reduced from 1rem */
        }

        /* ===== ENHANCED FINAL CTA ===== */
        .cta-section {
            background: var(--gradient-primary);
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 180, 216, 0.1) 0%, transparent 50%);
        }

        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
        }

        .cta-content h2 {
            color: var(--white);
            margin-bottom: 20px;
            /* Reduced from 30px */
        }

        .cta-content p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.25rem;
            /* Reduced from 1.375rem */
            margin-bottom: 50px;
            /* Reduced from 60px */
            font-weight: 300;
        }

        .cta-buttons {
            display: flex;
            gap: 25px;
            /* Reduced from 30px */
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
            /* Reduced from 50px */
        }

        .btn-cta-primary {
            background: var(--gradient-secondary);
            color: var(--dark-text);
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            padding: 20px 40px;
            /* Reduced from 24px 48px */
            border-radius: 12px;
            /* Reduced from 14px */
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.4);
            min-width: 280px;
            /* Reduced from 300px */
        }

        .btn-cta-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.6);
        }

        .btn-cta-secondary {
            background: var(--accent);
            color: var(--white);
            border: 3px solid rgba(255, 255, 255, 0.3);
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            padding: 20px 40px;
            /* Reduced from 24px 48px */
            border-radius: 12px;
            /* Reduced from 14px */
            font-weight: 700;
            min-width: 280px;
            /* Reduced from 300px */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .btn-cta-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-5px);
        }

        /* ===== ENHANCED PREMIUM FOOTER ===== */
        .site-footer {
            background-color: var(--primary-dark);
            color: rgba(255, 255, 255, 0.8);
            padding: 80px 0 40px;
            /* Reduced from 100px 0 50px */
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
            /* Reduced from 280px */
            gap: 50px;
            /* Reduced from 60px */
            margin-bottom: 60px;
            /* Reduced from 80px */
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 25px;
            /* Reduced from 30px */
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            text-decoration: none;
        }

        .footer-logo-img {
            height: auto !important;
            /* Reduced from 50px */
            filter: brightness(0) invert(1);
            max-width: 45% !important;
        }

        .footer-logo-text {
            font-size: 24px;
            /* Reduced from 28px */
            font-weight: 800;
            color: var(--white);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .footer-links h4 {
            color: var(--white);
            margin-bottom: 25px;
            /* Reduced from 30px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            position: relative;
            display: inline-block;
        }

        .footer-links h4::after {
            content: '';
            position: absolute;
            bottom: -6px;
            /* Reduced from -8px */
            left: 0;
            width: 35px;
            /* Reduced from 40px */
            height: 2px;
            background: var(--secondary);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
            /* Reduced from 15px */
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            /* Reduced from 10px */
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .footer-links a:hover {
            color: var(--secondary);
            transform: translateX(6px);
            /* Reduced from 8px */
        }

        .footer-contact h4 {
            color: var(--white);
            margin-bottom: 25px;
            /* Reduced from 30px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            position: relative;
            display: inline-block;
        }

        .footer-contact h4::after {
            content: '';
            position: absolute;
            bottom: -6px;
            /* Reduced from -8px */
            left: 0;
            width: 35px;
            /* Reduced from 40px */
            height: 2px;
            background: var(--secondary);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 18px;
            /* Reduced from 20px */
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
        }

        .contact-icon {
            width: 45px;
            /* Reduced from 50px */
            height: 45px;
            /* Reduced from 50px */
            background: rgba(255, 215, 0, 0.1);
            border-radius: 10px;
            /* Reduced from 12px */
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            font-size: 1.375rem;
            /* Reduced from 1.5rem */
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
            /* Reduced from 1.125rem */
        }

        .contact-text a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            /* Reduced from 50px */
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.875rem;
            /* Reduced from 0.9375rem */
        }

        /* Form Popup */
        .form-popup {
            position: fixed;
            top: 30px;
            /* Reduced from 40px */
            right: 30px;
            /* Reduced from 40px */
            background: var(--gradient-accent);
            color: #ffffff;
            padding: 20px 25px;
            /* Reduced from 24px 30px */
            border-radius: 14px;
            /* Reduced from 16px */
            box-shadow: 0 15px 40px rgba(0, 180, 216, 0.4);
            z-index: 9999;
            opacity: 0;
            transform: translateY(-30px);
            pointer-events: none;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-width: 380px;
            /* Reduced from 400px */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .form-popup.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .form-popup-content strong {
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            display: block;
            margin-bottom: 6px;
            /* Reduced from 8px */
        }

        .form-popup-content p {
            font-size: 0.95rem;
            /* Reduced from 1rem */
            color: rgba(255, 255, 255, 0.95);
            margin: 0;
            line-height: 1.6;
        }

        /* Mobile Sticky Bottom Bar */
        .mobile-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 12px 15px;
            /* Reduced from 15px 20px */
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
            /* Reduced from 14px 18px */
            font-size: 14px;
            /* Reduced from 15px */
            font-weight: 700;
            min-width: auto;
            margin: 0 5px;
            border-radius: 8px;
            /* Reduced from 10px */
        }

        .mobile-sticky-bar-note {
            flex-basis: 100%;
            text-align: center;
            font-size: 0.75rem;
            color: var(--light-text);
            font-weight: 500;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .container {
                max-width: 1140px;
                padding: 0 25px;
                /* Reduced from 30px */
            }

            h1 {
                font-size: 3rem;
                /* Reduced from 3.5rem */
            }

            h2 {
                font-size: 2.25rem;
                /* Reduced from 2.75rem */
            }

            .nav-menu {
                gap: 20px;
                /* Reduced from 25px */
            }

            /* UPDATED: Adjust pricing grid for medium desktop */
            .pricing-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
                /* Reduced from 30px */
            }

            .pricing-card.featured {
                transform: none;
            }

            .hero-stats {
                gap: 30px;
                /* Reduced from 40px */
            }
        }

        @media (max-width: 1100px) {
            .nav-menu a {
                font-size: 13px;
                /* Reduced from 14px */
                padding: 8px 12px;
                /* Reduced from 10px 14px */
            }

            .btn-call,
            .btn-funding {
                padding: 10px 20px;
                /* Reduced from 12px 24px */
                font-size: 13px;
                /* Reduced from 14px */
                min-width: 110px;
                /* Reduced from 130px */
            }
        }

        @media (max-width: 992px) {

            .desktop-nav,
            .header-actions {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero {
                min-height: auto;
                padding: 60px 0 40px;
                /* Reduced from 80px 0 50px */
                display: flex;
                align-items: flex-start;
                margin-top: calc(-1 * var(--header-height));
                padding-top: var(--header-height);
            }

            .hero-container {
                min-height: auto;
                padding: 20px 0;
                /* Reduced from 30px */
            }

            .hero-content {
                padding-top: 25px;
            }

            h1 {
                font-size: 2.25rem;
                /* Reduced from 2.5rem */
                line-height: 1.2;
                margin-bottom: 20px;
                /* Reduced from 25px */
            }

            h2 {
                font-size: 1.75rem;
                /* Reduced from 2rem */
            }

            h3 {
                font-size: 1.5rem;
                /* Reduced from 1.75rem */
            }

            p {
                font-size: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                /* Reduced from 1.125rem */
                margin-bottom: 25px;
                /* Reduced from 30px */
            }

            .header-container {
                padding: 0 25px;
                /* Reduced from 30px */
                min-height: 80px;
                height: 80px;
            }

            .mobile-menu {
                top: var(--header-height);
            }

            .mobile-sticky-bar {
                display: flex;
            }

            section {
                padding: 60px 0;
                /* Reduced from 80px */
            }

            .container {
                padding: 0 20px;
                /* Reduced from 25px */
            }

            /* UPDATED: Stack pricing cards on tablet */
            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 450px;
                /* Reduced from 500px */
                margin: 0 auto;
            }

            .pricing-card.featured {
                transform: none;
            }

            .hero-stats {
                gap: 20px;
                /* Reduced from 30px */
                margin-bottom: 25px;
                /* Reduced from 30px */
            }

            .stat-item {
                flex: 1;
                min-width: 0;
            }

            .stat-number {
                font-size: 1.75rem;
                /* Reduced from 2rem */
            }

            .stat-label {
                font-size: 0.8rem;
                /* Reduced from 0.875rem */
            }

            .trust-badges {
                gap: 8px;
                /* Reduced from 10px */
                margin-bottom: 20px;
                /* Reduced from 25px */
            }

            .badge {
                padding: 8px 14px;
                /* Reduced from 10px 16px */
                font-size: 0.85rem;
                /* Reduced from 0.9rem */
            }

            .rating-display {
                flex-direction: column;
                gap: 8px;
                /* Reduced from 10px */
                margin-bottom: 25px;
                /* Reduced from 30px */
            }

            .rating-text {
                font-size: 0.95rem;
                /* Reduced from 1rem */
            }

            .phone-cta-large {
                font-size: 1.75rem;
                /* Reduced from 2rem */
                padding: 16px 25px;
                /* Reduced from 20px 30px */
                margin-bottom: 20px;
                /* Reduced from 25px */
                width: 100%;
                max-width: 380px;
                /* Reduced from 400px */
            }

            .section-header {
                margin-bottom: 50px;
                /* Reduced from 60px */
            }

            .services-grid {
                gap: 25px;
                /* Reduced from 30px */
            }

            .testimonials-grid {
                gap: 25px;
                /* Reduced from 30px */
            }
        }

        @media (max-width: 992px) {
            .mobile-sticky-bar {
                display: flex !important;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: var(--header-height);
            }

            section {
                padding: 50px 0;
                /* Reduced from 70px */
            }

            h1 {
                font-size: 1.9rem;
                /* Reduced from 2.2rem */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            h2 {
                font-size: 1.5rem;
                /* Reduced from 1.8rem */
                margin-bottom: 12px;
                /* Reduced from 15px */
            }

            h3 {
                font-size: 1.25rem;
                /* Reduced from 1.5rem */
            }

            .header-container {
                padding: 0 20px;
                /* Reduced from 25px */
            }

            .hero-form-container {
                padding: 30px 25px;
                /* Reduced from 40px 30px */
            }

            .pricing-card.featured {
                transform: none;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 15px;
                /* Reduced from 20px */
            }

            .btn-cta-primary,
            .btn-cta-secondary {
                width: 100%;
                max-width: 320px;
                /* Reduced from 350px */
                min-width: auto;
            }

            .phone-cta-large {
                font-size: 1.5rem;
                /* Reduced from 1.8rem */
                padding: 14px 20px;
                /* Reduced from 18px 25px */
            }

            .service-icon-container {
                width: 90px;
                /* Reduced from 100px */
                height: 90px;
                /* Reduced from 100px */
            }

            .service-icon-container img {
                width: 50px;
                /* Reduced from 60px */
                height: 50px;
                /* Reduced from 60px */
            }

            .hero-stats {
                display: flex;
                flex-wrap: nowrap;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                gap: 6px;
                /* Reduced from 8px */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .stat-item {
                flex: 1;
                min-width: 0;
                padding: 6px 3px;
                /* Reduced from 8px */
                text-align: center;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 6px;
                /* Reduced from 8px */
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .stat-number {
                font-size: 1rem;
                /* Reduced from 1.1rem */
                display: block;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .stat-label {
                font-size: 0.6rem;
                display: block;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                margin-top: 3px;
                /* Reduced from 4px */
                letter-spacing: 0.4px;
                /* Reduced from 0.5px */
                line-height: 1.2;
            }

            .trust-badges {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .badge {
                justify-content: center;
                white-space: nowrap;
                overflow: hidden;
                text-align: center;
                text-overflow: ellipsis;
                font-size: 0.8rem;
                /* Reduced from 0.85rem */
                padding: 6px 10px;
                /* Reduced from 8px 12px */
            }

            .pricing-toggle-container {
                margin-bottom: 40px;
                /* Reduced from 60px */
            }

            .footer-grid {
                gap: 40px;
                /* Reduced from 50px */
            }
        }

        @media (max-width: 480px) {
            body {
                overflow-x: hidden;
                width: 100%;
                position: relative;
                padding-top: 70px;
            }

            .container {
                padding: 0 15px;
            }

            h1 {
                font-size: 1.4rem;
                /* Reduced from 1.6rem */
                line-height: 1.3;
                margin-bottom: 12px;
                /* Reduced from 15px */
            }

            h2 {
                font-size: 1.3rem;
                /* Reduced from 1.6rem */
            }

            .phone-cta-large {
                font-size: 1.2rem;
                /* Reduced from 1.3rem */
                padding: 12px 16px;
                /* Reduced from 14px 18px */
                margin-bottom: 15px;
                /* Reduced from 20px */
                width: 100%;
                max-width: 320px;
                /* Reduced from 350px */
                gap: 6px;
                /* Reduced from 8px */
                word-break: keep-all;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 100%;
                box-sizing: border-box;
            }

            /* UPDATED: Further reduce price font on mobile */
            .price-amount {
                font-size: 1.75rem;
                /* Reduced from 2rem */
            }

            .hero-stats {
                gap: 4px;
                /* Reduced from 5px */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .stat-item {
                flex: 0 0 calc(33.333% - 4px);
                /* Reduced from 5px */
                padding: 5px 2px;
                /* Reduced from 6px 3px */
            }

            .stat-number {
                font-size: 0.9rem;
                /* Reduced from 1rem */
            }

            .stat-label {
                font-size: 0.55rem;
                /* Reduced from 0.6rem */
                letter-spacing: 0.3px;
            }

            .hero-subtitle {
                font-size: 0.85rem;
                /* Reduced from 0.9rem */
                margin-bottom: 15px;
                /* Reduced from 20px */
                line-height: 1.5;
            }

            .client-logo {
                width: 160px;
                /* Reduced from 180px */
                height: 90px;
                /* Reduced from 100px */
                margin: 0 20px;
                /* Reduced from 25px */
            }

            .header-container {
                padding: 0 15px;
                height: 70px;
            }

            .mobile-menu {
                padding: 25px;
                /* Reduced from 30px */
                top: 70px;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .mobile-sticky-bar {
                padding: 10px 12px;
                /* Reduced from 12px 15px */
            }

            .mobile-sticky-bar .btn {
                padding: 10px 12px;
                /* Reduced from 12px 15px */
                font-size: 12px;
                /* Reduced from 13px */
            }

            .hero {
                padding: 60px 0 30px;
                /* Reduced from 70px 0 40px */
                margin-top: -70px;
            }

            .rating-stars {
                font-size: 1rem;
                /* Reduced from 1.2rem */
            }

            .rating-text {
                font-size: 0.75rem;
                /* Reduced from 0.8rem */
            }

            .trust-badges {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
                /* Reduced from 8px */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .badge {
                padding: 5px 8px;
                /* Reduced from 6px 10px */
                font-size: 0.7rem;
                /* Reduced from 0.75rem */
            }

            .section-header {
                margin-bottom: 40px;
                /* Reduced from 50px */
            }

            .section-header h2::after {
                bottom: -6px;
                /* Reduced from -8px */
                width: 60px;
                /* Reduced from 70px */
            }
        }

        @media (max-width: 360px) {
            h1 {
                font-size: 1.2rem;
                /* Reduced from 1.4rem */
            }

            .phone-cta-large {
                font-size: 1rem;
                /* Reduced from 1.1rem */
                padding: 10px 14px;
                /* Reduced from 12px 15px */
            }

            .hero-subtitle {
                font-size: 0.8rem;
            }

            .hero-stats {
                gap: 3px;
            }

            .stat-number {
                font-size: 0.8rem;
                /* Reduced from 0.9rem */
            }

            .stat-label {
                font-size: 0.5rem;
                /* Reduced from 0.55rem */
            }

            .trust-badges {
                grid-template-columns: 1fr;
                gap: 5px;
                /* Reduced from 6px */
            }

            .badge {
                font-size: 0.65rem;
                /* Reduced from 0.7rem */
                padding: 4px 6px;
                /* Reduced from 5px 8px */
            }

            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <style>
                input.text, input.title, input[type=email], input[type=password], input[type=tel], input[type=text], select, textarea
 {
    background-color: #fff;
    border: 1px solid #bbb;
    padding: 12px;
    color: #4e4e4e;
}
        /* ===== ENHANCED CSS RESET & VARIABLES ===== */
        :root {
            --primary: #0d2d44;
            --primary-light: #1e4a63;
            --primary-dark: #05141f;
            --secondary: #ffd700;
            --secondary-dark: #daa520;
            --accent: #1e4a63;
            --light-bg: #f8f9fa;
            --dark-text: #1a1a1a;
            --light-text: #666666;
            --white: #ffffff;
            --border: #e1e5eb;
            --shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, #1e4a63 100%);
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            color: var(--dark-text);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: var(--white);
            font-weight: 300;
            padding-top: var(--header-height);
            /* Reduced from 90px */
        }

        .container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            /* Reduced from 40px */
        }

        section {
            padding: 80px 0;
            /* Reduced from 120px */
            position: relative;
        }

        h1 {
            font-size: 3.5rem;
            /* Reduced from 4rem */
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1px;
            background: linear-gradient(to right, #ffffff 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h2 {
            font-size: 2.5rem;
            /* Reduced from 3rem */
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.5px;
            color: var(--primary);
            margin-bottom: 15px;
            /* Added for consistent spacing */
        }

        h3 {
            font-size: 1.75rem;
            /* Reduced from 2rem */
            font-weight: 600;
            line-height: 1.3;
        }

        h4 {
            font-size: 1.25rem;
            /* Reduced from 1.5rem */
            font-weight: 600;
            line-height: 1.4;
        }

        p {
            font-size: 1rem;
            /* Reduced from 1.125rem */
            color: var(--light-text);
            font-weight: 300;
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 32px;
            /* Reduced from 18px 40px */
            border-radius: 10px;
            /* Reduced from 12px */
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            /* Reduced from 1rem */
            gap: 10px;
            /* Reduced from 12px */
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* ===== ENHANCED FIXED HEADER ===== */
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
            transform: translateY(0);
            transition: var(--transition);
            padding: 0;
        }

        .site-header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border-bottom: 2px solid var(--secondary);
        }

        .header-container {
            display: flex;
            flex-wrap: nowrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px 16px;
            padding: 12px 30px;
            /* Reduced from 40px */
            min-height: 80px;
            height: auto;
            /* Reduced from 90px */
            position: relative;
        }

        /* Enhanced Logo Styles */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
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
            /* Reduced from 110px */
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .logo-text {
            font-size: 24px;
            /* Reduced from 28px */
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        /* Enhanced Desktop Navigation */
        .desktop-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
            justify-content: center;
            width: auto;
            order: 2;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 20px;
            /* Reduced from 30px */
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
            /* Reduced from 15px */
            padding: 8px 14px;
            /* Reduced from 10px 16px */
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

        .nav-menu a:hover {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.03);
            border-color: rgba(13, 45, 68, 0.08);
        }

        .nav-menu a:hover::after {
            width: 70%;
        }

        .nav-menu a.active {
            color: var(--primary);
            font-weight: 600;
        }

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

        .mega-list {
            list-style: none;
            margin: 0;
            padding: 6px 0 0;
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
            list-style: none;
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

        /* Enhanced Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            /* Reduced from 20px */
            flex-shrink: 0;
            order: 3;
            margin-left: auto;
        }

        .btn-call {
            background: var(--gradient-secondary);
            color: var(--dark-text);
            padding: 12px 24px;
            /* Reduced from 14px 28px */
            font-weight: 700;
            font-size: 14px;
            /* Reduced from 15px */
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
            min-width: 120px;
            /* Reduced from 140px */
            border-radius: 8px;
            /* Reduced from 10px */
        }

        .btn-call:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 25px rgba(255, 215, 0, 0.4);
        }

        .btn-funding {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 12px 24px;
            /* Reduced from 14px 28px */
            font-weight: 700;
            font-size: 14px;
            /* Reduced from 15px */
            box-shadow: 0 6px 20px rgba(13, 45, 68, 0.3);
            min-width: 140px;
            /* Reduced from 160px */
            border-radius: 8px;
            /* Reduced from 10px */
        }

        .btn-funding:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 25px rgba(13, 45, 68, 0.4);
        }

        /* Enhanced Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            width: 44px;
            /* Reduced from 48px */
            height: 44px;
            /* Reduced from 48px */
            position: relative;
            cursor: pointer;
            z-index: 1002;
            padding: 0;
            background: rgba(13, 45, 68, 0.05);
            border-radius: 10px;
            /* Reduced from 12px */
            order: 4;
            margin-left: auto;
        }

        .hamburger {
            width: 24px;
            /* Reduced from 26px */
            height: 2px;
            background-color: var(--primary);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: var(--transition);
        }

        .hamburger::before,
        .hamburger::after {
            content: '';
            position: absolute;
            width: 24px;
            /* Reduced from 26px */
            height: 2px;
            background-color: var(--primary);
            left: 0;
            transition: var(--transition);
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
            transform: rotate(45deg);
            top: 0;
        }

        .mobile-menu-btn.active .hamburger::after {
            transform: rotate(-45deg);
            bottom: 0;
        }

        /* Enhanced Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: var(--header-height);
            /* Reduced from 90px */
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 30px;
            /* Reduced from 40px */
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
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 30px;
            /* Reduced from 40px */
            padding: 0;
        }

        .mobile-nav li {
            padding: 0;
        }

        .mobile-nav a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 600;
            font-size: 16px;
            /* Reduced from 18px */
            padding: 12px 12px;
            /* Reduced from 18px 0 */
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

        .mobile-submenu {
            list-style: none;
            padding: 0;
            margin: 0;
            border-left: none;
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
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            transition: var(--transition);
        }

        .mobile-submenu a:hover {
            color: var(--primary);
            background: rgba(13, 45, 68, 0.08);
        }

        .mobile-sublist {
            list-style: none;
            margin: 6px 0 0 10px;
            padding-left: 10px;
            border-left: 1px solid rgba(13, 45, 68, 0.12);
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-4px);
            transition: max-height 0.3s ease, opacity 0.25s ease, transform 0.3s ease, margin 0.3s ease;
        }

        .mobile-sublist a {
            font-size: 13px;
            padding: 6px 8px;
            background: rgba(13, 45, 68, 0.03);
        }

        .mobile-nav li.sub-open>.mobile-sublist {
            max-height: 400px;
            opacity: 1;
            transform: translateY(0);
            margin-top: 6px;
        }

        .mobile-nav li.open>.mobile-submenu {
            max-height: 1000px;
            opacity: 1;
            transform: translateY(0);
            padding: 10px 12px 12px;
            margin-top: 6px;
            background: rgba(13, 45, 68, 0.04);
            border-radius: 12px;
            border: 1px solid rgba(13, 45, 68, 0.08);
        }

        .mobile-caret {
            font-size: 0.85rem;
            opacity: 0.6;
            transition: transform 0.3s ease;
        }

        .mobile-submenu .mobile-caret {
            font-size: 0.75rem;
        }

        .mobile-nav li.open>a .mobile-caret {
            transform: rotate(180deg);
        }

        .mobile-nav li.sub-open>a .mobile-caret {
            transform: rotate(180deg);
        }

        .mobile-nav li.open>a {
            background: rgba(13, 45, 68, 0.06);
            border-bottom-color: rgba(13, 45, 68, 0.2);
        }

        .mobile-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* Reduced from 20px */
            padding-top: 20px;
            /* Reduced from 20px */
            border-top: 1px solid rgba(225, 229, 235, 0.5);
        }

        .mobile-actions .btn {
            width: 100%;
            justify-content: center;
            padding: 16px 24px;
            /* Reduced from 18px 28px */
            border-radius: 8px;
            /* Reduced from 10px */
        }

        /* ===== ENHANCED LUXURY HERO SECTION ===== */
        .hero {
            min-height: 85vh;
            /* Reduced from 100vh */
            background:
                linear-gradient(135deg,
                    rgba(13, 45, 68, 0.9) 0%,
                    rgba(30, 74, 99, 0.85) 50%,
                    rgba(5, 20, 31, 0.95) 100%),
                url('https://pipeproof.com/wp-content/uploads/2026/01/Gemini_Generated_Image_j9ppqej9ppqej9pp.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            margin-top: calc(-1 * var(--header-height));
            /* Reduced from -90px */
            padding-top: var(--header-height);
            /* Reduced from 90px */
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 180, 216, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            /* Reduced from 150px */
            background: linear-gradient(to top, var(--white) 0%, transparent 100%);
        }

        .hero-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 85vh;
            /* Reduced from 100vh */
            position: relative;
            z-index: 2;
            padding-top: 20px;
        }

        .hero-content {
            color: var(--white);
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
            /* Reduced from 40px */
            padding-top: 20px;
        }

        .hero h1 {
            margin-bottom: 20px;
            /* Reduced from 30px */
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            /* Reduced from 1.375rem */
            color: rgba(255, 255, 255, 0.9);
            margin: 0 auto 30px;
            /* Reduced from 40px */
            max-width: 700px;
            text-align: center;
            font-weight: 300;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            /* Reduced from 60px */
            margin-bottom: 40px;
            /* Reduced from 50px */
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            position: relative;
        }

        .hero-stats::before {
            content: '';
            position: absolute;
            top: -15px;
            /* Reduced from -20px */
            left: 50%;
            transform: translateX(-50%);
            width: 180px;
            /* Reduced from 200px */
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.5), transparent);
        }

        .stat-item {
            text-align: center;
            position: relative;
        }

        .stat-number {
            display: block;
            font-size: 3rem;
            /* Reduced from 3.5rem */
            font-weight: 800;
            color: var(--secondary);
            line-height: 1;
            text-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
        }

        .stat-label {
            font-size: 0.9rem;
            /* Reduced from 1rem */
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            /* Reduced from 1.5px */
            margin-top: 6px;
            /* Reduced from 8px */
            font-weight: 500;
        }

        .trust-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 30px;
            /* Reduced from 40px */
            justify-content: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            /* Reduced from 10px */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 12px 20px;
            /* Reduced from 14px 24px */
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--white);
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.9rem;
            /* Reduced */
        }

        .badge:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .rating-display {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            margin-bottom: 40px;
            /* Reduced from 50px */
            justify-content: center;
        }

        .rating-stars {
            display: flex;
            gap: 4px;
            font-size: 1.5rem;
            /* Reduced from 1.75rem */
            color: var(--secondary);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .rating-text {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .phone-cta-large {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            font-size: 2.5rem;
            /* Reduced from 3rem */
            font-weight: 800;
            color: var(--dark-text);
            background: var(--gradient-secondary);
            padding: 24px 40px;
            /* Reduced from 30px 50px */
            border-radius: 16px;
            /* Reduced from 20px */
            text-decoration: none;
            box-shadow: 0 15px 40px rgba(255, 215, 0, 0.4);
            transition: var(--transition);
            margin-bottom: 30px;
            /* Reduced from 40px */
            position: relative;
            overflow: hidden;
        }

        .phone-cta-large::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .phone-cta-large:hover::before {
            left: 100%;
        }

        .phone-cta-large:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 20px 50px rgba(255, 215, 0, 0.6);
        }

        /* Enhanced Hero Form */
        .hero-form-container {
            background: var(--white);
            border-radius: 24px;
            /* Reduced from 30px */
            padding: 50px;
            /* Reduced from 60px */
            box-shadow: var(--shadow-hover);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(225, 229, 235, 0.5);
        }

        .hero-form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-secondary);
        }

        .hero-form-container::after {
            content: '';
            position: absolute;
            top: 15px;
            /* Reduced from 20px */
            left: 15px;
            /* Reduced from 20px */
            right: 15px;
            /* Reduced from 20px */
            bottom: 15px;
            /* Reduced from 20px */
            border: 1px solid rgba(225, 229, 235, 0.3);
            border-radius: 16px;
            /* Reduced from 20px */
            pointer-events: none;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            /* Reduced from 40px */
            position: relative;
        }

        .form-header h3 {
            color: var(--primary);
            margin-bottom: 10px;
            /* Reduced from 12px */
        }

        .form-header p {
            color: var(--light-text);
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .form-group {
            margin-bottom: 25px;
            /* Reduced from 30px */
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            /* Reduced from 10px */
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
            /* Reduced from 1rem */
        }

        .form-control {
            width: 100%;
            padding: 20px 20px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 0.95rem;
            /* Reduced from 1rem */
            transition: var(--transition);
            background-color: var(--white);
            color: var(--dark-text);
            font-weight: 300;
            box-shadow: 0 10px 24px rgba(13, 45, 68, 0.06);
        }

        .form-control::placeholder {
            color: var(--light-text);
            opacity: 0.8;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 45, 68, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: var(--gradient-primary);
            color: var(--white);
            padding: 20px;
            /* Reduced from 22px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            font-weight: 700;
            border-radius: 10px;
            /* Reduced from 12px */
            margin-top: 10px;
            box-shadow: 0 6px 20px rgba(13, 45, 68, 0.3);
            border: none;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(13, 45, 68, 0.4);
        }

        /* ===== ENHANCED CLIENTS SHOWCASE ===== */
        .clients-showcase {
            background-color: var(--light-bg);
            padding: 80px 0;
            /* Reduced from 100px */
            position: relative;
            overflow: hidden;
        }

        .clients-showcase::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--border) 50%, transparent 100%);
        }

        .clients-showcase::after {
            content: '';
            position: absolute;
            top: -80px;
            /* Reduced from -100px */
            left: -80px;
            /* Reduced from -100px */
            width: 250px;
            /* Reduced from 300px */
            height: 250px;
            /* Reduced from 300px */
            background: radial-gradient(circle, rgba(255, 215, 0, 0.05) 0%, transparent 70%);
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            /* Reduced from 80px */
            position: relative;
        }

        .section-header h2 {
            color: var(--primary);
            margin-bottom: 15px;
            /* Reduced from 20px */
            position: relative;
            display: inline-block;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            /* Reduced from -10px */
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            /* Reduced from 80px */
            height: 3px;
            background: var(--gradient-secondary);
            border-radius: 2px;
        }

        .section-header p {
            color: var(--light-text);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
        }

        .client-slider {
            display: flex;
            overflow: hidden;
            position: relative;
            padding: 25px 0;
            /* Reduced from 30px */
        }

        .client-track {
            display: flex;
            animation: slide 30s linear infinite;
            gap: 50px;
            /* Reduced from 60px */
        }

        .client-logo {
            flex: 0 0 auto;
            width: 200px;
            /* Reduced from 220px */
            height: 110px;
            /* Reduced from 120px */
            background: var(--white);
            border-radius: 14px;
            /* Reduced from 16px */
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            padding: 20px;
            /* Reduced from 25px */
            overflow: hidden;
            position: relative;
        }

        .client-logo::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: var(--gradient-primary);
            border-radius: 16px;
            /* Reduced from 18px */
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .client-logo:hover::before {
            opacity: 1;
        }

        .client-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: var(--transition);
        }

        .client-logo:hover {
            transform: translateY(-8px) scale(1.05);
            /* Reduced from -10px */
            box-shadow: var(--shadow-hover);
        }

        .client-logo:hover img {
            filter: grayscale(0);
            opacity: 1;
        }

        @keyframes slide {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* ===== ENHANCED PREMIUM PRICING ===== */
        .pricing-section {
            background: var(--light-bg);
            position: relative;
        }

        .pricing-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--border) 50%, transparent 100%);
        }

        .pricing-toggle-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 60px;
            /* Reduced from 80px */
        }

        .toggle-label {
            font-weight: 600;
            color: var(--light-text);
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .toggle-switch {
            position: relative;
            width: 90px;
            /* Reduced from 100px */
            height: 45px;
            /* Reduced from 50px */
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border);
            transition: var(--transition);
            border-radius: 50px;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 35px;
            /* Reduced from 38px */
            width: 35px;
            /* Reduced from 38px */
            left: 5px;
            /* Reduced from 6px */
            bottom: 5px;
            /* Reduced from 6px */
            background-color: var(--white);
            transition: var(--transition);
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        input:checked+.toggle-slider {
            background: var(--gradient-primary);
        }

        input:checked+.toggle-slider:before {
            transform: translateX(45px);
            /* Reduced from 50px */
        }

        /* UPDATED: Pricing grid for desktop - 4 cards in one row */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            /* Reduced from 30px */
            perspective: 1000px;
        }

        /* UPDATED: Reduced price font size */
        .price-amount {
            font-size: 2.25rem;
            /* Reduced from 2.5rem */
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
        }

        .price-period {
            font-size: 1rem;
            /* Reduced from 1.125rem */
            color: var(--light-text);
            font-weight: 500;
        }

        .pricing-card {
            background: var(--white);
            border-radius: 22px;
            /* Reduced from 25px */
            padding: 40px 25px;
            /* Reduced from 50px 30px */
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 2px solid var(--border);
            transform-style: preserve-3d;
        }

        .pricing-card:hover {
            transform: translateY(-15px) rotateX(5deg);
            /* Reduced from -20px */
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .pricing-card.featured {
            border: 3px solid var(--secondary);
            transform: scale(1.05);
            box-shadow: 0 20px 50px rgba(255, 215, 0, 0.2);
        }

        .pricing-card.featured:hover {
            transform: translateY(-15px) scale(1.05) rotateX(5deg);
            /* Reduced from -20px */
        }

        .card-badge {
            position: absolute;
            top: 20px;
            /* Reduced from 25px */
            right: -35px;
            background: var(--gradient-secondary);
            color: var(--dark-text);
            padding: 8px 45px;
            /* Reduced from 10px 50px */
            font-weight: 700;
            font-size: 0.875rem;
            /* Reduced from 0.9375rem */
            transform: rotate(45deg);
            transform-origin: center;
            letter-spacing: 1px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            /* Reduced from 20px */
            margin-bottom: 25px;
            /* Reduced from 30px */
        }

        .card-icon {
            width: 70px;
            /* Reduced from 80px */
            height: 70px;
            /* Reduced from 80px */
            border-radius: 18px;
            /* Reduced from 20px */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            /* Reduced from 36px */
            color: var(--white);
            flex-shrink: 0;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-icon.silver {
            background: var(--gradient-primary);
        }

        .card-icon.gold {
            background: var(--gradient-secondary);
        }

        .card-icon.platinum {
            background: var(--gradient-accent);
        }

        .card-icon.enterprise {
            background: var(--gradient-primary);
        }

        .card-title {
            font-size: 1.5rem;
            /* Reduced from 1.75rem */
            color: var(--primary);
            margin-bottom: 5px;
            /* Reduced from 6px */
        }

        .card-subtitle {
            color: var(--light-text);
            font-size: 0.95rem;
            /* Reduced from 1rem */
        }

        .card-price {
            margin-bottom: 35px;
            /* Reduced from 40px */
        }

        .card-features {
            list-style: none;
            padding-left: 0;
            margin: 35px 0;
            /* Reduced from 40px */
        }

        .card-features li {
            padding: 12px 0;
            /* Reduced from 14px */
            border-bottom: 1px solid rgba(225, 229, 235, 0.5);
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            transition: var(--transition);
        }

        .card-features li:hover {
            padding-left: 8px;
            /* Reduced from 10px */
        }

        .feature-icon {
            color: var(--secondary);
            font-size: 1.375rem;
            /* Reduced from 1.5rem */
            font-weight: 700;
            min-width: 22px;
            /* Reduced from 24px */
        }

        .card-cta {
            width: 100%;
            background: var(--gradient-primary);
            color: var(--white);
            font-weight: 700;
            padding: 18px;
            /* Reduced from 20px */
            border-radius: 12px;
            /* Reduced from 14px */
            font-size: 1.05rem;
            /* Reduced from 1.125rem */
            border: none;
        }

        .card-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13, 45, 68, 0.4);
        }

        /* ===== ENHANCED SERVICES GRID ===== */
        .services-section {
            background-color: var(--light-bg);
            position: relative;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            /* Reduced from 350px */
            gap: 30px;
            /* Reduced from 40px */
        }

        .service-card {
            background: var(--white);
            border-radius: 22px;
            /* Reduced from 25px */
            padding: 40px 30px;
            /* Reduced from 50px 40px */
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-secondary);
            transform: translateY(-100%);
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-12px);
            /* Reduced from -15px */
            box-shadow: var(--shadow-hover);
        }

        .service-card:hover::before {
            transform: translateY(0);
        }

        .service-icon-container {
            width: 100px;
            /* Reduced from 120px */
            height: 100px;
            /* Reduced from 120px */
            margin: 0 auto 25px;
            /* Reduced from 30px */
            background: var(--gradient-primary);
            border-radius: 22px;
            /* Reduced from 25px */
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(13, 45, 68, 0.2);
        }

        .service-icon-container img {
            width: 60px;
            /* Reduced from 70px */
            height: 60px;
            /* Reduced from 70px */
            object-fit: contain;
            filter: brightness(0) invert(1);
            transition: var(--transition);
        }

        .service-card:hover .service-icon-container {
            transform: rotateY(180deg) scale(1.1);
            background: var(--gradient-secondary);
        }

        .service-card:hover .service-icon-container img {
            transform: rotateY(-180deg);
        }

        .service-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
            /* Reduced from 20px */
            font-size: 1.5rem;
            /* Reduced from 1.75rem */
        }

        .service-card p {
            font-size: 1rem;
            /* Reduced from 1.125rem */
            line-height: 1.7;
        }

        /* ===== ENHANCED PREMIUM TESTIMONIALS ===== */
        .testimonials-section {
            background: var(--light-bg);
            position: relative;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            /* Reduced from 380px */
            gap: 30px;
            /* Reduced from 40px */
        }

        .testimonial-card {
            background: var(--white);
            border-radius: 22px;
            /* Reduced from 25px */
            padding: 40px;
            /* Reduced from 50px */
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            border: 2px solid var(--border);
        }

        .testimonial-card:hover {
            transform: translateY(-12px);
            /* Reduced from -15px */
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .testimonial-card::before {
            content: "❝";
            position: absolute;
            top: 20px;
            /* Reduced from 25px */
            right: 20px;
            /* Reduced from 25px */
            font-size: 70px;
            /* Reduced from 80px */
            color: rgba(13, 45, 68, 0.08);
            line-height: 1;
            font-family: serif;
        }

        .testimonial-content {
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            font-style: italic;
            color: var(--dark-text);
            margin-bottom: 30px;
            /* Reduced from 40px */
            line-height: 1.6;
            position: relative;
            z-index: 1;
            font-weight: 300;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
            /* Reduced from 20px */
        }

        .author-avatar {
            width: 70px;
            /* Reduced from 80px */
            height: 70px;
            /* Reduced from 80px */
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 4px solid var(--white);
            box-shadow: var(--shadow);
        }

        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            color: var(--primary);
            margin-bottom: 5px;
            /* Reduced from 6px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
        }

        .author-info p {
            color: var(--light-text);
            font-size: 0.95rem;
            /* Reduced from 1rem */
        }

        /* ===== ENHANCED FINAL CTA ===== */
        .cta-section {
            background: var(--gradient-primary);
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 180, 216, 0.1) 0%, transparent 50%);
        }

        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
        }

        .cta-content h2 {
            color: var(--white);
            margin-bottom: 20px;
            /* Reduced from 30px */
        }

        .cta-content p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.25rem;
            /* Reduced from 1.375rem */
            margin-bottom: 50px;
            /* Reduced from 60px */
            font-weight: 300;
        }

        .cta-buttons {
            display: flex;
            gap: 25px;
            /* Reduced from 30px */
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
            /* Reduced from 50px */
        }

        .btn-cta-primary {
            background: var(--gradient-secondary);
            color: var(--dark-text);
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            padding: 20px 40px;
            /* Reduced from 24px 48px */
            border-radius: 12px;
            /* Reduced from 14px */
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.4);
            min-width: 280px;
            /* Reduced from 300px */
        }

        .btn-cta-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.6);
        }

        .btn-cta-secondary {
            background: var(--accent);
            color: var(--white);
            border: 3px solid rgba(255, 255, 255, 0.3);
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            padding: 20px 40px;
            /* Reduced from 24px 48px */
            border-radius: 12px;
            /* Reduced from 14px */
            font-weight: 700;
            min-width: 280px;
            /* Reduced from 300px */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .btn-cta-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-5px);
        }

        /* ===== ENHANCED PREMIUM FOOTER ===== */
        .site-footer {
            background-color: var(--primary-dark);
            color: rgba(255, 255, 255, 0.8);
            padding: 80px 0 40px;
            /* Reduced from 100px 0 50px */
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
            /* Reduced from 280px */
            gap: 50px;
            /* Reduced from 60px */
            margin-bottom: 60px;
            /* Reduced from 80px */
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 25px;
            /* Reduced from 30px */
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
            text-decoration: none;
        }

        .footer-logo-img {
            height: auto !important;
            /* Reduced from 50px */
            filter: brightness(0) invert(1);
            max-width: 45% !important;
        }

        .footer-logo-text {
            font-size: 24px;
            /* Reduced from 28px */
            font-weight: 800;
            color: var(--white);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .footer-links h4 {
            color: var(--white);
            margin-bottom: 25px;
            /* Reduced from 30px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            position: relative;
            display: inline-block;
        }

        .footer-links h4::after {
            content: '';
            position: absolute;
            bottom: -6px;
            /* Reduced from -8px */
            left: 0;
            width: 35px;
            /* Reduced from 40px */
            height: 2px;
            background: var(--secondary);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
            /* Reduced from 15px */
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            /* Reduced from 10px */
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .footer-links a:hover {
            color: var(--secondary);
            transform: translateX(6px);
            /* Reduced from 8px */
        }

        .footer-contact h4 {
            color: var(--white);
            margin-bottom: 25px;
            /* Reduced from 30px */
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            position: relative;
            display: inline-block;
        }

        .footer-contact h4::after {
            content: '';
            position: absolute;
            bottom: -6px;
            /* Reduced from -8px */
            left: 0;
            width: 35px;
            /* Reduced from 40px */
            height: 2px;
            background: var(--secondary);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 18px;
            /* Reduced from 20px */
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            /* Reduced from 15px */
        }

        .contact-icon {
            width: 45px;
            /* Reduced from 50px */
            height: 45px;
            /* Reduced from 50px */
            background: rgba(255, 215, 0, 0.1);
            border-radius: 10px;
            /* Reduced from 12px */
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            font-size: 1.375rem;
            /* Reduced from 1.5rem */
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
            /* Reduced from 1.125rem */
        }

        .contact-text a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            /* Reduced from 1.125rem */
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            /* Reduced from 50px */
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.875rem;
            /* Reduced from 0.9375rem */
        }

        /* Form Popup */
        .form-popup {
            position: fixed;
            top: 30px;
            /* Reduced from 40px */
            right: 30px;
            /* Reduced from 40px */
            background: var(--gradient-accent);
            color: #ffffff;
            padding: 20px 25px;
            /* Reduced from 24px 30px */
            border-radius: 14px;
            /* Reduced from 16px */
            box-shadow: 0 15px 40px rgba(0, 180, 216, 0.4);
            z-index: 9999;
            opacity: 0;
            transform: translateY(-30px);
            pointer-events: none;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-width: 380px;
            /* Reduced from 400px */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .form-popup.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .form-popup-content strong {
            font-size: 1.125rem;
            /* Reduced from 1.25rem */
            display: block;
            margin-bottom: 6px;
            /* Reduced from 8px */
        }

        .form-popup-content p {
            font-size: 0.95rem;
            /* Reduced from 1rem */
            color: rgba(255, 255, 255, 0.95);
            margin: 0;
            line-height: 1.6;
        }

        /* Mobile Sticky Bottom Bar */
        .mobile-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 12px 15px;
            /* Reduced from 15px 20px */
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
            /* Reduced from 14px 18px */
            font-size: 14px;
            /* Reduced from 15px */
            font-weight: 700;
            min-width: auto;
            margin: 0 5px;
            border-radius: 8px;
            /* Reduced from 10px */
        }

        .mobile-sticky-bar-note {
            flex-basis: 100%;
            text-align: center;
            font-size: 0.75rem;
            color: var(--light-text);
            font-weight: 500;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .container {
                max-width: 1140px;
                padding: 0 25px;
                /* Reduced from 30px */
            }

            h1 {
                font-size: 3rem;
                /* Reduced from 3.5rem */
            }

            h2 {
                font-size: 2.25rem;
                /* Reduced from 2.75rem */
            }

            .nav-menu {
                gap: 20px;
                /* Reduced from 25px */
            }

            /* UPDATED: Adjust pricing grid for medium desktop */
            .pricing-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
                /* Reduced from 30px */
            }

            .pricing-card.featured {
                transform: none;
            }

            .hero-stats {
                gap: 30px;
                /* Reduced from 40px */
            }
        }

        @media (max-width: 1100px) {
            .nav-menu a {
                font-size: 13px;
                /* Reduced from 14px */
                padding: 8px 12px;
                /* Reduced from 10px 14px */
            }

            .btn-call,
            .btn-funding {
                padding: 10px 20px;
                /* Reduced from 12px 24px */
                font-size: 13px;
                /* Reduced from 14px */
                min-width: 110px;
                /* Reduced from 130px */
            }
        }

        @media (max-width: 992px) {

            .desktop-nav,
            .header-actions {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero {
                min-height: auto;
                padding: 60px 0 40px;
                /* Reduced from 80px 0 50px */
                display: flex;
                align-items: flex-start;
                margin-top: calc(-1 * var(--header-height));
                padding-top: var(--header-height);
            }

            .hero-container {
                min-height: auto;
                padding: 20px 0;
                /* Reduced from 30px */
            }

            .hero-content {
                padding-top: 25px;
            }

            h1 {
                font-size: 2.25rem;
                /* Reduced from 2.5rem */
                line-height: 1.2;
                margin-bottom: 20px;
                /* Reduced from 25px */
            }

            h2 {
                font-size: 1.75rem;
                /* Reduced from 2rem */
            }

            h3 {
                font-size: 1.5rem;
                /* Reduced from 1.75rem */
            }

            p {
                font-size: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                /* Reduced from 1.125rem */
                margin-bottom: 25px;
                /* Reduced from 30px */
            }

            .header-container {
                padding: 0 25px;
                /* Reduced from 30px */
                min-height: 80px;
                height: 80px;
            }

            .mobile-menu {
                top: var(--header-height);
            }

            .mobile-sticky-bar {
                display: flex;
            }

            section {
                padding: 60px 0;
                /* Reduced from 80px */
            }

            .container {
                padding: 0 20px;
                /* Reduced from 25px */
            }

            /* UPDATED: Stack pricing cards on tablet */
            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 450px;
                /* Reduced from 500px */
                margin: 0 auto;
            }

            .pricing-card.featured {
                transform: none;
            }

            .hero-stats {
                gap: 20px;
                /* Reduced from 30px */
                margin-bottom: 25px;
                /* Reduced from 30px */
            }

            .stat-item {
                flex: 1;
                min-width: 0;
            }

            .stat-number {
                font-size: 1.75rem;
                /* Reduced from 2rem */
            }

            .stat-label {
                font-size: 0.8rem;
                /* Reduced from 0.875rem */
            }

            .trust-badges {
                gap: 8px;
                /* Reduced from 10px */
                margin-bottom: 20px;
                /* Reduced from 25px */
            }

            .badge {
                padding: 8px 14px;
                /* Reduced from 10px 16px */
                font-size: 0.85rem;
                /* Reduced from 0.9rem */
            }

            .rating-display {
                flex-direction: column;
                gap: 8px;
                /* Reduced from 10px */
                margin-bottom: 25px;
                /* Reduced from 30px */
            }

            .rating-text {
                font-size: 0.95rem;
                /* Reduced from 1rem */
            }

            .phone-cta-large {
                font-size: 1.75rem;
                /* Reduced from 2rem */
                padding: 16px 25px;
                /* Reduced from 20px 30px */
                margin-bottom: 20px;
                /* Reduced from 25px */
                width: 100%;
                max-width: 380px;
                /* Reduced from 400px */
            }

            .section-header {
                margin-bottom: 50px;
                /* Reduced from 60px */
            }

            .services-grid {
                gap: 25px;
                /* Reduced from 30px */
            }

            .testimonials-grid {
                gap: 25px;
                /* Reduced from 30px */
            }
        }

        @media (max-width: 992px) {
            .mobile-sticky-bar {
                display: flex !important;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: var(--header-height);
            }

            section {
                padding: 50px 0;
                /* Reduced from 70px */
            }

            h1 {
                font-size: 1.9rem;
                /* Reduced from 2.2rem */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            h2 {
                font-size: 1.5rem;
                /* Reduced from 1.8rem */
                margin-bottom: 12px;
                /* Reduced from 15px */
            }

            h3 {
                font-size: 1.25rem;
                /* Reduced from 1.5rem */
            }

            .header-container {
                padding: 0 20px;
                /* Reduced from 25px */
            }

            .hero-form-container {
                padding: 30px 25px;
                /* Reduced from 40px 30px */
            }

            .pricing-card.featured {
                transform: none;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 15px;
                /* Reduced from 20px */
            }

            .btn-cta-primary,
            .btn-cta-secondary {
                width: 100%;
                max-width: 320px;
                /* Reduced from 350px */
                min-width: auto;
            }

            .phone-cta-large {
                font-size: 1.5rem;
                /* Reduced from 1.8rem */
                padding: 14px 20px;
                /* Reduced from 18px 25px */
            }

            .service-icon-container {
                width: 90px;
                /* Reduced from 100px */
                height: 90px;
                /* Reduced from 100px */
            }

            .service-icon-container img {
                width: 50px;
                /* Reduced from 60px */
                height: 50px;
                /* Reduced from 60px */
            }

            .hero-stats {
                display: flex;
                flex-wrap: nowrap;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                gap: 6px;
                /* Reduced from 8px */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .stat-item {
                flex: 1;
                min-width: 0;
                padding: 6px 3px;
                /* Reduced from 8px */
                text-align: center;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 6px;
                /* Reduced from 8px */
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .stat-number {
                font-size: 1rem;
                /* Reduced from 1.1rem */
                display: block;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .stat-label {
                font-size: 0.6rem;
                display: block;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                margin-top: 3px;
                /* Reduced from 4px */
                letter-spacing: 0.4px;
                /* Reduced from 0.5px */
                line-height: 1.2;
            }

            .trust-badges {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .badge {
                justify-content: center;
                white-space: nowrap;
                overflow: hidden;
                text-align: center;
                text-overflow: ellipsis;
                font-size: 0.8rem;
                /* Reduced from 0.85rem */
                padding: 6px 10px;
                /* Reduced from 8px 12px */
            }

            .pricing-toggle-container {
                margin-bottom: 40px;
                /* Reduced from 60px */
            }

            .footer-grid {
                gap: 40px;
                /* Reduced from 50px */
            }
        }

        @media (max-width: 480px) {
            body {
                overflow-x: hidden;
                width: 100%;
                position: relative;
                padding-top: 70px;
            }

            .container {
                padding: 0 15px;
            }

            h1 {
                font-size: 1.4rem;
                /* Reduced from 1.6rem */
                line-height: 1.3;
                margin-bottom: 12px;
                /* Reduced from 15px */
            }

            h2 {
                font-size: 1.3rem;
                /* Reduced from 1.6rem */
            }

            .phone-cta-large {
                font-size: 1.2rem;
                /* Reduced from 1.3rem */
                padding: 12px 16px;
                /* Reduced from 14px 18px */
                margin-bottom: 15px;
                /* Reduced from 20px */
                width: 100%;
                max-width: 320px;
                /* Reduced from 350px */
                gap: 6px;
                /* Reduced from 8px */
                word-break: keep-all;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 100%;
                box-sizing: border-box;
            }

            /* UPDATED: Further reduce price font on mobile */
            .price-amount {
                font-size: 1.75rem;
                /* Reduced from 2rem */
            }

            .hero-stats {
                gap: 4px;
                /* Reduced from 5px */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .stat-item {
                flex: 0 0 calc(33.333% - 4px);
                /* Reduced from 5px */
                padding: 5px 2px;
                /* Reduced from 6px 3px */
            }

            .stat-number {
                font-size: 0.9rem;
                /* Reduced from 1rem */
            }

            .stat-label {
                font-size: 0.55rem;
                /* Reduced from 0.6rem */
                letter-spacing: 0.3px;
            }

            .hero-subtitle {
                font-size: 0.85rem;
                /* Reduced from 0.9rem */
                margin-bottom: 15px;
                /* Reduced from 20px */
                line-height: 1.5;
            }

            .client-logo {
                width: 160px;
                /* Reduced from 180px */
                height: 90px;
                /* Reduced from 100px */
                margin: 0 20px;
                /* Reduced from 25px */
            }

            .header-container {
                padding: 0 15px;
                height: 70px;
            }

            .mobile-menu {
                padding: 25px;
                /* Reduced from 30px */
                top: 70px;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .mobile-sticky-bar {
                padding: 10px 12px;
                /* Reduced from 12px 15px */
            }

            .mobile-sticky-bar .btn {
                padding: 10px 12px;
                /* Reduced from 12px 15px */
                font-size: 12px;
                /* Reduced from 13px */
            }

            .hero {
                padding: 60px 0 30px;
                /* Reduced from 70px 0 40px */
                margin-top: -70px;
            }

            .rating-stars {
                font-size: 1rem;
                /* Reduced from 1.2rem */
            }

            .rating-text {
                font-size: 0.75rem;
                /* Reduced from 0.8rem */
            }

            .trust-badges {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
                /* Reduced from 8px */
                margin-bottom: 15px;
                /* Reduced from 20px */
            }

            .badge {
                padding: 5px 8px;
                /* Reduced from 6px 10px */
                font-size: 0.7rem;
                /* Reduced from 0.75rem */
            }

            .section-header {
                margin-bottom: 40px;
                /* Reduced from 50px */
            }

            .section-header h2::after {
                bottom: -6px;
                /* Reduced from -8px */
                width: 60px;
                /* Reduced from 70px */
            }
        }

        @media (max-width: 360px) {
            h1 {
                font-size: 1.2rem;
                /* Reduced from 1.4rem */
            }

            .phone-cta-large {
                font-size: 1rem;
                /* Reduced from 1.1rem */
                padding: 10px 14px;
                /* Reduced from 12px 15px */
            }

            .hero-subtitle {
                font-size: 0.8rem;
            }

            .hero-stats {
                gap: 3px;
            }

            .stat-number {
                font-size: 0.8rem;
                /* Reduced from 0.9rem */
            }

            .stat-label {
                font-size: 0.5rem;
                /* Reduced from 0.55rem */
            }

            .trust-badges {
                grid-template-columns: 1fr;
                gap: 5px;
                /* Reduced from 6px */
            }

            .badge {
                font-size: 0.65rem;
                /* Reduced from 0.7rem */
                padding: 4px 6px;
                /* Reduced from 5px 8px */
            }

            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>


    <?php include get_template_directory() . '/IRIS/header-general.php'; ?>

    <!-- HERO -->
    <section class="service-hero" id="hero">
        <div class="service-hero-container container">
            <div class="service-hero-content">
                <h1>Emergency Winching Service</h1>
                <p class="service-hero-subtitle">Stuck in snow, mud, ditch, soft shoulder, or off road? We dispatch a recovery operator fast and get your vehicle back on solid ground.</p>

                <div class="service-trust-badges">
                    <span class="service-badge"><i class="fas fa-bolt"></i> Fast Dispatch Coordination</span>
                    <span class="service-badge"><i class="fas fa-clock"></i> 24 7 Emergency Response</span>
                    <span class="service-badge"><i class="fas fa-shield"></i> Damage Aware Recovery Methods</span>
                    <span class="service-badge"><i class="fas fa-network-wired"></i> Local Operator Network</span>
                </div>

                <a href="tel:+18884807473" class="service-phone-cta">
                    <i class="fas fa-phone-alt"></i>
                    (888) 480-7473
                </a>
                <p class="phone-subtext">Call a Coordinator Now. Tell us where you are and what you are stuck in.</p>

                <a href="#winchQuoteForm" class="btn service-cta-btn">
                    <i class="fas fa-file-signature"></i>
                    Get Fast Quote
                </a>

                <p class="service-hero-subtitle">If your vehicle is stuck and blocking a roadway, trapped in a ditch, or buried in snow, waiting makes it worse. Winching is often the fastest way to restore mobility without requiring a full tow. When you call, a coordinator confirms your location, vehicle type, and the recovery angle required, then routes the job to the right operator with the right equipment. We prioritize urgency, safety, and controlled recovery to reduce additional damage.</p>
            </div>

        </div>
    </section>

    <!-- EMERGENCY WINCHING SCENARIOS -->
    <section class="content-section alternate">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-triangle-exclamation"></i> Emergency Winching, What We Handle</h2>
                <p>Common winch out scenarios and urgency factors. If any urgent condition applies, call now: (888) 480-7473.</p>
            </div>

            <div class="list-grid">
                <div class="list-card centered">
                    <h4><i class="fas fa-car-crash"></i> Common Winch Out Scenarios</h4>
                    <ul class="bullet-list">
                        <li>Vehicle slid into a ditch</li>
                        <li>Snowbank or drift immobilization</li>
                        <li>Mud or soft ground sink</li>
                        <li>Shoulder drop off or stuck on gravel edge</li>
                        <li>Driveway or parking lot stuck</li>
                        <li>Ice loss of traction, cannot climb grade</li>
                        <li>Off road trail recovery</li>
                        <li>Vehicle is angled and cannot self correct</li>
                    </ul>
                </div>

                <div class="list-card">
                    <h4><i class="fas fa-exclamation-triangle"></i> Situations That Raise Urgency</h4>
                    <ul class="bullet-list">
                        <li>You are in a live lane or partial lane</li>
                        <li>Low visibility, night, heavy snow, or fog</li>
                        <li>You are on a bridge, ramp, or high speed road</li>
                        <li>You are blocking a driveway or entrance</li>
                        <li>You have a child, senior, or medical risk in the car</li>
                        <li>Your vehicle is leaking fluids or at risk of rollover</li>
                    </ul>
                </div>
            </div>

            <div class="text-center" style="margin-top: 30px;">
                <p><strong>If any of these apply, call now: (888) 480-7473.</strong></p>
            </div>
        </div>
    </section>

    <!-- DISPATCH PROCESS -->
    <section class="process-steps">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-list-ol"></i> How the Emergency Winching Dispatch Works</h2>
                <p>We optimize for speed and safety without overcomplicating the call.</p>
            </div>

            <div class="steps-container">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4><i class="fas fa-phone"></i> Call and confirm the essentials (60 seconds)</h4>
                        <p>Exact location, vehicle type, what you are stuck in, safety to approach, passengers, and any risks.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4><i class="fas fa-sliders-h"></i> We select the right recovery setup</h4>
                        <p>Proper truck type, winch capacity, controlled pull direction, and roadside safety requirements.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4><i class="fas fa-truck"></i> Operator arrives and performs controlled recovery</h4>
                        <p>Confirm pull line and attach points, stabilize angles, winch slowly, and return the vehicle to safe surface.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4><i class="fas fa-route"></i> Next step decision in real time</h4>
                        <p>If it drives safely, you continue. If it needs towing or roadside help, we coordinate immediately.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-star"></i> Why People Choose Our Winching Coordination</h2>
                <p>We optimize for speed, safety, and outcome.</p>
            </div>

            <div class="why-list">
                <div class="why-item">
                    <div class="icon"><i class="fas fa-bolt"></i></div>
                    <div>
                        <h4>Call first coordination</h4>
                        <p>Faster than form chains in emergencies.</p>
                    </div>
                </div>
                <div class="why-item">
                    <div class="icon"><i class="fas fa-route"></i></div>
                    <div>
                        <h4>Right operator routing</h4>
                        <p>Fewer cancellations and delays.</p>
                    </div>
                </div>
                <div class="why-item">
                    <div class="icon"><i class="fas fa-traffic-light"></i></div>
                    <div>
                        <h4>Traffic aware recovery</h4>
                        <p>Safer approach planning for roadside situations.</p>
                    </div>
                </div>
                <div class="why-item">
                    <div class="icon"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <h4>Damage aware pull strategy</h4>
                        <p>Controlled recovery reduces secondary issues.</p>
                    </div>
                </div>
                <div class="why-item">
                    <div class="icon"><i class="fas fa-comments"></i></div>
                    <div>
                        <h4>Clear expectation setting</h4>
                        <p>You know what is happening and what comes next.</p>
                    </div>
                </div>
            </div>

            <div class="text-center" style="margin-top: 30px;">
                <p><strong>What you get when you call:</strong> Immediate human dispatch, ETA coordination, guidance while waiting, and one point of contact until recovery is complete.</p>
                <p><strong>Emergency line:</strong> (888) 480-7473</p>
            </div>
        </div>
    </section>

    <!-- WINCHING VS TOWING -->
    <section class="content-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-balance-scale"></i> Winching vs Towing, When Each Applies</h2>
                <p>If you are not sure, call. We will triage quickly: (888) 480-7473.</p>
            </div>

            <div class="comparison-grid">
                <div class="comparison-card">
                    <h3><i class="fas fa-anchor"></i> Winching is ideal when</h3>
                    <ul class="bullet-list">
                        <li>Vehicle is stuck off the driving surface</li>
                        <li>Traction is lost and cannot self recover</li>
                        <li>You need repositioning to roadway or stable ground</li>
                        <li>The vehicle is drivable once freed</li>
                    </ul>
                </div>

                <div class="comparison-card">
                    <h3><i class="fas fa-truck-loading"></i> Towing is required when</h3>
                    <ul class="bullet-list">
                        <li>Mechanical failure prevents driving</li>
                        <li>Collision damage makes vehicle unsafe</li>
                        <li>Steering, suspension, or tires are compromised</li>
                        <li>Fluids are leaking or overheating is present</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING GUIDANCE -->
    <section class="content-section alternate">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-receipt"></i> Pricing Guidance and What Affects Cost</h2>
                <p>We do not quote blindly because recovery variables matter. Call and we price based on real conditions.</p>
            </div>

            <div class="list-card" style="max-width: 900px; margin: 0 auto;">
                <ul class="bullet-list">
                    <li>Distance and location difficulty (highway, rural, tight access)</li>
                    <li>Vehicle weight and type</li>
                    <li>Depth of ditch, slope angle, traction condition</li>
                    <li>Need for additional stabilization or repositioning</li>
                    <li>Time of day and weather conditions</li>
                    <li>Safety requirements for roadside operations</li>
                </ul>
                <p style="margin-top: 16px;"><strong>Fastest path:</strong> Call and we price based on real conditions.</p>
            </div>
        </div>
    </section>

    <!-- SAFETY INSTRUCTIONS -->
    <section class="content-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-shield-check"></i> Safety Instructions While You Wait</h2>
                <p>If you are in a dangerous position, call now: (888) 480-7473.</p>
            </div>

            <div class="list-card" style="max-width: 900px; margin: 0 auto;">
                <ul class="bullet-list">
                    <li>Turn on hazards immediately</li>
                    <li>Stay inside the vehicle if it is safer than standing roadside</li>
                    <li>If you must exit, move far from traffic and remain visible</li>
                    <li>Do not attempt risky self recovery with straps in live lanes</li>
                    <li>Share your exact pinned location with the coordinator if possible</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-question-circle"></i> FAQs: Emergency Winching</h2>
                <p>Common questions about emergency winching coordination.</p>
            </div>

            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        How fast can someone get here?
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>It depends on your exact location and conditions. Calling is the fastest way to confirm an ETA and dispatch availability.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Can you winch a vehicle out without damage?
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Controlled winching reduces risk, but every recovery depends on angle, traction, and vehicle condition. We prioritize damage aware recovery methods.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        Do you winch on highways?
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Often yes, but safety conditions matter. Some recoveries require law enforcement presence or traffic control depending on location.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        If I need towing after winching, can you handle it?
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. If the vehicle is not drivable after recovery, we coordinate the next step immediately.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICE FORM -->
    <section class="service-cta-form" id="quote">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h3><i class="fas fa-file-signature"></i> Get a Fast Quote (If You Cannot Call)</h3>
                    <p>Calling is fastest for emergencies. Use this form if you cannot call right now.</p>
                </div>

                <form id="winchQuoteForm" class="inspection-form" method="post" enctype="multipart/form-data"
                    action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="submit_prg_request">
                    <input type="hidden" name="form_title" value="Emergency Winching Service">
                    <input type="hidden" name="source" value="emergency_winching">
                    <?php wp_nonce_field('prg_request', 'prg_request_nonce'); ?>

                    <div class="form-stepper">
                        <span class="step-dot active"></span>
                        <span class="step-dot"></span>
                        <span class="step-dot"></span>
                        <span class="step-count" id="stepCount">Step 1 of 3</span>
                    </div>

                    <div class="form-step active" data-step="1">
                        <div class="form-group">
                            <label for="full-name"><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" id="full-name" name="full_name" class="form-control" autocomplete="name" required>
                        </div>

                        <div class="form-group">
                            <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" autocomplete="tel" required>
                        </div>

                        <div class="form-group">
                            <label for="location"><i class="fas fa-map-marker-alt"></i> Exact Location</label>
                            <input type="text" id="location" name="location" class="form-control" required
                                placeholder="Address, intersection, highway marker, or pinned map link">
                        </div>
                    </div>

                    <div class="form-step" data-step="2">
                        <div class="form-group">
                            <label for="vehicle-type"><i class="fas fa-truck"></i> Vehicle Type</label>
                            <input type="text" id="vehicle-type" name="vehicle_type" class="form-control" required
                                placeholder="Car, SUV, van, truck, commercial">
                        </div>

                        <div class="form-group">
                            <label for="situation"><i class="fas fa-exclamation-triangle"></i> Situation</label>
                            <select id="situation" name="situation" class="form-control" required>
                                <option value="">Select situation</option>
                                <option value="snow">Snow</option>
                                <option value="ditch">Ditch</option>
                                <option value="mud">Mud</option>
                                <option value="shoulder">Shoulder / Soft Ground</option>
                                <option value="off-road">Off Road</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="blocking"><i class="fas fa-road"></i> Is the vehicle blocking traffic?</label>
                            <select id="blocking" name="blocking_traffic" class="form-control" required>
                                <option value="">Select</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-step" data-step="3">
                        <div class="form-group">
                            <label for="photos"><i class="fas fa-camera"></i> Photos Upload (optional)</label>
                            <input type="file" id="photos" name="photos[]" class="form-control" accept="image/*" multiple>
                        </div>

                        <div class="form-group">
                            <label for="callback"><i class="fas fa-clock"></i> Preferred Callback Time</label>
                            <select id="callback" name="preferred_callback" class="form-control" required>
                                <option value="immediate">Immediate</option>
                                <option value="15_min">15 min</option>
                                <option value="30_min">30 min</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-navigation">
                        <button type="button" class="btn btn-step step-back" disabled>Back</button>
                        <button type="button" class="btn btn-step step-next">Next</button>
                        <button type="submit" class="btn btn-submit step-submit" style="display: none;">
                            <i class="fas fa-paper-plane"></i>
                            Get Fast Quote
                        </button>
                    </div>

                    <p class="microcopy">Emergency coordination available 24 7. Calling routes you faster.</p>
                </form>
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="final-cta">
        <div class="container">
            <div class="final-cta-content">
                <h2><i class="fas fa-bolt"></i> Need Emergency Winching Now?</h2>
                <p>Emergency coordination available 24 7. Calling routes you faster.</p>

                <div class="cta-buttons">
                    <a href="#winchQuoteForm" class="btn btn-cta-primary">
                        <i class="fas fa-file-signature"></i>
                        Get Fast Quote
                    </a>
                    <a href="tel:+18884807473" class="btn btn-cta-secondary">
                        <i class="fas fa-phone-alt"></i>
                        Call a Coordinator: (888) 480-7473
                    </a>
                </div>

                <p style="margin-top: 30px; font-size: 1rem; color: var(--white);">
                    <strong><i class="fas fa-info-circle"></i> Important:</strong> Emergency coordination available 24 7. Calling routes you faster.
                </p>
            </div>
        </div>
    </section>

    <?php include get_template_directory() . '/IRIS/footer-general.php'; ?>

    <script>
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');

                const toggle = question.querySelector('.faq-toggle');
                toggle.textContent = item.classList.contains('active') ? '−' : '+';
            });
        });

        const winchForm = document.getElementById('winchQuoteForm');
        if (winchForm) {
            const steps = Array.from(winchForm.querySelectorAll('.form-step'));
            const stepDots = Array.from(winchForm.querySelectorAll('.step-dot'));
            const stepCount = document.getElementById('stepCount');
            const backBtn = winchForm.querySelector('.step-back');
            const nextBtn = winchForm.querySelector('.step-next');
            const submitBtn = winchForm.querySelector('.step-submit');

            const showStep = (index) => {
                steps.forEach((step, i) => step.classList.toggle('active', i === index));
                stepDots.forEach((dot, i) => dot.classList.toggle('active', i <= index));

                if (stepCount) {
                    stepCount.textContent = `Step ${index + 1} of ${steps.length}`;
                }

                if (backBtn) {
                    backBtn.disabled = index === 0;
                }

                if (nextBtn && submitBtn) {
                    if (index === steps.length - 1) {
                        nextBtn.style.display = 'none';
                        submitBtn.style.display = 'inline-flex';
                    } else {
                        nextBtn.style.display = 'inline-flex';
                        submitBtn.style.display = 'none';
                    }
                }
            };

            const validateStep = (index) => {
                const fields = steps[index].querySelectorAll('[required]');
                let isValid = true;

                fields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = 'var(--accent)';
                    } else {
                        field.style.borderColor = '';
                    }
                });

                return isValid;
            };

            showStep(0);

            nextBtn?.addEventListener('click', () => {
                const currentIndex = steps.findIndex(step => step.classList.contains('active'));
                if (currentIndex < 0) {
                    showStep(0);
                    return;
                }

                if (!validateStep(currentIndex)) {
                    return;
                }

                const nextIndex = Math.min(currentIndex + 1, steps.length - 1);
                showStep(nextIndex);
            });

            backBtn?.addEventListener('click', () => {
                const currentIndex = steps.findIndex(step => step.classList.contains('active'));
                const prevIndex = Math.max(currentIndex - 1, 0);
                showStep(prevIndex);
            });

            winchForm.addEventListener('submit', function (e) {
                e.preventDefault();

                const firstInvalid = steps.findIndex((_, index) => !validateStep(index));
                if (firstInvalid !== -1) {
                    showStep(firstInvalid);
                    return;
                }

                submitBtn?.classList.add('loading');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.setAttribute('aria-busy', 'true');
                }

                const formData = new FormData(this);
                formData.set('action', 'submit_prg_request');

                fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                })
                    .then(async (response) => {
                        const data = await response.json().catch(() => ({}));
                        return { ok: response.ok, data };
                    })
                    .then(({ ok, data }) => {
                        const toast = document.getElementById('formToast');
                        const toastTitle = document.getElementById('formToastTitle');
                        const toastMessage = document.getElementById('formToastMessage');

                        if (toastTitle) {
                            toastTitle.textContent = ok ? 'Request Sent' : 'Something Went Wrong';
                        }
                        if (toastMessage) {
                            toastMessage.textContent = data?.message || (ok ? 'Your request has been submitted.' : 'Please try again.');
                        }

                        if (toast) {
                            toast.classList.add('show');
                            setTimeout(() => toast.classList.remove('show'), 4500);
                        }

                        if (ok) {
                            this.reset();
                            showStep(0);
                        }
                    })
                    .catch(() => {
                        const toast = document.getElementById('formToast');
                        const toastTitle = document.getElementById('formToastTitle');
                        const toastMessage = document.getElementById('formToastMessage');

                        if (toastTitle) {
                            toastTitle.textContent = 'Something Went Wrong';
                        }
                        if (toastMessage) {
                            toastMessage.textContent = 'Please try again.';
                        }
                        if (toast) {
                            toast.classList.add('show');
                            setTimeout(() => toast.classList.remove('show'), 4500);
                        }
                    })
                    .finally(() => {
                        submitBtn?.classList.remove('loading');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.removeAttribute('aria-busy');
                        }
                    });
            });
        }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (!targetId || targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (!targetElement) return;

                e.preventDefault();
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <div class="mobile-sticky-bar">
        <a href="tel:+18884807473" class="btn btn-cta-secondary">CALL NOW</a>
        <a href="#winchQuoteForm" class="btn btn-cta-primary">GET QUOTE</a>
    </div>

    <div class="form-popup" id="formToast" role="status" aria-live="polite">
        <div class="form-popup-content">
            <strong id="formToastTitle">Request Sent</strong>
            <p id="formToastMessage">Your request has been submitted.</p>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>

</html>
