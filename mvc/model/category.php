<!-- ./mvc/model/category.php -->
<?php
class Category {
    private $conn;

    function __construct() {
        $this->conn = new DB;
    }

    function getCategories(){
        $sql = 'select * from category order by priority';
        return $this->conn->queryAll($sql);
    }

    function getCategoryId($id){
        $sql = 'select * from category where catid='.$id;
        return $this->conn->queryId($sql);
    }

    //Đếm số lượng sản phẩm có trong mỗi nhóm danh mục
    function getCategoryCountProduct() {
        $sql = 'SELECT category.*, COUNT(product.proid) as qty
                FROM product JOIN category ON product.catid = category.catid 
                GROUP BY category.catid ORDER BY category.priority;';
        return $this->conn->queryAll($sql);
    }

    //admin
    // insert category
    function insCategory($data){
        $sql = "insert into category(catname, img, priority) value(?, ?, ?)";
        $params = [$data['catname'], $data['img'], $data['priority']];
        return $this->conn->query($sql, $params);
    }

    //update category
    function updCategory($id, $data){
        $sql = "update category set catname=?, img=?, priority=? where catid=?";
        $params = [$data['catname'], $data['img'], $data['priority'], $id];
        return $this->conn->query($sql, $params);
    }

    //delete a category with ID
    function delCategory($id){
        $sql = "delete from category where catid=?";
        return $this->conn->query($sql, [$id]);
    }
    


}
