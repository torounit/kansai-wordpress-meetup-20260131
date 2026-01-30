<?php
/**
 * Title: Main Visual
 * Slug: kansai-wordpress-meetup-20260131/main-visual
 * Categories: banner,featured
 *
 * @package Kansai_WordPress_Meetup
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/cover.webp","dimRatio":0,"isUserOverlayColor":true,"sizeSlug":"full","metadata":{"name":"Main Visual"},"align":"wide","className":"is-style-fade-gradient","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"0","right":"0"},"margin":{"bottom":"var:preset|spacing|70"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}},"border":{"radius":"8px"}},"textColor":"contrast","layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-style-fade-gradient has-contrast-color has-text-color has-link-color" style="border-radius:8px;margin-bottom:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--70);padding-right:0;padding-bottom:var(--wp--preset--spacing--70);padding-left:0"><img class="wp-block-cover__image-background size-full" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/cover.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group"><!-- wp:paragraph {"align":"left","placeholder":"タイトルを入力...","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}},"typography":{"fontStyle":"normal","fontWeight":"700","lineHeight":"1.5"}},"textColor":"contrast","fontSize":"xx-large"} -->
			<p class="has-text-align-left has-contrast-color has-text-color has-link-color has-xx-large-font-size" style="font-style:normal;font-weight:700;line-height:1.5">ここに<br><mark style="background-color:rgba(0, 0, 0, 0);color:#cf2e2e" class="has-inline-color">キャッチコピー<br></mark>が入ります。</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}}} -->
			<p style="font-style:normal;font-weight:600">ここにサブキャッチコピーやリード文が入ります。<br>サービスの特徴や強みを簡潔に伝える文章を記載します。<br>お客様に届けたいメッセージをここに入力してください。</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">お問い合わせはこちら</a></div>
				<!-- /wp:button --></div>
			<!-- /wp:buttons --></div>
		<!-- /wp:group --></div></div>
<!-- /wp:cover -->

