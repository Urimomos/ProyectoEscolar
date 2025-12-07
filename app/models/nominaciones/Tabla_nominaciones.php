<?php
    // Ajustamos la ruta de conexión (subimos 3 niveles: models -> nominaciones -> app -> config)
    require_once(__DIR__.'/../../config/Connect.php');

    class Tabla_nominaciones {
        private $connect;
        private $table = 'nominaciones';
        private $primary_key = 'id_nominacion';

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        public function createNominacion($data){
            // Campos: id_categoria, id_artista, id_album
            $sql = "INSERT INTO ".$this->table." (id_categoria_nominacion, id_artista, id_album, fecha_nominacion) 
                    VALUES (:categoria, :artista, :album, NOW())";
            try {
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":categoria", $data['id_categoria']);
                // Guardamos NULL si no aplica
                $stmt->bindValue(":artista", !empty($data['id_artista']) ? $data['id_artista'] : null);
                $stmt->bindValue(":album", !empty($data['id_album']) ? $data['id_album'] : null);
                return $stmt->execute();
            } catch (PDOException $e) { return false; }
        }

        public function readAllNominaciones(){
            // Esta consulta es "híbrida". Trae datos de Artistas y de Álbumes
            $sql = "SELECT 
                        n.id_nominacion,
                        c.nombre_categoria_nominacion,
                        ar.pseudonimo_artista,
                        al.titulo_album,
                        al.imagen_album,
                        u.imagen_usuario as foto_artista
                    FROM ".$this->table." n
                    INNER JOIN categorias_nominaciones c ON n.id_categoria_nominacion = c.id_categoria_nominacion
                    LEFT JOIN artistas ar ON n.id_artista = ar.id_artista
                    LEFT JOIN usuarios u ON ar.id_usuario = u.id_usuario
                    LEFT JOIN albumes al ON n.id_album = al.id_album
                    ORDER BY c.nombre_categoria_nominacion ASC";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch(PDOException $e){ return array(); }
        }

        public function deleteNominacion($id) {
            $sql = "DELETE FROM ".$this->table." WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id);
                return $stmt->execute();
            } catch(PDOException $e){ return false; }
        }
    }
?>