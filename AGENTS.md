# Gemini book-photo scans — owner, 5 November 2026

- Only `school/scan_lib.php` book-photo modes `chapters`, `lplan`, `notes` may use Gemini.
  `page`, Studio copy checking, toolkit, learning and child-data AI stay OpenAI-only.
- Provider order is OpenAI key first, otherwise Gemini key, otherwise phone Tesseract.
  An OpenAI failure does not forward photos to Gemini. Gemini errors return `noAi`;
  HTTP 429 shows "AI ki aaj ki free seema khatam — phone padh raha hai".
- The owner manually adds these constants to the private hosting `config.php`.
  Replace the placeholder locally. Never commit a real key or edit that file automatically.

  ```php
  define('GEMINI_API_KEY', 'PASTE_YOUR_PRIVATE_KEY_HERE');
  define('GEMINI_MODEL', 'gemini-2.5-flash');
  ```

- Model is optional and defaults to `gemini-2.5-flash`. An existing
  `SCHOOL_AI_API_KEY` takes precedence. Free-tier availability and quota are controlled
  by Google. Use book/teaching-material photos only, because free-tier data may be
  reviewed by Google. No student notebooks, names, marks or private child records.
- `GEMINI_TEST_URL` is an environment override for the synthetic CI server only.
  Never configure it on hosting. `.github/jaanch/gemini-scan.php` tests the provider
  without private config or a database and also runs from `teacher-flow.php`.

# Customer app trial (APK) — owner request, 1 November 2026 (v0.2, latest wins)

- `app-trial/web/index.html` is a clickable prototype of the customer app (one
  file + `ill.js` drawings + Poppins fonts, no build). Owner: "design it the
  same way as the screen recording" of the reference app he shared.
- Service tabs, in THIS order and colour (owner): Food Delivery (orange),
  Nearby Shops (purple), Bike Taxi (lemon yellow), Parcel Delivery (blue).
  Folder-style tabs; the chosen folder slides, the header colour cross-fades,
  the page below stays white with a faint tint of the tab colour. The earlier
  "one colour for all tabs" rule is withdrawn.
- Screens: login (brand band + white sheet), OTP, "Where should we deliver?",
  map pin, address form with "Help the rider" chips, food (categories,
  restaurants, top orders), restaurant, nearby shops (Chat with Shopkeeper /
  Book Delivery → "Have you checked with the shop…?" → book delivery), shop
  page, bike taxi booking, parcel booking, cart with "To pay", payment
  method, live tracking, order history, profile. English and Hindi.
- Pictures are drawings in `ill.js` (`MKILL`, `MKSCENE`) — no web photos.
- SAMPLE restaurants, shops and prices; every screen says "Trial". Not
  connected to `mk_orders`. Money rule still holds: goods are paid to the
  shop/restaurant; Maakit takes only the delivery fee.
- `app-trial/android/` wraps it in a WebView (JS bridge `Android.setBar` colours
  the status bar per tab). `.github/workflows/app-trial.yml` builds a debug APK
  on every push to `app-trial/**` and replaces the `app-trial` release:
  https://github.com/ankit854281/maakit/releases/download/app-trial/maakit-trial.apk
- `app-trial/.htaccess` keeps the folder off maakit.in.

# Home page = group landing page — owner decision, 1 November 2026

Ankit: maakit.in's home page is now the Maakit group landing page (index.php) for customers,
advertising and investors. Customers will order in the Maakit app; until it is on Google Play,
the page sends them to phone / WhatsApp. The website no longer offers goods ordering from the home
page (order.php, bazaar.php etc. still exist by URL). The previous catalogue home is kept unchanged
as purana-ghar.php (noindex); restoring it = renaming it back to index.php. CI checks for the old
home (panne, hub-flow, coverage-flow, category-flow) now open /purana-ghar.php.
Look v2 (owner, same day, after comparing with furtilo.com): Rani magenta #D6246E, saffron #FFB020,
dark plum #1C0D1F hero/footer, cream #FFF6EF page, pastel service cards with Maakit's own inline-SVG
illustrations (mk_art(), gently animated), scroll-reveal, typed rotating hero word, big rounded corners
(cards 28px, investor box 40px, footer 44px top), floating WhatsApp button. Fonts self-hosted: Lexend
(assets/fonts/lexend-latin-*.woff2) + Kalam + Noto Sans Devanagari. Hero/intro use a soft radial glow at
the owner's request; the site-wide "no gradients" rule is unchanged elsewhere. Colours are variables
inside index.php only; the rest of the site keeps inc/theme.php.
Intro (latest, owner 1 Nov): drifting colour shades + frosted-glass card only (no mandala, no route
lines, no progress bar, no language labels); the name flashes through 11 scripts (260 ms each), then
the logo + "Maakit" drawn in Kalam; ~4.5 s total. Plays on EVERY visit/reload (owner), except the reload
caused by the page's own EN/हिंदी switch; Skip/Esc; skipped under prefers-reduced-motion.
Logo (owner, 1 Nov, placeholder until a final design): magenta shopping bag with a white "M" and a saffron
dot — mk_mark()/mk_logo() in index.php, files assets/logo/maakit-mark.svg and maakit-logo.svg.
Keep it truthful: no traction numbers, no merchant price, no
Bhojpuri claim until real. Displaced from the old home: search box (search_log), banners,
festival art, live salon queue, books and reviews — all still on purana-ghar.php.

# Typography rules — owner-approved review, 30 October 2026

Fonts are SELF-HOSTED (smartsarathi/assets/fonts/, fonts.css, sr_fonts() in inc/ui.php): Noto Sans
Devanagari (Hindi + ₹, unicode-range) and Plus Jakarta Sans (digits/English), OFL-1.1. Never add
Google Fonts links again. One stack: var(--f) = 'Noto Sans Devanagari','Plus Jakarta Sans','Mukta',
'Hind',sans-serif; button/input/select/textarea inherit it; no system-ui. Readable text >= 14px;
weight 800 only for >= 18px headlines/amounts (smaller → 700); no letter-spacing on Hindi.
Use inline SVG instead of ● ■ ★ ♥ glyphs. Intro scenes carry data-ms (2.0/2.5/3.5/2.5 s).

# Separate apps, benefit-first welcome, guides — owner, 30 October 2026

Update: ghar.php welcome is now a 10-second ad-style intro (4 auto-playing scenes, story bars,
tap to advance, Skip): Welcome to Smart Sarathi / सारथी = आपका अपना सारथी → गाड़ी आप चुनिए →
सामान सारथी ले आएगा (all services) → trust points. Auto-closes into the app. First visit only;
?intro=1 replays. Vehicle art is inline SVG <symbol>s (no photos of people).

Owner: customer app must NOT push people to become captains (filtering problem). ghar.php welcome
is 3 customer-benefit slides only (fare first, OTP safety, all services) — no partner button; the
home "जुड़िए" banner is replaced by "पहली बार? ऐसे बुक कीजिए". Partner promotion lives only in the
Sarathi Partner app (sarathi.php: "आपको क्या फ़ायदा" + "कैसे शुरू करें — 3 कदम"; no customer link).
inc/tour.php sr_guide(): one shared step guide (voice per step, shown once per guide via
localStorage, reopen with [data-guide-open] or ?guide=1). cust-book auto-shows after customer login;
partner-work auto-shows on kaam.php. Keep claims truthful (no commission/bonus promises).

# Separate login screens — owner correction, 29 October 2026

Root is a welcome/role chooser only. customer-login.php and partner-login.php are distinct
screens with only their own login/register forms, headings and manifest; no mixed customer
navigation on the partner login. Legacy ?intent links redirect to these entry pages.
Both reuse verification/password code. OTP submissions carry their page intent to avoid
another open tab changing the login destination. Keep driver approval and routing checks.

# Driver routing, passwords and communication — owner request, 29 October 2026

Driver profiles now override customer intent/session mode; approved partners go to kaam.php,
pending/rejected/suspended profiles stay on apply.php. Do not let customer links downgrade drivers.
Password login supplements Firebase OTP: initial/recovery verification still uses OTP. Settings
sets an 8–72 character password. Persistent login is a revocable 30-day HttpOnly device cookie,
never localStorage authentication. Password change bumps session_version and revokes devices.
Settings is the fifth driver tab, with owned vehicles (model/RC), language and password.
Active jobs/offers block vehicle switching. Trip chat is accepted-trip-only, participant scoped,
polls every 4s when open. Smart Help is a bilingual local topic guide with browser speech.
See docs/sarathi-access-and-chat.md and tests/sarathi-access.php. This supersedes older OTP-only
and freely switching driver-to-customer instructions below; preserve approval checks and private files.

# Place search — owner: "log jagah nahi dhoondh paayenge", 29 October 2026

Search goes through the server (book-api.php a=places / a=place, inc/places.php), never directly
from the browser: 1) sr_places — Bhadohi places the office adds at admin/places.php (stand there,
tap "मेरी अभी की जगह", or paste a Google Maps link) plus public places customers picked from Google
(auto-learned, src=google; NEVER learn raw customer pins/home addresses); 2) Google Places
Autocomplete (New) if SR_GOOGLE_PLACES_KEY is in config.php (India: 70,000 free/month, session
tokens, Essentials field mask only); 3) else Photon → Nominatim. Everything cached in sr_geo_cache.
The list always ends with "📌 keep this name and set the pin on the map", so nobody gets stuck.

# Step 2: offer / accept — 29 October 2026

job_auto_give() no longer assigns. It OFFERS the job (jobs.offer_rider, offer_until = now + 20 s)
to the best rider: approved, online, right vehicle, inside their area, nearest, with NO active job
and no other open offer, and not in sr_job_skips for this job. kaam.php polls every 4 s
(do=offer) and shows a full-screen card (ring, vibrate, Hindi voice, timer, Accept / Skip).
job_offer_accept() assigns; job_offer_reject() records a skip and offers to the next rider.
No cron: sr_offers_sweep() runs on rider polls, customer status polls and the admin page — expired
offers move on, free jobs get offered. If every rider skips, the job waits in admin (job_give
clears any offer). Customer booking-failure link is now "call the office" (owner: no WhatsApp desk).

# Step-1 fixes after external review — 29 October 2026

- Login keeps sr_intent (partner app → new partner reaches apply.php, not ghar.php).
- jobs.assign_mode ('auto'|'office'): scheduled / Saath Safar / Hospital Saathi / Door se Seva are
  'office'; job_auto_give() and duty_on() never hand them out. Customer sees "finding" vs "office".
- Saath Safar fare = per-seat (minimum per seat) × seats, same as the app shows.
- Parcels only for bike/ev/cycle/auto/e-rickshaw/car (sr_vehicle_does_delivery); care does no rides.
- IST everywhere: date_default_timezone_set + MySQL session time_zone '+05:30' (inc/fn.php).
- Session 12 h; stored in SR_IDENTITY_PRIVATE_DIR/sessions when configured.
- Stale-page POST on kaam.php / admin shows a message instead of a silent reload.
- niyam.php + privacy.php now say truthfully that Aadhaar/PAN PHOTOS are stored privately
  (SR_TERMS_VER bumped → partners accept again). Approval matches riders by last 10 digits.
Next (owner-approved order): 2) offer/accept with 20 s timer, 3) FCM push, 4) rating/cancel/cash.

# Prototype features adopted — owner request, 29 October 2026 (v3.2)

Owner shared an AI-made HTML prototype ("Smart Sarathi Bhadohi 2.0") and said "jo best lage add karlo".
Adopted: customer booking map has an Uber-style centre pin (#cpin, customer.js pinShow/pinHide —
only a USER drag sets a place, never fitBounds/setView), a pickup⇄drop swap button, "पहचान" chips that
append to the note the rider already sees, and a WhatsApp link (office number) shown ONLY when the
booking call fails. Rider job card has "सुनिए" (speechSynthesis, data-say) and a new job is spoken
after the bell. niyam.php can be listened to (per rule / all). OTP boxes auto-submit at 6 digits.
NOT adopted, on purpose: the prototype's landmark list (coordinates were invented), earnings
calculator (made-up per-trip figures), "30% return discount" (invented offer), "trusted Sarathi"
(fake person), offline OSM tile caching (OSM policy), demo OTP fill, insurance-expiry reminder
(office does not check documents). Do not add these without real data and the owner's say.

# Partner vehicle, area and rules — owner request, 29 October 2026

Joining wizard: vehicle (bike, auto, e-rickshaw, car/Bolero, loader, BUS, care) → vehicle company/
model + number (required, not for care) → name → work area (town from sr_work_areas(), with real
coordinates) + how far (5/10/20/50 km) → Aadhaar → PAN + "I agree" to niyam.php (SR_TERMS_VER).
job_auto_give() now only gives an order to a rider whose area covers the pickup (fresh GPS ≤10 min,
else the town centre) and prefers the nearest; riders with no area chosen come last.
Approval copies model → riders.vehicle, number → rc_number, area/km → riders.work_area/work_km.
Changing SR_TERMS_VER makes every partner accept the rules again.

# Partner documents — owner request, 29 October 2026

Joining is a ONE-QUESTION-PER-SCREEN wizard (sr_wizard_steps): vehicle → name → Aadhaar →
PAN → "भेज दीजिए". No WhatsApp fallback (owner: nobody to handle it). Optional documents
(selfie, licence, RC) appear only after the wizard, as "ज़रूरी नहीं".

apply.php (inc/identity-apply.php) is a Rapido-Captain style flow: 1) choose vehicle + name,
2) documents one by one — selfie, Aadhaar (front+back, ONLY last 4 digits stored, masked Aadhaar
recommended), PAN (number + photo), driving licence (number + front, back optional), RC + vehicle
number — each with a 🔊 Hindi voice hint, 3) office approval. OWNER RULE: only Aadhaar and PAN
are REQUIRED; selfie, licence and RC are optional (office does not check them — vehicles may be
rented). Care Saathi is not offered licence/RC. Columns are added by sr_docs_upgrade() (call it OUTSIDE transactions). Adding a
document never changes approval status. Photos are shrunk on the phone before upload.
admin/profiles.php shows every document. Never store a full Aadhaar number.

# Two apps — owner decision, 29 October 2026

Customers and partners now have SEPARATE installable apps (like Rapido / Rapido Captain):
- Smart Sarathi (customer): ghar.php, manifest.json, mint icon, scope "/".
- Sarathi Partner: sarathi.php entry, partner.json, yellow icon (assets/partner-*.png),
  scope "/smartsarathi/", start_url sarathi.php?src=app → logged-in partner goes straight to
  kaam.php / apply.php. sr_app_kind() in inc/ui.php picks which manifest a page links.
Same OTP login. The app a person logs in from decides the role (intent=customer|partner →
sr_home_path sets it). No intent and no role → partner if they have a rider profile or were
pre-added by admin, else customer; role.php is no longer the default step.
Customer app links to partners go to sarathi.php, never straight to login.

# App v3 (Rapido-style onboarding) — owner decision, 29 October 2026

ghar.php first run: language screen (cookie sr_lang, see sr_lang_chosen() in
inc/lang.php) → welcome screen ("सारथी बनिए" → /?intent=partner, or "ग्राहक?").
intent is kept in $_SESSION['sr_intent'] and used by sr_home_path() when no role
is set. Home shows the current place (mini map, only after location permission),
a "बोलें" mic (Web Speech hi-IN) and recent/favourite places (localStorage
sr_recent: {addr, geo, fav}). Partner apply page shows a documents checklist with
🔊 Hindi voice guide (speechSynthesis). Login remembers the last verified number
(localStorage sr_last_phone) and offers one-tap "इसी नंबर से जारी रखें" — it still
sends a fresh OTP; never skip OTP.

# App v2 — owner master prompt, 29 October 2026

Customer app = smartsarathi/ghar.php (single page: home, map bottom-sheet booking,
tracking, my bookings) + assets/customer.js/css. Bookings go through book-api.php →
inc/booking.php → job_create() on the Sarathi DB (client "सीधे ग्राहक (वेबसाइट)").
Fare and km are computed on the server only; fares can be tuned in settings
(fare_<service>_base/_km/_min). Instant services auto-assign; scheduled bookings,
Saath Safar, Hospital Saathi and Door se Seva stay 'new' for office assignment
(no_auto). After OTP: role.php (Customer / Partner), stored in sr_accounts.role,
routed by sr_home_path(); switch in Account. Partner types include loader and care.
UPI QR on rider job when SR_UPI_ID is defined. tests/sarathi-booking.php runs in CI.

# One-app experience — owner instruction, 29 October 2026

Owner wants ONE professional app, not a website with many links. Maakit booking
pages (ride.php, trip.php, sewa.php, bazaar.php, track.php…) render in "Sarathi app
mode" when cookie sr_app=1 (set by smartsarathi/ghar.php, or ?app=1; ?app=0 clears):
inc/sr-app-head.php replaces the Maakit header/ticker, inc/sr-app-foot.php replaces
footer/tabbar with the app bottom nav. Manifest scope is "/" so these pages stay
inside the installed app. Login is number + OTP only (no consent checkbox; a line
of text links privacy). Keep every new customer screen in the navy/mint app style.

# Launch tracking — owner instruction, 29 October 2026

For launch, the old hosting GPS sharing (kaam.php do=location, 20 s minimum gap)
and the 60 s idle refresh are re-enabled in Firebase mode. Move tracking to
Firebase Realtime Database (module 4) before rider count grows past ~30 online.

# Customer home on Smart Sarathi — owner decision, 29 October 2026

Customer app lives on Smart Sarathi: smartsarathi/ghar.php is the 8-tile home
(बाइक · ऑटो · ई-रिक्शा first row; सामान · पार्सल · गाड़ी बुकिंग · माल गाड़ी · साथ सफ़र).
No login needed to browse; login after OTP lands on ghar.php. Tiles reuse the
working Maakit booking backend (ride.php?v=..., ride.php?t=parcel, sewa.php?s=gaadi|maal|saath,
bazaar.php) via sr_maakit_url — do not duplicate booking logic in Sarathi.
Saath Safar is currently a request form (sewa 'saath'); office matches manually.

# Simple rider entry — owner instruction, 29 October 2026

"Smart work, not hard work." Customers: plain mobile OTP login. Service people:
entry first, profile later. If the admin adds a mobile in the Sarathi admin panel
(riders list), that person's OTP login auto-links and is approved immediately
(sr_identity_autolink). Self-applicants give only name + vehicle type (vehicle
number optional); photo and licence are OPTIONAL and can be added later from the
account page; admin may approve without them. Do not re-add mandatory documents
without asking the owner.

# Go-live decision — owner instruction, 28 October 2026 (afternoon)

Ankit asked to skip the staging subdomain and take Smart Sarathi modules 1+2
live directly on smartsarathi.in. module-1-2 is merged into main. Firebase
project: smartsarathi-8fd8f. App Check and the beforeSmsSent Cloud Function are
OPTIONAL extras, not required for login; SMS region policy is India-only. The
module still stays OFF until the private flag SR_FIREBASE_ENABLED=true is added
to hosting config after the SQL migration. This supersedes the branch-only and
staging-first restriction below. Module 3 still waits for owner confirmation.

# SMS protection follow-up — 28 October 2026

Module 1+2 now requires SR_FIREBASE_APP_CHECK_SITE_KEY in test config. See
`docs/smartsarathi-sms-protection.md`. The Firebase beforeSmsSent hook uses private
Firestore transactions: phone 5/hour, IP 20/hour, staging project 20/24h. Browser
5/hour is best effort, NOT a physical-device guarantee. Never claim a GitHub push
enables App Check enforcement or registers cloud triggers. Both old broad CI
failures were verified in baseline main logs; do not claim the full suite passed.

# Branch and testing restriction — latest owner instruction, 28 October 2026

For Smart Sarathi modules 1+2, push ONLY to branch `module-1-2`. Do not push or
merge into `main`, deploy live, or migrate either live database. The owner must
first confirm staging tests pass and approve merging. Do not start module 3
until explicitly requested. This overrides all older direct-to-main permissions
below. See docs/smartsarathi-staging-test.md for backup-first isolated testing.

# Smart Sarathi owner update — 28 October 2026

The owner now requests a customer + rider app at smartsarathi.in, one mobile/Firebase
Phone Auth login and Customer/Rider modes. This supersedes the riders-only and
no-paid-service rules for Smart Sarathi. Implement in owner-confirmed modules:
1+2 identity/OTP, then 3 Maps, 4 Firebase realtime, 5 Razorpay, 6 shared trips.
Do not implement the next module until owner confirmation. Module 1+2 is enabled
only by private SR_FIREBASE_ENABLED=true after SQL/config preparation; it disables
legacy rider codes/admin-key login, hosting GPS posts and automatic rider refresh.
Existing Maakit customer flows are separate and unchanged. New profiles must be
reviewed; legacy rider IDs/history attach only during explicit admin approval.
See docs/smartsarathi-module-1-2.md. Never claim a push activates cloud services.

# Owner architecture update — 8 October 2026

The latest owner instruction supersedes the earlier Node.js/PostgreSQL exception: PHP 8.2+ with PDO and MySQL 8.0.16+/MariaDB 10.6+ is the active backend. No Node runtime or build step is required. Historical node-api/ and docs/postgresql/ files are inactive references only; do not deploy or extend them. Direct commits to main without PRs remain explicitly authorized by Ankit. Preserve private config.php, uploads/ and existing live data. New UUID API tables use the additive mk_ namespace. The PHP API is opt-in until its identity/catalog migration and keys are configured; do not claim that a code push automatically switches legacy checkout.

# Maakit — rules for anyone working on this code

**Read this file completely before changing anything.**

Both ChatGPT/Codex and Claude work on this repository. This file is the
single source of truth for both. If something here conflicts with what you
were told in a chat, **ask the owner before acting** — do not guess.

The owner is **Ankit**, Bhadohi district, Uttar Pradesh. He is not a software
engineer. Explain things to him in Hinglish, in simple words, one step at a
time. Never assume he knows a technical term.

---

## 1. What Maakit is

Owner update, 7 October 2026: Maakit targets **all of India**, including cities,
towns and villages. Delivery and bookings are enabled only in verified active
service areas; national ambition must never be shown as universal live coverage.
The original Kapsethi, Chauri and Kachhwa operation remains supported. Site: **maakit.in**. Phone **+91 84293 93903**.
Tagline: *"Anything you need. Maa hai na."*

The customer asks for **anything, from any shop** — by phone, WhatsApp, or on
the website. Maakit buys it from the shop and delivers it.

**This is the core of the business model, and nothing may break it:**

> Maakit does not sell goods and keeps no stock. The price of the goods
> belongs to the shop. Maakit charges only a delivery fee.

Phase 1 (now): pick-up and drop only. Phase 2 (later): own stock for
fast-moving items.

Alongside delivery the site also does: bookings (vehicle, goods vehicle,
lawn/marriage hall, tent & sound, halwai, pandit ji, mistri, photographer),
a directory of local shops and tradespeople, second-hand books, live order
tracking, salon seat booking with a live queue, and a **shop panel** where
shopkeepers run their own items, prices, orders and daily accounts.

---

## 2. The money rule — NEVER break this

Maakit **does not hold the customer's money**. There are exactly two ways a
customer pays for goods:

1. **Cash** on delivery
2. **UPI straight to the shop's own UPI ID** — the customer sees the
   **shop's** QR, never Maakit's

Maakit's own earning is the **delivery fee**, plus optionally a small
commission from the shop, which appears as a **separate visible line** in the
shopkeeper's own ledger — never hidden.

**Why:** in India, a platform that collects customer money and then pays it
out to sellers is doing payment-aggregator work, which needs an RBI licence
or an escrow/nodal account. By never touching the money we avoid that
entirely. **Do not propose or build anything that routes customer money
through Maakit.**

### The terms page is the written form of this rule

`niyam.php` (linked in the footer, and from the shop and rider join forms)
states the money rule in plain Hindi for all three audiences. Sections:
`?k=graahak` · `?k=dukan` · `?k=sarathi` · `?k=sab`.

**If the way the business works ever changes, change `niyam.php` first and
the code second — never the other way round.** Terms that do not match
practice are worse than no terms: on the day of a dispute, they are read back
against Ankit. `.github/jaanch/panne.php` asserts the money-rule sentences
are present in each section; if you remove one, the जाँच goes red.

### Two things still need a real lawyer — tell Ankit, do not quietly "fix" them

No lawyer has read `niyam.php`. It describes Ankit's actual practice honestly,
which is the right starting point, but two areas carry real legal weight:

1. **Is a sarathi a worker or a partner?** The page says he sets his own
   hours, has no fixed shift and may work elsewhere — all true today. But in
   India this is decided by *how the relationship actually works*, not by what
   a document calls it. Fixed shifts, exclusivity or penalties would make it
   look like employment (PF/ESI, minimum wage, and the gig-worker provisions
   of the Social Security Code). **Do not add features that impose shifts,
   exclusivity or fines on riders without telling Ankit this is the trade-off.**
2. **Grievance officer.** India's e-commerce rules expect a named grievance
   officer with contact details and a response timeline. Right now the page
   gives only Ankit's phone. A name and a stated timeline should be added.

Also still missing by choice, and written as missing rather than hidden:
**no accident insurance for riders.** It is stated plainly on the rider page.
If Maakit ever provides cover, say so there.

---

## 3. Who uses this, and the one rule about them

| Who | What they are like |
|---|---|
| Customer | Village people, all ages. Cheap Android phone, slow 4G, often one shared family phone. |
| Shopkeeper | Kirana, medical, sweet shop, mobile shop. Logs in with **mobile + a code**, never a password. |
| Delivery boy | Staff, on a bike. |
| BPO staff | Staff, take phone and WhatsApp orders. |
| Designer | Can only change offers, photos and items. |
| Admin | Ankit. |

### NEVER design as if village people are uneducated.

Bhadohi has students, teachers, shopkeepers and young people. They use
WhatsApp, YouTube and UPI every day. They are not slow — **their internet is
slow.**

So the yardstick for every decision is **not** "is this simple enough for a
villager?" It is:

> **Is this fast, and does it look trustworthy?**

Which means:

- **No cartoon icons, no toy-like illustrations, no childish graphics.**
  Clean single-colour line icons for categories. Real photographs for goods.
- **Category names follow the convention real Indian apps use**: two or three
  things joined with `&` (`Atta, Rice & Dal`), and for tradespeople **list the
  trades, don't name the function** (`Electrician, Plumber & Carpenter`, never
  "Repairs"). Category tile names are in **Roman script** (`Kirana`,
  `Masala`) with a small Hindi line underneath — this is what real Indian
  apps do.
- **Interface language is Hindi (Devanagari) with an English toggle.** Hindi
  is the default. Use `t('English text', 'हिन्दी')` for every visible string.
- **Mobile first**, 360–400px wide, on slow 4G. Page weight matters more than
  animation.

---

## 4. Hard rules — do not break these

1. **Never use photographs taken from Google or any website.** Only photos
   Maakit has taken itself.
2. **Never fabricate content** — no invented offers, no fake reviews, no fake
   "3 people are viewing this", no fake urgency. If there is no offer today,
   show no offer.
3. **Never write a claim that will become false.** Example: do not write "no
   commission" — commission is 0 today but is a per-shop setting. Write what
   stays true: "whatever share Maakit takes is shown to the shopkeeper in his
   own ledger."
4. **Never put every feature in the admin login.** Each role sees only its own
   work. A designer sees offers and photos, nothing else. A shopkeeper sees
   only his own shop.
5. **Never route customer money through Maakit** (section 2).
6. **Never touch `config.php` or `uploads/`** in any automated process. They
   are not in this repo and the updater skips them.
7. **Vehicle documents are verified by a human eye.** Do not automate that.
8. **No dependency Ankit cannot fix from cPanel.** No framework, no build
   step, no Docker, no paid service, no npm at runtime.

---

## 5. How the code is built

- **PHP 8, MySQL/MariaDB, no framework.** No React, no build step.
- **PDO with prepared statements everywhere.** Never concatenate user input
  into SQL. Escape every output with `h()`.
- GoDaddy shared hosting, cPanel. Code lives on GitHub.
- **Deployment:** Ankit opens one link — `maakit.in/update.php?key=…`. That
  file pulls the latest `main` from GitHub, backs up the old files, dumps the
  database, then runs any new SQL. It never touches `config.php` or
  `uploads/`.
- **Database changes are files in `sql/`**, numbered (`009-…sql`), and they
  **must be safe to run twice**. Guard every `ALTER` with an
  `information_schema` check; use `CREATE TABLE IF NOT EXISTS` and
  `INSERT IGNORE`. Start every migration with `SET NAMES utf8mb4;` or
  Devanagari comparisons silently match nothing.
- The site installs on a phone like an app (PWA) and works offline for basic
  pages.

### Where things live

| Path | What it is |
|---|---|
| `index.php` | Home page |
| `order.php` | The goods catalogue and cart |
| `search.php`, `inc/search.php` | One search across goods, bookings and shops |
| `sewa.php` | **Bookings.** (`book.php` is the **old-books** page, not booking) |
| `shop.php`, `inc/dukan*.php` | Shop panel — items, orders, ledger, UPI. Shell (Back, breadcrumb, KPIs, tabs) is `inc/dukan-shell.php` + `inc/dukan-shell-end.php` (toast, auto-save, new-order poll `shop.php?poll=1`); salon tabs in `inc/dukan-salon.php`. Styles are `.sp-*` in `assets/mk.css`. `item_daam`, `item_stock`, `khuli` answer JSON when `ajax=1`, and redirect as before without it. |
| `dukan-se.php` | Customer ordering from one shop's own items |
| `login.php` | **The only login door** — shopkeeper (mobile+code) and team (user+password) |
| `business.php`, `directory.php` | Local shop and tradesperson directory |
| `track.php` | Live order tracking |
| `admin/`, `bpo/`, `delivery/` | Staff panels |
| `inc/fn.php` | Core helpers — `t()`, `h()`, `csrf()`, `calc_charge()`, categories |
| `inc/icons.php` | All SVG icons. Check a name exists before using it. |
| `muneem.php`, `nakal.php`, `.github/chowkidar/` | The helper bots (section 7) |
| `sql/` | Numbered, idempotent migrations |

---

## 6. Working together without redoing each other's work

Two different AIs work on this repo. **The last push wins**, so without
discipline one of us silently erases the other's work. These rules exist to
stop that. They are not optional.

1. **Always pull before you start, and again before you push.**
   `git pull --rebase origin main`. If you keep a working copy outside the
   repo, sync *from* GitHub into it first — never copy your whole folder over
   the repo without pulling.
2. **Never force-push. Never revert someone else's commit** without the owner
   saying so.
3. **Owner update, 9 October 2026: commit and push directly to `main`; do not
   create pull requests.** Read the latest remote head before every push, run
   relevant checks, and preserve other contributors' changes. Never force-push.
   The owner explicitly requested Node.js/PostgreSQL API modules for Tasks 1–3;
   these require a separately provisioned Node/PostgreSQL runtime. Adding them
   to GitHub does not convert the existing PHP/MySQL hosting or activate platform
   payment collection.
4. **Before you change a file, read it.** If a section carries a comment
   explaining *why* it is that way, that comment is a decision the owner
   already made. Respect it or ask.
5. **One feature at a time.** Do not reformat, rename or "tidy" files you were
   not asked to change — that is what creates invisible conflicts.
6. **Write down what you did**, in the commit message, in enough detail that
   the other AI can understand it without reading the diff.
7. **If you remove or replace something, say so loudly** in the commit message
   and tell the owner.

### Finish what you start

If you add a page, wire it up. If you change where a form posts, check what
the old target was doing that the new one is not. The real example: the
search page was added and the home page's search box was pointed at it, but
the new page did not write to `search_log` — so मुनीम's "what are people
searching for that we don't have" report would have gone blind. Nothing
looked broken. **Check what you displaced, not only what you added.**

### Test with real data before saying it works

There is a जाँच workflow (`.github/workflows/jaanch.yml`) that runs on every
push and every pull request. It lints every PHP file, runs all migrations
twice on a fresh database, boots the site and opens the main pages. **If it
goes red, fix it before telling the owner it is done.**

**Run them all with `bash .github/jaanch/sab.sh`, not with your own loop.**
The जाँच workflow runs that same script (21 Oct 2026), so a new check file is
picked up automatically. Before that, CI had a hand-written list of test files
and four finished checks — एक काम, पैकेट, ढिंढोरची, घंटी — were missing from
it, so on GitHub they never ran at all. **A check that does not run is not a
check.** When it fails, `sab.sh` also prints a GitHub `::error::` line per
broken check, because the run log lives on another host and is awkward to
read; the reason now shows on the run page itself.

To reproduce CI locally, build the database the way CI does — drop
`maakit_jaanch`, run every `sql/*.sql` twice, and use a `config.php` copied
from `config.sample.php` with only DB_* and a generated `MUNEEM_KEY` filled
in. A local database carrying seed rows from earlier work hides exactly the
failures CI finds.

Most checks run as `php <file>`, but `backup-flow.php` does not. It needs
three steps — `export`, then restoring the dump into a *fresh empty*
database, then `verify`. Run bare, it correctly refuses with "Choose export
or verify". A hand-rolled `for f in .github/jaanch/*.php` loop reads that
refusal as a failure, and the owner gets told something is broken when it is
not. That has already happened once. `sab.sh` knows the three-step dance and
prints an honest count.

**A wrong count is more expensive than no count** — it either makes a broken
thing look fine, or sends Ankit chasing a bug that was never there. Never
report a number you have not produced with `sab.sh`.

