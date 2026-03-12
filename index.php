<!DOCTYPE html>

<html>
<head>
<title>Eid Surprise</title>
<style>
body{
text-align:center;
font-family:Arial;
background:linear-gradient(135deg,#ffd6e7,#fff0f5);
margin-top:120px;
}

h1{
color:#ff2e63;
}

button{
padding:12px 25px;
font-size:18px;
margin:10px;
border:none;
border-radius:8px;
cursor:pointer;
}

#yesBtn{
background:#28a745;
color:white;
}

#noBtn{
background:#dc3545;
color:white;
position:relative;
}

#msg{
margin-top:20px;
font-size:20px;
color:#333;
} </style>

</head>

<body>

<h1>💖 Advance Eid Mubarak Sister 💖</h1>

<p>You are my sweetest sister in the world.</p>
<p>Before Eid comes... tell me something 😊</p>

<p><b>Do you promise to share your Eid sweets with me? 🍩🍫</b></p>

<button id="yesBtn" onclick="showMsg()">Yes ❤️</button> <button id="noBtn" onmouseover="moveBtn()">No 😜</button>

<p id="msg"></p>

<script>
function showMsg(){
document.getElementById("msg").innerHTML =
"Yay! 😍 I knew it! Advance Eid Mubarak my lovely sister. May your Eid be full of happiness, gifts and lots of sweets! 💖🌙";
}

function moveBtn(){
var btn=document.getElementById("noBtn");
btn.style.left=Math.random()*200+"px";
btn.style.top=Math.random()*200+"px";
}
</script>

</body>
</html>
