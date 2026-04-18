 <footer class="mt-auto">
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <div class="footer-menu">
                    <h5 class="fw-bold mb-3">Info</h5>
                    <p class="text-muted">© {{ date('Y') }} Toko Baju. Project Laravel 10 E-Commerce.</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <div class="footer-menu">
                    <h5 class="fw-bold mb-3">QUICK LINKS</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ url('/') }}" class="text-muted text-decoration-none">HOME</a></li>
                        <li class="mb-2"><a href="{{ route('shop.index') }}" class="text-muted text-decoration-none">SHOP</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="footer-menu">
                    <h5 class="fw-bold mb-3">HELP</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">CONTACT US</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">PRIVACY POLICY</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-menu">
                    <h5 class="fw-bold mb-3">FOLLOW US</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-muted"><iconify-icon icon="mdi:facebook" width="24"></iconify-icon></a>
                        <a href="#" class="text-muted"><iconify-icon icon="mdi:instagram" width="24"></iconify-icon></a>
                        <a href="#" class="text-muted"><iconify-icon icon="mdi:twitter" width="24"></iconify-icon></a>
                    </div>
                </div>
            </div>
        </div>
        <hr class="my-4">
        <div class="row">
            <div class="col-12 text-center">
                <p class="text-muted small mb-0">Built with Laravel 10 & Bootstrap 5</p>
            </div>
        </div>
    </div>
</footer>
