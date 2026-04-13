<!DOCTYPE html>
<html>
<head>
<title>iPhone UI Perfect Fix</title>

<style>
body{
margin:0;
background:#000;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:-apple-system,BlinkMacSystemFont,sans-serif;
}

.phone{
width:360px;
height:700px;
background:black;
border-radius:40px;
overflow:hidden;
position:relative;
}

.page{
display:none;
width:100%;
height:100%;
position:absolute;
top:0;
left:0;
}

/* 🍎 APPLE BOOT FIXED */
#boot{
background:#000;
display:flex;
justify-content:center;
align-items:center;
}

.apple{
font-size:90px;
animation:apple 2s ease-in-out;
}

@keyframes apple{
0%{opacity:0; transform:scale(0.5);}
50%{opacity:1;}
100%{opacity:0; transform:scale(1.2);}
}

/* 🔒 LOCK SCREEN FIXED */
#lock{
background:linear-gradient(to bottom,#000,#111);
color:white;
display:flex;
flex-direction:column;
align-items:center;
justify-content:flex-start;
padding-top:50px;
}

/* top time (status bar style) */
.top-time{
position:absolute;
top:10px;
font-size:14px;
opacity:0.8;
}

/* big clock */
.big-time{
font-size:65px;
font-weight:300;
margin-top:40px;
}

.date{
font-size:14px;
opacity:0.7;
margin-bottom:40px;
}

/* dots */
.dots{
font-size:20px;
letter-spacing:8px;
margin-bottom:15px;
}

/* 🔢 PASSWORD KEYPAD FIXED (iPhone style) */
.keypad{
display:grid;
grid-template-columns:repeat(3,80px);
gap:15px;
margin-top:10px;
}

.key{
width:80px;
height:80px;
border-radius:50%;
background:rgba(255,255,255,0.08);
display:flex;
justify-content:center;
align-items:center;
font-size:22px;
cursor:pointer;
transition:0.2s;
}

.key:active{
transform:scale(0.9);
background:rgba(255,255,255,0.2);
}

/* unlock button */
.enter{
margin-top:20px;
padding:14px 35px;
background:#0a84ff;
border-radius:30px;
font-size:14px;
}

/* 📱 HOME */
#home{
background:url("https://images.unsplash.com/photo-1500530855697-b586d89ba3ee");
background-size:cover;
background-position:center;
color:white;
position:relative;
}

#home::before{
content:"";
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.35);
backdrop-filter:blur(6px);
}

.app-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
padding:30px;
justify-items:center;
margin-top:60px;
position:relative;
z-index:2;
}

.app{
text-align:center;
cursor:pointer;
}

.icon{
width:70px;
height:70px;
border-radius:20px;
display:flex;
justify-content:center;
align-items:center;
font-size:30px;
box-shadow:0 8px 20px rgba(0,0,0,0.4);
}

.label{
font-size:12px;
margin-top:5px;
}

/* APPS */
#table,#gallery,#aditya,#barkha{
background:#000;
color:white;
text-align:center;
padding:10px;
height:100%;
}

input{
width:85%;
padding:12px;
border-radius:12px;
border:none;
text-align:center;
margin:10px;
}

button{
padding:10px 15px;
border-radius:20px;
border:none;
background:#0a84ff;
color:white;
margin:5px;
}

#photos{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:10px;
padding:10px;
}

#photos img{
width:85px;
height:85px;
border-radius:12px;
object-fit:cover;
}

iframe{
width:95%;
height:200px;
border-radius:12px;
}
</style>
</head>

<body>

<div class="phone">

<!-- 🍎 BOOT -->
<div id="boot" class="page">
<div class="apple">🍎</div>
</div>

<!-- 🔒 LOCK -->
<div id="lock" class="page">

<div class="top-time" id="topTime"></div>
<div class="big-time" id="bigTime"></div>
<div class="date">Sunday • April 12</div>

<div class="dots" id="dots">○ ○ ○ ○</div>

