<?php
class Album {
    private $conn;
    private $table_name = "Albumes";

    public $idAlbum;
    public $titulo;
    public $selloDiscografico;
    public $fechaLanzamiento;
    public $idGeneroPrincipal;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (titulo, selloDiscografico, fechaLanzamiento, idGeneroPrincipal) 
                  VALUES (:titulo, :selloDiscografico, :fechaLanzamiento, :idGeneroPrincipal)";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->titulo=htmlspecialchars(strip_tags($this->titulo));
        $this->selloDiscografico=htmlspecialchars(strip_tags($this->selloDiscografico));
        $this->fechaLanzamiento=htmlspecialchars(strip_tags($this->fechaLanzamiento));
        $this->idGeneroPrincipal=htmlspecialchars(strip_tags($this->idGeneroPrincipal));

        // Vincular parámetros
        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":selloDiscografico", $this->selloDiscografico);
        $stmt->bindParam(":fechaLanzamiento", $this->fechaLanzamiento);
        $stmt->bindParam(":idGeneroPrincipal", $this->idGeneroPrincipal);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT a.*, g.nombre as genero_nombre 
                FROM " . $this->table_name . " a 
                LEFT JOIN Generos g ON a.idGeneroPrincipal = g.idGenero 
                ORDER BY a.fechaLanzamiento DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idAlbum = :idAlbum LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idAlbum", $this->idAlbum);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->titulo = $row['titulo'];
            $this->selloDiscografico = $row['selloDiscografico'];
            $this->fechaLanzamiento = $row['fechaLanzamiento'];
            $this->idGeneroPrincipal = $row['idGeneroPrincipal'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET titulo=:titulo, selloDiscografico=:selloDiscografico, 
                    fechaLanzamiento=:fechaLanzamiento, idGeneroPrincipal=:idGeneroPrincipal 
                WHERE idAlbum=:idAlbum";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->titulo=htmlspecialchars(strip_tags($this->titulo));
        $this->selloDiscografico=htmlspecialchars(strip_tags($this->selloDiscografico));
        $this->fechaLanzamiento=htmlspecialchars(strip_tags($this->fechaLanzamiento));
        $this->idGeneroPrincipal=htmlspecialchars(strip_tags($this->idGeneroPrincipal));
        $this->idAlbum=htmlspecialchars(strip_tags($this->idAlbum));

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":selloDiscografico", $this->selloDiscografico);
        $stmt->bindParam(":fechaLanzamiento", $this->fechaLanzamiento);
        $stmt->bindParam(":idGeneroPrincipal", $this->idGeneroPrincipal);
        $stmt->bindParam(":idAlbum", $this->idAlbum);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idAlbum = :idAlbum";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idAlbum", $this->idAlbum);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
