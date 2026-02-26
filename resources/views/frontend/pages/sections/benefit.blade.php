<section class="benefit-section pb-110" id="benefits">
    <div class="container">
        <div class="row justify-content-center">

            {{-- LEFT CONTENT --}}
            <div class="col-xl-6 col-lg-6 col-md-7">
                <div class="benefit">

                    <h2 class="benefit__title">
                        {{ $benefit->title ?? 'What is Benefits of AppointLab Software' }}
                    </h2>

                    <p class="benefit__desc">
                        {{ $benefit->description ?? 'AppointLab AppoinLab software for the process of scheduling and managing appointments, bookings, and reservations for businesses' }}
                    </p>

                    <ul class="benefit__list">

                        <li class="benefit__item">
                            <h6 class="title">{{ $benefit->item1_title ?? 'Time Efficiency' }}</h6>
                            <p class="desc">{{ $benefit->item1_desc ?? 'Automates appointment scheduling, reducing the need for manual coordination and communication.' }}</p>
                        </li>

                        <li class="benefit__item">
                            <h6 class="title">{{ $benefit->item2_title ?? 'Improved Customer Experience' }}</h6>
                            <p class="desc">{{ $benefit->item2_desc ?? 'Provides a convenient and user-friendly experience for clients, enhancing customer satisfaction.' }}</p>
                        </li>

                    </ul>

                    <a href="{{ $benefit->button_link ?? '#' }}" class="section-link">
                        See More Benefits
                    </a>

                </div>
            </div>

            {{-- RIGHT IMAGES --}}
            <div class="col-xl-6 col-lg-6 col-md-5">
                <div class="benefit-thumb">

                    <span class="one">
                        <img src="{{ $benefit && $benefit->image1 ? asset('storage/'.$benefit->image1) : asset('assets/images/thumbs/benefit-01.png') }}" alt="">
                    </span>

                    <span class="two">
                        <img src="{{ $benefit && $benefit->image2 ? asset('storage/'.$benefit->image2) : asset('assets/images/thumbs/benefit-02.png') }}" alt="">
                    </span>

                </div>
            </div>

        </div>
    </div>
</section>

