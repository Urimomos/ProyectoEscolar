<?php
    require_once(__DIR__.'/../config/Connect.php');

    class Tabla_canciones {
        private $connect;
        private $table = 'canciones';
        private $primary_key = 'id_cancion';

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        public function createCancion($data = array()){
            $fields = implode(", ", array_keys($data));
            $values = ":".implode(", :", array_keys($data));
            $sql = "INSERT INTO ".$this->table." ($fields) VALUES($values)";
            try {
                $stmt = $this->connect->prepare($sql);
                foreach ($data as $key => $value) {
                    $stmt->bindValue(":".$key, $value);
                }
                return $stmt->execute();
            } catch (PDOException $e) {
                return false;
            }
        }

        // Leer TODAS las canciones (Para Admin)
        public function readAllCanciones(){
            $sql = "SELECT 
                        c.*, 
                        al.titulo_album,
                        al.imagen_album, 
                        ar.pseudonimo_artista,
                        g.nombre_genero 
                    FROM ".$this->table." c
                    INNER JOIN albumes al ON c.id_album = al.id_album
                    INNER JOIN artistas ar ON al.id_artista = ar.id_artista
                    INNER JOIN generos g ON c.id_genero = g.id_genero
                    ORDER BY c.fecha_lanzamiento_cancion DESC";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch(PDOException $e){ return array(); }
        }

        // Leer canciones de un ÁLBUM específico (Para ver detalles de un disco)
        public function readCancionesByAlbum($id_album){
            $sql = "SELECT 
                        c.*, 
                        al.titulo_album, 
                        al.imagen_album,
                        ar.pseudonimo_artista,
                        g.nombre_genero 
                    FROM ".$this->table." c
                    INNER JOIN albumes al ON c.id_album = al.id_album
                    INNER JOIN artistas ar ON al.id_artista = ar.id_artista
                    INNER JOIN generos g ON c.id_genero = g.id_genero
                    WHERE c.id_album = :id_album
                    ORDER BY c.id_cancion ASC"; // Orden típico de tracklist
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id_album", $id_album, PDO::PARAM_INT);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch(PDOException $e){ return array(); }
        }

        // Leer canciones de un ARTISTA (Para el perfil del manager)
        public function readCancionesByArtista($id_artista){
            $sql = "SELECT 
                        c.*, 
                        al.titulo_album,
                        al.imagen_album, 
                        ar.pseudonimo_artista,
                        g.nombre_genero 
                    FROM ".$this->table." c
                    INNER JOIN albumes al ON c.id_album = al.id_album
                    INNER JOIN artistas ar ON al.id_artista = ar.id_artista
                    INNER JOIN generos g ON c.id_genero = g.id_genero
                    WHERE ar.id_artista = :id_artista
                    ORDER BY c.fecha_lanzamiento_cancion DESC";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id_artista", $id_artista, PDO::PARAM_INT);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch(PDOException $e){ return array(); }
        }

        public function deleteCancion($id) {
            $sql = "DELETE FROM ".$this->table." WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id);
                return $stmt->execute();
            } catch(PDOException $e){ return false; }
        }

        // LEER UNA CANCIÓN (Para editar)
        public function readGetCancion($id){
            $sql = "SELECT * FROM ".$this->table." WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id, PDO::PARAM_INT);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetch();
            } catch(PDOException $e){ return null; }
        }

        // ACTUALIZAR CANCIÓN
        public function updateCancion($id, $data){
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
                $stmt->bindValue(":id", $id);
                return $stmt->execute();
            } catch(PDOException $e){ return false; }
        }
    }
?>