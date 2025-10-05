<section id="faq" class="faq">
    <div class="container">
        <div class="row text-center">
            <h1 class="display-3 fw-bold text-uppercase">faq</h1>
            <div class="heading-line"></div>
            <p class="lead">frequently asked questions, get knowledge befere hand</p>
        </div>
        <!-- START FAQ SECTION -->
<div class="row mt-5">
    <div class="col-md-12">
        <h2 class="mb-4 text-center">Frequently Asked Questions</h2>

        <div class="accordion" id="accordionExample">
            <?php if (!empty($faqs)): ?>
                <?php foreach ($faqs as $index => $faq): ?>
                    <div class="accordion-item shadow mb-3">
                        <h2 class="accordion-header" id="heading<?= $index ?>">
                            <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?>" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse<?= $index ?>" 
                                    aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" 
                                    aria-controls="collapse<?= $index ?>">
                                <?= htmlspecialchars($faq['question']); ?>
                            </button>
                        </h2>
                        <div id="collapse<?= $index ?>" 
                             class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" 
                             aria-labelledby="heading<?= $index ?>" 
                             data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <?= nl2br(htmlspecialchars($faq['answer'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No FAQs available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

    </div>
</section>
