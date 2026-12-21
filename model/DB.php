<?php
interface DB{
    public static function ejecutarConsulta(string $sentenciaSQL, array $parametros): object;
}
?>