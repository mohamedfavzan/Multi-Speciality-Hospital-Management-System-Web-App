<?php 
session_start();
if(empty($_SESSION['name']))
{
    header('location:index.php');
}
include('header.php');
include('includes/connection.php');

$id = $_GET['id'];
$fetch_query = mysqli_query($connection, "select * from tbl_schedule where id='$id'");
$row = mysqli_fetch_array($fetch_query);

if(isset($_REQUEST['save-schedule']))
{
      $doctor_name = $_REQUEST['doctor'];
      $days = implode(", ",$_REQUEST['days']);
      $start_time = $_REQUEST['start_time'];
      $end_time = $_REQUEST['end_time'];
      $message = $_REQUEST['message'];
      $status = $_REQUEST['status'];


      $update_query = mysqli_query($connection, "update tbl_schedule set doctor_name='$doctor_name', available_days='$days', start_time='$start_time', end_time='$end_time', message='$message', status='$status' where id='$id'");
      if($update_query>0)
      {
          $msg = "Schedule updated successfully";
          $fetch_query = mysqli_query($connection, "select * from tbl_schedule where id='$id'");
          $row = mysqli_fetch_array($fetch_query);   
      }
      else
      {
          $msg = "Error!";
      }
  }

?>
        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-sm-4 ">
                        <h4 class="page-title">Edit Schedule</h4>
                    </div>
                    <div class="col-sm-8  text-right m-b-20">
                        <a href="schedule.php" class="btn btn-primary btn-rounded float-right">Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Doctor Name</label>
                                        <select class="select" name="doctor">
                                            <option value="">Select</option>
                                            <?php
                                        $doc_query = mysqli_query($connection, "select concat(first_name,' ',last_name) as name from tbl_employee where role=2 and status=1");
                                        while($doc_row = mysqli_fetch_array($doc_query)){
                                        ?>
                                            <option <?php if($row['doctor_name'] == $doc_row['name']) { echo 'selected'; } ?>><?php echo $doc_row['name']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Available Days</label>
                                        <?php $days_arr = explode(", ", $row['available_days']); ?>
                                        <select class="select" multiple name="days[]">
                                            <option value="">Select Days</option>
                                            <option <?php if(in_array("Sunday", $days_arr)) echo "selected"; ?>>Sunday</option>
                                            <option <?php if(in_array("Monday", $days_arr)) echo "selected"; ?>>Monday</option>
                                            <option <?php if(in_array("Tuesday", $days_arr)) echo "selected"; ?>>Tuesday</option>
                                            <option <?php if(in_array("Wednesday", $days_arr)) echo "selected"; ?>>Wednesday</option>
                                            <option <?php if(in_array("Thursday", $days_arr)) echo "selected"; ?>>Thursday</option>
                                            <option <?php if(in_array("Friday", $days_arr)) echo "selected"; ?>>Friday</option>
                                            <option <?php if(in_array("Saturday", $days_arr)) echo "selected"; ?>>Saturday</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Start Time</label>
                                        <div class="time-icon">
                                            <input type="text" class="form-control" id="datetimepicker3" name="start_time" value="<?php echo $row['start_time']; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>End Time</label>
                                        <div class="time-icon">
                                            <input type="text" class="form-control" id="datetimepicker4" name="end_time" value="<?php echo $row['end_time']; ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Message</label>
                                <textarea cols="30" rows="4" class="form-control" name="message"><?php echo $row['message']; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="display-block">Status</label>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="status" id="sch_active" value="1" <?php if($row['status']==1) { echo 'checked' ; } ?>>
									<label class="form-check-label" for="sch_active">
									Active
									</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="status" id="sch_inactive" value="0" <?php if($row['status']==0) { echo 'checked' ; } ?>>
									<label class="form-check-label" for="sch_inactive">
									Inactive
									</label>
								</div>
                            </div>
                            <div class="m-t-20 text-center">
                                <button class="btn btn-primary submit-btn" name="save-schedule">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
			
        </div>
    
<?php 
include('footer.php');
?>
<script type="text/javascript">
     <?php
        if(isset($msg)) {

              echo 'swal("' . $msg . '");';
          }
     ?>
</script> 
