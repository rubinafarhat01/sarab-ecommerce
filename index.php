<?php
require __DIR__ . '/includes/functions.php';
$nav_links    = db_all("SELECT * FROM links WHERE area='nav' ORDER BY sort_order, id");
$foot_links   = db_all("SELECT * FROM links WHERE area='footer' ORDER BY sort_order, id");
$legal_links  = db_all("SELECT * FROM links WHERE area='legal' ORDER BY sort_order, id");
$socials      = db_all("SELECT * FROM social_links ORDER BY sort_order, id");
$trending     = db_all("SELECT * FROM trending ORDER BY sort_order, id");
$stats        = db_all("SELECT * FROM hero_stats ORDER BY sort_order, id");
$marquee      = db_all("SELECT * FROM marquee_items ORDER BY sort_order, id");
$cats         = db_all("SELECT * FROM categories ORDER BY sort_order, id");
$features     = db_all("SELECT * FROM features ORDER BY sort_order, id");
$items        = db_all("SELECT m.*, c.slug, c.name AS cat_name FROM menu_items m JOIN categories c ON c.id = m.category_id WHERE m.is_active = 1 ORDER BY m.sort_order, m.id");
$gallery      = db_all("SELECT * FROM gallery ORDER BY sort_order, id");
$history      = db_all("SELECT * FROM history ORDER BY sort_order, id");
$chefs        = db_all("SELECT * FROM chefs ORDER BY sort_order, id");
$hours        = db_all("SELECT * FROM opening_hours ORDER BY sort_order, id");
$testimonials = db_all("SELECT * FROM testimonials ORDER BY sort_order, id");
$posts        = db_all("SELECT * FROM blog_posts ORDER BY sort_order, id");
$guests       = db_all("SELECT label FROM form_options WHERE field='guests' ORDER BY sort_order, id");
$times        = db_all("SELECT label FROM form_options WHERE field='time' ORDER BY sort_order, id");
$subjects     = db_all("SELECT label FROM form_options WHERE field='subject' ORDER BY sort_order, id");
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="author" content="<?= e(s('meta_author')) ?>">
      <meta name="description" content="<?= e(s('meta_description')) ?>">
      <title><?= e(s('site_title')) ?></title>
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet"/>
      <!-- Bootstrap 5.3 -->
      <link href="css/bootstrap.min.css" rel="stylesheet"/>
      <!-- AOS Animate on Scroll -->
      <link href="css/aos.css" rel="stylesheet"/>
      <!-- Swiper -->
      <link href="css/swiper-bundle.min.css" rel="stylesheet"/>
      <!-- all min css -->
      <link rel="stylesheet" href="css/all.min.css"/>
      <!-- magnific CSS -->
      <link rel="stylesheet" href="css/magnific-popup.css"/>
      <!-- Style CSS -->
      <link rel="stylesheet" href="css/style.css" />
      <style><?= theme_css() ?></style>
   </head>
   <body>
      <!-- ============================================================
         TOP BAR
         ============================================================ -->
      <div id="topbar">
         <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
               <div class="top-contact d-flex flex-wrap">
                  <span><i class="fas fa-phone-alt"></i><?= e(s('phone')) ?></span>
                  <span><i class="fas fa-envelope"></i><?= e(s('email')) ?></span>
                  <span><i class="fas fa-map-marker-alt"></i><?= e(s('address_short')) ?></span>
               </div>
               <div class="d-flex align-items-center gap-3">
                  <span class="ttag"><i class="fas fa-fire me-1"></i><?= e(s('topbar_tag')) ?></span>
                  <div class="tsoc">
<?php foreach ($socials as $so): if ($so['show_top']): ?>
                     <a href="<?= e($so['url']) ?>"><i class="<?= e($so['icon']) ?>"></i></a>
<?php endif; endforeach; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ============================================================
         NAVBAR
         ============================================================ -->
      <nav class="navbar navbar-expand-lg" id="nav">
         <div class="container">
            <a class="navbar-brand" href="#">
               <div class="blogo">
                  <div class="bico"><i class="fas fa-utensils"></i></div>
                  <div>
                     <div class="bname"><?= e(s('brand_1')) ?><span><?= e(s('brand_2')) ?></span></div>
                     <div class="bsub"><?= e(s('brand_sub')) ?></div>
                  </div>
               </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <i class="fas fa-bars" style="color:var(--primary);font-size:1.35rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navmenu">
               <ul class="navbar-nav mx-auto">
<?php foreach ($nav_links as $i => $l): ?>
                  <li class="nav-item"><a class="nav-link<?= $i === 0 ? ' active' : '' ?>" href="<?= e($l['href']) ?>"><?= e($l['label']) ?></a></li>
