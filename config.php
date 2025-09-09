<?php
/**
 * Archivo de configuración para el entorno de producción en Ubuntu Server.
 */

// Se crea el array de configuración global
$cfg = [];

// --- CONFIGURACIÓN DE LA BASE DE DATOS ---

// Se define el motor como MYSQL.
define("MYSQL", 1);
define("SQLITE", 2);
$cfg["dbMotor"] = MYSQL;

// --- Configuración para MySQL en el Servidor ---

// 'localhost' es correcto porque la base de datos y el servidor web
// están en la misma máquina virtual.
$cfg["mysqlHost"]     = "mysql:host=localhost";
$cfg["mysqlUser"]     = "root";
$cfg["mysqlPassword"] = "123";
$cfg["mysqlDatabase"] = "Agenda";


// --- Configuración de la tabla Personas ---

$cfg["dbPersonasTamNombre"]   = 40;
$cfg["dbPersonasTamApellidos"]= 60;
$cfg["dbPersonasTamTelefono"] = 10;
$cfg["dbPersonasTamCorreo"]   = 50;
$cfg["dbPersonasMaxReg"]      = 20;

// --- Método de envío de formularios ---

$cfg["formMethod"] = "get";
