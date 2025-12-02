<?php 
namespace App\Controllers;
use App\Models\ClienteModel;
use CodeIgniter\Controller;

class Clientes extends Controller
{
    public function index()
    {
        $session = session();
        if(!$session->get('logged_in')) return redirect()->to('/login');

        $model = new ClienteModel();
        $data['clientes'] = $model->findAll();
        $data['usuario'] = $session->get('nombre');

        return view('clientes/index', $data);
    }

    public function guardar()
    {
        $model = new ClienteModel();
        $datos = [
            'nombre' => $this->request->getVar('nombre'),
            'documento' => $this->request->getVar('documento'),
            'telefono' => $this->request->getVar('telefono'),
            'direccion' => $this->request->getVar('direccion'),
        ];
        
        $id = $this->request->getVar('id');
        if($id){
            $model->update($id, $datos);
        } else {
            $model->save($datos);
        }
        
        return redirect()->to('/clientes');
    }

    public function eliminar($id = null)
    {
        $model = new ClienteModel();
        $model->delete($id);
        return redirect()->to('/clientes');
    }
}