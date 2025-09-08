@php
    $settings = get_genneral_setting();
@endphp


<!-- Footer-Nav-Sec-Open -->
<section>
    <div class="footer_nav wrapper">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-3 text-center">
                    <img src="{{ asset('storage/'.$settings->email_logo)}}" alt="" class="img-fluid" />
                </div>
                <div class="col-lg-4 col-md-8 mt-lg-0 mt-md-0 mt-sm-5">
                    <div class="newsletter">
                        <h5>{{ $settings->ft_text_1 }}</h5>
                        <p>{{ $settings->ft_text_2 }}</p>
                    </div>
                </div>
                <div class="col-lg-5 mt-lg-0 mt-sm-5">
                    <div class="news-input">
                        <form action="" class="d-flex">
                            <input type="email" name="email" placeholder="Enter Your Mail Here" />
                            <button type="submit">SUBMIT</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer-Nav-Sec-Close -->

<!-- Footer-Sec-Open -->
<footer>
    <div class="footer_sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="footer_items">
                        <h3>About Us</h3>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed
                            do eiusmod tempor incididunt ut labore et dolore magna aliq ua
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 text-center">
                    <div class="footer_items">
                        <h3>About Us</h3>
                        <a href="#">Lorem Ipsum</a>
                        <a href="#">Lorem Ipsum</a>
                        <a href="#">Lorem Ipsum</a>
                        <a href="#">Lorem Ipsum</a>
                    </div>
                </div>
                <div class="col-lg-3 text-center">
                    <div class="footer_items">
                        <h3>Services</h3>
                        <a href="#">Lorem Ipsum</a>
                        <a href="#">Lorem Ipsum</a>
                        <a href="#">Lorem Ipsum</a>
                        <a href="#">Lorem Ipsum</a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="footer_items ft-line">
                        <h3>Contact Us</h3>
                        <ul>
                            <li class="d-flex">
                                <span><img src="{{ asset('Frontend/images/pointer.png') }}" alt="address" /></span><a
                                    href="#">{{ $settings->address }}</a>
                            </li>
                            <li class="d-flex">
                                <span><img src="{{ asset('Frontend/images/email-env.png') }}" alt="email" /></span><a
                                    href="mailto:Lorum@ipsum.com">{{ $settings->email }}</a>
                            </li>
                            <li class="d-flex">
                                <span><img src="{{ asset('Frontend/images/phone.png') }}" alt="phone" /></span><a
                                    href="tel:+(123)123-456-7890">{{ $settings->phone }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-lg-3 text-center">
                        <div class="social-media-icons">
                            <ul class="m-0">
                                <a href="{{ $settings->facebook }}" target="_blank">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="{{ $settings->instagram }}" target="_blank">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                                <a href="{{ $settings->twitter }}" target="_blank">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <a href="{{ $settings->linkedin }}" target="_blank">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </ul>

                        </div>
                    </div>

                    <div class="col-lg-6 mt-lg-0 mt-sm-3 text-center">
                        <div class="copy">
                            <p class="m-0">{{ $settings->footer_text }}</p>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center mt-sm-3">
                        <div class="cards">
                            <img src="{{ asset('storage/'. $settings->card_images) }}" alt="cards" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer-Sec-Close -->
