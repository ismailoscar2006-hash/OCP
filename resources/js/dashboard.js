import './bootstrap';
import Chart from 'chart.js/auto';
import { evaluatePollutionNotificationsFromLatestData } from './airsafi-notify';

const REFRESH_MS = 60000;
const API_LATEST = '/api/latest-data';

const chartNode = document.getElementById('airChart');
const syncIndicator = document.getElementById('airsafi-sync-indicator');
const scenarioBanner = document.getElementById('live-scenario-banner');
const alertsList = document.getElementById('airsafi-alerts-list');

let chart;

const SCENARIO_BANNER_CLASSES = {
    S1: 'rounded-3xl border-2 border-emerald-400/45 bg-emerald-500/15 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10',
    S2: 'rounded-3xl border-2 border-amber-300/45 bg-amber-500/15 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10',
    S3: 'rounded-3xl border-2 border-orange-400/45 bg-orange-500/15 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10',
    S4: 'rounded-3xl border-2 border-rose-400/50 bg-rose-500/20 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10',
    NO_DATA: 'rounded-3xl border-2 border-sky-300/45 bg-sky-500/15 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10',
    default: 'rounded-3xl border-2 border-sky-300/45 bg-sky-500/15 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10',
};

const RISK_BADGE_CLASSES = {
    green: 'risk-badge risk-green',
    yellow: 'risk-badge risk-yellow',
    orange: 'risk-badge risk-orange',
    red: 'risk-badge risk-red',
    blue: 'risk-badge risk-blue',
    default: 'risk-badge risk-blue',
};

function buildChart(data) {
    const common = {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Émission',
                    data: data.emissions,
                    borderColor: '#2dd4bf',
                    backgroundColor: 'rgba(45, 212, 191, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                },
                {
                    label: 'Pression',
                    data: data.pressure,
                    borderColor: '#60a5fa',
                    backgroundColor: 'rgba(96, 165, 250, 0.08)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            animation: { duration: 520, easing: 'easeOutQuad' },
            plugins: {
                legend: {
                    labels: { color: '#94a3b8' },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#94a3b8', maxRotation: 45 },
                    grid: { color: 'rgba(148, 163, 184, 0.12)' },
                },
                y: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(148, 163, 184, 0.12)' },
                },
            },
        },
    };

    if (chart) {
        chart.data.labels = data.labels;
        chart.data.datasets[0].data = data.emissions;
        chart.data.datasets[1].data = data.pressure;
        chart.update();
    } else if (chartNode) {
        chart = new Chart(chartNode, common);
    }
}

function setText(id, text) {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = text ?? '—';
    }
}

function setSyncVisible(visible) {
    if (!syncIndicator) {
        return;
    }
    if (visible) {
        syncIndicator.classList.remove('translate-y-2', 'opacity-0');
        syncIndicator.classList.add('translate-y-0', 'opacity-100');
    } else {
        syncIndicator.classList.add('translate-y-2', 'opacity-0');
        syncIndicator.classList.remove('translate-y-0', 'opacity-100');
    }
}

function updateScenarioBanner(scenario) {
    if (!scenarioBanner) {
        return;
    }
    const key = scenario && SCENARIO_BANNER_CLASSES[scenario] ? scenario : 'default';
    scenarioBanner.className = SCENARIO_BANNER_CLASSES[key] || SCENARIO_BANNER_CLASSES.default;
}

function updateRiskBadge(risk) {
    const wrap = document.getElementById('live-risk-wrap');
    if (!wrap) {
        return;
    }
    const r = (risk || 'blue').toLowerCase();
    const cls = RISK_BADGE_CLASSES[r] || RISK_BADGE_CLASSES.default;
    wrap.className = cls;
}

function escapeHtml(s) {
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function renderAlertsList(items) {
    if (!alertsList) {
        return;
    }
    if (!items || !items.length) {
        alertsList.innerHTML = '<li class="text-slate-500" data-empty-alerts>Aucune alerte active.</li>';
        return;
    }
    alertsList.innerHTML = items
        .map(
            (a) =>
                `<li class="rounded-xl border border-rose-500/30 bg-rose-950/25 p-3 text-slate-200 transition duration-150 hover:border-rose-400/40"><strong class="text-rose-300">${escapeHtml(String(a.level || '').toUpperCase())}</strong> — ${escapeHtml(String(a.message || ''))}</li>`
        )
        .join('');
}

function applyDashboardPayload(data) {
    const d = data.decision_block || {};
    setText('live-scenario', d.scenario ?? data.scenario ?? '—');
    setText('live-risk', d.risk != null ? `Risk: ${d.risk}` : '—');
    setText('live-decision', d.decision ?? data.decision ?? '—');
    setText('live-explanation', d.explanation ?? data.explanation ?? '—');

    const m = data.measurement;
    if (m && m.value != null) {
        setText('live-emission-val', String(m.value));
    }

    const w = data.weather;
    if (w) {
        setText('live-wind-speed', w.wind_speed != null ? String(w.wind_speed) : '—');
        setText('live-wind-dir', w.wind_direction ? String(w.wind_direction) : '—');
        setText('live-pressure', w.pressure != null ? String(w.pressure) : '—');
    }

    setText('live-updated', data.updated_at ? new Date(data.updated_at).toLocaleTimeString() : '—');

    updateScenarioBanner(d.scenario ?? data.scenario);
    updateRiskBadge(d.risk ?? data.risk);

    if (data.chart && chartNode) {
        buildChart(data.chart);
    }

    if (data.map && typeof window.__AIRSafiApplyMapPayload === 'function') {
        window.__AIRSafiApplyMapPayload(data.map, { animate: true });
    }

    renderAlertsList(data.alerts);
}

async function refreshLatestDataAll() {
    if (!document.getElementById('live-scenario')) {
        return;
    }

    setSyncVisible(true);
    try {
        const res = await fetch(API_LATEST, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (!res.ok) {
            return;
        }
        const data = await res.json();
        applyDashboardPayload(data);
        evaluatePollutionNotificationsFromLatestData(data);
        triggerDashboardUpdatePulse();
    } catch {
        /* ignore */
    } finally {
        setTimeout(() => setSyncVisible(false), 380);
    }
}

if (chartNode) {
    let initialSyncDone = false;
    const kickInitialSync = () => {
        if (initialSyncDone) {
            return;
        }
        initialSyncDone = true;
        void refreshLatestDataAll();
    };
    document.addEventListener('airsafi-map-ready', kickInitialSync, { once: true });
    setTimeout(kickInitialSync, 3200);
    setInterval(refreshLatestDataAll, REFRESH_MS);
}

const DASHBOARD_PULSE_SELECTORS = [
    '#live-scenario-banner',
    '#airsafi-card-emission',
    '#airsafi-card-wind',
    '#airsafi-card-pressure',
    '#airsafi-chart-panel',
    '#airsafi-alerts-panel',
];

function triggerDashboardUpdatePulse() {
    DASHBOARD_PULSE_SELECTORS.forEach((sel) => {
        const el = document.querySelector(sel);
        if (!el) {
            return;
        }
        el.classList.remove('update-effect');
        void el.offsetWidth;
        el.classList.add('update-effect');
        const onEnd = (e) => {
            if (e.animationName !== 'airsafiPulse') {
                return;
            }
            el.removeEventListener('animationend', onEnd);
            el.classList.remove('update-effect');
        };
        el.addEventListener('animationend', onEnd);
    });
}
