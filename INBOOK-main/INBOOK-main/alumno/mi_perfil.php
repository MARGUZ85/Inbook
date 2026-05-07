<?php
session_start();
require_once '../config/db.php';

// Verificación de sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Consultar datos del alumno, incluyendo su carrera
$stmt = $pdo->prepare("SELECT u.*, c.nombre_carrera 
                       FROM usuarios u 
                       LEFT JOIN carreras c ON u.carrera_id = c.id 
                       WHERE u.id = ?");
$stmt->execute([$user_id]);
$alumno = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil | INBOOK</title>
    <link rel="stylesheet" href="../assets/css/main.css">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        .profile-container { 
            max-width: 900px; 
            margin: 30px auto; 
            background: #fff; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.1); 
        }

        .profile-banner { 
            height: 250px; 
            background: #444 url('../auth/ver_binario.php?t=usuarios&id=<?php echo $user_id; ?>&c=fondo') no-repeat center center; 
            background-size: cover;
            position: relative;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid #fff;
            position: absolute;
            bottom: -75px;
            left: 50px;
            object-fit: cover;
        }

        .profile-content { padding: 90px 50px 40px; }

        .profile-info { color: #636e72; font-weight: 500; }

        .profile-bio { 
            margin-top: 25px; 
            padding: 20px; 
            background: #f8f9fa; 
            border-radius: 10px; 
            border-left: 5px solid #6f42c1; 
        }

        .btn-edit-profile { 
            background: #6f42c1; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 25px; 
            text-decoration: none; 
            font-weight: bold;
        }

        .btn-edit-profile:hover { 
            background: #5a32a3; 
        }

        /* 📱 RESPONSIVE */
        @media (max-width: 768px) {
            .profile-avatar {
                left: 50%;
                transform: translateX(-50%);
            }

            .profile-content {
                padding: 100px 20px 30px;
                text-align: center;
            }

            .profile-header {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="home.php" style="color:white; text-decoration:none;">← Volver</a>
        <b>SESIÓN: <?php echo htmlspecialchars($alumno['nombre']); ?></b>
    </div>
</div>

<div class="container">
    <div class="profile-container">

        <div class="profile-banner">
            <img src="../auth/ver_binario.php?t=usuarios&id=<?php echo $user_id; ?>&c=foto" 
                 class="profile-avatar" alt="Avatar">
        </div>

        <div class="profile-content">

            <div class="d-flex justify-content-between align-items-start flex-wrap profile-header">

                <div>
                    <h1 class="mb-1"><?php echo htmlspecialchars($alumno['nombre']); ?></h1>

                    <div class="profile-info">
                        🎓 <?php echo htmlspecialchars($alumno['nombre_carrera'] ?? 'Carrera no asignada'); ?> | 
                        📖 <?php echo $alumno['semestre']; ?>° Semestre
                    </div>
                </div>

                <a href="editar_perfil.php" class="btn-edit-profile mt-3 mt-md-0">
                    Editar Perfil
                </a>

            </div>

            <div class="profile-bio">
                <h5>Sobre mí</h5>
                <p>
                    <?php 
                    echo !empty($alumno['descripcion']) 
                        ? nl2br(htmlspecialchars($alumno['descripcion'])) 
                        : "Este estudiante aún no ha redactado su biografía.";
                    ?>
                </p>
            </div>

        </div>
    </div>
</div>

</body>
</html>