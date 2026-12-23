<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Siembra completa de BioTour para el piloto.
 * TODOS los datos de negocio (pymes, ofertas, precios, resenas) estan marcados
 * como EJEMPLO (es_ejemplo=1 / nombres con prefijo). No son datos reales.
 */
class BiotourSeeder extends Seeder
{
    private string $ahora;

    public function run(): void
    {
        $this->ahora = date('Y-m-d H:i:s');

        $this->rolesYEstados();
        $this->parametros();
        $comunas = $this->comunas();
        $categorias = $this->categorias();
        $etiquetas = $this->etiquetas();
        $usuarios = $this->usuarios();
        $this->perfiles($usuarios);                  // tablas separadas viajero / administrador
        $pyme = $this->pymes($usuarios, $comunas);
        $ofertas = $this->ofertas($pyme, $categorias, $comunas, $usuarios, $etiquetas);
        $this->planes();                             // planes de beneficios (provisional)
        $this->vincularPymePlan($pyme);              // la pyme demo en el plan maximo (banner)
        $this->cupones($ofertas);                    // cupones de descuento
        $this->banners($ofertas);
        $this->datosDashboard($ofertas, $usuarios); // reservas/pagos/comisiones de ejemplo (dev)
        $this->resenas($usuarios);                   // resenas (moderacion + calificaciones)
        $this->mensajes($usuarios, $pyme, $ofertas); // conversacion de ejemplo viajero<->pyme
    }

    /** Resenas de ejemplo: publicadas, una pendiente y una de 2 estrellas con evidencia. */
    private function resenas(array $usuarios): void
    {
        if (! $this->db->tableExists('reserva') || $this->db->table('resena')->countAll() > 0) {
            return;
        }
        $reservas = $this->db->table('reserva')->select('id')->orderBy('id')->get()->getResultArray();
        if (count($reservas) < 4) {
            return;
        }
        $pub = $this->estadoId('resena', 'publicada');
        $pend = $this->estadoId('resena', 'pendiente');
        $viajero = $usuarios['viajero'];
        $admin = $usuarios['administradora'];

        $defs = [
            [$reservas[0]['id'], 5, 'Una experiencia increible, la atencion fue de primera y el lugar hermoso. Volveremos sin dudarlo.', $pub, true],
            [$reservas[1]['id'], 4, 'Muy buen panorama en familia. La naturaleza del Biobío es espectacular.', $pub, true],
            [$reservas[2]['id'], 5, 'Todo perfecto, guias muy preparados y paisajes de pelicula.', $pend, false],
            [$reservas[3]['id'], 2, 'Esperaba mas por el precio; faltaron algunos servicios ofrecidos.', $pub, true],
        ];
        foreach ($defs as [$reservaId, $estrellas, $comentario, $estadoId, $revisada]) {
            $this->db->table('resena')->insert([
                'reserva_id' => $reservaId, 'autor_id' => $viajero, 'tipo' => 'viajero_a_oferta',
                'estado_id' => $estadoId, 'estrellas' => $estrellas, 'comentario' => $comentario,
                'revisada_por' => $revisada ? $admin : null, 'revisada_en' => $revisada ? $this->ahora : null,
                'creada_en' => $this->ahora,
            ]);
            $resenaId = (int) $this->db->insertID();
            // Las resenas de 2 estrellas o menos adjuntan evidencia
            if ($estrellas <= 2) {
                $this->db->table('resena_evidencia')->insert(['resena_id' => $resenaId, 'ruta' => 'evidencias/resena-' . $resenaId . '.jpg']);
            }
        }
    }

