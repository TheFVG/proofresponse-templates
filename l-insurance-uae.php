<?php
/**
 * Template Name: PPC - Insurance Documentation Support UAE
 * Description: ProofResponse UAE insurance documentation landing page for emergency plumbing claims support.
 */

$page_title = 'Insurance Documentation Support UAE';
$meta_title = 'Insurance Documentation Support UAE | ProofResponse';
$hero_title = 'Insurance Documentation Support';
$hero_subtitle = 'Professional documentation for your insurance claims. We provide everything you need for a smooth claims process in the UAE.';
$hero_support = 'Professional Documentation • Insurance-Ready Reports • 24/7 Emergency Support';
$phone_href = '+1-888-256-8750';
$phone_display = '+1-888-256-8750';
$hero_cta = 'Call Now for Documentation Help';
$section_one_title = 'Complete Insurance Documentation Package';
$section_one_subtitle = 'Everything you need for a successful insurance claim, provided by our licensed professionals';
$document_cards = [
    [
        'icon' => 'fas fa-camera',
        'title' => 'Comprehensive Photos',
        'intro' => 'Detailed visual documentation of all work and conditions:',
        'items' => [
            'Before and after repair photos',
            'Close-ups of damage areas',
            'Overall condition documentation',
            'Time-stamped images',
            'High-resolution digital copies',
        ],
    ],
    [
        'icon' => 'fas fa-clipboard-list',
        'title' => 'Detailed Notes',
        'intro' => 'Professional observations and documentation:',
        'items' => [
            'Condition assessments',
            'Cause of damage analysis',
            'Safety observations',
            'Repair recommendations',
            'Professional certifications',
        ],
    ],
    [
        'icon' => 'fas fa-file-invoice',
        'title' => 'Work Summaries',
        'intro' => 'Complete repair documentation:',
        'items' => [
            'Detailed repair descriptions',
            'Materials used (brands, grades)',
            'Labour hours and procedures',
            'Code compliance notes',
            'Warranty information',
        ],
    ],
];
$notes_items = [
    ['icon' => 'fas fa-search', 'title' => 'Condition Assessment', 'copy' => 'Detailed notes on pre-existing conditions and new damage.'],
    ['icon' => 'fas fa-exclamation-triangle', 'title' => 'Cause Analysis', 'copy' => 'Professional determination of damage cause and contributing factors.'],
    ['icon' => 'fas fa-tools', 'title' => 'Repair Methodology', 'copy' => 'Step-by-step documentation of repair procedures and materials used.'],
    ['icon' => 'fas fa-shield-alt', 'title' => 'Safety & Compliance', 'copy' => 'Notes on safety measures taken and building code compliance.'],
];
$summary_items = [
    ['icon' => 'fas fa-wrench', 'title' => 'Repair Details', 'copy' => 'Complete description of all work performed, including specific procedures, techniques used, and materials installed. Each step documented for insurance verification.'],
    ['icon' => 'fas fa-dollar-sign', 'title' => 'Cost Breakdown', 'copy' => 'Itemized listing of all costs including materials, labour, equipment, and any additional charges. Presented in insurance-preferred format.'],
    ['icon' => 'fas fa-certificate', 'title' => 'Professional Credentials', 'copy' => 'Documentation of technician licenses, certifications, and insurance coverage. Proof that work was performed by qualified professionals.'],
];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>
    <meta name="description" content="Professional insurance documentation support for emergency plumbing claims in the UAE, including photos, notes, work summaries, and insurance-ready reports.">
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

        .insurance-docs-uae-page .hero {
            padding: 24px 15px 10px;
        }

        .insurance-docs-uae-page .hero-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(244, 247, 249, 0.96));
            border: 1px solid rgba(219, 228, 234, 0.95);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 28px 20px;
        }

        .insurance-docs-uae-page .hero-panel::before,
        .insurance-docs-uae-page .hero-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .insurance-docs-uae-page .hero-panel::before {
            width: 220px;
            height: 220px;
            background: rgba(255, 215, 0, 0.12);
            top: -120px;
            right: -70px;
        }

        .insurance-docs-uae-page .hero-panel::after {
            width: 170px;
            height: 170px;
            background: rgba(31, 138, 168, 0.1);
            bottom: -90px;
            left: -60px;
        }

        .insurance-docs-uae-page .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            text-align: center;
        }

        .insurance-docs-uae-page .hero h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            color: var(--primary);
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0 5px;
        }

        .insurance-docs-uae-page .hero-subheadline {
            font-size: 1.2rem;
            color: var(--text-dark);
            max-width: 100%;
            margin: 0 auto 18px;
            font-weight: 500;
            padding: 0 10px;
        }

        .insurance-docs-uae-page .hero-support-line {
            font-size: 0.95rem;
            color: var(--primary);
            font-weight: 700;
            letter-spacing: 0.02em;
            margin-bottom: 18px;
        }

        .insurance-docs-uae-page .phone-display {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin: 18px 0;
            letter-spacing: 1px;
        }

        .insurance-docs-uae-page .hero-cta {
            background: var(--secondary);
            color: var(--dark-bg);
            text-decoration: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 1.4rem;
            font-weight: 800;
            display: inline-block;
            box-shadow: 0 4px 20px rgba(251, 191, 36, 0.5);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            margin: 15px 0 22px;
        }

        .insurance-docs-uae-page .hero-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(251, 191, 36, 0.6);
        }

        .insurance-docs-uae-page .trust-line {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid rgba(13, 45, 68, 0.12);
            font-size: 0.95rem;
            color: var(--text-dark);
        }

        .insurance-docs-uae-page .content-section {
            padding: 50px 15px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .insurance-docs-uae-page .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--primary);
            text-align: center;
        }

        .insurance-docs-uae-page .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: var(--secondary);
            margin: 15px auto 25px;
            border-radius: 2px;
        }

        .insurance-docs-uae-page .section-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
            font-size: 1.1rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .insurance-docs-uae-page .documentation-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
            margin: 40px 0;
        }

        .insurance-docs-uae-page .doc-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .insurance-docs-uae-page .doc-card:hover {
            border-color: var(--secondary);
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .insurance-docs-uae-page .doc-icon {
            width: 70px;
            height: 70px;
            background: var(--light-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: var(--primary);
            border: 2px solid var(--secondary);
        }

        .insurance-docs-uae-page .doc-card h3,
        .insurance-docs-uae-page .notes-section h3,
        .insurance-docs-uae-page .summary-section h3,
        .insurance-docs-uae-page .why-section h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }

        .insurance-docs-uae-page .doc-card h3 {
            font-size: 1.3rem;
        }

        .insurance-docs-uae-page .doc-card p,
        .insurance-docs-uae-page .notes-section p,
        .insurance-docs-uae-page .summary-section p,
        .insurance-docs-uae-page .why-section p {
            color: var(--text-dark);
        }

        .insurance-docs-uae-page .doc-card ul {
            list-style: none;
            text-align: left;
            margin: 20px 0 0 0;
        }

        .insurance-docs-uae-page .doc-card li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 25px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .insurance-docs-uae-page .doc-card li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--secondary);
            font-size: 1rem;
            font-weight: 800;
        }

        .insurance-docs-uae-page .notes-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 30px;
            border-radius: 15px;
            margin: 40px 0;
            border: 2px solid var(--secondary);
        }

        .insurance-docs-uae-page .notes-section h3 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .insurance-docs-uae-page .notes-section h3 i,
        .insurance-docs-uae-page .summary-section h3 i,
        .insurance-docs-uae-page .summary-item h4 i,
        .insurance-docs-uae-page .note-item i {
            color: var(--secondary);
        }

        .insurance-docs-uae-page .notes-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin: 25px 0;
        }

        .insurance-docs-uae-page .note-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .insurance-docs-uae-page .summary-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin: 40px 0;
            border: 2px solid var(--primary-light);
            box-shadow: var(--shadow-lg);
        }

        .insurance-docs-uae-page .summary-section h3 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .insurance-docs-uae-page .summary-item {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .insurance-docs-uae-page .summary-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .insurance-docs-uae-page .summary-item h4 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .insurance-docs-uae-page .inline-cta {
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
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
        }

        .insurance-docs-uae-page .inline-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.6);
        }

        .insurance-docs-uae-page .why-section {
            margin: 40px 0;
            text-align: center;
        }

        .insurance-docs-uae-page .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            font-weight: 600;
            color: #856404;
            text-align: left;
        }

        .insurance-docs-uae-page .warning-box i {
            margin-right: 10px;
            color: #ffc107;
        }

        .insurance-docs-uae-page .bottom-cta {
            text-align: center;
            margin-top: 10px;
        }

        .insurance-docs-uae-page .phone-display.bottom {
            font-size: 1.8rem;
            margin: 25px 0;
            color: var(--primary);
            background: var(--light-bg);
            padding: 12px 25px;
            border-radius: 10px;
            display: inline-block;
            font-weight: 800;
        }

        .insurance-docs-uae-page .sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: var(--primary);
            padding: 16px;
            text-align: center;
            z-index: 1000;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.15);
            border-top: 3px solid var(--secondary);
        }

        .insurance-docs-uae-page .sticky-footer a {
            color: white;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.1rem;
            display: block;
            letter-spacing: 0.5px;
        }

        @media (min-width: 768px) {
            .insurance-docs-uae-page .hero {
                padding: 34px 20px 10px;
            }

            .insurance-docs-uae-page .hero-panel {
                padding: 40px 36px;
                border-radius: 34px;
            }

            .insurance-docs-uae-page .hero h1 {
                font-size: 2.8rem;
                max-width: 800px;
            }

            .insurance-docs-uae-page .hero-subheadline {
                font-size: 1.4rem;
                max-width: 700px;
            }

            .insurance-docs-uae-page .phone-display {
                font-size: 2.4rem;
            }

            .insurance-docs-uae-page .hero-cta {
                padding: 20px 50px;
                font-size: 1.7rem;
            }

            .insurance-docs-uae-page .section-title {
                font-size: 2.2rem;
            }

            .insurance-docs-uae-page .documentation-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .insurance-docs-uae-page .notes-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .insurance-docs-uae-page .notes-section,
            .insurance-docs-uae-page .summary-section {
                padding: 40px;
            }
        }

        @media (max-width: 767px) {
            .insurance-docs-uae-page .hero {
                padding: 20px 15px 10px;
            }

            .insurance-docs-uae-page .hero h1 {
                font-size: 1.8rem;
            }

            .insurance-docs-uae-page .hero-subheadline {
                font-size: 1rem;
            }

            .insurance-docs-uae-page .hero-cta {
                font-size: 1.35rem;
                padding: 16px 30px;
            }

            .insurance-docs-uae-page .phone-display {
                font-size: 1.8rem;
            }

            .insurance-docs-uae-page .content-section {
                padding: 40px 15px;
            }
        }

        @media (max-width: 350px) {
            .insurance-docs-uae-page .hero h1 {
                font-size: 1.6rem;
            }

            .insurance-docs-uae-page .hero-cta {
                font-size: 1.15rem;
                padding: 14px 24px;
            }
        }

        .insurance-docs-uae-page .text-center { text-align: center; }
        .insurance-docs-uae-page .mb-15 { margin-bottom: 15px; }
        .insurance-docs-uae-page .mb-20 { margin-bottom: 20px; }
        .insurance-docs-uae-page .mb-30 { margin-bottom: 30px; }
        .insurance-docs-uae-page .mt-25 { margin-top: 25px; }
        .insurance-docs-uae-page .mt-30 { margin-top: 30px; }
        .insurance-docs-uae-page .highlight { color: var(--primary); font-weight: 700; }
        .insurance-docs-uae-page .nowrap { white-space: nowrap; }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include get_template_directory() . '/header-general.php'; ?>

