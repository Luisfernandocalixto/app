<?php

class BD
{
    public static $instancia = null;
    public static function crearInstancia()
    {
        $HOST = getenv('DB_HOST');
        $DATABASE_NAME = getenv('DB_NAME');
        $USERNAME = getenv('DB_USER');
        $PASSWORD = getenv('DB_PASSWORD');
        if (!isset(self::$instancia)) {
            $opciones[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
            self::$instancia = new PDO("mysql:host=$HOST;dbname=$DATABASE_NAME;", "$USERNAME", "$PASSWORD", $opciones);
            // echo "conectado";
        }
        return self::$instancia;

    }

}



?>