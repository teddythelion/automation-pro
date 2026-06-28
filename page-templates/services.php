<?php
/**
 * Template Name: Services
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
.page-hero{position:relative;z-index:1;padding:140px 48px 80px;text-align:center}
.page-hero h1{font-size:clamp(38px,5.5vw,68px);font-weight:900;letter-spacing:-0.035em;line-height:1.06;margin-bottom:20px}
.page-hero p{font-size:18px;color:var(--body);max-width:600px;margin:0 auto;line-height:1.75}

/* Services grid */
.services{position:relative;z-index:1;padding:80px 0}
.svc-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
.svc-card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:36px;transition:border-color .2s,transform .2s}
.svc-card:hover{border-color:var(--border-hi);transform:translateY(-2px)}
.svc-card.hi{border-color:rgba(74,142,255,0.3)}
.svc-icon{font-size:24px;width:52px;height:52px;background:rgba(74,142,255,0.1);border:1px solid rgba(74,142,255,0.18);border-radius:14px;display:grid;place-items:center;margin-bottom:20px}
.svc-card h3{font-size:20px;font-weight:800;letter-spacing:-0.02em;margin-bottom:10px}
.svc-card p{font-size:14px;color:var(--body);line-height:1.72;margin-bottom:20px}
.svc-tags{display:flex;flex-wrap:wrap;gap:6px}
.tag{background:rgba(74,142,255,0.08);border:1px solid rgba(74,142,255,0.15);border-radius:100px;padding:4px 12px;font-size:11px;color:var(--accent);font-family:var(--mono);font-weight:500}

/* How it works â€” reuse the 3-step model */
.how{position:relative;z-index:1;padding:80px 0;border-top:1px solid var(--border)}
.how h2{font-size:clamp(28px,3.5vw,42px);font-weight:900;letter-spacing:-0.03em;margin-bottom:12px}
.how .sub{font-size:16px;color:var(--body);max-width:520px;line-height:1.75;margin-bottom:52px}
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.step{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;transition:border-color .2s}
.step:hover{border-color:var(--border-hi)}
.step.hi{border-color:rgba(74,142,255,0.35)}
.step-num{font-family:var(--mono);font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);margin-bottom:12px}
.step h3{font-size:17px;font-weight:800;letter-spacing:-0.02em;margin-bottom:10px}
.step p{font-size:14px;color:var(--body);line-height:1.7}

