<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Jwt extends BaseConfig
{

    public string $secret = 'cambia-este-secreto-en-el-.env';

    public string $alg = 'HS256';

    public string $issuer   = 'biotour-api';
    public string $audience = 'biotour-app';

    public int $accessTtl = 900;

    public int $refreshTtl = 2592000;

    public int $leeway = 10;

    public array $rolesApp = ['viajero', 'pyme'];
}
