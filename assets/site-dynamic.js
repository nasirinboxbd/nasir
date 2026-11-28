(()=>{
  const $=(selector,root=document)=>root.querySelector(selector);
  const safePath=value=>typeof value==='string'&&(/^(https?:\/\/|assets\/[A-Za-z0-9_./-]+$)/i.test(value))&&!value.includes('..')?value:'';
  const themes={
    midnight:{bg:'#100b20',bg2:'#1b1231',text:'#f5efff',soft:'rgba(245,239,255,.68)',glass:'rgba(180,146,255,.07)',glass2:'rgba(180,146,255,.12)',border:'rgba(205,180,255,.2)',rose:'#c084fc',gold:'#f4c879',teal:'#67e8d4',coral:'#fb7185'},
    pearl:{bg:'#f4f0e8',bg2:'#fffdf7',text:'#302a38',soft:'rgba(48,42,56,.68)',glass:'rgba(255,255,255,.7)',glass2:'rgba(255,255,255,.88)',border:'rgba(103,83,73,.18)',rose:'#b85c70',gold:'#b78b45',teal:'#4c8f83',coral:'#cf7960'},
    emerald:{bg:'#071d19',bg2:'#0c2b23',text:'#effcf4',soft:'rgba(239,252,244,.68)',glass:'rgba(68,211,155,.07)',glass2:'rgba(68,211,155,.12)',border:'rgba(120,230,177,.2)',rose:'#e28b74',gold:'#e7c878',teal:'#59d6a2',coral:'#ed9777'},
    rose:{bg:'#26101f',bg2:'#38172c',text:'#fff2f5',soft:'rgba(255,242,245,.7)',glass:'rgba(255,151,188,.07)',glass2:'rgba(255,151,188,.12)',border:'rgba(255,179,204,.22)',rose:'#ff8faf',gold:'#f4c47b',teal:'#83d8d0',coral:'#ff9d90'},
    ocean:{bg:'#091a2c',bg2:'#102a43',text:'#eff8ff',soft:'rgba(239,248,255,.7)',glass:'rgba(91,182,236,.07)',glass2:'rgba(91,182,236,.12)',border:'rgba(134,206,247,.2)',rose:'#72b9f4',gold:'#f0cd83',teal:'#57d5d0',coral:'#ff977f'},
    sakura:{bg:'#fff4f5',bg2:'#ffe6ec',text:'#482b3b',soft:'rgba(72,43,59,.68)',glass:'rgba(255,255,255,.68)',glass2:'rgba(255,255,255,.86)',border:'rgba(179,92,124,.2)',rose:'#c94f78',gold:'#b98448',teal:'#4c9d91',coral:'#e57b73'},
    arctic:{bg:'#eaf5f8',bg2:'#f8fdff',text:'#203747',soft:'rgba(32,55,71,.68)',glass:'rgba(255,255,255,.7)',glass2:'rgba(255,255,255,.88)',border:'rgba(69,133,160,.2)',rose:'#387fa6',gold:'#c49b51',teal:'#318f91',coral:'#d87868'},
    terracotta:{bg:'#2a1715',bg2:'#42231e',text:'#fff2e8',soft:'rgba(255,242,232,.7)',glass:'rgba(232,142,99,.07)',glass2:'rgba(232,142,99,.12)',border:'rgba(243,175,130,.2)',rose:'#f29578',gold:'#edc17c',teal:'#8cc5ae',coral:'#ef8668'},
    royal:{bg:'#1a1029',bg2:'#29173d',text:'#f8f0ff',soft:'rgba(248,240,255,.69)',glass:'rgba(192,143,239,.07)',glass2:'rgba(192,143,239,.12)',border:'rgba(209,174,244,.2)',rose:'#cf9af5',gold:'#f0cf87',teal:'#83d8cf',coral:'#f39a9a'},
    noir:{bg:'#111315',bg2:'#202326',text:'#f4f3ef',soft:'rgba(244,243,239,.68)',glass:'rgba(255,255,255,.055)',glass2:'rgba(255,255,255,.09)',border:'rgba(255,255,255,.16)',rose:'#d6a6b5',gold:'#d6c08a',teal:'#9ac7bc',coral:'#df9d82'}
  };
  const selectors={
    'hero.name':'.header h1 .grad-text','hero.title':'.header-title-plain .shimmer','hero.subtitle':'.header-sub',
    'personal.title':'[data-site-section="personal"] .sec-title span','occupation.title':'[data-site-section="occupation"] .sec-title span',
    'education.title':'[data-site-section="education"] .sec-title span','intro.title':'[data-site-section="intro"] .sec-title span',
    'intro.body':'[data-site-section="intro"] .intro-body','family.title':'[data-site-section="family"] .sec-title span',
    'hobbies.title':'[data-site-section="hobbies"] .sec-title span','partner.title':'[data-site-section="partner"] .sec-title span',
    'gallery.title':'.gallery-title span','gallery.subtitle':'.gallery-subtitle',
    'expectations.title':'.expectations-heading span','expectations.intro':'.expectations-intro','expectations.closing':'.expectations-closing',
    'contact.name':'.contact-name .grad-text','contact.role':'.contact-role','footer.text':'.footer'
  };
  function setText(target,value){if(target&&typeof value==='string')target.textContent=value}
  function setMeta(selector,value,attribute='content'){const node=$(selector);if(node&&value)node.setAttribute(attribute,value)}
  function applyContent(content={}){
    for(const [key,selector] of Object.entries(selectors))setText($(selector),content[key]);
    const fixedLists={
      personal:{full_name:['.details-grid .det:nth-child(1) .det-val'],date_of_birth:['.details-grid .det:nth-child(2) .det-val'],age:['.details-grid .det:nth-child(3) .det-val'],religion:['.details-grid .det:nth-child(4) .det-val'],blood_group:['.details-grid .det:nth-child(5) .det-val'],height_weight:['.details-grid .det:nth-child(6) .det-val'],marital_status:['.details-grid .det:nth-child(7) .det-val'],languages:['.details-grid .det:nth-child(8) .det-val'],present_address:['.details-grid .det:nth-child(9) .det-val'],permanent_address:['.details-grid .det:nth-child(10) .det-val']},
      occupation:{grade:['.occ-grade'],position:['.occ-title .grad-text'],organization:['.occ-org'],duty1:['.occ-duty:nth-child(1)'],duty2:['.occ-duty:nth-child(2)'],duty3:['.occ-duty:nth-child(3)']},
      education:{institution1:['.edu-item:nth-child(1) .edu-inst'],degree1:['.edu-item:nth-child(1) .edu-deg'],institution2:['.edu-item:nth-child(2) .edu-inst'],degree2:['.edu-item:nth-child(2) .edu-deg'],institution3:['.edu-item:nth-child(3) .edu-inst'],degree3:['.edu-item:nth-child(3) .edu-deg']},
      hobbies:{item1:['.hobby:nth-child(1)'],item2:['.hobby:nth-child(2)'],item3:['.hobby:nth-child(3)']},
      partner:{age_label:['.pref-card:nth-child(1) .pref-lbl'],age_value:['.pref-card:nth-child(1) .pref-val'],education_label:['.pref-card:nth-child(2) .pref-lbl'],education_value:['.pref-card:nth-child(2) .pref-val'],location_label:['.pref-card:nth-child(3) .pref-lbl'],location_value:['.pref-card:nth-child(3) .pref-val'],religion_label:['.pref-card:nth-child(4) .pref-lbl'],religion_value:['.pref-card:nth-child(4) .pref-val'],marital_label:['.pref-card:nth-child(5) .pref-lbl'],marital_value:['.pref-card:nth-child(5) .pref-val'],character_label:['.pref-card:nth-child(6) .pref-lbl'],character_value:['.pref-card:nth-child(6) .pref-val']},
      family:{father_name:['.fam-card:nth-child(1) .fam-name'],father_note:['.fam-card:nth-child(1) .fam-note'],mother_name:['.fam-card:nth-child(2) .fam-name'],mother_note:['.fam-card:nth-child(2) .fam-note'],brother1_name:['.fam-card:nth-child(3) .fam-name'],brother1_note:['.fam-card:nth-child(3) .fam-note'],brother2_name:['.fam-card:nth-child(4) .fam-name'],brother2_note:['.fam-card:nth-child(4) .fam-note'],brother3_name:['.fam-card:nth-child(5) .fam-name'],brother3_note:['.fam-card:nth-child(5) .fam-note'],brother4_name:['.fam-card:nth-child(6) .fam-name'],brother4_note:['.fam-card:nth-child(6) .fam-note'],sister_name:['.fam-card:nth-child(7) .fam-name'],sister_note:['.fam-card:nth-child(7) .fam-note']}
    };
    for(const [group,fields] of Object.entries(fixedLists))for(const [key,targets] of Object.entries(fields))setText($(targets[0]),content[`${group}.${key}`]);
    setText($('[data-site-section="partner"] .sc > .intro-body'),content['partner.intro']);
    const entries=$$('.expectations-list li');
    for(let i=0;i<5;i++){
      const value=content[`expectations.item${i+1}`];if(typeof value!=='string'||!entries[i])continue;
      const split=value.indexOf(':');entries[i].replaceChildren();
      if(split>0){const heading=document.createElement('strong');heading.textContent=value.slice(0,split+1);entries[i].append(heading,document.createTextNode(' '+value.slice(split+1).trim()))}
      else entries[i].textContent=value;
    }
  }
  function applySections(config){
    const page=$('.page'),nodes=new Map($$('[data-site-section]').map(node=>[node.dataset.siteSection,node]));
    for(const key of config.sections?.order||[])if(nodes.has(key))page.append(nodes.get(key));
    for(const [key,node] of nodes)node.hidden=config.sections?.visible?.[key]===false;
  }
  function applyDesign(design={}){
    const theme=themes[design.theme]||themes.midnight;document.body.dataset.theme=design.theme||'midnight';
    const root=document.documentElement.style;for(const [key,value] of Object.entries(theme))root.setProperty(`--${key}`,value);
    const colors=design.colors||{};if(colors.primary)root.setProperty('--rose',colors.primary);if(colors.secondary)root.setProperty('--gold',colors.secondary);if(colors.accent)root.setProperty('--teal',colors.accent);
    const englishFonts=['Raleway','Playfair Display','Cinzel'];if(englishFonts.includes(design.english_font))document.documentElement.style.setProperty('--font-en',`"${design.english_font}"`);
    const banglaFonts=['Hind Siliguri','Noto Sans Bengali','Baloo Da 2','Kalpurush','SolaimanLipi'];if(banglaFonts.includes(design.bangla_font))document.documentElement.style.setProperty('--font-bn',`"${design.bangla_font}"`);
    const stage=$('.gallery-stage'),frame=$('#gallery-frame'),carousel=design.carousel||{};
    if(stage)stage.dataset.style=['elegant','polaroid','cinematic'].includes(carousel.style)?carousel.style:'elegant';
    if(frame)frame.dataset.overlay=['gradient','soft','dark','none'].includes(carousel.overlay)?carousel.overlay:'gradient';
  }
  function applyBanglaFont(){
    const walker=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);const nodes=[];
    while(walker.nextNode()){const node=walker.currentNode,parent=node.parentElement;if(/[\u0980-\u09ff]/.test(node.nodeValue||'')&&parent&&!parent.closest('script,style,textarea,input,select,[lang="bn"]'))nodes.push(node)}
    for(const node of nodes){const parts=node.nodeValue.split(/([\u0980-\u09ff]+)/);const fragment=document.createDocumentFragment();for(const part of parts){if(!part)continue;if(/[\u0980-\u09ff]/.test(part)){const span=document.createElement('span');span.lang='bn';span.textContent=part;fragment.append(span)}else fragment.append(document.createTextNode(part))}node.parentNode?.replaceChild(fragment,node)}
  }
  function applyMeta(site){
    document.title=site.meta?.title||document.title;setMeta('meta[name="description"]',site.meta?.description);setMeta('meta[property="og:title"]',site.meta?.title);setMeta('meta[property="og:description"]',site.meta?.description);setMeta('meta[property="og:url"]',site.meta?.url);setMeta('meta[property="og:image"]',safePath(site.meta?.image));
    const icon=$('#site-favicon'),favicon=safePath(site.brand?.favicon);if(icon&&favicon)icon.href=favicon;
    const logo=$('[data-site-logo]'),logoPath=safePath(site.brand?.logo);if(logo&&logoPath){logo.src=logoPath;logo.alt=site.content?.['hero.name']||'Profile photo'}
  }
  function applyContact(site){
    const phone=$('.c-link.phone'),email=$('.c-link.email'),facebook=$('.c-link.facebook'),content=site.content||{};
    if(phone){const value=content['contact.phone']||'';phone.href=`tel:${value.replace(/[^+\d]/g,'')}`;phone.textContent=`☎ ${value}`;phone.hidden=site.contact?.show_phone===false||!value}
    if(email){const value=content['contact.email']||'';email.href=`mailto:${value}`;email.textContent=`✉ ${value}`;email.hidden=site.contact?.show_email===false||!value}
    if(facebook){const value=site.contact?.facebook_url||'';let safe='';try{const url=new URL(value);if(url.protocol==='https:'&&(/(^|\.)facebook\.com$/i.test(url.hostname)||/(^|\.)fb\.com$/i.test(url.hostname)))safe=url.href}catch(_){}facebook.href=safe||'#';facebook.hidden=site.contact?.show_facebook!==true||!safe}
  }
  function applyInteraction(settings={}){
    const cursor=$('#cursor-heart');
    if(cursor)cursor.textContent=['❤️','🩷','✨','🌸','⭐','💎','🦋','🌙'].includes(settings.cursor_emoji)?settings.cursor_emoji:'❤️';
    const printStyle=$('#site-print-block');
    if(settings.block_print===true){
      const style=printStyle||document.createElement('style');style.id='site-print-block';
      style.textContent='@media print{html,body{display:none!important;visibility:hidden!important}}';
      if(!printStyle)document.head.append(style);
      document.addEventListener('keydown',blockPrintShortcut,true);
      window.addEventListener('beforeprint',blockPrintEvent,true);
    }else if(printStyle){
      printStyle.remove();document.removeEventListener('keydown',blockPrintShortcut,true);window.removeEventListener('beforeprint',blockPrintEvent,true);
    }
    if(settings.click_sound===true)enableClickSound(settings.sound_preset);
    else disableClickSound();
  }
  function blockPrintShortcut(event){if((event.ctrlKey||event.metaKey)&&event.key.toLowerCase()==='p'){event.preventDefault();event.stopImmediatePropagation()}}
  function blockPrintEvent(event){event.preventDefault()}
  let soundHandler=null,audioContext=null,lastSoundAt=0;
  function disableClickSound(){if(soundHandler){document.removeEventListener('pointerdown',soundHandler,true);soundHandler=null}}
  function enableClickSound(preset){
    disableClickSound();
    const sounds={
      'soft-chime':{type:'sine',notes:[[660,0,.16],[880,.075,.19]],gain:.045},
      'bubble-pop':{type:'sine',notes:[[520,0,.11],[245,.025,.1]],gain:.055,glide:true},
      'sparkle':{type:'sine',notes:[[1046,0,.1],[1568,.045,.15]],gain:.035},
      'wood-tap':{type:'triangle',notes:[[190,0,.055],[135,.018,.065]],gain:.05}
    };
    const sound=sounds[preset]||sounds['soft-chime'];
    soundHandler=event=>{
      if(event.pointerType!=='mouse'||event.button!==0||!event.isPrimary||!event.isTrusted)return;
      const now=performance.now();if(now-lastSoundAt<70)return;lastSoundAt=now;
      try{
        const Audio=window.AudioContext||window.webkitAudioContext;if(!Audio)return;
        audioContext=audioContext||new Audio();if(audioContext.state==='suspended')audioContext.resume();
        const start=audioContext.currentTime;
        for(const [frequency,delay,duration] of sound.notes){
          const osc=audioContext.createOscillator(),gain=audioContext.createGain(),at=start+delay;
          osc.type=sound.type;osc.frequency.setValueAtTime(frequency,at);
          if(sound.glide)osc.frequency.exponentialRampToValueAtTime(Math.max(80,frequency*.55),at+duration);
          gain.gain.setValueAtTime(.0001,at);gain.gain.exponentialRampToValueAtTime(sound.gain,at+.009);gain.gain.exponentialRampToValueAtTime(.0001,at+duration);
          osc.connect(gain);gain.connect(audioContext.destination);osc.start(at);osc.stop(at+duration+.01);
        }
      }catch(_){/* Audio is an optional enhancement. */}
    };
    document.addEventListener('pointerdown',soundHandler,true);
  }
  function buildGallery(items,design){
    const frame=$('#gallery-frame'),dots=$('#gallery-dots'),count=$('#gallery-current'),total=$('#gallery-total');if(!frame||!dots)return;
    frame.replaceChildren();dots.replaceChildren();
    const photos=(items||[]).filter(item=>item.is_visible===undefined||Number(item.is_visible)===1);
    if(!photos.length){const empty=document.createElement('p');empty.className='gallery-caption';empty.textContent='Gallery photos will appear here.';frame.append(empty);const section=$('[data-site-section="gallery"]');if(section)section.hidden=true;return}
    const section=$('[data-site-section="gallery"]');if(section)section.hidden=false;
    const slides=[];let active=0,timer=null,startX=0;
    photos.forEach((photo,i)=>{
      const figure=document.createElement('figure');figure.className='gallery-slide';figure.setAttribute('aria-hidden',i===0?'false':'true');
      const image=document.createElement('img');image.src=safePath(photo.image_path)||'assets/profile.jpg';image.alt=photo.alt_text||photo.caption||`Gallery photo ${i+1}`;image.loading=i===0?'eager':'lazy';
      const caption=document.createElement('figcaption');caption.className='gallery-caption';caption.textContent=photo.caption||'';figure.append(image,caption);frame.append(figure);slides.push(figure);
      const dot=document.createElement('button');dot.type='button';dot.className='gallery-dot';dot.setAttribute('aria-label',`Show photo ${i+1}`);dot.setAttribute('aria-current',i===0?'true':'false');dot.addEventListener('click',()=>{show(i);reset()});dots.append(dot);
    });
    const buttons=$$('.gallery-dot',dots);if(total)total.textContent=String(photos.length).padStart(2,'0');
    function show(next){active=(next+slides.length)%slides.length;slides.forEach((slide,i)=>{slide.classList.toggle('is-active',i===active);slide.setAttribute('aria-hidden',i===active?'false':'true')});buttons.forEach((dot,i)=>dot.setAttribute('aria-current',i===active?'true':'false'));if(count)count.textContent=String(active+1).padStart(2,'0')}
    function reset(){clearInterval(timer);const ms=Math.max(2000,Math.min(20000,Number(design.carousel?.interval)||6000));if(slides.length>1&&!matchMedia('(prefers-reduced-motion: reduce)').matches)timer=setInterval(()=>show(active+1),ms)}
    $('.gallery-prev')?.addEventListener('click',()=>{show(active-1);reset()});$('.gallery-next')?.addEventListener('click',()=>{show(active+1);reset()});
    frame.addEventListener('pointerdown',event=>{startX=event.clientX},{passive:true});frame.addEventListener('pointerup',event=>{const delta=event.clientX-startX;if(Math.abs(delta)>45){show(active+(delta<0?1:-1));reset()}},{passive:true});
    frame.addEventListener('mouseenter',()=>clearInterval(timer));frame.addEventListener('mouseleave',reset);frame.addEventListener('focusin',()=>clearInterval(timer));frame.addEventListener('focusout',reset);show(0);reset();
  }
  async function init(){
    try{const response=await fetch('api.php?action=public-config',{credentials:'same-origin'});if(!response.ok)return;const result=await response.json();if(!result.ok)return;const site=result.site;
      applyMeta(site);applyDesign(site.design);applyContent(site.content);applyContact(site);applyInteraction(site.interaction);applySections(site);buildGallery(site.gallery,site.design);applyBanglaFont();
    }catch(error){console.warn('Website settings could not be loaded.',error)}
  }
  function $$(selector,root=document){return [...root.querySelectorAll(selector)]}
  init();
})();
