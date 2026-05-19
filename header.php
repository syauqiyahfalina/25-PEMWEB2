<style>
.glitch {
  position: relative;
  display: inline-block;
  color: #fff;
  animation: glitch 2.5s infinite;
}
.glitch::before,
.glitch::after {
  content: attr(data-text);
  position: absolute;
  left: 0;
  top: 0;
  width: 100%;
  overflow: hidden;
}
.glitch::before {
  color: rgba(255, 82, 193, 0.85);
  z-index: -1;
  animation: glitchTop 2.5s infinite;
}
.glitch::after {
  color: rgba(102, 179, 255, 0.85);
  z-index: -2;
  animation: glitchBottom 2.5s infinite;
}
@keyframes glitch {
  0%, 100% {transform: none;}
  10% {transform: translateX(-2px) skewX(-2deg);}
  20% {transform: translateX(2px) skewX(2deg);}
  30% {transform: translateX(-1px) skewX(-1deg);}
  40% {transform: translateX(1px) skewX(1deg);}
}
@keyframes glitchTop {
  0%, 100% {clip-path: inset(0 0 0 0); transform: translate(0, 0);}
  15% {clip-path: inset(0 0 65% 0); transform: translate(-2px, -2px);}
  45% {clip-path: inset(10% 0 55% 0); transform: translate(2px, 1px);}
  75% {clip-path: inset(0 0 60% 0); transform: translate(-1px, 1px);}
}
@keyframes glitchBottom {
  0%, 100% {clip-path: inset(0 0 0 0); transform: translate(0, 0);}
  15% {clip-path: inset(55% 0 5% 0); transform: translate(2px, 2px);}
  45% {clip-path: inset(60% 0 10% 0); transform: translate(-1px, -1px);}
  75% {clip-path: inset(65% 0 5% 0); transform: translate(1px, 0);}
}
.star {
  position: absolute;
  display: inline-block;
}
.star svg {
  filter: drop-shadow(0 0 4px rgba(255,255,255,0.8));
}
@keyframes twinkle {
  0%, 100% {opacity: 0.3;}
  50% {opacity: 1;}
}
.star:nth-child(1) {animation: twinkle 2.5s infinite; top: 15%; left: 10%; animation-delay: 0s;}
.star:nth-child(2) {animation: twinkle 3s infinite; top: 20%; right: 12%; animation-delay: 0.5s;}
.star:nth-child(3) {animation: twinkle 2.8s infinite; top: 60%; left: 8%; animation-delay: 1s;}
.star:nth-child(4) {animation: twinkle 3.2s infinite; top: 70%; right: 10%; animation-delay: 1.5s;}
.star:nth-child(5) {animation: twinkle 2.6s infinite; top: 30%; right: 25%; animation-delay: 0.8s;}
</style>
<div style="
position: relative;
background: linear-gradient(135deg, #8ab9ff 0%, #ffbbdf 50%, #d6adff 100%);
padding:70px 20px;
text-align:center;
color:white;
text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
font-family: 'Fredoka', 'Comfortaa', 'Segoe UI', sans-serif;
letter-spacing: 1px;
overflow: hidden;
">
  <!-- Kilauan Bintang Hiasan -->
  <div class="star" style="font-size: 30px;">✦</div>
  <div class="star" style="font-size: 24px;">✦</div>
  <div class="star" style="font-size: 20px;">✦</div>
  <div class="star" style="font-size: 28px;">✦</div>
  <div class="star" style="font-size: 22px;">✦</div>
  <h1>⊹₊˚‧︵‿₊୨ᰔ୧₊‿︵‧˚₊⊹</h1>
  <h1 class="fw-bold mb-2 glitch" data-text="Personal Website">Personal Website</h1>
  <p class="mb-0">Bertumbuh - Berinovasi - Berkontribusi</p>

</div> 