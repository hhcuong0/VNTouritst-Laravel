@include('clients.blocks.header-home')
@include('clients.blocks.banner-home')

        
        <!-- Destinations Area start -->
        <section class="destinations-area bgc-black pt-100 pb-70 rel z-1">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="section-title text-white text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <h2>Hành trình ngàn dặm, bắt đầu từ một bước chân</h2>
                            <p>Một điểm đến <span class="count-text plus" data-speed="3000" data-stop="34500">0</span> khoảnh khắc khó quên đang chờ bạn</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    @foreach ($tours as $tour)
                    <div class="col-xxl-3 col-xl-4 col-md-6" style="margin-bottom: 30px">
                        <div class="destination-item block_tours" data-aos="fade-up" data-aos-duration="1500"
                            data-aos-offset="50">
                            <div class="image">
                                <div class="ratting"><i class="fas fa-star"></i> {{ number_format($tour->rating, 1) }}</div>
                                <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                <img src="{{ asset('admin/assets/images/gallery-tours/' . $tour->images[0] . '') }}"
                                    alt="Destination">
                            </div>
                            <div class="content">
                                <span class="location"><i class="fal fa-map-marker-alt"></i>{{ $tour->destination }}</span>
                                <h5><a href="{{ route('tour-detail', ['id' => $tour->tourId]) }}">{{ $tour->title }}</a>
                                </h5>
                                <span class="time">{{ $tour->time }}</span>
                            </div>
                            <div class="destination-footer">
                                <span class="price"><span>{{ number_format($tour->priceAdult, 0, ',', '.') }}</span> VND /
                                    người</span>
                                <a href="{{ route('tour-detail', ['id' => $tour->tourId]) }}" class="read-more">Đặt ngay <i
                                        class="fal fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="destination-item" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1500" data-aos-offset="50">
                            <div class="image">
                                <div class="ratting"><i class="fas fa-star"></i> 4.8</div>
                                <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                <img src="{{ asset('clients/assets/images/destinations/visiting-place2.jpg')}}" alt="Destination">
                            </div>
                            <div class="content">
                                <span class="location"><i class="fal fa-map-marker-alt"></i> Wildest, Italy</span>
                                <h5><a href="destination-details.html">Blue lake water view taken travel with daytime</a></h5>
                                <span class="time">3 days 2 nights - Couple</span>
                            </div>
                            <div class="destination-footer">
                                <span class="price"><span>$63.00</span>/per person</span>
                                <a href="#" class="read-more">Book Now <i class="fal fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="destination-item" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                            <div class="image">
                                <div class="ratting"><i class="fas fa-star"></i> 4.8</div>
                                <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                <img src="{{ asset('clients/assets/images/destinations/visiting-place3.jpg')}}" alt="Destination">
                            </div>
                            <div class="content">
                                <span class="location"><i class="fal fa-map-marker-alt"></i> Rome, Italy</span>
                                <h5><a href="destination-details.html">Woman standing near Colosseum, Rome</a></h5>
                                <span class="time">3 days 2 nights - Couple</span>
                            </div>
                            <div class="destination-footer">
                                <span class="price"><span>$42</span>/per person</span>
                                <a href="#" class="read-more">Book Now <i class="fal fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="destination-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1500" data-aos-offset="50">
                            <div class="image">
                                <div class="ratting"><i class="fas fa-star"></i> 4.8</div>
                                <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                <img src="{{ asset('clients/assets/images/destinations/visiting-place4.jpg')}}" alt="Destination">
                            </div>
                            <div class="content">
                                <span class="location"><i class="fal fa-map-marker-alt"></i> Rome, Italy</span>
                                <h5><a href="destination-details.html">Woman standing near Colosseum, Rome</a></h5>
                                <span class="time">3 days 2 nights - Couple</span>
                            </div>
                            <div class="destination-footer">
                                <span class="price"><span>$52.00</span>/per person</span>
                                <a href="#" class="read-more">Book Now <i class="fal fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Destinations Area end -->
         
         
        <!-- About Us Area start -->
        <section class="about-us-area py-100 rpb-90 rel z-1">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="about-us-content rmb-55" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                            <div class="section-title mb-25">
                                <h2>Du lịch trọn niềm tin - Những lý do hàng đầu để bạn chọn chúng tôi</h2>
                            </div>
                            <p>Chúng tôi luôn vượt xa mong đợi để biến giấc mơ du lịch thành hiện thực – từ những điểm đến độc đáo ít người biết cho đến những địa danh nổi tiếng không thể bỏ lỡ</p>
                            <div class="divider counter-text-wrap mt-45 mb-55"><span>Chúng tôi có <span><span class="count-text plus" data-speed="3000" data-stop="25">0</span> năm</span> kinh nghiệm</span></div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="counter-item counter-text-wrap">
                                        <span class="count-text k-plus" data-speed="3000" data-stop="3">0</span>
                                        <span class="counter-title">Điểm Đến Nổi Bật</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="counter-item counter-text-wrap">
                                        <span class="count-text m-plus" data-speed="3000" data-stop="9">0</span>
                                        <span class="counter-title">Khách Hàng Hài Lòng</span>
                                    </div>
                                </div>
                            </div>
                            <a href="destination1.html" class="theme-btn mt-10 style-two">
                                <span data-hover="Explore Destinations">Khám phá ngay cùng Việt Nam Tourist</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="50">
                        <div class="about-us-image">
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape1.png') }}" alt="Shape"></div>
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape2.png') }}" alt="Shape"></div>
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape3.png') }}" alt="Shape"></div>
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape4.png') }}" alt="Shape"></div>
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape5.png') }}" alt="Shape"></div>
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape6.png') }}" alt="Shape"></div>
                            <div class="shape"><img src="{{ asset('clients/assets/images/about/shape7.png') }}" alt="Shape"></div>
                            <img src="{{ asset('clients/assets/images/about/about.png') }}" alt="About">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Us Area end -->
         
         
        <!-- Popular Destinations Area start -->
        <section class="popular-destinations-area rel z-1">
            <div class="container-fluid">
                <div class="popular-destinations-wrap br-20 bgc-lighter pt-100 pb-70">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-title text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h2>Khám Phá Các Điểm Đến Nổi Bật</h2>
                                <p>Một điểm đến <span class="count-text plus" data-speed="3000" data-stop="34500">0</span> trải nghiệm đáng nhớ</p>
                            </div>
                        </div>
                    </div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-xl-3 col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('clients/assets/images/destinations/destination1.jpg')}}" alt="Destination">
                                    </div>
                                    <div class="content">
                                        <h6><a href="destination-details.html">Thailand beach</a></h6>
                                        <span class="time">5352+ tours & 856+ Activity</span>
                                        <a href="#" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-delay="100" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('clients/assets/images/destinations/destination2.jpg')}}" alt="Destination">
                                    </div>
                                    <div class="content">
                                        <h6><a href="destination-details.html">Parga, Greece</a></h6>
                                        <span class="time">5352+ tours & 856+ Activity</span>
                                        <a href="#" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('clients/assets/images/destinations/destination3.jpg')}}" alt="Destination">
                                    </div>
                                    <div class="content">
                                        <h6><a href="destination-details.html">Castellammare del Golfo, Italy</a></h6>
                                        <span class="time">5352+ tours & 856+ Activity</span>
                                        <a href="#" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('clients/assets/images/destinations/destination4.jpg')}}" alt="Destination">
                                    </div>
                                    <div class="content">
                                        <h6><a href="destination-details.html">Reserve of Canada, Canada</a></h6>
                                        <span class="time">5352+ tours & 856+ Activity</span>
                                        <a href="#" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-delay="100" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('clients/assets/images/destinations/destination5.jpg')}}" alt="Destination">
                                    </div>
                                    <div class="content">
                                        <h6><a href="destination-details.html">Dubai united states</a></h6>
                                        <span class="time">5352+ tours & 856+ Activity</span>
                                        <a href="#" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('clients/assets/images/destinations/destination6.jpg')}}" alt="Destination">
                                    </div>
                                    <div class="content">
                                        <h6><a href="destination-details.html">Milos, Greece</a></h6>
                                        <span class="time">5352+ tours & 856+ Activity</span>
                                        <a href="#" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Popular Destinations Area end -->
        
        
        <!-- Features Area start -->
        <section class="features-area pt-100 pb-45 rel z-1">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="features-content-part mb-55" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                            <div class="section-title mb-60">
                                <h2>Trải nghiệm đặc biệt chỉ có tại Việt Nam Tourist</h2>
                            </div>
                            <div class="features-customer-box">
                                <div class="image">
                                    <img src="{{ asset('clients/assets/images/features/features-box.jpg')}}" alt="Features">
                                </div>
                                <div class="content">
                                    <div class="feature-authors mb-15">
                                        <img src="{{ asset('clients/assets/images/features/feature-author1.jpg')}}" alt="Author">
                                        <img src="{{ asset('clients/assets/images/features/feature-author2.jpg')}}" alt="Author">
                                        <img src="{{ asset('clients/assets/images/features/feature-author3.jpg')}}" alt="Author">
                                        <span>4k+</span>
                                    </div>
                                    <h6>850K+ Happy Customer</h6>
                                    <div class="divider style-two counter-text-wrap my-25"><span><span class="count-text plus" data-speed="3000" data-stop="25">0</span> Years</span></div>
                                    <p>We pride ourselves offering personalized itineraries</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="50">
                        <div class="row pb-25">
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <div class="icon"><i class="flaticon-tent"></i></div>
                                    <div class="content">
                                        <h5><a href="tour-details.html">Tent Camping</a></h5>
                                        <p>Tent camping is wonderful way to connect with nature</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <div class="icon"><i class="flaticon-tent"></i></div>
                                    <div class="content">
                                        <h5><a href="tour-details.html">Kayaking</a></h5>
                                        <p>Kayaking is a thrilling outdoor activity that adventure</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item mt-20">
                                    <div class="icon"><i class="flaticon-tent"></i></div>
                                    <div class="content">
                                        <h5><a href="tour-details.html">Mountain Biking</a></h5>
                                        <p>Mountain biking is exhilarating sport that physical fitness</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <div class="icon"><i class="flaticon-tent"></i></div>
                                    <div class="content">
                                        <h5><a href="tour-details.html">Fishing & Boat</a></h5>
                                        <p>Fishing and boat bring joy quintessential activities that</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Features Area end -->
         
         
        <!-- Mobile App Area start -->
        <section class="mobile-app-area py-100 rel z-1">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="mobile-app-content rmb-55" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                            <div class="section-title mb-30">
                                <h2>Ứng dụng của chúng tôi đã có mặt trên App Store</h2>
                            </div>
                            <p>Trải nghiệm liền mạch: lịch trình trọn gói, chi tiết trọn vẹn. Bạn chỉ cần tận hưởng và an tâm khám phá thế giới.</p>
                            <ul class="list-style-two mt-35 mb-30">
                                <li>Kinh nghiệm dày dặn</li>
                                <li>Đội ngũ chuyên nghiệp</li>
                                <li>Du lịch giá rẻ</li>
                                <li>Hỗ trợ trực tuyến 24/7</li>
                            </ul>
                            <div class="google-play-app-store">
                                <a href="#"><img src="{{ asset('clients/assets/images/mobile-app/g-play.jpg')}}" alt="Google Play"></a>
                                <a href="#"><img src="{{ asset('clients/assets/images/mobile-app/a-store.jpg')}}" alt="App Store"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="mobile-app-images">
                            <div class="bg"><img src="{{ asset('clients/assets/images/mobile-app/phone-bg.png') }}" alt="BG"></div>
                            <div class="images">
                                <img src="{{ asset('clients/assets/images/mobile-app/phone2.png') }}" alt="Phone" data-aos="fade-down-left" data-aos-duration="1500" data-aos-offset="50">
                                <img src="{{ asset('clients/assets/images/mobile-app/phone.png') }}" alt="Phone">
                                <img src="{{ asset('clients/assets/images/mobile-app/phone3.png') }}" alt="Phone" data-aos="fade-up-right" data-aos-duration="1500" data-aos-offset="50">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Mobile App Area end -->
         
         
        <!-- Blog Area start -->
        <section class="blog-area py-70 rel z-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="section-title text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <h2>Đọc Tin Tức & Blog Mới Nhất</h2>
                            <p>Một điểm đến <span class="count-text plus bgc-primary" data-speed="3000" data-stop="34500">0</span> trải nghiệm đáng nhớ</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <div class="content">
                                <a href="blog.html" class="category">Du lịch</a>
                                <h5><a href="blog-details.html">Cẩm Nang Hoàn Hảo Để Lên Kế Hoạch Cho Kỳ Nghỉ Trong Mơ Cùng Việt Nam Tourist</a></h5>
                                <ul class="blog-meta">
                                    <li><i class="far fa-calendar-alt"></i> <a href="#">22/08/2025</a></li>
                                    <li><i class="far fa-comments"></i> <a href="#">Bình luận (7)</a></li>
                                </ul>
                            </div>
                            <div class="image">
                                <img src="{{ asset('clients/assets/images/blog/blog1.jpg')}}" alt="Blog">
                            </div>
                            <a href="blog-details.html" class="theme-btn">
                                <span data-hover="Book Now">Đọc thêm</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
                            <div class="content">
                                <a href="blog.html" class="category">Du lịch</a>
                                <h5><a href="blog-details.html">Những Hành Trình Khó Quên – Trải Nghiệm “Bucket List” Bạn Nhất Định Phải Thử</a></h5>
                                <ul class="blog-meta">
                                    <li><i class="far fa-calendar-alt"></i> <a href="#">18/07/2025</a></li>
                                    <li><i class="far fa-comments"></i> <a href="#">Bình luận (4)</a></li>
                                </ul>
                            </div>
                            <div class="image">
                                <img src="{{ asset('clients/assets/images/blog/blog2.jpg')}}" alt="Blog">
                            </div>
                            <a href="blog-details.html" class="theme-btn">
                                <span data-hover="Book Now">Đọc thêm</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1500" data-aos-offset="50">
                            <div class="content">
                                <a href="blog.html" class="category">Du lịch</a>
                                <h5><a href="blog-details.html">Khám Phá Văn Hoá Và Ẩm Thực – Những Điểm Đến Tuyệt Vời Dành Cho Tín Đồ Ăn Uống</a></h5>
                                <ul class="blog-meta">
                                    <li><i class="far fa-calendar-alt"></i> <a href="#">25/02/2025</a></li>
                                    <li><i class="far fa-comments"></i> <a href="#">Bình luận (5)</a></li>
                                </ul>
                            </div>
                            <div class="image">
                                <img src="{{ asset('clients/assets/images/blog/blog3.jpg')}}" alt="Blog">
                            </div>
                            <a href="blog-details.html" class="theme-btn">
                                <span data-hover="Book Now">Đọc thêm</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Blog Area end -->
          
@include('clients.blocks.footer')           