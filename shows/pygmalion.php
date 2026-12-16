<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Pygmalion';
  $pageDescription = 'View the production photos from Pygmalion featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/pygmalion';
  $page = "pygmalion" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Pygmalion</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pygmalion</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Eliza Doolitte<br/>Theatre: The Theatre Tierra Del Sol</h5>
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
                        <th data-label="Character" scope="row">Eliza Doolittle</th>
                        <td data-label="Actor">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Henry Higgins</th>
                        <td data-label="Actor">Trevin Cooper</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Colonel Pickering</th>
                        <td data-label="Actor">Joe Llorens</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Alfred Doolittle / Sarcastic Bystander</th>
                        <td data-label="Actor">Bobbie Bell</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Mrs. Higgins</th>
                        <td data-label="Actor">Heather Currie</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Freddy Eynsford Hill</th>
                        <td data-label="Actor">Nathaniel Niemi</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Clara Eynsford Hill</th>
                        <td data-label="Actor">Rachel Whittington</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Mrs. Eynsford Hill / Mrs. Pierce</th>
                        <td data-label="Actor">Alyson Johnson</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Parlor Maid / Bystander</th>
                        <td data-label="Actor">Monica Titus</td>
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
                      <td data-label="Name">Grace Zottig</td>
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
                      <th data-label="Title" scope="row">Company Manager</th>
                      <td data-label="Name">Ryan Loeckel</td>
                    </tr>
                  </tbody>
                </table></div>
              </div>
            </div>
          </div>
        </div>
          <div class="col-sm-12 px-0 mx-0 mx-auto"><iframe width="100%" height="700" src="https://www.youtube.com/embed/3hogzOBx8KU" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
  </main>

<!-- Roll Credits -->
<?php include '../footer.php';?>