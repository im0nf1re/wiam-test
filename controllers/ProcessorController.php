<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\services\LoanProcessingService;

/**
 * ProcessorController handles loan request processing
 */
class ProcessorController extends Controller
{
    /**
     * @var LoanProcessingService
     */
    protected $loanProcessingService;

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        $this->loanProcessingService = new LoanProcessingService();
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'index' => ['GET'],
                ],
            ],
            [
                'class' => \yii\filters\ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
        ];
    }

    /**
     * Processes pending loan requests
     * GET /processor?delay=5
     * 
     * @return array
     */
    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $delay = (int) Yii::$app->request->get('delay', 0);
        $this->loanProcessingService->processPendingRequests($delay);

        return ['result' => true];
    }
}
