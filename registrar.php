<?php
/**
 * Endpoint `registrar.php`
 * Recibe peticiones POST con campo 'Accion' y retorna JSON o HTML para listado.
 */
require_once __DIR__ . '/Modelo/conexion.php';
require_once __DIR__ . '/Modelo/Productos.php';

$accion = $_POST['Accion'] ?? null;
if (!$accion) {
    $accion = 'Listar';
}

switch ($accion) {
    case 'Listar':
        $buscar = $_POST['buscar'] ?? '';
        $db = DB::getInstance();
        if ($buscar !== '') {
            $param = '%'.$buscar.'%';
            $rows = $db->query("SELECT * FROM productos WHERE id LIKE :b OR producto LIKE :b OR precio LIKE :b ORDER BY id DESC", [':b' => $param]);
        } else {
            $rows = $db->query("SELECT * FROM productos ORDER BY id DESC");
        }
        foreach ($rows as $data) {
            echo "<tr>\n";
            echo "<td>" . htmlspecialchars($data['id']) . "</td>\n";
            echo "<td>" . htmlspecialchars($data['producto']) . "</td>\n";
            echo "<td>" . htmlspecialchars($data['precio']) . "</td>\n";
            echo "<td>" . htmlspecialchars($data['cantidad']) . "</td>\n";
            echo "<td>\n";
            echo "<button type='button' class='btn btn-success' onclick=Editar('" . $data['id'] . "')>Editar</button>\n";
            echo "<button type='button' class='btn btn-danger' onclick=Eliminar('" . $data['id'] . "')>Eliminar</button>\n";
            echo "</td>\n";
            echo "</tr>\n";
        }
        break;

    case 'Obtener':
    case 'Editar':
        header('Content-Type: application/json; charset=utf-8');
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(null);
            exit;
        }
        $prod = Producto::buscarPorId($id);
        if ($prod) {
            echo json_encode([
                'id' => $prod->id,
                'codigo' => $prod->codigo,
                'producto' => $prod->producto,
                'precio' => $prod->precio,
                'cantidad' => $prod->cantidad
            ]);
        } else {
            echo json_encode(null);
        }
        break;

    case 'Guardar':
        header('Content-Type: application/json; charset=utf-8');
        $data = [
            'codigo' => $_POST['codigo'] ?? null,
            'producto' => $_POST['producto'] ?? null,
            'precio' => $_POST['precio'] ?? null,
            'cantidad' => $_POST['cantidad'] ?? null,
        ];
        $prod = new Producto($data);
        try {
            if ($prod->guardar()) {
                echo json_encode(['success' => true, 'message' => 'Registrado', 'accion' => 'Guardar']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Errores de validación', 'accion' => 'Guardar', 'errors' => $prod->errors]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Excepción en el servidor', 'accion' => 'Guardar', 'errors' => ['exception' => $e->getMessage()]]);
        }
        break;

    case 'Modificar':
        header('Content-Type: application/json; charset=utf-8');
        $data = [
            'id' => $_POST['idp'] ?? null,
            'codigo' => $_POST['codigo'] ?? null,
            'producto' => $_POST['producto'] ?? null,
            'precio' => $_POST['precio'] ?? null,
            'cantidad' => $_POST['cantidad'] ?? null,
        ];
        $prod = new Producto($data);
        $prod->id = $data['id'];
        try {
            if ($prod->editar()) {
                echo json_encode(['success' => true, 'message' => 'Modificado', 'accion' => 'Modificar']);
            } else {
                $errs = $prod->errors ?: ['general' => 'No se modificó o registro no encontrado'];
                echo json_encode(['success' => false, 'message' => 'Error al modificar', 'accion' => 'Modificar', 'errors' => $errs]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Excepción en el servidor', 'accion' => 'Modificar', 'errors' => ['exception' => $e->getMessage()]]);
        }
        break;

    case 'Eliminar':
        header('Content-Type: application/json; charset=utf-8');
        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Id no especificado']);
            exit;
        }
        try {
            $db = DB::getInstance();
            $count = $db->updateSeguro("DELETE FROM productos WHERE id = :id", [':id' => $id]);
            if ($count > 0) {
                echo json_encode(['success' => true, 'message' => 'Eliminado']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se eliminó']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Excepción en el servidor', 'errors' => ['exception' => $e->getMessage()]]);
        }
        break;

    default:
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Accion desconocida']);
        break;
}

?>
