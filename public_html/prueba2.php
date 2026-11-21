<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FitFuel — Tu Asistente Nutricional</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --black: #0a0a0a;
    --dark: #111214;
    --card: #16181c;
    --border: #252830;
    --lime: #c8f53a;
    --lime-dim: #a3cc1f;
    --white: #f0f0ee;
    --muted: #7a7d86;
    --danger: #ff4757;
    --radius: 14px;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; overflow: hidden; }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--black);
    color: var(--white);
    display: flex; flex-direction: column;
  }

  /* TOP BAR */
  header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 2rem; height: 60px; min-height: 60px;
    background: var(--dark); border-bottom: 1px solid var(--border);
    flex-shrink: 0;
  }
  .header-left { display: flex; align-items: center; gap: 1.5rem; }
  .logo { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.2rem; text-decoration: none; color: var(--white); }
  .logo span { color: var(--lime); }
  .back-link { color: var(--muted); font-size: .8rem; text-decoration: none; transition: color .2s; }
  .back-link:hover { color: var(--white); }

  .user-pill {
    display: flex; align-items: center; gap: .6rem;
    background: var(--card); border: 1px solid var(--border);
    border-radius: 50px; padding: .35rem .9rem .35rem .5rem;
    font-size: .8rem;
  }
  .user-avatar {
    width: 28px; height: 28px; background: var(--lime);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif; font-weight: 800; font-size: .75rem; color: var(--black);
  }

  /* LAYOUT */
  .app-layout {
    flex: 1; display: flex; overflow: hidden;
  }

  /* SIDEBAR */
  .sidebar {
    width: 280px; min-width: 280px;
    background: var(--dark); border-right: 1px solid var(--border);
    display: flex; flex-direction: column; overflow: hidden;
    transition: transform .3s;
  }
  .sidebar-section { padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); }
  .sidebar-label {
    font-size: .65rem; letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--muted); margin-bottom: .8rem;
  }
  .profile-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius); padding: 1rem;
  }
  .profile-name {
    font-family: 'Syne', sans-serif; font-weight: 700;
    font-size: 1rem; margin-bottom: .8rem;
  }
  .profile-row {
    display: flex; justify-content: space-between; align-items: center;
    font-size: .78rem; padding: .3rem 0;
    border-bottom: 1px solid var(--border);
  }
  .profile-row:last-child { border-bottom: none; }
  .profile-row span:first-child { color: var(--muted); }
  .profile-row span:last-child { color: var(--lime); font-weight: 600; }

  .macro-bar { margin-top: 1rem; }
  .macro-row { display: flex; justify-content: space-between; font-size: .78rem; margin-bottom: .3rem; }
  .macro-track {
    height: 4px; background: var(--border); border-radius: 2px; overflow: hidden;
  }
  .macro-fill { height: 100%; border-radius: 2px; background: var(--lime); }

  .quick-btns {
    padding: 1rem 1.5rem;
    display: flex; flex-direction: column; gap: .5rem;
  }
  .quick-btn {
    display: flex; align-items: center; gap: .7rem;
    background: var(--card); border: 1px solid var(--border);
    border-radius: 10px; padding: .7rem 1rem;
    color: var(--white); font-size: .85rem;
    cursor: pointer; transition: all .2s; text-align: left;
  }
  .quick-btn:hover { border-color: var(--lime); color: var(--lime); }
  .quick-btn .icon { font-size: 1.1rem; }

  .history-section {
    flex: 1; overflow-y: auto; padding: 1rem 1.5rem;
  }
  .history-item {
    font-size: .8rem; color: var(--muted); padding: .5rem .7rem;
    border-radius: 8px; cursor: pointer; transition: all .2s;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin-bottom: .2rem;
  }
  .history-item:hover { background: var(--card); color: var(--white); }

  /* CHAT */
  .chat-area {
    flex: 1; display: flex; flex-direction: column; overflow: hidden;
    position: relative;
  }

  .chat-messages {
    flex: 1; overflow-y: auto; padding: 2rem;
    display: flex; flex-direction: column; gap: 1.2rem;
    scroll-behavior: smooth;
  }
  .chat-messages::-webkit-scrollbar { width: 4px; }
  .chat-messages::-webkit-scrollbar-track { background: transparent; }
  .chat-messages::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

  .msg {
    display: flex; gap: 1rem; align-items: flex-start;
    animation: msgIn .3s ease;
  }
  .msg.user { flex-direction: row-reverse; }
  .msg-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
  }
  .msg.ai .msg-avatar { background: rgba(200,245,58,.12); border: 1px solid rgba(200,245,58,.2); }
  .msg.user .msg-avatar { background: var(--card); border: 1px solid var(--border); }
  .msg-bubble {
    max-width: 72%; padding: 1rem 1.2rem;
    border-radius: 16px; font-size: .9rem; line-height: 1.7;
  }
  .msg.ai .msg-bubble {
    background: var(--card); border: 1px solid var(--border);
    border-top-left-radius: 4px;
  }
  .msg.user .msg-bubble {
    background: rgba(200,245,58,.1); border: 1px solid rgba(200,245,58,.2);
    border-top-right-radius: 4px;
  }
  .msg-bubble strong { color: var(--lime); }
  .msg-bubble ul { padding-left: 1.2rem; margin: .5rem 0; }
  .msg-bubble li { margin-bottom: .3rem; }
  .msg-bubble h3 { font-family: 'Syne', sans-serif; font-size: 1rem; margin-bottom: .5rem; }
  .msg-bubble .tag {
    display: inline-block; background: rgba(200,245,58,.1);
    border: 1px solid rgba(200,245,58,.2); color: var(--lime);
    font-size: .7rem; padding: .2rem .6rem; border-radius: 50px;
    margin: .3rem .2rem 0 0;
  }
  .msg-time { font-size: .65rem; color: var(--muted); margin-top: .4rem; }

  /* Typing indicator */
  .typing { display: flex; gap: .35rem; align-items: center; padding: .5rem; }
  .typing span {
    width: 7px; height: 7px; background: var(--muted); border-radius: 50%;
    animation: typingDot 1.2s infinite;
  }
  .typing span:nth-child(2) { animation-delay: .2s; }
  .typing span:nth-child(3) { animation-delay: .4s; }

  /* Welcome */
  .welcome {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    padding: 2rem; text-align: center;
  }
  .welcome-icon { font-size: 4rem; margin-bottom: 1rem; }
  .welcome h2 {
    font-family: 'Syne', sans-serif; font-size: 1.8rem;
    font-weight: 800; margin-bottom: .5rem;
  }
  .welcome h2 span { color: var(--lime); }
  .welcome p { color: var(--muted); max-width: 400px; line-height: 1.7; margin-bottom: 2rem; }
  .welcome-chips { display: flex; flex-wrap: wrap; gap: .6rem; justify-content: center; max-width: 600px; }
  .chip {
    background: var(--card); border: 1px solid var(--border);
    border-radius: 50px; padding: .55rem 1.1rem;
    font-size: .82rem; cursor: pointer; transition: all .2s; color: var(--white);
  }
  .chip:hover { border-color: var(--lime); color: var(--lime); }

  /* INPUT */
  .chat-input-area {
    padding: 1rem 2rem 1.5rem;
    border-top: 1px solid var(--border);
    background: var(--dark);
  }
  .input-row {
    display: flex; gap: .75rem; align-items: flex-end;
    background: var(--card); border: 1px solid var(--border);
    border-radius: 16px; padding: .6rem .6rem .6rem 1rem;
    transition: border-color .2s;
  }
  .input-row:focus-within { border-color: rgba(200,245,58,.4); }
  #chatInput {
    flex: 1; background: none; border: none; color: var(--white);
    font-family: 'DM Sans', sans-serif; font-size: .9rem;
    resize: none; outline: none; max-height: 120px; line-height: 1.5;
    padding: .3rem 0;
  }
  #chatInput::placeholder { color: var(--muted); }
  .send-btn {
    width: 40px; height: 40px; background: var(--lime);
    border: none; border-radius: 10px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: var(--black);
    transition: background .2s, transform .15s;
    flex-shrink: 0;
  }
  .send-btn:hover { background: #d8ff4a; transform: scale(1.05); }
  .send-btn:disabled { background: var(--border); cursor: not-allowed; transform: none; }
  .input-hint { text-align: center; font-size: .7rem; color: var(--muted); margin-top: .5rem; }

  /* TABS */
  .mode-tabs {
    display: flex; gap: 0; padding: 1rem 2rem .5rem;
    background: var(--dark); border-bottom: 1px solid var(--border);
  }
  .mode-tab {
    padding: .5rem 1.2rem; border: none; background: none;
    font-family: 'Syne', sans-serif; font-size: .8rem; font-weight: 700;
    color: var(--muted); cursor: pointer; border-bottom: 2px solid transparent;
    transition: all .2s; text-transform: uppercase; letter-spacing: .5px;
  }
  .mode-tab.active { color: var(--lime); border-bottom-color: var(--lime); }

  /* SIDEBAR TOGGLE */
  .sidebar-toggle {
    display: none; background: none; border: none;
    color: var(--muted); font-size: 1.2rem; cursor: pointer;
    padding: .5rem;
  }

  @keyframes msgIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: none; }
  }
  @keyframes typingDot {
    0%, 60%, 100% { transform: none; opacity: .5; }
    30% { transform: translateY(-6px); opacity: 1; }
  }

  /* RESPONSIVE */
  @media (max-width: 768px) {
    .sidebar {
      position: absolute; left: 0; top: 0; bottom: 0; z-index: 50;
      transform: translateX(-100%);
    }
    .sidebar.open { transform: none; }
    .sidebar-toggle { display: block; }
    .chat-messages { padding: 1rem; }
    .chat-input-area { padding: .75rem 1rem 1rem; }
    .msg-bubble { max-width: 88%; }
    .mode-tabs { padding: .75rem 1rem .5rem; }
  }

  /* Auth guard overlay */
  #authGuard {
    position: fixed; inset: 0; z-index: 999;
    background: var(--black);
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 1rem; text-align: center; padding: 2rem;
  }
  #authGuard h2 { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; }
  #authGuard h2 span { color: var(--lime); }
  #authGuard p { color: var(--muted); max-width: 360px; line-height: 1.7; }
