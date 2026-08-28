<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$wizard_done = get_option( 'fms_wizard_completed', false );
$pages       = get_option( 'fms_pages', [] );
$page_defs   = FMS_Defaults::pages();
$all_assigned = true;
foreach ( $page_defs as $key => $def ) {
    if ( empty( $pages[ $key ] ) || ! get_post( $pages[ $key ] ) ) {
        $all_assigned = false;
        break;
    }
}
$step = 1;
if ( $wizard_done && $all_assigned ) {
    $step = 4;
} elseif ( $wizard_done ) {
    $step = 3;
}
?>
<div class="fms-admin">
<div class="fms-container">

    <div class="fms-header">
        <h1>Setup Wizard</h1>
        <p>Get your Fatwa Management System up and running in a few steps.</p>
    </div>

    <?php settings_errors( 'fms_messages' ); ?>

    <!-- Steps indicator -->
    <div class="fms-wizard-steps">
        <div class="fms-wizard-step <?php echo $step >= 1 ? ($step > 1 ? 'fms-wizard-step-done' : 'fms-wizard-step-active') : ''; ?>">
            <div class="fms-wizard-dot"><?php echo $step > 1 ? '✓' : '1'; ?></div>
            <div class="fms-wizard-step-label">Welcome</div>
        </div>
        <div class="fms-wizard-step <?php echo $step >= 2 ? ($step > 2 ? 'fms-wizard-step-done' : 'fms-wizard-step-active') : ''; ?>">
            <div class="fms-wizard-dot"><?php echo $step > 2 ? '✓' : '2'; ?></div>
            <div class="fms-wizard-step-label">Create Pages</div>
        </div>
        <div class="fms-wizard-step <?php echo $step >= 3 ? ($step > 3 ? 'fms-wizard-step-done' : 'fms-wizard-step-active') : ''; ?>">
            <div class="fms-wizard-dot"><?php echo $step > 3 ? '✓' : '3'; ?></div>
            <div class="fms-wizard-step-label">Verify</div>
        </div>
        <div class="fms-wizard-step <?php echo $step >= 4 ? 'fms-wizard-step-done' : ''; ?>">
            <div class="fms-wizard-dot"><?php echo $step >= 4 ? '✓' : '4'; ?></div>
            <div class="fms-wizard-step-label">Done</div>
        </div>
    </div>

    <?php if ( $step < 4 ) : ?>

    <div class="fms-card">
        <h3 class="fms-card-title">Quick Setup</h3>
        <p style="color:var(--fms-muted);margin:0 0 20px">Click the button below to automatically create all the pages your fatwa system needs. Each page will be created with the correct shortcode already in place.</p>

        <div style="margin-bottom:20px">
            <?php foreach ( $page_defs as $key => $def ) :
                $exists = ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] );
            ?>
            <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--fms-border)">
                <?php if ( $exists ) : ?>
                    <span class="fms-badge fms-badge-success">✓</span>
                <?php else : ?>
                    <span class="fms-badge fms-badge-muted">○</span>
                <?php endif; ?>
                <span style="font-weight:500"><?php echo esc_html( $def['title'] ); ?></span>
                <span class="fms-badge fms-badge-accent"><?php echo esc_html( $def['shortcode'] ); ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <form method="post">
            <?php wp_nonce_field( 'fms_wizard_nonce' ); ?>
            <button type="submit" name="fms_create_pages" class="fms-button fms-button-primary">
                ✦ Create All Pages Now
            </button>
        </form>
    </div>

    <?php else : ?>

    <div class="fms-card" style="text-align:center;padding:48px 24px">
        <div style="font-size:48px;margin-bottom:16px">🎉</div>
        <h3 style="font-size:22px;margin:0 0 8px">Setup Complete!</h3>
        <p style="color:var(--fms-muted);margin:0 0 24px">All pages are created and ready to go. Your fatwa system is live.</p>
        <div class="fms-button-group" style="justify-content:center">
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=fms-dashboard' ) ); ?>" class="fms-button fms-button-primary">Go to Settings</a>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=fms-shortcodes' ) ); ?>" class="fms-button fms-button-secondary">View Shortcodes</a>
        </div>
    </div>

    <?php endif; ?>

</div>
</div>
