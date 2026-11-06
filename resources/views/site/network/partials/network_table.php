<div class="table-responsive">
    <table class="table table-hover dashboard-table">
        <thead>
        <tr>
            <th width="60">#</th>
            <th width="60">ID</th>
            <th width="60"><?= L::account ?></th>
            <th width="60"><?= L::activation ?></th>
            <th><?= L::name ?></th>
<!--            <th>--><?//= L::phone ?><!--</th>-->
            <th width="60">BV (L)</th>
            <th width="60">BV (R)</th>
            <th><?= L::date ?></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($nodes as $key=>$node):

            ?>
            <tr class="<?= $node->name == 1 ? 'account-001' : '' ?>">
                <td><?= $nodes->firstItem()+$key ?></td>
                <td><?= $node->user->ref_id ?></td>
                <td><?= sprintf('%03d', $node->name) ?></td>
                <td><?= $node->activation_package['name'] ?></td>
                <td class="text-capitalize"><?= $node->user->fullname ?></td>
<!--                <td>--><?//= '-' ?><!--</td>-->
                <td><?= $node->actual_bv->get(1) ?></td>
                <td><?= $node->actual_bv->get(2) ?></td>
                <td><?= $node->user->timestamp->format(DATE_FORMAT) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div>
    <?php
    $paginator = $nodes->appends($_GET);
    include __DIR__ . "/../pagination.php";
    ?>
</div>