<?php
require_once 'db.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$stmt = $pdo->prepare("SELECT * FROM planets WHERE id = ?");
$stmt->execute([$id]);
$planet = $stmt->fetch();

if (!$planet) {
    header("Location: index.php");
    exit();
}

$slug = $planet['color_class'];

// Información extendida con más detalles científicos y curiosos para cada planeta
$extra_facts = [
    1 => [
        "subtitle" => "El fenómeno del día más largo que el año",
        "text1" => "Un año en Mercurio (su traslación alrededor del Sol) dura apenas 88 días terrestres, pero su rotación sobre su propio eje es tan sumamente lenta que un día solar completo (de amanecer a amanecer) dura 176 días terrestres. ¡Esto significa que su día dura el doble que su año!",
        "text2" => "Además, al carecer de una atmósfera sustancial que retenga el calor, experimenta las fluctuaciones térmicas más violentas de todo el sistema solar: las temperaturas en su cara diurna superan los 430 °C, mientras que en el lado nocturno se desploman hasta los -180 °C."
    ],
    2 => [
        "subtitle" => "El infierno volcánico y el giro al revés",
        "text1" => "Venus es el cuerpo celeste más caliente del sistema solar, alcanzando unos sofocantes 464 °C de manera constante, superando incluso a Mercurio a pesar de estar más lejos del Sol. Esto ocurre debido a un efecto invernadero desbocado provocado por su densa atmósfera de dióxido de carbono y nubes corrosivas de ácido sulfúrico.",
        "text2" => "Como curiosidad extrema, Venus rota en sentido retrógrado (en dirección contraria a la Tierra y a la gran mayoría de los planetas). Si estuvieras allí, verías salir el Sol por el oeste y ponerse por el este, mientras que un solo día venusiano dura más que todo su año."
    ],
    3 => [
        "subtitle" => "El oasis dinámico y protegido del cosmos",
        "text1" => "La Tierra es el único lugar conocido en el universo que alberga vida compleja, protegido de la radiación cósmica letal gracias a un potente campo magnético generado por corrientes de hierro fundido en su núcleo externo.",
        "text2" => "Aunque lo llamamos 'Planeta Tierra', el 71% de su superficie está cubierta por océanos de agua líquida. Es además el planeta rocoso más denso de todo el sistema solar y el único con una tectónica de placas activa que recicla constantemente los minerales de su corteza."
    ],
    4 => [
        "subtitle" => "Gigantescos volcanes y tormentas de polvo global",
        "text1" => "Marte alberga el volcán más imponente conocido en el sistema solar: el Olympus Mons. Este gigante mide unos asombrosos 22 kilómetros de altura, lo que equivale a casi tres veces la altura del Monte Everest, y su base cubre un territorio del tamaño de todo el estado de Arizona.",
        "text2" => "El característico tono rojo de su superficie proviene del óxido de hierro (comúnmente conocido como herrumbre) que impregna su suelo en forma de polvo fino. Periódicamente, Marte sufre tormentas de polvo globales que pueden oscurecer todo el planeta durante semanas enteras."
    ],
    5 => [
        "subtitle" => "El rey protector y la tormenta centenaria",
        "text1" => "Júpiter es tan inmenso que su masa es dos veces y media la de todos los demás planetas del sistema solar juntos. A pesar de ser un gigante gaseoso sin una superficie sólida definida, posee un potente campo magnético que crea auroras boreales colosales en sus polos.",
        "text2" => "Su rasgo más icónico es la Gran Mancha Roja, una gigantesca tormenta anticiclónica con vientos huracanados que lleva activa y furiosa desde hace al menos 350 años, siendo lo suficientemente grande como para tragar a la Tierra entera en su interior."
    ],
    6 => [
        "subtitle" => "La densidad imposible y un sistema de anillos único",
        "text1" => "Saturno es famoso mundialmente por su deslumbrante sistema de anillos, formados por billones de partículas de hielo de agua pura, rocas y polvo cósmico que van desde el tamaño de un grano de arena hasta el de una montaña.",
        "text2" => "Una de sus propiedades físicas más sorprendentes es su bajísima densidad: si pudieras encontrar una bañera o un océano cósmico lo suficientemente grande como para contenerlo, Saturno entero flotaría en el agua como si fuera una pelota de goma gigante."
    ],
    7 => [
        "subtitle" => "El gigante helado que gira acostado",
        "text1" => "Urano tiene una inclinación axial extrema de unos 98 grados, lo que significa que prácticamente gira 'rodando' de lado sobre su plano orbital alrededor del Sol. Como consecuencia de esto, cada polo experimenta 42 años de luz solar continua seguidos de 42 años de oscuridad total.",
        "text2" => "Compuesto por un interior rico en agua, amoníaco y metano fundido sobre un pequeño núcleo rocoso, su atmósfera superior contiene gas metano que absorbe la luz roja y le otorga ese característico y gélido tono azul verdoso pálido."
    ],
    8 => [
        "subtitle" => "Vientos supersónicos y diamantes en el interior",
        "text1" => "A pesar de ser el planeta más alejado del Sol en promedio, Neptuno posee los vientos atmosféricos más violentos y rápidos de todo el sistema solar, alcanzando velocidades supersónicas de más de 2,000 kilómetros por hora que arrastran nubes congeladas de metano.",
        "text2" => "Las condiciones extremas de presión en las profundidades de su manto podrían provocar un fenómeno fascinante: tormentas donde llueven auténticos diamantes sólidos que se precipitan hacia su núcleo."
    ]
];

