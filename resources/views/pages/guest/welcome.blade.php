<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Niva Ecotech Pvt. Ltd. — Solar EPC, BESS, Open Access &amp; Rooftop Power Plants</title>
<meta name="description" content="Niva Ecotech: Utility-scale solar parks, rooftop solar EPC, open access solar and battery energy storage systems. 9+ years, 2000+ MW delivered across India.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{
  --ink:#0A1614;
  --deep:#0E2623;
  --deep-2:#153A35;
  --deep-3:#1B4941;
  --paper:#EEF0E7;
  --paper-2:#E3E6D9;
  --amber:#EE7532;
  --brand-gradient:linear-gradient(135deg, #F6A753, #EE7532);
  --amber-soft:#F6A753;
  --copper:#C1592C;
  --white:#F7F5EE;
  --line-dark:rgba(238,117,50,0.22);
  --line-light:rgba(10,22,20,0.12);
  --font-display:'Space Grotesk',sans-serif;
  --font-body:'Inter',sans-serif;
  --font-mono:'IBM Plex Mono',monospace;
  --maxw:1180px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:var(--font-body);
  color:var(--ink);
  background:var(--paper);
  line-height:1.55;
  -webkit-font-smoothing:antialiased;
}
img{max-width:100%;display:block;}
a{color:inherit;text-decoration:none;}
.wrap{max-width:var(--maxw);margin:0 auto;padding:0 28px;}
h1,h2,h3,h4{font-family:var(--font-display);font-weight:600;letter-spacing:-0.01em;line-height:1.08;}
.eyebrow{
  font-family:var(--font-mono);
  font-size:12.5px;
  letter-spacing:0.14em;
  text-transform:uppercase;
  display:flex;align-items:center;gap:10px;
  margin-bottom:16px;
}
.eyebrow::before{content:"";width:22px;height:1px;background:currentColor;opacity:0.5;display:inline-block;}
@media (prefers-reduced-motion: reduce){
  *{animation-duration:0.001ms !important;animation-iteration-count:1 !important;transition-duration:0.001ms !important;scroll-behavior:auto !important;}
}

/* ===== NAV ===== */
header{
  position:sticky;top:0;z-index:100;
  background:rgba(14,38,35,0.92);
  backdrop-filter:blur(10px);
  border-bottom:1px solid var(--line-dark);
  color:var(--white);
}
.navbar{display:flex;align-items:center;justify-content:space-between;padding:16px 28px;max-width:var(--maxw);margin:0 auto;}
.brand{display:flex;align-items:center;gap:11px;}
.brand-mark{
  width:38px;height:38px;border-radius:9px;
  background:linear-gradient(135deg,var(--amber),var(--copper));
  display:flex;align-items:center;justify-content:center;
  font-family:var(--font-display);font-weight:700;color:var(--ink);font-size:16px;
  flex-shrink:0;
}
.brand-text{line-height:1.2; padding-left: 6px;}
.brand-text strong{font-family:var(--font-display);font-size:16.5px;letter-spacing:0.01em;display:block;}
.brand-text span{font-family:var(--font-mono);font-size:10.5px;color:var(--amber-soft);text-transform:uppercase;letter-spacing:0.08em;}
nav.links{display:flex;gap:28px;align-items:center;}
nav.links a{font-size:14.5px;color:rgba(247,245,238,0.78);position:relative;padding:4px 0;transition:color .2s;}
nav.links a:hover,nav.links a.active{color:var(--white);}
nav.links a.active::after{content:"";position:absolute;left:0;right:0;bottom:-6px;height:2px;background:var(--brand-gradient);border-radius:2px;}
.nav-cta{
  font-family:var(--font-mono);font-size:13px;
  background:var(--brand-gradient);color:var(--ink);
  padding:9px 16px;border-radius:7px;font-weight:500;
  white-space:nowrap;transition:background .2s, transform .2s;
}
.nav-cta:hover{background:var(--amber-soft);transform:translateY(-1px);}
.burger{display:none;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:6px;}
.burger span{width:22px;height:2px;background:var(--white);border-radius:2px;}
@media (max-width:920px){
  nav.links{position:fixed;top:71px;left:0;right:0;bottom:0;background:var(--deep);flex-direction:column;padding:36px 28px;gap:22px;transform:translateX(100%);transition:transform .3s ease;overflow-y:auto;}
  nav.links.open{transform:translateX(0);}
  nav.links a{font-size:19px;}
  .nav-cta{display:none;}
  .burger{display:flex;}
  .brand-text{display:none;}
}

