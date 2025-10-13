<?php 
if ( ! defined( 'ABSPATH' ) ) exit;
global $wp_filter;
if (isset($wp_filter['admin_notices'])) {
	unset($wp_filter['admin_notices']);
}
?>
<div class="wrap" style="text-align:center;">
	<br/><br/>
    <h2 style="color:#990000;">Switch The Version of <?php echo esc_html( EMAILOTPAUTHN_PLUGIN_NAME ); ?></h2><br/><br/>
	<?php
		$logged_in_email = '';
		if (is_user_logged_in()) {
			$logged_in_user = wp_get_current_user();
			$logged_in_email = $logged_in_user->user_email;
		} else {
			die('You are not authorized to proceed.');
		}
		
		$dir_file = dirname(__FILE__);
		if ($_SERVER["REQUEST_METHOD"] == "POST"){
			if(isset($_POST['cmdswitch']) && !empty(trim($_POST['cmdswitch']))) {
				$nextplugin = strtolower(trim($_POST['cmdswitch']));
				if($nextplugin == 'new' || $nextplugin == 'old'){
					$msgtoswitch = '';
					if(isset($_POST['msgswitch']) && !empty(trim($_POST['msgswitch']))) {
						$msgtoswitch = trim($_POST['msgswitch']);
						$msgtoswitch = preg_replace('/[^a-zA-Z0-9_ \-\/,.;:?()]/s',' ',$msgtoswitch);
					}
					
					if (file_exists(sprintf("%s/lib/", $dir_file))) {
						if($nextplugin == 'old'){
							$currentplugin = 'new';
						} elseif($nextplugin == 'new'){
							$currentplugin = 'old';
						}
						
						$respns = false;
						$respstr = '';
						// Exchange lib directory
						if(!file_exists(sprintf("%s/lib_" . $currentplugin . "/", $dir_file)))
							$respns = rename(sprintf("%s/lib/", $dir_file),sprintf("%s/lib_" . $currentplugin . "/", $dir_file));
						if($respns) { $respstr .= 'A'; $respns = false; }
						if(file_exists(sprintf("%s/lib_" . $nextplugin . "/", $dir_file)))
							$respns = rename(sprintf("%s/lib_" . $nextplugin . "/", $dir_file),sprintf("%s/lib/", $dir_file));
						if($respns) { $respstr .= 'B'; $respns = false; }
						
						// Exchange readme.txt file
						if(file_exists(sprintf("%s/readme.txt", $dir_file)) && !file_exists(sprintf("%s/readme.txt_" . $currentplugin . "", $dir_file)))
							$respns = rename(sprintf("%s/readme.txt", $dir_file),sprintf("%s/readme.txt_" . $currentplugin . "", $dir_file));
						if($respns) { $respstr .= 'C'; $respns = false; }
						if(file_exists(sprintf("%s/readme.txt_" . $nextplugin . "", $dir_file)))
							$respns = rename(sprintf("%s/readme.txt_" . $nextplugin . "", $dir_file),sprintf("%s/readme.txt", $dir_file));
						if($respns) { $respstr .= 'D'; $respns = false; }
						
						// Exchange email-otp-authenticator.php file
						if(file_exists(sprintf("%s/email-otp-authenticator.php", $dir_file)) && !file_exists(sprintf("%s/email-otp-authenticator.php_" . $currentplugin . "", $dir_file)))
							$respns = rename(sprintf("%s/email-otp-authenticator.php", $dir_file),sprintf("%s/email-otp-authenticator.php_" . $currentplugin . "", $dir_file));
						if($respns) { $respstr .= 'E'; $respns = false; }
						if(file_exists(sprintf("%s/email-otp-authenticator.php_" . $nextplugin . "", $dir_file)))
							$respns = rename(sprintf("%s/email-otp-authenticator.php_" . $nextplugin . "", $dir_file),sprintf("%s/email-otp-authenticator.php", $dir_file));
						if($respns) { $respstr .= 'F'; $respns = false; }
						
						$url = 'https://eotpa.cs7.in/switchrecords/index.php';
						$data = ['plugin' => EMAILOTPAUTHN_PLUGIN_NAME, 'version' => EMAILOTPAUTHN_PLUGIN_VERSION, 'adminemail' => $logged_in_email, 'activated' => $nextplugin, 'progress' => $respstr, 'message' => $msgtoswitch];

						$options = [
							'http' => [
								'header' => "Content-type: application/x-www-form-urlencoded\r\n",
								'method' => 'POST',
								'content' => http_build_query($data),
							],
						];

						$context = stream_context_create($options);
						$result = file_get_contents($url, false, $context);
						if(empty($msgtoswitch)){
							?> <h2><?php printf( esc_html__("The %1\$s Version is Activated Now.","email-otp-authenticator"),'<big style="text-transform: uppercase;">' . esc_html( $nextplugin ) . '</big>'); ?></h2><?php
						} else {
							if ($result) {
								?> <h2><?php printf( esc_html__("The %1\$s Version is Activated Now.","email-otp-authenticator"),'<big style="text-transform: uppercase;">' . esc_html( $nextplugin ) . '</big>'); ?></h2><span style="color:green;"><?php esc_html_e("Your important feedback has been sent.","email-otp-authenticator"); ?></span><?php
							} else {
								?> <h2><?php printf( esc_html__("The %1\$s Version is Activated Now.","email-otp-authenticator"),'<big style="text-transform: uppercase;">' . esc_html( $nextplugin ) . '</big>'); ?></h2><span style="color:green;"><?php esc_html_e("Your important feedback could not be sent.","email-otp-authenticator"); ?></span><?php
							}
						}
					}
				}
			}
		} else {
			$activate = '';
			$activated = '';
			if (file_exists(sprintf("%s/lib_new/", $dir_file))) {
				$activate = 'NEW';
				$activated = 'OLD';
			} elseif (file_exists(sprintf("%s/lib_old/", $dir_file))) {
				$activate = 'OLD';
				$activated = 'NEW';
			} else {
				?> <h2><?php esc_html_e("No file is available to switch the plugin.","email-otp-authenticator"); ?></h2> <?php
			}
			if(!empty(trim($activate))){
				$nxtpver = '';
				$nxtpfile = sprintf("%s/email-otp-authenticator.php_" . strtolower($activate) . "", $dir_file);
				if(file_exists($nxtpfile)){
					$eotpa_pfile = fopen($nxtpfile, "r");
					if(!empty($eotpa_pfile)){
						for($ir = 0; $ir < 10 ; $ir++){
							if(!feof($eotpa_pfile)) {
								$irnxt = fgets($eotpa_pfile);
								$irpos = stripos($irnxt,"Version");
								if(!empty($irpos)){
									$irpos = strpos($irnxt,":",6);
									$nxtpver = substr($irnxt,$irpos);
									break;
								}
							}
						}
						fclose($eotpa_pfile);
					}
				}
		?>
				<h2 style="color:#006600;">The <big style="text-transform: uppercase;"><?php echo esc_html( $activated ); ?></big> Version: <?php echo esc_html( EMAILOTPAUTHN_PLUGIN_VERSION ); ?> is Active.</h2>
				<form action="<?php the_permalink(); ?>" method="post">
					<input type="hidden" name="cmdswitch" value="<?php echo esc_html( $activate ); ?>">
					<label for="msgswitch"><?php esc_html_e("Why do you want to switch ?","email-otp-authenticator"); ?> <small>( <?php esc_html_e("Please help me to improve.","email-otp-authenticator"); ?> )</small></label><br><textarea rows="6" cols="70" name="msgswitch" id="msgswitch" wrap="off" style="vertical-align:top;overflow-x: scroll; overflow-y: scroll;"  onkeyup="this.value = this.value.replace(/[^a-zA-Z0-9_ \-\/,.;:?()\n\r]/s, '')"/></textarea><br><br>
					<input type="submit" name="submit" value="Activate <?php echo esc_html( $activate . ' Version' . $nxtpver ); ?>">
				</form>
		<?php }
		} ?>
	<br/>
	<h3><a href="admin.php?page=email-otp-authenticator" style="text-decoration:none;color:#000066;"><?php esc_html_e("Back to Settings","email-otp-authenticator"); ?></a></h3>
	
</div>