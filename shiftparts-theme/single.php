<?php get_header(); ?>

<main id="main" class="site-main">
    <section class="section--sm">
        <div class="container" style="max-width:860px;">
            <?php while ( have_posts() ) : the_post(); ?>
            <article>
                <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom:32px; border-radius:var(--radius-md); overflow:hidden;">
                    <?php the_post_thumbnail('shiftparts-hero', ['style'=>'width:100%;']); ?>
                </div>
                <?php endif; ?>
                <div class="content-box">
                    <h1 style="font-family:var(--font-primary); font-size:clamp(1.6rem,3vw,2.4rem); margin-bottom:16px;"><?php the_title(); ?></h1>
                    <p style="color:var(--color-text-muted); font-size:0.85rem; margin-bottom:32px;">
                        <?php echo get_the_date(); ?> &middot; <?php the_author(); ?>
                    </p>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
