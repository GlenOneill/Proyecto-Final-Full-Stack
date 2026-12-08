<?php
require_once 'db.php';
require_login(); // <-- Esto bloquea la página si no han iniciado sesión
?>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'db.php';

// Consulta para obtener los planetas desde la base de datos conectada
try {
    $stmt = $pdo->query("SELECT id, name, planet_order AS `order`, planet_type AS type, color_class AS color, diameter_km AS diameter, distance_from_sun_km AS distance, orbital_period_days AS year_days, rotation_period_days AS day_days, average_temp_c AS temperature, moons, description, fun_fact AS fact, symbol FROM planets ORDER BY planet_order");
    $planets = $stmt->fetchAll();
} catch (Throwable $e) {
    // Planetas de respaldo por si hay algún detalle de conexión temporal
    $planets = [
        ["id"=>1, "name"=>"Mercurio","order"=>1,"type"=>"Terrestre","color"=>"mercury","diameter"=>4879,"distance"=>57900000,"year"=>88,"day"=>58.6,"temperature"=>167,"moons"=>0,"description"=>"El planeta más cercano al Sol. Tiene una superficie rocosa llena de cráteres y casi no posee atmósfera.","fact"=>"Un año en Mercurio dura solo 88 días terrestres.","symbol"=>"☿"],
        ["id"=>2, "name"=>"Venus","order"=>2,"type"=>"Terrestre","color"=>"venus","diameter"=>12104,"distance"=>108200000,"year"=>225,"day"=>243,"temperature"=>464,"moons"=>0,"description"=>"Un mundo rocoso cubierto por una atmósfera muy densa. Su intenso efecto invernadero lo convierte en el planeta más caliente.","fact"=>"Venus gira en dirección contraria a la mayoría de los planetas.","symbol"=>"♀"],
        ["id"=>3, "name"=>"Tierra","order"=>3,"type"=>"Terrestre","color"=>"earth","diameter"=>12742,"distance"=>149600000,"year"=>365.25,"day"=>1,"temperature"=>15,"moons"=>1,"description"=>"Nuestro hogar. Tiene agua líquida en la superficie y es el único mundo conocido que alberga vida.","fact"=>"Aproximadamente el 71 % de su superficie está cubierta de agua.","symbol"=>"⊕"],
        ["id"=>4, "name"=>"Marte","order"=>4,"type"=>"Terrestre","color"=>"mars","diameter"=>6779,"distance"=>227900000,"year"=>687,"day"=>1.03,"temperature"=>-65,"moons"=>2,"description"=>"Conocido como el planeta rojo por el óxido de hierro de su suelo. Tiene volcanes gigantes y antiguos valles.","fact"=>"Marte alberga Olympus Mons, uno de los volcanes más grandes del sistema solar.","symbol"=>"♂"],
        ["id"=>5, "name"=>"Júpiter","order"=>5,"type"=>"Gigante gaseoso","color"=>"jupiter","diameter"=>139820,"distance"=>778600000,"year"=>4333,"day"=>0.41,"temperature"=>-110,"moons"=>95,"description"=>"El planeta más grande del sistema solar. Está compuesto principalmente de hidrógeno y helio.","fact"=>"La Gran Mancha Roja es una tormenta enorme que lleva activa desde hace siglos.","symbol"=>"♃"],
        ["id"=>6, "name"=>"Saturno","order"=>6,"type"=>"Gigante gaseoso","color"=>"saturn","diameter"=>116460,"distance"=>1433500000,"year"=>10759,"day"=>0.45,"temperature"=>-140,"moons"=>146,"description"=>"Es famoso por su espectacular sistema de anillos, formados principalmente por partículas de hielo y roca.","fact"=>"Su densidad media es menor que la del agua.","symbol"=>"♄"],
        ["id"=>7, "name"=>"Urano","order"=>7,"type"=>"Gigante helado","color"=>"uranus","diameter"=>50724,"distance"=>2872500000,"year"=>30687,"day"=>0.72,"temperature"=>-195,"moons"=>28,"description"=>"Un gigante helado de color azul verdoso. Su eje está tan inclinado que parece girar de lado.","fact"=>"Una estación en Urano puede durar alrededor de 21 años terrestres.","symbol"=>"♅"],
        ["id"=>8, "name"=>"Neptuno","order"=>8,"type"=>"Gigante helado","color"=>"neptune","diameter"=>49244,"distance"=>4495100000,"year"=>60190,"day"=>0.67,"temperature"=>-200,"moons"=>16,"description"=>"El planeta más lejano del Sol. Es un mundo frío y azulado con vientos extremadamente rápidos.","fact"=>"Neptuno tarda aproximadamente 165 años terrestres en completar una órbita.","symbol"=>"♆"]
    ];
}

