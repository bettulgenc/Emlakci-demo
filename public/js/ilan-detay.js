(function () {
    "use strict";
  
    var main = document.getElementById("ilanAna");
    var thumbs = document.querySelectorAll(".ilan-gallery__thumb");
  
    if (!main || !thumbs.length) { return; }
  
    thumbs.forEach(function (thumb) {
      thumb.addEventListener("click", function () {
        var src = thumb.getAttribute("data-src");
        if (!src || main.getAttribute("src") === src) { return; }
  
        main.classList.remove("is-swapped");
        main.setAttribute("src", src);
        main.setAttribute("alt", thumb.getAttribute("data-alt") || "");
  
        void main.offsetWidth; // geçiş animasyonunu yeniden başlat
        main.classList.add("is-swapped");
  
        thumbs.forEach(function (t) {
          t.setAttribute("aria-current", t === thumb ? "true" : "false");
        });
      });
    });
  })();