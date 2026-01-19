@extends('layouts.app')

@section('title', 'Contact - CINETAKA')
@section('description', 'Contactez CINETAKA pour vos projets de salles de cinéma en Afrique.')

@section('content')
    <!-- Page Hero -->
    <section class="page-hero" style="min-height: 40vh;">
        <div class="page-hero-bg">
            <img src="/img/hero.jpg" alt="Contact">
        </div>
        <div class="page-hero-content">
            <h1 class="page-hero-title animate-fade-in-up"><span class="accent">CONTACTEZ</span>-NOUS</h1>
            <p class="page-hero-text animate-fade-in-up delay-2">Discutons de votre projet cinématographique.</p>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="portfolio-section">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
            <!-- Form -->
            <div>
                <div class="section-label">Formulaire</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 2rem;">ENVOYEZ-NOUS<br>UN
                    MESSAGE</h2>

                <form class="contact-form" action="#" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom complet *</label>
                            <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="votre@email.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" placeholder="+221 XX XXX XX XX">
                        </div>
                        <div class="form-group">
                            <label for="pays">Pays</label>
                            <select id="pays" name="pays">
                                <option value="">Sélectionnez un pays</option>
                                <option value="senegal">Sénégal</option>
                                <option value="cote-ivoire">Côte d'Ivoire</option>
                                <option value="cameroun">Cameroun</option>
                                <option value="gabon">Gabon</option>
                                <option value="congo">Congo</option>
                                <option value="benin">Bénin</option>
                                <option value="togo">Togo</option>
                                <option value="mali">Mali</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="sujet">Sujet *</label>
                        <select id="sujet" name="sujet" required>
                            <option value="">Type de demande</option>
                            <option value="nouveau-projet">Nouveau projet de salle</option>
                            <option value="renovation">Rénovation de salle</option>
                            <option value="maintenance">Maintenance & Support</option>
                            <option value="formation">Formation</option>
                            <option value="partenariat">Partenariat</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="Décrivez votre projet..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                        Envoyer le message
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <div class="section-label">Informations</div>
                <h2 class="section-title" style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 2rem;">RESTONS
                    EN<br>CONTACT</h2>

                <div style="margin-bottom: 3rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-accent);">EMAIL
                    </h4>
                    <p style="color: #666;">contact@cinetaka.com</p>
                </div>

                <div style="margin-bottom: 3rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-accent);">
                        TÉLÉPHONE</h4>
                    <p style="color: #666;">+221 XX XXX XX XX</p>
                </div>

                <div style="margin-bottom: 3rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-accent);">BUREAUX
                    </h4>
                    <p style="color: #666;">Dakar, Sénégal<br>Abidjan, Côte d'Ivoire</p>
                </div>

                <div>
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-accent);">
                        SUIVEZ-NOUS</h4>
                    <div style="display: flex; gap: 1rem;">
                        <a href="#"
                            style="width: 45px; height: 45px; background: var(--color-dark); display: flex; align-items: center; justify-content: center;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                            </svg>
                        </a>
                        <a href="#"
                            style="width: 45px; height: 45px; background: var(--color-dark); display: flex; align-items: center; justify-content: center;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                <rect x="2" y="2" width="20" height="20" rx="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37zM17.5 6.5h.01"
                                    stroke="var(--color-dark)" stroke-width="2" />
                            </svg>
                        </a>
                        <a href="#"
                            style="width: 45px; height: 45px; background: var(--color-dark); display: flex; align-items: center; justify-content: center;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                                <path
                                    d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z" />
                                <circle cx="4" cy="4" r="2" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="values-section">
        <div class="values-header">
            <div class="values-label">Réponse rapide</div>
            <h2 class="values-title">NOUS VOUS RÉPONDONS SOUS 48H</h2>
            <p style="max-width: 600px; margin: 1.5rem auto 0; opacity: 0.8;">
                Notre équipe est disponible pour répondre à toutes vos questions et vous accompagner dans votre projet.
            </p>
        </div>
    </section>
@endsection

@push('head')
    <style>
        @media (max-width: 768px) {
            .portfolio-section>div {
                grid-template-columns: 1fr !important;
            }

            .form-row {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endpush