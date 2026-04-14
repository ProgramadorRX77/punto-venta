<?php
/**
 * Herramienta para generar hashes de contraseñas
 * Ejecutar desde línea de comandos o navegador
 */

if (php_sapi_name() === 'cli') {
    // Ejecutar desde terminal
    echo "Ingrese la contraseña a hashear: ";
    $password = trim(fgets(STDIN));
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "\nHash generado:\n" . $hash . "\n";
} else {
    // Ejecutar desde navegador
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        echo "<h3>Hash generado:</h3>";
        echo "<textarea rows='3' cols='80'>" . $hash . "</textarea>";
        echo "<br><small>Copia este hash para insertarlo en la base de datos</small>";
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Generador de Hash de Contraseñas</title>
        <style>
            body { font-family: Arial; padding: 20px; }
            input { padding: 8px; width: 300px; }
            button { padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
        </style>
    </head>
    <body>
        <h2>Generador de Hash de Contraseñas</h2>
        <form method="POST">
            <input type="password" name="password" placeholder="Ingrese la contraseña" required>
            <button type="submit">Generar Hash</button>
        </form>
    </body>
    </html>
    <?php
}
?>