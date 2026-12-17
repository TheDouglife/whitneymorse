<?php header('Set-Cookie: cross-site-cookie=name; SameSite=None; Secure'); ?>
<!doctype html>
<html class="no-js" lang="en-US"
	itemscope 
	itemtype="https://schema.org/WebSite" 
	prefix="og: https://ogp.me/ns#" >
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="Content-Security-Policy" content="default-src gap://ready file://* *; img-src * 'self' data: http://* https://*; style-src 'self' http://* https://* 'unsafe-inline'; script-src 'self' http://* https://* 'unsafe-inline' 'unsafe-eval'"/>
<meta name="format-detection" content="telephone=no">
<meta name="msapplication-tap-highlight" content="no">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $pageTitle; ?></title>
<meta name="description" content="<?php echo $pageDescription; ?>">
<meta name="author" content="Whitney Morse and other creators">
<meta name="robots" content="index,follow,noodp,noydir" />
<?php
header('Access-Control-Allow-Origin: *');
?>
<!-- Get that early step -->
<link rel='dns-prefetch' href='//ajax.googleapis.com' />
<link rel='dns-prefetch' href='//www.google.com' />
<link rel="preconnect" href="https://fonts.gstatic.com">
<link rel='dns-prefetch' href='//maxcdn.bootstrapcdn.com' />
<link rel='dns-prefetch' href='//fonts.googleapis.com' />
<link rel='dns-prefetch' href='//stackpath.bootstrapcdn.com' />
<link rel='dns-prefetch' href='//cdnjs.cloudflare.com' />
<link rel='dns-prefetch' href='//s.w.org' />
<link rel="canonical" href="https://whitneymorse.com">
<?php
// If canonical URL is specified, include canonical link element
if($pageCanonical)
{
echo '<link rel="canonical" href="' . $pageCanonical . '">';
}
?>

<!-- siiiinggggggg -->

<script src="https://code.jquery.com/jquery-3.5.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
<script src="./../../assets/js/menu.js" defer></script>
<script src="./../../assets/js/canvas.js" defer></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.19.0/axios.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
<link href="./../../assets/css/style.css" rel="stylesheet">
<link href="./../../assets/css/bootstrap-rfs.css" rel="stylesheet">

<!-- Gallery Needs -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.min.js" integrity="sha256-Y1rRlwTzT5K5hhCBfAFWABD4cU13QGuRN6P5apfWzVs=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/5.3.0/ekko-lightbox.css" integrity="sha256-HAaDW5o2+LelybUhfuk0Zh2Vdk8Y2W2UeKmbaXhalfA=" crossorigin="anonymous" />
<script src="./../../assets/js/<?php echo $page; ?>-gallery.js"></script>
<!-- All that social stuffff -->

<meta property="og:type" content="website" />
<meta property="og:title" content="<?php echo $pageTitle; ?>" />
<meta property="og:description" content="<?php echo $pageDescription; ?>" />
<meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>" />
<meta property="og:site_name" content="Whitney Morse" />
<meta property="og:image" content="/shows/gallery/tell-me-on-a-sunday/tell-me-on-a-sunday.jpg" />
<meta property="og:image:secure_url" content="/shows/gallery/tell-me-on-a-sunday/tell-me-on-a-sunday.jpg" />
<meta name="twitter:card" content="summary" />
<meta name="twitter:site" content="@whitneymorse" />
<meta name="twitter:domain" content="Whitney Morse" />
<meta name="twitter:title" content="<?php echo $pageTitle; ?>" />
<meta name="twitter:description" content="<?php echo $pageDescription; ?>" />
<meta name="twitter:image" content="/shows/gallery/tell-me-on-a-sunday/tell-me-on-a-sunday.jpg" />
<link rel="shortcut icon" type="image/x-icon" sizes="16x16 32x32 48x48 64x64" href="./../../assets/img/favicon.png">

<link rel="apple-touch-icon" href="img/site-icon.png" sizes="180x180">
<link rel="icon" href="./../../assets/img/favicon.png" sizes="32x32" type="image/png">
<link rel="icon" href="./../../assets/img/favicon.png" sizes="16x16" type="image/png">
<link rel="mask-icon" href="./../../assets/img/favicon.png" color="#563d7c">
<link rel="icon" href="./../../assets/img/favicon.png">
<meta name="theme-color" content="#283652">

<!-- Google Trackin' Crap -->


</head>
<body class="d-flex flex-column h-100 m-0">
<canvas id="particle-canvas"></canvas>
<div class="loader" id="loader"><div class="loader-inner">
		<div class="loader-line-wrap">
			<div class="loader-line"></div>
		</div>
		<div class="loader-line-wrap">
			<div class="loader-line"></div>
		</div>
		<div class="loader-line-wrap">
			<div class="loader-line"></div>
		</div>
		<div class="loader-line-wrap">
			<div class="loader-line"></div>
		</div>
		<div class="loader-line-wrap">
			<div class="loader-line"></div>
		</div>
	</div></div>
  <!-- Send me on my wayyyyyy -->
<header>
  <div id="myNav" class="menu-overlay" vocab="http://schema.org/" typeof="SiteNavigationElement">
    <a href="javascript:void(0)" class="closebtn" id="closeNav">&times;</a>
    <div class="container menu-overlay-content">
        <div class="row">
            <div class="col-sm-5 pb-2 ">
              <!-- <img src="/assets/img/whitney-morse-demo-reel.jpg" alt="Whitney Morse Demo Reel" class="img-fluid" id="demo-reel" style="margin-top:0px !important;">
              <img src="/assets/img/whitney-morse-demo-reel-sm.jpg" alt="Whitney Morse Demo Reel" class="img-fluid" id="demo-reel-sm" style="margin-top:0px !important;"> -->
