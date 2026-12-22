import React, { useEffect, useState } from "react"
import site from "../lib/data"
import { FacebookIcon, PhoneIcon, PinIcon } from "./Icons"
import useFooterInView from "../lib/useFooterInView"

// Íconos flotantes (ubicación, teléfono, Facebook) arriba del botón del chat.
// Aparecen cuando la barra superior (.top-bar) sale de pantalla al bajar y se esconden al llegar al footer; sin chat, toman su lugar.
function useTopBarGone() {
  const [gone, setGone] = useState(false)
  useEffect(() => {
    const bar = document.querySelector(".top-bar")
    if (!bar || !("IntersectionObserver" in window)) return
    const io = new IntersectionObserver(([e]) => setGone(!e.isIntersecting && e.boundingClientRect.top < 0))
    io.observe(bar)
    return () => io.disconnect()
  }, [])
  return gone
}

export default function QuickLinks() {
  const topBarGone = useTopBarGone()
  const atFooter = useFooterInView() // se esconden al llegar al footer (no lo tapan)
  const visible = topBarGone && !atFooter
  const withChat = !!site.chatbot
  const fb = site.social && site.social.facebook
  const items = [
    { key: "location", href: site.mapsUrl, label: "Get Directions", Icon: PinIcon, external: true, track: "directions_click" },
    site.tel && { key: "phone", href: site.tel, label: `Call ${site.phone}`, Icon: PhoneIcon },
    fb && { key: "facebook", href: fb, label: "Bobalicious on Facebook", Icon: FacebookIcon, external: true },
  ].filter(Boolean)

  return (
    <nav
      aria-label="Quick links"
      aria-hidden={!visible}
      className={`quick-links fixed z-[44] flex flex-col gap-2 transition-all duration-300 md:gap-2.5 ${
        withChat ? "right-[18px] bottom-[150px] md:right-[34px] md:bottom-[108px]" : "right-[18px] bottom-[84px] md:right-[34px] md:bottom-6"
      } ${visible ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-4 opacity-0"}`}
    >
      {items.map(({ key, href, label, Icon, external, track }) => (
        <a
          key={key}
          href={href}
          aria-label={label}
          title={label}
          tabIndex={visible ? undefined : -1}
          {...(external ? { target: "_blank", rel: "noopener" } : {})}
          {...(track ? { "data-track": track } : {})}
          data-location={`floating_${key}`}
          className="flex size-11 items-center justify-center rounded-full border-[3px] border-white bg-boba text-white shadow-[0_8px_22px_rgba(42,31,102,0.3)] transition-transform hover:-translate-y-0.5 hover:bg-sakura hover:text-tapioca md:size-[52px]"
        >
          <Icon width={20} height={20} />
        </a>
      ))}
    </nav>
  )
}
