<nav class="navbar navbar-default navbar-fixed-top" role="navigation">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#">User Manager</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav">
                <li><a href="#user-profile">Summary</a></li>
                <li><a href="#user-network">Network</a></li>
                <li><a href="#user-nodes">Nodes & BV</a></li>
                <li><a href="#user-balances">Balances</a></li>
                <li><a href="#user-transactions">Transactions</a></li>
            </ul>
            <form class="navbar-form navbar-right dox-form" role="search">
                <div class="form-group">
                    <input type="text"
                           class="form-control"
                           placeholder="Search"
                           value="{{$user->ref_id or ''}}"
                    >
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div><!-- /.navbar-collapse -->
    </div>
</nav>

@push('extra_css')
    <style>
        body {
            padding-top: 60px;
        }
    </style>
@endpush