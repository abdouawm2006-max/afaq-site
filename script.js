document.addEventListener('DOMContentLoaded',()=>{
 const stage=document.querySelector('.afaq-stage'),world=stage?.querySelector('.afaq-world');
 fetch('public_settings.php').then(r=>r.json()).then(s=>{
  const words=Array.isArray(s.concepts)?s.concepts:[];
  const chips=[...(stage?.querySelectorAll('.field-chip')||[])];
  words.forEach((w,i)=>{if(chips[i])chips[i].textContent=w;});
  const grid=document.getElementById('conceptGrid');
  if(grid&&words.length){grid.replaceChildren();words.forEach((w,i)=>{
   const card=document.createElement('div');card.className='faculty reveal';
   const n=document.createElement('span');n.textContent=String(i+1).padStart(2,'0');
   card.append(n,document.createTextNode(' '+w));grid.append(card);
  });}
  const a=s.logo_animation||{};
  if(stage){if(a.enabled===false)stage.classList.add('animation-off');
   stage.dataset.speed=String(Number(a.speed??.28));stage.dataset.mouse=a.mouse_effect===false?'0':'1';}
 }).catch(()=>{});
 if(stage&&world){
  const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
  stage.addEventListener('pointermove',e=>{
   if(stage.dataset.mouse==='0'||reduced)return;
   const r=stage.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
   world.style.transform=`rotateX(${-y*13}deg) rotateY(${x*18}deg)`;
   const medal=stage.querySelector('.medal');if(medal)medal.style.transform=`translateY(${y*5}px) rotateY(${x*35}deg)`;
  });
  stage.addEventListener('pointerleave',()=>{world.style.transform='';const m=stage.querySelector('.medal');if(m)m.style.transform='';});
  let start=null;const chips=[...stage.querySelectorAll('.field-chip')];
  function orbit(t){if(!start)start=t;const speed=reduced||stage.classList.contains('animation-off')?0:Number(stage.dataset.speed??.28);
   const radius=stage.clientWidth*.36,tilt=16*Math.PI/180;
   chips.forEach((c,i)=>{const a=(t-start)*.001*speed+i*2*Math.PI/Math.max(chips.length,1),x=Math.sin(a)*radius,d=Math.cos(a)*radius;
    c.style.transform=`translate3d(${x}px,${d*Math.sin(tilt)}px,${d*Math.cos(tilt)}px) translate(-50%,-50%)`;c.style.opacity=String(.7+.3*Math.cos(a));});
   requestAnimationFrame(orbit);}
  requestAnimationFrame(orbit);
 }
 const photo=document.getElementById('photo'),preview=document.getElementById('photoPreview');
 if(photo&&preview)photo.addEventListener('change',()=>{
  const f=photo.files?.[0];if(!f){preview.removeAttribute('src');preview.style.display='none';return;}
  if(!['image/jpeg','image/png','image/webp'].includes(f.type)||f.size>5*1024*1024){photo.value='';alert('اختر صورة JPG أو PNG أو WEBP لا يتجاوز حجمها 5 ميغابايت.');return;}
  preview.src=URL.createObjectURL(f);preview.style.display='block';
 });
});
