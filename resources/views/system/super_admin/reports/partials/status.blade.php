<div class="box box-solid">
    <div class="box-header">
        <h3 class="box-title">Service Status</h3>
    </div>
    <div class="box-body">
        <table class="table table-hover">
            <tbody>
            <tr>
                <td>Binary Network Health</td>
                <td><strong>{{$stats->network_health?'OK':'REBUILD'}}</strong></td>
            </tr>

            <tr>
                <td>FF Network Health</td>
                <td><strong>{{$stats->network_ff_health?'OK':'REBUILD'}}</strong></td>
            </tr>

            <tr>
                <td>DS Network Health</td>
                <td><strong>{{$stats->network_ds_health?'OK':'REBUILD'}}</strong></td>
            </tr>

            <tr>
                <td>Registration</td>
                <td><strong>{{REGISTRATION?'ON':'OFF'}}</strong></td>
            </tr>

            <tr>
                <td>Shopping</td>
                <td><strong>{{SHOPPING?'ON':'OFF'}}</strong></td>
            </tr>

            <tr>
                <td>Network</td>
                <td><strong>{{NETWORK?'ON':'OFF'}}</strong></td>
            </tr>

            </tbody>
        </table>
    </div>
</div>