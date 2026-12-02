
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Camp Rent - Penyewaan Perlengkapan Camping" />
    <meta name="author" content="" />

    <title>Camp Rent Suci - PWB</title>

    <link href="<?= base_url('assets/css/styles.css') ?>" rel="stylesheet" />

    <script src="<?= base_url('assets/plugins/fontawesome/js/all.js') ?>" crossorigin="anonymous"></script>

    <script src="<?= base_url('assets/plugins/jquery/jquery-1.11.0.min.js') ?>" crossorigin="anonymous"></script>

    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/plugins/slick/slick.css') ?>" />

    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/plugins/slick/slick-theme.css') ?>" />

    <style>
        body {
            background-color: #f5f5ef;
        }

        .camp-navbar {
            background-color: #344e41;
            padding: 15px 0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .camp-brand {
            color: #ffffff !important;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .camp-brand i {
            color: #dad7cd;
            margin-right: 8px;
        }

        .camp-navbar .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            margin-right: 10px;
        }

        .camp-navbar .nav-link:hover {
            color: #dad7cd !important;
        }

        .camp-search {
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            background-color: #ffffff;
        }

        .camp-btn-outline {
            border: 1px solid #dad7cd;
            color: #ffffff;
            border-radius: 8px;
            padding: 8px 13px;
            margin: 3px;
            transition: 0.3s;
        }

        .camp-btn-outline:hover {
            background-color: #dad7cd;
            color: #344e41;
        }

        .camp-btn-primary {
            background-color: #dad7cd;
            color: #344e41;
            border: none;
            border-radius: 8px;
            padding: 9px 15px;
            font-weight: 600;
            margin: 3px;
            transition: 0.3s;
        }

        .camp-btn-primary:hover {
            background-color: #a3b18a;
            color: #344e41;
        }

        .camp-btn-logout {
            background-color: #a98467;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px 15px;
            margin: 3px;
        }

        .camp-btn-logout:hover {
            background-color: #8b6b50;
            color: #ffffff;
        }

        .camp-navbar .dropdown-menu {
            border: none;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .camp-navbar .dropdown-item {
            color: #344e41;
            padding: 10px 18px;
        }

        .camp-navbar .dropdown-item:hover {
            background-color: #dad7cd;
            color: #344e41;
        }

        @media (max-width: 991px) {
            .camp-search {
                margin: 10px 0;
            }

            .camp-navbar .text-end {
                text-align: left !important;
            }
        }
    </style>

</head>

<body class="sb-nav-fixed">

    <nav class="navbar navbar-expand-lg navbar-dark camp-navbar mb-2">

        <div class="container">

            <!-- Logo Camp Rent -->
            <a class="navbar-brand camp-brand" href="<?= base_url() ?>">

                <i class="fas fa-mountain"></i>
                Camp Rent

            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarsExample07"
                aria-controls="navbarsExample07"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarsExample07">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <!-- Menu Home -->
                    <li class="nav-item">

                        <a class="nav-link active"
                            aria-current="page"
                            href="<?= base_url() ?>">

                            Home

                        </a>

                    </li>

                    <!-- Menu Kategori -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                            href="#"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            Kategori

                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="<?= base_url() ?>#produk">
                                    Tenda Camping
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url() ?>#produk">
                                    Tas Carrier
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url() ?>#produk">
                                    Sleeping Bag
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url() ?>#produk">
                                    Cooking Set
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url() ?>#produk">
                                    Perlengkapan Outdoor
                                </a>
                            </li>

                        </ul>

                    </li>

                </ul>

                <!-- Kolom Pencarian -->
                <form role="search" class="me-3">

                    <input class="form-control camp-search"
                        type="search"
                        placeholder="Cari perlengkapan..."
                        aria-label="Search">

                </form>

                <?php if ($this->session->has_userdata('pelanggan_login')): ?>

                    <!-- Menu Jika Sudah Login -->
                    <div class="text-end">

                        <a href="<?= base_url('profil') ?>"
                            class="btn camp-btn-outline">

                            <i class="fas fa-user"></i>
                            Profil

                        </a>

                        <a href="<?= base_url('pesanan') ?>"
                            class="btn camp-btn-outline">

                            <i class="fas fa-box"></i>
                            Pesanan

                        </a>

                        <a href="<?= base_url('keranjang') ?>"
                            class="btn camp-btn-outline">

                            <i class="fas fa-shopping-cart"></i>
                            Keranjang

                        </a>

                        <a href="<?= base_url('logout') ?>"
                            class="btn camp-btn-logout">

                            <i class="fas fa-sign-out-alt"></i>
                            Logout

                        </a>

                    </div>

                <?php else: ?>

                    <!-- Menu Jika Belum Login -->
                    <div class="text-end">

                        <a href="<?= base_url('login') ?>"
                            class="btn camp-btn-outline">

                            <i class="fas fa-sign-in-alt"></i>
                            Login

                        </a>

                        <a href="<?= base_url('register') ?>"
                            class="btn camp-btn-primary">

                            <i class="fas fa-user-plus"></i>
                            Register

                        </a>

                    </div>

                <?php endif ?>

            </div>

        </div>

    </nav>
