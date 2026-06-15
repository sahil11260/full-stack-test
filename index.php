<?php

include 'config/db.php';

$query = "SELECT * FROM tabs";
$result = $conn->query($query);

$tabs = [];

while($row = $result->fetch_assoc()){
    $tabs[] = $row;
}

?>


<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DelphianLogic</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<section class="hero-section">
    <div class="container">

        <h1 class="text-center text-white">
            DelphianLogic in Action
        </h1>

        <p class="text-center text-white mb-5">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean commodo.
        </p>

        <div class="row content-wrapper g-0">

            <!-- Left Tabs (desktop only) -->
            <div class="col-md-3 tabs-section d-none d-md-block">

                <?php foreach($tabs as $index => $tab){ ?>

                    <div class="tab-item <?php echo ($index == 0) ? 'active' : ''; ?>" data-id="<?php echo $tab['id']; ?>">

                        <img
                            src="assets/images/<?php echo $tab['icon']; ?>"
                            width="30"
                            style="margin-right:10px;">

                        <?php echo $tab['title']; ?>

                    </div>

                <?php } ?>

            </div>

            <!-- Center Content -->
            <div class="col-md-5 slider-section">

                <div id="tabCarousel" class="carousel slide slider-carousel" data-bs-ride="false">
                    <div class="carousel-inner">

                        <?php foreach($tabs as $index => $tab){ ?>
                            <div class="carousel-item <?php echo ($index == 0) ? 'active' : ''; ?>"
                                 data-tab-id="<?php echo $tab['id']; ?>"
                                 data-title="<?php echo htmlspecialchars($tab['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                 data-subtitle="<?php echo htmlspecialchars($tab['subtitle'], ENT_QUOTES, 'UTF-8'); ?>"
                                 data-description="<?php echo htmlspecialchars($tab['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                 data-image="<?php echo htmlspecialchars($tab['image'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="content-box">
                                    <span class="tag slide-subtitle">
                                        <?php echo strtoupper($tab['subtitle']); ?>
                                    </span>

                                    <h2 class="mt-4 mb-4 slide-description">
                                        <?php echo $tab['description']; ?>
                                    </h2>

                                    <a href="#" class="text-white text-decoration-none fw-bold">
                                        Learn More →
                                    </a>
                                </div>
                            </div>
                        <?php } ?>

                    </div>

                    <button class="carousel-control-prev slider-arrow slider-arrow-prev" type="button" data-bs-target="#tabCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next slider-arrow slider-arrow-next" type="button" data-bs-target="#tabCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

            </div>

            <!-- Right Image -->
            <div class="col-md-4 image-section">

                <?php if(!empty($tabs)) { ?>

                    <img
                        id="mainImage"
                        src="assets/images/<?php echo $tabs[0]['image']; ?>"
                        class="img-fluid"
                        alt="<?php echo $tabs[0]['title']; ?>">

                <?php } ?>

            </div>

        </div>

        <!-- Mobile accordion -->
        <div class="accordion d-block d-md-none mt-4" id="mobileTabsAccordion">
            <?php foreach($tabs as $index => $tab){ ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-<?php echo $tab['id']; ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $tab['id']; ?>" aria-expanded="false" aria-controls="collapse-<?php echo $tab['id']; ?>">
                            <span class="me-2"><img src="assets/images/<?php echo $tab['icon']; ?>" width="24" alt=""></span>
                            <?php echo htmlspecialchars($tab['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </button>
                    </h2>
                    <div id="collapse-<?php echo $tab['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?php echo $tab['id']; ?>" data-bs-parent="#mobileTabsAccordion">
                        <div class="accordion-body bg-white text-dark">
                            <p class="mb-2 fw-semibold text-uppercase text-primary">
                                <?php echo htmlspecialchars($tab['subtitle'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            <p class="mb-3">
                                <?php echo htmlspecialchars($tab['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            <?php if(!empty($tab['image'])) { ?>
                                <img src="assets/images/<?php echo htmlspecialchars($tab['image'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($tab['title'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>