<section class="feature-section pb-110 bg-img"
    data-background-image="{{ asset('assets/images/thumbs/feature-bg.png') }}"
    id="features">

    <div class="container">

        <div class="row">
            <div class="col-12">
                <div class="section-heading">
                    <h2 class="section-heading__title">@lang('Our Features')</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-3">
                @foreach($features as $feature)
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="feature-item text-center">
                            <span class="feature-item__icon">
                                <img src="{{ asset('storage/'.$feature->icon) }}" alt="icon">
                            </span>
                            <h6 class="feature-item__title">{{ $feature->title }}</h6>
                            <p class="feature-item__desc">{{ $feature->description }}</p>
                        </div>
                    </div>
                @endforeach
        </div>

    </div>
</section>
