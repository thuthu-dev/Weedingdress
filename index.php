<?php include 'header.php'; ?>

<main class="container">
    <div class="two-col" style="align-items: center; margin-bottom: 3rem;">
        <div>
            <p class="eyebrow">Haute Couture Bridal & Menswear Atelier</p>
            <h1 class="page-title" style="font-size: 3.1rem; line-height: 1.15;">Tailored for the Moment You Walk Down the Aisle</h1>
            <p style="color: var(--muted); margin: 1.2rem 0 1.8rem;">
                Explore our dedicated Bridal Gown salon, bespoke Groom Tailoring, Venue & Lighting styling, and Bridal Makeup artistry before reserving your private fitting suite.
            </p>
            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <a href="bridal_gowns.php" class="btn-dark">Explore Bridal Gowns</a>
                <a href="groom_suits.php" class="filter-pill" style="padding: 0.65rem 1.3rem;">Explore Groom Suits</a>
            </div>
        </div>
        <div>
            <img src="https://i.postimg.cc/C1ymBGHX/wedding.jpg">
        </div>
    </div>

    <div class="grid-3" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
        <a href="bridal_gowns.php" class="panel" style="text-decoration:none; color:inherit;">
            <p class="eyebrow">01 • Bride</p>
            <h3 style="font-size:1.4rem; margin-bottom:0.4rem;">Bridal Gowns</h3>
            <p style="font-size:0.88rem; color:var(--muted);">Select your silhouette and exact size (XS–Custom) directly on each gown.</p>
        </a>
        <a href="groom_suits.php" class="panel" style="text-decoration:none; color:inherit;">
            <p class="eyebrow">02 • Groom</p>
            <h3 style="font-size:1.4rem; margin-bottom:0.4rem;">Groom Suits</h3>
            <p style="font-size:0.88rem; color:var(--muted);">Bespoke tuxedos, coastal linen suits, and evening velvet jackets with size selection.</p>
        </a>
        <a href="venue_time.php" class="panel" style="text-decoration:none; color:inherit;">
            <p class="eyebrow">03 • Setting</p>
            <h3 style="font-size:1.4rem; margin-bottom:0.4rem;">Venue & Time</h3>
            <p style="font-size:0.88rem; color:var(--muted);">Curate fabrics for Beach vs. Ballroom and Daytime vs. Candlelit Night ceremonies.</p>
        </a>
        <a href="makeup_acc.php" class="panel" style="text-decoration:none; color:inherit;">
            <p class="eyebrow">04 • Beauty</p>
            <h3 style="font-size:1.4rem; margin-bottom:0.4rem;">Makeup & Accessories</h3>
            <p style="font-size:0.88rem; color:var(--muted);">Bridal makeup artistry, veils, hair pieces, and finishing accessories for your celebration.</p>
        </a>
    </div>
</main>

<?php include 'footer.php'; ?>