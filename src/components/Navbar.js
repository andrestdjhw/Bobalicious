import React, { useEffect, useRef, useState } from "react"
import site from "../lib/data"
import { externalProps } from "../lib/track"
import { CloseIcon, MenuIcon, PhoneIcon, PinIcon, SocialIcons, SocialLabels } from "./Icons"
import OrderModal from "./OrderModal"
import QuickLinks from "./QuickLinks"
import WelcomeModal from "./WelcomeModal"

const currentPath = window.location.pathname

function isActive(url) {
  const { pathname, hash } = new URL(url, window.location.origin)
  // "Gift Cards" (/rewards/#gift-cards) no se marca junto con "Boba Perks" (/rewards/)
  return !hash && pathname !== "/" && currentPath.startsWith(pathname)
}

// Barra superior (BRIEF 4.0): dirección · abierto hoy · teléfono · redes · español
function TopBar() {
  // Móvil: la barra es sticky y el header se pega debajo; su alto real va a --top-bar-h (por si el texto se parte en 2 líneas)
  const ref = useRef(null)
  useEffect(() => {
    const el = ref.current
    if (!el || !window.ResizeObserver) return
    const ro = new ResizeObserver(() => document.documentElement.style.setProperty("--top-bar-h", `${Math.round(el.offsetHeight)}px`))
    ro.observe(el)
    return () => ro.disconnect()
  }, [])
  return (
    <div ref={ref} className="top-bar bg-boba text-[12px] font-medium text-white md:text-sm">
      <div className="wrap flex items-center justify-between gap-2 py-2 md:gap-4 md:py-2.5">
        <div className="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 max-[379px]:gap-x-2 max-[379px]:text-[11px] md:gap-x-3">
          {/* TODO: [PENDIENTE: horario real] "Open today · [HOURS]" aparece cuando config.hours tenga valor */}
          {site.hours && (
            <span className="inline-flex items-center gap-2">
              <span className={`size-[9px] rounded-full ${site.hours === "Closed" ? "bg-sakura" : "bg-[#7CE38B]"}`} aria-hidden="true" />
              {site.hours === "Closed" ? "Closed today" : `Open today · ${site.hours}`}
            </span>
          )}
          <a href={site.mapsUrl} className="inline-flex items-center gap-1.5 hover:underline" target="_blank" rel="noopener" data-track="directions_click" data-location="top_bar">
            <PinIcon width={15} height={15} /> {site.addressShort}
          </a>
          <a href={site.tel} className="inline-flex items-center gap-1.5 hover:underline" data-location="top_bar">
            <PhoneIcon width={14} height={14} /> {site.phone}
          </a>
          {site.spanish && <span>Se habla español</span>}
        </div>
        {/* Redes (Facebook, Google): también en móvil, donde la barra es sticky y reemplaza a los íconos flotantes */}
        <ul className="flex shrink-0 items-center gap-2.5 md:gap-3">
          {Object.entries(site.social || {}).map(([key, url]) => {
            const Icon = SocialIcons[key]
            return (
              <li key={key}>
                <a href={url} target="_blank" rel="noopener" aria-label={`Bobalicious on ${SocialLabels[key]}`} className="block rounded-full hover:bg-white/15 md:p-1">
                  <Icon width={18} height={18} className="size-4 md:size-[18px]" />
                </a>
              </li>
            )
          })}
        </ul>
      </div>
    </div>
  )
}

// Barra fija en móvil (BRIEF 4.0): Order Ahead · Directions, mismo ancho
function MobileBar() {
  return (
    <div className="fixed inset-x-3 bottom-3 z-40 flex gap-2.5 md:hidden">
      <a href={site.links.orderSticky} className="btn btn-boba flex-1 px-2.5 text-base" {...externalProps("sticky_mobile")}>
        Order Ahead
      </a>
      <a href={site.mapsUrl} className="btn btn-sakura flex-1 px-2.5 text-base" target="_blank" rel="noopener" data-track="directions_click" data-location="sticky_mobile">
        Directions
      </a>
    </div>
  )
}

