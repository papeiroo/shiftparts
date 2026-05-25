<?php get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <div class="shop-layout">

            <?php if ( is_active_sidebar('shop-sidebar') ) : ?>
            <aside class="shop-sidebar">
                <?php dynamic_sidebar('shop-sidebar'); ?>
            </aside>
            <?php endif; ?>

            <div class="shop-main">
                <?php if ( have_posts() ) : ?>
                    <div class="posts-grid grid-3">
                        <?php while ( have_posts() ) : the_post(); ?>
                        <article <?php post_class('sp-card'); ?> style="padding:24px;">
                            <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" style="display:block; margin-bottom:16px; overflow:hidden; border-radius:var(--radius-sm);">
                                <?php the_post_thumbnail('shiftparts-thumb', ['style'=>'width:100%;']); ?>
                            </a>
                            <?php endif; ?>
                            <h2 style="font-size:1.05rem; margin-bottom:8px;">
                                <a href="<?php the_permalink(); ?>" style="color:var(--color-white);"><?php the_title(); ?></a>
                            </h2>
                            <p style="color:var(--color-text-muted); font-size:0.88rem; margin-bottom:14px;"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-sm">Czytaj więcej →</a>
                        </article>
                        <?php endwhile; ?>
                    </div>
                    <div style="margin-top:40px;">
                        <?php the_posts_pagination(['prev_text'=>'← Poprzednie','next_text'=>'Następne →']); ?>
                    </div>
                <?php else : ?>
                    <div style="text-align:center; padding:80px 0;">
                        <h2>Brak treści</h2>
                        <p style="color:var(--color-text-muted);">Nie znaleziono żadnych wpisów.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
