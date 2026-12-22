/**
 * Animación de entrada al hacer scroll. Se repite cada vez que se vuelve a una sección:
 * cuando un elemento sale por completo de la pantalla regresa a su estado inicial (oculto)
 * y la próxima vez que entra se anima de nuevo.
 * Solo corre si <html> tiene .motion-ok (script en <head>, functions.php), es decir:
 * animaciones activas en inc/config.php y sin prefers-reduced-motion.
 * Los mismos selectores están en src/index.css (los oculta hasta que entran en pantalla).
 */
const SELECTOR =
  'main > section:not(:first-child) :is(h2.display, .eyebrow, .card, .postal, .faq-item, [data-reveal])'

// Proporción visible para animar la entrada; la salida se cuenta solo cuando ya no se ve nada (0).
const ENTER_RATIO = 0.12

export function initReveal() {
  const root = document.documentElement
  if (!root.classList.contains("motion-ok")) return
  window.bobaliciousReveal = true

  const els = [...document.querySelectorAll(SELECTOR)]
  if (!("IntersectionObserver" in window)) {
    els.forEach((el) => el.classList.add("rv-in"))
    return
  }

  // Escalonado: hermanos del mismo contenedor entran uno tras otro (máx. 5 pasos).
  const groups = new Map()
  const groupOf = new Map()
  els.forEach((el) => {
    const key = el.closest("li, .snap-start")?.parentElement || el.parentElement
    const list = groups.get(key) || []
    el.style.setProperty("--rv-delay", `${Math.min(list.length, 5) * 90}ms`)
    list.push(el)
    groups.set(key, list)
    groupOf.set(el, key)
  })

  const isCarousel = (key) => key && key.scrollWidth > key.clientWidth + 4
  const inViewport = (el) => {
    const r = el.getBoundingClientRect()
    return r.bottom > 0 && r.top < window.innerHeight
  }

  const show = (el) => el.classList.add("rv-in")
  // Quitar la clase reinicia la animación para la próxima visita (el elemento ya está fuera de pantalla).
  const reset = (el) => el.classList.remove("rv-in")

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        const el = entry.target
        const key = groupOf.get(el)

        if (entry.isIntersecting && entry.intersectionRatio >= ENTER_RATIO) {
          // Carrusel horizontal: los que están fuera de pantalla a la derecha nunca "entran"; se revelan juntos.
          if (isCarousel(key)) groups.get(key).forEach(show)
          else show(el)
          return
        }

        if (!entry.isIntersecting) {
          // En un carrusel, una tarjeta que solo salió de lado no se reinicia mientras el carrusel siga a la vista.
          if (isCarousel(key) && inViewport(key)) return
          reset(el)
        }
      })
    },
    { threshold: [0, ENTER_RATIO] }
  )
  els.forEach((el) => io.observe(el))
}
