<?php
namespace App\Models;
use App\Core\Database;
use PDO;
 class User{

 private PDO $db;

 public function __construct()
 {
    $this->db = (new Database())->getConnection();
 }

 public function all(): array {
    $stm=$this->db->query("SELECT * FROM users");
    return $stm->fetchAll(PDO::FETCH_ASSOC);
 }

 public function create(string $name , string $email): bool{
    $stmt= $this->db->prepare(
        "INSERT INTO users (name,email) VALUES(:name,:email)"
    );
    return $stmt->execute([
        'name'=>$name,
        'email'=>$email
    ]);
 }
 }