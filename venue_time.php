<?php
include 'header.php';
$savedMessage = '';

$venueOptions = [
    'Beach & Coastal' => [
        'sub'   => 'Oceanfront & seaside ceremonies',
        'image' => 'https://i.postimg.cc/k4qRwn98/photo-2026-11-29-16-29-53.jpg'
    ],
    'Buddhist Monastery' => [
        'sub'   => 'Monastery & alms-giving ceremonies',
        'image' => 'https://i.postimg.cc/9MmK27C9/photo-2026-11-29-17-07-55.jpg'
    ],
    'Christian Church' => [
        'sub'   => 'Chapel & cathedral wedding ceremonies',
        'image' => 'https://i.postimg.cc/rFrydBXj/Take-me-to-church.jpg'
    ],
    'Grand Ballroom' => [
        'sub'   => 'Hotel & banquet hall receptions',
        'image' => 'https://i.postimg.cc/Hk1SHy9S/download.jpg'
    ],
    'Garden & Estate' => [
        'sub'   => 'Outdoor gardens & private estates',
        'image' => 'https://i.postimg.cc/mgQFfcmw/Cottagecore-Wedding-Ideas-Dreamy-and-Romantic.jpg'
    ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_venue'])) {
    $_SESSION['venue_time'] = [
        'venue' => $_POST['venue'] ?? 'Beach & Coastal',
        'lighting' => $_POST['lighting'] ?? 'Daytime / Sunset'
    ];
    $savedMessage = 'Venue & Time preferences locked into your Fitting Dossier.';
}

$selectedVenue = $_SESSION['venue_time']['venue'] ?? 'Beach & Coastal';
$selectedLighting = $_SESSION['venue_time']['lighting'] ?? 'Daytime / Sunset';
?>

<style>
    .venue-photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
        gap: 0.85rem;
    }
    .venue-photo-card {
        display: block;
        border: 1.5px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        background: var(--ivory);
        cursor: pointer;
        transition: transform 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
    }
    .venue-photo-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .venue-photo-card.selected {
        border-color: var(--ink);
        box-shadow: 0 0 0 2px rgba(26, 24, 23, 0.12);
    }
    .venue-photo-card img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
    }
    .venue-photo-info {
        padding: 0.65rem 0.8rem;
    }
    .venue-photo-sub {
        display: block;
        font-size: 0.76rem;
        color: var(--muted);
        margin-top: 0.2rem;
        padding-left: 1.35rem;
    }
</style>

<main class="container">
    <div class="section-head">
        <p class="eyebrow">Atmosphere & Fabric Matching</p>
        <h1 class="page-title">Venue & Time</h1>
    </div>

    <?php if ($savedMessage): ?>
        <div class="panel" style="border-color: var(--gold); margin-bottom: 1.5rem; text-align:center;">
            <strong><?= htmlspecialchars($savedMessage) ?></strong>
        </div>
    <?php endif; ?>

    <form method="POST" action="venue_time.php" class="two-col">
        <input type="hidden" name="save_venue" value="1">
        <div class="panel">
            <h3 style="margin-bottom:1rem;">1. Ceremony Setting (Beach / Monastery / Church / Ballroom / Garden)</h3>
            <div class="venue-photo-grid">
                <?php foreach ($venueOptions as $v => $info): ?>
                <label class="venue-photo-card <?= $selectedVenue === $v ? 'selected' : '' ?>" onclick="selectVenueCard(this)">
                    <img src="<?= htmlspecialchars($info['image']) ?>" alt="<?= htmlspecialchars($v) ?>">
                    <div class="venue-photo-info">
                        <input type="radio" name="venue" value="<?= htmlspecialchars($v) ?>" <?= $selectedVenue === $v ? 'checked' : '' ?>>
                        <strong style="margin-left:0.45rem; font-size:0.9rem;"><?= htmlspecialchars($v) ?></strong>
                        <span class="venue-photo-sub"><?= htmlspecialchars($info['sub']) ?></span>
                    </div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="panel">
            <h3 style="margin-bottom:1rem;">2. Time & Lighting (Day / Night)</h3>
            <?php foreach (['Daytime / Sunset', 'Evening / Candlelit Night'] as $l): ?>
            <label style="display:block; padding:0.9rem; border:1px solid var(--border); border-radius:10px; margin-bottom:0.7rem; cursor:pointer; background:var(--ivory);">
                <input type="radio" name="lighting" value="<?= $l ?>" <?= $selectedLighting === $l ? 'checked' : '' ?>>
                <strong style="margin-left:0.5rem;"><?= $l ?></strong>
            </label>
            <?php endforeach; ?>

            <button type="submit" class="btn-dark" style="width:100%; margin-top:1rem;">Save Venue & Time Selection</button>
        </div>
    </form>
</main>

<script>
function selectVenueCard(cardEl) {
    document.querySelectorAll('.venue-photo-card').forEach(function (el) {
        el.classList.remove('selected');
    });
    if (cardEl) {
        cardEl.classList.add('selected');
        const radio = cardEl.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
    }
}
</script>

<?php include 'footer.php'; ?>