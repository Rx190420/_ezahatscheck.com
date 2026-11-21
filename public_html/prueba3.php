<?php
// ─── API: responde JSON si es POST ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['f'])) {
    header('Content-Type: application/json; charset=utf-8');

    $f_expr = trim($_POST['f'] ?? '');
    $x0     = floatval($_POST['x0'] ?? 0);
    $y0     = floatval($_POST['y0'] ?? 1);
    $h      = floatval($_POST['h']  ?? 0.1);
    $xn     = floatval($_POST['xn'] ?? 1);

    if ($h == 0) { echo json_encode(['error'=>'h no puede ser cero.']); exit; }

    function safeEval($expr, $x, $y) {
        $expr = str_replace('^', '**', $expr);
        $expr = preg_replace('/\bln\s*\(/',  'log(',   $expr);
        $expr = preg_replace('/\blog\s*\(/', 'log10(', $expr);
        $expr = preg_replace('/\bx\b/', "({$x})", $expr);
        $expr = preg_replace('/\by\b/', "({$y})", $expr);
        foreach (['system','exec','shell_exec','passthru','file','include','require','eval'] as $b)
            if (stripos($expr, $b) !== false) return null;
        try {
            $r = @eval("return (float)({$expr});");
            return (is_float($r) && !is_nan($r) && !is_infinite($r)) ? $r : null;
        } catch (Throwable $e) { return null; }
    }

    $steps = []; $warnings = [];
    $range = $xn - $x0;

    if ($h > 0 && $range < 0) {
        $warnings[] = ['type'=>'direction','msg'=>'⚠ h positivo pero x_final < x_inicial — se ajustó automáticamente.','detail'=>'El signo de h se corrigió para que la integración avance en la dirección correcta.'];
        $h = -abs($h);
    } elseif ($h < 0 && $range > 0) {
        $warnings[] = ['type'=>'direction','msg'=>'⚠ h negativo pero x_final > x_inicial — se ajustó automáticamente.','detail'=>'El signo de h se corrigió para que el método avance hacia x_final.'];
        $h = abs($h);
    }

    $ha  = abs($h);
    $ne  = $ha > 0 ? abs($range) / $ha : 0;

    if ($ha > abs($range) * 0.5)
        $warnings[] = ['type'=>'large_h','msg'=>'⚠ h demasiado grande — pocos pasos, error elevado.','detail'=>sprintf('Con h=%.4f sobre un intervalo de %.4f se darán solo ~%d paso(s). Error local O(h²)≈%.6f. Reduce h para mayor precisión.', $ha, abs($range), max(1,round($ne)), $ha**2)];

    if ($ha > 0 && $ha < abs($range) * 0.0001 && abs($range) > 0)
        $warnings[] = ['type'=>'small_h','msg'=>'⚠ h muy pequeño — muchos pasos, posible error de redondeo acumulado.','detail'=>sprintf('Con h=%.8f se harán ~%d pasos. El error de redondeo puede dominar. Considera h≈%.6f.', $ha, round($ne), abs($range)/100)];

    $cls = $ha > abs($range)*0.3 ? 'grande' : ($ha < abs($range)*0.001 ? 'muy pequeño' : 'adecuado');
    $h_info = ['h'=>$h,'steps'=>round($ne),'local'=>round($ha**2,10),'global'=>round($ha,8),'cls'=>$cls];

    $steps[] = ['i'=>0,'x'=>round($x0,8),'y'=>round($y0,8),'f'=>null,'xp'=>null,'yp'=>null,'hf'=>null];

    $x = $x0; $y = $y0; $cnt = 0; $max = 2000;
    while (true) {
        if ($h > 0 && $x >= $xn - 1e-10) break;
        if ($h < 0 && $x <= $xn + 1e-10) break;
        if ($cnt >= $max) {
            $warnings[] = ['type'=>'max_steps','msg'=>"⚠ Límite de {$max} pasos alcanzado. Cálculo truncado.",'detail'=>'Usa una h más grande para reducir el número de iteraciones.'];
            break;
        }
        $fv = safeEval($f_expr, $x, $y);
        if ($fv === null) {
            $warnings[] = ['type'=>'eval_error','msg'=>"⚠ No se pudo evaluar f en x={$x}, y={$y}.",'detail'=>'La función puede tener una singularidad o error de sintaxis en ese punto.'];
            break;
        }
        $yn = $y + $h * $fv;
        $xn2 = $x + $h;
        $cnt++;
        $steps[] = ['i'=>$cnt,'x'=>round($xn2,8),'y'=>round($yn,8),'xp'=>round($x,8),'yp'=>round($y,8),'f'=>round($fv,8),'h'=>round($h,8),'hf'=>round($h*$fv,8)];
        $x = $xn2; $y = $yn;
    }

    echo json_encode(['steps'=>$steps,'warnings'=>$warnings,'hinfo'=>$h_info,
        'summary'=>['n'=>$cnt,'xf'=>round($x,8),'yf'=>round($y,8),'f'=>$f_expr,'x0'=>$x0,'y0'=>$y0,'h'=>$h,'xn'=>$xn]]);
    exit;
}
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Método de Euler</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:       #0f1117;
  --surface:  #1a1d27;
  --surface2: #21253a;
  --border:   #2a2f45;
  --border2:  #353b55;
  --blue:     #4f8ef7;
  --cyan:     #38bdf8;
  --purple:   #a78bfa;
  --green:    #34d399;
  --yellow:   #fbbf24;
  --red:      #f87171;
  --text:     #e2e8f0;
  --muted:    #64748b;
  --sans:     'Inter', sans-serif;
  --mono:     'JetBrains Mono', monospace;
}

