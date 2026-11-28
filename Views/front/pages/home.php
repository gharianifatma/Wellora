
<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    $pageTitle = 'Home - Wellora';
    $currentPage = 'home';
    require_once __DIR__ . '/../includes/head.php';
    ?>
</head>
<body>

    <div class="wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-6 d-flex align-items-center">
                    <p class="mb-0 phone pl-md-2">
                        <a href="#" class="mr-2"><span class="fa fa-phone mr-1"></span> +00 1234 567</a>
                        <a href="#"><span class="fa fa-paper-plane mr-1"></span> youremail@email.com</a>
                    </p>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end">
                    <div class="social-media">
                        <p class="mb-0 d-flex">
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"><i class="sr-only">Facebook</i></span></a>
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"><i class="sr-only">Twitter</i></span></a>
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"><i class="sr-only">Instagram</i></span></a>
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-dribbble"><i class="sr-only">Dribbble</i></span></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <!-- END nav -->

    <section class="wl-hero">
    <div class="wl-hero-text">
        <h1>Wellora</h1>
        <p class="wl-tag">Votre bien-être, notre <em>priorité</em></p>
        <p class="wl-lead">
            Une plateforme complète pour accompagner votre santé mentale,
            étudier sereinement et trouver un équilibre au quotidien.
        </p>
        <div class="wl-cta">
            <a href="index.php?page=contact" class="wl-btn wl-btn-dark">Commencer maintenant →</a>
            <a href="index.php?page=about" class="wl-btn wl-btn-ghost">▶ Découvrir Wellora</a>
        </div>
    </div>
    <img class="wl-hero-img"
         src="Views/front/assets/images/wellora-hero.png"
         alt="Une étudiante médite entourée de feuilles">
