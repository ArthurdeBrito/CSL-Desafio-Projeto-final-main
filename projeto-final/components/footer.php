    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <i class="fas fa-bolt"></i>
                        <span>ESPORTS<span class="text-red">NEWS</span></span>
                    </div>
                    <p class="footer-desc">Seu portal definitivo de notícias sobre o cenário competitivo de esports. Cobrindo os maiores campeonatos e times do mundo.</p>
                </div>

                <div class="footer-col">
                    <h4>Categorias</h4>
                    <ul class="footer-links">
                        <?php
                        $footer_cats = $categorias_nav ?? [];
                        foreach ($footer_cats as $cat): ?>
                            <li><a href="/projeto-final/categoria.php?slug=<?= htmlspecialchars($cat['slug']) ?>">
                                <?= htmlspecialchars($cat['nome']) ?>
                            </a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Links</h4>
                    <ul class="footer-links">
                        <li><a href="/projeto-final/">Início</a></li>
                        <li><a href="/projeto-final/login.php">Login</a></li>
                        <li><a href="/projeto-final/registro.php">Cadastro</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Redes Sociais</h4>
                    <div class="footer-social">
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" title="Discord"><i class="fab fa-discord"></i></a>
                        <a href="#" title="Twitch"><i class="fab fa-twitch"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> ESPORTS NEWS. Todos os direitos reservados. Projeto acadêmico.</p>
            </div>
        </div>
    </footer>

    <script src="/projeto-final/assets/js/main.js"></script>
</body>
</html>
