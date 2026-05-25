<?php get_header(); ?>

<main id="main" class="site-main">
    <section class="section" style="text-align:center; min-height:50vh; display:flex; align-items:center;">
        <div class="container">
            <div style="font-family:var(--font-primary); font-size:8rem; font-weight:700; color:rgba(232,135,26,0.15); line-height:1; margin-bottom:24px;">404</div>
            <h1 class="section-title" style="margin-bottom:16px;">Strona <span>nie znaleziona</span></h1>
            <p style="color:var(--color-text-muted); margin-bottom:32px; max-width:480px; margin-left:auto; margin-right:auto;">
                Strona, której szukasz, nie istnieje lub została przeniesiona. Wróć do sklepu i znajdź potrzebne części.
            </p>
            <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
                <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">← Strona główna</a>
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn btn-secondary">Przejdź do sklepu</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
