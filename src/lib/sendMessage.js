import site from "./data"

/**
 * Envío de mensajes por EmailJS (BRIEF 5.3). Lo usan el formulario de Contact y, después, el Chatbot
 * ("Something else": mismo envío que el formulario).
 * Ajustes en inc/config.php › contact → window.bobalicious.contact.
 */

const EMAILJS_URL = "https://api.emailjs.com/api/v1.0/email/send"
const cfg = () => site.contact || {}

let recaptchaLoading = null

/** Carga reCAPTCHA v3 solo si hay site key, y solo cuando alguien empieza a llenar el formulario. */
export function loadRecaptcha() {
  const key = cfg().recaptchaKey
  if (!key) return Promise.resolve(null)
  if (!recaptchaLoading) {
    recaptchaLoading = new Promise((resolve, reject) => {
      const s = document.createElement("script")
      s.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(key)}`
      s.async = true
      s.onload = () => window.grecaptcha.ready(() => resolve(window.grecaptcha))
      s.onerror = reject
      document.head.appendChild(s)
    })
  }
  return recaptchaLoading
}

async function recaptchaToken(action) {
  const grecaptcha = await loadRecaptcha()
  return grecaptcha ? grecaptcha.execute(cfg().recaptchaKey, { action }) : null
}

async function send(templateId, params) {
  const res = await fetch(EMAILJS_URL, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      service_id: cfg().serviceId,
      template_id: templateId,
      user_id: cfg().publicKey,
      template_params: params,
    }),
  })
  if (!res.ok) throw new Error(`EmailJS ${res.status}: ${await res.text()}`)
}

/** Página de origen: la anterior si es del mismo sitio; si no, la actual. */
function sourcePage() {
  try {
    if (document.referrer && new URL(document.referrer).origin === window.location.origin) return document.referrer
  } catch (e) {}
  return window.location.href
}

/**
 * @param {{name: string, email: string, phone?: string, topic: string, message: string}} fields
 * @param {string} action  nombre de la acción para reCAPTCHA (contact, chatbot)
 */
export async function sendMessage(fields, action = "contact") {
  if (!cfg().ready) throw new Error("EmailJS no está configurado (inc/config.php › contact)")

  const params = {
    name: fields.name,
    email: fields.email,
    phone: fields.phone || "",
    topic: fields.topic,
    message: fields.message,
    page: sourcePage(),
    order_url: cfg().orderUrl,
  }
  const token = await recaptchaToken(action)
  if (token) params["g-recaptcha-response"] = token

  await send(cfg().templateId, params)
  // Respuesta al cliente con plantilla propia (opcional; EmailJS también tiene Auto-Reply integrado).
  if (cfg().autoReplyId) {
    await send(cfg().autoReplyId, params).catch((e) => console.warn("Auto-reply", e))
  }
}
