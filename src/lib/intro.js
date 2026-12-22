// Animación de entrada (template-parts/intro.php). Inspirada en el preloader de lauraelenamartinez.com:
// palabras que suben desde una máscara, barra que se llena y cortina que se levanta. Aquí con "Sip, smile, repeat."
// y los osos 03 → 04 → 06 → 08 turnándose (uno a la vez, BRIEF 8). Clic, tap o Esc la saltan.
// Al terminar: quita <html class="intro-on"> y avisa con el evento "bobalicious:intro-done" (abre la bienvenida).
const EXPO_OUT = "cubic-bezier(0.16, 1, 0.3, 1)"
const EXPO_IN = "cubic-bezier(0.7, 0, 0.84, 0)"
const EXPO_IN_OUT = "cubic-bezier(0.87, 0, 0.13, 1)"
const BOUNCE = "cubic-bezier(0.34, 1.56, 0.64, 1)"
export const INTRO_DONE = "bobalicious:intro-done"

const wait = ms => new Promise(r => setTimeout(r, ms))

function imagesReady(imgs, max = 1200) {
  const all = Promise.all(imgs.map(i => (i.decode ? i.decode().catch(() => {}) : Promise.resolve())))
  return Promise.race([all, wait(max)])
}

export function initIntro() {
  const root = document.documentElement
  const el = document.querySelector("[data-intro]")
  window.bobaliciousIntro = true
  if (!el || !root.classList.contains("intro-on") || !el.animate) {
    root.classList.remove("intro-on")
    return
  }

  const words = [...el.querySelectorAll(".intro-word > span")]
  const bears = [...el.querySelectorAll(".intro-bear")]
  const bar = el.querySelector(".intro-bar i")
  let finished = false
  const running = []
  const play = (node, frames, opts) => {
    const a = node.animate(frames, { fill: "forwards", ...opts })
    running.push(a)
    return a
  }

  const finish = () => {
    if (finished) return
    finished = true
    running.forEach(a => a.cancel())
    el.remove()
    root.classList.remove("intro-on")
    window.bobaliciousIntroDone = true
    window.dispatchEvent(new Event(INTRO_DONE))
  }

  // Saltar: clic/tap en la pantalla o Esc
  const skip = () => {
    if (finished) return
    const a = play(el, [{ opacity: 1 }, { opacity: 0 }], { duration: 250, easing: "ease-out" })
    a.onfinish = finish
  }
  el.addEventListener("click", skip, { once: true })
  window.addEventListener("keydown", e => e.key === "Escape" && skip(), { once: true })

  imagesReady(bears).then(() => {
    if (finished) return
    const STEP = 430 // ritmo entre palabras / osos

    // Osos: entra uno, sale el anterior (nunca dos a la vez)
    bears.forEach((bear, i) => {
      const t = 80 + i * STEP
      play(bear, [{ opacity: 0, transform: "translateY(24px) scale(0.6) rotate(-8deg)" }, { opacity: 1, transform: "none" }], {
        duration: 520,
        delay: t,
        easing: BOUNCE,
      })
      if (i < bears.length - 1) {
        play(bear, [{ opacity: 1, transform: "none" }, { opacity: 0, transform: "scale(0.8)" }], {
          duration: 140,
          delay: t + STEP - 140, // termina justo cuando entra el siguiente: nunca se ven dos
          easing: "ease-in",
        })
      }
    })

    // Palabras: suben desde la máscara, escalonadas
    words.forEach((w, i) => {
      play(w, [{ transform: "translateY(110%)" }, { transform: "translateY(0)" }], { duration: 800, delay: 80 + i * STEP, easing: EXPO_OUT })
    })

    // Barra
    const lastIn = 80 + (bears.length - 1) * STEP
    play(bar, [{ transform: "scaleX(0)" }, { transform: "scaleX(1)" }], { duration: lastIn + 300, delay: 120, easing: "cubic-bezier(0.45, 0, 0.55, 1)" })

    // Salida: palabras y oso suben, luego la cortina se levanta
    const out = lastIn + 700
    words.forEach((w, i) => {
      play(w, [{ transform: "translateY(0)" }, { transform: "translateY(-110%)" }], { duration: 550, delay: out + i * 60, easing: EXPO_IN })
    })
    const lastBear = bears[bears.length - 1]
    play(lastBear, [{ opacity: 1, transform: "none" }, { opacity: 0, transform: "translateY(-40px) scale(1.05)" }], {
      duration: 500,
      delay: out,
      easing: EXPO_IN,
    })
    play(el.querySelector(".intro-bar"), [{ opacity: 1 }, { opacity: 0 }], { duration: 300, delay: out, easing: "ease-in" })
    const curtain = play(el, [{ clipPath: "inset(0 0 0 0)" }, { clipPath: "inset(0 0 100% 0)" }], {
      duration: 900,
      delay: out + 420,
      easing: EXPO_IN_OUT,
    })
    curtain.onfinish = finish
  })
}
