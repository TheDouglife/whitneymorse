<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Next to Normal';
  $pageDescription = 'View the production photos from Next to Normal at The Studio Theatre Tierra Del SOl featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/next-to-normal';
  $page = "next-to-normal" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Next To Normal</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Next To Normal</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Diana<br/>Theatre: The Theatre Tierra Del Sol</h5>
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
                        <th data-label="Diana" scope="row">Diana</th>
                        <td data-label="Whitney Morse">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Dan" scope="row">Dan</th>
                        <td data-label="Brian Zealand">Brian Zealand</td>
                      </tr>
                      <tr>
                        <th data-label="Henry" scope="row">Henry</th>
                        <td data-label="Josh Kimball">Josh Kimball</td>
                      </tr>
                      <tr>
                        <th data-label="Natalie" scope="row">Natalie</th>
                        <td data-label="Emily Chelsea">Emily Chelsea</td>
                      </tr>
                      <tr>
                        <th data-label="Dr Madden" scope="row">Dr Madden</th>
                        <td data-label="Brett Ricci">Brett Ricci</td>
                      </tr>
                      <tr>
                        <th data-label="Gabe" scope="row">Gabe</th>
                        <td data-label="Tyler Beauregard">Tyler Beauregard</td>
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
                      <td data-label="Name">Aradhana Tiwari</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Set Designer</th>
                      <td data-label="Name">Kenneth Constant</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Musical Director</th>
                      <td data-label="Name">Gary Powell</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Costume Designer</th>
                      <td data-label="Name">Virginia McKinney</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Designer</th>
                      <td data-label="Name">Dan Hopper</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Sound Designer</th>
                      <td data-label="Name">Eric Mielke</td>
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
