<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 2019-02-22
 * Time: 00:24
 */

namespace App\Traits;


trait Exportable
{
    protected $repository;

    public function export()
    {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=contacts.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        $this->exportFile(
            $this->repository->all(['fullname', 'mobile'])->toArray());
    }

    function exportFile($records)
    {
        $heading = false;
        if (!empty($records))
            foreach ($records as $row) {
                if (!$heading) {
                    // display field/column names as a first row
                    echo implode("\t", array_keys($row)) . "\n";
                    $heading = true;
                }
                echo implode("\t", array_values($row)) . "\n";
            }
        exit;
    }
}