/* ===== HERO ===== */
.hero{
  position:relative;overflow:hidden;
  background:
    radial-gradient(ellipse 900px 500px at 78% -10%, rgba(240,169,59,0.16), transparent 60%),
    linear-gradient(180deg,var(--deep) 0%, var(--deep-2) 100%);
  color:var(--white);
  padding:88px 0 0;
}
.panel-grid{
  position:absolute;inset:0;opacity:0.5;pointer-events:none;
  background-image:
    linear-gradient(var(--line-dark) 1px, transparent 1px),
    linear-gradient(90deg, var(--line-dark) 1px, transparent 1px);
  background-size:46px 46px;
  mask-image:linear-gradient(180deg, transparent, black 15%, black 65%, transparent);
}
.hero-inner{position:relative;display:grid;grid-template-columns:1.15fr 0.85fr;gap:40px;align-items:center;padding-bottom:60px;}
.hero h1{font-size:clamp(34px,4.6vw,58px);margin-bottom:22px;}
.hero h1 em{font-style:normal;background:var(--brand-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.hero p.lede{font-size:17.5px;color:rgba(247,245,238,0.82);max-width:520px;margin-bottom:30px;}
.hero-ctas{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:46px;}
.btn{
  font-family:var(--font-body);font-weight:600;font-size:14.5px;
  padding:14px 24px;border-radius:8px;display:inline-flex;align-items:center;gap:8px;
  transition:transform .2s, box-shadow .2s, background .2s;
  border:1px solid transparent;cursor:pointer;
}
.btn-primary{background:var(--brand-gradient);color:var(--ink);}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 24px -8px rgba(240,169,59,0.5);}
.btn-ghost{border-color:rgba(247,245,238,0.3);color:var(--white);}
.btn-ghost:hover{border-color:var(--amber-soft);color:var(--amber-soft);}

/* power flow meter — signature element */
.meter{position:relative;}
.meter-svg{width:100%;height:auto;}
.meter-label{font-family:var(--font-mono);font-size:10px;fill:rgba(247,245,238,0.55);letter-spacing:0.05em;text-transform:uppercase;}
.meter-value{font-family:var(--font-mono);font-size:13px;fill:var(--amber-soft);font-weight:500;}
.flow-dot{animation:flow 3.4s linear infinite;}
@keyframes flow{
  0%{offset-distance:0%;opacity:0;}
  8%{opacity:1;}
  92%{opacity:1;}
  100%{offset-distance:100%;opacity:0;}
}
.flow-path{offset-path:path('M8,90 C120,90 140,20 260,20 S 400,90 520,90 S 620,20 700,20');}

.stat-strip{
  border-top:1px solid var(--line-dark);
  background:rgba(0,0,0,0.14);
  position:relative;
}
.stat-strip .wrap{display:grid;grid-template-columns:repeat(4,1fr);}
.stat-cell{padding:26px 24px;border-right:1px solid var(--line-dark);}
.stat-cell:last-child{border-right:none;}
.stat-num{font-family:var(--font-mono);font-size:clamp(24px,3vw,34px);color:var(--amber-soft);font-weight:500;}
.stat-num sup{font-size:0.5em;top:-0.9em;background:var(--brand-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.stat-cap{font-size:12.5px;color:rgba(247,245,238,0.65);margin-top:4px;text-transform:uppercase;letter-spacing:0.06em;}
@media (max-width:760px){
  .hero-inner{grid-template-columns:1fr;}
  .stat-strip .wrap{grid-template-columns:repeat(2,1fr);}
  .stat-cell{border-bottom:1px solid var(--line-dark);}
}

/* ===== GENERIC SECTION ===== */
section{padding:96px 0;}
.section-head{max-width:640px;margin-bottom:52px;}
.section-head h2{font-size:clamp(26px,3.4vw,38px);}
.section-head p{color:rgba(10,22,20,0.68);font-size:16px;margin-top:14px;}
.dark{background:var(--deep);color:var(--white);}
.dark .section-head p{color:rgba(247,245,238,0.7);}
.dark .eyebrow{color:var(--amber-soft);}
.light .eyebrow{color:var(--copper);}

/* ===== ABOUT ===== */
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start;}
.about-copy p{margin-bottom:16px;color:rgba(10,22,20,0.78);}
.about-points{list-style:none;margin-top:26px;display:grid;gap:14px;}
.about-points li{display:flex;gap:12px;align-items:flex-start;font-size:15px;}
.about-points li::before{
  content:"";flex-shrink:0;width:8px;height:8px;border-radius:2px;background:var(--copper);margin-top:6px;transform:rotate(45deg);
}
.about-media{position:relative;}
.about-photo{border-radius:14px;overflow:hidden;aspect-ratio:4/3;background:linear-gradient(135deg,var(--deep-3),var(--deep));display:flex;align-items:center;justify-content:center;position:relative;}
.about-photo .sun-icon{width:56px;height:56px;opacity:0.9;}
.about-badge{
  position:absolute;bottom:-24px;left:-24px;background:var(--white);border-radius:12px;padding:18px 22px;
  box-shadow:0 18px 40px -14px rgba(10,22,20,0.35);border:1px solid var(--line-light);
}
.about-badge .num{font-family:var(--font-mono);font-size:26px;color:var(--copper);font-weight:500;}
.about-badge .cap{font-size:12px;text-transform:uppercase;letter-spacing:0.06em;color:rgba(10,22,20,0.6);}
@media (max-width:820px){.about-grid{grid-template-columns:1fr;gap:48px;}.about-badge{position:static;margin-top:16px;display:inline-block;}}

/* ===== WORK PROFILE ===== */
.profile-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;}
.profile-card{
  background:var(--white);border:1px solid var(--line-light);border-radius:14px;padding:30px 24px;
  transition:transform .25s ease, box-shadow .25s ease, border-color .25s;position:relative;overflow:hidden;
}
.profile-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px -18px rgba(10,22,20,0.28);border-color:var(--copper);}
.profile-card .idx{font-family:var(--font-mono);font-size:12px;color:var(--copper);letter-spacing:0.08em;}
.profile-icon{
  width:46px;height:46px;border-radius:10px;background:var(--paper-2);
  display:flex;align-items:center;justify-content:center;margin:16px 0 18px;
}
.profile-icon svg{width:24px;height:24px;stroke:var(--deep);}
.profile-card h3{font-size:18px;margin-bottom:10px;}
.profile-card p{font-size:14px;color:rgba(10,22,20,0.68);}
.profile-tags{margin-top:16px;display:flex;flex-wrap:wrap;gap:6px;}
.profile-tags span{font-family:var(--font-mono);font-size:10.5px;background:var(--paper-2);padding:4px 8px;border-radius:5px;color:rgba(10,22,20,0.65);}
@media (max-width:980px){.profile-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:560px){.profile-grid{grid-template-columns:1fr;}}

