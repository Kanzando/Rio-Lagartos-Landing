/* ============================================================================
   Capa de IA asistida. Soporta varios proveedores configurables desde el panel.
   La clave se guarda SOLO en localStorage del navegador (uso personal).
   ========================================================================== */

const AI_PROVIDERS = {
  anthropic: {
    label: "Anthropic (Claude)",
    defaultModel: "claude-haiku-4-5-20251001",
    models: [
      ["claude-haiku-4-5-20251001", "Claude Haiku 4.5 (rápido)"],
      ["claude-sonnet-4-6", "Claude Sonnet 4.6 (equilibrado)"],
      ["claude-opus-4-8", "Claude Opus 4.8 (máximo)"],
    ],
    endpoint: "https://api.anthropic.com/v1/messages",
  },
  openai: {
    label: "OpenAI (ChatGPT)",
    defaultModel: "gpt-4o-mini",
    models: [
      ["gpt-4o-mini", "GPT-4o mini (rápido)"],
      ["gpt-4o", "GPT-4o"],
      ["gpt-4.1", "GPT-4.1"],
    ],
    endpoint: "https://api.openai.com/v1/chat/completions",
  },
  deepseek: {
    label: "DeepSeek",
    defaultModel: "deepseek-chat",
    models: [
      ["deepseek-chat", "DeepSeek Chat"],
      ["deepseek-reasoner", "DeepSeek Reasoner"],
    ],
    endpoint: "https://api.deepseek.com/v1/chat/completions",
  },
  custom: {
    label: "Compatible OpenAI (personalizado)",
    defaultModel: "",
    models: [],
    endpoint: "",
  },
};

const AI_DEFAULT_CONFIG = {
  provider: "anthropic",
  model: "claude-haiku-4-5-20251001",
  apiKey: "",
  baseUrl: "",
  temperature: 0.4,
  maxTokens: 1200,
};

function loadAIConfig() {
  try {
    const raw = localStorage.getItem("emce_ai_config");
    if (raw) return { ...AI_DEFAULT_CONFIG, ...JSON.parse(raw) };
  } catch (e) {}
  return { ...AI_DEFAULT_CONFIG };
}
function saveAIConfig(cfg) {
  localStorage.setItem("emce_ai_config", JSON.stringify(cfg));
}

/* Prompt de sistema: instruye a la IA a devolver JSON estricto con los 8 ejes */
function buildSystemPrompt() {
  return `Eres el clasificador canónico de la Escala Multidimensional de Civilizaciones y Especies (EMCE) del universo Metaturco.
Clasificas especies, civilizaciones, IAs, dioses técnicos o entidades paracausales en 8 ejes INDEPENDIENTES, cada uno de 0 a 5:
K = energía/macroinfraestructura (Kardashev). 0 subplanetario … 5 metacósmico.
B = control biológico-material (Barrow). 0 macrotécnico … 5 espaciotemporal fundamental.
N = noosfera/información/conciencia distribuida. 0 memoria local … 5 noosfera autónoma.
X = xenoecología/transformación de ecosistemas. 0 adaptación … 5 metabiosfera.
D = dominio dimensional. 0 tridimensional … 5 soberanía multiversal.
T = dominio temporal. 0 lineal … 5 soberanía cronológica.
P = paracausalidad/psi/magia. 0 causal ordinario … 5 ley ontológica propia.
A = agencia y nomos (estructura, NO moral). 0 instintiva … 5 axioma normativo.
NO promedies los ejes. Separa especie/civilización/individuo. Evita antropocentrismo. No mide moral.
Devuelve EXCLUSIVAMENTE un objeto JSON válido (sin texto extra, sin markdown) con esta forma:
{"K":n,"B":n,"N":n,"X":n,"D":n,"T":n,"P":n,"A":n,"razonamiento":"breve justificación por eje","confianza":"alta|media|baja","resumen":"una frase de lectura operativa"}`;
}

function buildUserPrompt(description) {
  return `Clasifica en la escala EMCE la siguiente civilización/especie/entidad de ciencia ficción o fantasía. Si falta evidencia, estima de forma conservadora.\n\nDESCRIPCIÓN:\n${description}`;
}

