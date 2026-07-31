<?php

namespace App\Data;

class BlogContent
{
    public static function brands(): array
    {
        return [
            'milwaukee' => [
                'slug' => 'milwaukee',
                'name' => 'Milwaukee',
                'tagline' => 'Nothing but HEAVY DUTY',
                'color' => '#C8102E',
                'accent' => 'red',
                'summary' => 'La referencia profesional en plataformas M12 y M18. Ideal para electricistas que exigen potencia, autonomía y herramientas especializadas de obra.',
                'strengths' => [
                    'Ecosistema M18 Fuel de alto rendimiento',
                    'Herramientas específicas para electricistas (cable cutters, knockouts, fish sticks)',
                    'Baterías con gran autonomía y One-Key',
                    'Construcción muy robusta para uso diario en obra',
                ],
                'best_for' => 'Profesionales a tiempo completo y trabajos pesados',
                'price_level' => 'Premium',
                'score' => 9.6,
            ],
            'dewalt' => [
                'slug' => 'dewalt',
                'name' => 'DeWalt',
                'tagline' => 'Guaranteed Tough',
                'color' => '#FEBD17',
                'accent' => 'amber',
                'summary' => 'Clásico del oficio. La plataforma 20V MAX y FLEXVOLT ofrece fiabilidad, gran red de servicio y un catálogo enorme para electricistas e instaladores.',
                'strengths' => [
                    'Amplísima gama 20V MAX y FLEXVOLT',
                    'Excelente relación potencia/durabilidad',
                    'Fácil de encontrar recambios y baterías',
                    'Muy popular en cuadrillas y empresas',
                ],
                'best_for' => 'Electricistas que quieren fiabilidad y disponibilidad',
                'price_level' => 'Premium / Media-alta',
                'score' => 9.3,
            ],
            'makita' => [
                'slug' => 'makita',
                'name' => 'Makita',
                'tagline' => 'Power · Precision · Innovation',
                'color' => '#1B8A4A',
                'accent' => 'emerald',
                'summary' => 'Ingeniería japonesa con la plataforma LXT 18V. Destaca por ergonomía, baja vibración y acabados precisos en trabajos de instalación eléctrica.',
                'strengths' => [
                    'Ergonomía y equilibrio excepcionales',
                    'Baja vibración y ruido en uso prolongado',
                    'Gran catálogo LXT intercambiable',
                    'Muy buena calidad de motor y engranajes',
                ],
                'best_for' => 'Quienes priorizan confort y precisión todo el día',
                'price_level' => 'Premium',
                'score' => 9.2,
            ],
            'ryobi' => [
                'slug' => 'ryobi',
                'name' => 'Ryobi',
                'tagline' => 'One+ for every project',
                'color' => '#86C440',
                'accent' => 'lime',
                'summary' => 'La mejor puerta de entrada al ecosistema inalámbrico. One+ ofrece cientos de herramientas con batería compartida a un precio muy competitivo.',
                'strengths' => [
                    'Precio accesible y kits completos',
                    'Batería One+ compatible con cientos de herramientas',
                    'Ideal para DIY, auxiliares y electricistas que empiezan',
                    'Buena presencia en grandes superficies',
                ],
                'best_for' => 'Presupuesto ajustado y uso semiprofesional',
                'price_level' => 'Económica / Media',
                'score' => 8.1,
            ],
        ];
    }

    public static function brand(string $slug): ?array
    {
        return self::brands()[$slug] ?? null;
    }