</section>
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-4 d-flex">
                    <div class="intro aside-stretch d-lg-flex w-100">
                        <div class="icon">
                            <span class="flaticon-checklist"></span>
                        </div>
                        <div class="text">
                            <h2>100% Confidential</h2>
                            <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="intro color-1 d-lg-flex w-100">
                        <div class="icon">
                            <span class="flaticon-employee"></span>
                        </div>
                        <div class="text">
                            <h2>Qualified Team</h2>
                            <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex">
                    <div class="intro color-2 d-lg-flex w-100">
                        <div class="icon">
                            <span class="flaticon-umbrella"></span>
                        </div>
                        <div class="text">
                            <h2>Individual Approach</h2>
                            <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center pb-5">
                <div class="col-md-7 heading-section text-center ftco-animate">
                    <span class="subheading">Services</span>
                    <h2>How It Works</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 d-flex align-items-stretch ftco-animate">
                    <div class="services-2 text-center">
                        <div class="icon-wrap">
                            <div class="number d-flex align-items-center justify-content-center"><span>01</span></div>
                            <div class="icon d-flex align-items-center justify-content-center">
                                <span class="flaticon-calendar"></span>
                            </div>
                        </div>
                        <h2>Make Schedule</h2>
                        <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-stretch ftco-animate">
                    <div class="services-2 text-center">
                        <div class="icon-wrap">
                            <div class="number d-flex align-items-center justify-content-center"><span>02</span></div>
                            <div class="icon d-flex align-items-center justify-content-center">
                                <span class="flaticon-qa"></span>
                            </div>
                        </div>
                        <h2>Start Discussion</h2>
                        <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-stretch ftco-animate">
                    <div class="services-2 text-center">
                        <div class="icon-wrap">
                            <div class="number d-flex align-items-center justify-content-center"><span>03</span></div>
                            <div class="icon d-flex align-items-center justify-content-center">
                                <span class="flaticon-checklist"></span>
                            </div>
                        </div>
                        <h2>Enjoy Plan</h2>
                        <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section ftco-no-pb ftco-no-pt">
        <div class="container">
            <div class="row">
                <div class="col-md-6 img img-3 d-flex justify-content-center align-items-center" style="background-image: url(Views/front/assets/images/about-1.jpg);">
                </div>
                <div class="col-md-6 wrap-about px-md-5 ftco-animate py-5 bg-light">
                    <div class="heading-section">
                        <span class="subheading">Welcome to Counselor</span>
                        <h2 class="mb-4">Best Counseling Funding Network Worldwide.</h2>

                        <p>A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p>
                        <p>On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turn around and return to its own, safe country.</p>

                        <a href="https://vimeo.com/45830194" class="play-video popup-vimeo d-flex align-items-center mt-4">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-play"></span></div>
                            <span class="watch">Watch Our Consultant Video</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <span class="subheading">Our Services</span>
                    <h2 class="mb-3">We Can Help You With This Situation</h2>
                </div>
            </div>
            <div class="row tabulation mt-4 ftco-animate">
                <div class="col-md-4">
                    <ul class="nav nav-pills nav-fill d-md-flex d-block flex-column">
                        <li class="nav-item text-left">
                            <a class="nav-link active py-4" data-toggle="tab" href="#services-1">Relation Problem</a>
                        </li>
                        <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-2">Couples Counseling</a>
                        </li>
                        <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-3">Depression Treatment</a>
                        </li>
                        <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-4">Family Problem</a>
                        </li>
                        <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-5">Personal Problem</a>
                        </li>
                        <li class="nav-item text-left">
                            <a class="nav-link py-4" data-toggle="tab" href="#services-6">Business Problem</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-8">
                    <div class="tab-content">
                        <div class="tab-pane container p-0 active" id="services-1">
                            <div class="img" style="background-image: url(Views/front/assets/images/services-1.jpg);"></div>
                            <h3><a href="#">Relation Problem</a></h3>
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                        </div>
                        <div class="tab-pane container p-0 fade" id="services-2">
                            <div class="img" style="background-image: url(Views/front/assets/images/services-2.jpg);"></div>
                            <h3><a href="#">Couples Counseling</a></h3>
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                        </div>
                        <div class="tab-pane container p-0 fade" id="services-3">
                            <div class="img" style="background-image: url(Views/front/assets/images/services-3.jpg);"></div>
                            <h3><a href="#">Depression Treatment</a></h3>
                            <p>Far far away, behind the word mountains, from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                        </div>
                        <div class="tab-pane container p-0 fade" id="services-4">
                            <div class="img" style="background-image: url(Views/front/assets/images/services-4.jpg);"></div>
                            <h3><a href="#">Family Problem</a></h3>
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                        </div>
                        <div class="tab-pane container p-0 fade" id="services-5">
                            <div class="img" style="background-image: url(Views/front/assets/images/services-5.jpg);"></div>
                            <h3><a href="#">Personal Problem</a></h3>
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                        </div>
                        <div class="tab-pane container p-0 fade" id="services-6">
                            <div class="img" style="background-image: url(Views/front/assets/images/services-6.jpg);"></div>
                            <h3><a href="#">Business Problem</a></h3>
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section testimony-section">
        <div class="img img-bg border" style="background-image: url(Views/front/assets/images/bg_4.jpg);"></div>
        <div class="overlay"></div>
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
                    <span class="subheading">Testimonial</span>
                    <h2 class="mb-3">Happy Clients</h2>
                </div>
            </div>
            <div class="row ftco-animate">
                <div class="col-md-12">
                    <div class="carousel-testimony owl-carousel ftco-owl">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="item">
                            <div class="testimony-wrap py-4">
                                <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></span></div>
                                <div class="text">
                                    <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                    <div class="d-flex align-items-center">
                                        <div class="user-img" style="background-image: url(Views/front/assets/images/person_<?= $i <= 3 ? $i : 1 ?>.jpg)"></div>
                                        <div class="pl-3">
                                            <p class="name">Roger Scott</p>
                                            <span class="position">Marketing Manager</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center pb-5 mb-3">
                <div class="col-md-7 heading-section text-center ftco-animate">
                    <span class="subheading">Price &amp; Plans</span>
                    <h2>Affordable Packages</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 ftco-animate d-flex">
                    <div class="block-7 w-100">
                        <div class="text-center">
                            <span class="price"><sup>$</sup> <span class="number">49</span> <sub>/mo</sub></span>
                            <span class="excerpt d-block">For Adults</span>
                            <ul class="pricing-text mb-5">
                                <li><span class="fa fa-check mr-2"></span>Individual Counseling</li>
                                <li><span class="fa fa-check mr-2"></span>Couples Therapy</li>
                                <li><span class="fa fa-check mr-2"></span>Family Therapy</li>
                            </ul>
                            <a href="#" class="btn btn-primary d-block px-2 py-3">Get Started</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 ftco-animate d-flex">
                    <div class="block-7 w-100">
                        <div class="text-center">
                            <span class="price"><sup>$</sup> <span class="number">79</span> <sub>/mo</sub></span>
                            <span class="excerpt d-block">For Children</span>
                            <ul class="pricing-text mb-5">
                                <li><span class="fa fa-check mr-2"></span>Counseling for Children</li>
                                <li><span class="fa fa-check mr-2"></span>Behavioral Management</li>
                                <li><span class="fa fa-check mr-2"></span>Educational Counseling</li>
                            </ul>
                            <a href="#" class="btn btn-primary d-block px-2 py-3">Get Started</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 ftco-animate d-flex">
                    <div class="block-7 w-100">
                        <div class="text-center">
                            <span class="price"><sup>$</sup> <span class="number">109</span> <sub>/mo</sub></span>
                            <span class="excerpt d-block">For Business</span>
                            <ul class="pricing-text mb-5">
                                <li><span class="fa fa-check mr-2"></span>Consultancy Services</li>
                                <li><span class="fa fa-check mr-2"></span>Employee Counseling</li>
                                <li><span class="fa fa-check mr-2"></span>Psychological Assessment</li>
                            </ul>
                            <a href="#" class="btn btn-primary d-block px-2 py-3">Get Started</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-appointment ftco-section img" style="background-image: url(Views/front/assets/images/bg_2.jpg);">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-6 half ftco-animate">
                    <h2 class="mb-4">Send a Message &amp; Get in touch!</h2>
                    <form action="#" class="appointment">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Your Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="fa fa-chevron-down"></span></div>
                                            <select name="" id="" class="form-control">
                                                <option value="">Services</option>
                                                <option value="">Relation Problem</option>
                                                <option value="">Couple Counseling</option>
                                                <option value="">Depression Treatment</option>
                                                <option value="">Family Problem</option>
                                                <option value="">Personal Problem</option>
                                                <option value="">Business Problem</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <textarea name="" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="submit" value="Send message" class="btn btn-primary py-3 px-4">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 heading-section text-center ftco-animate">
                    <span class="subheading">Blog</span>
                    <h2>Recent Blog</h2>
                </div>
            </div>
            <div class="row d-flex">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry justify-content-end">
                        <div class="text text-center">
                            <a href="index.php?page=blog-single" class="block-20 img" style="background-image: url('Views/front/assets/images/image_<?= $i ?>.jpg');"></a>
                            <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                                <div>
                                    <span class="day">18</span>
                                    <span class="mos">April</span>
                                    <span class="yr">2020</span>
                                </div>
                            </div>
                            <h3 class="heading mb-3"><a href="index.php?page=blog-single">Social Media Risks To Mental Health</a></h3>
                            <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <!-- loader -->
    <?php require_once __DIR__ . '/../includes/spinner.php'; ?>

    <?php require_once __DIR__ . '/../includes/scripts.php'; ?>

</body>
</html>
