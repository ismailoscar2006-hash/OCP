import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { evaluatePollutionNotificationsFromMapData } from './airsafi-notify';

const RISK_FILL = {
    green: { fill: '#22c55e', stroke: '#15803d' },
    yellow: { fill: '#eab308', stroke: '#a16207' },
    orange: { fill: '#f97316', stroke: '#c2410c' },
    red: { fill: '#ef4444', stroke: '#b91c1c' },
    blue: { fill: '#38bdf8', stroke: '#0369a1' },
};

/** Heatmap : faible intensité = vert, élevée = rouge (zone industrielle = forte intensité) */
const PLUME_HEAT_GRADIENT = {
    0.05: '#14532d',
    0.15: '#22c55e',
    0.28: '#84cc16',
    0.42: '#ca8a04',
    0.55: '#eab308',
    0.68: '#fb923c',
    0.8: '#f97316',
    0.9: '#ef4444',
    1: '#7f1d1d',
};

function riskStyle(risk) {
    const r = (risk || 'blue').toLowerCase();
    return RISK_FILL[r] || RISK_FILL.blue;
}

function zoneScenarioStyle(zoneName) {
    const z = String(zoneName || '').toUpperCase();
    const m = { S1: 'green', S2: 'yellow', S3: 'orange', S4: 'red' };
    return riskStyle(m[z] || 'blue');
}