/* ===== METHODOLOGY ===== */
.method-track{position:relative;}
.method-list{display:grid;grid-template-columns:repeat(6,1fr);gap:0;position:relative;}
.method-list::before{
  content:"";position:absolute;top:23px;left:5%;right:5%;height:1px;
  background:repeating-linear-gradient(90deg, var(--amber) 0 8px, transparent 8px 16px);opacity:0.5;
}
.method-step{position:relative;padding:0 12px;text-align:left;}
.method-num{
  width:46px;height:46px;border-radius:50%;border:1px solid var(--line-dark);background:var(--deep-2);
  display:flex;align-items:center;justify-content:center;font-family:var(--font-mono);font-size:14px;color:var(--amber-soft);
  margin-bottom:18px;position:relative;z-index:1;
}
.method-step h4{font-size:15px;margin-bottom:8px;color:var(--white);}
.method-step p{font-size:13px;color:rgba(247,245,238,0.62);}
@media (max-width:920px){
  .method-list{grid-template-columns:repeat(2,1fr);gap:32px 20px;}
  .method-list::before{display:none;}
}

/* ===== TEAM ===== */
.team-note{font-size:13.5px;color:rgba(10,22,20,0.55);margin-top:-30px;margin-bottom:44px;font-style:italic;}
.team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;}
.team-card{background:var(--white);border:1px solid var(--line-light);border-radius:14px;overflow:hidden;transition:transform .25s;}
.team-card:hover{transform:translateY(-5px);}
.team-photo{aspect-ratio:1;background:linear-gradient(135deg,var(--deep-3),var(--deep-2));display:flex;align-items:center;justify-content:center;}
.team-photo span{font-family:var(--font-display);font-size:26px;color:var(--amber-soft);}
.team-info{padding:16px 18px 20px;}
.team-info h4{font-size:15.5px;margin-bottom:3px;}
.team-info .role{font-family:var(--font-mono);font-size:11.5px;color:var(--copper);text-transform:uppercase;letter-spacing:0.05em;}
@media (max-width:980px){.team-grid{grid-template-columns:repeat(2,1fr);}}

/* ===== BLOGS ===== */
.blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px;}
.blog-card{background:var(--white);border-radius:14px;overflow:hidden;border:1px solid var(--line-light);transition:transform .25s, box-shadow .25s;display:flex;flex-direction:column;}
.blog-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px -18px rgba(10,22,20,0.25);}
.blog-thumb{aspect-ratio:16/10;background:linear-gradient(140deg,var(--paper-2),var(--amber-soft) 180%);position:relative;overflow:hidden;}
.blog-thumb .tag{position:absolute;top:14px;left:14px;background:var(--ink);color:var(--white);font-family:var(--font-mono);font-size:10.5px;padding:5px 10px;border-radius:5px;text-transform:uppercase;letter-spacing:0.05em;}
.blog-body{padding:20px 22px 24px;flex:1;display:flex;flex-direction:column;}
.blog-date{font-family:var(--font-mono);font-size:11.5px;color:rgba(10,22,20,0.5);margin-bottom:10px;}
.blog-body h3{font-size:17px;margin-bottom:10px;}
.blog-body p{font-size:13.5px;color:rgba(10,22,20,0.65);flex:1;}
.blog-read{margin-top:16px;font-size:13px;font-weight:600;color:var(--copper);display:inline-flex;align-items:center;gap:6px;}
@media (max-width:980px){.blog-grid{grid-template-columns:1fr 1fr;}}
@media (max-width:640px){.blog-grid{grid-template-columns:1fr;}}

