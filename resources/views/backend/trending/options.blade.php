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
    <style>
        .product-thumb.active-thumb {
            border-color: #fff !important;
            border-width: 1px;
        }
    </style>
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
                            <a href="{{ url('userlogin') }}"><i class="bi bi-person"></i></a><a
                                href="{{ url('logoutpage') }}"
                                style="font-family: fansty; font-size:20px; text-decoration:none;">Account</a>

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

    <div class="bg-light py-5">
        <div class="container">
            <div class="card shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p>Home Men Footwear Sports Shoes Athleisure Sports Shoes for Men in Black | Sports Shoes</p>
                </div>

                <div class="row">

                    <div class="col-md-6 text-center">

                        <div class="mb-3">
                            <img id="mainProductImage" src="{{ asset('public/' . $option->image) }}"
                                class="img-fluid rounded border shadow-sm"
                                style="max-height: 350px; width: 100%; object-fit: contain;" alt="Main Image">
                        </div>


                        <div class="d-flex justify-content-center gap-2">
                            <img src="{{ asset('public/' . $option->image) }}"
                                class="img-thumbnail product-thumb active-thumb"
                                style="width: 70px; height: 70px; cursor: pointer; object-fit: cover;"
                                onclick="changeImage(this)" alt="Thumb 1">
                            @if ($option->image1)
                                <img src="{{ asset('public/' . $option->image1) }}"
                                    class="img-thumbnail product-thumb"
                                    style="width: 70px; height: 70px; cursor: pointer; object-fit: cover;"
                                    onclick="changeImage(this)" alt="Thumb 2">
                            @endif

                        </div>
                    </div>


                    <div class="col-md-6">

                        <div class="card-body card-b my-0">
                            <a href="{{ route('trend.detail', $option->id) }}" style="color: #000;">
                                <h4>{{ $option->description }}</h4>
                            </a>

                        </div>
                        <div class="container">
                            <div class="row">
                                <div class="col-sm-4">
                                    <p>Color:</p>
                                </div>
                                <div class="col-sm-4">
                                    <p>Vendor:</p>
                                </div>
                                <div class="col-sm-4">
                                    <p>SKU: RSO4949-</p>
                                </div>

                            </div>

                        </div>
                        <div class="container">
                            <div class=" d-flex" style="gap: 13px; font-size: 16px;">
                                <p
                                    style=" color: #fff;  background-color: #c62131; font-size: 12px; font-family: serif; border-radius: 7px; padding: 2px; width: 58px; text-align: center;">
                                    Save {{ $option->discount }}%</p>
                                <h4 style="color: #c41d31; font-size: 25px;">
                                    ₹ {{ number_format((float) ($option->price ?? 0), 2) }}
                                </h4>

                                <strike style="width: 80px; font-size:16px; color:dimgrey;">₹ 7,899.00</strike>
                            </div>
                            <div>
                                <p style="color:dimgrey;">Tax included.</p>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <p style="font-weight:700;">Size:</p>

                                <!-- Button trigger modal -->
                                <a type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                                    style="color: #c62131; text-decoration:none; font-weight:700;">
                                    Size Chart
                                </a>

                                <!-- Modal -->
                                <div class="modal fade" id="exampleModal" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <img src="{{ asset('public/frontend/image/mens35.webp') }}"
                                                alt="" style=" width: 100%;;">

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div>

                                <button type="button" class="btn btn-outline-dark rounded-circle"
                                    style="width: 50px; height: 50px;">6</button>
                                <button type="button" class="btn btn-outline-dark rounded-circle"
                                    style="width: 50px; height: 50px;">7</button>
                                <button type="button" class="btn btn-outline-dark rounded-circle"
                                    style="width: 50px; height: 50px;">8</button>
                                <button type="button" class="btn btn-outline-dark rounded-circle"
                                    style="width: 50px; height: 50px;">9</button>
                                <button type="button" class="btn btn-outline-dark rounded-circle"
                                    style="width: 50px; height: 50px;">10</button>
                            </div>
                        </div>
                        <div class="container">
                            <div class="my-4 d-flex">
                                <p style="font-weight:700;">Color: </p>
                               
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-center gap-2">
                                    <img src="{{ asset('public/' . $option->image) }}"
                                        class="img-thumbnail product-thumb active-thumb"
                                        style="width: 70px; height: 70px; cursor: pointer; object-fit: cover;"
                                        onclick="changeImage(this)" alt="Thumb 1">
                                    @if ($option->image1)
                                        <img src="{{ asset('public/' . $option->image1) }}"
                                            class="img-thumbnail product-thumb"
                                            style="width: 70px; height: 70px; cursor: pointer; object-fit: cover;"
                                            onclick="changeImage(this)" alt="Thumb 2">
                                    @endif

                                </div>
                            </div>
                            <div class="col-md-6 text-center">


                            </div>

                        </div>

                        <div class="container">
                            <div class="cart d-grid my-4 col-7 mx-auto">
                                <button type="button" class="btn btn-danger form-control-lg btn-lg"
                                    style="border-radius: 25px;" data-bs-toggle="offcanvas"
                                    data-bs-target="#rightCartDrawer" aria-controls="rightCartDrawer">
                                    <a href="javascript:void(0);"
                                        style="color: #fff; text-decoration:none; font-weight:700; font-size:16px;">Add
                                        To Cart</a>
                                </button>
                            </div>
                        </div>
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="rightCartDrawer"
                            aria-labelledby="rightCartDrawerLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="rightCartDrawerLabel">Your Cart</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div class="col-md-12 text-center">

                                    <div class="mb-3">
                                        <img id="mainProductImage" src="{{ asset('public/' . $option->image) }}"
                                            class="img-fluid rounded border shadow-sm"
                                            style="max-height: 350px; width: 100%; object-fit: contain;"
                                            alt="Main Image">
                                    </div>


                                    <div class="d-flex justify-content-center gap-2">
                                        <img src="{{ asset('public/' . $option->image) }}"
                                            class="img-thumbnail product-thumb active-thumb"
                                            style="width: 70px; height: 70px; cursor: pointer; object-fit: cover;"
                                            onclick="changeImage(this)" alt="Thumb 1">
                                        @if ($option->image1)
                                            <img src="{{ asset('public/' . $option->image1) }}"
                                                class="img-thumbnail product-thumb"
                                                style="width: 70px; height: 70px; cursor: pointer; object-fit: cover;"
                                                onclick="changeImage(this)" alt="Thumb 2">
                                        @endif

                                    </div>


                                    <div class="card-body card-b my-0">
                                        <a href="{{ route('trend.detail', $option->id) }}" style="color: #000;">
                                            <h4>{{ $option->description }}</h4>
                                        </a>

                                    </div>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <p>Color:</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p>Vendor:</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <p>SKU: RSO4949-</p>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="container">
                                        <div class=" d-flex" style="gap: 13px; font-size: 16px;">
                                            <p
                                                style=" color: #fff;  background-color: #c62131; font-size: 12px; font-family: serif; border-radius: 7px; padding: 2px; width: 58px; text-align: center;">
                                                Save {{ $option->discount }}%</p>
                                            <h4 style="color: #c41d31; font-size: 25px;">
                                                ₹ {{ number_format((float) ($option->price ?? 0), 2) }}
                                            </h4>

                                            <strike style="width: 80px; font-size:16px; color:dimgrey;">₹
                                                7,899.00</strike>
                                        </div>
                                        <div>
                                            <p style="color:dimgrey;">Tax included.</p>
                                        </div>
                                        <div class="d-flex justify-content-between mt-4">
                                            <p style="font-weight:700;">Size:</p>
                                            <a href=""
                                                style="color: #c62131; text-decoration:none; font-weight:700;">
                                                <p>Size Chart</p>
                                            </a>
                                        </div>
                                    </div>


                                </div>

                            </div>
                        </div>
                        <div class="container">
                            <div class="d-grid gap-2 col-10 mx-auto ">
                                <button class="btn btn-dark form-control-lg btn-lg" type="button"
                                    style="border-radius: 25px;">By Now</button>
                            </div>
                        </div>
                        <hr>
                        <div class="container">
                            <div>
                                <h5 style="font-weight: 600;">Delivery Option</h5>
                                <div class="row">
                                    <div class="col-sm-7">
                                        <input type="sumbit" class="form-control form-control-lg"
                                            id="colFormLabelLg" placeholder="Enter Pincode"
                                            style="border-radius: 25px; font-size:18px;">
                                    </div>
                                    <div class="col-sm-5 mb-3">
                                        <div>
                                            <button type="button" class="btn btn-outline"
                                                style="color: #000; font-size:16px; border-radius:20px; border:1px solid gray;">Check</button>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="container d-flex gap-3">
                                    <div>
                                        <p style="font-weight:700;">Share:</p>
                                    </div>
                                    <div>
                                        <div class="icons  d-flex">
                                            <span><i class="bi bi-facebook"></i></span>
                                            <span><i class="bi bi-twitter-x"></i></span>
                                            <span><i class="bi bi-instagram"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h1>Description</h1>
                            <p>Experience elevated comfort with Red Tape athleisure sports shoes for men in grey,
                                designed for athleisure styling, active routines, travel, and everyday casual
                                movement. These footwear for men feature a knitted textile + tpu upper that offers
                                flexible knitted comfort, breathable structure, adaptive support, and sporty
                                durability. The Chowlinje + TPR sole delivers responsive cushioning, everyday
                                flexibility, durable traction, and steady support through regular movement, active
                                styling, and long daily wear. Crafted with a round toe, flat heel, and low cut
                                profile, these athleisure sports shoes provide comfort, stability, cushioning, and a
                                clean sporty finish for versatile use.</p>

                        </div>

                    </div>
                    <div>
                        <h6>Features.</h6>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <ul>
                                <li><span style="font-weight: 600;">Knitted Textile + TPU Upper:</span> Provides
                                    flexible knitted comfort, breathable structure, adaptive support, and sporty
                                    durability for comfortable and durable wear.</li>
                                <li><span style="font-weight: 600;">Chowlinje + TPR Sole:</span>Delivers responsive
                                    cushioning, everyday flexibility, durable traction, and steady support for
                                    dependable traction and support.</li>
                                <li><span style="font-weight: 600;">Round Toe:</span> Enhances front-foot comfort with
                                    natural space and easy movement.</li>
                                <li><span style="font-weight: 600;">Flat Heel:</span>Offers stable balance, grounded
                                    support, and everyday walking ease.</li>
                                <li><span style="font-weight: 600;">Low Cut Design:</span>Modern low cut silhouette
                                    ideal for athleisure, active, travel, and everyday casual use.</li>
                                <li><span style="font-weight: 600;">Comfort Fit:</span>Lace-up construction ensures a
                                    secure, adjustable, and supportive fit while keeping </li>

                            </ul>

                        </div>

                    </div>
                    <div>
                        <h6>Product Specification</h6>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <ul>
                                <li><span style="font-weight: 600;">Material:</span>Sole - Chowlinje + TPR | Upper -
                                    Knitted Textile + TPU</li>
                                <li><span style="font-weight: 600;">Design:</span> Low cut athleisure sports shoe
                                    silhouette designed for active comfort and everyday sporty styling</li>
                                <li><span style="font-weight: 600;">Heel:</span>Flat heel design provides stability,
                                    balance, and support during everyday movement</li>
                                <li><span style="font-weight: 600;">Fit:</span> Lace-up construction ensures a secure,
                                    adjustable, and supportive fit</li>
                                <li><span style="font-weight: 600;">Utility:</span> Suitable for athleisure, active,
                                    travel, and everyday casual use</li>
                            </ul>

                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12">
                            <ul>
                                <li><span style="font-weight: 600; list-style:none;">Country of
                                        Origin:</span>Bangladesh</li>
                                <li><span style="font-weight: 600;list-style:none;">Manufacturer/Packer/Importer
                                        Details:</span> REDTAPE LIMITED, Plot No - 08, Sector 90, Noida, Gautam Buddha
                                    Nagar, Uttar Pradesh - 201301</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="container-fluid">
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
                    <p>RedTape is known for emerging as one of the Finest Brands of Footwear and <br>
                        Clothing for Men,
                        Women
                        and Kids. It has emerged as a complete Family Fashion <br> Destination by providing
                        the Best
                        International Styles and World-Class Quality <br> through Shoes, Apparels and
                        Accessories for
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
                <p>© 2026 The content of this site is copyright-protected and is the property of RedTape .
                </p>
            </a>

        </div>

    </div>

    <script>
        function changeImage(element) {

            document.getElementById('mainProductImage').src = element.src;

            let thumbs = document.querySelectorAll('.product-thumb');
            thumbs.forEach(thumb => thumb.classList.remove('active-thumb'));

            element.classList.add('active-thumb');
        }
    </script>


    <script>
        function changeModalImage(element) {
            // 1. पॉपअप के अंदर की मुख्य इमेज बदलें
            var modalMainImg = document.getElementById('modalMainImage');
            modalMainImg.src = element.src;

            // 2. बाहर (Main Page) की मुख्य इमेज को भी बदलें ताकि बंद करने पर वही इमेज दिखे
            var mainProductImg = document.getElementById('mainProductImage');
            mainProductImg.src = element.src;

            // 3. एक्टिव थंबनेल का बॉर्डर/स्टाइल बदलें
            var thumbs = document.getElementsByClassName('popup-thumb');
            for (var i = 0; i < thumbs.length; i++) {
                thumbs[i].style.border = "1px solid #dee2e6"; // रिसेट बॉर्डर
            }
            element.style.border = "2px solid #0d6efd"; // एक्टिव बॉर्डर (Blue)
        }
    </script>

</body>

</html>
