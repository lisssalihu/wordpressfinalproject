<?php get_header(); ?>

<main id="site-main" class="site-main">
    <section class="hero">
        <div class="container">
            <h1>Welcome to Travel Around the World</h1>
            <p>Explore stories, tips, and experiences from around the globe.</p>
        </div>
    </section>

    <section class="blog-posts container">
        <?php if ( have_posts() ) : ?>
            <div class="post-list">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class('post-item'); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        <?php endif; ?>
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="post-meta">
                            <span>Posted on <?php echo get_the_date(); ?></span> |
                            <span>By <?php the_author(); ?></span>
                        </div>
                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                        </div>
                    </article>
                <?php endwhile; ?>

                <div class="pagination">
                    <?php the_posts_pagination(); ?>
                </div>
            </div>
        <?php else : ?>
            <p>No posts found. Start your travel journey by writing your first post!</p>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
