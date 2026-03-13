<?php
require_once 'config/conexion.php';

class Promocion {
    private $conn;
    private $table = 'promociones';

    public $id_promocion;
    public $id_hotel;
    public $nombre;
    public $descripcion;
    public $descuento_porcentaje;
    public $fecha_inicio;
    public $fecha_fin;
    public $codigo_promocion;
    public $activo;

    public function __construct() {
        $this->conn = obtenerConexion();
    }

    // ============================================
    // OPERACIONES CRUD BÁSICAS
    // ============================================

    /**
     * Crear una nueva promoción
     * @return int|false ID de la promoción creada o false si falla
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (id_hotel, nombre, descripcion, descuento_porcentaje, fecha_inicio, fecha_fin, codigo_promocion) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("issssss", 
            $this->id_hotel, 
            $this->nombre, 
            $this->descripcion, 
            $this->descuento_porcentaje, 
            $this->fecha_inicio, 
            $this->fecha_fin, 
            $this->codigo_promocion
        );
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }

    /**
     * Obtener todas las promociones con filtros y paginación
     * @param int|null $id_hotel Filtrar por hotel específico
     * @param bool|null $activo Filtrar por estado (true=activos, false=inactivos, null=todos)
     * @param int|null $limit Límite de resultados
     * @param int $offset Desplazamiento para paginación
     * @return array Lista de promociones
     */
    public function getAll($id_hotel = null, $activo = null, $limit = null, $offset = 0) {
        $query = "SELECT p.*, h.nombre as nombre_hotel 
                  FROM " . $this->table . " p
                  JOIN hoteles h ON p.id_hotel = h.id_hotel";
        
        $where = [];
        $params = [];
        $types = "";

        // Filtro por hotel
        if ($id_hotel) {
            $where[] = "p.id_hotel = ?";
            $params[] = $id_hotel;
            $types .= "i";
        }

        // Filtro por estado (activo/inactivo)
        if ($activo !== null) {
            $where[] = "p.activo = ?";
            $params[] = $activo ? 1 : 0;
            $types .= "i";
        }

        // Construir WHERE
        if (!empty($where)) {
            $query .= " WHERE " . implode(" AND ", $where);
        }

        // Ordenamiento
        $query .= " ORDER BY p.fecha_inicio DESC";
        
        // Paginación
        if ($limit) {
            $query .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            $types .= "ii";
        }

        $stmt = $this->conn->prepare($query);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $promociones = [];
        while ($row = $result->fetch_assoc()) {
            $promociones[] = $row;
        }
        
        return $promociones;
    }

    /**
     * Obtener una promoción por su ID
     * @param int $id ID de la promoción
     * @return array|null Datos de la promoción o null si no existe
     */
    public function getById($id) {
        $query = "SELECT p.*, h.nombre as nombre_hotel 
                  FROM " . $this->table . " p
                  JOIN hoteles h ON p.id_hotel = h.id_hotel 
                  WHERE p.id_promocion = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    /**
     * Actualizar una promoción existente
     * @return bool True si se actualizó correctamente
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET nombre = ?, descripcion = ?, descuento_porcentaje = ?, 
                      fecha_inicio = ?, fecha_fin = ?, codigo_promocion = ?
                  WHERE id_promocion = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssssi", 
            $this->nombre, 
            $this->descripcion, 
            $this->descuento_porcentaje, 
            $this->fecha_inicio, 
            $this->fecha_fin, 
            $this->codigo_promocion,
            $this->id_promocion
        );
        
        return $stmt->execute();
    }

    /**
     * Eliminación lógica (desactivar)
     * @param int $id ID de la promoción
     * @return bool True si se desactivó correctamente
     */
    public function delete($id) {
        $query = "UPDATE " . $this->table . " SET activo = 0 WHERE id_promocion = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Restaurar promoción (activar)
     * @param int $id ID de la promoción
     * @return bool True si se activó correctamente
     */
    public function restore($id) {
        $query = "UPDATE " . $this->table . " SET activo = 1 WHERE id_promocion = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ============================================
    // MÉTODOS DE VALIDACIÓN Y UTILIDADES
    // ============================================

    /**
     * Contar promociones para paginación
     * @param int|null $id_hotel Filtrar por hotel
     * @param bool|null $activo Filtrar por estado
     * @return int Total de promociones
     */
    public function getCount($id_hotel = null, $activo = null) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " p";
        
        $where = [];
        $params = [];
        $types = "";

        if ($id_hotel) {
            $where[] = "p.id_hotel = ?";
            $params[] = $id_hotel;
            $types .= "i";
        }

        if ($activo !== null) {
            $where[] = "p.activo = ?";
            $params[] = $activo ? 1 : 0;
            $types .= "i";
        }

        if (!empty($where)) {
            $query .= " WHERE " . implode(" AND ", $where);
        }

        $stmt = $this->conn->prepare($query);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return (int)$row['total'];
    }

    /**
     * Validar si un código de promoción ya existe
     * @param string $codigo Código a verificar
     * @param int|null $excluir_id ID a excluir de la verificación (para updates)
     * @return bool True si el código ya existe
     */
    public function codigoExiste($codigo, $excluir_id = null) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE codigo_promocion = ?";
        $params = [$codigo];
        $types = "s";

        if ($excluir_id) {
            $query .= " AND id_promocion != ?";
            $params[] = $excluir_id;
            $types .= "i";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'] > 0;
    }

    /**
     * Obtener promociones activas para un hotel en una fecha específica
     * @param int $id_hotel ID del hotel
     * @param string|null $fecha Fecha a verificar (YYYY-MM-DD), por defecto hoy
     * @return array Lista de promociones activas
     */
    public function getActivasByHotel($id_hotel, $fecha = null) {
        if (!$fecha) {
            $fecha = date('Y-m-d');
        }

        $query = "SELECT * FROM " . $this->table . " 
                  WHERE id_hotel = ? 
                  AND activo = 1 
                  AND fecha_inicio <= ? 
                  AND fecha_fin >= ?
                  ORDER BY descuento_porcentaje DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iss", $id_hotel, $fecha, $fecha);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $promociones = [];
        while ($row = $result->fetch_assoc()) {
            $promociones[] = $row;
        }
        
        return $promociones;
    }

    /**
     * Obtener promoción por código y hotel (válida en fecha actual)
     * @param string $codigo Código de promoción
     * @param int $id_hotel ID del hotel
     * @return array|null Promoción encontrada o null
     */
    public function getByCodigoAndHotel($codigo, $id_hotel) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE codigo_promocion = ? 
                  AND id_hotel = ? 
                  AND activo = 1 
                  AND fecha_inicio <= CURDATE() 
                  AND fecha_fin >= CURDATE()
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $codigo, $id_hotel);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    /**
     * Obtener promociones próximas a vencer
     * @param int $id_hotel ID del hotel
     * @param int $dias Días para considerar próximo a vencer
     * @return array Lista de promociones próximas a vencer
     */
    public function getProximasAVencer($id_hotel = null, $dias = 7) {
        $query = "SELECT p.*, h.nombre as nombre_hotel,
                  DATEDIFF(p.fecha_fin, CURDATE()) as dias_restantes
                  FROM " . $this->table . " p
                  JOIN hoteles h ON p.id_hotel = h.id_hotel
                  WHERE p.activo = 1 
                  AND p.fecha_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)";
        
        $params = [$dias];
        $types = "i";

        if ($id_hotel) {
            $query .= " AND p.id_hotel = ?";
            $params[] = $id_hotel;
            $types .= "i";
        }

        $query .= " ORDER BY p.fecha_fin ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $promociones = [];
        while ($row = $result->fetch_assoc()) {
            $promociones[] = $row;
        }
        
        return $promociones;
    }

