<?php
namespace ModxMcp\Tools;

/** Shared filename policy for the modular and legacy element routes. */
class StaticFilenameSupport
{
    public static function slug($name, $type, $id)
    {
        // Deterministic Russian transliteration, including without ext-intl.
        // Normalize newly generated filenames to lowercase ASCII.
        $letters = array(
            'А'=>'A','Б'=>'B','В'=>'V','Г'=>'G','Д'=>'D','Е'=>'E','Ё'=>'Yo',
            'Ж'=>'Zh','З'=>'Z','И'=>'I','Й'=>'Y','К'=>'K','Л'=>'L','М'=>'M',
            'Н'=>'N','О'=>'O','П'=>'P','Р'=>'R','С'=>'S','Т'=>'T','У'=>'U',
            'Ф'=>'F','Х'=>'Kh','Ц'=>'Ts','Ч'=>'Ch','Ш'=>'Sh','Щ'=>'Shch',
            'Ъ'=>'','Ы'=>'Y','Ь'=>'','Э'=>'E','Ю'=>'Yu','Я'=>'Ya',
            'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo',
            'ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m',
            'н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u',
            'ф'=>'f','х'=>'kh','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'shch',
            'ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',
        );
        // Preserve the established ASCII-only filename alphabet and fallback.
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9._-]+/', '-', strtr($name, $letters)), '-._'));
        // Transliteration can expand characters; leave room for a collision suffix.
        $slug = rtrim(substr($slug, 0, 200), '-._');
        return strlen(preg_replace('/[^A-Za-z0-9]/', '', $slug)) < 3
            ? $type . '-' . $id : $slug;
    }

    /** Choose an unused filename; reuse only the element's assigned regular file. */
    public static function relativePath($base, $dir, $slug, $ext, $id, $assigned = '')
    {
        $prefix = 'core/elements/' . $dir . '/';
        for ($i = 0; $i < 100; ++$i) {
            $suffix = $i === 0 ? '' : '-' . $id . ($i === 1 ? '' : '-' . $i);
            $relative = $prefix . $slug . $suffix . '.' . $ext;
            $absolute = $base . $relative;
            if (!is_link($absolute) && (!file_exists($absolute)
                || ($relative === $assigned && is_file($absolute)))) {
                return $relative;
            }
        }
        throw new \ModxMCPClientException('make_static: no available generated filename.');
    }
}
