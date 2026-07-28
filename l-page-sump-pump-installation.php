<?php
/**
 * Template Name: PPC - Sump Pump Install Service
 * Description: Single-page landing template for sump pump install and replacement services
 */

$page_data = [
    'page_title' => 'Sump Pump Service',
    'meta_title' => 'Sump Pump Service | Installation And Replacement Help',
    'hero_title' => 'Sump Pump Service',
    'hero_subtitle' => 'Professional installs, clean replacements, and dependable drainage protection for your basement.',
    'phone_label' => 'Speak To A Pump Specialist',
    'phone_note' => 'Installation and replacement support',
    'phone_href' => '8887932080',
    'phone_display' => '(888) 793-2080',
    'cta_primary' => 'Request Pump Service',
    'form_source' => 'sump_pump_installation',
    'hero_bullets' => [
        'Need help with a sump pump system installation in Mississauga?',
        'Booking a sump pump system installation for Brampton homes',
        'Ask about sump pump system installation options in Brampton neighborhoods',
        'Planning to install a sump pump in Mississauga properties',
    ],
    'trust_badges' => [
        ['icon' => 'fas fa-water', 'label' => 'Pump Installation'],
        ['icon' => 'fas fa-rotate', 'label' => 'Pump Replacement'],
        ['icon' => 'fas fa-shield-halved', 'label' => 'Basement Protection'],
    ],
    'benefits' => [
        [
            'icon' => 'fas fa-magnifying-glass',
            'title' => 'Right-size the system',
            'copy' => 'Our sump pump unit replacement service in Mississauga includes pump capacity checks, pit setup, valve selection, and safe discharge routing.',
        ],
        [
            'icon' => 'fas fa-shield-halved',
            'title' => 'Local crew, clear scope',
            'copy' => 'Whether you searched for sump pump system installation near me or for sump pump unit replacement near me, we focus on practical recommendations you can trust.',
        ],
        [
            'icon' => 'fas fa-route',
            'title' => 'Built for long-term reliability',
            'copy' => 'Homeowners comparing local sump pump service contractors near me get dependable workmanship, full testing, and straightforward maintenance guidance.',
        ],
    ],
    'testimonials' => [
        [
            'quote' => 'I reviewed several local sump pump service installers near me and chose this team because they explained everything clearly and finished on schedule.',
            'who' => 'Jordan, Homeowner',
        ],
        [
            'quote' => 'After comparing each local sump pump service installer near me option, this was the cleanest install and the most professional follow-through.',
            'who' => 'Riley, Property Owner',
        ],
    ],
    'urgency' => [
        'If you are still checking for a local sump pump service plumber near me, do not wait for the next storm cycle to test a failing unit.',
        'Many owners searching for sump pump system installation companies near me only call after water risk grows, but early scheduling is safer and usually simpler.',
    ],
    'faqs' => [
        [
            'question' => 'Do you offer full sump pump system installation support?',
            'answer' => 'Yes. We handle complete sump pump system installation work, setup, and final testing with practical maintenance guidance.',
        ],
        [
            'question' => 'Can you complete sump pump unit replacement work quickly if my unit fails?',
            'answer' => 'Yes, we provide responsive scheduling for urgent failures and planned upgrades.',
        ],
        [
            'question' => 'Do you handle basement sump pump system installation projects in finished homes?',
            'answer' => 'Yes. We plan tidy routing and careful workspace protection for finished and partially finished basements.',
        ],
        [
            'question' => 'Is local service available in Mississauga?',
            'answer' => 'Yes, we provide sump pump services in Mississauga that homeowners can book for both installs and replacements.',
        ],
    ],
    'final_cta_title' => 'Ready To Protect Your Basement?',
    'final_cta_subtitle' => 'Start at /l/Sump-Pump-Installation and request plumber-led sump pump system installation support today.',
    'final_cta_button' => 'Call Now',
];

