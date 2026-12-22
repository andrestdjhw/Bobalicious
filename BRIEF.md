# BRIEF — Sitio nuevo de Bobalicious · Wisconsin Dells

**Cliente:** DELLSIOSO LLC · marca **Bobalicious** ("boba, sweets & lattes": boba, mochi donuts, café, smoothies y slushies)
**Local:** 221 Broadway, Wisconsin Dells, WI 53965 · (608) 404-3880
**Sitio actual:** https://bobaliciouswisconsindells.com (hoy es un sitio de **Toast Websites**, con pedidos en línea de Toast)
**Para:** Daniel (Dani) y Ricardo, para usar con Claude Code dentro de la carpeta del tema
**Preparado por:** 828 Marketing Solutions · 9 dic 2026 · v2 (con el branding aprobado)
**Fuentes:** **Propuesta de marca Bobalicious (828, may 2026, aprobada por el cliente)**, reporte "Inteligencia Estratégica de Mercado — Edición Completa" de Manuel Luna (50 láminas, 2026), menú y precios de Toast (revisados el 9 dic 2026), sitio actual, documentación de Toast (botones de pedido, GA4/GTM), 828 Brain (lecciones de sitios de restaurante) e inspiración visual pedida por Eunice: **Porto's Bakery** (portosbakery.com).

> Idiomas: lo que es para el equipo está en español. **Todo el texto del sitio está en inglés y es el texto final.** Lo que está entre `[PENDIENTE: …]` o `[CONFIRMAR: …]` no se publica hasta que se llene.

---

## 0. Cómo usar este archivo con Claude Code

1. Guarda este archivo como `BRIEF.md` en la raíz de la carpeta del tema (junto a `functions.php`).
2. En el `CLAUDE.md` del tema (o en el primer mensaje) pon:
   > "Lee BRIEF.md. El copy en inglés es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases. No inventes reseñas, calificaciones, número de reseñas, años, ventas, premios, ingredientes, horarios ni precios que no estén en `menu.json`. Cuando encuentres `[PENDIENTE]` o `[CONFIRMAR]`, deja un comentario `<!-- TODO: ... -->` en la plantilla y no muestres ese texto."
3. **Este sitio NO tiene checkout propio.** Toast hace los pedidos, el cobro, las tarjetas de regalo y el programa de lealtad. El sitio de WordPress vende la experiencia, posiciona en Google y manda al cliente a Toast con un clic (sección 4.0 y sección 9).
4. Construye en este orden: `menu.json` y helper de links de Toast → componentes globales → Home → Menu → Boba Tea → Mochi Donuts → Flavors of the Month → Visit Us → Rewards & Gift Cards → Our Story → FAQ → páginas cortas de categoría → artículos.
5. **Dirección visual:** la **propuesta de marca aprobada** (may 2026): Boba Purple, Sakura Pink, lavanda, oso mascota, estampado de círculos y donas, RIFFIC + Axiforma. Encima, la lógica de Porto's: **pedir y visitar son lo primero** (dos botones siempre a la vista, barra fija en móvil). **Mockup principal: `mockup-home-v2.png` (escritorio) y `mockup-home-v2-mobile-first-screen.png` (móvil).** El v1 queda descartado (usaba colores del logo viejo).

---

## 1. PENDIENTES (llenar antes de publicar)

### Bloquean el lanzamiento
- [ ] **[PENDIENTE: horario real por temporada]** En Toast hoy dice "Open now • Closes at 3:59AM" y "Only accepting scheduled orders". Eso parece un error de configuración. Necesitamos el horario de verano (jun–ago), de primavera/otoño y de invierno, por día. Va en la barra superior, en Visit Us, en el footer, en el schema y en el Google Business Profile, **igual en todos**. Hasta tenerlo, el copy usa `[HOURS]`. **Corregirlo también en Toast** (si no, Toast y Google se contradicen).
- [ ] **[PENDIENTE: logo en vector]** Del branding aprobado (lo tiene el equipo de diseño de 828): SVG horizontal, apilado, icono, oso y versión en blanco. Ver sección 8.
- [ ] **[PENDIENTE: licencias web de RIFFIC y Axiforma]** Si no hay, se usan Fredoka y Plus Jakarta Sans (sección 8).
- [ ] **[CONFIRMAR: el mural / oso de neón]** La presentación muestra un mural con oso de neón. ¿Ya existe en el local? El Home y Visit lo mencionan; si no existe, se quitan esas frases.
- [ ] **[PENDIENTE: fotos reales]** Lista en la sección 7. El sitio entero se apoya en foto de producto. **Nada de stock** (la foto del hero del sitio actual parece generada por IA; no se reutiliza).
- [ ] **[PENDIENTE: links de Toast]** Que el cliente o 828 los copie de Toast Web (sección 4.0, tabla de links): pedido en línea, tarjetas de regalo (eGift Card Shop) y alta en lealtad. El de pedidos ya lo tenemos.
- [ ] **[PENDIENTE: ID de GA4 y de Meta Pixel]** Los da Carlos (sección 9). Dani solo los pega en WordPress. Carlos los pega también en Toast.
- [ ] **[PENDIENTE: dominio]** Hoy el dominio apunta a Toast Websites. Antes de mover el DNS a WordPress, hay que quitar el dominio en Toast Web › Websites, dejar activos los pedidos en línea, y poner las redirecciones de la sección 3. Necesitamos acceso al registrador del dominio y al Toast Web del cliente.

### El cliente debe confirmar (si algo no es cierto, se borra la frase completa)
- [x] **Munchies Donuts → decidido:** la propuesta de marca aprobada no tiene sub-marca de donas; el logo usa la segunda "O" como mochi donut. En el sitio se dice **"mochi donuts" de Bobalicious**. Si el cliente quiere conservar "Munchies Donuts", se agrega como nombre de la línea en `/mochi-donuts/` y nada más cambia.
- [ ] **Sabores de mochi donuts** que maneja (nombres reales), y si hay "donut of the day".
- [ ] **Toppings y personalización:** tipos de boba (tapioca, popping boba: cuáles), nivel de azúcar, nivel de hielo, leche alternativa (avena, almendra, etc.), crème brûlée foam, sea salt foam. **Solo lo que de verdad ofrece.**
- [ ] **Bebidas sin cafeína** para niños (el reporte lo pide para familias). Las slushies, smoothies y lemonades parecen sin té ni café; confirmar.
- [ ] **Sándwiches:** el sitio actual dice "delicious sandwiches and pastries", pero el menú de Toast no tiene sándwiches. Si no hay, no se mencionan.
- [ ] **Delivery:** el sitio actual dice "Delivery Or Pickup". ¿Hay delivery por Toast? ¿Hasta dónde? ¿También DoorDash o Uber Eats? (El reporte recomienda que el delivery no pase del 15% del ingreso; el sitio empuja **pickup**.)
- [ ] **Recargo del 3% con tarjeta de crédito** (lo dice Toast). Se menciona en la FAQ porque Toast lo muestra; si lo quitan, se borra.
- [ ] **Historia de los dueños** para Our Story: nombres que se pueden publicar, de dónde son, cuándo abrieron en Broadway, por qué boba en Wisconsin Dells. Una foto de ellos en el mostrador.
- [ ] **Español:** el menú tiene Mangonada, chamoy, Tajín y Jarritos, y el reporte habla de la comunidad hispana local. ¿Se atiende en español? Si sí, va "Se habla español" en la barra superior y en Visit Us.
- [ ] **Redes:** Facebook `facebook.com/profile.php?id=61572224491038` (está en el sitio actual). Faltan Instagram y TikTok (el reporte usa `@bobaliciouswisconsindells`; confirmar que existe y el usuario exacto). Pedir que reserven un usuario corto en Facebook (ej. `facebook.com/bobaliciousdells`).
- [ ] **Reseñas reales** de Google para destacar (3–5, palabra por palabra) y la calificación actual. Si el perfil tiene pocas reseñas, el widget va igual (es estándar 828), pero sin número de estrellas escrito a mano.
- [ ] **Grupos y pedidos grandes** (fiestas, equipos deportivos, grupos de waterpark). Porto's tiene catering. Si Bobalicious acepta pedidos grandes, se agrega una página corta en fase 2.

