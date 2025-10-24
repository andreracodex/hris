@section('front')
<section class="landing-home section-pb-space" id="home"><img class="img-fluid bg-img-cover"
        src="{{ asset('/assets/images/landing/landing-home/home-bg2.jpg') }}" alt="cover">
    <div class="custom-container">
        <div class="row">
            <div class="col-12">
                <div class="landing-home-contain">
                    <div>
                        <div class="landing-logo"><img class="img-fluid" src="{{ asset($data[2]->value) }}" alt="logo">
                        </div>
                        <h6>{{ $data[32]->value }}</h6>
                        <h2>{{ $post[0]->title }} <span>{{ $post[0]->slug }}</span></h2>
                        <p>{{ $post[0]->post }} </p><a class="btn-landing btn-lg" href="mailto:contact@buanamegah.com"
                            target="_blank">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="position-block">
        <div class="circle1 opicity3"></div>
        <div class="star"><i class="fa fa-asterisk"></i></div>
        <div class="star star1"><i class="fa fa-asterisk"></i></div>
        <div class="star star2 opicity3"><i class="fa fa-asterisk"></i></div>
        <div class="star star3"> <i class="fa fa-times"></i></div>
        <div class="star star4 opicity3"><i class="fa fa-times"></i></div>
        <div class="star star5 opicity3"> <i class="fa fa-times"></i></div>
        <ul class="animat-block">
            <li><img class="img-fluid img-parten top-parten"
                    src="{{ asset('/assets/images/landing/landing-home/home-position/img-parten.png') }}" alt="patern">
                <div><img class="img-fluid img1 v-align-t m-t-30"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-1.jpg') }}" alt="image1"><img
                        class="img-fluid img2 v-align-t"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-2.jpg') }}" alt="image2"><img
                        class="img-fluid img3 v-align-b"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-3.jpg') }}" alt="image3"><img
                        class="img-fluid img4 v-align-b"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-4.jpg') }}" alt="image4"></div>
            </li>
            <li>
                <div>
                    <img class="img-fluid img5 js-tilt"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-5.png') }}" alt="image5">
                    <img class="img-fluid img6 v-align-c"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-6.jpg') }}" alt="image6">
                </div>
            </li>
            <li><img class="img-fluid img-parten bottom-parten"
                    src="{{ asset('/assets/images/landing/landing-home/home-position/img-parten.png') }}" alt="patern">
                <div><img class="img-fluid img7 v-align-t"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-7.jpg') }}" alt="image7"><img
                        class="img-fluid img8 v-align-t"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-8.jpg') }}" alt="image8"><img
                        class="img-fluid img9"
                        src="{{ asset('/assets/images/landing/landing-home/home-position/img-9.jpg') }}" alt="image9"></div>
            </li>
        </ul>
    </div>
</section>

@endsection
