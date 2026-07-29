<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Oaken — Furniture Rental for Your Next Chapter</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#211B16;
    --walnut:#5C4030;
    --oak:#C9A272;
    --linen:#EDE4D3;
    --cream:#FBF8F2;
    --teal:#2F5D62;
    --teal-dark:#20444A;
    --sage:#7C8B6F;
    --line: rgba(33,27,22,0.12);
    --shadow: 0 20px 50px rgba(33,27,22,0.14);
    --radius: 4px;
    --ease: cubic-bezier(.4,0,.2,1);
  }
  *{margin:0;padding:0;box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    font-family:'Inter',sans-serif;
    background:var(--linen);
    color:var(--ink);
    line-height:1.6;
    overflow-x:hidden;
  }
  img{display:block;max-width:100%;}
  a{color:inherit;text-decoration:none;}
  ul{list-style:none;}
  button{font-family:inherit;cursor:pointer;border:none;background:none;}
  h1,h2,h3,h4{font-family:'Fraunces',serif;font-weight:600;line-height:1.08;letter-spacing:-0.01em;}
  .mono{font-family:'IBM Plex Mono',monospace;}
  .container{width:100%;max-width:1240px;margin:0 auto;padding:0 32px;}
  ::selection{background:var(--teal);color:var(--cream);}

  @media (prefers-reduced-motion: reduce){
    *{animation-duration:0.01ms !important; animation-iteration-count:1 !important; transition-duration:0.01ms !important; scroll-behavior:auto !important;}
  }

  .reveal{opacity:0; transform:translateY(28px); transition:opacity .8s var(--ease), transform .8s var(--ease);}
  .reveal.in-view{opacity:1; transform:translateY(0);}
  .reveal-stagger > *{opacity:0; transform:translateY(24px); transition:opacity .7s var(--ease), transform .7s var(--ease);}
  .reveal-stagger.in-view > *{opacity:1; transform:translateY(0);}
  .reveal-stagger.in-view > *:nth-child(1){transition-delay:.05s;}
  .reveal-stagger.in-view > *:nth-child(2){transition-delay:.15s;}
  .reveal-stagger.in-view > *:nth-child(3){transition-delay:.25s;}
  .reveal-stagger.in-view > *:nth-child(4){transition-delay:.35s;}
  .reveal-stagger.in-view > *:nth-child(5){transition-delay:.45s;}
  .reveal-stagger.in-view > *:nth-child(6){transition-delay:.55s;}

  .btn{
    display:inline-flex;align-items:center;justify-content:center;gap:8px;
    padding:15px 28px; border-radius:var(--radius);
    font-size:14px; font-weight:600; letter-spacing:.02em;
    transition:transform .35s var(--ease), background .3s ease, color .3s ease, box-shadow .3s ease;
    white-space:nowrap;
  }
  .btn-primary{background:var(--teal); color:var(--cream);}
  .btn-primary:hover{background:var(--teal-dark); transform:translateY(-2px); box-shadow:0 12px 24px rgba(47,93,98,.35);}
  .btn-outline{background:transparent; color:var(--ink); border:1.5px solid var(--ink);}
  .btn-outline:hover{background:var(--ink); color:var(--cream); transform:translateY(-2px);}
  .btn-outline-light{background:transparent; color:var(--cream); border:1.5px solid rgba(251,248,242,.5);}
  .btn-outline-light:hover{background:var(--cream); color:var(--ink); transform:translateY(-2px);}
  .btn-ghost{color:var(--teal); font-weight:600; position:relative;}
  .btn-ghost::after{content:'';position:absolute;left:0;bottom:-3px;width:100%;height:1.5px;background:var(--teal);transform:scaleX(0);transform-origin:right;transition:transform .35s var(--ease);}
  .btn-ghost:hover::after{transform:scaleX(1);transform-origin:left;}
  .btn-sm{padding:10px 18px;font-size:13px;}
  .btn:active{transform:scale(.97);}

  .eyebrow{
    font-family:'IBM Plex Mono',monospace; font-size:12px; letter-spacing:.14em; text-transform:uppercase;
    color:var(--teal); display:flex; align-items:center; gap:10px; margin-bottom:16px;
  }
  .eyebrow::before{content:'';width:22px;height:1px;background:var(--teal);}

  header{
    position:fixed; top:0; left:0; right:0; z-index:500;
    padding:26px 0; transition:padding .4s var(--ease), background .4s var(--ease), box-shadow .4s var(--ease);
  }
  header.scrolled{ padding:14px 0; background:rgba(251,248,242,.92); backdrop-filter:blur(10px); box-shadow:0 4px 24px rgba(33,27,22,.08);}
  .nav-inner{display:flex; align-items:center; justify-content:space-between;}
  .logo{font-family:'Fraunces',serif; font-weight:700; font-size:23px; letter-spacing:-0.01em; display:flex; align-items:center; gap:8px;}
  .logo span{color:var(--teal);}
  .nav-links{display:flex; gap:38px; align-items:center;}
  .nav-links a{font-size:14px; font-weight:500; position:relative; padding:4px 0;}
  .nav-links a::after{content:'';position:absolute;left:0;bottom:0;width:0;height:1.5px;background:var(--ink);transition:width .3s var(--ease);}
  .nav-links a:hover::after{width:100%;}
  .nav-actions{display:flex; align-items:center; gap:18px;}
  .icon-btn{position:relative; width:38px; height:38px; display:flex; align-items:center; justify-content:center; border-radius:50%; transition:background .3s ease;}
  .icon-btn:hover{background:rgba(33,27,22,.06);}
  .icon-btn svg{width:19px;height:19px;stroke:var(--ink); fill:none; stroke-width:1.6;}
  .cart-badge{position:absolute; top:-2px; right:-2px; background:var(--teal); color:var(--cream); font-size:10px; font-weight:700; width:16px; height:16px; border-radius:50%; display:flex; align-items:center; justify-content:center; transform:scale(0); transition:transform .3s var(--ease);}
  .cart-badge.show{transform:scale(1);}
  .burger{display:none; flex-direction:column; gap:5px; width:24px;}
  .burger span{height:2px; background:var(--ink); border-radius:2px; transition:all .3s ease;}

  .hero{
    position:relative; min-height:100vh; display:flex; align-items:center;
    padding-top:120px; overflow:hidden; background:var(--ink);
  }
  .hero-bg{
    position:absolute; inset:0; z-index:0;
  }
  .hero-bg img{width:100%; height:100%; object-fit:cover; opacity:.55; transform:scale(1.08); animation:heroZoom 18s var(--ease) forwards;}
  @keyframes heroZoom{ to{transform:scale(1);} }
  .hero-bg::after{content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(33,27,22,.55) 0%, rgba(33,27,22,.35) 40%, rgba(33,27,22,.85) 100%);}
  .hero-content{position:relative; z-index:2; color:var(--cream); max-width:720px;}
  .hero-content .eyebrow{color:var(--oak);}
  .hero-content .eyebrow::before{background:var(--oak);}
  .hero-content h1{
    font-size:clamp(42px,6.4vw,78px); color:var(--cream); font-weight:600;
    opacity:0; transform:translateY(40px); animation:heroIn .9s var(--ease) .2s forwards;
  }
  .hero-content h1 em{font-style:italic; color:var(--oak); font-weight:500;}
  .hero-content p{
    font-size:18px; color:rgba(251,248,242,.82); max-width:480px; margin:24px 0 36px;
    opacity:0; transform:translateY(30px); animation:heroIn .9s var(--ease) .4s forwards;
  }
  .hero-actions{display:flex; gap:16px; flex-wrap:wrap; opacity:0; transform:translateY(30px); animation:heroIn .9s var(--ease) .6s forwards;}
  @keyframes heroIn{ to{opacity:1; transform:translateY(0);} }

  .hero-stats{
    position:absolute; right:32px; bottom:48px; z-index:2; display:flex; gap:0;
    background:rgba(251,248,242,.1); backdrop-filter:blur(14px); border:1px solid rgba(251,248,242,.18); border-radius:var(--radius);
    opacity:0; animation:heroIn .9s var(--ease) .8s forwards;
  }
  .hero-stat{padding:22px 28px; border-right:1px solid rgba(251,248,242,.18); color:var(--cream);}
  .hero-stat:last-child{border-right:none;}
  .hero-stat b{display:block; font-family:'Fraunces',serif; font-size:26px; font-weight:600; color:var(--oak);}
  .hero-stat span{font-size:12px; color:rgba(251,248,242,.7);}
  .scroll-cue{position:absolute; left:32px; bottom:48px; z-index:2; display:flex; align-items:center; gap:10px; color:rgba(251,248,242,.75); font-size:12px; letter-spacing:.1em; text-transform:uppercase; font-family:'IBM Plex Mono',monospace;}
  .scroll-cue .line{width:1px; height:36px; background:rgba(251,248,242,.4); position:relative; overflow:hidden;}
  .scroll-cue .line::after{content:'';position:absolute; top:-100%; left:0; width:100%; height:100%; background:var(--oak); animation:scrollLine 2s ease-in-out infinite;}
  @keyframes scrollLine{ 50%{top:0;} 100%{top:100%;} }

  @media (max-width:900px){
    .hero-stats{display:none;}
  }

  .marquee-wrap{background:var(--walnut); padding:16px 0; overflow:hidden; border-top:1px solid rgba(251,248,242,.1); border-bottom:1px solid rgba(251,248,242,.1);}
  .marquee{display:flex; width:max-content; animation:marquee 26s linear infinite;}
  .marquee span{
    font-family:'Fraunces',serif; font-style:italic; font-size:20px; color:var(--linen); padding:0 36px; display:flex; align-items:center; gap:36px; white-space:nowrap;
  }
  .marquee span::after{content:'✦'; font-style:normal; color:var(--oak); font-size:14px;}
  @keyframes marquee{ from{transform:translateX(0);} to{transform:translateX(-50%);} }

  section{padding:120px 0;}
  .section-head{display:flex; justify-content:space-between; align-items:flex-end; gap:24px; margin-bottom:56px; flex-wrap:wrap;}
  .section-head h2{font-size:clamp(30px,4vw,46px);}
  .section-head p{max-width:380px; color:rgba(33,27,22,.65); font-size:15px;}

  .cat-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:20px;}
  .cat-card{
    position:relative; border-radius:var(--radius); overflow:hidden; height:340px;
    transition:transform .5s var(--ease), box-shadow .5s var(--ease);
  }
  .cat-card:hover{transform:translateY(-8px); box-shadow:var(--shadow);}
  .cat-card img{width:100%; height:100%; object-fit:cover; transition:transform .7s var(--ease);}
  .cat-card:hover img{transform:scale(1.08);}
  .cat-card::before{content:''; position:absolute; inset:0; background:linear-gradient(180deg, transparent 40%, rgba(33,27,22,.85) 100%); z-index:1;}
  .cat-info{position:absolute; left:20px; bottom:20px; z-index:2; color:var(--cream);}
  .cat-info .mono{font-size:11px; color:var(--oak); letter-spacing:.08em;}
  .cat-info h3{font-size:22px; margin-top:4px;}
  @media (max-width:1000px){ .cat-grid{grid-template-columns:repeat(2,1fr);} }
  @media (max-width:560px){ .cat-grid{grid-template-columns:1fr;} }

  .filter-row{display:flex; gap:10px; margin-bottom:44px; flex-wrap:wrap;}
  .filter-pill{
    padding:9px 20px; border-radius:30px; border:1px solid var(--line); font-size:13px; font-weight:500;
    transition:all .3s var(--ease);
  }
  .filter-pill:hover, .filter-pill.active{background:var(--ink); color:var(--cream); border-color:var(--ink);}

  .product-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:28px;}
  .p-card{
    background:var(--cream); border-radius:var(--radius); overflow:hidden; border:1px solid var(--line);
    transition:transform .45s var(--ease), box-shadow .45s var(--ease);
  }
  .p-card:hover{transform:translateY(-6px); box-shadow:var(--shadow);}
  .p-media{position:relative; height:280px; overflow:hidden; background:var(--linen);}
  .p-media img{width:100%; height:100%; object-fit:cover; transition:transform .6s var(--ease);}
  .p-card:hover .p-media img{transform:scale(1.06);}
  .p-tag{position:absolute; top:14px; left:14px; background:var(--sage); color:var(--cream); font-size:10px; font-family:'IBM Plex Mono',monospace; letter-spacing:.06em; padding:5px 10px; border-radius:20px; z-index:2;}
  .p-quick{
    position:absolute; left:0; right:0; bottom:-52px; z-index:2;
    display:flex; justify-content:center; padding:14px 0; background:rgba(33,27,22,.88); backdrop-filter:blur(4px);
    transition:bottom .4s var(--ease);
  }
  .p-card:hover .p-quick{bottom:0;}
  .p-quick button{color:var(--cream); font-size:13px; font-weight:600; letter-spacing:.03em; display:flex; align-items:center; gap:8px;}
  .p-body{padding:22px;}
  .p-body .mono{font-size:11px; color:rgba(33,27,22,.5); letter-spacing:.06em;}
  .p-body h3{font-size:19px; margin:6px 0 8px;}
  .p-price{display:flex; align-items:baseline; gap:6px; margin-top:12px;}
  .p-price b{font-family:'Fraunces',serif; font-size:22px;}
  .p-price span{font-size:12px; color:rgba(33,27,22,.55);}
  @media (max-width:1000px){ .product-grid{grid-template-columns:repeat(2,1fr);} }
  @media (max-width:640px){ .product-grid{grid-template-columns:1fr;} }

  .timeline-section{background:var(--ink); color:var(--cream); overflow:hidden;}
  .timeline-section .eyebrow{color:var(--oak);}
  .timeline-section .eyebrow::before{background:var(--oak);}
  .timeline-section .section-head h2{color:var(--cream);}
  .timeline-section .section-head p{color:rgba(251,248,242,.6);}
  .timeline-track{
    display:flex; gap:0; overflow-x:auto; scroll-snap-type:x mandatory; padding-bottom:24px;
    -ms-overflow-style:none; scrollbar-width:none;
  }
  .timeline-track::-webkit-scrollbar{display:none;}
  .t-step{
    scroll-snap-align:start; flex:0 0 320px; position:relative; padding-right:28px;
  }
  .t-step .t-num{font-family:'IBM Plex Mono',monospace; font-size:13px; color:var(--oak); margin-bottom:16px; display:block;}
  .t-media{height:220px; border-radius:var(--radius); overflow:hidden; margin-bottom:18px; position:relative;}
  .t-media img{width:100%; height:100%; object-fit:cover;}
  .t-step h4{font-size:20px; margin-bottom:8px; color:var(--cream);}
  .t-step p{font-size:14px; color:rgba(251,248,242,.6); max-width:260px;}
  .t-line{position:absolute; top:9px; left:0; width:100%; height:1px; background:rgba(251,248,242,.15);}
  .t-connector{position:absolute; right:0; top:9px; width:28px; height:1px; background:rgba(251,248,242,.3);}
  .t-connector::after{content:'→'; position:absolute; right:-4px; top:-9px; color:rgba(251,248,242,.4); font-size:12px;}
  .timeline-hint{margin-top:16px; font-size:12px; color:rgba(251,248,242,.4); font-family:'IBM Plex Mono',monospace; letter-spacing:.05em;}

  .steps-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:32px;}
  .step-card{position:relative; padding-top:20px; border-top:1.5px solid var(--ink);}
  .step-card .t-num{font-family:'Fraunces',serif; font-size:44px; color:var(--oak); display:block; margin-bottom:18px;}
  .step-card h3{font-size:22px; margin-bottom:10px;}
  .step-card p{font-size:14.5px; color:rgba(33,27,22,.65); max-width:300px;}
  @media (max-width:800px){ .steps-grid{grid-template-columns:1fr;} }

  .plans-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:24px;}
  .plan-card{
    background:var(--cream); border:1.5px solid var(--line); border-radius:var(--radius); padding:38px 30px;
    transition:transform .4s var(--ease), border-color .4s ease, box-shadow .4s ease;
  }
  .plan-card:hover{transform:translateY(-8px); box-shadow:var(--shadow);}
  .plan-card.featured{background:var(--walnut); color:var(--cream); border-color:var(--walnut); position:relative;}
  .plan-card.featured .plan-price span, .plan-card.featured p{color:rgba(251,248,242,.7);}
  .plan-badge{position:absolute; top:-13px; right:30px; background:var(--oak); color:var(--ink); font-family:'IBM Plex Mono',monospace; font-size:11px; padding:5px 12px; border-radius:20px; letter-spacing:.05em;}
  .plan-card h3{font-size:24px; margin-bottom:10px;}
  .plan-price{display:flex; align-items:baseline; gap:6px; margin:18px 0 22px;}
  .plan-price b{font-family:'Fraunces',serif; font-size:40px;}
  .plan-price span{font-size:13px; color:rgba(33,27,22,.55);}
  .plan-list{margin:26px 0 30px; display:flex; flex-direction:column; gap:12px;}
  .plan-list li{display:flex; align-items:center; gap:10px; font-size:14px;}
  .plan-list svg{width:15px; height:15px; stroke:var(--sage); flex-shrink:0;}
  .plan-card.featured .plan-list svg{stroke:var(--oak);}
  @media (max-width:900px){ .plans-grid{grid-template-columns:1fr;} }

  .testi-wrap{background:var(--linen); position:relative;}
  .testi-slider{position:relative; max-width:760px; margin:0 auto; text-align:center; min-height:220px;}
  .testi-slide{position:absolute; inset:0; opacity:0; transform:translateY(16px); transition:opacity .6s var(--ease), transform .6s var(--ease); pointer-events:none;}
  .testi-slide.active{opacity:1; transform:translateY(0); pointer-events:auto; position:relative;}
  .testi-slide p{font-family:'Fraunces',serif; font-style:italic; font-size:clamp(20px,3vw,28px); line-height:1.5; margin-bottom:26px;}
  .testi-who{display:flex; align-items:center; justify-content:center; gap:12px;}
  .testi-who img{width:44px; height:44px; border-radius:50%; object-fit:cover;}
  .testi-who b{display:block; font-size:14px;}
  .testi-who span{font-size:12.5px; color:rgba(33,27,22,.55);}
  .testi-dots{display:flex; justify-content:center; gap:8px; margin-top:36px;}
  .testi-dots button{width:8px; height:8px; border-radius:50%; background:var(--line); transition:all .3s ease;}
  .testi-dots button.active{background:var(--teal); width:22px; border-radius:8px;}

  .cta-band{
    background:var(--teal); color:var(--cream); border-radius:var(--radius);
    padding:70px 60px; display:flex; justify-content:space-between; align-items:center; gap:30px; flex-wrap:wrap;
    position:relative; overflow:hidden;
  }
  .cta-band::before{content:''; position:absolute; width:340px; height:340px; border-radius:50%; border:1px solid rgba(251,248,242,.15); right:-100px; top:-140px;}
  .cta-band h2{font-size:clamp(28px,3.4vw,40px); max-width:480px; position:relative; z-index:1;}
  .cta-band .btn-primary{background:var(--oak); color:var(--ink);}
  .cta-band .btn-primary:hover{background:var(--cream);}

  footer{background:var(--ink); color:rgba(251,248,242,.7); padding:80px 0 30px;}
  .foot-grid{display:grid; grid-template-columns:1.6fr 1fr 1fr 1.3fr; gap:40px; padding-bottom:60px; border-bottom:1px solid rgba(251,248,242,.1);}
  .foot-logo{font-family:'Fraunces',serif; font-size:24px; font-weight:700; color:var(--cream); margin-bottom:16px;}
  .foot-logo span{color:var(--oak);}
  .foot-grid p{font-size:14px; max-width:280px;}
  .foot-col h4{color:var(--cream); font-size:13px; letter-spacing:.06em; text-transform:uppercase; margin-bottom:18px; font-family:'IBM Plex Mono',monospace; font-weight:400;}
  .foot-col ul{display:flex; flex-direction:column; gap:12px;}
  .foot-col a{font-size:14.5px; transition:color .3s ease;}
  .foot-col a:hover{color:var(--oak);}
  .foot-form{display:flex; margin-top:16px; border-bottom:1px solid rgba(251,248,242,.3); padding-bottom:10px;}
  .foot-form input{background:none; border:none; color:var(--cream); font-size:14px; flex:1; outline:none;}
  .foot-form input::placeholder{color:rgba(251,248,242,.4);}
  .foot-form button svg{width:18px; height:18px; stroke:var(--oak);}
  .foot-bottom{display:flex; justify-content:space-between; align-items:center; padding-top:26px; font-size:13px; flex-wrap:wrap; gap:14px;}
  .social-row{display:flex; gap:14px;}
  .social-row a{width:34px; height:34px; border:1px solid rgba(251,248,242,.2); border-radius:50%; display:flex; align-items:center; justify-content:center; transition:all .3s ease;}
  .social-row a:hover{background:var(--oak); border-color:var(--oak); color:var(--ink);}
  @media (max-width:900px){ .foot-grid{grid-template-columns:1fr 1fr; row-gap:36px;} }
  @media (max-width:560px){ .foot-grid{grid-template-columns:1fr;} }

  .overlay{
    position:fixed; inset:0; background:rgba(33,27,22,.6); backdrop-filter:blur(3px);
    z-index:1000; opacity:0; visibility:hidden; transition:opacity .4s var(--ease), visibility .4s var(--ease);
  }
  .overlay.open{opacity:1; visibility:visible;}
  .modal{
    position:fixed; top:50%; left:50%; transform:translate(-50%,-46%) scale(.96); z-index:1001;
    background:var(--cream); border-radius:var(--radius); width:100%; opacity:0; visibility:hidden;
    transition:opacity .4s var(--ease), transform .4s var(--ease), visibility .4s var(--ease);
    max-height:88vh; overflow:hidden;
  }
  .modal.open{opacity:1; visibility:visible; transform:translate(-50%,-50%) scale(1);}
  .modal-close{
    position:absolute; top:18px; right:18px; z-index:5; width:36px; height:36px; border-radius:50%;
    background:rgba(33,27,22,.06); display:flex; align-items:center; justify-content:center; transition:all .3s ease;
  }
  .modal-close:hover{background:var(--ink); transform:rotate(90deg);}
  .modal-close svg{width:16px; height:16px; stroke:var(--ink); transition:stroke .3s ease;}
  .modal-close:hover svg{stroke:var(--cream);}

  #authModal{max-width:420px; padding:48px 40px;}
  .auth-tabs{display:flex; gap:0; margin-bottom:30px; border-bottom:1px solid var(--line);}
  .auth-tab{flex:1; text-align:center; padding:0 0 14px; font-size:14px; font-weight:600; color:rgba(33,27,22,.4); position:relative; transition:color .3s ease;}
  .auth-tab.active{color:var(--ink);}
  .auth-tab::after{content:''; position:absolute; bottom:-1px; left:0; width:100%; height:2px; background:var(--teal); transform:scaleX(0); transition:transform .35s var(--ease);}
  .auth-tab.active::after{transform:scaleX(1);}
  .auth-panels{position:relative;}
  .auth-panel{display:none;}
  .auth-panel.active{display:block; animation:fadeSlide .4s var(--ease);}
  @keyframes fadeSlide{ from{opacity:0; transform:translateX(10px);} to{opacity:1; transform:translateX(0);} }
  .auth-panel h3{font-size:26px; margin-bottom:8px;}
  .auth-panel > p{font-size:13.5px; color:rgba(33,27,22,.55); margin-bottom:28px;}
  .field{margin-bottom:18px;}
  .field label{display:block; font-size:12px; font-weight:600; letter-spacing:.04em; text-transform:uppercase; margin-bottom:8px; color:rgba(33,27,22,.6);}
  .field input{
    width:100%; padding:13px 15px; border:1.5px solid var(--line); border-radius:var(--radius); font-size:14px; font-family:inherit;
    background:var(--linen); transition:border-color .3s ease, background .3s ease;
  }
  .field input:focus{outline:none; border-color:var(--teal); background:var(--cream);}
  .field-row{display:flex; justify-content:space-between; align-items:center; margin:-6px 0 22px; font-size:12.5px;}
  .field-row a{color:var(--teal); font-weight:600;}
  .check-row{display:flex; align-items:center; gap:8px;}
  .auth-submit{width:100%; margin-top:6px;}
  .auth-divider{display:flex; align-items:center; gap:14px; margin:26px 0; font-size:11.5px; color:rgba(33,27,22,.4); text-transform:uppercase; letter-spacing:.08em;}
  .auth-divider::before, .auth-divider::after{content:''; flex:1; height:1px; background:var(--line);}
  .social-auth{display:flex; gap:12px;}
  .social-auth button{flex:1; padding:11px; border:1.5px solid var(--line); border-radius:var(--radius); font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:8px; transition:all .3s ease;}
  .social-auth button:hover{border-color:var(--ink); background:var(--ink); color:var(--cream);}
  .auth-switch{text-align:center; margin-top:24px; font-size:13.5px; color:rgba(33,27,22,.6);}
  .auth-switch button{color:var(--teal); font-weight:700;}
  .auth-error{background:#f4d9d3; color:#7a2a1c; padding:12px 14px; border-radius:var(--radius); font-size:13px; margin-bottom:18px; display:none;}
  .auth-error.show{display:block;}

  #quickModal{max-width:920px;}
  .qv-grid{display:grid; grid-template-columns:1fr 1fr;}
  .qv-media{position:relative; height:100%; min-height:440px; background:var(--linen); overflow:hidden;}
  .qv-media img{width:100%; height:100%; object-fit:cover;}
  .qv-body{padding:48px 44px; overflow-y:auto; max-height:88vh;}
  .qv-body .mono{font-size:11px; color:var(--sage); letter-spacing:.08em;}
  .qv-body h3{font-size:30px; margin:8px 0 14px;}
  .qv-body .qv-desc{font-size:14.5px; color:rgba(33,27,22,.65); margin-bottom:26px;}
  .qv-price-row{display:flex; align-items:baseline; gap:10px; margin-bottom:26px;}
  .qv-price-row b{font-family:'Fraunces',serif; font-size:32px;}
  .qv-price-row span{font-size:13px; color:rgba(33,27,22,.5);}
  .qv-option-label{font-size:12px; font-weight:600; letter-spacing:.05em; text-transform:uppercase; color:rgba(33,27,22,.6); margin-bottom:10px; display:block;}
  .duration-row{display:flex; gap:10px; margin-bottom:28px;}
  .duration-pill{
    flex:1; text-align:center; padding:12px 8px; border:1.5px solid var(--line); border-radius:var(--radius);
    font-size:13px; font-weight:600; transition:all .3s var(--ease); position:relative;
  }
  .duration-pill.active{border-color:var(--teal); background:var(--teal); color:var(--cream);}
  .duration-pill small{display:block; font-weight:400; font-size:10.5px; margin-top:2px; opacity:.75;}
  .swatch-row{display:flex; gap:10px; margin-bottom:30px;}
  .swatch{width:34px; height:34px; border-radius:50%; border:2px solid transparent; cursor:pointer; transition:all .25s var(--ease); position:relative;}
  .swatch.active{border-color:var(--ink); transform:scale(1.1);}
  .qv-actions{display:flex; gap:12px;}
  .qv-meta{display:flex; gap:24px; margin-top:30px; padding-top:26px; border-top:1px solid var(--line);}
  .qv-meta div{font-size:12.5px; color:rgba(33,27,22,.55);}
  .qv-meta b{display:block; font-size:14px; color:var(--ink); margin-bottom:2px; font-family:'Fraunces',serif;}
  @media (max-width:760px){ .qv-grid{grid-template-columns:1fr;} .qv-media{min-height:260px;} #quickModal{max-width:92vw;} }

  #newsModal{max-width:560px; display:flex; overflow:hidden;}
  .news-media{width:42%; position:relative;}
  .news-media img{width:100%; height:100%; object-fit:cover;}
  .news-body{padding:44px 38px; flex:1;}
  .news-body .eyebrow{margin-bottom:14px;}
  .news-body h3{font-size:24px; margin-bottom:10px;}
  .news-body p{font-size:13.5px; color:rgba(33,27,22,.6); margin-bottom:22px;}
  .news-form{display:flex; flex-direction:column; gap:10px;}
  .news-form input{padding:13px 15px; border:1.5px solid var(--line); border-radius:var(--radius); font-size:13.5px; background:var(--linen);}
  .news-fine{font-size:11px; color:rgba(33,27,22,.4); margin-top:12px;}
  @media (max-width:560px){ #newsModal{flex-direction:column; max-width:88vw;} .news-media{width:100%; height:140px;} }

  #toastWrap{position:fixed; bottom:28px; right:28px; z-index:1200; display:flex; flex-direction:column; gap:12px;}
  .toast{
    background:var(--ink); color:var(--cream); padding:16px 20px; border-radius:var(--radius); display:flex; align-items:center; gap:12px;
    min-width:280px; box-shadow:var(--shadow); transform:translateX(120%); opacity:0; transition:transform .5s var(--ease), opacity .5s var(--ease);
  }
  .toast.show{transform:translateX(0); opacity:1;}
  .toast svg{width:20px; height:20px; stroke:var(--oak); flex-shrink:0;}
  .toast strong{display:block; font-size:13.5px;}
  .toast span{font-size:12px; color:rgba(251,248,242,.6);}

  body.loaded .hero-content{ }
  .num-badge{background:var(--oak); color:var(--ink);}

  @media (max-width:900px){
    .nav-links{position:fixed; top:0; right:-100%; width:78%; max-width:340px; height:100vh; background:var(--cream);
      flex-direction:column; align-items:flex-start; padding:100px 36px; gap:26px; transition:right .5s var(--ease); box-shadow:-10px 0 40px rgba(0,0,0,.15);}
    .nav-links.open{right:0;}
    .burger{display:flex;}
    .nav-links a{font-size:17px;}
  }
</style>
</head>
<body>

<div id="toastWrap"></div>

<header id="siteHeader">
  <div class="container nav-inner">
    <a href="#top" class="logo">OAKEN<span>.</span></a>
    <nav class="nav-links" id="navLinks">
      <a href="#shop">Shop</a>
      <a href="#how">How it works</a>
      <a href="#plans">Plans</a>
      <a href="#reviews">Reviews</a>
    </nav>
    <div class="nav-actions">
      <button class="icon-btn" aria-label="Search">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </button>
      <a href="cart.php" class="icon-btn" id="cartBtn" aria-label="Cart">
        <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span class="cart-badge" id="cartBadge">0</span>
      </a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="mono" style="font-size:13px;">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <a href="logout.php" class="btn btn-outline btn-sm">Log out</a>
      <?php else: ?>
        <button class="btn btn-outline btn-sm" data-open="authModal" data-tab="login">Log in</button>
      <?php endif; ?>
      <button class="burger" id="burgerBtn" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<div id="top" class="hero">
  <div class="hero-bg">
    <img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=1600&q=80" alt="Furnished modern living room">
  </div>
  <div class="container">
    <div class="hero-content">
      <div class="eyebrow">Furniture, on your terms</div>
      <h1>Furnish your <em>next chapter</em>,<br>without owning it.</h1>
      <p>Rent designer-quality sofas, beds and tables by the month. Free delivery, easy swaps, and nothing to haul when you move on.</p>
      <div class="hero-actions">
        <a href="#shop" class="btn btn-primary">Browse the catalog</a>
        <button class="btn btn-outline-light" data-open="quickModal" data-product="sofa">Watch a quick tour</button>
      </div>
    </div>
  </div>
  <div class="scroll-cue"><div class="line"></div>Scroll</div>
  <div class="hero-stats">
    <div class="hero-stat"><b>14k+</b><span>Homes furnished</span></div>
    <div class="hero-stat"><b>48hr</b><span>Avg. delivery</span></div>
    <div class="hero-stat"><b>4.9★</b><span>Renter rating</span></div>
  </div>
</div>

<div class="marquee-wrap">
  <div class="marquee">
    <span>Sofas</span><span>Bed Frames</span><span>Dining Sets</span><span>Office Desks</span><span>Bookshelves</span><span>Lounge Chairs</span>
    <span>Sofas</span><span>Bed Frames</span><span>Dining Sets</span><span>Office Desks</span><span>Bookshelves</span><span>Lounge Chairs</span>
  </div>
</div>

<section id="shop">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">Shop by room</div>
        <h2>Every room, ready<br>in a week.</h2>
      </div>
      <p>Curated collections built around how rooms actually get used — swap pieces in and out as your space changes.</p>
    </div>
    <div class="cat-grid reveal-stagger">
      <div class="cat-card">
        <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=700&q=80" alt="Living room furniture">
        <div class="cat-info"><span class="mono">24 PIECES</span><h3>Living Room</h3></div>
      </div>
      <div class="cat-card">
        <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=700&q=80" alt="Bedroom furniture">
        <div class="cat-info"><span class="mono">18 PIECES</span><h3>Bedroom</h3></div>
      </div>
      <div class="cat-card">
        <img src="https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=700&q=80" alt="Dining room furniture">
        <div class="cat-info"><span class="mono">12 PIECES</span><h3>Dining</h3></div>
      </div>
      <div class="cat-card">
        <img src="https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=700&q=80" alt="Home office furniture">
        <div class="cat-info"><span class="mono">15 PIECES</span><h3>Home Office</h3></div>
      </div>
    </div>
  </div>
</section>

<section style="padding-top:0;">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">Popular this month</div>
        <h2>Pieces people are<br>renting right now.</h2>
      </div>
    </div>
    <div class="filter-row reveal">
      <button class="filter-pill active">All</button>
      <button class="filter-pill">Seating</button>
      <button class="filter-pill">Tables</button>
      <button class="filter-pill">Bedroom</button>
      <button class="filter-pill">Storage</button>
    </div>

    <div class="product-grid reveal-stagger">
    <?php
    // ---- Pull products live from MySQL instead of a hardcoded list ----
    $result = $conn->query("SELECT * FROM furniture WHERE status = 'available' ORDER BY id");
    while ($row = $result->fetch_assoc()):
    ?>
      <div class="p-card" data-category="<?php echo htmlspecialchars($row['category']); ?>">
        <div class="p-media">
          <?php if ($row['tag']): ?><span class="p-tag"><?php echo htmlspecialchars($row['tag']); ?></span><?php endif; ?>
          <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          <div class="p-quick">
            <button data-open="quickModal" data-product="<?php echo htmlspecialchars($row['code']); ?>">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/></svg>
              Quick view
            </button>
          </div>
        </div>
        <div class="p-body">
          <span class="mono"><?php echo htmlspecialchars($row['sku']); ?></span>
          <h3><?php echo htmlspecialchars($row['name']); ?></h3>
          <p style="font-size:13.5px;color:rgba(33,27,22,.6)"><?php echo htmlspecialchars(mb_strimwidth($row['description'], 0, 60, '…')); ?></p>
          <div class="p-price"><b>$<?php echo number_format($row['price'], 0); ?></b><span>/ month</span></div>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
  </div>
</section>

<section class="timeline-section">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">The rental cycle</div>
        <h2>What "renting" actually<br>looks like, month by month.</h2>
      </div>
      <p>One lease, four moments — from the knock at your door to the pickup, whenever you're ready.</p>
    </div>
    <div class="timeline-track reveal">
      <div class="t-step">
        <span class="t-num">MONTH 01</span>
        <div class="t-line"></div>
        <div class="t-connector"></div>
        <div class="t-media"><img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=500&q=80" alt="Delivery day"></div>
        <h4>Delivery &amp; setup</h4>
        <p>A two-person crew assembles everything in place — you never touch a box.</p>
      </div>
      <div class="t-step">
        <span class="t-num">MONTH 02–05</span>
        <div class="t-line"></div>
        <div class="t-connector"></div>
        <div class="t-media"><img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=500&q=80" alt="Living with furniture"></div>
        <h4>Live in it</h4>
        <p>Full damage protection is included, so daily life doesn't come with anxiety.</p>
      </div>
      <div class="t-step">
        <span class="t-num">MONTH 06</span>
        <div class="t-line"></div>
        <div class="t-connector"></div>
        <div class="t-media"><img src="https://images.unsplash.com/photo-1616627561950-9f746e330187?auto=format&fit=crop&w=500&q=80" alt="Swapping furniture piece"></div>
        <h4>Swap, if you want</h4>
        <p>Traded a studio for a bigger place? Trade the sofa too — one flat swap fee.</p>
      </div>
      <div class="t-step" style="padding-right:0;">
        <span class="t-num">WHENEVER</span>
        <div class="t-line" style="width:0"></div>
        <div class="t-media"><img src="https://images.unsplash.com/photo-1600585152220-90363fe7e115?auto=format&fit=crop&w=500&q=80" alt="Furniture pickup"></div>
        <h4>Return or keep it</h4>
        <p>Send it back with 5 days' notice, or buy it out at the depreciated price.</p>
      </div>
    </div>
    <div class="timeline-hint">← drag / scroll to see the full cycle →</div>
  </div>
</section>

<section id="how">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">How it works</div>
        <h2>Three steps between<br>you and a finished room.</h2>
      </div>
    </div>
    <div class="steps-grid reveal-stagger">
      <div class="step-card">
        <span class="t-num">01</span>
        <h3>Pick your pieces</h3>
        <p>Filter by room, style and budget, then build a set — or start from one of our styled bundles.</p>
      </div>
      <div class="step-card">
        <span class="t-num">02</span>
        <h3>Choose your term</h3>
        <p>3, 6 or 12-month leases. Longer terms lower your monthly rate automatically.</p>
      </div>
      <div class="step-card">
        <span class="t-num">03</span>
        <h3>We deliver &amp; assemble</h3>
        <p>Free white-glove delivery in most metro areas, usually within 48 hours.</p>
      </div>
    </div>
  </div>
</section>

<section id="plans" style="background:var(--cream);">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <div class="eyebrow">Membership plans</div>
        <h2>Pick a plan, not<br>just a piece.</h2>
      </div>
      <p>Every plan includes damage protection, free delivery and unlimited swaps after month six.</p>
    </div>
    <div class="plans-grid reveal-stagger">
      <div class="plan-card">
        <h3>Starter</h3>
        <div class="plan-price"><b>$79</b><span>/ mo, avg.</span></div>
        <p style="font-size:13.5px;color:rgba(33,27,22,.6)">For one room done right.</p>
        <ul class="plan-list">
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Up to 4 pieces</li>
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> 3-month minimum term</li>
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Standard delivery</li>
        </ul>
        <button class="btn btn-outline" style="width:100%" data-open="authModal" data-tab="signup">Choose Starter</button>
      </div>
      <div class="plan-card featured">
        <span class="plan-badge">MOST POPULAR</span>
        <h3>Studio</h3>
        <div class="plan-price"><b>$149</b><span>/ mo, avg.</span></div>
        <p style="font-size:13.5px">A full apartment, furnished.</p>
        <ul class="plan-list">
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Up to 10 pieces</li>
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> 1 free swap included</li>
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Priority 48hr delivery</li>
        </ul>
        <button class="btn btn-primary" style="width:100%;background:var(--oak);color:var(--ink)" data-open="authModal" data-tab="signup">Choose Studio</button>
      </div>
      <div class="plan-card">
        <h3>Home</h3>
        <div class="plan-price"><b>$249</b><span>/ mo, avg.</span></div>
        <p style="font-size:13.5px;color:rgba(33,27,22,.6)">For houses and growing families.</p>
        <ul class="plan-list">
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Unlimited pieces</li>
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Unlimited swaps</li>
          <li><svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Dedicated design consult</li>
        </ul>
        <button class="btn btn-outline" style="width:100%" data-open="authModal" data-tab="signup">Choose Home</button>
      </div>
    </div>
  </div>
</section>

<section id="reviews" class="testi-wrap">
  <div class="container">
    <div class="eyebrow reveal" style="justify-content:center;">What renters say</div>
    <div class="testi-slider reveal">
      <div class="testi-slide active">
        <p>"Moved cities twice in a year — Oaken's furniture just followed me. Swapping the sofa for my new place took ten minutes to book."</p>
        <div class="testi-who">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80" alt="Renter portrait">
          <div><b>Priya N.</b><span>Studio Plan, Chicago</span></div>
        </div>
      </div>
      <div class="testi-slide">
        <p>"I expected flat-pack junk. Instead I got an oak dining table that looks better than anything I could've bought outright."</p>
        <div class="testi-who">
          <img src="https://images.unsplash.com/photo-1546456073-92b9f0a8d413?auto=format&fit=crop&w=100&q=80" alt="Renter portrait">
          <div><b>Daniel A.</b><span>Home Plan, Austin</span></div>
        </div>
      </div>
      <div class="testi-slide">
        <p>"Delivery crew had my whole living room set up in under an hour. Damage protection saved me when my cat destroyed an armrest."</p>
        <div class="testi-who">
          <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=100&q=80" alt="Renter portrait">
          <div><b>Sara K.</b><span>Starter Plan, Denver</span></div>
        </div>
      </div>
    </div>
    <div class="testi-dots" id="testiDots"></div>
  </div>
</section>

<section style="padding-top:0;">
  <div class="container reveal">
    <div class="cta-band">
      <h2>Your new place deserves furniture that fits — however long you're staying.</h2>
      <button class="btn btn-primary" data-open="authModal" data-tab="signup">Start furnishing</button>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <div class="foot-grid">
      <div>
        <div class="foot-logo">OAKEN<span>.</span></div>
        <p>Furniture rental for people who move, grow, and change their minds. Currently delivering in 22 metro areas.</p>
      </div>
      <div class="foot-col">
        <h4>Shop</h4>
        <ul>
          <li><a href="#shop">Living Room</a></li>
          <li><a href="#shop">Bedroom</a></li>
          <li><a href="#shop">Dining</a></li>
          <li><a href="#shop">Home Office</a></li>
        </ul>
      </div>
      <div class="foot-col">
        <h4>Company</h4>
        <ul>
          <li><a href="#how">How it works</a></li>
          <li><a href="#plans">Plans &amp; pricing</a></li>
          <li><a href="#reviews">Reviews</a></li>
          <li><a href="#">Careers</a></li>
        </ul>
      </div>
      <div class="foot-col">
        <h4>Stay in the loop</h4>
        <p style="font-size:13.5px;">New arrivals and seasonal styling drops, once a month.</p>
        <form class="foot-form" id="footerSubscribe">
          <input type="email" name="email" placeholder="you@email.com" required>
          <button type="submit" aria-label="Subscribe"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
        </form>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© 2026 Oaken Furniture Rental Co.</span>
      <div class="social-row">
        <a href="#" aria-label="Instagram"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg></a>
        <a href="#" aria-label="Pinterest"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M9 20c1-3 2-7 2-9a2 2 0 0 1 4 0c0 2-1 5-1 6a2 2 0 0 0 4 0"/></svg></a>
        <a href="#" aria-label="Twitter"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3Z"/></svg></a>
      </div>
      <span>Privacy · Terms</span>
    </div>
  </div>
</footer>

<div class="overlay" id="overlay"></div>

<div class="modal" id="authModal">
  <button class="modal-close" data-close><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
  <div class="auth-tabs">
    <button class="auth-tab active" data-auth-tab="login">Log in</button>
    <button class="auth-tab" data-auth-tab="signup">Sign up</button>
  </div>
  <div class="auth-panels">
    <div class="auth-panel active" id="panel-login">
      <h3>Welcome back</h3>
      <p>Log in to manage your lease, request a swap, or browse new arrivals.</p>
      <div class="auth-error" id="loginError"></div>
      <form id="loginForm">
        <div class="field"><label>Email</label><input type="email" name="email" placeholder="you@email.com" required></div>
        <div class="field"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
        <div class="field-row">
          <label class="check-row"><input type="checkbox" style="width:auto"> Remember me</label>
          <a href="#">Forgot password?</a>
        </div>
        <button class="btn btn-primary auth-submit" type="submit">Log in</button>
      </form>
      <div class="auth-switch">New to Oaken? <button data-auth-tab="signup">Create an account</button></div>
    </div>
    <div class="auth-panel" id="panel-signup">
      <h3>Create your account</h3>
      <p>Takes about a minute. No credit card required to start browsing.</p>
      <div class="auth-error" id="signupError"></div>
      <form id="signupForm">
        <div class="field"><label>Full name</label><input type="text" name="name" placeholder="Jordan Lee" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" placeholder="you@email.com" required></div>
        <div class="field"><label>Password</label><input type="password" name="password" placeholder="At least 8 characters" required minlength="8"></div>
        <button class="btn btn-primary auth-submit" type="submit" style="margin-top:8px;">Create account</button>
      </form>
      <div class="auth-switch">Already renting with us? <button data-auth-tab="login">Log in</button></div>
    </div>
  </div>
</div>

<div class="modal" id="quickModal">
  <button class="modal-close" data-close><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
  <div class="qv-grid">
    <div class="qv-media">
      <img id="qvImage" src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80" alt="Product image">
    </div>
    <div class="qv-body">
      <span class="mono" id="qvSku">SOFA · SOL-014</span>
      <h3 id="qvName">The Camden Sofa</h3>
      <p class="qv-desc" id="qvDesc">A deep, low-slung three-seat silhouette in rust boucle with a kiln-dried oak frame. Delivered assembled, ready to sit on the same day.</p>
      <div class="qv-price-row"><b id="qvPrice">$89</b><span>/ month, billed monthly</span></div>

      <span class="qv-option-label">Rental term</span>
      <div class="duration-row" id="durationRow">
        <button class="duration-pill" data-months="3">3 mo<small>+15%</small></button>
        <button class="duration-pill active" data-months="6">6 mo<small>base rate</small></button>
        <button class="duration-pill" data-months="12">12 mo<small>-12%</small></button>
      </div>

      <span class="qv-option-label">Fabric</span>
      <div class="swatch-row">
        <button class="swatch active" style="background:#8C4B34" aria-label="Rust"></button>
        <button class="swatch" style="background:#5C4030" aria-label="Walnut brown"></button>
        <button class="swatch" style="background:#7C8B6F" aria-label="Sage"></button>
        <button class="swatch" style="background:#C9A272" aria-label="Oak tan"></button>
        <button class="swatch" style="background:#211B16" aria-label="Ink black"></button>
      </div>

      <div class="qv-actions">
        <button class="btn btn-primary" style="flex:1" onclick="addToCart()">Add to cart</button>
        <button class="btn btn-outline" data-open="authModal" data-tab="signup">Save for later</button>
      </div>

      <div class="qv-meta">
        <div><b>Free</b>Delivery &amp; setup</div>
        <div><b>Included</b>Damage protection</div>
        <div><b>5 days</b>Return notice</div>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="newsModal">
  <button class="modal-close" data-close><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
  <div class="news-media">
    <img src="https://images.unsplash.com/photo-1586105251261-72a756497a11?auto=format&fit=crop&w=500&q=80" alt="Styled shelf">
  </div>
  <div class="news-body">
    <div class="eyebrow">Before you go</div>
    <h3>Get $50 off your first lease</h3>
    <p>Join the list for new arrivals, styling guides, and a welcome discount code.</p>
    <form class="news-form" id="newsSubscribe">
      <input type="email" name="email" placeholder="you@email.com" required>
      <button class="btn btn-primary" type="submit">Send my code</button>
    </form>
    <p class="news-fine">No spam. Unsubscribe anytime.</p>
  </div>
</div>

<script>
/* ================= PRODUCT DATA (from MySQL, via PHP) ================= */
const PRODUCTS = <?php
  // Rebuild the same PHP result set as a JS object, keyed by `code`
  $result2 = $conn->query("SELECT * FROM furniture WHERE status = 'available' ORDER BY id");
  $jsProducts = [];
  while ($row = $result2->fetch_assoc()) {
      $jsProducts[$row['code']] = [
          'id'    => (int)$row['id'],
          'sku'   => $row['sku'],
          'name'  => $row['name'],
          'desc'  => $row['description'],
          'price' => (float)$row['price'],
          'img'   => $row['image'],
      ];
  }
  echo json_encode($jsProducts);
?>;
const MULTIPLIER = { 3: 1.15, 6: 1, 12: 0.88 };
let cartCount = 0;
const IS_LOGGED_IN = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

/* ================= LOAD CART COUNT FROM DB ================= */
function refreshCartBadge(){
  if (!IS_LOGGED_IN) return;
  fetch('get_cart.php')
    .then(r => r.json())
    .then(data => {
      if (data.ok && data.count > 0) {
        cartCount = data.count;
        const badge = document.getElementById('cartBadge');
        badge.textContent = cartCount;
        badge.classList.add('show');
      }
    })
    .catch(() => {});
}
refreshCartBadge();

/* ================= MODAL SYSTEM ================= */
const overlay = document.getElementById('overlay');

function openModal(id, opts = {}){
  document.getElementById(id).classList.add('open');
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
  if(id === 'authModal' && opts.tab){ switchAuthTab(opts.tab); }
  if(id === 'quickModal' && opts.product){ loadProduct(opts.product); }
}
function closeModal(id){
  document.getElementById(id).classList.remove('open');
  const anyOpen = document.querySelectorAll('.modal.open').length > 0;
  if(!anyOpen){ overlay.classList.remove('open'); document.body.style.overflow = ''; }
}
function closeAllModals(){
  document.querySelectorAll('.modal.open').forEach(m => m.classList.remove('open'));
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

document.querySelectorAll('[data-open]').forEach(el => {
  el.addEventListener('click', () => {
    const id = el.getAttribute('data-open');
    openModal(id, { tab: el.getAttribute('data-tab'), product: el.getAttribute('data-product') });
  });
});
document.querySelectorAll('[data-close]').forEach(el => {
  el.addEventListener('click', () => closeAllModals());
});
overlay.addEventListener('click', closeAllModals);
document.addEventListener('keydown', e => { if(e.key === 'Escape') closeAllModals(); });

/* ================= AUTH TABS ================= */
function switchAuthTab(tab){
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.toggle('active', t.dataset.authTab === tab));
  document.querySelectorAll('.auth-panel').forEach(p => p.classList.toggle('active', p.id === 'panel-' + tab));
}
document.querySelectorAll('[data-auth-tab]').forEach(el => {
  el.addEventListener('click', () => switchAuthTab(el.getAttribute('data-auth-tab')));
});

/* ================= LOGIN / SIGNUP -> real PHP endpoints ================= */
document.getElementById('loginForm').addEventListener('submit', function(e){
  e.preventDefault();
  const errBox = document.getElementById('loginError');
  errBox.classList.remove('show');
  const formData = new FormData(this);
  fetch('login.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        closeModal('authModal');
        showToast('Logged in', data.message);
        setTimeout(() => location.reload(), 800); // reload so header shows the logged-in state
      } else {
        errBox.textContent = data.message;
        errBox.classList.add('show');
      }
    })
    .catch(() => { errBox.textContent = 'Server error. Is XAMPP running?'; errBox.classList.add('show'); });
});

document.getElementById('signupForm').addEventListener('submit', function(e){
  e.preventDefault();
  const errBox = document.getElementById('signupError');
  errBox.classList.remove('show');
  const formData = new FormData(this);
  fetch('register.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        closeModal('authModal');
        showToast('Account created', data.message);
        setTimeout(() => location.reload(), 800);
      } else {
        errBox.textContent = data.message;
        errBox.classList.add('show');
      }
    })
    .catch(() => { errBox.textContent = 'Server error. Is XAMPP running?'; errBox.classList.add('show'); });
});

