<?php get_header(); ?>

<main id="main" class="site-main">
    <section class="section--sm">
        <div class="container">
            <?php while ( have_posts() ) : the_post(); ?>
            <div class="content-box">
                <h1 class="section-title" style="margin-bottom:24px;"><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
