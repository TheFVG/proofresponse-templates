<?php
/**
 * Template Name: PPC - Basement Flood Cleanup Australia
 * Description: Australia-centered basement flood cleanup landing page adapted to the current project.
 */

$page_title = 'Basement Flood Cleanup Australia';
$meta_title = 'Basement Flood Cleanup Australia | Emergency Pumping, Drying & Mold Prevention';
$hero_title = 'EMERGENCY BASEMENT FLOODING?';
$hero_subtitle = '24/7 emergency basement flooding service across Australia with standing water extraction, sewage cleanup in basement, and complete water damage restoration.';
$hero_support = 'We help you limit structural damage and mould risk starting in the first few minutes.';
$phone_href = '+1-888-256-8750';
$phone_display = '1-888-256-8750';
$hero_cta = '1-888-256-8750';
$hero_trust = '24/7 Live Dispatch • Licensed & Insured • Advanced Extraction Equipment • Mould Prevention';
$hero_reviews = 'Rated by homeowners across Australia';
$section_one_title = 'First Priority - Stop Water & Start Extraction';
$section_two_title = 'Common Water Damage & Flooding Scenarios';
$section_three_title = 'No Waiting - Rapid Response to Limit Damage';
$section_four_title = 'How Emergency Basement Flooding Service Works';
$section_five_title = 'Trusted for Water Damage Emergencies';
$section_six_title = 'Licensed & Insured Restoration Professionals';
$section_seven_title = 'Insurance Documentation & Claim Support';
$secondary_title = 'Not sure how much water or what type of damage?';
$secondary_copy = 'We can do a quick video assessment to determine urgency and coordinate the right response.';
$form_title = 'Request a Callback';
$seo_title = 'Emergency Water Damage & Flooding Services Across Australia';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>
    <meta name="description"
        content="24/7 emergency basement flooding service across Australia with sewage cleanup in basement, standing water extraction, and complete basement restoration water damage. Call now for immediate help.">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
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

        .basement-flood-au-page .hero {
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

        .basement-flood-au-page .hero-content {
            max-width: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        @media (max-height: 600px) {
            .basement-flood-au-page .hero {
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

        .basement-flood-au-page .hero h1 {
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

        .basement-flood-au-page .hero-subheadline {
            font-size: 0.9rem;
            color: #e2e8f0;
            max-width: 100%;
            margin: 0 auto 15px;
            font-weight: 500;
            padding: 0 10px;
        }

        .basement-flood-au-page .hero-support-line {
            font-size: 0.85rem;
            color: var(--secondary-light);
            font-weight: 600;
            margin-bottom: 25px;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0 10px;
        }

        .basement-flood-au-page .hero-cta {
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

        .basement-flood-au-page .hero-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
        }

        .basement-flood-au-page .trust-line {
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

        .basement-flood-au-page section {
            padding: 40px 15px;
            max-width: 800px;
            margin: 0 auto;
        }

        .basement-flood-au-page .section-title {
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .basement-flood-au-page .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background-color: var(--secondary);
            margin: 10px 0 20px;
            border-radius: 2px;
        }

        .basement-flood-au-page .card {
            background: var(--light-bg);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid var(--secondary);
        }

        .basement-flood-au-page ul {
            list-style: none;
            margin-bottom: 20px;
        }

        .basement-flood-au-page li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 28px;
            font-weight: 500;
        }

        .basement-flood-au-page li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--secondary);
            font-size: 1.1rem;
            font-weight: 800;
        }

        .basement-flood-au-page .inline-cta {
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

        .basement-flood-au-page .inline-cta:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .basement-flood-au-page .dispatch-steps {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }

        .basement-flood-au-page .dispatch-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .basement-flood-au-page .step-number {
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

        .basement-flood-au-page .reviews-container {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding-bottom: 15px;
            margin: 20px 0;
            scrollbar-width: thin;
            scrollbar-color: var(--secondary) #f1f1f1;
        }

        .basement-flood-au-page .reviews-container::-webkit-scrollbar {
            height: 6px;
        }

        .basement-flood-au-page .reviews-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .basement-flood-au-page .reviews-container::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 10px;
        }

        .basement-flood-au-page .review-card {
            min-width: 260px;
            background: white;
            padding: 18px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow);
        }

        .basement-flood-au-page .review-stars {
            color: var(--secondary);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .basement-flood-au-page .review-text {
            font-style: italic;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .basement-flood-au-page .review-author {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.85rem;
        }

        .basement-flood-au-page .form-container {
            background: white;
            padding: 25px 20px;
            border-radius: 10px;
            margin-top: 25px;
            box-shadow: var(--shadow-lg);
            border-top: 4px solid var(--secondary);
        }

        .basement-flood-au-page input,
        .basement-flood-au-page textarea {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 1rem;
            font-family: 'Jost', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .basement-flood-au-page input:focus,
        .basement-flood-au-page textarea:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 74, 99, 0.1);
        }

        .basement-flood-au-page .form-btn {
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

        .basement-flood-au-page .form-btn:hover {
            background: var(--primary-light);
        }

        .basement-flood-au-page .secondary-option {
            background: #f1f5f9;
            text-align: center;
            padding: 25px 20px;
            border-radius: 10px;
            margin-top: 25px;
            border: 1px solid #cbd5e1;
        }

        .basement-flood-au-page .secondary-btn {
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

        .basement-flood-au-page .secondary-btn:hover {
            background: #475569;
        }

        .basement-flood-au-page .seo-footer {
            background: var(--light-bg);
            padding: 35px 15px 90px;
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.6;
            border-top: 1px solid #e2e8f0;
            max-width: 800px;
            margin: 0 auto;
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
            .basement-flood-au-page .hero {
                padding: 60px 20px 40px;
                min-height: auto;
                display: block;
            }

            .basement-flood-au-page .hero h1 {
                font-size: 2.5rem;
                max-width: 800px;
            }

            .basement-flood-au-page .hero-subheadline {
                font-size: 1.3rem;
                max-width: 700px;
            }

            .basement-flood-au-page .hero-support-line {
                font-size: 1.1rem;
                max-width: 600px;
            }

            .basement-flood-au-page .hero-cta {
                padding: 20px 50px;
                font-size: 1.8rem;
                width: auto;
                max-width: none;
            }

            .basement-flood-au-page .trust-line {
                max-width: 600px;
            }

            .basement-flood-au-page .section-title {
                font-size: 2rem;
            }

            .basement-flood-au-page .card {
                padding: 30px;
            }

            .basement-flood-au-page li {
                font-size: 1.1rem;
            }

            .basement-flood-au-page .inline-cta {
                padding: 15px 35px;
                font-size: 1.1rem;
            }

            .basement-flood-au-page .dispatch-steps {
                flex-direction: row;
                gap: 25px;
            }

            .basement-flood-au-page .dispatch-step {
                flex-direction: column;
                text-align: center;
                flex: 1;
            }

            .basement-flood-au-page .step-number {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
                margin: 0 auto 15px;
            }

            .basement-flood-au-page .reviews-container {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                overflow-x: visible;
                gap: 25px;
            }

            .basement-flood-au-page .review-card {
                min-width: auto;
            }

            .basement-flood-au-page .form-container {
                padding: 40px;
            }
        }

        @media (max-height: 700px) and (max-width: 767px) {
            .basement-flood-au-page .hero {
                align-items: flex-start;
                padding-top: 40px;
                justify-content: flex-start;
            }

            .basement-flood-au-page .hero-content {
                padding: 0;
            }
        }

        @media (max-width: 350px) {
            .basement-flood-au-page .hero h1 {
                font-size: 1.6rem;
            }

            .basement-flood-au-page .hero-cta {
                font-size: 1.2rem;
                padding: 15px 20px;
            }
        }
    </style>
</head>

<body>
    <?php wp_body_open(); ?>

    <div class="basement-flood-au-page">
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
                <a href="tel:<?php echo esc_attr($phone_href); ?>"
                    class="hero-cta"><?php echo esc_html($hero_cta); ?></a>
                <div class="trust-line">
                    <?php echo esc_html($hero_trust); ?>
                    <div style="display:flex; align-items:center">
                        <div class="stars" style="display:flex; align-items:center; gap: 5px">
                            <div>
                                <img width="25" height="25" src="https://img.icons8.com/color/48/google-logo.png"
                                    alt="google-logo" />
                            </div>
                            ⭐⭐⭐⭐⭐ 4.8 <span style="font-size: 0.85rem; color:#cbd5e1;">-
                                <?php echo esc_html($hero_reviews); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <h2 class="section-title"><?php echo esc_html($section_one_title); ?></h2>
            <ul>
                <li>We provide immediate guidance to stop the water source if possible</li>
                <li>We coordinate rapid water extraction to prevent structural damage</li>
                <li>Then we implement drying and monitoring to stop mould before it starts</li>
            </ul>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now for Immediate Dispatch</a>
        </section>

        <section style="background-color: #f8fafc;">
            <h2 class="section-title"><?php echo esc_html($section_two_title); ?></h2>
            <div class="card">
                <ul>
                    <li>Basement flooding from heavy rain or sump pump failure</li>
                    <li>Burst pipe, leaking hot water system, or appliance line failure</li>
                    <li>Sewage backup or contaminated water entering living space</li>
                    <li>Water leaking through walls, ceilings, or floors</li>
                    <li>Standing water that has been present for less than 48 hours</li>
                </ul>
                <p class="mb-20">If water is actively spreading or has pooled in your home, time is critical to prevent
                    secondary damage. This is when most homeowners call us for flood cleanup emergency service.</p>
                <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
            </div>
        </section>

        <section>
            <h2 class="section-title"><?php echo esc_html($section_three_title); ?></h2>
            <p class="mb-20">You'll know exactly what happens next before we hang up. We confirm the source, explain the
                extraction process, and coordinate emergency dispatch to start drying within hours, not days.</p>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now for Clear Action Plan</a>
        </section>

        <section style="background-color: #f8fafc;">
            <h2 class="section-title"><?php echo esc_html($section_four_title); ?></h2>
            <div class="dispatch-steps">
                <div class="dispatch-step">
                    <div class="step-number">1</div>
                    <div>
                        <h3 style="margin-bottom: 5px; color: var(--primary);">Call & Source Control</h3>
                        <p>Speak to an emergency coordinator immediately. We help identify or stop the water source and
                            provide safety guidance.</p>
                    </div>
                </div>
                <div class="dispatch-step">
                    <div class="step-number">2</div>
                    <div>
                        <h3 style="margin-bottom: 5px; color: var(--primary);">Rapid Extraction Dispatch</h3>
                        <p>We dispatch the closest crew with industrial pumps, extractors, and drying equipment to your
                            location.</p>
                    </div>
                </div>
                <div class="dispatch-step">
                    <div class="step-number">3</div>
                    <div>
                        <h3 style="margin-bottom: 5px; color: var(--primary);">Dry & Monitor</h3>
                        <p>Technicians extract water, set up drying equipment, and provide a monitoring plan to prevent
                            mould and structural damage.</p>
                    </div>
                </div>
            </div>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now to Start</a>
        </section>

        <section>
            <h2 class="section-title"><?php echo esc_html($section_five_title); ?></h2>
            <div class="reviews-container">
                <div class="review-card">
                    <div class="review-stars">⭐⭐⭐⭐⭐</div>
                    <p class="review-text">"Basement flooded during a storm in Sydney. They had extractors here within 2 hours and prevented any mould. Their speed saved us thousands."</p>
                    <div class="review-author">- Rachel P., Sydney</div>
                </div>
                <div class="review-card">
                    <div class="review-stars">⭐⭐⭐⭐⭐</div>
                    <p class="review-text">"Hot water system burst while we were away in Melbourne. They coordinated everything - plumbing repair, water extraction, and drying. Seamless."</p>
                    <div class="review-author">- David L., Melbourne</div>
                </div>
                <div class="review-card">
                    <div class="review-stars">⭐⭐⭐⭐⭐</div>
                    <p class="review-text">"Sump pump failed, 3 inches of water in the basement in Brisbane. Their crew worked through the night to extract and dry. Professional and efficient."</p>
                    <div class="review-author">- Steve M., Brisbane</div>
                </div>
            </div>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
        </section>

        <section style="background-color: #f8fafc;">
            <h2 class="section-title"><?php echo esc_html($section_six_title); ?></h2>
            <ul>
                <li>Professional water damage restoration standards</li>
                <li>Advanced moisture detection and drying technology</li>
                <li>Proper documentation for insurance claims</li>
            </ul>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
        </section>

        <section>
            <h2 class="section-title"><?php echo esc_html($section_seven_title); ?></h2>
            <ul>
                <li>Detailed photos, moisture maps, and drying logs</li>
                <li>Clear scope of work and cause analysis</li>
                <li>Professional documentation for your assessor</li>
            </ul>
            <p class="mb-20">We don't promise claim approval. We provide the thorough documentation required for water
                damage claims and work professionally with your insurer.</p>
            <a href="tel:<?php echo esc_attr($phone_href); ?>" class="inline-cta">Call Now</a>
        </section>

        <section>
            <div class="secondary-option">
                <h3 style="color: var(--primary); margin-bottom: 10px;"><?php echo esc_html($secondary_title); ?></h3>
                <p style="color: #475569; margin-bottom: 15px;"><?php echo esc_html($secondary_copy); ?></p>
                <a href="#callback-form" class="secondary-btn">Request Video Assessment</a>
            </div>
        </section>

        <section id="callback-form">
            <div class="form-container">
                <h2 style="margin-bottom: 20px; color: var(--primary); text-align: center;">
                    <?php echo esc_html($form_title); ?></h2>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="submit_prg_request">
                    <input type="hidden" name="source" value="basement_flood_cleanup_australia">
                    <input type="text" name="contact_name" placeholder="Name" required>
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                    <input type="text" name="postal_code" placeholder="Postal Code" required>
                    <textarea name="message" placeholder="Tell us what happened in the basement..." rows="5"
                        required></textarea>
                    <button class="form-btn" type="submit">Request a Callback</button>
                </form>
                <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: #64748b;">Or call now: <a
                        href="tel:<?php echo esc_attr($phone_href); ?>"
                        style="color: var(--primary); font-weight: 700;"><?php echo esc_html($phone_display); ?></a></p>
            </div>
        </section>

        <footer class="seo-footer">
            <h3 style="color: var(--primary); margin-bottom: 15px;"><?php echo esc_html($seo_title); ?></h3>
            <p class="mb-15">If you're dealing with basement flooding, our emergency basement flooding service provides
                immediate response across Australia. We specialise in sewage cleanup in basement situations and standing water basement
                conditions. Our team offers complete basement restoration water damage and basement water damage repair
                services.</p>
            <p class="mb-15">For homeowners needing basement flooding repair or restoration basement flooding services,
                we provide professional basement water cleanup. Our basement cleaning after flood process ensures
                thorough basement flood clean up and basement clean up after flood results.</p>
            <p class="mb-15">When you discover water flooding in basement or think "my basement flooded," our water
                damage emergency team provides water extraction emergency services. We offer water damage cleanup now
                for flooded basement conditions and flooded house emergency situations.</p>
            <p>Emergency flooding response is available across Australia with 24/7 availability for urgent basement
                flooding service requests. Contact us for immediate assistance with any water damage emergency
                situation.</p>
        </footer>
    </div>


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

        document.addEventListener('DOMContentLoaded', function () {
            detectUserLocation();
        });
    </script>


</body>

</html>
