const hero=document.querySelector('.hero'),search=$('search'),input=search.querySelector('input'),suggest=$('suggest')
let active=0,slideTimer,paused=matchMedia('(prefers-reduced-motion: reduce)').matches
function banner(n){
 clearTimeout(slideTimer)
 const slides=data.banners.filter(b=>b.live)
 hero.hidden=!slides.length
 if(hero.hidden)return
 active=(n+slides.length)%slides.length
 const b=slides[active],i=b.id
 const img=esc(src(b.image))
 hero.classList.toggle('imageOnly',i===null)
 $('slide').innerHTML=`<a class="heroLink" href="${esc(b.link)}" aria-label="${esc(b.label)}">
 <img class="scene" src="${img}" alt="">${i===null?'':`<div class="heroCopy">
 <div class="kicker">${esc(b.label)}</div><h1>${nameOf(i)}</h1><p>${esc(p(i)[5].split(' • ').slice(0,3).join(' • '))}</p>
 ${price(i)}<span class="btn">Shop Now</span></div>`}</a>`
 $('dots').innerHTML=slides.map((_,x)=>`<button aria-label="Offer ${x+1}" class="${active===x?'on':''}" onclick="banner(${x})"></button>`).join('')
 $('dots').hidden=document.querySelector('.controls').hidden=slides.length<2
 refresh()
 function cycle(){
  if(document.hidden||modal.open||hero.querySelector(':focus-visible')||!suggest.hidden)slideTimer=setTimeout(cycle,1500)
  else banner(active+1)
 }
 if(!paused&&slides.length>1)slideTimer=setTimeout(cycle,6500)
}