extract($page_data);
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($meta_title); ?> | <?php bloginfo('name'); ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<style>
:root{
    --primary:#0d2d44;
    --primary-light:#1a4e6d;
    --primary-dark:#05141f;
    --secondary:#ffd700;
    --secondary-dark:#daa520;
    --accent:#1f8aa8;
    --light-bg:#f4f7f9;
    --dark-text:#17212b;
    --light-text:#5b6773;
    --white:#ffffff;
    --border:#dbe4ea;
    --shadow:0 18px 40px rgba(6,25,38,0.12);
    --shadow-hover:0 24px 50px rgba(6,25,38,0.16);
    --transition:all .35s ease;
    --gradient-primary:linear-gradient(135deg, rgba(13,45,68,.96) 0%, rgba(26,78,109,.9) 100%);
    --gradient-secondary:linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Jost','Inter',sans-serif;
}

body{
    color:var(--dark-text);
    background:
        radial-gradient(circle at top left, rgba(255,215,0,.18), transparent 28%),
        radial-gradient(circle at top right, rgba(31,138,168,.14), transparent 24%),
        var(--white);
    line-height:1.65;
    overflow-x:hidden;
    padding-bottom:90px;
}

.container{
    width:100%;
    max-width:1320px;
    margin:auto;
    padding:0 20px;
}

section{
    padding:60px 0;
}

h1,h2,h3{
    color:var(--primary);
    line-height:1.15;
}

h1{
    font-size:2.8rem;
    font-weight:800;
}

h2{
    font-size:2.1rem;
    font-weight:700;
    margin-bottom:18px;
}

h3{
    font-size:1.25rem;
    font-weight:700;
}

p{
    color:var(--light-text);
    margin-bottom:1rem;
}

.btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:16px 28px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
    transition:var(--transition);
}

.btn-primary{
    background:var(--gradient-secondary);
    color:var(--primary);
    box-shadow:var(--shadow);
}

.btn:hover{
    transform:translateY(-2px);
}

.hero-panel{
    display:grid;
    grid-template-columns:1.2fr .8fr;
    gap:34px;
    background:linear-gradient(135deg, rgba(255,255,255,.98), rgba(244,247,249,.96));
    border-radius:34px;
    padding:44px;
    box-shadow:var(--shadow);
}

.eyebrow{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:8px 14px;
    border-radius:999px;
    background:rgba(13,45,68,.08);
    font-size:.86rem;
    font-weight:700;
    text-transform:uppercase;
    margin-bottom:20px;
}

.hero-subtitle{
    margin:18px 0 24px;
    font-size:1.05rem;
}

.service-trust-badges{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:28px;
}

.service-badge{
    display:flex;
    align-items:center;
    gap:8px;
    padding:10px 14px;
    border-radius:999px;
    background:rgba(13,45,68,.06);
    font-weight:600;
}

.hero-side{
    display:grid;
    gap:24px;
}

.hero-bullet-card,
.detail-card,
.quote-card,
.faq-item,
.urgency-box,
.final-cta-panel,
.rebate-panel{
    background:#fff;
    border-radius:24px;
    box-shadow:var(--shadow);
}

.hero-bullet-card,
.detail-card,
.quote-card,
.faq-item,
.urgency-box,
.final-cta-panel{
    padding:28px;
}

.hero-phone-block{
    background:var(--gradient-primary);
    padding:32px;
    border-radius:28px;
    box-shadow:var(--shadow);
    position:relative;
    overflow:hidden;
}

.hero-phone-block::before{
    content:'';
    position:absolute;
    top:-40px;
    right:-40px;
    width:140px;
    height:140px;
    background:rgba(255,255,255,.06);
    border-radius:50%;
}

.hero-phone-block h3{
    color:#fff;
    font-size:1.45rem;
    margin-bottom:10px;
    position:relative;
    z-index:1;
}

.hero-phone-block p{
    color:rgba(255,255,255,.85);
    font-size:1rem;
    margin-bottom:0;
    position:relative;
    z-index:1;
}

