<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Niva Ecotech Pvt. Ltd. — Solar EPC, BESS, Open Access &amp; Rooftop Power Plants</title>
<meta name="description" content="Niva Ecotech: Utility-scale solar parks, rooftop solar EPC, open access solar and battery energy storage systems. 9+ years, 2000+ MW delivered across India.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<x-favicon />
<meta name="theme-color" content="#0E2623">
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
  --maxw:1200px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;overflow-x:hidden;}
body{
  font-family:var(--font-body);
  color:var(--ink);
  background:var(--paper);
  line-height:1.55;
  -webkit-font-smoothing:antialiased;
  overflow-x:hidden;
  width:100%;
}
img,svg{max-width:100%;height:auto;display:block;}
a{color:inherit;text-decoration:none;}
.wrap{max-width:var(--maxw);margin:0 auto;padding:0 24px;}
@media (min-width:1024px){.wrap{padding:0 32px;}}
@media (max-width:640px){.wrap{padding:0 16px;}}

h1,h2,h3,h4{font-family:var(--font-display);font-weight:600;letter-spacing:-0.01em;line-height:1.15;}
.eyebrow{
  font-family:var(--font-mono);
  font-size:12px;
  letter-spacing:0.12em;
  text-transform:uppercase;
  display:inline-flex;align-items:center;gap:8px;
  margin-bottom:14px;
}
.eyebrow::before{content:"";width:18px;height:1px;background:currentColor;opacity:0.5;display:inline-block;}

@media (prefers-reduced-motion: reduce){
  *{animation-duration:0.001ms !important;animation-iteration-count:1 !important;transition-duration:0.001ms !important;scroll-behavior:auto !important;}
}

/* ===== HEADER & NAVIGATION ===== */
header{
  position:sticky;top:0;z-index:100;
  background:rgba(14,38,35,0.96);
  backdrop-filter:blur(12px);
  -webkit-backdrop-filter:blur(12px);
  border-bottom:1px solid var(--line-dark);
  color:var(--white);
  transition:all .3s ease;
}
.navbar{
  display:flex;align-items:center;justify-content:space-between;
  padding:14px 24px;max-width:var(--maxw);margin:0 auto;
  gap:16px;position:relative;
}
@media (max-width:640px){
  .navbar{padding:12px 16px;}
}
.brand{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0;}
.brand img{height:42px;width:auto;flex-shrink:0;transition:transform .2s ease;}
.brand:hover img{transform:scale(1.04);}
.brand-text{line-height:1.15;display:flex;flex-direction:column;}
.brand-text strong{font-family:var(--font-display);font-size:15.5px;letter-spacing:0.02em;color:var(--white);}
.brand-text span{font-family:var(--font-mono);font-size:10px;color:var(--amber-soft);text-transform:uppercase;letter-spacing:0.06em;}

@media (max-width:480px){
  .brand img{height:36px;}
  .brand-text strong{font-size:14px;}
  .brand-text span{font-size:8.5px;}
}
@media (max-width:360px){
  .brand-text span{display:none;}
}

/* Streamlined Desktop Navigation */
nav.links{display:flex;gap:24px;align-items:center;}
nav.links > a, nav.links > .nav-dropdown > .dropdown-trigger{
  font-size:14.5px;font-weight:500;color:rgba(247,245,238,0.85);position:relative;padding:8px 0;
  transition:color .2s;cursor:pointer;display:inline-flex;align-items:center;gap:5px;
  background:none;border:none;font-family:inherit;
}
nav.links > a:hover, nav.links > .nav-dropdown > .dropdown-trigger:hover,
nav.links > a.active{color:var(--white);}
nav.links > a.active::after{
  content:"";position:absolute;left:0;right:0;bottom:-2px;height:2px;
  background:var(--brand-gradient);border-radius:2px;
}

/* Dropdown Container */
.nav-dropdown{position:relative;}
.dropdown-trigger svg{width:14px;height:14px;transition:transform .25s ease;opacity:0.8;}
.nav-dropdown:hover .dropdown-trigger svg,
.nav-dropdown.active .dropdown-trigger svg,
.nav-dropdown:focus-within .dropdown-trigger svg{transform:rotate(180deg);opacity:1;}

/* Dropdown Menu Box */
.dropdown-menu{
  position:absolute;top:calc(100% + 8px);left:-12px;
  min-width:270px;
  background:rgba(14,38,35,0.98);
  backdrop-filter:blur(16px);
  -webkit-backdrop-filter:blur(16px);
  border:1px solid var(--line-dark);
  border-radius:12px;
  padding:10px;
  box-shadow:0 20px 40px -10px rgba(0,0,0,0.5), 0 0 1px 1px var(--line-dark);
  opacity:0;visibility:hidden;transform:translateY(8px);
  transition:all .25s cubic-bezier(0.16, 1, 0.3, 1);
  z-index:110;
  pointer-events:none;
}
.nav-dropdown:hover .dropdown-menu,
.nav-dropdown.active .dropdown-menu,
.nav-dropdown:focus-within .dropdown-menu{
  opacity:1;visibility:visible;transform:translateY(0);pointer-events:auto;
}
.dropdown-menu a{
  display:flex;align-items:flex-start;gap:12px;padding:10px 12px;
  border-radius:8px;transition:background .2s, color .2s;
  color:rgba(247,245,238,0.85);font-size:13.5px;
}
.dropdown-menu a:hover{
  background:rgba(238,117,50,0.12);
  color:var(--amber-soft);
}
.dropdown-icon{
  width:28px;height:28px;border-radius:6px;background:rgba(238,117,50,0.15);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;
}
.dropdown-icon svg{width:16px;height:16px;stroke:var(--amber-soft);fill:none;}
.dropdown-info strong{display:block;font-size:13.5px;font-weight:600;line-height:1.2;color:var(--white);}
.dropdown-menu a:hover .dropdown-info strong{color:var(--amber-soft);}
.dropdown-info span{display:block;font-size:11px;color:rgba(247,245,238,0.55);margin-top:2px;}

