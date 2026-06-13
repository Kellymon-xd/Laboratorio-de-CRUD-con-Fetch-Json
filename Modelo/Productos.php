<?php
/**
 * Clase Producto
 * Responsabilidades:
 *  - validar datos de entrada (cliente/servidor)
 *  - guardar y editar registros en la tabla `productos`
 *  - buscar por id
 */
require_once __DIR__ . '/conexion.php';

class Producto {
    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;
    public $errors = [];

    public function __construct($data = []){
        foreach ($data as $k => $v) {
            if (property_exists($this, $k)) {
                $this->$k = $v;
            }
        }
        // limpieza básica
        $this->producto = isset($this->producto) ? trim($this->producto) : $this->producto;
        $this->codigo = isset($this->codigo) ? trim($this->codigo) : $this->codigo;
    }

    /**
     * Valida los campos requeridos y reglas adicionales.
     * - producto: requerido
     * - precio: numérico y >= 0
     * - cantidad: entero numérico y >= 0
     * - codigo: opcional, si se provee debe ser único (salvo cuando se edita el mismo registro)
     */
    public function validar(){
        $this->errors = [];
        if (empty($this->producto)) {
            $this->errors['producto'] = 'Producto es requerido';
        }

        if ($this->precio === '' || !is_numeric($this->precio) || $this->precio < 0) {
            $this->errors['precio'] = 'Precio inválido';
        }

        if ($this->cantidad === '' || !is_numeric($this->cantidad) || (int)$this->cantidad < 0) {
            $this->errors['cantidad'] = 'Cantidad inválida';
        }

        // Validación de código único si se proporciona
        if (!empty($this->codigo)) {
            try {
                $db = DB::getInstance();
                $res = $db->query("SELECT id FROM productos WHERE codigo = :codigo LIMIT 1", [':codigo' => $this->codigo]);
                if ($res && count($res) > 0) {
                    $foundId = $res[0]['id'];
                    // si es creación (sin id) o encontro otro id distinto al actual, es duplicado
                    if (empty($this->id) || $foundId != $this->id) {
                        $this->errors['codigo'] = 'Código ya existe';
                    }
                }
            } catch (Exception $e) {
                $this->errors['general'] = 'Error al validar código: ' . $e->getMessage();
            }
        }

        return empty($this->errors);
    }

    public function guardar(){
        if (!$this->validar()) return false;
        $db = DB::getInstance();
        // Si no se proporciona codigo, asumimos que la BD autoincrementa ese campo
        if (empty($this->codigo)) {
            $sql = "INSERT INTO productos (producto, precio, cantidad) VALUES (:producto, :precio, :cantidad)";
            $params = [
                ':producto' => $this->producto,
                ':precio' => $this->precio,
                ':cantidad' => $this->cantidad
            ];
        } else {
            $sql = "INSERT INTO productos (codigo, producto, precio, cantidad) VALUES (:codigo, :producto, :precio, :cantidad)";
            $params = [
                ':codigo' => $this->codigo,
                ':producto' => $this->producto,
                ':precio' => $this->precio,
                ':cantidad' => $this->cantidad
            ];
        }
        $id = $db->insertSeguro($sql, $params);
        $this->id = $id;
        return true;
    }

    public function editar(){
        if (!$this->validar()) return false;
        $db = DB::getInstance();
        $sql = "UPDATE productos SET codigo = :codigo, producto = :producto, precio = :precio, cantidad = :cantidad WHERE id = :id";
        $params = [
            ':codigo' => $this->codigo,
            ':producto' => $this->producto,
            ':precio' => $this->precio,
            ':cantidad' => $this->cantidad,
            ':id' => $this->id
        ];
        $count = $db->updateSeguro($sql, $params);
        return $count > 0;
    }

    public static function buscarPorId($id){
        $db = DB::getInstance();
        $res = $db->query("SELECT * FROM productos WHERE id = :id", [':id' => $id]);
        if ($res && count($res) > 0) {
            return new Producto($res[0]);
        }
        return null;
    }

    public static function buscar($id){
        return self::buscarPorId($id);
    }
}

?>
