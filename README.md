# BioTour · Portal Publico + Gestion BioTour

Plataforma de turismo de la **Provincia del Biobio** (piloto en **Santa Barbara**).
Proyecto academico INACAP — **Proyecto Integrado (TIHV43)**. Cliente real: **BioTour**
(fundadora Catalina Carrasco).

Este repositorio cubre **nuestro modulo**: el **Portal Publico** (catalogo, busqueda, fichas,
registro/login, cuenta del viajero) y la **Gestion BioTour** (panel de administracion, instalable
como app / PWA). El modulo de **Reserva** lo desarrolla otro grupo; aqui se deja el contrato de
integracion (ver `docs/INTEGRACION.md`).

> ⚠️ Todos los negocios, precios y textos de oferta son **datos de EJEMPLO** marcados en los
> seeders. No son datos reales.

---

## Stack

- **PHP 8.2+** (probado en 8.5) · **CodeIgniter 4.7**
- **MySQL / MariaDB de XAMPP** en desarrollo (se ve en **phpMyAdmin**) · **SQLite en memoria** solo para las pruebas
- **Bootstrap 5.3** compilado con **Sass** · **Lucide** (iconos) · **Font Awesome brands** (redes)
- **Chart.js** (graficos) · **Leaflet + OpenStreetMap** (mapas) — todo **local, sin CDN**
- Google OAuth 2.0 (`league/oauth2-google`), opcional

## Diseno y accesibilidad

- **Marca oficial (brandboard Agencia Maun):** tipografias **Quicksand** (cuerpos) y **Oswald**
  (titulos, condensada) autoalojadas, y **paleta natural** del Biobio (verde nativo `#4d6d48`,
  verde musgo `#212c02`, verde pastizal `#d7cc63`, naranjo amanecer `#ed832b`/`#e75838`, cielo
  `#7bacca`, terracota `#6b372c`, luz de amanecer `#fcfdde`).
  *(Oswald sustituye a "Roc Grotesk Compressed", que es comercial.)*
- **Logo oficial real** (archivos entregados por el equipo): wordmark BIOTOUR con la montaña en
  la "O", recortado y a tamano web en `public/assets/img/logo-biotour-verde.png` (cabecera),
  `logo-biotour-blanco.png` y `logo-biotour-full-blanco.png` (pie y panel, fondo transparente).
- **Interfaz "Liquid Glass" mas llamativa:** superficies de vidrio, fondo mesh, hero inmersivo con
  titulo condensado y acentos en naranjo amanecer; panel admin con barra lateral verde de marca,
  item activo naranjo y KPIs con franja de color.
- **Aviso destacado del portal gestionable desde el panel** (`/admin/parametros`): texto, enlace y
  visibilidad; **apagado por defecto**.
- **Widget de accesibilidad** integrado (abajo a la izquierda), 100% local sin CDN: agrandar/
  achicar letra, alto contraste, fuente legible, resaltar enlaces, reducir movimiento y **lector
  por voz** (Web Speech API). Recuerda las preferencias del usuario.
- Tipografia fluida que se ve a tamano normal en 1080p y escala en TV (xxxl/tv). Lighthouse
  accesibilidad **100**, buenas practicas **100**.

---

## Instalacion paso a paso

### Requisitos
- PHP 8.2+ con extensiones: `intl`, `mbstring`, `curl`, `gd`, `sqlite3` (dev) y `mysqli`/`pdo_mysql` (prod)
- Composer 2.x · Node.js 18+ y npm

### 1. Dependencias
```bash
composer install
npm install
```

### 2. Variables de entorno
```bash
cp .env.example .env
```
El proyecto usa la **base MySQL/MariaDB de XAMPP**. Valores por defecto (ya configurados
en `.env` y `app/Config/Database.php`): base `biotour`, usuario `root`, **sin contrasena**.
Si tu `root` de MySQL tiene contrasena, ponla en `database.default.password` dentro de `.env`.

