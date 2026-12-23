<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EstadoModel;
use App\Models\UsuarioModel;
use Config\Database;

class Usuarios extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $usuarios = $db->table('usuario u')
            ->select('u.id, u.nombre, u.apellidos, u.email, u.telefono, r.codigo AS rol, e.codigo AS estado, u.sancion, u.sancion_motivo, u.sancion_hasta, u.calificacion')
            ->join('rol r', 'r.id = u.rol_id')
            ->join('estado e', 'e.id = u.estado_id')
            ->orderBy('u.creado_en', 'DESC')->get()->getResultArray();

        return view('admin/usuarios/index', [
            'titulo' => 'Usuarios y roles', 'encabezado' => 'Usuarios y roles', 'seccion' => 'usuarios',
            'usuarios' => $usuarios,
            'roles'    => $db->table('rol')->get()->getResultArray(),
        ]);
    }

    /**
     * Crea una cuenta nueva desde el panel (viajero o administradora). Las pymes
     * se crean con su perfil en "Pymes", no aqui. La clave temporal se muestra
     * una sola vez al admin para que la comparta.
     */
    public function crear()
    {
        $model       = new UsuarioModel();
        $estadoModel = new EstadoModel();

        $nombre   = trim((string) $this->request->getPost('nombre'));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $telefono = trim((string) $this->request->getPost('telefono'));
        $rolCod   = (string) $this->request->getPost('rol');

        if ($nombre === '' || mb_strlen($nombre) < 2) {
            return redirect()->back()->withInput()->with('error', 'El nombre es obligatorio.');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'El correo no es válido.');
        }
        if ($telefono !== '' && ! preg_match('/^[0-9+().\s-]{7,20}$/', $telefono)) {
            return redirect()->back()->withInput()->with('error', 'El teléfono solo puede tener números y los signos + ( ) - (7 a 20 dígitos).');
        }
        // Solo se permiten estos roles desde aqui (las pymes se crean en "Pymes").
        if (! in_array($rolCod, ['viajero', 'administradora'], true)) {
            return redirect()->back()->withInput()->with('error', 'Elige un rol válido (viajero o administradora).');
        }
        if ($model->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Ya existe una cuenta con ese correo.');
        }

        $temp = bin2hex(random_bytes(5));
        $model->insert([
            'rol_id'        => $model->rolId($rolCod),
            'estado_id'     => $estadoModel->id('usuario', 'activo'),
            'nombre'        => $nombre,
            'email'         => $email,
            'telefono'      => $telefono ?: null,
            'password_hash' => password_hash($temp, PASSWORD_DEFAULT),
            'creado_en'     => date('Y-m-d H:i:s'),
        ]);
        // La clave temporal NO se registra en el log (seguridad).
        log_message('info', 'Cuenta creada desde el panel: ' . $email);

        return redirect()->to(site_url('admin/usuarios'))
            ->with('exito', 'Cuenta creada para ' . $email . '. Clave temporal: ' . $temp . ' (compártela de forma segura; se muestra una sola vez).');
    }

    public function cambiarRol(int $id)
    {
        if ($id === usuario_id()) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'No puedes cambiar tu propio rol.');
        }

        $model = new UsuarioModel();
        $rolId = $model->rolId((string) $this->request->getPost('rol'));
        if ($rolId) {
            // No dejar el sistema sin administradores.
            if ($model->esUltimoAdmin($id) && $rolId !== $model->rolId('administradora')) {
                return redirect()->to(site_url('admin/usuarios'))->with('error', 'No puedes quitarle el rol al único administrador.');
            }
            $model->update($id, ['rol_id' => $rolId]);
        }

        return redirect()->to(site_url('admin/usuarios'))->with('exito', 'Rol actualizado.');
    }

    /** Activa/desactiva (nunca borra). */
    public function cambiarEstado(int $id)
    {
        if ($id === usuario_id()) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $model = new UsuarioModel();
        $estadoModel = new EstadoModel();
        $u = $model->find($id);
        if (! $u) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $actual = $estadoModel->find($u['estado_id']);
        $nuevo = ($actual['codigo'] ?? '') === 'activo' ? 'inactivo' : 'activo';
        if ($nuevo === 'inactivo' && $model->esUltimoAdmin($id)) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'No puedes desactivar al único administrador.');
        }
        $model->update($id, ['estado_id' => $estadoModel->id('usuario', $nuevo)]);

        return redirect()->to(site_url('admin/usuarios'))->with('exito', 'Cuenta ' . $nuevo . '.');
    }

    /** Calificacion (0-5) y sancion de la cuenta (ninguna|amonestada|suspendida|restringida). */
    public function sancionar(int $id)
    {
        $model = new UsuarioModel();
        if (! $model->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $sancion = (string) $this->request->getPost('sancion');
        if (! in_array($sancion, ['ninguna', 'amonestada', 'suspendida', 'restringida'], true)) {
            $sancion = 'ninguna';
        }
        // No bloquear el acceso del unico administrador (ni el propio).
        if (in_array($sancion, ['suspendida', 'restringida'], true)) {
            if ($id === usuario_id()) {
                return redirect()->to(site_url('admin/usuarios'))->with('error', 'No puedes sancionar tu propia cuenta.');
            }
            if ($model->esUltimoAdmin($id)) {
                return redirect()->to(site_url('admin/usuarios'))->with('error', 'No puedes sancionar al único administrador.');
            }
        }
        $cal = $this->request->getPost('calificacion');
        if ($cal !== '' && $cal !== null && (! is_numeric($cal) || (float) $cal < 0 || (float) $cal > 5)) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'La calificación debe estar entre 0 y 5.');
        }

        $sancionHasta = $sancion === 'ninguna' ? null : ($this->request->getPost('sancion_hasta') ?: null);
        if ($sancionHasta !== null && $sancionHasta < date('Y-m-d')) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'La fecha de término de la sanción no puede estar en el pasado.');
        }

        $model->update($id, [
            'sancion'        => $sancion,
            'sancion_motivo' => $sancion === 'ninguna' ? null : ($this->request->getPost('sancion_motivo') ?: null),
            'sancion_hasta'  => $sancionHasta,
            'calificacion'   => ($cal === '' || $cal === null) ? null : (float) $cal,
        ]);

        return redirect()->to(site_url('admin/usuarios'))->with('exito', 'Cuenta actualizada.');
    }
}
