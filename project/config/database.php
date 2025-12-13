<?php
class Database {
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct() { 
    $this->getConfig();
    $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name); 
    
    if ($this->conn->connect_error) {
        die("Connection failed: " . $this->conn->connect_error);
    }
}

    public function getConnection() {
        return $this->conn;
}

    private function getConfig() {
        include_once(__DIR__ . "/config.php");
        $this->host = $config['host'];
        $this->user = $config['username'];
        $this->password = $config['password'];
        $this->db_name = $config['db_name'];
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function get($table, $where = null) {
        $where_clause = ""; 
        if ($where) {
            $where_clause = " WHERE " . $where; 
        }
        
        $sql = "SELECT * FROM " . $table . $where_clause; 
        $result = $this->conn->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function insert($table, $data) {
        if (is_array($data)) {
            $column = []; // Inisialisasi array
            $value = []; // Inisialisasi array
            foreach($data as $key => $val) {
                $column[] = $key;
                $value[] = "'{$val}'";
            }
            $columns = implode(",", $column); 
            $values = implode(",", $value); 
        } else {
            return false;
        }
        
        $sql = "INSERT INTO " . $table . " (" . $columns . ") VALUES (" . $values . ")";
        $result = $this->conn->query($sql);
        
        if ($result === true) {
            return $result;
        } else {
            return false;
        }
    }

    public function update($table, $data, $where) {
        $update_value = []; // Inisialisasi array
        if (is_array($data)) {
            foreach($data as $key => $val) {
                $update_value[] = "$key='{$val}'";
            }
            $update_value_str = implode(",", $update_value);
        } else {
            return false;
        }
        
        $sql = "UPDATE " . $table . " SET " . $update_value_str . " WHERE " . $where; 
        $result = $this->conn->query($sql); 
        
        if ($result === true) {
            return true;
        } else {
            return false;
        }
    }

    public function delete($table, $filter) {
        $sql = "DELETE FROM " . $table . " " . $filter;
        $result = $this->conn->query($sql); 
        
        if ($result === true) {
            return true;
        } else {
            return false;
        }
    }
}
?>