<?php
// cliente/assistir.php
session_start();
include '../includes/db.php';
include '../includes/auth.php';

requireLogin();
if (!isCliente()) {
    header("Location: ../fitplay.php");
    exit();
}

if (!isset($_GET['curso_id'])) {
    header("Location: dashboard.php");
    exit();
}

$curso_id = intval($_GET['curso_id']);
$cliente_id = $_SESSION['user_id'];

// Verificar se o cliente comprou o curso (INCLUINDO CURSOS DELETADOS)
$check_query = "SELECT c.* 
                FROM compras comp 
                JOIN cursos c ON comp.curso_id = c.id 
                WHERE comp.cliente_id = $cliente_id 
                AND comp.curso_id = $curso_id 
                AND (c.deleted_at IS NULL OR c.deleted_at IS NOT NULL)";
$result = $conn->query($check_query);

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}

$curso = $result->fetch_assoc();
// ... resto do código
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistir: <?php echo htmlspecialchars($curso['titulo']); ?> - FitPlay</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #000;
            color: #fff;
            line-height: 1.6;
        }

        .video-container {
            max-width: 1200px;
            margin: 80px auto 20px;
            padding: 0 15px;
            width: 100%;
        }
        
        .video-player {
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* Proporção 16:9 */
            background-color: #000;
            border-radius: 10px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .video-player iframe,
        .video-player video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
        }
        
        .video-info {
            background-color: #1a1a1a;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #333;
        }
        
        .video-title {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #ff6600;
            line-height: 1.3;
        }
        
        .video-instructor {
            color: #ccc;
            margin-bottom: 15px;
            font-size: 1rem;
        }
        
        .video-description {
            line-height: 1.6;
            color: #e0e0e0;
        }

        /* Header responsivo */
        .header {
            background: #000;
            padding: 15px 0;
            border-bottom: 2px solid #ff6600;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff6600;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            gap: 20px;
        }

        .nav-menu a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-menu a:hover {
            color: #ff6600;
        }

        /* Footer responsivo */
        .footer {
            background: #1a1a1a;
            padding: 30px 0;
            margin-top: 40px;
            border-top: 1px solid #333;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            text-align: center;
            color: #ccc;
        }

        /* Mobile First */
        @media (max-width: 768px) {
            .video-container {
                margin: 70px auto 15px;
                padding: 0 10px;
            }
            
            .video-title {
                font-size: 1.3rem;
            }
            
            .video-info {
                padding: 15px;
            }

            .header-content {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .video-container {
                margin: 60px auto 10px;
            }
            
            .video-title {
                font-size: 1.2rem;
            }
            
            .video-info {
                padding: 12px;
            }

            .video-description {
                font-size: 0.9rem;
            }
        }

        /* Telas grandes */
        @media (min-width: 1200px) {
            .video-container {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="video-container">
        <div class="video-player">
            <?php if (strpos($curso['video_url'], 'youtube.com') !== false || strpos($curso['video_url'], 'youtu.be') !== false): ?>
                <!-- Embed do YouTube -->
                <iframe 
                    src="https://www.youtube.com/embed/<?php echo getYouTubeId($curso['video_url']); ?>" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            <?php else: ?>
                <!-- Player de vídeo HTML5 -->
                <video controls>
                    <source src="<?php echo htmlspecialchars($curso['video_url']); ?>" type="video/mp4">
                    Seu navegador não suporta o elemento de vídeo.
                </video>
            <?php endif; ?>
        </div>
        
        <div class="video-info">
            <h1 class="video-title"><?php echo htmlspecialchars($curso['titulo']); ?></h1>
            <p class="video-instructor">Instrutor: <?php echo htmlspecialchars($curso['instructor_name']); ?></p>
            <div class="video-description">
                <?php echo nl2br(htmlspecialchars($curso['descricao'])); ?>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>

    <?php
    function getYouTubeId($url) {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
        return isset($matches[1]) ? $matches[1] : '';
    }
    ?>
</body>
</html>