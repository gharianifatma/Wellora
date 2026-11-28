
<?php
$pageTitle = 'Blog - Wellora';
$currentPage = 'blog';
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

    <!-- Navbar -->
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
                        <span>Blog <i class="fa fa-chevron-right"></i></span>
                    </p>
                    <h1 class="mb-0 bread">Our Blog</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="ftco-section">
        <div class="container">
            <div class="row d-flex">

                <?php
                $blogs = [
                    ['image_1.jpg', '18', 'April', '2020'],
                    ['image_2.jpg', '18', 'April', '2020'],
                    ['image_3.jpg', '18', 'April', '2020'],
                    ['image_4.jpg', '18', 'April', '2020'],
                    ['image_5.jpg', '18', 'April', '2020'],
                    ['image_6.jpg', '18', 'April', '2020'],
                    ['image_7.jpg', '18', 'April', '2020'],
                    ['image_8.jpg', '18', 'April', '2020'],
                    ['image_9.jpg', '18', 'April', '2020']
                ];

                foreach ($blogs as $blog):
                ?>

                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry justify-content-end">
                        <div class="text text-center">
                            <a href="index.php?page=blog-single" class="block-20 img"
                               style="background-image: url('Views/front/assets/images/<?php echo $blog[0]; ?>');">
                            </a>

                            <div class="meta text-center mb-2 d-flex align-items-center justify-content-center">
                                <div>
                                    <span class="day"><?php echo $blog[1]; ?></span>
                                    <span class="mos"><?php echo $blog[2]; ?></span>
                                    <span class="yr"><?php echo $blog[3]; ?></span>
                                </div>
                            </div>

                            <h3 class="heading mb-3">
                                <a href="index.php?page=blog-single">Social Media Risks To Mental Health</a>
                            </h3>

                            <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>

            </div>

            <!-- Pagination -->
            <div class="row mt-5">
                <div class="col text-center">
                    <div class="block-27">
                        <ul>
                            <li><a href="#">&lt;</a></li>
                            <li class="active"><span>1</span></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li><a href="#">5</a></li>
                            <li><a href="#">&gt;</a></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <!-- Spinner -->
    <?php require_once __DIR__ . '/../includes/spinner.php'; ?>

    <!-- Scripts -->
    <?php require_once __DIR__ . '/../includes/scripts.php'; ?>

</body>
</html>
