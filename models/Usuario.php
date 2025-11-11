<?php
class Usuario {
    private $conn;
    private $table_name = "Usuarios";

    public $idUsuario;
    public $email;
    public $contraseña;
    public $nombres;
    public $apellidos;
    public $sexo;
    public $fechaNacimiento;
    public $paisNacimiento;
    public $paisResidencia;
    public $idioma;
    public $fechaRegistro;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login() {
        $query = "SELECT idUsuario, email, contraseña, nombres, apellidos FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($this->contraseña, $row['contraseña'])) {
                $this->idUsuario = $row['idUsuario'];
                $this->nombres = $row['nombres'];
                $this->apellidos = $row['apellidos'];
                return true;
            }
        }
        return false;
    }

    public function create() {
        // Verificar que el email no exista
        $check_query = "SELECT idUsuario FROM " . $this->table_name . " WHERE email = ? LIMIT 1";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->execute([$this->email]);
        
        if($check_stmt->rowCount() > 0) {
            return false; // Email ya existe
        }
        
        // Usar sintaxis INSERT VALUES en lugar de SET
        $query = "INSERT INTO " . $this->table_name . " 
                (email, contraseña, nombres, apellidos, sexo, fechaNacimiento, paisNacimiento, paisResidencia, idioma) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash de la contraseña
        $hashed_password = password_hash($this->contraseña, PASSWORD_BCRYPT);
        
        // Ejecutar con array de valores en el orden correcto
        if($stmt->execute([
            $this->email,
            $hashed_password,
            $this->nombres,
            $this->apellidos,
            $this->sexo,
            $this->fechaNacimiento,
            $this->paisNacimiento,
            $this->paisResidencia,
            $this->idioma
        ])) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY fechaRegistro DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE idUsuario = :idUsuario LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idUsuario", $this->idUsuario);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->email = $row['email'];
            $this->nombres = $row['nombres'];
            $this->apellidos = $row['apellidos'];
            $this->sexo = $row['sexo'];
            $this->fechaNacimiento = $row['fechaNacimiento'];
            $this->paisNacimiento = $row['paisNacimiento'];
            $this->paisResidencia = $row['paisResidencia'];
            $this->idioma = $row['idioma'];
            $this->fechaRegistro = $row['fechaRegistro'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET email=:email, nombres=:nombres, apellidos=:apellidos, sexo=:sexo, 
                    fechaNacimiento=:fechaNacimiento, paisNacimiento=:paisNacimiento, 
                    paisResidencia=:paisResidencia, idioma=:idioma 
                WHERE idUsuario=:idUsuario";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":nombres", $this->nombres);
        $stmt->bindParam(":apellidos", $this->apellidos);
        $stmt->bindParam(":sexo", $this->sexo);
        $stmt->bindParam(":fechaNacimiento", $this->fechaNacimiento);
        $stmt->bindParam(":paisNacimiento", $this->paisNacimiento);
        $stmt->bindParam(":paisResidencia", $this->paisResidencia);
        $stmt->bindParam(":idioma", $this->idioma);
        $stmt->bindParam(":idUsuario", $this->idUsuario);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idUsuario = :idUsuario";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":idUsuario", $this->idUsuario);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
