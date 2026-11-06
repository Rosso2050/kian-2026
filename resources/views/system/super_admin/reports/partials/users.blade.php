<div class="box box-solid">
    <div class="box-header">
        <h3 class="box-title">Users</h3>
    </div>
    <div class="box-body">
        <table class="table table-hover">
            <tbody>
            <tr>
                <td>Total Users (In Network)</td>
                <td>{{$users->total}}</td>
            </tr>
            <tr>
                <td>Total Active Users (In Network)</td>
                <td>{{$users->active_total}}</td>
            </tr>
            <tr>
                <td><h4>Packages (Nodes)</h4></td>
                <td></td>
            </tr>
            @foreach($users->packages as $name=>$total)
                <tr>
                    <td>{{$name}}</td>
                    <td>{{$total}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>