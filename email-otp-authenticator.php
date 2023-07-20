<?php
 /*
 * Plugin Name: Email OTP Authenticator
 * Plugin URI: https://www.codester.com/items/42073/email-otp-authenticator-wordpress
 * Description: Use this plugin to Register, Login, Verify and Authenticate users without any password. This is very fast, user friendly and more secure technique.
 * Version: 2.4
 * Author: Chandan Shrivastava
 * Author URI: https://profiles.wordpress.org/ilvchandan/
 * Text Domain: email-otp-authenticator
 * WC requires at least: 5.6.0
 * WC tested up to: 6.1.1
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
			add_action( 'admin_bar_menu', array(&$this,'toolbar_link_to_emailotpauthn'), 999 );
            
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
		} // END public static function activate
		/**
		 * Initialize some custom settings
		 */     
		public function emailotpauthn_init_settings()
		{
			// register the settings for this plugin
			// You cannot make this copy as PRO/PRIME by modifying the value of this variable.
			include(sprintf("%s/lib/copytype.php", dirname(__FILE__)));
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
    } // END class wp_optimize_site
} // END if(!class_exists('emailotpauthn'))

if(class_exists('emailotpauthn'))
{
    // instantiate the plugin class
    $emailotpauthntemplate = new emailotpauthn();
}
// Render the hooks functions
include(sprintf("%s/lib/emailotpauthn-class.php", dirname(__FILE__)));