/* ContentFactory spotlight */
.spotlight{position:relative;z-index:1;padding:80px 0;border-top:1px solid var(--border)}
.spot-inner{background:var(--card);border:1px solid var(--border-hi);border-radius:24px;padding:52px;display:grid;grid-template-columns:1fr 1fr;gap:52px;align-items:center}
.spot-inner h2{font-size:clamp(24px,3vw,36px);font-weight:900;letter-spacing:-0.025em;line-height:1.18;margin-bottom:16px}
.spot-inner p{font-size:15px;color:var(--body);line-height:1.8;margin-bottom:20px}
.spot-feats{list-style:none;display:flex;flex-direction:column;gap:10px;margin-bottom:28px}
.spot-feats li{font-size:14px;color:var(--body);display:flex;align-items:flex-start;gap:10px}
.chk{color:var(--accent);font-weight:700;flex-shrink:0}
.btn-p{background:var(--accent);color:#fff;padding:13px 30px;border-radius:10px;font-weight:700;font-size:15px;text-decoration:none;transition:background .2s,transform .15s;display:inline-flex;align-items:center;gap:8px}
.btn-p:hover{background:var(--accent-hi);transform:translateY(-2px)}
.btn-s{background:transparent;color:var(--body);padding:13px 30px;border-radius:10px;font-weight:600;font-size:15px;text-decoration:none;border:1px solid var(--border);transition:all .2s}
.btn-s:hover{border-color:rgba(255,255,255,0.22);color:var(--txt);transform:translateY(-2px)}
.spot-visual{background:linear-gradient(140deg,#1a0533 0%,#4c1d95 35%,#7e22ce 65%,#be185d 100%);border-radius:16px;aspect-ratio:16/10;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px}
.spot-visual .mock-chrome{display:flex;gap:5px;margin-bottom:6px}
.spot-dot{width:8px;height:8px;border-radius:50%}
.spot-visual .url-bar{background:rgba(255,255,255,0.1);border-radius:4px;padding:3px 12px;font-family:var(--mono);font-size:11px;color:rgba(255,255,255,0.4)}

/* CTA */
.cta-section{position:relative;z-index:1;padding:96px 0;text-align:center;border-top:1px solid var(--border)}
.cta-glow{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:600px;height:280px;background:radial-gradient(ellipse,rgba(74,142,255,0.06) 0%,transparent 70%);pointer-events:none}
.cta-section h2{font-size:clamp(28px,3.5vw,44px);font-weight:900;letter-spacing:-0.03em;margin-bottom:14px}
.cta-section p{font-size:16px;color:var(--body);max-width:500px;margin:0 auto 36px;line-height:1.75}
.cta-row{display:flex;gap:12px;flex-wrap:wrap;justify-content:center}

footer{position:relative;z-index:1;border-top:1px solid var(--border);padding:22px 48px;display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:13px}
footer a{color:var(--muted);text-decoration:none;transition:color .2s}
footer a:hover{color:var(--txt)}
.foot-links{display:flex;gap:24px}

@media(max-width:860px){
  .svc-grid,.steps{grid-template-columns:1fr}
  .spot-inner{grid-template-columns:1fr}
  .wrap{padding:0 24px}
  .page-hero{padding:120px 24px 60px}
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
    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="active">Services</a></li>
    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
  </ul>
</nav>

<div class="page-hero">
  <p class="eyebrow">What We Do</p>
  <h1>AI that fits your business.<br><span class="grad">Not the other way around.</span></h1>
  <p>Off-the-shelf AI tools are built for the average use case. Your business isn&rsquo;t average. We build integrations around your actual workflows, your actual data, and your actual bottlenecks.</p>
</div>

<div class="services">
  <div class="wrap">
    <div class="svc-grid">
      <div class="svc-card hi fade-up">
        <div class="svc-icon">&#x1F916;</div>
        <h3>AI Automation &amp; Agentic Workflows</h3>
        <p>Custom AI agents designed around your specific bottlenecks. Data aggregation from every system you use, intelligent routing, document processing, and fully automated workflows that run &mdash; and improve &mdash; without constant oversight. This is the core of what we do.</p>
        <div class="svc-tags"><span class="tag">Agentic AI</span><span class="tag">Data Aggregation</span><span class="tag">Claude API</span><span class="tag">ETL Pipelines</span><span class="tag">Workflow Design</span></div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.1s">
        <div class="svc-icon">&#x1F517;</div>
        <h3>Systems Integration &amp; Data Architecture</h3>
        <p>Most businesses run on a patchwork of tools that don&rsquo;t talk to each other. We connect them &mdash; CRMs, databases, third-party APIs, legacy systems &mdash; into a unified data layer that feeds your AI stack and gives you a clear picture of what&rsquo;s actually happening in your business.</p>
        <div class="svc-tags"><span class="tag">API Integration</span><span class="tag">Firebase</span><span class="tag">MongoDB</span><span class="tag">Firestore</span><span class="tag">Data Pipelines</span></div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.15s">
        <div class="svc-icon">&#x1F4BB;</div>
        <h3>Full-Stack Web &amp; App Development</h3>
        <p>When you need software built &mdash; not just integrated &mdash; we build it. React, Svelte, Next.js, Node, Python, Kotlin, Android. 14 years across the stack means one person understands your entire system, which means faster builds, fewer misunderstandings, and nothing lost in translation between a front-end dev and a back-end dev who don&rsquo;t communicate.</p>
        <div class="svc-tags"><span class="tag">React</span><span class="tag">Next.js</span><span class="tag">Svelte</span><span class="tag">Node</span><span class="tag">Python</span><span class="tag">Kotlin</span></div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.2s">
        <div class="svc-icon">&#x1F4CA;</div>
        <h3>Workflow Audit &amp; AI Readiness Assessment</h3>
        <p>Not sure where AI fits in your business? Start here. We map your current operations, find where time and money are leaking, and give you a straight answer: here&rsquo;s where AI helps, here&rsquo;s where it doesn&rsquo;t, and here&rsquo;s what the ROI looks like. No obligation. Half the work, free.</p>
        <div class="svc-tags"><span class="tag">Process Mapping</span><span class="tag">ROI Analysis</span><span class="tag">Strategy</span><span class="tag">Free to Start</span></div>
      </div>
    </div>
  </div>
</div>

<div class="how">
  <div class="wrap">
    <p class="eyebrow">Our Model</p>
    <h2>See the value first.<br>Then we talk money.</h2>
    <p class="sub">We&rsquo;re confident enough in what we build to show you half of it before you commit to anything. That&rsquo;s not a promotion &mdash; it&rsquo;s how we work.</p>
    <div class="steps">
      <div class="step fade-up">
        <div class="step-num">Step 01</div>
        <h3>One honest conversation</h3>
        <p>Tell us what your business does, where the friction is, and what you&rsquo;ve already tried. We map the opportunity and tell you exactly what AI can realistically do for you. Free. No commitment.</p>
      </div>
      <div class="step hi fade-up" style="transition-delay:.1s">
        <div class="step-num">Step 02 &mdash; Where trust is built</div>
        <h3>We build half of it</h3>
        <p>A real, functional proof-of-concept in your actual environment. Not a demo video. Not a slide deck. Working software that shows you what the finished system will do. You see results before you spend anything.</p>
      </div>
      <div class="step fade-up" style="transition-delay:.2s">
        <div class="step-num">Step 03</div>
        <h3>Then we scope the rest</h3>
        <p>If you like what you see, we scope the full build around what your business actually needs. No fixed packages. Priced to the problem, not a menu. Ongoing support available.</p>
      </div>
    </div>
  </div>
</div>

<div class="spotlight">
  <div class="wrap">
    <div class="spot-inner fade-up">
      <div>
        <p class="eyebrow">Live Product</p>
        <h2>ContentFactory &mdash; proof of what we build.</h2>
        <p>We didn&rsquo;t just learn the AI stack theoretically. We built a production platform on top of it. ContentFactory is a fully self-funded AI video creation tool &mdash; Veo-powered, with a 3D reference workflow, one-shot pipeline, and a built-in prompt coach that makes it more intuitive than anything else on the market, including Google Flow.</p>
        <ul class="spot-feats">
          <li><span class="chk">&#10003;</span>Idea to ready-to-ship video in minutes</li>
          <li><span class="chk">&#10003;</span>3D scene reference for accurate AI generation</li>
          <li><span class="chk">&#10003;</span>Free to start &mdash; no credit card required</li>
          <li><span class="chk">&#10003;</span>Built, maintained, and used by Delion daily</li>
        </ul>
        <a href="https://contentfactory.studio" target="_blank" rel="noopener" class="btn-p">Try ContentFactory &rarr;</a>
      </div>
      <div class="spot-visual">
        <div class="mock-chrome">
          <div class="spot-dot" style="background:#ff5f57"></div>
          <div class="spot-dot" style="background:#febc2e"></div>
          <div class="spot-dot" style="background:#28c840"></div>
        </div>
        <div class="url-bar">contentfactory.studio</div>
      </div>
    </div>
  </div>
</div>

<section class="cta-section" id="start">
  <div class="cta-glow"></div>
  <p class="eyebrow" style="position:relative;z-index:1">Get Started</p>
  <h2 style="position:relative;z-index:1">Ready to see what<br><span class="grad">AI can do for your business?</span></h2>
  <p style="position:relative;z-index:1">Start with the audit. One conversation, no obligation, and you&rsquo;ll walk away knowing exactly where AI fits &mdash; and where it doesn&rsquo;t.</p>
  <div class="cta-row" style="position:relative;z-index:1">
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-p">Book a Free Workflow Audit &rarr;</a>
    <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn-s">Learn About Delion</a>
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