// Asignar el dato correspondiente o usar el genérico de respaldo
$current_fact = $extra_facts[$id] ?? [
    "subtitle" => "Dato Curioso Científico",
    "text1" => $planet['fun_fact'],
    "text2" => "Este cuerpo celeste continúa siendo objeto de estudio e fascinación para los astrónomos modernos."
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($planet['name']) ?> | Detalle del Planeta</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            padding-bottom: 40px;
        }

        .main-header {
            height: 78px;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--line);
            background: rgba(8, 11, 24, .78);
            backdrop-filter: blur(16px);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 5px;
            font: 700 17px 'Space Grotesk', sans-serif;
            letter-spacing: 1.1px;
            text-decoration: none;
            color: var(--text);
        }

        .logo span:last-child {
            color: var(--purple);
        }

        .logo span:first-child {
            color: var(--cyan);
            font-size: 25px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .planet-detail-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .planet-hero {
            display: flex;
            gap: 40px;
            align-items: center;
            background: linear-gradient(145deg, rgba(22, 29, 52, .96), rgba(13, 18, 35, .96));
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .planet-info-header {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .planet-badge {
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--cyan);
            font-weight: 700;
            text-transform: uppercase;
        }

        .planet-info-header h1 {
            font: 600 clamp(32px, 4vw, 48px)/1.09 'Space Grotesk', sans-serif;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 0;
        }

        .planet-symbol {
            font-size: 28px;
            color: var(--muted);
        }

        .planet-short-desc {
            color: var(--muted);
            line-height: 1.8;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 22px 26px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .stat-label {
            font-size: 9px;
            letter-spacing: 1.2px;
            color: var(--muted);
            font-weight: 700;
        }

        .stat-value {
            font: 600 18px 'Space Grotesk', sans-serif;
            color: var(--text);
        }

        .info-box {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .info-box h3 {
            font: 600 18px 'Space Grotesk', sans-serif;
            color: var(--purple);
            margin-bottom: 14px;
        }

        .info-box p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .info-box p:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .planet-hero {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }
            .planet-info-header h1 {
                justify-content: center;
            }
            .main-header {
                padding: 0 20px;
                flex-direction: column;
                height: auto;
                gap: 12px;
                padding-top: 15px;
                padding-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="starfield" aria-hidden="true"></div>
    
    <header class="main-header">
        <a href="index.php" class="logo">
            <span>✦</span> ASTRO<span>GUIDE</span>
        </a>
        <div class="nav-links">
            <a href="index.php" class="button button-ghost" style="padding: 8px 14px; font-size: 11px; text-decoration: none;">
                Ir a la página principal ↗
            </a>
            <a href="logout.php" class="button" style="padding: 8px 14px; font-size: 11px; text-decoration: none; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #ef4444;">
                Cerrar Sesión
            </a>
        </div>
    </header>

    <main class="planet-detail-container">
        <!-- Cabecera principal con el planeta renderizado -->
        <div class="planet-hero">
            <div class="planet-detail-art <?= h($slug) ?>">
                <div class="planet-ball"></div>
                <?php if ($slug === "saturn"): ?>
                    <div class="saturn-ring"></div>
                <?php endif; ?>
            </div>
            <div class="planet-info-header">
                <span class="planet-badge">Planeta 0<?= (int)$planet['planet_order'] ?> • Detalle Científico</span>
                <h1><?= h($planet['name']) ?> <span class="planet-symbol"><?= h($planet['symbol']) ?></span></h1>
                <p class="planet-short-desc"><?= h($planet['description']) ?></p>
            </div>
        </div>

        <!-- Ficha técnica con estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">DISTANCIA MEDIA AL SOL</span>
                <span class="stat-value"><?= number_es($planet['distance_from_sun_km']) ?> km</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">DIÁMETRO ECUATORIAL</span>
                <span class="stat-value"><?= number_es($planet['diameter_km']) ?> km</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">PERIODO ORBITAL (AÑO)</span>
                <span class="stat-value"><?= number_es($planet['orbital_period_days']) ?> días</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">PERIODO DE ROTACIÓN (DÍA)</span>
                <span class="stat-value"><?= h($planet['rotation_period_days']) ?> días</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">TEMPERATURA MEDIA</span>
                <span class="stat-value"><?= h($planet['average_temp_c']) ?> °C</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">LUNAS / SATÉLITES</span>
                <span class="stat-value"><?= (int)$planet['moons'] ?></span>
            </div>
        </div>

        <!-- Bloque expandido con más información en datos curiosos -->
        <div class="planet-extended-info">
            <div class="info-box">
                <h3><?= h($current_fact["subtitle"]) ?></h3>
                <p><?= h($current_fact["text1"]) ?></p>
                <p><?= h($current_fact["text2"]) ?></p>
            </div>
        </div>
    </main>
</body>
</html>