<?php

namespace App\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface SystemIssueRepository.
 *
 * @package namespace App\Repositories;
 */
interface SystemIssueRepository extends RepositoryInterface
{
    /**
     * Get issues by status
     *
     * @param string $status
     * @return mixed
     */
    public function getByStatus($status);

    /**
     * Get issues by user
     *
     * @param int $userId
     * @return mixed
     */
    public function getByUser($userId);

    /**
     * Get new issues count
     *
     * @return int
     */
    public function getNewIssuesCount();

    /**
     * Get solved issues count
     *
     * @return int
     */
    public function getSolvedIssuesCount();

    /**
     * Mark issue as solved
     *
     * @param int $id
     * @param string $solutionDetails
     * @return mixed
     */
    public function markAsSolved($id, $solutionDetails = null);

    /**
     * Search issues by user ref_id
     *
     * @param string $refId
     * @return mixed
     */
    public function searchByUserRefId($refId);
}