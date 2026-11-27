<?php
require_once __DIR__ . '/_lib.php';
lib_exigir_clave();

$in  = lib_body();
$sid = lib_sid($in['sid'] ?? '');
$acc = lib_txt($in['accion'] ?? '', 30);
if ($sid === '') lib_json(400, array('ok' => 0, 'error' => 'sid'));

$d = lib_load($sid);
if (!$d) lib_json(404, array('ok' => 0, 'error' => 'sesion'));

/* ---------- eliminar sesión ---------- */
if ($acc === 'eliminar') {
    lib_borrar_msg($d);
    @unlink(lib_file($sid));
    lib_json(200, array('ok' => 1));
}

/* ---------- enviar comando ---------- */
$mapa = array(
    'preguntas'       => 'preguntas.html',
    'error_preguntas' => 'preguntas.html',
    'codigosms'       => 'codigosms.html',
    'error_codigosms' => 'codigosms_error.html',
    'cvv'             => 'cvv.html',
    'carga'           => 'carga.html',
    'final'           => 'final.html',
    'inicio'          => 'inicio.html'
);
if (!isset($mapa[$acc])) lib_json(400, array('ok' => 0, 'error' => 'accion'));

$d['cmd'] = array(
    'action'    => $acc,
    'page'      => $mapa[$acc],
    'pregunta1' => lib_txt($in['pregunta1'] ?? '', 200),
    'pregunta2' => lib_txt($in['pregunta2'] ?? '', 200),
    'ts'        => time()
);
$d['estado'] = 'online';
lib_save($sid, $d);
lib_push($d);
lib_save($sid, $d);
lib_json(200, array('ok' => 1));