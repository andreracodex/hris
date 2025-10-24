<!--footer start-->
<section class="landing-footer section-py-space light-bg" id="footer">
    <div class="custom-container">
        <div class="row">
            <div class="col-12">
                <div class="footer-contain">
                    <div class="row">
                        <!-- group -->
                        <div class="col-12">
                            <div class="rating-wrraper">
                                <p><img src="{{ asset('/assets/images/other-images/icons/paper.png') }}" style="width:80px;"
                                        alt="mission" /> </p>
                            </div>
                            <!-- content -->
                            <h2 class="mb-5">CONTACT US</h2>
                            <p>
                                <span></span>Factory: <b><a class="text text-black-50">{{ ($data[20]->value) }}<br> {{ ($data[21]->value) }},  {{ ($data[23]->value) }},  {{ ($data[22]->value) }},  {{ ($data[24]->value) }}</a></b>
                            </p>
                            <p>
                                <span>Tel.</span><a class="text text-primary">{{ $data[25]->value }}</a>
                                <span> Fax.</span><a class="text text-primary"> +62 343 655054</a>
                            </p>
                            <p>
                                <span>Head Office: </span><a class="text text-primary"> {{ ($data[41]->value) }}, {{ ($data[42]->value) }}, {{ ($data[43]->value) }}, {{ ($data[44]->value) }} - {{ ($data[24]->value) }}</a><br>
                                <span>E-mail: </span><a class="text text-primary"> {{ ($data[26]->value) }}</a><br>
                                <span>Instagram: </span><a class="text text-primary" href="https://www.instagram.com/pt_buanamegah/"> @pt_buanamegah</a>
                            </p>
                        </div>
                    </div>
                    {{-- <div class="footer-contain">
                        <div class="rating-wrraper">
                            <p><img src="{{ asset('/assets/images/other-images/icons/paper.png') }}" style="width:80px;"
                                    alt="mission" /> </p>
                        </div>
                        <h2>{{ $post[2]->title }}</h2>
                        <p>{{ $post[2]->post }} </p>
                        <ul class="star-rate">
                            <li><i class="fa fa-star font-warning"></i></li>
                            <li><i class="fa fa-star font-warning"></i></li>
                            <li><i class="fa fa-star font-warning"></i></li>
                            <li><i class="fa fa-star font-warning"></i></li>
                            <li><i class="fa fa-star font-warning"></i></li>
                        </ul>
                    </div> --}}
                </div>
            </div>
        </div>
</section>
<div class="sub-footer">
    <div class="custom-container">
        <div class="row">
            <div class="col-md-6 col-sm-4">
                <div class="footer-contain"><a style="width: auto;"><img class="img-fluid"
                            src="{{ asset($data[0]->value) }}" alt="logo-footer">
                        {{ ($data[33]->value) }}</a>
                </div>
            </div>
            <div class="col-md-6 col-sm-8">
                <div class="footer-contain">
                    <p class="mb-0">Copyright {{ date("Y") }} © {{ ($data[38]->value) }}
                        <i class="fa fa-heart font-secondary"></i></p>

                </div>
                {{-- <div class="footer-contain">
                <p class="text-small">
                    @if($location)
                        IP: {{ $location->ip }},<br> Name: {{ $location->countryName }},<br> Country Code:
                {{ $location->countryCode }},<br> Region Code: {{ $location->regionCode }},<br>
                Region Name: {{ $location->regionName }},<br> City Name: {{ $location->cityName }},<br> - Zip Code:
                {{ $location->zipCode }},<br> Latitude: {{ $location->latitude }},<br>
                Longitude: {{ $location->longitude }}
                @endif
                </p>
            </div> --}}
        </div>
    </div>
</div>
</div>
<!--footer end-->