<?php endforeach; ?>
               </ul>
               <div class="d-flex align-items-center gap-1">
                  <!-- FIX 1: Search button -->
                  <button id="navSearchBtn" title="Search"><i class="fas fa-search"></i></button>
                  <a href="#menu" class="nav-link nav-cta"><i class="fas fa-shopping-bag me-1"></i><?= e(s('nav_cta')) ?></a>
               </div>
            </div>
         </div>
      </nav>
      <!-- ============================================================
         FIX 1 � SEARCH OVERLAY POPUP
         ============================================================ -->
      <div id="searchOv">
         <button class="sovclose" id="searchClose"><i class="fas fa-times"></i></button>
         <div class="sovbox">
            <h4><?= e(s('search_heading')) ?></h4>
            <div class="sovinput">
               <input type="text" id="searchInput" placeholder="<?= e(s('search_placeholder')) ?>" autocomplete="off"/>
               <button><i class="fas fa-search"></i></button>
            </div>
            <!-- Categories inside search box -->
            <div class="sovcats">
<div class="sovcat active" data-cat="all">
                  <img src="<?= e(asset(s('search_all_image'))) ?>" alt=""/><?= e(s('search_all_name')) ?>
               </div>
<?php foreach ($cats as $c): ?>
               <div class="sovcat" data-cat="<?= e($c['slug']) ?>">
                  <img src="<?= e(asset($c['search_image'])) ?>" alt=""/><?= e($c['name']) ?>
               </div>
<?php endforeach; ?>
            </div>
            <div class="sovtrend">
               <p><i class="fas fa-fire me-1" style="color:var(--secondary);"></i><?= e(s('trending_title')) ?></p>
<?php foreach ($trending as $t): ?>
               <span class="ttag"><?= e($t['text']) ?></span>
<?php endforeach; ?>
            </div>
         </div>
      </div>
      <!-- ============================================================
         HERO
         ============================================================ -->
      <section id="hero">
         <div class="hs hs1"></div>
         <div class="hs hs2"></div>
         <div class="hbgtxt"><?= e(s('hero_bg_text')) ?></div>
         <div class="container">
            <div class="row align-items-center g-5" style="min-height:88vh;">
               <div class="col-lg-6">
                  <div class="hbadge">
                     <div class="hbi"><i class="fas fa-star"></i></div>
                     <span><?= e(s('hero_badge')) ?></span>
                  </div>
                  <h1 class="htitle"><?= e(s('hero_t1')) ?> <span class="hl"><?= e(s('hero_hl')) ?></span><br/><?= e(s('hero_t2')) ?></h1>
                  <p class="hdesc"><?= e(s('hero_desc')) ?></p>
                  <div class="d-flex flex-wrap gap-3 mb-2">
                     <a href="#menu" class="btn-red"><i class="fas fa-utensils"></i><?= e(s('hero_btn')) ?></a>
                     <!-- FIX 2: Magnific popup video trigger -->
					 <a href="<?= e(s('hero_video')) ?>" class="magnific_popup btn-play popup-youtube">
						<div class="pico"><i class="fas fa-play"></i></div>
						<span><?= e(s('hero_video_text')) ?></span>
					 </a>
                  </div>
                  <div class="hstats d-flex gap-3 flex-wrap mt-4">
<?php foreach ($stats as $i => $st): if ($i > 0): ?>
                     <div class="sdiv"></div>
<?php endif; ?>
                     <div class="hstat"><span class="snum"><?= e($st['number']) ?><em><?= e($st['suffix']) ?></em></span><small><?= e($st['label']) ?></small></div>
<?php endforeach; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div style="position:relative;text-align:center;">
                     <div class="hcircle">
                        <img src="<?= e(asset(s('hero_image'))) ?>" alt="Burger"/>
                     </div>
                     <div class="fcard fc1">
                        <div class="fcoi r"><i class="fas fa-fire"></i></div>
                        <div><span class="fcnum"><?= e(s('hero_c1_t')) ?></span><span class="fcsm"><?= e(s('hero_c1_s')) ?></span></div>
                     </div>
                     <div class="fcard fc2">
                        <div class="fcoi y"><i class="fas fa-star"></i></div>
                        <div><span class="fcnum"><?= e(s('hero_c2_t')) ?></span><span class="fcsm"><?= e(s('hero_c2_s')) ?></span></div>
                     </div>
                     <div class="fcard fc3">
                        <div class="fcoi g"><i class="fas fa-clock"></i></div>
                        <div><span class="fcnum"><?= e(s('hero_c3_t')) ?></span><span class="fcsm"><?= e(s('hero_c3_s')) ?></span></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- MARQUEE -->
      <div class="mqsec">
         <div class="mqtrack">
<?php for ($r = 0; $r < 2; $r++) foreach ($marquee as $m): ?>
            <div class="mqitem"><i class="fas fa-circle"></i><?= e($m['text']) ?></div>
<?php endforeach; ?>
         </div>
      </div>
      <!-- CATEGORY -->
      <section id="category">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('cat_label')) ?></span>
               <h2 class="stitle"><?= e(s('cat_t1')) ?> <span><?= e(s('cat_hl')) ?></span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;"><?= e(s('cat_desc')) ?></p>
            </div>
            <div class="row g-3 justify-content-center">