body { background:var(--bg); color:var(--text); font-family:var(--sans); font-size:15px; line-height:1.6; }

.page { max-width:960px; margin:0 auto; padding:2.5rem 1.5rem 4rem; }

/* ── Header ── */
.header { margin-bottom:2.5rem; }
.header-top { display:flex; align-items:center; gap:.75rem; margin-bottom:.5rem; }
.tag {
  font-family:var(--mono); font-size:.65rem; font-weight:500;
  background:rgba(79,142,247,.12); color:var(--blue);
  border:1px solid rgba(79,142,247,.25); padding:.2rem .6rem; border-radius:4px;
  letter-spacing:.08em; text-transform:uppercase;
}
.header h1 { font-size:clamp(1.8rem,4vw,2.6rem); font-weight:700; color:#fff; letter-spacing:-.02em; }
.header h1 span { color:var(--blue); }
.header p { color:var(--muted); font-size:.9rem; margin-top:.4rem; }

/* ── Cards ── */
.card {
  background:var(--surface); border:1px solid var(--border);
  border-radius:12px; padding:1.5rem; margin-bottom:1.25rem;
}
.card-title {
  font-size:.7rem; font-weight:600; font-family:var(--mono);
  color:var(--muted); letter-spacing:.1em; text-transform:uppercase;
  margin-bottom:1.1rem; display:flex; align-items:center; gap:.5rem;
}
.card-title::before { content:''; display:block; width:3px; height:12px; background:var(--blue); border-radius:2px; }

/* ── Theory ── */
.formula {
  background:var(--bg); border:1px solid var(--border2);
  border-radius:8px; padding:1rem 1.5rem;
  font-family:var(--mono); font-size:1.05rem; color:var(--cyan);
  text-align:center; margin-bottom:1rem; letter-spacing:.03em;
}
.theory-text { font-size:.85rem; color:var(--muted); line-height:1.75; }
.theory-text strong { color:var(--text); font-weight:500; }
.theory-text em { color:var(--purple); font-style:normal; font-family:var(--mono); font-size:.82rem; }

/* ── Form ── */
.form-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; gap:.75rem; align-items:end; }
@media(max-width:700px){ .form-grid{ grid-template-columns:1fr 1fr; } }

