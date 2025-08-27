
document.addEventListener('DOMContentLoaded', () => {
  const path = location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.navbar .nav-link, .navbar .btn').forEach(a => {
    const href = a.getAttribute('href');
    if (href === path) a.classList.add('active');
  });
  const y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();

  if (path === 'track.html') initTracking();
  if (path === 'contact.html') initContact();
  if (path === 'login.html') initLogin();
  if (path === 'register.html') initRegister();
});

const MOCK_SHIPMENTS = [
  { tracking: 'QK-1001', status: 'In Transit', route: { origin: 'Karachi', destination: 'Lahore' },
    events: [
      { time: '-26h', location: 'Karachi Hub', details: 'Shipment received at origin facility' },
      { time: '-18h', location: 'Karachi Hub', details: 'Dispatched from origin facility' },
      { time: '-8h',  location: 'Lahore Hub',  details: 'Arrived at destination hub' }
    ]},
  { tracking: 'QK-1002', status: 'Out for Delivery', route: { origin: 'Karachi', destination: 'Islamabad' },
    events: [
      { time: '-14h', location: 'Islamabad Hub', details: 'Arrived at local facility' },
      { time: '-1h',  location: 'Islamabad City', details: 'Out for delivery' }
    ]},
  { tracking: 'QK-2024', status: 'Delivered', route: { origin: 'Lahore', destination: 'Multan' },
    events: [
      { time: '-2d',  location: 'Lahore Hub', details: 'Shipment picked up' },
      { time: '-36h', location: 'Lahore Hub', details: 'Departed origin facility' },
      { time: '-20h', location: 'Multan Hub', details: 'Arrived at destination hub' },
      { time: '-6h',  location: 'Multan City', details: 'Out for delivery' },
      { time: '-2h',  location: 'Multan City', details: 'Delivered - signed by M. Ali' }
    ]}
];

function initTracking(){
  const form = document.getElementById('track-form');
  const input = document.getElementById('track-input');
  const results = document.getElementById('track-results');
  const params = new URLSearchParams(location.search);
  const q = params.get('q');
  if (q) { input.value = q; searchTracking(q, results); }
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    searchTracking(input.value, results);
  });
}

function toDisplayDate(relative){
  try{
    const now = new Date();
    const num = parseInt(relative.slice(1,-1),10);
    const unit = relative.slice(-1);
    const d = new Date(now);
    if (unit === 'h') d.setHours(now.getHours() - num);
    if (unit === 'd') d.setDate(now.getDate() - num);
    return d.toLocaleString();
  }catch(_){ return new Date().toLocaleString(); }
}

function searchTracking(query, container){
  const q = (query||'').trim().toUpperCase();
  container.innerHTML = '';
  if (!q) { container.innerHTML = `<div class="alert alert-warning">Please enter a tracking number.</div>`; return; }
  const found = MOCK_SHIPMENTS.find(s => s.tracking.toUpperCase() === q);
  if (!found){ container.innerHTML = `<div class="alert alert-warning">No shipment found for <strong>${escapeHtml(q)}</strong>.</div>`; return; }
  const header = `
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h5 class="card-title">Shipment ${escapeHtml(found.tracking)}</h5>
        <p class="mb-1"><strong>Status:</strong> ${escapeHtml(found.status)}</p>
        <p class="mb-0"><strong>Route:</strong> ${escapeHtml(found.route.origin)} → ${escapeHtml(found.route.destination)}</p>
      </div>
    </div>`;
  const items = (found.events||[]).map(ev => `
    <div class="list-group-item">
      <div class="d-flex justify-content-between flex-wrap gap-2">
        <div>
          <strong>${escapeHtml(toDisplayDate(ev.time))}</strong>
          <span class="ms-2 text-muted">${escapeHtml(ev.location)}</span>
        </div>
        <div>${escapeHtml(ev.details)}</div>
      </div>
    </div>`).join('') || `<div class="list-group-item text-muted">No events yet.</div>`;
  container.innerHTML = header + `<div class="list-group">${items}</div>`;
}

function initContact(){
  const form = document.getElementById('contact-form');
  const alertBox = document.getElementById('contact-alert');
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    alertBox.classList.remove('d-none');
    form.reset();
    alertBox.scrollIntoView({behavior:'smooth', block:'center'});
  });
}

function initLogin(){
  const form = document.getElementById('login-form');
  const alertBox = document.getElementById('login-alert');
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    alertBox.classList.remove('d-none');
    alertBox.textContent = 'Logged in (demo). No backend connected.';
    setTimeout(()=>{ window.location.href = 'index.html'; }, 1000);
  });
}

function initRegister(){
  const form = document.getElementById('register-form');
  const alertBox = document.getElementById('register-alert');
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    alertBox.classList.remove('d-none');
    alertBox.textContent = 'Registration saved (demo). Please login.';
    setTimeout(()=>{ window.location.href = 'login.html'; }, 1000);
  });
}

function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, s => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  })[s]);
}
