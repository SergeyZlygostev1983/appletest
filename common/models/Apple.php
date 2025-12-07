<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * Apple model
 *
 * @property int $id
 * @property string $color
 * @property int $created_at
 * @property int|null $fallen_at
 * @property string $status
 * @property float $size
 * @property int|null $spoiled_at
 */
class Apple extends ActiveRecord
{
    const STATUS_ON_TREE = 'on_tree';
    const STATUS_ON_GROUND = 'on_ground';
    const STATUS_SPOILED = 'spoiled';
    const STATUS_EATEN = 'eaten';
    
    const COLORS = ['green', 'red', 'yellow', 'pink', 'orange'];
    const SPOIL_HOURS = 5;
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%apple}}';
    }
    
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
            ],
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['color', 'status'], 'required'],
            [['created_at', 'fallen_at', 'spoiled_at'], 'integer'],
            [['size'], 'number', 'min' => 0, 'max' => 1],
            [['status'], 'string', 'max' => 20],
            [['color'], 'string', 'max' => 50],
            ['status', 'in', 'range' => [self::STATUS_ON_TREE, self::STATUS_ON_GROUND, self::STATUS_SPOILED, self::STATUS_EATEN]],
        ];
    }
    
    /**
     * Создание случайного яблока
     */
    public static function generateRandom()
    {
        $apple = new self();
        $apple->color = self::COLORS[array_rand(self::COLORS)];
        $apple->status = self::STATUS_ON_TREE;
        $apple->size = 1.0;
        
        // Случайная дата создания в пределах последнего месяца
        $apple->created_at = time() - rand(0, 30 * 24 * 3600);
        
        return $apple->save() ? $apple : false;
    }
    
    /**
     * Яблоко падает на землю
     */
    public function fallToGround()
    {
        if ($this->status !== self::STATUS_ON_TREE) {
            throw new \Exception('Яблоко уже не на дереве');
        }
        
        $this->status = self::STATUS_ON_GROUND;
        $this->fallen_at = time();
        
        return $this->save();
    }
    
    /**
     * Откусить часть яблока
     * @param float $percent Процент откусываемой части
     */
    public function eat($percent)
    {
        if ($this->status === self::STATUS_ON_TREE) {
            throw new \Exception('Съесть нельзя, яблоко на дереве');
        }
        
        if ($this->status === self::STATUS_SPOILED) {
            throw new \Exception('Съесть нельзя, яблоко испорчено');
        }
        
        if ($this->isSpoiled()) {
            $this->status = self::STATUS_SPOILED;
            $this->save();
            throw new \Exception('Съесть нельзя, яблоко испортилось');
        }
        
        $percent = floatval($percent);
        if ($percent <= 0 || $percent > 100) {
            throw new \Exception('Неверный процент');
        }
        
        $biteSize = $percent / 100;
        if ($biteSize > $this->size) {
            throw new \Exception('Нельзя откусить больше, чем осталось яблока');
        }
        
        $this->size -= $biteSize;
        
        if ($this->size <= 0) {
            $this->status = self::STATUS_EATEN;
            $this->delete();
            return true;
        }
        
        return $this->save();
    }
    
    /**
     * Проверка, испортилось ли яблоко
     */
    public function isSpoiled()
    {
        if ($this->status === self::STATUS_ON_TREE || 
            $this->status === self::STATUS_SPOILED ||
            $this->status === self::STATUS_EATEN) {
            return $this->status === self::STATUS_SPOILED;
        }
        
        if ($this->fallen_at && (time() - $this->fallen_at) > (self::SPOIL_HOURS * 3600)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Получить время до порчи
     */
    public function getTimeToSpoil()
    {
        if ($this->status !== self::STATUS_ON_GROUND || !$this->fallen_at) {
            return null;
        }
        
        $spoiledTime = $this->fallen_at + (self::SPOIL_HOURS * 3600);
        $timeLeft = $spoiledTime - time();
        
        return $timeLeft > 0 ? $timeLeft : 0;
    }
    
    /**
     * Получить цвет яблока
     */
    public function getColor()
    {
        return $this->color;
    }
    
    /**
     * Получить размер яблока
     */
    public function getSize()
    {
        return $this->size;
    }
    
    /**
     * Получить статус яблока
     */
    public function getStatusText()
    {
        $statuses = [
            self::STATUS_ON_TREE => 'На дереве',
            self::STATUS_ON_GROUND => 'Упало',
            self::STATUS_SPOILED => 'Испорчено',
            self::STATUS_EATEN => 'Съедено',
        ];
        
        return $statuses[$this->status] ?? 'Неизвестно';
    }
    
    /**
     * Получить CSS класс для отображения цвета
     */
    public function getColorClass()
    {
        return 'apple-' . str_replace(' ', '-', $this->color);
    }
}