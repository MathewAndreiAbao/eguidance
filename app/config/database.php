<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/*
 * Database configuration for LavaLust
 * Define $database as an array so the framework's database_config() can
 * require this file and read the $database variable.
 */

$database = array(
    // Backwards compatible 'main' configuration expected by the framework
    'main' => array(
        'hostname' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'eguidance',
        // framework expects 'driver' (not dbdriver)
        'driver'   => 'mysql',
        'charset'  => 'utf8mb4',
        'dbprefix' => '',
        'port'     => 3306,
        'path'     => null,
    ),

    // keep 'default' for any older references that expect dbdriver key
    'default' => array(
        'hostname' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'eguidance',
        'dbdriver' => 'mysql',
        'charset'  => 'utf8mb4',
        'dbprefix' => ''
    )
);

?>