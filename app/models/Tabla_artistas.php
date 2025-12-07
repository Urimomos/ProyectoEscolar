<?php
    require_once(__DIR__.'/../config/Connect.php');

    class Tabla_artistas {
        private $connect;
        private $table = 'artistas';
        private $primary_key = 'id_artista';

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        //---------------------------------------------------------
        // CREAR ARTISTA
        //---------------------------------------------------------
        public function createArtista($data = array()){
            // Construimos los campos y valores dinámicamente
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
                echo "Error en createArtista: ".$e->getMessage();
                return false;
            }
        }

        //---------------------------------------------------------
        // LEER TODOS LOS ARTISTAS (CON JOIN A USUARIOS Y GENEROS)
        //---------------------------------------------------------
        public function readAllArtistas(){
            /**
             * Esta consulta une 3 tablas para cumplir con el requisito del PDF:
             * 1. artistas (Datos artísticos)
             * 2. usuarios (Foto y Nombre real)
             * 3. generos (Nombre del género)
             */
            $sql = "SELECT 
                        a.id_artista, 
                        a.pseudonimo_artista, 
                        a.nacionalidad_artista, 
                        a.biografia_artista, 
                        a.estatus_artista,
                        u.nombre_usuario, 
                        u.ap_usuario, 
                        u.imagen_usuario, 
                        u.sexo_usuario,
                        g.nombre_genero,
                        g.id_genero
                    FROM ".$this->table." a
                    INNER JOIN usuarios u ON a.id_usuario = u.id_usuario
                    INNER JOIN generos g ON a.id_genero = g.id_genero
                    ORDER BY a.pseudonimo_artista ASC";

            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetchAll();
            }
            catch(PDOException $e){
                echo "Error en readAllArtistas: ". $e->getMessage();
                return array();
            }
        }

        
        //---------------------------------------------------------
        // LEER UN ARTISTA ESPECÍFICO (Para editar o ver detalles)
        //---------------------------------------------------------
        public function readGetArtista($id_artista = 0){
            $sql = "SELECT 
                        a.*, 
                        u.nombre_usuario, 
                        u.ap_usuario, 
                        u.imagen_usuario,
                        u.sexo_usuario,   /* <--- AGREGADO */
                        u.email_usuario,  /* <--- AGREGADO */
                        g.nombre_genero 
                    FROM ".$this->table." a
                    INNER JOIN usuarios u ON a.id_usuario = u.id_usuario
                    INNER JOIN generos g ON a.id_genero = g.id_genero
                    WHERE a.".$this->primary_key." = :id";
            
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id_artista, PDO::PARAM_INT);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                return $stmt->fetch();
            }
            catch(PDOException $e){
                echo "Error en readGetArtista: ". $e->getMessage();
                return null;
            }
        }

        //---------------------------------------------------------
        // ACTUALIZAR ARTISTA
        //---------------------------------------------------------
        public function updateArtista($id_artista = 0, $data = array()){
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
                $stmt->bindValue(":id", $id_artista);
                return $stmt->execute();
            }
            catch(PDOException $e){
                echo "Error en updateArtista: ". $e->getMessage();
                return false;
            }
        }

        //---------------------------------------------------------
        // ELIMINAR ARTISTA
        //---------------------------------------------------------
        public function deleteArtista($id_artista = 0) {
            $sql = "DELETE FROM ".$this->table." WHERE ".$this->primary_key." = :id";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id", $id_artista);
                return $stmt->execute();
            }
            catch(PDOException $e){
                echo 'Error en deleteArtista: '.$e->getMessage();
                return false;
            }
        }
        
        //---------------------------------------------------------
        // VALIDAR SI UN USUARIO YA ES ARTISTA
        // (Para evitar crear duplicados al asignar rol artista)
        //---------------------------------------------------------
        public function checkUsuarioArtista($id_usuario){
            $sql = "SELECT count(*) as total FROM ".$this->table." WHERE id_usuario = :id_usuario";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":id_usuario", $id_usuario);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                return ($result['total'] > 0);
            } catch(PDOException $e){
                return false;
            }
        }

    } // Fin Clase
?>