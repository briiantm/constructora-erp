<?php
/**
 * CLASE DATABASE - GESTOR DE CONEXIÓN Y QUERIES PDO
 * Proporciona métodos seguros contra SQL Injection usando Prepared Statements
 */

class Database {
    private $pdo;
    private $lastQuery;
    private $lastError;
    
    /**
     * Constructor
     */
    public function __construct() {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            throw new Exception('Error de conexión: ' . $e->getMessage());
        }
    }
    
    /**
     * Conectar a la base de datos
     */
    public function connect() {
        if ($this->pdo) {
            return true;
        }
        throw new Exception('No se pudo establecer conexión con la base de datos');
    }
    
    /**
     * Ejecutar query con prepared statements
     */
    public function query($sql, $params = []) {
        try {
            $this->lastQuery = $sql;
            $stmt = $this->pdo->prepare($sql);
            
            // Bind de parámetros
            foreach ($params as $key => $value) {
                $stmt->bindValue($key + 1, $value);
            }
            
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            $this->lastError = $e->getMessage();
            throw new Exception('Error en query: ' . $e->getMessage());
        }
    }
    
    /**
     * Obtener un registro
     */
    public function get($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener todos los registros
     */
    public function getAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Insertar registro
     */
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        try {
            $this->query($sql, array_values($data));
            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }
    
    /**
     * Actualizar registros
     */
    public function update($table, $data, $where = [], $whereParams = []) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = ?";
        }
        
        $sql = "UPDATE $table SET " . implode(', ', $set);
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $params = array_merge(array_values($data), $whereParams);
        
        try {
            $stmt = $this->query($sql, $params);
            return $stmt->rowCount();
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }
    
    /**
     * Eliminar registros
     */
    public function delete($table, $where = [], $params = []) {
        $sql = "DELETE FROM $table";
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        try {
            $stmt = $this->query($sql, $params);
            return $stmt->rowCount();
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }
    
    /**
     * Contar registros
     */
    public function count($table, $where = [], $params = []) {
        $sql = "SELECT COUNT(*) as total FROM $table";
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $result = $this->get($sql, $params);
        return $result['total'] ?? 0;
    }
    
    /**
     * Ejecutar transacción
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    /**
     * Commit transacción
     */
    public function commit() {
        return $this->pdo->commit();
    }
    
    /**
     * Rollback transacción
     */
    public function rollback() {
        return $this->pdo->rollBack();
    }
    
    /**
     * Obtener último error
     */
    public function getError() {
        return $this->lastError;
    }
    
    /**
     * Obtener última query
     */
    public function getLastQuery() {
        return $this->lastQuery;
    }
    
    /**
     * Cerrar conexión
     */
    public function close() {
        $this->pdo = null;
    }
}
