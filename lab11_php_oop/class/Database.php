<?php
/**
 * File: class/Database.php
 */

class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    public $conn; // Publik agar bisa diakses class lain seperti Artikel

    public function __construct()
    {
        $this->getConfig();
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function getConnection()
    {
        return $this->conn;
    }

    private function getConfig()
    {
        $configPath = realpath(dirname(__DIR__) . '/config.php');
        
        if ($configPath && file_exists($configPath)) {
            $config = include($configPath);
            $this->host = $config['host'];
            $this->user = $config['username'];
            $this->password = $config['password'];
            $this->db_name = $config['db_name'];
        } else {
            die("Fatal Error: File konfigurasi tidak ditemukan.");
        }
    }

    public function query($sql) 
    { 
        return $this->conn->query($sql); 
    }
    
    public function insert($table, $data) 
    {
        if (!is_array($data)) return false;
        $columns = array(); 
        $values = array();
        foreach ($data as $key => $val) {
            $columns[] = "`$key`";
            $values[] = "'" . $this->conn->real_escape_string($val) . "'";
        }
        $sql = "INSERT INTO $table (" . implode(",", $columns) . ") VALUES (" . implode(",", $values) . ")";
        return $this->conn->query($sql) ? $this->conn->insert_id : false;
    }

    /**
     * PERBAIKAN: Menambahkan method update untuk memproses pembaruan data
     */
    public function update($table, $data, $where) 
    {
        if (!is_array($data)) return false;
        $updateValues = array();
        foreach ($data as $key => $val) {
            // Menggunakan real_escape_string untuk keamanan SQL Injection
            $updateValues[] = "`$key` = '" . $this->conn->real_escape_string($val) . "'";
        }
        $sql = "UPDATE $table SET " . implode(", ", $updateValues) . " WHERE $where";
        return $this->conn->query($sql);
    }

    public function delete($table, $where) 
    {
        $sql = "DELETE FROM $table WHERE $where";
        return $this->conn->query($sql);
    }
}