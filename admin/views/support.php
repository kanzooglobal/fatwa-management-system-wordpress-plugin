<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$user = wp_get_current_user();
?>
<div class="fms-admin">
<div class="fms-container">

    <div class="fms-header">
        <h1>Support</h1>
        <p>Need help? Send us a message and we'll get back to you as soon as possible.</p>
    </div>

    <?php settings_errors( 'fms_messages' ); ?>

    <div class="fms-card" style="max-width:640px">
        <h3 class="fms-card-title">Contact Support</h3>

        <form method="post">
            <?php wp_nonce_field( 'fms_support_nonce' ); ?>

            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Name</label>
                    <input type="text" name="support_name" class="fms-input" required
                           value="<?php echo esc_attr( $user->display_name ); ?>">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Email</label>
                    <input type="email" name="support_email" class="fms-input" required
                           value="<?php echo esc_attr( $user->user_email ); ?>">
                </div>
            </div>

            <div class="fms-field">
                <label class="fms-label">Subject</label>
                <input type="text" name="support_subject" class="fms-input" required>
            </div>

            <div class="fms-field">
                <label class="fms-label">Message</label>
                <textarea name="support_message" class="fms-textarea" required rows="6"></textarea>
            </div>

            <button type="submit" name="fms_send_support" class="fms-button fms-button-primary">Send Message</button>
        </form>
    </div>

</div>
</div>
