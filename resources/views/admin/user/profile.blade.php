<x-app-layout>
<div class="container">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
        <!-- jquery validation -->
        <div class="card card-primary">
            <div class="card-header">
            <h3 class="card-title">Profile</h3>
            </div>
            @include('admin.layouts.session')
            <!-- /.card-header -->
            <!-- form start -->
            <div class="card-body">
                <h2 class="text-lg font-medium text-gray-900 mt-3">
                            {{ __('Update Personal Information') }}
                        </h2>
            </div>
            <form id="quickForm" method="POST" action="{{Url('/admin/user/profile-update')}}">
                @csrf
                <input type="hidden" name="id" value="{{$user->id}}">
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">User Name</label>
                        <input type="text" name="name" class="form-control" value="{{$user->name}}" id="name" placeholder="User Name">
                        @error('name')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">User Email</label>
                        <input type="email" name="email" class="form-control" value="{{$user->email}}" id="email" disabled placeholder="User Email">
                        @error('email')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="card-body">
                        <h2 class="text-lg font-medium text-gray-900 mt-3">
                            {{ __('Update Password') }}
                        </h2>
                    </div>
                    <div class="form-group">
                        <label for="name">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="User Password">
                        @error('password')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password">
                        @error('password_confirm')
                            <div class="alert alert-danger">{{$message}}</div>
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
        @include('admin.profile.partials.fileupload-form')
    </div>
    <!-- /.row -->
</div><!-- /.container-fluid -->
</x-app-layout>