/* ================= QUICK VIEW ================= */
let currentPrice = 89;
let currentMonths = 6;
let currentFurnitureId = null;

function loadProduct(key){
  const p = PRODUCTS[key] || PRODUCTS[Object.keys(PRODUCTS)[0]];
  document.getElementById('qvSku').textContent = p.sku;
  document.getElementById('qvName').textContent = p.name;
  document.getElementById('qvDesc').textContent = p.desc;
  document.getElementById('qvImage').src = p.img;
  currentPrice = p.price;
  currentFurnitureId = p.id;
  currentMonths = 6;
  document.querySelectorAll('.duration-pill').forEach(b => b.classList.toggle('active', b.dataset.months === '6'));
  updatePrice();
}
function updatePrice(){
  const final = Math.round(currentPrice * MULTIPLIER[currentMonths]);
  document.getElementById('qvPrice').textContent = '$' + final;
}
document.querySelectorAll('.duration-pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.duration-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentMonths = parseInt(btn.dataset.months, 10);
    updatePrice();
  });
});
document.querySelectorAll('.swatch').forEach(sw => {
  sw.addEventListener('click', () => {
    document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
    sw.classList.add('active');
  });
});

/* ================= CART -> real PHP endpoint (inserts into `rentals`) ================= */
function addToCart(){
  if (!currentFurnitureId) return;

  const formData = new FormData();
  formData.append('furniture_id', currentFurnitureId);
  formData.append('months', currentMonths);

  fetch('add_to_cart.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        cartCount++;
        const badge = document.getElementById('cartBadge');
        badge.textContent = cartCount;
        badge.classList.add('show');
        closeModal('quickModal');
        showToast('Added to cart', data.message);
      } else if (data.need_login) {
        closeModal('quickModal');
        showToast('Please log in', data.message);
        setTimeout(() => openModal('authModal', { tab: 'login' }), 500);
      } else {
        showToast('Could not add item', data.message);
      }
    })
    .catch(() => showToast('Server error', 'Is XAMPP running?'));
}

