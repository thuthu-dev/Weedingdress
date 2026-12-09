<footer style="border-top: 1px solid var(--border); padding: 2rem 1.5rem; text-align: center; color: var(--muted); font-size: 0.8rem;">
    <p>© <?= date('Y') ?> Aurelia Bridal Couture • Private Appointments & Bespoke Tailoring</p>
</footer>

<!-- Image Fullscreen Preview Modal -->
<div id="imgModal" onclick="this.style.display='none'" style="display:none; position:fixed; inset:0; background:rgba(15,14,13,0.88); z-index:9999; justify-content:center; align-items:center; padding:1.5rem; cursor:zoom-out;">
    <img id="modalImg" src="" alt="Preview" style="max-width:90%; max-height:90vh; border-radius:12px; box-shadow:0 20px 50px rgba(0,0,0,0.5); object-fit:contain;">
</div>

<script>
document.querySelectorAll('.card-img').forEach(img => {
    img.addEventListener('click', () => {
        document.getElementById('modalImg').src = img.src;
        document.getElementById('imgModal').style.display = 'flex';
    });
});
</script>

<audio id="bgMusic" loop preload="auto">
    <source src="Westlife - Beautiful in white (Lyrics).mp3" type="audio/mpeg" />
</audio>

<button type="button" id="musicToggleBtn" onclick="toggleBgMusic(event)"
        style="position: fixed; bottom: 18px; right: 18px; z-index: 9990; background: #1A1817; color: #FFFFFF; border: 1px solid #C5A059; padding: 0.55rem 0.95rem; border-radius: 999px; font-size: 0.78rem; cursor: pointer; box-shadow: 0 8px 24px rgba(0,0,0,0.18);">
    ♪ Music: On
</button>

<script>
const AURELIA_MUSIC_KEY = 'aurelia_music_playing';
const AURELIA_TIME_KEY  = 'aurelia_music_time';


if (localStorage.getItem(AURELIA_MUSIC_KEY) === null) {
    localStorage.setItem(AURELIA_MUSIC_KEY, '1');
}

function updateMusicButton(playing) {
    const btn = document.getElementById('musicToggleBtn');
    if (btn) {
        btn.textContent = playing ? '♪ Music: On' : '♪ Music: Off';
    }
}

function saveMusicTime() {
    const audio = document.getElementById('bgMusic');
    if (audio && !isNaN(audio.currentTime)) {
        sessionStorage.setItem(AURELIA_TIME_KEY, String(audio.currentTime));
    }
}

function toggleBgMusic(e) {
    if (e) e.stopPropagation();
    const audio = document.getElementById('bgMusic');
    if (!audio) return;

    if (audio.paused) {
        audio.volume = 0.25;
        audio.play().then(() => {
            localStorage.setItem(AURELIA_MUSIC_KEY, '1');
            updateMusicButton(true);
        }).catch(() => {
            updateMusicButton(false);
        });
    } else {
        audio.pause();
        saveMusicTime();
        localStorage.setItem(AURELIA_MUSIC_KEY, '0');
        updateMusicButton(false);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const audio = document.getElementById('bgMusic');
    if (!audio) return;
    audio.volume = 0.25;

    const savedTime = parseFloat(sessionStorage.getItem(AURELIA_TIME_KEY) || '0');

    audio.addEventListener('loadedmetadata', () => {
        if (!isNaN(savedTime) && savedTime > 0 && savedTime < audio.duration) {
            audio.currentTime = savedTime;
        }
    });

    audio.addEventListener('timeupdate', () => {
        if (!audio.paused) {
            sessionStorage.setItem(AURELIA_TIME_KEY, String(audio.currentTime));
        }
    });

    window.addEventListener('beforeunload', saveMusicTime);

    const tryAutoStart = () => {
        if (localStorage.getItem(AURELIA_MUSIC_KEY) !== '1') return;
        if (!isNaN(savedTime) && savedTime > 0 && audio.currentTime === 0) {
            audio.currentTime = savedTime;
        }
        audio.play().then(() => {
            updateMusicButton(true);
            document.removeEventListener('click', tryAutoStart);
            document.removeEventListener('touchstart', tryAutoStart);
        }).catch(() => {
            
            updateMusicButton(true);
        });
    };

    if (localStorage.getItem(AURELIA_MUSIC_KEY) === '1') {
        tryAutoStart();
        document.addEventListener('click', tryAutoStart);
        document.addEventListener('touchstart', tryAutoStart);
    } else {
        updateMusicButton(false);
    }
});
</script>

</body>
</html>