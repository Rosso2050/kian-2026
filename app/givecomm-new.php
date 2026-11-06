<?php




$dbLink = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checks Report</title>
    <link rel="stylesheet" type="text/css" href="<?= WEBSITE_URL ?>/stylesheets/app.css">
</head>
<body>
<div id="main">
    <header class="">

    </header>
    <div class="container">
        <?php
        $commission = new TreeManager($dbLink);
        $paycheck = new Paycheck($dbLink);
        $treeView = new TreeView($dbLink);
        //        die();
        //        $treeView->rebuild_tree(-1, 1);

        $date_format = 'D M j G:i:s T Y';

        $primaryNode = $treeView->getPrimaryNode(ADMINUID);


        $fetch_start_time = microtime(true);

        $array = \App\Entities\UserNodeBv::
        with(['node', 'node.user', 'node.bv'])
            ->where(
                [
                    ['bv_left', '>=', 10],
                    ['bv_right', '>=', 10]
                ]
            )
            ->orWhere('bv_left', '<', 0)
            ->orWhere('bv_right', '<', 0)
            ->get();

        $fetch_end_time = microtime(true);

        $fetch_time = $fetch_end_time - $fetch_start_time;

        $start_time = new DateTime();
        print("<div class='panel panel-primary'>");
        print("<div class=\"panel-heading\">Stats</div>");
        print("<div class=\"panel-body\">");
        print ("<pre>Fetch time: $fetch_time seconds</pre>");
        print ("<pre>Start time: {$start_time->format($date_format)}</pre>");
        print ("<pre>Nodes: {$array->count()}</pre>");
        print ("</div>");
        print ("</div>");

        $accepted_count = 0;
        $rejected_count = 0;

        foreach ($array as $item) {
            $node = $item->node;

            if ($node->uid == 25)
                continue;

            if ($node->active == 0)
                continue;

            $accepted_count++;

            $user = $item->node->user;

            $b_time = microtime(true);
            $data = $commission->NewWeeklyCommission($node, $node->bv, false);
            $a_time = microtime(true);

            if (count($data) > 0) {
                $main_class = 'panel-default';

                if (isset($data['has_checks']))
                    $main_class = 'panel-success';

                if (isset($data['has_error']))
                    $main_class = 'panel-danger';

                print("<div class='panel $main_class'>");
                print("<div class=\"panel-heading\">$accepted_count - {$user->ref_id}: 00{$node->name}</div>");
                print("<div class=\"panel-body\">");

                foreach ($data as $datum) {
                    $class = '';

                    if (isset($datum['class']))
                        $class = $datum['class'];

                    print ("<pre class='$class'>{$datum['name']}");
                    if ($datum['value'] !== null) {
                        if (is_array($datum['value'])) {
                            print ': ';
                            print_r($datum['value']);
                        } else {
                            print (": " . $datum['value']);
                        }
                    }
                    print "</pre>";
                }

                $e_time = $a_time - $b_time;
                print ("<pre>Elapsed Time: $e_time seconds</pre>");

                print("</div>");
                print("</div>");

            }
        }

        //footer dialog
        $end_time = new DateTime();
        $time_elapsed = date_diff($start_time, $end_time);
        $totals = $commission->totals();
        print("<div class='panel panel-primary'>");
        print("<div class=\"panel-heading\">End</div>");
        print("<div class=\"panel-body\">");
        print ("<pre>End Time: {$end_time->format($date_format)}</pre>");
        print ("<pre>Elapsed Time: $time_elapsed->h hours, $time_elapsed->i minutes, $time_elapsed->s seconds</pre>");
        print ("<pre>Processed Nodes: $accepted_count</pre>");
        print ("<pre>Accepted Nodes: {$totals['processed']}</pre>");
        print ("<pre>Rejected Nodes: {$totals['rejected']}</pre>");
        print ("<pre>Earned Nodes: {$totals['earned']}</pre>");
        print ("<pre>Error Nodes: {$totals['error']}</pre>");
        print ("<pre>E-money Checks: {$totals['e-money']}</pre>");
        print ("<pre>Cycle Checks: {$totals['cycle']}</pre>");
        print ("<pre>Flashout Checks: {$totals['flash']}</pre>");
        print ("</div>");
        print ("</div>");

        ?>
    </div>
</div>
</body>
</html>