<div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="0">
                  <div class="catcard active" data-filter="all">
                     <img class="catimg" src="<?= e(asset(s('cat_all_image'))) ?>" alt=""/>
                     <div class="catnm"><?= e(s('cat_all_name')) ?></div>
                     <div class="catct"><?= e(s('cat_all_count')) ?></div>
                  </div>
               </div>
<?php $d = 70; foreach ($cats as $c): if (!$c['show_card']) continue; ?>
               <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="<?= $d ?>">
                  <div class="catcard" data-filter="<?= e($c['slug']) ?>">
                     <img class="catimg" src="<?= e(asset($c['card_image'])) ?>" alt=""/>
                     <div class="catnm"><?= e($c['card_title'] !== '' ? $c['card_title'] : $c['name']) ?></div>
                     <div class="catct"><?= e($c['count_label']) ?></div>
                  </div>
               </div>
<?php $d += 70; endforeach; ?>
            </div>
         </div>
      </section>
      <!-- ABOUT -->
      <section id="about">
         <div class="container">
            <div class="row align-items-center g-5">
               <div class="col-lg-5" data-aos="fade-right">
                  <div class="astack">
                     <div class="aexp"><span class="anum"><?= e(s('about_exp_num')) ?></span><small><?= nl2br(e(s('about_exp_text'))) ?></small></div>
                     <div class="amain"><img src="<?= e(asset(s('about_img1'))) ?>" alt="Restaurant"/></div>
                     <div class="asm"><img src="<?= e(asset(s('about_img2'))) ?>" alt=""/></div>
                  </div>
               </div>
               <div class="col-lg-7" data-aos="fade-left">
                  <span class="slbl"><?= e(s('about_label')) ?></span>
                  <h2 class="stitle text-start"><?= e(s('about_t1')) ?><br/><?= e(s('about_t2')) ?> <span><?= e(s('about_hl')) ?></span></h2>
                  <div class="sline lft"></div>
                  <p class="sdesc mb-4"><?= e(s('about_desc')) ?></p>
                  <div class="mb-4">
<?php foreach ($features as $f): ?>
                     <div class="fti">
                        <div class="ftico <?= e($f['color']) ?>"><i class="<?= e($f['icon']) ?>"></i></div>
                        <div>
                           <h6><?= e($f['title']) ?></h6>
                           <p><?= e($f['description']) ?></p>
                        </div>
                     </div>
<?php endforeach; ?>
                  </div>
                  <a href="#menu" class="btn-red"><i class="fas fa-book-open"></i><?= e(s('about_btn')) ?></a>
               </div>
            </div>
         </div>
      </section>
      <!-- ============================================================
         MENU � FIX 3 (filter works) + FIX 4 (plus opens popup)
         ============================================================ -->
      <section id="menu">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('menu_label')) ?></span>
               <h2 class="stitle"><?= e(s('menu_t1')) ?> <span><?= e(s('menu_hl')) ?></span></h2>
               <div class="sline"></div>
            </div>
            <!-- FIX 3 � filter buttons -->
            <div class="text-center mb-4" data-aos="fade-up">
<button class="filtbtn active" data-f="all"><?= e(s('menu_all')) ?></button>
<?php foreach ($cats as $c): ?>
               <button class="filtbtn" data-f="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button>
<?php endforeach; ?>
            </div>
            <div class="row g-4" id="mgrid">
<?php foreach ($items as $i => $m): $delay = ($i % 3) * 80; ?>
               <div class="col-sm-6 col-lg-4 mwrap" data-c="<?= e($m['slug']) ?>" data-aos="fade-up"<?= $delay ? ' data-aos-delay="' . $delay . '"' : '' ?>>
                  <div class="mcard"
                     data-img="<?= e(asset($m['image'])) ?>"
                     data-title="<?= e($m['title']) ?>"
                     data-cat="<?= e($m['cat_name']) ?>"
                     data-price="<?= e($m['price']) ?>" data-old="<?= e($m['old_price']) ?>"
                     data-rating="<?= e($m['rating']) ?>" data-reviews="<?= e($m['reviews']) ?>"
                     data-cal="<?= e($m['calories']) ?>" data-time="<?= e($m['prep_time']) ?>"
                     data-desc="<?= e($m['description']) ?>"
                     data-tags="<?= e($m['tags']) ?>">
                     <div class="mimg">
                        <img src="<?= e(asset($m['image'])) ?>" alt="<?= e($m['title']) ?>"/>
<?php if ($m['badge_text'] !== ''): ?>
                        <div class="mbdg<?= $m['badge_class'] !== '' ? ' ' . e($m['badge_class']) : '' ?>"><?= $m['badge_icon'] ? '<i class="fas fa-star"></i> ' : '' ?><?= e($m['badge_text']) ?></div>
