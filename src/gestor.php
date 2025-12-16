<?php

    class Gestor {
        
        public function __construct() {
            if (!isset($_SESSION['musica'])){
                $_SESSION['musica'] =[];
            }
        }

        public function agregar($musica) {
            $_SESSION['musica'][]=$musica;
        }

        public function listar(){
            return $_SESSION['musica'];
        }

        private function buscarIndicePorId($id){
            foreach ($_SESSION['musica'] as $indice=>$musica){
                if ($musica->getId()==$id){
                    return $indice;
                }
            }
            return null;
        }

        public function actualizar($id, $nuevoTitulo, $nuevoArtista){
            $indice = $this->buscarIndicePorId($id);

            if ($indice!==null){
                $_SESSION['musica'][$indice]->setTitulo($nuevoTitulo);
                $_SESSION['musica'][$indice]->setArtista($nuevoArtista);
            }
        }

        public function eliminar($id){
            $indice =$this->buscarIndicePorId($id);

            if ($indice!==null){
                unset($_SESSION['musica'][$indice]);
                $_SESSION['musica']=array_values($_SESSION['musica']);
            }
        }


    }  