<?php

require_once __DIR__ . '/Model/Shared/Database.php';

try {

    $conn = Database::getConnection();

    echo "<h2>GameZone - Oracle Cloud</h2>";

    echo "<p style='color:green;'>
            Conexión exitosa
          </p>";

    $sql = "SELECT COUNT(*) AS TOTAL FROM USUARIOS";

    $stmt = oci_parse($conn, $sql);

    if (!$stmt || !oci_execute($stmt)) {
        $error = $stmt ? oci_error($stmt) : oci_error($conn);
        throw new RuntimeException($error['message']);
    }

    $fila = oci_fetch_assoc($stmt);

    echo "Usuarios registrados: " . $fila['TOTAL'];

    oci_free_statement($stmt);
    oci_close($conn);

} catch (Throwable $e) {

    echo "<h2>Error</h2>";
    echo htmlspecialchars($e->getMessage());
}