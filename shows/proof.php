<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Proof';
  $pageDescription = 'View the production photos from Proof at The Studio Theatre Tierra Del Sol featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/proof';
  $page = "proof" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Proof</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Proof</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Claire<br/>Theatre: The Theatre Tierra Del Sol</h5>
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
                        <th data-label="Catherine" scope="row">Catherine</th>
                        <td data-label="Jill Jones">Jill Jones</td>
                      </tr>
                      <tr>
                        <th data-label="Hal" scope="row">Hal</th>
                        <td data-label="Nicu Brouillette">Nicu Brouillette</td>
                      </tr>
                      <tr>
                        <th data-label="Robert" scope="row">Robert</th>
                        <td data-label="Lon Ward Abrams">Lon Ward Abrams</td>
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
                      <th data-label="Title" scope="row">Director</th>
                      <td data-label="Name">Trevin Cooper</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Set Designer</th>
                      <td data-label="Name">Kenneth Constant</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Costume Designer</th>
                      <td data-label="Name">Seth Stelly</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Director</th>
                      <td data-label="Name">Dan Hopper</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Designer</th>
                      <td data-label="Name">Weston Corey</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Sound Designer</th>
                      <td data-label="Name">Eric Mielke</td>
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

