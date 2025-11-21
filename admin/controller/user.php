<?php
include './model/user.php';

$user = new User();
$users = $user->getUsers();

//insert user
if (isset($_POST['btn-ins']) && $_POST['btn-ins']) {
   // isset( $_FILES['pic']['name'] ) ? $img = $_FILES['pic']['name'] : $img = "";
   if ( $_FILES['pic']['name'] != null ) {
      $img = $_FILES['pic']['name'];
      $target_file = './view/img/' . $img;
      if (file_exists($target_file) == false) {
          move_uploaded_file($_FILES['pic']['tmp_name'], $target_file);
      }
   } else {
         $img = '';
   }
   $data = [ 
      'username' => $_POST['username'], 'password' => $_POST['password'],
      'firstname' => $_POST['firstname'], 'lastname' => $_POST['lastname'],
      'email' => $_POST['email'], 'img' => $img,
      'roles' => $_POST['roles'], 'status' => $_POST['status'] ];
   $user->insUser($data);
   header('location: index.php?page=user');
}

//edit User >load data
if ( isset($_GET['edit']) && $_GET['edit'] != null ) {
   $usr = $user->getUserId($_GET['edit']);
}
// >update data
if (isset($_POST['btn-edit']) && ($_POST['btn-edit'])) {
   if ( $_FILES['pic']['name'] != null ) {
      $img = $_FILES['pic']['name'];
      $target_file = './view/img/' . $img;
      if (file_exists($target_file) == false) {
          move_uploaded_file($_FILES['pic']['tmp_name'], $target_file);
      }
   } else { 
      $img = $_POST['oldpic'];
   }
   $id = (int)$_POST['userid'];
   $data = ['username' => $_POST['username'], 'password' => $_POST['password'],
            'firstname' => $_POST['firstname'], 'lastname' => $_POST['lastname'],
            'email' => $_POST['email'], 'img' => $img,
            'roles' => $_POST['roles'], 'status' => $_POST['status'] 
         ];
   $user->updUser($id, $data);
   header('location: index.php?page=user');
}

//Delete User with Id
if ( isset($_GET['delete']) && $_GET['delete'] != null ) {
   $user->delUser($_GET['delete']);
   header('location: index.php?page=user');
}


