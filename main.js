// Auto-dismiss flash messages
document.querySelectorAll('.flash').forEach(el => {
  setTimeout(() => { el.style.transition='opacity .5s'; el.style.opacity='0';
    setTimeout(()=>el.remove(), 600); }, 5000);
});

// Mobile nav toggle
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.nav-toggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      document.getElementById('nav').classList.toggle('open');
    });
  }
});

// Simple search on home
function goSearch(e){
  e.preventDefault();
  const q = document.getElementById('homeSearch').value.trim();
  if (q) window.location.href = (window.BASE_URL||'/disasterready/') + 'evacuation-centers.php?q=' + encodeURIComponent(q);
  return false;
}