<?php

namespace backend\controllers;

use Yii;
use common\models\Apple;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

class AppleController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Только авторизованные пользователи
                    ],
                ],
            ],
        ];
    }

    /**
     * Список яблок
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Apple::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Создание случайных яблок
     */
    public function actionGenerateRandom()
    {
        $count = rand(1, 10);
        $generated = 0;
        
        for ($i = 0; $i < $count; $i++) {
            if (Apple::generateRandom()) {
                $generated++;
            }
        }
        
        Yii::$app->session->setFlash('success', "Создано {$generated} яблок");
        return $this->redirect(['index']);
    }

    /**
     * Падение яблока
     */
    public function actionFall($id)
    {
        $apple = $this->findModel($id);
        
        try {
            if ($apple->fallToGround()) {
                Yii::$app->session->setFlash('success', 'Яблоко упало на землю');
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
        
        return $this->redirect(['index']);
    }

    /**
     * Откусить яблоко
     */
    public function actionEat($id)
    {
        $apple = $this->findModel($id);
        $percent = Yii::$app->request->post('percent', 0);
        
        try {
            if ($apple->eat($percent)) {
                Yii::$app->session->setFlash('success', 'Яблоко откушено');
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
        
        return $this->redirect(['index']);
    }

    /**
     * Удалить яблоко
     */
    public function actionDelete($id)
    {
        $apple = $this->findModel($id);
        
        try {
            if ($apple->delete()) {
                Yii::$app->session->setFlash('success', 'Яблоко удалено');
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
        
        return $this->redirect(['index']);
    }

    /**
     * Найти модель
     */
    protected function findModel($id)
    {
        if (($model = Apple::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Яблоко не найдено');
    }
}