.field label { display:block; font-size:.72rem; font-weight:500; color:var(--muted); margin-bottom:.35rem; }
.field label .accent { color:var(--cyan); font-family:var(--mono); }
.field input {
  width:100%; background:var(--bg); border:1px solid var(--border2);
  border-radius:8px; color:var(--text); font-family:var(--mono); font-size:.88rem;
  padding:.6rem .9rem; outline:none; transition:border-color .15s, box-shadow .15s;
}
.field input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(79,142,247,.15); }

.calc-btn {
  display:flex; align-items:center; gap:.5rem; justify-content:center;
  background:var(--blue); border:none; border-radius:8px; color:#fff;
  font-family:var(--sans); font-weight:600; font-size:.9rem;
  padding:.65rem 1.5rem; cursor:pointer; transition:background .15s, transform .1s;
  white-space:nowrap; margin-top:1rem;
}
.calc-btn:hover { background:#3b7de8; }
.calc-btn:active { transform:scale(.98); }

.examples { display:flex; gap:.4rem; flex-wrap:wrap; margin-top:.75rem; align-items:center; }
.examples span { font-size:.72rem; color:var(--muted); }
.ex { background:transparent; border:1px solid var(--border2); color:var(--muted);
  font-family:var(--mono); font-size:.7rem; padding:.25rem .6rem; border-radius:5px;
  cursor:pointer; transition:all .15s; }
.ex:hover { border-color:var(--blue); color:var(--blue); background:rgba(79,142,247,.06); }

/* ── Warnings ── */
.warn-card {
  border-radius:8px; padding:.85rem 1rem; margin-bottom:.6rem;
  display:flex; gap:.75rem; align-items:flex-start;
  border:1px solid; animation:fadeUp .3s ease;
}
.warn-card.w-warn { background:rgba(251,191,36,.05); border-color:rgba(251,191,36,.2); }
.warn-card.w-info { background:rgba(56,189,248,.05); border-color:rgba(56,189,248,.2); }
.warn-card.w-err  { background:rgba(248,113,113,.05); border-color:rgba(248,113,113,.2); }
.warn-icon { font-size:1rem; flex-shrink:0; margin-top:.05rem; }
.warn-msg  { font-weight:500; font-size:.82rem; margin-bottom:.2rem; }
.warn-card.w-warn .warn-msg { color:var(--yellow); }
.warn-card.w-info .warn-msg { color:var(--cyan); }
.warn-card.w-err  .warn-msg { color:var(--red); }
.warn-detail { font-size:.77rem; color:var(--muted); line-height:1.6; }

/* ── Stats ── */
.stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:.75rem; margin-bottom:1.25rem; }
.stat {
  background:var(--surface); border:1px solid var(--border); border-radius:10px;
  padding:.9rem 1rem; animation:fadeUp .3s ease;
}
.stat-label { font-size:.65rem; font-weight:500; color:var(--muted); letter-spacing:.08em; text-transform:uppercase; margin-bottom:.3rem; }
.stat-val   { font-family:var(--mono); font-size:1.1rem; font-weight:600; color:var(--blue); }
.stat-val.ok  { color:var(--green); }
.stat-val.bad { color:var(--yellow); }

/* ── Result banner ── */
.result-banner {
  background:linear-gradient(135deg, rgba(79,142,247,.08), rgba(167,139,250,.08));
  border:1px solid rgba(79,142,247,.2); border-radius:12px;
  padding:1.25rem 1.5rem; margin-bottom:1.25rem;
  display:flex; gap:2rem; flex-wrap:wrap; align-items:center;
  animation:fadeUp .4s ease;
}
.rb-item .rb-label { font-size:.68rem; font-weight:500; color:var(--muted); text-transform:uppercase; letter-spacing:.08em; margin-bottom:.2rem; }
.rb-item .rb-val   { font-family:var(--mono); font-size:1.4rem; font-weight:600; }
.rb-item .rb-val.g { color:var(--green); }
.rb-item .rb-val.b { color:var(--blue); }
.rb-item .rb-val.p { color:var(--purple); font-size:1rem; }

