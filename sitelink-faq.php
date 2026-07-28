<?php
/**
 * Template Name: Sitelink - Frequently Asked Questions
 */
?>
<!DOCTYPE html>
<html <?php if (function_exists('language_attributes')) { language_attributes(); } ?>>
<head>
  <meta charset="<?php echo function_exists('bloginfo') ? esc_attr(get_bloginfo('charset')) : 'UTF-8'; ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frequently Asked Questions</title>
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
    <h1>Frequently Asked Questions</h1>
    <p class="urg">Have a question? Call us. We answer faster than you can read.</p>
    <a class="phone" href="tel:18887932080">CALL NOW: (888) 793-2080</a>
    <p class="note">24/7. No hold. No menus. Active emergencies only.</p>
    <section class='section'><h2>How quickly can you respond?</h2><p>For active emergencies, we typically dispatch a local crew within 2-4 hours depending on your location and the severity of the event. Same-day response is standard.</p></section><section class='section'><h2>Do I have to pay anything upfront?</h2><p>No. We bill your insurance company directly. In most cases, your out-of-pocket cost is $0 beyond your standard deductible.</p></section><section class='section'><h2>What if my insurance denies the claim?</h2><p>We document everything to professional standards specifically to prevent denials. If a denial occurs, we assist with the appeal process and provide additional documentation.</p></section><section class='section'><h2>Are your contractors licensed?</h2><p>Yes. Every technician in our network is licensed, insured, and IICRC certified. We verify credentials before any contractor enters your home.</p></section><section class='section'><h2>Do you serve my city?</h2><p>We serve all major Tier 2 and Tier 3 Canadian cities. Call us and we will confirm coverage in your specific area immediately.</p></section><section class='section'><h2>What should I do while waiting for your crew?</h2><p>Ensure everyone is safe. Do not enter standing water near electrical panels. Document visible damage with photos. Do not throw anything away or start cleaning until our crew arrives.</p></section>
    <div class="bottom"><p>Don't Wait. Damage Compounds.</p><a class="phone" href="tel:18887932080">(888) 793-2080</a></div>
  </main>
  <footer>Proof Response Group | Licensed & Insured | 24/7 Emergency Dispatch</footer>
  <?php if (function_exists('wp_footer')) { wp_footer(); } ?>
</body>
</html>
