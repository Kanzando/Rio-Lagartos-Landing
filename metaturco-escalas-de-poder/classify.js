/* ============================================================================
   Clasificadores derivados del perfil EMCE.
   Reciben un objeto vals = {K,B,N,X,D,T,P,A} con valores 0..5
   ========================================================================== */

/* ---- 1. Índice de plausibilidad científica --------------------------------
   Idea: los ejes K/B/N/X/A son "duros" (extrapolables de la física conocida).
   Los ejes D/T/P son "blandos / especulativos": cuanto más altos, más se aleja
   el universo de lo plausible y más se acerca a lo mágico u ontológico.
   B5 y K5 también rompen la física conocida.                                  */
function plausibilityIndex(v) {
  // La paracausalidad (P) domina de forma no lineal: un solo eje muy alto basta
  // para volver el universo implausible/mágico, sin necesidad de promediar.
  let implaus = Math.pow(v.P / 5, 0.8) * 62;        // P5 solo ≈ 62 pts de implausibilidad
  implaus += (v.D / 5) * 14 + (v.T / 5) * 16;        // dimensión y tiempo aportan menos
  // "roturas" de la realidad en el nivel máximo de un eje especulativo / fundamental
  if (v.P === 5) implaus += 12;
  if (v.D === 5) implaus += 8;
  if (v.T === 5) implaus += 8;
  if (v.B === 5) implaus += 8;                       // manipular el espacio-tiempo
  if (v.K === 5) implaus += 6;                       // energía metacósmica
  implaus = Math.min(100, implaus);
  const score = Math.max(0, Math.round(100 - implaus));
  let label, cls;
  if (score >= 80) { label = "Ciencia ficción dura"; cls = "hard"; }
  else if (score >= 60) { label = "Ciencia ficción blanda"; cls = "soft"; }
  else if (score >= 38) { label = "Space opera / especulativa"; cls = "opera"; }
  else if (score >= 18) { label = "Fantasía científica"; cls = "sciFantasy"; }
  else { label = "Mágico / ontológico"; cls = "magic"; }
  return { score, label, cls };
}

/* ---- 2. Espectro Magia ↔ Ciencia ------------------------------------------
   0 = pura ingeniería física ; 100 = pura ley ontológica/magia.              */
function magicIndex(v) {
  const para = v.P / 5;                 // paracausalidad pura
  const dim = v.D / 5;
  const time = v.T / 5;
  const breakLaws = v.B === 5 ? 0.5 : 0; // manipular el espacio-tiempo
  const raw = (para * 0.55 + dim * 0.18 + time * 0.18 + breakLaws * 0.09);
  const m = Math.min(100, Math.round(raw * 100));
  let label;
  if (m < 15) label = "Tecnología pura";
  else if (m < 35) label = "Tecnología avanzada con anomalías";
  else if (m < 60) label = "Híbrido tecno-paracausal";
  else if (m < 82) label = "Magia dura / arcanotecnología";
  else label = "Ley ontológica pura";
  return { score: m, label };
}

/* ---- 3. Clasificador de género "-punk" ------------------------------------
   Cada género tiene un perfil ideal y palabras clave. Se calcula afinidad
   por distancia ponderada y se devuelve un ranking.                          */
