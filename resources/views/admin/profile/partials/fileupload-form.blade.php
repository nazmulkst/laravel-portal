
<div class="col-md-12">
    <!-- jquery validation -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Upload File</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form id="createForm" method="POST" action="{{ Url('/admin/user/fileupload') }}" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="file_upload">File</label>
                    <input type="file" name="file_upload" class="form-control" id="file_upload"
                        placeholder="File Upload">
                        @error('file_upload')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                        <?php if ($uploadFile){ ?>
                        <div>
                            <a href="{{ asset('files/uploads/'.$uploadFile->filename) }}">Download</a>
                        </div>
                        <?php } ?>
                </div>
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