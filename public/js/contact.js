(function () {
    "use strict";
  
    var form = document.querySelector(".form");
    if (!form) { return; }
  
    var btn = form.querySelector('button[type="submit"]');
    if (!btn) { return; }
  
    var label = btn.textContent;
  
    // Tarayıcı doğrulaması geçerse submit olayı gelir; butonu kilitle
    form.addEventListener("submit", function () {
      btn.disabled = true;
      btn.textContent = "Gönderiliyor…";
    });
  
    // Geri tuşuyla sayfaya dönülürse butonu eski haline getir
    window.addEventListener("pageshow", function () {
      btn.disabled = false;
      btn.textContent = label;
    });
  })();