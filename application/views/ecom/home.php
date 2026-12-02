
<style>
    .camp-section {
        background-color: #f5f5ef;
        padding: 40px 0;
    }

    .camp-title {
        color: #344e41;
        font-weight: bold;
        font-size: 30px;
    }

    .camp-subtitle {
        color: #6c757d;
        font-size: 16px;
    }

    .camp-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        background-color: #ffffff;
        transition: 0.3s;
    }

    .camp-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .camp-image {
        width: 100%;
        height: 230px;
        object-fit: contain;
        background-color: #ffffff;
        padding: 15px;
    }

    .camp-product-name {
        color: #344e41;
        font-weight: bold;
        text-decoration: none;
    }

    .camp-product-name:hover {
        color: #588157;
    }

    .camp-price {
        color: #344e41;
        font-size: 22px;
        font-weight: bold;
    }

    .camp-btn {
        background-color: #344e41;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        text-decoration: none;
    }

    .camp-btn:hover {
        background-color: #588157;
        color: #ffffff;
    }

    .camp-stock {
        font-size: 12px;
        color: #588157;
    }
</style>

<section class="camp-section" id="produk">

    <div class="container mb-3">

        <div class="text-center mb-4">

            <h2 class="camp-title">
                Perlengkapan Camping
            </h2>

            <p class="camp-subtitle">
                Lengkapi petualanganmu bersama Camp Rent.
                Praktis, nyaman, dan terjangkau.
            </p>

        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">

            <?php foreach ($list_produk as $key => $value) : ?>

                <div class="col">

                    <div class="card camp-card shadow-sm">

                        <?php
                        $gambar = $gambar_model->get_by_produk_id($value['id_produk']);
                        ?>

                        <a href="<?= base_url('produk/') ?><?= $value['id_produk'] ?>">

                            <img src="<?= base_url('uploads') ?>/produk/<?= isset($gambar[0]['nama_gambar']) ? $gambar[0]['nama_gambar'] : ''; ?>"
                                class="camp-image"
                                alt="<?= htmlspecialchars($value['pd_nama']) ?>">

                        </a>

                        <div class="card-body">

                            <h5 class="card-title">

                                <a href="<?= base_url('produk/') ?><?= $value['id_produk'] ?>"
                                    class="camp-product-name">

                                    <?= htmlspecialchars($value['pd_nama']) ?>

                                </a>

                            </h5>

                            <div class="mb-2">

                                <span class="camp-price">
                                    Rp <?= number_format($value['harga'], 0, ',', '.') ?>
                                </span>

                            </div>

                            <div class="camp-stock mb-3">

                                <?php if ($value['stok'] > 0) : ?>

                                    Tersedia | Stok: <?= $value['stok'] ?>

                                <?php else : ?>

                                    Stok Habis

                                <?php endif; ?>

                            </div>

                            <div class="d-grid">

                                <a href="<?= base_url('produk/') ?><?= $value['id_produk'] ?>"
                                    class="camp-btn text-center">

                                    Lihat Detail

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach ?>

        </div>

    </div>

</section>
