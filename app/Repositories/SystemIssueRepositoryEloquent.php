<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\SystemIssueRepository;
use App\Entities\SystemIssue;
use App\Entities\User;

/**
 * Class SystemIssueRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class SystemIssueRepositoryEloquent extends BaseRepository implements SystemIssueRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return SystemIssue::class;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

    /**
     * Get issues by status
     *
     * @param string $status
     * @return mixed
     */
    public function getByStatus($status)
    {
        return $this->model->where('status', $status)
                          ->with('user')
                          ->orderBy('created_at', 'desc')
                          ->get();
    }

    /**
     * Get issues by user
     *
     * @param int $userId
     * @return mixed
     */
    public function getByUser($userId)
    {
        return $this->model->where('user_id', $userId)
                          ->orderBy('created_at', 'desc')
                          ->get();
    }

    /**
     * Get new issues count
     *
     * @return int
     */
    public function getNewIssuesCount()
    {
        return $this->model->where('status', SystemIssue::STATUS_NEW)->count();
    }

    /**
     * Get solved issues count
     *
     * @return int
     */
    public function getSolvedIssuesCount()
    {
        return $this->model->where('status', SystemIssue::STATUS_SOLVED)->count();
    }

    /**
     * Mark issue as solved
     *
     * @param int $id
     * @param string $solutionDetails
     * @return mixed
     */
    public function markAsSolved($id, $solutionDetails = null)
    {
        $data = ['status' => SystemIssue::STATUS_SOLVED];
        
        if ($solutionDetails) {
            $data['solution_details'] = $solutionDetails;
        }
        
        return $this->update($data, $id);
    }

    /**
     * Search issues by user ref_id
     *
     * @param string $refId
     * @return mixed
     */
    public function searchByUserRefId($refId)
    {
        return $this->model->whereHas('user', function($query) use ($refId) {
            $query->where('ref_id', 'like', '%' . $refId . '%');
        })->with('user')->get();
    }

    /**
     * Get paginated issues with user relationship
     *
     * @param int $perPage
     * @return mixed
     */
    public function getPaginatedWithUser($perPage = 15)
    {
        return $this->model->with('user')
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage);
    }
}