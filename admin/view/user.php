<section>
   <div class="row">
      <div class="col-l-70">
         <div class="title">
            <h2>list user</h2>
         </div>
         <table class="lst-user">
            <thead>
               <tr>
                  <th>Id</th>
                  <th>Username</th>
                  <th>Password</th>
                  <th>Full name</th>
                  <th>Email</th>
                  <th>Image</th>
                  <th>Roles</th>
                  <th>Status</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               <?php foreach($users as $item) : ?>
               <tr>
                  <td><?php echo $item['userid'] ?></td>
                  <td><?php echo $item['username'] ?></td>
                  <td><?php echo $item['password'] ?></td>
                  <td><?php echo $item['firstname'] ?> <?php echo $item['lastname'] ?></td>
                  <td><?php echo $item['email'] ?></td>
                  <td><img src="./view/img/<?php echo $item['img'] ?>" alt="<?php echo $item['img'] ?>" title="<?php echo $item['img'] ?>"> </td>
                  <td><?php echo $item['roles'] ?></td>
                  <td><?php echo $item['status'] ?></td>
                  <td class="action-icons">
                     <a href="index.php?page=user&edit=<?php echo $item['userid'] ?>" title="Edit"> <i class="fas fa-edit"></i> </a> &nbsp;
                     <a href="index.php?page=user&delete=<?php echo $item['userid'] ?>" title="Delete"> <i class="fas fa-trash-alt"></i> </a>
                  </td>
               </tr>
               <?php endforeach; ?>
            </tbody>
         </table>
      </div>
      <div class="col-r-30">
         <?php if(isset($_GET['edit'])) { ?>
            <!-- update -->
            <div class="title"> <h2>Update item</h2> </div>
            <form action="" method="post" class="frm-user" enctype="multipart/form-data">
               <input type="text" name="username" id="" value="<?php echo $usr['username'] ?>" placeholder="Username" required>
               <input type="password" name="password" id="" value="<?php echo $usr['password'] ?>" placeholder="Password" required>
               <input type="text" name="firstname" id="" value="<?php echo $usr['firstname'] ?>" placeholder="First name">
               <input type="text" name="lastname" id="" value="<?php echo $usr['lastname'] ?>" placeholder="Last name">
               <input type="email" name="email" id="" value="<?php echo $usr['email'] ?>" placeholder="Email">
               <label for="">User avatar picture: </label>
               <input type="file" name="pic" id="" value="<?php echo $usr['img'] ?>"> 
               <input type="text" name="oldpic" id="" value="<?php echo $usr['img'] ?>"> 
               <div class="roles">Roles 
                  <label for="admin"><input type="radio" name="roles" id="admin" value="10" <?php if($usr['roles']==10) echo 'checked'; ?> > Administrator</label>
                  <label for="editor"><input type="radio" name="roles" id="editor" value="5" <?php if($usr['roles']==5) echo 'checked'; ?> > Editor</label>
                  <label for="demo"><input type="radio" name="roles" id="demo" value="1" <?php if($usr['roles']==1) echo 'checked'; ?> > Demonstration</label>
               </div>
               <div class="status">Status 
                  <label for="enable"><input type="radio" name="status" id="enable" value="1" <?php if($usr['status']==1) echo 'checked'; ?> > Enable</label>
                  <label for="disable"><input type="radio" name="status" id="disable" value="0" <?php if($usr['status']==0) echo 'checked'; ?> > Disable</label>
               </div>
               <!-- <input type="date" name="" id=""> -->
               <input type="text" name="userid" id="" value="<?php echo $usr['userid'] ?>" hidden>
               <div class="btn"><input type="submit" name="btn-edit" value="Update now"></div>
            </form>
         <?php } else { ?>
            <div class="title"> <h2>Add new item</h2> </div>
            <!-- //form nhập liệu -->
            <form action="" method="post" class="frm-user" enctype="multipart/form-data">
               <input type="text" name="username" id="" placeholder="Username" required>
               <input type="password" name="password" id="" placeholder="Password" required>
               <input type="text" name="firstname" id="" placeholder="First name">
               <input type="text" name="lastname" id="" placeholder="Last name">
               <input type="email" name="email" id="" placeholder="Email">
               <label for="">User avatar picture: </label> <input type="file" name="pic" id="" > 
               <div class="roles">Roles 
                  <label for="admin"><input type="radio" name="roles" id="admin" value="10"> Administrator</label>
                  <label for="editor"><input type="radio" name="roles" id="editor" value="5"> Editor</label>
                  <label for="demo"><input type="radio" name="roles" id="demo" value="1" checked> Demonstration</label>
               </div>
               <div class="status">Status 
                  <label for="enable"><input type="radio" name="status" id="enable" value="1"> Enable</label>
                  <label for="disable"><input type="radio" name="status" id="disable" value="0" checked> Disable</label>
               </div>
               <!-- <input type="date" name="" id=""> -->
               <div class="btn"><input type="submit" name="btn-ins" value="Add new"></div>
            </form>
         <?php } ?>
      </div>
     </div>

</section>