// Carruseles de tarjetas: 3 a la vista en escritorio (2 en tablet); si hay más, se avanza con las flechas
// (bobalicious_carousel_arrows() en inc/helpers.php) o deslizando. Las flechas se ocultan si todo cabe.
export function initCarousels() {
  document.querySelectorAll("[data-carousel-arrows]").forEach((arrows) => {
    const track = document.getElementById(arrows.dataset.carouselArrows)
    if (!track) return
    const prev = arrows.querySelector("[data-carousel-prev]")
    const next = arrows.querySelector("[data-carousel-next]")

    const slideStep = () => {
      const first = track.firstElementChild
      if (!first) return track.clientWidth
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0
      return first.getBoundingClientRect().width + gap
    }
    // Avanza una "página" (las tarjetas que se ven completas)
    const page = () => Math.max(1, Math.floor((track.clientWidth + 1) / slideStep())) * slideStep()

    const update = () => {
      const overflow = track.scrollWidth > track.clientWidth + 4
      arrows.hidden = !overflow
      prev.disabled = track.scrollLeft <= 4
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4
    }

    prev.addEventListener("click", () => track.scrollBy({ left: -page(), behavior: "smooth" }))
    next.addEventListener("click", () => track.scrollBy({ left: page(), behavior: "smooth" }))
    track.addEventListener("scroll", update, { passive: true })
    new ResizeObserver(update).observe(track)
    update()
  })
  initDots()
}

// Móvil: puntos bajo los carruseles que se deslizan (uno por tarjeta; el activo sigue al scroll, clic = ir a esa tarjeta).
// Solo se muestran si el carrusel no cabe (en md+ los oculta el CSS; ahí están las flechas).
function initDots() {
  document.querySelectorAll(".carousel-track").forEach((track) => {
    const slides = [...track.children]
    if (slides.length < 2) return
    const dots = document.createElement("div")
    dots.className = "carousel-dots"
    dots.hidden = true
    const label = track.getAttribute("aria-label") || "slide"
    const buttons = slides.map((slide, i) => {
      const b = document.createElement("button")
      b.type = "button"
      b.setAttribute("aria-label", `Go to ${i + 1} of ${slides.length}`)
      b.addEventListener("click", () => track.scrollTo({ left: slide.offsetLeft - track.offsetLeft - parseFloat(getComputedStyle(track).paddingLeft || 0), behavior: "smooth" }))
      dots.appendChild(b)
      return b
    })
    track.after(dots)

    const update = () => {
      dots.hidden = track.scrollWidth <= track.clientWidth + 4
      const max = track.scrollWidth - track.clientWidth
      // Al final del scroll, el último; si no, la tarjeta más cercana al borde izquierdo
      let active = 0
      if (max > 0 && track.scrollLeft >= max - 4) active = slides.length - 1
      else {
        let best = Infinity
        slides.forEach((s, i) => {
          const d = Math.abs(s.getBoundingClientRect().left - track.getBoundingClientRect().left)
          if (d < best) { best = d; active = i }
        })
      }
      buttons.forEach((b, i) => b.setAttribute("aria-current", i === active ? "true" : "false"))
    }
    track.addEventListener("scroll", update, { passive: true })
    new ResizeObserver(update).observe(track)
    update()
  })
}
