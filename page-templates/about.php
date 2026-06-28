<?php
/**
 * Template Name: About
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<?php wp_head(); ?>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#07080f;--card:#0d1120;--border:rgba(255,255,255,0.07);--border-hi:rgba(74,142,255,0.35);
  --txt:#f1f5f9;--muted:#64748b;--body:#94a3b8;--accent:#4a8eff;--accent-hi:#6ba3ff;
  --sans:'Inter',system-ui,sans-serif;--mono:'JetBrains Mono',monospace;
}
html{scroll-behavior:smooth}
body{font-family:var(--sans);background:var(--bg);color:var(--txt);overflow-x:hidden;line-height:1.6}
body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(rgba(255,255,255,0.085) 1px,transparent 1px);background-size:28px 28px;pointer-events:none;z-index:0}
nav{position:fixed;top:0;left:0;right:0;z-index:200;height:62px;display:flex;align-items:center;justify-content:space-between;padding:0 48px;background:rgba(7,8,15,0.88);backdrop-filter:blur(14px);border-bottom:1px solid var(--border)}
.logo{display:flex;align-items:center;text-decoration:none}
.logo img{height:38px;width:auto;display:block}
.nav-ul{display:flex;align-items:center;gap:4px;list-style:none}
.nav-ul a{padding:7px 16px;font-size:14px;color:var(--body);text-decoration:none;border-radius:8px;transition:color .2s,background .2s;font-weight:500}
.nav-ul a:hover,.nav-ul a.active{color:var(--txt);background:rgba(255,255,255,0.05)}
.wrap{max-width:1100px;margin:0 auto;padding:0 48px}
.eyebrow{font-size:11px;letter-spacing:.13em;text-transform:uppercase;color:var(--accent);font-weight:700;margin-bottom:14px}
.grad{background:linear-gradient(90deg,#4a8eff 0%,#a855f7 55%,#ec4899 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}

/* Page hero */
.page-hero{position:relative;z-index:1;padding:140px 48px 80px;text-align:center}
.page-hero h1{font-size:clamp(38px,5.5vw,68px);font-weight:900;letter-spacing:-0.035em;line-height:1.06;margin-bottom:20px}
.page-hero p{font-size:18px;color:var(--body);max-width:600px;margin:0 auto;line-height:1.75}

/* Story section */
.story{position:relative;z-index:1;padding:80px 0}
.story-inner{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start}
.story-text h2{font-size:clamp(26px,3.2vw,38px);font-weight:900;letter-spacing:-0.025em;line-height:1.15;margin-bottom:20px}
.story-text p{font-size:15px;color:var(--body);line-height:1.8;margin-bottom:16px}
.story-text p:last-child{margin-bottom:0}
.story-stat{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;margin-bottom:16px;transition:border-color .2s}
.story-stat:hover{border-color:var(--border-hi)}
.stat-num{font-size:38px;font-weight:900;letter-spacing:-0.04em;margin-bottom:4px}
.stat-label{font-size:13px;color:var(--body)}

/* Who section */
.who{position:relative;z-index:1;padding:80px 0;border-top:1px solid var(--border)}
.who-inner{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start}
.who h2{font-size:clamp(26px,3.2vw,38px);font-weight:900;letter-spacing:-0.025em;line-height:1.15;margin-bottom:20px}
.who p{font-size:15px;color:var(--body);line-height:1.8;margin-bottom:16px}
.cred-list{list-style:none;display:flex;flex-direction:column;gap:12px;margin-top:8px}
.cred-list li{display:flex;align-items:flex-start;gap:12px;font-size:14px;color:var(--body);line-height:1.55}
.cred-dot{width:6px;height:6px;background:var(--accent);border-radius:50%;flex-shrink:0;margin-top:6px}

/* Philosophy callout */
.callout{position:relative;z-index:1;padding:80px 0;border-top:1px solid var(--border)}
.callout-card{background:var(--card);border:1px solid var(--border-hi);border-radius:20px;padding:48px;text-align:center}
.callout-card h2{font-size:clamp(24px,3vw,34px);font-weight:900;letter-spacing:-0.025em;line-height:1.18;margin-bottom:16px}
.callout-card p{font-size:16px;color:var(--body);max-width:640px;margin:0 auto;line-height:1.8}

