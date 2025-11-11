<?php
class Interprete {
    private $conn;
    private $table_name = "Interpretes";

    public $idInterprete;
    public $nombre;
    public $añoLanzamiento;
    public $añoRetiro;
    public $tipoInterprete;
    public $idGeneroPrincipal;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (nombre, añoLanzamiento, añoRetiro, tipoInterprete, idGeneroPrincipal) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $nombre = htmlspecialchars(strip_tags($this->nombre));
        $añoLanzamiento = (empty($this->añoLanzamiento) || $this->añoLanzamiento === '') ? null : $this->añoLanzamiento;
        $añoRetiro = (empty($this->añoRetiro) || $this->añoRetiro === '') ? null : $this->añoRetiro;
        $tipoInterprete = htmlspecialchars(strip_tags($this->tipoInterprete));
        $idGeneroPrincipal = (empty($this->idGeneroPrincipal) || $this->idGeneroPrincipal === '') ? null : $this->idGeneroPrincipal;
        
        if($stmt->execute([$nombre, $añoLanzamiento, $añoRetiro, $tipoInterprete, $idGeneroPrincipal])) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT i.*, g.nombre as genero_nombre 
                FROM " . $this->table_name . " i 
                LEFT JOIN Generos g ON i.idGeneroPrincipal = g.idGenero 
                ORDER BY i.nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idInterprete = :idInterprete LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idInterprete", $this->idInterprete);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->nombre = $row['nombre'];
            $this->añoLanzamiento = $row['añoLanzamiento'];
            $this->añoRetiro = $row['añoRetiro'];
            $this->tipoInterprete = $row['tipoInterprete'];
            $this->idGeneroPrincipal = $row['idGeneroPrincipal'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET nombre=?, añoLanzamiento=?, añoRetiro=?, tipoInterprete=?, idGeneroPrincipal=? 
                WHERE idInterprete=?";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $nombre = htmlspecialchars(strip_tags($this->nombre));
        $añoLanzamiento = (empty($this->añoLanzamiento) || $this->añoLanzamiento === '') ? null : $this->añoLanzamiento;
        $añoRetiro = (empty($this->añoRetiro) || $this->añoRetiro === '') ? null : $this->añoRetiro;
        $tipoInterprete = htmlspecialchars(strip_tags($this->tipoInterprete));
        $idGeneroPrincipal = (empty($this->idGeneroPrincipal) || $this->idGeneroPrincipal === '') ? null : $this->idGeneroPrincipal;
        $idInterprete = htmlspecialchars(strip_tags($this->idInterprete));
        
        if($stmt->execute([$nombre, $añoLanzamiento, $añoRetiro, $tipoInterprete, $idGeneroPrincipal, $idInterprete])) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idInterprete = :idInterprete";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idInterprete", $this->idInterprete);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
