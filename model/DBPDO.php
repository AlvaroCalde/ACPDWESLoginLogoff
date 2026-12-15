<?php
require_once './config/configDBPDO.php';

class DBPDO {
    public static function ejecutarConsulta($sentenciaSQL, $parametros = null) {
        try {
            $miDB = new PDO(DSN, USERNAME, PASSWORD);
            $miDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $consultaPreparada = $miDB->prepare($sentenciaSQL);
            $consultaPreparada->execute($parametros);

            return $consultaPreparada;
        } catch (PDOException $miExceptionPDO) {
            $_SESSION['error'] = [
                'codigo'  => $miExceptionPDO->getCode(),
                'mensaje' => $miExceptionPDO->getMessage(),
                'archivo' => $miExceptionPDO->getFile(),
                'linea'   => $miExceptionPDO->getLine()
            ];
            $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
            $_SESSION['paginaEnCurso'] = 'error';
            header('Location: indexLoginLogoff.php');
            exit;
        } finally {
            unset($miDB);
        }
    }
}