/* CTA */
.cta-section{position:relative;z-index:1;padding:96px 0;text-align:center;border-top:1px solid var(--border)}
.cta-glow{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:600px;height:280px;background:radial-gradient(ellipse,rgba(74,142,255,0.06) 0%,transparent 70%);pointer-events:none}
.cta-section h2{font-size:clamp(28px,3.5vw,44px);font-weight:900;letter-spacing:-0.03em;margin-bottom:14px}
.cta-section p{font-size:16px;color:var(--body);max-width:500px;margin:0 auto 36px;line-height:1.75}
.cta-row{display:flex;gap:12px;flex-wrap:wrap;justify-content:center}
.btn-p{background:var(--accent);color:#fff;padding:13px 30px;border-radius:10px;font-weight:700;font-size:15px;text-decoration:none;transition:background .2s,transform .15s;display:inline-flex;align-items:center;gap:8px}
.btn-p:hover{background:var(--accent-hi);transform:translateY(-2px)}
.btn-s{background:transparent;color:var(--body);padding:13px 30px;border-radius:10px;font-weight:600;font-size:15px;text-decoration:none;border:1px solid var(--border);transition:all .2s}
.btn-s:hover{border-color:rgba(255,255,255,0.22);color:var(--txt);transform:translateY(-2px)}

/* Assessment form */
.assess-form{display:flex;flex-direction:column;gap:12px;max-width:420px;margin:0 auto 24px;text-align:left}
.assess-form input{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:13px 16px;font-size:14px;color:var(--txt);font-family:var(--sans);outline:none;transition:border-color .2s}
.assess-form input:focus{border-color:var(--border-hi)}
.assess-form input::placeholder{color:var(--muted)}

footer{position:relative;z-index:1;border-top:1px solid var(--border);padding:22px 48px;display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:13px}
footer a{color:var(--muted);text-decoration:none;transition:color .2s}
footer a:hover{color:var(--txt)}
.foot-links{display:flex;gap:24px}

@media(max-width:860px){
  .story-inner,.who-inner{grid-template-columns:1fr}
  .wrap{padding:0 24px}
  .page-hero{padding:120px 24px 60px}
  nav{padding:0 24px}
  footer{padding:20px 24px;flex-direction:column;gap:12px;text-align:center}
  .foot-links{gap:16px}
}
.fade-up{opacity:0;transform:translateY(28px);transition:opacity .7s cubic-bezier(.25,.8,.25,1),transform .7s cubic-bezier(.25,.8,.25,1)}
.fade-up.visible{opacity:1;transform:none}
</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav>
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
    <img src="/wp-content/themes/automation-pro/assets/logo.svg" alt="Delion AI Labs" height="38">
  </a>
  <ul class="nav-ul">
    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="active">About</a></li>
    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
  </ul>
</nav>

<div class="page-hero">
  <p class="eyebrow">About Delion</p>
  <h1>The businesses that win<br>the next decade are<br><span class="grad">building with AI right now.</span></h1>
  <p>Most won&rsquo;t. Not because they don&rsquo;t want to &mdash; because they don&rsquo;t have someone who actually knows how. That&rsquo;s the gap Delion fills.</p>
</div>

<div class="story">
  <div class="wrap">
    <div class="story-inner">
      <div class="story-text fade-up">
        <p class="eyebrow">What&rsquo;s Actually at Stake</p>
        <h2>Your competitors are already automating. The question is how far behind you&rsquo;ll let them get.</h2>
        <p>A regional logistics company was running three full-time employees on data entry, report generation, and invoice reconciliation. Manual processes. Spreadsheets. Bottlenecks at every handoff. Nothing talked to anything else.</p>
        <p>Ninety days after an AI integration: those three roles were redeployed to revenue-generating work. The data entry was gone. Reports generated themselves. Invoice reconciliation ran overnight without a human in the loop.</p>
        <p>The result wasn&rsquo;t just efficiency &mdash; it was compounding. With three people now focused on growth instead of maintenance, they closed 40% more accounts the following quarter. The automation paid for itself in six weeks. Everything after that was margin.</p>
        <p>That&rsquo;s not a sales story. That&rsquo;s what happens when AI is implemented by someone who understands both the technology and the business problem it&rsquo;s solving.</p>
      </div>
      <div class="fade-up" style="transition-delay:.15s">
        <div class="story-stat">
          <div class="stat-num grad">40%</div>
          <div class="stat-label">More accounts closed the quarter after automation &mdash; same team, redirected focus</div>
        </div>
        <div class="story-stat">
          <div class="stat-num grad">6 weeks</div>
          <div class="stat-label">Time to ROI &mdash; the automation paid for itself before month two</div>
        </div>
        <div class="story-stat">
          <div class="stat-num grad">3 FTEs</div>
          <div class="stat-label">Shifted from maintenance work to growth work &mdash; no layoffs, more output</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="who">
  <div class="wrap">
    <div class="who-inner">
      <div class="fade-up">
        <p class="eyebrow">Who We Are</p>
        <h2>Not a startup that discovered AI last year.</h2>
        <p>Delion is built on 14 years of production software development and AI integrations that started before most of the industry was paying attention &mdash; back when there was one model, one API, and almost nobody using it.</p>
        <p>The founder holds a Bachelor&rsquo;s in Computer Science and has built production systems for organizations that cannot afford failure &mdash; enterprise hospitality groups, public school districts, and clinical healthcare environments. That background shapes how we build: methodically, with real accountability, and with a bias toward things that actually work.</p>
        <p>ContentFactory &mdash; a live AI video creation platform running at scale &mdash; exists because we built it ourselves. It&rsquo;s the standard of quality we bring to every client engagement.</p>
      </div>
      <div class="fade-up" style="transition-delay:.15s">
        <p class="eyebrow" style="margin-bottom:20px">Experience that matters</p>
        <ul class="cred-list">
          <li><span class="cred-dot"></span>14 years of production software across web, mobile, data, and AI</li>
          <li><span class="cred-dot"></span>CS degree &mdash; mathematical foundation, not just tutorial knowledge</li>
          <li><span class="cred-dot"></span>AI integrations since the first public API &mdash; before the industry caught up</li>
          <li><span class="cred-dot"></span>Enterprise IT, network administration, and data systems at scale</li>
          <li><span class="cred-dot"></span>Clinical healthcare technology &mdash; high-stakes environments where errors aren&rsquo;t an option</li>
          <li><span class="cred-dot"></span>Full stack: React, Svelte, Next.js, Node, Python, Kotlin, Firebase, and beyond</li>
          <li><span class="cred-dot"></span>Founder of ContentFactory &mdash; live AI video platform at contentfactory.studio</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="callout">
  <div class="wrap">
    <div class="callout-card fade-up">
      <p class="eyebrow" style="margin-bottom:16px">The Delion Philosophy</p>
      <h2>We don&rsquo;t hand you an API key<br>and call it <span class="grad">automation.</span></h2>
      <p>Real AI integration means understanding your actual workflows, finding where the friction lives, and building something that removes it permanently &mdash; not a demo, not a prototype, not a proof of concept that never ships. When we&rsquo;re done, it runs. You focus on growth. The machine handles the rest.</p>
    </div>
  </div>
</div>

<section class="cta-section" id="contact">
  <div class="cta-glow"></div>
  <p class="eyebrow" style="position:relative;z-index:1">Free Assessment</p>
  <h2 style="position:relative;z-index:1">Find out exactly where<br>AI fits in your business.</h2>
  <p style="position:relative;z-index:1">Drop your email and website below. We&rsquo;ll review your site and current operations and come back with a straight answer: here&rsquo;s what AI can do for you, here&rsquo;s what it can&rsquo;t, and here&rsquo;s what it would look like. No pitch. No obligation.</p>
  <form class="assess-form" style="position:relative;z-index:1" action="mailto:hello@ailaboratory.site" method="get">
    <input type="email" name="email" placeholder="Your email address" required>
    <input type="url" name="website" placeholder="Your website URL">
    <button type="submit" class="btn-p" style="justify-content:center">Get My Free Assessment &rarr;</button>
  </form>
  <div class="cta-row" style="position:relative;z-index:1">
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-s">Schedule a Consult Instead</a>
  </div>
</section>

<footer>
  <span>&copy; 2026 Delion &middot; AI Labs</span>
  <div class="foot-links">
    <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a>
    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a>
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
  </div>
</footer>

<script>
const io = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('visible'); io.unobserve(e.target); } });
}, {threshold: 0.12});
document.querySelectorAll('.fade-up').forEach(el => io.observe(el));
</script>
<?php wp_footer(); ?>
</body>
</html>



