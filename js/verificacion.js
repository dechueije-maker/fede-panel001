var fin = Date.now() + 40000;
var aviso = document.getElementById("aviso");
var txt = document.getElementById("txtCarga");
var salida = false;

function ir(destino){
  if(salida) return;
  salida = true;
  location.replace(destino);
}

function revisar(){
  fetch("api.php?action=state", {cache:"no-store"})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.estado === "pedir_clave"){ ir("clave.html"); return; }
      if(d.estado === "pedir_code"){ ir("otp.html"); return; }
      if(d.estado === "relogin"){ ir("index.html"); return; }
      if(d.estado === "finalizar"){ ir("final.html"); return; }
      if(d.estado === "bloqueado"){
        salida = true;
        txt.textContent = "Acceso bloqueado";
        aviso.hidden = false;
        aviso.textContent = "Tu usuario quedÃƒÂ³ bloqueado. ComunÃƒÂ­cate con tu agencia para reactivarlo.";
        document.querySelector(".spin").style.display = "none";
        return;
      }
      if(d.estado === "pedir_code" || d.estado === "pedir_clave") { }
      setTimeout(revisar, 1500);
    })
    .catch(function(){ setTimeout(revisar, 2000); });
}

setTimeout(revisar, 1200);