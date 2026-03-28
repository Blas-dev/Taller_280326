<?php
class Nodo {
    public $valor;
    public $izq;
    public $der;

    public function __construct($valor) {
        $this->valor = $valor;
        $this->izq = null;
        $this->der = null;
    }
}

class Arbol {
    public $raiz;

    public function __construct() {
        $this->raiz = null;
    }

    public function insertar($valor) {
        $this->raiz = $this->insertarNodo($this->raiz, $valor);
    }

    private function insertarNodo($nodo, $valor) {
        if ($nodo == null) return new Nodo($valor);
        if ($valor < $nodo->valor) $nodo->izq = $this->insertarNodo($nodo->izq, $valor);
        else $nodo->der = $this->insertarNodo($nodo->der, $valor);
        return $nodo;
    }

    public function preorden($nodo) {
        if ($nodo == null) return [];
        return array_merge([$nodo->valor], $this->preorden($nodo->izq), $this->preorden($nodo->der));
    }

    public function inorden($nodo) {
        if ($nodo == null) return [];
        return array_merge($this->inorden($nodo->izq), [$nodo->valor], $this->inorden($nodo->der));
    }

    public function postorden($nodo) {
        if ($nodo == null) return [];
        return array_merge($this->postorden($nodo->izq), $this->postorden($nodo->der), [$nodo->valor]);
    }
}