/* ── Chart ── */
.chart-card { background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:1.5rem; margin-bottom:1.25rem; animation:fadeUp .4s ease; }
.chart-card h3 { font-size:.7rem; font-weight:600; font-family:var(--mono); color:var(--muted); letter-spacing:.1em; text-transform:uppercase; margin-bottom:1rem; }
#euler-chart { max-height:320px; }

/* ── Steps ── */
.steps-header { font-size:.7rem; font-weight:600; font-family:var(--mono); color:var(--muted); letter-spacing:.1em; text-transform:uppercase; margin-bottom:.75rem; padding-bottom:.6rem; border-bottom:1px solid var(--border); }

.step {
  background:var(--surface); border:1px solid var(--border);
  border-radius:10px; margin-bottom:.5rem; overflow:hidden;
  animation:fadeUp .2s ease;
}
.step-head {
  display:flex; align-items:center; gap:.85rem; padding:.7rem 1rem;
  cursor:pointer; transition:background .15s; user-select:none;
}
.step-head:hover { background:rgba(79,142,247,.04); }

.step-badge {
  font-family:var(--mono); font-size:.68rem; font-weight:600;
  background:var(--bg); border:1px solid var(--border2);
  color:var(--blue); padding:.18rem .5rem; border-radius:5px; min-width:44px; text-align:center;
}
.step-badge.init { color:var(--purple); border-color:rgba(167,139,250,.3); }

.step-vals { flex:1; display:flex; gap:1.25rem; flex-wrap:wrap; }
.sv { font-family:var(--mono); font-size:.78rem; }
.sv .k { color:var(--muted); font-size:.68rem; }
.sv .v { color:var(--text); font-weight:500; }

.chevron { color:var(--muted); font-size:.7rem; transition:transform .2s; }
.chevron.open { transform:rotate(90deg); }

.step-body {
  display:none; padding:.9rem 1.1rem 1rem;
  border-top:1px solid var(--border); background:var(--bg);
}
.step-body.open { display:block; }
.step-body-title { font-family:var(--mono); font-size:.65rem; font-weight:600; color:var(--purple); letter-spacing:.1em; text-transform:uppercase; margin-bottom:.6rem; }

.tyo {
  font-family:var(--mono); font-size:.8rem; color:var(--text);
  line-height:1.95; white-space:pre-wrap;
}
.tyo .c1 { color:var(--cyan); }
.tyo .c2 { color:var(--green); }
.tyo .c3 { color:var(--muted); }

/* ── Loading ── */
#loading { display:none; text-align:center; padding:2rem; font-family:var(--mono); font-size:.82rem; color:var(--blue); }
.spinner { display:inline-block; width:14px; height:14px; border:2px solid rgba(79,142,247,.2); border-top-color:var(--blue); border-radius:50%; animation:spin .5s linear infinite; vertical-align:middle; margin-right:.5rem; }

.hidden { display:none !important; }

@keyframes fadeUp { from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:translateY(0)} }
@keyframes spin   { to{transform:rotate(360deg)} }

