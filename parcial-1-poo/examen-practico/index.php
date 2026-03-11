<?php

require_once 'Usuario.php';
require_once 'Admin.php';
require_once 'Alumno.php';

$usuarios = [];
$errores = [];

try {
    $usuarios[] = new Admin("José Alfonso Aguilar", "jose.alfonso.aguilar@gmail.com");
} catch (Exception $e) {
    $errores[] = $e->getMessage();
}

try {
    $usuarios[] = new Alumno("carla tiznado", "carlatiznado@gmail.com", "AL2024001");
} catch (Exception $e) {
    $errores[] = $e->getMessage();
}

try {
    $usuarios[] = new Alumno("jeremy sanyiago osuna martinez", "jeremyom666@gmail.com", "AL2024002");
} catch (Exception $e) {
    $errores[] = $e->getMessage();
}

// Usuario con correo inválido - para mostrar la excepción
try {
    $usuarios[] = new Alumno("Juan Pérez", "correo-invalido", "AL2024003");
} catch (Exception $e) {
    $errores[] = $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen Práctico - Parcial 1 POO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .error {
            color: #d32f2f;
            padding: 10px;
            background-color: #ffebee;
            border-left: 4px solid #d32f2f;
            margin: 10px 0;
            border-radius: 4px;
        }
        .success {
            color: #388e3c;
            padding: 10px;
            background-color: #e8f5e9;
            border-left: 4px solid #388e3c;
            margin: 10px 0;
            border-radius: 4px;
        }
        .menu {
            background-color: #2196F3;
            color: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .menu h2 {
            margin-top: 0;
        }
        .menu-item {
            padding: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Examen Práctico - POO (Parcial 1)</h1>
        
        <div class="menu">
            <h2>Menú de Opciones Disponibles:</h2>
            <div class="menu-item">1. Admin válido</div>
            <div class="menu-item">1. Alumno válido</div>
            <div class="menu-item">1. Usuario/Alumno con correo inválido para probar la excepción</div>
        </div>

        <?php if (!empty($errores)): ?>
            <h3>Errores Detectados:</h3>
            <?php foreach ($errores as $error): ?>
                <div class="error"> <?php echo $error; ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($usuarios)): ?>
            <div class="success">✓ Se muestran <?php echo count($usuarios); ?> usuario(s) creado(s) correctamente</div>
            
            <h3>Tabla de Usuarios:</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Matrícula (si aplica)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usuario->getNombre()); ?></td>
                            <td><?php echo htmlspecialchars($usuario->getCorreo()); ?></td>
                            <td><?php echo htmlspecialchars($usuario->getRol()); ?></td>
                            <td>
                                <?php 
                                    if ($usuario instanceof Alumno) {
                                        echo htmlspecialchars($usuario->getMatricula());
                                    } else {
                                        echo "-";
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