/* ===== GALLERY / VIDEOS ===== */
.gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.video-card{position:relative;aspect-ratio:16/10;border-radius:14px;overflow:hidden;cursor:pointer;background:linear-gradient(150deg,var(--deep-3),var(--deep));}
.video-card::after{content:"";position:absolute;inset:0;background:linear-gradient(0deg, rgba(10,22,20,0.85), transparent 55%);}
.video-meta{position:absolute;left:16px;right:16px;bottom:14px;z-index:2;}
.video-meta .vtag{font-family:var(--font-mono);font-size:10.5px;color:var(--amber-soft);text-transform:uppercase;letter-spacing:0.05em;}
.video-meta h4{color:var(--white);font-size:15px;margin-top:4px;}
.play-btn{
  position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);z-index:2;
  width:56px;height:56px;border-radius:50%;background:rgba(247,245,238,0.14);border:1px solid rgba(247,245,238,0.4);
  display:flex;align-items:center;justify-content:center;backdrop-filter:blur(4px);transition:background .2s, transform .2s;
}
.video-card:hover .play-btn{background:var(--brand-gradient);transform:translate(-50%,-50%) scale(1.08);}
.play-btn svg{width:18px;height:18px;fill:var(--white);margin-left:2px;}
.video-card:hover .play-btn svg{fill:var(--ink);}
.solar-cells{position:absolute;inset:0;opacity:0.35;background-image:linear-gradient(var(--line-dark) 1px,transparent 1px),linear-gradient(90deg,var(--line-dark) 1px,transparent 1px);background-size:20px 20px;}
@media (max-width:980px){.gallery-grid{grid-template-columns:1fr 1fr;}}
@media (max-width:640px){.gallery-grid{grid-template-columns:1fr;}}

/* ===== TRUST STRIP ===== */
.trust{padding:40px 0;border-top:1px solid var(--line-light);border-bottom:1px solid var(--line-light);}
.trust .wrap{display:flex;justify-content:space-between;flex-wrap:wrap;gap:20px;align-items:center;}
.trust-item{font-family:var(--font-mono);font-size:12px;text-transform:uppercase;letter-spacing:0.06em;color:rgba(10,22,20,0.55);display:flex;align-items:center;gap:8px;}
.trust-item svg{width:16px;height:16px;stroke:var(--copper);}

/* ===== CONTACT ===== */
.contact-grid{display:grid;grid-template-columns:0.9fr 1.1fr;gap:56px;}
.contact-info h3{font-size:20px;margin-bottom:18px;color:var(--white);}
.contact-line{display:flex;gap:12px;margin-bottom:16px;align-items:flex-start;font-size:14.5px;color:rgba(247,245,238,0.82);}
.contact-line svg{width:18px;height:18px;stroke:var(--amber-soft);flex-shrink:0;margin-top:2px;}
.social-row{display:flex;gap:12px;margin-top:26px;}
.social-row a{width:38px;height:38px;border-radius:8px;border:1px solid var(--line-dark);display:flex;align-items:center;justify-content:center;transition:background .2s,border-color .2s;}
.social-row a:hover{background:var(--brand-gradient);border-color:transparent;}
.social-row a svg{width:16px;height:16px;stroke:var(--amber-soft);}
.social-row a:hover svg{stroke:var(--ink);}
.form-card{background:var(--white);color:var(--ink);border-radius:16px;padding:34px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.field{display:flex;flex-direction:column;gap:6px;}
.field label{font-size:12px;font-family:var(--font-mono);text-transform:uppercase;letter-spacing:0.05em;color:rgba(10,22,20,0.55);}
.field input,.field select,.field textarea{
  border:1px solid var(--line-light);border-radius:8px;padding:12px 14px;font-family:var(--font-body);font-size:14.5px;background:var(--paper);color:var(--ink);
}
.field textarea{resize:vertical;min-height:88px;}
.field input:focus,.field select:focus,.field textarea:focus{outline:2px solid var(--copper);outline-offset:1px;}
.form-card .btn-primary{width:100%;justify-content:center;margin-top:6px;background:var(--copper);color:var(--white);}
.form-card .btn-primary:hover{background:var(--ink);}
@media (max-width:920px){.contact-grid{grid-template-columns:1fr;}.form-row{grid-template-columns:1fr;}}

/* ===== FOOTER ===== */
footer{background:var(--ink);color:rgba(247,245,238,0.75);padding:56px 0 24px;}
.footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1.1fr;gap:40px;margin-bottom:44px;}
.footer-grid h4{color:var(--white);font-size:14px;margin-bottom:16px;text-transform:uppercase;letter-spacing:0.05em;font-family:var(--font-mono);font-weight:500;}
.footer-grid ul{list-style:none;display:grid;gap:10px;font-size:14px;}
.footer-grid ul a:hover{color:var(--amber-soft);}
.footer-bottom{border-top:1px solid rgba(247,245,238,0.12);padding-top:22px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:12.5px;color:rgba(247,245,238,0.45);}

