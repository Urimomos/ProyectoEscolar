<?php
    require_once(__DIR__.'/../config/Connect.php');

    class Tabla_albumes {
        private $connect;
        private $table = 'albumes';
        private $primary_key = 'id_album';

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        //---------------------------------------------------------
        // CREAR ÁLBUM
        //---------------------------------------------------------
        public function createAlbum($data = array()){
            $fields = implode(", ", array_keys($data));
            $values = ":".implode(", :", array_keys($data));

            $sql = "INSERT INTO ".$this->table." ($fields) VALUES($values)";
            
            try {
                $stmt = $this->connect->prepare($sql);
                foreach ($data as $key => $value) {
                    $stmt->bindValue(":".$key, $value);
                }
                return $stmt->execute();
            } 
            catch (PDOException $e) {
                echo "Error en createAlbum: ".$e->getMessage();
                return false;
            }
        }

        //---------------------------------------------------------
        // LEER TODOS LOS ÁLBUMES (Con JOIN a Artista y Género)
        //---------------------------------------------------------
        public function readAllAlbumes(){
            // Esta consulta es útil para el Admin que quiere ver TODO el catálogo
            $sql = "SELECT 
                        al.*, 
                        ar.pseudonimo_artista, 
                        g.nombre_genero 
                    FROM ".$this->table." al
                    INNER JOIN artistas ar ON al.id_artista = ar.id_artista
                    INNER JOIN generos g ON al.id_genero = g.id_genero
                    ORDER BY al.fecha_lanzamiento_album DESC";

            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            }
            catch(PDOException $e){
                echo "Error en readAllAlbumes: ". $e->getMessage();
                return array();
            }
        }

        //---------------------------------------------------------
        // LEER ÁLBUMES DE UN ARTISTA ESPECÍFICO
        // (Vital para el perfil del artista o filtrado)
        //---------------------------------------------------------
        public function readAlbumesByArtista($id_artista){
            $sql = "SELECT 
                        al.*, 
                        g.nombre_genero 
                    FROM ".$this->table." al
                    INNER JOIN generos g ON al.id_genero = g.id_genero
                    WHERE al.id_artista = :id_artista
                    ORDER BY al.fecha_lanzamiento_album DESC";

            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id_artista", $id_artista, PDO::PARAM_INT);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            }
            catch(PDOException $e){
                return array();
            }
        }

        //---------------------------------------------------------
        // LEER UN ÁLBUM (Para editar)
        //---------------------------------------------------------
        public function readGetAlbum($id_album = 0){
            $sql = "SELECT * FROM ".$this->table." WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id_album, PDO::PARAM_INT);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetch();
            }
            catch(PDOException $e){
                echo "Error: ". $e->getMessage();
                return null;
            }
        }

        //---------------------------------------------------------
        // ACTUALIZAR ÁLBUM
        //---------------------------------------------------------
        public function updateAlbum($id_album = 0, $data = array()){
            $fields = array();
            foreach ($data as $key => $value) {
                $fields[] = "$key = :$key";
            }
            $setParams = implode(", ", $fields);

            $sql = "UPDATE ".$this->table." SET $setParams WHERE ".$this->primary_key." = :id";

            try{
                $stmt = $this->connect->prepare($sql);
                foreach ($data as $key => $value) {
                    $stmt->bindValue(":$key", $value);
                }
                $stmt->bindValue(":id", $id_album);
                return $stmt->execute();
            }
            catch(PDOException $e){
                echo "Error en updateAlbum: ". $e->getMessage();
                return false;
            }
        }

        //---------------------------------------------------------
        // ELIMINAR ÁLBUM
        //---------------------------------------------------------
        public function deleteAlbum($id_album = 0) {
            $sql = "DELETE FROM ".$this->table." WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id_album);
                return $stmt->execute();
            }
            catch(PDOException $e){
                return false;
            }
        }

    } // Fin Clase
?>