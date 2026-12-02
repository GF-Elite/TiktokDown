<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TikDown - TikTok Downloader</title>

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">
        <span class="logo-icon">↓</span>
        TikDown
    </div>
    <span class="status">API Online</span>
</header>

<main class="container">

    <section class="hero">
        <div class="tag">FREE TIKTOK DOWNLOADER</div>

        <h1>
            Download Video
            <span>TikTok</span>
        </h1>

        <p>
            Unduh video TikTok dan audio MP3
            dengan mudah melalui satu halaman.
        </p>
    </section>

    <section class="download-card">

        <label for="url">Link Video TikTok</label>

        <div class="input-wrapper">
            <input
                type="url"
                id="url"
                placeholder="Tempel link TikTok di sini..."
                autocomplete="off"
            >

            <button type="button" id="pasteBtn">
                Tempel
            </button>
        </div>

        <div class="buttons">
            <button class="btn video-btn" id="videoBtn">
                ↓ Download Video
            </button>

            <button class="btn audio-btn" id="audioBtn">
                ♫ Download MP3
            </button>
        </div>

        <div id="loading" class="loading hidden">
            <div class="spinner"></div>
            <p>Sedang memproses video...</p>
        </div>

        <div id="result" class="result hidden"></div>

        <div id="error" class="error hidden"></div>

    </section>

    <section class="features">
        <div class="feature">
            <div>🎬</div>
            <h3>Video MP4</h3>
            <p>Unduh video dalam format MP4 jika tersedia.</p>
        </div>

        <div class="feature">
            <div>🎵</div>
            <h3>Audio MP3</h3>
            <p>Ekstrak audio dari video TikTok.</p>
        </div>

        <div class="feature">
            <div>⚡</div>
            <h3>Mudah Digunakan</h3>
            <p>Masukkan link dan mulai download.</p>
        </div>
    </section>

</main>

<footer>
    <p>© 2026 TikDown. Powered by PHP Native.</p>
</footer>
<script src="assets/script.js"></script>
<script src="assets/script.js"></script>
</body>
</html>
