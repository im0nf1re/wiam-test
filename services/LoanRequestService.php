<?php

namespace app\services;

use Yii;
use app\models\LoanRequest;
use yii\base\InvalidArgumentException;

/**
 * Service for managing loan requests
 */
class LoanRequestService
{
    /**
     * Creates a new loan request
     * 
     * @param array $data Request data (user_id, amount, term)
     * @return LoanRequest Created loan request model
     * @throws InvalidArgumentException If validation fails or user has approved request
     */
    public function create(array $data): LoanRequest
    {
        $model = new LoanRequest();
        $model->load($data, '');

        if (!$model->validate()) {
            throw new InvalidArgumentException('Invalid loan request data');
        }

        if ($this->userHasApprovedRequest($model->user_id)) {
            throw new InvalidArgumentException('User already has an approved request');
        }

        if (!$model->save(false)) {
            throw new InvalidArgumentException('Failed to save loan request');
        }

        return $model;
    }

    /**
     * Check if user has an approved request
     * 
     * @param int $userId User ID
     * @param int|null $excludeId Optional request ID to exclude from check
     * @return bool
     */
    public function userHasApprovedRequest(int $userId, ?int $excludeId = null): bool
    {
        $query = LoanRequest::find()
            ->where(['user_id' => $userId, 'status' => LoanRequest::STATUS_APPROVED]);

        if ($excludeId !== null) {
            $query->andWhere(['!=', 'id', $excludeId]);
        }

        return $query->exists();
    }
}
