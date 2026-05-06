<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="footer__about">
                    <a href="{{ route('frontend.home') }}">
                        <img src="{{ asset('public/img/logo-adidas1.png') }}" alt="Adidas Logo" class="footer-logo">
                    </a>

                    <h3 style="color:white;" text align="center" font-weight:bold>CỬA HÀNG THỂ THAO ADIDAS - HIỆU NĂNG, PHONG CÁCH & ĐỔI MỚI TỪ NĂM 1949</h3>
                    <p>Thể thao giúp chúng ta khỏe mạnh, tỉnh táo và kết nối với nhau. Qua thể thao, chúng ta có sức mạnh để thay đổi cuộc sống bằng những câu chuyện truyền cảm hứng từ vận động viên, công nghệ tiên tiến và nhịp sống năng động mỗi ngày.</p>
                    <p>Khám phá trang phục thể thao hiệu năng cao, ứng dụng công nghệ mới nhất để bạn chinh phục mọi giới hạn. Dù bạn yêu thích chạy bộ, bóng rổ, bóng đá hay đơn giản là phong cách sống năng động, cửa hàng thể thao adidas luôn là điểm đến lý tưởng dành cho bạn.</p>
                    <p>Khám phá cửa hàng trực tuyến với những bộ sưu tập adidas mới nhất, nơi công nghệ gặp gỡ phong cách. Từ người tập yoga, gymer đến người leo núi cuối tuần, chúng tôi hỗ trợ mọi hành trình trở thành phiên bản tốt hơn của chính mình.</p>
                    <p>Cửa hàng thể thao adidas không chỉ là nơi mua sắm mà còn là không gian cho những người sáng tạo nâng tầm phong cách và định nghĩa lại giới hạn. Mỗi sản phẩm đều được chăm chút về hiệu năng, độ bền và chi tiết để bạn tự tin vận động mỗi ngày.</p>
                    <a href="#">
                        <img src="{{ asset('public/img/payment.png') }}" alt="Payment Methods">
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="footer__widget">
                    <h6>Mua sắm</h6>
                    <ul>
                        <li><a href="{{ route('frontend.sanpham') }}">Cửa hàng quần áo</a></li>
                        <li><a href="#">Giày xu hướng</a></li>
                        <li><a href="#">Phụ kiện</a></li>
                        <li><a href="#">Khuyến mãi</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="footer__widget">
                    <h6>Chăm sóc khách hàng</h6>
                    <ul>
                        <li><a href="{{ route('frontend.lienhe') }}">Liên hệ với chúng tôi</a></li>
                        <li><a href="#">Phương thức thanh toán</a></li>
                        <li><a href="#">Chính sách giao hàng</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="footer__widget">
                    <h6>Nhận tin mới</h6>
                    <div class="footer__newslatter">
                        <p>Hãy là người đầu tiên biết về hàng mới về, lookbook, khuyến mãi và ưu đãi.</p>

                        <form action="#">
                            <input type="text" placeholder="Nhập email của bạn...">
                            <button type="submit">
                                <span class="icon_mail_alt"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="footer__copyright__text">
                    <p>Bản quyền © {{ date('Y') }} thuộc về {{ config('app.name') }} | Giao diện được thiết kế bởi <a href="https://colorlib.com" target="_blank">Colorlib</a></p>
                </div>
            </div>
        </div>
    </div>
</footer>