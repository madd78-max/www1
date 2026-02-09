<?php
$page_title = 'Proyectos';
$page_description = 'Descubre nuestros proyectos de jardinería y paisajismo en Valencia. Diseño de jardines, jardines verticales, mantenimiento y más trabajos realizados.';
$current_page = 'proyectos';
include 'components/header.php';
?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title">Nuestros Proyectos</h1>
                <nav class="page-breadcrumb">
                    <a href="index.php">Inicio</a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Proyectos</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Projects Gallery Section -->
    <section class="section" style="background-color: var(--color-gray-100);">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Galería de Trabajos</span>
                <h2 class="section-title">Proyectos que nos enorgullecen</h2>
                <p class="section-description">
                    Cada proyecto es único y refleja nuestra pasión por crear espacios verdes extraordinarios. Descubre algunos de nuestros trabajos más destacados.
                </p>
            </div>

            <!-- Filter Buttons -->
            <div class="projects-filter">
                <button class="filter-btn active" data-filter="all">
                    <i class="fas fa-th"></i> Todos
                </button>
                <button class="filter-btn" data-filter="diseno">
                    <i class="fas fa-pencil-ruler"></i> Diseño
                </button>
                <button class="filter-btn" data-filter="mantenimiento">
                    <i class="fas fa-leaf"></i> Mantenimiento
                </button>
                <button class="filter-btn" data-filter="vertical">
                    <i class="fas fa-th-large"></i> Verticales
                </button>
                <button class="filter-btn" data-filter="piscina">
                    <i class="fas fa-swimming-pool"></i> Piscinas
                </button>
                <button class="filter-btn" data-filter="terraza">
                    <i class="fas fa-building"></i> Terrazas
                </button>
            </div>

            <!-- Projects Grid -->
            <div class="projects-gallery">
                <!-- Project 1 - Diseño -->
                <div class="project-item" data-category="diseno">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-1.jpg" alt="Villa en La Eliana" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Diseño de Jardines</span>
                                <h3 class="project-title">Villa en La Eliana</h3>
                                <p class="project-description">
                                    Diseño e instalación completa de jardín para villa privada. Incluye césped natural, sistema de riego automático, iluminación LED y fuente decorativa.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2023</span>
                                    <span><i class="fas fa-map-marker-alt"></i> La Eliana</span>
                                    <span><i class="fas fa-expand"></i> 500 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 2 - Vertical -->
                <div class="project-item" data-category="vertical">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-2.jpg" alt="Oficinas Centro Valencia" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Jardín Vertical</span>
                                <h3 class="project-title">Oficinas Centro de Valencia</h3>
                                <p class="project-description">
                                    Instalación de jardín vertical interior de 8 metros de largo con sistema de riego automatizado y más de 200 plantas.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2023</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Valencia</span>
                                    <span><i class="fas fa-expand"></i> 24 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 3 - Piscina -->
                <div class="project-item" data-category="piscina">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-3.jpg" alt="Resort Alboraya" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Paisajismo</span>
                                <h3 class="project-title">Resort en Alboraya</h3>
                                <p class="project-description">
                                    Diseño paisajístico completo para resort de lujo. Jardín tropical con palmeras, plantas exóticas y zona de piscina integrada.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2022</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Alboraya</span>
                                    <span><i class="fas fa-expand"></i> 2,000 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 4 - Terraza -->
                <div class="project-item" data-category="terraza">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-4.jpg" alt="Ático Ciudad Artes" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Terraza Verde</span>
                                <h3 class="project-title">Ático en Ciudad de las Artes</h3>
                                <p class="project-description">
                                    Transformación de azotea en oasis urbano. Césped artificial, olivos en macetas, mobiliario de exterior y sistema de iluminación.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2023</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Valencia</span>
                                    <span><i class="fas fa-expand"></i> 80 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 5 - Diseño -->
                <div class="project-item" data-category="diseno">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-5.jpg" alt="Jardín Zen" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Diseño de Jardines</span>
                                <h3 class="project-title">Jardín Zen Privado</h3>
                                <p class="project-description">
                                    Creación de jardín japonés con estanque de peces koi, bonsáis, bambú y piedras decorativas. Espacio de meditación y relax.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2022</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Godella</span>
                                    <span><i class="fas fa-expand"></i> 150 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 6 - Mantenimiento -->
                <div class="project-item" data-category="mantenimiento">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-6.jpg" alt="Finca Mediterránea" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Mantenimiento</span>
                                <h3 class="project-title">Finca Mediterránea</h3>
                                <p class="project-description">
                                    Mantenimiento integral de finca con olivos, lavanda y plantas aromáticas. Poda, riego y cuidado continuo durante todo el año.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2021-2024</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Liria</span>
                                    <span><i class="fas fa-expand"></i> 3,000 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 7 - Diseño -->
                <div class="project-item" data-category="diseno">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-7.jpg" alt="Jardín Infantil" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Diseño de Jardines</span>
                                <h3 class="project-title">Jardín Infantil Familiar</h3>
                                <p class="project-description">
                                    Diseño de jardín seguro para niños con zona de juegos, césped resistente, flores no tóxicas y valla de madera natural.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2023</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Burjassot</span>
                                    <span><i class="fas fa-expand"></i> 200 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 8 - Diseño -->
                <div class="project-item" data-category="diseno">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-8.jpg" alt="Jardín Contemporáneo" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Diseño de Jardines</span>
                                <h3 class="project-title">Jardín Contemporáneo</h3>
                                <p class="project-description">
                                    Jardín moderno con líneas geométricas, setos perfectamente podados, fuente minimalista e iluminación LED integrada.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2022</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Paterna</span>
                                    <span><i class="fas fa-expand"></i> 300 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 9 - Terraza -->
                <div class="project-item" data-category="terraza">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-9.jpg" alt="Huerto Urbano" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Huerto Urbano</span>
                                <h3 class="project-title">Huerto en Terraza</h3>
                                <p class="project-description">
                                    Creación de huerto urbano en terraza con cajones de madera, sistema de riego por goteo y variedad de hortalizas y hierbas.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2023</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Valencia</span>
                                    <span><i class="fas fa-expand"></i> 40 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project 10 - Mantenimiento -->
                <div class="project-item" data-category="mantenimiento">
                    <div class="project-card-large">
                        <div class="project-image-wrapper">
                            <img src="images/project-10.jpg" alt="Jardín Xeriscape" class="project-image">
                            <div class="project-overlay-large">
                                <span class="project-category">Diseño Sostenible</span>
                                <h3 class="project-title">Jardín de Bajo Mantenimiento</h3>
                                <p class="project-description">
                                    Diseño xeriscape con plantas suculentas, cactus, grava decorativa y rocas. Ideal para climas secos y bajo consumo de agua.
                                </p>
                                <div class="project-meta">
                                    <span><i class="fas fa-calendar"></i> 2022</span>
                                    <span><i class="fas fa-map-marker-alt"></i> Torrente</span>
                                    <span><i class="fas fa-expand"></i> 120 m²</span>
                                </div>
                                <a href="#" class="btn btn-white">
                                    <i class="fas fa-eye"></i> Ver proyecto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div style="text-align: center; margin-top: var(--space-12);">
                <button class="btn btn-primary btn-lg" id="loadMoreBtn">
                    <i class="fas fa-plus"></i>
                    Cargar más proyectos
                </button>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Nuestro Proceso</span>
                <h2 class="section-title">¿Cómo trabajamos?</h2>
                <p class="section-description">
                    Desde la primera visita hasta la entrega final, te acompañamos en cada paso del proceso.
                </p>
            </div>

            <div class="process-grid">
                <div class="process-card">
                    <div class="process-number">01</div>
                    <div class="process-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="process-title">Consulta Inicial</h3>
                    <p class="process-description">
                        Nos reunimos contigo para conocer tus necesidades, gustos y presupuesto. Analizamos el espacio y sus características.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">02</div>
                    <div class="process-icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3 class="process-title">Diseño</h3>
                    <p class="process-description">
                        Creamos un diseño personalizado con planos, renders y selección de plantas y materiales para tu aprobación.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">03</div>
                    <div class="process-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3 class="process-title">Presupuesto</h3>
                    <p class="process-description">
                        Te presentamos un presupuesto detallado y transparente, sin sorpresas ni costes ocultos.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">04</div>
                    <div class="process-icon">
                        <i class="fas fa-hammer"></i>
                    </div>
                    <h3 class="process-title">Ejecución</h3>
                    <p class="process-description">
                        Nuestro equipo de profesionales ejecuta el proyecto con la máxima calidad y respetando los plazos acordados.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">05</div>
                    <div class="process-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="process-title">Entrega</h3>
                    <p class="process-description">
                        Entregamos tu jardín terminado con todas las garantías y te explicamos el mantenimiento necesario.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="contacto">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">¿Tienes un proyecto en mente?</h2>
                <p class="cta-description">
                    Cuéntanos tu idea y te ayudaremos a hacerla realidad. Solicita un presupuesto gratuito y sin compromiso.
                </p>
                <div class="cta-buttons">
                    <a href="tel:+34960123456" class="btn btn-white btn-lg">
                        <i class="fas fa-phone"></i>
                        Llamar Ahora
                    </a>
                    <a href="mailto:info@jardineriavalencia.es" class="btn btn-primary btn-lg">
                        <i class="fas fa-envelope"></i>
                        Solicitar Presupuesto
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include 'components/footer.php'; ?>
