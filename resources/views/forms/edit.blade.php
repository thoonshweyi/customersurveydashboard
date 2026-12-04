@extends("layouts.adminindex")

@section("content")
    {{-- @dd($errors) --}}
     <!-- Start Page Content Area -->
     <div id="contentarea" class="container-fluid">
          <div class="col-md-12">
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
                @endif

                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
{{--
                <div class="row" style="position: sticky;  top: 0;
                                        background-color: green;
                                        border: 2px solid #4CAF50;">
                    <div class="col-md-12 text-end">
                        <button type="button" class="btn btn-primary">Update</button>
                    </div>
                </div> --}}


                <div class="form-tools">
                    <a target="_blank" href="{{ route("forms.show",$form['id']) }}" class="toolboxitems add-btn text-info" title="Preview"><i class="fas fa-eye"></i></a>
                    <a href="#responderlinksmodal" data-bs-toggle="modal" class="toolboxitems add-btn text-secondary" title="Responder Links"><i class="fas fa-link"></i></a>
                    <a href="#notificationsmodal" data-bs-toggle="modal" class="toolboxitems add-btn text-secondary" title="Notifications"><i class="fas fa-bell"></i></a>
                    <button type="button" class="btn btn-md btn-outline-primary" data-bs-target="#publishedmodal" data-bs-toggle="modal">Published <i class="fas fa-sliders-h mx-2"></i></button>
                </div>

                <div class="container csform-container mt-0">
                    <form id="updateform" action="{{ route("forms.update",$form['id']) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="csform-header">
                            {{-- <h2 class="mb-2">Customer Satisfaction Survey</h2> --}}
                            <input
                            type="text"
                            class="form-control underline-only maintitle-input mb-2"
                            name="title"
                            value="{{ old('title', $form['title']) }}"
                            />
                            <input
                            type="text"
                            class="form-control underline-only"
                            name="description"
                            value="{{ old('description', $form['description']) }}"
                            placeholder="Form description"
                            />
                        </div>

                        <div class="required-text">
                        * Indicates required question
                        </div>


                        <div class="section-container">
                            <a href="javascript:void(0) " id="addsection-btn" class="toolboxitems addsection-btn d-none" title="Add Section">
                                <i class="section-divider">
                                    <div class="divider-lines"></div>
                                    <div class="divider-lines"></div>
                                </i>
                            </a>



                            @php
                                $oldSections = old('sections', []);
                                // dd($oldSections);
                            @endphp




                            @foreach ($formattedForm['sections'] as $sectionIndex => $section)
                                <div class="section" data-section-index="{{ $sectionIndex }}" data-question-count="{{ count($section['questions'] ?? []) }}">
                                    <input type="hidden" name="sections[{{ $sectionIndex }}][id]" value="{{ $section['id'] }}">
                                    <div class="d-flex justify-content-between mt-2">
                                        <h6 class="section-header m-0">Section {{ $sectionIndex + 1 }}</h6>
                                    </div>

                                    <div class="section-card">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input
                                                    type="text"
                                                    id="section"
                                                    name="sections[{{ $sectionIndex }}][title]"
                                                    class="form-control underline-only title-input question"
                                                    value="{{ $section['title'] ?? '' }}"
                                                    placeholder="Section"
                                                />
                                            </div>
                                            <div class="col-lg-12 mt-2">
                                                <input
                                                    type="text"
                                                    name="sections[{{ $sectionIndex }}][description]"
                                                    class="form-control underline-only option-input options"
                                                    value="{{ $section['description'] ?? '' }}"
                                                    placeholder="Section description"
                                                />
                                            </div>


                                        </div>
                                         <div class="toolboxs">
                                                <a href="javascript:void(0)" class="toolboxitems add-btn"><i class="fas fa-plus-circle"></i></a>
                                                <a href="javascript:void(0)" class="toolboxitems addsection-btn" title="Add Section">
                                                    <i class="section-divider">
                                                        <div class="divider-lines"></div>
                                                        <div class="divider-lines"></div>
                                                    </i>
                                                </a>
                                                <a href="javascript:void(0)" class="toolboxitems removesection-btns" title="Remove Section"><i class="fas fa-trash-alt fa-sm text-danger"></i></a>
                                        </div>
                                    </div>

                                    <div class="question-container">
                                        @foreach ($section['questions'] ?? [] as $questionIndex => $question)
                                            <div class="csform-card mb-4" data-question-index="{{ $questionIndex }}" data-option-count="{{ count($question['options'] ?? []) }}">
                                                <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][id]" value="{{ $question['id'] }}">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input
                                                            type="text"
                                                            id="question"
                                                            name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][name]"
                                                            class="form-control underline-only title-input question"
                                                            value="{{ $question['name'] ?? '' }}"
                                                            placeholder="Question"
                                                        />
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][type]" class="form-select question_type">
                                                            <option value="text" {{ ($question['type'] ?? '') == 'text' ? 'selected' : '' }}>Short Answer</option>
                                                            <option value="date" {{ ($question['type'] ?? '') == 'date' ? 'selected' : '' }}>Date</option>
                                                            <option value="textarea" {{ ($question['type'] ?? '') == 'textarea' ? 'selected' : '' }}>Paragraph</option>
                                                            <option value="radio" {{ ($question['type'] ?? '') == 'radio' ? 'selected' : '' }}>Multiple Choice</option>
                                                            <option value="checkbox" {{ ($question['type'] ?? '') == 'checkbox' ? 'selected' : '' }}>Checkboxes</option>
                                                            <option value="selectbox" {{ ($question['type'] ?? '') == 'selectbox' ? 'selected' : '' }}>Dropdown</option>
                                                            <option value="rating" {{ ($question['type'] ?? '') == 'rating' ? 'selected' : '' }}>Rating</option>
                                                            <option value="file" {{ ($question['type'] ?? '') == 'file' ? 'selected' : '' }}>File Upload</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-12 mt-2 option-container">
                                                        @php
                                                                $iconClass = 'far fa-circle'; // default icon
                                                                $addOptionClass = '';
                                                                $optiontext = '';

                                                                switch ($question['type']) {
                                                                    case 'checkbox':
                                                                        $iconClass = 'far fa-square';
                                                                        $addOptionClass = 'checkboxs';
                                                                        break;
                                                                    case 'selectbox':
                                                                        $iconClass = 'fas fa-chevron-down';
                                                                        $addOptionClass = 'selectboxs';
                                                                        break;
                                                                    case 'text':
                                                                        $optiontext = "<small class='answer-text'>Short answer text</small>";
                                                                        break;
                                                                    case 'date':
                                                                        $optiontext = "<small class='answer-text'>mm/dd/yyyy</small>";
                                                                        break;
                                                                    case 'textarea':
                                                                        $optiontext = "<small class='answer-text'>Long answer text</small>";
                                                                        break;
                                                                    case 'file':
                                                                        $optiontext =     $optiontext = '
                                                                        <div class="d-flex align-items-center py-2 border mt-2" style="background: #fafafa; border-style: dashed !important;">
                                                                            <div class="flex-grow-1 ps-3">
                                                                                <small class="text-muted">Accepts documents, images, and other file attachments.</small>
                                                                            </div>
                                                                            <div class="pe-4">
                                                                                <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 1rem; opacity: 0.7;"></i>
                                                                            </div>
                                                                        </div>';
                                                                        break;   
                                                                    case 'radio':
                                                                        // Keep default
                                                                        break;
                                                                }

                                                            @endphp

                                                            @if (!empty($question['options']))
                                                                @if($question['type'] != 'rating')
                                                                    @foreach ($question['options'] as $optionIndex =>$option)
                                                                        <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{ $optionIndex }}][id]" value="{{ $option['id'] }}">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <i class="{{ $iconClass }} text-secondary fa-sm"></i>
                                                                            <input
                                                                                type="text"
                                                                                id="options"
                                                                                name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{$optionIndex}}][name]"
                                                                                class="form-control underline-only option-input options"
                                                                                value="{{ $option['name'] ?? '' }}"
                                                                                placeholder="Option"
                                                                            />
                                                                            <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{$optionIndex}}][value]" value="{{ $option['value'] ?? '' }}"/>
                                                                        </div>
                                                                    @endforeach

                                                                    {{-- @if($question["import_options"] == null) --}}
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="{{ $iconClass }} text-secondary fa-sm"></i>
                                                                        <a class="add-option {{ $addOptionClass }}" href="javascript:void(0)">Add Option</a>
                                                                        <span>or</span>
                                                                        <a href="#importmodal" data-bs-toggle='modal' class="importmodalbtn">Import Questions</a>
                                                                    </div>
                                                                    {{-- @else
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="{{ $iconClass }} text-secondary fa-sm"></i>
                                                                         <a href="{{ route("questions.refresh",$question['id']) }}" class="importmodalbtn">Refresh options as "{{ $question["import_options"] }}" table</a>
                                                                    </div>
                                                                    @endif --}}
                                                                @elseif ($question['type'] == 'rating')
                                                                    <div class="d-flex justify-content-around align-items-center mb-2">
                                                                            @foreach ($question['options'] as $optionIndex =>$option)
                                                                             <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{ $optionIndex }}][id]" value="{{ $option['id'] }}">
                                                                            <div class="text-center">
                                                                                <div class="form-group">
                                                                                        <label>{{$optionIndex + 1}}</label>
                                                                                        <input
                                                                                            type="hidden"
                                                                                            id="options"
                                                                                            name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{$optionIndex}}][name]"
                                                                                            class="form-control underline-only option-input options"
                                                                                            placeholder="Option"
                                                                                            value = "{{$optionIndex + 1}}"
                                                                                        />
                                                                                        <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{$optionIndex}}][value]" value="{{$optionIndex + 1}}" />
                                                                                </div>
                                                                                <i class="far fa-star text-secondary fa-sm"></i>
                                                                            </div>
                                                                            @endforeach
                                                                    </div>
                                                                @endif

                                                            @else
                                                                {!! $optiontext !!}
                                                            @endif

                                                    </div>
                                                </div>

                                                <div class="toolboxs">
                                                    <a href="javascript:void(0)" class="toolboxitems add-btn"><i class="fas fa-plus-circle"></i></a>
                                                    <a href="javascript:void(0)" class="toolboxitems remove-btns"><i class="fas fa-trash-alt fa-sm text-danger"></i></a>
                                                    <a href="javascript:void(0)" class="toolboxitems"><i class="fas fa-copy"></i></a>
                                                    <a href="javascript:void(0)" class="toolboxitems addsection-btn" title="Add Section">
                                                        <i class="section-divider">
                                                            <div class="divider-lines"></div>
                                                            <div class="divider-lines"></div>
                                                        </i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            {{-- @foreach ($formattedForm['sections'] as $sectionIndex => $section)
                                @if(isset($section['id']))
                                    <input type="hidden" name="sections[{{ $sectionIndex }}][id]" value="{{ $section['id'] }}">
                                @endif
                                @foreach ($section['questions'] ?? [] as $questionIndex => $question)
                                        @if(isset($question['id']))
                                            <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][id]" value="{{ $question['id'] }}">
                                        @endif
                                        @if (!empty($question['options']))
                                            @foreach ($question['options'] as $optionIndex =>$option)
                                                @if(isset($option['id']))
                                                    <input type="hidden" name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][options][{{ $optionIndex }}][id]" value="{{ $option['id'] }}">
                                                @endif
                                            @endforeach
                                        @endif
                                @endforeach
                            @endforeach --}}
                        </div>

                        <div>
                            <a href="{{ route('forms.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <button type="button" id="update-btn" class="btn btn-sm btn-primary ">Update</button>
                        </div>

                    </form>
                </div>
          </div>
     </div>
     <!-- End Page Content Area -->


        <!-- START MODAL AREA -->
          <!-- start edit modal -->
               <div id="importmodal" class="modal fade">
                    <div class="modal-dialog modal-dialog-centered">
                         <div class="modal-content">
                              <div class="modal-header">
                                   <h6 class="modal-title">Import Modal</h6>
                                   <button type="" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>

                              <div class="modal-body">
                                   <form id="formaction" action="" method="POST">
                                        <div class="row align-items-end">
                                                <input type="hidden" id="questionIndex" value="">
                                                <div class="col-md-12 form-group mb-3">
                                                    <label for="tablename">Tables</label>
                                                    <select name="tablename" id="tablename" class="form-control form-control-sm rounded tablename">
                                                        @foreach($optionimporttables as $optionimporttable)
                                                                <option value="{{$optionimporttable}}">{{$optionimporttable}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                              {{-- <div class="col-md-6 form-group mb-3">
                                                  <label for="editpermission_id">Permission</label>
                                                  <select name="editpermission_id" id="editpermission_id" class="form-control form-control-sm rounded-0 permission_id">
                                                       @foreach($permissions as $permission)
                                                            <option value="{{$permission['id']}}">{{$permission['name']}}</option>
                                                       @endforeach
                                                  </select>
                                             </div> --}}

                                             <div class="col-md-12 text-sm-end text-start mb-3">
                                                  <button type="button" id="importoption_btn" class="btn btn-primary btn-sm rounded-0">Import</button>
                                             </div>
                                        </div>
                                   </form>
                              </div>

                              <div class="modal-footer">

                              </div>
                         </div>
                    </div>
               </div>
          <!-- end edit modal -->

           <!-- start edit responderlinksmodal -->
                <div id="responderlinksmodal" class="modal fade">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title">Responder Link Modal</h6>
                                    <button type="" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form id="formaction" action="" method="POST">
                                        <div class="row align-items-end">
                                            <div class="d-flex justify-content-between aligh-items-center">
                                                <div>
                                                    <label for="">Collect Branch</label>
                                                    <p><small>Branch info will be saved with each submission.</small></p>
                                                </div>
                                                <div class="form-checkbox form-switch">
                                                    <input type="checkbox" class="form-check-input responderslinks-btn" {{  $form["collect_branch"] === 3 ? 'checked' : ''}} data-id="{{ $form['id'] }}" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                    <table id="mytable" class="table table-sm table-hover border">

                                            <thead>
                                                <th>No</th>
                                                <th>Branch</th>
                                                <th>Link</th>
                                                <th>QR</th>
                                                <th>Action</th>
                                            </thead>

                                            <tbody>
                                                @foreach($form->responderlinks as $idx=>$responderlink)
                                                <tr>

                                                    <td>{{++$idx}}</td>
                                                    <td>{{ $responderlink->branch?->branch_name }}</td>
                                                    <td><a target="_blank" href="{{ $responderlink->url }}">{{ $responderlink->url }}</a></td>
                                                    <td><img src="{{ asset($responderlink->image) }}" alt=""></td>
                                                    <td>
                                                        <a href="javascript:void(0)" class="clipboard-btn" title="Copy Link" data-url="{{ $responderlink->url }}"><i class="far fa-clipboard"></i></a>
                                                        <a href="{{ asset($responderlink->image) }}" download="{{ $responderlink->branch?->branch_name }}"><i class="fas fa-download"></i></a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>

                                    </table>

                                </div>

                                <div class="modal-footer">

                                </div>
                            </div>
                    </div>
                </div>
            <!-- end edit responderlinksmodal -->


           <!-- start edit notificationsmodal -->
            <div id="notificationsmodal" class="modal fade">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title">Notification Modal</h6>
                                <button type="" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <form id="formaction" action="{{ route("forms.notifications") }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id" value="{{ $form['id'] }}">
                                    <div class="row align-items-end">
                                        <div class="d-flex justify-content-between aligh-items-center">
                                            <div>
                                                <label for="">Email Notification</label>
                                                <p><small>Email notification will be sent to following address.</small></p>
                                            </div>
                                            <div class="form-checkbox form-switch">
                                                <input type="checkbox" name="email_noti" class="form-check-input notifications-btn" {{  $form["email_noti"] === 3 ? 'checked' : ''}} data-id="{{ $form['id'] }}" value="3"/>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="email" name="collector_email" id="" class="form-control" placeholder="Enter Collector Email" value="{{ $form->collector_email }}"/>
                                            </div>
                                        </div>

                                        <div class="col-md-12 d-flex justify-content-end mt-2">
                                             <button type="submit" class="btn btn-primary btn-sm rounded-0">Update</button>
                                        </div>
                                    </div>
                                </form>



                            </div>

                            <div class="modal-footer">

                            </div>
                        </div>
                </div>
            </div>
            <!-- end edit responderlinksmodal -->

            <!-- start publish modal -->
            <div id="publishedmodal" class="modal fade" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered publish-dialog">
                    <div class="modal-content publish-modal">

                        <div class="modal-header border-0 pb-3">
                            <h5 class="modal-title">Published Modal</h5>
                            <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-0">

                            <form id="formaction" action="{{ route('forms.departments.update', $form->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="id"
                                    value="{{ $form['id'] }}">

                                <!-- People with access -->
                                <div class="px-4 mb-3">

                                    <h6 class="section-title mb-3">
                                        People with access
                                    </h6>

                                    <div class="d-flex align-items-center">
                                        <div class="owner-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>

                                        <div class="ms-3 flex-grow-1">
                                            <div class="owner-name">
                                                {{ $form->user->name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $form->user->department->name }}
                                            </small>
                                        </div>

                                        <span class="owner-label">Owner</span>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- General access -->
                                <div class="px-4">

                                    <h6 class="section-title mb-3">
                                        General access
                                    </h6>

                                    <div class="d-flex align-items-start">

                                        <div class="access-icon">
                                            <i class="fas fa-lock"></i>
                                        </div>

                                        <div class="flex-grow-1 ms-3">

                                            <div class="access-title mb-0">
                                                Department share
                                            </div>

                                            <small class="access-description text-sm">
                                                Choose which departments can access this form.
                                            </small>

                                            <select name="department_ids[]"
                                                id="department_ids"
                                                class="form-select department-select"
                                                multiple>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}" {{ $form->departments->contains('id', $department->id) ? 'selected' : '' }}>
                                                        {{ $department->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                    </div>

                                </div>

                                <!-- Footer -->
                                <div class="modal-footer border-0 px-4 pt-4 pb-3">

                                    <button type="button"
                                        class="btn btn-light rounded-pill px-4"
                                        data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit"
                                        class="btn btn-primary rounded-pill px-4">
                                        Done
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
            <!-- end publish modal -->
        <!-- END MODAL AREA -->
@endsection

@section("css")
     {{-- summernote css1 js1 --}}
     <link href="{{ asset('assets/libs/summernote-0.8.18-dist/summernote-lite.min.css') }}" rel="stylesheet" type="text/css"/>

     <style type="text/css">
          .gallery{
               width: 100%;
               /* height: 100%; */
               background-color: #eee;
               color: #aaa;

               display:flex;
               justify-content:center;
               align-items:center;

               text-align: center;
               padding: 10px;
          }
          .gallery img{
               width: 100px;
               height: 100px;
               border: 2px dashed #aaa;
               border-radius: 10px;
               object-fit: cover;

               padding: 5px;
               margin: 0 5px;
          }
          .removetxt span{
               display: none;
          }
     </style>


@endsection

@section("scripts")
     {{-- summernote css1 js1 --}}
     <script src="{{ asset('assets/libs/summernote-0.8.18-dist/summernote-lite.min.js') }}" type="text/javascript"></script>
     <script type="text/javascript">
            $('#department_ids').select2({
                width: '100%',
                placeholder: 'Select departments',
                closeOnSelect: false,
                allowClear: true,
                dropdownParent: $('#publishedmodal')
            });
            $('#department_ids').trigger('change');
                
          $(document).ready(function(){
               var previewimages = function(input,output){

                    // console.log(input.files);

                    if(input.files){
                         var totalfiles = input.files.length;
                         // console.log(totalfiles);
                         if(totalfiles > 0){
                              $('.gallery').addClass('removetxt');
                         }else{
                              $('.gallery').removeClass('removetxt');
                         }
                         for(var i = 0 ; i < totalfiles ; i++){
                              var filereader = new FileReader();


                              filereader.onload = function(e){
                                   $(output).html("");
                                   $($.parseHTML('<img>')).attr('src',e.target.result).appendTo(output);
                              }

                              filereader.readAsDataURL(input.files[i]);

                         }
                    }

               };

               $('#image').change(function(){
                    previewimages(this,'.gallery');
               });

               // text editor for content
               $('#content').summernote({
                    placeholder: 'Say Something....',
                    tabsize: 2,
                    height: 120,
                    toolbar: [
                         ['style', ['style']],
                         ['font', ['bold', 'underline', 'clear']],
                         ['color', ['color']],
                         ['para', ['ul', 'ol', 'paragraph']],
                         ['insert', ['link']],
                    ]
               });










               {{-- Start Add Section Btn --}}
               @php
                    $sectioncount = count(old('sections', $form['sections']));
               @endphp
               let sectionIndex = {{ $sectioncount }};
                $(document).on("click", ".addsection-btn", function () {
                    const getsectioncontainer = $(this).closest(".section-container");

                    const html = `
                        <div class="section" data-section-index="${sectionIndex}" data-question-count="1">
                            <div class="d-flex justify-content-between mt-2">
                                <h6 class="section-header m-0">Section ${sectionIndex + 1}</h6>
                            </div>
                            <div class="section-card">
                                <div class="row">
                                    <div class="col-md-8">
                                        <input
                                            type="text"
                                            id="section"
                                            name="sections[${sectionIndex}][title]"
                                            class="form-control underline-only title-input question"
                                            placeholder="Section"
                                        />
                                    </div>
                                    <div class="col-lg-12 mt-2">
                                        <input
                                            type="text"
                                            name="sections[${sectionIndex}][description]"
                                            class="form-control underline-only option-input options"
                                            placeholder="Section description"
                                        />
                                    </div>
                                </div>
                                <div class="toolboxs">
                                    <a href="javascript:void(0)" class="toolboxitems add-btn"><i class="fas fa-plus-circle"></i></a>
                                    <a href="javascript:void(0)" class="toolboxitems addsection-btn" title="Add Section">
                                        <i class="section-divider">
                                            <div class="divider-lines"></div>
                                            <div class="divider-lines"></div>
                                        </i>
                                    </a>
                                    <a href="javascript:void(0)" class="toolboxitems removesection-btns" title="Remove Section"><i class="fas fa-trash-alt fa-sm text-danger"></i></a>
                                </div>
                            </div>

                            <div class="question-container">
                                <div class="csform-card mb-4" data-question-index="0" data-option-count="1">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input
                                                type="text"
                                                id="question"
                                                name="sections[${sectionIndex}][questions][0][name]"
                                                class="form-control underline-only title-input question"
                                                placeholder="Question"
                                            />
                                        </div>
                                        <div class="col-md-4">
                                            <select name="sections[${sectionIndex}][questions][0][type]" id="question_type" class="form-select question_type">
                                                <option value="text">Short Answer</option>
                                                <option value="date">Date</option>
                                                <option value="textarea">Paragraph</option>
                                                <option value="radio" selected>Multiple Choice</option>
                                                <option value="checkbox">Checkboxes</option>
                                                <option value="selectbox">Dropdown</option>
                                                <option value="rating">Rating</option>
                                                <option value="file">File Upload</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12 mt-2 option-container">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="far fa-circle text-secondary fa-sm"></i>
                                                <input
                                                    type="text"
                                                    id="options"
                                                    name="sections[${sectionIndex}][questions][0][options][0][name]"
                                                    class="form-control underline-only option-input options"
                                                    placeholder="Option"
                                                />
                                                <input type="hidden" name="sections[${sectionIndex}][questions][0][options][0][value]" value="" />
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <i class="far fa-circle text-secondary fa-sm"></i>
                                                <a class="add-option" href="javascript:void(0)">Add Option</a>
                                                <span>or</span>
                                                <a href="#importmodal" data-bs-toggle='modal' class="importmodalbtn">Import Questions</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="toolboxs">
                                        <a href="javascript:void(0)" class="toolboxitems add-btn"><i class="fas fa-plus-circle"></i></a>
                                        <a href="javascript:void(0)" class="toolboxitems remove-btns"><i class="fas fa-trash-alt fa-sm text-danger"></i></a>
                                        <a href="javascript:void(0)" class="toolboxitems"><i class="fas fa-copy"></i></a>
                                        <a href="javascript:void(0)" class="toolboxitems addsection-btn" title="Add Section">
                                            <i class="section-divider">
                                                <div class="divider-lines"></div>
                                                <div class="divider-lines"></div>
                                            </i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    getsectioncontainer.append(html);
                    sectionIndex++;
                });

                let sectioncount = $('.section').length;
                console.log(sectioncount);
                if (sectioncount > 0) {
                    console.log("There are " + sectioncount + " sections.");
                } else {
                    console.log("No sections found.");
                    $('#addsection-btn').click();
                }
               {{-- End Add Section Btn --}}

                {{-- Start Question  --}}
               $(document).on('click',".csform-card,.section-card",function(){
                    $(".csform-card").removeClass('active');
                    $(".section-card").removeClass('active');

                    $(this).addClass('active');
               });
               {{-- End Question --}}



                {{-- Start Add Btn --}}
               $(document).on("click", ".add-btn", function () {
                    const section = $(this).closest(".section");
                    const sectionIndex = section.data("section-index");
                    let questionIndex = section.data("question-count");

                    const html = `
                        <div class="csform-card mb-4" data-question-index="${questionIndex}" data-option-count="1">
                            <div class="row">
                                <div class="col-md-8">
                                    <input
                                        type="text"
                                        id="question"
                                        name="sections[${sectionIndex}][questions][${questionIndex}][name]"
                                        class="form-control underline-only title-input question"
                                        placeholder="Question"
                                    />
                                </div>
                                <div class="col-md-4">
                                    <select name="sections[${sectionIndex}][questions][${questionIndex}][type]" id="question_type" class="form-select question_type">
                                        <option value="text">Short Answer</option>
                                        <option value="date">Date</option>
                                        <option value="textarea">Paragraph</option>
                                        <option value="radio" selected>Multiple Choice</option>
                                        <option value="checkbox">Checkboxes</option>
                                        <option value="selectbox">Dropdown</option>
                                        <option value="rating">Rating</option>
                                        <option value="file">File Upload</option>
                                    </select>
                                </div>
                                <div class="col-lg-12 mt-2 option-container">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="far fa-circle text-secondary fa-sm"></i>
                                        <input
                                            type="text"
                                            id="options"
                                            name="sections[${sectionIndex}][questions][${questionIndex}][options][0][name]"
                                            class="form-control underline-only option-input options"
                                            placeholder="Option"
                                        />
                                        <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][0][value]" value="" />
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="far fa-circle text-secondary fa-sm"></i>
                                        <a class="add-option" href="javascript:void(0)">Add Option</a>
                                        <span>or</span>
                                        <a href="#importmodal" data-bs-toggle='modal' class="importmodalbtn">Import Questions</a>
                                    </div>

                                </div>
                            </div>

                            <div class="toolboxs">
                                <a href="javascript:void(0)" class="toolboxitems add-btn"><i class="fas fa-plus-circle"></i></a>
                                <a href="javascript:void(0)" class="toolboxitems remove-btns"><i class="fas fa-trash-alt fa-sm text-danger"></i></a>
                                <a href="javascript:void(0)" class="toolboxitems"><i class="fas fa-copy"></i></a>
                                <a href="javascript:void(0)" class="toolboxitems addsection-btn" title="Add Section">
                                    <i class="section-divider">
                                        <div class="divider-lines"></div>
                                        <div class="divider-lines"></div>
                                    </i>
                                </a>
                            </div>
                        </div>
                    `;

                    section.find(".question-container").append(html);
                    section.data("question-count", questionIndex + 1);
                });

               {{-- End Add Btn --}}



               {{-- Start Question Type --}}
               // Start Question Type
                $(document).on('change', ".question_type", function () {
                    const questionType = $(this).val();
                    const question = $(this).closest('.csform-card');
                    const section = $(this).closest('.section');
                    const optionContainer = question.find('.option-container');

                    const sectionIndex = section.data("section-index");
                    const questionIndex = question.data("question-index");

                   let optionIndex = 0;

                    let html = "";

                    switch (questionType) {
                        case "text":
                            html = `<small class="answer-text">Short answer text</small>`;
                            break;
                        case "date":
                            html = `<small class="answer-text">mm/dd/yyyy</small>`;
                            break;

                        case "textarea":
                            html = `<small class="answer-text">Long answer text</small>`;
                            break;

                        case "radio":
                            html = `
                                <div class="d-flex align-items-center mb-2">
                                    <i class="far fa-circle text-secondary fa-sm"></i>
                                    <input
                                        type="text"
                                        id="options"
                                        name="sections[${sectionIndex}][questions][${questionIndex}][options][0][name]"
                                        class="form-control underline-only option-input options"
                                        placeholder="Option"
                                    />
                                    <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][0][value]" value="" />
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="far fa-circle text-secondary fa-sm"></i>
                                    <a class="add-option" href="javascript:void(0)">Add Option</a>
                                    <span>or</span>
                                    <a href="#importmodal" data-bs-toggle='modal' class="importmodalbtn">Import Questions</a>
                                </div>
                            `;
                            break;

                        case "checkbox":
                            html = `
                                <div class="d-flex align-items-center mb-2">
                                    <i class="far fa-square text-secondary fa-sm"></i>
                                    <input
                                        type="text"
                                        id="options"
                                        name="sections[${sectionIndex}][questions][${questionIndex}][options][0][name]"
                                        class="form-control underline-only option-input options"
                                        placeholder="Option"
                                    />
                                    <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][0][value]" value="" />
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="far fa-square text-secondary fa-sm"></i>
                                    <a class="add-option checkboxs" href="javascript:void(0)">Add Option</a>
                                    <span>or</span>
                                    <a href="#importmodal" data-bs-toggle='modal' class="importmodalbtn">Import Questions</a>
                                </div>
                            `;
                            break;

                        case "selectbox":
                            html = `
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-chevron-down text-secondary fa-sm"></i>
                                    <input
                                        type="text"
                                        id="options"
                                        name="sections[${sectionIndex}][questions][${questionIndex}][options][0][name]"
                                        class="form-control underline-only option-input options"
                                        placeholder="Option"
                                    />
                                    <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][0][value]" value="" />
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-chevron-down text-secondary fa-sm"></i>
                                    <a class="add-option selectboxs" href="javascript:void(0)">Add Option</a>
                                    <span>or</span>
                                    <a href="#importmodal" data-bs-toggle='modal' class="importmodalbtn">Import Questions</a>
                                </div>
                            `;
                            break;
                        case "rating":

                            let ratings = '';
                            for (let i = 0; i < 5; i++) {
                                ratings += `
                                    <div class="text-center">
                                        <div class="form-group">
                                                <label>${i+1}</label>
                                                <input
                                                    type="hidden"
                                                    id="options"
                                                    name="sections[${sectionIndex}][questions][${questionIndex}][options][${i}][name]"
                                                    class="form-control underline-only option-input options"
                                                    placeholder="Option"
                                                    value = "${i+1}"
                                                />
                                                <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][${i}][value]" value="${i+1}" />
                                        </div>
                                        <i class="far fa-star text-secondary fa-sm"></i>
                                    </div>
                                `;
                            }

                            html = `
                                <div class="d-flex justify-content-around align-items-center mb-2">
                                    ${ratings}
                                </div>
                            `;
                            break;
                        case "file": 
                            html = `
                                <div class="d-flex align-items-center py-2 border mt-2" style="background: #fafafa; border-style: dashed !important;">
                                    <div class="flex-grow-1 ps-3">
                                        <small class="text-muted">Accepts documents, images, and other file attachments.</small>
                                    </div>
                                    <div class="pe-4">
                                        <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 1rem; opacity: 0.7;"></i>
                                    </div>
                                </div>
                            `;
                            break;
                    }

                    optionContainer.html(html);
                    {{-- question.data("option-count", optionIndex); --}}

                });

               {{-- End Question Type  --}}



                {{-- Start Add Option --}}
                $(document).on("click", ".add-option", function(){
                    addoption.call(this);
                });

                function addoption(){
                    const section = $(this).closest(".section");
                    const question = $(this).closest(".csform-card");
                    const optionContainer = $(this).closest(".option-container");

                    const sectionIndex = section.data("section-index");
                    const questionIndex = question.data("question-index");
                    let optionIndex = question.data("option-count");


                    let iconClass = "far fa-circle"; // default: radio

                    if ($(this).hasClass("checkboxs")) {
                        iconClass = "far fa-square";
                    } else if ($(this).hasClass("selectboxs")) {
                        iconClass = "fas fa-chevron-down";
                    }

                    const html = `
                        <div class="d-flex align-items-center mb-2">
                            <i class="${iconClass} text-secondary fa-sm"></i>
                            <input
                                type="text"
                                id="options"
                                name="sections[${sectionIndex}][questions][${questionIndex}][options][${optionIndex}][name]"
                                class="form-control underline-only option-input options"
                                placeholder="Option"
                            />
                            <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][${optionIndex}][value]" value=""/>
                        </div>
                    `;

                    optionContainer.children().last().before(html);
                    question.data("option-count", optionIndex + 1);
                }
               {{-- End Add Option --}}


                {{-- Start Import Modal Btn --}}

                let targetQuestion;
                function importoption(tablename){
                    const section = $(this).closest(".section");
                    const question = $(this).closest(".csform-card");
                    const optionContainer = $(this).closest(".option-container");

                    const sectionIndex = section.data("section-index");
                    const questionIndex = question.data("question-index");
                    let optioncount = question.data("option-count");


                    let iconClass = "far fa-circle"; // default: radio

                    if ($(this).hasClass("checkboxs")) {
                        iconClass = "far fa-square";
                    } else if ($(this).hasClass("selectboxs")) {
                        iconClass = "fas fa-chevron-down";
                    }

                    var html = '';
                    $.ajax({
                         url:`/${tablename}`,
                         type:"GET",
                         dataType:"json",
                         data:{
                            retailbranch:true,
                            retailcategory:true
                        },
                         success:function(response){
                            console.log(response.data);
                            let resdata = response.data;

                            if(tablename == 'branches'){
                                resdata.forEach((branch,optionIndex) => {
                                    html += `
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="${iconClass} text-secondary fa-sm"></i>
                                        <input
                                            type="text"
                                            id="options"
                                            name="sections[${sectionIndex}][questions][${questionIndex}][options][${optionIndex}][name]"
                                            class="form-control underline-only option-input options"
                                            placeholder="Option"
                                            value = "${branch.branch_name}"
                                        />
                                        <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][${optionIndex}][value]" value="${branch.branch_id}"/>
                                    </div>
                                    `;
                                });
                            }else if(tablename == 'categories'){
                                resdata.forEach((category,optionIndex) => {

                                    html += `
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="${iconClass} text-secondary fa-sm"></i>
                                            <input
                                                type="text"
                                                id="options"
                                                name="sections[${sectionIndex}][questions][${questionIndex}][options][${optionIndex}][name]"
                                                class="form-control underline-only option-input options"
                                                placeholder="Option"
                                                value = "${category.mm_name}"
                                            />
                                            <input type="hidden" name="sections[${sectionIndex}][questions][${questionIndex}][options][${optionIndex}][value]" value="${category.id}"/>
                                        </div>
                                    `;
                                });
                            }


                            optionContainer.children().remove();
                            optionContainer.html(html);

                            question.attr("data-option-count", resdata.length);

                         }
                    });
                    {{--  --}}

                }
                $(document).on('click',".importmodalbtn",function(){
                    targetQuestion = this;
                });
                {{-- End Import Modal Btn --}}

                {{-- Start Import Option Btn --}}
                $("#importoption_btn").click(function(){
                    const tablename = $("#tablename").val();
                    importoption.call(targetQuestion, tablename);
                });
                {{-- End Import Option Btn --}}



                {{-- Start Remove Btn --}}
                $(document).on("click",".remove-btns",function(){
                       const question = $(this).closest(".csform-card");
                       question.remove();
                });
                {{-- End Remove Btn --}}


                {{-- Start Remove Section Btn --}}
                $(document).on("click", ".removesection-btns", function () {
                    const section = $(this).closest(".section");
                    section.remove();
                    
                    const sectionIndex = $('.section').length;
                    if (sectionIndex <= 1) {
                        $('.removesection-btns').hide();
                    }
                });
                {{-- End Remove Section Btn --}}


                {{-- Start Update Btn --}}

                $('#update-btn').click(function(){

                    Swal.fire({
                         title: "Are you sure?",
                         text: `You form data will be updated.`,
                         icon: "warning",
                         showCancelButton: true,
                         confirmButtonColor: "#3085d6",
                         cancelButtonColor: "#d33",
                         confirmButtonText: "Yes, update it!"
                    }).then((result) => {
                         if (result.isConfirmed) {
                            $('#updateform').submit();
                         }
                    });

                });
                {{-- End Update Btn --}}


                $(".clipboard-btn").click(function(){
                     var geturl = $(this).data("url");
                    // console.log(geturl);
                    navigator.clipboard.writeText(geturl);

                    Swal.fire({
                        title: "Clipboard copied!",
                        text: "Response links has been copied",
                        icon: "success"
                    });
                })


                //Start change-btn
               {{-- $(document).on("change",".change-btn",function(){

                    var getid = $(this).data("id");
                    // console.log(getid); // 1 2

                    var setstatus = $(this).prop("checked") === true ? 3 : 4;
                    // console.log(setstatus); // 3 4

                    $.ajax({
                         url:"socialapplicationsstatus",
                         type:"GET",
                         dataType:"json",
                         data:{"id":getid,"status_id":setstatus},
                         success:function(response){
                              console.log(response); // {success: 'Status Change Successfully'}
                              console.log(response.success); // Status Change Successfully

                              Swal.fire({
                                   title: "Updated!",
                                   text: "Updated Successfully",
                                   icon: "success"
                              });
                         }
                    });
               }); --}}
               // End change btn


               //Start change-btn
               $(document).on("change",".responderslinks-btn",function(){

                    var getid = $(this).data("id");
                    {{-- console.log(getid); // 1 2 --}}

                    var setstatus = $(this).prop("checked") === true ? 3 : 4;
                    {{-- // console.log(setstatus); // 3 4 --}}

                    $.ajax({
                         url:"{{ url('/formsresponderlinks')}}",
                         type:"GET",
                         dataType:"json",
                         data:{"id":getid,"collect_branch":setstatus},
                         success:function(response){
                              console.log(response); // {success: 'Status Change Successfully'}

                                const datas = response.data;
                              // console.log(datas);

                              let html;

                            const assetBaseUrl = "{{ asset('') }}"
                            $("#mytable tbody").html('');
                            datas.forEach(function(data,idx){
                                   // console.log(data);
                                   html += `
                                   <tr id="delete_${data.id}">
                                        <td>${++idx}</td>
                                        <td>${data.branch ? data.branch.branch_name : 'Anonymous Branch'}</td>
                                        {{-- <td>
                                             <div class="form-checkbox form-switch">
                                                  <input type="checkbox" class="form-check-input change-btn" ${data.status_id == 3 ? "checked" : "" }  data-id="${data.id}" />
                                             </div>
                                        </td> --}}
                                        <td>${data.url}</td>

                                        <td><img src="${assetBaseUrl}${data.image}" alt=""></td>
                                        <td>
                                            <a href="javascript:void(0)" class="clipboard-btn" title="Copy Link" data-url="${data.url}"><i class="far fa-clipboard"></i></a>
                                            <a href="${assetBaseUrl}${data.image}" download="${data.branch ? data.branch.branch_name : ''}"><i class="fas fa-download"></i></a>
                                        </td>
                                   </tr>
                                   `;

                              });
                              $("#mytable tbody").prepend(html);

                            Swal.fire({
                                title: "Added!",
                                text: "Added Successfully",
                                icon: "success"
                            });
                         }
                    });
               });
               // End change btn

                  //Start change-btn
               $(document).on("change",".notifications-btn",function(){

                    var getid = $(this).data("id");
                     console.log(getid); // 1 2

                    var setstatus = $(this).prop("checked") === true ? 3 : 4;
                    {{-- // console.log(setstatus); // 3 4 --}}

                    $(this).val(setstatus);



               });
               // End change btn

          });
     </script>
@endsection
