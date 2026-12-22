/**
 * Hero del Home: en escritorio, hero + cinta llenan la primera pantalla (.hero-screen en src/index.css).
 * El collage de fotos está diseñado a 600 px de alto; si la pantalla deja menos espacio, se escala para caber.
 */
export function initHeroFit() {
  const art = document.querySelector("[data-hero-art]")
  const inner = art?.firstElementChild
  if (!art || !inner) return

  const desktop = window.matchMedia("(min-width: 1024px)")
  const fit = () => {
    const scale = desktop.matches ? Math.min(1, art.clientHeight / 600) : 1
    inner.style.setProperty("--hero-art-scale", scale.toFixed(3))
  }

  new ResizeObserver(fit).observe(art)
  desktop.addEventListener("change", fit)
  fit()
}