/* Header Actions */
.header-actions{display:flex;align-items:center;gap:14px;}
.nav-phone{
  font-family:var(--font-mono);font-size:12.5px;color:var(--amber-soft);
  display:inline-flex;align-items:center;gap:6px;padding:6px 12px;
  border-radius:6px;border:1px solid var(--line-dark);
  background:rgba(238,117,50,0.08);transition:all .2s;
  white-space:nowrap;
}
.nav-phone svg{width:13px;height:13px;stroke:currentColor;fill:none;}
.nav-phone:hover{background:rgba(238,117,50,0.2);color:var(--white);border-color:var(--amber-soft);}

.nav-cta{
  font-family:var(--font-mono);font-size:12.5px;
  background:var(--brand-gradient);color:var(--ink);
  padding:8px 16px;border-radius:7px;font-weight:600;
  white-space:nowrap;transition:background .2s, transform .2s, box-shadow .2s;
  display:inline-flex;align-items:center;gap:6px;
}
.nav-cta:hover{transform:translateY(-1px);box-shadow:0 6px 16px -4px rgba(240,169,59,0.5);}

/* Burger Button */
.burger{
  display:none;flex-direction:column;justify-content:center;align-items:center;
  gap:5px;background:rgba(255,255,255,0.06);border:1px solid var(--line-dark);
  cursor:pointer;padding:8px;border-radius:8px;width:40px;height:40px;
  transition:all .2s;
}
.burger:hover{background:rgba(255,255,255,0.12);}
.burger span{
  width:20px;height:2px;background:var(--white);border-radius:2px;
  transition:all .3s ease;display:block;
}
.burger.open span:nth-child(1){transform:translateY(7px) rotate(45deg);}
.burger.open span:nth-child(2){opacity:0;transform:scaleX(0);}
.burger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg);}

/* Mobile Drawer - Root Level Fixed Element */
.mobile-nav{
  display:none;
}
@media (max-width:1024px){
  nav.links{display:none;}
  .nav-phone{display:none;}
  .burger{display:flex;}
  
  .mobile-nav{
    display:flex;flex-direction:column;
    position:fixed;top:68px;left:0;right:0;bottom:0;
    width:100%;
    background:rgba(14,38,35,0.98);
    backdrop-filter:blur(24px);
    -webkit-backdrop-filter:blur(24px);
    padding:20px 20px 36px;
    overflow-y:auto;
    -webkit-overflow-scrolling:touch;
    border-top:1px solid var(--line-dark);
    transform:translateY(-100%);
    opacity:0;pointer-events:none;
    transition:transform .3s cubic-bezier(0.16, 1, 0.3, 1), opacity .3s ease;
    z-index:99;
  }
  .mobile-nav.open{
    transform:translateY(0);
    opacity:1;pointer-events:auto;
  }
  .mobile-nav-links{
    display:flex;flex-direction:column;gap:8px;margin-bottom:24px;
  }
  .mobile-nav-links > a{
    font-size:15.5px;font-weight:600;color:var(--white);padding:12px 14px;
    border-radius:8px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);
    display:flex;align-items:center;justify-content:space-between;
  }
  .mobile-nav-links > a:hover,.mobile-nav-links > a.active{
    background:rgba(238,117,50,0.15);color:var(--amber-soft);border-color:var(--line-dark);
  }
  
  /* Mobile Accordion */
  .mobile-accordion{display:flex;flex-direction:column;}
  .mobile-accordion-toggle{
    width:100%;font-size:15.5px;font-weight:600;color:var(--white);padding:12px 14px;
    border-radius:8px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);
    display:flex;align-items:center;justify-content:space-between;cursor:pointer;
    font-family:inherit;text-align:left;
  }
  .mobile-accordion-toggle svg{width:16px;height:16px;transition:transform .25s ease;}
  .mobile-accordion-toggle.expanded{background:rgba(238,117,50,0.12);color:var(--amber-soft);border-color:var(--line-dark);}
  .mobile-accordion-toggle.expanded svg{transform:rotate(180deg);}
  
  .mobile-accordion-content{
    display:none;flex-direction:column;gap:4px;
    padding:8px 8px 8px 14px;margin-top:6px;
    border-left:2px solid var(--amber);margin-left:8px;
  }
  .mobile-accordion-content.open{display:flex;}
  .mobile-accordion-content a{
    font-size:14px;color:rgba(247,245,238,0.85);padding:9px 10px;border-radius:6px;
    display:flex;align-items:center;gap:10px;background:rgba(255,255,255,0.02);
  }
  .mobile-accordion-content a:hover{color:var(--amber-soft);background:rgba(238,117,50,0.12);}
  .mobile-accordion-content a svg{width:15px;height:15px;stroke:var(--amber-soft);flex-shrink:0;fill:none;}

  .mobile-nav-actions{
    display:flex;flex-direction:column;gap:12px;margin-top:auto;padding-top:18px;
    border-top:1px solid var(--line-dark);
  }
  .mobile-nav-actions .nav-phone{
    display:flex;justify-content:center;padding:12px;font-size:14px;width:100%;
  }
  .mobile-nav-actions .nav-cta{
    display:flex;justify-content:center;padding:12px;font-size:14px;width:100%;
  }
}

