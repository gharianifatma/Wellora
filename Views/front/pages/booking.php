
<?php
$pageTitle = 'Book an Appointment - Wellora';
$currentPage = 'services';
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
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a>
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a>
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"></span></a>
                            <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-dribbble"></span></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <!-- Hero section -->
    <section class="hero-wrap hero-wrap-2" style="background-image: url('Views/front/assets/images/bg_5.jpg');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate mb-5 text-center">
                    <p class="breadcrumbs mb-0">
                        <span class="mr-2">
                            <a href="index.php?page=home">Home <i class="fa fa-chevron-right"></i></a>
                        </span>
                        <span class="mr-2">
                            <a href="index.php?page=services">Services <i class="fa fa-chevron-right"></i></a>
                        </span>
                        <span>Booking <i class="fa fa-chevron-right"></i></span>
                    </p>
                    <h1 class="mb-0 bread">Book an Appointment</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form -->
    <section class="ftco-section">
        <div class="container">

            <div class="row justify-content-center pb-5">
                <div class="col-md-7 heading-section text-center ftco-animate">
                    <span class="subheading">Appointment</span>
                    <h2>Schedule Your Session</h2>
                    <p>Choose your therapist and the date that suits you.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8 ftco-animate">

                    <form action="#" method="post" class="appointment-form">

                        <div class="row">

                            <!-- Therapist -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="therapist">Select Therapist</label>
                                    <select name="therapist" id="therapist" class="form-control" required>
                                        <option value="">Choose a therapist</option>
                                        <option value="Lloyd Wilson">Lloyd Wilson</option>
                                        <option value="Rachel Parker">Rachel Parker</option>
                                        <option value="Ian Smith">Ian Smith</option>
                                        <option value="Alicia Henderson">Alicia Henderson</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Date -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Appointment Date</label>
                                    <input type="date" name="date" id="date" class="form-control" required>
                                </div>
                            </div>

                            <!-- Time -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="time">Appointment Time</label>
                                    <select name="time" id="time" class="form-control" required>
                                        <option value="">Choose a time</option>
                                        <option value="09:00">09:00</option>
                                        <option value="10:00">10:00</option>
                                        <option value="11:00">11:00</option>
                                        <option value="14:00">14:00</option>
                                        <option value="15:00">15:00</option>
                                        <option value="16:00">16:00</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Name -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Your full name" required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Your email" required>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" name="phone" id="phone" class="form-control" placeholder="Your phone number" required>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-md-12">
                                <div class="form-group text-center">
                                    <input type="submit" value="Confirm Appointment" class="btn btn-primary py-3 px-5">
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

    <?php require_once __DIR__ . '/../includes/spinner.php'; ?>

    <?php require_once __DIR__ . '/../includes/scripts.php'; ?>

</body>
</html>