/* reveal on scroll */
.reveal{opacity:0;transform:translateY(18px);transition:opacity .7s ease, transform .7s ease;}
.reveal.in{opacity:1;transform:translateY(0);}

/* back to top / whatsapp */
.float-btn{
  position:fixed;right:22px;bottom:22px;z-index:90;
  width:50px;height:50px;border-radius:50%;background:var(--copper);color:var(--white);
  display:flex;align-items:center;justify-content:center;box-shadow:0 10px 26px -8px rgba(0,0,0,0.4);
  transition:transform .2s;
}
.float-btn:hover{transform:scale(1.06);}
.float-btn svg{width:22px;height:22px;stroke:var(--white);}
</style>
</head>
<body>

<header>
  <div class="navbar">
    <a href="#home" class="brand">
      <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo" style="height: 48px; width: auto; flex-shrink: 0;">
      <div class="brand-text">
        <strong>NIVA ECOTECH</strong>
        <span>Committed to ecological revolution</span>
      </div>
    </a>
    <nav class="links" id="navLinks">
      <a href="#home" class="active">Home</a>
      <a href="#about">About Us</a>
      <a href="#work">Work Profile</a>
      <a href="#contact">Contact</a>
    </nav>
    <a href="tel:+919890993201" class="nav-cta">+91 989 099 3201</a>
    <button class="burger" id="burgerBtn" aria-label="Toggle menu"><span></span><span></span><span></span></button>
  </div>
</header>

<!-- HERO -->
<section class="hero" id="home" style="padding-top:88px;">
  <div class="panel-grid"></div>
  <div class="wrap hero-inner">
    <div>
      <p class="eyebrow" style="color:var(--amber-soft);">Solar EPC · BESS · Open Access · Rooftop</p>
      <h1>Engineering India's shift to <em>reliable, clean power.</em></h1>
      <p class="lede">Niva Ecotech designs, builds and operates utility-scale solar parks, rooftop plants, open access solar and battery storage systems &mdash; turning sunlight into dependable, financially sound energy for industry and grid.</p>
      <div class="hero-ctas">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
        <a href="#work" class="btn btn-ghost">Explore Work Profile</a>
      </div>
    </div>
    <div class="meter">
      <svg class="meter-svg" viewBox="0 0 720 180" xmlns="http://www.w3.org/2000/svg">
        <path class="flow-path" d="M8,90 C120,90 140,20 260,20 S 400,90 520,90 S 620,20 700,20" fill="none" stroke="rgba(240,169,59,0.35)" stroke-width="1.5" stroke-dasharray="2 6"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path" style="animation-delay:1.2s;"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path" style="animation-delay:2.4s;"/>
        <g>
          <circle cx="8" cy="90" r="16" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="8" y="94" text-anchor="middle" font-size="14" fill="#F0A93B">&#9728;</text>
          <text x="8" y="122" text-anchor="middle" class="meter-label">Sun</text>
        </g>
        <g>
          <rect x="248" y="8" width="24" height="24" rx="4" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="260" y="52" text-anchor="middle" class="meter-label">Array</text>
        </g>
        <g>
          <rect x="508" y="78" width="24" height="24" rx="4" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="520" y="122" text-anchor="middle" class="meter-label">BESS</text>
        </g>
        <g>
          <circle cx="700" cy="20" r="16" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="700" y="24" text-anchor="middle" font-size="11" fill="#F0A93B">GRID</text>
          <text x="700" y="52" text-anchor="middle" class="meter-label">Export</text>
        </g>
        <text x="360" y="165" text-anchor="middle" class="meter-value">Live generation flow &mdash; site to grid</text>
      </svg>
    </div>
  </div>
  <div class="stat-strip">
    <div class="wrap">
      <div class="stat-cell"><div class="stat-num">09<sup>yr</sup></div><div class="stat-cap">Years of Experience</div></div>
      <div class="stat-cell"><div class="stat-num">2000<sup>+</sup></div><div class="stat-cap">Megawatts Delivered</div></div>
      <div class="stat-cell"><div class="stat-num">40<sup>+</sup></div><div class="stat-cap">Completed Projects</div></div>
      <div class="stat-cell"><div class="stat-num">25<sup>+</sup></div><div class="stat-cap">Satisfied Clients</div></div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="light" id="about">
  <div class="wrap">
    <div class="about-grid">
      <div class="reveal">
        <p class="eyebrow">About Us</p>
        <h2 style="margin-bottom:20px;">Empowering your future with sustainable excellence.</h2>
        <div class="about-copy">
          <p>Niva Ecotech Pvt. Ltd. is a Pune-headquartered renewable energy company committed to the ecological revolution. For over nine years we've partnered with industries, developers and institutions across India to plan, build and operate solar assets that perform for decades, not just years.</p>
          <p>From project planning and regulatory documentation to on-grid tie-ups, commissioning and long-term operations &amp; maintenance, we run the full lifecycle of a power plant in-house &mdash; so clients get one accountable partner instead of a chain of contractors.</p>
        </div>
        <ul class="about-points">
          <li><strong>Expertise that matters</strong> &mdash; an in-house team spanning design, structural, electrical and grid-compliance engineering.</li>
          <li><strong>Turnkey convenience</strong> &mdash; single-window EPC from feasibility study to grid synchronisation.</li>
          <li><strong>Transparent communication</strong> &mdash; milestone reporting throughout construction and generation.</li>
          <li><strong>Proven track record</strong> &mdash; 2000+ MW of cumulative project experience across plant types.</li>
        </ul>
      </div>
      <div class="reveal">
        <div class="about-photo">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="#F0A93B" stroke-width="1.4"><circle cx="12" cy="12" r="4.2"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg>
        </div>
        <div class="about-badge">
          <div class="num">9+</div>
          <div class="cap">Years in Renewable&nbsp;Energy</div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="trust light">
  <div class="wrap">
    <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z"/></svg>MNRE-aligned EPC practices</div>
    <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>Grid-tie &amp; DISCOM liaison</div>
    <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M4 20V10M12 20V4M20 20v-7"/></svg>2000+ MW cumulative capacity</div>
    <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M9 12l2 2 4-4M21 12a9 9 0 1 1-9-9"/></svg>End-to-end O&amp;M contracts</div>
  </div>
