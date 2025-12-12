<?php

    class Musica {

        protected $id;
        protected $titulo;
        protected $artista;
        

        public function __construct($titulo="", $artista="", $id="") {
            $this->id=$id;
            $this->titulo = $titulo;
            $this->artista= $artista;
            
        }
        public function getId(){
            return $this->id;
        }

        public function getTitulo(){
            return $this->titulo;
        }
        
        public function getArtista(){
            return $this->artista;
        }

        public function setTitulo($titulo){
            $this->titulo=$titulo;
        }
        
        public function setArtista($artista){
            $this->artista=$artista;
        }

        public function setId($id){
            $this->id=$id;
        }

        public function mostrar(){
            echo "Id: $this->id <br>";
            echo "Titulo: $this->titulo <br>";
            echo "Artista: $this->artista <br>";
        }
    }