<?php
/**
 * Admin Page for CB Popup Plugin
 *
 * @package cbp-popup
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
    <h1>CB Popup Settings</h1>
    
    <form method="post" action="">
        <?php wp_nonce_field( 'cb_popup_settings' ); ?>
        
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="cb_popup_enabled">Enable Popup</label>
                </th>
                <td>
                    <input type="checkbox" id="cb_popup_enabled" name="cb_popup_enabled" value="1" <?php checked( $popup_enabled, true ); ?> />
                    <label for="cb_popup_enabled">Show popup on homepage</label>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="cb_popup_title">Popup Title</label>
                </th>
                <td>
                    <input type="text" id="cb_popup_title" name="cb_popup_title" value="<?php echo esc_attr( $popup_title ); ?>" class="regular-text" />
                    <p class="description">Enter the title for your popup</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="cb_popup_content">Popup Content</label>
                </th>
                <td>
                    <?php
                    wp_editor(
						$popup_content,
						'cb_popup_content',
						array(
							'textarea_name' => 'cb_popup_content',
							'media_buttons' => true,
							'textarea_rows' => 10,
							'teeny'         => false,
						)
					);
                    ?>
                    <p class="description">Enter the content for your popup. You can use HTML and WordPress shortcodes.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="cb_popup_use_cookies">Remember Dismissal</label>
                </th>
                <td>
                    <input type="checkbox" id="cb_popup_use_cookies" name="cb_popup_use_cookies" value="1" <?php checked( $popup_use_cookies, true ); ?> />
                    <label for="cb_popup_use_cookies">Remember when users dismiss the popup</label>
                    <p class="description">If enabled, dismissed popups won't show again for the specified duration. If disabled, popup shows on every page load.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="cb_popup_cookie_duration">Cookie Duration</label>
                </th>
                <td>
                    <input type="number" id="cb_popup_cookie_duration" name="cb_popup_cookie_duration" value="<?php echo esc_attr( $popup_cookie_duration ); ?>" min="1" max="8760" class="small-text" />
                    <select name="cb_popup_cookie_unit">
                        <option value="hours" <?php selected( $popup_cookie_unit, 'hours' ); ?>>Hours</option>
                        <option value="days" <?php selected( $popup_cookie_unit, 'days' ); ?>>Days</option>
                    </select>
                    <p class="description">How long to remember that a user dismissed the popup. Only applies if "Remember Dismissal" is enabled.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="cb_popup_width">Modal Width</label>
                </th>
                <td>
                    <select name="cb_popup_width" id="cb_popup_width">
                        <option value="constrained" <?php selected( $popup_width, 'constrained' ); ?>>Constrained (500px max)</option>
                        <option value="full" <?php selected( $popup_width, 'full' ); ?>>Full Width</option>
                    </select>
                    <p class="description">Choose whether the modal should be constrained to a maximum width or take up the full available width.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="cb_popup_show_title">Show Title</label>
                </th>
                <td>
                    <input type="checkbox" id="cb_popup_show_title" name="cb_popup_show_title" value="1" <?php checked( $popup_show_title, 1 ); ?> />
                    <label for="cb_popup_show_title">Display the popup title</label>
                    <p class="description">If unchecked, only the content will be shown without the title bar.</p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
    
    <hr>
    
    <h2>Reset Popup Dismissal</h2>
    <p>If you want to test the popup or reset it for all users, you can clear the dismissal cookies.</p>
    <button type="button" id="reset-popup" class="button">Reset Popup for All Users</button>
    
    <script>
    jQuery(document).ready(function($) {
        $('#reset-popup').on('click', function() {
            if (confirm('This will make the popup appear again for all users who have previously dismissed it. Continue?')) {
                // This is a simple client-side reset - in a production environment, 
                // you might want to implement a server-side solution
                document.cookie = 'cb_popup_dismissed=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                alert('Popup dismissal has been reset locally. Note: This only affects your browser.');
            }
        });
    });
    </script>
</div>