</div>

<!-- WORK PROFILE -->
<section id="work" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Work Profile</p>
      <h2>Four ways we put sunlight to work.</h2>
      <p>Every plant type below is delivered by the same in-house EPC team &mdash; from site feasibility through to commissioning and long-term operations.</p>
    </div>
    <div class="profile-grid">
      <div class="profile-card reveal">
        <span class="idx">01 / Utility Scale</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg></div>
        <h3>Solar Power Plants</h3>
        <p>Large, ground-mounted solar parks engineered for maximum yield and grid stability &mdash; from land assessment and array layout to synchronisation.</p>
        <div class="profile-tags"><span>Ground-mount</span><span>PPA-ready</span><span>MW-scale</span></div>
      </div>
      <div class="profile-card reveal">
        <span class="idx">02 / Storage</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="3" y="7" width="16" height="10" rx="1.5"/><path d="M19 10h2v4h-2"/><path d="M8 10l-1.5 3H9L7.5 16"/></svg></div>
        <h3>BESS &mdash; Battery Storage</h3>
        <p>Battery Energy Storage Systems that firm up solar output, shift load, and unlock peak-shaving and backup revenue for commercial sites.</p>
        <div class="profile-tags"><span>Peak shaving</span><span>Hybrid solar+BESS</span><span>Grid firming</span></div>
      </div>
      <div class="profile-card reveal">
        <span class="idx">03 / Group Captive</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1"/></svg></div>
        <h3>Open Access Solar</h3>
        <p>Group-captive and third-party open access plants that let industrial &amp; commercial buyers procure clean power directly at a lower landed cost.</p>
        <div class="profile-tags"><span>Group captive</span><span>Wheeling &amp; banking</span><span>C&amp;I supply</span></div>
      </div>
      <div class="profile-card reveal">
        <span class="idx">04 / Distributed</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/><circle cx="17" cy="6" r="1.4"/></svg></div>
        <h3>Rooftop Solar EPC</h3>
        <p>Design, procurement and construction of rooftop systems for commercial, industrial and residential buildings, sized to real load profiles.</p>
        <div class="profile-tags"><span>Net metering</span><span>Commercial roofs</span><span>Residential</span></div>
      </div>
    </div>
  </div>
</section>

