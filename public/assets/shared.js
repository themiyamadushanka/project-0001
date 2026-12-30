const $=s=>document.getElementById(s),read=id=>JSON.parse($(id).textContent)
const base=read('products'),content=$('content'),modal=$('modal')
const assets=new URL('.',document.currentScript.src).href
const featureSpecs=[
'Processor:Intel Core i7-13650HX|Graphics:NVIDIA RTX 4060 8GB|Display:16″ WUXGA · 165Hz · 16:10|Memory:16GB DDR5|Storage:1TB PCIe NVMe SSD|Connections:USB-C, HDMI 2.1, Wi-Fi 6E|Keyboard:Backlit RGB|Operating system:Windows 11 Home',
'Sensor:HERO 25K|Weight:80 g|Connection:USB receiver|Design:Ambidextrous|Charging:USB',
'Design:Over-ear|Noise control:Active cancellation|Playback:Up to 30 hours|Connection:Bluetooth or 3.5 mm|Charging:USB-C',
'Socket:AM5|Cores:8|Threads:16|Memory support:DDR5|Base clock:4.5 GHz',
'Capacity:1 TB|Interface:USB 3.2 Gen 2|Read speed:Up to 1050 MB/s|Type:Portable SSD',
'Processor:Intel Core i5|Display:15.6″ FHD|Memory:16GB|Storage:512GB SSD|Connectivity:Wi-Fi and Bluetooth|Operating system:Windows 11 Home',
'Processor:AMD Ryzen 5 7600|Graphics:GeForce RTX 4060|Memory:16GB DDR5|Storage:1TB NVMe|Cooling:Air cooled|Case:Tempered glass',
'Size:27″|Panel:IPS|Resolution:1920 × 1080|Refresh rate:75Hz|Ports:HDMI',
'Chipset:NVIDIA RTX 4070|VRAM:12 GB GDDR6X|Interface:PCIe 4.0|Cooling:Triple fan',
'Layout:Tenkeyless|Switch type:Mechanical|Lighting:RGB|Connection:USB wired',
'Speed class:AC1200|Bands:2.4 GHz and 5 GHz|Ethernet:Gigabit|Antennas:4',
'Functions:Print, scan, copy|Paper:Up to A4|Ink:Refillable tanks|Connections:Wi-Fi, USB',
'Fit:In-ear|Charging:USB-C case|Audio:Active noise cancellation|Connection:Bluetooth',
'Panel:24″ IPS|Refresh rate:144Hz|Resolution:Full HD|Connection:HDMI, DisplayPort',
'Processor:Intel Core i5|Memory:16GB|Storage:1TB NVMe|Case:White with RGB cooling',
'Processor:Apple M2|Display:13.6″ Liquid Retina|Memory:8GB unified|Storage:256GB SSD|Charging:MagSafe 3|Operating system:macOS'
]
const initial=()=>({
 products:base.map((a,i)=>[...a,featureSpecs[i],i===0?'A 165Hz display keeps fast games smooth. The RTX 4060 handles high-frame-rate play and video editing, while the 1TB SSD leaves room for your games and projects.':'',12]),
 cats:read('categories'),pictures:read('categories').map((_,i)=>i),cart:{},wish:[],orders:[],
 banners:[['hero.png','Gaming laptops',0],['desktop.png','Gaming desktops',6],['audio.png','Premium audio',2]].map(([image,label,id])=>({image,label,id,link:'#product/'+id,live:true})),
 promo:{image:'deal.png',link:'#deals',seconds:25,live:true}
})
const key='rtDemo2',loadData=()=>JSON.parse(localStorage.getItem(key)||'null')||initial()
let data=loadData(),timer
// Always sync products & categories fresh from SQLite JSON injected by Laravel
const syncServerCatalog=()=>{const freshCats=read('categories');data.cats=freshCats;data.pictures=freshCats.map((_,i)=>i);data.products=base.map((a,i)=>[...a,featureSpecs[i]||'',i===0?'A 165Hz display keeps fast games smooth. The RTX 4060 handles high-frame-rate play and video editing, while the 1TB SSD leaves room for your games and projects.':'',12])}
syncServerCatalog()
let cats=data.cats
const defaults=()=>{delete data.posts;data.contact??={phone:"",facebook:"",instagram:"",youtube:""};data.coupons??=[{code:"RT10",percent:10}];data.shipping??=500;data.coupon??=""};defaults()
const p=i=>data.products[i], ids=()=>data.products.map((_,i)=>i).filter(i=>p(i))
const money=n=>'Rs. '+n.toLocaleString('en-US')
const esc=s=>String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;')
const icon=n=>'<i data-lucide="'+n+'"></i>', refresh=()=>lucide.createIcons()
const src=s=>s.startsWith('data:image/')?s:assets+s
const picture=i=>typeof i==='number'?`<div class="photo" style="--x:${i%4};--y:${Math.floor(i/4)}"></div>`:`<img class="photo uploaded" alt="" src="${esc(src(i))}">`
const photo=i=>picture(p(i)[4])
const price=i=>`<div class="price">${money(p(i)[2])} ${p(i)[3]>p(i)[2]?'<del>'+money(p(i)[3])+'</del>':''}</div>`
const nameOf=i=>esc(p(i)[0])
function persist(message){
 try{localStorage.setItem(key,JSON.stringify(data))}catch{data=loadData();cats=data.cats;alert('Browser storage is full. Try a smaller image.');render();return false}
 if($('count'))$('count').textContent=Object.values(data.cart).reduce((a,b)=>a+b,0)
 if(message){clearTimeout(timer);$('toast').textContent=message;timer=setTimeout(()=>$('toast').textContent='',2400)}
 return true
}
function popup(title,body,style=''){
 modal.className=style
 modal.innerHTML=`<div class="flex justify-between items-center mb-5"><h2>${title}</h2><button aria-label="Close" onclick="modal.close()">${icon('x')}</button></div>`+body
 modal.showModal();refresh()
}
modal.onclick=e=>{if(e.target===modal){const r=modal.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)modal.close()}}
window.addEventListener('storage',e=>{if(e.key===key){const next=loadData();if(modal.open&&modal.classList.contains('editor')&&next.products.length===data.products.length&&JSON.stringify(next.cats)===JSON.stringify(cats)){data=next;cats=data.cats;return}data=next;cats=data.cats;defaults();render()}})
const categoryIds=()=>cats.map((_,i)=>i).filter(i=>cats[i])
const match=(q)=>ids().filter(i=>q.toLowerCase().trim().split(/\s+/).every(w=>[p(i)[0],p(i)[5],cats[p(i)[1]],p(i)[6]].join(' ').toLowerCase().includes(w)))
const safeLink=url=>/^(https?:\/\/[^\s]+|#[a-z][\w/-]*|\/(?![\/\\])[^\s]*)$/i.test(url)

