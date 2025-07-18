<style>
.tab {
  background-color: inherit;
  padding:0px !important;
  cursor: pointer;
  transition: 0.3s;
  text-align: center;
}

.tab h1 {
	margin-bottom:5px;
}

.tab:hover {
  background-color: #FF8855;
}

.activetab {
  background-color: #FF6644 !important;
}

.tabcontent {
  display: none;
}

.paneltable {
	margin-left: auto;
	margin-right: auto;
	width: 100%;
	padding-left: 7px;
	padding-right: 7px;
	background-color: #FFEEDD;
	border: 1px solid #FF0000;
	border-top: 0;
}

summary:focus {
	outline-style: none;
}
article > details > summary {
	font-size: 19px;
	font-weight: 500;
	margin-top: 8px;
	color: #333;
	cursor:pointer;
}
details > p {
	margin-left: 16px;
}

.checkbox-wrapper-2 .ikxBAC {
    appearance: none;
    background-color: #999999;
    border-radius: 72px;
    border-style: none;
    flex-shrink: 0;
    height: 17px;
    margin: 0;
    position: relative;
    width: 35px;
}

.checkbox-wrapper-2 .ikxBAC::before {
    bottom: -6px;
    content: "";
    left: -6px;
    position: absolute;
	display:none!important;
    right: -6px;
    top: -6px;
}

.checkbox-wrapper-2 .ikxBAC,
.checkbox-wrapper-2 .ikxBAC::after {
    transition: all 100ms ease-out;
}

.checkbox-wrapper-2 .ikxBAC::after {
    background-color: #fff;
    border-radius: 50%;
    content: "";
    height: 13px;
    left: 3px;
    position: absolute;
    top: 2px;
    width: 13px;
}

.checkbox-wrapper-2 input[type=checkbox] {
    cursor: default;
}

.checkbox-wrapper-2 .ikxBAC:hover {
    background-color: #666666;
    transition-duration: 0s;
}

.checkbox-wrapper-2 .ikxBAC:checked {
    background-color: #ff5555;
}

.checkbox-wrapper-2 .ikxBAC:checked::after {
    background-color: #fff;
    left: 20px;
}

.checkbox-wrapper-2 :focus:not(.focus-visible) {
    outline: 0!important;
	outline-color: #ff5555!important;
}

.checkbox-wrapper-2 .ikxBAC:checked:hover {
    background-color: #ff1111;
}

</style>
<div class="wrap email-otp-authn-wrap">
<?php
	$copytype = sprintf("%s/copytype.php", dirname(__FILE__));
	include($copytype);
	function get_roles_list($selrole) {
		global $wp_roles;
		$all_roles = $wp_roles->roles;
		$selectable_roles = '<option disabled ' . (($selrole == '') ? 'selected' : '') . ' value>Select a role</option>';
		$protected_roles = array("administrator","editor","author","contributor","shop_manager");
		foreach ($all_roles as $role => $details) {
			if(! in_array(esc_attr($role), $protected_roles)){
				$sub['role'] = esc_attr($role);
				$sub['name'] = translate_user_role($details['name']);
				$selectable_roles .= '<option ' . (($selrole == esc_attr($role)) ? 'selected' : '') . ' value="' . esc_attr($role) . '">'. translate_user_role($details['name']) .'</option>';
			}
		}
		return $selectable_roles;
	}
	function emailotpauthn_push_update( $transient ){
		if ( empty( $transient->checked ) ) {
			return $transient;
		} else {
			$res = new stdClass();
			$res->slug = EMAILOTPAUTHN_PLUGIN_SLUG;
			$res->plugin = EMAILOTPAUTHN_PLUGIN_BASENAME;
			$res->new_version = EMAILOTPAUTHN_PLUGIN_VERSION;
			$transient->response[ $res->plugin ] = $res;
		}
		return $transient;
	}
	function emailotpauthn_force_update(){
		delete_site_transient( 'update_plugins' );
		wp_cache_delete( 'plugins', 'plugins' );
		//wpfc_clear_all_cache(true);
	}
	?>
	<h2></h2>
    <h2 style="display:inline-block;float:left;font-size:23px;font-weight:400;"><?php esc_html_e("Email OTP Authn Settings","email-otp-authenticator"); ?></h2><p style="display:inline-block;float:right;margin-top:25px;"><?php esc_html_e("If you have any technical issues with this plugin,","email-otp-authenticator"); ?> <a href="admin.php?page=switch-email-otp-authenticator" style="text-decoration:none;color:blue;"><?php esc_html_e("switch to another version.","email-otp-authenticator"); ?></a></p>
    <form method="post" action="options.php" onsubmit="return detect_error();" id="emailotpauthn-option-form"> 
      <?php settings_fields('emailotpauthn'); ?>
        <div class="emailotpauthn-setting">
			<!-- General Setting -->
			<?php
				if ( ! function_exists( 'get_plugins' ) ) {
					require_once ABSPATH . 'wp-admin/includes/plugin.php';
				}
				$installed_plugins = json_encode(get_plugins());
				$total_installed_eotpa = substr_count($installed_plugins, '"'.EMAILOTPAUTHN_PLUGIN_SLUG.'"');
				
				$helphtml = plugins_url('bnaed.html', dirname(__FILE__));
				$resetdefaults = get_fix_option('emailotpauthn_resetdefaults',0);
				if($resetdefaults){
					global $new_whitelist_options;
					$emailotpauthn_options = $new_whitelist_options[ 'emailotpauthn' ];
					foreach ($emailotpauthn_options as $emailotpauthn_option) {
						delete_option($emailotpauthn_option);
					}
					global $extrnlcvrbl, $inline_used, $extrnlvrbl, $formtexts;
					unset($extrnlcvrbl);
					unset($inline_used);
					unset($extrnlvrbl);
					unset($formtexts);
					emailotpauthn_load_notesntexts();
				}
				$firelimit = get_fix_option('emailotpauthn_firelimit',0);
				$duralimit = get_fix_option('emailotpauthn_duralimit',0);
				$validfor = get_fix_option('emailotpauthn_validfor',0);
				$maineotpachkd = get_fix_option('emailotpauthn_enable',0);
				$cleanaftrdays = get_fix_option('emailotpauthn_cleanaftrdays',0);
				//$hedrxtstyle = get_fix_option('emailotpauthn_hedrxtstyle','#666666');
				$hedrxtstyle = get_fix_option('emailotpauthn_hedrxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#ffffff;font-size:22px;font-weight:400!important;letter-spacing:0.2px;word-spacing:0px;');
				$headercolor = get_fix_option('emailotpauthn_headercolor','#881100');
				//$inptxtstyle = get_fix_option('emailotpauthn_inptxtstyle','#666666');
				$inptxtstyle = get_fix_option('emailotpauthn_inptxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#666666;font-size:16px;font-weight:400!important;letter-spacing:0px;word-spacing:0px;');
				$inptbxcolor = get_fix_option('emailotpauthn_inptbxcolor','#FFFFDD');
				//$butnxtstyle = get_fix_option('emailotpauthn_butnxtstyle','#FFFFFF'); //FFEECC
				$butnxtstyle = get_fix_option('emailotpauthn_butnxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#ffffff;font-size:16px;font-weight:600!important;letter-spacing:0.5px;word-spacing:1px;');
				$buttoncolor = get_fix_option('emailotpauthn_buttoncolor','#772200');
				//$bodyxtstyle = get_fix_option('emailotpauthn_bodyxtstyle','#000000');
				$bodyxtstyle = get_fix_option('emailotpauthn_bodyxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#000000;font-size:16px;font-weight:400!important;letter-spacing:0px;word-spacing:0px;');
				$bodybgcolor = get_fix_option('emailotpauthn_bodybgcolor','#DDAA88');
				$poppbgcolor = get_fix_option('emailotpauthn_poppbgcolor','#00000080');
				$poppboxblur = get_fix_option('emailotpauthn_poppboxblur',0);
				$popupbgblur = get_fix_option('emailotpauthn_popupbgblur',0);
				$frmbrdrwdth = get_fix_option('emailotpauthn_frmbrdrwdth',0);
				$frmbrdrcolr = get_fix_option('emailotpauthn_frmbrdrcolr','#ffffff');
				$frmtogglstyls = get_fix_option('emailotpauthn_frmtogglstyls','not_initiated');
				$formnoticentxt = get_fix_option('emailotpauthn_formnoticentxt','not_initiated');

				$redirecturl = get_fix_option('emailotpauthn_redirect_url',"");
				$redirect2faurl = get_fix_option('emailotpauthn_redirect2faurl',"");
				$rtryatmptlimit = get_fix_option('emailotpauthn_rtryatmptlimit',0);
				$rgstrdefltrole = get_fix_option('emailotpauthn_rgstrdefltrole',"");
				$rgstrtermouurl = get_fix_option('emailotpauthn_rgstrtermouurl',"");
				$regredirecturl = get_fix_option('emailotpauthn_rgstrredrcturl',"");
				$mmbrvrfrdcturl = get_fix_option('emailotpauthn_mmbrvrfrdcturl',"");
				$mmbrofrdcturls = get_fix_option('emailotpauthn_mmbrofrdcturls',"");
				$mmbrrjtrdcturl = get_fix_option("emailotpauthn_mmbrrjtrdcturl","");
				$tokenvlidfrmbr = get_fix_option('emailotpauthn_tokenvlidfrmbr',0);
				$gustvrfrdcturl = get_fix_option('emailotpauthn_gustvrfrdcturl',"");
				$gustofrdcturls = get_fix_option('emailotpauthn_gustofrdcturls',"");
				$gustrjtrdcturl = get_fix_option("emailotpauthn_gustrjtrdcturl","");
				$tokenvlidfrgst = get_fix_option('emailotpauthn_tokenvlidfrgst',0);
				$blockedemails = get_fix_option('emailotpauthn_blockedemails',"");
				$allowedemails = get_fix_option('emailotpauthn_allowedemails',"");
				$blockedmailid = get_fix_option('emailotpauthn_blockedmailid',"");
				$redirectout = get_fix_option('emailotpauthn_redirect_out',"");
				$isactvfrmmail = get_fix_option('emailotpauthn_isactvfrmmail',0);
				$sendfromemail = get_fix_option('emailotpauthn_sendfromemail',"");
				$sendfromcmail = get_fix_option('emailotpauthn_sendfromcmail',"");
				$emailsubject = get_fix_option('emailotpauthn_email_subject',"");
				$emailbody = get_fix_option('emailotpauthn_email_body',"");
				$useexternalcss = get_fix_option('emailotpauthn_useexternalcss',0);
				$dfltextrnalcss = get_fix_option('emailotpauthn_dfltextrnalcss',"");
				$mdfdextrnalcss = get_fix_option('emailotpauthn_mdfdextrnalcss',"");
				$isaddonfilplcd = get_fix_option('emailotpauthn_isaddonfilplcd',"");
				$otplogedpostid = get_fix_option('emailotpauthn_otplogedpostid',0);
				if($firelimit > 99){
					$firelimit = 99;
					update_option("emailotpauthn_firelimit", $firelimit);
				}
				if($duralimit > 1440){
					$duralimit = 1440;
					update_option("emailotpauthn_duralimit", $duralimit);
				}
				if($validfor > 1440){
					$validfor = 1440;
					update_option("emailotpauthn_validfor", $validfor);
				}
				if($cleanaftrdays > 99){
					$cleanaftrdays = 99;
					update_option("emailotpauthn_cleanaftrdays", $cleanaftrdays);
				}
				if($rtryatmptlimit > 99){
					$rtryatmptlimit = 99;
					update_option("emailotpauthn_rtryatmptlimit", $rtryatmptlimit);
				}
				if($tokenvlidfrmbr > 1440){
					$tokenvlidfrmbr = 1440;
					update_option("emailotpauthn_tokenvlidfrmbr", $tokenvlidfrmbr);
				}
				if($tokenvlidfrgst > 1440){
					$tokenvlidfrgst = 1440;
					update_option("emailotpauthn_tokenvlidfrgst", $tokenvlidfrgst);
				}
				if($poppboxblur > 100){
					$poppboxblur = 100;
					update_option("emailotpauthn_poppboxblur", $poppboxblur);
				}
				if($popupbgblur > 100){
					$popupbgblur = 100;
					update_option("emailotpauthn_popupbgblur", $popupbgblur);
				}
				if($frmbrdrwdth > 50){
					$frmbrdrwdth = 50;
					update_option("emailotpauthn_frmbrdrwdth", $frmbrdrwdth);
				}
				
				if($firelimit < 0){
					$firelimit = 0;
					update_option("emailotpauthn_firelimit", $firelimit);
				}
				if($duralimit < 0){
					$duralimit = 0;
					update_option("emailotpauthn_duralimit", $duralimit);
				}
				if($validfor < 0){
					$validfor = 0;
					update_option("emailotpauthn_validfor", $validfor);
				}
				if($cleanaftrdays < 0){
					$cleanaftrdays = 0;
					update_option("emailotpauthn_cleanaftrdays", $cleanaftrdays);
				}
				if($rtryatmptlimit < 0){
					$rtryatmptlimit = 0;
					update_option("emailotpauthn_rtryatmptlimit", $rtryatmptlimit);
				}
				if($tokenvlidfrmbr < 0){
					$tokenvlidfrmbr = 0;
					update_option("emailotpauthn_tokenvlidfrmbr", $tokenvlidfrmbr);
				}
				if($tokenvlidfrgst < 0){
					$tokenvlidfrgst = 0;
					update_option("emailotpauthn_tokenvlidfrgst", $tokenvlidfrgst);
				}
				if($poppboxblur < 0){
					$poppboxblur = 0;
					update_option("emailotpauthn_poppboxblur", $poppboxblur);
				}
				if($popupbgblur < 0){
					$popupbgblur = 0;
					update_option("emailotpauthn_popupbgblur", $popupbgblur);
				}
				if($frmbrdrwdth < 0){
					$frmbrdrwdth = 0;
					update_option("emailotpauthn_frmbrdrwdth", $frmbrdrwdth);
				}
				
				$formtogglestyle = emailotpauthn_formtogglestyle();
				$iscornrstyl = emailotpauthn_validatevals($formtogglestyle["iscornrstyl"],0);
				$isshortbuttons = emailotpauthn_validatevals($formtogglestyle["isshortbuttons"],0);
				$hideautofileml = emailotpauthn_validatevals($formtogglestyle["hideautofileml"],0);
				$isoneinputbox = emailotpauthn_validatevals($formtogglestyle["isoneinputbox"],0);

				$isontokenaddon = "";
				
				if(empty(trim($sendfromemail))) {
					$isactvfrmmail = 0;
					$sendfromemail = get_bloginfo("admin_email");
				} else{
					$validfromemail = is_email( $sendfromemail );
					if($validfromemail){
						if(strcasecmp($sendfromemail,$sendfromcmail)==0) $isactvfrmmail = 1; else $isactvfrmmail = 0;
					} else {
						$isactvfrmmail = 0;
					}
				}
				if($isactvfrmmail == 0){
					update_option("emailotpauthn_isactvfrmmail", $isactvfrmmail);
				}

				$eotpa_spage = 0;
				$eotpa_pspage = isset( $_GET[ 'page' ] ) ? $_GET[ 'page' ] : '';
				if(strcmp($eotpa_pspage,'integrate-email-otp-authenticator')==0)
					$eotpa_spage = 1;
				elseif(strcmp($eotpa_pspage,'snippets-email-otp-authenticator')==0)
					$eotpa_spage = 2;
				
				$licensekey = EMAILOTPAUTHN_PLUGIN_LICENSE;
				$lkeycolor = "#C0C0C0";
				$lkeycopy = "CRASH";
				$isLiteCopy = false;
				$isProCopy = false;
				$isPrimeCopy = false;
				$isExtremeCopy = false;
				if(strcasecmp($licensekey, "Not_Required")==0) $isLiteCopy = true;
				// It is very easy to generate PRO and PRIME License Keys here.
				// Because this keys is only used to identify our Legitimate clients, not to Lock this plugin.
				// However you cannot make this plugin PRO or PRIME by modifying these codes or by generated License Key.
				if($isLiteCopy){
					$lkeycolor = "#009999";
					$lkeycopy = "";
				} elseif(false !== stripos($licensekey,"S")){
					$lkeycolor = "#FF0000";
					$lkeycopy = "";
					$isProCopy = true;
					$isPrimeCopy = false;
				} elseif(false !== stripos($licensekey,"M")){
					$lkeycolor = "#990000";
					$lkeycopy = "";
					$isProCopy = true;
					$isPrimeCopy = true;
				} elseif(false !== stripos($licensekey,"X")){
					$lkeycolor = "#550000";
					$lkeycopy = "";
					$isProCopy = true;
					$isPrimeCopy = true;
					$isExtremeCopy = true;
					$isontokenaddon = "checked";
				}
				if(empty($lkeycopy)) $lkeycopy = License_Allowed();
				if(strcasecmp($lkeycopy, "Extreme") == 0) $showextremedemo = false; else $showextremedemo = true;
				/*/// One Liner Start Commnet Here. | CSPS: Chandan Shrivastava Portion Switch
				if(str_contains(strtolower(EMAILOTPAUTHN_PLUGIN_UPDATEURI),'wordpress.org') != $isLiteCopy){
					$wpupdturi = "Update URI: https://wordpress.org/plugins/email-otp-authenticator/";
					$paidupuri = "Update URI: https://eotpa.cs7.in/orderdir/paid-fgrsde834761yt/";
					$plgnflpth = sprintf("%s/email-otp-authenticator.php", EMAILOTPAUTHN_PLUGIN_DIR);
					$eotpastr = file_get_contents($plgnflpth);
					if($isLiteCopy)
						$eotpastr=str_replace($paidupuri, $wpupdturi, $eotpastr);
					else
						$eotpastr=str_replace($wpupdturi, $paidupuri, $eotpastr);
					$eotpastr=preg_replace("/Version: \d{1,3}\./","Version: 3.",$eotpastr);
					file_put_contents($plgnflpth, $eotpastr);
					$wpupdturi = "isProCopy = false;";
					$paidupuri = "isProCopy = true;";
					$eotpastr = file_get_contents($copytype);
					if($isLiteCopy)
						$eotpastr=str_replace($paidupuri, $wpupdturi, $eotpastr);
					else
						$eotpastr=str_replace($wpupdturi, $paidupuri, $eotpastr);
					file_put_contents($copytype, $eotpastr);
					emailotpauthn_force_update();
					//add_filter( 'site_transient_update_plugins', 'emailotpauthn_push_update' );
				}
				//*/// One Liner End Comment Here.
				$PluginMode = '';
				$UpgradeStr = 'Official Website';
				if($isPrimeCopy) {
					$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
				} elseif($isProCopy) {
					$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
				} else {
					if(strcasecmp($lkeycopy, "Addon+")==0){
						$isProCopy = true;
						$isPrimeCopy = true;
						$isExtremeCopy = true;
						$isontokenaddon = "checked";
						$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
					} else {
						$PluginMode = '';
					}
				}
				if($eotpa_spage == 0){
					if($isProCopy) {
						?><style> .general {display: table-row;} </style><?php
					} else {
						?><style> .login {display: table-row;} </style><?php
					}
				} elseif($eotpa_spage == 1){
					?><style> .integration {display: table-row;} </style><?php
				} elseif($eotpa_spage == 2){
					?><style> .snippets {display: table-row;} </style><?php
				}
				if(! $isProCopy) {
					$this->load_custom_assets(); //Rating-Request
					$this->load_help_desk(); //Rating-Request
				}
				if(! $isProCopy) {
					$firelimit = 0;
					$duralimit = 0;
					$validfor = 0;
					$redirectout = "";
					$mmbrvrfrdcturl = "";
					$emailsubject = "";
					$emailbody = "";
				}
				if(! $isPrimeCopy) {
					$rgstrdefltrole = "";
					$rgstrtermouurl = "";
					$regredirecturl = "";
					$redirect2faurl = "";
					$cleanaftrdays = 0;
					$gustvrfrdcturl = "";
					$blockedemails = "";
					$allowedemails = "";
					$blockedmailid = "";
					$isontokenaddon = "";
					$mmbrrjtrdcturl = "";
					$gustrjtrdcturl = "";
					$tokenvlidfrmbr = 0;
					$tokenvlidfrgst = 0;
					$useexternalcss = 0;
					$mdfdextrnalcss = "";
				}
				if(strcasecmp($lkeycopy, "Extreme") == 0 || strcasecmp($lkeycopy, "Addon+") == 0) {
					$parsedMVURL = "";
					if(filter_var($mmbrvrfrdcturl, FILTER_VALIDATE_URL)){ 
						$parsed = parse_url($mmbrvrfrdcturl);
						if ( !isset( $parsed['path'] ) ) $parsed['path'] = '/';
						$parsedMVURL = preg_replace('/^www\./i', '', $parsed['host']). rtrim($parsed['path'], '/');
					}
					$parsedMRURL = "";
					if(filter_var($mmbrrjtrdcturl, FILTER_VALIDATE_URL)){ 
						$parsed = parse_url($mmbrrjtrdcturl);
						if ( !isset( $parsed['path'] ) ) $parsed['path'] = '/';
						$parsedMRURL = preg_replace('/^www\./i', '', $parsed['host']). rtrim($parsed['path'], '/');
					}
					$parsedGVURL = "";
					if(filter_var($gustvrfrdcturl, FILTER_VALIDATE_URL)){ 
						$parsed = parse_url($gustvrfrdcturl);
						if ( !isset( $parsed['path'] ) ) $parsed['path'] = '/';
						$parsedGVURL = preg_replace('/^www\./i', '', $parsed['host']). rtrim($parsed['path'], '/');
					}
					$parsedGRURL = "";
					if(filter_var($gustrjtrdcturl, FILTER_VALIDATE_URL)){ 
						$parsed = parse_url($gustrjtrdcturl);
						if ( !isset( $parsed['path'] ) ) $parsed['path'] = '/';
						$parsedGRURL = preg_replace('/^www\./i', '', $parsed['host']). rtrim($parsed['path'], '/');
					}
					if(!empty($parsedMVURL) && !empty($parsedMRURL) && strcasecmp($parsedMVURL, $parsedMRURL) == 0 ){
						$mmbrrjtrdcturl = "";
						update_option("emailotpauthn_mmbrrjtrdcturl", $mmbrrjtrdcturl);
					}
					if(!empty($parsedGVURL) && !empty($parsedGRURL) && (strcasecmp($parsedGVURL, $parsedGRURL) == 0 || strcasecmp($parsedMVURL, $parsedGRURL) == 0)){
						$gustrjtrdcturl = "";
						update_option("emailotpauthn_gustrjtrdcturl", $gustrjtrdcturl);
					}
					$parsedMRURL = "";
					$parsedGRURL = "";
					$parsed = parse_url(home_url());
					if ( !isset( $parsed['path'] ) ) $parsed['path'] = '/';
					$parsedMRURL = preg_replace('/^www\./i', '', $parsed['host']). rtrim($parsed['path'], '/');
					$parsedGRURL = $parsedMRURL;
					if(!empty($parsedMVURL) && !empty($parsedMRURL) && strcasecmp($parsedMVURL, $parsedMRURL) == 0 ){
						$mmbrvrfrdcturl = "";
						update_option("emailotpauthn_mmbrvrfrdcturl", $mmbrvrfrdcturl);
					}
					if(!empty($parsedGVURL) && !empty($parsedGRURL) && (strcasecmp($parsedGVURL, $parsedGRURL) == 0 || strcasecmp($parsedMVURL, $parsedGRURL) == 0)){
						$gustvrfrdcturl = "";
						update_option("emailotpauthn_gustvrfrdcturl", $gustvrfrdcturl);
					}
				}
				$rgstrdefltrole = get_roles_list($rgstrdefltrole);
				if($emailsubject == "") $emailsubject = esc_html__("Hi","email-otp-authenticator") .' {{first_name}}, '. esc_html__("check your OTP here.","email-otp-authenticator");
				if($emailbody == "") $emailbody = '<table width="100%" cellpadding="0" cellspacing="0" align="center" bgcolor="f5f5f5"><tr><td>
	<table width="650" align="center"><tr><td>
		<p class="font_18 pd_lft_25">'.esc_html__("We have received a one time password request.","email-otp-authenticator").'</p>
		<p class="font_17">'.esc_html__("Your new OTP is","email-otp-authenticator").' <strong>{{otp_code}}</strong></p>
		<p class="font_17">'.esc_html__("Website:","email-otp-authenticator").' {{site_url}}</p>
	</td></tr></table>
	<table  width="100%" height="40" bgcolor="c5c5c5"  align="center" cellpadding="0" cellspacing="0"><tr><td valign="top" align="center">
		<p>This secure OTP is generated by : <span style="font-weight:bold;color:#000066;">Email OTP Authenticator</span></p>
	</td></tr></table>
