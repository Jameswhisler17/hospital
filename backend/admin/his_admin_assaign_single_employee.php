<!--Server side code to handle  Patient Registration-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['assaign_dept']))
		{
            $doc_dept=$_POST['doc_dept'];
            $doc_number = $_GET['doc_number'];

            //sql to insert captured values
			$query="UPDATE his_docs SET doc_dept=? WHERE doc_number = ?";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('ss', $doc_dept, $doc_number);
			$stmt->execute();
			/*
			*Use Sweet Alerts Instead Of This Fucked Up Javascript Alerts
			*echo"<script>alert('Successfully Created Account Proceed To Log In ');</script>";
			*/ 
			//declare a varible which will be passed to alert function
			if($stmt)
			{
				$success = "Employee Assigned Department";
			}
			else {
				$err = "Please Try Again Or Try Later";
			}
			
			
		}
?>
<!--End Server Side-->
<!--End Patient Registration-->
<!DOCTYPE html>
<html lang="en">
    
    <!--Head-->
    <?php include('assets/inc/head.php');?>
    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
            <?php include("assets/inc/nav.php");?>
            <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
            <?php include("assets/inc/sidebar.php");?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

<!-- Début du titre de la page -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="his_admin_dashboard.php">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Employé</a></li>
                    <li class="breadcrumb-item active">Affecter un département</li>
                </ol>
            </div>
            <h4 class="page-title">Affecter un département</h4>
        </div>
    </div>
</div>     
<!-- Fin du titre de la page -->

<?php
    $doc_number = $_GET['doc_number'];
    $ret = "SELECT * FROM his_docs WHERE doc_number=?";
    $stmt = $mysqli->prepare($ret);
    $stmt->bind_param('i', $doc_number);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_object()) {
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">Veuillez remplir tous les champs</h4>

                <!-- Formulaire de mise à jour -->
                <form method="post" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="inputEmail4" class="col-form-label">Prénom</label>
                            <input type="text" required readonly value="<?php echo $row->doc_fname; ?>" name="doc_fname" class="form-control" id="inputEmail4">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="inputPassword4" class="col-form-label">Nom</label>
                            <input required type="text" readonly value="<?php echo $row->doc_lname; ?>" name="doc_lname" class="form-control" id="inputPassword4">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="col-form-label">Email</label>
                        <input required type="email" readonly value="<?php echo $row->doc_email; ?>" class="form-control" name="doc_email" id="inputAddress">
                    </div>
                    
                    <div class="form-group">
                        <label for="inputState" class="col-form-label">Département</label>
                        <select id="inputState" required name="doc_dept" class="form-control">
                            <option>Choisir</option>
                            <option>Enregistrement des patients</option>
                            <option>Laboratoire</option>
                            <option>Pharmacie</option>
                            <option>Comptabilité</option>
                            <option>Chirurgie | Bloc opératoire</option>
                        </select>
                    </div>                                         

                    <button type="submit" name="assaign_dept" class="ladda-button btn btn-success" data-style="expand-right">Affecter le département</button>
                </form>
                <!-- Fin du formulaire -->

            </div> <!-- fin card-body -->
        </div> <!-- fin card -->
    </div> <!-- fin col -->
</div>
<!-- fin row -->
<?php } ?>

</div> <!-- fin container -->


                </div> <!-- content -->

                <!-- Footer Start -->
                <?php include('assets/inc/footer.php');?>
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

       
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>

        <!-- App js-->
        <script src="assets/js/app.min.js"></script>

        <!-- Loading buttons js -->
        <script src="assets/libs/ladda/spin.js"></script>
        <script src="assets/libs/ladda/ladda.js"></script>

        <!-- Buttons init js-->
        <script src="assets/js/pages/loading-btn.init.js"></script>
        
    </body>

</html>