<?php endif; ?>
                        <div class="mhrt"><i class="far fa-heart"></i></div>
                     </div>
                     <div class="mbody">
                        <div class="mcat"><?= e($m['cat_name']) ?></div>
                        <div class="mtit"><?= e($m['title']) ?></div>
                        <div class="mdesc"><?= e($m['short_desc']) ?></div>
                        <div class="mfoot">
                           <div>
                              <div class="mprice"><?= e($m['price']) ?><?php if ($m['old_price'] !== ''): ?> <small><?= e($m['old_price']) ?></small><?php endif; ?></div>
                              <div class="mstars"><i class="fas fa-star"></i> <span style="color:#bbb;font-size:.7rem;">(<?= e($m['reviews']) ?>)</span></div>
                           </div>
                           <button class="madd" title="View Details"><i class="fas fa-plus"></i></button>
                        </div>
                     </div>
                  </div>
               </div>
<?php endforeach; ?>
            </div>
            <!-- end #mgrid -->
            <div class="text-center mt-5"><a href="#" class="btn-red"><i class="fas fa-th-large"></i><?= e(s('menu_btn')) ?></a></div>
         </div>
      </section>
	  
	  
      <!-- ============================================================
         FIX 4 � MENU DETAIL POPUP MODAL
         ============================================================ -->
      <div id="menuPop">
         <div class="mpbox">
            <button class="mpclose" id="mpClose"><i class="fas fa-times"></i></button>
            <div class="mpimg"><img id="mpImg" src="" alt=""/></div>
            <div class="mpbody">
               <div id="mpCat"></div>
               <div id="mpTitle"></div>
               <div id="mpStars"></div>
               <div id="mpDesc"></div>
               <div id="mpPrice"></div>
               <div class="mpmeta" id="mpMeta"></div>
               <div class="mpqty">
                  <button class="mpqbtn" id="mpMinus">-</button>
                  <span class="mpqnum" id="mpQnum">1</span>
                  <button class="mpqbtn" id="mpPlus">+</button>
                  <span style="font-size:.82rem;color:#aaa;margin-left:9px;">portion</span>
               </div>
               <div class="mptags" id="mpTags"></div>
               <button class="mpaddcart" id="mpAddCart"><i class="fas fa-shopping-cart"></i>Add to Cart</button>
            </div>
         </div>
      </div>
      <!-- SPECIAL OFFER -->
      <section id="special">
         <div class="spbg"></div>
         <div class="container" style="position:relative;z-index:2;">
            <div class="row align-items-center g-5">
               <div class="col-lg-6" data-aos="fade-right">
                  <div class="sptag"><i class="fas fa-bolt me-1"></i><?= e(s('sp_tag')) ?></div>
                  <h2 class="sptitle"><?= e(s('sp_t1')) ?><br/><?= e(s('sp_t2')) ?><br/><span><?= e(s('sp_hl')) ?></span> <?= e(s('sp_t3')) ?></h2>
                  <p class="spdesc"><?= e(s('sp_desc')) ?></p>
                  <div class="cdwrap">
                     <div class="cditem"><span class="cdnum" id="cdH">08</span><span class="cdlbl">Hours</span></div>
                     <div class="cditem"><span class="cdnum" id="cdM">45</span><span class="cdlbl">Minutes</span></div>
                     <div class="cditem"><span class="cdnum" id="cdS">30</span><span class="cdlbl">Seconds</span></div>
                  </div>
                  <a href="#menu" class="btn-red"><i class="fas fa-shopping-cart"></i><?= e(s('sp_btn')) ?></a>
               </div>
               <div class="col-lg-6" data-aos="fade-left">
                  <div class="spimgw">
                     <div class="spglow"></div>
                     <div class="sppbdg"><span class="old"><?= e(s('sp_old')) ?></span><span class="np"><?= e(s('sp_new')) ?></span></div>
                     <img src="<?= e(asset(s('sp_image'))) ?>" alt="Special Burger"/>
                  </div>
               </div>
            </div>
         </div>
      </section>
	  
	  
      <!-- ============================================================
         GALLERY � FIX 7 (click opens detail popup)
         ============================================================ -->
      <section id="gallery">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('gal_label')) ?></span>
               <h2 class="stitle"><?= e(s('gal_t1')) ?> <span><?= e(s('gal_hl')) ?></span></h2>
               <div class="sline"></div>
            </div>
            <div class="ggrid" data-aos="fade-up">
<?php foreach ($gallery as $i => $g): ?>
               <div class="gitem"
                  data-gi="<?= $i ?>"
                  data-gimg="<?= e(asset($g['image'])) ?>"
                  data-gtitle="<?= e($g['title']) ?>"
                  data-gdesc="<?= e($g['description']) ?>">
                  <img src="<?= e(asset($g['image'])) ?>" alt="<?= e($g['title']) ?>"/>
                  <div class="gover"><span><i class="fas fa-expand-alt"></i> <?= e($g['title']) ?></span></div>
               </div>
