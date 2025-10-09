<?php

function hiking_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'hiking_theme_setup');

function hiking_theme_styles() {
    wp_enqueue_style('hiking-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'hiking_theme_styles');


function hiking_top10_shortcode() {
    ob_start();
    ?>
    <div class="hiking-top10">
        <h2>Top 10 Vendet më të Mira për Hiking</h2>
        <ol>
            <li><strong>Nepali</strong> – Everest Base Camp</li>
            <li><strong>Zvicra</strong> – Haute Route në Alpet Zvicerane</li>
            <li><strong>SHBA</strong> – Pacific Crest Trail</li>
            <li><strong>Peruja</strong> – Rruga Inca për në Machu Picchu</li>
            <li><strong>Zelanda e Re</strong> – Milford Track</li>
            <li><strong>Kanadaja</strong> – West Coast Trail</li>
            <li><strong>Norvegjia</strong> – Trolltunga dhe Lofoten</li>
            <li><strong>Islanda</strong> – Laugavegur Trail</li>
            <li><strong>Kili</strong> – Torres del Paine</li>
            <li><strong>Italia</strong> – Dolomitet</li>
        </ol>
        <p><em>Hiking-u është më shumë se një udhëtim — është një aventurë që të lidh me natyrën.</em></p>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('top10_hiking', 'hiking_top10_shortcode');
