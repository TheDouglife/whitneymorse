<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Deborah';
  $pageDescription = 'View the production photos from Deborah at The Studio Tierra Del Sol featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/deborah';
  $page = "deborah" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Deborah</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Deborah</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Female 1<br/>Theatre: The Theatre Tierra Del Sol</h5>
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
                        <th data-label="Character" scope="row">Deborah</th>
                        <td data-label="Actor">Roberta Emerson</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Hannah</th>
                        <td data-label="Actor">Clare Lopez</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Female 1</th>
                        <td data-label="Actor">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Male 1</th>
                        <td data-label="Actor">Alejandro Guevárez</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Male 2</th>
                        <td data-label="Actor">Damany O. Riley</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Male 3</th>
                        <td data-label="Actor">Ralph Prentice Daniel</td>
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
                      <th data-label="Title" scope="row">Production Manager</th>
                      <td data-label="Name">Danielle Paccione</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Assistant Production Manager</th>
                      <td data-label="Name">Layna Hoopfer</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Company Manager & Video Producer</th>
                      <td data-label="Name">Ryan Loeckel</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Literary Manager</th>
                      <td data-label="Name">Rachel Whittington</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Audio Engineer</th>
                      <td data-label="Name">Luke Bezio</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Set Designer</th>
                      <td data-label="Name">Kenneth Constant</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Designer</th>
                      <td data-label="Name">Lindsey Young</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Director</th>
                      <td data-label="Name">Dave Krupla</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Sound Designer</th>
                      <td data-label="Name">Nick Erickson</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Technical Director</th>
                      <td data-label="Name">Clayton Becker</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Stage Manager</th>
                      <td data-label="Name">Grace Zottig</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Playwright</th>
                      <td data-label="Name">Elizabeth A. M. Keel</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Assistant Stage Manager</th>
                      <td data-label="Name">Stephanie Horn</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Video Assistant</th>
                      <td data-label="Name">David Bost</td>
                    </tr>
                  </tbody>
                </table></div>
              </div>
            </div>
          </div>
        </div>
          <div class="col-sm-12 px-0 mx-0 mx-auto text-center">
          <video width="60%" height="600" controls>
  <source src="https://whitneymorse.s3.us-east-2.amazonaws.com/Deborah.mp4" type="video/mp4">
Your browser does not support the video tag.
</video>
          </div>
  </main>

<!-- Roll Credits -->
<?php include '../footer.php';?>