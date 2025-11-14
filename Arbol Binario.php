<?php

class Nodo {

public $valor;
public $Izquierdo;
public $Derecho;

public function __construct($valor) {

$this->valor = $valor;
$this->Izquierdo = null;
$this->Derecho = null;
}
}

class ArbolBinario {

public $Raiz;

public function __construct() {

 $this->Raiz = null;
}

public function insertar($valor) {

 $nuevoNodo = new Nodo($valor);

 if ($this->Raiz === null) {
 $this->Raiz = $nuevoNodo;
 } else {
 $this->insertarNodo($this->Raiz, $nuevoNodo);
}
}

private function insertarNodo($nodoActual, $nuevoNodo) {
 if ($nuevoNodo->valor < $nodoActual->valor) {
 if ($nodoActual->Izquierdo === null) {
 $nodoActual->Izquierdo = $nuevoNodo;
} else {
 $this->insertarNodo($nodoActual->Izquierdo, $nuevoNodo);
}
} else {
 if ($nodoActual->Derecho === null) {
 $nodoActual->Derecho = $nuevoNodo;
 } else {
 $this->insertarNodo($nodoActual->Derecho, $nuevoNodo);
 }
 }
}

public function recorrerEnOrden($nodo) {

 if ($nodo !== null) {
 $this->recorrerEnOrden($nodo->Izquierdo);
 echo $nodo->valor . " ";
 $this->recorrerEnOrden($nodo->Derecho);
 }
}
}

$Arbol = new ArbolBinario();
$Arbol->insertar(9);
$Arbol->insertar(4);
$Arbol->insertar(11);
$Arbol->insertar(2);
$Arbol->insertar(7);
$Arbol->insertar(15);
$Arbol->insertar(5);
$Arbol->insertar(8);
$Arbol->insertar(14);

echo "Recorrido en orden del arbol: " . "<br>";

$Arbol->recorrerEnOrden($Arbol->Raiz);


?>