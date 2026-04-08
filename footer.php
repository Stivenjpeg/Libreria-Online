
<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-book-open me-2"></i>Librería Online</h5>
                <p style="font-size:0.9rem;">Tu portal de libros favorito. Descubre autores, títulos y géneros de todo tipo.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Navegación</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php"><i class="fas fa-chevron-right me-1"></i>Inicio</a></li>
                    <li><a href="libros.php"><i class="fas fa-chevron-right me-1"></i>Libros</a></li>
                    <li><a href="autores.php"><i class="fas fa-chevron-right me-1"></i>Autores</a></li>
                    <li><a href="contacto.php"><i class="fas fa-chevron-right me-1"></i>Contacto</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Contáctanos</h5>
                <p style="font-size:0.9rem;">
                    <i class="fas fa-envelope me-2" style="color:var(--dorado)"></i>info@libreria.com<br>
                    <i class="fas fa-phone me-2" style="color:var(--dorado)"></i>+1 (809) 000-0000<br>
                    <i class="fas fa-map-marker-alt me-2" style="color:var(--dorado)"></i>Santo Domingo, RD
                </p>
            </div>
        </div>
        <hr class="footer-divider">
        <p class="footer-copy text-center mb-0">
            &copy; <?php echo date('Y'); ?> Librería Online &mdash; Keylin S. Rosario &mdash; ITLA &mdash; Programación Web
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Animación de entrada para las cards
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.card, .autor-card, .form-card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = entry.target.style.transform || 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });

    // Búsqueda en tiempo real (libros y autores)
    const searchInput = document.getElementById('busqueda');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const filtro = this.value.toLowerCase();
            document.querySelectorAll('.item-buscable').forEach(item => {
                const texto = item.textContent.toLowerCase();
                item.closest('.col-md-4, .col-md-6, tr') ?
                    (item.closest('.col-md-4, .col-md-6, tr').style.display = texto.includes(filtro) ? '' : 'none') : null;
            });
        });
    }
});
</script>
</body>
</html>
