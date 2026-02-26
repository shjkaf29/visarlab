<section class="pricing-section pb-110" id="pricing">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="section-heading text-center mb-5">
                    <h2 class="section-heading__title">Our Pricing Plan</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-4">

            @forelse($pricings as $plan)

                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="pricing-item shadow-sm h-100">

                            <div class="pricing-item__heading text-center p-4 bg-light"
                                style="background-image: url('{{ asset('assets/images/thumbs/pricing-header-bg.png') }}'); background-size: cover;">
                                
                                <h5 class="pricing-item__category text-dark">{{ $plan->name }}</h5>
                                <h3 class="pricing-item__price text-dark">
                                    {{ $plan->price }}
                                    <sub>{{ $plan->duration }}</sub>
                                </h3>

                            </div>

                            <div class="pricing-item__content p-4">

                                <ul class="pricing-features mt-2 text-gray-700 dark:text-gray-200">
                                    <li class="text-sm">{{ $plan->features ?? '' }}</li>
                                </ul>

                                <a href="{{ $plan->button_link ?? '#' }}" class="btn btn-outline--base w-100">
                                    {{ $plan->button_text ?? 'Get Started Now' }}
                                </a>

                            </div>

                        </div>
                    </div>

                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No pricing plans available.</p>
                    </div>
                @endforelse

        </div>

    </div>
</section>

