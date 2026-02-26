<section class="testimonials py-110">
    <div class="container">

        <div class="row">
            <div class="col-12">
                <div class="section-heading">
                    <h2 class="section-heading__title">
                        What Say`s Our Happy Client
                    </h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-3">

            @foreach($testimonials as $item)
            <div class="col-lg-6 col-md-10">
                <div class="testimonail-card">

                    <div class="testimonail-card__top">
                        <div class="rating-wrapper">
                            <ul class="rating-list">
                                @for($i = 1; $i <= 5; $i++)
                                    <li class="rating-list__item">
                                        <i class="icon-star {{ $i <= $item->rating ? 'text-warning' : '' }}"></i>
                                    </li>
                                @endfor
                            </ul>
                            <h6 class="text">
                                {{ $item->title }}
                            </h6>
                        </div>

                        <h6 class="testimonail-card__name">
                            By <span class="text--base">{{ $item->name }}</span>
                        </h6>
                    </div>

                    <p class="testimonail-card__desc">
                        {{ $item->message }}
                    </p>

                </div>
            </div>
            @endforeach

        </div>

    </div>
</section>