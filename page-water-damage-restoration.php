<?php
/**
 * Template Name: Water Damage Restoration
 * Description: Premium template for emergency water damage restoration coordination
 */

/*
 * Reuses the water-response layout and form handling without duplicating the
 * large base template. Header and footer includes are removed so this page
 * renders as a standalone service template. --header-height is zeroed because
 * it only exists to offset the fixed header the hero would otherwise sit under.
 */
$source = file_get_contents(__DIR__ . '/page-water-damage-flooding.php');

$source = str_replace(
    [
        "    <?php include get_template_directory() . '/IRIS/header-general.php'; ?>\n\n",
        "<?php include get_template_directory() . '/IRIS/footer-general.php'; ?>\n\n",
        '--header-height: 80px;',
    ],
    [
        '',
        '',
        '--header-height: 0px;',
    ],
    $source
);

$tmp = tempnam(sys_get_temp_dir(), 'wdr');
file_put_contents($tmp, $source);

ob_start();
include $tmp;
$page = ob_get_clean();
unlink($tmp);

$callNowCta = '<a href="tel:+18884807473" class="btn btn-cta-primary call-now-cta"><i class="fas fa-phone-alt"></i> Call now: (888) 480-7473</a>';

$heroLocation = <<<'HTML'
                <div class="location-tag">
                    <span id="user-location">
                        <span class="location-spinner"></span>
                        <span class="location-loading">Detecting your location...</span>
                    </span>
                </div>
HTML;

$pageExtras = <<<'HTML'
<style>
    .location-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--secondary);
        margin: 0 auto 18px;
        font-size: 1rem;
        min-height: 24px;
        text-align: center;
    }

    .location-tag .location-pin {
        color: var(--secondary);
        font-size: 1rem;
    }

    .location-loading {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0.3px;
    }

    .location-spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255, 215, 0, 0.3);
        border-top-color: var(--secondary);
        border-radius: 50%;
        animation: location-spin 1s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }

    @keyframes location-spin {
        to { transform: rotate(360deg); }
    }

    .call-now-cta {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 1.4rem !important;
        padding: 22px 44px !important;
        min-width: 320px;
        margin-top: 8px;
    }

    .service-hero-content .location-tag {
        width: 100%;
    }

    @media (max-width: 768px) {
        .service-hero {
            min-height: auto;
            padding: 24px 0 36px;
        }

        .service-hero-container {
            min-height: auto;
            padding-top: 0;
        }

        .service-hero-content {
            margin-top: 0;
            padding: 12px 18px;
        }

        .call-now-cta {
            font-size: 1.2rem !important;
            padding: 18px 28px !important;
            min-width: 0;
            width: 100%;
            max-width: 360px;
        }

        .location-tag {
            font-size: 0.9rem;
        }
    }
</style>
<script>
    async function getLocationFromIP() {
        const locationElement = document.getElementById('user-location');
        if (!locationElement) return;

        try {
            const response = await fetch('https://ipapi.co/json/');
            if (!response.ok) throw new Error('IP location service failed');

            const data = await response.json();
            const locationParts = [];

            if (data.city) locationParts.push(data.city);
            if (data.region) locationParts.push(data.region);
            if (data.country_name) locationParts.push(data.country_name);

            const locationText = locationParts.length > 0 ? locationParts.join(', ') : 'Near You';
            updateLocationText(locationText, 'Based on your IP address');
        } catch (error) {
            updateLocationText('Near You', 'Location detection unavailable');
        }
    }

    function updateLocationText(location, source) {
        const locationElement = document.getElementById('user-location');
        if (!locationElement) return;

        const safeLocation = String(location)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const safeSource = String(source || '')
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;');

        locationElement.innerHTML =
            '<i class="fas fa-map-marker-alt location-pin" aria-hidden="true"></i>' +
            '<span title="' + safeSource + '">' + safeLocation.toUpperCase() + '</span>';
    }

    document.addEventListener('DOMContentLoaded', getLocationFromIP);
</script>
HTML;

$page = strtr($page, [
    'Water Damage and Flooding Services We Coordinate' => 'Water Damage Restoration Services We Coordinate',
    'How Water Damage and Flooding Response Works' => 'How Water Damage Restoration Works',
    'What Affects Water Damage and Flooding Response Cost' => 'What Affects Water Damage Restoration Cost',
    'FAQs: Water Damage and Flooding' => 'FAQs: Water Damage Restoration',
    'Request Water Damage and Flooding Help' => 'Request Water Damage Restoration Help',
    'Need Water Damage and Flooding Help Now?' => 'Need Water Damage Restoration Help Now?',
    'Water Damage and Flooding Response Expertise' => 'Water Damage Restoration Expertise',
    'Premium template for water damage and flooding response coordination' => 'Premium template for emergency water damage restoration coordination',
    'Burst pipes, storm flooding, sewage backup, or appliance leaks? We coordinate rapid water damage and flooding response to reduce damage, stabilize property, and accelerate recovery.' =>
        'Burst pipes, appliance leaks, roof intrusion, or storm damage? We coordinate rapid water extraction, structural drying, cleanup, and restoration to protect your property and accelerate recovery.',
    'Water damage and flooding incidents are urgent because structural damage, mold risk, and business disruption can escalate quickly. When you call, we confirm your location, property type, affected areas, active water source, and immediate safety risks, then route your request to the right flood response team for the job. The goal is simple: stop active water damage quickly while reducing structural and operational risk.' =>
        'Water damage requires immediate action because moisture can spread behind walls, weaken materials, and create mold risk. When you call, we confirm the water source, affected areas, property type, contamination risk, and safety concerns, then coordinate the right restoration team. The goal is to stop further damage, dry the structure thoroughly, and move the property toward a safe recovery.',
    'Common questions about water damage and flooding response coordination.' => 'Common questions about emergency water damage restoration and recovery.',
    'Yes. We coordinate commercial, institutional, and multi-site water damage and flooding response. Calling helps us route the right crew and tools.' =>
        'Yes. We coordinate residential, commercial, institutional, and multi-site water damage restoration. Calling helps us route the right crew and drying equipment.',
    'We will triage and dispatch the right water damage response team fast.' => 'We will triage and dispatch the right water damage restoration team fast.',
    'Multi-unit and multi-site flood response coordination' => 'Multi-unit and multi-site water damage restoration',
    'On site assessment, deficiency prioritization, corrective planning, and water mitigation planning and restoration coordination.' =>
        'On-site assessment, water extraction, moisture mapping, structural drying, cleaning, and restoration planning.',
    'Type of response work (extraction, drying, cleanup, restoration prep)' => 'Type of restoration work (extraction, drying, cleaning, demolition, or repairs)',
    'water damage and flooding response coordination' => 'water damage restoration coordination',
    'water damage and flooding response' => 'water damage restoration response',
    'Water Damage and Flooding' => 'Water Damage Restoration',
    'water_damage_flooding' => 'water_damage_restoration',
    'waterDamageForm' => 'waterDamageRestorationForm',
    '<p>Common emergencies and high urgency situations. Call now: (888) 480-7473.</p>' =>
        '<p>Common emergencies and high urgency situations.</p>' . $callNowCta,
    '<p><strong>Call now: (888) 480-7473.</strong></p>' => $callNowCta,
    '<p><strong>Call:</strong> (888) 480-7473</p>' => $callNowCta,
]);

$page = str_replace(
    '<h1>Water Damage Restoration</h1>',
    $heroLocation . "\n                <h1>Water Damage Restoration</h1>",
    $page
);

$page = str_replace('</body>', $pageExtras . "\n</body>", $page);

echo $page;
