<?php
class Database{
 private PDO $pdo;
 public function __construct(string $dsn,string $username,string $password){
  $this->pdo=new PDO($dsn,$username,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 }
 public function createUsersTable():void{
  $this->pdo->exec("DROP TABLE IF EXISTS users;
  CREATE TABLE users(id SERIAL PRIMARY KEY,name VARCHAR(255),surname VARCHAR(255),email VARCHAR(255) UNIQUE)");
 }
 public function insertUser(string $name,string $surname,string $email):void{
  $st=$this->pdo->prepare("INSERT INTO users(name,surname,email) VALUES(:name,:surname,:email)");
  $st->execute([':name'=>$name,':surname'=>$surname,':email'=>$email]);
 }
}
