{{-- @dd($products_content); --}}
{{-- @dd($product->all()); --}}


@extends('Frontend.layouts.Main')
@section('title')
    product-page
@endsection

@section('content')
    <!-- Banner-sec Open -->
    <section class="banner-sec-all">
        <div class="ban-img">
            <img src="{{ asset('storage/' . $bannerpage->image) }}" alt="Banner Image" />
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 d-flex justify-content-center align-items-center text-center banner-content">
                        <h1>{{ $bannerpage->heading }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner-sec Close -->

    <!-- Products-Page-Open -->
    <section>
        <div class="prd-main wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="cate-hed mb-5">
                            <p>Categories By</p>
                        </div>
                        <div class="boxes-lorem">
                            <p>Lorem Ipsum Imported</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>Lorem Ipsum Imported</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>Lorem Ipsum Imported</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>Lorem Ipsum Imported</p>
                        </div>

                        <div class="boxes-lorem mb-5">
                            <p>Lorem Ipsum Imported</p>
                        </div>

                        <div class="cate-hed mb-5">
                            <p>Price</p>
                        </div>
                        <div class="boxes-lorem">
                            <p>On Sale 50% Off</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>On Sale 50% Off</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>On Sale 50% Off</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>On Sale 50% Off</p>
                        </div>

                        <div class="boxes-lorem">
                            <p>On Sale 50% Off</p>
                        </div>
                    </div>
                    <div class="col-lg-9 mt-lg-0 mt-5">
                        <div class="row mb-5">
                            <div class="col-lg-12">
                                <h2>{{ $products_content->heading }}</h2>
                            </div>
                        </div>
                        <div class="row">
                            @foreach ($product as $product_data)
                                <div class="col-lg-4 col-md-6 mt-4">
                                    <div class="prd-items">
                                                             <a href="{{ route('product.detail', $product_data->id) }}">
    <img src="{{ asset('storage/' . $product_data->image) }}" alt="" />
</a>

                                        <div class="prd_txt_con">
                                            <div class="prd_txt">
                                                <p>{{ $product_data->name }}</p>
                                                <p>{{ $product_data->description }}</p>
                                            </div>
                                            <div class="price_txt d-flex justify-content-between">
                                                <a href="#">{{ $product_data->price }}</a>
                                                <a href="#"><img src="{{ asset('Frontend/images/bag.png') }}"
                                                        alt="" /></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            {{-- <div class="col-lg-4 col-md-6 mt-5 mt-lg-0 mt-md-0">
                  <div class="prd-items">
                    <img src="{{ asset("Frontend/images/shirt-3.png") }}" alt="" />
                    <div class="prd_txt_con">
                      <div class="prd_txt">
                        <p>Lorem Ipsum Dollar</p>
                        <p>Lorem ipsum dolor sit amet, consectetur sit amet</p>
                      </div>
                      <div class="price_txt d-flex justify-content-between">
                        <a href="#">$25.00</a>
                        <a href="#"
                          ><img src="{{ asset("Frontend/images/bag.png") }}" alt=""
                        /></a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-5 mt-lg-0">
                  <div class="prd-items">
                    <img src="{{ asset("Frontend/images/shirt-2.png") }}" alt="" />
                    <div class="prd_txt_con">
                      <div class="prd_txt">
                        <p>Lorem Ipsum Dollar</p>
                        <p>Lorem ipsum dolor sit amet, consectetur sit amet</p>
                      </div>
                      <div class="price_txt d-flex justify-content-between">
                        <a href="#">$25.00</a>
                        <a href="#"
                          ><img src="{{ asset("Frontend/images/bag.png") }}" alt=""
                        /></a>
                      </div>
                    </div>
                  </div>
                </div> --}}
                        </div>
                        {{-- <div class="row mt-5">
                <div class="col-lg-4 col-md-6">
                  <div class="prd-items">
                    <img src="{{ asset("Frontend/images/shirt-4.png") }}" alt="" />
                    <div class="prd_txt_con">
                      <div class="prd_txt">
                        <p>Lorem Ipsum Dollar</p>
                        <p>Lorem ipsum dolor sit amet, consectetur sit amet</p>
                      </div>
                      <div class="price_txt d-flex justify-content-between">
                        <a href="#">$25.00</a>
                        <a href="#"
                          ><img src="{{ asset("Frontend/images/bag.png") }}" alt=""
                        /></a>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 mt-5 mt-lg-0 col-md-6 mt-md-0">
                  <div class="prd-items">
                    <img src="{{ asset("Frontend/images/shirt-3.png") }}" alt="" />
                    <div class="prd_txt_con">
                      <div class="prd_txt">
                        <p>Lorem Ipsum Dollar</p>
                        <p>Lorem ipsum dolor sit amet, consectetur sit amet</p>
                      </div>
                      <div class="price_txt d-flex justify-content-between">
                        <a href="#">$25.00</a>
                        <a href="#"
                          ><img src="{{ asset("Frontend/images/bag.png") }}" alt=""
                        /></a>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 mt-5 mt-lg-0 col-md-6">
                  <div class="prd-items">
                    <img src="{{ asset("Frontend/images/shirt-1.png") }}" alt="" />
                    <div class="prd_txt_con">
                      <div class="prd_txt">
                        <p>Lorem Ipsum Dollar</p>
                        <p>Lorem ipsum dolor sit amet, consectetur sit amet</p>
                      </div>
                      <div class="price_txt d-flex justify-content-between">
                        <a href="#">$25.00</a>
                        <a href="#"
                          ><img src="{{ asset("Frontend/images/bag.png") }}" alt=""
                        /></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Products-Page-Close -->
@endsection