<?php endforeach; ?>
            </div>
         </div>
      </section>
      <!-- FIX 7 � GALLERY POPUP -->
      <div id="galPop">
         <div class="gpbox">
            <button class="gpclose" id="gpClose"><i class="fas fa-times"></i></button>
            <img id="gpImg" src="" alt=""/>
            <div class="gpcap">
               <h5 id="gpTitle"></h5>
               <p id="gpDesc"></p>
            </div>
            <div class="gpnav">
               <button id="gpPrev"><i class="fas fa-chevron-left me-1"></i>Prev</button>
               <button id="gpNext">Next <i class="fas fa-chevron-right ms-1"></i></button>
            </div>
         </div>
      </div>
	  
	  
      <!-- ============================================================
         HISTORY � FIX 8 (alternating left/right text)
         ============================================================ -->
      <section id="history">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('hist_label')) ?></span>
               <h2 class="stitle"><?= e(s('hist_t1')) ?> <span><?= e(s('hist_hl')) ?></span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;"><?= e(s('hist_desc')) ?></p>
            </div>
            <div class="timeline" data-aos="fade-up">
<?php foreach ($history as $h): ?>
               <div class="tli">
                  <div class="tl-left">
                     <div class="tlyear"><?= e($h['year']) ?></div>
                     <h5><?= e($h['title']) ?></h5>
                     <p><?= e($h['description']) ?></p>
                  </div>
                  <div class="tl-center">
                     <div class="tldot"></div>
                  </div>
                  <div class="tl-right">
                     <div class="tlyear"><?= e($h['year']) ?></div>
                     <h5><?= e($h['title']) ?></h5>
                     <p><?= e($h['description']) ?></p>
                  </div>
               </div>
<?php endforeach; ?>
            </div>
         </div>
      </section>
	  
	  
      <!-- CHEFS -->
      <section id="chefs">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('chef_label')) ?></span>
               <h2 class="stitle"><?= e(s('chef_t1')) ?> <span><?= e(s('chef_hl')) ?></span></h2>
               <div class="sline"></div>
            </div>
            <div class="row g-4">
<?php foreach ($chefs as $i => $c): ?>
               <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                  <div class="chcard">
                     <div class="chimg">
                        <img src="<?= e(asset($c['image'])) ?>" alt="<?= e($c['name']) ?>"/>
                        <div class="chsoc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a></div>
                     </div>
                     <div class="chbody">
                        <div class="chnm"><?= e($c['name']) ?></div>
                        <div class="chrole"><?= e($c['role']) ?></div>
                        <div class="chexp"><?= e($c['experience']) ?></div>
                     </div>
                  </div>
               </div>
<?php endforeach; ?>
            </div>
         </div>
      </section>
	  
	  
      <!-- HOURS -->
      <section id="hours">
         <div class="hrsbg"></div>
         <div class="container" style="position:relative;z-index:2;">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl" style="color:#a5d6bc;"><?= e(s('hrs_label')) ?></span>
               <h2 class="stitle" style="color:#fff;"><?= e(s('hrs_t1')) ?> <span style="color:var(--secondary);"><?= e(s('hrs_hl')) ?></span></h2>
               <div class="sline"></div>
            </div>
            <div class="row g-4 align-items-start">
               <div class="col-lg-5" data-aos="fade-right">
                  <div class="hrscard">
<?php foreach ($hours as $h): ?>
                     <div class="hrsrow">
                        <span class="hrsday"><i class="fas fa-calendar-day me-2" style="color:var(--secondary);"></i><?= e($h['day_label']) ?></span>
                        <div class="d-flex align-items-center gap-2">
                           <div class="hdot <?= $h['is_open'] ? 'on' : 'off' ?>"></div>
                           <span class="hrstime"<?= $h['is_open'] ? '' : ' style="color:#ff6b6b;"' ?>><?= e($h['time_label']) ?></span>
                        </div>
                     </div>
<?php endforeach; ?>
                  </div>
               </div>
               <div class="col-lg-3" data-aos="zoom-in">
                  <div class="hrscta">
                     <i class="fas fa-truck-fast fa-2x mb-3" style="color:rgba(255,255,255,.8);"></i>
                     <h4><?= e(s('hrs_cta_t')) ?></h4>
                     <p><?= e(s('hrs_cta_d')) ?></p>
                     <a href="#menu" class="btnw"><?= e(s('hrs_cta_btn')) ?></a>
                  </div>
               </div>
               <div class="col-lg-4" data-aos="fade-left">
                  <div class="hrscard">
                     <h5 style="color:#fff;margin-bottom:18px;font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:700;"><i class="fas fa-map-marker-alt me-2" style="color:var(--secondary);"></i><?= e(s('hrs_find')) ?></h5>
                     <div class="hrsrow"><span class="hrsday"><i class="fas fa-location-dot me-2" style="color:var(--secondary);"></i>Address</span><span class="hrstime" style="font-size:.8rem;"><?= e(s('address_short')) ?></span></div>
                     <div class="hrsrow"><span class="hrsday"><i class="fas fa-phone me-2" style="color:var(--secondary);"></i>Phone</span><span class="hrstime" style="font-size:.8rem;"><?= e(s('phone')) ?></span></div>
                     <div class="hrsrow"><span class="hrsday"><i class="fas fa-envelope me-2" style="color:var(--secondary);"></i>Email</span><span class="hrstime" style="font-size:.8rem;"><?= e(s('email')) ?></span></div>
                  </div>
               </div>
            </div>
         </div>
      </section>
	  
	  
      <!-- TESTIMONIALS -->
      <section id="testimonials">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('tes_label')) ?></span>
               <h2 class="stitle"><?= e(s('tes_t1')) ?> <span><?= e(s('tes_hl')) ?></span></h2>
               <div class="sline"></div>
            </div>
            <div class="swiper tesSwiper" data-aos="fade-up">
               <div class="swiper-wrapper">
