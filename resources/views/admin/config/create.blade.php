<x-app-layout>
<div class="container">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
        <!-- jquery validation -->
        <div class="card card-primary">
            <div class="card-header">
            <h3 class="card-title">Create New Configuration</h3>
            </div>
            @if ($errors->any())
                <ul class="mt-3">
                    @foreach ($errors->all() as $error)
                        <li class="text-danger">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" method="POST" action="{{Url('/admin/configuration/store')}}">
                @csrf
                <div class="card-body">
                    @foreach($configList as $config)
                        <div class="form-group">
                            <label for="{{$config->info_key}}">{{ucwords(str_replace('_',' ',$information->info_key))}}</label>
                            <input type="text" name="{{$config->info_key}}" class="form-control" id="info_value" value="{{$information->info_value}}" />
                        </div>
                    @endforeach
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <input type="submit" class="btn btn-primary" value="Save">
                </div>
            </form>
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