/* scrollbar */
::-webkit-scrollbar { width:5px; height:5px; }
::-webkit-scrollbar-track { background:var(--bg); }
::-webkit-scrollbar-thumb { background:var(--border2); border-radius:4px; }
</style>
</head>
<body>
<div class="page">

  <!-- Header -->
  <div class="header">
    <div class="header-top"><span class="tag">Matemáticas para Ingeniería II </span></div>
    <h1>Método de <span>Euler</span></h1>
    <p>Resolución numérica de ecuaciones diferenciales ordinarias — dy/dx = f(x, y)</p>
  </div>

  <!-- Theory -->
  <div class="card">
    <div class="card-title">Fundamento matemático</div>
    <div class="formula">y<sub>n+1</sub> = y<sub>n</sub> + h · f(x<sub>n</sub>, y<sub>n</sub>)</div>
    <p class="theory-text">
      Resuelve <strong>dy/dx = f(x,y)</strong> con condición inicial <strong>y(x₀) = y₀</strong>.
      Avanza en pasos de tamaño <strong>h</strong> usando la pendiente del punto actual como
      aproximación lineal. Error local <em>O(h²)</em>, error global acumulado <em>O(h)</em>.
    </p>
  </div>

  <!-- Form -->
  <div class="card">
    <div class="card-title">Parámetros</div>
    <div class="form-grid">
      <div class="field">
        <label><span class="accent">f(x,y)</span> — expresión de dy/dx</label>
        <input id="f" type="text" value="-2*x*y" placeholder="ej: x+y, sin(x)*y, x^2-y">
      </div>
      <div class="field">
        <label><span class="accent">x₀</span> inicial</label>
        <input id="x0" type="number" value="0" step="any">
      </div>
      <div class="field">
        <label><span class="accent">y₀</span> inicial</label>
        <input id="y0" type="number" value="1" step="any">
      </div>
      <div class="field">
        <label>Paso <span class="accent">h</span></label>
        <input id="h" type="number" value="0.1" step="any">
      </div>
      <div class="field">
        <label><span class="accent">x_final</span></label>
        <input id="xn" type="number" value="1" step="any">
      </div>
    </div>
    <div class="examples">
      <span>Ejemplos:</span>
      <button class="ex" onclick="setEx('-2*x*y',0,1,0.1,1)">−2xy</button>
      <button class="ex" onclick="setEx('y',0,1,0.2,2)">y</button>
      <button class="ex" onclick="setEx('x+y',0,0,0.1,1)">x+y</button>
      <button class="ex" onclick="setEx('sin(x)',0,0,0.1,3.14159)">sin(x)</button>
      <button class="ex" onclick="setEx('x*y',1,1,0.05,2)">xy</button>
    </div>
    <button class="calc-btn" onclick="calcular()">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5,3 19,12 5,21"/></svg>
      Calcular
    </button>
  </div>

  <!-- Output -->
  <div id="loading"><span class="spinner"></span>Calculando...</div>
  <div id="output" class="hidden">
    <div id="wbox"></div>
    <div id="stats" class="stats-grid"></div>
    <div id="rbanner"></div>
    <div id="chart-wrap" class="chart-card hidden">
      <h3>Gráfica — Solución Numérica</h3>
      <canvas id="euler-chart"></canvas>
    </div>
    <div id="steps-wrap">
      <div class="steps-header">Pasos del método — clic para expandir cada uno</div>
      <div id="slist"></div>
    </div>
  </div>

</div>
<script>
let chart = null, timers = [];

function setEx(f,x0,y0,h,xn){
  document.getElementById('f').value=f;
  document.getElementById('x0').value=x0;
  document.getElementById('y0').value=y0;
  document.getElementById('h').value=h;
  document.getElementById('xn').value=xn;
}

