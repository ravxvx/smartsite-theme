document.addEventListener('DOMContentLoaded',function(){
 const button=document.querySelector('.ss-menu-toggle');
 const nav=document.querySelector('.ss-nav');
 if(!button||!nav)return;
 function closeMenu(){nav.classList.remove('is-open');button.setAttribute('aria-expanded','false');button.setAttribute('aria-label','Open menu');}
 button.addEventListener('click',function(){const open=nav.classList.toggle('is-open');button.setAttribute('aria-expanded',open?'true':'false');button.setAttribute('aria-label',open?'Close menu':'Open menu');});
 nav.querySelectorAll('a').forEach(function(link){link.addEventListener('click',closeMenu);});
 document.addEventListener('keydown',function(e){if(e.key==='Escape'){closeMenu();button.focus();}});
 document.addEventListener('click',function(e){if(!nav.contains(e.target)&&!button.contains(e.target))closeMenu();});
});
