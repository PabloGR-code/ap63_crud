<?php

    class Gestor {
        
        private $musica = [];

        public function agregar($musica) {
            $this->musica[]=$musica;
        }

        public function listar(){
            return $this->musica;
        }

        private function buscarIndicePorId($id){
            foreach ($this->musica as $indice=>$musica){
                if ($musica->getId()==$id){
                    return $indice;
                }
            }
            return null;
        }

        public function actualizar($id, $nuevoTitulo, $nuevoArtista,){
            $indice = $this->buscarIndicePorId($id);

            if ($indice!==null){
                $this-> musica[$indice]->setTitulo($nuevoTitulo);
                $this-> musica[$indice]->setArtista($nuevoArtista);
            }
        }

        public function eliminar($id){
            $indice =$this->buscarIndicePorId($id);

            if ($indice!==null){
                unset($this->musica[$indice]);
                $this->musica =array_values($this->musica);
            }
        }


    }  