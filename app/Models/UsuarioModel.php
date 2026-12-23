<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuario';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'rol_id', 'estado_id', 'nombre', 'apellidos', 'email', 'telefono', 'password_hash', 'google_id', 'facebook_id',
        'codigo_referido', 'referido_por',
        'intentos_fallidos', 'bloqueado_hasta', 'token_recuperacion', 'token_expira', 'creado_en',
        'sancion', 'sancion_motivo', 'sancion_hasta', 'calificacion',
    ];

    // Validacion en servidor
    protected $validationRules = [
        'nombre' => 'required|min_length[2]|max_length[100]',
        'email'  => 'required|valid_email|max_length[150]',
    ];

    public function porEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Cambia la contrasena verificando la actual. Devuelve un mensaje de error
     * (en espanol) o null si el cambio fue correcto. La nueva debe tener al
     * menos 8 caracteres, coincidir con la repeticion y ser distinta de la actual.
     */
    public function cambiarPassword(int $id, string $actual, string $nueva, string $repetir): ?string
    {
        $u = $this->find($id);
        if (! $u) {
            return 'No encontramos tu cuenta.';
        }
        if (empty($u['password_hash'])) {
            return 'Tu cuenta no tiene contraseña (inicias sesión con Google o Facebook).';
        }
        if (! password_verify($actual, $u['password_hash'])) {
            return 'La contraseña actual no es correcta.';
        }
        if (strlen($nueva) < 8) {
            return 'La nueva contraseña debe tener al menos 8 caracteres.';
        }
        if ($nueva !== $repetir) {
            return 'La confirmación no coincide con la nueva contraseña.';
        }
        if (password_verify($nueva, $u['password_hash'])) {
            return 'La nueva contraseña debe ser distinta de la actual.';
        }
        $this->update($id, ['password_hash' => password_hash($nueva, PASSWORD_DEFAULT)]);

        return null;
    }

    /** Usuario por su codigo de referido (o null). */
    public function porCodigoReferido(string $codigo): ?array
    {
        $codigo = strtoupper(trim($codigo));

        return $codigo === '' ? null : $this->where('codigo_referido', $codigo)->first();
    }

    /** Devuelve el codigo de referido del usuario, generandolo si aun no tiene. */
    public function asegurarCodigoReferido(int $id): ?string
    {
        $u = $this->find($id);
        if (! $u) {
            return null;
        }
        if (! empty($u['codigo_referido'])) {
            return $u['codigo_referido'];
        }
        do {
            $codigo = strtoupper(bin2hex(random_bytes(4))); // 8 caracteres
        } while ($this->where('codigo_referido', $codigo)->first() !== null);
        $this->update($id, ['codigo_referido' => $codigo]);

        return $codigo;
    }

    /** Cantidad de usuarios que llegaron por el enlace de este usuario. */
    public function totalReferidos(int $id): int
    {
        return $this->where('referido_por', $id)->countAllResults();
    }

    /** True si la administradora desactivo la cuenta. */
    public function estaInactiva(array $usuario): bool
    {
        $estado = $this->db->table('estado')->where('id', (int) $usuario['estado_id'])->get()->getRowArray();

        return ($estado['codigo'] ?? '') === 'inactivo';
    }

    public function porGoogleId(string $googleId): ?array
    {
        return $this->where('google_id', $googleId)->first();
    }

    public function porFacebookId(string $facebookId): ?array
    {
        return $facebookId === '' ? null : $this->where('facebook_id', $facebookId)->first();
    }

    /** Datos del usuario con el codigo de rol incluido. */
    public function conRol(int $id): ?array
    {
        return $this->db->table('usuario u')
            ->select('u.*, r.codigo AS rol')
            ->join('rol r', 'r.id = u.rol_id')
            ->where('u.id', $id)->get()->getRowArray();
    }

    public function rolId(string $codigo): ?int
    {
        $row = $this->db->table('rol')->where('codigo', $codigo)->get()->getRowArray();

        return isset($row['id']) ? (int) $row['id'] : null;
    }

    /**
     * True si el usuario $id es la unica administradora activa que queda.
     * Sirve para no dejar el sistema sin administradores: se usa antes de
     * cambiar su rol, desactivar o sancionar la cuenta.
     */
    public function esUltimoAdmin(int $id): bool
    {
        $u = $this->find($id);
        if (! $u) {
            return false;
        }
        $rolAdmin = $this->rolId('administradora');
        if ($rolAdmin === null || (int) $u['rol_id'] !== $rolAdmin) {
            return false;
        }
        $estadoActivo = $this->db->table('estado')
            ->where('entidad', 'usuario')->where('codigo', 'activo')
            ->get()->getRowArray();

        $otrosActivos = $this->db->table('usuario')
            ->where('rol_id', $rolAdmin)
            ->where('estado_id', (int) ($estadoActivo['id'] ?? 0))
            ->where('id !=', $id)
            ->countAllResults();

        return $otrosActivos === 0;
    }

    /** ¿Esta la cuenta bloqueada por intentos fallidos? */
    public function estaBloqueado(array $usuario): bool
    {
        return ! empty($usuario['bloqueado_hasta']) && strtotime($usuario['bloqueado_hasta']) > time();
    }

    public function registrarFallo(array $usuario): void
    {
        $intentos = (int) ($usuario['intentos_fallidos'] ?? 0) + 1;
        $datos = ['intentos_fallidos' => $intentos];
        if ($intentos >= 5) {
            $datos['bloqueado_hasta'] = date('Y-m-d H:i:s', time() + 900); // 15 min
            $datos['intentos_fallidos'] = 0;
        }
        $this->update($usuario['id'], $datos);
    }

    public function reiniciarIntentos(int $id): void
    {
        $this->update($id, ['intentos_fallidos' => 0, 'bloqueado_hasta' => null]);
    }
}