<!-- METHODOLOGY -->
<section id="methodology" class="dark">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Work Methodology</p>
      <h2>From feasibility to full generation, in six stages.</h2>
      <p>A single accountable team carries every project through the same sequence, whether it's a 2 kW rooftop or a 50 MW solar park.</p>
    </div>
    <div class="method-list">
      <div class="method-step reveal"><div class="method-num">01</div><h4>Site Assessment</h4><p>Land/roof survey, shading &amp; irradiance study, load and feasibility analysis.</p></div>
      <div class="method-step reveal"><div class="method-num">02</div><h4>Design &amp; Approvals</h4><p>System design, structural &amp; electrical drawings, DISCOM and regulatory sign-off.</p></div>
      <div class="method-step reveal"><div class="method-num">03</div><h4>Procurement</h4><p>Sourcing tier-1 modules, inverters and BOS components with quality traceability.</p></div>
      <div class="method-step reveal"><div class="method-num">04</div><h4>Construction</h4><p>Civil &amp; structural mounting, module installation, cabling and safety compliance.</p></div>
      <div class="method-step reveal"><div class="method-num">05</div><h4>Grid Synchronisation</h4><p>Testing, commissioning and grid-tie / net-metering synchronisation with DISCOM.</p></div>
      <div class="method-step reveal"><div class="method-num">06</div><h4>O&amp;M &amp; Monitoring</h4><p>Remote performance monitoring, preventive maintenance and generation reporting.</p></div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section id="team" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Our Team</p>
      <h2>The people behind every plant we commission.</h2>
    </div>
    <p class="team-note">Sample leadership layout &mdash; replace with your team's actual names, roles and photos.</p>
    <div class="team-grid">
      <div class="team-card reveal"><div class="team-photo"><span>A</span></div><div class="team-info"><h4>Founder &amp; Director</h4><span class="role">Strategy &amp; Client Partnerships</span></div></div>
      <div class="team-card reveal"><div class="team-photo"><span>H</span></div><div class="team-info"><h4>Head of Engineering</h4><span class="role">Design &amp; Structural</span></div></div>
      <div class="team-card reveal"><div class="team-photo"><span>P</span></div><div class="team-info"><h4>Projects Manager</h4><span class="role">Site Execution &amp; QA</span></div></div>
      <div class="team-card reveal"><div class="team-photo"><span>S</span></div><div class="team-info"><h4>O&amp;M Lead</h4><span class="role">Monitoring &amp; Maintenance</span></div></div>
    </div>
  </div>
</section>

<!-- BLOGS -->
<section id="blogs" class="light" style="background:var(--paper-2);">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Blogs &amp; Insights</p>
      <h2>Notes from the field &mdash; policy, technology and project learnings.</h2>
    </div>
    <div class="blog-grid">
      <article class="blog-card reveal">
        <div class="blog-thumb"><span class="tag">Open Access</span></div>
        <div class="blog-body">
          <div class="blog-date">Aug 2026 &middot; 6 min read</div>
          <h3>Why open access solar is becoming the default for Indian industry</h3>
          <p>How group-captive structures and wheeling rules are letting manufacturers cut power costs without owning a rooftop.</p>
          <a href="#" class="blog-read">Read article &rarr;</a>
        </div>
      </article>
      <article class="blog-card reveal">
        <div class="blog-thumb"><span class="tag">BESS</span></div>
        <div class="blog-body">
          <div class="blog-date">Jul 2026 &middot; 5 min read</div>
          <h3>Battery storage 101: sizing a BESS for a commercial solar plant</h3>
          <p>A practical walkthrough of load profiles, depth of discharge and payback for pairing storage with solar.</p>
          <a href="#" class="blog-read">Read article &rarr;</a>
        </div>
      </article>
      <article class="blog-card reveal">
        <div class="blog-thumb"><span class="tag">Rooftop</span></div>
        <div class="blog-body">
          <div class="blog-date">Jun 2026 &middot; 4 min read</div>
          <h3>Rooftop solar for factories: net metering checklist for 2026</h3>
          <p>The documentation, structural checks and DISCOM steps that determine how fast a rooftop project goes live.</p>
          <a href="#" class="blog-read">Read article &rarr;</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- GALLERY / VIDEOS -->
