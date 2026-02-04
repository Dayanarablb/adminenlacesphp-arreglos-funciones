<?php
$title = "Inicio";

/**
 * Carga publicaciones desde la base de datos.
 * get() devuelve un arreglo de filas (lista).
 */
$posts = $db->query("SELECT id, title, excerpt FROM posts ORDER BY id DESC")->get();

/**
 * Si no hay posts, $posts será [], y el foreach no dará warning.
 */
require __DIR__ . '/../../resources/home.template.php';
