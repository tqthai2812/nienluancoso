<?php $this->layout("layouts/default", ["title" => APPNAME]) ?>

<?php $this->start("page_specific_css") ?>
<link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
<?php $this->stop() ?>

<?php $this->start("page") ?>

<div class="wp-content bg-body-tertiary" style="padding-top: 100px;">
    <div class="main_content mx-auto" style="width: 76%;">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/home">Trang chủ</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $this->e($brandName) ?></li>
                    </ol>
                </nav>

                <div class="row mt-4">
                    <div class="container">
                        <div class="row g-2">
                            <?php foreach ($brands as $brand): ?>
                                <div class="col-1 boder-hover-red">
                                    <a href="/phone/<?= $this->e($brand['name']) ?>" class="text-decoration-none">
                                        <div class="d-flex align-items-center brand-card border border-2 rounded p-2">
                                            <?php if (!empty($brand['image'])): ?>
                                                <img src="<?= $this->e($brand['image']) ?>" alt="<?= $this->e($brand['name']) ?>" class="w-100">
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col">
                        <div id="carouselExampleIndicators" class="carousel slide mx-auto d-md-block d-none" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active" data-bs-interval="3000">
                                    <a href="#" class="col-md w-100"><img src="../img/banderqc1.webp" class="border-0 border rounded w-100" alt="..."></a>
                                </div>
                                <div class="carousel-item" data-bs-interval="3000">
                                    <a href="#" class="col-md w-100"><img src="../img/banderqc2.webp" class="border-0 border rounded w-100" alt="..."></a>
                                </div>
                                <div class="carousel-item" data-bs-interval="3000">
                                    <a href="#" class="col-md w-100"><img src="../img/banderqc3.webp" class="border-0 border rounded w-100" alt="..."></a>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                <span class="fa-solid fa-chevron-left" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                <span class="fa-solid fa-chevron-right" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>

                <h1 class="mt-4"><?= $this->e($brandName) ?></h1>
                <div class="row mt-4 p-0 pb-3  bg-white">
                    <div class="row g-3">
                        <?php if (!empty($phones)) : ?>
                            <?php foreach ($phones as $phone) : ?>
                                <?php
                                $originalPrice = $phone->price;
                                $discountedPrice = $phone->price * (1 - $phone->discount_percent / 100);
                                $discounted_price = $originalPrice - $discountedPrice;
                                ?>
                                <div class="col-3">
                                    <a href="<?= '/product/' . $this->e($phone->id) ?>" class="col-hover card text-decoration-none pt-5 px-2 border-0" style="overflow: hidden;">
                                        <img src="<?= $this->e($phone->image) ?>" class="card-img-top object-fit-contain" alt="<?= $this->e($phone->image) ?>" style="height: 250px;">
                                        <div class="card-body mt-4">
                                            <p class="card-text mb-0 text-secondary text-decoration-line-through fs-6">
                                                <?= number_format($this->e($phone->price), 0, ',', '.') ?> đ
                                            </p>
                                            <p class="card-text mb-0 fw-medium fs-5">
                                                <?= number_format($this->e($discountedPrice), 0, ',', '.') ?> đ
                                            </p>
                                            <p class="card-text mb-0 fs-6 text-success fw-medium">
                                                Giảm <?= number_format($this->e($discounted_price), 0, ',', '.') ?> đ
                                            </p>
                                            <h5 class="card-title mt-4"><?= $this->e($phone->name) ?> <?= $this->e($phone->storage) ?></h5>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach ?>
                        <?php else : ?>
                            <p>&nbsp;</p>
                            <div class="alert alert-light" role="alert">
                                Không có sản phẩm nào thuộc thương hiệu này.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($totalPages > 1) : ?>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>">&laquo;</a>
                            </li>

                            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>">&raquo;</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->stop() ?>

<?php $this->start("page_specific_js") ?>
<script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
<?php $this->stop() ?>