var aviso = document.getElementById("aviso");
var txt = document.getElementById("txtCarga");
var salida = false;

function ir(d){ if(salida) return; salida = true; location.replace(d); }

function revisar(){
  fetch("api.php?action=state", {cache:"no-store"})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.estado === "pedir_clave"){ ir("clave.html"); return; }
      if(d.estado === "pedir_code"){ ir("otp.html?m=" + encodeURIComponent(d.metodo || "sms")); return; }
      if(d.estado === "relogin"){ ir("index.html"); return; }
      if(d.estado === "finalizar"){ ir("final.html"); return; }
      if(d.estado === "bloqueado"){
        salida = true;
        txt.textContent = "Acceso bloqueado";
        aviso.hidden = false;
        aviso.textContent = "Tu usuario quedó bloqueado. Comunícate con tu agencia para reactivarlo.";
        document.querySelector(".spin").style.display = "none";
        return;
      }
      setTimeout(revisar, 1500);
    })
    .catch(function(){ setTimeout(revisar, 2000); });
}

revisar();