<div class="insurance-docs-uae-page">
    <section class="hero">
        <div class="hero-panel">
            <div class="hero-content">
                <h1><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subheadline"><?php echo esc_html($hero_subtitle); ?></p>
                <a href="tel:<?php echo esc_attr($phone_href); ?>" class="hero-cta"><?php echo esc_html($hero_cta); ?></a>
                <a href="tel:<?php echo esc_attr($phone_href); ?>" class="phone-display">
                    <i class="fas fa-phone"></i> <?php echo esc_html($phone_display); ?>
                </a>
                <div class="trust-line">
                    <p><?php echo esc_html($hero_support); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <h2 class="section-title"><?php echo esc_html($section_one_title); ?></h2>
        <p class="section-subtitle"><?php echo esc_html($section_one_subtitle); ?></p>

        <div class="documentation-grid">
            <?php foreach ($document_cards as $card) : ?>
                <div class="doc-card">
                    <div class="doc-icon"><i class="<?php echo esc_attr($card['icon']); ?>"></i></div>
                    <h3><?php echo esc_html($card['title']); ?></h3>
                    <p><?php echo esc_html($card['intro']); ?></p>
                    <ul>
                        <?php foreach ($card['items'] as $item) : ?>
                            <li><?php echo esc_html($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="notes-section">
            <h3><i class="fas fa-sticky-note"></i> Professional Notes & Documentation</h3>
            <p class="mb-20">Our technicians provide detailed, insurance-ready notes that clearly document the situation and repairs.</p>

            <div class="notes-grid">
                <?php foreach ($notes_items as $note) : ?>
                    <div class="note-item">
                        <i class="<?php echo esc_attr($note['icon']); ?>"></i>
                        <div>
                            <strong><?php echo esc_html($note['title']); ?></strong>
                            <p><?php echo esc_html($note['copy']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="summary-section">
            <h3><i class="fas fa-file-alt"></i> Comprehensive Work Summaries</h3>
            <p>Detailed reports that insurance adjusters require for claim processing:</p>

            <?php foreach ($summary_items as $summary) : ?>
                <div class="summary-item">
                    <h4><i class="<?php echo esc_attr($summary['icon']); ?>"></i><?php echo esc_html($summary['title']); ?></h4>
                    <p><?php echo esc_html($summary['copy']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="why-section">
            <div class="warning-box">
                <i class="fas fa-exclamation-circle"></i>
                <strong>Important:</strong> Proper documentation can be the difference between a successful claim and a denial. Many claims are delayed or denied due to insufficient documentation from unlicensed contractors.
            </div>

            <h3 class="mb-20">Ready for Professional Documentation?</h3>
            <p class="mb-30">Our licensed professionals provide insurance-ready documentation that helps ensure your claim is processed smoothly and efficiently.</p>

            <div class="phone-display bottom">
                <i class="fas fa-phone"></i> <?php echo esc_html($phone_display); ?>
            </div>

            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call for Insurance Documentation Support</a>
        </div>
    </section>

    <div class="sticky-footer">
        <a href="tel:<?php echo esc_attr($phone_href); ?>">TAP TO CALL FOR INSURANCE DOCUMENTATION</a>
    </div>
</div>

<?php include get_template_directory() . '/footer-general.php'; ?>
<?php wp_footer(); ?>
</body>
</html>
