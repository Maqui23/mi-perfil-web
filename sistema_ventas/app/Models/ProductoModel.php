<?php 
namespace App\Models;
use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['codigo', 'nombre', 'precio_compra', 'precio_venta', 'stock'];
    protected $returnType     = 'array';
}