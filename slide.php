<?php
require_once 'data-docteur.php';
?>

<!-- ============ SLIDER DOCTEURS ============ -->
<section class="doctors-slider-section">
    <div class="container">
        <header class="slider-header">
            <h2>Notre Équipe Médicale</h2>
            <p>Rencontrez nos docteurs qualifiés</p>
        </header>

        <div class="slider-wrapper">
            <!-- Bouton Précédent -->
            <button class="slider-nav prev" aria-label="Précédent">
                <svg viewBox="0 0 24 24" width="24" height="24">
                    <path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <!-- Piste des slides -->
            <div class="slider-track" id="doctorsTrack">
                <?php foreach ($docteurs as $docteur): ?>
                    <article class="doctor-card">
                        <div class="doctor-photo">
                            <img 
                                src="<?= htmlspecialchars($docteur['photo']) ?>" 
                                alt="<?= htmlspecialchars($docteur['nom']) ?>"
                                loading="lazy"
                            >
                            <span class="doctor-badge">
                                <?= htmlspecialchars($docteur['specialite']) ?>
                            </span>
                        </div>
                        <div class="doctor-info">
                            <h3><?= htmlspecialchars($docteur['nom']) ?></h3>
                            <p class="doctor-dispo">
                                <svg viewBox="0 0 24 24" width="14" height="14">
                                    <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm1-13h-2v6l5.25 3.15.75-1.23-4-2.37V7z" fill="currentColor"/>
                                </svg>
                                <?= htmlspecialchars($docteur['dispo']) ?>
                            </p>
                            <div class="doctor-actions">
                                <a href="mailto:<?= htmlspecialchars($docteur['email']) ?>" class="btn-outline">
                                    Contacter
                                </a>
                                <a href="tel:<?= htmlspecialchars($docteur['tel']) ?>" class="btn-primary">
                                    RDV
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Bouton Suivant -->
            <button class="slider-nav next" aria-label="Suivant">
                <svg viewBox="0 0 24 24" width="24" height="24">
                    <path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <!-- Points de navigation -->
        <div class="slider-dots" id="doctorsDots"></div>
    </div>
</section>

<style>
/* ============ STYLES ============ */
.doctors-slider-section {
    --primary: #0d6efd;
    --primary-dark: #0b5ed7;
    --gray: #6c757d;
    --light: #f8f9fa;
    --border: #e9ecef;
    
    padding: 60px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9f2ff 100%);
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

.doctors-slider-section .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
}

.slider-header {
    text-align: center;
    margin-bottom: 40px;
}

.slider-header h2 {
    font-size: 2rem;
    color: #212529;
    margin: 0 0 10px;
    font-weight: 700;
}

.slider-header p {
    color: var(--gray);
    font-size: 1.05rem;
    margin: 0;
}

/* --- Wrapper --- */
.slider-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
}

.slider-track {
    display: flex;
    gap: 24px;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    will-change: transform;
    padding: 10px 0;
}

/* --- Carte Docteur --- */
.doctor-card {
    flex: 0 0 calc((100% - 48px) / 3); /* 3 cartes visibles */
    min-width: 0;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
}

.doctor-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(13, 110, 253, 0.15);
}

.doctor-photo {
    position: relative;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: var(--light);
}

.doctor-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.doctor-card:hover .doctor-photo img {
    transform: scale(1.05);
}

.doctor-badge {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: rgba(13, 110, 253, 0.95);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.doctor-info {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex: 1;
}

.doctor-info h3 {
    margin: 0;
    font-size: 1.15rem;
    color: #212529;
    font-weight: 700;
}

.doctor-dispo {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--gray);
    font-size: 0.85rem;
    margin: 0;
}

.doctor-actions {
    display: flex;
    gap: 8px;
    margin-top: auto;
    padding-top: 10px;
}

.btn-primary,
.btn-outline {
    flex: 1;
    text-align: center;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    border: 1.5px solid transparent;
    cursor: pointer;
}

.btn-primary {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

.btn-primary:hover {
    background: var(--primary-dark);
    border-color: var(--primary-dark);
}

.btn-outline {
    background: transparent;
    color: var(--primary);
    border-color: var(--primary);
}

.btn-outline:hover {
    background: var(--primary);
    color: #fff;
}

/* --- Boutons Navigation --- */
.slider-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #fff;
    border: 1px solid var(--border);
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: all 0.2s;
    margin-top: -20px;
}

