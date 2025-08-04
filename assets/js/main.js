document.addEventListener('DOMContentLoaded', function () {
    
    // --- DARK MODE TOGGLE ---
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    const applyDarkMode = (isDark) => {
        if (isDark) {
            body.classList.add('dark-mode');
            if (darkModeToggle) {
                darkModeToggle.innerHTML = '<i class="bi bi-sun-fill"></i>';
            }
        } else {
            body.classList.remove('dark-mode');
            if (darkModeToggle) {
                darkModeToggle.innerHTML = '<i class="bi bi-moon-stars-fill"></i>';
            }
        }
    };

    let isDarkMode = localStorage.getItem('darkMode') === 'true';
    applyDarkMode(isDarkMode);

    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', () => {
            isDarkMode = !isDarkMode;
            localStorage.setItem('darkMode', isDarkMode);
            applyDarkMode(isDarkMode);
        });
    }

    // --- FAVORITE SYSTEM ---
    const favoriteButtons = document.querySelectorAll('.favorite-btn');
    let favorites = JSON.parse(localStorage.getItem('favorites')) || [];

    const updateFavoriteButton = (button) => {
        const videoId = button.dataset.videoId;
        if (favorites.includes(String(videoId))) { // Pastikan perbandingan string
            button.classList.add('is-favorite');
            button.innerHTML = '<i class="bi bi-heart-fill"></i> Favorited';
        } else {
            button.classList.remove('is-favorite');
            button.innerHTML = '<i class="bi bi-heart-fill"></i> Favorite';
        }
    };
    
    favoriteButtons.forEach(button => {
        updateFavoriteButton(button);
        button.addEventListener('click', () => {
            const videoId = button.dataset.videoId;
            const index = favorites.indexOf(String(videoId));
            if (index > -1) {
                favorites.splice(index, 1);
            } else {
                favorites.push(String(videoId));
            }
            localStorage.setItem('favorites', JSON.stringify(favorites));
            updateFavoriteButton(button);
        });
    });

    // --- EMBED CODE SELECT ON CLICK ---
    const embedCodeTextarea = document.querySelector('textarea[readonly]');
    if(embedCodeTextarea) {
        embedCodeTextarea.addEventListener('click', () => {
            embedCodeTextarea.select();
        });
    }

    // --- HOVER TRAILER (DENGAN OPSI ON/OFF DARI ADMIN) ---
    const trailersEnabled = document.body.dataset.trailersEnabled === '1';

    if (trailersEnabled) {
        let hoverTimer;
        let currentlyHovered = null;

        function playTrailer(container) {
            const poster = container.querySelector('.video-poster');
            const preview = container.querySelector('.video-preview');
            const videoUrl = container.dataset.videoUrl;

            hoverTimer = setTimeout(() => {
                if (videoUrl && preview) {
                    preview.src = videoUrl;
                    preview.play().catch(e => {});
                    if(poster) poster.style.display = 'none';
                    preview.style.display = 'block';
                }
            }, 500);
        }

        function stopTrailer(container) {
            if (!container) return;
            const poster = container.querySelector('.video-poster');
            const preview = container.querySelector('.video-preview');
            
            clearTimeout(hoverTimer);
            if (preview) {
                preview.pause();
                preview.currentTime = 0;
                preview.removeAttribute('src');
                if(poster) poster.style.display = 'block';
                preview.style.display = 'none';
            }
        }

        document.body.addEventListener('mouseover', function(event) {
            const container = event.target.closest('.video-thumbnail-container');
            if (container && container !== currentlyHovered) {
                stopTrailer(currentlyHovered);
                currentlyHovered = container;
                playTrailer(container);
            }
        });

        document.body.addEventListener('mouseout', function(event) {
            const container = event.target.closest('.video-thumbnail-container');
            if (container && container === currentlyHovered) {
                stopTrailer(container);
                currentlyHovered = null;
            }
        });
    }
});
