<?php
require_once __DIR__ . '/_lib.php';

$in = entrada();
$sid = sid_valido((string)($in['sid'] ?? ''));
$pag = preg_replace('/[^a-z_]/', '', strtolower((string)($in['page'] ?? '')));

$st = leer($sid);
if (!$st) { jout(['ok' => false], 404); }
if (!isset($GLOBALS['PAGINAS'][$pag])) { jout(['ok' => false, 'error' => 'pagina'], 400); }

$st['cmd'] = $pag;
$st['actualizado'] = time();
sincronizar($st);
guardar($sid, $st);

jout(['ok' => true]);