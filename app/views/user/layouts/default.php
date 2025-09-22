<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= $this->e($title) ?></title>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <script src="https://kit.fontawesome.com/950843fd38.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
  <link href="/css/main.css?v=<?php echo time(); ?>" rel="stylesheet">

  <?= $this->section("page_specific_css") ?>
</head>

<body>
  <div id="header" class="bg-danger py-2" style="position: fixed; top: 0px; right: 0px; left: 0px; z-index: 1000;">
    <div id="header-main" class="row mx-auto" style="width: 85%;">
      <div id="logo" class="col-2 d-flex justify-content-center align-items-center">
        <a href="/">
          <img src="../img/logoheader.png" alt="" class="object-fit-cover" style="width: 170px;">
        </a>
      </div>
      <div id="search" class="col-7 d-flex justify-content-between row">
        <style>
        </style>
        <div class="ms-4 col-3 border border-0 text-white rounded-pill bg-dark bg-opacity-50 dropdown d-flex align-items-center" style="width: 142px;">
          <div class="dropdown-toggle d-flex align-items-center">
            <i class="fa-solid fa-indent d-flex justify-content-center align-items-center me-3"></i>
            <p class="m-0 d-flex justify-content-center align-items-center">Danh Mục</p>
          </div>
          <ul class="dropdown-menu" style="min-width: 300px;">
            <?php foreach ($_SESSION['brands'] as $brand): ?>
              <li>
                <a class="dropdown-item py-2" href="/phone/<?= $this->e($brand['name']) ?>">
                  <?= $this->e($brand['name']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <form id="search-form" class="border rounded-pill col-9 row border bg-body" action="/search" method="GET" onsubmit="return validateForm()">
          <input id="input_search" class="rounded-pill p-2 col-11 border border-0" type="text" name="search" placeholder="Nhập sản phẩm cần tìm" value="<?= isset($_GET['search']) ? $this->e($_GET['search']) : '' ?>" style="outline: none;">
          <button class="col-1 m-0 border rounded-circle d-flex justify-content-center align-items-center border-0 fa-solid fa-magnifying-glass" type="submit"></button>
        </form>
      </div>
      <div id="icon-shop" class="col-3 d-flex justify-content-end">
        <?php if (!AUTHGUARD()->isUserLoggedIn()) : ?>
          <a href="/login" class="p-2 px-3 me-2 fa-solid fa-user d-flex justify-content-center align-items-center border border-0 text-white rounded-circle bg-dark bg-opacity-50"></a>
        <?php else : ?>
          <div class="dropdown">
            <div class="dropdown-toggle p-2 px-3 me-2 fa-solid fa-user d-flex justify-content-center align-items-center border border-0 text-white rounded-circle bg-success h-100">
            </div>
            <div class="dropdown-menu" style="min-width: 200px;">
              <a class="dropdown-item" href="/user/info">
                Thông tin tài khoản
              </a>
              <a class="dropdown-item" href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Đăng xuất
              </a>
              <form id="logout-form" class="d-none" action="/logout" method="POST">
              </form>
            </div>
          </div>
        <?php endif ?>
        <a href="/cart"
          class="text-decoration-none icon-shop-index d-flex border border-0 text-white rounded-pill bg-dark justify-content-center"
          style="width: 134px;"><i
            class="fa-solid fa-cart-shopping d-flex justify-content-center align-items-center me-2"></i>
          <p class="d-flex justify-content-center align-items-center m-0">Giỏ Hàng</p>
        </a>
      </div>
    </div>
  </div>

  <?= $this->section("page") ?>

  <footer class="text-light pt-5" style="background: #090d14;">
    <div class="container">
      <div class="row">
        <div class="d-flex col-12 justify-content-between">
          <div>
            <h6 class="text-light">Hệ thống TQT Shop trên toàn quốc</h6>
            <p class="text-secondary">Bao gồm Cửa hàng TQT Shop, Trung tâm Laptop, F.Studio, S.Studio, Garmin Brand Store</p>
          </div>
          <div><a href="#" class="border border-0 rounded-pill text-decoration-none py-2 bg-danger text-white px-3 text-light">Xem danh sách cửa hàng</a></div>
        </div>
      </div>
      <hr>
      <div class="row">
        <div class="col">
          <h6 class="mb-3">KẾT NỐI VỚI TQT SHOP</h6>
          <div class="d-flex gap-2">
            <a href="#" class="text-light"><img src="../img/facebook_icon_8543190720.svg" alt=""></a>
            <a href="#" class="text-light"><img src="../img/zalo_icon_8cbef61812.svg" alt=""></a>
            <a href="#" class="text-light"><img src="../img/tiktok_icon_faabbeeb61.svg" alt=""></a>
            <a href="#" class="text-light"><img src="../img/youtube_icon_b492d61ba5.svg" alt=""></a>
          </div>
          <h5 class="mt-4">Tổng đài miễn phí</h5>
          <p>
          <div>Tư vấn mua hàng (Miễn phí)</div>
          <div><strong>1800.6601</strong> (Nhánh 1)</div>
          </p>
          <p>
          <div>Góp ý, khiếu nại</div>
          <div><strong>1800.6616</strong> (8h00 - 22h00)</div>
          </p>
          <p>
          <div>Hỗ trợ kỹ thuật</div>
          <div><strong>Gặp chuyên gia ngay!</strong></div>
          </p>
        </div>
        <div class="col">
          <h6 class="mb-3">VỀ CHÚNG TÔI</h6>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Giới thiệu công ty</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Quy chế hoạt động</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Dự án Doanh nghiệp</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Tin tức khuyến mãi</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Giới thiệu máy đổi trả</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Hướng dẫn mua hàng & thanh toán
              online</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Đại lý uỷ quyền và TTBH uỷ quyền
              của Apple</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Tra cứu hoá đơn điện tử</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Tra cứu bảo hành</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Câu hỏi thường gặp</a></p>
        </div>
        <div class="col">
          <h6 class="mb-3">CHÍNH SÁCH</h6>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách bảo hành</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách đổi trả</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách bảo mật</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách trả góp</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách khui hộp sản phẩm</a>
          </p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách giao hàng & lắp
              đặt</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách mạng di động TQT</a>
          </p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Chính sách thu thập & xử lý dữ
              liệu cá nhân</a></p>
          <p class="mb-2"><a class="text-decoration-none text-light" href="#">Quy định về hỗ trợ kỹ thuật &
              sao lưu dữ liệu</a></p>
        </div>
        <div class="col-md-2">
          <h6 class="mb-3">HỖ TRỢ THANH TOÁN</h6>
          <div class="row g-1 mb-2">
            <div class="col-md-3"><img class="w-100" src="../img/visa1.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/mastercard2.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/jcb3.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/amex4.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/vnpay5.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/zalopay6.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/napas7.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/kredivo8.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/momo9.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/foxpay10.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/alepay11.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/muadee12.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/homepaylater13.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/applepay14.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/samsungpay15.svg" alt=""></div>
            <div class="col-md-3"><img class="w-100" src="../img/googlepay16.svg" alt=""></div>
          </div>
          <h6 class="mb-3 mt-4">Chứng nhận</h6>
          <div class="row g-1">
            <div class="col-md-4"><img class="w-100" src="../img/dmca17.svg" alt=""></div>
            <div class="col-md-4"><img class="w-100" src="../img/img18.svg" alt=""></div>
            <div class="col-md-4"><img class="w-100" src="../img/imgft19.svg" alt=""></div>
          </div>
        </div>
      </div>
      <hr>
      <div class="text-center py-3 mt-3">
        <p>&copy; 2025 Công Ty Cổ Phần Bán Lẻ Điện Thoại Thông Minh. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script>
    function validateForm() {
      var input = document.getElementById("input_search");
      if (input.value.trim() === "") {
        return false;
      }
      return true;
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <?= $this->section("page_specific_js") ?>
</body>

</html>