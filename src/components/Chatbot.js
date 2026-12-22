import React, { useEffect, useRef, useState } from "react"
import site from "../lib/data"
import { externalProps, track } from "../lib/track"
import { sendMessage } from "../lib/sendMessage"
import { CloseIcon } from "./Icons"

/**
 * Chatbot de botones rápidos (BRIEF 5.1). Copy literal del brief; no hay texto libre, así que nunca
 * promete tiempos de espera, alergias, ingredientes ni descuentos.
 * Datos: window.bobalicious.chatbot (bobalicious_chatbot_data() en inc/helpers.php). Se apaga con 'chatbot' => false.
 * "Something else" usa el mismo envío que el formulario de Contact (src/lib/sendMessage.js).
 */

const bot = site.chatbot || {}
const links = site.links || {}
const isToast = (url) => url && url.includes("toasttab.com")
const reduceMotion = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches

const GREETING = "Hi! I'm the Bobalicious helper. What can I help you with?"
const MSG = {
  required: "This field is required.",
  email: "Please enter a valid email.",
  success: "Thanks! We got your message and will reply within one business day.",
  error: `Something went wrong. Please try again, or call us at ${site.phone || "(608) 404-3880"}.`,
}
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/

// Botones de acción dentro de las respuestas
const action = (label, href, props = {}, style = "btn-boba") => ({ label, href, props, style })
const rewardsProps = (event, url) =>
  isToast(url) ? externalProps("chatbot", event) : { "data-track": event, "data-location": "chatbot" }

// Respuestas (BRIEF 5.1). Cada una: texto + acciones.
const OPTIONS = [
  {
    id: "order",
    label: "Order now",
    reply: () => ({
      text: "You can order ahead for pickup right here.",
      actions: [action("Order Ahead", bot.order, externalProps("chatbot"))],
    }),
  },
  {
    id: "hours",
    label: "Hours & location",
    reply: () => ({
      // TODO: [PENDIENTE: horario] Sin horario en inc/config.php se omite "Today's hours: [HOURS]."
      text: `We're at ${site.addressShort || "221 Broadway, Wisconsin Dells"}.${site.hours ? ` Today's hours: ${site.hours}.` : ""}`,
      actions: [
        action("Get Directions", site.mapsUrl, {
          target: "_blank",
          rel: "noopener",
          "data-track": "directions_click",
          "data-location": "chatbot",
        }),
      ],
    }),
  },
  {
    id: "try",
    label: "What should I try?",
    reply: () => ({
      text: "First time? Go fruity with Twilight Bloom Fruit Tea, creamy with Okinawa Brown Sugar Milk Tea, or bold with Ube Taro. Want something frozen? Try the Mangonada Slushie.",
      actions: [action("See the Menu", bot.menuUrl, {}, "btn-line")],
    }),
  },
  {
    id: "donuts",
    label: "Donuts",
    reply: () => ({
      text: `Our mochi donuts are crispy outside and chewy inside.${bot.donutPrices ? ` ${bot.donutPrices}` : ""}`,
      actions: [action("Order Donuts", bot.orderDonuts, externalProps("chatbot_donuts"))],
    }),
  },
  {
    id: "rewards",
    label: "Rewards & gift cards",
    reply: () => ({
      text: "Earn toward free drinks with Bobalicious Rewards, or send a gift card.",
      actions: [
        action("Join Rewards", links.loyalty, rewardsProps("rewards_click", links.loyalty)),
        action("Buy a Gift Card", links.giftCards, rewardsProps("giftcard_click", links.giftCards), "btn-sakura"),
      ],
    }),
  },
  {
    id: "else",
    label: "Something else",
    reply: () => ({ text: "Leave your name, email and question and we'll reply soon.", form: true }),
  },
]

function BotAvatar() {
  return (
    <span className="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-lavender-light bg-white">
      <img src={site.bears?.head || site.bear} alt="" width="240" height="181" className="w-7" />
    </span>
  )
}

function Bubble({ msg }) {
  if (msg.from === "user") {
    return (
      <li className="flex justify-end">
        <p className="max-w-[80%] rounded-3xl rounded-br-md bg-boba px-4 py-2.5 text-[15px] font-semibold text-white">{msg.text}</p>
      </li>
    )
  }
  return (
    <li className="flex items-end gap-2">
      <BotAvatar />
      <div className="max-w-[85%]">
        <p className={`rounded-3xl rounded-bl-md bg-white px-4 py-3 text-[15px] leading-relaxed text-tapioca shadow-[0_4px_14px_rgba(66,51,151,0.08)] ${msg.tone === "error" ? "text-sakura-dark" : ""}`}>
          {msg.text}
        </p>
        {msg.actions?.length > 0 && (
          <div className="mt-2.5 flex flex-wrap gap-2">
            {msg.actions
              .filter((a) => a.href)
              .map((a) => (
                <a key={a.label} href={a.href} className={`btn btn-sm ${a.style}`} {...a.props}>
                  {a.label}
                </a>
              ))}
          </div>
        )}
      </div>
    </li>
  )
}

