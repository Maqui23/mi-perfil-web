<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\UsuarioModel;

class Usuarios extends Controller
{
    // 1. Mostrar el formulario de cambio de contraseña
    public function password()
    {
        $session = session();
        if(!$session->get('logged_in')) return redirect()->to('/login');

        $data['usuario'] = $session->get('nombre');
        return view('usuarios/password', $data);
    }

    // 2. Procesar el cambio
    public function actualizar_password()
    {
        $session = session();
        $model = new UsuarioModel();
        $idUsuario = $session->get('id');

        $passActual = $this->request->getVar('pass_actual');
        $passNuevo  = $this->request->getVar('pass_nuevo');

        // Buscamos al usuario en la BD para ver si su contraseña actual es correcta
        $usuario = $model->find($idUsuario);

        if($usuario['password'] == $passActual){
            // Si coincide, actualizamos con la nueva
            $model->update($idUsuario, ['password' => $passNuevo]);
            
            // Mandamos mensaje de éxito
            return redirect()->to('/dashboard')->with('msg', '¡Contraseña actualizada correctamente!');
        } else {
            // Si la contraseña actual no coincide
            return redirect()->to('/usuarios/password')->with('error', 'La contraseña actual no es correcta.');
        }
    }
}