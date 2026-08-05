<?php
// gallery.php
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<section class="section-padding" style="text-align:center; padding-top: 3rem;">
    <div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 3rem;">
        <p style="color: var(--accent-gold); font-weight: 700; letter-spacing: 2px; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.75rem;">Visual Feast</p>
        <h1 class="hero-title" style="margin-bottom: 1rem;">Our Food Gallery</h1>
        <p class="hero-subtitle" style="margin-bottom: 0;">
            A glimpse into the vibrant colours, rich textures, and irresistible dishes crafted daily at Adehye Catering. Every plate tells a story.
        </p>
    </div>
</section>

<!-- Filter Tabs -->
<section class="section-padding" style="padding-top: 0; padding-bottom: 0;">
    <div style="display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 2rem;">
        <button class="gallery-filter-btn active" data-filter="all" onclick="filterGallery('all', this)">All Dishes</button>
        <button class="gallery-filter-btn" data-filter="rice" onclick="filterGallery('rice', this)">Rice &amp; Grains</button>
        <button class="gallery-filter-btn" data-filter="swallow" onclick="filterGallery('swallow', this)">Swallows</button>
        <button class="gallery-filter-btn" data-filter="events" onclick="filterGallery('events', this)">Events</button>
    </div>
</section>

<!-- Gallery Grid -->
<section class="section-padding" style="padding-top: 0;">
    <div id="gallery-grid" style="
        columns: 3;
        column-gap: 1.25rem;
        max-width: 1200px;
        margin: 0 auto;
    ">

        <!-- Jollof Rice 1 -->
        <div class="gallery-item" data-category="rice" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/jollof.JPEG1.png', 'Party Jollof Rice', 'Our signature smoky party jollof — the crowd favourite at every event.')">
                <img src="assets/images/jollof.JPEG1.png" alt="Party Jollof Rice" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Party Jollof Rice</h4>
                        <p>Signature smoky jollof</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Waakye -->
        <div class="gallery-item" data-category="rice" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/Waakye.JPEG.jpg', 'Waakye', 'A traditional Ghanaian delight of rice and beans, served with an array of accompaniments.')">
                <img src="assets/images/Waakye.JPEG.jpg" alt="Waakye" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Waakye</h4>
                        <p>Rice &amp; beans delicacy</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fufu -->
        <div class="gallery-item" data-category="swallow" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/fufu.JPEG.jpg', 'Fufu & Light Soup', 'Hand-pounded fufu paired with a rich, peppery light soup — comfort food at its finest.')">
                <img src="assets/images/fufu.JPEG.jpg" alt="Fufu and Light Soup" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Fufu &amp; Light Soup</h4>
                        <p>Classic Ghanaian comfort</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Banku -->
        <div class="gallery-item" data-category="swallow" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/banku.JPEG.jpg', 'Banku & Tilapia', 'Fermented banku served with perfectly grilled tilapia and garden egg stew.')">
                <img src="assets/images/banku.JPEG.jpg" alt="Banku and Tilapia" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Banku &amp; Tilapia</h4>
                        <p>Fermented perfection</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gob3 -->
        <div class="gallery-item" data-category="rice" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/gob3.JPEG.jpg', 'Gob3', 'A beloved Ghanaian street-food staple — red red stew with fried plantain and black-eyed beans.')">
                <img src="assets/images/gob3.JPEG.jpg" alt="Gob3" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Gob3 (Red Red)</h4>
                        <p>Beans &amp; plantain delight</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jollof 2 -->
        <div class="gallery-item" data-category="rice" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/jollof.JPEG2.png', 'Jollof Rice Platter', 'Perfectly seasoned jollof rice, beautifully plated for your special occasion.')">
                <img src="assets/images/jollof.JPEG2.png" alt="Jollof Rice Platter" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Jollof Platter</h4>
                        <p>Event-ready perfection</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kenkey -->
        <div class="gallery-item" data-category="swallow" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/kenkey.JPEG.jpg', 'Kenkey & Fish', 'Fante kenkey with smoky grilled fish and shito — a true taste of the coast.')">
                <img src="assets/images/kenkey.JPEG.jpg" alt="Kenkey and Fish" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Kenkey &amp; Fish</h4>
                        <p>Coastal Ghanaian classic</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Anwamo -->
        <div class="gallery-item" data-category="rice" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/Anwamo.JPEG.jpg', 'Anwamo', 'Our special Anwamo dish — rich, hearty, and packed with authentic Ghanaian spices.')">
                <img src="assets/images/Anwamo.JPEG.jpg" alt="Anwamo" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Anwamo</h4>
                        <p>Hearty &amp; authentic</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event spread -->
        <div class="gallery-item" data-category="events" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/jollof.JPEG4.png', 'Event Catering Setup', 'A beautifully arranged catering display from one of our premier corporate events.')">
                <img src="assets/images/jollof.JPEG4.png" alt="Event Catering Setup" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Event Setup</h4>
                        <p>Corporate catering display</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jollof 5 -->
        <div class="gallery-item" data-category="events" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/jollof.JPEG5.png', 'Grand Feast', 'A grand catering spread for a wedding reception — every dish was a masterpiece.')">
                <img src="assets/images/jollof.JPEG5.png" alt="Grand Feast" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Grand Feast</h4>
                        <p>Wedding reception spread</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jollof 6 -->
        <div class="gallery-item" data-category="events" style="break-inside: avoid; margin-bottom: 1.25rem;">
            <div class="gallery-card" onclick="openLightbox('assets/images/jollof.JPEG6.png', 'Outdoor Buffet', 'Our outdoor buffet setup — vibrant, fresh, and always crowd-pleasing.')">
                <img src="assets/images/jollof.JPEG6.png" alt="Outdoor Buffet" class="gallery-img">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Outdoor Buffet</h4>
                        <p>Open-air catering</p>
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- No results message -->
    <p id="no-results" style="display:none; text-align:center; color:#888; margin-top: 2rem; font-size: 1rem;">
        No items in this category yet. Check back soon!
    </p>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" style="
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 2rem;
" onclick="closeLightboxOnBg(event)">
    <div style="max-width: 850px; width: 100%; position: relative;" onclick="event.stopPropagation()">
        <button onclick="closeLightbox()" style="
            position: absolute;
            top: -1.5rem;
            right: -1.5rem;
            background: var(--accent-gold);
            border: none;
            border-radius: 50%;
            width: 40px; height: 40px;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: #000;
            font-weight: bold;
            z-index: 10;
        " aria-label="Close">&times;</button>
        <img id="lightbox-img" src="" alt="" style="width: 100%; border-radius: 16px; max-height: 70vh; object-fit: cover; display: block;">
        <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(12px); border-radius: 0 0 16px 16px; padding: 1.25rem 1.5rem;">
            <h3 id="lightbox-title" style="color: #fff; margin-bottom: 0.25rem;"></h3>
            <p id="lightbox-desc" style="color: rgba(255,255,255,0.75); font-size: 0.95rem;"></p>
        </div>
    </div>
