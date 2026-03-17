<?php
require_once '../config/Database.php';
require_once '../models/Product.php';
require_once '../utils/SecurityHelper.php';
require_once '../utils/SessionHelper.php';

SessionHelper::startSecureSession();

// Solo administradores pueden usar este controlador
if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../public/index.php?error=no_autorizado");
    exit();
}

$db = (new Database())->getConnection();
$productModel = new Product($db);
$action = $_GET['action'] ?? '';

// --- LÓGICA PARA CREAR PRODUCTO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
    if (!SecurityHelper::validateCSRFToken($_POST['csrf_token'])) { 
        die("Token de seguridad inválido."); 
    }

    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    // Validación de números negativos (Requisito de negocio)
    if ($precio <= 0 || $stock < 0) {
        header("Location: ../views/admin/inventario.php?error=valores_invalidos");
        exit();
    }

    // Procesar Imagen
    $nombreImg = $_FILES['imagen']['name'];
    $rutaTemporal = $_FILES['imagen']['tmp_name'];
    $rutaDestino = "../public/assets/img/" . $nombreImg;

    if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
        $nombre = SecurityHelper::sanitize($_POST['nombre']);
        $marca = SecurityHelper::sanitize($_POST['marca']);
        $desc = SecurityHelper::sanitize($_POST['descripcion']);

        if ($productModel->create($nombre, $marca, $precio, $stock, $nombreImg, $desc)) {
            // Redirección corregida a 'catalogo.php' con A
            header("Location: ../public/catalogo.php?success=creado");
            exit();
        } else {
            echo "Error crítico: No se pudo guardar en la base de datos.";
        }
    } else {
        echo "Error: No se pudo subir la imagen. Verifica la carpeta public/assets/img/";
    }
}

// --- LÓGICA PARA ELIMINAR PRODUCTO (NUEVO) ---
if ($action === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($productModel->delete($id)) {
        header("Location: ../views/admin/crud_stock.php?res=eliminado");
        exit();
    } else {
        echo "Error: No se pudo eliminar el producto.";
    }
}

// Añadir este bloque al final de controllers/ProductController.php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
    if (!SecurityHelper::validateCSRFToken($_POST['csrf_token'])) { die("Token inválido"); }

    $id = $_POST['id'];
    $nombre = SecurityHelper::sanitize($_POST['nombre']);
    $marca = SecurityHelper::sanitize($_POST['marca']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $desc = SecurityHelper::sanitize($_POST['descripcion']);

    // Validación de seguridad para el precio
    if ($precio <= 0 || $stock < 0) {
        header("Location: ../views/admin/editar_producto.php?id=$id&error=valores_invalidos");
        exit();
    }

    if ($productModel->update($id, $nombre, $marca, $precio, $stock, $desc)) {
        header("Location: ../views/admin/crud_stock.php?res=actualizado");
        exit();
    } else {
        echo "Error al actualizar el producto.";
    }
}