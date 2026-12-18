<?php

class Usuario{
    private string $codUsuario;
    private string $password;
    private string $descUsuario;
    private int $numAccesos;
    private string $fechaHoraUltimaConexion;
    private string $fechaHoraUltimaConexionAnterior;
    private string $perfil;

    public function __construct(string $codUsuario, string $password, string $descUsuario, int $numAccesos, string $fechaHoraUltimaConexion, string $fechaHoraUltimaConexionAnterior, string $perfil) {
        $this->codUsuario = $codUsuario;
        $this->password = $password;
        $this->descUsuario = $descUsuario;
        $this->numAccesos = $numAccesos;
        $this->fechaHoraUltimaConexion = $fechaHoraUltimaConexion;
        $this->fechaHoraUltimaConexionAnterior = $fechaHoraUltimaConexionAnterior;
        $this->perfil = $perfil;
    }
    
    /**
     * Get the value of codUsuario
     */ 
    public function getCodUsuario()
    {
        return $this->codUsuario;
    }

    /**
     * Set the value of codUsuario
     *
     * @return  self
     */ 
    public function setCodUsuario($codUsuario)
    {
        $this->codUsuario = $codUsuario;

        return $this;
    }

    /**
     * Get the value of password
     */ 
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Set the value of password
     *
     * @return  self
     */ 
    public function setPassword($password)
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get the value of descUsuario
     */ 
    public function getDescUsuario()
    {
        return $this->descUsuario;
    }

    /**
     * Set the value of descUsuario
     *
     * @return  self
     */ 
    public function setDescUsuario($descUsuario)
    {
        $this->descUsuario = $descUsuario;

        return $this;
    }

    /**
     * Get the value of numAccesos
     */ 
    public function getNumAccesos()
    {
        return $this->numAccesos;
    }

    /**
     * Set the value of numAccesos
     *
     * @return  self
     */ 
    public function setNumAccesos($numAccesos)
    {
        $this->numAccesos = $numAccesos;

        return $this;
    }

    /**
     * Get the value of fechaHoraUltimaConexion
     */ 
    public function getFechaHoraUltimaConexion()
    {
        return $this->fechaHoraUltimaConexion;
    }

    /**
     * Set the value of fechaHoraUltimaConexion
     *
     * @return  self
     */ 
    public function setFechaHoraUltimaConexion($fechaHoraUltimaConexion)
    {
        $this->fechaHoraUltimaConexion = $fechaHoraUltimaConexion;

        return $this;
    }

    /**
     * Get the value of fechaHoraUltimaConexionAnterior
     */ 
    public function getFechaHoraUltimaConexionAnterior()
    {
        return $this->fechaHoraUltimaConexionAnterior;
    }

    /**
     * Set the value of fechaHoraUltimaConexionAnterior
     *
     * @return  self
     */ 
    public function setFechaHoraUltimaConexionAnterior($fechaHoraUltimaConexionAnterior)
    {
        $this->fechaHoraUltimaConexionAnterior = $fechaHoraUltimaConexionAnterior;

        return $this;
    }

    /**
     * Get the value of perfil
     */ 
    public function getPerfil()
    {
        return $this->perfil;
    }

    /**
     * Set the value of perfil
     *
     * @return  self
     */ 
    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;

        return $this;
    }
}

?>