</div>

<!-- CTA -->
<section class="section-padding">
    <div class="glass-card" style="max-width: 650px; margin: 0 auto; text-align: center; padding: 3rem;">
        <i class="fa-solid fa-calendar-check" style="font-size: 2.5rem; color: var(--accent-gold); margin-bottom: 1rem; display: block;"></i>
        <h2 style="color: var(--primary-burgundy); margin-bottom: 0.75rem;">Love What You See?</h2>
        <p style="color: #555; margin-bottom: 2rem; line-height: 1.7;">
            Let us create this experience for your next event. Book a catering service or order from our menu today.
        </p>
        <div class="hero-actions">
            <a href="book-catering.php" class="btn-primary">Book Catering</a>
            <a href="menu.php" class="btn-primary btn-secondary">View Full Menu</a>
        </div>
    </div>
</section>

<style>
.gallery-card {
    position: relative;
    overflow: hidden;
    border-radius: 14px;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(120,88,30,0.14);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.gallery-card:hover {
    transform: scale(1.02);
    box-shadow: 0 8px 32px rgba(120,88,30,0.28);
}
.gallery-img {
    width: 100%;
    display: block;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.gallery-card:hover .gallery-img {
    transform: scale(1.06);
}
.gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(58,44,26,0.85) 0%, rgba(58,44,26,0.1) 60%, transparent 100%);
    opacity: 0;
    transition: opacity 0.35s ease;
    display: flex;
    align-items: flex-end;
    padding: 1.25rem;
}
.gallery-card:hover .gallery-overlay {
    opacity: 1;
}
.gallery-info h4 {
    color: #fff;
    font-size: 1rem;
    margin-bottom: 0.2rem;
}
.gallery-info p {
    color: rgba(255,255,255,0.75);
    font-size: 0.82rem;
    margin-bottom: 0.5rem;
}
.gallery-info .fa-magnifying-glass-plus {
    color: var(--accent-gold);
    font-size: 1.1rem;
}
.gallery-filter-btn {
    background: rgba(255,255,255,0.6);
    border: 1px solid rgba(120,88,30,0.2);
    border-radius: 30px;
    padding: 0.5rem 1.4rem;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--primary-burgundy);
    backdrop-filter: blur(8px);
    transition: all 0.25s ease;
}
.gallery-filter-btn:hover,
.gallery-filter-btn.active {
    background: var(--primary-burgundy);
    color: #fff;
    border-color: var(--primary-burgundy);
}
.gallery-item {
    transition: opacity 0.3s ease, transform 0.3s ease;
}
.gallery-item.hidden {
    display: none;
}
#lightbox {
    animation: fadeIn 0.25s ease;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@media (max-width: 768px) {
    #gallery-grid { columns: 2; }
}
@media (max-width: 480px) {
    #gallery-grid { columns: 1; }
}
</style>

<script>
function filterGallery(category, btn) {
    // Update active button
    document.querySelectorAll('.gallery-filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const items = document.querySelectorAll('.gallery-item');
    let visible = 0;
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.classList.remove('hidden');
            visible++;
        } else {
            item.classList.add('hidden');
        }
    });
    document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
}

function openLightbox(src, title, desc) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-title').textContent = title;
    document.getElementById('lightbox-desc').textContent = desc;
    const lb = document.getElementById('lightbox');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}

function closeLightboxOnBg(e) {
    if (e.target === document.getElementById('lightbox')) closeLightbox();
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeLightbox();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