### 2.1. Crear la base en XAMPP
Inicia **Apache** y **MySQL** desde el panel de XAMPP y crea la base una vez (en phpMyAdmin
o por consola):
```sql
CREATE DATABASE biotour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
> Las **pruebas** (`phpunit`) usan **SQLite en memoria**: no tocan tu base de XAMPP.

### 3. Front-end (CSS + assets locales)
```bash
npm run build          # copia vendor a public/assets/vendor + compila el CSS
node scripts/descargar-fuentes.mjs   # (opcional) descarga las fuentes autoalojadas
php scripts/generar-iconos-pwa.php   # genera los iconos PNG de la PWA
```
Durante el desarrollo del CSS: `npm run watch:css`.

### 4. Base de datos (migraciones + datos de ejemplo)
```bash
php spark migrate --all
php spark db:seed BiotourSeeder
```
Para recrear todo desde cero (borra y vuelve a crear las tablas):
```bash
php spark migrate:refresh
php spark db:seed BiotourSeeder
```
**Atajo:** en vez de migrar + sembrar, puedes importar el dump ya armado
(`db/script.sql`) directo en MySQL. Ver `db/README.md`. Util para que el grupo B
y los companeros tengan la misma base sin correr spark.

### 5. Levantar el sitio
```bash
php spark serve
```
Portal: http://localhost:8080/ · Panel: http://localhost:8080/admin

---

## Cuentas de prueba

| Rol | Correo | Contrasena |
|---|---|---|
| Administradora | `admin@biotour.cl` | `Biotour.2026` |
| Pyme | `pyme@biotour.cl` | `Biotour.2026` |
| Viajero | `viajero@biotour.cl` | `Biotour.2026` |

El panel de administracion se ingresa en **`/admin/login`**.

---

## Pruebas

```bash
php vendor/bin/phpunit
```
Cubren: filtros de rol, busqueda, reglas de imagenes (solo registrados), ocultamiento de
datos de contacto, y el gateway de reserva. Usan SQLite en memoria (migra + siembra solo).

---

## PWA del panel (`/admin`)

Solo el panel es instalable (el portal publico **no**). En Chrome/Edge/Android aparece el boton
**"Instalar app"**; en iPhone/iPad hay una guia "Compartir → Agregar a pantalla de inicio".

- La instalacion exige **HTTPS** (en local sirve `localhost`). Para probar en un telefono real:
  usa un tunel HTTPS temporal, por ejemplo:
  ```bash
  # con cloudflared (ejemplo)
  cloudflared tunnel --url http://localhost:8080
  # o con ngrok
  ngrok http 8080
  ```
  Abre la URL https del tunel + `/admin` en el telefono e instala.
- El service worker cachea **solo recursos estaticos** y una pagina **sin conexion**; nunca
  HTML autenticado, datos de pymes, cuentas bancarias ni comprobantes.
- Interruptor `biotour.pwaPublica=false` reservado por si mas adelante se aprueba instalar
  tambien el portal publico (hoy apagado).

---

## Despliegue (VPS Linux, lo administra el docente)

- Document root = carpeta `public/`.
- `composer install --no-dev`, `npm run build`, `.env` con MySQL y `CI_ENVIRONMENT = production`.
- `php spark migrate --all` (y `db:seed` si se quieren datos de ejemplo).
- HTTPS obligatorio para la PWA; el filtro de cabeceras activa HSTS en produccion.

---

## Modelo de cuentas y novedades

- **Perfiles en tablas separadas (requisito del docente):** la tabla `usuario` guarda la
  **cuenta/credenciales** (email, contrasena, rol, estado) y cada tipo tiene su **perfil 1:1**:
  `viajero`, `pyme` y `administrador`. Asi quedan separados sin duplicar el login.
- **Planes para pymes** (`plan` + `plan_beneficio`): membresias de emprendimientos (Emprende /
  Crece / Socio BioTour). Pagina publica `/planes` (CTA por WhatsApp) y gestion en `/admin/planes`.
  **Provisional** (en revision con BioTour).
- **Cupones** (`cupon` + `cupon_uso`): CRUD en `/admin/cupones`, validacion por monto/vigencia/
  usos/oferta (ver `App\Models\CuponModel::validar`).
- **Cuentas bancarias en stand by (tema legal):** la cuenta **no se expone** en el sitio. La
  forma de cobro la coordina la pyme por mensaje; la plataforma entrega una **palabra clave de
  confirmacion** por reserva (`reserva.codigo_confirmacion`, estilo "codigo de entrega").
- **Terminos anti-evasion:** clausula para que las pymes no cierren por fuera (no dar contacto ni
  pedir el telefono del viajero para evitar la comision), enmarcada en la ley chilena (Ley 19.496,
  19.628, 21.719, DL 211) e internacional. Ver `app/Views/portal/paginas/terminos.php`.
- **Banners en stand by:** no se muestran en el portal (`Config\Biotour::$bannersActivos = false`).
- **Reglas de reserva:** `plazo_pago_horas = 2` y `cooldown_pyme_horas = 5` (volver a reservar con
  la misma pyme), editables en `/admin/parametros`.
- **Notificacion llamativa** (aviso del portal, descartable), **sugerencias de lugares** segun los
  intereses del viajero, y **recomendaciones cerca** en la ficha (experiencias / gastronomia de la
  misma comuna).
- **Multi-idioma:** selector en la cabecera. Idiomas: Español, English, Português, Nederlands,
  中文 (chino) y Andalûh (andaluz). Mecanismo CI4 (`lang()`, `app/Language/<locale>/App.php`);
  el idioma se guarda en sesion (`/idioma/<codigo>`). **Traducido el "chrome"** (menu, pie,
  botones, aviso, hero); el contenido de paginas/ofertas queda pendiente de traducir.

## Estructura

```
app/
  Config/            Routes, Filters, Services, Biotour (config propia)
  Controllers/Portal/  Home, Busqueda, Ficha, Listado, Auth, Cuenta, Favoritos, Planifica, Paginas, Media, Reserva(stub)
  Controllers/Admin/   Dashboard, Pymes, Ofertas, Media, Cambios, Resenas, Banners, Cupones, Planes, Usuarios, Catalogos, Comisiones, Parametros, Contenido, Auth, Pwa
  Models/            un modelo por tabla
  Filters/           Autenticacion, Rol, CabecerasSeguras
  Libraries/         Gateways/ (interfaz + fake), Imagenes/ (WebP + miniatura difuminada), Auditor
  Database/{Migrations,Seeds}
  Helpers/           sesion, formato
  Views/             layouts/ components/ portal/ admin/ errors/
