<?php
require_once __DIR__ . '/_lib.php';

$in  = entrada();
$sid = sid_valido((string)($in['sid'] ?? ''));
$st  = leer($sid);
if (!$st) { jout(['ok' => false], 404); }

borrar_mensaje($st['msg_id']);
@unlink(ruta($sid));

jout(['ok' => true]);