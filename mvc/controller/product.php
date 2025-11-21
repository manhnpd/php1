<?php 
    include './mvc/model/product.php';

    $product = new Product();
    
    $products = $product->getProducts();
    $specials = $product->getSpecials();
    
	// //add new product
	// if (isset($_POST['btn-add-sp']) && $_POST['btn-add-sp']) {
    //     //$img = '';
    //     isset( $_FILES['img']['name'] ) ? $img = $_FILES['img']['name'] : $img = "";
	// 	$data = [
	// 	    'id' => $_POST['id'],
    //         'name' => $_POST['name'],
	// 		'img' => $img,
	// 		'price' => $_POST['price'],
	// 		'pricedc' => $_POST['pricedc'],
	// 		'catid' => $_POST['catid']
	// 	];
	// 	$product->insertProduct($data);
	// 	header('location: index.php?page=product');
	// }

	// //edit product >load data
	// if ( isset($_GET['editsp']) && $_GET['editsp'] != null ) {
	// 	$getProId = $product->getProduct($_GET['editsp']);
	// }
	
	// // >update data
	// if (isset($_POST['btn-edit-sp']) && ($_POST['btn-edit-sp'])) {
	// 	$id = $_POST['id'];
	// 	$data = [
	// 			'name' => $_POST['name'],
	// 			'price' => $_POST['price'],
	// 			'pricedc' => $_POST['pricedc'],
	// 			'catid' => $_POST['catid']
	// 		];
	// 	$product->updatetProduct($id, $data);
	// 	header('location: index.php?page=product');
	// }

	// //Delete product with Id
	// if ( isset($_GET['xoasp']) && $_GET['xoasp'] != null ) {
	// 	$product->deleteProduct($_GET['xoasp']);
	// 	header('location: index.php?page=product');
	// }
