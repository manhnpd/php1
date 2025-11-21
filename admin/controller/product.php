<!--Admin: ./controller/products.php -->

<?php
include '../mvc/model/product.php';
include '../mvc/model/category.php';

$catalog = new Category();
$categories = $catalog->getCategories();

$product = new Product();
$products = $product->getProductCategory();

//insert Product
if (isset($_POST['ins-submit']) && $_POST['ins-submit']) {
   // isset( $_FILES['catimg']['name'] ) ? $img = $_FILES['catimg']['name'] : $img = "";
   if ( $_FILES['image']['name'] != null ) {
      $img = $_FILES['image']['name'];
      $target_file = '../mvc/view/assets/images/' . $img;
      if (file_exists($target_file) == false) {
          move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
      }
   } else {
         $img = '';
   }
   $data = [ 
            'proname' => $_POST['proname'], 'img' => $img, 'price' => $_POST['price'], 
            'pricedown' => $_POST['pricedown'], 'catid' => $_POST['catid'], 
            'hot' => isset($_POST["hot"]) ? 1 : 0,  'status' => $_POST['status'] 
         ];
   $product->insProduct($data);
   header('location: index.php?page=product');
}

//edit products >load data
if ( isset($_GET['edit']) && $_GET['edit'] != null ) {
   $pro = $product->getProduct($_GET['edit']);
}
// >update data
if (isset($_POST['upd-submit']) && ($_POST['upd-submit'])) {
   $id = $_GET['edit'];
   if ( $_FILES['catimg']['name'] != null ) {
      $img = $_FILES['catimg']['name'];
      $target_file = '../mvc/view/assets/images/' . $img;
      if (file_exists($target_file) == false) {
          move_uploaded_file($_FILES['catimg']['tmp_name'], $target_file);
      }
   } else {
         $img = $_POST['oldimg'];
   }
   $data = [
            'proname' => $_POST['proname'], 'img' => $img, 'price' => $_POST['price'], 
            'pricedown' => $_POST['pricedown'], 'catid' => $_POST['catid'], 
            'hot' => isset($_POST["hot"]) ? 1 : 0, 'status' => $_POST['status'] 
         ];
   $product->updProduct($id, $data);
   header('location: index.php?page=product');
}

//Delete products with Id
if ( isset($_GET['delete']) && $_GET['delete'] != null ) {
   $product->delProduct($_GET['delete']);
   header('location: index.php?page=product');
}


