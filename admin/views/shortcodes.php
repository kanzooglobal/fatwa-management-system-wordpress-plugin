<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$shortcodes = FMS_Defaults::shortcodes();
?>
<div class="fms-admin">
<div class="fms-container">

    <div class="fms-header">
        <h1>Shortcode Reference</h1>
        <p>Copy and paste these shortcodes into any page to display the corresponding component.</p>
    </div>

    <div class="fms-card">
        <?php foreach ( $shortcodes as $key => $sc ) : ?>
        <div class="fms-shortcode-item">
            <div class="fms-shortcode-left">
                <div class="fms-shortcode-name"><?php echo esc_html( $sc['name'] ); ?></div>
                <div class="fms-shortcode-desc"><?php echo esc_html( $sc['description'] ); ?></div>
            </div>
            <div class="fms-shortcode-right">
                <code class="fms-shortcode-code"><?php echo esc_html( $sc['shortcode'] ); ?></code>
                <button type="button" class="fms-button fms-button-sm fms-button-secondary fms-copy-btn"
                        data-code="<?php echo esc_attr( $sc['shortcode'] ); ?>">Copy</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>
</div>