    /** Conversacion de ejemplo entre el viajero y la pyme. */
    private function mensajes(array $usuarios, int $pyme, array $ofertas): void
    {
        if (! $this->db->tableExists('conversacion') || $this->db->table('conversacion')->countAll() > 0) {
            return;
        }
        $oferta = $this->db->table('oferta')->where('id', $ofertas[0] ?? 0)->get()->getRowArray();
        $this->db->table('conversacion')->insert([
            'viajero_id' => $usuarios['viajero'], 'pyme_id' => $pyme, 'oferta_id' => $ofertas[0] ?? null,
            'asunto' => $oferta['nombre'] ?? null, 'creada_en' => $this->ahora, 'actualizada_en' => $this->ahora,
        ]);
        $convId = (int) $this->db->insertID();
        $defs = [
            [$usuarios['viajero'], 'Hola! Me interesa esta experiencia. Admite mascotas y hay estacionamiento?'],
            [$usuarios['pyme'], 'Hola! Si, es pet friendly y tenemos estacionamiento. Para cuantas personas seria?'],
            [$usuarios['viajero'], 'Perfecto, seriamos 2 adultos y un perro. Gracias!'],
        ];
        $t = strtotime($this->ahora);
        foreach ($defs as $i => [$autor, $cuerpo]) {
            $this->db->table('mensaje')->insert([
                'conversacion_id' => $convId, 'autor_id' => $autor, 'cuerpo' => $cuerpo,
                'leido' => $i < 2 ? 1 : 0, 'creado_en' => date('Y-m-d H:i:s', $t + $i * 120),
            ]);
        }
    }

