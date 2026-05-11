// Mobile menu
document.getElementById('hamburger')?.addEventListener('click',()=>{
  document.getElementById('navLinks').classList.toggle('open');
});

// Dark mode
const dt = document.getElementById('darkToggle');
if(localStorage.getItem('mcs-dark')==='1') document.body.classList.add('dark');
dt?.addEventListener('click',()=>{
  document.body.classList.toggle('dark');
  localStorage.setItem('mcs-dark', document.body.classList.contains('dark')?'1':'0');
});

// Text size controls
const root = document.documentElement;
const baseSize = 16;
let curSize = parseInt(localStorage.getItem('mcs-fs')||baseSize,10);
root.style.fontSize = curSize+'px';
document.querySelectorAll('.ts-btn[data-size]').forEach(b=>{
  b.addEventListener('click',()=>{
    const a = b.dataset.size;
    if(a==='up') curSize=Math.min(curSize+2,22);
    else if(a==='down') curSize=Math.max(curSize-2,12);
    else curSize=baseSize;
    root.style.fontSize=curSize+'px';
    localStorage.setItem('mcs-fs',curSize);
  });
});

// Reveal on scroll
const io = new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      e.target.style.opacity=1;
      e.target.style.transform='translateY(0)';
    }
  });
},{threshold:.1});
document.querySelectorAll('.stat-card, .topper-card, .reason-card, .step').forEach(el=>{
  el.style.opacity=0;
  el.style.transform='translateY(20px)';
  el.style.transition='opacity .6s ease, transform .6s ease';
  io.observe(el);
});