.service-phone-cta{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:14px;
    width:100%;
    padding:20px 24px;
    border-radius:18px;
    background:var(--gradient-secondary);
    color:var(--primary);
    text-decoration:none;
    font-weight:800;
    font-size:1.4rem;
    margin:20px 0 14px;
    box-shadow:0 14px 30px rgba(0,0,0,.18);
    transition:var(--transition);
    position:relative;
    z-index:1;
}

.service-phone-cta:hover{
    transform:translateY(-3px) scale(1.01);
}

.bullet-list{
    list-style:none;
    display:grid;
    gap:14px;
}

.bullet-list li{
    display:flex;
    gap:12px;
    font-weight:500;
}

.bullet-list i{
    color:var(--accent);
    margin-top:4px;
}

.section-header{
    margin-bottom:28px;
}

.benefit-grid,
.testimonial-grid,
.faq-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
}

.detail-card:hover,
.quote-card:hover,
.faq-item:hover{
    transform:translateY(-4px);
    box-shadow:var(--shadow-hover);
}

.detail-icon{
    width:52px;
    height:52px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
    background:rgba(13,45,68,.08);
    color:var(--accent);
    font-size:1.2rem;
    margin-bottom:16px;
}

.quote-mark{
    font-size:1.8rem;
    color:var(--secondary-dark);
    margin-bottom:12px;
}

.quote-attribution{
    font-weight:700;
    color:var(--primary);
}

.urgency-box{
    background:linear-gradient(135deg, rgba(13,45,68,.05), rgba(31,138,168,.08));
}

.faq-grid{
    grid-template-columns:repeat(2,1fr);
}

.final-cta-panel{
    text-align:center;
    background:var(--gradient-primary);
}

.final-cta-panel h2,
.final-cta-panel p{
    color:#fff;
}

.cta-buttons{
    margin-top:24px;
}

/* REBATE SECTION */

.rebate-panel{
    background:linear-gradient(135deg, rgba(255,255,255,.98), rgba(244,247,249,.96));
    border-radius:28px;
    padding:34px;
}

.rebate-intro{
    font-size:1.35rem;
    line-height:1.5;
    color:var(--primary);
    font-weight:600;
    margin-top:12px;
}

.rebate-intro strong{
    font-size:1.55rem;
    font-weight:900;
    color:var(--primary);
}

.rebate-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-top:30px;
}

.rebate-card{
    background:#fff;
    border-radius:22px;
    padding:26px;
    box-shadow:0 14px 30px rgba(6,25,38,.08);
    transition:var(--transition);
}

.rebate-card:hover{
    transform:translateY(-4px);
    box-shadow:var(--shadow-hover);
}

.rebate-card i{
    width:52px;
    height:52px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
    background:rgba(31,138,168,.1);
    color:var(--accent);
    font-size:1.25rem;
    margin-bottom:16px;
}

.rebate-card p{
    font-size:2rem;
    font-weight:800;
    color:var(--primary);
    margin-bottom:6px;
}

.rebate-card span{
    color:var(--light-text);
    font-weight:500;
}

.rebate-card.featured{
    background:var(--gradient-primary);
}

.rebate-card.featured h3,
.rebate-card.featured p,
.rebate-card.featured span{
    color:#fff;
}

.rebate-card.featured i{
    background:rgba(255,215,0,.15);
    color:var(--secondary);
}

.eligibility-box{
    margin-top:28px;
    background:rgba(13,45,68,.05);
    border-radius:24px;
    padding:28px;
}

.eligibility-box ul{
    list-style:none;
    display:grid;
    gap:14px;
    margin-top:16px;
}

.eligibility-box li{
    position:relative;
    padding-left:30px;
    font-weight:500;
}

.eligibility-box li::before{
    content:'\f00c';
    font-family:'Font Awesome 6 Free';
    font-weight:900;
    position:absolute;
    left:0;
    top:0;
    color:var(--accent);
}

/* STICKY PHONE CTA */

