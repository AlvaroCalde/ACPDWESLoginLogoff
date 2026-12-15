<?php
class UsuarioPDO {
    public static function validarUsuario($codUsuario, $password) {
        $oUsuario = null;

        $consulta = "SELECT * FROM T01_Usuario WHERE T01_CodUsuario = :codUsuario AND T01_Password = SHA2(:password, 256)";
        $parametros = [
            ':codUsuario' => $codUsuario,
            ':password'   => $codUsuario . $password
        ];

        $resultado = DBPDO::ejecutarConsulta($consulta, $parametros);

        if ($resultado->rowCount() > 0) {
            $registro = $resultado->fetchObject();

            $fechaAnterior = $registro->T01_FechaHoraUltimaConexion;
            $numAccesosActualizado = $registro->T01_NumConexiones + 1;

            $consultaUpdate = "UPDATE T01_Usuario 
                               SET T01_NumConexiones = :numConexiones, 
                                   T01_FechaHoraUltimaConexion = NOW() 
                               WHERE T01_CodUsuario = :codUsuario";
            DBPDO::ejecutarConsulta($consultaUpdate, [
                ':numConexiones' => $numAccesosActualizado,
                ':codUsuario'    => $codUsuario
            ]);

            $oUsuario = new Usuario(
                $registro->T01_CodUsuario,
                $registro->T01_Password,
                $registro->T01_DescUsuario,
                $numAccesosActualizado,
                date('Y-m-d H:i:s'),
                $fechaAnterior,
                $registro->T01_Perfil,
                $registro->T01_ImagenUsuario ?? null
            );
        }

        return $oUsuario;
    }
}