/* ================= TOASTS ================= */
function showToast(title, msg){
  const wrap = document.getElementById('toastWrap');
  const t = document.createElement('div');
  t.className = 'toast';
  t.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="20 6 9 17 4 12"/></svg><div><strong>${title}</strong><span>${msg}</span></div>`;
  wrap.appendChild(t);
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => {
    t.classList.remove('show');
    setTimeout(() => t.remove(), 500);
  }, 3600);
}

/* ================= HEADER SCROLL ================= */
const header = document.getElementById('siteHeader');
window.addEventListener('scroll', () => {
  header.classList.toggle('scrolled', window.scrollY > 40);
});

/* ================= MOBILE MENU ================= */
const burger = document.getElementById('burgerBtn');
const navLinks = document.getElementById('navLinks');
burger.addEventListener('click', () => {
  navLinks.classList.toggle('open');
});
navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));

/* ================= SCROLL REVEAL ================= */
const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');
const io = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add('in-view');
      io.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });
revealEls.forEach(el => io.observe(el));

/* ================= TESTIMONIAL SLIDER ================= */
const slides = document.querySelectorAll('.testi-slide');
const dotsWrap = document.getElementById('testiDots');
let activeSlide = 0;
slides.forEach((_, i) => {
  const d = document.createElement('button');
  if(i === 0) d.classList.add('active');
  d.addEventListener('click', () => goToSlide(i));
  dotsWrap.appendChild(d);
});
function goToSlide(i){
  slides[activeSlide].classList.remove('active');
  dotsWrap.children[activeSlide].classList.remove('active');
  activeSlide = i;
  slides[activeSlide].classList.add('active');
  dotsWrap.children[activeSlide].classList.add('active');
}
setInterval(() => { goToSlide((activeSlide + 1) % slides.length); }, 5500);

/* ================= FILTER PILLS (filter by category from DB) ================= */
const FILTER_MAP = { 'All': null, 'Seating': 'Seating', 'Tables': 'Tables', 'Bedroom': 'Bedroom', 'Storage': 'Storage' };
document.querySelectorAll('.filter-pill').forEach(p => {
  p.addEventListener('click', () => {
    document.querySelectorAll('.filter-pill').forEach(x => x.classList.remove('active'));
    p.classList.add('active');
    const cat = FILTER_MAP[p.textContent.trim()];
    document.querySelectorAll('.p-card').forEach(card => {
      card.style.display = (!cat || card.dataset.category === cat) ? '' : 'none';
    });
  });
});

/* ================= NEWSLETTER -> subscribe.php ================= */
function handleSubscribe(form, onSuccess){
  form.addEventListener('submit', function(e){
    e.preventDefault();
    fetch('subscribe.php', { method: 'POST', body: new FormData(this) })
      .then(r => r.json())
      .then(data => {
        if (data.ok) { onSuccess(data.message); this.reset(); }
        else showToast('Subscribe failed', data.message);
      })
      .catch(() => showToast('Server error', 'Is XAMPP running?'));
  });
}
handleSubscribe(document.getElementById('footerSubscribe'), msg => showToast('Subscribed', msg));
handleSubscribe(document.getElementById('newsSubscribe'), msg => { closeModal('newsModal'); showToast('Code sent', msg); });

/* ================= NEWSLETTER POPUP TRIGGER ================= */
let newsShown = false;
window.addEventListener('scroll', () => {
  const scrollPct = window.scrollY / (document.body.scrollHeight - window.innerHeight);
  if(!newsShown && scrollPct > 0.35){
    newsShown = true;
    setTimeout(() => openModal('newsModal'), 600);
  }
});
</script>
</body>
</html>