</style>
</head>
<body>

<!-- AUTH GUARD -->
<div id="authGuard">
  <div style="font-size:3rem">🔒</div>
  <h2>Acceso a <span>FitFuel</span></h2>
  <p>Necesitas registrarte primero para acceder a tu asistente nutricional personalizado.</p>
  <a href="index2.html" style="background:var(--lime);color:var(--black);font-family:'Syne',sans-serif;font-weight:700;padding:.9rem 2rem;border-radius:50px;text-decoration:none;font-size:.9rem">
    Ir a registro →
  </a>
</div>

<header>
  <div class="header-left">
    <button class="sidebar-toggle" id="sidebarToggle">☰</button>
    <a class="logo" href="index.html">Fit<span>Fuel</span></a>
    <a class="back-link" href="index.html">← Inicio</a>
  </div>
  <div class="user-pill">
    <div class="user-avatar" id="userInitial">?</div>
    <span id="userName">Cargando...</span>
  </div>
</header>

<div class="app-layout">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-label">Tu perfil</div>
      <div class="profile-card" id="profileCard">
        <div class="profile-name" id="pName">—</div>
        <div class="profile-row"><span>Objetivo</span><span id="pGoal">—</span></div>
        <div class="profile-row"><span>Actividad</span><span id="pActivity">—</span></div>
        <div class="profile-row"><span>Peso</span><span id="pWeight">—</span></div>
        <div class="profile-row"><span>Altura</span><span id="pHeight">—</span></div>
        <div class="profile-row"><span>IMC</span><span id="pBMI">—</span></div>
      </div>
      <div class="macro-bar" id="macroBar" style="display:none">
        <div class="sidebar-label" style="margin-top:1rem;margin-bottom:.5rem">Macros estimados/día</div>
        <div class="macro-row"><span>Proteína</span><span id="mProtein" style="color:var(--lime)">—g</span></div>
        <div class="macro-track" style="margin-bottom:.5rem"><div class="macro-fill" id="mProteinBar" style="width:0%"></div></div>
        <div class="macro-row"><span>Carbohidratos</span><span id="mCarbs" style="color:var(--lime)">—g</span></div>
        <div class="macro-track" style="margin-bottom:.5rem"><div class="macro-fill" id="mCarbsBar" style="width:0%;background:#60a5fa"></div></div>
        <div class="macro-row"><span>Grasas</span><span id="mFats" style="color:var(--lime)">—g</span></div>
        <div class="macro-track"><div class="macro-fill" id="mFatsBar" style="width:0%;background:#f59e0b"></div></div>
      </div>
    </div>
    <div class="quick-btns">
      <div class="sidebar-label">Accesos rápidos</div>
      <button class="quick-btn" onclick="sendQuick('Dame una receta alta en proteína para hoy')"><span class="icon">🥗</span>Receta proteica</button>
      <button class="quick-btn" onclick="sendQuick('¿Qué suplementos me recomiendas para mi objetivo?')"><span class="icon">💊</span>Mis suplementos</button>
      <button class="quick-btn" onclick="sendQuick('Crea un plan de comidas para toda la semana')"><span class="icon">📅</span>Plan semanal</button>
      <button class="quick-btn" onclick="sendQuick('Dame ideas de snacks fit para antes del gym')"><span class="icon">⚡</span>Snacks pre-gym</button>
    </div>
    <div class="history-section">
      <div class="sidebar-label">Historial reciente</div>
      <div id="historyList"></div>
    </div>
  </aside>

  <!-- CHAT -->
  <div class="chat-area" id="chatArea">
    <div class="mode-tabs">
      <button class="mode-tab active" id="tabRecipes" onclick="setMode('recipes')">🥘 Recetas</button>
      <button class="mode-tab" id="tabSupp" onclick="setMode('supplements')">💊 Suplementos</button>
      <button class="mode-tab" id="tabPlan" onclick="setMode('plan')">📅 Plan diario</button>
      <button class="mode-tab" id="tabFree" onclick="setMode('free')">💬 Libre</button>
    </div>

    <!-- Welcome screen -->
    <div class="welcome" id="welcomeScreen">
      <div class="welcome-icon">🌿</div>
      <h2>Hola, <span id="welcomeName">amigo</span> 👋</h2>
      <p>Tu asistente nutricional personalizado está listo. Pregúntame sobre recetas, suplementos o planes de comida basados en tu perfil.</p>
      <div class="welcome-chips" id="chips"></div>
    </div>

    <!-- Messages -->
    <div class="chat-messages" id="chatMessages" style="display:none"></div>

    <!-- Input -->
    <div class="chat-input-area">
      <div class="input-row">
        <textarea id="chatInput" rows="1" placeholder="Pregunta sobre recetas, suplementos, macros…"></textarea>
        <button class="send-btn" id="sendBtn" onclick="sendMessage()">➤</button>
      </div>
      <div class="input-hint">FitFuel IA · Respuestas personalizadas con tu perfil en tiempo real</div>
    </div>
  </div>
