<?php

class DBPDO implements DB {

    /**
     * Ejecuta una sentencia SQL como consulta preparada.
     *
     * @param string $sentenciaSQL Sentencia SQL con sus marcadores (:nombre o ?)
     * @param array $parametros Valores de los marcadores de la sentencia
     * @return PDOStatement Resultado de la consulta
     * @throws PDOException Si falla la conexion o la ejecucion de la consulta
     */
    public static function ejecutarConsulta(string $sentenciaSQL, array $parametros): object{
        try {
            $miDB = new PDO(HOST, USER, PASSWORD); // Conexion PDO con la base de datos
            $miDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Los errores SQL lanzan PDOException

            $consulta = $miDB->prepare($sentenciaSQL);
            $consulta->execute($parametros);

            return $consulta;
        } finally {
            unset($miDB);
        }
    }

}
?>
