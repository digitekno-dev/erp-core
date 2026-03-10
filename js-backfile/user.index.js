var responsiveHelper_dt_basic = undefined;

var breakpointDefinition = {
	tablet : 1024,
	phone : 480
};

var baseURL = $('#web-base-url').val();

var TableManaged = function () {

    return {

        //main function to initiate the module
        init: function () {

            if (!jQuery().DataTable) {
                return;
            }

            // begin first table
            var dataTable = $('#dt_basic').DataTable({
				sDom: '<"row view-filter"<"col-sm-12"<"float-left"l><"float-right"f><"clearfix">>>t<"row view-pager"<"col-sm-12"<"text-center"ip>>>',
				ordering : false,
				autoWidth : true,
				bProcessing : true,
				bServerSide : true,
				dom: 'frtip',
				searching: false,
				sAjaxSource: baseURL + "/system/user/get-data",
                fnServerData: function ( sSource, aoData, fnCallback, oSettings ) {
                    var search = [];
					$('form#searchData input, form#searchData select').each(function(idx){
						if($('form#searchData input, form#searchData select').eq(idx).val() != ''){
							search.push({
								field: $('form#searchData input, form#searchData select').eq(idx).attr('name'),
								value: $('form#searchData input, form#searchData select').eq(idx).val()
							})
						}
					});

                    aoData.push({"name": "_token", "value": $('input[name=_token]').val()})
                    aoData.push({"name": "search", "value": JSON.stringify(search)})
                    oSettings.jqXHR = $.ajax( {
                        "dataType": 'json',
                        "type": "POST",
                        "url": sSource,
                        "data": aoData,
                        "success": fnCallback
                    } );
                },
                sServerMethod: 'post',
				iDisplayLength : 5,
                sPaginationType : "full_numbers",
				columnDefs: [{
                    'orderable': true,
                    'targets': [1,2,3]
                },{
                    "className": "dt-center",
                    "targets": [0,2,3]
                },{
                    className: "dt-head-center", 
                    targets: [ 2 ] 
                }],
				"preDrawCallback" : function() {
					// Initialize the responsive datatables helper once.
					if (!responsiveHelper_dt_basic) {
						responsiveHelper_dt_basic = new ResponsiveDatatablesHelper($('#dt_basic'), breakpointDefinition);
					}
				},
				"rowCallback" : function(nRow) {
					responsiveHelper_dt_basic.createExpandIcon(nRow);
				},
				"drawCallback" : function(oSettings) {
					responsiveHelper_dt_basic.respond();
				},
				language: {
					paginate: {
					  previous: "<i class='simple-icon-arrow-left'></i>",
					  next: "<i class='simple-icon-arrow-right'></i>"
					},
					search: "_INPUT_",
					searchPlaceholder: "Search...",
					lengthMenu: "Items Per Page _MENU_"
				}
            });

            $('#userSearch').on('click', function(){
                dataTable.draw();
            });
       
            
            $('#dt_basic').on( 'click', 'tr', function () {
	            /*if ($(this).find('.checkboxes').prop('checked')) {
	                $idItem = $(this).find('.checkboxes').val();
				}*/

                $countCheck = $('input:checkbox.checkboxes:checked').length;
                
				if($countCheck > 1 || $countCheck < 1){
					$('#editItem').attr('disabled','disabled').attr('data-id',0);
					if($countCheck < 1){
						$('#deleteItem').attr('disabled','disabled');
					} else {
						$('#deleteItem').removeAttr('disabled');
					}
				} else {
					$idItem = $('input:checkbox.checkboxes:checked').val();
					$('#editItem').removeAttr('disabled').attr('data-id',$idItem);
					$('#deleteItem').removeAttr('disabled');
				}

			});

			$('#checkAll').on('click', function(){
		      // Check/uncheck checkboxes for all rows in the table
		      	$('input[type="checkbox"]').prop('checked', this.checked);
				$countCheck = $('input:checkbox.checkboxes:checked').length;
				if($countCheck > 1 || $countCheck < 1){
					$('#editItem').attr('disabled','disabled');
				} else {
					$('#editItem').removeAttr('disabled');
					$('#deleteItem').removeAttr('disabled');
				}
	   		});

            $('#userFormModal').on('shown.bs.modal', function () {
                $('#userForm').validate({
                    submit: {
                        settings: {
                            inputContainer: '.form-group',
                            errorListClass: 'form-control-error',
                            errorClass: 'has-danger'
                        }, 
                        callback: {
                            onSubmit: function(node){
                                var formData = new FormData();
                                var form_data = $('#userForm').serializeArray();
                                
                                $.each(form_data, function (key, input) {
                                    formData.append(input.name, input.value);
                                });

                                $.confirm({
                                    title: '<font color="#5bc0de">Confirmation...!!</font>',
                                    keyboardEnabled: true,
                                    theme: 'white',
                                    content: '<font color="#38393d">Are you sure all forms have been filled in correctly?</font>',
                                    columnClass: 'col-md-4 col-md-offset-4',
                                    buttons: {
                                        'confirm': {
                                            text : 'Yes',
                                            btnClass: 'btn-blue',
                                            action : function(response){
                                                $.ajax({
                                                    url: baseURL + "/system/user/save-user",
                                                    type: "POST",
                                                    crossDomain: true,
                                                    data:  formData,
                                                    processData: false,
                                                    contentType: false,
                                                    success: function (response) {
                                                        if(response.status){
                                                            $('#userFormModal').modal('hide');
                                                            dataTable.draw();
                                                        }
                                                    },
                                                    error: function (response, xhr, status) {
                                                        console.log(response);
                                                    }
                                                });
                                            }
                                        },
                                        'cancel': {
                                            text : 'No',
                                            btnClass: 'btn-red',
                                        }
                                    }
                                });
                                
                            }
                        }
                    }
                });
                $('#closeModal').on('click', function(){
                    $('#userFormModal').modal('hide');
                });
            });
        }

    };

}();

