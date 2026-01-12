<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\timetrack\models\TimeEntry;
use yii\data\ArrayDataProvider;
use backend\modules\timetrack\models\Provider;
?>

<?php 
        $supervisor_id = Yii::$app->user->role == "provider"? Yii::$app->user->id: Yii::$app->request->get('TimeEntrySearch')['provider_id'];
        if(Yii::$app->request->get('TimeEntrySearch')['type'] == 110): // NP Supervision?>
                <?php  
                    extract (TimeEntry::getNPStats($supervisor_id, Yii::$app->request->get('_month'), Yii::$app->request->get('_year')));
                                ?>
            <div class="card-body p-0">
            <!-- Key Metrics Section -->
            <div class="p-3">
                <h2>Supervision Summary</h2>
                <!-- Summary Widgets: Providers, Clients, Locations -->
                
                <div class="row mb-4">
                    <?php if($midlevel):?>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-success">
                            <div class="inner">
                                <h3><?php echo $midlevel?></h3>
                                <p>Mid-level Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                       
                    </div>
                    <?php endif;?>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-info">
                            <div class="inner">
                                <h3><?php echo $overage;?></h3>
                                <p>Overage Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-danger">
                            <div class="inner">
                                <h3><?php echo $chartReviewes?></h3>
                                <p>Chart Reviewes Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-secondary">
                            <div class="inner">
                                <h3><?php echo $midlevel+$overage+$chartReviewes;?></h3>
                                <p>Total Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                <?php 
                // Add check for dollar amount permission
                if(Yii::$app->user->can('viewDollarAmount')):?>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-secondary">
                            <div class="inner">
                                <h3>$<?php echo $totalDueAmount;?></h3>
                                <p>Total Due Amount</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                <?php endif;?>    
                </div>


                 <div class="row mb-4">
                        <div class="col-lg-12">
                            <h2>Supervision Breakdown</h2>
                            <?php 
                                 $supervisionDataProvider = new ArrayDataProvider([
                                    'allModels' => TimeEntry::getNPBreakDown($supervisor_id, Yii::$app->request->get('_month'), Yii::$app->request->get('_year')),
                                    'pagination' => [
                                        'pageSize' => 10, // Items per page
                                    ],
                                    'sort' => [
                                        'attributes' => ['provider_id', 'sum_hours'], // Allow sorting by these columns
                                    ],
                                ]);
                            ?>
                            <?php echo GridView::widget([
                                    'layout' => "{items}\n{pager}",
                                    'options' => [
                                        'class' => ['gridview', 'table-responsive'],
                                    ],
                                    'tableOptions' => [
                                        'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                                    ],
                                    'id'=>'supervsion-provider-grid',
                                    'showFooter' => true,
                                    'dataProvider' => $supervisionDataProvider,
                                    
                                    
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        
                                        ['attribute'=> 'provider_id', 'label'=>'Provider', 'value'=> function($model) 
                                            { return Provider::find()->where(['id'=>$model['provider_id']])->one()->title; 
                                            },
                                        ], 
                                        
                                        ['attribute'=> 'sum_hours', 'label'=>'Supervision Hours',
                                         'footer' => TimeEntry::getTotal($supervisionDataProvider->models, 'sum_hours'),
                                        ]
                                    ]
                            ]);?>    

                        </div>
                 </div>
            </div>


            <?php endif;?>