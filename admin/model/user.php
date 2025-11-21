<?php
class User{
   private $conn;

   function __construct() {
      $this->conn = new DB;
  }

  function getUsers(){
      $sql = 'select * from user';
      return $this->conn->queryAll($sql);
  }

  function getUserId($id){
      $sql = 'select * from user where userid='.$id;
      return $this->conn->queryId($sql);
  }

   //admin
   //insert user
   function insUser($data){
      $sql = "insert into user(username, password, firstname, lastname, email, img, roles, status) value(?, ?, ?, ?, ?, ?, ?, ?)";
      $params = [$data['username'], $data['password'], $data['firstname'], $data['lastname'], $data['email'], $data['img'], $data['roles'], $data['status']];
      return $this->conn->query($sql, $params);
   }

    //update user
    function updUser($id, $data){
        $sql = "update user set username=?, password=?, firstname=?, lastname=?, email=?, img=?, roles=?, status=? where userid=?";
        $params = [$data['username'], $data['password'], $data['firstname'], $data['lastname'], $data['email'], $data['img'], $data['roles'], $data['status'], $id];
        return $this->conn->query($sql, $params);
    }

    //delete a user where ID
    function delUser($id){
        $sql = "delete from user where userid = ?";
        return $this->conn->query($sql, [$id]);
    }



}

