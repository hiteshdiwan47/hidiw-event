</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Event Management System. Developed by Hitesh Diwan.</p>
        <div class="social-links">
            <a href="hhttps://linkedin.com/in/hitesh-diwan-bb307531b/" target="_blank">LinkedIn</a> |
            <a href="https://github.com/hiteshdiwan47" target="_blank">Github</a> |
            <a href="https://instagram.com/hiteshdwnoffi47/" target="_blank">Instagram</a> |
            <a href="https://x.com/hiteshdiwan01/" target="_blank">Twitter</a> |
             <a href="#" target="_blank">Facebook</a>
        </div>
    </div>
</footer>

<!-- Simple CSS -->
<style>
.site-footer {
    background-color: #071231ff; /* Footer background */
    color: #ffffffff;
    padding: 20px;
    text-align: center;
    font-size: 14px;
}

.site-footer .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.site-footer p {
    margin: 0;
    margin-bottom: 10px;
}

.social-links a {
    color: #fff;
    text-decoration: none;
    margin: 0 5px;
    transition: color 0.3s;
}

.social-links a:hover {
    color: #2ecc71; /* Hover color */
}

/* Responsive */
@media (max-width: 768px) {
    .site-footer {
        font-size: 13px;
        padding: 15px 10px;
    }

    .social-links {
        font-size: 12px;
    }
}
</style>

</body>
</html>
