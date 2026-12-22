// Hover 3D de las tarjetas (.card y cajas con data-tilt): siguen al cursor con una inclinación leve, suben y la sombra se alarga
// hacia el lado contrario; al salir vuelven con rebote (curva en src/index.css → .tilt).
// Solo con mouse y animaciones activas (<html class="motion-ok">). Se excluyen FAQ y tarjetas con formularios.
const MAX = 7 // grados

export function initCardTilt() {
  if (!document.documentElement.classList.contains("motion-ok")) return
  if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return

  document.querySelectorAll(".card, [data-tilt]").forEach((card) => {
    if (card.matches(".faq-item") || card.querySelector("form, input, textarea, select, details")) return
    card.classList.add("tilt")
    let frame = 0

    card.addEventListener("pointermove", (e) => {
      if (e.pointerType !== "mouse") return
      cancelAnimationFrame(frame)
      frame = requestAnimationFrame(() => {
        const r = card.getBoundingClientRect()
        const x = (e.clientX - r.left) / r.width - 0.5 // -0.5 … 0.5
        const y = (e.clientY - r.top) / r.height - 0.5
        // Tarjetas grandes se inclinan menos
        const k = Math.min(1, 380 / Math.max(r.width, r.height))
        card.style.setProperty("--ry", `${(x * MAX * 2 * k).toFixed(2)}deg`)
        card.style.setProperty("--rx", `${(-y * MAX * 2 * k).toFixed(2)}deg`)
        card.style.setProperty("--sx", `${(-x * 22).toFixed(1)}px`)
        card.style.setProperty("--sy", `${(-y * 14).toFixed(1)}px`)
        card.classList.add("is-tilting")
      })
    })

    card.addEventListener("pointerleave", () => {
      cancelAnimationFrame(frame)
      card.classList.remove("is-tilting")
      ;["--rx", "--ry", "--sx", "--sy"].forEach((v) => card.style.removeProperty(v))
    })
  })
}