### A check must only go red when something is actually broken

Three checks went red on 21 Oct 2026 while nothing was broken, and all three
were the test's fault, not the code's:

- `kisne-kiya.php` wanted the literal string `2/7`. Two seed orders arrived
  in the test database and the page correctly showed `4/9`. **Never assert an
  absolute count that includes rows you did not create.** Count first, then
  assert the difference.
- `jyotish-flow.php` wanted the words `Sankalp poora`; the code now says
  `sankalp poora`. **Assert on ids, classes, `data-i18n` keys and function
  names — never on visible prose.** Visible language changes, and should.
- `partner-flow.php` tripped the live 15-minute flood guard on a second local
  run. A check must clear its own scope rows first (see `earning-flow.php`)
  instead of going red because a safety feature worked.

A red mark that means nothing is worse than no mark, because after two of
them nobody looks at red again.

### The lesson from `faculty-flow.php` (21 Oct 2026)

For days this check was green here and **red on GitHub every single time**:

```
Faculty: Credential save   (.github/jaanch/faculty-flow.php)
```

The cause was not the environment. The check assumed a `settings.main` row
with a `session` already existed — and in this workspace one did, left behind
by an older run of a different check. CI builds the database from migrations
every time, so there it never existed.

Behind it sat a real product bug: with no session saved,
`school/faculty_api.php` built the CPD window from `substr('', 0, 4)`, i.e.
from `-04-01` to `1-03-31`, so **every** CPD date fell "outside the session"
and the teacher was told the date was wrong. The honest answer is that the
school session was never filled in, and the endpoint now says exactly that.

Two rules come out of it:

- **A check sets up everything it needs and puts back what it found.** One
  that leans on another check's leftovers passes here and fails there, and a
  check that is red every time is the same as having no check at all.
- **A defaulted value that cannot be right is worse than an error.** Guessing
  a session window from an empty string produced a confident, wrong message
  that pointed at the wrong thing.

---

## 7. The helper bots already running

| Name | What it does |
|---|---|
| **चौकीदार** | Every 15 min checks the live site's pulse; twice a day a full check (tiles, photos, forms, order list, shop login). Opens a GitHub issue if something breaks. |
| **मुनीम** | A weekly ledger — what sold, what didn't, which items have no photo or price, which shops have gone quiet, **what people searched for and did not find**. Since 21 Oct 2026 it also shows profit and loss (`$B['paisa']`: in, out, left, per order, petrol, staff) and says plainly which days have no costs recorded, because a day with no costs recorded looks more profitable than it was. **Goods money is deliberately excluded** — it never belongs to Maakit. |
| **नक़ल** | Gzipped database backup. Weekly automatically, and before every migration run. Stored on the same hosting, so it survives a bad migration but not a lost account. |
| **संदूक़** | `.github/workflows/sanduk.yml` — every night it has नक़ल make a backup, **downloads it** and keeps it on GitHub for 90 days, off the hosting. It checks the file is really gzip and really contains tables; a 403 page saved as `.sql.gz` was caught exactly this way. Needs `MUNEEM_KEY` in GitHub Secrets. |
| **पैकेट** | `inc/packet.php`, `admin/packet.php`, `sql/043` — ready-made sets ("₹100 की सब्ज़ी", "पूजा का सामान"), because in a village nobody picks from a list of 40 items; they say "सौ रुपये की सब्ज़ी भेज दो". The bot builds budget sets from the shop's own items and **cannot make them live** — only the owner can. Two rules are built into the schema, not into a page: **a pack's price is never stored** (it is added up from `shop_items` every time, so the shop always owns the price) and **one pack = one shop** (`pack_banao()` refuses another shop's item, because goods money goes straight to one shop). A pack with anything out of stock or unpriced hides itself completely — showing a set and then dropping items from it is a lie. On the customer's page a pack only fills the existing quantity form; it is not a second order path. Test: `.github/jaanch/packet-flow.php`. |
| **घंटी** | `inc/ghanti.php`, `.github/workflows/ghanti.yml` — every 15 minutes, **only what is going wrong right now**: a new order untouched for 20 minutes, a confirmed order with no rider for 30, goods picked up but not delivered in 2 hours, open orders with nobody on duty, a complaint unanswered for an hour. Everything that matters but does not rot within half an hour belongs to एक काम instead. It is **silent outside 6:45–22:15 IST** (cron window + `ghanti_waqt()`), because an alert nobody can act on teaches the owner to ignore alerts — and then he ignores the real one too. One issue, and it says nothing while the situation is unchanged. Test: `.github/jaanch/ghanti-flow.php`. |
| **सारथी का साथी** | `saathi_baaki()` and `saathi_rate_nahi()` in `inc/ghanti.php` — who is owed money and for how many days, **counted from delivered orders** (`sarathi_khata()`) and payments recorded in `sarathi_khata`, never from anyone's word. The owner decided riders are paid per order, not a salary: a per-order earner is a daily earner, so held-up money means he quietly takes other work and there is nobody on the day an order comes. `saathi_rate_nahi()` exists because with no rate set the balance silently computes to **zero** — the owner would think everyone is paid up while the rider thinks he was cheated, so एक काम asks for the rate before it asks for the money. |
| **ढिंढोरची + पंडित जी** | `inc/dhindhora.php`, `admin/dhindhora.php` — today's WhatsApp message and poster, and the advance warning for what is coming. **Every line is built from a record** (approved shops, live packs at the shop's own price, live areas, the panchang in `inc/festival.php`); when there is nothing true to say it returns `null`, because in a village a false claim works once and that reader never comes back. `pandit_aage()` warns BEFORE a festival (goods are ordered 4–5 days ahead) and an ongoing festival always wins over an upcoming one. `pandit_mausam()` uses the month only — Maakit has no weather data, so "सर्दी आ रही है" is true and "आज 8 degree है" would be a lie. **It never sends anything**: one mistake would reach a hundred people, and WhatsApp blocks numbers that auto-send. "ले लिया" records the date so एक काम stops asking. Test: `.github/jaanch/dhindhora-flow.php`. |
| **एक काम** | `.github/workflows/ek-kaam.yml` + `inc/ek-kaam.php` — every morning it names **one** task, the one whose being stuck is holding up everything else, and keeps one GitHub issue open until it is done. Never two: given a list, a person picks the easiest item, not the most important one. The same single task is shown at the top of `admin/super.php` and inside मुनीम — one truth in three places, which `.github/jaanch/ek-kaam.php` checks. If you add a stage to the ladder in `inc/ek-kaam.php`, **order matters**: the OTP key stays first, because without it there is no first order however many shops have joined. |
| **डाकिया** | One-tap WhatsApp messages for each order stage. |
| **जाँच** | Checks every push and pull request (section 6). |

If you add a page, **add it to `.github/chowkidar/pages.mjs`** so चौकीदार
watches it too.

---

## 8. Language and tone of the interface

- Hindi first, English toggle. Every visible string goes through `t()`.
- Write like a person, not like a form: `दाम भरिए`, not
  `मूल्य प्रविष्ट करें`.
- Error messages say **what went wrong and what to do next**. Never show a
  technical error to a user.
- Buttons say what will happen. "दे दिया", not "सबमिट".

---

## 9. Colours and type

```
blue         #2563EB   brand — header, primary buttons
deep blue    #1D4ED8
light blue   #93C5FD   highlight, secondary button, logo accent (var --gold, name kept)
page         #F5F9FF   page background
soft         #E6F0FD   boxes and fills
line         #D3E2F5   borders
ink          #0F1E33   text
muted        #4B5D75   small text
green        #1F7A4D   success
red          #A3360A   error
```

Font **Poppins + Noto Sans Devanagari**, 17px base, line-height 1.6.
Devanagari headlines need line-height ≥ 1.2 or the matras collide.
Rounded corners 11–16px, buttons at least 50px tall, soft shadows.
**No gradients, no glassmorphism.**

Use the CSS variables (`var(--brand)`, `var(--gold)`, `var(--soft)`,
`var(--line)`, `var(--muted)`), never raw hex in new code.

