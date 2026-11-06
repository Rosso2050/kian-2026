<?php
$c_user=\Illuminate\Support\Facades\Auth::user();
$nextTc = $c_user->nodes()->count() + 1;
$nextTcName = sprintf('%03d', $nextTc);
?>
<div>
    <h3 class="text-uppercase">Add <?= $nextTcName ?></h3>
    <form method="post" class="dox-form request-pin"
          action="/network/tc/add">

        @csrf
        <div class="table-responsive">
            <table id="add-tc"
                   class="table table-bordered table-condensed dashboard-table">
                <thead>
                <tr>
                    <th style="">Name</th>
                    <th style="min-width: 130px">Package</th>
                    <th style="min-width: 130px">Up-line</th>
                    <th style="min-width: 130px">Node</th>
                    <th style="min-width: 130px">L/R</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <strong><?= $nextTcName; ?></strong>
                    </td>
                    <td>
                        <select name="package"
                                data-class="pos"
                                class="form-control enable-next select-account">
                            <option value="">Select package</option>
                            <?php foreach ($bvclasses as $bv): ?>
                                <option <?= ($bv['bv'] > $totalBv ? "disabled" : ""); ?>
                                        value="<?= $bv['id'] ?>"><?= $bv['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <select name="parent_id"
                                class="typeahead select-parent form-control" disabled></select>
                    </td>
                    <td>
                        <?php $childNodes = $c_user->nodes; ?>
                        <select name="node_id" data-class="node"
                                class="enable-next form-control" disabled>
                            <option value="">Select account</option>
                            <?php if ($childNodes->count() > 0):
                                foreach ($childNodes as $listResult): ?>
                                    <option value="<?= $listResult['id'] ?>">
                                        00<?= $listResult['name'] ?></option>
                                <?php endforeach; endif; ?>
                        </select>
                    </td>
                    <td>
                        <select name="position" data-class="pos"
                                class="select-pos form-control" disabled>
                            <option value="1">Left</option>
                            <option value="2">Right</option>
                        </select>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <button class="btn btn-primary text-white" type="submit" name="addTc">Add</button>
    </form>
    <hr>
</div>


