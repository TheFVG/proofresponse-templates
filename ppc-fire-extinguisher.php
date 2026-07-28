<?php
/**
 * Template Name: Fire Extinguisher Testing & Certification PPC
 * Description: PPC landing page for fire extinguisher compliance inspections
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fire Extinguisher Testing & Certification | Compliance Inspections</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <style>
        input.text, input.title, input[type=email], input[type=password], input[type=tel], input[type=text], select, textarea
 {
    background-color: #fff;
    border: 1px solid #bbb;
    padding: 12px;
    color: #4e4e4e;
}
        /* ===== EXACT SECTION STYLING FROM ORIGINAL ===== */
        :root {
            --primary: #0d2d44;
            --primary-light: #1e4a63;
            --primary-dark: #05141f;
            --secondary: #ffd700;
            --secondary-dark: #daa520;
            --accent: #1e4a63;
            --accent-light: #1e4a63;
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
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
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
            padding-top: 0;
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
            color: var(--white);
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
            line-height: 1.7;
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

        .btn-primary {
            background: #fbbf24;
            color: #1c1c1c;
            box-shadow: var(--shadow);
        }

        .btn-primary:hover {
            background: #1e4a63;
            color: var(--white);
            transform: translateY(-3px) scale(1.05);
            box-shadow: var(--shadow-hover);
        }

        .btn-secondary {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: rgba(13, 45, 68, 0.05);
            transform: translateY(-3px);
        }

        /* ===== EXACT HERO STYLING ===== */
        .hero-section {
            min-height: 70vh;
            background:
                linear-gradient(135deg,
                    rgba(13, 45, 68, 0.9) 0%,
                    rgba(30, 74, 99, 0.85) 50%,
                    rgba(5, 20, 31, 0.95) 100%),
                url('https://pipeproof.com/wp-content/uploads/2026/01/Gemini_Generated_Image_j9ppqej9ppqej9pp.png');
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding-top: 80px;
        }

        .hero-section::before {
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

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            background: linear-gradient(to top, var(--white) 0%, transparent 100%);
        }

        .hero-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            color: var(--white);
            max-width: 620px;
            text-align: left;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 30px;
            position: relative;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            margin: 0 auto 30px;
            max-width: 700px;
            text-align: left;
            font-weight: 300;
        }

        /* Trust Signals - Updated to match original badge styling */
        .trust-signals {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: flex-start;
        }

        .trust-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 12px 20px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--white);
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .trust-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .hero-form {
            flex: 1;
            max-width: 520px;
            width: 100%;
        }

        .hero-form-container {
            background: var(--white);
            border-radius: 24px;
            padding: 40px;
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

        .hero-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 18px;
        }

        .hero-form-grid .form-group {
            margin-bottom: 0;
        }

        /* Phone CTA - Updated to match original */
        .phone-cta-large {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 2.5rem;
            font-weight: 800;
            color: #1c1c1c;
            background: #fbbf24;
            padding: 24px 40px;
            border-radius: 16px;
            text-decoration: none;
            box-shadow: 0 15px 40px rgba(251, 191, 36, 0.4);
            transition: var(--transition);
            margin-bottom: 30px;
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
            background: #1e4a63;
            color: var(--white);
            box-shadow: 0 20px 50px rgba(251, 191, 36, 0.6);
        }

        /* Phone reveal styling */
        .phone-reveal {
            position: relative;
            display: inline-block;
        }

        .phone-reveal-btn {
            background: transparent;
            color: var(--white);
            border: 2px solid rgba(255, 255, 255, 0.3);
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            padding: 14px 32px;
            font-size: 0.95rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        .phone-reveal-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-3px);
        }

        .phone-number {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--white);
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: var(--shadow-hover);
            margin-top: 15px;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            white-space: nowrap;
            z-index: 10;
            border: 1px solid var(--border);
        }

        .phone-number.show {
            opacity: 1;
            visibility: visible;
        }

        .phone-number i,
        .phone-number span {
            color: #1c1c1c;
        }

        /* ===== SECTION HEADER STYLING ===== */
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

        /* ===== QUALIFICATION SECTION ===== */
        .qualification-section {
            background-color: var(--light-bg);
            position: relative;
        }

        .qualification-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .qualification-card {
            background: var(--white);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 5px solid var(--accent);
        }

        .qualification-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .qualification-card h3 {
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qualification-card h3 .icon {
            color: var(--accent);
            font-size: 1.5rem;
        }

        .qualification-list {
            list-style: none;
            padding-left: 0;
        }

        .qualification-list li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(225, 229, 235, 0.5);
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .qualification-list li:last-child {
            border-bottom: none;
        }

        .qualification-list li::before {
            content: '✓';
            color: var(--accent);
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Disclaimer - Updated to match original */
        .disclaimer-note {
            background: linear-gradient(135deg, rgba(13, 45, 68, 0.04) 0%, rgba(255, 215, 0, 0.08) 100%);
            border-radius: 16px;
            padding: 30px;
            margin-top: 60px;
            text-align: center;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            border: 1px solid rgba(13, 45, 68, 0.1);
        }

        .disclaimer-note p {
            color: var(--primary);
            margin-bottom: 0;
            font-weight: 500;
            font-size: 1.125rem;
        }

        .disclaimer-note i {
            color: var(--secondary);
            margin-right: 10px;
        }

        /* ===== INCLUSIONS SECTION ===== */
        .inclusions-section {
            background-color: var(--white);
            position: relative;
        }

        .inclusions-list {
            list-style: none;
            padding: 0;
            margin: 40px 0;
            text-align: center;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 40px auto;
        }

        .inclusion-item {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 2px solid var(--border);
        }

        .inclusion-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .inclusion-item i {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

        .inclusion-item h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        /* ===== COMPLIANCE SECTION ===== */
        .compliance-section {
            background: var(--light-bg);
            position: relative;
        }

        .compliance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 40px auto;
        }

        .compliance-item {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border: 2px solid var(--border);
        }

        .compliance-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .compliance-item i {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

        /* ===== PROCESS SECTION ===== */
        .process-section {
            background: var(--light-bg);
            position: relative;
        }

        .process-steps {
            max-width: 800px;
            margin: 40px auto;
            position: relative;
        }

        .process-steps::before {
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

        /* ===== DOCUMENTATION SECTION ===== */
        .documentation-section {
            background-color: var(--light-bg);
            position: relative;
        }

        .documentation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 40px auto;
        }

        .documentation-item {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border: 2px solid var(--border);
        }

        .documentation-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .documentation-item i {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

        /* ===== FORM SECTION ===== */
        .form-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-section::before {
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

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 24px;
            padding: 50px;
            box-shadow: var(--shadow-hover);
            position: relative;
            overflow: hidden;
            z-index: 2;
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
            position: relative;
        }

        .form-header h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--light-text);
            font-size: 1rem;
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
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 45, 68, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: #fbbf24;
            color: #1c1c1c;
            padding: 20px;
            font-size: 1.125rem;
            font-weight: 700;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.35);
            border: none;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            background: #1e4a63;
            color: var(--white);
            box-shadow: 0 12px 30px rgba(13, 45, 68, 0.35);
        }

        .microcopy {
            text-align: center;
            margin-top: 20px;
            font-size: 0.875rem;
            color: var(--light-text);
            font-style: italic;
        }

        /* ===== CONTACT SECTION ===== */
        .contact-section {
            background: var(--light-bg);
            position: relative;
        }

        .contact-content {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }

        .contact-option {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            margin-top: 30px;
            border: 2px solid var(--border);
            transition: var(--transition);
        }

        .contact-option:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .phone-reveal-section {
            margin-top: 20px;
        }

        .phone-reveal-section .phone-number {
            position: static;
            transform: none;
            opacity: 1;
            visibility: visible;
            background: transparent;
            box-shadow: none;
            border: none;
            padding: 20px 0 0;
            margin-top: 10px;
            display: none;
        }

        .phone-reveal-section .phone-number.show {
            display: block;
        }

        .phone-reveal-section .phone-number span {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
            margin: 10px 0;
        }

        /* Footer removed for PPC page */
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
            .phone-cta-large {
                font-size: 2rem;
                padding: 20px 30px;
            }

            .process-step {
                gap: 20px;
            }

            .step-number {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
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

            .hero-section {
                min-height: 60vh;
            }

            .hero-grid {
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }

            .hero-content {
                align-items: center;
                text-align: center;
            }

            .hero-subtitle {
                text-align: center;
            }

            .trust-signals {
                justify-content: center;
            }

            .hero-form-grid {
                grid-template-columns: 1fr;
            }

            .phone-cta-large {
                font-size: 1.5rem;
                padding: 16px 24px;
            }

            .steps-container::before {
                left: 30px;
            }

            .form-container {
                padding: 30px;
            }

            .process-steps::before {
                left: 30px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }

            .hero-section {
                padding: 20px 0 30px;
            }

            .trust-signals {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px;
            }

            .trust-item {
                width: auto;
                justify-content: center;
                padding: 0;
                background: transparent;
                border: none;
            }

            .trust-item::after {
                content: '•';
                margin-left: 8px;
                color: var(--secondary);
                font-weight: 700;
            }

            .trust-item:last-child::after {
                content: '';
                margin: 0;
            }

            .qualification-grid {
                grid-template-columns: 1fr;
            }

            .process-step {
                flex-direction: column;
                gap: 15px;
            }

            .process-steps::before {
                left: 50%;
                transform: translateX(-50%);
                top: 60px;
                bottom: 60px;
            }

            .step-number {
                align-self: center;
            }

            .form-container {
                padding: 25px;
            }
        }
    </style>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1>Fire Extinguisher Testing & Certification<br>Stay Compliant. Stay Inspection-Ready</h1>
                    <p class="hero-subtitle">Certified inspections with documentation that meets fire code and insurance
                        requirements.</p>

                    <div class="trust-signals">
                        <div class="trust-item">
                            <i class="fas fa-user-check"></i>
                            <span>Certified Technicians</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Code-Compliant Inspections</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-file-alt"></i>
                            <span>Documentation Provided</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-building"></i>
                            <span>Commercial & Multi-Location Support</span>
                        </div>
                    </div>

                    <div class="cta-group"
                        style="display: flex; gap: 20px; flex-wrap: wrap; justify-content: center;">
                        <a href="#request-inspection" class="btn btn-primary">
                            <i class="fas fa-clipboard-list"></i>
                            Request Inspection
                        </a>

                        <div class="phone-reveal">
                            <button class="phone-reveal-btn" onclick="togglePhone()">
                                <i class="fas fa-phone-alt"></i>
                                Speak with a Compliance Specialist
                            </button>
                            <div class="phone-number" id="phoneNumber">
                                <i class="fas fa-phone"></i>
                                <span>(888) 480-7473</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-form">
                    <div class="hero-form-container">
                        <div class="form-header">
                            <h3><i class="fas fa-file-signature"></i> Request Fire Extinguisher Inspection</h3>
                            <p>Submit your details and a compliance specialist will follow up within 24 business hours.</p>
                        </div>

                        <form id="ppcHeroInspectionForm" class="inspection-form" method="post"
                            action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <input type="hidden" name="action" value="submit_fire_extinguisher_request">
                            <input type="hidden" name="source" value="fire_extinguisher_ppc">
                            <?php wp_nonce_field('fire_extinguisher_request', 'fire_extinguisher_nonce'); ?>

                            <div class="hero-form-grid">
                                <div class="form-group">
                                    <label for="business-name-ppc"><i class="fas fa-building"></i> Business Name</label>
                                    <input type="text" id="business-name-ppc" name="business_name" class="form-control"
                                        autocomplete="organization" required
                                        title="Business name helps confirm commercial intent and request routing.">
                                </div>

                                <div class="form-group">
                                    <label for="contact-name-ppc"><i class="fas fa-user"></i> Contact Name</label>
                                    <input type="text" id="contact-name-ppc" name="contact_name" class="form-control"
                                        autocomplete="name" required
                                        title="Contact name reduces fake submissions and improves follow-up.">
                                </div>

                                <div class="form-group">
                                    <label for="email-ppc"><i class="fas fa-envelope"></i> Email Address</label>
                                    <input type="email" id="email-ppc" name="email" class="form-control"
                                        autocomplete="email" required
                                        title="Email is the primary follow-up channel and needed for compliance.">
                                </div>

                                <div class="form-group">
                                    <label for="phone-ppc"><i class="fas fa-phone"></i> Phone Number</label>
                                    <input type="tel" id="phone-ppc" name="phone" class="form-control"
                                        autocomplete="tel" required
                                        title="We only use this for scheduling and operational follow-up.">
                                </div>

                                <div class="form-group">
                                    <label for="location-ppc"><i class="fas fa-map-marker-alt"></i> City / Location</label>
                                    <input type="text" id="location-ppc" name="location" class="form-control"
                                        autocomplete="address-level2" required placeholder="City, State/Province"
                                        title="Location confirms service area and internal routing.">
                                </div>

                                <div class="form-group">
                                    <label for="building-type-ppc"><i class="fas fa-home"></i> Type of Building</label>
                                    <select id="building-type-ppc" name="building_type" class="form-control" required
                                        title="Building type helps scope and qualification.">
                                        <option value="">Select building type</option>
                                        <option value="office">Office</option>
                                        <option value="retail">Retail</option>
                                        <option value="restaurant">Restaurant</option>
                                        <option value="warehouse-industrial">Warehouse / Industrial</option>
                                        <option value="multi-unit-residential">Multi-unit residential</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-paper-plane"></i>
                                Request Inspection
                            </button>

                            <p class="microcopy">This is a compliance request, not an emergency service.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== QUALIFICATION SECTION ===== -->
    <section class="qualification-section">
        <div class="container">
            <div class="section-header">
                <h2>Who This Service Is For</h2>
                <p>This service is designed for commercial properties and organizations that require regular fire
                    extinguisher inspections for compliance purposes.</p>
            </div>

            <div class="qualification-grid">
                <div class="qualification-card">
                    <h3><i class="fas fa-city icon"></i> Commercial Buildings</h3>
                    <ul class="qualification-list">
                        <li>Office buildings and corporate campuses</li>
                        <li>Retail spaces and shopping centers</li>
                        <li>Restaurants and hospitality venues</li>
                        <li>Warehouses and industrial facilities</li>
                    </ul>
                </div>

                <div class="qualification-card">
                    <h3><i class="fas fa-building icon"></i> Managed Properties</h3>
                    <ul class="qualification-list">
                        <li>Property management companies</li>
                        <li>Multi-unit residential buildings</li>
                        <li>Apartment complexes</li>
                        <li>Condominium associations</li>
                    </ul>
                </div>

                <div class="qualification-card">
                    <h3><i class="fas fa-industry icon"></i> Specialized Facilities</h3>
                    <ul class="qualification-list">
                        <li>Healthcare facilities and hospitals</li>
                        <li>Educational institutions</li>
                        <li>Government buildings</li>
                        <li>Manufacturing plants</li>
                    </ul>
                </div>
            </div>

            <div class="disclaimer-note">
                <p><i class="fas fa-info-circle"></i> This service is for required testing and certification, not
                    emergency fire response.</p>
            </div>
        </div>
    </section>

    <!-- ===== INCLUSIONS SECTION ===== -->
    <section class="inclusions-section">
        <div class="container">
            <div class="section-header">
                <h2>What's Included in the Inspection</h2>
                <p>Our comprehensive inspection service covers all requirements for fire code compliance and insurance
                    documentation.</p>
            </div>

            <div class="inclusions-list">
                <div class="inclusion-item">
                    <i class="fas fa-eye"></i>
                    <h3>Visual Inspection</h3>
                    <p>Complete visual assessment of all fire extinguishers</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Placement Verification</h3>
                    <p>Verification of type, placement, and accessibility</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <h3>Condition Checks</h3>
                    <p>Pressure and condition verification</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-gavel"></i>
                    <h3>Code Compliance</h3>
                    <p>Compliance with applicable fire codes</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-tag"></i>
                    <h3>Certification Tags</h3>
                    <p>Certification tagging and service records</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-file-certificate"></i>
                    <h3>Documentation</h3>
                    <p>Written documentation for inspections and audits</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== COMPLIANCE SECTION ===== -->
    <section class="compliance-section">
        <div class="container">
            <div class="section-header">
                <h2>Why Fire Extinguisher Certification Matters</h2>
                <p>Maintaining proper certification is essential for legal compliance and risk management in commercial
                    properties.</p>
            </div>

            <div class="compliance-grid">
                <div class="compliance-item">
                    <i class="fas fa-balance-scale"></i>
                    <h3>Fire Code Compliance</h3>
                    <p>Required by law for most commercial properties to meet local and national fire safety
                        regulations.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-search"></i>
                    <h3>Inspection & Audit Readiness</h3>
                    <p>Documentation is often requested during official inspections or compliance audits.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Insurance Requirements</h3>
                    <p>Most insurance providers require proof of regular inspections for coverage maintenance.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Risk Reduction</h3>
                    <p>Reduces risk of fines, failed inspections, or operational delays due to non-compliance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PROCESS SECTION ===== -->
    <section class="process-section">
        <div class="container">
            <div class="section-header">
                <h2>Simple, Professional Process</h2>
                <p>Our structured approach ensures minimal disruption to your operations while providing complete
                    compliance documentation.</p>
            </div>

            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4><i class="fas fa-phone-volume"></i> Request an Inspection</h4>
                        <p>Submit your information through our secure form or speak with a compliance specialist.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4><i class="fas fa-calendar-alt"></i> Schedule a Convenient Time</h4>
                        <p>Coordinate an inspection time that works with your business operations schedule.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4><i class="fas fa-user-check"></i> Certified Inspection</h4>
                        <p>Our certified technician completes a thorough inspection of all fire extinguishers.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4><i class="fas fa-file-download"></i> Documentation Provided</h4>
                        <p>Receive complete certification and documentation for your records and compliance needs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== DOCUMENTATION SECTION ===== -->
    <section class="documentation-section">
        <div class="container">
            <div class="section-header">
                <h2>Inspection Documentation You Can Rely On</h2>
                <p>Professional documentation that meets the requirements of fire departments, insurance providers, and
                    regulatory auditors.</p>
            </div>

            <div class="documentation-grid">
                <div class="documentation-item">
                    <i class="fas fa-file-invoice"></i>
                    <h3>Service Records Provided</h3>
                    <p>Detailed inspection records suitable for property management files and compliance tracking.</p>
                </div>

                <div class="documentation-item">
                    <i class="fas fa-tags"></i>
                    <h3>Certification Tags Applied</h3>
                    <p>Physical tags attached to extinguishers showing inspection date and technician certification.</p>
                </div>

                <div class="documentation-item">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Audit-Suitable Documentation</h3>
                    <p>Complete reports formatted for easy review during fire department or insurance audits.</p>
                </div>

                <div class="documentation-item">
                    <i class="fas fa-database"></i>
                    <h3>Property Management Records</h3>
                    <p>Organized records available for multi-location properties and portfolio management.</p>
                </div>
            </div>
        </div>
    </section>

   

    <!-- ===== CONTACT SECTION ===== -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <div class="section-header">
                    <h2><i class="fas fa-comments"></i> Prefer to speak with someone?</h2>
                    <p>Our compliance specialists are available to discuss your fire extinguisher inspection needs.</p>
                </div>

                <div class="contact-option">
                    <button onclick="toggleSectionPhone()" class="btn btn-primary">
                        <i class="fas fa-phone-alt"></i>
                        Call a Compliance Specialist
                    </button>

                    <div class="phone-reveal-section">
                        <div class="phone-number" id="sectionPhoneNumber">
                            <i class="fas fa-phone" style="font-size: 2rem; color: var(--primary);"></i>
                            <span>(888) 480-7473</span>
                            <p style="font-size: 1rem; margin-top: 10px; color: var(--light-text); font-weight: 500;">
                                Monday-Friday, 9am-5pm EST</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Phone number toggle function for hero
        function togglePhone() {
            const phoneNumber = document.getElementById('phoneNumber');
            phoneNumber.classList.toggle('show');
        }

        // Phone number toggle function for contact section
        function toggleSectionPhone() {
            const sectionPhone = document.getElementById('sectionPhoneNumber');
            sectionPhone.classList.toggle('show');
        }

        // Form submission handler
        document.getElementById('ppcInspectionForm')?.addEventListener('submit', function (e) {
            e.preventDefault();

            // Validate form
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = 'var(--secondary)';
                    field.style.boxShadow = '0 0 0 3px rgba(255, 215, 0, 0.2)';
                } else {
                    field.style.borderColor = '';
                    field.style.boxShadow = '';
                }
            });

            if (isValid) {
                // Hide form, show success message
                this.style.display = 'none';
                const successDiv = document.getElementById('formSuccess');
                successDiv.style.display = 'block';

                // Scroll to success message
                successDiv.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                // Here you would typically submit the form data
                // For PPC tracking, you might want to fire conversion pixels
                if (typeof fbq !== 'undefined') {
                    fbq('track', 'Lead');
                }

                if (typeof gtag !== 'undefined') {
                    gtag('event', 'conversion', {
                        'send_to': 'AW-123456789/AbC-D_efGhIjKlMnOpQrS'
                    });
                }
            }
        });

        // Close phone number when clicking outside
        document.addEventListener('click', function (event) {
            const phoneNumber = document.getElementById('phoneNumber');
            const phoneRevealBtn = document.querySelector('.phone-reveal-btn');

            if (phoneNumber && phoneRevealBtn &&
                !phoneNumber.contains(event.target) &&
                !phoneRevealBtn.contains(event.target)) {
                phoneNumber.classList.remove('show');
            }
        });
    </script>

    <?php wp_footer(); ?>
</body>

</html>