/* ===== HERO SECTION ===== */
.hero{
  position:relative;overflow:hidden;
  background:
    radial-gradient(ellipse 900px 500px at 78% -10%, rgba(240,169,59,0.16), transparent 60%),
    linear-gradient(180deg,var(--deep) 0%, var(--deep-2) 100%);
  color:var(--white);
  padding:44px 0 0;
}
@media (min-width:768px){.hero{padding:64px 0 0;}}
@media (min-width:1024px){.hero{padding:84px 0 0;}}

.panel-grid{
  position:absolute;inset:0;opacity:0.45;pointer-events:none;
  background-image:
    linear-gradient(var(--line-dark) 1px, transparent 1px),
    linear-gradient(90deg, var(--line-dark) 1px, transparent 1px);
  background-size:46px 46px;
  mask-image:linear-gradient(180deg, transparent, black 15%, black 65%, transparent);
  -webkit-mask-image:linear-gradient(180deg, transparent, black 15%, black 65%, transparent);
}
.hero-inner{
  position:relative;display:grid;grid-template-columns:1.15fr 0.85fr;
  gap:36px;align-items:center;padding-bottom:50px;
}
@media (max-width:980px){
  .hero-inner{grid-template-columns:1fr;gap:36px;padding-bottom:40px;}
}
.hero h1{
  font-size:clamp(28px, 4.6vw, 56px);
  margin-bottom:18px;
  font-weight:700;
  letter-spacing:-0.02em;
}
.hero h1 em{
  font-style:normal;background:var(--brand-gradient);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
}
.hero p.lede{
  font-size:clamp(15px, 1.8vw, 17.5px);
  color:rgba(247,245,238,0.85);max-width:540px;
  margin-bottom:28px;line-height:1.6;
}
.hero-ctas{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:36px;}
@media (max-width:480px){
  .hero-ctas{flex-direction:column;gap:10px;}
  .hero-ctas .btn{width:100%;justify-content:center;}
}

.btn{
  font-family:var(--font-body);font-weight:600;font-size:14px;
  padding:12px 22px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;gap:8px;
  transition:transform .2s, box-shadow .2s, background .2s, border-color .2s;
  border:1px solid transparent;cursor:pointer;text-align:center;
}
.btn-primary{background:var(--brand-gradient);color:var(--ink);}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 24px -8px rgba(240,169,59,0.5);}
.btn-ghost{border-color:rgba(247,245,238,0.3);color:var(--white);background:rgba(255,255,255,0.04);}
.btn-ghost:hover{border-color:var(--amber-soft);color:var(--amber-soft);background:rgba(238,117,50,0.1);}

/* Power Flow Meter */
.meter{
  position:relative;width:100%;max-width:560px;margin:0 auto;
  background:rgba(0,0,0,0.18);border:1px solid var(--line-dark);
  border-radius:16px;padding:16px;box-shadow:inset 0 0 20px rgba(0,0,0,0.3);
}
.meter-svg{width:100%;height:auto;display:block;}
.meter-label{font-family:var(--font-mono);font-size:10px;fill:rgba(247,245,238,0.6);letter-spacing:0.05em;text-transform:uppercase;}
.meter-value{font-family:var(--font-mono);font-size:12px;fill:var(--amber-soft);font-weight:500;}
.flow-dot{animation:flow 3.4s linear infinite;}
@keyframes flow{
  0%{offset-distance:0%;opacity:0;}
  8%{opacity:1;}
  92%{opacity:1;}
  100%{offset-distance:100%;opacity:0;}
}
.flow-path{offset-path:path('M8,90 C120,90 140,20 260,20 S 400,90 520,90 S 620,20 700,20');}

