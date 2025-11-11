<?php
class Cancion {
    private $conn;
    private $table_name = "Canciones";

    public $idCancion;
    public $titulo;
    public $duracion;
    public $tempoBPM;
    public $idioma;
    public $esInstrumental;
    public $fechaLanzamiento;
    public $idAlbumOriginal;
    public $idGenero;
    public $idInterpretePrincipal;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (titulo, duracion, tempoBPM, idioma, esInstrumental, fechaLanzamiento, idAlbumOriginal, idGenero, idInterpretePrincipal) 
                  VALUES (:titulo, :duracion, :tempoBPM, :idioma, :esInstrumental, :fechaLanzamiento, :idAlbumOriginal, :idGenero, :idInterpretePrincipal)";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->titulo=htmlspecialchars(strip_tags($this->titulo));
        $this->duracion=htmlspecialchars(strip_tags($this->duracion));
        $this->tempoBPM=htmlspecialchars(strip_tags($this->tempoBPM));
        $this->idioma=htmlspecialchars(strip_tags($this->idioma));
        $this->esInstrumental=htmlspecialchars(strip_tags($this->esInstrumental));
        $this->fechaLanzamiento=htmlspecialchars(strip_tags($this->fechaLanzamiento));
        $this->idAlbumOriginal=htmlspecialchars(strip_tags($this->idAlbumOriginal));
        $this->idGenero=htmlspecialchars(strip_tags($this->idGenero));
        $this->idInterpretePrincipal=htmlspecialchars(strip_tags($this->idInterpretePrincipal));

        // Vincular parámetros
        $stmt->bindParam(":titulo", $this->titulo, PDO::PARAM_STR);
        $stmt->bindParam(":duracion", $this->duracion, PDO::PARAM_STR);
        $stmt->bindParam(":esInstrumental", $this->esInstrumental, PDO::PARAM_INT);

        // Manejo de campos opcionales (nulos)
        if (is_null($this->tempoBPM) || $this->tempoBPM === '') $stmt->bindValue(":tempoBPM", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":tempoBPM", $this->tempoBPM, PDO::PARAM_INT);

        if (is_null($this->idioma) || $this->idioma === '') $stmt->bindValue(":idioma", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idioma", $this->idioma, PDO::PARAM_STR);

        if (is_null($this->fechaLanzamiento) || $this->fechaLanzamiento === '') $stmt->bindValue(":fechaLanzamiento", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":fechaLanzamiento", $this->fechaLanzamiento, PDO::PARAM_STR);

        if (is_null($this->idAlbumOriginal) || $this->idAlbumOriginal === '') $stmt->bindValue(":idAlbumOriginal", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idAlbumOriginal", $this->idAlbumOriginal, PDO::PARAM_INT);

        if (is_null($this->idGenero) || $this->idGenero === '') $stmt->bindValue(":idGenero", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idGenero", $this->idGenero, PDO::PARAM_INT);

        if (is_null($this->idInterpretePrincipal) || $this->idInterpretePrincipal === '') $stmt->bindValue(":idInterpretePrincipal", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idInterpretePrincipal", $this->idInterpretePrincipal, PDO::PARAM_INT);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT c.*, g.nombre as genero_nombre, i.nombre as interprete_nombre, a.titulo as album_titulo 
                FROM " . $this->table_name . " c 
                LEFT JOIN Generos g ON c.idGenero = g.idGenero 
                LEFT JOIN Interpretes i ON c.idInterpretePrincipal = i.idInterprete 
                LEFT JOIN Albumes a ON c.idAlbumOriginal = a.idAlbum 
                ORDER BY c.fechaLanzamiento DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idCancion = :idCancion LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idCancion", $this->idCancion);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->titulo = $row['titulo'];
            $this->duracion = $row['duracion'];
            $this->tempoBPM = $row['tempoBPM'];
            $this->idioma = $row['idioma'];
            $this->esInstrumental = $row['esInstrumental'];
            $this->fechaLanzamiento = $row['fechaLanzamiento'];
            $this->idAlbumOriginal = $row['idAlbumOriginal'];
            $this->idGenero = $row['idGenero'];
            $this->idInterpretePrincipal = $row['idInterpretePrincipal'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET titulo=:titulo, duracion=:duracion, tempoBPM=:tempoBPM, idioma=:idioma, 
                    esInstrumental=:esInstrumental, fechaLanzamiento=:fechaLanzamiento, 
                    idAlbumOriginal=:idAlbumOriginal, idGenero=:idGenero, 
                    idInterpretePrincipal=:idInterpretePrincipal 
                WHERE idCancion=:idCancion";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpiar datos
        $this->titulo=htmlspecialchars(strip_tags($this->titulo));
        $this->duracion=htmlspecialchars(strip_tags($this->duracion));
        $this->tempoBPM=htmlspecialchars(strip_tags($this->tempoBPM));
        $this->idioma=htmlspecialchars(strip_tags($this->idioma));
        $this->esInstrumental=htmlspecialchars(strip_tags($this->esInstrumental));
        $this->fechaLanzamiento=htmlspecialchars(strip_tags($this->fechaLanzamiento));
        $this->idAlbumOriginal=htmlspecialchars(strip_tags($this->idAlbumOriginal));
        $this->idGenero=htmlspecialchars(strip_tags($this->idGenero));
        $this->idInterpretePrincipal=htmlspecialchars(strip_tags($this->idInterpretePrincipal));
        $this->idCancion=htmlspecialchars(strip_tags($this->idCancion));

        $stmt->bindParam(":titulo", $this->titulo, PDO::PARAM_STR);
        $stmt->bindParam(":duracion", $this->duracion, PDO::PARAM_STR);
        $stmt->bindParam(":esInstrumental", $this->esInstrumental, PDO::PARAM_INT);
        $stmt->bindParam(":idCancion", $this->idCancion, PDO::PARAM_INT);

        // Manejo de campos opcionales (nulos)
        if (is_null($this->tempoBPM) || $this->tempoBPM === '') $stmt->bindValue(":tempoBPM", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":tempoBPM", $this->tempoBPM, PDO::PARAM_INT);

        if (is_null($this->idioma) || $this->idioma === '') $stmt->bindValue(":idioma", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idioma", $this->idioma, PDO::PARAM_STR);

        if (is_null($this->fechaLanzamiento) || $this->fechaLanzamiento === '') $stmt->bindValue(":fechaLanzamiento", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":fechaLanzamiento", $this->fechaLanzamiento, PDO::PARAM_STR);

        if (is_null($this->idAlbumOriginal) || $this->idAlbumOriginal === '') $stmt->bindValue(":idAlbumOriginal", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idAlbumOriginal", $this->idAlbumOriginal, PDO::PARAM_INT);

        if (is_null($this->idGenero) || $this->idGenero === '') $stmt->bindValue(":idGenero", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idGenero", $this->idGenero, PDO::PARAM_INT);

        if (is_null($this->idInterpretePrincipal) || $this->idInterpretePrincipal === '') $stmt->bindValue(":idInterpretePrincipal", null, PDO::PARAM_NULL);
        else $stmt->bindParam(":idInterpretePrincipal", $this->idInterpretePrincipal, PDO::PARAM_INT);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idCancion = :idCancion";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idCancion", $this->idCancion);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
