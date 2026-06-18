@extends('front_web.template.layouts.app')
@section('content')
    <!-- PAGE TITLE
                ================================================== -->
    <section class="page-title-section2 bg-img cover-background top-position1" data-overlay-dark="4"
        data-background="{{ asset('front_web/img/bg/bg9.jpg') }}">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Blog </h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home2') }}">Home</a></li>
                        <li><a href="#!">Blog</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- BLOG LIST
                ================================================== -->
    <section>
        <div class="container">
            <article class=blog-list-simple>
                <div class="row">
                    <div class="col-md-5 mb-4 mb-lg-0">
                        <div class=blog-list-simple-img><img alt="..."
                                src="{{ asset('front_web/img/blog/list-1.jpg') }}">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="blog-list-simple-text"><span>Business</span>
                            <h4><a href="blog-post.html">High Quality Services</a></h4>
                            <ul class="meta ps-0">
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-user"></i> Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-folder-open"></i> Business
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fas fa-calendar-alt"></i> 6 FEB 2022
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-tags"></i> blog
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-comments"></i> 0 Comments
                                    </a>
                                </li>
                            </ul>
                            <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. cillum fugiat eu fugiat
                                nulla pariatur standard.Exercitation ullamco laboris nisi ut aliquip ex ea commodo
                                consequat. cillum fugiat eu fugiat nulla pariatur standard.
                            <div class="text-start mt-2"><a href="blog-post.html" class="butn small"><span>Read
                                        More</span></a></div>
                        </div>
                    </div>
                </div>
            </article>
            <article class=blog-list-simple>
                <div class="row">
                    <div class="col-md-5 mb-4 mb-lg-0">
                        <div class=blog-list-simple-img><img alt="..."
                                src="{{ asset('front_web/img/blog/list-2.jpg') }}">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="blog-list-simple-text"><span>Business</span>
                            <h4><a href="blog-post.html">Markets Research Financial</a></h4>
                            <ul class="meta ps-0">
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-user"></i> Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-folder-open"></i> Business
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fas fa-calendar-alt"></i> 7 FEB 2022
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-tags"></i> blog
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-comments"></i> 0 Comments
                                    </a>
                                </li>
                            </ul>
                            <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. cillum fugiat eu fugiat
                                nulla pariatur standard.Exercitation ullamco laboris nisi ut aliquip ex ea commodo
                                consequat. cillum fugiat eu fugiat nulla pariatur standard.
                            <div class="text-start mt-2"><a href="blog-post.html" class="butn small"><span>Read
                                        More</span></a></div>
                        </div>
                    </div>
                </div>
            </article>
            <article class=blog-list-simple>
                <div class="row">
                    <div class="col-md-5 mb-4 mb-lg-0">
                        <div class=blog-list-simple-img><img alt="..."
                                src="{{ asset('front_web/img/blog/list-3.jpg') }}">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="blog-list-simple-text"><span>Business</span>
                            <h4><a href="blog-post.html">Great Customer Experience</a></h4>
                            <ul class="meta ps-0">
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-user"></i> Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-folder-open"></i> Business
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fas fa-calendar-alt"></i> 8 FEB 2022
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-tags"></i> blog
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-comments"></i> 0 Comments
                                    </a>
                                </li>
                            </ul>
                            <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. cillum fugiat eu fugiat
                                nulla pariatur standard.Exercitation ullamco laboris nisi ut aliquip ex ea commodo
                                consequat. cillum fugiat eu fugiat nulla pariatur standard.
                            <div class="text-start mt-2"><a href="blog-post.html" class="butn small"><span>Read
                                        More</span></a></div>
                        </div>
                    </div>
                </div>
            </article>
            <article class=blog-list-simple>
                <div class="row">
                    <div class="col-md-5 mb-4 mb-lg-0">
                        <div class=blog-list-simple-img><img alt="..."
                                src="{{ asset('front_web/img/blog/list-4.jpg') }}">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="blog-list-simple-text"><span>Business</span>
                            <h4><a href="blog-post.html">Expert Advisors committed</a></h4>
                            <ul class="meta ps-0">
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-user"></i> Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-folder-open"></i> Business
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fas fa-calendar-alt"></i> 9 FEB 2022
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-tags"></i> blog
                                    </a>
                                </li>
                                <li>
                                    <a href="#!">
                                        <i aria-hidden="true" class="fa fa-comments"></i> 0 Comments
                                    </a>
                                </li>
                            </ul>
                            <p>Exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. cillum fugiat eu fugiat
                                nulla pariatur standard.Exercitation ullamco laboris nisi ut aliquip ex ea commodo
                                consequat. cillum fugiat eu fugiat nulla pariatur standard.
                            <div class="text-start mt-2"><a href="blog-post.html" class="butn small"><span>Read
                                        More</span></a></div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
