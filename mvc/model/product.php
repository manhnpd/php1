<!--Admin:  ./mvc/model/products.php -->
<?php

class Product {
    private $conn;

    function __construct() {
        $this->conn = new DB;
    }

    function getProducts(){
        $sql = 'select * from product order by priority';
        return $this->conn->queryAll($sql);
    }

    function getProductCategory() {
        $sql = 'SELECT product.*, category.catname FROM product
              INNER JOIN category ON product.catid=category.catid';
        return $this->conn->queryAll($sql);
     }
    
    function getProduct($id){
        $sql = 'select * from product where proid='.$id;
        return $this->conn->queryId($sql);
    }

    function getNewProducts($top) {
        $sql = 'select * from product order by created desc limit ' . $top;
        return $this->conn->queryAll($sql);
    }
  
    function getSpecials() {
        $sql = 'select * from product where pricedown > 0';
        return $this->conn->queryAll($sql);
    }
  
    //admin
    //insert products
    function insProduct($data){
    $sql = "insert into product(proname, img, price, pricedown, catid, hot, status) value(?,?,?,?,?,?,?)";
    $params = [$data['proname'], $data['img'], $data['price'], $data['pricedown'], $data['catid'], $data['hot'], $data['status'] ];
    return $this->conn->query($sql, $params);
    }

    //update products
    function updProduct($id, $data){
        $sql = "update product set proname=?, img=?, price=?, pricedown=?, catid=?, hot=?, status=? where proid=?";
        $params = [$data['proname'], $data['img'], $data['price'], $data['pricedown'], $data['catid'], $data['hot'], $data['status'], $id];
        return $this->conn->query($sql, $params);
    }

    //delete a products where ID
    function delProduct($id){
        $sql = "delete from product where proid = ?";
        return $this->conn->query($sql, [$id]);
    }

 
}
