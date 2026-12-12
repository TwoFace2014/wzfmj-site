(function () {
  const menuToggle = document.querySelector(".menu-toggle");
  const navigation = document.querySelector(".main-nav");

  if (!menuToggle || !navigation) return;

  const isChinese = (document.documentElement.lang || "").toLowerCase().startsWith("zh");
  const openLabel = isChinese ? "打开导航" : "Open navigation";
  const closeLabel = isChinese ? "关闭导航" : "Close navigation";

  function setOpen(open) {
    menuToggle.setAttribute("aria-expanded", String(open));
    menuToggle.setAttribute("aria-label", open ? closeLabel : openLabel);
    navigation.classList.toggle("is-open", open);
  }

  menuToggle.addEventListener("click", function () {
    setOpen(menuToggle.getAttribute("aria-expanded") !== "true");
  });

  navigation.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      setOpen(false);
    });
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 860) setOpen(false);
  });
})();
