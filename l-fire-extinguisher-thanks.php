<?php
/**
 * Template Name: PPC Fire Extinguisher Thank You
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
    
    <!-- AMP Analytics Script - Required for AMP pages -->
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
 
    <!-- Google Ads Conversion Tracking for AMP -->
    <amp-analytics type="gtag" data-credentials="include">
        <script type="application/json">
        {
            "vars": {
                "gtag_id": "AW-17636529213",
                "config": {
                    "AW-17636529213": {
                        "groups": "default"
                    }
                }
            },
            "triggers": {
                "thankYouPageView": {
                    "on": "visible",
                    "request": "event",
                    "vars": {
                        "event_category": "conversion",
                        "event_action": "fire_extinguisher_inquiry",
                        "send_to": "AW-17636529213"
                    }
                }
            }
        }
        </script>
    </amp-analytics>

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

    <?php wp_footer(); ?>
</body>

</html>