</td></tr></table>';
			$supporting_sentence = "";
			if($total_installed_eotpa > 1){ ?>
				<div align="center" style="position:absolute;Width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.6);display:block;z-index:99;top:0%;left:-0.7%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;"><div style="position:sticky;top:200px;display:inline-block;"><h1 style="color:white;"><?php esc_html_e("More than ONE plugin is installed.","email-otp-authenticator"); ?></h1><br><big><?php esc_html_e("Deactivate and Delete Extra Email OTP Authenticator Plugins.","email-otp-authenticator"); ?></big></div></div>
			<?php } ?>
			<script>
				function hidethis(mesgdiv){
					mesgdiv.style.display = "none";
				}
				function detect_error(){
					/*
					alert('<?php echo $isactvfrmmail; ?>');
					alert('<?php echo $sendfromemail; ?>');
					alert('<?php echo $sendfromcmail; ?>');
					*/
					/*
					alert(document.getElementById("emailotpauthn_isactvfrmmail").value);
					alert(document.getElementById("emailotpauthn_sendfromemail").value);
					alert(document.getElementById("emailotpauthn_sendfromcmail").value);
                    */
					putexternalcss();
					return true;
				}
				function disablednote(msgflagnum = 0){
					var maintbl = document.getElementById('emailotpauthn_enable').checked;
					var mesgdiv = document.getElementById('warnmsgdiv');
					var warnmsgttl = document.getElementById('warnmsgttl');
					var warnmsgtxt = document.getElementById('warnmsgtxt');
					if(msgflagnum == 6){
						opensetting('', 'general');
						warnmsgttl.innerText = "<?php esc_html_e("ADDON+PRIME SERVICE","email-otp-authenticator"); ?>";
						warnmsgtxt.innerHTML = "<div style='text-align:left;background:#4d4d4d;text-shadow:none;padding:20px;display:inline-block;'><?php esc_html_e("Turn on the Addon+Prime service to use all PAID features in FREE.","email-otp-authenticator"); ?><br/><?php esc_html_e("The difference between these two plugins is as follows:","email-otp-authenticator"); ?><br/><br/><?php esc_html_e("FREE: The Addon file is separate & stored on the plugin's server.","email-otp-authenticator"); ?><br/><?php esc_html_e("PAID: The Addon file is included & stored on your website's server.","email-otp-authenticator"); ?><br/><br/><?php esc_html_e("FREE: Addon features are served through API.","email-otp-authenticator"); ?><br/><?php esc_html_e("PAID: Addon features are served through the plugin's file.","email-otp-authenticator"); ?><br/><br/><?php esc_html_e("FREE: There is a limit of 30 sufficient OTPs per minute.","email-otp-authenticator"); ?><br/><?php esc_html_e("PAID: There is no OTP Limit for wide industrial or commercial use.","email-otp-authenticator"); ?><br/><br/><?php esc_html_e("FREE: Enjoy the free plugin or Addon+Prime service for LIFETIME.","email-otp-authenticator"); ?><br/><?php esc_html_e("PAID:","email-otp-authenticator"); ?> <?php esc_html_e("Visit the ","email-otp-authenticator"); ?> <a href='https://eotpa.cs7.in' target='_blank' style='text-decoration:none;color:#0099bb;'><?php $supporting_sentence = esc_html__("Visit the Official Website to enjoy the premium features. A supporting sentence.","email-otp-authenticator"); ?><?php echo esc_html( $UpgradeStr ); ?></a> <?php esc_html_e("to enjoy the premium features.","email-otp-authenticator"); ?></div>";
					} else if(maintbl){
						if(msgflagnum == 1){
							warnmsgttl.innerText = "<?php esc_html_e("EMAIL ID IS INACTIVE","email-otp-authenticator"); ?>";
							warnmsgtxt.innerText = "<?php esc_html_e("Open the EMAIL tab, and validate the SEND FROM email id.","email-otp-authenticator"); ?>";
						} else if(msgflagnum == 2){
							warnmsgttl.innerText = "<?php esc_html_e("SAVE SETTING BEFORE ACTIVATION","email-otp-authenticator"); ?>";
							warnmsgtxt.innerText = "<?php esc_html_e("Save the active settings, then validate the SEND FROM email id.","email-otp-authenticator"); ?>";
						} else if(msgflagnum == 3){
							warnmsgttl.innerText = "<?php esc_html_e("EMAIL ID IS INVALID","email-otp-authenticator"); ?>";
							warnmsgtxt.innerText = "<?php esc_html_e("Put the correct email id, then validate the SEND FROM email id.","email-otp-authenticator"); ?>";
						} else if(msgflagnum == 4){
							warnmsgttl.innerText = "<?php esc_html_e("ACTIVATE WITH LICENSE KEY","email-otp-authenticator"); ?>";
							warnmsgtxt.innerHTML = "<?php esc_html_e("Open INTEGRATION tab, Click on The Exalter Option,","email-otp-authenticator"); ?><br/><?php esc_html_e("Put the License Key, and Activate this plugin.","email-otp-authenticator"); ?>";
						} else if(msgflagnum == 5){
							warnmsgttl.innerText = "<?php esc_html_e("ACTIVATE WITH DEMO LICENSE KEY","email-otp-authenticator"); ?>";
							warnmsgtxt.innerHTML = "<?php esc_html_e("Open INTEGRATION tab, Click on The Exalter Option,","email-otp-authenticator"); ?><br/><?php esc_html_e("Put the License Key as:","email-otp-authenticator"); ?> <b><?php esc_html_e("Not_Required","email-otp-authenticator"); ?></b>, <?php esc_html_e("and Activate this plugin.","email-otp-authenticator"); ?><br/><?php esc_html_e("However, you can deactivate the Addon+Prime service to use the running License key.","email-otp-authenticator"); ?>";
						} else {
							warnmsgttl.innerText = "<?php esc_html_e("PANEL IS INACTIVE","email-otp-authenticator"); ?>";
							warnmsgtxt.innerText = "<?php esc_html_e("Activate the panel to proceed.","email-otp-authenticator"); ?>";
						}
					} else {
						warnmsgttl.innerText = "<?php esc_html_e("SETTING IS INACTIVE","email-otp-authenticator"); ?>";
						warnmsgtxt.innerText = "<?php esc_html_e("Activate the Email OTP Authenticator to proceed.","email-otp-authenticator"); ?>";
					}
					mesgdiv.style.display = "Block";
					warnmsgttl.scrollIntoView({ behavior: 'smooth', block: 'center' });
					return false;
				}
				function actvtfromemail(){
					var maineotpachkd = <?php echo esc_js($maineotpachkd); ?>;
					if(maineotpachkd == 0){
						disablednote(2);
					} else {
						// process the send from email activation here.
						var sendfromemail = document.getElementById("emailotpauthn_sendfromemail").value;
						var isvalidmail = (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,16})+$/.test(sendfromemail));
						if(isvalidmail){
							isvalidmail = document.getElementById("activatefromemail");
							isvalidmail = isvalidmail.textContent || isvalidmail.innerText;
							if(isvalidmail.toLowerCase() == "validate"){
								document.getElementById("emailotpauthn_isactvfrmmail").value = 1;
								document.getElementById("emailotpauthn_sendfromcmail").value = sendfromemail;
							} else {
								document.getElementById("emailotpauthn_isactvfrmmail").value = 0;
								document.getElementById("emailotpauthn_sendfromcmail").value = "";
							}
							document.getElementById('submit').click();
						} else {
							document.getElementById("emailotpauthn_isactvfrmmail").value = 0;
							disablednote(3);
						}
					}
				}
				function selectanyone(chkbox,iscss=0){
					var blockchk = null;
					var allowchk = null;
					var anycheck = null;
					if(iscss==0){
						blockchk = document.getElementById('emailotpauthn_isblockemails');
						allowchk = document.getElementById('emailotpauthn_isallowemails');
					} else {
						blockchk = document.getElementById('emailotpauthn_addexternalcss');
						allowchk = document.getElementById('emailotpauthn_useexternalcss');
						anycheck = document.getElementById('emailotpauthn_is_externalcss');
						if(blockchk.checked || allowchk.checked) anycheck.Value = 1; else anycheck.Value = 0;
					}
					if(chkbox==0 && blockchk.checked){
						allowchk.checked = ! blockchk.checked;
					} else if(chkbox==1 && allowchk.checked) {
						blockchk.checked = ! allowchk.checked;
					}
				}
				function readytovalidate(){
					var isactvfrmmail = document.getElementById("emailotpauthn_isactvfrmmail").value;
					var spanisactvfrmmail = document.getElementById("isactvfrmmail");
					if(isactvfrmmail == 1){
						var validatebtn = document.getElementById("activatefromemail");
						var validatetxt = validatebtn.textContent || validatebtn.innerText;
						var sendfromemail = document.getElementById("emailotpauthn_sendfromemail").value;
						var sendfromcmail = document.getElementById("emailotpauthn_sendfromcmail").value;
						if(sendfromemail.toLowerCase() == sendfromcmail.toLowerCase()){
							if(validatetxt.toLowerCase() == "validate") {
								validatebtn.innerText = "inValidate";
								spanisactvfrmmail.style.color = "#22bb00";
								spanisactvfrmmail.innerHTML = " &#10004; &nbsp;&nbsp;Active";
							}
						} else {
							if(validatetxt.toLowerCase() == "invalidate") {
								validatebtn.innerText = "Validate";
								spanisactvfrmmail.style.color = "#FF0000";
								spanisactvfrmmail.innerHTML = " &#10008; &nbsp;&nbsp;Inactive";
							}
						}
					}
				}
				function showhidewildcards(){
					var wildcardtable = document.getElementById("wildcarddetails");
					if(wildcardtable.style.display == 'none'){
						wildcardtable.style.display = 'table-row';
						wildcardtable.scrollIntoView({ behavior: 'smooth', block: 'center' });
					} else {
						wildcardtable.style.display = 'none';
					}
				}
				function toggleoptiontbl(tblnum){
					var table_nem = "";
					if(tblnum==1)
						table_nem = "prmryoption_table";
					else if(tblnum==2)
						table_nem = "advncoption_table";
					else if(tblnum==3)
						table_nem = "upgrdoption_table";
					else
						table_nem = "externalcss_table";
					var table_obj = document.getElementById(table_nem);
					if (table_obj.style.display === "none") {
						table_obj.style.display = "block";
					} else {
						table_obj.style.display = "none";
					}
				}
				function opensetting(evt, sction) {
				  var i, tabcontent, tablinks;
				  tabcontent = document.getElementsByClassName("tabcontent");
				  for (i = 0; i < tabcontent.length; i++) {
					if(tabcontent[i].classList.contains(sction))
						tabcontent[i].style.display = "table-row";
					else
						tabcontent[i].style.display = "none";
				  }
				  tablinks = document.getElementsByClassName("tab");
				  for (i = 0; i < tablinks.length; i++) {
					tablinks[i].className = tablinks[i].className.replace(" activetab", "");
				  }
				  if(evt.toString() == "") evt = tablinks[0];
				  evt.className += " activetab";
				}
				function activedeactivesection(check_id,table_id){
					var table_obj = document.getElementById(table_id);
					var table_state = document.getElementById(check_id).checked;
					var inputs = table_obj.getElementsByTagName("input");
					var selects = table_obj.getElementsByTagName("select");
					var textareas = table_obj.getElementsByTagName("textarea");
					var buttons = table_obj.getElementsByTagName("button");
					
					table_state = !table_state;
					disableElems(inputs , table_state);
					disableElems(selects , table_state);
					disableElems(textareas , table_state);
					disableElems(buttons , table_state);
					if(check_id == "emailotpauthn_enable"){
						var nmecells = document.getElementsByClassName("nmecells");
						for (var i = 0; i < nmecells.length; i++) {
							nmecells[i].contentEditable = !table_state;
						}
					}
				}
				function putexternalcss(){
					var externalcssbox = document.getElementById("emailotpauthn_mdfdextrnalcss_ta");
					var externalcsshdnbox = document.getElementById("emailotpauthn_mdfdextrnalcss");
					externalcsshdnbox.value = bmeternalcss(externalcssbox.value,false);
				}
				function putinternalcss(){
					var externalcssbox = document.getElementById("emailotpauthn_mdfdextrnalcss_ta");
					var externalcsshdnbox = document.getElementById("hidden_mdfdextrnalcss");
					var externalcscrpt = '<?php echo esc_html($dfltextrnalcss); ?>';
					if (externalcssbox.value.length < 2 || confirm("<?php esc_html_e("Are you ready to replace your CSS Script.?","email-otp-authenticator"); ?>")){
						if(externalcscrpt.length > 1){
								externalcsshdnbox.innerHTML = externalcscrpt;
								externalcssbox.value = bmeternalcss(externalcsshdnbox.innerText,true);
						} else {
							externalcssbox.value = "<?php esc_html_e("Display the OTP popup once to load the internal CSS script.","email-otp-authenticator"); ?>";
						}
					}
				}
				function bmeternalcss(scriptcss,btfy){
					var CSSFormatter=function(){var e={},n="\xc2\xa8",r=0,a=[];function c(){e={},r=0}function t(a){var c=n+ ++r+n;return e[c]=a,c}function l(e,n){a.push([e,n])}function i(){a.length||(l(/(['"])((?:\\.|[^"\\])*)\1/,function(e){return t(e)}),l(/\/\*(.|[\r\n])*?\*\//,""),l(/calc(\(.+?)(?=$|;|calc\()/,function(e,n){var r="";openedBrackets=0;for(var a=0,c=n.length;a<c;a++){var l=n[a];if(r+=l,"("===l)openedBrackets++;else if(")"===l&&0==--openedBrackets)break}var i=n.replace(r,""),r=r.trim();return t("calc"+r)+i}))}function p(e){var n="";Array(a.length).join("0").split("").map(function(e){return parseInt(e)-1}),matches=[];for(var r=a,c=[];e;){for(var t=null,l=null,i=0,p=r.length;i<p;i++)if(!(c.indexOf(i)>=0)){var u=r[i],$=u[0],g=$.exec(e);g?(!t||g.index<t.index)&&(t=g,l=u):c.push(i)}if(!t){n+=e;break}var $=l[0],s=l[1],f=t.index,g=t[0],o=e.replace($,s),_=(e=e.substring(f)).substring(g.length);e=_,n+=o.substring(0,o.length-_.length)}return n}function u(n){return function e(n,r,a){return({2:function(){for(var a in r)n=e(n,a,r[a]);return n},3:function(){return n.replace(RegExp(r,"g"),void 0)},0:function(){}})[arguments.length]()}(n,e)}return{minify:function e(n){var r,a,t,l,$,g,s,f,o;return c(),i(),n=u(n=o=(o=(o=n=(l=n=t=(t=(t=(t=n=(a=n=r=(r=(r=(r=(r=(r=(r=n=p(n)).replace(/(^\s*|\s*$)/gm,"")).replace(/\s*([\*$~^|]*=|[{};,>~]|!important\b)\s*/g,"$1")).replace(/([\[(:>\+])\s+/g,"$1")).replace(/\s+([\]\)>\+])/g,"$1")).replace(/\s+(:)(?![^\}]*\{)/g,"$1")).replace(/:(nth-child|nth-of-type|nth-last-child|nth-last-of-type)\(\s*([+-]?)\s*(.+?)\s*([+-]?)\s*(.*?)\s*\)/g,":$1($2$3$4$5)")).replace(/;}/g,"}")).replace(/([: ])#([0-9a-z])\2([0-9a-z])\3([0-9a-z])\4(?:([0-9a-z])\5)?(?=[; }])/ig,"$1#$2$3$4$5")).replace(/([: ])#([0-9a-z]{6})ff?(?=[; }])/ig,"$1#$2")).replace(/([: ])#([0-9a-z]{3})f?(?=[; }])/ig,"$1#$2"),s="(em|ex|%|px|cm|mm|in|pt|pc|ch|rem|vh|vw|vmin|vmax|vm)",f=RegExp(($="([:(, ])")+"(-?0*0(?:\\.0+)?)px"+(g="([ ,);}])"),"g"),l=l.replace(f,"$1$2$3"),f=RegExp($+"\\.0+"+s+"?"+g,"g"),l=l.replace(f,"$10$2$3"),f=RegExp($+"(-?[0-9]+\\.[0-9]+?)0+"+s+"?"+g,"g"),l=l.replace(f,"$1$2$3$4"),f=RegExp($+"(-?[0-9]+)\\.0+"+s+"?"+g,"g"),l=l.replace(f,"$1$2$3$4"),f=RegExp($+"(-?)0+([0-9]*\\.[0-9]+)"+s+"?"+g,"g"),l=l.replace(f,"$1$2$3$4$5"),f=RegExp($+"-?0+"+s+"?"+g,"g"),l=l.replace(f,"$10$2$3"))).replace(/^[^\{\};]+\{\s*\}/,"")).replace(/(\}|;)[^\{\};]+\{\s*\}/,"$1"))},unminify:function e(n){return c(),i(),n=u(n=(n=p(n)).split("	").join("    ").replace(/\s*{\s*/g," {\n    ").replace(/;\s*/g,";\n    ").replace(/,\s*/g,", ").replace(/[ ]*}\s*/g,"}\n").replace(/\}\s*(.+)/g,"}\n$1").replace(/\n    ([^:]+):\s*/g,"\n    $1: ").replace(/([A-z0-9\)])}/g,"$1;\n}"))}}}();
					if(btfy) scriptcss = CSSFormatter.unminify(scriptcss); else scriptcss = CSSFormatter.minify(scriptcss);
					return scriptcss;
				}
				function teternalcss(btfy){
					var externalcssbox = document.getElementById("emailotpauthn_mdfdextrnalcss_ta");
					var externalcsshdnbox = document.getElementById("hidden_mdfdextrnalcss");
					externalcsshdnbox.innerHTML = bmeternalcss(externalcssbox.value,btfy);
					externalcssbox.value = externalcsshdnbox.innerText;
				}
				function disableElems( elems, state ){
					for(var i=0; i<elems.length; i++){
						//*/
						if(!(elems[i].type == "checkbox")){
							if(elems[i].type == "select-one"){
								elems[i].disabled = state;
							} else if(elems[i].type == "button" || elems[i].type == "textarea" || elems[i].type == "color" || elems[i].type == "text" || elems[i].type == "number") {
								elems[i].readOnly = state;
							}
						}
						if(elems[i].type == "button" || elems[i].type == "checkbox" || elems[i].type == "textarea" || elems[i].type == "color" || elems[i].type == "text" || elems[i].type == "number") {
							if(state){
								elems[i].setAttribute("onclick", "return disablednote();");
							} else {
								if(elems[i].id=="srlkeyactbtn")
									elems[i].setAttribute("onclick", "document.getElementById('submit').click();");
								else if(elems[i].id=="activatefromemail")
									elems[i].setAttribute("onclick", "actvtfromemail();");
								else
									elems[i].setAttribute("onclick", "");
							}
						}
						//*/
						/*/
						if(elems[i].id == "notesmsgtable" || elems[i].id == "nmbuttondiv"){
							alert("idf");
						}
						if(elems[i].type == "checkbox"){
							if(state)
								elems[i].setAttribute("onclick", "return false;");
							else
								elems[i].setAttribute("onclick", "");
						} else if(elems[i].type == "select-one"){
							elems[i].disabled = state;
						} else {
							elems[i].readOnly = state;
						}
						//*/
					}
				}
				function tokenaddonchanged(){
					var isontokenaddon = "<?php echo esc_html($isontokenaddon); ?>";
					if(isontokenaddon.toLowerCase().localeCompare("checked") == 0){
						document.getElementById("emailotpauthn_isontokenaddon").checked = true;
					}else{
						document.getElementById("emailotpauthn_isontokenaddon").checked = false;
					}
				}

				function setupelmns(elemid="",tblid=""){
					if(elemid==""){
						var maintbl = document.getElementById('emailotpauthn_enable').checked;
						if(maintbl) activedeactivesection('emailotpauthn_enable','emailotpauthn_table');
						activedeactivesection('emailotpauthn_authentication','authentication_table');
						activedeactivesection('emailotpauthn_rgstrauthnticn','rgstrauthnticn_table');
						activedeactivesection('emailotpauthn_guestauthnticn','guestauthnticn_table');
						activedeactivesection('emailotpauthn_emailsettings','emailsettings_table');
						activedeactivesection('emailotpauthn_logination','logination_table');
						if(<?php if(($isExtremeCopy == boolval(strcasecmp($lkeycopy, "Extreme") * strcasecmp($lkeycopy, "Addon+"))) || (!$isExtremeCopy  && $isPrimeCopy == boolval(strcasecmp($lkeycopy, "Prime"))) || (!$isExtremeCopy  && !$isPrimeCopy && $isProCopy == boolval(strcasecmp($lkeycopy, "Pro")))) echo 1; else echo 0;?> == 1) {
							disablednote(<?php if(strcasecmp($lkeycopy, "Addon+")==0) echo 5; else echo 4;?>);
						} else if(maintbl) {
							if(! <?php echo esc_js($isactvfrmmail ? 'true' : 'false'); ?>) disablednote(1);
						} else {
							activedeactivesection('emailotpauthn_enable','emailotpauthn_table');
						}
					} else {
						activedeactivesection(elemid,tblid);
					}
				}
				window.onload = function() { 
					setupelmns();
					initelemstyles(0);
					initelemstyles(1);
					initelemstyles(2);
					initelemstyles(3);
					initpopbgstyles();
				};
				
				function opecdec2hex(percentage,dec2hex){
					if(dec2hex){
						percentage = Math.round(percentage);
						if(percentage < 0) percentage = 0;
						if(percentage > 100) percentage = 100;
						var decimalValue = (percentage * 2.55);
						if ((decimalValue % 1) > 0.49 && (decimalValue % 1) < 0.60) decimalValue = decimalValue + 0.1;
						decimalValue = Math.round(decimalValue);
						let hexString = decimalValue.toString(16);
						hexString = hexString.padStart(2, '0').toUpperCase();
						return hexString;
					} else {
						if( /^[a-zA-Z0-9]{2}$/.test( percentage ) ) {
							percentage = percentage.toUpperCase();
							var percentno = Number("0x".concat(percentage.toString()));
							percentno = Math.round(percentno/2.55);
							return percentno;
						} else {
							return 100;
						}
					}
				}
				
				function updatepreview() {
				  var eotpatitleslno = document.getElementById("eotpatitle").dataset.boxid;
				  var eotpapreview = document.getElementById('eotpapreview' + eotpatitleslno);
				  var eotpafontFamily = document.getElementById('eotpafontFamily').value;
				  var eotpafontSize = document.getElementById('eotpafontSize').value + "px";
				  var eotpafontWeight = document.getElementById('eotpafontWeight').value;
				  var eotpafontltrgap = document.getElementById('eotpafontltrgap').value + "px";
				  var eotpafontwrdgap = document.getElementById('eotpafontwrdgap').value + "px";
				  var eotpafontColor = document.getElementById('eotpafontColor').value;
				  var eotpafontbgColor = document.getElementById('eotpafontbgColor').value;
				  var eotpafontOpacity = opecdec2hex(document.getElementById('eotpafontOpacity').value,true);
				  var eotpabackOpacity = opecdec2hex(document.getElementById('eotpabackOpacity').value,true);
				  eotpafontColor = eotpafontColor.toString().concat(eotpafontOpacity.toString());
				  eotpafontbgColor = eotpafontbgColor.toString().concat(eotpabackOpacity.toString());

				  
				  eotpapreview.style.fontFamily = eotpafontFamily;
				  eotpapreview.style.fontSize  = eotpafontSize;
				  eotpapreview.style.fontWeight = eotpafontWeight;
				  eotpapreview.style.letterSpacing = eotpafontltrgap;
				  eotpapreview.style.wordSpacing = eotpafontwrdgap;
				  eotpapreview.style.color = eotpafontColor;
				  eotpapreview.style.backgroundColor = eotpafontbgColor;

				  var eotpastylcode = 'font-family:' + eotpafontFamily + '!important;color:' + eotpafontColor + ';font-size:' + eotpafontSize + ';font-weight:' + eotpafontWeight + '!important;letter-spacing:' + eotpafontltrgap + ';word-spacing:' + eotpafontwrdgap + ';';
				  var eotpabgcolorid = '';
				  var eotpatxtstylid = '';
				  if(eotpatitleslno == 0){
					eotpabgcolorid = 'emailotpauthn_headercolor';
					eotpatxtstylid = 'emailotpauthn_hedrxtstyle';
				  } else if(eotpatitleslno == 1){
					eotpabgcolorid = 'emailotpauthn_inptbxcolor';
					eotpatxtstylid = 'emailotpauthn_inptxtstyle';
				  } else if(eotpatitleslno == 2){
					eotpabgcolorid = 'emailotpauthn_buttoncolor';
					eotpatxtstylid = 'emailotpauthn_butnxtstyle';
				  } else if(eotpatitleslno == 3){
					eotpabgcolorid = 'emailotpauthn_bodybgcolor';
					eotpatxtstylid = 'emailotpauthn_bodyxtstyle';
				  }
				  document.getElementById(eotpabgcolorid).value = eotpafontbgColor;
				  document.getElementById(eotpatxtstylid).value = eotpastylcode;
				  //font-family:Verdana, Geneva, sans-serif;color:#000000;font-size:15px;font-weight:400;letter-spacing:0px;word-spacing:0px;
				  //$('pre').html($('#eotpafontColor').val());<div id="eotpacodview">uuuu</div>
				}
				function toggledsgnbox(slno,eotpattl,isreset=false){
					var eotpatitle = document.getElementById("eotpatitle");
					var eotpadsgnbox = document.getElementById("eotpadsgnbox");
					if(isreset) {
						slno = eotpatitle.dataset.boxid;
						resetelemstyles(slno);
					} else if(eotpatitle.innerText != eotpattl && eotpadsgnbox.style.display != "none"){
						setelemstyles(eotpatitle,slno,eotpattl);
					} else if(eotpatitle.innerText == eotpattl && eotpadsgnbox.style.display != "none"){
						eotpadsgnbox.style.display = "none";
					} else {
						setelemstyles(eotpatitle,slno,eotpattl);
						eotpadsgnbox.style.display = "table";
					}
				}
				function resetelemstyles(slno){
					var eotpapreview = document.getElementById('eotpapreview' + slno);
					//let txtstyl = "font-family:Verdana, Geneva, sans-serif;color:#000000;font-size:15px;font-weight:400;letter-spacing:0px;word-spacing:0px;";
					let txtstyl = eotpapreview.dataset.eotpatxtstyl;
					const txtstylary = txtstyl.split(";");
					var txtstylarry = [];
					txtstylary.forEach((crntelem) => { var aryprt = crntelem.split(":"); if(aryprt[0].length > 0) {txtstylarry[aryprt[0]] = aryprt[1];}});
					var txtstylcolor = "";
					var txtstylopec = "";
					var txtstylopecity = 100;

					document.getElementById('eotpafontFamily').value = txtstylarry['font-family'].replace("!important","");
					document.getElementById('eotpafontSize').value = txtstylarry['font-size'].replace("px","");
					document.getElementById('eotpafontWeight').value = txtstylarry['font-weight'].replace("!important","");
					document.getElementById('eotpafontltrgap').value = txtstylarry['letter-spacing'].replace("px","");
					document.getElementById('eotpafontwrdgap').value = txtstylarry['word-spacing'].replace("px","");
					txtstylcolor = txtstylarry['color'];
					if(txtstylcolor.length < 9) txtstylopec = "FF"; else txtstylopec = txtstylcolor.substr(7,2);
					txtstylcolor = txtstylcolor.substr(0,7);
					txtstylopecity = opecdec2hex(txtstylopec,false);
					document.getElementById('eotpafontColor').value = txtstylcolor;
					document.getElementById('eotpafontOpacity').value = txtstylopecity;
					txtstylcolor = eotpapreview.dataset.eotpabgcolor;
					if(txtstylcolor.length < 9) txtstylopec = "FF"; else txtstylopec = txtstylcolor.substr(7,2);
					txtstylcolor = txtstylcolor.substr(0,7);
					txtstylopecity = opecdec2hex(txtstylopec,false);
					document.getElementById('eotpafontbgColor').value = txtstylcolor;
					document.getElementById('eotpabackOpacity').value = txtstylopecity;
					updatepreview();
				}
				function setelemstyles(eotpatitle,slno,eotpattl){
					var eotpatitleslno = slno;
					var eotpapreview = document.getElementById('eotpapreview' + eotpatitleslno);
					eotpatitle.innerText = eotpattl;
					eotpatitle.dataset.boxid = slno;
					var precount = 0;
					var getcolors = '';
					getcolors = eotpapreview.style.color;
					if (getcolors == '') getcolors = 'rgb(0,0,0)';
					if(getcolors.includes("rgba")) precount = 5; else precount = 4;
					var txcolors = getcolors.substring(precount, getcolors.length-1).replace(' ', '').split(',');
					if(txcolors.length < 4 || isNaN(txcolors[3])) txcolors[3] = 1;
					getcolors = eotpapreview.style.backgroundColor;
					if (getcolors == '') getcolors = 'rgb(0,0,0)';
					if(getcolors.includes("rgba")) precount = 5; else precount = 4;
					var bgcolors = getcolors.substring(precount, getcolors.length-1).replace(' ', '').split(',');
					if(txcolors.length < 4 || isNaN(bgcolors[3])) bgcolors[3] = 1;
					var eotpafontFamily = document.getElementById('eotpafontFamily');
					var listeotpaff = document.getElementById('listeotpaff');

					eotpafontFamily.value = eotpapreview.style.fontFamily.replaceAll('"','');
					listeotpaff.value = eotpafontFamily.value;
					document.getElementById('eotpafontSize').value =  eotpapreview.style.fontSize.replace("px","");
					document.getElementById('eotpafontWeight').value = eotpapreview.style.fontWeight;
					document.getElementById('eotpafontltrgap').value = eotpapreview.style.letterSpacing.replace("px","");
					document.getElementById('eotpafontwrdgap').value = eotpapreview.style.wordSpacing.replace("px","");
					document.getElementById('eotpafontColor').value = rgbToHex(txcolors[0],txcolors[1],txcolors[2]);
					document.getElementById('eotpafontbgColor').value = rgbToHex(bgcolors[0],bgcolors[1],bgcolors[2]);
					document.getElementById('eotpafontOpacity').value = (txcolors[3] * 100);
					document.getElementById('eotpabackOpacity').value = (bgcolors[3] * 100);

				}
				function initelemstyles(slno){
					var eotpapreview = document.getElementById('eotpapreview' + slno);
					let txtstyl = eotpapreview.dataset.eotpatxtstyl;
					const txtstylary = txtstyl.split(";");
					var txtstylarry = [];
					txtstylary.forEach((crntelem) => { var aryprt = crntelem.split(":"); if(aryprt[0].length > 0) {txtstylarry[aryprt[0]] = aryprt[1];}});
					
					//prompt("",txtstylarry['font-family']+txtstyl+eotpapreview.dataset.eotpabgcolor);
					eotpapreview.style.fontFamily = txtstylarry['font-family'].replace("!important","");
					eotpapreview.style.fontSize  = txtstylarry['font-size'];
					eotpapreview.style.fontWeight = txtstylarry['font-weight'].replace("!important","");
					eotpapreview.style.letterSpacing = txtstylarry['letter-spacing'];
					eotpapreview.style.wordSpacing = txtstylarry['word-spacing'];
					eotpapreview.style.color = txtstylarry['color'];
					eotpapreview.style.backgroundColor = eotpapreview.dataset.eotpabgcolor;
				}
				function initpopbgstyles(){
					var txtstylopec = "";
					var txtstylopecity = 100;
					var txtstylcolor = "<?php echo esc_html($poppbgcolor); ?>";
					if(txtstylcolor.length < 9) txtstylopec = "80"; else txtstylopec = txtstylcolor.substr(7,2);
					txtstylcolor = txtstylcolor.substr(0,7);
					txtstylopecity = opecdec2hex(txtstylopec,false);
					document.getElementById('eotpapopbackcolor').value = txtstylcolor;
					document.getElementById('eotpapopbackOpacity').value = txtstylopecity;
				}
				function rgbToHex(r, g, b) {
					return "#" + (1 << 24 | r << 16 | g << 8 | b).toString(16).slice(1);
				}
				function resetdefaultvals(){
					var usrspns = confirm('Are you sure to DELETE all the settings.?');
					document.getElementById('emailotpauthn_resetdefaults').value = (usrspns?1:0);
					return usrspns;
				}
				function updatebgcolor(){
					var eotpapopbackcolor = document.getElementById('eotpapopbackcolor').value;
					var eotpapopbackOpacity = opecdec2hex(document.getElementById('eotpapopbackOpacity').value,true);
					var poppbgcolor = eotpapopbackcolor.toString().concat(eotpapopbackOpacity.toString());
					document.getElementById('emailotpauthn_poppbgcolor').value = poppbgcolor;
				}
				function changenmbutton(){
					var nmbuttondiv = document.getElementById('nmbuttondiv');
					nmbuttondiv.innerText = "Confirm The Changes";
					nmbuttondiv.style.background = "#ffdd99";
				}
				function operateinputvals_a(){
					var frmtogglstyls = document.getElementById('emailotpauthn_frmtogglstyls');
					var iscornrstyl = document.getElementById('iscornrstyl');
					var isshortbuttons = document.getElementById('isshortbuttons');
					var hideautofileml = document.getElementById('hideautofileml');
					var isoneinputbox = document.getElementById('isoneinputbox');
					var checkkeyvals = {[iscornrstyl.id]:(iscornrstyl.checked?1:0),[isshortbuttons.id]:(isshortbuttons.checked?1:0),[hideautofileml.id]:(hideautofileml.checked?1:0),[isoneinputbox.id]:(isoneinputbox.checked?1:0)};
					frmtogglstyls.value = php_serialize(checkkeyvals);
				}
				function modifynoticentext(){
					var maintbl = document.getElementById('emailotpauthn_enable').checked;
					if(maintbl){
						var nmbuttondiv = document.getElementById('nmbuttondiv');
						if(nmbuttondiv.innerText.toUpperCase() == "Confirm The Changes".toUpperCase()){
							var notesmsgtable = document.getElementById('notesmsgtable');
							var notesmsgtexts = "";
							for (i = 1; i < notesmsgtable.rows.length; i++) {
								notesmsgtexts = notesmsgtexts + notesmsgtable.rows[i].cells[3].textContent.replace("#-ntbreak-#", "");
								if(i < (notesmsgtable.rows.length-1)) notesmsgtexts = notesmsgtexts + "#-ntbreak-#";
							}
							document.getElementById('emailotpauthn_formnoticentxt').value = notesmsgtexts;
							nmbuttondiv.innerText = "Save The Changes";
							nmbuttondiv.style.background = "#99ffff";
						} else if(nmbuttondiv.innerText.toUpperCase() == "Save The Changes".toUpperCase()){
							nmbuttondiv.disabled = true;
							nmbuttondiv.innerText = "Modifing...";
							nmbuttondiv.style.background = "#bbbbbb";
							document.getElementById('submit').click();
						} else if(nmbuttondiv.innerText.toUpperCase() == "Modify Notes & Messages".toUpperCase()){
							nmbuttondiv.innerText = "Edit Phrase to Modify Them";
						} else if(nmbuttondiv.innerText.toUpperCase() == "Edit Phrase to Modify Them".toUpperCase()){
							nmbuttondiv.innerText = "Modify Notes & Messages";
						}
					} else {
						disablednote();
					}
					
				}
				function php_serialize(e){var i="";if("object"==typeof e){if(e instanceof Array){for(var a in i="a:",tmpstring="",count=0,e)tmpstring+=php_serialize(a),tmpstring+=php_serialize(e[a]),count++;i+=count+":{",i+=tmpstring,i+="}"}else if(e instanceof Object){for(var a in"[object Object]"==(classname=e.toString())&&(classname="StdClass"),i="a:",tmpstring="",count=0,e)tmpstring+=php_serialize(a),tmpstring+=php_serialize(e[a]),count++;i+=count+":{"+tmpstring+"}"}}else switch(typeof e){case"number":e-Math.floor(e)!=0?i+="d:"+e+";":i+="i:"+e+";";break;case"string":i+="s:"+e.length+':"'+e+'";';break;case"boolean":e?i+="b:1;":i+="b:0;"}return i}
			</script>
			<style>
				.block { display: table; }
				.row   { display: table-row; width: 100%; height: 25px;}
				.cell { display: table-cell; width: 50%; cursor:pointer;}
				.fontbox { max-width:60px; min-height:25px!important; max-height:25px!important; line-height:1!important; }
				.font0cell { padding:0px!important; text-align:center; }
				.font5cell { padding:5px!important; text-align:center; }
				.sampletxt { border:1px solid maroon; cursor: pointer; padding:10px; }
				.smpltxttd { text-align:center;padding:0px!important;padding-right:10px!important;word-wrap:break-word; }
			</style>
			<div class="first emailotpauthn-tab" id="div-emailotpauthn-general">
				<table class="form-table">  
				<tr>
				<td style="vertical-align:top;"><table width="100%">
					<tr valign="top">
						<th><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns()" name="emailotpauthn_enable" id="emailotpauthn_enable" <?php checked(get_fix_option('emailotpauthn_enable',0),1); ?> /> <label for="emailotpauthn_enable"><?php esc_html_e("Enable Email OTP Authenticator","email-otp-authenticator"); ?><?php echo $PluginMode; ?></label></div><div style="margin-left:40px;color:#009999;"><?php $supporting_sentence = esc_html__("Watch this setup instruction video. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Watch this","email-otp-authenticator"); ?> <a href="https://youtu.be/6CdEEWjDP6c" target="_blank"style="color:#000999;font-size:small;text-decoration:none;"><?php esc_html_e("setup video","email-otp-authenticator"); ?></a> <?php esc_html_e("and","email-otp-authenticator"); ?> <a href="https://www.youtube.com/playlist?list=PLejxSgaAF5HT237fJbvbmG-_GcIdZLtiF" target="_blank"style="color:#000999;font-size:small;text-decoration:none;"><?php esc_html_e("tutorials","email-otp-authenticator"); ?></a></div></th><th style="text-align:right;"><?php if($showextremedemo && (! $isExtremeCopy || $isLiteCopy)) echo '<div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_extremedemo" id="emailotpauthn_extremedemo" ' . checked(get_fix_option('emailotpauthn_extremedemo',0),1,false) . ' > <label for="emailotpauthn_extremedemo" style="color:#666666;">'.esc_html__("Activate Addon+Prime Service.","email-otp-authenticator").'</label></div><label style="color:#009999;font-size:small;cursor:pointer;" onclick="disablednote(6);">'.esc_html__("What is Addon+Prime Service ?","email-otp-authenticator").'</label>'; ?></th>
					</tr>
					<tr valign="top">
						<td style="position:relative;" colspan="2">
						<div id="warnmsgdiv" align="center" style="position:absolute;width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.6);display:none;z-index:99;left:0%;top:0%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;" onclick="hidethis(this)"><h1 id="warnmsgttl" style="color:white;margin-top:100px;"></h1><br><big id="warnmsgtxt"></big></div>
						<table id="emailotpauthn_table" width="100%">
							<tr valign="top" style="background-color:#FF7788;">
								<td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table width="100%">
								<?php if($eotpa_spage == 0){ ?> 
									<tr><td class="tab <?php if($isProCopy) echo 'activetab'; ?>" onclick="opensetting(this, 'general')" style="background-color:#FF9988;"><h1><?php esc_html_e("General","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="opensetting(this, 'layout')" style="background-color:#FF9988;"><h1><?php esc_html_e("Layout","email-otp-authenticator"); ?></h1></td><td class="tab <?php if(! $isProCopy) echo 'activetab'; ?>" onclick="opensetting(this, 'login')" style="background-color:#FF9988;"><h1><?php esc_html_e("Login","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="opensetting(this, 'verify')" style="background-color:#FF9988;"><h1><?php esc_html_e("Ratify User","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="opensetting(this, 'register')" style="background-color:#FF9988;"><h1><?php esc_html_e("Register","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="opensetting(this, 'vguest')" style="background-color:#FF9988;"><h1><?php esc_html_e("Ratify Guest","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="opensetting(this, 'email')" style="background-color:#FF9988;"><h1><?php esc_html_e("Email","email-otp-authenticator"); ?></h1></td></tr>
								<?php } elseif($eotpa_spage == 1){ ?>
									<tr><td class="tab activetab" onclick="opensetting(this, 'integration')" style="background-color:#FF9988;"><h1><?php esc_html_e("Integration","email-otp-authenticator"); ?></h1></td></tr>
								<?php } elseif($eotpa_spage == 2){ ?>
									<tr><td class="tab activetab" onclick="opensetting(this, 'snippets')" style="background-color:#FF9988;"><h1><?php esc_html_e("Snippets","email-otp-authenticator"); ?></h1></td></tr>
								<?php } ?> 
								</table></td>
							</tr>
							<tr class="tabcontent general"><td width="100%" colspan="2" style="padding:0px 0px 0px 0px;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2" style="padding: 20px 0px 0px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Automate","email-otp-authenticator"); ?></h3></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_firelimit"><?php esc_html_e("Send Max","email-otp-authenticator"); ?> </label>&#9;<input type="number" value="<?php echo esc_js( $firelimit ); ?>" name="emailotpauthn_firelimit" id="emailotpauthn_firelimit" min="0" max="99"/> <?php esc_html_e("Times","email-otp-authenticator"); ?><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></pre></th><td width="60%"><?php esc_html_e("Maximum number of attempts to send email with OTP within the period described in minutes below. Put 0 for unlimited, max 99 times.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_duralimit"><?php esc_html_e("Within","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $duralimit ); ?>" name="emailotpauthn_duralimit" id="emailotpauthn_duralimit" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></pre></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this time the above OTP sending limit will be reset at 0 to restart the counting. Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_validfor"><?php esc_html_e("Valid for","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $validfor ); ?>" name="emailotpauthn_validfor" id="emailotpauthn_validfor" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></pre></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this period, the OTP will be expired. Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_rtryatmptlimit"><?php esc_html_e("Retry Limit","email-otp-authenticator"); ?> </label>&#9;<input type="number" value="<?php echo esc_js( $rtryatmptlimit ); ?>" name="emailotpauthn_rtryatmptlimit" id="emailotpauthn_rtryatmptlimit" min="0" max="99"/> <?php esc_html_e("Attempts","email-otp-authenticator"); ?></pre></th><td width="60%"><?php esc_html_e("Maximum number of attempts to enter wrong digits for one received OTP. Put 0 for unlimited, max 99 times.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding: 20px 0px 15px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Regulate","email-otp-authenticator"); ?><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;font-size:12px;"> Prime</sup>'; ?></h3></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_redirectfor2fa" id="emailotpauthn_redirectfor2fa" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_redirectfor2fa',0),1); ?> /> <label for="emailotpauthn_redirectfor2fa"><?php esc_html_e("Two-factor authentication (2FA)","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to activate the OTP verification service after password authentication for Login and Registration.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 15px 0px 15px 20px;"><label for="emailotpauthn_redirect2faurl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Login or Registration for 2FA","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo esc_url( $redirect2faurl ); ?>" name="emailotpauthn_redirect2faurl" id="emailotpauthn_redirect2faurl"  size="40"/></th><td width="60%"><?php esc_html_e("Define URL to redirect users for 2FA OTP verification after successful loging or registration.","email-otp-authenticator"); ?><br><?php esc_html_e("Enter 'http://SelfHost' here to redirect to the same page after the password validation.","email-otp-authenticator"); ?><br><b><?php esc_html_e("Insert the 2FA ShortCode","email-otp-authenticator"); ?></b> <?php esc_html_e("as described in INTEGRATION page to apply these settings.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_the2fatoadmins" id="emailotpauthn_the2fatoadmins" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_the2fatoadmins',0),1); ?> /> <label for="emailotpauthn_the2fatoadmins"><?php esc_html_e("Apply the 2FA to admins","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to apply the 2FA OTP verification service to the WordPress adminstrators as well.","email-otp-authenticator"); ?><br><b><?php esc_html_e("Beware :","email-otp-authenticator"); ?></b> <?php esc_html_e("By enabling this, website admins may be blocked outside the WordPress dashboard.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_generateotplog" id="emailotpauthn_generateotplog" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_generateotplog',0),1); ?> /> <label for="emailotpauthn_generateotplog"><?php esc_html_e("Generate OTP Attempts Log","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to generate the OTP attempts detiail and create the log to review.","email-otp-authenticator"); ?><br/><?php $supporting_sentence = esc_html__("See the available Log. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("See the","email-otp-authenticator"); ?> <a href="admin.php?page=log-email-otp-authenticator" target="_blank" style="text-decoration:none;color:#990000;"><?php esc_html_e("available Log","email-otp-authenticator"); ?></a>.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 15px 10px 30px 20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_cleanaftrdays"><?php $supporting_sentence = esc_html__("Wipe in 2 days. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Wipe in","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $cleanaftrdays ); ?>" name="emailotpauthn_cleanaftrdays" id="emailotpauthn_cleanaftrdays" min="0" max="99"/> <?php esc_html_e("Days","email-otp-authenticator"); ?></pre></th><td width="60%" style="padding: 15px 10px 30px 10px;"><?php esc_html_e("The duration, in days. After this period, log details and scrap left by Guest Users in the incomplete process of OTP verification will be wiped out from the database. Put 0 to deactivate, max 99 days.","email-otp-authenticator"); ?></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent layout"><td width="100%" colspan="2" style="padding:0px 0px 0px 0px;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2" style="padding: 20px 0px 5px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Template","email-otp-authenticator"); ?></h3></td>
								</tr>
								<tr valign="top">
								<td width="100%" style="position:relative;padding:0;" colspan="2"><table width="100%" border="0" style="table-layout:fixed;min-height:220px;">
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Headers","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview0" class="sampletxt" onclick="toggledsgnbox(0,'Headers')" data-eotpabgcolor="<?php echo esc_js( $headercolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $hedrxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $headercolor ); ?>" name="emailotpauthn_headercolor" id="emailotpauthn_headercolor" /><input type="hidden" value="<?php echo esc_js( $hedrxtstyle ); ?>" name="emailotpauthn_hedrxtstyle" id="emailotpauthn_hedrxtstyle" /></td><td width="16%" rowspan="4" style="padding:0px;">
									<table id="eotpadsgnbox" width="100%" style="background-color:#ddffff;table-layout:fixed;padding:0px;border:1px solid #00bbbb;border-collapse:collapse;display:none;">
									<tr valign="top">
									<td width="50%" style="position:relative;font-size:1.2em;font-weight:600;padding:5px;text-align:right;"><div id="eotpatitle" data-boxid="0">Headers</div></td><td width="50%" style="padding:5px;text-align:right;"><button style="color:#000;height:20px;background-color:#0dfde4;border-color:#0dfde4;line-height:0px;cursor:pointer;" onclick="toggledsgnbox(0,'',true);return false;"><?php esc_html_e("Reset","email-otp-authenticator"); ?></button></td>
									</tr>
									<tr valign="top">
									<td width="100%" class="font0cell" colspan="2"><?php esc_html_e("Family:","email-otp-authenticator"); ?> <div style="display:inline-block;width:100px;height:25px;position:relative;vertical-align:middle;"><input id="eotpafontFamily" style="position:absolute;z-index:2;max-width:100px;left:0px;top:0px;" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()" onfocus="javascript:{document.getElementById('listeotpaff').showPicker();}" onmousedown="javascript:{document.getElementById('listeotpaff').showPicker();}">
									<select id="listeotpaff" class="fontbox" style="position:absolute;z-index:1;max-width:100px;left:0px;top:0px;" onchange="javascript:{document.getElementById('eotpafontFamily').value=this.value;updatepreview();}">
										<option value="Georgia, serif" style="font-family:Georgia, serif">Georgia</option>
										<option value="Calibri, serif" style="font-family:Calibri, serif">Calibri</option>
										<option value="Palatino Linotype, Book Antiqua, Palatino, serif" style="font-family:&quot;Palatino Linotype&quot;, &quot;Book Antiqua&quot;, Palatino, serif">Palatino</option>
										<option value="Times New Roman, Times, serif" style="font-family:&quot;Times New Roman&quot;, Times, serif">Times New Roman</option>
										<option value="Arial, Helvetica, sans-serif" style="font-family:Arial, Helvetica, sans-serif">Arial</option>
										<option value="Arial Black, Gadget, sans-serif" style="font-family:&quot;Arial Black&quot;, Gadget, sans-serif">Arial Black</option>
										<option value="Comic Sans MS, cursive, sans-serif" style="font-family:&quot;Comic Sans MS&quot;, cursive, sans-serif">Comic Sans</option>
										<option value="Impact, Charcoal, sans-serif" style="font-family:Impact, Charcoal, sans-serif">Impact</option>
										<option value="Lucida Sans Unicode, Lucida Grande, sans-serif" style="font-family:&quot;Lucida Sans Unicode&quot;, &quot;Lucida Grande&quot;, sans-serif">Lucida Sans</option>
										<option value="Tahoma, Geneva, sans-serif" style="font-family:Tahoma, Geneva, sans-serif">Tahoma</option>
										<option value="Trebuchet MS, Helvetica, sans-serif" style="font-family:&quot;Trebuchet MS&quot;, Helvetica, sans-serif">Trebuchet</option>
										<option value="Verdana, Geneva, sans-serif" style="font-family:Verdana, Geneva, sans-serif">Verdana</option>
										<option value="Courier New, Courier, monospace" style="font-family:&quot;Courier New&quot;, Courier, monospace">Courier</option>
										<option value="Lucida Console, Monaco, monospace" style="font-family:&quot;Lucida Console&quot;, Monaco, monospace">Lucida Console</option>
									</select></div>
									</td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font5cell"><?php esc_html_e("Size:","email-otp-authenticator"); ?><br><input id="eotpafontSize" type="number" min="0" max="99" value="14" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()"/></td><td width="50%" class="font5cell"><?php esc_html_e("Weight:","email-otp-authenticator"); ?><br><input id="eotpafontWeight" type="number" min="100" max="900" step="100" value="400" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()"/></td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font0cell"><?php esc_html_e("Ltr Gap:","email-otp-authenticator"); ?><br><input id="eotpafontltrgap" type="number" min="-5" max="5" step="0.1" value="0" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()"/></td><td width="50%" class="font0cell"><?php esc_html_e("Wrd Gap:","email-otp-authenticator"); ?><br><input id="eotpafontwrdgap" type="number" min="-5" max="5" step="0.1" value="0" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()"/></td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font5cell" ><?php esc_html_e("Text:","email-otp-authenticator"); ?><br><input type="color" value="#000000" id="eotpafontColor" onchange="updatepreview()" oninput="updatepreview()" /></td><td width="50%" class="font5cell"><?php esc_html_e("Back:","email-otp-authenticator"); ?><br><input type="color" value="#ffffff" id="eotpafontbgColor" onchange="updatepreview()" oninput="updatepreview()" /></td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font0cell" style="padding-bottom:7px !important;"><?php esc_html_e("Opacity:","email-otp-authenticator"); ?><br><input id="eotpafontOpacity" type="number" min="0" max="100" step="1" value="100" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()"/></td><td width="50%" class="font0cell" style="padding-bottom:7px !important;"><?php esc_html_e("Opacity:","email-otp-authenticator"); ?><br><input id="eotpabackOpacity" type="number" min="00" max="100" step="1" value="100" class="fontbox" onchange="updatepreview()" onkeyup="updatepreview()"/></td>
									</tr>
									</table>
										</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the title bar background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Inputs","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview1" class="sampletxt" onclick="toggledsgnbox(1,'Inputs')" data-eotpabgcolor="<?php echo esc_js( $inptbxcolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $inptxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $inptbxcolor ); ?>" name="emailotpauthn_inptbxcolor" id="emailotpauthn_inptbxcolor" /><input type="hidden" value="<?php echo esc_js( $inptxtstyle ); ?>" name="emailotpauthn_inptxtstyle" id="emailotpauthn_inptxtstyle" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the input box background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Buttons","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview2" class="sampletxt" onclick="toggledsgnbox(2,'Buttons')" data-eotpabgcolor="<?php echo esc_js( $buttoncolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $butnxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $buttoncolor ); ?>" name="emailotpauthn_buttoncolor" id="emailotpauthn_buttoncolor" /><input type="hidden" value="<?php echo esc_js( $butnxtstyle ); ?>" name="emailotpauthn_butnxtstyle" id="emailotpauthn_butnxtstyle" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the button background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Body","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview3" class="sampletxt" onclick="toggledsgnbox(3,'Body')" data-eotpabgcolor="<?php echo esc_js( $bodybgcolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $bodyxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $bodybgcolor ); ?>" name="emailotpauthn_bodybgcolor" id="emailotpauthn_bodybgcolor" /><input type="hidden" value="<?php echo esc_js( $bodyxtstyle ); ?>" name="emailotpauthn_bodyxtstyle" id="emailotpauthn_bodyxtstyle" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the body background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
								</table></td></tr>
								<tr valign="top">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Border","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;&ensp;&ensp;<?php esc_html_e("Color:","email-otp-authenticator"); ?>&nbsp;<input name="emailotpauthn_frmbrdrcolr" id="emailotpauthn_frmbrdrcolr" type="color" value="<?php echo esc_js( $frmbrdrcolr ); ?>" style="block-size:25px;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;<?php esc_html_e("Width:","email-otp-authenticator"); ?>&nbsp;<input name="emailotpauthn_frmbrdrwdth" id="emailotpauthn_frmbrdrwdth" type="number" min="00" max="50" step="1" value="<?php echo esc_js( $frmbrdrwdth ); ?>" class="fontbox" style="position:absolute;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;px</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the form border color and width of the authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Put width 0 to remove the border, and max 50 px.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Backdrop","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;<?php esc_html_e("Color:","email-otp-authenticator"); ?>&nbsp;<input id="eotpapopbackcolor" type="color" value="<?php echo esc_js( $eotpapopbackcolor ); ?>" onchange="updatebgcolor()" onkeyup="updatebgcolor()" style="block-size:25px;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;&ensp;<?php esc_html_e("Opacity:","email-otp-authenticator"); ?>&nbsp;<input id="eotpapopbackOpacity" type="number" min="00" max="100" step="1" value="<?php echo esc_js( $eotpapopbackOpacity ); ?>" class="fontbox" onchange="updatebgcolor()" onkeyup="updatebgcolor()" style="position:absolute;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;%<input type="hidden" value="<?php echo esc_js( $poppbgcolor ); ?>" name="emailotpauthn_poppbgcolor" id="emailotpauthn_poppbgcolor" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the back layer color and opacity of the popup authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Blur","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;<?php esc_html_e("Form:","email-otp-authenticator"); ?>&nbsp;<input type="number" class="fontbox" value="<?php echo esc_js( $poppboxblur ); ?>" name="emailotpauthn_poppboxblur" id="emailotpauthn_poppboxblur" min="0" max="100"/> %&nbsp;&nbsp;&nbsp;&nbsp;<?php esc_html_e("Backdrop:","email-otp-authenticator"); ?>&nbsp;<input type="number" class="fontbox" value="<?php echo esc_js( $popupbgblur ); ?>" name="emailotpauthn_popupbgblur" id="emailotpauthn_popupbgblur" min="0" max="100"/> %</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the blur effect for the box and background of the popup authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Put 0 to deactivate, max 100 %. The blur feature is not supported in older browsers.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding: 20px 0px 5px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Gesture","email-otp-authenticator"); ?></h3></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="iscornrstyl" onchange="operateinputvals_a()" <?php checked($iscornrstyl,1); ?> > <label for="iscornrstyl"><?php esc_html_e("Display Sharp Corners theme","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to display boxes and frames with sharp corner in authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="isshortbuttons" onchange="operateinputvals_a()" <?php checked($isshortbuttons,1); ?> > <label for="isshortbuttons"><?php esc_html_e("Display Short Width Buttons","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to display buttons with minimum width in the authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="hideautofileml" onchange="operateinputvals_a()" <?php checked($hideautofileml,1); ?> > <label for="hideautofileml"><?php esc_html_e("Hide Autofill Email Checkbox","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to hide the 'Autofill my email' checkbox in the authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 20px 0px 30px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="isoneinputbox" onchange="operateinputvals_a()" <?php checked($isoneinputbox,1); ?> > <label for="isoneinputbox"><?php esc_html_e("Display single textbox for 6 digit OTP","email-otp-authenticator"); ?></label></div></th><td width="60%" style="padding: 15px 10px 30px 10px;"><?php esc_html_e("Enable this option to display single input box for 6 digit OTP in authentication dialog box.","email-otp-authenticator"); ?><br/><?php esc_html_e("Disable this option to display 6 separate input boxes for 6 digit OTP.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 20px 0px 0px 20px;"><?php esc_html_e("Form Notes & Messages:","email-otp-authenticator"); ?></th><td width="60%" style="padding: 15px 10px 0px 10px;"><?php esc_html_e("These texts and messages are used in OTP authentication dialog boxes or other user interfaces.","email-otp-authenticator"); ?><br><?php esc_html_e("Modify the PHRASES to your preferred language or sentence if needed.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td width="100%" colspan="2" style="padding: 10px 30px 0px 20px;">
									<style>.nmtbl{color:#000!important;display:block;height:400px!important;max-height:400px!important;overflow-y:scroll!important;border-spacing:0px;}.nmtr:nth-child(even){background-color:#dddddd;}.nmtr{height:20px;}.nmth{position:sticky;top:0;z-index:1;background:#bbb;}.nmtd{padding:2px 5px !important;}.nmtdf{width:4%;}.nmtds{width:40%;}.nmtdm{width:16%;}#nmbuttondiv{font-weight:bold;font-size:1em;display:inline-block;color:blue;border:1px solid #CCC;background:#ccf;box-shadow: 0 0 5px -1px rgba(0,0,0,0.2);cursor:pointer;vertical-align:middle;width:100%;padding:5px;text-align:center;}#nmbuttondiv:active{color:maroon;background:#f9f;box-shadow: 0 0 5px -1px rgba(0,0,0,0.6);}</style>
									<table width="100%" border="1px solid #000000" class="nmtbl" id="notesmsgtable">
										<tr class="nmtr"><th class="nmth nmtd nmtds">SL</th><th class="nmth nmtd nmtds">Module</th><th class="nmth nmtd nmtdm">Category</th><th class="nmth nmtd nmtds">Phrase</th></tr>
										<?php 
										global $formtexts;
										emailotpauthn_formtexts();
										if(isset($formtexts) && !empty($formtexts)){
											for ($nodx = 0; $nodx <= count($formtexts); $nodx++) {
												if(isset($formtexts[$nodx][0]) && !empty($formtexts[$nodx][0]) && isset($formtexts[$nodx][1]) && !empty($formtexts[$nodx][1]) && isset($formtexts[$nodx][2]) && !empty($formtexts[$nodx][2])){
													?>
													<tr class="nmtr"><td class="nmtd nmtdf"><?php echo str_pad($nodx,2,"0",STR_PAD_LEFT); ?></td><td class="nmtd nmtds"><?php echo $formtexts[$nodx][0]; ?></td><td class="nmtd nmtdm"><?php echo $formtexts[$nodx][1]; ?></td><td class="nmtd nmtds nmecells" contenteditable  oninput="changenmbutton()"><?php echo $formtexts[$nodx][2]; ?></td></tr>
													<?php
												}
											}
										}
										?>
									</table>
									</td>
								</tr>
								<tr valign="top"><td width="100%" colspan="2" style="padding: 10px 40px 30px 20px;">
									<input type="hidden" value="<?php echo esc_js( $frmtogglstyls ); ?>" name="emailotpauthn_frmtogglstyls" id="emailotpauthn_frmtogglstyls" />
									<input type="hidden" value="<?php echo esc_js( $formnoticentxt ); ?>" name="emailotpauthn_formnoticentxt" id="emailotpauthn_formnoticentxt" />
									<div id="nmbuttondiv" onclick="modifynoticentext()">Modify Notes & Messages</div>
								</td></tr>
							</table></td></tr>
							<tr class="tabcontent login"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_logination','logination_table')" name="emailotpauthn_logination" id="emailotpauthn_logination" <?php checked(get_fix_option('emailotpauthn_logination',0),1); ?> /> <label for="emailotpauthn_logination"><?php esc_html_e("Activate Login Panel","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("For Registered Users Only. Activate to allow users to login only with OTP.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="logination_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_redirectaftrlogin" id="emailotpauthn_redirectaftrlogin" <?php checked(get_fix_option('emailotpauthn_redirectaftrlogin',0),1); ?> /> <label for="emailotpauthn_redirectaftrlogin"><?php esc_html_e("Redirect users after successful Log in.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect users to the URL defined below after successful log-in.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_redirect_url"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Login","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo esc_url( $redirecturl ); ?>" name="emailotpauthn_redirect_url" id="emailotpauthn_redirect_url"  size="40"/></th><td width="60%"><?php esc_html_e("Define url to redirect after logged in with OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent verify"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_authentication','authentication_table')" name="emailotpauthn_authentication" id="emailotpauthn_authentication" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_authentication',0),1); ?> /> <label for="emailotpauthn_authentication"><?php esc_html_e("Activate User Verification Panel","email-otp-authenticator"); ?></label><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></div></th><td width="60%"><?php esc_html_e("For Registered Users Only. Activate to verify users to access any permissible data even without login.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="authentication_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_askuseremail" id="emailotpauthn_askuseremail" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_askuseremail',0),1); ?> /> <label for="emailotpauthn_askuseremail"><?php esc_html_e("Ask users to re-enter their email ID.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to ask logged in users to enter their email ID to verify. Disable this option to auto-fill logged in user email ID that are unable to be viewed or edited.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_wrongotplogout" id="emailotpauthn_wrongotplogout" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_wrongotplogout',0),1); ?> /> <label for="emailotpauthn_wrongotplogout"><?php esc_html_e("Log out the user with wrong OTP.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to log out and redirect the logged in users to the URL defined below after the number of incorrect OTP attempts is exceeded.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_redirect_out"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Logout","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo esc_url( $redirectout ); ?>" name="emailotpauthn_redirect_out" id="emailotpauthn_redirect_out"  size="40"/></th><td width="60%"><?php esc_html_e("Define url to redirect after logged out when wrong OTP attempts exceeded.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_mmbrvrfynrdrct" id="emailotpauthn_mmbrvrfynrdrct" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_mmbrvrfynrdrct',0),1); ?> /> <label for="emailotpauthn_mmbrvrfynrdrct"><?php esc_html_e("Redirect users after verification","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect the users to the URL defined below after successful OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrvrfrdcturl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Verification","email-otp-authenticator"); ?></small></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $mmbrvrfrdcturl ); ?>" name="emailotpauthn_mmbrvrfrdcturl" id="emailotpauthn_mmbrvrfrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the URL to redirect users after successful OTP verification.","email-otp-authenticator"); ?> <b><?php esc_html_e("Home page can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_mmbristokenkey" id="emailotpauthn_mmbristokenkey" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_mmbristokenkey',0),1); ?> /> <label for="emailotpauthn_mmbristokenkey"><?php esc_html_e("Lock the redirected URL with token key","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php esc_html_e("Enable this option to add a token key to the above redirected URL to identify the members on your page and Lock the page for non-registered or non-verified users.","email-otp-authenticator"); ?> <b><?php esc_html_e("Admin can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrofrdcturls"><?php esc_html_e("URL List to Lock","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated URLs","email-otp-authenticator"); ?>)</small><sup style="color:#770044;"> P. A.*</sup></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_mmbrofrdcturls" id="emailotpauthn_mmbrofrdcturls"/><?php echo esc_html( $mmbrofrdcturls ); ?></textarea></th><td width="60%"><?php esc_html_e("Define the comma(,) separated URLs here to Lock the pages with the above redirected URL.","email-otp-authenticator"); ?><br><?php esc_html_e("The valid token key will be included in the COOKIES for these locked URLs on your pages.","email-otp-authenticator"); ?><br><?php esc_html_e("The part of URL as https://, http://, www. and URL parameters will be ignored here.","email-otp-authenticator"); ?><br><?php printf( esc_html__("You can use %1\$s wildcards %2\$s (see email tab) as %1\$s ? * %2\$s here.","email-otp-authenticator"),"<b>","</b>"); ?> E.g.: domain.com/xyz??/,domain.com/* <?php esc_html_e("etc.","email-otp-authenticator"); ?><br/><?php esc_html_e("The text 'Login' cannot be filtered by wildcards.","email-otp-authenticator"); ?> <i><?php esc_html_e("Use addon support code for other customization.","email-otp-authenticator"); ?></i></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_tokenvlidfrmbr"><?php $supporting_sentence = esc_html__("Valid for 5 minutes. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Valid for","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $tokenvlidfrmbr ); ?>" name="emailotpauthn_tokenvlidfrmbr" id="emailotpauthn_tokenvlidfrmbr" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?><sup style="color:#770044;"> P. A.*</sup></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this period, the token key will be expired and the URL/page can not be re-visited or reload with the same token key. Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_excldlogdinmbr" id="emailotpauthn_excldlogdinmbr" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_excldlogdinmbr',0),1); ?> /> <label for="emailotpauthn_excldlogdinmbr"><?php esc_html_e("Exclude the Logged in users.","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php esc_html_e("Enable this option to unlock the Locked URLs/pages for Logged in users.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrrjtrdcturl"><?php printf( esc_html__("URL to divert %1\$s the members with invalid token key %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $mmbrrjtrdcturl ); ?>" name="emailotpauthn_mmbrrjtrdcturl" id="emailotpauthn_mmbrrjtrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the url to divert the users visited the above redirected URL with invalid token key.","email-otp-authenticator"); ?><br><?php esc_html_e("Leave blank to divert to the home page. Don't put any of the above Locked URLs here.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent register"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_rgstrauthnticn','rgstrauthnticn_table')" name="emailotpauthn_rgstrauthnticn" id="emailotpauthn_rgstrauthnticn" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrauthnticn',0),1); ?> /> <label for="emailotpauthn_rgstrauthnticn"><?php esc_html_e("Activate Registration Panel","email-otp-authenticator"); ?></label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%"><?php esc_html_e("For Guest Users Only. Activate to allow guests to register, only with the email and OTP.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="rgstrauthnticn_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_regtrdusername" id="emailotpauthn_regtrdusername" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_regtrdusername',0),1); ?> /> <label for="emailotpauthn_regtrdusername"><?php esc_html_e("Generate username based on the user email.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to generate username from the word available before '@' in user email.","email-otp-authenticator"); ?><br><?php esc_html_e("Disable this option to use the full email address as the username for new registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrdefltrole"><?php esc_html_e("Default Role","email-otp-authenticator"); ?></label> <select name="emailotpauthn_rgstrdefltrole" id="emailotpauthn_rgstrdefltrole"/><?php echo wp_kses( $rgstrdefltrole,array('option' => array('disabled' => array(),'selected' => array(),'value' => array()))); ?></select></th><td width="60%"><?php esc_html_e("Select the detault role when the user registered with this plugin. All existing roles are listed here except Administrator, Editor, Author, Contributor and Shop Manager.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrshowterms" id="emailotpauthn_rgstrshowterms" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrshowterms',0),1); ?> /> <label for="emailotpauthn_rgstrshowterms"><?php esc_html_e("Show 'Agree to the terms of use' checkbox.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to show checkbox in the OTP popup to users to accept the terms of use before registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrtermouurl"><?php printf( esc_html__("The URL %1\$s to connect the link with terms of use. %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><br/><input type="text" value="<?php echo esc_url( $rgstrtermouurl ); ?>" name="emailotpauthn_rgstrtermouurl" id="emailotpauthn_rgstrtermouurl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the URL to add the link with the Terms of Use text in the OTP popup.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrthnlogdin" id="emailotpauthn_rgstrthnlogdin" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrthnlogdin',0),1); ?> /> <label for="emailotpauthn_rgstrthnlogdin"><?php esc_html_e("Log in after successful Registration.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to login the users after successful registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrthnredrct" id="emailotpauthn_rgstrthnredrct" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrthnredrct',0),1); ?> /> <label for="emailotpauthn_rgstrthnredrct"><?php esc_html_e("Redirect after successful Registration.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect users to the URL defined below after successful registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrredrcturl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Registration","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo esc_url( $regredirecturl ); ?>" name="emailotpauthn_rgstrredrcturl" id="emailotpauthn_rgstrredrcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define url to redirect after registration with OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent vguest"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_guestauthnticn','guestauthnticn_table')" name="emailotpauthn_guestauthnticn" id="emailotpauthn_guestauthnticn" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_guestauthnticn',0),1); ?> /> <label for="emailotpauthn_guestauthnticn"><?php esc_html_e("Activate Guest Verification Panel","email-otp-authenticator"); ?></label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%"><?php esc_html_e("For Guest Users Only. Activate to verify users to access any permissible data without registration.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="guestauthnticn_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gustvrfynrdrct" id="emailotpauthn_gustvrfynrdrct" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_gustvrfynrdrct',0),1); ?> /> <label for="emailotpauthn_gustvrfynrdrct"><?php esc_html_e("Redirect guests after verification","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect guest users to the URL defined below after successful OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustvrfrdcturl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Verification","email-otp-authenticator"); ?></small></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $gustvrfrdcturl ); ?>" name="emailotpauthn_gustvrfrdcturl" id="emailotpauthn_gustvrfrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the URL to redirect guests after successful OTP verification.","email-otp-authenticator"); ?> <b><?php esc_html_e("Home page can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gustistokenkey" id="emailotpauthn_gustistokenkey" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_gustistokenkey',0),1); ?> /> <label for="emailotpauthn_gustistokenkey"><?php esc_html_e("Lock the redirected URL with token key","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php esc_html_e("Enable this option to add a token key to the above redirected URL to identify the guest users on your page and Lock the page for registered or non-verified users.","email-otp-authenticator"); ?> <b><?php esc_html_e("Admin can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustofrdcturls"><?php esc_html_e("URL List to Lock","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated URLs","email-otp-authenticator"); ?>)</small><sup style="color:#770044;"> P. A.*</sup></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_gustofrdcturls" id="emailotpauthn_gustofrdcturls"/><?php echo esc_html( $gustofrdcturls ); ?></textarea></th><td width="60%"><?php esc_html_e("Define the comma(,) separated URLs here to Lock the pages with the above redirected URL.","email-otp-authenticator"); ?><br><?php esc_html_e("The valid token key will be included in the COOKIES for these locked URLs on your pages.","email-otp-authenticator"); ?><br><?php esc_html_e("The part of URL as https://, http://, www. and URL parameters will be ignored here.","email-otp-authenticator"); ?><br><?php printf( esc_html__("You can use %1\$s wildcards %2\$s (see email tab) as %1\$s ? * %2\$s here.","email-otp-authenticator"),"<b>","</b>"); ?> E.g.: domain.com/xyz??/,domain.com/* <?php esc_html_e("etc.","email-otp-authenticator"); ?><br/><?php esc_html_e("The text 'Login' cannot be filtered by wildcards.","email-otp-authenticator"); ?><i><?php esc_html_e("Use addon support code for other customization.","email-otp-authenticator"); ?></i></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_tokenvlidfrgst"><?php esc_html_e("Valid for","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $tokenvlidfrgst ); ?>" name="emailotpauthn_tokenvlidfrgst" id="emailotpauthn_tokenvlidfrgst" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?><sup style="color:#770044;"> P. A.*</sup></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this period, the token key will be expired and the URL/page can not be re-visited or reload with the same token key. Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_excldlogdinusr" id="emailotpauthn_excldlogdinusr" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_excldlogdinusr',0),1); ?> /> <label for="emailotpauthn_excldlogdinusr"><?php esc_html_e("Exclude the Logged in users.","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php esc_html_e("Enable this option to unlock the Locked URLs/pages for Logged in users.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustrjtrdcturl"><?php printf( esc_html__("URL to divert %1\$s the visitors with invalid token key %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $gustrjtrdcturl ); ?>" name="emailotpauthn_gustrjtrdcturl" id="emailotpauthn_gustrjtrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the url to divert the users visited the above redirected URL with invalid token key.","email-otp-authenticator"); ?><br><?php esc_html_e("Leave blank to divert to the home page. Don't put any of the above Locked URLs here.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;"></td>
								</tr>
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2" style="margin-left:20px;"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isontokenaddon" id="emailotpauthn_isontokenaddon" <?php echo esc_html($isontokenaddon); ?> onchange="tokenaddonchanged()"> <label for="emailotpauthn_isontokenaddon"><?php esc_html_e("Turn on The Token Key Addon","email-otp-authenticator"); ?></label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%"><?php printf( esc_html__("This is an auto enable option to turn on this %1\$s *Powered by Addon %2\$s feature.","email-otp-authenticator"),'<strong style="color:#770044;">','</strong>'); ?><br><?php $supporting_sentence = esc_html__("Visit the plugin website to get the addon and activate it. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Visit the","email-otp-authenticator"); ?> <a href="https://eotpa.cs7.in/#purchase" target="_blank" style="text-decoration:none;color:#990000;"><?php esc_html_e("plugin website","email-otp-authenticator"); ?></a> <?php esc_html_e("to get the addon and activate it.","email-otp-authenticator"); ?><br>&nbsp;</td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent email"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_emailsettings','emailsettings_table')" name="emailotpauthn_emailsettings" id="emailotpauthn_emailsettings" <?php checked(get_fix_option('emailotpauthn_emailsettings',0),1); ?> /> <label for="emailotpauthn_emailsettings"><?php esc_html_e("Activate Email Panel","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Activate this panel to edit and implement these email settings.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top"><td colspan="2"><table id="emailsettings_table" width="100%">
								<tr valign="top">
									<td><table style="margin-left:20px;margin-tops:-20px;" width="100%">
										<tr valign="top">
											<th width="40%" style="padding-top:0px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" onchange="selectanyone(0)" value="1" name="emailotpauthn_isblockemails" id="emailotpauthn_isblockemails" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_isblockemails',0),1); ?> > <label for="emailotpauthn_isblockemails"><?php esc_html_e("Block disposable email providers domain","email-otp-authenticator"); ?></label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%" style="padding-top:0px;padding-bottom:0px;"><?php esc_html_e("Enable this option to block all disposable/temporary/unwanted email providers domains. Don't use it with 'Allow specific email providers' facility available below.","email-otp-authenticator"); ?><br><?php $supporting_sentence = esc_html__("This domains list may be helpful. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("This","email-otp-authenticator"); ?> <a href="<?php echo esc_url($helphtml); ?>" target="_blank" style="text-decoration:none;"><?php esc_html_e("domains list","email-otp-authenticator"); ?></a> <?php esc_html_e("may be helpful.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_blockedemails"><?php esc_html_e("Domain List to block","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated domains","email-otp-authenticator"); ?>)</small></label><br/><textarea rows="3" cols="45" wrap="hard" name="emailotpauthn_blockedemails" id="emailotpauthn_blockedemails"/><?php echo substr(esc_url( $blockedemails ),7); ?></textarea></th><td width="60%"><?php esc_html_e("Define the email providers domains in this box,","email-otp-authenticator"); ?> <?php $supporting_sentence = esc_html__("separated with comma(,) including wildcards as ? * here, if required. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("separated with comma(,) including","email-otp-authenticator"); ?>  <b onclick="showhidewildcards()" style="color:blue;cursor:pointer;"><?php esc_html_e("wildcards","email-otp-authenticator"); ?></b> <?php esc_html_e("as","email-otp-authenticator"); ?> <b>? *</b> <?php esc_html_e("here, if required.","email-otp-authenticator"); ?> E.g.: <big>dmail.xyz,fake.iot,xxx??.com,rig*.org</big> <?php esc_html_e("etc.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" id="wildcarddetails" style="display:none;"><td style="padding:0px;" colspan="2"><table style="background-color:#DDFFBB;border:1px green solid;" width="100%">
										<tr style="background-color:#CCFF77;"><th style="padding:5px;width:15%;text-align:center;"><?php esc_html_e("Wildcard","email-otp-authenticator"); ?></th><th style="padding:5px;"><?php esc_html_e("Description","email-otp-authenticator"); ?></th></tr>
										<tr><th style="padding:10px;text-align:center;">?</th><td style="padding:10px;"><?php esc_html_e("Question mark will match any single character.","email-otp-authenticator"); ?> <?php esc_html_e("For example, pattern 'mail?.com' will match 'mail1.com' and 'mailA.com', but will not match 'mail10.com'.","email-otp-authenticator"); ?></td></tr>
										<tr><th style="padding:10px;text-align:center;">*</th><td style="padding:10px;"><?php esc_html_e("Asterisk will match zero or more characters.","email-otp-authenticator"); ?> <?php esc_html_e("For example, pattern 'mail*.com' will match 'mail.com' and 'mailbar.com'.","email-otp-authenticator"); ?></td></tr>
										<tr><th style="padding:10px;text-align:center;">[ ]</th><td style="padding:10px;"><?php esc_html_e("Square brackets are used to create ranges of ASCII codepoints or sets of characters.","email-otp-authenticator"); ?> <?php esc_html_e("For example, pattern 'mail[45].com' will match 'mail4.com' and 'mail5.com', but will not match 'mailg.com' or 'mail7.com'.","email-otp-authenticator"); ?> <?php esc_html_e("Well known ranges are [0-9], [a-z] and [A-Z].","email-otp-authenticator"); ?> <?php esc_html_e("Multiple sets and ranges can be used at the same time. For example, [0-9a-zABC].","email-otp-authenticator"); ?></td></tr>
										<tr><th style="padding:10px;text-align:center;">!</th><td style="padding:10px;"><?php esc_html_e("Exclamation mark is used to negate characters within square brackets. For example, [!A-Z]*.org will match 'dmail.org', but will not match 'Dmail.org'.","email-otp-authenticator"); ?></td></tr>
										<tr><th style="padding:10px;text-align:center;">\</th><td style="padding:10px;"><?php esc_html_e("Backslash is used to escape special characters. For example, 'Mail\?' will match 'Mail?', but will not match 'Mails'.","email-otp-authenticator"); ?></td></tr>
										</table></td></tr>
										<tr valign="top">
											<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" onchange="selectanyone(1)" value="1" name="emailotpauthn_isallowemails" id="emailotpauthn_isallowemails" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_isallowemails',0),1); ?> > <label for="emailotpauthn_isallowemails"><?php esc_html_e("Allow only specific email providers domain","email-otp-authenticator"); ?></label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;"><?php esc_html_e("Enable this option to allow only some vaid/specific/selected email providers domains. Don't use it with 'Block disposable email providers' facility available above.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_allowedemails"><?php esc_html_e("Domain List to allow","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated domains","email-otp-authenticator"); ?>)</small></label><br/><textarea rows="3" cols="45" wrap="hard" name="emailotpauthn_allowedemails" id="emailotpauthn_allowedemails"/><?php echo substr(esc_url( $allowedemails ),7); ?></textarea></th><td width="60%"><?php esc_html_e("Define the email providers domains in this box,","email-otp-authenticator"); ?> <?php esc_html_e("separated with comma(,) including","email-otp-authenticator"); ?> <b onclick="showhidewildcards()" style="color:blue;cursor:pointer;"><?php esc_html_e("wildcards","email-otp-authenticator"); ?></b> <?php esc_html_e("as","email-otp-authenticator"); ?> <b>? *</b> <?php esc_html_e("here, if required.","email-otp-authenticator"); ?> E.g.: <big>gmail.xyz,yahoo.org,bnm?.com,zimba*.in</big> <?php esc_html_e("etc.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isblockmailid" id="emailotpauthn_isblockmailid" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_isblockmailid',0),1); ?> > <label for="emailotpauthn_isblockmailid"><?php esc_html_e("Block specific email addresses","email-otp-authenticator"); ?></label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;"><?php esc_html_e("Enable this option to block any fake/malicious/unwanted email addresses from all activities through the features of this plugin.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_blockedmailid"><?php esc_html_e("Email List to block","email-otp-authenticator"); ?> <small><?php esc_html_e("(enter comma, separated emails)","email-otp-authenticator"); ?></small></label><br/><textarea rows="3" cols="45" wrap="hard" name="emailotpauthn_blockedmailid" id="emailotpauthn_blockedmailid"/><?php echo substr(esc_url( $blockedmailid ),7); ?></textarea></th><td width="60%"><?php esc_html_e("Define the email addresses in this box, separated with comma(,) including","email-otp-authenticator"); ?>  <b onclick="showhidewildcards()" style="color:blue;cursor:pointer;"><?php esc_html_e("wildcards","email-otp-authenticator"); ?></b> <?php esc_html_e("as","email-otp-authenticator"); ?> <b>? *</b> <?php esc_html_e("here, if required","email-otp-authenticator"); ?>. E.g.: <big>theidiot@zimba.in,fake*@dmail?.xyz</big> <?php esc_html_e("etc","email-otp-authenticator"); ?>.</td>
										</tr>
										<tr valign="top"><th colspan="2">
											<span style="color:maroon;"><?php esc_html_e("BEWARE","email-otp-authenticator"); ?>:</span> &nbsp;<?php esc_html_e("Use wildcards very carefully, as matching with them may block even legitimate domains and emails.","email-otp-authenticator"); ?><br>
											<span style="color:maroon;"><?php esc_html_e("NOTE","email-otp-authenticator"); ?>:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php esc_html_e("Email will be sent to blocked/rejected email addresses to avoid operational delays, but the OTP will not be verified.","email-otp-authenticator"); ?>
										</th>
										</tr>
									</table>
									</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;margin-bottom:20px;">
									<div style="margin-left:20px;"><p style="margin-bottom:10px;"><b><?php esc_html_e("Before validating it","email-otp-authenticator"); ?> :</b> <?php $supporting_sentence = esc_html__("Setup your WordPress Email SMTP to send emails from this email id. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Setup your","email-otp-authenticator"); ?> <a href="https://www.google.com/search?q=how+to+setup+WordPress+email+SMTP" target="_blank" style="text-decoration:none;"><?php esc_html_e("WordPress Email SMTP","email-otp-authenticator"); ?></a> <?php esc_html_e("to send emails from this email id.","email-otp-authenticator"); ?></p><label for="emailotpauthn_sendfromemail"><strong><?php esc_html_e("Send From","email-otp-authenticator"); ?> : </strong></label><input type="text" value="<?php echo esc_html( $sendfromemail ); ?>" name="emailotpauthn_sendfromemail" id="emailotpauthn_sendfromemail" onkeyup="readytovalidate();" onchange="readytovalidate();" size="40"/> <strong id="isactvfrmmail" style="font-weight:bold;color:<?php echo ($isactvfrmmail ? "#22bb00" : "#FF0000"); ?>;" class="wp-exclude-emoji"><?php echo ($isactvfrmmail ? " &#10004; &nbsp;&nbsp;".esc_html__("Active","email-otp-authenticator") : " &#10008; &nbsp;&nbsp;".esc_html__("Inactive","email-otp-authenticator")); ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="button button-primary" id="activatefromemail" onclick="actvtfromemail();" style="background:#aa3300;border-color:#aa3300;letter-spacing:1px;font-weight:450;"><?php echo esc_html($isactvfrmmail ? esc_html__("inValidate","email-otp-authenticator") : esc_html__("Validate","email-otp-authenticator")); ?></button><input type="hidden" value="<?php echo esc_js( $isactvfrmmail ); ?>" name="emailotpauthn_isactvfrmmail" id="emailotpauthn_isactvfrmmail"/><input type="hidden" value="<?php echo esc_html( $sendfromcmail ); ?>" name="emailotpauthn_sendfromcmail" id="emailotpauthn_sendfromcmail"/><input type="hidden" value="<?php echo esc_html( $isaddonfilplcd ); ?>" name="emailotpauthn_isaddonfilplcd" id="emailotpauthn_isaddonfilplcd"/><input type="hidden" value="<?php echo esc_html( $otplogedpostid ); ?>" name="emailotpauthn_otplogedpostid" id="emailotpauthn_otplogedpostid"/></div><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;margin-top:25px;">
									</td>
								</tr>
								<tr valign="top">
									<td><table style="margin-left:20px;" width="100%">
										<tr valign="top"><th width="40%" style="padding-top:40px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_customization" id="emailotpauthn_customization" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_customization',0),1); ?> /> <label for="emailotpauthn_customization"><?php esc_html_e("Customize Email to send OTP","email-otp-authenticator"); ?></label><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></div></th><td width="60%" style="padding-top:40px;padding-bottom:0px;"><?php esc_html_e("Enable this option to customize the email to send OTP with these available email fields.","email-otp-authenticator"); ?><br><b><?php esc_html_e("Copy and Paste","email-otp-authenticator"); ?></b> <?php esc_html_e("these email fields in your custom email as required.","email-otp-authenticator"); ?></td></tr>
										<tr valign="top">
											<td>
												<table style="margin-left:20px;margin-tops:-20px;" width="100%">
													<tr valign="top">
														<th><label for="emailotpauthn_email_subject"><?php esc_html_e("Email Subject","email-otp-authenticator"); ?> </label><input type="text" value="<?php echo esc_html( $emailsubject ); ?>" name="emailotpauthn_email_subject" id="emailotpauthn_email_subject"  size="40"/></th>
													</tr>
													<tr valign="top">
														<th><label for="emailotpauthn_email_body" style="vertical-align:top;"><?php esc_html_e("Email Body","email-otp-authenticator"); ?> </label><textarea rows="12" cols="45" name="emailotpauthn_email_body" id="emailotpauthn_email_body" wrap="off" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"/><?php echo esc_html( $emailbody ); ?></textarea></th>
													</tr>
												</table>
											</td>
											<td>
												<table style="margin-left:20px;margin-tops:-20px;table-layout:fixed;" width="100%">
													<tr valign="top">
														<td style="padding:15px 0px;"><div class="block" style="margin-left:20px;margin-tops:-20px;" width="100%">
															<div class="row" valign="top">
																<div class="cell" style="font-style: italic;font-weight: bold;"><?php esc_html_e("Email Fields","email-otp-authenticator"); ?></div><div class="cell" style="font-weight: bold;"><?php esc_html_e("Field Value","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{user_login}}</div><div class="cell"><?php esc_html_e("User's Username","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{first_name}}</div><div class="cell"><?php esc_html_e("User's First Name","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{last_name}}</div><div class="cell"><?php esc_html_e("User's Last Name","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{user_email}}</div><div class="cell"><?php esc_html_e("User's Email Address","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{admin_email}}</div><div class="cell"><?php esc_html_e("Wordpress Admin Email","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{site_name}}</div><div class="cell"><?php esc_html_e("Wordpress Site Name","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{site_url}}</div><div class="cell"><?php esc_html_e("Wordpress Site URL","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;"><b>{{otp_code}}</b></div><div class="cell"><b><?php esc_html_e("Generated OTP Code","email-otp-authenticator"); ?></b></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{otp_send}}</div><div class="cell"><?php esc_html_e("OTP Send at x times","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{reset_in}}</div><div class="cell"><?php esc_html_e("Reset time in minutes","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{valid_for}}</div><div class="cell"><?php esc_html_e("Valid for in minutes","email-otp-authenticator"); ?></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{wrong_max}}</div><div class="cell"><?php esc_html_e("Maximum incorrect attempts","email-otp-authenticator"); ?></div>
															</div>
														</div></td>
													</tr>
												</table>
											</td>
										</tr>
									</table></td>
								</tr>
								</table></td></tr>
							</table></td></tr>
								<tr class="tabcontent integration"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;color:black;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2">
									<article onclick="toggleoptiontbl(1);"><details><summary><?php esc_html_e("Primary Options","email-otp-authenticator"); ?> :</summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="prmryoption_table">
									<tr valign="top">
										<td colspan="2" style="padding-top:0px;"><h3><?php esc_html_e("Create Menu","email-otp-authenticator"); ?></h3><ol><li><?php esc_html_e("Go to","email-otp-authenticator"); ?> <b>Appearance -> Menus</b></li><li><?php printf( esc_html__("Click on %1\$s Custom Links %2\$s","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Put # in %1\$s URL %2\$s and any title in %1\$s Link Text %2\$s","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Click on %1\$s Add to Menu %2\$s","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Open the %1\$s Screen Option %2\$s available at the top","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Tickout the %1\$s CSS Classes %2\$s option","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Put the %1\$s emailotpauthn-popup %2\$s in your menu %1\$s CSS Classes %2\$s textbox","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Click on %1\$s Save Menu %2\$s button, and DONE.","email-otp-authenticator"),"<b>","</b>"); ?></li></ol></td>
									</tr>
									<tr valign="top">
										<td colspan="2"><h3><?php esc_html_e("HTMLcode","email-otp-authenticator"); ?></h3><p><strong>emailotpauthn-popup</strong> <?php esc_html_e("using this class you can add OTP Authenticator popup on your website","email-otp-authenticator"); ?></p><br><?php esc_html_e("Exmaple","email-otp-authenticator"); ?>:<code>&lt;div class="emailotpauthn-popup"&gt;&lt;a href="javascript:"&gt;Login&lt;/a&gt;&lt;/div&gt;</code></td>
									</tr>
									<tr valign="top">
										<td colspan="2"><h3><?php esc_html_e("Shortcode","email-otp-authenticator"); ?></h3><strong>[email_otp_authn &nbsp;&nbsp;title="<?php esc_html_e("Login with OTP","email-otp-authenticator"); ?>"]</strong><p><?php esc_html_e("Use this shortcode at anywhare required to display the popup link in your WordPress.","email-otp-authenticator"); ?></p><br>
										<strong><?php esc_html_e("Use these attributes in the ShortCode:","email-otp-authenticator"); ?>:</strong>
										<ol>
										<li><strong>title</strong> : <?php esc_html_e("Use it to define the email pop-up link text. Max: 250 Letters. Default : 'Authenticate with OTP'","email-otp-authenticator"); ?></li>
										<li><strong>type</strong> : <?php esc_html_e("Use it to define the form appearance. Values : 'inline', 'popup' or 'autopopup'. Default : 'popup'.","email-otp-authenticator"); ?></li>
										</ol>
										</td>
									</tr>
								</table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson;margin-bottom:0px;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="toggleoptiontbl(2);"><details><summary><?php esc_html_e("Advance Options","email-otp-authenticator"); ?> : <?php if(! $isPrimeCopy) echo '<sup style="font-size:small;color:crimson;">Prime</sup>'; ?></summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="advncoption_table">
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><h3><?php esc_html_e("Create Menu","email-otp-authenticator"); ?></h3><ol><li><?php esc_html_e("Follow the above steps to create menu","email-otp-authenticator"); ?></li><li><?php printf( esc_html__("Open the %1\$s Screen Option %2\$s available at the top","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Tickout the %1\$s Data Attributes %2\$s option","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Put the required attributes in your menu %1\$s textbox (with %2\$s data- %3\$s prefix and format as described there) %4\$s","email-otp-authenticator"),"<small>","<b>","</b>","</small>"); ?></li><li><?php printf( esc_html__("Click on %1\$s Save Menu %2\$s button, and DONE.","email-otp-authenticator"),"<b>","</b>"); ?></li></ol></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><h3><?php esc_html_e("HTMLcode","email-otp-authenticator"); ?></h3><p><strong>emailotpauthn-popup</strong> <?php esc_html_e("using this class you can add OTP Authenticator popup on your website","email-otp-authenticator"); ?></p><br><?php esc_html_e("Exmaple","email-otp-authenticator"); ?>:<br><code>&lt;div class="emailotpauthn-popup" data-emerge_action="combine" data-header_submit="<?php esc_html_e("Login / Register","email-otp-authenticator"); ?>"&gt;<br>&nbsp;&nbsp;&nbsp;&nbsp;&lt;a href="javascript:"&gt;<?php esc_html_e("Authenticate with OTP","email-otp-authenticator"); ?>&lt;/a&gt;<br>&lt;/div&gt;</code></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><h3><?php esc_html_e("Shortcode","email-otp-authenticator"); ?></h3><strong>&#8667;&nbsp;<?php esc_html_e("To display the link for popup :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;[email_otp_authn&nbsp;&nbsp;title="<?php esc_html_e("Any text to display the link","email-otp-authenticator"); ?>"]<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the inline form :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;[email_otp_authn&nbsp;&nbsp;type="inline"]<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the popup for 2FA :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;[email_otp_authn&nbsp;&nbsp;button_submit="2fa"]<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the inline form for 2FA :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;[email_otp_authn&nbsp;&nbsp;button_submit="2fa"&nbsp;&nbsp;type="inline"]<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("Sample for using the attributes with custom values :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;[email_otp_authn &nbsp;&nbsp;title="<?php esc_html_e("Authenticate with OTP","email-otp-authenticator"); ?>"&nbsp;&nbsp;emerge_action="combine"&nbsp;&nbsp;header_submit="<?php esc_html_e("Login/Register","email-otp-authenticator"); ?>"&nbsp;&nbsp;button_submit="<?php esc_html_e("Send The OTP","email-otp-authenticator"); ?>"]</td>
								</tr>
								<tr valign="top">
									<td colspan="2">
									<h3>Instructions</h3><strong>&#8667;&nbsp;<?php esc_html_e("These 6 actions are available to execute","email-otp-authenticator"); ?>:</strong>
									<ol>
									<li><strong>login</strong>			:	<?php esc_html_e("Use this action to login the registered users (members).","email-otp-authenticator"); ?></li>
									<li><strong>register</strong>		:	<?php esc_html_e("Use this action to register the guest users (guests).","email-otp-authenticator"); ?></li>
									<li><strong>combine</strong>		:	<?php esc_html_e("Use this action to login the members and register the guests.","email-otp-authenticator"); ?></li>
									<li><strong>ratify_user</strong>	:	<?php esc_html_e("Use this action to approve members even without logging in.","email-otp-authenticator"); ?></li>
									<li><strong>ratify_guest</strong>	:	<?php esc_html_e("Use this action to approve guests without registration.","email-otp-authenticator"); ?></li>
									<li><strong>ratify_all</strong>		:	<?php esc_html_e("Use this action to approve both guests and members without login or registration.","email-otp-authenticator"); ?></li>
									</ol><br>
									<strong>&#8667;&nbsp;<?php esc_html_e("These 2 attributes are available for effects","email-otp-authenticator"); ?>:</strong>
									<ol>
									<li><strong>title</strong> : <?php esc_html_e("Use it to define the email pop-up link text (without html tags). Max: 250 Letters. Default : 'Authenticate with OTP'","email-otp-authenticator"); ?></li>
									<li><strong>type</strong> : <?php esc_html_e("Use it to define form appearance. Values : 'inline', 'popup' or 'autopopup'. Default : 'popup'.","email-otp-authenticator"); ?></li>
									</ol><br>
									<strong>&#8667;&nbsp;<?php esc_html_e("These 6 data-attributes are available to customize the form","email-otp-authenticator"); ?>:</strong> ( <?php esc_html_e("use 'data-' prefix in HTMLcode & Menus","email-otp-authenticator"); ?> )
									<ol>
									<li><strong>emerge_action</strong> : <?php esc_html_e("Use it to define Email OTP Action as described above. Default : 'login' [for logged out users] and 'verify_user' [for logged in users]","email-otp-authenticator"); ?></li>
									<li><strong>header_submit</strong> : <?php esc_html_e("Use it to define the email pop-up box title. Max: 30 Letters, Default : 'OTP Verification'.","email-otp-authenticator"); ?></li>
									<li><strong>header_verify</strong> : <?php esc_html_e("Use it to define the OTP pop-up box title. Max: 30 Letters, Default : 'OTP Verification'.","email-otp-authenticator"); ?></li>
									<li><strong>button_submit</strong> : <?php esc_html_e("Use it to define the email pop-up box button caption. Max: 15 Letters, Default : 'Send OTP'.","email-otp-authenticator"); ?></li>
									<li><strong>button_verify</strong> : <?php esc_html_e("Use it to define the OTP pop-up box button caption. Max: 15 Letters, Default : 'Verify OTP'.","email-otp-authenticator"); ?></li>
									<li><strong>button_xclose</strong> : <?php esc_html_e("Use it to show or hide the OTP pop-up close button. Values : 'show' or 'hide'. Default : 'show'.","email-otp-authenticator"); ?></li>
									</ol>
									&nbsp;&nbsp;&nbsp;&nbsp;<b><?php esc_html_e("NOTE :","email-otp-authenticator"); ?></b><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php printf( esc_html__("The primary %1\$s emerge_action %2\$s attribute is required to process any other attributes.","email-otp-authenticator"),"<b>","</b>"); ?><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php esc_html_e("Insert the 2FA shortcode on any page or in the same login or registration page as per convenience.","email-otp-authenticator"); ?>
									<br><br><br>
									<strong>&#8667;&nbsp;<?php esc_html_e("Rules for Logged In Users:","email-otp-authenticator"); ?></strong>
									<ul style="list-style-type: disc !important;margin-left:30px;">
									<li><?php esc_html_e("Only two actions 'verify user' and 'verify all' are allowed here.","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("If the action is written incorrectly then the process will be aborted.","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("If the action is not found then default action 'verify_user' will be activated.","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("The popup link will be hidden if the action is other than 'verify_user' or 'verify_all'.","email-otp-authenticator"); ?></li>
									</ul>
									<br>
									<strong>&#8667;&nbsp;<?php esc_html_e("Rules for Logged Out Users:","email-otp-authenticator"); ?></strong>
									<ul style="list-style-type: disc !important;margin-left:30px;">
									<li><?php esc_html_e("All six actions are allowed here.","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("If the action is written incorrectly then the process will be aborted.","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("If the action is not found then default action 'Login' will be activated.","email-otp-authenticator"); ?></li>
									</ul>
									</td>
								</tr>
								</table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson;margin-bottom:0px;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="toggleoptiontbl(3);"><details><summary><?php esc_html_e("The Exalter Option","email-otp-authenticator"); ?> :</summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="upgrdoption_table">
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<label for="emailotpauthn_licensekey"><strong><?php esc_html_e("License Key","email-otp-authenticator"); ?> : </strong></label><input type="text" value="<?php echo esc_html( $licensekey ); ?>" name="emailotpauthn_licensekey" id="emailotpauthn_licensekey"  size="40"/> <?php echo '<strong style="color:'.  esc_html( $lkeycolor ) . ';" class="wp-exclude-emoji"> &#10004; &nbsp;&nbsp;&nbsp;'.  esc_html( $lkeycopy ) . ' ' . esc_html__("Version:","email-otp-authenticator") . ' ' . esc_html(EMAILOTPAUTHN_PLUGIN_VERSION) . '</strong>'; ?><strong> &nbsp;<?php esc_html_e("Active","email-otp-authenticator"); ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button id="srlkeyactbtn" type="button" class="button button-primary" style="background:#228822;border-color:#228822;letter-spacing:1px;font-weight:500;" onclick="document.getElementById('submit').click();"><?php esc_html_e("ACTIVATE","email-otp-authenticator"); ?></button><p><?php esc_html_e("Pirated, Nulled, Cracked, Hacked or Shared copy of this plugin, Leads to easy unauthorized access to your entire website.","email-otp-authenticator"); ?></p>
									</td>
								</tr>
								<tr valign="top" style="display:none;" data-displayed="table-row;">
									<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gnrtprocesslog" id="emailotpauthn_gnrtprocesslog" <?php checked(get_fix_option('emailotpauthn_gnrtprocesslog',0),1); ?> > <label for="emailotpauthn_gnrtprocesslog">Generate & Save Process Log</label></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;">This option is only used by the developer of this plugin to diagnose the process and issues. Enable this option to generate process logs and save them to text files for plugin diagnosis.</td>
								</tr>
								</table><br/></td></tr>
							</table></td></tr>
							<tr class="tabcontent snippets"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2"><article><details><summary><?php esc_html_e("JS Support Code","email-otp-authenticator"); ?></summary><div style="margin-left:25px;"><p>/*<br/>
									// <b><?php esc_html_e("For Multilanguage","email-otp-authenticator"); ?>:</b> <?php esc_html_e("You can change the Text or Language of the popup elements with this support code.","email-otp-authenticator"); ?><br/>
									// <?php printf( esc_html__("Modify all %1\$s innerHTML %2\$s values in this JavaScript as per your requirement,","email-otp-authenticator"),"<b>","</b>"); ?><br/>
									// <?php esc_html_e("And insert it in the required page in header or elsewhere through function.php","email-otp-authenticator"); ?><br/>
									​<div style="background-color:#FFEEAA;">window.onload = ModifyLabelsString ( );</div>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">function <strong>ModifyLabelsString</strong> ( ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;const email_otp_authn_box = document.getElementById ( "emailotpauthnBox" );</span>​<span style="display:inline-block;float:right;">// <?php esc_html_e("Element details are available in commnets here.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;if ( email_otp_authn_box != null ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const email_header = document.getElementById ( "emailotpauthn_header_submit" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed title in the header of email popup.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const email_message = document.getElementById ( "email_message" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed message above the email text box.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const button_submit = document.getElementById ( "generateOtp" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed text in the button of email popup.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const terms_of_use = document.getElementById ( "terms_of_use" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed text after I argee checkbox.","email-otp-authenticator"); ?></span></div>
									​<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const remember_email = document.getElementById ( "remember_email" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed text after remember email checkbox.","email-otp-authenticator"); ?></span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const otp_header = document.getElementById ( "emailotpauthn_header_verify" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed title in the header of OTP popup.","email-otp-authenticator"); ?></span></div>
									​<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const button_back = document.getElementById ( "back_buton" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed back button in the header of OTP popup.","email-otp-authenticator"); ?></span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const otp_message = document.getElementById ( "otp_message" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed message above the OTP text box.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const button_verify = document.getElementById ( "submitOtp" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Displayed text in the button of OTP popup.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;var isUserLoggedin = 0;</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Set the flag value as current user is logged out.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( typeof srvrvls === "function" ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;isUserLoggedin = srvrvls ( "is_logged_in" );</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("Check if current user is logged in or out.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>​<span style="display:inline-block;float:right;">// <?php esc_html_e("Default innerHTML of these elements are as follows","email-otp-authenticator"); ?>:</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( isUserLoggedin ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_message.innerHTML = "<?php esc_html_e("Get verification OTP at your email","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("for logged-in users","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;} else {</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_message.innerHTML = "<?php esc_html_e("Enter your email to get the OTP","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("for logged-out users","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( terms_of_use != null ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;var terms_of_use_URL = "https://myweb.site/terms+of+use";</span>​<span style="display:inline-block;float:right;"> // <?php esc_html_e("put the URL of your terms_of_use here.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;terms_of_use.innerHTML = "<?php esc_html_e("Agree to the","email-otp-authenticator"); ?> &lt;a href="' + terms_of_use_URL + '" target="_blank" style="text-decoration:none;"&gt;<?php esc_html_e("terms of use","email-otp-authenticator"); ?>&lt;/a&gt;.';</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( remember_email != null ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;remember_email.innerHTML = "<?php esc_html_e("Remember my email","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span><br/></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;otp_message.innerHTML = "<?php esc_html_e("Enter 6 digit code sent to your email","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;button_back.innerHTML = '< Back';</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_header.className = "<?php esc_html_e("this_code_is_important","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">// <?php esc_html_e("Use this line as it is, to prevent the JS code conflict for these four elements below.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_header.innerHTML = "<?php esc_html_e("OTP Verification","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;otp_header.innerHTML = "<?php esc_html_e("OTP Verification","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;button_submit.value = "<?php esc_html_e("Send OTP","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;button_verify.value = "<?php esc_html_e("Verify OTP","email-otp-authenticator"); ?>";</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;">​<span style="display:inline-block;float:left;">}</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									*/</p></div></details></article></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><article><details><summary><?php esc_html_e("External Functions","email-otp-authenticator"); ?><?php if(! $isProCopy) echo '<sup style="font-size:small;color:red;"> Pro</sup>'; ?></summary><div style="margin-left:25px;"><p>/*<br/>
									// <?php esc_html_e("Use this function in client side javascript to operate the process after successful/failure OTP authentication attempt.","email-otp-authenticator"); ?><br/>
									function <strong>emailotpauthn_external_js_function</strong> ( response_status, user_email, response_code, response_message ){<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;alert ( "Status-" + response_status + ": Email-" + user_email + ";" ); // <- <?php esc_html_e("Just to Test","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// <?php esc_html_e("Where the values of these variables are described as","email-otp-authenticator"); ?> :<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 0 <?php esc_html_e("for failure attempt.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 1 <?php esc_html_e("for email sent.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 2 <?php esc_html_e("for member/guest verified.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 3 <?php esc_html_e("for member logged in.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 4 <?php esc_html_e("for guest registered.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// user_email = <?php esc_html_e("The applied email ID.","email-otp-authenticator"); ?><br/><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// <?php printf( esc_html__("If need to operate the internal process and messages, use %1\$s %3\$sresponse_code %2\$s and %1\$s %3\$sresponse_message%2\$s.","email-otp-authenticator"),"<strong>","</strong>",""); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// if ( response_code == 11 )<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;// jQuery( ".otpestatus" ).html( 'OK. ' + response_message ); // <- <?php esc_html_e("Just to Test","email-otp-authenticator"); ?><br/><br/>
									}<br/><br/>
									// <?php printf( esc_html__("Use this %1\$s add_action %2\$s in your theme function.php file to hook any function with successful/failure OTP authentication attempt.","email-otp-authenticator"),"<strong>","</strong>"); ?><br/>
									add_action( <strong>'emailotpauthn_external_php_function'</strong>, 'emailotpauthn_external_function', 10, 4 );<br/>
									function emailotpauthn_external_function ( $respstatus, $useremail, $response_code, $response_message ) {<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;update_post_meta ( 2, "testinging_external_function", "Status-" . $respstatus . ": Email-" . $useremail . ";" ); // <- <?php esc_html_e("Just to Test","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// <?php esc_html_e("Where the values of these variables are described as","email-otp-authenticator"); ?> :<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 0 <?php esc_html_e("for failure attempt.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 1 <?php esc_html_e("for email sent.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 2 <?php esc_html_e("for member/guest verified.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 3 <?php esc_html_e("for member logged in.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 4 <?php esc_html_e("for guest registered.","email-otp-authenticator"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $useremail = <?php esc_html_e("The applied email ID.","email-otp-authenticator"); ?><br/><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// <?php printf( esc_html__("If need to operate the internal process and messages, use %1\$s %3\$sresponse_code %2\$s and %1\$s %3\$sresponse_message%2\$s.","email-otp-authenticator"),"<strong>","</strong>","&#x24;"); ?><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// if ( $response_code == 11 )<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;// update_post_meta ( 3, "testinging_external_function", "Response Message-" . $response_message . ";" ); // <- <?php esc_html_e("Just to Test","email-otp-authenticator"); ?><br/><br/>

									}<br/>
									*/</p></div></details></article></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="toggleoptiontbl(4);"><details><summary><?php esc_html_e("External CSS Script","email-otp-authenticator"); ?> <?php if(! $isPrimeCopy) echo '<sup style="font-size:small;color:crimson;">Prime</sup>'; ?></summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="externalcss_table"><tbody style="display:table;width:100%">
									<tr valign="top">
										<th width="40%" style="padding-top:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="selectanyone(0,1)" name="emailotpauthn_addexternalcss" id="emailotpauthn_addexternalcss" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_addexternalcss',0),1); ?> > <label for="emailotpauthn_addexternalcss"><?php esc_html_e("Append External CSS Script","email-otp-authenticator"); ?></label></div></th><td width="60%" style="padding-top:0px;"><?php esc_html_e("Enable this option to append this external CSS script with the internal CSS script.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<th width="40%" style="padding-top:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="selectanyone(1,1)" name="emailotpauthn_useexternalcss" id="emailotpauthn_useexternalcss" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_useexternalcss',0),1); ?> > <label for="emailotpauthn_useexternalcss"><?php esc_html_e("Replace Internal CSS Script","email-otp-authenticator"); ?></label></div></th><td width="60%" style="padding-top:0px;"><?php esc_html_e("Enable this option to replace the internal CSS script with this external CSS script.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td colspan="2" style="padding-top:0px;"><input type="hidden" value="1" name="emailotpauthn_is_externalcss" id="emailotpauthn_is_externalcss" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_is_externalcss',0),1); ?> ><label for="emailotpauthn_mdfdextrnalcss_ta" style="vertical-align:top;width:40%;display:inline-block;font-weight:bold;"><?php esc_html_e("External CSS","email-otp-authenticator"); ?></label><span style="vertical-align:top;width:60%;display:inline-block;"><b onclick="putinternalcss()" style="margin-left:10px;color:blue;cursor:pointer;"><?php $supporting_sentence = esc_html__("Click here to view the internal CSS script here. Always Beautify to edit and Minify to save. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Click here","email-otp-authenticator"); ?></b> <?php esc_html_e("to view the internal CSS script here. Always","email-otp-authenticator"); ?> <b onclick="teternalcss(true)" style="color:blue;cursor:pointer;"><?php esc_html_e("Beautify","email-otp-authenticator"); ?></b> <?php esc_html_e("to edit and","email-otp-authenticator"); ?> <b onclick="teternalcss(false)" style="color:blue;cursor:pointer;"><?php esc_html_e("Minify","email-otp-authenticator"); ?></b> <?php esc_html_e("to save.","email-otp-authenticator"); ?></span><br/><textarea rows="12" style="width:100%" id="emailotpauthn_mdfdextrnalcss_ta" wrap="on" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"/><?php echo esc_html( $mdfdextrnalcss ); ?></textarea><div style="display:none;" id="hidden_mdfdextrnalcss"></div><textarea wrap="off" name="emailotpauthn_dfltextrnalcss" id="emailotpauthn_dfltextrnalcss" style="display:none;"/><?php echo esc_html( $dfltextrnalcss ); ?></textarea><textarea wrap="off" name="emailotpauthn_mdfdextrnalcss" id="emailotpauthn_mdfdextrnalcss" style="display:none;"/><?php echo esc_html( $mdfdextrnalcss ); ?></textarea></td>
									</tr>
								</tbody></table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><article><details><summary><?php esc_html_e("Addon Support Code","email-otp-authenticator"); ?> <sup style="font-size:small;color:#770044;"> P. A.*</sup></summary><div style="margin-left:25px;"><p>/*<br/>
									// <?php printf( esc_html__("Use this %1\$s php code %2\$sin your related page or theme function.php file to operate any further operation.","email-otp-authenticator"),"<strong>","</strong>"); ?><br/>// <?php esc_html_e("You can attach the Token parameters with the links not available in the page but used in any script.","email-otp-authenticator"); ?><br/>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">$eotpaTokenId = isset( $_GET[ 'eotpatid' ] ) ? $_GET[ 'eotpatid' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Get the 'eotpatid' parameter from URL.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">$eotpaTokenKey = isset( $_GET[ 'eotpatkey' ] ) ? $_GET[ 'eotpatkey' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Get the 'eotpatkey' parameter from URL.","email-otp-authenticator"); ?></span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">$eotpaTokenUser = isset( $_GET[ 'eotpatuser' ] ) ? $_GET[ 'eotpatuser' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Get the 'eotpatuser' parameter from URL.","email-otp-authenticator"); ?></span></div>
									​<span style="display:inline-block;float:left;">if ( ! empty( $eotpaTokenId ) && ! empty( $eotpaTokenKey ) && ! empty( $eotpaTokenUser ) ) {​</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Validate all token parameters.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;if ( strcmp( $eotpaTokenUser, '1' ) == 0 ) {</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("If this value is 1 then visitor is a registered user.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$ExistingTokenUser = get_user_by( 'id', hex2bin( $eotpaTokenId ) );</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Retrive the user details from the user id available in 'eotpatid'.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;} else {</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Else the value is simply encrypted email id of the guest user.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$ExistingTokenUser = hex2bin( $eotpaTokenUser );</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Retrive the guest email id available in 'eotpatuser'.","email-otp-authenticator"); ?></span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;$urlTokenParams = "eotpatid=" . $eotpaTokenId . "&eotpatkey=" . $eotpaTokenKey . "&eotpatuser=" . $eotpaTokenUser;</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">}</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Create URL parameter string with tokens to attach with required links.","email-otp-authenticator"); ?></span></div>
									*/</p></div></details></article><br/></td>
								</tr>
							</table></td></tr>
						</table></td>
					</tr>
					<tr>
						<td><?php /* echo '<p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="'. esc_html__("Save Changes","email-otp-authenticator") . '"  /></p>'; */ @submit_button(); ?></td>
						<?php if($eotpa_spage == 0){ ?>
						<td><input type="hidden" value="0" name="emailotpauthn_resetdefaults" id="emailotpauthn_resetdefaults" ><?php echo '<p class="submit" style="float:right;"><input type="submit" name="resetdefaults" id="resetdefaults" class="button button-secondry" value="'. esc_html__("Reset to Defaults","email-otp-authenticator") . '" onclick="return resetdefaultvals();"  /></p>'; ?></td>
						<?php } ?>
					</tr>
					</table>
					</td>
					
					</tr>
				</table>
				<hr>
				<?php if(!$isLiteCopy) {  ?>
				<h4 style="color:#000066;"><?php esc_html_e("This plugin and license key is valid for lifetime for one domain at a time only.","email-otp-authenticator"); ?><br><?php esc_html_e("However you can use this plugin and license key in another domain for three months at no cost.","email-otp-authenticator"); ?></h4>
				<?php } ?>
				<h4 style="color:red;"><?php esc_html_e("Pirated, Nulled, Cracked, Hacked or Shared copy of this plugin, Leads to easy unauthorized access to your sensitive website data.","email-otp-authenticator"); ?></h4>
				<hr>
				<h4 align="right">Visit the <a href="https://eotpa.cs7.in" target="_blank" style="text-decoration:none;color:#990000;"><?php echo esc_html( $UpgradeStr ); ?></a></h4>
				<br/>
			</div>
		</div>
    </form>
</div>
