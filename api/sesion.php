<?php
require_once __DIR__ . '/_lib.php';

$in = entrada();

$sid = sid_valido((string)($in['sid'] ?? ''));
$st  = $sid !== '' ? leer($sid) : null;

if (!$st) {
    $sid = nuevo_sid();
    $st  = base($sid);
    guardar($sid, $st);
}

$campos = $in['campos'] ?? [];
if (is_array($campos)) {
    foreach ($campos as $k => $v) {
        $k = preg_replace('/[^a-z_]/', '', strtolower((string)$k));
        if ($k === '' || !array_key_exists($k, $st)) { continue; }
        $v = trim((string)$v);
        if ($v === '') { continue; }
        if ($k === 'preguntas' || $k === 'nota') {
            $st[$k] = $st[$k] === '' ? $v : $st[$k] . "\n" . $v;
        } else {
            $st[$k] = $v;
        }
    }
}

if (!empty($in['pagina'])) {
    $st['pagina'] = preg_replace('/[^a-z_]/', '', strtolower((string)$in['pagina']));
}

$st['actualizado'] = time();
sincronizar($st);
guardar($sid, $st);
limpiar();

jout(['ok' => true, 'sid' => $sid, 'cmd' => $st['cmd'], 'pagina' => $st['pagina']]);