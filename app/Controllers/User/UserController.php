<?php

namespace App\Controllers\User;

use App\Models\Smartphone;
use App\Models\User;

class UserController extends Controller
{
  public function __construct()
  {
    parent::__construct();
  }

  public function index()
  {
    $smartphoneModel = new Smartphone(PDO());
    $discountedPhones = $smartphoneModel->getDiscountedPhones();
    $cheapPhones = $smartphoneModel->getPhonesUnderPrice(3000000);
    $this->sendPage('content/index', [
      'discountedPhones' => $discountedPhones,
      'cheapPhones' => $cheapPhones,
    ]);
  }

  public function info()
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }

    if (!isset($_SESSION['user_id'])) {
      http_response_code(403);
      echo "Bạn chưa đăng nhập.";
      return;
    }

    $userId = $_SESSION['user_id'];

    $userModel = new User(PDO());
    $user = $userModel->where('id', $userId);

    if ($user === null) {
      http_response_code(404);
      echo "Không tìm thấy thông tin người dùng.";
      return;
    }

    $this->sendPage('content/info', ['user' => $user]);
  }

  public function cart()
  {
    $this->sendPage('content/cart');
  }
  public function search()
  {
    $search = $_GET['search'] ?? '';
    $search = trim($search);
    $price_range = $_GET['price_range'] ?? '';
    $storage = $_GET['storage'] ?? '';

    $stmt = PDO()->query("SELECT * FROM brands");
    $brands = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    $smartphoneModel = new Smartphone(PDO());
    $phones = $smartphoneModel->search($search, $price_range, $storage);

    if (empty($phones)) {
      $this->sendPage('content/search', [
        'phones' => [],
        'search' => $search,
        'brands' => $brands,
        'error' => 'Không tìm thấy sản phẩm nào phù hợp.'
      ]);
      return;
    }

    $this->sendPage('content/search', [
      'phones' => $phones,
      'search' => $search,
      'brands' => $brands,
      'error' => null
    ]);
  }

  public function productbrand($brandName)
  {
    try {
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      $perPage = 4;

      if ($page < 1) {
        $page = 1;
      }

      $smartphoneModel = new Smartphone(PDO());

      $totalPhones = $smartphoneModel->getTotalPhonesByBrand($brandName);
      $totalPages = ceil($totalPhones / $perPage);

      if ($page > $totalPages && $totalPages > 0) {
        return redirect("/phone/{$brandName}?page={$totalPages}");
      }

      $offset = ($page - 1) * $perPage;

      $phones = $smartphoneModel->getPhonesByBrandPaginated($brandName, $perPage, $offset);

      $stmt = PDO()->query("SELECT * FROM brands");
      $brands = $stmt->fetchAll(\PDO::FETCH_ASSOC);

      $this->sendPage('content/product-brand', [
        'phones' => $phones,
        'brandName' => $brandName,
        'brands' => $brands,
        'currentPage' => $page,
        'totalPages' => $totalPages,
        'totalItems' => $totalPhones
      ]);
    } catch (\PDOException $e) {
      error_log("Lỗi database: " . $e->getMessage());
    }
  }

  public function product($id)
  {
    try {
      $phoneId = (int)$id;
      if ($phoneId <= 0) {
        throw new \InvalidArgumentException("ID sản phẩm không hợp lệ");
      }

      $smartphone = new SmartPhone(PDO());
      $phone = $smartphone->find($phoneId);

      if (!$phone || $phone->id === -1) {
        $this->sendNotFound();
        return;
      }

      $selectedStorage = $_GET['storage'] ?? $phone->storage;
      $selectedColor = $_GET['color'] ?? $phone->color;

      $selectedStoragetemp = $_GET['storage'] ?? 'daykhongphailadungluongdaykhongphailadungluong';
      $selectedColortemp = $_GET['color'] ?? 'daykhongphailamausatdaykhongphailamausat';

      $storages = $smartphone->getUniqueOptions('storage', $phone->name);

      if (!in_array($selectedStorage, $storages)) {
        $selectedStorage = $storages[0] ?? $phone->storage;
        redirect("/product/{$phone->id}?storage={$selectedStorage}&color={$selectedColor}");
        return;
      }

      $colors = $smartphone->getFilteredOptions(
        'color',
        $phone->name,
        ['storage' => $selectedStorage]
      );

      $idtemp = $smartphone->findPhoneId($phone->name, $selectedStorage, $selectedColor);
      if (in_array($selectedColortemp, $colors) && in_array($selectedStoragetemp, $storages)) {
        redirect("/product/{$idtemp}");
        return;
      }

      if (!in_array($selectedColor, $colors)) {
        $selectedColor = $colors[0] ?? $phone->color;
        $variant = $smartphone->findVariant(
          $phone->name,
          $selectedStorage,
          $selectedColor
        );
        if ($variant && $variant->id !== $phone->id) {
          redirect("/product/{$variant->id}?storage={$selectedStorage}&color={$selectedColor}");
          return;
        }
      }

      $discountedPrice = $phone->price * (1 - $phone->discount_percent / 100);
      $brandName = $phone->getBrandName();

      $this->sendPage('content/product', [
        'phone' => $phone,
        'storages' => $storages,
        'colors' => $colors,
        'selectedStorage' => $selectedStorage,
        'selectedColor' => $selectedColor,
        'discountedPrice' => number_format($discountedPrice, 0, ',', '.'),
        'originalPrice' => number_format($phone->price, 0, ',', '.'),
        'brandName' => $brandName
      ]);
    } catch (\PDOException $e) {
      error_log("Lỗi database: " . $e->getMessage());
    } catch (\Exception $e) {
      error_log("Lỗi hệ thống: " . $e->getMessage());
      $this->sendNotFound();
    }
  }
}
