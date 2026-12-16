<?php
  // Define variables for SEO
  $pageTitle = 'Whitney Morse Outside Mullingar';
  $pageDescription = 'View the production photos from Outside Mullingar at The Mad Cow Theatre featuring Whitney Morse';
  $pageCanonical = 'https://whitneymorse.com/shows/outside-mullingar';
  $page = "outside-mullingar" ;
  // Include header file
  include('../header.php');
  ?>
<!-- Curtains Up!-->

<main role="main" class="home-main flex-shrink-0">
  <div class="container-fluid px-5 py-5" id="bg-experience">
    <h1 id="dark-inner-heading">Outside Mullingar</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent text-dark">
            <li class="breadcrumb-item"><a href="../production-photos.php">Shows</a></li>
            <li class="breadcrumb-item active" aria-current="page">Outside Mullingar</li>
          </ol>
        </nav>
        <div class="show-details">
          <h5>Character: Rosemary<br/>Theatre: Mad Cow Theatre</h5>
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
                        <th data-label="Character" scope="row">Anthony Reilly</th>
                        <td data-label="Actor">Patrick Brezyan</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Rosemary Muldoon</th>
                        <td data-label="Actor">Whitney Morse</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Tony Reilly</th>
                        <td data-label="Actor">Joe Reed</td>
                      </tr>
                      <tr>
                        <th data-label="Character" scope="row">Aoife Muldoon</th>
                        <td data-label="Actor">Karel K. Wright</td>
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
                      <th data-label="Title" scope="row">Director</th>
                      <td data-label="Name">Bobbie Bell</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Scenic Designer</th>
                      <td data-label="Name">Cliff Price</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Stage Manager</th>
                      <td data-label="Name">Cori Menzies</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Lighting Designer</th>
                      <td data-label="Name">Eric Craft</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Properties Master</th>
                      <td data-label="Name">Lisa Buck</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Costume Design</th>
                      <td data-label="Name">Alison Reid</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Dialect Coach</th>
                      <td data-label="Name">Eric Zivot</td>
                    </tr>
                    <tr>
                      <th data-label="Title" scope="row">Sound Design</th>
                      <td data-label="Name">Gabriella Petro</td>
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