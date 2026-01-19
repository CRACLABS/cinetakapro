@extends('layouts.app')

@section('title', 'Nos Réalisations - CINETAKA')
@section('description', 'Découvrez nos réalisations : plus de 20 salles de cinéma installées dans 12 pays africains.')

@section('content')
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="page-hero-bg">
            <img src="/img/happy-girls-enjoying-watching-the-movie-2026-01-08-22-22-33-utc.jpg" alt="Spectateurs">
        </div>
        <div class="page-hero-content">
            <h1 class="page-hero-title animate-fade-in-up">NOS <span class="accent">RÉALISATIONS</span></h1>
            <p class="page-hero-text animate-fade-in-up delay-2">Plus de 20 salles installées dans 12 pays africains.</p>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar">
        <div class="stat-item">
            <div class="stat-number">+20</div>
            <div class="stat-label">Salles</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">12</div>
            <div class="stat-label">Pays</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">+8</div>
            <div class="stat-label">Ans</div>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="portfolio-section">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-label-alt">Portfolio</div>
                <h2 class="section-title">NOS PROJETS <span class="accent">PHARES</span></h2>
            </div>
        </div>

        <div class="portfolio-grid">
            <div class="portfolio-card">
                <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg" alt="Sénégal">
                <div class="portfolio-overlay">
                    <div class="portfolio-country">Sénégal</div>
                    <h3 class="portfolio-title">Ciné Dakar</h3>
                </div>
            </div>
            <div class="portfolio-card">
                <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg"
                    alt="Côte d'Ivoire">
                <div class="portfolio-overlay">
                    <div class="portfolio-country">Côte d'Ivoire</div>
                    <h3 class="portfolio-title">Abidjan Multiplex</h3>
                </div>
            </div>
            <div class="portfolio-card">
                <img src="/img/happy-girls-enjoying-watching-the-movie-2026-01-08-22-22-33-utc.jpg" alt="Cameroun">
                <div class="portfolio-overlay">
                    <div class="portfolio-country">Cameroun</div>
                    <h3 class="portfolio-title">Douala CinéCity</h3>
                </div>
            </div>
            <div class="portfolio-card">
                <img src="/img/hero.jpg" alt="Gabon">
                <div class="portfolio-overlay">
                    <div class="portfolio-country">Gabon</div>
                    <h3 class="portfolio-title">Libreville Cinéma</h3>
                </div>
            </div>
            <div class="portfolio-card">
                <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg" alt="Congo">
                <div class="portfolio-overlay">
                    <div class="portfolio-country">Congo</div>
                    <h3 class="portfolio-title">Brazza Films</h3>
                </div>
            </div>
            <div class="portfolio-card">
                <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg" alt="Bénin">
                <div class="portfolio-overlay">
                    <div class="portfolio-country">Bénin</div>
                    <h3 class="portfolio-title">Cotonou Palace</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="contact-section">
        <div>
            <h2 class="contact-title">VOUS AVEZ UN <span>PROJET</span>?</h2>
        </div>
        <div>
            <p class="contact-text">Rejoignez les nombreux partenaires qui nous font confiance.</p>
            <a href="/contact" class="contact-btn">Nous contacter <svg width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                </svg></a>
        </div>
    </section>
@endsection