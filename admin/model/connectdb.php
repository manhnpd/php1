<?php
class DB {
   private $dsn = 'mysql:host=localhost;dbname=fpoly_php1_asm;charset=utf8';
   private $username = 'root';
   private $password = '123456'; // Nếu bạn đặt password trong XAMPP thì điền vào đây
   private $conn;

   function __construct(){
       try {
           $this->conn = new PDO($this->dsn, $this->username, $this->password);
           $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           echo "Kết nối thành công!";
        } catch (PDOException $e) {
           die("Kết nối thất bại: " . $e->getMessage());
       }
   }

   function getConnection() {
       return $this->conn;
   }

   function query($sql, $params = []) {
       try {
           $stmt = $this->conn->prepare($sql);
           $stmt->execute($params);
           return $stmt;
       } catch (PDOException $e) {
           die("Lỗi truy vấn: " . $e->getMessage());
       }
   }

   function queryAll($sql, $params = []) {
       $stmt = $this->query($sql, $params);
       return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }

   function queryId($sql, $params = []) {
       $stmt = $this->query($sql, $params);
       return $stmt->fetch(PDO::FETCH_ASSOC);
   }

   function insert($sql, $params = []) {
       $this->query($sql, $params);
       return $this->conn->lastInsertId();
   }

   function update($sql, $params = []) {
       $stmt = $this->query($sql, $params);
       return $stmt->rowCount();
   }

   function delete($sql, $params = []) {
       $stmt = $this->query($sql, $params);
       return $stmt->rowCount();
   }
}
?>