.sticky-call-bar{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    z-index:9999;
    padding:12px 16px;
    background:rgba(5,20,31,.96);
    backdrop-filter:blur(10px);
    box-shadow:0 -8px 24px rgba(0,0,0,.2);
}

.sticky-call-bar a{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    width:100%;
    padding:18px;
    border-radius:16px;
    background:var(--gradient-secondary);
    color:var(--primary);
    text-decoration:none;
    font-size:1.2rem;
    font-weight:800;
}

.sticky-call-bar i{
    font-size:1.1rem;
}

@media(min-width:992px){

    body{
        padding-bottom:0;
    }

    .sticky-call-bar{
        width:auto;
        right:24px;
        left:auto;
        bottom:24px;
        background:transparent;
        padding:0;
        box-shadow:none;
    }

    .sticky-call-bar a{
        width:auto;
        padding:18px 28px;
        border-radius:999px;
        box-shadow:0 18px 40px rgba(0,0,0,.22);
    }
}

@media(max-width:1100px){

    .hero-panel{
        grid-template-columns:1fr;
    }

    .benefit-grid,
    .testimonial-grid,
    .rebate-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .faq-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:768px){

    h1{
        font-size:2.2rem;
    }

    h2{
        font-size:1.8rem;
    }

    .hero-panel{
        padding:28px;
    }

    .benefit-grid,
    .testimonial-grid,
    .rebate-grid{
        grid-template-columns:1fr;
    }

    .service-phone-cta{
        font-size:1.25rem;
    }

    .rebate-intro{
        font-size:1.25rem;
    }

    .rebate-intro strong{
        font-size:1.45rem;
    }
}
</style>

<section class="service-hero">

    <div class="container">

        <div class="hero-panel">

            <div>

                <span class="eyebrow">
                    <i class="fas fa-snowflake"></i>
                    Basement Leak After Snow Melt
                </span>

                <h1><?php echo esc_html($hero_title); ?></h1>

                <p class="hero-subtitle">
                    <?php echo esc_html($hero_subtitle); ?>
                    This page is built for water coming into basement after snow melt situations.
                </p>

                <div class="service-trust-badges">

                    <?php foreach ($trust_badges as $badge): ?>

                        <span class="service-badge">
                            <i class="<?php echo esc_attr($badge['icon']); ?>"></i>
                            <?php echo esc_html($badge['label']); ?>
                        </span>

                    <?php endforeach; ?>

                </div>

                <a href="tel:<?php echo esc_attr($phone_href); ?>" class="btn btn-primary">
                    <i class="fas fa-phone-alt"></i>
                    <?php echo esc_html($cta_primary); ?>
                </a>

            </div>

            <div class="hero-side">

                <div class="hero-bullet-card">

                    <h3>What This Page Covers</h3>

                    <ul class="bullet-list">

                        <?php foreach ($hero_bullets as $bullet): ?>

                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo esc_html($bullet); ?></span>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

                <div class="hero-phone-block">

                    <h3><?php echo esc_html($phone_label); ?></h3>

                    <a href="tel:<?php echo esc_attr($phone_href); ?>" class="service-phone-cta">
                        <i class="fas fa-phone-alt"></i>
                        <?php echo esc_html($phone_display); ?>
                    </a>

                    <p><?php echo esc_html($phone_note); ?></p>

                </div>

            </div>

        </div>

    </div>

</section>

