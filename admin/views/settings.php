<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$tab      = $tab ?? 'general';
$settings = get_option( 'fms_settings', FMS_Defaults::settings() );
$design   = get_option( 'fms_design', FMS_Defaults::design() );
$fms_dflt = FMS_Defaults::design(); // for fields that must show a real default when saved value is blank
$pages    = get_option( 'fms_pages', [] );
$all_pages = get_pages( [ 'sort_column' => 'post_title', 'sort_order' => 'ASC' ] );
$all_cats  = get_terms( [ 'taxonomy' => 'fatwa_category', 'hide_empty' => false ] );
if ( is_wp_error( $all_cats ) ) $all_cats = [];

$tabs = [
    'general' => 'General',
    'pages'   => 'Pages',
    'design'  => 'Design',
];
?>
<div class="fms-admin">
<div class="fms-container">

    <div class="fms-header">
        <h1>Fatwa Management System <span style="font-size:13px;font-weight:400;color:var(--fms-muted);margin-left:8px">v<?php echo esc_html( FMS_VERSION ); ?></span></h1>
        <p>Configure your fatwa platform settings, pages, and design system.</p>
    </div>

    <?php settings_errors( 'fms_messages' ); ?>

    <div class="fms-tabs">
        <?php foreach ( $tabs as $key => $label ) : ?>
            <a href="<?php echo esc_url( admin_url( "admin.php?page=fms-dashboard&tab={$key}" ) ); ?>"
               class="fms-tab <?php echo $tab === $key ? 'fms-tab-active' : ''; ?>">
                <?php echo esc_html( $label ); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ( $tab === 'general' ) : ?>
    <!-- GENERAL SETTINGS -->
    <form method="post">
        <?php wp_nonce_field( 'fms_settings_nonce' ); ?>

        <div class="fms-card">
            <h3 class="fms-card-title">General Settings</h3>

            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Fatwas Per Page</label>
                    <input type="number" name="per_page" class="fms-input"
                           value="<?php echo esc_attr( $settings['per_page'] ?? 10 ); ?>" min="1" max="100">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Fatwa ID Prefix</label>
                    <input type="text" name="id_prefix" class="fms-input"
                           value="<?php echo esc_attr( $settings['id_prefix'] ?? 'SB' ); ?>" maxlength="12"
                           placeholder="SB">
                    <span class="fms-label-hint">Used for new IDs, e.g. <code><?php echo esc_html( ( $settings['id_prefix'] ?? 'SB' ) ?: 'SB' ); ?>-<?php echo esc_html( gmdate( 'Y' ) ); ?>-4171</code>. Letters, numbers and hyphens only. Existing IDs are unchanged.</span>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Date Format</label>
                    <select name="date_format" class="fms-select">
                        <?php
                        $formats = [ 'M d, Y', 'd M Y', 'Y-m-d', 'd/m/Y', 'm/d/Y' ];
                        foreach ( $formats as $f ) :
                            $selected = ( $settings['date_format'] ?? 'M d, Y' ) === $f ? 'selected' : '';
                        ?>
                            <option value="<?php echo esc_attr( $f ); ?>" <?php echo $selected; ?>><?php echo esc_html( gmdate( $f ) ); ?> (<?php echo esc_html( $f ); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Search Debounce <span class="fms-label-hint">(ms)</span></label>
                    <input type="number" name="search_debounce" class="fms-input"
                           value="<?php echo esc_attr( $settings['search_debounce'] ?? 350 ); ?>" min="100" max="2000" step="50">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Staff Notification Email</label>
                    <input type="email" name="staff_email" class="fms-input"
                           value="<?php echo esc_attr( $settings['staff_email'] ?? '' ); ?>">
                </div>
            </div>

            <div class="fms-grid fms-grid-2" style="margin-top: 8px;">
                <div class="fms-field">
                    <div class="fms-checkbox-wrap">
                        <input type="checkbox" name="enable_schema" class="fms-checkbox" id="enable_schema"
                               <?php checked( ! empty( $settings['enable_schema'] ) ); ?>>
                        <label for="enable_schema" class="fms-label" style="margin-bottom:0">Enable Q&A Schema Markup</label>
                    </div>
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap">
                        <input type="checkbox" name="enable_emails" class="fms-checkbox" id="enable_emails"
                               <?php checked( ! empty( $settings['enable_emails'] ) ); ?>>
                        <label for="enable_emails" class="fms-label" style="margin-bottom:0">Enable Email Notifications</label>
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top: 4px;">
                <div class="fms-field">
                    <div class="fms-checkbox-wrap">
                        <input type="checkbox" name="show_ask_button" class="fms-checkbox" id="show_ask_button"
                               <?php checked( ! empty( $settings['show_ask_button'] ) ); ?>>
                        <label for="show_ask_button" class="fms-label" style="margin-bottom:0">Show "Ask a Question" button in Directory</label>
                    </div>
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap">
                        <input type="checkbox" name="show_view_count" class="fms-checkbox" id="show_view_count"
                               <?php checked( ! empty( $settings['show_view_count'] ) ); ?>>
                        <label for="show_view_count" class="fms-label" style="margin-bottom:0">Show view count on directory cards</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="fms-card">
            <h3 class="fms-card-title">Popular Categories</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 12px">Select which categories to show as filter pills in the directory.</p>
            <div style="max-height:250px;overflow-y:auto;padding:4px">
                <?php
                $popular = $settings['popular_categories'] ?? [];
                foreach ( $all_cats as $cat ) :
                ?>
                <div class="fms-checkbox-wrap" style="margin-bottom:6px">
                    <input type="checkbox" name="popular_categories[]" class="fms-checkbox"
                           value="<?php echo esc_attr( $cat->term_id ); ?>"
                           <?php checked( in_array( $cat->term_id, $popular ) ); ?>>
                    <span style="font-size:14px"><?php echo esc_html( $cat->name ); ?> <span style="color:var(--fms-muted);font-size:12px">(<?php echo esc_html( $cat->count ); ?>)</span></span>
                </div>
                <?php endforeach; ?>
                <?php if ( empty( $all_cats ) ) : ?>
                    <p style="color:var(--fms-muted);font-size:13px">No categories found. Categories will appear here once created.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="fms-card">
            <h3 class="fms-card-title">Scholar Attribution</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Manage scholar names for fatwa attribution. Enter one name per line.</p>

            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Answered By — Scholar Names</label>
                    <textarea name="scholars_answered" class="fms-textarea" rows="5" placeholder="Mufti Ahmed&#10;Mufti Ibrahim&#10;..."><?php echo esc_textarea( implode( "\n", $settings['scholars_answered'] ?? [] ) ); ?></textarea>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Authorized By — Scholar Names</label>
                    <textarea name="scholars_authorized" class="fms-textarea" rows="5" placeholder="Mufti Abdullah&#10;Mufti Hassan&#10;..."><?php echo esc_textarea( implode( "\n", $settings['scholars_authorized'] ?? [] ) ); ?></textarea>
                </div>
            </div>

            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Default Answered By</label>
                    <input type="text" name="default_answered_by" class="fms-input"
                           value="<?php echo esc_attr( $settings['default_answered_by'] ?? '' ); ?>" placeholder="Default mufti name">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Default Authorized By</label>
                    <input type="text" name="default_authorized_by" class="fms-input"
                           value="<?php echo esc_attr( $settings['default_authorized_by'] ?? '' ); ?>" placeholder="Default authority name">
                </div>
            </div>
        </div>

        <div class="fms-button-group">
            <button type="submit" name="fms_save_settings" class="fms-button fms-button-primary">Save Settings</button>
        </div>
    </form>

    <?php elseif ( $tab === 'pages' ) : ?>
    <!-- PAGE ASSIGNMENTS -->

        <div class="fms-card">
            <h3 class="fms-card-title">Auto Setup</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Create all required pages with shortcodes automatically.</p>
            <form method="post" style="margin:0">
                <?php wp_nonce_field( 'fms_wizard_nonce' ); ?>
                <button type="submit" name="fms_create_pages" class="fms-button fms-button-success">
                    ✦ Create All Pages Automatically
                </button>
            </form>
        </div>

    <form method="post">
        <?php wp_nonce_field( 'fms_pages_nonce' ); ?>

        <div class="fms-card">
            <h3 class="fms-card-title">Manual Page Assignment</h3>
            <?php
            $page_defs = FMS_Defaults::pages();
            foreach ( $page_defs as $key => $def ) :
                $current = $pages[ $key ] ?? 0;
                $exists  = $current && get_post( $current );
            ?>
            <div class="fms-page-row">
                <div class="fms-page-label">
                    <?php echo esc_html( $def['title'] ); ?>
                    <span class="fms-badge fms-badge-accent" style="margin-left:6px"><?php echo esc_html( $def['shortcode'] ); ?></span>
                </div>
                <div class="fms-page-select">
                    <select name="page_<?php echo esc_attr( $key ); ?>" class="fms-select">
                        <option value="0">— Select Page —</option>
                        <?php foreach ( $all_pages as $p ) : ?>
                            <option value="<?php echo esc_attr( $p->ID ); ?>" <?php selected( $current, $p->ID ); ?>>
                                <?php echo esc_html( $p->post_title ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fms-page-status">
                    <?php if ( $exists ) :
                        $page_obj = get_post( $current );
                        $status_label = get_post_status_object( $page_obj->post_status )->label ?? ucfirst( $page_obj->post_status );
                        $is_published = $page_obj->post_status === 'publish';
                        $view_url = $is_published ? get_permalink( $current ) : get_preview_post_link( $current );
                    ?>
                        <span class="fms-badge fms-badge-success">✓ <?php echo esc_html( $status_label ); ?></span>
                        <?php if ( $view_url ) : ?>
                        <a href="<?php echo esc_url( $view_url ); ?>" target="_blank" class="fms-button fms-button-sm fms-button-secondary" style="margin-left:6px;text-decoration:none" title="Open <?php echo esc_attr( $def['title'] ); ?> page">
                            View Page ↗
                        </a>
                        <?php endif; ?>
                    <?php else : ?>
                        <span class="fms-badge fms-badge-warning">Not Set</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="fms-button-group">
            <button type="submit" name="fms_save_pages" class="fms-button fms-button-primary">Save Page Assignments</button>
        </div>
    </form>

    <?php elseif ( $tab === 'design' ) : ?>
    <!-- DESIGN SETTINGS -->
    <form method="post" id="fms-design-form">
        <?php wp_nonce_field( 'fms_design_nonce' ); ?>

        <!-- Design Sub-Tab Navigation -->
        <div class="fms-design-nav">
            <button type="button" class="fms-design-nav-btn active" data-section="global">Global</button>
            <button type="button" class="fms-design-nav-btn" data-section="directory">Directory</button>
            <button type="button" class="fms-design-nav-btn" data-section="ask">Ask Question</button>
            <button type="button" class="fms-design-nav-btn" data-section="single">Single Fatwa</button>
            <button type="button" class="fms-design-nav-btn" data-section="staff-dash">Staff Dashboard</button>
            <button type="button" class="fms-design-nav-btn" data-section="staff-answer">Staff Answer</button>
            <button type="button" class="fms-design-nav-btn" data-section="auth">Auth Pages</button>
            <button type="button" class="fms-design-nav-btn" data-section="myq">My Questions</button>
            <button type="button" class="fms-design-nav-btn" data-section="analytics">Analytics</button>
        </div>

        <!-- ═══════ GLOBAL ═══════ -->
        <div class="fms-design-section active" id="fms-ds-global">
        <div class="fms-section-group" id="fms-sec-global">
            <div class="fms-section-group-header"><h2>Global</h2></div>
            <p class="fms-section-desc">Base colors, typography, button defaults, and shape tokens shared across all pages.</p>
        </div>

        <?php
        $color_fields = [
            'Colors' => [
                'bg_color'      => 'Background',
                'surface_color' => 'Surface / Card',
                'text_color'    => 'Text',
                'muted_color'   => 'Muted Text',
                'accent_color'  => 'Accent',
                'border_color'  => 'Border',
                'success_color' => 'Success',
                'error_color'   => 'Error',
                'warning_color' => 'Warning',
            ],
            'Buttons' => [
                'btn_bg'           => 'Background',
                'btn_text'         => 'Text',
                'btn_border'       => 'Border',
                'btn_hover_bg'     => 'Hover Background',
                'btn_hover_text'   => 'Hover Text',
                'btn_hover_border' => 'Hover Border',
            ],
        ];
        $number_fields = [
            'Typography' => [
                'font_size_base'   => 'Base Font Size (px)',
                'font_size_title'  => 'Title Font Size (px)',
                'font_size_meta'   => 'Meta Font Size (px)',
                'font_size_button' => 'Button Font Size (px)',
            ],
            'Shape & Layout' => [
                'border_radius'   => 'Border Radius (px)',
                'container_width' => 'Container Width (px)',
                'card_padding'    => 'Card Padding (px)',
                'spacing'         => 'Spacing (px)',
                'button_radius'   => 'Button Radius (px)',
                'input_radius'    => 'Input Radius (px)',
            ],
        ];
        ?>

        <?php foreach ( $color_fields as $group => $fields ) : ?>
        <div class="fms-card">
            <h3 class="fms-card-title"><?php echo esc_html( $group ); ?></h3>
            <div class="fms-grid fms-grid-2">
                <?php foreach ( $fields as $key => $label ) : ?>
                <div class="fms-field">
                    <label class="fms-label"><?php echo esc_html( $label ); ?></label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design[ $key ] ?? '' ); ?>">
                        <input type="text" name="<?php echo esc_attr( $key ); ?>" class="fms-input"
                               value="<?php echo esc_attr( $design[ $key ] ?? '' ); ?>" maxlength="7">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <?php foreach ( $number_fields as $group => $fields ) : ?>
        <div class="fms-card">
            <h3 class="fms-card-title"><?php echo esc_html( $group ); ?></h3>
            <div class="fms-grid fms-grid-3">
                <?php foreach ( $fields as $key => $label ) : ?>
                <div class="fms-field">
                    <label class="fms-label"><?php echo esc_html( $label ); ?></label>
                    <input type="number" name="<?php echo esc_attr( $key ); ?>" class="fms-input"
                           value="<?php echo esc_attr( $design[ $key ] ?? '' ); ?>" min="0" max="2000">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>


        </div><!-- /fms-ds-global -->

        <!-- ═══════ DIRECTORY PAGE ═══════ -->
        <div class="fms-design-section" id="fms-ds-directory">
        <div class="fms-section-group" id="fms-sec-directory">
            <div class="fms-section-group-header"><h2>Directory Page</h2></div>
            <p class="fms-section-desc">Category filters, pagination, layout, search bar, ask button, fatwa cards, and section wrapper.</p>
        </div>


        <!-- Directory: Category Pills -->
        <div class="fms-card">
            <h3 class="fms-card-title">Directory: Category Filters</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Controls for the category filter pills shown above the fatwa listing.</p>
            <div class="fms-grid fms-grid-3">
                <?php
                $pill_colors = [
                    'pill_bg'           => 'Background',
                    'pill_text'         => 'Text',
                    'pill_border'       => 'Border',
                    'pill_hover_bg'     => 'Hover BG',
                    'pill_hover_text'   => 'Hover Text',
                    'pill_hover_border' => 'Hover Border',
                    'pill_active_bg'    => 'Active BG',
                    'pill_active_text'  => 'Active Text',
                    'pill_active_border'=> 'Active Border',
                ];
                foreach ( $pill_colors as $key => $label ) : ?>
                <div class="fms-field">
                    <label class="fms-label"><?php echo esc_html( $label ); ?></label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( preg_match('/^#/', $design[ $key ] ?? '') ? $design[ $key ] : '#cccccc' ); ?>">
                        <input type="text" name="<?php echo esc_attr( $key ); ?>" class="fms-input"
                               value="<?php echo esc_attr( $design[ $key ] ?? '' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Pill Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pill_radius" class="fms-input" value="<?php echo esc_attr( $design['pill_radius'] ?? '6' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Horizontal Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pill_pad_x" class="fms-input" value="<?php echo esc_attr( $design['pill_pad_x'] ?? '16' ); ?>" min="0" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Vertical Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pill_pad_y" class="fms-input" value="<?php echo esc_attr( $design['pill_pad_y'] ?? '6' ); ?>" min="0" max="20">
                </div>
            </div>
        </div>

        <!-- Directory: Pagination -->
        <!-- Pagination Design System -->
        <div class="fms-card">
            <h3 class="fms-card-title">Directory: Pagination</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Controls for pagination at the bottom of the directory listing.</p>
            <div class="fms-grid fms-grid-3">
                <?php
                $pag_colors = [
                    'pag_bg'           => 'Background',
                    'pag_text'         => 'Text',
                    'pag_border'       => 'Border',
                    'pag_hover_bg'     => 'Hover BG',
                    'pag_hover_text'   => 'Hover Text',
                    'pag_hover_border' => 'Hover Border',
                    'pag_active_bg'    => 'Active BG',
                    'pag_active_text'  => 'Active Text',
                    'pag_active_border'=> 'Active Border',
                ];
                foreach ( $pag_colors as $key => $label ) : ?>
                <div class="fms-field">
                    <label class="fms-label"><?php echo esc_html( $label ); ?></label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design[ $key ] ?? '#cccccc' ); ?>">
                        <input type="text" name="<?php echo esc_attr( $key ); ?>" class="fms-input"
                               value="<?php echo esc_attr( $design[ $key ] ?? '' ); ?>">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Pagination Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pag_radius" class="fms-input" value="<?php echo esc_attr( $design['pag_radius'] ?? '8' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Item Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pag_gap" class="fms-input" value="<?php echo esc_attr( $design['pag_gap'] ?? '6' ); ?>" min="0" max="20">
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pag_border_width" class="fms-input" value="<?php echo esc_attr( $design['pag_border_width'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pag_hover_border_width" class="fms-input" value="<?php echo esc_attr( $design['pag_hover_border_width'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pag_active_border_width" class="fms-input" value="<?php echo esc_attr( $design['pag_active_border_width'] ?? '2' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Ellipsis</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['pag_ellipsis_color'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="pag_ellipsis_color" class="fms-input" value="<?php echo esc_attr( $design['pag_ellipsis_color'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="pag_ellipsis_size" class="fms-input" value="<?php echo esc_attr( $design['pag_ellipsis_size'] ?? '20' ); ?>" min="12" max="32">
                </div>
            </div>
        </div>
        <div class="fms-card">
            <h3 class="fms-card-title">Responsive Directory Layout</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 20px">Control how the fatwa directory displays on different screen sizes.</p>

            <div class="fms-grid fms-grid-3">
                <!-- Desktop -->
                <div style="border:1px solid var(--fms-border);border-radius:var(--fms-radius);padding:16px">
                    <div style="font-weight:600;margin-bottom:12px;font-size:14px">🖥 Desktop <span class="fms-badge fms-badge-muted" style="margin-left:4px">&ge; 1025px</span></div>
                    <div class="fms-field">
                        <label class="fms-label">Layout</label>
                        <select name="desktop_layout" class="fms-select">
                            <option value="grid" <?php selected( $design['desktop_layout'] ?? 'grid', 'grid' ); ?>>Grid</option>
                            <option value="list" <?php selected( $design['desktop_layout'] ?? 'grid', 'list' ); ?>>List</option>
                        </select>
                    </div>
                    <div class="fms-field">
                        <label class="fms-label">Grid Columns</label>
                        <select name="desktop_columns" class="fms-select">
                            <option value="1" <?php selected( $design['desktop_columns'] ?? '3', '1' ); ?>>1 Column</option>
                            <option value="2" <?php selected( $design['desktop_columns'] ?? '3', '2' ); ?>>2 Columns</option>
                            <option value="3" <?php selected( $design['desktop_columns'] ?? '3', '3' ); ?>>3 Columns</option>
                        </select>
                    </div>
                    <div class="fms-grid fms-grid-2">
                        <div class="fms-field">
                            <label class="fms-label">Grid Spacing <span class="fms-label-hint">(px)</span></label>
                            <input type="number" name="desktop_grid_gap" class="fms-input" value="<?php echo esc_attr( $design['desktop_grid_gap'] ?? '20' ); ?>" min="0" max="60">
                        </div>
                        <div class="fms-field">
                            <label class="fms-label">List Spacing <span class="fms-label-hint">(px)</span></label>
                            <input type="number" name="desktop_list_gap" class="fms-input" value="<?php echo esc_attr( $design['desktop_list_gap'] ?? '16' ); ?>" min="0" max="60">
                        </div>
                    </div>
                </div>

                <!-- Tablet -->
                <div style="border:1px solid var(--fms-border);border-radius:var(--fms-radius);padding:16px">
                    <div style="font-weight:600;margin-bottom:12px;font-size:14px">📱 Tablet <span class="fms-badge fms-badge-muted" style="margin-left:4px">641 – 1024px</span></div>
                    <div class="fms-field">
                        <label class="fms-label">Layout</label>
                        <select name="tablet_layout" class="fms-select">
                            <option value="grid" <?php selected( $design['tablet_layout'] ?? 'grid', 'grid' ); ?>>Grid</option>
                            <option value="list" <?php selected( $design['tablet_layout'] ?? 'grid', 'list' ); ?>>List</option>
                        </select>
                    </div>
                    <div class="fms-field">
                        <label class="fms-label">Grid Columns</label>
                        <select name="tablet_columns" class="fms-select">
                            <option value="1" <?php selected( $design['tablet_columns'] ?? '2', '1' ); ?>>1 Column</option>
                            <option value="2" <?php selected( $design['tablet_columns'] ?? '2', '2' ); ?>>2 Columns</option>
                            <option value="3" <?php selected( $design['tablet_columns'] ?? '2', '3' ); ?>>3 Columns</option>
                        </select>
                    </div>
                    <div class="fms-grid fms-grid-2">
                        <div class="fms-field">
                            <label class="fms-label">Grid Spacing <span class="fms-label-hint">(px)</span></label>
                            <input type="number" name="tablet_grid_gap" class="fms-input" value="<?php echo esc_attr( $design['tablet_grid_gap'] ?? '14' ); ?>" min="0" max="60">
                        </div>
                        <div class="fms-field">
                            <label class="fms-label">List Spacing <span class="fms-label-hint">(px)</span></label>
                            <input type="number" name="tablet_list_gap" class="fms-input" value="<?php echo esc_attr( $design['tablet_list_gap'] ?? '12' ); ?>" min="0" max="60">
                        </div>
                    </div>
                </div>

                <!-- Mobile -->
                <div style="border:1px solid var(--fms-border);border-radius:var(--fms-radius);padding:16px">
                    <div style="font-weight:600;margin-bottom:12px;font-size:14px">📲 Mobile <span class="fms-badge fms-badge-muted" style="margin-left:4px">&le; 640px</span></div>
                    <div class="fms-field">
                        <label class="fms-label">Layout</label>
                        <select name="mobile_layout" class="fms-select">
                            <option value="grid" <?php selected( $design['mobile_layout'] ?? 'grid', 'grid' ); ?>>Grid</option>
                            <option value="list" <?php selected( $design['mobile_layout'] ?? 'grid', 'list' ); ?>>List</option>
                        </select>
                    </div>
                    <div class="fms-field">
                        <label class="fms-label">Grid Columns</label>
                        <select name="mobile_columns" class="fms-select">
                            <option value="1" <?php selected( $design['mobile_columns'] ?? '1', '1' ); ?>>1 Column</option>
                            <option value="2" <?php selected( $design['mobile_columns'] ?? '1', '2' ); ?>>2 Columns</option>
                        </select>
                    </div>
                    <div class="fms-grid fms-grid-2">
                        <div class="fms-field">
                            <label class="fms-label">Grid Spacing <span class="fms-label-hint">(px)</span></label>
                            <input type="number" name="mobile_grid_gap" class="fms-input" value="<?php echo esc_attr( $design['mobile_grid_gap'] ?? '10' ); ?>" min="0" max="60">
                        </div>
                        <div class="fms-field">
                            <label class="fms-label">List Spacing <span class="fms-label-hint">(px)</span></label>
                            <input type="number" name="mobile_list_gap" class="fms-input" value="<?php echo esc_attr( $design['mobile_list_gap'] ?? '10' ); ?>" min="0" max="60">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fms-card">
            <h3 class="fms-card-title">Mode</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Directory Default Layout <span class="fms-label-hint">(fallback)</span></label>
                    <select name="directory_layout" class="fms-select">
                        <option value="grid" <?php selected( $design['directory_layout'] ?? 'grid', 'grid' ); ?>>Grid</option>
                        <option value="list" <?php selected( $design['directory_layout'] ?? 'grid', 'list' ); ?>>List</option>
                    </select>
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="dark_mode" class="fms-checkbox" id="dark_mode"
                               <?php checked( ! empty( $design['dark_mode'] ) ); ?>>
                        <label for="dark_mode" class="fms-label" style="margin-bottom:0">Enable Dark Mode Support</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="fms-card">
            <h3 class="fms-card-title">Directory Section Wrapper</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Wrap the entire Fatwa Directory in a unified background container. Leave background transparent to blend with the page.</p>

            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Section Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['dir_section_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="dir_section_bg" class="fms-input"
                               value="<?php echo esc_attr( $design['dir_section_bg'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Section Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['dir_section_border'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="dir_section_border" class="fms-input"
                               value="<?php echo esc_attr( $design['dir_section_border'] ?? '' ); ?>" placeholder="none">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_section_radius" class="fms-input"
                           value="<?php echo esc_attr( $design['dir_section_radius'] ?? '12' ); ?>" min="0" max="50">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_section_padding" class="fms-input"
                           value="<?php echo esc_attr( $design['dir_section_padding'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="dir_section_shadow" class="fms-checkbox" id="dir_section_shadow"
                               <?php checked( ! empty( $design['dir_section_shadow'] ) ); ?>>
                        <label for="dir_section_shadow" class="fms-label" style="margin-bottom:0">Enable Shadow</label>
                    </div>
                </div>
            </div>
            <div class="fms-field" style="margin-top:4px">
                <label class="fms-label">Empty-State / No Results Text Color</label>
                <div class="fms-color-group">
                    <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_empty_color'] ?? '#6b7280' ); ?>">
                    <input type="text" name="dir_empty_color" class="fms-input"
                           value="<?php echo esc_attr( $design['dir_empty_color'] ?? '#6b7280' ); ?>">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Hover Arrow Circle Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_arrow_bg'] ?? '#f3f4f6' ); ?>">
                        <input type="text" name="dir_arrow_bg" class="fms-input"
                               value="<?php echo esc_attr( $design['dir_arrow_bg'] ?? 'rgba(0,0,0,0.05)' ); ?>" placeholder="rgba(0,0,0,0.05)">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Arrow Icon Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_arrow_color'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="dir_arrow_color" class="fms-input"
                               value="<?php echo esc_attr( $design['dir_arrow_color'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Loading Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_loading_text'] ?? '#6b7280' ); ?>">
                        <input type="text" name="dir_loading_text" class="fms-input"
                               value="<?php echo esc_attr( $design['dir_loading_text'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Loading Spinner Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_loading_spinner'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="dir_loading_spinner" class="fms-input"
                               value="<?php echo esc_attr( $design['dir_loading_spinner'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Directory: Search Bar -->
        <div class="fms-card">
            <h3 class="fms-card-title">Directory: Search Bar</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_search_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="dir_search_bg" class="fms-input" value="<?php echo esc_attr( $design['dir_search_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_search_text'] ?? '#111827' ); ?>">
                        <input type="text" name="dir_search_text" class="fms-input" value="<?php echo esc_attr( $design['dir_search_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Placeholder</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_search_placeholder'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="dir_search_placeholder" class="fms-input" value="<?php echo esc_attr( $design['dir_search_placeholder'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_search_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="dir_search_border" class="fms-input" value="<?php echo esc_attr( $design['dir_search_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Focus State</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Focus Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_search_focus'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="dir_search_focus" class="fms-input" value="<?php echo esc_attr( $design['dir_search_focus'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Focus Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_search_focus_w" class="fms-input" value="<?php echo esc_attr( $design['dir_search_focus_w'] ?? '2' ); ?>" min="1" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_search_border_w" class="fms-input" value="<?php echo esc_attr( $design['dir_search_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_search_radius" class="fms-input" value="<?php echo esc_attr( $design['dir_search_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Height <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_search_height" class="fms-input" value="<?php echo esc_attr( $design['dir_search_height'] ?? '46' ); ?>" min="32" max="60">
                </div>
            </div>
        </div>

        <!-- Directory: Ask a Question Button -->
        <div class="fms-card">
            <h3 class="fms-card-title">Directory: Ask a Question Button</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_ask_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="dir_ask_bg" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_ask_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="dir_ask_text" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_ask_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="dir_ask_border" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_ask_border_w" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Hover State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_ask_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="dir_ask_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_ask_hover_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="dir_ask_hover_text" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_hover_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_ask_hover_border'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="dir_ask_hover_border" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_hover_border'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_ask_radius" class="fms-input" value="<?php echo esc_attr( $design['dir_ask_radius'] ?? '8' ); ?>" min="0" max="30">
                </div>
            </div>
        </div>

        <!-- Directory: Fatwa Cards -->
        <div class="fms-card">
            <h3 class="fms-card-title">Directory: Fatwa Cards</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Container</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Card BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_card_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="dir_card_bg" class="fms-input" value="<?php echo esc_attr( $design['dir_card_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_card_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="dir_card_border" class="fms-input" value="<?php echo esc_attr( $design['dir_card_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_card_hover_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="dir_card_hover_border" class="fms-input" value="<?php echo esc_attr( $design['dir_card_hover_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_card_radius" class="fms-input" value="<?php echo esc_attr( $design['dir_card_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="dir_card_padding" class="fms-input" value="<?php echo esc_attr( $design['dir_card_padding'] ?? '20' ); ?>" min="8" max="40">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Text Colors</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Title Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_card_title_color'] ?? '#111827' ); ?>">
                        <input type="text" name="dir_card_title_color" class="fms-input" value="<?php echo esc_attr( $design['dir_card_title_color'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Meta Color <span class="fms-label-hint">(ID, date, category)</span></label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_card_meta_color'] ?? '#6b7280' ); ?>">
                        <input type="text" name="dir_card_meta_color" class="fms-input" value="<?php echo esc_attr( $design['dir_card_meta_color'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Excerpt Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['dir_card_excerpt_color'] ?? '#374151' ); ?>">
                        <input type="text" name="dir_card_excerpt_color" class="fms-input" value="<?php echo esc_attr( $design['dir_card_excerpt_color'] ?? '#374151' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Arrow Button</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Arrow BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['dir_card_arrow_bg'] ?? '' ) ?: '#f3f4f6' ); ?>">
                        <input type="text" name="dir_card_arrow_bg" class="fms-input" value="<?php echo esc_attr( $design['dir_card_arrow_bg'] ?? '#f3f4f6' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Arrow Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['dir_card_arrow_color'] ?? '' ) ?: '#6b7280' ); ?>">
                        <input type="text" name="dir_card_arrow_color" class="fms-input" value="<?php echo esc_attr( $design['dir_card_arrow_color'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-directory -->

        <!-- ═══════ ASK A QUESTION PAGE ═══════ -->
        <div class="fms-design-section" id="fms-ds-ask">
        <div class="fms-section-group" id="fms-sec-ask">
            <div class="fms-section-group-header"><h2>Ask a Question Page</h2></div>
            <p class="fms-section-desc">Page wrapper, form card, inputs, textarea, submit button, and labels for the question submission page.</p>
        </div>

        <!-- Ask: Page Wrapper -->
        <div class="fms-card">
            <h3 class="fms-card-title">Page Wrapper &amp; Header</h3>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Wrapper Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['aq_wrapper_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="aq_wrapper_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_wrapper_bg'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Max Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_max_width" class="fms-input" value="<?php echo esc_attr( $design['aq_max_width'] ?? '640' ); ?>" min="400" max="1000">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_wrap_radius" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_radius'] ?? '0' ); ?>" min="0" max="40">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Wrapper Border</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['aq_wrap_border_color'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="aq_wrap_border_color" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_border_color'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_wrap_border_w" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_border_w'] ?? '0' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Wrapper Padding</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Top <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_wrap_pt" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_pt'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Right <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_wrap_pr" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_pr'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Bottom <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_wrap_pb" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_pb'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Left <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_wrap_pl" class="fms-input" value="<?php echo esc_attr( $design['aq_wrap_pl'] ?? '24' ); ?>" min="0" max="80">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Title &amp; Subtitle</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Title Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_title_color'] ?? '#111827' ); ?>">
                        <input type="text" name="aq_title_color" class="fms-input" value="<?php echo esc_attr( $design['aq_title_color'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Title Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_title_size" class="fms-input" value="<?php echo esc_attr( $design['aq_title_size'] ?? '22' ); ?>" min="16" max="36">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Subtitle Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_subtitle_color'] ?? '#6b7280' ); ?>">
                        <input type="text" name="aq_subtitle_color" class="fms-input" value="<?php echo esc_attr( $design['aq_subtitle_color'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Subtitle Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_subtitle_size" class="fms-input" value="<?php echo esc_attr( $design['aq_subtitle_size'] ?? '14' ); ?>" min="11" max="20">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Subtitle Left Margin <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_subtitle_ml" class="fms-input" value="<?php echo esc_attr( $design['aq_subtitle_ml'] ?? '0' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Subtitle Right Margin <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_subtitle_mr" class="fms-input" value="<?php echo esc_attr( $design['aq_subtitle_mr'] ?? '0' ); ?>" min="0" max="80">
                </div>
            </div>
        </div>

        <!-- Ask: Form Card -->
        <div class="fms-card">
            <h3 class="fms-card-title">Form Card</h3>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_form_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_form_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_form_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_form_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="aq_form_border" class="fms-input" value="<?php echo esc_attr( $design['aq_form_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_form_border_w" class="fms-input" value="<?php echo esc_attr( $design['aq_form_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_form_radius" class="fms-input" value="<?php echo esc_attr( $design['aq_form_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_form_pad" class="fms-input" value="<?php echo esc_attr( $design['aq_form_pad'] ?? '24' ); ?>" min="8" max="48">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="aq_form_shadow" class="fms-checkbox" id="aq_form_shadow" <?php checked( ! empty( $design['aq_form_shadow'] ) ); ?>>
                        <label for="aq_form_shadow" class="fms-label" style="margin-bottom:0">Shadow</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ask: Input Fields & Textarea -->
        <div class="fms-card">
            <h3 class="fms-card-title">Input Fields &amp; Textarea</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_input_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_input_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_input_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_input_text'] ?? '#111827' ); ?>">
                        <input type="text" name="aq_input_text" class="fms-input" value="<?php echo esc_attr( $design['aq_input_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Placeholder</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_input_placeholder'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="aq_input_placeholder" class="fms-input" value="<?php echo esc_attr( $design['aq_input_placeholder'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_input_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="aq_input_border" class="fms-input" value="<?php echo esc_attr( $design['aq_input_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Focus State</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Focus Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_input_focus'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="aq_input_focus" class="fms-input" value="<?php echo esc_attr( $design['aq_input_focus'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Focus Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_input_focus_w" class="fms-input" value="<?php echo esc_attr( $design['aq_input_focus_w'] ?? '2' ); ?>" min="1" max="4">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_input_border_w" class="fms-input" value="<?php echo esc_attr( $design['aq_input_border_w'] ?? '1' ); ?>" min="0" max="4">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_input_radius" class="fms-input" value="<?php echo esc_attr( $design['aq_input_radius'] ?? '8' ); ?>" min="0" max="20">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Textarea Min Height <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_textarea_height" class="fms-input" value="<?php echo esc_attr( $design['aq_textarea_height'] ?? '140' ); ?>" min="80" max="400">
                </div>
            </div>
        </div>

        <!-- Ask: Submit Button -->
        <div class="fms-card">
            <h3 class="fms-card-title">Submit Button</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_btn_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="aq_btn_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_btn_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_btn_text" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_btn_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="aq_btn_border" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_btn_border_w" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Hover State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="aq_btn_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_btn_hover_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_btn_hover_text" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_hover_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_btn_hover_border'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="aq_btn_hover_border" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_hover_border'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Button Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_btn_radius" class="fms-input" value="<?php echo esc_attr( $design['aq_btn_radius'] ?? '8' ); ?>" min="0" max="20">
                </div>
            </div>
        </div>

        <!-- Ask: Labels -->
        <div class="fms-card">
            <h3 class="fms-card-title">Labels</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_label_color'] ?? '#374151' ); ?>">
                        <input type="text" name="aq_label_color" class="fms-input" value="<?php echo esc_attr( $design['aq_label_color'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Label Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_label_size" class="fms-input" value="<?php echo esc_attr( $design['aq_label_size'] ?? '13' ); ?>" min="10" max="18">
                </div>
            </div>
        </div>

        <!-- Ask: Logged-Out State -->
        <div class="fms-card">
            <h3 class="fms-card-title">Logged-Out State</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 16px">Shown to visitors who are not logged in. Includes a message and login button.</p>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Container</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_lo_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="aq_lo_border" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_lo_border_w" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_lo_radius" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_lo_pad" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_pad'] ?? '32' ); ?>" min="8" max="60">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Message Text</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_text_color'] ?? '#374151' ); ?>">
                        <input type="text" name="aq_lo_text_color" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_text_color'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_lo_text_size" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_text_size'] ?? '15' ); ?>" min="12" max="22">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Login Button — Default</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_btn_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="aq_lo_btn_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_btn_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_lo_btn_text" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_btn_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="aq_lo_btn_border" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="aq_lo_btn_radius" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_radius'] ?? '8' ); ?>" min="0" max="20">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Login Button — Hover</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="aq_lo_btn_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_btn_hover_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="aq_lo_btn_hover_text" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_hover_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['aq_lo_btn_hover_border'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="aq_lo_btn_hover_border" class="fms-input" value="<?php echo esc_attr( $design['aq_lo_btn_hover_border'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-ask -->

        <!-- ═══════ SINGLE FATWA PAGE ═══════ -->
        <div class="fms-design-section" id="fms-ds-single">
        <div class="fms-section-group" id="fms-sec-single">
            <div class="fms-section-group-header"><h2>Single Fatwa Page</h2></div>
            <p class="fms-section-desc">Title banner, question, answer, sidebar, navigation, and page wrapper for individual fatwa pages.</p>
        </div>

        <!-- Single Fatwa Page Wrapper -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa Page Wrapper</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Wrap the single fatwa page in a unified background surface. Leave transparent to blend with the page.</p>

            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Section Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['single_section_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="single_section_bg" class="fms-input"
                               value="<?php echo esc_attr( $design['single_section_bg'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Section Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['single_section_border'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="single_section_border" class="fms-input"
                               value="<?php echo esc_attr( $design['single_section_border'] ?? '' ); ?>" placeholder="none">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_section_radius" class="fms-input"
                           value="<?php echo esc_attr( $design['single_section_radius'] ?? '12' ); ?>" min="0" max="50">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_section_padding" class="fms-input"
                           value="<?php echo esc_attr( $design['single_section_padding'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="single_section_shadow" class="fms-checkbox" id="single_section_shadow"
                               <?php checked( ! empty( $design['single_section_shadow'] ) ); ?>>
                        <label for="single_section_shadow" class="fms-label" style="margin-bottom:0">Enable Shadow</label>
                    </div>
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Page Margins</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Top <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_page_margin_top" class="fms-input"
                           value="<?php echo esc_attr( $design['single_page_margin_top'] ?? '0' ); ?>" min="0" max="120">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Right <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_page_margin_right" class="fms-input"
                           value="<?php echo esc_attr( $design['single_page_margin_right'] ?? '0' ); ?>" min="0" max="120">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Bottom <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_page_margin_bottom" class="fms-input"
                           value="<?php echo esc_attr( $design['single_page_margin_bottom'] ?? '0' ); ?>" min="0" max="120">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Left <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_page_margin_left" class="fms-input"
                           value="<?php echo esc_attr( $design['single_page_margin_left'] ?? '0' ); ?>" min="0" max="120">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Section Spacing</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Gap Between Sections <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_section_gap" class="fms-input"
                           value="<?php echo esc_attr( $design['single_section_gap'] ?? '20' ); ?>" min="0" max="60">
                    <p style="font-size:11px;color:var(--fms-muted);margin:4px 0 0">Vertical space between question, answer, and nav.</p>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Sidebar Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_col_gap" class="fms-input"
                           value="<?php echo esc_attr( $design['single_col_gap'] ?? '32' ); ?>" min="8" max="80">
                    <p style="font-size:11px;color:var(--fms-muted);margin:4px 0 0">Horizontal gap between main content and sidebar.</p>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Answer Bottom Margin <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_a_mb" class="fms-input"
                           value="<?php echo esc_attr( $design['sfp_a_mb'] ?? '20' ); ?>" min="0" max="60">
                    <p style="font-size:11px;color:var(--fms-muted);margin:4px 0 0">Space below the answer section.</p>
                </div>
            </div>
        </div>

        <!-- Single Fatwa Title Banner -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa Title Banner</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 16px">Full-width header band at the top of the single fatwa page. Use a dark background with light text for a scholarly look.</p>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Banner Colors</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Background Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['single_title_bg'] ?? '#1e293b' ); ?>">
                        <input type="text" name="single_title_bg" class="fms-input"
                               value="<?php echo esc_attr( $design['single_title_bg'] ?? '#1e293b' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['single_title_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="single_title_text" class="fms-input"
                               value="<?php echo esc_attr( $design['single_title_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Banner Container</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_padding" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_padding'] ?? '32' ); ?>" min="8" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_radius" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_radius'] ?? '10' ); ?>" min="0" max="50">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Banner Margins</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Top <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_margin_top" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_margin_top'] ?? '0' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Right <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_margin_right" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_margin_right'] ?? '0' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Bottom <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_margin_bottom" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_margin_bottom'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Left <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_margin_left" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_margin_left'] ?? '0' ); ?>" min="0" max="80">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Title Typography</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="single_title_font_size" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_font_size'] ?? '28' ); ?>" min="14" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Font Weight</label>
                    <select name="single_title_font_weight" class="fms-select">
                        <?php foreach ( [ '400' => 'Regular', '500' => 'Medium', '600' => 'Semi-Bold', '700' => 'Bold', '800' => 'Extra-Bold', '900' => 'Black' ] as $val => $label ) : ?>
                            <option value="<?php echo $val; ?>" <?php selected( $design['single_title_font_weight'] ?? '700', $val ); ?>><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Line Height</label>
                    <input type="text" name="single_title_line_height" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_line_height'] ?? '1.3' ); ?>" placeholder="1.3">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Letter Spacing <span class="fms-label-hint">(px)</span></label>
                    <input type="text" name="single_title_letter_spacing" class="fms-input"
                           value="<?php echo esc_attr( $design['single_title_letter_spacing'] ?? '0' ); ?>" placeholder="0">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Text Alignment</label>
                    <select name="single_title_text_align" class="fms-select">
                        <?php foreach ( [ 'left' => 'Left', 'center' => 'Center', 'right' => 'Right' ] as $val => $label ) : ?>
                            <option value="<?php echo $val; ?>" <?php selected( $design['single_title_text_align'] ?? 'left', $val ); ?>><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Single Fatwa: Back to Directory Button -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa: Back to Fatawa Directory Button</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_back_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_back_bg" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_back_text'] ?? '#374151' ); ?>">
                        <input type="text" name="sfp_back_text" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_back_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sfp_back_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_border_w" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Hover State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_back_hover_bg'] ?? '#f3f4f6' ); ?>">
                        <input type="text" name="sfp_back_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_hover_bg'] ?? '#f3f4f6' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_back_hover_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sfp_back_hover_text" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_hover_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_back_hover_border'] ?? '#d1d5db' ); ?>">
                        <input type="text" name="sfp_back_hover_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_hover_border'] ?? '#d1d5db' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape &amp; Layout</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_radius" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_radius'] ?? '8' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">H Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_pad_h" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_pad_h'] ?? '16' ); ?>" min="4" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">V Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_pad_v" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_pad_v'] ?? '8' ); ?>" min="2" max="20">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_size" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_size'] ?? '13' ); ?>" min="10" max="20">
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Top Margin <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_mt" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_mt'] ?? '0' ); ?>" min="0" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Bottom Margin <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_mb" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_mb'] ?? '20' ); ?>" min="0" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Left Margin <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_back_ml" class="fms-input" value="<?php echo esc_attr( $design['sfp_back_ml'] ?? '0' ); ?>" min="0" max="60">
                </div>
            </div>
        </div>

        <!-- Single Fatwa: Question Section -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa: Question Section</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_q_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_q_bg" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_q_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sfp_q_text" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_q_label'] ?? '#6b7280' ); ?>">
                        <input type="text" name="sfp_q_label" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_label'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_q_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sfp_q_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_q_border_w" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_border_w'] ?? '1' ); ?>" min="0" max="5">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_q_radius" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_radius'] ?? '10' ); ?>" min="0" max="40">
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_q_padding" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_padding'] ?? '24' ); ?>" min="0" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_q_font_size" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_font_size'] ?? '16' ); ?>" min="12" max="24">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Line Height</label>
                    <input type="text" name="sfp_q_line_height" class="fms-input" value="<?php echo esc_attr( $design['sfp_q_line_height'] ?? '1.8' ); ?>">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="sfp_q_shadow" class="fms-checkbox" id="sfp_q_shadow" <?php checked( ! empty( $design['sfp_q_shadow'] ) ); ?>>
                        <label for="sfp_q_shadow" class="fms-label" style="margin-bottom:0">Shadow</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Single Fatwa: Answer Section -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa: Answer Section</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_a_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_a_bg" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_a_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sfp_a_text" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_a_label'] ?? '#6b7280' ); ?>">
                        <input type="text" name="sfp_a_label" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_label'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_a_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sfp_a_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_a_border_w" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_border_w'] ?? '1' ); ?>" min="0" max="5">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_a_radius" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_radius'] ?? '10' ); ?>" min="0" max="40">
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_a_padding" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_padding'] ?? '24' ); ?>" min="0" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_a_font_size" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_font_size'] ?? '16' ); ?>" min="12" max="24">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Line Height</label>
                    <input type="text" name="sfp_a_line_height" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_line_height'] ?? '1.9' ); ?>">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="sfp_a_shadow" class="fms-checkbox" id="sfp_a_shadow" <?php checked( ! empty( $design['sfp_a_shadow'] ) ); ?>>
                        <label for="sfp_a_shadow" class="fms-label" style="margin-bottom:0">Shadow</label>
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Margin Bottom <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_a_mb" class="fms-input" value="<?php echo esc_attr( $design['sfp_a_mb'] ?? '20' ); ?>" min="0" max="60">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:20px 0 10px">Answer Typography (English · Arabic · Urdu)</h4>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">Three independent font systems for the answer body. Changing one language's font never affects the others. Upload the actual Arabic / Urdu font files in the <strong>Answer Fonts</strong> panel below this form.</p>

            <div class="fms-grid fms-grid-2" style="margin-bottom:6px">
                <div class="fms-field">
                    <label class="fms-label">Automatic Language Detection</label>
                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;padding-top:6px">
                        <input type="checkbox" name="sfp_lang_detect" class="fms-checkbox" <?php checked( ! empty( $design['sfp_lang_detect'] ) ); ?>>
                        Auto-detect English / Arabic / Urdu in answers
                    </label>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Default When Uncertain</label>
                    <select name="sfp_lang_default" class="fms-select">
                        <option value="ar" <?php selected( $design['sfp_lang_default'] ?? 'ar', 'ar' ); ?>>Arabic (recommended — protects Quranic text)</option>
                        <option value="ur" <?php selected( $design['sfp_lang_default'] ?? 'ar', 'ur' ); ?>>Urdu</option>
                    </select>
                </div>
            </div>

            <p style="font-size:12px;font-weight:600;margin:14px 0 6px;color:var(--fms-text)">English</p>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">English Font Family <span class="fms-label-hint">(blank = theme/system)</span></label>
                    <input type="text" name="sfp_en_font" class="fms-input" value="<?php echo esc_attr( $design['sfp_en_font'] ?? '' ); ?>" placeholder="Leave blank for the system font">
                </div>
                <div class="fms-field">
                    <label class="fms-label">English Fallback Stack</label>
                    <input type="text" name="sfp_en_fallback" class="fms-input" value="<?php echo esc_attr( ( $design['sfp_en_fallback'] ?? '' ) ?: $fms_dflt['sfp_en_fallback'] ); ?>">
                </div>
            </div>

            <p style="font-size:12px;font-weight:600;margin:14px 0 6px;color:var(--fms-text)">Arabic</p>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Arabic Font Family</label>
                    <select name="sfp_arabic_font" class="fms-select">
                        <?php
                        $arabic_fonts = [
                            'Scheherazade New'   => 'Scheherazade New (bundled — Recommended)',
                            'Amiri'              => 'Amiri',
                            'Noto Naskh Arabic'  => 'Noto Naskh Arabic',
                            'Lateef'             => 'Lateef',
                        ];
                        $current_font = $design['sfp_arabic_font'] ?? 'Amiri';
                        if ( $current_font && ! isset( $arabic_fonts[ $current_font ] ) ) {
                            $arabic_fonts[ $current_font ] = $current_font . ' (custom / uploaded)';
                        }
                        foreach ( $arabic_fonts as $val => $label ) :
                        ?>
                        <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current_font, $val ); ?>><?php echo esc_html( $label ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Arabic Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_arabic_size" class="fms-input" value="<?php echo esc_attr( $design['sfp_arabic_size'] ?? '19' ); ?>" min="14" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Arabic Line Height</label>
                    <input type="text" name="sfp_arabic_lh" class="fms-input" value="<?php echo esc_attr( $design['sfp_arabic_lh'] ?? '2.4' ); ?>">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Arabic Fallback Stack</label>
                    <input type="text" name="sfp_ar_fallback" class="fms-input" value="<?php echo esc_attr( ( $design['sfp_ar_fallback'] ?? '' ) ?: $fms_dflt['sfp_ar_fallback'] ); ?>">
                </div>
            </div>

            <p style="font-size:12px;font-weight:600;margin:14px 0 6px;color:var(--fms-text)">Urdu</p>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Urdu Font Family</label>
                    <input type="text" name="sfp_ur_font" class="fms-input" value="<?php echo esc_attr( $design['sfp_ur_font'] ?? 'Jameel Noori Nastaleeq' ); ?>" placeholder="Jameel Noori Nastaleeq">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Urdu Font Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_ur_size" class="fms-input" value="<?php echo esc_attr( $design['sfp_ur_size'] ?? '20' ); ?>" min="14" max="44">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Urdu Line Height</label>
                    <input type="text" name="sfp_ur_lh" class="fms-input" value="<?php echo esc_attr( $design['sfp_ur_lh'] ?? '2.6' ); ?>">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Urdu Fallback Stack</label>
                    <input type="text" name="sfp_ur_fallback" class="fms-input" value="<?php echo esc_attr( ( $design['sfp_ur_fallback'] ?? '' ) ?: $fms_dflt['sfp_ur_fallback'] ); ?>">
                </div>
            </div>
            <p style="font-size:11px;color:var(--fms-muted);margin:8px 0 0"><strong>Scheherazade New</strong> (Arabic) and <strong>Jameel Noori Nastaleeq</strong> (Urdu) ship with the plugin and are used by default. Arabic and Urdu scripts render small per point size, so 20–24&nbsp;px is usually comfortable. For Arabic you can also pick Amiri, Noto Naskh Arabic or Lateef.</p>
        </div>

        <!-- Single Fatwa: Sidebar Section -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa: Sidebar Section</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_sb_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_sb_bg" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Value Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_sb_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sfp_sb_text" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_sb_label'] ?? '#6b7280' ); ?>">
                        <input type="text" name="sfp_sb_label" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_label'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Icon Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_sb_icon'] ?? '#6b7280' ); ?>">
                        <input type="text" name="sfp_sb_icon" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_icon'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_sb_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sfp_sb_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Divider Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_sb_divider'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sfp_sb_divider" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_divider'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_sb_radius" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_radius'] ?? '10' ); ?>" min="0" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_sb_padding" class="fms-input" value="<?php echo esc_attr( $design['sfp_sb_padding'] ?? '20' ); ?>" min="0" max="60">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="sfp_sb_shadow" class="fms-checkbox" id="sfp_sb_shadow" <?php checked( ! empty( $design['sfp_sb_shadow'] ) ); ?>>
                        <label for="sfp_sb_shadow" class="fms-label" style="margin-bottom:0">Shadow</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Single Fatwa: Previous / Next Navigation -->
        <div class="fms-card">
            <h3 class="fms-card-title">Single Fatwa: Previous / Next Navigation</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_nav_bg" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Title Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sfp_nav_text" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_label'] ?? '#6b7280' ); ?>">
                        <input type="text" name="sfp_nav_label" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_label'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sfp_nav_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_hover_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sfp_nav_hover_border" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_hover_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Hover Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_hover_label'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_nav_hover_label" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_hover_label'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Title Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sfp_nav_hover_title'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sfp_nav_hover_title" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_hover_title'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_nav_radius" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_radius'] ?? '10' ); ?>" min="0" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_nav_border_w" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_nav_padding" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_padding'] ?? '16' ); ?>" min="0" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sfp_nav_gap" class="fms-input" value="<?php echo esc_attr( $design['sfp_nav_gap'] ?? '16' ); ?>" min="0" max="40">
                </div>
                <div class="fms-field">
                    <div class="fms-checkbox-wrap" style="margin-top:24px">
                        <input type="checkbox" name="sfp_nav_shadow" class="fms-checkbox" id="sfp_nav_shadow" <?php checked( ! empty( $design['sfp_nav_shadow'] ) ); ?>>
                        <label for="sfp_nav_shadow" class="fms-label" style="margin-bottom:0">Shadow</label>
                    </div>
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-single -->

        <!-- ═══════ STAFF DASHBOARD ═══════ -->
        <div class="fms-design-section" id="fms-ds-staff-dash">
        <div class="fms-section-group" id="fms-sec-staff-dash">
            <div class="fms-section-group-header"><h2>Staff Dashboard</h2></div>
            <p class="fms-section-desc">Page layout, table, filter buttons, search, action buttons, and pagination for staff.</p>
        </div>

        <!-- Staff Dashboard: Access Messages -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Dashboard: Access Messages</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">Customise the messages shown when access is restricted.</p>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Logged-Out State</h4>
            <div class="fms-grid fms-grid-1">
                <div class="fms-field">
                    <label class="fms-label">Title</label>
                    <input type="text" name="sd_lo_title" class="fms-input" value="<?php echo esc_attr( $design['sd_lo_title'] ?? 'Login Required' ); ?>">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Message</label>
                    <textarea name="sd_lo_message" class="fms-input" rows="2" style="resize:vertical"><?php echo esc_textarea( $design['sd_lo_message'] ?? 'Please log in to access the Staff Dashboard.' ); ?></textarea>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Unauthorized State</h4>
            <div class="fms-grid fms-grid-1">
                <div class="fms-field">
                    <label class="fms-label">Title</label>
                    <input type="text" name="sd_unauth_title" class="fms-input" value="<?php echo esc_attr( $design['sd_unauth_title'] ?? 'Staff Access Required' ); ?>">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Message</label>
                    <textarea name="sd_unauth_message" class="fms-input" rows="2" style="resize:vertical"><?php echo esc_textarea( $design['sd_unauth_message'] ?? 'This area is restricted to authorized staff members. If you believe you should have access, please contact an administrator.' ); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Staff Dashboard: Page & Table -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Dashboard: Page &amp; Table</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Page Wrapper</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['sd_wrap_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="sd_wrap_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_wrap_bg'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['sd_wrap_border_color'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="sd_wrap_border_color" class="fms-input" value="<?php echo esc_attr( $design['sd_wrap_border_color'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_wrap_border_w" class="fms-input" value="<?php echo esc_attr( $design['sd_wrap_border_w'] ?? '0' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_wrap_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_wrap_radius'] ?? '0' ); ?>" min="0" max="40">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_wrap_padding" class="fms-input" value="<?php echo esc_attr( $design['sd_wrap_padding'] ?? '0' ); ?>" min="0" max="60" style="max-width:200px">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Table</h4>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Table BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_tbl_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_tbl_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Header BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_tbl_head_bg'] ?? '#f8fafc' ); ?>">
                        <input type="text" name="sd_tbl_head_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_head_bg'] ?? '#f8fafc' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Header Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_tbl_head_text'] ?? '#374151' ); ?>">
                        <input type="text" name="sd_tbl_head_text" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_head_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Body Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_tbl_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sd_tbl_text" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-3" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_tbl_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sd_tbl_border" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Alt Row BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_tbl_alt_bg'] ?? '#fafafa' ); ?>">
                        <input type="text" name="sd_tbl_alt_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_alt_bg'] ?? '#fafafa' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Table Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_tbl_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_tbl_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
            </div>
        </div>

        <!-- Staff Dashboard: Search Bar -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Dashboard: Search Bar</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_search_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_search_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sd_search_text" class="fms-input" value="<?php echo esc_attr( $design['sd_search_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Placeholder</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_placeholder'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="sd_search_placeholder" class="fms-input" value="<?php echo esc_attr( $design['sd_search_placeholder'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sd_search_border" class="fms-input" value="<?php echo esc_attr( $design['sd_search_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Focus State</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Focus Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_focus'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sd_search_focus" class="fms-input" value="<?php echo esc_attr( $design['sd_search_focus'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Focus Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_search_focus_w" class="fms-input" value="<?php echo esc_attr( $design['sd_search_focus_w'] ?? '2' ); ?>" min="1" max="4">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_search_border_w" class="fms-input" value="<?php echo esc_attr( $design['sd_search_border_w'] ?? '1' ); ?>" min="0" max="4">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_search_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_search_radius'] ?? '8' ); ?>" min="0" max="20">
                </div>
            </div>
        </div>

        <!-- Staff Dashboard: Filter Buttons -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Dashboard: Filter Buttons</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">Controls for the All / Pending / Answered status filter buttons.</p>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Default State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['sd_filter_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="sd_filter_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_bg'] ?? 'transparent' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_text'] ?? '#374151' ); ?>">
                        <input type="text" name="sd_filter_text" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sd_filter_border" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Hover State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_hover_bg'] ?? '#f3f4f6' ); ?>">
                        <input type="text" name="sd_filter_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_hover_bg'] ?? '#f3f4f6' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_hover_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sd_filter_hover_text" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_hover_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_hover_border'] ?? '#d1d5db' ); ?>">
                        <input type="text" name="sd_filter_hover_border" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_hover_border'] ?? '#d1d5db' ); ?>">
                    </div>
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Active / Selected State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Active BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_active_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sd_filter_active_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_active_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_active_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_filter_active_text" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_active_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_filter_active_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sd_filter_active_border" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_active_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape &amp; Spacing</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_filter_border_w" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_border_w'] ?? '1' ); ?>" min="0" max="4">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_filter_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_radius'] ?? '20' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">H Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_filter_pad_h" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_pad_h'] ?? '16' ); ?>" min="4" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">V Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_filter_pad_v" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_pad_v'] ?? '6' ); ?>" min="2" max="20">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Gap Between Buttons <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_filter_gap" class="fms-input" value="<?php echo esc_attr( $design['sd_filter_gap'] ?? '8' ); ?>" min="0" max="20">
                </div>
            </div>
        </div>

        <!-- Staff Dashboard: Buttons, Search, Pagination -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Dashboard: Buttons, Search &amp; Pagination</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Action Buttons</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_btn_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sd_btn_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_btn_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_btn_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_btn_text" class="fms-input" value="<?php echo esc_attr( $design['sd_btn_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="sd_btn_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_btn_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_btn_radius'] ?? '6' ); ?>" min="0" max="20">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Search Bar</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_search_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_search_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sd_search_text" class="fms-input" value="<?php echo esc_attr( $design['sd_search_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_search_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sd_search_border" class="fms-input" value="<?php echo esc_attr( $design['sd_search_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_search_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_search_radius'] ?? '8' ); ?>" min="0" max="20">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Pagination</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_pg_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_text'] ?? '#374151' ); ?>">
                        <input type="text" name="sd_pg_text" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sd_pg_border" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Hover State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_hover_bg'] ?? '#f8fafc' ); ?>">
                        <input type="text" name="sd_pg_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_hover_bg'] ?? '#f8fafc' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_hover_text'] ?? '#374151' ); ?>">
                        <input type="text" name="sd_pg_hover_text" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_hover_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_hover_border'] ?? '#d1d5db' ); ?>">
                        <input type="text" name="sd_pg_hover_border" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_hover_border'] ?? '#d1d5db' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Active State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Active BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_active_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sd_pg_active_bg" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_active_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_active_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sd_pg_active_text" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_active_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_active_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sd_pg_active_border" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_active_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_pg_radius" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_radius'] ?? '6' ); ?>" min="0" max="20">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_pg_gap" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_gap'] ?? '6' ); ?>" min="0" max="20">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_pg_border_w" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Border W <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_pg_active_border_w" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_active_border_w'] ?? '2' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Ellipsis</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sd_pg_ellipsis_color'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="sd_pg_ellipsis_color" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_ellipsis_color'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sd_pg_ellipsis_size" class="fms-input" value="<?php echo esc_attr( $design['sd_pg_ellipsis_size'] ?? '20' ); ?>" min="12" max="32">
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-staff-dash -->

        <!-- ═══════ STAFF ANSWER PAGE ═══════ -->
        <div class="fms-design-section" id="fms-ds-staff-answer">
        <div class="fms-section-group" id="fms-sec-staff-answer">
            <div class="fms-section-group-header"><h2>Staff Answer Page</h2></div>
            <p class="fms-section-desc">Form styling and publish button for the fatwa answer workflow.</p>
        </div>

        <!-- Staff Answer: Page Wrapper -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Answer &amp; Add Fatwa: Page Wrapper</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">These controls apply to both the Staff Answer page and the Add Fatwa page.</p>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['sa_wrap_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="sa_wrap_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_wrap_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['sa_wrap_border_color'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="sa_wrap_border_color" class="fms-input" value="<?php echo esc_attr( $design['sa_wrap_border_color'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sa_wrap_border_w" class="fms-input" value="<?php echo esc_attr( $design['sa_wrap_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sa_wrap_radius" class="fms-input" value="<?php echo esc_attr( $design['sa_wrap_radius'] ?? '12' ); ?>" min="0" max="40">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sa_wrap_padding" class="fms-input" value="<?php echo esc_attr( $design['sa_wrap_padding'] ?? '32' ); ?>" min="0" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Shadow</label>
                    <select name="sa_wrap_shadow" class="fms-select">
                        <option value="1" <?php selected( $design['sa_wrap_shadow'] ?? '1', '1' ); ?>>On</option>
                        <option value="0" <?php selected( $design['sa_wrap_shadow'] ?? '1', '0' ); ?>>Off</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Staff Answer: Question & Form -->
        <div class="fms-card">
            <h3 class="fms-card-title">Staff Answer: Question &amp; Form</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Question Preview</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">BG / Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_question_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sa_question_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_question_bg'] ?? '#ffffff' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_question_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sa_question_text" class="fms-input" value="<?php echo esc_attr( $design['sa_question_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border / Radius</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_question_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sa_question_border" class="fms-input" value="<?php echo esc_attr( $design['sa_question_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                    <input type="number" name="sa_question_radius" class="fms-input" value="<?php echo esc_attr( $design['sa_question_radius'] ?? '10' ); ?>" min="0" max="30" style="margin-top:4px">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Form BG / Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_form_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sa_form_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_form_bg'] ?? '#ffffff' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_form_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sa_form_border" class="fms-input" value="<?php echo esc_attr( $design['sa_form_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Editor &amp; Publish Button</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Toolbar BG / Editor BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_toolbar_bg'] ?? '#f8fafc' ); ?>">
                        <input type="text" name="sa_toolbar_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_toolbar_bg'] ?? '#f8fafc' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_editor_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sa_editor_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_editor_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Editor Text / Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_editor_text'] ?? '#111827' ); ?>">
                        <input type="text" name="sa_editor_text" class="fms-input" value="<?php echo esc_attr( $design['sa_editor_text'] ?? '#111827' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_editor_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="sa_editor_border" class="fms-input" value="<?php echo esc_attr( $design['sa_editor_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Publish BG / Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_publish_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sa_publish_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_publish_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sa_publish_text" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Publish Button — Full Controls</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_publish_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="sa_publish_border" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sa_publish_border_w" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="sa_publish_radius" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_radius'] ?? '8' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_publish_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="sa_publish_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_publish_hover_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="sa_publish_hover_text" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_hover_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['sa_publish_hover_border'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="sa_publish_hover_border" class="fms-input" value="<?php echo esc_attr( $design['sa_publish_hover_border'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-staff-answer -->

        <!-- ═══════ AUTH PAGES ═══════ -->
        <div class="fms-design-section" id="fms-ds-auth">
        <div class="fms-section-group" id="fms-sec-auth">
            <div class="fms-section-group-header"><h2>Login / Register / Forgot Password</h2></div>
            <p class="fms-section-desc">Container, inputs, buttons, and links for authentication pages.</p>
        </div>

        <!-- Auth Pages: Page Wrapper -->
        <div class="fms-card">
            <h3 class="fms-card-title">Auth Pages: Page Wrapper</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">The outer container for Login, Register, and Forgot Password pages.</p>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['auth_wrap_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="auth_wrap_bg" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_bg'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['auth_wrap_border'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="auth_wrap_border" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_border'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_wrap_border_w" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_border_w'] ?? '0' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_wrap_radius" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_radius'] ?? '0' ); ?>" min="0" max="40">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Wrapper Padding</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Top <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_wrap_pad_t" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_pad_t'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Right <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_wrap_pad_r" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_pad_r'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Bottom <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_wrap_pad_b" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_pad_b'] ?? '24' ); ?>" min="0" max="80">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Left <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_wrap_pad_l" class="fms-input" value="<?php echo esc_attr( $design['auth_wrap_pad_l'] ?? '24' ); ?>" min="0" max="80">
                </div>
            </div>
        </div>

        <!-- Auth Pages: Form Card -->
        <div class="fms-card">
            <h3 class="fms-card-title">Auth Pages: Form Card</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">The inner card that contains the login/register/forgot password form.</p>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Card Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_card_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="auth_card_bg" class="fms-input" value="<?php echo esc_attr( $design['auth_card_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Card Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_card_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="auth_card_border" class="fms-input" value="<?php echo esc_attr( $design['auth_card_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_card_radius" class="fms-input" value="<?php echo esc_attr( $design['auth_card_radius'] ?? '12' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_card_padding" class="fms-input" value="<?php echo esc_attr( $design['auth_card_padding'] ?? '24' ); ?>" min="0" max="60">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <div class="fms-checkbox-wrap">
                        <input type="checkbox" name="auth_card_shadow" class="fms-checkbox" id="auth_card_shadow" <?php checked( ! empty( $design['auth_card_shadow'] ) ); ?>>
                        <label for="auth_card_shadow" class="fms-label" style="margin-bottom:0">Shadow</label>
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Text &amp; Labels</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Heading</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_heading_color'] ?? '#111827' ); ?>">
                        <input type="text" name="auth_heading_color" class="fms-input" value="<?php echo esc_attr( $design['auth_heading_color'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Subtitle</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_subtitle_color'] ?? '#6b7280' ); ?>">
                        <input type="text" name="auth_subtitle_color" class="fms-input" value="<?php echo esc_attr( $design['auth_subtitle_color'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Labels</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_label_color'] ?? '#374151' ); ?>">
                        <input type="text" name="auth_label_color" class="fms-input" value="<?php echo esc_attr( $design['auth_label_color'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Links</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_link_color'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="auth_link_color" class="fms-input" value="<?php echo esc_attr( $design['auth_link_color'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Auth Pages: Inputs & Button -->
        <div class="fms-card">
            <h3 class="fms-card-title">Login / Register / Forgot Password: Inputs &amp; Button</h3>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Input Fields — Default</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Input BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_input_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="auth_input_bg" class="fms-input" value="<?php echo esc_attr( $design['auth_input_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Input Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_input_text'] ?? '#111827' ); ?>">
                        <input type="text" name="auth_input_text" class="fms-input" value="<?php echo esc_attr( $design['auth_input_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Placeholder</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_input_placeholder'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="auth_input_placeholder" class="fms-input" value="<?php echo esc_attr( $design['auth_input_placeholder'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_input_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="auth_input_border" class="fms-input" value="<?php echo esc_attr( $design['auth_input_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Input Fields — Focus &amp; Shape</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Focus Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_input_focus'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="auth_input_focus" class="fms-input" value="<?php echo esc_attr( $design['auth_input_focus'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_input_border_w" class="fms-input" value="<?php echo esc_attr( $design['auth_input_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Focus Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_input_focus_w" class="fms-input" value="<?php echo esc_attr( $design['auth_input_focus_w'] ?? '2' ); ?>" min="1" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_input_radius" class="fms-input" value="<?php echo esc_attr( $design['auth_input_radius'] ?? '8' ); ?>" min="0" max="30">
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Link Hover</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_link_hover'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="auth_link_hover" class="fms-input" value="<?php echo esc_attr( $design['auth_link_hover'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Submit Button — Default</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_btn_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="auth_btn_bg" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_btn_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="auth_btn_text" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_btn_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="auth_btn_border" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_btn_border_w" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Submit Button — Hover</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="auth_btn_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_btn_hover_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="auth_btn_hover_text" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_hover_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['auth_btn_hover_border'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="auth_btn_hover_border" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_hover_border'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="auth_btn_radius" class="fms-input" value="<?php echo esc_attr( $design['auth_btn_radius'] ?? '8' ); ?>" min="0" max="30">
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-auth -->

        <!-- ═══════ MY QUESTIONS ═══════ -->
        <div class="fms-design-section" id="fms-ds-myq">
        <div class="fms-section-group" id="fms-sec-myq">
            <div class="fms-section-group-header"><h2>My Questions (User Dashboard)</h2></div>
            <p class="fms-section-desc">Page wrapper, desktop table, mobile cards, buttons, and pagination for user submissions.</p>
        </div>

        <!-- My Questions: Page Wrapper -->
        <div class="fms-card">
            <h3 class="fms-card-title">My Questions: Page Wrapper</h3>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['mq_wrap_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="mq_wrap_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_wrap_bg'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['mq_wrap_border_color'] ?? '' ) ?: '#e5e7eb' ); ?>">
                        <input type="text" name="mq_wrap_border_color" class="fms-input" value="<?php echo esc_attr( $design['mq_wrap_border_color'] ?? 'transparent' ); ?>" placeholder="transparent">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_wrap_border_w" class="fms-input" value="<?php echo esc_attr( $design['mq_wrap_border_w'] ?? '0' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_wrap_radius" class="fms-input" value="<?php echo esc_attr( $design['mq_wrap_radius'] ?? '0' ); ?>" min="0" max="40">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_wrap_padding" class="fms-input" value="<?php echo esc_attr( $design['mq_wrap_padding'] ?? '0' ); ?>" min="0" max="60" style="max-width:200px">
                </div>
            </div>
        </div>

        <!-- My Questions: Desktop Table -->
        <div class="fms-card">
            <h3 class="fms-card-title">My Questions: Desktop Table</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Table Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_tbl_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="mq_tbl_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_tbl_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="mq_tbl_border" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Header BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_tbl_head_bg'] ?? '#f8fafc' ); ?>">
                        <input type="text" name="mq_tbl_head_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_head_bg'] ?? '#f8fafc' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Header Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_tbl_head_text'] ?? '#374151' ); ?>">
                        <input type="text" name="mq_tbl_head_text" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_head_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Body Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_tbl_text'] ?? '#111827' ); ?>">
                        <input type="text" name="mq_tbl_text" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Alt Row BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_tbl_alt_bg'] ?? '#fafafa' ); ?>">
                        <input type="text" name="mq_tbl_alt_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_alt_bg'] ?? '#fafafa' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-2" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Table Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_tbl_radius" class="fms-input" value="<?php echo esc_attr( $design['mq_tbl_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
            </div>
        </div>

        <!-- My Questions: Mobile Cards -->
        <div class="fms-card">
            <h3 class="fms-card-title">My Questions: Mobile Cards</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">Card layout shown on screens ≤640px instead of the table.</p>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Card Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_card_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="mq_card_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_card_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Card Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_card_text'] ?? '#111827' ); ?>">
                        <input type="text" name="mq_card_text" class="fms-input" value="<?php echo esc_attr( $design['mq_card_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
            </div>
            <div class="fms-grid fms-grid-4" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Border Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_card_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="mq_card_border" class="fms-input" value="<?php echo esc_attr( $design['mq_card_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_card_radius" class="fms-input" value="<?php echo esc_attr( $design['mq_card_radius'] ?? '10' ); ?>" min="0" max="30">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Padding <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_card_padding" class="fms-input" value="<?php echo esc_attr( $design['mq_card_padding'] ?? '16' ); ?>" min="0" max="40">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_card_gap" class="fms-input" value="<?php echo esc_attr( $design['mq_card_gap'] ?? '12' ); ?>" min="0" max="30">
                </div>
            </div>
        </div>

        <!-- My Questions: Ask Button + Logout + Pagination -->
        <div class="fms-card">
            <h3 class="fms-card-title">My Questions: Buttons &amp; Pagination</h3>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Ask New Question Button</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">BG / Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_ask_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="mq_ask_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_ask_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_ask_hover_bg'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="mq_ask_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_ask_hover_bg'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text / Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_ask_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="mq_ask_text" class="fms-input" value="<?php echo esc_attr( $design['mq_ask_text'] ?? '#ffffff' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_ask_hover_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="mq_ask_hover_text" class="fms-input" value="<?php echo esc_attr( $design['mq_ask_hover_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border / Radius</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_ask_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="mq_ask_border" class="fms-input" value="<?php echo esc_attr( $design['mq_ask_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                    <input type="number" name="mq_ask_radius" class="fms-input" value="<?php echo esc_attr( $design['mq_ask_radius'] ?? '8' ); ?>" min="0" max="30" style="margin-top:4px">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Logout Button</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">BG / Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( ( $design['mq_logout_bg'] ?? '' ) ?: '#ffffff' ); ?>">
                        <input type="text" name="mq_logout_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_logout_bg'] ?? 'transparent' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_logout_hover_bg'] ?? '#f3f4f6' ); ?>">
                        <input type="text" name="mq_logout_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_logout_hover_bg'] ?? '#f3f4f6' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text / Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_logout_text'] ?? '#6b7280' ); ?>">
                        <input type="text" name="mq_logout_text" class="fms-input" value="<?php echo esc_attr( $design['mq_logout_text'] ?? '#6b7280' ); ?>">
                    </div>
                    <div class="fms-color-group" style="margin-top:4px">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_logout_hover_text'] ?? '#111827' ); ?>">
                        <input type="text" name="mq_logout_hover_text" class="fms-input" value="<?php echo esc_attr( $design['mq_logout_hover_text'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border / Radius</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_logout_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="mq_logout_border" class="fms-input" value="<?php echo esc_attr( $design['mq_logout_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                    <input type="number" name="mq_logout_radius" class="fms-input" value="<?php echo esc_attr( $design['mq_logout_radius'] ?? '6' ); ?>" min="0" max="30" style="margin-top:4px">
                </div>
            </div>

            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Pagination</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="mq_pg_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_text'] ?? '#374151' ); ?>">
                        <input type="text" name="mq_pg_text" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="mq_pg_border" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Hover State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Hover BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_hover_bg'] ?? '#f3f4f6' ); ?>">
                        <input type="text" name="mq_pg_hover_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_hover_bg'] ?? '#f3f4f6' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_hover_text'] ?? '#374151' ); ?>">
                        <input type="text" name="mq_pg_hover_text" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_hover_text'] ?? '#374151' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_hover_border'] ?? '#d1d5db' ); ?>">
                        <input type="text" name="mq_pg_hover_border" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_hover_border'] ?? '#d1d5db' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Active State</h4>
            <div class="fms-grid fms-grid-3">
                <div class="fms-field">
                    <label class="fms-label">Active BG</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_active_bg'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="mq_pg_active_bg" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_active_bg'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Text</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_active_text'] ?? '#ffffff' ); ?>">
                        <input type="text" name="mq_pg_active_text" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_active_text'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_active_border'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="mq_pg_active_border" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_active_border'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Shape</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_pg_radius" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_radius'] ?? '6' ); ?>" min="0" max="20">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_pg_gap" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_gap'] ?? '6' ); ?>" min="0" max="20">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Width <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_pg_border_w" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_border_w'] ?? '1' ); ?>" min="0" max="5">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Active Border W <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_pg_active_border_w" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_active_border_w'] ?? '2' ); ?>" min="0" max="5">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Ellipsis</h4>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_pg_ellipsis_color'] ?? '#9ca3af' ); ?>">
                        <input type="text" name="mq_pg_ellipsis_color" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_ellipsis_color'] ?? '#9ca3af' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_pg_ellipsis_size" class="fms-input" value="<?php echo esc_attr( $design['mq_pg_ellipsis_size'] ?? '20' ); ?>" min="12" max="32">
                </div>
            </div>
        </div>

        <!-- My Questions: Access Messages -->
        <div class="fms-card">
            <h3 class="fms-card-title">My Questions: Access Messages</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">Customise the messages shown when a user is not logged in.</p>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Logged-Out State</h4>
            <div class="fms-grid fms-grid-1">
                <div class="fms-field">
                    <label class="fms-label">Title</label>
                    <input type="text" name="mq_lo_title" class="fms-input" value="<?php echo esc_attr( $design['mq_lo_title'] ?? 'Login Required' ); ?>">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Message</label>
                    <textarea name="mq_lo_message" class="fms-input" rows="2" style="resize:vertical"><?php echo esc_textarea( $design['mq_lo_message'] ?? 'Please log in to view your questions and track your submissions.' ); ?></textarea>
                </div>
            </div>
        </div>

        <!-- My Questions: Empty State -->
        <div class="fms-card">
            <h3 class="fms-card-title">My Questions: Empty State</h3>
            <p style="font-size:12px;color:var(--fms-muted);margin:0 0 12px">Shown when the user has not submitted any questions yet. Customise the message and style below.</p>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:0 0 10px">Text Content</h4>
            <div class="fms-grid fms-grid-1">
                <div class="fms-field">
                    <label class="fms-label">Title</label>
                    <input type="text" name="mq_empty_title" class="fms-input" value="<?php echo esc_attr( $design['mq_empty_title'] ?? 'No questions yet' ); ?>">
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Message</label>
                    <textarea name="mq_empty_text" class="fms-input" rows="2" style="resize:vertical"><?php echo esc_textarea( $design['mq_empty_text'] ?? 'You haven\'t asked any questions yet. Once you submit a question, it will appear here so you can track its status.' ); ?></textarea>
                </div>
            </div>
            <div class="fms-grid fms-grid-1" style="margin-top:4px">
                <div class="fms-field">
                    <label class="fms-label">Button Label</label>
                    <input type="text" name="mq_empty_btn" class="fms-input" value="<?php echo esc_attr( $design['mq_empty_btn'] ?? 'Ask Your First Question' ); ?>" style="max-width:300px">
                </div>
            </div>
            <h4 style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--fms-muted);margin:16px 0 10px">Style</h4>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Title Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_empty_title_color'] ?? '#111827' ); ?>">
                        <input type="text" name="mq_empty_title_color" class="fms-input" value="<?php echo esc_attr( $design['mq_empty_title_color'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['mq_empty_text_color'] ?? '#6b7280' ); ?>">
                        <input type="text" name="mq_empty_text_color" class="fms-input" value="<?php echo esc_attr( $design['mq_empty_text_color'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Title Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_empty_title_size" class="fms-input" value="<?php echo esc_attr( $design['mq_empty_title_size'] ?? '18' ); ?>" min="14" max="28">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Text Size <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="mq_empty_text_size" class="fms-input" value="<?php echo esc_attr( $design['mq_empty_text_size'] ?? '14' ); ?>" min="12" max="20">
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-myq -->

        <!-- ======== ANALYTICS ======== -->
        <div class="fms-design-section" id="fms-ds-analytics">

        <!-- Analytics: Cards -->
        <div class="fms-card">
            <h3 class="fms-card-title">Analytics: Card Design</h3>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Card Background</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_card_bg'] ?? '#ffffff' ); ?>">
                        <input type="text" name="an_card_bg" class="fms-input" value="<?php echo esc_attr( $design['an_card_bg'] ?? '#ffffff' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Card Border</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_card_border'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="an_card_border" class="fms-input" value="<?php echo esc_attr( $design['an_card_border'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Border Radius <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="an_card_radius" class="fms-input" value="<?php echo esc_attr( $design['an_card_radius'] ?? '12' ); ?>" min="0" max="24">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Card Shadow</label>
                    <select name="an_card_shadow" class="fms-select">
                        <option value="1" <?php selected( $design['an_card_shadow'] ?? '1', '1' ); ?>>On</option>
                        <option value="0" <?php selected( $design['an_card_shadow'] ?? '1', '0' ); ?>>Off</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Analytics: Typography -->
        <div class="fms-card">
            <h3 class="fms-card-title">Analytics: Typography</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Text Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_text_color'] ?? '#111827' ); ?>">
                        <input type="text" name="an_text_color" class="fms-input" value="<?php echo esc_attr( $design['an_text_color'] ?? '#111827' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Label Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_label_color'] ?? '#6b7280' ); ?>">
                        <input type="text" name="an_label_color" class="fms-input" value="<?php echo esc_attr( $design['an_label_color'] ?? '#6b7280' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics: Accent & Status Colors -->
        <div class="fms-card">
            <h3 class="fms-card-title">Analytics: Accent & Status Colors</h3>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Primary Accent</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_accent'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="an_accent" class="fms-input" value="<?php echo esc_attr( $design['an_accent'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Success (Answered)</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_success'] ?? '#059669' ); ?>">
                        <input type="text" name="an_success" class="fms-input" value="<?php echo esc_attr( $design['an_success'] ?? '#059669' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Warning (Pending)</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_warning'] ?? '#b45309' ); ?>">
                        <input type="text" name="an_warning" class="fms-input" value="<?php echo esc_attr( $design['an_warning'] ?? '#b45309' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Danger</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_danger'] ?? '#dc2626' ); ?>">
                        <input type="text" name="an_danger" class="fms-input" value="<?php echo esc_attr( $design['an_danger'] ?? '#dc2626' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics: Chart Colors -->
        <div class="fms-card">
            <h3 class="fms-card-title">Analytics: Chart Colors</h3>
            <div class="fms-grid fms-grid-4">
                <div class="fms-field">
                    <label class="fms-label">Answered Bar</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_chart_answered'] ?? '#4a3c2f' ); ?>">
                        <input type="text" name="an_chart_answered" class="fms-input" value="<?php echo esc_attr( $design['an_chart_answered'] ?? '#4a3c2f' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Pending Bar</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_chart_pending'] ?? '#d4c8bb' ); ?>">
                        <input type="text" name="an_chart_pending" class="fms-input" value="<?php echo esc_attr( $design['an_chart_pending'] ?? '#d4c8bb' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Hover Color</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_chart_hover'] ?? '#3a2e23' ); ?>">
                        <input type="text" name="an_chart_hover" class="fms-input" value="<?php echo esc_attr( $design['an_chart_hover'] ?? '#3a2e23' ); ?>">
                    </div>
                </div>
                <div class="fms-field">
                    <label class="fms-label">Grid Lines</label>
                    <div class="fms-color-group">
                        <input type="color" class="fms-color-input" value="<?php echo esc_attr( $design['an_chart_grid'] ?? '#e5e7eb' ); ?>">
                        <input type="text" name="an_chart_grid" class="fms-input" value="<?php echo esc_attr( $design['an_chart_grid'] ?? '#e5e7eb' ); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics: Spacing -->
        <div class="fms-card">
            <h3 class="fms-card-title">Analytics: Spacing</h3>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Section Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="an_section_gap" class="fms-input" value="<?php echo esc_attr( $design['an_section_gap'] ?? '28' ); ?>" min="8" max="60">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Card Gap <span class="fms-label-hint">(px)</span></label>
                    <input type="number" name="an_card_gap" class="fms-input" value="<?php echo esc_attr( $design['an_card_gap'] ?? '14' ); ?>" min="4" max="32">
                </div>
            </div>
        </div>

        </div><!-- /fms-ds-analytics -->

        <div class="fms-button-group">
            <button type="submit" name="fms_save_design" class="fms-button fms-button-primary">Save Design Settings</button>
        </div>
    </form>

    <!-- TYPOGRAPHY MAINTENANCE -->
    <form method="post">
        <?php wp_nonce_field( 'fms_fonts_nonce' ); ?>
        <div class="fms-card">
            <h3 class="fms-card-title">Typography Maintenance</h3>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 12px">Answer fonts (Arabic &amp; Urdu) are bundled with the plugin — no upload needed. Use this only to force a refresh of the multilingual detection cache.</p>
            <button type="submit" name="fms_clear_typo_cache" class="fms-button">Clear Typography Cache</button>
            <p style="font-size:11px;color:var(--fms-muted);margin:8px 0 0">Re-runs language detection on all existing fatwas on their next view. The cache also refreshes automatically whenever an answer is edited.</p>
        </div>
    </form>
    <?php endif; ?>

</div>
</div>
