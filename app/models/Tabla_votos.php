<?php
    require_once(__DIR__.'/../config/Connect.php');

    class Tabla_votos {
        private $connect;

        public function __construct() {
            $db = new Connect();
            $this->connect = $db->connect;
        }

        // 1. Obtener todos los nominados de una categoría específica
       public function getNominadosPorCategoria($id_categoria){
        $sql = "SELECT 
                    n.id_nominacion,
                    n.contador_nominacion,
                    n.id_artista,
                    n.id_album,
                    ar.pseudonimo_artista,
                    u.imagen_usuario as foto_artista,
                    al.titulo_album,
                    al.imagen_album,
                    ar_alb.pseudonimo_artista as artista_del_album
                FROM nominaciones n
                LEFT JOIN artistas ar ON n.id_artista = ar.id_artista
                LEFT JOIN usuarios u ON ar.id_usuario = u.id_usuario
                LEFT JOIN albumes al ON n.id_album = al.id_album
                LEFT JOIN artistas ar_alb ON al.id_artista = ar_alb.id_artista
                WHERE n.id_categoria_nominacion = :id_cat
                ORDER BY n.contador_nominacion DESC";

        try{
            $stmt = $this->connect->prepare($sql);
            $stmt->bindValue(":id_cat", $id_categoria);
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e){ return array(); }
    }

        // 2. Verificar si el usuario YA votó por este nominado
        // (Para evitar spam de votos)
        public function haVotado($id_nominacion, $id_usuario){
            $sql = "SELECT COUNT(*) as total FROM votaciones 
                    WHERE id_nominacion = :nom AND id_usuario = :user";
            try{
                $stmt = $this->connect->prepare($sql);
                $stmt->bindValue(":nom", $id_nominacion);
                $stmt->bindValue(":user", $id_usuario);
                $stmt->execute();
                $res = $stmt->fetch(PDO::FETCH_ASSOC);
                return ($res['total'] > 0);
            } catch(PDOException $e){ return true; } // Ante duda, bloqueamos
        }

        // 3. Registrar el Voto
        public function registrarVoto($id_nominacion, $id_usuario){
            try {
                $this->connect->beginTransaction();

                // A. Insertar en tabla histórica (votaciones)
                $sql1 = "INSERT INTO votaciones (id_nominacion, id_usuario, fecha_votacion) VALUES (:nom, :user, NOW())";
                $stmt1 = $this->connect->prepare($sql1);
                $stmt1->bindValue(":nom", $id_nominacion);
                $stmt1->bindValue(":user", $id_usuario);
                $stmt1->execute();

                // B. Actualizar contador rápido en tabla nominaciones (Requisito PDF: contador_nominacion)
                $sql2 = "UPDATE nominaciones SET contador_nominacion = contador_nominacion + 1 WHERE id_nominacion = :nom";
                $stmt2 = $this->connect->prepare($sql2);
                $stmt2->bindValue(":nom", $id_nominacion);
                $stmt2->execute();

                $this->connect->commit();
                return true;

            } catch (PDOException $e) {
                $this->connect->rollBack();
                return false;
            }
        }
        
        // 4. Obtener nombre de categoría (para el título)
        public function getNombreCategoria($id){
            $sql = "SELECT nombre_categoria_nominacion FROM categorias_nominaciones WHERE id_categoria_nominacion = :id";
            $stmt = $this->connect->prepare($sql);
            $stmt->bindValue(":id", $id);
            $stmt->execute();
            return $stmt->fetchColumn();
        }
    }
?>