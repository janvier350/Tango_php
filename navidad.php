<?php
/*
 * Decorado navideño (nieve + Santa en trineo). Solo se muestra en diciembre.
 * Autocontenido (CSS + HTML, sin librerías). Uso: include 'navidad.php';
 * Se activa/desactiva solo por la fecha (hora de Ecuador fijada en las páginas).
 */
if (intval(date('n')) === 12):
?>
<style>
.xmas-snow { position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 9998; }
.xmas-snow .flake { position: absolute; top: -6%; color: #5b9bd5; text-shadow: 0 1px 2px rgba(40,80,120,.25);
    animation-name: xmas-fall; animation-timing-function: linear; animation-iteration-count: infinite; }
@keyframes xmas-fall {
    0%   { transform: translateY(-10vh) translateX(0)    rotate(0deg); }
    100% { transform: translateY(110vh) translateX(28px) rotate(360deg); }
}
.xmas-santa { position: fixed; left: -260px; top: 95px; font-size: 44px; white-space: nowrap;
    z-index: 9997; pointer-events: none; user-select: none;
    filter: drop-shadow(0 4px 6px rgba(0,0,0,.35));
    animation: xmas-fly 22s linear infinite; }
@keyframes xmas-fly {
    0%   { left: -260px; top: 110px; }
    25%  { top: 70px; }
    50%  { top: 115px; }
    75%  { top: 75px; }
    100% { left: 108%;  top: 110px; }
}
@media (max-width: 720px) { .xmas-santa { font-size: 30px; top: 70px; } }
</style>
<div class="xmas-snow" aria-hidden="true">
<?php
for ($i = 0; $i < 32; $i++) {
    $left  = mt_rand(0, 100);
    $size  = mt_rand(8, 20);
    $dur   = mt_rand(6, 14);
    $delay = mt_rand(0, 12);
    $op    = mt_rand(45, 90) / 100;
    echo "<span class=\"flake\" style=\"left:{$left}%;font-size:{$size}px;animation-duration:{$dur}s;animation-delay:-{$delay}s;opacity:{$op};\">❄</span>";
}
?>
</div>
<div class="xmas-santa" aria-hidden="true">🎅🛷🦌🦌</div>
<?php endif; ?>
