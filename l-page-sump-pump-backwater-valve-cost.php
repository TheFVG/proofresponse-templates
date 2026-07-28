

<?php
/**
 * Template Name: PPC - Sump Pump And Backwater Valve Pricing
 * Description: Single-page landing template for sump pump and backwater valve pricing guidance
 */
$page_data = [
    'page_title' => 'Sump Pump And Backwater Valve Pricing',
    'meta_title' => 'Sump Pump And Backwater Valve Pricing | Cost Help',
    'hero_title' => 'Sump Pump And Backwater Valve Pricing',
    'hero_subtitle' => 'Clear pricing guidance for installation and replacement planning in Mississauga, Brampton, and nearby areas.',
    'hero_anchor' => 'sumpPumpBackwaterCost',
    'phone_label' => 'Speak To A Cost Specialist',
    'phone_note' => 'Installation and replacement pricing help',
    'phone_href' => '8887932080',
    'phone_display' => '(888) 793-2080',
    'cta_primary' => 'Call For Pricing Help',
    'form_title' => 'Book Your Sump Pump Project',
    'form_intro' => 'Share your setup details and we will map out the right next step quickly.',
    'form_source' => 'sump_pump_backwater_valve_cost',
    'form_field_label' => 'What do you need help with?',
    'form_button' => 'Review My Pump Project',
    'hero_bullets' => [
        'Looking at typical sump pump installation project cost ranges',
        'Comparing expected sump pump replacement project cost before failures',
        'Reviewing sump pump setup pricing in Ontario homes',
        'Checking sump pump setup budget expectations in Mississauga',
    ],
    'trust_badges' => [
        ['icon' => 'fas fa-water', 'label' => 'Sump Pump Cost Planning'],
        ['icon' => 'fas fa-shield-halved', 'label' => 'Backwater Valve Pricing Planning'],
        ['icon' => 'fas fa-calculator', 'label' => 'Transparent Pricing Guidance'],
    ],
    'benefits' => [
        [
            'icon' => 'fas fa-magnifying-glass',
            'title' => 'Sump Pump Installation Pricing',
            'copy' => 'If you are evaluating sump pump system cost to install options, we explain the labor, materials, pit conditions, and discharge complexity that drive the final quote.',
        ],
        [
            'icon' => 'fas fa-shield-halved',
            'title' => 'Backwater Valve Pricing',
            'copy' => 'For owners asking about the total cost to install a sump pump system alongside backflow protection, we provide side-by-side scopes so budgeting is easier.',
        ],
        [
            'icon' => 'fas fa-route',
            'title' => 'Regional Cost Clarity',
            'copy' => 'When people ask how much does it cost to install a residential sump pump, we break down local variables including access, pit work, valve quality, and permit needs.',
        ],
    ],
    'testimonials' => [
        [
            'quote' => 'The backwater valve installation pricing details were clear, and we finally understood what actually changes costs from one home to another.',
            'who' => 'Amir, Homeowner',
        ],
        [
            'quote' => 'We needed backwater valve installation pricing estimates in Brampton and got a practical quote with no vague line items.',
            'who' => 'Nora, Property Owner',
        ],
    ],
    'urgency' => [
        'If you are comparing cost of backwater valve installation in Brampton properties, request an inspection early before emergency conditions raise complexity.',
        'Most homeowners asking about backwater valve project cost get better planning outcomes when they scope work before spring flood season.',
    ],
    'faqs' => [
        [
            'question' => 'How is sump pump installation pricing built?',
            'answer' => 'Typical sump pump installation project cost across Ontario can vary by pit readiness, discharge distance, electrical requirements, and chosen pump quality.',
        ],
        [
            'question' => 'What affects Mississauga sump pricing most?',
            'answer' => 'For sump pump installation pricing within Mississauga projects, access limits, discharge routing, and backup power options are common price drivers.',
        ],
        [
            'question' => 'How should I budget for a failed unit?',
            'answer' => 'Sump pump replacement pricing depends on whether the pit, check valve, and discharge line can stay in place or need updates.',
        ],
        [
            'question' => 'How do backwater valve estimates work in Brampton?',
            'answer' => 'We outline backwater valve installation pricing for Brampton homes and explain the cost to install a backwater valve system based on line depth and access.',
        ],
        [
            'question' => 'What if I need full cost clarity before committing?',
            'answer' => 'If you are asking how much does it cost in total to install a backwater valve system in an existing home, we provide a written scope that separates required and optional line items.',
        ],
    ],
    'final_cta_title' => 'Need A Realistic Cost Range Before You Book?',
    'final_cta_subtitle' => 'Call now for clear sump pump and backwater valve pricing guidance built around your property.',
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
    font-family:'Jost','Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
}
html{
    scroll-behavior:smooth;
}
body{
    color:var(--dark-text);
    line-height:1.65;
    overflow-x:hidden;
    background:
        radial-gradient(circle at top left, rgba(255,215,0,.18), transparent 28%),
        radial-gradient(circle at top right, rgba(31,138,168,.14), transparent 24%),
        var(--white);
    font-weight:300;
    padding-bottom:98px;
}
.container{
    width:100%;
    max-width:1320px;
    margin:0 auto;
    padding:0 18px;
}
section{
    padding:44px 0;
    position:relative;
}
h1,h2,h3,h4{
    color:var(--primary);
    line-height:1.12;
}
h1{
    font-size:2rem;
    font-weight:800;
    letter-spacing:-1px;
}
h2{
    font-size:1.8rem;
    font-weight:700;
    margin-bottom:16px;
}
h3{
    font-size:1.2rem;
    font-weight:700;
}
p{
    color:var(--light-text);
    font-size:1.02rem;
    margin-bottom:1rem;
}
.btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:15px 28px;
    border-radius:12px;
    font-weight:700;
    text-decoration:none;
    text-transform:uppercase;
    letter-spacing:.4px;
    transition:var(--transition);
    border:none;
    cursor:pointer;
}
.btn-primary{
    background:var(--gradient-secondary);
    color:var(--primary);
    box-shadow:var(--shadow);
}
.btn:hover{
    transform:translateY(-2px);
}
.service-hero{
    padding-top:0;
}
.hero-panel{
    display:grid;
    grid-template-columns:1fr;
    gap:22px;
    background:linear-gradient(135deg, rgba(255,255,255,.98), rgba(244,247,249,.96));
    border:1px solid rgba(219,228,234,.95);
    border-radius:24px;
    padding:26px;
    box-shadow:var(--shadow);
    position:relative;
    overflow:hidden;
}
.hero-panel::before,
.hero-panel::after{
    content:'';
    position:absolute;
    border-radius:50%;
    pointer-events:none;
}
.hero-panel::before{
    width:240px;
    height:240px;
    background:rgba(255,215,0,.12);
    top:-120px;
    right:-60px;
}
.hero-panel::after{
    width:180px;
    height:180px;
    background:rgba(31,138,168,.1);
    bottom:-90px;
    left:-60px;
}
.hero-copy,
.hero-side{
    position:relative;
    z-index:1;
}
.eyebrow{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:8px 14px;
    border-radius:999px;
    background:rgba(13,45,68,.08);
    color:var(--primary);
    font-size:.86rem;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.6px;
    margin-bottom:18px;
}
.hero-subtitle{
    font-size:1rem;
    max-width:720px;
    margin:14px 0 18px;
}
.service-trust-badges{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:28px;
}
.service-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:9px 13px;
    border-radius:999px;
    background:rgba(13,45,68,.06);
    border:1px solid rgba(13,45,68,.08);
    color:var(--primary);
    font-size:.88rem;
    font-weight:600;
}
.hero-actions{
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    margin:28px 0 0;
}
.hero-side{
    display:grid;
    gap:22px;
}
.hero-bullet-card,
.detail-card,
.quote-card,
.faq-item,
.urgency-box,
.final-cta-panel,
.pricing-panel{
    background:rgba(255,255,255,.96);
    border:1px solid rgba(219,228,234,.95);
    border-radius:20px;
    box-shadow:var(--shadow);
}
.hero-bullet-card{
    padding:22px;
}
.hero-bullet-card h3{
    margin-bottom:14px;
}
.bullet-list{
    list-style:none;
    display:grid;
    gap:14px;
}
.bullet-list li{
    display:flex;
    align-items:flex-start;
    gap:12px;
    color:var(--dark-text);
    font-weight:500;
}
.bullet-list i{
    color:var(--accent);
    margin-top:4px;
}
.hero-phone-block{
    background:var(--gradient-primary);
    padding:32px;
    border-radius:28px;
    box-shadow:var(--shadow);
    position:relative;
    overflow:hidden;
    border:1px solid rgba(13,45,68,.2);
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
.hero-phone-label,
.hero-phone-note{
    color:#fff;
    position:relative;
    z-index:1;
}
.hero-phone-label{
    font-size:1rem;
    font-weight:600;
    margin:16px 0 6px;
}
.hero-phone-note{
    font-size:.95rem;
    opacity:.88;
    margin-bottom:0;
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
.section-shell{
    background:transparent;
    border:none;
    border-radius:0;
    box-shadow:none;
    overflow:visible;
}
.section-header{
    max-width:760px;
    margin-bottom:22px;
}
.section-header p:last-child{
    margin-bottom:0;
}
.benefit-grid,
.testimonial-grid,
.faq-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:24px;
}
.detail-card,
.quote-card,
.faq-item,
.urgency-box,
.final-cta-panel{
    padding:22px;
    transition:var(--transition);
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
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
    background:rgba(13,45,68,.08);
    color:var(--accent);
    font-size:1.2rem;
    margin-bottom:16px;
}
.quote-card{
    background:linear-gradient(180deg, rgba(255,255,255,.98), rgba(244,247,249,.92));
}
.quote-mark{
    font-size:1.8rem;
    color:var(--secondary-dark);
    margin-bottom:12px;
}
.quote-attribution{
    color:var(--primary);
    font-weight:700;
    margin-bottom:0;
}
.urgency-box{
    background:linear-gradient(135deg, rgba(13,45,68,.05), rgba(31,138,168,.08));
}
.urgency-box p:last-child,
.faq-item p:last-child,
.detail-card p:last-child,
.quote-card p:last-child{
    margin-bottom:0;
}
/* PRICING / REBATE SECTION */
.pricing-panel{
    background:linear-gradient(135deg, rgba(255,255,255,.98), rgba(244,247,249,.96));
    border-radius:28px;
    padding:34px;
}
.pricing-intro{
    font-size:1.35rem;
    line-height:1.5;
    color:var(--primary);
    font-weight:600;
    margin-top:12px;
}
.pricing-intro strong{
    font-size:1.55rem;
    font-weight:900;
    color:var(--primary);
}
.pricing-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:20px;
    margin-top:30px;
}
.pricing-card{
    background:#fff;
    border-radius:22px;
    padding:26px;
    box-shadow:0 14px 30px rgba(6,25,38,.08);
    transition:var(--transition);
}
.pricing-card:hover{
    transform:translateY(-4px);
    box-shadow:var(--shadow-hover);
}
.pricing-card i{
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
.pricing-card h3{
    margin-bottom:10px;
}
.pricing-card p{
    font-size:2rem;
    font-weight:800;
    color:var(--primary);
    margin-bottom:6px;
}
.pricing-card span{
    color:var(--light-text);
    font-weight:500;
}
.pricing-card.featured{
    background:var(--gradient-primary);
}
.pricing-card.featured h3,
.pricing-card.featured p,
.pricing-card.featured span{
    color:#fff;
}
.pricing-card.featured i{
    background:rgba(255,215,0,.15);
    color:var(--secondary);
}
.final-cta-panel{
    text-align:center;
    background:var(--gradient-primary);
    border-color:rgba(13,45,68,.25);
    padding:28px 22px;
}
.final-cta-panel h2,
.final-cta-panel p{
    color:var(--white);
}
.cta-buttons{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:14px;
    margin-top:24px;
}
/* STICKY PHONE CTA */
.sticky-call-bar{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    z-index:9999;
    padding:12px 16px calc(12px + env(safe-area-inset-bottom));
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
.shape-divider{
    position:absolute;
    width:180px;
    height:180px;
    border-radius:40px;
    background:linear-gradient(135deg, rgba(255,215,0,.12), rgba(31,138,168,.12));
    transform:rotate(18deg);
    pointer-events:none;
    opacity:.55;
}
.shape-divider.bottom-left{
    bottom:24px;
    left:3%;
}
@media(min-width:768px){
    .container{
        padding:0 24px;
    }
    section{
        padding:56px 0;
    }
    h1{
        font-size:2.6rem;
    }
    h2{
        font-size:2.1rem;
    }
    h3{
        font-size:1.3rem;
    }
    .hero-panel{
        padding:36px;
    }
    .detail-card,
    .quote-card,
    .faq-item,
    .urgency-box,
    .hero-bullet-card,
    .hero-phone-block{
        padding:28px;
    }
    .pricing-grid{
        grid-template-columns:repeat(2,1fr);
    }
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
@media(min-width:1101px){
    .hero-panel{
        grid-template-columns:minmax(0,1.2fr) minmax(340px,.8fr);
        gap:34px;
        padding:44px;
        border-radius:34px;
    }
    .benefit-grid,
    .testimonial-grid{
        grid-template-columns:repeat(3,minmax(0,1fr));
    }
    .faq-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
    .pricing-grid{
        grid-template-columns:repeat(4,1fr);
    }
}
@media(max-width:768px){
    .service-phone-cta{
        font-size:1.25rem;
    }
    .pricing-intro{
        font-size:1.25rem;
    }
    .pricing-intro strong{
        font-size:1.45rem;
    }
}
</style>
<section class="service-hero" id="hero">
    <div class="container">
        <div class="hero-panel">
            <div class="hero-copy">
                <span class="eyebrow">
                    <i class="fas fa-calculator"></i>
                    Sump Pump + Backwater Valve Pricing
                </span>
                <h1><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subtitle">
                    <?php echo esc_html($hero_subtitle); ?>
                    We focus on practical pricing details so you can budget confidently before installation day.
                </p>
                <?php if (!empty($trust_badges)) : ?>
                    <div class="service-trust-badges">
                        <?php foreach ($trust_badges as $badge) : ?>
                            <span class="service-badge">
                                <i class="<?php echo esc_attr($badge['icon']); ?>"></i>
                                <?php echo esc_html($badge['label']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="hero-actions">
                    <a href="tel:<?php echo esc_attr($phone_href); ?>" class="btn btn-primary">
                        <i class="fas fa-phone-alt"></i>
                        <span><?php echo esc_html($cta_primary); ?></span>
                    </a>
                </div>
            </div>
            <div class="hero-side">
                <div class="hero-bullet-card">
                    <h3>
                        <i class="fas fa-list-check"></i>
                        What This Page Covers
                    </h3>
                    <ul class="bullet-list">
                        <?php foreach ($hero_bullets as $bullet) : ?>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo esc_html($bullet); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="hero-phone-block">
                    <h3>
                        <i class="fas fa-phone-volume"></i>
                        <?php echo esc_html($phone_label); ?>
                    </h3>
                    <a href="tel:<?php echo esc_attr($phone_href); ?>" class="service-phone-cta">
                        <i class="fas fa-phone-alt"></i>
                        <span><?php echo esc_html($phone_display); ?></span>
                    </a>
                    <p class="hero-phone-label"><?php echo esc_html($phone_label); ?></p>
                    <p class="hero-phone-note"><?php echo esc_html($phone_note); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="content-section">
    <span class="shape-divider bottom-left"></span>
    <div class="container">
        <div class="section-shell">
            <div class="section-header">
                <h2>Why people request cost guidance before booking</h2>
                <p>
                    Accurate pricing depends on site access, pit condition, discharge routing, valve type,
                    and whether both sump pump and backwater valve work are completed together in one scope.
                </p>
            </div>
            <div class="benefit-grid">
                <?php foreach ($benefits as $benefit) : ?>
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
    </div>
</section>
<section class="content-section">
    <div class="container">
        <div class="section-shell">
            <div class="section-header">
                <h2>What clients say</h2>
            </div>
            <div class="testimonial-grid">
                <?php foreach ($testimonials as $testimonial) : ?>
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
    </div>
</section>
<section class="content-section">
    <div class="container">
        <div class="section-shell">
            <div class="urgency-box">
                <h2>Why call now</h2>
                <?php foreach ($urgency as $paragraph) : ?>
                    <p><?php echo esc_html($paragraph); ?></p>
                <?php endforeach; ?>
                <p>
                    When your current layout and service goals are documented early,
                    it is easier to avoid scope surprises and compare quotes fairly.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="content-section">
    <div class="container">
        <div class="section-shell">
            <div class="section-header">
                <h2>FAQ</h2>
            </div>
            <div class="faq-grid">
                <?php foreach ($faqs as $faq) : ?>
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
    </div>
</section>
<section class="pricing-section">
    <div class="container">
        <div class="pricing-panel">
            <div class="section-header">
                <span class="eyebrow">
                    <i class="fas fa-sack-dollar"></i>
                    Rebate And Pricing Support
                </span>
                <h2>Eligible Expenses Breakdown</h2>
                <p class="pricing-intro">
                    The maximum rebate that can be applied for is
                    <strong>$7,500</strong>.
                </p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card featured">
                    <i class="fas fa-water"></i>
                    <h3>Sump Pump</h3>
                    <p>$6,000</p>
                    <span>Potential eligible rebate amount for qualifying work.</span>
                </div>
                <div class="pricing-card">
                    <i class="fas fa-shield-halved"></i>
                    <h3>Storm Lateral Backwater Valve</h3>
                    <p>$1,500</p>
                    <span>May require downspout disconnection.</span>
                </div>
                <div class="pricing-card">
                    <i class="fas fa-circle-nodes"></i>
                    <h3>Foundation Drain Pipe Capping</h3>
                    <p>$1,000</p>
                    <span>Weeping tile pipe capping.</span>
                </div>
                <div class="pricing-card">
                    <i class="fas fa-house-flood-water"></i>
                    <h3>Downspout Disconnection</h3>
                    <p>$125</p>
                    <span>Each eligible downspout, up to $500 total.</span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="final-cta">
    <div class="container">
        <div class="section-shell">
            <div class="final-cta-panel">
                <h2><?php echo esc_html($final_cta_title); ?></h2>
                <p><?php echo esc_html($final_cta_subtitle); ?></p>
                <div class="cta-buttons">
                    <a href="tel:<?php echo esc_attr($phone_href); ?>" class="btn btn-primary">
                        <i class="fas fa-phone-alt"></i>
                        <span><?php echo esc_html($final_cta_button); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="sticky-call-bar" aria-label="Call now">
    <a href="tel:<?php echo esc_attr($phone_href); ?>">
        <i class="fas fa-phone-alt"></i>
        <span>Call Now: <?php echo esc_html($phone_display); ?></span>
    </a>
</div>
<?php wp_footer(); ?>
</body>
</html>