@extends('front_web.template.layouts.app')
@section('content')
    <!-- PAGE TITLE
            ================================================== -->
    <section class="page-title-section2 bg-img cover-background top-position1" data-overlay-dark="4"
        data-background="{{ asset('front_web/img/bg/bg9.jpg') }}">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Contact</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="home-default.html">Home</a></li>
                        <li><a href="#!">Contact</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- CONTACT
            ================================================== -->
    <section class="md">
        <div class="container">
            <div class="row">
                <!-- contact form -->
                <div class="col-lg-6 mb-1-9 mb-lg-0">
                    <div class="section-heading left">
                        <h3>Let's talk about your business</h3>
                    </div>
                    <div class="contact-form-box">
                        <form class="contact quform" action="quform/contact.php" method="post"
                            enctype="multipart/form-data" onclick="">
                            <div class="quform-elements">
                                <div class="row">

                                    <!-- Begin Text input element -->
                                    <div class="col-md-6">
                                        <div class="quform-element form-group">
                                            <div class="quform-input">
                                                <input class="form-control" id="name" type="text" name="name"
                                                    placeholder="Your name here" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Text input element -->

                                    <!-- Begin Text input element -->
                                    <div class="col-md-6">
                                        <div class="quform-element form-group">
                                            <div class="quform-input">
                                                <input class="form-control" id="email" type="text" name="email"
                                                    placeholder="Your email here" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Text input element -->

                                    <!-- Begin Text input element -->
                                    <div class="col-md-6">
                                        <div class="quform-element form-group">
                                            <div class="quform-input">
                                                <input class="form-control" id="subject" type="text" name="subject"
                                                    placeholder="Your subject here" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Text input element -->

                                    <!-- Begin Text input element -->
                                    <div class="col-md-6">
                                        <div class="quform-element form-group">
                                            <div class="quform-input">
                                                <input class="form-control" id="phone" type="text" name="phone"
                                                    placeholder="Your phone here" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Text input element -->

                                    <!-- Begin Textarea element -->
                                    <div class="col-md-12">
                                        <div class="quform-element form-group">
                                            <div class="quform-input">
                                                <textarea class="form-control h-100" id="message" name="message" rows="3" placeholder="Tell us a few words"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Textarea element -->

                                    <!-- Begin Captcha element -->
                                    <div class="col-md-12">
                                        <div class="quform-element">
                                            <div class="form-group">
                                                <div class="quform-input">
                                                    <input class="form-control" id="type_the_word" type="text"
                                                        name="type_the_word" placeholder="Type the below word" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="quform-captcha">
                                                    <div class="quform-captcha-inner">
                                                        <img src="quform/images/captcha/courier-new-light.png"
                                                            alt="...">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Captcha element -->

                                    <!-- Begin Submit button -->
                                    <div class="col-md-12">
                                        <div class="quform-submit-inner">
                                            <button class="butn" type="submit"><span>Sumbit comment</span></button>
                                        </div>
                                        <div class="quform-loading-wrap text-start"><span class="quform-loading"></span>
                                        </div>
                                    </div>
                                    <!-- End Submit button -->

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- end contact form  -->

                <!-- contact detail -->
                <div class="col-lg-6">
                    <div class="contact-info-box ps-lg-1-9">
                        <div class="row">
                            <div class="col-12">
                                <div class="contact-info-section mt-0 pt-0">

                                    <h4>Get in Touch</h4>
                                    <p>Tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis
                                        nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis
                                        aute irure dolor in reprehenderit in voluptate velit esse consequat.</p>

                                </div>
                            </div>
                            <div class="col-12">
                                <div class="contact-info-section">

                                    <h4>The Office</h4>
                                    <ul class="mb-0 ps-0 list-unstyled">
                                        <li class="mb-2">
                                            <p><i class="fas fa-map-marker-alt text-center"></i> <strong>Address:</strong>
                                                Regina ST, London, SK 8GH.</p>
                                        </li>
                                        <li class="mb-2">
                                            <p><i class="fas fa-phone text-center"></i> <strong>Phone:</strong> (+44) 123
                                                456 789</p>
                                        </li>
                                        <li>
                                            <p><i class="far fa-envelope text-center"></i> <strong>Email:</strong> <a
                                                    href="#!">email@youradress.com</a></p>
                                        </li>
                                    </ul>

                                </div>
                            </div>
                            <div class="col-12">
                                <div class="contact-info-section border-none pb-0 mb-0">

                                    <h4>Business Hours</h4>
                                    <ul class="list-style-2">
                                        <li>Monday - Friday - 9am to 5pm</li>
                                        <li>Saturday - 9am to 2pm</li>
                                        <li>Sunday - Closed</li>
                                    </ul>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end contact detail -->
            </div>
        </div>
    </section>
@endsection
