<?php
include 'Database.php';
/*
 * @author Enrique Marenco
 */


class Contactos {
    private $id;
    private $nombres;
    private $apellidos;
    private $telefono;
    private $email;
    private $estado;
    private $dui;
    
    function __construct($id = null, $nombres = null, $apellidos = null, $telefono = null, $email = null, $estado = null, $dui = null){
        $this->id = $id;
        $this->nombres = $nombres;
        $this->apellidos = $apellidos;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->estado = $estado;
        $this->dui = $dui;
    }
    
    public function addContacto(){
        $res = false;
        try {
            $db = DB::conectar();
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stm = $db->prepare('INSERT INTO form_contacto (nombres, apellidos, telefono, email, dui, estado, fecha_envio) VALUES (:nom, :ape, :tel, :email, :dui, :est, now())');
            $res = $stm->execute(
                array(
                    'nom'    => $this->nombres,
                    'ape'    => $this->apellidos,
                    'tel'    => $this->telefono,
                    'email'  => $this->email,
                    'dui'    => $this->dui,
                    'est'    => 0
                )
            );
            return $res;
        } catch (PDOException $e) {
            echo "ERROR Solicitud " . $e->getMessage();
        }
    }
    
    function getAllRecord(){
        $db = DB::conectar();
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stm = $db->prepare('SELECT * FROM form_contacto WHERE estado = 0'); 
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_CLASS);
    }

    public function updateEstadoContacto(){
        $res = false;
        try {
            $db = DB::conectar();
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stm = $db->prepare('UPDATE form_contacto SET estado = :est WHERE id = :id');
            $res = $stm->execute(
                array(                
                    'est'   => 1,
                    'id'    => $this->id
                )
            );
            return $res;
        } catch (PDOException $e) {
            echo "ERROR Solicitud " . $e->getMessage();
        }
    }

    public function getAllHistorical(){
        $db = DB::conectar();
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stm = $db->prepare('SELECT * FROM form_contacto WHERE estado = 1'); 
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_CLASS);
    }
}

?>
