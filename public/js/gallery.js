(function () {
    "use strict";
  
    var gallery = document.getElementById("gallery");
    if (!gallery) { return; }
  
    var lockBtn = document.getElementById("lockBtn");
    var key = document.getElementById("keyCursor");
    var photos = Array.prototype.slice.call(gallery.querySelectorAll(".photo"));
    var order = photos.slice();
  
    var UNLOCK_DISTANCE = 40;   // anahtar ucu kilide bu kadar yaklaşınca açılır (px)
    var inView = false;
    var running = false;
  
    function isLocked() {
      return gallery.classList.contains("is-locked");
    }
  
    /* ---- Fotoğraf sırası ---- */
    function renderOrder() {
      order.forEach(function (photo, index) {
        var img = photo.querySelector("img");
        var alt = img ? img.alt : "Fotoğraf";
  
        photo.setAttribute("data-pos", String(index));
        photo.tabIndex = index === 0 ? 0 : -1;
        photo.setAttribute("aria-label", index === 0 ? alt + " (sonraki fotoğrafı göster)" : alt);
      });
    }
  
    // Öndeki fotoğraf arkaya geçer, sıradaki öne gelir
    function showNext() {
      if (isLocked()) { return; }
  
      var current = order[0];
      var hadFocus = document.activeElement === current;
  
      order.push(order.shift());
      renderOrder();
  
      if (hadFocus) { order[0].focus(); }
    }
  
    photos.forEach(function (photo) {
      photo.addEventListener("click", function () {
        if (photo === order[0]) { showNext(); }
      });
    });
  
    renderOrder();
  
    /* ---- Çizginin sayfanın soluna uzanması için ---- */
    function updateLineOffset() {
      var left = gallery.getBoundingClientRect().left;
      gallery.style.setProperty("--line-left", Math.max(left, 0) + "px");
    }
  
    updateLineOffset();
    window.addEventListener("resize", updateLineOffset);
  
    /* ---- Kilit ---- */
    function unlock() {
      if (!isLocked()) { return; }
  
      var hadFocus = document.activeElement === lockBtn;
  
      gallery.classList.remove("is-locked");
      gallery.classList.add("is-unlocked");
  
      lockBtn.disabled = true;
      lockBtn.setAttribute("aria-hidden", "true");
  
      photos.forEach(function (photo) { photo.disabled = false; });
  
      if (hadFocus) { order[0].focus(); }
    }
  
    // Dokunmatik ekran ve klavye için: kilide tıklama/Enter
    lockBtn.addEventListener("click", unlock);
  
    /* ---- Anahtar ucu kilide değiyor mu? ---- */
    function keyTouchesLock() {
      if (!key || !key.classList.contains("is-visible")) { return false; }
  
      var k = key.getBoundingClientRect();
      var l = lockBtn.getBoundingClientRect();
  
      var tipX = k.left + k.width * 0.85;
      var tipY = k.top + k.height * 0.85;
  
      var dx = tipX - (l.left + l.width / 2);
      var dy = tipY - (l.top + l.height / 2);
  
      return Math.sqrt(dx * dx + dy * dy) < UNLOCK_DISTANCE;
    }
  
    function tick() {
      if (!inView || !isLocked()) {
        running = false;
        return;
      }
      if (keyTouchesLock()) {
        unlock();
        running = false;
        return;
      }
      requestAnimationFrame(tick);
    }
  
    function startLoop() {
      if (running || !isLocked()) { return; }
      running = true;
      requestAnimationFrame(tick);
    }
  
    /* ---- Sayfa buraya gelince: çizgiyi başlat, kilit kontrolünü çalıştır ---- */
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          inView = entry.isIntersecting;
          if (inView) {
            updateLineOffset();
            gallery.classList.add("is-visible");
            startLoop();
          }
        });
      }, { threshold: 0.25 }).observe(gallery);
    } else {
      updateLineOffset();
      gallery.classList.add("is-visible");
      inView = true;
      startLoop();
    }
  })();