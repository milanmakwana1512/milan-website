<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="website3.css">

    <!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">


<style>

a{text-decoration: none;color: black;}

</style>
</head>
<body>


    <div class="container px-md-5">
        <nav class="navbar navbar-expand-sm bg-light navbar-light">
        <div class="container-fluid">
          <a class="navbar-brand" href="/">
            <img src="images/1 (1).svg" alt="">
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav">
              <li class="nav-item ms-md-3">
                <a class="hv clr" href="/">Home</a>
              </li>
              <li class="nav-item ms-md-3">
                <a class="hv" href="/resources">Resources</a>
              </li>
              <li class="nav-item ms-md-3">
                <a class="hv" href="/premium">Premium</a>
              </li>
              <li class="nav-item ms-md-3">
                <a class="hv" href="/about">About</a>
              </li>
              <li class="nav-item ms-md-3">
                <a class="hv" href="/contact">Contact</a>
              </li>
              <li class="nav-item ms-md-3">
                <a class="hv" href="/register">register</a>
              </li>
              <li class="nav-item ms-md-3">
                <a class="hv" href="/login">Login</a>
              </li>
            </ul>
          </div>

          <div class="d-none d-md-block">
            <i class="fa-solid fa-user fs-5"></i>
            <i class="fa-solid fa-bag-shopping ms-3 fs-4"></i>
          </div>

        </div>
      </nav>
        </div>

        <div class="container mt-5">
            <div class="d-flex justify-content-center">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 style="font-size: 80px;color: #241f33;">Get in Touch</h1>
                        </div>
                        <div class="col-md-4 mt-5">
                            <div class="col-md-12 bdr1 p-3">
                            <a href="/"><i class="fa-regular fa-comments fs-3"></i></a>
                            <h5 class="mt-2">Let's Talk</h5>
                            <p>Drop me a line or two</p>
                        </div></div>
                        <div class="col-md-4 mt-5">
                            <div class="col-md-12 bdr1 p-3">
                                <a href="/"><i class="fa-brands fa-facebook-f fs-3"></i></a>
                                <h5 class="mt-2">Join Community</h5>
                                <p>112k active members</p>
                            </div>
                        </div>
                        <div class="col-md-4 mt-5">
                            <div class="col-md-12 bdr1 p-3">
                                <a href="/"><i class="fa-brands fa-dribbble fs-3"></i></a>
                                <h5 class="mt-2">Dribbble</h5>
                                <p>Design inspirations</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="d-flex justify-content-center">
                <form class="col-md-6" method="POST" action="/contact_submit">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                        <h2 class="tac">Send me a message</h2>
                    </div>
                    <div class="col-md-12">
                        <p>Name <span style="color: red;">*</span></p>
                        <input type="text" name="name" style="width: 100%;height: 40px;padding-left: 10px;">
                    </div>
                    <div class="col-md-12 mt-3">
                        <p>Email <span style="color: red;">*</span></p>
                        <input type="email" name="email" style="width: 100%;height: 40px;padding-left: 10px;">
                    </div>
                    <div class="col-md-12 mt-3">
                        <p>Comment or Message</p>
                        <textarea name="message" id="" cols="20" rows="5" style="width: 100%;padding: 10px 0px 0px 10px;"></textarea>
                    </div>
                    <div class="col-md-12 mt-3">
                        <button class="btn1">Send Message</button>
                    </div>
                </div>
</form>
            </div>
        </div>


        <div class="container mt-5">
            <div class="d-flex justify-content-center">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-12 tac">
                            <h3>FAQs</h3>
                        </div>
                        <div class="col-md-12 mt-4">
                            <h4>Can I use the them on my website?</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo. Vitae netus nisi.</p>
                        </div>
                        <hr class="mt-4">
                        <div class="col-md-12 mt-4">
                            <h4>What's your refund policy?</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.</p>
                        </div>
                        <hr class="mt-4">
                        <div class="col-md-12 mt-4">
                            <h4>Will you add more resources in the library?</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo. Vitae netus nisi, vitae augue duis eu accumsan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="container mt-5">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6 tac">
                    <h2 class="fs-1">Don’t miss out the latest design resources</h2>
                    <input type="email" placeholder="Enter your email address" style="height: 50px;width: 300px;">
                    <button class="btn1 ms-2 mt-3">Subscribe</button>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
    
        <div class="container mt-5 p-5">
            <div class="d-flex justify-content-around">
                <div class="col-md-3">
                    <img src="images/1 (1).svg" alt="">
                </div>
                <div class="col-md-6 tac cll">
                    <p>© 2023 Digital Product Store | Powered by Digital Product Store</p>
                </div>
                <div class="col-md-3">
                    <a href="/"><i class="fa-brands fa-dribbble float-end ms-2 fs-5"></i></a>
                    <a href="/"><i class="fa-brands fa-square-behance float-end ms-2 fs-5"></i></a>
                    <a href="/"><i class="fa-brands fa-twitter float-end ms-2 fs-5"></i></a>
                </div>
            </div>
        </div>
</body>
</html>