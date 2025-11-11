<?php
class Calificacion {
    private $conn;
    private $table_name = "Calificaciones";

    public $idCalificacion;
    public $idUsuario;
    public $idCancion;
    public $calificacion;
    public $comentario;
    public $fechaCalificacion;
    public $horaCalificacion;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (idUsuario, idCancion, calificacion, comentario, fechaCalificacion, horaCalificacion) 
                  VALUES (:idUsuario, :idCancion, :calificacion, :comentario, :fechaCalificacion, :horaCalificacion)";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->idUsuario=htmlspecialchars(strip_tags($this->idUsuario));
        $this->idCancion=htmlspecialchars(strip_tags($this->idCancion));
        $this->calificacion=htmlspecialchars(strip_tags($this->calificacion));
        $this->comentario=htmlspecialchars(strip_tags($this->comentario));
        $this->fechaCalificacion=htmlspecialchars(strip_tags($this->fechaCalificacion));
        $this->horaCalificacion=htmlspecialchars(strip_tags($this->horaCalificacion));

        // Vincular parámetros
        $stmt->bindParam(":idUsuario", $this->idUsuario);
        $stmt->bindParam(":idCancion", $this->idCancion);
        $stmt->bindParam(":calificacion", $this->calificacion);
        $stmt->bindParam(":comentario", $this->comentario);
        $stmt->bindParam(":fechaCalificacion", $this->fechaCalificacion);
        $stmt->bindParam(":horaCalificacion", $this->horaCalificacion);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT cal.*, u.nombres, u.apellidos, c.titulo as cancion_titulo 
                FROM " . $this->table_name . " cal 
                LEFT JOIN Usuarios u ON cal.idUsuario = u.idUsuario 
                LEFT JOIN Canciones c ON cal.idCancion = c.idCancion 
                ORDER BY cal.fechaCalificacion DESC, cal.horaCalificacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idCalificacion = :idCalificacion LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idCalificacion", $this->idCalificacion);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->idUsuario = $row['idUsuario'];
            $this->idCancion = $row['idCancion'];
            $this->calificacion = $row['calificacion'];
            $this->comentario = $row['comentario'];
            $this->fechaCalificacion = $row['fechaCalificacion'];
            $this->horaCalificacion = $row['horaCalificacion'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET idUsuario=:idUsuario, idCancion=:idCancion, calificacion=:calificacion, 
                    comentario=:comentario, fechaCalificacion=:fechaCalificacion, 
                    horaCalificacion=:horaCalificacion 
                WHERE idCalificacion=:idCalificacion";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->idUsuario=htmlspecialchars(strip_tags($this->idUsuario));
        $this->idCancion=htmlspecialchars(strip_tags($this->idCancion));
        $this->calificacion=htmlspecialchars(strip_tags($this->calificacion));
        $this->comentario=htmlspecialchars(strip_tags($this->comentario));
        $this->fechaCalificacion=htmlspecialchars(strip_tags($this->fechaCalificacion));
        $this->horaCalificacion=htmlspecialchars(strip_tags($this->horaCalificacion));
        $this->idCalificacion=htmlspecialchars(strip_tags($this->idCalificacion));

        $stmt->bindParam(":idUsuario", $this->idUsuario);
        $stmt->bindParam(":idCancion", $this->idCancion);
        $stmt->bindParam(":calificacion", $this->calificacion);
        $stmt->bindParam(":comentario", $this->comentario);
        $stmt->bindParam(":fechaCalificacion", $this->fechaCalificacion);
        $stmt->bindParam(":horaCalificacion", $this->horaCalificacion);
        $stmt->bindParam(":idCalificacion", $this->idCalificacion);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idCalificacion = :idCalificacion";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idCalificacion", $this->idCalificacion);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
