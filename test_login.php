//<?php
//require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/UtilitarioModel.php';

//try {
//    $conn = OpenDB();
//
//    // Generar hashes reales para cada contraseña
//    $hashAdmin   = password_hash('Admin1234', PASSWORD_BCRYPT);
//    $hashCliente = password_hash('Cliente1234', PASSWORD_BCRYPT);
//
//    // 1. Sincronizar Administrador
//    $stmt1 = $conn->prepare("UPDATE usuario SET contrasenna = ?, estado = 'Activo' WHERE correoElectronico = 'admin@gamezone.com'");
//    $stmt1->bind_param("s", $hashAdmin);
//    $stmt1->execute();
//    $stmt1->close();
//
//    // 2. Sincronizar Cliente
//    $stmt2 = $conn->prepare("UPDATE usuario SET contrasenna = ?, estado = 'Activo' WHERE correoElectronico = 'cliente@gamezone.com'");
//    $stmt2->bind_param("s", $hashCliente);
//    $stmt2->execute();
//    $stmt2->close();
//
//    CloseDB($conn);
//
//    echo "<h2 style='color:green;'>¡Ambos usuarios sincronizados con éxito!</h2>";
//    echo "<p><b>Admin:</b> admin@gamezone.com / Admin1234</p>";
//    echo "<p><b>Cliente:</b> cliente@gamezone.com / Cliente1234</p>";

//} catch (Throwable $e) {
//    echo "<h2 style='color:red;'>Error: " . $e->getMessage() . "</h2>";
//}