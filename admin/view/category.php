<!--  ./view/categories.php -->
<section>
   <div class="row">
      <div class="col-l-70">
         <div class="title"> <h2>category list</h2> </div>
         <table class="lst-cat">
            <thead>
               <tr>
                  <th>Id</th>
                  <th>Name</th>
                  <th>Image</th>
                  <th>Priority</th>
                  <th>Created</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               <?php foreach($categories as $item) : ?>
               <tr>
                  <td><?php echo $item['catid'] ?></td>
                  <td><?php echo $item['catname'] ?></td>
                  <td><img width="50px" src="../mvc/view/assets/images/<?php echo $item['img'] ?>" title="<?php echo $item['img'] ?>" /> </td>
                  <td><?php echo $item['priority'] ?></td>
                  <td><?php echo $item['created'] ?></td>
                  <td class="action-icons">
                     <a href="index.php?page=category&edit=<?php echo $item['catid'] ?>" title="Edit"> <i class="fas fa-edit"></i> </a> &nbsp; 
                     <a href="index.php?page=category&delete=<?php echo $item['catid'] ?>" title="Delete"> <i class="fas fa-trash-alt"></i> </a>
                  </td>
               </tr>
               <?php endforeach; ?>
            </tbody>
         </table>
      </div>

      <div class="col-r-30">
         <?php if(isset($_GET['edit'])) { ?>
            <!-- update -->
            <div class="title"><h2>Update category</h2></div>
            <form action="" method="post" class="frm-cat" enctype="multipart/form-data">
               <div> Name:
                  <input type="text" name="catname" value="<?php echo $getCatId['catname'] ?>">
               </div>
               <div> Image:
                  <input type="file" name="catimg" value="<?php echo $getCatId['img'] ?>">
                  <input type="text" name="oldimg" value="<?php echo $getCatId['img'] ?>" >
               </div>
               <div> Priority:
                  <input type="number" name="priority" value="<?php echo $getCatId['priority'] ?>">
               </div>
               <div class="btn">
                  <input type="submit" name="upd-submit" value="Update ...">
               </div>
            </form>            
         <?php } else { ?>
            <!-- insert -->
            <div class="title"> <h2>Insert category</h2> </div>
            <form action="" method="post" class="frm-cat" enctype="multipart/form-data">
               <div> Name:
                  <input type="text" name="catname">
               </div>
               <div> Image:
                  <input type="file" name="catimg">
               </div>
               <div> Priority:
                  <input type="number" name="priority" >
               </div>
               <div class="btn">
                  <input type="submit" name="ins-submit" value="Insert ...">
               </div>
            </form>
         <?php } ?>
      </div>
   </div>
</section>