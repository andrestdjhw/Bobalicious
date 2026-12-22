import React, { useEffect, useState } from "react"
import { DELIVERY_PLATFORMS as PLATFORMS, deliveryLinks } from "../lib/delivery"
import useFooterInView from "../lib/useFooterInView"

// Botones flotantes de delivery (Uber Eats, DoorDash). Links en 'delivery_links' de inc/config.php.
// Dos botones redondos abajo a la izquierda (el chat va a la derecha). Aparecen al pasar el hero:
// .hero-screen en el Home, el primer bloque de <main> en las demás páginas.
const site = window.bobalicious || {}

function useAfterHero() {
  const [past, setPast] = useState(false)
  useEffect(() => {
    const hero = document.querySelector(".hero-screen") || document.querySelector("#main > *")
    if (!hero || !("IntersectionObserver" in window)) {
      setPast(true)
      return
    }
    const io = new IntersectionObserver(([e]) => setPast(!e.isIntersecting && e.boundingClientRect.top < 0))
    io.observe(hero)
    return () => io.disconnect()
  }, [])
  return past
}

// Móvil (< 768): se esconden mientras un carrusel de tarjetas (.carousel-track) o los links legales del footer
// (.footer-legal) pasan por la zona de los botones (abajo a la izquierda, arriba de la barra fija), para no taparlos.
function useOverCards() {
  const [over, setOver] = useState(false)
  useEffect(() => {
    const mq = window.matchMedia("(max-width: 767px)")
    let raf = 0
    const check = () => {
      raf = 0
      if (!mq.matches) return setOver(false)
      const tracks = document.querySelectorAll(".carousel-track, .footer-legal")
      const zoneBottom = window.innerHeight - 84 // bottom-[84px]
      const zoneTop = zoneBottom - 100 // 2 botones de 44 px + separación
      setOver([...tracks].some((t) => {
        const r = t.getBoundingClientRect()
        return r.height > 0 && r.top < zoneBottom && r.bottom > zoneTop
      }))
    }
    const onScroll = () => { if (!raf) raf = requestAnimationFrame(check) }
    window.addEventListener("scroll", onScroll, { passive: true })
    window.addEventListener("resize", onScroll)
    mq.addEventListener?.("change", onScroll)
    check()
    return () => {
      window.removeEventListener("scroll", onScroll)
      window.removeEventListener("resize", onScroll)
      mq.removeEventListener?.("change", onScroll)
      if (raf) cancelAnimationFrame(raf)
    }
  }, [])
  return over
}

export default function DeliveryButtons() {
  const links = deliveryLinks(site.delivery)
  const afterHero = useAfterHero()
  const overCards = useOverCards()
  const atFooter = useFooterInView() // todas las pantallas: no tapan el footer
  const visible = afterHero && !overCards && !atFooter
  if (!links.length) return null

  return (
    <nav
      aria-label="Delivery"
      // Móvil: 44 px (mínimo táctil) para tapar menos contenido; md+: 72 px
      className={`delivery-fab fixed bottom-[84px] left-2.5 z-[44] flex flex-col gap-2 transition-all duration-300 md:bottom-6 md:left-6 md:gap-3 ${
        visible ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-4 opacity-0"
      }`}
      aria-hidden={!visible}
    >
      {links.map(([id, url]) => {
        const p = PLATFORMS[id]
        return (
          <a
            key={id}
            href={url}
            target="_blank"
            rel="noopener"
            tabIndex={visible ? undefined : -1}
            aria-label={`Order on ${p.label}`}
            title={p.label}
            data-track="delivery_click"
            data-location={`floating_${id}`}
            className="flex size-11 items-center justify-center rounded-full border-[3px] border-white shadow-[0_8px_22px_rgba(42,31,102,0.32)] md:border-4 md:shadow-[0_10px_30px_rgba(42,31,102,0.35)] transition-transform hover:-translate-y-0.5 md:size-[72px]"
            style={{ background: p.bg, color: p.fg }}
          >
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" className={id === "ubereats" ? "w-[72%]" : "w-[62%] translate-x-[1px]"}>
              <path d={p.icon} />
            </svg>
          </a>
        )
      })}
    </nav>
  )
}
