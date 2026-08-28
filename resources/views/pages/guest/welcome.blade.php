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
  padding-top:70px;
}
@media (max-width:640px){
  body{padding-top:60px;}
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
  position:fixed;top:0;left:0;right:0;width:100%;z-index:100;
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

@media (max-width:768px){
  .brand img{height:36px;}
  .brand-text strong{font-size:14.5px;}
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
.dropdown-menu::before{
  content:"";
  position:absolute;
  top:-14px;
  left:0;
  right:0;
  height:14px;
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

html.menu-locked, body.menu-locked{
  overflow:hidden !important;
  height:100% !important;
  overscroll-behavior:none !important;
  touch-action:none !important;
}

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
    position:fixed;top:70px;left:0;right:0;bottom:0;
    width:100%;
    background:rgba(14,38,35,0.98);
    backdrop-filter:blur(24px);
    -webkit-backdrop-filter:blur(24px);
    padding:20px 20px 36px;
    overflow-y:auto;
    -webkit-overflow-scrolling:touch;
    overscroll-behavior:contain;
    touch-action:pan-y;
    border-top:1px solid var(--line-dark);
    transform:translateY(-100%);
    opacity:0;pointer-events:none;
    transition:transform .3s cubic-bezier(0.16, 1, 0.3, 1), opacity .3s ease;
    z-index:99;
  }
  @media (max-width:640px){
    .mobile-nav{top:60px;}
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
.meter-svg{width:100%;height:auto;display:block;overflow:visible;}
.meter-label{font-family:var(--font-mono);font-size:10px;fill:rgba(247,245,238,0.6);letter-spacing:0.05em;text-transform:uppercase;}
.meter-value{font-family:var(--font-mono);font-size:12px;fill:var(--amber-soft);font-weight:500;}
.flow-dot{animation:flow 3.4s linear infinite;}
@keyframes flow{
  0%{offset-distance:0%;opacity:0;}
  8%{opacity:1;}
  92%{opacity:1;}
  100%{offset-distance:100%;opacity:0;}
}
.flow-path{offset-path:path('M40,90 C140,90 150,20 250,20 S 370,90 470,90 S 580,20 680,20');}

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

/* ===== INFINITE CLIENT LOGOS SCROLLER ===== */
.hero-marquee-section{
  background: var(--deep);
  border-top: 1px solid rgba(238,117,50,0.18);
  border-bottom: 1px solid rgba(238,117,50,0.18);
  padding: 24px 0 28px;
  overflow: hidden;
  position: relative;
  width: 100%;
}
.hero-marquee-section::before{
  content:"";
  position:absolute;
  inset:0;
  background: radial-gradient(circle at 50% 50%, rgba(238,117,50,0.05), transparent 70%);
  pointer-events:none;
}
.marquee-header{
  text-align: center;
  margin-bottom: 16px;
  padding: 0 16px;
}
.marquee-title{
  font-family: var(--font-mono);
  font-size: 11.5px;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.14em;
  color: var(--amber-soft);
  display: inline-flex;
  align-items: center;
  gap: 12px;
}
.marquee-title::before, .marquee-title::after{
  content: "";
  width: 28px;
  height: 1px;
  background: var(--amber-soft);
  opacity: 0.4;
  display: inline-block;
}
.marquee-container{
  position: relative;
  width: 100%;
  overflow: hidden;
  mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
  -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
}
.marquee-track{
  display: flex;
  width: max-content;
  animation: marqueeScroll 45s linear infinite;
  will-change: transform;
}
.marquee-track:hover{
  animation-play-state: paused;
}
.marquee-group{
  display: flex;
  gap: 20px;
  padding-right: 20px;
  align-items: center;
  flex-shrink: 0;
}
.marquee-card{
  background: #ffffff;
  border-radius: 10px;
  padding: 8px 18px;
  height: 56px;
  min-width: 130px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255,255,255,0.25);
  box-shadow: 0 4px 14px rgba(0,0,0,0.18);
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  flex-shrink: 0;
}
.marquee-card:hover{
  transform: translateY(-3px);
  box-shadow: 0 10px 24px -4px rgba(238,117,50,0.35);
  border-color: var(--amber);
}
.marquee-card img{
  height: 36px;
  width: auto;
  max-width: 120px;
  object-fit: contain;
  filter: grayscale(20%);
  transition: filter 0.25s ease;
  display: block;
}
.marquee-card:hover img{
  filter: grayscale(0%);
}
@keyframes marqueeScroll{
  0%{
    transform: translateX(0);
  }
  100%{
    transform: translateX(-50%);
  }
}
@media (max-width:640px){
  .hero-marquee-section{padding: 18px 0 22px;}
  .marquee-title{font-size: 10.5px; letter-spacing: 0.1em;}
  .marquee-group{gap: 12px; padding-right: 12px;}
  .marquee-card{height: 48px; min-width: 110px; padding: 6px 14px;}
  .marquee-card img{height: 30px; max-width: 96px;}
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
.about-points{list-style:none;margin-top:24px;display:grid;grid-template-columns:1fr 1fr;gap:18px 20px;}
.about-point-item{display:flex;flex-direction:column;gap:4px;}
.about-point-header{display:flex;align-items:center;gap:10px;}
.about-point-bullet{
  width:16px;height:16px;flex-shrink:0;color:var(--copper);display:flex;align-items:center;justify-content:center;
}
.about-point-bullet svg{width:16px;height:16px;}
.about-point-title{
  font-family:var(--font-display);font-size:15.5px;font-weight:600;color:var(--ink);margin:0;line-height:1.3;
}
.about-point-desc{
  padding-left:26px;font-size:13.5px;line-height:1.5;color:rgba(10,22,20,0.75);margin:0;
}
.about-media{position:relative;margin-top:10px;}
.about-photo{
  border-radius:14px;overflow:hidden;aspect-ratio:4/3;
  position:relative;
  box-shadow:0 14px 30px -10px rgba(10,22,20,0.25);
  background:var(--deep);
}
.about-photo img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
  transform:translate3d(0, 0, 0) scale(1.12);
  will-change:transform;
}
.about-badge{
  position:absolute;bottom:-20px;left:-20px;background:var(--white);border-radius:12px;padding:16px 20px;
  box-shadow:0 18px 40px -14px rgba(10,22,20,0.35);border:1px solid var(--line-light);
  will-change:transform;
}
.about-badge .num{font-family:var(--font-mono);font-size:26px;color:var(--copper);font-weight:600;}
.about-badge .cap{font-size:11.5px;text-transform:uppercase;letter-spacing:0.06em;color:rgba(10,22,20,0.65);}

@media (max-width:860px){
  .about-grid{grid-template-columns:1fr;gap:32px;}
  .about-points{grid-template-columns:1fr;gap:14px;}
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
.profile-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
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
.profile-link{
  margin-top:16px;padding-top:12px;border-top:1px solid var(--line-light);
  font-size:12.5px;font-weight:600;color:var(--copper);display:inline-flex;align-items:center;gap:6px;
  transition:color .2s, gap .2s;
}
.profile-card:hover .profile-link{color:var(--deep);gap:8px;}

@media (max-width:980px){.profile-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:600px){.profile-grid{grid-template-columns:1fr;}}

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
.team-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;max-width:1080px;margin:0 auto;}
.team-card{
  background:var(--white);
  border:1px solid var(--line-light);
  border-radius:16px;
  overflow:hidden;
  transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease;
  display:flex;
  flex-direction:column;
}
.team-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 40px -16px rgba(10,22,20,0.22);
  border-color:var(--copper);
}
.team-photo-wrap{
  position:relative;
  aspect-ratio:1 / 1.05;
  overflow:hidden;
  background:linear-gradient(135deg, var(--deep-3), var(--deep-2));
}
.team-photo-wrap img{
  width:100%;
  height:100%;
  object-fit:cover;
  object-position:top center;
  transition:transform .4s ease;
}
.team-card:hover .team-photo-wrap img{
  transform:scale(1.04);
}
.team-info{
  padding:20px 22px 24px;
  display:flex;
  flex-direction:column;
  flex-grow:1;
}
.team-info h4{
  font-size:18px;
  font-weight:700;
  margin-bottom:4px;
  color:var(--ink);
}
.team-info .role{
  font-family:var(--font-mono);
  font-size:11px;
  font-weight:600;
  color:var(--copper);
  text-transform:uppercase;
  letter-spacing:0.06em;
  display:block;
  margin-bottom:10px;
}
.team-info p{
  font-size:13px;
  color:rgba(10,22,20,0.72);
  line-height:1.55;
  margin:0;
}

@media (max-width:980px){.team-grid{grid-template-columns:repeat(2,1fr);gap:20px;}}
@media (max-width:640px){.team-grid{grid-template-columns:1fr;max-width:380px;}}

/* ===== ESTEEMED CLIENTS & TESTIMONIALS SECTION ===== */
.testimonials-section{
  position: relative;
  overflow: hidden;
  padding: 84px 0 90px;
}
.testimonials-marquee-wrapper{
  position: relative;
  width: 100%;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  gap: 24px;
}
.testimonials-marquee-container{
  position: relative;
  width: 100%;
  overflow: hidden;
  mask-image: linear-gradient(to right, transparent, black 6%, black 94%, transparent);
  -webkit-mask-image: linear-gradient(to right, transparent, black 6%, black 94%, transparent);
}
.testimonials-marquee-track{
  display: flex;
  width: max-content;
  will-change: transform;
}
.testimonials-marquee-track:hover{
  animation-play-state: paused;
}
.testimonials-scroll-left{
  animation: testimonialScrollLeft 46s linear infinite;
}
.testimonials-scroll-right{
  animation: testimonialScrollRight 46s linear infinite;
}
@keyframes testimonialScrollLeft{
  0%{ transform: translateX(0); }
  100%{ transform: translateX(-50%); }
}
@keyframes testimonialScrollRight{
  0%{ transform: translateX(-50%); }
  100%{ transform: translateX(0); }
}
.testimonials-group{
  display: flex;
  gap: 22px;
  padding-right: 22px;
  align-items: stretch;
  flex-shrink: 0;
}
.testimonial-card{
  background: var(--white);
  border: 1px solid var(--line-light);
  border-radius: 16px;
  padding: 24px 26px;
  width: 440px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 16px;
  flex-shrink: 0;
  box-shadow: 0 4px 18px -4px rgba(10,22,20,0.06);
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}
.testimonial-card:hover{
  transform: translateY(-4px);
  box-shadow: 0 16px 36px -10px rgba(10,22,20,0.14);
  border-color: var(--amber);
}
.testimonial-header{
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding-bottom: 14px;
  border-bottom: 1px solid rgba(10,22,20,0.08);
}
.testimonial-logo-wrap{
  background: #ffffff;
  border: 1px solid rgba(10,22,20,0.1);
  border-radius: 8px;
  padding: 6px 12px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}
.testimonial-logo-wrap img{
  max-height: 30px;
  max-width: 116px;
  width: auto;
  height: auto;
  object-fit: contain;
}
.testimonial-meta-badge{
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 4px;
}
.testimonial-stars{
  display: flex;
  gap: 2px;
  color: var(--amber);
}
.testimonial-stars svg{
  width: 14px;
  height: 14px;
  fill: currentColor;
}
.testimonial-tag{
  font-family: var(--font-mono);
  font-size: 10.5px;
  font-weight: 600;
  color: var(--copper);
  background: rgba(238,117,50,0.12);
  padding: 2px 8px;
  border-radius: 999px;
  white-space: nowrap;
  letter-spacing: 0.03em;
}
.testimonial-quote{
  font-size: 13.5px;
  line-height: 1.62;
  color: rgba(10,22,20,0.85);
  margin: 0;
  flex-grow: 1;
  font-style: normal;
  display: -webkit-box;
  -webkit-line-clamp: 4;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.testimonial-footer{
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding-top: 14px;
  border-top: 1px solid rgba(10,22,20,0.08);
}
.testimonial-author{
  display: flex;
  align-items: center;
  gap: 10px;
}
.testimonial-avatar{
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: var(--deep);
  color: #ffffff;
  font-family: var(--font-display);
  font-size: 12.5px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 2px solid rgba(238,117,50,0.4);
}
.testimonial-author-details h5{
  font-size: 13.5px;
  font-weight: 700;
  color: var(--ink);
  margin: 0 0 2px;
  line-height: 1.2;
}
.testimonial-author-details p{
  font-size: 11.5px;
  color: rgba(10,22,20,0.65);
  margin: 0;
  line-height: 1.2;
}
.testimonial-metric{
  font-family: var(--font-mono);
  font-size: 11px;
  font-weight: 600;
  color: var(--deep-3);
  background: rgba(27,73,65,0.08);
  border: 1px solid rgba(27,73,65,0.15);
  padding: 4px 8px;
  border-radius: 6px;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  white-space: nowrap;
  flex-shrink: 0;
}
.testimonial-metric svg{
  width: 12px;
  height: 12px;
  color: var(--copper);
  stroke: currentColor;
  fill: none;
  stroke-width: 2.5;
}
@media (max-width:768px){
  .testimonials-section{
    padding: 60px 0;
  }
  .testimonial-card{
    width: 320px;
    padding: 18px 20px;
  }
  .testimonial-quote{
    font-size: 12.5px;
    -webkit-line-clamp: 5;
  }
  .testimonials-marquee-container{
    mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
    -webkit-mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
  }
}

/* ===== FEATURED PORTFOLIO SECTION ===== */
.portfolio-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.portfolio-card{
  background:var(--white);border:1px solid var(--line-light);border-radius:14px;overflow:hidden;
  transition:transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  display:flex;flex-direction:column;
}
.portfolio-card:hover{
  transform:translateY(-6px);box-shadow:0 20px 40px -16px rgba(10,22,20,0.22);border-color:var(--copper);
}
.portfolio-image-wrap{
  background:var(--paper-2);position:relative;overflow:hidden;
  aspect-ratio:16/10;border-bottom:1px solid var(--line-light);
}
.portfolio-image-wrap img{
  width:100%;height:100%;object-fit:cover;display:block;
  transition:transform .4s ease;
}
.portfolio-card:hover .portfolio-image-wrap img{transform:scale(1.06);}
.portfolio-body{padding:18px 20px;display:flex;flex-direction:column;flex-grow:1;}
.portfolio-title-row{
  display:flex;align-items:center;gap:12px;margin-bottom:8px;
}
.portfolio-client-logo{
  width:38px;height:38px;min-width:38px;border-radius:8px;
  background:#ffffff;border:1px solid var(--line-light);
  padding:3px;display:flex;align-items:center;justify-content:center;
  box-shadow:0 2px 5px rgba(10,22,20,0.06);overflow:hidden;flex-shrink:0;
}
.portfolio-client-logo img{
  max-width:100%;max-height:100%;object-fit:contain;
}
.portfolio-title-row h4{
  font-size:15px;font-weight:700;line-height:1.25;color:var(--ink);margin:0;
}
.portfolio-location{
  font-family:var(--font-mono);font-size:11px;color:rgba(10,22,20,0.6);text-transform:uppercase;letter-spacing:0.05em;
  display:flex;align-items:center;gap:4px;margin-bottom:14px;
}
.portfolio-location svg{width:12px;height:12px;stroke:var(--copper);fill:none;flex-shrink:0;}
.portfolio-meta{
  margin-top:auto;padding-top:12px;border-top:1px solid var(--line-light);
  display:flex;align-items:baseline;justify-content:space-between;
}
.portfolio-meta span.label{
  font-size:11.5px;font-weight:500;color:rgba(10,22,20,0.6);text-transform:uppercase;font-family:var(--font-mono);
}
.portfolio-meta span.val{
  font-family:var(--font-mono);font-size:18px;font-weight:700;color:var(--deep);
}
.portfolio-meta span.val small{
  font-size:11px;color:var(--copper);font-weight:600;margin-left:2px;
}

@media (max-width:1024px){.portfolio-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:560px){.portfolio-grid{grid-template-columns:1fr;}}

/* ===== CTA BANNER ===== */
.cta-banner{
  background:linear-gradient(135deg, var(--deep), var(--deep-2));
  color:var(--white);border-radius:20px;padding:44px 36px;
  display:flex;align-items:center;justify-content:space-between;gap:32px;
  position:relative;overflow:hidden;border:1px solid var(--line-dark);
  box-shadow:0 24px 48px -16px rgba(0,0,0,0.4);
}
.cta-banner::before{
  content:"";position:absolute;top:-50%;right:-20%;width:320px;height:320px;
  background:radial-gradient(circle, rgba(240,169,59,0.2), transparent 70%);pointer-events:none;
}
.cta-banner-content h3{
  font-size:clamp(22px, 2.5vw, 32px);font-weight:700;margin-bottom:8px;
}
.cta-banner-content p{
  color:rgba(247,245,238,0.8);font-size:15px;max-width:520px;
}
.cta-banner-actions{
  display:flex;flex-direction:column;align-items:flex-start;gap:8px;flex-shrink:0;
}
@media (min-width:768px){
  .cta-banner-actions{align-items:flex-end;}
}
.cta-phone-label{
  font-family:var(--font-mono);font-size:11px;text-transform:uppercase;letter-spacing:0.1em;color:var(--amber-soft);
}
.cta-phone-link{
  font-family:var(--font-mono);font-size:clamp(20px, 2.4vw, 28px);font-weight:700;color:var(--white);
  transition:color .2s;
}
.cta-phone-link:hover{color:var(--amber-soft);}

@media (max-width:768px){
  .cta-banner{flex-direction:column;align-items:flex-start;padding:32px 24px;gap:24px;}
}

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
      <p class="eyebrow" style="color:var(--amber-soft);">Solar EPC · Utility Scale · Rooftop · Open Access</p>
      <h1>Engineering Solar. <em>Sustaining Impact.</em></h1>
      <p class="lede">Reliable solutions across utility-scale and rooftop solar systems. Partnering with industries, developers and institutions across India to plan, build and operate solar assets that perform for decades.</p>
      <div class="hero-ctas">
        <a href="{{ route('guest.contact') }}" class="btn btn-primary">Get Started</a>
        <a href="#about" class="btn btn-ghost">Learn More</a>
      </div>
    </div>
    <div class="meter">
      <svg class="meter-svg" viewBox="0 0 720 180" xmlns="http://www.w3.org/2000/svg">
        <path class="flow-path" d="M40,90 C140,90 150,20 250,20 S 370,90 470,90 S 580,20 680,20" fill="none" stroke="rgba(240,169,59,0.35)" stroke-width="1.5" stroke-dasharray="2 6"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path" style="animation-delay:1.2s;"/>
        <circle r="4.5" fill="#F0A93B" class="flow-dot flow-path" style="animation-delay:2.4s;"/>
        <g>
          <circle cx="40" cy="90" r="16" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="40" y="94" text-anchor="middle" font-size="14" fill="#F0A93B">&#9728;</text>
          <text x="40" y="122" text-anchor="middle" class="meter-label">Sun</text>
        </g>
        <g>
          <rect x="238" y="8" width="24" height="24" rx="4" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="250" y="52" text-anchor="middle" class="meter-label">Array</text>
        </g>
        <g>
          <rect x="458" y="78" width="24" height="24" rx="4" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="470" y="122" text-anchor="middle" class="meter-label">BESS</text>
        </g>
        <g>
          <circle cx="680" cy="20" r="16" fill="none" stroke="#F0A93B" stroke-width="1.5"/>
          <text x="680" y="24" text-anchor="middle" font-size="11" fill="#F0A93B">GRID</text>
          <text x="680" y="52" text-anchor="middle" class="meter-label">Export</text>
        </g>
        <text x="360" y="165" text-anchor="middle" class="meter-value">Live generation flow &mdash; site to grid</text>
      </svg>
    </div>
  </div>
  <div class="stat-strip">
    <div class="wrap">
      <div class="stat-cell"><div class="stat-num">09<sup>+</sup></div><div class="stat-cap">Years Experience</div></div>
      <div class="stat-cell"><div class="stat-num">2000<sup>+</sup></div><div class="stat-cap">Mega Watt Delivered</div></div>
      <div class="stat-cell"><div class="stat-num">40<sup>+</sup></div><div class="stat-cap">Complete Projects</div></div>
      <div class="stat-cell"><div class="stat-num">25<sup>+</sup></div><div class="stat-cap">Satisfied Clients</div></div>
    </div>
  </div>
</section>

<!-- INFINITE CLIENT LOGOS SCROLLER -->
@php
$scrollerClients = [
    ['file' => 'menon-pistons.jpg', 'name' => 'Menon Pistons'],
    ['file' => 'sanstar.jpg', 'name' => 'Sanstar'],
    ['file' => 'menon-pistons-and-rings.jpg', 'name' => 'Menon Pistons and Rings'],
    ['file' => 'veeresha-techno-industries-private-limited.jpg', 'name' => 'Veeresha Techno Industries'],
    ['file' => 'finolex-plasson.jpg', 'name' => 'Finolex Plasson'],
    ['file' => 'precision-camshaft-limited.jpg', 'name' => 'Precision Camshafts Limited'],
    ['file' => 'bajaj-castings.jpg', 'name' => 'Bajaj Castings'],
    ['file' => 'western-coal-india.jpg', 'name' => 'Western Coal India'],
    ['file' => 'mayura-steels-private-limited.jpg', 'name' => 'Mayura Steels'],
    ['file' => 'kasturi-foundry.jpg', 'name' => 'Kasturi Foundry'],
    ['file' => 'adm-joinflex-private-limited.jpg', 'name' => 'ADM Joinflex'],
    ['file' => 'deeksha-exports.jpg', 'name' => 'Deeksha Exports'],
    ['file' => 'castco.jpg', 'name' => 'Castco'],
    ['file' => 'kie-engineering.jpg', 'name' => 'KIE Engineering'],
    ['file' => 'kw-polypack.jpg', 'name' => 'KW Polypack'],
    ['file' => 'litens-automotive.jpg', 'name' => 'Litens Automotive'],
    ['file' => 'jagadeesh-castings.jpg', 'name' => 'Jagadeesh Castings'],
    ['file' => 'ravicam-manufacturing.jpg', 'name' => 'Ravicam Manufacturing'],
    ['file' => 'ravikiran-paper.jpg', 'name' => 'Ravikiran Paper'],
    ['file' => 'samudra-electronics-private-limited.jpg', 'name' => 'Samudra Electronics'],
    ['file' => 'sapre-auto-ancilary.jpg', 'name' => 'Sapre Auto Ancillary'],
    ['file' => 'seinumero-nirman-private-limited.jpg', 'name' => 'Seinumero Nirman'],
    ['file' => 'siddhivinayak-hospital.jpg', 'name' => 'Siddhivinayak Hospital'],
    ['file' => 'sumit-packaging.jpg', 'name' => 'Sumit Packaging'],
    ['file' => 'veeresha-castings.jpg', 'name' => 'Veeresha Castings'],
    ['file' => 'hotel-ssk-solitaire.jpg', 'name' => 'Hotel SSK Solitaire'],
];
@endphp

<section class="hero-marquee-section" aria-label="Trusted Clients">
  <div class="marquee-header">
    <span class="marquee-title">Trusted by 25+ Leading Industrial Enterprises Across India</span>
  </div>
  <div class="marquee-container">
    <div class="marquee-track">
      <div class="marquee-group">
        @foreach($scrollerClients as $client)
          <div class="marquee-card" title="{{ $client['name'] }}">
            <img src="{{ asset('images/clients/' . $client['file']) }}" alt="{{ $client['name'] }}" loading="lazy">
          </div>
        @endforeach
      </div>
      <div class="marquee-group" aria-hidden="true">
        @foreach($scrollerClients as $client)
          <div class="marquee-card" title="{{ $client['name'] }}">
            <img src="{{ asset('images/clients/' . $client['file']) }}" alt="{{ $client['name'] }}" loading="lazy">
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="light" id="about">
  <div class="wrap">
    <div class="about-grid">
      <div class="reveal">
        <p class="eyebrow">Why Choose Niva Ecotech?</p>
        <h2 style="margin-bottom:20px;">Financial gains, convenience &amp; <em>future-proof investments.</em></h2>
        <div class="about-copy">
          <p>At Niva Ecotech, we stand out as your ideal partner in harnessing the power of sustainable energy solutions. With over nine years of experience and 2000+ MW delivered across India, we build renewable assets designed for superior long-term performance.</p>
          <p>Our expertise, comprehensive services, proven track record, client-centric approach, turnkey convenience, and transparent communication set us apart.</p>
        </div>
        <ul class="about-points">
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Expertise that Matters</strong>
            </div>
            <p class="about-point-desc">Our experienced team brings a wealth of knowledge ensuring success from conception to completion.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Comprehensive Solution</strong>
            </div>
            <p class="about-point-desc">From project planning to maintenance, we offer a full-suite service covering every facet of solar energy.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Proven Track Record</strong>
            </div>
            <p class="about-point-desc">With a portfolio of successful projects, Niva Ecotech has a track record that speaks to our commitment to excellence.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Client-Centric Approach</strong>
            </div>
            <p class="about-point-desc">Your needs are at the heart of everything we do. We tailor our services to meet your unique requirements.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Turnkey Convenience</strong>
            </div>
            <p class="about-point-desc">Leave the complexities to us. Our turnkey solutions free you from technicalities to focus on what you do best.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Transparent Communication</strong>
            </div>
            <p class="about-point-desc">We believe in open and honest communication. Throughout the project, we keep you informed for well-informed decisions.</p>
          </li>
        </ul>
      </div>
      <div class="reveal about-media">
        <div class="about-photo" id="aboutPhotoContainer">
          <img id="aboutParallaxImg" src="{{ asset('images/about-solar-farm.jpg') }}" alt="Aerial drone view of Niva Ecotech utility-scale solar farm" width="800" height="600" loading="lazy">
        </div>
        <div class="about-badge" id="aboutParallaxBadge">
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

<!-- CORE SOLUTIONS / WORK PROFILE -->
<section id="work" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Our Core Solutions</p>
      <h2>Powering the future with sustainable energy innovations.</h2>
      <p>Comprehensive solar technologies delivered by our dedicated in-house engineering and EPC execution teams.</p>
    </div>
    <div class="profile-grid">
      <!-- 1: Solar Park Development -->
      <div class="profile-card reveal">
        <span class="idx">01 / Utility Scale</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg></div>
        <h3>Solar Park Development</h3>
        <p>Large-scale ground-mounted solar energy installations generating clean electricity from sunlight with long-term grid stability.</p>
        <div class="profile-tags"><span>Utility Scale</span><span>Open Access</span><span>MW-Scale</span></div>
        <a href="{{ route('guest.services.solar-park-development') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 2: Rooftop Solar EPC -->
      <div class="profile-card reveal">
        <span class="idx">02 / Distributed</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
        <h3>Rooftop Solar EPC</h3>
        <p>Design, procurement and construction of rooftop solar installations for commercial, industrial and residential buildings.</p>
        <div class="profile-tags"><span>C&amp;I Rooftops</span><span>Net Metering</span><span>300+ MW</span></div>
        <a href="{{ route('guest.services.rooftop-solar-epc') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 3: Operations & Maintenance -->
      <div class="profile-card reveal">
        <span class="idx">03 / O&amp;M Services</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
        <h3>Operations &amp; Maintenance</h3>
        <p>Regular monitoring, preventive care, cleaning and rapid repair of solar installations to optimize longevity and peak output.</p>
        <div class="profile-tags"><span>Preventive Care</span><span>Performance Audit</span><span>Remote SCADA</span></div>
        <a href="{{ route('guest.services.operations-maintenance') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 4: Fund Raising -->
      <div class="profile-card reveal">
        <span class="idx">04 / Financing</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <h3>Fund Raising</h3>
        <p>Specialized corporate financial solutions, debt syndication and equity structuring tailored to propel solar projects toward completion.</p>
        <div class="profile-tags"><span>Project Finance</span><span>Debt Advisory</span><span>ESG Capital</span></div>
        <a href="{{ route('guest.services.fund-raising') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 5: Project Consulting -->
      <div class="profile-card reveal">
        <span class="idx">05 / Advisory</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
        <h3>Project Consulting</h3>
        <p>Expert feasibility assessments, site selection, regulatory compliance, and DISCOM liaison for maximum ROI on solar investments.</p>
        <div class="profile-tags"><span>Feasibility Studies</span><span>DISCOM Liaison</span><span>Risk Mitigation</span></div>
        <a href="{{ route('guest.services.project-consulting') }}" class="profile-link">Learn more &rarr;</a>
      </div>

      <!-- 6: Open Access & BESS -->
      <div class="profile-card reveal">
        <span class="idx">06 / Clean Grid</span>
        <div class="profile-icon"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="7" width="16" height="10" rx="1.5"/><path d="M19 10h2v4h-2"/><path d="M8 10l-1.5 3H9L7.5 16"/></svg></div>
        <h3>Open Access &amp; BESS</h3>
        <p>Group-captive solar supply and Battery Energy Storage Systems (BESS) delivering substantial power cost savings for commercial buyers.</p>
        <div class="profile-tags"><span>Group Captive</span><span>BESS Storage</span><span>Peak Shaving</span></div>
        <a href="{{ route('guest.services.solar-park-development') }}" class="profile-link">Learn more &rarr;</a>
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
      <p>A single accountable team carries every project through the same sequence, whether it's a commercial rooftop or a utility-scale solar park.</p>
    </div>
    <div class="method-list">
      <div class="method-step reveal"><div class="method-num">01</div><h4>Site Assessment</h4><p>Land/roof survey, solar irradiance analysis, shading assessment, and load feasibility study.</p></div>
      <div class="method-step reveal"><div class="method-num">02</div><h4>Design &amp; Approvals</h4><p>System architecture, civil &amp; electrical engineering, DISCOM permits, and regulatory sign-off.</p></div>
      <div class="method-step reveal"><div class="method-num">03</div><h4>Tier-1 Procurement</h4><p>Sourcing tier-1 PV modules, string/central inverters, and BOS components with strict traceability.</p></div>
      <div class="method-step reveal"><div class="method-num">04</div><h4>Turnkey Construction</h4><p>Civil structure mounting, module installation, cabling, transformers, and safety compliance.</p></div>
      <div class="method-step reveal"><div class="method-num">05</div><h4>Grid Synchronisation</h4><p>Testing, commissioning, CEIG approvals, and grid-tie / net-metering synchronisation.</p></div>
      <div class="method-step reveal"><div class="method-num">06</div><h4>O&amp;M &amp; Monitoring</h4><p>Remote performance monitoring, preventive maintenance, cleaning, and generation reporting.</p></div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section id="team" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Our Leadership Team</p>
      <h2>Guiding Niva Ecotech towards sustainable energy excellence.</h2>
      <p style="color:rgba(10,22,20,0.7);max-width:620px;margin-top:8px;">Guiding Niva Ecotech towards pioneering sustainable energy solutions and ecological revolution.</p>
    </div>
    <div class="team-grid">
      <!-- 1: Ajay Mundada -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/ajay-mundada.jpeg') }}" alt="Ajay Mundada - Founder & Director" loading="lazy">
        </div>
        <div class="team-info">
          <h4>Ajay Mundada</h4>
          <span class="role">Founder &amp; Director</span>
          <p>Steering corporate strategy, utility-scale solar park development, and high-impact clean energy partnerships across India.</p>
        </div>
      </div>

      <!-- 2: Ayush Agarwal -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/ayush-agarwal.jpeg') }}" alt="Ayush Agarwal - Operation Head" loading="lazy">
        </div>
        <div class="team-info">
          <h4>Ayush Agarwal</h4>
          <span class="role">Operation Head</span>
          <p>Overseeing project engineering, site operations, supply chain resilience, and turnkey EPC execution standards.</p>
        </div>
      </div>

      <!-- 3: Aniruddha Pandit -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/aniruddha-pandit.jpeg') }}" alt="Aniruddha Pandit - Vice President" loading="lazy">
        </div>
        <div class="team-info">
          <h4>Aniruddha Pandit</h4>
          <span class="role">Vice President</span>
          <p>Driving operational excellence, technical governance, quality assurance, and end-to-end solar project delivery.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ESTEEMED CLIENTS & TESTIMONIALS -->
@php
$testimonialsRow1 = [
    [
        'quote' => 'Niva Ecotech executed our multi-megawatt captive solar park ahead of schedule with flawless grid synchronization. Their engineering rigor reduced our overall energy tariffs by over 40%.',
        'author' => 'Rajendra Menon',
        'role' => 'Managing Director',
        'company' => 'Menon Pistons Ltd.',
        'initials' => 'RM',
        'logo' => 'menon-pistons.jpg',
        'tag' => '4.8 MW Captive Park',
        'metric' => '42% Tariff Cut',
    ],
    [
        'quote' => 'Transitioning our continuous processing facilities to clean solar power was seamless. Niva’s end-to-end liaisoning with MSEDCL and high-efficiency module engineering exceeded all yield targets.',
        'author' => 'Suresh Sancheti',
        'role' => 'VP - Operations & Infra',
        'company' => 'Sanstar Ltd.',
        'initials' => 'SS',
        'logo' => 'sanstar.jpg',
        'tag' => 'Open Access Solar',
        'metric' => '6.2 GWh Annual Yield',
    ],
    [
        'quote' => 'Their turnkey EPC expertise for heavy industrial rooftop solar is unmatched. The customized mounting structures and BESS integration delivered rock-solid stability for our manufacturing lines.',
        'author' => 'Vikas Patil',
        'role' => 'Head of Plant Engineering',
        'company' => 'Precision Camshafts Limited',
        'initials' => 'VP',
        'logo' => 'precision-camshaft-limited.jpg',
        'tag' => 'Rooftop EPC + BESS',
        'metric' => 'Zero Grid Downtime',
    ],
    [
        'quote' => 'The technical precision and safety standards exhibited during our 3.2 MW open-access project set a benchmark. They are our trusted long-term partner for all clean energy expansion across India.',
        'author' => 'Pravin Kulkarni',
        'role' => 'GM - Technical & Projects',
        'company' => 'Finolex Plasson Industries',
        'initials' => 'PK',
        'logo' => 'finolex-plasson.jpg',
        'tag' => '3.2 MW Open Access',
        'metric' => 'Fast-Track Clearance',
    ],
    [
        'quote' => 'For heavy casting furnaces, uninterrupted power quality is vital. Niva delivered a high-yielding solar installation with exceptional SCADA analytics and prompt, round-the-clock O&M support.',
        'author' => 'Mahesh Bajaj',
        'role' => 'Executive Director',
        'company' => 'Bajaj Castings',
        'initials' => 'MB',
        'logo' => 'bajaj-castings.jpg',
        'tag' => 'Industrial Solar EPC',
        'metric' => '99.4% Plant Uptime',
    ],
    [
        'quote' => 'High performance ratio, durable corrosion-resistant structures, and 24/7 remote monitoring. Niva Ecotech provides the peace of mind and financial savings every industrial plant needs.',
        'author' => 'Ashok More',
        'role' => 'Plant Operations Head',
        'company' => 'ADM Joinflex Pvt. Ltd.',
        'initials' => 'AM',
        'logo' => 'adm-joinflex-private-limited.jpg',
        'tag' => '1.5 MW Industrial Rooftop',
        'metric' => '32% OPEX Reduction',
    ],
];

$testimonialsRow2 = [
    [
        'quote' => 'Executing large-scale utility solar in rugged terrain requires profound engineering. Niva Ecotech handled earthworks, HT switchyards, and statutory clearances with absolute mastery.',
        'author' => 'R. K. Shrivastava',
        'role' => 'Chief Project Manager',
        'company' => 'Western Coal India',
        'initials' => 'RS',
        'logo' => 'western-coal-india.jpg',
        'tag' => 'Ground Mount Utility',
        'metric' => '10 MW Landmark Park',
    ],
    [
        'quote' => 'From land topography assessment and HT line approvals to Tier-1 inverter commissioning, Niva’s team proved to be true renewable energy leaders. Our power costs dropped drastically within 90 days.',
        'author' => 'Anand Kasturi',
        'role' => 'Chief Executive Officer',
        'company' => 'Kasturi Foundry',
        'initials' => 'AK',
        'logo' => 'kasturi-foundry.jpg',
        'tag' => 'Heavy Foundry Solar',
        'metric' => '38% Power Cost Cut',
    ],
    [
        'quote' => 'Niva Ecotech’s proactive regulatory approvals and robust string inverter configuration gave us immediate financial ROI and full carbon footprint reduction across our steel plants.',
        'author' => 'Rameshwar Mayura',
        'role' => 'Director - Manufacturing',
        'company' => 'Mayura Steels Pvt. Ltd.',
        'initials' => 'RM',
        'logo' => 'mayura-steels-private-limited.jpg',
        'tag' => '2.5 MW Ground Mount',
        'metric' => '100% Green Compliance',
    ],
    [
        'quote' => 'Outstanding engineering and project handover. Niva’s team managed every single clearance with DISCOM seamlessly and delivered peak generation figures right from month one.',
        'author' => 'Sunil Jagadeesh',
        'role' => 'Managing Director',
        'company' => 'Veeresha Techno Industries',
        'initials' => 'SJ',
        'logo' => 'veeresha-techno-industries-private-limited.jpg',
        'tag' => 'Industrial Rooftop EPC',
        'metric' => '35% Carbon Offset',
    ],
    [
        'quote' => 'Healthcare requires zero power interruptions. Niva Ecotech engineered a bespoke rooftop solar system with smart hybrid storage that powers our critical care facilities sustainably.',
        'author' => 'Dr. Sanjay Deshmukh',
        'role' => 'Medical Director',
        'company' => 'Siddhivinayak Hospital',
        'initials' => 'SD',
        'logo' => 'siddhivinayak-hospital.jpg',
        'tag' => 'Healthcare Solar + Hybrid',
        'metric' => '24/7 Clean Power',
    ],
    [
        'quote' => 'Our global buyers demand 100% renewable supply chains. Niva Ecotech’s solar solutions enabled us to achieve our sustainability goals while drastically lowering operating costs.',
        'author' => 'Girish Kulkarni',
        'role' => 'Head of Sustainability & VP',
        'company' => 'Deeksha Exports',
        'initials' => 'GK',
        'logo' => 'deeksha-exports.jpg',
        'tag' => 'Export Textile Unit EPC',
        'metric' => 'RE100 Milestone',
    ],
];
@endphp

<section id="clients" class="light testimonials-section" style="background:var(--paper-2);">
  <div class="wrap">
    <div class="section-head reveal" style="text-align: center; max-width: 780px; margin: 0 auto 44px;">
      <p class="eyebrow" style="justify-content: center;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        Esteemed Clients &amp; Testimonials
      </p>
      <h2 style="margin-top: 8px;">Trusted by India's leading industrial enterprises.</h2>
      <p style="margin-top: 12px; font-size: 16px;">Hear how our turnkey solar parks, rooftop EPC, and open access power plants drive substantial tariff savings and clean energy independence.</p>
    </div>
  </div>

  <div class="testimonials-marquee-wrapper">
    <!-- Row 1: Leftward Auto Scroll -->
    <div class="testimonials-marquee-container">
      <div class="testimonials-marquee-track testimonials-scroll-left">
        <div class="testimonials-group">
          @foreach($testimonialsRow1 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
        <div class="testimonials-group" aria-hidden="true">
          @foreach($testimonialsRow1 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Row 2: Rightward Auto Scroll -->
    <div class="testimonials-marquee-container">
      <div class="testimonials-marquee-track testimonials-scroll-right">
        <div class="testimonials-group">
          @foreach($testimonialsRow2 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
        <div class="testimonials-group" aria-hidden="true">
          @foreach($testimonialsRow2 as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="lazy">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">“{{ $t['quote'] }}”</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} · <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED PORTFOLIO -->
<section id="portfolio" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Featured Portfolio</p>
      <h2>High-performance solar parks &amp; installations.</h2>
      <p>A glimpse of our landmark commissioned utility-scale and open access solar parks across Maharashtra and India.</p>
    </div>
    <div class="portfolio-grid">
      <!-- Project 1 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-menon-pistons.jpg') }}" alt="Menon Pistons Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/menon-pistons.jpg') }}" alt="Menon Pistons Logo" loading="lazy">
            </div>
            <h4>MENON PISTONS</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Shiroli MIDC
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">4.00 <small>MWh</small></span>
          </div>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-sanstar.jpg') }}" alt="Sanstar Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/sanstar.jpg') }}" alt="Sanstar Logo" loading="lazy">
            </div>
            <h4>SANSTAR</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Shirpur
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">3.50 <small>MWh</small></span>
          </div>
        </div>
      </div>

      <!-- Project 3 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-menon-pistons-rings.jpg') }}" alt="Menon Pistons & Rings Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/menon-pistons-and-rings.jpg') }}" alt="Menon Pistons and Rings Logo" loading="lazy">
            </div>
            <h4>MENON PISTONS &amp; RINGS</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Toap Sambhapur
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">3.00 <small>MWh</small></span>
          </div>
        </div>
      </div>

      <!-- Project 4 -->
      <div class="portfolio-card reveal">
        <div class="portfolio-image-wrap">
          <img src="{{ asset('images/portfolio/rooftop-veeresha-techno.jpg') }}" alt="Veeresha Techno Industries Rooftop Solar" loading="lazy">
        </div>
        <div class="portfolio-body">
          <div class="portfolio-title-row">
            <div class="portfolio-client-logo">
              <img src="{{ asset('images/clients/veeresha-techno-industries-private-limited.jpg') }}" alt="Veeresha Techno Industries Logo" loading="lazy">
            </div>
            <h4>VEERESHA TECHNO</h4>
          </div>
          <div class="portfolio-location">
            <svg viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Kupwad
          </div>
          <div class="portfolio-meta">
            <span class="label">Capacity</span>
            <span class="val">2.00 <small>MWh</small></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Portfolio Navigation CTAs -->
    <div class="reveal" style="margin-top:40px;display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
      <a href="{{ route('guest.portfolio.solar-parks') }}" class="btn btn-primary">View All Solar Parks</a>
      <a href="{{ route('guest.portfolio.rooftop') }}" class="btn btn-ghost" style="color:var(--deep);border-color:var(--line-light);">View Rooftop Portfolio</a>
    </div>
  </div>
