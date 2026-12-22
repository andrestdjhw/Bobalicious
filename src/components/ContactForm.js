import React, { useRef, useState } from "react"
import site from "../lib/data"
import { track } from "../lib/track"
import { sendMessage, loadRecaptcha } from "../lib/sendMessage"

/**
 * Formulario de Contact (BRIEF 4.12; mensajes 5.2; correos 5.3).
 * Campos: Name · Email · Phone (optional) · Topic · Message. Envío por EmailJS + reCAPTCHA v3 (src/lib/sendMessage.js).
 * Al enviar: evento form_submit en dataLayer y redirección a /thank-you/ (si está publicada).
 * TODO: el brief no define el texto del botón; se usa "Send". Que 828 lo apruebe.
 */

const TOPICS = ["Question", "Group order", "Press", "Other"]
const EMPTY = { name: "", email: "", phone: "", topic: TOPICS[0], message: "" }
const REQUIRED = ["name", "email", "topic", "message"]
const MSG = {
  required: "This field is required.",
  email: "Please enter a valid email.",
  success: "Thanks! We got your message and will reply within one business day.",
  error: `Something went wrong. Please try again, or call us at ${site.phone || "(608) 404-3880"}.`,
}
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/
// Anti-spam sin fricción: campo trampa oculto y un tiempo mínimo para llenar el formulario.
const MIN_FILL_MS = 3000

function validate(values) {
  const errors = {}
  REQUIRED.forEach((f) => {
    if (!String(values[f]).trim()) errors[f] = MSG.required
  })
  if (!errors.email && !EMAIL_RE.test(values.email.trim())) errors.email = MSG.email
  return errors
}

function Field({ id, label, error, children }) {
  return (
    <div>
      <label htmlFor={`cf-${id}`} className="mb-2 block font-display text-[17px] font-bold text-boba">
        {label}
      </label>
      {children}
      {error && (
        <p id={`cf-${id}-error`} className="mt-1.5 text-sm font-semibold text-sakura-dark">
          {error}
        </p>
      )}
    </div>
  )
}

const inputClass = (error) =>
  `w-full rounded-2xl border-2 bg-white px-4 py-3.5 text-base text-tapioca transition-colors outline-none placeholder:text-ink-soft/60 focus:border-boba focus:ring-4 focus:ring-lavender-light ${
    error ? "border-sakura-dark" : "border-lavender-light"
  }`

export default function ContactForm() {
  const [values, setValues] = useState(EMPTY)
  const [errors, setErrors] = useState({})
  const [status, setStatus] = useState("idle") // idle | sending | success | error
  const startedAt = useRef(Date.now())
  const honeypot = useRef(null)
  const formRef = useRef(null)

  const onChange = (e) => {
    const { name, value } = e.target
    setValues((v) => ({ ...v, [name]: value }))
    if (errors[name]) setErrors((er) => ({ ...er, [name]: undefined }))
  }

  const onBlur = (e) => {
    const { name } = e.target
    if (!REQUIRED.includes(name) || !String(values[name]).trim()) return
    const err = validate(values)[name]
    setErrors((er) => ({ ...er, [name]: err }))
  }

  const onSubmit = async (e) => {
    e.preventDefault()
    if (status === "sending") return

    const found = validate(values)
    setErrors(found)
    if (Object.keys(found).length) {
      formRef.current.querySelector(`[name="${Object.keys(found)[0]}"]`)?.focus()
      return
    }

    // Bot: se finge éxito sin enviar nada.
    if (honeypot.current?.value || Date.now() - startedAt.current < MIN_FILL_MS) {
      setStatus("success")
      return
    }

    setStatus("sending")
    try {
      await sendMessage(
        {
          name: values.name.trim(),
          email: values.email.trim(),
          phone: values.phone.trim(),
          topic: values.topic,
          message: values.message.trim(),
        },
        "contact"
      )
      track("form_submit", { button_location: "contact", form_topic: values.topic })
      setStatus("success")
      setValues(EMPTY)
      if (site.contact?.thankYouUrl) {
        window.location.assign(site.contact.thankYouUrl)
      }
    } catch (err) {
      console.error(err)
      setStatus("error")
    }
  }

  const aria = (id) => ({
    id: `cf-${id}`,
    name: id,
    value: values[id],
    onChange,
    onBlur,
    "aria-invalid": errors[id] ? "true" : undefined,
    "aria-describedby": errors[id] ? `cf-${id}-error` : undefined,
    className: inputClass(errors[id]),
  })

  if (status === "success") {
    return (
      <div role="status" className="rounded-[28px] bg-lavender-light p-8 text-center md:p-10">
        <img src={site.bears?.dance || site.bear} alt="" width="520" height="695" className="boba-float mx-auto mb-4 w-24" />
        <p className="font-display text-2xl leading-snug font-bold text-boba md:text-[28px]">{MSG.success}</p>
      </div>
    )
  }

  return (
    <form ref={formRef} onSubmit={onSubmit} onFocus={() => loadRecaptcha().catch(() => {})} noValidate className="relative grid gap-5">
      <div className="grid gap-5 md:grid-cols-2">
        <Field id="name" label="Name" error={errors.name}>
          <input type="text" autoComplete="name" required {...aria("name")} />
        </Field>
        <Field id="email" label="Email" error={errors.email}>
          <input type="email" autoComplete="email" inputMode="email" required {...aria("email")} />
        </Field>
        <Field id="phone" label="Phone (optional)" error={errors.phone}>
          <input type="tel" autoComplete="tel" inputMode="tel" {...aria("phone")} />
        </Field>
        <Field id="topic" label="Topic" error={errors.topic}>
          <select required {...aria("topic")}>
            {TOPICS.map((t) => (
              <option key={t} value={t}>
                {t}
              </option>
            ))}
          </select>
        </Field>
      </div>
      <Field id="message" label="Message" error={errors.message}>
        <textarea rows="6" required {...aria("message")} className={`${inputClass(errors.message)} min-h-[160px] resize-y`} />
      </Field>

      {/* Campo trampa: invisible para personas, los bots lo llenan */}
      <div aria-hidden="true" className="absolute -left-[9999px] h-px w-px overflow-hidden">
        <label htmlFor="cf-company">Company</label>
        <input ref={honeypot} id="cf-company" name="company" type="text" tabIndex="-1" autoComplete="off" />
      </div>

      <div aria-live="assertive">
        {status === "error" && (
          <p className="rounded-2xl bg-sakura/15 px-4 py-3 font-semibold text-sakura-dark">
            {MSG.error.split(site.phone)[0]}
            <a href={site.tel} className="underline">
              {site.phone}
            </a>
            {MSG.error.split(site.phone)[1]}
          </p>
        )}
      </div>

      <div>
        <button type="submit" className="btn btn-boba w-full sm:w-auto" disabled={status === "sending"} aria-busy={status === "sending"}>
          {status === "sending" && (
            <span className="size-4 animate-spin rounded-full border-2 border-white/40 border-t-white" aria-hidden="true" />
          )}
          Send
        </button>
      </div>
    </form>
  )
}
