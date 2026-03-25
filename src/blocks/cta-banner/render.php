<?php
/**
 * CTA Banner block — server-side render callback.
 *
 * @var array  $attributes Block attributes.
 * @var string $content    InnerBlocks content (unused here).
 * @var WP_Block $block    Block instance.
 */

defined( 'ABSPATH' ) || exit;

$heading    = $attributes['heading']    ?? __( 'Ready to get started?', 'wpgb' );
$subheading = $attributes['subheading'] ?? '';
$btn_text   = $attributes['buttonText'] ?? __( 'Get Started', 'wpgb' );
$btn_url    = $attributes['buttonUrl']  ?? '#';
$btn_target = isset( $attributes['buttonTarget'] ) && '_blank' === $attributes['buttonTarget'] ? '_blank' : '_self';
$alignment  = $attributes['alignment'] ?? 'center';
$bg_color   = $attributes['backgroundColor'] ?? '';
$text_color = $attributes['textColor'] ?? '';

$wrapper_style = implode( '; ', array_filter( [
    $bg_color   ? 'background-color:' . esc_attr( $bg_color )  : '',
    $text_color ? 'color:' . esc_attr( $text_color ) : '',
] ) );

$wrapper_attributes = get_block_wrapper_attributes( [
    'class' => 'wpgb-cta wpgb-cta--align-' . esc_attr( $alignment ),
    'style' => $wrapper_style,
] );
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <div class="wpgb-cta__inner">
        <?php if ( $heading ) : ?>
            <h2 class="wpgb-cta__heading"><?php echo wp_kses_post( $heading ); ?></h2>
        <?php endif; ?>

        <?php if ( $subheading ) : ?>
            <p class="wpgb-cta__subheading"><?php echo wp_kses_post( $subheading ); ?></p>
        <?php endif; ?>

        <?php if ( $btn_text && $btn_url ) : ?>
            <a
                href="<?php echo esc_url( $btn_url ); ?>"
                target="<?php echo esc_attr( $btn_target ); ?>"
                class="wpgb-cta__button wp-element-button"
                <?php echo '_blank' === $btn_target ? 'rel="noopener noreferrer"' : ''; ?>
            >
                <?php echo esc_html( $btn_text ); ?>
            </a>
        <?php endif; ?>
    </div>
</div>
