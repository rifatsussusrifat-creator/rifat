Made By OnlyRifat6
@extends('layout.master')

@section('konten')
<div class="container mt-5 text-light position-relative">
    {{-- === Background Atmosphere === --}}
    <div class="solver-bg">
        <img src="{{ asset('images/1000112675-removebg-preview.png') }}" alt="Absolute Solver">
    </div>
    <div class="solver-glow"></div>
    <div class="solver-energy"></div>
    <div class="solver-distortion"></div>
    <canvas id="solverParticles"></canvas>
    <canvas id="solverOrbs"></canvas>
    <canvas id="solverArcs"></canvas>

    <h2 class="text-center mb-5 fw-bold glitch" data-text="DASHBOARD">
        <i class="fa fa-virus me-2"></i> DASHBOARD
    </h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 solver-card text-center p-5">
                <i class="fa fa-cubes fa-4x mb-3 text-glow"></i>
                <h4 class="fw-semibold mb-3">Jumlah Produk Saat Ini</h4>
                <h1 class="display-3 fw-bold text-glow">{{ $jumlahProduk }}</h1>
                <p class="text-secondary" style="opacity: 0.8;">Produk aktif di sistem</p>
            </div>
        </div>
    </div>
</div>

<audio id="solverMusic" autoplay loop>
    <source src="{{ asset('audio/bite me.mp3') }}" type="audio/mpeg">
</audio>

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap');

