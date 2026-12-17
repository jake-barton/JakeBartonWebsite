<?php
$pageTitle = 'Get Swinging! privacy policy';
$pageDescription = 'How Get Swinging! and its iPhone companion use motion, local network and app data.';
$theme = ['canvas'=>'#f0e7d3', 'ink'=>'#141414', 'accent'=>'#007d67', 'rail'=>'#23883c', 'footer_background'=>'#f0e7d3', 'footer_text'=>'#141414', 'footer_word'=>'#007d67'];
$skipPageLoader = true;
$pageStyles = ['/work/everybody-golf/support/guide.css?v=1'];
require __DIR__ . '/../../../includes/project-header.php';
?>
<article class="golf-guide">
    <header>
        <a class="jb-fold-underline" href="../support/">Get Swinging! support</a>
        <h1 id="project-title">Privacy policy</h1>
        <p>December 16, 2026</p>
        <p>This policy covers Jake Barton’s Get Swinging! game on Mac and Apple TV and Get Swinging! Companion for iPhone. You can play without creating an account.</p>
    </header>
    <section>
        <h2>Playing in a room</h2>
        <p>The companion uses Local Network access to find the game. It sends your chosen name, a controller identifier, room details, controls and motion readings directly to the game device. The identifier helps the game recognize returning players. Earlier test builds used Apple’s identifier for the vendor and sent the phone name during motion pairing. The updated controller uses a random identifier stored in the app and a generic phone label. The game uses phone orientation, rotation and acceleration to calibrate your grip and calculate shots. Other players can see your name, turn and results.</p>
        <p>The room advertises its code and local connection details to nearby devices. Game traffic is sent over the local network without app-level encryption. Use a trusted network, choose a nickname and share the code only with your group. Leave the room to stop sending gameplay input.</p>
    </section>
    <section>
        <h2>On your device</h2>
        <p>The companion keeps preferences and recent room information, including a reconnection token, on your iPhone so you can rejoin after an interruption. Leaving the room clears the saved rejoin details for that room. Delete the app to remove its local preferences and controller identifier. You can revoke Local Network access in device settings, which will prevent pairing.</p>
    </section>
    <section>
        <h2>Diagnostics and support</h2>
        <p>The game uses Unreal Engine. Platform and engine services may process crash reports, gameplay and interaction information to operate and troubleshoot the game. Apple’s diagnostic sharing depends on your settings. Neither app uses your motion for advertising or tracks you across other companies’ apps.</p>
        <p>If you contact support, Jake uses your email address and the details you send to respond and investigate the issue. You can contact Jake to request access, correction or deletion of your correspondence.</p>
    </section>
    <section>
        <h2>Privacy questions</h2>
        <p>Contact Jake Barton at <a class="jb-fold-underline" href="mailto:<?= jb_escape($content['email']) ?>?subject=Get%20Swinging%21%20privacy"><?= jb_escape($content['email']) ?></a>.</p>
    </section>
</article>
<?php require __DIR__ . '/../../../includes/project-footer.php'; ?>
