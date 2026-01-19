@extends('layouts.app')

@section('title', 'Nos Services - CINETAKA')
@section('description', 'Découvrez nos services clé en main : études, conception, installation, maintenance, formation et exploitation de salles de cinéma en Afrique.')

@section('content')
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="page-hero-bg">
            <img src="/img/hero.jpg" alt="Salle de cinéma">
        </div>
        <div class="page-hero-content">
            <h1 class="page-hero-title animate-fade-in-up">
                NOS <span class="accent">SERVICES</span>
            </h1>
            <p class="page-hero-text animate-fade-in-up delay-2">
                Un accompagnement "clé en main", allant du home cinéma aux salles grand public.
            </p>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="services-section" style="background: white;">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-label-alt">De la conception à l'exploitation</div>
                <h2 class="section-title">EXPERTISE<br>COMPLÈTE</h2>
                <p class="section-subtitle">
                    CINETAKA propose un accompagnement complet pour tous vos projets cinématographiques,
                    de la conception initiale à l'exploitation quotidienne.
                </p>
            </div>
        </div>
    </section>

    <!-- Service 1: Études & Conception -->
    <section class="portfolio-section" id="conception" style="background: var(--color-light-gray);">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <div class="section-label">01</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem);">ÉTUDES &<br>CONCEPTION</h2>
                <p class="about-text">
                    Nous concevons votre salle de cinéma en tenant compte de toutes les contraintes techniques,
                    acoustiques et réglementaires.
                </p>
                <ul class="service-detail-list">
                    <li>Conception et rénovation architecturale</li>
                    <li>Études acoustiques et traitement sonore</li>
                    <li>Plans d'aménagement et sécurité incendie</li>
                    <li>Dimensionnement technique (projection, clim, électricité)</li>
                    <li>Choix des équipements adaptés à votre budget</li>
                </ul>
                <a href="/contact" class="btn-primary">
                    Demander un devis
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="about-image" style="aspect-ratio: 4/3;">
                <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg"
                    alt="Conception de salle">
            </div>
        </div>
    </section>

    <!-- Service 2: Fourniture & Installation -->
    <section class="portfolio-section" id="equipements">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="about-image" style="aspect-ratio: 4/3;">
                <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg"
                    alt="Équipements cinéma">
            </div>
            <div>
                <div class="section-label">02</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem);">FOURNITURE &<br>INSTALLATION</h2>
                <p class="about-text">
                    Nous fournissons et installons tous les équipements nécessaires au fonctionnement de votre salle,
                    en partenariat avec les leaders mondiaux de la technologie cinématographique.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                    <div>
                        <h4
                            style="font-size: 0.9rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-accent); text-transform: uppercase;">
                            Image & Son</h4>
                        <ul class="service-detail-list" style="margin-bottom: 0;">
                            <li>Projecteurs numériques DCI</li>
                            <li>Serveurs de contenu</li>
                            <li>Processeurs sonores</li>
                            <li>Enceintes professionnelles</li>
                        </ul>
                    </div>
                    <div>
                        <h4
                            style="font-size: 0.9rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-accent); text-transform: uppercase;">
                            Confort & Infrastructure</h4>
                        <ul class="service-detail-list" style="margin-bottom: 0;">
                            <li>Fauteuils cinéma</li>
                            <li>Gradins et accessoires</li>
                            <li>Climatisation</li>
                            <li>Affichage digital</li>
                        </ul>
                    </div>
                </div>
                <a href="/contact" class="btn-primary">
                    Demander un devis
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Service 3: Logiciels & Licences -->
    <section class="portfolio-section" id="logiciels" style="background: var(--color-light-gray);">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <div class="section-label">03</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem);">LOGICIELS &<br>LICENCES</h2>
                <p class="about-text">
                    Des solutions logicielles complètes pour la gestion de votre salle et la distribution de contenu.
                </p>
                <ul class="service-detail-list">
                    <li>TMS (Theater Management System) pour la centralisation des contenus</li>
                    <li>Billetterie (POS) et vente en ligne</li>
                    <li>Contrôle d'accès automatisé</li>
                    <li>Gestion des droits DRM/KDM</li>
                    <li>Licences d'exploitation</li>
                </ul>
                <a href="/contact" class="btn-primary">
                    En savoir plus
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="about-image" style="aspect-ratio: 4/3;">
                <img src="/img/happy-girls-enjoying-watching-the-movie-2026-01-08-22-22-33-utc.jpg"
                    alt="Solutions logicielles">
            </div>
        </div>
    </section>

    <!-- Service 4: Maintenance & Support -->
    <section class="portfolio-section" id="maintenance">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="about-image" style="aspect-ratio: 4/3;">
                <img src="/img/hero.jpg" alt="Support technique">
            </div>
            <div>
                <div class="section-label">04</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem);">MAINTENANCE &<br>SUPPORT</h2>
                <p class="about-text">
                    Une assistance technique complète pour garantir le fonctionnement optimal de vos équipements.
                </p>
                <ul class="service-detail-list">
                    <li>Maintenance préventive (visites périodiques, calibrage)</li>
                    <li>Maintenance corrective (intervention en cas de panne)</li>
                    <li>Support à distance 24/7</li>
                    <li>Monitoring en temps réel</li>
                    <li>Fourniture de pièces de rechange (lampes, cartes électroniques)</li>
                </ul>
                <a href="/contact" class="btn-primary">
                    Demander un devis
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Service 5: Formation -->
    <section class="portfolio-section" id="formation" style="background: var(--color-light-gray);">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <div class="section-label">05</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem);">FORMATION &<br>ASSISTANCE</h2>
                <p class="about-text">
                    Former des équipes locales qualifiées pour assurer l'autonomie et la durabilité de vos opérations.
                </p>
                <div style="display: grid; grid-template-columns: 1fr; gap: 1rem; margin-bottom: 2rem;">
                    <div class="service-detail-card" style="padding: 1.5rem;">
                        <h4 style="font-weight: 600; margin-bottom: 0.5rem;">Formation Technique</h4>
                        <p style="font-size: 0.85rem; color: #666; margin: 0;">Projectionnistes, maintenance des équipements
                        </p>
                    </div>
                    <div class="service-detail-card" style="padding: 1.5rem;">
                        <h4 style="font-weight: 600; margin-bottom: 0.5rem;">Formation Commerciale</h4>
                        <p style="font-size: 0.85rem; color: #666; margin: 0;">Gestion de billetterie, CRM client</p>
                    </div>
                    <div class="service-detail-card" style="padding: 1.5rem;">
                        <h4 style="font-weight: 600; margin-bottom: 0.5rem;">Formation Managériale</h4>
                        <p style="font-size: 0.85rem; color: #666; margin: 0;">Gestion de salle, planification</p>
                    </div>
                </div>
                <a href="/contact" class="btn-primary">
                    Organiser une formation
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="about-image" style="aspect-ratio: 4/3;">
                <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg"
                    alt="Formation">
            </div>
        </div>
    </section>

    <!-- Service 6: Exploitation & Gestion -->
    <section class="portfolio-section" id="exploitation">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="about-image" style="aspect-ratio: 4/3;">
                <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg"
                    alt="Gestion de salle">
            </div>
            <div>
                <div class="section-label">06</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem);">EXPLOITATION &<br>GESTION</h2>
                <p class="about-text">
                    Une gestion complète de votre salle de cinéma au quotidien, de la programmation au reporting financier.
                </p>
                <ul class="service-detail-list">
                    <li>Programmation et négociation avec les distributeurs</li>
                    <li>Marketing et campagnes publicitaires</li>
                    <li>Gestion des réseaux sociaux et événements</li>
                    <li>Recrutement et encadrement du personnel</li>
                    <li>Suivi financier via tableaux de bord et KPI</li>
                </ul>
                <a href="/contact" class="btn-primary">
                    Discutons de votre projet
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Services Complémentaires -->
    <section class="values-section">
        <div class="values-header">
            <div class="values-label">Services Complémentaires</div>
            <h2 class="values-title">ALLER PLUS LOIN</h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3" />
                    </svg>
                </div>
                <h3 class="value-title">Food & Beverage</h3>
                <p class="value-text">Gestion complète de snack/bar pour optimiser vos revenus annexes.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <h3 class="value-title">Événementiel</h3>
                <p class="value-text">Avant-premières, privatisations et événements spéciaux.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2" />
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" />
                    </svg>
                </div>
                <h3 class="value-title">Partenariats</h3>
                <p class="value-text">Sponsoring, placement de produits et collaborations stratégiques.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg>
                </div>
                <h3 class="value-title">Régie Publicitaire</h3>
                <p class="value-text">Monétisez votre écran avant les séances avec notre régie publicitaire.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="contact-section">
        <div>
            <h2 class="contact-title">
                PRÊT À <span>DÉMARRER</span> VOTRE PROJET?
            </h2>
        </div>
        <div>
            <p class="contact-text">
                Contactez notre équipe pour discuter de vos besoins et obtenir un devis personnalisé
                adapté à votre projet et votre budget.
            </p>
            <a href="/contact" class="contact-btn">
                Demander un devis gratuit
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection

@push('head')
    <style>
        @media (max-width: 768px) {
            .portfolio-section>div {
                grid-template-columns: 1fr !important;
            }

            .portfolio-section>div>.about-image {
                order: -1;
            }
        }
    </style>
@endpush