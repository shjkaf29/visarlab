<section class="beneficial-section py-110 bg-img" data-background-image="{{ asset('assets/images/thumbs/beneficial-bg.png') }}" id="beneficial">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-9">
                <div class="section-heading">
                    <h2 class="section-heading__title">{{ $benefit->section_title ?? 'Who will be  Beneficial by this software' }}</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center g-3">
                @foreach($beneficial as $item)
                    <div class="col-xl-3 col-lg-4 col-sm-6 col-xsm-6">
                        <div class="beneficial-item text-center">
                            <div class="beneficial-item__thumb">
                                @if($item->image)
                                    <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}">
                                @endif
                            </div>
                            <h6 class="beneficial-item__title">
                                {{ $item->title }}
                            </h6>
                        </div>
                    </div>
                @endforeach
                <a href="#" class="section-link">@lang('See More Benifits')</a>
            </div>
        </div>
    </div>
</section>