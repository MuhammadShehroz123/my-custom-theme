(function () {
  "use strict";

  function initMenuToggle() {
    var toggle = document.getElementById("menuToggle");
    var menu = document.getElementById("menu");

    if (!toggle || !menu) {
      return;
    }

    toggle.addEventListener("click", function (e) {
      e.preventDefault();
      toggle.classList.toggle("active");
      menu.classList.toggle("active");
    });
  }

  function initServiceTabs() {
    var tabNav = document.querySelector(".services-section .custom-tabs");
    if (!tabNav) {
      return;
    }

    var section = tabNav.closest(".services-section");
    var content = section ? section.querySelector(".tab-content") : null;
    if (!content) {
      return;
    }

    tabNav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function (e) {
        e.preventDefault();

        var target = link.getAttribute("href");
        var pane = target ? content.querySelector(target) : null;
        if (!pane) {
          return;
        }

        tabNav.querySelectorAll("li").forEach(function (li) {
          li.classList.remove("active");
        });
        if (link.parentElement) {
          link.parentElement.classList.add("active");
        }

        content.querySelectorAll(".tab-pane").forEach(function (p) {
          p.classList.remove("active", "in");
        });
        pane.classList.add("active", "in");
      });
    });
  }

  function initWow() {
    if (typeof WOW !== "undefined") {
      new WOW().init();
    }
  }

  function init() {
    initMenuToggle();
    initServiceTabs();
    initWow();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
