import site from "./data"

/**
 * Consentimiento de cookies (BRIEF 5.4). Guarda la elección en localStorage y avisa a Google Consent Mode v2.
 * El valor por defecto (todo denegado) y la elección guardada se aplican antes del GTM, en <head> (functions.php).
 *
 * Guardado: { v: versión, t: fecha, a: analítica (GA4), m: marketing (Meta Pixel) }
 */

const KEY = "bobalicious_consent"
const MAX_AGE = 365 * 24 * 60 * 60 * 1000 // se vuelve a preguntar a los 12 meses
export const OPEN_EVENT = "bobalicious:cookie-settings"

const version = () => Number(site.cookies?.version || 1)

export function readConsent() {
  try {
    const c = JSON.parse(localStorage.getItem(KEY))
    if (c && c.v === version() && Date.now() - c.t < MAX_AGE) return c
  } catch (e) {}
  return null
}

function gtag() {
  window.dataLayer = window.dataLayer || []
  window.dataLayer.push(arguments)
}

export function saveConsent({ analytics, marketing }) {
  const c = { v: version(), t: Date.now(), a: !!analytics, m: !!marketing }
  try {
    localStorage.setItem(KEY, JSON.stringify(c))
  } catch (e) {}
  const ads = c.m ? "granted" : "denied"
  gtag("consent", "update", {
    analytics_storage: c.a ? "granted" : "denied",
    ad_storage: ads,
    ad_user_data: ads,
    ad_personalization: ads,
  })
  window.dataLayer.push({ event: "cookie_consent_update", consent_analytics: c.a, consent_marketing: c.m })
  return c
}

/** Abre el panel de ajustes (lo usa el link "Cookie Settings" del footer). */
export function openCookieSettings() {
  window.dispatchEvent(new CustomEvent(OPEN_EVENT))
}

/** Cualquier botón con data-cookie-settings (p. ej. el shortcode en Privacy) abre el panel. */
export function initCookieLinks() {
  document.addEventListener("click", (e) => {
    if (e.target.closest("[data-cookie-settings]")) openCookieSettings()
  })
}
