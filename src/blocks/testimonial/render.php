<?php
/**
 * Testimonial block — server-side render callback.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner content.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$quote       = $attributes['quote']      ?? '';
$author_name = $attributes['authorName'] ?? '';
$author_role = $attributes['authorRole'] ?? '';
$avatar_id   = $attributes['avatarId']   ?? 0;
$avatar_url  = $attributes['avatarUrl']  ?? '';
$rating      = min( 5, max( 1, (int) ( $attributes['rating'] ?? 5 ) ) );
$layout      = $attributes['layout']     ?? 'card';

// Resolve avatar from media library if we have an ID.
if ( $avatar_id ) {
    $avatar_url = wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) ?: $avatar_url;
}

$wrapper_attributes = get_block_wrapper_attributes( [
    'class' => 'wpgb-testimonial wpgb-testimonial--' . esc_attr( $layout ),
] );
?>
<figure <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

    <?php if ( $rating ) : ?>
        <div class="wpgb-testimonial__rating" aria-label="<?php printf( esc_attr__( '%d out of 5 stars', 'wpgb' ), $rating ); ?>">
            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                <span class="wpgb-testimonial__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>" aria-hidden="true">★</span>
            <?php endfor; ?>
        </div>
    <?php endif; ?>

    <?php if ( $quote ) : ?>
        <blockquote class="wpgb-testimonial__quote">
            <p><?php echo wp_kses_post( $quote ); ?></p>
        </blockquote>
    <?php endif; ?>

    <?php if ( $author_name || $avatar_url ) : ?>
        <figcaption class="wpgb-testimonial__author">
            <?php if ( $avatar_url ) : ?>
                <img
                    src="<?php echo esc_url( $avatar_url ); ?>"
                    alt="<?php echo esc_attr( $author_name ); ?>"
                    class="wpgb-testimonial__avatar"
                    width="48"
                    height="48"
                    loading="lazy"
                />
            <?php endif; ?>
            <div class="wpgb-testimonial__author-info">
                <?php if ( $author_name ) : ?>
                    <cite class="wpgb-testimonial__author-name"><?php echo esc_html( $author_name ); ?></cite>
                <?php endif; ?>
                <?php if ( $author_role ) : ?>
                    <span class="wpgb-testimonial__author-role"><?php echo esc_html( $author_role ); ?></span>
                <?php endif; ?>
            </div>
        </figcaption>
    <?php endif; ?>

</figure>
