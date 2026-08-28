<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$pages = get_option( 'fms_pages', [] );
$login_url = ! empty( $pages['login'] ) ? get_permalink( $pages['login'] ) : wp_login_url();
?>
<div class="fms-wrap">
    <div class="fms-auth-wrap fms-forgot-wrap">
        <h2 class="fms-auth-title">Reset Password</h2>
        <p class="fms-auth-subtitle">Enter your email to receive a verification code.</p>

        <div class="fms-card">
            <!-- Step 1: Enter Email -->
            <div id="fms-forgot-step1">
                <div class="fms-form-message fms-alert" style="display:none"></div>
                <div class="fms-form-group">
                    <label class="fms-form-label">Email Address</label>
                    <input type="email" id="fms-forgot-email" class="fms-form-input" placeholder="Enter your registered email" required>
                </div>
                <button type="button" id="fms-forgot-send" class="fms-btn fms-auth-btn fms-btn-block">Send Reset Code</button>
            </div>

            <!-- Step 2: Enter OTP -->
            <div id="fms-forgot-step2" style="display:none">
                <div class="fms-form-message fms-alert" style="display:none"></div>
                <p style="font-size:14px;color:var(--fms-muted);margin:0 0 16px">A 6-digit code has been sent to your email. Please enter it below.</p>
                <div class="fms-form-group">
                    <label class="fms-form-label">Verification Code</label>
                    <input type="text" id="fms-forgot-code" class="fms-form-input" placeholder="Enter 6-digit code" maxlength="6" autocomplete="one-time-code" style="text-align:center;font-size:20px;letter-spacing:8px;font-weight:600">
                </div>
                <button type="button" id="fms-forgot-verify" class="fms-btn fms-auth-btn fms-btn-block">Verify Code</button>
                <button type="button" id="fms-forgot-resend" class="fms-btn fms-btn-secondary fms-btn-block" style="margin-top:8px;font-size:13px" disabled>Resend Code <span id="fms-resend-timer"></span></button>
            </div>

            <!-- Step 3: New Password -->
            <div id="fms-forgot-step3" style="display:none">
                <div class="fms-form-message fms-alert" style="display:none"></div>
                <div class="fms-form-group">
                    <label class="fms-form-label">New Password</label>
                    <input type="password" id="fms-forgot-pass" class="fms-form-input" placeholder="Min 6 characters" minlength="6">
                </div>
                <div class="fms-form-group">
                    <label class="fms-form-label">Confirm Password</label>
                    <input type="password" id="fms-forgot-pass2" class="fms-form-input" placeholder="Confirm new password">
                </div>
                <button type="button" id="fms-forgot-reset" class="fms-btn fms-auth-btn fms-btn-block">Reset Password</button>
            </div>

            <!-- Step 4: Success -->
            <div id="fms-forgot-step4" style="display:none">
                <div style="text-align:center;padding:20px 0">
                    <div style="font-size:48px;margin-bottom:12px">✓</div>
                    <h3 style="margin:0 0 8px;font-size:18px;font-weight:700;color:var(--fms-text)">Password Reset Successful</h3>
                    <p style="color:var(--fms-muted);font-size:14px;margin:0 0 20px">You can now login with your new password.</p>
                    <a href="<?php echo esc_url( $login_url ); ?>" class="fms-btn fms-auth-btn fms-btn-block">Go to Login</a>
                </div>
            </div>
        </div>

        <div class="fms-form-link">
            <a href="<?php echo esc_url( $login_url ); ?>">← Back to Login</a>
        </div>
    </div>
</div>
