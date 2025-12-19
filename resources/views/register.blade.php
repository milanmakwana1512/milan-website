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
                            <h1 style="font-size: 80px;color: #241f33;">register</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="d-flex justify-content-center">
                <form class="col-md-6" method="POST" action="/register_submit">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                        <h2 class="tac">Create new account</h2>
                    </div>
                    <div class="col-md-12">
                        <p>Name <span style="color: red;">*</span></p>
                        <input type="text"name="name" style="width: 100%;height: 40px;padding-left: 10px;">
                    </div>
                    <div class="col-md-12 mt-3">
                        <p>Email <span style="color: red;">*</span></p>
                        <input type="email"name="email" style="width: 100%;height: 40px;padding-left: 10px;">
                    </div>
                    <div class="col-md-12">
                        <p>Mobile No.<span style="color: red;">*</span></p>
                        <input type="text"name="mobile" style="width: 100%;height: 40px;padding-left: 10px;">
                    </div>
                    <div class="col-md-12">
                        <p>Password<span style="color: red;">*</span></p>
                        <input type="password"name="password" style="width: 100%;height: 40px;padding-left: 10px;">
                    </div>
                    <div class="col-md-12 mt-3">
                        <button class="btn1" type="submit">Create Account</button>
                    </div>
                </form>
            </div>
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