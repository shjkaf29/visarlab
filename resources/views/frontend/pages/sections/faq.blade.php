<section class="faq-section pb-110 bg-img" data-background-image="{{ asset('assets/images/thumbs/faq-bg.png') }}" id="faq">
    <div class="container">
        <h2 class="text-center mb-5">@lang("What People Want to Know About Us")</h2>

        <div class="accordion">
            @forelse($faqs as $faq)
                <div class="accordion-item mb-2 border rounded">
                    <div class="accordion-header p-2 bg-light">
                        {{ $faq->question }}
                    </div>
                    <div class="accordion-body p-2 border-top">
                        {{ $faq->answer }}
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No FAQs available at the moment.</p>
            @endforelse
        </div>
    </div>
</section>