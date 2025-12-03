<?php 
namespace App\Controllers;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $session = session();
        
        // VERIFICAR SI HAY SESIÓN (Seguridad)
        if(!$session->get('logged_in')){
            return redirect()->to('/login');
        }

        // Datos para la vista
        $data = [
            'titulo' => 'Panel Principal',
            'usuario' => $session->get('nombre')
        ];

        echo view('dashboard', $data);
    }
}