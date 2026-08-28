<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$pages = get_option( 'fms_pages', [] );
$login_url = ! empty( $pages['login'] ) ? get_permalink( $pages['login'] ) : wp_login_url();
?>
<div class="fms-wrap">
    <div class="fms-auth-wrap">
        <h2 class="fms-auth-title">Create Account</h2>
        <p class="fms-auth-subtitle">Register to ask questions and track your submissions.</p>

        <div class="fms-card">
            <form id="fms-register-form">
                <div class="fms-form-message fms-alert" style="display:none"></div>

                <div class="fms-form-group">
                    <label class="fms-form-label">Full Name</label>
                    <input type="text" name="name" class="fms-form-input" placeholder="Enter your full name" required>
                </div>

                <div class="fms-form-group">
                    <label class="fms-form-label">Email Address</label>
                    <input type="email" name="email" class="fms-form-input" placeholder="Enter your email" required>
                </div>

                <div class="fms-form-row">
                    <div class="fms-form-group">
                        <label class="fms-form-label">Password</label>
                        <input type="password" name="password" class="fms-form-input" placeholder="Min 6 characters" required minlength="6">
                    </div>
                    <div class="fms-form-group">
                        <label class="fms-form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="fms-form-input" placeholder="Confirm password" required>
                    </div>
                </div>

                <button type="submit" class="fms-btn fms-auth-btn fms-btn-block fms-btn-submit">Create Account</button>
            </form>
        </div>

        <div class="fms-form-link">
            Already have an account? <a href="<?php echo esc_url( $login_url ); ?>">Login</a>
        </div>
    </div>
</div>
