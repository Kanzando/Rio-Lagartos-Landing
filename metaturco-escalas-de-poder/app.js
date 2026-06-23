/* ============================================================================
   Metaturco — EMCE Simulator · app principal
   ========================================================================== */
(function () {
  "use strict";

  /* Estado global del perfil (valores 0..5 por eje) */
  const state = { K: 0, B: 0, N: 0, X: 0, D: 0, T: 0, P: 0, A: 0 };
  const KEYS = ["K", "B", "N", "X", "D", "T", "P", "A"];
  const $ = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));

  /* ====================== FONDO: campo de estrellas ======================= */
  (function starfield() {
    const cv = $("#starfield");
    const ctx = cv.getContext("2d");
    let stars = [], w, h, raf;
    function resize() {
      w = cv.width = window.innerWidth;
      h = cv.height = window.innerHeight;
      const n = Math.min(160, Math.floor((w * h) / 12000));
      stars = Array.from({ length: n }, () => ({
        x: Math.random() * w, y: Math.random() * h,
        z: Math.random() * 0.8 + 0.2,
        r: Math.random() * 1.3 + 0.2,
        tw: Math.random() * Math.PI * 2,
      }));
    }
    function draw() {
      ctx.clearRect(0, 0, w, h);
      for (const s of stars) {
        s.tw += 0.02 * s.z;
        const a = 0.35 + Math.sin(s.tw) * 0.35;
        s.y += 0.06 * s.z;
        if (s.y > h) s.y = 0;
        ctx.beginPath();
        ctx.fillStyle = `rgba(180,200,255,${a})`;
        ctx.arc(s.x, s.y, s.r * s.z, 0, Math.PI * 2);
        ctx.fill();
      }
      raf = requestAnimationFrame(draw);
    }
    resize(); draw();
    window.addEventListener("resize", () => { cancelAnimationFrame(raf); resize(); draw(); });
  })();

  /* ====================== RADAR CHART (canvas) ============================ */
  const radarCv = $("#radar");
  const rctx = radarCv.getContext("2d");
  let radarAnim = state ? { ...state } : {};   // valores animados
  KEYS.forEach(k => radarAnim[k] = 0);

  function drawRadar() {
    const dpr = window.devicePixelRatio || 1;
    const size = 380;
    if (radarCv.width !== size * dpr) {
      radarCv.width = size * dpr; radarCv.height = size * dpr;
      radarCv.style.height = "auto";
    }
    rctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    rctx.clearRect(0, 0, size, size);
    const cx = size / 2, cy = size / 2, R = size / 2 - 46;
    const n = KEYS.length;
    const angle = i => (-Math.PI / 2) + (i * 2 * Math.PI / n);

    // grid rings
    for (let ring = 1; ring <= 5; ring++) {
      const rr = R * ring / 5;
      rctx.beginPath();
      for (let i = 0; i <= n; i++) {
        const a = angle(i % n);
        const x = cx + Math.cos(a) * rr, y = cy + Math.sin(a) * rr;
        i === 0 ? rctx.moveTo(x, y) : rctx.lineTo(x, y);
      }
      rctx.strokeStyle = "rgba(255,255,255,0.07)";
      rctx.lineWidth = 1; rctx.stroke();
    }
    // spokes + labels
    KEYS.forEach((k, i) => {
      const a = angle(i);
      const x = cx + Math.cos(a) * R, y = cy + Math.sin(a) * R;
      rctx.beginPath();
      rctx.moveTo(cx, cy); rctx.lineTo(x, y);
      rctx.strokeStyle = "rgba(255,255,255,0.06)"; rctx.stroke();
      const lx = cx + Math.cos(a) * (R + 24), ly = cy + Math.sin(a) * (R + 24);
      rctx.fillStyle = AXIS_BY_KEY[k].color;
      rctx.font = "700 15px " + getComputedStyle(document.body).fontFamily;
      rctx.textAlign = "center"; rctx.textBaseline = "middle";
      rctx.fillText(k, lx, ly);
      rctx.fillStyle = "rgba(200,208,235,0.6)";
      rctx.font = "600 10px " + getComputedStyle(document.body).fontFamily;
      rctx.fillText(String(Math.round(radarAnim[k])), cx + Math.cos(a) * (R + 38), cy + Math.sin(a) * (R + 38));
    });
    // polygon
    rctx.beginPath();
    KEYS.forEach((k, i) => {
      const a = angle(i), rr = R * radarAnim[k] / 5;
      const x = cx + Math.cos(a) * rr, y = cy + Math.sin(a) * rr;
      i === 0 ? rctx.moveTo(x, y) : rctx.lineTo(x, y);
    });
    rctx.closePath();
    const grad = rctx.createLinearGradient(0, 0, size, size);
    grad.addColorStop(0, "rgba(139,109,255,0.45)");
    grad.addColorStop(0.5, "rgba(91,200,255,0.35)");
    grad.addColorStop(1, "rgba(255,84,112,0.35)");
    rctx.fillStyle = grad; rctx.fill();
    rctx.strokeStyle = "rgba(160,190,255,0.9)"; rctx.lineWidth = 2; rctx.stroke();
    // vertices
    KEYS.forEach((k, i) => {
      const a = angle(i), rr = R * radarAnim[k] / 5;
      const x = cx + Math.cos(a) * rr, y = cy + Math.sin(a) * rr;
      rctx.beginPath(); rctx.arc(x, y, 3.2, 0, Math.PI * 2);
      rctx.fillStyle = AXIS_BY_KEY[k].color; rctx.fill();
    });
  }

  let radarRAF;
  function animateRadar() {
    cancelAnimationFrame(radarRAF);
    function step() {
      let moving = false;
      KEYS.forEach(k => {
        const d = state[k] - radarAnim[k];
        if (Math.abs(d) > 0.01) { radarAnim[k] += d * 0.18; moving = true; }
        else radarAnim[k] = state[k];
      });
      drawRadar();
      if (moving) radarRAF = requestAnimationFrame(step);
    }
    step();
  }

  /* ====================== SLIDERS / EJES (manual) ======================== */
  function renderAxes() {
    const c = $("#axesContainer");
    c.innerHTML = "";
    EMCE_AXES.forEach(ax => {
      const wrap = document.createElement("div");
      wrap.className = "axis";
      wrap.innerHTML = `
        <div class="axis-head">
          <div class="axis-badge" style="background:${ax.color}">${ax.key}</div>
          <div class="axis-meta">
            <div class="axis-name">${ax.icon} ${ax.name}</div>
            <div class="axis-q">${ax.question}</div>
          </div>
          <div class="axis-val" id="val-${ax.key}" style="color:${ax.color}">0</div>
        </div>
        <input type="range" min="0" max="5" step="1" value="0" class="slider" id="sl-${ax.key}"
          style="--axis-color:${ax.color};--axis-glow:${ax.glow}">
        <div class="ticks"><span>0</span><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span></div>
        <div class="axis-level-name" id="lvl-${ax.key}">${ax.levels[0][0]}</div>`;
      c.appendChild(wrap);
      const sl = wrap.querySelector(`#sl-${ax.key}`);
      sl.addEventListener("input", () => { setAxis(ax.key, +sl.value); });
    });
  }

  function syncSliders() {
    EMCE_AXES.forEach(ax => {
      const sl = $(`#sl-${ax.key}`); if (sl) sl.value = state[ax.key];
      const v = $(`#val-${ax.key}`); if (v) v.textContent = state[ax.key];
      const l = $(`#lvl-${ax.key}`); if (l) l.textContent = ax.levels[state[ax.key]][0];
    });
  }

  function setAxis(key, val) {
    state[key] = Math.max(0, Math.min(5, val));
    const v = $(`#val-${key}`); if (v) v.textContent = state[key];
    const l = $(`#lvl-${key}`); if (l) l.textContent = AXIS_BY_KEY[key].levels[state[key]][0];
    const sl = $(`#sl-${key}`); if (sl) sl.value = state[key];
    update();
  }

  function setProfile(vals, animate = true) {
    KEYS.forEach(k => state[k] = Math.max(0, Math.min(5, Math.round(vals[k] ?? 0))));
    syncSliders();
    update();
  }

  /* ====================== CLASIFICACIÓN / OUTPUT ========================= */
  function update() {
    animateRadar();
    $("#notation").textContent = emceNotation(state);

    // plausibilidad
    const pl = plausibilityIndex(state);
    const pill = $("#plausPill");
    pill.textContent = pl.label; pill.className = "pill " + pl.cls;
    $("#plausBar").style.width = pl.score + "%";

    // magia
    const mg = magicIndex(state);
    $("#magicVal").textContent = mg.label + " · " + mg.score + "%";
    $("#magicBar").style.width = mg.score + "%";

    // ejes dominantes
    const dom = dominantAxes(state);
    $("#dominant").innerHTML = dom.length
      ? dom.map(d => `<span class="tag" style="background:${d.color}">${d.key}${d.val} · ${d.name.split(" ")[0]}</span>`).join("")
      : `<span class="tag" style="background:#3a4068;color:#cfd6f5">Perfil basal — sin ejes dominantes</span>`;

    // punk
    renderPunk(punkAffinity(state));

    // lectura operativa
    $("#readout").innerHTML = buildReadout(pl, mg, dom);
  }

  function buildReadout(pl, mg, dom) {
    let out = `<strong>Lectura:</strong> ${pl.label.toLowerCase()} con índice de plausibilidad ${pl.score}/100. `;
    if (mg.score >= 60) out += `El universo se rige por <strong>${mg.label.toLowerCase()}</strong>: la realidad responde a marcos propios más que a la ingeniería física. `;
    else if (mg.score >= 30) out += `Es un <strong>híbrido tecno-paracausal</strong>: conviven ciencia y anomalías. `;
    else out += `Se sostiene en <strong>física e ingeniería</strong> extrapolables. `;

    if (dom.length) {
      const top = dom[0];
      out += `Su mayor capacidad es el eje <strong>${top.key} (${top.name})</strong>. `;
      if (["D", "T", "P"].includes(top.key)) out += `Una civilización con menor ${top.key} puede caer ante ella aunque tenga más energía bruta. `;
    }
    if (state.P >= 3 && state.B >= 4) out += `Combina microdominio material y paracausalidad: amenaza cruzada difícil de contener. `;
    if (state.K >= 3 && state.P === 0 && state.D <= 1) out += `Coloso energético pero ciego a capas paracausales/dimensionales: vulnerable a un ${"P3/N5"} pequeño. `;
    return out;
  }

  function renderPunk(list) {
    const c = $("#punkList");
    c.innerHTML = "";
    list.slice(0, 4).forEach((g, i) => {
      const el = document.createElement("div");
      el.className = "punk" + (i === 0 ? " lead" : "");
      el.style.animationDelay = (i * 0.05) + "s";
      el.innerHTML = `
        <span class="emoji">${g.emoji}</span>
        <div class="pinfo">
          <div class="pname">${g.name}${i === 0 ? " — afinidad principal" : ""}</div>
          <div class="pdesc">${g.desc}</div>
        </div>
        <span class="pscore" style="color:${i === 0 ? '#cdbcff' : '#aab2d5'}">${g.affinity}%</span>
        <span class="pbar" style="width:${g.affinity}%"></span>`;
      c.appendChild(el);
    });
  }

  /* ====================== QUIZ (entrevista guiada) ======================= */
  let qIndex = 0;
  function renderQuiz() {
    const q = QUESTIONNAIRE[qIndex];
    const ax = AXIS_BY_KEY[q.axis];
    $("#qBar").style.width = ((qIndex) / QUESTIONNAIRE.length * 100) + "%";
    const c = $("#qContainer");
    c.innerHTML = `
      <div class="q-count">Pregunta ${qIndex + 1} / ${QUESTIONNAIRE.length} · Eje ${ax.key} — ${ax.name}</div>
      <div class="q-text">${q.q}</div>
      <div class="q-options">
        ${q.options.map(o => `
          <button class="q-opt" data-val="${o[1]}">
            <span class="lvl" style="background:${ax.color};color:#07101f">${o[1]}</span>
            <span>${o[0]}</span>
          </button>`).join("")}
      </div>
      <div class="q-nav">
        <button class="icon-btn" id="qPrev" ${qIndex === 0 ? "disabled style='opacity:.4'" : ""}>← Anterior</button>
        <button class="icon-btn" id="qSkip">Saltar →</button>
      </div>`;
    c.querySelectorAll(".q-opt").forEach(b => {
      b.addEventListener("click", () => {
        setAxis(q.axis, +b.dataset.val);
        nextQuestion();
      });
    });
    $("#qPrev")?.addEventListener("click", () => { if (qIndex > 0) { qIndex--; renderQuiz(); } });
    $("#qSkip")?.addEventListener("click", nextQuestion);
  }
  function nextQuestion() {
    if (qIndex < QUESTIONNAIRE.length - 1) { qIndex++; renderQuiz(); }
    else {
      $("#qBar").style.width = "100%";
      $("#qContainer").innerHTML = `
        <div class="q-card" style="text-align:center;padding:20px 6px;">
          <div style="font-size:42px;">🛰</div>
          <div class="q-text" style="margin:10px 0;">¡Perfil completo!</div>
          <p style="color:var(--txt-dim);font-size:14px;">Tu civilización quedó clasificada como <strong style="color:#fff">${emceNotation(state)}</strong>. Revisa el radar y la clasificación a la derecha, o afina los ejes en modo manual.</p>
          <div class="cta-row" style="justify-content:center;margin-top:18px;">
            <button class="btn primary" id="qRestart">↻ Repetir</button>
            <button class="btn ghost" id="qToManual">Afinar manual</button>
          </div>
        </div>`;
      $("#qRestart").addEventListener("click", () => { qIndex = 0; renderQuiz(); });
      $("#qToManual").addEventListener("click", () => switchMode("manual"));
      toast("Perfil EMCE generado ✦");
    }
  }

  /* ====================== MODOS / TABS =================================== */
  function switchMode(mode) {
    $$(".tabs button").forEach(b => b.classList.toggle("active", b.dataset.mode === mode));
    $("#quizCard").classList.toggle("active", mode === "quiz");
    $("#manualCard").classList.toggle("hidden", mode !== "manual");
    $("#aiCard").classList.toggle("hidden", mode !== "ai");
    if (mode === "quiz") $("#quizCard").classList.remove("hidden");
    else $("#quizCard").classList.remove("active");
  }
  $$(".tabs button").forEach(b => b.addEventListener("click", () => switchMode(b.dataset.mode)));
  $("#ctaQuiz").addEventListener("click", () => { switchMode("quiz"); qIndex = 0; renderQuiz(); scrollToGrid(); });
  $("#ctaManual").addEventListener("click", () => { switchMode("manual"); scrollToGrid(); });
  function scrollToGrid() { document.querySelector(".tabs").scrollIntoView({ behavior: "smooth", block: "start" }); }

  /* ====================== PRESETS ======================================= */
  function renderPresets() {
    const c = $("#presetRow");
    PRESETS.forEach(p => {
      const b = document.createElement("button");
      b.className = "preset"; b.textContent = p.name;
      b.title = p.note;
      b.addEventListener("click", () => {
        setProfile(p.v);
        switchMode("manual");
        toast("Cargado: " + p.name);
      });
      c.appendChild(b);
    });
  }

  /* ====================== REFERENCIA ==================================== */
  function renderReference() {
    const c = $("#refContainer");
    EMCE_AXES.forEach(ax => {
      const d = document.createElement("details");
      d.className = "axis-ref";
      d.innerHTML = `
        <summary><span class="axis-badge" style="width:26px;height:26px;font-size:12px;background:${ax.color}">${ax.key}</span> ${ax.icon} ${ax.name}</summary>
        <div class="ref-body">
          <div class="ref-q">${ax.question} · <em>Mide:</em> ${ax.measures}</div>
          ${ax.levels.map((lv, i) => `
            <div class="ref-level">
              <span class="rl" style="color:${ax.color}">${ax.key}${i}</span>
              <span class="rt"><b>${lv[0]}</b>${lv[1]}</span>
            </div>`).join("")}
        </div>`;
      c.appendChild(d);
    });
  }

  /* ====================== AI ============================================ */
  const AI_EXAMPLES = [
    "Imperio galáctico con saltos FTL y rayos de antimateria",
    "Hongo telepático que infecta planetas y reescribe recuerdos",
    "Reino medieval donde la magia altera el destino",
    "IA descargable que vive en una red orbital",
    "Civilización que dobla el espacio-tiempo para viajar",
  ];
  function renderAIChips() {
    const c = $("#aiChips");
    AI_EXAMPLES.forEach(ex => {
      const b = document.createElement("button");
      b.className = "chip"; b.textContent = ex;
      b.addEventListener("click", () => { $("#aiInput").value = ex; });
      c.appendChild(b);
    });
  }
  async function runAI() {
    const desc = $("#aiInput").value.trim();
    const status = $("#aiStatus"), meta = $("#aiMeta");
    if (!desc) { status.className = "ai-status err"; status.textContent = "Escribe una descripción primero."; return; }
    const cfg = loadAIConfig();
    status.className = "ai-status busy";
    status.innerHTML = `<span class="spinner"></span> Consultando a ${AI_PROVIDERS[cfg.provider]?.label || cfg.provider} (${cfg.model})…`;
    meta.style.display = "none";
    try {
      const { vals, meta: m } = await callAI(desc, cfg);
      setProfile(vals);
      switchMode("manual");
      status.className = "ai-status ok";
      status.textContent = "✓ Clasificación generada y aplicada al perfil.";
      meta.style.display = "block";
      meta.innerHTML = `<strong>Resumen IA:</strong> ${escapeHtml(m.resumen || "—")}<br>
        <strong>Confianza:</strong> ${escapeHtml(m.confianza)} &nbsp;·&nbsp; ${escapeHtml(emceNotation(vals))}<br>
        ${m.razonamiento ? "<strong>Razonamiento:</strong> " + escapeHtml(m.razonamiento) : ""}`;
      toast("IA: perfil aplicado ✦");
    } catch (e) {
      status.className = "ai-status err";
      status.innerHTML = "✗ " + escapeHtml(e.message || String(e));
    }
  }
  $("#aiRun").addEventListener("click", runAI);

  /* ====================== CONFIG MODAL ================================= */
  function fillProviderSelect() {
    const sel = $("#cfgProvider");
    sel.innerHTML = Object.entries(AI_PROVIDERS).map(([k, v]) => `<option value="${k}">${v.label}</option>`).join("");
  }
  function fillModelSelect(provider, current) {
    const prov = AI_PROVIDERS[provider];
    const sel = $("#cfgModel"), txt = $("#cfgModelText"), baseField = $("#baseUrlField");
    if (provider === "custom" || prov.models.length === 0) {
      sel.style.display = "none"; txt.style.display = "block";
      txt.value = current || prov.defaultModel || "";
      baseField.style.display = "block";
    } else {
      sel.style.display = "block"; txt.style.display = "none";
      sel.innerHTML = prov.models.map(m => `<option value="${m[0]}">${m[1]}</option>`).join("");
      sel.value = current && prov.models.some(m => m[0] === current) ? current : prov.defaultModel;
    }
  }
  function openConfig() {
    const cfg = loadAIConfig();
    fillProviderSelect();
    $("#cfgProvider").value = cfg.provider;
    fillModelSelect(cfg.provider, cfg.model);
    $("#cfgKey").value = cfg.apiKey || "";
    $("#cfgBaseUrl").value = cfg.baseUrl || "";
    $("#cfgTemp").value = cfg.temperature;
    $("#cfgTempOut").textContent = Number(cfg.temperature).toFixed(2);
    $("#cfgMaxTokens").value = cfg.maxTokens;
    $("#configModal").classList.add("open");
  }
  function closeConfig() { $("#configModal").classList.remove("open"); }
  $("#openConfig").addEventListener("click", openConfig);
  $("#openConfig2").addEventListener("click", openConfig);
  $("#cfgCancel").addEventListener("click", closeConfig);
  $("#configModal").addEventListener("click", e => { if (e.target.id === "configModal") closeConfig(); });
  $("#cfgProvider").addEventListener("change", e => fillModelSelect(e.target.value, null));
  $("#cfgTemp").addEventListener("input", e => $("#cfgTempOut").textContent = Number(e.target.value).toFixed(2));
  $("#cfgSave").addEventListener("click", () => {
    const provider = $("#cfgProvider").value;
    const prov = AI_PROVIDERS[provider];
    const model = (provider === "custom" || prov.models.length === 0) ? $("#cfgModelText").value.trim() : $("#cfgModel").value;
    const cfg = {
      provider, model,
      apiKey: $("#cfgKey").value.trim(),
      baseUrl: $("#cfgBaseUrl").value.trim(),
      temperature: parseFloat($("#cfgTemp").value),
      maxTokens: parseInt($("#cfgMaxTokens").value, 10) || 1200,
    };
    saveAIConfig(cfg);
    closeConfig();
    toast("Configuración de IA guardada ⚙");
  });

  /* ====================== UTILES ====================================== */
  let toastT;
  function toast(msg) {
    const t = $("#toast");
    t.textContent = msg; t.classList.add("show");
    clearTimeout(toastT); toastT = setTimeout(() => t.classList.remove("show"), 2600);
  }
  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  }

  /* ====================== INIT ======================================== */
  renderAxes();
  renderPresets();
  renderReference();
  renderAIChips();
  renderQuiz();
  drawRadar();
  update();
  window.addEventListener("resize", drawRadar);
})();
