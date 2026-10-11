<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<style>
form
{
	color: #333333;
}

.notice{
 display:none;
}

.eotpasetupwizard
{
	line-height: 32px;
	left: 36px;
	color: white!important;
	top: 527px;
	font-family: arial;
	font-size: 17px!important;
	font-weight: 500!important;
	width: 137px;
	height: 30px;
	border-radius: 4px;
	background-color: #00cccc;
	text-indent: 30px;
	padding: 4px 12px;
	text-decoration:none;
	display:none;
	box-shadow: 0 1px 6px rgba(0, 0, 0, 0.12), 0 1px 4px rgba(0, 0, 0, 0.24);
}

.tab {
  background-color: inherit;
  padding:0px !important;
  cursor: pointer;
  transition: 0.3s;
  text-align: center;
}

.tab h1 {
	margin-bottom:5px;
	color: #fff;
}

.tab:hover {
  background-color: #448855;
}

.activetab {
  background-color: #446644 !important;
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
	background-color: #ddffff;
	border: 1px solid #440000;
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
    background-color: #555555;
    transition-duration: 0s;
}

.checkbox-wrapper-2 .ikxBAC:checked {
    background-color: #00bbcc;
}

.checkbox-wrapper-2 .ikxBAC:checked::after {
    background-color: #fff;
    left: 20px;
}

.checkbox-wrapper-2 :focus:not(.focus-visible) {
    outline: 0!important;
	outline-color: #00bbcc!important;
}

.checkbox-wrapper-2 .ikxBAC:checked:hover {
    background-color: #007788;
}

.divsupsvg {
	display: inline-block;
}

