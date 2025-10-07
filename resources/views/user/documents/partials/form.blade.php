<style>
.ck-editor__editable_inline {
    min-height: 200px;
    /* Approx. 5 rows */
}

/* Style for the "All Users" display */
.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Make the select2 wider to accommodate "All Users" text */
.select2 {
    width: 100% !important;
}
</style>
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.documents.index") }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <form id="DocumentForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($document['id']))
            @method('PUT')
            @endif
            <input type="hidden" name="creation_type" value="{{$creation_type}}">
            @if($creation_type == "edit")
            <input type="hidden" name="document" value="{{$document['id']}}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Name') }}</div>
                                    <input name="document_name" type="text" class="form-control"
                                        placeholder="{{ __('Enter Name') }}"
                                        value="{{(!empty($document['document_name']))?$document['document_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Id') }}</div>
                                    <input name="document_id" readonly type="text" class="form-control"
                                        placeholder="{{ __('Enter Document Id') }}"
                                        value="{{(!empty($document['document_id']))?$document['document_id']: $refId }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Version (Insert Only Numbers)') }}
                                    </div>
                                    <input name="version" type="text"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                        class="form-control" placeholder="{{ __('Enter Document Version') }}"
                                        value="{{(!empty($document['version']))?$document['version']: '' }}">
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Applicable Departments') }}</div>
                                    <select class="form-control select2" name="applicable_departments[]"
                                        id="applicable_departments" multiple="">
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}" @if(in_array($department['id'],$selDepts))
                                            selected @endif>{{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Applicable Groups') }}</div>
                                    <select class="form-control select2" name="applicable_groups[]"
                                        id="applicable_groups" multiple="">
                                        @foreach($groups as $group)
                                        <option value="{{$group['id']}}" @if(in_array($group['id'],$selGroups)) selected
                                            @endif>{{$group['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Applicable Users') }}</div>
                                    <select class="form-control select2" name="applicable_users[]" id="applicable_users"
                                        multiple="">
                                        <!-- <option value="all" id="all_users_option">{{ __('All Users') }}</option> -->
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(in_array($user['id'],$selUsers)) selected
                                            @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Type') }}</div>
                                    <select class="form-control select2" @if(isset($vapt) && $vapt !="" )
                                        {{ 'readonly' }} @endif name="category_id">
                                        <option value="">Please Select</option>
                                        @foreach(categories('document') as $category)
                                        <option value="{{$category['id']}}" @if(isset($vapt) && $category['id']=='12' )
                                            {{ 'selected' }} @endif>{{$category['name']}}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Name') }}</div>
                                    <input name="document_name" type="text" class="form-control"
                                        placeholder="{{ __('Enter Name') }}"
                                        value="{{(!empty($document['document_name']))?$document['document_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Id') }}</div>
                                    <input name="document_id" readonly type="text" class="form-control"
                                        placeholder="{{ __('Enter Document Id') }}"
                                        value="{{(!empty($document['document_id']))?$document['document_id']: $refId }}">
                                </div>

                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document Version (Insert Only Numbers)') }}
                                    </div>
                                    <input name="version" type="text"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                        class="form-control" placeholder="{{ __('Enter Document Version') }}"
                                        value="{{(!empty($document['version']))?$document['version']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Short Description') }}</div>
                                    <textarea class="form-control" minlength="30" name="short_description"
                                        placeholder="{{ __('Enter Short Description...') }}"></textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Document have previous versions?') }}</div>
                                    <select class="form-control select2" name="previous_version">
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>

                            </div>

                            @include('user.documents.partials.previous_versions')

                            <br>
                            <div class="row g-3">
                                @if($creation_type=="upload" || $creation_type=="create")
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Owner') }}</div>
                                    <select class="form-control select2" name="owner">
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(isset($user['department']['id']))
                                            data-owner_department="{{$user['department']['name']}}" @else
                                            data-owner_department="" @endif @if(isset($user['department']['hod_info']))
                                            data-hod="{{$user['department']['hod_info']['name']}}" @else data-hod=""
                                            @endif @if(auth()->user()->id==$user['id']) selected
                                            @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                    <p>{{ __('Note: Please select owner from above list if you are not owner of this document')}}
                                    </p>
                                </div>
                                @else
                                <input type="hidden" name="owner" value="{{auth()->user()->id}}">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Owner') }}</div>
                                    <p class="form-control">{{auth()->user()->name}}</p>
                                </div>
                                @endif
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <p class="form-control" id="OwnerDept">
                                        @if(isset(auth()->user()->department->name))
                                        {{auth()->user()->department->name}}
                                        @else
                                        <span style="color:red;">{{ __('Department not found') }}</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Head of Department (HOD)') }}</div>
                                    <p class="form-control" id="HOD">
                                        @if(isset(auth()->user()->department->hod_info->name))
                                        {{auth()->user()->department->hod_info->name}}
                                        @else
                                        <span style="color:red;">{{ __('No HOD found') }}</span>
                                        @endif
                                    </p>
                                </div>

                            </div>
                            @if($creation_type=="upload")
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Upload Date') }}</div>
                                    <input name="upload_date" max="9999-12-31" type="date" min="{{ date('Y-m-d') }}"
                                        class="form-control"
                                        value="{{(!empty($document['upload_date']))?$document['upload_date']: date('Y-m-d')}}"
                                        onclick="this.showPicker()">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Upload Document') }}</div>
                                    <input type="file" id="file" name="file" class="form-control">
                                    <div id="error-message" style="color: red;"></div>
                                </div>

                            </div>
                            @endif
                            <br>
                            <div class="row g-3">
                                <div class="col-md-6" id="ReviewerDiv">
                                    <div class="form-label required">{{ __('Reviewer') }}</div>
                                    <select class="form-control select2" name="reviewer">
                                        <option value="">Please Select</option>
                                        @foreach($users as $user)
                                        @if(auth()->user()->id != $user['id'])
                                        <option value="{{$user['id']}}">{{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3" id="ApplicableList">
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-label required">{{ __('Classification') }}</div>
                                    <select class="form-control select2" name="classification">
                                        <option value="">Select</option>
                                        @foreach(masters('document_classifications') as $classification)
                                        <option value="{{$classification['value']}}">{{$classification['value']}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Applicable Departments') }}</div>
                                    <select class="form-control select2" name="applicable_departments[]"
                                        id="applicable_departments" multiple="">
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}">{{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Applicable Groups') }}</div>
                                    <select class="form-control select2" name="applicable_groups[]"
                                        id="applicable_groups" multiple="">
                                        @foreach($groups as $group)
                                        <option value="{{$group['id']}}">{{$group['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Applicable Users') }}</div>
                                    <select class="form-control select2" name="applicable_users[]" id="applicable_users"
                                        multiple="">
                                        <!-- <option value="all" id="all_users_option">{{ __('All Users') }}</option> -->
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}">{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            @if($creation_type=="create")
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Create Document') }}</div>
                                    <textarea rows="5" id="tinymce-mytextarea" name="document_description"
                                        class="form-control ck-editor__editable_inline">{{(!empty($document['document_description']))?$document['document_description']: '' }}</textarea>
                                </div>
                            </div>
                            <script>
                            // ClassicEditor
                            //     .create(document.querySelector('#tinymce-mytextarea'))
                            //     .catch(error => {
                            //         console.error(error);
                            //     });
                            </script>
                            @endif
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </form>
    </div>
</div>