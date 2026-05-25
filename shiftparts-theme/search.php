<?php get_header(); ?>

<main id="main" class="site-main">
    <section class="section--sm">
        <div class="container">
            <h1 class="section-title" style="margin-bottom:8px;">
                Wyniki wyszukiwania: <span><?php echo get_search_query(); ?></span>
            </h1>
            <?php if ( have_posts() ) : ?>
                <p style="color:var(--color-text-muted); margin-bottom:32px;"><?php echo $wp_query->found_posts; ?> wyników</p>
                <div class="grid-3">
                    <?php while ( have_posts() ) : the_post(); ?>
                    <article class="sp-card" style="padding:20px;">
                        <h3 style="margin-bottom:8px;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p style="color:var(--color-text-muted); font-size:0.88rem;"><?php the_excerpt(); ?></p>
                    </article>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div style="text-align:center; padding:60px 0;">
                    <p style="color:var(--color-text-muted); font-size:1.1rem;">Brak wyników dla „<?php echo get_search_query(); ?>"</p>
                    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn btn-primary" style="margin-top:24px;">Przeglądaj sklep</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
