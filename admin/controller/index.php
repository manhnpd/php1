<?php
// connect database
include '../mvc/model/connectdb.php';

//CONTROLLER ADMIN
//header
$active = isset($_GET['page']) ? $_GET['page'] : ''; 
include './view/header.php';

//content
if ( isset($_GET['page']) ) {
   $file = './view/' . $_GET['page'] . '.php';
   if ( is_file($file)) {
      switch ($_GET['page']) {
         case 'user':
            include './controller/user.php';
            break;
         case 'category':
            include './controller/category.php';
            break;
         case 'product':
            include './controller/product.php';
            break;
               
         default:
            # code...
            break;
      }
      include './view/'. $_GET['page'] .'.php';
   } else {
      include './view/404.php';
   }
} else {
   include './view/home.php';
}
//footer
include './view/footer.php';
