<?php

/*----------  Zona horaria  ----------*/
date_default_timezone_set("America/Caracas");
/*----------  Datos del servidor  ----------*/
const SERVER="localhost";
const DB="ventoi";
const USER="root";
const PASS="";

const SECRET_KEY = 'SPLCH2024';
const ICONO_MODIFICAR = "bi bi-pencil-square";


// const SERVER="sql300.infinityfree.com";
// const DB="if0_42834236_djsander";
// const USER="if0_42834236";
// const PASS="HZnAGXHXUj9dM";

/*----------  Nombre de la empresa o compañia ----------*/
const PHONE = "584125238909";
const COMPANY ="Ventoi";
const TITTLE ="Ventoi";
const SLOGAN ="";


/*----------  Datos de la encriptacion (No modificar) ----------*/
// const METHOD ="AES-256-CBC";
// const SECRET_KEY = 'CTS_PRO_2026_SECURITY_99';
// const SECRET_IV ='102791';


/*----------  Datos de la conexión PDO (No modificar) ----------*/
const DBA="mysql:host=".SERVER.";dbname=".DB;
$conn = new PDO(DBA, USER, PASS);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
