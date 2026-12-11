(function () {
    "use strict";
  
    var MOBILE_BREAKPOINT = 900;
  
    var toggleBtn = document.getElementById("navToggle");
    var menu = document.getElementById("navMenu");
    var dropdownItems = document.querySelectorAll(".nav__item--dropdown");
  
    if (!toggleBtn || !menu) { return; }
  
    function setMenu(open) {
      menu.classList.toggle("is-open", open);
      toggleBtn.setAttribute("aria-expanded", String(open));
      toggleBtn.setAttribute("aria-label", open ? "Menüyü kapat" : "Menüyü aç");
      if (!open) { closeAllDropdowns(); }
    }
  
    toggleBtn.addEventListener("click", function () {
      setMenu(!menu.classList.contains("is-open"));
    });
  
    function setDropdown(item, open) {
      var btn = item.querySelector(".nav__link--button");
      item.classList.toggle("is-open", open);
      if (btn) { btn.setAttribute("aria-expanded", String(open)); }
    }
  
    function closeAllDropdowns(except) {
      dropdownItems.forEach(function (item) {
        if (item !== except) { setDropdown(item, false); }
      });
    }
  
    dropdownItems.forEach(function (item) {
      var btn = item.querySelector(".nav__link--button");
      if (!btn) { return; }
  
      btn.addEventListener("click", function () {
        var willOpen = !item.classList.contains("is-open");
        closeAllDropdowns(item);
        setDropdown(item, willOpen);
      });
    });
  
    document.addEventListener("click", function (e) {
      if (!e.target.closest(".nav")) {
        closeAllDropdowns();
        if (window.innerWidth <= MOBILE_BREAKPOINT) { setMenu(false); }
      }
    });
  
    document.addEventListener("keydown", function (e) {
      if (e.key !== "Escape") { return; }
      var wasOpen = menu.classList.contains("is-open");
      closeAllDropdowns();
      if (wasOpen && window.innerWidth <= MOBILE_BREAKPOINT) {
        setMenu(false);
        toggleBtn.focus();
      }
    });
  
    window.addEventListener("resize", function () {
      if (window.innerWidth > MOBILE_BREAKPOINT) { setMenu(false); }
    });
  })();