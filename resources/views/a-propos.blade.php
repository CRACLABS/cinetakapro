@extends('layouts.app')

@section('title', 'À Propos - CINETAKA')
@section('description', 'Découvrez CINETAKA, acteur pionnier du cinéma en Afrique. Notre vision, mission, valeurs et équipe panafricaine.')

@section('content')
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="page-hero-bg">
            <img src="/img/auditorium-of-an-empty-movie-theatre-and-stage-2026-01-08-06-38-14-utc.jpg"
                alt="Auditorium de cinéma">
        </div>
        <div class="page-hero-content">
            <h1 class="page-hero-title animate-fade-in-up">
                <span class="accent">QUI</span> SOMMES-NOUS
            </h1>
            <p class="page-hero-text animate-fade-in-up delay-2">
                Une équipe panafricaine spécialisée dans l'exploitation et la gestion de salles de cinéma modernes,
                aux standards internationaux.
            </p>
        </div>
    </section>

    <!-- Identity Section -->
    <section class="about-section">
        <div class="about-intro">
            <div class="section-label">Notre Identité</div>
            <h2 class="about-title">
                CINETAKA est un acteur pionnier du cinéma en Afrique
            </h2>
            <p class="about-text">
                CINETAKA est une équipe panafricaine spécialisée dans l'exploitation et la gestion de salles de cinéma
                modernes.
                L'entreprise se positionne comme un acteur pionnier du cinéma en Afrique.
            </p>
            <p class="about-text">
                <strong>Notre vocation :</strong> Faire rayonner le cinéma en Afrique en créant des expériences culturelles
                et de divertissement
                adaptées aux réalités locales, tout en respectant les standards internationaux.
            </p>
            <p class="about-text">
                <strong>Notre force :</strong> Une équipe d'experts cumulant plus de 8 ans d'expérience et des partenariats
                avec les leaders
                mondiaux de la technologie cinématographique.
            </p>
        </div>
        <div class="about-visual">
            <div class="about-image">
                <img src="/img/happy-black-man-and-his-family-watching-3d-movie-a-2026-01-06-10-26-09-utc.jpg"
                    alt="Famille au cinéma">
            </div>
            <div class="about-text-block">
                <p>CINETAKA possède une expérience avérée avec la mise en place et l'exploitation de plus de 20 salles dans
                    12 pays en Afrique.</p>
                <a href="/realisations" class="explore-btn">
                    Voir nos réalisations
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

    <!-- Vision & Mission -->
    <section class="services-section">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-label-alt">Vision & Mission</div>
                <h2 class="section-title">NOTRE AMBITION<br>POUR L'AFRIQUE</h2>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
            <div class="service-detail-card">
                <div class="service-detail-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4M12 8h.01" />
                    </svg>
                </div>
                <h3 class="service-detail-title">Notre Vision</h3>
                <p class="service-detail-text">
                    Devenir le réseau de référence du cinéma africain, accessible et proche des communautés,
                    tout en contribuant activement à l'essor de l'industrie audiovisuelle sur le continent.
                </p>
            </div>

            <div class="service-detail-card">
                <div class="service-detail-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
                <h3 class="service-detail-title">Notre Mission</h3>
                <ul class="service-detail-list">
                    <li>Offrir une expérience cinématographique de qualité, moderne et immersive</li>
                    <li>Développer des salles innovantes équipées en projection et sonorisation haut de gamme</li>
                    <li>Accompagner la structuration de la filière en formant des équipes locales qualifiées</li>
                    <li>Valoriser les productions africaines et internationales pour favoriser la diversité culturelle</li>
                </ul>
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
    <section class="team-section" id="equipe">
        <div class="team-header">
            <div class="section-label">Notre Équipe</div>
            <h2 class="section-title">UNE ÉQUIPE <span class="accent">PANAFRICAINE</span></h2>
            <p class="section-subtitle" style="max-width: 600px; margin-top: 1rem;">
                CINETAKA s'appuie sur une équipe panafricaine maîtrisant les spécificités techniques et culturelles du
                marché.
            </p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            <!--<div class="team-card-large">
                    <div class="team-photo">
                        <svg viewBox="0 0 24 24" fill="#ccc">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <h4 class="team-name">Hicheotan</h4>
                    <p class="team-role">Directeur Général</p>
                    <p class="team-desc">Spécialiste en montage de salle et management de la supply chain.</p>
                </div>-->
            <div class="team-card-large">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Graziella</h4>
                <p class="team-role">Cheffe Projet Production</p>
                <p class="team-desc">Expert en production audiovisuelle et coordination de projets.</p>
            </div>
            <div class="team-card-large">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Christopher</h4>
                <p class="team-role">Expert Programmation</p>
                <p class="team-desc">Spécialiste en programmation cinéma et négociation distributeurs.</p>
            </div>
            <div class="team-card-large">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Awa</h4>
                <p class="team-role">Cheffe Projet Technique</p>
                <p class="team-desc">Expert en installation et configuration des équipements cinématographiques.</p>
            </div>
            <div class="team-card-large">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Aristide</h4>
                <p class="team-role">Communication & Marketing</p>
                <p class="team-desc">Spécialiste en communication digitale et stratégie marketing.</p>
            </div>
            <div class="team-card-large">
                <div class="team-photo">
                    <svg viewBox="0 0 24 24" fill="#ccc">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <h4 class="team-name">Djimey</h4>
                <p class="team-role">Designer Architectural</p>
                <p class="team-desc">Expert en conception architecturale et aménagement de salles.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="contact-section">
        <div>
            <h2 class="contact-title">
                REJOIGNEZ LA <span>NOUVELLE ÈRE</span> DU CINÉMA AFRICAIN
            </h2>
        </div>
        <div>
            <p class="contact-text">
                Avec une approche économique flexible adaptée aux réalités régionales et un engagement fort envers la
                jeunesse
                (formation et emploi), CINETAKA invite ses partenaires à rejoindre la "nouvelle ère du cinéma africain".
            </p>
            <a href="/contact" class="contact-btn">
                Contactez-nous
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection