<?php
/**
 * Homepage Template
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
.nav-ul a:hover{color:var(--txt);background:rgba(255,255,255,0.05)}
.hero{position:relative;z-index:1;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:130px 24px 80px;overflow:hidden}
#pts{position:absolute;inset:0;pointer-events:none;width:100%;height:100%}
.badge{position:relative;z-index:2;display:inline-flex;align-items:center;gap:8px;background:rgba(74,142,255,0.1);border:1px solid rgba(74,142,255,0.25);border-radius:100px;padding:6px 16px;font-size:13px;color:var(--accent);font-weight:500;margin-bottom:28px}
.badge-dot{width:6px;height:6px;background:var(--accent);border-radius:50%;animation:bpulse 2s ease-in-out infinite}
@keyframes bpulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.75)}}
h1{position:relative;z-index:2;font-size:clamp(46px,7.5vw,90px);font-weight:900;line-height:1.04;letter-spacing:-0.035em;max-width:840px;margin-bottom:24px}
.grad{background:linear-gradient(90deg,#4a8eff 0%,#a855f7 55%,#ec4899 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero-sub{position:relative;z-index:2;font-size:17px;color:var(--body);max-width:540px;line-height:1.75;margin-bottom:40px}
.cta-row{position:relative;z-index:2;display:flex;gap:12px;flex-wrap:wrap;justify-content:center}
.btn-p{background:var(--accent);color:#fff;padding:13px 30px;border-radius:10px;font-weight:700;font-size:15px;text-decoration:none;transition:background .2s,transform .15s;display:inline-flex;align-items:center;gap:8px}
.btn-p:hover{background:var(--accent-hi);transform:translateY(-2px)}
.btn-s{background:transparent;color:var(--body);padding:13px 30px;border-radius:10px;font-weight:600;font-size:15px;text-decoration:none;border:1px solid var(--border);transition:all .2s}
.btn-s:hover{border-color:rgba(255,255,255,0.22);color:var(--txt);transform:translateY(-2px)}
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
section{position:relative;z-index:1}
.section{max-width:1160px;margin:0 auto;padding:96px 48px}
.eyebrow{font-size:11px;letter-spacing:.13em;text-transform:uppercase;color:var(--accent);font-weight:700;margin-bottom:14px}
.section-h{font-size:clamp(30px,4vw,46px);font-weight:900;letter-spacing:-0.025em;line-height:1.12;margin-bottom:14px}
.section-body{font-size:16px;color:var(--body);max-width:540px;line-height:1.75;margin-bottom:52px}
.feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.feat-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;transition:border-color .2s,transform .2s}
.feat-card:hover{border-color:var(--border-hi);transform:translateY(-2px)}
.feat-icon{font-size:22px;margin-bottom:16px;width:46px;height:46px;background:rgba(74,142,255,0.1);border:1px solid rgba(74,142,255,0.18);border-radius:12px;display:grid;place-items:center}
.feat-title{font-size:16px;font-weight:700;margin-bottom:8px}
.feat-body{font-size:14px;color:var(--body);line-height:1.65}
.stack{position:relative;z-index:1;text-align:center;padding:0 48px 80px;max-width:1160px;margin:0 auto}
.stack-label{font-size:11px;letter-spacing:.13em;text-transform:uppercase;color:var(--muted);margin-bottom:20px}
.stack-pills{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.pill{background:var(--card);border:1px solid var(--border);border-radius:100px;padding:7px 16px;font-size:12px;font-weight:500;color:var(--body);font-family:var(--mono);transition:border-color .2s,color .2s}
.pill:hover{border-color:var(--border-hi);color:var(--txt)}
.divider{position:relative;z-index:1;max-width:1160px;margin:0 auto;padding:0 48px;border-top:1px solid var(--border)}
.process{position:relative;z-index:1;max-width:1100px;margin:0 auto;padding:96px 48px}
.process-inner{position:relative}
.process-inner::before{content:'';position:absolute;left:50%;top:0;bottom:0;width:1px;background:linear-gradient(to bottom,transparent,rgba(74,142,255,0.18) 8%,rgba(74,142,255,0.18) 92%,transparent);transform:translateX(-50%)}
.ph-step{display:flex;align-items:flex-start;margin-bottom:56px;position:relative}
.ph-step:nth-child(odd){justify-content:flex-start}
.ph-step:nth-child(even){justify-content:flex-end}
.ph-step::after{content:'';position:absolute;left:calc(50% - 5px);top:32px;width:10px;height:10px;background:var(--accent);border-radius:50%;box-shadow:0 0 16px rgba(74,142,255,0.6);z-index:2}
.ph-card{width:46%;background:var(--card);border:1px solid var(--border);border-radius:16px;padding:32px;transition:border-color .3s}
.ph-card:hover{border-color:var(--border-hi)}
.ph-num{font-family:var(--mono);font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);margin-bottom:10px}
.ph-title{font-size:19px;font-weight:800;letter-spacing:-0.02em;line-height:1.22;margin-bottom:12px}
.ph-body{font-size:14px;color:var(--body);line-height:1.74}
.from-left{opacity:0;transform:translateX(-56px);transition:opacity .7s cubic-bezier(.25,.8,.25,1),transform .7s cubic-bezier(.25,.8,.25,1)}
.from-right{opacity:0;transform:translateX(56px);transition:opacity .7s cubic-bezier(.25,.8,.25,1),transform .7s cubic-bezier(.25,.8,.25,1)}
.from-left.visible,.from-right.visible{opacity:1;transform:none}
@media(max-width:860px){
  .process-inner::before,.ph-step::after{display:none}
  .ph-step,.ph-step:nth-child(even){justify-content:flex-start}
  .ph-card{width:100%}
  .from-left,.from-right{transform:translateY(32px)}
  .from-left.visible,.from-right.visible{transform:none}
}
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
.pricing{position:relative;z-index:1;max-width:1160px;margin:0 auto;padding:96px 48px}
.p-tabs{display:flex;gap:4px;background:var(--card);border:1px solid var(--border);border-radius:12px;padding:4px;width:fit-content;margin-bottom:48px}
.ptab{padding:9px 22px;border-radius:9px;font-size:14px;font-weight:600;color:var(--muted);cursor:pointer;transition:all .2s;background:transparent;border:none;font-family:var(--sans)}
.ptab.on{background:var(--accent);color:#fff}
.ppanel{display:none}.ppanel.on{display:block}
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
.cta{position:relative;z-index:1;text-align:center;padding:96px 48px;max-width:1160px;margin:0 auto;border-top:1px solid var(--border)}
.cta-glow{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:600px;height:280px;background:radial-gradient(ellipse,rgba(74,142,255,0.06) 0%,transparent 70%);pointer-events:none}
footer{position:relative;z-index:1;border-top:1px solid var(--border);padding:22px 48px;display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:13px}
footer a{color:var(--muted);text-decoration:none;transition:color .2s}
footer a:hover{color:var(--txt)}
.foot-links{display:flex;gap:24px}
@media(max-width:900px){
  .feat-grid,.p-grid{grid-template-columns:repeat(2,1fr)}
  .sc-grid{grid-template-columns:1fr}
  nav{padding:0 24px}
  .section,.pricing,.cta,.process{padding:72px 28px}
  .stack{padding:0 28px 64px}
  footer{padding:20px 28px}
}
@media(max-width:580px){
  .feat-grid,.p-grid,.sc-grid{grid-template-columns:1fr}
  .nav-ul li:not(:last-child){display:none}
}
</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav>
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
    <img src="/wp-content/themes/automation-pro/assets/logo.svg" alt="AI Laboratory" height="38">
  </a>
  <ul class="nav-ul">
    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
  </ul>
</nav>

<section class="hero" id="home">
  <canvas id="pts"></canvas>
  <div class="badge"><span class="badge-dot"></span>AI Labs &middot; Delion</div>
  <h1>AI That Actually<br><span class="grad">Works for Your Business.</span></h1>
  <p class="hero-sub">Most businesses know they need AI. Very few know how to use it right. We do &mdash; 14 years of production software, a CS degree, and AI integrations since before most of the industry was paying attention.</p>
  <div class="cta-row">
    <a href="#contact" class="btn-p">Let&rsquo;s Talk &rarr;</a>
    <a href="#work" class="btn-s">See What We Build</a>
  </div>
</section>

<div class="marquee-wrap">
  <p class="marquee-label">Technologies we use in production</p>
  <div class="mq-inner"><div class="mq-track" id="mqtrack"></div></div>
</div>

<div class="section" id="why">
  <p class="eyebrow">Why AI Labs</p>
  <h2 class="section-h">Not a consultant.<br>A builder.</h2>
  <p class="section-body">Most people offering &ldquo;AI solutions&rdquo; discovered ChatGPT in 2023. We were building AI integrations the day the first API went live &mdash; when Anthropic&rsquo;s valuation was still zero. That gap in experience is the difference between someone who read the docs and someone who wrote the playbook.</p>
  <div class="feat-grid">
    <div class="feat-card"><div class="feat-icon">&#x1F9E0;</div><div class="feat-title">Genuine Depth</div><p class="feat-body">14 years of production software. A CS degree. A background spanning enterprise IT, clinical healthcare systems, and consumer apps. We understand what AI actually does &mdash; not just what the API returns.</p></div>
    <div class="feat-card"><div class="feat-icon">&#x1F680;</div><div class="feat-title">Everything Ships</div><p class="feat-body">ContentFactory is live. It runs. It&rsquo;s used by real people every day &mdash; including us. That&rsquo;s the standard we hold every project to. No prototypes left in a drawer. No proposals that never become products.</p></div>
    <div class="feat-card"><div class="feat-icon">&#x26A1;</div><div class="feat-title">Right Tool, Right Job</div><p class="feat-body">Claude for reasoning. Veo for video. ElevenLabs for audio. HeyGen for avatars. We&rsquo;ve stress-tested the full AI stack in production &mdash; so recommendations come from experience, not spec sheets.</p></div>
  </div>
</div>

<div class="stack">
  <p class="stack-label">Skills &amp; Capabilities</p>
  <div class="stack-pills">
    <span class="pill">AI Agent Architecture</span>
    <span class="pill">Data Aggregation</span>
    <span class="pill">Agentic Workflows</span>
    <span class="pill">React &amp; Next.js</span>
    <span class="pill">Svelte</span>
    <span class="pill">Node &amp; Express</span>
    <span class="pill">Python</span>
    <span class="pill">Firebase &amp; Firestore</span>
    <span class="pill">MongoDB</span>
    <span class="pill">Kotlin &amp; Android</span>
    <span class="pill">Unity &amp; C#</span>
    <span class="pill">Claude API</span>
    <span class="pill">Veo</span>
    <span class="pill">ElevenLabs</span>
    <span class="pill">HeyGen</span>
    <span class="pill">Vercel &amp; Serverless</span>
    <span class="pill">ETL Pipelines</span>
    <span class="pill">Web &amp; Data Analysis</span>
    <span class="pill">IT &amp; Network Admin</span>
    <span class="pill">Graphic Design</span>
  </div>
</div>

<div class="divider"></div>

<div class="process" id="process">
  <p class="eyebrow">The Process</p>
  <h2 class="section-h">How we actually<br>do the work.</h2>
  <p class="section-body" style="margin-bottom:64px">Most firms are cryptic about this. We're not. Here's the exact five-phase system we run for every client &mdash; from raw data to deployed AI.</p>
  <div class="process-inner">
    <div class="ph-step">
      <div class="ph-card from-left">
        <div class="ph-num">Phase 01</div>
        <h3 class="ph-title">Data Aggregation &amp; Ingestion</h3>
        <p class="ph-body">Before we touch a single workflow, we centralize data from every department, tool, and system &mdash; because you can't fix what you can't see. We map your full software ecosystem, build automated ETL pipelines to capture raw operational data, and shadow your teams to expose the gap between how work is supposed to flow and how it actually does.</p>
      </div>
    </div>
    <div class="ph-step">
      <div class="ph-card from-right">
        <div class="ph-num">Phase 02</div>
        <h3 class="ph-title">Workflow Extrapolation &amp; Modeling</h3>
        <p class="ph-body">Using process mining tools like Celonis and UiPath, we reconstruct a "digital twin" of your actual operations &mdash; not the org chart version, the real one. We capture system transactions alongside individual user activity to map end-to-end process paths, then establish hard KPIs: cycle time, throughput, touch time, and error rates for every core function.</p>
      </div>
    </div>
    <div class="ph-step">
      <div class="ph-card from-left">
        <div class="ph-num">Phase 03</div>
        <h3 class="ph-title">Bottleneck &amp; Inefficiency Analysis</h3>
        <p class="ph-body">This is where we find what's costing you money. We locate idle queues waiting on approvals, redundant data entry loops, over-utilized roles creating human bottlenecks, and under-utilized systems collecting dust. Every friction point gets traced to its root cause &mdash; whether that's a legacy system, a training gap, or a process that was never logical to begin with.</p>
      </div>
    </div>
    <div class="ph-step">
      <div class="ph-card from-right">
        <div class="ph-num">Phase 04</div>
        <h3 class="ph-title">AI Integration Strategy &amp; Implementation</h3>
        <p class="ph-body">We don't hand everyone an API key and call it automation. We design custom AI agents matched to your specific bottlenecks &mdash; LLMs for document processing, intelligent routing for support tickets, predictive analytics for inventory &mdash; then pilot them inside your existing workflows. Real-time process mining layers in so the system monitors itself continuously instead of waiting for the next audit.</p>
      </div>
    </div>
    <div class="ph-step">
      <div class="ph-card from-left">
        <div class="ph-num">Phase 05</div>
        <h3 class="ph-title">Monitoring, Feedback &amp; Upskilling</h3>
        <p class="ph-body">A system that doesn't evolve is just an expensive one-time fix. We build live executive dashboards tracking operational velocity and AI accuracy, establish Human-in-the-Loop guardrails where AI flags exceptions for human review, and create feedback loops where your team trains the models through real work &mdash; making them sharper and more specific to your business over time.</p>
      </div>
    </div>
  </div>
</div>

<div class="divider"></div>

<div class="section" id="work">
  <p class="eyebrow">What We Do</p>
  <h2 class="section-h">Where we operate.</h2>
  <p class="section-body">From a live AI video platform to custom automation built around your specific workflows &mdash; this is the range. ContentFactory is proof of what&rsquo;s possible. The rest is what we do for you.</p>
  <div class="sc-grid">
    <div class="sc-card"><div class="sc-bg cf"></div><div class="sc-overlay"></div><div class="sc-content"><div class="mockup"><div class="mk-chrome"><div class="dot r"></div><div class="dot y"></div><div class="dot g"></div><div class="mk-url">contentfactory.studio</div></div><div class="mk-body"><div class="mk-title">ContentFactory</div><div class="mk-desc">AI video creation powered by Veo. 3D reference workflow, one-shot pipeline, built-in prompt coach. More intuitive than anything else on the market.</div></div></div><div class="sc-name">ContentFactory</div><div class="sc-type">Live Product &middot; contentfactory.studio</div></div></div>
    <div class="sc-card"><div class="sc-bg act"></div><div class="sc-overlay"></div><div class="sc-content"><div class="mockup"><div class="mk-chrome"><div class="dot r"></div><div class="dot y"></div><div class="dot g"></div><div class="mk-url">AI Automation &middot; Agentic Workflows</div></div><div class="mk-body"><div class="mk-title">AI Automation</div><div class="mk-desc">Custom AI agents built around your actual bottlenecks &mdash; not off-the-shelf templates. Data aggregation, intelligent routing, document processing, and workflow orchestration that runs without babysitting.</div></div></div><div class="sc-name">Agentic Workflows</div><div class="sc-type">Custom AI Builds &middot; End-to-End Implementation</div></div></div>
    <div class="sc-card"><div class="sc-bg pdf"></div><div class="sc-overlay"></div><div class="sc-content"><div class="mockup"><div class="mk-chrome"><div class="dot r"></div><div class="dot y"></div><div class="dot g"></div><div class="mk-url">Full-Stack Development &middot; Web &amp; Mobile</div></div><div class="mk-body"><div class="mk-title">Full-Stack Development</div><div class="mk-desc">React, Svelte, Next.js, Node, Firebase, Kotlin, Unity. 14 years across the stack means no handoffs, no translation layers &mdash; one person who understands the whole system.</div></div></div><div class="sc-name">Full-Stack Development</div><div class="sc-type">Web &middot; Mobile &middot; Android &middot; API</div></div></div>
    <div class="sc-card"><div class="sc-bg games"></div><div class="sc-overlay"></div><div class="sc-content"><div class="mockup"><div class="mk-chrome"><div class="dot r"></div><div class="dot y"></div><div class="dot g"></div><div class="mk-url">Data &middot; Analysis &middot; Architecture</div></div><div class="mk-body"><div class="mk-title">Data &amp; Architecture</div><div class="mk-desc">ETL pipelines, database design, data aggregation across disparate systems. The foundation that makes AI actually work &mdash; because AI is only as good as the data it runs on.</div></div></div><div class="sc-name">Data Engineering</div><div class="sc-type">Pipelines &middot; Analysis &middot; System Architecture</div></div></div>
  </div>
</div>

<div class="pricing" id="pricing">
  <p class="eyebrow">How It Works</p>
  <h2 class="section-h">See the value first.<br>Then we talk money.</h2>
  <p class="section-body">We&rsquo;re a new business. We know that. So we&rsquo;re not going to ask you to take our word for it &mdash; we&rsquo;re going to show you. Half the work, up front, at no cost. When you see what&rsquo;s possible, we have an honest conversation about scope and investment. No fixed rates. No packages that don&rsquo;t fit. Just what your business actually needs.</p>
  <div class="p-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="pc">
      <div class="p-tier">Step 01</div>
      <div class="p-price" style="font-size:22px;padding-top:8px;letter-spacing:-0.01em;line-height:1.3">Tell us what you need</div>
      <div class="p-period">free &middot; no commitment</div>
      <ul class="p-feats">
        <li><span class="chk">&#10003;</span>One conversation about your business</li>
        <li><span class="chk">&#10003;</span>We map the workflows and bottlenecks</li>
        <li><span class="chk">&#10003;</span>We tell you exactly what AI can do for you</li>
        <li><span class="chk">&#10003;</span>No pitch deck &mdash; just honest assessment</li>
      </ul>
      <a href="mailto:hello@ailaboratory.site" class="p-btn out">Start the Conversation</a>
    </div>
    <div class="pc hi">
      <div class="p-badge">Where We Earn Trust</div>
      <div class="p-tier">Step 02</div>
      <div class="p-price" style="font-size:22px;padding-top:8px;letter-spacing:-0.01em;line-height:1.3">We build half of it</div>
      <div class="p-period">free &middot; real deliverable</div>
      <ul class="p-feats">
        <li><span class="chk">&#10003;</span>Functional proof-of-concept in your environment</li>
        <li><span class="chk">&#10003;</span>Real integration, not a demo</li>
        <li><span class="chk">&#10003;</span>You see actual results before spending anything</li>
        <li><span class="chk">&#10003;</span>Walk away at any point, no obligation</li>
      </ul>
      <a href="mailto:hello@ailaboratory.site" class="p-btn fil">Let&rsquo;s Build &rarr;</a>
    </div>
    <div class="pc">
      <div class="p-tier">Step 03</div>
      <div class="p-price" style="font-size:22px;padding-top:8px;letter-spacing:-0.01em;line-height:1.3">Then we talk scope</div>
      <div class="p-period">priced to your needs</div>
      <ul class="p-feats">
        <li><span class="chk">&#10003;</span>Investment based on what you actually need</li>
        <li><span class="chk">&#10003;</span>No packages, no upsells</li>
        <li><span class="chk">&#10003;</span>Full build-out, integration &amp; documentation</li>
        <li><span class="chk">&#10003;</span>Ongoing support available</li>
      </ul>
      <a href="mailto:hello@ailaboratory.site" class="p-btn out">See Step 01 First</a>
    </div>
  </div>
</div>

<section class="cta" id="contact">
  <div class="cta-glow"></div>
  <p class="eyebrow" style="position:relative;z-index:1">Ready to Move?</p>
  <h2 class="section-h" style="position:relative;z-index:1;margin-bottom:16px">Your business. AI-capable.</h2>
  <p class="section-body" style="position:relative;z-index:1;margin:0 auto 36px;text-align:center;max-width:480px">Whether you need a custom AI build, a ContentFactory subscription, or an honest conversation about where AI actually fits in your business &mdash; start here. No pitch deck. No fluff.</p>
  <div class="cta-row" style="position:relative;z-index:1">
    <a href="mailto:hello@ailaboratory.site" class="btn-p">Get In Touch &rarr;</a>
    <a href="#work" class="btn-s">See What We Build</a>
  </div>
</section>

<footer>
  <span>&copy; 2026 Delion &middot; AI Laboratory</span>
  <div class="foot-links"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
(function () {

  const heroCanvas = document.getElementById('pts');
  const hero = heroCanvas.parentElement;
  const renderer = new THREE.WebGLRenderer({ canvas: heroCanvas, alpha: true, antialias: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(55, 1, 0.1, 100);
  camera.position.z = 13;

  function resize() {
    const w = hero.offsetWidth, h = hero.offsetHeight;
    renderer.setSize(w, h); camera.aspect = w / h; camera.updateProjectionMatrix();
  }
  resize();
  window.addEventListener('resize', resize);

  scene.add(new THREE.AmbientLight(0x0d1f3c, 1.5));
  const kL = new THREE.PointLight(0x6ba3ff, 3, 60); kL.position.set(9, 6, 10); scene.add(kL);
  const rL = new THREE.PointLight(0x9333ea, 2, 40); rL.position.set(-8, -4, 5); scene.add(rL);

  const GLOBE_R   = 3.0;
  const globeGroup = new THREE.Group();
  scene.add(globeGroup);

  const globeMat = new THREE.MeshPhongMaterial({ color: 0x060f22, emissive: 0x071528, specular: 0x3a74cc, shininess: 45 });
  globeGroup.add(new THREE.Mesh(new THREE.SphereGeometry(GLOBE_R, 64, 64), globeMat));
  globeGroup.add(new THREE.Mesh(new THREE.SphereGeometry(GLOBE_R + 0.22, 32, 32),
    new THREE.MeshBasicMaterial({ color: 0x4a8eff, transparent: true, opacity: 0.055, side: THREE.BackSide })));
  globeGroup.add(new THREE.Mesh(new THREE.SphereGeometry(GLOBE_R + 0.55, 32, 32),
    new THREE.MeshBasicMaterial({ color: 0x9333ea, transparent: true, opacity: 0.02, side: THREE.BackSide })));

  new THREE.TextureLoader().load('/wp-content/themes/automation-pro/earth.jpg', function (tex) {
    tex.wrapS = THREE.RepeatWrapping;
    tex.repeat.set(2, 1);
    globeMat.map = tex; globeMat.color.setHex(0xffffff); globeMat.shininess = 18; globeMat.needsUpdate = true;
  });

  const NODE_R = GLOBE_R + 0.06;
  const N_SURF  = 55;

  function fibSphere(n, r) {
    const pts = [], golden = Math.PI * (3 - Math.sqrt(5));
    for (let i = 0; i < n; i++) {
      const y = 1 - (i / (n-1)) * 2, rad = Math.sqrt(1 - y*y), th = golden * i;
      pts.push(new THREE.Vector3(Math.cos(th)*rad*r, y*r, Math.sin(th)*rad*r));
    }
    return pts;
  }

  const surfPos = fibSphere(N_SURF, NODE_R).map(p =>
    p.clone().add(new THREE.Vector3((Math.random()-.5)*.18,(Math.random()-.5)*.18,(Math.random()-.5)*.18)).normalize().multiplyScalar(NODE_R)
  );

  const surfNodes = surfPos.map(pos => {
    const mat = new THREE.MeshBasicMaterial({ color: 0x4a8eff, transparent: true, opacity: 0.85, depthTest: false });
    const m   = new THREE.Mesh(new THREE.SphereGeometry(0.048, 7, 7), mat);
    m.position.copy(pos); m.renderOrder = 2; globeGroup.add(m);
    return { m, mat, ph: Math.random()*Math.PI*2, glow: 0 };
  });

  const N_SPACE  = 38;
  const spacePos = Array.from({ length: N_SPACE }, () => {
    const u=Math.random(),v=Math.random(),th=2*Math.PI*u,ph=Math.acos(2*v-1),r=4.5+Math.random()*6.5;
    return new THREE.Vector3(Math.sin(ph)*Math.cos(th)*r,Math.sin(ph)*Math.sin(th)*r,Math.cos(ph)*r);
  });
  const spaceNodes = spacePos.map(pos => {
    const mat = new THREE.MeshBasicMaterial({ color: 0x9b6dff, transparent: true, opacity: 0.6, depthTest: false });
    const m   = new THREE.Mesh(new THREE.SphereGeometry(0.042, 6, 6), mat);
    m.position.copy(pos); m.renderOrder = 2; scene.add(m);
    return { m, mat, ph: Math.random()*Math.PI*2, glow: 0 };
  });

  const spConns=[]; for(let i=0;i<N_SPACE;i++) for(let j=i+1;j<N_SPACE;j++) if(spacePos[i].distanceTo(spacePos[j])<5.8) spConns.push([i,j]);
  const bridges=[]; for(let si=0;si<N_SURF&&bridges.length<22;si++) for(let sp=0;sp<N_SPACE;sp++) if(surfPos[si].distanceTo(spacePos[sp])<7.2&&bridges.length<22) bridges.push([si,sp]);
  const spTotal=spConns.length+bridges.length;
  const spPA=new Float32Array(spTotal*6),spCA=new Float32Array(spTotal*6);
  spConns.forEach(([i,j],k)=>{spPA.set([spacePos[i].x,spacePos[i].y,spacePos[i].z,spacePos[j].x,spacePos[j].y,spacePos[j].z],k*6);spCA.set([0.18,0.12,0.38,0.18,0.12,0.38],k*6);});
  bridges.forEach(([si,sp],k)=>{const p1=surfPos[si],p2=spacePos[sp];spPA.set([p1.x,p1.y,p1.z,p2.x,p2.y,p2.z],(spConns.length+k)*6);spCA.set([0.14,0.22,0.48,0.14,0.22,0.48],(spConns.length+k)*6);});
  const spGeo=new THREE.BufferGeometry();
  spGeo.setAttribute('position',new THREE.BufferAttribute(spPA,3));
  spGeo.setAttribute('color',new THREE.BufferAttribute(spCA,3));
  const spLines=new THREE.LineSegments(spGeo,new THREE.LineBasicMaterial({vertexColors:true,transparent:true,opacity:0.45,depthTest:false}));
  spLines.renderOrder=1; scene.add(spLines);

  const POOL_SIZE=100;
  const ARC_COLORS=[0x1a3d7a,0x2a1a5e,0x153060,0x3d1a7a,0x1a4a8a,0x0e2a5c,0x243080];

  function randomPair() {
    let ni,nj,tries=0;
    const threshold=Math.random()<0.65?3.2:99;
    do{ni=Math.floor(Math.random()*N_SURF);nj=Math.floor(Math.random()*N_SURF);tries++;}
    while((ni===nj||surfPos[ni].distanceTo(surfPos[nj])>threshold)&&tries<50);
    return [ni,nj];
  }

  function makeCurveData(ni,nj) {
    const p1=surfPos[ni],p2=surfPos[nj],dist=p1.distanceTo(p2);
    const midDir=p1.clone().add(p2).multiplyScalar(0.5).normalize();
    const baseR=NODE_R+0.35+dist*0.07;
    return {curve:new THREE.QuadraticBezierCurve3(p1,midDir.clone().multiplyScalar(baseR),p2),midDir,baseR};
  }

  const linePool=[];
  for(let i=0;i<POOL_SIZE;i++){
    const [ni,nj]=randomPair();
    const {curve,midDir,baseR}=makeCurveData(ni,nj);
    const geo=new THREE.BufferGeometry().setFromPoints(curve.getPoints(20));
    const mat=new THREE.LineBasicMaterial({color:ARC_COLORS[Math.floor(Math.random()*ARC_COLORS.length)],transparent:true,opacity:0,depthTest:false,depthWrite:false});
    const line=new THREE.Line(geo,mat); line.renderOrder=1; globeGroup.add(line);
    const [nni,nnj]=randomPair(); const next=makeCurveData(nni,nnj);
    linePool.push({geo,mat,curve,midDir,baseR,ni,nj,nextNi:nni,nextNj:nnj,nextCurve:next.curve,nextMidDir:next.midDir,nextBaseR:next.baseR,
      opacity:0,maxOp:0.15+Math.random()*0.28,holdTime:1.6+Math.random()*4.2,timer:0,
      delay:Math.random()*6,phase:'pre',ph:Math.random()*Math.PI*2,
      pSpeed:0.010+Math.random()*0.024,midAmp:0.10+Math.random()*0.28,lerpT:0});
  }

  const _mid=new THREE.Vector3();
  function rebuildArcGeo(a){
    _mid.copy(a.midDir).multiplyScalar(a.baseR+Math.sin(a.ph)*a.midAmp);
    a.curve.v0.copy(surfPos[a.ni]);a.curve.v1.copy(_mid);a.curve.v2.copy(surfPos[a.nj]);
    const pts=a.curve.getPoints(20),pos=a.geo.attributes.position;
    pts.forEach((p,i)=>pos.setXYZ(i,p.x,p.y,p.z));pos.needsUpdate=true;
  }
  function rebuildLerpedGeo(a,lt){
    const p1=new THREE.Vector3().lerpVectors(surfPos[a.ni],surfPos[a.nextNi],lt);
    const p2=new THREE.Vector3().lerpVectors(surfPos[a.nj],surfPos[a.nextNj],lt);
    const md=new THREE.Vector3().lerpVectors(a.midDir,a.nextMidDir,lt).normalize();
    _mid.copy(md).multiplyScalar(a.baseR+(a.nextBaseR-a.baseR)*lt+Math.sin(a.ph)*a.midAmp*(1-lt));
    a.curve.v0.copy(p1);a.curve.v1.copy(_mid);a.curve.v2.copy(p2);
    const pts=a.curve.getPoints(20),pos=a.geo.attributes.position;
    pts.forEach((p,i)=>pos.setXYZ(i,p.x,p.y,p.z));pos.needsUpdate=true;
  }

  const sigGeo=new THREE.SphereGeometry(0.052,6,6);
  const signals=Array.from({length:14},()=>{
    const mat=new THREE.MeshBasicMaterial({color:0x7ab8ff,transparent:true,opacity:0.95,depthTest:false});
    const mesh=new THREE.Mesh(sigGeo,mat);
    mesh.visible=false;mesh.renderOrder=3;globeGroup.add(mesh);
    return {mesh,t:0,speed:0.015+Math.random()*0.022,active:false,cd:Math.random()*3,curve:null,destNj:0};
  });

  let mx=0,my=0;
  window.addEventListener('mousemove',e=>{mx=e.clientX/window.innerWidth-.5;my=e.clientY/window.innerHeight-.5;});

  let t=0;
  function animate(){
    requestAnimationFrame(animate); t+=0.016;
    camera.position.x+=(mx*5-camera.position.x)*0.055;
    camera.position.y+=(-my*3.2-camera.position.y)*0.055;
    camera.lookAt(0,0,0);
    globeGroup.rotation.y+=0.0014;
    globeGroup.rotation.x=Math.sin(t*0.09)*0.04;
    globeMat.emissive.setRGB(0.02+Math.sin(t*0.4)*0.008,0.045,0.09+Math.sin(t*0.4)*0.012);
    surfNodes.forEach(n=>{n.ph+=0.024;n.glow=Math.max(0,n.glow-0.028);n.m.scale.setScalar(1+Math.sin(n.ph)*0.3+n.glow*0.7);n.mat.opacity=0.65+Math.sin(n.ph)*0.28+n.glow*0.35;});
    spaceNodes.forEach(n=>{n.ph+=0.018;n.glow=Math.max(0,n.glow-0.022);n.m.scale.setScalar(1+Math.sin(n.ph)*0.25+n.glow*0.5);n.mat.opacity=0.28+Math.sin(n.ph)*0.16+n.glow*0.28;});
    spLines.material.opacity=0.30+Math.sin(t*0.65)*0.10;
    linePool.forEach(a=>{
      a.ph+=a.pSpeed;
      const dz=0.42+0.58*((a.curve.v1.z+GLOBE_R)/(2*GLOBE_R));
      if(a.phase==='pre'){a.delay-=0.016;if(a.delay<=0)a.phase='in';}
      else if(a.phase==='in'){a.opacity=Math.min(a.maxOp,a.opacity+0.016);a.mat.opacity=a.opacity*dz;rebuildArcGeo(a);if(a.opacity>=a.maxOp-0.002){a.phase='hold';a.timer=0;}}
      else if(a.phase==='hold'){a.mat.opacity=a.maxOp*dz*(0.78+Math.sin(t*1.5+a.ni*0.9)*0.22);rebuildArcGeo(a);a.timer+=0.016;if(a.timer>=a.holdTime){const[nni,nnj]=randomPair();const next=makeCurveData(nni,nnj);a.nextNi=nni;a.nextNj=nnj;a.nextCurve=next.curve;a.nextMidDir=next.midDir;a.nextBaseR=next.baseR;a.lerpT=0;a.phase='out';}}
      else if(a.phase==='out'){a.opacity=Math.max(0,a.opacity-0.013);a.mat.opacity=a.opacity*dz;a.lerpT=Math.min(1,a.lerpT+0.022);rebuildLerpedGeo(a,a.lerpT);if(a.opacity<=0){a.ni=a.nextNi;a.nj=a.nextNj;a.midDir.copy(a.nextMidDir);a.baseR=a.nextBaseR;a.maxOp=0.15+Math.random()*0.28;a.holdTime=1.6+Math.random()*4.2;a.midAmp=0.10+Math.random()*0.28;a.pSpeed=0.010+Math.random()*0.024;a.lerpT=0;a.timer=0;a.phase='in';}}
    });
    signals.forEach(s=>{
      if(!s.active){s.cd-=0.016;if(s.cd<=0){const live=linePool.filter(a=>a.phase==='hold');if(live.length>0){const pick=live[Math.floor(Math.random()*live.length)];s.curve=new THREE.QuadraticBezierCurve3(pick.curve.v0.clone(),pick.curve.v1.clone(),pick.curve.v2.clone());s.destNj=pick.nj;s.t=0;s.active=true;s.mesh.visible=true;s.cd=0.6+Math.random()*2.5;}else{s.cd=0.4;}}}
      else{s.t+=s.speed;if(s.t>=1){s.active=false;s.mesh.visible=false;surfNodes[s.destNj%N_SURF].glow=2.2;}else{s.mesh.position.copy(s.curve.getPoint(s.t));}}
    });
    renderer.render(scene,camera);
  }
  animate();

  const techs = [
    {name:'Claude API',       type:'AI Reasoning &middot; Anthropic'},
    {name:'Gemini 2.0',       type:'AI Vision &middot; Google'},
    {name:'HeyGen',           type:'AI Video &middot; Avatar'},
    {name:'ElevenLabs',       type:'AI Audio &middot; TTS'},
    {name:'Three.js',         type:'3D Graphics &middot; WebGL'},
    {name:'Tone.js',          type:'Audio &middot; Web'},
    {name:'FFmpeg',           type:'Video Processing'},
    {name:'Jetpack Compose',  type:'Android UI &middot; Kotlin'},
    {name:'Kotlin',           type:'Android &middot; JVM'},
    {name:'React',            type:'Frontend &middot; Web'},
    {name:'Svelte',           type:'Frontend &middot; Web'},
    {name:'Python',           type:'Backend &middot; ML'},
    {name:'Unity / C#',       type:'Game Engine'},
    {name:'Node.js',          type:'Backend &middot; Runtime'},
    {name:'Java',             type:'Backend &middot; Android'},
  ];
  const track=document.getElementById('mqtrack');
  [...techs,...techs].forEach(item=>{const d=document.createElement('div');d.className='mq-card';d.innerHTML=`<div class="mq-name">${item.name}</div><div class="mq-type">${item.type}</div>`;track.appendChild(d);});

  document.querySelectorAll('.ptab').forEach(tab=>{tab.addEventListener('click',()=>{document.querySelectorAll('.ptab').forEach(t=>t.classList.remove('on'));document.querySelectorAll('.ppanel').forEach(p=>p.classList.remove('on'));tab.classList.add('on');document.getElementById(tab.dataset.panel).classList.add('on');});});

  const io=new IntersectionObserver(entries=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target);}});},{threshold:0.15});
  document.querySelectorAll('.from-left, .from-right').forEach(el=>io.observe(el));

})();
</script>

<?php wp_footer(); ?>
</body>
</html>