<?php foreach ($testimonials as $t): ?>
                  <div class="swiper-slide">
                     <div class="tescard">
                        <div class="tesq">"</div>
                        <div class="tess"><?= str_repeat('<i class="fas fa-star"></i>', max(1, min(5, (int)$t['rating']))) ?></div>
                        <p class="testxt"><?= e($t['message']) ?></p>
                        <div class="tesauth">
                           <img src="<?= e(asset($t['image'])) ?>" alt=""/>
                           <div>
                              <div class="tesnm"><?= e($t['name']) ?></div>
                              <div class="tesrl"><?= e($t['role']) ?></div>
                           </div>
                        </div>
                     </div>
                  </div>
<?php endforeach; ?>
               </div>
               <div class="swiper-pagination mt-4" style="position:static;"></div>
            </div>
         </div>
      </section>
	  
      <!-- RESERVATION FORM -->
      <section id="reservation">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('res_label')) ?></span>
               <h2 class="stitle"><?= e(s('res_t1')) ?> <span><?= e(s('res_hl')) ?></span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;"><?= e(s('res_desc')) ?></p>
            </div>
            <div class="row g-4 align-items-start">
               <div class="col-lg-4" data-aos="fade-right">
                  <div style="background:var(--dark);border-radius:18px;padding:36px;">
                     <h4 style="color:#fff;font-size:1.3rem;margin-bottom:8px;"><?= e(s('res_info_t')) ?></h4>
                     <p style="color:rgba(255,255,255,.55);font-size:.85rem;margin-bottom:26px;"><?= e(s('res_info_d')) ?></p>
                     <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                           <div style="width:46px;height:46px;border-radius:11px;background:rgba(var(--primary-rgb),.2);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.1rem;flex-shrink:0;"><i class="fas fa-clock"></i></div>
                           <div><strong style="display:block;color:#ccc;font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= e(s('res_i1_l')) ?></strong><span style="color:#fff;font-size:.87rem;"><?= e(s('hours_res')) ?></span></div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                           <div style="width:46px;height:46px;border-radius:11px;background:rgba(var(--primary-rgb),.2);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.1rem;flex-shrink:0;"><i class="fas fa-phone-alt"></i></div>
                           <div><strong style="display:block;color:#ccc;font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= e(s('res_i2_l')) ?></strong><span style="color:#fff;font-size:.87rem;"><?= e(s('phone')) ?></span></div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                           <div style="width:46px;height:46px;border-radius:11px;background:rgba(var(--primary-rgb),.2);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.1rem;flex-shrink:0;"><i class="fas fa-users"></i></div>
                           <div><strong style="display:block;color:#ccc;font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= e(s('res_i3_l')) ?></strong><span style="color:#fff;font-size:.87rem;"><?= e(s('res_i3_v')) ?></span></div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                           <div style="width:46px;height:46px;border-radius:11px;background:rgba(var(--primary-rgb),.2);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.1rem;flex-shrink:0;"><i class="fas fa-map-marker-alt"></i></div>
                           <div><strong style="display:block;color:#ccc;font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= e(s('res_i4_l')) ?></strong><span style="color:#fff;font-size:.87rem;"><?= e(s('address_short')) ?></span></div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8" data-aos="fade-left">
                  <div class="fcard">
                     <div class="row g-3">
                        <div class="col-sm-6"><label class="flbl">Full Name *</label><input type="text" class="fctrl" name="name" placeholder="John Doe"/></div>
                        <div class="col-sm-6"><label class="flbl">Phone Number *</label><input type="tel" class="fctrl" name="phone" placeholder="+1 (800) 000-0000"/></div>
                        <div class="col-sm-6"><label class="flbl">Email Address *</label><input type="email" class="fctrl" name="email" placeholder="you@email.com"/></div>
                        <div class="col-sm-6">
                           <label class="flbl">Number of Guests *</label>
                           <select class="fctrl" name="guests">
<?php foreach ($guests as $o): ?>
                              <option><?= e($o['label']) ?></option>
