<?php
/**
 * ShiftParts — WordPress Customizer Settings
 * @package ShiftParts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', 'shiftparts_customizer' );

function shiftparts_customizer( $wp_customize ) {

    /* ================================================================
       PANEL: ShiftParts Theme
    ================================================================ */
    $wp_customize->add_panel( 'shiftparts_panel', [
        'title'    => __( 'ShiftParts Ustawienia', 'shiftparts' ),
        'priority' => 30,
    ]);

    /* ================================================================
       SECTION: Colors
    ================================================================ */
    $wp_customize->add_section( 'shiftparts_colors', [
        'title'    => __( 'Kolory motywu', 'shiftparts' ),
        'panel'    => 'shiftparts_panel',
    ]);

    // Accent color
    $wp_customize->add_setting( 'color_accent', [
        'default'           => '#E8871A',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'color_accent', [
        'label'   => __( 'Kolor akcentu (główny)', 'shiftparts' ),
        'section' => 'shiftparts_colors',
    ]));

    // Neon color
    $wp_customize->add_setting( 'color_neon', [
        'default'           => '#00C9FF',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'color_neon', [
        'label'   => __( 'Kolor neonowy (szczegóły)', 'shiftparts' ),
        'section' => 'shiftparts_colors',
    ]));

    /* ================================================================
       SECTION: Header / Contact Bar
    ================================================================ */
    $wp_customize->add_section( 'shiftparts_header', [
        'title' => __( 'Nagłówek / Belka kontaktowa', 'shiftparts' ),
        'panel' => 'shiftparts_panel',
    ]);

    $settings = [
        'phone_1'     => [ __( 'Telefon 1', 'shiftparts' ),      '+48 572 844 966' ],
        'phone_2'     => [ __( 'Telefon 2', 'shiftparts' ),      '+48 578 220 084' ],
        'email'       => [ __( 'E-mail', 'shiftparts' ),         'sklep@shiftparts.pl' ],
        'topbar_promo'=> [ __( 'Tekst w belce górnej', 'shiftparts' ), 'Zamówienia do 13:00 — wysyłka tego samego dnia' ],
    ];

    foreach ( $settings as $key => [$label, $default] ) {
        $wp_customize->add_setting( $key, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field'] );
        $wp_customize->add_control( $key, ['label' => $label, 'section' => 'shiftparts_header', 'type' => 'text'] );
    }

    /* ================================================================
       SECTION: Homepage
    ================================================================ */
    $wp_customize->add_section( 'shiftparts_homepage', [
        'title' => __( 'Strona główna — Hero', 'shiftparts' ),
        'panel' => 'shiftparts_panel',
    ]);

    $wp_customize->add_setting( 'hero_title',    ['default' => 'Tam gdzie kończy się szukanie', 'sanitize_callback' => 'sanitize_text_field'] );
    $wp_customize->add_setting( 'hero_subtitle', ['default' => 'zaczyna się nasza wiedza',      'sanitize_callback' => 'sanitize_text_field'] );
    $wp_customize->add_setting( 'hero_desc',     ['default' => 'Specjalistyczne części do automatycznych skrzyń biegów wszystkich popularnych marek.', 'sanitize_callback' => 'sanitize_textarea_field'] );

    $wp_customize->add_control( 'hero_title',    ['label'=>__('Tytuł hero (linia 1)','shiftparts'), 'section'=>'shiftparts_homepage', 'type'=>'text'] );
    $wp_customize->add_control( 'hero_subtitle', ['label'=>__('Tytuł hero (linia 2 — akcent)','shiftparts'), 'section'=>'shiftparts_homepage', 'type'=>'text'] );
    $wp_customize->add_control( 'hero_desc',     ['label'=>__('Opis pod tytułem','shiftparts'), 'section'=>'shiftparts_homepage', 'type'=>'textarea'] );

    /* ================================================================
       SECTION: Footer
    ================================================================ */
    $wp_customize->add_section( 'shiftparts_footer', [
        'title' => __( 'Stopka', 'shiftparts' ),
        'panel' => 'shiftparts_panel',
    ]);

    $wp_customize->add_setting( 'footer_desc', [
        'default'           => 'Specjaliści od automatycznych skrzyń biegów. Dostarczamy oryginalne i certyfikowane części do wszystkich popularnych modeli.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control( 'footer_desc', [
        'label'   => __( 'Opis w stopce', 'shiftparts' ),
        'section' => 'shiftparts_footer',
        'type'    => 'textarea',
    ]);

    $wp_customize->add_setting( 'bank_account', ['default' => '', 'sanitize_callback' => 'sanitize_text_field'] );
    $wp_customize->add_control( 'bank_account', [
        'label'       => __( 'Numer konta bankowego', 'shiftparts' ),
        'description' => __( 'Wyświetlany na stronie płatności i w e-mailach zamówień', 'shiftparts' ),
        'section'     => 'shiftparts_footer',
        'type'        => 'text',
    ]);

    /* ================================================================
       LIVE PREVIEW CSS
    ================================================================ */
    $wp_customize->add_setting( 'shiftparts_preview_css', [
        'transport' => 'postMessage',
    ]);
}

// Output dynamic CSS based on Customizer settings
add_action( 'wp_head', 'shiftparts_customizer_css' );
function shiftparts_customizer_css() {
    $accent = get_theme_mod( 'color_accent', '#E8871A' );
    $neon   = get_theme_mod( 'color_neon',   '#00C9FF' );

    // Only output if changed from default
    if ( $accent === '#E8871A' && $neon === '#00C9FF' ) return;

    echo '<style id="shiftparts-customizer-css">';
    echo ':root { --color-accent:' . esc_attr($accent) . '; --color-neon:' . esc_attr($neon) . '; }';
    echo '</style>';
}