.slider-nav:hover {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

.slider-nav:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.slider-nav.prev { left: -10px; }
.slider-nav.next { right: -10px; }

/* --- Dots --- */
.slider-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 30px;
}

.slider-dots .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ccd6e0;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    padding: 0;
}

.slider-dots .dot.active {
    background: var(--primary);
    width: 28px;
    border-radius: 5px;
}

/* --- Responsive --- */
@media (max-width: 992px) {
    .doctor-card { flex: 0 0 calc((100% - 24px) / 2); } /* 2 cartes */
    .slider-track { gap: 24px; }
}

@media (max-width: 600px) {
    .doctor-card { flex: 0 0 100%; } /* 1 carte */
    .slider-header h2 { font-size: 1.6rem; }
    .slider-nav { width: 38px; height: 38px; }
    .slider-nav.prev { left: 4px; }
    .slider-nav.next { right: 4px; }
}
</style>

<script>
(function() {
    const track = document.getElementById('doctorsTrack');
    const dotsContainer = document.getElementById('doctorsDots');
    const prevBtn = document.querySelector('.slider-nav.prev');
    const nextBtn = document.querySelector('.slider-nav.next');
    
    if (!track) return;

    let currentIndex = 0;
    let cardsPerView = getCardsPerView();
    let autoplayInterval = null;
    const AUTOPLAY_DELAY = 4500;

    function getCardsPerView() {
        const w = window.innerWidth;
        if (w <= 600) return 1;
        if (w <= 992) return 2;
        return 3;
    }

    function getTotalSlides() {
        return track.querySelectorAll('.doctor-card').length;
    }

    function getMaxIndex() {
        return Math.max(0, getTotalSlides() - cardsPerView);
    }

    function renderDots() {
        dotsContainer.innerHTML = '';
        const totalDots = getMaxIndex() + 1;
        for (let i = 0; i < totalDots; i++) {
            const dot = document.createElement('button');
            dot.className = 'dot' + (i === currentIndex ? ' active' : '');
            dot.setAttribute('aria-label', 'Aller au slide ' + (i + 1));
            dot.addEventListener('click', () => goTo(i));
            dotsContainer.appendChild(dot);
        }
    }

    function update() {
        const card = track.querySelector('.doctor-card');
        if (!card) return;
        
        const gap = parseFloat(getComputedStyle(track).gap) || 0;
        const cardWidth = card.offsetWidth + gap;
        const offset = -currentIndex * cardWidth;
        track.style.transform = `translateX(${offset}px)`;

        // Mettre à jour dots
        dotsContainer.querySelectorAll('.dot').forEach((d, i) => {
            d.classList.toggle('active', i === currentIndex);
        });

        // Boutons
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= getMaxIndex();
    }

    function goTo(index) {
        currentIndex = Math.max(0, Math.min(index, getMaxIndex()));
        update();
    }

    function next() {
        if (currentIndex >= getMaxIndex()) {
            currentIndex = 0; // boucle
        } else {
            currentIndex++;
        }
        update();
    }

    function prev() {
        if (currentIndex <= 0) {
            currentIndex = getMaxIndex();
        } else {
            currentIndex--;
        }
        update();
    }

    // --- Events ---
    prevBtn.addEventListener('click', () => { prev(); restartAutoplay(); });
    nextBtn.addEventListener('click', () => { next(); restartAutoplay(); });

    // --- Autoplay ---
    function startAutoplay() {
        autoplayInterval = setInterval(next, AUTOPLAY_DELAY);
    }
    function stopAutoplay() {
        clearInterval(autoplayInterval);
    }
    function restartAutoplay() {
        stopAutoplay();
        startAutoplay();
    }

    const wrapper = document.querySelector('.slider-wrapper');
    wrapper.addEventListener('mouseenter', stopAutoplay);
    wrapper.addEventListener('mouseleave', startAutoplay);

    // --- Touch swipe (mobile) ---
    let startX = 0, isDragging = false;
    track.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
        isDragging = true;
        stopAutoplay();
    }, { passive: true });

    track.addEventListener('touchend', e => {
        if (!isDragging) return;
        const diff = startX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
            diff > 0 ? next() : prev();
        }
        isDragging = false;
        startAutoplay();
    }, { passive: true });

    // --- Resize responsive ---
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            cardsPerView = getCardsPerView();
            currentIndex = Math.min(currentIndex, getMaxIndex());
            renderDots();
            update();
        }, 200);
    });

    // --- Init ---
    renderDots();
    update();
    startAutoplay();
})();
</script>