</div>

<script>
let user = null;
let chatHistory = [];
let currentMode = 'recipes';

const CHIPS = {
  recipes: [
    '🍳 Desayuno alto en proteína',
    '🥗 Almuerzo para bajar de peso',
    '🍗 Cena pre-entreno',
    '🥤 Batido post-entrenamiento',
    '🥜 Snacks saludables para hoy',
  ],
  supplements: [
    '💊 ¿Necesito creatina?',
    '🥛 Proteína whey: ¿cuándo tomarla?',
    '⚡ Suplementos para energía',
    '😴 Suplementos para recuperación',
    '🧪 Stack completo para mi objetivo',
  ],
  plan: [
    '📅 Plan semanal completo',
    '🌅 Rutina matutina de comidas',
    '🏋️ Plan para días de entreno',
    '🛒 Lista de compras saludables',
    '🔥 Plan de déficit calórico',
  ],
  free: [
    '🤔 ¿Cuántas calorías necesito?',
    '📊 Explícame mis macros',
    '💡 Tips para no romper la dieta',
    '🎯 ¿Cómo llego a mi objetivo?',
    '⚖️ ¿Cuánto debería pesar?',
  ]
};

// Init
window.addEventListener('DOMContentLoaded', () => {
  const stored = sessionStorage.getItem('fitfuel_user');
  if (!stored) return; // show auth guard

  user = JSON.parse(stored);
  document.getElementById('authGuard').style.display = 'none';

  // Fill UI
  document.getElementById('userName').textContent = user.name.split(' ')[0];
  document.getElementById('userInitial').textContent = user.name[0].toUpperCase();
  document.getElementById('pName').textContent = user.name;
  document.getElementById('pGoal').textContent = user.goal;
  document.getElementById('pActivity').textContent = user.activity;
  document.getElementById('pWeight').textContent = user.weight + ' kg';
  document.getElementById('pHeight').textContent = user.height + ' cm';

  // BMI
  const bmi = (user.weight / ((user.height/100)**2)).toFixed(1);
  document.getElementById('pBMI').textContent = bmi;

  // Macros (Mifflin-St Jeor + activity)
  const bmr = user.weight * 10 + user.height * 6.25 - user.age * 5 + 5;
  const actMult = { sedentario:1.2, ligero:1.375, moderado:1.55, activo:1.725, 'muy activo':1.9 };
  const tdee = Math.round(bmr * (actMult[user.activity] || 1.55));
  let calories = tdee;
  if (user.goal.includes('perder')) calories = Math.round(tdee * 0.82);
  if (user.goal.includes('ganar')) calories = Math.round(tdee * 1.12);

  const protein = Math.round(user.weight * 2.0);
  const fats    = Math.round(calories * 0.25 / 9);
  const carbs   = Math.round((calories - protein*4 - fats*9) / 4);

  document.getElementById('mProtein').textContent = protein + 'g';
  document.getElementById('mCarbs').textContent   = carbs + 'g';
  document.getElementById('mFats').textContent    = fats + 'g';
  document.getElementById('mProteinBar').style.width = Math.min(100, (protein/250)*100) + '%';
  document.getElementById('mCarbsBar').style.width   = Math.min(100, (carbs/350)*100) + '%';
  document.getElementById('mFatsBar').style.width    = Math.min(100, (fats/100)*100) + '%';
  document.getElementById('macroBar').style.display = 'block';
  document.getElementById('welcomeName').textContent = user.name.split(' ')[0];

  user._calories = calories;
  user._protein  = protein;
  user._carbs    = carbs;
  user._fats     = fats;

  renderChips();

  // Load history
  renderHistory();
});

