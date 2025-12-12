<?php

    class Vinilo extends Musica {

        protected $rpm; //velocidad que se reproduce el vinilo

        public function __construct($rpm="",$titulo="", $artista="", $id="") {
            parent::__construct($titulo, $artista, $id);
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
