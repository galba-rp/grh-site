<?php
 namespace GRH56\Models;
  class Manager
{
    // dbconnect sets up connection to DB.
    // ---TODO--- create .env file to store DB access details in envirmental variables
     protected function dbConnect()
     {
        try{
            $bdd = new \PDO(
                    'mysql:host=localhost;dbname=ttxqjeengr_grh56;charset=utf8mb4',
                    'ttxqjeengr_admin',
                     'InvaliD2001#'
    );
            $bdd->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            return $bdd;        }
            catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        } catch (\Error $e) {
            die("Error: " . $e->getMessage());
        }
     }
}