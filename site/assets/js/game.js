/* "Roei je eigen race": timing-based rowing mini game */
(function () {
  "use strict";
  const { t, store } = window.ZR;
  const cv = document.getElementById("gameCanvas");
  const ctx = cv.getContext("2d");
  const W = 1200, Hh = 420;
  const dpr = Math.min(2, window.devicePixelRatio || 1);
  cv.width = W * dpr; cv.height = Hh * dpr; ctx.scale(dpr, dpr);

  const C = { gold: "#DAA520", goldSoft: "#ECC45C", green: "#004225", blue: "#2B3A67", deep: "#1F2B4F", white: "#FFFFFF", water1: "#4A7DB0", water2: "#2F5E8F" };
  const FONT = '"Archivo","Helvetica Neue",Arial,sans-serif';
  const SERIF = '"Libre Baskerville",Georgia,serif';

  const DIST = 250, I = 4.3, DRAG = 0.6, DRIVE = 0.25, PERIOD = 0.85, PX = 14;
  const LEVELS = [{ q: 0.88, T: 0.92 }, { q: 1.04, T: 0.9 }, { q: 1.17, T: 0.86 }];
  let level = 1;

  const S = { state: "idle", time: 0, cd: 0, msg: null, msgT: 0, result: null };
  const mkBoat = () => ({ x: 0, v: 0, drive: 0, acc: 0, phase: 0, lastStroke: -1, spm: 0 });
  let P = mkBoat(), R = mkBoat(), meter = 0, rivalClock = 0;

  const TXT = {
    ready: { nl: ["Klaar?", "Let op…", "Af!"], en: ["Ready?", "Attention…", "Go!"] },
    perfect: { nl: "Perfect!", en: "Perfect!" }, good: { nl: "Goed", en: "Good" },
    early: { nl: "Te vroeg", en: "Too early" }, late: { nl: "Te laat", en: "Too late" }, miss: { nl: "Gemist", en: "Missed" },
    toGo: { nl: "nog", en: "to go" }, idle: { nl: "Kies een niveau en start de race", en: "Pick a level and start the race" },
    hint: { nl: "Spatie of tik = haal", en: "Space or tap = stroke" },
    win: { nl: "Gewonnen!", en: "You won!" }, lose: { nl: "Net niet", en: "Just missed it" },
    again: { nl: "Nog een keer? Druk op Start.", en: "Again? Press Start." },
    best: { nl: "Beste tijd", en: "Best time" }, none: { nl: "nog geen tijd", en: "no time yet" },
    you: { nl: "Jij", en: "You" }, rival: { nl: "Tegenstander", en: "Rival" }
  };

  const fmt = s => s.toFixed(2) + " s";
  const bestKey = () => "zr-best-" + level;
  function showBest() {
    const b = parseFloat(store.get(bestKey()));
    document.getElementById("gameBest").textContent = t(TXT.best) + ": " + (b ? fmt(b) : t(TXT.none));
  }

  function start() {
    P = mkBoat(); R = mkBoat(); meter = 0; rivalClock = 0.3;
    S.state = "countdown"; S.cd = 0; S.time = 0; S.msg = null; S.result = null;
    loop.run();
    cv.focus({ preventScroll: true });
  }

  function stroke() {
    if (S.state === "idle" || S.state === "done") { start(); return; }
    if (S.state !== "race") return;
    let q, m;
    if (meter < 0.45) { q = 0.15; m = TXT.early; }
    else if (meter < 0.78) { q = 0.6; m = TXT.good; }
    else if (meter <= 1.0) { q = meter > 0.85 && meter < 0.97 ? 1.1 : 1.0; m = q > 1 ? TXT.perfect : TXT.good; }
    else { q = Math.max(0.45, 1 - (meter - 1) * 2); m = TXT.late; }
    applyStroke(P, q);
    meter = 0; flash(m);
  }
  function applyStroke(b, q) {
    b.drive = DRIVE; b.acc = (q * I) / DRIVE; b.phase = 0;
    if (b.lastStroke >= 0) b.spm = Math.round(60 / Math.max(0.3, S.time - b.lastStroke));
    b.lastStroke = S.time;
  }
  function flash(m) { S.msg = m; S.msgT = 0.7; }

  function stepBoat(b, dt) {
    if (b.drive > 0) { const d = Math.min(dt, b.drive); b.v += b.acc * d; b.drive -= d; }
    b.v -= DRAG * b.v * dt;
    b.x += b.v * dt;
    b.phase += dt;
  }

  function update(dt) {
    if (S.state === "countdown") {
      S.cd += dt;
      if (S.cd >= 2.4) { S.state = "race"; flash({ nl: TXT.ready.nl[2], en: TXT.ready.en[2] }); }
      return;
    }
    if (S.state !== "race") return;
    S.time += dt;
    meter += dt / PERIOD;
    if (meter > 1.3) { meter = 0; flash(TXT.miss); }
    // rival rows on its own clock with a little noise
    const L = LEVELS[level];
    rivalClock -= dt;
    if (rivalClock <= 0) { applyStroke(R, L.q * (0.95 + Math.random() * 0.1)); rivalClock = L.T * (0.96 + Math.random() * 0.08); }
    stepBoat(P, dt); stepBoat(R, dt);
    if (S.msgT > 0) S.msgT -= dt;
    if (P.x >= DIST || R.x >= DIST) finish();
  }

  function finish() {
    // interpolate exact finish times
    const tp = S.time - Math.max(0, P.x - DIST) / Math.max(0.1, P.v);
    const tr = S.time - Math.max(0, R.x - DIST) / Math.max(0.1, R.v);
    const pDone = P.x >= DIST, rDone = R.x >= DIST;
    const won = pDone && (!rDone || tp <= tr);
    // if the rival finished first, estimate the player's time at current pace
    const myTime = pDone ? tp : S.time + (DIST - P.x) / Math.max(0.5, P.v);
    S.result = { won, time: myTime, margin: Math.abs((pDone ? tp : myTime) - (rDone ? tr : S.time + (DIST - R.x) / Math.max(0.5, R.v))) };
    if (won) {
      const b = parseFloat(store.get(bestKey()));
      if (!b || myTime < b) store.set(bestKey(), myTime.toFixed(2));
      showBest();
    }
    S.state = "done";
  }

  /* ---------- drawing ---------- */
  function drawWater(cam) {
    const g = ctx.createLinearGradient(0, 0, 0, Hh);
    g.addColorStop(0, C.water1); g.addColorStop(1, C.water2);
    ctx.fillStyle = g; ctx.fillRect(0, 0, W, Hh);
    // bank with trees at the top
    ctx.fillStyle = "#2E5B3A"; ctx.fillRect(0, 0, W, 46);
    ctx.fillStyle = "#1F4A2B";
    const off = (cam * PX * 0.6) % 60;
    for (let x = -60; x < W + 60; x += 60) { ctx.beginPath(); ctx.arc(x - off, 30, 26, 0, 7); ctx.fill(); ctx.beginPath(); ctx.arc(x - off + 30, 22, 20, 0, 7); ctx.fill(); }
    // ripples
    ctx.strokeStyle = "rgba(255,255,255,.08)"; ctx.lineWidth = 2;
    for (let i = 0; i < 26; i++) {
      const x = ((i * 173 - cam * PX) % (W + 200) + W + 200) % (W + 200) - 100, y = 70 + ((i * 97) % 330);
      ctx.beginPath(); ctx.moveTo(x, y); ctx.quadraticCurveTo(x + 20, y - 4, x + 40, y); ctx.stroke();
    }
    // lane buoys every 4 m
    ctx.fillStyle = C.gold;
    [96, 220, 344].forEach(y => {
      const start = Math.floor((cam - 30) / 4) * 4;
      for (let m = start; m < cam + 100; m += 4) { const sx = toX(m, cam); ctx.beginPath(); ctx.arc(sx, y, 4, 0, 7); ctx.fill(); }
    });
    // distance markers
    ctx.font = "700 16px " + FONT; ctx.textAlign = "center";
    for (let m = 0; m <= DIST; m += 50) {
      const sx = toX(m, cam);
      if (sx < -50 || sx > W + 50) continue;
      if (m === DIST) {
        for (let y = 56; y < Hh; y += 16) { ctx.fillStyle = ((y / 16) | 0) % 2 ? C.white : C.deep; ctx.fillRect(sx - 4, y, 8, 16); }
        ctx.fillStyle = C.white; ctx.fillText("FINISH", sx, 70);
      } else {
        ctx.fillStyle = "rgba(255,255,255,.55)"; ctx.fillRect(sx - 1, 56, 2, Hh - 56);
        ctx.fillStyle = C.white; ctx.fillText(m === 0 ? "START" : m + " m", sx, 70);
      }
    }
  }
  const toX = (m, cam) => 330 + (m - cam) * PX;

  function drawBoat(b, y, cam, hull, suit, label) {
    const len = 13 * PX, bow = toX(b.x, cam), stern = bow - len;
    ctx.save();
    // wake
    ctx.strokeStyle = "rgba(255,255,255,.35)"; ctx.lineWidth = 2;
    const wl = Math.min(140, b.v * 14);
    ctx.beginPath(); ctx.moveTo(stern, y - 6); ctx.lineTo(stern - wl, y - 14); ctx.moveTo(stern, y + 6); ctx.lineTo(stern - wl, y + 14); ctx.stroke();
    // oars: drive sweeps them back, recovery brings them forward
    const cyc = Math.min(1, b.phase / 0.9);
    const ang = cyc < DRIVE / 0.9 ? -0.7 + 1.4 * (cyc / (DRIVE / 0.9)) : 0.7 - 1.4 * ((cyc - DRIVE / 0.9) / (1 - DRIVE / 0.9));
    ctx.strokeStyle = C.deep; ctx.lineWidth = 3;
    for (let i = 0; i < 4; i++) {
      const rx = stern + len * (0.22 + i * 0.16), side = i % 2 ? 1 : -1, ln = 58;
      ctx.beginPath(); ctx.moveTo(rx, y);
      const ex = rx - Math.sin(ang) * ln, ey = y + side * Math.cos(ang) * ln;
      ctx.lineTo(ex, ey); ctx.stroke();
      ctx.fillStyle = C.gold; ctx.fillRect(ex - 5, ey - 3, 10, 6);
    }
    // hull
    ctx.fillStyle = hull;
    ctx.beginPath(); ctx.moveTo(bow, y); ctx.quadraticCurveTo(bow - len * 0.3, y - 10, stern + 8, y - 8); ctx.lineTo(stern, y); ctx.lineTo(stern + 8, y + 8); ctx.quadraticCurveTo(bow - len * 0.3, y + 10, bow, y); ctx.fill();
    // rowers + cox
    for (let i = 0; i < 4; i++) {
      const rx = stern + len * (0.22 + i * 0.16) - Math.sin(ang) * 6;
      ctx.fillStyle = suit; ctx.beginPath(); ctx.ellipse(rx, y, 9, 7, 0, 0, 7); ctx.fill();
      ctx.fillStyle = "#E8C4A8"; ctx.beginPath(); ctx.arc(rx + 2, y, 4.5, 0, 7); ctx.fill();
    }
    ctx.fillStyle = suit; ctx.beginPath(); ctx.arc(stern + 14, y, 6, 0, 7); ctx.fill();
    // label
    ctx.font = "600 14px " + FONT; ctx.textAlign = "left"; ctx.fillStyle = C.white;
    ctx.fillText(label, Math.max(12, stern), y - 36);
    ctx.restore();
  }

  function drawHud() {
    // panel
    ctx.fillStyle = "rgba(31,43,79,.82)"; ctx.fillRect(16, 60, 230, 94);
    ctx.fillStyle = C.white; ctx.textAlign = "left";
    ctx.font = "700 34px " + FONT; ctx.fillText(S.time.toFixed(1) + " s", 30, 100);
    ctx.font = "500 15px " + FONT;
    ctx.fillText(Math.max(0, DIST - P.x).toFixed(0) + " m " + t(TXT.toGo) + "   " + (P.spm || 0) + " spm", 30, 126);
    ctx.fillText((P.v * 3.6).toFixed(1) + " km/h", 30, 145);
    // stroke meter
    const mx = W / 2 - 220, my = Hh - 46, mw = 440, mh = 18;
    ctx.fillStyle = "rgba(31,43,79,.82)"; ctx.fillRect(mx - 12, my - 30, mw + 24, mh + 44);
    ctx.fillStyle = "rgba(255,255,255,.25)"; ctx.fillRect(mx, my, mw, mh);
    const sc = mw / 1.3;
    ctx.fillStyle = C.gold; ctx.fillRect(mx + 0.78 * sc, my, 0.22 * sc, mh);
    ctx.fillStyle = C.goldSoft; ctx.fillRect(mx + 0.85 * sc, my, 0.12 * sc, mh);
    ctx.fillStyle = C.white; ctx.fillRect(mx + Math.min(1.3, meter) * sc - 2, my - 6, 4, mh + 12);
    ctx.font = "500 13px " + FONT; ctx.textAlign = "left"; ctx.fillText(t(TXT.hint), mx, my - 10);
    if (S.msg && S.msgT > 0) {
      ctx.textAlign = "right"; ctx.font = "700 16px " + FONT; ctx.fillStyle = S.msg === TXT.perfect ? C.goldSoft : C.white;
      ctx.fillText(t(S.msg), mx + mw, my - 10);
    }
  }

  // marker for the rival when it is off screen
  function drawGap(cam) {
    const sx = toX(R.x, cam), gap = R.x - P.x;
    if (sx > 40 && sx - 13 * PX < W - 40) return;
    const ahead = sx >= W - 40, x = ahead ? W - 24 : 24, y = 158;
    ctx.fillStyle = C.white; ctx.beginPath();
    ctx.moveTo(x + (ahead ? 12 : -12), y); ctx.lineTo(x, y - 10); ctx.lineTo(x, y + 10); ctx.fill();
    ctx.font = "700 16px " + FONT; ctx.textAlign = ahead ? "right" : "left";
    ctx.fillText(t(TXT.rival) + " " + (gap > 0 ? "+" : "−") + Math.abs(gap).toFixed(0) + " m", ahead ? x - 8 : x + 8, y + 6);
  }

  function banner(lines, sub) {
    ctx.fillStyle = "rgba(0,49,27,.78)"; ctx.fillRect(0, Hh / 2 - 70, W, 140);
    ctx.textAlign = "center"; ctx.fillStyle = C.white;
    ctx.font = "700 44px " + SERIF; ctx.fillText(lines, W / 2, Hh / 2 + 4);
    if (sub) { ctx.font = "500 18px " + FONT; ctx.fillStyle = C.goldSoft; ctx.fillText(sub, W / 2, Hh / 2 + 40); }
  }

  function draw() {
    const cam = Math.max(P.x, 0);
    drawWater(cam);
    drawBoat(R, 158, cam, C.white, C.blue, t(TXT.rival));
    drawBoat(P, 282, cam, C.gold, C.green, t(TXT.you));
    if (S.state === "race" || S.state === "countdown") { drawHud(); drawGap(cam); }
    if (S.state === "idle") banner(t(TXT.idle), t(TXT.hint));
    if (S.state === "countdown") banner(t(TXT.ready)[Math.min(2, Math.floor(S.cd / 0.8))]);
    if (S.state === "done") {
      const r = S.result;
      banner((r.won ? t(TXT.win) : t(TXT.lose)) + "  " + fmt(r.time), (r.won ? "+" : "−") + r.margin.toFixed(2) + " s.  " + t(TXT.again));
    }
  }

  const loop = {
    on: false, last: 0,
    run() { if (this.on) return; this.on = true; this.last = performance.now(); requestAnimationFrame(this.frame); },
    frame: (now) => {
      const dt = Math.min(0.05, (now - loop.last) / 1000); loop.last = now;
      update(dt); draw();
      if (S.state === "race" || S.state === "countdown") requestAnimationFrame(loop.frame); else loop.on = false;
    }
  };

  /* ---------- input ---------- */
  cv.tabIndex = 0;
  cv.addEventListener("pointerdown", e => { e.preventDefault(); stroke(); });
  document.getElementById("gameStroke").addEventListener("pointerdown", e => { e.preventDefault(); stroke(); });
  document.getElementById("gameStart").addEventListener("click", start);
  addEventListener("keydown", e => {
    if (e.code !== "Space" && e.key !== " ") return;
    const tag = (document.activeElement && document.activeElement.tagName) || "";
    if (/INPUT|TEXTAREA|SELECT/.test(tag)) return;
    if (S.state === "race" || S.state === "countdown" || document.activeElement === cv) {
      e.preventDefault(); if (!e.repeat) stroke();
    }
  });
  document.querySelectorAll("#gameLevel button").forEach(b => b.addEventListener("click", () => {
    level = +b.dataset.lv;
    document.querySelectorAll("#gameLevel button").forEach(x => x.setAttribute("aria-pressed", x === b));
    showBest(); if (S.state !== "race" && S.state !== "countdown") { S.state = "idle"; P = mkBoat(); R = mkBoat(); draw(); }
  }));
  document.addEventListener("langchange", () => { showBest(); if (!loop.on) draw(); });

  showBest();
  draw();
  if (document.fonts) document.fonts.ready.then(() => { if (!loop.on) draw(); });
})();
