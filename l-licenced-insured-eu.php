<?php
/**
 * Template Name: PPC - Licensed & Insured Emergency Plumbing UAE
 * Description: UAE-centered ProofResponse emergency plumbing landing page focused on licensing and insurance protection.
 */

$page_title = 'Licensed & Insured Emergency Plumbing UAE';
$meta_title = 'Licensed & Insured Emergency Plumbing UAE | ProofResponse';
$hero_title = 'LICENSED & INSURED EMERGENCY SERVICES';
$hero_subtitle = 'Professional protection for your home and peace of mind during plumbing emergencies across the UAE.';
$hero_trust = '24/7 Emergency Response • Licensed Master Plumbers';
$phone_href = '+1-888-256-8750';
$phone_display = '1-888-256-8750';
$hero_cta = 'Call Now 1-888-256-8750';
$section_one_title = 'Why Proper Licensing & Insurance Matters';
$info_cards = [
    [
        'icon' => 'fas fa-graduation-cap',
        'title' => 'Why Licensing Matters',
        'items' => [
            'Verified training and expertise',
            'Knowledge of local building codes',
            'Adherence to safety standards',
            'Legal accountability for work performed',
            'Ability to obtain proper permits',
        ],
        'warning' => 'Unlicensed work can create legal liabilities and may affect your insurance coverage',
    ],
    [
        'icon' => 'fas fa-user-shield',
        'title' => 'Why Insurance Protects You',
        'items' => [
            'Comprehensive liability coverage for accidents',
            'Worker protection for injuries',
            'Property damage protection',
            'Proof of coverage for insurance claims',
            'Financial protection against errors',
        ],
        'warning' => 'Without proper insurance, you could be liable for thousands in damages',
    ],
];
$protection_items = [
    ['icon' => 'fas fa-file-contract', 'title' => 'Proper Documentation', 'copy' => 'All work documented for insurance claims'],
    ['icon' => 'fas fa-home', 'title' => 'Home Protection', 'copy' => 'Your property is covered against damage'],
    ['icon' => 'fas fa-balance-scale', 'title' => 'Legal Compliance', 'copy' => 'All work meets municipal requirements'],
    ['icon' => 'fas fa-handshake', 'title' => 'Peace of Mind', 'copy' => 'Verified professionals you can trust'],
];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>
    <meta name="description" content="Licensed and insured emergency plumbing help across the UAE for major leaks, burst pipes, water heater failure, drain blockages, water loss, frozen pipes, and other urgent plumbing situations.">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
    <style>
        :root {
            --primary: #0d2d44;
            --primary-light: #1a4e6d;
            --secondary: #ffd700;
            --secondary-light: #fcd34d;
            --dark-bg: #05141f;
            --light-bg: #f4f7f9;
            --white: #ffffff;
            --text-dark: #17212b;
            --accent-border: #dbe4ea;
            --shadow: 0 18px 40px rgba(6, 25, 38, 0.12);
            --shadow-lg: 0 24px 50px rgba(6, 25, 38, 0.16);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background:
                radial-gradient(circle at top left, rgba(255, 215, 0, 0.18), transparent 28%),
                radial-gradient(circle at top right, rgba(31, 138, 168, 0.14), transparent 24%),
                var(--white);
            overflow-x: hidden;
            padding-top: 80px;
            padding-bottom: 92px;
        }

        .licensed-insured-uae-page .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            text-align: center;
            padding: 20px 15px 30px;
            position: relative;
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .licensed-insured-uae-page .hero-content {
            max-width: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        @media (max-height: 600px) {
            .licensed-insured-uae-page .hero {
                min-height: auto;
                padding: 40px 15px 30px;
            }
        }

        .licensed-insured-uae-page .certification-badges {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .licensed-insured-uae-page .badge {
            background: rgba(255, 255, 255, 0.14);
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 700;
            border: 2px solid var(--secondary);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .licensed-insured-uae-page .badge i {
            color: var(--secondary);
        }

        .licensed-insured-uae-page .hero h1 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            color: var(--secondary);
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0 5px;
        }

        .licensed-insured-uae-page .hero-subheadline {
            font-size: 0.95rem;
            color: #e2e8f0;
            max-width: 100%;
            margin: 0 auto 15px;
            font-weight: 500;
            padding: 0 10px;
        }

        .licensed-insured-uae-page .hero-cta {
            background: var(--secondary);
            color: var(--dark-bg);
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 50px;
            font-size: 1.25rem;
            font-weight: 800;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            width: 90%;
            max-width: 320px;
            margin: 0 auto;
        }

        .licensed-insured-uae-page .hero-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
        }

        .licensed-insured-uae-page .phone-display {
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
            margin: 18px 0 0;
            background: rgba(0, 0, 0, 0.2);
            padding: 10px 20px;
            border-radius: 10px;
            display: inline-block;
        }

        .licensed-insured-uae-page .trust-line {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.9rem;
            color: #cbd5e1;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .licensed-insured-uae-page section {
            padding: 40px 15px;
            max-width: 800px;
            margin: 0 auto;
        }

        .licensed-insured-uae-page .section-title {
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--primary);
            text-align: center;
        }

        .licensed-insured-uae-page .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: var(--secondary);
            margin: 12px auto 22px;
            border-radius: 2px;
        }

        .licensed-insured-uae-page .info-cards {
            display: flex;
            flex-direction: column;
            gap: 22px;
            margin: 28px 0;
        }

        .licensed-insured-uae-page .info-card,
        .licensed-insured-uae-page .protection-item {
            background: var(--light-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
        }

        .licensed-insured-uae-page .info-card {
            padding: 24px;
            border-left: 5px solid var(--secondary);
        }

        .licensed-insured-uae-page .info-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .licensed-insured-uae-page .info-card h3 i {
            color: var(--secondary);
        }

        .licensed-insured-uae-page ul {
            list-style: none;
            margin-bottom: 20px;
        }

        .licensed-insured-uae-page li {
            margin-bottom: 12px;
            position: relative;
            padding-left: 30px;
            font-weight: 500;
        }

        .licensed-insured-uae-page li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--secondary);
            font-size: 1.2rem;
            font-weight: 800;
        }

        .licensed-insured-uae-page .warning-note {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0 0;
            font-weight: 600;
            color: #856404;
        }

        .licensed-insured-uae-page .inline-cta {
            background: var(--secondary);
            color: var(--dark-bg);
            padding: 16px 35px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            font-weight: 800;
            margin: 20px 0;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1.05rem;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
        }

        .licensed-insured-uae-page .inline-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.6);
        }

        .licensed-insured-uae-page .protection-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin: 30px 0;
        }

        .licensed-insured-uae-page .protection-item {
            padding: 22px;
            border: 2px solid #e2e8f0;
            text-align: center;
            transition: all 0.3s ease;
        }

        .licensed-insured-uae-page .protection-item:hover {
            border-color: var(--secondary);
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .licensed-insured-uae-page .protection-item i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .licensed-insured-uae-page .protection-item h4 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .licensed-insured-uae-page .final-cta {
            text-align: center;
            background: linear-gradient(135deg, rgba(13, 45, 68, 0.05), rgba(31, 138, 168, 0.08));
            border-radius: 20px;
            padding: 28px 20px;
        }

        .licensed-insured-uae-page .final-cta h3 {
            color: var(--primary);
            margin-bottom: 14px;
            font-size: 1.35rem;
        }

        .licensed-insured-uae-page .final-cta p {
            color: var(--text-dark);
            margin-bottom: 0;
        }

        @media (min-width: 768px) {
            .licensed-insured-uae-page .hero {
                padding: 60px 20px 40px;
                min-height: auto;
                display: block;
            }

            .licensed-insured-uae-page .hero h1 {
                font-size: 2.6rem;
                max-width: 800px;
            }

            .licensed-insured-uae-page .hero-subheadline {
                font-size: 1.25rem;
                max-width: 700px;
            }

            .licensed-insured-uae-page .hero-cta {
                padding: 18px 48px;
                font-size: 1.6rem;
                width: auto;
                max-width: none;
            }

            .licensed-insured-uae-page .phone-display {
                font-size: 1.65rem;
            }

            .licensed-insured-uae-page .section-title {
                font-size: 2rem;
            }

            .licensed-insured-uae-page .info-card {
                padding: 28px;
            }

            .licensed-insured-uae-page .info-cards {
                flex-direction: row;
            }

            .licensed-insured-uae-page .info-card {
                flex: 1;
            }

            .licensed-insured-uae-page .protection-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }

            .licensed-insured-uae-page .protection-item {
                padding: 25px;
            }
        }

        @media (min-width: 1101px) {
            .licensed-insured-uae-page .protection-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 767px) {
            .licensed-insured-uae-page .hero {
                min-height: 80vh;
                padding: 30px 15px 40px;
            }

            .licensed-insured-uae-page .hero h1 {
                font-size: 1.8rem;
            }

            .licensed-insured-uae-page .hero-subheadline {
                font-size: 1rem;
            }

            .licensed-insured-uae-page .hero-cta {
                font-size: 1.35rem;
                padding: 16px 30px;
            }

            .licensed-insured-uae-page .certification-badges {
                flex-direction: column;
                align-items: center;
            }

            .licensed-insured-uae-page .badge {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .licensed-insured-uae-page section {
                padding: 40px 15px;
            }
        }

        @media (max-width: 350px) {
            .licensed-insured-uae-page .hero h1 {
                font-size: 1.6rem;
            }

            .licensed-insured-uae-page .hero-cta {
                font-size: 1.15rem;
                padding: 14px 24px;
            }
        }

        .licensed-insured-uae-page .text-center { text-align: center; }
        .licensed-insured-uae-page .mb-15 { margin-bottom: 15px; }
        .licensed-insured-uae-page .mb-20 { margin-bottom: 20px; }
        .licensed-insured-uae-page .mb-30 { margin-bottom: 30px; }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include get_template_directory() . '/header-general.php'; ?>

<div class="licensed-insured-uae-page">
    <section class="hero">
        <div class="hero-content">
            <div class="certification-badges">
                <div class="badge"><i class="fas fa-shield-halved"></i>Licensed</div>
                <div class="badge"><i class="fas fa-user-check"></i>Insured</div>
            </div>

            <h1><?php echo esc_html($hero_title); ?></h1>
            <p class="hero-subheadline"><?php echo esc_html($hero_subtitle); ?></p>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="hero-cta"><?php echo esc_html($hero_cta); ?></a>
            <div class="phone-display"><?php echo esc_html($phone_display); ?></div>
            <div class="trust-line">
                <p><?php echo esc_html($hero_trust); ?></p>
            </div>
        </div>
    </section>

    <section>
        <h2 class="section-title"><?php echo esc_html($section_one_title); ?></h2>
        <p class="text-center mb-30">Don't risk your home and safety with unlicensed contractors</p>

        <div class="info-cards">
            <?php foreach ($info_cards as $card) : ?>
                <div class="info-card">
                    <h3><i class="<?php echo esc_attr($card['icon']); ?>"></i><?php echo esc_html($card['title']); ?></h3>
                    <ul>
                        <?php foreach ($card['items'] as $item) : ?>
                            <li><?php echo esc_html($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="warning-note">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?php echo esc_html($card['warning']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="protection-grid">
            <?php foreach ($protection_items as $item) : ?>
                <div class="protection-item">
                    <i class="<?php echo esc_attr($item['icon']); ?>"></i>
                    <h4><?php echo esc_html($item['title']); ?></h4>
                    <p><?php echo esc_html($item['copy']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="final-cta">
            <h3>Don't Compromise on Safety</h3>
            <p class="mb-20">Emergency situations require properly licensed and insured professionals. Protect your home and your family.</p>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Us <?php echo esc_html($phone_display); ?></a>
        </div>
    </section>
</div>

<?php include get_template_directory() . '/footer-general.php'; ?>
<?php wp_footer(); ?>
</body>
</html>
