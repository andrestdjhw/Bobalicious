import { useEffect, useState } from "react"

// true cuando el footer ya asoma en pantalla (más de 80 px). Lo usan los botones flotantes
// (DeliveryButtons, QuickLinks) para esconderse y no tapar el footer. Se observa #bobalicious-footer,
// que existe desde el PHP (el <footer> de React se monta adentro después).
export default function useFooterInView() {
  const [inView, setInView] = useState(false)
  useEffect(() => {
    const el = document.getElementById("bobalicious-footer") || document.querySelector("footer")
    if (!el || !("IntersectionObserver" in window)) return
    const io = new IntersectionObserver(([e]) => setInView(e.isIntersecting), { rootMargin: "0px 0px -80px 0px" })
    io.observe(el)
    return () => io.disconnect()
  }, [])
  return inView
}
