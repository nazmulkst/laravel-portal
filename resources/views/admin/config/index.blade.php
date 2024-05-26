<x-app-layout>
<div class="container-fluid listpage">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All Config lists</h3>
                        <a class="btn btn-primary float-right listbutton" href="{{Url('/admin/config/edit')}}">Edit
                            Information</a>
                    </div>
                    @include('admin.layouts.session')
                    <div class="p-3">
                        <table id="categorylist" class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th>Config Key</th>
                                <th>Config Value</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach($configList as $config){ ?>
                            <tr>
                                <td>{{ucwords(str_replace('_',' ',$config->config_key))}}</td>
                                <td><?= $config->config_value; ?></td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.card -->
            </div>
            <!--/.col (left) -->
            <!-- right column -->
            <div class="col-md-6">

            </div>
            <!--/.col (right) -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</x-app-layout>