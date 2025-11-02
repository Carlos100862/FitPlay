<?php
// fitplay.php
session_start();
include 'includes/db.php';
include 'includes/auth.php';

$page_title = "FitPlay - Plataforma de Cursos Fitness";

// Buscar cursos aprovados E NÃO DELETADOS
$query = "SELECT c.*, u.nome as instructor_name 
          FROM cursos c 
          JOIN usuarios u ON c.personal_id = u.id 
          WHERE c.status = 'aprovado' AND c.deleted_at IS NULL
          ORDER BY c.id DESC 
          LIMIT 6";
$result = $conn->query($query);
$featured_courses = $result->fetch_all(MYSQLI_ASSOC);

// Buscar todos os cursos aprovados E NÃO DELETADOS
$query_all = "SELECT c.*, u.nome as instructor_name 
              FROM cursos c 
              JOIN usuarios u ON c.personal_id = u.id 
              WHERE c.status = 'aprovado' AND c.deleted_at IS NULL
              ORDER BY c.id DESC";
$result_all = $conn->query($query_all);
$all_courses = $result_all->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Override das cores para Laranja Energético */
        :root {
            --primary-color: #FF6B35;
            --primary-dark: #E55A2B;
            --secondary-color: #FF8E53;
            --accent-color: #FFD166;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
        }
        
        /* CORREÇÃO DO PROBLEMA - Hero Section */
        .hero {
            margin-top: 80px;
            height: 70vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        
        body {
            padding-top: 0 !important;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="hero">
        <div class="hero-content">
            <h1>Transforme seu corpo, transforme sua vida</h1>
            <p>Acesse os melhores cursos de fitness com os melhores profissionais</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Comece Agora</a>
            <?php else: ?>
                <a href="<?php echo $_SESSION['tipo']; ?>/dashboard.php" class="btn">Meu Dashboard</a>
            <?php endif; ?>
        </div>
    </section>

    <section id="featured-courses">
        <h2 class="section-title">Cursos em Destaque</h2>
        <div class="courses-grid">
            <?php foreach($featured_courses as $course): ?>
               <div class="course-card">
    <?php if (!empty($course['capa_url'])): ?>
        <div class="course-img">
            <img src="<?php echo $course['capa_url']; ?>" alt="<?php echo htmlspecialchars($course['titulo']); ?>">
        </div>
    <?php else: ?>
        <div class="course-img">
            <span>💪</span>
        </div>
    <?php endif; ?>
    <div class="course-info">
        <h3 class="course-title"><?php echo htmlspecialchars($course['titulo']); ?></h3>
        <p class="course-description"><?php echo htmlspecialchars($course['descricao']); ?></p>
        <p class="course-instructor">Por: <?php echo htmlspecialchars($course['instructor_name']); ?></p>
        <div class="course-footer">
            <div class="course-price">R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?></div>
            <div class="course-actions">
    <a href="cursos_detalhes.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary">
        <i class="fas fa-eye"></i> Ver Detalhes
    </a>
    <?php if (isset($_SESSION['user_id']) && $_SESSION['tipo'] == 'cliente'): ?>
        <button class="btn" onclick="addToCart({
            id: <?php echo $course['id']; ?>,
            title: '<?php echo addslashes($course['titulo']); ?>',
            price: <?php echo $course['preco']; ?>,
            instructor: '<?php echo addslashes($course['instructor_name']); ?>',
            image: '<?php echo addslashes($course['capa_url'] ?? ''); ?>'
        })">
            <i class="fas fa-shopping-cart"></i> Comprar
        </button>
    <?php elseif (!isset($_SESSION['user_id'])): ?>
        <a href="login.php" class="btn btn-primary">Comprar</a>
    <?php endif; ?>
</div>
        </div>
    </div>
</div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="all-courses">
        <h2 class="section-title">Todos os Cursos</h2>
        <div class="courses-grid">
            <?php foreach($all_courses as $course): ?>
                <div class="course-card">
                    <?php if (!empty($course['capa_url'])): ?>
                        <div class="course-img">
                            <img src="<?php echo $course['capa_url']; ?>" alt="<?php echo htmlspecialchars($course['titulo']); ?>">
                        </div>
                    <?php else: ?>
                        <div class="course-img">
                            <span>💪</span>
                        </div>
                    <?php endif; ?>
                    <div class="course-info">
                        <h3 class="course-title"><?php echo htmlspecialchars($course['titulo']); ?></h3>
                        <p class="course-description"><?php echo htmlspecialchars($course['descricao']); ?></p>
                        <p class="course-instructor">Por: <?php echo htmlspecialchars($course['instructor_name']); ?></p>
                        <div class="course-price">R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?></div>
                        <div class="course-actions">
                            <a href="cursos_detalhes.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary">
                                <i class="fas fa-eye"></i> Ver Detalhes
                            </a>
                            <?php if (isset($_SESSION['user_id']) && $_SESSION['tipo'] == 'cliente'): ?>
                                <button class="btn" onclick="addToCart({
                                    id: <?php echo $course['id']; ?>,
                                    title: '<?php echo addslashes($course['titulo']); ?>',
                                    price: <?php echo $course['preco']; ?>,
                                    instructor: '<?php echo addslashes($course['instructor_name']); ?>',
                                    image: '<?php echo addslashes($course['capa_url'] ?? ''); ?>'
                                })">
                                    <i class="fas fa-shopping-cart"></i> Comprar
                                </button>
                            <?php elseif (!isset($_SESSION['user_id'])): ?>
                                <a href="login.php" class="btn btn-primary">Comprar</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
// Sistema de carrinho simplificado
function addToCart(curso) {
    console.log('Tentando adicionar ao carrinho:', curso);
    
    fetch('includes/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&curso=${encodeURIComponent(JSON.stringify(curso))}`
    })
    .then(response => response.json())
    .then(result => {
        console.log('Resposta:', result);
        if (result.success) {
            alert('✅ ' + result.message);
            updateCartCount();
        } else {
            alert('⚠️ ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('❌ Erro ao adicionar curso ao carrinho');
    });
}

async function updateCartCount() {
    try {
        const response = await fetch('includes/cart.php?action=count');
        const result = await response.json();
        
        const cartCount = document.querySelector('.cart-count');
        if (cartCount) {
            cartCount.textContent = result.count;
            cartCount.style.display = result.count > 0 ? 'flex' : 'none';
        }
    } catch (error) {
        console.error('Erro ao atualizar contador:', error);
    }
}

// Inicializar contador quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});
</script>
</body>
</html>