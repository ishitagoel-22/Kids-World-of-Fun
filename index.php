<?php
include_once 'header.php';
?>
<style>
    .home-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 24px;
        align-items: stretch;
        margin-top: 10px;
    }

    .featured-hero {
        background: #ffffff;
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 8px 0 #0077b6;
        display: flex;
        flex-direction: column;
    }

    .featured-hero img {
        width: 100%;
        height: 360px;
        object-fit: cover;
        object-position: center top;
        display: block;
    }

    .featured-bottom {
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: #ffffff;
    }

    .featured-bottom h2 {
        color: #ff595e;
        font-size: 1.7rem;
        margin: 0;
        text-align: left;
    }

    .side-cards {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .mini-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 22px;
        box-shadow: 0 8px 0 #0077b6;
        display: flex;
        align-items: center;
        gap: 18px;
        flex: 1;
    }

    .mini-card img {
        width: 95px;
        height: 95px;
        object-fit: contain;
    }

    .mini-card h3 {
        font-size: 1.35rem;
        color: #1982c4;
        margin-bottom: 6px;
    }

    .mini-card p {
        font-size: 1rem;
        color: #555;
        margin-bottom: 12px;
    }

    @media (max-width: 850px) {
        .home-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="home-grid">
    <!-- Left Big Featured Card (Pochacco's face completely visible!) -->
    <div class="featured-hero">
        <img src="<?php echo $baseUrl; ?>img/background_pochacco.webp" alt="Pochacco and Friends">
        <div class="featured-bottom">
            <div>
                <h2>🎈 Pochacco's Puzzle Adventure</h2>
                <p style="color:#555; margin-top:4px;">Beat all 6 levels of letters & numbers!</p>
            </div>
            <?php if (isset($_SESSION['username'])) : ?>
                <a href="<?php echo $baseUrl; ?>levels/level_1.php" class="pill-green" style="text-decoration:none; color:#fff; font-weight:700; padding:13px 28px; border-radius:50px; font-size:1.2rem;">🎮 Play Now!</a>
            <?php else : ?>
                <a href="<?php echo $baseUrl; ?>login.php" class="pill-green" style="text-decoration:none; color:#fff; font-weight:700; padding:13px 28px; border-radius:50px; font-size:1.2rem;">🚀 Log In to Play</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Interactive Cards -->
    <div class="side-cards">
        <div class="mini-card">
            <img src="<?php echo $baseUrl; ?>img/success_all_lvl_pochacco.gif" alt="Music">
            <div>
                <h3>🎵 Happy Game Music</h3>
                <p>Turn on Pochacco's cheerful soundtrack while you play!</p>
               <button onclick="toggleGlobalSound()" style="background:#ffb703; color:#2b2d42; box-shadow:0 5px 0 #fb8500; font-size:1.05rem; padding:10px 22px;">🔊 Play / Pause Music</button>
            </div>
        </div>

        <div class="mini-card">
            <img src="<?php echo $baseUrl; ?>img/logo_pochacco.png" alt="How to Play">
            <div>
                <h3>🏆 6 Fun Levels</h3>
                <p>Arrange random letters and numbers in ascending or descending order with 6 lives!</p>
                <a href="<?php echo $baseUrl; ?>game_history.php" class="pill-pink" style="display:inline-block; text-decoration:none; color:#fff; font-weight:600; padding:9px 20px; border-radius:50px;">📊 View Scores</a>
            </div>
        </div>
    </div>
</div>

<audio loop id="background-music">
    <source src="<?php echo $baseUrl; ?>img/pochacco_soundtrack.mp3" type="audio/mpeg">
</audio>

<script>
    function toggleAudio() {
        var audioElem = document.getElementById('background-music');
        if (audioElem.paused) {
            audioElem.play();
        } else {
            audioElem.pause();
        }
    }
</script>

<?php
include_once 'footer.php';
?>
