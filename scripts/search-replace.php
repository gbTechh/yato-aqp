<?php
/**
 * Reemplaza URLs en toda la base de datos respetando los datos serializados de PHP
 * (ACF, opciones de WordPress, widgets...). Un str_replace simple rompería esos datos.
 *
 * Uso: php search-replace.php <host> <usuario> <clave> <base> <prefijo> <viejo1> <nuevo1> [<viejo2> <nuevo2> ...]
 */
[$_, $host, $user, $pass, $db, $prefix] = array_slice($argv, 0, 6);
$pairs = array_slice($argv, 6);
$map = [];
for ($i = 0; $i + 1 < count($pairs); $i += 2) {
    $map[$pairs[$i]] = $pairs[$i + 1];
    // Variante con barras escapadas, como aparece dentro de JSON
    $map[str_replace('/', '\/', $pairs[$i])] = str_replace('/', '\/', $pairs[$i + 1]);
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$m = new mysqli($host, $user, $pass, $db);
$m->set_charset('utf8mb4');

function replace_deep($v, array $map)
{
    if (is_string($v)) {
        if (is_serialized_str($v)) {
            $u = @unserialize($v, ['allowed_classes' => false]);
            if ($u !== false || $v === 'b:0;') {
                return serialize(replace_deep($u, $map));
            }
        }
        return strtr($v, $map);
    }
    if (is_array($v)) {
        $out = [];
        foreach ($v as $k => $x) {
            $out[is_string($k) ? strtr($k, $map) : $k] = replace_deep($x, $map);
        }
        return $out;
    }
    return $v;
}

function is_serialized_str($s)
{
    $s = trim($s);
    return $s === 'N;' || preg_match('/^([adObis]):/', $s) === 1 && in_array(substr($s, -1), [';', '}'], true);
}

$total = 0;
$tables = $m->query("SHOW TABLES LIKE '" . $m->real_escape_string($prefix) . "%'")->fetch_all();
foreach ($tables as [$table]) {
    $cols = $m->query("SHOW COLUMNS FROM `$table`")->fetch_all(MYSQLI_ASSOC);
    $pk = array_values(array_filter($cols, fn($c) => $c['Key'] === 'PRI'));
    if (count($pk) !== 1) continue;
    $pk = $pk[0]['Field'];
    $text = array_column(array_filter($cols, fn($c) => preg_match('/char|text|blob/i', $c['Type'])), 'Field');
    if (!$text) continue;

    $where = implode(' OR ', array_map(
        fn($c) => implode(' OR ', array_map(fn($old) => "`$c` LIKE '%" . $m->real_escape_string(addcslashes($old, '%_\\')) . "%'", array_keys($map))),
        $text
    ));
    $res = $m->query("SELECT `$pk`, `" . implode('`,`', $text) . "` FROM `$table` WHERE $where");
    $n = 0;
    while ($row = $res->fetch_assoc()) {
        $set = [];
        foreach ($text as $c) {
            if ($row[$c] === null) continue;
            $new = replace_deep($row[$c], $map);
            if ($new !== $row[$c]) $set[] = "`$c`='" . $m->real_escape_string($new) . "'";
        }
        if ($set) {
            $m->query("UPDATE `$table` SET " . implode(',', $set) . " WHERE `$pk`='" . $m->real_escape_string($row[$pk]) . "'");
            $n++;
        }
    }
    if ($n) echo "  $table: $n filas\n";
    $total += $n;
}
echo "  Total: $total filas actualizadas\n";
