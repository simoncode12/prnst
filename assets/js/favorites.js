// /assets/js/favorites.js

document.addEventListener('DOMContentLoaded', () => {
    const favoriteButtons = document.querySelectorAll('.favorite-btn');

    // Fungsi untuk mendapatkan daftar ID favorit dari localStorage
    const getFavorites = () => {
        const favorites = localStorage.getItem('favorite_videos');
        return favorites ? JSON.parse(favorites) : [];
    };

    // Fungsi untuk menyimpan daftar ID favorit ke localStorage
    const saveFavorites = (favorites) => {
        localStorage.setItem('favorite_videos', JSON.stringify(favorites));
    };

    // Fungsi untuk menambah/menghapus video dari favorit
    const toggleFavorite = (videoId) => {
        let favorites = getFavorites();
        const videoIdInt = parseInt(videoId, 10);

        if (favorites.includes(videoIdInt)) {
            // Jika sudah ada, hapus
            favorites = favorites.filter(id => id !== videoIdInt);
        } else {
            // Jika belum ada, tambahkan
            favorites.push(videoIdInt);
        }
        saveFavorites(favorites);
        updateButtonUI(videoId); // Perbarui tampilan tombol yang diklik
    };

    // Fungsi untuk memperbarui tampilan satu tombol
    const updateButtonUI = (videoId) => {
        const button = document.querySelector(`.favorite-btn[data-video-id="${videoId}"]`);
        if (button) {
            let favorites = getFavorites();
            const icon = button.querySelector('i');
            if (favorites.includes(parseInt(videoId, 10))) {
                icon.classList.remove('far'); // Ikon garis luar
                icon.classList.add('fas', 'text-danger');   // Ikon penuh, warna merah
            } else {
                icon.classList.remove('fas', 'text-danger');
                icon.classList.add('far');
            }
        }
    };
    
    // Fungsi untuk memperbarui semua tombol yang terlihat saat halaman dimuat
    const updateAllVisibleButtons = () => {
        favoriteButtons.forEach(button => {
            const videoId = button.dataset.videoId;
            updateButtonUI(videoId);
        });
    };

    // Tambahkan event listener ke setiap tombol
    favoriteButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault(); // Mencegah link di card ikut ter-klik
            e.stopPropagation(); // Mencegah event bubbling
            const videoId = button.dataset.videoId;
            toggleFavorite(videoId);
        });
    });

    // Panggil fungsi pembaruan saat halaman pertama kali dimuat
    updateAllVisibleButtons();
});