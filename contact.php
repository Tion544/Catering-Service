<?php
// contact.php
require_once __DIR__ . '/includes/header.php';
?>

<section class="section-padding">
    <h2 class="section-title">Get in Touch</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto;">
        
        <!-- Contact Information Glass Card -->
        <div class="glass-card">
            <h3 style="color: var(--primary-burgundy); margin-bottom: 1.5rem;">Contact Information</h3>
            
            <p style="margin-bottom: 1rem;">
                <i class="fa-solid fa-location-dot" style="color: var(--primary-burgundy); margin-right: 0.5rem;"></i>
                Accra, Ghana
            </p>
            <p style="margin-bottom: 1rem;">
                <i class="fa-solid fa-phone" style="color: var(--primary-burgundy); margin-right: 0.5rem;"></i>
                +233 59 686 4929
            </p>
            <p style="margin-bottom: 1rem;">
                <i class="fa-solid fa-envelope" style="color: var(--primary-burgundy); margin-right: 0.5rem;"></i>
                info@adehye.com
            </p>
            <p style="margin-bottom: 1.5rem;">
                <i class="fa-solid fa-clock" style="color: var(--primary-burgundy); margin-right: 0.5rem;"></i>
                Mon - Sat: 8:00 AM - 9:00 PM
            </p>

            <h4 style="color: var(--primary-burgundy); margin-bottom: 0.5rem;">Follow Us</h4>
            <div style="display: flex; gap: 1rem; font-size: 1.5rem;">
                <a href="#" style="color: var(--primary-burgundy);"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" style="color: var(--primary-burgundy);"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" style="color: var(--primary-burgundy);"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>

        <!-- Enquiry Form Glass Card -->
        <div class="glass-card">
            <h3 style="color: var(--primary-burgundy); margin-bottom: 1.5rem;">Send Us a Message</h3>

            <form action="actions/process_enquiry.php" method="POST">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="form-control" required placeholder="John Doe">
                </div>

                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="john@example.com">
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-control" placeholder="General Enquiry">
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="4" required placeholder="Write your message here..."></textarea>
                </div>

                <button type="submit" class="btn-primary btn-block">Send Message</button>
            </form>
        </div>

    </div>

    <!-- Live Location Map -->
<div class="glass-card" style="max-width: 1000px; margin: 2rem auto 0; padding: 1.25rem;">
    <h3 style="color: var(--primary-burgundy); margin-bottom: 1rem;">
        <i class="fa-solid fa-map-location-dot" style="margin-right: 0.5rem;"></i>Find Us
    </h3>
    <div id="contactMap" style="width: 100%; height: 380px; border-radius: 14px; overflow: hidden;"></div>
    <p id="mapDistanceNote" style="margin-top: 0.75rem; font-size: 0.9rem; color: var(--text-body);">Detecting your location…</p>
</div>
</section>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(function () {
    var mapEl = document.getElementById('contactMap');
    if (!mapEl || typeof L === 'undefined') return;

    // Adehye Catering Services — Accra, Ghana. Update to your exact location.
    var lat = 5.6037, lng = -0.1870;

    var map = L.map('contactMap').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<strong>Adehye Catering Services</strong><br>Accra, Ghana')
        .openPopup();

    // Try to detect the visitor's live location and plot it on the same map.
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (pos) {
            var userLat = pos.coords.latitude;
            var userLng = pos.coords.longitude;

            var youIcon = L.divIcon({
                className: 'you-are-here-marker',
                html: '<div style="width:16px;height:16px;background:#4285F4;border:3px solid #fff;border-radius:50%;box-shadow:0 0 0 4px rgba(66,133,244,0.3);"></div>',
                iconSize: [16, 16]
            });

            L.marker([userLat, userLng], { icon: youIcon }).addTo(map)
                .bindPopup('<strong>Your Location</strong>');

            var group = L.featureGroup([
                L.marker([lat, lng]),
                L.marker([userLat, userLng])
            ]);
            map.fitBounds(group.getBounds().pad(0.3));

            var distanceKm = (map.distance([lat, lng], [userLat, userLng]) / 1000).toFixed(1);
            var distNote = document.getElementById('mapDistanceNote');
            if (distNote) {
                distNote.textContent = 'You are approximately ' + distanceKm + ' km from us.';
            }
        }, function () {
            // Permission denied or unavailable — silently keep the business-only map.
            var distNote = document.getElementById('mapDistanceNote');
            if (distNote) {
                distNote.textContent = 'Enable location access in your browser to see the distance from you to us.';
            }
        });
    }
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>