<?php
get_header();
?>

<main style="max-width: 800px; margin: 50px auto; padding: 0 15px; font-family: Arial, sans-serif; color: #2c3e50;">

    <section class="about-header" style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-size: 2.8rem; margin-bottom: 10px;">Rreth Nesh</h1>
        <p style="font-size: 1.2rem; color: #555;">
            Mëso më shumë për misionin dhe historinë tonë.
        </p>
    </section>

    <section class="about-content" style="line-height: 1.7; font-size: 1.1rem;">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                the_content();
            endwhile;
        else :
            echo '<p>Teksti për këtë faqe nuk është gjetur.</p>';
        endif;
        ?>
    </section>

</main>

<?php get_footer(); ?>
