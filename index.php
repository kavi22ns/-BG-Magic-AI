<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BG Magic AI - AI Background Remover</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">BG<span>Magic</span> AI</div>
    <nav>
        <a href="#">Home</a>
        <a href="#how">How It Works</a>
    </nav>
    <a href="#upload" class="nav-btn">Remove Background</a>
</header>

<section class="hero">
    <div class="hero-layout">
        <div class="hero-copy">
            <div class="tag">✨ AI POWERED BACKGROUND REMOVER</div>
            <h1>Make Your Photos<br><span>Stand Out.</span></h1>
            <p>Remove image backgrounds in seconds with the power of AI. Get clean, transparent images with just one click.</p>
            <a href="#upload" class="main-btn">Remove Background <span>→</span></a>
            <div class="trust-line">
                <span>✓</span> Fast processing
                <span>✓</span> Transparent PNG
                <span>✓</span> Easy to use
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-glow"></div>
            <div class="photo-card photo-one">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600" alt="Portrait photo example">
                <span>Original Photo</span>
            </div>
            <div class="photo-card photo-two">
                <div class="transparent-bg">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600" alt="Portrait cutout example">
                </div>
                <span class="result-label">✨ Background Removed</span>
            </div>
            <div class="floating-badge">✦ AI Magic</div>
        </div>
    </div>

    <div class="workspace">
    <div class="workspace-heading">
        <span>AI IMAGE STUDIO</span>
        <h2>Remove Background <span>with AI</span></h2>
        <p>Upload your photo and get a clean transparent image in seconds.</p>
    </div>

    <div class="workspace-grid">
        <div class="workspace-panel upload-box" id="upload">
            <div class="panel-heading">
                <span class="panel-number">01</span>
                <div>
                    <h3>Original Photo</h3>
                    <p>Upload your image here</p>
                </div>
            </div>

            <label for="imageInput" class="drop-zone" id="dropZone">
                <div class="upload-icon">☁️</div>
                <h3>Drop your image here</h3>
                <p>or click below to browse your device</p>
                <span class="upload-btn">↑ Choose Image</span>
                <small>JPG · PNG · WEBP · Maximum 10 MB</small>
            </label>

            <input type="file" id="imageInput"
                   accept="image/png,image/jpeg,image/webp" hidden>

            <div class="original-preview">
                <img id="originalPreview" alt="Original uploaded photo" hidden>
                <p id="fileName"></p>
            </div>

            <button id="removeBtn" disabled>✦ Remove Background</button>
        </div>

        <div class="workspace-panel result-panel" id="previewArea">
            <div class="panel-heading">
                <span class="panel-number">02</span>
                <div>
                    <h3>AI Result</h3>
                    <p>Your transparent image will appear here</p>
                </div>
            </div>

            <div class="result-stage" id="resultStage">
                <div class="result-placeholder" id="resultPlaceholder">
                    <span>✧</span>
                    <h3>Your result will appear here</h3>
                    <p>Upload a photo and start AI processing</p>
                </div>

                <div class="scan-overlay" id="scanOverlay" hidden>
                    <div class="scan-line"></div>
                    <div class="scan-message">
                        <span class="scan-dot"></span>
                        AI is scanning your image...
                    </div>
                </div>

                <img id="previewImage" alt="Background removed result" hidden>
            </div>

            <p id="status" aria-live="polite"></p>
        </div>
    </div>
</div>
</section>

<section class="showcase">
    <div class="section-heading">
        <span>SEE THE MAGIC</span>
        <h2>Every photo deserves a <span>perfect background.</span></h2>
        <p>Upload your image and let AI do the hard work.</p>
    </div>
    <div class="showcase-grid">
        <div class="showcase-card">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=600" alt="Portrait example">
            <div class="showcase-caption"><span>01</span> Portrait Photos</div>
        </div>
        <div class="showcase-card">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600" alt="Product photo example">
            <div class="showcase-caption"><span>02</span> Product Photos</div>
        </div>
        <div class="showcase-card">
            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=600" alt="Profile photo example">
            <div class="showcase-caption"><span>03</span> Profile Photos</div>
        </div>
        <div class="showcase-card">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600" alt="Fashion portrait">
            <div class="showcase-caption"><span>04</span> Fashion Photos</div>
        </div>
        <div class="showcase-card">
            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600" alt="Watch product">
            <div class="showcase-caption"><span>05</span> Watch Products</div>
        </div>
        <div class="showcase-card">
            <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=600" alt="Beauty portrait">
            <div class="showcase-caption"><span>06</span> Beauty Photos</div>
        </div>
    </div>
</section>

<section class="how" id="how">
    <div class="section-heading">
        <span>HOW IT WORKS</span>
        <h2>Three steps. <span>One perfect result.</span></h2>
        <p>Removing backgrounds has never been this easy.</p>
    </div>
    <div class="steps">
        <div class="step">
            <span>01</span>
            <h3>Upload Image</h3>
            <p>Choose a photo from your device.</p>
        </div>
        <div class="step">
            <span>02</span>
            <h3>AI Removes Background</h3>
            <p>Let AI detect the subject and remove the background.</p>
        </div>
        <div class="step">
            <span>03</span>
            <h3>Download Image</h3>
            <p>Get your clean transparent PNG image.</p>
        </div>
    </div>
</section>

<footer>
    <h3>BG<span>Magic</span> AI</h3>
    <p>Make every image background-free with AI.</p>
    <small>© 2026 BG Magic AI. All rights reserved.</small>
</footer>

<script src="script.js"></script>
</body>
</html>



