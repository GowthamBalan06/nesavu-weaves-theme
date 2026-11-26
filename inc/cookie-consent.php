<?php
/**
 * Cookie consent banner – Necessary only / Accept all / Customize.
 *
 * Choice is stored in the `mh_consent` cookie (1 year):
 *   granted   = analytics + marketing
 *   analytics = GA4 analytics only
 *   marketing = Meta Pixel / Google Ads only
 *   denied    = necessary cookies only (cart, login, wishlist, checkout)
 *
 * The Pixel & Analytics integration (inc/integrations/tracking.php) reads the same cookie:
 * GA4 runs in Google Consent Mode v2 and the Meta Pixel stays revoked until the visitor allows it.
 *
 * Everything is decided in the browser, so it also works with page caching.
 * Settings: Appearance → Customize → Theme Options → Cookie Banner.
 * Re-open from anywhere with a link/button that has  data-mh-cookie-settings  (footer has one).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Banner enabled?
 *
 * @return bool
 */
function mh_cookie_enabled() {
	return (bool) mh_opt( 'cookie_banner' );
}

/**
 * Cookie policy URL (Customizer value → "cookie-policy" page → Privacy Policy page).
 *
 * @return string
 */
function mh_cookie_policy_url() {
	$url = trim( (string) mh_opt( 'cookie_policy_url' ) );
	if ( $url ) {
		return mh_url( $url );
	}
	if ( get_page_by_path( 'cookie-policy' ) ) {
		return mh_page_url( 'cookie-policy' );
	}
	$privacy = get_privacy_policy_url();
	if ( $privacy ) {
		return $privacy;
	}
	return get_page_by_path( 'privacy-policy' ) ? mh_page_url( 'privacy-policy' ) : '';
}

add_action( 'wp_footer', 'mh_cookie_banner', 40 );
/**
 * Banner markup, styles and script (hidden until the script decides to show it).
 */
