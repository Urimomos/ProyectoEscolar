<?php
    require_once(__DIR__.'/../config/Connect.php');

    class Tabla_generos {
        private $connect;
        private $table = 'generos';
        private $primary_key = 'id_genero';

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        public function readAllGeneros(){
            $sql = "SELECT * FROM ".$this->table." WHERE estatus_genero = 2 ORDER BY nombre_genero ASC";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch(PDOException $e){ return array(); }
        }

        public function createGenero($nombre){
            $sql = "INSERT INTO ".$this->table." (nombre_genero, estatus_genero) VALUES (:nombre, 2)";
            try {
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":nombre", $nombre);
                return $stmt->execute();
            } catch (PDOException $e) { return false; }
        }

        // AGREGADO: Función para eliminar (borrado lógico para no romper integridad)
        public function deleteGenero($id) {
            $sql = "UPDATE ".$this->table." SET estatus_genero = -1 WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id);
                return $stmt->execute();
            } catch(PDOException $e){ return false; }
        }
    }
?>