
<?php
/**
 * Template Name: Landing - Flood / Water Damage Response
 */
?>
<!DOCTYPE html>
<html <?php if (function_exists('language_attributes')) { language_attributes(); } ?>>
<head>
  <meta charset="<?php echo function_exists('bloginfo') ? esc_attr(get_bloginfo('charset')) : 'UTF-8'; ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Emergency Flood Cleanup - 24/7 Water Damage Response</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <?php if (function_exists('wp_head')) { wp_head(); } ?>
  <style>
    :root { --bg:#f8fafc !important; --ink: #0f172a !important; --brand: #2563eb !important; --warn: #dc2626 !important; --cta: #facc15 !important; --card: #ffffff !important; --muted: #475569 !important; }
    * { box-sizing: border-box !important; margin: 0 !important; padding: 0 !important; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif !important; }
    body { background: var(--bg) !important; color: var(--ink) !important; }
    .demo { background: #2563eb !important; color: #fff !important; text-align: center !important; font-size: 12px !important; padding: 8px 12px !important; }
    .demo a { color: #fff !important; text-decoration: none !important; }
    .alert { background: var(--warn) !important; color: #fff !important; text-align: center !important; font-weight: 700 !important; font-size: 14px !important; padding: 10px 12px !important; }
    .hero { position: relative !important; color: #fff !important; min-height: 420px !important; display: flex !important; align-items: center !important; overflow: hidden !important; }
    .hero img { position: absolute !important; inset: 0 !important; width: 100% !important; height: 100% !important; object-fit: cover !important; z-index: 0 !important; }
    .hero::before { content:'' !important; position: absolute !important; inset: 0 !important; background: linear-gradient(90deg, rgba(15,23,42,0.90) 0%, rgba(15,23,42,0.78) 48%, rgba(15,23,42,0.82) 100%) !important; z-index: 1 !important; }
    .hero-kicker { color: #fca5a5 !important; text-transform: uppercase !important; letter-spacing: 1.2px !important; font-size: 14px !important; font-weight: 700 !important; margin-bottom: 14px !important; }
    .hero-inner { position: relative !important; z-index: 2 !important; max-width: 1080px !important; margin: 0 auto !important; padding: 56px 16px !important; width: 100% !important; }
    .hero-content { max-width: 760px !important; }
    .hero h1 { color: #f8fafc !important; text-shadow: 0 2px 10px rgba(2,6,23,0.25) !important; font-size: clamp(30px,5vw,56px) !important; font-weight: 900 !important; max-width: 760px !important; line-height: 1.05 !important; }
    .hero p { color: #e5e7eb !important; text-shadow: 0 1px 8px rgba(2,6,23,0.18) !important; margin-top: 14px !important; font-size: 18px !important; max-width: 760px !important; }
    .cta-row { margin-top: 24px !important; display: flex !important; flex-wrap: wrap !important; gap: 10px !important; }
    .btn { display: inline-block !important; padding: 13px 18px !important; border-radius: 10px !important; font-weight: 900 !important; text-decoration: none !important; }
    .btn-call { background: var(--cta) !important; color: #111827 !important; }
    .btn-live { background: rgba(255,255,255,0.12) !important; color: #fff !important; font-weight: 700 !important; }
    .wrap { max-width: 1080px !important; margin: 0 auto !important; padding: 28px 16px 48px !important; }
    .card { background: var(--card) !important; border: 1px solid #e2e8f0 !important; border-radius: 14px !important; padding: 24px !important; margin-bottom: 20px !important; }
    h2 { color: #0f172a !important; font-size: 30px !important; font-weight: 800 !important; line-height: 1.15 !important; margin-bottom: 12px !important; }
    .steps li { list-style: none !important; display: flex !important; gap: 10px !important; margin-bottom: 10px !important; color: #475569 !important; font-size: 14px !important; font-weight: 500 !important; line-height: 1.55 !important; }
    .num { width: 22px !important; height: 22px !important; border-radius: 999px !important; background: #dbeafe !important; color: #1d4ed8 !important; font-size: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; font-weight: 800 !important; flex: 0 0 auto !important; margin-top: 2px !important; }
    .grid { display: grid !important; gap: 14px !important; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)) !important; }
    .service h3, .faq h3 { color: #111827 !important; font-size: 18px !important; font-weight: 700 !important; line-height: 1.25 !important; margin-bottom: 6px !important; }
    .service p, .faq p { color: #475569 !important; font-size: 14px !important; font-weight: 500 !important; line-height: 1.55 !important; }
    .final { background: #0f172a !important; color: #fff !important; display: flex !important; justify-content: space-between !important; align-items: center !important; gap: 16px !important; flex-wrap: wrap !important; }
    .final h3 { color: #ffffff !important; }
    .final p { color: #cbd5e1 !important; margin-top: 4px !important; }
  </style>
</head>
<body <?php if (function_exists('body_class')) { body_class(); } ?>>
<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>
 
  <div class="alert">Flood alert active. Immediate mitigation prevents structural damage and mold.</div>
  <section class="hero">
    <img src="https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=1600&q=80" alt="Flood / Water Damage">
    <div class="hero-inner">
      <div class="hero-content">
        <p class="hero-kicker">Emergency 24/7 Response</p>
        <h1>Emergency Flood Cleanup</h1>
        <p>Live dispatch is standing by 24/7. We extract water, dry your structure, and document everything for insurance.</p>
        <div class="cta-row">
          <a class="btn btn-call" href="tel:18887932080">Call Now: 1-888-480-7473</a>
          <span class="btn btn-live">Live Dispatch Available</span>
        </div>
      </div>
    </div>
  </section>
  <main class="wrap">
    <section class="card">
      <h2>What To Do Right Now</h2>
      <ul class="steps"><li><span class='num'>1</span><span>Turn off electricity in affected areas if safe to do so.</span></li><li><span class='num'>2</span><span>Avoid standing water near outlets and breaker panels.</span></li><li><span class='num'>3</span><span>Call our emergency line for immediate dispatch.</span></li></ul>
    </section>
    <section class="grid"><article class='card service'><h3>Rapid Water Extraction</h3><p>Industrial pumps and vac systems remove standing water fast.</p></article><article class='card service'><h3>Structural Drying</h3><p>Commercial dehumidifiers and air movers stabilize your property.</p></article><article class='card service'><h3>Insurance Documentation</h3><p>Photo evidence, moisture maps, and itemized scope for your claim.</p></article></section>
    <section class="card faq">
      <h2>Frequently Asked Questions</h2>
      <div style='margin-bottom:14px !important;'><h3>How fast can you arrive?</h3><p>Most emergency jobs are dispatched in 2-4 hours depending on conditions.</p></div><div style='margin-bottom:14px !important;'><h3>Do you bill insurance directly?</h3><p>Yes. We work directly with your provider in most covered scenarios.</p></div>
    </section>
    <section class="card final">
      <div>
        <h3 style="font-size:28px !important;">Need Immediate Help?</h3>
        <p>Licensed professionals. Fast stabilization. Insurance-ready documentation.</p>
      </div>
      <a class="btn btn-call" href="tel:1-888-480-7473">1-888-480-7473</a>
    </section>
  </main>
  
  <?php if (function_exists('wp_footer')) { wp_footer(); } ?>
</body>
</html>
