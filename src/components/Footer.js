import React from "react"
import site from "../lib/data"
import { externalProps } from "../lib/track"
import { openCookieSettings } from "../lib/consent"
import { SocialIcons, SocialLabels } from "./Icons"

// Footer (BRIEF 4.0): logo en blanco sobre Tapioca, NAP, links, botones, redes y legales
export default function Footer() {
  return (
    <footer className="bg-tapioca pt-[70px] pb-32 text-[#e8e2f3] md:pb-8">
      <div className="wrap">
        <div className="grid gap-10 md:grid-cols-[1.4fr_2fr_1fr]">
          <div>
            <a href={site.homeUrl} className="inline-block">
              <img src={site.logoWordmark} alt="Bobalicious" width="754" height="120" className="mb-4 h-[60px] w-auto brightness-0 invert md:h-[70px]" />
            </a>
            <p className="font-display text-lg font-semibold text-white">{site.tagline}</p>
            <address className="mt-4 text-[15px] leading-loose not-italic">
              <a href={site.mapsUrl} target="_blank" rel="noopener" className="hover:text-sakura" data-track="directions_click" data-location="footer">
                {site.address}
              </a>
              <br />
              <a href={site.tel} className="hover:text-sakura" data-location="footer">{site.phone}</a>
              {/* TODO: [PENDIENTE: horario real] se muestra cuando config.hours tenga valor */}
              {site.hours && (<><br />Today: {site.hours}</>)}
            </address>
          </div>

          <nav aria-label="Footer">
            <b className="mb-3.5 block font-display text-[19px] text-white">Explore</b>
            <ul className="grid grid-cols-2 gap-x-8 text-[15px] leading-[1.9]">
              {site.footerLinks.map(link => (
                <li key={link.url}><a href={link.url} className="hover:text-sakura">{link.label}</a></li>
              ))}
            </ul>
          </nav>

          <div className="flex flex-col items-start gap-4">
            <a href={site.links.orderFooter} className="btn btn-sakura" {...externalProps("footer")}>Order Ahead</a>
            <a href={site.mapsUrl} className="btn btn-white" target="_blank" rel="noopener" data-track="directions_click" data-location="footer">Get Directions</a>
            <ul className="mt-2 flex gap-3">
              {Object.entries(site.social || {}).map(([key, url]) => {
                const Icon = SocialIcons[key]
                return (
                  <li key={key}>
                    <a href={url} target="_blank" rel="noopener" aria-label={`Bobalicious on ${SocialLabels[key]}`} className="flex size-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-sakura hover:text-tapioca">
                      <Icon />
                    </a>
                  </li>
                )
              })}
            </ul>
          </div>
        </div>

        {/* md+: con chat, la fila deja libre la esquina del botón del chat (no tapa "Crafted by 828") */}
        <div className={`mt-12 flex flex-col gap-2 border-t border-[#3a3536] pt-5 text-[13px] md:flex-row md:justify-between ${site.chatbot ? "md:pr-[104px]" : ""}`}>
          {/* Móvil: © en su línea y los legales abajo sin "·" (no quedan al inicio de línea); md+: todo en una fila con "·" */}
          <p className="footer-legal flex flex-col gap-y-2 md:flex-row md:flex-wrap md:gap-x-2">
            <span>© {site.year} Bobalicious · {site.legalName}</span>
            <span className="flex flex-wrap gap-x-4 gap-y-1 md:gap-x-2">
              {site.legalLinks.map(link => (
                <span key={link.url}><span className="hidden md:inline" aria-hidden="true">· </span><a href={link.url} className="hover:text-sakura">{link.label}</a></span>
              ))}
              {site.cookies?.banner && (
                <span>
                  <span className="hidden md:inline" aria-hidden="true">· </span>
                  <button type="button" onClick={openCookieSettings} className="hover:text-sakura">
                    Cookie Settings
                  </button>
                </span>
              )}
            </span>
          </p>
          <p>
            {site.agencyUrl ? (
              <a href={site.agencyUrl} target="_blank" rel="noopener" className="hover:text-sakura">Crafted by 828 Marketing Solutions</a>
            ) : (
              "Crafted by 828 Marketing Solutions"
            )}
          </p>
        </div>
      </div>
    </footer>
  )
}
