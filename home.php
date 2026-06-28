<?php
/**
 * Homepage Template
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Laboratory · Delion</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<?php wp_head(); ?>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#07080f;
  --card:#0d1120;
  --border:rgba(255,255,255,0.07);
  --border-hi:rgba(74,142,255,0.35);
  --txt:#f1f5f9;
  --muted:#64748b;
  --body:#94a3b8;
  --accent:#4a8eff;
  --accent-hi:#6ba3ff;
  --sans:'Inter',system-ui,sans-serif;
  --mono:'JetBrains Mono',monospace;
}
html{scroll-behavior:smooth}
body{font-family:var(--sans);background:var(--bg);color:var(--txt);overflow-x:hidden;line-height:1.6}
body::before{content:'';position:fixed;inset:0;background-image:radial-gradient(rgba(255,255,255,0.085) 1px,transparent 1px);background-size:28px 28px;pointer-events:none;z-index:0}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:200;height:62px;display:flex;align-items:center;justify-content:space-between;padding:0 48px;background:rgba(7,8,15,0.88);backdrop-filter:blur(14px);border-bottom:1px solid var(--border)}
.logo{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--txt);font-weight:800;font-size:15px;letter-spacing:-0.02em}
.logo-icon{width:30px;height:30px;background:linear-gradient(135deg,#4a8eff 0%,#9333ea 100%);border-radius:7px;display:grid;place-items:center;font-size:11px;font-weight:900;color:#fff;flex-shrink:0;font-family:var(--mono)}
.nav-ul{display:flex;align-items:center;gap:4px;list-style:none}
.nav-ul a{padding:7px 14px;font-size:14px;color:var(--body);text-decoration:none;border-radius:8px;transition:color .2s,background .2s}
.nav-ul a:hover{color:var(--txt);background:rgba(255,255,255,0.05)}
.nav-cta{background:var(--accent)!important;color:#fff!important;font-weight:700}
.nav-cta:hover{background:var(--accent-hi)!important}

/* HERO */
.hero{position:relative;z-index:1;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:130px 24px 80px;overflow:hidden}
#pts{position:absolute;inset:0;pointer-events:none}
.hero-glow{position:absolute;top:50%;left:50%;transform:translate(-50%,-58%);width:800px;height:420px;background:radial-gradient(ellipse,rgba(74,142,255,0.06) 0%,transparent 65%);pointer-events:none}
.badge{position:relative;z-index:2;display:inline-flex;align-items:center;gap:8px;background:rgba(74,142,255,0.1);border:1px solid rgba(74,142,255,0.25);border-radius:100px;padding:6px 16px;font-size:13px;color:var(--accent);font-weight:500;margin-bottom:28px}
.badge-dot{width:6px;height:6px;background:var(--accent);border-radius:50%;animation:pulse 2s ease-in-out infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.75)}}
h1{position:relative;z-index:2;font-size:clamp(46px,7.5vw,90px);font-weight:900;line-height:1.04;letter-spacing:-0.035em;max-width:840px;margin-bottom:24px}
.grad{background:linear-gradient(90deg,#4a8eff 0%,#a855f7 55%,#ec4899 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero-sub{position:relative;z-index:2;font-size:17px;color:var(--body);max-width:540px;line-height:1.75;margin-bottom:40px}
.cta-row{position:relative;z-index:2;display:flex;gap:12px;flex-wrap:wrap;justify-content:center}
.btn-p{background:var(--accent);color:#fff;padding:13px 30px;border-radius:10px;font-weight:700;font-size:15px;text-decoration:none;transition:background .2s,transform .15s;display:inline-flex;align-items:center;gap:8px}
.btn-p:hover{background:var(--accent-hi);transform:translateY(-2px)}
.btn-s{background:transparent;color:var(--body);padding:13px 30px;border-radius:10px;font-weight:600;font-size:15px;text-decoration:none;border:1px solid var(--border);transition:all .2s}
.btn-s:hover{border-color:rgba(255,255,255,0.22);color:var(--txt);transform:translateY(-2px)}

/* MARQUEE */
.marquee-wrap{position:relative;z-index:1;border-top:1px solid var(--border);border-bottom:1px solid var(--border);background:rgba(13,17,32,0.6);padding:24px 0}
.marquee-label{text-align:center;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:16px}
.mq-inner{overflow:hidden;mask-image:linear-gradient(to right,transparent,#000 12%,#000 88%,transparent);-webkit-mask-image:linear-gradient(to right,transparent,#000 12%,#000 88%,transparent)}
.mq-track{display:flex;gap:12px;animation:mqscroll 32s linear infinite;width:max-content}
.mq-track:hover{animation-play-state:paused}
@keyframes mqscroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.mq-card{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:11px 18px;min-width:190px;flex-shrink:0;transition:border-color .2s}
.mq-card:hover{border-color:var(--border-hi)}
.mq-name{font-size:13px;font-weight:700;margin-bottom:2px}
.mq-type{font-size:11px;color:var(--muted)}

/* SECTIONS */
section{position:relative;z-index:1}
.section{max-width:1160px;margin:0 auto;padding:96px 48px}
.eyebrow{font-size:11px;letter-spacing:.13em;text-transform:uppercase;color:var(--accent);font-weight:700;margin-bottom:14px}
.section-h{font-size:clamp(30px,4vw,46px);font-weight:900;letter-spacing:-0.025em;line-height:1.12;margin-bottom:14px}
.section-body{font-size:16px;color:var(--body);max-width:540px;line-height:1.75;margin-bottom:52px}

/* FEATURES */
.feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.feat-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;transition:border-color .2s,transform .2s}
.feat-card:hover{border-color:var(--border-hi);transform:translateY(-2px)}
.feat-icon{font-size:22px;margin-bottom:16px;width:46px;height:46px;background:rgba(74,142,255,0.1);border:1px solid rgba(74,142,255,0.18);border-radius:12px;display:grid;place-items:center}
.feat-title{font-size:16px;font-weight:700;margin-bottom:8px}
.feat-body{font-size:14px;color:var(--body);line-height:1.65}

/* STACK */
.stack{position:relative;z-index:1;text-align:center;padding:0 48px 80px;max-width:1160px;margin:0 auto}
.stack-label{font-size:11px;letter-spacing:.13em;text-transform:uppercase;color:var(--muted);margin-bottom:20px}
.stack-pills{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.pill{background:var(--card);border:1px solid var(--border);border-radius:100px;padding:7px 16px;font-size:12px;font-weight:500;color:var(--body);font-family:var(--mono);transition:border-color .2s,color .2s}
.pill:hover{border-color:var(--border-hi);color:var(--txt)}

/* DIVIDER */
.divider{position:relative;z-index:1;max-width:1160px;margin:0 auto;padding:0 48px;border-top:1px solid var(--border)}

/* SHOWCASE */
.sc-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
.sc-card{position:relative;border-radius:20px;overflow:hidden;aspect-ratio:16/10;cursor:pointer;transition:transform .3s}
.sc-card:hover{transform:translateY(-4px)}
.sc-bg{position:absolute;inset:0}
.sc-bg.cf{background:linear-gradient(140deg,#1a0533 0%,#4c1d95 35%,#7e22ce 65%,#be185d 100%)}
.sc-bg.act{background:linear-gradient(140deg,#0c1445 0%,#1e3a8a 40%,#4f46e5 75%,#7c3aed 100%)}
.sc-bg.pdf{background:linear-gradient(140deg,#052e16 0%,#14532d 40%,#15803d 70%,#22c55e 100%)}
.sc-bg.games{background:linear-gradient(140deg,#2d1a0a 0%,#7c2d12 40%,#c2410c 70%,#f97316 100%)}
.sc-overlay{position:absolute;inset:0;background:linear-gradient(to bottom,transparent 45%,rgba(0,0,0,0.65) 100%)}
.sc-content{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px}
.mockup{background:rgba(7,8,15,0.84);border:1px solid rgba(255,255,255,0.12);border-radius:10px;width:70%;padding:10px;backdrop-filter:blur(6px);margin-bottom:14px}
.mk-chrome{display:flex;align-items:center;padding-bottom:7px;border-bottom:1px solid rgba(255,255,255,0.08);gap:4px;margin-bottom:9px}
.dot{width:7px;height:7px;border-radius:50%;flex-shrink:0}
.dot.r{background:#ff5f57}.dot.y{background:#febc2e}.dot.g{background:#28c840}
.mk-url{flex:1;margin-left:8px;background:rgba(255,255,255,0.06);border-radius:4px;padding:2px 8px;font-family:var(--mono);font-size:10px;color:rgba(255,255,255,0.3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.mk-body{padding:6px 4px;min-height:44px}
.mk-title{font-size:12px;font-weight:700;color:#fff;margin-bottom:4px}
.mk-desc{font-size:10px;color:rgba(255,255,255,0.45);line-height:1.5}
.sc-name{font-size:15px;font-weight:800;color:#fff;margin-bottom:3px;text-shadow:0 1px 8px rgba(0,0,0,0.5)}
.sc-type{font-size:12px;color:rgba(255,255,255,0.5)}

/* PRICING */
.pricing{position:relative;z-index:1;max-width:1160px;margin:0 auto;padding:96px 48px}
.p-tabs{display:flex;gap:4px;background:var(--card);border:1px solid var(--border);border-radius:12px;padding:4px;width:fit-content;margin-bottom:48px}
.ptab{padding:9px 22px;border-radius:9px;font-size:14px;font-weight:600;color:var(--muted);cursor:pointer;transition:all .2s;background:transparent;border:none;font-family:var(--sans)}
.ptab.on{background:var(--accent);color:#fff}
.ppanel{display:none}
.ppanel.on{display:block}
.p-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.pc{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;position:relative;transition:border-color .2s}
.pc.hi{border-color:var(--accent)}
.p-badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:var(--accent);color:#fff;font-size:11px;font-weight:800;padding:3px 14px;border-radius:100px;white-space:nowrap;letter-spacing:.05em;text-transform:uppercase}
.p-tier{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:8px}
.p-price{font-size:44px;font-weight:900;letter-spacing:-0.04em;line-height:1;margin-bottom:3px}
.p-price sup{font-size:22px;vertical-align:super;font-weight:700}
.p-period{font-size:13px;color:var(--muted);margin-bottom:24px}
.p-feats{list-style:none;margin-bottom:28px}
.p-feats li{font-size:14px;color:var(--body);padding:8px 0;border-bottom:1px solid var(--border);display:flex;align-items:flex-start;gap:9px}
.p-feats li:last-child{border-bottom:none}
.chk{color:var(--accent);font-size:12px;margin-top:2px;flex-shrink:0;font-weight:700}
.p-btn{display:block;text-align:center;padding:12px;border-radius:9px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;font-family:var(--sans)}
.p-btn.out{border:1px solid var(--border);color:var(--body);background:transparent}
.p-btn.out:hover{border-color:rgba(255,255,255,0.25);color:var(--txt)}
.p-btn.fil{background:var(--accent);color:#fff;border:none}
.p-btn.fil:hover{background:var(--accent-hi)}

/* CTA */
.cta{position:relative;z-index:1;text-align:center;padding:96px 48px;max-width:1160px;margin:0 auto;border-top:1px solid var(--border)}
.cta-glow{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:600px;height:280px;background:radial-gradient(ellipse,rgba(74,142,255,0.06) 0%,transparent 70%);pointer-events:none}

/* FOOTER */
footer{position:relative;z-index:1;border-top:1px solid var(--border);padding:22px 48px;display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:13px}
footer a{color:var(--muted);text-decoration:none;transition:color .2s}
footer a:hover{color:var(--txt)}
.foot-links{display:flex;gap:24px}

/* RESPONSIVE */
@media(max-width:900px){
  .feat-grid,.p-grid{grid-template-columns:repeat(2,1fr)}
  .sc-grid{grid-template-columns:1fr}
  nav{padding:0 24px}
  .section,.pricing,.cta{padding:72px 28px}
  .stack{padding:0 28px 64px}
  footer{padding:20px 28px}
}
@media(max-width:580px){
  .feat-grid,.p-grid,.sc-grid{grid-template-columns:1fr}
  .nav-ul{gap:2px}
  .nav-ul li:not(:last-child){display:none}
}
</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- NAV -->
<nav>
  <a href="#" class="logo">
    <div class="logo-icon">AI</div>
    ai laboratory
  </a>
  <ul class="nav-ul">
    <li><a href="#work">Work</a></li>
    <li><a href="#creation-factory">Creation Factory</a></li>
    <li><a href="#pricing">Pricing</a></li>
    <li><a href="#contact" class="nav-cta">Get In Touch</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <canvas id="pts"></canvas>
  <div class="hero-glow"></div>
  <div class="badge">
    <span class="badge-dot"></span>
    AI Laboratory
  </div>
  <h1>AI Built From<br><span class="grad">The Inside Out.</span></h1>
  <p class="hero-sub">14 years of software development,4 years Ai theory and research&mdash; work together to make products that actually work.</p>
  <div class="cta-row">
    <a href="https://ContentFactory.site" class="btn-p">See ContentFactory.site &rarr;</a>
    <a href="#work" class="btn-s">Our Work</a>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <p class="marquee-label">Products &amp; Tools</p>
  <div class="mq-inner">
    <div class="mq-track" id="mqtrack"></div>
  </div>
</div>

<!-- WHY -->
<div class="section" id="why">
  <p class="eyebrow">Why Delion</p>
  <h2 class="section-h">Not just another<br>AI agency.</h2>
  <p class="section-body">Most consultants plug into an API and call it done. We went deeper &mdash; into the architecture behind the models &mdash; and came back with real products to show for it.</p>
  <div class="feat-grid">
    <div class="feat-card">
      <div class="feat-icon">🧠</div>
      <div class="feat-title">Deep Theory</div>
      <p class="feat-body">Transformers, attention mechanisms, weights, parameters. We've studied the math &mdash; not just the API &mdash; so we understand what's actually happening under the hood.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">🚀</div>
      <div class="feat-title">Production Ready</div>
      <p class="feat-body">From Android apps on Google Play to AI content platforms serving real clients. Everything we build ships. No demos that never deploy.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon">⚡</div>
      <div class="feat-title">Full AI Stack</div>
      <p class="feat-body">Claude for reasoning, Gemini for vision, HeyGen for animation, ElevenLabs for audio. We know every layer of the stack &mdash; and when to use which.</p>
    </div>
  </div>
</div>

<!-- STACK PILLS -->
<div class="stack">
  <p class="stack-label">Technologies we use in production</p>
  <div class="stack-pills">
    <span class="pill">Claude API</span>
    <span class="pill">Gemini 2.0</span>
    <span class="pill">HeyGen</span>
    <span class="pill">ElevenLabs</span>
    <span class="pill">Three.js</span>
    <span class="pill">Tone.js</span>
    <span class="pill">FFmpeg</span>
    <span class="pill">Jetpack Compose</span>
    <span class="pill">Kotlin</span>
    <span class="pill">React</span>
    <span class="pill">Svelte</span>
    <span class="pill">Python</span>
    <span class="pill">Unity / C#</span>
    <span class="pill">Node.js</span>
    <span class="pill">Java</span>
  </div>
</div>

<div class="divider"></div>

<!-- SHOWCASE -->
<div class="section" id="work">
  <p class="eyebrow">What We've Built</p>
  <h2 class="section-h">Products, not proposals.</h2>
  <p class="section-body">Real shipped software &mdash; an AI content platform, clinical documentation tools, mobile apps, and games. Proof that we build what we talk about.</p>
  <div class="sc-grid">

    <div class="sc-card" id="creation-factory">
      <div class="sc-bg cf"></div>
      <div class="sc-overlay"></div>
      <div class="sc-content">
        <div class="mockup">
          <div class="mk-chrome">
            <div class="dot r"></div><div class="dot y"></div><div class="dot g"></div>
            <div class="mk-url">contentfactory.studio</div>
          </div>
          <div class="mk-body">
            <div class="mk-title">Creation Factory</div>
            <div class="mk-desc">Generate branded video, image &amp; audio<br>content from your existing brand assets.</div>
          </div>
        </div>
        <div class="sc-name">Creation Factory</div>
        <div class="sc-type">AI Content Platform &middot; SaaS</div>
      </div>
    </div>

    <div class="sc-card">
      <div class="sc-bg act"></div>
      <div class="sc-overlay"></div>
      <div class="sc-content">
        <div class="mockup">
          <div class="mk-chrome">
            <div class="dot r"></div><div class="dot y"></div><div class="dot g"></div>
            <div class="mk-url">ACT Notes Automator</div>
          </div>
          <div class="mk-body">
            <div class="mk-title">ACT Notes Automator</div>
            <div class="mk-desc">Interaction recording &rarr; filled clinical forms.<br>Built for social workers. Powered by Claude.</div>
          </div>
        </div>
        <div class="sc-name">ACT Notes Automator</div>
        <div class="sc-type">Clinical Productivity &middot; Social Work</div>
      </div>
    </div>

    <div class="sc-card">
      <div class="sc-bg pdf"></div>
      <div class="sc-overlay"></div>
      <div class="sc-content">
        <div class="mockup">
          <div class="mk-chrome">
            <div class="dot r"></div><div class="dot y"></div><div class="dot g"></div>
            <div class="mk-url">Google Play &middot; com.delion.pdfconverter</div>
          </div>
          <div class="mk-body">
            <div class="mk-title">PDF &amp; Image Converter</div>
            <div class="mk-desc">PDF &harr; Image, drag-to-reorder, Text &rarr; PDF.<br>Android. Live on Google Play.</div>
          </div>
        </div>
        <div class="sc-name">PDF &amp; Image Converter</div>
        <div class="sc-type">Android App &middot; Google Play</div>
      </div>
    </div>

    <div class="sc-card">
      <div class="sc-bg games"></div>
      <div class="sc-overlay"></div>
      <div class="sc-content">
        <div class="mockup">
          <div class="mk-chrome">
            <div class="dot r"></div><div class="dot y"></div><div class="dot g"></div>
            <div class="mk-url">Delion Games &middot; Unity / C#</div>
          </div>
          <div class="mk-body">
            <div class="mk-title">Delion Games</div>
            <div class="mk-desc">Bubble Shooter &amp; Keno &mdash; casual games<br>built with Unity and C#.</div>
          </div>
        </div>
        <div class="sc-name">Delion Games</div>
        <div class="sc-type">Game Development &middot; Unity</div>
      </div>
    </div>

  </div>
</div>

<!-- PRICING -->
<div class="pricing" id="pricing">
  <p class="eyebrow">Pricing</p>
  <h2 class="section-h">Transparent pricing,<br>no surprises.</h2>
  <p class="section-body">Whether you need the Creation Factory platform or a custom AI automation build, we keep things straightforward.</p>

  <div class="p-tabs">
    <button class="ptab on" data-panel="pp1">Creation Factory</button>
    <button class="ptab" data-panel="pp2">AI Consulting</button>
  </div>

  <div class="ppanel on" id="pp1">
    <div class="p-grid">
      <div class="pc">
        <div class="p-tier">Starter</div>
        <div class="p-price"><sup>$</sup>99</div>
        <div class="p-period">per month</div>
        <ul class="p-feats">
          <li><span class="chk">&#10003;</span>Generous image generation</li>
          <li><span class="chk">&#10003;</span>2 min video / month</li>
          <li><span class="chk">&#10003;</span>3 brand profiles</li>
          <li><span class="chk">&#10003;</span>AI-generated audio</li>
          <li><span class="chk">&#10003;</span>MP4 export</li>
        </ul>
        <button class="p-btn out">Get Started</button>
      </div>
      <div class="pc hi">
        <div class="p-badge">Most Popular</div>
        <div class="p-tier">Pro</div>
        <div class="p-price"><sup>$</sup>249</div>
        <div class="p-period">per month</div>
        <ul class="p-feats">
          <li><span class="chk">&#10003;</span>Unlimited image generation</li>
          <li><span class="chk">&#10003;</span>10 min video / month</li>
          <li><span class="chk">&#10003;</span>10 brand profiles</li>
          <li><span class="chk">&#10003;</span>Priority rendering</li>
          <li><span class="chk">&#10003;</span>3D text &amp; animation</li>
        </ul>
        <button class="p-btn fil">Get Started</button>
      </div>
      <div class="pc">
        <div class="p-tier">Studio</div>
        <div class="p-price"><sup>$</sup>499</div>
        <div class="p-period">per month</div>
        <ul class="p-feats">
          <li><span class="chk">&#10003;</span>Unlimited image generation</li>
          <li><span class="chk">&#10003;</span>30 min video / month</li>
          <li><span class="chk">&#10003;</span>Unlimited brand profiles</li>
          <li><span class="chk">&#10003;</span>Custom avatar (HeyGen)</li>
          <li><span class="chk">&#10003;</span>Dedicated support</li>
        </ul>
        <button class="p-btn out">Get Started</button>
      </div>
    </div>
  </div>

  <div class="ppanel" id="pp2">
    <div class="p-grid">
      <div class="pc">
        <div class="p-tier">AI Audit</div>
        <div class="p-price"><sup>$</sup>1,500</div>
        <div class="p-period">one-time flat fee</div>
        <ul class="p-feats">
          <li><span class="chk">&#10003;</span>Full workflow analysis</li>
          <li><span class="chk">&#10003;</span>Automation roadmap</li>
          <li><span class="chk">&#10003;</span>2-hour strategy session</li>
          <li><span class="chk">&#10003;</span>ROI projections</li>
          <li><span class="chk">&#10003;</span>Written report</li>
        </ul>
        <button class="p-btn out">Book Audit</button>
      </div>
      <div class="pc hi">
        <div class="p-badge">Recommended</div>
        <div class="p-tier">Implementation</div>
        <div class="p-price" style="font-size:30px;padding-top:6px;letter-spacing:-0.02em">from $3,500</div>
        <div class="p-period">per project</div>
        <ul class="p-feats">
          <li><span class="chk">&#10003;</span>1&ndash;2 automations built</li>
          <li><span class="chk">&#10003;</span>Full integration &amp; testing</li>
          <li><span class="chk">&#10003;</span>30-day post-launch support</li>
          <li><span class="chk">&#10003;</span>Full documentation</li>
          <li><span class="chk">&#10003;</span>Team handoff session</li>
        </ul>
        <button class="p-btn fil">Start a Project</button>
      </div>
      <div class="pc">
        <div class="p-tier">Managed Partner</div>
        <div class="p-price" style="font-size:30px;padding-top:6px;letter-spacing:-0.02em">from $1,500</div>
        <div class="p-period">per month</div>
        <ul class="p-feats">
          <li><span class="chk">&#10003;</span>Ongoing automation buildout</li>
          <li><span class="chk">&#10003;</span>Priority support</li>
          <li><span class="chk">&#10003;</span>Monthly strategy calls</li>
          <li><span class="chk">&#10003;</span>AI stack monitoring</li>
          <li><span class="chk">&#10003;</span>Dedicated Slack channel</li>
        </ul>
        <button class="p-btn out">Let's Talk</button>
      </div>
    </div>
  </div>
</div>

<!-- CTA -->
<section class="cta" id="contact">
  <div class="cta-glow"></div>
  <p class="eyebrow" style="position:relative;z-index:1">Ready to Build?</p>
  <h2 class="section-h" style="position:relative;z-index:1;margin-bottom:16px">Ship something serious.</h2>
  <p class="section-body" style="position:relative;z-index:1;margin:0 auto 36px;text-align:center;max-width:480px">Whether it's a custom AI automation, a Creation Factory subscription, or just a conversation about what's possible &mdash; we're here.</p>
  <div class="cta-row" style="position:relative;z-index:1">
    <a href="mailto:hello@ailaboratory.site" class="btn-p">Get In Touch &rarr;</a>
    <a href="#work" class="btn-s">See Our Work</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <span>&copy; 2026 Delion &middot; AI Laboratory</span>
  <div class="foot-links">
    <a href="#">Privacy Policy</a>
    <a href="https://ailaboratory.site">ailaboratory.site</a>
  </div>
</footer>

<script>
// Particles
(function(){
  const c=document.getElementById('pts'),x=c.getContext('2d');
  let P=[];
  function resize(){c.width=c.parentElement.offsetWidth;c.height=c.parentElement.offsetHeight}
  function init(){P=[];for(let i=0;i<60;i++)P.push({x:Math.random()*c.width,y:Math.random()*c.height,r:Math.random()*1.2+0.3,vx:(Math.random()-.5)*.18,vy:(Math.random()-.5)*.18,a:Math.random()*.32+.07})}
  function draw(){x.clearRect(0,0,c.width,c.height);P.forEach(p=>{x.beginPath();x.arc(p.x,p.y,p.r,0,Math.PI*2);x.fillStyle=`rgba(255,255,255,${p.a})`;x.fill();p.x+=p.vx;p.y+=p.vy;if(p.x<0)p.x=c.width;if(p.x>c.width)p.x=0;if(p.y<0)p.y=c.height;if(p.y>c.height)p.y=0});requestAnimationFrame(draw)}
  window.addEventListener('resize',()=>{resize();init()});resize();init();draw();
})();

// Marquee
(function(){
  const tools=[
    {name:'Creation Factory',type:'AI Content Platform &middot; SaaS'},
    {name:'ACT Notes Automator',type:'Clinical AI &middot; Social Work'},
    {name:'PDF & Image Converter',type:'Android App &middot; Google Play'},
    {name:'Bubble Shooter',type:'Mobile Game &middot; Unity / C#'},
    {name:'Keno',type:'Mobile Game &middot; Unity / C#'},
    {name:'AI Agent Architecture',type:'Desktop Infrastructure'},
    {name:'Delion Platform',type:'AI Automation &middot; Consulting'},
  ];
  const track=document.getElementById('mqtrack');
  [...tools,...tools].forEach(t=>{
    const d=document.createElement('div');
    d.className='mq-card';
    d.innerHTML=`<div class="mq-name">${t.name}</div><div class="mq-type">${t.type}</div>`;
    track.appendChild(d);
  });
})();

// Pricing tabs
document.querySelectorAll('.ptab').forEach(tab=>{
  tab.addEventListener('click',()=>{
    document.querySelectorAll('.ptab').forEach(t=>t.classList.remove('on'));
    document.querySelectorAll('.ppanel').forEach(p=>p.classList.remove('on'));
    tab.classList.add('on');
    document.getElementById(tab.dataset.panel).classList.add('on');
  });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
