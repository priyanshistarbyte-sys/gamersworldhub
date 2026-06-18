<div id="banner-ad" style="height:250px;text-align:center;margin:20px 0"></div>
        <script>
            googletag.cmd.push(() => { googletag.display("banner-ad"); });
        </script>

        <footer class="site-footer">
            <div class="footer-grid">

                <div>
                    <a href="<?php echo $ROOT_URL; ?>index.php" class="footer-brand">
                        <div class="footer-logo">🎮</div>
                        <span class="footer-title">GamersWorldHub</span>
                    </a>
                    <p class="footer-desc">Your ultimate gaming hub. Hundreds of free games, instant access, no downloads. Play now!</p>
                    <div style="display:flex;gap:12px">
                        <a href="#" class="social-icon">f</a>
                        <a href="#" class="social-icon">𝕏</a>
                        <a href="#" class="social-icon">📷</a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php">Home</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php#categories">Games</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php#about">About</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="<?php echo $ROOT_URL; ?>privacy.php">Privacy Policy</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>terms.php">Terms of Service</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>disclaimer.php">Disclaimer</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Contact</h4>
                    <div style="display:flex;flex-direction:column;gap:12px">
                        <div style="display:flex;align-items:center;gap:10px"><span style="color:var(--primary)">✉️</span><span style="color:var(--muted)">support@gamersworldhub.com</span></div>
                        <div style="display:flex;align-items:center;gap:10px"><span style="color:var(--accent)">⏰</span><span style="color:var(--muted)">24/7 Support</span></div>
                        <div style="display:flex;align-items:center;gap:10px"><span style="color:var(--primary)">🌍</span><span style="color:var(--muted)">Worldwide Access</span></div>
                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 GamersWorldHub. All rights reserved. Play smart, play safe.</p>
                <div style="display:flex;gap:18px;flex-wrap:wrap">
                    <a href="<?php echo $ROOT_URL; ?>privacy.php">Privacy</a>
                    <a href="<?php echo $ROOT_URL; ?>terms.php">Terms</a>
                    <a href="<?php echo $ROOT_URL; ?>disclaimer.php">Disclaimer</a>
                </div>
            </div>
        </footer>

    </div><!-- closes the <div> opened in header.php -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            $('#mobile-menu-btn').on('click', function() {
                $('#mobile-menu').toggleClass('open');
            });

            // Search – sync both inputs and trigger render
            $('input[placeholder*="Search"]').on('input', function() {
                searchTerm = $(this).val().toLowerCase();
                // Keep both search inputs in sync
                $('input[placeholder*="Search"]').not(this).val($(this).val());
                if (typeof renderGames === 'function') renderGames();
            });

            // Category filter
            $('[data-category]').on('click', function() {
                $('[data-category]').removeClass('active');
                $(this).addClass('active');
                if (typeof renderGames === 'function') {
                    currentCategory = $(this).data('category');
                    displayedGames = 12;
                    renderGames();
                }
            });
        });
    </script>
    <script>
        googletag.cmd.push(() => { googletag.display(anchorSlot); });
    </script>

    <script>
        let games = [];
        let favorites = JSON.parse(localStorage.getItem('gwh_favorites')) || [];
        let displayedGames = 12;
        let currentCategory = 'all';
        let searchTerm = '';

        async function loadGames() {
            try {
                const response = await fetch(ROOT_URL + 'data.json');
                const gameData = await response.json();
                games = gameData.map((game, index) => ({
                    id: index + 1,
                    title: game.name.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()),
                    category: game.category.split(',')[0].trim(),
                    image: ROOT_URL + game.img,
                    rating: (Math.random() * 1.5 + 3.5).toFixed(1),
                    players: Math.floor(Math.random() * 2000 + 100),
                    featured: game.category.includes('popular'),
                    isNew: Math.random() > 0.7,
                    url: ROOT_URL + game.url
                }));
                renderGames();
            } catch (error) {
                console.error('Error loading games:', error);
                const grid = document.getElementById('games-grid');
                if (grid) grid.innerHTML = '<p style="color:var(--muted);text-align:center;grid-column:1/-1;padding:40px 0">Games loading soon — stay tuned! 🎮</p>';
            }
        }

        function renderGames() {
            const gamesGrid = document.getElementById('games-grid');
            if (!gamesGrid) return;

            let filtered = games.filter(game => {
                const matchCat = currentCategory === 'all' || game.category === currentCategory;
                const matchSearch = searchTerm === '' || game.title.toLowerCase().includes(searchTerm);
                return matchCat && matchSearch;
            });

            filtered.sort((a, b) => b.rating - a.rating);
            const toShow = filtered.slice(0, displayedGames);

            if (toShow.length === 0) {
                gamesGrid.innerHTML = '<p style="color:var(--muted);text-align:center;grid-column:1/-1;padding:40px 0">No games found. Try a different search or category.</p>';
                return;
            }

            gamesGrid.innerHTML = toShow.map(game => `
                <div class="game-card" onclick="window.open('${game.url}', '_blank')">
                    <div style="position:relative;overflow:hidden">
                        <img src="${game.image}" alt="${game.title}" class="card-img" loading="lazy">
                        <div style="position:absolute;top:10px;left:10px;display:flex;gap:6px">
                            ${game.isNew ? '<span class="badge-new">New</span>' : ''}
                            ${game.featured ? '<span class="badge-top">⭐ Top</span>' : ''}
                        </div>
                    </div>
                    <div style="padding:14px">
                        <h3 style="font-size:0.9rem;font-weight:700;color:#f1f5f9;margin-bottom:8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${game.title}</h3>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                            <span style="color:#fbbf24;font-size:0.8rem;font-weight:600">★ ${game.rating}</span>
                            <span style="color:#6b7280;font-size:0.75rem">${game.players.toLocaleString()} plays</span>
                        </div>
                        <button class="play-btn">▶ Play Now</button>
                    </div>
                </div>
            `).join('');
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadGames();
            const loadMoreBtn = document.getElementById('load-more');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    displayedGames += 8;
                    renderGames();
                });
            }
        });
    </script>

</body>
</html>