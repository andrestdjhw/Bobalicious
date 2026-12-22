import React, { useEffect, useRef, useState } from "react"
import site from "../lib/data"
import { readConsent, saveConsent, OPEN_EVENT } from "../lib/consent"

/**
 * Aviso de cookies (BRIEF 5.4). Texto y botones literales: Accept all · Only necessary · Settings.
 * Aparece si no hay elección vigente; se vuelve a abrir desde "Cookie Settings" en el footer.
 * TODO: el brief no da el copy del panel de ajustes (nombres y descripciones de categorías, botón "Save").
 *       Se usan textos mínimos a partir de BRIEF 6 (Privacy: GA4 y Meta Pixel). Que 828 los apruebe.
 */

const TEXT = "We use cookies to understand how people use our site and to improve it. You can accept all cookies or only the necessary ones."

const CATEGORIES = [
  { id: "necessary", label: "Necessary", desc: "Keep the site working. Always on.", locked: true },
  { id: "analytics", label: "Analytics", desc: "Google Analytics: how people use the site." },
  { id: "marketing", label: "Marketing", desc: "Meta Pixel: measure our ads." },
]

function Toggle({ cat, checked, onChange }) {
  const id = `cookie-${cat.id}`
  return (
    <li className="flex items-start justify-between gap-4 rounded-2xl bg-foam px-4 py-3">
      <label htmlFor={id} className="cursor-pointer">
        <b className="block font-display text-base text-boba">{cat.label}</b>
        <span className="text-sm text-ink-soft">{cat.desc}</span>
      </label>
      <span className="relative mt-1 inline-flex shrink-0">
        <input
          id={id}
          type="checkbox"
          role="switch"
          className="peer absolute inset-0 z-10 size-full cursor-pointer opacity-0 disabled:cursor-not-allowed"
          checked={checked}
          disabled={cat.locked}
          onChange={(e) => onChange(e.target.checked)}
        />
        <span
          aria-hidden="true"
          className="h-7 w-12 rounded-full bg-lavender transition-colors peer-checked:bg-boba peer-focus-visible:ring-4 peer-focus-visible:ring-sakura/40 peer-disabled:opacity-60"
        />
        <span
          aria-hidden="true"
          className="pointer-events-none absolute top-1 left-1 size-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"
        />
      </span>
    </li>
  )
}

export default function CookieBanner() {
  const saved = readConsent()
  const [open, setOpen] = useState(!saved)
  const [settings, setSettings] = useState(false)
  const [prefs, setPrefs] = useState({ analytics: !!saved?.a, marketing: !!saved?.m })
  const firstRef = useRef(null)

  // "Cookie Settings" del footer
  useEffect(() => {
    const onOpen = () => {
      const c = readConsent()
      setPrefs({ analytics: !!c?.a, marketing: !!c?.m })
      setSettings(true)
      setOpen(true)
    }
    window.addEventListener(OPEN_EVENT, onOpen)
    return () => window.removeEventListener(OPEN_EVENT, onOpen)
  }, [])

  // Mientras el aviso está abierto se oculta el botón del chat (se encimaban en móvil)
  useEffect(() => {
    document.body.classList.toggle("cookie-open", open)
  }, [open])

  useEffect(() => {
    if (settings) firstRef.current?.querySelector("input:not(:disabled)")?.focus()
  }, [settings])

  const choose = (choice) => {
    saveConsent(choice)
    setOpen(false)
    setSettings(false)
  }

  if (!open) return null

  return (
    <div
      role="dialog"
      aria-modal="false"
      aria-labelledby="cookie-title"
      className="fixed inset-x-3 bottom-3 z-[60] mx-auto max-w-[560px] rounded-[28px] border-2 border-lavender-light bg-white p-5 shadow-[0_24px_60px_rgba(42,31,102,0.3)] motion-safe:animate-[chat-in_0.3s_ease-out] md:right-6 md:bottom-6 md:left-auto md:mx-0 md:p-6"
    >
      <h2 id="cookie-title" className="sr-only">
        Cookies
      </h2>
      <p className="text-[15px] leading-relaxed text-tapioca">{TEXT}</p>

      {settings && (
        <ul ref={firstRef} className="mt-4 space-y-2.5">
          {CATEGORIES.map((cat) => (
            <Toggle
              key={cat.id}
              cat={cat}
              checked={cat.locked ? true : prefs[cat.id]}
              onChange={(v) => setPrefs((p) => ({ ...p, [cat.id]: v }))}
            />
          ))}
        </ul>
      )}

      <div className="mt-4 flex flex-wrap gap-2.5">
        <button type="button" className="btn btn-sm btn-boba" onClick={() => choose({ analytics: true, marketing: true })}>
          Accept all
        </button>
        <button type="button" className="btn btn-sm btn-line" onClick={() => choose({ analytics: false, marketing: false })}>
          Only necessary
        </button>
        {settings ? (
          <button type="button" className="btn btn-sm btn-sakura" onClick={() => choose(prefs)}>
            Save
          </button>
        ) : (
          <button
            type="button"
            className="px-2 font-display text-[15px] font-bold text-boba underline decoration-sakura decoration-2 underline-offset-4"
            onClick={() => setSettings(true)}
            aria-expanded={settings}
          >
            Settings
          </button>
        )}
      </div>
      {site.cookies?.privacyUrl && (
        <a href={site.cookies.privacyUrl} className="mt-3 inline-block text-sm text-ink-soft underline">
          Privacy
        </a>
      )}
    </div>
  )
}
