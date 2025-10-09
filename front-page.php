<?php get_header(); ?>

<main style="max-width: 900px; margin: 40px auto; padding: 0 15px;">

    <section class="hero" style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-size: 3rem; color: #2c3e50; margin-bottom: 10px;">Mirësevini në Hiking Theme!</h1>
        <p style="font-size: 1.2rem; color: #34495e;">
            Eksploro 10 destinacionet më të bukura në botë për hiking dhe përjeto aventurën që natyra ka për të ofruar.
        </p>
    </section>

    <section class="top10-list" style="background: #ecf0f1; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <?php echo do_shortcode('[top10_hiking]'); ?>
    </section>

</main>

<?php get_footer(); ?>