<?php
/**
 * Template Name: Fire Extinguisher Thank You
 * Description: Thank you page for fire extinguisher inspection requests
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Received | Fire Extinguisher Inspection |
        <?php bloginfo('name'); ?>
    </title>
    
    <link rel="canonical" href="<?php echo esc_url(home_url('/l/fire-extinguisher/thank-you')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
    
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <style>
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
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
        }

        .thank-you-hero {
            min-height: 70vh;
            background:
                linear-gradient(135deg,
                    rgba(13, 45, 68, 0.92) 0%,
                    rgba(30, 74, 99, 0.88) 50%,
                    rgba(5, 20, 31, 0.95) 100%),
                url('https://pipeproof.com/wp-content/uploads/2026/01/Gemini_Generated_Image_j9ppqej9ppqej9pp.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            margin-top: calc(-1 * var(--header-height));
            padding: calc(var(--header-height) + 40px) 0 80px;
        }

        .thank-you-card {
            background: var(--white);
            border-radius: 24px;
            padding: 50px;
            box-shadow: var(--shadow-hover);
            border: 1px solid rgba(225, 229, 235, 0.5);
            position: relative;
            overflow: hidden;
        }

        .thank-you-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-secondary);
        }

        h1 {
            font-size: 2.6rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--primary);
            margin-bottom: 16px;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin: 28px 0 12px;
        }

        p {
            font-size: 1rem;
            color: var(--light-text);
            margin-bottom: 12px;
        }

        .reassurance {
            font-size: 1.05rem;
            color: var(--dark-text);
            font-weight: 500;
        }

        .steps {
            background: var(--light-bg);
            border-radius: 16px;
            padding: 20px 24px;
            border: 1px solid var(--border);
        }

        .steps ol {
            margin-left: 20px;
            color: var(--dark-text);
        }

        .steps li {
            margin: 10px 0;
            font-weight: 400;
        }

        .response-time {
            background: rgba(255, 215, 0, 0.12);
            border: 1px solid rgba(13, 45, 68, 0.15);
            border-radius: 14px;
            padding: 16px 18px;
            color: var(--primary);
        }

        .reminder {
            font-size: 0.9rem;
            color: var(--light-text);
        }

        .small-note {
            font-size: 0.85rem;
            color: var(--light-text);
        }

        .ref-id {
            margin-top: 10px;
            font-size: 0.9rem;
            color: var(--dark-text);
            background: var(--light-bg);
            border-radius: 10px;
            padding: 10px 12px;
            display: inline-block;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 22px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
            margin-top: 14px;
        }

        .btn:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }

        .tiny-footer {
            margin-top: 36px;
            font-size: 0.75rem;
            text-align: center;
        }

        .tiny-footer a {
            color: var(--light-text);
            text-decoration: none;
        }

        .tiny-footer a:hover {
            color: var(--primary);
        }

        @media (max-width: 768px) {
            .thank-you-card {
                padding: 32px 24px;
            }

            h1 {
                font-size: 2rem;
            }
        }
    </style>
    
    
    <style>
        input.text,
        input.title,
        input[type=email],
        input[type=password],
        input[type=tel],
        input[type=text],
        select,
        textarea {
            background-color: #fff;
            border: 1px solid #bbb;
            padding: 12px;
            color: #4e4e4e;
        }

        /* ===== ENHANCED CSS RESET & VARIABLES ===== */
    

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
            background: var(--secondary);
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
            background: transparent;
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

    <section class="thank-you-hero">
        <div class="container">
            <div class="thank-you-card">
                <h1>Thank you — your inspection request has been received.</h1>
                <p class="reassurance">A compliance specialist will review your details and contact you shortly.</p>

                <h2>What happens next</h2>
                <div class="steps">
                    <ol>
                        <li>We confirm your location and requirements</li>
                        <li>We contact you to schedule a convenient time</li>
                        <li>You receive inspection documentation suitable for audits and compliance</li>
                    </ol>
                </div>

                <h2>Expected response time</h2>
                <div class="response-time">
                    During business hours: within 1 business day.<br>After hours: next business day.
                </div>

                <p class="reminder" style="margin-top: 16px;">
                    This request is for testing and certification, not emergency fire response.
                </p>

                <p class="small-note"><strong>Need to update your request?</strong> Call our compliance team at
                    <strong>(888) 480-7473</strong>.</p>

                <?php if (!empty($_GET['ref'])) : ?>
                    <p class="ref-id">Reference ID: <strong><?php echo esc_html(wp_unslash($_GET['ref'])); ?></strong></p>
                <?php endif; ?>

                <p>
                    <a class="btn" href="<?php echo esc_url(home_url('/l/fire-extinguisher')); ?>">
                        Submit another request
                    </a>
                </p>

                <footer class="tiny-footer">
                    <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a>
                </footer>
            </div>
        </div>
    </section>
    
       <?php include get_template_directory() . '/IRIS/footer-general.php'; ?>

    <!-- Google Ads conversion tag fires here -->
    
    <!-- Google tag (gtag.js) --> <amp-analytics type="gtag" data-credentials="include"> <script type="application/json"> { "vars": { "gtag_id": "AW-17636529213", "config": { "AW-17636529213": { "groups": "default" } } }, "triggers": { } } </script> </amp-analytics>

    <?php wp_footer(); ?>
</body>

</html>
