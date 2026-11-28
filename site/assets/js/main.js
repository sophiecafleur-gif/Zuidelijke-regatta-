/* Zuidelijke Regatta: interactions */
(function () {
  "use strict";

  /* ---------- CONFIG: fill these in ---------- */
  // Placeholder date of the first start. Change to the real date and time.
  const RACE_DATE = "2027-05-01T09:00:00+02:00";

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const H = document.documentElement;
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };
  const lang = () => (H.lang === "en" ? "en" : "nl");
  const t = (o) => o[lang()];
  window.ZR = { lang, t, store };

  /* ---------- clips ---------- */
  const V = "assets/video/";
  // order is chosen so the 4-column and 2-column grids fill without gaps
  const CLIPS = [
    { id: "9186d40d", nl: "De baan in de ochtendzon", en: "The course in the morning sun", wide: true },
    { id: "v-drone", nl: "Een acht van bovenaf", en: "An eight from above", big: true },
    { id: "v-sun", nl: "Tegen de zon in", en: "Into the sun", tall: true },
    { id: "c97e2fd4", nl: "Een acht langs het publiek", en: "An eight passing the crowd" },
    { id: "910b3678", nl: "Racen op de baan", en: "Racing down the course", wide: true },
    { id: "b6b5f3b5", nl: "Boot het water in", en: "Carrying the boat to the water" },
    { id: "v-eight", nl: "Op volle snelheid", en: "At full speed", big: true },
    { id: "v-launch", nl: "Avondtraining op het water", en: "Evening training on the water", tall: true },
    { id: "154a6419", nl: "Vanaf de kade", en: "From the quay" },
    { id: "32020e17", nl: "Het botenpark", en: "The boat park" },
    { id: "1f619e36", nl: "In de tent", en: "In the tent" },
    { id: "v-crews", nl: "Klaar om af te zetten", en: "Ready to push off", tall: true },
    { id: "v-above", nl: "Spatwater bij de haal", en: "Spray on the stroke", tall: true },
    { id: "57e2948d", nl: "Ploegen komen aan", en: "Crews arriving" },
    { id: "2e8b1d7f", nl: "Op de kant", en: "On the bank" },
    { id: "a1ac5d0d", nl: "Warming-up bij het botenhuis", en: "Warm-up by the boathouse" }
  ];
  // portrait phones get the portrait clips, wider screens the landscape regatta clips
  const PORTRAIT = matchMedia("(max-width: 760px) and (orientation: portrait)").matches;
  const HERO = PORTRAIT
    ? ["v-drone", "v-sun", "v-eight", "v-launch", "v-above", "v-crews"]
    : ["9186d40d", "c97e2fd4", "b6b5f3b5", "910b3678", "154a6419"];

  /* ---------- hero video playlist with crossfade ---------- */
  const vids = $$(".hv");
  const dots = $("#heroDots");
  let hi = 0, front = 0, heroTimer;
  HERO.forEach((id, i) => {
    const b = document.createElement("button");
    b.type = "button";
    b.setAttribute("aria-label", "Clip " + (i + 1));
    b.innerHTML = "<span></span>";
    b.addEventListener("click", () => playHero(i));
    dots.appendChild(b);
  });
  function playHero(i) {
    clearTimeout(heroTimer);
    hi = (i + HERO.length) % HERO.length;
    const next = vids[1 - front], cur = vids[front];
    const start = () => {
      next.currentTime = 0;
      const p = next.play(); if (p) p.catch(() => {});
      next.classList.add("is-on"); cur.classList.remove("is-on");
      front = 1 - front;
      const dur = Math.max(3, Math.min(9, (next.duration || 6) - 0.6));
      $$("button", dots).forEach((b, j) => {
        b.classList.toggle("on", j === hi);
        b.style.setProperty("--dur", dur + "s");
        const s = b.firstChild; s.style.animation = "none"; s.offsetWidth; s.style.animation = "";
      });
      heroTimer = setTimeout(() => playHero(hi + 1), dur * 1000);
    };
    next.src = V + HERO[hi] + ".mp4";
    next.poster = V + HERO[hi] + ".jpg";
    if (next.readyState >= 2) start(); else next.addEventListener("loadeddata", start, { once: true });
  }
  // first clip goes into the front video directly
  vids[0].src = V + HERO[0] + ".mp4";
  vids[0].poster = V + HERO[0] + ".jpg";
  if (reduce) {
    vids[0].classList.add("is-on");
  } else {
    front = 1; // so playHero loads clip 0 into vids[0], which is already visible
    playHero(0);
  }

  /* ---------- intro: video seen through the logo, then the curtain lifts ---------- */
  (function intro() {
    const el = $("#intro");
    if (!H.classList.contains("intro-on") || !el) { el && el.remove(); return; }
    try { sessionStorage.setItem("zr-intro", "1"); } catch (e) {}
    requestAnimationFrame(() => setTimeout(() => el.classList.add("grow"), 250));
    setTimeout(() => el.classList.add("out"), 2100);
    setTimeout(() => H.classList.remove("intro-on"), 2350);
    setTimeout(() => el.remove(), 3500);
  })();

  /* ---------- header ---------- */
  const hdr = $("#hdr");
  const hero = $(".hero");
  const onScroll = () => {
    hdr.classList.toggle("solid", scrollY > hero.offsetHeight - 90);
  };
  addEventListener("scroll", onScroll, { passive: true }); onScroll();
  const menuBtn = $("#menuBtn");
  menuBtn.addEventListener("click", () => {
    const open = !H.classList.contains("menu-open");
    H.classList.toggle("menu-open", open);
    menuBtn.setAttribute("aria-expanded", open);
  });
  $$("#nav a").forEach(a => a.addEventListener("click", () => { H.classList.remove("menu-open"); menuBtn.setAttribute("aria-expanded", "false"); }));
  const navMap = new Map($$("#nav a").map(a => [a.getAttribute("href").slice(1), a]));
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { navMap.forEach(a => a.classList.remove("active")); const a = navMap.get(e.target.id); a && a.classList.add("active"); }
  }), { rootMargin: "-45% 0px -50% 0px" });
  navMap.forEach((a, id) => { const s = document.getElementById(id); s && io.observe(s); });

  /* ---------- language ---------- */
  function setLang(l) {
    H.lang = l; store.set("zr-lang", l);
    $$("[data-set-lang]").forEach(b => b.setAttribute("aria-pressed", b.dataset.setLang === l));
    document.dispatchEvent(new CustomEvent("langchange"));
  }
  $$("[data-set-lang]").forEach(b => b.addEventListener("click", () => setLang(b.dataset.setLang)));
  $$("[data-set-lang]").forEach(b => b.setAttribute("aria-pressed", b.dataset.setLang === lang()));

  /* ---------- countdown: rolling digits ---------- */
  const odos = $$(".odo").map(o => {
    const n = +o.dataset.digits, cols = [];
    for (let i = 0; i < n; i++) {
      const c = document.createElement("span"); c.className = "col";
      c.innerHTML = "0123456789".split("").map(d => "<span>" + d + "</span>").join("");
      o.appendChild(c); cols.push(c);
    }
    return { unit: o.dataset.unit, n, cols };
  });
  const target = new Date(RACE_DATE).getTime();
  let cdTimer;
  function tick() {
    let diff = Math.max(0, target - Date.now());
    if (!diff) {
      clearInterval(cdTimer);
      $(".cd-row").innerHTML = '<p class="cd-done"><span data-l="nl">Het is wedstrijddag!</span><span data-l="en">It\'s race day!</span></p>';
      return;
    }
    const v = { d: Math.floor(diff / 864e5), h: Math.floor(diff / 36e5) % 24, m: Math.floor(diff / 6e4) % 60, s: Math.floor(diff / 1e3) % 60 };
    odos.forEach(o => {
      const str = String(Math.min(v[o.unit], 10 ** o.n - 1)).padStart(o.n, "0");
      o.cols.forEach((c, i) => { c.style.transform = "translateY(" + (-str[i] * 1) + "em)"; });
    });
  }
  tick(); cdTimer = setInterval(tick, 1000);

  /* ---------- lead words light up while scrolling ---------- */
  const leads = $$(".lead").map(p => {
    p.innerHTML = p.textContent.trim().split(/\s+/).map(w => '<span class="w">' + w + "</span>").join(" ");
    return $$(".w", p);
  });
  const leadSec = $(".lead-wrap");
  function lightLead() {
    const r = leadSec.getBoundingClientRect();
    const prog = reduce ? 1 : Math.min(1, Math.max(0, (innerHeight * 0.85 - r.top) / (r.height * 0.9)));
    leads.forEach(ws => { const k = Math.round(prog * ws.length); ws.forEach((w, i) => w.classList.toggle("lit", i < k)); });
  }
  addEventListener("scroll", lightLead, { passive: true }); lightLead();

  /* ---------- course map ---------- */
  const svg = $("#courseSvg");
  const NS = "http://www.w3.org/2000/svg";
  const lanes = $(".m-lanes", svg);
  for (let i = 1; i < 6; i++) {
    const y = 70 + i * (230 / 6), l = document.createElementNS(NS, "line");
    l.setAttribute("x1", 110); l.setAttribute("x2", 890); l.setAttribute("y1", y); l.setAttribute("y2", y);
    lanes.appendChild(l);
  }
  const trees = $(".m-trees", svg);
  for (let x = 12; x < 1000; x += 26) {
    const c = document.createElementNS(NS, "circle");
    c.setAttribute("cx", x + ((x * 7) % 9)); c.setAttribute("cy", 30 + ((x * 13) % 22)); c.setAttribute("r", 16 + ((x * 3) % 7));
    trees.appendChild(c);
  }
  const PINS = [
    { x: 11, y: 44, nl: ["Start", "De startlijn", "Ploegen liggen hier vast aan de startpontons. Na het startsignaal gaat het in één rechte lijn naar de finish."], en: ["Start", "The start line", "Crews are held at the start pontoons. After the signal it is one straight line to the finish."] },
    { x: 50, y: 44, nl: ["Halverwege", "Tussentijd", "Halverwege de baan wordt een tussentijd opgenomen. Hier zie je welke ploeg het tempo bepaalt."], en: ["Halfway", "Split time", "A split time is taken halfway down the course. This is where you see who sets the pace."] },
    { x: 89, y: 44, nl: ["Finish", "De finishlijn", "De laatste meters, de eindsprint en de finishfoto. Hier wordt de uitslag bepaald."], en: ["Finish", "The finish line", "The last metres, the final sprint and the photo finish. This is where results are decided."] },
    { x: 92.5, y: 10.5, nl: ["Jury", "Jurytoren", "De wedstrijdjury volgt elke race vanaf de toren bij de finish. Protesten dien je hier in."], en: ["Jury", "Judges' tower", "The race jury follows every race from the tower at the finish. Submit protests here."] },
    { x: 11.5, y: 86.5, nl: ["Botenhuis", "Botenhuis en secretariaat", "Rugnummers ophalen, boten optuigen en de ploegleidersvergadering."], en: ["Boathouse", "Boathouse and race control", "Collect bow numbers, rig boats and attend the team managers' meeting."] },
    { x: 51.5, y: 86, nl: ["Publiek", "Kade voor publiek", "Langs de kade sta je dicht op de baan. Hoe dichter bij de finish, hoe spannender."], en: ["Spectators", "Spectator quay", "The quay puts you close to the course. The closer to the finish, the tighter it gets."] },
    { x: 84.5, y: 86, nl: ["Tent", "Tent en terras", "Eten, drinken en na de prijsuitreiking het feest. Met Heineken van de tap."], en: ["Tent", "Tent and terrace", "Food, drinks and after the prize-giving the party. With Heineken on tap."] }
  ];
  const pinsEl = $("#pins");
  let pinSel = 2;
  PINS.forEach((p, i) => {
    const b = document.createElement("button");
    b.type = "button"; b.className = "pin"; b.textContent = i + 1;
    b.style.left = p.x + "%"; b.style.top = p.y + "%";
    b.addEventListener("click", () => { pinSel = i; renderPin(); });
    pinsEl.appendChild(b);
  });
  function renderPin() {
    const p = t(PINS[pinSel]);
    $$(".pin").forEach((b, i) => { b.setAttribute("aria-pressed", i === pinSel); b.setAttribute("aria-label", t(PINS[i])[0]); });
    $("#cpKicker").textContent = (pinSel + 1) + ". " + p[0];
    $("#cpTitle").textContent = p[1];
    $("#cpText").textContent = p[2];
  }
  renderPin();

  /* ---------- fields (provisional) ---------- */
  const FIELDS = [
    { code: "8+", type: "sweep", nl: "Eerstejaars heren", en: "Novice men", cat: { nl: "Eerstejaars", en: "Novice" } },
    { code: "8+", type: "sweep", nl: "Eerstejaars dames", en: "Novice women", cat: { nl: "Eerstejaars", en: "Novice" } },
    { code: "4+", type: "sweep", nl: "Eerstejaars heren", en: "Novice men", cat: { nl: "Eerstejaars", en: "Novice" } },
    { code: "4+", type: "sweep", nl: "Eerstejaars dames", en: "Novice women", cat: { nl: "Eerstejaars", en: "Novice" } },
    { code: "8+", type: "sweep", nl: "Club heren", en: "Club men", cat: { nl: "Club", en: "Club" } },
    { code: "8+", type: "sweep", nl: "Club dames", en: "Club women", cat: { nl: "Club", en: "Club" } },
    { code: "4−", type: "sweep", nl: "Open heren", en: "Open men", cat: { nl: "Open", en: "Open" } },
    { code: "4x", type: "scull", nl: "Eerstejaars dames", en: "Novice women", cat: { nl: "Eerstejaars", en: "Novice" } },
    { code: "2x", type: "scull", nl: "Club dames", en: "Club women", cat: { nl: "Club", en: "Club" } },
    { code: "1x", type: "scull", nl: "Open heren", en: "Open men", cat: { nl: "Open", en: "Open" } }
  ];
  let fFilter = "all";
  function renderFields() {
    $("#fieldList").innerHTML = FIELDS.map(f =>
      '<li class="' + (fFilter !== "all" && f.type !== fFilter ? "out" : "") + '"><span class="code">' + f.code + '</span><span class="name">' + t(f) + '</span><span class="cat">' + t(f.cat) + "</span></li>").join("");
  }
  $$("#fieldFilter button").forEach(b => b.addEventListener("click", () => {
    fFilter = b.dataset.f;
    $$("#fieldFilter button").forEach(x => x.setAttribute("aria-pressed", x === b));
    renderFields();
  }));
  renderFields();

  /* ---------- results (sample data) ---------- */
  let seed = 7;
  const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
  const crewNames = ["A", "B", "C", "D", "E", "F"];
  const fmt = (s) => { const m = Math.floor(s / 60), r = s - m * 60; return m + ":" + (r < 10 ? "0" : "") + r.toFixed(2); };
  const RESULTS = FIELDS.map((f, fi) => {
    const base = { "8+": 178, "4+": 198, "4−": 192, "4x": 190, "2x": 206, "1x": 222 }[f.code] + (f.nl.includes("dames") ? 18 : 0) + (f.cat.nl === "Eerstejaars" ? 9 : 0);
    const mk = (offset) => crewNames.map((c, i) => {
      const fin = base + offset + rnd() * 9 + i * 0.4;
      return { lane: i + 1, crew: { nl: "Voorbeeldploeg " + c, en: "Sample crew " + c }, split: fin * 0.492 + rnd() * 1.2, fin };
    }).sort((a, b) => a.fin - b.fin);
    return { heat: mk(2.5), final: mk(0) };
  });
  const resField = $("#resField"), resSearch = $("#resSearch");
  let round = "final";
  function fillSelect() {
    const v = resField.value || "0";
    resField.innerHTML = FIELDS.map((f, i) => '<option value="' + i + '">' + f.code + " " + t(f) + "</option>").join("");
    resField.value = v;
  }
  function renderRes() {
    const rows = RESULTS[+resField.value || 0][round];
    const q = resSearch.value.trim().toLowerCase();
    const win = rows[0].fin;
    $("#resTable tbody").innerHTML = rows.map((r, i) => {
      const name = t(r.crew);
      const hit = q && name.toLowerCase().includes(q);
      return '<tr class="' + (i === 0 ? "p1 " : "") + (hit ? "hit" : "") + '"><td class="pos">' + (i + 1) + "</td><td>" + r.lane + '</td><td class="crew">' + name +
        '</td><td class="num">' + fmt(r.split) + '</td><td class="num">' + fmt(r.fin) + '</td><td class="num">' + (i ? "+" + (r.fin - win).toFixed(2) : "") + "</td></tr>";
    }).join("");
  }
  resField.addEventListener("change", renderRes);
  resSearch.addEventListener("input", renderRes);
  $$("#resRound button").forEach(b => b.addEventListener("click", () => {
    round = b.dataset.r;
    $$("#resRound button").forEach(x => x.setAttribute("aria-pressed", x === b));
    renderRes();
  }));
  fillSelect(); renderRes();

  /* ---------- gallery + lightbox ---------- */
  const gal = $("#gallery");
  CLIPS.forEach((c, i) => {
    const b = document.createElement("button");
    b.type = "button"; b.className = "g-item" + (c.wide ? " wide" : "") + (c.tall ? " tall" : "") + (c.big ? " big" : "");
    b.innerHTML = '<img src="' + V + c.id + '.jpg" alt="" loading="lazy"><video muted loop playsinline preload="none"></video><span class="g-cap"></span>';
    const v = $("video", b);
    b.addEventListener("mouseenter", () => { if (!v.src) v.src = V + c.id + ".mp4"; const p = v.play(); p && p.catch(() => {}); b.classList.add("playing"); });
    b.addEventListener("mouseleave", () => { v.pause(); b.classList.remove("playing"); });
    b.addEventListener("click", () => openLb(i));
    gal.appendChild(b);
  });
  function capGallery() { $$(".g-item", gal).forEach((b, i) => { $(".g-cap", b).textContent = t(CLIPS[i]); b.setAttribute("aria-label", t(CLIPS[i])); }); }
  capGallery();
  const lb = $("#lightbox"), lbv = $("#lbVideo");
  let lbi = 0, lastFocus;
  function openLb(i) {
    lbi = (i + CLIPS.length) % CLIPS.length;
    lbv.src = V + CLIPS[lbi].id + ".mp4"; lbv.poster = V + CLIPS[lbi].id + ".jpg";
    if (lb.hidden) { lastFocus = document.activeElement; lb.hidden = false; $("#lbClose").focus(); }
    const p = lbv.play(); p && p.catch(() => {});
  }
  function closeLb() { lbv.pause(); lb.hidden = true; lastFocus && lastFocus.focus(); }
  $("#lbClose").addEventListener("click", closeLb);
  $("#lbPrev").addEventListener("click", () => openLb(lbi - 1));
  $("#lbNext").addEventListener("click", () => openLb(lbi + 1));
  lb.addEventListener("click", e => { if (e.target === lb) closeLb(); });
  addEventListener("keydown", e => {
    if (lb.hidden) return;
    if (e.key === "Escape") closeLb();
    if (e.key === "ArrowLeft") openLb(lbi - 1);
    if (e.key === "ArrowRight") openLb(lbi + 1);
  });

  /* ---------- contact ---------- */
  const mail = $("#mailAddr").textContent.trim();
  $("#copyMail").addEventListener("click", () => {
    const ok = () => { $("#copied").textContent = t({ nl: "Adres gekopieerd.", en: "Address copied." }); };
    const fallback = () => {
      const r = document.createRange(); r.selectNodeContents($("#mailAddr"));
      const s = getSelection(); s.removeAllRanges(); s.addRange(r);
      $("#copied").textContent = t({ nl: "Adres geselecteerd. Kopieer met Ctrl+C of Cmd+C.", en: "Address selected. Copy with Ctrl+C or Cmd+C." });
    };
    if (navigator.clipboard) navigator.clipboard.writeText(mail).then(ok, fallback); else fallback();
  });
  $("#cform").addEventListener("submit", e => {
    e.preventDefault();
    const name = $("#cName").value.trim(), msg = $("#cMsg").value.trim(), topic = $("#cTopic").value;
    const out = $("#formMsg");
    if (!name || !msg) {
      out.textContent = t({ nl: "Vul je naam en een bericht in.", en: "Enter your name and a message." });
      (!name ? $("#cName") : $("#cMsg")).focus();
      return;
    }
    const href = "mailto:" + mail + "?subject=" + encodeURIComponent("Zuidelijke Regatta: " + topic) + "&body=" + encodeURIComponent(msg + "\n\n" + name);
    out.textContent = t({ nl: "Je mailprogramma opent met dit bericht. Opent er niets? Mail dan naar " + mail + ".", en: "Your email app opens with this message. Nothing opened? Email " + mail + "." });
    location.href = href;
  });

  $("#year").textContent = new Date().getFullYear();

  document.addEventListener("langchange", () => { renderPin(); renderFields(); fillSelect(); renderRes(); capGallery(); lightLead(); });
})();
