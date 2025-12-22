

@extends('front_web.template.layouts.app')
@section('content')



     

        <!-- REVOLUTION SLIDER
        ================================================== -->
        <div class="rev_slider_wrapper fullscreen custom-controls custom-paragraph">
            <div id="rev_slider_2" class="rev_slider fullscreenbanner" style="display: none;" data-version="5.4.5">
                <ul>
                    <li data-transition="parallaxtoright">

                        <!-- overlay -->
                        <div class="opacity-extra-medium bg-black z-index-1"></div>

                        <img src="{{ asset('template/img/slider/slide3.jpg') }}" alt="slide1" class="rev-slidebg">

                        <!-- layer 1 -->
                        <div class="tp-caption tp-resizeme max-style alt-font" id="slide-1-layer-1" data-x="['left','left','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['40','40','0','0']" data-voffset="['-100','-100','-100','-120']" data-width="none" data-height="none" data-whitespace="nowrap" data-transform_idle="o:1;" data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-start="1000" data-splitin="chars" data-splitout="none" data-responsive_offset="on" data-elementdelay="0.05" style="z-index: 5; white-space: nowrap; color: #fff; font-weight: 700; text-transform: uppercase;">Be <span>inspired</span> by Best
                        </div>
                        <!-- end layer 1 -->

                        <!-- layer nr. 2 -->
                        <div class="tp-caption tp-resizeme slider-text" id="slide-1-layer-2" data-x="['left','left','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['45','45','0','0']" data-voffset="['-20','-20','-20','-40']" data-fontsize="['18','20','20','20']" data-lineheight="['30','30','28','28']" data-width="none" data-height="none" data-transform_idle="o:1;" data-transform_in="x:[175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-mask_in="x:[-100%];y:0;s:inherit;e:inherit;" data-start="2500" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="z-index: 5; white-space: nowrap; color: #fff; line-height: 22px;">
                            <p class="white-space px-3 px-md-0">Exhaustive technology of implementing Multipurpose projects is putting your project successful.</p>
                        </div>
                        <!-- layer nr. 3 -->
                        <div class="tp-caption tp-resizeme" id="slide-1-layer-3" data-x="['left','left','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['40','40','0','0']" data-voffset="['65','65','65','65']" data-fontsize="['14','14','14','14']" data-lineheight="['24','24','24','24']" data-width="none" data-height="none" data-transform_idle="o:1;" data-transform_in="y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;s:2000;e:Power4.easeInOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-start="2800" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="z-index: 5; white-space: nowrap; line-height: 22px;"><a href="#!" class="butn primary"><span>Buy Template</span></a>
                        </div>
                    </li>
                    <li data-transition="parallaxtoright">

                        <!-- overlay -->
                        <div class="opacity-extra-medium bg-black z-index-1"></div>

                        <img src="{{ asset('template/img/slider/slide1.jpg') }}" alt="slide2" class="rev-slidebg">
                        <!-- layer 1 -->
                        <div class="tp-caption tp-resizeme max-style alt-font" id="slide-2-layer-1" data-x="['center','center','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['0','0','0','0']" data-voffset="['-100','-100','-100','-120']" data-width="none" data-height="none" data-whitespace="nowrap" data-transform_idle="o:1;" data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-start="1000" data-splitin="chars" data-splitout="none" data-responsive_offset="on" data-elementdelay="0.05" style="z-index: 5; white-space: nowrap; color: #fff; font-weight: 700; text-transform: uppercase;">We <span>Think</span> different
                        </div>
                        <!-- end layer 1 -->

                        <!-- layer nr. 2 -->
                        <div class="tp-caption tp-resizeme slider-text" id="slide-2-layer-2" data-x="['center','center','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['0','0','0','0']" data-voffset="['-20','-20','-20','-40']" data-fontsize="['18','20','20','20']" data-lineheight="['30','30','28','28']" data-width="none" data-height="none" data-transform_idle="o:1;" data-transform_in="x:[175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-mask_in="x:[-100%];y:0;s:inherit;e:inherit;" data-start="2500" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="z-index: 5; white-space: nowrap; color: #fff; text-align: center;">
                            <p class="white-space text-center px-3 px-md-0">Exhaustive technology of implementing Multipurpose projects is putting your project successful.</p>
                        </div>
                        <!-- layer nr. 3 -->
                        <div class="tp-caption tp-resizeme" id="slide-2-layer-3" data-x="['center','center','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['0','0','0','0']" data-voffset="['65','65','65','65']" data-fontsize="['18','18','14','14']" data-lineheight="['26','26','22','22']" data-width="none" data-height="none" data-transform_idle="o:1;" data-transform_in="y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;s:2000;e:Power4.easeInOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-start="2800" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="z-index: 5; white-space: nowrap; line-height: 22px;"><a href="#!" class="butn primary"><span>Buy Template</span></a>
                        </div>
                    </li>
                    <li data-transition="parallaxtoright">

                        <!-- overlay -->
                        <div class="opacity-extra-medium bg-black z-index-1"></div>

                        <img src="{{ asset('template/img/slider/slide7.jpg') }}" alt="slide3" class="rev-slidebg">

                        <!-- layer 1 -->
                        <div class="tp-caption tp-resizeme max-style alt-font" id="slide-3-layer-1" data-x="['right','right','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['40','40','0','0']" data-voffset="['-100','-100','-100','-120']" data-width="none" data-height="none" data-whitespace="nowrap" data-transform_idle="o:1;" data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-start="1000" data-splitin="chars" data-splitout="none" data-responsive_offset="on" data-elementdelay="0.05" style="z-index: 5; white-space: nowrap; color: #fff; font-weight: 700; text-transform: uppercase;">We Build <span>Solution</span>
                        </div>
                        <!-- end layer 1 -->

                        <!-- layer nr. 2 -->
                        <div class="tp-caption tp-resizeme slider-text" id="slide-3-layer-2" data-x="['right','right','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['45','45','0','0']" data-voffset="['-20','-20','-20','-40']" data-fontsize="['18','20','20','20']" data-lineheight="['30','30','28','28']" data-width="none" data-height="none" data-transform_idle="o:1;" data-transform_in="x:[175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-mask_in="x:[-100%];y:0;s:inherit;e:inherit;" data-start="2500" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="z-index: 5; white-space: nowrap; color: #fff; line-height: 22px; text-align: right;">
                            <p class="white-space text-end px-3 px-md-0">Exhaustive technology of implementing Multipurpose projects is putting your project successful.</p>
                        </div>
                        <!-- layer nr. 3 -->
                        <div class="tp-caption tp-resizeme" id="slide-3-layer-3" data-x="['right','right','center','center']" data-y="['middle','middle','middle','middle']" data-hoffset="['40','40','0','0']" data-voffset="['65','65','65','65']" data-fontsize="['18','18','14','14']" data-lineheight="['26','26','22','22']" data-width="none" data-height="none" data-transform_idle="o:1;" data-transform_in="y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;s:2000;e:Power4.easeInOut;" data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;" data-start="2800" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="z-index: 5; white-space: nowrap; line-height: 22px;"><a href="#!" class="butn primary"><span>Buy Template</span></a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- SERVICES
        ================================================== -->
        <section class="md">
            <div class="container">
                <div class="text-center section-heading">
                    <h2>Our Services</h2>
                    <p class="w-95 w-md-75 w-lg-55">Business consectetur adipisicing elit eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation consequat.</p>
                </div>
                <div class="row mt-n1-9">
                    <div class="services-block-two col-lg-4 col-md-6 mt-1-9">
                        <div class="inner-box">
                            <div class="icon-box">
                                <span class="ti-ruler-pencil"></span>
                            </div>
                            <h2>01</h2>
                            <h3><a href="#!">Content Marketing</a></h3>
                            <p>We help you to grow up your business and solution for your impressive projects.</p>
                        </div>
                    </div>
                    <div class="services-block-two col-lg-4 col-md-6 mt-1-9">
                        <div class="inner-box">
                            <div class="icon-box">
                                <span class="ti-world"></span>
                            </div>
                            <h2>02</h2>
                            <h3><a href="#!">Finance Analysis</a></h3>
                            <p>We help you to grow up your business and solution for your impressive projects.</p>
                        </div>
                    </div>
                    <div class="services-block-two col-lg-4 col-md-6 mt-1-9">
                        <div class="inner-box active">
                            <div class="icon-box">
                                <span class="ti-layout"></span>
                            </div>
                            <h2>03</h2>
                            <h3><a href="#!">Detail Report</a></h3>
                            <p>We help you to grow up your business and solution for your impressive projects.</p>
                        </div>
                    </div>
                    <div class="services-block-two col-lg-4 col-md-6 mt-1-9">
                        <div class="inner-box">
                            <div class="icon-box">
                                <span class="ti-layers-alt"></span>
                            </div>
                            <h2>04</h2>
                            <h3><a href="#!">Investment Plan</a></h3>
                            <p>We help you to grow up your business and solution for your impressive projects.</p>
                        </div>
                    </div>
                    <div class="services-block-two col-lg-4 col-md-6 mt-1-9">
                        <div class="inner-box">
                            <div class="icon-box">
                                <span class="ti-desktop"></span>
                            </div>
                            <h2>05</h2>
                            <h3><a href="#!">Media Marketing</a></h3>
                            <p>We help you to grow up your business and solution for your impressive projects.</p>
                        </div>
                    </div>
                    <div class="services-block-two col-lg-4 col-md-6 mt-1-9">
                        <div class="inner-box">
                            <div class="icon-box">
                                <span class="ti-package"></span>
                            </div>
                            <h2>06</h2>
                            <h3><a href="#!">Finance Analysis</a></h3>
                            <p>We help you to grow up your business and solution for your impressive projects.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ABOUT
        ================================================== -->
        <section class="bg-light md">
            <div class="container">
                <div class="row">

                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <img src="{{ asset('template/img/content/feature-01.jpg') }}" alt="..." class="border-radius-5 box-shadow-primary">
                    </div>

                    <div class="col-lg-7">

                        <div class="ps-lg-1-9">
                            <h4 class="h3 mb-4">Febrex is the most creative template for your multipurpose use.</h4>
                            <p>Cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium laudantium, totam aperiam, eaque ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>

                            <ul class="list-style-3">
                                <li>Marketing business plan</li>
                                <li>Advice business plan</li>
                                <li>Strategic business plan</li>
                                <li>Analize business plan</li>
                                <li>Consulting business plan</li>
                            </ul>
                            <a class="butn primary mt-2" href="#!"><span>Read more</span></a>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- PROJECT
        ================================================== -->
        <section class="md">
            <div class="container">
                <div class="section-heading">
                    <h2>Our Latest Projects</h2>
                    <p class="w-95 w-md-75 w-lg-55">Business consectetur adipisicing elit eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation consequat.</p>
                </div>

                <div class="row">

                    <!-- links -->
                    <div class="filtering col-sm-12 text-center">
                        <span data-filter='*' class="active">All</span>
                        <span data-filter='.business'>Busginess</span>
                        <span data-filter='.finance'>Finance</span>
                        <span data-filter='.consulting'>Consulting</span>
                    </div>
                    <!-- end links -->

                </div>

                <div class="text-center">
                    <div class="row portfolio-gallery-isotope">
                        <div class="col-lg-4 col-md-6 items finance" data-src="{{ asset('template/img/projects/pro-2.jpg') }}" data-sub-html="<h4 class='text-white'>Investment Project #01</h4><p>Finance Plan</p>">
                            <div class="project-grid">
                                <div class="project-grid-img"><img alt="..." src="{{ asset('template/img/projects/pro-2.jpg') }}">
                                </div>
                                <div class="project-grid-overlay">
                                    <div class="w-100">
                                        <h4><a href="#!">Investment Project</a></h4>
                                        <p>Finance Plan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 items finance" data-src="{{ asset('template/img/projects/pro-1.jpg') }}" data-sub-html="<h4 class='text-white'>Investment Planning #02</h4><p>Finance Plan</p>">
                            <div class="project-grid">
                                <div class="project-grid-img"><img alt="..." src="{{ asset('template/img/projects/pro-1.jpg') }}">
                                </div>
                                <div class="project-grid-overlay">
                                    <div class="w-100">
                                        <h4><a href="#!">Investment Planning</a></h4>
                                        <p>Finance Plan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 items business" data-src="{{ asset('template/img/projects/pro-3.jpg') }}" data-sub-html="<h4 class='text-white'>Online Consulting #03</h4><p>Business Plan</p>">
                            <div class="project-grid">
                                <div class="project-grid-img"><img alt="..." src="{{ asset('template/img/projects/pro-3.jpg') }}">
                                </div>
                                <div class="project-grid-overlay">
                                    <div class="w-100">
                                        <h4><a href="#!">Online Consulting</a></h4>
                                        <p>Business Plan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 items consulting" data-src="{{ asset('template/img/projects/pro-6.jpg') }}" data-sub-html="<h4 class='text-white'>Saving Investments #04</h4><p>Consulting Plan</p>">
                            <div class="project-grid">
                                <div class="project-grid-img"><img alt="..." src="{{ asset('template/img/projects/pro-6.jpg') }}">
                                </div>
                                <div class="project-grid-overlay">
                                    <div class="w-100">
                                        <h4><a href="#!">Saving Investments</a></h4>
                                        <p>Consulting Plan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 items consulting" data-src="{{ asset('template/img/projects/pro-5.jpg') }}" data-sub-html="<h4 class='text-white'>Financial Analysis #05</h4><p>Consulting Plan</p>">
                            <div class="project-grid">
                                <div class="project-grid-img"><img alt="..." src="{{ asset('template/img/projects/pro-5.jpg') }}">
                                </div>
                                <div class="project-grid-overlay">
                                    <div class="w-100">
                                        <h4><a href="#!">Financial Analysis</a></h4>
                                        <p>Consulting Plan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 items business" data-src="{{ asset('template/img/projects/pro-4.jpg') }}" data-sub-html="<h4 class='text-white'>Business Consulting #06</h4><p>Business Plan</p>">
                            <div class="project-grid">
                                <div class="project-grid-img"><img alt="..." src="{{ asset('template/img/projects/pro-4.jpg') }}">
                                </div>
                                <div class="project-grid-overlay">
                                    <div class="w-100">
                                        <h4><a href="#!">Business Consulting</a></h4>
                                        <p>Business Plan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- COUNTER
        ================================================== -->
        <section class="parallax md" data-overlay-dark="8" data-background="{{ asset('template/img/bg/bg5.jpg') }}">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="section-heading left white">
                            <h4 class="text-white h3 mb-0">Get to know us better !</h4>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row mt-n4">
                            <div class="col-sm-4 mt-4">
                                <div class="counter-box">
                                    <h4 class="countup text-white d-block">1530</h4>
                                    <div class="separator-line-horrizontal-medium-light3 bg-white my-3 opacity5 mx-auto"></div>
                                    <p class="lead font-weight-600 text-white m-0 text-center">Happy Clients</p>
                                </div>
                            </div>
                            <div class="col-sm-4 mt-4">
                                <div class="counter-box">
                                    <h4 class="countup text-white d-block">1010</h4>
                                    <div class="separator-line-horrizontal-medium-light3 bg-white my-3 opacity5 mx-auto"></div>
                                    <p class="lead font-weight-600 text-white m-0 text-center">Projects Finished</p>
                                </div>
                            </div>
                            <div class="col-sm-4 mt-4">
                                <div class="counter-box">
                                    <h4 class="countup text-white d-block">590</h4>
                                    <div class="separator-line-horrizontal-medium-light3 bg-white my-3 opacity5 mx-auto"></div>
                                    <p class="lead font-weight-600 text-white m-0 text-center">Award Winner</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TEAM
        ================================================== -->
        <section class="md">
            <div class="container">
                <div class="section-heading">
                    <h2>Our Expert Minds</h2>
                </div>
                <div class="row mt-n1-9">

                    <!-- team member -->
                    <div class="col-md-6 col-lg-3 mt-1-9 text-center">
                        <div class="team-style1">
                            <div class="team-member-img">
                                <img class="img-responsive" src="{{ asset('template/img/team/teammember-01.jpg') }}" alt="...">
                            </div>
                            <div class="text-center mt-4 mb-3 pb-3 border-bottom">
                                <div class="text-extra-dark-gray font-weight-600 text-uppercase alt-font">Jamara Karle</div>
                                <div class="text-uppercase">Founder</div>
                            </div>
                            <ul class="social-icon-style3 ps-0">
                                <li>
                                    <a href="#!"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- end team member -->

                    <!-- team member -->
                    <div class="col-md-6 col-lg-3 mt-1-9 text-center">
                        <div class="team-style1">
                            <div class="team-member-img">
                                <img class="img-responsive" src="{{ asset('template/img/team/teammember-02.jpg') }}" alt="...">
                            </div>
                            <div class="text-center mt-4 mb-3 pb-3 border-bottom">
                                <div class="text-extra-dark-gray font-weight-600 text-uppercase alt-font">Keir Prestonly</div>
                                <div class="text-uppercase">Co-Founder</div>
                            </div>
                            <ul class="social-icon-style3 ps-0">
                                <li>
                                    <a href="#!"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- end team member -->

                    <!-- team member -->
                    <div class="col-md-6 col-lg-3 mt-1-9 text-center">
                        <div class="team-style1">
                            <div class="team-member-img">
                                <img class="img-responsive" src="{{ asset('template/img/team/teammember-03.jpg') }}" alt="...">
                            </div>
                            <div class="text-center mt-4 mb-3 pb-3 border-bottom">
                                <div class="text-extra-dark-gray font-weight-600 text-uppercase alt-font">Finley Walkeror</div>
                                <div class="text-uppercase">Developer</div>
                            </div>
                            <ul class="social-icon-style3 ps-0">
                                <li>
                                    <a href="#!"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- end team member -->

                    <!-- team member -->
                    <div class="col-md-6 col-lg-3 mt-1-9 text-center">
                        <div class="team-style1">
                            <div class="team-member-img">
                                <img class="img-responsive" src="{{ asset('template/img/team/teammember-04.jpg') }}" alt="...">
                            </div>
                            <div class="text-center mt-4 mb-3 pb-3 border-bottom">
                                <div class="text-extra-dark-gray font-weight-600 text-uppercase alt-font">Niamah Hower</div>
                                <div class="text-uppercase">Designer</div>
                            </div>
                            <ul class="social-icon-style3 ps-0">
                                <li>
                                    <a href="#!"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- end team member -->

                </div>
            </div>
        </section>

        <!-- TESTIMONIAL
        ================================================== -->
        <section class="bg-grey md" style="background: url({{ asset('template/img/bg/bg6.jpg') }})">
            <div class="container">
                <div class="section-heading">
                    <h2>What Our Client Say</h2>
                </div>
                <div class="owl-carousel owl-theme" id="testmonials-carousel">
                    <div class="testmonial-single mx-auto w-95 w-lg-65">
                        <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa.</p>
                        <h4 class="pt-3 pt-md-4">Alivin Corondo</h4>
                        <h6 class="mb-1-9">Networking Lead</h6>
                    </div>
                    <div class="testmonial-single mx-auto w-95 w-lg-65">
                        <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa.</p>
                        <h4 class="pt-3 pt-md-4">Stepha Kruse</h4>
                        <h6 class="mb-1-9">Design Lead</h6>
                    </div>
                    <div class="testmonial-single mx-auto w-95 w-lg-65">
                        <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa.</p>
                        <h4 class="pt-3 pt-md-4">Dunican keithly</h4>
                        <h6 class="mb-1-9">Networking Lead</h6>
                    </div>
                </div>
            </div>
        </section>

        <!-- BLOG
        ================================================== -->
        <section class="md">
            <div class="container">
                <div class="section-heading">
                    <h2>Read Our Recent News</h2>
                    <p class="w-95 w-md-75 w-lg-55">Business consectetur adipisicing elit eiusmod tempor incididunt ut labore et dolore magna aliqua quis nostrud exercitation consequat.</p>
                </div>
                <div class="row mt-n4">
                    <div class="col-md-6 col-lg-4 mt-4">
                        <article class="card card-style1">
                            <div class="card-img"><img alt="..." src="{{ asset('template/img/blog/blog-1.jpg') }}">
                            </div>
                            <div class="card-body">
                                <h3 class="display-29 mb-1"><a href="#!">High Quality Support</a></h3>
                                <span>Business</span>
                                <div class="card-date">
                                    <h5>09</h5>
                                    <p>July</p>
                                </div>
                                <p class="m-0 card-text">Exercitation ullamco laboris nisi ut aliquip ex ea commodo. cillum dolore eu fugiat nulla pariatur commodo consequat.cillum dolore eu fugiat pariatur.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4 mt-4">
                        <article class="card card-style1">
                            <div class="card-img"><img alt="..." src="{{ asset('template/img/blog/blog-2.jpg') }}">
                            </div>
                            <div class="card-body">
                                <h3 class="display-29 mb-1"><a href="#!">Research Financial</a></h3>
                                <span>Finance</span>
                                <div class="card-date">
                                    <h5>08</h5>
                                    <p>May</p>
                                </div>
                                <p class="m-0 card-text">Exercitation ullamco laboris nisi ut aliquip ex ea commodo. cillum dolore eu fugiat nulla pariatur commodo consequat.cillum dolore eu fugiat pariatur.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4 mt-4">
                        <article class="card card-style1">
                            <div class="card-img"><img alt="..." src="{{ asset('template/img/blog/blog-3.jpg') }}">
                            </div>
                            <div class="card-body">
                                <h3 class="display-29 mb-1"><a href="#!">Intelligent Task Solve</a></h3>
                                <span>Consulting</span>
                                <div class="card-date">
                                    <h5>04</h5>
                                    <p>Feb</p>
                                </div>
                                <p class="m-0 card-text">Exercitation ullamco laboris nisi ut aliquip ex ea commodo. cillum dolore eu fugiat nulla pariatur commodo consequat.cillum dolore eu fugiat pariatur.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- CLIENTS
        ================================================== -->
        <div class="section-clients bg-light">
            <div class="container">
                <div class="owl-carousel owl-theme clients" id="clients">
                    <div class="item"><img alt="..." src="{{ asset('template/img/partners/client-01.png') }}"></div>
                    <div class="item"><img alt="..." src="{{ asset('template/img/partners/client-02.png') }}"></div>
                    <div class="item"><img alt="..." src="{{ asset('template/img/partners/client-03.png') }}"></div>
                    <div class="item"><img alt="..." src="{{ asset('template/img/partners/client-04.png') }}"></div>
                    <div class="item"><img alt="..." src="{{ asset('template/img/partners/client-05.png') }}"></div>
                    <div class="item"><img alt="..." src="{{ asset('template/img/partners/client-06.png') }}"></div>
                </div>
            </div>
        </div>

@endsection