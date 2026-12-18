<?php
    interface DB{
        public function ejecutarConsulta(string $sentenciaSQL, array $parametros):object{
            
        }
    }
?>