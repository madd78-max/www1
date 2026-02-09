<?php
// Configuración global del sitio
$site_name = "Jardinería Valencia";
$site_phone = "+34 960 123 456";
$site_email = "info@jardineriavalencia.es";
$site_address = "Valencia, España";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' . $site_name : $site_name; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Servicios profesionales de jardinería en Valencia. Diseño, mantenimiento y cuidado de jardines.'; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-info">
                    <span><i class="fas fa-phone"></i> <?php echo $site_phone; ?></span>
                    <span><i class="fas fa-envelope"></i> <?php echo $site_email; ?></span>
                </div>
                <div class="top-bar-social">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <span class="logo-icon">🌿</span>
                    <div class="logo-text">
                        <span class="logo-main">Jardinería</span>
                        <span class="logo-sub">Valencia</span>
                    </div>
                </a>

                <!-- Navigation -->
                <nav class="main-nav">
                    <button class="mobile-menu-toggle" aria-label="Menú" onclick="toggleMobileMenu()">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="index.php" class="<?php echo $current_page === 'inicio' ? 'active' : ''; ?>">Inicio</a></li>
                        <li><a href="empresa.php" class="<?php echo $current_page === 'empresa' ? 'active' : ''; ?>">Empresa</a></li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle">
                                Servicios <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="#">Diseño de Jardines</a></li>
                                <li><a href="#">Mantenimiento</a></li>
                                <li><a href="#">Poda y Tala</a></li>
                                <li><a href="#">Riegos</a></li>
                                <li><a href="#">Jardines Verticales</a></li>
                            </ul>
                        </li>
                        <li><a href="proyectos.php" class="<?php echo ($current_page === 'proyectos') ? 'active' : ''; ?>">Proyectos</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </nav>

                <!-- CTA Button -->
                <a href="#contacto" class="btn btn-primary header-cta">
                    <i class="fas fa-calendar-check"></i>
                    Presupuesto
                </a>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