<section id="gallery" class="dark">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Site Videos &amp; Gallery</p>
      <h2>See the plants, not just the numbers.</h2>
      <p>Drone walkthroughs, commissioning footage and progress reels from live Niva Ecotech sites.</p>
    </div>
    <div class="gallery-grid">
      <div class="video-card reveal"><div class="solar-cells"></div><div class="play-btn"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div><div class="video-meta"><span class="vtag">Drone Walkthrough</span><h4>25 MW Solar Park &mdash; Maharashtra</h4></div></div>
      <div class="video-card reveal"><div class="solar-cells"></div><div class="play-btn"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div><div class="video-meta"><span class="vtag">Commissioning</span><h4>Rooftop EPC &mdash; Industrial Client</h4></div></div>
      <div class="video-card reveal"><div class="solar-cells"></div><div class="play-btn"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div><div class="video-meta"><span class="vtag">Time-lapse</span><h4>BESS Installation &mdash; C&amp;I Site</h4></div></div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="dark">
  <div class="wrap">
    <div class="contact-grid">
      <div class="reveal">
        <p class="eyebrow">Get In Touch</p>
        <h3>Let's power a brighter future together.</h3>
        <p style="color:rgba(247,245,238,0.68);margin-bottom:28px;">Talk to our team about solar parks, rooftop EPC, open access supply or battery storage for your site.</p>
        <div class="contact-line"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.6"/></svg>16/6 Pinnac Apartment, Ground Floor, Vakil Nagar, Erandwane, Pune, Maharashtra 411004</div>
        <div class="contact-line"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg><a href="tel:+919890993201">+91 989 099 3201</a></div>
        <div class="contact-line"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:info@nivaecotech.com">info@nivaecotech.com</a></div>
        <div class="social-row">
          <a href="https://www.facebook.com/nivaecotech" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M14 9h3V6h-3a3 3 0 00-3 3v2H9v3h2v6h3v-6h3l1-3h-4V9a1 1 0 011-1z"/></svg></a>
          <a href="https://www.linkedin.com/company/niva-ecotech-pvt-ltd/people/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="3" y="9" width="4" height="12"/><circle cx="5" cy="5" r="1.6"/><path d="M11 21v-7a3 3 0 016 0v7M17 21v-7"/></svg></a>
        </div>
      </div>
      <div class="reveal">
        <div class="form-card">
          <div class="form-row">
            <div class="field"><label for="fname">Your Name</label><input id="fname" type="text" placeholder="Full name"></div>
            <div class="field"><label for="femail">Your Email</label><input id="femail" type="email" placeholder="you@company.com"></div>
          </div>
          <div class="form-row">
            <div class="field"><label for="fservice">Select a Service</label>
              <select id="fservice">
                <option>Solar Power Plant</option>
                <option>BESS &mdash; Battery Storage</option>
                <option>Open Access Solar</option>
                <option>Rooftop Solar EPC</option>
                <option>Maintenance of Existing Project</option>
              </select>
            </div>
            <div class="field"><label for="fphone">Contact Number</label><input id="fphone" type="tel" placeholder="+91"></div>
          </div>
          <div class="field" style="margin-bottom:18px;">
            <label for="fmsg">Special Request</label>
            <textarea id="fmsg" placeholder="Tell us about your site and requirement"></textarea>
          </div>
          <button type="button" class="btn btn-primary">Request a Callback</button>
        </div>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="brand" style="margin-bottom:14px;">
          <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo" style="height: 48px; width: auto; filter: brightness(0) invert(1);">
        </div>
        <p style="max-width:280px;font-size:13.5px;">"Empowering Your Future with Sustainable Excellence." Solar EPC, BESS, open access and rooftop power plants across India.</p>
      </div>
      <div>
        <h4>Links</h4>
        <ul><li><a href="#">Press Releases</a></li><li><a href="#blogs">Blogs</a></li><li><a href="#">Download Center</a></li><li><a href="#">Company Brochures</a></li></ul>
      </div>
      <div>
        <h4>Know More</h4>
        <ul><li><a href="#work">Work Profile</a></li><li><a href="#methodology">Methodology</a></li><li><a href="#team">Our Team</a></li><li><a href="#">Job Opportunities</a></li></ul>
      </div>
      <div>
        <h4>Stay In Touch</h4>
        <p style="font-size:13px;margin-bottom:14px;">Get updates on new projects &amp; blog posts. We won't spam.</p>
        <div class="field"><input type="email" placeholder="Email address" style="background:rgba(247,245,238,0.06);border-color:rgba(247,245,238,0.18);color:var(--white);"></div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; Niva Ecotech Private Limited 2026. All rights reserved.</span>
      <span>Pune, Maharashtra, India</span>
    </div>
  </div>
</footer>

<a href="tel:+919890993201" class="float-btn" aria-label="Call Niva Ecotech">
  <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
</a>

<script>
// mobile menu
const burger = document.getElementById('burgerBtn');
const navLinks = document.getElementById('navLinks');
burger.addEventListener('click', () => navLinks.classList.toggle('open'));
navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));

// active nav on scroll
const sections = document.querySelectorAll('section[id]');
const navAnchors = document.querySelectorAll('nav.links a');
const setActive = () => {
  let current = sections[0].id;
  sections.forEach(sec => {
    const rect = sec.getBoundingClientRect();
    if (rect.top <= 120) current = sec.id;
  });
  navAnchors.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + current));
};
window.addEventListener('scroll', setActive);
setActive();

// reveal on scroll
const io = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
</body>
</html>
