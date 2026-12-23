<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<?php
// Tema de color por posicion (como la lamina de Catalina): 1 turquesa, 2 verde, 3 azul.
$temas = ['teal', 'verde', 'azul'];
// Iconos por plan (segun su slug); si hay mas beneficios que iconos, se repite 'leaf'.
$iconosPorSlug = [
    'emprende'      => ['laptop', 'calendar-check', 'search', 'coins'],
    'crece'         => ['laptop', 'play-circle', 'trending-up'],
    'socio-biotour' => ['sliders-horizontal', 'video', 'megaphone', 'users'],
];
?>

<section class="bt-seccion">
    <div class="bt-contenedor">
        <div class="text-center mx-auto mb-5" style="max-width:60ch">
            <p class="acento-script fs-3 mb-1" style="color:var(--bt-verde-nativo)"><?= tt('Haz crecer tu emprendimiento') ?></p>
            <h1 class="mb-2"><?= tt('Planes para pymes') ?></h1>
            <p class="fs-5 text-muted mb-0"><?= tt('Más visibilidad, más reservas y más visitantes para tu emprendimiento del Biobío. Puedes subir de plan cuando quieras.') ?></p>
        </div>

        <?php if (empty($planes)): ?>
            <p class="text-muted text-center"><?= tt('Pronto publicaremos nuestros planes para pymes.') ?></p>
        <?php else: ?>
            <div class="row g-4 g-lg-3 justify-content-center align-items-stretch mx-auto" style="max-width:1080px">
                <?php foreach ($planes as $i => $p): ?>
                    <?php
                    $tema    = $temas[$i % count($temas)];
                    $iconos  = $iconosPorSlug[$p['slug']] ?? [];
                    $esCurso = (int) ($pymePlanId ?? 0) === (int) $p['id'];
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="bt-planc bt-planc--<?= $tema ?> <?= ! empty($p['destacado']) ? 'bt-planc--destacado' : '' ?> h-100">
                            <span class="bt-planc__tab"><?= tt('Plan') ?> <?= $i + 1 ?></span>

                            <div class="bt-planc__marco">
                            <header class="bt-planc__head">
                                <h2 class="bt-planc__titulo"><?= esc(t_contenido('plan', (int)($p['id'] ?? 0), 'nombre', $p['nombre'])) ?></h2>
                                <span class="bt-planc__raya" aria-hidden="true"></span>
                                <?php if (! empty($p['descripcion'])): ?>
                                    <p class="bt-planc__desc"><?= esc(t_contenido('plan', (int)($p['id'] ?? 0), 'descripcion', $p['descripcion'])) ?></p>
                                <?php endif; ?>
                            </header>

                            <div class="bt-planc__body">
                                <ul class="bt-planc__lista">
                                    <?php foreach ($p['beneficios'] as $j => $b): ?>
                                        <?php
                                        $ico = $iconos[$j] ?? 'leaf';
                                        $partes = explode(':', $b, 2);
                                        $bTit = trim($partes[0]);
                                        $bDesc = isset($partes[1]) ? trim($partes[1]) : '';
                                        ?>
                                        <li>
                                            <span class="bt-planc__ico"><i data-lucide="<?= esc($ico, 'attr') ?>" aria-hidden="true"></i></span>
                                            <span class="bt-planc__texto">
                                                <b><?= esc(tt($bTit)) ?></b>
                                                <?php if ($bDesc !== ''): ?><span><?= esc(tt($bDesc)) ?></span><?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <div class="bt-planc__cta">
                                    <?php if (! empty($p['a_medida'])): ?>
                                        <a class="bt-planc__precio bt-planc__precio--conversa"
                                           href="<?= esc(wa_link('Hola BioTour, me interesa el plan ' . $p['nombre'] . '. Armemos mi plan ideal.'), 'attr') ?>"
                                           target="_blank" rel="noopener">
                                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                            <span class="bt-planc__precio-txt">
                                                <span class="bt-planc__monto"><?= tt('Conversemos') ?></span>
                                                <small><?= tt('Armemos tu plan ideal') ?></small>
                                            </span>
                                        </a>
                                    <?php elseif ($esCurso): ?>
                                        <span class="bt-planc__precio bt-planc__precio--actual" aria-disabled="true">
                                            <span class="bt-planc__precio-txt">
                                                <span class="bt-planc__monto"><i data-lucide="check" style="width:22px"></i> <?= tt('Tu plan') ?></span>
                                                <small><?= tt('Plan actual') ?></small>
                                            </span>
                                        </span>
                                    <?php elseif (! empty($esPyme) && (int) $p['precio_mensual'] > 0): ?>
                                        <a class="bt-planc__precio bt-planc__precio--pagar"
                                           href="<?= site_url('planes/pagar/' . (int) $p['id']) ?>">
                                            <span class="bt-planc__precio-txt">
                                                <span class="bt-planc__monto">$<?= number_format((int) $p['precio_mensual'], 0, ',', '.') ?></span>
                                                <small><i class="fa-solid fa-wallet" aria-hidden="true"></i> <?= tt('Pagar con Mercado Pago') ?></small>
                                            </span>
                                        </a>
                                    <?php elseif (! empty($esPyme)): ?>
                                        <form method="post" action="<?= site_url('planes/solicitar') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="plan_id" value="<?= (int) $p['id'] ?>">
                                            <button class="bt-planc__precio" type="submit">
                                                <span class="bt-planc__precio-txt">
                                                    <span class="bt-planc__monto"><?= tt('Gratis') ?></span>
                                                    <small><?= tt('Solicitar este plan') ?></small>
                                                </span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a class="bt-planc__precio"
                                           href="<?= esc(wa_link('Hola BioTour, quiero sumar mi pyme con el plan ' . $p['nombre'] . '.'), 'attr') ?>"
                                           target="_blank" rel="noopener">
                                            <span class="bt-planc__precio-txt">
                                                <?php if ((int) $p['precio_mensual'] === 0): ?>
                                                    <span class="bt-planc__monto"><?= tt('Gratis') ?></span>
                                                    <small><?= tt('Quiero este plan') ?></small>
                                                <?php else: ?>
                                                    <span class="bt-planc__monto">$<?= number_format((int) $p['precio_mensual'], 0, ',', '.') ?></span>
                                                    <small><?= tt('Mensual') ?></small>
                                                <?php endif; ?>
                                            </span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <svg class="bt-planc__montes" viewBox="0 0 400 72" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                                <path class="m3" d="M0,72 L0,44 C60,30 110,54 170,40 C235,25 300,52 400,34 L400,72 Z"/>
                                <path class="m2" d="M0,72 L0,54 L70,30 L96,44 L150,22 L188,50 L250,30 L300,52 L360,34 L400,50 L400,72 Z"/>
                                <polygon class="snow" points="70,30 62,38 78,38"/>
                                <polygon class="snow" points="150,22 142,32 160,32"/>
                                <path class="m1" d="M0,72 L0,60 C50,50 90,64 150,56 C210,48 270,66 330,56 C360,51 380,58 400,56 L400,72 Z"/>
                                <g class="pino">
                                    <polygon points="322,60 332,60 327,46"/>
                                    <polygon points="324,54 330,54 327,44"/>
                                    <rect x="326" y="60" width="2" height="4"/>
                                </g>
                                <g class="pino">
                                    <polygon points="352,61 360,61 356,49"/>
                                    <rect x="355" y="61" width="2" height="3"/>
                                </g>
                            </svg>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <p class="text-muted mb-2"><?= tt('¿Tienes dudas sobre qué plan te conviene?') ?></p>
                <a class="btn btn-outline-biotour" href="<?= site_url('contacto') ?>"><?= tt('Hablar con BioTour') ?></a>
            </div>
            <p class="text-center text-muted small mt-4 mx-auto" style="max-width:56ch"><?= tt('Planes sin comisión por reserva: recibes el 100% del valor de tus reservas. Tu pyme es aprobada por el equipo de BioTour antes de publicarse. Beneficios y precios pueden ajustarse.') ?></p>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