function calcular(){
  const f=document.getElementById('f').value.trim();
  if(!f){alert('Ingresa f(x,y)');return;}

  timers.forEach(clearTimeout); timers=[];
  if(chart){chart.destroy();chart=null;}
  ['wbox','stats','rbanner','slist'].forEach(id=>document.getElementById(id).innerHTML='');
  document.getElementById('chart-wrap').classList.add('hidden');
  document.getElementById('output').classList.add('hidden');
  document.getElementById('loading').style.display='block';

  const fd=new FormData();
  fd.append('f',f);
  fd.append('x0',document.getElementById('x0').value);
  fd.append('y0',document.getElementById('y0').value);
  fd.append('h',document.getElementById('h').value);
  fd.append('xn',document.getElementById('xn').value);

  // POST al mismo archivo
  fetch(location.href,{method:'POST',body:fd})
    .then(r=>{if(!r.ok)throw new Error('HTTP '+r.status);return r.json();})
    .then(data=>{
      document.getElementById('loading').style.display='none';
      if(data.error){alert(data.error);return;}
      document.getElementById('output').classList.remove('hidden');
      render(data);
    })
    .catch(err=>{
      document.getElementById('loading').style.display='none';
      alert('Error: '+err.message);
    });
}

function render(d){
  const {steps,warnings,hinfo,summary}=d;

  // Warnings
  const wb=document.getElementById('wbox');
  const wtype={direction:'w-info',large_h:'w-warn',small_h:'w-warn',max_steps:'w-warn',eval_error:'w-err'};
  const wicon={direction:'ℹ️',large_h:'⚠️',small_h:'⚠️',max_steps:'⚠️',eval_error:'❌'};
  warnings.forEach(w=>{
    wb.innerHTML+=`<div class="warn-card ${wtype[w.type]||'w-info'}">
      <div class="warn-icon">${wicon[w.type]||'ℹ️'}</div>
      <div><div class="warn-msg">${w.msg}</div><div class="warn-detail">${w.detail}</div></div>
    </div>`;
  });

  // Stats
  const cl=hinfo.cls==='adecuado'?'ok':'bad';
  document.getElementById('stats').innerHTML=`
    <div class="stat"><div class="stat-label">Valor de h</div><div class="stat-val">${hinfo.h}</div></div>
    <div class="stat"><div class="stat-label">Iteraciones</div><div class="stat-val ${cl}">${hinfo.steps}</div></div>
    <div class="stat"><div class="stat-label">Error local O(h²)</div><div class="stat-val">${hinfo.local}</div></div>
    <div class="stat"><div class="stat-label">Error global O(h)</div><div class="stat-val">${hinfo.global}</div></div>
    <div class="stat"><div class="stat-label">Clasificación h</div><div class="stat-val ${cl}">${hinfo.cls}</div></div>`;

  // Banner
  document.getElementById('rbanner').innerHTML=`<div class="result-banner">
    <div class="rb-item"><div class="rb-label">Resultado final</div><div class="rb-val g">y(${summary.xf}) ≈ ${summary.yf}</div></div>
    <div class="rb-item"><div class="rb-label">Pasos</div><div class="rb-val b">${summary.n}</div></div>
    <div class="rb-item"><div class="rb-label">f(x,y)</div><div class="rb-val p">${summary.f}</div></div>
  </div>`;

  // Chart
  document.getElementById('chart-wrap').classList.remove('hidden');
  chart=new Chart(document.getElementById('euler-chart').getContext('2d'),{
    type:'line',
    data:{
      labels:steps.map(s=>s.x),
      datasets:[{label:'y(x) Euler',data:steps.map(s=>s.y),
        borderColor:'#4f8ef7',backgroundColor:'rgba(79,142,247,.07)',
        borderWidth:2,pointBackgroundColor:'#4f8ef7',
        pointRadius:steps.length>80?0:4,pointHoverRadius:6,
        tension:.15,fill:true}]
    },
    options:{responsive:true,animation:{duration:700},
      plugins:{legend:{labels:{color:'#64748b',font:{family:'JetBrains Mono',size:11}}},
        tooltip:{backgroundColor:'#1a1d27',borderColor:'#2a2f45',borderWidth:1,
          titleColor:'#4f8ef7',bodyColor:'#e2e8f0',
          titleFont:{family:'JetBrains Mono',size:11},bodyFont:{family:'JetBrains Mono',size:11},
          callbacks:{title:i=>`x = ${parseFloat(i[0].label).toFixed(6)}`,label:i=>`y ≈ ${parseFloat(i.raw).toFixed(8)}`}}},
      scales:{
        x:{ticks:{color:'#64748b',font:{family:'JetBrains Mono',size:10},maxTicksLimit:10},
           grid:{color:'rgba(42,47,69,.8)'},title:{display:true,text:'x',color:'#64748b',font:{family:'JetBrains Mono'}}},
        y:{ticks:{color:'#64748b',font:{family:'JetBrains Mono',size:10},maxTicksLimit:8},
           grid:{color:'rgba(42,47,69,.8)'},title:{display:true,text:'y',color:'#64748b',font:{family:'JetBrains Mono'}}}
      }}
  });

  // Steps
  const sl=document.getElementById('slist');
  const MAX=500;
  steps.slice(0,MAX).forEach((s,i)=>{
    const init=s.i===0;
    const div=document.createElement('div');
    div.className='step';
    div.innerHTML=`
      <div class="step-head" onclick="toggle(this,${i},${JSON.stringify(s).replace(/"/g,'&quot;')})">
        <div class="step-badge${init?' init':''}">i=${s.i}</div>
        <div class="step-vals">
          <div class="sv"><span class="k">x = </span><span class="v">${s.x}</span></div>
          <div class="sv"><span class="k">y = </span><span class="v">${s.y}</span></div>
          ${!init?`<div class="sv"><span class="k">f = </span><span class="v">${s.f}</span></div>`:''}
        </div>
        <div class="chevron">▶</div>
      </div>
      <div class="step-body" id="sb${i}">
        <div class="step-body-title">${init?'📌 Condición inicial':`📐 Iteración ${s.i}`}</div>
        <div class="tyo" id="ty${i}"></div>
      </div>`;
    sl.appendChild(div);
  });
  if(steps.length>MAX)
    sl.innerHTML+=`<p style="text-align:center;font-family:var(--mono);font-size:.72rem;color:var(--muted);padding:.9rem">
      … y ${steps.length-MAX} pasos más (mostrando los primeros ${MAX})</p>`;
}

