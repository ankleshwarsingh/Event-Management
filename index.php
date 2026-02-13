<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Singh Event Planner</title>
    <!-- CSS Link -->
    <link rel="stylesheet" href="index.css" type="text/css">
    <?php
    include 'link.php';
    ?>
    <!-- Owl Carousel2 CDN Start-->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Owl Carousel CDN end -->

</head>

<body>
    <!-- Navbar Start -->
    <?php
    include 'navbar.php';
    ?>
    <!-- Navbar Ends -->
    
    <!-- Carousel Start -->
    <div class="container-fluid p-0">
        

        <div id="carouselExampleDark" class="carousel carousel-dark slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="10000">
                    <img src="image/slider1.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h1 style="color: white;">FREE OF COST EVENT MANAGER</h1>
                        <h3 style="color: white;">We offer some of the most competitive prices in the market that won't break your wallet.</h3>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="2000">
                    <img src="image/slider2.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h1 style="color: white;">MERGING TECHNOLOGY AND EVENTS</h1>
                        <h3 style="color: white;">We provide one-stop solution for all your event-related needs.</h3>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="image/slider3.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h1 style="color: white;">MERGING TECHNOLOGY AND EVENTS</h1>
                        <h3 style="color: white;">We provide one-stop solution for all your event-related needs.</h3>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!-- End of Carousel -->

        <!-- No. of events we organised Start -->
        <section class="container-fluid mt-3" style="background-color: whitesmoke;">
            <div class="row justify-content-center pb-2 pt-2">
                <div class="col-md-3 text-center text-success">
                    <h1 style="font-size:10vh;">9+</h1>
                    <h4>YEARS OF EXPERIENCE</h4>
                </div>
                <div class="col-md-3 text-center text-warning">
                    <h1 style="font-size:10vh;">120+</h1>
                    <h4>SUCCESSFUL WEDDINGS</h4>
                </div>
                <div class="col-md-3 text-center text-danger">
                    <h1 style="font-size:10vh;">100+</h1>
                    <h4>HAPPY CUSTOMERS</h4>
                </div>
            </div>
        </section>
        <!-- No. of events we organised Start -->
        <!-- Carsoul Gallery Start -->



        <section class="mb-5">

            <!-- 4 CDN Paste krna hai
    2 head me hai aur 2 body me hai -->
            <h1 class="text-center mt-2 pb-2" style="font-family:Georgia, 'Times New Roman', Times, serif;"><a style="text-decoration: none;" href="gallery.php">Our Precious Gallery</a></h1>
            <!-- .Owl Carousel start -->
            <div class="shadow owl-carousel owl-theme pt-5" style="background-color: whitesmoke;">
                <div class="item shadow">
                    <img src="image/g2.jpg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/g4.jpeg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/g5.jpeg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/img1.jpeg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/img2.jpeg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/img3.jpeg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/q1.jpg" class="img-fluid" alt="error 404">
                </div>
                <div class="item shadow">
                    <img src="image/p1.jpg" class="img-fluid" alt="error 404">
                </div>

            </div>
            <!-- Owl Carousel Ends -->

        </section>

        <!-- Carsoul Gallery ends  -->



        <!-- Home page Gallery Start -->
        <!-- <div class="container">
        <h1 class="text-center pt-5 pb-2" style="font-family:Georgia, 'Times New Roman', Times, serif;">OUR PRECIOUS GALLERY</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 mb-5">
            <div class="col">
                <div class="card shadow h-100">

                    <img src="image/g1.jfif" class="card-img-top" alt="...">

                    <div class="card-body">
                        <h5 class="card-title">Mandap</h5>
                        <p class="card-text">If you want a mandap decoration with roses, then this one right here is all the inspiration you need. The beautiful dome of roses with overhead floral danglers is just too gorgoeus as an indoor mandap setup. </p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow h-100">

                    <img src="image/g2.jpg" class="card-img-top" alt="...">

                    <div class="card-body">
                        <h5 class="card-title">Outdoor</h5>
                        <p class="card-text">Winter is here, and it is the best season for hosting an outdoor wedding. We can all agree to the fact that outdoor weddings are fascinating events. </p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow h-100">

                    <img src="image/g4.jpeg" class="card-img-top" alt="...">

                    <div class="card-body">
                        <h5 class="card-title">Gallery</h5>
                        <p class="card-text">We specialize in building unique Entrance gate decoration solutions that will definitely make heads turn. We create floral sculptures, arches, statues, welcoming banners and a lot more.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow h-100">

                    <img src="image/g5.jpeg" class="card-img-top" alt="...">

                    <div class="card-body">
                        <h5 class="card-title">Jaimal Stage</h5>
                        <p class="card-text">A beautiful pop of color along with some white and pastel flowers to cut the monotony makes for a simple yet gorgeous marriage decoration. Perfect for the couple who likes a hint of color, but nothing too loud! </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-grid gap-2 col-md-2 col-4 mx-auto">
            <button class="btn mb-4 rounded-pill" style="background-color: red;" type="button"><a class="text-white text-decoration-none" href="gallery.php">More Info...</a> </button>
        </div>

    </div> -->
        <!-- Home page Gallery Ends -->
        <div class="container-fluid">
            <div class="row justify-content-evenly" style="background-color:whitesmoke;">
                <div class="col-md-6 mb-4 mt-3">
                    <img src="slider1.jpg" alt="" class="img-fluid">
                </div>
                <div class="col-md-5 mt-md-5 text-center" style="color: green;">
                    <h4 style="font-family: monotype corsiva;font-size:50px; text-align: center;">Plan Your Big Day With</h4>
                    <h1 style="font-family: monotype corsiva;font-size:50px; text-align: center;" class="text-danger">SINGH EVENT PLANNER</h1>
                    <!-- <h4 class="text-danger">WE DECORATE, YOU CELEBRATE</h4> -->
                </div>
            </div>
        </div>
        <!-- Home Page Pricing Starts -->


        <section class="carousel-card mb-5">

            <!-- 4 CDN Paste krna hai
    2 head me hai aur 2 body me hai -->
            <h1 class="text-center mt-2 pb-2" style="font-family:Georgia, 'Times New Roman', Times, serif;"><a style="text-decoration: none;" href="booking.php">Book Your Event Now</a></h1>
            <!-- .Owl Carousel start -->
            <div class="shadow owl-carousel owl-theme pt-3" style="background-color: whitesmoke;">
                <div class="item shadow">
                    <div class="card shadow mb-5" style="height: 435px;">
                        <img src="image/q1.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Decoration Theme</h5>
                            <p class="card-text">We design everything according to the type of party and its purpose. We have the latest tools and equipment to provide you the best service as Get best theme party .</p>
                        </div>
                    </div>
                </div>
                <div class="item shadow">

                    <div class="card shadow mb-5" style="height: 435px;">
                        <img src="image/g4.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Gallery Decoration</h5>
                            <p class="card-text">Professional photography empowers you to tell this story without saying a word. Using tailored visuals for your business ensures a consistent look and feel which is necessary to create a strong brand identity.</p>
                        </div>
                    </div>
                </div>
                <div class="item shadow">
                    <div class="card shadow mb-5" style="height: 435px;">
                        <img src="image/p1.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Photography And Videos</h5>
                            <p class="card-text">Professional photography empowers you to tell this story without saying a word. Using tailored visuals for your business ensures a consistent look and feel which is necessary to create a strong brand identity.</p>
                        </div>
                    </div>
                </div>
                <div class="item shadow">
                    <div class="card shadow mb-5" style="height: 435px;">
                        <img src="image/v1.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Catering</h5>
                            <p class="card-text">This avail us to get discounted rates from venues which are not available to you. Get benefits of our hotel tie-up. Post your requirements now.</p>
                        </div>
                    </div>
                </div>

                <div class="item shadow">
                    <div class="card shadow mb-5" style="height: 435px;">
                        <img src="image/s1.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Sound System</h5>
                            <p class="card-text">A DJ with a good sound system is a required thing in a marriage or party. We will provide you the best DJ in the city.</p>
                        </div>
                    </div>
                </div>

            </div>
            <!-- Owl Carousel Ends -->

        </section>






        <!-- Home Page Pricing Ends -->







        <!-- Home Page Pricing Starts -->
        <!-- <div class="container">
        <h1 class="text-center pt-5 pb-2" style="font-family:Georgia, 'Times New Roman', Times, serif;">GET IN YOUR BUDGET</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 mb-5">
            <div class="col">
                <div class="card shadow h-100">
                    <img src="image/q1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Decoration Theme</h5>
                        <p class="card-text">We design everything according to the type of party and its purpose. We have the latest tools and equipment to provide you the best service as Get best theme party .</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow h-100">
                    <img src="image/v1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Catering</h5>
                        <p class="card-text">This avail us to get discounted rates from venues which are not available to you. Get benefits of our hotel tie-up. Post your requirements now.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow h-100">
                    <img src="image/p1.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Photography And Videos</h5>
                        <p class="card-text">Professional photography empowers you to tell this story without saying a word. Using tailored visuals for your business ensures a consistent look and feel which is necessary to create a strong brand identity.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow h-100">

                    <img src="image/s1.jpeg" class="card-img-top" alt="...">

                    <div class="card-body">
                        <h5 class="card-title">Sound System</h5>
                        <p class="card-text">A DJ with a good sound system is a required thing in a marriage or party. We will provide you the best DJ in the city.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-grid gap-2 col-md-2 col-4 mx-auto">
            <button class="btn mb-2 rounded-pill" style="background-color: red;" type="button"><a class="text-white text-decoration-none" href="pricing.php">More Info...</a> </button>
        </div>
        <hr class="text-primary pb-2">
    </div> -->
        <!-- Home page pricing Ends -->
        <!-- Contact Starts-->
        <section class="container-fluid m-0 row justify-content-evenly mt-5 pb-5 pt-2" style="background-color: whitesmoke;">
            <div class="col-md-5 mt-5">
                <h3 class="mb-4">Contact Form</h3>
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" required name="name" id="name" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" required name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Query</label>
                        <textarea class="form-control" placeholder="Write Your Query Here..." name="query" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Submit</button>
                </form>
            </div>
            <div class="col-md-5 mt-5 justify-content-evenly">
                <h3 class="mb-4">Address</h3>
                <p>Dumraila, Khajni, Gorakhpur, Uttar Pradesh <br> INDIA - 273212 <br><i class="bi bi-telephone-outbound"></i> : +91 6387092485</p>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3565.151145929225!2d83.175309514965!3d26.675648083230325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39913fa73d080c91%3A0x9ed7d52428487b83!2sSingh%20Event%20Planner!5e0!3m2!1sen!2sin!4v1669448953715!5m2!1sen!2sin" style="width: 100%;" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
        <!-- Contact Ends -->


        <!-- Footer Start -->
        <?php
        include 'footer.php';
        ?>
        <!-- Footer End -->


        <!-- Owl Carousel2 CDN Start-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        <!-- Owl Carousel CDN end -->
        <script>
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                // nav ko false krne pr arrow remove ho jayega
                // dots: false likhne pr dots bhi remove ho jayenge
                // autoplay true karne se images automatic slide honge
                autoplay: true,
                // jo aadha aadha bacha hai side me uske liye hai
                stagePadding: 50,
                // autoplayTimeout 1000 mtlab har 1 sec. pr slide karega.  
                autoplayTimeout: 1500,
                nav: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 5
                        // Items ka no. ghatane badhane se screen size ke hisaab se images km aur jyada dikhengi.
                    }
                }
            })
        </script>

    </div>

</body>

</html>