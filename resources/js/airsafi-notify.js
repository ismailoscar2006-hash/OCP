/** Seuils alignés sur AirDecisionService::classifyEmission (high ≥ 60, very_high ≥ 80). */
const HIGH_EMISSION_MIN = 60;

/**
 * Toast plein HTML/CSS (pas de framework).
 * @param {string} message
 */
export function showAirSafiAlert(message) {
    const box = document.getElementById('airsafi-alert-box');
    if (!box || message == null || message === '') {
        return;
    }
    box.textContent = message;
    box.classList.remove('airsafi-alert-box--hidden');
    if (showAirSafiAlert._timer) {
        clearTimeout(showAirSafiAlert._timer);
    }
    showAirSafiAlert._timer = setTimeout(() => {
        box.classList.add('airsafi-alert-box--hidden');
    }, 4000);
}

/**
 * @param {Record<string, unknown>} data — payload /api/latest-data
 */
export function evaluatePollutionNotificationsFromLatestData(data) {
    if (!data) {
        return;
    }
    const scenario = data.decision_block?.scenario ?? data.scenario;
    const raw =
        data.emission_value != null
            ? Number(data.emission_value)
            : data.emission != null
              ? Number(data.emission)
              : data.measurement?.value != null
                ? Number(data.measurement.value)
                : null;
    const val = Number.isFinite(raw) ? raw : null;
    const s4 = scenario === 'S4';
    const high = val != null && val >= HIGH_EMISSION_MIN;
    if (!s4 && !high) {
        return;
    }
    let msg;
    if (s4 && high) {
        msg = '⚠️ Scénario S4 — pollution élevée : risque critique pour Safi.';
    } else if (s4) {
        msg = '⚠️ Scénario S4 activé : risque pour Safi.';
    } else {
        msg = '⚠️ Pollution élevée — vigilance recommandée pour Safi.';
    }
    showAirSafiAlert(msg);
}

/**
 * @param {Record<string, unknown>} data — payload /monitoring/map-data
 */
export function evaluatePollutionNotificationsFromMapData(data) {
    if (!data) {
        return;
    }
    const raw = data.emission_value != null ? Number(data.emission_value) : null;
    const val = Number.isFinite(raw) ? raw : null;
    const zones = Array.isArray(data.zones) ? data.zones : [];
    const s4Zone = zones.some((z) => String(z.scenario) === 'S4');
    const high = val != null && val >= HIGH_EMISSION_MIN;
    if (!s4Zone && !high) {
        return;
    }
    let msg;
    if (s4Zone && high) {
        msg = '⚠️ Zone S4 en alerte — émissions élevées : risque pour Safi.';
    } else if (s4Zone) {
        msg = '⚠️ Zone S4 en alerte sur la carte — vigilance.';
    } else {
        msg = '⚠️ Pollution élevée — vigilance recommandée pour Safi.';
    }
    showAirSafiAlert(msg);
}