### Datos confirmados (fuente entre paréntesis)
- **Nombre visible:** Bobalicious. **Razón social:** DELLSIOSO LLC (reporte, portada).
- **Dirección:** 221 Broadway, Wisconsin Dells, WI 53965 (sitio y Toast).
- **Teléfono:** (608) 404-3880 · `tel:+16084043880` (sitio y Toast).
- **Pedidos en línea:** Toast. Página pública: `https://www.toasttab.com/local/order/bobalicious-221-broadway` (encontrada en Google el 9 dic 2026). Pickup y pedidos programados.
- **Lealtad y tarjetas de regalo:** existen en Toast (el sitio actual tiene "Loyalty Sign Up" y "Gift Cards").
- **Menú y precios:** los de Toast al 9 dic 2026 (sección 4.2 y `menu.json`).

---

## 2. Estrategia en una página

### La idea central (del reporte de Manuel)
**No venden bebidas ni donas. Venden dos momentos del mismo viaje.** Bobalicious es la experiencia que se fotografía (personalizar, el color, el vaso en la mano en Broadway). Las mochi donuts son el antojo (verlo y comprarlo en segundos). Juntos son "la foto del día en Broadway".

### Quién compra (reporte, lámina 15)
1. **Gen Z de viaje (18–28):** ya vio la bebida en TikTok antes de llegar. Busca "boba Wisconsin Dells".
2. **Familias con niños:** los niños escogen por color. Necesitan opciones sin cafeína y la dona a la vista.
3. **Parejas / millennials (28–42):** buscan algo auténtico y "no de cadena". Revisan Instagram y Google antes.
4. **Gente local:** cliente de hábito, sostiene el invierno. Bebidas calientes, especiales de entre semana, lealtad.

De dónde vienen los turistas: Chicago y suburbios, Milwaukee y Madison, Minneapolis/Twin Cities, y Iowa, Michigan y Ohio (reporte, lámina 10). Muchos deciden **desde el celular, en la calle o el día antes**, en Google Maps.

### Los dos objetivos del sitio (Eunice, 9 dic 2026)
1. **Pedidos en línea** (Toast): conversión `purchase` y `order_click`.
2. **Visitas al local** (221 Broadway): conversión `directions_click`, `phone_click` y vistas de `/visit/`.
Cada pantalla tiene un botón para cada objetivo. El resto del contenido (combo, sabores, reseñas, Sweet Souvenirs) existe para alimentar uno de los dos.

### Qué tiene que lograr el sitio (en orden)
1. **Que pidan:** botón de pedir en todas partes, fijo en móvil, y cada bebida del menú con su propio link al artículo en Toast.
2. **Que los encuentren en Google** para "boba tea Wisconsin Dells", "bubble tea Wisconsin Dells", "mochi donuts / donut shop Wisconsin Dells" y "Broadway Wisconsin Dells food". El reporte dice que sin presencia en Google y Maps, el turista que planea no los encuentra.
3. **Que vendan el combo** boba + dona en cada página (el reporte lo marca como la palanca de ticket número 1).
4. **Que dejen reseña y se unan a lealtad** (QR en el vaso, link en el correo de Toast, página Rewards).
5. **Que la foto salga del local**: hashtag y usuario en todo el sitio para que suban su foto.

