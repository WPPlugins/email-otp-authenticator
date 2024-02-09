<div class="wrap">
    <h2>Upgrade Email OTP Authn</h2><br/><br/>
	<?php
	include(sprintf("%s/copytype.php", dirname(__FILE__)));
	if($isPrimeCopy){ ?>
		<h4 style="color:#000066;">This is already a PRIME copy.</h4>
	<?php } else {
		$logged_in_email = '';
		if (is_user_logged_in()) {
			$logged_in_user = wp_get_current_user();
			$logged_in_email = $logged_in_user->user_email;
		} else {
			die('You are not authorized to proceed.');
		}
		//$ubnem = sprintf("%s\img\btn_upgradenowCC_LG.gif", realpath(dirname(__FILE__) . '/..'));
		$ubnem = plugins_url('img\btn_upgradenowCC_LG.gif', dirname(__FILE__));
		?>
		<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
		<input type="hidden" name="cmd" value="_s-xclick">
		<input type="hidden" name="hosted_button_id" value="MESNTWEQ3JK5G">
		<table>
		<tr><td><input type="hidden" name="on1" value="Your Email"><span style="font-weight:bold;color:#000066;">Your Email</span></td></tr><tr><td><input type="text" name="os1" maxlength="200" value="<?php echo esc_html( $logged_in_email ); ?>"><br/>&nbsp;</td></tr>
		<tr><td><input type="hidden" name="on0" value="Select Pro/Perk/Prime"><span style="font-weight:bold;color:#000066;"><?php
		if($isPerkCopy)
			echo esc_html( 'Upgrage to Prime' );
		elseif($isProCopy)
			echo esc_html( 'Extend to Perk / Upgrage to Prime' );
		else
			echo esc_html( 'Upgrage to Pro / Perk / Prime' );
		?></span></td></tr><tr><td><select name="os0">
			<option value="Pro (1 website License)">Pro (1 website License) $7.00 USD</option>
			<option value="Perk (10 website License)">Perk (10 website License) $35.00 USD</option>
			<option value="Prime (30 website License)">Prime (30 website License) $50.00 USD</option>
		</select> </td></tr>
		</table><br/><br/>
		<input type="hidden" name="currency_code" value="USD">
		<input type="image" src="<?php echo esc_html( $ubnem ); ?>" border="0" name="submit" alt="PayPal – The safer, easier way to pay online!">
		<img alt="" border="0" src="https://www.paypalobjects.com/en_GB/i/scr/pixel.gif" width="1" height="1">
		</form><br/>
	<?php } ?>
	<h4>You will receive your upgraded plugin Link through email within 24 hours.</h4>
	<h5><a href="options-general.php?page=email-otp-authenticator" style="text-decoration:none;color:#000066;">Back to Settings</a></h5>
	
</div>