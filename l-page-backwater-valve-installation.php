<?php
/**
 * Template Name: PPC - Backwater Valve Install Service
 * Description: Single-page landing template for backwater valve install and replacement services
 */
$page_data = [
    'page_title' => 'Backwater Valve Service',
    'meta_title' => 'Backwater Valve Service | Installation And Replacement Help',
    'hero_title' => 'Backwater Valve Service',
    'hero_subtitle' => 'Professional installation, replacement, and inspection support to reduce sewage backup risk.',
    'hero_anchor' => 'backwaterValveInstallHelp',
    'phone_label' => 'Speak To A Backwater Valve Specialist',
    'phone_note' => 'Installation and replacement support',
    'phone_href' => '8887932080',
    'phone_display' => '(888) 793-2080',
    'cta_primary' => 'Request Valve Service',
    'form_title' => 'Book Your Backwater Valve Project',
    'form_intro' => 'Share your setup details and we will map out the right next step quickly.',
    'form_source' => 'backwater_valve_installation',
    'form_field_label' => 'What do you need help with?',
    'form_button' => 'Review My Valve Project',
    'hero_bullets' => [
        'Need help with backwater valve system installation in Mississauga homes?',
        'Booking backwater valve system installation for Brampton properties',
        'Planning to install a backwater valve in Brampton before spring storms',
        'Comparing certified backwater valve contractors in Brampton',
    ],
    'trust_badges' => [
        ['icon' => 'fas fa-shield-halved', 'label' => 'Valve Installation'],
        ['icon' => 'fas fa-rotate', 'label' => 'Valve Replacement'],
        ['icon' => 'fas fa-house-flood-water', 'label' => 'Basement Protection'],
    ],
    'benefits' => [
        [
            'icon' => 'fas fa-magnifying-glass',
            'title' => 'Correct Valve Selection',
            'copy' => 'If you are searching for the best backwater valve installers in Brampton, we explain valve type, orientation, and cleanout access before work begins.',
        ],
        [
            'icon' => 'fas fa-shield-halved',
            'title' => 'Local Installation Planning',
            'copy' => 'Homeowners who start with backwater valve system installation near me results get clearer timelines when line depth and permit requirements are reviewed early.',
        ],
        [
            'icon' => 'fas fa-route',
            'title' => 'Basement Flood Risk Reduction',
            'copy' => 'A proper sewer-line backwater valve system installation helps block reverse flow and protects lower-level fixtures during heavy system surges.',
        ],
    ],
    'testimonials' => [
        [
            'quote' => 'I looked for a local backwater valve installer option near me and chose this team because they explained every step and kept the project clean.',
            'who' => 'Jordan, Homeowner',
        ],
        [
            'quote' => 'Our old assembly needed backwater valve install and replacement support, and they handled inspection, permitting, and final testing smoothly.',
            'who' => 'Riley, Property Owner',
        ],
    ],
    'urgency' => [
        'If you are still comparing install-a-backwater-valve Brampton service options, schedule before peak storm season to avoid emergency excavation delays.',
        'Many owners wait until backups happen, but planning for early backwater valve unit replacement is safer and usually more affordable.',
    ],
    'faqs' => [
        [
            'question' => 'Do you provide full backwater valve system installation support?',
            'answer' => 'Yes. We handle complete backwater valve system installation work, line preparation, valve placement, and final flow-direction testing.',
        ],
        [
            'question' => 'Can you help with a mainline backwater-valve system update?',
            'answer' => 'Yes, we regularly service and replace mainline backwater-valve system assemblies where wear, debris, or access issues are present.',
        ],
        [
            'question' => 'Do you install valves in finished lower levels?',
            'answer' => 'Yes. We plan carefully when a backwater valve in the basement utility area needs clean access and minimal disruption.',
        ],
        [
            'question' => 'What if my valve is located near finished floors?',
            'answer' => 'We frequently work around backwater valve setups in basement layouts and protect nearby surfaces while opening and restoring the service area.',
        ],
    ],
    'final_cta_title' => 'Ready To Protect Your Property From Sewer Backup?',
    'final_cta_subtitle' => 'Call now to review installation, inspection, or replacement options for your backwater valve system.',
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
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<style>
:root{
    --primary:#0f2438;
    --primary-light:#1e4666;
    --primary-dark:#08111b;
    --secondary:#ffbf1f;
    --secondary-dark:#f29f05;
    --accent:#1f9bb0;
    --light-bg:#f5f9fb;
    --dark-text:#122231;
    --light-text:#4f6578;
    --white:#ffffff;
    --border:#d6e2eb;
    --shadow:0 18px 38px rgba(9, 28, 43, 0.12);
    --shadow-hover:0 24px 48px rgba(9, 28, 43, 0.17);
    --transition:all .3s ease;
    --gradient-primary:linear-gradient(140deg, #0f2438 0%, #1e4666 100%);
    --gradient-secondary:linear-gradient(135deg, #ffd162 0%, #ffbf1f 42%, #f29f05 100%);
}
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Manrope',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
}
html{
    scroll-behavior:smooth;
}
body{
    color:var(--dark-text);
    line-height:1.65;
    overflow-x:hidden;
    background:
        radial-gradient(circle at 6% 8%, rgba(255,191,31,.18) 0%, rgba(255,191,31,0) 34%),
        radial-gradient(circle at 94% 4%, rgba(31,155,176,.18) 0%, rgba(31,155,176,0) 30%),
        linear-gradient(180deg, #fbfdff 0%, #f5f9fb 100%);
    font-weight:400;
    padding-bottom:98px;
}
.container{
    width:100%;
    max-width:1280px;
    margin:0 auto;
    padding:0 18px;
}
section{
    padding:46px 0;
    position:relative;
}
h1,h2,h3,h4{
    color:var(--primary);
    line-height:1.14;
}
h1{
    font-size:2rem;
    font-weight:800;
    letter-spacing:-.03em;
}
h2{
    font-size:1.8rem;
    font-weight:800;
    margin-bottom:16px;
    letter-spacing:-.02em;
}
h3{
    font-size:1.15rem;
    font-weight:700;
}
p{
    color:var(--light-text);
    font-size:1rem;
    margin-bottom:1rem;
}
.btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:15px 28px;
    border-radius:14px;
    font-weight:800;
    text-decoration:none;
    text-transform:uppercase;
    letter-spacing:.35px;
    transition:var(--transition);
    border:none;
    cursor:pointer;
}
.btn-primary{
    background:var(--gradient-secondary);
    color:#1f2a34;
    box-shadow:0 14px 28px rgba(242,159,5,.25);
}
.btn:hover{
    transform:translateY(-2px);
}
.service-hero{
    padding-top:8px;
}
.hero-panel{
    display:grid;
    grid-template-columns:1fr;
    gap:22px;
    background:linear-gradient(140deg, rgba(255,255,255,.98), rgba(248,252,255,.94));
    border:1px solid rgba(214,226,235,.95);
    border-radius:26px;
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
    width:250px;
    height:250px;
    background:rgba(255,191,31,.15);
    top:-126px;
    right:-74px;
}
.hero-panel::after{
    width:190px;
    height:190px;
    background:rgba(31,155,176,.12);
    bottom:-90px;
    left:-62px;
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
    background:rgba(15,36,56,.08);
    color:var(--primary);
    font-size:.82rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.07em;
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
    gap:10px;
    margin-bottom:28px;
}
.service-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:9px 13px;
    border-radius:999px;
    background:rgba(15,36,56,.05);
    border:1px solid rgba(15,36,56,.09);
    color:var(--primary);
    font-size:.87rem;
    font-weight:700;
}
.hero-actions{
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    margin:28px 0 0;
}
.hero-side{
    display:grid;
    gap:20px;
}
.hero-bullet-card,
.detail-card,
.quote-card,
.faq-item,
.urgency-box,
.final-cta-panel,
.rebate-panel{
    background:rgba(255,255,255,.96);
    border:1px solid rgba(214,226,235,.95);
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
    font-weight:600;
}
.bullet-list i{
    color:var(--accent);
    margin-top:4px;
}
.hero-phone-block{
    background:var(--gradient-primary);
    padding:30px;
    border-radius:24px;
    box-shadow:0 16px 34px rgba(8,17,27,.28);
    position:relative;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.12);
}
.hero-phone-block::before{
    content:'';
    position:absolute;
    top:-36px;
    right:-36px;
    width:130px;
    height:130px;
    background:rgba(255,255,255,.06);
    border-radius:50%;
}
.hero-phone-block h3{
    color:#fff;
    font-size:1.36rem;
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
    font-size:.98rem;
    font-weight:600;
    margin:16px 0 6px;
}
.hero-phone-note{
    font-size:.93rem;
    opacity:.9;
    margin-bottom:0;
}
.service-phone-cta{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:14px;
    width:100%;
    padding:18px 22px;
    border-radius:16px;
    background:var(--gradient-secondary);
    color:#1d2a33;
    text-decoration:none;
    font-weight:900;
    font-size:1.32rem;
    margin:18px 0 14px;
    box-shadow:0 10px 22px rgba(0,0,0,.2);
    transition:var(--transition);
    position:relative;
    z-index:1;
}
.service-phone-cta:hover{
    transform:translateY(-2px);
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
    gap:22px;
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
    background:rgba(15,36,56,.08);
    color:var(--accent);
    font-size:1.15rem;
    margin-bottom:16px;
}
.quote-card{
    background:linear-gradient(180deg, rgba(255,255,255,.98), rgba(247,251,254,.9));
}
.quote-mark{
    font-size:1.7rem;
    color:var(--secondary-dark);
    margin-bottom:12px;
}
.quote-attribution{
    color:var(--primary);
    font-weight:800;
    margin-bottom:0;
}
.urgency-box{
    background:linear-gradient(130deg, rgba(15,36,56,.05), rgba(31,155,176,.08));
}
.urgency-box p:last-child,
.faq-item p:last-child,
.detail-card p:last-child,
.quote-card p:last-child{
    margin-bottom:0;
}
.rebate-panel{
    background:linear-gradient(140deg, rgba(255,255,255,.98), rgba(247,251,254,.96));
    border-radius:28px;
    padding:34px;
}
.rebate-intro{
    font-size:1.28rem;
    line-height:1.5;
    color:var(--primary);
    font-weight:700;
    margin-top:12px;
}
.rebate-intro strong{
    font-size:1.55rem;
    font-weight:900;
    color:var(--primary);
}
.rebate-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:18px;
    margin-top:30px;
}
.rebate-card{
    background:#fff;
    border:1px solid rgba(214,226,235,.75);
    border-radius:20px;
    padding:24px;
    box-shadow:0 10px 24px rgba(9,28,43,.08);
    transition:var(--transition);
}
.rebate-card:hover{
    transform:translateY(-4px);
    box-shadow:var(--shadow-hover);
}
.rebate-card i{
    width:50px;
    height:50px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
    background:rgba(31,155,176,.12);
    color:var(--accent);
    font-size:1.2rem;
    margin-bottom:16px;
}
.rebate-card h3{
    margin-bottom:10px;
}
.rebate-card p{
    font-size:1.9rem;
    font-weight:900;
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
    background:rgba(255,209,98,.16);
    color:#ffd162;
}
.final-cta-panel{
    text-align:center;
    background:var(--gradient-primary);
    border-color:rgba(8,17,27,.22);
    padding:30px 22px;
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
.sticky-call-bar{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    z-index:9999;
    padding:12px 16px calc(12px + env(safe-area-inset-bottom));
    background:rgba(8,17,27,.95);
    backdrop-filter:blur(10px);
    box-shadow:0 -8px 24px rgba(0,0,0,.2);
}
.sticky-call-bar a{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    width:100%;
    padding:17px;
    border-radius:14px;
    background:var(--gradient-secondary);
    color:#1d2a33;
    text-decoration:none;
    font-size:1.12rem;
    font-weight:900;
}
.sticky-call-bar i{
    font-size:1.05rem;
}
.shape-divider{
    position:absolute;
    width:180px;
    height:180px;
    border-radius:40px;
    background:linear-gradient(135deg, rgba(255,191,31,.14), rgba(31,155,176,.14));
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
        padding:58px 0;
    }
    h1{
        font-size:2.55rem;
    }
    h2{
        font-size:2.1rem;
    }
    h3{
        font-size:1.26rem;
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
    .rebate-grid{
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
        box-shadow:0 16px 34px rgba(0,0,0,.24);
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
    .rebate-grid{
        grid-template-columns:repeat(4,1fr);
    }
}
@media(max-width:768px){
    .service-phone-cta{
        font-size:1.2rem;
    }
    .rebate-intro{
        font-size:1.2rem;
    }
    .rebate-intro strong{
        font-size:1.4rem;
    }
}
</style>

<section class="service-hero" id="hero">
    <div class="container">
        <div class="hero-panel">
            <div class="hero-copy">
                <span class="eyebrow">
                    <i class="fas fa-shield-halved"></i>
                    Backwater Valve Install Service
                </span>
                <h1><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subtitle">
                    <?php echo esc_html($hero_subtitle); ?>
                    We help homeowners reduce mainline backup risk with practical valve planning and code-aware installation methods.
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
                <h2>Why homeowners plan valve work before problems escalate</h2>
                <p>
                    Backwater valve projects are often scheduled after minor backups, recurring drain concerns,
                    or during renovation work when improving sewer protection becomes a priority.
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
                    When line condition, access constraints, and restoration scope are reviewed early,
                    project planning is smoother and unexpected costs are easier to avoid.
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

<section class="rebate-section">
    <div class="container">
        <div class="rebate-panel">
            <div class="section-header">
                <span class="eyebrow">
                    <i class="fas fa-sack-dollar"></i>
                    Rebate Support
                </span>
                <h2>Eligible Expenses Breakdown</h2>
                <p class="rebate-intro">
                    The maximum rebate that can be applied for is
                    <strong>$7,500</strong>.
                </p>
            </div>
            <div class="rebate-grid">
                <div class="rebate-card featured">
                    <i class="fas fa-shield-halved"></i>
                    <h3>Storm Lateral Backwater Valve</h3>
                    <p>$1,500</p>
                    <span>Requires downspout disconnection.</span>
                </div>
                <div class="rebate-card">
                    <i class="fas fa-water"></i>
                    <h3>Sump Pump</h3>
                    <p>$6,000</p>
                    <span>May apply when paired with eligible flood-prevention work.</span>
                </div>
                <div class="rebate-card">
                    <i class="fas fa-circle-nodes"></i>
                    <h3>Foundation Drain Pipe Capping</h3>
                    <p>$1,000</p>
                    <span>Weeping tile pipe capping.</span>
                </div>
                <div class="rebate-card">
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
