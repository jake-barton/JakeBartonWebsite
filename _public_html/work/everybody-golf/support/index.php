<?php
$pageTitle = 'Everybody Golf support';
$pageDescription = 'Set up your iPhone as a controller, join a local room and get help with Everybody Golf.';
$theme = ['canvas'=>'#f0e7d3', 'ink'=>'#141414', 'accent'=>'#007d67', 'rail'=>'#23883c', 'footer_background'=>'#f0e7d3', 'footer_text'=>'#141414', 'footer_word'=>'#007d67'];
$skipPageLoader = true;
$pageStyles = ['/work/everybody-golf/support/guide.css?v=1'];
require __DIR__ . '/../../../includes/project-header.php';
?>
<article class="golf-guide">
    <header>
        <a href="/work/everybody-golf/" class="jb-fold-underline">Everybody Golf</a>
        <h1 id="project-title">Game support</h1>
        <p>You need two devices. Run Everybody Golf on a Mac or Apple TV and use an iPhone with iOS 17 or later as your club. Each player needs the free iPhone companion app.</p>
    </header>
    <section>
        <h2>Join a game</h2>
        <ol>
            <li>Connect both devices to the same local network. Once the companion is available on the App Store, scan the QR code on the game’s title screen with your iPhone camera to download it. The link may be unavailable during testing.</li>
            <li>Choose the driving range or Crescent Reach on the big screen. Leave the room open so you can see its four-character code.</li>
            <li>Open the companion on your iPhone. Enter the code and a player name, tap Join and allow Local Network access.</li>
            <li>Once everyone is ready, the first player to join can start the game. Up to six players can take turns.</li>
        </ol>
    </section>
    <section>
        <h2>Take a swing</h2>
        <p>Clear the space around you and hold your iPhone securely. Choose your grip in the controller settings. When prompted, hold still to calibrate. Use Recenter if you change your grip.</p>
        <p>Select a club and aim. Hold the swing control through a short backswing and a gentle forward swing. Lift your thumb after the shot launches. Keep hold of the phone throughout.</p>
    </section>
    <section>
        <h2>Room not found?</h2>
        <p>Check the current code on the game screen. A new room gets a new code. Check Local Network access in Privacy &amp; Security on your iPhone and Mac. Guest networks can block devices from reaching each other even when the network names match.</p>
    </section>
    <section>
        <h2>Contact Jake Barton</h2>
        <p>Include the device models, software versions and what happened. Leave out room codes and personal information.</p>
        <a class="jb-fold-underline" href="mailto:<?= jb_escape($content['email']) ?>?subject=Everybody%20Golf%20support"><?= jb_escape($content['email']) ?></a>
        <p><a class="jb-fold-underline" href="../privacy/">Privacy policy</a></p>
    </section>
</article>
<?php require __DIR__ . '/../../../includes/project-footer.php'; ?>
