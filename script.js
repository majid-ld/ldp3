document.addEventListener('DOMContentLoaded', async function () {

    // ==========================================
    // 1. State & Variables Setup
    // ==========================================
    let productData = null;
    let wilayasData = [];
    let currentQty = 1;
    let selectedWilaya = null;
    let deliveryType = 'home'; // 'home' ou 'desk'
    let i18nData = {};

    // DOM Elements Safeguarded
    const displayPrice = document.getElementById('displayPrice');
    const displayOldPrice = document.getElementById('displayOldPrice');
    const btnPriceText = document.getElementById('btnPriceText');
    const colorSelector = document.getElementById('colorSelector');
    const sizeSelector = document.getElementById('sizeSelector');

    // Shipping elements
    const wilayaSelect = document.getElementById('wilaya');
    const deliveryHomeRadio = document.getElementById('deliveryHome');
    const deliveryDeskRadio = document.getElementById('deliveryDesk');
    const homePriceText = document.getElementById('homePriceText');
    const deskPriceText = document.getElementById('deskPriceText');

    // Hidden inputs
    const selectedColorInput = document.getElementById('selectedColor');
    const selectedSizeInput = document.getElementById('selectedSize');
    const quantityInput = document.getElementById('quantityInput');
    const shippingPriceInput = document.getElementById('shippingPriceInput');
    const totalPriceInput = document.getElementById('totalPriceInput');

    // Quantity buttons
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');
    const qtyVal = document.getElementById('qtyVal');

    // Helper: Sanitize Text to avoid XSS injection
    function sanitizeText(str) {
        if (typeof str !== 'string') return '';
        return str.replace(/[&<>"']/g, function (m) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[m];
        });
    }

    // ==========================================
    // 2. Internationalization (i18n) & Secure Translation Injection
    // ==========================================
    async function loadTranslations() {
        try {
            const response = await fetch('translations.json');
            if (!response.ok) throw new Error('Network response was not ok');
            i18nData = await response.json();

            const savedLang = localStorage.getItem('user_lang') || 'fr';
            // Validate stored lang to prevent malicious keys
            const validLangs = ['fr', 'ar', 'en'];
            const targetLang = validLangs.includes(savedLang) ? savedLang : 'fr';
            
            changeLanguage(targetLang);
        } catch (error) {
            console.error('Erreur lors du chargement des traductions :', error);
        }
    }

    function changeLanguage(lang) {
        if (!i18nData[lang]) return;

        document.documentElement.setAttribute('lang', lang);
        document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');

        const currentLangLabel = document.getElementById('currentLang');
        if (currentLangLabel) {
            currentLangLabel.textContent = lang.toUpperCase();
        }

        // Secure text replacement (textContent instead of innerHTML to prevent XSS)
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (i18nData[lang][key]) {
                el.textContent = i18nData[lang][key]; 
            }
        });

        document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
            const key = el.getAttribute('data-i18n-placeholder');
            if (i18nData[lang][key]) {
                el.placeholder = i18nData[lang][key];
            }
        });

        localStorage.setItem('user_lang', lang);
    }

    function initLanguageEvents() {
        const langBtn = document.getElementById('langBtn');
        const langDropdown = document.getElementById('langDropdown');

        if (langBtn && langDropdown) {
            langBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                langDropdown.classList.toggle('show');
            });

            langDropdown.querySelectorAll('button').forEach(button => {
                button.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const lang = button.getAttribute('data-lang');
                    if (lang) {
                        changeLanguage(lang);
                        langDropdown.classList.remove('show');
                    }
                });
            });

            document.addEventListener('click', () => {
                langDropdown.classList.remove('show');
            });
        }
    }

    await loadTranslations();
    initLanguageEvents();

    // ==========================================
    // 3. Top Announcement Countdown Timer
    // ==========================================
    function initCountdownTimer() {
        const timerElement = document.getElementById('countdownTimer');
        const announcementBar = document.getElementById('announcementBar');

        if (!timerElement) return;

        const durationInMinutes = 120;
        const targetTime = new Date().getTime() + (durationInMinutes * 60 * 1000);

        function updateTimer() {
            const now = new Date().getTime();
            const difference = targetTime - now;

            if (difference <= 0) {
                if (announcementBar) {
                    announcementBar.textContent = "⚡ انتهى العرض المحدود!";
                }
                clearInterval(timerInterval);
                return;
            }

            const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((difference % (1000 * 60)) / 1000);

            const format = (num) => String(num).padStart(2, '0');
            timerElement.textContent = `${format(hours)}:${format(minutes)}:${format(seconds)}`;
        }

        updateTimer();
        const timerInterval = setInterval(updateTimer, 1000);
    }

    initCountdownTimer();

    // ==========================================
    // 4. Fetch Product & Wilayas Data
    // ==========================================
    try {
        const response = await fetch('product-data.json');
        if (!response.ok) throw new Error('Impossible de charger product-data.json');
        const json = await response.json();

        productData = json.product;
        wilayasData = json.shipping?.wilayas || json.wilayas || [];

        initProduct(productData);
        initWilayas(wilayasData);
        updateTotalPrice();
    } catch (error) {
        console.error('Erreur de chargement du fichier JSON:', error);
    }

    function initProduct(data) {
        if (!data) return;

        if (data.pricing) {
            const currency = data.pricing.currency || 'DA';
            if (displayPrice) displayPrice.textContent = `${Number(data.pricing.current).toLocaleString('fr-FR')} ${currency}`;
            if (displayOldPrice) displayOldPrice.textContent = `${Number(data.pricing.old).toLocaleString('fr-FR')} ${currency}`;
        }

        // Generate Colors safely
        if (colorSelector && Array.isArray(data.options?.colors)) {
            colorSelector.innerHTML = '';
            data.options.colors.forEach((colorObj) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `option-btn ${colorObj.default ? 'active' : ''}`;
                btn.textContent = colorObj.label;
                btn.addEventListener('click', () => selectOption('color', colorObj.label, btn));
                colorSelector.appendChild(btn);

                if (colorObj.default && selectedColorInput) {
                    selectedColorInput.value = colorObj.label;
                }
            });
        }

        // Generate Sizes safely
        if (sizeSelector && Array.isArray(data.options?.sizes)) {
            sizeSelector.innerHTML = '';
            data.options.sizes.forEach((sizeObj) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `option-btn ${sizeObj.default ? 'active' : ''}`;
                btn.textContent = sizeObj.label;
                btn.addEventListener('click', () => selectOption('size', sizeObj.label, btn));
                sizeSelector.appendChild(btn);

                if (sizeObj.default && selectedSizeInput) {
                    selectedSizeInput.value = sizeObj.label;
                }
            });
        }
    }

    function initWilayas(wilayas) {
        if (!wilayaSelect) return;
        wilayaSelect.innerHTML = '<option value="">Choisir une wilaya</option>';

        wilayas.forEach((w) => {
            const option = document.createElement('option');
            option.value = w.code;
            option.textContent = `${w.code} - ${w.name}`;
            wilayaSelect.appendChild(option);
        });
    }

    if (wilayaSelect) {
        wilayaSelect.addEventListener('change', function () {
            const code = parseInt(this.value, 10);
            selectedWilaya = wilayasData.find(w => w.code === code) || null;
            updateShippingUI();
            updateTotalPrice();
        });
    }

    if (deliveryHomeRadio && deliveryDeskRadio) {
        deliveryHomeRadio.addEventListener('change', () => { deliveryType = 'home'; updateTotalPrice(); });
        deliveryDeskRadio.addEventListener('change', () => { deliveryType = 'desk'; updateTotalPrice(); });
    }

    function updateShippingUI() {
        if (selectedWilaya) {
            if (homePriceText) homePriceText.textContent = `${selectedWilaya.home} DA`;
            if (deskPriceText) deskPriceText.textContent = `${selectedWilaya.desk} DA`;
        } else {
            if (homePriceText) homePriceText.textContent = `0 DA`;
            if (deskPriceText) deskPriceText.textContent = `0 DA`;
        }
    }

    function selectOption(type, value, element) {
        const parent = element.parentElement;
        parent.querySelectorAll('.option-btn').forEach(b => b.classList.remove('active'));
        element.classList.add('active');

        if (type === 'color' && selectedColorInput) selectedColorInput.value = value;
        if (type === 'size' && selectedSizeInput) selectedSizeInput.value = value;
    }

    function updateTotalPrice() {
        if (!productData || !productData.pricing) return;

        const productTotal = currentQty * (productData.pricing.current || 0);
        let shippingFee = 0;

        if (selectedWilaya) {
            shippingFee = deliveryType === 'home' ? Number(selectedWilaya.home) : Number(selectedWilaya.desk);
        }

        const grandTotal = productTotal + shippingFee;
        const currency = productData.pricing.currency || 'DA';

        if (btnPriceText) btnPriceText.textContent = `${grandTotal.toLocaleString('fr-FR')} ${currency}`;
        if (quantityInput) quantityInput.value = currentQty;
        if (shippingPriceInput) shippingPriceInput.value = shippingFee;
        if (totalPriceInput) totalPriceInput.value = grandTotal;
    }

    // Quantity Controls with Limits Validation
    if (btnMinus && btnPlus && qtyVal) {
        btnMinus.addEventListener('click', () => {
            if (currentQty > 1) {
                currentQty--;
                qtyVal.textContent = currentQty;
                updateTotalPrice();
            }
        });

        btnPlus.addEventListener('click', () => {
            if (currentQty < 10) { // Max limit per order safety
                currentQty++;
                qtyVal.textContent = currentQty;
                updateTotalPrice();
            }
        });
    }

    // ==========================================
    // 5. Secure Form Submission & Validation
    // ==========================================
    const form = document.getElementById('orderForm');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn = document.getElementById('submitBtn');
            const nameInput = document.getElementById('name');
            const phoneInput = document.getElementById('phone');
            const addressInput = document.getElementById('address');

            // 1. Basic Client-Side Validation
            const name = nameInput ? nameInput.value.trim() : '';
            const phone = phoneInput ? phoneInput.value.trim().replace(/\s+/g, '') : '';
            const address = addressInput ? addressInput.value.trim() : '';

            if (!name || name.length < 2) {
                alert('Veuillez entrer un nom valide.');
                return;
            }

            // Algerian Phone Number Validation (Regex)
            const dzPhoneRegex = /^(0)(5|6|7)[0-9]{8}$/;
            if (!dzPhoneRegex.test(phone)) {
                alert('Veuillez entrer un numéro de téléphone algérien valide (ex: 0661234567).');
                return;
            }

            if (!wilayaSelect || !wilayaSelect.value) {
                alert('Veuillez choisir une wilaya.');
                return;
            }

            // Lock Submit Button to prevent Double Submission
            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerText = "...Traitement en cours";

            const selectedWilayaObj = wilayasData.find(w => w.code == wilayaSelect.value);

            // Sanitized Data Payload
            const formData = {
                name: sanitizeText(name),
                phone: sanitizeText(phone),
                wilaya: selectedWilayaObj ? sanitizeText(selectedWilayaObj.name) : '',
                delivery_type: deliveryType === 'home' ? 'À domicile' : 'Au bureau (Stop-desk)',
                address: sanitizeText(address),
                color: selectedColorInput ? sanitizeText(selectedColorInput.value) : '',
                size: selectedSizeInput ? sanitizeText(selectedSizeInput.value) : '',
                quantity: parseInt(currentQty, 10),
                shipping_price: Number(shippingPriceInput?.value || 0),
                total_price: Number(totalPriceInput?.value || 0)
            };

            try {
                const response = await fetch('send.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });

                if (!response.ok) throw new Error('Erreur réseau ou serveur');

                const result = await response.json();

                if (result.status === 'success') {
                    alert('Votre commande a été enregistrée avec succès !');
                    form.reset();
                    currentQty = 1;
                    if (qtyVal) qtyVal.textContent = '1';
                    selectedWilaya = null;
                    updateShippingUI();
                    if (productData) initProduct(productData);
                    updateTotalPrice();
                } else {
                    throw new Error(result.message || 'Erreur lors de l\'envoi');
                }
            } catch (error) {
                console.error(error);
                alert('Une erreur est survenue, veuillez réessayer.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    }

    // ==========================================
    // 6. Scroll Reveal Animations (Intersection Observer)
    // ==========================================
    const autoRevealTargets = [
        '.hero-content',
        '.hero-gallery',
        '.offer-info',
        '.form-container',
        '.feature-card',
        '.review-card',
        '.faq-item',
        '.details-header',
        '.reviews-header'
    ];

    autoRevealTargets.forEach(selector => {
        document.querySelectorAll(selector).forEach(el => {
            if (!el.classList.contains('reveal') &&
                !el.classList.contains('reveal-left') &&
                !el.classList.contains('reveal-right')) {
                el.classList.add('reveal');
            }
        });
    });

    document.querySelectorAll('.features-grid .feature-card, .reviews-grid .review-card').forEach((card, index) => {
        card.classList.add(`reveal-delay-${(index % 4) + 1}`);
    });

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -50px 0px',
        threshold: 0.15
    };

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => revealObserver.observe(el));
});