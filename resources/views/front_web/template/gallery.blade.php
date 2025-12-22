@extends('front_web.template.layouts.app')
@section('content')
    <!-- PAGE TITLE
            ================================================== -->
    <section class="page-title-section2 bg-img cover-background top-position1" data-overlay-dark="4"
        data-background="{{ asset('front_web/img/bg/bg9.jpg') }}">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Image Gallery</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home2') }}">Home</a></li>
                        <li><a href="#!">Image Gallery</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- PROJECT
            ================================================== -->
    <section>

        <div class="container">
            <div class="section-heading">
                <h2>Image Gallery</h2>
                <p class="w-95 w-md-75 w-lg-55 mx-auto">Business consectetur adipisicing elit eiusmod tempor incididunt ut
                    labore et dolore magna aliqua quis nostrud exercitation consequat.</p>
            </div>
        </div>

        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-md-6 items finance">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-2.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items finance">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-1.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items business">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-3.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items consulting">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-6.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items consulting">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-5.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items business">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-4.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items finance">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-7.jpg') }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 items business">
                    <div class="project-grid">
                        <div class="project-grid-img"><img alt="..."
                                src="{{ asset('front_web/img/projects/pro-8.jpg') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
