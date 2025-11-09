<!--Server side code to handle  Patient Discharge-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['discharge_patient']))
		{
            $pat_id = $_GET['pat_id'];

            /*
			$pat_fname=$_POST['pat_fname'];
			$pat_lname=$_POST['pat_lname'];
			$pat_number=$_POST['pat_number'];
            $pat_phone=$_POST['pat_phone'];
            $pat_type=$_POST['pat_type'];
            $pat_addr=$_POST['pat_addr'];
            $pat_age = $_POST['pat_age'];
            $pat_dob = $_POST['pat_dob'];
            */
            
            $pat_discharge_status = $_POST['pat_discharge_status'];
            //sql to insert captured values
			$query="UPDATE  his_patients  SET pat_discharge_status=?  WHERE pat_id = ?";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('si', $pat_discharge_status, $pat_id);
			$stmt->execute();
			/*
			*Use Sweet Alerts Instead Of This Fucked Up Javascript Alerts
			*echo"<script>alert('Successfully Created Account Proceed To Log In ');</script>";
			*/ 
			//declare a varible which will be passed to alert function
			if($stmt)
			{
				$success = "Patient Discharged";
			}
			else {
				$err = "Please Try Again Or Try Later";
			}
			
			
		}
?>
<!--End Server Side-->
<!--End Patient Discharge-->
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

        <!-- Début du contenu -->
        <div class="container-fluid">
            
            <!-- début du titre de la page -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="his_admin_dashboard.php">Tableau de bord</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Patients</a></li>
                                <li class="breadcrumb-item active">Sortie du patient</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Sortie du patient</h4>
                    </div>
                </div>
            </div>     
            <!-- fin du titre de la page -->

            <!-- Détails d’un patient à partir de son ID -->
            <?php
                $pat_id=$_GET['pat_id'];
                $ret="SELECT * FROM his_patients WHERE pat_id=?";
                $stmt= $mysqli->prepare($ret);
                $stmt->bind_param('i', $pat_id);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($row = $res->fetch_object()) {
            ?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="header-title">Veuillez remplir tous les champs</h4>
                            <!-- Formulaire de sortie du patient -->
                            <form method="post">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="inputEmail4" class="col-form-label">Prénom</label>
                                        <input type="text" required="required" value="<?php echo $row->pat_fname; ?>" name="pat_fname" class="form-control" id="inputEmail4" placeholder="Prénom du patient">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="inputPassword4" class="col-form-label">Nom</label>
                                        <input required="required" type="text" value="<?php echo $row->pat_lname; ?>" name="pat_lname" class="form-control" id="inputPassword4" placeholder="Nom du patient">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="inputEmail4" class="col-form-label">Date de naissance</label>
                                        <input type="text" required="required" value="<?php echo $row->pat_dob; ?>" name="pat_dob" class="form-control" id="inputEmail4" placeholder="JJ/MM/AAAA">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="inputPassword4" class="col-form-label">Âge</label>
                                        <input required="required" type="text" value="<?php echo $row->pat_age; ?>" name="pat_age" class="form-control" id="inputPassword4" placeholder="Âge du patient">
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="form-group col-md-6">
                                        <label for="inputCity" class="col-form-label">Numéro de téléphone</label>
                                        <input required="required" type="text" value="<?php echo $row->pat_phone; ?>" name="pat_phone" class="form-control" id="inputCity">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="inputCity" class="col-form-label">Adresse</label>
                                        <input required="required" type="text" value="<?php echo $row->pat_addr; ?>" name="pat_phone" class="form-control" id="inputCity">
                                    </div>

                                    <!-- Statut de sortie automatique (masqué) -->
                                    <div class="form-group col-md-6" style="display:none">
                                        <label for="inputCity" class="col-form-label">Statut</label>
                                        <input required="required" type="text" name="pat_discharge_status" value="Discharged" class="form-control" id="inputCity">
                                    </div>

                                    <!-- Catégorie du patient (masqué) -->
                                    <div class="form-group col-md-6" style="display:none">
                                        <label for="inputState" class="col-form-label">Catégorie</label>
                                        <select id="inputState" required="required" name="pat_type" class="form-control">
                                            <option>Choisir</option>
                                            <option>Hospitalisé</option>
                                            <option>Externe</option>
                                        </select>
                                    </div>
                                </div>

                                <button type="submit" name="discharge_patient" class="ladda-button btn btn-success" data-style="expand-right">Libérer</button>

                            </form>
                            <!-- Fin du formulaire -->
                        </div> <!-- fin de card-body -->
                    </div> <!-- fin de card-->
                </div> <!-- fin de col -->
            </div>
            <?php } ?>
            <!-- fin de la rangée -->

        </div> <!-- fin du container -->

    </div> <!-- fin du contenu -->

    <!-- Début du pied de page -->
    <?php include('assets/inc/footer.php'); ?>
    <!-- Fin du pied de page -->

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