/* Llamada principal. Devuelve { vals, meta } o lanza error. */
async function callAI(description, cfg) {
  if (!cfg.apiKey && cfg.provider !== "custom") throw new Error("Falta la clave de API. Ábrela en el panel ⚙ Configuración de IA.");
  const sys = buildSystemPrompt();
  const user = buildUserPrompt(description);
  let text;
  if (cfg.provider === "anthropic") {
    text = await callAnthropic(sys, user, cfg);
  } else {
    text = await callOpenAICompatible(sys, user, cfg);
  }
  return parseAIResponse(text);
}

async function callAnthropic(sys, user, cfg) {
  const endpoint = cfg.baseUrl || AI_PROVIDERS.anthropic.endpoint;
  const res = await fetch(endpoint, {
    method: "POST",
    headers: {
      "content-type": "application/json",
      "x-api-key": cfg.apiKey,
      "anthropic-version": "2023-06-01",
      "anthropic-dangerous-direct-browser-access": "true",
    },
    body: JSON.stringify({
      model: cfg.model,
      max_tokens: cfg.maxTokens,
      temperature: cfg.temperature,
      system: sys,
      messages: [{ role: "user", content: user }],
    }),
  });
  if (!res.ok) throw new Error(await describeError(res));
  const data = await res.json();
  return (data.content || []).map(c => c.text || "").join("");
}

async function callOpenAICompatible(sys, user, cfg) {
  const prov = AI_PROVIDERS[cfg.provider] || AI_PROVIDERS.custom;
  const endpoint = cfg.baseUrl || prov.endpoint;
  if (!endpoint) throw new Error("Para un proveedor personalizado debes indicar la URL base del endpoint.");
  const res = await fetch(endpoint, {
    method: "POST",
    headers: {
      "content-type": "application/json",
      "authorization": "Bearer " + cfg.apiKey,
    },
    body: JSON.stringify({
      model: cfg.model,
      temperature: cfg.temperature,
      max_tokens: cfg.maxTokens,
      messages: [
        { role: "system", content: sys },
        { role: "user", content: user },
      ],
    }),
  });
  if (!res.ok) throw new Error(await describeError(res));
  const data = await res.json();
  return data.choices?.[0]?.message?.content || "";
}

async function describeError(res) {
  let detail = "";
  try { const j = await res.json(); detail = j.error?.message || JSON.stringify(j); }
  catch (e) { detail = res.statusText; }
  if (res.status === 401) return "Clave de API inválida o sin permisos (401).";
  if (res.status === 0 || res.status === 403) return "Bloqueo de CORS o permisos. Algunos navegadores bloquean llamadas directas; usa un proxy o el modo local. " + detail;
  return `Error ${res.status}: ${detail}`;
}

/* Extrae el JSON de la respuesta (tolerante a texto alrededor / fences) */
function parseAIResponse(text) {
  if (!text) throw new Error("Respuesta vacía de la IA.");
  let jsonStr = text.trim();
  const fence = jsonStr.match(/```(?:json)?\s*([\s\S]*?)```/i);
  if (fence) jsonStr = fence[1].trim();
  const start = jsonStr.indexOf("{");
  const end = jsonStr.lastIndexOf("}");
  if (start === -1 || end === -1) throw new Error("La IA no devolvió JSON reconocible.");
  jsonStr = jsonStr.slice(start, end + 1);
  let obj;
  try { obj = JSON.parse(jsonStr); }
  catch (e) { throw new Error("No se pudo interpretar el JSON de la IA: " + e.message); }
  const vals = {};
  ["K", "B", "N", "X", "D", "T", "P", "A"].forEach(k => {
    let n = Number(obj[k]);
    if (!Number.isFinite(n)) n = 0;
    vals[k] = Math.max(0, Math.min(5, Math.round(n)));
  });
  return {
    vals,
    meta: {
      razonamiento: obj.razonamiento || "",
      confianza: obj.confianza || "media",
      resumen: obj.resumen || "",
    },
  };
}
