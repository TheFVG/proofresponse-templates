<?php
/**
 * Template Name: Sitelink - Insurance & Coverage
 */
?>
<!DOCTYPE html>
<html <?php if (function_exists('language_attributes')) { language_attributes(); } ?>>
<head>
  <meta charset="<?php echo function_exists('bloginfo') ? esc_attr(get_bloginfo('charset')) : 'UTF-8'; ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Insurance & Coverage</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <?php if (function_exists('wp_head')) { wp_head(); } ?>
  <style>
    * { box-sizing: border-box !important; margin: 0 !important; padding: 0 !important; font-family: 'Jost',sans-serif !important; }
    body { background: #0a0f1a !important; color: #fff !important; }
    .demo { background: #2563eb !important; color: #fff !important; text-align: center !important; font-size: 12px !important; padding: 8px 12px !important; }
    .demo a { color: #fff !important; text-decoration: none !important; }
    .head { border-bottom: 1px solid #1f2937 !important; position: sticky !important; top: 0 !important; z-index: 20 !important; background: rgba(10,15,26,.95) !important; }
    .head-inner { max-width: 960px !important; margin: 0 auto !important; padding: 12px 16px !important; display: flex !important; justify-content: space-between !important; align-items: center !important; }
    .cta { background: #eab308 !important; color: #111827 !important; text-decoration: none !important; font-weight: 900 !important; border-radius: 10px !important; padding: 10px 14px !important; }
    .trust { border-bottom: 1px solid #1f2937 !important; background: #111827 !important; font-size: 11px !important; color: #94a3b8 !important; }
    .trust-inner { max-width: 960px !important; margin: 0 auto !important; padding: 8px 16px !important; display: flex !important; gap: 14px !important; flex-wrap: wrap !important; justify-content: center !important; }
    .wrap { max-width: 760px !important; margin: 0 auto !important; padding: 32px 16px 48px !important; }
    h1 { color: #ffffff !important; font-size: 38px !important; font-weight: 900 !important; margin-bottom: 8px !important; }
    .urg { color: #facc15 !important; font-size: 13px !important; font-weight: 900 !important; margin-bottom: 20px !important; }
    .phone { display: inline-block !important; background: #eab308 !important; color: #111827 !important; text-decoration: none !important; font-weight: 900 !important; border-radius: 12px !important; padding: 14px 18px !important; margin-bottom: 18px !important; }
    .note { font-size: 11px !important; color: #64748b !important; margin-bottom: 18px !important; }
    .section { background: #111827 !important; border: 1px solid rgba(51,65,85,.7) !important; border-radius: 14px !important; padding: 18px !important; margin-bottom: 12px !important; }
    .section h2 { color: #facc15 !important; font-size: 16px !important; margin-bottom: 8px !important; }
    .section p { color: #cbd5e1 !important; font-size: 13px !important; line-height: 1.65 !important; }
    .bottom { text-align: center !important; margin-top: 22px !important; }
    .bottom p { color: #fca5a5 !important; font-weight: 900 !important; margin-bottom: 10px !important; }
    footer { border-top: 1px solid #1f2937 !important; text-align: center !important; color: #64748b !important; font-size: 11px !important; padding: 16px !important; }
  </style>
</head>
<body <?php if (function_exists('body_class')) { body_class(); } ?>>
<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>
  <header class="head"><div class="head-inner"><span style="font-size:12px;color:#94a3b8;">Proof Response Group</span><a class="cta" href="tel:18887932080">(888) 793-2080</a></div></header>
  <div class="trust"><div class="trust-inner"><span>Licensed</span><span>Insurance Billed</span><span>Same-Day</span><span>4.9 Stars</span></div></div>
  <main class="wrap">
    <h1>Insurance & Coverage</h1>
    <p class="urg">Not sure if you're covered? Call us. We'll tell you in 2 minutes.</p>
    <a class="phone" href="tel:1-888-480-7473">CALL NOW: 1-888-480-7473</a>
    <p class="note">24/7. No hold. No menus. Active emergencies only.</p>
    <section class='section'><h2>We Bill Your Insurance Directly.</h2><p>You do not pay us. Your insurance company pays us. In most emergency situations, your homeowner's policy covers the full cost of restoration. Your out-of-pocket is limited to your deductible.</p></section><section class='section'><h2>What Is Typically Covered.</h2><p>Sudden water damage (burst pipes, appliance failures). Wind and hail damage to roofing and siding. Ice dam water intrusion. Fallen tree damage. Smoke damage from nearby wildfires. All typically covered under standard Canadian homeowner policies.</p></section><section class='section'><h2>What May Not Be Covered.</h2><p>Gradual damage (slow leaks over time). Lack of maintenance. Overland flooding without specific endorsement. However, most homeowners are surprised to learn their policy covers more than they think.</p></section><section class='section'><h2>We Maximize Your Claim.</h2><p>Insurance companies have adjusters working for them. We work for you. Our documentation process is specifically designed to ensure you receive the maximum payout your policy allows. We fight for every dollar.</p></section>
    <div class="bottom"><p>Don't Wait. Damage Compounds.</p><a class="phone" href="tel:1-888-480-7473">1-888-480-7473</a></div>
  </main>
  <footer>Proof Response Group | Licensed & Insured | 24/7 Emergency Dispatch</footer>
  <?php if (function_exists('wp_footer')) { wp_footer(); } ?>
</body>
</html>