<div class="keypad">
<div class="key" onclick="press(1)">1</div>
<div class="key" onclick="press(2)">2</div>
<div class="key" onclick="press(3)">3</div>
<div class="key" onclick="press(4)">4</div>
<div class="key" onclick="press(5)">5</div>
<div class="key" onclick="press(6)">6</div>
<div class="key" onclick="press(7)">7</div>
<div class="key" onclick="press(8)">8</div>
<div class="key" onclick="press(9)">9</div>
<div></div>
<div class="key" onclick="press(0)">0</div>
<div class="key" onclick="clearPin()">⌫</div>
</div>

<div class="enter" onclick="unlock()">Unlock</div>
</div>

<!-- 📱 HOME -->
<div id="home" class="page">

<div class="app-grid">

<div class="app" onclick="openApp('table')">
<div class="icon" style="background:orange;">📊</div>
<div class="label">Table</div>
</div>

<div class="app" onclick="openApp('gallery')">
<div class="icon" style="background:#4cd964;">📸</div>
<div class="label">PM BHAI</div>
</div>

<div class="app" onclick="openApp('aditya')">
<div class="icon" style="background:#ff3b30;">▶️</div>
<div class="label">ADITYA</div>
</div>

<div class="app" onclick="openApp('barkha')">
<div class="icon" style="background:linear-gradient(135deg,#ff9a9e,#fad0c4);">🌸</div>
<div class="label">BARKHA</div>
</div>

</div>
</div>

<!-- APPS -->
<div id="table" class="page">
<h3>Table App</h3>
<input type="number" id="num">
<button onclick="generate()">Generate</button>
<button onclick="goHome()">Back</button>
<div id="result"></div>
</div>

<div id="gallery" class="page">
<h3>Gallery</h3>
<input type="file" id="upload">
<button onclick="addPhoto()">Add</button>
<button onclick="goHome()">Back</button>
<div id="photos"></div>
</div>

<div id="aditya" class="page">
<h3 style="color:red;">ADITYA</h3>
<a href="https://www.youtube.com/@RIGELADITYA24" target="_blank">
<button style="background:red;">Open Channel</button>
</a>
<iframe></iframe>
<button onclick="goHome()">Back</button>
</div>

<div id="barkha" class="page">
<h2>🌸 BARKHA</h2>
<p>Beautiful Mood App</p>
<button onclick="goHome()">Back</button>
</div>

</div>

<script>

let pin="";

/* BOOT */
document.getElementById("boot").style.display="flex";
setTimeout(()=>{
document.getElementById("boot").style.display="none";
document.getElementById("lock").style.display="flex";
},2000);

/* TIME FIX */
setInterval(()=>{
let d=new Date();
let t=d.getHours()+":"+String(d.getMinutes()).padStart(2,'0');

document.getElementById("topTime").innerText=t;
document.getElementById("bigTime").innerText=t;

},1000);

/* PIN */
function press(n){
if(pin.length<4){
pin+=n;
updateDots();
}
}

function updateDots(){
let d="";
for(let i=0;i<pin.length;i++) d+="● ";
for(let i=pin.length;i<4;i++) d+="○ ";
document.getElementById("dots").innerText=d;
}

function clearPin(){
pin=pin.slice(0,-1);
updateDots();
}

/* UNLOCK */
function unlock(){
if(pin==="6666"){
showPage("home");
}else{
alert("Wrong PIN");
pin="";
updateDots();
}
}

/* PAGE SWITCH */
function showPage(id){
document.querySelectorAll(".page").forEach(p=>p.style.display="none");
document.getElementById(id).style.display="flex";
}

/* OPEN */
function openApp(id){
showPage(id);
}

function goHome(){
showPage("home");
}

/* TABLE */
function generate(){
let n=document.getElementById("num").value;
let out="";
for(let i=1;i<=10;i++)
out+=`${n} × ${i} = ${n*i}<br>`;
document.getElementById("result").innerHTML=out;
}

/* GALLERY */
function addPhoto(){
let f=document.getElementById("upload").files[0];
if(!f)return;
let r=new FileReader();
r.onload=e=>{
let img=document.createElement("img");
img.src=e.target.result;
document.getElementById("photos").appendChild(img);
};
r.readAsDataURL(f);
}

</script>

</body>
</html>