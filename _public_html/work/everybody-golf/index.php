<?php
// Edit this project’s page title, description, colors, and HTML below.
$pageTitle = 'Everybody Golf';
$pageDescription = 'Everybody Golf is a Mac golf game with an iPhone motion-controller companion. I created the game and companion app.';
$theme = [
    'canvas' => '#f0e7d3',
    'ink' => '#141414',
    'accent' => '#007d67',
    'rail' => '#23883c',
    'footer_background' => '#f0e7d3',
    'footer_text' => '#141414',
    'footer_word' => '#007d67',
];

require __DIR__ . '/../../includes/project-header.php';
?>

    <section class="jb-detail-hero" aria-labelledby="project-title" style="--hero-position: center; --hero-fit: cover; --hero-overlay: #000000; --hero-overlay-opacity: 0.35; --hero-text: #ffffff">
        <video src="/assets/work/everybody-golf/hover-preview.mp4" poster="/assets/work/everybody-golf/hover-preview-poster.webp" muted autoplay loop playsinline preload="metadata" disablepictureinpicture disableremoteplayback tabindex="-1"></video>
        <div class="jb-detail-hero-shade" aria-hidden="true"></div>
        <div class="jb-detail-hero-copy">
            <p style="color:#ffffff">Games · Beta</p>
            <h1 id="project-title" style="color:#ffffff">Everybody Golf</h1>
        </div>
    </section>
    <section class="jb-detail-intro" style="--intro-background: #f0e7d3; --intro-text: #141414">
        <div class="jb-detail-info-module">
            <h2 style="color:#141414">Everybody Golf</h2>
            <dl class="jb-detail-meta">
                <div>
                    <dt style="color:#141414">Role</dt>
                    <dd style="color:#141414">Sole Creator</dd>
                </div>
                <div>
                    <dt style="color:#141414">Disciplines</dt>
                    <dd style="color:#141414">Game development, Programming</dd>
                </div>
                <div>
                    <dt style="color:#141414">Built with</dt>
                    <dd style="color:#141414">Unreal Engine, iPhone motion input</dd>
                </div>
                <div>
                    <dt style="color:#141414">Client</dt>
                    <dd style="color:#141414">Independent project</dd>
                </div>
            </dl>
        </div>
        <div class="jb-detail-story-module">
            <div class="jb-detail-intro-copy">
                <p style="color:#141414">Everybody Golf is a Mac golf game with an iPhone motion-controller companion. I created the game and companion app.</p>
                <p style="color:#141414">The available build is a Mac beta. Players connect their phones on the same local network, join with a room code, and use the phone to swing.</p>
            </div>
        </div>
    </section>
<section class="jb-case-chapter" id="control" aria-labelledby="control-title">
    <div class="jb-case-copy">
        <h2 id="control-title">Phone-controlled golf</h2>
        <p>I wanted to feel in control of the ball. I created both the Mac game and the iPhone controller, so the swing on the phone and the shot on screen had to work together.</p>
        <p>I tuned the ball’s flight and roll by replaying shots on the driving range and watching where each one landed and stopped.</p>
    </div>
    <div class="jb-case-visual">
        <section class="jb-media-pair is-gameplay-phone" aria-label="Project media" data-synced-videos>
            <figure>
                <video src="/assets/work/everybody-golf/gameplay-aligned.mp4" poster="/assets/work/everybody-golf/gameplay-aligned-poster.webp" aria-label="Everybody Golf Mac gameplay" muted playsinline preload="metadata" disablepictureinpicture disableremoteplayback tabindex="-1">
                </video>
            </figure>
            <figure>
                <video src="/assets/work/everybody-golf/phone-controller-aligned.mp4" poster="/assets/work/everybody-golf/phone-controller-aligned-poster.webp" aria-label="Everybody Golf iPhone controller" muted playsinline preload="metadata" disablepictureinpicture disableremoteplayback tabindex="-1">
                </video>
            </figure>
        </section>
    </div>
</section>

<?php require __DIR__ . '/../../includes/project-footer.php'; ?>
