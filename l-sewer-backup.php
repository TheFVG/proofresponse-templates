<?php
/**
 * Template Name: PPC - Emergency Sewer Backup & Drain Cleaning Australia
 * Description: Australia-centered emergency sewer backup and drain cleaning landing page adapted to the current IRIS theme system.
 */

$page_title = 'Emergency Sewer Backup & Drain Cleaning Australia';
$meta_title = 'Emergency Sewer Backup & Drain Cleaning Australia | 24/7 Immediate Dispatch';
$hero_title = 'SEWER OR DRAIN BACKING UP?';
$hero_subtitle = 'Emergency Drain & Sewer Command for Australian homes. One call gives you control, immediate guidance to limit contamination, and fast coordination of the closest licensed technician.';
$hero_support = 'We help you manage the situation safely in the first few minutes.';
$phone_href = '+1-888-256-8750';
$phone_display = '1-888-256-8750';
$hero_cta = '1-888-256-8750';
$hero_trust = 'Licensed & insured • Live answer 24/7 • Local dispatch • Safety first';
$hero_reviews = 'Rated by homeowners across Australia';
$section_one_title = 'First Priority - Limit Contamination & Health Risk';
$section_two_title = 'Common Signs of a Sewer or Main Drain Backup';
$section_three_title = 'No Delay - Clear Safety & Action Steps';
$section_four_title = 'How Emergency Sewer Dispatch Works';
$section_five_title = 'Trusted for Sewer and Drain Emergencies';
$section_six_title = 'Licensed & Insured for Sewer Emergencies';
$section_seven_title = 'Insurance Documentation (If Needed)';
$secondary_title = "Not sure if it's a main line or sewer backup?";
$secondary_copy = 'We can do a quick assessment to determine urgency and coordinate the right response.';
$form_title = 'Request a Callback';
$seo_title = 'Emergency Coverage for Drain Backup Across Australia';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>
    <meta name="description" content="Emergency sewer backup and drain cleaning help across Australia for blocked drains, sewer line backups, main drain clogs, basement drain backups, and toilet overflows.">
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
            --header-height: 80px;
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
            padding-top: var(--header-height);
            padding-bottom: 92px;
        }

        .emergency-sewer-au-page .hero {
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

        .emergency-sewer-au-page .hero-content {
            max-width: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        @media (max-height: 600px) {
            .emergency-sewer-au-page .hero {
                min-height: auto;
                padding: 40px 15px 30px;
            }
        }

        .location-tag {
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--secondary);
            margin-bottom: 15px;
            font-size: 0.85rem;
            min-height: 20px;
        }

        .location-loading {
            color: #cbd5e1;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .emergency-sewer-au-page .hero h1 {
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

        .emergency-sewer-au-page .hero-subheadline {
            font-size: 0.9rem;
            color: #e2e8f0;
            max-width: 100%;
            margin: 0 auto 15px;
            font-weight: 500;
            padding: 0 10px;
        }

        .emergency-sewer-au-page .hero-support-line {
            font-size: 0.85rem;
            color: var(--secondary-light);
            font-weight: 600;
            margin-bottom: 25px;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0 10px;
        }

        .emergency-sewer-au-page .hero-cta {
            background: var(--secondary);
            color: var(--dark-bg);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 1.4rem;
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

        .emergency-sewer-au-page .hero-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
        }

        .emergency-sewer-au-page .trust-line {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.85rem;
            color: #cbd5e1;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 15px 10px 0;
        }

        .stars {
            color: var(--secondary);
            margin-top: 8px;
            font-size: 1.1rem;
        }

        .emergency-sewer-au-page section {
            padding: 40px 15px;
            max-width: 800px;
            margin: 0 auto;
        }

        .emergency-sewer-au-page .section-title {
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .emergency-sewer-au-page .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background-color: var(--secondary);
            margin: 10px 0 20px;
            border-radius: 2px;
        }

        .emergency-sewer-au-page .card {
            background: var(--light-bg);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid var(--secondary);
        }

        .emergency-sewer-au-page ul {
            list-style: none;
            margin-bottom: 20px;
        }

        .emergency-sewer-au-page li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 28px;
            font-weight: 500;
        }

        .emergency-sewer-au-page li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--secondary);
            font-size: 1.1rem;
            font-weight: 800;
        }

        .emergency-sewer-au-page .inline-cta {
            background: var(--secondary);
            color: var(--dark-bg);
            padding: 14px 25px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 700;
            margin-top: 15px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .emergency-sewer-au-page .inline-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .emergency-sewer-au-page .dispatch-steps {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }

        .emergency-sewer-au-page .dispatch-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .emergency-sewer-au-page .step-number {
            background: var(--primary);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
            font-size: 0.9rem;
        }

        .emergency-sewer-au-page .reviews-container {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding-bottom: 15px;
            margin: 20px 0;
            scrollbar-width: thin;
            scrollbar-color: var(--secondary) #f1f1f1;
        }

        .emergency-sewer-au-page .reviews-container::-webkit-scrollbar {
            height: 6px;
        }

        .emergency-sewer-au-page .reviews-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .emergency-sewer-au-page .reviews-container::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 10px;
        }

        .emergency-sewer-au-page .review-card {
            min-width: 260px;
            background: white;
            padding: 18px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow);
        }

        .emergency-sewer-au-page .review-stars {
            color: var(--secondary);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .emergency-sewer-au-page .review-text {
            font-style: italic;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .emergency-sewer-au-page .review-author {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.85rem;
        }

        .emergency-sewer-au-page .form-container {
            background: white;
            padding: 25px 20px;
            border-radius: 10px;
            margin-top: 25px;
            box-shadow: var(--shadow-lg);
            border-top: 4px solid var(--secondary);
        }

        .emergency-sewer-au-page input,
        .emergency-sewer-au-page textarea {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 1rem;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .emergency-sewer-au-page input:focus,
        .emergency-sewer-au-page textarea:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 74, 99, 0.1);
        }

        .emergency-sewer-au-page .form-btn {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .emergency-sewer-au-page .form-btn:hover {
            background: var(--primary-light);
        }

        .emergency-sewer-au-page .secondary-option {
            background: #f1f5f9;
            text-align: center;
            padding: 25px 20px;
            border-radius: 10px;
            margin-top: 25px;
            border: 1px solid #cbd5e1;
        }

        .emergency-sewer-au-page .secondary-btn {
            background: #64748b;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            margin-top: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .emergency-sewer-au-page .secondary-btn:hover {
            background: #475569;
        }

        .emergency-sewer-au-page .seo-footer {
            background: var(--light-bg);
            padding: 35px 15px 90px;
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.6;
            border-top: 1px solid #e2e8f0;
            max-width: 800px;
            margin: 0 auto;
        }

        .emergency-sewer-au-page .highlight {
            color: var(--primary);
            font-weight: 700;
        }

        .location-spinner {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 2px solid rgba(251, 191, 36, 0.3);
            border-top-color: var(--secondary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 8px;
            vertical-align: middle;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (min-width: 768px) {
            .emergency-sewer-au-page .hero {
                padding: 60px 20px 40px;
                min-height: auto;
                display: block;
            }

            .emergency-sewer-au-page .hero h1 {
                font-size: 2.5rem;
                max-width: 800px;
            }

            .emergency-sewer-au-page .hero-subheadline {
                font-size: 1.3rem;
                max-width: 700px;
            }

            .emergency-sewer-au-page .hero-support-line {
                font-size: 1.1rem;
                max-width: 600px;
            }

            .emergency-sewer-au-page .hero-cta {
                padding: 20px 50px;
                font-size: 1.8rem;
                width: auto;
                max-width: none;
            }

            .emergency-sewer-au-page .trust-line {
                max-width: 600px;
            }

            .emergency-sewer-au-page .section-title {
                font-size: 2rem;
            }

            .emergency-sewer-au-page .card {
                padding: 30px;
            }

            .emergency-sewer-au-page li {
                font-size: 1.1rem;
            }

            .emergency-sewer-au-page .inline-cta {
                padding: 15px 35px;
                font-size: 1.1rem;
            }

            .emergency-sewer-au-page .dispatch-steps {
                flex-direction: row;
                gap: 25px;
            }

            .emergency-sewer-au-page .dispatch-step {
                flex-direction: column;
                text-align: center;
                flex: 1;
            }

            .emergency-sewer-au-page .step-number {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
                margin: 0 auto 15px;
            }

            .emergency-sewer-au-page .reviews-container {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                overflow-x: visible;
                gap: 25px;
            }

            .emergency-sewer-au-page .review-card {
                min-width: auto;
            }

            .emergency-sewer-au-page .form-container {
                padding: 40px;
            }
        }

        @media (max-height: 700px) and (max-width: 767px) {
            .emergency-sewer-au-page .hero {
                align-items: flex-start;
                padding-top: 40px;
                justify-content: flex-start;
            }

            .emergency-sewer-au-page .hero-content {
                padding: 0;
            }
        }

        @media (max-width: 350px) {
            .emergency-sewer-au-page .hero h1 {
                font-size: 1.6rem;
            }

            .emergency-sewer-au-page .hero-cta {
                font-size: 1.2rem;
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
<?php wp_body_open(); ?>

<?php include get_template_directory() . '/header-general.php'; ?>

<div class="emergency-sewer-au-page">
    <section class="hero">
        <div class="hero-content">
            <div class="location-tag">
                <span id="user-location">
                    <span class="location-spinner"></span>
                    <span class="location-loading">Detecting your location...</span>
                </span>
            </div>
            <h1><?php echo esc_html($hero_title); ?></h1>
            <p class="hero-subheadline"><?php echo esc_html($hero_subtitle); ?></p>
            <p class="hero-support-line"><?php echo esc_html($hero_support); ?></p>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="hero-cta"><?php echo esc_html($hero_cta); ?></a>
            <div class="trust-line">
                <?php echo esc_html($hero_trust); ?>
                <div style="display:flex; align-items:center">
                    <div class="stars" style="display:flex; align-items:center; gap: 5px">
                        <div>
                            <img width="25" height="25" src="https://img.icons8.com/color/48/google-logo.png" alt="google-logo" />
                        </div>
                        ★★★★★ 4.8 <span style="font-size: 0.85rem; color:#cbd5e1;">- <?php echo esc_html($hero_reviews); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <h2 class="section-title"><?php echo esc_html($section_one_title); ?></h2>
        <ul>
            <li>We provide immediate guidance to prevent the problem from getting worse</li>
            <li>We help you contain any active damage or contamination risk</li>
            <li>Then we coordinate the closest licensed technician for urgent repair</li>
        </ul>
        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now for Safety Guidance</a>
    </section>

    <section style="background-color: #f8fafc;">
        <h2 class="section-title"><?php echo esc_html($section_two_title); ?></h2>
        <div class="card">
            <ul>
                <li>Multiple drains gurgling, bubbling, or backing up at once</li>
                <li>Water or sewage coming up from basement floor drains or showers</li>
                <li>Toilets overflowing or not flushing, with water rising in other drains</li>
                <li>Foul sewage smell coming from drains</li>
                <li>Slow drainage throughout the entire house</li>
            </ul>
            <p class="mb-20">If wastewater is coming back into your home, you are not overreacting. This is an active system failure that requires immediate response.</p>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
        </div>
    </section>

    <section>
        <h2 class="section-title"><?php echo esc_html($section_three_title); ?></h2>
        <p class="mb-20">You'll know exactly what to do before we hang up. We confirm the severity, explain the health risks, and coordinate emergency dispatch.</p>
        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now for Clear Instructions</a>
    </section>

    <section style="background-color: #f8fafc;">
        <h2 class="section-title"><?php echo esc_html($section_four_title); ?></h2>
        <div class="dispatch-steps">
            <div class="dispatch-step">
                <div class="step-number">1</div>
                <div>
                    <h3 style="margin-bottom: 5px; color: var(--primary);">Call & Safety Triage</h3>
                    <p>Speak to an emergency coordinator immediately. We assess the backup and provide critical safety guidance to limit exposure.</p>
                </div>
            </div>
            <div class="dispatch-step">
                <div class="step-number">2</div>
                <div>
                    <h3 style="margin-bottom: 5px; color: var(--primary);">Containment & Impact Check</h3>
                    <p>Quick assessment of the affected area so we understand the contamination risk and can send the right equipment and crew.</p>
                </div>
            </div>
            <div class="dispatch-step">
                <div class="step-number">3</div>
                <div>
                    <h3 style="margin-bottom: 5px; color: var(--primary);">Dispatch & Arrival Window</h3>
                    <p>Dispatch confirmation with a clear arrival window for both drain clearing and necessary cleanup. You'll know exactly what to expect.</p>
                </div>
            </div>
        </div>
        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now to Start</a>
    </section>

    <section>
        <h2 class="section-title"><?php echo esc_html($section_five_title); ?></h2>
        <div class="reviews-container">
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Raw sewage backed up into our basement on a weekend. They guided us on what to avoid and had a team here in 2 hours. Professional and fast."</p>
                <div class="review-author">- Kevin D., Sydney</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Every drain in the house started backing up. Called panicking. Calm voice walked us through immediate steps and cleared the main line fast."</p>
                <div class="review-author">- Priya S., Melbourne</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Sewer smell and gurgling toilets late at night. They diagnosed it as a main line blockage over the phone and had it cleared by morning."</p>
                <div class="review-author">- Mike R., Brisbane</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Basement floor drain erupted. They treated it as a health hazard, sent the right crew with cleanup equipment, and handled everything."</p>
                <div class="review-author">- Lisa B., Perth</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Toilet overflowed and water came up in the shower. They coordinated the drain clearing and sanitisation seamlessly. One call solved it."</p>
                <div class="review-author">- Tom H., Adelaide</div>
            </div>
            <div class="review-card">
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Major backup during a family gathering. They were professional, discreet, and resolved the emergency without drama. Highly recommended."</p>
                <div class="review-author">- Natalie F., Canberra</div>
            </div>
        </div>
        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
    </section>

    <section style="background-color: #f8fafc;">
        <h2 class="section-title"><?php echo esc_html($section_six_title); ?></h2>
        <ul>
            <li>Professional handling of hazardous wastewater situations</li>
            <li>Proper containment and cleanup to restore safety</li>
            <li>Accountability for emergency repairs and sanitisation</li>
        </ul>
        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
    </section>

    <section>
        <h2 class="section-title"><?php echo esc_html($section_seven_title); ?></h2>
        <ul>
            <li>Photos and detailed notes of the backup and damage</li>
            <li>Clear summary of cause, repairs, and cleanup performed</li>
            <li>Professional documentation for water/sewage damage claims</li>
        </ul>
        <p class="mb-20">We don't promise claim approval. We make sure everything is documented clearly and professionally for you.</p>
        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
    </section>

    <section>
        <div class="secondary-option">
            <h3 style="color: var(--primary); margin-bottom: 10px;"><?php echo esc_html($secondary_title); ?></h3>
            <p style="color: #475569; margin-bottom: 15px;"><?php echo esc_html($secondary_copy); ?></p>
            <a href="#callback-form" class="secondary-btn">Request Assessment</a>
        </div>
    </section>

    <section id="callback-form">
        <div class="form-container">
            <h2 style="margin-bottom: 20px; color: var(--primary); text-align: center;"><?php echo esc_html($form_title); ?></h2>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="submit_prg_request">
                <input type="hidden" name="source" value="emergency_sewer_backup_drain_cleaning_australia">
                <input type="text" name="contact_name" placeholder="Name" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <input type="text" name="postal_code" placeholder="Postal Code" required>
                <textarea name="message" placeholder="Tell us what is backing up or where sewage is coming through..." rows="5" required></textarea>
                <button class="form-btn" type="submit">Request a Callback</button>
            </form>
            <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: #64748b;">Or call now: <a href="tel:<?php echo esc_attr($phone_href); ?>" style="color: var(--primary); font-weight: 700;"><?php echo esc_html($phone_display); ?></a></p>
        </div>
    </section>

    <footer class="seo-footer">
        <h3 style="color: var(--primary); margin-bottom: 15px;"><?php echo esc_html($seo_title); ?></h3>
        <p class="mb-15">This page addresses active conditions related to <span class="highlight">drain backup</span> and <span class="highlight">sewer backup</span> events that require immediate response across Australia. It applies when a <span class="highlight">blocked drain emergency</span> is present, including situations involving a <span class="highlight">sewer line blocked</span> or a <span class="highlight">main drain clog</span> affecting normal drainage flow.</p>
        <p class="mb-15">Coverage includes scenarios where a <span class="highlight">drain line blockage</span> is causing visible impact inside the property, such as a <span class="highlight">basement drain backing up</span> or a <span class="highlight">toilet overflow</span> occurring without control. These conditions indicate an active system failure rather than a routine or non-urgent concern.</p>
        <p>The scope is limited to <span class="highlight">emergency drain cleaning</span> contexts where wastewater movement is restricted or reversing. This content is aligned to emergency-only symptoms and signals, excluding non-urgent, exploratory, or preventative drain issues.</p>
    </footer>
</div>

<?php include get_template_directory() . '/footer-general.php'; ?>

<script>
    function detectUserLocation() {
        getLocationFromIP();
    }

    async function getLocationFromIP() {
        try {
            const response = await fetch('https://ipapi.co/json/');
            if (!response.ok) throw new Error('IP location service failed');
            const data = await response.json();
            const locationParts = [];
            if (data.city) locationParts.push(data.city);
            if (data.region) locationParts.push(data.region);
            if (data.country_name && data.country_name !== 'Australia') locationParts.push(data.country_name);
            const locationText = locationParts.length > 0 ? locationParts.join(', ') : 'Sydney, NSW';
            updateLocationText(locationText, 'Based on your IP address');
        } catch (error) {
            updateLocationText('Sydney, NSW', 'Location detection failed - Showing default location');
        }
    }

    function updateLocationText(location, source = '') {
        const locationElement = document.getElementById('user-location');
        if (!locationElement) return;
        let locationHTML = location;
        if (source) {
            locationHTML = `<span title="${source}">${location}</span>`;
        }
        locationElement.innerHTML = locationHTML.toUpperCase();
    }

    document.addEventListener('DOMContentLoaded', function() {
        detectUserLocation();
    });
</script>

<?php wp_footer(); ?>
</body>
</html>
