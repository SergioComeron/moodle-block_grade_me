# Compatibilidad de Grade Me con Moodle 5.2

## Situación

El plugin oficial (`block_grade_me`) **no se mantiene para Moodle 5.x**.

- En moodle.org solo declara soporte **2.3–4.5**.
- El último commit del upstream (`remotelearner/moodle-block_grade_me`) es de octubre de 2024 (rama `MOODLE_405_STABLE`).
- Hay issues abiertas pidiendo soporte 5.1 (#99) y preguntando si el plugin sigue vivo (#98).
- La rama por defecto de este repo es `MOODLE_25_STABLE` (Moodle 2.5, 2015). **No se puede partir de ahí** para 5.2.

La base correcta es **`MOODLE_405_STABLE`** (release 4.5.0.0). Esta rama ya tiene tasks, eventos de quiz, Behat y PHPUnit. Esta rama `cursor/moodle-52-compat-0bd6` es el port 5.0–5.2 sobre esa base.

## Qué hay que hacer (plan completo)

### 1. Metadatos y despliegue (hecho en esta rama)

- Subir `$plugin->version` y declarar `$plugin->supported = [500, 502]`.
- Quitar `$plugin->cron` (obsoleto desde Moodle 3.x; el plugin ya usa scheduled tasks).
- En Moodle 5.1+ el código web vive en `public/`. El plugin se instala en **`public/blocks/grade_me`**. `$CFG->dirroot` sigue apuntando a `public/`, así que las rutas `$CFG->dirroot . '/blocks/grade_me/...'` no cambian.

### 2. PHP 8.3 (requisito de Moodle 5.2)

- Moodle 5.2 exige **PHP 8.3+** (5.1 aún aceptaba 8.2).
- Revisar avisos de propiedades dinámicas, tipos nullable implícitos y acceso a `false` como objeto.
- En esta rama: `fullname()`, protección si el usuario no existe, cierre de recordsets y SQL parametrizado.

### 3. Assignment 5.2 — multi-corrector (hecho, pendiente de QA en 5.2 real)

Moodle 5.2 añade corrección por varios evaluadores:

- Campos `assign.markercount`, `assign.multimarkmethod`, `assign.multimarkrounding`.
- Tablas `assign_mark` (nota por corrector, vía `gradeid`) y `assign_allocated_marker` (campo `student`, no `userid`).
- El campo `assign_user_flags.allocatedmarker` **desaparece**; las asignaciones pasan a `assign_allocated_marker`.

Sin adaptar la SQL, Grade Me:

- Marcaría una entrega como “ya evaluada” en cuanto exista fila en `assign_grades`, aunque otro corrector aún no haya puesto nota.
- Ignoraría las asignaciones de corrector (el profesor vería entregas que no le corresponden).

La consulta de `assign` ahora:

- Conserva la lógica clásica si `markercount <= 1`.
- En multi-marker oculta lo que el usuario actual ya ha puntuado en `assign_mark`.
- Si hay filas en `assign_allocated_marker` para esa tarea, solo muestra estudiantes asignados a ese corrector.

### 4. Quiz / motor de preguntas

- Las tablas `quiz_attempts`, `question_attempts` y `question_attempt_steps` siguen usándose.
- Los includes de `question/engine/states.php` se hacen solo si la clase no está autoloaded.
- El índice de `block_grade_me_quiz_ngrade` estaba mal declarado dentro de `<KEYS>` (issue #100). Corregido en `install.xml` + `upgrade.php`.
- Pendiente en QA: cuestionarios con banco de preguntas compartido, comportamientos distintos de `manualgraded` (issue #91) y el recálculo de la caché.

### 5. Privacy API (hecho)

Moodle no instala plugins nuevos en el directorio oficial sin proveedor de privacidad. La tabla `block_grade_me_quiz_ngrade` guarda `userid` de estudiantes. Esta rama añade `classes/privacy/provider.php`.

### 6. Tests (pendiente de ejecutar en un Moodle 5.2)

Hay que correr en un core 5.2:

```text
vendor/bin/phpunit --testsuite block_grade_me_testsuite
```

y Behat:

```text
tests/behat/assign.feature
tests/behat/quiz.feature
tests/behat/forums.feature
tests/behat/reset.feature
```

Ajustes esperados en Behat 5.2:

- Textos/botones de Assign (“Save changes”, “Submit assignment”, campo `grade`).
- Navegación “My courses” / página de curso.
- Selectores `sr-only` (ahora `visually-hidden`).
- Flujo de **multi-corrector** (nuevo, no cubierto por los features actuales).

PHPUnit 5.0 eliminó `withConsecutive`; los tests de 4.5 no lo usan.

### 7. UI / JS (deuda técnica, no bloquea el arranque)

- El bloque sigue inyectando HTML a mano + jQuery  (`$PAGE->requires->jquery()` + `grademe.js`).
- Moodle 5.2 deprecia/elimina `core/modal_factory` y restos YUI; Grade Me no los usa.
- Conviene, en una segunda iteración, pasar el árbol a Mustache + AMD y quitar los `onclick` inline.

### 8. Limitaciones que ya existían y siguen

- Entregas en grupo (`teamsubmission`) con `userid = 0` no aparecen bien.
- Turnitin (`turnitintooltwo`) solo funciona si ese plugin de terceros está instalado.
- Lesson: issues #96 y #97 (fecha incorrecta / solo un ensayo).
- Rendimiento de `block_grade_me_tree` (issue #90): una consulta a `user` por cada ítem.

### 9. Publicar / producción

1. Instalar esta rama en un **staging Moodle 5.2** (PHP 8.3) en `public/blocks/grade_me`.
2. Site administration → Notifications (upgrade del plugin).
3. Lanzar a mano `block_grade_me\task\cache_grade_data` y `reset_block`.
4. Probar: assign simple, assign con reintentos, assign multi-corrector, quiz ensayo, foro evaluable, grupos separados.
5. Solo entonces subir a producción. Marcar `$plugin->maturity = MATURITY_STABLE` cuando el QA pase.
6. Subir un zip a moodle.org (o mantenerlo como plugin local) con versiones 5.0–5.2.

## Entorno de Moodle 5.2

- PHP ≥ 8.3
- PostgreSQL 16+ / MySQL 8.4+ / MariaDB 10.11.0+
- El sitio de origen debe ser Moodle **4.4 o posterior** antes de subir el core a 5.2
