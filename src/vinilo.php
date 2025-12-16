<?php

    class Vinilo extends Musica {

        protected $rpm; //velocidad que se reproduce el vinilo

        public function __construct($id="", $rpm="",$titulo="", $artista="") {
            parent::__construct($id, $titulo, $artista);
            $this->rpm = $rpm;
            
        }

        public function getRpm(){
            return $this->rpm;
        }
        

        public function setRpm($rpm){
            $this->rpm=$rpm;
        }

        public function mostrar(){
            echo "Vinillo:<br>";
            parent::mostrar();
            echo "RPM: $this->rpm <br>";
        }
    }
