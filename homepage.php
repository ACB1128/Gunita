  <!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Gunita</title>
      <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="main_css/homepage.css">
  </head>
  <body>
     <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="whole-nav container-fluid d-flex justify-content-between align-items-center">

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand d-none d-lg-block mx-auto" href="homepage.php">
                <img src="image/gunitalogo.png" alt="Logo" style="height: 80px;">
            </a>
            <a class="navbar-brand d-lg-none mx-auto" href="homepage.php">
                <img src="image/gunitalogo.png" alt="Logo" style="height: 70px;">
            </a>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                <ul class="navbar-nav d-flex flex-lg-row align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="Collections.html">Collections</a></li>
                    <li class="nav-item"><a class="nav-link" href="aboutus.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="varieties.php">Varieties</a></li>
                    <li class="nav-item"><a class="nav-link" href="cart.php"><img src="image/navbar/cart.png" width="28"
                                height="28" alt=""></a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php"><img src="image/navbar/user.png" width="28"
                                height="28" alt=""></a></li>
                </ul>
            </div>

        </div>
    </nav>

        <header>
          <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" id="firstpiccar" src="image/homepage/homepage_carousel1.png" alt="First slide">
      <div class="carousel-caption d-none d-md-block">
    <h5 class="homepagecartxt">Hold a memory</h5>
    <h5 class="homepagecartxt">Take home Gunita</h5>
    <a href="varieties.php" class="btn btn-warning mt-3">SHOP NOW</a>
  </div>
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="image/homepage/homepage_carousel2.png" alt="Second slide">
      <div class="carousel-caption d-none d-md-block">
    <h5 class="homepagecartxt">Treasure your travels</h5>
    <h5 class="homepagecartxt">With Gunita</h5>
    <a href="varieties.php" class="btn btn-warning mt-3">SHOP NOW</a>
  </div>        
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="image/homepage/homepage_carousel1.png" alt="Third slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
        </header>
        <div class="web-info-header-container d-none d-md-block">
          <div class="container-fluid pr29">
            <div class="col-12">
              <p>gunitaph@gmail.com</p>
            </div>
          </div>
        </div>
        <div class="our">
          <p class="text-center our-title">OUR SOUVENIRS</p>
          <br>
        <div class="container">
            <div class="row">
                <div class="col-4 col-lg-4 col-sm-12" id="prods">
                  <div class="allprod">
                    <a href="varieties.php">
                        <img src="image/Home_and_Kitchen_Items/acaciasquareplate.webp" alt="" class="img-fluid">
                        
                    </a>
                    <div class="product-info">
                        <p class="product-name">Home & Kitchen Items</p>
                        </div>
                    <button type="button" class="btn btn-warning mt-3" onclick="window.location.href='varieties.php?scroll=homeandkitchen'">SHOP NOW</button>
                    </div>
                </div>

                <div class="col-4 col-lg-4 col-sm-12" id="prods">
                  <div class="allprod">
                    <a href="varieties.php">
                        <img src="image/Filipino_Handicrafts/products_minijeepgreen.webp" alt="" class="img-fluid">
                        
                    </a>
                    <div class="product-info">
                        <p class="product-name">Filipino Handicrafts</p>
                        </div>
                    <button type="button" class="btn btn-warning mt-3" onclick="window.location.href='varieties.php?scroll=filipinohandicrafts'">SHOP NOW</button>
                    </div>
                </div>

                <div class="col-4 col-lg-4 col-sm-12" id="prods">
                  <div class="allprod">
                    <a href="varieties.php">
                    <img src="image/Local_Gifts_and_Snacks/products_burihandbag.webp" alt="" class="img-fluid">
                    </a>
                    <div class="product-info">
                        <p class="product-name">Local Gifts & Snacks</p>
                    </div>
                    <button type="button" class="btn btn-warning mt-3" onclick="window.location.href='varieties.php?scroll=localgiftsandsnacks'">SHOP NOW</button>
                    
                </div>
            </div>
</div>
  </div>
</div>
         

