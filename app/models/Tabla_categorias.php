<?php
    require_once(__DIR__.'/../config/Connect.php');

    class Tabla_categorias {
        private $connect;
        private $table = 'categorias_nominaciones';
        private $primary_key = 'id_categoria_nominacion';

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        public function readAllCategorias(){
            // Estatus 2 = Activo
            $sql = "SELECT * FROM ".$this->table." WHERE estatus_categoria_nominacion = 2 ORDER BY id_categoria_nominacion DESC";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch(PDOException $e){ return array(); }
        }

        public function createCategoria($data){
            // nombre, descripcion, fecha_limite
            $sql = "INSERT INTO ".$this->table." (nombre_categoria_nominacion, descripcion_categoria_nominacion, fecha_categoria_nominacion, estatus_categoria_nominacion) 
                    VALUES (:nombre, :desc, :fecha, 2)";
            try {
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":nombre", $data['nombre']);
                $stmt->bindValue(":desc", $data['descripcion']);
                $stmt->bindValue(":fecha", $data['fecha']);
                return $stmt->execute();
            } catch (PDOException $e) { return false; }
        }

        public function deleteCategoria($id) {
            // Borrado lógico (-1)
            $sql = "UPDATE ".$this->table." SET estatus_categoria_nominacion = -1 WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id);
                return $stmt->execute();
            } catch(PDOException $e){ return false; }
        }
    }
?>