<section>

    <div class="container">

        <div class="section-header">

            <h2>Why people reach out when thaw-season seepage keeps returning</h2>

            <p>
                A basement leak after snow melt is often caused by fast runoff,
                frozen or saturated soil, blocked exterior drainage, or hydrostatic pressure.
            </p>

        </div>

        <div class="benefit-grid">

            <?php foreach ($benefits as $benefit): ?>

                <div class="detail-card">

                    <span class="detail-icon">
                        <i class="<?php echo esc_attr($benefit['icon']); ?>"></i>
                    </span>

                    <h3><?php echo esc_html($benefit['title']); ?></h3>

                    <p><?php echo esc_html($benefit['copy']); ?></p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section>

    <div class="container">

        <div class="section-header">
            <h2>What clients say</h2>
        </div>

        <div class="testimonial-grid">

            <?php foreach ($testimonials as $testimonial): ?>

                <div class="quote-card">

                    <div class="quote-mark">
                        <i class="fas fa-quote-left"></i>
                    </div>

                    <p><?php echo esc_html($testimonial['quote']); ?></p>

                    <p class="quote-attribution">
                        - <?php echo esc_html($testimonial['who']); ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section>

    <div class="container">

        <div class="urgency-box">

            <h2>Why call now</h2>

            <?php foreach ($urgency as $paragraph): ?>

                <p><?php echo esc_html($paragraph); ?></p>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section>

    <div class="container">

        <div class="section-header">
            <h2>FAQ</h2>
        </div>

        <div class="faq-grid">

            <?php foreach ($faqs as $faq): ?>

                <div class="faq-item">

                    <h3>
                        <i class="fas fa-question-circle"></i>
                        <?php echo esc_html($faq['question']); ?>
                    </h3>

                    <p><?php echo esc_html($faq['answer']); ?></p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="rebate-section">

    <div class="container">

        <div class="rebate-panel">

            <div class="section-header">

                <span class="eyebrow">
                    <i class="fas fa-sack-dollar"></i>
                    Mississauga Rebate Program
                </span>

                <h2>Eligible Expenses Breakdown</h2>

                <p class="rebate-intro">
                    The maximum rebate that can be applied for is
                    <strong>$7,500</strong>.
                </p>

            </div>

            <div class="rebate-grid">

                <div class="rebate-card featured">

                    <i class="fas fa-water"></i>

                    <h3>Sump Pump</h3>

                    <p>$6,000</p>

                </div>

                <div class="rebate-card">

                    <i class="fas fa-circle-nodes"></i>

                    <h3>Foundation Drain Pipe Capping</h3>

                    <p>$1,000</p>

                    <span>Weeping tile pipe capping</span>

                </div>

                <div class="rebate-card">

                    <i class="fas fa-house-flood-water"></i>

                    <h3>Downspout Disconnection</h3>

                    <p>$125</p>

                    <span>Each • Up to $500 total</span>

                </div>

                <div class="rebate-card">

                    <i class="fas fa-shield-halved"></i>

                    <h3>Storm Lateral Backwater Valve</h3>

                    <p>$1,500</p>

                    <span>Requires downspout disconnection</span>

                </div>

            </div>

            <div class="eligibility-box">

                <h3>
                    <i class="fas fa-clipboard-check"></i>
                    Eligibility Criteria
                </h3>

                <ul>

                    <li>
                        Homeowner must be a registered owner within the City of Mississauga.
                    </li>

                    <li>
                        Detached, semi-detached, duplex and townhouse properties are eligible.
                    </li>

                    <li>
                        Property must not have received a sump pump rebate within the last 10 years.
                    </li>

                    <li>
                        No outstanding taxes or by-law violations on the property.
                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>

<section class="final-cta">

    <div class="container">

        <div class="final-cta-panel">

            <h2><?php echo esc_html($final_cta_title); ?></h2>

            <p><?php echo esc_html($final_cta_subtitle); ?></p>

            <div class="cta-buttons">

                <a href="tel:<?php echo esc_attr($phone_href); ?>" class="btn btn-primary">
                    <i class="fas fa-phone-alt"></i>
                    <?php echo esc_html($final_cta_button); ?>
                </a>

            </div>

        </div>

    </div>

</section>

<div class="sticky-call-bar">

    <a href="tel:<?php echo esc_attr($phone_href); ?>">
        <i class="fas fa-phone-alt"></i>
        <span>Call Now: <?php echo esc_html($phone_display); ?></span>
    </a>

</div>

<?php wp_footer(); ?>

</body>
</html>