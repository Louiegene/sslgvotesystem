<!-- Add -->
<div class="modal fade" id="addnew">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b>Add New Voter</b></h4>
            </div>
            <div class="modal-body">
              <form class="form-horizontal" method="POST" action="voters_add.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="firstname" class="col-sm-3 control-label">Firstname</label>

                    <div class="col-sm-9">
                      <input type="text" class="form-control" id="firstname" name="firstname" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="lastname" class="col-sm-3 control-label">Lastname</label>

                    <div class="col-sm-9">
                      <input type="text" class="form-control" id="lastname" name="lastname" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="gradelevel" class="col-sm-3 control-label">Grade Level</label>
                    <div class="col-sm-9">
                      <select class="form-control" id="gradelevel" name="gradelevel" required>
                        <option value="">Select Grade Level</option>
                        <option value="11">Grade 11</option>
                        <option value="12">Grade 12</option>
                      </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="section" class="col-sm-3 control-label">Section</label>

                    <div class="col-sm-9">
                      <input type="text" class="form-control" id="section" name="section" placeholder="STRAND LETTER">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="col-sm-3 control-label">Password</label>

                    <div class="col-sm-9">
                      <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="photo" class="col-sm-3 control-label">Photo</label>

                    <div class="col-sm-9">
                      <input type="file" id="photo" name="photo">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
              <button type="button" class="btn btn-success btn-flat" name="upload" data-toggle="modal" data-target="#uploadcsv"><i class="fa fa-upload" style="margin-right: 5px;"></i> Upload CSV</button>
              <button type="submit" class="btn btn-primary btn-flat" name="add"><i class="fa fa-save"></i> Save</button>
              </form>
            </div>
        </div>
    </div>
</div>

<!-- Upload CSV Modal -->
<div class="modal fade" id="uploadcsv">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b>Upload Voters CSV</b></h4>
            </div>
            <div class="modal-body">
              <form class="form-horizontal" method="POST" action="voters_uploadcsv.php" enctype="multipart/form-data">
                
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>
                    <strong>CSV Format Required:</strong><br>
                    voters_id, password, firstname, lastname, gradelevel, section, photo
                </div>
                
                <div class="form-group">
                    <label for="csv_file" class="col-sm-3 control-label">Select CSV File</label>
                    <div class="col-sm-9">
                      <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>
                      <small class="help-block">Maximum file size: 5MB</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="col-sm-3 control-label">Template</label>
                    <div class="col-sm-9">
                        <button type="button" class="btn btn-success btn-sm" onclick="downloadTemplate()">
                            <i class="fa fa-download"></i> Download CSV Template
                        </button>
                        <small class="help-block">Download the template to see the required format</small>
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i>
                    <strong>Important Notes:</strong>
                    <ul class="mb-0 mt-2">
                        <li>voters_id must be unique</li>
                        <li>All fields are required except photo</li>
                        <li>Photo field should contain filename <i>(e.g., student1.jpg)<i></li>
                        <li>Passwords will be encrypted automatically</li>
                        <li>Grade levels: 11 or 12</li>
                        <li>Section format: STRAND LETTER <i>(example: ICT A)</i></li>
                    </ul>
                </div>
                
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
              <button type="submit" class="btn btn-primary btn-flat" name="add"><i class="fa fa-upload"></i> Upload CSV</button>
              </form>
            </div>
        </div>
    </div>
</div>

<script>
function downloadTemplate() {
    // Create CSV content with headers and sample data
    const csvContent = "voters_id,password,firstname,lastname,gradelevel,section,photo\n" +
                      "2511000001,password,John,Doe,11,STEM A,john_doe.jpg\n";
    
    // Create blob and download
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', 'voters_template.csv');
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// File validation
document.addEventListener('DOMContentLoaded', function() {
    const csvFileInput = document.getElementById('csv_file');
    if (csvFileInput) {
        csvFileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileSize = file.size / 1024 / 1024; // Convert to MB
                if (fileSize > 5) {
                    alert('File size exceeds 5MB limit. Please choose a smaller file.');
                    e.target.value = '';
                    return;
                }
                
                const fileName = file.name;
                const fileExtension = fileName.split('.').pop().toLowerCase();
                if (fileExtension !== 'csv') {
                    alert('Please select a CSV file only.');
                    e.target.value = '';
                    return;
                }
            }
        });
    }
});
</script>

<!-- Edit Modal -->
<div class="modal fade" id="edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><b>Edit Voter</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="voters_edit.php">
                    <input type="hidden" class="id" name="id">
                    
                    <div class="form-group">
                        <label for="edit_firstname" class="col-sm-3 control-label">Firstname</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="edit_firstname" name="firstname">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_lastname" class="col-sm-3 control-label">Lastname</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="edit_lastname" name="lastname">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_gradelevel" class="col-sm-3 control-label">Grade Level</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="edit_gradelevel" name="gradelevel">
                                <option value="">Select Grade Level</option>
                                <option value="11">Grade 11</option>
                                <option value="12">Grade 12</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_section" class="col-sm-3 control-label">Section</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="edit_section" name="section">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_password" class="col-sm-3 control-label">Password</label>
                        <div class="col-sm-9">
                            <input type="password" class="form-control" id="edit_password" name="password">
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-flat pull-left" data-dismiss="modal">
                            <i class="fa fa-close"></i> Close
                        </button>
                        <button type="submit" class="btn btn-success btn-flat" name="edit">
                            <i class="fa fa-check-square-o"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Button to trigger the modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#edit">
    Edit Voter
</button>

<!-- If you need to trigger it with JavaScript -->
<script>
// Example: Trigger modal programmatically
function openEditModal(voterId, firstname, lastname, gradelevel, section) {
    // Populate the form fields
    $('#edit .id').val(voterId);
    $('#edit_firstname').val(firstname);
    $('#edit_lastname').val(lastname);
    $('#edit_gradelevel').val(gradelevel);
    $('#edit_section').val(section);
    
    // Show the modal
    $('#edit').modal('show');
}

// Example: Trigger from a table row click
$(document).on('click', '.edit-btn', function() {
    var id = $(this).data('id');
    var firstname = $(this).data('firstname');
    var lastname = $(this).data('lastname');
    var gradelevel = $(this).data('gradelevel');
    var section = $(this).data('section');
    
    openEditModal(id, firstname, lastname, gradelevel, section);
});
</script>

<!-- Delete -->
<div class="modal fade" id="delete">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b>Deleting...</b></h4>
            </div>
            <div class="modal-body">
              <form class="form-horizontal" method="POST" action="voters_delete.php">
                <input type="hidden" class="id" name="id">
                <div class="text-center">
                    <p>DELETE VOTER</p>
                    <h2 class="bold fullname"></h2>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
              <button type="submit" class="btn btn-danger btn-flat" name="delete"><i class="fa fa-trash"></i> Delete</button>
              </form>
            </div>
        </div>
    </div>
</div>

<!-- Update Photo -->
<div class="modal fade" id="edit_photo">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b><span class="fullname"></span></b></h4>
            </div>
            <div class="modal-body">
              <form class="form-horizontal" method="POST" action="voters_photo.php" enctype="multipart/form-data">
                <input type="hidden" class="id" name="id">
                <div class="form-group">
                    <label for="photo" class="col-sm-3 control-label">Photo</label>

                    <div class="col-sm-9">
                      <input type="file" id="photo" name="photo" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
              <button type="submit" class="btn btn-success btn-flat" name="upload"><i class="fa fa-check-square-o"></i> Update</button>
              </form>
            </div>
        </div>
    </div>
</div>


     