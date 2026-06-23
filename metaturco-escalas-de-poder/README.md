# EMCE · Simulador de la Escala Multidimensional de Civilizaciones y Especies

Herramienta interactiva de *worldbuilding* del universo **Metaturco** (canon C2). Clasifica
especies, civilizaciones, IAs, dioses técnicos y entidades paracausales en **8 ejes
independientes** y determina:

- A qué **escala** está la civilización (notación `EMCE: K#/B#/N#/X#/D#/T#/P#/A#`).
- Si el universo es **plausible** (ciencia ficción dura/blanda) o **mágico/ontológico**.
- Su posición en el espectro **Ciencia ↔ Magia**.
- A qué **género «-punk»** se acerca más (cyberpunk, biopunk, solarpunk, steampunk,
  dieselpunk, atompunk, nanopunk, dreampunk, mythpunk, chronopunk, etc.).

## Los 8 ejes

| Eje | Mide |
|---|---|
| **K** | Energía / macroinfraestructura (Kardashev) |
| **B** | Control biológico-material (Barrow) |
| **N** | Noosfera / información / conciencia distribuida |
| **X** | Xenoecología / transformación de ecosistemas |
| **D** | Dominio dimensional |
| **T** | Dominio temporal |
| **P** | Paracausalidad / psi / magia |
| **A** | Agencia y nomos (estructura, no moral) |

## Tres modos de uso

1. **🎯 Entrevista guiada** — responde 8 preguntas y obtén el perfil automáticamente.
2. **🎚 Manual** — mueve cada eje con sliders animados; el radar y la clasificación se
   actualizan en vivo.
3. **🤖 IA asistida** — describe la civilización en lenguaje libre y un modelo de IA estima
   los 8 ejes.

## Configuración de IA

Panel **⚙** (arriba a la derecha). Proveedores soportados:

- **Anthropic (Claude)** — Haiku 4.5, Sonnet 4.6, Opus 4.8
- **OpenAI (ChatGPT)** — GPT-4o mini, GPT-4o, GPT-4.1
- **DeepSeek** — deepseek-chat, deepseek-reasoner
- **Compatible OpenAI (personalizado)** — cualquier gateway/proxy con URL base propia

> La clave de API se guarda **solo en `localStorage`** de tu navegador y se envía
> únicamente al endpoint del proveedor elegido. Algunos navegadores bloquean las
> llamadas directas por **CORS**: en ese caso usa el campo *URL base* para apuntar a un
> proxy, o trabaja en los modos Entrevista/Manual (que no requieren red).

## Ejecutar

Es una app **estática sin dependencias**. Basta abrir `index.html` en el navegador, o
servirla:

```bash
cd metaturco-escalas-de-poder
python3 -m http.server 8080
# abrir http://localhost:8080
```

## Archivos

| Archivo | Contenido |
|---|---|
| `index.html` | Estructura y UI |
| `styles.css` | Diseño cósmico, glassmorphism, animaciones, responsive |
| `data.js` | Datos canónicos EMCE (ejes, niveles, preguntas, presets) |
| `classify.js` | Plausibilidad, espectro magia↔ciencia, afinidad «-punk» |
| `ai.js` | Capa de IA multi-proveedor |
| `app.js` | Lógica, radar canvas, sliders, quiz, modal |

---

Mide **capacidades por ejes independientes**, no valor moral ni «poder» en una cifra.
No promediar los ejes: un `K3/P0` y un `K0/P5` son amenazas incomparables.
