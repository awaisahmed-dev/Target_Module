<?php

namespace backend\modules\issuetracker\controllers;

use yii\web\Controller;

/**
 * Default controller for the `issuetracker` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}
