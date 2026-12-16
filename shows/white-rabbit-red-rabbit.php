<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse White Rabbit Red Rabbit';
  $pageDescription = 'View the production photos from White Rabbit Red Rabbit featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/white-rabbit-red-rabbit';
  $page = "white-rabbit-red-rabbit" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">White Rabbit Red Rabbit</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">White Rabbit Red Rabbit</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Woman 1<br/>Theatre: The Theatre Tierra Del Sol</h5>
          <p>
            <button class="btn btn-fancy" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
              Production Credits
            </button>
          </p>
          <div class="collapse" id="collapseExample">
            <div class="bg-transparent border p-4 pb-0">
              <div class="row">
                <div class="col-sm-6 table-responsive">
                  <table class="table text-light table-sm">
                    <thead>
                      <tr>
                        <th data-label="Character" scope="col">Character</th>
                        <th data-label="Actor" scope="col">Actor</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th data-label="Woman 1" scope="row"> </th>
                        <td data-label="Whitney Morse">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Woman 2" scope="row"> </th>
                        <td data-label="Lon Ward Abrams">Lon Ward Abrams</td>
                      </tr>
                      <tr>
                        <th data-label="Man 1" scope="row"> </th>
                        <td data-label="Meghan Moroney">Meghan Moroney</td>
                      </tr>
                      <tr>
                        <th data-label="Man 2" scope="row"> </th>
                        <td data-label="Lauren Culver">Lauren Culver</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="col-sm-6 table-responsive"></div>
              </div>
            </div>
          </div>
        </div>
      <div class="row pt-3 mt-5 whitney-shows">

      </div>
  </main>


<!-- Roll Credits -->
<?php include '../footer.php';?>