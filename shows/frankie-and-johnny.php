<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Frankie and Johnny';
  $pageDescription = 'View the production photos from Frankie and Johnny at The Studio Tierra Del Sol featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/frankie-and-johnny';
  $page = "frankie-and-johnny" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Frankie and Johnny</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Frankie and Johnny</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Frankie<br/>Theatre: The Theatre Tierra Del Sol</h5>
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
                        <th data-label="Frankie" scope="row">Frankie</th>
                        <td data-label="Whitney Morse">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Johnny" scope="row">Johnny</th>
                        <td data-label="Trevin Cooper">Trevin Cooper</td>
                      </tr>
                      <tr>
                        <th data-label="US Frankie" scope="row">US Frankie</th>
                        <td data-label="Sarah Lockard">Craig Allen</td>
                      </tr>
                      <tr>
                        <th data-label="US Johnny" scope="row">US Johnny</th>
                        <td data-label="Timmy Walczak">Timmy Walczak</td>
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
                      <th data-label="Title" scope="row">Artistic Director</th>
                      <td data-label="Name">Whitney Morse</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Producer</th>
                      <td data-label="Name">Jason Goedken</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Director & Sound Designer</th>
                      <td data-label="Name">Bobbie Bell</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Set Designer</th>
                      <td data-label="Name">Kenneth Constant</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Designer</th>
                      <td data-label="Name">Weston Corey</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Costume Designer</th>
                      <td data-label="Name">Meghan Kennedy</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Scenic Artist</th>
                      <td data-label="Name">Virginia McKinney</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Technical Director</th>
                      <td data-label="Name">Preston Speaker</td>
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