function renderChips() {
  const container = document.getElementById('chips');
  container.innerHTML = '';
  CHIPS[currentMode].forEach(c => {
    const btn = document.createElement('button');
    btn.className = 'chip';
    btn.textContent = c;
    btn.onclick = () => sendQuick(c.replace(/^[^\s]+ /,'').trim() || c);
    container.appendChild(btn);
  });
}

function setMode(mode) {
  currentMode = mode;
  document.querySelectorAll('.mode-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('tab' + mode.charAt(0).toUpperCase() + mode.slice(1)).classList.add('active');
  renderChips();
  document.getElementById('chatInput').placeholder =
    mode === 'recipes' ? 'Pide una receta personalizada…' :
    mode === 'supplements' ? 'Pregunta sobre suplementos…' :
    mode === 'plan' ? 'Crea tu plan de comidas…' :
    'Pregunta lo que quieras…';
}

function buildSystemPrompt() {
  return `Eres FitFuel, un experto en nutrición deportiva y recetas saludables. Responde siempre en español.

PERFIL DEL USUARIO (usa estos datos en TODAS tus respuestas):
- Nombre: ${user.name}
- Edad: ${user.age} años
- Peso: ${user.weight} kg
- Altura: ${user.height} cm
- Objetivo: ${user.goal}
- Nivel de actividad: ${user.activity}
- Restricciones: ${user.restrictions || 'ninguna'}
- Calorías diarias estimadas: ${user._calories} kcal
- Macros diarios: ${user._protein}g proteína / ${user._carbs}g carbohidratos / ${user._fats}g grasas

MODO ACTUAL: ${currentMode === 'recipes' ? 'Recetas' : currentMode === 'supplements' ? 'Suplementación' : currentMode === 'plan' ? 'Plan diario' : 'Chat libre'}

INSTRUCCIONES:
- Personaliza SIEMPRE la respuesta con el perfil del usuario
- Para recetas: incluye nombre, ingredientes con cantidades, preparación paso a paso, y macros aproximados
- Para suplementos: incluye nombre, dosis, momento de toma, beneficios y advertencias
- Para planes: crea un plan estructurado por comidas indicando macros
- Usa emojis estratégicamente para mejor lectura
- Sé conciso pero completo (máx 400 palabras por respuesta)
- Si hay restricciones alimentarias, respétalas siempre
- Menciona el nombre del usuario de forma natural (no en cada frase)`;
}

async function callAI(userMessage) {
  chatHistory.push({ role: 'user', content: userMessage });

  const response = await fetch('https://api.anthropic.com/v1/messages', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      model: 'claude-sonnet-4-20250514',
      max_tokens: 1000,
      system: buildSystemPrompt(),
      messages: chatHistory.slice(-12)
    })
  });

  if (!response.ok) throw new Error('API error ' + response.status);
  const data = await response.json();
  const aiText = data.content.map(c => c.text || '').join('');
  chatHistory.push({ role: 'assistant', content: aiText });
  return aiText;
}