/* Stat Strip */
.stat-strip{
  border-top:1px solid var(--line-dark);
  background:rgba(0,0,0,0.22);
  position:relative;
}
.stat-strip .wrap{
  display:grid;grid-template-columns:repeat(4,1fr);
  padding-left:0;padding-right:0;
}
.stat-cell{
  padding:22px 18px;border-right:1px solid var(--line-dark);
  text-align:center;
}
.stat-cell:last-child{border-right:none;}
.stat-num{font-family:var(--font-mono);font-size:clamp(22px,2.8vw,34px);color:var(--amber-soft);font-weight:600;}
.stat-num sup{font-size:0.55em;top:-0.7em;background:var(--brand-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.stat-cap{font-size:11.5px;color:rgba(247,245,238,0.7);margin-top:4px;text-transform:uppercase;letter-spacing:0.06em;}

@media (max-width:820px){
  .stat-strip .wrap{grid-template-columns:repeat(2,1fr);}
  .stat-cell{border-right:1px solid var(--line-dark);border-bottom:1px solid var(--line-dark);}
  .stat-cell:nth-child(2n){border-right:none;}
  .stat-cell:nth-child(3),.stat-cell:nth-child(4){border-bottom:none;}
}
@media (max-width:380px){
  .stat-cell{padding:16px 10px;}
  .stat-cap{font-size:10px;}
}

/* ===== GENERIC SECTIONS ===== */
section{padding:60px 0;}
@media (min-width:768px){section{padding:84px 0;}}
@media (max-width:480px){section{padding:46px 0;}}

.section-head{max-width:680px;margin-bottom:40px;}
@media (max-width:640px){.section-head{margin-bottom:28px;}}
.section-head h2{font-size:clamp(24px, 3.2vw, 38px);font-weight:700;}
.section-head p{color:rgba(10,22,20,0.72);font-size:15.5px;margin-top:12px;line-height:1.6;}
.dark{background:var(--deep);color:var(--white);}
.dark .section-head p{color:rgba(247,245,238,0.75);}
.dark .eyebrow{color:var(--amber-soft);}
.light .eyebrow{color:var(--copper);}

/* ===== ABOUT SECTION ===== */
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;}
.about-copy p{margin-bottom:14px;color:rgba(10,22,20,0.8);font-size:15px;line-height:1.65;}
.about-points{list-style:none;margin-top:22px;display:grid;gap:12px;}
.about-points li{display:flex;gap:10px;align-items:flex-start;font-size:14.5px;line-height:1.5;}
.about-points li::before{
  content:"";flex-shrink:0;width:8px;height:8px;border-radius:2px;background:var(--copper);margin-top:6px;transform:rotate(45deg);
}
.about-media{position:relative;margin-top:10px;}
.about-photo{
  border-radius:14px;overflow:hidden;aspect-ratio:4/3;
  background:linear-gradient(135deg,var(--deep-3),var(--deep));
  display:flex;align-items:center;justify-content:center;position:relative;
  box-shadow:0 14px 30px -10px rgba(10,22,20,0.25);
}
.about-photo .sun-icon{width:64px;height:64px;opacity:0.9;}
.about-badge{
  position:absolute;bottom:-20px;left:-20px;background:var(--white);border-radius:12px;padding:16px 20px;
  box-shadow:0 18px 40px -14px rgba(10,22,20,0.35);border:1px solid var(--line-light);
}
.about-badge .num{font-family:var(--font-mono);font-size:26px;color:var(--copper);font-weight:600;}
.about-badge .cap{font-size:11.5px;text-transform:uppercase;letter-spacing:0.06em;color:rgba(10,22,20,0.65);}

@media (max-width:860px){
  .about-grid{grid-template-columns:1fr;gap:32px;}
  .about-badge{position:static;margin-top:16px;display:inline-block;}
}

/* ===== TRUST STRIP ===== */
.trust{padding:30px 0;border-top:1px solid var(--line-light);border-bottom:1px solid var(--line-light);background:var(--paper-2);}
.trust-grid{
  display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:center;
}
.trust-item{
  font-family:var(--font-mono);font-size:11.5px;text-transform:uppercase;letter-spacing:0.05em;
  color:rgba(10,22,20,0.7);display:flex;align-items:center;justify-content:center;gap:8px;
  text-align:center;
}
.trust-item svg{width:16px;height:16px;stroke:var(--copper);flex-shrink:0;}

@media (max-width:920px){
  .trust-grid{grid-template-columns:repeat(2,1fr);gap:16px 20px;}
  .trust-item{justify-content:flex-start;}
}
@media (max-width:480px){
  .trust-grid{grid-template-columns:1fr;gap:12px;}
}

/* ===== WORK PROFILE SECTION ===== */
.profile-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.profile-card{
  background:var(--white);border:1px solid var(--line-light);border-radius:14px;padding:26px 20px;
  transition:transform .25s ease, box-shadow .25s ease, border-color .25s;position:relative;overflow:hidden;
  display:flex;flex-direction:column;
}
.profile-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px -18px rgba(10,22,20,0.28);border-color:var(--copper);}
.profile-card .idx{font-family:var(--font-mono);font-size:11.5px;color:var(--copper);letter-spacing:0.08em;font-weight:500;}
.profile-icon{
  width:44px;height:44px;border-radius:10px;background:var(--paper-2);
  display:flex;align-items:center;justify-content:center;margin:14px 0 16px;
}
.profile-icon svg{width:22px;height:22px;stroke:var(--deep);fill:none;}
.profile-card h3{font-size:17.5px;margin-bottom:8px;font-weight:600;}
.profile-card p{font-size:13.5px;color:rgba(10,22,20,0.7);line-height:1.55;flex-grow:1;}
.profile-tags{margin-top:16px;display:flex;flex-wrap:wrap;gap:6px;}
.profile-tags span{font-family:var(--font-mono);font-size:10px;background:var(--paper-2);padding:4px 8px;border-radius:4px;color:rgba(10,22,20,0.7);}

@media (max-width:1024px){.profile-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:560px){.profile-grid{grid-template-columns:1fr;}}

/* ===== METHODOLOGY SECTION ===== */
.method-list{display:grid;grid-template-columns:repeat(6,1fr);gap:16px;position:relative;}
.method-list::before{
  content:"";position:absolute;top:22px;left:5%;right:5%;height:1px;
  background:repeating-linear-gradient(90deg, var(--amber) 0 8px, transparent 8px 16px);opacity:0.4;
}
.method-step{position:relative;padding:0 8px;text-align:left;}
.method-num{
  width:44px;height:44px;border-radius:50%;border:1px solid var(--line-dark);background:var(--deep-2);
  display:flex;align-items:center;justify-content:center;font-family:var(--font-mono);font-size:13.5px;color:var(--amber-soft);
  margin-bottom:14px;position:relative;z-index:1;font-weight:600;
}
.method-step h4{font-size:14.5px;margin-bottom:6px;color:var(--white);}
.method-step p{font-size:12.5px;color:rgba(247,245,238,0.65);line-height:1.5;}

