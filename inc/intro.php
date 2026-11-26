<?php
/**
 * Home page curtain intro.
 *
 * Maroon & gold curtains with an "Enter" card over the home page.
 * - Click "Enter" (or press Enter / Esc) → curtains open straight away.
 * - No click → curtains open automatically after N seconds (default 4).
 * - The home page loads behind the curtain, so there is no redirect / second page load.
 * - Shown once per browser session by default.
 *
 * Settings: Appearance → Customize → Theme Options → Home – Curtain Intro.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Should the intro run on this request?
 *
 * @return bool
 */
function mh_intro_enabled() {
	if ( ! mh_opt( 'intro_enable' ) || is_admin() || is_customize_preview() || wp_doing_ajax() ) {
		return false;
	}
	if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) || isset( $_GET['s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return is_front_page() && ! is_paged();
}

/**
 * Auto-open delay in milliseconds (2–10 seconds).
 *
 * @return int
 */
function mh_intro_delay() {
	$s = (int) mh_opt( 'intro_seconds' );
	if ( $s < 2 ) {
		$s = 4;
	}
	return min( 10, $s ) * 1000;
}

add_action( 'wp_head', 'mh_intro_head', 1 );
/**
 * Early class on <html> (prevents the home page flashing before the curtain) + styles.
 */
function mh_intro_head() {
	if ( ! mh_intro_enabled() ) {
		return;
	}
	$every = mh_opt( 'intro_every_visit' ) ? 'true' : 'false';
	?>
<script>
(function(){var every=<?php echo $every; // phpcs:ignore ?>,seen=false;try{var t=+localStorage.getItem('mh_intro_seen_at')||0;seen=!every&&(sessionStorage.getItem('mh_intro_seen')==='1'||(Date.now()-t)<6048e5);}catch(e){}document.documentElement.classList.add(seen?'mh-intro-skip':'mh-intro-on');})();
</script>
<style id="mh-intro-css">
html.mh-intro-skip #mh-intro{display:none!important}
html.mh-intro-on,html.mh-intro-on body{overflow:hidden!important}
#mh-intro{--mi-maroon:#6B1E2E;--mi-deep:#2a070d;--mi-gold:#B8913A;--mi-gold-soft:#EAD8B3;--mi-ivory:#FAF6EE;position:fixed;inset:0;z-index:2147483000;display:flex;align-items:center;justify-content:center;overflow:hidden;background:#1c0408;font-family:'Plus Jakarta Sans',system-ui,sans-serif;transition:background-color .8s ease .25s,opacity .7s ease}
#mh-intro.is-open{background-color:transparent;pointer-events:none}
#mh-intro.is-gone{opacity:0}
.mi-curtain{position:absolute;top:0;bottom:0;width:50.5%;z-index:1;background:linear-gradient(180deg,rgba(0,0,0,.55) 0%,rgba(0,0,0,0) 22%,rgba(0,0,0,0) 70%,rgba(0,0,0,.6) 100%),repeating-linear-gradient(90deg,#33050f 0,#5e1424 18px,#8e2537 30px,#a8364a 34px,#8e2537 38px,#5e1424 50px,#33050f 68px);transition:transform 1.6s cubic-bezier(.77,0,.18,1);will-change:transform}
.mi-curtain--l{left:0}.mi-curtain--r{right:0}
.mi-curtain::after{content:'';position:absolute;top:0;bottom:0;width:6px;background:linear-gradient(90deg,#6d5014,var(--mi-gold-soft),#6d5014);box-shadow:0 0 18px rgba(184,145,58,.45)}
.mi-curtain--l::after{right:0}.mi-curtain--r::after{left:0}
#mh-intro.is-open .mi-curtain--l{transform:translateX(-104%)}
#mh-intro.is-open .mi-curtain--r{transform:translateX(104%)}
.mi-valance{position:absolute;top:0;left:0;right:0;height:58px;z-index:3;background:linear-gradient(180deg,var(--mi-deep),var(--mi-maroon));border-bottom:3px solid var(--mi-gold);box-shadow:0 10px 28px rgba(0,0,0,.55);transition:transform 1.3s cubic-bezier(.77,0,.18,1) .25s}
.mi-valance::after{content:'';position:absolute;left:0;right:0;top:100%;height:12px;background:repeating-linear-gradient(90deg,var(--mi-gold) 0 2px,transparent 2px 7px);opacity:.85}
#mh-intro.is-open .mi-valance{transform:translateY(calc(-100% - 20px))}
.mi-glow{position:absolute;inset:0;z-index:2;pointer-events:none;background:radial-gradient(ellipse at 50% 50%,rgba(255,200,140,.16),rgba(0,0,0,0) 55%);transition:opacity .6s ease}
.mi-sparkles{position:absolute;inset:0;z-index:2;pointer-events:none;transition:opacity .6s ease}
#mh-intro.is-open .mi-glow,#mh-intro.is-open .mi-sparkles{opacity:0}
.mi-sparkles span{position:absolute;border-radius:50%;background:#f3dfae;box-shadow:0 0 6px 1px rgba(243,223,174,.7);opacity:0;animation:mi-twinkle linear infinite}
@keyframes mi-twinkle{0%{opacity:0;transform:translateY(0)}20%{opacity:.9}80%{opacity:.5}100%{opacity:0;transform:translateY(-70px)}}
.mi-card{position:relative;z-index:4;width:min(500px,calc(100% - 32px));padding:46px 34px 34px;text-align:center;border-radius:28px;background:linear-gradient(160deg,rgba(107,30,46,.95),rgba(36,6,12,.97));border:1px solid rgba(184,145,58,.4);box-shadow:0 30px 80px rgba(0,0,0,.55),inset 0 1px 0 rgba(255,255,255,.06);opacity:0;transform:translateY(24px) scale(.97);animation:mi-in 1s .3s cubic-bezier(.2,.8,.2,1) forwards}
.mi-card::before{content:'';position:absolute;bottom:100%;left:50%;width:1px;height:100vh;background:linear-gradient(180deg,rgba(184,145,58,0),rgba(184,145,58,.7))}
#mh-intro.is-open .mi-card{animation:mi-out .55s ease forwards}
@keyframes mi-in{to{opacity:1;transform:none}}
@keyframes mi-out{from{opacity:1;transform:none}to{opacity:0;transform:translateY(-10px) scale(.94)}}
.mi-logo{position:relative;width:88px;height:88px;margin:0 auto 22px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:radial-gradient(circle at 35% 30%,#5a1222,#1a0306);border:1px solid rgba(184,145,58,.6);box-shadow:0 8px 24px rgba(0,0,0,.5)}
.mi-logo::after{content:'';position:absolute;inset:-8px;border-radius:50%;border:1px dashed rgba(184,145,58,.55);animation:mi-spin 18s linear infinite}
@keyframes mi-spin{to{transform:rotate(360deg)}}
.mi-logo img{max-width:62%;max-height:62%;object-fit:contain}
.mi-mono{font-family:'Cinzel',Georgia,serif;font-weight:600;font-size:26px;letter-spacing:.08em;color:var(--mi-gold-soft)}
.mi-badge{display:inline-block;padding:7px 18px;margin-bottom:20px;border-radius:999px;border:1px solid rgba(184,145,58,.5);background:rgba(184,145,58,.1);color:var(--mi-gold-soft);font-family:'Cinzel',Georgia,serif;font-size:12px;font-weight:600;letter-spacing:.3em;text-transform:uppercase}
.mi-title{margin:0 0 12px;font-family:'Cormorant Garamond',Georgia,serif;font-weight:600;font-size:clamp(34px,7vw,50px);line-height:1.1;color:var(--mi-ivory)}
.mi-title em{font-style:italic;color:var(--mi-gold-soft);background:linear-gradient(90deg,var(--mi-gold),var(--mi-gold)) no-repeat 0 92%/100% 2px;padding:0 2px}
.mi-sub{margin:0 0 26px;color:rgba(250,246,238,.72);font-size:14px;line-height:1.6}
.mi-enter{display:inline-flex;align-items:center;gap:10px;padding:14px 34px;border:0;border-radius:999px;cursor:pointer;background:linear-gradient(135deg,#fffaf1,#f0dcc6);color:var(--mi-maroon);font-family:'Plus Jakarta Sans',system-ui,sans-serif;font-size:12px;font-weight:700;letter-spacing:.24em;text-transform:uppercase;box-shadow:0 10px 26px rgba(0,0,0,.35);transition:transform .25s ease,box-shadow .25s ease}
.mi-enter:hover{transform:translateY(-2px);box-shadow:0 14px 32px rgba(0,0,0,.45)}
.mi-enter:focus-visible{outline:2px solid var(--mi-gold);outline-offset:4px}
.mi-enter svg{width:15px;height:15px;transition:transform .25s ease}
.mi-enter:hover svg{transform:translateX(3px)}
.mi-timer{width:130px;height:2px;margin:24px auto 8px;border-radius:2px;background:rgba(184,145,58,.22);overflow:hidden}
.mi-timer i{display:block;height:100%;width:0;background:var(--mi-gold)}
#mh-intro.is-ready .mi-timer i{animation:mi-bar linear forwards}
@keyframes mi-bar{to{width:100%}}
.mi-hint{font-size:11px;letter-spacing:.12em;color:rgba(250,246,238,.45)}
@media (max-width:480px){.mi-card{padding:38px 22px 28px;border-radius:22px}.mi-valance{height:44px}}
@media (prefers-reduced-motion:reduce){.mi-curtain,.mi-valance{transition-duration:.01s}.mi-card{animation-duration:.01s}.mi-sparkles,.mi-logo::after{display:none;animation:none}}
</style>
	<?php
}

add_action( 'wp_body_open', 'mh_intro_markup', 1 );
/**
 * Curtain markup + script, printed right after <body>.
 */
function mh_intro_markup() {
	static $done = false;
	if ( $done || ! mh_intro_enabled() ) {
		return;
	}
	$done = true;

	$name   = mh_brand_name();
	$emblem = mh_opt( 'brand_emblem' );
	$img    = '';
	if ( $emblem ) {
		$img = is_numeric( $emblem ) ? wp_get_attachment_image_url( (int) $emblem, 'medium' ) : $emblem;
	} elseif ( has_custom_logo() ) {
		$img = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'medium' );
	}
	$mono  = mh_opt( 'brand_monogram' ) ? mh_opt( 'brand_monogram' ) : 'NW';
	$delay = mh_intro_delay();
	?>
<div id="mh-intro" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $name ); ?>">
	<div class="mi-curtain mi-curtain--l" aria-hidden="true"></div>
	<div class="mi-curtain mi-curtain--r" aria-hidden="true"></div>
	<div class="mi-valance" aria-hidden="true"></div>
	<div class="mi-glow" aria-hidden="true"></div>
	<div class="mi-sparkles" aria-hidden="true"></div>

	<div class="mi-card">
		<div class="mi-logo">
			<?php if ( $img ) : ?>
				<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>">
			<?php else : ?>
				<span class="mi-mono"><?php echo esc_html( $mono ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( mh_opt( 'intro_badge' ) ) : ?>
			<span class="mi-badge"><?php echo esc_html( mh_opt( 'intro_badge' ) ); ?></span>
		<?php endif; ?>

		<h2 class="mi-title">
			<?php echo esc_html( mh_opt( 'intro_line1' ) ); ?><br>
			<?php if ( mh_opt( 'intro_highlight' ) ) : ?>
				<em><?php echo esc_html( mh_opt( 'intro_highlight' ) ); ?></em>
			<?php endif; ?>
			<?php echo esc_html( mh_opt( 'intro_line2' ) ); ?>
		</h2>

		<?php if ( mh_opt( 'intro_text' ) ) : ?>
			<p class="mi-sub"><?php echo esc_html( mh_opt( 'intro_text' ) ); ?></p>
		<?php endif; ?>

		<button type="button" class="mi-enter">
			<?php echo esc_html( mh_opt( 'intro_button' ) ? mh_opt( 'intro_button' ) : __( 'Enter', 'nesavu-weaves' ) ); ?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
		</button>

		<div class="mi-timer" aria-hidden="true"><i></i></div>
		<div class="mi-hint"><?php esc_html_e( 'Opening in', 'nesavu-weaves' ); ?> <span class="mi-count"><?php echo (int) ( $delay / 1000 ); ?></span>s</div>
	</div>
</div>
<script>
(function(){
var root=document.getElementById('mh-intro');if(!root)return;
var html=document.documentElement;
if(html.classList.contains('mh-intro-skip')){root.parentNode.removeChild(root);return;}
var AUTO=<?php echo (int) $delay; ?>,done=false,btn=root.querySelector('.mi-enter'),count=root.querySelector('.mi-count'),bar=root.querySelector('.mi-timer i');
var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var sp=root.querySelector('.mi-sparkles');
if(sp&&!reduce){for(var i=0;i<30;i++){var s=document.createElement('span'),z=(1+Math.random()*2.5).toFixed(1)+'px';s.style.width=z;s.style.height=z;s.style.left=(Math.random()*100)+'%';s.style.top=(Math.random()*100)+'%';s.style.animationDuration=(5+Math.random()*6).toFixed(2)+'s';s.style.animationDelay=(Math.random()*6).toFixed(2)+'s';sp.appendChild(s);}}
var secs=Math.round(AUTO/1000);
if(bar)bar.style.animationDuration=AUTO+'ms';
root.classList.add('is-ready');
var tick=setInterval(function(){secs--;if(count&&secs>0)count.textContent=secs;if(secs<=0)clearInterval(tick);},1000);
var timer=setTimeout(openIntro,AUTO);
function onKey(e){if(e.key==='Enter'||e.key==='Escape'){e.preventDefault();openIntro();}}
function openIntro(){
 if(done)return;done=true;
 clearTimeout(timer);clearInterval(tick);document.removeEventListener('keydown',onKey);
 try{sessionStorage.setItem('mh_intro_seen','1');localStorage.setItem('mh_intro_seen_at',String(Date.now()));}catch(e){}
 root.classList.add('is-open');
 setTimeout(function(){
  html.classList.remove('mh-intro-on');root.classList.add('is-gone');
  setTimeout(function(){if(root.parentNode)root.parentNode.removeChild(root);document.dispatchEvent(new CustomEvent('mh:intro:done'));},700);
 },reduce?300:1800);
}
btn.addEventListener('click',openIntro);
document.addEventListener('keydown',onKey);
try{btn.focus({preventScroll:true});}catch(e){}
})();
</script>
	<?php
}