    private function slug(string $t): string
    {
        $t = strtr($t, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ñ'=>'n']);
        $t = strtolower(trim($t));
        $t = preg_replace('/[^a-z0-9]+/', '-', $t);

        return trim((string) $t, '-');
    }

    private function estadoId(string $entidad, string $codigo): int
    {
        $row = $this->db->table('estado')->select('id')->where('entidad', $entidad)->where('codigo', $codigo)->get()->getRow();

        return (int) ($row->id ?? 0);
    }

    private function rolesYEstados(): void
    {
        // rol (idempotente)
        foreach ([['viajero','Viajero'],['pyme','Pyme'],['administradora','Administradora BioTour']] as [$c,$n]) {
            if (! $this->db->table('rol')->where('codigo', $c)->get()->getRow()) {
                $this->db->table('rol')->insert(['codigo' => $c, 'nombre' => $n]);
            }
        }

        // estado (tabla unica compartida): insertar solo lo que falte por (entidad,codigo)
        $estados = [
            ['usuario','activo','Activo'],['usuario','inactivo','Inactivo'],
            ['pyme','pendiente','Pendiente de aprobacion'],['pyme','activa','Activa'],['pyme','inactiva','Inactiva'],
            ['oferta','borrador','Borrador'],['oferta','publicada','Publicada'],['oferta','inactiva','Inactiva'],
            ['reserva','pendiente','Pendiente de pago'],['reserva','por_validar','Comprobante por validar'],
            ['reserva','reservada','Reservada'],['reserva','expirada','Expirada'],['reserva','completada','Completada'],['reserva','cancelada','Cancelada'],
            ['pago','por_validar','Por validar'],['pago','validado','Validado'],['pago','rechazado','Rechazado'],
            ['comision','por_cobrar','Por cobrar'],['comision','cobrada','Cobrada'],
            ['resena','pendiente','Pendiente de moderacion'],['resena','publicada','Publicada'],['resena','rechazada','Rechazada'],['resena','oculta','Oculta'],
            ['solicitud_cambio','pendiente','Pendiente'],['solicitud_cambio','aprobada','Aprobada'],['solicitud_cambio','rechazada','Rechazada'],
            ['notificacion','en_cola','En cola'],['notificacion','enviada','Enviada'],['notificacion','fallida','Fallida'],['notificacion','leida','Leida'],
            ['pagina_contenido','borrador','Borrador'],['pagina_contenido','publicada','Publicada'],
        ];
        foreach ($estados as [$e,$c,$n]) {
            if (! $this->db->table('estado')->where('entidad', $e)->where('codigo', $c)->get()->getRow()) {
                $this->db->table('estado')->insert(['entidad' => $e, 'codigo' => $c, 'nombre' => $n]);
            }
        }
    }

    private function parametros(): void
    {
        $params = [
            ['plazo_pago_horas','2','Plazo de pago/confirmacion de la reserva antes de expirar (horas).'],
            ['cooldown_pyme_horas','5','Enfriamiento para volver a reservar con la MISMA pyme (horas).'],
            ['plazo_validacion_horas','12','Plazo de validacion del comprobante por la pyme. Por confirmar.'],
            ['porcentaje_comision','10','Porcentaje de comision BioTour. Por confirmar: decision de BioTour.'],
            // Aviso destacado del portal (gestionable desde Parametros). Apagado por defecto.
            ['aviso_activo','0','Mostrar el aviso destacado del portal (1 = si, 0 = no).'],
            ['aviso_texto','Usa el cupón BIENVENIDA10 y obtén 10% de descuento en tu primera reserva.','Texto del aviso destacado del portal.'],
            ['aviso_enlace_texto','Explorar experiencias','Texto del enlace del aviso (opcional).'],
            ['aviso_enlace_url','buscar','Ruta interna del enlace del aviso (p. ej. buscar, planes).'],
            // Contacto y redes sociales (configurables desde el panel). Redes vacias = ocultas.
            ['contacto_whatsapp','56993055993','WhatsApp de BioTour (formato internacional sin +).'],
            ['contacto_email','contacto@biotour.cl','Correo de contacto publico.'],
            ['red_instagram','','URL de Instagram (vacio = oculto).'],
            ['red_tiktok','','URL de TikTok (vacio = oculto).'],
            ['red_facebook','','URL de Facebook (vacio = oculto).'],
            ['red_youtube','','URL de YouTube (vacio = oculto).'],
            ['red_x','','URL de X / Twitter (vacio = oculto).'],
            ['comunas_ocultar_deshabilitadas','0','Ocultar comunas deshabilitadas del sitio (1) o mostrarlas como "Proximamente" (0).'],
            ['resenas_automatico','0','Moderacion de resenas: 0 = manual (BioTour aprueba cada una), 1 = automatica (se publican solas y se pueden ocultar).'],
        ];
        foreach ($params as [$k,$v,$d]) {
            if (! $this->db->table('parametro')->where('clave', $k)->get()->getRow()) {
                $this->db->table('parametro')->insert(['clave' => $k, 'valor' => $v, 'descripcion' => $d]);
            }
        }
    }

    /** 14 comunas de la Provincia del Biobío; solo Santa Bárbara habilitada (piloto). */
    private function comunas(): array
    {
        $lista = ['Los Ángeles','Antuco','Cabrero','Laja','Mulchén','Nacimiento','Negrete','Quilaco','Quilleco','San Rosendo','Santa Bárbara','Tucapel','Yumbel','Alto Biobío'];
        $map = [];
        foreach ($lista as $nombre) {
            $hab = ($nombre === 'Santa Bárbara') ? 1 : 0;
            $slug = $this->slug($nombre);
            $row = $this->db->table('comuna')->where('slug', $slug)->get()->getRow();
            if (! $row) {
                $this->db->table('comuna')->insert(['nombre' => $nombre, 'slug' => $slug, 'habilitada' => $hab]);
                $map[$slug] = (int) $this->db->insertID();
            } else {
                $map[$slug] = (int) $row->id;
            }
        }

        return $map;
    }

    private function categorias(): array
    {
        $cats = [
            ['Rio y lagos','waves'],['Montaña','mountain'],['Nieve','snowflake'],['Playas','umbrella'],
            ['Trekking','footprints'],['Termas','droplets'],['Vinas','grape'],['Gastronomia','utensils'],
            ['Cultura','landmark'],['Aventura','compass'],['Relax','flower-2'],['Ciudad','building-2'],['Familia','users'],
            ['Alojamientos','bed-double'],['Experiencias','sparkles'],
        ];
        $map = [];
        $orden = 0;
        foreach ($cats as [$n,$icono]) {
            $slug = $this->slug($n);
            $row = $this->db->table('categoria')->where('slug', $slug)->get()->getRow();
            if (! $row) {
                $this->db->table('categoria')->insert(['nombre' => $n, 'slug' => $slug, 'icono' => $icono, 'orden' => $orden++]);
                $map[$slug] = (int) $this->db->insertID();
            } else {
                $map[$slug] = (int) $row->id;
            }
        }

        return $map;
    }

    private function etiquetas(): array
    {
        $lista = ['Pet friendly','Wifi','Tinaja','Estacionamiento','Desayuno','Vista al rio','Fogon','Guia local','Equipamiento','Accesible'];
        $map = [];
        foreach ($lista as $n) {
            $row = $this->db->table('etiqueta')->where('nombre', $n)->get()->getRow();
            if (! $row) {
                $this->db->table('etiqueta')->insert(['nombre' => $n]);
                $map[$n] = (int) $this->db->insertID();
            } else {
                $map[$n] = (int) $row->id;
            }
        }

        return $map;
    }

    private function usuarios(): array
    {
        $activo = $this->estadoId('usuario', 'activo');
        $rol = fn (string $c) => (int) ($this->db->table('rol')->select('id')->where('codigo', $c)->get()->getRow()->id ?? 0);
        $hash = password_hash('Biotour.2026', PASSWORD_DEFAULT);

        $defs = [
            ['administradora','Catalina','Carrasco','admin@biotour.cl','+56 9 3055 9993'],
            ['pyme','Cabañas del Río Biobío',null,'pyme@biotour.cl','+56 9 2222 2222'],
            ['viajero','Viajero','BioTour','viajero@biotour.cl','+56 9 3333 3333'],
        ];
        $map = [];
        foreach ($defs as [$rolCod,$nombre,$apellidos,$email,$tel]) {
            $row = $this->db->table('usuario')->where('email', $email)->get()->getRow();
            if (! $row) {
                $this->db->table('usuario')->insert([
                    'rol_id' => $rol($rolCod), 'estado_id' => $activo, 'nombre' => $nombre, 'apellidos' => $apellidos,
                    'email' => $email, 'telefono' => $tel, 'password_hash' => $hash, 'creado_en' => $this->ahora,
                ]);
                $map[$rolCod] = (int) $this->db->insertID();
            } else {
                $map[$rolCod] = (int) $row->id;
            }
        }

        return $map;
    }

    /** Perfiles en tablas separadas: viajero y administrador (1:1 con usuario). */
    private function perfiles(array $usuarios): void
    {
        if (isset($usuarios['viajero']) && ! $this->db->table('viajero')->where('usuario_id', $usuarios['viajero'])->get()->getRow()) {
            $this->db->table('viajero')->insert([
                'usuario_id' => $usuarios['viajero'], 'pais' => 'Chile', 'ciudad' => 'Santa Bárbara',
                'intereses' => 'rio-y-lagos,aventura,relax', 'creado_en' => $this->ahora,
            ]);
        }
        if (isset($usuarios['administradora']) && ! $this->db->table('administrador')->where('usuario_id', $usuarios['administradora'])->get()->getRow()) {
            $this->db->table('administrador')->insert([
                'usuario_id' => $usuarios['administradora'], 'cargo' => 'Fundadora y administradora', 'creado_en' => $this->ahora,
            ]);
        }
    }

    /** Planes para PYMES (membresias de emprendimientos). PROVISIONAL, en revision con BioTour. */
    private function planes(): void
    {
        if ($this->db->table('plan')->countAll() > 0) {
            return;
        }
        // Planes de ejemplo definidos por BioTour (valores referenciales).
        $defs = [
            ['emprende','Presencia Digital',24990,0,0,0,'Tu emprendimiento visible, reservable y siempre disponible en BioTour.',
                ['Perfil completo: galería de fotos, descripción, servicios y ubicación.',
                 'Gestiona tus reservas: recibe, confirma y administra desde tu calendario.',
                 'Mayor visibilidad: sé parte de la red turística de BioTour y llega a más viajeros.',
                 'Sin costo de comisión: recibe el 100% del valor de tus reservas.']],
            ['crece','Impulso BioTour',119990,1,0,1,'Presencia en la plataforma + difusión mensual para atraer más reservas y visitantes.',
                ['Todo lo del Plan 1: perfil, gestión de reservas, calendario y 0% de comisión.',
                 '1 video mensual: producción y difusión en Instagram, Facebook, YouTube y TikTok.',
                 'Mayor alcance y reservas: aumenta tu visibilidad, genera confianza y atrae más clientes.']],
            ['socio-biotour','BioTour a tu Medida',0,0,1,2,'Una solución integral, flexible y personalizada para potenciar al máximo tu emprendimiento.',
                ['Estrategia personalizada: un plan según tus objetivos y temporada.',
                 'Mayor producción audiovisual: más videos, reels y coberturas especiales.',
                 'Campañas de alto impacto: difusión destacada en la plataforma y en nuestras redes.',
                 'Acompañamiento continuo: asesoría estratégica y seguimiento de resultados.']],
        ];
        foreach ($defs as [$slug,$nombre,$precio,$destacado,$aMedida,$orden,$desc,$beneficios]) {
            $this->db->table('plan')->insert([
                'slug' => $slug, 'nombre' => $nombre, 'descripcion' => $desc, 'precio_mensual' => $precio,
                'destacado' => $destacado, 'a_medida' => $aMedida, 'activo' => 1, 'orden' => $orden, 'creado_en' => $this->ahora,
            ]);
            $planId = (int) $this->db->insertID();
            $o = 0;
            foreach ($beneficios as $texto) {
                $this->db->table('plan_beneficio')->insert(['plan_id' => $planId, 'texto' => $texto, 'orden' => $o++]);
            }
        }
    }

    /** Deja la pyme de ejemplo en el plan maximo (Socio BioTour) para el banner del hero. */
    private function vincularPymePlan(int $pymeId): void
    {
        $plan = $this->db->table('plan')->select('id')->where('slug', 'socio-biotour')->get()->getRow();
        if ($plan) {
            $this->db->table('pyme')->where('id', $pymeId)->update(['plan_id' => (int) $plan->id]);
        }
    }

    /** Cupones de descuento de ejemplo. */
    private function cupones(array $ofertas): void
    {
        if ($this->db->table('cupon')->countAll() > 0) {
            return;
        }
        $finAno = date('Y') . '-12-31';
        $defs = [
            ['BIENVENIDA10','10% en tu primera reserva','porcentaje',10,0,null,500,$finAno],
            ['NATURALEZA15','15% en experiencias de naturaleza','porcentaje',15,20000,null,200,$finAno],
            ['VERANO5000','$5.000 de descuento en reservas sobre $30.000','monto',5000,30000,null,100,$finAno],
        ];
        foreach ($defs as [$codigo,$desc,$tipo,$valor,$min,$ofertaId,$usos,$hasta]) {
            $this->db->table('cupon')->insert([
                'codigo' => $codigo, 'descripcion' => $desc, 'tipo_descuento' => $tipo, 'valor' => $valor,
                'minimo_compra' => $min, 'oferta_id' => $ofertaId, 'usos_maximos' => $usos, 'usos_actuales' => 0,
                'vigente_desde' => null, 'vigente_hasta' => $hasta, 'activo' => 1, 'creado_en' => $this->ahora,
            ]);
        }
    }

    private function pymes(array $usuarios, array $comunas): int
    {
        $existente = $this->db->table('pyme')->where('usuario_id', $usuarios['pyme'])->get()->getRow();
        if ($existente) {
            return (int) $existente->id;
        }
        $this->db->table('pyme')->insert([
            'usuario_id' => $usuarios['pyme'], 'estado_id' => $this->estadoId('pyme', 'activa'),
            'comuna_id' => $comunas['santa-barbara'], 'region' => 'Biobío',
            'nombre_fantasia' => 'Cabañas del Río Biobío', 'razon_social' => 'Cabañas del Río Biobío SpA',
            'rut' => '76.123.456-0',
            'telefono_contacto' => '+56 9 2222 2222', 'direccion' => 'Camino al rio km 3, Santa Bárbara',
            'descripcion' => 'Cabañas y experiencias a orillas del río Biobío en Santa Bárbara. Naturaleza, descanso y panoramas para toda la familia.',
            'aprobada_por' => $usuarios['administradora'], 'aprobada_en' => $this->ahora,
        ]);
        $pymeId = (int) $this->db->insertID();

        $this->db->table('cuenta_bancaria')->insert([
            'pyme_id' => $pymeId, 'banco' => 'BancoEstado', 'tipo_cuenta' => 'Cuenta Vista',
            'numero_cuenta' => '12345678', 'titular' => 'Cabañas del Río Biobío SpA',
            'rut_titular' => '76.123.456-0', 'email_transferencia' => 'pagos@cabanasdelrio.cl', 'activa' => 1,
        ]);

        return $pymeId;
    }

    private function ofertas(int $pyme, array $cat, array $com, array $usuarios, array $et): array
    {
        $pub = $this->estadoId('oferta', 'publicada');
        $sb = $com['santa-barbara'];
        $defs = [
            ['Cabaña ribera del Biobío','rio-y-lagos',45000,'noche',6,-37.666,-72.016,['Wifi','Tinaja','Vista al rio','Pet friendly'],
                'Cabaña equipada a orillas del río Biobío, ideal para descansar en familia. Incluye tinaja caliente con vista al agua, terraza y quincho. Un refugio tranquilo rodeado de naturaleza, a pocos minutos del centro de Santa Bárbara.'],
            ['Camping Bosque Nativo','aventura',12000,'persona',20,-37.700,-71.980,['Fogon','Estacionamiento','Pet friendly'],
                'Camping entre bosque nativo con sitios amplios, fogones y baños. Perfecto para desconectarse, hacer senderismo y compartir una noche de estrellas junto al rio.'],
            ['Tour rafting Alto Biobío','aventura',35000,'persona',8,-37.820,-71.600,['Guia local','Equipamiento'],
                'Aventura de rafting por los rapidos del Alto Biobío con guias certificados y todo el equipo de seguridad incluido. Una experiencia llena de adrenalina en uno de los rios mas hermosos del sur.'],
            ['Termas escondidas','termas',18000,'persona',10,-37.760,-71.700,['Guia local'],
                'Jornada de relajacion en pozones de aguas termales naturales rodeados de cordillera. Incluye guia local que te llevara por el sendero hasta las termas.'],
            ['Cabalgata cordillerana','montana',28000,'persona',6,-37.780,-71.650,['Guia local','Equipamiento'],
                'Cabalgata guiada por senderos de montaña con vistas panoramicas de la precordillera. Apta para principiantes; incluye caballos mansos, equipo y guia baqueano.'],
            ['Ruta gastronomica campesina','gastronomia',22000,'persona',12,-37.670,-72.020,['Desayuno','Guia local'],
                'Recorrido por sabores locales: amasanderia, quesos de campo, miel y cocina a lena. Conoce a las familias productoras y disfruta una degustacion con productos de la zona.'],
            ['Hospedaje familiar Santa Bárbara','alojamientos',38000,'noche',5,-37.668,-72.010,['Wifi','Desayuno','Accesible'],
                'Hospedaje acogedor en el centro de Santa Bárbara, con desayuno casero incluido y habitaciones comodas. Atencion cercana y recomendaciones para recorrer la zona.'],
            ['Trekking Salto del Rio','trekking',15000,'persona',15,-37.730,-71.720,['Guia local','Equipamiento'],
                'Caminata guiada hasta un salto de agua escondido entre el bosque. Dificultad media, ideal para amantes de la naturaleza y la fotografia.'],
            ['Día de pesca con lugareños','rio-y-lagos',30000,'persona',4,-37.690,-71.990,['Guia local','Equipamiento'],
                'Jornada de pesca deportiva junto a lugareños que conocen los mejores puntos del rio. Incluye equipo, orientacion y la calidez de la gente del lugar.'],
            ['Tarde de relax y tinaja','relax',25000,'persona',4,-37.665,-72.018,['Tinaja','Vista al rio'],
                'Tarde de descanso con tinaja caliente a lena y vista al rio. El plan perfecto para relajarse en pareja o con amigos despues de un dia de aventura.'],
        ];
        $ids = [];
        foreach ($defs as $i => [$nombre,$catSlug,$precio,$unidad,$cap,$lat,$lng,$ets,$descripcion]) {
            $slug = $this->slug($nombre);
            $row = $this->db->table('oferta')->where('slug', $slug)->get()->getRow();
            if ($row) { $ids[] = (int) $row->id; continue; }
            $this->db->table('oferta')->insert([
                'pyme_id' => $pyme, 'categoria_id' => $cat[$catSlug] ?? $cat['aventura'], 'comuna_id' => $sb,
                'estado_id' => $pub, 'slug' => $slug, 'nombre' => $nombre,
                'descripcion' => $descripcion,
                'capacidad' => $cap, 'precio_base' => $precio, 'unidad_precio' => $unidad,
                'latitud' => $lat, 'longitud' => $lng,
                'direccion_exacta' => 'Camino interior km ' . ($i + 1) . ', Santa Bárbara',
                'es_ejemplo' => 1, 'creado_en' => $this->ahora,
            ]);
            $ofertaId = (int) $this->db->insertID();
            $ids[] = $ofertaId;
            foreach ($ets as $nombreEt) {
                if (isset($et[$nombreEt])) {
                    $this->db->table('oferta_etiqueta')->insert(['oferta_id' => $ofertaId, 'etiqueta_id' => $et[$nombreEt]]);
                }
            }
            // media de ejemplo (rutas placeholder; las imagenes reales las sube BioTour en /admin)
            $this->db->table('media')->insert([
                'oferta_id' => $ofertaId, 'subido_por' => $usuarios['administradora'], 'tipo' => 'foto',
                'ruta' => 'ejemplo/oferta-' . ($i + 1) . '.jpg', 'orden' => 0,
            ]);
        }

        return $ids;
    }

    private function banners(array $ofertas): void
    {
        if ($this->db->table('banner')->countAll() > 0) {
            return;
        }
        $this->db->table('banner')->insertBatch([
            ['oferta_id' => $ofertas[0] ?? null, 'titulo' => 'Vive el Biobío: naturaleza y aventura', 'imagen_ruta' => 'img/banners/banner-1.jpg', 'orden' => 1, 'activo' => 1],
            ['oferta_id' => $ofertas[2] ?? null, 'titulo' => 'Experiencias en el rio', 'imagen_ruta' => 'img/banners/banner-2.jpg', 'orden' => 2, 'activo' => 1],
        ]);
    }

    /** Datos de ejemplo del dashboard (reservas/pagos/comisiones). Solo desarrollo. */
    private function datosDashboard(array $ofertas, array $usuarios): void
    {
        if (! $this->db->tableExists('reserva') || $this->db->table('reserva')->countAll() > 0) {
            return;
        }
        $estReserva = [
            'reservada' => $this->estadoId('reserva', 'reservada'),
            'pendiente' => $this->estadoId('reserva', 'pendiente'),
            'completada' => $this->estadoId('reserva', 'completada'),
        ];
        $porCobrar = $this->estadoId('comision', 'por_cobrar');
        $cobrada = $this->estadoId('comision', 'cobrada');
        $palabras = ['arbol','rio','bosque','sendero','montana'];
        $i = 0;
        foreach (['reservada','reservada','completada','pendiente','completada'] as $k => $estCod) {
            $ofertaId = $ofertas[$k % count($ofertas)];
            $monto = 45000 + $k * 7000;
            $this->db->table('reserva')->insert([
                'codigo' => 'RBB' . str_pad((string) ($k + 1), 6, '0', STR_PAD_LEFT),
                'oferta_id' => $ofertaId, 'viajero_id' => $usuarios['viajero'], 'estado_id' => $estReserva[$estCod],
                'origen' => 'plataforma', 'codigo_confirmacion' => $palabras[$k % count($palabras)],
                'fecha_inicio' => date('Y-m-d', strtotime("+{$k} day")),
                'fecha_fin' => date('Y-m-d', strtotime('+' . ($k + 1) . ' day')), 'personas' => 2,
                'monto_total' => $monto, 'creado_en' => $this->ahora,
            ]);
            $reservaId = (int) $this->db->insertID();
            if ($estCod !== 'pendiente') {
                $this->db->table('comision')->insert([
                    'reserva_id' => $reservaId, 'estado_id' => ($k % 2 === 0 ? $porCobrar : $cobrada),
                    'monto_base' => $monto, 'porcentaje' => 10.00, 'monto_comision' => (int) round($monto * 0.10),
                    'registrado_por' => $usuarios['administradora'], 'registrado_en' => $this->ahora,
                ]);
            }
            $i++;
        }
    }
}