public/assets/       css, js, img, fonts, vendor, pwa
resources/scss/      tokens, base, utilidades, componentes, admin
docs/                PLAN, TODO, INTEGRACION, CAMBIOS_BD, qa/
scripts/             copiar-vendor, descargar-fuentes, generar-iconos-pwa
db/                  script.sql (dump de la base) + exportar.ps1 + README
```

---

## Estado de la entrega (MoSCoW del encargo)

**Listo y verificado (Must):** base tecnica, sistema de diseno responsivo (xxxl/tv, scrollbar
propio), migraciones + seeders desde cero, home replicando el mockup, busqueda con filtros/orden/
paginacion, ficha con mapa y reglas de imagenes/contacto, favoritos, autenticacion (registro con
consentimiento, login con rate limiting, recuperacion, Google OAuth), panel admin con todas las
pantallas Must (dashboard, pymes, ofertas, multimedia, solicitudes de cambio, usuarios, catalogos,
comisiones + CSV, parametros), **PWA del panel** (manifest, service worker, offline,
boton instalar + guia iOS), gateway de reserva (interfaz + fake), pruebas PHPUnit en verde.
**Integraciones nuevas:** SEO (sitemap.xml + JSON-LD), comparador de experiencias, bloqueo de
fechas ocupadas en la reserva, comprobante imprimible y "Anadir a Google Calendar", correo
transaccional (patron graceful, se activa con SMTP en `.env`), y exportacion de estadisticas en
**Excel con diseno** y **reporte visual (PDF)**. GA4 y Google Maps se activan por clave en `.env`.

**Parcial / como base (Should/Could):** resenas y banners (CRUD basico; las resenas dependen de
reservas del otro modulo), editor de contenido blog/rutas/eventos (basico; el portal muestra
"Proximamente" si no hay publicaciones), "cerca de mi" (Haversine; requiere funciones trig. del
motor), reordenar multimedia por arrastre (backend listo, UI basica).

**Supuestos y pendientes:** ver `docs/TODO.md`. Lo mas relevante:
- Reemplazar el logo SVG recreado por el archivo oficial y regenerar los iconos PNG de la PWA.
- Confirmar plazos, porcentaje de comision y textos legales con Catalina.
- Re-ejecutar Lighthouse de rendimiento en el VPS de entrega (Apache/nginx + gzip + OPcache);
  en el servidor de desarrollo el rendimiento esta limitado por falta de compresion. Accesibilidad
  **100** y buenas practicas **100** ya superan la meta (ver `docs/qa/`).

Ver `docs/qa/` para capturas y verificaciones, y `docs/INTEGRACION.md` para conectar el modulo
de Reserva del otro grupo.
# biotour_chile
