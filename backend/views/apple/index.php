<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

$this->title = 'Яблоки';
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="apple-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Сгенерировать случайные яблоки', ['generate-random'], [
            'class' => 'btn btn-success',
            'data' => [
                'confirm' => 'Создать случайные яблоки?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            
            'id',
            [
                'attribute' => 'color',
                'content' => function($model) {
                    return Html::tag('span', $model->color, [
                        'class' => 'label',
                        'style' => 'background-color: ' . $model->color . '; color: white; padding: 2px 8px; border-radius: 4px;',
                    ]);
                },
            ],
            [
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->getStatusText();
                },
            ],
            [
                'attribute' => 'size',
                'value' => function($model) {
                    return round($model->size * 100, 2) . '%';
                },
            ],
            [
                'attribute' => 'created_at',
                'format' => 'datetime',
            ],
            [
                'attribute' => 'fallen_at',
                'format' => 'datetime',
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function($model) {
                    $buttons = [];
                    
                    // Кнопка упасть
                    if ($model->status === \common\models\Apple::STATUS_ON_TREE) {
                        $buttons[] = Html::a('Упасть', ['fall', 'id' => $model->id], [
                            'class' => 'btn btn-sm btn-warning',
                            'data' => [
                                'confirm' => 'Заставить яблоко упасть?',
                                'method' => 'post',
                            ],
                        ]);
                    }
                    
                    // Форма откусить
                    if ($model->status === \common\models\Apple::STATUS_ON_GROUND && !$model->isSpoiled()) {
                        $buttons[] = Html::beginForm(['eat', 'id' => $model->id], 'post', [
                            'style' => 'display: inline-block;',
                        ]);
                        $buttons[] = Html::input('number', 'percent', 10, [
                            'min' => 1,
                            'max' => 100,
                            'step' => 1,
                            'style' => 'width: 70px;',
                            'class' => 'form-control form-control-sm d-inline-block',
                        ]);
                        $buttons[] = Html::submitButton('Откусить %', [
                            'class' => 'btn btn-sm btn-primary',
                            'style' => 'margin-left: 5px;',
                        ]);
                        $buttons[] = Html::endForm();
                    }
                    
                    // Кнопка удалить
                    $buttons[] = Html::a('Удалить', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-sm btn-danger',
                        'data' => [
                            'confirm' => 'Удалить яблоко?',
                            'method' => 'post',
                        ],
                    ]);
                    
                    return implode(' ', $buttons);
                },
            ],
        ],
    ]); ?>

</div>