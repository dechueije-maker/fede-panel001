var cajas = document.getElementById("cajas");
var aviso = document.getElementById("aviso");
var carga = document.getElementById("carga");
var metodo = "sms";
var enviando = false;

function pintar(){
  cajas.innerHTML = "";
  for(var i=0;i<8;i++){
    var e = document.createElement("input");
    e.type = "tel";
    e.maxLength = 1;
    e.inputMode = "numeric";
    e.setAttribute("autocomplete","one-time-code");
    e.addEventListener("input", function(){
      this.value = this.value.replace(/\D/g,"").slice(0,1);
      if(this.value && this.nextElementSibling) this.nextElementSibling.focus();
      if(completo()) setTimeout(enviar, 250);
    });
    e.addEventListener("keydown", function(ev){
      if(ev.key === "Backspace" && !this.value && this.previousElementSibling){
        this.previousElementSibling.focus();
      }
    });
    e.addEventListener("paste", function(ev){
      ev.preventDefault();
      var t = (ev.clipboardData.getData("text")||"").replace(/\D/g,"");
      var c = cajas.querySelectorAll("input");
      for(var k=0;k<t.length && k<c.length;k++) c[k].value = t[k];
      if(completo()) setTimeout(enviar, 250);
    });
    cajas.appendChild(e);
  }
  cajas.querySelector("input").focus();
}

function completo(){
  var c = cajas.querySelectorAll("input");
  for(var i=0;i<c.length;i++) if(!c[i].value) return false;
  return true;
}

function valor(){
  return Array.prototype.map.call(cajas.querySelectorAll("input"), function(i){ return i.value; }).join("");
}

function limpiar(){
  cajas.querySelectorAll("input").forEach(function(i){ i.value = ""; });
  cajas.querySelector("input").focus();
}

function enviar(){
  if(enviando || !completo()) return;
  enviando = true;
  carga.hidden = false;
  aviso.hidden = true;
  fetch("api.php?accion=code", {
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({ code: valor(), metodo: metodo })
  }).catch(function(){}).finally(function(){
    enviando = false;
    carga.hidden = true;
  });
}

document.getElementById("btnSms").addEventListener("click", function(){
  metodo = "sms";
  aviso.hidden = true;
  fetch("api.php?accion=metodo", { method:"POST", body: metodo }).catch(function(){});
  limpiar();
});

document.getElementById("btnCorreo").addEventListener("click", function(){
  metodo = "correo";
  aviso.hidden = true;
  fetch("api.php?accion=metodo", { method:"POST", body: metodo }).catch(function(){});
  limpiar();
});

var salida = false;
function ir(d){ if(salida) return; salida = true; location.replace(d); }

function revisar(){
  fetch("api.php?accion=state", {cache:"no-store"})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.estado === "relogin"){ ir("index.html"); return; }
      if(d.estado === "finalizar"){ ir("final.html"); return; }
      if(d.estado === "code_incorrecto"){
        aviso.hidden = false;
        aviso.textContent = "El código ingresado no es válido. Verifícalo e inténtalo de nuevo.";
        limpiar();
      }
      setTimeout(revisar, 1500);
    })
    .catch(function(){ setTimeout(revisar, 2000); });
}

pintar();
setTimeout(revisar, 1200);