<?php endforeach; ?>
                           </select>
                        </div>
                        <div class="col-sm-6"><label class="flbl">Date *</label><input type="date" class="fctrl" name="date"/></div>
                        <div class="col-sm-6">
                           <label class="flbl">Time *</label>
                           <select class="fctrl" name="time">
<?php foreach ($times as $o): ?>
                              <option><?= e($o['label']) ?></option>
<?php endforeach; ?>
                           </select>
                        </div>
                        <div class="col-12"><label class="flbl">Special Requests</label><textarea class="fctrl" name="message" rows="3" placeholder="Allergies, dietary needs, special occasions..."></textarea></div>
                        <div class="col-12"><button class="btn-red w-100 justify-content-center" id="resBtn"><i class="fas fa-calendar-check"></i><?= e(s('res_btn')) ?></button></div>
                     </div>
                     <div class="sucmsg" id="resOk">
                        <i class="fas fa-check-circle"></i>
                        <p><?= e(s('res_ok')) ?></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
	  
      <!-- BLOG -->
      <section id="blog">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('blog_label')) ?></span>
               <h2 class="stitle"><?= e(s('blog_t1')) ?> <span><?= e(s('blog_hl')) ?></span> <?= e(s('blog_t2')) ?></h2>
               <div class="sline"></div>
            </div>
            <div class="row g-4">
<?php foreach ($posts as $i => $b): $ts = strtotime($b['post_date']); ?>
               <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                  <div class="blcard">
                     <div class="blimg">
                        <img src="<?= e(asset($b['image'])) ?>" alt=""/>
                        <div class="bldatebdg"><span class="bd"><?= date('d', $ts) ?></span><span class="bm"><?= date('M', $ts) ?></span></div>
                     </div>
                     <div class="blbody">
                        <div class="bltag"><?= e($b['tag']) ?></div>
                        <div class="bltit"><a href="<?= e($b['link']) ?>"><?= e($b['title']) ?></a></div>
                        <div class="blmeta"><span><i class="fas fa-user"></i><?= e($b['author']) ?></span><span><i class="fas fa-comment"></i><?= e($b['comments_count']) ?> Comments</span></div>
                        <a href="<?= e($b['link']) ?>" class="blmore">Read More <i class="fas fa-arrow-right"></i></a>
                     </div>
                  </div>
               </div>
<?php endforeach; ?>
            </div>
         </div>
      </section>
	  
      <!-- NEWSLETTER -->
      <section id="newsletter">
         <div class="nlbg"></div>
         <div class="container">
            <div class="nlw text-center" data-aos="zoom-in">
               <span class="slbl" style="color:rgba(255,255,255,.7);"><?= e(s('nl_label')) ?></span>
               <h2 class="mb-3" style="color:#fff;"><?= e(s('nl_t1')) ?> <span style="color:var(--secondary);"><?= e(s('nl_hl')) ?></span></h2>
               <p class="mb-4" style="color:rgba(255,255,255,.78);"><?= e(s('nl_desc')) ?></p>
               <div class="nl-form-wrap">
                  <input class="nlinput" type="email" id="nlEmail" placeholder="<?= e(s('nl_placeholder')) ?>"/>
                  <button class="nlbtn" id="nlBtn"><i class="fas fa-paper-plane me-1"></i><?= e(s('nl_btn')) ?></button>
               </div>
               <p style="color:rgba(255,255,255,.45);font-size:.76rem;margin-top:11px;"><i class="fas fa-lock me-1"></i><?= e(s('nl_note')) ?></p>
            </div>
         </div>
      </section>
	  
      <!-- ============================================================
         FIX 6 � CONTACT FORM
         ============================================================ -->
      <section id="contact-section">
         <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
               <span class="slbl"><?= e(s('ct_label')) ?></span>
               <h2 class="stitle"><?= e(s('ct_t1')) ?> <span><?= e(s('ct_hl')) ?></span></h2>
               <div class="sline"></div>
               <p class="sdesc mx-auto" style="max-width:480px;"><?= e(s('ct_desc')) ?></p>
            </div>
            <div class="row g-4">
               <div class="col-lg-4" data-aos="fade-right">
                  <div class="ctdark">
                     <h4><?= e(s('ct_box_t')) ?></h4>
                     <p class="ctsub"><?= e(s('ct_box_d')) ?></p>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="ctinfo"><strong>Address</strong><span><?= nl2br(e(s('address_full'))) ?></span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-phone-alt"></i></div>
                        <div class="ctinfo"><strong>Phone</strong><span><?= e(s('phone')) ?></span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-envelope"></i></div>
                        <div class="ctinfo"><strong>Email</strong><span><?= e(s('email')) ?></span></div>
                     </div>
                     <div class="ctitem">
                        <div class="cticon"><i class="fas fa-clock"></i></div>
                        <div class="ctinfo"><strong>Working Hours</strong><span><?= e(s('hours_contact')) ?></span></div>
                     </div>
                     <div class="ctsocrow">