function MobileMenu({ open, onClose }) {
  useEffect(() => {
    document.body.style.overflow = open ? "hidden" : ""
    const onKey = e => e.key === "Escape" && onClose()
    window.addEventListener("keydown", onKey)
    return () => window.removeEventListener("keydown", onKey)
  }, [open])

  if (!open) return null
  // Items de primer nivel + subitems (con sangría). "More" no es página: solo se listan sus subitems.
  const seen = new Set()
  const links = []
  site.nav.forEach(item => {
    if (item.url && !seen.has(item.url)) links.push({ ...item, sub: false }), seen.add(item.url)
    ;(item.children || []).forEach(c => !seen.has(c.url) && (links.push({ ...c, sub: !!item.url }), seen.add(c.url)))
  })

  return (
    <div className="mobile-menu fixed inset-0 z-50 bg-foam lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
      <div className="wrap flex h-[72px] items-center justify-between">
        <a href={site.homeUrl}><img src={site.logoWordmark} alt="Bobalicious" className="h-8 w-auto" width="754" height="120" /></a>
        <button type="button" onClick={onClose} className="rounded-full p-2.5 text-boba" aria-label="Close menu">
          <CloseIcon width={26} height={26} />
        </button>
      </div>
      <nav className="wrap mt-4 flex flex-col">
        {links.map(link => (
          <a
            key={link.url}
            href={link.url}
            className={link.sub ? "border-b-2 border-lavender-light py-2.5 pl-5 text-lg font-semibold text-ink-soft" : "border-b-2 border-lavender-light py-3.5 font-display text-2xl font-bold text-boba"}
          >
            {link.label}
          </a>
        ))}
        <a href={site.tel} className="mt-6 inline-flex items-center gap-2 text-lg font-semibold text-boba" data-location="mobile_menu">
          <PhoneIcon /> {site.phone}
        </a>
      </nav>
    </div>
  )
}

const Chevron = ({ open }) => (
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" className={`transition-transform duration-200 ${open ? "rotate-180" : ""}`}>
    <path d="m6 9 6 6 6-6" />
  </svg>
)
const activeCls = "text-boba underline decoration-sakura decoration-[3px] underline-offset-8"

// Dropdown del navbar (escritorio). item.url vacío ("More") = el título es solo botón; con url ("Menu") el título
// lleva a su página y la flecha abre los subitems. Abre al pasar el mouse o con clic/teclado; cierra con Esc,
// clic fuera o al salir el foco.
function NavDropdown({ item, id }) {
  const [open, setOpen] = useState(false)
  const ref = useRef(null)
  const timer = useRef(0)
  const children = item.children || []
  // Un subitem que también está en el primer nivel (Mochi Donuts) ya se marca allá: no subraya también el padre
  const topUrls = site.nav.filter(n => n !== item).map(n => n.url)
  const childActive = children.some(l => !topUrls.includes(l.url) && isActive(l.url))
  const selfActive = item.url && isActive(item.url)

  useEffect(() => {
    if (!open) return
    const onDown = e => ref.current && !ref.current.contains(e.target) && setOpen(false)
    const onKey = e => {
      if (e.key === "Escape") {
        clearTimeout(timer.current) // que un hover pendiente no lo vuelva a abrir
        setOpen(false)
        ref.current?.querySelector("button")?.focus()
      }
    }
    document.addEventListener("pointerdown", onDown)
    document.addEventListener("keydown", onKey)
    return () => {
      document.removeEventListener("pointerdown", onDown)
      document.removeEventListener("keydown", onKey)
    }
  }, [open])

  const hover = v => () => {
    clearTimeout(timer.current)
    timer.current = setTimeout(() => setOpen(v), v ? 0 : 180)
  }

  return (
    <li
      ref={ref}
      className="relative flex items-center"
      onMouseEnter={hover(true)}
      onMouseLeave={hover(false)}
      onBlur={e => !e.currentTarget.contains(e.relatedTarget) && setOpen(false)}
    >
      {item.url ? (
        <>
          <a href={item.url} aria-current={selfActive ? "page" : undefined} className={`py-2 hover:text-boba ${selfActive || childActive ? activeCls : ""}`}>
            {item.label}
          </a>
          <button
            type="button"
            aria-expanded={open}
            aria-controls={id}
            aria-label={`${item.label} pages`}
            onClick={() => setOpen(o => !o)}
            className="ml-0.5 cursor-pointer rounded-full p-1 hover:text-boba"
          >
            <Chevron open={open} />
          </button>
        </>
      ) : (
        <button
          type="button"
          aria-expanded={open}
          aria-controls={id}
          onClick={() => setOpen(o => !o)}
          className={`inline-flex cursor-pointer items-center gap-1 py-2 font-semibold hover:text-boba ${childActive ? activeCls : ""}`}
        >
          {item.label}
          <Chevron open={open} />
        </button>
      )}
      <ul
        id={id}
        hidden={!open}
        className="absolute top-full left-1/2 z-40 mt-3 min-w-[230px] -translate-x-1/2 rounded-3xl border-2 border-lavender-light bg-white p-2 shadow-[0_2px_4px_rgb(66_51_151/0.06),0_18px_40px_-8px_rgb(66_51_151/0.28)] before:absolute before:inset-x-0 before:-top-4 before:h-4"
      >
        {children.map(link => (
          <li key={link.url}>
            <a
              href={link.url}
              aria-current={isActive(link.url) ? "page" : undefined}
              className={`block rounded-2xl px-4 py-2.5 whitespace-nowrap hover:bg-lavender-light hover:text-boba ${isActive(link.url) ? "bg-lavender-light/60 text-boba" : ""}`}
            >
              {link.label}
            </a>
          </li>
        ))}
      </ul>
    </li>
  )
}