function mh_cookie_banner() {
	if ( ! mh_cookie_enabled() || is_admin() ) {
		return;
	}
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$policy = mh_cookie_policy_url();
	$brand  = mh_brand_name();
	$dock   = (bool) mh_opt( 'mobile_bottom_nav' );
	?>
<style id="mh-cookie-css">
#mh-cookie{--ck-maroon:#6B1E2E;--ck-maroon-d:#4E1219;--ck-gold:#B8913A;--ck-ivory:#FDFBF7;--ck-line:#E5DCCE;--ck-text:#5A5652;position:fixed;left:16px;right:16px;bottom:calc(<?php echo $dock ? '84px' : '16px'; ?> + env(safe-area-inset-bottom));z-index:9990;max-width:600px;background:var(--ck-ivory);border:1px solid var(--ck-line);border-radius:20px;box-shadow:0 24px 60px -12px rgba(52,14,22,.35),0 2px 6px rgba(0,0,0,.06);font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:#1c1b1b;opacity:0;transform:translateY(24px);transition:opacity .45s ease,transform .45s cubic-bezier(.2,.8,.2,1);max-height:calc(100vh - 120px);overflow:auto}
#mh-cookie[hidden]{display:none}
#mh-cookie.is-in{opacity:1;transform:none}
@media (min-width:1024px){#mh-cookie{left:24px;right:auto;bottom:24px;width:600px}}
.ck-in{padding:20px 22px 18px}
.ck-head{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.ck-ico{width:34px;height:34px;flex:none;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#F3E9D2;color:var(--ck-maroon);font-size:18px}
.ck-ico .mh-icon{width:1em;height:1em}
.ck-kicker{flex:1;font-size:11px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--ck-maroon);line-height:1.4}
.ck-x{flex:none;width:32px;height:32px;border:0;border-radius:50%;background:transparent;color:#887272;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:20px;transition:background .2s}
.ck-x:hover{background:#f0eded;color:var(--ck-maroon)}
.ck-x .mh-icon{width:1em;height:1em}
.ck-text{margin:0;font-size:14px;line-height:1.65;color:var(--ck-text)}
.ck-prefs{margin-top:14px;display:grid;gap:10px}
.ck-prefs[hidden]{display:none}
.ck-row{display:flex;align-items:flex-start;gap:14px;padding:12px 14px;border:1px solid var(--ck-line);border-radius:14px;background:#fff}
.ck-row div{flex:1}
.ck-row strong{display:block;font-size:13px;font-weight:600;color:#1c1b1b;margin-bottom:2px}
.ck-row span{display:block;font-size:12px;line-height:1.5;color:var(--ck-text)}
.ck-always{flex:none;align-self:center;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--ck-gold);white-space:nowrap}
.ck-sw{position:relative;flex:none;align-self:center;width:42px;height:24px}
.ck-sw input{position:absolute;inset:0;opacity:0;margin:0;cursor:pointer;z-index:1}
.ck-sw i{position:absolute;inset:0;border-radius:999px;background:#dcd9d9;transition:background .2s}
.ck-sw i::after{content:'';position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:transform .2s}
.ck-sw input:checked+i{background:var(--ck-maroon)}
.ck-sw input:checked+i::after{transform:translateX(18px)}
.ck-sw input:focus-visible+i{outline:2px solid var(--ck-gold);outline-offset:2px}
.ck-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:16px;padding-top:14px;border-top:1px solid var(--ck-line)}
.ck-links{display:flex;align-items:center;gap:16px}
.ck-link{display:inline-flex;align-items:center;gap:5px;padding:0;border:0;background:none;font:inherit;font-size:12px;font-weight:500;color:var(--ck-text);cursor:pointer;text-decoration:none}
.ck-link:hover{color:var(--ck-maroon)}
.ck-link.is-u{text-decoration:underline;text-underline-offset:3px;text-decoration-color:rgba(107,30,46,.35)}
.ck-link .mh-icon{width:14px;height:14px}
.ck-btns{display:flex;gap:8px}
.ck-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 18px;border-radius:999px;font:inherit;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;cursor:pointer;white-space:nowrap;transition:background .2s,color .2s,border-color .2s,transform .2s}
.ck-btn:active{transform:scale(.97)}
.ck-btn:focus-visible{outline:2px solid var(--ck-gold);outline-offset:2px}
.ck-btn .mh-icon{width:14px;height:14px}
.ck-btn--o{background:#fff;color:#1c1b1b;border:1px solid var(--ck-line)}
.ck-btn--o:hover{border-color:var(--ck-maroon);color:var(--ck-maroon)}
.ck-btn--p{background:var(--ck-maroon);color:#fff;border:1px solid var(--ck-maroon)}
.ck-btn--p:hover{background:var(--ck-maroon-d);border-color:var(--ck-maroon-d)}
.ck-btn[hidden]{display:none}
@media (max-width:560px){#mh-cookie{left:10px;right:10px;border-radius:16px}.ck-in{padding:12px 14px 12px}.ck-head{margin-bottom:6px;gap:8px}.ck-ico{display:none}.ck-kicker{font-size:10px;letter-spacing:.12em}.ck-x{width:28px;height:28px;font-size:18px}.ck-text{font-size:12.5px;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}.ck-prefs{margin-top:10px}.ck-foot{margin-top:10px;padding-top:0;border-top:0;gap:8px}.ck-links{gap:12px;order:2;width:100%;justify-content:center}.ck-btns{width:100%;order:1}.ck-btn{flex:1;padding:10px 8px;font-size:10.5px}}
@media (prefers-reduced-motion:reduce){#mh-cookie{transition:none}}
</style>
<div id="mh-cookie" role="dialog" aria-modal="false" aria-labelledby="mh-cookie-title" hidden>
	<div class="ck-in">
		<div class="ck-head">
			<span class="ck-ico"><?php mh_the_icon( 'shield' ); ?></span>
			<span class="ck-kicker" id="mh-cookie-title"><?php echo esc_html( $brand . ' ' . mh_opt( 'cookie_title' ) ); ?></span>
			<button type="button" class="ck-x" data-ck="necessary" aria-label="<?php esc_attr_e( 'Close – necessary cookies only', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'close' ); ?></button>
		</div>
		<p class="ck-text"><?php echo esc_html( mh_opt( 'cookie_text' ) ); ?></p>

		<div class="ck-prefs" hidden>
			<div class="ck-row">
				<div><strong><?php esc_html_e( 'Necessary', 'nesavu-weaves' ); ?></strong><span><?php esc_html_e( 'Shopping bag, login, wishlist, checkout and security. The site cannot work without these.', 'nesavu-weaves' ); ?></span></div>
				<em class="ck-always"><?php esc_html_e( 'Always on', 'nesavu-weaves' ); ?></em>
			</div>
			<label class="ck-row">
				<div><strong><?php esc_html_e( 'Analytics', 'nesavu-weaves' ); ?></strong><span><?php esc_html_e( 'Google Analytics – helps us understand which sarees and pages you like, so we can improve the store.', 'nesavu-weaves' ); ?></span></div>
				<span class="ck-sw"><input type="checkbox" data-ck-cat="analytics" aria-label="<?php esc_attr_e( 'Analytics cookies', 'nesavu-weaves' ); ?>"><i></i></span>
			</label>
			<label class="ck-row">
				<div><strong><?php esc_html_e( 'Marketing', 'nesavu-weaves' ); ?></strong><span><?php esc_html_e( 'Meta (Facebook & Instagram) and Google Ads – shows you relevant offers and new arrivals.', 'nesavu-weaves' ); ?></span></div>
				<span class="ck-sw"><input type="checkbox" data-ck-cat="marketing" aria-label="<?php esc_attr_e( 'Marketing cookies', 'nesavu-weaves' ); ?>"><i></i></span>
			</label>
		</div>

		<div class="ck-foot">
			<div class="ck-links">
				<button type="button" class="ck-link" data-ck="customize" aria-expanded="false"><?php mh_the_icon( 'tune' ); ?><span><?php esc_html_e( 'Customize', 'nesavu-weaves' ); ?></span></button>
				<?php if ( $policy ) : ?>
					<a class="ck-link is-u" href="<?php echo esc_url( $policy ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Cookie Policy', 'nesavu-weaves' ); ?><?php mh_the_icon( 'open_in_new' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="ck-btns">
				<button type="button" class="ck-btn ck-btn--o" data-ck="necessary"><?php esc_html_e( 'Necessary only', 'nesavu-weaves' ); ?></button>
				<button type="button" class="ck-btn ck-btn--o" data-ck="save" hidden><?php esc_html_e( 'Save choices', 'nesavu-weaves' ); ?></button>
				<button type="button" class="ck-btn ck-btn--p" data-ck="all"><?php mh_the_icon( 'check' ); ?><?php esc_html_e( 'Accept all', 'nesavu-weaves' ); ?></button>
			</div>
		</div>
	</div>
</div>
<script>
(function(){
var W=window,D=document,box=D.getElementById('mh-cookie');if(!box)return;
var prefs=box.querySelector('.ck-prefs'),custBtn=box.querySelector('[data-ck="customize"]'),saveBtn=box.querySelector('[data-ck="save"]'),necBtn=box.querySelector('.ck-btns [data-ck="necessary"]');
var inA=box.querySelector('[data-ck-cat="analytics"]'),inM=box.querySelector('[data-ck-cat="marketing"]');
function read(){var m=D.cookie.match(/(?:^|;\s*)mh_consent=([^;]+)/);return m?decodeURIComponent(m[1]):'';}
function flags(v){return{a:v==='granted'||v==='analytics',m:v==='granted'||v==='marketing'};}
function value(a,m){return a&&m?'granted':(a?'analytics':(m?'marketing':'denied'));}
function apply(v){
 var f=flags(v),A=f.a?'granted':'denied',M=f.m?'granted':'denied';
 D.cookie='mh_consent='+v+';path=/;max-age=31536000;SameSite=Lax'+(location.protocol==='https:'?';Secure':'');
 if(W.gtag){W.gtag('consent','update',{analytics_storage:A,ad_storage:M,ad_user_data:M,ad_personalization:M});}
 if(W.fbq){W.fbq('consent',f.m?'grant':'revoke');}
 try{D.dispatchEvent(new CustomEvent('mh:consent',{detail:{value:v,analytics:f.a,marketing:f.m}}));}catch(e){}
 hide();
}
function setPanel(open){prefs.hidden=!open;custBtn.setAttribute('aria-expanded',open?'true':'false');saveBtn.hidden=!open;necBtn.hidden=open;}
function show(openPanel){
 var f=flags(read());inA.checked=f.a;inM.checked=f.m;setPanel(!!openPanel);
 box.hidden=false;requestAnimationFrame(function(){requestAnimationFrame(function(){box.classList.add('is-in');});});
}
function hide(){box.classList.remove('is-in');setTimeout(function(){box.hidden=true;},450);}
box.addEventListener('click',function(e){
 var b=e.target.closest('[data-ck]');if(!b)return;
 var k=b.getAttribute('data-ck');
 if(k==='customize'){setPanel(prefs.hidden);return;}
 if(k==='all'){apply('granted');return;}
 if(k==='necessary'){apply('denied');return;}
 if(k==='save'){apply(value(inA.checked,inM.checked));}
});
/* Public helpers: mhConsent(true|false|'granted'|'analytics'|'marketing'|'denied'), mhCookieSettings() */
W.mhConsent=function(v){apply(v===true?'granted':(v===false?'denied':String(v)));};
W.mhCookieSettings=function(){show(true);};
D.addEventListener('click',function(e){var t=e.target.closest('[data-mh-cookie-settings]');if(t){e.preventDefault();show(true);}});
if(read())return;
/* First visit: wait for the home page curtain intro to finish */
if(D.documentElement.classList.contains('mh-intro-on')&&D.getElementById('mh-intro')){D.addEventListener('mh:intro:done',function(){setTimeout(function(){show(false);},400);},{once:true});}
else{setTimeout(function(){show(false);},800);}
})();
</script>
	<?php
}
