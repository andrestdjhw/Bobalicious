// Marca el chip de la categoría visible en /menu/ y lo mantiene a la vista en la barra horizontal
export function initMenuChips() {
  const nav = document.querySelector("[data-menu-chips]")
  if (!nav) return

  const links = [...nav.querySelectorAll("a[href^='#']")]
  const sections = links.map(a => document.getElementById(a.hash.slice(1))).filter(Boolean)

  const setActive = id => {
    links.forEach(a => {
      const active = a.hash === "#" + id
      a.setAttribute("aria-current", active ? "true" : "false")
      if (active) {
        const list = a.closest("ul")
        list.scrollTo({ left: a.parentElement.offsetLeft - list.clientWidth / 2 + a.offsetWidth / 2, behavior: "smooth" })
      }
    })
  }

  const observer = new IntersectionObserver(
    entries => entries.forEach(e => e.isIntersecting && setActive(e.target.id)),
    { rootMargin: "-40% 0px -55% 0px" }
  )
  sections.forEach(s => observer.observe(s))
}
