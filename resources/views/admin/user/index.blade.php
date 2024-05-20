<x-app-layout>
<div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All User lists</h3>
                        <a class="btn btn-primary float-right listbutton" href="{{ Url('/admin/user/create') }}">Add New
                            User</a>
                    </div>
                    <div class="p-3">
                        <table id="contactList" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>User Name</th>
                                    <th>User Email</th>
                                    <th>User Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($userList as $user){ ?>
                                <tr>
                                    <td><?= $user->id ?></td>
                                    <td><?= $user->name ?></td>
                                    <td><?= $user->email ?></td>
                                    <td><?= $user->role ?></td>
                                    <td>
                                        @if (auth()->user()->role == 'admin')
                                        <a class="btn btn-danger mt-3" href="{{ Url('/admin/user/delete', $user->id) }}"><i
                                                class="fas fa-trash fa-fw"></i>Delete</a>
                                        @endif
                                        <a class="btn btn-info mt-3" href="{{ Url('/admin/user/edit', $user->id) }}"><i
                                                    class="fas fa-pen fa-fw"></i>Edit</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.card -->
            </div>
            <!--/.col (left) -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</x-app-layout>