@media (max-width:1024px){
  .method-list{grid-template-columns:repeat(3,1fr);gap:28px 16px;}
  .method-list::before{display:none;}
}
@media (max-width:640px){
  .method-list{grid-template-columns:repeat(2,1fr);gap:24px 14px;}
}
@media (max-width:420px){
  .method-list{grid-template-columns:1fr;gap:20px;}
}

/* ===== TEAM SECTION ===== */
.team-note{font-size:13px;color:rgba(10,22,20,0.6);margin-top:-24px;margin-bottom:36px;font-style:italic;}
.team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.team-card{background:var(--white);border:1px solid var(--line-light);border-radius:14px;overflow:hidden;transition:transform .25s;}
.team-card:hover{transform:translateY(-5px);box-shadow:0 16px 32px -12px rgba(10,22,20,0.2);}
.team-photo{aspect-ratio:1;background:linear-gradient(135deg,var(--deep-3),var(--deep-2));display:flex;align-items:center;justify-content:center;}
.team-photo span{font-family:var(--font-display);font-size:28px;color:var(--amber-soft);font-weight:700;}
.team-info{padding:14px 16px 18px;}
.team-info h4{font-size:15px;margin-bottom:3px;}
.team-info .role{font-family:var(--font-mono);font-size:11px;color:var(--copper);text-transform:uppercase;letter-spacing:0.05em;display:block;}

@media (max-width:980px){.team-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:480px){.team-grid{grid-template-columns:1fr;}}

/* ===== BLOGS SECTION ===== */
.blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
.blog-card{
  background:var(--white);border-radius:14px;overflow:hidden;border:1px solid var(--line-light);
  transition:transform .25s, box-shadow .25s;display:flex;flex-direction:column;
}
.blog-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px -18px rgba(10,22,20,0.25);}
.blog-thumb{aspect-ratio:16/10;background:linear-gradient(140deg,var(--paper-2),var(--amber-soft) 180%);position:relative;overflow:hidden;}
.blog-thumb .tag{position:absolute;top:12px;left:12px;background:var(--ink);color:var(--white);font-family:var(--font-mono);font-size:10px;padding:4px 8px;border-radius:4px;text-transform:uppercase;letter-spacing:0.05em;}
.blog-body{padding:18px 20px 22px;flex:1;display:flex;flex-direction:column;}
.blog-date{font-family:var(--font-mono);font-size:11px;color:rgba(10,22,20,0.55);margin-bottom:8px;}
.blog-body h3{font-size:16px;margin-bottom:8px;line-height:1.3;}
.blog-body p{font-size:13px;color:rgba(10,22,20,0.68);flex:1;line-height:1.55;}
.blog-read{margin-top:14px;font-size:12.5px;font-weight:600;color:var(--copper);display:inline-flex;align-items:center;gap:6px;}

@media (max-width:980px){.blog-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:640px){.blog-grid{grid-template-columns:1fr;}}

/* ===== GALLERY / VIDEOS ===== */
.gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.video-card{position:relative;aspect-ratio:16/10;border-radius:14px;overflow:hidden;cursor:pointer;background:linear-gradient(150deg,var(--deep-3),var(--deep));}
.video-card::after{content:"";position:absolute;inset:0;background:linear-gradient(0deg, rgba(10,22,20,0.85), transparent 55%);}
.video-meta{position:absolute;left:16px;right:16px;bottom:14px;z-index:2;}
.video-meta .vtag{font-family:var(--font-mono);font-size:10px;color:var(--amber-soft);text-transform:uppercase;letter-spacing:0.05em;}
.video-meta h4{color:var(--white);font-size:14.5px;margin-top:4px;}
.play-btn{
  position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);z-index:2;
  width:50px;height:50px;border-radius:50%;background:rgba(247,245,238,0.15);border:1px solid rgba(247,245,238,0.4);
  display:flex;align-items:center;justify-content:center;backdrop-filter:blur(4px);transition:background .2s, transform .2s;
}
.video-card:hover .play-btn{background:var(--brand-gradient);transform:translate(-50%,-50%) scale(1.08);}
.play-btn svg{width:16px;height:16px;fill:var(--white);margin-left:2px;}
.video-card:hover .play-btn svg{fill:var(--ink);}
.solar-cells{position:absolute;inset:0;opacity:0.35;background-image:linear-gradient(var(--line-dark) 1px,transparent 1px),linear-gradient(90deg,var(--line-dark) 1px,transparent 1px);background-size:20px 20px;}

@media (max-width:980px){.gallery-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:640px){.gallery-grid{grid-template-columns:1fr;}}

/* ===== CONTACT SECTION ===== */
.contact-grid{display:grid;grid-template-columns:0.95fr 1.05fr;gap:44px;align-items:start;}
.contact-info h3{font-size:19px;margin-bottom:14px;color:var(--white);}
.contact-line{display:flex;gap:12px;margin-bottom:14px;align-items:flex-start;font-size:14px;color:rgba(247,245,238,0.85);line-height:1.5;}
.contact-line svg{width:18px;height:18px;stroke:var(--amber-soft);flex-shrink:0;margin-top:2px;fill:none;}
.social-row{display:flex;gap:10px;margin-top:22px;}
.social-row a{width:36px;height:36px;border-radius:8px;border:1px solid var(--line-dark);display:flex;align-items:center;justify-content:center;transition:background .2s,border-color .2s;}
.social-row a:hover{background:var(--brand-gradient);border-color:transparent;}
.social-row a svg{width:16px;height:16px;stroke:var(--amber-soft);fill:none;}
.social-row a:hover svg{stroke:var(--ink);}

