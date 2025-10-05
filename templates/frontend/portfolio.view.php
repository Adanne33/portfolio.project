<section id="portfolio" class="portfolio">
    <div class="container">
        <div class="row text-center mt-5">
            <h1 class="display-3 fw-bold text-capitalize">Latest work</h1>
            <div class="heading-line"></div>
            <p class="lead">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Sint porro temporibus distinctio.
            </p>
        </div>

        <!-- FILTER BUTTONS  -->
        <div class="row mt-5 mb-4 g-3 text-center">
            <div class="col-md-12">
                <button class="btn btn-outline-primary" type="button">All</button>
                <button class="btn btn-outline-primary" type="button">Websites</button>
                <button class="btn btn-outline-primary" type="button">Design</button>
                <button class="btn btn-outline-primary" type="button">Mockup</button>
            </div>
        </div>

        <!-- START THE PORTFOLIO ITEMS  -->
        <div class="row">
            <?php foreach ($works as $work): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-box shadow">
                        <img src="<?= htmlspecialchars($work['image']) ?>" 
                             alt="<?= htmlspecialchars($work['title']) ?>" 
                             class="img-fluid">
                        <div class="portfolio-info">
                            <div class="caption">
                                <h4><?= htmlspecialchars($work['title']) ?></h4>
                                <p><?= htmlspecialchars($work['category']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

