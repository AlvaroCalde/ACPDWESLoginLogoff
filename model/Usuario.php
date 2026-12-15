<?php
class Usuario {
    private $codUsuario;
    private $password;
    private $descUsuario;
    private $numAccesos;
    private $fechaHoraUltimaConexion;
    private $fechaHoraUltimaConexionAnterior;
    private $perfil;
    private $imagenUsuario;

    public function __construct($codUsuario, $password, $descUsuario, $numAccesos, $fechaHoraUltimaConexion, $fechaHoraUltimaConexionAnterior, $perfil, $imagenUsuario = null) {
        $this->codUsuario = $codUsuario;
        $this->password = $password;
        $this->descUsuario = $descUsuario;
        $this->numAccesos = $numAccesos;
        $this->fechaHoraUltimaConexion = $fechaHoraUltimaConexion;
        $this->fechaHoraUltimaConexionAnterior = $fechaHoraUltimaConexionAnterior;
        $this->perfil = $perfil;
        $this->imagenUsuario = $imagenUsuario;
    }

    public function getCodUsuario() { return $this->codUsuario; }
    public function getPassword() { return $this->password; }
    public function getDescUsuario() { return $this->descUsuario; }
    public function getNumAccesos() { return $this->numAccesos; }
    public function getFechaHoraUltimaConexion() { return $this->fechaHoraUltimaConexion; }
    public function getFechaHoraUltimaConexionAnterior() { return $this->fechaHoraUltimaConexionAnterior; }
    public function getPerfil() { return $this->perfil; }
    public function getImagenUsuario() { return $this->imagenUsuario; }
}