.form-card{background:var(--white);color:var(--ink);border-radius:16px;padding:28px;}
@media (max-width:480px){.form-card{padding:20px 16px;}}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;}
.field{display:flex;flex-direction:column;gap:5px;}
.field label{font-size:11.5px;font-family:var(--font-mono);text-transform:uppercase;letter-spacing:0.05em;color:rgba(10,22,20,0.6);}
.field input,.field select,.field textarea{
  border:1px solid var(--line-light);border-radius:8px;padding:10px 12px;font-family:var(--font-body);font-size:14px;background:var(--paper);color:var(--ink);
  width:100%;box-sizing:border-box;
}
.field textarea{resize:vertical;min-height:80px;}
.field input:focus,.field select:focus,.field textarea:focus{outline:2px solid var(--copper);outline-offset:1px;}
.form-card .btn-primary{width:100%;justify-content:center;margin-top:6px;background:var(--copper);color:var(--white);padding:12px;}
.form-card .btn-primary:hover{background:var(--ink);}

@media (max-width:920px){
  .contact-grid{grid-template-columns:1fr;gap:36px;}
}
@media (max-width:600px){
  .form-row{grid-template-columns:1fr;gap:12px;margin-bottom:12px;}
}

/* ===== FOOTER ===== */
footer{background:var(--ink);color:rgba(247,245,238,0.75);padding:50px 0 24px;}
.footer-grid{display:grid;grid-template-columns:1.3fr 1fr 1fr 1.1fr;gap:36px;margin-bottom:36px;}
.footer-grid h4{color:var(--white);font-size:13px;margin-bottom:14px;text-transform:uppercase;letter-spacing:0.06em;font-family:var(--font-mono);font-weight:600;}
.footer-grid ul{list-style:none;display:grid;gap:8px;font-size:13.5px;}
.footer-grid ul a{color:rgba(247,245,238,0.75);transition:color .2s;}
.footer-grid ul a:hover{color:var(--amber-soft);}
.footer-bottom{
  border-top:1px solid rgba(247,245,238,0.12);padding-top:20px;
  display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;
  font-size:12px;color:rgba(247,245,238,0.5);
}

@media (max-width:1024px){
  .footer-grid{grid-template-columns:repeat(2,1fr);gap:32px 24px;}
}
@media (max-width:600px){
  .footer-grid{grid-template-columns:1fr;gap:28px;}
  .footer-bottom{flex-direction:column;align-items:center;text-align:center;}
}

/* ===== FLOATING ACTION BUTTON ===== */
.float-btn{
  position:fixed;right:20px;bottom:20px;z-index:90;
  width:48px;height:48px;border-radius:50%;background:var(--copper);color:var(--white);
  display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px -6px rgba(0,0,0,0.4);
  transition:transform .2s, background .2s;
}
.float-btn:hover{transform:scale(1.08);background:var(--amber);}
.float-btn svg{width:20px;height:20px;stroke:var(--white);fill:none;}
@media (max-width:480px){
  .float-btn{right:16px;bottom:16px;width:44px;height:44px;}
}

/* Reveal on scroll */
.reveal{opacity:0;transform:translateY(16px);transition:opacity .6s ease, transform .6s ease;}
.reveal.in{opacity:1;transform:translateY(0);}
</style>
</head>
<body>

<!-- HEADER -->
<header id="mainHeader">
  <div class="navbar">
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" class="brand" aria-label="Niva Ecotech Homepage">
      <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo">
      <div class="brand-text">
        <strong>NIVA ECOTECH</strong>
        <span>Committed to ecological revolution</span>
      </div>
    </a>

    <!-- Clean, Streamlined Desktop Links -->
    <nav class="links" id="navLinks">
      <!-- Services Dropdown -->
      <div class="nav-dropdown" id="servicesDropdown">
        <button type="button" class="dropdown-trigger" aria-haspopup="true" aria-expanded="false">
          Services
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="dropdown-menu" role="menu">
          <a href="{{ route('guest.services.solar-park-development') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Solar Park Development</strong>
              <span>Utility scale ground mount parks</span>
            </div>
          </a>
          <a href="{{ route('guest.services.rooftop-solar-epc') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Rooftop Solar EPC</strong>
              <span>C&amp;I and residential rooftop systems</span>
            </div>
          </a>
          <a href="{{ route('guest.services.operations-maintenance') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Operations &amp; Maintenance</strong>
              <span>Preventive care &amp; plant monitoring</span>
            </div>
          </a>
          <a href="{{ route('guest.services.fund-raising') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Fund Raising</strong>
              <span>Project financing &amp; equity structuring</span>
            </div>
          </a>
          <a href="{{ route('guest.services.project-consulting') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Project Consulting</strong>
              <span>Feasibility, regulatory &amp; DISCOM liaison</span>
            </div>
          </a>
        </div>
      </div>

      <!-- Portfolio Dropdown -->
      <div class="nav-dropdown" id="portfolioDropdown">
        <button type="button" class="dropdown-trigger" aria-haspopup="true" aria-expanded="false">
          Portfolio
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="dropdown-menu" role="menu">
          <a href="{{ route('guest.portfolio.solar-parks') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Solar Parks</strong>
              <span>Utility-scale projects across India</span>
            </div>
          </a>
          <a href="{{ route('guest.portfolio.rooftop') }}" role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Rooftop Solar</strong>
              <span>Commercial &amp; industrial installations</span>
            </div>
          </a>
        </div>
      </div>

      <a href="{{ route('home') }}#about">About Us</a>
      <a href="{{ route('guest.contact') }}">Contact</a>
    </nav>

    <!-- Header Actions -->
    <div class="header-actions">
      <a href="tel:+919890993201" class="nav-phone" aria-label="Call +91 989 099 3201">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
        <span>+91 989 099 3201</span>
      </a>
      <a href="{{ route('guest.contact') }}" class="nav-cta">Contact Us</a>
      <button class="burger" id="burgerBtn" aria-label="Toggle navigation menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Drawer Navigation (Direct Child of Body) -->
