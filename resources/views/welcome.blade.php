@extends('layouts.app')

@section('title', 'CINETAKA - La Nouvelle Ère du Cinéma Africain')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <img src="/img/hero.jpg" alt="Salle de cinéma moderne">
        </div>
        <div class="hero-main">
            <br><br><br><br><br><br>
            <h4 class="hero-title animate-fade-in-up">
                <span class="accent">LA NOUVELLE ÈRE.</span><br>
                DU CINÉMA<br>
                AFRICAIN.
            </h4>
        </div>

        <div class="hero-bottom">
            <div class="hero-thumbnails">
                <div class="thumbnail">
                    <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg"
                        alt="Auditorium" loading="lazy">
                </div>
                <div class="thumbnail">
                    <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg"
                        alt="Famille au cinéma" loading="lazy">
                </div>
                <div class="thumbnail">
                    <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg"
                        alt="Auditorium" loading="lazy">
                </div>
                <div class="thumbnail">
                    <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg"
                        alt="Famille au cinéma">
                </div>
            </div>


            <div class="hero-right">
                <p class="hero-tagline">
                    Expertise, Innovation et Savoir-faire au coeur de chaque projet cinéma.
                </p>
                <a href="/contact" class="hero-cta">
                    Donnez vie à vos projets
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar">
        <div class="stat-item">
            <div class="stat-number">+20</div>
            <div class="stat-label">Salles Installées</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">12</div>
            <div class="stat-label">Pays Couverts</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">+8</div>
            <div class="stat-label">Ans d'Expérience</div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="about-intro">
            <div class="section-label">Notre Identité</div>
            <h2 class="about-title">
                CINETAKA est un acteur pionnier du cinéma en Afrique, offrant un savoir-faire complet.
            </h2>
            <p class="about-text">
                Une équipe panafricaine spécialisée dans l'exploitation et la gestion de salles de cinéma modernes.
                Du home cinéma aux salles grand public, nous accompagnons chaque projet avec excellence.
            </p>
            <a href="/a-propos" class="explore-btn">
                En savoir plus
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                </svg>
            </a>
        </div>
        <div class="about-visual">
            <div class="about-image">
                <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg"
                    alt="Auditorium de cinéma" loading="lazy">
            </div>
            <div class="about-text-block">
                <p>CINETAKA possède une expérience avérée avec la mise en place et l'exploitation de plus de 20 salles dans
                    12 pays en Afrique. Une équipe d'experts cumulant plus de 8 ans d'expérience.</p>
                <a href="/realisations" class="explore-btn">
                    Nos réalisations
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="about-image large">
                <img src="/img/happy-girls-enjoying-watching-the-movie-2026-01-08-22-22-33-utc.jpg"
                    alt="Spectateurs heureux">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-label-alt">Nos Services</div>
                <h2 class="section-title">VERS UN AVENIR<br>CINÉMATOGRAPHIQUE</h2>
                <p class="section-subtitle">
                    CINETAKA s'engage à créer un avenir meilleur pour le cinéma en Afrique à travers des solutions
                    innovantes et durables.
                </p>
            </div>
            <a href="/services" class="view-all-btn">
                Voir tous les services
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="services-grid">
            <div class="service-card-large" data-service="conception">
                <div class="card-bg">
                    <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg" alt="">
                </div>
                <div class="service-card-label">Études & Conception</div>
                <div class="service-card-bottom">
                    <div class="service-card-title">
                        CONCEPTION<br>
                        <span>Architecture & Acoustique</span>
                    </div>
                    <a href="/services#conception" class="service-card-btn">
                        Découvrir
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="service-card-large active" data-service="equipements">
                <div class="card-bg">
                    <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg" alt="">
                </div>
                <div class="service-card-label">Fourniture & Installation</div>
                <div class="service-card-bottom">
                    <div class="service-card-title">
                        ÉQUIPEMENTS<br>
                        <span>Projecteurs DCI & Son</span>
                    </div>
                    <a href="/services#equipements" class="service-card-btn">
                        Découvrir
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="service-card-large" data-service="solutions">
                <div class="card-bg">
                    <img src="/img/happy-girls-enjoying-watching-the-movie-2026-01-08-22-22-33-utc.jpg" alt="">
                </div>
                <div class="service-card-label">Logiciels & Licences</div>
                <div class="service-card-bottom">
                    <div class="service-card-title">
                        SOLUTIONS<br>
                        <span>TMS & Billetterie</span>
                    </div>
                    <a href="/services#logiciels" class="service-card-btn">
                        Découvrir
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="service-card-large" data-service="assistance">
                <div class="card-bg">
                    <img src="/img/hero.jpg" alt="">
                </div>
                <div class="service-card-label">Maintenance & Support</div>
                <div class="service-card-bottom">
                    <div class="service-card-title">
                        ASSISTANCE<br>
                        <span>Support 24/7</span>
                    </div>
                    <a href="/services#maintenance" class="service-card-btn">
                        Découvrir
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="service-card-large" data-service="expertise">
                <div class="card-bg">
                    <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg" alt="">
                </div>
                <div class="service-card-label">Formation</div>
                <div class="service-card-bottom">
                    <div class="service-card-title">
                        EXPERTISE<br>
                        <span>Équipes Locales</span>
                    </div>
                    <a href="/services#formation" class="service-card-btn">
                        Découvrir
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="service-card-large" data-service="management">
                <div class="card-bg">
                    <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg" alt="">
                </div>
                <div class="service-card-label">Exploitation & Gestion</div>
                <div class="service-card-bottom">
                    <div class="service-card-title">
                        MANAGEMENT<br>
                        <span>Clé en Main</span>
                    </div>
                    <a href="/services#exploitation" class="service-card-btn">
                        Découvrir
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="values-header">
            <div class="values-label">Nos Valeurs</div>
            <h2 class="values-title">CE QUI NOUS DÉFINIT</h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" />
                    </svg>
                </div>
                <h3 class="value-title">Accessibilité</h3>
                <p class="value-text">Démocratiser l'accès au cinéma en Afrique pour tous les publics.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                    </svg>
                </div>
                <h3 class="value-title">Innovation</h3>
                <p class="value-text">Utiliser les meilleures technologies pour l'expérience spectateur.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <path
                            d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z" />
                    </svg>
                </div>
                <h3 class="value-title">Panafricanisme</h3>
                <p class="value-text">Renforcer les synergies culturelles et économiques entre les pays du continent.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                </div>
                <h3 class="value-title">Durabilité</h3>
                <p class="value-text">Privilégier des solutions durables avec une vision à long terme.</p>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="team-header">
            <div class="section-label">Notre Équipe</div>
            <h2 class="section-title">UNE ÉQUIPE <span class="accent">PANAFRICAINE</span></h2>
        </div>
        <div class="team-grid">
            <!--<div class="team-card">
                    <div class="team-photo">
                        <svg viewBox="0 0 24 24" fill="#ccc">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <h4 class="team-name">Hicheotan</h4>
                    <p class="team-role">Directeur Général</p>
                </div>-->
            <div class="team-card">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Graziella</h4>
                <p class="team-role">Cheffe Projet Production</p>
            </div>
            <div class="team-card">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Christopher</h4>
                <p class="team-role">Expert Programmation</p>
            </div>
            <div class="team-card">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Awa</h4>
                <p class="team-role">Cheffe Projet Technique</p>
            </div>
            <div class="team-card">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Aristide</h4>
                <p class="team-role">Communication & Marketing</p>
            </div>
            <div class="team-card">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Djimey</h4>
                <p class="team-role">Designer Architectural</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div>
            <h2 class="contact-title">
                PRÊT À REJOINDRE LA <span>NOUVELLE ÈRE</span> DU CINÉMA AFRICAIN?
            </h2>
        </div>
        <div class="contact-form-wrapper">
            <div>
                <p class="contact-text">
                    Que vous soyez investisseur, partenaire ou porteur de projet, contactez-nous pour découvrir
                    comment CINETAKA peut vous accompagner dans la création ou la gestion de votre salle de cinéma.
                </p>
                <a href="/contact" class="contact-btn">
                    Contactez-nous
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="contact-links">
                <div class="contact-link-group">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="/services#conception">Études & Conception</a></li>
                        <li><a href="/services#equipements">Installation</a></li>
                        <li><a href="/services#formation">Formation</a></li>
                        <li><a href="/services#maintenance">Maintenance</a></li>
                    </ul>
                </div>
                <div class="contact-link-group">
                    <h4>Entreprise</h4>
                    <ul>
                        <li><a href="/a-propos">À Propos</a></li>
                        <li><a href="/realisations">Réalisations</a></li>
                        <li><a href="/a-propos#equipe">Équipe</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection