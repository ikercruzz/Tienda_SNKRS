<?php
class Product {
    private $conn;
    private $table_name = "productos";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los productos para el catálogo
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY fecha_registro DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Opcional: Para el futuro, crear un producto nuevo
    public function create($nombre, $marca, $precio, $stock, $imagen, $descripcion) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, marca, precio, stock, imagen, descripcion) 
                  VALUES (:n, :m, :p, :s, :i, :d)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'n' => $nombre,
            'm' => $marca,
            'p' => $precio,
            's' => $stock,
            'i' => $imagen,
            'd' => $descripcion
        ]);
    }

    public function delete($id) {
    $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    return $stmt->execute(['id' => $id]);
    }

    // Obtener un solo producto por ID (para el formulario de editar)
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar stock y precio
    public function update($id, $nombre, $marca, $precio, $stock, $descripcion) {
        $query = "UPDATE " . $this->table_name . " 
                SET nombre = :n, marca = :m, precio = :p, stock = :s, descripcion = :d 
                WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'n' => $nombre, 'm' => $marca, 'p' => $precio, 
            's' => $stock, 'd' => $descripcion, 'id' => $id
        ]);
    }
    

}