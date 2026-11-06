<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 12/10/18
 * Time: 9:35 PM
 */

namespace App\Criteria;


use Illuminate\Http\Request;

class RequestCriteria extends \Prettus\Repository\Criteria\RequestCriteria
{
    protected $request;

    public function __construct(Request $request)
    {
        parent::__construct($request);

        //Let's alter the request.
        $this->manipulateRequest();
    }

    private function manipulateRequest()
    {
        // change default field to keep request as is.
        config(['repository.criteria.params.search' => 'l5-search']);

        $fields = collect($this->request->all())
            ->filter(function ($parameter, $key) {
                return substr($key, 0, 7) == 'search_';
            })->mapWithKeys(function ($param, $key) {
                return [str_replace('search_', '', str_replace('-', '.', $key)) => $param];
            });

        if ($fields->count() == 0)
            return;

        $search = $fields
            ->reject(function ($item) {
                return empty($item);
            })->mapWithKeys(function ($item, $key) {
                return [random_int(1, 1000) => $key . ':' . trim($item)];
            })->implode(';');

        // Serialize form
        $this->request
            ->merge(['l5-search' => $search]);
    }
}