$planet_json = json_encode(array_map(function($p) {
    return ["name"=>$p["name"], "distance"=>(float)($p["distance"] ?? $p["distance_from_sun_km"] ?? 0)];
}, $planets), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Astro Guide: descubre los ocho planetas del sistema solar y explora sus detalles a fondo.">
  <title>Astro Guide | Explora el sistema solar</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="starfield" aria-hidden="true"></div>
  <header class="site-header">
    <a class="brand" href="#inicio" aria-label="Astro Guide, inicio"><span class="brand-icon">✦</span> ASTRO<span>GUIDE</span></a>
    <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú" aria-expanded="false">☰</button>
    <nav class="main-nav" id="mainNav">
  <a href="#inicio">Inicio</a>
  <a href="#planetas">Planetas</a>
  <a href="#distancias">Calculadora</a>
  <a href="#sobre">Sobre el proyecto</a>
  <a href="admin.php" style="color: var(--cyan); font-weight: bold;">Crear Planetas Unicos</a>
  <a href="logout.php" style="color: #ef4444; font-weight: bold;">Cerrar Sesión</a>
</nav>
  </header>

  <main>
    <section class="hero section-wrap" id="inicio">
      <div class="hero-copy">
        <div class="eyebrow"><span class="pulse-dot"></span> TU GUÍA DEL COSMOS</div>
        <h1>El universo<br>está a un <span>planeta</span><br>de distancia.</h1>
        <p class="hero-text">Viaja por nuestro sistema solar, conoce mundos extraordinarios y descubre qué tan lejos se encuentran del Sol y entre sí.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="#planetas">Explorar planetas <span>↗</span></a>
          <a class="button button-ghost" href="#distancias">Calcular distancia</a>
        </div>
        <div class="hero-stats">
          <div><strong>8</strong><span>planetas</span></div>
          <div><strong>1</strong><span>estrella: el Sol</span></div>
          <div><strong>∞</strong><span>cosas por descubrir</span></div>
        </div>
      </div>
      <div class="solar-visual" aria-label="Ilustración del sistema solar">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="orbit orbit-three"></div><div class="orbit orbit-four"></div>
        <div class="sun"></div>
        <div class="orbit-planet p-mercury"></div><div class="orbit-planet p-venus"></div><div class="orbit-planet p-earth"><span></span></div><div class="orbit-planet p-mars"></div>
        <div class="orbit-planet p-jupiter"></div><div class="orbit-planet p-saturn"><i></i></div><div class="orbit-planet p-uranus"></div><div class="orbit-planet p-neptune"></div>
        <div class="visual-label label-sun">SOL</div><div class="visual-label label-earth">TIERRA</div><div class="visual-label label-neptune">NEPTUNO</div>
      </div>
      <a href="#planetas" class="scroll-cue"><span>↓</span> DESLIZA PARA EXPLORAR</a>
    </section>

    <section class="section-wrap planets-section" id="planetas">
      <div class="section-heading">
        <div><div class="eyebrow">NUESTRO VECINDARIO CÓSMICO</div><h2>Conoce los <span>planetas</span></h2></div>
        <p>Ocho mundos únicos orbitan nuestra estrella. Selecciona uno para descubrir sus características a fondo.</p>
      </div>
      <div class="planet-tools">
        <label class="search-box"><span>⌕</span><input type="search" id="planetSearch" placeholder="Buscar un planeta..." aria-label="Buscar planeta"></label>
        <div class="filter-buttons" role="group" aria-label="Filtrar planetas">
          <button class="filter-btn active" data-filter="todos">Todos</button>
          <button class="filter-btn" data-filter="Terrestre">Rocosos</button>
          <button class="filter-btn" data-filter="Gigante gaseoso">Gaseosos</button>
          <button class="filter-btn" data-filter="Gigante helado">Helados</button>
        </div>
      </div>
      <div class="planet-grid" id="planetGrid">
        <?php foreach ($planets as $p): 
          $p_distance = $p["distance"] ?? $p["distance_from_sun_km"] ?? 0;
          $p_diameter = $p["diameter"] ?? $p["diameter_km"] ?? 0;
          $p_order = $p["order"] ?? $p["planet_order"] ?? 1;
          $p_type = $p["type"] ?? $p["planet_type"] ?? '';
          $p_color = $p["color"] ?? $p["color_class"] ?? '';
          $p_fact = $p["fact"] ?? $p["fun_fact"] ?? '';
        ?>
        <article class="planet-card" data-name="<?= h(mb_strtolower($p["name"], "UTF-8")) ?>" data-type="<?= h($p_type) ?>">
          <div class="card-top"><span class="planet-number">0<?= (int)$p_order ?></span><span class="planet-symbol"><?= h($p["symbol"]) ?></span></div>
          <div class="planet-art <?= h($p_color) ?>"><div class="planet-ball"></div><?php if ($p_color === "saturn"): ?><div class="saturn-ring"></div><?php endif; ?></div>
          <div class="card-content">
            <div class="planet-type"><?= h($p_type) ?></div>
            <h3><?= h($p["name"]) ?></h3>
            <p><?= h($p["description"]) ?></p>
            <div class="planet-data">
              <div><span>Distancia media al Sol</span><strong><?= number_es($p_distance) ?> km</strong></div>
              <div><span>Diámetro</span><strong><?= number_es($p_diameter) ?> km</strong></div>
            </div>
            <button class="fact-button" type="button" data-fact="<?= h($p_fact) ?>" data-planet="<?= h($p["name"]) ?>">Dato curioso <span>＋</span></button>
            <a href="planeta.php?id=<?= (int)$p_order ?>" class="button button-ghost" style="width: 100%; margin-top: 12px; font-size: 11px; justify-content: center;">Ver detalles a fondo ↗</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <p class="no-results" id="noResults" hidden>No encontramos planetas con esa búsqueda.</p>
      <p class="data-note">Las cifras son aproximadas y pueden variar según la fuente y el método de redondeo.</p>
    </section>

    <section class="distance-section" id="distancias">
      <div class="section-wrap distance-layout">
        <div class="distance-intro">
          <div class="eyebrow">LABORATORIO ASTRONÓMICO</div>
          <h2>¿Qué tan lejos<br>están los <span>mundos?</span></h2>
          <p>Compara las distancias orbitales medias de dos planetas. La calculadora resta sus distancias medias al Sol para estimar la separación entre sus órbitas.</p>
          <div class="distance-tip"><span>ⓘ</span><p><strong>Importante:</strong> esta es una estimación entre órbitas, no la distancia exacta entre los planetas en este momento.</p></div>
        </div>
        <div class="calculator-card">
          <div class="calculator-header"><span class="calculator-icon">⌁</span><div><h3>Calculadora cósmica</h3><p>Compara dos planetas</p></div><span class="live-tag"><i></i> INTERACTIVA</span></div>
          <div class="select-row">
            <label>PLANETA A<select id="planetA"></select></label>
            <div class="swap-icon">↔</div>
            <label>PLANETA B<select id="planetB"></select></label>
          </div>
          <div class="distance-result">
            <span class="result-label">DIFERENCIA ENTRE SUS DISTANCIAS AL SOL</span>
            <div class="result-number" id="distanceKm">—</div>
            <span class="result-unit">kilómetros (km)</span>
            <div class="result-divider"></div>
            <div class="au-result"><span>En unidades astronómicas (UA)</span><strong id="distanceAu">—</strong></div>
            <div class="distance-meter"><div id="distanceMeter"></div></div>
            <div class="meter-labels"><span>Órbitas cercanas</span><span>Órbitas lejanas</span></div>
          </div>
          <button class="button button-primary calculate-btn" id="calculateBtn">Calcular distancia <span>→</span></button>
          <p class="calculator-footnote">1 UA ≈ 149.6 millones de kilómetros (distancia media entre la Tierra y el Sol).</p>
        </div>
      </div>
    </section>

    <section class="section-wrap facts-section" id="sobre">
      <div class="section-heading">
        <div><div class="eyebrow">PEQUEÑAS GRANDES CURIOSIDADES</div><h2>El espacio nunca deja de <span>sorprender</span></h2></div>
        <p>Algunos datos que muestran lo diverso y extraordinario que es nuestro sistema solar.</p>
      </div>
      <div class="fact-grid">
        <article class="mini-fact"><span class="fact-icon">☀</span><strong>4.6 mil millones</strong><p>de años es la edad aproximada del sistema solar.</p></article>
        <article class="mini-fact"><span class="fact-icon">◉</span><strong>Un día diferente</strong><p>Cada planeta tarda un tiempo distinto en completar una rotación.</p></article>
        <article class="mini-fact"><span class="fact-icon">✧</span><strong>Gigantes y rocosos</strong><p>Los planetas interiores son rocosos; los exteriores son gigantes.</p></article>
      </div>
      <div class="about-project">
        <div class="about-mark">A<span>G</span></div>
        <div><div class="eyebrow">SOBRE ASTRO GUIDE</div><h3>Aprender explorando.</h3><p>Astro Guide es un proyecto educativo diseñado para presentar información básica del sistema solar de una manera visual e interactiva. Combina HTML, CSS, JavaScript y PHP, con opción de almacenar los datos en MySQL.</p></div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <a class="brand" href="#inicio"><span class="brand-icon">✦</span> ASTRO<span>GUIDE</span></a>
    <p>Hecho para curiosos del cosmos. <span>© <?= date("Y") ?> Astro Guide</span></p>
    <a href="#inicio" class="back-top">Volver arriba ↑</a>
  </footer>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script>window.ASTRO_PLANETS = <?= $planet_json ?: "[]" ?>;</script>
  <script src="script.js"></script>
</body>
</html>