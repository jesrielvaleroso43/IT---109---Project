<?php

namespace App\Helpers;

use Spatie\Html\Facades\Html;

class FormHelper
{
    public static function open($options = [])
    {
        $url = $options['url'] ?? '';
        $method = $options['_method'] ?? 'POST';
        $class = $options['class'] ?? '';
        $files = $options['files'] ?? false;
        $id = $options['id'] ?? '';

        $form = Html::form()->action($url)->method($method);
        
        if ($class) {
            $form->class($class);
        }
        
        if ($id) {
            $form->id($id);
        }
        
        if ($files) {
            $form->enctype('multipart/form-data');
        }

        return $form->open();
    }

    public static function close()
    {
        return Html::form()->close();
    }

    public static function hidden($name, $value = null)
    {
        return Html::input('hidden')->name($name)->value($value);
    }
} 