    /**
     * Obtener estadísticas de promociones por hotel
     * @param int|null $id_hotel ID del hotel (null para todos)
     * @return array Estadísticas
     */
    public function getEstadisticas($id_hotel = null) {
        $query = "SELECT 
                    COUNT(*) as total_promociones,
                    SUM(CASE WHEN activo = 1 AND fecha_inicio <= CURDATE() AND fecha_fin >= CURDATE() THEN 1 ELSE 0 END) as activas,
                    SUM(CASE WHEN activo = 1 AND fecha_fin < CURDATE() THEN 1 ELSE 0 END) as vencidas,
                    SUM(CASE WHEN activo = 0 THEN 1 ELSE 0 END) as inactivas,
                    AVG(descuento_porcentaje) as descuento_promedio,
                    MAX(descuento_porcentaje) as descuento_maximo
                  FROM " . $this->table;
        
        $params = [];
        $types = "";

        if ($id_hotel) {
            $query .= " WHERE id_hotel = ?";
            $params[] = $id_hotel;
            $types .= "i";
        }

        $stmt = $this->conn->prepare($query);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    /**
     * Buscar promociones por término
     * @param string $termino Término de búsqueda
     * @param int|null $id_hotel ID del hotel (opcional)
     * @return array Resultados de la búsqueda
     */
    public function buscar($termino, $id_hotel = null) {
        $termino = "%" . $termino . "%";
        
        $query = "SELECT p.*, h.nombre as nombre_hotel 
                  FROM " . $this->table . " p
                  JOIN hoteles h ON p.id_hotel = h.id_hotel
                  WHERE (p.nombre LIKE ? OR p.codigo_promocion LIKE ? OR p.descripcion LIKE ?)";
        
        $params = [$termino, $termino, $termino];
        $types = "sss";

        if ($id_hotel) {
            $query .= " AND p.id_hotel = ?";
            $params[] = $id_hotel;
            $types .= "i";
        }

        $query .= " ORDER BY p.fecha_inicio DESC LIMIT 50";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $promociones = [];
        while ($row = $result->fetch_assoc()) {
            $promociones[] = $row;
        }
        
        return $promociones;
    }

    /**
     * Verificar si una promoción es válida para una fecha específica
     * @param int $id_promocion ID de la promoción
     * @param string $fecha Fecha a verificar
     * @return bool True si es válida
     */
    public function esValidaEnFecha($id_promocion, $fecha) {
        $query = "SELECT COUNT(*) as valida FROM " . $this->table . " 
                  WHERE id_promocion = ? 
                  AND activo = 1 
                  AND fecha_inicio <= ? 
                  AND fecha_fin >= ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iss", $id_promocion, $fecha, $fecha);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['valida'] > 0;
    }

    /**
     * Cerrar la conexión (opcional)
     */
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>