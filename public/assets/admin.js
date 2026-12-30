const pages={overview:['Overview','layout-dashboard'],products:['Products','package'],cats:['Categories','layers'],orders:['Orders','shopping-bag'],banners:['Home banners','gallery-horizontal'],promo:['Popup ad','megaphone'],contact:['Contact','phone'],coupons:['Coupons','tag']}
const labels={products:'product',cats:'category',banners:'banner',promo:'popup'}
const storePath=document.body.dataset.shop||'/'
let tab
const option=(v,t,selected)=>`<option value="${v}" ${v===selected?'selected':''}>${esc(t)}</option>`
function orders(limit){
 return data.orders.slice(0,limit).map((o,i)=>`<div class="row"><b>#RT${o.id}</b><div class="flex-1">${esc(o.items)}<p class="muted">${esc(o.method)} · ${esc(o.payment)}</p></div>${money(o.amount)}<select aria-label="Order status" onchange="data.orders[${i}].status=this.value;commit()">${['Pending','Processing','Dispatched','Ready for pickup','Completed','Cancelled'].map(s=>option(s,s,o.status)).join('')}</select></div>`).join('')||'<p class="muted py-6">Orders placed in this browser will appear here.</p>'
}
function overview(){
 const metrics=[['Order value',money(data.orders.reduce((n,o)=>n+(o.status==='Cancelled'?0:o.amount),0)),'orders'],['Orders',data.orders.length,'orders'],['Products',ids().length,'products'],['Categories',categoryIds().length,'cats']]
 return `<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">${metrics.map(([k,v,t])=>`<a class="panel" href="#${t}">${icon(pages[t][1])}<p class="muted">${k}</p><h2>${v}</h2></a>`).join('')}</div>
 <div class="panel mb-6"><div class="flex justify-between"><h3>Recent orders</h3><a class="link" href="#orders">All orders</a></div>${orders(5)}</div>
 <h3 class="mb-4">Storefront content</h3><div class="grid md:grid-cols-3 gap-4">${['banners','promo'].map(k=>`<a class="panel" href="#${k}"><img class="previewArt" src="${esc(src((k==='promo'?data.promo:data[k][0])?.image||'hero.png'))}"><b>${pages[k][0]}</b><p class="muted">${k==='promo'?(data.promo.live?'Enabled':'Disabled'):data[k].filter(a=>a.live).length+' published'}</p></a>`).join('')}</div>`
}
function rows(){
 let items=tab==='products'?match($('lookup')?.value||'').reverse():tab==='cats'?categoryIds():tab==='promo'?[0]:data[tab].map((_,i)=>i)
 if(tab==='products'&&$('group')?.value)items=items.filter(i=>p(i)[1]===+$('group').value)
 return items.map(i=>{
 const a=tab==='promo'?data.promo:data[tab][i]
 let image,title,desc
 if(tab==='products'){image=photo(i);title=nameOf(i);desc=esc(cats[a[1]])+' · '+money(a[2])}
 else if(tab==='cats'){image=picture(data.pictures[i]);title=esc(a);desc=ids().filter(j=>p(j)[1]===i).length+' products'}
 else {image=`<img class="thumb" src="${esc(src(a.image))}">`;title=esc(a.title||a.label||'Popup ad');desc=(a.live?'Published':'Hidden')+(a.seconds?' · After '+a.seconds+' seconds':'')+(a.link?' · '+esc(a.link):'')}
 return `<div class="row">${image}<div class="flex-1 min-w-0"><b>${title}</b><p class="muted">${desc}</p></div>
 ${tab==='banners'&&i?`<button onclick="moveUp(${i})" aria-label="Move up">${icon('chevron-up')}</button>`:''}
 ${a.live!==undefined?`<button onclick="toggle(${i})">${a.live?'Hide':'Publish'}</button>`:''}
 <button class="link" onclick="edit(${i})">Edit</button>${tab!=='promo'?`<button aria-label="Delete" onclick="removeItem(${i})">${icon('trash-2')}</button>`:''}</div>`
 }).join('')||'<p class="muted py-5">No items found.</p>'
}
function updateRows(){$('records').innerHTML=rows();refresh()}
function render(){
 modal.close()
 tab=Object.hasOwn(pages,location.hash.slice(1))?location.hash.slice(1):'overview'
 $('office').innerHTML=`<aside><a class="brand block" href="${storePath}"></a><div class="sidebar">${Object.entries(pages).map(([k,[name,ico]])=>`<a class="${tab===k?'current':''}" href="#${k}">${icon(ico)}${name}</a>`).join('')}</div>
 <a class="link" href="${storePath}">View store</a></aside>
 <main><div class="flex items-center justify-between gap-4 mb-6 flex-wrap"><div><p class="muted">Ranathunga Technologies · Local demo</p><h2>${pages[tab][0]}</h2></div>
 ${labels[tab]&&tab!=='promo'?`<button class="btn" onclick="edit()">${icon('plus')} Add ${labels[tab]}</button>`:''}</div>
 ${tab==='overview'?overview():`<div class="panel">${tab==='products'?`<div class="flex gap-3"><input id="lookup" class="field" oninput="updateRows()" placeholder="Search products"><select id="group" aria-label="Filter categories" onchange="updateRows()"><option value="">All categories</option>${categoryIds().map(j=>option(j,cats[j])).join('')}</select></div>`:''}<div id="records"></div></div>`}
 <div class="flex justify-between gap-4 mt-8 items-center"><p class="muted">Changes apply only in this browser.</p><button class="link" onclick="resetDemo()">Reset demo</button></div></main>`
 if(tab==='contact'){$('records').innerHTML='<form id="contactForm">'+['phone','facebook','instagram','youtube'].map(k=>field(k,k,data.contact[k],'')).join('')+'<button class="btn">Save contact details</button></form>';$('contactForm').onsubmit=e=>{e.preventDefault();data.contact=Object.fromEntries(new FormData(e.target));commit()}}
 else if(tab==='coupons'){$('records').innerHTML=data.coupons.map((c,i)=>`<div class="row">${esc(c.code)} · ${c.percent}% <button onclick="data.coupons.splice(${i},1);commit()">Delete</button></div>`).join('')+'<form id="couponForm">'+field('Code','code')+field('Discount %','percent','','type="number" min="1" max="100" required')+'<button class="btn">Add coupon</button></form>';$('couponForm').onsubmit=e=>{e.preventDefault();const v=Object.fromEntries(new FormData(e.target));data.coupons.push({code:v.code.trim().toUpperCase(),percent:+v.percent});commit()}}
 else if(tab==='orders')$('records').innerHTML=orders(data.orders.length)
 else if(tab!=='overview')updateRows()
 refresh()
}
function commit(){if(persist('Changes saved'))render()}
function resetDemo(){if(confirm('Reset local content, orders, cart and wishlist?')){localStorage.removeItem(key);location.reload()}}
function moveUp(i){const arr=data.banners;[arr[i-1],arr[i]]=[arr[i],arr[i-1]];commit()}
function toggle(i){const a=tab==='promo'?data.promo:data[tab][i];a.live=!a.live;a.revision=Date.now();commit()}
function removeItem(i){
 if(tab==='cats'&&ids().some(j=>p(j)[1]===i))return alert('Move the products into another category first.')
 if(tab==='products'&&data.banners.some(b=>b.id===i))return alert('Remove or change the linked home banner first.')
 if(!confirm('Remove this '+labels[tab]+'?'))return
 if(tab==='products'){data.products[i]=null;delete data.cart[i];data.wish=data.wish.filter(j=>j!==i)}
 else if(tab==='cats'){cats[i]=null;data.pictures[i]=null}
 else data[tab].splice(i,1)
 commit()
}
const field=(label,key,value='',attrs='required maxlength="90"')=>`<label>${label}<input class="field" name="${key}" value="${esc(value)}" ${attrs}></label>`
const area=(label,k,v)=>`<label>${label}<textarea class="field" rows="4" name="${k}" required>${esc(v)}</textarea></label>`
const dropdown=(label,k,options)=>`<label>${label}<select name="${k}">${options}</select></label>`
function edit(i=data[tab].length){
 const old=tab==='promo'?data.promo:data[tab][i],a=old??{},product=tab==='products',cat=tab==='cats'
 if(product&&!categoryIds().length)return alert('Create a category first.')
 const art=product?a[4]:cat?data.pictures[i]:a.image
 let form=''
 if(product)form=field('Product name','title',a[0])+
 dropdown('Category','cat',categoryIds().map(k=>option(k,cats[k],a[1]??(Number($('group').value)||0))).join(''))+
 '<div class="grid grid-cols-2 gap-3">'+field('Price (Rs.)','price',a[2],'type="number" min="1" max="99999999" required')+field('Previous price','old',a[3]||0,'type="number" min="0" max="99999999"')+'</div>'+
 field('Short description','summary',a[5],'required maxlength="160"')+area('Overview','body',a[7]||a[5]||'')+
 area('Specifications · one per line, e.g. RAM:16GB','spec',(a[6]||'').replaceAll('|','\n'))+field('Warranty in months','months',a[8]??12,'type="number" min="0" max="120" required')
 if(cat)form=field('Category name','title',old||'','required maxlength="26"')

 if(tab==='banners')form=field('Banner label','title',a.label)+dropdown('Product overlay','overlay','<option value="">Use image only</option>'+ids().map(j=>option(j,p(j)[0],a.id)).join(''))
 if(tab==='promo')form=field('Delay in seconds','seconds',a.seconds,'type="number" min="2" max="600" required')
 if(tab==='promo'||tab==='banners')form+=field('Destination URL or store link','link',a.link||'#deals','required maxlength="2048"')+'<p class="muted">Use https://, #deals, #shop, #cat/0 or #product/0.</p>'
 if(product||cat)form+=dropdown('Image library','art',(typeof art==='string'?'<option value="">Keep uploaded image</option>':'')+[...base].sort((x,y)=>x[4]-y[4]).map(x=>option(x[4],x[0],art)).join(''))
 else form+=dropdown('Image library','art',(art?'<option value="">Keep current image</option>':'')+['hero.png','desktop.png','audio.png','deal.png'].map((v,j)=>option(v,['Laptop','Gaming PC','Headphones','Gaming deals'][j])).join(''))
 form+='<label>Or upload an image (up to 2 MB)<input type="file" accept="image/png,image/jpeg,image/webp" class="field" name="file"></label><div id="artPreview"></div>'
 if(!product&&!cat)form+=`<label class="flex gap-2 my-4"><input type="checkbox" name="live" ${a.live!==false?'checked':''}>Published</label>`
 popup((old?'Edit ':'Add ')+labels[tab],'<form id="editor">'+form+'<button class="btn w-full mt-3">Save '+labels[tab]+'</button></form>','editor')
 const f=$('editor'),el=f.elements
 let image=art
 const show=()=>{$('artPreview').innerHTML=typeof image==='number'?picture(image):`<img class="previewArt" src="${esc(src(image))}">`}
 function choose(){image=el.art.value?(product||cat?+el.art.value:el.art.value):art;show()}
 choose()
 el.art.onchange=()=>{el.file.value='';choose()}
 el.file.onchange=()=>{
  const file=el.file.files[0]
  if(!file)return choose()
  if(file.size>2097152||!/^image\/(png|jpeg|webp)$/.test(file.type)){alert('Choose a PNG, JPG or WebP up to 2 MB.');el.file.value='';return choose()}
  const reader=new FileReader()
  f.querySelector('button').disabled=true
  reader.onload=()=>{image=reader.result;show();f.querySelector('button').disabled=false}
  reader.onerror=()=>{alert('Cannot read image');f.querySelector('button').disabled=false}
  reader.readAsDataURL(file)
 }
 if(el.overlay)el.overlay.onchange=()=>{if(el.overlay.value)el.link.value='#product/'+el.overlay.value}
 f.onsubmit=e=>{
  e.preventDefault()
  const v=Object.fromEntries(new FormData(f)),name=v.title?.trim()
  if(v.title!==undefined&&!name)return alert('Enter a name.')
  if(v.link&&!safeLink(v.link.trim()))return alert('Enter a valid destination.')
  if(product){
   if(+v.old&&+v.old<=+v.price)return alert('Previous price must be higher than the sale price, or zero.')
   data.products[i]=[name,+v.cat,+v.price,+v.old,image,v.summary,v.spec.split('\n').join('|'),v.body,+v.months]
  }else if(cat){
   if(categoryIds().some(j=>i!==j&&cats[j].toLowerCase()===name.toLowerCase()))return alert('This category already exists.')
   cats[i]=name;data.pictures[i]=image
  }else{
   const item={image,live:!!v.live,link:v.link?.trim(),revision:Date.now()}

   if(tab==='banners')data.banners[i]={...item,label:name,id:v.overlay===''?null:+v.overlay}
   if(tab==='promo')data.promo={...item,seconds:+v.seconds}
  }
  commit()
 }
}
window.onhashchange=render
render()