Since 11 October 2026 the site uses ONE colour, light yellow header like Blinkit (`--head:#FBE38E`) with green buttons (`inc/theme.php`: brand #0C831F, yellow #F8CB46), on a white page. On the home page the festival/hero section is full-width and fades from the header yellow into the page (no card), and search floats at the bottom as frosted glass that shrinks on scroll. New design rules live in `assets/mk.css` (header `.mk-head`, home `.mk-*`): compact product cards (image ~104px phone / 140px desktop), 10–12px corners, no capsule overload, and a desktop layout from 900px with a 1200px container. The festival strip and banner come from `inc/festival.php` (dates per year; Admin > समय/छुट्टी/त्योहार turns it off). Product photo slides (up to 7 per catalog item) are in `catalog_photos` (sql/031), uploaded at `/admin/product-photos.php`. `/admin/auto-photos.php` finds photos ONLY in free libraries (Wikimedia Commons, Open Food Facts) from the admin's browser; the server downloads only from `upload.wikimedia.org` / `images.openfoodfacts.org` (`inc/photo-fetch.php`), refuses NC/ND licences, and stores credit + licence + source page in `catalog_photos` (sql/032). Credits must stay visible (`/photo-credits.php`, credit line on the product page). Never add Google or brand-site images. Products with no photo show `catalog_tile_html()` (icon tile), and shop items without their own photo fall back to the catalogue photo (`dukan_cat_photos()`).
Always use the CSS variables, never hex, so every palette keeps working.

Language: an `EN | हिंदी` switch sits at the far right of the header on every page (`lang_url()` in `inc/lang.php`).

---

## 10. How Maakit grows — the order of work

The name is national. The operation is not, and must never pretend to be.
This section exists so neither AI builds breadth while depth is still empty.

**Where Maakit can win, and where it cannot.**
"The big apps don't come here" is true in a village. It is false in Varanasi,
Lucknow or Delhi, where Blinkit, Instamart and Zepto deliver in ten minutes
with far more money behind them. In a metro, "anything from any shop" is a
slower offer, not a better one. What does scale nationally is the opposite
end: the lakhs of villages and qasbas those companies will never serve.
**So national growth means more small towns, not big cities.**

**Software travels in one click. A delivery boy does not.** Every new area
needs real riders, someone local to manage them, shops onboarded and cash
handled. That is why expansion is area by area, and why the natural shape is
a **local partner per area** — someone who runs their own riders and shops the
way the owner does in Bhadohi, with Maakit providing the platform, the name
and the accounts. When the first partner is real, build a partner login and a
per-area ledger. Do not build either before then.

**Depth before breadth. The current bottleneck is not features.**
At the time of writing the catalogue holds 196 shop types and 1,510 entries,
while the number of real shops with real prices, real pack sizes and their own
photos is close to zero. One village with ten shops genuinely running proves
the model. A hundred empty shop types prove nothing, and an empty shop page
costs trust that does not come back.

**Before a second area opens, the first one should show:**

- about ten shops with real prices, filled in and kept current by the
  shopkeepers themselves, not by the owner
- orders repeating from the same customers week after week — repeat orders are
  the signal, total orders are not
- one delivery boy busy enough to be worth his pay

Until then, work that adds depth (getting real shops, prices and photos in,
making the shop panel easier, making ordering faster) comes before work that
adds reach.

**What this means for code right now:** the area gating that already exists is
correct and sufficient. Do not add partner accounts, franchise billing,
multi-city dispatch or courier integrations until there is a real partner or a
real second area asking for them.

---

## 11. What Ankit wants this to become

One platform for customers across India to find shops, request local delivery
and book vehicles/services. Expansion is area by area after operational readiness.
Do not invent national availability, delivery times, GPS dispatch or courier integration.

As fast and as polished as a big app, but clearly from here: Indian, warm, in
Hindi, run by someone from the same district who will pick up the phone.

**Not a marketplace that squeezes shops.** A layer that makes the local shops
that already exist reachable from a phone.

## Delivery = Smart Sarathi (12 Oct 2026, owner decision)

- Riders have ONE login: `maakit.in/smartsarathi/` (own DB, `smartsarathi/inc/config.php`). `/sarathi/` redirects there; the old Maakit-internal rider app still answers at `/sarathi/?purana=1` only for transition and CI.
- Rider applications live on Smart Sarathi (`smartsarathi/apply.php` → admin "नई अर्ज़ियाँ" → approve creates the rider + one-time login code). `public/partner-apply.php?kind=rider` GET redirects there.
- Smart Sarathi is RIDERS ONLY (owner, 12 Oct 2026). Its public tabs are just "Join as rider" and "Rider login". `smartsarathi/book.php` 301-redirects to `maakit.in/ride.php?t=parcel`; `smartsarathi/track.php` redirects to `maakit.in/trip.php` unless an old `SR…` number is given (`sr_maakit_url()`, override with `SR_MAAKIT_URL`).
- Customers book on Maakit: `ride.php` (ride: Bike/Auto/E-rickshaw, or `?t=parcel`) → table `rides` (sql/034, functions in `inc/trips.php`) → sent through the same bridge (`sb_call create`, `kind=ride|delivery`, `pick_geo/drop_geo`, own 4-digit `pick_code/drop_code`). Tracking/cancel: `trip.php` (status synced every 15 s). Fare = base + km × rate (settings `fare_{bike,auto,erick,parcel}_{base,km,on}`, `ride_max_km`; Admin → Sarathi), km = straight GPS distance × 1.3, always shown as "approx." and recomputed on the server. Bookings that could not reach Sarathi show red in Admin → Sarathi with a "भेजिए" button. Map = Leaflet + OpenStreetMap tiles; place search = Nominatim only on button/Enter (their policy forbids type-ahead). Test: `.github/jaanch/ride-flow.php`.
- Rider app (`smartsarathi/kaam.php`): go-online, picked-up and delivered are swipe sliders (`[data-slide]`, JS in `inc/ui.php`); the real submit button stays inside for no-JS. Jobs with `kind='ride'` show passenger wording and ask for the start/end code.
- Maakit orders reach riders through the API bridge `inc/sarathi-bridge.php` (settings `sarathi_api_url`, `sarathi_api_key`, `sarathi_auto`, set in Admin → Sarathi). The order's shop OTP (`orders.pick_otp`) and customer code (`orders.code`) are sent as the job's `pick_otp`/`drop_code`, so nobody learns new codes. Status comes back on admin orders and `track.php` (`sb_sync`, once per 60 s). Columns: `orders.sarathi_job/sarathi_status/sarathi_checked` (sql/033).
- Never ship a login that accepts a fixed/master OTP or trusts a plain cookie; real OTP needs an SMS provider.
- OTP channels (`smartsarathi/inc/fast2sms.php`, shared by Maakit and Sarathi): WhatsApp Cloud API first (`WA_*` config, no DLT), then Fast2SMS SMS (`FAST2SMS_ROUTE='otp'` = no-DLT OTP route, or Smart OTP IDs). Codes are always generated and verified locally. Pickup/delivery codes go only through WhatsApp utility templates or DLT SMS templates — never as a bare "Your OTP". Setup: `docs/fast2sms-setup.md`.
- One rider = one Smart Sarathi login for deliveries AND rides. `riders.do_delivery/do_ride` (rider's own choice in Profile), `riders.ride_ok` + `riders.vtype` (office sets after checking DL/RC). `job_auto_give` matches: delivery → do_delivery; ride → do_ride AND ride_ok AND vehicle fits (`sr_ride_fits`). Going online (`duty_on`) also hands out waiting jobs.

## Coaching Saathi = maakit.in/coaching (31 Oct 2026, owner decision)

- A separate product "powered by Maakit", like `/school`: many small coachings on ONE code and ONE database. Owner is free; money comes only from the student app plan (₹54 / 6 months, ₹99 / 12 months, 7-day trial). Owner's requirement doc: "Coaching Saathi Developer Requirement Document". It never reads or writes any Maakit table; it only reuses `config.php`, `smartsarathi/inc/fast2sms.php` (OTP), `school/vendor/qrcode.js` and the self-hosted fonts.
- Files: `coaching/inc.php` (db, login, khata, plan, UI), `index.php` (one mobile + password login for owner/teacher/parent, owner signup, chooser, Maakit reset with `UPDATE_KEY`), `pw.php` (change password), `app.php` (owner/teacher, `?p=`), `me.php` (student/parent), `pay.php` + `webhook.php` (Razorpay), `receipt.php` (print + QR verify), `site.php` (public website, `/coaching/s/<slug>` via `coaching/.htaccess`), `cs.css`. Tables `sql/045-coaching-saathi.sql` (`cs_*`). Docs `docs/coaching-saathi.md`. Test `.github/jaanch/coaching-flow.php`.
- TENANT RULE (MySQL has no row-level security, so this is the replacement): `coaching_id` always comes from the session (`cs_me()['cid']`), never from a form or URL, and every query that touches coaching data has `coaching_id=?` — including JOINs. Teacher scope = batches where `teacher_id` = own id (`my_batches()`, `student_ok()`); teachers never see fees, ledger, receipts or other teachers. The test tries every owner action from a second coaching and must find nothing changed — keep it passing.
- Khata: `cs_ledger` kinds due / pay / waive / fix; balance = due + fix − pay − waive (minus = advance). Monthly dues are posted lazily on page load by `cs_post_dues()` (no cron), `due_key` makes it idempotent. `cs_ledger` and `cs_receipt` rows are NEVER deleted or edited: corrections are new `fix` rows, a cancelled receipt stays with `cancelled=1` plus a `fix` row. Receipt numbers per coaching under a row lock; `nonce` = same button twice gives one receipt. Waive needs a reason.
- Money rule: coaching fees are only RECORDED (cash / coaching's own UPI) — Maakit never collects them. The only money Maakit takes is its own app plan via Razorpay (`cs_sub`), unlocked by signature-verified checkout or webhook (`cs_sub_mark_paid`, idempotent, amount checked). Plan counts from payment date; a new plan starts after the old one ends; no refund (stated on the pay page).
- Lock: only the student app locks, and ONLY when `CS_RAZORPAY_KEY_ID`/`SECRET` are set (`cs_pay_ready()`); without them every app stays open. Even when locked, fees khata, receipts and today's absent alert stay visible to the parent. Owner/teacher never lock.
- Login (owner, 31 Oct 2026: "password wala banao") = mobile + password, no OTP. `cs_account` (sql/046): one password per mobile across all coachings, bcrypt, 5 wrong = 15 min lock, failed tries per IP capped (only failures count — mobile networks share IPs). Owner signs up with own password; signing up on an existing number needs that number's password. Teacher/parent get a temporary password from their owner (`login_send`, shown once, WhatsApp button, never stored in plain) and must change it before entering (`temp=1` → `pw.php`). A coaching may reset a number ONLY via `cs_can_reset()`: no account yet, still-temporary, or linked only to this coaching and not an owner anywhere — otherwise one coaching could take over another's login. Owner forgot password → Maakit resets with `UPDATE_KEY` (`index.php?reset=1`). Any password change deletes that mobile's sessions.
- Game Zone (31 Oct 2026, owner: "school wala student app utha lo"): `coaching/game.php` + `sql/047` (`cs_game_round`, one row per 5-question round). It REUSES `school/game_lib.php` (maths by class band, 366 English words, XP/level/streak/chest) by `require` — do not copy it; a change there changes both products, so run both school and coaching tests. Coaching class text → engine class in `cs_game_cls()` (no number: tuition → 6, others → 10). Server-timed exactly like school (`servedAt` set when the question is shown, 20 s + 5 s grace, answer key never sent before answering, one answer per item under a row lock), 4 rounds a day, up to 2 review items from wrong answers 1/3/7 days ago, weekly XP league inside the coaching only (first names). Paid part of the student app: needs `cs_access()` open. No AI packs / Quiz Duel yet (need teacher topics — V3).
- WhatsApp V1 = `wa.me` link buttons only (dues, absent, receipt, enquiry, app plan). Automatic sending is V5. Not in V1: quiz, mock test, notes, timetable, salary.
- V2–V5 (31 Oct 2026, owner: "V1 se V5 sab abhi"): `sql/048` + `coaching/inc2.php` (required at the end of inc.php: meta/logo/blocked, uploads, `my_batches`/`batch_ok`/`student_ok` now live here, quiz scoring/ranks, `cs_risk_scores`, `cs_salary_calc`, `cs_parse_questions`, `cs_slug`), `padhai.php` (owner+teacher, `?p=` notice/hw/tt/notes/tests/test/quiz/quizedit/quizres/doubts/risk/satt/salary/slip/mysal/wa), `quiz.php` (student quiz/mock), `me_padhai.php` (student app paid sections, included by me.php), `files.php` (logo public; note files only for that batch's staff or parents with the app open), `admin.php` (Maakit admin, session kind `admin`, key `CS_ADMIN_KEY` or `UPDATE_KEY`, 12 h). Test `.github/jaanch/coaching-v2-flow.php`.
- Teacher limits: notice only to own batches (whole-coaching notice = owner), homework/notes/tests/quiz/doubts only for own batches; timetable edit, staff attendance, salary, bulk WhatsApp = owner only; teacher sees only own salary slips.
- Quiz rules: answer key never sent before the quiz is closed (unpublished or past `closes_at`); quiz = per-question server timer stored in `cs_quiz_att.answers` (`t` = served time, refresh does not reset, > secs+5 = blank); mock = whole-test timer, answers saved one by one (`a=save`), past time = what was saved; one attempt per student; questions frozen once any attempt exists; score always recomputed on the server (`cs_quiz_score`).
- Salary: working days = days − Sundays; absent = A + ½·H; cut = monthly ÷ working days × max(0, absent − paid leave); a paid slip freezes the month (no attendance change after). Uploads: images re-encoded by GD, PDFs checked by magic bytes, stored outside public_html (`CS_FILES_DIR` or `~/cs-files`, fallback `coaching/files` with deny .htaccess). A blocked coaching (`cs_coaching_meta.blocked`) logs out staff, hides from parents, 404s its website and files.

## School ERP = maakit.in/school (16 Oct 2026, owner decision)

- A separate product hosted under Maakit for SN Mishra Singapore International School, Bhadohi (Ankit was its principal). It shares only the hosting, `config.php` (database constants and `UPDATE_KEY`) and the "Powered by Maakit" credit. It never reads or writes any Maakit table.
- Files: `school/index.php` (page), `school/app.js` (whole app, plain JS), `school/app.css` (pre-built static CSS — no build on the server; if you add new Tailwind classes, rebuild it locally with Tailwind 3 and commit the file), `school/api.php` + `school/inc.php` (JSON API). Tables: `sql/036-school-erp.sql` — `sch_users`, `sch_sessions`, `sch_records`, `sch_log`, `sch_login_fail`.
- Data model: each piece of school data is one row in `sch_records` (`k` kind, `r` key) holding JSON, so two teachers saving at once never overwrite each other. Deletes are tombstones (`deleted=1`) so other phones learn about them. Phones fetch changes every 45 s (`?a=since`).
- Login: first visit asks for the website `UPDATE_KEY` and creates the Principal PIN ("Forgot PIN" on the login screen resets it with the same key). The Principal sets every other PIN (4–8 digits by owner choice, `password_hash`). 5 wrong PINs lock that login for 15 min; 15 wrong in total (`sch_users.strikes`, sql/037) block it until a new PIN is set; 20 wrong tries from one IP block that IP for 15 min. Token is sent in the `X-School-Token` header, never a cookie.
- Permissions are enforced on the server (`sch_can_write`): Principal writes everything; Chairman reads only; a teacher writes only their own diary, attendance of the class they are class teacher of, syllabus and marks of subjects they teach, and their own leave request while it is Pending.
- Every action goes to `sch_log` (Activity Log, exportable as CSV by Principal/Chairman).
- Added 16 Oct 2026: Word of the Day (366 built-in words, English + Hindi meaning + example) and ~120 conversation starters, both chosen by date in `school/app.js`; Behaviour points (`behav`, date-keyed), Speaking activities with badges at 5/10/20 (`speak`), weekly Lesson Plans checked automatically against the teacher's diary words (`lplan`, key `weekMonday|tid|class|subject`, teacher can only set "Submitted", Approved plans are locked), School Calendar (`cal`, Principal only; a Holiday removes that day's bells, arrangement and alerts everywhere), and an automatic monthly Hall of Fame.
- Interface is English: the school is English-medium CBSE and staff asked for English. Parent WhatsApp messages are bilingual.
- First PIN 1234 (owner, 16 Oct 2026, sql/038): everyone except the Principal can log in the first time with `1234` (`SCH_DEFAULT_PIN`) — teacher, chairman, parent (mobile on a student record) and student (admission number; refused if the number is shared). That login sets `sch_users.must_change=1`; `sch_auth()` then refuses every API with HTTP 428 until the person chooses their own PIN through `setpin` (1234 is not accepted as a chosen PIN). The Principal "resets" anyone by setting their PIN to 1234. sql/038 also cleared existing teacher/chairman/parent PINs once — never edit that file or the updater will run it again. New role `student` (uid `s:<student id>`) uses the parent screens and `pdata` with only that one child; it is outside Learning Lab / Studio / Toolkit, which allow only principal/teacher/parent/chairman. Teacher login with tid `P` is refused (the Principal uses the Principal login).
- Exams & board plan (16 Oct 2026, owner): exam records (in `exams/main`) may carry `classes`, `to`, `noClasses` (normal bells, diary-due and arrangement stop for those classes during the exam), `sheet` (date sheet; a paper can combine timetable subjects, e.g. Science = Physics/Chemistry + Biology, each teacher enters their own part), `time`, `reportDate` and `sent` (server strips `sent` from `pdata`). `settings.sylDeadlines` = class → date by which 100% of chapters must be done; pacing (`sylStatus`) and dashboard alerts use it. The Class 10 plan 2026–27 is written once by `applyBoardPlan()` on Principal login (flag `settings.plans['board-2026-27']`): Pre-Board 1 21–28 Dec with date sheet (Computer/IT 50 marks, others 80), deadline 19 Dec, Christmas 25 Dec, evaluation 29 Dec, PTM 30 Dec, winter vacation 31 Dec–14 Jan, doubt workshops 16–24 Jan, Pre-Board 2 1–8 Feb (date sheet to be filled), Annual Exam PG–9th 23 Feb–11 Mar. Screen: Principal/Chairman › Exams & Date Sheets (results + one-tap WhatsApp per parent, only when every paper is marked).
- Board plan v2 (16 Oct 2026, owner, replaces v1 the same night): `applyBoardPlan()` flag `board-2026-27-v2`. Classes 9 AND 10: full syllabus by 5 Dec (`sylDeadlines`); Pre-Board 1 7–12 Dec (results 15 Dec); Pre-Board 2 21–28 Dec (the owner's original date sheet; PTM 30 Dec); winter vacation 31 Dec–14 Jan; Class 10 board study leave from 16 Jan (no February pre-board); Class 9 revision 16 Jan–20 Feb, then Annual Exam PG–9th 23 Feb–11 Mar. v2 removes the v1 calendar entries `bp-syl`, `bp-eval`, `bp-ptm`, `bp-doubt`.
- UT-3 + Pre-Board 1 (5 Dec 2026, owner's handwritten date sheet): `applyUT3Plan()` flag `ut3-pb1-2026-12`, runs once on Principal login. Dates 7, 9, 11, 14, 16, 17 Dec. PG–5th: English, EVS, Maths, Hindi; 6th–8th: English, Science, Maths, Hindi, S.St., Sanskrit; 9th (UT-3) and 10th (Pre-Board 1): English, Science, Maths, Hindi, S.St. One exam record per group of classes with the same timetable subject names (`ut3-<classes>`), paper subjects read from the live `S.alloc`; UT 20 marks, Pre-Board 80 (Principal edits). `pb1` becomes Class 10 only (7–16 Dec), its `reportDate` and calendar `bp2-res1` removed.
- Fee structure (16 Oct 2026, owner): record `fees/main` (Principal writes; teachers cannot), seeded once by `applyFeeSheet()` from the school's printed 2024–25 sheet: composite fee per class (Class 10 blank on the sheet), yearly charges (exam fee not for PG–UKG), admission fees (waived), bus slabs by km (above 30 km blank), third child 50% off composite (the lowest-fee children beyond the first two in a family = same 10-digit mobile), printed notes. Bank details are deliberately not stored. Student records may carry `km` (bus distance, blank = no bus). Screens: Principal/Chairman › Fee Structure (edit + each student's monthly fee), Parent › Fees (`pdata.fees`). This is the structure only — no bills, dues or receipts yet.
- Game Zone (17 Oct 2026, owner: auto-generated, fun, game-like; no teacher writing): `school/game_api.php` + `game_lib.php` + `game_words.json` (server copy of the 366 Word-of-the-Day words; keep in sync with WORD_BANK in app.js). Kinds `gameR` (round, key `sid|date|n`), `gameMiss` (spaced review per student), `gamePack` (AI topic pack per class/subject/topic), `gameLock`; excluded from legacy load/sync by the `game` prefix. Questions: maths generator per class band (deterministic from a seed, CI re-checks 24,000), English word questions (Class 3+), AI topic packs for taught diary topics/finished chapters (only when `SCHOOL_AI_API_KEY` + `SCHOOL_AI_MODEL` are set; a second AI call must agree on every answer, `gm_pack_keep`; 2 student reports hide a question until the subject teacher restores/removes it), and approved Quiz Duel questions. Every question carries `fun` (memory hook), `rule` and an English `word` with Hindi. 5 questions a round, 20 s each, the clock starts on `next` (not while reading feedback); max 4 rounds a day; XP 10/right (15 in revenge), +5 per answer from a 3-combo, +20 per day played; levels, streak, a chest every 10 right, wrong answers return after 1, 3, 7 days, class weekly mission (25 right answers × class size, min 100), weekly XP league. Packs are made in the background after replying to `state` (`fastcgi_finish_request`, one per class per 10 min) or by a teacher button. Student/parent main tab: Game Zone. Test: `.github/jaanch/game-flow.php`.
- Timetable fixed bells (17 Oct 2026, owner: "Monday to Saturday same bell"): `ttTry` in app.js adds a cost for every class/subject that moves bell across the week (weight `W=1.0`, 450,000 swaps). About 81–84% of class-bells keep the same subject all week with 0 clashes; the rest (shaded in "One Class" view) are where it cannot fit. `ttFixedInfo()` gives the % shown on the Timetable page. W=1.5 made generation fail on some seeds — test 10 seeds before changing it.
- Arrangement v2 (17 Oct 2026): `staffAtt[date] = {absent:[tid], from:{tid: bell}, subs:{'absentTid|bell': tid or '-'}}`. `from` = half day (absent from that bell; earlier bells stay theirs, see `absentFrom/absentAt`). `subs` = the Principal's own choice for a slip ('-' = Principal supervises); auto fills the rest, scoring same subject +5, knows class +2, and sharing duty fairly (−3 per extra today, −0.8 per arrangement bell this month via `monthLoad`, −0.3 per teaching bell today). `freeAt(date, bell)` = who is free (not absent, not teaching, not already arranged). Staff page: half-day picker, slip dropdowns, "Who is free" table, monthly duty counts, "Send all to staff group" WhatsApp. Timetable has a "Free Bells" tab (weekly pattern).
- School office (17 Oct 2026, owner: accountant Akash Tiwari, reception Shiva Rai calls parents about dues): roles `accountant` and `reception` (uid = role, PIN 1234 first then own; Principal resets in Settings; names in `settings.accountantName/receptionName`). Login: Teacher / Student / Parent / Staff → Staff has Principal, Chairman, Accountant, Reception. Office logins are in `SCH_NO_LOAD` (inc.php): no `load/since/day/pdata`, sync rejects them — they only use `school/office_api.php` (+ `office_lib.php` for the maths). Kinds `acctPay` (receipt, r = 000001), `acctSeq` (counter, row lock), `acctNonce` (same button twice = one receipt), `acctStu` (old due, own monthly fee, free scheme, concession), `acctCall` (call result, per family = same mobile); `acct` prefix kept out of legacy load. Dues = old due + yearly fees (from the session's first month) + monthly × months from `sessionStart` up to this month (max 12) − concession − live receipts dated in this session. `of_fee_for` in PHP mirrors `feeFor` in app.js — change both together. Accountant: Fee Desk (search, family dues, take fee + 2-copy receipt, fee settings), Dues, Calls, Receipts. Reception: Calls (follow-ups due today, not called this week, all, call log; tel: and Hindi WhatsApp reminder), Dues, Receipts (view). Only the Principal cancels a receipt, with a reason (logged). Chairman sees Fee Dues. Parent Fees page shows "Fee account" (dues + receipts) from `?a=mine`, own children only. Test: `.github/jaanch/office-flow.php`.
- Syllabus + lesson plan from photos (17 Oct 2026, owner: teachers photograph the book's contents page / their plan instead of typing): `school/scan_api.php` + `scan_lib.php`. `?a=read {mode: chapters|lplan, cls, subj, images ≤4}` — teacher only for own class-subject, or Principal. AI (OpenAI Responses, `SCHOOL_AI_API_KEY` + `SCHOOL_AI_VISION_MODEL` or `SCHOOL_AI_MODEL`) reads the photo; when AI is off or fails the reply is `noAi` and the phone reads it with Tesseract.js 5.1.1 from jsdelivr (eng+hin). Photos are never stored; the teacher checks/edits the list and only then it is saved through normal sync (`syl`, `lplan`). 40 reads per user per day (`scanUse`, `scan` prefix out of legacy load). `SCHOOL_AI_TEST_URL` env exists only so CI can use the fake AI in `.github/jaanch/scan-fake/`. Syllabus chapter = `{n, done, plan:'YYYY-MM', topics[]}`; "Spread month-wise" (`sylSpread`) fills `plan` up to the class deadline (`settings.sylDeadlines`) or the subject's finish date or February; `sylStatus` counts chapters planned for past months as "should be done". Lesson plan: "Fill from syllabus" (`lpFromSyllabus`, one line per weekly period, skipping topics already planned) or a photo; drafts live in `LPDRAFT` until submitted. Principal's Syllabus page lists teachers still to update, with a WhatsApp reminder. Test: `.github/jaanch/scan-flow.php`.
- ERP "Pro" redesign (18 Oct 2026, owner, 3rd pass — latest wins): owner shared a soft-grey dashboard with pill menu buttons and asked for "these left-side panels on top, this kind of colour, redesign the whole ERP". Desktop first. One top bar on the grey page (no white strip): black "SN" logo with lime letters · school name · PILL menu groups with dropdowns (Dashboard · Staff ▾ · Students ▾ · Admin ▾; teacher Today · My Classes · Planning · Me; parent Home · Learning · Progress & Fees) · "Saved" pill · user pill (Settings, Log out); small breadcrumb. Active pill = lime #EAFB8C; idle pill #E2E2E7. Page #EDEDF0 with a soft lavender glow; white cards radius 24px, no borders; near-black text #1C1C1E; primary buttons near-black pills, "go/save" buttons lime; pastel stat cards `kpi kpi-peach|kpi-lav|kpi-mint|kpi-lime|kpi-warn` with an icon square (`kpi-ic`) then value, label, sub-line; attendance tiles mint/lavender/peach; Inter font. No sidebar, no bottom tab bar, no floating dock, no dark header — do not bring them back. Groups per role are in `GROUPS` (app.js); any NAV page not listed joins the role's last group, but put new pages in the right group. Dropdowns: `ddToggle/ddClose`. All of it lives in `school/erp-pro.css` (plain CSS, loaded LAST in index.php so it wins over app.css and design-2026.css; neither of those is edited for the look). Embedded pages (Studio, Learning Lab, Toolkit, Profile, Saathi, Fee Department) keep their own inside styling; they no longer get a second title above the iframe.
- Staff salary (18 Oct 2026): `school/salary_api.php` + `salary_lib.php`, page `salary` (Principal: Staff → Salary; Accountant: Staff Salary; teacher: Me → My Salary = own PAID slips only). Records `salStaff` (r = `t:<tid>` for teachers, `x…` for non-teaching staff added by the Principal: driver, peon…) and `salMonth` (r = `YYYY-MM|id`); `sal` prefix is kept out of legacy load/sync — salaries must never reach teachers' phones. Working days = days − Sundays − calendar Holidays; absences = Staff Attendance (half day 0.5) + approved leave on working days (non-teaching: days typed by the office); cut = salary ÷ working days × (absences − paid leave/month, default 1); net = salary − cut − advance + bonus. Only the Principal sets salaries and can reopen a paid month (reason logged); Principal or Accountant adjust and mark paid; paid numbers are frozen in `salMonth.calc`. Slip and monthly register print. Test: `.github/jaanch/salary-flow.php`.
- Search, profiles, Admin dashboard (18 Oct 2026, owner): header right side = expanding search (Principal/Chairman), ⚙ Settings (Principal; Settings is no longer in a menu group — `NAV_HIDDEN`), and only the initials avatar (dropdown: name, Settings, Log out). Search covers teachers and students (name, adm no., class, father, mobile); Enter or "See all results" opens the profile window (`PROF`, `vProfileWindow`): list on the left, full profile on the right. Teacher: classes/subjects, weekly periods, timetable, attendance per month for 5 months (`teacherMonth`), arrangement duty, lesson plans, syllabus, salary history (Principal only), complaints/appreciation notes. Student: joined date/class and time in school (`joinDate`, `joinClass` on the student record, Principal edits), monthly attendance for 6 months (`studentMonth`), marksheet for every exam with a trend line, fee account + receipts (office_api data), behaviour, notes; report card print. `school/profile_api.php`: `att` (staff + student attendance and behaviour for up to 400 days, merged into S and SYNCED so nothing is re-uploaded), `teacher` (salary history), `notes`/`note`/`delnote` (kind `profNote`, Principal writes, Chairman reads; `prof` prefix kept out of legacy load — complaints must never reach teachers). Admin menu: Admin Dashboard (`vAdmin`: fee collected by month, fee due by class, salary bill vs paid from `salary_api.php?a=summary`, student and staff attendance by month, students per class, quick actions), Fee Desk, Fee Department, Dues, Calls, Receipts, Fee Structure, Marks Entry, Report Cards & Results, Notices, Calendar, Rules & Policies (`settings.rules`, Principal edits, teachers read under Me), Activity Log. Charts are small inline SVG helpers (`svgBars`, `svgGroupBars`, `svgLine`) — one axis, values written on marks, `<title>` tooltips, legend for 2 series. Dashboard: class tiles show %, present/roll and absent count; on Sunday/holiday it shows the last school day; 12-day attendance trend; fee this month/still due (fee data refreshes every 2 minutes, `ofFresh`). Test: `.github/jaanch/profile-flow.php`.
- Quiz Duel (16 Oct 2026, owner): `school/quiz_api.php` + `quiz_lib.php`, kinds `quizQ` (question), `quizC` (challenge), `quizD` (daily quiz, key `sid|date`), excluded from legacy load/sync by the `quiz` prefix in `sch_rows_to_records`. Students (student login, or a parent for their own child) write 4-choice questions only on topics in their class's teacher diaries from the last 14 days; a teacher who teaches that class+subject (or the Principal) approves, may correct the key, or rejects. Approved questions: send to up to 3 classmates (3 challenges/day, 1/day per classmate, 45 s from opening, server-timed, key never sent before answering) and feed a 5-question daily quiz (30 s each). Points are never stored — `qz_points()` recomputes them: daily quiz +1/right (+2 for 5/5), right answer to a challenge +2, asker +1 for a wrong answer only once another student has answered that question right (`qz_fair_map`), same pair capped at 2 point-events a week per direction. Teacher screen: approvals, add questions, hardest questions (% right), printable worksheet with answer key, monthly leaderboards. Test: `.github/jaanch/quiz-flow.php`.
- Parent / Student panel (16 Oct 2026): parents log in with the mobile number saved on the student record + a 4-digit code the Principal makes in Students › Parent logins (`?a=parentcode`, shown once, sent on WhatsApp). Parent uid is `p:<10-digit mobile>`. Parents never get `load`/`since`/`day`; they get `?a=pdata`, which the server builds with ONLY their own children (siblings with the same mobile appear together): attendance, homework from diaries (last 10 days), their marks, behaviour notes, speaking count, notices not meant only for teachers, calendar.
- Look (16 Oct 2026, owner said the old one was boring): ink blue `#17324D`, marigold `#F2A93B`, page `#EEF2F5`, font Lexend; a carpet-pattern border (Bhadohi) is the one decorative element. Phone: bottom tab bar + "More" sheet; laptop: left sidebar. To change styles, edit `school/build/app.input.css` / `tailwind.config.js` and rebuild `school/app.css` as `school/build/README.txt` says.
- Test: `.github/jaanch/school-flow.php`.

- School Office registers (22 Oct 2026, owner: "build the old ERP blueprint the same in the new software"): `school/registers.php` + `registers_api.php` + `registers_lib.php` + `registers.js/.css`, view `office`. Every old-ERP menu the app did not already have (enquiry, TC, certificates, ID cards, transport, store, accounts/cash book, gate pass, visitors, reminders, events/PTM, feedback, documents, alumni, exam rooms, admit cards, question papers, masters, website content, message templates) is ONE entry in `reg_modules()` — add menus there, not new screens. Kinds `regRow` (r = `module|id`) / `regSeq`, `reg` prefix kept out of legacy load/sync. Old ERP Archive (Old ERP Receipts with ORIGINAL receipt numbers, Fee Statement, Marks) is read-only and filled only by the Principal's import (preview → apply, never overwrites); only the net due moves into the live Fee Desk via `carry` (`acctStu.opening`, only where empty). Message templates are never auto-sent. See `docs/school-office-registers.md`. Test: `.github/jaanch/registers-flow.php`.
- Old-ERP look (22 Oct 2026, owner: "poora ERP purane jaisa — wahi menu, wahi naam, wahi rang"): `school/classic.js` + `school/classic.css`. Principal, Chairman, Accountant and Reception see the old ERP's frame by default — dark left menu with the old ERP's 47 groups and every item in the same order and spelling, grey top bar with session / school / SMS / ADMIN, old colours and Arial 12px. Teachers, parents and students are NOT changed. ADMIN ▸ "New look" (localStorage `sch_look=new`) switches back; the avatar menu has "Old ERP look". `CLASSIC_MENU` maps each old item to a new screen (`v:` view, `o:` School Office register, `f:` Fee Department tab via `?tab=`); `''` = no new screen yet, shown dimmed with a note — never delete an item from the menu. CSS lives only under `html.classic`; the Fee Department and School Office frames get it through `?look=classic`. When you add a screen or rename a view, update its targets in `CLASSIC_MENU`; `.github/jaanch/classic-menu.php` fails if any target does not exist.
- Fee Receipt = old-ERP fee collection (24 Oct 2026, owner: "data galat na ho, sahi data hona chahiye"): `school/feecollect.php|js|css` + `feecollect_api.php` / `feecollect_lib.php`, view `feereceipt` (Principal, Chairman, Accountant, Reception; classic menu Fee › Fee Receipt). Same form and maths as the old studentfee.php: Upto Month picks unpaid heads month by month, typing Total Fee spreads it over heads in order, Currently Received = Total + Late − Discount, Total may not pass the balance, old due first, deposit bank/date for non-cash. Receipt numbers continue the old ERP series (`1-382`…) per session (`ofcSeq`). A session is switched on by the Principal (`start`, type START, first date) which copies every child's heads from the Old ERP Fee Card (`oldfeecard`); from then on `office_api.php pay` and `finance_api.php receive` REFUSE that session — fees are taken in one place only. Receipts are never deleted; the Principal cancels with a reason and the heads go back. New admissions get heads only by the Principal copying a classmate's card (nothing paid). Kinds `ofc*` (kept out of legacy sync). Test `.github/jaanch/feecollect-flow.php`. See `docs/school-fee-receipt.md`.
- Progress Report + photos (24 Oct 2026): `school/progress.php|js|css` + `progress_api.php`, view `progress` (Principal, Chairman, Teacher). Old ERP Examination-I cards (Term-1, Term-2, Final; 2023-24 to 2026-27) are kept as the old ERP's own HTML (`prcOld`, gzip+base64) and shown after a tag/attribute allow-list; images are only our stored photos (`phoImg`/`phoOld`/`phoStu`, data URLs in the DB) and a drawn bar chart. New marks use the same components (Pre. Test 10, Notebook 5, SEA 5, Term 80), 9-point grades, overall %, Final = Term-1 + Term-2, attendance %, and print the same card HTML (`termCard`/`finalCard` in progress.js). Subject marks: subject teacher (alloc) or Principal; co-scholastic/remark/attendance: class teacher or Principal. Kinds `prc*`, `pho*` kept out of legacy sync. Test `.github/jaanch/progress-flow.php`.
- Inactive children + fixing links (25 Oct 2026, owner: add the 7 old-ERP-active children not in the new ERP as inactive): register `inactivestu` (School Office › Students › Inactive / Left Students). `reg_students()` returns them as `old-<old ERP id>` with `inactive: true`, so old records (receipts, fee cards, fee statements, marks, Student Full Record) can be linked to them, but they are NEVER in `student` records, class lists, marks entry or the Fee Desk carry. Old records that were matched to the wrong child are moved with `relink` / `relinkBatch` / `bundle` (Principal; only the link field changes, the old version goes to `regHist` with the reason; a bundle file runs its steps in one transaction and is safe to run twice). Student photo is one stored copy (`phoStu`), shown on the app profile, Fee Receipt, progress cards and every School Office print.
- Old ERP Reports (25 Oct 2026, owner: "jo bhi incomplete ho complete kar dijiye"): `school/oldreports.php|js|css` + `oldreports_api.php`, view `oldreports` (Principal, Chairman, Accountant, Reception; classic menu group "Old ERP Data", and `r:<page.php>` menu targets open one old page). Every list/report page of the old ERP (648 pages, sessions 2023-24 to 2026-27) is kept read-only as the old ERP showed it: kind `regPage` `'ses|page'`, rows as gzip+base64 JSON. Accountant reads export groups 03, 04, 05, 11, 12; Reception 09, 10, 13; Principal/Chairman all. Only the Principal imports (preview, then apply; a page already here is never changed; the browser sends the file in parts under 700 KB because the host refuses ~1 MB requests). The import file has passwords blanked, bank account numbers masked to last 4. Test `.github/jaanch/oldreports-flow.php`.
- Cut-over refresh (25 Oct 2026): a School Office import file with `"refresh": true` (Principal; only `oldfeecard`, `oldreceipt`, `oldrcptdet` — `REG_REFRESH`, keys never depend on the matched child) adds new rows and replaces rows that changed in the old ERP; the earlier copy goes to `regHist` ('Newer copy from the old ERP'); an existing child link (incl. a corrected one) is kept; nothing is removed; refused for any session whose Fee Receipt is started (`ofc_live`). Do this on cut-over day, then press Start. Test in `registers-flow.php`.
- Student Master (27 Oct 2026, owner: "bilkul difference na feel ho"): `school/stumaster.php|js|css` + `stumaster_api.php`, view `stumaster` (Principal saves; Chairman reads). The old ERP's Add Student / Student Edit-Update form (its labels, order, sections, lists in `stumaster_opts.json`, red required fields, DD/MM/YYYY dates), the Edit/Update Student list (old filters and red columns), Student Search and the Admission Form print. Each old field name lives in one place (`SM_MAP`): the `student` record (adm, name, cls, section, father, mother, phone, address, dob, childId, facilities), the `studinfo` Full Record, or `studinfo.extra` under the old ERP label — the same places the import used. A value copied from the old ERP is never refused unless it is changed. Old Full Record goes to `regHist` on edit; photo is the one `phoStu` copy. Classic menu targets `m:add|list|search`. Test `.github/jaanch/stumaster-flow.php`. Not yet replicated: the old per-section bulk editors (Edit/Update Admission Details etc. open this list), father/mother photo and document file uploads, the Hindi admission print.
- Fee Reports (27 Oct 2026): `school/feereports.php|js` + `feereports_api.php`, view `feereports` (Principal, Chairman, Accountant), classic menu targets `q:<report>`. Fee Collection Report 1 (with the old column chooser), II, Concession, Bank I/II, IV, V, Head Wise, Monthly, Class Wise — the old names, filters and columns. One receipt list: old ERP receipts (`oldreceipt` + printed lines of `oldrcptdet`, plus follow-up remark / banks from the copied old Fee Collection Report 1 in `regPage`) and Fee Receipt `ofcRcpt`. Head amounts come from the printed receipt lines (the old Report II showed 0 for some heads; its own totals did not add up there). Checked against the old ERP: FY 2025-26 total 33,12,220 / discount 9,95,499 / late 2,050 / received 23,18,771 and session 2026-27 — equal. Cancelled receipts are listed but not totalled. Test `.github/jaanch/feereports-flow.php`. Dues reports (Fee Defaulter, Fee Statement, Zero Due, Fee Register; `?a=dues&ses=`): each child's month-wise heads from the Fee Receipt ledger once the session is started, else from the copied old ERP fee card (the page says "as copied on …"); Upto Month like the old form; Due = unpaid heads up to the month + old due not yet paid ('Old Due' receipt lines). Checked: card balances equal for all 250 children of 2026-27. Still to do: Userwise, Fee Discount report, Defaulter-II / head-wise / quarter statements.
- Account reports (27 Oct 2026, classic menu Account Report → `q:`): Cashbook, Cash Summary, Bank Statement, Bank Report, Payment Report, Income & Expenditure, Receipt Summary, Bank Deposit Report, Dainikee — `feereports_api.php?a=accounts`. The old ERP's way: every receipt goes into CASH (online ones are later moved to the bank by BD vouchers); payments out of cash or bank. Sources: all fee receipts (both ERPs), the old ERP's own Cashbook copied in Old ERP Reports for RV / OFREC / JV / SV / BD vouchers (its fee lines skipped), heads from the old Income & Expenditure report, bank opening from the old Bank Statement, and new School Office Cash Book entries. Checked: 18-03-2024 to 16-10-2026 equals the old footer exactly (cash receipts 52,71,607; bank deposit 9,59,494; cash payments 72,885; bank payments 54,474). The old Payment Report left out JV-148 and JV-149 (in its Cashbook); ours lists every payment. Old vouchers after 16-10-2026 need the Cashbook page copied again on cut-over day.
- Fee Department menu items (27 Oct 2026): computed in the old layout — Fee Defaulter - II, Fee Statement-II, Fee Statement-III (month grid), Head Wise Fee Statement, Fee Statement Head Wise, Fee Defaulter Head Wise, Deleted Fee Receipt (new cancelled receipts). The old fee card keeps paid and discount together, so head-wise reports show one "Paid/Disc" column instead of inventing a split. Records that only the old ERP made (Fee Head, Schemes, Payment Mode masters; Add Other Fee, Hold Fee, Settlement, Adjustment and head-wise Discount reports) open the copied old page (`r:`). Fee Discount / Adjustment / Advance / Other Fee / Refund / Demand Bill still open the Fee Department.
- Old due, Add Other Fee, head-wise discount (27 Oct 2026, in Fee Receipt): the old ERP refuses a receipt while a child has Old Fee ("Firstly Paid Old Due Amount") and was paid by Add Other Fee with Fee Type "Old Due" — so here too: `addFee` (Accountant/Principal, one child or every child of a class with a fee card; types `OFC_FEE_TYPES` = Old Due, Board Fee X, Book, Diary, Dress; month; blank amount for Old Due = all of it) adds a head; `$L['oldMoved']` records old due already on the card so `ofc_old_due()` never counts it twice (old due = previous session's ledger balance + its own unmoved old due, else the card's Old Fee). Principal only: `discount` (head-wise, kept inside `paid` like the old "Paid/Disc Amount", and in `disc`), `undoDisc`, `dropFee` (only an added head with nothing paid). Every change is kept in `ofcAdj` with who and why and shown on the card. Dues reports ignore 'Old Due' receipt lines once a session is live (the head is already in the card). 121 children of 2026-27 have Old Fee (₹18.65 lakh on the 22 Oct copy) — after Start they need "Add Old Due to the card" (one click per class with the bulk box). Test in `feecollect-flow.php`.
- Student reports and masters in the old look (27 Oct 2026): Student Strength Format I–IV, Year/Age/Religion/Category Wise, Sibling, Scholar Register, Admission Register, Admission/TC, Student Dynamic Report, Create Group Leader, Class/Section/Session/Subject Master, User Master, Fees Summary, Period Master and the exam Subject Masters / Subject Allocation Report now open the copied old ERP page (`r:`), exactly as the old ERP showed them. They are frozen at the copy date: copy them again on cut-over day. **Before April 2027 (new session) the student summary reports must be computed live** — checked 27 Oct that Strength I/III/IV and Category Wise come out equal from `studinfo` when the old stored values are matched exactly ('GEN' is not 'General', 'Hinduism' is not 'Hindu', gender case-insensitive, Deactive excluded from enrolment); "Dropped"/TC of the current session need the copy as a baseline because the 30 deactive children of 2026-27 are not in the new ERP. That check also found Jahid (2nd A, scholar 358, old id 447) active in the old ERP and missing here — added as inactive with his fee cards by file 16, same rule as the 25 Oct inactive children.
- Fee Department items after cut-over (27 Oct 2026): Fee Discount (Head Wise), Fee Discount, Fee Adjustment, Add Other Fee (+Bulk), Fees Transfer, Fee Edit/Update open **Fee Receipt** (`v:feereceipt`), where these are done on the child's fee card once the session is started — not the Finance billing tab, whose ledger is not the one Fee Receipt uses. Before Start they are still done in the old ERP. Userwise Collection Report (`q:userwise`) is computed from the accounts rows: per day and login, cash in, cash vouchers out (JV/SV, not bank deposits), remaining; equal to the old page (Swati 20,95,200 / 6,035; admin 31,18,167 / 66,850; Atul 25,640; Shiva Rai 32,600). Receipts printed "Uday Pratap Singh" are shown under "Shiva Rai" because the old report groups by login and that login was renamed. The five setup-day receipts of 27-02-2024 (₹7,800) are before the old Cashbook starts (18-03-2024); pick dates from 18-03-2024 to compare.
- Search Receipt (`q:search`, Session + Receipt No → the receipt and its printed head lines, both ERPs) and Fee Master (`r:` the copied old Fees Summary, read-only). **Open before April 2027:** Fee Receipt only gets fee cards from the old ERP (`start`) or by copying a classmate (`newLedger`). Session 2027-28 has no old ERP, so a fee structure (class × scheme × head × month, the old Fee Master / Fee Copy Session Wise) that creates each child's new-session card, together with Promote Student, must be built before the new session starts.
- Examination-I menu in the old look (27 Oct 2026): classic target `g:<mode>` opens Progress Report on a tab — `entry` (Marks Entry Pre Term / Term / IX / Additional), `extra` (Co-Scholastic, Class Teacher Attendance/Remark), `card` / `final` (Pre Term / Term Progress Card, Progress Card I-VIII / IX), `sheet` / `sheetfinal` (Result Sheet Pre Term / Term, Term1+Term2). New **Result Sheet** tab: the old ERP's own result sheets (register `oldmarks`, copied) shown as they were — every component per subject, total, %, grade, rank, attendance; a class/exam with no old sheet is built from the marks entered here the same way (Final = Term-1 + Term-2 columns, out of 200 per subject). Examination-II/III items (the school used Examination-I) still open the new Results screen.
- Employee register (27 Oct 2026): `employee` (School Office › Staff; Principal writes, Chairman reads) = the old ERP's Employee Master fields; HR menu New/View/Edit Employee open it, New Department / Add Employee Category open Masters (lists Department, Employee category). Teacher logins, timetable, staff attendance and salary stay in their own screens. File 15-Old-ERP-Staff.json: 53 employees (bank account last 4 only), 14 departments, 4 categories. Status is blank: the old list did not say who has left.
- Old-ERP page layout for School Office (27 Oct 2026): when a register is opened from the old-ERP menu (`look=classic`), `renderOld()` in registers.js draws it like the old ERP's own page — heading = the old menu label (`&t=`), two-column form on top (red required labels, 240x30 boxes, dark Submit / Update / Delete), list below with SNo. / Edit and thin black lines. Masters: the menu label picks the list ("Add Religion" → list Religion, column named Religion). Same API, checks and history as before; the new look is unchanged.
- `school/oldlook.js` (27 Oct 2026, loaded after classic.js): old-ERP layouts for app.js screens, used only when `classicOn()`. Student Attendance (classic menu `a:<mode>`): mark (Class / Section / Date / Default Value, P-A-L per student; saved as the same `studAtt` record — `absent` includes L, and `st:{id:'L'}` keeps which were leave), Absentees Report, Attendance Status, Absentees Report II, Attendance Register, Attendance Summary. Older days are fetched with `ensureDate`.
- Old ERP masters and lists (27 Oct 2026): bundle step `{kind:'seed', m, rows}` (Principal, preview first) adds old ERP rows to an ordinary register (not archive/keyed ones); the key is the row's own content, so a second run adds nothing and nothing existing changes. File 14-Old-ERP-Masters.json: religions, castes, occupations, blood groups, documents, 28 routes, 159 account heads, 30 store items, 18 SMS templates, 41 enquiries, 5 vehicles, 5 drivers, student leave. Not seeded on purpose: old expense vouchers / bank deposits (a cash book with only expenses would show a wrong balance — they stay in Old ERP Reports), TCs and sales of children not in the new ERP.

### Daily Teaching academics (27 October 2026)

`school/academics.php|js|css`, `academics_api.php` and the `academics_*` helpers implement the seven steps in `docs/school-academics-plan.md`; see `docs/school-academics-implementation.md` for operation and limits. `ac*` is private to its scoped API, never legacy load/sync. Subject allocations, saved attendance, explicit teacher confirmation, optimistic revisions, parent child projections and the shared homework guard must remain enforced. Page-photo drafts use `scan_api` mode `page`, become Submitted `lplan` days, and need Principal approval before diary preparation. Preserve daily classwork/books/revision through approval and diary saving. Private duty photos use the existing private-media root's `academics/` subdirectory, outside web root; include it in private backups. Tests `academics-01` through `academics-07` plus `academics-flow.php` are discovered by `sab.sh`. No changes to Claude's classic/import/fee/report files belong to this module. A push is not live activation.

### Smart Studio (16 October 2026)

`school/studio.php` is linked for Principal/Teacher/Parent in the existing sidebar/More sheet. It uses `studio_api.php`/`studio_lib.php`, the existing token, and separate `studio*` JSON kinds. Never add these kinds to legacy sync: answer keys, notebook media and private chat must remain class/subject/child scoped. Originals and prepared/checked photos live outside the website root, served only after authentication. AI Vision is optional, explicit transfer confirmation is required in the teacher workflow, and teacher approval is mandatory before scores reach families. Approved notebook scores do not overwrite formal exam marks. WhatsApp requires separate SCHOOL_WA_* configuration, parent opt-in and teacher sending selection. See `COMPLETE_SCHOOL_ERP_PROJECT_SPEC_FOR_AI.md` PART 7 for actual behavior, privacy boundaries, private-media backups and provider setup. Tests: `.github/jaanch/studio-unit.php`, `studio-flow.php` (CI database only).

### Teacher Smart Toolkit (16 October 2026)

`school/toolkit.php` / `toolkit_api.php` / `toolkit_lib.php` provide teacher-reviewed papers, factual bilingual report remarks, accurate board aids, diary preparation and private appreciation. `toolkit_english.js` supplies private classroom phrase practice. Keep all `tool*` records out of legacy sync. `homework_lib.php` enforces the shared class/day 45-minute budget under the Principal row lock in Diary, Learning and Studio writes; unknown legacy times must be estimated, never assumed zero. Tests: `.github/jaanch/toolkit-unit.php`, `toolkit-flow.php`, `toolkit-english.cjs`. See master specification PART 8.

### Teacher Profile Studio and school design (16 October 2026)

Owner explicitly requested bento surfaces, gradients and glass mobile dock for the school; this overrides older no-glass/no-gradient school guidance only. `school/design-2026.css` is a school-only progressive layer; preserve solid fallbacks and reduced-motion support. `faculty.php` / `faculty_api.php` / `faculty_lib.php` implement authenticated self-onboarding for existing teacher accounts, versioned Principal approval, consented public/linked-parent professional bios, credential verification, reconciled CL ledger, private appreciation/reflection and expiring/revocable QR IDs. Hide every `faculty*` kind from legacy sync. Private portraits/signatures are outside web root, served through scoped endpoints. Do not fabricate affiliation, signatory signatures, biometric feeds or attendance streaks. Profile approval checks the existing grid but never rewrites timetable allocations. Next.js component, same-origin adapter and PostgreSQL Prisma schema in `school/next-profile/` are explicitly requested portable source deliverables; live ERP remains PHP/MySQL. Tests: faculty-unit.php, faculty-flow.php, faculty-ui.cjs plus React type and Prisma validation in CI.

### Detailed Fee Department (17 October 2026)

`school/finance.php` + `finance_api.php` / `finance_lib.php` / `finance.js` implement session-scoped immutable bills/events, partial collection, pending/cleared/bounced cheques, concessions, advance/refunds/transfers, private proof, reports and closing. All `fin*` kinds stay OUT of legacy sync / `SCH_KINDS`. Financial writes and legacy migration share the Principal row lock. Legacy `office_api.php` pay/settings/cancel refuse activated detailed accounts; original `acct*` receipts remain. Explicit reviewed migration carries only reconciled remaining balance plus covered months, not fabricated historic receipts. See `docs/school-fee-department.md`; tests finance-unit.php / finance-flow.php / finance-ui.cjs. Preserve private `school-private-finance` outside web root and include it in private backup. A code commit is not live deployment.

## Maakit Jyotish = maakit.in/jyotish (18 Oct 2026, owner decision)

- A separate product "powered by Maakit", like `/school`: free Janam Kundli (North Indian chart, planets, Manglik, Vimshottari dasha), 36-gun Kundli Milan, personalised daily Rashifal (Chandra gochar, Tarabala, Sade Sati) and an AI Jyotishi chat in Hinglish / Hindi / English. It never reads or writes any Maakit table except its own `jy_ai_use`.
- All astrology maths runs on the phone: `jyotish/engine.js` on top of `jyotish/astronomy.min.js` (astronomy-engine 2.1.19, MIT, vendored — no CDN). Sidereal Lahiri ayanamsa (formula, about arc-minute accuracy), whole-sign houses. Profile stays only in the phone's localStorage.
- AI: `jyotish/ai.php` + `ai_lib.php`. Key from config.php `JYOTISH_AI_API_KEY` + `JYOTISH_AI_MODEL`, falling back to `SCHOOL_AI_API_KEY` + `SCHOOL_AI_MODEL` (OpenAI Responses). No key → page shows "AI Jyotishi is starting soon" and everything else works. The reading rules live on the server (`jy_rules`), never sent from the phone.
- Owner's honesty rule for this product: no "guaranteed / 100% real prediction" claims anywhere, timing only as windows, no fear, no selling gemstones or costly remedies. Keep it that way.
- Limit: `JY_DAILY` (20) AI questions per IP per day, counted by a hashed IP+day in `jy_ai_use` (sql/040). No payments yet; if paid reports are added, follow section 2 (money rule) and ask the owner first.
- Interface is English with Hindi labels (owner chose English replies). Tests: `.github/jaanch/jyotish-flow.php`, `jyotish-engine.cjs`.
- V2 (18 Oct 2026, owner: no login yet; "jitne log aaye unka data store ho taaki pata chale log kya search kar rahe hain"):
  - "Today" tab = the tri-layer daily card (`jyotish/daily.js`, plan doc "Maakit Jyotish — Product Design Plan"): 3-tap check-in → state (stays on the phone, never sent) → Chandra-gochar theme → ONE free upaya (27 practices × Hinglish/Hindi/English, ≤10 min, ₹0) + a graha mantra (Shani during Sade Sati/Dhaiya, else alternating weekday lord and antardasha lord). Feeling outranks the chart. No repeat within 3 days. Diya streak: 4 of 7 days = full week, no guilt messages. WhatsApp share has no personal data.
  - Help screen: crisis words (`JY_CRISIS` in ai_lib.php = `CRISIS` in daily.js — keep identical, CI compares them) stop all astrology and show Tele-MANAS 14416 and 112. Server never stores the words, only a count (`crisis`, `help`).
  - Usage log `jy_events` (sql/041) via `jyotish/track.php` (whitelisted kinds) and `ai.php` (every question + auto topic, also when the AI is off). Never stored: name, exact birth date/time, check-in mood. Stored: city, rashi, lagna, nakshatra, birth year, gender, milan score, upaya kind, question text. A notice + "Don't send" opt-out (and `nolog`) and "Delete my data" (`forget` = this phone's rows deleted). Question text 90 days, rows 180 days (`jy_cleanup`). This is notice + opt-out; a lawyer should confirm it for the DPDP Act before heavy promotion.
  - Ankit reads it at `/admin/jyotish.php` (admin only, menu Overview → Jyotish usage): totals, topics, latest questions with topic filter, day by day, places, ages, rashi, upayas done, language.
  - Navagrah Council mode (18 Oct 2026): optional AI style for relationship/situation clarity. The user must tick a consent box before each send. The situation text, optional situation-area/help-goal selections, and only Moon sign/Nakshatra/current dasha summary go to the AI provider; no name, exact birth details, daily check-in or device ID are sent. Council text is never written to `jy_events`, even if general usage sharing is on. Four planetary voices are storytelling lenses, not evidence; no verdict about guilt, motive, diagnosis, remorse, incompatibility or fate may be inferred from a chart. Three reality-check questions must use only events the user reported and must not be leading; if detail is missing, say so. Follow-ups: Rahu (facts), Chandrama (grounding), Shani (boundary). No retaliation, fear, costly remedies, or guaranteed outcomes. CI checks the server rules, no-log behavior, and UI wiring.

### Teacher App (3 November 2026, owner: "chairman sir ka ho gaya, ab teacher ka bhi")

`school/teacher.php|js|css` + `teacher-manifest.json` + `teacher-sw.js` + `img/teacher-*.png` — installable phone app for teachers (Chairman-app style, teal). Tabs: Aaj · Haziri · Diary · Plan · Notes · Result; avatar = leave, holidays, PIN, logout. It saves through the SAME records as the web ERP (`api.php` load/since/sync: `diary`, `studAtt` with `st:{id:'L'}` for leave, `lplan`, `syl`, `leave`), `progress_api.php` (Term-1/Term-2 marks, `extra` for report-card attendance) and `scan_api.php` (new mode `notes`). Unsent changes wait in localStorage (`ta_q_<role><tid>`) and are sent when the internet is back. `arrangementBase`/`monthLoad` are COPIED from app.js — change both together.
`school/teacher_api.php`: `state` (adds the BSA Bhadohi / Basic Shiksha Parishad 2026 holidays once — `TCH_LOCAL_HOLIDAYS`, ids `bsa26-*`; a deleted id or an existing Holiday on that date is never re-added; add the 2027 list there when it is issued), `month` (class register), `holiday` (kind `clsHol` 'date|cls', class teacher / Principal; removes that day's `studAtt`; in SCH_DATE_KINDS and legacy load so app.js shows "Holiday" via `clsHolOn`), `notes`/`note`/`delnote` (kind `tchNote`, prefix `tch` kept OUT of legacy load; parents get shared notes of their child's class in `pdata.notes`, shown under Homework). Web ERP: Teacher/Principal menu "Teacher App" link. Test `.github/jaanch/teacher-flow.php`. Handoff of what is still open: `docs/teacher-app-handoff.md`.

Teacher App follow-up (3 November 2026):
- `teacher_api.php?a=overview` is Principal/Chairman read-only, returns class holiday and chapter note metadata only; never put `tchNote` in legacy load.
- Web ERP `tnotes` fetches the full note only on explicit click, with Principal/Chairman authentication checked on the server.
- `school/teacher-android/` wraps the Teacher PWA; WebChromeClient returns selected or captured photos via FileProvider.
- Teacher photo OCR (syllabus/plan, notes and chapter text) uses same-origin Tesseract.js 5.1.1 with English and Hindi data under `school/vendor/tesseract/`; the APK blocks external websites.
- GitHub Action `teacher-apk.yml` publishes `snmsis-teacher.apk` to release tag `teacher-android-v1`; the owner still must trigger website deployment himself.

Teacher APK website download (3 November 2026): GitHub Action `.github/workflows/teacher-apk-domain.yml` downloads the *released* verified APK and commits it as `school/downloads/snmsis-teacher.apk` (do not rebuild/re-sign). Web ERP Teacher App links to this same-domain file; it becomes live only after Ankit runs the private `update.php` deploy himself. No passwords or private keys are committed.

Teacher App welcome/profile addition (3 November 2026): An optional opening welcome animation appears after a successful load, never during attendance editing; Skip and reduced-motion supported. Aaj has a deterministic rotating original motivational quote. The avatar sheet now shows staff assignments and a device-local resized profile photo; official teacher records and the `ta_q_<role><tid>` offline queue remain untouched. Do not claim the device-local picture syncs between phones.

Teacher App v2 (5 November 2026, owner: "professional banao, English / Hinglish / Hindi, purana boring data entry badlo; teachers ka data safe rahe"):
- Look: school colours (ink blue `#17324D` + marigold `#F2A93B`) via the "Professional look v2" block at the end of `school/teacher.css` (overrides only; older rules kept).
- Languages: `school/teacher-lang.js` (loaded before teacher.js) translates what is drawn inside `#phone`/`#toast` from one word list + patterns; choice in localStorage `ta_lang` (en|hg|hi), header button cycles, picker on login and in the account sheet; dates use `LOC()` (hi-IN for Hindi). teacher.js keeps writing English. Never translate inputs/textareas, names, or `[data-notr]`. When you add an English sentence to teacher.js, add it to WORDS/PATTERNS there.
- Entry patterns: attendance = roll-call cards (tap: Present → Absent → Leave), quick "absent roll no." box, filter chips; marks = one card per student with a progress bar; diary = minute chips, homework date defaults to the NEXT school day, optional fields under "More". Same records as before (`studAtt`, `diary`, progress marks) — no data format changed.
- Unsaved typing is safe: fields with `data-keep` are remembered per screen in localStorage `ta_keep_<role><tid>` (`KEEP`, `keepRestore()` after every render); a save clears only what it saved; logout clears it.
- Result: %, grade, rank, WhatsApp and print only when EVERY subject has marks (AB counts); otherwise "Pending" with the missing subjects.
- Offline open: last server data in IndexedDB `snmsis-teacher`/`kv` key `state` (only for the same login token; deleted on logout); `teacher-sw.js` caches only the app files (network-first), never APIs. Banner says it is an offline copy; queue sends when internet returns, then a fresh load.
- Tests: `.github/browser/teacher-ui.cjs` 15–17 cover drafts surviving refresh, incomplete result not graded, Hindi/Hinglish.

Teacher App v3 — Part 1 (5 November 2026, owner: tab colours like the Chairman app, professional English tab names, attendance with photo + name + %, report at top, calendar for holidays, undo a mistaken submit):
- Tabs: Today · Attendance · Classroom (diary) · Planner · Notes · Results. `TH` in teacher.js gives each tab its own colour; `theme()` sets `--a/--a2/--soft/--tint/--head/--page` and the meta theme-color on every render (Chairman app pattern).
- Attendance: report card (`attReport`, today / this month / session %, children below 75%); segments Mark · Calendar · Register · Not marked. Mark = 3-column photo tiles (`.tile`), tap cycles P → A → L, photo mode lets the class teacher take/choose a child's photo. After Submit a card offers Undo (10 min; puts back the earlier record or deletes the day via queued `del`) and Edit.
- `teacher_api.php`: `photos&cls=` (112 px thumbnails cached as `phoThumb` by image hash), `photo {sid,data}` (class teacher / Principal; same phoImg + phoStu records as Student Master, with `prev`), `attstats&cls=` (session days + each child's absent/leave; month uses India time).
- Queue items may be `{k,r,del:true}`; `flush()` sends them as `del`.
- Planned next parts (owner-approved list, 5 Nov): Classroom (CW/HW suggestions, homework + copy checking), Connect (fee calling with amounts for class teacher only, demand bill, call feedback, 5 message templates, chat), Behaviour tags, Profile (degree, qualification, DOB, photo, edit/auto bio via Faculty Profile), Leave with optional messages, Help & Guide, Coming Soon, Sports-teacher view, story-style opening animation.

Teacher App v3 — Part 2 (5 November 2026, owner: "CW/HW bina suggestion ke mushkil hai", homework + copy checking):
- Classroom tab has two parts: Diary · Check work (`P.m='check'`). Diary cards show tap-to-add sentence chips for Class work and Homework (`PHRASES`, `phraseAdd()` uses the topic box or the next chapter; a homework chip fills 15 minutes when empty; "No homework" clears it). The sentence goes into the box in English and stays editable.
- Check work (`vCheck`): class/subject (own allocations) + date; shows homework that was due that day from any teacher's diary (`hwDate`); per child ✓ done / ½ half / ✗ not done and a copy-checked toggle; absent children are greyed; "not done in 30 days" count; WhatsApp message to parents of children who did not do it.
- Server: `teacher_api.php?a=checks` (teachers of the class / Principal / Chairman read) and `?a=check` (only the subject's teacher via `learn_allowed`, or Principal). Kind `tchChk` key `date|cls|subj` = `{rows:{sid:{hw,cp}}, hw, tid, by, at}`; `tch*` stays out of legacy load. Not yet shown to parents (planned with the Student App).
- Tests: teacher-flow.php (permissions, unknown children dropped, 30-day count, not in legacy load); teacher-ui.cjs 19.

Teacher App opening story (5 November 2026, owner: "jaise Chairman Sir ka app — SNMSIS bahut saari languages mein, colour effect, welcome, thought, logo"):
- `showTeacherWelcome()` in teacher.js now plays the Chairman-style story in 3 layers (owner: "bahut lamba"; `TW_SCENES`, `TW_LANGS`, `twStep()`; CSS `.tw*` at the end of teacher.css — the class name `.lang` is taken by the header language button, so do not reuse chairman.css names): logo + SNMSIS through 14 languages on a moving colour sweep → Welcome + teacher photo + thought → "your day" numbers counting up + Start (about 11 s). Tap right/left = next/back, Skip ends.
- Plays by itself once a day (`ta_intro_day`), any time from My account → Replay welcome. Tests set `ta_intro_day` before login and check the 3-layer story in teacher-ui.cjs step 20.

Teacher App v3 — Part 3: Connect tab (5 November 2026, owner: fee calling for the class teacher with amounts, fee demand bill, call feedback, 5 ready messages, chat):
- Tabs are now Today · Attendance · Classroom · Planner · Results · Connect. Notes moved INSIDE Planner (`planSeg`: Lesson plan / Syllabus / Notes; TAB 'notes' still exists and lights the Planner tab and colour) so a phone keeps six tabs.
- Fee calls (`vFee`, only when `myCT()` is not empty): `teacher_api.php?a=fees&cls=` — CLASS TEACHER of that class or Principal only (`$canClass`); other teachers and the Chairman get 403. Numbers come from `ff_snapshot()` (followup_lib.php), exactly the Chairman app's calling list; paise. `?a=feecall` writes ONE completed `acctCall` (same records the Chairman app/office read, `by` ends "(Teacher App)", `via:'teacher'`) with `OF_OUTCOMES`, `ff_date` (today–7 days), `ff_amount`. Call button = `tel:` then the result sheet opens.
- Demand bill (`billText`): due till this month, old dues, session balance, last receipt; WhatsApp + print. It is a reminder, never a receipt.
- Messages (`vMsg`): Absent · Homework not done · Fee reminder (class teacher only, amount per child) · PTM invitation (also one message to the class group) · Appreciation · Own message; pick children (photo grid) → one WhatsApp link each. Bilingual text.
- Chat (`vChat`): the existing Smart Studio private conversations (`studio_api.php?a=state` / `?a=message`, kind studioMsg, quiet hours 4:30 PM–8 AM). Principal reads them in Smart Studio.
- Tests: teacher-flow.php (fees permissions, feecall), teacher-ui-seed.php adds 3 synthetic fee cards in Class 9th, teacher-ui.cjs 21.

#### Teacher App — 5 Nov 2026 (owner): photo fix, Daily check, Staff chat, fuller Today
- Attendance photos were half black: `teacher_api.php?a=photos` gave the crop offset as the *target* position in `imagecopyresampled`. Fixed; thumbnails are now kept as `phoThumb` `v2|<hash>` so the old broken ones are never used again.
- Attendance → **Daily check**: class teacher marks per child Diary · ID card · Book · Dress for any day up to today (kind `tchKit` `date|cls`, `?a=kit`). Absent children are left out. WhatsApp note to parents for missing items.
- Connect → **Staff chat**: Staff room + one-to-one teacher chats (kind `tchMsg`, never deleted = the record). Principal/Chairman read every chat. Unread count on the Connect tab.
- Today: quick actions, ⭐ Star children + Needs attention (`?a=stars`, last 30 days of homework checks, daily check, attendance), Homework given/due today, My week bar.
- (later, 5 Nov) Attendance → **Students**: class report (averages, record gaps, reading/writing/understanding levels) + every child next to the class average (attendance, homework, daily check, marks of the latest term); tap a child = full report: comparison bars, learning levels, **student record** (diary/ID card given, books, dress, WhatsApp number in record, in WA group — kind `tchRec` `cls|sid`), complaints & good things (kind `tchRemark`, any teacher of the class, writer/Principal deletes), WhatsApp report to parent, print. "Not marked" days moved under Calendar (home banner still opens it).
- Welcome story now plays on **every opening** (like the Chairman app); My account can switch it to once a day. The phone's reduced-motion setting no longer switches it off (owner wants the animation).
- Date-range queries on `r` must end with the next day (`r < tomorrow`), never `'|~'`: in utf8mb4_unicode_ci `~` sorts before digits, so today's rows were silently left out.
- (5 Nov) **Prabhakar Sir's new timetable** (register photos, Classes 1st–10th) is typed into `app.js` as `TT_NOV26`. Web ERP → Timetable → "Prabhakar Sir's new timetable": the Principal checks the name matching, ticks teachers who left, presses Apply → `alloc` + `grid` + class teachers replaced for 1st–10th (PG/LKG/UKG untouched), new teachers added (PIN 1234 at first login), leavers removed (`settings.leftTeachers` keeps their name for old records; `T()` in app.js/teacher.js reads it). 5th bell of 9th/10th is OPTIONAL (owner): 9th = Ankit Tripathi "Science/Mathematics (optional)", 10th = Prabhakar "Mathematics/Science (optional)"; in the Teacher App diary the teacher picks the class + subject actually taken that day (`optOf`/`optPick` in teacher.js) and the diary saves with that class.
- (5 Nov) **Principal mode** in the Teacher App: Principal login shows a Teacher / Principal switch under the greeting (`ta_mode`). Principal mode tabs: Cross-check · Classes · Connect. Cross-check (any day): attendance per class (after the cut-off), diary per bell that is over (`bellsOf(tid,date)`, same rules as `myBells`), daily check per class (`teacher_api.php?a=crosscheck`), homework checks; teachers on leave are left out. Each pending teacher gets a ready Hinglish message → Staff chat DM (record) or WhatsApp; "Remind all" sends each their own list.
- (5 Nov, owner: "class room me attendance small me, homework 6 7 8 9, CW ke hisaab se suggestion, syllabus book + chapter + page, UT-3/UT-4/Annual tick, chapter ka text, jaise attendance cross-check vaise baaki kaam ka bhi, student record teachers ke app me") — **`school/teacher-work.js`** (loaded BEFORE teacher.js; functions + its own state only):
  - Classroom diary card: `attLine()` = the class's attendance in small letters (present/absent names); `qPick()` question-number chips (tap 6,7,8,9 → "Q. 6–9", re-tap updates the same text, optional "Ex 4.1 / Page 34"); `cwIdeas()` homework ideas from the class work typed (next questions, read → words, diagram, chapter text words/questions). `afterRender()` is called at the end of `render()`.
  - Connect → Messages: "Absent" is now **Attendance** (id still `absent`): children come from that day's `studAtt`, absent vs leave text chosen per child (`msgAttPick/msgAttKids/msgAttBox`).
  - Planner → Syllabus (`vSyl` moved here): book name + total chapters → rows Sr · name · from page · to page (`sylAddCard/sylMake/sylRowsSave`); chapters grouped by book; tap a chapter = edit name/book/pages, move, remove; exam chips per chapter + Save (`sylExSave`) and WhatsApp exam syllabus to the class group. `syl` chapters only GAIN optional fields `book`, `pf`, `pt`, `ex` (array of exam ids) — web ERP keeps them (it edits chapter objects in place). Exam ids: standard `ut1 ut2 hy ut3 ut4 ann` (`EXAM_STD`, names from S.exams matched by `examStdId`) + other S.exams for that class (e.g. Pre-Board) by their own id.
  - Chapter text: `teacher_api.php?a=chaptext` (GET list / `full=1` texts — teachers of the class; POST — subject teacher via `learn_allowed` / Principal; empty text deletes). Kind `tchChap` `cls|subj|<16 hex md5 of lower chapter name>` = {chapter, book, text ≤60,000, words, tid, by, at}; `tch*` → never in legacy load, never to parents. Renaming a chapter in the app moves its text. Phone OCR (Tesseract) can read up to 4 pages into the box. Text feeds `cwHwIdeas`, `lpFill` (`chapTopics`: headings → periods) and the paper.
  - Planner → **Paper** (`vPaper/paperMake`): exam → chapters ticked for it → fill in the blanks / true-false / word meanings / short / long questions from the chapter's OWN sentences, its exercise questions and the chapter notes (`tchNote` qa/words); seeded shuffle ("Make again"); editable text + answer key; print. Not saved.
  - **My work check** on Today (`myWorkCard`, not for Principal): `workOf(t,date,X)` = attendance + daily check (class teacher), diary per bell over, homework check (homework due that day in his class/subject and his bell there is over) and `setupOf(t,date)` = lesson plan this week (from Tuesday), syllabus chapters, exam chapters ticked. X from `teacher_api.php?a=crosscheck&days=7` — a TEACHER now gets only his own (daily check of his CT classes, his own `tchChk`); days>1 keys kit as `date|cls`. The Principal cross-check uses the SAME `workOf/setupOf` (setup items shown apart, in the message, not in the pending count) and a Homework checks KPI.
  - Attendance tab for subject teachers: every teacher of a class can open **Students** (read-only record/levels; good things/complaints allowed as before); only class teachers mark attendance. Child report has a **Profile** card (adm, roll, DOB, father, mother, mobile, address) from `student`. Today quick actions: Syllabus · Students · Paper.
  - Parents app home: **Exam syllabus** card (`api.php?a=pdata` → `examSyl`: chapters with `ex`, child's class only; `pExamSyl()` in app.js).
  - Tests: teacher-flow.php (chaptext permissions/legacy load/delete, pdata.examSyl, own crosscheck); teacher-ui.cjs 22–26.

### Old ERP student attendance import (5 Nov 2026, owner: "old ERP se attendance lekar new ERP me, fir Teacher App me show kare")
`school/oldatt.php` (Principal page, token from localStorage `sch_token`) + `school/oldatt_api.php` (`?a=preview|apply`, Principal only, one class per request). Input file = the old ERP Attendance Register (`report_sturegdet1.php`, one POST per class, 01-Apr → today) read in the Principal's logged-in browser: `{source:'schoolerpindia.net', from, to, made, classes:{cls:{days[], kids[{scholar, child, name, codes:'P,A,L,-,S,…'}]}}}` — never committed (children's data). Writes the SAME `studAtt` 'date|cls' record (`absent` incl. L, `st:{id:'L'}`, `by:'Old ERP (schoolerpindia.net)'`, `src:'oldErp'`). A day that already has ANY studAtt row (also a deleted one) is never touched, except rows with `src:'oldErp'`, which are refreshed when the old ERP changed. Days with no P/A/L, Sundays, `cal` holidays and `clsHol` are skipped. Match in the class: Scholar No = `adm` → Child Id = `childId` → exact name, each only when unique. Safe to run again until the old licence ends. Test `.github/jaanch/oldatt-flow.php`.

### Teacher App — School board + holidays (5 Nov 2026, owner: "sabhi class ka ek saath holiday", "summer vacation show nahi ho raha", "total students ki profile, progress graph, notice board — competition, serial wise")
- `teacher_api.php?a=board` (teachers, Principal, Chairman; never parents): every class + child of the session in one pass — attendance % (session / this month / today), homework done % (`tchChk`), daily check % (`tchKit`), latest term marks (`prcMarks`), score = average of what exists (same formulas as `?a=report`); boys/girls only if the student record has `gender`/`sex`.
- `vBoard` (teacher-work.js): Principal mode tab **Board** (PTABS now 4, `.tabs.t4`); teachers open it from Today (`boardCard`, "Board" quick action). Segments: Classes (competition ranking + progress graph), Students (top 15 school-wide), All students (class counts + name search → child report), Teachers (Principal/Chairman only; work done % over 7 days from `workOf` + `crosscheck&days=7`). WhatsApp "notice board" text.
- Holidays: `holRange(c)` sheet — From/To + name; Principal can choose **All classes** → ONE `cal` record {id 'th-…', date, to, title, type:'Holiday', src:'Teacher App'} through the normal sync (`put`), removable from the calendar list (`schHolDel`). Class teacher → `clsHol` per day (Sundays/school holidays skipped). Calendar tiles show short labels (☀ Vac / ❄ Vac / Vac / Hol / Class) and the month's holidays are listed by name under the grid (`holList`).
- Tests: teacher-flow.php (board permissions/counts), teacher-ui.cjs 27.
- Boys / girls (5 Nov 2026): gender lives in the Student Full Record (`regRow` 'studinfo|…', field `gender` Male/Female — same row as Student Master). `?a=board` reads it (`tch_genders`). Principal sets it in Board → All students → "Set boys / girls" (`genView`, `teacher_api.php?a=gender {rows:{sid:'Male'|'Female'}}`; old row → `regHist`, missing row created with the Student Master key).

### Teacher App — easy use (5 Nov 2026, owner: "back button response nahi, slide nahi, dashboard adhoora, logo ko pata nahi kaise use kare — do all")
`school/teacher-ux.js` (loaded AFTER teacher.js; wraps `go()` and `render()`):
- History: every `go()` = `history.pushState({ta,t,p})`; an open SHEET is one more entry. popstate closes the sheet first, then restores TAB/P; at the root entry it goes to Today / Principal Home, and on Home says "Press back again" (the next back closes the APK — `MainActivity.onBackPressed` uses `web.canGoBack()`). Never call `history.back()` inside render except through this file.
- Swipe: left/right on the page = next/previous tab (not on inputs, chips, segments, tiles, calendar, register, graph); pull down at the top = flush + refresh; drag a sheet down = close.
- "← Back" bar on inner screens (`innerTitle`): child report, days not marked, boys/girls, board from Today.
- Header "?" (`openHelp`, text in `HELP` per TAB, Hinglish, `data-notr`) and a one-time guide per phone + login (`openGuide`, localStorage `ta_guide_v1_<role><tid>`; skipped when `navigator.webdriver`, so browser tests are not covered by it).
- Principal mode tabs: **Home** (`vPdash`) · Cross-check · Classes · Board · Connect (`.tabs.t5`; `setMode('principal')` opens Home). Home = students present today, rings (attendance, diary, HW check, daily check from `prinData`), approvals in the app (leave → `put('leave', … status, decidedAt)` exactly like web ERP `decideLeave`; weekly lesson plan → Approve / Send back with feedback like `lpDecide`; daily-teaching plans stay in the web ERP), alerts (teachers pending + Remind all, classes not marked after the cut-off, staff on leave, children absent 3 marked days in a row), board card, quick actions.
- Today: "My work check" (ring) first, then quick actions, numbers, board; the quote moved down.
- Tests: teacher-ui.cjs 27 (5 tabs), 28 (back closes sheet / screen, help, leave approve, swipe).

### Teacher App — every-feature cross-check, arrangement, timetable (5 Nov 2026, owner: "attendance jaisa cross-check sabhi ka, arrangement, timetable edit easy, har feature kyun hai bataye, suggestions")
`school/teacher-ops.js` (loaded AFTER teacher-ux.js):
- Principal Cross-check segments (`P.v`): Teachers (old `vPrin` list) · Attendance (class grid) · Diary (teacher × bell grid from `bellsOf`, tap = read entry, Remind, ✍ Sign → `put('signed','date|tid',{at,by})`) · HW check (homework due that day from diaries via `hwDueFor` vs `crosscheck` chk) · Daily check (class grid) · Lesson plan (week × allocation status; tap = `pdPlan` approve / send back) · Syllabus (chapters done / exam ticks). "Remind" = Staff chat DM (record).
- Staff & arrangement (`go('staff')` → drawn in the 'prin' slot with `P.screen`): tap absent teachers / half day (same `staffAtt[date]` {absent, from, subs} as web ERP `toggleStaff`/`staffFrom`/`setSub`), leave requests, slips from the SAME `arrangementBase` (Auto / choose / '-' nobody), WhatsApp slips, who is free, month duty. `LOADC` cleared on change.
- Timetable (`go('tt')`): class × day × bell grid of `S.grid[c][d][b]` = `S.alloc` index; tap = choose that class's subject-teacher or free; clash = same teacher in another class at that time (warned, confirm); periods planned vs placed. Saves `put('grid','main', grid)`.
- Help: `HELP_WHY` adds "Ye kyun hai?" to every screen's help; own help for arrangement / timetable. Suggestion chips appear under leave reason (`#lvR`) and plan send-back feedback (`#pdFb`).
- Principal Home quick actions: Arrangement · Timetable first; "On leave today" alert links to Arrangement.
- Test teacher-ui.cjs 29.
- (5 Nov, owner: "attendance cross-check achha hai, baaki samajh nahi aa raha — sab usi jaisa"): every Cross-check segment now uses ONE layout `xPage()` — number boxes on top, "Remind all" (each teacher gets their own message, `XR[view]`), then green / yellow / red tiles (`.xc-cls.xc-big`) per class or teacher; tap = details (`xDiaryT` read + ✍ Sign, `xLpT` approve, class screens). Attendance shows classes marked, students present (%), absent / leave, total students; the Teachers segment also has a "Students present" box.
- Cross-check opens on **Attendance**; segment order Attendance · Diary · Teachers · HW check · Daily check · Lesson plan · Syllabus. Teachers = `xTch` tiles (today's pending count per teacher, leave greyed), tap = `xTchT` sheet (pending list, weekly/one-time work folded, Message / WhatsApp). The old long `vPrin` list is no longer shown (`_vPrinOld` kept only as code).

### Teacher App — Chairman-style setup + class levels (6 Nov 2026, owner: "bahut confusion — Chairman app jaisa option setup"; "learning/reading ek baar bulk, phir daily")
`school/teacher-nav.js` (loaded LAST):
- Principal tabs: Home · Cross-check · **Students** (= `vBoard`) · **Staff** (`vStaffHub`: Arrangement · Timetable · Teacher work · Leave) · Connect. Old screens `go('staff')`/`go('tt')` now open the Staff tab. In Principal mode the screens att/diary/plan/notes/res stay reachable (tiles, search, menu) without being tabs.
- Header ☰ = `openMenu()`: every feature grouped Daily · Weekly · Exams · Students · Parents & staff · Principal, one line each. Header search (Home / Principal Home / Students): name, father, mobile, adm. no → child report (teachers: only their classes).
- Attendance → **Levels** (`vBulk`, class teacher / Principal): one field at a time for the whole class — learning levels (reading, writing, understanding, speaking, behaviour: 1–4) or student record (diary, ID, books, dress, WhatsApp no., WA group: yes/no); "All: …" buttons; Save → `teacher_api.php?a=recbulk {cls, rows}` (merges into `tchRec`, other fields kept). Every change of levels (bulk or one child) is kept in `tchRec.lvHist` [{d, l}] (last 24, one per day).
- Tests: teacher-flow.php (recbulk), teacher-ui.cjs 30.

### Teacher App — special day, teacher change, student log (6 Nov 2026, owner: "aaj 3 bell ke baad competition", "Ritu Ma'am ka sara bell Rati Ma'am, EVS Palak Srivastava", "jo bataya sab kar dijiye")
`school/teacher-more.js` (loaded after teacher-nav.js):
- **Special day** (`spDay`, Principal Home quick action / menu, `go('spday')`): `cal` {id 'act-…', type:'Activity', date, fromBell (bell index from which there are no classes; 0 = whole day), classes[] (empty = all), title}. teacher.js `actOn`/`actBlocks` remove those bells from `bellsOf`, `busyAt` and the arrangement need list, so diary, My work, cross-check and arrangement skip them. Banner `actBanner` on Today + Principal Home. app.js ignores type 'Activity' except as an event.
- **Staff → Teachers** (`vTeam`): Replace a teacher (`repOpen`/`repApply`): chosen allocations `alloc[i].t` → existing or NEW teacher (`newTid` from initials; `put('teacher')`, first PIN 1234), optional class-teacher move (`classes.ct`), optional "has left" (`settings.leftTeachers[tid]=name` + `putDel('teacher')`). Clashes of the new teacher are listed before confirming. Add a teacher (`addTeacherOpen`).
- **Student log** (`teacher_api.php` `log` / `logbulk` / `dellog`, kind `tchLog`, never legacy load / parents): parent contact (id 'c…', any teacher of the class, writer/Principal deletes), PTM attendance (key 'ptm|date|cls|sid', class teacher / Principal), activity / competition (key 'act|date|cls|sid|md5(title)[0,8]', pos part|1|2|3, any teacher of the class). `?a=report` returns `logs`. Child report card `stuMore`; class-wise entry in Attendance → Levels → PTM / Competition (`vBulkLog`).
- Tests: teacher-flow.php (log permissions, PTM, competition, report), teacher-ui.cjs 31.
- (6 Nov) Timetable box sheet (`ttPick`): "Only <day>" / "Every day (Mon–Sat)" (`ttAll`), and "+ Another subject or teacher" (`ttAdd`): any subject + existing or NEW teacher → reuses or appends an `alloc` {c,s,t,n} and places it; `ttSet(c,d,b,i,all)` raises `alloc[i].n` to the number of periods placed. Test teacher-ui.cjs 32.

### Competition (6 Nov 2026, owner: Rangoli + Diya making for PG–UKG, 1st–5th, 6th–10th; children's teams; certificates)
- `teacher_api.php?a=comp` GET = events + entries; POST `op:'event'` (Principal: title, date, cats[], secs[{name, classes[]}]), `op:'entry'` (team or single child of ONE class; section from the class), `op:'pos'` (1/2/3 or ''), `op:'del'` (writer / Principal). Kind `tchComp` ('ev|id', 'en|ev|id'); every entry also writes the children's `tchLog` 'act' (title "<event> — <cat>"). UI and certificates are NOT built yet — waiting for the owner's answers (who makes teams; names on the certificate).
- Teacher APK v1.1: `SNMSISFiles.shareImage(filename, base64png)` shares a PNG through Android's share sheet (cache/share via the existing FileProvider). Teachers must install the new APK for it.
- Photo: `op:'photo'` (ev, id, data = JPEG data URL ≤ 700 KB, made ~1100px in the browser) is stored separately as `tchComp ph|<ev>|<id>`; the list never carries photo data, fetch one with GET `&ph=<ev>|<id>`. Re-saving an entry with `op:'entry'` drops its `photo` mark — positions (`op:'pos'`) keep it.
- Screen: `teacher-comp.js` (loaded LAST) → tab `comp` (☰ Students → Competition, Home quick action for teachers and Principal). No event → the Principal sees a one-tap "Create competition" card with the owner's defaults (Rangoli, Diya making; PG–UKG / 1st–5th / 6th–10th). Segments: competition, then section. "+ Team" (name + children of one class) / "+ Single child" (each child its own entry). 🥇🥈🥉 chips set the position. 🎓 Certificate draws a 1600×1130 PNG on a canvas (logo, school, Achievement for 1–3 else Participation, name, members, class, section, date, rangoli photo, Class Teacher + Principal names) → Share (APK bridge, else Web Share, else Download) / Print. Teams: one team certificate + one per child. "All certificates" prints the whole section.
- Certificate design v2 (owner, 6 Nov 2026: "old version lag raha hai, competition se related kuchh nahi"): left colour panel = logo + school, the competition itself (the team's real photo, else a drawn rangoli mandala or diyas — `cMandala`/`cDiya`), competition name + section, position ribbon (1st/2nd/3rd or PARTICIPANT); right = marigold toran, CERTIFICATE + ribbon, name in script, reason, class/team, event chip; SMALL signatures with a green "✔ Digitally signed" chip and a small seal. Diya theme = orange, everything else = purple/pink. Fonts: Poppins (already in school/fonts) + Great Vibes.
- Certificate look (owner, 6 Nov 2026: "online school stamp, digital sign"): Class Teacher and Principal names in a script font (`school/fonts/great-vibes.woff2`, OFL, from @fontsource/great-vibes 5.0.12) with "Digitally signed · date", a blue round school seal (school name on the ring, BHADOHI, year) in the middle, and a stable certificate number `SNMSIS/<year>/<hash of entry + child>`. There is no online verify page yet — do not print a "verify at" line until one exists.
- Installed Teacher App 1.0 (no `shareImage`, outside links blocked): the owner does NOT want teachers to download a new app, so `oldApp()` shows one button that opens the certificate full screen (`#certFull`) for a phone screenshot; printing is done by the Principal from a computer ("All certificates"). Keep this path working.
- Dashboard card `compCard()` (owner: "teacher hi group banayenge — dashboard mein add karo"): wraps `vHome` and `vPdash` (teacher-comp.js is loaded last). Shown from 2 days before to 3 days after the event; teacher sees only their classes, Principal (in Principal mode) all classes with "Abhi team nahi bani: …". The list refreshes when Home/Competition opens if older than a minute.
- Certificate sheet = 3 steps (owner: "share kahan, kisko, message, story par motivation"): 1 send the certificate; 2 parent message per child (`certMsg`, Hinglish, teacher's name + school; WhatsApp button only when not the installed app 1.0, which blocks outside links — Copy always); 3 WhatsApp Status: `certStory` makes a 1080×1920 story picture (certificate + name + position + line) and `certCaps` gives 3 ready captions with Copy.
- Team / child picker hides children who are absent or on leave on the competition date (`attOf(event.date, cls).absent`); a "Dikhao" chip shows them again (attendance can be wrong). No attendance yet → everyone shows with a note. The server does not block absent children.
- Signatures (owner: "Principal sir sign kaise karenge"): ✍️ Mera sign (Principal dashboard card, ☰ menu, Competition page) → finger sign pad → trimmed transparent PNG → `op:'sign'` stored as `tchComp sg|<tid>` (Principal = `P`; empty data removes). GET `&sg=1` lists them. Certificates draw the saved sign for the Class Teacher (class `ct`) and Principal, else the name in script.
- Festival wishes (owner: Dhanteras story): `FEST` in teacher-comp.js holds verified dates (Diwali 2026 week; add next year's) plus calendar Holidays of today/tomorrow that are real festivals. 🪔 card on teacher Home and Principal dashboard → `festStory` 1080×1920 picture (logo, HAPPY <name>, diyas, wish line, signed by teacher or "Principal, Teachers & Staff") + Copy wish message.
- "Naya kya hai" helper (owner: a bot that tells everyone about new changes): `NEWS_VER` + `NEWS` steps; opens once per phone when the version changes, again from ☰ or "🤖 Kaise karein?". **When you ship a feature teachers must learn, bump `NEWS_VER` and rewrite `NEWS`.** UI tests set `ta_news` so it does not cover the screen.
- Two photos per entry (owner, 6 Nov 2026): `op:'photo'` with `kind:'w'` = the rangoli / diya (`pr|ev|id`, entry.photoW), otherwise the team photo (`ph|ev|id`, entry.photo — the photos teachers added first were team photos). GET `&ph=<ev>|<id>&k=w` for the work photo. Certificate: work photo big + team photo small in the left panel; a row of the children's attendance photos (`?a=photos`) above the signatures, the certificate's own child bigger with a gold ring, initials when no photo.
- Activity Calendar (owner, 6 Nov 2026: "kaun class mein kaun activity kab — educational, PG to 10th, syllabus se"): `school/teacher-plan.js` (loaded after teacher-comp.js), tab `acts` (☰ Students → Activity Calendar), 📅 card on teacher Home and Principal dashboard for the next 12 days. `ACTS` = fixed national/world days only `[MM-DD, title, why, subject, PG–UKG, 1st–5th, 6th–10th, extra step]` — movable festivals come from the school calendar. Shows the newest diary topic of that subject in the teacher's classes ("Abhi syllabus mein"), a staff-notice copy, Mitra steps (`actMitra`), and for the Principal a one-tap competition.
- Tests: teacher-flow "competition" block; UI step 33. The UI seed empties `tchComp`.

### Coordinator (6 Nov 2026, owner: "coordinator ma'am ko kaam do, kaam se pata chale layak hain ya nahi; jo teacher pasand nahi use target na kar paaye; ghar se bhi kaam")
- `school/teacher-coord.js` (loaded after teacher-plan.js), tab `coord`; API `teacher_api.php?a=coord`, kind `tchCoord`: `c|<tid>` assignment (Principal: ☰ Principal → Coordinator, or the dashboard card) · `cc|<id>` copy check · `cp|<id>|<i>` its photos (own POST each, ≤380 KB) · `vf|<id>` blind re-check · `dc|<date>|<tid>` diary marks · `rd|<YYYY-MM>|<cls>` reading levels (1 Akshar … 5 Dhaarapravaah) · `ws|<id>` worksheet · `sv|<date>` thought of the day (shown on everyone's Home).
- Fairness rules (keep them): the app picks whom to check (`coPairs`: teacher × subject of her classes, least checked in 30 days first) and which 5 children (`coKids`, seeded by the date); every copy needs 6 ✓/✕ points + a photo; "kya achha tha" is required; each check creates one blind re-check (`vf`) for a third teacher who never sees her marks (the GET strips `want`); the checked teacher replies 👍 / ✋ and the Principal decides; the weekly report card (`coStats`) shows targets `CO_TGT` vs done, re-check match %, disputes and how many the teacher won.
- Visibility: copy checks only to the Principal, the coordinator who made them and the checked teacher; reading and diary marks only to coordinators and the Principal. The coordinator is still a teacher login — what the Teacher App already shows a teacher (e.g. students of her classes) is unchanged.
- Tests: teacher-flow "coordinator" block; UI step 35.

### Public certificate page (6 Nov 2026, owner: "certificate bachchon tak nahi pahuncha — ek link do, search karke download / share")
- `school/cert.php` (+ `cert.js`, `cert.css`) — public, read only, no login (owner, 6 Nov 2026 second ask: "search box do, baaki images aur certificate dikhao, naam / mobile se search"): opening animation, one search box (name filters instantly; a 10-digit number asks `cert_api.php?a=find` for that parent's children), class chips, a gallery of the competition photos, and every child's certificate drawn on tap → share (Web Share with "I achieved this!" text + link) / download / WhatsApp.
- API `cert_api.php`: `a=all` (entries, children names + class, signs — never phone numbers), `a=ph` (team / work photo), `a=kid` (attendance thumbnail, only for children in a competition), `a=find` POST (mobile → ids, 25 / hour / IP). Positions only after the Principal submitted that result (`ev.res`).
- Certificate drawing now lives in `school/cert-draw.js` (certPNG, certStory, cMandala, cDiya, cToran, certNo …), loaded by teacher.php before teacher-comp.js and by cert.php. Change the certificate design there only — both places use it.
- Teacher App: Competition page "🔗 Parents ke liye link" copies a ready WhatsApp message with the link.

### Astha Ma'am — Exam Taiyari ebooks (11 November 2026)

Owner: "astha maam ko padne keliye add kar dijiye taaki vo study karke apna exam de". Static pages in
`school/padhai/` (index, `real-analysis.html` exam 25 Nov 2026, `hydrodynamics.html` exam 28 Nov 2026,
`padhai.css`, `padhai.js`, KaTeX 0.16.11 bundled in `padhai/katex/` with woff2 fonts only, MIT licence kept).
`school/teacher-study.js` (loaded last in `teacher.php`) adds ☰ Menu → "Meri padhai" and a countdown card on
Home, shown ONLY to a teacher login (role teacher) whose own name matches astha/aastha — not the Principal, not
other teachers (owner, 11 Nov 2026). The menu group is synced into MENU before every render; never add it permanently. No school data is read
or written; "padh liya" ticks are localStorage inside padhai/. `teacher-sw.js` caches `padhai/` network-first
so the books open without internet after one visit. The card hides itself after 28 Nov 2026.
Rewrite 11 Nov 2026 (owner: "professional pattern, poora likho, last exam ke paper solution ke saath"): both books now
follow Definition → Theorem → full Proof → Solved example, with an exam-pattern section, and `model-paper-ra.html` /
`model-paper-hd.html` (75 marks, Sections A/B/C, full solutions). The university is unknown, so these are clearly
labelled PRACTICE papers on the typical UP-university pattern — never present them as real past papers; add real
papers only from photos the owner sends.

### Staff leave policy — automatic (12 Nov 2026, owner: "long term solution — sab automated karo, kisi ki jarurat na pade; term and condition add karo")
- `school/leavepolicy_lib.php` holds the rules (defaults `LP_DEFAULT`, overridden by record `tchPolicy/main`; Principal edits in Teacher App → Staff → Leave → "Leave rules"; any change bumps `ver` and every teacher must accept again). Rules text for teachers = `lp_rules()` (Hinglish) — change the text there only.
- `api.php` sync: a teacher's NEW `leave` (status Pending) goes through `lp_on_leave()` — stamps `appliedAt`, `late` (on time = from > today, or today before `noticeHour`, default 07:00) and, when on time and ≤ `autoDays` (default 2) days, sets `status:'Approved'`, `auto:true`, `decidedBy:'Auto (leave policy)'`. Arrangement then works by itself (it already counts approved leave). Longer leave waits; late leave stays Pending + `late`. The Principal can still approve/reject as before. A teacher still cannot send `Approved` herself (`sch_can_write`).
- Salary (`salary_lib.php sal_calc`): paid leave covers approved leave + half days only; `auto.absent` (Staff Attendance absent with no approved leave) = `unapproved`, ALWAYS cut; zero absence (auto, not office-typed) adds `autoBonus` = policy bonus (default ₹300) into `bonus`. Office-typed absent days (`manualAbsent`) keep the old rule, no auto bonus. app.js salary card/slip show the auto bonus separately and the Adjust "Bonus" box holds only the manual part (`bonus − autoBonus`). Paid months stay frozen.
- Teacher App `school/teacher-policy.js` (loaded last in teacher.php): one-time blocking "I agree" screen for teachers (`teacher_api.php?a=policy` / `accept` → kind `tchAccept`, r = tid, keeps version + time + the rules text); leave form note + "Read rules"; Principal mode Staff → Leave adds the month report (`?a=leavereport&ym=`: leave, half day, no permission, late asks, bonus, rules accepted, warning after `warnAfter` days) + rule settings + "Print rules" (page with signature lines). Chairman app Staff tab shows the same report (`leaveRep()` in chairman.js).
- Kinds `tchAccept` / `tchPolicy` start with `tch` so they never reach the legacy load. The automation needs absent teachers marked in Staff Attendance (one tap, Teacher App → Staff → Arrangement); unmarked days count as present (and earn the bonus).
- Owner correction (12 Nov 2026, same day: "teachers pareshan kar rahe hain aur unke liye service de rahe ho"): auto-approve is OFF by default (`autoDays` 0, `ver` 2) — every leave waits for the Principal; the strict parts (late flag, no-permission cut, report, rules) stay. Do not switch auto-approve on by default again.
- Staff rule book v3 (owner, 12 Nov 2026 noon — "ekdam professional, confusion na ho, hard language"): `lp_rules()` is now 16 numbered formal-English rules (LEAVE / SALARY / DISCIPLINE / CONDUCT / RESULTS / REVIEW). The server (`lp_on_leave`) REJECTS by itself, with `rejectReason`: any date on Monday or Saturday (`LP_NO_LEAVE_DAYS`), any programme day (calendar Exam / Event / PTM / Activity, or an exam — `lp_program_days`), an emergency request (less than `noticeDays`=2 days ahead) after `noticeHour` on the same day or beyond `emergency`=1 a month. Salary: total leave in the month > `maxLeave`=4 → paid only for days worked = gross ÷ days of the month × (working days − absence) (`workedOnly`, `offCut`). Conduct, English-only, uniform and "80% of students above 75%" are rules in the text (not enforced by code). The Teacher App blocks Monday/Saturday dates before sending and shows `rejectReason` under the leave.
- Rule book v4 (owner, 12 Nov 2026): two WORK rules (all daily work in the Teacher App the same day — not in the app = not done; other duties compulsory) and REVIEW = evaluation, increment and continuation depend on the app work record and student growth. The Teacher App leave report shows "App work 7d" from `teacherRanks()` (same as Staff → Work).
- Tests: `.github/jaanch/leavepolicy-flow.php`, `salary-flow.php` (bonus + unapproved + worked-only), teacher-ui.cjs step 26 (accept screen); teacher-ui-seed.php pre-accepts for every seeded teacher except MA.

### Leave assistant + Staff attendance for all staff (12 Nov 2026, owner: "bot add kardo — reason de, bot leave likh de, uske according arrangement ho jaye; sabhi staff ka attendance bulk me — driver, Dai Parwati, watchman Hanuman, PRO + transport incharge Shivam Tiwari, Shubh Upadhyay homework share")
- Teacher App (`teacher-policy.js`, second block): Today tab card "Need leave? → Apply for leave" (`lpBot`) — dates, reason chips or own words (Hindi/Hinglish/English keyword guess `KW`), "Write my application" builds a formal letter (editable) → `leave` record gets `letter` (≤3000 chars) besides `reason`. Before sending it checks the staff rules on the phone (Monday/Saturday, programme days from `S.cal`, emergency limit / 7 a.m., >maxLeave warning) and shows how many periods will go to arrangement (`bellsOf`). The server still decides (`lp_on_leave`). Principal mode Staff → Leave lists the full applications; Staff hub has a new "Staff attendance" segment (iframe of `staffatt.php?embed=1`). The old My account leave form is kept.
- `school/staffatt.php|js` + `staffatt_api.php`: one month grid for ALL active staff (teachers from `teacher`, non-teaching from Staff Salary `salStaff x…`), tap P → A → ½, tap a date = whole day, Save once; CSV download/upload (ID, Name, Role, 01…31; matched by ID else name). Principal + Accountant save, Chairman views. Teachers write the SAME `staffAtt[date]` ({absent, from{tid:4} for half day}, `subs` kept) so arrangement/cross-check/salary follow; non-teaching write `salAtt[date]` {a:[ids], h:[ids]} (`sal` prefix, never in the normal load). Sunday/holiday/future dates are skipped on the server. Linked from web ERP Staff Salary ("Staff attendance") and the Teacher App Staff hub.
- Salary: non-teaching auto absence = `sal_nt_days()` from `salAtt` (counted as leave, covered by paid leave; `nonTeaching` flag → no teacher bonus, no worked-only rule); months with no `salAtt` keep the office-typed days. 
- Live data added the same day (Principal token, Staff Salary): Babulal Mishra, Arvind Kumar Rai (Gama), Rinku Tiwari, Shailesh, Tara Shankar Rai, Shashikant Tiwari (Kallu), Mangru, Parwati (Dai), Hanuman (Watchman), Shivam Tiwari (PRO & Transport Incharge), Shubh Upadhyay (Homework Share & Attendance) — salaries not set yet.
- Test: `.github/jaanch/staffatt-flow.php`.

### Data Entry login + "Who entered what" (12 Nov 2026, owner: "non teaching me add kardo data entry se related, aur show kare kaun sa data kisne add kiya hai")
- New role `dataentry` (uid `dataentry`, name `settings.dataentryName`, default Shubh Upadhyay; PIN 1234 first, then own; Principal resets in ERP → Settings → Logins, which also links the page). It is in `SCH_NO_LOAD` — no whole-school load, no sync writes. It works only through `school/dataentry.php|js` (own PIN login) + `dataentry_api.php`: `day` (classes, children, which classes the class teacher did not mark), `att` (writes the SAME `studAtt` record/format as the Teacher App, `by` = "<name> (Data Entry)", logged as entered/corrected by Data Entry; no holidays / class holidays / future / older than 120 days), `homework` (all classes' diary homework of a day → copy / WhatsApp text per class); plus Staff attendance (`staffatt_api.php` allows `dataentry`). Not added to the ERP login screen or app.js NAV on purpose (app.js views assume principal/teacher).
- `school/entrylog.php` + `entrylog_api.php` (Principal / Chairman, read-only): every `sch_records` row saved in the period with WHO saved it last (`by_uid` → name) and WHEN (`ver` ms, India time — not `updated_at`, which follows the DB server zone), plain-word kind labels (`EL_KINDS`), counts per person, filter by person / kind; salary kinds hidden from the Chairman; noisy internal kinds skipped (`EL_SKIP`). Linked from ERP → Activity Log ("Who entered what") and Teacher App Staff → Staff attendance.
- Day / Month report (owner, 12 Nov 2026: "class total, present, absent, percentage — day ke according"): Student attendance tab has Day (totals + per-class table: total, present, absent, leave, %, marked by; totals count marked classes only) and Month day-by-day (`dataentry_api.php?a=month&ym=`: classes marked x/y, total, present, absent, leave, %; tap a day → that day).
- Test: `.github/jaanch/dataentry-flow.php`.

### Salary app — Manager + Chairman ONLY (12 Nov 2026, owner: "manager ke liye app banao salary se related — bas manager, chairman sir dekh payen, aur koi nahi")
- This OVERRIDES the older "Staff salary (18 Oct 2026)" access rules: salary is no longer open to the Principal or the Accountant. New role `manager` (uid `manager`, name `settings.managerName`, set by the Chairman; in `SCH_NO_LOAD`). `salary_api.php`: `sheet` / `summary` = Manager + Chairman; `staff` / `adjust` / `pay` / `unpay` = Manager only (`can.edit`); `managername` = Chairman; `mine` = teacher's own paid slips (unchanged). `api.php login`: the Manager has NO first-time 1234 (`$valid = false`) — the Chairman must set the PIN first. `api.php setpin`: ONLY the Chairman sets / resets the Manager's PIN — the Principal is refused (so the Principal cannot open salary through the Manager login).
- `school/manager.php|js` + `manager-manifest.json` + `manager-sw.js` + `img/manager-*.png`: installable Salary app (green). Own token key `sal_token` (never mixes with the ERP login on a shared phone); login Manager / Chairman. Month sheet with totals, To pay / Paid / Not set filters, set salary, add staff, adjust, pay, reopen, slip and register print, Staff attendance tab (`staffatt.php?embed=1&tk=sal` — staffatt.js reads `sal_token` when `tk=sal`; `staffatt_api.php` allows `manager`). Chairman = view only + "Manager login" (name, PIN). Nothing cached offline.
- ERP: `salary` removed from Principal and Accountant menus; `vSalary` shows `salaryMovedCard()` (link to the Salary app) for anyone but a teacher / Chairman; Admin dashboard salary tiles only for the Chairman (`loadSalSum`); profile salary card and `profile_api.php?a=teacher` salary only for the Chairman. Chairman app Staff tab links the Salary app. Old-ERP menu salary items still point at `v:salary` (they show the note).
- Inside the apps (owner, 12 Nov 2026: "app me kyu nahi de rahe — banao sab"): Chairman app Staff tab `salCard()` — "Open Salary app" (`manager.php?from=ch` copies the Chairman app's `sch_token` into `sal_token`, flag `sal_shared`; logging out there only forgets it, never ends the Chairman app session; a non-Chairman token falls back to the login) and "Manager login — name and PIN" (`managername` + `setpin uid manager`). ERP login → Staff → "Who are you?" lists Data Entry and Manager (Salary app); choosing them opens `dataentry.php` / `manager.php`.
- Known gap (told to owner): the Principal can still reset the CHAIRMAN's PIN (old rule) — so strictly the Principal could reach salary that way; lock it if the owner asks.
- Tests: `salary-flow.php` (roles, Manager PIN by Chairman only, Chairman names the Manager), `profile-flow.php`.

### Android apps for Data Entry and Salary (12 Nov 2026, owner: "app chahiye")
- `school/dataentry-android/` (com.maakit.snmsis.dataentry → dataentry.php, navy, icon `img/dataentry-512.png`) and `school/salary-android/` (com.maakit.snmsis.salary → manager.php, green, icon `img/manager-512.png`) are copies of the Chairman wrapper (`school/android/`) — same trusted-origin rules, CSV save bridge — plus a WebChromeClient file chooser (CSV upload in Staff attendance). Built by `.github/workflows/dataentry-apk.yml` / `salary-apk.yml` with debug signing; releases `dataentry-android-v1/snmsis-dataentry.apk`, `salary-android-v1/snmsis-salary.apk`. Download links: ERP Settings → Logins (Data Entry), Chairman app → Staff → Manager login (Salary app), and the login screens of dataentry.php / manager.php (hidden inside the app). Printing slips/register works from a browser, not inside the WebView (manager.js says so).

### Children's Day Prayagraj Tour page (12 Nov 2026, owner: "jaise Diwali diya competition ka banaya tha waise tour ka bhi banaiye")
- `school/tour.php` + `tour.css` + `tour.js`: public page in the `cert.php` style — 3-scene opening story (logo + SNMSIS in many languages → Children's Day → bus "Chalo Prayagraj!"), hero with date / classes / place and a live countdown to Sat 14 Nov 2026 08:00 IST, the 4 places (Allahabad Museum, Hathi Park, Khusro Bagh, All Saints Cathedral) with OUR OWN inline-SVG drawings, learn / what to bring / entry note, register-with-class-teacher CTA, WhatsApp share text, OG image `img/tour-og.jpg` (drawn). Strict CSP (no inline styles — use classes).
- The earlier `tour-prayagraj-14-nov-2026.html` (made by the other AI, hot-linked third-party photos from MNM Travels / Airial / Incredible India / Club Mahindra) is now a small redirect to `tour.php` keeping the same OG preview, so links already shared still work. Do not bring back other websites' photos.
- Page setup fix (12 Nov 2026 evening, owner: "setup nahi ho raha — edit karo, image mat badlo"): the destination deck was a full-screen inner scroll box (cards scrolled again inside it) — the page got stuck on phones. The LAST block of `tour.css` turns it into a normal list (all 4 places, page scrolls normally). Hathi Park (no free photo) shows our SVG drawing. The photo system (`tour.php?photo=`, Wikimedia Commons cached in `img/tour/`) is unchanged.

# Children's Day Prayagraj Tour page — photographs (12 Nov 2026)
- Wikimedia Commons CC BY-SA/CC0 photos are resized to 1200px JPG below 250KB and cached on first image request in `school/img/tour/` on hosting; Hathi Park keeps its original SVG until a verified photo is available.
- Author, license, Wikimedia Commons links and resize attribution are shown below the place photos and inside gallery captions in `school/tour.php`.

### Data Entry — Diary & Kit register + staff who left (12 Nov 2026, owner: "dairy kitne bacho ka aya hai kitne le chuke hain, same id card, dress, book — check box jaisa"; "Akash Tiwari, Amisha Pandey Ma'am, Brijesh Kumar Yadav, Shiva Rai Ma'am oct tak working me the — attendance add kariye")
- Data Entry page (`dataentry.php|js`) new tab **Diary & Kit**: `dataentry_api.php?a=kit` (classes, children, what each has got this session) and `?a=kitsave {cls, set:{sid:{diary|idcard|dress|books: bool}}}`. Record `regKit[session|sid]` = `{items:{diary:{on:date, by:name}}, cls}` (`reg` prefix → never in the normal load). Overview: given / total and "left" per item, class by class; class view: tick boxes per child, tick-all per item, "not given" filter and names list; date + name kept per tick; logged (`Diary / ID / Dress / Books`). Data Entry + Principal only. Shown in Who entered what.
- Staff who left: `salStaff[id].until` = last working day. `staffatt_api.php sa_staff($ym)` shows such staff only for months up to that month (own group "Left the school" in `staffatt.js`; days after it show "–" and are refused on save). A left teacher (`settings.leftTeachers`) with `salStaff['t:tid'].until` comes back under the old tid, so `staffAtt` keeps matching. `sal_sheet` skips them after that month; `salary_api.php staff` keeps `until`.
- One-time seed `sa_seed_former()` (flag `salSeed/former-2026-10`, runs on the first non-Chairman month open, written as uid `system`): Akash Tiwari (Accountant), Amisha Pandey Ma'am, Brijesh Kumar Yadav (Teacher), Shiva Rai Ma'am (Reception), till 31 Oct 2026. A teacher / staff / left teacher with the same name (Ma'am/Sir ignored; "Brijesh Yadav" = "Brijesh Kumar Yadav") gets `until`; otherwise an inactive non-teaching entry is made. Tests: `dataentry-flow.php`, `staffatt-flow.php` (the main part pre-sets the flag).
- Staff came on a holiday / Sunday (13 Nov 2026, owner: "2,3,6,8,10,13 ko school me teachers aaye hain but entry ke liye show nahi kar raha"): in `staffatt.php` a grey (holiday / Sunday, not future) date header is tappable → `staffatt_api.php ?a=open {date, on}` writes `salOpen[date]` {by, at, title} (Principal / Accountant / Data Entry / Manager; Chairman views). `sal_workdays()` adds open dates, so for STAFF it is a working day everywhere (grid, save, salary per-day rate, leave rules); the school calendar `cal`, bells and student attendance are not changed. Opened days are listed above the grid with ✕ to make them a holiday again. Test: `staffatt-flow.php`.

### Fee demand bill for parents in the Chairman + Salary apps (13 Nov 2026, owner: "jo demand bill format banaya, manager aur chairman ke app me add kar dijiye, jisse wo parents ko share kar paaye")
- `school/demandbill_api.php` (Chairman, Manager, Principal, Accountant; read-only): `list` (every active child + payable till this month), `bill&sid=` (child + siblings by the same 10-digit mobile, current session from settings). Numbers from `fr_dues()` exactly like Fee Reports; Paid per head = receipt lines of that head spread over the months the line names; settled minus paid = Concession; transport/hostel rows flagged; "payable till" = this month (+ old due). Opening a bill is logged.
- `school/demandbill.js` draws the 12 Nov PDF design on a canvas (header, family total, details, 6 summary boxes, month table — fee rows yellow / transport blue / later months grey, "Total due till <month>" line, receipts, note, signs) and gives: Share bill picture (Web Share with files; falls back to download — inside the Android WebView apps picture sharing is not possible, use the text), WhatsApp message (parent's number + amounts), Download, Print. `DemandBill.picker(token, mountId)` = search list.
- Chairman app: Fees → "Demand bill" tab (`billCard`) + "Demand bill" button on every student profile. Salary app: "📄 Fee demand bill" tab (`segs()` now shown on every view). Both pages load `demandbill.js`.
- Test: `.github/jaanch/demandbill-flow.php`.

### Manager app — Fee Receipt, Cash Book (expense / income / opening / closing) and Tour fee (13 Nov 2026, owner: "manager app me fee receipt karne ka, expense entry, opening aur tour ka bhi fee lene ka format add kariye")
- `manager.js`: section bar Salary · Fee Receipt · Cash Book · Tour fee (`mg_sec` in localStorage). Fee Receipt = `feecollect.php?embed=1&tk=sal` (feecollect.js reads `sal_token` when `tk=sal`; `feecollect_api.php` now lets `manager` collect like the Accountant — same receipt series). Cash Book / Tour fee = `cashdesk.php?embed=1&tk=sal&tab=day|tour`.
- `school/cashdesk.php|js` + `cashdesk_api.php` (Manager, Principal, Accountant write; Chairman views). Day book: opening cash (everything before the day) → every entry of the day → in / out → closing; Month day by day; entries = `fr_account_rows()` — moved from `feereports_api.php ?a=accounts` into `feereports_lib.php` so both show the SAME money (fee receipts of both ERPs, old copied cashbook, School Office Cash Book). New entries are ordinary School Office **Cash Book** rows (`regRow cashbook|id`, paise, voucher `VCH/<ses>/0001` from `regSeq cashbook|<ses>`): expense (heads = defaults + Expense heads of Account Heads), other income, opening balance (head "Opening Balance", only once), bank deposit, cash from bank. Delete = Manager/Principal with reason (old row to `regHist`). "Closing — count cash" writes a Cash Verification row (book vs counted, difference). WhatsApp / print of the day.
- Tour fee: `regTour` (name, date, amount paise, classes, session), `regTourPay[tour|sid]` (receipt `TR/<ses>/0001` from `regSeq tour|<ses>`, mode, ref, by, `cb` = its Cash Book row id, status Paid/Cancelled, `earlier` keeps cancelled ones). Each receipt also writes a Cash Book receipt row (head "Tour fee — <name>", `_tour`), so tour money is in the day book and account reports; cancel (Manager/Principal, reason) removes that row. Plain "Tour fee…" heads are refused in the Cash Book entry. Class-wise paid / left, search, receipt print (2 copies) and WhatsApp to the parent. Don't delete a tour row from the School Office Cash Book screen — cancel it in Tour fee.
- Test: `.github/jaanch/cashdesk-flow.php`.

### Fee calling handed to Adarsh Dubey Sir (13 Nov 2026, owner: "Akash sir pe jo fee calling banaya hai use Adarsh sir me convert kariye")
- The office fee-calling login (role `reception`: Dues Calling, Dues, Receipts view — no money) is now Adarsh Dubey Sir's. Default name `Adarsh Dubey` everywhere (api.php status, inc.php label "(Fee Calling)", office_lib.php, app.js); `api.php?a=status` moves a saved `receptionName` of ''/Shiva Rai/Shiva Rai Ma'am to Adarsh Dubey once (logged). Labels say "Fee Calling"; the Hindi reminder text is "… बोल रहे हैं" (was feminine). The accountant login (Fee Desk, money) is unchanged. Past calls keep the name that was saved with them.
- Teacher App fee calling for the whole school: `settings.feeCallers` (teacher ids; when not saved: id `AD` or any teacher whose name has "Adarsh", since his id may be AD2 etc.) may open `teacher_api.php` `fees`/`feecall` for **every** class, not only their own class-teacher class. teacher.js `isFeeCaller()`/`feeCls()` feed Connect → Fee calls a class list of all classes; teacher-policy.js puts a "📞 Fee calling — all classes" card on Home. Other teachers stay limited to their own class (403). Test: `.github/jaanch/feecaller-flow.php`.

### Class 10 Board Prep app (13 Nov 2026, owner: "class 10th ke liye students app banaiye, usme NCERT / CBSE side se sara import karke online test chalu — board ka preparation")
- NOT copied from NCERT / CBSE: their books and papers are copyrighted. `school/board_bank.json` = ORIGINAL questions written for the school on the CBSE 2026-27 Class 10 chapter list (rationalised NCERT books): Maths 14 ch, Science 13, Social Science 22 (History 5, Geography 7, Pol. Science 5, Economics 4 + Global World topics 1–1.3 only), English grammar; MCQ + Assertion–Reason, each with an explanation. Edit the source `school/board-bank-src/*.py` and run `python3 gen.py ../board_bank.json` there (options are shuffled per id, AR options keep the CBSE order). The app links to ncert.nic.in/textbook.php and cbseacademic.nic.in instead. Hindi and English literature: teachers' questions only (Hindi syllabus course A/B not known).
- `school/board.php|js` + `board_api.php` (+ `board-manifest.json`, `board-sw.js` with no offline data, `img/board-*.png`). Students of Class 10 only (`BRD_CLASSES`), existing student login (admission no + PIN, 1234 first), own token key `brd_token`; staff use their ERP / Teacher App `sch_token`. Practice (10 Q of a chapter, answer + explanation at once via `check`, first answer counts), Chapter test (10 Q, 12 min), Mock (30 Q, 40 min, round-robin over chapters; all subjects or one). Questions are picked never-tried first, then wrong ones. Answers are never sent before `submit` (server marks). Home: tests, accuracy, weak chapters (<60% with ≥5 answers), subject cards, recent tests, official links. Staff: class results (tests, % correct, best mock, weak chapters), weakest chapters of the class, add / remove own questions (`brdQ`, Principal removes any), try a test (nothing saved). Kinds `brdRun`, `brdRes`, `brdQ` — `brd` prefix added to the load exclusion in `inc.php`; not in `SCH_KINDS` so sync can't touch them.
- `board_bank.json` and `*.py` are denied in the root `.htaccess` (they hold the answers).
- Android: `school/board-android/` (com.maakit.snmsis.board → board.php, purple) copy of the Data Entry wrapper; `.github/workflows/board-apk.yml` → release `board-android-v1/snmsis-board.apk`; download link on the board.php login (hidden inside the app).
- Test: `.github/jaanch/board-flow.php` (also checks every bank question: 4 different options, answer index, explanation, unique id).

### Tour: name written now, fee later (13 Nov 2026, owner: "kuch bachche bas name tick kara rahe hain, payment baad me denge")
- Cash Book → Tour fee: each unpaid child has "✔ Going · pay later" (`cashdesk_api.php?a=tourbook {tour, sid, on}`, record `regTourBook` `tour|sid`, logged). Shown in yellow with Take ₹ / Remove; counts "Going · pay later" (₹ due) and "Total going"; filter Everyone / Going · pay later / Paid / Not going yet; "🖨 Pay-later list" prints class-wise with phone and a sign column. Taking the fee later works as before (receipt TR/…). Class-wise table: Going / Paid / Pay later / ₹ collected / ₹ due + Total; "📋 Full going list (class-wise)" opens INSIDE the app (Android WebView cannot print): class cards, each child ✓ Paid ₹ or ⏳ Later; buttons Full list on WhatsApp (names), Only counts, Print (designed sheet with Sign column). "📄 Class-wise list": class by class, and inside each class separate groups ✅ Paid · ⏳ Pending · 🎟 JP Sir (any child with the JP Sir tag, paid or not), totals at the end; "📄 All classes together" (toggle inside the sheet): one ✅ Paid list, one ⏳ Pending list, one 🎟 JP Sir list across all classes, class shown per child; WhatsApp + Print follow the chosen view. Chairman views only. Test: cashdesk-flow.php.

### Quick Fee in the Manager app (13 Nov 2026, owner: "manager app se fee lena thoda smart banaiye")
- `school/feequick.php` + `feequick.js`: phone-first fee taking, opened by the Manager app's Fee Receipt section (full ERP form one tap away: `mg_feefull`). Search name / father / adm / phone (+ class), recent children; child: total / paid / due, last receipt; month boxes (paid ✓, due ₹, this month ringed) — tap the LAST month being paid and every due head up to it is picked; "Till <this month>", "Full due"; or type an amount → oldest dues first (last head part-paid). Shows school vs 🚌 transport split and due after. Cash / UPI / Cheque / NEFT (non-cash needs the deposit bank; UPI ref goes in the remark). Confirm sheet → `feecollect_api.php?a=collect` (same series, same rules) → ✅ screen with WhatsApp receipt to the parent, print, next child. Old due not on the card → one button (`addFee` "Old Due", April). "Today's fee" box from new `?a=today` (receipts of the day, total by mode).
- Never a second way of numbering or pricing: everything goes through feecollect_api.php. Test: `.github/jaanch/feequick-flow.php` (FQ_KEEP=1 leaves the synthetic rows for a browser check).

### Tour calling + tags (13 Nov 2026, owner: "teachers me tour calling ka option", "tour wale me tag", "third class bhi add karna hai")
- Teacher App → Connect → "🚌 Tour calls" (class teacher's own class; the fee caller every class): `teacher_api.php?a=tours&cls=` / `?a=tourtag {tour, sid, tag, note}`. Tags `going` (pay later — also writes `regTourBook` on), `no` (name off), `think`, `noans`; record `regTourTag` `tour|sid`, logged. Call button opens the tag sheet after the call; WhatsApp invite text with the tour page link. Paid comes from the Tour fee receipts.
- Cash Book → Tour fee shows each unpaid child's tag chip (note + who) and filters Will tell / No answer / Not going.
- Class 3 added once to the Prayagraj tour (`cd_tour_add3`, flag `settings.tourAdd3`; the Manager can untick it in Edit tour). tour.php/tour.js now say Classes 3–10. Tests: cashdesk-flow.php.

### Tour: "JP Sir" — going, no fee (13 Nov 2026, owner: "kuchh bachche JP Sir ke according jaate hain jo payment nahi dete")
- `cashdesk_api.php?a=tourbook {…, on:true, jp:true}` → `regTourBook.jp`. Tour fee: "🎟 JP Sir" button on every unpaid child; such a child counts in Going and a "🎟 JP Sir" column, NEVER in Pay later / ₹ due; all lists (simple, going, print, WhatsApp) show "JP Sir" instead of an amount. "Pay later instead" / Remove undo it. A PAID child can also carry the JP Sir tag ("🎟 JP Sir" / "Remove JP Sir" on the paid row): it stays Paid with its receipt and the lists add "(JP Sir)" after the name; cancelling the receipt leaves it as JP Sir, no fee. Teacher tag "going" keeps JP Sir; Teacher App shows "🎟 JP Sir · no fee" and no tag button. Test: cashdesk-flow.php.

### Save as PDF from the Salary (Manager) app (13 Nov 2026, owner: "print ke baad save as pdf ka option nahi")
- Android WebView cannot `window.print()`. Salary APK v1.1 (versionCode 2) adds `SNMSISFiles.printHtml(title, html)`: renders the HTML in an off-screen WebView (JS off, network blocked) and opens Android's print screen (A4) — "Save as PDF" is a printer there. `cashdesk.js printHTML()` and `feequick.js fqPrint()` use it when present; old app → message to update. After the APK workflow, copy the release APK to `school/downloads/snmsis-salary.apk` (the phone download link).

### Salaries from the school's September 2026 sheet (16 Nov 2026, owner: "ye data school new ERP me update karne ke liye diya hai, jisse salary system strong kar paye or auto ho paye")
- Owner sent `fac_attendence_of_oct_month.xlsx` (May/June/July attendance, Sep attendance summary, "Sep 2026 Month Payout"). It has NO October attendance — October salary comes from the ERP's own Staff Attendance / leave, as before.
- `salary_lib.php`: `SAL_SHEET_2026_09` = the 20 monthly salaries of that payout (names taken from its Sep attendance sheet; Atul Pal had no salary there, left out). `sal_name_words` / `sal_name_same` = spelling-tolerant match (Ma'am/Sir ignored, `h`/double letters/`ee` folded; same first name and the shorter name's words all in the longer). `sal_import_plan()` → per row `set` (ERP salary not set) / `same` / `keep` (already set to something else — NEVER changed) / `notfound` / `many`.
- `salary_api.php`: `GET ?a=importplan` (Manager + Chairman), `POST ?a=import` (Manager only; fills `monthly` only where it is still null; logged). Salary app shows a "📥 Salary from the September 2026 sheet" card while anyone is "Not set" → preview table → "Fill N salaries". The sheet's CL balances and old months' payouts are NOT imported (no paid months are invented).
- Test: `salary-flow.php` (name matching, preview, Chairman refused, set salary kept, second import does nothing).

### Salary part payment — Online + Cash (18 Nov 2026, owner approved the design: "har staff ke saamne Online aur Cash ke checkbox, har ek ke saath amount ka box; jitna amount daalenge utna pay hoga, baaki salary us date par pending rahegi")
- `salMonth.payments` = `[{amt, mode: 'Online'|'Cash', how, date, ref, by, at}]` (`how` = the old mode name when paid the old way; Bank transfer / UPI / Cheque count as Online). `salary_lib.php sal_payments()` reads a month paid the old way (one `mode`, no list) as one payment of the frozen net, so old slips/reports keep working; `sal_pay_split()` → `paidOnline` / `paidCash`.
- Status: nothing paid = `Due`; something paid but less than the net = `Part paid` (salary still follows attendance/adjust; `balance` = net − paid); paid total reaches the net = `Paid` and the numbers freeze exactly as before (`calc`, `paidOn`, `mode` = "Online", "Cash" or "Online + Cash"). Every sheet row now carries `payments`, `paidAmt`, `balance`, `paidOnline`, `paidCash`.
- `salary_api.php pay {ym, id, date, online, cash, ref}` (Manager): whole rupees, total ≤ pending ("amount is more than pending" refused), 0 refused while something is pending. The old `{mode}` call still works = the whole balance in that mode (ERP `app.js` and tests use it). `paymany {ym, date, items:[{id, online, cash}], ref}` = many staff in ONE transaction — one bad line refuses the whole batch. `adjust` keeps the payments (bug found by the test: it used to wipe them). `unpay` (Reopen) now works for Paid AND Part paid: all payments of the month are cancelled and kept under `reopened.was.payments` with the reason. `summary.paidAmt` counts part payments; `summary.pending` added.
- Salary app (`manager.js`): card shows each payment line and "Paid ₹x · Balance ₹y stays pending", tag `Part paid`; "Pay ₹balance" opens Online / Cash checkboxes + amounts (tick = whole pending less the other box; both = split; live "Balance … stays pending"). New tab "💸 Pay salary" (Manager only): one payment date + ref on top, "Full salary Online" / "Full salary Cash" / "Clear all", per staff Online / Cash box, sticky bar with Online total, Cash total, Pending after this, Total paying now → confirm → `paymany` → result table (who got how much Online / Cash, pending) with Print / PDF (signature column) and WhatsApp. Month sheet line and Excel show Paid Online / Paid Cash / Pending. Pending stays on its own month (not carried into the next month's salary) — owner has not asked for carry-forward.
- Test: `salary-flow.php` part-payment block (more than pending, zero, Chairman refused, part → adjust → paymany to full, frozen after full, one bad line stops the batch, summary, reopen part paid).

### One-time owner data changes on the server — `school/seed_lib.php` (18 Nov 2026)
- Owner (on phone, no ERP PIN for Claude): "Ritu Ma'am fir se aa gayi hain, UKG class teacher bana do, add kar do, Rati Ma'am ko hata do". `sch_seed_ritu_ukg()` runs ONCE (flag `salSeed/ritu-ukg-2026-11`, uid `system`, Activity Log line) from `api.php` load / since and `salary_api.php sheet`: Ritu = the active teacher of that name, else brought back under her OLD ID from `settings.leftTeachers` (old attendance / salary keep matching), else a new teacher `T<n>` "Ritu Singh Ma'am"; her `salStaff t:<id>` gets `until` removed and `active: true`; `classes/main` UKG `ct` → Ritu (this is what removes Rati Ma'am from UKG). Rati Ma'am stays on the staff. Waits (does nothing) until `classes/main` exists. Never undoes a later manual change (runs once). Test `.github/jaanch/ritu-ukg-flow.php`.
- Put future one-off data fixes here as `sch_seed_*` with their own flag, never as edits to live data by hand.

### Old-ERP left menu no longer jumps to the top (18 Nov 2026, owner: "tag pe click kar raha hu to uske subhead open ho raha hai but page upside le jaa raha hai")
- `classic.js clGroupToggle()` used to call `render()`: the whole page was redrawn, the left menu (`#sidebar`, its own scroll) came back at the top and embedded frames reloaded. Now it redraws only `#cl-menu`, keeps the menu's and the page's scroll, and scrolls the opened group into view (`block: 'nearest'`). `app.js render()` (classic branch) also keeps `#sidebar` scroll and the page scroll on every redraw (`go()` still scrolls to the top after a page change, as before). Checked in Chrome at 1280 px and 400 px: menu scroll 600 → 600 (was 600 → 0).
- (18 Nov 2026, later) `seed_lib.php` now has one helper `sch_seed_class_teacher($flag, $match, $newName, $role, $cls, $fromYm, $why)` and `sch_seeds()` (called from `api.php` load / since and `salary_api.php sheet`) runs every one-time change in order. Added `sch_seed_ankit_8th()` (owner: "Ankit Tripathi Sir ko add, class 8th ka"): new teacher "Ankit Tripathi Sir" (or the existing / left one with that name), Class 8th `ct` → him, previous 8th class teacher stays on the staff; a NEW teacher gets `salStaff t:<id>` `{monthly: null, from: '2026-11-01'}` so he is not in October's salary and the Manager sets his salary. Same test file `ritu-ukg-flow.php`.

### Class teacher corrects marks of every subject of her class (18 Nov 2026, owner: "class teachers ko access de do marks sahi karne ka, pura apne class ka")
- `progress_api.php $teachesSubject`: Principal, the subject teacher (`sch_teaches`), and now the CLASS TEACHER (`classes/main` `ct`) for any subject of that class in `alloc/main` (a subject not in the class's allocation is still refused). So `?a=marks` GET `mySubjects` lists every subject of the class for its class teacher — the Teacher App (Result › Marks entry) and the ERP Progress Report › Marks Entry both use `mySubjects`, no client change needed. A save by the class teacher in someone else's subject is logged "… — by the class teacher"; the record's `by` / `at` show who saved last (Marks Status shows it). Co-scholastic / remark / attendance were already class-teacher-only. Test: `progress-flow.php` (class teacher sees and saves another teacher's subject; subject teacher still sees only own; subject outside the class refused; logged).

### Coordinator copy check — say which child's photo is missing (19 Nov 2026; bug reported 17 Nov: "photo lagi hai phir bhi 'Har copy ki photo zaroori hai'")
- `teacher-coord.js coCCSave()` checks all 5 chosen copies; the old message never said which one was missing, so it looked like the photo just taken was not saved. Now each child card has `id="cok_<sid>"`; the 6-points and photo checks name the child ("2. Riya Mishra ki copy ki photo baaki hai — saboot ke liye.") and scroll to that card with a red outline for 2.5 s. Photos themselves were stored correctly (`DRAFT.cc.kids[sid].photo`, same key the "Photo ✓" button reads). The 17 Nov chat only handed the owner a file to paste — it was never pushed; this commit puts it in the repo.

### Parent Calls — PTM / event / attendance calling + feedback (19 Nov 2026, owner: "ERP aur Teacher App me calling feature aur feedback mark — PTM se related sabko call, kuch aur ho to usse related, attendance se related 1 day, 3 day continue")
- Fee calls are NOT here (they stay in `teacher_api.php?a=fees/feecall` + `acctCall`, ERP Dues Calling). This is every other reason to phone a parent.
- `school/calls_api.php` (kind `tchCall`, never in the legacy load): `cp|<id>` calling list {title, type ptm|event|exam|holiday|fee|other, date, time, classes[] (empty = all), script, active}; `cl|<id>` one call {sid, cls, cp (list id or `att`), absFrom/absDays (the absence it was for), outcome `PC_OUT`, ans `PC_ANS` (PTM/event: required when Talked), reason `PC_REASON` (attendance), fb good|ok|bad (bad = complaint, words required), note, next (call-again date; no answer → tomorrow by itself), comeOn}. Every call ALSO writes a `tchLog` parent contact ('c…', `callId`) so it shows in the child report.
- Who: Principal + Reception call every class; class teacher calls own class; the fee caller (`settings.feeCallers`, default Adarsh Sir) calls every class; Chairman + Accountant view only. Lists: Principal any classes, class teacher only own class; close/reopen = Principal or maker; delete = Principal (calls stay in child reports).
- Attendance list (`pc_absence`): only saved `studAtt`, last 60 days; streak = school days in a row absent counted back from the class's last saved day (holiday = no record = no break); leave `L` = informed → not absent, ends the streak; also children below 75% this month (≥5 marked days). A child leaves "to call" once called on/after the streak start (below-75% children: called in the last 7 days).
- Report: class-wise called/talked/no answer/will come/not coming/😊/😟, PTM "came" from the class teacher's PTM attendance (`tchLog ptm|date|cls|sid`) and "said yes + came", absence reasons, every complaint, calls per person.
- Screens: `school/calls.php` + `calls.js` + `calls.css` (strict CSP, no inline handlers — `data-a` + one listener). ERP: `calls-erp.js` (after oldlook.js) adds view `pcalls` (iframe `calls.php?embed=1`) for Principal / Chairman / Accountant / Fee Calling, and old-ERP menu items Event/PTM → "PTM / Event Calling", Student Attendance → "Absent Calling (1 / 3 days)". Teacher App: `teacher-calls.js` (loaded LAST) — Connect → "📞 Calls" summary, "Parent calls today" card on Today / Principal Home, ☰ → Parent calls; it OPENS `calls.php?from=t` as its own page (a frame cannot dial `tel:` in the installed APK, and Teacher App re-renders would reload a frame mid-call). `NEWS_VER` bumped to `2026-11-19-calls`.
- Test: `.github/jaanch/calls-flow.php`.

### Teacher App — Smart Classroom (19 Nov 2026, owner: "homework cross check, homework dena, CW dena — proper kaam nahi kar rahe, smart aur smooth banao")
- `school/teacher-smart.js` (loaded LAST in teacher.php) replaces `vDiaryWrite`, `diarySave` and wraps `vCheck` / `render`. Same records (`diary`, `tchChk`) — no data change.
- Diary: ONE bell open at a time (`sdOpenBell`: P.bell, else the first unwritten bell whose time has come, else the first unwritten; P.bell = -1 = none open); other bells are one line (`sdLine`). Top card = today x / y bells written + older empty days (`diaryPending(6)`). After Save the next unwritten bell opens and scrolls into view.
- Topic is pre-filled (editable, marked "Filled from …"): this week's lesson plan topic not yet taught → last diary topic of that class + subject in 21 days ("continue") → next syllabus chapter (`sdTopics`); the others are chips (`.chips.sd-tops` — NOT `.phr`, the UI tests count `.phr` rows). 4 phrase chips + More; question numbers only after "🔢 Q no."; "↻ Like last time" repeats the last homework of that class + subject.
- Save: no "I really taught this" checkbox any more — the button says "Save diary ✔ I taught this"; empty homework minutes = 15 (no blocking).
- Check work: "📚 Homework to check" card (`sdToCheck`): homework from the diary of my class + subjects due in the last 7 days (work days) and not in my saved checks (`needMyX` crosscheck 7 days, or `CHK[k].rec`); opens the first one by itself when no `P.key`. Tapping a child's NAME cycles done → not → half → blank (`sdCycle`). Badge with the count on the "Check work" switch.
- `NEWS_VER` = `2026-11-19-smart`. Test: teacher-ui.cjs step 36 (step 22 now taps "Q no." first).

### LKG Half Yearly 2026-27 marks from the register (19 Nov 2026, owner: "Ye marks add dijiye please" + 2 photos)
- `seed_lib.php sch_seed_lkg_hy()` (in `sch_seeds()`, flag `salSeed/lkg-halfyearly-2026-27`): 30 register rows (`SCH_LKG_HY`) → `prcMarks '2026-27|Term-1|LKG|<subject>'`. Register Pre test is out of 20 → halved to Pre. Test /10 (same rule as the 5th-class register); Copy → Notebook /5, SEA /5, hf → Term Exam /80; Ab → AB; blank stays blank. Register subject names are mapped to LKG's timetable subjects (Math→Maths/Mathematics, EVS→E.V.S./Environmental…, Drawing→Art/Art & Craft); with no match the register name is used.
- Safety: a child who already has ANY mark in a subject keeps it (counted as "kept"); children matched inside LKG only — exact words, then the only `sal_name_same` match, then first name within 2 letters (Suyam/Swayam) with the rest equal. Duplicate register names (two "Shivansh Rai") and names not found are skipped and listed in the Activity Log ("NOT entered, fill by hand"); unclear register cells are listed ("please check against the register": EVS hf rows 5, 6, 7, 9, 12, 13, 18; Math hf row 24; Hindi hf row 27 blank). Waits until at least 5 LKG children exist. Test `.github/jaanch/lkg-marks-flow.php`.

### Chairman app — Daily report on Home (19 Nov 2026, owner: "sir open karen vaise he attendance show ho — class, total present, total absent, total student; phir Principal, Coordinator, Class 10, 9 … ke class teacher; phir staff; phir fee — jo date diye uss date ka sab list")
- `dailyBody()` in chairman.js, at the top of Home (after the hero, before "At a glance"). ONE date for the whole report (`S.dd`, default today, ‹ › arrows + date picker, no future dates).
- Four tiles (students / teachers / staff present, fee collected) that scroll to: Student attendance class-wise (Class 10th first → PG; total, present, absent, %, class teacher; tap a class = absent names → profile), Teachers attendance (order `stRank()`: Principal, Vice Principal, Coordinators (`tchCoord c|tid`, sent as `coords` by `feedash_api.php?a=school`), class teachers from the highest class down, other teachers), Staff attendance (non-teaching), Fee received on that date (receipts, fee / transport / discount, mode-wise, cancelled ones listed).
- Teacher + staff status comes from `staffatt_api.php?a=month` (cached per month in `SM`; Chairman may view, no salary figures). It now also returns `marked: {t:[dates with staffAtt], x:[dates with salAtt]}` so an unmarked day shows "Not marked" instead of a false "Present".
- Home "Share today's summary" adds the daily report text (`dayText()`) for the chosen date on top of the fee summary.

### ERP Demand Bill page — single or sibling (20 Nov 2026, owner: "demand bill purane software jaisa — sibling ya single", screen recording: Fee Report → Demand Bill opened the Fee Department "Bills & charges / Generate month-wise bills" page)
- **Owner correction, same day: "sibbling demand ke name se add kardo erp me, old wala change nahi karna hai"** — Fee Report → Demand Bill / Demand Bill - II are left as they were (`f:billing`). A NEW item **Sibling Demand Bill** (`v:dbill`, inserted right after Demand Bill - II by `school/demandbills-erp.js`, loaded after calls-erp.js) opens the page. New look: "Sibling Demand Bill" in NAV/GROUPS (Fees) for Principal, Chairman, Accountant. Do not re-point the old items.
- `school/demandbills.php|js`: old-ERP style form — Session, Search child, Class, Section, Student (All or one), Upto Month, Bill type **Sibling** (one bill per family = same 10-digit mobile, family total) / **Single**, "Only children with fee due" → Submit. Bills are the approved 12 Nov design drawn by `DemandBill.draw()` (demandbill.js), drawn 6 at a time; each with WhatsApp / Download / Print; "Print all" = one A4 page per bill.
- `demandbill_api.php`: `bill` takes `mode=single` (default = with siblings, unchanged); `upto=1..12` sets "payable till" (default this month; `uptoYear` now from the session); new `bulk&cls=&section=&mode=&due=1` (sibling-wise: a family is printed once, under its first child met in the chosen class, siblings from other classes included; max 400 bills; one log line). `list` rows now carry `section`. Helpers `db_family()`, `db_head()`, `db_cls_ord()`.
- Old ERP's own printed Demand Bill layout was never received (owner was asked 27 Oct for a photo/PDF) — if he sends one, match it in demandbill.js.
- Test: `demandbill-flow.php` (single, upto April, bulk sibling/single, class 3rd brings the PG brother, teacher refused).

### Discount-only receipts + taking back an old-ERP discount (20 Nov 2026, owner: "vo jama nahi 7800 discount hai"; "jo act ka total 4500 hai vo teeno bachcho ka lagega")
- `demandbill_api.php` `db_bill()`: a receipt's lines count as **Paid** only in the share `received / sum(lines)`; the rest of what the card shows settled stays **Concession**. Old ERP receipt 1-253 (Jasika Mishra: Net 7800, Discount 7800, Paid 0, "july me admison hua tha") was shown as ₹7,800 paid — now concession. Test in `demandbill-flow.php`.
- `feecollect_api.php?a=undoDisc` takes `old:1`: takes back a discount the OLD ERP gave (amount from the copied card's "Fee Discount" table for that head + month), once per head (`oldUndo` on the head), Principal only, reason required, logged in `ofcAdj` + `sch_log`.
- Roshan Mishra family (owner, 20 Nov): annual heads (Digital 1200, Exam 1800, Sports 1000, Health 500 = ₹4,500) for all three children; youngest (Jasika, PG) tuition free; tuition + transport from July (April–June tuition discounted for Abhay LKG and Yashvi UKG via `discMany`).
- **Bill design replaced (20 Nov 2026, owner: "aise demand bill banta hai? sahi karo"; "fee and other charges add karke … jo discount diya wo bill me dikhao"):** `demandbill.js draw()` now makes ONE A4 page (1240 × 1754, taller only for a very big family): school header, FEE DEMAND BILL, session / bill date / payable till / parents / mobile / transport, one table S.No · Student / Class · Fee Head · Month(s) · Amount, per child in the owner's order (20 Nov, final): **Activity Charges** = all one-time heads still to pay added up with the parts in small text (Digital 1,200 + Health 500 + Exam 1,800 + Sports 1,000 = 4,500, "Annual") → **Tuition Fee** "Jul–Nov · 5 months × 600" → **Transport Fee** same; a discount INSIDE the billed months is a green "Less: Discount on tuition fee −3,000" row right under its fee; the total row has no discount text; everything discounted BEFORE the first billed month (April–June tuition) and fully discounted one-time heads (Admission) go to a "Discount given (not to be paid)" box under the grand total, one line per child (`lines()` returns {rows, below}), family TOTAL PAYABLE in figures + words + discount given, Hindi note, Accountant / Principal signs. The 12 Nov long month-by-month sheet is gone; same function serves the ERP page, Chairman app and Salary app.
- Chairman app / Salary app bill sheet (`DemandBill.open(sid, tok, mode)`): buttons "Sibling bill" (default) / "Single bill" (`DemandBill.mode()`), 20 Nov 2026.

### Chairman app — "Chairman calls": 3 families per class (20 Nov 2026, owner: "chairman sir calling ke har class 3 bachcho ka name chahiye jinhe vo khud call karenge — pura student detail aur sibling ke sath pura hisab")
- Fees → segment **Chairman calls** (`myCalls()`, `myPick()`, `kidDue()` in chairman.js; CSS `.myc/.myk/.myf/.mya`). Families = same 10-digit `phoneNo` (siblings in any class). Each class PG → 12th: the 3 families with the biggest family `dueNow` (≥ ₹500) that have a child in that class; a family is listed once (first class met). Each child: class, adm, father, mother, mobiles, tag, fee due / transport due till now (`mon` + old), unpaid months, old due, last receipt, last call; family total; buttons Call (`callNow` → the usual call sheet that saves what was discussed), Demand bill (sibling, `DemandBill.open`), Note. "✓ Called today" when any child of the family has a call today. Numbers = Fee Control Room's (`feedash_api.php?a=data`).
- **Changed the same day (owner: "jinko mai select karke save kardu unka record fee not update proper me show hone lage, aur jin three parents ka name select karke du vo fir dobara list me na aaye — daily teen")**: the Chairman no longer gets an automatic 3-per-class list. The **Principal** (Chairman app, Principal login) → Fees → Chairman calls → **Pick families**: ticks up to 3 families a day → Save (`feedash_api.php?a=chPick {date, fams:[[sid…]]}`, record `chPick` r = date, max 3, de-duplicated, today or later, logged). Views: Today's 3 / Pick families / Fee not updated / Earlier days (Chairman: Today's calls / Earlier days / Fee not updated, read-only). A family picked on any other day never shows in the pick list again. **⚠ Fee not updated properly** on any child (`a=chBad {sid, on, note}`, record `chBad` r = sid, Principal only) → the child goes to the "Fee not updated" list and his family stays out of the pick list until the Principal presses "✓ Fixed". `a=data` now returns `picks` and `bad`. `chPick` / `chBad` are kept out of the legacy load (inc.php). Home "Needs attention" shows "Today's calls" (or, for the Principal, "Pick today's 3 families"). Test: feedash-flow.php.
- **Moved to the Manager (owner, 20 Nov 2026: "jo principal me add kiya hai vo manager me kardo")**: `chPick` / `chBad` are Manager-only now (Principal 403). The Salary app (manager.php) has a 5th section **📞 Chairman calls** = `chairman.php?embed=1&tk=sal` in a frame: chairman.js uses `TKEY` (`sal_token` when `?tk=sal`), skips the welcome story when `?embed=1`, and for role `manager` shows only the Chairman calls screen (no tab bar). `feedash_api.php` allows role `manager` (money = true). Chairman / Principal see the picks and the "fee not updated" list read-only.

### Everything Adarsh Sir had → Rati Ma'am, + Homework share PG–10th (20 Nov 2026, owner: "jo Adarsh Sir ko diya tha vo sab Rati Ma'am me kardo, final hai"; "PG to 10 sab homework sharing to class group on WhatsApp — teachers CW/HW fill karein, class ke according bankar Rati Ma'am ke paas aaye")
- Fee caller default (when `settings.feeCallers` is not saved — it was not, on live) is now **Rati Ma'am**: `sch_default_fee_caller($tid)` in inc.php = id `RT` or a teacher named "Rati" (word match, "Aarati" is not Rati). Used by `teacher_api.php` and `calls_api.php`; teacher.js `isRati()` / `isFeeCaller()`. Adarsh Sir no longer calls every class.
- Office Fee Calling login (role `reception`) default name "Rati Ma'am" (api.php status, inc.php label, office_lib.php, app.js); `api.php?a=status` moves a saved `receptionName` of ''/Shiva Rai/Adarsh Dubey to Rati Ma'am once (logged).
- **Homework share** (`school/teacher-hwshare.js`, loaded before teacher-policy.js; view `hwshare` in teacher.js `views`): for `settings.hwSharers` (not saved → Rati Ma'am, `sch_hw_sharer()`), Home card "📤 Homework share — PG to 10th" → date → one ready WhatsApp message per class PG–10th (every subject's class work — `classwork`, else `topic` — and homework from the teachers' diaries), Share on WhatsApp (marks ✓ Shared), Copy, Undo, "Not filled yet" classes. API `teacher_api.php?a=hwall&date=` (Rati / Principal / Chairman) and `?a=hwshared {date, cls, on}` (Rati / Principal; kind `tchHwShare` r = date|cls, `tch` prefix → out of the load). Data Entry's Homework tab is unchanged.
- Tests: feecaller-flow.php (Rati default, by name, "Aarati" refused, hwall PG–10th, shared mark), office-flow.php label.
- **3 per CLASS (owner, same day: "unko class ke according chahiye 3, lekin usme sibling ho")**: `chPick` fams are `[{c, ids}]` — at most 3 families per class (a plain id list is still read, class = first child's), a child once, ≤ 60 families. Manager's Pick view: class chips (PG…, "n/3"), families that have a child in that class (siblings of any class shown with their own due), tick up to 3 per class, one Save for all classes. Today's list / Earlier days are grouped by class (`byClassCards`). The Home "Share today's summary" bar is hidden for the Manager.

### Chairman APK 1.1 — share the demand bill picture (20 Nov 2026, owner: "chairman sir ke app me demand bill share bill picture work nahi ho raha")
- A WebView cannot share files. `school/android` (Chairman wrapper) now has the Salary app's `SNMSISFiles.shareFile(name, base64, mime)` bridge (PNG / PDF → cache/share → FileProvider `${applicationId}.files` → Android share sheet), `res/xml/share_paths.xml`, `androidx.core`, `android.useAndroidX=true`, versionCode 2 / 1.1. `demandbill.js share()` uses the bridge when present (Chairman 1.1+, Salary 1.2+); an old APK gets a message to install the new app (or use "WhatsApp message").
- Debug signing is made on each CI run, so phones must UNINSTALL the old Chairman app before installing 1.1 (then log in again).
- Same-domain download: `school/downloads/snmsis-chairman.apk` (copied from the release on 20 Nov 2026) → https://maakit.in/school/downloads/snmsis-chairman.apk

### Demand bill in the Teacher App (20 Nov 2026, owner: "ye demand bill teachers ke app me bhi add kar dijiye kyoki vo call karte hain to vo bhi share kar paye")
- teacher.php loads `demandbill.js`; Connect → Fee calls → the bill button (`feeBill`) now opens the picture bill (`DemandBill.open`, siblings together, Sibling / Single switch, Share picture / WhatsApp message). The old text bill is kept as the fallback (`feeBill.text = true`).
- `demandbill_api.php` allows role `teacher` for `a=bill` only: the class teacher of the child's class, or the school's fee caller (`settings.feeCallers`, default Rati Ma'am via `sch_default_fee_caller`) for any child; `list` / `bulk` stay 403 for teachers.
- Teacher APK already has `SNMSISFiles.shareImage(name, base64)`; `demandbill.js share()` uses it (no new APK needed). Test: demandbill-flow.php.
- **Same day, owner: "jo chairman sir ko list dena hai usme bhi aise he demand bill show ho, class ke according … PG me pick karu to jis bhi class me vo parents se related bachche hain usme count karle … calling ka option bhi aaye aur list bhi bane jise mai chairman sir ko share kar pau"**:
  - A picked family counts in EVERY class it has a child in (`pickCount()`); ticking is refused when any of the family's classes already has 3. Saved `c` = the class it was picked under.
  - Every family card in Today's list shows its sibling demand bill picture (`fillBills()` → `demandbill_api.php?a=bill` with the page's token `TKEY` → `DemandBill.draw`, cached in `BILLIMG`; tap = full bill sheet with Share). Earlier days skip the pictures.
  - "📤 Share list (picture)" (`listCanvas()` — school header, class by class: family, mobile, each child with class and due, family total, grand total → `SNMSISFiles.shareFile` / `shareImage` / Web Share / download) and "💬 WhatsApp list" (`listText()`); Earlier days have "Share list" per day.

### Old session fee in the old session (20 Nov 2026, owner: "fee open hi nahi raha — old session ka fee old session me update ho, new session ka new me; new session me fee le raha hu lekin old session ka pending ho to show kare aur new session ka fee na le")
- 2025-26 is not started in Fee Receipt yet (preview on live: 302 cards, first receipt 1-701, cards copied 22-10-2026). Once the Principal starts it (Fee Receipt → session 2025-26 → Start), `ofc_old_due()` for 2026-27 comes from the 2025-26 ledger balance (+ its own older due) instead of the 2026-27 card's `oldFee`.
- `feecollect_api.php?a=ledger` returns `prev {ses, live, due}`. When the previous session is live and old due > 0: Fee Receipt shows "Session X fee … is still pending — Open X for this child" (`boot(prev)`), Quick Fee (Manager app) shows "Take X fee" (`fqSes(prev, sid)`, yellow "Old session · Back to …" banner), and `addFee` type "Old Due" is refused ("take the old fee in that session"). `collect` already refuses any new-session receipt while old due > 0 (`ofc_price`). When the previous session is NOT live, the old way (move "Old Due" onto the card) stays.
- **Starting an OLDER session after the next is live (owner chose this, 20 Nov 2026; old ERP has expired, so its cards can't be refreshed)**: `start` for a session whose NEXT session is already live matches each new ledger to the next session's card — `ofc_match_next($L, $next)`: pending (balance + own `oldFee`) is set to `$next['oldFee']` (the old ERP's newer figure). Extra is written off on unpaid heads (latest month first; `disc` + `match` on the head), the rest off `oldFee`; less is added to `oldFee`. Each change goes to `ofcAdj` ("Matched to the old ERP figure on the … card"), ledger keeps `matched {to, was, at}`. Preview returns `match {next, children, lowered, raised}` and the Start box shows it. Result: nobody's 2026-27 old due changes on starting 2025-26; the old fee is then taken in 2025-26. Test: feecollect-flow.php.
- **Fee-not-updated mark clears itself (owner, 20 Nov 2026: "jinka fee mai ab new software par bana raha hu usko auto fixed")**: `ofc_clear_doubt($sid, $u, $what)` (feecollect_lib.php) deletes `chBad[sid]` and logs it after any fee work on that child in Fee Receipt: receipt (`collect`), `addFee` (one child), `discMany`, `editDisc`, `discount` / `undoDisc` / `dropFee`. The child comes back to the Manager's pick list. Test: feecollect-flow.php.

### Half-Yearly marks slip + rankers' certificates (20 Nov 2026, owner: "result final me diya jayega, abhi bas ek slip dena hai marks ka … rankers ka certificate 1st 2nd 3rd with image"; grace: owner chose "fail ko pass tak grace, khule me dikhe")
- `school/results.php|js` (read only; data `progress_api.php?a=marks&ses=&exam=Term-1&cls=` + `?a=photos&sid=`). ERP: `results-erp.js` (after demandbills-erp.js) — old look Examination-I → "Half-Yearly Marks Slip & Rankers" (`v:mslip`), new look "Marks Slip & Rankers" (Principal, Chairman).
- Slip per child: Pre. Test 10 · Notebook 5 · SEA 5 · Term Exam 80 = 100 per subject, CBSE 9-point grade, total, %, rank in class, result, class teacher / parent / Principal signs, "full report card with the final result". Print all (≈2 per A4), print one, WhatsApp text to the parent.
- Grace: a subject total from 28 to 32 (not absent) gets grace up to 33, shown in its own "Grace" column and a note; real marks are never changed; total, % and rank use the REAL marks. Constants `PASS`, `GRACE_MAX` in results.js.
- Rankers: 1st–3rd of the class among children with every entered subject (ties share a rank) → landscape "Certificate of Merit" canvas (logo, medal 1st/2nd/3rd, child's photo or initials, father, class, %, signs, date) → Share (app bridges / Web Share) / Download / Print all.
- Slip subjects = timetable subjects with marks + any other subject that has marks (Class 9th Hindi had marks but no timetable entry, 20 Nov 2026).
- Certificate v2 (owner, 20 Nov 2026: "education symbol, student ki image badi, flower jaisa"): cream background with faint education icons and stars, navy/gold frame, flower corners, header ribbon with logo, the child's photo big inside a 12-petal flower with a "1st RANK" ribbon, cap / book / pencil / globe around it, trophy, "Certificate of Excellence" and the name in Great Vibes, Poppins text, class teacher name in script; colours per rank (gold / silver / bronze petals) — `certCanvas()` in results.js, fonts from school/fonts.
- **Certificate v3 replaces v2 (owner: v2 "achha nahi laga — educators ka rankers wala feel nahi aa raha")**: formal academic merit certificate — ivory paper with fine diagonal lines and the crest as a faint watermark, navy outer band + gold double rule + gold corner ornaments, crest and school name in serif capitals, "CERTIFICATE" (maroon, spaced) on a gold ribbon "OF ACADEMIC EXCELLENCE", the child's photo in a gold ring inside a gold laurel wreath with a navy "RANK HOLDER" ribbon (left), a gold rosette seal with "1st RANK" and maroon tails (right), "This is to certify that" + script name, father · class · adm no, rank line, %, date, signature lines Class Teacher (name in script) / Principal / Chairman. Same colours for every rank; the seal shows the rank.
- **Slip v2 + certificate touches (owner, 20 Nov 2026: "aap thoda apne hisab se banakar dekhiye and slip bhi")**: slip = navy header with logo and "PROGRESS SLIP", child's photo (progress_api photos, 4 at a time), % ring coloured by grade, rank box, every subject with grade badge (colour per grade), class average and highest (real marks, absent excluded), a bar "child vs class" (thin line = class average); remark = the class teacher's `prcExtra` remark if filled, else one written from the marks (opening by %, "Strong in …" ≥81 or ≥ avg+12, "More practice in …" <50 or ≤ avg−12); co-scholastic grades and attendance from `prcExtra` when filled. Print keeps colours (`print-color-adjust`). Certificate: number `SNMSIS/HY<yy>/<hash>` (same child + exam + rank → same number) at the bottom centre; the Principal's saved signature (`teacher_api.php?a=comp&sg=1`, key `P`) drawn on the Principal line when it exists.

- 2026-11-20 (Claude): Marks slip + rank certificate "parents' touches" (results.js / results.php). Slip now has (1) a Principal's letter in
  Hindi written per child from the marks (NotoDeva font from ../smartsarathi/assets/fonts), (2) achievement badges (Class Topper / Top 3,
  Perfect score, Highest in subject, Neat Notebook Star, All-round A, Full Attendance; max 6), (3) "Where X stands in the class" dot line
  with "Top N%" — shown ONLY for the upper half of the class on purpose (and the letter names the rank only for them), so weak children's
  parents don't see their child at the bottom. Certificate gained "Proud parents: Shri … & Smt. …".

- 2026-11-20 (Claude): Results v4 (owner: "target box, QR verify, Stars poster karo; color aur design pe bhi jao").
  • Slip design v3 (results.php CSS): gradient header with gold stripe, logo watermark, cream student strip, navy table header +
    zebra rows, letter with maroon bar. New "🎯 Target for the Final Exam" box: per subject the marks for the NEXT grade band.
  • Certificate QR "Scan to verify": progress_api.php?a=certs&ses=&cls= — the SERVER works out 1st/2nd/3rd from saved Term-1 marks
    (same rule as results.js) and keeps prcCert <code> (+ prcCertIdx 'ses|cls'); a certificate whose child is no longer a ranker is
    deleted. Public page school/verify-cert.php?c=HY26-XXXXXXX shows only name, class, rank, %, exam (no photo/phone).
    QR drawn with vendor/qrcode.js. Test added to .github/jaanch/progress-flow.php.
  • "⭐ Our Stars poster (all classes)" button on the Rankers tab: A3 portrait canvas, every class's rankers in podium order with photos.

- 2026-11-20 (Claude): Slip v4 (owner: "attendance ka graph, co-scholastic bhi graph me, Principal ka message English me, professional look").
  Principal's letter is now English (letterOf). Bottom of the slip is three cards: Remark · Attendance (ring with %, present/absent/
  working days) · Co-Scholastic (bar per area, A/B/C) — both always shown, "Not entered yet" / "–" when empty. Poppins (fonts/) for
  the slip body, Georgia for school/child names and the letter. One slip per A4 page in print.

- 2026-11-20 (Claude): Results v5 (owner: "grace do but show nahi; Principal ka instruction niche; certificate colour unique").
  • Grace is still given (28–32 → 33) but HIDDEN: added to the Term Exam marks on the slip (parts still add up), no Grace column/note,
    WhatsApp text without grace. Saved marks unchanged; RANK uses the real marks (k.rpct) so it matches progress_api a=certs.
    Certificate % = real %. Staff-only bar notes still say how many children got grace.
  • "Instructions from the Principal" box at the bottom of every slip — lines in INSTR at the top of results.js.
  • Certificate v4: deep emerald frame with guilloche wave pattern + guilloche rosette, metal by rank (1st gold, 2nd silver,
    3rd bronze) for laurel, photo ring, seal, borders and the foil "CERTIFICATE" title (METAL/PAL in results.js).

- 2026-11-20 (Claude): Certificate v5 + slip polish (owner: "colour combination match nahi — 10/12 wala kaam karo").
  Certificate = ONE palette matching the crest: royal navy + gold foil + ivory (no emerald/maroon). Split layout: navy honour panel
  (crest, session, photo in gold laurel, RANK HOLDER ribbon, class, gold guilloche aura, Scan-to-verify QR) | ivory citation
  (school, gold-foil CERTIFICATE, name in script, "for securing the FIRST RANK in Class X", %, proud parents, 3 signatures, date +
  certificate no.). Rank seal sits on the gold seam; only the seal is gold/silver/bronze by rank. Slip: badges and the target heading
  use navy/gold icon chips instead of emoji (prints the same everywhere); slip scales to fit one A4 page in print (zoom .86).

- 2026-11-20 (Claude): Certificate colour themes (owner: "colour combination achha nahi"). THEMES in results.js — Royal Blue, Maroon,
  Royal Purple, Emerald, Black (each with gold). "Certificate colour" buttons on the Rankers tab; choice saved per device in
  localStorage sch_cert_theme (default navy until the owner picks one — then change the default in CTHEME).

- 2026-11-20 (Claude): Certificate v6 (owner: none of the colour themes — "educational certificate jaisa feel nahi"). Classic Indian
  school CERTIFICATE OF MERIT: cream paper with a faint pattern of school symbols (book, pencil, cap, atom, globe, bulb, ABC/123/π),
  royal-blue guilloche border + gold rules, crest + school name, blue ribbon heading, gold/silver/bronze medal on blue-red straps,
  photo frame wearing a graduation cap, traditional wording ("ward of Shri … & Smt. …, a student of Class …, has secured the FIRST
  POSITION …"), signatures, date/place/certificate no., Scan-to-verify QR. Colour picker removed (THEMES gone).

- 2026-11-20 (Claude): Certificate — owner asked to change "format, colour, design sab". Four designs now, picked on the Rankers
  tab ("Certificate design" buttons, saved per device in localStorage sch_cert_design): royal (Design 1, A4 PORTRAIT — print-all
  switches to portrait), bright (Design 2, colourful waves + trophy), prashasti (Design 3, maroon/gold mandala, "प्रशस्ति पत्र",
  NotoDevaC font), merit (Design 4, v6 blue). Shared helpers in kit(). Paper-colour option (PAPERS, sch_cert_paper) is for merit only.
  Default is 'royal' until the owner picks — then set CDESIGN's default.

- 2026-11-20 (Claude): Owner picked the Colourful trophy design, dropped Prashasti Patra (code removed), and asked for every
  certificate to look different. Default CDESIGN 'auto': 1st = Colourful trophy, 2nd = Portrait Royal, 3rd = Merit; colour set
  (BPAL/RPAL/MPAL) turns with the class index + the child's place in the list (CV). Picker: Auto / all Colourful / all Royal /
  all Merit. Print-all mixes landscape and portrait pages (@page port). Slip fixes: % shown to ONE decimal everywhere (ring was
  rounding 43.4 → 43); rank box only for the upper half — the lower half sees "Overall grade" instead of "Rank 8 of 8"; "of N"
  now counts ranked children. progress_api a=certs ranks on the unrounded ratio and shows % to one decimal (same as results.js).

- 2026-11-20 (Claude): Slip attendance linked to the daily class attendance (owner: "attendance nahi show ho raha, link kariye").
  progress_api a=marks GET now also returns `att` {sid: {days, present}} counted from studAtt (session start → today; holidays have
  no studAtt; leave counts as absent) and `attFrom`. results.js uses it when the class teacher has not typed days/present
  (Co-Scholastic entry wins); the card says "from daily attendance". Test in progress-flow.php.

- 2026-11-20 (Claude): Half-page marks slip — 2 per A4 (owner: "A4 ke half page pe arrange nahi ho sakta"). New button
  "🖨 Print 2 per A4 (half page)" on the slips tab → printHalf(): slipHalf() compact two-column layout (200×139 mm card: header,
  child + % ring + rank/grade + attendance ring, marks table + target | English letter, badges, co-scholastic bars, remark;
  Principal's instructions; signatures). CSS .hs/.hh/.hi/.hb… in results.php. The 1-per-A4 print stays as "Print all slips (1 per A4)".
  • Half-page slip keeps every graph (owner: "graph ye baaki sab hata doge kya"): % ring, "Child vs class" bar column, class
    position dot line (upper half only), Attendance ring card beside the Co-Scholastic bars.

- 2026-11-20 (Claude): Certificates — no Chairman signature (Class Teacher + Principal only) and landscape only (owner). Auto:
  1st = Colourful, 2nd = Merit, 3rd = Colourful in the next colour set. Portrait Royal removed from the picker (code kept, unused).

- 2026-11-20 (Claude): "Jitna certificate banaya sab use karo" — restored v3 Classic gold laurel (certClassic), v4 Emerald
  guilloche (certEmerald) and v5 Split honour panel (certSplit, colour set SPLITTH by CV) from git history, all without the
  Chairman signature. Auto: a class's 1st certificate = Colourful trophy; 2nd/3rd turn through Merit, Classic, Emerald, Split by
  class index — every landscape design is used across the school. rosette() takes an optional centre colour.
  Slip on phones/narrow screens: the slip keeps its 968px layout and is scaled to fit (CSS var --sz set by fitSlips()), so the
  "Child vs class" graphs and co-scholastic card are no longer cut off on the right (owner saw it on 9th). Print unaffected.

- 2026-11-20 (Claude): Marks slip — final check on live data, all classes (owner: "sabhi class me subject aur graph ka bug, Sanskrit/GK").
  • Subjects: every subject with marks; a combined timetable name ("Hindi/Sanskrit") is DROPPED when its parts have their own marks
    (8th had Hindi + Sanskrit + Hindi/Sanskrit → 900 instead of 800); old-ERP order (English, Hindi, Maths, Computer, EVS, Science,
    Sanskrit, Social Science, G.K.); "GK/Drawing" shown as "G.K." like the old card. progress_api a=certs uses the same rule.
  • Grades: old ERP scale E1 (21–32.99) / E2 (0–20.99) instead of plain E.
  • Children with no marks at all get no slip; the page names them and the children with some subjects not entered.
  • Graph cut-off on phones fixed earlier (fitSlips). Live check found data gaps only (listed to the owner).

- 2026-11-21 (Claude): PTM Desk (owner: "parents aa rahe hain — entry, feedback, complaint; Pawan Bhalla Sir naam note karein, fee
  dekhein, result ke hisaab se suggestion ke saath baat karein aur fill karein; slip class me teachers dikha rahe hain").
  • school/ptm.php + ptm.js + ptm_api.php. Pick class → child: parent name/mobile, brothers/sisters (same mobile), Half-Yearly
    result (% , rank, weak/strong/AB subjects, notebook), attendance, fee due till this month (same rule as the Chairman app) and
    auto talking points in Hinglish. One save: came (time), slip shown, fee paid today / promise date + amount, mood (4 smileys),
    topics, feedback note, complaint (category, due date, status). Option marks brothers/sisters as came too.
  • Tabs: Parents · Aaj ki report (counts, fee promises, mood, feedback, who did not come with WhatsApp/Call, print) ·
    Shikayatein (open complaints of any day; Resolve with action — desk, Principal, Chairman).
  • Access: Principal, Reception, Chairman (report + resolve) and the desk teacher — tid PW (Pawan Bhalla Sir) or settings.ptmDesk.
    Records ptmVisit 'date|sid' (excluded from legacy sync in inc.php). Teacher App: Home card for PW (teacher-ptm.js);
    ERP: Event/PTM → "PTM Desk (parents)" (ptm-erp.js); Chairman app: quick open + "PTM today" in Needs attention.
  • Test: .github/jaanch/ptm-flow.php.
  • 21 Nov (owner: "professional pattern se likhiye"): PTM Desk wording is professional English throughout (labels, talking
    points, report, complaints, WhatsApp follow-up). Topics: Academics, Teacher, Homework, Behaviour, Fee, Transport, Cleanliness,
    Meals, Other (PTM_OLD maps the first-day Hinglish topics Padhai/Bus/Safai/Khana).
  • After "Save visit" the desk shows a ready, editable professional thank-you message (result per subject with grades, overall,
    rank only for the upper half, attendance, final-exam targets, advice given, fee paid / committed date) → "Send message on
    WhatsApp" (wa.me to the parent) and "Share result card" (1080px PNG card drawn in ptm.js, same grace rule as the slip; app
    bridges SNMSISFiles.shareImage/shareFile, Web Share, else download). POST ptm_api a=sent records it; the report counts it.

### Absent list → PDF / WhatsApp from the Chairman app (22 Nov 2026, owner: "Attendance absent list kaise share pdf download hoga" → "App se")
- `chairman.js` School → Attendance tab now has an **Absent list** card (`absCard`) above the graphs: a date picker (marked days, newest first, default latest), class-wise absent names with father and mobile, and "not marked" classes.
- **📄 Share / download PDF** (`absPdf`): `absPages` draws A4 pages (1240×1754, auto page breaks), `jpgPdf` wraps them as a small hand-built PDF (one JPEG per page, no library). Order: `SNMSISFiles.shareFile(name, b64, 'application/pdf')` (the APK's bridge already accepts PDF) → `shareImage` (first page picture) → `navigator.share` → download.
- **💬 WhatsApp list**: `absText(d)` as a wa.me text.
- Data comes only from `SC.att[date][cls]` (absent ids) — nothing new is saved.

### Palak Ma'am gets calling (23 Nov 2026, owner: "palak maam ke app me calling ka features add kariye")
- Default fee caller (when `settings.feeCallers` is not saved — it is not, on live) is now **Rati Ma'am OR Palak Srivastava Ma'am** (teacher name has the word "Palak"). `inc.php`: `sch_is_rati()` (old rule) + `sch_default_fee_caller()` = Rati or Palak; teacher.js `isPalak()`, `isFeeCaller()` = Rati or Palak.
- So Palak Ma'am gets, for every class: Connect → Fee calls (+ demand bill), Tour calls, Parent calls (PTM / event / absent), and the "📞 Fee calling — all classes" Home card.
- Homework share stays **Rati Ma'am only**: `sch_hw_sharer()` / `isHwSharer()` use the Rati-only rule.
- Test: feecaller-flow.php (Palak opens fees + calls_api; homework share 403 for her).

### Demand bill zoom (23 Nov 2026, owner: "calling me demand bill bahut achha diya hai but zoom nahi ho raha hai")
- The APK WebView has no page zoom, so `demandbill.js` has its own full-screen viewer `DemandBill.zoom()`: tap the bill picture or "🔍 Zoom bill" → pinch with two fingers, double-tap to zoom in/out, drag to move, buttons − / Fit / + / ✕ Close (mouse wheel on a computer). Pointer events on `#dbZoom` (`touch-action:none`); the image has `pointer-events:none` + `draggable=false` — without that the browser's native image drag cancels the drag after one move.
- Works everywhere `demandbill.js` is loaded: Teacher App fee calls, Chairman app, Salary app (Chairman calls), Sibling Demand Bill page. `DemandBill.close()` also closes the viewer.

### Paid / receipts shown while calling (23 Nov 2026, owner: "parents puchh lete kitna paid kiye kitna jama hai — vo bhi show kare to baat karne ke liye easy rahega")
- `teacher_api.php?a=fees` children now also carry `paid` (paise, all receipts this session from `ff_snapshot`) and `rcpts` (newest 8: no, date, amount paise).
- Teacher App Connect → Fee calls: each row shows "Jama ₹…" under the due; the call-result sheet has `feePaidBox(k)` (Jama, Baaki till today, old due, receipt list).
- `demandbill.js` sheet: new **💰 Fee account — kitna jama, kitna baaki** panel (`acct(B)`) above the bill, per child: session fee, concession, Jama, old due, Dena hai till <month>, Poore saal ka baaki, receipts with heads and months. Data is the same `a=bill` response (rupees) — no new API. Shows in every app that opens the demand bill.

### Class list — % only, one A4 page (23 Nov 2026, owner: "marks slip class ke according banao means ek page me aa jaye" + "bas percentage ho, name details ho")
- results.php → Marks slips → **🖨 Class list — % only (1 page)** (`classList(D)` in results.js): pop-up page with school header, class, students, class average, class teacher, then S.No · Student name · Father's name · Adm. No. · Percentage (highest % first — owner: "percentage ke according list class ka"; below 33% in red, "No marks" when nothing entered), Class Teacher / Principal sign lines.
- Percentage = `k.pct`, the same as the slip (grace inside, not shown). Row height and font follow the class size, and an onload script sets `--z` (print zoom) so the page never spills to a second sheet — checked with 30, 48, 70 and 90 children.

### Teacher App: homework share was dead since 20 Nov + Syllabus submit (24 Nov 2026, owner: "teachers syllabus kaise dekhenge or submit karne ka option nahi hai … jo homework update kar rahen hain vo show kaise hoga share karne ka pattern sab bug check karke batao")
- **Bug:** `teacher-hwshare.js` declared `let HWS` while teacher.js already has `const HWS` (homework-check labels) → "Identifier 'HWS' has already been declared", the whole file never ran: no Home card, no `vHwShare`, Rati Ma'am's Homework share was empty since it was added. Renamed to `HWSH` / `HWSHB`. Lesson: every teacher-*.js shares ONE global scope — check a new top-level name with `grep -n "\bNAME\b" school/teacher*.js` first.
- New `school/teacher-sylsub.js` (after teacher-hwshare.js): Planner → Syllabus card **📤 Submit syllabus to Principal** (`sylSubmit` → `sub: {at, by, n, done}` in the same `syl` record; "✓ Submitted …", or "Changed after submitting" when chapters were added / ticked later); teacher Home card **📘 My syllabus** (each class + subject done/total, submitted or not); Principal Home (`vPdash`) card **📤 Homework of all classes** → the homework-share screen. Cross-check → Syllabus tiles show "✓ submitted <date> / not submitted" and a "Submitted" KPI (teacher-ops.js `xSyl`).
- (24 Nov 2026, owner: "syllabus add karte waqt galat class me entry ho jaa rahi hai to edit ka option do") Syllabus → book **Select** mode now also has **"Wrong class or subject? Move these chapters to: [class — subject] · Move selected / Move whole book"** (`sylMove` in teacher-sylsub.js). Only the teacher's own class-subjects are offered (server rule `sch_teaches`). Chapters keep book, pages and finished date; exam ticks are dropped (exams differ per class) and both lists lose `sub` so the teacher submits again; a chapter already in the target (same name + book) is not copied twice. Chapter texts stay under the old class (re-add with 📄 + if needed). Opens the target class after moving.
- (24 Nov 2026, owner: "jo already save kiya gaya hai usse edit kaise kiya jayega") Editing a saved chapter was already there (tap the chapter name → `chapEdit`: name, book, pages, move up/down, remove) but nobody could see it — each chapter now shows **✏️ Edit** and the hint under the exam chips says so (teacher-work.js `vSyl` row).
- (24 Nov 2026, owner approved "1, 2, 3": topics in each chapter, month + exam at entry, edit everything in one table — "syllabus se hi lesson plan, CW/HW, test paper") New `school/teacher-sylgrid.js` (after teacher-sylsub.js): Planner → Syllabus → **📋 Edit syllabus table** (`go('plan',{m:'syl',tbl:1,key})`, `tgView`). One block per chapter: number, name, Done; book, from/to page, **Month** (`plan: 'YYYY-MM'` — the field app.js progress check and teacher.js lesson-plan auto fill already sort by); exam chips (`ex[]`); **Topics** (`topics[]`, one per line, "✨ Topics from chapter text" uses `chapTopics`); "Month X → empty rows below"; ↑ ↓ ✕; "+ Add chapter"; ONE "Save all changes" with a "Save in Class X — Subject?" confirm (wrong-class guard), duplicate name+book refused, renamed chapters keep their chapter text. "↩ Undo last save" = the list before the last table save, kept on that phone (`localStorage syl_undo|key`). List view shows "📅 Dec · 3 topics" on each chapter. Lesson plan "Auto fill from syllabus" already makes one period per topic (checked). Edits go through `DRAFT.tg` with oninput (no re-render while typing).

### Teacher App — Planner = Syllabus Hub (24 Nov 2026, owner: "syllabus me hi sab option galat — syllabus add, examination allocation, complete chapters, remaining chapters, test paper, revision alag-alag"; approved hub mockup; then "sab banakar add karke cross check karke dijiye")
- New `school/teacher-hub.js` (after teacher-sylgrid.js). Planner opens on **hub** (`P.m` default 'hub'): progress bar (done/total, next exam countdown, behind count) + 8 tiles: 📚 Syllabus entry (`syl`, old screen + table + submit), 🗓 Exam allocation (`exam`, `vHubExam`: chapter × exam checkboxes + month select, one Save → `ex[]`/`plan`, WhatsApp each exam's syllabus), ✅ Completed (`done`, newest first, Undo, "✓ Finished"), ⏳ Remaining (`left`, by month, behind pill, next-exam card with ≈ periods left = days/7 × weekly periods, "Tight" warning), 🔁 Revision (`rev`, `hubRevDue`: 1 week (`w1`) and 1 month (`m1`) after `done`, and the week before each allocated exam (`ex:<id>`); ✓ Revised → `rv[]` on the chapter; "As HW" copies a revision homework; WhatsApp list), 📄 Test paper (`paper`), 🗒 Lesson plan (`lp`), 📝 Notes. `planSeg` is replaced by "← Planner" + a scrolling section bar on every sub-screen (Notes tab too).
- Data: same `syl` record — no new kind or permission. Do NOT use the class `tw` in the Teacher App: teacher.css uses `.tw` for the welcome overlay (absolute, z-index 70) — a table wrapped in `.tw` covers the screen's buttons. Use your own wrapper (`.hxw`).
- teacher-ui.cjs step 07 now taps the "Lesson plan" tile first.
- (24 Nov 2026, same thread: "teachers absent → bell vacant, homework allocate nahi hota"; "homework cross-check ka easy pattern") New `school/teacher-classwork.js` (after teacher-hub.js):
  - Today → **📋 Aaj ke kaam** (teacher, not Principal mode): 🔁 **Arrangement today** — each `arr` bell with the absent teacher and **what to teach** (`cwWhatToTeach`: the week's lesson-plan line for that class + subject not yet in any diary of the last 21 days → else the next syllabus chapter (month plan first) + its first untaught topic → else "Revision: last topic"), suggested class work / homework, "Write diary"; 📕 **Homework to check today** (`dueHomework` per own class-subject → Check work); ✍️ **Homework not written yet** (own bells already over whose diary has no `hw`).
  - Check work (`vCheck` wrap): homework due + nothing saved yet → every present child starts ✓ Done (`DRAFT.chk.preset`), banner "tap only the defaulters"; **⚠️ Repeat** card for children with 3+ "not done" in 30 days (`R.miss` from `?a=checks`) with a Hindi + English parent WhatsApp.
  - Homework share (teacher-hwshare.js): `hwMissing(c, date, L)` — timetable subjects of that class that day (`cell`, activities left out) with no diary → an **auto** revision homework ("Revision — <last diary topic in 14 days>…"), shown with an "auto" pill and "(revision)" in the WhatsApp text; switch "Add auto revision homework" (`DRAFT.hwAuto`, on by default). Home card turns orange after 2:30 pm: "aaj ka homework class groups mein bhej dijiye".
- (24 Nov 2026, same thread: "jo bachche weak hain unke record track ho aur uspe work ho — book reading, maths, English grammar") **🌱 Learning Support**: `school/support_api.php` + `school/teacher-support.js` (TAB `support`, added to teacher.js `views` and the Principal-mode allow list; Home card for teachers, Principal Home card). Ladders 1–5 (0 = not checked): `readH` Hindi reading (akshar → kahani), `readE` English reading, `maths` (ginti → bhag), `gram` English grammar. Screens: home (class picker, count at level 1–2 per ladder, "Needs help" list, groups, all children with 4 mini bars), levels (class × ladder, tap 1–5, one Save = `?a=levels`), kid (tap levels, "↑ from" first level, pahade 2–20, reading log, parent WhatsApp with 15-minute home practice), group (date, "what did you do", everyone ✓ → tap ✗, Save = `?a=glog`, earlier days n/m, each child's % of days), gedit (name, ladder, time, children from any class, "+ Add the weak children of this class").
  - Server rules: levels / pahade / books = a teacher of the child's class (`sch_in_class`) or the Principal; groups = any teacher makes one (owner), only owner / Principal change, log or remove; Chairman reads only; parents never. Kinds `tchSkill` (r = sid: lv, hist ≤ 120, tables, books ≤ 200), `tchGrp`, `tchGrpLog` (r = gid|date) — `tch` prefix keeps them out of the legacy load. Test: `.github/jaanch/support-flow.php`.
- Cross-check (24 Nov 2026): teacher-ui.cjs run locally on this version vs the version before today's Teacher App work (same seed, same day): no new failure; 2 fewer (12-Console — the HWS clash — and 35-Coordinator). The steps that fail on both are the attendance/diary ones, because 24 Nov is a school holiday (Guru Nanak Jayanti) in the seed calendar. Step 08 now opens Notes from the hub tile.
- (24 Nov 2026, owner: "kuchh subject me class nahi show ho raha — English me Seema Ma'am me 3rd class") teacher.js `allocSync()` (after `alloc` / `grid` records and at the start of every `render`): an alloc row that is placed in the grid but has a saved weekly count `n` lower than its bells gets `n` = its bell count in memory. Every `(+a.n || 0) > 0` filter (my subjects, Planner, Syllabus Hub, cross-checks, coordinator) then shows it. A bell added by "+ Another subject or teacher" or the old ERP timetable could leave n = 0 and hide the class + subject from the teacher. If a class still does not show, that subject is not given to the teacher in the timetable at all.

### Online fee payment — QR on the demand bill, auto receipt (24 Nov 2026, owner: "school erp me auto fee collection upgrade karna hai and qr add karna hai demand bill me — pay karte he fee update karne ke baad receipt bhi bankar chala jaye")
- `school/feepay_lib.php` + `school/pay.php` (parent page, no login) + `school/pay_webhook.php`. Every demand bill (`demandbill_api.php` `a=bill` → `pay`, `a=bulk` → `pays[]`) carries a signed link `pay.php?b=<token>` (session · children on the bill · payable-till month, HMAC from `SCHOOL_PAY_SECRET` or `UPDATE_KEY`); `demandbill.js draw()` puts a **SCAN & PAY ONLINE** QR box under the total (vendor/qrcode.js is loaded by demandbill.js itself), the WhatsApp text gets the link, the sheet gets "Online pay page" button.
- Only when the SCHOOL's Razorpay keys are in config.php (`SCHOOL_RZP_KEY_ID/SECRET`, `SCHOOL_RZP_WEBHOOK_SECRET`, optional `SCHOOL_PAY_BANK`) AND the session is live in Fee Receipt. Without keys: no QR, nothing changes. **Money rule:** the Razorpay account must be the school's own (school PAN/bank) — Maakit never holds this money.
- pay.php shows what is payable TODAY from the Fee Receipt ledger (`fp_plan`): a live older session's dues first (own receipt, own series), then old due not yet on the card (added as "Old Due" head like Add Other Fee, `ofcAdj` logged), then heads oldest month first up to the bill's month (part-pay allowed). Order amount must equal the page amount (stale page → "changed just now").
- `fp_settle()` (checkout signature + payment fetched/captured, or webhook) makes receipts with **`ofc_write_receipt()`** — the receipt-writing part of `feecollect_api.php collect` was moved into feecollect_lib.php so the desk and online payment write the same receipt (same series, ledger, log, doubt cleared). Mode `Online`, deposit bank `fp_bank()`, remark "Online (Razorpay) pay_… · auto receipt", `online:{order,pid,via}`. Same principal-row lock as the desk; idempotent per order (`ofcPay` 'order_…' status created → paid | excess). Money more than today's dues (office took cash meanwhile) is NOT pushed into later months: status `excess` + an "EXTRA … office please check" log line.
- Receipt for the parent: `pay.php?rc=<signed ses~no>` (view / print / WhatsApp). Test `.github/jaanch/feepay-flow.php` (second server + fake Razorpay `rzp-fake/`; `fp_cfg` reads SCHOOL_RZP_*/SCHOOL_PAY_* from env only when the constant is not defined).
- (24 Nov 2026, owner: "syllabus me sabhi subject hai ya nahi dekh lo … karke do, time nahi hai" — no Principal session was available to read live data, and Claude never types PINs) Principal Home (`vPdash`, teacher-sylsub.js `sylAuditCard`) now checks it by itself on every open: **📚 Syllabus check — every teacher, every subject** = each timetable class + subject (`n > 0` after `allocSync`, activities skipped) per teacher: ✕ chapters not added / exams not set / ready · not submitted / ✓ ready, plus timetable subjects whose teacher record is missing; "Remind all" sends each teacher their own Hinglish list in Staff chat (`xRemind`).

### Full fee statement — every session (24 Nov 2026, owner: "Astha Tiwari class 10 ka fee pura detail 2024 session se aaj tak bana kar do, Chairman Sir ko dena hai — ye session pura March tak"; then "banakar do, sujhav mat do")
- No Principal session was available to read live data (Claude never types PINs), so the statement is a feature anyone with Chairman / Principal / office login opens for any child.
- `feecollect_api.php?a=statement&sid=[&from=2024-25]` (read only, same roles as Fee Receipt): for each session from `from` to `reg_session()`: the live ledger (`ofcLed`) or, if that session was never started, a ledger built from the old ERP fee card (`ofc_ledger_from_card`); heads (m, name, amt, paid incl. disc, disc, na), `oldDue` (`ofc_old_due` for live), receipts without cancelled ones. Paise.
- `school/feestatement.php` + `feestatement.js` (strict CSP, no inline script): search box or `?sid=` (`&tk=sal` for the Salary app token); header, child details, 4 boxes (paid in all sessions, old due in the current session, **total due till today** = current session heads up to this month + its old due, **total due till March** = whole current session + old due), session summary table, then per session month-wise table (heads, fee, concession, paid, due; coming months grey; "Due till today" row in the current session) and its receipts; sign lines Accountant / Principal / Chairman. A4 print / Save as PDF, Share link.
- Opened from: Chairman app profile action **Fee statement** (chairman.js, next to Demand bill), ERP Fee Report → **Fee Statement (all sessions)** and new look Fees (`v:fstmt`, demandbills-erp.js). Test: `.github/jaanch/feestatement-flow.php`.
- Siblings (25 Nov 2026, owner: "sibling nahi hai aur confusion ho raha hai, proper banaiye"): children with the same 10-digit mobile are brothers/sisters (same rule as Sibling Demand Bill). The statement page opens with a Family Fee Summary table (one row per child: paid, old due, due till today, due till March, family total), then one clear statement per child on its own A4 page (print breaks via `.pg.pb`). Labels are plain Hinglish-English; the old 'Balance' note is replaced by one formula note. Numbers come from `?a=statement` per child in JS — no server change.

### Astha Ma'am — syllabus ebooks added (24 Nov 2026, owner: sent the PG Maths Semester I syllabus photos MC0103T Complex Analysis and MC0104T Integral Equations and Calculus of Variations; "old me kuchh nahi change karna tha, bas jo syllabus add nahi usse add karna tha")
- Added only: `school/padhai/complex-analysis.html` (MC0103T, Units I–IV) and `school/padhai/integral-equations.html` (MC0104T, Units I–IV), built from the syllabus topics and the 'Books Recommended' list. Each topic: concept, definition, theorem, working, solved example; `data-id` ticks as before.
- `padhai/index.html`: Real Analysis, Hydrodynamics and their model papers unchanged; the two new books are added as extra cards.
- `teacher-study.js`: the old Real Analysis / Hydrodynamics countdown lines are unchanged; one extra line lists the new subjects, and the menu subtitle includes them. The card still hides after 28 Nov 2026 (old rule), so the new subjects also hide then.
- Exam dates for the new papers are NOT in the syllabus photos, so none are written; confirm with the university notice. Working steps are key-step outlines, not full textbook proofs.
- 2026-11-25 (Claude): `seed_lib.php sch_seed_mamta_syl()` (in `sch_seeds()`, flag `salSeed/mamta-syllabus-2026-27`): Mamta Ma'am's Hindi 6th–10th (+ Vyakaran, 10th Kshitij/Kritika) and Sanskrit 6th–8th syllabus from her register photos (owner 23 Nov; the 23 Nov commit never reached GitHub, re-done 25 Nov) → `syl` chapters with `book` + `ex`. Sections → exams: UT-1 ut1+hy, UT-2 ut2+hy, H.Y hy, UT-3 ut3+ann, UT-4 ut4+ann, Annual ann (6th Vyakaran UT-3 = ut3 only). Key uses her timetable subject name (exact, else combined "Hindi/Sanskrit"). Existing chapters (same name + book) keep `done`, only gain tags; nothing removed. Unclear in register: 9th Hindi ch 3 "संवदीन / संवाधीन".

### Astha Ma'am — theorem + expected-questions pages (26 Nov 2026, owner: "sabhi theorem add kar sakte ho or paper me kya ayega sab add kar lete to kal ke exam help ho jata"; asked which subject → "Dono")
- Added only: `school/padhai/ca-theorems.html` (MC0103T, 31 cards: every Unit I–IV theorem with exact statement + full proof, "Paper me kya aayega" table, 10 short answers, 7 solved problems) and `school/padhai/ie-theorems.html` (MC0104T, 23 cards, 8 short answers, 12 solved problems). Same template/KaTeX/`padhai.js` ticks (`data-book` ca-thm / ie-thm).
- `padhai/index.html`: two extra cards before "Daily routine"; nothing else changed. Expected-question lists are labelled as likely, not guaranteed.
- 26 Nov 2026 (later, owner: "saare equations application difinitions nahi hai please dekho or add karo"): both theorem pages gained 📖 Definitions (all units), 🧮 Equations & Formulas tables and 🛠️ Applications sections (nav: #defs #eqs #apps), inserted before Unit I. `ie-theorems.html` also gained T1.5 (Fredholm first kind with degenerate kernel, syllabus topic 1.7 that was missing). Nothing removed.

### Arrangement wing rule + Duty desk + Problem batao (27 Nov 2026, owner: "arrangement bell na samajh aane ke wajah se random class chal raha hai … 1st to 5th ke teacher 6 to 10 ka class nahi le sakte fir bhi arrangement lag jata hai … features use nahi kar paa rahe — find na kar pana yaa bug … sport teacher free rahte hain to unko attendance, arrangement bell, absent bachchon aur homework na karne walon ko message"; approved "6–10 ka teacher 1–5 le sakta hai, 1–5 ka teacher 6–10 kabhi nahi")
- **Wing rule** in all THREE arrangement copies — `app.js` and `teacher.js` (`clsWing`, `wingMap`, `isDutyT`, `wingOk`, `wingScore`, used inside `arrangementBase`) and `academics_schedule.php` (`ac_cls_wing`, `ac_wings`, `ac_wing_ok`, `ac_wing_score`, `ac_is_duty` inside `ac_arrange`). Wing 0 = PG/LKG/UKG, 1 = 1st–5th, 2 = 6th–10th; a teacher's wings = classes they teach in the timetable (alloc with n > 0 or placed in the grid). A teacher may take an arrangement only in their own wing or a LOWER one; a teacher with no class (Duty / sports teacher) may take any class. Score: same wing +20, Duty teacher +12, higher-wing teacher +4 (then the old same-subject / knows-class / fair-share terms). Nobody allowed → the slip stays empty (Principal sees it red). The Principal's dropdown only offers allowed teachers (same `canTake`). `ac_schedule_data()` now also returns `settings`. Test: `.github/jaanch/academics-arrangement.cjs` (wing block, JS vs PHP; fails on the old code: 6th went to a 2nd-class teacher).
- **Duty teacher** = `settings.dutyTeachers` (array of tids); not saved → the teacher named "Adarsh" (Adarsh Dubey Sir, sports). `inc.php sch_is_duty()` / JS `isDutyT()`. `inc.php sch_can_write` studAtt: the Duty teacher may write TODAY's attendance (`date|cls`) of a class whose class teacher is absent (`sch_ct_absent`: Staff Attendance absent or an approved leave). `teacher_api.php photos` allows the same.
- `school/duty_api.php` (kinds `tchReach` date|bell|cls, `tchSent` date|type|sid|subj, `tchBug` id — `tch` prefix keeps them out of the legacy load): `reached`/`reach` (substitute marks "I am in the class", today only; only the marker / Duty / Principal undo), `hwnot` (homework Not done / Half from `tchChk`, Duty / Principal / Chairman), `sent` (parent message marked sent), `bug` (any staff), `bugs` (Principal / Chairman), `bugdone` (Principal). The activity log gets only "Problem reported on screen …" — the words stay in `tchBug`.
- `school/teacher-duty.js` (loaded LAST in teacher.php; tabs `duty` and `bugs` are in teacher.js `views` and the Principal-mode allow list): Duty desk (Home card for the Duty teacher; ☰ Parents & staff → Duty desk): 🔁 Arrangement (time, class, absent → who goes, reached ✅ / ⏳ / ✗, empty bells red, Call), ✅ Attendance (classes whose class teacher is absent → `go('att',{c,duty:1})`; `vAtt` wrap shows only today's Mark screen), 🙋 Absent (every marked class → `msgText('absent')` WhatsApp, ✓ sent), 📕 Homework (`msgText('hw')`, ✓ sent). Arrangement slip (`teacher-classwork.js` Aaj ke kaam): bell time, "Now — go to Class X" / "Starts soon", "In place of …", ✅ I am in Class X button (10 min before to 30 min after the bell). In-app alert + vibrate 5 minutes before an arrangement bell, once per bell per phone (`ta_bellalert_<date>_<bell>`). 🐞 button in the header on every screen → sheet (screen, words, chips, last errors seen by the app) → Principal Home card "N problems reported" → `go('bugs')` (✓ Fixed / Open again). Test: `.github/jaanch/duty-flow.php`.
- Not done yet: phone notifications when the app is closed (needs a Teacher APK update), a Settings screen to choose the Duty teacher (default name rule for now).

### Teacher App — one pattern: Entry → Report & Message (27 Nov 2026, owner: "attendance entry, fir report — 1 day, 3 days, 75% se kam — aur message share … homework check me jo homework assign kiya gaya tha vohi show ho, jo nahi kiya bas usko tick karo aur submit … aise he sabhi"; then "ek baar me sabkuch think karke advance level ka banao")
- New `school/teacher-classroom.js` (after teacher-hwplus.js, BEFORE teacher-duty.js, which wraps `vAtt` again for the Duty teacher). Data formats unchanged.
- **Attendance (class teacher):** tabs ✅ Entry | 📊 Report & Message | ⋯ More (`.cr-tabs`). Report & Message (`P.m='rep'`, `P.f` today | abs3 | low): Today absent (today's `studAtt`), Absent 3 days in a row (the last 3 days whose attendance is saved, `crAttDays`), Below 75% (`pctOf` from `attstats`; 9th/10th text mentions the CBSE 75% rule). Each child: reason + WhatsApp (English + Hindi) + ✓ sent; "Send next" walks the unsent. More = tiles to Daily check / Students / Levels / Calendar / Register (the old screens, `P.m` kit | stu | bulk | cal | reg, "← More" chip). The attendance report card stays above Entry and those screens as before. Subject teachers: unchanged (Students view).
- **Classroom:** tabs ✍️ Diary | ✅ Check homework | 📊 Report & Message (`vDiary` replaced). **Check homework** (`vHwCheck`): for each of my class + subject (`allocList`), the homework of the LAST class (`crLastHw`: latest diary with homework in 21 days, any teacher) is pending until a check exists dated after it (`duty_api.php ?a=hwsum` → `last`). Big homework card, roll-number tiles (attendance tile look), everyone ✓, tap = not done → half → done, or type roll numbers; absent today greyed; Submit → `teacher_api.php ?a=check` with date = TODAY (not the due date any more) and `hw` = that homework text; then Report & Message opens if anyone did not do it. `sdToCheck` (badge, old Home card helpers) now returns this pending list. **Report & Message** (`vHwRep`, `P.f` today | x3 | pct): not done / half today (from today's checks), 3+ times "not done" in 30 days (`hwsum.miss`), class-wise % of today's check.
- **Diary:** the open bell's empty class work / homework boxes are pre-filled from the planned topic (`crPlan`: `sdTopics` → CW "Explained … with examples", HW "Read … again and write the question-answers"); a closed bell not written yet (time over) shows "✔ Save as planned" (`crQuickSave`, same `put('diary', …)` as diarySave; optional bells and signed days excluded).
- **Sent marks** are shared (`tchSent`): `duty_api.php ?a=sent` types abs | abs3 | low | hw | hw3 — Duty teacher / Principal any child, a teacher only children of a class he teaches (`sch_in_class`); `?a=sentlist&date=` for every staff login. `?a=hwsum`: teacher = only classes he is in; Principal / Chairman all. Tests: `.github/jaanch/duty-flow.php` (new block); `.github/browser/teacher-ui.cjs` steps 19 and 36 now drive Check homework (`.cr-hw`, `.tile.cr-t`, `.cr-list`) — local run 31 pass, the same steps fail as on the commit before (holiday-seed ones).
- Messages always go to one parent, never to the class group.
- Look (27 Nov 2026, owner: "make more improve in design and format"): shared helpers in teacher-classroom.js — `crTabs` (one white segmented bar, icon above label, active = tab colour, red count badge), `crStats` (count cards `t-red` / `t-amber` / `t-violet` / `t-green` with a pointer under the chosen one), `crHead`, `crEmpty` (icon + title + hint), `crAva` (photo or initials). Message lists: "x/y parents told" + progress bar, coloured reason pill, round WhatsApp button, "✓ Sent" pill, sticky "Send next · name (n/total)". Check homework: classes as a horizontal chip row (amber dot = to check, green = done), a notebook-style homework card (class tag, date, teacher), four counter boxes Done / Not done / Half / Absent. More = icon tiles in colour. teacher-ui.cjs step 19 reads the Not done box (`.cr-cnt .t-red`).
- Homework GIVEN as Entry → Report → Share (27 Nov 2026, owner: "some buttons are very large, slider very fast, class work homework assign karne ka bhi entry report share jaisa"): Classroom tabs = Diary | Check HW | **Report & Share** (attendance tab renamed Report & Share too). Report & Share has two groups of count cards: ✍️ Homework given — **Bells written** (`crDiaryView`: today's bells, written ✓ with topic + HW or "Not written" + Write/Edit, older empty days), **Class groups** (`crShareView`: one WhatsApp message per class with every subject's CW + HW of today — class teacher = whole class, others = own subjects; no child's name), **Absent catch-up** (`crCatchView`: children absent today in those classes → parent gets today's CW + HW; sent type `catch`, added to duty_api.php) — and ✅ Homework checked (Not done today, 3+ times, Class-wise). Opens on Bells written while a bell is unwritten, else Not done today.
- Sizes: tab bar 40 px single line (icon left, badge inline), count cards 20 px numbers, WhatsApp 36 px, Send next 40 px, Check HW tiles 4 per row (42 px photos), `.btn.submit` 46 px (was 52, teacher.css), Auto fill 36 px. Swipe between tabs (teacher-ux.js) needs |dx| > 140, |dy| < 40 and dx > 3 × dy, and never starts on `.cr-*` parts or the diary form; the tab slide animation is 0.42 s and 18 px (was 0.28 s, 36 px).
- **My day** (27 Nov 2026, owner: "advance aur best improvement karo"): `crMyDay()` in teacher-classroom.js replaces teacher-classwork.js `cwTodayCard` (same spot on Home, teachers only, not Principal mode). One card, the teacher's whole day: morning attendance per class-teacher class (Mark / WhatsApp count of unsent absent messages / ✓), every bell in order with three steps — ① check the last homework (only on the FIRST bell of that class + subject today; from `crHwState`), ② diary, ③ homework given / smart next homework — and one button for the next job (① Check HW → ② Save diary (`crQuickSave`) / Write diary → ✓); NOW row highlighted; evening "Share today's work" (class group messages + absent catch-up, active after 12:00). Progress ring = done / total.
- **Smart next homework** (`crNextHw`): the last homework of this class + subject continues with the same size and words — "Exercise 1.1 Q1 to Q5" → "Exercise 1.1 Q6 to Q10", "Ex 4.2 Q6-Q10" → "Q11-Q15", "प्रश्न 1 से 4" → "प्रश्न 5 से 8", "prashn 1-4" → "5-8"; no range found (or more than 41 questions) → the plain topic line. `crPlan` uses it for the pre-filled homework box and "Save as planned"; a second bell of the same class + subject on the same day with homework already written gets no second homework (double period).
- **Homework check report** (27 Nov 2026, owner: "jo homework cross check ho jaa raha hai usko report bhi show kare Adarsh Sir aur Principal Sir par, sabhi jin class ka homework check nahi hua hai vo bhi show kare"): teacher-duty.js `dutyHwBoard()` — every class + subject in the timetable (alloc n > 0) with the homework of its last class (`crLastHw`) and its check state from `duty_api.php ?a=hwsum` (now every class for the Duty teacher too, not only the Principal/Chairman): done (checked today: done / not done / half, who checked, names of children who did not do it, %), late (homework due, that subject's bell today is over, not checked → **Remind** = Staff chat message to the teacher), soon (bell later today), next (no class of that subject today), none (no homework given). Duty desk tab **📚 HW check** (`go('duty',{m:'chk',f})`, today only), a line on the Duty home card, and a Principal Home card "📚 Homework check today: n checked · n not checked · n later" → the same screen.
- **Who sent the message** (27 Nov 2026, owner: "jiska homework aur absent ka message share kiya jaa raha hai usko show kare ke bheja gaya aur jiske dwara bheja gaya"): every parent-message row (teacher-classroom.js `crMsgList`, Duty desk Absent / Homework lists) shows "✓ Sent by <name> · <time>" from the shared `tchSent` record (`by`, `at`; `crSentBy` / `dutyBy`); a mark made on this phone shows the teacher's own name at once. The same child + message type is shared between the class teacher, the subject teacher and the Duty teacher, so nobody sends it twice. Duty desk tab **📨 Sent** (`vDutyLog`, `duty_api.php ?a=sentlist`): every message marked sent that day — child, class, type (Absent today / 3 days / Below 75% / Homework not done / 3+ times / Absent catch-up), who and when, with a count per sender; Principal Home card "📨 n parent messages sent today" → that tab. Duty desk tabs are now a 3-column grid (6 tabs).
- **Homework not done — for everyone** (27 Nov 2026, owner: "Adarsh Sir me aur sabhi other me show kare koun koun sa bachcha homework karke nahi aya"): Classroom → Report & Share → Not done today / 3+ times now covers my own subjects AND every subject of the class I am class teacher of (hwsum already returns a class teacher's whole class), with "checked by"; the Duty teacher has Duty desk → 📕 Homework and 📚 HW check (names of children who did not do it), the Principal the same Duty desk.
- **Copy check by chapter** (27 Nov 2026, owner: "homework add kar diye ho to copy checking bhi add kardo — syllabus add hai to copy chapter ke according entry, checked complete or not"): Classroom → Check HW → switch 📕 Homework | 📓 Copy by chapter (`P.cm='copy'`, `vCopy`). Chapters = the syllabus (`syl`) of my class + subject (none → "Add syllabus" button to Plan → Syllabus); chapter chips show "n% complete" / "Taught · not checked" / "Not checked"; default = the latest taught chapter not yet checked. Everyone starts ✓ Complete, tap = ✗ Incomplete, Save → `duty_api.php ?a=copy` (kind `tchCopy`, r = cls|subj|chapter name ≤ 100 chars, one record per chapter, saved again to correct; POST = the subject teacher (`sch_teaches`) / Principal; GET = teachers of the class, Duty teacher, Principal, Chairman). After Save the same chapter stays open with the incomplete children and a parent message (sent type `copy`, "Sent by" shown). Test: duty-flow.php copy block.

### Fee Calling Report → Status: who gave a date, who has dues but was never reached (27 Nov 2026, owner: "kaise record track hoga — kitne jan ne date de diya hai aur kitne jan ka fee baaki hai but baat nahi hua hai")
- `callreport_api.php?a=status` (same roles as the report): every FAMILY (same 10-digit mobile; else the child) with fee due today from `ff_snapshot` (the calling lists' numbers), and its LATEST fee call this session (`acctCall`, not `initiated`), sorted into one group: `date` (Promised to pay, date today or ahead) · `missed` (date passed, nothing paid since the call) · `paid` (a receipt on/after the call date, or "Already paid") · `talked` (Call back later / Will visit school / promise without a date) · `noreach` (Not answered / Switched off / Wrong number) · `never` (no call this session). Company / FD families are left out and counted apart.
- `callreport.js` third mode **📊 Fee baaki — kiski kya sthiti** (`callreport.php?by=status`): count cards (families · date given · date passed · paid after the call · not talked), a line "Baat hui n · Baat nahi hui n (phone nahi uthaya / call nahi hua)", class filter, search, group tabs, table (children, mobile, due, status, last call + result, date given + amount, remark, who called), Excel (CSV) and Print. Links: Chairman app menu "Fee baaki — kiski kya sthiti", Teacher App fee callers (Connect → Fee calls). Test: `.github/jaanch/callstatus-flow.php`.

## 2026-11-27 — Family app: WhatsApp look

- `family-start.js` signed-in shell is now WhatsApp-style: green header, children as Status circles, Home as a chat list (Homework, Attendance, Fees, Notices, Class teacher, Results, Game, Quiz, Learning, Faculty) with unread badges and chip filters (All / Unread / Study / School).
- Homework and Notices open as chat bubbles on the wallpaper; other screens keep the real ERP nodes inside `.wa-page.fam-real-screen`. Bottom bar: Chats, Homework, Fees/Play, Progress, Updates.
- Unread state is kept on the device only (`localStorage sn_wa_seen`). No data, API or permission rule changed.
- CSS is appended at the end of `family.css`; rebuild assets with `prepare-assets.cjs`. `family-design.cjs` asserts the new classes.

## 2026-11-27 — Game Zone: Battle Arena (class test, rank, K/D, battles)

- **Today's Class Test** (`game_api.php` mode `today`): questions only from the topics in the latest class diary (today, else the last of the past 3 days). Sources: the AI pack for that topic and teacher-approved Quiz Duel questions with the same subject + topic, so it works without the AI key. Auto-checked, once per class day, outside the 4-rounds-a-day limit. Background pack making now does today's diary topics first.
- **Season rank**: one season per month. RP = month XP + battles (win +30, draw +10, loss −10, never below 0). Tiers Bronze → Silver → Gold → Platinum → Diamond → Crown → Ace → Conqueror with divisions V–I (`GM_TIERS` in `game_lib.php`). K/D = right ÷ wrong; also accuracy, seconds per right answer, best combo. Nothing is stored; everything is counted from `gameR`/`gameB` records each time.
- **Battle** (`bopp`, `bstart`, `bplay`; record `gameB`): both classmates get the same 5 questions; more right answers wins, a tie goes to the faster one. 3 battles started per day, one open battle per pair, the rival has 48 hours. Same class only.
- Students see the top 10 by short name plus their own place. Teachers/Principal see every student's test score, tier, RP, K/D and W-L-D in the Quiz Duel page (`tarena`).
- UI in `app.js` (`gArena`, `gRankCard`, `gBattleScreen`, `gBattleDone`, `gArenaTeacher`); styles `.arena-*` / `.tier-*` in `build/app.input.css`, rebuilt into `app.css` with Tailwind 3.4.17. Tests: `.github/jaanch/game-flow.php` Battle Arena block.

## 2026-11-27 — Family Zone: tomorrow, calendar, record, Gyaan Zone, classmates' tricks, settings; friendly game words

- Owner: words like Fight/Battle/Victory/Defeat/K-D are not right for children. The Game Zone now says **Challenge**, **Play**, "You won! 🎉", "Good try!", "points" and right/wrong counts. Keep it that way.
- New file `school/family-zone.js` (loaded after `app.js` in `index.php`): views `ptmr` (next school day: bells with time, subject, teacher, recess; exam that day; homework to finish; bag tick-list kept on the phone), `pcal` (month calendar with holidays/exams/events/PTM + the child's present/absent days), `prec` (session + month attendance, streak, exams, points, game level, 12 badges), `psyl` (exam chapters + date sheets), `pzone` (Gyaan Zone: tricks, basics, study tips, short stories, fun facts, extra class, classmates' tricks), `pset` (screen time on this phone: today, 7 days, daily break reminder; bigger text; language; PIN; log out). Screen time stays on the phone (`localStorage sn_use`); nothing is sent to the school.
- Status stories (WhatsApp-style rings on the Family home and the web parent home): word of the day, trick, fact, story, tip, plus teacher-approved classmates' posts. Gyaan content is original and lives in `GYAAN` in `family-zone.js`; check facts before adding.
- `pdata` now also returns `tt` (the child's class week timetable: subject + teacher per bell) and `attSum` (whole-session present/total from 1 April).
- `school/tips_api.php` (record `quizTip`, outside legacy sync): student posts a trick / formula / question (answer required) / fact, 3 a day; only a teacher of that class or the Principal approves; the class sees approved posts for 14 days with the student's short name. The teacher card sits on the Quiz Duel page.
- `family-start.js` chat list has rows for Tomorrow, Calendar, My record, Gyaan Zone, Exam syllabus (shown only when `family-zone.js` is on the server), and Settings in the ⋮ menu. Tests: `family-design.cjs` Family Zone block; `game-flow.php` tricks + pdata block.

## 2026-11-27 — Teacher App: class test & students' tricks (`teacher-arena.js`)

- Teachers mostly use the Teacher App, so the class-test report and the students'-tricks check now live there too (TAB `arena`, Home card "🎯 Class test & students' tricks", also on the Principal dashboard).
- Tricks tab: approve / "not now" (`tips_api.php`). Class test tab: took / average / below 60%, "help these children", not taken yet, class rank (`game_api.php?a=tarena`), and **Add a test question** for today's diary topic (`quiz_api.php?a=add`, goes straight into the class test, works without the AI key).

## 2026-11-27 — Student app wording: professional English

- Owner: use professional English for students. Game Zone: Review Round (was Revenge Round), Vocabulary Sprint (Word Bomb), Mental Maths (Maths Sprint), Quiz Duel, "Correct! / Excellent! / Not quite", "Remember", rewards and badges (not chests and stickers), level names Beginner → Legend. Family app: Learning Hub (was Gyaan Zone), Next school day, Achievements & record, Practice tab for students; story morals in English. Server messages in `game_api.php` and `tips_api.php` follow the same tone. Keep new student-facing text in this style.

## 2026-11-27 — Family app: premium home + student login with the mobile number

- Owner: the Family app must look better than the Teacher and Chairman apps. `fzHome()` in `family-zone.js` (live, no APK needed for changes) draws the home: indigo hero with greeting and child switch, "today at a glance" card (attendance ring, homework count, Game Zone level, days to the next exam), learning stories, class-test banner, quick-access grid, today's lessons rail, next school day, coming-up timeline, latest notice; the WhatsApp-style update list follows as "All updates". Styles `.fh-*` in `build/app.input.css`. The login art now uses the same indigo gradient.
- Students log in with the **family mobile number + PIN** (admission number still works from a link). `api.php` login `role=student, phone`: one child → that child; several children → the PIN picks the child; if two children share the PIN the app shows "Which student is logging in?" (`choose`) — names appear only after a correct PIN; `sid` must belong to that number. Test: `game-flow.php` student-phone block.

## 2026-11-27 — Family app: exam rank, rankers, homework & copy checks (fixes)

- **Fixed:** Half-Yearly marks are entered in Marks Entry (`progress_api.php`, kind `prcMarks`), but the Family app read only the old `marks` kind, so parents saw "No exam marks published yet". `pdata.term` now returns the Half-Yearly / Annual result per child, worked out exactly like the marks slip (`results.js`): PT 10 + NB 5 + SEA 5 + Term Exam 80, grace 28–32 → 33 added quietly, rank from real marks with every subject entered, a child's rank shown only in the upper half, and **rankers (1st–3rd) only from the upper half** of the class.
- **Fixed:** the Family home showed the Game Zone level ("Bronze II") where parents expect the class rank. The home now shows the exam rank (or grade) — or, before results, the homework completion %. Inside the Game Zone the level is labelled "Game Zone level" and the board "Game Zone leaderboard".
- `pdata.checks`: every homework check (`tchChk`: done / half / not) and chapter copy check (`tchCopy`: complete / incomplete) of the family's children this session. New view `pchk` (Homework & copy checks: totals, completion %, by subject, copy check by chapter, recent checks); a Results card, a Progress section on the home and a "Checks" quick-access tile. Badges add "Class ranker" and "Homework star".

## 2026-11-28 — Family App usage report (`famstats.php`)

- Owner: "kitne student login kiye hain kaise pata chalega". Principal / Chairman only. `famstats_api.php?a=data`: families logged in (parent login used at least once), students covered (child or parent), students' own logins, opened today / 7 days, own PIN set, 14-day trend (parents vs students), class-wise coverage, and the list of students whose family has never logged in, with a **Send invite** WhatsApp button (app link + login steps, English and Hindi) and CSV download.
- Daily opens: `sch_fam_seen()` in `inc.php` writes one `famSeen 'date|uid'` row per parent/student per day (at login and on the first request of a new day); `fam*` kinds are kept out of the legacy load. Counting started on 28 Nov 2026; "logged in" also counts older logins from `sch_users`.
- Links: Chairman app (next to the fee-status report), Teacher App Principal dashboard card "📱 Family App", web ERP menu "Family App Usage". Test: `game-flow.php` usage block.

## 2026-11-28 — Family app: student profile + photo, leave application, class-work test, rank 1st–5th only

- Owner: "bas 1st to 5th ka rank dikhaye, uske baad ka nahi". `pdata.term`: a child's own rank and the class rankers list show **only ranks 1–5**; others see the grade (replaces the upper-half rule).
- `pdata.kids[].info` (whitelist: adm, section, rollno, dob, gender, father, mother, phone, phone2, address, blood, admDate, house — never Aadhaar or other private fields) and `photo` (from `phoStu` → `phoImg`). View `pinfo` (Student profile); photo in the home hero and child chips.
- `school/famleave_api.php` (kind `famLeave`): parent/student applies (from–to, reason Illness / Family function / Travel / Other with note; up to 7 days back, 60 ahead, max 15 school days, no overlap), can withdraw while pending; the **class teacher or Principal** approves in the Teacher App (`teacher-arena.js`, tab Leave + Home card). An approved leave makes the attendance screen start that child as **L** on those days (`stOf(saved, list, date)` wrapped; only when attendance is not saved yet). Family view `pleave`.
- Class test: when a diary entry has no topic, its class work is used as the test topic (`gm_today_topics`). The Family home always shows the class-test card: ready / being prepared / done with score.

## 2026-11-28 — Family app: parent support (homework status, attendance strip, missed work, study graph, class stars, feedback, Hindi)

- Home: "Homework checked by teachers" (last 3 check days, ✓ / ½ / ✗ per subject), attendance strip of the last 14 school days (P / A / L), "Missed while absent" card; class stars (top 5 attendance %, top 5 homework done % with 5+ checks) with photos; rankers with photos. Calendar shows leave days (amber).
- `pdata`: `att[].leave` (studAtt `st[sid]=='L'`), `study[sid]` = {missed: diary topic/class work + homework on the child's absent days this session, syl: chapters total/done per subject of the class, absentDays}, `stars[cls]`, `photos` (stars + rankers, max 20, each < 120 KB). Rankers (`term.toppers`) now carry `sid`.
- View `pstudy` (Study progress: syllabus % per subject, missed lessons marked red, catch-up list by date, class stars). View `pfb` + `school/famfb_api.php` (kind `famFb`): star rating, "what you like most", suggestion / complaint, 5 a day; Principal / Chairman read and reply in `famstats.php` ("Parents' feedback"); the reply shows in the parent's app.
- Language: the language button becomes **EN | Hinglish | हिंदी** (`fzLangCtl` / `fzHiApply` in `family-zone.js`). Hindi translates Family labels from the `FZ_HI` dictionary; add new Family labels there. English ⇄ Hinglish still comes from `language.js`.
- Spacing on the Family home was tightened.

## 2026-11-28 — Family notifications (in-app bell + Android phone notifications, no Firebase)

- Owner: "bachcha absent ho, homework nahi kiya — message jaye". `school/famnotif_api.php?a=list[&since=]` builds notifications on the fly (nothing stored) for the login's own children, last 14 days: absent / leave (studAtt), homework not done / half (tchChk), copy not complete / incomplete (tchChk cp, tchCopy), today's homework written (diary, one per class per day), leave approved / not approved (famLeave), new notice, the school's reply to feedback (famFb). Each item has a stable id, `at`, `go` (view to open) and `sid`.
- Family app: 🔔 on the home hero with unread count (seen time in `localStorage sn_notif_seen`), view `pnotif` (Today / Yesterday / Earlier; tap opens the right screen for the right child). Refreshes every 3 minutes while open.
- Android (versionCode 4 / 2.2): `NotifyJob` (JobScheduler, every ~20 min, network required, persisted) calls the API with the saved login and posts up to 5 phone notifications (+ "N more"); the first check only sets the starting point. `MainActivity.Reports.setSession(token, role)` (called by family-zone.js) saves or clears the login; asks POST_NOTIFICATIONS on Android 13+; a notification tap opens the app on that screen (`go` extra, letters only).

## 2026-11-28 — Family app: simple home, homework report, parent sign, seen ticks, praise / care notes, voice

- Owner: "jo detail show kar rahe vo sab parents ke kaam ka nahi". The Family home now shows only what parents need: today's homework with status, teacher notes, attendance strip, missed work, class test, latest notice, 8 quick buttons (Homework, Attendance, Results, Notices, Leave, Fees / Game Zone, Next day, More). Learning stories, progress, stars and calendar sit inside "More for your child"; the WhatsApp-style list is collapsed under "All updates". View `pmore` lists every other screen.
- Homework report `phwr` (like the Principal's): every homework from the diary matched to the next homework check of that subject (check date after the homework date, or the same day with the same task text) → ✓ done / ½ half / ✗ not done / ⏳ not checked yet / 📝 due next class, with "checked by". The Homework tab opens it.
- `school/famcare_api.php`: `seen` (parent opened today's homework / notifications → famRead), parent's evening `sign` (done / partly / not → famSign; parents only), teacher `note` praise / care (famNote → also a notification), teacher `class` view per child: ✓✓ seen time, sign, and **"parent said done but the next check found it not done"**. Teacher App tab "Parents" + Home card (`teacher-arena.js`) with ⭐ / 🩺 preset notes.
- 🔊 Listen: homework read aloud in Hindi or English — Android `TextToSpeech` via `SNMSISFiles.speak` (app 2.3), browser speechSynthesis otherwise.

## 2026-11-28 — Family app: charts, attendance insights, daily kit check, richer design

- Owner: "graph add karne ko bola tha", "attendance or kya kya track karke dikha sakte hain", "design bahut sada". Charts are plain SVG helpers in `family-zone.js` (`fzBars`, `fzLine`, `fzDonut`, `fzSpark`, `fzLegend`) — no chart library, nothing to download.
- `pdata.study[sid]` (own children only) now also carries: `months` [{ym, p, n, cp, cn}] (child vs whole class per month, from studAtt), `weekday` (absences Mon–Sat), `present` / `absent` / `leave` counts (st 'L' = leave), `run` (longest absence in a row) and `kit` — the class teacher's daily check (tchKit `rows[sid]` → {date, d diary, i ID card, b book, u uniform}; 1 = brought, 0 = missing; last 30 days, max 14; other keys dropped).
- Game state returns `tests` — the child's last 12 finished class tests (today-mode rounds) {date, right, n}, for the score chart.
- New view `patt` "Attendance insights": donut (present / absent / leave), session days, above / below class average, **75% rule** (how many more days can be missed, or how many days in a row are needed to get back to 75%), present-in-a-row, longest absence, month-by-month bars with the class-average mark and 75% line, weekday pattern, daily kit check, link to the calendar. Home "Attendance" button, the attendance ring and the attendance strip open it.
- Charts also in: home "Progress at a glance" (attendance by month, homework by week, class tests — sparkline, or a bar when there is one point), Homework report (weekly homework done %), Results (subject-wise marks bars + class test score line), Study progress (syllabus donut). Home shows the daily kit card.
- Build note: run Tailwind **from the repo root** (`content` paths in `school/build/tailwind.config.js` are root-relative). Running it inside `school/` silently drops every utility class (`gap-2`, `chip` …).
- App 2.4 (versionCode 6): `family-start.js` adds the "Attendance insights" row and title.

## 2026-11-28 — Teacher App: Homework register (class-wise, child-wise) for Adarsh Sir, Rati Ma'am, Principal

- Owner: "Adarsh Sir, Rati Ma'am aur Principal Sir me class ke according, student ke according show kare ki homework done or not done".
- `duty_api.php?a=hwreg&from=&to=` (≤ 31 days, no future): `checks` = every homework check (tchChk) in those days with each child's done / half / not (+ task, checked by), `pending` = the latest diary homework per class + subject (last 14 days up to `to`) with no check after it (same rule as the Family app: a check dated later, or the same day with the same task). Principal, Chairman, Duty teacher (`sch_is_duty`, Adarsh Sir) and homework sharer (`sch_hw_sharer`, Rati Ma'am): every class; any other teacher: only own classes (`sch_in_class`).
- `school/teacher-hwreg.js` (after teacher-arena.js), view `hwreg` (added to teacher.js `views` and the allowed TAB list): Today / Yesterday / 7 days / 30 days; class cards (done %, children not done, subjects checked, ⏳ not checked yet) → class view (gradient header with done ring, each subject's check with who checked, pending chips, filters All / Not done / Half / All done) → child rows (photo, roll, ✓ / ½ / ✗ per subject for one day; done % bar and "n not done" with subjects for 7 / 30 days) → tap for each homework with date and checker. Home card for Adarsh Sir / Rati Ma'am, Principal dashboard card. Styles are injected by the file (`hr-*`, tone classes `hk-*` so the shared `t-*` classes are untouched).
- Test: duty-flow.php block (every class for Duty teacher / Rati, own class only for others, pending rule, 31-day and future limits).
