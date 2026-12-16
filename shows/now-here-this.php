<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Now Here This';
  $pageDescription = 'View the production photos from Now. Here. This. at The Studio Theatre Tierra Del Sol featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/now-here-this';
  $page = "now-here-this" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Now.Here.This.</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Now.Here.This.</li>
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
                        <th data-label="Woman 1" scope="row">Woman 1</th>
                        <td data-label="Whitney Morse">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Woman 2" scope="row">Woman 2</th>
                        <td data-label="Chantelle Cognevich">Chantelle Cognevich</td>
                      </tr>
                      <tr>
                        <th data-label="Man 1" scope="row">Man 1</th>
                        <td data-label="Nick Shoda">Nick Shoda</td>
                      </tr>
                      <tr>
                        <th data-label="Man 2" scope="row">Man 2</th>
                        <td data-label="David Paul Rowan">David Paul Rowan</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="col-sm-6 table-responsive"><table class="table text-light table-sm">
                  <thead>
                    <tr>
                      <th data-label="Title" scope="col">Title</th>
                      <th data-label="Name" scope="col">Name</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th data-label="Title" scope="row">Producer</th>
                      <td data-label="Name">Jason Goedken</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Artistic Director</th>
                      <td data-label="Name">Whitney Morse</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Director</th>
                      <td data-label="Name">Nathaniel Niemi</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Music Director</th>
                      <td data-label="Name">Gary Powell</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Scenic Manager</th>
                      <td data-label="Name">Kenneth Constant</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Designer</th>
                      <td data-label="Name">Lindsey Young</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Asst. Lighting Designer & Male Voiceover</th>
                      <td data-label="Name">Eric Van Tassell</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Sound / AV Designer</th>
                      <td data-label="Name">Nick Erickson</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Production Manager</th>
                      <td data-label="Name">Danielle Paccione</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Technical Director</th>
                      <td data-label="Name">Clayton Becker</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Master Carpenter</th>
                      <td data-label="Name">Preston Speaker</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Company Manager & Female Voiceover</th>
                      <td data-label="Name">Autumn Encarnacion</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Asst. Company Manager</th>
                      <td data-label="Name">Layna Sasser</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">P.A. / Sound OP.</th>
                      <td data-label="Name">Amber Sacks</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">House Manager</th>
                      <td data-label="Name">Grace Petty</td>
                    </tr>
                  </tbody>
                </table></div>
              </div>
            </div>
          </div>
        </div>
      <div class="row pt-3 mt-5 whitney-shows">

      </div>
  </main>

<!-- Roll Credits -->
<?php include '../footer.php';?>
