import React, { useEffect, useRef, useState } from "react"
import site from "../lib/data"
import { externalProps, track } from "../lib/track"
import { CloseIcon } from "./Icons"
import { INTRO_DONE } from "../lib/intro"

// Modal de bienvenida. Primera visita: se abre al terminar la animación de entrada (src/lib/intro.js); sin ella
// (prefers-reduced-motion o animaciones apagadas) sigue la regla de abajo. Copy literal del hero del Home (BRIEF 4.1); se apaga con 'welcome_modal' en inc/config.php.
// - Una vez por visitante cada 30 días (localStorage), a los 5 s o al bajar media página, lo que pase primero.
// - Nunca encima del aviso de cookies ni de otro <dialog> abierto (espera a que se cierren).
// - Escritorio: modal centrado. Móvil: hoja chica desde abajo (solo titular, texto y botones), sin fondo oscuro (no tapa la página; Google penaliza
//   los pop-ups que tapan el contenido en móvil).
// - BRIEF 8 (un oso por pantalla): mientras está abierto se esconden los osos de la página (body.welcome-open).
const KEY = "bobalicious_welcome"
const DAYS = 30
const DELAY = 5000

function seenRecently() {
  try {
    const t = Number(localStorage.getItem(KEY))
    return t && Date.now() - t < DAYS * 864e5
  } catch (e) {
    return true // sin localStorage no se puede recordar: mejor no mostrarlo en cada página
  }
}

function blocked() {
  return document.body.classList.contains("cookie-open") || document.querySelector("dialog[open]:not(#welcome-modal)")
}

export default function WelcomeModal() {
  const ref = useRef(null)
  const closeRef = useRef(null)
  const [open, setOpen] = useState(false)
  const desktop = typeof window !== "undefined" && window.matchMedia("(min-width: 768px)").matches

  useEffect(() => {
    if (!site.welcome || seenRecently()) return
    // Con la animación de entrada (src/lib/intro.js) abre en cuanto la cortina se levanta, aunque el aviso de
    // cookies esté pendiente (se esconde mientras la bienvenida está abierta y vuelve al cerrarla).
    if (document.documentElement.classList.contains("intro-on") && !window.bobaliciousIntroDone) {
      const onDone = () => setOpen(true)
      window.addEventListener(INTRO_DONE, onDone, { once: true })
      return () => window.removeEventListener(INTRO_DONE, onDone)
    }
    if (window.bobaliciousIntroDone) {
      setOpen(true)
      return
    }
    let fired = false
    let timer = 0
    let poll = 0
    const fire = () => {
      if (fired) return
      if (blocked()) {
        // Espera a que se cierre el aviso de cookies u otro modal y vuelve a intentar a los 5 s
        clearInterval(poll)
        poll = setInterval(() => {
          if (!blocked()) {
            clearInterval(poll)
            clearTimeout(timer)
            timer = setTimeout(fire, DELAY)
          }
        }, 500)
        return
      }
      fired = true
      window.removeEventListener("scroll", onScroll)
      setOpen(true)
    }
    const onScroll = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight
      if (max > 0 && window.scrollY / max >= 0.5) fire()
    }
    timer = setTimeout(fire, DELAY)
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => {
      clearTimeout(timer)
      clearInterval(poll)
      window.removeEventListener("scroll", onScroll)
    }
  }, [])

  useEffect(() => {
    const d = ref.current
    if (!d) return
    if (open && !d.open) {
      try {
        localStorage.setItem(KEY, String(Date.now()))
      } catch (e) {}
      desktop ? d.showModal() : d.show()
      closeRef.current?.focus({ preventScroll: true }) // foco en la X, no en el primer botón
      document.body.classList.add("welcome-open")
      track("welcome_modal_view")
    }
    if (!open && d.open) d.close()
    if (!open) document.body.classList.remove("welcome-open")
  }, [open])

  // En móvil (no modal) Esc también cierra
  useEffect(() => {
    if (!open) return
    const onKey = e => e.key === "Escape" && setOpen(false)
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [open])

  if (!site.welcome) return null
  const close = () => setOpen(false)

  return (
    <dialog
      id="welcome-modal"
      ref={ref}
      onClose={close}
      onClick={e => e.target === ref.current && close()}
      aria-labelledby="welcome-title"
      className="welcome-modal fixed inset-x-0 bottom-0 z-[60] m-0 mt-auto w-full max-w-none rounded-t-[32px] bg-foam p-0 text-tapioca shadow-[0_-12px_40px_rgba(42,31,102,0.28)] backdrop:bg-tapioca/60 backdrop:backdrop-blur-sm md:inset-0 md:m-auto md:w-[calc(100%-2rem)] md:max-w-[520px] md:rounded-card md:shadow-[0_30px_80px_rgba(42,31,102,0.35)]"
    >
      <div className="relative px-6 pt-7 pb-6 text-center md:px-10 md:pt-10 md:pb-9">
        <button type="button" ref={closeRef} onClick={close} className="absolute top-3 right-3 rounded-full p-2 text-boba hover:bg-lavender-light md:top-4 md:right-4" aria-label="Close">
          <CloseIcon />
        </button>
        <img src={site.bears?.boba} alt="" width="520" height="530" className="welcome-bear mx-auto -mt-1 mb-2 hidden w-[110px] md:block" />
        <span className="hidden rounded-pill border-2 border-lavender bg-white px-4 py-[6px] text-sm font-bold text-boba md:inline-block">✦ The sweetest stop on Broadway</span>
        <p className="mb-1.5 hidden text-[13px] font-bold tracking-[0.14em] text-boba uppercase md:mt-4 md:block">Boba, mochi donuts &amp; lattes in Wisconsin Dells</p>
        <h2 id="welcome-title" className="display text-[44px] text-boba md:text-[60px]">
          Sip, smile, <span className="text-sakura">repeat.</span>
        </h2>
        <p className="mx-auto mt-3 mb-6 max-w-[400px] text-[15px] leading-[1.55] text-ink-soft md:mt-4 md:mb-7 md:text-[17px]">
          Make your drink your way, grab a mochi donut, and take home the moment. Order ahead to skip the line, or come say hi at 221 Broadway.
        </p>
        <div className="flex flex-col gap-3 sm:flex-row sm:justify-center">
          <a href={site.links.orderWelcome} className="btn btn-boba w-full sm:w-auto" {...externalProps("welcome_modal")} onClick={close}>
            Order Ahead for Pickup
          </a>
          <a href={site.visitUrl} className="btn btn-sakura w-full sm:w-auto" data-track="visit_click" data-location="welcome_modal" onClick={close}>
            Plan Your Visit
          </a>
        </div>
      </div>
    </dialog>
  )
}
