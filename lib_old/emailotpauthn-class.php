<?php
$isTrialCopy = true;
if (!defined("ABSPATH")) {
    exit();
} // Exit if accessed directly
if (!class_exists("emailotpauthnFront")) {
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
            add_action("wp_footer", [&$this, "emailotpauthn_popup_html"]);
            add_action("wp_ajax_nopriv_emailotpauthnaction", [ &$this, "emailotpauthn_login_action", ]); // for logged-out users only.
            add_action("wp_enqueue_scripts", [ &$this, "emailotpauthn_enqueue_scripts_hooks", ]);
            add_shortcode("email_otp_authn", [&$this, "email_otp_authn_func"]);
        } // END public function __construct

        public function email_otp_authn_func($atts)
        {
            $title = isset($atts["title"]) ? $atts["title"] : "Authenticate with OTP";

            $button = '<span class="emailotpauthn-shortcode emailotpauthn-popup"><a href="javascript:">' . $title . "</a></span>";

            return $button;
        }
        public function emailotpauthn_enqueue_scripts_hooks()
        {
            //*
			//check user logged or not
			if(is_user_logged_in())
				return;
			//*/

			$isoneinputbox = get_fix_option("emailotpauthn_isoneinputbox",0);
			$emailotpauthnscript = '';
			if(!$isoneinputbox) {
				$emailotpauthnscript = 'function emailotpauthn_separat_box(){
					let eotpa_in1 = document.getElementById("eotpa_otc-1");
					let eotpainptdiv = document.getElementById("eotpainputdiv");
					if(eotpainptdiv != null){
						let eotpa_ins = eotpainptdiv.querySelectorAll("input");
						let splitNumber = function(e) {
							let data = e.data || e.target.value;
							if(isNaN(data)) return;
							if ( ! data ) return;
							if ( data.length === 1 ) return;
							data = data.replace("-", "").replace(".", "");
							
							popuNext(e.target, data);
							//for (i = 0; i < data.length; i++ ) { eotpa_ins[i].value = data[i]; }
						};
						let popuNext = function(el, data) {
							el.value = data[0]; // Apply first item to first input
							data = data.substring(1); // remove the first char.
							if ( el.nextElementSibling && data.length ) {
								// Do the same with the next element and next data
								popuNext(el.nextElementSibling, data);
							}
						};

						eotpa_ins.forEach(function(input) {
							input.addEventListener("keyup", function(e){
								// Break if Shift, Tab, CMD, Option, Control.
								if (e.keyCode === 16 || e.keyCode == 9 || e.keyCode == 224 || e.keyCode == 18 || e.keyCode == 17) {
									 return;
								}
								
								// On Backspace or left arrow, go to the previous field.
								if ( (e.keyCode === 8 || e.keyCode === 37) && this.previousElementSibling && this.previousElementSibling.tagName === "INPUT" ) {
									this.previousElementSibling.select();
								} else if (e.keyCode !== 8 && this.nextElementSibling) {
									this.nextElementSibling.select();
								}
								
								// If the target is populated to quickly, value length can be > 1
								if ( e.target.value.length > 1 ) {
									splitNumber(e);
								}
								
								eotpa_updateInput(eotpa_ins);
								if(e.target.id=="eotpa_otc-6" && e.keyCode == 13) {
									$("#submitOtp").click();
								}
								
							});
							
							input.addEventListener("input", function(e){
								if ( e.target.value.length > 1 ) {
									splitNumber(e);
								}
								eotpa_updateInput(eotpa_ins);
							});
							
							input.addEventListener("focus", function(e) {
								// If the focus element is the first one, do nothing
								if ( this === eotpa_in1 ) return;
								
								// If value of input 1 is empty, focus it.
								if ( eotpa_in1.value == "" ) {
									eotpa_in1.focus();
								}
								
								// If value of a previous input is empty, focus it.
								// To remove if you don"t wanna force user respecting the fields order.
								if ( this.previousElementSibling.value == "" ) {
									this.previousElementSibling.focus();
								}
							});
						});
					}

					eotpa_in1.addEventListener("input", splitNumber);
				}

				function eotpa_updateInput(eotpa_insp) {
					let inputValue = Array.from(eotpa_insp).reduce(function (email_otp, input) {
					  email_otp += (input.value.length) ? input.value : "";
					  return email_otp;
					}, "");
					document.getElementById("email_otp").value = inputValue;
				}' . PHP_EOL . '				';
			}

            $emailotpauthnscript = $emailotpauthnscript . 'var $ = jQuery;
				function emailotpauthnsubmitidrval(){
					var emailotpauthnsubmitidval = Math.random().toString(36).substring(2) + Math.random().toString(36).substring(2) + Math.random().toString(36).substring(2);
					emailotpauthnsubmitidval = emailotpauthnsubmitidval.substring(0,30) + Math.floor(new Date().getTime() / 1000);
					return emailotpauthnsubmitidval;
				}
				jQuery(document).ready(function() {
				jQuery(document).on("click", "#emailotpauthn_lightbox .close span", function() { jQuery("#emailotpauthnlightbox").html("");jQuery("#emailotpauthn_lightbox").hide().fadeOut(1000);});
			
				var myhostnem = window.location.hostname;
				var underprocess = false;
				var emailotpauthnsubmitidrtval = emailotpauthnsubmitidrval();
				jQuery(document).on("submit", "#emailotpauthn-form", function(event) {
					if(document.activeElement.id=="email_otp" || document.activeElement.className=="eotpafni") {
						$("#submitOtp").click();
						return false;
					}
					if(underprocess) return false; else underprocess = true;
					var formid = "#emailotpauthn-form";
					event.preventDefault(); //prevent default action
					jQuery("#emailotpauthnsubmitid").val("A" + emailotpauthnsubmitidrtval);
					var emailid = jQuery("#emailotpauthn-form #email").val();
					var email_otp = jQuery("#emailotpauthn-form #email_otp").val();
					var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					if(!regex.test(emailid))
					{
						jQuery(".emailerror").text(" Invalid Email");
						underprocess = false;
						return false;
					}else{
						//jQuery("#cl-login #email").removeAttr("disabled");
						jQuery(".emailerror").text("");
					}
					var emps = emailid.split("@");
					var emaila = emps[0].length;
					var emailb = emps[1].length;
					var emailp = emailid.substr(0, 2).concat(emailid.substr(2, emaila - 4).replace(/./g, "*"), emailid.substr(emaila - 2, 2), "@", emailid.substr(emaila + 1, 1), emailid.substr(emaila + 1, emailb - 2).replace(/./g, "*"), emailid.substr(emaila + emailb));
					var emailboxtype = jQuery("#emailotpauthn-form #email").attr("type");
					if( emailboxtype != "password" && jQuery("#rememberemail").prop("checked")){
						window.localStorage.setItem("emailotpauthnemail" + myhostnem,emailid);
						window.localStorage.setItem("emailotpauthncheck" + myhostnem,"checked");
					}
					var post_url = "' . admin_url("admin-ajax.php") . '"; //get form action url - http://localhost/wp/wp-admin/admin-ajax.php
					var request_method = jQuery(formid).attr("method"); //get form GET/POST method
					var form_data = jQuery(formid).serialize()+ "&action=emailotpauthnaction&validateotp=0"; //Encode form elements for submission
					jQuery.ajax({
						url : post_url,
						type: request_method,
						data : form_data,
						cache: false,
						processData: false,
					}).done(function(response){
						var data = JSON.parse(response);
						var divclass = "error text-danger";
						underprocess = false;
						emailotpauthnsubmitidrtval = emailotpauthnsubmitidrval();
						if(data.sendotp){
							divclass = "success text-success";
							$("#emailotpauthn_header_submit").hide();
							$("#emailotpauthn_header_verify").show();
							jQuery("#sendotp").hide();
							jQuery("#submitotpsec").show();
							jQuery(".eotpafni").val("");
							jQuery(formid+" #submitotpsec #email_otp").val("");
							jQuery("#submitotpsec #sbmitedemail").text(emailp);
							jQuery(formid+" .otpestatus").addClass(divclass).show("slow").html("").html(data.message);
							setTimeout(function(){$(formid+" .otpestatus").html(\'Check your spam mail and inbox again, then resend OTP. <input type="submit" class="generateOtp" value="Resend OTP" name="resendotp" />\');},60000);
						}else{
							jQuery(formid+" .emailerror").addClass(divclass).show().html("").html(data.message);
							console.log(data.response);
						}
					});
				});
				//validate otp
				jQuery(document).on("click", "#submitOtp", function(event){
					var formid = "#emailotpauthn-form";
					event.preventDefault(); //prevent default action
					jQuery("#emailotpauthnsubmitid").val("B" + emailotpauthnsubmitidrtval);
					var emailid = jQuery("#emailotpauthn-form #email").val();
					var email_otp = jQuery("#emailotpauthn-form #email_otp").val();
					var compare=/^[0-9]{6}$/g;
					if(email_otp=="" || !compare.test(email_otp))
					{
						jQuery(".otperror").html(" Invalid OTP");
						underprocess = false;
						return false;
					}else{
						//jQuery("#emailotpauthn-form #email_otp").removeAttr("disabled");
						jQuery(".otperror").html("");
					}
					var form_data = jQuery(formid).serialize()+ "&action=emailotpauthnaction&validateotp=1";
					jQuery(formid+" #submitotp #email_otp").val("");
					jQuery.ajax({
						url : "' . admin_url("admin-ajax.php") . '",
						type: "POST",
						data : form_data,
						cache: false,             
						processData: false, 
					}).done(function(response){ //
						underprocess = false;
						var data = JSON.parse(response);
						emailotpauthnsubmitidrtval = emailotpauthnsubmitidrval();
						jQuery("#submitotpsec #email_otp").val("");
						jQuery(".eotpafni").val("");
						//alert(data.status);
						if(data.status)
						{
							divclass = "success text-success";
							jQuery(".otpestatus").html(data.message);
							var redirecturl = data.redirect;
							//alert(typeof redirecturl);
							//alert(redirecturl);
							if(typeof redirecturl !== "undefined")
							{
								document.location.href = redirecturl;
							}
						}else{
							jQuery(".otpestatus").html(data.message);
						}
					});
				});
				jQuery(document).on("click", ".loginback",function(){
					jQuery("#emailotpauthn-form #email").val("");
					jQuery("#submitotpsec #email_otp").val("");
					jQuery("#emailotpauthnsubmitid").val("");
					jQuery(".eotpafni").val("");
					jQuery(".emailerror").html("");
					jQuery(".otperror").html("");
					jQuery(".otpestatus").html("");
					jQuery("#sendotp").show();
					jQuery("#submitotpsec").hide();
					$("#emailotpauthn_header_verify").hide();
					$("#emailotpauthn_header_submit").show();
				});
				jQuery(document).on("click", "#rememberemail", function(event){
					if(! jQuery("#rememberemail").prop("checked")) {
						window.localStorage.removeItem("emailotpauthnemail" + myhostnem);
						window.localStorage.removeItem("emailotpauthncheck" + myhostnem);
					}
				});
				jQuery(".emailotpauthn-popup a").click(function(e) {
					if($("#emailotpauthn_content").is(":visible")) {
						return false;
					}
					e.preventDefault();
					jQuery("#emailotpauthn-form #email").val("");
					jQuery("#submitotpsec #email_otp").val("");
					jQuery("#emailotpauthnsubmitid").val("");
					jQuery(".eotpafni").val("");
					jQuery(".emailerror").html("");
					jQuery(".otperror").html("");
					jQuery(".otpestatus").html("");
					var content =jQuery("#emailotpauthn_contact").html();
					var emailotpauthn_lightbox_content = 
						"<div id=\"emailotpauthn_lightbox\">" +
							"<div id=\"emailotpauthn_content\">" +
							"<div class=\"close wp-exclude-emoji\"><span>&#x2716;</span></div>"  + content  +
							"</div>" +	
						"</div>";
					var defemailadr = window.localStorage.getItem("emailotpauthnemail" + myhostnem);
					var defcheckbox = window.localStorage.getItem("emailotpauthncheck" + myhostnem);
					if(defemailadr == null) defemailadr = "";
					if(defcheckbox == null) defcheckbox = "";
					if (emailotpauthn_lightbox_content.includes(\'type="password"\') ) 
						emailotpauthn_lightbox_content = emailotpauthn_lightbox_content.replace(\'id="rememberemaildiv" style="\',\'id="rememberemaildiv" style="display:none;\');
					emailotpauthn_lightbox_content = emailotpauthn_lightbox_content.replace(\'id="email" value=""\',\'id="email" value="\' + defemailadr + \'"\');
					emailotpauthn_lightbox_content = emailotpauthn_lightbox_content.replace(\'id="rememberemail"\',\'id="rememberemail" \' + defcheckbox);
					//insert lightbox HTML into page
					jQuery("#emailotpauthnlightbox").append(emailotpauthn_lightbox_content).hide().fadeIn(100);
					if (typeof emailotpauthn_separat_box === "function") {
						emailotpauthn_separat_box();
					}
				});
				
			});';

			wp_deregister_script('emailotpauthnjquery');
			if ( ! wp_script_is( 'jquery', 'enqueued' )) {
				wp_register_script('emailotpauthnjquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js', false, '3.7.1');
				wp_enqueue_script('emailotpauthnjquery');
			}
			wp_register_script( "emailotpauthn-inlinescript", "" );
			wp_enqueue_script( "emailotpauthn-inlinescript" );
            wp_add_inline_script("emailotpauthn-inlinescript", $emailotpauthnscript);

            // CSS
			$hedrxtcolor = get_fix_option('emailotpauthn_hedrxtcolor','#666666');
			$headercolor = get_fix_option('emailotpauthn_headercolor','#00EEFF');
			$inptxtcolor = get_fix_option('emailotpauthn_inptxtcolor','#666666');
			$inptbxcolor = get_fix_option('emailotpauthn_inptbxcolor','#FFFFFF');
			$butnxtcolor = get_fix_option('emailotpauthn_butnxtcolor','#FFFFFF');
			$buttoncolor = get_fix_option('emailotpauthn_buttoncolor','#6688FF');
			$bodyxtcolor = get_fix_option('emailotpauthn_bodyxtcolor','#000000');
			$bodybgcolor = get_fix_option('emailotpauthn_bodybgcolor','#FFEEDD');
			$emailotpauthncss = '';
			
			if(!$isoneinputbox) $emailotpauthncss = '#emailotpauthn_content .eotpafni {width:1.1em;line-height:1;margin:0px 7px;padding:0px 0px 2px 0px;font-size: 2em;text-align:center;appearance:textfield;display:inline-block;color:' . esc_html( $inptxtcolor ) . '!important;background:' . esc_html( $inptbxcolor ) . '!important;border-style:solid;border-width:0.5px;border-color:#c9c9c9;border-radius:6px;}';

            $emailotpauthncss = '#emailotpauthn_content>*,#emailotpauthn_content>*>*,#emailotpauthn_content>*>*>*,#emailotpauthn_content>*>*>*>*,#emailotpauthn_content>*>*>*>*>*,#emailotpauthn_content>*>*>*>*>*>*{font-family:Verdana,sans-serif;font-weight:normal;text-decoration:none;}form#emailotpauthn-form{position:relative}#emailotpauthn-body{border-radius:25px;padding:30px;background: ' . esc_html( $bodybgcolor ) . ';}#submitotpsec{display:none}' . ( $emailotpauthncss ) . '#emailotpauthn_lightbox #emailotpauthn_content form label{color:' . esc_html( $bodyxtcolor ) . ';display:block;font-size:16px}span.loginback{cursor:pointer;z-index:99;top:6px;position:absolute;left:0;padding:2px 15px;color:' . esc_html( $hedrxtcolor ) . '!important;}#emailotpauthn_lightbox #emailotpauthn_content form .req{color:red;font-size:14px;display:inline-block}#emailotpauthn_lightbox #emailotpauthn_content .eotpafi,#emailotpauthn_lightbox #emailotpauthn_content form textarea{border-radius:50px;border:1px solid #ccc;color:' . esc_html( $inptxtcolor ) . '!important;display:inline-block!important;width:100%!important;min-height:40px;padding:0 10px}.emailotpauthn-req-fields,.input_otp{text-align:center;background:' . esc_html( $inptbxcolor ) . '!important;}#emailotpauthn_lightbox #emailotpauthn_content form input[type=submit]{border-radius:50px;background:' . esc_html( $buttoncolor ) . ';color:' . esc_html( $butnxtcolor ) . '!important;font-size:100%!important;font-weight:700!important;width:100%!important;padding:0 0;margin-top:10px}#emailotpauthn_lightbox #emailotpauthn_content form #submitotpsec input[type=submit].generateOtp{cursor:pointer;text-decoration:underline;background:0 0!important;border:0;color:#e73e34!important;padding:0;outline:0}#emailotpauthn_lightbox #emailotpauthn_content form input[type=submit]:disabled{background:#ccc;cursor:initial}#emailotpauthn_lightbox .close{cursor:pointer;position:absolute;top:12px;right:10px;left:0;z-index:9}@media (max-width:767px){#emailotpauthn-body{padding:10px}#emailotpauthn_lightbox #emailotpauthn_content{width:90%}#emailotpauthn_lightbox #emailotpauthn_content p{font-size:12px!important}}@media (max-width:800px) and (min-width:501px){#emailotpauthn_lightbox #emailotpauthn_content{width:70%}#emailotpauthn_lightbox #emailotpauthn_content p{font-size:12px!important}}@media (max-width:2200px) and (min-width:801px){#emailotpauthn_lightbox #emailotpauthn_content{width:60%}#emailotpauthn_lightbox #emailotpauthn_content p{font-size:15px!important}}#emailotpauthn_lightbox{position:fixed;top:0;left:0;width:100%;height:100%;background:url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAA9JREFUeNpiYGBg2AwQYAAAuAC01qHx9QAAAABJRU5ErkJggg==);text-align:center;z-index:999999!important;clear:both}#emailotpauthn_lightbox #emailotpauthn_content{border-radius:25px;background:' . esc_html( $bodybgcolor ) . ';color:#666;margin:10% auto 0;position:relative;z-index:999999;padding:0;font-size:15px!important;height:260px;overflow:initial;max-width:450px}#emailotpauthn_lightbox #emailotpauthn_content p{padding:1%;text-align:left;margin:0!important;line-height:20px}#emailotpauthn_lightbox #emailotpauthn_content .close span{display:block;float:right;text-align:right;color: ' . esc_html( $hedrxtcolor ) . '!important;font-size:20px;margin-top:-9px;height:36px;width:100%}#emailotpauthn_lightbox #emailotpauthn_content .close span:hover,#emailotpauthn_lightbox .emailotpauthnmsg:hover{cursor:pointer}#emailotpauthn_lightbox .heading{padding:10px 5px;margin:0!important;border-top-left-radius:25px;border-top-right-radius:25px;background: ' . esc_html( $headercolor ) . '!important;}#emailotpauthn_lightbox .heading h3{border:none;font-size:20px;letter-spacing:0.05rem;margin-top:1px;margin-bottom:2px;color: ' . esc_html( $hedrxtcolor ) . '!important;}span.emailotpauthn-shortcode.emailotpauthn-popup{border:1px solid #ccc;padding:8px 10px;border-radius:10px} input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { display: none; -webkit-appearance: none; margin: 0; } input[type=number] { -moz-appearance: textfield; }#rememberemaildiv{float:left;width:100%;position:relative;}#rememberemaildiv>div{float:left;width:15px;height:15px;display:inline-block;}#rememberemail{padding:0px!important;min-height:15px!important;margin-top:9px;}#remember_email{display:inline-block!important;margin-top:12px;margin-left:5px;font-size:small!important;float:left;line-height:12px;}';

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
        public function emailotpauthn_popup_html()
        {
            //*
			//check user logged or not
			if(is_user_logged_in())
				return;
			//*/
			$logged_in_title = 'Enter your email to get the OTP';
			$logged_in_email = '';
			$logged_in_readonly = '';
			$logged_in_boxtype = 'email';
			$logged_in_message = '';

            $enableLogin = get_fix_option("emailotpauthn_enable",0);
            $isoneinputbox = get_fix_option("emailotpauthn_isoneinputbox",0);
			$emailotpauthhtml = '';
			if($isoneinputbox)
				$emailotpauthhtml = '<input type="number" class="input_otp eotpafi" name="email_otp" id="email_otp" value="" oninput="javascript: if (this.value.length > this.maxLength) this.value = Number(this.value.toString().slice(0, this.maxLength));" maxlength="6">';
			else
				$emailotpauthhtml = '<div id="eotpainputdiv"><input type="number" class="eotpafni" pattern="[0-9]*" autocomplete="one-time-code" value="" inputtype="numeric" id="eotpa_otc-1" required><input type="number" class="eotpafni" pattern="[0-9]*" min="0" max="9" maxlength="1" value="" inputtype="numeric" id="eotpa_otc-2" required><input type="number" class="eotpafni" pattern="[0-9]*" min="0" max="9" maxlength="1" value="" inputtype="numeric" id="eotpa_otc-3" required><input type="number" class="eotpafni" pattern="[0-9]*" min="0" max="9" maxlength="1" value="" inputtype="numeric" id="eotpa_otc-4" required><input type="number" class="eotpafni" pattern="[0-9]*" min="0" max="9" maxlength="1" value="" inputtype="numeric" id="eotpa_otc-5" required><input type="number" class="eotpafni" pattern="[0-9]*" min="0" max="9" maxlength="1" value="" inputtype="numeric" id="eotpa_otc-6" required></div><input type="hidden" name="email_otp" id="email_otp">';
			
            echo '<div id="emailotpauthnlightbox"></div><div id="emailotpauthnBox" style="display:none"><div id="emailotpauthn_contact"><div class="emailotpauthnmsg"></div><form name="clfrom" id="emailotpauthn-form" class="emailotpauthn-section" action="" method="post" novalidate autocomplete="off" role="form" ><div style="display:none;"><input type="hidden" name="emailotpauthnsecurity" value="' . esc_html( wp_create_nonce("emailotpauthn_filed_once_val") ) . '"><input type="hidden" name="emailotpauthnsubmitid" id="emailotpauthnsubmitid" value=""><input type="hidden" name="emailotpauthnzplussecurity" value=""></div><div class="heading"><h3 id="emailotpauthn_header_submit">OTP Verification</h3><h3 style="display:none;" id="emailotpauthn_header_verify">OTP Verification</h3></div><div id="emailotpauthn-body"><div id="sendotp"><label for="email"><span id="email_message">' . esc_html( $logged_in_title ) . '</span><span class="req">*</span><br/><span class="emailerror req"></span></label><input type="' . esc_html( $logged_in_boxtype ) . '" name="email" id="email" value="' . esc_html( $logged_in_email ) . '" class="emailotpauthn-req-fields eotpafi" size="40" ' . esc_html( $logged_in_readonly ) . '><small>' . esc_html( $logged_in_message ) . '</small> <input type="submit" class="emailotpauthn_submit_btn generateOtp eotpafi" id="generateOtp" value="Send OTP"><br/><div id="rememberemaildiv"><div><input class="eotpafi" type="checkbox" name="rememberemail" id="rememberemail"></div><label id="remember_email" for="rememberemail">Remember my email</label></div></div> <div id="submitotpsec"><span id="back_buton" class="loginback" type="button">< Back</span> <span class="email-otp"><label for="email_otp"><span id="otp_message">Enter 6 digit code sent to your email</span><br><span id="sbmitedemail"></span><br/><span class="req"><span class="otperror"></span></span></label>' . ( $emailotpauthhtml ) . '</span> <div class="emailotpauthn-submit-sec"><input type="submit" class="submitOtp eotpafi" id="submitOtp" value="Verify OTP" /> <span class="otpestatus req d-inline-block"></span></div> </div></div> </form></div></div>';
        }
        /*
         * Send OTP Email on User Email
         *
         * */
        public function emailotpauthn_send_otp($from_email, $useremail, $otp)
        {
            // send OTP over email
			$otp_subject = "You have received new OTP to login at " . get_bloginfo("name");
            $otp_message = '<table width="100%" cellpadding="0" cellspacing="0" align="center" bgcolor="f5f5f5">
								 <tr>
									<td>
										<table width="650" align="center">
											<tr>
												<td>
													<p class="font_18 pd_lft_25">We have received a one time password request.</p>
													<p class="font_17">Your new OTP is <strong>' . $otp . '</strong></p>
													<p class="font_17">Website: ' . home_url() . '</p>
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
				$responsestr = json_encode([ "status" => 0, "message" => "Unacceptable email found. Unable to proceed.", "response" => "Unacceptable email found. Unable to proceed.", ]);
				call_emailotpauthn_external_function(0,$responsestr);
			}
            $validateotp = sanitize_text_field($_POST["validateotp"]);
			$ilogination = get_fix_option("emailotpauthn_logination",0);
			if ($ilogination == 0){
				$responsestr = json_encode([ "status" => 0, "rspnum" => 33, "message" => "Service not activated.", "response" => "Service not activated.", ]);
				call_emailotpauthn_external_function(0,$responsestr);
			}
            // check zplus security
            if ( !isset($emailotpauthnzplussecurity) || (isset($emailotpauthnzplussecurity) && $emailotpauthnzplussecurity != "")) {
                $responsestr = json_encode([
					"status" => 0,
					"message" => "Request has been cancelled.",
					"response" => "Request has been rejected due to security! Please contact to administrator.",
					]);
                call_emailotpauthn_external_function(0,$responsestr);
            }
            // check is request for generate otp or submit otp
            if ($email_otp == 0) {
                // required fields
                if (empty($useremail)) {
                    $responsestr = json_encode([ "status" => 0, "message" => "Validation error", "response" => "Enter email", ]);
                    call_emailotpauthn_external_function(0,$responsestr);
                }

				$isactvfrmmail = get_fix_option('emailotpauthn_isactvfrmmail',0);
				$sendfromcmail = get_fix_option('emailotpauthn_sendfromcmail',"");
				if($isactvfrmmail == 0 || empty($sendfromcmail)){
                    $responsestr = json_encode([ "status" => 0, "rspnum" => 34, "message" => "SEND FROM email id is INACTIVE.", "response" => "SEND FROM email id is INACTIVE.", ]);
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
                        $json_arg["message"] = "OTP has sent on your email.";
                        $json_arg["status"] = 1;
                        $json_arg["sendotp"] = 1;
                    } else {
                        $json_arg["response"] = "Unable to send email. Check SMTP or else.";
                        $json_arg["message"] = "Unable to send email. Check SMTP or else.";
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
								"message" => "You have successfully logged in",
								"response" => "OTP Matched",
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
						$loginatmptlimit = get_fix_option("emailotpauthn_lognatmptlimit",0);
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
						$responsestr = json_encode([ "status" => 0, "message" => 'Wrong OTP Attempts Crossed. <input type="submit" class="generateOtp" value="Resend OTP" name="resendotp" />', "response" => "Wrong OTP Attempts Crossed", "sendotp" => 0, ]);
						//update_user_meta($user_id, "emilotpauthn", "");
						//update_user_meta($user_id, "emilotpatmpt", 0);
						delete_user_meta($user_id, "emilotpauthn");
						delete_user_meta($user_id, "emilotpatmpt");
						call_emailotpauthn_external_function(0,$responsestr);
					} else {
						$responsestr = json_encode([
							"status" => 0,
							"message" => 'OTP does not matched. <input type="submit" class="generateOtp" value="Resend OTP" name="resendotp" />',
							"response" => "OTP does not exist",
							"sendotp" => 0,
						]);
						call_emailotpauthn_external_function(0,$responsestr);
					}
				}
            }
        }
    }
}
function License_Allowed(){
	return "Lite";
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
