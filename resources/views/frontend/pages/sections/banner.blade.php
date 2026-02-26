<section class="banner-section bg-img" data-background-image="assets/images/thumbs/banner-bg.png">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-11 text-center">
                <div class="banner-content">
                    <span class="banner-shape one"><img src="assets/images/shapes/1.png" alt=""></span>
                    <span class="banner-shape two"><img src="assets/images/shapes/3.png" alt=""></span>
                    <span class="banner-shape three"><img src="assets/images/shapes/4.png" alt=""></span>
                    <h1 class="banner-content__title">
                        <span class="text--base">{{ $banner->small_heading ?? 'AppoinLab' }}</span> {{ $banner->heading ?? ' Your Appoinment Process with Our Software Template' }}
                    </h1>
                    <p class="banner-content__desc">
                        {{ $banner->description ?? 'Begin making your fantasy appointment with a definitive multi vendor appointment also you can unlimited project like you want.' }}
                    </p>
                </div>
                <div class="banner-screenshot">
                    <span class="banner-shape four"><img src="" alt=""></span>
                    @if(!empty($banner->image))
                        <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner Image">
                    @else
                        <img src="{{ asset('assets/images/thumbs/banner-screenshot-2.png') }}" alt="Banner Image">
                    @endif
                </div>              
            </div>
        </div>
    </div>
</section>