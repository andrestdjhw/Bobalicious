import React, { useEffect, useRef, useState } from "react"
import site from "../lib/data"
import { externalProps } from "../lib/track"
import { CloseIcon } from "./Icons"
import { DELIVERY_PLATFORMS, deliveryLinks } from "../lib/delivery"

// Modal de pedido (BRIEF 4.0, inspirado en Porto's). Se abre solo al dar clic en "Order Ahead" del header.
export default function OrderModal({ open, onClose }) {
  const dialogRef = useRef(null)
  const [showDelivery, setShowDelivery] = useState(false)

  useEffect(() => {
    const dialog = dialogRef.current
    if (!dialog) return
    if (open && !dialog.open) dialog.showModal()
    if (!open && dialog.open) dialog.close()
    if (!open) setShowDelivery(false)
  }, [open])

  const { links } = site
  const delivery = deliveryLinks(links.delivery)
  const isToast = url => url && url.includes("toasttab.com")

  return (
    <dialog
      ref={dialogRef}
      onClose={onClose}
      onClick={e => e.target === dialogRef.current && onClose()}
      aria-labelledby="order-modal-title"
      className="m-auto w-[calc(100%-2rem)] max-w-md rounded-card bg-foam p-0 text-tapioca backdrop:bg-tapioca/60 backdrop:backdrop-blur-sm"
    >
      <div className="relative p-8 text-center">
        <button type="button" onClick={onClose} className="absolute top-4 right-4 rounded-full p-2 text-boba hover:bg-lavender-light" aria-label="Close">
          <CloseIcon />
        </button>
        <img src={site.bears?.walk || site.bear} alt="" className="mx-auto -mt-2 mb-3 w-[84px]" width="520" height="727" />
        <h2 id="order-modal-title" className="display text-[34px] text-boba">Order ahead. Skip the line.</h2>
        <p className="mt-3 mb-6 text-ink-soft">Pick up at 221 Broadway, Wisconsin Dells.</p>

        <div className="flex flex-col gap-3.5">
          <a href={links.orderModal} className="btn btn-boba w-full" {...externalProps("order_modal")}>
            Order for Pickup
          </a>
          {/* "Order Delivery" (BRIEF 4.0) despliega las plataformas de 'delivery_links'; aparece con confirmed.delivery = true */}
          {delivery.length > 0 && (
            <div>
              <button
                type="button"
                className="btn btn-sakura w-full"
                aria-expanded={showDelivery}
                aria-controls="order-modal-delivery"
                onClick={() => setShowDelivery(s => !s)}
              >
                Order Delivery
              </button>
              {showDelivery && (
                <div id="order-modal-delivery" className={`mt-3 grid gap-2.5 ${delivery.length > 1 ? "grid-cols-2" : ""}`}>
                  {delivery.map(([id, url]) => {
                    const p = DELIVERY_PLATFORMS[id]
                    return (
                      <a
                        key={id}
                        href={url}
                        target="_blank"
                        rel="noopener"
                        aria-label={`Order on ${p.label}`}
                        data-track="delivery_click"
                        data-location={`order_modal_${id}`}
                        className="flex min-h-12 items-center justify-center rounded-full px-4 py-1.5 text-[15px] font-extrabold shadow-[0_6px_18px_rgba(42,31,102,0.18)] transition-transform hover:-translate-y-0.5"
                        style={{ background: p.bg, color: p.fg }}
                      >
                        {/* El ícono de Uber Eats ya es su nombre; DoorDash lleva ícono + nombre */}
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" className={id === "ubereats" ? "size-9" : "mr-2 size-6 shrink-0"}>
                          <path d={p.icon} />
                        </svg>
                        {id !== "ubereats" && p.label}
                      </a>
                    )
                  })}
                </div>
              )}
            </div>
          )}
          <a href={links.giftCards} className="btn btn-line w-full" {...(isToast(links.giftCards) ? externalProps("order_modal", "giftcard_click") : { "data-track": "giftcard_click", "data-location": "order_modal" })}>
            Buy a Gift Card
          </a>
          <a href={links.loyalty} className="font-display font-bold text-boba underline decoration-sakura decoration-2 underline-offset-4" {...(isToast(links.loyalty) ? externalProps("order_modal", "rewards_click") : { "data-track": "rewards_click", "data-location": "order_modal" })}>
            Join Rewards
          </a>
        </div>

        <p className="mt-6 text-xs text-ink-soft">Ordering is powered by Toast. Earn rewards with every order.</p>
      </div>
    </dialog>
  )
}