<div class="col-sm-12 mt-lg-4 text-light">
  <h4>🎙 Latest News</h4>
  <div class="pt-3 featured-news pr-lg-4">

      <h4 class="mt-4">Whitney Morse as Mrs. Cratchit in Orlando Shakes' "A CHRISTMAS CAROL"</h4>
<p>Learn more about Whitney Morse as Charity Collector, Mrs. Fezziwig and Mrs. Cratchit in Orlando Shakes' 2026 production of "A CHRISTMAS CAROL"</p>
<p><a href="https://orlandoshakes.org/show/carol26/" target="_new" class="btn btn-sassy">Learn More</a>



        <h4 class="mt-4">Whitney Morse as Diana in The Studio Theatre's "NEXT TO NORMAL"</h4>
<p>Learn more and get your tickets to see Whitney Morse as Diana in The Studio Theatre's upcoming production of "NEXT TO NORMAL"</p>
<p><a href="https://www.thesharonstudio.com/10-next-to-normal.html" target="_new" class="btn btn-sassy">Learn More</a>



      <h4 class="mt-4">Whitney Morse as Claudia McFadden in The Studio Theatre's "SUIT SURRENDER"</h4>
<p>Learn more and get your tickets to see Whitney Morse as Claudia McFadden in The Studio Theatre's upcoming production of "SUIT SURRENDER"</p>
<p><a href="https://www.thesharonstudio.com/10-suite-surrender.html" target="_new" class="btn btn-sassy">Read Article</a>



  <h4>Whitney Morse excited to play Karen Brown in The Studio Theatre's "UNNECESSARY FARCE"</h3>
<p>Read about Whitney Morse as Karen Brown in The Studio Theatre's upcoming production of "UNNECESSARY FARCE"</p>
<p><a href="https://www.thesharonstudio.com/7-summer-unnecessaryfarce.html" target="_new" class="btn btn-sassy">Read Article</a>

      <h4>Whitney Morse cast in The Studio Theatre's "IN THE NEXT ROOM, OR THE VIBRATOR PLAY"</h3>
<p>Read about Whitney Morse as Sabrina Daldry in The Studio Theatre's upcoming production of "IN THE NEXT ROOM, OR THE VIBRATOR PLAY"</p>
<p><a href="https://www.thesharonstudio.com/7-inthenextroom.html" target="_new" class="btn btn-sassy">Read Article</a>


<!-- <h4 class="mt-4">MTI Shows Features "Reimagining Disney Classics: Beauty and the Beast"</h3>
<p>Read about the latest Disney Classics reimagined featuring The Garden Theatre which Whitney was cast in!</p>
<p><a href="https://www.mtishows.com/reimagining-disney-classics-beauty-and-the-beast-2" target="_new" class="btn btn-sassy">Read Article</a>
-->
</div>
  <a href="https://www.instagram.com/whitneyalicemorse/?hl=en" target="_new" title="Follow Whitney on Instagram">@whitneyalicemorse <i class="fab fa-instagram my-4"></i></a>
  </div>
            </div>
            <div class="col-sm-1 ml-4 vl"></div>
            <div class="col-sm-6 nav-links order-sm-1">
              <a href="./../../index.php" title="Whitney Morse Homepage">home</a>
              <a href="./../../about.php" title="Who is Whitney Morse">bio</a>
              <a href="./../../production-photos.php" title="Whitney Morse Production Photos">production photos</a>
              <a href="./../../resume.php" title="Whitney Morse Resume">resume</a>
              <a href="./../../videos.php" title="Whitney Morse Videos">videos</a>
              <a href="./../../on-camera.php" title="Whitney Morse On Camera">on camera</a>
              <a href="./../../reviews.php" title="Whitney Morse Reviews">reviews</a>
              <a href="./../../book-whitney.php" title="Book Whitney Morse">book</a>
              <a href="./../../news.php" title="Whitney Morse News">news</a>
    </div>
  </div>
</div>
  </div>
  <div class="container-fluid">
    <div class="float-lg-right mr-1 mt-1"><a class="wm-menu" id="openNav" data-toggle="tooltip" data-placement="right" title="menu">
        <div id="wm-nav"><i class="fas fa-bars fa-2x text-light"></i>
        </div></a>
  </div></div>
</header>
<div class="d-flex w-100 h-100 p-0 mx-auto flex-column" style="display:none;" id="main-wrapper">

  <!-- Dont forget to like and subscribe and give me your first-born child -->

  <div class="follow-whitney text-right">
      <span>Follow<br/>Me</span>
      <ul class="list-unstyled mt-2">
        <li><a href="https://www.instagram.com/whitneyalicemorse/?hl=en" target="_new" title="Follow Whitney on Instagram"><i class="fab fa-instagram fa-2x"></i></a></li>
        <li><a href="https://www.facebook.com/WhitneyMorseActor/"  target="_new" title="Follow Whitney on Facebook"><i class="fab fa-facebook fa-2x"></i></a></li>
        <li><a href="../book-whitney.php" title="Contact Whitney Morse" target="_new" ><i class="fas fa-at fa-2x"></i></a></li>
      </ul>
  </div>
