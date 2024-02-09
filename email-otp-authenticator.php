<?php
 /*
 * Plugin Name: Email OTP Authenticator
 * Plugin URI: https://wordpress.org/plugins/email-otp-authenticator/
 *Update URI: https://wordpress.org/plugins/email-otp-authenticator/
 * Description: Use this plugin to Register, Login, Verify and Authenticate users without any password. This is very fast, user friendly and more secure technique.
 * Version: 2.8.6
 * Author: Chandan Shrivastava
 * Author URI: https://profiles.wordpress.org/ilvchandan/
 * Text Domain: email-otp-authenticator
 * WC requires at least: 5.6.0
 * WC tested up to: 6.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 
 * @package email-otp-authenticator
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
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
			add_action('admin_init', array(&$this, 'emailotpauthn_admin_init'));
			add_action('admin_menu', array(&$this, 'emailotpauthn_add_menu'));
			add_action('admin_bar_menu', array(&$this,'toolbar_link_to_emailotpauthn'), 999 );
			add_action('wp_ajax_mk_eotpa_close_eotpa_help', array($this, 'mk_eotpa_close_eotpa_help')); //Rating-Request
        } // END public function __construct
		/**
		 * hook to add link under adminmenu bar
		 */		
		public function toolbar_link_to_emailotpauthn( $wp_admin_bar ) {
			
			$user = wp_get_current_user();
			if ( !current_user_can( 'administrator' ) && is_admin() ) {
				return;
			}
			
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
					'title' => __('Settings'),
					'target' => '_self',
					'class' => 'emailotpauthn_menu_item_class'
				),
			));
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
			$plugin_data = get_plugin_data( __FILE__ );
			define('EMAILOTPAUTHN_PLUGIN_NAME', $plugin_data['Name']);
			define('EMAILOTPAUTHN_PLUGIN_VERSION', $plugin_data['Version']);
			define('EMAILOTPAUTHN_PLUGIN_SLUG', $plugin_data['TextDomain']);
			define('EMAILOTPAUTHN_PLUGIN_UPDATEURI', $plugin_data['UpdateURI']);
			define('EMAILOTPAUTHN_PLUGIN_BASENAME', plugin_basename( __FILE__ ));
			require(sprintf("%s/lib/copytype.php", dirname(__FILE__)));
			if($isProCopy) {
				require_once(sprintf("%s/lib/wp_autoupdate.php", dirname(__FILE__)));
				$license_user = get_bloginfo("admin_email");
				$license_key = 'NotRequired';
				$plugin_remote_path = EMAILOTPAUTHN_PLUGIN_UPDATEURI;
				if(substr($plugin_remote_path,-1) !== '/') $plugin_remote_path.= '/';
				$plugin_remote_path = $plugin_remote_path . 'update.php';
				new WP_AutoUpdate ( EMAILOTPAUTHN_PLUGIN_VERSION, $plugin_remote_path, EMAILOTPAUTHN_PLUGIN_BASENAME, $license_user, $license_key );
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
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_firelimit'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_duralimit'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_validfor'); //Pro
			register_setting('emailotpauthn', 'emailotpauthn_headercolor');
			register_setting('emailotpauthn', 'emailotpauthn_buttoncolor');
			register_setting('emailotpauthn', 'emailotpauthn_logination');
			register_setting('emailotpauthn', 'emailotpauthn_redirectaftrlogin');
			register_setting('emailotpauthn', 'emailotpauthn_redirect_url');
			register_setting('emailotpauthn', 'emailotpauthn_login_atmptlimit');

			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_authentication'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_wrongotplogout'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_redirect_out'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_atmptlimit'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_customization'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_email_subject'); //Pro
			if($isProCopy) register_setting('emailotpauthn', 'emailotpauthn_email_body'); //Pro

			register_setting('emailotpauthn', 'emailotpauthn_message');
		} // END public function emailotpauthn_init_settings()
		/**
		 * add a menu
		 */     
		public function emailotpauthn_add_menu()
		{
			add_options_page('Email OTP Authn Settings', 'Email OTP Authn', 'manage_options', 'email-otp-authenticator', array(&$this, 'emailotpauthn_settings_page'));
			add_menu_page('Upgrage Email OTP Authn', 'Upgrage', 'administrator','upgrade-email-otp-authenticator', array(&$this, 'upgrade_email_otp_authn'));
			remove_menu_page('upgrade-email-otp-authenticator');
		} // END public function add_menu()

		/**
		 * Menu Callback
		 */     
		public function upgrade_email_otp_authn()
		{
			if(!current_user_can('manage_options'))
			{
				wp_die(__('You do not have sufficient permissions to access this page.'));
			}

			// Render the upgrade template
			include(sprintf("%s/lib/upgrade.php", dirname(__FILE__)));
			//http://localhost/wp/wp-admin/admin.php?page=upgrade-email-otp-authenticator
		} // END public function upgrade_email_otp_authn()

		public function emailotpauthn_settings_page()
		{
			if(!current_user_can('manage_options'))
			{
				wp_die(__('You do not have sufficient permissions to access this page.'));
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
			$settings_link = '<a href="options-general.php?page=email-otp-authenticator">Settings</a>'; 
			array_unshift($links, $settings_link); 
			return $links; 
		}

		/* //Rating-Request
         Load Help Desk //Rating-Request
        */ //Rating-Request
        public function load_help_desk() //Rating-Request
        { //Rating-Request
			//delete_option('mk_eotpa_close_eotpa_help_c_eotpa', 'done'); //Rating-Request
			//do_action( 'delete_option', 'mk_eotpa_close_eotpa_help_c_eotpa' ); //Rating-Request
			
            $mkcontent = ''; //Rating-Request
            $mkcontent .= '<div class="weotpars"><div class="l_weotpars"></div><div class="r_weotpars">'; //Rating-Request
            $mkcontent .= '<a class="close_eotpa_help eotpa_close_btn" href="javascript:void(0)" data-ct="rate_later" title="close">X</a><h3 style="margin:0 0;">Email OTP Authenticator</h3><p><big><b>Kindly give a Nice Review to appreciate my efforts.</b></big> I love and care about you. I am putting maximum efforts to provide you the best functionalities. It would be highly appreciable if you could spend a couple of seconds to give a Nice Review to the plugin to appreciate my efforts. So I can work hard to provide new features regularly :)</p><a class="close_eotpa_help eotpa_close_btn_1" href="javascript:void(0)" data-ct="rate_later" title="Remind me later">Later</a> <a class="close_eotpa_help eotpa_close_btn_2" href="https://wordpress.org/support/plugin/email-otp-authenticator/reviews/?filter=5" data-ct="rate_now" title="Rate me now" target="_blank">Rate Me</a> <a class="close_eotpa_help eotpa_close_btn_3" href="javascript:void(0)" data-ct="rate_never" title="Not interested">Never</a>'; //Rating-Request
            $mkcontent .= '</div></div>'; //Rating-Request
            if (false === ($mk_eotpa_close_eotpa_help_c_eotpa = get_option('mk_eotpa_close_eotpa_help_c_eotpa'))) { //Rating-Request
                echo apply_filters('the_content', $mkcontent); //Rating-Request
            } //Rating-Request
        } //Rating-Request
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
        public function load_custom_assets() //Rating-Request
        { //Rating-Request
            $emailotpauthnhdcss ='.weotpars{width:100%;background:#f5f5f5;border:1px solid #cdcdcd;border-left:4px solid #0073aa;display:none;overflow:auto}.weotpars .l_weotpars{width:200px;float:left}.weotpars .l_weotpars img{float:left;padding:10px}.weotpars .r_weotpars{float:left;padding:15px 10px}.close_eotpa_help{text-decoration:none;border-radius:4px;padding:5px 15px;color:#fff;font-size:16px;margin:10px}.close_eotpa_help:hover{color:#fff!important}.close_eotpa_help.eotpa_close_btn{float:right;cursor:pointer;text-decoration:none;background:#e00e0e;border-radius:100%;padding:0 6px;display:block;color:#fff;font-size:10px;margin:0}.close_eotpa_help.eotpa_close_btn_1{background:#fbc21c;border-bottom:3px solid #b18400;margin-right:0;margin-left:0}.close_eotpa_help.eotpa_close_btn_2{background:#239200;border-bottom:3px solid #155600;margin-right:0}.close_eotpa_help.eotpa_close_btn_3{background:#ff1105;border-bottom:3px solid #b30900}'; //Rating-Request
			wp_register_style("emailotpauthn-inlinehdcss", ""); //Rating-Request
            wp_enqueue_style("emailotpauthn-inlinehdcss"); //Rating-Request
            wp_add_inline_style("emailotpauthn-inlinehdcss", $emailotpauthnhdcss); //Rating-Request

			$emailotpauthnhdscript = 'jQuery(window).on("load",function(e){jQuery(".weotpars").delay(1e4).slideDown("slow")}),jQuery(document).ready(function(){jQuery(".close_eotpa_help").on("click",function(e){var o=jQuery(this).data("ct");jQuery.ajax({type:"post",url:ajaxurl,data:{action:"mk_eotpa_close_eotpa_help",what_to_do:o},success:function(e){jQuery(".weotpars").slideUp("slow")}})})})'; //Rating-Request
			wp_register_script( "emailotpauthn-inlinehdscript", "" ); //Rating-Request
			wp_enqueue_script( "emailotpauthn-inlinehdscript" ); //Rating-Request
            wp_add_inline_script("emailotpauthn-inlinehdscript", $emailotpauthnhdscript); //Rating-Request
		} //Rating-Request
		//*/ //Rating-Request
    } // END class wp_optimize_site
} // END if(!class_exists('emailotpauthn'))

if(class_exists('emailotpauthn'))
{
    // instantiate the plugin class
    $emailotpauthntemplate = new emailotpauthn();
}
// Render the hooks functions
include(sprintf("%s/lib/emailotpauthn-class.php", dirname(__FILE__)));