function Typing() {
  return (
    <li className="flex items-end gap-2" aria-hidden="true">
      <BotAvatar />
      <span className="flex gap-1 rounded-3xl rounded-bl-md bg-white px-4 py-4 shadow-[0_4px_14px_rgba(66,51,151,0.08)]">
        {[0, 150, 300].map((d) => (
          <span key={d} className="size-2 rounded-full bg-lavender motion-safe:animate-bounce" style={{ animationDelay: `${d}ms` }} />
        ))}
      </span>
    </li>
  )
}

// Mini formulario de "Something else": mismo envío que Contact.
function QuickForm({ onDone }) {
  const [v, setV] = useState({ name: "", email: "", message: "" })
  const [errors, setErrors] = useState({})
  const [sending, setSending] = useState(false)
  const started = useRef(Date.now())
  const trap = useRef(null)

  const submit = async (e) => {
    e.preventDefault()
    const er = {}
    ;["name", "email", "message"].forEach((f) => !v[f].trim() && (er[f] = MSG.required))
    if (!er.email && !EMAIL_RE.test(v.email.trim())) er.email = MSG.email
    setErrors(er)
    if (Object.keys(er).length) {
      e.currentTarget.querySelector(`[name="${Object.keys(er)[0]}"]`)?.focus()
      return
    }
    if (trap.current?.value || Date.now() - started.current < 3000) return onDone(true)
    setSending(true)
    try {
      await sendMessage({ name: v.name.trim(), email: v.email.trim(), topic: "Question", message: v.message.trim() }, "chatbot")
      track("form_submit", { button_location: "chatbot", form_topic: "Question" })
      onDone(true)
    } catch (err) {
      console.error(err)
      setSending(false)
      onDone(false)
    }
  }

  const field = (name, label, type = "text", extra = {}) => (
    <div>
      <label htmlFor={`cb-${name}`} className="mb-1 block text-sm font-bold text-boba">
        {label}
      </label>
      {type === "textarea" ? (
        <textarea id={`cb-${name}`} name={name} rows="3" value={v[name]} onChange={(e) => setV({ ...v, [name]: e.target.value })} aria-invalid={errors[name] ? "true" : undefined} aria-describedby={errors[name] ? `cb-${name}-error` : undefined} className={inputClass(errors[name])} />
      ) : (
        <input id={`cb-${name}`} name={name} type={type} value={v[name]} onChange={(e) => setV({ ...v, [name]: e.target.value })} aria-invalid={errors[name] ? "true" : undefined} aria-describedby={errors[name] ? `cb-${name}-error` : undefined} className={inputClass(errors[name])} {...extra} />
      )}
      {errors[name] && (
        <p id={`cb-${name}-error`} className="mt-1 text-xs font-semibold text-sakura-dark">
          {errors[name]}
        </p>
      )}
    </div>
  )

  return (
    <li>
      <form onSubmit={submit} noValidate className="relative ml-11 grid gap-3 rounded-3xl bg-white p-4 shadow-[0_4px_14px_rgba(66,51,151,0.08)]">
        {field("name", "Name", "text", { autoComplete: "name" })}
        {field("email", "Email", "email", { autoComplete: "email", inputMode: "email" })}
        {field("message", "Message", "textarea")}
        <div aria-hidden="true" className="absolute -left-[9999px] h-px w-px overflow-hidden">
          <input ref={trap} name="company" tabIndex="-1" autoComplete="off" />
        </div>
        {/* TODO: el brief no define el texto del botón; mismo "Send" que Contact */}
        <button type="submit" className="btn btn-sm btn-boba justify-self-start" disabled={sending} aria-busy={sending}>
          {sending && <span className="size-3.5 animate-spin rounded-full border-2 border-white/40 border-t-white" aria-hidden="true" />}
          Send
        </button>
      </form>
    </li>
  )
}

const inputClass = (error) =>
  `w-full rounded-xl border-2 bg-foam px-3 py-2 text-[15px] outline-none focus:border-boba ${error ? "border-sakura-dark" : "border-lavender-light"}`