function addMessage(role, content) {
  const msgs = document.getElementById('chatMessages');
  const welcome = document.getElementById('welcomeScreen');
  if (welcome.style.display !== 'none') {
    welcome.style.display = 'none';
    msgs.style.display = 'flex';
  }

  const div = document.createElement('div');
  div.className = `msg ${role}`;
  const avatar = role === 'ai' ? '🌿' : (user ? user.name[0].toUpperCase() : '?');
  const avatarEl = `<div class="msg-avatar">${avatar}</div>`;
  const formatted = formatMessage(content);
  const time = new Date().toLocaleTimeString('es', {hour:'2-digit', minute:'2-digit'});
  div.innerHTML = `
    ${avatarEl}
    <div>
      <div class="msg-bubble">${formatted}</div>
      <div class="msg-time">${time}</div>
    </div>`;
  msgs.appendChild(div);
  msgs.scrollTop = msgs.scrollHeight;
  return div;
}

function formatMessage(text) {
  return text
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/\*(.*?)\*/g, '<em>$1</em>')
    .replace(/^### (.*$)/gm, '<h3>$1</h3>')
    .replace(/^- (.*$)/gm, '<li>$1</li>')
    .replace(/(<li>.*<\/li>)/gs, m => `<ul>${m}</ul>`)
    .replace(/\n\n/g, '<br><br>')
    .replace(/\n/g, '<br>');
}