function categories(){
 const links=categoryIds()
 document.querySelector('.categories').innerHTML=links.map(i=>`<a href="#cat/${i}">${picture(data.pictures[i])}${esc(cats[i])}</a>`).join('')
 document.querySelectorAll('nav a[href^="#cat/"]').forEach(a=>{const i=+a.hash.split('/')[1];a.hidden=!cats[i];a.textContent=cats[i]||''})
}
function menu(){
 popup('All Categories','<a href="#shop">All products</a>'+categoryIds().map(i=>`<a href="#cat/${i}">${esc(cats[i])}</a>`).join('')+'<a href="#deals">Hot Deals</a><a href="#support">Delivery & support</a>')
 modal.querySelectorAll('a').forEach(a=>a.onclick=()=>modal.close())
}
function suggestions(){
 const q=input.value.trim()
 suggest.hidden=!q
 if(!q)return
 const list=match(q)
 suggest.innerHTML=list.length?list.slice(0,5).map(i=>`<a href="#product/${i}">${photo(i)}<div>${nameOf(i)}<p class="muted">${esc(cats[p(i)[1]])}</p></div><strong>${money(p(i)[2])}</strong></a>`).join('')+`<a class="link" href="#search/${encodeURIComponent(q)}">See all results (${list.length})</a>`:'<p class="p-5">No matches. Try another brand or category.</p>'
}
input.oninput=input.onfocus=suggestions
suggest.onclick=()=>suggest.hidden=true
document.addEventListener('pointerdown',e=>{if(!search.contains(e.target))suggest.hidden=true})
search.onfocusout=e=>{if(!search.contains(e.relatedTarget))suggest.hidden=true}
search.onkeydown=e=>{
 if(e.key==='Escape'){input.focus();suggest.hidden=true;e.preventDefault()}
 if(!suggest.hidden&&['ArrowDown','ArrowUp'].includes(e.key)){
  e.preventDefault()
  const a=[input,...suggest.querySelectorAll('a')]
  a[(a.indexOf(document.activeElement)+(e.key==='ArrowDown'?1:-1)+a.length)%a.length].focus()
 }
}
function promoLater(){
 const a=data.promo
 if(!a.live||sessionStorage.getItem('seenDeal')===a.revision+'')return
 if(document.hidden||modal.open||!suggest.hidden||['#checkout','#cart','#success'].includes(location.hash)||document.activeElement.matches('input,textarea,select')){setTimeout(promoLater,6000);return}
 modal.className='promo'
 modal.innerHTML=`<button aria-label="Close" onclick="modal.close()">${icon('x')}</button><a href="${esc(a.link)}" onclick="modal.close()"><img src="${esc(src(a.image))}" alt="View promotion"></a>`
 modal.showModal();refresh();sessionStorage.setItem('seenDeal',String(a.revision))
}
setTimeout(promoLater,data.promo.seconds*1000)
const cartBtn=i=>`<button data-item="${i}" class="btn ${data.cart[i]?'added':''}" onclick="drawer(${i})">${data.cart[i]?icon('check')+' Added ('+data.cart[i]+')':icon('shopping-cart')+' Add to Cart'}</button>`
function drawer(i,buy=false){
 let amount=1,max=99-(data.cart[i]||0)
 popup(buy?'Buy now':'Add to cart',`<div class="drawerProduct">${photo(i)}</div>
 <div class="muted">${esc(cats[p(i)[1]])}</div><h2>${nameOf(i)}</h2>${price(i)}
 <p class="muted">${esc(p(i)[5])}</p>
 <div class="flex items-center justify-between my-6"><b>Quantity</b><div class="stepper"><button aria-label="Decrease" id="less">−</button><output id="qty"></output><button aria-label="Increase" id="more">+</button></div></div>
 <p class="muted">${data.cart[i]?data.cart[i]+' already in cart':''}</p>
 <div class="row justify-between mb-5"><b>Subtotal</b><h3 id="line"></h3></div>
 <button class="btn w-full" id="confirmAdd"></button><a href="#cart" class="text-center link">View cart</a>`,'drawer')
 function update(n){
  amount=Math.max(0,Math.min(max,amount+n))
  $('qty').value=amount;$('line').textContent=money(amount*p(i)[2])
  $('less').disabled=amount<=1;$('more').disabled=amount>=max
  $('confirmAdd').disabled=!max;$('confirmAdd').textContent=max?(buy?'Continue to checkout':'Add to cart'):'Cart limit reached'
 }
 $('less').onclick=()=>update(-1);$('more').onclick=()=>update(1);update(0)
 $('confirmAdd').onclick=()=>{
  modal.close();add(i,amount)
  document.querySelectorAll('[data-item="'+i+'"]').forEach(btn=>btn.outerHTML=cartBtn(i))
  updateHeader();refresh();if(buy)location.hash='checkout'
 }
}
function detail(i){
 const a=p(i),specs=a[6].split('|').filter(Boolean)
 return `<span class="muted"> / </span><a class="link" href="#cat/${a[1]}">${esc(cats[a[1]])}</a>
 <div class="grid md:grid-cols-2 gap-8 lg:gap-14 items-center my-8 product">
 <button class="gallery" aria-label="Enlarge product image" onclick="popup(nameOf(${i}),photo(${i}),'zoom')">${photo(i)}${icon('zoom-in')}</button>
 <div><div class="flex gap-3 items-center"><span class="stock">In stock</span><span class="muted">SKU RT-${1000+i}</span></div>
 <h1>${nameOf(i)}</h1><p class="muted">${esc(a[5])}</p>${price(i)}
 ${a[3]>a[2]?`<p class="saving">Save ${money(a[3]-a[2])}</p>`:''}
 <div class="flex items-center gap-3 flex-wrap my-6">${cartBtn(i)}<button class="btn soft" onclick="drawer(${i},true)">Buy Now</button>${heart(i)}</div>
 <div class="info">${icon('truck')} Islandwide delivery · Rs. 500</div>
 <div class="info">${icon('store')} Free pickup in store</div>
 <div class="info">${icon('shield-check')} ${a[8]?a[8]+'-month warranty':'Contact store for warranty details'}</div></div></div>
 <div class="grid md:grid-cols-2 gap-8 lg:gap-14 border-t border-slate-200 pt-8">
 <div><h2>Product overview</h2><p class="leading-7 my-5">${esc(a[7]||a[5])}</p>
 <details><summary>Delivery and payment</summary>Choose delivery or store pickup at checkout. Pay on receipt or select bank transfer. Prices and policies are for demonstration.</details>
 <details><summary>Warranty and support</summary>Keep the invoice and serial number. Confirm coverage with the store before buying.</details></div>
 <div><h2>Specifications</h2><dl class="mt-4">${specs.map(s=>{let [k,...v]=s.split(':');return `<div class="spec"><dt>${esc(k)}</dt><dd>${esc(v.join(':'))}</dd></div>`}).join('')}</dl></div></div>`+title('You may also like')+cards(ids().filter(j=>j!==i).sort((x,y)=>(p(y)[1]===a[1])-(p(x)[1]===a[1])).slice(0,5))
}


