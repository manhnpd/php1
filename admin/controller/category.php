<!--  ./controller/category.php -->
<?php
include '../mvc/model/category.php';

$catalog = new Category();
$categories = $catalog->getCategories();

//insert category
if (isset($_POST['ins-submit']) && $_POST['ins-submit']) {
   // isset( $_FILES['catimg']['name'] ) ? $img = $_FILES['catimg']['name'] : $img = "";
   if ( $_FILES['catimg']['name'] != null ) {
      $img = $_FILES['catimg']['name'];
      $target_file = '../mvc/view/assets/images/' . $img;
      if (file_exists($target_file) == false) {
          move_uploaded_file($_FILES['catimg']['tmp_name'], $target_file);
      }
   } else {
         $img = '';
   }
   $data = [ 
            'catname' => $_POST['catname'],
            'img' => $img,
            'priority' => $_POST['priority'] 
         ];
   $catalog->insCategory($data);
   header('location: index.php?page=category');
}

//edit Categories >load data
if ( isset($_GET['edit']) && $_GET['edit'] != null ) {
   $getCatId = $catalog->getCategoryId($_GET['edit']);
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
   $data = ['catname' => $_POST['catname'],
             'img' => $img,
             'priority' => $_POST['priority'] 
            ];
   $catalog->updCategory($id, $data);
   header('location: index.php?page=category');
}

//Delete Categories with Id
if ( isset($_GET['delete']) && $_GET['delete'] != null ) {
   $catalog->delCategory($_GET['delete']);
   header('location: index.php?page=category');
}


