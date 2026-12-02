<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('public/frontend/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous">
    </script>

</head>

<body>
    <div class="navheader">
        <div class="container-fluid p-0  ">
            <nav class="navbar sticky-top  head ">
                <div class="container-fluid topic">
                    <a class="navbar-brand ms-5 ps-5" href="#">Store Locator <span class="ms-4">Help</span></a>

                </div>
            </nav>

            <nav class="navbar navbar-light bg-light navhdr">
                <div class="container">
                    <div class="mx-auto me-5 logimg">
                        <a href="{{ url('/') }}"><img src="{{ asset('public/frontend/image/img1.webp') }}"
                                alt=""></a>
                    </div>
                    <form class="d-flex justify-content-between forms">
                        <div class="input-group me-4">
                            <input type="text" class="form-control" placeholder="What are you looking for?"
                                aria-label="Recipient's username" aria-describedby="basic-addon2">
                            <span class="input-group-text" id="basic-addon2"
                                style="border-top-right-radius: 20px; border-bottom-right-radius: 20px;"><i
                                    class="bi bi-search"></i></span>
                        </div>
                    </form>
                     <div class="d-flex">
                      <div class=" topicon me-5 fs-4">
                           <a href="{{ url('userlogin') }}"><i class="bi bi-person"></i><a href="userlogout">account</a></a>
                           
                        </div>
                        <div class="me-5 fs-4">
                            <i class="bi bi-basket3"></i>
                        </div>
                        <div class="me-5 fs-4">
                            <i class="bi bi-heart"></i>
                        </div>
                   </div>
                </div>
            </nav>
        </div>

        <div class="main " style=" display: flex; justify-content: center; ">
            <div class="btn-group" style="width: 0 auto; width: 100%; ">
                <span class="btn btn-light btn-md dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" style="margin: 0 auto;">
                    Men
                </span>
                <ul class="dropdown-menu" style="min-width: 100%;">
                    <div class="row">
                        <div class="col-md-3">
                            <h5>Footwear</h5>
                            <p>Boots</p>
                            <p>Casuals Shoes</p>
                            <p>Formal Shoes</p>
                            <p>Slider</p>
                            <p>Sports Shoes</p>

                        </div>
                        <div class="col-md-2">
                            <h5>Top Wear</h5>
                            <p>Shirts</p>
                            <p>T-shirts</p>
                            <p>Jackets</p>
                            <p>Sweat shirt/Hoodies</p>
                            <p> Sweater</p>

                        </div>
                        <div class="col-md-2">
                            <h5>Bottomwear</h5>
                            <p>Jeans</p>
                            <p>Trouser</p>
                            <p>Shorts</p>
                        </div>
                        <div class="col-md-2">
                            <h5>Sportswear</h5>
                            <p>Active T-Shirt</p>
                            <p>Shorts</p>
                            <p>Trackpant/Joggers</p>
                        </div>
                        <div class="col-md-3">
                            <h5>Inner Wear</h5>
                            <p>Briefs-Trunks</p>
                        </div>

                    </div>

                </ul>

                <span class="btn btn-light btn-md dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" style="margin: 0 auto;">
                    Women
                </span>
                <ul class="dropdown-menu" style="min-width: 100%;">
                    <div class="row">
                        <div class="col-md-3">
                            <h5>Footwear</h5>
                            <p>Boots</p>
                            <p>Casuals Shoes</p>
                            <p>Formal Shoes</p>
                            <p>Slider</p>
                            <p>Sports Shoes</p>

                        </div>
                        <div class="col-md-2">
                            <h5>Top Wear</h5>
                            <p>Shirts</p>
                            <p>T-shirts</p>
                            <p>Jackets</p>
                            <p>Sweat shirt/Hoodies</p>
                            <p> Sweater</p>

                        </div>
                        <div class="col-md-2">
                            <h5>Bottomwear</h5>
                            <p>Jeans</p>
                            <p>Trouser</p>
                            <p>Shorts</p>
                        </div>
                        <div class="col-md-2">
                            <h5>Sportswear</h5>
                            <p>Active T-Shirt</p>
                            <p>Shorts</p>
                            <p>Trackpant/Joggers</p>
                        </div>
                        <div class="col-md-3">
                            <h5>Inner Wear</h5>
                            <p>Briefs-Trunks</p>
                        </div>

                    </div>

                </ul>



                <span class="btn btn-light dropdown-toggle" type="button" id="dropdownMenu2" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    Accessories
                </span>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
                    <li><button class="dropdown-item" type="button">Wallet</button></li>
                    <li><button class="dropdown-item" type="button">Socks</button></li>
                    <li><button class="dropdown-item" type="button">Handkerchief</button></li>
                    <li><button class="dropdown-item" type="button">Caps</button></li>
                    <li><button class="dropdown-item" type="button">Belt</button></li>
                    <li><button class="dropdown-item" type="button">Backpacks</button></li>
                    <li><button class="dropdown-item" type="button">Perfume</button></li>
                    <li><button class="dropdown-item" type="button">Combo Gift Set</button></li>
                    <li><button class="dropdown-item" type="button">Trolley Bag</button></li>
                    <li><button class="dropdown-item" type="button">Women's Handbags</button></li>
                </ul>
                <span class="btn btn-light dropdown-toggle" type="button" id="dropdownMenu2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Ozark
                </span>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
                    <li><button class="dropdown-item" type="button">Hiking</button></li>
                    <li><button class="dropdown-item" type="button">Trail Running</button></li>
                    <li><button class="dropdown-item" type="button">Trekking</button></li>

                </ul>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="formtitle">
            <h3>Create account</h3>

        </div>
        <div class="row my-5">
            <div class="col-md-12">
                @session('success')
                    <div class="alert alert-success">
                        {{ $value }}
                    </div>
                @endsession

                @session('error')
                    <div class="text-danger">
                        {{ $value }}
                    </div>
                @endsession
                <form action="{{ route('regaccount') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class=" col-4 mb-4 mx-auto logform">
                        <label for="floatingInput" style="color: #000;">Name</label>
                        <input type="text" name="name" class="form-control" id="floatingInput"
                            placeholder=" Name">
                        <span class="text-danger">
                            @error('name')
                                {{ $message }}
                            @enderror

                        </span>
                    </div>
                    <div class=" col-4 mb-4 mx-auto logform">
                        <label for="floatingInput" style="color: #000;">Email</label>
                        <input type="email" name="email" class="form-control" id="floatingInput"
                            placeholder="Email">
                        <span class="text-danger">
                            @error('email')
                                {{ $message }}
                            @enderror

                        </span>
                    </div>
                    <div class="col-4 mb-4 mx-auto logform">
                        <label for="floatingPassword" style="color: #000;">Password</label>
                        <input type="password" name="password" class="form-control" id="floatingPassword"
                            placeholder="Password">
                        <span class="text-danger">
                            @error('password')
                                {{ $message }}
                            @enderror

                        </span>
                    </div>

                    <div class="d-grid col-4 mx-auto logbtn">
                        <button class="btn btn-dark" type="sumbit">Create</button>
                    </div>

                    <div class="downa my-3" style="color: black; text-align: center;">
                        <a href="userlogin">
                            <p>Sign In</p>
                        </a>
                        <div class="downicon">
                            <a href="https://www.facebook.com/" style=" color:#3b5998; "><i
                                    class="bi bi-facebook"></i></a>
                            <a href="https://www.google.com/" style="color: #dd4b39"><i class="bi bi-google"></i></a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>

    <div class="container">
        <hr>
        <div class="row tootrr">
            <div class="col-4">
                <h5><span><i class="bi bi-chat-square-dots"></i></span> Customer Service</h5>
                <p>09:30 A.M. to 05:00 P.M</p>

            </div>


            <div class="col-4">
                <h5><span><i class="bi bi-telephone"></i></span> Call Us</h5>
                <p>+91 7836850000</p>

            </div>
            <div class="col-4">
                <h5><span><i class="bi bi-symmetry-vertical"></i></span> Get in Touch</h5>
                <p>customercare@redtapeindia.com</p>

            </div>


            <div class="row my-5 tootrr">
                <div class="col-2 ftr">
                    <h5>Collection</h5>
                    <p>Men</p>
                    <p>Women</p>
                    <p>Accessories</p>
                    <p>Ozark</p>

                </div>
                <div class="col-2 ftr">
                    <h5>Get Help</h5>
                    <p>About Us</p>
                    <p>Contact Us</p>
                    <p>My Account</p>
                    <p>Store Locator</p>
                    <p>Store Expansion</p>
                    <p>FAQs</p>
                </div>
                <div class="col-2 ftr">
                    <h5>Company</h5>
                    <p>Return & Exchange</p>
                    <p>Privacy Policy</p>
                    <p>Terms & Conditions</p>
                </div>
                <div class="col-6 ftr">
                    <h5>About Redtape</h5>
                    <p>RedTape is known for emerging as one of the Finest Brands of Footwear and <br> Clothing for Men,
                        Women
                        and Kids. It has emerged as a complete Family Fashion <br> Destination by providing the Best
                        International Styles and World-Class Quality <br> through Shoes, Apparels and Accessories for
                        all age
                        groups. We own a Portfolio <br> of Well-Recognized Brands:
                    </p>
                    <div class="mt-5">
                        <a href="" style="color: black;">Read More</a>
                    </div>
                </div>

            </div>

            <div class="icons  d-flex justify-content-end">
                <span><i class="bi bi-facebook"></i></span>
                <span><i class="bi bi-twitter-x"></i></span>
                <span><i class="bi bi-instagram"></i></span>
                <span><i class="bi bi-youtube"></i></span>
            </div>

        </div>

    </div>
    <div class="container-fluid">
        <div class="footer text-center my-4">
            <a href="">
                <p>© 2026 The content of this site is copyright-protected and is the property of RedTape .</p>
            </a>

        </div>

    </div>

</body>

</html>
