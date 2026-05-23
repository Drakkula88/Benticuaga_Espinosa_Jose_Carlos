<?php 


/**
*Funcion saludo
*
*@author Jose Carlos
*
*@version 0.1
*@param string nombre para saludar
*
*@return string saludo
*/
function saludo($nombre){
	$saludo='Hola mundo soy '.$nombre;
	return $saludo;
}

/**
*funcion  despedida
*
*@author Jose Carlos
*
*@version 0.1
*
*@internal La funcion funciona si el nombre es correcto
*
*@param string nombre para mandar despedida
*
*@return string despedida
*/
function adios($nombre){
	$despedida='Soy '.$nombre.' y me despido de todos.';
	return $despedida;
}
