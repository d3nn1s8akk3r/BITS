// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {

  // ===== Canvas network visualization =====
  const canvas = document.getElementById('network-canvas');
  if (canvas && canvas.getContext) {
    const ctx = canvas.getContext('2d');
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    const NODE_DENSITY = 0.00005, MIN_RADIUS = 1.2, MAX_RADIUS = 2.8, MAX_SPEED = 0.35,
          CONNECTION_DIST = 140, LINE_BASE_ALPHA = 0.28, DOT_SPEED = 0.0035;

    let nodes = [], links = [];

    function initNetwork() {
      width = canvas.width = window.innerWidth;
      height = canvas.height = window.innerHeight;
      nodes = [];
      links = [];
      const count = Math.max(20, Math.floor(width * height * NODE_DENSITY));
      for(let i=0; i<count; i++){
        nodes.push({
          x: Math.random()*width,
          y: Math.random()*height,
          vx: (Math.random()*2 - 1)*MAX_SPEED,
          vy: (Math.random()*2 - 1)*MAX_SPEED,
          r: MIN_RADIUS + Math.random()*(MAX_RADIUS - MIN_RADIUS)
        });
      }
      for(let i=0; i<nodes.length; i++){
        for(let j=i+1; j<nodes.length; j++){
          links.push({from:i, to:j, progress:Math.random()});
        }
      }
    }

    initNetwork();
    window.addEventListener('resize', initNetwork);

    const mouse = {x: null, y: null};
    window.addEventListener('mousemove', e => {
      mouse.x = e.clientX;
      mouse.y = e.clientY;
    });
    window.addEventListener('mouseleave', () => {
      mouse.x = null;
      mouse.y = null;
    });

    function rgba(r,g,b,a) {
      return `rgba(${r},${g},${b},${a})`;
    }

    function drawNetwork() {
      ctx.clearRect(0, 0, width, height);
      const t = Date.now() * 0.002;

      // Draw nodes
      nodes.forEach(n => {
        n.x += n.vx;
        n.y += n.vy;
        if (n.x < 0 || n.x > width) n.vx *= -1;
        if (n.y < 0 || n.y > height) n.vy *= -1;
        ctx.beginPath();
        ctx.fillStyle = rgba(94, 234, 212, 0.75);
        ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
        ctx.fill();
      });

      // Draw links with animated gradient and moving dots
      links.forEach(l => {
        const a = nodes[l.from], b = nodes[l.to];
        const dx = b.x - a.x, dy = b.y - a.y, dist = Math.hypot(dx, dy);
        if (dist < CONNECTION_DIST) {
          const alpha = (1 - dist / CONNECTION_DIST) * LINE_BASE_ALPHA;
          const pulse = (Math.sin(dist * 0.05 + t) * 0.25) + 0.75;
          const gradient = ctx.createLinearGradient(a.x, a.y, b.x, b.y);
          gradient.addColorStop(0, rgba(94, 234, 212, alpha * pulse));
          gradient.addColorStop(1, rgba(96, 165, 250, alpha * pulse));
          ctx.strokeStyle = gradient;
          ctx.lineWidth = 1.1;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.stroke();

          l.progress += DOT_SPEED * (0.7 + Math.random() * 0.6);
          if (l.progress > 1) l.progress = 0;
          const px = a.x + dx * l.progress;
          const py = a.y + dy * l.progress;
          ctx.beginPath();
          ctx.fillStyle = 'rgba(255,255,255,0.85)';
          ctx.arc(px, py, 1.6, 0, Math.PI * 2);
          ctx.fill();
        }
      });

      // Mouse connections
      if (mouse.x !== null && mouse.y !== null) {
        nodes.forEach(n => {
          const dx = n.x - mouse.x, dy = n.y - mouse.y;
          const dist = Math.hypot(dx, dy);
          if (dist < 160) {
            const alpha = (1 - dist / 160) * 0.45;
            const pulse = (Math.sin(dist * 0.05 + t) * 0.25) + 0.75;
            const gradient = ctx.createLinearGradient(n.x, n.y, mouse.x, mouse.y);
            gradient.addColorStop(0, rgba(94, 234, 212, alpha * pulse));
            gradient.addColorStop(1, rgba(96, 165, 250, alpha * pulse));
            ctx.strokeStyle = gradient;
            ctx.lineWidth = 1.2;
            ctx.beginPath();
            ctx.moveTo(n.x, n.y);
            ctx.lineTo(mouse.x, mouse.y);
            ctx.stroke();
          }
        });
      }

      requestAnimationFrame(drawNetwork);
    }

    drawNetwork();

    // Canvas toggle button
    const canvasToggle = document.getElementById('canvasToggle');
    if(canvasToggle && canvas) {
      canvasToggle.addEventListener('click', () => {
        canvas.style.display = (canvas.style.display === 'none') ? 'block' : 'none';
      });
    }
  }

  // ===== Sidebar Open/Close =====
  const sidebar = document.getElementById('sidebarMenu');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarClose = document.getElementById('sidebarClose');
  if(sidebar && sidebarToggle && sidebarClose){
    sidebarToggle.addEventListener('click', () => sidebar.classList.add('open'));
    sidebarClose.addEventListener('click', () => sidebar.classList.remove('open'));
  }

  // ===== Scroll reveal for cards =====
  const cards = document.querySelectorAll('.card');
  function revealOnScroll() {
    const triggerBottom = window.innerHeight * 0.85;
    cards.forEach(card => {
      const boxTop = card.getBoundingClientRect().top;
      if(boxTop < triggerBottom) card.classList.add('visible');
    });
  }
  window.addEventListener('scroll', revealOnScroll);
  revealOnScroll();

  // ===== Modal Functionality =====
  const modal = document.getElementById('modal');
  const modalContent = document.getElementById('modal-content');

  window.openCase = function(id) {
    const projects = window.projectsData || [];
    const item = projects.find(x => x.id === id);
    if(!item || !modal || !modalContent) return;
    modalContent.innerHTML = `<h2>${item.title}</h2><p>${item.summary}</p>`;
    modal.style.display = 'block';
  }

  window.closeCase = function() {
    if(modal) modal.style.display = 'none';
  }

  if(modal) {
    modal.addEventListener('click', function(e){
      if(e.target === modal || e.target.classList.contains('closeModal')) {
        modal.style.display = 'none';
      }
    });
  }

  // ===== Offerte Form with reCAPTCHA v3 =====
  const form = document.getElementById('offerteForm');
  if(form && typeof grecaptcha !== 'undefined'){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      grecaptcha.execute(window.recaptchaSiteKey, {action: 'offerte'}).then(function(token){
        form.querySelector('input[name="g-recaptcha-response"]')?.remove();

        const recaptchaInput = document.createElement('input');
        recaptchaInput.type = 'hidden';
        recaptchaInput.name = 'g-recaptcha-response';
        recaptchaInput.value = token;
        form.appendChild(recaptchaInput);

        form.submit();
      });
    });
  }

});
