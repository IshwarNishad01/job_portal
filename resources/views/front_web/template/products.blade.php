@extends('front_web.template.layouts.app')
@section('content')
    <!-- PAGE TITLE
            ================================================== -->
    <section class="page-title-section bg-img cover-background" data-overlay-dark="7"
        data-background="{{ asset('front_web/img/bg/bg5.jpg') }}">
        <div class="container">

            <div class="row">
                <div class="col-md-7">
                    <h1>Product</h1>
                </div>
                <div class="col-md-5">
                    <ul class="text-md-end text-start mt-2 mt-lg-0 ps-0">
                        <li><a href="{{ route('home2') }}">Home</a></li>
                        <li><a href="#!">Product</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- PRODUCT GRID
            ================================================== -->
    <section>
        <div class="container">
            <div class="row">

                <!-- right panel section -->
                <div class="col-12">

                    <div class="row g-0 align-items-center bg-light rounded p-3 mb-1-9">

                        <div class="col-12 col-md mb-2 mb-md-0 text-center text-md-start">Showing 1–9 of 27 results</div>

                        <div class="col-12 col-md-auto">

                            <div class="row justify-content-center">

                                <div class="col-auto my-2 my-md-0">
                                    <label class="m-0">Sort By:</label>
                                    <select class="w-auto d-inline-block bg-white form-control form-select">
                                        <option value="#?sort=p.sort_order&amp;order=ASC">Default</option>
                                        <option value="#?sort=pd.name&amp;order=ASC">Name (A - Z)</option>
                                        <option value="#?sort=pd.name&amp;order=DESC">Name (Z - A)</option>
                                        <option value="#?sort=p.price&amp;order=ASC" selected="">Price (Low &gt; High)
                                        </option>
                                        <option value="#?sort=p.price&amp;order=DESC">Price (High &gt; Low)</option>
                                        <option value="#?sort=rating&amp;order=DESC">Rating (Highest)</option>
                                        <option value="#?sort=rating&amp;order=ASC">Rating (Lowest)</option>
                                        <option value="#?sort=p.model&amp;order=ASC">Model (A - Z)</option>
                                        <option value="#?sort=p.model&amp;order=DESC">Model (Z - A)</option>
                                    </select>
                                </div>
                                <div class="col-auto my-2 my-md-0">
                                    <label class="m-0">Show:</label>
                                    <select class="w-auto d-inline-block bg-white form-control form-select">
                                        <option value="#?limit=24" selected="selected">24</option>
                                        <option value="#?limit=25">25</option>
                                        <option value="#?limit=50">50</option>
                                        <option value="#?limit=75">75</option>
                                        <option value="#?limit=100">100</option>
                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="row product-grid mb-1-9 mb-lg-6 mt-n1-9">

                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block">
                                    <div class="label-offer bg-red">Sale</div><img
                                        src="{{ asset('front_web/img/shop/product-01.jpg') }}" alt="...">
                                </a>
                                <div class="product-info">
                                    <a href="#!">Red Leather bag</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$600</span>
                                        <span>$599</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block"><img
                                        src="{{ asset('front_web/img/shop/product-02.jpg') }}" alt="..."></a>
                                <div class="product-info">
                                    <a href="#!">Brown shoes</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$500</span>
                                        <span>$300</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block">
                                    <div class="label-offer bg-primary">New</div><img
                                        src="{{ asset('front_web/img/shop/product-03.jpg') }}" alt="...">
                                </a>
                                <div class="product-info">
                                    <a href="#!">Blaupunkt clock radio</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$200</span>
                                        <span>$100</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block">
                                    <div class="label-offer bg-red">Sale</div><img
                                        src="{{ asset('front_web/img/shop/product-04.jpg') }}" alt="...">
                                </a>
                                <div class="product-info">
                                    <a href="#!">Digital SLR Camera</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$1200</span>
                                        <span>$900</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block"><img
                                        src="{{ asset('front_web/img/shop/product-05.jpg') }}" alt="..."></a>
                                <div class="product-info">
                                    <a href="#!">Leather Pipe Top Hat</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$399</span>
                                        <span>$199</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block">
                                    <div class="label-offer bg-primary">New</div><img
                                        src="{{ asset('front_web/img/shop/product-06.jpg') }}" alt="...">
                                </a>
                                <div class="product-info">
                                    <a href="#!">Wireless-Black headphone</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$800</span>
                                        <span>$699</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">

                                <a href="#!" class="product-block">
                                    <div class="label-offer bg-red">Sale</div><img
                                        src="{{ asset('front_web/img/shop/product-07.jpg') }}" alt="...">
                                </a>
                                <div class="product-info">
                                    <a href="#!">Princess jewelry box</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$199</span>
                                        <span>$99</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">
                                <a href="#!" class="product-block"><img
                                        src="{{ asset('front_web/img/shop/product-08.jpg') }}" alt="..."></a>
                                <div class="product-info">
                                    <a href="#!">Casual Dark Grey Shirt</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$99</span>
                                        <span>$59</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mt-1-9">
                            <div class="border">
                                <a href="#!" class="product-block"><img
                                        src="{{ asset('front_web/img/shop/product-09.jpg') }}" alt="..."></a>
                                <div class="product-info">
                                    <a href="#!">Digital Smart Watch</a>
                                    <p class="price text-center m-0">
                                        <span class="red line-through me-2">$99</span>
                                        <span>$59</span>
                                    </p>
                                </div>
                                <div class="buttons">
                                    <a href="#!" class="bg-extra-dark-gray text-white"><i
                                            class="fas fa-heart me-2"></i>Wishlist</a>
                                    <a href="#!" class="bg-primary text-white"><i
                                            class="fas fa-shopping-cart me-2"></i>Add to Cart</a>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12 px-lg-0">
                            <div class="pagination text-small text-uppercase text-extra-dark-gray">
                                <ul>
                                    <li><a href="#!"><i
                                                class="fas fa-long-arrow-alt-left me-1 d-none d-md-inline-block"></i>
                                            Prev</a></li>
                                    <li class="active"><a href="#!">1</a></li>
                                    <li><a href="#!">2</a></li>
                                    <li><a href="#!">3</a></li>
                                    <li><a href="#!">Next <i
                                                class="fas fa-long-arrow-alt-right ms-1 d-none d-md-inline-block"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- end right panel section -->

            </div>
        </div>
    </section>

    <!-- CLIENTS
            ================================================== -->
    <div class="section-clients bg-light">
        <div class="container">
            <div class="owl-carousel owl-theme clients" id="clients">
                <div class="item"><img alt="..." src="{{ asset('front_web/img/partners/client-01.png') }}"></div>
                <div class="item"><img alt="..." src="{{ asset('front_web/img/partners/client-02.png') }}"></div>
                <div class="item"><img alt="..." src="{{ asset('front_web/img/partners/client-03.png') }}"></div>
                <div class="item"><img alt="..." src="{{ asset('front_web/img/partners/client-04.png') }}"></div>
                <div class="item"><img alt="..." src="{{ asset('front_web/img/partners/client-05.png') }}"></div>
                <div class="item"><img alt="..." src="{{ asset('front_web/img/partners/client-06.png') }}"></div>
            </div>
        </div>
    </div>
@endsection