export default function Chatbot() {
  const [open, setOpen] = useState(false)
  const [messages, setMessages] = useState([{ from: "bot", text: GREETING }])
  const [typing, setTyping] = useState(false)
  const [formOpen, setFormOpen] = useState(false)
  const panelRef = useRef(null)
  const launcherRef = useRef(null)
  const listRef = useRef(null)

  // Baja al último mensaje (solo dentro del panel, sin mover la página)
  useEffect(() => {
    const el = listRef.current
    if (el) el.scrollTo({ top: el.scrollHeight, behavior: reduceMotion() ? "auto" : "smooth" })
  }, [messages, typing, formOpen, open])

  useEffect(() => {
    if (!open) return
    panelRef.current?.focus()
    const onKey = (e) => e.key === "Escape" && close()
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [open])

  const toggle = () => {
    if (!open) track("chatbot_open", { button_location: "chatbot" })
    setOpen(!open)
  }
  const close = () => {
    setOpen(false)
    launcherRef.current?.focus()
  }

  const choose = (opt) => {
    track("chatbot_option", { button_location: "chatbot", option: opt.id })
    setFormOpen(false)
    setMessages((m) => [...m, { from: "user", text: opt.label }])
    setTyping(true)
    setTimeout(() => {
      const r = opt.reply()
      setTyping(false)
      setMessages((m) => [...m, { from: "bot", text: r.text, actions: r.actions }])
      if (r.form) setFormOpen(true)
    }, reduceMotion() ? 0 : 550)
  }

  const formDone = (ok) => {
    setFormOpen(false)
    setMessages((m) => [...m, { from: "bot", text: ok ? MSG.success : MSG.error, tone: ok ? "" : "error" }])
  }

  return (
    <>
      {open && (
        <div
          ref={panelRef}
          role="dialog"
          aria-label="Bobalicious helper"
          tabIndex="-1"
          className="fixed inset-x-3 bottom-[84px] z-[45] flex max-h-[calc(100dvh-170px)] flex-col overflow-hidden rounded-[28px] bg-foam shadow-[0_24px_60px_rgba(42,31,102,0.35)] outline-none motion-safe:animate-[chat-in_0.25s_ease-out] md:inset-x-auto md:right-6 md:bottom-28 md:max-h-[min(640px,calc(100dvh/var(--site-zoom,1)-160px))] md:w-[390px]"
        >
          <header className="flex items-center gap-3 bg-boba px-5 py-4 text-white">
            <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-white">
              <img src={site.bears?.head || site.bear} alt="" width="240" height="181" className="w-9" />
            </span>
            <p className="flex-1 font-display text-xl font-bold">{site.name || "Bobalicious"}</p>
            <button type="button" onClick={close} className="rounded-full p-2 hover:bg-white/10" aria-label="Close chat">
              <CloseIcon width={22} height={22} />
            </button>
          </header>

          <ul ref={listRef} className="flex-1 space-y-4 overflow-y-auto overscroll-contain px-4 py-5" aria-live="polite">
            {messages.map((m, i) => (
              <Bubble key={i} msg={m} />
            ))}
            {typing && <Typing />}
            {formOpen && <QuickForm onDone={formDone} />}
          </ul>

          <div className="border-t border-lavender-light bg-white px-4 py-3">
            <div className="flex flex-wrap gap-2">
              {OPTIONS.map((o) => (
                <button
                  key={o.id}
                  type="button"
                  onClick={() => choose(o)}
                  disabled={typing}
                  className="rounded-pill border-2 border-lavender-light bg-white px-3.5 py-1.5 text-sm font-bold text-boba transition-colors hover:border-boba hover:bg-lavender-light disabled:opacity-50"
                >
                  {o.label}
                </button>
              ))}
            </div>
          </div>
        </div>
      )}

      <button
        ref={launcherRef}
        type="button"
        onClick={toggle}
        aria-expanded={open}
        aria-label={open ? "Close chat" : "Chat with Bobalicious"}
        className={`chat-launcher fixed right-3 bottom-[84px] z-[45] size-14 ${open ? "hidden md:flex" : "flex"} items-center justify-center rounded-full border-4 border-white bg-boba shadow-[0_10px_30px_rgba(42,31,102,0.35)] transition-transform hover:-translate-y-0.5 md:right-6 md:bottom-6 md:size-[72px]`}
      >
        {open ? (
          <CloseIcon width={26} height={26} className="text-white" />
        ) : (
          <span className="flex size-full items-center justify-center rounded-full bg-white">
            <img src={bot.icon} alt="" width="512" height="512" className="w-[78%]" />
          </span>
        )}
      </button>
    </>
  )
}
