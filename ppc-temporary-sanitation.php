<?php
/**
 * Template Name: Temporary Sanitation & Site Compliance PPC
 * Description: PPC landing page for temporary sanitation and site compliance services
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temporary Sanitation & Site Compliance | Fast Quote & Scheduling</title>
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

        /* ===== STICKY BAR ===== */
        .sticky-bar {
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
        }

        .sticky-bar.visible {
            display: flex;
        }

        .sticky-bar .btn {
            flex: 1;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: 700;
            min-width: auto;
            margin: 0 5px;
            border-radius: 8px;
        }

        .sticky-bar .btn-secondary {
            background: var(--primary);
            color: var(--white);
            border: none;
        }

        .sticky-bar-note {
            flex-basis: 100%;
            text-align: center;
            font-size: 0.75rem;
            color: var(--light-text);
            font-weight: 500;
            margin-top: 5px;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            min-height: 90vh;
            background:
                linear-gradient(135deg,
                    rgba(13, 45, 68, 0.9) 0%,
                    rgba(30, 74, 99, 0.85) 50%,
                    rgba(5, 20, 31, 0.95) 100%),
                url('https://pipeproof.com/wp-content/uploads/2026/01/Gemini_Generated_Image_j9ppqej9ppqej9pp.png');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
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

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            color: var(--white);
        }

        .hero-content h1 {
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            font-weight: 300;
        }

        .hero-list {
            list-style: none;
            padding: 0;
            margin: 20px 0 30px;
            display: grid;
            gap: 10px;
        }

        .hero-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        .hero-list li i {
            color: var(--secondary);
            margin-top: 2px;
        }

        .hero-built {
            margin-top: 24px;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
        }

        .hero-built span {
            display: block;
            margin-top: 6px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* ===== HERO FORM ===== */
        .hero-form-container {
            background: var(--white);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow-hover);
            position: relative;
            overflow: hidden;
        }

        .hero-form-container::before {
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

        /* ===== MULTI-STEP FORM ===== */
        .form-stepper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .form-stepper::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border);
            z-index: 1;
        }

        .form-step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--border);
            color: var(--light-text);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin: 0 auto 8px;
            transition: var(--transition);
        }

        .form-step.active .step-circle {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 0 0 4px rgba(13, 45, 68, 0.1);
        }

        .form-step.completed .step-circle {
            background: var(--secondary);
            color: #1c1c1c;
        }

        .step-label {
            font-size: 0.8rem;
            color: var(--light-text);
            font-weight: 500;
        }

        .form-step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }

        .form-step-panel {
            display: none;
        }

        .form-step-panel.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group label i {
            margin-right: 8px;
            color: var(--accent);
        }

        .form-control {
            width: 100%;
            padding: 15px 20px;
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

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230d2d44' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 16px;
            padding-right: 50px;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 15px;
        }

        .btn-step {
            padding: 12px 24px;
            font-size: 0.9rem;
            flex: 1;
        }

        .btn-submit {
            width: 100%;
            background: #fbbf24;
            color: #1c1c1c;
            padding: 18px;
            font-size: 1.125rem;
            font-weight: 700;
            border-radius: 10px;
            margin-top: 10px;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: none;
        }

        .btn-submit.active {
            display: block;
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

        /* ===== SECTIONS STYLING ===== */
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
            background-color: var(--white);
        }

        .qualification-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .qualification-card {
            background: var(--light-bg);
            border-radius: 20px;
            padding: 30px;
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
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qualification-card h3 .icon {
            color: var(--accent);
            font-size: 1.5rem;
        }

        /* ===== CONVERSION DRIVERS ===== */
        .drivers-section {
            background-color: var(--light-bg);
        }

        .drivers-list {
            list-style: none;
            padding: 0;
            margin: 40px auto 0;
            max-width: 1000px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .drivers-item {
            background: var(--white);
            border-radius: 16px;
            padding: 22px;
            border: 2px solid var(--border);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .drivers-item:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .drivers-item h4 {
            margin-bottom: 8px;
            color: var(--primary);
        }

        .drivers-item p {
            margin-bottom: 0;
        }

        /* ===== INCLUSIONS SECTION ===== */
        .inclusions-section {
            background-color: var(--white);
        }

        .inclusions-list {
            list-style: none;
            padding: 0;
            margin: 40px 0;
            text-align: center;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 40px auto;
        }

        .inclusion-item {
            background: var(--light-bg);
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
            font-size: 2.5rem;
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
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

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

        /* ===== PROCESS SECTION ===== */
        .process-section {
            background: var(--white);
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
            background: var(--light-bg);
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
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

        /* ===== FORM SECTION (REPEATED) ===== */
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

        /* ===== TRACKING SECTION ===== */
        .tracking-section {
            background: var(--white);
        }

        .tracking-list {
            list-style: none;
            padding: 0;
            margin: 30px auto 0;
            max-width: 900px;
            display: grid;
            gap: 14px;
        }

        .tracking-list li {
            background: var(--light-bg);
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            font-weight: 500;
            color: var(--primary);
        }

        /* ===== FORM SUCCESS ===== */
        .form-success {
            display: none;
            text-align: center;
            padding: 40px;
            background: rgba(255, 215, 0, 0.12);
            border-radius: 16px;
            margin-top: 30px;
            border: 2px solid rgba(13, 45, 68, 0.2);
        }

        .form-success i {
            font-size: 4rem;
            color: var(--secondary);
            margin-bottom: 20px;
        }

        .form-success h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }

        .form-success p {
            color: var(--light-text);
            font-size: 1.125rem;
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
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-section {
                padding: 100px 0 60px;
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

        @media (min-width: 993px) {
            .sticky-bar {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            section {
                padding: 60px 0;
            }

            h1 {
                font-size: 2.5rem;
            }

            h2 {
                font-size: 1.75rem;
            }

            .hero-form-container,
            .form-container {
                padding: 30px;
            }

            .process-steps::before {
                left: 30px;
            }

            .form-stepper {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .form-stepper::before {
                display: none;
            }

            .form-step {
                display: flex;
                align-items: center;
                gap: 15px;
                width: 100%;
            }

            .step-circle {
                margin: 0;
                flex-shrink: 0;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }

            .hero-section {
                padding: 80px 0 40px;
            }

            .qualification-grid,
            .drivers-list,
            .inclusions-list,
            .compliance-grid,
            .documentation-grid {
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

            .hero-form-container,
            .form-container {
                padding: 25px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-step {
                width: 100%;
            }
        }
    </style>

    <!-- ===== STICKY BAR ===== -->
    <div class="sticky-bar visible" id="stickyBar">
        <button class="btn btn-primary" id="stickyPrimaryBtn">Get Fast Quote</button>
        <a href="tel:8884807473" class="btn btn-secondary" id="stickySecondaryBtn">Call a Coordinator</a>
        <span class="sticky-bar-note">Business sites only. Scheduled sanitation and site readiness support.</span>
    </div>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-grid">
                <!-- Left Column -->
                <div class="hero-content">
                    <h1>Temporary Sanitation & Site Compliance</h1>
                    <p class="hero-subtitle">Porta potty and portable restroom service coordinated with response speed, clean units, and dependable servicing.</p>
                    
                    <div class="hero-built">What matters most to business buyers</div>
                    <ul class="hero-list">
                        <li><i class="fas fa-check"></i> Fast quote turnaround</li>
                        <li><i class="fas fa-check"></i> Rapid delivery scheduling</li>
                        <li><i class="fas fa-check"></i> Reliable servicing cadence</li>
                        <li><i class="fas fa-check"></i> Cleanliness and hygiene readiness</li>
                        <li><i class="fas fa-check"></i> Fast pickup when the job ends</li>
                        <li><i class="fas fa-check"></i> Service logs available when required</li>
                    </ul>

                    <div class="hero-built">
                        This is built for
                        <span>Construction, facilities, property management, industrial sites, permitted events, municipal sites</span>
                        <span>Not for residential rentals.</span>
                    </div>
                </div>

                <!-- Right Column - Form -->
                <div class="hero-form-container" id="heroForm">
                    <div class="form-header">
                        <h3><i class="fas fa-file-signature"></i> Request A Fast Quote</h3>
                        <p>Submit site details once. Get a clear response back.</p>
                    </div>

                    <!-- Multi-Step Form Stepper -->
                    <div class="form-stepper">
                        <div class="form-step active" data-step="1">
                            <div class="step-circle">1</div>
                            <div class="step-label">Contact</div>
                        </div>
                        <div class="form-step" data-step="2">
                            <div class="step-circle">2</div>
                            <div class="step-label">Site Details</div>
                        </div>
                        <div class="form-step" data-step="3">
                            <div class="step-circle">3</div>
                            <div class="step-label">Schedule</div>
                        </div>
                        <div class="form-step" data-step="4">
                            <div class="step-circle">4</div>
                            <div class="step-label">Review</div>
                        </div>
                    </div>

                    <form id="heroQuoteForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="submit_ppc_inspection_request">
                        <input type="hidden" name="source" value="temporary_sanitation_hero">

                        <!-- Step 1: Contact Information -->
                        <div class="form-step-panel active" data-step-panel="1">
                            <div class="form-group">
                                <label for="hero-business-name"><i class="fas fa-building"></i> Business Name</label>
                                <input type="text" id="hero-business-name" name="business_name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-contact-name"><i class="fas fa-user"></i> Contact Name</label>
                                <input type="text" id="hero-contact-name" name="contact_name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-email"><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" id="hero-email" name="email" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-phone"><i class="fas fa-phone"></i> Phone</label>
                                <input type="tel" id="hero-phone" name="phone" class="form-control" required>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary btn-step" data-step-action="next">
                                    Next <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Site Details -->
                        <div class="form-step-panel" data-step-panel="2">
                            <div class="form-group">
                                <label for="hero-city"><i class="fas fa-map-marker-alt"></i> City</label>
                                <input type="text" id="hero-city" name="city" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-site-address"><i class="fas fa-map-signs"></i> Site Address</label>
                                <input type="text" id="hero-site-address" name="site_address" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-site-type"><i class="fas fa-industry"></i> Site Type</label>
                                <select id="hero-site-type" name="site_type" class="form-control" required>
                                    <option value="">Select site type</option>
                                    <option value="construction">Construction</option>
                                    <option value="commercial">Commercial</option>
                                    <option value="industrial">Industrial</option>
                                    <option value="event">Event</option>
                                    <option value="municipal">Municipal</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary btn-step" data-step-action="prev">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="button" class="btn btn-secondary btn-step" data-step-action="next">
                                    Next <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Schedule -->
                        <div class="form-step-panel" data-step-panel="3">
                            <div class="form-group">
                                <label for="hero-unit-count"><i class="fas fa-toilet"></i> Unit Count</label>
                                <select id="hero-unit-count" name="unit_count" class="form-control" required>
                                    <option value="">Select unit count</option>
                                    <option value="1-2">1 to 2</option>
                                    <option value="3-5">3 to 5</option>
                                    <option value="6-10">6 to 10</option>
                                    <option value="10+">10 plus</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="hero-start-date"><i class="fas fa-calendar-alt"></i> Start Date</label>
                                <input type="date" id="hero-start-date" name="start_date" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-end-date"><i class="fas fa-calendar-check"></i> Estimated End Date / Pickup Date</label>
                                <input type="date" id="hero-end-date" name="end_date" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="hero-servicing-frequency"><i class="fas fa-sync-alt"></i> Servicing Frequency</label>
                                <select id="hero-servicing-frequency" name="servicing_frequency" class="form-control" required>
                                    <option value="">Select servicing frequency</option>
                                    <option value="daily">Daily</option>
                                    <option value="2-3-weekly">2 to 3 times weekly</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary btn-step" data-step-action="prev">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="button" class="btn btn-secondary btn-step" data-step-action="next">
                                    Next <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 4: Review & Submit -->
                        <div class="form-step-panel" data-step-panel="4">
                            <div class="form-group">
                                <label for="hero-placement-notes"><i class="fas fa-clipboard-list"></i> Placement Notes (optional)</label>
                                <textarea id="hero-placement-notes" name="placement_notes" class="form-control" rows="3" placeholder="Access, gate codes, preferred placement, deadlines"></textarea>
                            </div>

                            <div class="form-summary">
                                <h4 style="color: var(--primary); margin-bottom: 15px; text-align: center;">Review Your Information</h4>
                                <div style="background: var(--light-bg); padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                                    <div id="formSummary"></div>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit" id="heroSubmitBtn">
                                <i class="fas fa-paper-plane"></i>
                                Get Fast Quote
                            </button>

                            <p class="microcopy">Scheduled sanitation and site readiness support. Not emergency plumbing.</p>

                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary btn-step" data-step-action="prev">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="form-success" id="heroFormSuccess">
                        <i class="fas fa-check-circle"></i>
                        <h3>Thank You!</h3>
                        <p>Your quote request has been submitted. A coordinator will contact you within 24 business hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== QUALIFICATION SECTION ===== -->
    <section class="qualification-section">
        <div class="container">
            <div class="section-header">
                <h2>Response Speed Without Guesswork</h2>
                <p>Fast matters in this category, but fast only counts when it is predictable. How we keep response speed consistent.</p>
            </div>

            <div class="qualification-grid">
                <div class="qualification-card">
                    <h3><i class="fas fa-clipboard-list icon"></i> Structured Intake</h3>
                    <p>Structured intake that captures unit count, dates, and cadence upfront.</p>
                </div>

                <div class="qualification-card">
                    <h3><i class="fas fa-calendar-check icon"></i> Scheduling Confirmation</h3>
                    <p>Clear scheduling confirmation with delivery window.</p>
                </div>

                <div class="qualification-card">
                    <h3><i class="fas fa-headset icon"></i> Single Coordination Point</h3>
                    <p>Single coordination point for changes, escalations, and pickup requests.</p>
                </div>

                <div class="qualification-card">
                    <h3><i class="fas fa-file-alt icon"></i> Optional Service Records</h3>
                    <p>Optional service records when the site requires documentation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CONVERSION DRIVERS ===== -->
    <section class="drivers-section">
        <div class="container">
            <div class="section-header">
                <h2>The 15 Conversion Drivers</h2>
                <p>Ordered by importance and written to match how buyers decide.</p>
            </div>

            <ul class="drivers-list">
                <li class="drivers-item">
                    <h4>1. Fast quote turnaround</h4>
                    <p>Rapid response keeps the schedule on track.</p>
                </li>
                <li class="drivers-item">
                    <h4>2. Rapid delivery scheduling</h4>
                    <p>Fast scheduling locks in site readiness.</p>
                </li>
                <li class="drivers-item">
                    <h4>3. 24 7 support for urgent changes</h4>
                    <p>Urgent changes need immediate coordination.</p>
                </li>
                <li class="drivers-item">
                    <h4>4. Reliable servicing cadence</h4>
                    <p>Consistency prevents hygiene issues.</p>
                </li>
                <li class="drivers-item">
                    <h4>5. Clean units as a baseline</h4>
                    <p>Cleanliness is non-negotiable.</p>
                </li>
                <li class="drivers-item">
                    <h4>6. Easy ordering with one clean intake</h4>
                    <p>Low-friction intake speeds coordination.</p>
                </li>
                <li class="drivers-item">
                    <h4>7. Flexible cadence as site intensity changes</h4>
                    <p>Adjustments keep service aligned.</p>
                </li>
                <li class="drivers-item">
                    <h4>8. Fast pickup and removal coordination</h4>
                    <p>Closeout timing matters.</p>
                </li>
                <li class="drivers-item">
                    <h4>9. Unit options and upgrades by site type</h4>
                    <p>Different sites need different units.</p>
                </li>
                <li class="drivers-item">
                    <h4>10. Hand hygiene add ons as needed</h4>
                    <p>Add-ons support safety expectations.</p>
                </li>
                <li class="drivers-item">
                    <h4>11. Placement accuracy and site flow planning</h4>
                    <p>Placement impacts access and flow.</p>
                </li>
                <li class="drivers-item">
                    <h4>12. Multi location coordination for portfolios</h4>
                    <p>Consistency across locations matters.</p>
                </li>
                <li class="drivers-item">
                    <h4>13. Predictable updates and professional communication</h4>
                    <p>Clear updates keep teams aligned.</p>
                </li>
                <li class="drivers-item">
                    <h4>14. Event readiness for high visibility sites</h4>
                    <p>Presentation matters on public sites.</p>
                </li>
                <li class="drivers-item">
                    <h4>15. Cost clarity in the quote</h4>
                    <p>Clear pricing prevents surprises.</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- ===== INCLUSIONS SECTION ===== -->
    <section class="inclusions-section">
        <div class="container">
            <div class="section-header">
                <h2>What's Included</h2>
                <p>Temporary sanitation coordination built for operational readiness.</p>
            </div>

            <div class="inclusions-list">
                <div class="inclusion-item">
                    <i class="fas fa-bolt"></i>
                    <h3>Fast Scope Confirmation</h3>
                    <p>Fast scope confirmation and quote response</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-calendar-check"></i>
                    <h3>Delivery Scheduling</h3>
                    <p>Delivery scheduling and placement coordination</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-sync-alt"></i>
                    <h3>Servicing Cadence</h3>
                    <p>Servicing cadence aligned to usage</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-soap"></i>
                    <h3>Hygiene Readiness</h3>
                    <p>Cleanliness and hygiene readiness</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-hand-holding-water"></i>
                    <h3>Optional Add Ons</h3>
                    <p>Hand wash stations, sanitizer support, upgraded units where available</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-truck-loading"></i>
                    <h3>Pickup Coordination</h3>
                    <p>Pickup coordination at end of job</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-file-alt"></i>
                    <h3>Service Logs</h3>
                    <p>Service logs available when required</p>
                </div>

                <div class="inclusion-item">
                    <i class="fas fa-sitemap"></i>
                    <h3>Multi Location Support</h3>
                    <p>Multi location standardization support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== COMPLIANCE SECTION ===== -->
    <section class="compliance-section">
        <div class="container">
            <div class="section-header">
                <h2>Who This Is For</h2>
                <p>Business sites that need fast quotes, fast scheduling, and reliable servicing.</p>
            </div>

            <div class="compliance-grid">
                <div class="compliance-item">
                    <i class="fas fa-hard-hat"></i>
                    <h3>Construction and Trades</h3>
                    <p>Active job sites and trades with shifting schedules.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-building"></i>
                    <h3>Commercial Properties & Facilities Teams</h3>
                    <p>Operational sites that need predictable servicing.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-city"></i>
                    <h3>Property Managers & Multi Unit Sites</h3>
                    <p>Portfolio coordination and standardized schedules.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-warehouse"></i>
                    <h3>Industrial & Warehouse Sites</h3>
                    <p>High-usage environments requiring dependable servicing.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-ticket-alt"></i>
                    <h3>Permitted Events & Regulated Gatherings</h3>
                    <p>High-visibility sites with documentation needs.</p>
                </div>

                <div class="compliance-item">
                    <i class="fas fa-landmark"></i>
                    <h3>Municipal & Public Sector Sites</h3>
                    <p>Public sites with compliance requirements.</p>
                </div>
            </div>

            <div class="disclaimer-note">
                <p><i class="fas fa-info-circle"></i> Not for residential rentals.</p>
            </div>
        </div>
    </section>

    <!-- ===== PROCESS SECTION ===== -->
    <section class="process-section">
        <div class="container">
            <div class="section-header">
                <h2>How It Works</h2>
                <p>Clear steps that keep scheduling and servicing predictable.</p>
            </div>

            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4><i class="fas fa-paper-plane"></i> Submit the Fast Quote Form</h4>
                        <p>Share unit count, dates, placement constraints, and servicing cadence.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4><i class="fas fa-check-circle"></i> We Confirm Scope & Schedule</h4>
                        <p>We confirm unit count, dates, placement constraints, and cadence.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4><i class="fas fa-truck"></i> Delivery, Servicing, Pickup</h4>
                        <p>We coordinate delivery, servicing, and pickup timing.</p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4><i class="fas fa-file-alt"></i> Confirmations & Records</h4>
                        <p>You receive confirmations and records if required.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== DOCUMENTATION SECTION ===== -->
    <section class="documentation-section">
        <div class="container">
            <div class="section-header">
                <h2>Documentation And Service Records</h2>
                <p>If your site needs a paper trail, we can provide service confirmations and logs suitable for site files.</p>
            </div>

            <div class="documentation-grid">
                <div class="documentation-item">
                    <i class="fas fa-building"></i>
                    <h3>Property Managers</h3>
                    <p>Documentation aligned with portfolio requirements.</p>
                </div>

                <div class="documentation-item">
                    <i class="fas fa-landmark"></i>
                    <h3>Municipal Sites</h3>
                    <p>Logs suitable for regulated and public environments.</p>
                </div>

                <div class="documentation-item">
                    <i class="fas fa-ticket-alt"></i>
                    <h3>Permitted Events</h3>
                    <p>Service confirmations for inspection readiness.</p>
                </div>

                <div class="documentation-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Regulated Environments</h3>
                    <p>Support when documentation is mandatory.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FORM SECTION (REPEATED) ===== -->
    <section class="form-section" id="repeatFormSection">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h3><i class="fas fa-file-signature"></i> Request A Fast Quote</h3>
                    <p>Submit site details once. Get a clear response back.</p>
                </div>

                <!-- Multi-Step Form Stepper -->
                <div class="form-stepper">
                    <div class="form-step active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Contact</div>
                    </div>
                    <div class="form-step" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Site Details</div>
                    </div>
                    <div class="form-step" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Schedule</div>
                    </div>
                    <div class="form-step" data-step="4">
                        <div class="step-circle">4</div>
                        <div class="step-label">Review</div>
                    </div>
                </div>

                <form id="repeatQuoteForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="submit_ppc_inspection_request">
                    <input type="hidden" name="source" value="temporary_sanitation_repeat">

                    <!-- Step 1: Contact Information -->
                    <div class="form-step-panel active" data-step-panel="1">
                        <div class="form-group">
                            <label for="repeat-business-name"><i class="fas fa-building"></i> Business Name</label>
                            <input type="text" id="repeat-business-name" name="business_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-contact-name"><i class="fas fa-user"></i> Contact Name</label>
                            <input type="text" id="repeat-contact-name" name="contact_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-email"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" id="repeat-email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-phone"><i class="fas fa-phone"></i> Phone</label>
                            <input type="tel" id="repeat-phone" name="phone" class="form-control" required>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary btn-step" data-step-action="next">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Site Details -->
                    <div class="form-step-panel" data-step-panel="2">
                        <div class="form-group">
                            <label for="repeat-city"><i class="fas fa-map-marker-alt"></i> City</label>
                            <input type="text" id="repeat-city" name="city" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-site-address"><i class="fas fa-map-signs"></i> Site Address</label>
                            <input type="text" id="repeat-site-address" name="site_address" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-site-type"><i class="fas fa-industry"></i> Site Type</label>
                            <select id="repeat-site-type" name="site_type" class="form-control" required>
                                <option value="">Select site type</option>
                                <option value="construction">Construction</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="event">Event</option>
                                <option value="municipal">Municipal</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary btn-step" data-step-action="prev">
                                <i class="fas fa-arrow-left"></i> Back
                            </button>
                            <button type="button" class="btn btn-secondary btn-step" data-step-action="next">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Schedule -->
                    <div class="form-step-panel" data-step-panel="3">
                        <div class="form-group">
                            <label for="repeat-unit-count"><i class="fas fa-toilet"></i> Unit Count</label>
                            <select id="repeat-unit-count" name="unit_count" class="form-control" required>
                                <option value="">Select unit count</option>
                                <option value="1-2">1 to 2</option>
                                <option value="3-5">3 to 5</option>
                                <option value="6-10">6 to 10</option>
                                <option value="10+">10 plus</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="repeat-start-date"><i class="fas fa-calendar-alt"></i> Start Date</label>
                            <input type="date" id="repeat-start-date" name="start_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-end-date"><i class="fas fa-calendar-check"></i> Estimated End Date / Pickup Date</label>
                            <input type="date" id="repeat-end-date" name="end_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="repeat-servicing-frequency"><i class="fas fa-sync-alt"></i> Servicing Frequency</label>
                            <select id="repeat-servicing-frequency" name="servicing_frequency" class="form-control" required>
                                <option value="">Select servicing frequency</option>
                                <option value="daily">Daily</option>
                                <option value="2-3-weekly">2 to 3 times weekly</option>
                                <option value="weekly">Weekly</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary btn-step" data-step-action="prev">
                                <i class="fas fa-arrow-left"></i> Back
                            </button>
                            <button type="button" class="btn btn-secondary btn-step" data-step-action="next">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Review & Submit -->
                    <div class="form-step-panel" data-step-panel="4">
                        <div class="form-group">
                            <label for="repeat-placement-notes"><i class="fas fa-clipboard-list"></i> Placement Notes (optional)</label>
                            <textarea id="repeat-placement-notes" name="placement_notes" class="form-control" rows="3" placeholder="Access, gate codes, preferred placement, deadlines"></textarea>
                        </div>

                        <div class="form-summary">
                            <h4 style="color: var(--primary); margin-bottom: 15px; text-align: center;">Review Your Information</h4>
                            <div style="background: var(--light-bg); padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                                <div id="repeatFormSummary"></div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" id="repeatSubmitBtn">
                            <i class="fas fa-paper-plane"></i>
                            Get Fast Quote
                        </button>

                        <p class="microcopy">Scheduled sanitation and site readiness support. Not emergency plumbing.</p>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary btn-step" data-step-action="prev">
                                <i class="fas fa-arrow-left"></i> Back
                            </button>
                        </div>
                    </div>
                </form>

                <div class="form-success" id="repeatFormSuccess">
                    <i class="fas fa-check-circle"></i>
                    <h3>Thank You!</h3>
                    <p>Your quote request has been submitted. A coordinator will contact you within 24 business hours.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TRACKING REQUIREMENTS ===== -->
    <section class="tracking-section">
        <div class="container">
            <div class="section-header">
                <h2>Tracking Requirements</h2>
                <p>Optimize to qualified submissions and confirmed schedules.</p>
            </div>

            <ul class="tracking-list">
                <li>Primary conversion: Fast quote form submission</li>
                <li>Secondary conversion: Qualified business call verified by QA</li>
                <li>Do not optimize to clicks, page views, scroll depth, or time on page.</li>
                <li>Optimize to qualified submissions and confirmed schedules.</li>
            </ul>
        </div>
    </section>

    <script>
        // Multi-Step Form Functionality
        class MultiStepForm {
            constructor(formId, summaryId, submitBtnId, successId) {
                this.form = document.getElementById(formId);
                this.summaryElement = document.getElementById(summaryId);
                this.submitBtn = document.getElementById(submitBtnId);
                this.successElement = document.getElementById(successId);
                this.steps = this.form.querySelectorAll('.form-step');
                this.panels = this.form.querySelectorAll('.form-step-panel');
                this.currentStep = 1;
                
                this.init();
            }
            
            init() {
                this.updateUI();
                this.attachEventListeners();
                this.setupDateValidation();
            }
            
            updateUI() {
                // Update step indicators
                this.steps.forEach(step => {
                    const stepNum = parseInt(step.getAttribute('data-step'));
                    step.classList.remove('active', 'completed');
                    
                    if (stepNum === this.currentStep) {
                        step.classList.add('active');
                    } else if (stepNum < this.currentStep) {
                        step.classList.add('completed');
                    }
                });
                
                // Update panels
                this.panels.forEach(panel => {
                    panel.classList.remove('active');
                    if (parseInt(panel.getAttribute('data-step-panel')) === this.currentStep) {
                        panel.classList.add('active');
                    }
                });
                
                // Show/hide submit button
                if (this.currentStep === 4) {
                    this.submitBtn.classList.add('active');
                    this.updateSummary();
                } else {
                    this.submitBtn.classList.remove('active');
                }
            }
            
            updateSummary() {
                const formData = new FormData(this.form);
                const summary = `
                    <p><strong>Business Name:</strong> ${formData.get('business_name') || ''}</p>
                    <p><strong>Contact Name:</strong> ${formData.get('contact_name') || ''}</p>
                    <p><strong>Email:</strong> ${formData.get('email') || ''}</p>
                    <p><strong>Phone:</strong> ${formData.get('phone') || ''}</p>
                    <p><strong>City:</strong> ${formData.get('city') || ''}</p>
                    <p><strong>Site Address:</strong> ${formData.get('site_address') || ''}</p>
                    <p><strong>Site Type:</strong> ${formData.get('site_type') || ''}</p>
                    <p><strong>Unit Count:</strong> ${formData.get('unit_count') || ''}</p>
                    <p><strong>Start Date:</strong> ${formData.get('start_date') || ''}</p>
                    <p><strong>End Date:</strong> ${formData.get('end_date') || ''}</p>
                    <p><strong>Servicing Frequency:</strong> ${formData.get('servicing_frequency') || ''}</p>
                    <p><strong>Placement Notes:</strong> ${formData.get('placement_notes') || 'None provided'}</p>
                `;
                
                if (this.summaryElement) {
                    this.summaryElement.innerHTML = summary;
                }
            }
            
            validateStep(step) {
                const panel = this.form.querySelector(`[data-step-panel="${step}"]`);
                const requiredFields = panel.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                        field.style.borderColor = '#dc2626';
                        field.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
                        
                        // Add error message
                        let errorMsg = field.parentNode.querySelector('.error-message');
                        if (!errorMsg) {
                            errorMsg = document.createElement('div');
                            errorMsg.className = 'error-message';
                            errorMsg.style.color = '#dc2626';
                            errorMsg.style.fontSize = '0.8rem';
                            errorMsg.style.marginTop = '5px';
                            errorMsg.textContent = 'This field is required';
                            field.parentNode.appendChild(errorMsg);
                        }
                    } else {
                        field.classList.remove('error');
                        field.style.borderColor = '';
                        field.style.boxShadow = '';
                        
                        // Remove error message
                        const errorMsg = field.parentNode.querySelector('.error-message');
                        if (errorMsg) {
                            errorMsg.remove();
                        }
                    }
                });
                
                return isValid;
            }
            
            nextStep() {
                if (!this.validateStep(this.currentStep)) {
                    return;
                }
                
                if (this.currentStep < 4) {
                    this.currentStep++;
                    this.updateUI();
                    
                    // Scroll to top of form
                    this.form.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
            
            prevStep() {
                if (this.currentStep > 1) {
                    this.currentStep--;
                    this.updateUI();
                    
                    // Scroll to top of form
                    this.form.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
            
            setupDateValidation() {
                const startDateInputs = this.form.querySelectorAll('input[name="start_date"]');
                const endDateInputs = this.form.querySelectorAll('input[name="end_date"]');
                
                // Set min date to today
                const today = new Date().toISOString().split('T')[0];
                startDateInputs.forEach(input => {
                    input.min = today;
                });
                
                // Handle end date validation based on start date
                startDateInputs.forEach(startDateInput => {
                    const endDateInput = this.form.querySelector('input[name="end_date"]');
                    if (endDateInput) {
                        startDateInput.addEventListener('change', function() {
                            endDateInput.min = this.value;
                            
                            // If end date is before start date, clear it
                            if (endDateInput.value && endDateInput.value < this.value) {
                                endDateInput.value = '';
                            }
                        });
                    }
                });
            }
            
            attachEventListeners() {
                // Step buttons
                const stepButtons = this.form.querySelectorAll('[data-step-action]');
                stepButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        const action = button.getAttribute('data-step-action');
                        if (action === 'next') {
                            this.nextStep();
                        } else if (action === 'prev') {
                            this.prevStep();
                        }
                    });
                });
                
                // Form submission
                this.form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    
                    if (!this.validateStep(this.currentStep)) {
                        return;
                    }
                    
                    // In a real implementation, you would submit the form here
                    // For now, we'll simulate a successful submission
                    this.showSuccess();
                });
            }
            
            showSuccess() {
                this.form.style.display = 'none';
                if (this.successElement) {
                    this.successElement.style.display = 'block';
                    this.successElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
            
            reset() {
                this.form.reset();
                this.currentStep = 1;
                this.updateUI();
                this.form.style.display = 'block';
                if (this.successElement) {
                    this.successElement.style.display = 'none';
                }
            }
        }
        
        // Sticky Bar Functionality
        class StickyBar {
            constructor() {
                this.stickyBar = document.getElementById('stickyBar');
                this.primaryBtn = document.getElementById('stickyPrimaryBtn');
                this.secondaryBtn = document.getElementById('stickySecondaryBtn');
                this.heroForm = document.getElementById('heroForm');
                this.formSubmitted = false;
                this.heroFormInView = false;
                
                this.init();
            }
            
            init() {
                this.updateLabels();
                this.attachEventListeners();
                this.setupIntersectionObserver();
                this.handleResize();
            }
            
            updateLabels() {
                if (this.formSubmitted) {
                    this.primaryBtn.textContent = 'Request Another Quote';
                    this.secondaryBtn.textContent = 'Call a Coordinator';
                } else if (this.heroFormInView) {
                    this.primaryBtn.textContent = 'Submit Quote Request';
                } else {
                    this.primaryBtn.textContent = 'Get Fast Quote';
                }
            }
            
            scrollToHeroForm() {
                this.heroForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            
            setupIntersectionObserver() {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach(entry => {
                            this.heroFormInView = entry.isIntersecting;
                            this.updateLabels();
                        });
                    },
                    { threshold: 0.3 }
                );
                
                if (this.heroForm) {
                    observer.observe(this.heroForm);
                }
            }
            
            handleResize() {
                window.addEventListener('resize', () => {
                    if (window.innerWidth <= 992) {
                        this.stickyBar.classList.add('visible');
                    } else {
                        this.stickyBar.classList.remove('visible');
                    }
                });
            }
            
            attachEventListeners() {
                // Primary button click
                if (this.primaryBtn) {
                    this.primaryBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        
                        if (this.formSubmitted) {
                            // Reset all forms
                            heroFormHandler.reset();
                            repeatFormHandler.reset();
                            this.formSubmitted = false;
                            this.updateLabels();
                            this.scrollToHeroForm();
                        } else if (this.heroFormInView) {
                            // Trigger form submission if on last step
                            const currentStep = heroFormHandler.currentStep;
                            if (currentStep === 4) {
                                heroFormHandler.form.requestSubmit();
                            } else {
                                // Otherwise, go to next step
                                heroFormHandler.nextStep();
                            }
                        } else {
                            this.scrollToHeroForm();
                        }
                    });
                }
                
                // Secondary button click
                if (this.secondaryBtn) {
                    this.secondaryBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        window.location.href = 'tel:8884807473';
                    });
                }
            }
            
            setFormSubmitted() {
                this.formSubmitted = true;
                this.updateLabels();
            }
        }
        
        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize multi-step forms
            const heroFormHandler = new MultiStepForm('heroQuoteForm', 'formSummary', 'heroSubmitBtn', 'heroFormSuccess');
            const repeatFormHandler = new MultiStepForm('repeatQuoteForm', 'repeatFormSummary', 'repeatSubmitBtn', 'repeatFormSuccess');
            
            // Initialize sticky bar
            const stickyBar = new StickyBar();
            
            // Make handlers available globally for sticky bar
            window.heroFormHandler = heroFormHandler;
            window.stickyBar = stickyBar;
            
            // Override form success to update sticky bar
            const originalShowSuccess = heroFormHandler.showSuccess;
            heroFormHandler.showSuccess = function() {
                originalShowSuccess.call(this);
                stickyBar.setFormSubmitted();
            };
            
            const originalRepeatShowSuccess = repeatFormHandler.showSuccess;
            repeatFormHandler.showSuccess = function() {
                originalRepeatShowSuccess.call(this);
                stickyBar.setFormSubmitted();
            };
            
            // Set initial mobile state
            if (window.innerWidth <= 992) {
                document.getElementById('stickyBar').classList.add('visible');
            }
        });
    </script>

    <?php wp_footer(); ?>
</body>

</html>