export default function Navbar() {
  const [scrolled, setScrolled] = useState(false)
  const [modalOpen, setModalOpen] = useState(false)
  const [menuOpen, setMenuOpen] = useState(false)

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 40)
    onScroll()
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => window.removeEventListener("scroll", onScroll)
  }, [])

  // "Order Ahead" del header abre el modal; el link real queda como respaldo (clic con Cmd/Ctrl, sin JS).
  const openModal = e => {
    if (e.metaKey || e.ctrlKey) return
    e.preventDefault()
    setModalOpen(true)
  }

  return (
    <>
      <TopBar />
      <QuickLinks />
      <WelcomeModal />
      <header className={`site-header sticky top-0 z-30 bg-foam transition-shadow duration-200 ${scrolled ? "shadow-[0_6px_24px_rgba(66,51,151,0.12)]" : ""}`}>
        <div className={`wrap flex items-center justify-between gap-6 lg:gap-4 xl:gap-6 transition-[height] duration-200 ${scrolled ? "h-[64px] md:h-[72px]" : "h-[72px] md:h-[92px]"}`}>
          <a href={site.homeUrl} className="shrink-0">
            {/* Móvil: logotipo sin la etiqueta "Wisconsin Dells" (ilegible a ese tamaño). md+: logotipo horizontal completo. */}
            <picture>
              <source media="(min-width: 768px)" srcSet={site.logo} width="593" height="140" />
              <img
                src={site.logoWordmark}
                alt="Bobalicious"
                width="754"
                height="120"
                className={`w-auto transition-[height] duration-200 ${scrolled ? "h-6 md:h-12" : "h-7 sm:h-9 md:h-16 lg:h-12 xl:h-16"}`}
              />
            </picture>
          </a>

          <nav aria-label="Main" className="hidden lg:block">
            <ul className="flex items-center gap-4 text-[15px] font-semibold whitespace-nowrap xl:gap-8 xl:text-base">
              {site.nav.map((link, i) =>
                link.children ? (
                  <NavDropdown key={link.label} item={link} id={`nav-sub-${i}`} />
                ) : (
                  <li key={link.url}>
                    <a
                      href={link.url}
                      className={`py-2 hover:text-boba ${isActive(link.url) ? activeCls : ""}`}
                    >
                      {link.label}
                    </a>
                  </li>
                )
              )}
            </ul>
          </nav>

          <div className="flex items-center gap-1.5 md:gap-2.5">
            <a href={site.mapsUrl} className="btn btn-line btn-sm hidden md:inline-flex" target="_blank" rel="noopener" data-track="directions_click" data-location="header">
              Directions
            </a>
            {/* Móvil (< 768): sin Order Ahead aquí, ya está en la barra fija de abajo (pedido de 828) */}
            <a href={site.links.orderHeader} onClick={openModal} className="btn btn-boba btn-sm hidden whitespace-nowrap md:inline-flex md:px-[22px] md:text-base" data-track="order_modal_open" data-location="header">
              Order Ahead
            </a>
            <button type="button" onClick={() => setMenuOpen(true)} className="-mr-2 rounded-full p-2 text-boba lg:hidden" aria-label="Open menu" aria-expanded={menuOpen}>
              <MenuIcon width={26} height={26} />
            </button>
          </div>
        </div>
      </header>

      <MobileMenu open={menuOpen} onClose={() => setMenuOpen(false)} />
      <OrderModal open={modalOpen} onClose={() => setModalOpen(false)} />
      <MobileBar />
    </>
  )
}