<?php foreach ($socials as $so): if ($so['show_contact']): ?>
                        <a href="<?= e($so['url']) ?>"><i class="<?= e($so['icon']) ?>"></i></a>
<?php endif; endforeach; ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8" data-aos="fade-left">
                  <div class="fcard">
                     <div class="row g-3">
                        <div class="col-sm-6"><label class="flbl">Your Name *</label><input type="text" class="fctrl" name="name" placeholder="John Doe"/></div>
                        <div class="col-sm-6"><label class="flbl">Email Address *</label><input type="email" class="fctrl" name="email" placeholder="you@email.com"/></div>
                        <div class="col-sm-6"><label class="flbl">Phone Number</label><input type="tel" class="fctrl" name="phone" placeholder="+1 (800) 000-0000"/></div>
                        <div class="col-sm-6">
                           <label class="flbl">Subject *</label>
                           <select class="fctrl" name="subject">
<?php foreach ($subjects as $o): ?>
                              <option><?= e($o['label']) ?></option>
<?php endforeach; ?>
                           </select>
                        </div>
                        <div class="col-12"><label class="flbl">Message *</label><textarea class="fctrl" name="message" rows="5" placeholder="Write your message here..."></textarea></div>
                        <div class="col-12"><button class="btn-red" id="ctcBtn"><i class="fas fa-paper-plane"></i><?= e(s('ct_btn')) ?></button></div>
                     </div>
                     <div class="sucmsg" id="ctcOk">
                        <i class="fas fa-check-circle"></i>
                        <p><?= e(s('ct_ok')) ?></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
	  
      <!-- FOOTER -->
      <footer>
         <div class="container">
            <div class="row g-5">
               <div class="col-lg-4">
                  <div class="fnm"><?= e(s('brand_1')) ?><span><?= e(s('brand_2')) ?></span></div>
                  <p class="fdesc"><?= e(s('footer_desc')) ?></p>
                  <div class="fsoc">
<?php foreach ($socials as $so): if ($so['show_footer']): ?>
                     <a href="<?= e($so['url']) ?>"><i class="<?= e($so['icon']) ?>"></i></a>
<?php endif; endforeach; ?>
                  </div>
               </div>
               <div class="col-sm-6 col-lg-2">
                  <div class="ftit"><?= e(s('ft_links_t')) ?></div>
                  <ul class="flinks ps-0">
<?php foreach ($foot_links as $l): ?>
                     <li><a href="<?= e($l['href']) ?>"><i class="fas fa-chevron-right"></i><?= e($l['label']) ?></a></li>
<?php endforeach; ?>
                  </ul>
               </div>
               <div class="col-sm-6 col-lg-2">
                  <div class="ftit"><?= e(s('ft_menu_t')) ?></div>
                  <ul class="flinks ps-0">
<?php foreach ($cats as $c): ?>
                     <li><a href="#menu"><i class="fas fa-chevron-right"></i><?= e($c['card_title'] !== '' ? $c['card_title'] : $c['name']) ?></a></li>
<?php endforeach; ?>
                  </ul>
               </div>
               <div class="col-lg-4">
                  <div class="ftit"><?= e(s('ft_contact_t')) ?></div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-map-marker-alt"></i></div>
                     <div class="fciinfo"><strong>Address</strong><?= e(s('address_footer')) ?></div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-phone-alt"></i></div>
                     <div class="fciinfo"><strong>Phone</strong><?= e(s('phone')) ?></div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-envelope"></i></div>
                     <div class="fciinfo"><strong>Email</strong><?= e(s('email')) ?></div>
                  </div>
                  <div class="fci">
                     <div class="fciico"><i class="fas fa-clock"></i></div>
                     <div class="fciinfo"><strong>Hours</strong><?= e(s('hours_footer')) ?></div>
                  </div>
               </div>
            </div>
         </div>
         <div class="fbot">
            <div class="container">
               <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
<p><?= s('footer_copy') ?></p>
<div><?php foreach ($legal_links as $l): ?><a href="<?= e($l['href']) ?>"><?= e($l['label']) ?></a><?php endforeach; ?></div>
               </div>
            </div>
         </div>
      </footer>
      <!-- Floating cart -->
      <!-- <div class="cartfl"><i class="fas fa-shopping-cart"></i><span>My Cart</span><div class="ccount" id="cartCount">0</div></div> -->
      <!-- Back to top -->
      <button id="btt" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>
    
	<!-- jQuery -->
      <script src="js/jquery-3.7.1.min.js"></script>
      <!-- Bootstrap 5 -->
      <script src="js/bootstrap.bundle.min.js"></script>
      <!-- AOS -->
      <script src="js/aos.js"></script>
      <!-- Swiper -->
      <script src="js/swiper-bundle.min.js"></script>
      <!-- CounterUp -->
      <script src="js/jquery.magnific-popup.min.js"></script>
      <!-- Main js -->
      <script src="js/main.js"></script>
      <script src="js/forms.js"></script>
   </body>
</html>
