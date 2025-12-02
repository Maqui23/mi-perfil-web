<?php 
namespace App\Controllers;
use App\Models\UsuarioModel;
use CodeIgniter\Controller;

class Login extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function auth()
    {
        $session = session();
        $model = new UsuarioModel();
        $usuario = $this->request->getVar('usuario');
        $password = $this->request->getVar('password');
        
        $data = $model->where('usuario', $usuario)->first();
        
        if($data){
            // Verificamos contraseña
            if($data['password'] == $password){
                $ses_data = [
                    'id'       => $data['id'],
                    'nombre'   => $data['nombre'],
                    'rol'      => $data['rol'],
                    'logged_in'=> TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard'); // Si es correcto, entra
            }else{
                $session->setFlashdata('msg', 'Contraseña incorrecta');
                return redirect()->to('/login');
            }
        }else{
            $session->setFlashdata('msg', 'Usuario no encontrado');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }
}