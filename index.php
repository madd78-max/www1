<?php
$page_title = 'Inicio';
$page_description = 'Servicios profesionales de jardinería en Valencia. Diseño, mantenimiento y cuidado de jardines. Más de 15 años de experiencia transformando espacios verdes.';
$current_page = 'inicio';
include 'components/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="images/hero-garden.jpg" alt="Jardín hermoso diseñado por Jardinería Valencia">
        </div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-award"></i>
                    Más de 15 años de experiencia
                </div>
                <h1 class="hero-title">
                    Transformamos tu espacio exterior en un <span>oasis de naturaleza</span>
                </h1>
                <p class="hero-description">
                    Somos expertos en jardinería y paisajismo en Valencia. Diseñamos, creamos y mantenemos jardines que transmiten belleza, armonía y bienestar. Tu sueño verde, hecho realidad.
                </p>
                <div class="hero-buttons">
                    <a href="#contacto" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-check"></i>
                        Solicitar Presupuesto
                    </a>
                    <a href="empresa.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-right"></i>
                        Conócenos
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-number" data-target="500">500+</div>
                        <div class="hero-stat-label">Proyectos</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-number" data-target="15">15+</div>
                        <div class="hero-stat-label">Años Experiencia</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-number" data-target="350">350+</div>
                        <div class="hero-stat-label">Clientes</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Nuestros Servicios</span>
                <h2 class="section-title">Soluciones integrales para tu jardín</h2>
                <p class="section-description">
                    Ofrecemos un servicio completo de jardinería, desde el diseño inicial hasta el mantenimiento continuo, para que disfrutes de un espacio verde perfecto todo el año.
                </p>
            </div>
            
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-pencil-ruler"></i>
                    </div>
                    <h3 class="service-title">Diseño de Jardines</h3>
                    <p class="service-description">
                        Creamos diseños personalizados adaptados a tu espacio, estilo y necesidades. Proyectos únicos que reflejan tu personalidad.
                    </p>
                    <a href="#" class="service-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="service-title">Mantenimiento</h3>
                    <p class="service-description">
                        Cuidamos tu jardín durante todo el año. Poda, fertilización, control de plagas y todo lo necesario para mantenerlo perfecto.
                    </p>
                    <a href="#" class="service-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-cut"></i>
                    </div>
                    <h3 class="service-title">Poda y Tala</h3>
                    <p class="service-description">
                        Servicio profesional de poda de árboles y arbustos. Técnicas especializadas para promover el crecimiento saludable de tus plantas.
                    </p>
                    <a href="#" class="service-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3 class="service-title">Sistemas de Riego</h3>
                    <p class="service-description">
                        Instalación y mantenimiento de sistemas de riego automático. Ahorra agua y mantén tu jardín hidratado de forma eficiente.
                    </p>
                    <a href="#" class="service-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3 class="service-title">Césped Natural</h3>
                    <p class="service-description">
                        Instalación de césped natural de alta calidad. Preparación del terreno, siembra o plantación de tepes y mantenimiento.
                    </p>
                    <a href="#" class="service-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <h3 class="service-title">Jardines Verticales</h3>
                    <p class="service-description">
                        Diseño e instalación de jardines verticales y muros verdes. Soluciones innovadoras para espacios reducidos.
                    </p>
                    <a href="#" class="service-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-images">
                    <div class="about-image-main">
                        <img src="images/about-main.jpg" alt="Jardinero profesional trabajando">
                    </div>
                    <div class="about-image-secondary">
                        <img src="images/project-1.jpg" alt="Diseño de jardín moderno">
                    </div>
                </div>
                <div class="about-content">
                    <span class="section-label">Sobre Nosotros</span>
                    <h2 class="section-title">Pasión por la jardinería desde 2008</h2>
                    <p class="section-description">
                        En Jardinería Valencia llevamos más de 15 años transformando espacios exteriores en auténticos oasis de naturaleza. Nuestro equipo de profesionales apasionados combina creatividad, conocimiento técnico y respeto por el medio ambiente en cada proyecto.
                    </p>
                    <p class="section-description">
                        Nos especializamos en el diseño, creación y mantenimiento de jardines en Valencia y alrededores, ofreciendo soluciones personalizadas para hogares, empresas y comunidades.
                    </p>
                    
                    <div class="about-features">
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Profesionales certificados</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Materiales de calidad</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Garantía en todos los trabajos</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Atención personalizada</span>
                        </div>
                    </div>
                    
                    <a href="empresa.php" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i>
                        Conoce nuestra historia
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section values-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Nuestros Valores</span>
                <h2 class="section-title">Lo que nos define como empresa</h2>
                <p class="section-description">
                    Nuestros valores son el pilar fundamental de nuestro trabajo diario y nos guían para ofrecer el mejor servicio a nuestros clientes.
                </p>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="value-title">Pasión</h3>
                    <p class="value-description">
                        Amamos lo que hacemos y eso se refleja en cada proyecto que emprendemos.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="value-title">Calidad</h3>
                    <p class="value-description">
                        Utilizamos los mejores materiales y técnicas para resultados duraderos.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="value-title">Compromiso</h3>
                    <p class="value-description">
                        Cumplimos con nuestros plazos y presupuestos acordados.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="value-title">Sostenibilidad</h3>
                    <p class="value-description">
                        Trabajamos respetando el medio ambiente y promoviendo prácticas sostenibles.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="section projects-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Nuestros Proyectos</span>
                <h2 class="section-title">Trabajos que nos enorgullecen</h2>
                <p class="section-description">
                    Descubre algunos de los proyectos que hemos realizado para nuestros clientes en Valencia y alrededores.
                </p>
            </div>
            
            <div class="projects-grid">
                <div class="project-card">
                    <img src="images/project-1.jpg" alt="Jardín moderno con fuente" class="project-image">
                    <div class="project-overlay">
                        <span class="project-category">Diseño de Jardines</span>
                        <h3 class="project-title">Villa en La Eliana</h3>
                    </div>
                </div>
                
                <div class="project-card">
                    <img src="images/project-2.jpg" alt="Jardín vertical interior" class="project-image">
                    <div class="project-overlay">
                        <span class="project-category">Jardín Vertical</span>
                        <h3 class="project-title">Oficinas Centro de Valencia</h3>
                    </div>
                </div>
                
                <div class="project-card">
                    <img src="images/project-3.jpg" alt="Jardín tropical con piscina" class="project-image">
                    <div class="project-overlay">
                        <span class="project-category">Paisajismo</span>
                        <h3 class="project-title">Resort en Alboraya</h3>
                    </div>
                </div>
                
                <div class="project-card">
                    <img src="images/project-4.jpg" alt="Terraza en azotea" class="project-image">
                    <div class="project-overlay">
                        <span class="project-category">Terraza Verde</span>
                        <h3 class="project-title">Ático en Ciudad de las Artes</h3>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: var(--space-12);">
                <a href="#" class="btn btn-primary btn-lg">
                    <i class="fas fa-images"></i>
                    Ver todos los proyectos
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Testimonios</span>
                <h2 class="section-title">Lo que dicen nuestros clientes</h2>
                <p class="section-description">
                    La satisfacción de nuestros clientes es nuestro mejor aval. Esto es lo que opinan de nuestros servicios.
                </p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p class="testimonial-text">
                        "Excelente trabajo. Transformaron completamente nuestro jardín, superando todas nuestras expectativas. El equipo es muy profesional y atento. ¡Totalmente recomendables!"
                    </p>
                    <div class="testimonial-author">
                        <img src="images/testimonial-1.jpg" alt="María García" class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h4>María García</h4>
                            <p>Valencia Capital</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p class="testimonial-text">
                        "Llevamos 3 años con su servicio de mantenimiento y nuestro jardín nunca ha estado mejor. Puntuales, eficientes y muy conocedores de su trabajo."
                    </p>
                    <div class="testimonial-author">
                        <img src="images/testimonial-2.jpg" alt="Carlos Martínez" class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h4>Carlos Martínez</h4>
                            <p>Paterna</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p class="testimonial-text">
                        "Diseñaron e instalaron un jardín vertical en nuestra oficina que ha cambiado completamente el ambiente de trabajo. Creativos, profesionales y con gran atención al detalle."
                    </p>
                    <div class="testimonial-author">
                        <img src="images/testimonial-3.jpg" alt="Laura Sánchez" class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h4>Laura Sánchez</h4>
                            <p>Directora, TechValencia</p>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="contacto">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">¿Listo para transformar tu jardín?</h2>
                <p class="cta-description">
                    Solicita un presupuesto gratuito y sin compromiso. Nuestro equipo de expertos estudiará tu proyecto y te ofrecerá la mejor solución adaptada a tus necesidades y presupuesto.
                </p>
                <div class="cta-buttons">
                    <a href="tel:+34960123456" class="btn btn-white btn-lg">
                        <i class="fas fa-phone"></i>
                        Llamar Ahora
                    </a>
                    <a href="mailto:info@jardineriavalencia.es" class="btn btn-primary btn-lg">
                        <i class="fas fa-envelope"></i>
                        Enviar Email
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include 'components/footer.php'; ?>
