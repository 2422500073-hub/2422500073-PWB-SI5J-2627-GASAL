
<style>
    #carouselExampleCaptions {
        max-width: 1320px;
        margin: 15px auto;
        border-radius: 15px;
        overflow: hidden;
    }

    #carouselExampleCaptions .carousel-item img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        filter: brightness(65%);
    }

    #carouselExampleCaptions .carousel-caption {
        top: 45%;
        bottom: auto;
        left: 10%;
        right: 10%;
        transform: translateY(-50%);
        text-align: center;
    }

    #carouselExampleCaptions .carousel-caption h5 {
        font-size: 55px;
        font-weight: 800;
        letter-spacing: 2px;
        color: #ffffff;
        margin-bottom: 15px;
        text-shadow: 2px 3px 8px rgba(0, 0, 0, 0.7);
    }

    #carouselExampleCaptions .carousel-caption p {
        font-size: 22px;
        font-weight: 500;
        color: #ffffff;
        line-height: 1.6;
        text-shadow: 1px 2px 5px rgba(0, 0, 0, 0.8);
    }

    @media (max-width: 768px) {
        #carouselExampleCaptions .carousel-item img {
            height: 300px;
        }

        #carouselExampleCaptions .carousel-caption h5 {
            font-size: 30px;
        }

        #carouselExampleCaptions .carousel-caption p {
            font-size: 14px;
        }
    }
</style>

<div id="carouselExampleCaptions"
    class="carousel slide mb-4"
    data-bs-ride="carousel">

    <div class="carousel-indicators">

        <button type="button"
            data-bs-target="#carouselExampleCaptions"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1">
        </button>

        <button type="button"
            data-bs-target="#carouselExampleCaptions"
            data-bs-slide-to="1"
            aria-label="Slide 2">
        </button>

        <button type="button"
            data-bs-target="#carouselExampleCaptions"
            data-bs-slide-to="2"
            aria-label="Slide 3">
        </button>

    </div>

    <div class="carousel-inner">

        <!-- SLIDER 1 -->
        <div class="carousel-item active">

            <img src="<?= base_url('assets/camp1.jpg') ?>"
                class="d-block w-100"
                alt="Camp Rent">

            <div class="carousel-caption">

                <h5>Camp Rent</h5>

                <p>
                    Sewa perlengkapan camping dengan mudah,
                    nyaman, dan terjangkau.
                </p>

            </div>

        </div>

        <!-- SLIDER 2 -->
        <div class="carousel-item">

            <img src="<?= base_url('assets/camp2.jpg') ?>"
                class="d-block w-100"
                alt="Perlengkapan Camping">

            <div class="carousel-caption">

                <h5>Perlengkapan Camping</h5>

                <p>
                    Tersedia tenda, carrier, sleeping bag,
                    cooking set, dan perlengkapan outdoor lainnya.
                </p>

            </div>

        </div>

        <!-- SLIDER 3 -->
        <div class="carousel-item">

            <img src="<?= base_url('assets/camp3.jpg') ?>"
                class="d-block w-100"
                alt="Outdoor Adventure">

            <div class="carousel-caption">

                <h5>Outdoor Adventure</h5>

                <p>
                    Siapkan petualanganmu bersama Camp Rent
                    untuk pengalaman alam yang lebih menyenangkan.
                </p>

            </div>

        </div>

    </div>

    <!-- TOMBOL SEBELUMNYA -->
    <button class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide="prev">

        <span class="carousel-control-prev-icon"
            aria-hidden="true">
        </span>

        <span class="visually-hidden">Previous</span>

    </button>

    <!-- TOMBOL SELANJUTNYA -->
    <button class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide="next">

        <span class="carousel-control-next-icon"
            aria-hidden="true">
        </span>

        <span class="visually-hidden">Next</span>

    </button>

</div>
