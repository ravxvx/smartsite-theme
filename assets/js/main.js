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

/* SmartSite 2.5.0 — hero cards travel around the orbit */
document.addEventListener('DOMContentLoaded',function(){
 var orbit=document.querySelector('.ss-orbit');
 if(!orbit)return;
 var cards=[].slice.call(orbit.querySelectorAll('.ss-float-card'));
 if(!cards.length)return;
 var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)');
 var NS='http://www.w3.org/2000/svg';
 var svg=document.createElementNS(NS,'svg');
 svg.setAttribute('class','ss-orbit-links');svg.setAttribute('aria-hidden','true');
 var lines=cards.map(function(){var l=document.createElementNS(NS,'line');svg.appendChild(l);return l;});
 var pulses=cards.map(function(){var g=document.createElementNS(NS,'g');g.setAttribute('class','ss-pulse');var tr=document.createElementNS(NS,'line');tr.setAttribute('class','ss-pulse-trail');var hd=document.createElementNS(NS,'circle');hd.setAttribute('r','3.6');hd.setAttribute('class','ss-pulse-head');g.appendChild(tr);g.appendChild(hd);svg.appendChild(g);return {g:g,tr:tr,hd:hd};});
 orbit.insertBefore(svg,orbit.firstChild);
 var paused=false,last=0,t=0,raf=0,running=false;
 var PERIOD=75; /* seconds for one full lap */
 cards.forEach(function(c){
  c.addEventListener('mouseenter',function(){paused=true;});
  c.addEventListener('mouseleave',function(){paused=false;});
 });
 function enabled(){return !(reduce&&reduce.matches);}
 function place(){
  var W=orbit.clientWidth,H=orbit.clientHeight;
  var vis=cards.filter(function(c){return c.offsetParent!==null;}),n=vis.length;
  for(var i=0;i<n;i++){
   var c=vis[i],cw=c.offsetWidth,ch=c.offsetHeight;
   var rx=Math.max(0,(W-cw)/2-2),ry=Math.max(0,(H-ch)/2-6);
   var a=(t/PERIOD)*2*Math.PI+(i/n)*2*Math.PI-Math.PI/2;
   var bob=Math.sin(t*1.3+i*1.7)*4;
   var ca=Math.cos(a),sa=Math.sin(a),q=W<600?.5:1; /* phones: squarer path so six cards never collide */
   var x=Math.sign(ca)*Math.pow(Math.abs(ca),q)*rx,y=Math.sign(sa)*Math.pow(Math.abs(sa),q)*ry+bob;
   var d=(Math.sin(a)+1)/2; /* 0 = back (top), 1 = front (bottom) */
   var sc=.9+.12*d;
   c.style.transform='translate3d(calc(-50% + '+x.toFixed(1)+'px),calc(-50% + '+y.toFixed(1)+'px),0) scale('+sc.toFixed(3)+')';
   c.style.opacity=(.72+.28*d).toFixed(2);
   c.style.zIndex=String(2+Math.round(d*10));
   var l=lines[cards.indexOf(c)];
   l.setAttribute('x1',W/2);l.setAttribute('y1',H/2);
   l.setAttribute('x2',(W/2+x).toFixed(1));l.setAttribute('y2',(H/2+y).toFixed(1));
   l.style.opacity=(.25+.55*d).toFixed(2);l.style.display='';
   var k=cards.indexOf(c),ps=pulses[k],ph=((t/2.6)+k*.37)%1; /* one pulse every 2.6 s, staggered */
   var f1=.26+.74*ph,f0=Math.max(.26,f1-.24),env=Math.sin(Math.PI*ph);
   var cx=W/2,cy=H/2;
   ps.tr.setAttribute('x1',(cx+x*f0).toFixed(1));ps.tr.setAttribute('y1',(cy+y*f0).toFixed(1));
   ps.tr.setAttribute('x2',(cx+x*f1).toFixed(1));ps.tr.setAttribute('y2',(cy+y*f1).toFixed(1));
   ps.hd.setAttribute('cx',(cx+x*f1).toFixed(1));ps.hd.setAttribute('cy',(cy+y*f1).toFixed(1));
   ps.g.style.opacity=(Math.min(1,env*1.6)*(.7+.3*d)).toFixed(2);ps.g.style.display='';
  }
  cards.forEach(function(c,k){if(vis.indexOf(c)<0){lines[k].style.display='none';pulses[k].g.style.display='none';}});
 }
 var rings=[orbit.querySelector('.ring-one'),orbit.querySelector('.ring-two')];
 var nodes=[
  {el:orbit.querySelector('.node-one'),ring:0,ph:0,sp:1/22},
  {el:orbit.querySelector('.node-three'),ring:0,ph:Math.PI,sp:1/22},
  {el:orbit.querySelector('.node-two'),ring:1,ph:1.2,sp:-1/30}
 ];
 function ringAngle(r){
  var m=window.getComputedStyle(r).transform;
  if(!m||m==='none')return 0;
  var v=m.match(/matrix\(([^)]+)\)/);
  if(!v)return 0;
  var q=v[1].split(',');return Math.atan2(parseFloat(q[1]),parseFloat(q[0]));
 }
 function placeNodes(){
  var th=[];
  rings.forEach(function(r,i){th[i]=r?ringAngle(r):0;});
  nodes.forEach(function(n){
   var r=rings[n.ring];if(!n.el||!r)return;
   var rx=r.offsetWidth/2,ry=r.offsetHeight/2,a=n.ph+t*n.sp*2*Math.PI;
   var ex=Math.cos(a)*rx,ey=Math.sin(a)*ry,c=Math.cos(th[n.ring]),s=Math.sin(th[n.ring]);
   var x=ex*c-ey*s,y=ex*s+ey*c;
   n.el.style.transform='translate3d('+x.toFixed(1)+'px,'+y.toFixed(1)+'px,0)';
  });
 }
 function frame(ts){
  if(!running)return;
  if(last&&!paused)t+=Math.min(.1,(ts-last)/1000);
  last=ts;
  place();placeNodes();
  raf=requestAnimationFrame(frame);
 }
 function start(){
  if(running)return;
  running=true;last=0;
  orbit.classList.add('is-orbiting');
  raf=requestAnimationFrame(frame);
 }
 function stop(){
  running=false;cancelAnimationFrame(raf);
  orbit.classList.remove('is-orbiting');
  cards.forEach(function(c){c.style.transform='';c.style.opacity='';c.style.zIndex='';});
  lines.forEach(function(l){l.style.display='none';});
  pulses.forEach(function(q){q.g.style.display='none';});
  nodes.forEach(function(n){if(n.el)n.el.style.transform='';});
 }
 function sync(){if(enabled())start();else stop();}
 window.addEventListener('resize',sync);
 if(reduce&&reduce.addEventListener)reduce.addEventListener('change',sync);
 sync();
});

/* SmartSite 2.8.0 — Form Guard: hidden honeypot + browser marker + fill time for Fluent Forms */
(function(){
 var t0=Date.now();
 function field(f,name,type){
  var el=f.querySelector('input[name="'+name+'"]');
  if(!el){el=document.createElement('input');el.type=type;el.name=name;f.appendChild(el);}
  return el;
 }
 function stamp(){
  var forms=document.querySelectorAll('form.frm-fluent-form');
  for(var i=0;i<forms.length;i++){
   var f=forms[i];
   var hp=field(f,'ss_website','text');
   hp.tabIndex=-1;hp.autocomplete='off';hp.setAttribute('aria-hidden','true');
   hp.style.cssText='position:absolute!important;left:-9999px!important;width:1px;height:1px;opacity:0;pointer-events:none';
   field(f,'ss_js','hidden').value='ok';
   field(f,'ss_t','hidden').value=String(Date.now()-t0);
  }
 }
 ['pointerdown','keydown','input','change','click','touchstart'].forEach(function(ev){document.addEventListener(ev,stamp,true);});
 if(document.readyState!=='loading')stamp();else document.addEventListener('DOMContentLoaded',stamp);
})();
