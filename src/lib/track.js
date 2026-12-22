// Eventos de GA4 por dataLayer (BRIEF 9). Cualquier elemento con data-track manda su evento al hacer clic.
// data-track="order_click" data-location="home_hero" data-item="Thai Tea"

export function track(event, params = {}) {
  window.dataLayer = window.dataLayer || []
  window.dataLayer.push({ event, ...params })
}

export function isMobile() {
  return window.matchMedia("(max-width: 767px)").matches
}

// Links a Toast: pestaña nueva en escritorio, misma pestaña en móvil (BRIEF 4.0)
export function externalProps(location, event = "order_click") {
  const props = { "data-track": event, "data-location": location, "data-external": "toast" }
  if (!isMobile()) {
    props.target = "_blank"
    props.rel = "noopener"
  }
  return props
}

export function initTracking() {
  document.addEventListener("click", e => {
    const el = e.target.closest("[data-track], a[href^='tel:']")
    if (!el) return
    if (el.dataset.track) {
      const params = { button_location: el.dataset.location || "unknown" }
      if (el.dataset.item) params.item_name = el.dataset.item
      track(el.dataset.track, params)
    } else {
      track("phone_click", { button_location: el.dataset.location || "inline" })
    }
  })

  if (isMobile()) {
    document.querySelectorAll("[data-external][target='_blank']").forEach(a => a.removeAttribute("target"))
  }
}
