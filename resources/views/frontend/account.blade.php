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
            <div class="topbtn btn-group" style="width: 0 auto; width: 100%; ">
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

    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($banners as $key => $banner)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ asset('public/' . $banner->image) }}" class="d-block w-100" alt="Banner Image">
                </div>
            @endforeach
        </div>


        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="banner my-4">

        <img src="{{ asset('public/frontend/image/img7.webp') }}" alt="">

    </div>


    <div class="container">
        <div class="row row-cols-1 row-cols-md-4 g-4">
            @foreach ($categorys as $category)
                <div class="col">
                    <div class="card cards h-100 ">
                        <img src="{{ asset('public/' . $category->image) }}" class="card-img-top" alt="...">
                        <div class="card-body card-cntt">
                            <a href="">
                                <div class=" d-flex justify-content-between">
                                    <p>{{ $category->content }}</p>
                                    <button type="button" class="btn btn-outline-dark  btns"><i
                                            class="bi bi-chevron-right"></i></button>
                                </div>

                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>

    <div class="container-fluid my-3">
        <div class="img12">
            <img src="{{ asset('public/frontend/image/img12.webp') }}" alt="">
        </div>
    </div>

    <div class="container-fluid">
        <div class="row my-5">
            <div class="col-md-8">
                <div class="img13 ">
                    <img src="{{ asset('public/frontend/image/img13.webp') }}" class="w-100 object-fit-cover "
                        alt="Responsive image" style="height: 600px;">
                </div>

            </div>
            <div class="col-md-4">
                <div class="img14 ">
                    <img src="{{ asset('public/frontend/image/img14.webp') }}" class="w-100 object-fit-cover"
                        alt="Responsive image" style="height: 600px;">
                </div>

            </div>

        </div>

    </div>


    <div class="container-fluid">
        <div>
            <div class="d-flex justify-content-between">
                <div style="font-weight: 700;">
                    <h3>Trending Now</h3>
                </div>
                <div class="d-flex card-cntt" style="gap: 20px;">
                    <a href="">
                        <p>Shoes</p>
                    </a>
                    <a href="">
                        <p>Shirts</p>
                    </a>
                    <a href="">
                        <p>Accessories</p>
                    </a>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-6 g-4">
                @foreach ($trends as $trend)
                    <div class="col">
                        <div class="cards h-100">
                            <div class="wishlist-engine" data-product_id="8918317138110"
                                data-variant_id="48703463588030" data-full_button="false" data-css="true"
                                data-apply-event="true" data-api-called="true" data-added="false"
                                aria-label="Add to Wishlist" data-total="0" data-wishlist_count="0">
                                <div class="wishlist-engine-button" style="background-color:#ffffff; color:#000000;">
                                    <span class="wishlist-icon"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="18" height="18" viewBox="0 0 25 22" fill="none">
                                            <path
                                                d="M12.4869 22C12.2364 21.9968 11.9918 21.9232 11.7804 21.7875C8.18822 19.57 5.48518 17.3766 3.2783 14.8705C2.01853 13.5287 1.04215 11.942 0.408559 10.207C-0.730606 6.84675 0.5832 2.9211 3.46882 1.07256C4.78425 0.221399 6.35422 -0.134962 7.90363 0.0659208C9.45304 0.266804 10.8831 1.01212 11.9431 2.17126C12.1376 2.37977 12.3162 2.60031 12.4869 2.81685C12.7194 2.51694 12.97 2.2317 13.2371 1.96275C13.8816 1.32075 14.6473 0.816306 15.4888 0.479444C16.3303 0.142583 17.2302 -0.0198119 18.1351 0.00192686C19.0214 0.0266866 19.8936 0.23235 20.6992 0.606539C21.5048 0.980728 22.2271 1.51571 22.8227 2.17928C25.0693 4.63732 25.6012 7.62065 24.3072 10.8045C23.6255 12.404 22.6611 13.8647 21.4613 15.1151C19.3548 17.3836 16.9713 19.3724 14.3683 21.0336C14.019 21.2662 13.6578 21.4907 13.3006 21.7113L13.1934 21.7795C12.9825 21.9174 12.738 21.9937 12.4869 22Z"
                                                stroke="#000000" fill="none"></path>
                                        </svg></span>
                                </div>
                            </div>
                            <div class="main-img-container text-center">
                                <img class="interactive-image" src="{{ asset($trend->image) }}"
                                    data-default="{{ asset('public/' . $trend->image) }}"
                                    data-hover="{{ asset('public/' . $trend->image1) }}" alt="Main Product Image"
                                    width="250" style="cursor: pointer; transition: all 0.3s ease;">
                            </div>

                            <div class="card-body card-b my-0">
                                <a href="">
                                    <h6>{{ $trend->description }}</h6>
                                </a>
                                <div class="d-flex" style="gap: 13px; font-size: 16px;">
                                    <p>Save 85%</p>
                                    <span style="color: #c41d31; font-size: 15px;">
                                        ₹ {{ number_format((float) ($trend->price ?? 0), 2) }}
                                    </span>

                                </div>
                                <strike style="width: 80px; background-color: rgb(217, 217, 217);">₹ 7,899.00</strike>
                            </div>

                        </div>
                    </div>
                @endforeach


            </div>
        </div>

    </div>


    <div class="container-fluid">
        <div id="pureAutoCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
                @foreach ($sliders as $key => $slider)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div class="row g-2">

                            <div class="col-3"><img src="{{ asset('public/' . $slider->image) }}"
                                    class="d-block w-100" h-100 alt="iamge"></div>

                            <div class="col-3"><img src="{{ asset('public/' . $slider->image) }}"
                                    class="d-block w-100" h-100 alt="iamge"></div>

                            <div class="col-3"><img src="{{ asset('public/' . $slider->image) }}"
                                    class="d-block w-100" h-100 alt="iamge"></div>


                            <div class="col-3"><img src="{{ asset('public/' . $slider->image) }}"
                                    class="d-block w-100" h-100 alt="iamge"></div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="video-container my-4">

        @foreach ($shows as $show)
            <tr>
                <th>{{ $show->id }}</th>
                <video width="100%" height="auto" controls autoplay muted loop>
                    <source src="{{ asset('public/' . $show->video) }}" type="video/mp4">
                </video>
            </tr>
        @endforeach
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


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const animationSpeed = 600; // Medium speed

            document.querySelectorAll('.interactive-image').forEach(imgElement => {

                // Hover In
                imgElement.addEventListener('mouseover', function() {
                    const hoverSrc = this.getAttribute('data-hover');
                    if (this.src === hoverSrc || !hoverSrc) return;

                    this.animate([{
                        opacity: 1
                    }, {
                        opacity: 0
                    }], {
                        duration: animationSpeed / 2,
                        fill: 'forwards'
                    }).onfinish = () => {
                        this.src = hoverSrc;
                        this.animate([{
                            opacity: 0
                        }, {
                            opacity: 1
                        }], {
                            duration: animationSpeed / 2,
                            fill: 'forwards'
                        });
                    };
                });

                // Hover Out
                imgElement.addEventListener('mouseout', function() {
                    const defaultSrc = this.getAttribute('data-default');
                    if (this.src === defaultSrc || !defaultSrc) return;

                    this.animate([{
                        opacity: 1
                    }, {
                        opacity: 0
                    }], {
                        duration: animationSpeed / 2,
                        fill: 'forwards'
                    }).onfinish = () => {
                        this.src = defaultSrc;
                        this.animate([{
                            opacity: 0
                        }, {
                            opacity: 1
                        }], {
                            duration: animationSpeed / 2,
                            fill: 'forwards'
                        });
                    };
                });

                // Click Effect
                imgElement.addEventListener('click', function() {
                    const clickedDefault = this.getAttribute('data-clicked-default');
                    const clickedHover = this.getAttribute('data-clicked-hover');

                    if (clickedDefault && clickedHover) {
                        this.animate([{
                            opacity: 1
                        }, {
                            opacity: 0
                        }], {
                            duration: animationSpeed / 2,
                            fill: 'forwards'
                        }).onfinish = () => {
                            this.setAttribute('data-default', clickedDefault);
                            this.setAttribute('data-hover', clickedHover);
                            this.src = clickedDefault;
                            this.animate([{
                                opacity: 0
                            }, {
                                opacity: 1
                            }], {
                                duration: animationSpeed / 2,
                                fill: 'forwards'
                            });
                        };
                    }
                });

            });
        });
    </script>

</body>

</html>
