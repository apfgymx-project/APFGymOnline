<?php
// public/index.php
// Load configuration and model
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/models/Carousel.php';

// Start session
if (session_status() === PHP_SESSION_NONE)
    session_start();

// DB Connection and slides
$database = new Database();
$db = $database->getConnection();
$carousel = new Carousel($db);
$slides = $carousel->getAll();

// Include header (header must output opening <html> and <body>)
include ROOT_PATH . 'partials/header.php';
?>

<!-- main must be direct child of body (header.php should have opened <body>) -->
<main>

    <div class="container mt-4">

        <!-- Carousel Section -->
        <?php if (!empty($slides) && is_array($slides) && count($slides) > 0): ?>
            <div id="mainCarousel" class="carousel slide mb-5" data-bs-ride="carousel">

                <!-- indicators -->
                <?php if (count($slides) > 1): ?>
                    <div class="carousel-indicators">
                        <?php foreach ($slides as $i => $slide): ?>
                            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="<?= $i ?>"
                                    class="<?= $i === 0 ? 'active' : '' ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
                                    aria-label="Slide <?= $i + 1 ?>"></button>
                                <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="carousel-inner">
                    <?php
                    foreach ($slides as $i => $slide):
                        // sanitize values
                        $img = htmlspecialchars($slide['image']);
                        $title = htmlspecialchars($slide['title'] ?? '');
                        $caption = htmlspecialchars($slide['caption'] ?? '');
                        ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <img src="<?= BASE_URL . ltrim($img, '/') ?>"
                                 class="d-block w-100"
                                 alt="<?= $title ?: 'Carousel Slide' ?>"
                                 style="max-height:400px; object-fit:cover;">
                                <?php if ($title || $caption): ?>
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                                    <?php if ($title): ?><h5><?= $title ?></h5><?php endif; ?>
                                <?php if ($caption): ?><p><?= $caption ?></p><?php endif; ?>
                                </div>
                        <?php endif; ?>
                        </div>
    <?php endforeach; ?>
                </div>

    <?php if (count($slides) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
    <?php endif; ?>
            </div>

<?php else: ?>
            <!-- Fallback hero when no slides -->
            <div class="rounded bg-secondary text-white py-5 mb-5 text-center">
                <div class="container">
                    <h2 class="mb-2">Welcome to APF Gym</h2>
                    <p class="mb-0">No carousel slides available. Check back later.</p>
                </div>
            </div>
<?php endif; ?>

        <!-- Welcome Section -->
        <section class="text-center mb-4">
            <h1 class="fw-bold">Welcome to APF Gym Online Booking System</h1>
            <p class="lead">Manage coaches, members, and appointments with ease.</p>
        </section>

        <!-- Cards: Login & Member Registration -->
        <section class="row justify-content-center g-4 mb-5">
            <!-- Login Card -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Already a Member?</h5>
                        <p class="card-text flex-grow-1">Login to manage your account and bookings.</p>
                        <a href="<?= BASE_URL ?>login.php" class="btn btn-primary mt-auto">Login</a>
                    </div>
                </div>
            </div>

            <!-- Member Registration Card -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">New Here?</h5>
                        <p class="card-text flex-grow-1">Register now to submit your membership application.</p>
                        <a href="<?= BASE_URL ?>manager/register.php" class="btn btn-success mt-auto">Register</a>
                    </div>
                </div>
            </div>
        </section>

    </div> <!-- /.container -->

</main>

<?php
// Include footer (footer should close body/html)
include ROOT_PATH . 'partials/footer.php';
