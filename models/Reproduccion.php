<?php
class Reproduccion {
    private $conn;
    private $table_name = "Reproducciones";

    public $idReproduccion;
    public $idUsuario;
    public $idCancion;
    public $fechaReproduccion;
    public $horaReproduccion;
    public $segundosReproducidos;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (idUsuario, idCancion, fechaReproduccion, horaReproduccion, segundosReproducidos) 
                  VALUES (:idUsuario, :idCancion, :fechaReproduccion, :horaReproduccion, :segundosReproducidos)";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->idUsuario=htmlspecialchars(strip_tags($this->idUsuario));
        $this->idCancion=htmlspecialchars(strip_tags($this->idCancion));
        $this->fechaReproduccion=htmlspecialchars(strip_tags($this->fechaReproduccion));
        $this->horaReproduccion=htmlspecialchars(strip_tags($this->horaReproduccion));
        $this->segundosReproducidos=htmlspecialchars(strip_tags($this->segundosReproducidos));

        // Vincular parámetros
        $stmt->bindParam(":idUsuario", $this->idUsuario);
        $stmt->bindParam(":idCancion", $this->idCancion);
        $stmt->bindParam(":fechaReproduccion", $this->fechaReproduccion);
        $stmt->bindParam(":horaReproduccion", $this->horaReproduccion);
        $stmt->bindParam(":segundosReproducidos", $this->segundosReproducidos);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT r.*, u.nombres, u.apellidos, c.titulo as cancion_titulo 
                FROM " . $this->table_name . " r 
                LEFT JOIN Usuarios u ON r.idUsuario = u.idUsuario 
                LEFT JOIN Canciones c ON r.idCancion = c.idCancion 
                ORDER BY r.fechaReproduccion DESC, r.horaReproduccion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idReproduccion = :idReproduccion LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idReproduccion", $this->idReproduccion);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->idUsuario = $row['idUsuario'];
            $this->idCancion = $row['idCancion'];
            $this->fechaReproduccion = $row['fechaReproduccion'];
            $this->horaReproduccion = $row['horaReproduccion'];
            $this->segundosReproducidos = $row['segundosReproducidos'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET idUsuario=:idUsuario, idCancion=:idCancion, fechaReproduccion=:fechaReproduccion, 
                    horaReproduccion=:horaReproduccion, segundosReproducidos=:segundosReproducidos 
                WHERE idReproduccion=:idReproduccion";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->idUsuario=htmlspecialchars(strip_tags($this->idUsuario));
        $this->idCancion=htmlspecialchars(strip_tags($this->idCancion));
        $this->fechaReproduccion=htmlspecialchars(strip_tags($this->fechaReproduccion));
        $this->horaReproduccion=htmlspecialchars(strip_tags($this->horaReproduccion));
        $this->segundosReproducidos=htmlspecialchars(strip_tags($this->segundosReproducidos));
        $this->idReproduccion=htmlspecialchars(strip_tags($this->idReproduccion));

        $stmt->bindParam(":idUsuario", $this->idUsuario);
        $stmt->bindParam(":idCancion", $this->idCancion);
        $stmt->bindParam(":fechaReproduccion", $this->fechaReproduccion);
        $stmt->bindParam(":horaReproduccion", $this->horaReproduccion);
        $stmt->bindParam(":segundosReproducidos", $this->segundosReproducidos);
        $stmt->bindParam(":idReproduccion", $this->idReproduccion);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idReproduccion = :idReproduccion";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idReproduccion", $this->idReproduccion);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