<div class="values">
  <p class="text-center values-title">OUR CORE VALUES</p>
  <br><br><br>
  <div class="container-fluid">
    <div class="row all-values">
      
      <div class="col-lg-4 col-md-6 col-sm-12" id="core">
        <div class="allcore">
          <div class="core-pic">
            <img src="image/homepage/heritage.png" alt="" class="img-fluid">
          </div>                  
          <div class="product-info">
            <p class="core-name text-center">HERITAGE</p>
            <p class="core-desc">We honor Filipino culture and traditions by creating souvenirs that celebrate our nation’s history, artistry, and identity. 
              Each piece reflects the richness of our roots and the timeless beauty of the Philippines.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-12" id="core">
        <div class="allcore">
          <div class="core-pic">
            <img src="image/homepage/craftsmanship.png" alt="" class="img-fluid">
          </div>
          <div class="product-info">
            <p class="core-name text-center">CRAFTSMANSHIP</p>
            <p class="core-desc">Every souvenir is carefully designed and crafted with attention to detail. 
              From hand-carved wood to handwoven textiles, our products embody the skill and dedication of Filipino artisans, ensuring authenticity in every creation.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-12" id="core">
        <div class="allcore">
          <div class="core-pic">
            <img src="image/homepage/authenticity.png" alt="" class="img-fluid">
          </div>                  
          <div class="product-info">
            <p class="core-name text-center">AUTHENTICITY</p>
            <p class="core-desc">We take pride in offering products that stay true to Filipino culture and values. 
              Each item tells a genuine story—one that connects you to the spirit of the Philippines and preserves the legacy of our people.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>



</div>
</div>
<div class="learn-more">
        <div class="container-fluid ">
            <div class="row learn-row">
            <div class="col-12 col-lg-12 col-sm-12" id="learn">
                                  
                        <p class="learn-desc">“Gunita celebrates the soul of the Philippines through handcrafted souvenirs that capture heritage, artistry, and authenticity. 
                          Each piece is thoughtfully designed to preserve tradition while offering a touch of modern elegance—making every item a meaningful reminder of our culture. 
                          By valuing true craftsmanship and fair pricing, we ensure that Filipino artistry remains accessible to all, where memory meets authenticity.”
                
            </div>
            <div class="btn-learn">
            <button type="button" class="learn-btn" data-toggle="modal" data-target="#exampleModalCenter">
          Learn More
        </button>
        </div>
</div>
</div>
</div>
        <button type="button" class="floating-cart d-none d-md-block" data-toggle="modal" data-target="#exampleModalCenter">
        <img src="image/sun.png" alt="" class="img-fluid">
        </button>
        

        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"  aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Contact Us</h5>
                <button type="button" class="close" data-dismiss="modal">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                  <form>
                    <div class="form-group">
                      <label for="Name">Name</label>
                      <input type="text" class="form-control" id="Name"  placeholder="Enter Name">
                    </div>
                    <div class="form-group">
                      <label for="ContactNo" >Contact Number</label>
                      <input type="number" class="form-control" id="ContactNo" placeholder="Enter Contact Number">
                    </div>
                    <div class="form-group">
                      <label for="Email">Email Address</label>
                      <input type="email" class="form-control" id="Email" placeholder="Enter Email">
                    </div>
    
                    <div class="form-group">
                      <label for="datepicker" >Date:</label>
                       <input type="text" class="form-control" id="datepicker" placeholder="Enter Date Today">
    
                    </div>
                    <div class="form-group">
                      <label for="w3review">Message</label><br>
                      <textarea id="w3review" name="w3review" rows="4" cols="50"></textarea>
                    </div>
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="Check">
                      <label class="form-check-label" for="Check">Check me out</label>
                    </div>
                    <div class="modal-footer">
                      <button type="submit"  class="btn btn-primary">Submit</button>
                    </div>
                    
                  </form>
                </div>
                
              </div>
            </div>
          </div>

          <footer class="page-footer">
            <div class="containerfooter">
                <div class="row">
                    <div class="col-lg-4 col-md-12" id="footerlinks">
                    <h6><a href="#" class="white">Home & Kitchen Items</a></h6>
                  <h6><a href="#" class="white">Filipino Handicrafts</a></h6>
                  <h6><a href="#" class="white">Local Gifts & Snacks</a></h6>
              </div>

                     
          
                      
                    <div class="col-lg-4 col-md-12 footermiddle">
                        <h6>Be the first to know about new releases on Filipino Jewelry. Don't miss out!</h6>
                        <div class="email-container">
                            <input type="text" name="email" id="email" placeholder="Enter your Email">
                            <img src="image/footer/gmail.png" alt="envelope" class="email-icon">
                        </div>
                    </div>
          
                        
      
                    <div class="col-lg-4 col-md-12 contactus">
                        <h6>CONTACT US</h6>
                        <br>
                        <h6>Cubao Aurora Blvd.</h6>
                        <h6>Quezon City, 1105 Philippines</h6>
                        <div class="socials">
                            <img src="image/footer/facebook.png" alt="Facebook" class="socials-icon">
                            <img src="image/footer/instagram.png" alt="Instagram" class="socials-icon">
                            <img src="image/footer/twitter.png" alt="Twitter" class="socials-icon">
                            <img src="image/footer/tiktok.png" alt="TikTok" class="socials-icon">
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-copyright text-center">© 2025 Copyright: Gunita</div>
          </footer>
      

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
  	    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
	      <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
        <script src="script.js"></script>
       
  </body>
  </html>