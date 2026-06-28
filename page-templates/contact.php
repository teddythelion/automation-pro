<?php
/**
 * Template Name: Contact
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

.page-hero{position:relative;z-index:1;padding:140px 48px 72px;text-align:center}
.page-hero h1{font-size:clamp(38px,5.5vw,64px);font-weight:900;letter-spacing:-0.035em;line-height:1.06;margin-bottom:20px}
.page-hero p{font-size:18px;color:var(--body);max-width:560px;margin:0 auto;line-height:1.75}

/* Options grid */
.options{position:relative;z-index:1;padding:72px 0}
.opt-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:64px}
.opt-card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:32px;transition:border-color .2s,transform .2s;display:flex;flex-direction:column}
.opt-card:hover{border-color:var(--border-hi);transform:translateY(-2px)}
.opt-card.hi{border-color:rgba(74,142,255,0.35)}
.opt-icon{font-size:22px;width:48px;height:48px;background:rgba(74,142,255,0.1);border:1px solid rgba(74,142,255,0.18);border-radius:12px;display:grid;place-items:center;margin-bottom:18px}
.opt-card h3{font-size:17px;font-weight:800;letter-spacing:-0.02em;margin-bottom:8px}
.opt-card p{font-size:14px;color:var(--body);line-height:1.7;margin-bottom:20px;flex:1}
.opt-label{font-family:var(--mono);font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:8px}
.btn-p{background:var(--accent);color:#fff;padding:11px 22px;border-radius:9px;font-weight:700;font-size:14px;text-decoration:none;transition:background .2s,transform .15s;display:inline-flex;align-items:center;gap:7px;width:fit-content}
.btn-p:hover{background:var(--accent-hi);transform:translateY(-2px)}
.btn-s{background:transparent;color:var(--body);padding:11px 22px;border-radius:9px;font-weight:600;font-size:14px;text-decoration:none;border:1px solid var(--border);transition:all .2s;display:inline-flex;align-items:center;gap:7px;width:fit-content}
.btn-s:hover{border-color:rgba(255,255,255,0.22);color:var(--txt);transform:translateY(-2px)}

/* Main form */
.form-section{position:relative;z-index:1;padding:72px 0;border-top:1px solid var(--border)}
.form-inner{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:start}
.form-side h2{font-size:clamp(26px,3vw,36px);font-weight:900;letter-spacing:-0.025em;line-height:1.18;margin-bottom:14px}
.form-side p{font-size:15px;color:var(--body);line-height:1.8;margin-bottom:28px}
.promise-list{list-style:none;display:flex;flex-direction:column;gap:10px}
.promise-list li{display:flex;align-items:flex-start;gap:10px;font-size:14px;color:var(--body)}
.chk{color:var(--accent);font-weight:700;flex-shrink:0;margin-top:1px}

.contact-form{display:flex;flex-direction:column;gap:14px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-field{display:flex;flex-direction:column;gap:6px}
.form-label{font-size:12px;font-weight:600;color:var(--muted);letter-spacing:.04em;text-transform:uppercase}
.form-input{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:13px 16px;font-size:14px;color:var(--txt);font-family:var(--sans);outline:none;transition:border-color .2s;resize:vertical}
.form-input:focus{border-color:var(--border-hi)}
.form-input::placeholder{color:var(--muted)}
.radio-group{display:flex;flex-direction:column;gap:8px}
.radio-opt{display:flex;align-items:center;gap:10px;padding:11px 14px;background:var(--card);border:1px solid var(--border);border-radius:9px;cursor:pointer;transition:border-color .2s;font-size:14px;color:var(--body)}
.radio-opt:has(input:checked){border-color:var(--border-hi);color:var(--txt)}
.radio-opt input{accent-color:var(--accent)}
.submit-btn{background:var(--accent);color:#fff;padding:14px 28px;border-radius:10px;font-weight:700;font-size:15px;border:none;cursor:pointer;font-family:var(--sans);transition:background .2s,transform .15s;display:flex;align-items:center;justify-content:center;gap:8px}
.submit-btn:hover{background:var(--accent-hi);transform:translateY(-2px)}

footer{position:relative;z-index:1;border-top:1px solid var(--border);padding:22px 48px;display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:13px}
footer a{color:var(--muted);text-decoration:none;transition:color .2s}
footer a:hover{color:var(--txt)}
.foot-links{display:flex;gap:24px}

@media(max-width:860px){
  .opt-grid,.form-inner{grid-template-columns:1fr}
  .field-row{grid-template-columns:1fr}
  .wrap{padding:0 24px}
  .page-hero{padding:120px 24px 56px}
  nav{padding:0 24px}
  footer{padding:20px 24px;flex-direction:column;gap:12px;text-align:center}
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
    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="active">Contact</a></li>
  </ul>
</nav>

<div class="page-hero">
  <p class="eyebrow">Let&rsquo;s Talk</p>
  <h1>No pitch.<br><span class="grad">Just an honest conversation.</span></h1>
  <p>Pick the option that fits where you are right now. All of them start the same way: you tell us what&rsquo;s going on, we tell you what&rsquo;s possible.</p>
</div>

<div class="options">
  <div class="wrap">
    <div class="opt-grid">
      <div class="opt-card fade-up">
        <div class="opt-icon">&#x1F50D;</div>
        <div class="opt-label">Free &middot; No commitment</div>
        <h3>Free Site &amp; Workflow Assessment</h3>
        <p>Drop your email and your website. We review your current setup and come back with a straight answer about where AI creates real value for your specific business.</p>
        <a href="#assessment" class="btn-s">Get the Assessment &darr;</a>
      </div>
      <div class="opt-card hi fade-up" style="transition-delay:.1s">
        <div class="opt-icon">&#x1F4CB;</div>
        <div class="opt-label">Recommended First Step</div>
        <h3>Book a Workflow Audit</h3>
        <p>A focused session where we map your operations, find the friction, and build out a concrete AI roadmap with real ROI projections. Half the work done before you spend a dollar.</p>
        <a href="#contact-form" class="btn-p">Book the Audit &rarr;</a>
      </div>
      <div class="opt-card fade-up" style="transition-delay:.2s">
        <div class="opt-icon">&#x1F4AC;</div>
        <div class="opt-label">Already know what you need?</div>
        <h3>Start a Project</h3>
        <p>Have a specific automation, integration, or build in mind? Tell us what you&rsquo;re trying to do and we&rsquo;ll tell you how we&rsquo;d approach it and what it would take.</p>
        <a href="#contact-form" class="btn-s">Send a Message &darr;</a>
      </div>
    </div>

    <!-- Quick assessment -->
    <div class="opt-card fade-up" id="assessment" style="max-width:580px;margin:0 auto">
      <div class="opt-label" style="margin-bottom:14px">Free Site Assessment</div>
      <h3 style="font-size:20px;margin-bottom:10px">Drop your info &mdash; we&rsquo;ll do the rest.</h3>
      <p style="font-size:14px;color:var(--body);margin-bottom:20px">We&rsquo;ll review your website and current operations and send back a genuine assessment of where AI automation could move the needle for you. No sales call required to get it.</p>
      <form style="display:flex;flex-direction:column;gap:12px" action="mailto:hello@ailaboratory.site" method="get">
        <input class="form-input" type="email" name="email" placeholder="Your email address" required>
        <input class="form-input" type="url" name="website" placeholder="Your website (e.g. yourbusiness.com)">
        <button type="submit" class="submit-btn">Send My Info &rarr;</button>
      </form>
    </div>
  </div>
</div>

<div class="form-section" id="contact-form">
  <div class="wrap">
    <div class="form-inner">
      <div class="form-side fade-up">
        <p class="eyebrow">Get in Touch</p>
        <h2>Tell us what you&rsquo;re working with.</h2>
        <p>The more context you give us, the more useful the first conversation will be. We read every message and respond within one business day.</p>
        <ul class="promise-list">
          <li><span class="chk">&#10003;</span>Real response from a real person &mdash; not a bot or a VA</li>
          <li><span class="chk">&#10003;</span>First conversation is free and always honest</li>
          <li><span class="chk">&#10003;</span>We&rsquo;ll tell you if we&rsquo;re not the right fit</li>
          <li><span class="chk">&#10003;</span>No pressure to commit to anything</li>
        </ul>
      </div>
      <div class="fade-up" style="transition-delay:.12s">
        <form class="contact-form" action="mailto:hello@ailaboratory.site" method="get">
          <div class="field-row">
            <div class="form-field">
              <label class="form-label">Name</label>
              <input class="form-input" type="text" name="name" placeholder="Your name" required>
            </div>
            <div class="form-field">
              <label class="form-label">Email</label>
              <input class="form-input" type="email" name="email" placeholder="you@company.com" required>
            </div>
          </div>
          <div class="form-field">
            <label class="form-label">Website or Business</label>
            <input class="form-input" type="text" name="business" placeholder="yourcompany.com or business name">
          </div>
          <div class="form-field">
            <label class="form-label">What are you looking for?</label>
            <div class="radio-group">
              <label class="radio-opt"><input type="radio" name="intent" value="audit"> Free workflow audit &mdash; I want to know where AI fits</label>
              <label class="radio-opt"><input type="radio" name="intent" value="build"> I have a specific build or automation in mind</label>
              <label class="radio-opt"><input type="radio" name="intent" value="contentfactory"> I&rsquo;m interested in ContentFactory</label>
              <label class="radio-opt"><input type="radio" name="intent" value="general"> General question or something else</label>
            </div>
          </div>
          <div class="form-field">
            <label class="form-label">Tell us more</label>
            <textarea class="form-input" name="message" rows="5" placeholder="What does your business do? What problem are you trying to solve? The more detail, the better the first conversation."></textarea>
          </div>
          <button type="submit" class="submit-btn">Send Message &rarr;</button>
        </form>
      </div>
    </div>
  </div>
</div>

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


