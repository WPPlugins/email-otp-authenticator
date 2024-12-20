<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">

<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">
	<div id="content" class="site-content">

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			<?php
			$otplogedpostid = get_option("emailotpauthn_otplogedpostid") ? get_option("emailotpauthn_otplogedpostid") : 0;
			if($otplogedpostid > 0){
				//$metavals = wp_delete_post($otplogedpostid,true);
				$metavals = get_post_meta($otplogedpostid);
				if(count($metavals)>0){
					echo '<div align="center"><h3 style="color:#990000;margin-top:10px;">Email OTP Authenticator</h3></div>';
					echo '<pre>';
					foreach($metavals as $metakey=>$metaval)
						echo $metaval[0] . '<br/>';
					echo '</pre>';
				} else {
					echo '<br/><br/><br/><div align="center"><h2 style="color:#990000">Email OTP Authenticator</h2><h3>There is No Log Available.</h3></div>';
				}
			}
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

	</div><!-- #content -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>