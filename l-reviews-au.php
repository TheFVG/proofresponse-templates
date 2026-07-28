<?php
/**
 * Template Name: PPC - 5 Star Emergency Plumbing Reviews Australia
 * Description: Australia-centered ProofResponse review-focused emergency plumbing landing page.
 */

$page_title = '5 Star Emergency Plumbing Reviews Australia';
$meta_title = '5 Star Emergency Plumbing Reviews Australia | ProofResponse';
$hero_title = 'Trusted by Homeowners in Emergencies';
$hero_subtitle = 'Real customer experiences from urgent plumbing calls handled with speed, clarity, and care across Australia.';
$hero_location = 'Emergency Plumbing Response';
$hero_phone_display = '1-888-256-8750';
$phone_href = '+1-888-256-8750';
$hero_cta = 'Call Now';
$trust_line = 'Over 2,500 emergency calls handled with 5-star service';
$section_title = 'Real Customers, Real Emergencies';
$section_subtitle = 'Read what homeowners say about their emergency plumbing experiences with ProofResponse';
$reviews = [
    ['text' => 'Burst pipe at 2 AM. ProofResponse had someone at my door in 45 minutes. Lifesavers!', 'author' => 'Michael B., Sydney', 'date' => 'Emergency call: Burst Pipe'],
    ['text' => 'Professional, calm, and clear during the most stressful plumbing emergency of my life.', 'author' => 'Jennifer L., Melbourne', 'date' => 'Emergency call: Sewer Backup'],
    ['text' => 'Exactly what you want during an emergency - fast, competent, and reasonably priced.', 'author' => 'David W., Brisbane', 'date' => 'Emergency call: Water Heater Failure'],
    ['text' => 'Kitchen flooded on a public holiday. They told me exactly how to stop the water damage while dispatching help.', 'author' => 'Sarah K., Perth', 'date' => 'Emergency call: Kitchen Flood'],
    ['text' => 'No water on Christmas Eve. Called ProofResponse and had running water in under 2 hours. Amazing service!', 'author' => 'Robert M., Adelaide', 'date' => 'Emergency call: No Water'],
    ['text' => 'Basement flooding at midnight. The dispatcher stayed on the line with me until help arrived. 10/10', 'author' => 'Amanda T., Canberra', 'date' => 'Emergency call: Basement Flood'],
    ['text' => 'Toilet overflow was destroying my bathroom. ProofResponse had it fixed in 90 minutes flat.', 'author' => 'James P., Hobart', 'date' => 'Emergency call: Toilet Overflow'],
    ['text' => 'Gas leak scare. They coordinated with emergency services and had a certified plumber there immediately.', 'author' => 'Lisa C., Darwin', 'date' => 'Emergency call: Gas Leak'],
    ['text' => 'Weekend emergency - no extra fees. Honest pricing and exceptional service when I needed it most.', 'author' => 'Thomas R., Gold Coast', 'date' => 'Emergency call: Weekend Repair'],
    ['text' => 'From panic to peace in one phone call. These people know how to handle emergencies properly.', 'author' => 'Michelle D., Newcastle', 'date' => 'Emergency call: Multiple Issues'],
];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>
    <meta name="description" content="Read real customer reviews from ProofResponse emergency plumbing calls across Australia, including burst pipes, sewer backups, water heater failures, floods, and urgent repairs.">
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

        .reviews-page .hero {
            padding: 24px 15px 10px;
            position: relative;
        }

        .reviews-page .hero-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(244, 247, 249, 0.96));
            border: 1px solid rgba(219, 228, 234, 0.95);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 28px 20px;
        }

        .reviews-page .hero-panel::before,
        .reviews-page .hero-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .reviews-page .hero-panel::before {
            width: 220px;
            height: 220px;
            background: rgba(255, 215, 0, 0.12);
            top: -120px;
            right: -70px;
        }

        .reviews-page .hero-panel::after {
            width: 170px;
            height: 170px;
            background: rgba(31, 138, 168, 0.1);
            bottom: -90px;
            left: -60px;
        }

        .reviews-page .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            text-align: center;
        }

        .reviews-page .location-tag {
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--secondary);
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

        .reviews-page .hero h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 25px;
            line-height: 1.2;
            color: var(--primary);
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0 5px;
        }

        .reviews-page .hero-subheadline {
            font-size: 1.2rem;
            color: var(--text-dark);
            max-width: 100%;
            margin: 0 auto 30px;
            font-weight: 500;
            padding: 0 10px;
        }

        .reviews-page .phone-display {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            margin: 25px 0;
            letter-spacing: 1px;
            background: rgba(13, 45, 68, 0.06);
            padding: 12px 22px;
            border-radius: 14px;
            display: inline-block;
        }

        .reviews-page .hero-cta {
            background: var(--secondary);
            color: var(--dark-bg);
            text-decoration: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 1.6rem;
            font-weight: 800;
            display: inline-block;
            box-shadow: 0 4px 20px rgba(251, 191, 36, 0.5);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            margin: 15px 0 30px;
        }

        .reviews-page .hero-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(251, 191, 36, 0.6);
        }

        .reviews-page .trust-line {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(13, 45, 68, 0.12);
            font-size: 0.95rem;
            color: var(--text-dark);
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .reviews-page .stars {
            color: var(--secondary);
            margin-top: 8px;
            font-size: 1.2rem;
        }

        .reviews-page .reviews-section {
            padding: 50px 15px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .reviews-page .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 30px;
            color: var(--primary);
            text-align: center;
        }

        .reviews-page .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: var(--secondary);
            margin: 15px auto 25px;
            border-radius: 2px;
        }

        .reviews-page .section-subtitle {
            text-align: center;
            color: #475569;
            margin-bottom: 40px;
            font-size: 1.1rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .reviews-page .reviews-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .reviews-page .review-card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .reviews-page .review-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .reviews-page .review-stars {
            color: var(--secondary);
            margin-bottom: 12px;
            font-size: 1rem;
        }

        .reviews-page .review-text {
            font-style: italic;
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .reviews-page .review-author {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.9rem;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f1f1f1;
        }

        .reviews-page .review-date {
            color: #888;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .reviews-page .bottom-cta {
            text-align: center;
            margin-top: 10px;
            padding: 24px 18px 0;
        }

        .reviews-page .bottom-cta .phone-display {
            font-size: 1.8rem;
            margin: 20px 0;
        }

        @media (min-width: 768px) {
            .reviews-page .hero {
                padding: 34px 20px 10px;
            }

            .reviews-page .hero-panel {
                padding: 40px 36px;
                border-radius: 34px;
            }

            .reviews-page .hero h1 {
                font-size: 2.8rem;
                max-width: 800px;
            }

            .reviews-page .hero-subheadline {
                font-size: 1.3rem;
                max-width: 700px;
            }

            .reviews-page .phone-display {
                font-size: 2.4rem;
            }

            .reviews-page .hero-cta {
                padding: 20px 50px;
                font-size: 1.7rem;
            }

            .reviews-page .section-title {
                font-size: 2.2rem;
            }

            .reviews-page .reviews-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }

            .reviews-page .review-card {
                padding: 25px;
            }

            .reviews-page .review-text {
                font-size: 1rem;
            }
        }

        @media (min-width: 1024px) {
            .reviews-page .reviews-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 30px;
            }

            .reviews-page .hero h1 {
                font-size: 3.2rem;
            }
        }

        @media (max-width: 767px) {
            .reviews-page .hero {
                padding: 20px 15px 10px;
            }

            .reviews-page .hero h1 {
                font-size: 1.8rem;
            }

            .reviews-page .hero-subheadline {
                font-size: 1rem;
            }

            .reviews-page .phone-display {
                font-size: 1.8rem;
            }

            .reviews-page .hero-cta {
                font-size: 1.4rem;
                padding: 16px 30px;
            }

            .reviews-page .reviews-section {
                padding: 40px 15px;
            }
        }

        @media (max-width: 350px) {
            .reviews-page .hero h1 {
                font-size: 1.6rem;
            }

            .reviews-page .hero-cta {
                font-size: 1.2rem;
                padding: 14px 25px;
            }

            .reviews-page .phone-display {
                font-size: 1.6rem;
            }
        }

        .reviews-page .text-center { text-align: center; }
        .reviews-page .mb-15 { margin-bottom: 15px; }
        .reviews-page .mb-20 { margin-bottom: 20px; }
        .reviews-page .mb-30 { margin-bottom: 30px; }
        .reviews-page .highlight { color: var(--primary); font-weight: 700; }
        .reviews-page .nowrap { white-space: nowrap; }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include get_template_directory() . '/header-general.php'; ?>