</style>
<div class="wrap email-otp-authn-wrap">
<?php
   
   
	$copytype = sprintf("%s/copytype.php", dirname(__FILE__));
	include($copytype);
	global $eotpasettings;
	if(!isset($eotpasettings) || count($eotpasettings) < 5) emailotpauthn_settingsdetails();
	function emailotpauthn_get_roles_list($selrole) {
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
	function emailotpauthn_get_horiz_align($setalign) {
		$all_aligns = array("left"=>"Left", "center"=>"Center", "right"=>"Right");
		if(empty($setalign)) $setalign = "center";
		$suitable_aligns = "";
		foreach ($all_aligns as $align_key => $align_val) {
			$suitable_aligns .= '<option ' . (($setalign == $align_key) ? 'selected' : '') . ' value="' . $align_key . '">' . $align_val . '</option>';
		}
		return $suitable_aligns;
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
		delete_transient('email-otp-authenticator_updater_key');
		wp_cache_delete( 'plugins', 'plugins' );
		wp_cache_delete('email-otp-authenticator_updater_key','options');
	}
	function emailotpauthn_validate_minmax($eotpasname, $eotpasvar, $eotpasmax){
		$eotpa_is_modofied = false;
		if($eotpasvar > $eotpasmax) {
			$eotpasvar = $eotpasmax;
			$eotpa_is_modofied = true;
		} elseif($eotpasvar < 0) {
			$eotpasvar = 0;
			$eotpa_is_modofied = true;
		}
		if($eotpa_is_modofied) emailotpauthn_settingsdetails("", $eotpasname . "[:::]" . $eotpasvar);
		return $eotpasvar;
	}
	function eotpa_additional_page_url($eotpa_additional_page_slug,$eotpa_additional_page_isexist = false){
		$eotpa_additional_page = get_page_by_path( $eotpa_additional_page_slug );
		$eotpa_additional_page_path = home_url($eotpa_additional_page_slug);
		$eotpa_additional_page_isexisted = false;
		if(isset($eotpa_additional_page) && !empty($eotpa_additional_page)){
			$eotpa_additional_page_real_path = get_permalink($eotpa_additional_page->ID);
			if(isset($eotpa_additional_page_real_path) && !empty($eotpa_additional_page_real_path)){
				$eotpa_additional_page_path = $eotpa_additional_page_real_path;
				$eotpa_additional_page_isexisted = true;
			}
		}
		if($eotpa_additional_page_isexist)
			return $eotpa_additional_page_isexisted;
		else
			return $eotpa_additional_page_path;
	}

	$eotpa_spage = 0;
	$eotpa_pspage = isset( $_GET[ 'page' ] ) ? $_GET[ 'page' ] : '';
	if(strcmp($eotpa_pspage,'integrate-email-otp-authenticator')==0)
		$eotpa_spage = 1;
	elseif(strcmp($eotpa_pspage,'snippets-email-otp-authenticator')==0)
		$eotpa_spage = 2;
	elseif(strcmp($eotpa_pspage,'setupwizard-email-otp-authenticator')==0)
		$eotpa_spage = 3;
	elseif(strcmp($eotpa_pspage,'approvals-email-otp-authenticator')==0)
		$eotpa_spage = 4;
	elseif(strcmp($eotpa_pspage,'settings-email-otp-authenticator')==0)
		$eotpa_spage = 5;
	
	$setupwizardstep = $eotpasettings["setupwizardstep"];
	if($eotpa_spage == 0 || $eotpa_spage == 5){
		$issetupfinish = isset( $_GET[ 'setupfinish' ] ) ? $_GET[ 'setupfinish' ] : 0;
		if($issetupfinish == 1 && $setupwizardstep != 12) {
			$setupwizardstep = 12;
			emailotpauthn_settingsdetails("","setupwizardstep[:::]". $setupwizardstep);
		}
		wp_enqueue_media();
	}

	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	$installed_plugins = json_encode(get_plugins());
	$total_installed_eotpa = substr_count($installed_plugins, '"'.EMAILOTPAUTHN_PLUGIN_SLUG.'"');
	
	$helphtml = plugins_url('bnaed.html', dirname(__FILE__));
	$resetdefaults = $eotpasettings["emailotpauthn_resetdefaults"];
	if($resetdefaults){
		//*
		//global $new_whitelist_options;
		$emailotpauthn_options = wp_load_alloptions();
		foreach ($emailotpauthn_options as $emailotpauthn_option_name => $emailotpauthn_option_value) {
			if (strpos($emailotpauthn_option_name, 'emailotpauthn_') !== false && (strpos($emailotpauthn_option_name, '_isdemofilplcd') === false&& strpos($emailotpauthn_option_name, '_enterprisedemo') === false)) {
				delete_option($emailotpauthn_option_name);
			}
		}
		global $extrnlcvrbl, $eotpasettings, $inline_used, $extrnlvrbl, $formtexts;
		$extrnlcvrbl = null;
		$eotpasettings = null;
		$inline_used = null;
		$extrnlvrbl = null;
		$formtexts = null;
		emailotpauthn_load_notesntexts();
		emailotpauthn_settingsdetails();
		//*/
		/* This section of code is used to export the template to the text page.
		$template_settings = array("emailotpauthn_hedrxtstyle","emailotpauthn_headercolor","emailotpauthn_inptxtstyle","emailotpauthn_inptbxcolor","emailotpauthn_butnxtstyle","emailotpauthn_buttoncolor","emailotpauthn_bodyxtstyle","emailotpauthn_bodybgcolor","emailotpauthn_poppbgcolor","emailotpauthn_poppboxblur","emailotpauthn_popupbgblur","emailotpauthn_frmbrdrwdth","emailotpauthn_frmbrdrcolr","iscornrstyl","isshortbuttons","hideautofileml","hidescrollbars","isoneinputbox","emailotpauthn_poppboximeg","emailotpauthn_poppopcimeg","emailotpauthn_backdrpimeg","emailotpauthn_bkdrpopcimg","emailotpauthn_popuphorzalign","emailotpauthn_popupboxmargin","emailotpauthn_frmnoticclr","emailotpauthn_frmnoticsiz");
		$emailotpauthn_exprtin = [];
		foreach ($template_settings as $template_setting) {
			$emailotpauthn_exprtin[$template_setting] = $eotpasettings[$template_setting];
		}
		$emailotpauthn_exprtinvals = json_encode($emailotpauthn_exprtin);
		file_put_contents(sprintf("%s/exportedtemplates.txt", dirname(__FILE__)), wp_date("H:i:s d-M-Y").' -> '.$emailotpauthn_exprtinvals . PHP_EOL.PHP_EOL.PHP_EOL, FILE_APPEND | LOCK_EX);
		emailotpauthn_settingsdetails("","emailotpauthn_resetdefaults[:::]0");
		//*/
	}
	$maineotpachkd = emailotpauthn_get_fix_option('emailotpauthn_enable',0);
	$enterprisedemo = emailotpauthn_get_fix_option("emailotpauthn_enterprisedemo",0);
	$settingsdetls = emailotpauthn_get_fix_option('emailotpauthn_settingsdetls','not_initiated');
	$formnoticentxt = emailotpauthn_get_fix_option('emailotpauthn_formnoticentxt','not_initiated');
	$blockedemails = emailotpauthn_get_fix_option('emailotpauthn_blockedemails',"");
	$allowedemails = emailotpauthn_get_fix_option('emailotpauthn_allowedemails',"");
	$blockedmailid = emailotpauthn_get_fix_option('emailotpauthn_blockedmailid',"");
	$emailsubject = emailotpauthn_get_fix_option('emailotpauthn_email_subject',"");
	$emailbody = emailotpauthn_get_fix_option('emailotpauthn_email_body',"");
	$dfltextrnalcss = emailotpauthn_get_fix_option('emailotpauthn_dfltextrnalcss',"");
	$mdfdextrnalcss = emailotpauthn_get_fix_option('emailotpauthn_mdfdextrnalcss',"");
	$isdemofilplcd = emailotpauthn_get_fix_option('emailotpauthn_isdemofilplcd',"");
	
	$eotpa_expcontent = "";
	$is_eotpa_data_eximported = get_transient("is_eotpa_data_eximported");
	delete_transient("is_eotpa_data_eximported");
	if($is_eotpa_data_eximported == false) $is_eotpa_data_eximported = 0;
	if( $is_eotpa_data_eximported > 0 ){
		if( $is_eotpa_data_eximported == 1 ){
			$allowedkeysvals = [
				"emailotpauthn_enable" => $maineotpachkd,
				"emailotpauthn_enterprisedemo" => $enterprisedemo,
				"emailotpauthn_useupgrdfiture" => 0,
				"emailotpauthn_email_subject" => $emailsubject,
				"emailotpauthn_email_body" => $emailbody,
				"emailotpauthn_blockedemails" => $blockedemails,
				"emailotpauthn_allowedemails" => $allowedemails,
				"emailotpauthn_blockedmailid" => $blockedmailid,
				"emailotpauthn_dfltextrnalcss" => $dfltextrnalcss,
				"emailotpauthn_mdfdextrnalcss" => $mdfdextrnalcss,
				"emailotpauthn_formnoticentxt" => $formnoticentxt,
				"emailotpauthn_settingsdetls" => $settingsdetls,
				"emailotpauthn_isdemofilplcd" => $isdemofilplcd,
				"emailotpauthn_templatesdata" => emailotpauthn_get_fix_option("emailotpauthn_templatesdata",""),
				"emailotpauthn_message" => emailotpauthn_get_fix_option("emailotpauthn_message","")
			];
			$eotpa_expcontent = emailotpauthn_encryptString(json_encode($allowedkeysvals));
		}
	}

	$firelimit = $eotpasettings["emailotpauthn_firelimit"];
	$duralimit = $eotpasettings["emailotpauthn_duralimit"];
	$validfor = $eotpasettings["emailotpauthn_validfor"];
	$cleanaftrtime = $eotpasettings["emailotpauthn_cleanaftrtime"];
	$cleanaftrdays = $eotpasettings["emailotpauthn_cleanaftrdays"];
	$hedrxtstyle = $eotpasettings["emailotpauthn_hedrxtstyle"];
	$headercolor = $eotpasettings["emailotpauthn_headercolor"];
	$inptxtstyle = $eotpasettings["emailotpauthn_inptxtstyle"];
	$inptbxcolor = $eotpasettings["emailotpauthn_inptbxcolor"];
	$butnxtstyle = $eotpasettings["emailotpauthn_butnxtstyle"];
	$buttoncolor = $eotpasettings["emailotpauthn_buttoncolor"];
	$bodyxtstyle = $eotpasettings["emailotpauthn_bodyxtstyle"];
	$bodybgcolor = $eotpasettings["emailotpauthn_bodybgcolor"];
	$poppbgcolor = $eotpasettings["emailotpauthn_poppbgcolor"];
	$poppboxblur = $eotpasettings["emailotpauthn_poppboxblur"];
	$popupbgblur = $eotpasettings["emailotpauthn_popupbgblur"];
	$frmbrdrwdth = $eotpasettings["emailotpauthn_frmbrdrwdth"];
	$frmbrdrcolr = $eotpasettings["emailotpauthn_frmbrdrcolr"];

	$redirecturl = $eotpasettings["emailotpauthn_redirect_url"];
	$redirect2faurl = $eotpasettings["emailotpauthn_redirect2faurl"];
	$rtryatmptlimit = $eotpasettings["emailotpauthn_rtryatmptlimit"];
	$rgstrdefltrole = $eotpasettings["emailotpauthn_rgstrdefltrole"];
	$rgstrtermouurl = $eotpasettings["emailotpauthn_rgstrtermouurl"];
	$regredirecturl = $eotpasettings["emailotpauthn_rgstrredrcturl"];
	$formaprovlurls = $eotpasettings["emailotpauthn_formaprovlurls"];
	$frmaprvrjcturl = $eotpasettings["emailotpauthn_frmaprvrjcturl"];
	$faheadersubmit = $eotpasettings["emailotpauthn_faheadersubmit"];
	$fabuttonsubmit = $eotpasettings["emailotpauthn_fabuttonsubmit"];
	$faheaderverify = $eotpasettings["emailotpauthn_faheaderverify"];
	$fabuttonverify = $eotpasettings["emailotpauthn_fabuttonverify"];
	$mmbrvrfrdcturl = $eotpasettings["emailotpauthn_mmbrvrfrdcturl"];
	$mmbrofrdcturls = $eotpasettings["emailotpauthn_mmbrofrdcturls"];
	$mmbrrjtrdcturl = $eotpasettings["emailotpauthn_mmbrrjtrdcturl"];
	$tokenvlidfrmbr = $eotpasettings["emailotpauthn_tokenvlidfrmbr"];
	$gustvrfrdcturl = $eotpasettings["emailotpauthn_gustvrfrdcturl"];
	$gustofrdcturls = $eotpasettings["emailotpauthn_gustofrdcturls"];
	$gustrjtrdcturl = $eotpasettings["emailotpauthn_gustrjtrdcturl"];
	$tokenvlidfrgst = $eotpasettings["emailotpauthn_tokenvlidfrgst"];
	$redirectout = $eotpasettings["emailotpauthn_redirect_out"];
	$isactvfrmmail = $eotpasettings["emailotpauthn_isactvfrmmail"];
	$sendfromemail = $eotpasettings["emailotpauthn_sendfromemail"];
	$sendfromcmail = $eotpasettings["emailotpauthn_sendfromcmail"];
	$useexternalcss = $eotpasettings["emailotpauthn_useexternalcss"];
	$otplogedpostid = $eotpasettings["emailotpauthn_otplogedpostid"];
	$iscornrstyl = $eotpasettings["iscornrstyl"];
	$isshortbuttons = $eotpasettings["isshortbuttons"];
	$swichtolgoutbtn = $eotpasettings["swichtolgoutbtn"];
	$hideautofileml = $eotpasettings["hideautofileml"];
	$hidescrollbars = $eotpasettings["hidescrollbars"];
	$isoneinputbox = $eotpasettings["isoneinputbox"];
	$poppboximeg = $eotpasettings["emailotpauthn_poppboximeg"];
	$poppopcimeg = $eotpasettings["emailotpauthn_poppopcimeg"];
	$backdrpimeg = $eotpasettings["emailotpauthn_backdrpimeg"];
	$bkdrpopcimg = $eotpasettings["emailotpauthn_bkdrpopcimg"];
	$popuphorzalign = $eotpasettings["emailotpauthn_popuphorzalign"];
	$popupboxmargin = $eotpasettings["emailotpauthn_popupboxmargin"];
	$frmnoticclr = $eotpasettings["emailotpauthn_frmnoticclr"];
	$frmnoticsiz = $eotpasettings["emailotpauthn_frmnoticsiz"];
	$rdrct2faurlout = $eotpasettings["emailotpauthn_rdrct2faurlout"];
	$sson_2fa_out = $eotpasettings["emailotpauthn_2fa_sessions"];
	$time_2fa_out = $eotpasettings["emailotpauthn_2fa_time_out"];
	$enblbasicadmin = $eotpasettings["emailotpauthn_enblbasicadmin"];
	$enbladvncadmin = $eotpasettings["emailotpauthn_enbladvncadmin"];
	
	$frmbrdrwdth = emailotpauthn_validate_minmax("emailotpauthn_frmbrdrwdth", $frmbrdrwdth, 50);
	$firelimit = emailotpauthn_validate_minmax("emailotpauthn_firelimit", $firelimit, 99);
	$cleanaftrdays = emailotpauthn_validate_minmax("emailotpauthn_cleanaftrdays", $cleanaftrdays, 99);
	$rtryatmptlimit = emailotpauthn_validate_minmax("emailotpauthn_rtryatmptlimit", $rtryatmptlimit, 20);
	$time_2fa_out = emailotpauthn_validate_minmax("emailotpauthn_2fa_time_out", $time_2fa_out, 99);
	$poppboxblur = emailotpauthn_validate_minmax("emailotpauthn_poppboxblur", $poppboxblur, 100);
	$popupbgblur = emailotpauthn_validate_minmax("emailotpauthn_popupbgblur", $popupbgblur, 100);
	$poppopcimeg = emailotpauthn_validate_minmax("emailotpauthn_poppopcimeg", $poppopcimeg, 100);
	$bkdrpopcimg = emailotpauthn_validate_minmax("emailotpauthn_bkdrpopcimg", $bkdrpopcimg, 100);
	$popupboxmargin = emailotpauthn_validate_minmax("emailotpauthn_popupboxmargin", $popupboxmargin, 100);
	$frmnoticsiz = emailotpauthn_validate_minmax("emailotpauthn_frmnoticsiz", $frmnoticsiz, 200);
	$duralimit = emailotpauthn_validate_minmax("emailotpauthn_duralimit", $duralimit, 1440);
	$validfor = emailotpauthn_validate_minmax("emailotpauthn_validfor", $validfor, 1440);
	$tokenvlidfrmbr = emailotpauthn_validate_minmax("emailotpauthn_tokenvlidfrmbr", $tokenvlidfrmbr, 1440);
	$tokenvlidfrgst = emailotpauthn_validate_minmax("emailotpauthn_tokenvlidfrgst", $tokenvlidfrgst, 1440);
	$sson_2fa_out = emailotpauthn_validate_minmax("emailotpauthn_2fa_sessions", $sson_2fa_out, 1440);
					
	$eotpanobgimages = 0;
	if(!empty($poppboximeg) && str_contains($poppboximeg,"eotpatmpltimgs")){
		$poppboximeg = str_ireplace("eotpatmpltimgs", plugins_url("imgs", dirname(__FILE__)), $poppboximeg);
	}
	if(!empty($backdrpimeg) && str_contains($backdrpimeg,"eotpatmpltimgs")){
		$backdrpimeg = str_ireplace("eotpatmpltimgs", plugins_url("imgs", dirname(__FILE__)), $backdrpimeg);
	}
	//
	/*
	// This section of code is use to warn the admin about the missing bgimages, but very slow down the process and page load.
	$eotpaimagecontext = stream_context_create(['http' => ['method' => 'HEAD']]);
	if($poppopcimeg > 0 && !empty($poppboximeg)){
		$eotpaimagecontentlength = 0;
		$eotpaimageheaders = @get_headers($poppboximeg,1,$eotpaimagecontext);
		if (isset($eotpaimageheaders['Content-Length'])) {
			$eotpaimagecontentlength = $eotpaimageheaders['Content-Length'];
			if(is_numeric($eotpaimagecontentlength)) $eotpaimagecontentlength += 0;
		}
		if($eotpaimagecontentlength==0){
			$eotpanobgimages = 7;
			//$poppboximeg = "";
			//emailotpauthn_settingsdetails("","emailotpauthn_poppboximeg[:::]". $poppboximeg);
		}
	}
	if($bkdrpopcimg > 0 && !empty($backdrpimeg)){
		$eotpaimagecontentlength = 0;
		$eotpaimageheaders = @get_headers($backdrpimeg,1,$eotpaimagecontext);
		if (isset($eotpaimageheaders['Content-Length'])) {
			$eotpaimagecontentlength = $eotpaimageheaders['Content-Length'];
			if(is_numeric($eotpaimagecontentlength)) $eotpaimagecontentlength += 0;
		}
		if($eotpaimagecontentlength==0){
			if($eotpanobgimages == 0) $eotpanobgimages = 8; else $eotpanobgimages = 9;
			//$backdrpimeg = "";
			//emailotpauthn_settingsdetails("","emailotpauthn_backdrpimeg[:::]". $backdrpimeg);
		}
	}
	*/

	//$isontokenaddon = "";
	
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
		emailotpauthn_settingsdetails("","emailotpauthn_isactvfrmmail[:::]". $isactvfrmmail);
	}
	
	$licensekey = EMAILOTPAUTHN_PLUGIN_LICENSE;
	$lkeycolor = "#C0C0C0";
	$lkeycopy = "CRASH";
	$isLiteCopy = false;
	//$isProCopy = false;
	$isBusinessCopy = false;
	$isEnterpriseCopy = false;
	if(strcasecmp($licensekey, "Not_Required")==0) $isLiteCopy = true;
	// It is very easy to generate BUSINESS and ENTERPRISE License Keys here.
	// Because this keys is only used to identify our Legitimate clients, not to Lock this plugin.
	// However you cannot make this plugin BUSINESS and ENTERPRISE by modifying these codes or by generated License Key.
	if($isLiteCopy){
		$lkeycolor = "#009999";
		$lkeycopy = "";
	/*
	} elseif(false !== stripos($licensekey,"S")){
		$lkeycolor = "#FF0000";
		$lkeycopy = "";
		$isProCopy = true;
		$isBusinessCopy = false;
	*/
	} elseif(false !== stripos($licensekey,"H")){
		$lkeycolor = "#990000";
		$lkeycopy = "";
		//$isProCopy = true;
		$isBusinessCopy = true;
	} elseif(false !== stripos($licensekey,"K")){
		$lkeycolor = "#550000";
		$lkeycopy = "";
		//$isProCopy = true;
		$isBusinessCopy = true;
		$isEnterpriseCopy = true;
		//$isontokenaddon = "checked";
	}
	if(empty($lkeycopy)) $lkeycopy = emailotpauthn_license_allowed();
	if(strcasecmp($lkeycopy, "Enterprise") == 0) $showenterprisedemo = false; else $showenterprisedemo = true;
	if($enterprisedemo){
		$disable_enterprisedemo = false;
		if($showenterprisedemo) {
			$emailotpauthn_supporting_demo_version = "0.0.0";
			if ( function_exists('emailotpauthn_supporting_demo_version') ) {
				$emailotpauthn_supporting_demo_version = emailotpauthn_supporting_demo_version();
				if(strcmp(EMAILOTPAUTHN_PLUGIN_VERSION,$emailotpauthn_supporting_demo_version)!=0){
					$disable_enterprisedemo = true;
				}
			}
		}
		if($disable_enterprisedemo || !$showenterprisedemo){
			$enterprisedemo = 0;
			$isdemofilplcd = "";
			update_option("emailotpauthn_enterprisedemo", $enterprisedemo);
			update_option("emailotpauthn_isdemofilplcd", $isdemofilplcd);
		}
	}
	if($showenterprisedemo && empty($isdemofilplcd) && $setupwizardstep > 10) {
		$setupwizardstep = 10;
		emailotpauthn_settingsdetails("","setupwizardstep[:::]". $setupwizardstep);
	}
	/*/// One Liner Start Commnet Here. | CSPS: Chandan Shrivastava Portion Switch
	// This section of code is useless in upgraded versions.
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
	if(strcasecmp($lkeycopy, "Enterprise_Demo")==0){
		//$isProCopy = true;
		$enterprisedemo = 1;
		$isBusinessCopy = true;
		$isEnterpriseCopy = true;
		//$isontokenaddon = "checked";
		$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
	} elseif($isBusinessCopy) {
		$PluginMode = ' <span style="color:'.$lkeycolor.';background-color:#00FFFF;">&nbsp;'.$lkeycopy.'&nbsp;</span>';
		$enterprisedemo = 0;
	} else {
		$PluginMode = '';
	}
	if($eotpa_spage == 1){
		?><style> .integration {display: table-row;} </style><?php
	} elseif($eotpa_spage == 2){
		?><style> .snippets {display: table-row;} </style><?php
	} elseif($eotpa_spage == 3){
		?><style> #div-emailotpauthn-general {display:none;} #div-emailotpauthn-setupwizard {display:block!important;} </style><?php
	} elseif($eotpa_spage == 4){
		?><style> .approve {display: table-row;} </style><?php
	} elseif($eotpa_spage == 5){
		if($isBusinessCopy) {
			?><style> .general {display: table-row;} </style><?php
		} else {
			?><style> .login {display: table-row;} </style><?php
		}
	}
	if(! $isBusinessCopy) {
		$firelimit = 0;
		$duralimit = 0;
		//$validfor = 0;
		$redirectout = "";
		$emailsubject = "";
		$emailbody = "";
		$rgstrdefltrole = "";
		$rgstrtermouurl = "";
		$regredirecturl = "";
		$cleanaftrdays = 0;
		$blockedemails = "";
		$allowedemails = "";
		$blockedmailid = "";
		$useexternalcss = 0;
		$mdfdextrnalcss = "";
	}
	if(! $isEnterpriseCopy) {
		$redirect2faurl = "";
		$rdrct2faurlout = "";
		$sson_2fa_out = 0;
		$time_2fa_out = 0;
		$tokenvlidfrmbr = 0;
		$tokenvlidfrgst = 0;
		$formaprovlurls = "";
		$frmaprvrjcturl = "";
		$mmbrvrfrdcturl = "";
		$mmbrofrdcturls = "";
		$mmbrrjtrdcturl = "";
		$gustvrfrdcturl = "";
		$gustofrdcturls = "";
		$gustrjtrdcturl = "";
		//$isontokenaddon = "";
	}
	if(strcasecmp($lkeycopy, "Enterprise") == 0 || strcasecmp($lkeycopy, "Enterprise_Demo") == 0) {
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
			emailotpauthn_settingsdetails("","emailotpauthn_mmbrrjtrdcturl[:::]". $mmbrrjtrdcturl);
		}
		if(!empty($parsedGVURL) && !empty($parsedGRURL) && (strcasecmp($parsedGVURL, $parsedGRURL) == 0 || strcasecmp($parsedMVURL, $parsedGRURL) == 0)){
			$gustrjtrdcturl = "";
			emailotpauthn_settingsdetails("","emailotpauthn_gustrjtrdcturl[:::]". $gustrjtrdcturl);
		}
		$parsedMRURL = "";
		$parsedGRURL = "";
		$parsed = parse_url(home_url());
		if ( !isset( $parsed['path'] ) ) $parsed['path'] = '/';
		$parsedMRURL = preg_replace('/^www\./i', '', $parsed['host']). rtrim($parsed['path'], '/');
		$parsedGRURL = $parsedMRURL;
		if(!empty($parsedMVURL) && !empty($parsedMRURL) && strcasecmp($parsedMVURL, $parsedMRURL) == 0 ){
			$mmbrvrfrdcturl = "";
			emailotpauthn_settingsdetails("","emailotpauthn_mmbrvrfrdcturl[:::]". $mmbrvrfrdcturl);
		}
		if(!empty($parsedGVURL) && !empty($parsedGRURL) && (strcasecmp($parsedGVURL, $parsedGRURL) == 0 || strcasecmp($parsedMVURL, $parsedGRURL) == 0)){
			$gustvrfrdcturl = "";
			emailotpauthn_settingsdetails("","emailotpauthn_gustvrfrdcturl[:::]". $gustvrfrdcturl);
		}
	}
	$eotpa_general_user_settings = '<tr class="eotpa_general_user_settings"><td style="text-align:center;border-top: 1px solid #999;">'.esc_html("Enable the Advanced Admin in General Settings to access advanced controls.","email-otp-authenticator").'</td></tr>';
	$rgstrdefltrole = emailotpauthn_get_roles_list($rgstrdefltrole);
	if($emailsubject == "") $emailsubject = bin2hex(esc_html__("Hi","email-otp-authenticator") .' {{first_name}}, '. esc_html__("check your OTP here.","email-otp-authenticator"));
	if($emailbody == "") $emailbody = bin2hex('<table width="100%" cellpadding="0" cellspacing="0" align="center" bgcolor="f5f5f5"><tr><td>
<table width="650" align="center"><tr><td>
<p class="font_18 pd_lft_25">'.esc_html__("We have received a one time password request.","email-otp-authenticator").'</p>
<p class="font_17">'.esc_html__("Your new OTP is","email-otp-authenticator").' <strong>{{otp_code}}</strong></p>
<p class="font_17">'.esc_html__("Website:","email-otp-authenticator").' {{site_url}}</p>
</td></tr></table>
<table  width="100%" height="40" bgcolor="c5c5c5"  align="center" cellpadding="0" cellspacing="0"><tr><td valign="top" align="center">
<p>This secure OTP is generated by : <span style="font-weight:bold;color:#000066;">Email OTP Authenticator</span></p>
</td></tr></table>
</td></tr></table>');
	$supporting_sentence = "";
	if($total_installed_eotpa > 1){ ?>
		<div align="center" style="position:absolute;Width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.6);display:block;z-index:99;top:0%;left:-0.7%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;"><div style="position:sticky;top:200px;display:inline-block;"><h1 style="color:white;"><?php esc_html_e("More than ONE plugin is installed.","email-otp-authenticator"); ?></h1><br><big><?php esc_html_e("Deactivate and Delete Extra Email OTP Authenticator Plugins.","email-otp-authenticator"); ?></big></div></div>
	<?php } ?>
	<script>
		function emailotpauthn_hidethis(mesgdiv){
			mesgdiv.style.display = "none";
		}
		function emailotpauthn_detect_error(){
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
			const iseotpaimex = document.getElementById("emailotpauthn_enable");
			if(iseotpaimex){
				emailotpauthn_putexternalcss();
				emailotpauthn_operatesettingsinputvals();
				emailotpauthn_protectpreservedsettings(true,"");
			}
			return true;
		}
		//*
		function activate_eotpa_license(){
			document.getElementById("id_emailotpauthn_email_body").value = "activate_eotpa_license";
			document.getElementById("submit").click();
			return true;
		}
		async function emailotpauthn_protectallsettings(iseotpaimport){
			var removingelems = null;
			var removedelems = null;
			
			const eotpaemailbody = document.getElementById("id_emailotpauthn_email_body"); //BUSINESS
			if(iseotpaimport){
				const eotpaimportval = document.getElementById("emailotpauthn_importfilecontent").value;
				if (eotpaimportval.length > 0) {
					var usrspns = await emailotpauthn_popup_modal("<?php esc_html_e("Replace Saved Settings","email-otp-authenticator"); ?>","<?php esc_html_e("This will replace all saved settings with the imported data.","email-otp-authenticator"); ?><br><br><?php esc_html_e("Continue?","email-otp-authenticator"); ?>","<?php esc_html_e("Yes/No","email-otp-authenticator"); ?>","51");
					if(usrspns == "Yes") {
						eotpaemailbody.value = eotpaimportval;
					} else {
						return false;
					}
				} else {
					emailotpauthn_popup_modal("<?php esc_html_e("Empty File","email-otp-authenticator"); ?>","<?php esc_html_e("Please select a file, or make sure the file is not empty.","email-otp-authenticator"); ?>","<?php esc_html_e("OK","email-otp-authenticator"); ?>","21");
					return false;
				}
			} else {
				eotpaemailbody.value = "export_eotpa_settings";
			}

			removingelems = document.getElementsByName("emailotpauthn_enable"); //LITE
			removedelems = Array.from(removingelems); 
			removedelems.forEach(rvelmnt => { rvelmnt.remove(); });
			removingelems = document.getElementsByName("emailotpauthn_enterprisedemo"); //LITE
			removedelems = Array.from(removingelems); 
			removedelems.forEach(rvelmnt => { rvelmnt.remove(); });
			
			document.getElementById('emailotpauthn_formnoticentxt').remove(); //LITE
			document.getElementById('emailotpauthn_settingsdetls').remove(); //LITE
			document.getElementById('id_emailotpauthn_email_subject').remove(); //BUSINESS
			document.getElementById('id_emailotpauthn_blockedemails').remove(); //BUSINESS
			document.getElementById('id_emailotpauthn_allowedemails').remove(); //BUSINESS
			document.getElementById('id_emailotpauthn_blockedmailid').remove(); //BUSINESS
			document.getElementById('id_emailotpauthn_dfltextrnalcss').remove(); //BUSINESS
			document.getElementById('id_emailotpauthn_mdfdextrnalcss').remove(); //BUSINESS
			document.getElementById('submit').click();
			return true;
		}
		function emailotpauthn_protectpreservedsettings(iseotpaoption,settingeotpadata){
			const iseotpademo = <?php echo $enterprisedemo; ?>;
			const isnotextrem = <?php echo ($showenterprisedemo?1:0); ?>;
			const licensetype = <?php echo emailotpauthn_license_allowed(true); ?>;
			if(iseotpademo == 0 && isnotextrem == 1){
				if(iseotpaoption){
					if(licensetype < 2){
						document.getElementById('id_emailotpauthn_email_subject').remove(); //BUSINESS
						document.getElementById('id_emailotpauthn_email_body').remove(); //BUSINESS
					}
					if(licensetype < 3){
						document.getElementById('id_emailotpauthn_blockedemails').remove(); //BUSINESS
						document.getElementById('id_emailotpauthn_allowedemails').remove(); //BUSINESS
						document.getElementById('id_emailotpauthn_blockedmailid').remove(); //BUSINESS
						document.getElementById('id_emailotpauthn_dfltextrnalcss').remove(); //BUSINESS
						document.getElementById('id_emailotpauthn_mdfdextrnalcss').remove(); //BUSINESS
					}
				}else{
					const eotpaseting = <?php echo json_encode($eotpasettings); ?>;
					if(licensetype < 2){
						settingeotpadata["emailotpauthn_authentication"] = eotpaseting["emailotpauthn_authentication"]; //BUSINESS
						settingeotpadata["emailotpauthn_askuseremail"] = eotpaseting["emailotpauthn_askuseremail"]; //BUSINESS
						settingeotpadata["emailotpauthn_wrongotplogout"] = eotpaseting["emailotpauthn_wrongotplogout"]; //BUSINESS
						settingeotpadata["emailotpauthn_customization"] = eotpaseting["emailotpauthn_customization"]; //BUSINESS
						settingeotpadata["emailotpauthn_firelimit"] = eotpaseting["emailotpauthn_firelimit"]; //BUSINESS
						settingeotpadata["emailotpauthn_duralimit"] = eotpaseting["emailotpauthn_duralimit"]; //BUSINESS
						//settingeotpadata["emailotpauthn_validfor"] = eotpaseting["emailotpauthn_validfor"]; //BUSINESS
						settingeotpadata["emailotpauthn_redirect_out"] = eotpaseting["emailotpauthn_redirect_out"]; //BUSINESS
					}
					if(licensetype < 3){
						settingeotpadata["emailotpauthn_is_externalcss"] = eotpaseting["emailotpauthn_is_externalcss"]; //BUSINESS
						settingeotpadata["emailotpauthn_mmbrvrfynrdrct"] = eotpaseting["emailotpauthn_mmbrvrfynrdrct"]; //BUSINESS
						settingeotpadata["emailotpauthn_mmbristokenkey"] = eotpaseting["emailotpauthn_mmbristokenkey"]; //BUSINESS
						settingeotpadata["emailotpauthn_generateotplog"] = eotpaseting["emailotpauthn_generateotplog"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrauthnticn"] = eotpaseting["emailotpauthn_rgstrauthnticn"]; //BUSINESS
						settingeotpadata["emailotpauthn_regtrdusername"] = eotpaseting["emailotpauthn_regtrdusername"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrshowterms"] = eotpaseting["emailotpauthn_rgstrshowterms"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrthnlogdin"] = eotpaseting["emailotpauthn_rgstrthnlogdin"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrthnredrct"] = eotpaseting["emailotpauthn_rgstrthnredrct"]; //BUSINESS
						settingeotpadata["emailotpauthn_isblockemails"] = eotpaseting["emailotpauthn_isblockemails"]; //BUSINESS
						settingeotpadata["emailotpauthn_isallowemails"] = eotpaseting["emailotpauthn_isallowemails"]; //BUSINESS
						settingeotpadata["emailotpauthn_isblockmailid"] = eotpaseting["emailotpauthn_isblockmailid"]; //BUSINESS
						settingeotpadata["emailotpauthn_addexternalcss"] = eotpaseting["emailotpauthn_addexternalcss"]; //BUSINESS
						settingeotpadata["emailotpauthn_cleanaftrdays"] = eotpaseting["emailotpauthn_cleanaftrdays"]; //BUSINESS
						settingeotpadata["emailotpauthn_useexternalcss"] = eotpaseting["emailotpauthn_useexternalcss"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrdefltrole"] = eotpaseting["emailotpauthn_rgstrdefltrole"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrtermouurl"] = eotpaseting["emailotpauthn_rgstrtermouurl"]; //BUSINESS
						settingeotpadata["emailotpauthn_rgstrredrcturl"] = eotpaseting["emailotpauthn_rgstrredrcturl"]; //BUSINESS
					}
					if(licensetype < 4){
						settingeotpadata["emailotpauthn_redirectfor2fa"] = eotpaseting["emailotpauthn_redirectfor2fa"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_the2fatoadmins"] = eotpaseting["emailotpauthn_the2fatoadmins"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_redirect2faurl"] = eotpaseting["emailotpauthn_redirect2faurl"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_rdrct2faurlout"] = eotpaseting["emailotpauthn_rdrct2faurlout"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_2fa_sessions"] = eotpaseting["emailotpauthn_2fa_sessions"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_2fa_time_out"] = eotpaseting["emailotpauthn_2fa_time_out"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_2fa_on_login"] = eotpaseting["emailotpauthn_2fa_on_login"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_2fa_on_regtr"] = eotpaseting["emailotpauthn_2fa_on_regtr"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_2fa_on_oldsn"] = eotpaseting["emailotpauthn_2fa_on_oldsn"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_2fa_on_newsn"] = eotpaseting["emailotpauthn_2fa_on_newsn"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_isformapproval"] = eotpaseting["emailotpauthn_isformapproval"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_isaplyfatoadmn"] = eotpaseting["emailotpauthn_isaplyfatoadmn"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_formaprovlurls"] = eotpaseting["emailotpauthn_formaprovlurls"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_frmaprvrjcturl"] = eotpaseting["emailotpauthn_frmaprvrjcturl"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_faheadersubmit"] = eotpaseting["emailotpauthn_faheadersubmit"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_fabuttonsubmit"] = eotpaseting["emailotpauthn_fabuttonsubmit"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_faheaderverify"] = eotpaseting["emailotpauthn_faheaderverify"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_fabuttonverify"] = eotpaseting["emailotpauthn_fabuttonverify"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_guestauthnticn"] = eotpaseting["emailotpauthn_guestauthnticn"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_gustvrfynrdrct"] = eotpaseting["emailotpauthn_gustvrfynrdrct"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_gustistokenkey"] = eotpaseting["emailotpauthn_gustistokenkey"]; //ENTERPRISE
						//settingeotpadata["emailotpauthn_isontokenaddon"] = eotpaseting["emailotpauthn_isontokenaddon"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_excldlogdinusr"] = eotpaseting["emailotpauthn_excldlogdinusr"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_excldlogdinmbr"] = eotpaseting["emailotpauthn_excldlogdinmbr"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_tokenvlidfrmbr"] = eotpaseting["emailotpauthn_tokenvlidfrmbr"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_tokenvlidfrgst"] = eotpaseting["emailotpauthn_tokenvlidfrgst"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_mmbrvrfrdcturl"] = eotpaseting["emailotpauthn_mmbrvrfrdcturl"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_mmbrofrdcturls"] = eotpaseting["emailotpauthn_mmbrofrdcturls"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_mmbrrjtrdcturl"] = eotpaseting["emailotpauthn_mmbrrjtrdcturl"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_gustvrfrdcturl"] = eotpaseting["emailotpauthn_gustvrfrdcturl"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_gustofrdcturls"] = eotpaseting["emailotpauthn_gustofrdcturls"]; //ENTERPRISE
						settingeotpadata["emailotpauthn_gustrjtrdcturl"] = eotpaseting["emailotpauthn_gustrjtrdcturl"]; //ENTERPRISE
					}
				}
			}
			return settingeotpadata;
		}
		async function emailotpauthn_handleFileSelection(inputimportedfile) {
			const eotpaimportfiles = inputimportedfile.files;
			if (eotpaimportfiles.length > 0) {
				const eotpaimportinput = document.getElementById("emailotpauthn_importfilecontent");
				eotpaimportinput.value = "Error in imported content.";
				const eotpaimportfile = eotpaimportfiles[0];
				const MIN_FILE_SIZE_BYTES = 5 * 1024; // 5KB
				const MAX_FILE_SIZE_BYTES = 5 * 1024 * 1024; // 5MB
				if (eotpaimportfile.size > MIN_FILE_SIZE_BYTES && eotpaimportfile.size < MAX_FILE_SIZE_BYTES) {
					const eotpaimportext = await eotpaimportfile.text();
					eotpaimportinput.value = emailotpauthn_convert_utf82hex(eotpaimportext);
				}
			}
		}
		//*/
		function emailotpauthn_disablednote(msgflagnum = 0){
			var maintbl = document.getElementById('emailotpauthn_enable').checked;
			var mesgdiv = document.getElementById('warnmsgdiv');
			var warnmsgttl = document.getElementById('warnmsgttl');
			var warnmsgtxt = document.getElementById('warnmsgtxt');
			if(msgflagnum == 6){
				//emailotpauthn_opensetting('', 'general');
				warnmsgttl.style.marginTop = "70px";
				warnmsgttl.innerText = "<?php esc_html_e("ENTERPRISE DEMO","email-otp-authenticator"); ?>";
				warnmsgtxt.innerHTML = "<div style='text-align:left;background:#4d4d4d;text-shadow:none;padding:20px;display:inline-block;'><?php printf( esc_html__("Unlock all Enterprise features%1\$sby activating this option to use%1\$spremium tools without upgrading.","email-otp-authenticator"),"<br>"); ?><br><br><?php printf( esc_html__("Compared to the Enterprise license,%1\$sthe demo runs through the plugin server%1\$swith a limit of 15 OTP requests per minute.","email-otp-authenticator"),"<br>"); ?><br><br><?php esc_html_e("Now enjoy both CORE and premium features.","email-otp-authenticator"); ?></div>";
			} else if(maintbl || msgflagnum == 11){
				//warnmsgttl.style.marginTop = "100px";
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
					warnmsgtxt.innerHTML = "<?php esc_html_e("Open INTEGRATION tab, Click on The Exalter Option,","email-otp-authenticator"); ?><br/><?php esc_html_e("Put the License Key as:","email-otp-authenticator"); ?> <b><?php esc_html_e("Not_Required","email-otp-authenticator"); ?></b>, <?php esc_html_e("and Activate this plugin.","email-otp-authenticator"); ?><br/><?php esc_html_e("However, you can deactivate the Enterprise Demo to use the running License key.","email-otp-authenticator"); ?>";
				} else if(msgflagnum == 7){
					warnmsgttl.innerText = "<?php esc_html_e("FORM BG.IMAGE IS INVALID","email-otp-authenticator"); ?>";
					warnmsgtxt.innerText = "<?php esc_html_e("The background image of the form in the layout is missing.","email-otp-authenticator"); ?>";
				} else if(msgflagnum == 8){
					warnmsgttl.innerText = "<?php esc_html_e("BACKDROP BG.IMAGE IS INVALID","email-otp-authenticator"); ?>";
					warnmsgtxt.innerText = "<?php esc_html_e("The background image of the backdrop in the layout is missing.","email-otp-authenticator"); ?>";
				} else if(msgflagnum == 9){
					warnmsgttl.innerText = "<?php printf( esc_html__("FORM %1\$s BACKDROP BG.IMAGES ARE INVALID","email-otp-authenticator"),'&'); ?>";
					warnmsgtxt.innerText = "<?php esc_html_e("The background images of the form and backdrop in the layout are missing.","email-otp-authenticator"); ?>";
				} else if(msgflagnum == 10){
					warnmsgttl.innerText = "<?php esc_html_e("NEW DEMO FILE MISSING","email-otp-authenticator"); ?>";
					warnmsgtxt.innerHTML = "<?php esc_html_e("New version demo file is missing.","email-otp-authenticator"); ?><br/><?php esc_html_e("Run the setup wizard to download and activate it.","email-otp-authenticator"); ?><br/><?php esc_html_e("Your premium settings remain safe, even if not visible here.","email-otp-authenticator"); ?>";
				} else if(msgflagnum == 11){
					if(window.emailotpauthn_presets_disabled && document.getElementById("emailotpauthn_preset_c2").checked){
						warnmsgttl.innerText = "<?php esc_html_e("DEMO IS INACTIVE","email-otp-authenticator"); ?>";
						warnmsgtxt.innerHTML = "<?php esc_html_e("To use this demo feature,","email-otp-authenticator"); ?><br><?php esc_html_e("Enable the enterprise demo, then click on 'Apply Settings'.","email-otp-authenticator"); ?>";
					} else {
						warnmsgttl.innerText = "<?php esc_html_e("PANEL IS INACTIVE","email-otp-authenticator"); ?>";
						warnmsgtxt.innerHTML = "<?php esc_html_e("To activate this panel,","email-otp-authenticator"); ?><br><?php esc_html_e("Turn on the first switch ('I have selected a template...').","email-otp-authenticator"); ?>";
					}
				} else {
					warnmsgttl.innerText = "<?php esc_html_e("PANEL IS INACTIVE","email-otp-authenticator"); ?>";
					warnmsgtxt.innerText = "<?php esc_html_e("Activate the panel to proceed.","email-otp-authenticator"); ?>";
				}
				<?php if($eotpa_spage == 0){ ?>
				var enblbasicadmin = <?php echo esc_js($eotpasettings["emailotpauthn_enblbasicadmin"]); ?>;
				if(enblbasicadmin == 0){
					var presetmsgtxt = document.getElementById('presetmsgtxt');
					var presetmsgstring = "";
					if(msgflagnum == 1){
						presetmsgstring = "<?php esc_html_e("Turn on Basic Dashboard Controls to access the Email panel under Settings.","email-otp-authenticator"); ?>";
					} else if(msgflagnum == 4 || msgflagnum == 5){
						presetmsgstring = "<?php esc_html_e("Click the ShortCode link to access the INTEGRATION panel.","email-otp-authenticator"); ?>";
					}
					presetmsgtxt.innerHTML = "<br><big>" + presetmsgstring + "</big>";
				}
				<?php } ?>
			} else {
				warnmsgttl.innerText = "<?php esc_html_e("SETTING IS INACTIVE","email-otp-authenticator"); ?>";
				warnmsgtxt.innerText = "<?php esc_html_e("Activate the Email OTP Authenticator to proceed.","email-otp-authenticator"); ?>";
			}
			mesgdiv.style.display = "Block";
			warnmsgttl.scrollIntoView({ behavior: 'smooth', block: 'center' });
			return false;
		}
		function emailotpauthn_actvtfromemail(){
			var maineotpachkd = <?php echo esc_js($maineotpachkd); ?>;
			if(maineotpachkd == 0){
				emailotpauthn_disablednote(2);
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
					emailotpauthn_disablednote(3);
				}
			}
		}
		function emailotpauthn_selectanyone(chkbox,iscss=0){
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
		function emailotpauthn_readytovalidate(){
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
		function emailotpauthn_showhidewildcards(){
			var wildcardtable = document.getElementById("wildcarddetails");
			if(wildcardtable.style.display == 'none'){
				wildcardtable.style.display = 'table-row';
				wildcardtable.scrollIntoView({ behavior: 'smooth', block: 'center' });
			} else {
				wildcardtable.style.display = 'none';
			}
		}
		function emailotpauthn_toggleoptiontbl(tblnum){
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
		function emailotpauthn_opensetting(evt, sction) {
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
		function emailotpauthn_activedeactivesection(check_id,table_id){
			var table_obj = document.getElementById(table_id);
			var table_state = document.getElementById(check_id).checked;
			var inputs = table_obj.getElementsByTagName("input");
			var selects = table_obj.getElementsByTagName("select");
			var textareas = table_obj.getElementsByTagName("textarea");
			var buttons = table_obj.getElementsByTagName("button");
			
			table_state = !table_state;
			emailotpauthn_disableElems(inputs , table_state);
			emailotpauthn_disableElems(selects , table_state);
			emailotpauthn_disableElems(textareas , table_state);
			emailotpauthn_disableElems(buttons , table_state);
			if(check_id == "emailotpauthn_enable"){
				var nmecells = document.getElementsByClassName("nmecells");
				for (var i = 0; i < nmecells.length; i++) {
					nmecells[i].contentEditable = !table_state;
				}
			}
		}
		function emailotpauthn_putexternalcss(){
			var externalcssbox = document.getElementById("emailotpauthn_mdfdextrnalcss_ta");
			var externalcsshdnbox = document.getElementById("emailotpauthn_mdfdextrnalcss");
			externalcsshdnbox.value = emailotpauthn_bmeternalcss(externalcssbox.value,false);
			emailotpauthn_place_hex_val(externalcsshdnbox);
		}
		async function emailotpauthn_putinternalcss(){
			var externalcssbox = document.getElementById("emailotpauthn_mdfdextrnalcss_ta");
			var externalcsshdnbox = document.getElementById("hidden_mdfdextrnalcss");
			var externalcscrpt = '<?php echo esc_html(hex2bin($dfltextrnalcss)); ?>';
			var externalpassquery = false;
			if (externalcssbox.value.length > 2){
				var externalcsquery = await emailotpauthn_popup_modal("<?php esc_html_e("Replace CSS Script","email-otp-authenticator"); ?>","<b><?php esc_html_e("Your unsaved CSS script will be replaced.","email-otp-authenticator"); ?></b><br><?php esc_html_e("Do you want to display the internal CSS script?","email-otp-authenticator"); ?>","<?php esc_html_e("Yes/No","email-otp-authenticator"); ?>","51");
				if(externalcsquery=="Yes") externalpassquery = true;
			} else {
				externalpassquery = true;
			}
			if (externalpassquery){
				if(externalcscrpt.length > 1){
						externalcsshdnbox.innerHTML = externalcscrpt;
						externalcssbox.value = emailotpauthn_bmeternalcss(externalcsshdnbox.innerText,true);
				} else {
					externalcssbox.value = "<?php esc_html_e("Display the OTP popup once to load the internal CSS script.","email-otp-authenticator"); ?>";
				}
			}
		}
		function emailotpauthn_bmeternalcss(scriptcss,btfy){
			var emailotpauthn_CSSFormatter=function(){var e={},n="\xc2\xa8",r=0,a=[];function c(){e={},r=0}function t(a){var c=n+ ++r+n;return e[c]=a,c}function l(e,n){a.push([e,n])}function i(){a.length||(l(/(['"])((?:\\.|[^"\\])*)\1/,function(e){return t(e)}),l(/\/\*(.|[\r\n])*?\*\//,""),l(/calc(\(.+?)(?=$|;|calc\()/,function(e,n){var r="";openedBrackets=0;for(var a=0,c=n.length;a<c;a++){var l=n[a];if(r+=l,"("===l)openedBrackets++;else if(")"===l&&0==--openedBrackets)break}var i=n.replace(r,""),r=r.trim();return t("calc"+r)+i}))}function p(e){var n="";Array(a.length).join("0").split("").map(function(e){return parseInt(e)-1}),matches=[];for(var r=a,c=[];e;){for(var t=null,l=null,i=0,p=r.length;i<p;i++)if(!(c.indexOf(i)>=0)){var u=r[i],$=u[0],g=$.exec(e);g?(!t||g.index<t.index)&&(t=g,l=u):c.push(i)}if(!t){n+=e;break}var $=l[0],s=l[1],f=t.index,g=t[0],o=e.replace($,s),_=(e=e.substring(f)).substring(g.length);e=_,n+=o.substring(0,o.length-_.length)}return n}function u(n){return function e(n,r,a){return({2:function(){for(var a in r)n=e(n,a,r[a]);return n},3:function(){return n.replace(RegExp(r,"g"),void 0)},0:function(){}})[arguments.length]()}(n,e)}return{minify:function e(n){var r,a,t,l,$,g,s,f,o;return c(),i(),n=u(n=o=(o=(o=n=(l=n=t=(t=(t=(t=n=(a=n=r=(r=(r=(r=(r=(r=(r=n=p(n)).replace(/(^\s*|\s*$)/gm,"")).replace(/\s*([\*$~^|]*=|[{};,>~]|!important\b)\s*/g,"$1")).replace(/([\[(:>\+])\s+/g,"$1")).replace(/\s+([\]\)>\+])/g,"$1")).replace(/\s+(:)(?![^\}]*\{)/g,"$1")).replace(/:(nth-child|nth-of-type|nth-last-child|nth-last-of-type)\(\s*([+-]?)\s*(.+?)\s*([+-]?)\s*(.*?)\s*\)/g,":$1($2$3$4$5)")).replace(/;}/g,"}")).replace(/([: ])#([0-9a-z])\2([0-9a-z])\3([0-9a-z])\4(?:([0-9a-z])\5)?(?=[; }])/ig,"$1#$2$3$4$5")).replace(/([: ])#([0-9a-z]{6})ff?(?=[; }])/ig,"$1#$2")).replace(/([: ])#([0-9a-z]{3})f?(?=[; }])/ig,"$1#$2"),s="(em|ex|%|px|cm|mm|in|pt|pc|ch|rem|vh|vw|vmin|vmax|vm)",f=RegExp(($="([:(, ])")+"(-?0*0(?:\\.0+)?)px"+(g="([ ,);}])"),"g"),l=l.replace(f,"$1$2$3"),f=RegExp($+"\\.0+"+s+"?"+g,"g"),l=l.replace(f,"$10$2$3"),f=RegExp($+"(-?[0-9]+\\.[0-9]+?)0+"+s+"?"+g,"g"),l=l.replace(f,"$1$2$3$4"),f=RegExp($+"(-?[0-9]+)\\.0+"+s+"?"+g,"g"),l=l.replace(f,"$1$2$3$4"),f=RegExp($+"(-?)0+([0-9]*\\.[0-9]+)"+s+"?"+g,"g"),l=l.replace(f,"$1$2$3$4$5"),f=RegExp($+"-?0+"+s+"?"+g,"g"),l=l.replace(f,"$10$2$3"))).replace(/^[^\{\};]+\{\s*\}/,"")).replace(/(\}|;)[^\{\};]+\{\s*\}/,"$1"))},unminify:function e(n){return c(),i(),n=u(n=(n=p(n)).split("	").join("    ").replace(/\s*{\s*/g," {\n    ").replace(/;\s*/g,";\n    ").replace(/,\s*/g,", ").replace(/[ ]*}\s*/g,"}\n").replace(/\}\s*(.+)/g,"}\n$1").replace(/\n    ([^:]+):\s*/g,"\n    $1: ").replace(/([A-z0-9\)])}/g,"$1;\n}"))}}}();
			if(btfy) scriptcss = emailotpauthn_CSSFormatter.unminify(scriptcss); else scriptcss = emailotpauthn_CSSFormatter.minify(scriptcss);
			return scriptcss;
		}
		function emailotpauthn_teternalcss(btfy){
			var externalcssbox = document.getElementById("emailotpauthn_mdfdextrnalcss_ta");
			var externalcsshdnbox = document.getElementById("hidden_mdfdextrnalcss");
			externalcsshdnbox.innerHTML = emailotpauthn_bmeternalcss(externalcssbox.value,btfy);
			externalcssbox.value = externalcsshdnbox.innerText;
		}
		function emailotpauthn_disableElems( elems, state ){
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
						elems[i].setAttribute("onclick", "return emailotpauthn_disablednote();");
					} else {
						if(elems[i].id=="srlkeyactbtn")
							elems[i].setAttribute("onclick", "return activate_eotpa_license();");
						else if(elems[i].id=="activatefromemail")
							elems[i].setAttribute("onclick", "emailotpauthn_actvtfromemail();");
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
		/*
		function emailotpauthn_tokenaddonchanged(){
			var isontokenaddon = "< ?php echo esc_html($isontokenaddon); ? >";
			if(isontokenaddon.toLowerCase().localeCompare("checked") == 0){
				document.getElementById("emailotpauthn_isontokenaddon").checked = true;
			}else{
				document.getElementById("emailotpauthn_isontokenaddon").checked = false;
			}
		}
		*/
		function emailotpauthn_chknondemo(preset=false){
			var demochkbox = document.getElementById('emailotpauthn_enterprisedemo');
			if(preset) demochkbox = document.getElementById('emailotpauthn_preset_lb1');
			var isdemofilplcd = "<?php echo esc_html($isdemofilplcd); ?>";
			if(demochkbox.checked && isdemofilplcd == ""){
				emailotpauthn_disablednote(10);
				demochkbox.checked = false;
			}
			<?php if($eotpa_spage == 0){ echo "emailotpauthn_manage_enterprise();"; } ?>
		}
		function emailotpauthn_setupelmns(elemid="",tblid=""){
			if(elemid==""){
				var maintbl = document.getElementById('emailotpauthn_enable').checked;
				if(maintbl) {
					emailotpauthn_activedeactivesection('emailotpauthn_enable','emailotpauthn_table');
				} else {
					var eotpasetupnotice = document.getElementById('eotpasetupnotice');
					var eotpasetupwizard = document.getElementById('eotpasetupwizard');
					eotpasetupnotice.style.display = "none";
					eotpasetupwizard.style.display = "inline";
				}
				emailotpauthn_activedeactivesection('emailotpauthn_isformapproval','isformapproval_table');
				emailotpauthn_activedeactivesection('emailotpauthn_authentication','authentication_table');
				emailotpauthn_activedeactivesection('emailotpauthn_rgstrauthnticn','rgstrauthnticn_table');
				emailotpauthn_activedeactivesection('emailotpauthn_redirectfor2fa','2fandss_table');
				emailotpauthn_activedeactivesection('emailotpauthn_guestauthnticn','guestauthnticn_table');
				emailotpauthn_activedeactivesection('emailotpauthn_emailsettings','emailsettings_table');
				emailotpauthn_activedeactivesection('emailotpauthn_logination','logination_table');
				if(<?php if(($isEnterpriseCopy == boolval(strcasecmp($lkeycopy, "Enterprise") * strcasecmp($lkeycopy, "Enterprise_Demo"))) || (!$isEnterpriseCopy  && $isBusinessCopy == boolval(strcasecmp($lkeycopy, "Business")))) echo 1; else echo 0;?> == 1) {
					emailotpauthn_disablednote(<?php if(strcasecmp($lkeycopy, "Enterprise_Demo")==0) echo 5; else echo 4;?>);
				} else if(maintbl) {
					<?php
					if($isactvfrmmail){
						if($eotpanobgimages > 0)
							echo esc_js("emailotpauthn_disablednote(" . strval($eotpanobgimages) . ");");
						else
							echo esc_js("elemid=elemid;");
					} else {
						echo esc_js("emailotpauthn_disablednote(1);");
					}
					?>
				} else {
					emailotpauthn_activedeactivesection('emailotpauthn_enable','emailotpauthn_table');
				}
			} else {
				emailotpauthn_activedeactivesection(elemid,tblid);
			}
		}
		window.addEventListener("load", function() {
			emailotpauthn_setupelmns();
			emailotpauthn_initelemstyles(0);
			emailotpauthn_initelemstyles(1);
			emailotpauthn_initelemstyles(2);
			emailotpauthn_initelemstyles(3);
			emailotpauthn_initpopbgstyles();
			emailotpauthn_popuphorzalignchange();
			emailotpauthn_downloadexporteddata();
		});
		
		function emailotpauthn_opecdec2hex(percentage,dec2hex){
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
		
		function emailotpauthn_updatepreview() {
		  var eotpatitleslno = document.getElementById("eotpatitle").dataset.boxid;
		  var eotpapreview = document.getElementById('eotpapreview' + eotpatitleslno);
		  var eotpafontFamily = document.getElementById('eotpafontFamily').value;
		  var eotpafontSize = document.getElementById('eotpafontSize').value + "px";
		  var eotpafontWeight = document.getElementById('eotpafontWeight').value;
		  var eotpafontltrgap = document.getElementById('eotpafontltrgap').value + "px";
		  var eotpafontwrdgap = document.getElementById('eotpafontwrdgap').value + "px";
		  var eotpafontColor = document.getElementById('eotpafontColor').value;
		  var eotpafontbgColor = document.getElementById('eotpafontbgColor').value;
		  var eotpafontOpacity = emailotpauthn_opecdec2hex(document.getElementById('eotpafontOpacity').value,true);
		  var eotpabackOpacity = emailotpauthn_opecdec2hex(document.getElementById('eotpabackOpacity').value,true);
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
		}
		function emailotpauthn_toggledsgnbox(slno,eotpattl,isreset=false){
			var eotpatitle = document.getElementById("eotpatitle");
			var eotpadsgnbox = document.getElementById("eotpadsgnbox");
			if(isreset) {
				slno = eotpatitle.dataset.boxid;
				emailotpauthn_reemailotpauthn_setelemstyles(slno);
			} else if(eotpatitle.innerText != eotpattl && eotpadsgnbox.style.display != "none"){
				emailotpauthn_setelemstyles(eotpatitle,slno,eotpattl);
			} else if(eotpatitle.innerText == eotpattl && eotpadsgnbox.style.display != "none"){
				eotpadsgnbox.style.display = "none";
			} else {
				emailotpauthn_setelemstyles(eotpatitle,slno,eotpattl);
				eotpadsgnbox.style.display = "table";
			}
		}
		function emailotpauthn_reemailotpauthn_setelemstyles(slno){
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
			txtstylopecity = emailotpauthn_opecdec2hex(txtstylopec,false);
			document.getElementById('eotpafontColor').value = txtstylcolor;
			document.getElementById('eotpafontOpacity').value = txtstylopecity;
			txtstylcolor = eotpapreview.dataset.eotpabgcolor;
			if(txtstylcolor.length < 9) txtstylopec = "FF"; else txtstylopec = txtstylcolor.substr(7,2);
			txtstylcolor = txtstylcolor.substr(0,7);
			txtstylopecity = emailotpauthn_opecdec2hex(txtstylopec,false);
			document.getElementById('eotpafontbgColor').value = txtstylcolor;
			document.getElementById('eotpabackOpacity').value = txtstylopecity;
			emailotpauthn_updatepreview();
		}
		function emailotpauthn_popuphorzalignchange(){
			var popuphorzalign = document.getElementById("emailotpauthn_popuphorzalign");
			var popupboxmargin = document.getElementById("emailotpauthn_popupboxmargin");
			if(popuphorzalign.selectedIndex == 1)
				popupboxmargin.disabled = true;
			else
				popupboxmargin.disabled = false;
		}
		function emailotpauthn_setelemstyles(eotpatitle,slno,eotpattl){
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
			document.getElementById('eotpafontColor').value = emailotpauthn_rgbToHex(txcolors[0],txcolors[1],txcolors[2]);
			document.getElementById('eotpafontbgColor').value = emailotpauthn_rgbToHex(bgcolors[0],bgcolors[1],bgcolors[2]);
			document.getElementById('eotpafontOpacity').value = (txcolors[3] * 100);
			document.getElementById('eotpabackOpacity').value = (bgcolors[3] * 100);

		}
		function emailotpauthn_initelemstyles(slno){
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
		function emailotpauthn_initpopbgstyles(){
			var txtstylopec = "";
			var txtstylopecity = 100;
			var txtstylcolor = "<?php echo esc_html($poppbgcolor); ?>";
			if(txtstylcolor.length < 9) txtstylopec = "80"; else txtstylopec = txtstylcolor.substr(7,2);
			txtstylcolor = txtstylcolor.substr(0,7);
			txtstylopecity = emailotpauthn_opecdec2hex(txtstylopec,false);
			document.getElementById('eotpapopbackcolor').value = txtstylcolor;
			document.getElementById('eotpapopbackOpacity').value = txtstylopecity;
			var divsupsvgs = document.getElementsByClassName("divsupsvg");
			for (i = 0; i < divsupsvgs.length; i++) {
				divsupsvgs[i].innerHTML = '<sup style="color:crimson;"> <svg width="10" height="10" viewBox="0 0 100 100"><path fill="#d00" d="M49 1.9c-8 .3-17 3.5-24 9.1-7 6-5 26-5 26H10v42c0 16 12 19 21 19h39c12 0 22-8 22-17V37H82s2-18-4-24C70 5.5 61 2 51 1.9zm1 7.7c8-.1 16 2.4 21 8.4 3 4 3 19 3 19H28s-1-16 3-20c4-5 11-7.2 19-7.4M50 49c3 0 6 1 8 4 4 6-3 12-3 12l5 20H41l5-20s-1-1-3-4c-2-4-1-7 2-10 1-1 3-2 5-2"/></svg></sup>';
			}
		}
		function emailotpauthn_rgbToHex(r, g, b) {
			return "#" + (1 << 24 | r << 16 | g << 8 | b).toString(16).slice(1);
		}
		async function emailotpauthn_resetdefaultvals(){
			var eotpa_usrspns = await emailotpauthn_popup_modal("<?php esc_html_e("Delete Saved Settings","email-otp-authenticator"); ?>","<?php esc_html_e("This will delete all saved settings. Continue?","email-otp-authenticator"); ?>","<?php esc_html_e("Yes/No","email-otp-authenticator"); ?>","71");
			var eotpa_usrspns_bool = (eotpa_usrspns=="Yes");
			document.getElementById('emailotpauthn_resetdefaults').value = (eotpa_usrspns_bool?1:0);
			if(eotpa_usrspns_bool) document.getElementById('submit').click();
			return eotpa_usrspns_bool;
		}
		function emailotpauthn_updatebgcolor(){
			var eotpapopbackcolor = document.getElementById('eotpapopbackcolor').value;
			var eotpapopbackOpacity = emailotpauthn_opecdec2hex(document.getElementById('eotpapopbackOpacity').value,true);
			var poppbgcolor = eotpapopbackcolor.toString().concat(eotpapopbackOpacity.toString());
			document.getElementById('emailotpauthn_poppbgcolor').value = poppbgcolor;
		}
		function emailotpauthn_changenmbutton(){
			var nmbuttondiv = document.getElementById('nmbuttondiv');
			nmbuttondiv.innerText = "Confirm The Changes";
			nmbuttondiv.style.background = "#ffdd99";
		}
		function emailotpauthn_eotpasetarrayidvals(eotpasetingsids){
			var eotpasetingidval = [];
			var eotpasetingvals = "";
			var eotpasetingelem = null;
			var developeoptakeyvals = {};
			eotpasetingsids.forEach((eotpasetingsid) => {
				eotpasetingidval = eotpasetingsid.split(":");
				eotpasetingelem = document.getElementById(eotpasetingidval[1]);
				if(parseInt(eotpasetingidval[0]).toString() == eotpasetingidval[0] && eotpasetingelem){
					eotpasetingvals = "";
					if(Number(eotpasetingidval[0]) == 0){
						eotpasetingvals = eotpasetingelem.value;
					} else if(Number(eotpasetingidval[0]) == 1){
						eotpasetingvals = (eotpasetingelem.checked?1:0);
					} else if(Number(eotpasetingidval[0]) == 2){
						if(eotpasetingelem.selectedIndex < 0){
							eotpasetingvals = "";
						} else {
							eotpasetingvals = eotpasetingelem.options[eotpasetingelem.selectedIndex].value;
						}
					} else {
						eotpasetingvals = "";
					}
					developeoptakeyvals[eotpasetingidval[1]] = eotpasetingvals;
				}
			});
			return developeoptakeyvals;
		}
		function emailotpauthn_operatesettingsinputvals(){
			var settingsdetls = document.getElementById('emailotpauthn_settingsdetls');
			//add input type prefix 0 for (text, number, color, hidden, textarea), 1 for checkbox, 2 for select.
			//use the above prefix with the separator : then put element ids.
			const eotpasettingsids = [
				"0:emailotpauthn_frmbrdrcolr",
				"0:emailotpauthn_bodybgcolor",
				"0:emailotpauthn_bodyxtstyle",
				"0:emailotpauthn_butnxtstyle",
				"0:emailotpauthn_buttoncolor",
				"0:emailotpauthn_headercolor",
				"0:emailotpauthn_hedrxtstyle",
				"0:emailotpauthn_inptbxcolor",
				"0:emailotpauthn_inptxtstyle",
				"0:emailotpauthn_is_externalcss",
				"0:emailotpauthn_isactvfrmmail",
				"0:emailotpauthn_otplogedpostid",
				"0:emailotpauthn_poppbgcolor",
				"0:emailotpauthn_resetdefaults",
				"0:emailotpauthn_sendfromcmail",
				"0:emailotpauthn_cleanaftrtime",
				"0:emailotpauthn_cleanaftrdays",
				"0:emailotpauthn_duralimit",
				"0:emailotpauthn_firelimit",
				"0:emailotpauthn_frmbrdrwdth",
				"0:emailotpauthn_poppboxblur",
				"0:emailotpauthn_popupbgblur",
				"0:emailotpauthn_rtryatmptlimit",
				"0:emailotpauthn_tokenvlidfrgst",
				"0:emailotpauthn_tokenvlidfrmbr",
				"0:emailotpauthn_validfor",
				"0:emailotpauthn_2fa_time_out",
				"0:emailotpauthn_2fa_sessions",
				"0:emailotpauthn_rdrct2faurlout",
				"0:emailotpauthn_gustrjtrdcturl",
				"0:emailotpauthn_gustvrfrdcturl",
				"0:emailotpauthn_licensekey",
				"0:emailotpauthn_mmbrrjtrdcturl",
				"0:emailotpauthn_mmbrvrfrdcturl",
				"0:emailotpauthn_redirect_out",
				"0:emailotpauthn_redirect_url",
				"0:emailotpauthn_redirect2faurl",
				"0:emailotpauthn_rgstrredrcturl",
				"0:emailotpauthn_rgstrtermouurl",
				"0:emailotpauthn_sendfromemail",
				"0:emailotpauthn_gustofrdcturls",
				"0:emailotpauthn_mmbrofrdcturls",
				"0:emailotpauthn_formaprovlurls",
				"0:emailotpauthn_frmaprvrjcturl",
				"0:emailotpauthn_faheadersubmit",
				"0:emailotpauthn_fabuttonsubmit",
				"0:emailotpauthn_faheaderverify",
				"0:emailotpauthn_fabuttonverify",
				"0:setupwizardstep",
				"0:emailotpauthn_poppboximeg",
				"0:emailotpauthn_poppopcimeg",
				"0:emailotpauthn_backdrpimeg",
				"0:emailotpauthn_bkdrpopcimg",
				"0:emailotpauthn_popupboxmargin",
				"0:emailotpauthn_frmnoticclr",
				"0:emailotpauthn_frmnoticsiz",
				"1:iscornrstyl",
				"1:isshortbuttons",
				"1:hideautofileml",
				"1:hidescrollbars",
				"1:isoneinputbox",
				"1:swichtolgoutbtn",
				"1:emailotpauthn_2fa_on_login",
				"1:emailotpauthn_2fa_on_regtr",
				"1:emailotpauthn_2fa_on_oldsn",
				"1:emailotpauthn_2fa_on_newsn",
				"1:emailotpauthn_addexternalcss",
				"1:emailotpauthn_askuseremail",
				"1:emailotpauthn_enblbasicadmin",
				"1:emailotpauthn_enbladvncadmin",
				"1:emailotpauthn_isformapproval",
				"1:emailotpauthn_isaplyfatoadmn",
				"1:emailotpauthn_authentication",
				"1:emailotpauthn_customization",
				"1:emailotpauthn_emailsettings",
				"1:emailotpauthn_excldlogdinmbr",
				"1:emailotpauthn_excldlogdinusr",
				"1:emailotpauthn_generateotplog",
				"1:emailotpauthn_gnrtprocesslog",
				"1:emailotpauthn_guestauthnticn",
				"1:emailotpauthn_gustistokenkey",
				"1:emailotpauthn_gustvrfynrdrct",
				"1:emailotpauthn_isallowemails",
				"1:emailotpauthn_isblockemails",
				"1:emailotpauthn_isblockmailid",
				"1:emailotpauthn_logination",
				"1:emailotpauthn_mmbristokenkey",
				"1:emailotpauthn_mmbrvrfynrdrct",
				"1:emailotpauthn_redirectaftrlogin",
				"1:emailotpauthn_allowloginlinks",
				"1:emailotpauthn_redirectfor2fa",
				"1:emailotpauthn_regtrdusername",
				"1:emailotpauthn_rgstrauthnticn",
				"1:emailotpauthn_rgstrshowterms",
				"1:emailotpauthn_rgstrthnlogdin",
				"1:emailotpauthn_rgstrthnredrct",
				"1:emailotpauthn_the2fatoadmins",
				"1:emailotpauthn_useexternalcss",
				"1:emailotpauthn_wrongotplogout",
				"2:emailotpauthn_popuphorzalign",
				"2:emailotpauthn_rgstrdefltrole",
			];
			var checkkeyvals = emailotpauthn_eotpasetarrayidvals(eotpasettingsids);
			checkkeyvals = emailotpauthn_protectpreservedsettings(false,checkkeyvals);

			settingsdetls.value = emailotpauthn_convert_utf82hex(JSON.stringify(checkkeyvals));
		}
		function emailotpauthn_convert_utf82hex(inputString) {
			// Use TextEncoder when available (for modern browsers)
			if (typeof TextEncoder !== 'undefined') {
				const Strencoder = new TextEncoder(); // defaults to UTF-8
				const bytesString = Strencoder.encode(inputString);
				var hexString = '';
				for (var i = 0; i < bytesString.length; i++) {
					hexString += bytesString[i].toString(16).padStart(2, '0');
				}
				return hexString;
			}
			// Fallback when TextEncoder unavailable (for old browsers)
			const utf8String = unescape(encodeURIComponent(inputString));
			var hexString = '';
			for (var i = 0; i < utf8String.length; i++) {
				hexString += utf8String.charCodeAt(i).toString(16).padStart(2, '0');
			}
			return hexString;
		}
		function eotpa_switch_user_settings(){
			/*
			const eotpa_switch_user_checked = document.getElementById('emailotpauthn_enbladvncadmin').checked;
			var display_general_settings = "none";
			var display_advance_settings = "none";
			if(eotpa_switch_user_checked){
				display_advance_settings = "table-row";
			} else {
				display_general_settings = "table-row";
			}
			const class_general_settings = document.querySelectorAll('.eotpa_general_user_settings');
			class_general_settings.forEach(function(eotpa_el) {
				eotpa_el.style.display = display_general_settings;
			});
			const class_advance_settings = document.querySelectorAll('.eotpa_advance_user_settings');
			class_advance_settings.forEach(function(eotpa_el) {
				eotpa_el.style.display = display_advance_settings;
			});
			*/
		}
		function emailotpauthn_modifynoticentext(){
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
					document.getElementById('emailotpauthn_formnoticentxt').value = emailotpauthn_convert_utf82hex(notesmsgtexts);
					nmbuttondiv.innerText = "Save The Changes";
					nmbuttondiv.style.background = "#00ffff";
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
				emailotpauthn_disablednote();
			}
			
		}
		
		function eotpa_select_wpmedia(eotpa_media_input_no){
			var eotpa_media_input_id = "";
			if(eotpa_media_input_no == 1)
				eotpa_media_input_id = "emailotpauthn_poppboximeg";
			else
				eotpa_media_input_id = "emailotpauthn_backdrpimeg";
			
			var eotpa_file_frame;
			if (!(eotpa_file_frame === undefined || eotpa_file_frame === null)) {
				eotpa_file_frame.open();
				return;
			}
			eotpa_file_frame = wp.media.frames.file_frame = wp.media({
				title: "Select Background Image",
				button: {text: "Select",},
				multiple: false,
			});
			eotpa_file_frame.on("select", function() {
				var attachment = eotpa_file_frame.state().get('selection').first().toJSON();
				document.getElementById(eotpa_media_input_id).value = attachment.url;
			});
			eotpa_file_frame.open();
			return true;
		}
		function emailotpauthn_place_hex_val(elemnt){
			document.getElementById("id_" + elemnt.id).value = emailotpauthn_convert_utf82hex(elemnt.value);
		}
		function emailotpauthn_downloadexporteddata() {
			const is_eotpa_data_eximported = "<?php echo esc_html($is_eotpa_data_eximported); ?>";
			if( is_eotpa_data_eximported == 1 ){
				const eotpa_expcontent = "<?php echo esc_html($eotpa_expcontent); ?>";
				if(eotpa_expcontent.length > 0){
					const eotpa_expfilename = "eotpa_exported_data.txt";
					const eotpa_expdata = document.getElementById("emailotpauthn_exported_data");
					const eotpa_expblob = new Blob([eotpa_expcontent], { type: "text/plain" });
					const eotpa_expurl = URL.createObjectURL(eotpa_expblob);

					const eotpa_explink = document.createElement('a');
					eotpa_explink.style.display = 'none';
					eotpa_explink.href = eotpa_expurl;
					eotpa_explink.download = eotpa_expfilename;
					eotpa_expdata.appendChild(eotpa_explink);
					eotpa_explink.click();

					eotpa_expdata.removeChild(eotpa_explink);
					URL.revokeObjectURL(eotpa_expurl);
				}
			} else if( is_eotpa_data_eximported == 2 ){
				emailotpauthn_popup_modal("<?php esc_html_e("Import Failed","email-otp-authenticator"); ?>","<?php esc_html_e("Unable to upload the imported data.","email-otp-authenticator"); ?>","<?php esc_html_e("OK","email-otp-authenticator"); ?>","71");
			} else if( is_eotpa_data_eximported == 3 ){
				emailotpauthn_popup_modal("<?php esc_html_e("Import Failed","email-otp-authenticator"); ?>","<?php esc_html_e("Invalid data was detected in the uploaded file.","email-otp-authenticator"); ?>","<?php esc_html_e("OK","email-otp-authenticator"); ?>","71");
			} else if( is_eotpa_data_eximported == 4 ){
				emailotpauthn_popup_modal("<?php esc_html_e("Import Successful","email-otp-authenticator"); ?>","<?php esc_html_e("All data has been successfully processed.","email-otp-authenticator"); ?>","<?php esc_html_e("OK","email-otp-authenticator"); ?>","61");
			}
		}
		<?php if($eotpa_spage == 0){ ?>
		
		function emailotpauthn_manage_aditional_page(eotpa_generate){
			return new Promise(function(resolve){
				var server_response = "";
				var request = new XMLHttpRequest();
				request.open('POST', "<?php echo admin_url("admin-ajax.php"); ?>", true);
				request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
				request.onload = function () {
					if (this.status >= 200 && this.status < 400) {
						try {
							var eotpadata = JSON.parse(this.responseText);
							resolve(eotpadata);
						} catch(error) {
							resolve({status: 0, pageid: 0, pagelink: "", response: "Invalid server response.", integration: ""});
						}
					} else {
						resolve({status: 0, pageid: 0, pagelink: "", response: "Server error: " + this.status + " - " + this.statusText, integration: ""});
					}
				};
				request.onerror = function() {
					resolve({status: 0, pageid: 0, pagelink: "", response: "Network Error or Request Failed.", integration: ""});
				};
				request.send('action=emailotpauthngapaction' + '&emailotpauthngapsecurity=<?php echo esc_html(wp_create_nonce("emailotpauthn_filed_once_gapval")); ?>' + '&generate=' + encodeURIComponent(eotpa_generate));
			});
		}
		
		function emailotpauthn_manage_enterprise(){
			var eotpa_licensetype = <?php echo emailotpauthn_license_allowed(true); ?>;
			var eotpa_default_isdemo = <?php echo $enterprisedemo; ?>;
			if(eotpa_licensetype == 4){
				if(<?php echo ($isLiteCopy ? "1" : "0"); ?> == 1)
					eotpa_licensetype = 1;
				else
					eotpa_licensetype = 3;
			}
			var eotpa_lb1 = document.getElementById('emailotpauthn_preset_lb1');
			var eotpa_e_elements = document.querySelectorAll('.preset_enterprise');
			var eotpa_b_elements = document.querySelectorAll('.preset_business_enterprise');
			//var eotpa_l_elements = document.querySelectorAll('.preset_lite');
			var eotpa_lb_elements = document.querySelectorAll('.preset_lite_business');
			var eotpa_show_e = true;
			if(eotpa_lb1 && eotpa_lb1.offsetParent !== null){ eotpa_show_e = eotpa_lb1.checked;	}

			// 1=Lite; 3=Business; 4=Demo; 5=Enterprise;
			if(eotpa_licensetype == 5 || eotpa_show_e){
				if(eotpa_lb1 && eotpa_licensetype == 5) eotpa_lb_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'none'; });
				eotpa_e_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'table-row'; });
				eotpa_b_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'table-row'; });
				//eotpa_l_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'none'; });
			} else if(eotpa_licensetype == 3){
				eotpa_e_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'none'; });
				eotpa_b_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'table-row'; });
				//eotpa_l_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'none'; });
			} else if(eotpa_licensetype == 1){
				eotpa_e_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'none'; });
				eotpa_b_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'none'; });
				//eotpa_l_elements.forEach(function(eotpa_element){ eotpa_element.style.display = 'table-row'; });
			}
			if(eotpa_licensetype !== 5 && eotpa_default_isdemo == 0 && eotpa_show_e){
				emailotpauthn_presets_disable_demoelems(eotpa_e_elements);
				emailotpauthn_presets_disable_demoelems(eotpa_b_elements);
				window.emailotpauthn_presets_disabled = true;
			}
		}
		function emailotpauthn_presets_disable_demoelems(eotpa_demoelems){
			eotpa_demoelems.forEach(function(eotpa_element){
				if(eotpa_element.style.display != 'none'){
					eotpa_element.querySelectorAll('input, select, textarea, button').forEach(function(eotpa_control){
						//eotpa_control.disabled = true;
						eotpa_control.setAttribute("data-preset-unlocked", "0");
					});
				}
			});
		}
		function emailotpauthn_presets_c2_change(){
			var eotpa_c1 = document.getElementById("emailotpauthn_preset_c1");
			var eotpa_c2 = document.getElementById("emailotpauthn_preset_c2");
			if(!eotpa_c1 || !eotpa_c2) return;
			// C1 must be checked before C2 can be used.
			if(!eotpa_c1.checked){
				eotpa_c2.checked = false;
				emailotpauthn_popup_modal("<?php esc_html_e("Complete the Setup","email-otp-authenticator"); ?>","<?php printf(esc_html__("Please complete the %1\$sSetup Wizard%2\$s first.","email-otp-authenticator"),"<a id='eotpasetupwizard' href='admin.php?page=setupwizard-email-otp-authenticator' style='text-decoration:none;'>","</a>"); ?>","<?php esc_html_e("OK","email-otp-authenticator"); ?>",11);
				//return;
			}
			// Enable or disable all other preset controls.
			document.querySelectorAll('[data-preset-id]').forEach(function(eotpa_element){
				var eotpa_preset_id = eotpa_element.getAttribute("data-preset-id");
				if(eotpa_preset_id !== "C1" && eotpa_preset_id !== "C2"){
					//eotpa_element.disabled = !eotpa_c2.checked;
					eotpa_element.setAttribute("data-preset-unlocked", (eotpa_c2.checked?"1":"0"));
				}
			});
			// Enable or disable all preset radio buttons.
			document.querySelectorAll(
				'input[type="radio"][name^="emailotpauthn_preset_"]'
			).forEach(function(eotpa_radio){
				//eotpa_radio.disabled = !eotpa_c2.checked;
				eotpa_radio.setAttribute("data-preset-unlocked", (eotpa_c2.checked?"1":"0"));
			});
		}
		async function emailotpauthn_presets_reset(){
			var eotpa_reset_choice = await emailotpauthn_popup_modal(
				"<?php esc_html_e("Reset Presets","email-otp-authenticator"); ?>",
				"<?php esc_html_e("Choose how you want to reset the current preset settings.","email-otp-authenticator"); ?>",
				"<?php esc_html_e("Revert/Clear/Cancel","email-otp-authenticator"); ?>",
				"51"
			);

			if (eotpa_reset_choice === "Revert") {
				emailotpauthn_presets_manager();
			} else if (eotpa_reset_choice === "Clear") {
				document.querySelectorAll('[data-preset-id]').forEach(function(eotpa_element){
					var eotpa_preset_id = eotpa_element.getAttribute("data-preset-id");
					if(eotpa_preset_id !== "C1" && eotpa_preset_id !== "LB1"){
						eotpa_element.checked = false;
					}
				});
				document.querySelectorAll(
					'input[type="radio"][name^="emailotpauthn_preset_"]'
				).forEach(function(eotpa_radio){
					eotpa_radio.checked = false;
				});
				emailotpauthn_presets_c2_change();
			}
		}
		function emailotpauthn_presets_disabled_note(eotpa_calling_elem){
			var eotpa_element_Atrbt = eotpa_calling_elem.getAttribute("data-preset-unlocked");
			if(eotpa_element_Atrbt !== null){
				if(eotpa_element_Atrbt === "0"){
					emailotpauthn_disablednote(11);
					return false;
				} else {
					return true;
				}
			}
			return true;
		}
		function emailotpauthn_presets_enabler(){
			document.querySelectorAll('#table-preset input, #table-preset button').forEach(function(eotpa_ond_element){
				eotpa_ond_element.disabled = false;
			});
		}
		function emailotpauthn_presets_disabler(eotpa_is_onload = true){
			var eotpa_preset_table = document.getElementById('table-preset');
			if(eotpa_preset_table && eotpa_preset_table.getAttribute('data-preset-loaded') === '0'){
				var eotpa_preset_id = "";
				document.querySelectorAll('#table-preset input, #table-preset button').forEach(function(eotpa_element){
					eotpa_element.disabled = true;
					if(eotpa_is_onload){
						eotpa_preset_id = eotpa_element.getAttribute("data-preset-id");
						if(eotpa_preset_id !== "C1" && eotpa_preset_id !== "C2" && eotpa_element.type !== "button"){
							eotpa_element.setAttribute("onclick", "return emailotpauthn_presets_disabled_note(this);");
						}
						document.getElementById("emailotpauthn_preset_lb1").checked = <?php echo $enterprisedemo; ?>;
						emailotpauthn_chknondemo(true);
					}
				});
				eotpa_preset_table.setAttribute('data-preset-loaded', '1');
			}
		}
		function emailotpauthn_presets_manager(){
			var eotpa_c1 = document.getElementById("emailotpauthn_preset_c1");
			var eotpa_c2 = document.getElementById("emailotpauthn_preset_c2");
			var eotpa_c3 = document.getElementById("emailotpauthn_enblbasicadmin");
			var eotpa_lb1 = document.getElementById("emailotpauthn_preset_lb1");
			//var eotpa_l1 = document.getElementById("emailotpauthn_preset_l1");
			var eotpa_be1r = document.getElementById("emailotpauthn_preset_be1_request");
			var eotpa_be1v = document.getElementById("emailotpauthn_preset_be1_validity");
			var eotpa_be2 = document.getElementById("emailotpauthn_preset_be2");
			var eotpa_be3 = document.getElementById("emailotpauthn_preset_be3");
			var eotpa_be4 = document.getElementById("emailotpauthn_preset_be4");
			var eotpa_e1 = document.getElementById("emailotpauthn_preset_e1");
			var eotpa_e2 = document.getElementById("emailotpauthn_preset_e2");
			var eotpa_e3 = document.getElementById("emailotpauthn_preset_e3");
			var eotpa_e4 = document.getElementById("emailotpauthn_preset_e4");
			var eotpa_setupwizardstep = <?php echo esc_js( $setupwizardstep ); ?>;
			const eotpa_saved_setting = <?php echo wp_json_encode($eotpasettings); ?>;
			<?php
			$eotpa_loginpage_exist = (eotpa_additional_page_url(EMAILOTPAUTHN_LOGINPAGE_SLUG, true) ? 1: 0);
			$eotpa_registerpage_exist = (eotpa_additional_page_url(EMAILOTPAUTHN_REGISTERPAGE_SLUG, true) ? 1: 0);
			?>;
			var eotpa_loginpage_exist = <?php echo esc_js( $eotpa_loginpage_exist ); ?>;
			var eotpa_registerpage_exist = <?php echo esc_js( $eotpa_registerpage_exist ); ?>;

			if(eotpa_c1) eotpa_c1.checked = (eotpa_setupwizardstep > 6);
			if(eotpa_c3) eotpa_c3.checked = (parseInt(eotpa_saved_setting["emailotpauthn_enblbasicadmin"] || 0) === 1);

			if(eotpa_lb1) {
				eotpa_lb1.checked = <?php echo $enterprisedemo; ?>;
			}
			//if(eotpa_l1) eotpa_l1.checked = (parseInt(eotpa_saved_setting["emailotpauthn_rtryatmptlimit"] || 0) === 3);
			if(eotpa_be1r) eotpa_be1r.checked = (parseInt(eotpa_saved_setting["emailotpauthn_firelimit"] || 0) === 3 && parseInt(eotpa_saved_setting["emailotpauthn_duralimit"] || 0) === 15);
			if(eotpa_be1v) eotpa_be1v.checked = (parseInt(eotpa_saved_setting["emailotpauthn_rtryatmptlimit"] || 0) === 3 && parseInt(eotpa_saved_setting["emailotpauthn_validfor"] || 0) === 10);
			if(eotpa_be2) {
				eotpa_be2.checked = (parseInt(eotpa_saved_setting["emailotpauthn_logination"] || 0) === 1);
				if(eotpa_be2.checked){
					var eotpa_be2_mode = "";
					if(eotpa_loginpage_exist === 1) eotpa_be2_mode = "create"; else eotpa_be2_mode = "shortcode";
					var eotpa_be2_radio = document.getElementById("emailotpauthn_preset_be2_" + eotpa_be2_mode);
					if(eotpa_be2_radio) eotpa_be2_radio.checked = true;
				}
			}
			if(eotpa_be3) {
				eotpa_be3.checked = (parseInt(eotpa_saved_setting["emailotpauthn_rgstrauthnticn"] || 0) === 1);
				if(eotpa_be3.checked){
					var eotpa_be3_mode = "";
					if(eotpa_registerpage_exist === 1) eotpa_be3_mode = "create"; else eotpa_be3_mode = "shortcode";
					var eotpa_be3_radio = document.getElementById("emailotpauthn_preset_be3_" + eotpa_be3_mode);
					if(eotpa_be3_radio) eotpa_be3_radio.checked = true;
				}
			}
			if(eotpa_be4) eotpa_be4.checked = (parseInt(eotpa_saved_setting["emailotpauthn_generateotplog"] || 0) === 1 && parseInt(eotpa_saved_setting["emailotpauthn_cleanaftrdays"] || 0) === 2);
			if(eotpa_e1) eotpa_e1.checked = (parseInt(eotpa_saved_setting["emailotpauthn_2fa_on_login"] || 0) === 1);
			if(eotpa_e2) eotpa_e2.checked = (parseInt(eotpa_saved_setting["emailotpauthn_the2fatoadmins"] || 0) === 1);
			if(eotpa_e3) eotpa_e3.checked = (parseInt(eotpa_saved_setting["emailotpauthn_2fa_sessions"] || 0) === 7);
			if(eotpa_e4) eotpa_e4.checked = (parseInt(eotpa_saved_setting["emailotpauthn_2fa_time_out"] || 0) === 5);

			emailotpauthn_chknondemo(true);
			emailotpauthn_presets_enabler();
			
			if(eotpa_c2){
				var eotpa_other_preset_checked = false;
				document.querySelectorAll('input[type="checkbox"][data-preset-id]').forEach(function(eotpa_element){
					var eotpa_preset_id = eotpa_element.getAttribute("data-preset-id");
					if(eotpa_preset_id !== "C1" && eotpa_preset_id !== "C2" && eotpa_preset_id !== "LB1" && eotpa_preset_id !== "BE2" && eotpa_element.checked){
						eotpa_other_preset_checked = true;
					}
				});
				if(!eotpa_other_preset_checked){
					eotpa_other_preset_checked = document.getElementById("emailotpauthn_preset_be2_create").checked;
				}
				eotpa_c2.checked = eotpa_other_preset_checked;
				emailotpauthn_presets_c2_change();
			}
		}
		async function emailotpauthn_presets_saver(){
			// Disabling all preset inputs and buttons to save without interruption.
			document.getElementById('table-preset').setAttribute('data-preset-loaded', '0');
			emailotpauthn_presets_disabler(false);
			
			//var eotpa_c1 = document.getElementById("emailotpauthn_preset_c1");
			//var eotpa_c2 = document.getElementById("emailotpauthn_preset_c2");
			var eotpa_c3 = document.getElementById("emailotpauthn_enblbasicadmin");
			var eotpa_lb1 = document.getElementById("emailotpauthn_preset_lb1");
			//var eotpa_l1 = document.getElementById("emailotpauthn_preset_l1");
			var eotpa_be1r = document.getElementById("emailotpauthn_preset_be1_request");
			var eotpa_be1v = document.getElementById("emailotpauthn_preset_be1_validity");
			var eotpa_be2 = document.getElementById("emailotpauthn_preset_be2");
			var eotpa_be3 = document.getElementById("emailotpauthn_preset_be3");
			var eotpa_be4 = document.getElementById("emailotpauthn_preset_be4");
			var eotpa_e1 = document.getElementById("emailotpauthn_preset_e1");
			var eotpa_e2 = document.getElementById("emailotpauthn_preset_e2");
			var eotpa_e3 = document.getElementById("emailotpauthn_preset_e3");
			var eotpa_e4 = document.getElementById("emailotpauthn_preset_e4");

			var eotpa_settings_field = document.getElementById("emailotpauthn_settingsdetls");
			if(!eotpa_settings_field){
				emailotpauthn_presets_enabler();
				return false;
			}

			// Validate BE2 Login mode selection.
			if(eotpa_be2 && eotpa_be2.checked){
				var eotpa_be2_mode = document.querySelector('input[name="emailotpauthn_preset_be2_login_mode"]:checked');
				if(!eotpa_be2_mode){
					emailotpauthn_popup_modal("<?php esc_html_e("Login Mode Required","email-otp-authenticator"); ?>", "<?php esc_html_e("Select any Login Mode to enable OTP Login.","email-otp-authenticator"); ?>", "<?php esc_html_e("OK","email-otp-authenticator"); ?>", "11");
					emailotpauthn_presets_enabler();
					return false;
				}
			}

			// Validate BE3 Registration mode selection.
			if(eotpa_be3 && eotpa_be3.offsetParent !== null && eotpa_be3.checked){
				var eotpa_be3_mode = document.querySelector('input[name="emailotpauthn_preset_be3_registration_mode"]:checked');
				if(!eotpa_be3_mode){
					emailotpauthn_popup_modal("<?php esc_html_e("Registration Mode Required","email-otp-authenticator"); ?>", "<?php esc_html_e("Select any Registration Mode to enable OTP registration.","email-otp-authenticator"); ?>", "<?php esc_html_e("OK","email-otp-authenticator"); ?>", "11");
					emailotpauthn_presets_enabler();
					return false;
				}
			}

			// Validate BE3 Registration mode selection.
			if(eotpa_e1 && eotpa_e1.offsetParent !== null && eotpa_e2 && eotpa_e2.offsetParent !== null && eotpa_e2.checked){
				if(!eotpa_e1.checked){
					emailotpauthn_popup_modal("<?php esc_html_e("2FA to Login Required","email-otp-authenticator"); ?>", "<?php esc_html_e("Please enable 2FA when users log-in","email-otp-authenticator"); ?><br><?php esc_html_e("before enabling 2FA for administrators.","email-otp-authenticator"); ?>", "<?php esc_html_e("OK","email-otp-authenticator"); ?>", "11");
					emailotpauthn_presets_enabler();
					return false;
				}
			}

			// C3 - Basic Dashboard Controls.
			// Basic Admin checkbox / hidden input will be handled separately.

			// LB1 - Enabled Enterprise DEMO.
			if(eotpa_lb1 && eotpa_lb1.offsetParent !== null){
				var eotpa_enterprisedemo = document.getElementById("emailotpauthn_enterprisedemo");
				if(eotpa_enterprisedemo) {
					eotpa_enterprisedemo.checked = eotpa_lb1.checked;
				}
			}

			/*
			// L1 - Maximum incorrect OTP attempts.
			if(eotpa_l1 && eotpa_l1.offsetParent !== null){
				var eotpa_rtryatmptlimit = document.getElementById("emailotpauthn_rtryatmptlimit");
				if(eotpa_rtryatmptlimit) eotpa_rtryatmptlimit.value = eotpa_l1.checked ? 3 : 0;
			}
			*/

			// BE1-A - OTP request limit.
			if(eotpa_be1r && eotpa_be1r.offsetParent !== null){
				var eotpa_firelimit = document.getElementById("emailotpauthn_firelimit");
				var eotpa_duralimit = document.getElementById("emailotpauthn_duralimit");
				if(eotpa_firelimit && eotpa_duralimit) {
					eotpa_firelimit.value = eotpa_be1r.checked ? 3 : 0;
					eotpa_duralimit.value = eotpa_be1r.checked ? 15 : 0;
				}
			}

			// BE1-B - OTP validity and incorrect-attempt limit.
			if(eotpa_be1v && eotpa_be1v.offsetParent !== null){
				var eotpa_validfor = document.getElementById("emailotpauthn_validfor");
				var eotpa_rtryatmptlimit = document.getElementById("emailotpauthn_rtryatmptlimit");
				if(eotpa_validfor && eotpa_rtryatmptlimit) {
					eotpa_validfor.value = eotpa_be1v.checked ? 10 : 0;
					eotpa_rtryatmptlimit.value = eotpa_be1v.checked ? 3 : 0;
				}
			}

			var eotpa_aditional_page_response = "";

			// BE2 - Registered-user OTP Login Panel.
			if(eotpa_be2 && eotpa_be2.offsetParent !== null){
				var eotpa_logination = document.getElementById("emailotpauthn_logination");
				if(eotpa_logination) eotpa_logination.checked = eotpa_be2.checked;

				if(eotpa_be2.checked){
					var eotpa_be2_mode_element = document.querySelector('input[name="emailotpauthn_preset_be2_login_mode"]:checked');

					if(eotpa_be2_mode_element){
						if(eotpa_be2_mode_element.value === "create"){
							eotpa_aditional_page_response = await emailotpauthn_manage_aditional_page(2);

							if(eotpa_aditional_page_response.status == 0)
								await emailotpauthn_popup_modal(
									"<?php esc_html_e("Login Page Failed","email-otp-authenticator"); ?>",
									"<?php esc_html_e("Unable to create the default login page.","email-otp-authenticator"); ?><br><?php esc_html_e("You can create it yourself using the shortcode.","email-otp-authenticator"); ?>",
									"<?php esc_html_e("OK","email-otp-authenticator"); ?>",
									"71"
								);
						} else if(eotpa_be2_mode_element.value === "shortcode"){
							eotpa_aditional_page_response = await emailotpauthn_manage_aditional_page(5);
						}
					}
				}
			}

			// BE3 - Guest-user OTP Registration Panel.
			if(eotpa_be3 && eotpa_be3.offsetParent !== null){
				var eotpa_rgstrauthnticn = document.getElementById("emailotpauthn_rgstrauthnticn");
				if(eotpa_rgstrauthnticn) eotpa_rgstrauthnticn.checked = eotpa_be3.checked;

				if(eotpa_be3.checked){
					var eotpa_be3_mode_element = document.querySelector('input[name="emailotpauthn_preset_be3_registration_mode"]:checked');

					if(eotpa_be3_mode_element){
						if(eotpa_be3_mode_element.value === "create"){
							eotpa_aditional_page_response = await emailotpauthn_manage_aditional_page(3);
							if(eotpa_aditional_page_response.status == 1){
								var eotpa_rgstrthnlogdin = document.getElementById("emailotpauthn_rgstrthnlogdin");
								if(eotpa_rgstrthnlogdin) eotpa_rgstrthnlogdin.checked = eotpa_be3.checked;
								var eotpa_rgstrdefltrole = document.getElementById("emailotpauthn_rgstrdefltrole");
								if(eotpa_rgstrdefltrole) eotpa_rgstrdefltrole.value = "subscriber";
							} else {
								eotpa_rgstrauthnticn.checked = false;
								await emailotpauthn_popup_modal(
									"<?php esc_html_e("Registration Page Failed","email-otp-authenticator"); ?>",
									"<?php esc_html_e("Unable to create the default registration page.","email-otp-authenticator"); ?><br><?php esc_html_e("You can create it yourself using the shortcode.","email-otp-authenticator"); ?>",
									"<?php esc_html_e("OK","email-otp-authenticator"); ?>",
									"71"
								);
							}
						} else if(eotpa_be3_mode_element.value === "shortcode"){
							eotpa_aditional_page_response = await emailotpauthn_manage_aditional_page(6);
						}
					}
				}
			}

			// BE4 - OTP attempt logging and cleanup.
			if(eotpa_be4 && eotpa_be4.offsetParent !== null){
				var eotpa_generateotplog = document.getElementById("emailotpauthn_generateotplog");
				var eotpa_cleanaftrdays = document.getElementById("emailotpauthn_cleanaftrdays");
				if(eotpa_generateotplog && eotpa_cleanaftrdays) {
					eotpa_generateotplog.checked = eotpa_be4.checked;
					eotpa_cleanaftrdays.value = eotpa_be4.checked ? 2 : 0;
				}
			}

			var eotpa_redirectfor2fa = document.getElementById("emailotpauthn_redirectfor2fa");
			if(eotpa_redirectfor2fa){
				var eotpa_redirectfor2fa_val = false;
				// E1 - 2FA on password login.
				if(eotpa_e1 && eotpa_e1.offsetParent !== null){
					var eotpa_2fa_on_login = document.getElementById("emailotpauthn_2fa_on_login");
					if(eotpa_2fa_on_login) {
						eotpa_redirectfor2fa_val = true;
						eotpa_2fa_on_login.checked = eotpa_e1.checked;
					}
				}

				// E2 - 2FA for administrators.
				if(eotpa_e2 && eotpa_e2.offsetParent !== null){
					var eotpa_the2fatoadmins = document.getElementById("emailotpauthn_the2fatoadmins");
					if(eotpa_the2fatoadmins) {
						eotpa_redirectfor2fa_val = true;
						eotpa_the2fatoadmins.checked = eotpa_e2.checked;
					}
				}

				// E3 - Session timeout.emailotpauthn_2fa_on_oldsn
				if(eotpa_e3 && eotpa_e3.offsetParent !== null){
					var eotpa_2fa_on_oldsn = document.getElementById("emailotpauthn_2fa_on_oldsn");
					var eotpa_2fa_sessions = document.getElementById("emailotpauthn_2fa_sessions");
					if(eotpa_2fa_on_oldsn && eotpa_2fa_sessions) {
						eotpa_redirectfor2fa_val = true;
						eotpa_2fa_on_oldsn.checked = eotpa_e3.checked;
						eotpa_2fa_sessions.value = eotpa_e3.checked ? 7 : 0;
					}
				}

				// E4 - OTP verification form timeout.
				if(eotpa_e4 && eotpa_e4.offsetParent !== null){
					var eotpa_2fa_time_out = document.getElementById("emailotpauthn_2fa_time_out");
					if(eotpa_2fa_time_out) {
						eotpa_redirectfor2fa_val = true;
						eotpa_2fa_time_out.value = eotpa_e4.checked ? 5 : 0;
					}
				}
				
				if(eotpa_redirectfor2fa_val){
					eotpa_redirectfor2fa.checked = true;
				}
			}

			document.getElementById("submit").click();
			return true;
		}
		document.addEventListener('DOMContentLoaded', function(){ emailotpauthn_presets_manager(); });
		<?php } ?>
	</script>
	<script src="<?php echo plugin_dir_url(__FILE__); ?>js/emailotpauthn-popup-modal.js"></script>
	<style>
		.eotpa_general_user_settings { display: <?php if($enbladvncadmin) esc_html_e("none"); else esc_html_e("table-row"); ?>; }
		.eotpa_advance_user_settings { display: <?php if($enbladvncadmin) esc_html_e("table-row"); else esc_html_e("none"); ?>; }
		.block { display: table; }
		.row   { display: table-row; width: 100%; height: 25px;}
		.cell { display: table-cell; width: 50%; cursor:pointer;}
		.fontbox { max-width:60px; min-height:25px!important; max-height:25px!important; line-height:1!important; padding:0 8px!important; }
		.font0cell { padding:0px!important; text-align:center; }
		.font5cell { padding:5px!important; text-align:center; }
		.sampletxt { border:1px solid maroon; cursor: pointer; padding:10px; }
		.smpltxttd { text-align:center;padding:0px!important;padding-right:10px!important;word-wrap:break-word; }
	</style>
	<h2></h2>
	<?php if($eotpa_spage == 0){ ?>
	<style>
		.emailotpauthn-presets {
			width: 100%;
			margin-top: 0 !important;
		}

		.emailotpauthn-presets .paneltable {
			width: 100%;
			border: 2px solid #800000;
			border-radius: 5px;
			background-color: #ddffff;
			border-spacing: 0;
			overflow: hidden;
		}

		.emailotpauthn-presets .paneltable tr {
			border: 0;
		}

		.emailotpauthn-presets .paneltable th,
		.emailotpauthn-presets .paneltable td {
			border: 0;
		}

		.emailotpauthn-presets #emailotpauthn_preset_c1_notice {
			display: block;
			padding: 11px 14px;
			border-left: 4px solid #009999;
			background: rgba(255,255,255,0.55);
			color: #555;
			font-size: 20px;
			line-height: 1.45;
		}

		.emailotpauthn-presets #emailotpauthn_preset_c1_notice a {
			color: #009999;
			text-decoration: none;
			font-weight: 600;
		}

		.emailotpauthn-presets a:hover, .emailotpauthn-presets #whatised:hover {
			text-decoration: underline!important;
		}

		.emailotpauthn-presets .preset_lite th,
		.emailotpauthn-presets .preset_lite_business th,
		.emailotpauthn-presets .preset_business_enterprise th,
		.emailotpauthn-presets .preset_enterprise th,
		.emailotpauthn-presets .preset_common th {
			padding-top: 11px;
			padding-bottom: 11px;
		}

		.emailotpauthn-presets .preset_lite label,
		.emailotpauthn-presets .preset_lite_business label,
		.emailotpauthn-presets .preset_business_enterprise label,
		.emailotpauthn-presets .preset_enterprise label,
		.emailotpauthn-presets .preset_common label {
			font-size: 13px;
			line-height: 1.35;
		}

		.emailotpauthn-presets .checkbox-wrapper-2 {
			display: flex;
			align-items: center;
			min-height: 28px;
		}

		.emailotpauthn-presets .checkbox-wrapper-2 label {
			cursor: pointer;
			padding-left: 7px;
		}

		.emailotpauthn-presets .checkbox-wrapper-2 .ikxBAC {
			flex-shrink: 0;
		}

		.emailotpauthn-presets .preset_be2_child td,
		.emailotpauthn-presets .preset_be3_child td {
			padding-left: 52px !important;
		}

		.emailotpauthn-presets .preset_be2_child label,
		.emailotpauthn-presets .preset_be3_child label {
			display: inline-flex;
			align-items: flex-start;
			gap: 7px;
			color: #555;
			font-size: 13px;
			line-height: 1.4;
			cursor: pointer;
		}

		.emailotpauthn-presets .preset_be2_child input[type="radio"],
		.emailotpauthn-presets .preset_be3_child input[type="radio"] {
			margin-top: 2px;
			flex-shrink: 0;
		}

		.emailotpauthn-presets .preset_be2_child a,
		.emailotpauthn-presets .preset_be3_child a {
			color: #0022bb;
			text-decoration: none;
			font-weight: 500;
		}

		.emailotpauthn-presets #emailotpauthn_preset_lb1_row label:last-child {
			color: #009999;
			cursor: pointer;
		}

		.emailotpauthn-presets .preset_lite_business td hr,
		.emailotpauthn-presets .preset_business_enterprise td hr,
		.emailotpauthn-presets .preset_enterprise td hr {
			margin: 4px 0;
		}

		.emailotpauthn-presets #emailotpauthn_presets_apply,
		.emailotpauthn-presets #emailotpauthn_presets_reset {
			margin-top: 3px;
		}

		.emailotpauthn-presets #emailotpauthn_presets_reset {
			margin-left: 8px !important;
		}
		
		.emailotpauthn-presets a {
			color: #02b;
		}

		.emailotpauthn-presets .preset-disabled {
			opacity: 0.48;
		}

		.emailotpauthn-presets .preset-disabled label {
			cursor: default;
		}

		@media screen and (max-width: 782px) {

			.emailotpauthn-presets .paneltable {
				width: 100%;
			}

			.emailotpauthn-presets .preset_be2_child td,
			.emailotpauthn-presets .preset_be3_child td {
				padding-left: 38px !important;
			}

			.emailotpauthn-presets .checkbox-wrapper-2 label {
				line-height: 1.4;
			}

		}
	</style>
	<div class="row-container" style="display:flex;justify-content:space-between;align-items:center;width:100%;font-size:23px;font-weight:400;margin-top:50px;margin-bottom:30px;">
		<span style="margin:0;margin-left:10px;"><?php esc_html_e("PRESETS","email-otp-authenticator"); ?></span>
		<span style="margin:0;margin-right:10px;"><a href="https://eotpa.cs7.in/" target="_blank" style="text-decoration:none;color:#01d"><?php esc_html_e("Email OTP Authenticator","email-otp-authenticator"); ?></a></span>
	</div>

	<table class="emailotpauthn-presets form-table" style="margin-top:0px;" id="table-preset" data-preset-loaded="0">
		<tr>
			<td style="padding:0px;position:relative;">
				<div id="warnmsgdiv" align="center" style="position:absolute;width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.8);display:none;z-index:99;left:0%;top:0%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;" onclick="emailotpauthn_hidethis(this)"><h1 id="warnmsgttl" style="color:white;margin-top:100px;"></h1><br><big id="warnmsgtxt"></big><div id="presetmsgtxt"></div></div>
				<table class="paneltable">

					<!-- C1 -->
					<tr valign="top" class="preset_common">
						<td style="padding:12px 20px;">
							<input class="ikxBAC" type="checkbox" value="1" style="display:none;" name="emailotpauthn_preset_c1" id="emailotpauthn_preset_c1" data-preset-id="C1" />
							<span id="emailotpauthn_preset_c1_notice">
								<?php printf(
									esc_html__("Complete the %1\$sSetup Wizard%2\$s to activate this panel.","email-otp-authenticator"),
									'<a id="eotpasetupwizard" href="admin.php?page=setupwizard-email-otp-authenticator">',
									'</a>'
								); ?>
							</span>
						</td>
					</tr>

					<!-- C2 -->
					<tr valign="top" class="preset_common">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_preset_c2" id="emailotpauthn_preset_c2" data-preset-id="C2" onchange="emailotpauthn_presets_c2_change()" />
								<label for="emailotpauthn_preset_c2">
									<?php printf( esc_html__("I have selected a %1\$stemplate%2\$s, or chosen the default template to customize later.","email-otp-authenticator"),'<a style="text-decoration:none;" href="admin.php?page=templates-email-otp-authenticator">','</a>'); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- C3 -->
					<tr valign="top" class="preset_common">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_enblbasicadmin" id="emailotpauthn_enblbasicadmin" data-preset-id="C3" data-preset-unlocked="0" />
								<label for="emailotpauthn_enblbasicadmin">
									<?php esc_html_e("Enable Basic Dashboard Controls to show admin submenus.","email-otp-authenticator"); ?>
								</label>
								<label style="font-weight:500;color:#cc0000;">
									<?php esc_html_e("( not recommended for beginners )","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<tr valign="top" class="preset_lite_business">
						<td colspan="2" style="padding:15px 20px 5px 20px;">
							<hr style="height:2px;border-width:0;background-color:#005555;">
						</td>
					</tr>

					<!-- LB1 -->
					<tr valign="top" class="preset_lite_business">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_lb1" data-preset-id="LB1" data-preset-unlocked="0" onchange="emailotpauthn_chknondemo(true)"/>
								<label for="emailotpauthn_preset_lb1">
									<?php esc_html_e("Activate Enterprise Demo features.","email-otp-authenticator"); ?>
								</label> 
								<label style="color:#02b;cursor:pointer;" onclick="emailotpauthn_disablednote(6);" id="whatised">
									<?php esc_html_e("What is Enterprise Demo ?","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<tr valign="top">
						<td colspan="2" style="padding:5px 20px 5px 20px;">
							<hr style="height:2px;border-width:0;background-color:#005555;">
						</td>
					</tr>

					<!-- L1
					<tr valign="top" class="preset_lite">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_l1" data-preset-id="L1" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_l1">
									< ?php esc_html_e("Allow up to 3 incorrect OTP attempts per OTP.","email-otp-authenticator"); ? >
								</label>
							</div>
						</th>
					</tr>
					-->

					<!-- BE1-A -->
					<tr valign="top" class="preset_business_enterprise preset_be1_request">
						<th style="padding:12px 20px 8px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_be1_request" data-preset-id="BE1" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_be1_request">
									<?php esc_html_e("Allow users to request up to 3 new OTPs within 15 minutes.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>


					<!-- BE1-B -->
					<tr valign="top" class="preset_common preset_be1_validity">
						<th style="padding:12px 20px 8px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_be1_validity" data-preset-id="BE1" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_be1_validity">
									<?php esc_html_e("Keep each OTP valid for 10 minutes, with up to 3 incorrect attempts.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- BE2 -->
					<tr valign="top" class="preset_common">
						<th style="padding:12px 20px 8px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_be2" data-preset-id="BE2" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_be2">
									<?php esc_html_e("Enable Email OTP login for registered users.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- BE2 OPTION 1 -->
					<tr valign="top"  class="preset_common preset_be2_child">
						<td style="padding:4px 20px 4px 48px;">
							<label>
								<input type="radio" name="emailotpauthn_preset_be2_login_mode" id="emailotpauthn_preset_be2_create" value="create" data-preset-unlocked="0" />
								<?php esc_html_e("Create a default login page that I will redirect users to:","email-otp-authenticator"); ?> 
							</label>
							<label>
								<?php
									$eotpa_loginpage_path = eotpa_additional_page_url(EMAILOTPAUTHN_LOGINPAGE_SLUG);
									echo ' <a href="'.esc_url($eotpa_loginpage_path).'" target="_blank">'.esc_url($eotpa_loginpage_path).'</a>';
								?>
							</label>
						</td>
					</tr>

					<!-- BE2 OPTION 2 -->
					<tr valign="top"  class="preset_common preset_be2_child">
						<td style="padding:4px 20px 12px 48px;">
							<label>
								<input type="radio" name="emailotpauthn_preset_be2_login_mode" id="emailotpauthn_preset_be2_shortcode" value="shortcode" data-preset-unlocked="0" />
								<?php esc_html_e("I will manage my login page/button/menu/link using the ","email-otp-authenticator"); ?>
							</label>
							<label>
								<a href="admin.php?page=integrate-email-otp-authenticator" target="_blank">
								<?php esc_html_e("ShortCode","email-otp-authenticator"); ?>.
								</a>
							</label>
						</td>
					</tr>

					<!-- BE3 -->
					<tr valign="top" class="preset_business_enterprise">
						<th style="padding:12px 20px 8px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_be3" data-preset-id="BE3" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_be3">
									<?php esc_html_e("Enable Email OTP registration for guest users.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- BE3 OPTION 1 -->
					<tr valign="top" class="preset_business_enterprise preset_be3_child">
						<td style="padding:4px 20px 4px 48px;">
							<label>
								<input type="radio" name="emailotpauthn_preset_be3_registration_mode" id="emailotpauthn_preset_be3_create" value="create" data-preset-unlocked="0" />
								<?php esc_html_e("Create a default registration page that I will redirect users to:","email-otp-authenticator"); ?>
							</label>
							<label>
								<?php
									$eotpa_registerpage_path = eotpa_additional_page_url(EMAILOTPAUTHN_REGISTERPAGE_SLUG);
									echo ' <a href="'.esc_url($eotpa_registerpage_path).'" target="_blank">'.esc_url($eotpa_registerpage_path).'</a>';
								?>
							</label>
						</td>
					</tr>

					<!-- BE3 OPTION 2 -->
					<tr valign="top" class="preset_business_enterprise preset_be3_child">
						<td style="padding:4px 20px 12px 48px;">
							<label>
								<input type="radio" name="emailotpauthn_preset_be3_registration_mode" id="emailotpauthn_preset_be3_shortcode" value="shortcode" data-preset-unlocked="0" />
								<?php esc_html_e("I will manage my registration page/button/menu/link using the ","email-otp-authenticator"); ?>
							</label>
							<label>
								<a href="admin.php?page=integrate-email-otp-authenticator" target="_blank">
								<?php esc_html_e("ShortCode","email-otp-authenticator"); ?>.
								</a>
							</label>
						</td>
					</tr>

					<!-- BE4 -->
					<tr valign="top" class="preset_business_enterprise">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_be4" data-preset-id="BE4" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_be4">
									<?php esc_html_e("Enable OTP attempt logging and automatically clear logs and unused data every 2 days.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<tr valign="top" class="preset_enterprise">
						<td colspan="2" style="padding:15px 20px 5px 20px;">
							<hr style="height:2px;border-width:0;background-color:#005555;">
						</td>
					</tr>

					<!-- E1 -->
					<tr valign="top" class="preset_enterprise">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_e1" data-preset-id="E1" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_e1">
									<?php esc_html_e("Enable Two-Factor Authentication (2FA) when users log in with a password.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- E2 -->
					<tr valign="top" class="preset_enterprise">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_e2" data-preset-id="E2" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_e2">
									<?php esc_html_e("Enable Two-Factor Authentication (2FA) for administrators.","email-otp-authenticator"); ?>
								</label>
								<label style="font-weight:500;color:#cc0000;">
									<?php esc_html_e("( Use with caution )","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- E3 -->
					<tr valign="top" class="preset_enterprise">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_e3" data-preset-id="E3" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_e3">
									<?php esc_html_e("Enable session timeout and automatically end user sessions after 7 minutes.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<!-- E4 -->
					<tr valign="top" class="preset_enterprise">
						<th style="padding:12px 20px;">
							<div class="checkbox-wrapper-2">
								<input class="ikxBAC" type="checkbox" value="1" id="emailotpauthn_preset_e4" data-preset-id="E4" data-preset-unlocked="0" />
								<label for="emailotpauthn_preset_e4">
									<?php esc_html_e("Enable OTP verification form timeout and expire the form after 5 minutes.","email-otp-authenticator"); ?>
								</label>
							</div>
						</th>
					</tr>

					<tr valign="top">
						<td colspan="2" style="padding:15px 20px 5px 20px;">
							<hr style="height:2px;border-width:0;background-color:#005555;">
						</td>
					</tr>

					<tr valign="top">
						<td colspan="2" style="padding:10px 20px 20px 20px;">
							<input type="button" class="button button-primary" id="emailotpauthn_presets_apply" onclick="emailotpauthn_presets_saver()" value="<?php esc_attr_e("Apply Settings","email-otp-authenticator "); ?>" data-preset-unlocked="0" />

							<input type="button" class="button button-secondary" id="emailotpauthn_presets_reset" onclick="emailotpauthn_presets_reset()" value="<?php esc_attr_e("Reset Presets","email-otp-authenticator "); ?>" style="float:right;" data-preset-unlocked="0" />
						</td>
					</tr>

				</table>

			</td>
		</tr>
	</table>
	<script> emailotpauthn_presets_disabler(); </script>
	<div style="display:none;">
    <?php }?>
	<h2 style="display:inline-block;float:left;font-size:23px;font-weight:400;"><?php esc_html_e("Email OTP Authenticator Settings","email-otp-authenticator"); ?></h2><p style="display:inline-block;float:right;text-align:right;margin-top:25px;"><?php esc_html_e("If you have any technical issues with this plugin,","email-otp-authenticator"); ?> <a href="admin.php?page=switch-email-otp-authenticator" style="text-decoration:none;color:blue;"><?php esc_html_e("switch plugin version.","email-otp-authenticator"); ?></a><?php if($eotpa_spage != 3){ ?><br><br><a id="eotpasetupwizard" href="admin.php?page=setupwizard-email-otp-authenticator" class="eotpasetupwizard"><?php esc_html_e("Run Setup Wizard","email-otp-authenticator"); ?></a><span id="eotpasetupnotice" class="" style="color:#008888;"><?php $supporting_sentence = esc_html__("Take a quick tour or view the documentation. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Take a ","email-otp-authenticator"); ?> <a href="https://eotpa.cs7.in/videos/#quicktour" target="_blank" style="color:#000999;text-decoration:none;"><?php esc_html_e("Quick Tour","email-otp-authenticator"); ?></a> <?php esc_html_e("or view the ","email-otp-authenticator"); ?> <a href="https://eotpa.cs7.in/docs/" target="_blank" style="color:#000999;text-decoration:none;"><?php esc_html_e("Documentation","email-otp-authenticator"); ?></a>.</span><?php } ?></p><div id="emailotpauthn_exported_data" style="display:none!important;"></div>
    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" onsubmit="return emailotpauthn_detect_error();" id="emailotpauthn-option-form"> 
      <?php settings_fields('emailotpauthn'); ?>
        <div class="emailotpauthn-setting">
			<!-- General Setting -->
			<div class="first emailotpauthn-tab" id="div-emailotpauthn-general">
				<table class="form-table">  
				<tr>
				<td style="vertical-align:top;"><table width="100%">
					<tr valign="top">
						<th><div class="checkbox-wrapper-2"><input type="hidden" value="0" name="emailotpauthn_enable"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns()" name="emailotpauthn_enable" id="emailotpauthn_enable" <?php checked(emailotpauthn_get_fix_option('emailotpauthn_enable',0),1); ?> /> <label for="emailotpauthn_enable"><?php esc_html_e("Email OTP Authenticator","email-otp-authenticator"); ?><?php echo $PluginMode; ?></label></div></th><th style="text-align:right;"><?php if(($eotpa_spage == 0 || $eotpa_spage == 4 || $eotpa_spage == 5) && $showenterprisedemo && (! $isEnterpriseCopy || $isBusinessCopy || $isLiteCopy)) echo '<div class="checkbox-wrapper-2"><input type="hidden" value="0" name="emailotpauthn_enterprisedemo"><input class="ikxBAC" type="checkbox" onchange="emailotpauthn_chknondemo()" value="1" name="emailotpauthn_enterprisedemo" id="emailotpauthn_enterprisedemo" ' . checked($enterprisedemo,1,false) . ' > <label for="emailotpauthn_enterprisedemo" style="color:#666666;">'.esc_html__("Activate Enterprise Demo.","email-otp-authenticator").'</label></div><label style="color:#009999;font-size:small;cursor:pointer;" onclick="emailotpauthn_disablednote(6);">'.esc_html__("What is Enterprise Demo ?","email-otp-authenticator").'</label>'; ?></th>
					</tr>
					<tr valign="top">
						<td style="position:relative;" colspan="2">
						<?php if($eotpa_spage != 0){ ?>
						<div id="warnmsgdiv" align="center" style="position:absolute;width:100%;height:100%;color:white;background-color:rgba(0,0,0,0.8);display:none;z-index:99;left:0%;top:0%;text-shadow: 2px 0 #000, -2px 0 #000, 0 2px #000, 0 -2px #000, 1px 1px #000, -1px -1px #000, 1px -1px #000, -1px 1px #000;" onclick="emailotpauthn_hidethis(this)"><h1 id="warnmsgttl" style="color:white;margin-top:100px;"></h1><br><big id="warnmsgtxt"></big></div>
						<?php } ?>
						<table id="emailotpauthn_table" width="100%">
							<tr valign="top" style="background-color:#447788;">
								<td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table width="100%">
								<?php if($eotpa_spage == 5){ ?> 
									<tr><td class="tab <?php if($isBusinessCopy) echo 'activetab'; ?>" onclick="emailotpauthn_opensetting(this, 'general')" style="background-color:#449988;"><h1><?php esc_html_e("General","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="emailotpauthn_opensetting(this, 'layout')" style="background-color:#449988;"><h1><?php esc_html_e("Layout","email-otp-authenticator"); ?></h1></td><td class="tab <?php if(! $isBusinessCopy) echo 'activetab'; ?>" onclick="emailotpauthn_opensetting(this, 'login')" style="background-color:#449988;"><h1><?php esc_html_e("Login","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="emailotpauthn_opensetting(this, 'register')" style="background-color:#449988;"><h1><?php esc_html_e("Register","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="emailotpauthn_opensetting(this, '2fandss')" style="background-color:#449988;"><h1><?php esc_html_e("2FA&#8201;&&#8201;DSS","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="emailotpauthn_opensetting(this, 'email')" style="background-color:#449988;"><h1><?php esc_html_e("Email","email-otp-authenticator"); ?></h1></td></tr>
								<?php } elseif($eotpa_spage == 1){ ?>
									<tr><td class="tab activetab" onclick="emailotpauthn_opensetting(this, 'integration')" style="background-color:#449988;"><h1><?php esc_html_e("Integration","email-otp-authenticator"); ?></h1></td></tr>
								<?php } elseif($eotpa_spage == 2){ ?>
									<tr><td class="tab activetab" onclick="emailotpauthn_opensetting(this, 'snippets')" style="background-color:#449988;"><h1><?php esc_html_e("Snippets","email-otp-authenticator"); ?></h1></td></tr>
								<?php } elseif($eotpa_spage == 4){ ?>
									<tr><td class="tab activetab" onclick="emailotpauthn_opensetting(this, 'approve')" style="background-color:#449988;"><h1><?php esc_html_e("Approve Form","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="emailotpauthn_opensetting(this, 'verify')" style="background-color:#449988;"><h1><?php esc_html_e("Approve User","email-otp-authenticator"); ?></h1></td><td class="tab" onclick="emailotpauthn_opensetting(this, 'vguest')" style="background-color:#449988;"><h1><?php esc_html_e("Approve Guest","email-otp-authenticator"); ?></h1></td></tr>
								<?php } ?> 
								</table></td>
							</tr>
							<tr class="tabcontent general"><td width="100%" colspan="2" style="padding:0px 0px 0px 0px;"><table class="paneltable">
								<tr valign="top">
									<td colspan="2" style="padding: 20px 0px 0px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Automate","email-otp-authenticator"); ?></h3></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_firelimit"><?php esc_html_e("Send Max","email-otp-authenticator"); ?> </label>&#9;<input type="number" value="<?php echo esc_js( $firelimit ); ?>" name="emailotpauthn_firelimit" id="emailotpauthn_firelimit" min="0" max="99"/> <?php esc_html_e("OTPs","email-otp-authenticator"); ?><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></pre></th><td width="60%"><?php esc_html_e("Enter the maximum number of OTP emails that can be received by a user during the time period defined below. Put 0 for unlimited, max 99 OTPs.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_duralimit"><?php esc_html_e("Within","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $duralimit ); ?>" name="emailotpauthn_duralimit" id="emailotpauthn_duralimit" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></pre></th><td width="60%"><?php esc_html_e("Set the duration in minutes for which the OTP email limit above is valid. After this period, the count is reset to 0 and starts over. Put 0 for LIFETIME, max 1440 minutes.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_validfor"><?php esc_html_e("Valid for","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $validfor ); ?>" name="emailotpauthn_validfor" id="emailotpauthn_validfor" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?></pre></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this period, the OTP will be expired. Put 0 for 2880 minutes, max 1440 minutes.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_rtryatmptlimit"><?php esc_html_e("Retry Limit","email-otp-authenticator"); ?> </label>&#9;<input type="number" value="<?php echo esc_js( $rtryatmptlimit ); ?>" name="emailotpauthn_rtryatmptlimit" id="emailotpauthn_rtryatmptlimit" min="0" max="20"/> <?php esc_html_e("Attempts","email-otp-authenticator"); ?></pre></th><td width="60%"><?php esc_html_e("Maximum number of attempts to enter wrong digits for one received OTP. Put 0 to allow 25 attempts. Max 20 attempts.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input type="hidden" value="1" name="emailotpauthn_enblbasicadmin"><?php if($eotpa_spage != 0){ ?><input class="ikxBAC" type="checkbox" name="emailotpauthn_enblbasicadmin" id="emailotpauthn_enblbasicadmin" <?php checked($enblbasicadmin,1); ?> style="display:none;" /><?php } ?><input type="hidden" value="0" name="emailotpauthn_enbladvncadmin"><input class="ikxBAC" type="checkbox" value="1" onchange="eotpa_switch_user_settings()" name="emailotpauthn_enbladvncadmin" id="emailotpauthn_enbladvncadmin" <?php checked($eotpasettings["emailotpauthn_enbladvncadmin"],1); ?> /> <label for="emailotpauthn_enbladvncadmin"><?php esc_html_e("Enable The Advanced Admin","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this Advanced Admin option to access all advanced plugin controls.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td colspan="2" style="padding: 20px 0px 15px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Regulate","email-otp-authenticator"); ?><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></h3></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_generateotplog" id="emailotpauthn_generateotplog" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_generateotplog"],1); ?> /> <label for="emailotpauthn_generateotplog"><?php esc_html_e("Generate OTP Attempts Log","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to generate the OTP attempts detiail and create the log to review.","email-otp-authenticator"); ?><br/><?php $supporting_sentence = esc_html__("See the available Log. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("See the","email-otp-authenticator"); ?> <a href="admin.php?page=log-email-otp-authenticator" target="_blank" style="text-decoration:none;color:#990000;"><?php esc_html_e("available Log","email-otp-authenticator"); ?></a>.</td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding: 15px 10px 30px 20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_cleanaftrdays"><?php $supporting_sentence = esc_html__("Wipe in 2 days. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Wipe in","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $cleanaftrdays ); ?>" name="emailotpauthn_cleanaftrdays" id="emailotpauthn_cleanaftrdays" min="0" max="99"/> <?php esc_html_e("Days","email-otp-authenticator"); ?></pre></th><td width="60%" style="padding: 15px 10px 30px 10px;"><?php esc_html_e("The duration, in days. After this period, log details and scrap left by Guest Users in the incomplete process of OTP verification will be wiped out from the database. Put 0 to deactivate, max 99 days.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent layout"><td width="100%" colspan="2" style="padding:0px 0px 0px 0px;"><table class="paneltable">
								<tr valign="top">
									<td style="padding: 20px 0px 5px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Template","email-otp-authenticator"); ?></h3></td>
									<td style="padding: 20px 0px 5px 5px;"><a style="font-weight:bold;text-decoration:none;" href="admin.php?page=templates-email-otp-authenticator">Checkout Form Templates</a></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
								<td width="100%" style="position:relative;padding:0;" colspan="2"><table width="100%" border="0" style="table-layout:fixed;min-height:220px;">
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Headers","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview0" class="sampletxt" onclick="emailotpauthn_toggledsgnbox(0,'Headers')" data-eotpabgcolor="<?php echo esc_js( $headercolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $hedrxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $headercolor ); ?>" name="emailotpauthn_headercolor" id="emailotpauthn_headercolor" /><input type="hidden" value="<?php echo esc_js( $hedrxtstyle ); ?>" name="emailotpauthn_hedrxtstyle" id="emailotpauthn_hedrxtstyle" /></td><td width="16%" rowspan="4" style="padding:0px;">
									<table id="eotpadsgnbox" width="100%" style="background-color:#ccffff;table-layout:fixed;padding:0px;border:1px solid #00bbbb;border-collapse:collapse;display:none;">
									<tr valign="top">
									<td width="50%" style="position:relative;font-size:1.2em;font-weight:600;padding:5px;text-align:right;"><div id="eotpatitle" data-boxid="0">Headers</div></td><td width="50%" style="padding:5px;text-align:right;"><button style="color:#000;height:20px;background-color:#0dfde4;border-color:#0dfde4;line-height:0px;cursor:pointer;" onclick="emailotpauthn_toggledsgnbox(0,'',true);return false;"><?php esc_html_e("Reset","email-otp-authenticator"); ?></button></td>
									</tr>
									<tr valign="top">
									<td width="100%" class="font0cell" colspan="2"><?php esc_html_e("Family:","email-otp-authenticator"); ?> <div style="display:inline-block;width:100px;height:25px;position:relative;vertical-align:middle;"><input id="eotpafontFamily" style="position:absolute;z-index:2;max-width:100px;left:0px;top:0px;" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()" onfocus="javascript:{document.getElementById('listeotpaff').showPicker();}" onmousedown="javascript:{document.getElementById('listeotpaff').showPicker();}">
									<select id="listeotpaff" class="fontbox" style="position:absolute;z-index:1;max-width:100px;left:0px;top:0px;" onchange="javascript:{document.getElementById('eotpafontFamily').value=this.value;emailotpauthn_updatepreview();}">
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
									<td width="50%" class="font5cell"><?php esc_html_e("Size:","email-otp-authenticator"); ?><br><input id="eotpafontSize" type="number" min="0" max="99" value="14" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()"/></td><td width="50%" class="font5cell"><?php esc_html_e("Weight:","email-otp-authenticator"); ?><br><input id="eotpafontWeight" type="number" min="100" max="900" step="100" value="400" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()"/></td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font0cell"><?php esc_html_e("Ltr Gap:","email-otp-authenticator"); ?><br><input id="eotpafontltrgap" type="number" min="-5" max="5" step="0.1" value="0" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()"/></td><td width="50%" class="font0cell"><?php esc_html_e("Wrd Gap:","email-otp-authenticator"); ?><br><input id="eotpafontwrdgap" type="number" min="-5" max="5" step="0.1" value="0" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()"/></td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font5cell" ><?php esc_html_e("Text:","email-otp-authenticator"); ?><br><input type="color" value="#000000" id="eotpafontColor" onchange="emailotpauthn_updatepreview()" oninput="emailotpauthn_updatepreview()" /></td><td width="50%" class="font5cell"><?php esc_html_e("Back:","email-otp-authenticator"); ?><br><input type="color" value="#ffffff" id="eotpafontbgColor" onchange="emailotpauthn_updatepreview()" oninput="emailotpauthn_updatepreview()" /></td>
									</tr>
									<tr valign="top">
									<td width="50%" class="font0cell" style="padding-bottom:7px !important;"><?php esc_html_e("Opacity:","email-otp-authenticator"); ?><br><input id="eotpafontOpacity" type="number" min="0" max="100" step="1" value="100" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()"/></td><td width="50%" class="font0cell" style="padding-bottom:7px !important;"><?php esc_html_e("Opacity:","email-otp-authenticator"); ?><br><input id="eotpabackOpacity" type="number" min="00" max="100" step="1" value="100" class="fontbox" onchange="emailotpauthn_updatepreview()" onkeyup="emailotpauthn_updatepreview()"/></td>
									</tr>
									</table>
										</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the title bar background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Inputs","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview1" class="sampletxt" onclick="emailotpauthn_toggledsgnbox(1,'Inputs')" data-eotpabgcolor="<?php echo esc_js( $inptbxcolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $inptxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $inptbxcolor ); ?>" name="emailotpauthn_inptbxcolor" id="emailotpauthn_inptbxcolor" /><input type="hidden" value="<?php echo esc_js( $inptxtstyle ); ?>" name="emailotpauthn_inptxtstyle" id="emailotpauthn_inptxtstyle" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the input box background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Buttons","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview2" class="sampletxt" onclick="emailotpauthn_toggledsgnbox(2,'Buttons')" data-eotpabgcolor="<?php echo esc_js( $buttoncolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $butnxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $buttoncolor ); ?>" name="emailotpauthn_buttoncolor" id="emailotpauthn_buttoncolor" /><input type="hidden" value="<?php echo esc_js( $butnxtstyle ); ?>" name="emailotpauthn_butnxtstyle" id="emailotpauthn_butnxtstyle" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the button background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td width="9%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Body","email-otp-authenticator"); ?></td><td width="12%" class="smpltxttd"><div id="eotpapreview3" class="sampletxt" onclick="emailotpauthn_toggledsgnbox(3,'Body')" data-eotpabgcolor="<?php echo esc_js( $bodybgcolor ); ?>" data-eotpatxtstyl="<?php echo esc_js( $bodyxtstyle ); ?>"><?php esc_html_e("Sample Text","email-otp-authenticator"); ?></div><input type="hidden" value="<?php echo esc_js( $bodybgcolor ); ?>" name="emailotpauthn_bodybgcolor" id="emailotpauthn_bodybgcolor" /><input type="hidden" value="<?php echo esc_js( $bodyxtstyle ); ?>" name="emailotpauthn_bodyxtstyle" id="emailotpauthn_bodyxtstyle" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the body background color and font style of the authentication dialog box.","email-otp-authenticator"); ?></td>
									</tr>
								</table></td></tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Notice","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;&ensp;&ensp;<?php esc_html_e("Color:","email-otp-authenticator"); ?>&nbsp;<input name="emailotpauthn_frmnoticclr" id="emailotpauthn_frmnoticclr" type="color" value="<?php echo esc_js( $frmnoticclr ); ?>" style="block-size:25px;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;<?php esc_html_e("Size:","email-otp-authenticator"); ?>&nbsp;<input name="emailotpauthn_frmnoticsiz" id="emailotpauthn_frmnoticsiz" type="number" min="00" max="200" step="1" value="<?php echo esc_js( $frmnoticsiz ); ?>" class="fontbox" style="position:absolute;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;%</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the notice font color and size of the authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Put width 0 to hide them, and max 200 % compared to the body font size.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Border","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;&ensp;&ensp;<?php esc_html_e("Color:","email-otp-authenticator"); ?>&nbsp;<input name="emailotpauthn_frmbrdrcolr" id="emailotpauthn_frmbrdrcolr" type="color" value="<?php echo esc_js( $frmbrdrcolr ); ?>" style="block-size:25px;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;<?php esc_html_e("Width:","email-otp-authenticator"); ?>&nbsp;<input name="emailotpauthn_frmbrdrwdth" id="emailotpauthn_frmbrdrwdth" type="number" min="00" max="50" step="1" value="<?php echo esc_js( $frmbrdrwdth ); ?>" class="fontbox" style="position:absolute;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;px</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the form border color and width of the authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Put width 0 to remove the border, and max 50 px.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Backdrop","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;<?php esc_html_e("Color:","email-otp-authenticator"); ?>&nbsp;<input id="eotpapopbackcolor" type="color" value="" onchange="emailotpauthn_updatebgcolor()" onkeyup="emailotpauthn_updatebgcolor()" style="block-size:25px;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;&ensp;<?php esc_html_e("Opacity:","email-otp-authenticator"); ?>&nbsp;<input id="eotpapopbackOpacity" type="number" min="00" max="100" step="1" value="" class="fontbox" onchange="emailotpauthn_updatebgcolor()" onkeyup="emailotpauthn_updatebgcolor()" style="position:absolute;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;%<input type="hidden" value="<?php echo esc_js( $poppbgcolor ); ?>" name="emailotpauthn_poppbgcolor" id="emailotpauthn_poppbgcolor" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the back layer color and opacity of the popup authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<?php $popuphorzalign = emailotpauthn_get_horiz_align($popuphorzalign); ?>
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Popup","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;<?php esc_html_e("Align:","email-otp-authenticator"); ?>&nbsp;<select id="emailotpauthn_popuphorzalign" class="fontbox" style="padding-right: 27px !important;" onchange="emailotpauthn_popuphorzalignchange()"/><?php echo wp_kses( $popuphorzalign,array('option' => array('selected' => array(),'value' => array()))); ?></select>&nbsp;&nbsp;&nbsp;&ensp;&ensp;<?php esc_html_e("Margin:","email-otp-authenticator"); ?>&nbsp;<input id="emailotpauthn_popupboxmargin" type="number" min="00" max="100" step="1" value="<?php echo esc_js( $popupboxmargin ); ?>" class="fontbox" style="position:absolute;"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;%<input type="hidden" value="<?php echo esc_js( $poppbgcolor ); ?>" name="emailotpauthn_poppbgcolor" id="emailotpauthn_poppbgcolor" /></td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the alignment and margin from the edge for the popup authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("This setting will not apply on screens narrower than 500 pixels or on mobile devices.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Blur","email-otp-authenticator"); ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;<?php esc_html_e("Form:","email-otp-authenticator"); ?>&nbsp;<input type="number" class="fontbox" value="<?php echo esc_js( $poppboxblur ); ?>" name="emailotpauthn_poppboxblur" id="emailotpauthn_poppboxblur" min="0" max="100"/>%&nbsp;&nbsp;&nbsp;&nbsp;<?php esc_html_e("Backdrop:","email-otp-authenticator"); ?>&nbsp;<input type="number" class="fontbox" value="<?php echo esc_js( $popupbgblur ); ?>" name="emailotpauthn_popupbgblur" id="emailotpauthn_popupbgblur" min="0" max="100"/> %</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the blur effect to the box and backdrop colors of the popup authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Put 0 to disable, max 100 %. The blur feature is not supported in older browsers.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Img.Form","email-otp-authenticator"); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span onclick="eotpa_select_wpmedia(1)" style="text-decoration:none;"><input type="text" class="fontbox" value="<?php echo (empty($poppboximeg) ? "" : esc_url( $poppboximeg )); ?>" name="emailotpauthn_poppboximeg" id="emailotpauthn_poppboximeg" style="color:#990000;cursor:pointer;max-width:120px;direction:rtl;"/></span>&ensp;&ensp;&ensp;<?php esc_html_e("Opacity:","email-otp-authenticator"); ?>&nbsp;<input type="number" class="fontbox" value="<?php echo esc_js( $poppopcimeg ); ?>" name="emailotpauthn_poppopcimeg" id="emailotpauthn_poppopcimeg" min="0" max="100"/> %</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the background image of the form with opacity to the popup authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Set opacity 0 to disable. This opacity will degrade the form blur effect, if both applied together.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td width="40%" style="padding-left:17px;font-weight:600;margin:0px;font-family:inherit;color:#000000;"><?php esc_html_e("Img.Backdrop","email-otp-authenticator"); ?>&nbsp;<span onclick="eotpa_select_wpmedia(2)" style="text-decoration:none;"><input type="text" class="fontbox" value="<?php echo (empty($backdrpimeg) ? "" : esc_url( $backdrpimeg )); ?>" name="emailotpauthn_backdrpimeg" id="emailotpauthn_backdrpimeg" style="color:#990000;cursor:pointer;max-width:120px;direction:rtl;"/></span>&ensp;&ensp;&ensp;<?php esc_html_e("Opacity:","email-otp-authenticator"); ?>&nbsp;<input type="number" class="fontbox" value="<?php echo esc_js( $bkdrpopcimg ); ?>" name="emailotpauthn_bkdrpopcimg" id="emailotpauthn_bkdrpopcimg" min="0" max="100"/> %</td><td width="60%" style="padding-left:7px;"><?php esc_html_e("Set the background image of the backdrop with opacity on the popup authentication dialog box.","email-otp-authenticator"); ?><br><?php esc_html_e("Set opacity 0 to disable. This opacity will degrade the backdrop blur effect, if both applied together.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding: 20px 0px 5px 5px;"><h3 style="margin:0px;"><?php esc_html_e("Gesture","email-otp-authenticator"); ?></h3></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="iscornrstyl" <?php checked($iscornrstyl,1); ?> > <label for="iscornrstyl"><?php esc_html_e("Display Sharp Corners theme","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to display boxes and frames with sharp corner in authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="isshortbuttons" <?php checked($isshortbuttons,1); ?> > <label for="isshortbuttons"><?php esc_html_e("Display Short Width Buttons","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to display buttons with minimum width in the authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="swichtolgoutbtn" <?php checked($swichtolgoutbtn,1); ?> > <label for="swichtolgoutbtn"><?php esc_html_e("Allow Logout from the form","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to display the direct logout link on the 2FA or DSS authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="hideautofileml" <?php checked($hideautofileml,1); ?> > <label for="hideautofileml"><?php esc_html_e("Hide Autofill Email Checkbox","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to hide the 'Autofill my email' checkbox in the authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding-left:20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="hidescrollbars" <?php checked($hidescrollbars,1); ?> > <label for="hidescrollbars"><?php esc_html_e("Hide Page Scrollbars on Popup","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to hide the 'webpage scroll bars' on the authentication dialog box.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding: 20px 0px 30px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" id="isoneinputbox" <?php checked($isoneinputbox,1); ?> > <label for="isoneinputbox"><?php esc_html_e("Display single textbox for 6 digit OTP","email-otp-authenticator"); ?></label></div></th><td width="60%" style="padding: 15px 10px 30px 10px;"><?php esc_html_e("Enable this option to display single input box for 6 digit OTP in authentication dialog box.","email-otp-authenticator"); ?><br/><?php esc_html_e("Disable this option to display 6 separate input boxes for 6 digit OTP.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<th width="40%" style="padding: 20px 0px 0px 20px;"><?php esc_html_e("Form Notes & Messages:","email-otp-authenticator"); ?></th><td width="60%" style="padding: 15px 10px 0px 10px;"><?php esc_html_e("These texts and messages are used in OTP authentication dialog boxes or other user interfaces.","email-otp-authenticator"); ?><br><?php esc_html_e("Modify the PHRASES to your preferred language or sentence if needed.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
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
													<tr class="nmtr"><td class="nmtd nmtdf"><?php echo str_pad($nodx,2,"0",STR_PAD_LEFT); ?></td><td class="nmtd nmtds"><?php echo $formtexts[$nodx][0]; ?></td><td class="nmtd nmtdm"><?php echo $formtexts[$nodx][1]; ?></td><td class="nmtd nmtds nmecells" contenteditable  oninput="emailotpauthn_changenmbutton()"><?php echo $formtexts[$nodx][2]; ?></td></tr>
													<?php
												}
											}
										}
										?>
									</table>
									</td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings"><td width="100%" colspan="2" style="padding: 10px 40px 30px 20px;">
									<input type="hidden" value="<?php echo esc_js( $settingsdetls ); ?>" name="emailotpauthn_settingsdetls" id="emailotpauthn_settingsdetls" />
									<input type="hidden" value="<?php echo esc_js( $formnoticentxt ); ?>" name="emailotpauthn_formnoticentxt" id="emailotpauthn_formnoticentxt" />
									<input type="hidden" value="<?php echo esc_js( $isactvfrmmail ); ?>" name="emailotpauthn_isactvfrmmail" id="emailotpauthn_isactvfrmmail"/>
									<input type="hidden" value="<?php echo esc_html( $sendfromcmail ); ?>" name="emailotpauthn_sendfromcmail" id="emailotpauthn_sendfromcmail"/>

									<input type="hidden" value="<?php echo esc_html( $emailsubject ); ?>" name="emailotpauthn_email_subject" id="id_emailotpauthn_email_subject"/>
									<input type="hidden" value="<?php echo esc_html( $emailbody ); ?>" name="emailotpauthn_email_body" id="id_emailotpauthn_email_body"/>
									<input type="hidden" value="<?php echo esc_html( $blockedemails ); ?>" name="emailotpauthn_blockedemails" id="id_emailotpauthn_blockedemails"/>
									<input type="hidden" value="<?php echo esc_html( $allowedemails ); ?>" name="emailotpauthn_allowedemails" id="id_emailotpauthn_allowedemails"/>
									<input type="hidden" value="<?php echo esc_html( $blockedmailid ); ?>" name="emailotpauthn_blockedmailid" id="id_emailotpauthn_blockedmailid"/>
									<input type="hidden" value="<?php echo esc_html( $dfltextrnalcss ); ?>" name="emailotpauthn_dfltextrnalcss" id="id_emailotpauthn_dfltextrnalcss"/>
									<input type="hidden" value="<?php echo esc_html( $mdfdextrnalcss ); ?>" name="emailotpauthn_mdfdextrnalcss" id="id_emailotpauthn_mdfdextrnalcss"/>


									<?php /*<input type="hidden" value="<?php echo esc_html( $isdemofilplcd ); ?>" name="emailotpauthn_isdemofilplcd" id="emailotpauthn_isdemofilplcd"/>*/ ?>
									<input type="hidden" value="<?php echo esc_html( $otplogedpostid ); ?>" name="emailotpauthn_otplogedpostid" id="emailotpauthn_otplogedpostid"/>
									<input type="hidden" value="<?php echo esc_html( $cleanaftrtime ); ?>" name="emailotpauthn_cleanaftrtime" id="emailotpauthn_cleanaftrtime"/>
									<input type="hidden" name="emailotpauthnsettingssecurity" value="<?php echo esc_html( wp_create_nonce("emailotpauthn_update_settings_once_val") ); ?>">
									<input type="hidden" name="emailotpauthnzplussettingssecurity" value="">
									<input type="hidden" name="action" value="emailotpauthnsettings">
									<div id="nmbuttondiv" onclick="emailotpauthn_modifynoticentext()">Modify Notes & Messages</div>
								</td></tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent login"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_logination','logination_table')" name="emailotpauthn_logination" id="emailotpauthn_logination" <?php checked($eotpasettings["emailotpauthn_logination"],1); ?> /> <label for="emailotpauthn_logination"><?php esc_html_e("Shortcode Settings Panel","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("For Registered Users Only. Activate to allow users to login only with OTP.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="logination_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_redirectaftrlogin" id="emailotpauthn_redirectaftrlogin" <?php checked($eotpasettings["emailotpauthn_redirectaftrlogin"],1); ?> /> <label for="emailotpauthn_redirectaftrlogin"><?php esc_html_e("Redirect users after successful Log in.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect users to the URL defined below after successful log-in.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_redirect_url"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Login","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo (empty($redirecturl) ? "" : esc_url( $redirecturl )); ?>" name="emailotpauthn_redirect_url" id="emailotpauthn_redirect_url"  size="40"/></th><td width="60%"><?php esc_html_e("Define url to redirect after logged in with OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_allowloginlinks" id="emailotpauthn_allowloginlinks" <?php checked($eotpasettings["emailotpauthn_allowloginlinks"],1); ?> /> <label for="emailotpauthn_allowloginlinks"><?php esc_html_e("Enable Login Links","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Activate this option to enable login links with user email and redirect parameters.","email-otp-authenticator"); ?><br><?php esc_html_e("Users receive an automatic OTP and are redirected after verification using these links.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent register"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_rgstrauthnticn','rgstrauthnticn_table')" name="emailotpauthn_rgstrauthnticn" id="emailotpauthn_rgstrauthnticn" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_rgstrauthnticn"],1); ?> /> <label for="emailotpauthn_rgstrauthnticn"><?php esc_html_e("Shortcode Settings Panel","email-otp-authenticator"); ?></label><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("For Guest Users Only. Activate to allow guests to register, only with the email and OTP.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="rgstrauthnticn_table" width="100%">
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_regtrdusername" id="emailotpauthn_regtrdusername" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_regtrdusername"],1); ?> /> <label for="emailotpauthn_regtrdusername"><?php esc_html_e("Generate username based on the user email.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to generate username from the word available before '@' in user email.","email-otp-authenticator"); ?><br><?php esc_html_e("Disable this option to use the full email address as the username for new registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrdefltrole"><?php esc_html_e("Default Role","email-otp-authenticator"); ?></label> <select name="emailotpauthn_rgstrdefltrole" id="emailotpauthn_rgstrdefltrole"/><?php echo wp_kses( $rgstrdefltrole,array('option' => array('disabled' => array(),'selected' => array(),'value' => array()))); ?></select></th><td width="60%"><?php esc_html_e("Select the detault role when the user registered with this plugin. All existing roles are listed here except Administrator, Editor, Author, Contributor and Shop Manager.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrshowterms" id="emailotpauthn_rgstrshowterms" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_rgstrshowterms"],1); ?> /> <label for="emailotpauthn_rgstrshowterms"><?php esc_html_e("Show 'Agree to the terms of use' checkbox.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to show checkbox in the OTP popup to users to accept the terms of use before registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%"><label for="emailotpauthn_rgstrtermouurl"><?php printf( esc_html__("The URL %1\$s to connect the link with terms of use. %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><br/><input type="text" value="<?php echo (empty($rgstrtermouurl) ? "" : esc_url( $rgstrtermouurl )); ?>" name="emailotpauthn_rgstrtermouurl" id="emailotpauthn_rgstrtermouurl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the URL to add the link with the Terms of Use text in the OTP popup.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrthnlogdin" id="emailotpauthn_rgstrthnlogdin" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_rgstrthnlogdin"],1); ?> /> <label for="emailotpauthn_rgstrthnlogdin"><?php esc_html_e("Log in after successful Registration.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to login the users after successful registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_rgstrthnredrct" id="emailotpauthn_rgstrthnredrct" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_rgstrthnredrct"],1); ?> /> <label for="emailotpauthn_rgstrthnredrct"><?php esc_html_e("Redirect after successful Registration.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect users to the URL defined below after successful registration.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_rgstrredrcturl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Registration","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo (empty($regredirecturl) ? "" : esc_url( $regredirecturl )); ?>" name="emailotpauthn_rgstrredrcturl" id="emailotpauthn_rgstrredrcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define url to redirect after registration with OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent 2fandss"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_redirectfor2fa','2fandss_table')" name="emailotpauthn_redirectfor2fa" id="emailotpauthn_redirectfor2fa" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_redirectfor2fa"],1); ?> /> <label for="emailotpauthn_redirectfor2fa"><?php esc_html_e("Shortcode Settings Panel","email-otp-authenticator"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("For Loggedin Users Only. Activate the 2FA and Dynamic Session Shield.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-top:-20px;" id="2fandss_table" width="100%">
										<tr valign="top">
											<td colspan="2" style="padding-left:0;padding-top:40px;"><h3 style="margin:0px;"><?php esc_html_e("Two-Factor Authentication","email-otp-authenticator"); ?></h3></td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_2fa_on_login" id="emailotpauthn_2fa_on_login" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_2fa_on_login"],1); ?> /> <label for="emailotpauthn_2fa_on_login"><?php esc_html_e("Apply the 2FA to Login","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php printf( esc_html__("Enable this option to enforce 2FA after every %1\$slogin with password.%2\$s","email-otp-authenticator"),'<b>','</b>'); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_2fa_on_regtr" id="emailotpauthn_2fa_on_regtr" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_2fa_on_regtr"],1); ?> /> <label for="emailotpauthn_2fa_on_regtr"><?php esc_html_e("Apply the 2FA to Registration","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php printf( esc_html__("Enable this option to enforce 2FA on the %1\$sfirst login%2\$s of newly registered users.","email-otp-authenticator"),'<b>','</b>'); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_the2fatoadmins" id="emailotpauthn_the2fatoadmins" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_the2fatoadmins"],1); ?> /> <label for="emailotpauthn_the2fatoadmins"><?php esc_html_e("Apply the 2FA to Administrators","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to apply 2FA protection to the administrators as well.","email-otp-authenticator"); ?><br><b><?php esc_html_e("Beware :","email-otp-authenticator"); ?></b> <?php esc_html_e("By enabling this, website admins may be blocked outside the dashboard.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<td colspan="2" style="padding-left:0;padding-top:40px;"><h3 style="margin:0px;"><?php esc_html_e("Dynamic Session Shield","email-otp-authenticator"); ?></h3></td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_2fa_sessions"><?php esc_html_e("Session Timeout","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $sson_2fa_out ); ?>" name="emailotpauthn_2fa_sessions" id="emailotpauthn_2fa_sessions" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?></pre></th><td width="60%"><?php esc_html_e("After this period of inactivity, the session will be locked and 2FA will be enforced.","email-otp-authenticator"); ?><br><?php esc_html_e("Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_2fa_on_oldsn" id="emailotpauthn_2fa_on_oldsn" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_2fa_on_oldsn"],1); ?> /> <label for="emailotpauthn_2fa_on_oldsn"><?php esc_html_e("Lock the current user session","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Lock the current active session upon new browser access, suspicious behavior, or inactivity and enforce 2FA verification. Does not impact other active sessions.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_2fa_on_newsn" id="emailotpauthn_2fa_on_newsn" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_2fa_on_newsn"],1); ?> /> <label for="emailotpauthn_2fa_on_newsn"><?php esc_html_e("Lock the current user account","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Lock the current active session upon new device access, suspicious behavior, or inactivity and enforce 2FA verification. Log out all active devices on validation failure.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<td colspan="2" style="padding-left:0;padding-top:40px;"><h3 style="margin:0px;"><?php esc_html_e("Common Configurations","email-otp-authenticator"); ?></h3></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%" style="padding-left:20px;"><pre style="margin:0px;font-family:inherit;"><label for="emailotpauthn_2fa_time_out"><?php esc_html_e("OTP Form Timeout","email-otp-authenticator"); ?> </label>&#9;<input type="number" value="<?php echo esc_js( $time_2fa_out ); ?>" name="emailotpauthn_2fa_time_out" id="emailotpauthn_2fa_time_out" min="0" max="99"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?></pre></th><td width="60%"><?php esc_html_e("After this period, the OTP form will expire, and any submission will log the user out.","email-otp-authenticator"); ?><br><?php esc_html_e("Put 0 for lifetime, max 99 minutes.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><label for="emailotpauthn_redirect2faurl"><?php esc_html_e("Redirect URL for Verification","email-otp-authenticator"); ?></label><br/><input type="text" value="<?php echo (empty($redirect2faurl) ? "" : esc_url( $redirect2faurl )); ?>" name="emailotpauthn_redirect2faurl" id="emailotpauthn_redirect2faurl"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the page URL where the 2FA ShortCode is placed.","email-otp-authenticator"); ?><br><?php esc_html_e("If left blank, the users will be redirected to the default 2FA page.","email-otp-authenticator"); ?><br><?php esc_html_e("Refer to the INTEGRATION page for instructions on adding the 2FA shortcode.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top" class="eotpa_advance_user_settings">
											<th width="40%" style="padding: 15px 0px 15px 20px;"><label for="emailotpauthn_rdrct2faurlout"><?php esc_html_e("Redirect URL on Failure","email-otp-authenticator"); ?></label><br/><input type="text" value="<?php echo (empty($rdrct2faurlout) ? "" : esc_url( $rdrct2faurlout )); ?>" name="emailotpauthn_rdrct2faurlout" id="emailotpauthn_rdrct2faurlout"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the URL where users will be redirected when validation fails.","email-otp-authenticator"); ?><br><?php esc_html_e("If left blank, the users will be redirected to your home page.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent email"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_emailsettings','emailsettings_table')" name="emailotpauthn_emailsettings" id="emailotpauthn_emailsettings" <?php checked($eotpasettings["emailotpauthn_emailsettings"],1); ?> /> <label for="emailotpauthn_emailsettings"><?php esc_html_e("Email Settings Panel","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Activate this panel to edit and implement these email settings.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top"><td colspan="2"><table id="emailsettings_table" width="100%">
								<tr valign="top" class="eotpa_advance_user_settings">
									<td><table style="margin-left:20px;margin-tops:-20px;" width="100%">
										<tr valign="top">
											<th width="40%" style="padding-top:0px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" onchange="emailotpauthn_selectanyone(0)" value="1" name="emailotpauthn_isblockemails" id="emailotpauthn_isblockemails" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_isblockemails"],1); ?> > <label for="emailotpauthn_isblockemails"><?php esc_html_e("Block disposable email providers domain","email-otp-authenticator"); ?></label><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%" style="padding-top:0px;padding-bottom:0px;"><?php esc_html_e("Enable this option to block all disposable/temporary/unwanted email providers domains. Don't use it with 'Allow specific email providers' facility available below.","email-otp-authenticator"); ?><br><?php $supporting_sentence = esc_html__("This domains list may be helpful. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("This","email-otp-authenticator"); ?> <a href="<?php echo (empty($helphtml) ? "#" : esc_url( $helphtml )); ?>" target="_blank" style="text-decoration:none;"><?php esc_html_e("domains list","email-otp-authenticator"); ?></a> <?php esc_html_e("may be helpful.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_blockedemails"><?php esc_html_e("Domain List to block","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated domains","email-otp-authenticator"); ?>)</small></label><br/><textarea rows="3" cols="45" wrap="hard" onchange="emailotpauthn_place_hex_val(this)" id="emailotpauthn_blockedemails"/><?php echo (empty($blockedemails) ? "" : substr(esc_url( hex2bin($blockedemails) ),7)); ?></textarea></th><td width="60%"><?php esc_html_e("Define the email providers domains in this box,","email-otp-authenticator"); ?> <?php $supporting_sentence = esc_html__("separated with comma(,) including wildcards as ? * here, if required. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("separated with comma(,) including","email-otp-authenticator"); ?>  <b onclick="emailotpauthn_showhidewildcards()" style="color:blue;cursor:pointer;"><?php esc_html_e("wildcards","email-otp-authenticator"); ?></b> <?php esc_html_e("as","email-otp-authenticator"); ?> <b>? *</b> <?php esc_html_e("here, if required.","email-otp-authenticator"); ?> E.g.: <big>dmail.xyz,fake.iot,xxx??.com,rig*.org</big> <?php esc_html_e("etc.","email-otp-authenticator"); ?></td>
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
											<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" onchange="emailotpauthn_selectanyone(1)" value="1" name="emailotpauthn_isallowemails" id="emailotpauthn_isallowemails" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_isallowemails"],1); ?> > <label for="emailotpauthn_isallowemails"><?php esc_html_e("Allow only specific email providers domain","email-otp-authenticator"); ?></label><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;"><?php esc_html_e("Enable this option to allow only some vaid/specific/selected email providers domains. Don't use it with 'Block disposable email providers' facility available above.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_allowedemails"><?php esc_html_e("Domain List to allow","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated domains","email-otp-authenticator"); ?>)</small></label><br/><textarea rows="3" cols="45" wrap="hard" onchange="emailotpauthn_place_hex_val(this)" id="emailotpauthn_allowedemails"/><?php echo (empty($allowedemails) ? "" : substr(esc_url( hex2bin($allowedemails) ),7)); ?></textarea></th><td width="60%"><?php esc_html_e("Define the email providers domains in this box,","email-otp-authenticator"); ?> <?php esc_html_e("separated with comma(,) including","email-otp-authenticator"); ?> <b onclick="emailotpauthn_showhidewildcards()" style="color:blue;cursor:pointer;"><?php esc_html_e("wildcards","email-otp-authenticator"); ?></b> <?php esc_html_e("as","email-otp-authenticator"); ?> <b>? *</b> <?php esc_html_e("here, if required.","email-otp-authenticator"); ?> E.g.: <big>gmail.xyz,yahoo.org,bnm?.com,zimba*.in</big> <?php esc_html_e("etc.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isblockmailid" id="emailotpauthn_isblockmailid" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_isblockmailid"],1); ?> > <label for="emailotpauthn_isblockmailid"><?php esc_html_e("Block specific email addresses","email-otp-authenticator"); ?></label><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;"><?php esc_html_e("Enable this option to block any fake/malicious/unwanted email addresses from all activities through the features of this plugin.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_blockedmailid"><?php esc_html_e("Email List to block","email-otp-authenticator"); ?> <small><?php esc_html_e("(enter comma, separated emails)","email-otp-authenticator"); ?></small></label><br/><textarea rows="3" cols="45" wrap="hard" onchange="emailotpauthn_place_hex_val(this)" id="emailotpauthn_blockedmailid"/><?php echo (empty($blockedmailid) ? "" : substr(esc_url( hex2bin($blockedmailid) ),7)); ?></textarea></th><td width="60%"><?php esc_html_e("Define the email addresses in this box, separated with comma(,) including","email-otp-authenticator"); ?>  <b onclick="emailotpauthn_showhidewildcards()" style="color:blue;cursor:pointer;"><?php esc_html_e("wildcards","email-otp-authenticator"); ?></b> <?php esc_html_e("as","email-otp-authenticator"); ?> <b>? *</b> <?php esc_html_e("here, if required","email-otp-authenticator"); ?>. E.g.: <big>theidiot@zimba.in,fake*@dmail?.xyz</big> <?php esc_html_e("etc","email-otp-authenticator"); ?>.</td>
										</tr>
										<tr valign="top"><th colspan="2">
											<span style="color:maroon;"><?php esc_html_e("BEWARE","email-otp-authenticator"); ?>:</span> &nbsp;<?php esc_html_e("Use wildcards very carefully, as matching with them may block even legitimate domains and emails.","email-otp-authenticator"); ?><br>
											<span style="color:maroon;"><?php esc_html_e("NOTE","email-otp-authenticator"); ?>:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php esc_html_e("Email will be sent to blocked/rejected email addresses to avoid operational delays, but the OTP will not be verified.","email-otp-authenticator"); ?>
										</th>
										</tr>
									</table>
									</td>
								</tr>
								<tr valign="top" class="eotpa_advance_user_settings">
									<td colspan="2"><hr style="height:2px;border-width:0;color:#449988;background-color:#449988;margin-bottom:20px;">
									<div style="margin-left:20px;"><p style="margin-bottom:10px;"><b><?php esc_html_e("Before validating it","email-otp-authenticator"); ?> :</b> <?php $supporting_sentence = esc_html__("Setup your WordPress Email SMTP to send emails from this email id. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Setup your","email-otp-authenticator"); ?> <a href="https://www.google.com/search?q=how+to+setup+WordPress+email+SMTP" target="_blank" style="text-decoration:none;"><?php esc_html_e("WordPress Email SMTP","email-otp-authenticator"); ?></a> <?php esc_html_e("to send emails from this email id.","email-otp-authenticator"); ?></p><label for="emailotpauthn_sendfromemail"><strong><?php esc_html_e("Send From","email-otp-authenticator"); ?> : </strong></label><input type="text" value="<?php echo esc_html( $sendfromemail ); ?>" name="emailotpauthn_sendfromemail" id="emailotpauthn_sendfromemail" onkeyup="emailotpauthn_readytovalidate();" onchange="emailotpauthn_readytovalidate();" size="40"/> <strong id="isactvfrmmail" style="font-weight:bold;color:<?php echo ($isactvfrmmail ? "#22bb00" : "#FF0000"); ?>;" class="wp-exclude-emoji"><?php echo ($isactvfrmmail ? " &#10004; &nbsp;&nbsp;".esc_html__("Active","email-otp-authenticator") : " &#10008; &nbsp;&nbsp;".esc_html__("Inactive","email-otp-authenticator")); ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="button button-primary" id="activatefromemail" onclick="emailotpauthn_actvtfromemail();" style="background:#aa3300;border-color:#aa3300;letter-spacing:1px;font-weight:450;"><?php echo esc_html($isactvfrmmail ? esc_html__("inValidate","email-otp-authenticator") : esc_html__("Validate","email-otp-authenticator")); ?></button></div><hr style="height:2px;border-width:0;color:#449988;background-color:#449988;margin-top:25px;">
									</td>
								</tr>
								<tr valign="top">
									<td><table style="margin-left:20px;" width="100%">
										<tr valign="top"><th width="40%" style="padding-top:40px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_customization" id="emailotpauthn_customization" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_customization"],1); ?> /> <label for="emailotpauthn_customization"><?php esc_html_e("Customize Email to send OTP","email-otp-authenticator"); ?></label><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%" style="padding-top:40px;padding-bottom:0px;"><?php esc_html_e("Enable this option to customize the email to send OTP with these available email fields.","email-otp-authenticator"); ?><br><b><?php esc_html_e("Copy and Paste","email-otp-authenticator"); ?></b> <?php esc_html_e("these email fields in your custom email as required.","email-otp-authenticator"); ?></td></tr>
										<tr valign="top">
											<td>
												<table style="margin-left:20px;margin-tops:-20px;" width="100%">
													<tr valign="top">
														<th><label for="emailotpauthn_email_subject"><?php esc_html_e("Email Subject","email-otp-authenticator"); ?> </label><input type="text" value="<?php echo esc_html( hex2bin($emailsubject) ); ?>" onchange="emailotpauthn_place_hex_val(this)" id="emailotpauthn_email_subject"  size="40"/></th>
													</tr>
													<tr valign="top">
														<th><label for="emailotpauthn_email_body" style="vertical-align:top;"><?php esc_html_e("Email Body","email-otp-authenticator"); ?> </label><textarea rows="12" cols="45" onchange="emailotpauthn_place_hex_val(this)" id="emailotpauthn_email_body" wrap="off" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"/><?php echo esc_html( hex2bin($emailbody) ); ?></textarea></th>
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
								<?php echo $eotpa_general_user_settings; ?>
								</table></td></tr>
							</table></td></tr>
							<tr class="tabcontent approve"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_isformapproval','isformapproval_table')" name="emailotpauthn_isformapproval" id="emailotpauthn_isformapproval" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_isformapproval"],1); ?> /> <label for="emailotpauthn_isformapproval"><?php esc_html_e("Form Approval Panel","email-otp-authenticator"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("For All Types of Users. Activate to require OTP verification before form submission on selected pages.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="isformapproval_table" width="100%">
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_formaprovlurls"><?php esc_html_e("URL List to Protect Forms","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated URLs","email-otp-authenticator"); ?>)</small></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_formaprovlurls" id="emailotpauthn_formaprovlurls"/><?php echo (empty($formaprovlurls) ? "" : esc_url( $formaprovlurls )); ?></textarea></th><td width="60%"><?php esc_html_e("Enter the comma(,) separated URLs whose forms require OTP verification before submission.","email-otp-authenticator"); ?><br><?php printf( esc_html__("Add suffix %1\$s|xin%2\$s or %1\$s|xout%2\$s to exclude logged-in or logged-out/guest users for each URL.","email-otp-authenticator"),"<b>","</b>"); ?><br><?php esc_html_e("The part of URL as https://, http://, www. and URL parameters will be ignored here.","email-otp-authenticator"); ?><br><?php printf( esc_html__("You can use %1\$s wildcards %2\$s (see email tab) as %1\$s ? * %2\$s here.","email-otp-authenticator"),"<b>","</b>"); ?> E.g.: domain.com/xyz??/,domain.com/*|xin <?php esc_html_e("etc.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_isaplyfatoadmn" id="emailotpauthn_isaplyfatoadmn" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_isaplyfatoadmn"],1); ?> /> <label for="emailotpauthn_isaplyfatoadmn"><?php esc_html_e("Apply to Administrators","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to apply Form Approval to administrators as well.","email-otp-authenticator"); ?><br><b><?php esc_html_e("Beware :","email-otp-authenticator"); ?></b> <?php esc_html_e("Enabling this option may prevent website admins from submitting forms.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_frmaprvrjcturl"><?php printf( esc_html__("URL to Divert %1\$s after Expiry %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><br/><input type="text" value="<?php echo (empty($frmaprvrjcturl) ? "" : esc_url( $frmaprvrjcturl )); ?>" name="emailotpauthn_frmaprvrjcturl" id="emailotpauthn_frmaprvrjcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the URL to redirect users when the form approval expires on a non-AJAX form.","email-otp-authenticator"); ?><br><?php esc_html_e("Leave blank to display the error message instead. Don't put any of the above Locked URLs here.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_faheadersubmit"><?php esc_html_e("Email PopUp Box Title","email-otp-authenticator"); ?></label><br/><input type="text" value="<?php echo (empty($faheadersubmit) ? "" : esc_html( $faheadersubmit )); ?>" name="emailotpauthn_faheadersubmit" id="emailotpauthn_faheadersubmit"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the title for the email pop-up form.","email-otp-authenticator"); ?><br><?php esc_html_e("Max: 30 characters. Leave blank for default: 'OTP Verification'.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_fabuttonsubmit"><?php esc_html_e("Email PopUp Button Text","email-otp-authenticator"); ?></label><br/><input type="text" value="<?php echo (empty($fabuttonsubmit) ? "" : esc_html( $fabuttonsubmit )); ?>" name="emailotpauthn_fabuttonsubmit" id="emailotpauthn_fabuttonsubmit"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the button caption for the email pop-up form.","email-otp-authenticator"); ?><br><?php esc_html_e("Max: 15 characters. Leave blank for default: 'Send OTP'.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_faheaderverify"><?php esc_html_e("OTP PopUp Box Title","email-otp-authenticator"); ?></label><br/><input type="text" value="<?php echo (empty($faheaderverify) ? "" : esc_html( $faheaderverify )); ?>" name="emailotpauthn_faheaderverify" id="emailotpauthn_faheaderverify"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the title for the OTP pop-up form.","email-otp-authenticator"); ?><br><?php esc_html_e("Max: 30 characters. Leave blank for default: 'OTP Verification'.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_fabuttonverify"><?php esc_html_e("OTP PopUp Button Text","email-otp-authenticator"); ?></label><br/><input type="text" value="<?php echo (empty($fabuttonverify) ? "" : esc_html( $fabuttonverify )); ?>" name="emailotpauthn_fabuttonverify" id="emailotpauthn_fabuttonverify"  size="40"/></th><td width="60%"><?php esc_html_e("Enter the button caption for the OTP pop-up form.","email-otp-authenticator"); ?><br><?php esc_html_e("Max: 15 characters. Leave blank for default: 'Verify OTP'.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<td colspan="2"><hr style="height:2px;border-width:0;color:#449988;background-color:#449988;margin-bottom:20px;margin-right:10px;">
											<div style="margin-left:20px;margin-right:20px;"><div style="margin-bottom:10px; text-align:justify; line-height: 1.5;">
												<p style="margin-bottom: 5px;">
													<b><?php esc_html_e("⚠️ Caution:", "email-otp-authenticator"); ?></b>
												</p>
												<ul style="margin: 0; padding-left: 20px; list-style-type: disc;">
													<li><b><?php esc_html_e("Logged-in users:", "email-otp-authenticator"); ?></b> <?php esc_html_e("Profile emails are locked.", "email-otp-authenticator"); ?></li>
													<li><b><?php esc_html_e("Logged-out users:", "email-otp-authenticator"); ?></b> <?php esc_html_e("Emails are unlocked, but the first valid guest form email (if available) will auto-fill and submit.", "email-otp-authenticator"); ?></li>
													<li><b><?php esc_html_e("Security Note:", "email-otp-authenticator"); ?></b> <?php printf(esc_html__("Advanced tampering may alter the email in the guest OTP form. To ensure secure authentication, please use %1\$sthe 2FA feature%2\$s of this plugin.","email-otp-authenticator"),"<b>","</b>");?></li>
												</ul>
											</div></div>
											</td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent verify"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_authentication','authentication_table')" name="emailotpauthn_authentication" id="emailotpauthn_authentication" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_authentication"],1); ?> /> <label for="emailotpauthn_authentication"><?php esc_html_e("Shortcode Settings Panel","email-otp-authenticator"); ?></label><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("For Registered Users Only. Activate to verify users to access any permissible data even without login.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="authentication_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_askuseremail" id="emailotpauthn_askuseremail" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_askuseremail"],1); ?> /> <label for="emailotpauthn_askuseremail"><?php esc_html_e("Ask users to re-enter their email ID.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to ask logged in users to enter their email ID to verify. Disable this option to auto-fill logged in user email ID that are unable to be viewed or edited.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_wrongotplogout" id="emailotpauthn_wrongotplogout" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_wrongotplogout"],1); ?> /> <label for="emailotpauthn_wrongotplogout"><?php esc_html_e("Log out the user with wrong OTP.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to log out and redirect the logged in users to the URL defined below after the number of incorrect OTP attempts is exceeded.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_redirect_out"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Logout","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo (empty($redirectout) ? "" : esc_url( $redirectout )); ?>" name="emailotpauthn_redirect_out" id="emailotpauthn_redirect_out"  size="40"/></th><td width="60%"><?php esc_html_e("Define url to redirect after logged out when wrong OTP attempts exceeded.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_mmbrvrfynrdrct" id="emailotpauthn_mmbrvrfynrdrct" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_mmbrvrfynrdrct"],1); ?> /> <label for="emailotpauthn_mmbrvrfynrdrct"><?php esc_html_e("Redirect users after verification","email-otp-authenticator"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect the users to the URL defined below after successful OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrvrfrdcturl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Verification","email-otp-authenticator"); ?></small></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?><br/><input type="text" value="<?php echo (empty($mmbrvrfrdcturl) ? "" : esc_url( $mmbrvrfrdcturl )); ?>" name="emailotpauthn_mmbrvrfrdcturl" id="emailotpauthn_mmbrvrfrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the URL to redirect users after successful OTP verification.","email-otp-authenticator"); ?> <b><?php esc_html_e("Home page can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_mmbristokenkey" id="emailotpauthn_mmbristokenkey" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_mmbristokenkey"],1); ?> /> <label for="emailotpauthn_mmbristokenkey"><?php esc_html_e("Lock the redirected URL with token key","email-otp-authenticator"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("Enable this option to add a token key to the above redirected URL to identify the members on your page and Lock the page for non-registered or non-verified users.","email-otp-authenticator"); ?> <b><?php esc_html_e("Admin can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrofrdcturls"><?php esc_html_e("URL List to Lock","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated URLs","email-otp-authenticator"); ?>)</small><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_mmbrofrdcturls" id="emailotpauthn_mmbrofrdcturls"/><?php echo (empty($mmbrofrdcturls) ? "" : esc_url( $mmbrofrdcturls )); ?></textarea></th><td width="60%"><?php esc_html_e("Define the comma(,) separated URLs here to Lock the pages with the above redirected URL.","email-otp-authenticator"); ?><br><?php esc_html_e("The valid token key will be included in the COOKIES for these locked URLs on your pages.","email-otp-authenticator"); ?><br><?php esc_html_e("The part of URL as https://, http://, www. and URL parameters will be ignored here.","email-otp-authenticator"); ?><br><?php printf( esc_html__("You can use %1\$s wildcards %2\$s (see email tab) as %1\$s ? * %2\$s here.","email-otp-authenticator"),"<b>","</b>"); ?> E.g.: domain.com/xyz??/,domain.com/* <?php esc_html_e("etc.","email-otp-authenticator"); ?><br/><?php esc_html_e("The text 'Login' cannot be filtered by wildcards.","email-otp-authenticator"); ?> <i><?php esc_html_e("Use Approvals support code for other customization.","email-otp-authenticator"); ?></i></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_tokenvlidfrmbr"><?php $supporting_sentence = esc_html__("Valid for 5 minutes. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Valid for","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $tokenvlidfrmbr ); ?>" name="emailotpauthn_tokenvlidfrmbr" id="emailotpauthn_tokenvlidfrmbr" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this period, the token key will be expired and the URL/page can not be re-visited or reload with the same token key. Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_excldlogdinmbr" id="emailotpauthn_excldlogdinmbr" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_excldlogdinmbr"],1); ?> /> <label for="emailotpauthn_excldlogdinmbr"><?php esc_html_e("Exclude the Logged in users.","email-otp-authenticator"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("Enable this option to unlock the Locked URLs/pages for Logged in users.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_mmbrrjtrdcturl"><?php printf( esc_html__("URL to divert %1\$s the members with invalid token key %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?><br/><input type="text" value="<?php echo (empty($mmbrrjtrdcturl) ? "" : esc_url( $mmbrrjtrdcturl )); ?>" name="emailotpauthn_mmbrrjtrdcturl" id="emailotpauthn_mmbrrjtrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the url to divert the users visited the above redirected URL with invalid token key.","email-otp-authenticator"); ?><br><?php esc_html_e("Leave blank to divert to the home page. Don't put any of the above Locked URLs here.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent vguest"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable">
								<tr valign="top">
									<th width="40%" ><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_setupelmns('emailotpauthn_guestauthnticn','guestauthnticn_table')" name="emailotpauthn_guestauthnticn" id="emailotpauthn_guestauthnticn" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_guestauthnticn"],1); ?> /> <label for="emailotpauthn_guestauthnticn"><?php esc_html_e("Shortcode Settings Panel","email-otp-authenticator"); ?></label><?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></div></th><td width="60%"><?php esc_html_e("For Guest Users Only. Activate to verify users to access any permissible data without registration.","email-otp-authenticator"); ?></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><table style="margin-left:20px;margin-tops:-40px;" id="guestauthnticn_table" width="100%">
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gustvrfynrdrct" id="emailotpauthn_gustvrfynrdrct" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_gustvrfynrdrct"],1); ?> /> <label for="emailotpauthn_gustvrfynrdrct"><?php esc_html_e("Redirect guests after verification","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to redirect guest users to the URL defined below after successful OTP verification.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustvrfrdcturl"><?php esc_html_e("Redirect URL","email-otp-authenticator"); ?> <small><?php esc_html_e("After Verification","email-otp-authenticator"); ?></small></label><br/><input type="text" value="<?php echo (empty($gustvrfrdcturl) ? "" : esc_url( $gustvrfrdcturl )); ?>" name="emailotpauthn_gustvrfrdcturl" id="emailotpauthn_gustvrfrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the URL to redirect guests after successful OTP verification.","email-otp-authenticator"); ?> <b><?php esc_html_e("Home page can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gustistokenkey" id="emailotpauthn_gustistokenkey" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_gustistokenkey"],1); ?> /> <label for="emailotpauthn_gustistokenkey"><?php esc_html_e("Lock the redirected URL with token key","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to add a token key to the above redirected URL to identify the guest users on your page and Lock the page for registered or non-verified users.","email-otp-authenticator"); ?> <b><?php esc_html_e("Admin can not be Locked.","email-otp-authenticator"); ?></b></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustofrdcturls"><?php esc_html_e("URL List to Lock","email-otp-authenticator"); ?> <small>(<?php esc_html_e("enter comma, separated URLs","email-otp-authenticator"); ?>)</small></label><br/><textarea rows="4" cols="45" wrap="hard" name="emailotpauthn_gustofrdcturls" id="emailotpauthn_gustofrdcturls"/><?php echo (empty($gustofrdcturls) ? "" : esc_url( $gustofrdcturls )); ?></textarea></th><td width="60%"><?php esc_html_e("Define the comma(,) separated URLs here to Lock the pages with the above redirected URL.","email-otp-authenticator"); ?><br><?php esc_html_e("The valid token key will be included in the COOKIES for these locked URLs on your pages.","email-otp-authenticator"); ?><br><?php esc_html_e("The part of URL as https://, http://, www. and URL parameters will be ignored here.","email-otp-authenticator"); ?><br><?php printf( esc_html__("You can use %1\$s wildcards %2\$s (see email tab) as %1\$s ? * %2\$s here.","email-otp-authenticator"),"<b>","</b>"); ?> E.g.: domain.com/xyz??/,domain.com/* <?php esc_html_e("etc.","email-otp-authenticator"); ?><br/><?php esc_html_e("The text 'Login' cannot be filtered by wildcards.","email-otp-authenticator"); ?><i><?php esc_html_e("Use Approvals support code for other customization.","email-otp-authenticator"); ?></i></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_tokenvlidfrgst"><?php esc_html_e("Valid for","email-otp-authenticator"); ?> </label>&#9;&#9;<input type="number" value="<?php echo esc_js( $tokenvlidfrgst ); ?>" name="emailotpauthn_tokenvlidfrgst" id="emailotpauthn_tokenvlidfrgst" min="0" max="1440"/> <?php esc_html_e("Minutes","email-otp-authenticator"); ?></th><td width="60%"><?php esc_html_e("The amount of time, in minutes. After this period, the token key will be expired and the URL/page can not be re-visited or reload with the same token key. Put 0 for lifetime, max 1440 minutes.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_excldlogdinusr" id="emailotpauthn_excldlogdinusr" <?php checked(( ! $isEnterpriseCopy ) ? 0 : $eotpasettings["emailotpauthn_excldlogdinusr"],1); ?> /> <label for="emailotpauthn_excldlogdinusr"><?php esc_html_e("Exclude the Logged in users.","email-otp-authenticator"); ?></label></div></th><td width="60%"><?php esc_html_e("Enable this option to unlock the Locked URLs/pages for Logged in users.","email-otp-authenticator"); ?></td>
										</tr>
										<tr valign="top">
											<th width="40%"><label for="emailotpauthn_gustrjtrdcturl"><?php printf( esc_html__("URL to divert %1\$s the visitors with invalid token key %2\$s","email-otp-authenticator"),"<small>","</small>"); ?></label><br/><input type="text" value="<?php echo (empty($gustrjtrdcturl) ? "" : esc_url( $gustrjtrdcturl )); ?>" name="emailotpauthn_gustrjtrdcturl" id="emailotpauthn_gustrjtrdcturl"  size="40"/></th><td width="60%"><?php esc_html_e("Define the url to divert the users visited the above redirected URL with invalid token key.","email-otp-authenticator"); ?><br><?php esc_html_e("Leave blank to divert to the home page. Don't put any of the above Locked URLs here.","email-otp-authenticator"); ?></td>
										</tr>
									</table></td>
								</tr>
								<tr valign="top" class="eotpa_general_user_settings"><td colspan="2"><table style="width:100%"><?php echo $eotpa_general_user_settings; ?></table></td></tr>
							</table></td></tr>
							<tr class="tabcontent integration"><td width="100%" colspan="2" style="padding:0px 0px 0px 0;color:black;"><table class="paneltable">
							<tr valign="top">
								<td colspan="2">
								<article onclick="emailotpauthn_toggleoptiontbl(1);"><details><summary><?php esc_html_e("Primary Options","email-otp-authenticator"); ?> :</summary></details></article>
								</td>
							</tr>
							<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="prmryoption_table">
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><h3 style="display:inline;"><?php esc_html_e("Create Menu","email-otp-authenticator"); ?></h3><a href="https://eotpa.cs7.in/videos/#menus" target="_blank" style="display:inline;margin-left:50px;color:#000999;text-decoration:none;">&#9654; <?php esc_html_e("Video Tutorial","email-otp-authenticator"); ?></a><ol><li><?php esc_html_e("Go to","email-otp-authenticator"); ?> <b>Appearance -> Menus</b></li><li><?php printf( esc_html__("Click on %1\$s Custom Links %2\$s","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Put # in %1\$s URL %2\$s and any title in %1\$s Link Text %2\$s","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Click on %1\$s Add to Menu %2\$s","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Open the %1\$s Screen Option %2\$s available at the top","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Tickout the %1\$s CSS Classes %2\$s option","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Put the %1\$s emailotpauthn-popup %2\$s in your menu %1\$s CSS Classes %2\$s textbox","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Click on %1\$s Save Menu %2\$s button, and DONE.","email-otp-authenticator"),"<b>","</b>"); ?></li></ol></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><h3><?php esc_html_e("HTMLcode","email-otp-authenticator"); ?></h3><p><strong>emailotpauthn-popup</strong> <?php esc_html_e("using this class you can add OTP Authenticator popup on your website","email-otp-authenticator"); ?></p><br><?php esc_html_e("Exmaple","email-otp-authenticator"); ?>:<code>&lt;div class="emailotpauthn-popup"&gt;&lt;a href="javascript:"&gt;Login&lt;/a&gt;&lt;/div&gt;</code></td>
								</tr>
								<tr valign="top">
									<td colspan="2"><h3 style="display:inline;"><?php esc_html_e("Shortcode","email-otp-authenticator"); ?></h3><a href="https://eotpa.cs7.in/videos/#shortcode" target="_blank" style="display:inline;margin-left:50px;color:#000999;text-decoration:none;">&#9654; <?php esc_html_e("Video Tutorial","email-otp-authenticator"); ?></a><br><br><strong>&#x5b;email_otp_authn &nbsp;&nbsp;title="<?php esc_html_e("Login with OTP","email-otp-authenticator"); ?>"&#x5d;</strong><p><?php esc_html_e("Use this shortcode at anywhare required to display the popup link in your WordPress.","email-otp-authenticator"); ?></p><br>
									<strong><?php esc_html_e("Use these attributes in the ShortCode:","email-otp-authenticator"); ?>:</strong>
									<ol>
									<li><strong>title</strong> : <?php esc_html_e("Use it to define the email pop-up link text. Max: 250 Characters. Default : 'Authenticate with OTP'","email-otp-authenticator"); ?></li>
									<li><strong>type</strong> : <?php esc_html_e("Use it to define the form appearance. Values : 'inline', 'popup' or 'autopopup'. Default : 'popup'.","email-otp-authenticator"); ?></li>
									</ol>
									</td>
								</tr>
							</table></td></tr>
							<tr valign="top">
								<td colspan="2" style="padding-top:0px;"><hr style="height:2px;border-width:0;background-color:#005555;margin-bottom:0px;"></td>
							</tr>
							<tr valign="top">
								<td colspan="2" style="padding-top:0px;">
								<article onclick="emailotpauthn_toggleoptiontbl(2);"><details><summary><?php esc_html_e("Advance Options","email-otp-authenticator"); ?> : <?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></summary></details></article>
								</td>
							</tr>
							<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="advncoption_table">
							<tr valign="top">
								<td colspan="2" style="padding-top:0px;"><h3 style="display:inline;"><?php esc_html_e("Create Menu","email-otp-authenticator"); ?></h3><a href="https://eotpa.cs7.in/videos/#menus" target="_blank" style="display:inline;margin-left:50px;color:#000999;text-decoration:none;">&#9654; <?php esc_html_e("Video Tutorial","email-otp-authenticator"); ?></a><ol><li><?php esc_html_e("Follow the above steps to create menu","email-otp-authenticator"); ?></li><li><?php printf( esc_html__("Open the %1\$s Screen Option %2\$s available at the top","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Tickout the %1\$s Data Attributes %2\$s option","email-otp-authenticator"),"<b>","</b>"); ?></li><li><?php printf( esc_html__("Put the required attributes in your menu %1\$s textbox (with %2\$s data- %3\$s prefix and format as described there) %4\$s","email-otp-authenticator"),"<small>","<b>","</b>","</small>"); ?></li><li><?php printf( esc_html__("Click on %1\$s Save Menu %2\$s button, and DONE.","email-otp-authenticator"),"<b>","</b>"); ?></li></ol></td>
							</tr>
							<tr valign="top">
								<td colspan="2"><h3><?php esc_html_e("HTMLcode","email-otp-authenticator"); ?></h3><p><strong>emailotpauthn-popup</strong> <?php esc_html_e("using this class you can add OTP Authenticator popup on your website","email-otp-authenticator"); ?></p><br><?php esc_html_e("Exmaple","email-otp-authenticator"); ?>:<br><code>&lt;div class="emailotpauthn-popup" data-emerge_action="combine" data-header_submit="<?php esc_html_e("Login / Register","email-otp-authenticator"); ?>"&gt;<br>&nbsp;&nbsp;&nbsp;&nbsp;&lt;a href="javascript:"&gt;<?php esc_html_e("Authenticate with OTP","email-otp-authenticator"); ?>&lt;/a&gt;<br>&lt;/div&gt;</code></td>
							</tr>
							<tr valign="top">
								<td colspan="2"><h3 style="display:inline;"><?php esc_html_e("Shortcode","email-otp-authenticator"); ?></h3><a href="https://eotpa.cs7.in/videos/#shortcode" target="_blank" style="display:inline;margin-left:50px;color:#000999;text-decoration:none;">&#9654; <?php esc_html_e("Video Tutorial","email-otp-authenticator"); ?></a><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the link for popup :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;&#x5b;email_otp_authn&nbsp;&nbsp;title="<?php esc_html_e("Any text to display the link","email-otp-authenticator"); ?>"&#x5d;<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the auto-popup on page load:","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;&#x5b;email_otp_authn&nbsp;&nbsp;type="autopopup"&#x5d;<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the inline form :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;&#x5b;email_otp_authn&nbsp;&nbsp;type="inline"&#x5d;<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the popup for 2FA :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;&#x5b;email_otp_authn&nbsp;&nbsp;button_submit="2fa"&#x5d;<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("To display the inline form for 2FA :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;&#x5b;email_otp_authn&nbsp;&nbsp;button_submit="2fa"&nbsp;&nbsp;type="inline"&#x5d;<br><br><br><strong>&#8667;&nbsp;<?php esc_html_e("Sample for using the attributes with custom values :","email-otp-authenticator"); ?></strong><br>&nbsp;&nbsp;&nbsp;&nbsp;&#x5b;email_otp_authn &nbsp;&nbsp;title="<?php esc_html_e("Authenticate with OTP","email-otp-authenticator"); ?>"&nbsp;&nbsp;emerge_action="combine"&nbsp;&nbsp;header_submit="<?php esc_html_e("Login/Register","email-otp-authenticator"); ?>"&nbsp;&nbsp;button_submit="<?php esc_html_e("Send The OTP","email-otp-authenticator"); ?>"&#x5d;</td>
							</tr>
							<tr valign="top">
								<td colspan="2">
								<h3>Instructions</h3><strong>&#8667;&nbsp;<?php esc_html_e("These 6 actions are available to execute","email-otp-authenticator"); ?>:</strong>
								<ol>
								<li><strong>login</strong>			:	<?php esc_html_e("Use this action to login the registered users (members).","email-otp-authenticator"); ?></li>
								<li><strong>register</strong>		:	<?php esc_html_e("Use this action to register the guest users (guests).","email-otp-authenticator"); ?></li>
								<li><strong>combine</strong>		:	<?php esc_html_e("Use this action to login the members and register the guests.","email-otp-authenticator"); ?></li>
								<li><strong>approve_user</strong>	:	<?php esc_html_e("Use this action to approve members even without logging in.","email-otp-authenticator"); ?></li>
								<li><strong>approve_guest</strong>	:	<?php esc_html_e("Use this action to approve guests without registration.","email-otp-authenticator"); ?></li>
								<li><strong>approve_all</strong>		:	<?php esc_html_e("Use this action to approve both guests and members without login or registration.","email-otp-authenticator"); ?></li>
								</ol><br>
								<strong>&#8667;&nbsp;<?php esc_html_e("These 2 attributes are available for effects","email-otp-authenticator"); ?>:</strong>
								<ol>
								<li><strong>title</strong> : <?php esc_html_e("Use it to define the email pop-up link text (without html tags). Max: 250 Characters. Default : 'Authenticate with OTP'","email-otp-authenticator"); ?></li>
								<li><strong>type</strong> : <?php esc_html_e("Use it to define form appearance. Values : 'inline', 'popup' or 'autopopup'. Default : 'autopopup' for 2FA, 'popup' otherwise.","email-otp-authenticator"); ?></li>
								</ol><br>
								<strong>&#8667;&nbsp;<?php esc_html_e("These 6 data-attributes are available to customize the form","email-otp-authenticator"); ?>:</strong> ( <?php esc_html_e("use 'data-' prefix in HTMLcode & Menus","email-otp-authenticator"); ?> )
								<ol>
								<li><strong>emerge_action</strong> : <?php esc_html_e("Use it to define Email OTP Action as described above. Default : 'login' [for logged out users] and 'verify_user' [for logged in users]","email-otp-authenticator"); ?></li>
								<li><strong>header_submit</strong> : <?php esc_html_e("Use it to define the email pop-up box title. Max: 30 Characters, Default : 'OTP Verification'.","email-otp-authenticator"); ?></li>
								<li><strong>header_verify</strong> : <?php esc_html_e("Use it to define the OTP pop-up box title. Max: 30 Characters, Default : 'OTP Verification'.","email-otp-authenticator"); ?></li>
								<li><strong>button_submit</strong> : <?php esc_html_e("Use it to define the email pop-up box button caption. Max: 15 Characters, Default : 'Send OTP'.","email-otp-authenticator"); ?></li>
								<li><strong>button_verify</strong> : <?php esc_html_e("Use it to define the OTP pop-up box button caption. Max: 15 Characters, Default : 'Verify OTP'.","email-otp-authenticator"); ?></li>
								<li><strong>button_xclose</strong> : <?php esc_html_e("Use it to show or hide the OTP pop-up close button. Values : 'show' or 'hide'. Default : 'show'.","email-otp-authenticator"); ?></li>
								</ol>
								&nbsp;&nbsp;&nbsp;&nbsp;<b><?php esc_html_e("NOTE :","email-otp-authenticator"); ?></b><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php printf( esc_html__("The primary %1\$s emerge_action %2\$s attribute is required to process any other attributes.","email-otp-authenticator"),"<b>","</b>"); ?><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php esc_html_e("Insert the 2FA shortcode on any page or in the same login or registration page as per convenience.","email-otp-authenticator"); ?><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The default value of <code>title</code> is <code>""</code>, and <code>button_xclose</code> is <code>"hide"</code> for both the auto-popup and the 2FA popup.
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
								<td colspan="2" style="padding-top:0px;"><hr style="height:2px;border-width:0;background-color:#005555;margin-bottom:0px;"></td>
							</tr>
							<tr valign="top">
								<td colspan="2" style="padding-top:0px;">
								<article onclick="emailotpauthn_toggleoptiontbl(3);"><details><summary><?php esc_html_e("Exalter Options","email-otp-authenticator"); ?> :</summary></details></article>
								</td>
							</tr>
							<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="upgrdoption_table">
							<tr valign="top" class="eotpa_advance_user_settings">
								<td colspan="2" style="padding-top:20px;">
								<label for="emailotpauthn_licensekey"><strong><?php esc_html_e("Plugin Settings","email-otp-authenticator"); ?> :</strong></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="hidden" id="emailotpauthn_importfilecontent" value=""><input type="file" id="emailotpauthn_importsettings" accept=".txt" onchange="emailotpauthn_handleFileSelection(this)"> <button  class="button button-primary" style="background:#aa3300;border-color:#aa3300;letter-spacing:1px;" id="emailotpauthn_uploadBtn" onclick="emailotpauthn_protectallsettings(true);return false;"><?php esc_html_e("Import with Care","email-otp-authenticator"); ?></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;<button class="button button-primary" style="background:#228822;border-color:#228822;letter-spacing:1px;" id="emailotpauthn_downloadBtn" onclick="emailotpauthn_protectallsettings(false);return false;"><?php esc_html_e("Export to Preserve","email-otp-authenticator"); ?></button>
								</td>
							</tr>
							<tr valign="top">
								<td colspan="2" style="padding-top:30px;padding-bottom:20px;">
								<label for="emailotpauthn_licensekey"><strong><?php esc_html_e("License Key","email-otp-authenticator"); ?> :</strong></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&ensp;&ensp;&ensp;&ensp;<input type="text" value="<?php echo esc_html( $licensekey ); ?>" name="emailotpauthn_licensekey" id="emailotpauthn_licensekey"  size="40"/> <?php echo '<strong style="color:'.  esc_html( $lkeycolor ) . ';" class="wp-exclude-emoji"> &#10004; &nbsp;&nbsp;&nbsp;'.  esc_html( $lkeycopy ) . ' ' . esc_html__("Version:","email-otp-authenticator") . ' ' . esc_html(EMAILOTPAUTHN_PLUGIN_VERSION) . '</strong>'; ?><strong> &nbsp;<?php esc_html_e("Active","email-otp-authenticator"); ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button id="srlkeyactbtn" type="button" class="button button-primary" style="background:#228822;border-color:#228822;letter-spacing:1px;font-weight:500;" onclick="return activate_eotpa_license();"><?php esc_html_e("ACTIVATE","email-otp-authenticator"); ?></button>
								<hr style="margin-top:30px;margin-bottom:20px;"><p><?php esc_html_e("Pirated, Nulled, Cracked, Hacked or Shared copy of this plugin, Leads to easy unauthorized access to your entire website.","email-otp-authenticator"); ?></p>
								<?php if(!$isLiteCopy) {  ?>
								<br><span style="color:#000066;"><?php esc_html_e("This plugin and license key is valid for lifetime for one domain at a time only.","email-otp-authenticator"); ?><br><?php esc_html_e("However you can use this plugin and license key in another domain for three months at no cost.","email-otp-authenticator"); ?></span>
								<?php } ?>
								<hr style="margin-top:20px;">
								</td>
							</tr>
							<tr valign="top" style="display:none;" data-displayed="table-row;">
								<th width="40%" style="padding-top:60px;padding-bottom:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" name="emailotpauthn_gnrtprocesslog" id="emailotpauthn_gnrtprocesslog" <?php checked($eotpasettings["emailotpauthn_gnrtprocesslog"],1); ?> > <label for="emailotpauthn_gnrtprocesslog">Generate & Save Process Log</label></div></th><td width="60%" style="padding-top:60px;padding-bottom:0px;">This option is used only by the plugin developer for diagnostic purposes. Enable this option to generate process logs and save them as text files in the <strong>plogfiles</strong> directory for troubleshooting.</td>
							</tr>
							</table><br/></td></tr>
							<?php echo $eotpa_general_user_settings; ?>
						</table></td></tr>
							<tr class="tabcontent snippets">
								<td width="100%" colspan="2" style="padding:0px 0px 0px 0;"><table class="paneltable"><tr valign="top">
									<td colspan="2" style="padding-top:0px;"><article><details><summary><?php esc_html_e("External Functions","email-otp-authenticator"); ?><?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></summary><div style="margin-left:25px;"><p>/*<br/>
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
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;background-color:#005555;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;">
									<article onclick="emailotpauthn_toggleoptiontbl(4);"><details><summary><?php esc_html_e("External CSS Script","email-otp-authenticator"); ?> <?php if(! $isBusinessCopy) echo '<div class="divsupsvg"></div>'; ?></summary></details></article>
									</td>
								</tr>
								<tr valign="top"><td colspan="2" style="padding-top:0px;padding-bottom:0px;padding-left:30px;"><table width="100%" style="display:none;" id="externalcss_table"><tbody style="display:table;width:100%">
									<tr valign="top">
										<th width="40%" style="padding-top:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_selectanyone(0,1)" name="emailotpauthn_addexternalcss" id="emailotpauthn_addexternalcss" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_addexternalcss"],1); ?> > <label for="emailotpauthn_addexternalcss"><?php esc_html_e("Append External CSS Script","email-otp-authenticator"); ?></label></div></th><td width="60%" style="padding-top:0px;"><?php esc_html_e("Enable this option to append this external CSS script with the internal CSS script.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<th width="40%" style="padding-top:0px;"><div class="checkbox-wrapper-2"><input class="ikxBAC" type="checkbox" value="1" onchange="emailotpauthn_selectanyone(1,1)" name="emailotpauthn_useexternalcss" id="emailotpauthn_useexternalcss" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_useexternalcss"],1); ?> > <label for="emailotpauthn_useexternalcss"><?php esc_html_e("Replace Internal CSS Script","email-otp-authenticator"); ?></label></div></th><td width="60%" style="padding-top:0px;"><?php esc_html_e("Enable this option to replace the internal CSS script with this external CSS script.","email-otp-authenticator"); ?></td>
									</tr>
									<tr valign="top">
										<td colspan="2" style="padding-top:0px;"><input type="hidden" value="1" name="emailotpauthn_is_externalcss" id="emailotpauthn_is_externalcss" <?php checked(( ! $isBusinessCopy ) ? 0 : $eotpasettings["emailotpauthn_is_externalcss"],1); ?> ><label for="emailotpauthn_mdfdextrnalcss_ta" style="vertical-align:top;width:40%;display:inline-block;font-weight:bold;"><?php esc_html_e("External CSS","email-otp-authenticator"); ?></label><span style="vertical-align:top;width:60%;display:inline-block;"><b onclick="emailotpauthn_putinternalcss()" style="margin-left:10px;color:blue;cursor:pointer;"><?php $supporting_sentence = esc_html__("Click here to view the internal CSS script here. Always Beautify to edit and Minify to save. A supporting sentence.","email-otp-authenticator"); ?><?php esc_html_e("Click here","email-otp-authenticator"); ?></b> <?php esc_html_e("to view the internal CSS script here. Always","email-otp-authenticator"); ?> <b onclick="emailotpauthn_teternalcss(true)" style="color:blue;cursor:pointer;"><?php esc_html_e("Beautify","email-otp-authenticator"); ?></b> <?php esc_html_e("to edit and","email-otp-authenticator"); ?> <b onclick="emailotpauthn_teternalcss(false)" style="color:blue;cursor:pointer;"><?php esc_html_e("Minify","email-otp-authenticator"); ?></b> <?php esc_html_e("to save.","email-otp-authenticator"); ?></span><br/><textarea rows="12" style="width:100%" id="emailotpauthn_mdfdextrnalcss_ta" wrap="on" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"/><?php echo esc_html( hex2bin($mdfdextrnalcss) ); ?></textarea><div style="display:none;" id="hidden_mdfdextrnalcss"></div><textarea wrap="off" id="emailotpauthn_dfltextrnalcss" style="display:none;"/><?php echo esc_html( hex2bin($dfltextrnalcss) ); ?></textarea><textarea wrap="off" id="emailotpauthn_mdfdextrnalcss" style="display:none;"/><?php echo esc_html( hex2bin($mdfdextrnalcss) ); ?></textarea></td>
									</tr>
								</tbody></table></td></tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;padding-bottom:10px;"><hr style="height:2px;border-width:0;background-color:#005555;"></td>
								</tr>
								<tr valign="top">
									<td colspan="2" style="padding-top:0px;"><article><details><summary><?php esc_html_e("Approvals Support Code","email-otp-authenticator"); ?> <?php if(! $isEnterpriseCopy) echo '<div class="divsupsvg"></div>'; ?></summary><div style="margin-left:25px;"><p>/*<br/>
									// <?php printf( esc_html__("Use this %1\$s php code %2\$sin your related page or theme function.php file to operate any further operation.","email-otp-authenticator"),"<strong>","</strong>"); ?><br/>// <?php esc_html_e("You can attach the Token parameters with the links not available in the page but used in any script.","email-otp-authenticator"); ?><br/>
									​<div style="background-color:#aaffee;"><span style="display:inline-block;float:left;">$eotpaTokenId = isset( $_GET[ 'eotpatid' ] ) ? $_GET[ 'eotpatid' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Get the 'eotpatid' parameter from URL.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">$eotpaTokenKey = isset( $_GET[ 'eotpatkey' ] ) ? $_GET[ 'eotpatkey' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Get the 'eotpatkey' parameter from URL.","email-otp-authenticator"); ?></span>
									<div style="background-color:#aaffee;"><span style="display:inline-block;float:left;">$eotpaTokenUser = isset( $_GET[ 'eotpatuser' ] ) ? $_GET[ 'eotpatuser' ] : '';</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Get the 'eotpatuser' parameter from URL.","email-otp-authenticator"); ?></span></div>
									​<span style="display:inline-block;float:left;">if ( ! empty( $eotpaTokenId ) && ! empty( $eotpaTokenKey ) && ! empty( $eotpaTokenUser ) ) {​</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Validate all token parameters.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#aaffee;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;if ( strcmp( $eotpaTokenUser, '1' ) == 0 ) {</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("If this value is 1 then visitor is a registered user.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$ExistingTokenUser = get_user_by( 'id', hex2bin( $eotpaTokenId ) );</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Retrive the user details from the user id available in 'eotpatid'.","email-otp-authenticator"); ?></span>
									​<div style="background-color:#aaffee;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;} else {</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Else the value is simply encrypted email id of the guest user.","email-otp-authenticator"); ?></span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$ExistingTokenUser = hex2bin( $eotpaTokenUser );</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Retrive the guest email id available in 'eotpatuser'.","email-otp-authenticator"); ?></span>
									<div style="background-color:#aaffee;"><span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;}</span>​<span style="display:inline-block;float:right;">&nbsp;</span></div>
									<span style="display:inline-block;float:left;">&nbsp;&nbsp;&nbsp;&nbsp;$urlTokenParams = "eotpatid=" . $eotpaTokenId . "&eotpatkey=" . $eotpaTokenKey . "&eotpatuser=" . $eotpaTokenUser;</span>​<span style="display:inline-block;float:right;">&nbsp;</span>
									​<div style="background-color:#aaffee;"><span style="display:inline-block;float:left;">}</span>​<span style="display:inline-block;float:right;">&nbsp;&nbsp;// <?php esc_html_e("Create URL parameter string with tokens to attach with required links.","email-otp-authenticator"); ?></span></div>
									*/</p></div></details></article><br/></td>
								</tr>
								<?php echo $eotpa_general_user_settings; ?>
							</table></td>
						</tr></table></td>
					</tr>
					<tr>
						<td><?php /* echo '<p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="'. esc_html__("Save Changes","email-otp-authenticator") . '"  /></p>'; */ @submit_button(); ?></td>
						<td><input type="hidden" value="0" name="emailotpauthn_resetdefaults" id="emailotpauthn_resetdefaults" >
						<?php if($eotpa_spage == 5){
							echo '<p class="submit" style="float:right;"><input type="submit" name="resetdefaults" id="resetdefaults" class="button button-secondry" value="'. esc_html__("Reset Settings","email-otp-authenticator") . '" onclick="emailotpauthn_resetdefaultvals();return false;"  /></p>';
						} ?>
						</td>
					</tr>
					</table>
					</td>
					
					</tr>
				</table>
				<hr>
				<div style="display:block;"><h4 style="float:left;display:inline-block;">Version : <span style="color:#990000;"><?php echo esc_html( EMAILOTPAUTHN_PLUGIN_VERSION ); ?></span></h4><h4 style="float:right;display:inline-block;">Contact for <a href="https://eotpa.cs7.in" target="_blank" style="text-decoration:none;">feedback or support.</a></h4></div>
				<br/>
			</div>
			<div style="display:none;" id="div-emailotpauthn-setupwizard">
			<?php if($eotpa_spage == 3){
				$eotpa_testpage_path = "";
				$eotpa_testpage_slug = EMAILOTPAUTHN_TESTPAGE_SLUG;
				$eotpa_testpage = get_page_by_path( $eotpa_testpage_slug );
				if(isset($eotpa_testpage) && !empty($eotpa_testpage)){
					$eotpa_testpage_path = get_permalink($eotpa_testpage);
					if(!isset($eotpa_testpage_path) || empty($eotpa_testpage_path)) $eotpa_testpage_path = "";
				}
				$eotpa_testpage_err = sprintf( esc_html__("%1\$sThe test page link could not be located due to an unknown issue.%2\$s Please search for the test page manually under 'All Pages'.","email-otp-authenticator"),'<b>','</b>');
				//$eotpa_testpage_str = '<b>'. esc_html__("Test Page Link:","email-otp-authenticator") . '</b> <a id="eotpatpl" href="'. esc_url( $eotpa_testpage_path ) .'" target="_blank" style="text-decoration:none;font-weight:bold;">'. esc_url( $eotpa_testpage_path ) .'</a>';
				$eotpa_testpage_str = '<b>'. esc_html__("Test Page Link:","email-otp-authenticator") . '</b>';
			?>
				<div class="eotpaw_parent_container">
				<div class="eotpaw_container">
					<div class="eotpaw_card">
						<div class="eotpaw_form">
							<div class="eotpaw_left-side">
								<div class="eotpaw_left-heading">
									<h3><?php esc_html_e("OTP ROUTER SETUP","email-otp-authenticator"); ?></h3>
								</div>
								<div style="margin-top:10px!important;" class="eotpaw_steps-content">
									<h3><?php esc_html_e("Step","email-otp-authenticator"); ?> <span class="eotpaw_step-number">0</span></h3>
								</div>
								<ul class="eotpaw_progress-bar">
									<li class="eotpaw_active"><?php esc_html_e("Welcome","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Activate Settings","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Enable Email Panel","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Save The Changes","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Setup The SMTP","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Put Sender Email","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Validate The Email","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Activate Login Panel","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Manage Redirection","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Save The Changes","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Generate Test Page","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Verify The Setup","email-otp-authenticator"); ?></li>
									<li><?php esc_html_e("Finish The Setup","email-otp-authenticator"); ?></li>
								</ul>
							</div>
							<div class="eotpaw_right-side">
								<div class="eotpaw_main eotpaw_active">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("WELCOME","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text">
										<p><?php esc_html_e("Welcome to the Email OTP Authenticator Setup Wizard !","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<p><?php esc_html_e("I will guide you through each step to fully set up this plugin.","email-otp-authenticator"); ?></p>
									</div>
									<div style="margin-top:50px!important;" class="eotpaw_input-text">
										<button class="eotpaw_button" onclick="eotpawf_startnow(this,<?php echo esc_js( $setupwizardstep ); ?>)" role="button"><?php if($setupwizardstep > 0) esc_html_e("Continue","email-otp-authenticator"); else printf( esc_html__("Start%1\$sNow","email-otp-authenticator"),"&nbsp;&nbsp;"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Activate The Settings Dashboard","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:70px!important;">
										<button type="button" class="eotpaw_button" onclick="eotpawf_activatemain(this)" role="button" <?php if(emailotpauthn_get_fix_option('emailotpauthn_enable',0) > 0) echo "disabled"; ?>><?php esc_html_e("Activate","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_buttons">
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Turn on the Email Panel","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:70px!important;">
										<button type="button" class="eotpaw_button" onclick="eotpawf_activateemail(this)" role="button" <?php if($eotpasettings["emailotpauthn_emailsettings"]  > 0) echo "disabled"; ?>><?php esc_html_e("Turn On","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Save The Changes","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:70px!important;">
										<button type="button" class="eotpaw_button" onclick="eotpawf_savechanges(this,1)" role="button" <?php if(emailotpauthn_get_fix_option('emailotpauthn_enable',0) > 0 && $eotpasettings["emailotpauthn_emailsettings"]  > 0) echo "disabled"; ?>><?php esc_html_e("Save","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_input-text" style="margin-top:40px!important;">
										<h1 class="waitnotice2" style="display:none;position:absolute;">Processing...</h1>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Setup Your WordPress SMTP","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text">
										<p><big><?php esc_html_e("Is your site able to send emails ?","email-otp-authenticator"); ?></big></p>
									</div>
									<div class="eotpaw_input-text">
										<p><?php printf( esc_html__("%1\$sIf Yes,%2\$s move Next.","email-otp-authenticator"),'<b>','</b>'); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<p><?php printf( esc_html__("%1\$sIf No.%2\$s Configure your SMTP to send emails, then move Next.","email-otp-authenticator"),'<b>','</b>'); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<p><?php printf( esc_html__("%1\$sNeed Help ?%2\$s Search online for %3\$sWordPress Email SMTP%4\$s setup.","email-otp-authenticator"),'<b>','</b>','<a href="https://www.google.com/search?q=how+to+setup+WordPress+email+SMTP" target="_blank" style="text-decoration:none;font-weight:bold;">','</a>'); ?></p>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" style="margin-top:50px!important;" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" style="margin-top:50px!important;" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
										<button type="button" style="margin-top:50px!important;" class="eotpaw_close_button"><?php esc_html_e("Close","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Provide the sender email","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:50px!important;">
										<p><?php esc_html_e("This plugin requires a valid email address to send emails.","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<div class="eotpaw_input-div">
											<span id="eotpaw_senderemail" class="eotpaw_spaninput" contentEditable="<?php if($isactvfrmmail) echo "false"; else echo "true"; ?>" require emailtype><?php echo esc_html( $sendfromemail ); ?></span>
											<span class="eotpaw_spanspan"><?php esc_html_e("Sender Email Address","email-otp-authenticator"); ?></span>
										</div>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Validate The Sender Email","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:70px!important;">
										<button type="button" class="eotpaw_button" onclick="eotpawf_savechanges(this,2)" role="button" <?php if($isactvfrmmail) echo "disabled"; ?>><?php esc_html_e("Validate","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_input-text" style="margin-top:40px!important;">
										<h1 class="waitnotice2" style="display:none;position:absolute;">Processing...</h1>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Activate the Login Panel","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:70px!important;">
										<button type="button" class="eotpaw_button" onclick="eotpawf_activatelogin(this)" role="button" <?php if($eotpasettings["emailotpauthn_logination"]  > 0) echo "disabled"; ?>><?php esc_html_e("Turn On","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main eotpaw_lowgap">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Manage The Redirection","email-otp-authenticator"); ?> <span style="font-size:small;"><?php esc_html_e("(optional)","email-otp-authenticator"); ?></span></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:40px!important;">
										<p><?php esc_html_e("Turn on this option to redirect users after successful OTP login.","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<button type="button" class="eotpaw_button" id="eotpawfredirectbtn" onclick="eotpawf_activateredirection(this)" role="button" <?php if($eotpasettings["emailotpauthn_redirectaftrlogin"]  > 0) echo "disabled"; ?>><?php esc_html_e("Turn On","email-otp-authenticator"); ?></button>
									</div>
									<div style="margin-top:40px!important;" class="eotpaw_input-text">
										<p><?php esc_html_e("Enter a specific URL here to redirect users after the login.","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<div class="eotpaw_input-div">
											<span class="eotpaw_spaninput" id="eotpawfredirecturl" contentEditable="<?php if(empty($redirecturl)) echo "true"; else echo "false"; ?>" require><?php echo (empty($redirecturl) ? "" : esc_url( $redirecturl )); ?></span>
											<span class="eotpaw_spanspan"><?php esc_html_e("Redirection URL","email-otp-authenticator"); ?></span>
										</div>
									</div>
									<div class="eotpaw_input-text">
										<p style="font-size:small;font-weight:bold;"><?php esc_html_e("If you skip, users will be redirected to the same page.","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" style="margin-top:20px!important;" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" style="margin-top:20px!important;" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
										<button type="button" style="margin-top:20px!important;" class="eotpaw_skip_button" <?php if($eotpasettings["emailotpauthn_redirectaftrlogin"]  > 0 && !empty($redirecturl)) echo "disabled"; ?>><?php esc_html_e("Skip","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Save The Changes","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:70px!important;">
										<button type="button" class="eotpaw_button" id="eotpawf_saverdrctn" onclick="eotpawf_savechanges(this,3)" role="button" data-disabled="<?php if($eotpasettings["emailotpauthn_logination"]  > 0){if($eotpasettings["emailotpauthn_redirectaftrlogin"]  > 0 && !empty($redirecturl)) echo 3; else echo 2;} else {echo 1;} ?>"><?php esc_html_e("Save","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_input-text" style="margin-top:40px!important;">
										<h1 class="waitnotice2" style="display:none;position:absolute;">Processing...</h1>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Generate A Test Page","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text">
										<p><?php 
										esc_html_e("Download and install the demo file.","email-otp-authenticator");
										echo '<br><br>';
										esc_html_e("And, create a test page to try out the OTP login.","email-otp-authenticator");
										echo '<br><br>';
										esc_html_e("The whole process completes within a minute.","email-otp-authenticator");
										?></p>
									</div>
									<div class="eotpaw_input-text">
										<button type="button" class="eotpaw_button" onclick="eotpawf_generatetest(this)" role="button" <?php if(!empty($eotpa_testpage_path) && !empty($isdemofilplcd)) echo "disabled"; ?>><?php esc_html_e("Generate","email-otp-authenticator"); ?></button>
									</div>
									<div class="eotpaw_input-text" style="margin-top:30px!important;">
										<h1 id="waitnotice1" style="display:none;position:absolute;">Please Wait...</h1>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button" id="gtpbtnnext"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div class="eotpaw_main eotpaw_lowgap">
									<div class="eotpaw_text">
										<h2><?php esc_html_e("Verify The Setup","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text" style="margin-top:40px!important;">
										<p id="eotpatmpladn"></p>
									</div>
									<div class="eotpaw_input-text">
										<p><?php esc_html_e("Verify the OTP login using the link below in a logged-out browser.","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<p id="eotpatplptag"><?php if(empty($eotpa_testpage_path)) echo $eotpa_testpage_err; else echo $eotpa_testpage_str . ' <a href="'. esc_url( $eotpa_testpage_path ) .'" target="_blank" style="text-decoration:none;font-weight:bold;">'. esc_url( $eotpa_testpage_path ) .'</a>'; ?></p>
									</div>
									<div class="eotpaw_input-text" style="margin-top:40px!important;">
										<p><?php printf( esc_html__("For any errors, follow the manual %1\$sSetup Video%2\$s to fix your settings.","email-otp-authenticator"),'<a href="https://eotpa.cs7.in/videos/#ver526&setup526" target="_blank" style="text-decoration:none;font-weight:bold;">','</a>'); ?></p>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_next_button"><?php esc_html_e("Next Step","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<div style="padding-top:0px!important;" class="eotpaw_main">
									 <svg class="eotpaw_checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
										 <circle class="eotpaw_checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
										<path class="eotpaw_checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
									</svg>
									<div class="eotpaw_text eotpaw_congrats">
										<h2><?php esc_html_e("Congratulations!","email-otp-authenticator"); ?></h2>
									</div>
									<div class="eotpaw_input-text">
										<p style="font-weight:bold;"><?php esc_html_e("Setup Done.","email-otp-authenticator"); ?></p>
									</div>
									<div class="eotpaw_input-text">
										<p><?php esc_html_e("Adjust settings as needed.","email-otp-authenticator"); ?><br><br><?php printf( esc_html__("Visit the %1\$sintegration%2\$s page for shortcode/menu.","email-otp-authenticator"),'<a href="admin.php?page=integrate-email-otp-authenticator" target="_blank" style="text-decoration:none;font-weight:bold;">','</a>'); ?></p>
									</div>
									<div class="eotpaw_input-text" style="margin-top:30px!important;margin-bottom:10px!important;">
										<div style="cursor:pointer;font-weight:bold;" onclick="eotpamovetotemplatechange()"><div  style="display:inline;font-size:1.3rem;position:relative;top:0.15rem;"><span id="eotpamovetotemplate0" class="wp-exclude-emoji">&#x2610;</span><span id="eotpamovetotemplate1" class="wp-exclude-emoji" style="display:none;">&#x2611;</span></div> <?php esc_html_e("Open the template page.","email-otp-authenticator"); ?></div>
									</div>
									<div class="eotpaw_buttons eotpaw_button_space">
										<button type="button" class="eotpaw_back_button"><?php esc_html_e("Back","email-otp-authenticator"); ?></button>
										<button type="button" class="eotpaw_close_button"><?php esc_html_e("Finish","email-otp-authenticator"); ?></button>
									</div>
								</div>
								<progress id="setupwizardstep" class="setupprogress" value="<?php echo esc_js( $setupwizardstep ); ?>" max="12" style="display:none;"></progress>
							</div>
						</div>
					</div>
				</div>   
				</div>

				<style>
				/* @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200&display=swap'); */

				.eotpaw_parent_container *{
					padding:0;
					margin:0;
					font-family:system-ui;
					/* color:#444;
					letter-spacing:1px; */
				}
				.eotpaw_container{
					min-height:100vh;
					display:flex;
					justify-content:center;
					align-items:center;
					background-color:#eee;
					width:100%;
				}
				.eotpaw_container .eotpaw_card{
					height:500px;
					width:800px;
					background-color:#ddffff;
					position:relative;
					box-shadow:0 15px 30px rgba(0,0,0,0.1);
					font-family: 'Poppins', sans-serif;
					border-radius:20px;
				}
				.setupprogress{
					width: 90%;
					bottom: 10px;
					top: auto;
					left: 50%;
					right: 50%;
					transform: translate(-50%, -50%);
					position: absolute;
					display: block;
				}
				.eotpaw_right-side{
					position:relative;
				}
				.eotpaw_container .eotpaw_card .eotpaw_form{
					width:100%;
					height:100%;
					
					display:flex;
				}
				.eotpaw_container .eotpaw_card .eotpaw_left-side{
					width:35%;
					background-color:#449988;
					height:100%;
				 border-top-left-radius:20px;
				 border-bottom-left-radius:20px;
				  padding:20px 30px;
				  box-sizing:border-box;

				}
				/*left-side-start*/
				.eotpaw_left-heading{
					color:#fff;
				   
				}
				.eotpaw_steps-content{
					margin-top:3px;
					color:#fff;
				}
				.eotpaw_steps-content p{
					font-size:12px;
					margin-top:5px;
				}
				.eotpaw_progress-bar{
					list-style:none;
					/*color:#fff;*/
					margin-top:20px;
					font-size:13px;
					/*font-weight:700;*/
					counter-reset:container 0;
				}
				.eotpaw_progress-bar li{
					   position:relative;
					   margin-left:40px;
					   margin-top:15px;
					   counter-increment:container 1;
					  color:#88aadd;
				}
				.eotpaw_progress-bar li::before{
					content:counter(container);
					line-height:23px;
					text-align:center;
					position:absolute;
					height:25px;
					width:25px;
					border:1px solid #88aadd;
					border-radius:50%;
					left:-40px;
					top:-5px;
					z-index:10;
					background-color:#446644;

					 
				}


				.eotpaw_progress-bar li::after{
					content: '';
					position: absolute;
					height: 30px;
					width: 2px;
					background-color: #88aadd;
					z-index: 1;
					left: -27px;
					top: -20px;
				}


				.eotpaw_progress-bar li.eotpaw_active::after{
					background-color: #fff;

				}

				.eotpaw_progress-bar li:first-child:after{
				  display:none;  
				}

				/*.eotpaw_progress-bar li:last-child:after{*/
				/*  display:none;  */
				/*}*/
				.eotpaw_progress-bar li.eotpaw_active::before{
					color:#fff;
					  border:1px solid #fff;
				}
				.eotpaw_progress-bar li.eotpaw_active{
					color:#fff;
				}

				.eotpaw_progress-bar li:nth-child(1){
					display:none;
				}
				.eotpaw_progress-bar li:nth-child(2):after{
					display:none!important;
				}
				.eotpaw_progress-bar li.eotpaw_active:nth-child(2):after{
					display:none!important;
				}

				.eotpaw_d-none{
				   display:none;   
				}

				/*left-side-end*/
				.eotpaw_container .eotpaw_card .eotpaw_right-side{
					width:65%;
					background-color:#ddffff;
					height:100%;
				  border-radius:20px;
				}
				/*right-side-start*/
				.eotpaw_main{
					display:none;
				}
				.eotpaw_active{
					display:block;
				}
				.eotpaw_main{
					padding:40px;
				}
				.eotpaw_main small{
					display:flex;
					justify-content:center;
					align-items:center;
					margin-top:2px;
					height:30px;
					width:30px;
					background-color:#ccc;
					border-radius:50%;
					color:yellow;
					font-size:19px;
				}
				.eotpaw_text{
					margin-top:20px;
				}
				.eotpaw_congrats{
					text-align:center;
				}
				.eotpaw_text p{
					margin-top:10px;
					font-size:13px;
					font-weight:700;
					color:#cbced4;
				}
				.eotpaw_input-text{
					margin:30px 0;
					 display:flex;
					gap:20px;
				}

				.eotpaw_input-text .eotpaw_input-div{
					width:100%;
					position:relative;
					
				}
				.eotpaw_lowgap .eotpaw_input-text{
					margin: 20px 0!important;
				}


				select{
					width:100%;
					height:40px;
					border:none;
					outline:0;
					border-radius:5px;
					border:1px solid #cbced4;
					gap:20px;
					box-sizing:border-box;
					padding:0px 10px;
				}
				.eotpaw_input-text .eotpaw_input-div .eotpaw_spanspan{
					position:absolute;
					top:10px;
					left:10px;
					font-size:14px;
					transition:all 0.5s;
				}
				.eotpaw_input-div .eotpaw_spaninput:focus ~ .eotpaw_spanspan,.eotpaw_input-div .eotpaw_spaninput:not(:empty) ~ .eotpaw_spanspan  {
					top:-15px;
					left:6px;
					font-size:10px;
					font-weight:600; 
				}

				.eotpaw_input-div .eotpaw_spanspan{
					top:-15px;
					left:6px;
					font-size:10px;
				}
				.eotpaw_buttons button{
					height:40px;
					width:100px;
					border-radius:5px;
					font-size:12px;
					cursor:pointer;
					margin-top:50px;
				}
				.eotpaw_button_space{
					display:flex;
					gap:20px;
					
				}
				.eotpaw_back_button{
					background-color:#fff;
					color:#000;
					border:1px solid#000;
				}
				.eotpaw_next_button{
					background-color:#0075ff;
					color:#fff;
					border:none;
				}
				.eotpaw_close_button,.eotpaw_skip_button{
					background-color:#995500;
					color:#fff;
					border:none;
				}
				.eotpaw_spaninput[contenteditable="false"],.eotpaw_skip_button:disabled {
				  background-color:#cccccc !important;
				  color:#444 !important;
				}

				.eotpaw_user_card{
					margin-top:20px;
					margin-bottom:40px;
					height:200px;
					width:100%;
					border:1px solid #c7d3d9;
					border-radius:10px;
					display:flex;
					overflow:hidden;
					position:relative;
					box-sizing:border-box;
				}
				.eotpaw_user_card span{
					height:80px;
					width:100%;
					background-color:#dfeeff;
				}
				.eotpaw_circle{
					position:absolute;
					top:40px;
					left:60px;
				}
				.eotpaw_circle span{
					height:70px;
					width:70px;
					background-color:#fff;
					display:flex;
					justify-content:center;
					align-items:center;
					border:2px solid #fff;
					border-radius:50%;
				}
				.eotpaw_circle span img{
					width:100%;
					height:100%;
					border-radius:50%;
					object-fit:cover;
				}
				.eotpaw_left-heading h3, .eotpaw_steps-content h3{
					color:#ffffff!important;
				}
				.eotpaw_detail{
					/*margin-top:10px;*/
				   display:flex;
				   justify-content:space-between;
				   margin-right:50px;
				}
				.eotpaw_detail p{
					font-size:12px;
					font-weight:700;

				}
				.eotpaw_detail p a{
					text-decoration:none;
					color:blue;
				}






				.eotpaw_checkmark__circle {
				  stroke-dasharray: 166;
				  stroke-dashoffset: 166;
				  stroke-width: 2;
				  stroke-miterlimit: 10;
				  stroke: #7ac142;
				  fill: none;
				  animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
				}

				.eotpaw_checkmark {
				  width: 56px;
				  height: 56px;
				  border-radius: 50%;
				  display: block;
				  stroke-width: 2;
				  stroke: #fff;
				  stroke-miterlimit: 10;
				  margin: 10% auto;
				  box-shadow: inset 0px 0px 0px #7ac142;
				  animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
				}

				.eotpaw_checkmark__check {
				  transform-origin: 50% 50%;
				  stroke-dasharray: 48;
				  stroke-dashoffset: 48;
				  animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
				}

				@keyframes stroke {
				  100% {
					stroke-dashoffset: 0;
				  }
				}
				@keyframes scale {
				  0%, 100% {
					transform: none;
				  }
				  50% {
					transform: scale3d(1.1, 1.1, 1);
				  }
				}
				@keyframes fill {
				  100% {
					box-shadow: inset 0px 0px 0px 30px #7ac142;
				  }
				}




				.eotpaw_warning{
					border:3px solid red !important;
				}


				/*right-side-end*/
				@media (max-width:750px) {
					.eotpaw_container{
						height:scroll;
					   
						
					}
					.eotpaw_container .eotpaw_card {
						max-width: 350px;
						height:auto !important;
						margin:30px 0;
					}
					.eotpaw_container .eotpaw_card .eotpaw_right-side {
					 width:100%;
							
					}
					 .eotpaw_input-text{
						 display:block;
					 }
					 
					 .eotpaw_input-text .eotpaw_input-div{
				  margin-top:20px;
					
				}

					.eotpaw_container .eotpaw_card .eotpaw_left-side {
						   
					 display: none;
					}
				}
				.eotpaw_spaninput {
					width:100%;
					height:40px;
					border:none;
					outline:0;
					border-radius:5px;
					border:1px solid #CCC;
					gap:20px;
					box-sizing:border-box;
					padding:7px;

					/*border: 1px solid #cbced4;*/
					display: inline-block;
					white-space: nowrap;
					overflow: hidden;
				}

				.eotpaw_button {
				  appearance: button;
				  background-color: #aa99ff;
				  border: solid transparent;
				  border-radius: 16px;
				  border-width: 0 0 4px;
				  box-sizing: border-box;
				  color: #FFFFFF;
				  cursor: pointer;
				  display: inline-block;
				  font-family: din-round,sans-serif;
				  font-size: 15px;
				  font-weight: 700;
				  letter-spacing: .8px;
				  line-height: 20px;
				  margin: 0;
				  outline: none;
				  overflow: visible;
				  padding: 13px 16px;
				  text-align: center;
				  text-transform: uppercase;
				  touch-action: manipulation;
				  transform: translateZ(0);
				  transition: filter .2s;
				  user-select: none;
				  -webkit-user-select: none;
				  vertical-align: middle;
				  white-space: nowrap;
				  width: 100%;
				}

				.eotpaw_button:after {
				  background-clip: padding-box;
				  background-color: #aa00ff;
				  border: solid transparent;
				  border-radius: 16px;
				  border-width: 0 0 4px;
				  bottom: -4px;
				  content: "";
				  left: 0;
				  position: absolute;
				  right: 0;
				  top: 0;
				  z-index: -1;
				}

				.eotpaw_button,
				.eotpaw_button:focus {
				  user-select: auto;
				}

				.eotpaw_button:hover:not(:disabled) {
				  filter: brightness(1.1);
				  -webkit-filter: brightness(1.1);
				}

				.eotpaw_button:disabled {
				  cursor: auto;
				}

				.eotpaw_button:active {
				  border-width: 4px 0 0;
				  background: none;
				}

				.eotpaw_button:disabled,.eotpaw_button[disabled],.eotpaw_button[disabled]:after
				{
				  border: 1px solid #999999 !important;
				  background-color: #cccccc !important;
				  color: #666666 !important;
				}
				</style>

				<script>
				var next_click=document.querySelectorAll(".eotpaw_next_button");
				var main_form=document.querySelectorAll(".eotpaw_main");
				var step_list = document.querySelectorAll(".eotpaw_progress-bar li");
				var stupwzrdstep = document.querySelector("#setupwizardstep");
				var num = document.querySelector(".eotpaw_step-number");
				let formnumber=0;

				next_click.forEach(function(next_click_form){
					next_click_form.addEventListener('click',function(){
						if(!validateform()){
							return false
						}
					   formnumber++;
					   updateform();
					   progress_forward();
					   contentchange();
					});
				}); 

				var back_click=document.querySelectorAll(".eotpaw_back_button");
				back_click.forEach(function(back_click_form){
					back_click_form.addEventListener('click',function(){
					   formnumber--;
					   updateform();
					   progress_backward();
					   contentchange();
					});
				});

				var close_click=document.querySelectorAll(".eotpaw_close_button");
				close_click.forEach(function(close_click_form){
					close_click_form.addEventListener('click',function(){
						//window.location.replace("https://google.com");
						if(close_click_form.innerText.toLowerCase()=="finish"){
							var setupfinish = "";
							setupfinish = "&setupfinish=1";
							var eotpamovetotemplate1 = document.querySelector("#eotpamovetotemplate1");
							if(eotpamovetotemplate1.style.display == "none"){
								window.location.replace('admin.php?page=email-otp-authenticator' + setupfinish);
							} else {
								window.location.replace('admin.php?page=templates-email-otp-authenticator' + setupfinish);
							}
						} else {
							window.location.replace('admin.php?page=email-otp-authenticator');
						}
					});
				});

				var skip_click=document.querySelectorAll(".eotpaw_skip_button");
				skip_click.forEach(function(skip_click_form){
					skip_click_form.addEventListener('click',function(){
					   var btnelem = document.querySelector("#eotpawfredirectbtn");
					   var spnelem = document.querySelector("#eotpawfredirecturl");
					   btnelem.classList.remove('eotpaw_warning');
					   btnelem.disabled = false;
					   //clear related checkbox here.
					   spnelem.classList.remove('eotpaw_warning');
					   spnelem.contentEditable = "true";
					   spnelem.innerText = "";
					   formnumber++;
					   updateform();
					   progress_forward();
					   contentchange();
					});
				});

				var cspans=document.querySelectorAll(".eotpaw_input-div .eotpaw_spanspan");
				cspans.forEach(function(cspans_elem){
					cspans_elem.addEventListener('click',function(){
					   var cinput = cspans_elem.parentElement.getElementsByClassName('eotpaw_spaninput');
					   cinput[0].focus();
					});
				});


				function updateform(){
					main_form.forEach(function(mainform_number){
						mainform_number.classList.remove('eotpaw_active');
					})
					main_form[formnumber].classList.add('eotpaw_active');
					stupwzrdstep.value = formnumber;
					if(formnumber==9){
						var eotpawf_saverdrctn = document.querySelector("#eotpawf_saverdrctn");
						var dsblval = eotpawf_saverdrctn.getAttribute("data-disabled");
						if(dsblval==3) {
							eotpawf_saverdrctn.disabled = true;
						} else if(dsblval==2) {
							var btnelemn = document.querySelector("#eotpawfredirectbtn");
							eotpawf_saverdrctn.disabled = !btnelemn.disabled;
						}
					}
				}
				
				function eotpamovetotemplatechange(){
					var eotpamovetotemplate0 = document.querySelector("#eotpamovetotemplate0");
					var eotpamovetotemplate1 = document.querySelector("#eotpamovetotemplate1");
					if(eotpamovetotemplate1.style.display == "none"){
						eotpamovetotemplate0.style.display = "none";
						eotpamovetotemplate1.style.display = "inline";
					}else{
						eotpamovetotemplate1.style.display = "none";
						eotpamovetotemplate0.style.display = "inline";
					}
				}
				 
				function progress_forward(){
					// step_list.forEach(list => {
						
					//     list.classList.remove('eotpaw_active');
						 
					// }); 
					
					 
					num.innerHTML = formnumber;
					step_list[formnumber].classList.add('eotpaw_active');
				}  

				function progress_backward(){
					var form_num = formnumber;
					step_list[form_num+1].classList.remove('eotpaw_active');
					num.innerHTML = form_num;
				} 
				 
				var step_num_content=document.querySelectorAll(".eotpaw_step-number-content");

				 function contentchange(){
					 step_num_content.forEach(function(content){
						content.classList.remove('eotpaw_active'); 
						content.classList.add('eotpaw_d-none');
					 }); 
					 step_num_content[formnumber].classList.add('eotpaw_active');
				 } 
				 
				 
				function validateform(){
					validate=true;
					var validate_inputs=document.querySelectorAll(".eotpaw_main.eotpaw_active .eotpaw_spaninput");
					validate_inputs.forEach(function(vaildate_input){
						vaildate_input.classList.remove('eotpaw_warning');
						if(vaildate_input.hasAttribute('require')){
							if(vaildate_input.innerText.trim().length==0){
								validate=false;
								vaildate_input.classList.add('eotpaw_warning');
							} else if(vaildate_input.hasAttribute('emailtype')) {
								var isvalidmail = (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,16})+$/.test(vaildate_input.innerText.trim()));
								if(!isvalidmail){
									validate=false;
									vaildate_input.classList.add('eotpaw_warning');
								}
							}
							
						}
					});
					var validate_buttons=document.querySelectorAll(".eotpaw_main.eotpaw_active .eotpaw_button");
					validate_buttons.forEach(function(validate_button){
						validate_button.classList.remove('eotpaw_warning');
						if(!validate_button.disabled){
							validate=false;
							validate_button.classList.add('eotpaw_warning');
						}
					});
					return validate;
				}
				function eotpawf_activatemain(this_btn){
					//alert("Activate Main");
					this_btn.disabled = true;
					document.getElementById('emailotpauthn_enable').checked = true;
				}
				function eotpawf_activateemail(this_btn){
					//alert("Activate Email");
					this_btn.disabled = true;
					document.getElementById('emailotpauthn_emailsettings').checked = true;
				}
				function eotpawf_savechanges(this_btn,actno){
					//alert("Save Changes");
					var waitnotices = document.querySelectorAll(".waitnotice2");
					this_btn.disabled = true;
					waitnotices.forEach(function(waitnotice){
						waitnotice.style.display = "block";
					});
					var iback_click=document.querySelectorAll(".eotpaw_back_button");
					iback_click.forEach(function(iback_click_form){
						iback_click_form.disabled = true;
					});
					var inext_click=document.querySelectorAll(".eotpaw_next_button");
					inext_click.forEach(function(inext_click_form){
						inext_click_form.disabled = true;
					});
					var eotpawfsavebtnid = 'submit';
					if(actno==2){
						var emailotpauthn_sendfromemail = document.getElementById('emailotpauthn_sendfromemail');
						var eotpaw_senderemail = document.getElementById('eotpaw_senderemail');
						emailotpauthn_sendfromemail.value = eotpaw_senderemail.innerText.trim();
						eotpawfsavebtnid = 'activatefromemail';
					} else if(actno==3){
						var emailotpauthn_redirect_url = document.getElementById('emailotpauthn_redirect_url');
						var eotpawfredirecturl = document.getElementById('eotpawfredirecturl');
						emailotpauthn_redirect_url.value = eotpawfredirecturl.innerText.trim();
					}
					document.getElementById(eotpawfsavebtnid).click();
				}
				function eotpawf_activatelogin(this_btn){
					//alert("Activate Login");
					this_btn.disabled = true;
					document.getElementById('emailotpauthn_logination').checked = true;
				}
				function eotpawf_activateredirection(this_btn){
					//alert("Activate Redirection");
					this_btn.disabled = true;
					document.getElementById('emailotpauthn_redirectaftrlogin').checked = true;
				}
				function eotpawf_generatetest(this_btn){
					//alert("Generate Test Page");
					var gtpbtnnext = document.getElementById('gtpbtnnext');
					var waitnotice1 = document.getElementById('waitnotice1');
					this_btn.disabled = true;
					gtpbtnnext.disabled = true;
					waitnotice1.style.display = "block";
					const request = new XMLHttpRequest();
					request.open('POST', "<?php echo admin_url("admin-ajax.php"); ?>", true);
					request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
					var eotpatmpladn = document.getElementById('eotpatmpladn');
					var eotpatplptag = document.getElementById('eotpatplptag');
					request.onload = function () {
						if (this.status >= 200 && this.status < 400) {
							var eotpadata = JSON.parse(this.responseText);
							if(eotpadata.status == 1){
								var eotpahtmlString = '<?php echo $eotpa_testpage_str; ?>';
								eotpahtmlString = eotpahtmlString + ' <a href="' + eotpadata.pagelink + '" target="_blank" style="text-decoration:none;font-weight:bold;">' + eotpadata.pagelink + '</a>';
								eotpatplptag.innerHTML = eotpahtmlString;
								gtpbtnnext.disabled = false;
								waitnotice1.style.display = "none";								
								//alert(eotpadata.response);
							} else {
								eotpatplptag.innerHTML = '<?php echo $eotpa_testpage_err; ?>';
								gtpbtnnext.disabled = false;								
								waitnotice1.style.display = "none";								
								//alert(eotpadata.response);
							}
							eotpatmpladn.innerHTML = '<b>' + eotpadata.integration + '</b>';
							//alert(eotpadata.integration);
						} else {
							eotpatplptag.innerHTML = "Server error: " + this.status + " - " + this.statusText;
							gtpbtnnext.disabled = false;								
							waitnotice1.style.display = "none";								
							//alert("Server error: " + this.status + " - " + this.statusText);
						}
					};
					request.onerror = function() {
						eotpatplptag.innerHTML = "Network Error or Request Failed.";
						gtpbtnnext.disabled = false;								
						waitnotice1.style.display = "none";								
						//alert("Network Error or Request Failed.");
					};
					request.send('action=emailotpauthngapaction&emailotpauthngapsecurity=<?php esc_html_e( wp_create_nonce("emailotpauthn_filed_once_gapval") ); ?>&generate=1');
				}
				function eotpawf_startnow(this_btn,setform=0){
					//alert("Start Now");
					this_btn.disabled = true;
					if(setform > 0){
						formnumber = 0;
						for (formnumber = 0; formnumber < setform; formnumber++) {
							step_list[formnumber].classList.add('eotpaw_active');
						}
					} else {
						formnumber++;
					}
					updateform();
					progress_forward();
					contentchange();
				}
				</script>
			<?php } else { ?>
				<progress id="setupwizardstep" class="setupprogress" value="<?php echo esc_js( $setupwizardstep ); ?>" max="12" style="display:none;"></progress>
			<?php } ?>
			</div>
		</div>
    </form>
	<?php if($eotpa_spage == 0){ echo "</div>"; } ?>
</div>
