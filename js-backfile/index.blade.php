<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1>System - User</h1>
            <nav class="breadcrumb-container d-none d-sm-block d-lg-inline-block" aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        User List
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" id="searchData">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label for="userName">User Name</label>
                                {!!
                                    Form::text('fullname', old('fullname'), array('class' => 'form-control', 'id' => 'userName', 'placeholder' => 'Search for a user\'s first or last name'))
                                !!}
                            </div>
                            <div class="form-group col-md-3">
                                <label for="userEmail">User Email</label>
                                {!!
                                    Form::text('email', old('email'), array('class' => 'form-control', 'id' => 'userEmail', 'placeholder' => 'Search for user email'))
                                !!}
                            </div>
                            <div class="form-group col-md-3">
                                <label for="userGender">Gender</label>
                                {!!
                                    Form::select('gender', array('' => '',  'male' => 'laki-laki', 'female' => 'Perempuan'), '', array('class'=>'js-example-placeholder-single js-states form-control select2-single', 'id' => 'userGender',  'data-placeholder'=> 'Choose...'))
                                !!}
                            </div>
                            <div class="form-group col-md-3">
                                <label for="groupUser">User Group</label>
                                {!!
                                    Form::select('groups_id', $groups, '', array('class'=>'js-example-placeholder-single js-states form-control select2-single', 'id' => 'groupUser',  'data-placeholder'=> 'Choose...'))
                                !!}
                            </div>
                        </div>
                        <div class="float-left">
                            {{ isset($links)?getLink($links, 'User'):'' }}
                        </div>
                        <div class="float-right">
                            <button type="button" id="userSearch" class="float-left btn btn-primary d-block">Search User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->

    <!-- end page title end breadcrumb -->
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-body col-12 mb-4 data-table-rows data-tables-hide-filter">
                    <h3>User List</h3>
                    <div class="tab-pane fade" id="user-tab-content" role="tabpanel" data-module-config='{
                        "moduleName": "User",
                        "tableId": "user-table",
                        "formId": "userForm",
                        "modalId": "userFormModal",
                        "searchId": "userSearch",
                        "addButtonId": "addUser",
                        "editButtonClass": "edit-user",
                        "deleteButtonClass": "delete-user",
                        "getDataUrl": "/system/user/get-data",
                        "addUrl": "/system/user/add",
                        "editUrl": "/system/user/edit",
                        "deleteUrl": "/system/user/delete",
                        "saveUrl": "/system/user/save"
                    }'>
                        <table id="user-table" class="data-table responsive nowrap" width="100%">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>User Group</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                 </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
</div>
