<?php
/**
 * Title: Hero Split
 * Slug: nitelite/hero
 * Categories: nitelite
 * Description: Split hero section with dark content on the left and light decorative element on the right.
 */
?>
<!-- wp:columns {"align":"full","style":{"spacing":{"blockGap":{"top":"0","left":"0"}},"dimensions":{"minHeight":"100vh"}}} -->
<div class="wp-block-columns alignfull" style="min-height:100vh">

<!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"color":{"background":"#0c0c0c"},"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<div class="wp-block-column is-vertically-aligned-center has-background" style="background-color:#0c0c0c;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);width:50%">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"ui-monospace, 'SF Mono', Menlo, Consolas, monospace","fontSize":"0.8125rem","letterSpacing":"0.05em","textTransform":"uppercase","fontWeight":"500"},"color":{"text":"#facc15"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
<p style="color:#facc15;font-size:0.8125rem;font-family:ui-monospace, 'SF Mono', Menlo, Consolas, monospace;font-weight:500;letter-spacing:0.05em;text-transform:uppercase;margin-bottom:var(--wp--preset--spacing--30)">macOS Menu Bar App</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"3.5rem","fontWeight":"800","letterSpacing":"-0.04em","lineHeight":"1.1"},"color":{"text":"#e5e5e5"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
<h1 class="wp-block-heading" style="color:#e5e5e5;font-size:3.5rem;font-weight:800;letter-spacing:-0.04em;line-height:1.1;margin-bottom:var(--wp--preset--spacing--30)">Two modes.<br>One <span style="color:#facc15">click</span>.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"color":{"text":"#999999"},"typography":{"fontSize":"1.125rem","lineHeight":"1.7"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<p style="color:#999999;font-size:1.125rem;line-height:1.7;margin-bottom:var(--wp--preset--spacing--40)">Nitelite toggles your Mac between dark and light mode from the menu bar. Built for designers and developers who live in both worlds.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"style":{"color":{"background":"#facc15","text":"#0c0c0c"},"border":{"radius":"0px"},"typography":{"fontWeight":"700","fontSize":"0.9375rem","letterSpacing":"0.02em"},"spacing":{"padding":{"top":"0.875rem","bottom":"0.875rem","left":"2rem","right":"2rem"}}}} -->
<div class="wp-block-button" style="font-size:0.9375rem;font-weight:700;letter-spacing:0.02em"><a class="wp-block-button__link has-text-color has-background" style="border-radius:0px;color:#0c0c0c;background-color:#facc15;padding-top:0.875rem;padding-bottom:0.875rem;padding-left:2rem;padding-right:2rem">Download Free</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%","style":{"color":{"background":"#f5f5f0"},"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<div class="wp-block-column has-background" style="background-color:#f5f5f0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);width:50%">

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"},"style":{"dimensions":{"minHeight":"100%"}}} -->
<div class="wp-block-group" style="min-height:100%">

<!-- wp:html -->
<div style="position:relative;width:240px;height:240px;margin:0 auto">
  <div style="position:absolute;top:0;left:0;width:240px;height:240px;border-radius:50%;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.15)">
    <div style="position:absolute;top:0;left:0;width:50%;height:100%;background:#0c0c0c"></div>
    <div style="position:absolute;top:0;right:0;width:50%;height:100%;background:#e5e5e5"></div>
  </div>
  <div style="position:absolute;top:50%;left:50%;width:24px;height:24px;background:#facc15;border-radius:50%;transform:translate(-50%,-50%);box-shadow:0 0 20px rgba(250,204,21,0.5)"></div>
</div>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->