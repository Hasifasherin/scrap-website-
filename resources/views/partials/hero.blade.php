<section class="hero-section">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">

        <div class="carousel-indicators custom-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active hero-slide" style="background-image:url('{{ asset('images/banner1.jpg') }}')">
                <div class="hero-content">
                    <div class="hero-overlay">
                        <h6>METAL CARE ALLOYS</h6>
                        <h3>Your Premier Destination for Scrap Metal Solutions</h3>
                        <ul>
                            <li> Best prices paid for all metal</li>
                            <li>Same day payments</li>
                            <li>Efficient and friendly service</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="carousel-item hero-slide" style="background-image:url('{{ asset('images/banner2.jpg') }}')">
                <div class="hero-content">
                    <div class="hero-overlay">
                        <h5>METAL CARE ALLOYS</h5>
                        <p>We also Manufacturers, Importers, Exporters, Buyers and Suppliers of all grades of Ferrous & Non-Ferrous Scrap.</p>
                        <a href="#" class="btn btn-outline-light mt-3">Contact Us</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item hero-slide" style="background-image:url('{{ asset('images/banner3.jpg') }}')">
                <div class="hero-content">
                    <div class="hero-overlay">
                        <h5>METAL CARE ALLOYS</h5>
                        <p>We also Manufacturers, Importers, Exporters, Buyers, Supplier of all grades of Ferrous & Non-Ferrous Scrap.</p>
                        <p>We are the leading buyers of all grades of Ferrous, Non-Ferrous & Plastic Scrap.</p>
                        <a href="#" class="btn btn-outline-light mt-3">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // This ensures the carousel starts automatically and updates dots
        var myCarousel = document.querySelector('#heroCarousel');
        var carousel = new bootstrap.Carousel(myCarousel, {
            interval: 4000,
            ride: 'carousel'
        });
    });
</script>