<?php
ob_start();

include_once 'includes/dbh.inc.php';
include_once 'includes/functions.inc.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if "last activity" is set and user is logged in
if (isset($_SESSION['username']) && isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 900)) { // 900 seconds means 15 minutes
    if (isset($_SESSION['lives']) && $_SESSION['lives'] > 0) {
        saveGameResult('incomplete', $_SESSION['lives']);
    }
    // Last request was more than 15 minutes ago
    session_unset();     // unset $_SESSION variable
    session_destroy();   // destroy session data
    header("Location: ../index.php"); // Indicate error session out 
    exit();
}

$_SESSION["last_activity"] = time(); // Set the last activity to current time on login

$baseUrl = 'http://localhost/WebApplication_I_WinterProject-main/'; // CHANGE DEPENDING ON YOUR MACHINE
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids' World of Fun</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>css/main.css?v=3" type="text/css">
</head>
<body>
    <header class="top-navbar">
        <div class="nav-inner">
            <a href="<?php echo $baseUrl; ?>index.php" class="brand-logo">
                <img src="<?php echo $baseUrl; ?>img/logo_pochacco.png" alt="Logo">
                <span>Kids' World</span>
            </a>
            <ul class="nav-pills">
                <li><a href="<?php echo $baseUrl; ?>index.php" class="pill-blue">🏠 Home</a></li>
                <li><a href="<?php echo $baseUrl; ?>about.php" class="pill-yellow">⭐ About</a></li>
                <?php if (isset($_SESSION['username'])) : ?>
                    <li><a href="<?php echo $baseUrl; ?>game_history.php" class="pill-pink">🏆 History</a></li>
                    <li><a href="<?php echo $baseUrl; ?>levels/level_1.php" class="pill-green">🎮 Play Game</a></li>
                    <li><a href="<?php echo $baseUrl; ?>includes/logout.inc.php" class="pill-red">🚪 Log out</a></li>
                <?php else : ?>
                    <li><a href="<?php echo $baseUrl; ?>signup.php" class="pill-green">✨ Sign up</a></li>
                    <li><a href="<?php echo $baseUrl; ?>login.php" class="pill-purple">🚀 Log in</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </header>

    <audio loop id="global-bg-music">
        <source src="<?php echo $baseUrl; ?>img/pochacco_soundtrack.mp3" type="audio/mpeg">
    </audio>

    <script>
    function isSoundEnabled() {
        return localStorage.getItem('pochacco_sound_on') !== 'false';
    }

    const SoundFX = {
        ctx: null,
        init() {
            if (!this.ctx) {
                this.ctx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (this.ctx.state === 'suspended') {
                this.ctx.resume();
            }
        },
        playTone(freq, type, duration, startTime = 0, vol = 0.15) {
            if (!isSoundEnabled()) return;
            this.init();
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, this.ctx.currentTime + startTime);
            gain.gain.setValueAtTime(vol, this.ctx.currentTime + startTime);
            gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + startTime + duration);
            osc.connect(gain);
            gain.connect(this.ctx.destination);
            osc.start(this.ctx.currentTime + startTime);
            osc.stop(this.ctx.currentTime + startTime + duration);
        },
        keyPop() {
            this.playTone(520 + Math.random() * 140, 'sine', 0.08, 0, 0.12);
        },
        buttonClick() {
            this.playTone(587.33, 'triangle', 0.12, 0, 0.2);
            this.playTone(880.00, 'triangle', 0.18, 0.08, 0.2);
        },
        winSound() {
            const notes = [523.25, 659.25, 783.99, 1046.50];
            notes.forEach((n, i) => this.playTone(n, 'triangle', 0.25, i * 0.12, 0.22));
        },
        loseSound() {
            this.playTone(392.00, 'sawtooth', 0.22, 0, 0.14);
            this.playTone(349.23, 'sawtooth', 0.22, 0.20, 0.14);
            this.playTone(293.66, 'sawtooth', 0.45, 0.40, 0.14);
        }
    };

    const bgMusic = document.getElementById('global-bg-music');
    // Light background volume inside levels, fuller volume on homepage
    bgMusic.volume = window.location.pathname.includes('/levels/') ? 0.25 : 0.6;

    function toggleGlobalSound() {
        if (isSoundEnabled()) {
            localStorage.setItem('pochacco_sound_on', 'false');
            bgMusic.pause();
        } else {
            localStorage.setItem('pochacco_sound_on', 'true');
            bgMusic.play().catch(() => {});
            SoundFX.buttonClick();
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        const savedTime = parseFloat(localStorage.getItem('pochacco_music_time') || '0');
        bgMusic.currentTime = savedTime;

        if (isSoundEnabled()) {
            bgMusic.play().catch(() => {
                const unlockAudio = () => {
                    if (isSoundEnabled()) {
                        bgMusic.play().catch(() => {});
                    }
                    document.removeEventListener('click', unlockAudio);
                    document.removeEventListener('keydown', unlockAudio);
                };
                document.addEventListener('click', unlockAudio);
                document.addEventListener('keydown', unlockAudio);
            });
        } else {
            bgMusic.pause();
        }
    });

    window.addEventListener('beforeunload', () => {
        localStorage.setItem('pochacco_music_time', bgMusic.currentTime);
    });
    </script>

    <div class="wrapper">