<div class="mobile-nav" id="mobileNav">
  <div class="mobile-nav-links">
    <!-- Mobile Services Accordion -->
    <div class="mobile-accordion">
      <button type="button" class="mobile-accordion-toggle" id="mobileServicesBtn">
        <span>Services</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <div class="mobile-accordion-content" id="mobileServicesContent">
        <a href="{{ route('guest.services.solar-park-development') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          Solar Park Development
        </a>
        <a href="{{ route('guest.services.rooftop-solar-epc') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          Rooftop Solar EPC
        </a>
        <a href="{{ route('guest.services.operations-maintenance') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          Operations &amp; Maintenance
        </a>
        <a href="{{ route('guest.services.fund-raising') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Fund Raising
        </a>
        <a href="{{ route('guest.services.project-consulting') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          Project Consulting
        </a>
      </div>
    </div>

    <!-- Mobile Portfolio Accordion -->
    <div class="mobile-accordion">
      <button type="button" class="mobile-accordion-toggle" id="mobilePortfolioBtn">
        <span>Portfolio</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <div class="mobile-accordion-content" id="mobilePortfolioContent">
        <a href="{{ route('guest.portfolio.solar-parks') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg>
          Solar Parks
        </a>
        <a href="{{ route('guest.portfolio.rooftop') }}">
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/></svg>
          Rooftop Solar
        </a>
      </div>
    </div>

    <a href="{{ route('home') }}#about">About Us</a>
    <a href="{{ route('guest.contact') }}">Contact</a>
  </div>

  <div class="mobile-nav-actions">
    <a href="tel:+919890993201" class="nav-phone">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
      +91 989 099 3201
    </a>
    <a href="{{ route('guest.contact') }}" class="nav-cta">Book Consultation</a>
  </div>
</div>

<!-- HERO -->
<section class="hero" id="home">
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
      <div class="reveal about-media">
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

<!-- TRUST STRIP -->
<div class="trust light">
  <div class="wrap">
    <div class="trust-grid">
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z"/></svg>MNRE-aligned EPC practices</div>
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg>Grid-tie &amp; DISCOM liaison</div>
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 20V10M12 20V4M20 20v-7"/></svg>2000+ MW cumulative capacity</div>
      <div class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M9 12l2 2 4-4M21 12a9 9 0 1 1-9-9"/></svg>End-to-end O&amp;M contracts</div>
    </div>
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
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg></div>
        <h3>Solar Power Plants</h3>
        <p>Large, ground-mounted solar parks engineered for maximum yield and grid stability &mdash; from land assessment and array layout to synchronisation.</p>
        <div class="profile-tags"><span>Ground-mount</span><span>PPA-ready</span><span>MW-scale</span></div>
      </div>
      <div class="profile-card reveal">
        <span class="idx">02 / Storage</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="7" width="16" height="10" rx="1.5"/><path d="M19 10h2v4h-2"/><path d="M8 10l-1.5 3H9L7.5 16"/></svg></div>
        <h3>BESS &mdash; Battery Storage</h3>
        <p>Battery Energy Storage Systems that firm up solar output, shift load, and unlock peak-shaving and backup revenue for commercial sites.</p>
        <div class="profile-tags"><span>Peak shaving</span><span>Hybrid solar+BESS</span><span>Grid firming</span></div>
      </div>
      <div class="profile-card reveal">
        <span class="idx">03 / Group Captive</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1"/></svg></div>
        <h3>Open Access Solar</h3>
        <p>Group-captive and third-party open access plants that let industrial &amp; commercial buyers procure clean power directly at a lower landed cost.</p>
        <div class="profile-tags"><span>Group captive</span><span>Wheeling &amp; banking</span><span>C&amp;I supply</span></div>
      </div>
      <div class="profile-card reveal">
        <span class="idx">04 / Distributed</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/><circle cx="17" cy="6" r="1.4"/></svg></div>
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
        <p style="color:rgba(247,245,238,0.7);margin-bottom:24px;line-height:1.6;">Talk to our team about solar parks, rooftop EPC, open access supply or battery storage for your site.</p>
        <div class="contact-line"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.6"/></svg>16/6 Pinnac Apartment, Ground Floor, Vakil Nagar, Erandwane, Pune, Maharashtra 411004</div>
        <div class="contact-line"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg><a href="tel:+919890993201">+91 989 099 3201</a></div>
        <div class="contact-line"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:info@nivaecotech.com">info@nivaecotech.com</a></div>
        <div class="social-row">
          <a href="https://www.facebook.com/nivaecotech" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M14 9h3V6h-3a3 3 0 00-3 3v2H9v3h2v6h3v-6h3l1-3h-4V9a1 1 0 011-1z"/></svg></a>
          <a href="https://www.linkedin.com/company/niva-ecotech-pvt-ltd/people/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="9" width="4" height="12"/><circle cx="5" cy="5" r="1.6"/><path d="M11 21v-7a3 3 0 016 0v7M17 21v-7"/></svg></a>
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
          <div class="field" style="margin-bottom:16px;">
            <label for="fmsg">Special Request</label>
            <textarea id="fmsg" placeholder="Tell us about your site and requirement"></textarea>
          </div>
          <button type="button" class="btn btn-primary">Request a Callback</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="brand" style="margin-bottom:14px;">
          <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo" style="height:44px; width:auto; filter:brightness(0) invert(1);">
        </div>
        <p style="max-width:280px;font-size:13px;line-height:1.6;color:rgba(247,245,238,0.7);">"Empowering Your Future with Sustainable Excellence." Solar EPC, BESS, open access and rooftop power plants across India.</p>
      </div>
      <div>
        <h4>Services</h4>
        <ul>
          <li><a href="{{ route('guest.services.solar-park-development') }}">Solar Park Development</a></li>
          <li><a href="{{ route('guest.services.rooftop-solar-epc') }}">Rooftop Solar EPC</a></li>
          <li><a href="{{ route('guest.services.operations-maintenance') }}">Operations &amp; Maintenance</a></li>
          <li><a href="{{ route('guest.services.fund-raising') }}">Fund Raising</a></li>
          <li><a href="{{ route('guest.services.project-consulting') }}">Project Consulting</a></li>
        </ul>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ route('guest.portfolio.solar-parks') }}">Solar Parks Portfolio</a></li>
          <li><a href="{{ route('guest.portfolio.rooftop') }}">Rooftop Portfolio</a></li>
          <li><a href="{{ route('home') }}#work">Work Profile</a></li>
          <li><a href="{{ route('home') }}#methodology">Methodology</a></li>
          <li><a href="{{ route('home') }}#blogs">Blogs</a></li>
          <li><a href="{{ route('guest.contact') }}">Contact Us</a></li>
          <li><a href="{{ route('login') }}">Client / Employee Portal</a></li>
        </ul>
      </div>
      <div>
        <h4>Stay In Touch</h4>
        <p style="font-size:13px;margin-bottom:12px;color:rgba(247,245,238,0.65);">Get updates on new solar projects &amp; industry insights.</p>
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
  <svg viewBox="0 0 24 24" stroke-width="1.8"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
