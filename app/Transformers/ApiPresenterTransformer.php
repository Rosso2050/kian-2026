<?php

namespace App\Transformers;

use League\Fractal\TransformerAbstract;
use App\Entities\ApiPresenter;

/**
 * Class ApiPresenterTransformer.
 *
 * @package namespace App\Transformers;
 */
class ApiPresenterTransformer extends TransformerAbstract
{
    /**
     * Transform the ApiPresenter entity.
     *
     * @param \App\Entities\ApiPresenter $model
     *
     * @return array
     */
    public function transform(ApiPresenter $model)
    {
        return [
            'id'         => (int) $model->id,

            /* place your other model properties here */

            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at
        ];
    }
}
