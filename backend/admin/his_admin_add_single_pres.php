<!--Server side code to handle  Patient Registration-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['add_patient_presc']))
		{
			$pres_pat_name = $_POST['pres_pat_name'];
			$pres_pat_number = $_POST['pres_pat_number'];
            $pres_pat_type = $_POST['pres_pat_type'];
            $pres_pat_addr = $_POST['pres_pat_addr'];
            $pres_pat_age = $_POST['pres_pat_age'];
            $pres_number = $_POST['pres_number'];
            $pres_ins = $_POST['pres_ins'];
            $pres_pat_ailment = $_POST['pres_pat_ailment'];
            //sql to insert captured values
			$query="INSERT INTO  his_prescriptions  (pres_pat_name, pres_pat_number, pres_pat_type, pres_pat_addr, pres_pat_age, pres_number, pres_pat_ailment, pres_ins) VALUES(?,?,?,?,?,?,?,?)";
			$stmt = $mysqli->prepare($query);
			$rc=$stmt->bind_param('ssssssss', $pres_pat_name, $pres_pat_number, $pres_pat_type, $pres_pat_addr, $pres_pat_age, $pres_number, $pres_pat_ailment, $pres_ins);
			$stmt->execute();
			/*
			*Use Sweet Alerts Instead Of This Fucked Up Javascript Alerts
			*echo"<script>alert('Successfully Created Account Proceed To Log In ');</script>";
			*/ 
			//declare a varible which will be passed to alert function
			if($stmt)
			{
				$success = "Patient Prescription Addded";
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
            <?php
                $pat_number = $_GET['pat_number'];
                $ret="SELECT  * FROM his_patients WHERE pat_number=?";
                $stmt= $mysqli->prepare($ret) ;
                $stmt->bind_param('s',$pat_number);
                $stmt->execute() ;//ok
                $res=$stmt->get_result();
                //$cnt=1;
                while($row=$res->fetch_object())
                {
            ?>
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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pharmacie</a></li>
                                <li class="breadcrumb-item active">Ajouter une prescription</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Ajouter une prescription pour le patient</h4>
                    </div>
                </div>
            </div>     
            <!-- fin du titre de la page --> 

            <!-- Ligne du formulaire -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="header-title">Remplissez tous les champs</h4>
                            <!--Formulaire pour ajouter une prescription-->
                            <form method="post">
                                <div class="form-row">

                                    <div class="form-group col-md-6">
                                        <label for="inputEmail4" class="col-form-label">Nom du patient</label>
                                        <input type="text" required="required" readonly name="pres_pat_name" value="<?php echo $row->pat_fname;?> <?php echo $row->pat_lname;?>" class="form-control" id="inputEmail4" placeholder="Prénom du patient">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="inputPassword4" class="col-form-label">Âge du patient</label>
                                        <input required="required" type="text" readonly name="pres_pat_age" value="<?php echo $row->pat_age;?>" class="form-control"  id="inputPassword4" placeholder="Nom de famille du patient">
                                    </div>

                                </div>

                                <div class="form-row">

                                    <div class="form-group col-md-4">
                                        <label for="inputEmail4" class="col-form-label">Numéro du patient</label>
                                        <input type="text" required="required" readonly name="pres_pat_number" value="<?php echo $row->pat_number;?>" class="form-control" id="inputEmail4" placeholder="JJ/MM/AAAA">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="inputPassword4" class="col-form-label">Adresse du patient</label>
                                        <input required="required" type="text" readonly name="pres_pat_addr" value="<?php echo $row->pat_addr;?>" class="form-control"  id="inputPassword4" placeholder="Adresse du patient">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="inputPassword4" class="col-form-label">Type de patient</label>
                                        <input required="required" readonly type="text" name="pres_pat_type" value="<?php echo $row->pat_type;?>" class="form-control"  id="inputPassword4" placeholder="Type de patient">
                                    </div>

                                </div>

                                <div class="form-group ">
                                        <label for="inputCity" class="col-form-label">Affection du patient</label>
                                        <input required="required" type="text" value="<?php echo $row->pat_ailment;?>" name="pres_pat_ailment" class="form-control" id="inputCity">
                                </div>
                                <hr>
                                <div class="form-row">
                                    <div class="form-group col-md-2" style="display:none">
                                        <?php 
                                            $length = 5;    
                                            $pres_no =  substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);
                                        ?>
                                        <label for="inputZip" class="col-form-label">Numéro de prescription</label>
                                        <input type="text" name="pres_number" value="<?php echo $pres_no;?>" class="form-control" id="inputZip">
                                    </div>
                                </div>

                                <div class="form-group">
                                        <label for="inputAddress" class="col-form-label">Prescription</label>
                                        <textarea required="required" type="text" class="form-control" name="pres_ins" id="editor"></textarea>
                                </div>

                                <button type="submit" name="add_patient_presc" class="ladda-button btn btn-primary" data-style="expand-right">Ajouter la prescription</button>

                            </form>
                            <!--Fin du formulaire patient-->
                        </div> <!-- fin du corps de la carte -->
                    </div> <!-- fin de la carte-->
                </div> <!-- fin de la colonne -->
            </div>
            <!-- fin de la ligne -->

        </div> <!-- conteneur -->

    </div> <!-- contenu -->

    <!-- Début du pied de page -->
    <?php include('assets/inc/footer.php');?>
    <!-- fin du pied de page -->

</div>

            <?php }?>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

       
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>
        <script src="//cdn.ckeditor.com/4.6.2/basic/ckeditor.js"></script>
        <script type="text/javascript">
        CKEDITOR.replace('editor')
        </script>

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