<?php
    $complete = $conn->query("SELECT * FROM student_info where status = 1")->num_rows;
    $value1 = format_num($complete);

    $incomplete = $conn->query("SELECT * FROM student_info where status = 0")->num_rows;
    $value2 = format_num($incomplete);
    
    $sql1 = $conn->query("UPDATE `pie_chart` set value = '$value1' where id = '1'; ");
    $sql2 = $conn->query("UPDATE `pie_chart` set value = '$value2' where id = '2'; ");
?>
<h1>Welcome, <?php echo $_settings->userdata('salutation').' '.$_settings->userdata('firstname').' '.$_settings->userdata('lastname'); ?>!</h1>
<hr>
<div class="row">
    <?php if($_settings->userdata('type') == 1): ?>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-blue elevation-1"><i class="fas fa-user-friends"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><a href="./?page=employee/list" style="underline: none;"><b>Total No. of Users</b></a></span>
          <span class="info-box-number text-right">
            <?php 
              $employee = $conn->query("SELECT * FROM employee_list")->num_rows;
              echo format_num($employee);
            ?>
            <?php ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-black elevation-1"><i class="fas fa-user-graduate"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><a href="./?page=employee/list" style="underline: none;"><b>Total No. of Students</b></a></span>
          <span class="info-box-number text-right">
            <?php 
              $student = $conn->query("SELECT * FROM student_info")->num_rows;
              echo format_num($student);
            ?>
            <?php ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-red elevation-1"><i class="far fa-file-pdf"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><b>Total No. of Requirements</b></span>
          <span class="info-box-number text-right">
            <?php 
              $requirements = $conn->query("SELECT * FROM requirements")->num_rows;
              echo format_num($requirements);
            ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-cyan elevation-1"><i class="fas fa-building"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><b>Total No. of Colleges</b></span>
          <span class="info-box-number text-right">
            <?php 
              $college = $conn->query("SELECT * FROM college")->num_rows;
              echo format_num($college);
            ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-gray elevation-1"><i class="fas fa-home"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><b>Total No. of Departments</b></span>
          <span class="info-box-number text-right">
            <?php 
              $department = $conn->query("SELECT * FROM department")->num_rows;
              echo format_num($department);
            ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-yellow elevation-1"><i class="fas fa-clipboard"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><b>Total No. of Programs</b></span>
          <span class="info-box-number text-right">
            <?php 
              $program = $conn->query("SELECT * FROM program")->num_rows;
              echo format_num($program);
            ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
      <div class="info-box">
        <div class="info-box-content">
            <div class="card-header">
		        <h3 class="card-title"><b>Comparison of Student with Complete vs Incomplete Requirements</b></h3>
	        </div>
            <?php
            // Fetch data from the database
            $result = $conn->query("SELECT * FROM pie_chart;");

            // Prepare data for the chart
            $data = array();
            while ($row = $result->fetch_assoc()) {
                $data[] = array(
                    'category' => $row['category'],
                    'value' => $row['value']
                );
            }
            ?>
            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
            <script type="text/javascript">
                google.charts.load('current', {'packages':['corechart']});
                google.charts.setOnLoadCallback(drawChart);

                function drawChart() {
                    var data = new google.visualization.DataTable();
                    data.addColumn('string', 'Category');
                    data.addColumn('number', 'Value');
                    data.addRows([
                        <?php
                            foreach ($data as $row) {
                                echo "['" . $row['category'] . "', " . $row['value'] . "],";
                            }
                        ?>
                    ]);

                    var options = {
                        title: 'NEMSU Main Campus Students',
                        is3D: true,
                    };

                    var chart = new google.visualization.PieChart(document.getElementById('piechart'));
                    chart.draw(data, options);
                }
            </script>
            <div id="piechart"style="height: 350px;"></div>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
      <div class="card card-outline rounded-0 card-navy">
	    <div class="card-header">
		    <h3 class="card-title"><b>List of Requirements</b></h3>
	    </div>
	    <div class="card-body">
            <div class="container-fluid">
			    <table class="table table-hover table-striped table-bordered" id="list">
				    <thead>
					    <tr>
						    <th class="text-center">#</th>
						    <th>Date Created</th>
						    <th>Requirements</th>
					    </tr>
				    </thead>
				    <tbody>
					<?php 
					$i = 1;
					$qry = $conn->query("SELECT * from `requirements` order by `req_name` asc ");
					while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<td><?php echo date("Y-m-d H:i",strtotime($row['timestamp'])) ?></td>
							<td><?php echo $row['req_name'] ?></td>
						</tr>
					<?php endwhile; ?>
				    </tbody>
			    </table>
		    </div>
	    </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if($_settings->userdata('type') == 2): ?>
      <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-black elevation-1"><i class="fas fa-user-graduate"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><a href="./?page=student" style="underline: none;"><b>Total No. of Students</b></a></span>
          <span class="info-box-number text-right">
            <?php 
              $student = $conn->query("SELECT * FROM student_info")->num_rows;
              echo format_num($student);
            ?>
            <?php ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-gradient-red elevation-1"><i class="far fa-file-pdf"></i></span>
        <div class="info-box-content">
          <span class="info-box-text"><b>Total No. of Requirements</b></span>
          <span class="info-box-number text-right">
            <?php 
              $requirements = $conn->query("SELECT * FROM requirements")->num_rows;
              echo format_num($requirements);
            ?>
            <?php ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
      <div class="info-box">
        <div class="info-box-content">
            <div class="card-header">
		        <h3 class="card-title"><b>Comparison of Student with Complete vs Incomplete Requirements</b></h3>
	        </div>
            <?php
            // Fetch data from the database
            $result = $conn->query("SELECT * FROM pie_chart");

            // Prepare data for the chart
            $data = array();
            while ($row = $result->fetch_assoc()) {
                $data[] = array(
                    'category' => $row['category'],
                    'value' => $row['value']
                );
            }
            ?>
            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
            <script type="text/javascript">
                google.charts.load('current', {'packages':['corechart']});
                google.charts.setOnLoadCallback(drawChart);

                function drawChart() {
                    var data = new google.visualization.DataTable();
                    data.addColumn('string', 'Category');
                    data.addColumn('number', 'Value');
                    data.addRows([
                        <?php
                            foreach ($data as $row) {
                                echo "['" . $row['category'] . "', " . $row['value'] . "],";
                            }
                        ?>
                    ]);

                    var options = {
                        title: 'NEMSU Main Campus Students',
                        is3D: true,
                    };

                    var chart = new google.visualization.PieChart(document.getElementById('piechart'));
                    chart.draw(data, options);
                }
            </script>
            <div id="piechart"style="height: 350px;"></div>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div class="card card-outline rounded-0 card-navy">
	    <div class="card-header">
		    <h3 class="card-title"><b>List of Requirements</b></h3>
	    </div>
	    <div class="card-body">
            <div class="container-fluid">
			    <table class="table table-hover table-striped table-bordered" id="list">
				    <thead>
					    <tr>
						    <th class="text-center">#</th>
						    <th>Date Created</th>
						    <th>Requirements</th>
					    </tr>
				    </thead>
				    <tbody>
					<?php 
					$i = 1;
					$qry = $conn->query("SELECT * from `requirements` order by `req_name` asc ");
					while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<td><?php echo date("Y-m-d H:i",strtotime($row['timestamp'])) ?></td>
							<td><?php echo $row['req_name'] ?></td>
						</tr>
					<?php endwhile; ?>
				    </tbody>
			    </table>
		    </div>
	    </div>
        </div>
    </div>
    <?php endif; ?>
    <!--
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"></h5>
                <?php 
                    if(is_dir(base_app.'uploads/banner')){
                        $images = scandir(base_app.'uploads/banner');
                        foreach($images as $k=>$v){
                            if(in_array($v, ['.', '..'])){
                                unset($images[$k]);
                            }
                        }
                    }
                ?>
                <?php if(isset($images) && count($images) > 0): ?>
                <div id="banner-slider" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    <?php foreach(array_values($images) as $k => $fname): ?>
                        <div class="carousel-item <?= ($k == 0) ? "active" : "" ?>">
                            <img src="<?= validate_image('uploads/banner/'.$fname) ?>" class="d-block w-100" alt="Banner Image <?= $k + 1 ?>">
                        </div>
                    <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-muted text-center">No Banner has been set</div>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
                -->
</div>
