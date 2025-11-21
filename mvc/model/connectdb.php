<!-- //Connect to database and query statement/command
    ./mvc/model/connectdb.php -->
<?php
class DB {
    private $dsn = 'mysql:host=localhost;dbname=fpoly_php1_asm;charset=UTF8';
    private $username = 'root';
    private $password = '';
    private $conn;

    function __construct(){
        try {
            $this->conn = new PDO($this->dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           //echo "Connected successfully";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    function __destruct() {
        $this->conn = null;
    }

    function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    function queryAll($sql) {
        $stmt = $this->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function queryId($sql) {
        $stmt = $this->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // function insert($sql){
    //     $this->query($sql);
    //     return $this->conn->lastInsertId();
    // }

    // function update($sql){
    //     $this->query($sql);
    // }

    // function delete($sql){
    //     $this->query($sql);
    // }

}