    public static function posts(): array
    {
        return [
            [
                'slug' => 'comparativa-milwaukee-dewalt-makita-ryobi',
                'title' => 'Comparativa 2026: Milwaukee vs DeWalt vs Makita vs Ryobi',
                'excerpt' => '¿Qué marca conviene a un electricista profesional? Analizamos potencia, ecosistema de baterías, precio y herramientas específicas de cada plataforma.',
                'brand' => null,
                'category' => 'Comparativas',
                'read_time' => 12,
                'date' => '2026-03-10',
                'featured' => true,
                'image' => 'compare',
                'content' => <<<'HTML'
<p>Si eres electricista, la marca de tus herramientas no es solo una preferencia estética: define la autonomía en obra, la velocidad de instalación y el coste a largo plazo de tu maletín.</p>
<p>En esta guía comparamos las cuatro plataformas más usadas: <strong>Milwaukee</strong>, <strong>DeWalt</strong>, <strong>Makita</strong> y <strong>Ryobi</strong>.</p>

<h2>Resumen rápido</h2>
<ul>
<li><strong>Milwaukee</strong> — Mejor opción profesional “heavy duty” y más herramientas especializadas para electricistas.</li>
<li><strong>DeWalt</strong> — Equilibrio perfecto entre potencia, servicio y disponibilidad en cualquier ferretería industrial.</li>
<li><strong>Makita</strong> — Mejor ergonomía y confort en jornadas largas.</li>
<li><strong>Ryobi</strong> — Mejor relación calidad-precio y ecosistema One+ para empezar o complementar.</li>
</ul>

<h2>Ecosistema de baterías</h2>
<p>Hoy casi todo se decide por la plataforma de batería. Cambiar de marca a mitad de carrera sale caro.</p>
<ul>
<li><strong>Milwaukee M12 / M18</strong>: dos voltajes. M12 para espacios reducidos y M18 para potencia real de obra.</li>
<li><strong>DeWalt 20V MAX / FLEXVOLT</strong>: una de las redes más grandes del mundo profesional.</li>
<li><strong>Makita LXT 18V</strong>: cientos de herramientas con la misma batería; muy madura y fiable.</li>
<li><strong>Ryobi One+</strong>: la más amplia en volumen de productos y la más asequible.</li>
</ul>

<h2>Herramientas clave para electricistas</h2>
<p>Más allá del taladro y el atornillador de impacto, un electricista valora:</p>
<ul>
<li>Cortacables hidráulicos inalámbricos</li>
<li>Punzonadoras / knockouts</li>
<li>Sierras de sable y multicortadoras para rozas y cajas</li>
<li>Linternas de casco y de zona</li>
<li>Atornilladores de impacto compactos para cajas y rieles DIN</li>
</ul>
<p>Aquí <strong>Milwaukee</strong> suele ir un paso por delante con catálogo muy orientado a trade specific tools. DeWalt y Makita cubren muy bien el core. Ryobi cubre lo básico con buen precio.</p>

<h2>Precio y valor a 5 años</h2>
<p>Ryobi gana en desembolso inicial. Milwaukee y DeWalt se amortizan si trabajas a diario: menos fallos, más par y mejor soporte profesional. Makita se sitúa cerca del premium con un plus de confort.</p>

<h2>Veredicto</h2>
<p>Para un electricista a jornada completa, el podio realista es <strong>Milwaukee o DeWalt</strong>. Si priorizas muñecas y hombros al final del día, mira <strong>Makita</strong>. Si estás montando tu primer kit o necesitas herramientas de apoyo, <strong>Ryobi</strong> es una apuesta inteligente.</p>
HTML,
            ],
            [
                'slug' => 'milwaukee-m18-electricistas',
                'title' => 'Milwaukee M18: por qué domina el maletín del electricista',
                'excerpt' => 'M18 Fuel, One-Key y herramientas trade-specific. Así se ha convertido Milwaukee en la marca favorita de muchos profesionales.',
                'brand' => 'milwaukee',
                'category' => 'Marcas',
                'read_time' => 8,
                'date' => '2026-02-22',
                'featured' => true,
                'image' => 'milwaukee',
                'content' => <<<'HTML'
<p>Milwaukee ha construido su reputación en el sector eléctrico con una idea clara: herramientas pensadas para el oficio, no genéricas de bricolaje.</p>

<h2>Plataforma M18 Fuel</h2>
<p>Los motores sin escobillas POWERSTATE, la electrónica REDLINK PLUS y las baterías REDLITHIUM forman un trío que entrega par alto, control térmico y vida útil larga en obra.</p>

<h2>Lo que más valoran los electricistas</h2>
<ul>
<li><strong>Impact drivers compactos</strong> para trabajar dentro de cuadros y falsos techos.</li>
<li><strong>Cortacables M18</strong> que ahorran tiempo frente a tijeras manuales en secciones grandes.</li>
<li><strong>Iluminación de obra</strong> con gran autonomía en turnos de noche o sótanos.</li>
<li><strong>One-Key</strong> para inventariar herramientas en empresas y cuadrillas.</li>
</ul>

<h2>¿Para quién es Milwaukee?</h2>
<p>Si instalas a diario, facturas por productividad y quieres un ecosistema completo (desde el taladro hasta la herramienta de cableado), Milwaukee suele ser la apuesta más “profesional pura”.</p>
<p>El punto débil es el precio de entrada: kits y baterías salen caros, pero el rendimiento lo nota quien vive de la herramienta.</p>
HTML,
            ],
            [
                'slug' => 'dewalt-20v-max-guia',
                'title' => 'DeWalt 20V MAX: el estándar fiable de la obra',
                'excerpt' => 'Potencia, recambios fáciles de encontrar y una plataforma que casi todos los compañeros conocen. Guía práctica para electricistas.',
                'brand' => 'dewalt',
                'category' => 'Marcas',
                'read_time' => 7,
                'date' => '2026-02-08',
                'featured' => false,
                'image' => 'dewalt',
                'content' => <<<'HTML'
<p>El amarillo y negro de DeWalt es casi un uniforme en obras de medio mundo. Para electricistas, la plataforma <strong>20V MAX</strong> (y FLEXVOLT cuando hace falta más músculo) es una elección segura.</p>

<h2>Por qué sigue siendo top</h2>
<ul>
<li>Catálogo enorme y maduro</li>
<li>Baterías y cargadores fáciles de reponer</li>
<li>Buen equilibrio entre peso y potencia</li>
<li>Alta aceptación en empresas y subcontratas</li>
</ul>

<h2>Herramientas DeWalt recomendadas para el oficio</h2>
<p>Un kit base sólido suele incluir atornillador de impacto, taladro percutor, amoladora compacta, sierra de sable y buena iluminación. Con FLEXVOLT puedes subir de nivel en cortes y demoliciones controladas sin salir del ecosistema.</p>

<h2>¿Cuándo elegir DeWalt frente a Milwaukee?</h2>
<p>Si valoras disponibilidad inmediata, precio algo más contenido en packs y una marca que cualquier compañero de obra puede compartir o reconocer, DeWalt es excelente. Milwaukee puede ganar en especialización “trade”, pero DeWalt no te deja tirado.</p>
HTML,
            ],
            [
                'slug' => 'makita-lxt-ergonomia',
                'title' => 'Makita LXT: ergonomía japonesa para jornadas largas',
                'excerpt' => 'Menos fatiga, gran equilibrio y acabado preciso. Por qué muchos instaladores eligen Makita cuando pasan 8–10 horas con la herramienta en la mano.',
                'brand' => 'makita',
                'category' => 'Marcas',
                'read_time' => 7,
                'date' => '2026-01-28',
                'featured' => false,
                'image' => 'makita',
                'content' => <<<'HTML'
<p>Makita no siempre gana en marketing agresivo, pero gana en manos de quien valora el confort. La plataforma <strong>LXT 18V</strong> es una de las más completas del mercado.</p>

<h2>El factor fatiga</h2>
<p>En electricidad residencial y comercial pasas el día atornillando cajas, bandejas, luminarias y mecanismos. Un mango bien diseñado y menor vibración se traducen en menos molestias al final de la semana.</p>

<h2>Puntos fuertes</h2>
<ul>
<li>Excelente ergonomía y distribución de peso</li>
<li>Motores y engranajes de gran calidad</li>
<li>Amplia gama de baterías e intercambiabilidad LXT</li>
<li>Buenas opciones brushless de última generación</li>
</ul>

<h2>¿Es para ti?</h2>
<p>Si tu trabajo es de precisión y volumen (viviendas, oficinas, retail) y quieres una herramienta que “desaparezca” en la mano, Makita merece estar en tu shortlist junto a Milwaukee y DeWalt.</p>
HTML,
            ],
            [
                'slug' => 'ryobi-one-plus-presupuesto',
                'title' => 'Ryobi One+: la mejor marca si miras el presupuesto',
                'excerpt' => 'No es la más industrial, pero es la forma más inteligente de armar un kit completo sin arruinarte. Ideal para empezar o complementar.',
                'brand' => 'ryobi',
                'category' => 'Marcas',
                'read_time' => 6,
                'date' => '2026-01-15',
                'featured' => false,
                'image' => 'ryobi',
                'content' => <<<'HTML'
<p>Ryobi ha ganado terreno con una propuesta simple: <strong>una batería, cientos de herramientas</strong>, precio agresivo y packs muy completos.</p>

<h2>Dónde brilla Ryobi</h2>
<ul>
<li>Estudiantes de electricidad y ayudantes</li>
<li>Autónomos que empiezan y no pueden invertir 2.000 € en un kit premium</li>
<li>Herramientas de apoyo: sopladores, aspiradores, iluminación, sierras ocasionales</li>
</ul>

<h2>Límites honestos</h2>
<p>En uso intensivo diario, Milwaukee/DeWalt/Makita suelen durar más y entregar más par sostenido. Ryobi no pretende ser “heavy duty” de obra pesada; pretende darte acceso al ecosistema inalámbrico sin dolor de bolsillo.</p>

<h2>Consejo práctico</h2>
<p>Muchos profesionales usan Ryobi en casa o como segunda línea, y mantienen Milwaukee/DeWalt como herramientas de producción. Es una estrategia válida y económica.</p>
HTML,
            ],
            [
                'slug' => 'kit-esencial-electricista-2026',
                'title' => 'Kit esencial de herramientas eléctricas para electricistas (2026)',
                'excerpt' => 'Lista priorizada: qué comprar primero, qué puede esperar y cómo combinar marcas sin volverte loco con las baterías.',
                'brand' => null,
                'category' => 'Guías',
                'read_time' => 10,
                'date' => '2026-03-01',
                'featured' => true,
                'image' => 'kit',
                'content' => <<<'HTML'
<p>Montar el maletín ideal no es comprar “lo más caro”, es priorizar lo que usas todos los días.</p>

<h2>Prioridad 1 — Núcleo diario</h2>
<ol>
<li>Atornillador de impacto compacto</li>
<li>Taladro/atornillador (mejor con percusión si haces obra nueva)</li>
<li>2–3 baterías + cargador rápido</li>
<li>Linterna de casco o de bolsillo recargable</li>
<li>Multímetro de verdad (esto no es de marca de power tools, pero es crítico)</li>
</ol>

<h2>Prioridad 2 — Productividad</h2>
<ul>
<li>Sierra de sable o multicortadora</li>
<li>Amoladora angular compacta</li>
<li>Cortacables / pelacables de calidad</li>
<li>Detector de tensiones y, si puedes, cámara térmica básica</li>
</ul>

<h2>Prioridad 3 — Especialización</h2>
<ul>
<li>Punzonadora inalámbrica</li>
<li>Hidráulica de terminales</li>
<li>Herramientas de bandeja y roscado</li>
</ul>

<h2>¿Mezclar marcas?</h2>
<p>Intenta no mezclar baterías del núcleo diario. Elige <strong>una plataforma principal</strong> (Milwaukee, DeWalt o Makita) y, si quieres ahorrar, usa Ryobi solo en herramientas de baja criticidad.</p>
HTML,
            ],
            [
                'slug' => 'impacto-vs-taladro-electricistas',
                'title' => 'Impact driver vs taladro: qué necesita realmente un electricista',
                'excerpt' => 'No son intercambiables. Te explicamos cuándo usar cada uno en cajas, rieles, tacos y estructuras metálicas.',
                'brand' => null,
                'category' => 'Guías',
                'read_time' => 5,
                'date' => '2025-12-18',
                'featured' => false,
                'image' => 'impact',
                'content' => <<<'HTML'
<p>Si solo puedes llevar una herramienta a una vivienda, muchos electricistas eligen el <strong>impact driver</strong>. Si haces obra nueva con tacos y brocas, necesitas el <strong>taladro</strong>.</p>

<h2>Impact driver</h2>
<p>Brilla atornillando tornillería de forma rápida y con poco rebote en la muñeca. Ideal para mecanismos, cajas, estructuras ligeras y trabajo repetitivo.</p>

<h2>Taladro / taladro percutor</h2>
<p>Imprescindible para brocas en hormigón, madera y metal, y para usos con mandril estándar. El percutor te salva en ladrillo y bloque.</p>

<h2>Recomendación</h2>
<p>En un kit serio: <strong>ambos</strong>. En Milwaukee, DeWalt y Makita encontrarás combos excelentes. En Ryobi también hay packs 2 herramientas que sirven para empezar.</p>
HTML,
            ],
            [
                'slug' => 'baterias-autonomia-obra',
                'title' => 'Baterías en obra: autonomía real entre las 4 marcas',
                'excerpt' => 'Ah y Wh importan más que el marketing. Cómo dimensionar baterías para no quedarte a media instalación.',
                'brand' => null,
                'category' => 'Técnica',
                'read_time' => 6,
                'date' => '2025-12-05',
                'featured' => false,
                'image' => 'battery',
                'content' => <<<'HTML'
<p>La mejor herramienta del mundo no sirve con la batería en rojo. En electricidad, los picos de consumo llegan con impactos, sierras y cortacables.</p>

<h2>Regla práctica</h2>
<ul>
<li>Mínimo <strong>2 baterías</strong> por herramienta crítica</li>
<li>Mejor 3 si trabajas lejos del furgón o en naves grandes</li>
<li>Un cargador dual o rápido en el vehículo te cambia el día</li>
</ul>

<h2>Por marca</h2>
<p><strong>Milwaukee</strong> y <strong>DeWalt</strong> ofrecen packs de alta capacidad muy probados en obra. <strong>Makita</strong> tiene excelentes opciones LXT de 5.0 Ah en adelante. <strong>Ryobi</strong> mejora mucho con baterías High Performance, aunque el uso intensivo las apura antes.</p>

<h2>Consejo</h2>
<p>No compres 10 herramientas y 1 batería. Invierte al revés: pocas herramientas buenas y varias baterías.</p>
HTML,
            ],
        ];
    }

    public static function post(string $slug): ?array
    {
        foreach (self::posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public static function postsByBrand(string $brandSlug): array
    {
        return array_values(array_filter(
            self::posts(),
            fn (array $post) => ($post['brand'] ?? null) === $brandSlug
                || str_contains(strtolower($post['title'].$post['excerpt']), $brandSlug)
        ));
    }

    public static function featuredPosts(): array
    {
        return array_values(array_filter(self::posts(), fn (array $p) => $p['featured']));
    }

    public static function categories(): array
    {
        return array_values(array_unique(array_map(fn ($p) => $p['category'], self::posts())));
    }
}