$(function() {
    TableManaged.init();
});

$('#addContent').on('click', function(e){
    e.preventDefault();
    $url = $('#addContent').attr('href');
    $('#userFormModal .modal-body').load($url, function(){
        $('#userFormModal').modal({
            show:true,
            backdrop: 'static', 
            keyboard: false
        });
        $('#userFormModal .modal-title').html('Add User');
        $('#userFormModal .select2-single, #userFormModal .select2-multiple').select2({
            dropdownParent: $(this).parent(),
            width: 'resolve',
            placeholder: function() {
                $(this).data('placeholder');
            }
        });
    });

    $('#userFormModal .modal-footer').empty().append('<button type="button" class="btn btn-info" data-dismiss="modal">Close</button><button type="submit" class="btn btn-primary">Save</button>');
});

function editItem(theId){
    $id = $('#'+theId+'').data('id');

    $url = baseURL + '/system/user/edit/' + $id;
    $('#userFormModal .modal-body').load($url, function(){
        $('#userFormModal').modal({
            show:true,
            backdrop: 'static', 
            keyboard: false
        });
        $('#userFormModal .modal-title').html('Edit User');
        $('#userFormModal .select2-single, #userFormModal .select2-multiple').select2({
            dropdownParent: $(this).parent(),
            width: 'resolve',
            placeholder: function() {
                $(this).data('placeholder');
            }
        });
    });

    $('#userFormModal .modal-footer').empty().append('<button type="button" class="btn btn-info" data-dismiss="modal">Close</button><button type="submit" class="btn btn-primary">Save</button>');
}

function deleteItem(theId){
	$.confirm({

		title: '<font color="#5bc0de">Confirmation...!!</font>',
		keyboardEnabled: true,
		theme: 'white',
		content: '<font color="#38393d">Are you sure to delete this selected user?</font>',
		columnClass: 'col-md-4 col-md-offset-4',
		buttons: {
			'confirm': {
				text : 'Yes',
				btnClass: 'btn-blue',
				action : function(response){
					$id = $('#'+theId+'').data('id');
					$.ajax({
						type: "POST",
						url: baseURL + '/system/user/delete',
						data : {
							'id' : $id,
							_token : $('input[name=_token]').val()
						},
						success: function(response) {
							if(response.success == true){
								location.reload();
							}
						}
					});
				}
			},
			'cancel': {
				text : 'No',
				btnClass: 'btn-red',
			}
		}
    });
}

function deleteUser(theId){

    alert(theId);
	
    $.confirm({
        title: '<font color="#5bc0de">Confirmation...!!</font>',
        keyboardEnabled: true,
        theme: 'white',
        content: '<font color="#38393d">Are you sure to delete this user?</font>',
        confirmButton: 'Yes',
        confirmButtonClass: 'btn-info',
        cancelButton: 'No',
        cancelButtonClass: 'btn-danger',
        columnClass: 'col-md-4 col-md-offset-4',
        confirm: function(response){
            $id = $('#'+theId+'').data('id');
            $.ajax({
                type: "GET",
                url: baseURL + '/user/delete/' + $id,
        		success: function(response) {
                    if(response.success == true){
                        $('#'+theId+'').parents().eq(1).remove();
                    }
                }
            });
        }
    });
}