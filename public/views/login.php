<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$pages = get_option( 'fms_pages', [] );
$register_url = ! empty( $pages['register'] ) ? get_permalink( $pages['register'] ) : wp_registration_url();
$forgot_url   = ! empty( $pages['forgot_password'] ) ? get_permalink( $pages['forgot_password'] ) : '#';
$redirect_to  = isset( $_GET['redirect_to'] ) ? esc_url( $_GET['redirect_to'] ) : '';
?>
<div class="fms-wrap">
    <div class="fms-auth-wrap">
        <h2 class="fms-auth-title">Welcome Back</h2>
        <p class="fms-auth-subtitle">Login to your account to ask questions and track your submissions.</p>

        <div class="fms-card">
            <form id="fms-login-form">
                <div class="fms-form-message fms-alert" style="display:none"></div>
                <?php if ( $redirect_to ) : ?>
                <input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
                <?php endif; ?>

                <div class="fms-form-group">
                    <label class="fms-form-label">Username or Email</label>
                    <input type="text" name="username" class="fms-form-input" placeholder="Enter your username or email" required>
                </div>

                <div class="fms-form-group">
                    <label class="fms-form-label">Password</label>
                    <input type="password" name="password" class="fms-form-input" placeholder="Enter your password" required>
                </div>

                <div class="fms-form-footer">
                    <label class="fms-checkbox-label">
                        <input type="checkbox" name="remember" value="1">
                        Remember me
                    </label>
                    <a href="<?php echo esc_url( $forgot_url ); ?>">Forgot password?</a>
                </div>

                <button type="submit" class="fms-btn fms-auth-btn fms-btn-block fms-btn-submit">Login</button>
            </form>
        </div>

        <div class="fms-form-link">
            Don't have an account? <a href="<?php echo esc_url( $register_url ); ?>">Create one</a>
        </div>
    </div>
</div>
