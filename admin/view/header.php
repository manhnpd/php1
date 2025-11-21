<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Trang quản trị</title>

   <link rel="stylesheet" href="./view/css/admin.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Thêm thư viện Chart.js từ CDN -->
</head>

<body>
   <header>
      <h1>administration dashboard </h1>
      <nav>
         <div class="row">
            <div class="nav-left col-l-70">
               <ul>
                  <li class="<?php if($active=='') { echo 'active'; } ?>"><a href="./">Home</a></li>
                  <li class="<?php if($active=='category') { echo 'active'; } ?>"><a href="index.php?page=category">Category</a></li>
                  <li class="<?php if($active=='product') { echo 'active'; } ?>"><a href="index.php?page=product">Product</a></li>
                  <li class="<?php if($active=='customer') { echo 'active'; } ?>"><a href="index.php?page=customer">Customer</a></li>
                  <li class="<?php if($active=='order') { echo 'active'; } ?>"><a href="index.php?page=order">Order</a></li>
                  <li class="<?php if($active=='user') { echo 'active'; } ?>"><a href="index.php?page=user">User</a></li>
               </ul>
            </div>
            <div class="nav-right col-r-30">
               <ul>
                  <li class="<?php if($active=='login') { echo 'active'; } ?>"><a href="index.php?page=login">Login</a></li>
               </ul>
            </div>
         </div>
      </nav>
   </header>