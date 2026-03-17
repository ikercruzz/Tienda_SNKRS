<?php
class User {
    private $conn;
    private $table_name = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    // LOGIN: Buscamos al usuario y traemos el NOMBRE de su rol
    public function findByEmail($email) {
        $query = "SELECT u.*, r.nombre as rol_nombre 
                  FROM " . $this->table_name . " u
                  INNER JOIN roles r ON u.rol_id = r.id
                  WHERE u.correo = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CRUD: Listar todos los usuarios con el nombre de su rol
    public function getAll() {
        $query = "SELECT u.id, u.nombre_completo, u.correo, r.nombre as rol_nombre 
                  FROM " . $this->table_name . " u
                  INNER JOIN roles r ON u.rol_id = r.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CREAR/REGISTRAR: Ahora recibe el rol_id (número)
    public function create($nombre, $correo, $hash, $rol_id) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre_completo, correo, password_hash, rol_id) 
                  VALUES (:n, :c, :p, :r)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'n' => $nombre,
            'c' => $correo,
            'p' => $hash,
            'r' => $rol_id
        ]);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    public function updateAttempts($id, $count) {
        $query = "UPDATE " . $this->table_name . " SET intentos_fallidos = :count WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['count' => $count, 'id' => $id]);
    }
}