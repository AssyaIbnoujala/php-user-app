<?php
namespace App\Core;

use PDO;
 class Database{
    private PDO $pdo;

    public function __construct()
    {
      try{
          $config=require __DIR__ .'/../../config/database.php';
        $this->pdo = new PDO(
            "mysql:host={$config['host']};dbname={$config['dbname']}",
            $config['user'],
            $config['pass']
        );
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
      }catch(\PDOException $e){
        die("Database error");
      }
    }
    public function getConnection():PDO{
        return $this->pdo;
    }
 }