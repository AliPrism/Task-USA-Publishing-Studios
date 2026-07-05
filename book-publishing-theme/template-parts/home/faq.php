<?php

$faqs = [

    [
        'question' => 'How long does it take to write and publish a book?',
        'answer'   => 'Most projects take between 4–9 months depending on the book length, genre, and the level of writing, editing, and publishing support required.'
    ],

    [
        'question' => 'Do you keep any rights or royalties on my book?',
        'answer'   => 'No. You retain 100% ownership of your book, royalties, intellectual property, and publishing rights.'
    ],

    [
        'question' => 'Is ghostwriting confidential?',
        'answer'   => 'Absolutely. Every project is protected by a strict Non-Disclosure Agreement (NDA), ensuring complete confidentiality.'
    ],

    [
        'question' => 'Will my book be available on Amazon and in bookstores?',
        'answer'   => 'Yes. We publish to Amazon Kindle, paperback, hardcover, audiobook platforms, and thousands of bookstores and libraries worldwide.'
    ],

    [
        'question' => 'Do you help with book marketing after launch?',
        'answer'   => 'Yes. We provide launch campaigns, PR outreach, advertising, Amazon optimization, and long-term marketing strategies.'
    ],

    [
        'question' => 'Can you write in my voice if I have never written before?',
        'answer'   => 'Yes. Our discovery process includes detailed interviews and research to accurately capture your unique voice and style.'
    ],

    [
        'question' => 'What genres do you specialize in?',
        'answer'   => 'We specialize in business, memoir, self-help, fiction, thrillers, children’s books, and many other genres.'
    ],

    [
        'question' => 'How do payments work?',
        'answer'   => 'Projects are divided into fixed-price milestones tied to clear deliverables, with complete pricing transparency.'
    ]

];

?>

<section id="faq" class="faq-section py-5">

    <div class="container">

        <!-- Section Heading -->

        <div class="text-center mb-5">

            <span class="section-subtitle">

                Frequently Asked

            </span>

            <h2 class="display-5 fw-bold mt-3">

                Everything You're

                <span class="text-warning fst-italic">

                    Wondering.

                </span>

            </h2>

        </div>

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="accordion custom-accordion" id="faqAccordion">

                    <?php foreach($faqs as $index => $faq): ?>

                        <div class="accordion-item">

                            <h2 class="accordion-header" id="heading<?= $index; ?>">

                                <button
                                    class="accordion-button <?= $index != 0 ? 'collapsed' : ''; ?>"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?= $index; ?>"
                                    aria-expanded="<?= $index == 0 ? 'true' : 'false'; ?>"
                                    aria-controls="collapse<?= $index; ?>">

                                    <?= esc_html($faq['question']); ?>

                                </button>

                            </h2>

                            <div
                                id="collapse<?= $index; ?>"
                                class="accordion-collapse collapse <?= $index == 0 ? 'show' : ''; ?>"
                                data-bs-parent="#faqAccordion">

                                <div class="accordion-body">

                                    <?= esc_html($faq['answer']); ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>