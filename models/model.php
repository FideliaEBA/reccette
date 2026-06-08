<?php
include_once __DIR__ . '/recipe.php';
class model{
    private $conn;
    public function __construct(){
        $this->conectdb();
    }
    public function conectdb(){
        $servername = "localhost";
        $username   = "root";
        $password   = "";
        $dbname     = "cuisine_app";

        try {
            $this->conn = new PDO(
                "mysql:host=$servername;dbname=$dbname;charset=utf8",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    public function save($tab){
        $st=$this->conn->prepare("INSERT INTO recipes (title,description,created_at,image) VALUES(:title,:description,:created_at,:file)");
        $st->execute($tab);
    }
    public function read(){
        $st=$this->conn->query("SELECT * FROM recipes
         ORDER BY id ASC");
        $table=[];
        while($res=$st->fetch(PDO::FETCH_ASSOC)){
            $table[$res['id']]= new recipe
            ($res['id'],$res['title'],$res['description'],$res['created_at'],$res['image']);
            
        }
        return $table;
    }      
}

?>
