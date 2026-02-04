<?php
/* Métodos y atributos para conectarme a la base de datos */

class Database
{
    private $connection;
    private $statement;

    public function __construct()
    {
        $dsn = "mysql:host=localhost;dbname=bd_web;charset=utf8mb4";
        $this->connection = new PDO($dsn, "root", "");

        // Para que PDO lance excepciones (ayuda a detectar errores reales)
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Prepara y ejecuta una consulta.
     * Devuelve $this para poder encadenar: ->query(...)->get()
     */
    public function query($sql, $params = [])
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);

        return $this;
    }

    /**
     * Trae MUCHAS filas (lista).
     * Siempre devuelve un arreglo (aunque esté vacío).
     */
    public function get()
    {
        return $this->statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trae UNA fila o false si no existe.
     */
    public function first()
    {
        return $this->statement->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Trae UNA fila o detiene el script si no existe.
     * (Esto evita errores en vistas cuando no hay datos)
     */
    public function firstOrFail($mensaje = "Registro no encontrado.")
    {
        $result = $this->first();

        if ($result === false) {
            die($mensaje);
        }

        return $result;
    }
}