</a>

<script>
// Desktop Dropdown Click Toggle
document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
  const trigger = dropdown.querySelector('.dropdown-trigger');
  if (trigger) {
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const isActive = dropdown.classList.toggle('active');
      trigger.setAttribute('aria-expanded', isActive);
      document.querySelectorAll('.nav-dropdown').forEach(other => {
        if (other !== dropdown) {
          other.classList.remove('active');
          const otherTrigger = other.querySelector('.dropdown-trigger');
          if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }
});

// Close desktop dropdowns on click outside
document.addEventListener('click', (e) => {
  if (!e.target.closest('.nav-dropdown')) {
    document.querySelectorAll('.nav-dropdown').forEach(d => {
      d.classList.remove('active');
      const t = d.querySelector('.dropdown-trigger');
      if (t) t.setAttribute('aria-expanded', 'false');
    });
  }
});

// Mobile Drawer & Burger
const burger = document.getElementById('burgerBtn');
const mobileNav = document.getElementById('mobileNav');

if (burger && mobileNav) {
  burger.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = mobileNav.classList.toggle('open');
    burger.classList.toggle('open', isOpen);
    burger.setAttribute('aria-expanded', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
  });

  // Close mobile drawer when clicking a direct nav link
  mobileNav.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      mobileNav.classList.remove('open');
      burger.classList.remove('open');
      burger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    });
  });
}

// Mobile Accordions
const setupMobileAccordion = (btnId, contentId) => {
  const btn = document.getElementById(btnId);
  const content = document.getElementById(contentId);
  if (btn && content) {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isExpanded = btn.classList.toggle('expanded');
      content.classList.toggle('open', isExpanded);
    });
  }
};

setupMobileAccordion('mobileServicesBtn', 'mobileServicesContent');
setupMobileAccordion('mobilePortfolioBtn', 'mobilePortfolioContent');

// Active Nav on Scroll & Sticky Header
const mainHeader = document.getElementById('mainHeader');
const sections = document.querySelectorAll('section[id]');
const navAnchors = document.querySelectorAll('nav.links > a[href*="#"]');

const handleScroll = () => {
  if (window.scrollY > 20) {
    mainHeader.style.boxShadow = '0 10px 30px -10px rgba(0,0,0,0.5)';
  } else {
    mainHeader.style.boxShadow = 'none';
  }

  let current = '';
  sections.forEach(sec => {
    const top = sec.offsetTop - 140;
    if (window.pageYOffset >= top) {
      current = sec.getAttribute('id');
    }
  });

  navAnchors.forEach(a => {
    const href = a.getAttribute('href');
    if (href && href.includes('#' + current) && current) {
      a.classList.add('active');
    } else if (current) {
      a.classList.remove('active');
    }
  });
};

window.addEventListener('scroll', handleScroll, { passive: true });
handleScroll();

// Reveal animations on scroll
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('in');
      io.unobserve(e.target);
    }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
</body>
</html>
