<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warren Essential Organizer — Tout à sa place</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <!-- Top Announcement Bar -->
    <div class="top-announcement-bar" id="announcementBar">
        <span><i class="fa-solid fa-bolt"></i> <span data-i18n="announcement-text">Offre spéciale ! L'offre se termine dans :</span> </span>
        <span id="countdownTimer" class="timer">00:00:00</span>
    </div>

    <!-- Header Navigation -->
    <header class="header">
        <div class="header-container">
            <a href="#top" class="logo">warren<span class="dot">.</span></a>
            <nav class="nav-links">
                <a href="#details" data-i18n="nav-product">Le produit</a>
                <a href="#avis" data-i18n="nav-reviews">Avis clients</a>
                <a href="#faq" data-i18n="nav-faq">FAQ</a>
            </nav>
            <div class="header-actions">
                <!-- Language Switcher Button -->
                <div class="lang-switcher">
                    <button class="lang-btn" id="langBtn" type="button">
                        <span class="lang-icon">🌐</span>
                        <span id="currentLang">FR</span>
                        <span class="arrow">▼</span>
                    </button>
                    <div class="lang-dropdown" id="langDropdown">
                        <button type="button" onclick="changeLanguage('fr')" data-lang="fr">Français</button>
                        <button type="button" onclick="changeLanguage('en')" data-lang="en">English</button>
                        <button type="button" onclick="changeLanguage('ar')" data-lang="ar">العربية</button>
                    </div>
                </div>
                <a href="#commande" class="btn-primary-sm" data-i18n="nav-order">Commander →</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="top" class="hero">
            <div class="hero-gallery">
                <div class="main-image-wrapper">
                    <img src="unnamed.jpg" alt="Warren Essential Organizer" id="mainImage" class="main-image">
                    <span class="discount-badge">-32%</span>
                </div>
                <div class="thumbnails" id="thumbnailsContainer">
                    <button type="button" class="thumb" data-color="Noir"><img src="unnamed.jpg" alt="Noir"></button>
                    <button type="button" class="thumb" data-color="Sable"><img src="unnamed.jpg" alt="Sable"></button>
                    <button type="button" class="thumb" data-color="Olive"><img src="unnamed.jpg" alt="Olive"></button>
                </div>
            </div>
            <div class="hero-content">
                <span class="badge" data-i18n="hero-badge">ÉDITION ESSENTIELLE • NOUVEAUTÉ</span>
                <h1 data-i18n="hero-title">Tout ce qui compte,<br><em>à sa place.</em></h1>
                <p class="hero-description" data-i18n="hero-desc">L'organiseur compact pensé pour vos journées en mouvement. Câbles, papiers, essentiels : gardez l'esprit léger.</p>
                
                <div class="hero-features">
                    <span><i class="fa-solid fa-truck-fast"></i> <span data-i18n="hero-delivery">Livraison 2–5 jours</span></span>
                    <span><i class="fa-solid fa-shield-cat"></i> <span data-i18n="hero-guarantee">Garantie qualité</span></span>
                </div>

                <a href="#commande" class="btn-accent" data-i18n="hero-btn">Je commande maintenant →</a>
                <p class="micro-text" data-i18n="hero-micro">Paiement sécurisé à la livraison · Retours sous 7 jours</p>
            </div>
        </section>

        <!-- Product Details Section -->
        <section id="details" class="details-section">
            <div class="details-header">
                <p class="sub-title" data-i18n="details-subtitle">Le quotidien, simplifié</p>
                <h2 data-i18n="details-title">Un petit objet.<br>Une grande différence.</h2>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <h3 data-i18n="feat-1-title">Pensé pour durer</h3>
                    <p data-i18n="feat-1-desc">Toile résistante, fermetures fiables et finitions soignées pour vous suivre partout.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="feat-2-title">Chaque chose à sa place</h3>
                    <p data-i18n="feat-2-desc">Des compartiments dédiés pour vos câbles, chargeurs, passeport et petits essentiels.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="feat-3-title">Compact, jamais encombrant</h3>
                    <p data-i18n="feat-3-desc">Une silhouette fine qui se glisse dans votre sac sans prendre de place.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="feat-4-title">Un style discret</h3>
                    <p data-i18n="feat-4-desc">Trois coloris faciles à porter, du bureau au week-end.</p>
                </div>
            </div>
        </section>

        <!-- Order / Form Section -->
        <section id="commande" class="order-section">
            <div class="offer-info">
                <p class="sub-title" data-i18n="offer-subtitle">Offre de lancement</p>
                <h2 data-i18n="offer-title">Prêt à alléger<br>votre quotidien ?</h2>
                <div class="price-container">
                    <span class="current-price" id="displayPrice">3 990 DA</span>
                    <del class="old-price" id="displayOldPrice">5 900 DA</del>
                </div>
                <p class="shipping-info" data-i18n="offer-shipping">Livraison offerte · Paiement à la réception</p>
                <div class="guarantees">
                    <p><i class="fa-solid fa-phone"></i> <span data-i18n="offer-guarantee-1">Votre commande est confirmée par téléphone</span></p>
                    <p><i class="fa-solid fa-box"></i> <span data-i18n="offer-guarantee-2">Expédition rapide depuis l'Algérie</span></p>
                </div>
            </div>

            <div class="form-container">
                <form id="orderForm">
                    <h3 data-i18n="form-title">Vos informations</h3>
                    <p class="form-subtext" data-i18n="form-subtext">Remplissez le formulaire, on s'occupe du reste.</p>
                
                    <!-- CSRF Token Security Input -->
                    <input type="hidden" id="csrfToken" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <!-- Hidden fields for dynamic selections -->
                    <input type="hidden" id="selectedColor" name="color" value="Noir">
                    <input type="hidden" id="selectedSize" name="size" value="M">
                    <input type="hidden" id="quantityInput" name="quantity" value="1">
                
                    <div class="form-group">
                        <label for="name" data-i18n="form-label-name">Nom et prénom</label>
                        <input type="text" id="name" name="name" required minlength="3" maxlength="50" placeholder="Ex. Amine Benali" data-i18n-placeholder="form-placeholder-name">
                    </div>
                
                    <div class="form-group">
                        <label for="phone" data-i18n="form-label-phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" required placeholder="0550 00 00 00" pattern="^(05|06|07|02)[0-9]{8}$">
                    </div>
                
                    <div class="form-group">
                        <label for="wilaya" data-i18n="form-label-wilaya">Wilaya</label>
                        <select id="wilaya" name="wilaya" required>
                            <option value="">Sélectionnez votre Wilaya</option>
                        </select>
                    </div>
                
                    <!-- Mode de livraison -->
                    <div class="form-group" id="deliveryTypeContainer" style="margin-top: 15px;">
                        <label data-i18n="form-label-delivery">Type de livraison</label>
                        <div style="display: flex; gap: 15px; margin-top: 8px;">
                            <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                <input type="radio" id="deliveryHome" name="deliveryType" value="home" checked>
                                <span><span data-i18n="form-delivery-home">À domicile</span> (<strong id="homePriceText">0 DA</strong>)</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                <input type="radio" id="deliveryDesk" name="deliveryType" value="desk">
                                <span><span data-i18n="form-delivery-desk">Au bureau / Stop-desk</span> (<strong id="deskPriceText">0 DA</strong>)</span>
                            </label>
                        </div>
                    </div>
                
                    <div class="form-group">
                        <label for="address" data-i18n="form-label-address">Adresse</label>
                        <input type="text" id="address" name="address" required placeholder="Commune, quartier" data-i18n-placeholder="form-placeholder-address">
                    </div>
                
                    <div class="options-group">
                        <label data-i18n="form-label-color">Couleur</label>
                        <div class="btn-options" id="colorSelector"></div>
                    </div>
                
                    <div class="options-group">
                        <label data-i18n="form-label-size">Taille</label>
                        <div class="btn-options" id="sizeSelector"></div>
                    </div>
                
                    <div class="quantity-selector">
                        <span data-i18n="form-label-qty">Quantité</span>
                        <div class="quantity-controls">
                            <button type="button" id="btnMinus">-</button>
                            <span id="qtyVal">1</span>
                            <button type="button" id="btnPlus">+</button>
                        </div>
                    </div>

                    <!-- Response Notification Box -->
                    <div id="formResponse" style="margin-top: 15px; display: none; padding: 12px; border-radius: 6px; font-weight: 500;"></div>
                
                    <button type="submit" class="btn-submit" id="submitBtn" style="margin-top: 15px;">
                        <span data-i18n="form-btn-submit">Confirmer ma commande</span> · <span id="btnPriceText">3 990 DA</span> →
                    </button>
                    <p class="terms-text" data-i18n="form-terms">En confirmant, vous acceptez nos conditions générales de vente.</p>
                </form>
            </div>
        </section>

        <!-- Customer Reviews -->
        <section id="avis" class="reviews-section">
            <div class="reviews-header">
                <p class="sub-title" data-i18n="reviews-subtitle">Ils l'ont adopté</p>
                <h2 data-i18n="reviews-title">Simplement utile.</h2>
                <p class="score" data-i18n="reviews-score">4,9/5 · Plus de 1 200 clients</p>
            </div>
            <div class="reviews-grid">
                <blockquote class="review-card">
                    <div class="stars">★★★★★</div>
                    <p data-i18n="review-1">“Enfin une pochette qui ne devient pas un fourre-tout. Tout est vraiment accessible.”</p>
                    <footer data-i18n="review-1-author">Nadia, Alger</footer>
                </blockquote>
                <blockquote class="review-card">
                    <div class="stars">★★★★★</div>
                    <p data-i18n="review-2">“La qualité est au rendez-vous et la livraison a été super rapide.”</p>
                    <footer data-i18n="review-2-author">Yacine, Oran</footer>
                </blockquote>
                <blockquote class="review-card">
                    <div class="stars">★★★★★</div>
                    <p data-i18n="review-3">“Je l'emmène au bureau tous les jours. Sobre, pratique, exactement ce que je cherchais.”</p>
                    <footer data-i18n="review-3-author">Sarah, Blida</footer>
                </blockquote>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="faq-section">
            <p class="sub-title" data-i18n="faq-subtitle">Questions fréquentes</p>
            <h2 data-i18n="faq-title">On vous répond.</h2>
            <div class="faq-accordion">
                <div class="faq-item">
                    <button class="faq-question" type="button" data-i18n="faq-q1">Comment fonctionne le paiement ?</button>
                    <div class="faq-answer">
                        <p data-i18n="faq-a1">Vous payez directement à la livraison, après vérification de votre colis. Aucun paiement en ligne ne vous sera demandé.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" type="button" data-i18n="faq-q2">Quels sont les délais de livraison ?</button>
                    <div class="faq-answer">
                        <p data-i18n="faq-a2">Les délais varient entre 2 et 5 jours selon votre Wilaya.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" type="button" data-i18n="faq-q3">Puis-je retourner le produit ?</button>
                    <div class="faq-answer">
                        <p data-i18n="faq-a3">Oui, vous disposez d'un délai de retour sous 7 jours après réception.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <span class="logo">warren<span class="dot">.</span></span>
            <span data-i18n="footer-copy">© 2026 Warren Brand · Démo e-commerce</span>
            <div class="footer-links">
                <a href="#faq" data-i18n="footer-privacy">Confidentialité</a>
                <a href="#faq" data-i18n="footer-terms">CGV</a>
                <a href="mailto:bonjour@warren.dz" data-i18n="footer-contact">Contact</a>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>