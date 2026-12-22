import React from "react"
import ReactDOM from "react-dom/client"
import Navbar from "./components/Navbar"
import Footer from "./components/Footer"
import ContactForm from "./components/ContactForm"
import Chatbot from "./components/Chatbot"
import CookieBanner from "./components/CookieBanner"
import DeliveryButtons from "./components/DeliveryButtons"
import { initCookieLinks } from "./lib/consent"
import { initTracking } from "./lib/track"
import { initMenuChips } from "./lib/menuChips"
import { initOpenStatus } from "./lib/openStatus"
import { initHeroFit } from "./lib/heroFit"
import { initReveal } from "./lib/reveal"
import { initCarousels } from "./lib/carousel"
import { initCardTilt } from "./lib/cardTilt"
import { initIntro } from "./lib/intro"

// Cada componente se monta solo si su contenedor existe en la plantilla PHP
const mounts = {
  "bobalicious-navbar": Navbar,
  "bobalicious-footer": Footer,
  "bobalicious-contact-form": ContactForm,
  "bobalicious-chatbot": Chatbot,
  "bobalicious-cookies": CookieBanner,
  "bobalicious-delivery": DeliveryButtons,
}

Object.entries(mounts).forEach(([id, Component]) => {
  const el = document.getElementById(id)
  if (el) ReactDOM.createRoot(el).render(<Component />)
})

initTracking()
initMenuChips()
initOpenStatus()
initHeroFit()
initReveal()
initCarousels()
initCardTilt()
initIntro()
initCookieLinks()
