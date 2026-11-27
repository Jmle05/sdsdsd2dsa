<?php
require_once __DIR__ . '/_lib.php';

$sid = sid_valido((string)($_GET['sid'] ?? ''));
if ($sid === '') { jout(['ok' => false], 400); }

$st = leer($sid);
if (!$st) { jout(['ok' => false, 'eliminada' => true]); }

jout(['ok' => true, 'cmd' => $st['cmd'], 'pagina' => $st['pagina']]);