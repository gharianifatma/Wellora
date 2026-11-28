
<?php
$pageTitle = 'Counselor - Wellora';
$currentPage = 'counselor';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once __DIR__ . '/../includes/head.php'; ?>
</head>
<body>

    <!-- Top Bar -->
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

    <!-- Hero Section -->
    <section class="hero-wrap hero-wrap-2" style="background-image: url('Views/front/assets/images/bg_5.jpg');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate mb-5 text-center">
                    <p class="breadcrumbs mb-0">
                        <span class="mr-2">
                            <a href="index.php?page=home">Home <i class="fa fa-chevron-right"></i></a>
                        </span>
                        <span>Counselor <i class="fa fa-chevron-right"></i></span>
                    </p>
                    <h1 class="mb-0 bread">Qualified Counselor</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Counselors -->
    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row">

                <?php
                $counselors = [
                    ['Lloyd Wilson', 1],
                    ['Rachel Parker', 2],
                    ['Ian Smith', 3],
                    ['Alicia Henderson', 4],
                    ['Lloyd Wilson', 5],
                    ['Rachel Parker', 6],
                    ['Ian Smith', 7],
                    ['Fred Henderson', 8]
                ];

                foreach ($counselors as $counselor):
                ?>
                    <div class="col-md-6 col-lg-3 ftco-animate">
                        <div class="staff">
                            <div class="img-wrap d-flex align-items-stretch">
                                <div class="img align-self-stretch" style="background-image: url('Views/front/assets/images/staff-<?= $counselor[1] ?>.jpg');"></div>
                            </div>

                            <div class="text pt-3 px-3 pb-4 text-center">
                                <h3><?= $counselor[0] ?></h3>
                                <span class="position mb-2">Counselor</span>

                                <div class="faded">
                                    <p>I am an ambitious workaholic, but apart from that, pretty simple person.</p>

                                    <ul class="ftco-social text-center">
                                        <li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a></li>
                                        <li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a></li>
                                        <li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-google"></span></a></li>
                                        <li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- Pricing Plans -->
    <section class="ftco-section ftco-no-pt bg-light">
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

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <?php require_once __DIR__ . '/../includes/spinner.php'; ?>

    <?php require_once __DIR__ . '/../includes/scripts.php'; ?>

</body>
</html>