const PUNK_GENRES = [
  { id: "steampunk", name: "Steampunk", emoji: "⚙️", ideal: { K: 0, B: 1, N: 1, X: 1, D: 0, T: 0, P: 1, A: 2 }, desc: "Vapor, bronce y estética victoriana; tecnología mecánica de baja escala." },
  { id: "clockpunk", name: "Clockpunk", emoji: "🕰️", ideal: { K: 0, B: 0, N: 1, X: 1, D: 0, T: 0, P: 0, A: 2 }, desc: "Mecanismos de relojería y autómatas renacentistas, pre-vapor." },
  { id: "dieselpunk", name: "Dieselpunk", emoji: "🛢️", ideal: { K: 1, B: 1, N: 1, X: 1, D: 0, T: 0, P: 0, A: 2 }, desc: "Entreguerras industrial: diésel, acero, máquinas pesadas." },
  { id: "atompunk", name: "Atompunk", emoji: "☢️", ideal: { K: 1, B: 4, N: 2, X: 1, D: 0, T: 0, P: 0, A: 2 }, desc: "Retrofuturo atómico de los 50-60: energía nuclear y rayguns." },
  { id: "cyberpunk", name: "Cyberpunk", emoji: "🌃", ideal: { K: 1, B: 3, N: 3, X: 1, D: 0, T: 0, P: 0, A: 2 }, desc: "Alta tecnología y baja vida: redes, implantes, megacorporaciones." },
  { id: "postcyberpunk", name: "Post-cyberpunk", emoji: "🏙️", ideal: { K: 1, B: 3, N: 4, X: 2, D: 0, T: 0, P: 0, A: 3 }, desc: "Sociedad post-singularidad funcional; redes maduras y IA integrada." },
  { id: "biopunk", name: "Biopunk", emoji: "🧫", ideal: { K: 1, B: 3, N: 2, X: 2, D: 0, T: 0, P: 0, A: 2 }, desc: "Ingeniería genética, virus de diseño y cuerpos modificados." },
  { id: "nanopunk", name: "Nanopunk", emoji: "🔬", ideal: { K: 1, B: 4, N: 3, X: 2, D: 0, T: 0, P: 0, A: 2 }, desc: "Nanotecnología ubicua que reescribe materia y cuerpo." },
  { id: "solarpunk", name: "Solarpunk", emoji: "🌿", ideal: { K: 2, B: 2, N: 3, X: 3, D: 0, T: 0, P: 0, A: 3 }, desc: "Futuro ecológico optimista: energía limpia y simbiosis con la biosfera." },
  { id: "stelpunk", name: "Stelpunk / Space opera", emoji: "🚀", ideal: { K: 3, B: 3, N: 2, X: 3, D: 3, T: 1, P: 1, A: 3 }, desc: "Imperios estelares, saltos FTL y política interplanetaria." },
  { id: "nanogod", name: "Singularitypunk", emoji: "🪐", ideal: { K: 2, B: 4, N: 5, X: 2, D: 1, T: 2, P: 0, A: 4 }, desc: "Mentes transferibles, IA-dioses y noosferas autónomas." },
  { id: "dreampunk", name: "Dreampunk / Weird", emoji: "🌫️", ideal: { K: 1, B: 2, N: 4, X: 2, D: 3, T: 2, P: 3, A: 2 }, desc: "Realidades oníricas, dimensiones inestables y lógica surreal." },
  { id: "mythpunk", name: "Mythpunk / Magepunk", emoji: "🔮", ideal: { K: 1, B: 1, N: 2, X: 2, D: 2, T: 1, P: 5, A: 3 }, desc: "Magia y mito como infraestructura; arcanotecnología ontológica." },
  { id: "chronopunk", name: "Chronopunk", emoji: "⏱️", ideal: { K: 1, B: 2, N: 2, X: 1, D: 1, T: 5, P: 2, A: 2 }, desc: "El tiempo como campo de batalla: bucles, ediciones y guerras temporales." },
];

function punkAffinity(v) {
  const keys = ["K", "B", "N", "X", "D", "T", "P", "A"];
  const results = PUNK_GENRES.map(g => {
    let dist = 0;
    keys.forEach(k => { dist += Math.pow((v[k] - g.ideal[k]) / 5, 2); });
    dist = Math.sqrt(dist / keys.length);            // 0..~1
    const affinity = Math.max(0, Math.round((1 - dist) * 100));
    return { ...g, affinity };
  });
  results.sort((a, b) => b.affinity - a.affinity);
  return results;
}

/* ---- 4. Resumen de amenaza / lectura operativa ---------------------------- */
function dominantAxes(v) {
  return EMCE_AXES.map(a => ({ key: a.key, name: a.name, val: v[a.key], color: a.color }))
    .filter(a => a.val >= 3)
    .sort((a, b) => b.val - a.val);
}

/* Notación EMCE compacta */
function emceNotation(v) {
  return "EMCE: " + ["K", "B", "N", "X", "D", "T", "P", "A"].map(k => k + v[k]).join("/");
}
