(function(){
 const slides=[...document.querySelectorAll('.neo-hero-slide')];
 const dots=[...document.querySelectorAll('#neoSliderDots button')];
 let active=0, timer=null;
 function showSlide(index){if(!slides.length)return;active=(index+slides.length)%slides.length;slides.forEach((s,i)=>s.classList.toggle('active',i===active));dots.forEach((d,i)=>d.classList.toggle('active',i===active));}
 function startSlider(){if(slides.length<2)return;clearInterval(timer);timer=setInterval(()=>showSlide(active+1),6500)}
 dots.forEach((dot)=>dot.addEventListener('click',()=>{showSlide(Number(dot.dataset.slide));startSlider()}));startSlider();
 const revealObserver=('IntersectionObserver' in window)?new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');revealObserver.unobserve(entry.target)}}),{threshold:.12}):null;
 document.querySelectorAll('.neo-reveal').forEach(el=>{if(revealObserver)revealObserver.observe(el);else el.classList.add('is-visible')});
 // Restrained 3D tilt for desktop pointers; disabled on touch devices.
 if(matchMedia('(hover:hover) and (pointer:fine)').matches){document.querySelectorAll('.neo-category,.neo-product').forEach(card=>{card.addEventListener('mousemove',e=>{const r=card.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;card.style.transform=`translateY(-8px) rotateX(${(-y*5).toFixed(2)}deg) rotateY(${(x*5).toFixed(2)}deg)`});card.addEventListener('mouseleave',()=>{card.style.transform=''})})}
 // Let the existing language switcher continue to control .lang-ar/.lang-en.
})();

/* New products slider: auto-play, loops back to the start, pauses on hover/touch */
(function(){
 const root=document.getElementById('newProducts');if(!root)return;
 const track=root.querySelector('.neo-slider-track');
 const cards=[...track.children];if(cards.length<2)return;
 const rtl=getComputedStyle(track).direction==='rtl';
 const dir=rtl?-1:1;
 function step(){const c=cards[0];const gap=parseFloat(getComputedStyle(track).columnGap)||0;return c.getBoundingClientRect().width+gap}
 function atEnd(){return Math.abs(track.scrollLeft)+track.clientWidth>=track.scrollWidth-4}
 function next(){if(atEnd())track.scrollTo({left:0,behavior:'smooth'});else track.scrollBy({left:dir*step(),behavior:'smooth'})}
 function prev(){if(Math.abs(track.scrollLeft)<4)track.scrollTo({left:dir*(track.scrollWidth-track.clientWidth),behavior:'smooth'});else track.scrollBy({left:-dir*step(),behavior:'smooth'})}
 // DOM order puts the prev button at the start side (right in RTL), next at the end side
 root.querySelector('.neo-slider-next').addEventListener('click',()=>{next();restart()});
 root.querySelector('.neo-slider-prev').addEventListener('click',()=>{prev();restart()});
 let timer=null;
 function start(){stop();timer=setInterval(next,3200)}
 function stop(){if(timer){clearInterval(timer);timer=null}}
 function restart(){start()}
 ['mouseenter','touchstart','focusin'].forEach(e=>root.addEventListener(e,stop,{passive:true}));
 ['mouseleave','touchend','focusout'].forEach(e=>root.addEventListener(e,start,{passive:true}));
 start();
})();
