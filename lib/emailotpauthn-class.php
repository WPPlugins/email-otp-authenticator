<?php
$isTrialCopy = true;
if (!defined("ABSPATH")) {
    exit();
} // Exit if accessed directly

global $extrnlcvrbl,$inline_used,$extrnlvrbl,$eotpasettings;
$inline_used = false;

if (!class_exists("emailotpauthnFront")) {
	include(dirname(dirname(__FILE__)).'/lib/emailotpauthn-external-class.php');
	$extrnlcvrbl = $extrnlvrbl;
    class emailotpauthnFront
    {
        /**
         * Construct the plugin object
         */
        public function __construct()
        {
            // Is enable settings from admin
            $isEnable = get_fix_option("emailotpauthn_enable",0);
            if (!$isEnable) {
                return;
            }
            //front-end hooks action
			emailotpauthn_formtexts();
			emailotpauthn_settingsdetails();
            add_action("wp_footer", [&$this, "emailotpauthn_popup_html"]);
            add_action("wp_ajax_nopriv_emailotpauthnaction", [ &$this, "emailotpauthn_login_action", ]); // for logged-out users only.
            add_action("wp_enqueue_scripts", [ &$this, "emailotpauthn_enqueue_scripts_hooks", ],9999);
            add_shortcode("email_otp_authn", [&$this, "email_otp_authn_func"]);
        } // END public function __construct

        public function email_otp_authn_func($atts)
        {
			global $extrnlcvrbl,$inline_used;
			if($inline_used) return "";
			$title = $extrnlcvrbl[1];
			$title = isset($atts["title"]) ? (empty(trim($atts["title"])) ? $title : $atts["title"]) : $title;
			$type = "popup";
            $type = isset($atts["type"]) ? (empty(trim($atts["type"])) ? $type : $atts["type"]) : $type;

			$type = substr(strtolower(trim(strip_tags($type))),0,12);
            $title = substr(trim(strip_tags($title)),0,250);

			if($type=="inline") {
				$setintrnlvars = array("dflt_action"=>"");
				
				ob_start();
				$button = "";
				$button = $this->emailotpauthn_popup_html($setintrnlvars);
				$obgetclean = ob_get_clean();
				if(!empty($obgetclean)) $button = $obgetclean;
				//$inline_used = true;
			} else {
				if($type!="autopopup") $type = "";
				$button = '<span class="emailotpauthn-shortcode emailotpauthn-popup '. $type .'"><a href="javascript:">' . $title . "</a></span>";
			}

            return $button;
        }
        public function emailotpauthn_enqueue_scripts_hooks()
        {
            //*
			//check user logged or not
			if(is_user_logged_in())
				return;
			//*/

			global $extrnlcvrbl,$eotpasettings;

			$hideautofileml = emailotpauthn_validsetting($eotpasettings["hideautofileml"],0);
			$isoneinputbox = emailotpauthn_validsetting($eotpasettings["isoneinputbox"],0);

			$emailotpauthnscript = '';
			if(!$isoneinputbox) {
				$emailotpauthnscript = emailotpauthn_popup_extrnl_boxscript();
			}

			$setextrnlvars = array(
				"is_logged_in"=>0,
				"hideautofileml"=>$hideautofileml,
				"rgstrshowterms"=>0,
				"logged_in_email"=>"",
				"is_2fa_redirect"=>0,
				"extrnltxt_002"=>$extrnlcvrbl[2],
				"extrnltxt_003"=>$extrnlcvrbl[3],
				"extrnltxt_004"=>$extrnlcvrbl[4],
				"extrnltxt_027"=>$extrnlcvrbl[27],
				"extrnltxt_056"=>$extrnlcvrbl[56],
				"extrnltxt_057"=>$extrnlcvrbl[57],
				"extrnltxt_058"=>$extrnlcvrbl[58],
				"extrnltxt_059"=>$extrnlcvrbl[59],
				"extrnlsection"=>License_Allowed(true)
				);
            $emailotpauthnscript = $emailotpauthnscript . emailotpauthn_popup_extrnl_jvascript($setextrnlvars);


			wp_deregister_script('emailotpauthnjquery');
			if ( ! wp_script_is( 'jquery', 'enqueued' )) {
				wp_register_script('emailotpauthnjquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js', false, '3.7.1');
				wp_enqueue_script('emailotpauthnjquery');
			}
			wp_register_script( "emailotpauthn-inlinescript", "" );
			wp_enqueue_script( "emailotpauthn-inlinescript" );
            wp_add_inline_script("emailotpauthn-inlinescript", $emailotpauthnscript);

            // CSS
			$iscornrstyl = emailotpauthn_validsetting($eotpasettings["iscornrstyl"],0);
			$isshortbuttons = emailotpauthn_validsetting($eotpasettings["isshortbuttons"],0);
			$headercolor = get_fix_option('emailotpauthn_headercolor','#881100');
			$inptbxcolor = get_fix_option('emailotpauthn_inptbxcolor','#FFFFDD');
			$buttoncolor = get_fix_option('emailotpauthn_buttoncolor','#772200');
			$bodybgcolor = get_fix_option('emailotpauthn_bodybgcolor','#DDAA88');
			$poppbgcolor = get_fix_option('emailotpauthn_poppbgcolor','#00000080');
			$poppboxblur = get_fix_option('emailotpauthn_poppboxblur',0);
			$popupbgblur = get_fix_option('emailotpauthn_popupbgblur',0);
			$frmbrdrwdth = get_fix_option('emailotpauthn_frmbrdrwdth',0);
			$frmbrdrcolr = get_fix_option('emailotpauthn_frmbrdrcolr','#ffffff');
			if($poppboxblur > 100)
				$poppboxblur = 50;
			elseif($poppboxblur < 0)
				$poppboxblur = 0;
			else
				$poppboxblur = number_format($poppboxblur / 2,2);
			if($popupbgblur > 100)
				$popupbgblur = 50;
			elseif($popupbgblur < 0)
				$popupbgblur = 0;
			else
				$popupbgblur = number_format($popupbgblur / 2,2);
			if($frmbrdrwdth > 50)
				$frmbrdrwdth = 50;
			elseif($frmbrdrwdth < 0)
				$frmbrdrwdth = 0;
			$hedrxtstyle = get_fix_option('emailotpauthn_hedrxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#ffffff;font-size:22px;font-weight:400!important;letter-spacing:0.2px;word-spacing:0px;');
			$inptxtstyle = get_fix_option('emailotpauthn_inptxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#666666;font-size:16px;font-weight:400!important;letter-spacing:0px;word-spacing:0px;');
			$butnxtstyle = get_fix_option('emailotpauthn_butnxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#ffffff;font-size:16px;font-weight:600!important;letter-spacing:0.5px;word-spacing:1px;');
			$bodyxtstyle = get_fix_option('emailotpauthn_bodyxtstyle','font-family:Verdana, Geneva, sans-serif!important;color:#000000;font-size:16px;font-weight:400!important;letter-spacing:0px;word-spacing:0px;');
			$setextrnlvars = array(
				"isoneinputbox"=>$isoneinputbox,
				"iscornrstyl"=>$iscornrstyl,
				"isshortbuttons"=>$isshortbuttons,
				"hedrxtstyle"=>$hedrxtstyle,
				"headercolor"=>$headercolor,
				"inptxtstyle"=>$inptxtstyle,
				"inptbxcolor"=>$inptbxcolor,
				"butnxtstyle"=>$butnxtstyle,
				"buttoncolor"=>$buttoncolor,
				"bodyxtstyle"=>$bodyxtstyle,
				"bodybgcolor"=>$bodybgcolor,
				"poppbgcolor"=>$poppbgcolor,
				"poppboxblur"=>$poppboxblur,
				"popupbgblur"=>$popupbgblur,
				"frmbrdrwdth"=>$frmbrdrwdth,
				"frmbrdrcolr"=>$frmbrdrcolr,
				"extrnlsection"=>License_Allowed(true)
				);
			$emailotpauthncss = emailotpauthn_popup_extrnl_css($setextrnlvars);

			$dfltextrnalcss = get_fix_option('emailotpauthn_dfltextrnalcss',"");
			if(empty($dfltextrnalcss)){
				$dfltextrnalcss = $emailotpauthncss;
				update_option("emailotpauthn_dfltextrnalcss", $dfltextrnalcss);
			}
            // register css
            wp_register_style("emailotpauthn-inlinecss", "");
            wp_enqueue_style("emailotpauthn-inlinecss");
            wp_add_inline_style("emailotpauthn-inlinecss", $emailotpauthncss);
        }
        /**
         * @hooks wp_footer
         * hook to add html into site footer
         */
        public function emailotpauthn_popup_html($SortCodeVars=0)
        {
			//check user logged or not
			if(is_user_logged_in())
			{
				return;
			}

			global $extrnlcvrbl,$inline_used,$eotpasettings;
			if($inline_used) return;
			$logged_in_title = $extrnlcvrbl[6];
			$logged_in_email = '';
			$logged_in_readonly = '';
			$logged_in_boxtype = 'email';
			$logged_in_message = '';

			$isoneinputbox = emailotpauthn_validsetting($eotpasettings["isoneinputbox"],0);

            $enableLogin = get_fix_option("emailotpauthn_enable",0);
			$setextrnlvars = array();
			$formtype = "popup";
			if(is_array($SortCodeVars)) $formtype = "inline";
			$setextrnlvars = array(
				"formtype"=>$formtype,
				"dflt_action"=>"",
				"isoneinputbox"=>$isoneinputbox,
				"logged_in_title"=>$logged_in_title,
				"logged_in_boxtype"=>$logged_in_boxtype,
				"logged_in_email"=>$logged_in_email,
				"logged_in_readonly"=>$logged_in_readonly,
				"logged_in_message"=>$logged_in_message,
				"rgstrtermouurl"=>"",
				"header_submit"=>$extrnlcvrbl[2],
				"header_verify"=>$extrnlcvrbl[2],
				"extrnltxt_003"=>$extrnlcvrbl[3],
				"extrnltxt_004"=>$extrnlcvrbl[4],
				"extrnltxt_060"=>$extrnlcvrbl[60],
				"extrnltxt_061"=>$extrnlcvrbl[61],
				"extrnltxt_062"=>$extrnlcvrbl[62],
				"extrnltxt_063"=>$extrnlcvrbl[63],
				"extrnltxt_064"=>$extrnlcvrbl[64],
				"extrnlsection"=>License_Allowed(true)
			);

			$emailotpauthhtml = emailotpauthn_popup_extrnl_html($setextrnlvars);
			//logging_data($emailotpauthhtml);

			if(is_array($SortCodeVars)) return $emailotpauthhtml; else echo $emailotpauthhtml;

        }
        /*
         * Send OTP Email on User Email
         *
         * */
        public function emailotpauthn_send_otp($from_email, $useremail, $otp)
        {
			global $extrnlcvrbl;
            // send OTP over email
			$otp_subject = $extrnlcvrbl[9] . get_bloginfo("name");
            $otp_message = '<table width="100%" cellpadding="0" cellspacing="0" align="center" bgcolor="f5f5f5">
								 <tr>
									<td>
										<table width="650" align="center">
											<tr>
												<td>
													<p class="font_18 pd_lft_25">'.$extrnlcvrbl[10].'</p>
													<p class="font_17">'.$extrnlcvrbl[11].'<strong>' . $otp . '</strong></p>
													<p class="font_17">'.$extrnlcvrbl[12] . home_url() . '</p>
												</td>
											</tr>
										</table>

									<table  width="100%" height="40" bgcolor="c5c5c5"  align="center" cellpadding="0" cellspacing="0">
											<tr>
												<td valign="top" align="center">
												<p>This secure OTP is generated by : <span style="font-weight:bold;color:#000066;">Email OTP Authenticator</span></p>
												</td>
											</tr>
										</table>
										</td>
									</tr>
							</table>';

            $from = $from_email; //get_bloginfo("admin_email");

            $headers[] = "Content-Type: text/html; charset=UTF-8";

            //From
            if ($from != "") {
                $headers[] = "From:" . $from;
            }

			$otpmail = false;
            $otpmail = wp_mail( $useremail, $otp_subject, $otp_message, $headers );
            return $otpmail;
            die();
        }
        /*
         * Handle all login form request
         *
         * */
        public function emailotpauthn_login_action()
        {
            //global $wpdb;
            // check security
            if (wp_doing_ajax()) { check_ajax_referer("emailotpauthn_filed_once_val", "emailotpauthnsecurity"); } // First check the nonce, if it fails the function will break

			global $extrnlcvrbl;
            $emailotpauthnzplussecurity = sanitize_text_field( $_POST["emailotpauthnzplussecurity"] );
			$emailotpauthnsubmitidstr = isset($_POST["emailotpauthnsubmitid"]) ? sanitize_text_field($_POST["emailotpauthnsubmitid"]) : "";
			if ( (!empty($emailotpauthnsubmitidstr)) && false === get_transient("emailotpauthn_" . $emailotpauthnsubmitidstr) ) {
				set_transient("emailotpauthn_" . $emailotpauthnsubmitidstr, $emailotpauthnsubmitidstr, 300);
			} else {
				return;
			}
            $email_otp = sanitize_text_field($_POST["email_otp"]);
			if(!isset($email_otp)) $email_otp = 0;
			if(empty($email_otp)) $email_otp = 0;
			$useremail = "";
			if(is_email( $_POST["email"] )){
				$useremail = sanitize_email($_POST["email"]);
			} else {
				$responsestr = json_encode([ "status" => 0, "message" => $extrnlcvrbl[15], "response" => $extrnlcvrbl[15], ]);
				call_emailotpauthn_external_function(0,$responsestr);
			}
            $validateotp = sanitize_text_field($_POST["validateotp"]);
			$ilogination = get_fix_option("emailotpauthn_logination",0);
			if ($ilogination == 0){
				$responsestr = json_encode([ "status" => 0, "rspnum" => 33, "message" => $extrnlcvrbl[18], "response" => $extrnlcvrbl[18], ]);
				call_emailotpauthn_external_function(0,$responsestr);
			}
            // check zplus security
            if ( !isset($emailotpauthnzplussecurity) || (isset($emailotpauthnzplussecurity) && $emailotpauthnzplussecurity != "")) {
                $responsestr = json_encode([
					"status" => 0,
					"message" => $extrnlcvrbl[21],
					"response" => $extrnlcvrbl[22],
					]);
                call_emailotpauthn_external_function(0,$responsestr);
            }
            // check is request for generate otp or submit otp
            if ($email_otp == 0) {
                // required fields
                if (empty($useremail)) {
                    $responsestr = json_encode([ "status" => 0, "message" => $extrnlcvrbl[23], "response" => $extrnlcvrbl[24], ]);
                    call_emailotpauthn_external_function(0,$responsestr);
                }

				$isactvfrmmail = get_fix_option('emailotpauthn_isactvfrmmail',0);
				$sendfromcmail = get_fix_option('emailotpauthn_sendfromcmail',"");
				if($isactvfrmmail == 0 || empty($sendfromcmail)){
                    $responsestr = json_encode([ "status" => 0, "rspnum" => 34, "message" => $extrnlcvrbl[25], "response" => $extrnlcvrbl[25], ]);
					call_emailotpauthn_external_function(0,$responsestr);
				}

                //check user already registered or not
                $user_id = email_exists($useremail);
                if (!$user_id && false == email_exists($useremail)) {
                    $responsestr = json_encode([ "status" => 0, "message" => "User does not exist.", "response" => "User does not exist", ]);
                    call_emailotpauthn_external_function(0,$responsestr);
                } else {
                    //check type of login request
                    // send otp on email address
					$newotp = rand(100000, 999999);
					$otpmail = $this->emailotpauthn_send_otp($sendfromcmail, $useremail, $newotp);
					if ($otpmail) {
						$encrypted_otp = md5($newotp);
						update_user_meta($user_id, "emilotpauthn", $encrypted_otp);
						update_user_meta($user_id, "emilotpatmpt", 0);
                        $json_arg["response"] = "Success";
                        $json_arg["message"] = $extrnlcvrbl[34];
                        $json_arg["status"] = 1;
                        $json_arg["sendotp"] = 1;
                    } else {
                        $json_arg["response"] = $extrnlcvrbl[29];
                        $json_arg["message"] = $extrnlcvrbl[29];
                        $json_arg["status"] = 0;
                        $json_arg["sendotp"] = 0;
                    }
                    $responsestr = json_encode($json_arg);
                    call_emailotpauthn_external_function($json_arg["status"],$responsestr,$useremail);
                }
            } else {
                // check otp valid or not				
                $user_id = email_exists($useremail);
				if(! $user_id) wp_die();
				$emilotpatmpt = get_user_meta($user_id, "emilotpatmpt", true);
				if (!is_numeric($emilotpatmpt)) $emilotpatmpt = 0;
				$db_otp = get_user_meta($user_id, "emilotpauthn", true);
				if(empty($db_otp)){
					$responsestr = json_encode([ "status" => 0, "message" => $extrnlcvrbl[35], "response" => $extrnlcvrbl[35], "sendotp" => 0, ]);
					call_emailotpauthn_external_function(0,$responsestr);
				}
				$encrypted_otp = md5($email_otp);
				$is_otp_verified = (strcmp($db_otp, $encrypted_otp) === 0 && $validateotp != 0);
				if ($is_otp_verified && $emilotpatmpt < 999) {
					$logination = get_fix_option("emailotpauthn_logination",0);
					if($logination) {
						$user = get_user_by("email", $useremail);
						if ( is_wp_error( $user ) ) wp_die();
						wp_clear_auth_cookie();
						wp_set_current_user($user_id, $user->user_login);
						wp_set_auth_cookie($user_id);
						//do_action("wp_login", $user->user_login, $user);
						if (is_user_logged_in()) {
							$redirecturl = get_fix_option("emailotpauthn_redirectaftrlogin",0);
							$url = get_fix_option("emailotpauthn_redirect_url","");
							if(! $redirecturl) $url = "";
							$responsestr = json_encode([
								"status" => 1,
								"message" => $extrnlcvrbl[50],
								"response" => $extrnlcvrbl[43],
								"sendotp" => 0,
								"redirect" => $url,
							]);
							//update_user_meta($user_id, "emilotpauthn", ""); // reset otp
							//update_user_meta($user_id, "emilotpatmpt", 0);
							delete_user_meta($user_id, "emilotpauthn");
							delete_user_meta($user_id, "emilotpatmpt");
							call_emailotpauthn_external_function(1,$responsestr,$useremail);
						}
					}
					$url = ""; //(isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
					$responsestr = json_encode([
						"status" => 1,
						"message" => "Not Logged In",
						"response" => "OTP Matched but not logged in",
						"sendotp" => 0,
						"redirect" => $url,
					]);
					call_emailotpauthn_external_function(1,$responsestr,$useremail);
				} else {
					if($emilotpatmpt < 999) {
						$emilotpatmpt++;
						$loginatmptlimit = get_fix_option("emailotpauthn_rtryatmptlimit",0);
						if ($loginatmptlimit > 0) {
							if ($emilotpatmpt >= $loginatmptlimit) {
								$emilotpatmpt = -1;
							} else {
								update_user_meta( $user_id, "emilotpatmpt", $emilotpatmpt );
							}
						}
					} else {
						$emilotpatmpt = -2;
					}
					if ($emilotpatmpt < 0) {
						if($emilotpatmpt > -2) update_user_meta( $user_id, "emilotpatmpt", 999 );
						$responsestr = json_encode([ "status" => 0, "message" => $extrnlcvrbl[54].' <input type="submit" class="generateOtp" value="'.$extrnlcvrbl[27].'" name="resendotp" />', "response" => $extrnlcvrbl[54], "sendotp" => 0, ]);
						//update_user_meta($user_id, "emilotpauthn", "");
						//update_user_meta($user_id, "emilotpatmpt", 0);
						delete_user_meta($user_id, "emilotpauthn");
						delete_user_meta($user_id, "emilotpatmpt");
						call_emailotpauthn_external_function(0,$responsestr);
					} else {
						$responsestr = json_encode([
							"status" => 0,
							"message" => $extrnlcvrbl[55].' <input type="submit" class="generateOtp" value="'.$extrnlcvrbl[27].'" name="resendotp" />',
							"response" => $extrnlcvrbl[55],
							"sendotp" => 0,
						]);
						call_emailotpauthn_external_function(0,$responsestr);
					}
				}
            }
        }
    }
}

