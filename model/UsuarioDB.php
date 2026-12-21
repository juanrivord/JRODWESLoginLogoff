<?php
    interface UsuarioDB{
        public static function validarUsuario(string $codUsuario, string $password): ?object;
    }
?>