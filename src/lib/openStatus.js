// Indicador "Open now / Opens at …" (BRIEF 4.8), calculado en el navegador con el horario del tema
// (no con Toast) y la hora de Wisconsin Dells. Llena cualquier [data-open-status].
import site from "./data"

const DAYS = ["sun", "mon", "tue", "wed", "thu", "fri", "sat"]
const DAY_NAMES = { sun: "Sunday", mon: "Monday", tue: "Tuesday", wed: "Wednesday", thu: "Thursday", fri: "Friday", sat: "Saturday" }

function nowInShop() {
  const parts = Object.fromEntries(
    new Intl.DateTimeFormat("en-US", { timeZone: site.timezone, year: "numeric", month: "numeric", day: "numeric", hour: "numeric", minute: "numeric", hourCycle: "h23" })
      .formatToParts(new Date())
      .map(p => [p.type, p.value])
  )
  const date = new Date(+parts.year, +parts.month - 1, +parts.day)
  return { date, minutes: +parts.hour * 60 + +parts.minute }
}

const toMinutes = t => { const [h, m] = t.split(":").map(Number); return h * 60 + m }
const fmt = t => { const [h, m] = t.split(":").map(Number); return `${h % 12 || 12}${m ? ":" + String(m).padStart(2, "0") : ""}${h >= 12 && h < 24 ? "pm" : "am"}` }

function hoursFor(date) {
  const season = (site.hoursSeasons || []).find(s => s.months.includes(date.getMonth() + 1))
  return season ? season.days[DAYS[date.getDay()]] || null : undefined
}

export function openStatus() {
  if (!site.hoursSeasons || !site.hoursSeasons.length) return null
  const { date, minutes } = nowInShop()
  const today = hoursFor(date)

  if (today && minutes >= toMinutes(today[0]) && minutes < toMinutes(today[1])) {
    return { open: true, text: `Open now · Closes at ${fmt(today[1])}` }
  }
  if (today && minutes < toMinutes(today[0])) {
    return { open: false, text: `Opens at ${fmt(today[0])}` }
  }
  for (let i = 1; i <= 7; i++) {
    const next = new Date(date)
    next.setDate(date.getDate() + i)
    const hours = hoursFor(next)
    if (hours) return { open: false, text: `Opens ${i === 1 ? "tomorrow" : DAY_NAMES[DAYS[next.getDay()]]} at ${fmt(hours[0])}` }
  }
  return null
}

export function initOpenStatus() {
  const els = document.querySelectorAll("[data-open-status]")
  if (!els.length) return
  const status = openStatus()
  els.forEach(el => {
    if (!status) return
    el.querySelector("[data-open-text]").textContent = status.text
    el.querySelector("[data-open-dot]").classList.add(status.open ? "bg-[#7CE38B]" : "bg-sakura")
    el.hidden = false
  })
}