function add(i,n=1){
 data.cart[i]=Math.min(99,(data.cart[i]||0)+n)
 if(!data.cart[i])delete data.cart[i]
 persist(location.hash==='#cart'?'':'Added to cart')
 if(location.hash==='#cart')render()
}
function wish(i){
 let a=data.wish
 if(a.includes(i))a.splice(a.indexOf(i),1);else a.push(i)
 persist(a.includes(i)?'Saved to wishlist':'Removed from wishlist');render()
}
const heart=i=>`<button aria-label="Toggle wishlist" aria-pressed="${data.wish.includes(i)}" class="${data.wish.includes(i)?'liked':''}" onclick="wish(${i})">${icon('heart')}</button>`
const empty=t=>`<div class="panel text-center py-12"><h3>${t}</h3><a class="btn mt-5" href="#shop">Browse products</a></div>`
function cards(list){
 return list.length?`<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-5">${list.map(i=>`<article class="card">
 <a href="#product/${i}">${photo(i)}<span class="kind">${esc(cats[p(i)[1]])}</span>${nameOf(i)}</a>
 ${p(i)[3]>p(i)[2]?'<small>−'+Math.round(100*(1-p(i)[2]/p(i)[3]))+'%</small>':''}
 <div class="save">${heart(i)}</div>${price(i)}${cartBtn(i)}</article>`).join('')}</div>`:empty('No products found')
}
const title=t=>`<div class="heading"><h2>${t}</h2></div>`
let selection=[]
function listing(t,list){
 selection=list
 return title(t)+`<div class="flex flex-wrap gap-3 items-center mb-4">
 <label>Price range<select id="budget" onchange="filterList()"><option value="0">Any price</option>${[25000,50000,100000,250000].map(v=>'<option value="'+v+'">Up to '+money(v)+'</option>').join('')}</select></label>
 <label>Sort by<select id="sort" onchange="filterList()"><option>Featured</option><option>Price low to high</option><option>Price high to low</option></select></label>
 <span class="muted ml-auto" id="results">${list.length} results</span></div><div id="grid">${cards(list)}</div>`
}
function filterList(){
 const b=+$('budget').value,s=$('sort').selectedIndex,list=selection.filter(i=>!b||p(i)[2]<=b)
 if(s)list.sort((a,b)=>(p(a)[2]-p(b)[2])*(s===1?1:-1))
 $('grid').innerHTML=cards(list);$('results').textContent=list.length+' results';refresh()
}
const cartIds=()=>Object.keys(data.cart).map(Number)
const total=()=>cartIds().reduce((n,i)=>n+p(i)[2]*data.cart[i],0)
const discount=()=>Math.round(total()*(data.coupons.find(c=>c.code===data.coupon)?.percent||0)/100)
const payable=()=>total()-discount()+data.shipping
function applyCoupon(){const code=$('couponInput').value.trim().toUpperCase();if(!data.coupons.some(c=>c.code===code)){ $('couponStatus').textContent='Invalid coupon';return }data.coupon=code;persist();render()}
function shipping(fee){data.shipping=+fee;persist();render()}
function basket(checkout){
 if(!cartIds().length)return empty('Your cart is empty')
 const rows=cartIds().map(i=>`<div class="row">${photo(i)}<a class="flex-1" href="#product/${i}">${nameOf(i)}<p class="muted">${money(p(i)[2])} × ${data.cart[i]}</p></a>${checkout?'':`<button onclick="add(${i},-1)">−</button>${data.cart[i]}<button onclick="add(${i})">+</button><button aria-label="Remove" onclick="add(${i},-99)">${icon('trash-2')}</button>`}</div>`).join('')
 return title(checkout?'Checkout':'Shopping cart')+`<div class="grid md:grid-cols-2 gap-5 items-start"><div class="panel">${rows}<h3 class="my-5">Coupon discount</h3><input id="couponInput" class="field" placeholder="Try RT10" value="${esc(data.coupon)}"><button class="btn soft" onclick="applyCoupon()">Apply coupon</button> <button class="link" onclick="data.coupon='';persist();render()">Remove</button><p id="couponStatus" role="status">${data.coupon?'Coupon applied':''}</p><h3 class="my-5">Calculate shipping</h3><label>Country<select><option>Sri Lanka</option></select></label><label>Town / City<input class="field"></label><label>Postcode<input class="field"></label><label>Delivery method<select onchange="shipping(this.value)"><option value="500" ${data.shipping===500?'selected':''}>Islandwide delivery · Rs. 500</option><option value="0" ${data.shipping===0?'selected':''}>Free store pickup</option></select></label></div><div class="panel"><h3>Order summary</h3><div class="spec">Subtotal <b>${money(total())}</b></div><div class="spec">Coupon discount <b>− ${money(discount())}</b></div><div class="spec">Shipping <b>${money(data.shipping)}</b></div><h2 class="my-5">Total ${money(payable())}</h2>${checkout?`<form onsubmit="order(event)" autocomplete="off"><p class="muted">Demo only. Use sample details.</p><label>Full name<input class="field" required></label><label>Phone<input class="field" type="tel" required></label>${data.shipping?'<label>Delivery address<input class="field" required></label>':''}<label>Payment<select id="payment"><option>${data.shipping?'Cash on delivery':'Pay at pickup'}</option><option>Bank transfer</option></select></label><button class="btn w-full">Place demo order</button></form>`:'<a class="btn w-full" href="#checkout">Proceed to checkout</a><button class="btn soft w-full mt-4" onclick="print()">Print / save quotation</button>'}</div></div>`
}
function order(e){e.preventDefault();data.orders.unshift({id:1001+data.orders.length,amount:payable(),status:'Pending',items:cartIds().map(i=>p(i)[0]+' × '+data.cart[i]).join(', '),method:data.shipping?'Delivery':'Pickup',payment:$('payment').value});data.cart={};data.coupon='';persist();location.hash='success'}
function accountPage(page){const user=sessionStorage.getItem('rtUser');if(page==='profile'&&user)return `<div class="panel accountPanel"><h2>My profile</h2><p>${esc(user)}</p><button class="btn" onclick="sessionStorage.removeItem('rtUser');location.hash='login'">Sign out</button></div>`;return `<div class="panel accountPanel"><h2>${page==='signup'?'Create account':'Sign in'}</h2><p class="muted">UI demo only. Do not enter real credentials.</p><form onsubmit="event.preventDefault();sessionStorage.setItem('rtUser','Demo customer');location.hash='profile'">${page==='signup'?'<label>Name<input class="field" required></label>':''}<label>Email<input type="email" class="field" required></label><label>Password<input type="password" class="field" required minlength="6"></label><button class="btn w-full">${page==='signup'?'Create demo account':'Sign in (demo)'}</button></form><a class="link" href="#${page==='signup'?'login':'signup'}">${page==='signup'?'Already registered? Sign in':'New customer? Create account'}</a></div>`}
function updateHeader(){$('cartPreview').innerHTML='<h3>Your cart</h3>'+cartIds().map(i=>`<a class="row" href="#product/${i}">${photo(i)}<div>${nameOf(i)}<p>${data.cart[i]} × ${money(p(i)[2])}</p></div></a>`).join('')+`<p>Subtotal: ${money(total())}</p><a class="btn" href="#cart">View cart</a>`;$('footer').innerHTML=`<div class="wrap footerGrid"><div><h3>Ranathunga Technologies</h3><p>Technology for Every Generation</p></div><div><h3>Shop</h3><a href="#shop">All products</a><a href="#deals">Hot deals</a></div><div><h3>Customer care</h3><a href="#support">Delivery & support</a><a href="/profile">My account</a></div><div><h3>Contact us</h3><p>${esc(data.contact.phone||'Phone number coming soon')}</p><div class="social">${['facebook','instagram','youtube'].map(k=>data.contact[k]&&/^https?:\/\//i.test(data.contact[k])?`<a href="${esc(data.contact[k])}" aria-label="${k}">${icon(k)}</a>`:icon(k)).join('')}</div></div></div><div class="wrap footerBottom">© Ranathunga Technologies · All rights reserved</div>`}
function render(){
 modal.close();clearTimeout(slideTimer);categories();suggest.hidden=true;$('count').textContent=Object.values(data.cart).reduce((a,b)=>a+b,0)
 let [page,arg]=location.hash.slice(1).split('/'),html=''
 const home=!page||page==='home'
 $('home').hidden=!home
 const list=ids()
 if(home){banner(active);html=cards(list.slice(0,10))}
 else if(page==='product'&&list.includes(+arg))html=detail(+arg)
 else if(page==='wishlist')html=title('Wishlist')+(data.wish.length?cards(data.wish):empty('Your wishlist is empty'))
 else if(page==='login'){location.replace('/login');return}
 else if(page==='signup'){location.replace('/register');return}
 else if(page==='profile'){location.replace('/profile');return}
 else if(page==='cart'||page==='checkout')html=basket(page==='checkout')
 else if(page==='success'&&data.orders.length)html=empty('Demo order #RT'+data.orders[0].id+' placed')+'<p class="text-center mt-4">No payment was taken.</p>'
 else if(page==='support')html=title('Delivery & support')+'<details open><summary>Delivery options</summary>Choose islandwide delivery for Rs. 500 or free pickup at checkout.</details><details><summary>Payments</summary>Preview cash or bank transfer at checkout. This demo cannot accept payments.</details><details><summary>Warranty and repairs</summary>Keep your invoice and device serial number for service. Confirm coverage with the store before buying. Product images, prices and policies here are illustrative.</details>'
 else if(page==='cat'&&cats[+arg])html=listing(esc(cats[+arg]),list.filter(i=>p(i)[1]===+arg))
 else if(page==='deals')html=listing('Hot Deals',list.filter(i=>p(i)[3]>p(i)[2]))
 else if(page==='search'){
 let q;try{q=decodeURIComponent(arg)}catch{q=''}
 html=listing('Results for “'+esc(q)+'”',match(q))
 }else html=listing('All products',list)
 content.innerHTML=(home?'':'<a href="#home" class="link">Home</a> <span class="muted"> / Store</span>')+html
 updateHeader();refresh()
}
$('search').onsubmit=e=>{e.preventDefault();const q=e.target.elements[0].value.trim();suggest.hidden=true;location.hash=q?'search/'+encodeURIComponent(q):'shop';e.target.elements[0].blur()}
window.onhashchange=()=>{render();scrollTo(0,0)}
persist();render()