<?php
  // Define variables for SEO
  $pageTitle = 'Book Whitney Morse';
  $pageDescription = 'Wondering if Whitney is the right choice for your next show, event, or private lessons? There’s only one way to find out!';
  $pageCanonical = 'https://whitneymorse.com/book';
  $page = "book" ;
  // Include header file
  include('header.php');
  ?>
<!-- Curtains Up!-->

  <main role="main" class="home-main flex-shrink-0" style="z-index:1;">
    <div class="container-fluid px-5 pb-5" id="bg-book">
      <div class="row split-header pt-2 pl-lg-0 pl-md-5"><div class="col-sm-2 px-0"><h1 id="dark-inner-heading">BOOK</h1></div>
      <div class="col-sm-9 my-lg-5 h-100"><h6>Wondering if Whitney is the right choice for your next show, event, or private lessons? There’s only one way to find out!</h6></div></div>
      <div class="col-sm-8 mx-auto">
        <form>
          <div class="form-group">
            <label></label> 
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                  <i class="fas fa-user"></i>
                </div>
              </div> 
              <input id="name" name="name" placeholder="Full Name" type="text" required="required" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label></label> 
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                  <i class="far fa-envelope"></i>
                </div>
              </div> 
              <input id="email" name="email" placeholder="Email Address" type="text" required="required" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label></label> 
            <div>
              <select id="opportunity" name="opportunity" aria-describedby="opportunityHelpBlock" required="required" class="custom-select">
                <option value="acting">Acting</option>
                <option value="singing">Singing</option>
                <option value="teaching">Teaching</option>
              </select> 
              <span id="opportunityHelpBlock" class="form-text text-light">Please choose the related opportunity.</span>
            </div>
          </div>
          <div class="form-group">
            <label></label> 
            <textarea id="details" name="details" cols="40" rows="3" aria-describedby="detailsHelpBlock" class="form-control"></textarea> 
            <span id="detailsHelpBlock" class="form-text text-light">Please enter any helpful details.</span>
          </div> 
          <div class="form-group">
            <button name="submit" type="submit" class="btn btn-fancy">Send Inquiry</button>
          </div>
        </form>

</div>
    </div>
  </main>

<!-- Roll Credits -->
<?php include 'footer.php';?>