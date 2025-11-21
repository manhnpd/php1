<?php
include './mvc/model/category.php';

$catalog = new Category();
$categories = $catalog->getCategories();

//Đếm số lượng sản phẩm có trong mỗi nhóm danh mục catalog
$CategoriesCountProduct = $catalog->getCategoryCountProduct();


// //add new category
// if (isset($_POST['btn-add-dm']) && $_POST['btn-add-dm']) {
//     //$id = $_POST['id'];
//     $data = ['name' => $_POST['name']];
//     $category->insertCategory($data);
//     header('location: index.php?page=category');
// }

// //edit category >load data
// if ( isset($_GET['editdm']) && $_GET['editdm'] > 0 ) {
//     $getCatId = $category->getCategory((int)$_GET['editdm']);
// }
// // >update data
// if (isset($_POST['btn-edit-dm']) && ($_POST['btn-edit-dm'])) {
//     $id = (int)$_POST['id'];
//     $data = ['name' => $_POST['name']];
//     $category->updateCategory($id, $data);
//     header('location: index.php?page=category');
// }

// //Delete category with Id
// if ( isset($_GET['xoadm']) && (int)$_GET['xoadm'] > 0 ) {
//     $category->deleteCategory((int)$_GET['xoadm']);
//     header('location: index.php?page=category');
// }