</section>

<!-- CTA BANNER (from backup) -->
<section class="light" style="padding-top:0;">
  <div class="wrap">
    <div class="cta-banner reveal">
      <div class="cta-banner-content">
        <h3>Let's power a brighter future.</h3>
        <p>Ready to start your renewable energy journey? Talk to our solar engineering experts today.</p>
      </div>
      <div class="cta-banner-actions">
        <span class="cta-phone-label">Call Us Now</span>
        <a href="tel:+919890993201" class="cta-phone-link">+91 989 099 3201</a>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="dark">
  <div class="wrap">
    <div class="contact-grid">
      <div class="reveal">
        <p class="eyebrow">Get In Touch</p>
        <h3>Let's discuss your green future.</h3>
        <p style="color:rgba(247,245,238,0.7);margin-bottom:24px;line-height:1.6;">Whether you're looking for utility-scale solar parks, rooftop EPC, operations &amp; maintenance, or project consulting, our team is here to assist you.</p>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.6"/></svg>
          <div>
            <strong>Headquarter:</strong><br>
            2nd Floor, Monte Rosa, 205 A &amp; B, Sinhgad Rd, Hingne Khurd, Pune, Maharashtra 411051
          </div>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
          <a href="tel:+919890993201">+91 989 099 3201</a>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
          <a href="mailto:info@nivaecotech.com">info@nivaecotech.com</a>
        </div>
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
                <option>Solar Park Development</option>
                <option>Rooftop Solar EPC</option>
                <option>Operations &amp; Maintenance</option>
                <option>Fund Raising</option>
                <option>Project Consulting</option>
              </select>
            </div>
            <div class="field"><label for="fphone">Contact Number</label><input id="fphone" type="tel" placeholder="+91 9890993201"></div>
          </div>
          <div class="field" style="margin-bottom:16px;">
            <label for="fmsg">Special Request / Message</label>
            <textarea id="fmsg" placeholder="Tell us about your project requirements and site details"></textarea>
          </div>
          <button type="button" class="btn btn-primary" onclick="alert('Thank you for contacting Niva Ecotech! We will reach out shortly.')">Request a Callback</button>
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
        <p style="max-width:280px;font-size:13px;line-height:1.6;color:rgba(247,245,238,0.7);">"Empowering Your Future with Sustainable Excellence." India's trusted partner for solar park development, rooftop solar EPC, O&amp;M, and clean energy financing.</p>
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
          <li><a href="{{ route('home') }}#work">Core Solutions</a></li>
          <li><a href="{{ route('home') }}#methodology">Methodology</a></li>
          <li><a href="{{ route('home') }}#team">Leadership Team</a></li>
          <li><a href="{{ route('home') }}#clients">Esteemed Clients</a></li>
          <li><a href="{{ route('guest.contact') }}">Contact Us</a></li>
          <li><a href="{{ route('login') }}">Client / Employee Portal</a></li>
        </ul>
      </div>
      <div>
        <h4>Stay In Touch</h4>
        <p style="font-size:13px;margin-bottom:12px;color:rgba(247,245,238,0.65);">Get updates on new solar projects &amp; clean energy insights.</p>
        <div class="field"><input type="email" placeholder="Email address" style="background:rgba(247,245,238,0.06);border-color:rgba(247,245,238,0.18);color:var(--white);"></div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; Niva Ecotech Private Limited {{ date('Y') }}. All rights reserved.</span>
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
      trigger.setAttribute('aria-expanded', isActive ? 'true' : 'false');
      document.querySelectorAll('.nav-dropdown').forEach(other => {
        if (other !== dropdown) {
          other.classList.remove('active');
          const otherTrigger = other.querySelector('.dropdown-trigger');
          if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  // Prevent clicks inside the dropdown menu (e.g. padding/blank space) from closing it
  const menu = dropdown.querySelector('.dropdown-menu');
  if (menu) {
    menu.addEventListener('click', (e) => {
      if (!e.target.closest('a')) {
        e.stopPropagation();
      }
    });
  }
});

// Close desktop dropdowns only on click outside
document.addEventListener('click', (e) => {
  if (!e.target.closest('.nav-dropdown')) {
    document.querySelectorAll('.nav-dropdown.active').forEach(d => {
      d.classList.remove('active');
      const t = d.querySelector('.dropdown-trigger');
      if (t) t.setAttribute('aria-expanded', 'false');
    });
  }
});

// Close desktop dropdowns on Escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.nav-dropdown.active').forEach(d => {
      d.classList.remove('active');
      const t = d.querySelector('.dropdown-trigger');
      if (t) t.setAttribute('aria-expanded', 'false');
    });
  }
});

