<?php session_start(); // HARUS paling atas dan hanya sekali

// cek apakah belum login
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Film Modern & Lengkap</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style_index.css"> 
</head>
<body>
    <div class="menu-toggle"><i class="fas fa-bars"></i></div>

<!-- Navbar login/profil -->
<div class="top-nav">
    <?php if (isset($_SESSION['username'])): ?>
        <a href="profil.php" class="top-btn">Profil</a>
        <a href="logout.php" class="top-btn">Logout</a>
    <?php else: ?>
        <a href="login.html" class="top-btn">Login</a>
    <?php endif; ?>
</div>

<!-- Sidebar kamu tetap ada -->
<nav class="sidebar" id="sidebar">
    <ul>
        <li><a href="#" class="nav-link active" data-target="home-page"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="#" class="nav-link" data-target="histori-page"><i class="fas fa-history"></i> Histori</a></li> 
        <li><a href="#" class="nav-link" data-target="bookmark-page"><i class="fas fa-bookmark"></i> Bookmark</a></li>
    </ul>
</nav>

    <div class="container main-content" id="home-page">
        <header class="header">
            <h1>🎬 FILM 🎥</h1>
        </header>

        <div class="search-container">
            <input type="text" id="movieSearch" onkeyup="filterMovies()" placeholder="Cari film berdasarkan judul, genre, atau sinopsis...">
        </div>

        <div class="genre-filter-container">
            <button class="genre-button active" data-genre="Semua" onclick="handleGenreClick(this)">Semua</button>
            <button class="genre-button" data-genre="Komedi" onclick="handleGenreClick(this)">Komedi</button>
            <button class="genre-button" data-genre="Aksi" onclick="handleGenreClick(this)">Aksi</button>
            <button class="genre-button" data-genre="Romantis" onclick="handleGenreClick(this)">Romantis</button>
            <button class="genre-button" data-genre="Horor" onclick="handleGenreClick(this)">Horor</button>
            <button class="genre-button" data-genre="Kartun" onclick="handleGenreClick(this)">Kartun</button>
            <button class="genre-button" data-genre="Drama" onclick="handleGenreClick(this)">Drama</button>
        </div>

        <section class="movie-section">
            <h2 class="section-title">Daftar Film</h2>
            <div class="movie-grid" id="movieGrid">
                
                <div class="movie-card" data-video-src="goyang.mp4" data-id="kapal-goyang-kapten">
                    <div class="movie-info">
                        <img src="goyang.jpeg" alt="Poster Kapal Goyang Kapten">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 8,0</span>
                            <span class="genre-tag">Komedi</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Kapal Goyang Kapten</h3>
                            <p>Film komedi tentang perompak gagal dalam operasi pembajakan</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="goyang.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="bukit.mp4" data-id="pengepungan-di-bukit-duri">
                    <div class="movie-info">
                        <img src="bukit.jpeg" alt="Poster Pengepungan Di Bukit Duri">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,5</span>
                            <span class="genre-tag">Aksi</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Pengepungan Di Bukit Duri</h3>
                            <p>Guru yang mencari keponakannya di sekolah yang penuh kekerasan dan konflik</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="bukit.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="dilan.mp4" data-id="dilan">
                    <div class="movie-info">
                        <img src="dilan.jpeg" alt="Poster Dilan">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 8,0</span>
                            <span class="genre-tag">Romantis</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Dilan</h3>
                            <p>Kisah Cinta SMA, Dilan si Panglima Motor.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="dilan.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="magrib.mp4" data-id="waktu-magrib">
                    <div class="movie-info">
                        <img src="waktu.jpeg" alt="Poster Waktu Magrib">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,4</span>
                            <span class="genre-tag">Horor</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Waktu Magrib</h3>
                            <p>Larangan untuk anak anak agar tidak bermain saat waktu magrib.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="magrib.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="terrifier.mp4" data-id="terrifier">
                    <div class="movie-info">
                        <img src="badut.jpeg" alt="Poster Terrifier">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,1</span>
                            <span class="genre-tag">Horor</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Terrifier</h3>
                            <p>Iblis yang menjelma menjadi badut brutal/psikopat.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="terrifier.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="cemara.mp4" data-id="keluarga-cemara-2">
                    <div class="movie-info">
                        <img src="cemara.jpeg" alt="Poster Keluarga Cemara 2">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,3</span>
                            <span class="genre-tag">Drama</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Keluarga Cemara 2</h3>
                            <p>Kebersamaan, kesederhanaan, cinta, perjuangan, kehangatan, harapan, persahabatan, pengorbanan, keluarga, bahagia.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="cemara.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="agak.mp4" data-id="agak-laen">
                    <div class="movie-info">
                        <img src="agak.jpeg" alt="Poster Agak Laen">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,4</span>
                            <span class="genre-tag">Komedi</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Agak Laen</h3>
                            <p>Empat sahabat tutupi kecelakaan, rahasia berubah jadi horor komedi.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="agak.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="jumbo.mp4" data-id="jumbo">
                    <div class="movie-info">
                        <img src="jumbo.jpeg" alt="Poster Jumbo">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,5</span>
                            <span class="genre-tag">Kartun</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Jumbo</h3>
                            <p>Animasi petualangan Indonesia spektakuler, penuh imajinasi dan menyentuh hati.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="jumbo.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="ugal.mp4" data-id="security-ugal-ugalan">
                    <div class="movie-info">
                        <img src="ugal.jpeg" alt="Poster Security Ugal Ugalan">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,3</span>
                            <span class="genre-tag">Komedi</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Security Ugal Ugalan</h3>
                            <p>Film komedi dimana yang berperan yaitu para security yang sangat amat kocak,jadinya disebut ugal ugalan.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="ugal.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="pertaruhan.mp4" data-id="pertaruhan">
                    <div class="movie-info">
                        <img src="pertaruhan.jpeg" alt="Poster Pertaruhan">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,3</span>
                            <span class="genre-tag">Aksi</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Pertaruhan</h3>
                            <p>Keluarga, utang, judi, perjuangan, konflik, kriminal, persaudaraan, pengorbanan, dendam, pilihan.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="per.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="toy.mp4" data-id="toy-storie-3">
                    <div class="movie-info">
                        <img src="toy.jpeg" alt="Poster Ratatouille">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,3</span>
                            <span class="genre-tag">Kartun</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Toy Storie 3</h3>
                            <p>Para mainan yang bisa hidup.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="toy.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="teteh.mp4" data-id="rumah-teteh">
                    <div class="movie-info">
                        <img src="teteh.jpeg" alt="Poster Siksa Kubur">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,2</span>
                            <span class="genre-tag">Horor</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Rumah Teteh</h3>
                            <p>Kehadiran wanita misterius bernama Helena memicu teror mistis yang semakin intens.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="teteh.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="dear.mp4" data-id="dear-nathan">
                    <div class="movie-info">
                        <img src="dear.jpeg" alt="Poster Siksa Kubur">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,1</span>
                            <span class="genre-tag">Romantis</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Dear nathan</h3>
                            <p>Kisah asmara remaja penuh emosi, persahabatan, dan perjuangan hati.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>

                <div class="movie-card" data-video-src="ananta.mp4" data-id="ananta">
                    <div class="movie-info">
                        <img src="ananta.jpeg" alt="Poster Siksa Kubur">
                        <div class="badges">
                            <span class="rating"><i class="fas fa-star"></i> 7,0</span>
                            <span class="genre-tag">Romantis</span>
                        </div>
                        <div class="poster-overlay"></div>
                        <div class="movie-content">
                            <h3>Ananta</h3>
                            <p>Film Ananta menceritakan remaja antisosial berubah karena persahabatan dan cinta segitiga.</p>
                        </div>
                        <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                        <a href ="ananta.mp4" class="watch-button">Tonton Sekarang</a>
                        <button class="bookmark-btn"><i class="far fa-bookmark"></i></button>
                    </div>
                    <div class="movie-player"></div>
                </div>
            </div>
        </section>
    </div>

    <div class="container bookmark-page" id="bookmark-page" style="display: none;">
        <header class="header">
            <h1>🔖 Bookmark Film Saya</h1>
        </header>
        <div class="movie-grid" id="bookmarkGrid">
            <div class="empty-state">Anda belum menambahkan film ke bookmark.</div>
        </div>
    </div>
    
    <div class="container main-content" id="histori-page" style="display: none;">
        <header class="header">
            <h1>⌛ Histori Tontonan 📺</h1>
        </header>

        <button id="clearHistoryBtn" class="clear-history-btn">
          <i class="fas fa-trash"></i> Hapus Semua Histori
        </button>

        <div class="movie-grid" id="historyGrid"></div>
        <p id="emptyHistory" class="empty-state" style="display:none;">
          Belum ada film yang tercatat di histori tontonan Anda.
        </p>
    </div>

    <script>
        // DEFISINI ELEMENT BARU
        const menuToggle = document.querySelector(".menu-toggle");
        const sidebar = document.getElementById("sidebar");
        const homePage = document.getElementById('home-page');
        const bookmarkPage = document.getElementById('bookmark-page');
        const historiPage = document.getElementById('histori-page'); 
        const navLinks = document.querySelectorAll('.nav-link');
        const movieCardsHome = document.querySelectorAll('#home-page .movie-card');

        const historyGrid = document.getElementById('historyGrid'); 
        const emptyStateHistory = document.getElementById('emptyHistory'); 
        const clearBtn = document.getElementById('clearHistoryBtn'); 

        // Semua kontainer halaman
        const allPages = [homePage, bookmarkPage, historiPage];

        // --- Fungsionalitas Navigasi ---
        
        // Menangani sidebar
        menuToggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });
        
        // Menangani navigasi (pindah halaman) - DIPERBAIKI
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetPageId = link.dataset.target;
                
                // 1. Kelola kelas aktif di sidebar
                navLinks.forEach(nav => nav.classList.remove('active'));
                link.classList.add('active');

                // 2. Tampilkan/Sembunyikan Halaman
                allPages.forEach(page => {
                    if (page) { 
                        page.style.display = (page.id === targetPageId) ? 'block' : 'none';
                    }
                });

                // 3. Panggil fungsi inisialisasi untuk halaman yang aktif
                if (targetPageId === 'home-page') {
                    filterMovies(); 
                    loadBookmarks(); 
                } else if (targetPageId === 'bookmark-page') {
                    loadBookmarks(); 
                } else if (targetPageId === 'histori-page') {
                    loadHistory(); 
                }
            });
        });

        // --- Fungsionalitas Histori BARU ---

        function loadHistory() {
            if (!historyGrid) return; 
            
            const history = JSON.parse(localStorage.getItem('movieHistory')) || [];
            historyGrid.innerHTML = '';

            if (history.length === 0) {
                emptyStateHistory.style.display = 'block';
                clearBtn.style.display = 'none';
                return;
            }

            emptyStateHistory.style.display = 'none';
            clearBtn.style.display = 'block';

            history.forEach(movie => {
                const cardHTML = `
                    <div class="movie-card" data-id="${movie.id}" data-video-src="${movie.videoSrc}">
                      <div class="movie-info">
                          <img src="${movie.poster}" alt="Poster ${movie.title}">
                          <div class="badges">
                              <span class="rating"><i class="fas fa-star"></i> ${movie.rating || 'N/A'}</span>
                              <span class="genre-tag">${movie.genre}</span>
                          </div>
                          <div class="poster-overlay"></div>
                          <div class="movie-content">
                              <h3>${movie.title}</h3>
                              <p>Genre: ${movie.genre}</p>
                              <p style="font-size:0.85em;color:#aaa;">
                                Terakhir ditonton: ${Math.floor(movie.progress/60)}m ${Math.floor(movie.progress%60)}s
                              </p>
                          </div>
                          <button class="watch-button" onclick="playVideo(this)">Lanjutkan Tontonan</button>
                          <button class="remove-history-btn" data-movie-id="${movie.id}"><i class="fas fa-times"></i> Hapus</button>
                      </div>
                      <div class="movie-player"></div>
                    </div>
                  `;
                historyGrid.innerHTML += cardHTML;
            });

            // Tambahkan listener untuk hapus histori per item
            document.querySelectorAll('#historyGrid .remove-history-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const movieId = btn.dataset.movieId;
                    let currentHistory = JSON.parse(localStorage.getItem('movieHistory')) || [];
                    currentHistory = currentHistory.filter(h => h.id !== movieId);
                    localStorage.setItem('movieHistory', JSON.stringify(currentHistory));
                    loadHistory(); 
                    alert(`Film dihapus dari histori.`);
                });
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (confirm("Apakah Anda yakin ingin menghapus semua histori tontonan?")) {
                    localStorage.removeItem('movieHistory');
                    loadHistory();
                }
            });
        }
        
        // Fungsi untuk menyimpan progress menonton ke Histori
        function saveProgress(movieId, title, synopsis, poster, rating, genre, videoSrc, progress) {
            let history = JSON.parse(localStorage.getItem('movieHistory')) || [];
            const movieData = { id: movieId, title, synopsis, poster, rating, genre, videoSrc, progress };
            
            const existingIndex = history.findIndex(m => m.id === movieId);
            
            if (existingIndex !== -1) {
                history[existingIndex].progress = progress; // Update progress
            } else {
                history.unshift(movieData); // Tambahkan di awal
            }

            localStorage.setItem('movieHistory', JSON.stringify(history));
        }

        // --- Fungsionalitas Play Video ---

        // Memutar video - DIPERBAIKI (Ditambahkan Logika Histori)
        function playVideo(button) {
            const card = button.closest('.movie-card');
            const videoSrc = card.dataset.videoSrc;
            const movieId = card.dataset.id;
            const playerContainer = card.querySelector('.movie-player');
            
            // Dapatkan data film (diperlukan untuk fungsi saveProgress)
            const title = card.querySelector('h3').textContent;
            const synopsis = card.querySelector('p') ? card.querySelector('p').textContent : '';
            const poster = card.querySelector('img') ? card.querySelector('img').src : '';
            const ratingElement = card.querySelector('.rating');
            const rating = ratingElement ? ratingElement.textContent.replace('★', '').trim() : ''; // Bersihkan rating
            const genreElement = card.querySelector('.genre-tag');
            const genre = genreElement ? genreElement.textContent.trim() : '';

            // Jika player sudah ada, jangan buat lagi (opsional)
            if (playerContainer.querySelector('video')) return;

            const videoElement = document.createElement('video');
            videoElement.setAttribute('src', videoSrc);
            videoElement.setAttribute('controls', '');
            videoElement.setAttribute('autoplay', '');
            
            // Cek histori untuk melanjutkan
            let history = JSON.parse(localStorage.getItem('movieHistory')) || [];
            const saved = history.find(m => m.id === movieId);
            if (saved && saved.progress > 0) {
                videoElement.currentTime = saved.progress;
            }

            // Listener untuk update progress
            videoElement.addEventListener("timeupdate", () => {
                 // Simpan progress setiap 5 detik (mengurangi I/O)
                if (Math.floor(videoElement.currentTime) % 5 === 0) {
                     saveProgress(movieId, title, synopsis, poster, rating, genre, videoSrc, videoElement.currentTime);
                }
            });
            
            videoElement.addEventListener("ended", () => {
                // Hapus dari histori jika selesai
                let currentHistory = JSON.parse(localStorage.getItem('movieHistory')) || [];
                currentHistory = currentHistory.filter(h => h.id !== movieId);
                localStorage.setItem('movieHistory', JSON.stringify(currentHistory));
            });

            const closeButton = document.createElement('button');
            closeButton.classList.add('close-btn');
            closeButton.innerHTML = '&times;';
            closeButton.onclick = (e) => {
                e.stopPropagation();
                videoElement.pause();
                saveProgress(movieId, title, synopsis, poster, rating, genre, videoSrc, videoElement.currentTime); // Simpan progress terakhir
                playerContainer.innerHTML = '';
                card.classList.remove('playing');
                // Jika di halaman histori, muat ulang untuk update progress/tombol
                if (historiPage && historiPage.style.display === 'block') {
                     loadHistory();
                }
            };

            playerContainer.innerHTML = '';
            playerContainer.appendChild(videoElement);
            playerContainer.appendChild(closeButton);
            card.classList.add('playing');
        }
        
        // --- Fungsionalitas Lainnya (tetap sama) ---

        // Menyaring film berdasarkan genre dan pencarian
        function filterMovies() {
            const filterText = document.getElementById('movieSearch').value.toLowerCase();
            const movieCards = document.querySelectorAll('#home-page .movie-card');
            const activeGenreButton = document.querySelector('.genre-button.active');
            const activeGenre = activeGenreButton ? activeGenreButton.dataset.genre : 'Semua';

            movieCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const synopsis = card.querySelector('p').textContent.toLowerCase();
                const genreTag = card.querySelector('.genre-tag').textContent.toLowerCase();
                
                const genreMatch = activeGenre === 'Semua' || genreTag.includes(activeGenre.toLowerCase());
                const searchMatch = title.includes(filterText) || synopsis.includes(filterText) || genreTag.includes(filterText);
                
                if (genreMatch && searchMatch) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Mengganti genre filter
        function handleGenreClick(clickedButton) {
            const genreButtons = document.querySelectorAll('.genre-button');
            genreButtons.forEach(button => {
                button.classList.remove('active');
            });

            clickedButton.classList.add('active');
            document.getElementById('movieSearch').value = '';
            filterMovies();
        }
        
        // Fungsionalitas Bookmark (Tidak diubah)
        function loadBookmarks() {
            const bookmarkGrid = document.getElementById('bookmarkGrid');
            const bookmarks = JSON.parse(localStorage.getItem('bookmarks')) || [];
            
            // Perbarui tampilan tombol bookmark di halaman Home
            movieCardsHome.forEach(card => {
                const movieId = card.dataset.id;
                const btn = card.querySelector('.bookmark-btn');
                const isBookmarked = bookmarks.some(movie => movie.id === movieId);
                if (isBookmarked) {
                    btn.classList.add('active');
                    btn.querySelector('i').classList.remove('far');
                    btn.querySelector('i').classList.add('fas');
                } else {
                    btn.classList.remove('active');
                    btn.querySelector('i').classList.remove('fas');
                    btn.querySelector('i').classList.add('far');
                }
            });

            // Tampilkan film di halaman Bookmark
            bookmarkGrid.innerHTML = '';
            if (bookmarks.length === 0) {
                bookmarkGrid.innerHTML = '<div class="empty-state">Anda belum menambahkan film ke bookmark.</div>';
            } else {
                bookmarks.forEach(movie => {
                    const movieCard = document.createElement('div');
                    movieCard.classList.add('movie-card');
                    movieCard.dataset.videoSrc = movie.videoSrc;
                    movieCard.dataset.id = movie.id;

                    movieCard.innerHTML = `
                        <div class="movie-info">
                            <img src="${movie.poster}" alt="Poster ${movie.title}">
                            <div class="badges">
                                <span class="rating"><i class="fas fa-star"></i> ${movie.rating}</span>
                                <span class="genre-tag">${movie.genre}</span>
                            </div>
                            <div class="poster-overlay"></div>
                            <div class="movie-content">
                                <h3>${movie.title}</h3>
                                <p>${movie.synopsis}</p>
                            </div>
                            <button class="watch-button" onclick="playVideo(this)">Tonton Sekarang</button>
                            <button class="bookmark-btn active" data-movie-id="${movie.id}"><i class="fas fa-bookmark"></i></button>
                        </div>
                        <div class="movie-player"></div>
                    `;
                    bookmarkGrid.appendChild(movieCard);
                });

                // Tambahkan event listener untuk tombol hapus bookmark di halaman Bookmark
                const bookmarkBtns = document.querySelectorAll('#bookmarkGrid .bookmark-btn');
                bookmarkBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const movieId = btn.dataset.movieId;
                        let bookmarks = JSON.parse(localStorage.getItem('bookmarks')) || [];
                        bookmarks = bookmarks.filter(b => b.id !== movieId);
                        localStorage.setItem('bookmarks', JSON.stringify(bookmarks));
                        
                        alert(`Film dihapus dari bookmark.`);
                        loadBookmarks();
                    });
                });
            }
        }

        // Event listener untuk tombol bookmark di halaman Home (Tidak diubah)
        const homeBookmarkBtns = document.querySelectorAll('#home-page .bookmark-btn');
        homeBookmarkBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const card = btn.closest('.movie-card');
                const movieId = card.dataset.id;
                
                let bookmarks = JSON.parse(localStorage.getItem('bookmarks')) || [];
                
                const movie = {
                    id: movieId,
                    title: card.querySelector('h3').textContent,
                    synopsis: card.querySelector('p').textContent,
                    poster: card.querySelector('img').src,
                    rating: card.querySelector('.rating').textContent,
                    genre: card.querySelector('.genre-tag').textContent,
                    videoSrc: card.dataset.videoSrc
                };

                const isBookmarked = bookmarks.some(b => b.id === movie.id);
                if (isBookmarked) {
                    bookmarks = bookmarks.filter(b => b.id !== movie.id);
                    btn.classList.remove('active');
                    btn.querySelector('i').classList.remove('fas');
                    btn.querySelector('i').classList.add('far');
                    alert(`Film "${movie.title}" dihapus dari bookmark.`);
                } else {
                    bookmarks.push(movie);
                    btn.classList.add('active');
                    btn.querySelector('i').classList.remove('far');
                    btn.querySelector('i').classList.add('fas');
                    alert(`Film "${movie.title}" ditambahkan ke bookmark.`);
                }
                
                localStorage.setItem('bookmarks', JSON.stringify(bookmarks));
            });
        });

        // Muat halaman saat DOM siap (DIPERBAIKI)
        document.addEventListener('DOMContentLoaded', () => {
            // Atur tampilan awal: Hanya Home yang tampil
            if (homePage) homePage.style.display = 'block';
            if (bookmarkPage) bookmarkPage.style.display = 'none';
            if (historiPage) historiPage.style.display = 'none';

            filterMovies();
            loadBookmarks();
            
            // Memastikan tombol play di Home berfungsi saat di-klik
            const homeWatchButtons = document.querySelectorAll('#home-page .watch-button');
            homeWatchButtons.forEach(button => {
                if (button.tagName === 'A') {
                    button.addEventListener('click', (e) => {
                        e.preventDefault(); 
                        playVideo(button);
                    });
                }
            });
        });
    </script> 
</body>
</html>