function toggle(hdr,i,s){
  const body=document.getElementById('sb'+i);
  const ch=hdr.querySelector('.chevron');
  const open=body.classList.contains('open');
  body.classList.toggle('open',!open);
  ch.classList.toggle('open',!open);
  if(!open){
    const ty=document.getElementById('ty'+i);
    if(!ty.dataset.done){ty.dataset.done='1';type(ty,buildText(s),0,9);}
  }
}

function buildText(s){
  if(s.i===0) return `CONDICIÓN INICIAL
────────────────────────────────────
  x₀ = ${s.x}
  y₀ = ${s.y}

Este valor es exacto — es la condición
inicial del problema. A partir de aquí
el método estimará y usando la pendiente
f(x, y) en cada punto.`;

  return `ITERACIÓN ${s.i}
────────────────────────────────────
 1. Punto anterior:
    x  =  ${s.xp}
    y  =  ${s.yp}

 2. Evaluar pendiente f(x, y):
    f(${s.xp}, ${s.yp})  =  ${s.f}

 3. Fórmula de Euler:
    y_nuevo  =  y  +  h · f(x, y)
    y_nuevo  =  ${s.yp}  +  (${s.h}) · (${s.f})
    y_nuevo  =  ${s.yp}  +  (${s.hf})
    y_nuevo  =  ${s.y}

 4. Avanzar x:
    x_nuevo  =  ${s.xp}  +  ${s.h}  =  ${s.x}

 Resultado → ( ${s.x},  ${s.y} )`;
}

function type(el,txt,pos,spd){
  if(pos>=txt.length)return;
  el.textContent=txt.slice(0,pos+1);
  timers.push(setTimeout(()=>type(el,txt,pos+1,spd),spd));
}

document.addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target.tagName==='INPUT')calcular();});
</script>
</body>
</html>