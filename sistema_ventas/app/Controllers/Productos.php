<?php 
namespace App\Controllers;
use App\Models\ProductoModel;
use CodeIgniter\Controller;

class Productos extends Controller
{
    public function index()
    {
        $session = session();
        if(!$session->get('logged_in')) return redirect()->to('/login');

        $model = new ProductoModel();
        $data['productos'] = $model->findAll();
        $data['usuario'] = $session->get('nombre'); // Para el menú

        return view('productos/index', $data);
    }

    public function guardar()
    {
        $model = new ProductoModel();
        $datos = [
            'codigo' => $this->request->getVar('codigo'),
            'nombre' => $this->request->getVar('nombre'),
            'precio_compra' => $this->request->getVar('precio_compra'),
            'precio_venta' => $this->request->getVar('precio_venta'),
            'stock' => $this->request->getVar('stock'),
        ];
        
        // Si viene ID, es una edición; si no, es nuevo
        $id = $this->request->getVar('id');
        if($id){
            $model->update($id, $datos);
        } else {
            $model->save($datos);
        }
        
        return redirect()->to('/productos');
    }

    public function eliminar($id = null)
    {
        $model = new ProductoModel();
        $model->delete($id);
        return redirect()->to('/productos');
    }
}