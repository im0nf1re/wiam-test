<?php

namespace app\services;

use Yii;
use app\models\LoanRequest;
use yii\base\Exception;

/**
 * Service for processing loan requests
 */
class LoanProcessingService
{
    /**
     * @var LoanRequestService
     */
    protected $loanRequestService;

    /**
     * {@inheritdoc}
     */
    public function __construct()
    {
        $this->loanRequestService = new LoanRequestService();
    }

    /**
     * Processes all pending loan requests
     * 
     * @param int $delay Delay in seconds to emulate processing time
     * @return int Number of processed requests
     */
    public function processPendingRequests(int $delay = 0): int
    {
        if ($delay < 0) {
            $delay = 0;
        }

        $pendingRequests = LoanRequest::find()
            ->where(['status' => LoanRequest::STATUS_PENDING])
            ->all();

        $processedCount = 0;

        foreach ($pendingRequests as $request) {
            // Emulate processing time
            if ($delay > 0) {
                sleep($delay);
            }

            try {
                $this->processRequest($request);
                $processedCount++;
            } catch (Exception $e) {
                Yii::error('Error processing loan request ' . $request->id . ': ' . $e->getMessage());
            }
        }

        return $processedCount;
    }

    /**
     * Processes a single loan request
     * 
     * @param LoanRequest $request Loan request to process
     * @return void
     * @throws Exception If processing fails
     */
    protected function processRequest(LoanRequest $request): void
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Reload request to get latest state
            $request->refresh();

            // Check if request is still pending (could have been processed by another process)
            if ($request->status !== LoanRequest::STATUS_PENDING) {
                $transaction->rollBack();
                return;
            }

            // Determine request status
            $newStatus = $this->determineRequestStatus($request);
            $request->status = $newStatus;

            if (!$request->save(false)) {
                throw new Exception('Failed to save loan request status');
            }

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Determines the status for a loan request (approved or declined)
     * 
     * @param LoanRequest $request Loan request
     * @return string Status (approved or declined)
     */
    protected function determineRequestStatus(LoanRequest $request): string
    {
        // Check if user already has an approved request (excluding current request)
        if ($this->loanRequestService->userHasApprovedRequest($request->user_id, $request->id)) {
            // User already has approved request, decline this one
            return LoanRequest::STATUS_DECLINED;
        }

        // 10% probability of approval
        $random = mt_rand(1, 100);
        if ($random <= 10) {
            return LoanRequest::STATUS_APPROVED;
        }

        return LoanRequest::STATUS_DECLINED;
    }
}
