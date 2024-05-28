<x-app-layout>
<div class="container">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- jquery validation -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">User</h3>
                    </div>
                    @if ($errors->any())
                        <ul class="mt-3">
                            @foreach ($errors->all() as $error)
                                
                            @endforeach
                        </ul>
                    @endif
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form id="editForm" method="POST" action="{{ Url('/admin/user/update') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $user->id }}">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">User Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" id="name"
                                    placeholder="User Name">
                                @error('name')
                                    <div class="alert alert-danger">{{$error}}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name">User Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                    id="email" disabled placeholder="User Email">
                                @error('email')
                                    <div class="alert alert-danger">{{$error}}</div>
                                @enderror
                            </div>
                            @if (auth()->user()->role == 'admin')
                            <div class="form-group">
                                <label for="name">Role</label>
                                <select name="role" class="form-control">
                                    <option value="">--Choose one--</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}" <?php if ($user->role == $role) {
    echo 'selected';
} ?>>{{ $role }}</option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="alert alert-danger">{{$error}}</div>
                                @enderror
                            </div>
                            @endif
                            @if ($dealerList->count() > 0 && auth()->user()->role == 'admin')
                            <div class="form-group parent-user hidden">
                                <label for="parent_id">Parent User</label>
                                <select name="parent_id" class="form-control">
                                    <option value="">--Choose one--</option>
                                    @foreach ($dealerList as $dealer)
                                        <option value="{{ $dealer->id }}" <?php if($user->parent_id == $dealer->id) echo 'selected'; ?>>{{ $dealer->name }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <div class="alert alert-danger">{{$error}}</div>
                                @enderror
                            </div>
                            @endif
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
        if($('#editForm [name="role"]').val() == 'supplier'){
            $('.parent-user').show();
        }
        $('#editForm [name="role"]').on('change', function(){
            if($(this).val() == 'supplier'){
                $('.parent-user').show();
            } else {
                $('.parent-user').hide();
            }
        })
    });
</script>