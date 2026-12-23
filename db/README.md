# Base de datos BioTour

Aca va el **dump actualizado de la base** para que el equipo y el grupo B puedan
ver el esquema y los datos de ejemplo, e importarlos cuando quieran.

- **`script.sql`** — volcado completo (estructura + datos) de la base `biotour`,
  sacado con `mysqldump`. Trae `CREATE DATABASE IF NOT EXISTS biotour`, asi que al
  importarlo se arma todo solo.

> ⚠️ Son los mismos **datos de EJEMPLO** del proyecto (negocios, precios y ofertas
> de prueba). No son datos reales de clientes.

## Importar la base

Con XAMPP (o Laragon) prendido:

```bash
mysql -h 127.0.0.1 -u root < db/script.sql
```

O por phpMyAdmin: pestana **Importar** → eliges `db/script.sql` → **Continuar**.

## Actualizar el dump cuando haya cambios

Desde la raiz del proyecto, en PowerShell:

```powershell
./db/exportar.ps1
```

Eso vuelve a volcar la base sobre `db/script.sql`. Despues lo subes normal:

```powershell
git add db/script.sql ; git commit -m "Actualizar dump de la base" ; git push
```

El dump sale **sin la fecha** (`--skip-dump-date`) a proposito, asi el cambio en
Git muestra solo lo que de verdad cambio y no la hora de cada exportacion.
