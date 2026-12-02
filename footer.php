    </div>

    <footer class="footer">
        <div class="wrapperfooter">
            <p>&copy; <?php echo date("Y"); ?> Kids’ World of Fun. All rights reserved.</p>
        </div>
    </footer>

    <script>
    function launchConfetti() {
        const colors = ['#ff595e', '#ffca3a', '#8ac926', '#1982c4', '#6a4c93', '#ff758f'];
        for (let i = 0; i < 80; i++) {
            const piece = document.createElement('div');
            piece.className = 'confetti-piece';
            piece.style.left = Math.random() * 100 + 'vw';
            piece.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            piece.style.animationDuration = (Math.random() * 2 + 2) + 's';
            piece.style.animationDelay = (Math.random() * 0.6) + 's';
            document.body.appendChild(piece);
            setTimeout(() => piece.remove(), 4500);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Key sound when typing in answer input
        document.querySelectorAll('input[type="text"], input[type="password"]').forEach(input => {
            input.addEventListener('keydown', (e) => {
                if (e.key.length === 1 || e.key === 'Backspace') {
                    SoundFX.keyPop();
                }
            });
        });

        // Sound when clicking Check Answer / Submit
        document.querySelectorAll('.btn-submit, button[type="submit"]').forEach(btn => {
            btn.addEventListener('click', () => {
                SoundFX.buttonClick();
            });
        });

        // Happy sound + Confetti on level pass or final game win
        const hasErrorBanner = document.querySelector('.feedback-error') || window.location.search.includes('result=gameover');
        const hasSuccessBanner = document.querySelector('.feedback-success') || window.location.search.includes('result=win');

        if (hasErrorBanner) {
            setTimeout(() => SoundFX.loseSound(), 150);
        } else if (hasSuccessBanner) {
            launchConfetti();
            setTimeout(() => SoundFX.winSound(), 150);
        }
    });
    </script>

</body>
</html>
