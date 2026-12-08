document.addEventListener("DOMContentLoaded", () => {
  const planets = Array.isArray(window.ASTRO_PLANETS) ? window.ASTRO_PLANETS : [];
  const search = document.getElementById("planetSearch");
  const cards = [...document.querySelectorAll(".planet-card")];
  const filters = [...document.querySelectorAll(".filter-btn")];
  const noResults = document.getElementById("noResults");
  let activeFilter = "todos";

  function filterCards() {
    const query = (search ? search.value : "").trim().toLocaleLowerCase("es");
    let visible = 0;
    cards.forEach(card => {
      const matchesName = card.dataset.name.includes(query);
      const matchesType = activeFilter === "todos" || card.dataset.type === activeFilter;
      const show = matchesName && matchesType;
      card.hidden = !show;
      if (show) visible++;
    });
    if (noResults) {
      noResults.hidden = visible !== 0;
    }
  }

  if (search) {
    search.addEventListener("input", filterCards);
  }

  filters.forEach(button => button.addEventListener("click", () => {
    filters.forEach(item => item.classList.toggle("active", item === button));
    activeFilter = button.dataset.filter;
    filterCards();
  }));

  const toast = document.getElementById("toast");
  let toastTimer;
  function showToast(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove("show"), 4200);
  }

  document.querySelectorAll(".fact-button").forEach(button => {
    button.addEventListener("click", () => showToast("✨ " + button.dataset.planet + ": " + button.dataset.fact));
  });

  const selectA = document.getElementById("planetA");
  const selectB = document.getElementById("planetB");
  const kmOutput = document.getElementById("distanceKm");
  const auOutput = document.getElementById("distanceAu");
  const meter = document.getElementById("distanceMeter");
  const AU_KM = 149600000;
  const fmt = new Intl.NumberFormat("es-ES", { maximumFractionDigits: 0 });
  const fmtAU = new Intl.NumberFormat("es-ES", { minimumFractionDigits: 3, maximumFractionDigits: 3 });

  if (selectA && selectB && planets.length > 0) {
    planets.forEach((planet, index) => {
      selectA.add(new Option(planet.name, index));
      selectB.add(new Option(planet.name, index));
    });
    if (selectA.options.length > 2) selectA.value = "2"; // Tierra por defecto
    if (selectB.options.length > 3) selectB.value = "3"; // Marte por defecto
  }

  function calculateDistance() {
    if (!selectA || !selectB || !kmOutput || !auOutput || !meter || planets.length < 2) return;
    const a = planets[Number(selectA.value)];
    const b = planets[Number(selectB.value)];
    if (!a || !b) return;
    const distance = Math.abs(Number(a.distance) - Number(b.distance));
    kmOutput.textContent = fmt.format(distance);
    auOutput.textContent = fmtAU.format(distance / AU_KM) + " UA";
    meter.style.width = Math.min(100, (distance / 4500000000) * 100) + "%";
  }

  const calculateBtn = document.getElementById("calculateBtn");
  if (calculateBtn) calculateBtn.addEventListener("click", calculateDistance);
  if (selectA) selectA.addEventListener("change", calculateDistance);
  if (selectB) selectB.addEventListener("change", calculateDistance);
  calculateDistance();

  const menuToggle = document.getElementById("menuToggle");
  const mainNav = document.getElementById("mainNav");
  if (menuToggle && mainNav) {
    menuToggle.addEventListener("click", () => {
      const isOpen = mainNav.classList.toggle("open");
      menuToggle.setAttribute("aria-expanded", String(isOpen));
      menuToggle.setAttribute("aria-label", isOpen ? "Cerrar menú" : "Abrir menú");
    });
    mainNav.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
      mainNav.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
    }));
  }
});