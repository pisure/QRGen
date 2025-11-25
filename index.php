<?php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>QRGen — Generador de QR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <div class="container">
    <header>
          <div class="brand">
        <div class="logo">QR</div>
        <div>
          <h1>QRGen</h1>
          <p class="lead">Crea códigos QR desde tu navegador — rápido, privado y sin subir nada.</p>
        </div>
      </div>
      <div class="meta">
        <div class="switch" title="Cambiar tema">
          <button id="themeToggle" class="toggle" aria-pressed="false" aria-label="Alternar tema" title="Alternar tema">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="opacity:.9"><path d="M12 3v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 19v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <div class="knob" aria-hidden="true"></div>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="opacity:.9"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
          </button>
        </div>
      </div>
    </header>

    <main class="card">
      <div class="grid">
        <section>
          <label for="url">Enlace</label>
          <div class="form-row">
            <input id="url" type="url" placeholder="https://tusitio.com" value="" autocomplete="off">
            <button id="generate">Crear código</button>
          </div>
          <div style="display:flex;gap:8px;align-items:center">
            <button id="copy" class="secondary">Copiar URL</button>
            <button id="shorten" class="secondary" title="Crear URL acortada (requiere servicio externo)">Acortar (opcional)</button>
          </div>
          <div style="margin-top:12px;color:var(--muted);font-size:13px">Consejo: introduce una URL válida que comience con <code>http://</code> o <code>https://</code>.</div>
        </section>

        <aside class="preview">
          <div id="qrcodeWrap" aria-live="polite">
            <img id="qrcodeImg" alt="Vista previa del código QR" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
          </div>
          <div class="actions">
            <a id="downloadBtn" class="btn btn--primary btn--full" href="#" download="qr.png" role="button" aria-disabled="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path><path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 15V3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg>
              <span>Descargar PNG</span>
            </a>
            <button id="downloadSVG" class="btn btn--ghost btn--full" style="margin-top:8px">Descargar SVG</button>
          </div>
        </aside>
      </div>
      <footer>Desarrollado por Aaron / psure.</footer>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
  <script>
    // Preferencias de tema
    const root = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    function applyTheme(theme){
      if(theme === 'dark') root.setAttribute('data-theme','dark'); else root.removeAttribute('data-theme');
      themeToggle.classList.toggle('on', theme === 'dark');
      themeToggle.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      localStorage.setItem('qrgen-theme', theme);
    }
    const saved = localStorage.getItem('qrgen-theme') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    applyTheme(saved);
    themeToggle.addEventListener('click', ()=> applyTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'));

    // Elementos
    const input = document.getElementById('url');
    const generateBtn = document.getElementById('generate');
    const qrcodeImg = document.getElementById('qrcodeImg');
    const downloadBtn = document.getElementById('downloadBtn');
    const downloadSVG = document.getElementById('downloadSVG');
    const copyBtn = document.getElementById('copy');

    // Generación
    async function generarQR(text){
      if(!text) return;
      try{
        const isDark = root.getAttribute('data-theme') === 'dark';
        const dataUrl = await QRCode.toDataURL(text, {width: 1024, margin:1, color: {dark: isDark ? '#ffffff' : '#000000', light: isDark ? '#0f1724' : '#ffffff'}});
        qrcodeImg.src = dataUrl;
        // habilitar descarga PNG
        downloadBtn.href = dataUrl;
        downloadBtn.setAttribute('aria-disabled','false');
        downloadBtn.classList.add('download-ready');
        if(downloadBtn.querySelector('span')) downloadBtn.querySelector('span').textContent = 'Descargar PNG';

        // descarga SVG
        try{
          const svg = await QRCode.toString(text, {type:'svg', margin:1, width:1024});
          const svgBlob = new Blob([svg], {type:'image/svg+xml;charset=utf-8'});
          const svgUrl = URL.createObjectURL(svgBlob);
          downloadSVG.onclick = (e)=>{ e.preventDefault(); const a = document.createElement('a'); a.href = svgUrl; a.download = 'qr.svg'; a.click(); };
          downloadSVG.style.display = '';
        }catch(e){
          downloadSVG.style.display = 'none';
        }
      }catch(err){
        alert('No fue posible generar el QR. Revisa la URL e inténtalo de nuevo.');
        console.error(err);
      }
    }

    generateBtn.addEventListener('click', ()=>{
      const val = input.value.trim();
      if(!val){ input.focus(); return; }
      let url = val;
      if(!/^https?:\/\//i.test(url)) url = 'https://' + url;
      generarQR(url);
    });

    // Animación visual en descarga
    downloadBtn.addEventListener('click', (e)=>{
      if(downloadBtn.getAttribute('aria-disabled') === 'true'){
        e.preventDefault(); return;
      }
      const original = downloadBtn.innerHTML;
      downloadBtn.classList.remove('download-ready');
      downloadBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg><span>Descargando</span>';
      setTimeout(()=>{ downloadBtn.innerHTML = original; }, 900);
    });

    // Copiar enlace
    copyBtn.addEventListener('click', async ()=>{
      const val = input.value.trim(); if(!val)return;
      try{ await navigator.clipboard.writeText(val); copyBtn.textContent = 'Copiado'; setTimeout(()=> copyBtn.textContent = 'Copiar enlace',1200);}catch(e){ alert('No se pudo copiar.'); }
    });

    // Permitir generar
    input.addEventListener('keydown', (e)=>{ if(e.key === 'Enter'){ generateBtn.click(); }});

    // Generar un QR por defecto (opcional)
    // generarQR('https://qrgen.com');
  </script>
</body>
</html>