<div class="reviews-page">
    <section class="hero">
        <div class="hero-content">
            <div class="hero-panel">
                <div class="location-tag"><?php echo esc_html($hero_location); ?></div>
                <h1><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subheadline"><?php echo esc_html($hero_subtitle); ?></p>

                <div class="phone-display">
                    <i class="fas fa-phone"></i> <?php echo esc_html($hero_phone_display); ?>
                </div>

                <a href="tel:<?php echo esc_attr($phone_href); ?>" class="hero-cta"><?php echo esc_html($hero_cta); ?></a>

                <div class="trust-line">
                    <p><?php echo esc_html($trust_line); ?></p>
                    <div class="stars">★★★★★</div>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews-section">
        <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
        <p class="section-subtitle"><?php echo esc_html($section_subtitle); ?></p>

        <div class="reviews-grid">
            <?php foreach ($reviews as $review) : ?>
                <div class="review-card">
                    <div class="review-stars">★★★★★</div>
                    <p class="review-text">"<?php echo esc_html($review['text']); ?>"</p>
                    <div class="review-author">– <?php echo esc_html($review['author']); ?></div>
                    <div class="review-date"><?php echo esc_html($review['date']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="bottom-cta">
            <div class="phone-display">
                <i class="fas fa-phone"></i> <?php echo esc_html($hero_phone_display); ?>
            </div>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="hero-cta"><?php echo esc_html($hero_cta); ?></a>
        </div>
    </section>
</div>

<?php include get_template_directory() . '/footer-general.php'; ?>
<?php wp_footer(); ?>
</body>
</html>