function addTyping() {
  const msgs = document.getElementById('chatMessages');
  const div = document.createElement('div');
  div.className = 'msg ai'; div.id = 'typingMsg';
  div.innerHTML = `<div class="msg-avatar">🌿</div><div class="msg-bubble"><div class="typing"><span></span><span></span><span></span></div></div>`;
  msgs.appendChild(div);
  msgs.scrollTop = msgs.scrollHeight;
}

function removeTyping() {
  const t = document.getElementById('typingMsg');
  if (t) t.remove();
}

async function sendMessage(forcedText) {
  const input = document.getElementById('chatInput');
  const text  = forcedText || input.value.trim();
  if (!text || !user) return;

  input.value = '';
  input.style.height = 'auto';
  document.getElementById('sendBtn').disabled = true;

  addMessage('user', text);
  addTyping();

  // Save to history
  const histEntry = text.slice(0, 60);
  const hist = JSON.parse(sessionStorage.getItem('fitfuel_history') || '[]');
  hist.unshift(histEntry);
  sessionStorage.setItem('fitfuel_history', JSON.stringify(hist.slice(0, 15)));
  renderHistory();

  try {
    const reply = await callAI(text);
    removeTyping();
    addMessage('ai', reply);
  } catch (err) {
    removeTyping();
    addMessage('ai', '⚠️ Ocurrió un error al conectar con la IA. Por favor intenta de nuevo en un momento.');
    chatHistory.pop();
  }

  document.getElementById('sendBtn').disabled = false;
}

function sendQuick(text) {
  document.getElementById('chatInput').value = text;
  sendMessage();
}

function renderHistory() {
  const hist = JSON.parse(sessionStorage.getItem('fitfuel_history') || '[]');
  const el = document.getElementById('historyList');
  el.innerHTML = '';
  if (!hist.length) {
    el.innerHTML = '<div style="font-size:.8rem;color:var(--muted)">Sin historial aún</div>';
    return;
  }
  hist.forEach(h => {
    const d = document.createElement('div');
    d.className = 'history-item';
    d.textContent = h;
    d.onclick = () => sendQuick(h);
    el.appendChild(d);
  });
}

// Input auto-resize
document.getElementById('chatInput').addEventListener('input', function() {
  this.style.height = 'auto';
  this.style.height = Math.min(this.scrollHeight, 120) + 'px';
});
document.getElementById('chatInput').addEventListener('keydown', function(e) {
  if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
});

// Sidebar toggle
document.getElementById('sidebarToggle').addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
});
</script>
</body>
</html>