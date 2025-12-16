<?php

    class Disco extends Musica {

        protected $duracion;

        public function __construct($id="", $duracion, $titulo="", $artista="") {
            parent::__construct($id, $titulo, $artista,);
            $this->duracion = $duracion;
            
        }

        public function getDuracion(){
            return $this->duracion;
        }
        

        public function setDuracion($duracion){
            $this->duracion=$duracion;
        }

        public function mostrar(){
            echo "Disco:<br>";
            parent::mostrar();
            echo "Duracion: $this->duracion <br>";
        }
    }