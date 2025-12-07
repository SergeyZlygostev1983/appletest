<?php

use common\models\Apple;

// Пример использования
$apple = new Apple();
$apple->color = 'green';
$apple->status = Apple::STATUS_ON_TREE;
$apple->size = 1.0;
$apple->created_at = time();

if ($apple->save()) {
    echo "Цвет яблока: " . $apple->color . "<br>";
    
    try {
        $apple->eat(50); // Должно бросить исключение
    } catch (Exception $e) {
        echo "Ошибка: " . $e->getMessage() . "<br>";
    }
    
    echo "Размер яблока: " . $apple->size . "<br>";
    
    $apple->fallToGround(); // Падаем
    $apple->eat(25); // Откусываем 25%
    echo "Размер яблока после укуса: " . $apple->size . "<br>";
}