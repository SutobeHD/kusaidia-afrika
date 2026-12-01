<?php
/**
 * Das Kontaktformular wurde entfernt, weil es zum Spam-Versand missbraucht
 * werden konnte. Diese Datei bleibt nur bestehen, damit die alte Version auf
 * dem Server beim Hochladen überschrieben wird. Sie versendet nichts und
 * leitet jeden Aufruf auf die Kontaktseite um.
 */
header('Location: kontakt.html', true, 301);
exit;
