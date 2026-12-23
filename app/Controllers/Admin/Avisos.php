<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ServicioPush;

/**
 * Centro de avisos push: la administradora manda una notificacion a las apps
 * de las pymes, de los viajeros o de ambos. Usa los dispositivos registrados
 * (tabla dispositivo_push) y el ServicioPush (Expo).
 */
class Avisos extends BaseController
{
    /** rol_id por audiencia. */
    private const ROLES = ['pyme' => 2, 'viajero' => 1];

    public function index()
    {
        return view('admin/avisos/index', [
            'titulo'     => 'Avisos push · BioTour Gestión',
            'encabezado' => 'Avisos push',
            'seccion'    => 'avisos',
            'conteos'    => $this->conteosPorRol(),
        ]);
    }

    public function enviar()
    {
        $audiencia = (string) $this->request->getPost('audiencia');
        $titulo    = trim((string) $this->request->getPost('titulo'));
        $cuerpo    = trim((string) $this->request->getPost('cuerpo'));

        if (! in_array($audiencia, ['pyme', 'viajero', 'todos'], true)) {
            return redirect()->back()->withInput()->with('error', 'Elige a quién enviar el aviso.');
        }
        if ($titulo === '' || $cuerpo === '') {
            return redirect()->back()->withInput()->with('error', 'El título y el mensaje son obligatorios.');
        }
        // Topes: las notificaciones push se cortan si son muy largas.
        if (mb_strlen($titulo) > 80) {
            return redirect()->back()->withInput()->with('error', 'El título no puede superar 80 caracteres.');
        }
        if (mb_strlen($cuerpo) > 180) {
            return redirect()->back()->withInput()->with('error', 'El mensaje no puede superar 180 caracteres.');
        }

        $roles    = $audiencia === 'todos' ? array_values(self::ROLES) : [self::ROLES[$audiencia]];
        $usuarios = $this->usuariosConDispositivo($roles);

        if ($usuarios === []) {
            return redirect()->to(site_url('admin/avisos'))
                ->with('error', 'No hay dispositivos registrados para esa audiencia todavia. El aviso no se envio.');
        }

        $push = new ServicioPush();
        foreach ($usuarios as $uid) {
            $push->enviarAUsuario($uid, $titulo, $cuerpo, ['tipo' => 'aviso']);
        }

        return redirect()->to(site_url('admin/avisos'))
            ->with('exito', 'Aviso enviado a ' . count($usuarios) . ' usuario(s) con la app instalada.');
    }

    /** @return array<string,int> dispositivos registrados por audiencia. */
    private function conteosPorRol(): array
    {
        $db = \Config\Database::connect();
        $f  = static fn (array $roles): int => (int) $db->table('dispositivo_push dp')
            ->join('usuario u', 'u.id = dp.usuario_id')
            ->whereIn('u.rol_id', $roles)->countAllResults();

        return [
            'pyme'    => $f([self::ROLES['pyme']]),
            'viajero' => $f([self::ROLES['viajero']]),
        ];
    }

    /**
     * Ids de usuario (distintos) con al menos un dispositivo, para los roles dados.
     *
     * @param list<int> $roles
     * @return list<int>
     */
    private function usuariosConDispositivo(array $roles): array
    {
        $filas = \Config\Database::connect()->table('dispositivo_push dp')
            ->select('DISTINCT dp.usuario_id', false)
            ->join('usuario u', 'u.id = dp.usuario_id')
            ->whereIn('u.rol_id', $roles)
            ->get()->getResultArray();

        return array_map(static fn ($f) => (int) $f['usuario_id'], $filas);
    }
}