body {
    background: radial-gradient(circle at top, #090011 0%, #000 100%);
    font-family: 'Orbitron', sans-serif;
    overflow: hidden;
    color: #ddd;
    animation: fadeIn 2s ease-in-out, colorShift 10s ease-in-out infinite alternate;
}

/* Dynamic Solver Colors */
:root {
    --solver-color: #a020f0;
    --solver-glow: #ff00ff;
    --solver-alt: #ffd300;
}
@keyframes colorShift {
    0%, 100% {
        --solver-color: #a020f0;
        --solver-glow: #ff00ff;
        --solver-alt: #ffd300;
    }
    50% {
        --solver-color: #ffd300;
        --solver-glow: #fff34d;
        --solver-alt: #a020f0;
    }
}

/* === Background with Movement === */
.solver-bg {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: -5;
    perspective: 1000px;
    overflow: hidden;
    animation: bgDrift 20s infinite alternate ease-in-out;
}

.solver-bg img {
    width: 520px;
    opacity: 0.18;
    transform-origin: center;
    filter: drop-shadow(0 0 80px var(--solver-color))
            drop-shadow(0 0 150px var(--solver-glow))
            blur(3px);
    mix-blend-mode: screen;
    animation: bgFloat 8s ease-in-out infinite alternate,
               bgRotate 60s linear infinite,
               bgPulse 5s ease-in-out infinite alternate;
}

/* === Keyframes for movement === */
@keyframes bgFloat {
    0%   { transform: translateY(0px) scale(1); }
    100% { transform: translateY(-25px) scale(1.1); }
}
@keyframes bgRotate {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
@keyframes bgDrift {
    0%   { transform: translate(0px, 0px); }
    100% { transform: translate(40px, -40px); }
}
@keyframes bgPulse {
    0%   { filter: drop-shadow(0 0 60px var(--solver-color)) blur(3px); }
    100% { filter: drop-shadow(0 0 120px var(--solver-glow)) blur(5px); }
}

.solver-bg img {
    width: 520px;
    opacity: 0.15;
    filter: drop-shadow(0 0 80px var(--solver-color))
            drop-shadow(0 0 120px var(--solver-glow))
            blur(4px);
    animation: bgRotate 50s linear infinite, bgFloat 15s ease-in-out infinite alternate;
}

/* Layered Energies */
.solver-glow {
    position: fixed;
    inset: 0;
    background: radial-gradient(circle at center, rgba(255, 255, 255, 0.15), transparent 70%);
    animation: auraPulse 4s infinite alternate, colorShift 10s ease-in-out infinite alternate;
    z-index: -4;
}
.solver-energy {
    position: fixed;
    inset: 0;
    background: repeating-linear-gradient(45deg, rgba(255,255,255,0.02) 0px, rgba(0,0,0,0.03) 3px);
    z-index: -3;
    animation: energyWave 8s linear infinite;
}
.solver-distortion {
    position: fixed;
    inset: 0;
    background: radial-gradient(circle, rgba(255,255,255,0.05) 1%, transparent 60%);
    animation: distortionPulse 6s infinite alternate ease-in-out;
    mix-blend-mode: overlay;
    z-index: -2;
}

#solverParticles, #solverOrbs, #solverArcs {
    position: fixed;
    inset: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    z-index: -1;
}

/* === Animations === */
@keyframes bgRotate { 100% { transform: rotate(360deg); } }
@keyframes bgFloat { 0% { transform: translateY(0); } 100% { transform: translateY(-20px); } }
@keyframes bgDrift { 0% { transform: translate(0,0); } 100% { transform: translate(40px,-40px); } }
@keyframes auraPulse { 0% { opacity: 0.2; transform: scale(1); } 100% { opacity: 0.4; transform: scale(1.2); } }
@keyframes energyWave { 100% { background-position: 1000px 1000px; } }
@keyframes distortionPulse { 0% { transform: scale(1); opacity: 0.15; } 100% { transform: scale(1.2); opacity: 0.3; } }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

/* === Glitch & Card Styling === */
.glitch {
    position: relative;
    font-size: 2.6rem;
    letter-spacing: 2px;
    color: var(--solver-glow);
    text-transform: uppercase;
    animation: glitchSkew 1.5s infinite linear alternate, colorShift 10s ease-in-out infinite alternate;
    text-shadow: 0 0 15px var(--solver-color), 0 0 30px var(--solver-glow), 0 0 60px var(--solver-alt);
    filter: contrast(1.3) brightness(1.2);
}
.glitch::before,
.glitch::after {
    content: attr(data-text);
    position: absolute;
    left: 0;
    width: 100%;
}
.glitch::before {
    color: #00ffff;
    animation: glitchShift1 2s infinite ease-in-out alternate-reverse;
}
.glitch::after {
    color: var(--solver-color);
    animation: glitchShift2 2.5s infinite ease-in-out alternate;
}
@keyframes glitchShift1 { 20% { transform: translate(-3px, -2px); } 40% { transform: translate(3px, 2px); } }
@keyframes glitchShift2 { 25% { transform: translate(2px, 3px); } 60% { transform: translate(-2px, -1px); } }
@keyframes glitchSkew { 40% { transform: skew(-3deg); } 60% { transform: skew(2deg); } }

/* === Card === */
.solver-card {
    background: linear-gradient(135deg, rgba(30, 0, 60, 0.95), rgba(10, 0, 30, 0.9));
    border: 1px solid var(--solver-color);
    box-shadow: 0 0 30px var(--solver-color), inset 0 0 25px var(--solver-alt);
    transition: 0.4s ease-in-out;
    animation: colorShift 10s ease-in-out infinite alternate;
    position: relative;
}
.solver-card::after {
    content: "";
    position: absolute;
    inset: 0;
    border: 2px dashed rgba(255,255,255,0.05);
    border-radius: 20px;
    animation: borderPulse 5s infinite alternate ease-in-out;
}
@keyframes borderPulse {
    0% { opacity: 0.2; filter: blur(2px); }
    100% { opacity: 0.7; filter: blur(4px); }
}
.solver-card:hover {
    transform: scale(1.1);
    box-shadow: 0 0 60px var(--solver-glow), inset 0 0 40px var(--solver-color);
}

/* === Text Glow === */
.text-glow {
    color: var(--solver-glow);
    text-shadow: 0 0 10px var(--solver-glow), 0 0 30px var(--solver-color), 0 0 50px var(--solver-alt);
}

</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    /* === PARTICLES === */
    const canvas = document.getElementById("solverParticles");
    const ctx = canvas.getContext("2d");
    const orbCanvas = document.getElementById("solverOrbs");
    const oCtx = orbCanvas.getContext("2d");
    const arcCanvas = document.getElementById("solverArcs");
    const aCtx = arcCanvas.getContext("2d");

    function resize() {
        [canvas, orbCanvas, arcCanvas].forEach(c => {
            c.width = window.innerWidth;
            c.height = window.innerHeight;
        });
    }
    resize();
    window.addEventListener("resize", resize);

    const mouse = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
    window.addEventListener("mousemove", e => { mouse.x = e.x; mouse.y = e.y; });

    // Particles
    const particles = Array.from({ length: 120 }, () => ({
        x: Math.random() * innerWidth,
        y: Math.random() * innerHeight,
        r: Math.random() * 2 + 1,
        dx: (Math.random() - 0.5) * 1.2,
        dy: (Math.random() - 0.5) * 1.2,
    }));

    function drawParticles() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => {
            const dist = Math.hypot(mouse.x - p.x, mouse.y - p.y);
            const intensity = Math.max(0, 1 - dist / 300);
            p.x += p.dx + (mouse.x - p.x) * 0.0005;
            p.y += p.dy + (mouse.y - p.y) * 0.0005;
            if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
            if (p.y < 0 || p.y > canvas.height) p.dy *= -1;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255, 255, 0, ${0.2 + intensity * 0.6})`;
            ctx.shadowColor = "rgba(255, 0, 255, 0.6)";
            ctx.shadowBlur = 20;
            ctx.fill();
        });
        requestAnimationFrame(drawParticles);
    }

    // Orbs
    const orbs = Array.from({ length: 8 }, () => ({
        angle: Math.random() * Math.PI * 2,
        radius: 120 + Math.random() * 250,
        speed: 0.001 + Math.random() * 0.003,
        size: 5 + Math.random() * 8
    }));

    function drawOrbs() {
        oCtx.clearRect(0, 0, orbCanvas.width, orbCanvas.height);
        const cx = orbCanvas.width / 2;
        const cy = orbCanvas.height / 2;
        orbs.forEach(o => {
            o.angle += o.speed;
            const x = cx + Math.cos(o.angle) * o.radius;
            const y = cy + Math.sin(o.angle) * o.radius;
            oCtx.beginPath();
            oCtx.arc(x, y, o.size, 0, Math.PI * 2);
            oCtx.fillStyle = `rgba(160, 32, 240, 0.25)`;
            oCtx.shadowColor = '#ff00ff';
            oCtx.shadowBlur = 30;
            oCtx.fill();
        });
        requestAnimationFrame(drawOrbs);
    }

    // Electric arcs
    function drawArcs() {
        aCtx.clearRect(0, 0, arcCanvas.width, arcCanvas.height);
        const cx = arcCanvas.width / 2, cy = arcCanvas.height / 2;
        for (let i = 0; i < 3; i++) {
            aCtx.beginPath();
            aCtx.moveTo(cx + Math.random() * 100 - 50, cy + Math.random() * 50 - 25);
            for (let j = 0; j < 10; j++) {
                aCtx.lineTo(cx + Math.random() * 400 - 200, cy + Math.random() * 200 - 100);
            }
            aCtx.strokeStyle = `rgba(255, ${Math.random() * 255}, 255, 0.2)`;
            aCtx.lineWidth = 1.5;
            aCtx.shadowBlur = 10;
            aCtx.shadowColor = '#fff';
            aCtx.stroke();
        }
        setTimeout(drawArcs, 300);
    }

    drawParticles();
    drawOrbs();
    drawArcs();

    const music = document.getElementById("solverMusic");
    music.volume = 0.6;
    const playMusic = () => { music.play().catch(()=>{}); document.removeEventListener('click', playMusic); };
    document.addEventListener('click', playMusic);
});
</script>
@endsection
