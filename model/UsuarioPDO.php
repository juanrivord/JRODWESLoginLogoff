<?php

class UsuarioPDO implements UsuarioDB{
    
    // [\Override]
    public static function validarUsuario(string $codUsuario, string $password):object {

        $sqlSelect = <<<sql
        SELECT * FROM T01_Usuario
        WHERE T01_CodUsuario = :codUsuario and T01_Password = SHA2(:contrasena,256)
        sql;

        $parametros = [
            ':usuario' => $codUsuario,
            ':contrasena' => $codUsuario.$password
        ];

        $consulta = DBPDO::ejecutarConsulta($sqlSelect, $parametros);
        $usuarioDB=$consulta->fetchObject();
        $oFechaHoraActual=new DateTime()->format('Y-m-d H:i:s'); // Le damos formato ya que la DB recibe un string no un objeto tipo fecha

        if ($usuarioDB) {
            $oUsuario = new Usuario($usuarioDB["T01_CodUsuario"],
                $usuarioDB["T01_Password"],
                $usuarioDB["T01_DescUsuario"],
                $usuarioDB["T01_NumConexiones"],
                $oFechaHoraActual,
                $usuarioDB["T01_FechaHoraUltimaConexion"],
                $usuarioDB["T01_Perfil"]);
        }

        return $oUsuario;

    }

    public static function registrarUltimaConexion($oUsuario){
        
        // SQL para actualizar los datos de conexión
        $sql = <<<SQL
            UPDATE T01_Usuario SET
                T01_FechaHoraUltimaConexion = NOW(),
                T01_NumConexiones = T01_NumConexiones + 1
            WHERE T01_CodUsuario = :usuario
        SQL;

        // Ejecutar la actualización en la BD
        DBPDO::ejecutarConsulta($sql, [
            ':usuario' => $oUsuario->getCodUsuario()
        ]);

        // Actualizar el objeto Usuario en memoria
        // La fecha actual que tenía ahora pasa a ser la anterior
        $oUsuario->setFechaHoraUltimaConexionAnterior($oUsuario->getFechaHoraUltimaConexion());

        // Incrementar el número de accesos
        $oUsuario->setNumAccesos($oUsuario->getNumAccesos() + 1);

        // Establecer la nueva fecha de conexión (ahora)
        $oUsuario->setFechaHoraUltimaConexion(new DateTime());

        return $oUsuario;
    }
    
    public static function altaUsuarioDB($codUsuario,$password,$descUsuario){

         $oUsuario = null; // Inicializamos el objeto usuario a null para poder instanciarlo o devolver null

        // SQL para insertar el nuevo registro
        // El perfil por defecto debe ser 'usuario'
        $sql = <<<SQL
            INSERT INTO T01_Usuario (T01_CodUsuario, T01_Password, T01_DescUsuario, T01_Perfil) 
            VALUES (:usuario, SHA2(:password, 256), :descripcion, 'usuario')
        SQL;

        $parametros = [
            ':usuario' => $codUsuario,
            ':contrasena' => $codUsuario.$password,
            'descripcion' => $descUsuario
        ];

        $consulta = DBPDO::ejecutarConsulta($sql, $parametros);

        if ($consulta) {
            // Si la inserción tiene éxito, se valida al usuario para obtener el objeto completo
            // (y se rellena las fechas iniciales y el número de conexiones)
            $oUsuario = self::validarUsuario($codUsuario, $password);
        }

        return $oUsuario;
    }
    
    public static function modificarUsuario($oUsuario,$nuevoCodigo,$nuevaDescripcion,$nuevoPerfil){

        $sql = <<<SQL
            UPDATE T01_Usuario SET 
                T01_CodUsuario = :nuevoCodigo,
                T01_DescUsuario = :nuevaDescripcion,
                T01_Perfil = :nuevoPerfil
            WHERE T01_CodUsuario = :codUsuarioAntiguo
        SQL;

        $parametros = [
            ':nuevoCodigo' => $nuevoCodigo,
            ':nuevaDescripcion' => $nuevaDescripcion,
            ':nuevoPerfil' => $nuevoPerfil,
            ':codUsuarioAntiguo' => $oUsuario->getCodUsuario()
        ];
        $consulta = DBPDO::ejecutarConsulta($sql, $parametros);

        if ($consulta) {
            $oUsuario->setCodUsuario($nuevoCodigo);
            $oUsuario->setDescUsuario($nuevaDescripcion);
            $oUsuario->setPerfil($nuevoPerfil);
            return $oUsuario;
        }

        return null;

    }
    
    public static function borrarUsuario($oUsuario){

        $sql = "DELETE FROM T01_Usuario WHERE T01_CodUsuario = :codUsuario";

        $parametros = [':codUsuario' => $$oUsuario->getCodUsuario()];

        return DBPDO::ejecutarConsulta($sql,$parametros)->rowCount() > 0;
        
    }
    
    public static function validarCodNoExiste($codUsuario){
        $sql =<<<SQL
        SELECT T01_CodUsuario FROM T01_Usuario 
        WHERE T01_CodUsuario = :codUsuario
        SQL;

        $parametros = [':codUsuario' => $codUsuario];

        return DBPDO::ejecutarConsulta($sql,$parametros)->rowCount() > 0;
        
    }
}
?>