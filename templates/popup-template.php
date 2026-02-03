<?php
/**
 * Popup Template
 *
 * @package cbp-popup
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="cb-popup-overlay" class="cb-popup-overlay">
    <div class="cb-popup <?php echo ( 'full' === $popup_width ) ? 'cb-popup-full' : 'cb-popup-constrained'; ?><?php echo $popup_show_title ? ' cb-popup-with-title' : ''; ?>">
        <button class="cb-popup-close" aria-label="Close popup">&times;</button>
        <?php
		if ( $popup_show_title ) {
			?>
        <div class="cb-popup-header">
            <h2 class="cb-popup-title"><?php echo esc_html( $popup_title ); ?></h2>
        </div>
        	<?php
		}
		?>
        <div class="cb-popup-content">
            <?php echo wp_kses_post( $popup_content ); ?>
        </div>
    </div>
</div>