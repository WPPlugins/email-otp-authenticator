<?php
 /*
 * Plugin Name: Email OTP Authenticator
 * Plugin URI: https://eotpa.cs7.in/
 *Update URI: https://wordpress.org/plugins/email-otp-authenticator/
 * Description: Login, Register, 2FA OR Serve facilities to users WITHOUT Login, even WITHOUT Account with an OTP only. It is FAST, FRIENDLY, SMART, SMOOTH & SECURED.
 * Tested up to: 6.8
 * Version: 6.2.4
 * Author: cs7.in
 * Author URI: https://profiles.wordpress.org/ilvchandan/
 * Text Domain: email-otp-authenticator
 * Domain Path: /languages
 * WC requires at least: 6.6.0
 * WC tested up to: 9.9
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 
 * @package email-otp-authenticator
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
$classfile = 'emailotpauthn-class.php';
if( !class_exists( 'emailotpauthn' ) ) {
	
    class emailotpauthn   {
        /**
         * Construct the plugin object
         */
        public function __construct()  {
			// Installation and uninstallation hooks
			register_activation_hook(__FILE__, array(&$this, 'emailotpauthn_activate'));
			register_deactivation_hook(__FILE__, array(&$this, 'emailotpauthn_deactivate'));
			//backend hooks action
			add_filter("plugin_action_links_".plugin_basename(__FILE__), array(&$this,'emailotpauthn_settings_link'));
			
			add_filter("manage_nav-menus_columns", array(&$this, "emailotpauthn_screen_options"), 20);
			add_action('wp_nav_menu_item_custom_fields', array(&$this, 'emailotpauthn_add_fields_to_menu_item'), 10, 4 );
			add_action('wp_update_nav_menu_item', array(&$this, 'emailotpauthn_save_custom_fields'), 10, 3 );
			add_filter('nav_menu_link_attributes', array(&$this, 'emailotpauthn_add_data_attribute_to_menu_items'), 10, 3 );
			
			add_action('admin_init', array(&$this, 'emailotpauthn_admin_init'));
			add_action('admin_menu', array(&$this, 'emailotpauthn_add_menu'));
			//add_action('admin_bar_menu', array(&$this,'toolbar_link_to_emailotpauthn'), 999 );
			add_action('wp_ajax_mk_eotpa_close_eotpa_help', array($this, 'mk_eotpa_close_eotpa_help')); //Rating-Request
			add_action("wp_ajax_emailotpauthntpaction", [ &$this, "emailotpauthn_testpage_action", ] ); // for logged-in users only.
		} // END public function __construct
		/**
		 * hook to add link under adminmenu bar
		 */
		public function emailotpauthn_testpage_action()
		{
			if (wp_doing_ajax()) { check_ajax_referer("emailotpauthn_filed_once_tpval", "emailotpauthntpsecurity"); } // First check the nonce, if it fails the function will break*emailotpauthntpaction&
			$eotpa_generate = sanitize_text_field($_POST["generate"]);
			if(!isset($eotpa_generate)) $eotpa_generate = 0;
			if(empty($eotpa_generate)) $eotpa_generate = 0;
			$eotpa_testpage_generated = false;
			if($eotpa_generate == 1){
				$eotpa_testpage_path = "";
				$eotpa_testpage_slug = EMAILOTPAUTHN_TESTPAGE_SLUG;
				$eotpa_testpage = get_page_by_path( $eotpa_testpage_slug );
				if(isset($eotpa_testpage) && !empty($eotpa_testpage)){
					$eotpa_testpage_id = $eotpa_testpage->ID;
					$eotpa_testpage_path = get_permalink($eotpa_testpage_id);
					if(!isset($eotpa_testpage_path) || empty($eotpa_testpage_path)){
						$eotpa_testpage_path = "";
					} else {
						$eotpa_testpage_generated = true;
					}
				} else {
					$eotpa_post_content = '<div style="width:700px;"><h2 style="text-align: center;">'.esc_html__("WELCOME","email-otp-authenticator").'</h2><p style="text-align:center;font-weight:bold;font-size:1.2em;">'.esc_html__("Email OTP Authenticator","email-otp-authenticator").'<br><span style="font-size:1.5em;">'.esc_html__("Test Page","email-otp-authenticator").'</span></p><p style="margin-top:30px;"><strong>'.sprintf( esc_html__("Click on %1\$sThis Link%2\$s to open the OTP popup.","email-otp-authenticator"),'[email_otp_authn title="','"]').'</strong><br>'.esc_html__("This OTP popup is generated using the shortcode:","email-otp-authenticator").'<br><code>&#x5b;email_otp_authn title="'.esc_html__("This Link","email-otp-authenticator").'"&#x5d;</code></p><p style="margin-top:40px;"><strong>'.esc_html__("Below is the inline OTP form,","email-otp-authenticator").'</strong><br>'.esc_html__("This inline OTP form is generated using the shortcode:","email-otp-authenticator").'<br><code>&#x5b;email_otp_authn type="inline"&#x5d;</code></p><p>[email_otp_authn type="inline"]</p><p style="margin-top:60px;margin-bottom:60px;">'.sprintf( esc_html__("Log in as an admin to access the %1\$sLayout tab%2\$s to customize the template. And, visit the %1\$sIntegration page%2\$s for step-by-step instructions on using the menu or shortcode.","email-otp-authenticator"),'<strong>','</strong>').'</p><p style="text-align:center;font-weight:bold;font-size:1.5em;">'.esc_html__("Thank you for choosing this advanced plugin.","email-otp-authenticator").'</p></div>';
					$eotpa_testpage_id = wp_insert_post(
						array(
						'comment_status' => 'close',
						'ping_status'    => 'close',
						'post_author'    => 1,
						'post_title'     => ucwords("EOTPA Test Page"),
						'post_name'      => EMAILOTPAUTHN_TESTPAGE_SLUG,
						'post_status'    => 'publish',
						'post_content'   => $eotpa_post_content,
						'post_type'      => 'page',
						'post_parent'    => 0,
						)
					);
					if(is_wp_error($eotpa_testpage_id)) $eotpa_testpage_id = 0;
					if($eotpa_testpage_id > 0){
						$eotpa_testpage_path = get_permalink($eotpa_testpage_id);
						if(!isset($eotpa_testpage_path) || empty($eotpa_testpage_path)){
							$eotpa_testpage_path = "";
						} else {
							$eotpa_testpage_generated = true;
						}
					}
				}
			}
			if($eotpa_testpage_generated){
				$responsstr = json_encode([ "status" => 1, "pageid" => $eotpa_testpage_id, "pagelink" => $eotpa_testpage_path, "response" => "Successfully generated the test page.", ]);
			} else {
				$responsstr = json_encode([ "status" => 0, "pageid" => 0, "pagelink" => "", "response" => "Unable to generate the test page.", ]);
			}
			echo $responsstr;
			wp_die();
		}
		public function toolbar_link_to_emailotpauthn( $wp_admin_bar ) {
			
			$user = wp_get_current_user();
			if ( !is_admin() ) return;
			
			$args = array(
				'id'    => 'emailotpauthn_menu_bar',
				'title' => 'Email OTP Authn',
				'href'  => admin_url('options-general.php?page=email-otp-authenticator'),
				'meta'  => array( 'class' => 'emailotpauthn-toolbar-page' )
			);
			$wp_admin_bar->add_node( $args );
			//second lavel
			$wp_admin_bar->add_node( array(
				'id'    => 'emailotpauthn-second-sub-item',
				'parent' => 'emailotpauthn_menu_bar',
				'title' => 'Settings',
				'href'  => admin_url('options-general.php?page=email-otp-authenticator'),
				'meta'  => array(
					'title' => esc_html__("Settings","email-otp-authenticator"),
					'target' => '_self',
					'class' => 'emailotpauthn_menu_item_class'
				),
			));
		}
		function emailotpauthn_screen_options($args) {
			$fields = array('data_attribute' => "Data Attributes");
			$args = array_merge( $args, $fields );
			return $args;
		}
		function emailotpauthn_add_fields_to_menu_item( $item_id, $item, $depth, $args ) {
			$data_attribute_value = get_post_meta( $item_id, '_menu_item_data_attribute', true );
			?>
			<div class="field-data_attribute description-wide">
			<label for="edit-menu-item-data-attribute-<?php echo esc_attr( $item_id ); ?>">
			<?php esc_html_e( 'Data Attributes', 'email-otp-authenticator' ); ?>
			<br />
			<input type="text" id="edit-menu-item-data-attribute-<?php echo esc_attr( $item_id ); ?>"
			class="widefat edit-menu-item-data-attribute"
			name="menu-item-data-attribute[<?php echo esc_attr( $item_id ); ?>]"
			value="<?php echo esc_attr( $data_attribute_value ); ?>" />
			<p class="description">Enter custom data attribute(s) in the format :<br>"data-attribute1=value1&data-attribute2=value2".<br>Separate multiple attributes with an ampersand (&).</p>
			</label>
			</div>
			<?php
		}
		function emailotpauthn_save_custom_fields( $menu_id, $menu_item_db_id, $menu_item_args ) {
			if ( isset( $_POST['menu-item-data-attribute'][ $menu_item_db_id ] ) ) {
				$data_attribute_value = sanitize_text_field( $_POST['menu-item-data-attribute'][ $menu_item_db_id ] );
				update_post_meta( $menu_item_db_id, '_menu_item_data_attribute', $data_attribute_value );
			}
		}
		function emailotpauthn_add_data_attribute_to_menu_items( $atts, $item, $args = null ) {
			$custom_data_attribute = get_post_meta( $item->ID, '_menu_item_data_attribute', true );
			if ( ! empty( $custom_data_attribute ) ) {
				parse_str( $custom_data_attribute, $custom_atts );
				$atts = array_merge( $atts, $custom_atts );
			}
			return $atts;
		}
		/**
		 * hook into WP's admin_init action hook
		 */
		public function emailotpauthn_admin_init()
		{
			// Set up the settings for this plugin
			$this->emailotpauthn_init_settings();
			// Possibly do additional admin_init tasks
			global $wp_filter;
			if (isset($wp_filter['admin_notices'])) {
				unset($wp_filter['admin_notices']);
			}
			$licensekey = get_option('emailotpauthn_licensekey',"Not_Required");
			$websiteurl = get_site_url();
			$plugin_data = get_plugin_data( __FILE__ );
			define('EMAILOTPAUTHN_PLUGIN_DIR', dirname(__FILE__));
			define('EMAILOTPAUTHN_PLUGIN_NAME', $plugin_data['Name']);
			define('EMAILOTPAUTHN_PLUGIN_VERSION', $plugin_data['Version']);
			define('EMAILOTPAUTHN_PLUGIN_SITEURL', $websiteurl);
			define('EMAILOTPAUTHN_PLUGIN_LICENSE', $licensekey);
			define('EMAILOTPAUTHN_PLUGIN_SLUG', $plugin_data['TextDomain']);
			define('EMAILOTPAUTHN_PLUGIN_UPDATEURI', $plugin_data['UpdateURI']);
			define('EMAILOTPAUTHN_PLUGIN_BASENAME', plugin_basename( __FILE__ ));
			define('EMAILOTPAUTHN_TESTPAGE_SLUG', "testpage-email-otp-authenticator");
			if(strcasecmp($licensekey,"Not_Required")!=0){
				require(sprintf("%s/lib/copytype.php", EMAILOTPAUTHN_PLUGIN_DIR));
				if($isProCopy) {
					require_once(sprintf("%s/lib/wp_autoupdate.php", EMAILOTPAUTHN_PLUGIN_DIR));
					$plugin_remote_path = EMAILOTPAUTHN_PLUGIN_UPDATEURI;
					if(substr($plugin_remote_path,-1) !== '/') $plugin_remote_path.= '/';
					$plugin_remote_path = $plugin_remote_path . 'update.php';
					new WP_AutoUpdate ( EMAILOTPAUTHN_PLUGIN_VERSION, $plugin_remote_path, EMAILOTPAUTHN_PLUGIN_BASENAME, EMAILOTPAUTHN_PLUGIN_SITEURL, EMAILOTPAUTHN_PLUGIN_LICENSE );
				}
			}
		} // END public static function activate
		/**
		 * Initialize some custom settings
		 */
		public function emailotpauthn_init_settings()
		{
			// register the settings for this plugin
			// You cannot make this copy as PRO/PRIME by modifying the value of this variable.
			include(sprintf("%s/lib/copytype.php", dirname(__FILE__)));
            // if($isProCopy) add_filter('site_transient_update_plugins', function ($value) { unset($value->response[ plugin_basename(__FILE__) ]);return $value; });
			register_setting('emailotpauthn', 'emailotpauthn_enable');
			register_setting('emailotpauthn', 'emailotpauthn_extremedemo');
			register_setting('emailotpauthn', 'emailotpauthn_hedrxtstyle');
			register_setting('emailotpauthn', 'emailotpauthn_headercolor');
			register_setting('emailotpauthn', 'emailotpauthn_inptxtstyle');
			register_setting('emailotpauthn', 'emailotpauthn_inptbxcolor');
			register_setting('emailotpauthn', 'emailotpauthn_butnxtstyle');
			register_setting('emailotpauthn', 'emailotpauthn_buttoncolor');
			register_setting('emailotpauthn', 'emailotpauthn_bodyxtstyle');
			register_setting('emailotpauthn', 'emailotpauthn_bodybgcolor');
			register_setting('emailotpauthn', 'emailotpauthn_poppbgcolor');
			register_setting('emailotpauthn', 'emailotpauthn_poppboxblur');
			register_setting('emailotpauthn', 'emailotpauthn_popupbgblur');
			register_setting('emailotpauthn', 'emailotpauthn_frmbrdrwdth');
			register_setting('emailotpauthn', 'emailotpauthn_frmbrdrcolr');
			register_setting('emailotpauthn', 'emailotpauthn_settingsdetls');
			register_setting('emailotpauthn', 'emailotpauthn_formnoticentxt');
			register_setting('emailotpauthn', 'emailotpauthn_logination');
			register_setting('emailotpauthn', 'emailotpauthn_redirectaftrlogin');
			register_setting('emailotpauthn', 'emailotpauthn_redirect_url');
			register_setting('emailotpauthn', 'emailotpauthn_rtryatmptlimit');
			register_setting('emailotpauthn', 'emailotpauthn_licensekey');
			register_setting('emailotpauthn', 'emailotpauthn_isactvfrmmail');
			register_setting('emailotpauthn', 'emailotpauthn_sendfromemail');
			register_setting('emailotpauthn', 'emailotpauthn_sendfromcmail');
			register_setting('emailotpauthn', 'emailotpauthn_emailsettings');
			register_setting('emailotpauthn', 'emailotpauthn_isaddonfilplcd');
			register_setting('emailotpauthn', 'emailotpauthn_gnrtprocesslog');
			register_setting('emailotpauthn', 'emailotpauthn_resetdefaults');

			if($isProCopy) {
				register_setting('emailotpauthn', 'emailotpauthn_firelimit'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_duralimit'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_validfor'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_authentication'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_askuseremail'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_wrongotplogout'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_redirect_out'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_mmbrvrfynrdrct'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_mmbrvrfrdcturl'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_mmbristokenkey'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_customization'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_email_subject'); //Pro
				register_setting('emailotpauthn', 'emailotpauthn_email_body'); //Pro
			}

			if($isPrimeCopy) {
				register_setting('emailotpauthn', 'emailotpauthn_redirectfor2fa'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_redirect2faurl'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_the2fatoadmins'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_generateotplog'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_otplogedpostid'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrauthnticn'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_regtrdusername'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrdefltrole'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrshowterms'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrtermouurl'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrthnlogdin'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrthnredrct'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_rgstrredrcturl'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_guestauthnticn'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_gustvrfynrdrct'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_gustvrfrdcturl'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_gustofrdcturls'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_gustistokenkey'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_isblockemails'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_blockedemails'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_isallowemails'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_allowedemails'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_isblockmailid'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_blockedmailid'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_cleanaftrdays'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_isontokenaddon'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_gustrjtrdcturl'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_excldlogdinusr'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_mmbrrjtrdcturl'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_mmbrofrdcturls'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_excldlogdinmbr'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_tokenvlidfrgst'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_tokenvlidfrmbr'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_is_externalcss'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_addexternalcss'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_useexternalcss'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_dfltextrnalcss'); //Prime
				register_setting('emailotpauthn', 'emailotpauthn_mdfdextrnalcss'); //Prime
			}

			register_setting('emailotpauthn', 'emailotpauthn_message');
		} // END public function emailotpauthn_init_settings()
		/**
		 * add a menu
		 */     
		public function emailotpauthn_add_menu()
		{
            add_menu_page(__('Email OTP Authenticator', 'email-otp-authenticator'), __('Email OTP Router', 'email-otp-authenticator'), 'manage_options', 'email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'), plugins_url('webicon.svg', __FILE__));
            add_submenu_page('email-otp-authenticator', __('Email OTP Authenticator', 'email-otp-authenticator'), __('Settings', 'email-otp-authenticator'), 'administrator', 'email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'),0);
			add_submenu_page('email-otp-authenticator', __('Integrate Email OTP Authenticator', 'email-otp-authenticator'), __('Integration', 'email-otp-authenticator'), 'administrator', 'integrate-email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'),1);
			add_submenu_page('email-otp-authenticator', __('Log Email OTP Authenticator', 'email-otp-authenticator'), __('Activity Log', 'email-otp-authenticator'), 'administrator','log-email-otp-authenticator', array(&$this, 'log_email_otp_authn'),2);
			add_submenu_page('email-otp-authenticator', __('Snippets of Email OTP Authenticator', 'email-otp-authenticator'), __('Add Snippet', 'email-otp-authenticator'), 'administrator', 'snippets-email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'),3);
			add_submenu_page('email-otp-authenticator', __('Switch Email OTP Authenticator', 'email-otp-authenticator'), __('Switch Plugin', 'email-otp-authenticator'), 'administrator','switch-email-otp-authenticator', array(&$this, 'switch_email_otp_authn'),4);
			add_submenu_page('email-otp-authenticator', __('Setup Email OTP Authenticator', 'email-otp-authenticator'), __('Set-up Wizard', 'email-otp-authenticator'), 'administrator', 'setupwizard-email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'),5);
			add_submenu_page('email-otp-authenticator', __('Upgrade Email OTP Authenticator', 'email-otp-authenticator'), __('<button onclick="window.open(\'https://eotpa.cs7.in/\', \'_blank\').focus();return false;" style="all:unset;text-decoration:none;color:#00ddff;">Official Website</button>', 'email-otp-authenticator'), 'administrator', '#');
			
			//add_options_page('Email OTP Authn Settings', 'Email OTP Authn', 'manage_options', 'email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'));
			//add_menu_page('Upgrage Email OTP Authn', 'Upgrage', 'administrator','upgrade-email-otp-authenticator', array(&$this, 'upgrade_email_otp_authn'));
			//remove_menu_page('upgrade-email-otp-authenticator');
			// Register the pages with a slug.
			// Remove the menus after slug registration.
			//remove_menu_page('switch-email-otp-authenticator');
			//remove_menu_page('log-email-otp-authenticator');
		} // END public function add_menu()

		/**
		 * Menu Callback
		 */     
		public function switch_email_otp_authn()
		{
			if(!current_user_can('manage_options'))
			{
				wp_die(esc_html__("You do not have sufficient permissions to access this page.","email-otp-authenticator"));
			}

			// Render the Switch template
			include(sprintf("%s/switch.php", dirname(__FILE__)));
			//http://localhost/wp/wp-admin/admin.php?page=switch-email-otp-authenticator
		} // END public function switch_email_otp_authn()

		/**
		 * Menu Callback
		 */     
		public function log_email_otp_authn()
		{
			if(!current_user_can('manage_options'))
			{
				wp_die(esc_html__("You do not have sufficient permissions to access this page.","email-otp-authenticator"));
			}

			// Render the LogBook template
			include(sprintf("%s/lib/logbook.php", dirname(__FILE__)));
			//http://localhost/wp/wp-admin/admin.php?page=switch-email-otp-authenticator
		} // END public function log_email_otp_authn()

		/**
		 * Menu Callback
		 */     
		public function upgrade_email_otp_authn()
		{
			if(!current_user_can('manage_options'))
			{
				wp_die(esc_html__("You do not have sufficient permissions to access this page.","email-otp-authenticator"));
			}

			$URL="https://eotpa.cs7.in";
			echo "<script type='text/javascript'>window.open('{$URL}', '_blank');</script>";
			echo '<META HTTP-EQUIV="refresh" content="5"; URL=javascript:window.open("{$URL}","_parent")>';
		} // END public function upgrade_email_otp_authn()

		public function emailotpauthn_settings_page()
		{
			if(!current_user_can('manage_options'))
			{
				wp_die(esc_html__("You do not have sufficient permissions to access this page.","email-otp-authenticator"));
			}

			// Render the settings template
			include(sprintf("%s/lib/settings.php", dirname(__FILE__)));
			//include(sprintf("%s/css/admin.css", dirname(__FILE__)));
			/* // This section of code is used to tabs in settings page of this plugin.
			// Style Files
			wp_register_style( 'emailotpauthn_admin_style', plugins_url( 'css/emailotpauthn-admin.css',__FILE__ ) );
			wp_enqueue_style( 'emailotpauthn_admin_style' );
			// JS files
			wp_register_script('emailotpauthn_admin_script', plugins_url('/js/emailotpauthn-admin.js',__FILE__ ), array('jquery'));
            wp_enqueue_script('emailotpauthn_admin_script');
			//*/
		} // END public function plugin_settings_page()
        /**
         * Activate the plugin
         */
        public function emailotpauthn_activate()
        {
            // Do nothing
        } // END public static function activate
    
        /**
         * Deactivate the plugin
         */     
        public function emailotpauthn_deactivate()
        {
            // Do nothing
        } // END public static function deactivate
        // Add the settings link to the plugins page
		public function emailotpauthn_settings_link($links)
		{ 
			$settings_link = '<a href="admin.php?page=email-otp-authenticator">Settings</a>'; 
			array_unshift($links, $settings_link); 
			return $links; 
		}

		/* //Rating-Request
         Load Help Desk //Rating-Request
        */ //Rating-Request
        public function load_help_desk()
        {
			//delete_option('mk_eotpa_close_eotpa_help_c_eotpa', 'done'); //Rating-Request
			//do_action( 'delete_option', 'mk_eotpa_close_eotpa_help_c_eotpa' ); //Rating-Request
			
            $mkcontent = ''; //Rating-Request
            $mkcontent .= '<div class="weotpars"><div class="l_weotpars"></div><div class="r_weotpars">'; //Rating-Request
            $mkcontent .= '<a class="close_eotpa_help eotpa_close_btn" href="javascript:void(0)" data-ct="rate_later" title="close">X</a><h3 style="margin:0 0;">Email OTP Authenticator</h3><p><big><b>Kindly give a Nice Review to appreciate my efforts.</b></big> I love and care about you. I am putting maximum efforts to provide you the best functionalities. It would be highly appreciable if you could spend a couple of seconds to give a Nice Review to the plugin to appreciate my efforts. So I can work hard to provide new features regularly :)</p><a class="close_eotpa_help eotpa_close_btn_1" href="javascript:void(0)" data-ct="rate_later" title="Remind me later">Later</a> <a class="close_eotpa_help eotpa_close_btn_2" href="https://wordpress.org/support/plugin/email-otp-authenticator/reviews/?filter=5" data-ct="rate_now" title="Rate me now" target="_blank">Rate Me</a> <a class="close_eotpa_help eotpa_close_btn_3" href="javascript:void(0)" data-ct="rate_never" title="Not interested">Never</a>'; //Rating-Request
            $mkcontent .= '</div></div>'; //Rating-Request
            if (false === ($mk_eotpa_close_eotpa_help_c_eotpa = get_option('mk_eotpa_close_eotpa_help_c_eotpa'))) { //Rating-Request
                echo apply_filters('the_content', $mkcontent); //Rating-Request
            } //Rating-Request
        }
        /* //Rating-Request
         Close Help //Rating-Request
        */ //Rating-Request
        public function mk_eotpa_close_eotpa_help() //Rating-Request
        { //Rating-Request
            $what_to_do = sanitize_text_field($_POST['what_to_do']); //Rating-Request
            $expire_time = 15; //Rating-Request
            if ($what_to_do == 'rate_now' || $what_to_do == 'rate_never') { //Rating-Request
                $expire_time = 365; //Rating-Request
            } elseif ($what_to_do == 'rate_later') { //Rating-Request
                $expire_time = 15; //Rating-Request
            } //Rating-Request
            if (false === ($mk_eotpa_close_eotpa_help_c_eotpa = get_option('mk_eotpa_close_eotpa_help_c_eotpa'))) { //Rating-Request
                $set = update_option('mk_eotpa_close_eotpa_help_c_eotpa', 'done'); //Rating-Request
                if ($set) { //Rating-Request
                    echo 'ok'; //Rating-Request
                } else { //Rating-Request
                    echo 'oh'; //Rating-Request
                } //Rating-Request
            } else { //Rating-Request
                echo 'ac'; //Rating-Request
            } //Rating-Request
            die; //Rating-Request
        } //Rating-Request
        /* //Rating-Request
         Loading Custom Assets //Rating-Request
        */ //Rating-Request
        public function load_custom_assets()
        {
            $emailotpauthnhdcss ='.weotpars{width:100%;background:#f5f5f5;border:1px solid #cdcdcd;border-left:4px solid #0073aa;display:none;overflow:auto}.weotpars .l_weotpars{width:200px;float:left}.weotpars .l_weotpars img{float:left;padding:10px}.weotpars .r_weotpars{float:left;padding:15px 10px}.close_eotpa_help{text-decoration:none;border-radius:4px;padding:5px 15px;color:#fff;font-size:16px;margin:10px}.close_eotpa_help:hover{color:#fff!important}.close_eotpa_help.eotpa_close_btn{float:right;cursor:pointer;text-decoration:none;background:#e00e0e;border-radius:100%;padding:0 6px;display:block;color:#fff;font-size:10px;margin:0}.close_eotpa_help.eotpa_close_btn_1{background:#fbc21c;border-bottom:3px solid #b18400;margin-right:0;margin-left:0}.close_eotpa_help.eotpa_close_btn_2{background:#239200;border-bottom:3px solid #155600;margin-right:0}.close_eotpa_help.eotpa_close_btn_3{background:#ff1105;border-bottom:3px solid #b30900}'; //Rating-Request
			wp_register_style("emailotpauthn-inlinehdcss", ""); //Rating-Request
            wp_enqueue_style("emailotpauthn-inlinehdcss"); //Rating-Request
            wp_add_inline_style("emailotpauthn-inlinehdcss", $emailotpauthnhdcss); //Rating-Request

			$emailotpauthnhdscript = 'jQuery(window).on("load",function(e){jQuery(".weotpars").delay(1e4).slideDown("slow")}),jQuery(document).ready(function(){jQuery(".close_eotpa_help").on("click",function(e){var o=jQuery(this).data("ct");jQuery.ajax({type:"post",url:ajaxurl,data:{action:"mk_eotpa_close_eotpa_help",what_to_do:o},success:function(e){jQuery(".weotpars").slideUp("slow")}})})})'; //Rating-Request
			wp_register_script( "emailotpauthn-inlinehdscript", "" ); //Rating-Request
			wp_enqueue_script( "emailotpauthn-inlinehdscript" ); //Rating-Request
            wp_add_inline_script("emailotpauthn-inlinehdscript", $emailotpauthnhdscript); //Rating-Request
		}
		//*/ //Rating-Request
    } // END class wp_optimize_site
} // END if(!class_exists('emailotpauthn'))
//removeinextremestart (this function is used to activate the addon+prime service, and not required in the top licensed copy)
function emailotpauthn_extremedemo_setup($getclassfile){
	$setclassfile = $getclassfile;
	$classdirnem = dirname(__FILE__);
	$extremedemo = get_option('emailotpauthn_extremedemo',0);
	$copytype_pre = sprintf("%s/lib/copytype_pre.php", $classdirnem);
	if($extremedemo){
		$setclassfile = 'emailotpauthn-class-extreme_demo.php';
		$classfilepath = sprintf("%s/lib/%s", $classdirnem, $setclassfile);
		$classfileexist = file_exists($classfilepath);
		classfilerecheck:
		if($classfileexist){
			$classfilesize = filesize($classfilepath);
			if ( $classfilesize < 256 ) {
				unlink($classfilepath);
				$classfileexist = false;
				goto classfilerecheck;
			}
			if ( $classfilesize < 16000 ) {
				$setclassfile = 'emailotpauthn-class.php';
				$extremedemo = 0;
				update_option("emailotpauthn_extremedemo", $extremedemo);
				update_option("emailotpauthn_isaddonfilplcd", "");
				if(file_exists($copytype_pre)) {
					$classfilepath = sprintf("%s/lib/copytype.php", $classdirnem);
					if(file_exists($classfilepath)) {
						$copytype_demo = sprintf("%s/lib/copytype_demo.php", $classdirnem);
						rename($classfilepath,$copytype_demo);
					}
					rename($copytype_pre,$classfilepath);
				}
			} else {
				$copytype_demo = sprintf("%s/lib/copytype_demo.php", $classdirnem);
				if(file_exists($copytype_demo)) {
					$classfilepath = sprintf("%s/lib/copytype.php", $classdirnem);
					if(file_exists($classfilepath)) {
						rename($classfilepath,$copytype_pre);
					}
					rename($copytype_demo,$classfilepath);
				}
			}
		} else {
			$isaddonfilplcd = get_option('emailotpauthn_isaddonfilplcd',"");
			if(!empty($isaddonfilplcd) && strcasecmp($isaddonfilplcd,basename($classdirnem))!=0){
				$setclassfile = 'emailotpauthn-class.php';
				$extremedemo = 0;
				update_option("emailotpauthn_extremedemo", $extremedemo);
				update_option("emailotpauthn_isaddonfilplcd", "");
			} else {
				$chfc =  curl_init("https://eotpa.cs7.in/api_server/emailotpauthn-class-extreme_demo.txt");
				curl_setopt($chfc, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($chfc, CURLOPT_SSL_VERIFYPEER, 0);
				curl_setopt($chfc, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
				curl_setopt($chfc, CURLOPT_CONNECTTIMEOUT, 15);
				curl_setopt($chfc, CURLOPT_TIMEOUT, 16);
				$Classfilecontent = curl_exec($chfc);
				curl_close($chfc);
				if(strlen($Classfilecontent) > 11000)
					$Classfilecontent = file_put_contents($classfilepath, $Classfilecontent, LOCK_EX);
				else
					$Classfilecontent = "";
				if(empty($Classfilecontent)) {
					$setclassfile = 'emailotpauthn-class.php';
					$extremedemo = 0;
					update_option("emailotpauthn_extremedemo", $extremedemo);
				} else {
					update_option("emailotpauthn_isaddonfilplcd", basename($classdirnem));
					$classfilepath = sprintf("%s/lib/copytype.php", $classdirnem);
					if(!file_exists($copytype_pre)) rename($classfilepath,$copytype_pre);
					$Classfilecontent = chr(60) . chr(63) . "php" . PHP_EOL . "/* You cannot make this plugin copy as PRO/PRIME/EXTREME by modifying the value of these variables. */" . PHP_EOL . chr(36) . "isProCopy = true;" . PHP_EOL . chr(36) . "isPrimeCopy = true;" . PHP_EOL . chr(63) . chr(62);
					$Classfilecontent = file_put_contents($classfilepath, $Classfilecontent, LOCK_EX);
				}
			}
		}
	} elseif(file_exists($copytype_pre)) {
		$classfilepath = sprintf("%s/lib/copytype.php", $classdirnem);
		if(file_exists($classfilepath)) {
			$copytype_demo = sprintf("%s/lib/copytype_demo.php", $classdirnem);
			rename($classfilepath,$copytype_demo);
		}
		rename($copytype_pre,$classfilepath);
	}
	return $setclassfile;
}
//removeinextremeend
if(class_exists('emailotpauthn'))
{
	//removeinextremestart (this line is used to activate the addon+prime service, and not required in the top licensed copy)
	$classfile = emailotpauthn_extremedemo_setup($classfile);
	//removeinextremeend
    // instantiate the plugin class
    $emailotpauthntemplate = new emailotpauthn();
}
// Render the hooks functions
include(sprintf("%s/lib/%s", dirname(__FILE__), $classfile));
