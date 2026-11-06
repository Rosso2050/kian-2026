<?php

namespace App\Presenters;

use App\Transformers\ApiPresenterTransformer;
use Prettus\Repository\Presenter\FractalPresenter;

/**
 * Class ApiPresenterPresenter.
 *
 * @package namespace App\Presenters;
 */
class ApiPresenterPresenter extends FractalPresenter
{
    /**
     * Transformer
     *
     * @return \League\Fractal\TransformerAbstract
     */
    public function getTransformer()
    {
        return new ApiPresenterTransformer();
    }
}