function emailotpauthn_formtexts(){
	global $extrnlcvrbl,$formtexts;
	if(!isset($formtexts) || empty($formtexts)) emailotpauthn_load_notesntexts();
	$formnoticentxt = get_fix_option("emailotpauthn_formnoticentxt","not_initiated");
	if(strcasecmp($formnoticentxt,"not_initiated")==0){
		if(isset($formtexts) && !empty($formtexts)){
			$newnoticentxt = "";
			$nodx = 0;
			foreach ($formtexts as $formtext) {
				if(isset($formtext[2]) && !empty($formtext[2])){
					if(!isset($extrnlcvrbl[$nodx]) || empty($extrnlcvrbl[$nodx])){
						$extrnlcvrbl[$nodx] = $formtext[2];
						$newnoticentxt .= $formtext[2] . "#-ntbreak-#";
					}
				}
				$nodx++;
			}
			$newnoticentxt = trim($newnoticentxt,"#-ntbreak-#");
			update_option("emailotpauthn_formnoticentxt", $newnoticentxt);
		}
	} else {
		$formnoticentxt = "#-ntbreak-#" . $formnoticentxt;
		$savednoticentxts = explode("#-ntbreak-#",$formnoticentxt);
		$nodx = 0;
		foreach ($savednoticentxts as $savednoticentxt) {
			if(isset($savednoticentxt)){
				$extrnlcvrbl[$nodx] = $savednoticentxt;
				$formtexts[$nodx][2] = $extrnlcvrbl[$nodx];
			}
			$nodx++;
		}
	}
}
function emailotpauthn_settingsdetails($setthisval=""){
	$emptysetting = 'not_initiated';
	$defaultsettings = array(
	"iscornrstyl"=>0,
	"isshortbuttons"=>0,
	"hideautofileml"=>0,
	"isoneinputbox"=>0,
	"setupwizardstep"=>0,
	);
	$settingsdetls = get_option('emailotpauthn_settingsdetls',$emptysetting);
	$settingsdetls = isset($settingsdetls) ? (empty(trim($settingsdetls)) ? $emptysetting : $settingsdetls) : $emptysetting;
	if(strcasecmp($settingsdetls,"not_initiated")==0){
		$newsettingsvals = serialize($defaultsettings);
		update_option("emailotpauthn_settingsdetls", $newsettingsvals);
	} else {
		$defaultsettings = unserialize($settingsdetls);
		if(!empty($setthisval)){
			$setthisvals = explode(":",$setthisval);
			if(count($setthisvals) == 2){
				$defaultsettings[$setthisvals[0]] = $setthisvals[1];
				$newsettingsvals = serialize($defaultsettings);
				update_option("emailotpauthn_settingsdetls", $newsettingsvals);
			}
		}
	}
	global $eotpasettings;
	$eotpasettings = $defaultsettings;
}
function emailotpauthn_validsetting($varobj,$dfltval=""){
	//$varobj = isset($varobj) ? (empty(trim($varobj)) ? $dfltval : $varobj) : $dfltval;
	$varobj = isset($varobj) ? (empty(trim($varobj)) ? ($varobj===false ? $varobj : $dfltval) : $varobj) : $dfltval;
	if(is_numeric($varobj)) $varobj = floatval($varobj); else $varobj = strval($varobj);
	return $varobj;
}
function License_Allowed($getnum=false){
	//"Lite";"Pro";"Prime";"Extreme";
	if($getnum)	return 1; else return "Lite";
}
function get_fix_option($optnval,$dflt){
	$sival = get_option($optnval,$dflt);
	if($sival == null)
		$sival = "";
	elseif(!isset($sival))
		$sival = "";
	if(empty($sival)) $sival = $dflt;
	if(is_numeric($sival)) $sival = floatval($sival); else $sival = strval($sival);
	return $sival;
}
function call_emailotpauthn_external_function($respstatus,$responsstr,$useremail=''){
	echo $responsstr;
	if($respstatus==0) $useremail='';
	do_action('emailotpauthn_external_php_function',$respstatus,$useremail);
	/*
		// Use this funtion in your theme function.php file to hook any programe with successful/failure OTP authentication attempt.
		// Beware, this function will not be running on a different thread.
		// OTP authentication attempt will be finished after the completion of this function.
		// $respstatus = 0 for failure attempt and 1 for successful attempt.
		function emailotpauthn_external_php_function($respstatus) { ....... }
	*/
	wp_die();
}
//init class
if (class_exists("emailotpauthnFront")) {
    // instantiate the plugin class
    $emailotpauthnFront = new emailotpauthnFront();
}
