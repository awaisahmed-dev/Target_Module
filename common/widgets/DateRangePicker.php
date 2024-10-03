<?php
namespace common\widgets;

use yii\base\Widget;
use kartik\date\DatePicker;

class DateRangePicker extends Widget
{
    public $model;
    public $attribute;

    public function run()
    {
        return DatePicker::widget([
            'model' => $this->model,
            'attribute' => $this->attribute,
            'type' => DatePicker::TYPE_COMPONENT_APPEND,
            'pluginOptions' => [
                'format' => 'dd-mm-yyyy',
                'showMeridian' => true,
                'todayBtn' => true,
                'endDate' => '0d',
            ]
        ]);
    }
}