// Mobile Drawer & Burger
const burger = document.getElementById('burgerBtn');
const mobileNav = document.getElementById('mobileNav');

const setMobileMenu = (open) => {
  if (open) {
    window.scrollTo({ top: 0, behavior: 'instant' });
    mobileNav.classList.add('open');
    burger.classList.add('open');
    burger.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('menu-locked');
    document.body.classList.add('menu-locked');
  } else {
    mobileNav.classList.remove('open');
    burger.classList.remove('open');
    burger.setAttribute('aria-expanded', 'false');
    document.documentElement.classList.remove('menu-locked');
    document.body.classList.remove('menu-locked');
  }
};

if (burger && mobileNav) {
  burger.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = !mobileNav.classList.contains('open');
    setMobileMenu(isOpen);
  });

  // Close mobile drawer when clicking a direct nav link
  mobileNav.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      setMobileMenu(false);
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

// Parallax effect for About Us solar farm image
const aboutPhoto = document.getElementById('aboutPhotoContainer');
const aboutImg = document.getElementById('aboutParallaxImg');
const aboutBadge = document.getElementById('aboutParallaxBadge');

let parallaxTicking = false;
const updateAboutParallax = () => {
  if (aboutPhoto && aboutImg) {
    const rect = aboutPhoto.getBoundingClientRect();
    const windowH = window.innerHeight;
    if (rect.top < windowH && rect.bottom > 0) {
      // Progress from 0 (entering viewport) to 1 (exiting viewport)
      const progress = (windowH - rect.top) / (windowH + rect.height);
      const moveY = (progress - 0.5) * 60; // Smooth vertical shift
      aboutImg.style.transform = `translate3d(0, ${moveY.toFixed(2)}px, 0) scale(1.12)`;

      if (aboutBadge && window.innerWidth > 860) {
        const badgeMoveY = (progress - 0.5) * -24;
        aboutBadge.style.transform = `translate3d(0, ${badgeMoveY.toFixed(2)}px, 0)`;
      }
    }
  }
  parallaxTicking = false;
};

window.addEventListener('scroll', () => {
  if (!parallaxTicking) {
    requestAnimationFrame(updateAboutParallax);
    parallaxTicking = true;
  }
}, { passive: true });
updateAboutParallax();
</script>
</body>
</html>
