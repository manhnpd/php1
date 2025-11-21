<!--Admin: ./view/product.php -->
<section>
   <div class="row">
      <div class="col-l-70">
         <div class="title"> <h2>product list</h2> </div>
         <table class="lst-pro">
            <thead>
               <tr>
                  <th>Id</th>
                  <th>Name</th>
                  <th>Image</th>
                  <th>Price</th>
                  <th>Pricedown</th>
                  <th>Category</th>
                  <th>Hot</th>
                  <th>Hit</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               <?php foreach($products as $item) : ?>
                  <tr>
                     <td><?php echo $item['proid'] ?></td>
                     <td><?php echo $item['proname'] ?></td>
                     <td><img width="50" src="../mvc/view/assets/images/<?php echo $item['img'] ?>" alt=""> </td>
                     <td><?php echo $item['price'] ?></td>
                     <td><?php echo $item['pricedown'] ?></td>
                     <td><?php echo $item['catname'] ?></td>
                     <td><?php echo $item['hot'] ?></td>
                     <td><?php echo $item['hit'] ?></td>
                     <td><?php echo $item['status'] ?></td>
                     <td><?php echo $item['created'] ?></td>
                     <td class="action-icons">
                        <a href="index.php?page=product&edit=<?php echo $item['proid'] ?>" title="Edit"> <i class="fas fa-edit"></i> </a> &nbsp; 
                        <a href="index.php?page=product&delete=<?php echo $item['proid'] ?>" title="Delete"> <i class="fas fa-trash-alt"></i> </a>
                     </td>
                  </tr>
               <?php endforeach; ?>
            </tbody>
         </table>
      </div>

      <div class="col-r-30">
         <?php if(isset($_GET['edit'])) { ?>
            <!-- update -->
            <div class="title"><h2>Update product</h2></div>
            <form class="frm-pro" action="" method="post" enctype="multipart/form-data">
               <div>
                  <input type="text" name="proid" id="id" value="<?php echo $pro['proid'] ?>" hidden >
               </div>
               <div>Product name:
                  <input type="text" name="proname" value="<?php echo $pro['proname'] ?>">
               </div>
               <div>Image:
                  <input type="file" name="image" value="<?php echo $pro['img'] ?>">
                  <input type="text" name="oldimg" value="<?php echo $pro['img'] ?>" hidden >
               </div>
               <div>Price:
                  <input type="number" name="price" value="<?php echo $pro['price'] ?>">
               </div>
               <div>Pricedown:
                  <input type="number" name="pricedown" value="<?php echo $pro['pricedown'] ?>">
               </div>

               <div class="box"><label for="catname">Choose a category:</label>
               <select name="catid" id="catid" style="width: 300px; padding: 10px;">
                  <?php foreach($categories as $item) : ?>
                     <option value="<?php echo $item['catid']; ?>" <?php if( $pro['catid'] == $item['catid'] ) echo 'selected' ?> > <?php echo $item['catname']; ?> </option>
                  <?php endforeach; ?>
               </select></div>

               <div class="box">
                  <label for="hot">Hot: &nbsp; </label><input type="checkbox" name="hot" id="hot" <?php if($pro['hot']==1) echo 'checked'; ?> >
               </div>
               <div class="box">Status &nbsp; 
                  <label for="enable"><input type="radio" name="status" id="enable" value="1" <?php if($pro['status']==1) echo 'checked'; ?>> Enable</label>
                  <label for="disable"><input type="radio" name="status" id="disable" value="0" <?php if($pro['status']==0) echo 'checked'; ?>> Disable</label>
               </div>
               <div class="btn">
                  <input type="submit" name="upd-submit" value="Update ...">
               </div>
            </form>
         <?php } else { ?>
            <!-- insert -->
            <div class="title"><h2>Insert product</h2></div>
            <form class="frm-pro" action="" method="post" enctype="multipart/form-data">
               <div>Product name:
                  <input type="text" name="proname" >
               </div>
               <div>Image: <input type="file" name="image" >  </div>
               <div>Price: 
                  <input type="number" name="price" >
               </div>
               <div>Pricedown:
                  <input type="number" name="pricedown" >
               </div>

               <div class="box"><label for="catname">Choose a category:</label>
               <select name="catid" id="catid" style="width: 300px; padding: 10px;">
                  <?php foreach($categories as $item) : ?>
                     <option value="<?php echo $item['catid']; ?>" > <?php echo $item['catname']; ?> </option>
                  <?php endforeach; ?>
               </select></div>

               <div class="box">
                  <label for="hot">Hot &nbsp; </label> <input type="checkbox" name="hot" id="hot" value=""> 
               </div>
               <div class="box">Status &nbsp; 
                  <label for="enable"><input type="radio" name="status" id="enable" value="1" checked > Enable </label>
                  <label for="disable"><input type="radio" name="status" id="disable" value="0" > Disable</label>
               </div>
               <div class="btn">
                  <input type="submit" name="ins-submit" value="Insert ...">
               </div>
            </form>
         <?php } ?>
      </div>
   </div>
</section>