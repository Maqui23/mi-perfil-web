<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\ProductoModel;
use App\Models\ClienteModel;

class Ventas extends Controller
{
    // Listado de Ventas (Historial)
    public function index()
    {
        $session = session();
        if(!$session->get('logged_in')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        
        // Consulta SQL para traer datos del Cliente y Usuario junto con la Venta
        $builder = $db->table('ventas');
        $builder->select('ventas.id, ventas.fecha, ventas.total, clientes.nombre as cliente, usuarios.usuario as vendedor');
        $builder->join('clientes', 'clientes.id = ventas.id_cliente');
        $builder->join('usuarios', 'usuarios.id = ventas.id_usuario');
        $builder->orderBy('ventas.id', 'DESC');
        
        $data['ventas'] = $builder->get()->getResultArray();
        $data['usuario'] = $session->get('nombre');

        return view('ventas/index', $data);
    }
    // Mostrar formulario de nueva venta
    public function nueva()
    {
        $session = session();
        if(!$session->get('logged_in')) return redirect()->to('/login');

        $clienteModel = new ClienteModel();
        $productoModel = new ProductoModel();

        // Enviamos clientes y productos para que el usuario elija
        $data['clientes'] = $clienteModel->findAll();
        $data['productos'] = $productoModel->where('stock >', 0)->findAll(); // Solo productos con stock
        $data['usuario'] = $session->get('nombre');

        return view('ventas/nueva', $data);
    }

    // Guardar la venta completa
    public function guardar()
    {
        $session = session();
        $ventaModel = new VentaModel();
        $detalleModel = new DetalleVentaModel();
        $productoModel = new ProductoModel();

        // 1. Guardar la Cabecera de la Venta
        $datosVenta = [
            'id_cliente' => $this->request->getVar('id_cliente'),
            'id_usuario' => $session->get('id'),
            'total'      => $this->request->getVar('total_venta')
        ];
        
        $ventaModel->save($datosVenta);
        $idVenta = $ventaModel->getInsertID(); // Obtenemos el ID de la venta creada

        // 2. Guardar los Detalles (Productos)
        $productos_id = $this->request->getVar('producto_id'); // Array de IDs
        $cantidades   = $this->request->getVar('cantidad');   // Array de cantidades
        $precios      = $this->request->getVar('precio');     // Array de precios

        if($productos_id){
            for($i=0; $i < count($productos_id); $i++){
                $datosDetalle = [
                    'id_venta'    => $idVenta,
                    'id_producto' => $productos_id[$i],
                    'cantidad'    => $cantidades[$i],
                    'precio'      => $precios[$i],
                    'subtotal'    => $cantidades[$i] * $precios[$i]
                ];
                $detalleModel->save($datosDetalle);

                // 3. Descontar Stock
                $productoActual = $productoModel->find($productos_id[$i]);
                $nuevoStock = $productoActual['stock'] - $cantidades[$i];
                $productoModel->update($productos_id[$i], ['stock' => $nuevoStock]);
            }
        }

        return redirect()->to('/dashboard');
    }
    // FUNCIÓN AJAX: Devuelve el precio de un producto específico
    public function obtener_precio_ajax()
    {
        $id = $this->request->getVar('id_producto');
        $productoModel = new ProductoModel();
        
        $producto = $productoModel->find($id);
        
        if($producto){
            // Devolvemos respuesta en formato JSON (Requisito AJAX)
            return $this->response->setJSON(['precio' => $producto['precio_venta']]);
        } else {
            return $this->response->setJSON(['precio' => 0]);
        }
    }
    // VER DETALLE DE UNA VENTA
    public function detalle($id)
    {
        $session = session();
        if(!$session->get('logged_in')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        
        // 1. Datos de la Cabecera (Cliente, Fecha, Total)
        $builder = $db->table('ventas');
        $builder->select('ventas.*, clientes.nombre as cliente, clientes.documento, usuarios.usuario as vendedor');
        $builder->join('clientes', 'clientes.id = ventas.id_cliente');
        $builder->join('usuarios', 'usuarios.id = ventas.id_usuario');
        $builder->where('ventas.id', $id);
        $venta = $builder->get()->getRowArray();

        // 2. Datos del Detalle (Productos comprados)
        $builderDetalle = $db->table('detalle_venta');
        $builderDetalle->select('detalle_venta.*, productos.nombre, productos.codigo');
        $builderDetalle->join('productos', 'productos.id = detalle_venta.id_producto');
        $builderDetalle->where('detalle_venta.id_venta', $id);
        $detalles = $builderDetalle->get()->getResultArray();

        $data['venta'] = $venta;
        $data['detalles'] = $detalles;
        $data['usuario'] = $session->get('nombre');

        return view('ventas/detalle', $data);
    }
}