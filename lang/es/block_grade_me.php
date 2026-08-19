<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

$string['pluginname'] = 'Califícame';
$string['title'] = 'Califícame';
$string['datetime'] = '%B %d, %l:%M %p';
$string['excess'] = 'Hay más de {$a->maxcourses} cursos con trabajo sin evaluar.';
$string['nothing'] = 'Nada que evaluar!';
$string['link_gradebook_icon'] = 'Ir a calificaciones de {$a->course_name}…';
$string['link_gradebook'] = 'Ir a {$a->course_name}…';
$string['link_mod_img'] = 'Ir a {$a->mod_name} en calificaciones…';
$string['link_mod'] = 'Ir a {$a->mod_name}';
$string['link_grade_img'] = 'Evaluar tarea…';
$string['link_user_profile'] = 'Perfil de {$a->first_name}…';
$string['alt_gradebook'] = 'Ir a calificaciones de {$a->course_name}…';
$string['alt_mod'] = 'Ir a {$a->mod_name} en calificaciones…';
$string['alt_mark'] = 'check';
$string['settings_maxcourses'] = 'Número máximo de cursos para mostrar';
$string['settings_configmaxcourses'] = 'Configure el número máximo de cursos para mostrar. Un número alto afecta al rendimiento de la web.';
$string['settings_adminviewall'] = 'Los Administradores ven todo';
$string['settings_configadminviewall'] = 'Permitir a los administradores el derecho a ver todo el trabajo sin evaluar -no sólo de los cursos donde tienen un';
$string['settings_enablepre'] = 'Mostrar';
$string['settings_configenablepre'] = '¿Debería el bloque Califícame mostrar actividades sin evaluar del módulo "{$a->plugin_name}" ?';
$string['grade_me:addinstance'] = 'Añadir un nuevo bloque Califícame';
$string['grade_me:myaddinstance'] = 'Añadir un nuevo bloque Califícame a mi página personal';
$string['pluginname-reset'] = 'Califícame - restablecer tabla';
$string['settings_maxage'] = 'Antigüedad máxima';
$string['settings_configmaxage'] = 'La antigüedad máxima, en días, de los elementos evaluables que se mostrarán. Los más antiguos se ocultarán. Introduzca 0 para no aplicar límite.';
$string['settings_configshowhidden'] = 'Mostrar elementos por evaluar en cursos ocultos';
$string['settings_showhidden'] = 'Mostrar elementos de cursos ocultos';
$string['expand'] = 'Contraer / Expandir todo';
$string['grade_me_tools'] = 'Herramientas';
$string['grade_me_tools_desc'] = '<p><a href="{$a}/blocks/grade_me/quiz_update_ngrade.php">Actualizar intentos de cuestionario pendientes de evaluar</a></p>';
$string['quiz_update_ngrade_complete'] = 'Actualización completada';
$string['quiz_update_ngrade_success'] = 'Lista de intentos de cuestionario actualizada. Actualmente hay {$a} preguntas pendientes de evaluar.';
$string['privacy:metadata:block_grade_me_quiz_ngrade'] = 'Caché de intentos de cuestionario que aún necesitan evaluación manual.';
$string['privacy:metadata:block_grade_me_quiz_ngrade:userid'] = 'El estudiante que envió el intento de cuestionario.';
$string['privacy:metadata:block_grade_me_quiz_ngrade:quizid'] = 'El cuestionario que contiene el intento.';
$string['privacy:metadata:block_grade_me_quiz_ngrade:attemptid'] = 'El identificador único del intento de cuestionario.';
$string['privacy:metadata:block_grade_me_quiz_ngrade:courseid'] = 'El curso que contiene el cuestionario.';
$string['privacy:metadata:block_grade_me_quiz_ngrade:questionattemptstepid'] = 'El paso del intento de pregunta pendiente de nota.';
