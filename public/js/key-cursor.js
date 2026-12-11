(function () {
    "use strict";
  
    var key = document.getElementById("keyCursor");
    if (!key) { return; }
  
    // Dokunmatik cihazlarda çalıştırma
    if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
      key.remove();
      return;
    }
  
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  
    var OFFSET_X = 16;   // anahtarın imlece uzaklığı
    var OFFSET_Y = 16;
    var EASE = reduceMotion ? 1 : 0.18;   // küçüldükçe daha yavaş takip eder
  
    var targetX = 0, targetY = 0;
    var currentX = 0, currentY = 0;
    var running = false;
    var visible = false;
  
    function render() {
      currentX += (targetX - currentX) * EASE;
      currentY += (targetY - currentY) * EASE;
      key.style.transform = "translate3d(" + currentX + "px," + currentY + "px,0)";
  
      if (Math.abs(targetX - currentX) > 0.1 || Math.abs(targetY - currentY) > 0.1) {
        requestAnimationFrame(render);
      } else {
        running = false;
      }
    }
  
    document.addEventListener("mousemove", function (e) {
      targetX = e.clientX + OFFSET_X;
      targetY = e.clientY + OFFSET_Y;
  
      if (!visible) {
        currentX = targetX;
        currentY = targetY;
        visible = true;
        key.classList.add("is-visible");
      }
  
      if (!running) {
        running = true;
        requestAnimationFrame(render);
      }
    });
  
    document.documentElement.addEventListener("mouseleave", function () {
      visible = false;
      key.classList.remove("is-visible");
    });
  })();