<?php
namespace Model;

use Model\ActiveRecord;

class Proyecto extends ActiveRecord{
    // Declaración explícita de propiedades para evitar la creación dinámica (deprecated en PHP 8.2+)
    public $id;
    public $proyecto;
    public $url;
    public $propietarioId;
    
    protected static $tabla = 'proyectos';
    protected static $columnasDB = ['id','proyecto','url','propietarioId'];

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->proyecto = $args['proyecto'] ?? '';
        $this->url = $args['url'] ?? '';
        $this->propietarioId = $args['propietarioId'] ?? '';
    }

    public function validarProyecto(){
        if(!$this->proyecto) {
            self::$alertas['error'] [] = 'El nombre del Proyecto es Obligatorio';
        }
        return self::$alertas;
    }
}