### Brechas que aprovechamos (reporte, láminas 25 y 49)
- En Broadway nadie más junta boba personalizable + donas fotografiables.
- Las heladerías y snack bars de Broadway compiten por el mismo antojo, pero no tienen la narrativa de "lo vi en TikTok".
- Las cadenas (Dunkin') no son competencia directa: el que busca "specialty donut" no quiere una dona de cadena.
- Los kioscos de temporada no tienen Google, reseñas ni contenido acumulado.

### Lo que NO va en el sitio (aunque esté en el reporte)
Las metas de venta ($300K, $500–600K), el ticket promedio, los márgenes, el costo por bebida, el número de empleados, los porcentajes de temporada y los datos de IBISWorld son **internos**. No se publican. Tampoco "5M visitors" ni "$2.05B" como argumento de venta: al cliente final no le importa.

---

## 3. Mapa del sitio

### Menú principal (escritorio)
`Menu` · `Mochi Donuts` · `Visit` · `Rewards` · `Gift Cards` · botón secundario `Directions` (borde) · botón principal `Order Ahead` (Boba Purple). **Los dos objetivos del sitio, pedir y visitar, tienen botón en el header.**

En **"More"** (o en el footer): `Flavors of the Month` · `Gift Cards` · `Our Story` · `FAQ` · `Journal`

### Páginas
| Página | URL | Para qué |
|---|---|---|
| Home | `/` | Pedir, ver lo nuevo, ver reseñas, saber dónde están |
| Menu | `/menu/` | Menú completo con precios y link de pedido por artículo |
| Boba Tea | `/boba-tea/` | SEO "boba tea / bubble tea Wisconsin Dells"; cómo personalizar |
| Mochi Donuts | `/mochi-donuts/` | SEO "mochi donuts / donut shop Wisconsin Dells"; combo |
| Flavors of the Month | `/flavors-of-the-month/` | Bebidas de temporada; se actualiza cada mes |
| Coffee | `/coffee/` | SEO "coffee Wisconsin Dells"; base local de invierno |
| Smoothies & Slushies | `/smoothies-slushies/` | Familias, días de calor, sin cafeína |
| Plan Your Visit | `/visit/` | Dirección, horario, cómo llegar, estacionamiento, foto con el oso |
| Rewards & Gift Cards | `/rewards/` | Lealtad y tarjetas de regalo (links a Toast) |
| Our Story | `/our-story/` | Historia de los dueños (E-E-A-T, "no somos cadena") |
| FAQ | `/faq/` | Preguntas reales; schema FAQPage |
| Journal | `/journal/` | 4 artículos (sección 5.10) |
| Contact | `/contact/` | Formulario corto (preguntas, grupos, prensa) |
| Privacy · Terms · Thank You | `/privacy-policy/` · `/terms/` · `/thank-you/` (noindex) | Legales |

### Redirecciones 301 (al salir de Toast Websites)
| Viejo (Toast Websites) | Nuevo |
|---|---|
| `/order` y `/order/*` | `https://www.toasttab.com/local/order/bobalicious-221-broadway` |
| `/menu` (hoy da 404) | `/menu/` |
| `/loyalty-sign-up` | `/rewards/` |
| `/giftcards` o la ruta que use Toast | `/rewards/#gift-cards` |

> Antes de cambiar el DNS, Dani revisa en Google Search Console (o con `site:bobaliciouswisconsindells.com`) qué otras URLs están indexadas y las agrega aquí.

---

## 4. Páginas y copy

### 4.0 Componentes globales

#### Links de Toast (una sola fuente; nunca escritos a mano en plantillas)
Crear en el tema un archivo `inc/toast-links.php` (o una página de opciones) con:

| Clave | URL | Estado |
|---|---|---|
| `order` | `https://www.toasttab.com/local/order/bobalicious-221-broadway` | Confirmado (9 dic 2026). Confirmar en Toast Web que es el link oficial de "Online Ordering". |
| `order_item_base` | `https://www.toasttab.com/local/order/bobalicious-221-broadway/` + `item-{slug}_{guid}` | Formato confirmado (ej. `item-thai-tea_c42105c4-daea-4a7a-b12f-b18623022adc`). El `guid` de cada artículo va en `menu.json`. |
| `gift_cards` | `[PENDIENTE: link del eGift Card Shop de Toast]` | Toast Web › Gift Cards |
| `loyalty` | `[PENDIENTE: link de alta en Toast Loyalty]` | Toast Web › Loyalty |
| `toast_app` | `https://join.toast.app` | Opcional (botón "Order in the Toast app") |

Reglas:
- Todos los links a Toast abren **en la misma pestaña** en móvil y en pestaña nueva en escritorio (`target="_blank" rel="noopener"`).
- Todos llevan UTM para saber qué botón vende: `?utm_source=website&utm_medium=button&utm_campaign={lugar}` (ej. `home_hero`, `menu_item`, `sticky_mobile`, `donuts_combo`).
- Todos disparan el evento `order_click` (sección 9) con el parámetro `button_location`.
- Si un artículo de `menu.json` no tiene `guid`, su botón va al link general `order`. Nunca a un link roto.

#### `menu.json` (fuente única del menú)
- Archivo en `/data/menu.json` (o CPT "Menu Item" con ACF si Dani prefiere que el cliente lo edite en wp-admin; **recomendado CPT**, porque el menú cambia cada mes).
- Campos por artículo: `name`, `category`, `subcategory`, `description` (la de la sección 4.2, literal), `price` (texto, ej. "$8.99"), `toast_guid`, `toast_slug`, `badges` (ej. `["Flavor of the Month"]`, `["Caffeine-free"]` solo si está confirmado), `image`, `alt`, `available` (true/false).
- Debajo de cada lista de precios va el aviso: *"Prices shown as of [PRICE_DATE]. Final price and availability are confirmed when you order on Toast."*
- Dani deja anotado en el panel quién actualiza precios y cuándo (`[PENDIENTE: responsable]`).

#### Barra superior (escritorio; en móvil se esconde)
`221 Broadway, Wisconsin Dells` (link a Google Maps) · punto verde + `Open today · [HOURS]` · `(608) 404-3880` · íconos de Facebook, Instagram y TikTok · `[Se habla español — CONFIRMAR]`

#### Navbar (fija, React)
- Logo a la izquierda. Menú al centro. A la derecha: botón **Directions** (borde Boba Purple) y botón **Order Ahead** (Boba Purple, texto blanco).
- Al hacer scroll se encoge y queda Milk Foam con sombra suave. En móvil: logo + Order Ahead; Directions vive en la barra fija.

#### Modal de pedido (inspirado en el de Porto's; aparece al dar clic en cualquier "Order Ahead" del header, **no** al cargar la página)
- **Título:** Order ahead. Skip the line.
- **Texto:** Pick up at 221 Broadway, Wisconsin Dells.
- **Botón 1 (principal):** Order for Pickup → `order`
- **Botón 2:** `[CONFIRMAR delivery]` Order Delivery → `order`
- **Botón 3:** Buy a Gift Card → `gift_cards`
- **Botón 4 (texto):** Join Rewards → `loyalty`
- **Línea chica:** Ordering is powered by Toast. Earn rewards with every order.

#### Barra fija en móvil (estándar 828, adaptada a turista)
Dos botones del mismo ancho: **Order Ahead** (Boba Purple) · **Directions** (Sakura Pink, texto Tapioca, link a Google Maps). Son los dos objetivos del sitio. El teléfono va en el menú hamburguesa, no en la barra: el turista pide o camina, casi no llama.

#### Tira de confianza (debajo del hero)
Cuatro piezas, con ícono de línea:
- **On Broadway** — Right in downtown Wisconsin Dells.
- **Made your way** — Pick your tea, sweetness, ice and toppings.
- **Order ahead** — Skip the line with pickup on Toast.
- **Earn rewards** — Points on every order.

#### Widget de reseñas (estándar 828: arriba en el Home, justo después de la tira de confianza)
Trustindex (o el que use 828) conectado al Google Business Profile, con botón **"Leave a review"** → link directo de reseña de Google `[PENDIENTE: link de reseña del GBP]`. Título: **"Broadway is talking."** Sin número de estrellas escrito a mano.

#### Banda de UGC (antes del footer, en todas las páginas)
- **Título:** Share your Bobalicious moment
- **Texto:** Tag @`[usuario de Instagram — CONFIRMAR]` and #BobaliciousDells. We repost our favorites every week.
- Feed de Instagram (6 fotos) o, si no hay, 6 fotos propias en cuadrícula.

#### Footer
- Logo en blanco sobre Tapioca · **"Boba, sweets & lattes on Broadway."**
- Dirección (link a Maps) · teléfono · horario `[HOURS]`
- Links: Menu · Boba Tea · Mochi Donuts · Flavors of the Month · Plan Your Visit · Rewards · Gift Cards · Our Story · FAQ · Journal · Contact
- Botones: Order Ahead · Get Directions
- Redes · Privacy · Terms · Cookie Settings
- "© 2026 Bobalicious · DELLSIOSO LLC" · **"Crafted by 828 Marketing Solutions"** (link a 828)

---

### 4.1 Home — `/` (sigue `mockup-home-v2.png` y `mockup-home-v2-mobile-first-screen.png`)

**Meta title:** Bobalicious | Boba Tea & Mochi Donuts in Wisconsin Dells
**Meta description:** Boba, mochi donuts and lattes on Broadway in Wisconsin Dells. Order ahead for pickup or plan your visit to 221 Broadway. Sip, smile, repeat.
**H1 (texto chico arriba del titular, es el H1 real para SEO):** Boba, mochi donuts & lattes in Wisconsin Dells
**Titular grande (no es H1; `<p class="display">`):** Sip, smile, repeat.

> **Regla del Home:** los dos objetivos (pedir y visitar) siempre tienen un botón a la vista. En móvil, la primera pantalla muestra titular + los dos botones sin hacer scroll, y la barra fija de abajo dice **Order Ahead · Directions**.

**1. Hero (fondo Milk Foam con el estampado de círculos de la marca)**
- Etiqueta (pastilla): ✦ The sweetest stop on Broadway
- H1: Boba, mochi donuts & lattes in Wisconsin Dells
- Titular: **Sip, smile, repeat.** ("repeat." en Sakura Pink)
- Texto: Make your drink your way, grab a mochi donut, and take home the moment. Order ahead to skip the line, or come say hi at 221 Broadway.
- Botón 1: **Order Ahead for Pickup** (Boba Purple) → `order` (UTM `home_hero`)
- Botón 2: **Plan Your Visit** (Sakura Pink, texto Tapioca) → `/visit/`
- Línea chica: 📍 221 Broadway, downtown Dells · ⏱ Ready when you get here
- Lado derecho: dos fotos tipo "postal" inclinadas (bebida en mano frente a Broadway + mochi donut), el **oso mascota** asomándose y un sticker circular rosa: **NEW · Dew You Love Me milk tea** (cambia con el sabor del mes).

**2. Cinta que corre (marquee, fondo Tapioca, texto blanco, separadores rosas)**
Sip ✦ Smile ✦ Repeat ✦ Boba ● Sweets ● Lattes ✦ Sweet memories together ✦
(Animación lenta, se detiene con `prefers-reduced-motion`.)

**3. Las dos puertas (dos tarjetas grandes lado a lado; en móvil, una arriba de otra)**
- **Tarjeta morada — ORDER AHEAD**
  - Título: **Skip the line.**
  - Texto: Order on your phone, walk Broadway, and pick it up when it's ready. Earn rewards on every order.
  - ✓ Pickup at 221 Broadway · ✓ Every drink made your way · ✓ Points toward free drinks
  - Botón: **Start My Order** → `order` (UTM `home_door_order`)
- **Tarjeta blanca — COME SAY HI**
  - Título: **Make it your stop.**
  - Texto: Right in downtown Wisconsin Dells. Bring the crew, pick your flavors, and snap a photo with the bear. `[CONFIRMAR que hay oso/mural en el local; si no, quitar "and snap a photo with the bear"]`
  - 📍 221 Broadway, Wisconsin Dells, WI 53965 · 🕑 Today: [HOURS] · 📞 (608) 404-3880
  - Botón: **Get Directions** → Google Maps (evento `directions_click`)

**4. Reseñas (estándar 828, arriba)** — Título: **Everyone's talking 💜** · Subtítulo: Real reviews from Google. · Botón: Leave a Review. Widget Trustindex. Sin estrellas escritas a mano.

**5. New this month** — igual que v1 (4 tarjetas de Flavors of the Month con precio y botón Order). Botón: See the Full Menu.

**6. El combo (fondo Sakura Pink con estampado)**
- Etiqueta: THE BROADWAY COMBO
- Título: **One boba. One donut. One sweet memory.**
- Texto: Add a mochi donut to any drink. Crispy outside, soft and chewy inside, and every one has its own flavor and topping. Together, they're the photo of the day.
- Botón: **Add a Donut to My Order** → `order` (UTM `home_combo`)
- Línea: Mochi donuts from $4.50 · 3, 4, 6 and 8 packs for the whole crew.

**7. Sweet Souvenirs (fondo Boba Purple; el concepto central de la marca; empuja la visita)**
- Etiqueta: SWEET SOUVENIRS
- Título: **Take home the moment.**
- Texto: The best part of a trip isn't always the biggest ride. Sometimes it's a little stop on Broadway, a drink in your favorite color, and a photo you'll keep. Come make yours.
- Cuatro datos: **📍 221 Broadway** Downtown Wisconsin Dells · **📸 Photo wall** `[CONFIRMAR: mural / oso de neón]` · **👨‍👩‍👧 Bring the crew** Caffeine-free picks for kids `[CONFIRMAR]` · **⏱ In a hurry?** Order ahead, grab and go
- Botones: **Plan Your Visit** · **Get Directions**
- Dos polaroids de clientes (UGC con permiso) con pie: "#BobaliciousDells" y "Sweet memories together". El oso en la esquina.

**8. Your drink, your rules** — 3 pasos (igual que v1) + botón Start Your Order.

**9. Something for everyone** — 6 categorías en círculos con foto: Fruit Teas (From $7.99) · Milk Teas (From $8.50) · Slushies (From $8.50) · Smoothies ($9.99) · Coffee (From $4.99) · Mochi Donuts (From $4.50).

**10. Rewards (fondo Lavender Milk)** — Título: **Drinks on us, eventually.** · Texto: Join Bobalicious Rewards and earn toward free drinks every time you order. Gift cards work in the shop and online. · Botones: Join Rewards · Buy a Gift Card · Ilustración: tarjeta de regalo morada con el logo.

**11. Good to know** — FAQ corto (4 preguntas de 4.10).

**12. Share the sweetness (UGC)** — Tag @[instagram] and #BobaliciousDells. We repost our favorites every week.

**13. Footer (fondo Tapioca)** — logo en blanco · "Boba, sweets & lattes on Broadway." · resto igual que el componente global.

**Nota de "Our Story":** en v2 la historia de los dueños sale del Home (se queda en `/our-story/`). El concepto de marca (Sweet Souvenirs) ya cumple la función de "no somos cadena" en el Home.

---

### 4.2 Menu — `/menu/`

**Meta title:** Menu | Boba Tea, Smoothies, Coffee & Mochi Donuts | Bobalicious
**Meta description:** See the full Bobalicious menu: fruit teas, milk teas, lemonades, smoothies, slushies, coffee and mochi donuts. Order any drink for pickup on Broadway in Wisconsin Dells.
**H1:** The Bobalicious Menu
**Intro:** Every drink can be ordered ahead for pickup. Tap any item to add it to your order.

Navegación pegajosa por categorías (chips): Flavors of the Month · Specialty Teas · Milk Teas · Fruit Teas · Lemonades · Smoothies · Slushies · Iced Coffee · Hot Coffee · Mochi Donuts · Desserts · Bottled Drinks

Cada artículo: foto (si hay), nombre, descripción, precio y botón **Order** (link al artículo en Toast). En escritorio, 3 columnas; en móvil, lista con foto chica a la izquierda.

> Las descripciones de abajo son las de Toast, editadas para leer mejor y sin repetir. **Si el cliente cambia una receta, se cambia aquí y en Toast.** Precios: Toast, 9 dic 2026.

**Flavors of the Month** *(Toast: "Flavors of the Month!")*
- **Dew You Love Me Milk Tea** — $11.99 — Smooth honeydew milk tea topped with rich crème brûlée foam, torched for a caramelized finish, with chewy boba. Sweet, creamy and a little bit extra.
- **Cloud 9 Mocha** — $10.99 — A rich, chocolatey iced mocha with espresso and chewy boba, finished with a light sea salt foam for the perfect sweet and salty balance.
- **Twilight Bloom Fruit Tea** — $10.99 — Juicy peach and tropical passion fruit tea with pomegranate and lychee rose popping boba. Floral, fruity and made for golden hour.
- **Peachy Mangonada Slushie** — $11.99 — A frozen blend of ripe peach and mango, swirled with chamoy, peach popping boba and a hint of Tajín.

**Specialty Teas**
- **Ube Taro Milk Tea** — $8.99 — Earthy ube and nutty taro in a velvety, creamy blend with hints of vanilla.
- **Tiger Milk Tea** — $8.99 — Creamy black milk tea with signature "tiger stripe" brown sugar syrup.
- **Thai Tea** — $8.99 — Bold black tea with aromatic spices, rich and sweet, with its signature orange color.
- **Strawberry Iced Matcha Latte** — $9.50 — Matcha, sweet strawberry and smooth milk, layered so you can see every color.
- **Iced Matcha Latte** — $8.99 — Premium matcha and velvety milk with an earthy, refreshing finish.

**Milk Teas**
- **Classic Milk Tea** — $8.50 — Smooth black tea and sweet cream. The one that started it all.
- **Okinawa Brown Sugar Milk Tea** — $8.99 — Black milk tea with deep, caramelized Okinawa brown sugar.
- **Strawberry Milk Tea** — $8.99 — Creamy, fruity and sweet. Strawberry and milk in perfect balance.
- **Honeydew Milk Tea** — $8.99 — Light, creamy and refreshing honeydew.

**Fruit Teas** — all $7.99
- **Jasmine Green Tea** — Fragrant jasmine and smooth green tea. Light and floral.
- **Strawberry Fruit Tea** — Sweet, tangy strawberry with crisp tea.
- **Passion Fruit Tea** — Tangy and tropical.
- **Mango Fruit Tea** — A tropical getaway in a cup.
- **Peach Fruit Tea** — Juicy peach, refreshing and sweet.
- **Lychee Rose Fruit Tea** — Sweet lychee and delicate rose. Beautifully fragrant.
- **Red Guava Fruit Tea** — Red guava with house-brewed green tea, lightly sweet.
- **Banana Fruit Tea** — Smooth banana with house-brewed green tea. A tropical twist.

**Lemonades** — all $7.99
- **Original Lemonade** — Classic sweet-tart lemonade, ice cold.
- **Strawberry Lemonade** — Tastes like summer in every sip.
- **Passion Fruit Lemonade** — Bold, tangy and tropical.
- **Mango Lemonade** — Golden mango and zesty lemon.
- **Peach Lemonade** — Light, juicy and balanced.
- **Lychee Rose Lemonade** — Floral, fragrant and bright.
- **Red Guava Lemonade** — Sweet guava and citrus.

**Smoothies** — $9.99 (Cookie Monster Frappé $11.99)
- **Ube Taro Smoothie** — Sweet ube and nutty taro in a creamy, dreamy blend.
- **Cookies & Cream Smoothie** — Vanilla, crushed cookies and a rich chocolaty crunch.
- **Cookie Monster Frappé** — $11.99 — Cookies & cream smoothie swirled with bold coffee.
- **Strawberry · Banana · Passion Fruit · Mango · Peach · Lychee Rose · Red Guava Smoothie** — Creamy, frosty and fruity. (Una línea por sabor en `menu.json`; descripción corta: "Creamy and frosty, made with [flavor].")

**Slushies** — $8.50 (Mangonada $8.99)
- **Mangonada Slushie** — $8.99 — Mango slush swirled with tangy chamoy, with Tajín on the side so you can make it as spicy as you like.
- **Strawberry · Passion Fruit · Mango · Peach · Lychee Rose · Red Guava · Banana Slushie** — Icy, fruity and made for hot days on Broadway.

**Iced Coffee (24 oz)**
- Iced Mocha $7.99 · Iced Latte $7.50 · Iced Vanilla Latte $7.99 · Iced Caramel Macchiato $7.99 · Iced Americano $6.99 · Iced Vanilla Americano $7.50 · Iced Cappuccino $7.50 · Iced Vanilla Cappuccino $7.99
- Descripción de categoría: **Espresso over ice, smooth and strong. Big enough for a full day in the Dells.**

**Hot Coffee (16 oz)**
- Hot Mocha $5.99 · Hot Chocolate $5.50 · Hot Latte $5.99 · Hot Vanilla Latte $5.99 · Hot Caramel Macchiato $5.99 · Hot Americano $4.99 · Hot Vanilla Americano $5.50 · Hot Cappuccino $5.50 · Hot Vanilla Cappuccino $5.99
- Descripción de categoría: **Warm, cozy and ready for Wisconsin winters.**

**Mochi Donuts** (ver 4.4)
- Mochi Donut 1 pack $4.50 · 3 pack $12.99 · 4 pack $16.99 · 6 pack $22.99 · 8 pack $29.99

**Desserts — Pastries** ($8.99; hoy salen "Out of stock" en Toast → `available: false`, no se muestran hasta que vuelvan)
- Dubai Chocolate Pastry · Oreo Pastry · Strawberry Heart Pastry

**Bottled Drinks**
- Coca-Cola $5.50 · Mandarin Jarrito $5.50 · Lime Jarrito $5.50 · Fruit Punch Jarrito $5.50 · Bottled Water $2.99

**Pie de página del menú:** Prices shown as of [PRICE_DATE]. Final price and availability are confirmed when you order on Toast. `[CONFIRMAR]` A 3% fee applies to credit card payments.
**Botón final:** Order for Pickup

---

### 4.3 Boba Tea — `/boba-tea/`

**Meta title:** Boba Tea in Wisconsin Dells | Bubble Tea on Broadway | Bobalicious
**Meta description:** Looking for boba tea in Wisconsin Dells? Bobalicious makes fruit teas, milk teas and specialty teas your way on Broadway. Order ahead for pickup.
**H1:** Boba Tea in Wisconsin Dells, Made Your Way

**Intro:** Bubble tea, boba, pearl tea: whatever you call it back home, you'll find it at 221 Broadway. We make every drink to order, so you choose the tea, the sweetness, the ice and the toppings.

**H2: Fruit tea or milk tea?**
- **Fruit teas** are light, bright and refreshing. Start here if it's hot out or if it's your first boba. Try Lychee Rose or Passion Fruit.
- **Milk teas** are creamy and rich. Try Okinawa Brown Sugar, Ube Taro or Thai Tea.
- **Specialty teas** are our signatures, including matcha lattes and Tiger Milk Tea with brown sugar stripes.

**H2: Build your boba** `[CONFIRMAR cada opción]`
- **Sweetness:** [0% · 25% · 50% · 75% · 100%]
- **Ice:** [No ice · Less · Regular]
- **Toppings:** [Tapioca boba · popping boba flavors · foams]
- **Milk:** [opciones]

**H2: First time? Order one of these**
Tres tarjetas: Twilight Bloom Fruit Tea · Okinawa Brown Sugar Milk Tea · Ube Taro Milk Tea (con botón Order).

**H2: Make it a combo**
Every boba goes better with a mochi donut. Add one at checkout. → Add a Donut

**FAQ de la página:** "What is boba?" · "Is boba tea caffeinated?" · "What's the difference between boba and popping boba?" (sección 4.10)

**Keywords objetivo:** boba tea wisconsin dells · bubble tea wisconsin dells · boba near me (desde Dells) · milk tea wisconsin dells. `[PENDIENTE: volúmenes de búsqueda]` (el reporte las marca como "crítico"; sacar volumen de Google Keyword Planner o Semrush antes de cerrar).

---

### 4.4 Mochi Donuts — `/mochi-donuts/`

**Meta title:** Mochi Donuts in Wisconsin Dells | Bobalicious on Broadway
**Meta description:** Japanese-style mochi donuts, crispy outside and chewy inside, on Broadway in Wisconsin Dells. Grab one with your boba or a box for the crew.
**H1:** Mochi Donuts on Broadway

**Intro:** Crispy outside, soft and chewy inside. Our mochi donuts are Japanese-style donuts, and every one comes in its own flavor and topping. Grab one with your boba, or a box for the whole crew.

**H2: Pick your pack**
| Pack | Price |
|---|---|
| 1 donut | $4.50 |
| 3 pack | $12.99 |
| 4 pack | $16.99 |
| 6 pack | $22.99 |
| 8 pack | $29.99 |
Botón: **Order Donuts**

**H2: Today's flavors**
`[PENDIENTE: sabores reales; tarjeta por sabor con foto]`. Si el cliente hace "donut of the day", aquí va: **Donut of the Day — only until they're gone.**

**H2: What is a mochi donut?**
A mochi donut is made with rice flour, which gives it a light, crisp outside and a soft, springy chew inside. They're often shaped as a ring of little connected balls, so they're easy to pull apart and share. `[CONFIRMAR forma y receta]`

**H2: The Broadway combo**
One boba. One donut. The photo of the day. → Order a Combo

**Keywords:** mochi donuts wisconsin dells · donut shop wisconsin dells · specialty donuts wisconsin dells. `[PENDIENTE: volúmenes]`


---

### 4.5 Flavors of the Month — `/flavors-of-the-month/`

**Meta title:** Seasonal Boba & Drinks of the Month | Bobalicious Wisconsin Dells
**Meta description:** Limited-run drinks at Bobalicious, made for this season only. See what's new this month on Broadway in Wisconsin Dells.
**H1:** Flavors of the Month
**Intro:** New drinks, for a short time only. When they're gone, they're gone, so if you see one you like, don't wait for your next trip.
- Rejilla con los artículos con badge "Flavor of the Month" (de `menu.json`).
- **H2: Coming next** `[opcional; solo si el cliente avisa]`
- **Instrucción a Dani:** esta página se arma sola con el badge. El cliente solo marca y desmarca. Cada mes se actualiza la fecha en el meta (`Updated [Month Year]`).

### 4.6 Coffee — `/coffee/` (página corta)
**Meta title:** Coffee in Wisconsin Dells | Iced & Hot Lattes on Broadway | Bobalicious
**Meta description:** Iced lattes, mochas, Americanos and hot coffee on Broadway in Wisconsin Dells. Order ahead for pickup at Bobalicious.
**H1:** Coffee on Broadway
**Texto:** Big iced coffees for long summer days, and hot lattes for Wisconsin winters. Add boba to any coffee for a little extra fun. `[CONFIRMAR que se puede agregar boba]`
- Lista de Iced Coffee y Hot Coffee (de `menu.json`). Destacado: **Cloud 9 Mocha** (de temporada).
- Botón: Order Coffee

### 4.7 Smoothies & Slushies — `/smoothies-slushies/` (página corta)
**Meta title:** Smoothies & Slushies in Wisconsin Dells | Bobalicious
**Meta description:** Fruit smoothies, slushies and the Mangonada Slushie with chamoy and Tajín. A cool stop for the whole family on Broadway in Wisconsin Dells.
**H1:** Smoothies & Slushies
**Texto:** Frosty, fruity and kid-approved. Our slushies and smoothies come in tropical flavors like mango, passion fruit, lychee rose and red guava, plus the Mangonada Slushie with chamoy and Tajín on the side.
- `[CONFIRMAR]` Si no tienen té ni café: badge **Caffeine-free** en estas dos categorías y en Lemonades, y la línea: "Caffeine-free picks for the kids: every smoothie, slushie and lemonade."

### 4.8 Plan Your Visit — `/visit/` (página clave del segundo objetivo)
**Meta title:** Visit Bobalicious | 221 Broadway, Wisconsin Dells, WI
**Meta description:** Plan your stop at Bobalicious, 221 Broadway in downtown Wisconsin Dells. Hours, directions, parking tips and the best time to skip the line.
**H1:** Plan Your Visit to 221 Broadway
**Intro:** Every trip deserves a sweet stop. Here's everything you need to make Bobalicious yours.
- **Bloque de datos (arriba, con mapa):** 221 Broadway, Wisconsin Dells, WI 53965 · (608) 404-3880 · **Get Directions** (botón grande) · `[HOURS por temporada; tabla]` + "Hours change with the season. Check this page or our Google listing before you visit."
- **H2: Open right now?** Indicador "Open now / Opens at …" calculado con el horario del tema (no con Toast). Si no hay horario confirmado, este bloque no se muestra.
- **H2: Skip the line** — Busy summer afternoon? Order ahead and pick up at the counter. → Order Ahead for Pickup
- **H2: Snap a sweet souvenir** — `[CONFIRMAR: mural, oso de neón o rincón de fotos]` Our photo wall is made for sharing. Tag @[instagram] and #BobaliciousDells, and we might repost you.
- **H2: Bringing the crew?** — Big group? Order ahead so everything's ready when you walk in. `[CONFIRMAR: bebidas sin cafeína para niños, pedidos grandes]`
- **H2: Getting here** — `[PENDIENTE: estacionamiento, cuadra, referencias que el cliente confirme]`
- Mapa de Google embebido (lazy-load).
- `[Se habla español — CONFIRMAR]`
- Schema `CafeOrCoffeeShop` (sección 10) también en esta página.

### 4.9 Rewards & Gift Cards — `/rewards/`
**Meta title:** Rewards & Gift Cards | Bobalicious Wisconsin Dells
**Meta description:** Join Bobalicious Rewards to earn toward free drinks, and send a gift card that works in the shop and online.
**H1:** Rewards & Gift Cards
- **H2: Bobalicious Rewards** — Earn toward rewards every time you order, in the shop or online. Sign up once, then just give your phone number at the counter. `[CONFIRMAR mecánica: puntos por dólar y premio]` → **Join Rewards**
- **H2 (id `gift-cards`): Gift Cards** — The easiest gift for anyone who loves boba. Buy one online and send it by text or email. `[CONFIRMAR eGift]` → **Buy a Gift Card**
- Línea chica: Rewards and gift cards are managed securely through Toast.

### 4.10 FAQ — `/faq/` (schema FAQPage; en el Home van las 4 primeras)
1. **Can I order ahead?** Yes. Order online for pickup and skip the line at 221 Broadway. Tap "Order Ahead" anywhere on this site.
2. **What is boba?** Boba are chewy tapioca pearls served in tea, usually through a wide straw. We also have popping boba, which are little juice-filled spheres that burst when you bite them.
3. **Is boba tea caffeinated?** Most teas have some caffeine, and so do our coffees and matcha drinks. `[CONFIRMAR]` Our smoothies, slushies and lemonades are caffeine-free.
4. **What are mochi donuts?** Japanese-style donuts made with rice flour. They're crispy outside and soft and chewy inside.
5. **Can I change the sweetness or ice?** `[CONFIRMAR]` Yes. Pick your sweetness and ice level when you order, in the shop or online.
6. **Do you have dairy-free options?** `[PENDIENTE: respuesta real]`
7. **Do you deliver?** `[CONFIRMAR]`
8. **Do you have gift cards?** Yes. Buy them online and use them in the shop or for online orders.
9. **Is there a fee for credit cards?** `[CONFIRMAR]` A 3% fee applies to credit card payments to help cover processing costs.
10. **Are you open in winter?** `[PENDIENTE: horario de invierno]`
11. **Do you take large group orders?** `[CONFIRMAR]` Yes. Call us at (608) 404-3880 or order ahead online.

### 4.11 Our Story — `/our-story/`
**Meta title:** Our Story | Bobalicious, Family-Owned on Broadway in Wisconsin Dells
**H1:** Not a Chain. Just Us, on Broadway.
- `[PENDIENTE: historia real, 150–250 palabras. Preguntas para el cliente: quiénes son, de dónde vienen, por qué boba, cuándo abrieron en Broadway, qué bebida crearon primero, qué les gusta que la gente pida.]`
- Frase de cierre (se puede usar ya): **Every drink is made to order, right here at 221 Broadway.**
- Foto de los dueños en el mostrador. Sin foto real, la página no se publica.

### 4.12 Contact — `/contact/`
**H1:** Say Hi
**Texto:** Questions, group orders or press? Send us a note and we'll get back to you. For orders, the fastest way is online.
Campos: Name · Email · Phone (optional) · Topic (Question / Group order / Press / Other) · Message. reCAPTCHA v3.
Correo que recibe: `[PENDIENTE: correo del negocio]`.

### 4.13 Thank You — `/thank-you/` (noindex)
**H1:** Thanks! We got your message.
**Texto:** We'll reply within one business day. While you wait, why not grab a drink? → Order Ahead

---

## 5. Textos de apoyo (todo redactado)

### 5.1 Chatbot — guion (React; corto, botones rápidos)
- **Saludo:** Hi! I'm the Bobalicious helper. What can I help you with?
- **Botones:** Order now · Hours & location · What should I try? · Donuts · Rewards & gift cards · Something else
- **Order now →** You can order ahead for pickup right here. [Order Ahead]
- **Hours & location →** We're at 221 Broadway, Wisconsin Dells. Today's hours: [HOURS]. [Get Directions]
- **What should I try? →** First time? Go fruity with Twilight Bloom Fruit Tea, creamy with Okinawa Brown Sugar Milk Tea, or bold with Ube Taro. Want something frozen? Try the Mangonada Slushie. [See the Menu]
- **Donuts →** Our mochi donuts are crispy outside and chewy inside. One is $4.50, or get a 3, 4, 6 or 8 pack. [Order Donuts]
- **Rewards & gift cards →** Earn toward free drinks with Bobalicious Rewards, or send a gift card. [Join Rewards] [Buy a Gift Card]
- **Something else →** Leave your name, email and question and we'll reply soon. (Mismo envío que el formulario de Contact.)
- **Reglas:** nunca promete tiempos de espera, alergias, ingredientes ni descuentos. Si preguntan por alergias: "Please ask our team at the counter before ordering. We can't guarantee any item is allergen-free."

### 5.2 Mensajes del formulario
- Éxito: Thanks! We got your message and will reply within one business day.
- Error: Something went wrong. Please try again, or call us at (608) 404-3880.
- Campo requerido: This field is required.
- Correo inválido: Please enter a valid email.

### 5.3 Correos de EmailJS
**Al negocio** — Asunto: `New website message: {{topic}} from {{name}}` · Cuerpo: Name, Email, Phone, Topic, Message, página de origen.
**Respuesta automática al cliente** — Asunto: `Thanks for reaching out to Bobalicious`
> Hi {{name}},
> Thanks for your message. We'll get back to you within one business day.
> Want a drink in the meantime? Order ahead for pickup: [link order]
> Bobalicious · 221 Broadway, Wisconsin Dells, WI · (608) 404-3880

### 5.4 Aviso de cookies
We use cookies to understand how people use our site and to improve it. You can accept all cookies or only the necessary ones. [Accept all] [Only necessary] [Settings]
> Nota para Carlos: los eventos de compra de Toast solo llegan si el cliente acepta cookies en Toast. Es normal que GA4 marque menos pedidos que Toast.

### 5.5 Página 404
**H1:** This page spilled. (con el oso mascota) · **Texto:** We couldn't find what you were looking for, but the menu is right here. · Botones: See the Menu · Order Now

### 5.6 Open Graph
- og:title = meta title de cada página · og:image = foto del combo (1200×630) con el logo.
- Texto para compartir del Home: "Boba made your way, right on Broadway in Wisconsin Dells."

### 5.7 Microcopy de botones
Order Ahead · Order Ahead for Pickup · Plan Your Visit · Start My Order · Add a Donut · Order Donuts · See the Menu · Get Directions · Join Rewards · Buy a Gift Card · Leave a Review · See all seasonal drinks

### 5.8 Privacy Policy (borrador; que lo revise quien lleve lo legal en 828)
Explicar: datos del formulario (nombre, correo, teléfono, mensaje) para responder; cookies de analítica (GA4) y marketing (Meta Pixel) con consentimiento; los pedidos, pagos, tarjetas de regalo y lealtad los procesa Toast, Inc. bajo su propia política (link a `https://pos.toasttab.com/privacy`); no vendemos datos; contacto `[correo]`; fecha de actualización.

### 5.9 Terms (borrador corto)
Uso del sitio; precios y disponibilidad sujetos a cambio y confirmados en Toast; los pedidos en línea se rigen por los términos de Toast (`https://pos.toasttab.com/terms-of-service/#diner-tos`); fotos de producto ilustrativas; ley de Wisconsin.

### 5.10 Artículos del Journal (`/journal/`)

#### Artículo 1 — `/journal/boba-in-wisconsin-dells-first-timers-guide/`
**Título:** Boba in Wisconsin Dells: A First-Timer's Guide
**Meta:** New to boba? Here's what to order at Bobalicious on Broadway, from fruit teas to brown sugar milk tea, and how to make it your way.
**Estructura:** What boba is (2 frases) → Fruit tea vs milk tea → 5 drinks to try first (Twilight Bloom, Lychee Rose Fruit Tea, Okinawa Brown Sugar, Ube Taro, Mangonada Slushie, con una línea cada uno y link de pedido) → How to customize (sweetness, ice, toppings; solo lo confirmado) → Add a donut → Where we are + Order Now. 700–900 palabras. Autor: los dueños (E-E-A-T).

#### Artículo 2 — `/journal/what-is-a-mochi-donut/`
**Título:** What Is a Mochi Donut? (And Why It's So Chewy)
**Meta:** Mochi donuts are made with rice flour for a crispy outside and a chewy inside. Here's what makes them different, and where to get one in Wisconsin Dells.
**Estructura:** Qué es → por qué es chewy (harina de arroz) → mochi donut vs donut normal → cómo se ven (forma de anillo de bolitas) → cuál pedir con qué boba (2–3 parejas) → packs y precios → Order Donuts. 600–800 palabras.

#### Artículo 3 — `/journal/sweet-stop-on-broadway-wisconsin-dells/`
**Título:** A Sweet Stop on Broadway: Planning Your Day in Downtown Wisconsin Dells
**Meta:** Walking Broadway in Wisconsin Dells? Here's how to fit in a boba and donut break, skip the line with pickup, and get the perfect photo.
**Estructura:** Broadway como paseo → mejor hora para pasar (`[CONFIRMAR horas tranquilas]`) → pedir por adelantado → el combo y la foto → tips para fotos (luz, fondo) → Visit Us. **No describir otros negocios con datos que no hayamos verificado**; si se mencionan atracciones, solo nombre y link oficial.

#### Artículo 4 — `/journal/is-boba-tea-caffeinated/`
**Título:** Is Boba Tea Caffeinated? A Simple Guide for Parents and Late-Night Sippers
**Meta:** Which boba drinks have caffeine and which don't? A quick guide to fruit teas, milk teas, matcha, coffee, smoothies and slushies at Bobalicious.
**Estructura:** respuesta en la primera frase (formato AEO) → tabla por categoría (con caffeine / caffeine-free, **solo lo confirmado por el cliente**) → picks para niños → Order Now. 500–700 palabras.

---

## 6. Tono y lo que se evita (de la voz de marca aprobada)

**Tono (manual):** cercano y amigable, como un amigo que te recomienda su lugar favorito; alegre y optimista; espontáneo; inspirador sin exagerar. Frases cortas y fáciles. **Se habla de la experiencia y la emoción, no de procesos ni tecnicismos.** Sabores concretos (peach, lychee rose, brown sugar) sí; jerga de barista no.

**Frases de marca aprobadas (se pueden usar tal cual):**
- Mantra: **Sweet Memories Together**
- Concepto: **Sweet Souvenirs** → en el sitio: "Take home the moment."
- **Sip, Smile, Repeat.** (titular del Home, viene del mockup web del manual)
- Make today a little sweeter. · Every trip deserves a sweet stop. · Good memories start here. · Share the sweetness.
- Taglines: The Sweetest Stop in Town · Worth the Stop · Make This Your Stop · Take Home the Moment · Celebrate the Little Things
- Descriptor del logo: **boba, sweets & lattes**
> No usar la tagline 10 del manual ("Premium work. No guesswork."): es de otro cliente y se coló en la presentación.

**Emojis:** sí, moderados (el manual lo permite): máximo uno por bloque, en etiquetas, datos rápidos, chatbot y un título como "Everyone's talking 💜". **Nunca en el H1, en meta titles ni en botones.**

**No:**
- "Best boba in Wisconsin" o "#1" (no se puede probar). "The sweetest stop" sí, porque es una frase de marca y no una cifra.
- "Authentic Taiwanese" o datos de origen de ingredientes que no estén confirmados.
- "Fresh fruit", "real fruit", "organic", "homemade" o "made from scratch" sin confirmar.
- Afirmaciones de salud o de alergias.
- Números del reporte (ventas, márgenes, turistas, empleados).
- Texto genérico de restaurante ("We are passionate about quality…").
- Tono infantil: el manual pide alegría "sin resultar excesiva o infantil".

---

## 7. Fotos (para Angel, Susana y José)

Estilo: color vivo, luz natural, fondo de Broadway o de la pared del local, manos sosteniendo la bebida (el turista se imagina en la foto). Mismo ángulo y luz en todo el menú.

| Uso | Foto | Formato |
|---|---|---|
| Hero Home | Bebida estrella en mano, Broadway desenfocado | 2400×1400 horizontal + 1080×1350 vertical para móvil |
| Combo | Boba + mochi donut juntos, en mano | 1600×1200 |
| Flavors of the Month | 4 bebidas de temporada, fondo liso crema | 1200×1500 cada una |
| Categorías (6) | Una por categoría | 1200×1200 |
| Menú | Cada bebida, mismo fondo y luz (fase 1: las 15 más vendidas) | 1000×1250 |
| Donuts | Vitrina llena + 1 foto por sabor | 1200×1200 |
| Proceso | Preparando boba, torchando el crème brûlée foam, echando popping boba (también video de 10–15 s) | Video vertical 1080×1920 |
| Local | Fachada de 221 Broadway, mostrador, letrero | 2000×1300 |
| Dueños | En el mostrador, sonriendo | 1600×2000 |
| OG | Combo con logo | 1200×630 |

Alt text: describe bebida + detalle + lugar. Ej.: "Okinawa brown sugar milk tea with tapioca boba at Bobalicious in Wisconsin Dells". Exportar en WebP/AVIF, máx. 200 KB.

---

## 8. Identidad visual (Propuesta de marca aprobada, may 2026)

### Concepto
**Sweet Souvenirs:** la marca es un recuerdo emocional del viaje (una foto, una historia, un momento feliz). Reto del manual: verse distinto a los códigos genéricos del bubble tea y de las cafeterías. Palabras clave: memories, discovery, sweetness, adventure, joy, togetherness, playfulness, souvenirs, celebration, destination.

### Logo
- **Logotipo principal** "boba / licious" apilado con el descriptor "boba, sweets & lattes". La primera "O" es un vaso de boba y la segunda "O" es una mochi donut.
- **Variantes:** horizontal "bobalicious" (header y footer), icono del vaso con popote (favicon, avatar), y la versión con el **oso mascota** (hero, 404, chatbot, Visit).
- **Isotipo:** la "b" convertida en vaso con popote y perlas, con destellos.
- Archivos: los tiene el equipo de diseño de 828 (la propuesta es nuestra). `[PENDIENTE: SVG del logo horizontal, apilado, icono y oso; versión en blanco para fondos oscuros]`. En el mockup se usaron recortes de la presentación (`assets/`), **no** son para el sitio.

### Paleta (hex tomados de la lámina "Paleta de color"; contraste revisado, WCAG)
| Nombre | Hex | Uso | Contraste |
|---|---|---|---|
| Boba Purple | `#423397` | Botón principal, títulos, header de secciones, top bar | Blanco sobre Boba 9.8:1 · Boba sobre Milk Foam 9.0:1 |
| Sakura Pink | `#F46AAD` | Botón secundario y acentos (sticker NEW, "repeat.") | **Texto Tapioca sobre Sakura 6.3:1**. Blanco sobre Sakura 2.8:1 ✗ → nunca texto blanco en rosa |
| Ube Cream | `#B26FBE` | Ilustración, íconos, fondos decorativos | Tapioca sobre Ube 5.0:1; blanco 3.5:1 solo ≥ 24 px bold |
| Lavender Milk | `#AE92D0` | Fondo de Rewards, bordes suaves, círculos | Tapioca sobre Lavender 6.6:1 |
| Milk Foam | `#FCF4F1` | Fondo general | — |
| Tapioca | `#191817` | Texto, marquee, footer | Sobre Milk Foam 16.3:1 |

### Tailwind v4
```css
@import "tailwindcss";
@theme {
  --color-boba: #423397;
  --color-boba-dark: #2A1F66;   /* sombra de botón */
  --color-sakura: #F46AAD;
  --color-sakura-dark: #C94A8A;
  --color-ube: #B26FBE;
  --color-lavender: #AE92D0;
  --color-foam: #FCF4F1;
  --color-tapioca: #191817;
  --font-display: "Riffic", "Fredoka", ui-rounded, sans-serif;
  --font-sans: "Axiforma", "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
  --radius-card: 2rem;
  --radius-pill: 9999px;
}
```

### Tipografía (manual)
- **RIFFIC** (bold, redonda) para titulares, botones y etiquetas.
- **Axiforma Book** para texto.
- `[PENDIENTE: licencias web]` Riffic y Axiforma necesitan licencia para usarse con `@font-face`. Si no hay licencia al lanzar, se usan **Fredoka** (para Riffic) y **Plus Jakarta Sans** (para Axiforma), que son las del mockup y son de Google Fonts. Autoalojarlas.

### Estilo de componentes (lo que hace que "no le falte nada")
- **Botones "gomita":** pastilla grande (mín. 52 px), con sombra sólida de 5 px en el tono oscuro (`box-shadow: 0 5px 0 var(--color-boba-dark)`); al presionar baja 3 px.
- **Estampado de apoyo:** círculos de la paleta, anillos de mochi donut y destellos (lámina "Estampado de apoyo"). Se usa en el hero y en el combo como SVG de fondo, nunca detrás de texto largo.
- **El oso mascota** aparece en: hero, bloque Sweet Souvenirs, 404, avatar del chatbot y página Visit. Nunca más de uno por pantalla.
- **Fotos tipo postal/polaroid** con borde blanco y ligera rotación (−7° a 6°): refuerza "souvenir".
- **Marquee** de frases de marca bajo el hero (idea tomada de Milk Bar).
- **Sticker circular** rotado para el sabor del mes.
- Tarjetas con radio 32 px y borde de 2 px lavanda claro.
- Movimiento: solo marquee, hover de tarjetas (sube 4 px) y botones que se "hunden". Todo se apaga con `prefers-reduced-motion`.

### Aplicaciones del manual que el sitio debe reflejar
Mural con oso de neón (fondo para fotos de producto del local), menú tipo pizarra morada, letrero A-frame "BOBA · SWEETS · LATTES", espectacular "Sip, Smile, Repeat · 1 mile ahead", playeras y mandil morados. Usar fotos reales de estas piezas cuando existan.

### Nota para el equipo de diseño
En la lámina "Estampado de apoyo" el texto habla de "la geometría estructural del truss" y de "Omega"; es de otro cliente. Corregir la presentación antes de volver a mandarla.

### Marcas de referencia (búsqueda del 9 dic 2026)
| Marca | Qué tomamos | Dónde está en el sitio |
|---|---|---|
| **Porto's Bakery** (portosbakery.com) | Pedir es lo primero (modal con caminos: pickup, regalo); producto como héroe | Modal de pedido, botón fijo, tarjetas "New this month" |
| **Mochinut** (mochinut.com) | Foto de la bebida y la mochi donut en la misma mano; "Order from nearby" | Hero y bloque del combo |
| **Voodoo Doughnut** (voodoodoughnut.com) | Ser destino turístico: empaque como firma, club de fans, "almost 24 hours" | Sweet Souvenirs, Rewards como "club", foto en el local |
| **Milk Bar** (milkbarstore.com) | Cinta con frases que corre, tono juguetón, regalo fácil | Marquee y bloque de Gift Cards |

---

## 9. GA4, conversiones y Toast (Carlos configura; Dani solo pega IDs)

**Cómo se mide aquí (distinto a otros sitios de 828):** la compra ocurre en Toast, no en WordPress. Entonces:
1. **En WordPress (Dani):** GA4 por GTM (ID de Carlos). Evento `order_click` en cada botón que va a Toast, con parámetros `button_location` (home_hero, home_door_order, home_combo, menu_item, sticky_mobile, etc.) e `item_name` cuando aplique. Eventos `directions_click`, `phone_click`, `rewards_click`, `giftcard_click`, `form_submit`.
2. **En Toast (Carlos, con acceso del cliente):** Toast Web › Takeout & delivery › Branding & customization › Digital Storefront Settings › Integrations. Pegar **el mismo ID de GA4** (empieza con `G-`) o el contenedor de GTM (`GTM-`), **no los dos**. Toast manda solo `add_to_cart`, `begin_checkout` y `purchase`. El Meta Pixel va directo en ese mismo lugar (por GTM solo manda page views). Fuente: soporte de Toast, "Get Help With Online Ordering Google Analytics Tracking".
3. **Eventos clave (key events) en GA4, uno por objetivo:**
   - **Pedido:** `purchase` (de Toast) es el principal; `order_click` (del sitio) es el secundario.
   - **Visita:** `directions_click` (botón Get Directions, barra fija y link de dirección) y `phone_click`. En GBP, Carlos revisa también "solicitudes de indicaciones" en el informe de rendimiento.
   - Si Toast no está conectado, el reporte dice "no medido", no cero.
4. Carlos revisa si hace falta configurar cross-domain (bobaliciouswisconsindells.com ↔ toasttab.com) para no perder la fuente del tráfico; las UTM de los botones ayudan aunque se pierda la sesión.
5. GBP: el link "Order" del perfil de Google apunta a Toast con UTM `utm_source=google&utm_medium=gbp`.

---

## 10. Schema (JSON-LD) — Home y Plan Your Visit

```json
{
  "@context": "https://schema.org",
  "@type": "CafeOrCoffeeShop",
  "name": "Bobalicious",
  "legalName": "DELLSIOSO LLC",
  "url": "https://bobaliciouswisconsindells.com/",
  "telephone": "+1-608-404-3880",
  "image": "[URL foto de fachada]",
  "logo": "[URL logo]",
  "servesCuisine": ["Bubble Tea", "Coffee", "Mochi Donuts", "Smoothies"],
  "priceRange": "$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "221 Broadway",
    "addressLocality": "Wisconsin Dells",
    "addressRegion": "WI",
    "postalCode": "53965",
    "addressCountry": "US"
  },
  "geo": { "@type": "GeoCoordinates", "latitude": "[PENDIENTE]", "longitude": "[PENDIENTE]" },
  "openingHoursSpecification": "[PENDIENTE: horario real]",
  "hasMenu": "https://bobaliciouswisconsindells.com/menu/",
  "acceptsReservations": "False",
  "potentialAction": {
    "@type": "OrderAction",
    "target": "https://www.toasttab.com/local/order/bobalicious-221-broadway",
    "deliveryMethod": ["http://purl.org/goodrelations/v1#DeliveryModePickUp"]
  },
  "sameAs": ["https://www.facebook.com/profile.php?id=61572224491038", "[Instagram]", "[TikTok]"]
}
```
- `/menu/`: schema `Menu` con `MenuSection` y `MenuItem` (nombre, descripción, `offers.price`, `priceCurrency: USD`) generado desde `menu.json`.
- `/faq/` y bloques FAQ: `FAQPage`.
- **Sin `aggregateRating`** hasta que se conecte a reseñas reales que se muestren en la página.

---

## 11. SEO

### 11.1 On-page (Dani)
Un H1 por página (los de arriba). Meta title ≤ 60 caracteres, description ≤ 155. URLs como en la sección 3. Links internos: cada página de categoría enlaza al menú, a Mochi Donuts (combo) y a Visit Us.

### 11.2 Técnico (Dani)
- Sitio ligero: LCP < 2.5 s en móvil. El hero es una imagen optimizada (no video autoplay en móvil).
- `sitemap.xml`, `robots.txt`, canonical, `noindex` en Thank You.
- Redirecciones 301 de la sección 3 **el mismo día** que se cambia el DNS.
- Probar todos los links de Toast en móvil (iPhone y Android) antes de lanzar.
- Checklist de lanzamiento de Dani + skill `pre-launch-site-audit`.

### 11.3 Local (828; el reporte lo pone como prioridad #1 del año 1)
- **Google Business Profile:** categoría principal "Bubble tea store"; secundarias "Coffee shop", "Donut shop", "Dessert shop" . Horario por temporada idéntico al sitio y a Toast. Menú enlazado a `/menu/`. Link de pedido a Toast con UTM. 20+ fotos con la bebida más colorida como portada; 2 fotos nuevas por semana en temporada alta.
- **Reseñas:** QR en cada vaso y caja de donas; responder todas en menos de 24 h. Meta del reporte: 50+ reseñas antes de julio.
- **Directorios:** Apple Business Connect, Yelp, TripAdvisor, Bing Places, Wisconsin Dells Visitor & Convention Bureau (wisdells.com), Travel Wisconsin. Mismo nombre, dirección y teléfono en todos.

### 11.4 Contenido y E-E-A-T
Our Story con dueños reales y foto. Artículos firmados por los dueños. Fotos propias (nada de IA ni stock).

### 11.5 AEO / GEO (respuestas de IA)
- Primera frase de cada página contesta la búsqueda ("Bobalicious serves boba tea and mochi donuts at 221 Broadway in Wisconsin Dells.").
- FAQ con respuestas de 1–2 frases.
- Mismo NAP en todos lados; schema completo; menú en HTML (no PDF ni imagen) para que las IA lo lean.

### 11.6 Imágenes y video
Nombres de archivo descriptivos (`ube-taro-milk-tea-wisconsin-dells.webp`), alt text de la sección 7, videos cortos de proceso en Reels/TikTok y uno embebido en `/boba-tea/`.

### 11.7 Enlaces (828)
Pedir link en wisdells.com, Travel Wisconsin, blogs de viajes de Chicago/Milwaukee/Minneapolis y en la cámara de comercio local.

### 11.8 Español (fase 2)
Si se confirma que atienden en español: página `/es/` con menú y Plan Your Visit, y "Se habla español" en GBP.

---

## 12. Números que el sitio puede usar (y nada más)

| Número | Dónde | Fuente |
|---|---|---|
| 221 Broadway, Wisconsin Dells, WI 53965 | Global | Sitio actual y Toast |
| (608) 404-3880 | Global | Sitio actual y Toast |
| Precios del menú (sección 4.2) | Menu, tarjetas, chatbot | Toast, 9 dic 2026 (se actualizan en `menu.json`) |
| Packs de donas: 1, 3, 4, 6, 8 | Mochi Donuts, Home, chatbot | Toast, 9 dic 2026 |
| 24 oz (iced coffee) · 16 oz (hot coffee) | Menu, Coffee | Toast |
| 3% recargo con tarjeta de crédito | FAQ, pie del menú | Toast (`[CONFIRMAR]`) |
| Horario | Global | `[PENDIENTE]` |

**Prohibido:** cualquier número del reporte de Manuel (ventas, ticket, márgenes, turistas, temporada, empleados, IBISWorld), calificaciones o número de reseñas escritos a mano, "años en el negocio", "X bebidas vendidas".
