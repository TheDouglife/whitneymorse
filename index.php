<?php
  // Define variables for SEO
  $pageTitle = 'Welcome to the Home of Whitney Morse';
  $pageDescription = 'Enter Center Stage, and Discover the World of Whitney Morse, Actor, Singer, Teacher and most importantly, thespian.';
  $pageCanonical = 'https://whitneymorse.com';
  $page = "home" ;
  // Include header file
  include('header.php');
  ?>
<!-- Curtains Up!-->

  <main role="main" class="home-main vh-100">
    <div class="container-fluid px-0">
        <div id="carouselExampleControls" class="carousel vert slide" data-interval="32000" data-ride="carousel">
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active" id="bg-main">
                        <div class="container-fluid p-0 vh-100">
                    <div class="row ml-lg-5 flex-column-reverse flex-sm-row align-items-center">
                    <div class="col-lg-6 pl-md-5 slidebox-text align-self-center pl-lg-5 pt-4">
                    <div class="animation-box"><lottie-player src="https://assets6.lottiefiles.com/packages/lf20_ZyJ4IF.json"  background="transparent"  speed="1"  style="width: 60%; height: 60%; float: right; position: fixed; z-index: -1; margin-top: -40px;"  loop autoplay ></lottie-player></div><h1 id="bg-main-title">Whitney<br>Morse</h1><p class="mt-4">Actor, Singer, Teacher, above all Thespian, Whitney Morse is a true presence in the Theatre community, known for captivating audiences through many different characters and styles, discover the world of Whitney Morse, who’s story has only just begun...</p><p class="mt-4"><a href="/about.php" title="Learn About Whitney Morse" class="btn btn-fancy">Learn More <i class="fas fa-caret-square-right"></i></a></p>
                    <div class="alert alert-transparent border-primary p-1" role="alert">
</div></div>
                    <div class="col-lg-6 home-1"></div>
                    </div>
                    </div>
                </div>
                <div class="carousel-item" id="bg-actor">
                        <div class="container-fluid p-0 vh-100">
                    <div class="row flex-sm-row align-items-center">
                      <div class="col-lg-6 home-2"></div>
                      <div class="col-lg-6 slidebox-text align-self-center pl-5 pt-4"><div class="animation-box"><lottie-player src="https://assets6.lottiefiles.com/packages/lf20_ZyJ4IF.json"  background="transparent"  speed="1"  style="width: 60%; height: 60%; float: right; position: fixed; z-index: -1; margin-top: -40px;"  loop autoplay ></lottie-player></div><h1 id="bg-actor-title">Stage<br>Actor</h1><p class="mt-4 mr-5">A multi-faceted actor with no signs of limitations and lifetime of experience, Whitney Morse captivates, moves and inspires no matter the role.</p><p class="mt-4"><a href="/about.php" title="Learn About Whitney Morse" class="btn btn-sassy">Learn More <i class="fas fa-caret-square-right"></i></a></p></div>                      
                    </div>
                    </div>
                </div>
                <div class="carousel-item" id="bg-singer">
                        <div class="container-fluid p-0 vh-100">
                    <div class="row flex-column-reverse flex-sm-row align-items-center">
                      <div class="col-lg-6 slidebox-text align-self-center pl-lg-5 pt-5"><div class="animation-box"><lottie-player src="https://assets6.lottiefiles.com/packages/lf20_ZyJ4IF.json"  background="transparent"  speed="1"  style="width: 60%; height: 60%; float: right; position: fixed; z-index: -1; margin-top: -40px;"  loop autoplay ></lottie-player></div><h1 id="bg-main-title">Teacher<br>&amp; Coach</h1><p class="mt-4">Classically trained and continually improving, Whitney Morse and her powerful voice can bring any audience waves of emotion regardless of scene.</p><p class="mt-4"><a href="/about.php" title="Learn About Whitney Morse" class="btn btn-fancy">Learn More <i class="fas fa-caret-square-right"></i></a></p></div>
                      <div class="col-lg-6 home-3"></div>                      
                    </div>
                    </div>
                </div>
            </div>
            <div class="align-bottom">
              <div class="mobile-controls">
            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a></div></div>
        </div>
    </div>
  </main>
  

  <?php include 'footer.php';?>