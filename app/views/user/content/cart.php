<?php $this->layout("layouts/default", ["title" => APPNAME]) ?>

<?php $this->start("page_specific_css") ?>
<link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
<style>
    .cart-container {
        margin: 100px;
        text-align: center;
    }

    .cart-image {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto 20px;
    }

    .btn-buy {
        background-color: red;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        display: inline-block;
    }

    .btn-buy:hover {
        background-color: white;
        color: red;
        border: 1px solid black;
    }

    @media (max-width: 768px) {
        .cart-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cart-image {
            order: -1;
        }
    }
</style>
<?php $this->stop() ?>

<?php $this->start("page") ?>

<div class="container d-flex justify-content-center align-items-center" style="margin-top: 57px;">
    <div class="cart-container row flex-column-reverse flex-md-row align-items-center">

        <div class="col-md-6 text-center">
            <img src="../img/empty_cart.png" alt="Giỏ hàng trống" class="cart-image">
        </div>

        <div class="col-md-6 text-center text-md-start">
            <p class="cart-title mb-2">Chưa có sản phẩm nào trong giỏ hàng</p>
            <p class="cart-text mb-4">Cùng mua sắm hàng ngàn sản phẩm tại FPTShop nhé!</p>
            <a href="/" class="btn-buy">Mua hàng</a>
        </div>
    </div>
</div>

<?php $this->stop() ?>

<?php $this->start("page_specific_js") ?>
<script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
<?php $this->stop() ?>