function escapeHtml(s) {
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function stationPopupHtml(st, emissionCap) {
    const cap = emissionCap != null ? Number(emissionCap) : null;
    const lines = [
        `<strong>${escapeHtml(st.name)}</strong><br>Zone : ${escapeHtml(st.zone || '—')}`,
    ];
    if (st.emission != null) {
        const capHint = cap && cap > 0 ? ` (réf. carte : 0–${cap})` : '';
        lines.push(`Dernier relevé : <strong>${escapeHtml(String(st.emission))}</strong>${capHint}`);
    } else {
        lines.push('Dernier relevé : <span style="opacity:.85">aucune mesure récente</span>');
    }
    return lines.join('<br>');
}

function pseudoRand(i, j) {
    const x = Math.sin(i * 12.9898 + j * 78.233) * 43758.5453;
    return x - Math.floor(x);
}

/**
 * Panache depuis OCP : direction imposée par l’API (vent / géométrie industrie → Safi),
 * intensité le long de l’axe (rouge près du site, jaune vers la ville, vert si faible).
 */
function buildOcpPlumePoints(ocp, weather, emissionValue, emissionCap, plumeVector, reachProbability, phase = 0) {
    const cap = emissionCap > 0 ? emissionCap : 120;
    const em = emissionValue != null ? Number(emissionValue) : cap * 0.38;
    const strength = Math.min(1, Math.max(0.12, em / cap));

    const dir = {
        uLat: Number(plumeVector?.u_lat) || 1,
        uLng: Number(plumeVector?.u_lng) || 0,
    };
    const nrm = Math.hypot(dir.uLat, dir.uLng) || 1;
    dir.uLat /= nrm;
    dir.uLng /= nrm;

    const perp = { uLat: -dir.uLng, uLng: dir.uLat };
    const pn = Math.hypot(perp.uLat, perp.uLng) || 1;
    perp.uLat /= pn;
    perp.uLng /= pn;

    const reach = Math.min(1, Math.max(0.06, Number(reachProbability) || 0.45));
    const windSp = Math.max(2.5, Math.min(44, Number(weather?.wind_speed) || 16));
    const press = Number(weather?.pressure);
    const p = Number.isFinite(press) ? press : 1013;
    const dispersion = 1 + Math.max(-8, Math.min(8, 1013 - p)) * 0.011;

    const breathe = 1 + 0.09 * Math.sin(phase);
    const steps = 40;
    const effectiveSteps = Math.max(10, Math.floor(steps * (0.32 + 0.68 * reach)));
    const baseAlong = 0.00036 * (windSp / 17) * strength * breathe * (0.55 + 0.45 * reach);
    const lateral0 = 0.0002 * dispersion * breathe;

    const points = [];

    for (let i = 0; i < effectiveSteps; i++) {
        const along01 = i / Math.max(1, effectiveSteps - 1);
        const t = along01;
        const along = i * baseAlong * (1 + t * 0.5);
        const decay = strength * Math.exp(-i * 0.168);
        const lanes = i < 5 ? 4 : i < 14 ? 7 : 11;
        const spreadW = lateral0 * (1 + i * 0.088);

        for (let j = -lanes; j <= lanes; j++) {
            const w = j * spreadW;
            const jn = j / Math.max(1, lanes);
            const sideFall = Math.exp(-jn * jn * 2.75);
            const jitter = (pseudoRand(i, j) - 0.5) * spreadW * 0.38;
            const lat = ocp.lat + dir.uLat * along + perp.uLat * (w + jitter);
            const lng = ocp.lng + dir.uLng * along + perp.uLng * (w + jitter);
            const wobble = 1 + 0.035 * Math.sin(phase * 1.35 + i * 0.18 + j * 0.12);

            const tailKeep = 0.38 + 0.62 * (1 - along01 * 0.82);
            const heatCore = decay * sideFall * wobble * tailKeep * (0.45 + 0.55 * reach);

            points.push({
                lat,
                lng,
                heat: Math.max(0.04, Math.min(1, heatCore)),
                along01,
                decay,
                sideFall,
            });
        }
    }

    return points;
}

/**
 * Couleur le long de l’axe : près industrie → rouge ; milieu → orange ; vers Safi → jaune ; faible → vert.
 */
function plumeCircleStyle(row, reachProb) {
    const { along01, decay, sideFall, heat } = row;
    const edge = decay * sideFall * reachProb;

    if (along01 < 0.2 && edge > 0.18) {
        return { fill: '#dc2626', stroke: '#7f1d1d', opacity: 0.54, radius: 360 };
    }
    if (along01 < 0.45 && edge > 0.12) {
        return { fill: '#ea580c', stroke: '#9a3412', opacity: 0.5, radius: 310 };
    }
    if (along01 < 0.72 && edge > 0.09) {
        return { fill: '#eab308', stroke: '#a16207', opacity: 0.47, radius: 275 };
    }
    if (along01 < 0.92 && edge > 0.06) {
        return { fill: '#ca8a04', stroke: '#854d0e', opacity: 0.4, radius: 235 };
    }
    if (heat > 0.1) {
        return { fill: '#65a30d', stroke: '#365314', opacity: 0.36, radius: 200 };
    }
    return { fill: '#16a34a', stroke: '#14532d', opacity: 0.32, radius: 175 };
}

function ocpPopupHtml(ocp, weather, emissionValue, cap, reach) {
    const dir = escapeHtml(String(weather?.wind_direction ?? '—'));
    const spd = weather?.wind_speed != null ? escapeHtml(String(weather.wind_speed)) : '—';
    const pr = weather?.pressure != null ? escapeHtml(String(weather.pressure)) : '—';
    const em =
        emissionValue != null
            ? `<strong>${escapeHtml(String(emissionValue))}</strong> / cap ${escapeHtml(String(cap ?? '—'))}`
            : '<span style="opacity:.85">valeur par défaut</span>';

    const pct = reach?.probability != null ? Math.round(Number(reach.probability) * 100) : '—';
    const lvl = escapeHtml(String(reach?.level ?? '—'));
    const lbl = reach?.label_fr ? escapeHtml(reach.label_fr) : '';
    const hint = reach?.hint_fr ? `<span style="opacity:.75;font-size:11px">${escapeHtml(reach.hint_fr)}</span>` : '';

    return [
        `<strong>${escapeHtml(ocp.label || 'OCP')}</strong> — source panache`,
        `<span style="display:inline-block;margin:6px 0;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;background:${lvl === 'high' ? 'rgba(239,68,68,0.25)' : 'rgba(34,197,94,0.2)'};color:${lvl === 'high' ? '#fecaca' : '#bbf7d0'}">Atteinte Safi : ${pct}% — ${lvl === 'high' ? 'ÉLEVÉ' : 'FAIBLE'}</span>`,
        lbl ? `<div style="margin:4px 0 8px;font-size:13px">${lbl}</div>` : '',
        `Vent : ${dir} — vitesse : ${spd}`,
        `Pression : ${pr} hPa`,
        `Émission (signal) : ${em}`,
        hint,
        '<div style="margin-top:8px;opacity:.7;font-size:11px">Simulation indicative (axe sud industriel → agglomération).</div>',
    ]
        .filter(Boolean)
        .join('<br>');
}

const mapNode = document.getElementById('map');
if (mapNode) {
    window.L = L;
    void import('leaflet.heat').then(() => {
        initAirSafiMap();
    });
}

function initAirSafiMap() {
    const map = L.map('map', {
        scrollWheelZoom: true,
        zoomControl: true,
    });

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 19,
    }).addTo(map);

    const layers = L.layerGroup().addTo(map);
    const plumeHeatLayers = L.layerGroup().addTo(map);
    const plumeCircleLayers = L.layerGroup().addTo(map);
    const stationLayers = L.layerGroup().addTo(map);
    const sourceLayers = L.layerGroup().addTo(map);

    const boundsCfg = window.__AIRSafiMapBounds;
    let initialFitDone = false;
    if (boundsCfg?.southWest && boundsCfg?.northEast) {
        const b = L.latLngBounds(boundsCfg.southWest, boundsCfg.northEast);
        map.setMaxBounds(b.pad(0.12));
    } else {
        map.setView([32.305, -9.235], 12);
        initialFitDone = true;
    }

    let lastPayload = null;
    const PLUME_ANIM_MS = 1000;

    function renderPlumeAnimationTick() {
        if (!lastPayload || typeof L.heatLayer !== 'function') {
            return;
        }
        const phase = Date.now() / 4000;
        const ocp = lastPayload.ocp_source || { lat: 32.276, lng: -9.248, label: 'OCP' };
        const weather = lastPayload.weather || {};
        const cap = lastPayload.emission_cap;
        const em = lastPayload.emission_value;
        const pv = lastPayload.plume_vector || { u_lat: 1, u_lng: 0 };
        const reachProb = lastPayload.reach?.probability ?? 0.45;

        plumeHeatLayers.clearLayers();
        plumeCircleLayers.clearLayers();

        const rows = buildOcpPlumePoints(ocp, weather, em, cap, pv, reachProb, phase);
        const heatData = rows.map((r) => [r.lat, r.lng, r.heat]);
        const maxI = Math.max(0.32, ...heatData.map((p) => p[2]));

        const heat = L.heatLayer(heatData, {
            radius: 36,
            blur: 24,
            max: maxI,
            minOpacity: 0.16,
            maxZoom: 18,
            gradient: PLUME_HEAT_GRADIENT,
        });
        plumeHeatLayers.addLayer(heat);

        const step = Math.max(1, Math.floor(rows.length / 92));
        for (let idx = 0; idx < rows.length; idx += step) {
            const row = rows[idx];
            if (row.heat < 0.1) {
                continue;
            }
            const st = plumeCircleStyle(row, reachProb);
            const c = L.circle([row.lat, row.lng], {
                radius: st.radius,
                color: st.stroke,
                weight: 1,
                fillColor: st.fill,
                fillOpacity: st.opacity,
                interactive: false,
            });
            plumeCircleLayers.addLayer(c);
        }
    }

    function dimOverlayVectorLayers() {
        [layers, stationLayers, sourceLayers].forEach((grp) => {
            grp.eachLayer((layer) => {
                try {
                    if (typeof layer.setStyle === 'function') {
                        layer.setStyle({ opacity: 0.15, fillOpacity: 0.06 });
                    }
                } catch {
                    /* ignore */
                }
            });
        });
    }

    function render(data) {
        lastPayload = data;
        layers.clearLayers();
        stationLayers.clearLayers();
        sourceLayers.clearLayers();

        (data.zones || []).forEach((zone) => {
            const latlngs = (zone.polygon || []).map(([lat, lng]) => [lat, lng]);
            if (!latlngs.length) {
                return;
            }
            const { fill, stroke } = riskStyle(zone.risk);
            const poly = L.polygon(latlngs, {
                color: stroke,
                weight: 2,
                fillColor: fill,
                fillOpacity: 0.12,
            });
            poly.bindPopup(
                `<strong>${zone.name}</strong><br>${zone.label || ''}<br><span style="opacity:.9">Scénario carte : ${zone.scenario || '—'}</span>`
            );
            layers.addLayer(poly);
        });

        const ocp = data.ocp_source || { lat: 32.276, lng: -9.248, label: 'OCP Safi' };
        const weather = data.weather || {};
        const cap = data.emission_cap;
        const reach = data.reach || {};

        const ocpMarker = L.circleMarker([ocp.lat, ocp.lng], {
            radius: 12,
            color: '#67e8f9',
            weight: 2,
            fillColor: '#0f172a',
            fillOpacity: 0.94,
        });
        ocpMarker.bindPopup(ocpPopupHtml(ocp, weather, data.emission_value, cap, reach));
        sourceLayers.addLayer(ocpMarker);

        const safi = data.safi_target;
        if (safi?.lat != null && safi?.lng != null) {
            const sm = L.circleMarker([safi.lat, safi.lng], {
                radius: 7,
                color: '#fde68a',
                weight: 2,
                fillColor: '#422006',
                fillOpacity: 0.85,
            });
            sm.bindPopup(
                `<strong>${escapeHtml(safi.label || 'Safi')}</strong><br><span style="opacity:.85">Référence « ville » pour le calcul d’atteinte du panache.</span>`
            );
            sourceLayers.addLayer(sm);
        }

        renderPlumeAnimationTick();

        (data.stations || []).forEach((st) => {
            const { fill, stroke } = zoneScenarioStyle(st.zone);
            const m = L.circleMarker([st.lat, st.lng], {
                radius: 9,
                color: '#0f172a',
                weight: 2,
                fillColor: fill,
                fillOpacity: 0.92,
            });
            m.bindPopup(stationPopupHtml(st, cap));
            stationLayers.addLayer(m);
        });

        if (!initialFitDone && boundsCfg?.southWest && boundsCfg?.northEast) {
            const b = L.latLngBounds(boundsCfg.southWest, boundsCfg.northEast);
            map.fitBounds(b, { padding: [18, 18] });
            initialFitDone = true;
        }
    }

    let firstMapDataPoll = true;
    const isDashboardWithMap = Boolean(document.getElementById('airChart') && document.getElementById('map'));

    function fadeMapShell(runUpdate) {
        const el = map.getContainer();
        if (!el) {
            runUpdate();
            return;
        }
        el.classList.add('airsafi-map-refresh-dim');
        dimOverlayVectorLayers();
        window.setTimeout(() => {
            runUpdate();
            window.requestAnimationFrame(() => {
                el.classList.remove('airsafi-map-refresh-dim');
            });
        }, 200);
    }

    async function loadMapData() {
        const res = await fetch('/monitoring/map-data', {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (!res.ok) {
            return;
        }
        const data = await res.json();
        const apply = () => {
            render(data);
            if (!isDashboardWithMap) {
                evaluatePollutionNotificationsFromMapData(data);
            }
        };
        if (firstMapDataPoll) {
            firstMapDataPoll = false;
            apply();
        } else {
            fadeMapShell(apply);
        }
    }

    const REFRESH_MS = 60000;

    window.__AIRSafiApplyMapPayload = (payload, options = {}) => {
        if (!payload) {
            return;
        }
        lastPayload = payload;
        const animate = options.animate !== false;
        if (animate) {
            fadeMapShell(() => render(payload));
        } else {
            render(payload);
        }
    };

    window.__AIRSafiReloadMapFromServer = loadMapData;

    loadMapData();

    if (!isDashboardWithMap) {
        setInterval(loadMapData, REFRESH_MS);
    }

    setInterval(() => renderPlumeAnimationTick(), PLUME_ANIM_MS);

    window.dispatchEvent(new CustomEvent('airsafi-map-ready'));
}
