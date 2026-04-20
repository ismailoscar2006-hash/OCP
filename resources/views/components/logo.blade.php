<div class="airsafi54-logo" role="img" aria-label="AirSafi54 animated factory logo">
    <div class="airsafi54-factory" aria-hidden="true">🏭</div>

    <div class="airsafi54-smoke-text" aria-hidden="true">
        <span>A</span>
        <span>i</span>
        <span>r</span>
        <span>S</span>
        <span>a</span>
        <span>f</span>
        <span>i</span>
        <span>5</span>
        <span>4</span>
    </div>
</div>

<style>
    .airsafi54-logo {
        --logo-blue: #3b82f6;
        --logo-green: #22c55e;
        --logo-dark: #1f2937;
        --logo-bg: linear-gradient(135deg, rgba(34, 197, 94, 0.18), rgba(59, 130, 246, 0.18));

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.65rem;
        padding: 0.5rem 0.85rem;
        border-radius: 999px;
        background: var(--logo-bg);
        border: 1px solid rgba(148, 163, 184, 0.22);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        overflow: hidden;
    }

    .airsafi54-factory {
        font-size: clamp(1.4rem, 2.8vw, 1.9rem);
        line-height: 1;
        filter: drop-shadow(0 2px 5px rgba(31, 41, 55, 0.35));
        animation: airsafiFactoryFloat 3.2s ease-in-out infinite;
    }

    .airsafi54-smoke-text {
        display: inline-flex;
        align-items: center;
        gap: 0.02rem;
        white-space: nowrap;
        font-family: Outfit, Inter, "Segoe UI", Roboto, sans-serif;
        font-weight: 800;
        font-size: clamp(1rem, 2.8vw, 1.5rem);
        letter-spacing: 0.02em;
        line-height: 1;
    }

    .airsafi54-smoke-text span {
        display: inline-block;
        background: linear-gradient(90deg, var(--logo-blue), var(--logo-green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        opacity: 0;
        transform: translateX(-12px) translateY(6px) scale(0.96);
        animation: airsafiSmokeLetter 2.9s ease-in-out infinite;
        text-shadow: 0 0 10px rgba(34, 197, 94, 0.2);
    }

    .airsafi54-smoke-text span:nth-child(1) { animation-delay: 0.00s; }
    .airsafi54-smoke-text span:nth-child(2) { animation-delay: 0.08s; }
    .airsafi54-smoke-text span:nth-child(3) { animation-delay: 0.16s; }
    .airsafi54-smoke-text span:nth-child(4) { animation-delay: 0.24s; }
    .airsafi54-smoke-text span:nth-child(5) { animation-delay: 0.32s; }
    .airsafi54-smoke-text span:nth-child(6) { animation-delay: 0.40s; }
    .airsafi54-smoke-text span:nth-child(7) { animation-delay: 0.48s; }
    .airsafi54-smoke-text span:nth-child(8) { animation-delay: 0.56s; }
    .airsafi54-smoke-text span:nth-child(9) { animation-delay: 0.64s; }

    @keyframes airsafiSmokeLetter {
        0% {
            opacity: 0;
            transform: translateX(-14px) translateY(7px) scale(0.95);
            filter: blur(2px);
        }
        18% {
            opacity: 1;
            transform: translateX(0) translateY(0) scale(1);
            filter: blur(0);
        }
        62% {
            opacity: 1;
            transform: translateX(2px) translateY(-2px) scale(1);
            filter: blur(0);
        }
        100% {
            opacity: 0;
            transform: translateX(13px) translateY(-9px) scale(1.04);
            filter: blur(2px);
        }
    }

    @keyframes airsafiFactoryFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-2px); }
    }
    @media (max-width: 480px) {
        .airsafi54-logo {
            padding: 0.42rem 0.68rem;
            gap: 0.45rem;
        }
    }
</style>
