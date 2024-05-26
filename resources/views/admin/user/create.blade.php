<x-app-layout>
    <div class="container">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- jquery validation -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Create New User</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form id="createForm" method="POST" action="{{ Url('/admin/user/store') }}">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">User Name</label>
                                <input type="text" name="name" class="form-control" id="name" placeholder="User Name">
                                @error('name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name">User Email</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="User Email">
                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            @if (auth()->user()->role == 'admin')
                            <div class="form-group">
                                <label for="name">Role</label>
                                <select name="role" class="form-control">
                                    <option value="">--Choose one--</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                            @if ($dealerList->count() > 0 && auth()->user()->role == 'admin')
                            <div class="form-group parent-user">
                                <label for="parent_id">Parent User</label>
                                <select name="parent_id" class="form-control">
                                    <option value="">--Choose one--</option>
                                    @foreach ($dealerList as $dealer)
                                        <option value="{{ $dealer->id }}">{{ $dealer->name }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                            <div class="form-group">
                                <label for="name">Password</label>
                                <input type="password" name="password" class="form-control" id="password"
                                    placeholder="User Password">
                                @error('password')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    id="password_confirmation" placeholder="Confirm Password">
                                @error('password_confirmation')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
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
            <!-- right column -->
            <div class="col-md-6">

            </div>
            <!--/.col (right) -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</x-app-layout>
<script>
    $(function() {
        $('#createForm [name="role"]').on('change', function(){
            if($(this).val() == 'supplier'){
                $('.parent-user').show();
            } else {
                $('.parent-user').hide();
                $('[name="parent_id"]').val('');
            }
        })
    });
</script>