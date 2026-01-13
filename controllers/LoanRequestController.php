<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\services\LoanRequestService;
use yii\base\InvalidArgumentException;

/**
 * LoanRequestController handles loan application requests
 */
class LoanRequestController extends Controller
{
    /**
     * @var LoanRequestService
     */
    protected $loanRequestService;

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        $this->loanRequestService = new LoanRequestService();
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
                    'create' => ['POST'],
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
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Creates a new loan request
     * POST /requests
     * 
     * @return array
     */
    public function actionCreate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $data = Yii::$app->request->post();
            $loanRequest = $this->loanRequestService->create($data);

            Yii::$app->response->statusCode = 201;
            return [
                'result' => true,
                'id' => $loanRequest->id,
            ];
        } catch (InvalidArgumentException $e) {
            Yii::$app->response->statusCode = 400;
            return ['result' => false];
        }
    }
}
