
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
                    <label for="file">File</label>
                    <input type="file" name="file" class="form-control" id="file"
                        placeholder="File Upload">
                        <div></div>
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