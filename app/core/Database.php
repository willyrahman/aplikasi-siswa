<?php

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $db_name = DB_NAME;

    private $dbh; // database handler
    private $stmt;

    public function __construct()
    {
        // Using MySQLi as requested
        $this->dbh = new mysqli($this->host, $this->user, $this->pass, $this->db_name);

        if ($this->dbh->connect_error) {
            die("Connection failed: " . $this->dbh->connect_error);
        }
    }

    public function query($query)
    {
        $this->stmt = $this->dbh->prepare($query);
    }

    public function bind($types, ...$params)
    {
        // Wrapper to bind params dynamically
        // $types string like 'ssi' (string, string, int)
        $this->stmt->bind_param($types, ...$params);
    }

    public function execute()
    {
        return $this->stmt->execute();
    }

    public function resultSet()
    {
        $this->execute();
        $result = $this->stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function single()
    {
        $this->execute();
        $result = $this->stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function rowCount()
    {
        return $this->stmt->affected_rows; // Note: for SELECT this might not work as expected in all cases immediately after execute without store_result, but for CRUD (INSERT/UPDATE/DELETE) it's meaningful. For SELECT via get_result()->num_rows
    }
    
    public function numRows() {
         if ($this->stmt) {
             $this->stmt->store_result();
             return $this->stmt->num_rows;
         }
         return 0;
    }
}
