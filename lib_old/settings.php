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

.general {
  display: table-row;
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
    <h2 style="display:inline-block;float:left;font-size:23px;font-weight:400;">Email OTP Authn Settings</h2><p style="display:inline-block;float:right;margin-top:25px;">If you have any technical issues with this plugin, <a href="admin.php?page=switch-email-otp-authenticator" style="text-decoration:none;color:blue;">switch to another version</a>.</p>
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
				$firelimit = get_fix_option('emailotpauthn_firelimit',0);
				$duralimit = get_fix_option('emailotpauthn_duralimit',0);
				$validfor = get_fix_option('emailotpauthn_validfor',0);
				$maineotpachkd = get_fix_option('emailotpauthn_enable',0);
				$cleanaftrdays = get_fix_option('emailotpauthn_cleanaftrdays',0);
				$hedrxtcolor = get_fix_option('emailotpauthn_hedrxtcolor','#666666');
				$headercolor = get_fix_option('emailotpauthn_headercolor','#00EEFF');
				$inptxtcolor = get_fix_option('emailotpauthn_inptxtcolor','#666666');
				$inptbxcolor = get_fix_option('emailotpauthn_inptbxcolor','#FFFFFF');
				$butnxtcolor = get_fix_option('emailotpauthn_butnxtcolor','#FFFFFF');
				$buttoncolor = get_fix_option('emailotpauthn_buttoncolor','#6688FF');
				$bodyxtcolor = get_fix_option('emailotpauthn_bodyxtcolor','#000000');
				$bodybgcolor = get_fix_option('emailotpauthn_bodybgcolor','#FFEEDD');
				$redirecturl = get_fix_option('emailotpauthn_redirect_url',"");
				$loginatmptlimit = get_fix_option('emailotpauthn_lognatmptlimit',0);
				$rgstrdefltrole = get_fix_option('emailotpauthn_rgstrdefltrole',"");
				$rgstrtermouurl = get_fix_option('emailotpauthn_rgstrtermouurl',"");
				$regredirecturl = get_fix_option('emailotpauthn_rgstrredrcturl',"");
				$regatmptlimit = get_fix_option('emailotpauthn_rgstratmptlmit',0);
				$mmbrvrfrdcturl = get_fix_option('emailotpauthn_mmbrvrfrdcturl',"");
				$mmbrofrdcturls = get_fix_option('emailotpauthn_mmbrofrdcturls',"");
				$useratmptlimit = get_fix_option('emailotpauthn_useratmptlimit',0);
				$mmbrrjtrdcturl = get_fix_option("emailotpauthn_mmbrrjtrdcturl","");
				$tokenvlidfrmbr = get_fix_option('emailotpauthn_tokenvlidfrmbr',0);
				$gustvrfrdcturl = get_fix_option('emailotpauthn_gustvrfrdcturl',"");
				$gustofrdcturls = get_fix_option('emailotpauthn_gustofrdcturls',"");
				$guestatmptlmit = get_fix_option('emailotpauthn_guestatmptlmit',0);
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
				if($loginatmptlimit > 99){
					$loginatmptlimit = 99;
					update_option("emailotpauthn_lognatmptlimit", $loginatmptlimit);
				}
				if($regatmptlimit > 99){
					$regatmptlimit = 99;
					update_option("emailotpauthn_rgstratmptlmit", $regatmptlimit);
				}
				if($useratmptlimit > 99){
					$useratmptlimit = 99;
					update_option("emailotpauthn_useratmptlimit", $useratmptlimit);
				}
				if($tokenvlidfrmbr > 1440){
					$tokenvlidfrmbr = 1440;
					update_option("emailotpauthn_tokenvlidfrmbr", $tokenvlidfrmbr);
				}
				if($guestatmptlmit > 99){
					$guestatmptlmit = 99;
					update_option("emailotpauthn_guestatmptlmit", $guestatmptlmit);
				}
				if($tokenvlidfrgst > 1440){
					$tokenvlidfrgst = 1440;
					update_option("emailotpauthn_tokenvlidfrgst", $tokenvlidfrgst);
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
				if($loginatmptlimit < 0){
					$loginatmptlimit = 0;
					update_option("emailotpauthn_lognatmptlimit", $loginatmptlimit);
				}
				if($regatmptlimit < 0){
					$regatmptlimit = 0;
					update_option("emailotpauthn_rgstratmptlmit", $regatmptlimit);
				}
				if($useratmptlimit < 0){
					$useratmptlimit = 0;
					update_option("emailotpauthn_useratmptlimit", $useratmptlimit);
				}
				if($tokenvlidfrmbr < 0){
					$tokenvlidfrmbr = 0;
					update_option("emailotpauthn_tokenvlidfrmbr", $tokenvlidfrmbr);
				}
				if($guestatmptlmit < 0){
					$guestatmptlmit = 0;
					update_option("emailotpauthn_guestatmptlmit", $guestatmptlmit);
				}
				if($tokenvlidfrgst < 0){
					$tokenvlidfrgst = 0;
					update_option("emailotpauthn_tokenvlidfrgst", $tokenvlidfrgst);
				}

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
				$UpgradeStr = '';
				if($isPrimeCopy) {
					$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
					$UpgradeStr = '';
				} elseif($isProCopy) {
					$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
					$UpgradeStr = 'Upgrage to PRIME';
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
					$UpgradeStr = 'Upgrage to PRO / PRIME';
				}
				if(! $isProCopy) {
					$this->load_custom_assets(); //Rating-Request
					$this->load_help_desk(); //Rating-Request
					?><style> .general {display: none;} .login {display: table-row;} </style><?php
				}
				if(! $isProCopy) {
					$firelimit = 0;
					$duralimit = 0;
					$validfor = 0;
					$redirectout = "";
					$useratmptlimit = 0;
					$mmbrvrfrdcturl = "";
					$emailsubject = "";
					$emailbody = "";
				}
				if(! $isPrimeCopy) {
					$rgstrdefltrole = "";
					$rgstrtermouurl = "";
					$regredirecturl = "";
					$cleanaftrdays = 0;
					$regatmptlimit = 0;
					$gustvrfrdcturl = "";
					$guestatmptlmit = 0;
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
				if($emailsubject == "") $emailsubject = 'Hi {{first_name}}, check your OTP here.';
				if($emailbody == "") $emailbody = '<table width="100%" cellpadding="0" cellspacing="0" align="center" bgcolor="f5f5f5"><tr><td>
	<table width="650" align="center"><tr><td>
		<p class="font_18 pd_lft_25">We have received a one time password request.</p>
		<p class="font_17">Your new OTP is <strong>{{otp_code}}</strong></p>
		<p class="font_17">Website: {{site_url}}</p>
	</td></tr></table>
	<table  width="100%" height="40" bgcolor="c5c5c5"  align="center" cellpadding="0" cellspacing="0"><tr><td valign="top" align="center">
		<p>This secure OTP is generated by : <span style="font-weight:bold;color:#000066;">Email OTP Authenticator</span></p>
	</td></tr></table>
</td></tr></table>';
			if($total_installed_eotpa > 1){ ?>
				<div align="center" style="position:absolute;Width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.6);display:block;z-index:99;top:0%;left:-0.7%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;"><div style="position:sticky;top:200px;display:inline-block;"><h1 style="color:white;">More than ONE plugin is installed.</h1><br><big>Deactivate and Delete Extra Email OTP Authenticator Plugins.</big></div></div>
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
						warnmsgttl.innerText = "ADDON+PRIME SERVICE";
						warnmsgtxt.innerHTML = "<div style='text-align:left;background:#4d4d4d;text-shadow:none;padding:20px;display:inline-block;'>Tickout the Addon+Prime service to use all PAID features in FREE.<br/>The difference between these two plugins is as follows:<br/><br/>FREE: The class file is separate & stored on the plugin's server.<br/>PAID: The class file is included & stored on your website's server.<br/><br/>FREE: The features are served through API.<br/>PAID: The features are served through the plugin's file.<br/><br/>FREE: The process through API is relatively slow.<br/>PAID: The process through plugin's file is very fast.<br/><br/>FREE: There is a limit of 5 OTPs per minute.<br/>PAID: There is no OTP Limit.<br/><br/>FREE: Enjoy the free plugin or Addon+Prime service for LIFETIME.<br/>PAID: <a href='https://eotpa.cs7.in' target='_blank' style='text-decoration:none;color:#0099bb;'><?php echo esc_html( $UpgradeStr ); ?></a> to enjoy the premium features.</div>";
					} else if(maintbl){
						if(msgflagnum == 1){
							warnmsgttl.innerText = "EMAIL ID IS INACTIVE";
							warnmsgtxt.innerText = "Open EMAIL tab here, and validate the SEND FROM email id.";
						} else if(msgflagnum == 2){
							warnmsgttl.innerText = "SAVE SETTING BEFORE ACTIVATION";
							warnmsgtxt.innerText = "Save the active settings, then validate the SEND FROM email id.";
						} else if(msgflagnum == 3){
							warnmsgttl.innerText = "EMAIL ID IS INVALID";
							warnmsgtxt.innerText = "Put the correct email id, then validate the SEND FROM email id.";
						} else if(msgflagnum == 4){
							warnmsgttl.innerText = "ACTIVATE WITH LICENSE KEY";
							warnmsgtxt.innerHTML = "Open INTEGRATION tab, Click on The Exalter Option,<br/>Put the License Key, and Activate this plugin.";
						} else if(msgflagnum == 5){
							warnmsgttl.innerText = "ACTIVATE WITH DEMO LICENSE KEY";
							warnmsgtxt.innerHTML = "Open INTEGRATION tab, Click on The Exalter Option,<br/>Put the License Key as: <b>Not_Required</b>, and Activate this plugin.<br/>However, you can deactivate the Addon+Prime service to use the running License key.";
						} else {
							warnmsgttl.innerText = "PANEL IS INACTIVE";
							warnmsgtxt.innerText = "Activate the panel to proceed.";
						}
					} else {
						warnmsgttl.innerText = "SETTING IS INACTIVE";
						warnmsgtxt.innerText = "Activate the Email OTP Authenticator to proceed.";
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
					if (externalcssbox.value.length < 2 || confirm('Are you ready to replace your CSS Script.?')){
						if(externalcscrpt.length > 1){
								externalcsshdnbox.innerHTML = externalcscrpt;
								externalcssbox.value = bmeternalcss(externalcsshdnbox.innerText,true);
						} else {
							externalcssbox.value = "Display the OTP popup once to load the internal CSS script.";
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
				window.onload = function() { setupelmns(); };
			</script>
			<style>
				.block { display: table; }
				.row   { display: table-row; width: 100%; height: 25px;}
				.cell { display: table-cell; width: 50%; cursor:pointer;}
			</style>
			<div class="first emailotpauthn-tab" id="div-emailotpauthn-general">
				<table class="form-table">  
				<tr>
				<td style="vertical-align:top;"><table width="100%">
					<tr valign="top">
						<th><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns()" name="emailotpauthn_enable" id="emailotpauthn_enable" <?php checked(get_fix_option('emailotpauthn_enable',0),1); ?> /> <label for="emailotpauthn_enable">Enable Email OTP Authenticator<?php echo $PluginMode; ?></label></div><div style="margin-left:40px;color:#009999;">Watch this <a href="https://youtu.be/6CdEEWjDP6c" target="_blank"style="color:#000999;font-size:small;text-decoration:none;">setup video</a> and <a href="https://www.youtube.com/playlist?list=PLejxSgaAF5HT237fJbvbmG-_GcIdZLtiF" target="_blank"style="color:#000999;font-size:small;text-decoration:none;">tutorials</a></div></th><th style="text-align:right;"><?php if($showextremedemo && (! $isExtremeCopy || $isLiteCopy)) echo '<div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_extremedemo" id="emailotpauthn_extremedemo" ' . checked(get_fix_option('emailotpauthn_extremedemo',0),1,false) . ' > <label for="emailotpauthn_extremedemo" style="color:#666666;">Activate Addon+Prime Service.</label></div><label style="color:#009999;font-size:small;cursor:pointer;" onclick="disablednote(6);">What is Addon+Prime Service ?</label>'; ?></th>
					</tr>
					<tr valign="top">
						<td style="position:relative;" colspan="2">
						<div id="warnmsgdiv" align="center" style="position:absolute;width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.6);display:none;z-index:99;left:0%;top:0%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;" onclick="hidethis(this)"><h1 id="warnmsgttl" style="color:white;margin-top:100px;"></h1><br><big id="warnmsgtxt"></big></div>
						<table id="emailotpauthn_table" width="100%">
							<tr valign="top" style="background-color:#FF7788;">
								<td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table width="100%"><tr><td class="tab <?php if($isProCopy) echo 'activetab'; ?>" onclick="opensetting(this, 'general')" style="background-color:#FF9988;"><h1>General</h1></td><td class="tab <?php if(! $isProCopy) echo 'activetab'; ?>" onclick="opensetting(this, 'login')" style="background-color:#FF9988;"><h1>Login</h1></td><td class="tab" onclick="opensetting(this, 'verify')" style="background-color:#FF9988;"><h1>Verify User</h1></td><td class="tab" onclick="opensetting(this, 'register')" style="background-color:#FF9988;"><h1>Register</h1></td><td class="tab" onclick="opensetting(this, 'vguest')" style="background-color:#FF9988;"><h1>Verify Guest</h1></td><td class="tab" onclick="opensetting(this, 'email')" style="background-color:#FF9988;"><h1>Email</h1></td><td class="tab" onclick="opensetting(this, 'integration')" style="background-color:#FF9988;"><h1>Integration</h1></td><td class="tab" onclick="opensetting(this, 'snippets')" style="background-color:#FF9988;"><h1>Snippets</h1></td></tr></table></td>
							</tr>
							<tr class="tabcontent general"><td width="100%" colspan="2" style="padding:0px 0px 0px 0px;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2" style="padding: 10px 0px 0px 5px;"><h3 style="margin:0px;">Template</h3></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label style="color:#000000;">Title Bar </label>&#9;&#9;<label>Back: </label><input type="color" value="<?php echo esc_js( $headercolor ); ?>" name="emailotpauthn_headercolor" id="emailotpauthn_headercolor" />&#9;&#9;<label>Font: </label><input type="color" value="<?php echo esc_js( $hedrxtcolor ); ?>" name="emailotpauthn_hedrxtcolor" id="emailotpauthn_hedrxtcolor" /></pre></th><td width="60%">Set the title bar background color and font color of authentication dialog box.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label style="color:#000000;">Input Box </label>&#9;<label>Back: </label><input type="color" value="<?php echo esc_js( $inptbxcolor ); ?>" name="emailotpauthn_inptbxcolor" id="emailotpauthn_inptbxcolor" />&#9;&#9;<label>Font: </label><input type="color" value="<?php echo esc_js( $inptxtcolor ); ?>" name="emailotpauthn_inptxtcolor" id="emailotpauthn_inptxtcolor" /></pre></th><td width="60%">Set the input box background color and font color of authentication dialog box.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label style="color:#000000;">Button </label>&#9;&#9;<label>Back: </label><input type="color" value="<?php echo esc_js( $buttoncolor ); ?>" name="emailotpauthn_buttoncolor" id="emailotpauthn_buttoncolor" />&#9;&#9;<label>Font: </label><input type="color" value="<?php echo esc_js( $butnxtcolor ); ?>" name="emailotpauthn_butnxtcolor" id="emailotpauthn_butnxtcolor" /></pre></th><td width="60%">Set the button background color and font color of authentication dialog box.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label style="color:#000000;">Body </label>&#9;&#9;<label>Back: </label><input type="color" value="<?php echo esc_js( $bodybgcolor ); ?>" name="emailotpauthn_bodybgcolor" id="emailotpauthn_bodybgcolor" />&#9;&#9;<label>Font: </label><input type="color" value="<?php echo esc_js( $bodyxtcolor ); ?>" name="emailotpauthn_bodyxtcolor" id="emailotpauthn_bodyxtcolor" /></pre></th><td width="60%">Set the body background color and font color of authentication dialog box.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isoneinputbox" id="emailotpauthn_isoneinputbox" <?php checked(get_fix_option('emailotpauthn_isoneinputbox',0),1); ?> > <label for="emailotpauthn_isoneinputbox">Display single textbox for 6 digit OTP</label></div></th><td width="60%">Enable this option to display single input box for 6 digit OTP in authentication dialog box.<br/>Disable this option to display 6 separate input boxes for 6 digit OTP.</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding: 0px 0px 0px 5px;"><h3 style="margin:0px;">Automate</h3></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_firelimit">Send Max </label>&#9;<input type="number" value="<?php echo esc_js( $firelimit ); ?>" name="emailotpauthn_firelimit" id="emailotpauthn_firelimit" min="0" max="99"/> Times<?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></pre></th><td width="60%">Maximum number of attempts to send email with OTP within the period described in minutes below. Put 0 for unlimited, max 99 times.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_duralimit">Within </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $duralimit ); ?>" name="emailotpauthn_duralimit" id="emailotpauthn_duralimit" min="0" max="1440"/> Minutes<?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></pre></th><td width="60%">The amount of time, in minutes. After this time the above OTP sending limit will be reset at 0 to restart the counting. Put 0 for lifetime, max 1440 minutes.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_validfor">Valid for </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $validfor ); ?>" name="emailotpauthn_validfor" id="emailotpauthn_validfor" min="0" max="1440"/> Minutes<?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></pre></th><td width="60%">The amount of time, in minutes. After this period, the OTP will be expired. Put 0 for lifetime, max 1440 minutes.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_generateotplog" id="emailotpauthn_generateotplog" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_generateotplog',0),1); ?> /> <label for="emailotpauthn_generateotplog">Generate OTP Attempts Log</label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%">Enable this option to generate the OTP attempts detiail and create the log to review.<br/>See the <a href="admin.php?page=log-email-otp-authenticator" target="_blank" style="text-decoration:none;color:#990000;">available Log</a>.</td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;margin-bottom:20px;"><label for="emailotpauthn_cleanaftrdays">Wipe in </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $cleanaftrdays ); ?>" name="emailotpauthn_cleanaftrdays" id="emailotpauthn_cleanaftrdays" min="0" max="99"/> Days<?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></pre></th><td width="60%">The duration, in days. After this period, log details and scrap left by Guest Users in the incomplete process of OTP verification will be wiped out from the database. Put 0 to deactivate, max 99 days.</td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent login"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_logination','logination_table')" name="emailotpauthn_logination" id="emailotpauthn_logination" <?php checked(get_fix_option('emailotpauthn_logination',0),1); ?> /> <label for="emailotpauthn_logination">Activate Login Panel</label></div></th><td width="60%">For Registered Users Only. Activate to allow users to login only with OTP.</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="logination_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_redirectaftrlogin" id="emailotpauthn_redirectaftrlogin" <?php checked(get_fix_option('emailotpauthn_redirectaftrlogin',0),1); ?> /> <label for="emailotpauthn_redirectaftrlogin">Redirect users after successful Log in.</label></div></th><td width="60%">Enable this option to redirect users to the URL defined below after successful log-in.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_redirect_url">Redirect URL <small>After Login</small></label><br/><input type="text" value="<?php echo esc_url( $redirecturl ); ?>" name="emailotpauthn_redirect_url" id="emailotpauthn_redirect_url"  size="40"/></th><td width="60%">Define url to redirect after logged in with OTP verification.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_lognatmptlimit">Wrong OTP Limit</label> <input type="number" value="<?php echo esc_js( $loginatmptlimit ); ?>" name="emailotpauthn_lognatmptlimit" id="emailotpauthn_lognatmptlimit" min="0" max="99"/> Times</th><td width="60%">Maximum number of attempts to enter wrong code for one received OTP. Put 0 for unlimited, max 99 times.</td>
										</tr>
									</table></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent verify"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_authentication','authentication_table')" name="emailotpauthn_authentication" id="emailotpauthn_authentication" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_authentication',0),1); ?> /> <label for="emailotpauthn_authentication">Activate User Verification Panel</label><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></div></th><td width="60%">For Registered Users Only. Activate to verify users to access any permissible data even without login.</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="authentication_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_askuseremail" id="emailotpauthn_askuseremail" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_askuseremail',0),1); ?> /> <label for="emailotpauthn_askuseremail">Ask users to re-enter their email ID.</label></div></th><td width="60%">Enable this option to ask logged in users to enter their email ID to verify. Disable this option to auto-fill logged in user email ID that are unable to be viewed or edited.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_wrongotplogout" id="emailotpauthn_wrongotplogout" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_wrongotplogout',0),1); ?> /> <label for="emailotpauthn_wrongotplogout">Log out the user with wrong OTP.</label></div></th><td width="60%">Enable this option to log out and redirect the logged in users to the URL defined below after the number of incorrect OTP attempts is exceeded.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_redirect_out">Redirect URL <small>After Logout</small></label><br/><input type="text" value="<?php echo esc_url( $redirectout ); ?>" name="emailotpauthn_redirect_out" id="emailotpauthn_redirect_out"  size="40"/></th><td width="60%">Define url to redirect after logged out when wrong OTP attempts exceeded.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_mmbrvrfynrdrct" id="emailotpauthn_mmbrvrfynrdrct" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_mmbrvrfynrdrct',0),1); ?> /> <label for="emailotpauthn_mmbrvrfynrdrct">Redirect users after verification</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">Enable this option to redirect the users to the URL defined below after successful OTP verification.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrvrfrdcturl">Redirect URL <small>After Verification</small></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $mmbrvrfrdcturl ); ?>" name="emailotpauthn_mmbrvrfrdcturl" id="emailotpauthn_mmbrvrfrdcturl"  size="40"/></th><td width="60%">Define the URL to redirect users after successful OTP verification. <b>Home page can not be Locked.</b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_mmbristokenkey" id="emailotpauthn_mmbristokenkey" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_mmbristokenkey',0),1); ?> /> <label for="emailotpauthn_mmbristokenkey">Lock the redirected URL with token key</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">Enable this option to add a token key to the above redirected URL to identify the members on your page and Lock the page for non-registered or non-verified users. <b>Admin can not be Locked.</b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrofrdcturls">URL List to Lock <small>(enter comma, separated URLs)</small><sup style="color:#770044;"> P. A.*</sup></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_mmbrofrdcturls" id="emailotpauthn_mmbrofrdcturls"/><?php echo esc_html( $mmbrofrdcturls ); ?></textarea></th><td width="60%">Define the comma(,) separated URLs here to Lock the pages with the above redirected URL.<br>The valid token key will be included in the COOKIES for these locked URLs on your pages.<br>The part of URL as https://, http://, www. and URL parameters will be ignored here.<br>You can use <b>wildcards</b> (see email tab) as <b>? *</b> here. E.g.: domain.com/xyz??/,domain.com/* etc.<br/>The text "Login" cannot be filtered by wildcards. <i>Use addon support code for other customization.</i></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_tokenvlidfrmbr">Valid for </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $tokenvlidfrmbr ); ?>" name="emailotpauthn_tokenvlidfrmbr" id="emailotpauthn_tokenvlidfrmbr" min="0" max="1440"/> Minutes<sup style="color:#770044;"> P. A.*</sup></th><td width="60%">The amount of time, in minutes. After this period, the token key will be expired and the URL/page can not be re-visited or reload with the same token key. Put 0 for lifetime, max 1440 minutes.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_excldlogdinmbr" id="emailotpauthn_excldlogdinmbr" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_excldlogdinmbr',0),1); ?> /> <label for="emailotpauthn_excldlogdinmbr">Exclude the Logged in users.</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">Enable this option to unlock the Locked URLs/pages for Logged in users.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrrjtrdcturl">URL to divert <small>members with invalid token key</small></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $mmbrrjtrdcturl ); ?>" name="emailotpauthn_mmbrrjtrdcturl" id="emailotpauthn_mmbrrjtrdcturl"  size="40"/></th><td width="60%">Define the url to divert the users visited the above redirected URL with invalid token key.<br>Leave blank to divert to the home page. Don't put any of the above Locked URLs here.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_useratmptlimit">Wrong OTP Limit</label> <input type="number" value="<?php echo esc_js( $useratmptlimit ); ?>" name="emailotpauthn_useratmptlimit" id="emailotpauthn_useratmptlimit" min="0" max="99"/> Times</th><td width="60%">Maximum number of attempts to enter wrong code for one received OTP. Put 0 for unlimited, max 99 times.</td>
										</tr>
									</table></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent register"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_rgstrauthnticn','rgstrauthnticn_table')" name="emailotpauthn_rgstrauthnticn" id="emailotpauthn_rgstrauthnticn" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrauthnticn',0),1); ?> /> <label for="emailotpauthn_rgstrauthnticn">Activate Registration Panel</label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%">For Guest Users Only. Activate to allow guests to register, only with the email and OTP.</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="rgstrauthnticn_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_regtrdusername" id="emailotpauthn_regtrdusername" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_regtrdusername',0),1); ?> /> <label for="emailotpauthn_regtrdusername">Generate username based on the user email.</label></div></th><td width="60%">Enable this option to generate username from the word available before '@' in user email.<br>Disable this option to use the full email address as the username for new registration.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrdefltrole">Default Role</label> <select name="emailotpauthn_rgstrdefltrole" id="emailotpauthn_rgstrdefltrole"/><?php echo wp_kses( $rgstrdefltrole,array('option' => array('disabled' => array(),'selected' => array(),'value' => array()))); ?></select></th><td width="60%">Select the detault role when the user registered with this plugin. All existing roles are listed here except Administrator, Editor, Author, Contributor and Shop Manager.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrshowterms" id="emailotpauthn_rgstrshowterms" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrshowterms',0),1); ?> /> <label for="emailotpauthn_rgstrshowterms">Show 'Agree to the terms of use' checkbox.</label></div></th><td width="60%">Enable this option to show checkbox in the OTP popup to users to accept the terms of use before registration.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrtermouurl">The URL <small>to connect the link with terms of use.</small></label><br/><input type="text" value="<?php echo esc_url( $rgstrtermouurl ); ?>" name="emailotpauthn_rgstrtermouurl" id="emailotpauthn_rgstrtermouurl"  size="40"/></th><td width="60%">Define the URL to add the link with the Terms of Use text in the OTP popup.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrthnlogdin" id="emailotpauthn_rgstrthnlogdin" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrthnlogdin',0),1); ?> /> <label for="emailotpauthn_rgstrthnlogdin">Log in after successful Registration.</label></div></th><td width="60%">Enable this option to login the users after successful registration.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrthnredrct" id="emailotpauthn_rgstrthnredrct" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_rgstrthnredrct',0),1); ?> /> <label for="emailotpauthn_rgstrthnredrct">Redirect after successful Registration.</label></div></th><td width="60%">Enable this option to redirect users to the URL defined below after successful registration.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrredrcturl">Redirect URL <small>After Registration</small></label><br/><input type="text" value="<?php echo esc_url( $regredirecturl ); ?>" name="emailotpauthn_rgstrredrcturl" id="emailotpauthn_rgstrredrcturl"  size="40"/></th><td width="60%">Define url to redirect after registration with OTP verification.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstratmptlmit">Wrong OTP Limit</label> <input type="number" value="<?php echo esc_js( $regatmptlimit ); ?>" name="emailotpauthn_rgstratmptlmit" id="emailotpauthn_rgstratmptlmit" min="0" max="99"/> Times</th><td width="60%">Maximum number of attempts to enter wrong code for one received OTP. Put 0 for unlimited, max 99 times.</td>
										</tr>
									</table></td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent vguest"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_guestauthnticn','guestauthnticn_table')" name="emailotpauthn_guestauthnticn" id="emailotpauthn_guestauthnticn" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_guestauthnticn',0),1); ?> /> <label for="emailotpauthn_guestauthnticn">Activate Guest Verification Panel</label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%">For Guest Users Only. Activate to verify users to access any permissible data without registration.</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="guestauthnticn_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gustvrfynrdrct" id="emailotpauthn_gustvrfynrdrct" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_gustvrfynrdrct',0),1); ?> /> <label for="emailotpauthn_gustvrfynrdrct">Redirect guests after verification</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">Enable this option to redirect guest users to the URL defined below after successful OTP verification.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustvrfrdcturl">Redirect URL <small>After Verification</small></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $gustvrfrdcturl ); ?>" name="emailotpauthn_gustvrfrdcturl" id="emailotpauthn_gustvrfrdcturl"  size="40"/></th><td width="60%">Define the URL to redirect guests after successful OTP verification. <b>Home page can not be Locked.</b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gustistokenkey" id="emailotpauthn_gustistokenkey" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_gustistokenkey',0),1); ?> /> <label for="emailotpauthn_gustistokenkey">Lock the redirected URL with token key</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">Enable this option to add a token key to the above redirected URL to identify the guest users on your page and Lock the page for registered or non-verified users. <b>Admin can not be Locked.</b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustofrdcturls">URL List to Lock <small>(enter comma, separated URLs)</small><sup style="color:#770044;"> P. A.*</sup></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_gustofrdcturls" id="emailotpauthn_gustofrdcturls"/><?php echo esc_html( $gustofrdcturls ); ?></textarea></th><td width="60%">Define the comma(,) separated URLs here to Lock the pages with the above redirected URL.<br>The valid token key will be included in the COOKIES for these locked URLs on your pages.<br>The part of URL as https://, http://, www. and URL parameters will be ignored here.<br>You can use <b>wildcards</b> (see email tab) as <b>? *</b> here. E.g.: domain.com/xyz??/,domain.com/* etc.<br/>The text "Login" cannot be filtered by wildcards. <i>Use addon support code for other customization.</i></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_tokenvlidfrgst">Valid for </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $tokenvlidfrgst ); ?>" name="emailotpauthn_tokenvlidfrgst" id="emailotpauthn_tokenvlidfrgst" min="0" max="1440"/> Minutes<sup style="color:#770044;"> P. A.*</sup></th><td width="60%">The amount of time, in minutes. After this period, the token key will be expired and the URL/page can not be re-visited or reload with the same token key. Put 0 for lifetime, max 1440 minutes.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_excldlogdinusr" id="emailotpauthn_excldlogdinusr" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_excldlogdinusr',0),1); ?> /> <label for="emailotpauthn_excldlogdinusr">Exclude the Logged in users.</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">Enable this option to unlock the Locked URLs/pages for Logged in users.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustrjtrdcturl">URL to divert <small>visitors with invalid token key</small></label><sup style="color:#770044;"> P. A.*</sup><br/><input type="text" value="<?php echo esc_url( $gustrjtrdcturl ); ?>" name="emailotpauthn_gustrjtrdcturl" id="emailotpauthn_gustrjtrdcturl"  size="40"/></th><td width="60%">Define the url to divert the users visited the above redirected URL with invalid token key.<br>Leave blank to divert to the home page. Don't put any of the above Locked URLs here.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_guestatmptlmit">Wrong OTP Limit</label> <input type="number" value="<?php echo esc_js( $guestatmptlmit ); ?>" name="emailotpauthn_guestatmptlmit" id="emailotpauthn_guestatmptlmit" min="0" max="99"/> Times</th><td width="60%">Maximum number of attempts to enter wrong code for one received OTP. Put 0 for unlimited, max 99 times.</td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;"></td>
								</tr>
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2" style="margin-left:20px;"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isontokenaddon" id="emailotpauthn_isontokenaddon" <?php echo esc_html($isontokenaddon); ?> onchange="tokenaddonchanged()"> <label for="emailotpauthn_isontokenaddon">Turn on The Token Key Addon</label><sup style="color:#770044;"> P. A.*</sup></div></th><td width="60%">This is an auto enable option to turn on this <strong style="color:#770044;">*Powered by Addon</strong> feature.<br>Visit the <a href="https://eotpa.cs7.in/#purchase" target="_blank" style="text-decoration:none;color:#990000;">plugin website</a> to get the addon and activate it.<br>&nbsp;</td>
								</tr>
							</table></td></tr>
							<tr class="tabcontent email"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="setupelmns('emailotpauthn_emailsettings','emailsettings_table')" name="emailotpauthn_emailsettings" id="emailotpauthn_emailsettings" <?php checked(get_fix_option('emailotpauthn_emailsettings',0),1); ?> /> <label for="emailotpauthn_emailsettings">Activate Email Panel</label></div></th><td width="60%">Activate this panel to edit and implement these email settings.</td>
								</tr>
								<tr valign="top"><td colspan="2"><table id="emailsettings_table" width="100%">
								<tr valign="top">
									<td><table style="margin-left:20px;margin-tops:-20px;" width="100%">
										<tr valign="top">
											<th width="40%" style="padding-top:0px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" onchange="selectanyone(0)" value="1" name="emailotpauthn_isblockemails" id="emailotpauthn_isblockemails" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_isblockemails',0),1); ?> > <label for="emailotpauthn_isblockemails">Block disposable email providers domain</label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%" style="padding-top:0px;padding-bottom:0px;">Enable this option to block all disposable/temporary/unwanted email providers domains. Don't use it with 'Allow specific email providers' facility available below.<br>This <a href="<?php echo esc_url($helphtml); ?>" target="_blank" style="text-decoration:none;">domains list</a> may be helpful.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_blockedemails">Domain List to block <small>(enter comma, separated domains)</small></label><br/><textarea rows="3" cols="45" wrap="hard" name="emailotpauthn_blockedemails" id="emailotpauthn_blockedemails"/><?php echo substr(esc_url( $blockedemails ),7); ?></textarea></th><td width="60%">Define the email providers domains in this box, separated with comma(,) including  <b onclick="showhidewildcards()" style="color:blue;cursor:pointer;">wildcards</b> as <b>? *</b> here, if required. E.g.: <big>dmail.xyz,fake.iot,xxx??.com,rig*.org</big> etc.</td>
										</tr>
										<tr valign="top" id="wildcarddetails" style="display:none;"><td style="padding:0px;" colspan="2"><table style="background-color:#DDFFBB;border:1px green solid;" width="100%">
										<tr style="background-color:#CCFF77;"><th style="padding:5px;width:15%;text-align:center;">Wildcard</th><th style="padding:5px;">Description</th></tr>
										<tr><th style="padding:10px;text-align:center;">?</th><td style="padding:10px;">Question mark will match any single character. For example, pattern "mail?.com" will match "mail1.com" and "mailA.com", but will not match "mail10.com".</td></tr>
										<tr><th style="padding:10px;text-align:center;">*</th><td style="padding:10px;">Asterisk will match zero or more characters. For example, pattern "mail*.com" will match "mail.com" and "mailbar.com".</td></tr>
										<tr><th style="padding:10px;text-align:center;">[ ]</th><td style="padding:10px;">Square brackets are used to create ranges of ASCII codepoints or sets of characters. For example, pattern "mail[45].com" will match "mail4.com" and "mail5.com", but will not match "mailg.com" or "mail7.com". Well known ranges are [0-9], [a-z], and [A-Z]. Multiple sets and ranges can be used at the same time, for example [0-9a-zABC].</td></tr>
										<tr><th style="padding:10px;text-align:center;">!</th><td style="padding:10px;">Exclamation mark is used to negate characters within square brackets. For example, "[!A-Z]*.org" will match "dmail.org", but will not match "Dmail.org".</td></tr>
										<tr><th style="padding:10px;text-align:center;">\</th><td style="padding:10px;">Backslash is used to escape special characters. For example, "Mail\?" will match "Mail?", but will not match "Mails".</td></tr>
										</table></td></tr>
										<tr valign="top">
											<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" onchange="selectanyone(1)" value="1" name="emailotpauthn_isallowemails" id="emailotpauthn_isallowemails" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_isallowemails',0),1); ?> > <label for="emailotpauthn_isallowemails">Allow only specific email providers domain</label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;">Enable this option to allow only some vaid/specific/selected email providers domains. Don't use it with 'Block disposable email providers' facility available above.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_allowedemails">Domain List to allow <small>(enter comma, separated domains)</small></label><br/><textarea rows="3" cols="45" wrap="hard" name="emailotpauthn_allowedemails" id="emailotpauthn_allowedemails"/><?php echo substr(esc_url( $allowedemails ),7); ?></textarea></th><td width="60%">Define the email providers domains in this box, separated with comma(,) including  <b onclick="showhidewildcards()" style="color:blue;cursor:pointer;">wildcards</b> as <b>? *</b> here, if required. E.g.: <big>gmail.xyz,yahoo.org,bnm?.com,zimba*.in</big> etc.</td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isblockmailid" id="emailotpauthn_isblockmailid" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_isblockmailid',0),1); ?> > <label for="emailotpauthn_isblockmailid">Block specific email addresses</label><?php if(! $isPrimeCopy) echo '<sup style="color:crimson;"> Prime</sup>'; ?></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;">Enable this option to block any fake/malicious/unwanted email addresses from all activities through the features of this plugin.</td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_blockedmailid">Email List to block <small>(enter comma, separated emails)</small></label><br/><textarea rows="3" cols="45" wrap="hard" name="emailotpauthn_blockedmailid" id="emailotpauthn_blockedmailid"/><?php echo substr(esc_url( $blockedmailid ),7); ?></textarea></th><td width="60%">Define the email addresses in this box, separated with comma(,) including  <b onclick="showhidewildcards()" style="color:blue;cursor:pointer;">wildcards</b> as <b>? *</b> here, if required. E.g.: <big>theidiot@zimba.in,fake*@dmail?.xyz</big> etc.</td>
										</tr>
										<tr valign="top"><th colspan="2">
											<span style="color:maroon;">BEWARE:</span> &nbsp;Use wildcards very carefully, as matching with them may block even legitimate domains and emails.<br>
											<span style="color:maroon;">NOTE:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Email will be sent to blocked/rejected email addresses to avoid operational delays, but the OTP will not be verified.
										</th>
										</tr>
									</table>
									</td>
								</tr>
								<tr valign="top">
									<td colspan="2"><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;margin-bottom:20px;">
									<div style="margin-left:20px;"><p style="margin-bottom:10px;"><b>Before validating it :</b> Setup your <a href="https://www.google.com/search?q=how+to+setup+WordPress+email+SMTP" target="_blank" style="text-decoration:none;">WordPress Email SMTP</a> to send emails from this email id.</p><label for="emailotpauthn_sendfromemail"><strong>Send From : </strong></label><input type="text" value="<?php echo esc_html( $sendfromemail ); ?>" name="emailotpauthn_sendfromemail" id="emailotpauthn_sendfromemail" onkeyup="readytovalidate();" onchange="readytovalidate();" size="40"/> <strong id="isactvfrmmail" style="font-weight:bold;color:<?php echo ($isactvfrmmail ? "#22bb00" : "#FF0000"); ?>;" class="wp-exclude-emoji"><?php echo ($isactvfrmmail ? " &#10004; &nbsp;&nbsp;Active" : " &#10008; &nbsp;&nbsp;Inactive"); ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="button button-primary" id="activatefromemail" onclick="actvtfromemail();" style="background:#aa3300;border-color:#aa3300;letter-spacing:1px;font-weight:450;"><?php echo esc_html($isactvfrmmail ? 'inValidate' : 'Validate'); ?></button><input type="hidden" value="<?php echo esc_js( $isactvfrmmail ); ?>" name="emailotpauthn_isactvfrmmail" id="emailotpauthn_isactvfrmmail"/><input type="hidden" value="<?php echo esc_html( $sendfromcmail ); ?>" name="emailotpauthn_sendfromcmail" id="emailotpauthn_sendfromcmail"/><input type="hidden" value="<?php echo esc_html( $isaddonfilplcd ); ?>" name="emailotpauthn_isaddonfilplcd" id="emailotpauthn_isaddonfilplcd"/><input type="hidden" value="<?php echo esc_html( $otplogedpostid ); ?>" name="emailotpauthn_otplogedpostid" id="emailotpauthn_otplogedpostid"/></div><hr style="height:2px;border-width:0;color:#FF9988;background-color:#FF9988;margin-top:25px;">
									</td>
								</tr>
								<tr valign="top">
									<td><table style="margin-left:20px;" width="100%">
										<tr valign="top"><th width="40%" style="padding-top:40px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_customization" id="emailotpauthn_customization" <?php checked(( ! $isProCopy ) ? 0 : get_fix_option('emailotpauthn_customization',0),1); ?> /> <label for="emailotpauthn_customization">Customize Email to send OTP</label><?php if(! $isProCopy) echo '<sup style="color:red;"> Pro</sup>'; ?></div></th><td width="60%" style="padding-top:40px;padding-bottom:0px;">Enable this option to customize the email to send OTP with these available email fields.<br><b>Copy and Paste</b> these email fields in your custom email as required.</td></tr>
										<tr valign="top">
											<td>
												<table style="margin-left:20px;margin-tops:-20px;" width="100%">
													<tr valign="top">
														<th><label for="emailotpauthn_email_subject">Email Subject </label><input type="text" value="<?php echo esc_html( $emailsubject ); ?>" name="emailotpauthn_email_subject" id="emailotpauthn_email_subject"  size="40"/></th>
													</tr>
													<tr valign="top">
														<th><label for="emailotpauthn_email_body" style="vertical-align:top;">Email Body </label><textarea rows="12" cols="45" name="emailotpauthn_email_body" id="emailotpauthn_email_body" wrap="off" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"/><?php echo esc_html( $emailbody ); ?></textarea></th>
													</tr>
												</table>
											</td>
											<td>
												<table style="margin-left:20px;margin-tops:-20px;table-layout:fixed;" width="100%">
													<tr valign="top">
														<td style="padding:15px 0px;"><div class="block" style="margin-left:20px;margin-tops:-20px;" width="100%">
															<div class="row" valign="top">
																<div class="cell" style="font-style: italic;font-weight: bold;">Email Fields</div><div class="cell" style="font-weight: bold;">Field Value</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{user_login}}</div><div class="cell">User's Username</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{first_name}}</div><div class="cell">User's First Name</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{last_name}}</div><div class="cell">User's Last Name</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{user_email}}</div><div class="cell">User's Email Address</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{admin_email}}</div><div class="cell">Wordpress Admin Email</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{site_name}}</div><div class="cell">Wordpress Site Name</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{site_url}}</div><div class="cell">Wordpress Site URL</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;"><b>{{otp_code}}</b></div><div class="cell"><b>Generated OTP Code</b></div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{otp_send}}</div><div class="cell">OTP Send at x times</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{reset_in}}</div><div class="cell">Reset time in minutes</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{valid_for}}</div><div class="cell">Valid for in minutes</div>
															</div><div class="row" valign="top">
																<div class="cell" style="cursor:text;">{{wrong_max}}</div><div class="cell">Maximum incorrect attempts</div>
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
									<article onclick="toggleoptiontbl(1);"><details><summary>Primary Options :</summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="prmryoption_table">
									<tr valign="top">
										<td colspan="2" style="padding-top:0px;"><h3>Create Menu</h3><ol><li>Go to <b>Appearance -> Menus</b></li><li>Click on <b>Custom Links</b></li><li>Put # in <b>URL</b> and any title in <b>Link Text</b></li><li>Click on <b>Add to Menu</b></li><li>Open the <b>Screen Option</b> available at the top</li><li>Tickout the <b>CSS Classes</b> option</li><li>Put the <b>emailotpauthn-popup</b> in your menu <b>CSS Classes</b> textbox</li><li>Click on <b>Save Menu</b> button, and DONE.</li></ol></td>
									</tr>
									<tr valign="top">
										<td colspan="2"><h3>HTMLcode</h3><p><strong>emailotpauthn-popup</strong> using this class you can add OTP Authenticator popup on your website</p><br>Exmaple:<code>&lt;div class="emailotpauthn-popup"&gt;&lt;a href="javascript:"&gt;Login&lt;/a&gt;&lt;/div&gt;</code></td>
									</tr>
									<tr valign="top">
										<td colspan="2"><h3>Shortcode</h3><strong>[email_otp_authn &nbsp;&nbsp;title="Authenticate with OTP"]</strong><p>Use this shortcode at anywhare required to display the popup link in your WordPress.</p></td>
									</tr>
								</table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson;margin-bottom:0px;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="toggleoptiontbl(2);"><details><summary>Advance Options : <?php if(! $isPrimeCopy) echo '<sup style="font-size:small;color:crimson;">Prime</sup>'; ?></summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="advncoption_table">
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><h3>Create Menu</h3><ol><li>Follow the above steps to create menu</li><li>Open the <b>Screen Option</b> available at the top</li><li>Tickout the <b>Data Attributes</b> option</li><li>Put the required attributes in your menu <b>Data Attributes</b> textbox <small>( with <b>data-</b> prefix and format as described there )</small></li><li>Click on <b>Save Menu</b> button, and DONE.</li></ol></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><h3>HTMLcode</h3><p><strong>emailotpauthn-popup</strong> using this class you can add OTP Authenticator popup on your website</p><br>Exmaple:<br><code>&lt;div class="emailotpauthn-popup" data-emerge_action="combine" data-header_submit="Login / Register"&gt;<br>&nbsp;&nbsp;&nbsp;&nbsp;&lt;a href="javascript:"&gt;Authenticate with OTP&lt;/a&gt;<br>&lt;/div&gt;</code></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><h3>Shortcode</h3><strong>[email_otp_authn &nbsp;&nbsp;title="Authenticate with OTP" &nbsp;&nbsp;emerge_action="combine" &nbsp;&nbsp;header_submit="Login / Register"]</strong><p>Use this shortcode at anywhare required to display the popup link in your WordPress.</p></td>
								</tr>
								<tr valign="top">
									<td colspan="2">
									<h3>Instructions</h3><strong>&#8667;&nbsp;These 6 actions are available to execute:</strong>
									<ol>
									<li><strong>login</strong>			:	Use this action to login the registered users (members).</li>
									<li><strong>register</strong>		:	Use this action to register the guest users (guests).</li>
									<li><strong>combine</strong>		:	Use this action to login the members and register the guests.</li>
									<li><strong>verify_user</strong>	:	Use this action to verify members even without logging in.</li>
									<li><strong>verify_guest</strong>	:	Use this action to verify guests without registration.</li>
									<li><strong>verify_all</strong>		:	Use this action to verify both guests and members.</li>
									</ol><br>
									<strong>&#8667;&nbsp;These 5 data-attributes are available to customize:</strong> ( use 'data-' prefix in HTMLcode & Menus )
									<ol>
									<li><strong>emerge_action</strong> : Use it to define Email OTP Action. Default: 'login' [for logged out users] and 'verify_user' [for logged in users]</li>
									<li><strong>header_submit</strong> : Use it to define the email pop-up box title. Max: 30 Letters, Default: 'OTP Verification'.</li>
									<li><strong>header_verify</strong> : Use it to define the OTP pop-up box title. Max: 30 Letters, Default: 'OTP Verification'.</li>
									<li><strong>button_submit</strong> : Use it to define the email pop-up box button caption. Max: 15 Letters, Default: 'Send OTP'.</li>
									<li><strong>button_verify</strong> : Use it to define the OTP pop-up box button caption. Max: 15 Letters, Default: 'Verify OTP'.</li>
									</ol>
									&nbsp;&nbsp;&nbsp;&nbsp;<strong>NOTE:</strong> The primary <strong>emerge_action</strong> attribute is required to process any other attributes.
									<br><br><br>
									<strong>&#8667;&nbsp;For Logged In Users:</strong>
									<ul style="list-style-type: disc !important;margin-left:30px;">
									<li>Only two actions 'verify user' and 'verify all' are allowed here.</li>
									<li>If the action is written incorrectly then the process will be aborted.</li>
									<li>If the action is not found then default action 'verify_user' will be activated.</li>
									<li>The popup link will be hidden if the action is other than 'verify_user' or 'verify_all'.</li>
									</ul>
									<br>
									<strong>&#8667;&nbsp;For Logged Out Users:</strong>
									<ul style="list-style-type: disc !important;margin-left:30px;">
									<li>All six actions are allowed here.</li>
									<li>If the action is written incorrectly then the process will be aborted.</li>
									<li>If the action is not found then default action 'Login' will be activated.</li>
									</ul>
									</td>
								</tr>
								</table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson;margin-bottom:0px;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="toggleoptiontbl(3);"><details><summary>The Exalter Option :</summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="upgrdoption_table">
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<label for="emailotpauthn_licensekey"><strong>License Key : </strong></label><input type="text" value="<?php echo esc_html( $licensekey ); ?>" name="emailotpauthn_licensekey" id="emailotpauthn_licensekey"  size="40"/> <?php echo '<strong style="color:'.  esc_html( $lkeycolor ) . ';" class="wp-exclude-emoji"> &#10004; &nbsp;&nbsp;'.  esc_html( $lkeycopy ) . ' Version: ' . esc_html(EMAILOTPAUTHN_PLUGIN_VERSION) . '</strong>'; ?><strong> &nbsp;Active</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button id="srlkeyactbtn" type="button" class="button button-primary" style="background:#228822;border-color:#228822;letter-spacing:1px;font-weight:500;" onclick="document.getElementById('submit').click();">ACTIVATE</button><p>Pirated, Nulled, Cracked, Hacked or Shared copy of this plugin, Leads to easy unauthorized access to your entire website.</p>
									</td>
								</tr>
								<tr valign="top" style="display:none;" data-displayed="table-row;">
									<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gnrtprocesslog" id="emailotpauthn_gnrtprocesslog" <?php checked(get_fix_option('emailotpauthn_gnrtprocesslog',0),1); ?> > <label for="emailotpauthn_gnrtprocesslog">Generate & Save Process Log</label></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;">This option is only used by the developer of this plugin to diagnose the process and issues. Enable this option to generate process logs and save them to text files for plugin diagnosis.</td>
								</tr>
								</table><br/></td></tr>
							</table></td></tr>
							<tr class="tabcontent snippets"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2"><article><details><summary>JS Support Code</summary><div style="margin-left:25px;"><p>/*<br/>
									// <b>For Multilanguage:</b> You can change the Text or Language of the popup elements with this support code.<br/>
									// Modify all <b>innerHTML</b> values in this JavaScript as per your requirement,<br/>
									// And insert it in the required page in header or elsewhere through function.php<br/>
									​<div style="background-color:#FFEEAA;">window.onload = ModifyLabelsString ( );</div>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">function <strong>ModifyLabelsString</strong> ( ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;const email_otp_authn_box = document.getElementById ( "emailotpauthnBox" );</span>​<span style="display:inline-block;float:right;">// Element details are available in commnets here.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;if ( email_otp_authn_box != null ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const email_header = document.getElementById ( "emailotpauthn_header_submit" );</span>​<span style="display:inline-block;float:right;"> // Displayed title in the header of email popup.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const email_message = document.getElementById ( "email_message" );</span>​<span style="display:inline-block;float:right;"> // Displayed message above the email text box.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const button_submit = document.getElementById ( "generateOtp" );</span>​<span style="display:inline-block;float:right;"> // Displayed text in the button of email popup.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const terms_of_use = document.getElementById ( "terms_of_use" );</span>​<span style="display:inline-block;float:right;"> // Displayed text after I argee checkbox.</span></div>
									​<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const remember_email = document.getElementById ( "remember_email" );</span>​<span style="display:inline-block;float:right;"> // Displayed text after remember email checkbox.</span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const otp_header = document.getElementById ( "emailotpauthn_header_verify" );</span>​<span style="display:inline-block;float:right;"> // Displayed title in the header of OTP popup.</span></div>
									​<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const button_back = document.getElementById ( "back_buton" );</span>​<span style="display:inline-block;float:right;"> // Displayed back button in the header of OTP popup.</span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const otp_message = document.getElementById ( "otp_message" );</span>​<span style="display:inline-block;float:right;"> // Displayed message above the OTP text box.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;const button_verify = document.getElementById ( "submitOtp" );</span>​<span style="display:inline-block;float:right;"> // Displayed text in the button of OTP popup.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;var isUserLoggedin = 0;</span>​<span style="display:inline-block;float:right;"> // Set the flag value as current user is logged out.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( typeof srvrvls === "function" ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;isUserLoggedin = srvrvls ( "is_logged_in" );</span>​<span style="display:inline-block;float:right;"> // Check if current user is logged in or out.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>​<span style="display:inline-block;float:right;">// Default innerHTML of these elements are as follows:</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( isUserLoggedin ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_message.innerHTML = 'Get verification OTP at your email';</span>​<span style="display:inline-block;float:right;"> // for logged-in users</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;} else {</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_message.innerHTML = 'Enter your email to get the OTP';</span>​<span style="display:inline-block;float:right;"> // for logged-out users</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( terms_of_use != null ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;var terms_of_use_URL = "https://myweb.site/terms+of+use";</span>​<span style="display:inline-block;float:right;"> // put the URL of your terms_of_use here.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;terms_of_use.innerHTML = 'Agree to the &lt;a href="' + terms_of_use_URL + '" target="_blank" style="text-decoration:none;"&gt;terms of use&lt;/a&gt;.';</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;if ( remember_email != null ) {</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;remember_email.innerHTML = 'Remember my email';</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span><br/></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;otp_message.innerHTML = 'Enter 6 digit code sent to your email';</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;button_back.innerHTML = '< Back';</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_header.className = 'this_code_is_important';</span>​<span style="display:inline-block;float:right;">// Use this line as it is, to prevent the JS code conflict for these four elements below.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;email_header.innerHTML = 'OTP Verification';</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;otp_header.innerHTML = 'OTP Verification';</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;button_submit.value = 'Send OTP';</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;button_verify.value = 'Verify OTP';</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;">​<span style="display:inline-block;float:left;">}</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									*/</p></div></details></article></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><article><details><summary>External Functions<?php if(! $isProCopy) echo '<sup style="font-size:small;color:red;"> Pro</sup>'; ?></summary><div style="margin-left:25px;"><p>/*<br/>
									// Use this function in client side javascript to operate the process after successful/failure OTP authentication attempt.<br/>
									function <strong>emailotpauthn_external_js_function</strong> ( response_status, user_email, response_code, response_message ){<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;alert ( "Status-" + response_status + ": Email-" + user_email + ";" ); // <- Just to Test<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// Where the values of these variables are described as :<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 0 for failure attempt.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 1 for email sent.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 2 for member/guest verified.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 3 for member logged in.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// response_status = 4 for guest registered.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// user_email = The applied email ID.<br/><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// If need to operate the internal process and messages, use response_code and response_message.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// if ( response_code == 11 )<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;// jQuery( ".otpestatus" ).html( 'OK. ' + response_message ); // <- Just to Test<br/><br/>
									}<br/><br/>
									// Use this <strong>add_action</strong> in your theme function.php file to hook any function with successful/failure OTP authentication attempt.<br/>
									add_action( <strong>'emailotpauthn_external_php_function'</strong>, 'emailotpauthn_external_function', 10, 4 );<br/>
									function emailotpauthn_external_function ( $respstatus, $useremail, $response_code, $response_message ) {<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;update_post_meta ( 2, "testinging_external_function", "Status-" . $respstatus . ": Email-" . $useremail . ";" ); // <- Just to Test<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// Where the values of these variables are described as :<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 0 for failure attempt.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 1 for email sent.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 2 for member/guest verified.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 3 for member logged in.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $respstatus = 4 for guest registered.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// $useremail = The applied email ID.<br/><br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// If need to operate the internal process and messages, use $response_code and $response_message.<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;// if ( $response_code == 11 )<br/>
									&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;// update_post_meta ( 3, "testinging_external_function", "Response Message-" . $response_message . ";" ); // <- Just to Test<br/><br/>

									}<br/>
									*/</p></div></details></article></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="toggleoptiontbl(4);"><details><summary>External CSS Script <?php if(! $isPrimeCopy) echo '<sup style="font-size:small;color:crimson;">Prime</sup>'; ?></summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="externalcss_table"><tbody style="display:table;width:100%">
									<tr valign="top">
										<th width="40%" style="padding-top:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="selectanyone(0,1)" name="emailotpauthn_addexternalcss" id="emailotpauthn_addexternalcss" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_addexternalcss',0),1); ?> > <label for="emailotpauthn_addexternalcss">Append External CSS Script</label></div></th><td width="60%" style="padding-top:0px;">Enable this option to append this external CSS script with the internal CSS script.</td>
									</tr>
									<tr valign="top">
										<th width="40%" style="padding-top:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="selectanyone(1,1)" name="emailotpauthn_useexternalcss" id="emailotpauthn_useexternalcss" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_useexternalcss',0),1); ?> > <label for="emailotpauthn_useexternalcss">Replace Internal CSS Script</label></div></th><td width="60%" style="padding-top:0px;">Enable this option to replace the internal CSS script with this external CSS script.</td>
									</tr>
									<tr valign="top">
										<td colspan="2" style="padding-top:0px;"><input type="hidden" value="1" name="emailotpauthn_is_externalcss" id="emailotpauthn_is_externalcss" <?php checked(( ! $isPrimeCopy ) ? 0 : get_fix_option('emailotpauthn_is_externalcss',0),1); ?> ><label for="emailotpauthn_mdfdextrnalcss_ta" style="vertical-align:top;width:40%;display:inline-block;font-weight:bold;">External CSS</label><span style="vertical-align:top;width:60%;display:inline-block;"><b onclick="putinternalcss()" style="margin-left:10px;color:blue;cursor:pointer;">Click here</b> to view the internal CSS script here. Always <b onclick="teternalcss(true)" style="color:blue;cursor:pointer;">Beautify</b> to edit and <b onclick="teternalcss(false)" style="color:blue;cursor:pointer;">Minify</b> to save.</span><br/><textarea rows="12" style="width:100%" id="emailotpauthn_mdfdextrnalcss_ta" wrap="on" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"/><?php echo esc_html( $mdfdextrnalcss ); ?></textarea><div style="display:none;" id="hidden_mdfdextrnalcss"></div><textarea wrap="off" name="emailotpauthn_dfltextrnalcss" id="emailotpauthn_dfltextrnalcss" style="display:none;"/><?php echo esc_html( $dfltextrnalcss ); ?></textarea><textarea wrap="off" name="emailotpauthn_mdfdextrnalcss" id="emailotpauthn_mdfdextrnalcss" style="display:none;"/><?php echo esc_html( $mdfdextrnalcss ); ?></textarea></td>
									</tr>
								</tbody></table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;color:crimson;background-color:crimson"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><article><details><summary>Addon Support Code <sup style="font-size:small;color:#770044;"> P. A.*</sup></summary><div style="margin-left:25px;"><p>/*<br/>
									// Use this <strong>php code</strong> in your related page or theme function.php file to operate any further operation.<br/>// You can attach the Token parameters with the links not available in the page but used in any script.<br/>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">$eotpaTokenId = isset( $_GET[ 'eotpatid' ] ) ? $_GET[ 'eotpatid' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Get the 'eotpatid' parameter from URL.</span></div>
									<span style="display:inline-block;float:left;">$eotpaTokenKey = isset( $_GET[ 'eotpatkey' ] ) ? $_GET[ 'eotpatkey' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Get the 'eotpatkey' parameter from URL.</span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">$eotpaTokenUser = isset( $_GET[ 'eotpatuser' ] ) ? $_GET[ 'eotpatuser' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Get the 'eotpatuser' parameter from URL.</span></div>
									​<span style="display:inline-block;float:left;">if ( ! empty( $eotpaTokenId ) && ! empty( $eotpaTokenKey ) && ! empty( $eotpaTokenUser ) ) {​</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Validate all token parameters.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;if ( strcmp( $eotpaTokenUser, '1' ) == 0 ) {</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// If this value is 1 then visitor is a registered user.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$ExistingTokenUser = get_user_by( 'id', hex2bin( $eotpaTokenId ) );</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Retrive the user details from the user id available in 'eotpatid'.</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;} else {</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Else the value is simply encrypted email id of the guest user.</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$ExistingTokenUser = hex2bin( $eotpaTokenUser );</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Retrive the guest email id available in 'eotpatuser'.</span>
									<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;$urlTokenParams = "eotpatid=" . $eotpaTokenId . "&eotpatkey=" . $eotpaTokenKey . "&eotpatuser=" . $eotpaTokenUser;</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#FFEEAA;"><span style="display:inline-block;float:left;">}</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// Create URL parameter string with tokens to attach with required links.</span></div>
									*/</p></div></details></article><br/></td>
								</tr>
							</table></td></tr>
						</table></td>
					</tr>
					<tr><td><?php /* echo '<p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="Save Changes"  /></p>'; */ @submit_button(); ?></td></tr>
					</table>
					</td>
					
					</tr>
				</table>
				<hr>
				<?php if(!$isLiteCopy) {  ?>
				<h4 style="color:#000066;">This plugin and license key is valid for lifetime for one domain at a time only.<br>However you can use this plugin and license key in another domain for three months at no cost.</h4>
				<?php } ?>
				<h4 style="color:red;">Pirated, Nulled, Cracked, Hacked or Shared copy of this plugin, Leads to easy unauthorized access to your sensitive website data.</h4>
				<hr>
				<?php if(!(!$isLiteCopy && $isExtremeCopy)) {  ?>
				<h4 style="color:#2271b1;">Participate in plugin improvement: <a href="mailto:Mr.Chandan.Shrivastava@gmail.com" target="_blank" style="text-decoration:none;color:blue;">Send an email</a> about a bug or rectification and get a free license upgrade.</h4>
				<?php } ?>
				<br/><br/>
				<a href="https://youtu.be/VTjyVxFpZDw" target="_blank" style="text-decoration:none;">See the plugin intro video</a>.
				<?php if( empty($UpgradeStr) ) { ?>
					<br><br>
				<?php } else { ?>
					<h4><a href="https://eotpa.cs7.in" target="_blank" style="text-decoration:none;color:#990000;"><?php echo esc_html( $UpgradeStr ); ?></a></h4>
				<?php } ?>
				<span style="color:black;">I’m happy to help if you need any further assistance.<br>Developer  : <a href="mailto:Mr.Chandan.Shrivastava@gmail.com" target="_blank" style="text-decoration:none;color:#000066;">Mr.Chandan.Shrivastava@gmail.com</a></span>
				<br/>
			</div>
		</div>
    </form>
</div>
